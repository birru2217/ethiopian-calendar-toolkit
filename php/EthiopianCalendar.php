<?php

declare(strict_types=1);

namespace Biruk\EthiopianCalendar;

use DateTimeImmutable;
use DateTimeZone;
use InvalidArgumentException;

/**
 * Zero-dependency Gregorian <-> Ethiopian Calendar & Time Toolkit.
 * Supports English (en), Afaan Oromoo (om), and Amharic (am).
 */
class EthiopianCalendar
{
    private const ETHIOPIC_EPOCH = 1723856;

    public const MONTHS = [
        'en' => [
            1 => 'Meskerem', 2 => 'Tikimt', 3 => 'Hidar', 4 => 'Tahsas',
            5 => 'Tir', 6 => 'Yekatit', 7 => 'Megabit', 8 => 'Miazia',
            9 => 'Ginbot', 10 => 'Sene', 11 => 'Hamle', 12 => 'Nehase',
            13 => 'Pagume',
        ],
        'om' => [
            1 => 'Fulbaana', 2 => 'Onkololeessa', 3 => 'Sadaasa', 4 => 'Muddee',
            5 => 'Amajjii', 6 => 'Guraandhala', 7 => 'Bitootessa', 8 => 'Ebla',
            9 => 'Caamsaa', 10 => 'Waxabajjii', 11 => 'Adoolessa', 12 => 'Hagayya',
            13 => 'Qaammee',
        ],
        'am' => [
            1 => 'መስከረም', 2 => 'ጥቅምት', 3 => 'ኅዳር', 4 => 'ታኅሣሥ',
            5 => 'ጥር', 6 => 'የካቲት', 7 => 'መጋቢት', 8 => 'ሚያዝያ',
            9 => 'ግንቦት', 10 => 'ሰኔ', 11 => 'ሐምሌ', 12 => 'ነሐሴ',
            13 => 'ጳጉሜን',
        ],
    ];

    /**
     * ISO-8601 weekday index: 1 (Monday) .. 7 (Sunday)
     */
    public const WEEKDAYS = [
        'en' => [
            1 => 'Monday', 2 => 'Tuesday', 3 => 'Wednesday', 4 => 'Thursday',
            5 => 'Friday', 6 => 'Saturday', 7 => 'Sunday',
        ],
        'om' => [
            1 => 'Wiixata', 2 => 'Kibxata', 3 => 'Roobii', 4 => 'Kamiisa',
            5 => 'Jimaata', 6 => 'Sanbata', 7 => 'Dilbata',
        ],
        'am' => [
            1 => 'ሰኞ', 2 => 'ማክሰኞ', 3 => 'ረቡዕ', 4 => 'ሐሙስ',
            5 => 'ዓርብ', 6 => 'ቅዳሜ', 7 => 'እሑድ',
        ],
    ];

    public static function isEthiopianLeapYear(int $year): bool
    {
        return ($year % 4) === 3;
    }

    public static function gregorianToJdn(int $year, int $month, int $day): int
    {
        if (!checkdate($month, $day, $year)) {
            throw new InvalidArgumentException("Invalid Gregorian date: {$year}-{$month}-{$day}");
        }

        $a = intdiv(14 - $month, 12);
        $y = $year + 4800 - $a;
        $m = $month + 12 * $a - 3;

        return $day
            + intdiv(153 * $m + 2, 5)
            + 365 * $y
            + intdiv($y, 4)
            - intdiv($y, 100)
            + intdiv($y, 400)
            - 32045;
    }

    /**
     * @return array{year: int, month: int, day: int}
     */
    public static function jdnToGregorian(int $jdn): array
    {
        $a = $jdn + 32044;
        $b = intdiv(4 * $a + 3, 146097);
        $c = $a - intdiv(146097 * $b, 4);
        $d = intdiv(4 * $c + 3, 1461);
        $e = $c - intdiv(1461 * $d, 4);
        $m = intdiv(5 * $e + 2, 153);

        $day = $e - intdiv(153 * $m + 2, 5) + 1;
        $month = $m + 3 - 12 * intdiv($m, 10);
        $year = 100 * $b + $d - 4800 + intdiv($m, 10);

        return ['year' => $year, 'month' => $month, 'day' => $day];
    }

    public static function ethiopianToJdn(int $year, int $month, int $day): int
    {
        if ($month < 1 || $month > 13) {
            throw new InvalidArgumentException("Invalid Ethiopian month: {$month}");
        }
        $maxDay = ($month === 13) ? (self::isEthiopianLeapYear($year) ? 6 : 5) : 30;
        if ($day < 1 || $day > $maxDay) {
            throw new InvalidArgumentException("Invalid Ethiopian day {$day} for {$year}-{$month}");
        }

        return (self::ETHIOPIC_EPOCH + 365)
            + 365 * ($year - 1)
            + self::floorDiv($year, 4)
            + 30 * $month
            + $day
            - 31;
    }

    /**
     * @return array{year: int, month: int, day: int, formatted: string, monthName: string, weekday: string}
     */
    public static function gregorianToEthiopian(int $year, int $month, int $day, string $lang = 'en'): array
    {
        $jdn = self::gregorianToJdn($year, $month, $day);
        $r = self::floorMod($jdn - self::ETHIOPIC_EPOCH, 1461);
        $n = ($r % 365) + 365 * intdiv($r, 1460);

        $ecYear = 4 * self::floorDiv($jdn - self::ETHIOPIC_EPOCH, 1461)
            + intdiv($r, 365)
            - intdiv($r, 1460);
        $ecMonth = intdiv($n, 30) + 1;
        $ecDay = ($n % 30) + 1;

        $isoWeekday = (($jdn % 7) + 1); // JDN 0 = Monday -> ISO 1..7

        return [
            'year' => $ecYear,
            'month' => $ecMonth,
            'day' => $ecDay,
            'formatted' => sprintf('%02d/%02d/%04d', $ecDay, $ecMonth, $ecYear),
            'monthName' => self::getMonthName($ecMonth, $lang),
            'weekday' => self::getWeekdayName($isoWeekday, $lang),
        ];
    }

    /**
     * @return array{year: int, month: int, day: int, iso: string, weekday: string}
     */
    public static function ethiopianToGregorian(int $year, int $month, int $day, string $lang = 'en'): array
    {
        $jdn = self::ethiopianToJdn($year, $month, $day);
        $g = self::jdnToGregorian($jdn);
        $isoWeekday = (($jdn % 7) + 1);

        return [
            'year' => $g['year'],
            'month' => $g['month'],
            'day' => $g['day'],
            'iso' => sprintf('%04d-%02d-%02d', $g['year'], $g['month'], $g['day']),
            'weekday' => self::getWeekdayName($isoWeekday, $lang),
        ];
    }

    public static function getMonthName(int $month, string $lang = 'en'): string
    {
        $locale = self::MONTHS[$lang] ?? self::MONTHS['en'];
        return $locale[$month] ?? self::MONTHS['en'][$month] ?? '';
    }

    public static function getWeekdayName(int $isoWeekday, string $lang = 'en'): string
    {
        $locale = self::WEEKDAYS[$lang] ?? self::WEEKDAYS['en'];
        return $locale[$isoWeekday] ?? self::WEEKDAYS['en'][$isoWeekday] ?? '';
    }

    /**
     * Returns 12-hour Ethiopian time in Africa/Addis_Ababa (6-hour offset from standard 24h clock).
     *
     * @return array{hour: int, minute: int, second: int, period: string, formatted: string, timezone: string}
     */
    public static function getEthiopianTime(?DateTimeImmutable $dateTime = null, string $lang = 'en'): array
    {
        $tz = new DateTimeZone('Africa/Addis_Ababa');
        $dt = ($dateTime ?? new DateTimeImmutable('now', $tz))->setTimezone($tz);

        $hour24 = (int)$dt->format('G');
        $minute = (int)$dt->format('i');
        $second = (int)$dt->format('s');

        $etHour = ($hour24 + 6) % 12;
        if ($etHour === 0) {
            $etHour = 12;
        }

        $isDay = ($hour24 >= 6 && $hour24 < 18);
        $periods = [
            'en' => $isDay ? 'Day' : 'Night',
            'om' => $isDay ? 'Guyyaa' : 'Halkan',
            'am' => $isDay ? 'ቀን' : 'ሌሊት',
        ];
        $period = $periods[$lang] ?? $periods['en'];

        return [
            'hour' => $etHour,
            'minute' => $minute,
            'second' => $second,
            'period' => $period,
            'formatted' => sprintf('%02d:%02d:%02d %s', $etHour, $minute, $second, $period),
            'timezone' => 'Africa/Addis_Ababa',
        ];
    }

    private static function floorDiv(int $a, int $b): int
    {
        return (int)floor($a / $b);
    }

    private static function floorMod(int $a, int $b): int
    {
        return $a - $b * self::floorDiv($a, $b);
    }
}
