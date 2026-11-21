# Recurring-event calendar in the Offline Cart

Date: **2026-11-21**
Site: `backend.vaidicpujas.org` (WordPress theme `vds`)
Page: `https://backend.vaidicpujas.org/offlinecart/`

This folder is the backup + record for the recurring-event "Event Date"
calendar in the Multiple Payment Options popup. It holds the original and
fixed copies of the two files involved, so the change can be rolled back at
any time.

---

## 1. Requirement

In the Offline Cart popup, recurring events must show a **calendar** for
"Event Date". The calendar must:

- appear **only for recurring events**, never for one-off events;
- never allow a date **before today** (or before the event start date);
- never allow a date **after the event end date**;
- not allow arbitrary typed dates — the date must be chosen from the calendar.

One-off events keep their existing behaviour: the event's own start date is
shown, read-only, and no calendar is offered.

## 2. Files involved

```
wp-content/themes/vds/api_get_customSankalpas.php
wp-content/themes/vds/cartpayments/v-vds_manage_cart_offline_single_payments.php
```

- `api_get_customSankalpas.php` already returns `repeat_frequency`,
  `event_start_date` and `event_end_date` for the popup (both the
  standard-sankalpa and additional-sankalpa branches). No change was needed
  there; it is backed up for completeness.
- `cartpayments/v-vds_manage_cart_offline_single_payments.php` builds the
  popup, its "Event Date" field, and the Add-to-Cart handler.

Originals are in `backups/`, post-change copies in `fixed/`:

```
backups/wp-content/themes/vds/api_get_customSankalpas.php
backups/wp-content/themes/vds/cartpayments/v-vds_manage_cart_offline_single_payments.php
fixed/wp-content/themes/vds/api_get_customSankalpas.php
fixed/wp-content/themes/vds/cartpayments/v-vds_manage_cart_offline_single_payments.php
```

SHA-256:

```
a0c4d6fd0aace2eadfc574d82d69bc303909b085e7f714dfa257a72a567c0dec  api_get_customSankalpas.php (original = fixed)
83c802eabe3f27b108a39260e9731d89c7a3304636ac720d98a4632be499ad02  v-vds_manage_cart_offline_single_payments.php (original)
60e449b1da3ff887b0831c74d7004567346e7fab20ce156b91a8f6648bd513fb  v-vds_manage_cart_offline_single_payments.php (fixed)
```

## 3. The change (only in `v-vds_manage_cart_offline_single_payments.php`)

1. **`vdsParseEventDate()`** now parses both `YYYY-MM-DD` (database) and
   `MM/DD/YYYY` (picker display) and returns `null` for blank/placeholder
   dates such as `0000-00-00`. Previously `0000-00-00` produced a 1999 date,
   which would have made the event window invalid.

2. **`configureCustomEventDatePicker()`**
   - keeps the field `readonly` for every event type, so a random date cannot
     be typed; for recurring events the cursor becomes a pointer and a click
     opens the calendar;
   - shows a calendar button next to the field for recurring events (hidden
     for one-off events); clicking the button or the "Event Date" label also
     opens the picker;
   - computes `minDate = later of (today, event start date)` and
     `maxDate = event end date`;
   - stores that window on `#DescModal` for submit-time validation.

3. **Add to Cart (`#save`)**
   - for recurring events only, validates that the chosen date parses and lies
     within `[minDate, maxDate]`; otherwise it alerts and keeps the popup open.
   - one-off events are unaffected.

4. **Device/browser responsiveness**
   - removed the duplicate jQuery UI **1.10.0** include; the page was loading
     both WordPress's 1.12.1 and 1.10.0, and the older build could take over on
     devices where the first CDN copy was slow, breaking date selection. The
     page now uses a single version (1.12.1), with a same-version fallback from
     a second CDN if the WordPress copy fails to load.
   - the open calendar is clamped inside the visible viewport (also on resize /
     rotation), has a max height with scrolling on very short screens, and uses
     larger touch targets on touch devices and small screens.
   - the popup itself is width-limited below 800px so it fits tablets/phones.

No other function on the page is touched.

## 4. How to roll back

Copy the two files from `backups/` back over the same paths on the server
(WordPress **Appearance → Theme File Editor**, or SFTP). They are byte-for-byte
the pre-change versions.

## 5. Verification performed

- `php -l` on the modified file: no syntax errors.
- Inline page JavaScript extracted and checked with `node --check`: OK.
- Date logic checked against live event data:

  | Event | start | end | expected min / max |
  |---|---|---|---|
  | E73967 (daily) | 2026-04-01 | 2027-03-31 | today (2026-11-21) / 2027-03-31 |
  | E19892 (daily) | 2021-11-02 | `0000-00-00` | today / no upper bound |
  | one-off | — | — | read-only start date, no calendar |

- Reproduced the full flow in headless Chromium against the live site:
  search `E73967` → **Add** → calendar button appears → clicking the button or
  the field opens the picker on Nov 2026 with past days and dates after the
  event end disabled. The same run on a one-off event shows no button and no
  picker.

- Responsive checks (picker opened and a date selected successfully in each):

  | Viewport | Picker size | Result |
  |---|---|---|
  | 1440×900 (MacBook Air M1) | 280×323 | fits, selects |
  | 1366×768 (old Windows laptop) | 280×323 | fits, selects |
  | 1024×600 (small laptop) | 340×371 | fits, selects |
  | 844×390 (phone landscape, touch) | 340×374 | fits, selects |
  | 768×1024 (tablet, touch) | 280×384 | fits, selects |
  | 390×844 (phone, touch) | 340×382 | fits, selects |
  | 568×320 (very small) | 340×304 | scrolls, selects |

## 6. How to verify in the browser

1. Open `https://backend.vaidicpujas.org/offlinecart/` and hard-refresh
   (Ctrl+F5).
2. Pick a donor, search a recurring event (e.g. **E73967**, daily,
   01 Apr 2026 → 31 Mar 2027), click **Add**.
3. The Event Date field opens the calendar; dates before today and after the
   event end date are greyed out; the field cannot be typed into.
4. Repeat with a one-off event — it must show a read-only date and no calendar.

The API can also be checked directly:

```
/wp-content/themes/vds/api_get_customSankalpas.php?eventid=E73967
```

It returns `"repeat_frequency":"daily"`, `"event_start_date":"2026-04-01"`,
`"event_end_date":"2027-03-31"`.
