<?php

namespace App\Services;

use App\Enums\UserNotificationStatusEnum;
use App\Exceptions\ProviderSendFailedException;
use App\Models\Provider;
use App\Models\UserNotification;
use App\Repositories\ProviderRepositoryInterface;
use App\Repositories\UserNotificationRepositoryInterface;
use App\Services\Channels\Handlers\ProviderHandlerInterface;
use App\Services\Channels\Handlers\ProviderSendHandler;
use App\Services\Providers\ProviderRegistry;
use Illuminate\Support\Collection;

class ProcessPreparedNotification
{
    public function __construct(
        private readonly UserNotificationRepositoryInterface $userNotificationRepository,
        private readonly ProviderRepositoryInterface $providerRepository,
        private readonly ProviderRegistry $providerRegistry,
    ) {}

    public function handle(UserNotification $userNotification): void
    {
        $userNotification = $this->userNotificationRepository->findWithSendRelations($userNotification->id);

        $this->transition($userNotification, UserNotificationStatusEnum::PREPARED_FOR_SENT);

        $sent = $this->chain($userNotification)->handle($userNotification);

        if (! $sent) {
            throw new ProviderSendFailedException('All providers failed to send the notification.');
        }

        $this->transition($userNotification, UserNotificationStatusEnum::SENT);
    }

    private function chain(UserNotification $userNotification): ProviderHandlerInterface
    {
        $preferredChannelId = $userNotification->provider?->channel_id
            ?? $userNotification->user?->preferred_channel_id;

        if ($preferredChannelId === null) {
            throw new ProviderSendFailedException('Unable to resolve a preferred channel for the user notification.');
        }

        $providers = $this->prioritize(
            $this->providerRepository->findByChannelId($preferredChannelId),
            $userNotification->provider_id,
        );

        if ($providers->isEmpty()) {
            throw new ProviderSendFailedException(
                "No providers available for preferred channel [{$preferredChannelId}]."
            );
        }

        $handlers = $providers->map(
            fn (Provider $provider) => new ProviderSendHandler(
                $provider,
                $this->providerRegistry,
                $this->userNotificationRepository,
                $preferredChannelId,
            )
        );

        $head = $handlers->first();

        $handlers->skip(1)->reduce(
            function (ProviderHandlerInterface $previous, ProviderHandlerInterface $handler) {
                $previous->setNext($handler);

                return $handler;
            },
            $head,
        );

        return $head;
    }

    /**
     * @param  Collection<int, Provider>  $providers
     * @return Collection<int, Provider>
     */
    private function prioritize(Collection $providers, ?int $assignedProviderId): Collection
    {
        if ($assignedProviderId === null) {
            return $providers->values();
        }

        return $providers
            ->sortBy(fn (Provider $provider) => $provider->id === $assignedProviderId ? 0 : 1)
            ->values();
    }

    private function transition(UserNotification $userNotification, UserNotificationStatusEnum $status): void
    {
        $this->userNotificationRepository->update(
            ['status' => $status],
            ['id' => $userNotification->id],
        );

        $userNotification->status = $status;
    }
}
