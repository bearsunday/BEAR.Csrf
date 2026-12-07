<?php

declare(strict_types=1);

namespace BEAR\Csrf\Exception;

use InvalidArgumentException;

/**
 * Only an empty key is rejected: it would store the token in `$_SESSION['']`.
 *
 * Message format: the key
 *
 * @see \BEAR\Csrf\CsrfSessionKey
 */
final class InvalidCsrfSessionKeyException extends InvalidArgumentException
{
    public function __construct(public readonly string $name)
    {
        parent::__construct($name);
    }
}
