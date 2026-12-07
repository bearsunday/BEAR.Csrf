<?php

declare(strict_types=1);

namespace BEAR\Csrf\Http;

use BEAR\Csrf\Exception\InvalidCsrfTokenFieldException;

use function preg_match;
use function strtolower;

/** The wire name of the token field. The name must survive both browser submission and PHP's $_POST parsing. */
final readonly class CsrfTokenField
{
    /** Default wire name shared with {@see \BEAR\Csrf\CsrfModule}. */
    public const DEFAULT_NAME = '_csrf_token';

    /** @throws InvalidCsrfTokenFieldException */
    public function __construct(
        public string $name = self::DEFAULT_NAME,
    ) {
        if (preg_match('/^[A-Za-z0-9_-]+$/D', $this->name) !== 1 || strtolower($this->name) === '_charset_') {
            throw new InvalidCsrfTokenFieldException($this->name);
        }
    }
}
