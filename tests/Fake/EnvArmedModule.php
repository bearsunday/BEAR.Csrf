<?php

declare(strict_types=1);

namespace BEAR\Csrf\Fake;

use BEAR\Csrf\SameOriginEnvModule;
use Override;
use Ray\Di\AbstractModule;

/** A production context over the shared module. WiredResource is bound so the compiler emits a script for it. */
final class EnvArmedModule extends AbstractModule
{
    public function __construct(private readonly string $envName, AbstractModule $shared)
    {
        parent::__construct($shared);
    }

    #[Override]
    protected function configure(): void
    {
        $this->install(new SameOriginEnvModule($this->envName));
        $this->bind(WiredResource::class);
    }
}
