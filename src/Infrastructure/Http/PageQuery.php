<?php

declare(strict_types=1);

namespace Phil\RedirectsBundle\Infrastructure\Http;

/**
 * The page of a list the query string asks for, read by `#[MapQueryString]` with `skip_invalid_attributes`: `?page=`
 * missing or not a whole number reads as the first page, a number below 1 as the first page, and a number above
 * `MAX_PAGE` as `MAX_PAGE`.
 */
final readonly class PageQuery
{
    public const int MAX_PAGE = 100_000;

    /**
     * @var int<1, self::MAX_PAGE>
     */
    public int $page;

    public function __construct(int $page = 1)
    {
        $this->page = max(1, min($page, self::MAX_PAGE));
    }
}
