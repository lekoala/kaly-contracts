<?php

declare(strict_types=1);

namespace Kaly\Time;

/**
 * A civil time of day that can be built from its HTTP representation.
 *
 * `parse()` accepts `HH:MM`, `HH:MM:SS` and `HH:MM:SS.f{1,9}`, and returns
 * `null` for anything else: `24:00`, `14:60`, a leap second `60`, `12:30 PM`,
 * an offset or surrounding whitespace all yield `null`. It never throws for a
 * received value. `HH:MM` is normalized, so the canonical `toString()` always
 * carries seconds.
 *
 * The return type is `static`, so implementations declare `?static` too: PHP
 * 8.3 and 8.4 reject a `?self` implementation even when the class is final.
 */
interface ParsableCivilTimeOfDayInterface extends CivilTimeOfDayInterface
{
    public static function parse(string $value): ?static;
}
