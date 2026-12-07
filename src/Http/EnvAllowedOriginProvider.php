<?php

declare(strict_types=1);

namespace BEAR\Csrf\Http;

use BEAR\Csrf\Exception\LogicException;
use Override;
use Ray\Di\ProviderInterface;

use function getenv;
use function sprintf;

/**
 * @internal Reads the origin with getenv(). Never provides a null origin, which would disarm the gate.
 * @implements ProviderInterface<AllowedOrigin>
 */
final readonly class EnvAllowedOriginProvider implements ProviderInterface
{
    public function __construct(
        private AllowedOriginEnvName $envName,
    ) {
    }

    /** @throws LogicException The variable is unset, empty, or not an origin. */
    #[Override]
    public function get(): AllowedOrigin
    {
        $name = $this->envName->name;
        $origin = getenv($name);
        if ($origin === false || $origin === '') {
            throw new LogicException(sprintf('Same-origin policy: environment variable "%s" is not set or empty.', $name));
        }

        if (OriginCanonicaliser::canonicaliseOrigin($origin) === null) {
            throw new LogicException(sprintf(
                'Same-origin policy: environment variable "%s" is not a valid origin — scheme://host, no path, query, or credentials.',
                $name,
            ));
        }

        return new AllowedOrigin($origin);
    }
}
