<?php

declare(strict_types=1);

namespace BEAR\Csrf\Http;

use BEAR\Csrf\Exception\InvalidAllowedOriginEnvNameException;

use function str_contains;

/** @internal The name of the environment variable holding the allowed origin. */
final readonly class AllowedOriginEnvName
{
    /** @throws InvalidAllowedOriginEnvNameException */
    public function __construct(
        public string $name,
    ) {
        if ($this->name === '' || str_contains($this->name, "\0")) {
            throw new InvalidAllowedOriginEnvNameException($this->name);
        }
    }
}
