<?php

declare(strict_types=1);

namespace BEAR\Csrf\Exception;

use InvalidArgumentException;

/**
 * The environment variable name given to SameOriginEnvModule cannot name a variable.
 *
 * Thrown when the module is constructed with an empty name or one containing NUL. getenv()
 * stops reading a name at NUL, so such a name would read a different variable.
 *
 * Message format: the name
 *
 * @see \BEAR\Csrf\SameOriginEnvModule
 */
final class InvalidAllowedOriginEnvNameException extends InvalidArgumentException
{
    public function __construct(public readonly string $envName)
    {
        parent::__construct($envName);
    }
}
