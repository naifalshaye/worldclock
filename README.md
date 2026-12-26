# World Clock
A Laravel Nova card to display world clock

## Requirements

- PHP 8.2+
- Laravel 12 or 13
- Laravel Nova 5

## Installation:

You can install the package in to a Laravel app that uses Nova via composer:

```bash
composer require naif/world-clock
```

## Usage:
Add the card to a dashboard, e.g. app/Nova/Dashboards/Main.php (or to a resource's `cards()` method):

```php
namespace App\Nova\Dashboards;

use Laravel\Nova\Dashboards\Main as Dashboard;
use Naif\WorldClock\WorldClock;

class Main extends Dashboard
{
    public function cards(): array
    {
        return [
            (new WorldClock())
                ->timezones([
                    'Asia/Tokyo',
                    'Asia/Dubai',
                    'America/New_York',
                    'America/Los_Angeles',
                ])
                ->timeFormat('h:i') //Optional PHP date() format, default is: 'h:i:s'
                ->updatePeriod(1000), //Optional refresh period in milliseconds, default and minimum is 1000 ms = 1 second
        ];
    }
}
```

- `timezones()` takes up to 50 PHP timezone identifiers (see [the list](https://www.php.net/manual/en/timezones.php)); the card shows an error for an unknown timezone.
- The sun or moon next to each time shows whether it is day (06:00 to 17:59) or night (18:00 to 05:59) in that timezone.
- Every refresh is one request to your server per open dashboard, so use a longer `updatePeriod()` (e.g. `60000` with `timeFormat('h:i')`) when you don't display seconds. The card does not refresh while the browser tab is hidden, and after a failed request it waits longer before trying again.
- The card's endpoint (`/nova-vendor/world-clock/get_times`) is only available to users who can access Nova.

<img src="https://raw.githubusercontent.com/naifalshaye/worldclock/master/screenshots/screenshot.png" width="350">

## Upgrading from 1.x

2.0 needs PHP 8.2+, Laravel 12 or 13 and Nova 5. If your app is on Nova 1-3, stay on 1.x (`composer require naif/world-clock:^1.7`).

1. Run `composer require naif/world-clock:^2.0`.
2. Move the card from the `cards()` method in app/Providers/NovaServiceProvider.php to a dashboard's `cards()` method, as shown above. Nova 4 and later don't use `NovaServiceProvider::cards()`.
3. `timezones()`, `timeFormat()` and `updatePeriod()` take the same values as before. What changed:
   - The card's endpoint needs a logged-in user who passes your `viewNova` gate.
   - An unknown timezone, or more than 50, shows an error in the card instead of a server error.
   - `updatePeriod()` defaults to 1000 ms, and shorter periods are raised to 1000 ms. The card stops refreshing when you leave the dashboard.
   - Each city gets its own sun or moon, and night is 18:00 to 05:59 local time.
   - City names come from the last part of the timezone: `America/Argentina/Buenos_Aires` shows as "Buenos Aires" and `UTC` as "UTC".
   - The card no longer loads its own stylesheet or Font Awesome; the sun and moon are Nova's icons.

## Development

The compiled assets in `dist/` are built with [laravel/nova-devtool](https://github.com/laravel/nova-devtool):

```bash
composer install   # needs your Nova credentials for nova.laravel.com
npm install        # installs laravel-nova-devtool from vendor/laravel/nova-devtool
npm run prod
```

## Credits
[Abdullah Algethami](https://twitter.com/3bdo3tb)

## Support:
naif@naif.io

https://www.linkedin.com/in/naif

## License:
The MIT License (MIT). Please see [License File](LICENSE) for more information.
