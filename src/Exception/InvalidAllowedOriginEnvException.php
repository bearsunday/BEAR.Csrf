<?php

declare(strict_types=1);

namespace BEAR\Csrf\Exception;

use RuntimeException;

/**
 * The environment variable SameOriginEnvModule reads the allowed origin from does not hold an origin.
 *
 * An origin is `scheme://host[:port]`, with no path, query, fragment, or credentials. Thrown when
 * `AllowedOrigin` is first resolved. The value is left out of the message and the properties,
 * because a malformed value can carry credentials.
 *
 * Message format: the variable name
 *
 * @see \BEAR\Csrf\SameOriginEnvModule
 */
final class InvalidAllowedOriginEnvException extends RuntimeException
{
    public function __construct(public readonly string $envName)
    {
        parent::__construct($envName);
    }
}
