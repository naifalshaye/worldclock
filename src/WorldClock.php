<?php

namespace Naif\WorldClock;

use Laravel\Nova\Card;

class WorldClock extends Card
{
    /**
     * The width of the card (1/3, 1/2, or full).
     *
     * @var string
     */
    public $width = '1/3';

    /**
     * Get the component name for the element.
     *
     * @return string
     */
    public function component()
    {
        return 'world-clock';
    }

    /**
     * Timezone identifiers to display, e.g. ['Asia/Tokyo', 'America/New_York'].
     *
     * @param  array<int, string>  $timezones
     * @return $this
     */
    public function timezones($timezones)
    {
        return $this->withMeta([
            'timezones' => $timezones,
        ]);
    }

    /**
     * PHP date() format used to render the time, default 'h:i:s'.
     *
     * @param  string  $timeFormat
     * @return $this
     */
    public function timeFormat($timeFormat)
    {
        return $this->withMeta([
            'timeFormat' => $timeFormat,
        ]);
    }

    /**
     * Refresh period in milliseconds (default and minimum: 1000).
     *
     * @param  int  $ms
     * @return $this
     */
    public function updatePeriod($ms = 1000)
    {
        return $this->withMeta([
            'ms' => $ms,
        ]);
    }
}
