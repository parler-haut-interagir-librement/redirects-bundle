<?php

declare(strict_types=1);

namespace Phil\RedirectsBundle\Tests\Unit\Infrastructure\Http;

use Phil\RedirectsBundle\Infrastructure\Http\PageQuery;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * The page a query string asks for, kept within 1 and `PageQuery::MAX_PAGE`.
 */
#[CoversClass(PageQuery::class)]
final class PageQueryTest extends TestCase
{
    /**
     * @return iterable<string, array{int|string, int}>
     */
    public static function pages(): iterable
    {
        yield 'below the first' => [-3, 1];
        yield 'zero' => [0, 1];
        yield 'the first' => [1, 1];
        yield 'the second' => [2, 2];
        yield 'the last but one' => [PageQuery::MAX_PAGE - 1, PageQuery::MAX_PAGE - 1];
        yield 'the last' => [PageQuery::MAX_PAGE, PageQuery::MAX_PAGE];
        yield 'past the last' => [PageQuery::MAX_PAGE + 1, PageQuery::MAX_PAGE];
        yield 'the largest integer' => [\PHP_INT_MAX, PageQuery::MAX_PAGE];
        yield 'digits' => ['2', 2];
        yield 'digits past the largest integer' => ['99999999999999999999', PageQuery::MAX_PAGE];
        yield 'a word' => ['abc', 1];
        yield 'digits and a word' => ['2abc', 1];
        yield 'nothing' => ['', 1];
    }

    #[DataProvider('pages')]
    public function testAPageIsKeptWithinItsBounds(int|string $asked, int $read): void
    {
        self::assertSame($read, new PageQuery($asked)->page);
    }

    public function testThePageIsTheFirstByDefault(): void
    {
        self::assertSame(1, new PageQuery()->page);
    }
}
