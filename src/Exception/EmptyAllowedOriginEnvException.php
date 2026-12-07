<?php

declare(strict_types=1);

namespace BEAR\Csrf\Exception;

use RuntimeException;

/**
 * The environment variable SameOriginEnvModule reads the allowed origin from is set but empty.
 *
 * Thrown when `AllowedOrigin` is first resolved. An empty value is not read as "no origin":
 * that would disarm the `#[SameOrigin]` gate. An unset variable throws
 * {@see \Ray\Di\Exception\EnvNotFound} instead.
 *
 * Message format: the variable name
 *
 * @see \BEAR\Csrf\SameOriginEnvModule
 */
final class EmptyAllowedOriginEnvException extends RuntimeException
{
    public function __construct(public readonly string $envName)
    {
        parent::__construct($envName);
    }
}
