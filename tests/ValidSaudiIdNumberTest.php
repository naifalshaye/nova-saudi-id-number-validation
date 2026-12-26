<?php

namespace Naif\SaudiIdNumber\Tests;

use Illuminate\Translation\ArrayLoader;
use Illuminate\Translation\Translator;
use Illuminate\Validation\Factory;
use Naif\SaudiIdNumber\Rules\ValidSaudiIdNumber;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class ValidSaudiIdNumberTest extends TestCase
{
    /**
     * Valid numbers: check digits derived with a textbook (right-to-left) Luhn implementation.
     */
    public static function validNumbers(): array
    {
        return array_map(fn ($id) => [$id], [
            '1000000008', '1050412343', '1122334459', '1234567897', '1999999996',
            '2000000006', '2123456788', '2543219873', '2876543212', '2999999994',
        ]);
    }

    public static function invalidNumbers(): array
    {
        return [
            // Wrong check digit.
            ['1000000009'], ['1050412344'], ['1234567898'], ['2000000007'], ['2999999995'],
            // Luhn-valid, but does not start with 1 or 2.
            ['0000000000'], ['3000000004'], ['4123456784'], ['7123456787'], ['9999999999'],
            // Wrong length (10004 and 100000000000 pass the Luhn checksum).
            ['10004'], ['100000000'], ['10000000008'], ['100000000000'],
            // Not (only) ASCII digits.
            ['1abcdefghi'], ['100000000a'], ['1 00000008'], ['1000-00000'], ['+100000008'],
            ['1000000008 '], [' 1000000008'], ["1000000008\n"], ['١٠٠٠٠٠٠٠٠٨'],
            // Not a string / int.
            [1000000008.0], [true], [['1000000008']], [null],
        ];
    }

    #[DataProvider('validNumbers')]
    public function test_valid_numbers_pass(string $id): void
    {
        $this->assertTrue(ValidSaudiIdNumber::passes($id));
        $this->assertTrue($this->validate($id));
    }

    #[DataProvider('invalidNumbers')]
    public function test_invalid_numbers_fail(mixed $id): void
    {
        $this->assertFalse(ValidSaudiIdNumber::passes($id));
    }

    public function test_integers_are_accepted(): void
    {
        $this->assertTrue(ValidSaudiIdNumber::passes(1000000008));
        $this->assertFalse(ValidSaudiIdNumber::passes(1000000009));
    }

    public function test_type_is_derived_from_the_first_digit(): void
    {
        $this->assertSame(1, ValidSaudiIdNumber::type('1000000008'));
        $this->assertSame(2, ValidSaudiIdNumber::type('2000000006'));
        $this->assertNull(ValidSaudiIdNumber::type('3000000004'));
    }

    public function test_validator_reports_a_message_for_invalid_numbers(): void
    {
        $validator = $this->factory()->make(['id_number' => '3000000004'], ['id_number' => [new ValidSaudiIdNumber]]);

        $this->assertTrue($validator->fails());
        $this->assertSame('The id number must be a valid Saudi ID or Iqama number.', $validator->errors()->first('id_number'));
    }

    public function test_empty_values_are_left_to_the_required_rule(): void
    {
        $this->assertTrue($this->validate(''));
        $this->assertTrue($this->validate(null));
        $this->assertFalse($this->factory()->make(['id_number' => ''], ['id_number' => ['required', new ValidSaudiIdNumber]])->passes());
    }

    protected function validate(mixed $value): bool
    {
        return $this->factory()->make(['id_number' => $value], ['id_number' => [new ValidSaudiIdNumber]])->passes();
    }

    protected function factory(): Factory
    {
        return new Factory(new Translator(new ArrayLoader, 'en'));
    }
}
