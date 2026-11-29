<?php

declare(strict_types=1);

namespace Kaly\Money;

/**
 * An exact monetary amount in a currency.
 *
 * `amount()` is a decimal string in major currency units, in canonical form:
 * an optional `-` sign, then `0` or a non-zero digit followed by digits, then
 * optionally `.` and at least one digit whose last digit is not zero. There is
 * no leading zero, no `+`, exponent, grouping separator or currency symbol.
 * `"0"` is the only zero; `"-0"` is invalid. The scale is free: `"150"`,
 * `"12.99"` and `"1.234"` are all valid. Negative amounts are allowed.
 *
 * `currency()` is a three-letter uppercase code matching ISO 4217 syntax; the
 * contract does not check that the code exists in the registry.
 *
 * The contract describes a value only: storage, scale, arithmetic, rounding
 * and currency conversion stay the implementation's concern.
 */
interface MoneyInterface
{
    public function amount(): string;

    public function currency(): string;
}
