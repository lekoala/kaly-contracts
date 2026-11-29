<?php

declare(strict_types=1);

namespace Kaly\Time;

/**
 * A calendar day without a time of day or a timezone.
 *
 * `toString()` returns the canonical `YYYY-MM-DD` form: four ASCII digits for
 * the year between `0001` and `9999`, then two digits for the month, then two
 * for the day. The value is a wall-clock reading, never an instant: it carries
 * no offset, timezone or leap-second information.
 */
interface CivilDateInterface
{
    public function toString(): string;
}
