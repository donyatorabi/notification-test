<?php

namespace App\Services\Channels\Handlers;

use App\Models\Provider;
use App\Models\UserNotification;
use App\Repositories\UserNotificationRepositoryInterface;
use App\Services\Providers\ProviderRegistry;

class ProviderSendHandler extends AbstractProviderHandler
{
    public function __construct(
        private readonly Provider $provider,
        private readonly ProviderRegistry $providerRegistry,
        private readonly UserNotificationRepositoryInterface $userNotificationRepository,
        private readonly int $preferredChannelId,
    ) {}

    protected function supports(UserNotification $userNotification): bool
    {
        return $this->provider->channel_id === $this->preferredChannelId;
    }

    protected function attempt(UserNotification $userNotification): void
    {
        $userNotification->provider_id = $this->provider->id;
        $userNotification->setRelation('provider', $this->provider);

        $this->providerRegistry->for($this->provider)->send($userNotification);

        $this->userNotificationRepository->update(
            ['provider_id' => $this->provider->id],
            ['id' => $userNotification->id],
        );
    }
}
