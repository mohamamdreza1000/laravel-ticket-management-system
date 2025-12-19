<?php

namespace App\Helpers;

use Carbon\Carbon;

class I18n
{
    /**
     * Convert string datetime into human readable datetime.
     */
    public static function formatHumanDate(Carbon $datetime): string
    {
        $now = now();

        $minutes = $datetime->diffInMinutes($now);

        if ($minutes < 60) {
            return self::formatPersianNumber(floor($minutes)) . ' ' . __('minutes_ago');
        }

        $hours = $datetime->diffInHours($now);

        if ($hours < 24) {
            return self::formatPersianNumber(floor($hours)) . ' ' . __('hours_ago');
        }

        $days = $datetime->diffInDays($now);

        if ($days < 7) {
            return self::formatPersianNumber(floor($days)) . ' ' . __('days_ago');
        }

        return self::formatPersianDate($datetime);
    }

    /**
     * Convert string datetime using php intl extension.
     */
    public static function formatPersianDate(
        string $datetime,
        ?string $format = null,
        bool $englishNumbers = false
    ): string {
        // Make sure it's a DateTime object
        $datetime = new \DateTime($datetime);
        $timezone = 'Asia/Tehran';

        if (app()->isLocale('fa') === false) {
            $datetime->setTimezone(new \DateTimeZone($timezone));

            return $datetime->format('F j, Y, H:i');
        }

        // Persian calendar formatter
        $formatter = new \IntlDateFormatter(
            'fa_IR@calendar=persian' . ($englishNumbers === true ? ';numbers=latn' : ''),
            \IntlDateFormatter::MEDIUM,
            \IntlDateFormatter::SHORT,
            $timezone,
            \IntlDateFormatter::TRADITIONAL
        );

        if (empty($format) === false) {
            $formatter->setPattern($format);
        }

        // Return formatted date
        return $formatter->format($datetime);
    }

    /**
    * Convert digits to Persian numbers.
    */
    public static function formatPersianNumber(string $number): string
    {
        if (app()->isLocale('fa') === false) {
            return $number;
        }

        return str_replace(
            ['0','1','2','3','4','5','6','7','8','9'],
            ['۰','۱','۲','۳','۴','۵','۶','۷','۸','۹'],
            $number
        );
    }
}
