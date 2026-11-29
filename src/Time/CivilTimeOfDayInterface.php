<?php

declare(strict_types=1);

namespace Kaly\Time;

/**
 * A wall-clock time of day without a date or a timezone.
 *
 * `toString()` returns the canonical `HH:MM:SS` form, optionally followed by
 * `.` and 1 to 9 fraction digits with no trailing zero, and no fraction at all
 * when it is zero. Hours are `00`-`23`, minutes and seconds `00`-`59`: a leap
 * second is not represented. The value carries no offset or timezone.
 */
interface CivilTimeOfDayInterface
{
    public function toString(): string;
}
