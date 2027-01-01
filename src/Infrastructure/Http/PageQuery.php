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

    public function __construct(int|string $page = 1)
    {
        // The Serializer refuses a string of digits past PHP_INT_MAX as an integer: it is read here, and bounded.
        $this->page = ctype_digit((string) $page) ? max(1, min((int) $page, self::MAX_PAGE)) : 1;
    }
}
