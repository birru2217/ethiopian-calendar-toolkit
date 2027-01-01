/**
 * Zero-dependency Gregorian <-> Ethiopian Calendar & Time Toolkit.
 * Supports English (en), Afaan Oromoo (om), and Amharic (am).
 */

const ETHIOPIC_EPOCH = 1723856;

export const MONTHS = {
  en: {
    1: 'Meskerem', 2: 'Tikimt', 3: 'Hidar', 4: 'Tahsas',
    5: 'Tir', 6: 'Yekatit', 7: 'Megabit', 8: 'Miazia',
    9: 'Ginbot', 10: 'Sene', 11: 'Hamle', 12: 'Nehase',
    13: 'Pagume',
  },
  om: {
    1: 'Fulbaana', 2: 'Onkololeessa', 3: 'Sadaasa', 4: 'Muddee',
    5: 'Amajjii', 6: 'Guraandhala', 7: 'Bitootessa', 8: 'Ebla',
    9: 'Caamsaa', 10: 'Waxabajjii', 11: 'Adoolessa', 12: 'Hagayya',
    13: 'Qaammee',
  },
  am: {
    1: 'መስከረም', 2: 'ጥቅምት', 3: 'ኅዳር', 4: 'ታኅሣሥ',
    5: 'ጥር', 6: 'የካቲት', 7: 'መጋቢት', 8: 'ሚያዝያ',
    9: 'ግንቦት', 10: 'ሰኔ', 11: 'ሐምሌ', 12: 'ነሐሴ',
    13: 'ጳጉሜን',
  },
};

export const WEEKDAYS = {
  en: {
    1: 'Monday', 2: 'Tuesday', 3: 'Wednesday', 4: 'Thursday',
    5: 'Friday', 6: 'Saturday', 7: 'Sunday',
  },
  om: {
    1: 'Wiixata', 2: 'Kibxata', 3: 'Roobii', 4: 'Kamiisa',
    5: 'Jimaata', 6: 'Sanbata', 7: 'Dilbata',
  },
  am: {
    1: 'ሰኞ', 2: 'ማክሰኞ', 3: 'ረቡዕ', 4: 'ሐሙስ',
    5: 'ዓርብ', 6: 'ቅዳሜ', 7: 'እሑድ',
  },
};

const pad2 = (n) => String(n).padStart(2, '0');
const pad4 = (n) => String(n).padStart(4, '0');
const floorDiv = (a, b) => Math.floor(a / b);
const floorMod = (a, b) => a - b * floorDiv(a, b);

export function isEthiopianLeapYear(year) {
  return floorMod(year, 4) === 3;
}

export function gregorianToJdn(year, month, day) {
  const probe = new Date(Date.UTC(year, month - 1, day));
  if (
    probe.getUTCFullYear() !== year ||
    probe.getUTCMonth() + 1 !== month ||
    probe.getUTCDate() !== day
  ) {
    throw new RangeError(`Invalid Gregorian date: ${year}-${month}-${day}`);
  }

  const a = floorDiv(14 - month, 12);
  const y = year + 4800 - a;
  const m = month + 12 * a - 3;

  return (
    day +
    floorDiv(153 * m + 2, 5) +
    365 * y +
    floorDiv(y, 4) -
    floorDiv(y, 100) +
    floorDiv(y, 400) -
    32045
  );
}

export function jdnToGregorian(jdn) {
  const a = jdn + 32044;
  const b = floorDiv(4 * a + 3, 146097);
  const c = a - floorDiv(146097 * b, 4);
  const d = floorDiv(4 * c + 3, 1461);
  const e = c - floorDiv(1461 * d, 4);
  const m = floorDiv(5 * e + 2, 153);

  const day = e - floorDiv(153 * m + 2, 5) + 1;
  const month = m + 3 - 12 * floorDiv(m, 10);
  const year = 100 * b + d - 4800 + floorDiv(m, 10);

  return { year, month, day };
}

export function ethiopianToJdn(year, month, day) {
  if (month < 1 || month > 13) {
    throw new RangeError(`Invalid Ethiopian month: ${month}`);
  }
  const maxDay = month === 13 ? (isEthiopianLeapYear(year) ? 6 : 5) : 30;
  if (day < 1 || day > maxDay) {
    throw new RangeError(`Invalid Ethiopian day ${day} for ${year}-${month}`);
  }

  return (
    ETHIOPIC_EPOCH +
    365 +
    365 * (year - 1) +
    floorDiv(year, 4) +
    30 * month +
    day -
    31
  );
}

export function getMonthName(month, lang = 'en') {
  const locale = MONTHS[lang] || MONTHS.en;
  return locale[month] || MONTHS.en[month] || '';
}

export function getWeekdayName(isoWeekday, lang = 'en') {
  const locale = WEEKDAYS[lang] || WEEKDAYS.en;
  return locale[isoWeekday] || WEEKDAYS.en[isoWeekday] || '';
}

export function gregorianToEthiopian(year, month, day, lang = 'en') {
  const jdn = gregorianToJdn(year, month, day);
  const r = floorMod(jdn - ETHIOPIC_EPOCH, 1461);
  const n = (r % 365) + 365 * floorDiv(r, 1460);

  const ecYear =
    4 * floorDiv(jdn - ETHIOPIC_EPOCH, 1461) +
    floorDiv(r, 365) -
    floorDiv(r, 1460);
  const ecMonth = floorDiv(n, 30) + 1;
  const ecDay = (n % 30) + 1;
  const isoWeekday = (jdn % 7) + 1;

  return {
    year: ecYear,
    month: ecMonth,
    day: ecDay,
    formatted: `${pad2(ecDay)}/${pad2(ecMonth)}/${pad4(ecYear)}`,
    monthName: getMonthName(ecMonth, lang),
    weekday: getWeekdayName(isoWeekday, lang),
  };
}

export function ethiopianToGregorian(year, month, day, lang = 'en') {
  const jdn = ethiopianToJdn(year, month, day);
  const g = jdnToGregorian(jdn);
  const isoWeekday = (jdn % 7) + 1;

  return {
    year: g.year,
    month: g.month,
    day: g.day,
    iso: `${pad4(g.year)}-${pad2(g.month)}-${pad2(g.day)}`,
    weekday: getWeekdayName(isoWeekday, lang),
  };
}

export function getEthiopianTime(date = new Date(), lang = 'en') {
  const parts = new Intl.DateTimeFormat('en-GB', {
    timeZone: 'Africa/Addis_Ababa',
    hour: '2-digit',
    minute: '2-digit',
    second: '2-digit',
    hour12: false,
  }).formatToParts(date);

  const map = Object.fromEntries(parts.map((p) => [p.type, Number(p.value)]));
  const hour24 = map.hour === 24 ? 0 : map.hour;
  const minute = map.minute;
  const second = map.second;

  let etHour = (hour24 + 6) % 12;
  if (etHour === 0) etHour = 12;

  const isDay = hour24 >= 6 && hour24 < 18;
  const periods = {
    en: isDay ? 'Day' : 'Night',
    om: isDay ? 'Guyyaa' : 'Halkan',
    am: isDay ? 'ቀን' : 'ሌሊት',
  };
  const period = periods[lang] || periods.en;

  return {
    hour: etHour,
    minute,
    second,
    period,
    formatted: `${pad2(etHour)}:${pad2(minute)}:${pad2(second)} ${period}`,
    timezone: 'Africa/Addis_Ababa',
  };
}

export default {
  MONTHS,
  WEEKDAYS,
  isEthiopianLeapYear,
  gregorianToJdn,
  jdnToGregorian,
  ethiopianToJdn,
  gregorianToEthiopian,
  ethiopianToGregorian,
  getMonthName,
  getWeekdayName,
  getEthiopianTime,
};
