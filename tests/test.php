<?php

declare(strict_types=1);

require_once __DIR__ . '/../php/EthiopianCalendar.php';

use Biruk\EthiopianCalendar\EthiopianCalendar;

$passed = 0;

function assertSameValue($expected, $actual, string $label): void
{
    global $passed;
    if ($expected !== $actual) {
        fwrite(STDERR, "FAIL [{$label}]: expected " . var_export($expected, true) . ", got " . var_export($actual, true) . PHP_EOL);
        exit(1);
    }
    $passed++;
}

// 1. Key date: 2026-12-17 -> 08/04/2019 (Tahsas / Muddee / ታኅሣሥ)
$d1 = EthiopianCalendar::gregorianToEthiopian(2026, 12, 17, 'en');
assertSameValue('08/04/2019', $d1['formatted'], '2026-12-17 formatted');
assertSameValue('Tahsas', $d1['monthName'], '2026-12-17 EN month');

$d1Om = EthiopianCalendar::gregorianToEthiopian(2026, 12, 17, 'om');
assertSameValue('Muddee', $d1Om['monthName'], '2026-12-17 OM month');

$d1Am = EthiopianCalendar::gregorianToEthiopian(2026, 12, 17, 'am');
assertSameValue('ታኅሣሥ', $d1Am['monthName'], '2026-12-17 AM month');

// 2. Enkutatash (Ethiopian New Year) 2019 EC -> 2026-09-11
$ny2019 = EthiopianCalendar::gregorianToEthiopian(2026, 9, 11, 'en');
assertSameValue('01/01/2019', $ny2019['formatted'], 'Enkutatash 2019 formatted');
assertSameValue('Meskerem', $ny2019['monthName'], 'Enkutatash 2019 month');

$ny2019Back = EthiopianCalendar::ethiopianToGregorian(2019, 1, 1);
assertSameValue('2026-09-11', $ny2019Back['iso'], 'Enkutatash 2019 round-trip');

// 3. Ethiopian Leap Year Pagume 6 (2019 EC is a leap year: 2019 % 4 === 3)
assertSameValue(true, EthiopianCalendar::isEthiopianLeapYear(2019), '2019 EC leap year');
$pagume6 = EthiopianCalendar::ethiopianToGregorian(2019, 13, 6);
assertSameValue('2027-09-11', $pagume6['iso'], 'Pagume 6, 2019 -> 2027-09-11');

$ny2020 = EthiopianCalendar::gregorianToEthiopian(2027, 9, 12, 'om');
assertSameValue('01/01/2020', $ny2020['formatted'], 'Enkutatash 2020 after leap Pagume');
assertSameValue('Fulbaana', $ny2020['monthName'], 'Enkutatash 2020 OM month');

// 4. Ethiopian 12-hour time helper (07:30 EAT -> 01:30 Day / Guyyaa)
$morning = new DateTimeImmutable('2026-12-17 07:30:00', new DateTimeZone('Africa/Addis_Ababa'));
$etTime = EthiopianCalendar::getEthiopianTime($morning, 'om');
assertSameValue('01:30:00 Guyyaa', $etTime['formatted'], '07:30 EAT in Afaan Oromoo');

echo "PHP tests passed: {$passed}/{$passed}" . PHP_EOL;
