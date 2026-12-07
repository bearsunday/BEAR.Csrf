<?php

declare(strict_types=1);

namespace BEAR\Csrf;

use BEAR\Csrf\Exception\CrossOriginForbiddenException;
use BEAR\Csrf\Exception\EmptyAllowedOriginEnvException;
use BEAR\Csrf\Exception\InvalidAllowedOriginEnvException;
use BEAR\Csrf\Exception\InvalidAllowedOriginEnvNameException;
use BEAR\Csrf\Fake\EnvArmedModule;
use BEAR\Csrf\Fake\TokenGateOnlyModule;
use BEAR\Csrf\Fake\WiredResource;
use BEAR\Csrf\Http\AllowedOrigin;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Ray\Compiler\CompiledInjector;
use Ray\Compiler\Compiler;
use Ray\Di\AbstractModule;
use Ray\Di\Exception\EnvNotFound;
use Ray\Di\Injector;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use SplFileInfo;

use function array_key_exists;
use function getenv;
use function is_dir;
use function mkdir;
use function putenv;
use function rmdir;
use function unlink;

final class SameOriginEnvModuleTest extends TestCase
{
    private const ENV_NAME = 'BEAR_CSRF_TEST_ALLOWED_ORIGIN';

    private string|false $savedEnv;
    private bool $hadFetchSite;
    private mixed $savedFetchSite;

    protected function setUp(): void
    {
        $this->savedEnv = getenv(self::ENV_NAME);
        $this->hadFetchSite = array_key_exists('HTTP_SEC_FETCH_SITE', $_SERVER);
        $this->savedFetchSite = $_SERVER['HTTP_SEC_FETCH_SITE'] ?? null;

        putenv(self::ENV_NAME);
        $_SERVER['HTTP_SEC_FETCH_SITE'] = null;
    }

    protected function tearDown(): void
    {
        putenv($this->savedEnv === false ? self::ENV_NAME : self::ENV_NAME . '=' . $this->savedEnv);

        if ($this->hadFetchSite) {
            $_SERVER['HTTP_SEC_FETCH_SITE'] = $this->savedFetchSite;

            return;
        }

        unset($_SERVER['HTTP_SEC_FETCH_SITE']);
    }

    public function testAllowedOriginIsTheValueOfTheVariable(): void
    {
        putenv(self::ENV_NAME . '=https://example.com');

        $allowedOrigin = $this->injector(self::module())->getInstance(AllowedOrigin::class);

        $this->assertSame('https://example.com', $allowedOrigin->value);
    }

    public function testArmsTheOriginGate(): void
    {
        putenv(self::ENV_NAME . '=https://example.com');
        $_SERVER['HTTP_SEC_FETCH_SITE'] = 'cross-site';

        $this->expectException(CrossOriginForbiddenException::class);

        $this->injector(self::module())->getInstance(WiredResource::class)->onDelete();
    }

    public function testUnsetVariableThrowsEnvNotFound(): void
    {
        try {
            $this->injector(self::module())->getInstance(AllowedOrigin::class);
            self::fail('No exception was thrown.');
        } catch (EnvNotFound $e) {
            $this->assertSame(self::ENV_NAME, $e->getMessage());
        }
    }

    public function testEmptyVariableThrows(): void
    {
        putenv(self::ENV_NAME . '=');

        try {
            $this->injector(self::module())->getInstance(AllowedOrigin::class);
            self::fail('No exception was thrown.');
        } catch (EmptyAllowedOriginEnvException $e) {
            $this->assertSame(self::ENV_NAME, $e->envName);
        }
    }

    /** @return array<string, array{string}> */
    public static function malformedValues(): array
    {
        return [
            'path' => ['https://example.com/path'],
            'no scheme' => ['example.com'],
            'credentials' => ['https://user:secret@example.com'],
        ];
    }

    #[DataProvider('malformedValues')]
    public function testMalformedVariableThrows(string $value): void
    {
        putenv(self::ENV_NAME . '=' . $value);

        try {
            $this->injector(self::module())->getInstance(AllowedOrigin::class);
            self::fail('No exception was thrown.');
        } catch (InvalidAllowedOriginEnvException $e) {
            $this->assertSame(self::ENV_NAME, $e->envName);
        }
    }

    /** @return array<string, array{string}> */
    public static function invalidNames(): array
    {
        return [
            'empty' => [''],
            'NUL' => [self::ENV_NAME . "\0SUFFIX"],
        ];
    }

    #[DataProvider('invalidNames')]
    public function testInvalidVariableNameIsRejectedAtConstruction(string $envName): void
    {
        try {
            new SameOriginEnvModule($envName);
            self::fail('No exception was thrown.');
        } catch (InvalidAllowedOriginEnvNameException $e) {
            $this->assertSame($envName, $e->envName);
        }
    }

    /**
     * Compiled with the variable unset, as a build machine would. Each request builds a new
     * CompiledInjector over the same scripts and must see the environment it runs in; an injector
     * keeps the value it first resolved.
     */
    public function testCompiledInjectorReadsTheVariableAtRunTime(): void
    {
        $scriptDir = $this->freshDir(__DIR__ . '/tmp/compiled-same-origin-env');
        (new Compiler())->compile(self::module(), $scriptDir);

        putenv(self::ENV_NAME . '=https://example.com');
        $injector = new CompiledInjector($scriptDir);
        $first = $injector->getInstance(AllowedOrigin::class);
        $this->assertInstanceOf(AllowedOrigin::class, $first);
        $this->assertSame('https://example.com', $first->value);

        putenv(self::ENV_NAME . '=https://example.org');
        $same = $injector->getInstance(AllowedOrigin::class);
        $this->assertInstanceOf(AllowedOrigin::class, $same);
        $this->assertSame('https://example.com', $same->value);

        $second = (new CompiledInjector($scriptDir))->getInstance(AllowedOrigin::class);
        $this->assertInstanceOf(AllowedOrigin::class, $second);
        $this->assertSame('https://example.org', $second->value);
    }

    public function testCompiledInjectorArmsTheOriginGate(): void
    {
        $scriptDir = $this->freshDir(__DIR__ . '/tmp/compiled-same-origin-env');
        (new Compiler())->compile(self::module(), $scriptDir);
        putenv(self::ENV_NAME . '=https://example.com');
        $_SERVER['HTTP_SEC_FETCH_SITE'] = 'cross-site';
        $resource = (new CompiledInjector($scriptDir))->getInstance(WiredResource::class);
        $this->assertInstanceOf(WiredResource::class, $resource);

        $this->expectException(CrossOriginForbiddenException::class);

        $resource->onDelete();
    }

    private static function module(): AbstractModule
    {
        return new EnvArmedModule(self::ENV_NAME, new TokenGateOnlyModule());
    }

    private function injector(AbstractModule $module): Injector
    {
        $tmpDir = __DIR__ . '/tmp';
        if (! is_dir($tmpDir)) {
            mkdir($tmpDir);
        }

        return new Injector($module, $tmpDir);
    }

    /**
     * @param non-empty-string $dir
     *
     * @return non-empty-string
     */
    private function freshDir(string $dir): string
    {
        if (is_dir($dir)) {
            /** @var iterable<SplFileInfo> $files */
            $files = new RecursiveIteratorIterator(
                new RecursiveDirectoryIterator($dir, RecursiveDirectoryIterator::SKIP_DOTS),
                RecursiveIteratorIterator::CHILD_FIRST,
            );
            foreach ($files as $file) {
                $file->isDir() ? rmdir($file->getPathname()) : unlink($file->getPathname());
            }
        }

        if (! is_dir($dir)) {
            mkdir($dir, 0777, true);
        }

        return $dir;
    }
}
