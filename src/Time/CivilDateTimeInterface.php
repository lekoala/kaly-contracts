<?php

declare(strict_types=1);

namespace Kaly\Time;

/**
 * A wall-clock date and time without a timezone.
 *
 * `toString()` returns `YYYY-MM-DDTHH:MM:SS`, optionally followed by `.` and
 * 1 to 9 fraction digits with no trailing zero, and no fraction at all when it
 * is zero. The date and time parts follow their own contract; the separator is
 * always `T`. The value carries no offset or timezone.
 */
interface CivilDateTimeInterface
{
    public function toString(): string;
}
