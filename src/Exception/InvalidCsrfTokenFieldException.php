<?php

declare(strict_types=1);

namespace BEAR\Csrf\Exception;

use InvalidArgumentException;

/**
 * The token field name would not survive form submission.
 *
 * A name must be non-empty ASCII letters, digits, `_` and `-`: PHP rewrites dots and spaces
 * and parses brackets. `_charset_`, in any letter case, is reserved because browsers replace
 * that field's value with the form encoding.
 *
 * Message format: the name
 *
 * @see \BEAR\Csrf\Http\CsrfTokenField
 */
final class InvalidCsrfTokenFieldException extends InvalidArgumentException
{
    public function __construct(public readonly string $name)
    {
        parent::__construct($name);
    }
}
