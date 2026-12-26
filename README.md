## Nova Saudi ID Number validation field

Saudi national ID (starts with `1`) and Iqama (starts with `2`) number validation field for Laravel Nova.

The number is checked in the browser when the input loses focus, **and on the server** when the form is
saved (10 digits, starting with 1 or 2, valid Luhn checksum), so invalid numbers can no longer be stored.
Empty values are allowed unless the field is `required`.

## Requirements
- PHP 8.2 or higher
- Laravel 12 or 13
- Laravel Nova 5

Nova 3 is only supported by the `1.x` release (browser-side check only).

## Installation

You can install the package into a Laravel app that uses Nova via composer:

```bash
composer require naif/saudi_id_number
```

## Usage:
Add the below to Nova/User.php resource:

```php
use Naif\SaudiIdNumber\SaudiIdNumber;

SaudiIdNumber::make('National ID', 'id_number')
    ->rules('required'),
```

Leave out `required` (or use `nullable`) to make the field optional. Any rules you add with `rules()`,
`creationRules()` or `updateRules()` run together with the ID check.

The validation rule can also be used on its own, e.g. in a form request:

```php
use Naif\SaudiIdNumber\Rules\ValidSaudiIdNumber;

$request->validate([
    'id_number' => ['required', new ValidSaudiIdNumber],
]);

ValidSaudiIdNumber::passes('1000000008'); // true
ValidSaudiIdNumber::type('2000000006');   // 2 (resident / Iqama)
```

## Upgrading from 1.x

```bash
composer require naif/saudi_id_number:^2.0
```

- 2.0 needs PHP 8.2+, Laravel 12 or 13 and Nova 5. Stay on 1.x for Nova 3.
- The number is now checked on the server as well. In 1.x an invalid number only showed a message in the
  browser and the form still saved it. In 2.0 saving an invalid number fails with a validation error
  (HTTP 422) and nothing is stored.
- Records that already hold an invalid number have to be fixed or cleared before they can be saved again.
- The server-side check can't be turned off. If a column also holds other kinds of numbers, use Nova's
  `Text` field for it instead.
- `->rules('min:10', 'max:10')` from the 1.x README is no longer needed: the check covers the length.

## Testing

```bash
composer install   # requires your Nova credentials
composer test
```

## Building the assets

```bash
composer install            # installs laravel/nova-devtool (requires your Nova credentials)
npm install
npm run prod
```

## Credits
[Abdul-Aziz Al-Oraij](https://aziz.oraij.com/)

## Support:
naif@naif.io

https://www.linkedin.com/in/naif

## License
The MIT License (MIT). Please see [License File](LICENSE) for more information.
