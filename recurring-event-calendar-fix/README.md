# Recurring-event calendar in the Offline Cart

Date: **2026-11-21**
Site: `backend.vaidicpujas.org` (WordPress theme `vds`)
Page: `https://backend.vaidicpujas.org/offlinecart/`

This folder is the backup + record for the recurring-event "Event Date"
calendar in the Multiple Payment Options popup. It holds the original
(pre-change) copies of the two files involved, so the change can be rolled
back at any time.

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
  standard-sankalpa and additional-sankalpa branches).
- `cartpayments/v-vds_manage_cart_offline_single_payments.php` builds the
  popup and its "Event Date" field.

Originals are in `backups/`:

```
backups/wp-content/themes/vds/api_get_customSankalpas.php
backups/wp-content/themes/vds/cartpayments/v-vds_manage_cart_offline_single_payments.php
```

SHA-256 of the originals:

```
a0c4d6fd0aace2eadfc574d82d69bc303909b085e7f714dfa257a72a567c0dec  api_get_customSankalpas.php
83c802eabe3f27b108a39260e9731d89c7a3304636ac720d98a4632be499ad02  v-vds_manage_cart_offline_single_payments.php
```

## 3. How to roll back

Copy the two files from `backups/` back over the same paths on the server
(WordPress **Appearance → Theme File Editor**, or SFTP). They are byte-for-byte
the pre-change versions.

## 4. How to verify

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
