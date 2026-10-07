# Fix: Edit Event summary always shows "Non GST Event"

Live page: `https://backend.vaidicpujas.org/edit?transid=<id>`
("Saved Data after Edit of an Event")
WordPress theme: `vds` (active theme on both `backend.vaidicpujas.org` and the
old test server `vdstest.vaidicpujas.in`).

This folder holds the **original (pre-change)** copy of the file that was
changed, so the change can be rolled back at any time.

---

## 1. The bug (symptom)

After saving an event on the **Edit** page, the read-only summary at the bottom
shows the GST line:

```
GST Event : No ! This is a Non GST Event
```

…even when the event's Category is one that IS GST (e.g. `Weddings`,
`Jyotish`, `Vastu`, `Gaushala`), or the Seva is `Milk`.

Example (live, event id `86521`, `private / Weddings / Services`):

| Page | URL | GST line |
|---|---|---|
| Create result ("Submit Request") | `/create_event/` | **Yes ! GST event** (correct) |
| Edit result ("Update Event") | `/edit?transid=86521` | **No ! This is a Non GST Event** (wrong) |

The two screens are produced by **two different theme files**. Only the Create
file calculated the flag; the Edit file did not.

## 2. Root cause

Two theme files render the same "GST Event :" block, and the actual flag is a
PHP variable `$gst_event`:

- `wp-content/themes/vds/events/f-createEvents.php` — the __Create__ handler.
  It **calculates** the flag and saves it:

  ```php
  $gst_event = 0;
  if ($sub_purpose == 'Milk') { $gst_event = 1; }
  if ( $purpose == "Jyotish" || $purpose == "Vastu" || $purpose == "Weddings" || $purpose == "Gaushala" ) {
      $gst_event = 1;
  }
  ```

- `wp-content/themes/vds/events/f-editEvents.php` — the __Edit__ handler.
  It renders the **same** summary block, but the file **never sets
  `$gst_event` anywhere** — the only reference in the whole file is the display:

  ```php
  if ($gst_event == 1){ echo "Yes ! <b> GST event </b>"; }
  else                { echo "No ! This is a Non GST Event"; }
  ```

So on the Edit page `$gst_event` is undefined, `$gst_event == 1` is always
false, and the summary **always** prints "No". This is true on **both** servers
(the Edit file is the same in this respect on `vdstest.vaidicpujas.in` and
`backend.vaidicpujas.org`) — it is a Create-vs-Edit difference, not a
live-vs-test difference.

(Note: the Edit handler's `SELECT * FROM wp_vds_events_details WHERE id=...`
does load the stored `gst_event` column into `$contrib[0]['gst_event']`, but the
summary never reads it.)

## 3. File being changed

```
wp-content/themes/vds/events/f-editEvents.php
```

Backed up in this repo under:

```
backups/wp-content/themes/vds/events/f-editEvents.php   (pre-change / current)
```

SHA-256:

```
b81ac8aa4d22b847542e032b5682086c03efa1b6e5137e3c8cb1a4bac1404c89  backups/.../f-editEvents.php   (pre-change, 139876 bytes)
a00756ceeec852d6cb0ed8be7d7b55bedbd2bd6dd341921c62218ec74b03f3c5  fixed/.../f-editEvents.php     (post-change, 140254 bytes)
```

## 4. The change

**One insertion only — 9 lines**, immediately after the line that reads
`$sub_purpose` from the seva table (pre-change line **1101**), using the **same
rule as the Create handler**:

```php
			$sub_purpose = $sevadetails['sub_purpose'];
			// Compute the GST flag for the summary (same rule as the create-event handler).
			// Without this, $gst_event is undefined here and the summary always shows "No".
			$gst_event = 0;
			if ($sub_purpose == 'Milk') {
				$gst_event = 1;
			}
			if ( $purpose == "Jyotish" || $purpose == "Vastu" || $purpose == "Weddings" || $purpose == "Gaushala" ){
				$gst_event = 1;
			}
```

No other line is touched. No database change is made. (The Edit handler keeps
the Create handler's state-check behaviour out on purpose: the Edit page should
simply report what was saved, not `exit()`.)

### Why this fixes it

The Edit summary now computes the GST flag from the event's Category (and the
`Milk` seva rule) exactly like the Create page does, so a `Weddings` event shows
**Yes** instead of **No**.

## 5. How to roll back

Restore the pre-change file from
`backups/wp-content/themes/vds/events/f-editEvents.php` back to the same server
path via WordPress **Appearance → Theme File Editor**. The backed-up file is
byte-for-byte the pre-change version.

## 6. How to verify after the change

Open an existing **Weddings** event's Edit page, click **Update Event**, and
confirm the summary shows `GST Event : Yes ! GST event`. A non-GST category
(e.g. `General`) must still show `No ! This is a Non GST Event`.

---

## 7. Applied & verified

Applied to the live site on **2026-10-07** via WordPress **Appearance → Theme
File Editor** (theme `vds`), on this one file only:

- `wp-content/themes/vds/events/f-editEvents.php`

Post-change verification (`https://backend.vaidicpujas.org/edit?transid=86521`,
`private / Weddings / Services`):

| Check | Before | After |
|---|---|---|
| Edit summary GST line | `No ! This is a Non GST Event` | **`Yes ! GST event`** |
| editor file size | 139876 bytes | 140254 bytes |

The exact post-change copy is kept under `fixed/` for reference. The live file is
byte-for-byte this `fixed/` copy (SHA-256 verified).

To roll back: restore the file in `backups/` (pre-change version) over the live
file.

## 8. Note / follow-up

The same missing assignment exists in the edit handler on the **test** server
(`vdstest.vaidicpujas.in`), so its Edit summary also always shows "No". If the
two servers are meant to stay in sync, apply the same 9-line insertion there too.
