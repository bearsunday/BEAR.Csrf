<?php

declare(strict_types=1);

namespace BEAR\Csrf;

use BEAR\Csrf\Http\AllowedOrigin;
use BEAR\Csrf\Http\AllowedOriginEnvName;
use BEAR\Csrf\Http\EnvAllowedOriginProvider;
use InvalidArgumentException;
use Override;
use Ray\Di\AbstractModule;
use Ray\Di\Scope;

/**
 * Arms the `#[SameOrigin]` gate with the origin read from an environment variable at run time.
 *
 * An unset, empty, or malformed variable throws `Exception\LogicException` when `AllowedOrigin`
 * is first resolved.
 */
final class SameOriginEnvModule extends AbstractModule
{
    private readonly AllowedOriginEnvName $envName;

    /** @throws InvalidArgumentException $envName is empty or contains NUL. */
    public function __construct(string $envName)
    {
        $this->envName = new AllowedOriginEnvName($envName);

        parent::__construct();
    }

    #[Override]
    protected function configure(): void
    {
        $this->bind(AllowedOriginEnvName::class)->toInstance($this->envName);
        $this->bind(AllowedOrigin::class)->toProvider(EnvAllowedOriginProvider::class)->in(Scope::SINGLETON);
    }
}
