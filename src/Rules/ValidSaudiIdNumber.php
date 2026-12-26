<?php

namespace Naif\SaudiIdNumber\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * Saudi national ID (starts with 1) / Iqama (starts with 2) number:
 * exactly 10 ASCII digits whose Luhn checksum is valid.
 */
class ValidSaudiIdNumber implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        // Empty input (null after ConvertEmptyStringsToNull) is left to "required" / "nullable".
        if ($value === null || $value === '') {
            return;
        }

        if (! static::passes($value)) {
            $fail('The :attribute must be a valid Saudi ID or Iqama number.');
        }
    }

    /**
     * Determine whether the value is a valid Saudi ID / Iqama number.
     */
    public static function passes(mixed $value): bool
    {
        if (is_int($value)) {
            $value = (string) $value;
        }

        if (! is_string($value) || preg_match('/^[12][0-9]{9}\z/', $value) !== 1) {
            return false;
        }

        $sum = 0;

        for ($i = 0; $i < 10; $i++) {
            $digit = (int) $value[$i];

            if ($i % 2 === 0) {
                // Double every other digit starting with the first one (Luhn) and add its digits.
                $doubled = $digit * 2;
                $sum += intdiv($doubled, 10) + $doubled % 10;
            } else {
                $sum += $digit;
            }
        }

        return $sum % 10 === 0;
    }

    /**
     * The "type" encoded in the first digit: 1 = Saudi citizen, 2 = resident (Iqama), null = invalid.
     */
    public static function type(mixed $value): ?int
    {
        return static::passes($value) ? (int) ((string) $value)[0] : null;
    }
}
