<?php

declare(strict_types=1);

namespace Kaly\Time;

/**
 * A civil date and time that can be built from its HTTP representation.
 *
 * `parse()` accepts `<date>T<time>`, where the date is `YYYY-MM-DD` and the
 * time is one of the `CivilTimeOfDay` forms, and returns `null` for anything
 * else: a space separator, an offset, `Z`, a timezone suffix or an impossible
 * calendar value all yield `null`. It never throws for a received value. The
 * canonical `toString()` always carries seconds.
 *
 * The return type is `static`, so implementations declare `?static` too: PHP
 * 8.3 and 8.4 reject a `?self` implementation even when the class is final.
 */
interface ParsableCivilDateTimeInterface extends CivilDateTimeInterface
{
    public static function parse(string $value): ?static;
}
