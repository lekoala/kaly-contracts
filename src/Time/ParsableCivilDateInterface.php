<?php

declare(strict_types=1);

namespace Kaly\Time;

/**
 * A civil date that can be built from its `YYYY-MM-DD` representation.
 *
 * `parse()` accepts the canonical form only and returns `null` for any value
 * that is not a real date: `0000-01-01`, `2026-02-31`, an offset, surrounding
 * whitespace and non-ASCII digits all yield `null`. It never throws for a
 * received value.
 *
 * The return type is `static`, so implementations declare `?static` too: PHP
 * 8.3 and 8.4 reject a `?self` implementation even when the class is final.
 */
interface ParsableCivilDateInterface extends CivilDateInterface
{
    public static function parse(string $value): ?static;
}
