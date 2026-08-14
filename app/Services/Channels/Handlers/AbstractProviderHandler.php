<?php

namespace App\Services\Channels\Handlers;

use App\Exceptions\ProviderSendFailedException;
use App\Models\UserNotification;
use Illuminate\Support\Facades\Log;
use Throwable;

abstract class AbstractProviderHandler implements ProviderHandlerInterface
{
    protected ?ProviderHandlerInterface $next = null;

    public function setNext(ProviderHandlerInterface $handler): ProviderHandlerInterface
    {
        $this->next = $handler;

        return $handler;
    }

    public function handle(UserNotification $userNotification): bool
    {
        if ($this->supports($userNotification)) {
            try {
                $this->attempt($userNotification);

                return true;
            } catch (Throwable $exception) {
                Log::warning('Provider failed, trying next.', [
                    'user_notification_id' => $userNotification->id,
                    'provider_id' => $userNotification->provider_id,
                    'error' => $exception->getMessage(),
                ]);
            }
        }

        return $this->next?->handle($userNotification) ?? false;
    }

    abstract protected function supports(UserNotification $userNotification): bool;

    /**
     * @throws ProviderSendFailedException
     * @throws Throwable
     */
    abstract protected function attempt(UserNotification $userNotification): void;
}
