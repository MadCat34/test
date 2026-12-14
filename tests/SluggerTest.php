<?php

declare(strict_types=1);

namespace MadCat34\Test\Tests;

use MadCat34\Test\Slugger;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class SluggerTest extends TestCase
{
    /**
     * @return iterable<string, array{string, string}>
     */
    public static function texts(): iterable
    {
        yield 'words' => ['Hello World', 'hello-world'];
        yield 'accents' => ['Crème brûlée à Noël', 'creme-brulee-a-noel'];
        yield 'punctuation' => ['  Composer: publish!  ', 'composer-publish'];
        yield 'empty' => ['', ''];
    }

    #[DataProvider('texts')]
    public function testSlug(string $text, string $expected): void
    {
        self::assertSame($expected, (new Slugger())->slug($text));
    }

    public function testSeparator(): void
    {
        self::assertSame('hello_world', (new Slugger('_'))->slug('Hello World'));
    }
}
