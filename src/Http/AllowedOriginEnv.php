<?php

declare(strict_types=1);

namespace BEAR\Csrf\Http;

use Attribute;
use Ray\Di\Di\Qualifier;

/** @internal Qualifies the raw value of the environment variable SameOriginEnvModule names. */
#[Attribute(Attribute::TARGET_PARAMETER)]
#[Qualifier]
final class AllowedOriginEnv
{
}
