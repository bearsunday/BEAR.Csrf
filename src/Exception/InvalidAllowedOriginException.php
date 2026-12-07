<?php

declare(strict_types=1);

namespace BEAR\Csrf\Exception;

use InvalidArgumentException;

/**
 * The origin given to SameOriginModule is not an origin.
 *
 * An origin is `scheme://host[:port]`, with no path, query, fragment, or credentials; an empty
 * value is rejected too. Thrown when the module is constructed. The exception does not carry
 * the value, because a malformed value can carry credentials.
 *
 * Message format: empty
 *
 * @see \BEAR\Csrf\SameOriginModule
 */
final class InvalidAllowedOriginException extends InvalidArgumentException
{
    public function __construct()
    {
        parent::__construct();
    }
}
