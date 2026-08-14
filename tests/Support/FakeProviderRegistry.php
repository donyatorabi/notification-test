<?php

namespace Tests\Support;

use App\Enums\ProviderTypeEnum;
use App\Exceptions\ProviderSendFailedException;
use App\Models\Provider as ProviderModel;
use App\Models\UserNotification;
use App\Services\Providers\ProviderInterface;
use App\Services\Providers\ProviderRegistry;

class FakeProviderRegistry extends ProviderRegistry
{
    /** @var array<int, int|null> */
    public array $attempts = [];

    /**
     * @param  array<int, int>  $failingProviderIds
     */
    public function __construct(private readonly array $failingProviderIds = [])
    {
        parent::__construct([]);
    }

    public function for(ProviderModel $provider): ProviderInterface
    {
        return new FakeProvider($this, $this->failingProviderIds);
    }
}

class FakeProvider implements ProviderInterface
{
    /**
     * @param  array<int, int>  $failingProviderIds
     */
    public function __construct(
        private readonly FakeProviderRegistry $registry,
        private readonly array $failingProviderIds,
    ) {}

    public function type(): ProviderTypeEnum
    {
        return ProviderTypeEnum::TWILIO;
    }

    public function send(UserNotification $userNotification): void
    {
        $this->registry->attempts[] = $userNotification->provider_id;

        if (in_array($userNotification->provider_id, $this->failingProviderIds, true)) {
            throw new ProviderSendFailedException('Provider failed.');
        }
    }
}
