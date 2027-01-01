import assert from 'node:assert/strict';
import {
  gregorianToEthiopian,
  ethiopianToGregorian,
  isEthiopianLeapYear,
  getEthiopianTime,
} from '../js/ethiopian-calendar.js';

let passed = 0;
function check(actual, expected, label) {
  assert.equal(actual, expected, label);
  passed++;
}

// 1. Key date: 2026-12-17 -> 08/04/2019
const d1 = gregorianToEthiopian(2026, 12, 17, 'en');
check(d1.formatted, '08/04/2019', '2026-12-17 formatted');
check(d1.monthName, 'Tahsas', '2026-12-17 EN month');

const d1Om = gregorianToEthiopian(2026, 12, 17, 'om');
check(d1Om.monthName, 'Muddee', '2026-12-17 OM month');

const d1Am = gregorianToEthiopian(2026, 12, 17, 'am');
check(d1Am.monthName, 'ታኅሣሥ', '2026-12-17 AM month');

// 2. Enkutatash 2019 EC -> 2026-09-11
const ny2019 = gregorianToEthiopian(2026, 9, 11, 'en');
check(ny2019.formatted, '01/01/2019', 'Enkutatash 2019 formatted');
check(ethiopianToGregorian(2019, 1, 1).iso, '2026-09-11', 'Enkutatash 2019 round-trip');

// 3. Ethiopian Leap Year Pagume 6 (2019 EC)
check(isEthiopianLeapYear(2019), true, '2019 EC leap year');
check(ethiopianToGregorian(2019, 13, 6).iso, '2027-09-11', 'Pagume 6, 2019 -> 2027-09-11');
check(gregorianToEthiopian(2027, 9, 12, 'om').formatted, '01/01/2020', 'Enkutatash 2020 after leap Pagume');

// 4. Ethiopian 12-hour time helper (07:30 EAT = 04:30 UTC -> 01:30 Day / Guyyaa)
const morningUtc = new Date('2026-12-17T04:30:00Z');
check(getEthiopianTime(morningUtc, 'om').formatted, '01:30:00 Guyyaa', '07:30 EAT in Afaan Oromoo');

console.log(`JS tests passed: ${passed}/${passed}`);
