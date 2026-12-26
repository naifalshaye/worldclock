<?php

namespace Naif\WorldClock\Http\Controllers;

use Closure;
use DateTimeZone;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Throwable;

class WorldClockController
{
    /**
     * Night is shown from 18:00 until 05:59 local time.
     */
    private const NIGHT_STARTS_AT = 18;

    private const NIGHT_ENDS_AT = 6;

    /**
     * @return array<int, array{name: string, time: string, night: bool}>
     */
    public function getTimes(Request $request): array
    {
        $validated = $request->validate([
            'timezones' => ['required', 'array', 'max:50'],
            'timezones.*' => ['bail', 'required', 'string', 'max:64', $this->validTimezone()],
            'timeFormat' => ['nullable', 'string', 'max:64'],
        ]);

        $format = $validated['timeFormat'] ?? null;

        if ($format === null || $format === '') {
            $format = 'h:i:s';
        }

        $times = [];

        foreach ($validated['timezones'] as $timezone) {
            $time = Carbon::now($timezone);
            $hour = (int) $time->format('G');

            $times[] = [
                // "America/Argentina/Buenos_Aires" => "Buenos Aires", "UTC" => "UTC"
                'name' => ucwords(str_replace('_', ' ', Str::afterLast($time->getTimezone()->getName(), '/'))),
                'time' => $time->format($format),
                'night' => $hour >= self::NIGHT_STARTS_AT || $hour < self::NIGHT_ENDS_AT,
            ];
        }

        return $times;
    }

    /**
     * Accept anything PHP accepts as a timezone (identifiers are case-insensitive,
     * backward-compatible names such as "Asia/Calcutta" are allowed).
     */
    private function validTimezone(): Closure
    {
        return function (string $attribute, mixed $value, Closure $fail): void {
            if (! is_string($value)) {
                return; // reported by the "string" rule
            }

            try {
                new DateTimeZone($value);
            } catch (Throwable) {
                $fail('The :attribute must be a valid timezone.');
            }
        };
    }
}
