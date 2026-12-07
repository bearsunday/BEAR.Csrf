<?php

declare(strict_types=1);

namespace BEAR\Csrf;

use BEAR\Csrf\Exception\InvalidAllowedOriginEnvNameException;
use BEAR\Csrf\Http\AllowedOrigin;
use BEAR\Csrf\Http\AllowedOriginEnv;
use BEAR\Csrf\Http\AllowedOriginEnvName;
use BEAR\Csrf\Http\EnvAllowedOriginProvider;
use Override;
use Ray\Di\AbstractModule;
use Ray\Di\EnvProvider;
use Ray\Di\Scope;

/**
 * Arms the `#[SameOrigin]` gate with the origin read from an environment variable at run time.
 *
 * When `AllowedOrigin` is first resolved, an unset variable throws {@see \Ray\Di\Exception\EnvNotFound},
 * an empty one {@see \BEAR\Csrf\Exception\AllowedOriginEnvEmptyException}, and a malformed one
 * {@see \BEAR\Csrf\Exception\InvalidAllowedOriginEnvException}.
 */
final class SameOriginEnvModule extends AbstractModule
{
    private readonly AllowedOriginEnvName $envName;

    /** @throws InvalidAllowedOriginEnvNameException $envName is empty or contains NUL. */
    public function __construct(string $envName)
    {
        $this->envName = new AllowedOriginEnvName($envName);

        parent::__construct();
    }

    #[Override]
    protected function configure(): void
    {
        $this->bind(AllowedOriginEnvName::class)->toInstance($this->envName);
        $this->bind()->annotatedWith(AllowedOriginEnv::class)->toProvider(EnvProvider::class, $this->envName->name);
        $this->bind(AllowedOrigin::class)->toProvider(EnvAllowedOriginProvider::class)->in(Scope::SINGLETON);
    }
}
