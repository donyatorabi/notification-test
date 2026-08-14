<?php

namespace App\Services\Providers;

use App\Exceptions\ProviderSendFailedException;
use App\Models\Provider as ProviderModel;

class ProviderRegistry
{
    /** @var array<string, ProviderInterface> */
    private array $providers = [];

    /**
     * @param  iterable<ProviderInterface>  $providers
     */
    public function __construct(iterable $providers = [])
    {
        foreach ($providers as $provider) {
            $this->register($provider);
        }
    }

    public function register(ProviderInterface $provider): self
    {
        $this->providers[$provider->type()->value] = $provider;

        return $this;
    }

    public function for(ProviderModel $provider): ProviderInterface
    {
        return $this->providers[$provider->name]
            ?? throw new ProviderSendFailedException("Unsupported provider [{$provider->name}].");
    }
}
