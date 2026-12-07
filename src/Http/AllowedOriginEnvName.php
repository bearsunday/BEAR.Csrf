<?php

declare(strict_types=1);

namespace BEAR\Csrf\Http;

use InvalidArgumentException;

use function str_contains;

/** @internal The name of the environment variable holding the allowed origin. */
final readonly class AllowedOriginEnvName
{
    public function __construct(
        public string $name,
    ) {
        if ($this->name === '') {
            throw new InvalidArgumentException('Same-origin policy: environment variable name must not be empty.');
        }

        if (str_contains($this->name, "\0")) {
            throw new InvalidArgumentException('Same-origin policy: environment variable name must not contain NUL.');
        }
    }
}
