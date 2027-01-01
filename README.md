<div align="center">

# 📅 Ethiopian Calendar Toolkit

*Zero-dependency Gregorian ↔ Ethiopian Calendar converter & `Africa/Addis_Ababa` 12-hour time helper for PHP & JavaScript.*

<p>
  <img src="https://img.shields.io/badge/Zero%20Dependencies-100%25-10b981?style=for-the-badge" alt="Zero Dependencies" />
  <img src="https://img.shields.io/badge/PHP-7.4%2B%20%7C%208.x-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP" />
  <img src="https://img.shields.io/badge/JavaScript-ESM-F7DF1E?style=for-the-badge&logo=javascript&logoColor=000" alt="JavaScript" />
  <img src="https://img.shields.io/badge/i18n-EN%20%7C%20OM%20%7C%20%E1%8A%A0%E1%88%9B-D4AF37?style=for-the-badge" alt="EN OM AM" />
  <img src="https://img.shields.io/badge/License-MIT-00FF9D?style=for-the-badge" alt="MIT License" />
</p>

</div>

---

## ✨ Features

- **Exact JDN Conversion:** Accurate `gregorianToEthiopian` & `ethiopianToGregorian` math including **Enkutatash** and **Pagume 6 leap years**.
- **3-Language Localization:** Built-in month & weekday names in **English (`en`)**, **Afaan Oromoo (`om`)**, and **Amharic (`am`)**.
- **Ethiopian 12-Hour Clock:** `getEthiopianTime()` formats `Africa/Addis_Ababa` time with localized day/night labels (`Day`/`Night`, `Guyyaa`/`Halkan`, `ቀን`/`ሌሊት`).
- **Dual Runtime, Zero Dependencies:** Drop `php/EthiopianCalendar.php` or `js/ethiopian-calendar.js` straight into any project.

---

## 🚀 Usage

### PHP (`php/EthiopianCalendar.php`)

```php
<?php
require_once 'php/EthiopianCalendar.php';

use Biruk\EthiopianCalendar\EthiopianCalendar;

$ec = EthiopianCalendar::gregorianToEthiopian(2026, 12, 17, 'om');
// ['year' => 2019, 'month' => 4, 'day' => 8, 'formatted' => '08/04/2019', 'monthName' => 'Muddee', 'weekday' => 'Kamiisa']

$gr = EthiopianCalendar::ethiopianToGregorian(2019, 1, 1);
// ['year' => 2026, 'month' => 9, 'day' => 11, 'iso' => '2026-09-11', 'weekday' => 'Friday']

$time = EthiopianCalendar::getEthiopianTime(null, 'am');
// ['formatted' => '03:15:00 ቀን', 'timezone' => 'Africa/Addis_Ababa', ...]
```

### JavaScript (`js/ethiopian-calendar.js`)

```js
import {
  gregorianToEthiopian,
  ethiopianToGregorian,
  getEthiopianTime,
} from './js/ethiopian-calendar.js';

console.log(gregorianToEthiopian(2026, 12, 17, 'en'));
// { year: 2019, month: 4, day: 8, formatted: '08/04/2019', monthName: 'Tahsas', weekday: 'Thursday' }

console.log(gregorianToEthiopian(2026, 12, 17, 'am'));
// { year: 2019, month: 4, day: 8, formatted: '08/04/2019', monthName: 'ታኅሣሥ', weekday: 'ሐሙስ' }

console.log(ethiopianToGregorian(2019, 13, 6));
// { year: 2027, month: 9, day: 11, iso: '2027-09-11', weekday: 'Saturday' }
```

---

## 🧪 Run Tests

```bash
php tests/test.php
node tests/test.js
```

---

## ⭐ Support & Contribute

If this toolkit helps your Ethiopian web or mobile project:
- **⭐ Star this repository** so other developers can find it!
- **Follow [@birru2217](https://github.com/birru2217)** for more practical open-source tools & production systems.
- Pull requests and issues are warmly welcome under the [MIT License](./LICENSE).
