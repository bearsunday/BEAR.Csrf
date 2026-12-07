<?php

declare(strict_types=1);

namespace BEAR\Csrf;

use BEAR\Csrf\Exception\InvalidCsrfTokenFieldException;
use BEAR\Csrf\Http\CsrfTokenField;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class CsrfTokenFieldTest extends TestCase
{
    public function testDefaultNameMatchesSharedConstant(): void
    {
        $this->assertSame(CsrfTokenField::DEFAULT_NAME, (new CsrfTokenField())->name);
        $this->assertSame('_csrf_token', CsrfTokenField::DEFAULT_NAME);
    }

    public function testCustomName(): void
    {
        $this->assertSame('csrfToken', (new CsrfTokenField('csrfToken'))->name);
    }

    #[DataProvider('rejectedNames')]
    public function testNameThatWouldNotSurviveFormSubmissionIsRejected(string $name): void
    {
        try {
            new CsrfTokenField($name);
            $this->fail('No exception thrown');
        } catch (InvalidCsrfTokenFieldException $e) {
            $this->assertSame($name, $e->name);
        }
    }

    /**
     * PHP stores "csrf.token" and "csrf token" as "csrf_token", and "csrf[token]" as an array.
     * Browsers overwrite "_charset_" with the form encoding.
     *
     * @return iterable<string, array{string}>
     */
    public static function rejectedNames(): iterable
    {
        yield 'empty' => [''];
        yield 'dot' => ['csrf.token'];
        yield 'space' => ['csrf token'];
        yield 'brackets' => ['csrf[token]'];
        yield 'trailing newline' => ["csrf_token\n"];
        yield 'charset lower' => ['_charset_'];
        yield 'charset upper' => ['_CHARSET_'];
    }

    public function testHyphenatedNameIsAccepted(): void
    {
        $this->assertSame('csrf-token', (new CsrfTokenField('csrf-token'))->name);
    }
}
