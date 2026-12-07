<?php

declare(strict_types=1);

namespace BEAR\Csrf\Http;

use BEAR\Csrf\Exception\EmptyAllowedOriginEnvException;
use BEAR\Csrf\Exception\InvalidAllowedOriginEnvException;
use Override;
use Ray\Di\ProviderInterface;

/**
 * @internal Checks the value Ray.Di's EnvProvider read. Never provides a null origin, which would disarm the gate.
 * @implements ProviderInterface<AllowedOrigin>
 */
final readonly class EnvAllowedOriginProvider implements ProviderInterface
{
    public function __construct(
        #[AllowedOriginEnv]
        private string $origin,
        private AllowedOriginEnvName $envName,
    ) {
    }

    /**
     * @throws EmptyAllowedOriginEnvException
     * @throws InvalidAllowedOriginEnvException
     */
    #[Override]
    public function get(): AllowedOrigin
    {
        if ($this->origin === '') {
            throw new EmptyAllowedOriginEnvException($this->envName->name);
        }

        if (OriginCanonicaliser::canonicaliseOrigin($this->origin) === null) {
            throw new InvalidAllowedOriginEnvException($this->envName->name);
        }

        return new AllowedOrigin($this->origin);
    }
}
