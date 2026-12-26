# World Clock

> **Not supported anymore.** This package is no longer maintained and will not receive updates.
> It had only 23 installs in the past year, so it is no longer worth maintaining. Please use interaction-design-foundation/nova-worldclock-card instead.

A Laravel Nova card to display world clock

## Installation:

You can install the package in to a Laravel app that uses Nova via composer:

```bash
composer require naif/world-clock
```

## Usage:
Add the below to app/Providers/NovaServiceProvder.php

```php
namespace App\Providers;

[...]

use Naif\WorldClock\WorldClock;

class NovaServiceProvider extends NovaApplicationServiceProvider
{

[...]

  public function card()
  {
      return [
         (new WorldClock())
            ->timezones([
                'Asia/Tokyo',
                'Asia/Dubai',
                'America/new_york',
                'America/los_angeles',
            ])
            ->timeFormat('h:i') //Optional time format default is: 'h:i:s'
            ->updatePeriod(1000) //Optional to set updating time period in millisecond default is 1000 ms = 1 second
      ];
  }

[...]

}

```

<img src="https://raw.githubusercontent.com/naifalshaye/worldclock/master/screenshots/screenshot.png" width="350">


## Credits
[Abdullah Algethami](https://twitter.com/3bdo3tb)

## Support:
naif@naif.io

https://www.linkedin.com/in/naif

## License:
The MIT License (MIT). Please see [License File](LICENSE.md) for more information.
