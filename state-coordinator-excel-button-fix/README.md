# Fix: missing "Excel" export button on the State Coordinator Events list

Live page: `https://backend.vaidicpujas.org/state_coordinator/`
WordPress theme: `vds` (active theme on both `backend.vaidicpujas.org` and the
old test server `vdstest.vaidicpujas.in`).

This folder holds the **original (pre-change)** copy of the file that will be
changed, so the change can be rolled back at any time.

---

## 1. The bug (symptom)

On the State Coordinator dashboard, the Events list used to show an **"Excel"**
button in the table controls row (next to the `Show 10 rows` / `Search:` box),
which downloaded the report as a spreadsheet. On the current site that button is
**gone**. The old test server still shows it.

Confirmed live (read-only):

| Server | `.dt-buttons` containers | `.buttons-excel` button |
|---|---|---|
| old  `vdstest.vaidicpujas.in` | 1 | **1 (present)** |
| current `backend.vaidicpujas.org` | 0 | **0 (missing)** |

## 2. Root cause

File: `wp-content/themes/vds/statefinance/f-manageEventsStateFinance.php`
(shortcode `vds_events_state_finance_coordinator`).

The table is told to draw an Excel button:

```js
"dom": 'Blfrtip',
"buttons": ['excel'],
```

The page loads DataTables in this order:

1. `jQuery` (WordPress 3.7.1) and then, in the `<head>`, **DataTables 1.10.20 +
   Buttons 1.6.1 + JSZip + buttons.html5/print** from the CDN. This is what can
   actually draw the Excel button.
2. Near the bottom, the theme loads its **own older DataTables core 1.10.16**
   (`assets/asset/plugins/datatables/jquery.dataTables.min.js`). Loading a
   second DataTables core **overwrites `$.fn.dataTable` and wipes the Buttons
   plugin registration** on whichever jQuery it attaches to.

The difference between the two servers is one line at the bottom of this file,
in the "start js include path" block:

**Old / working version:**

```html
<!-- start js include path -->
<script src="/wp-content/themes/vds/assets/asset/plugins/jquery/jquery.min.js"></script>
<script src="/wp-content/themes/vds/assets/asset/plugins/popper/popper.js"></script>
```

**Current / broken version** (the jQuery line was deleted):

```html
<!-- start js include path -->
		
<script src="/wp-content/themes/vds/assets/asset/plugins/popper/popper.js"></script>
```

Why the deleted line mattered:

- With the **second jQuery** present (old server), the old DataTables 1.10.16
  core attaches to that *new* jQuery, so the original jQuery keeps its CDN
  DataTables 1.10.20 + Buttons. The table is initialised from that first jQuery,
  the `excel` button type still exists, and the **Excel button renders**.
- With the line **removed** (current server), the old 1.10.16 core attaches to
  the *same* jQuery and overwrites the CDN DataTables + Buttons. The config
  still says `buttons: ['excel']`, but there is no longer an `excel` button type
  registered, so **nothing is drawn**.

Runtime proof on the current page: `jQuery.fn.dataTable.version` = `1.10.16`,
`jQuery.fn.dataTable.Buttons` = `false`, registered button types = `0`,
`.dt-buttons` on page = `0`.

(Other differences between the two versions — a `setTimeout(... 350)` added to
the Search button, the `getEventList()` "reuse instead of destroy+rebuild"
change, dropdown click handlers, and an `(array)` cast on roles — are unrelated
to the Excel button.)

## 3. File being changed

```
wp-content/themes/vds/statefinance/f-manageEventsStateFinance.php
```

Originals are backed up in this repo under:

```
backups/wp-content/themes/vds/statefinance/f-manageEventsStateFinance.php                         (pre-fix, current)
backups/wp-content/themes/vds/statefinance/f-manageEventsStateFinance.php.OLD-SERVER-WORKING-reference  (working old-server copy, for reference)
```

SHA-256:

```
df3d749be293ba55f8e3daae67707e6915f9d7aeb0f152f5d5bab7a1d5523c87  f-manageEventsStateFinance.php   (pre-fix / current)
92e8e3a00191a8408bf7379d5529e0fef93ad00ba6f1095d14a1d322c7a0f69a  f-manageEventsStateFinance.php.OLD-SERVER-WORKING-reference
c7b59bbccbf64467df25af17a159470c0beb2f45b84f712c76f996cb3c175077  fixed copy (post-change)
```

## 4. The change

**One line only.** At line **1942** (the "start js include path" block), replace
the empty/whitespace line with the jQuery include line:

From:

```html
		<!-- start js include path -->
		
		<script src="/wp-content/themes/vds/assets/asset/plugins/popper/popper.js"></script>
```

To:

```html
		<!-- start js include path -->
		<script src="/wp-content/themes/vds/assets/asset/plugins/jquery/jquery.min.js"></script>
		<script src="/wp-content/themes/vds/assets/asset/plugins/popper/popper.js"></script>
```

No other line is touched. No database change is made.

### Why this fixes it

This restores exactly the arrangement the old (working) server had: the old
theme DataTables core can no longer clobber the CDN DataTables + Buttons on the
jQuery that the table uses, so the `excel` button type is available again and the
Excel button is drawn.

### Known trade-off / cleaner long-term fix

Loading jQuery twice is not ideal. A cleaner permanent fix is to stop loading
the duplicate old DataTables core
(`assets/asset/plugins/datatables/jquery.dataTables.min.js`) in these theme
pages, or load the CDN DataTables + Buttons block **after** it, so the Buttons
plugin registers last. Optionally also add
`https://cdn.datatables.net/buttons/1.6.1/css/buttons.dataTables.min.css` to
style the button (it is not loaded today, which is why the button looks plain).
This repo uses the minimal, proven revert for now.

## 5. How to roll back

If anything goes wrong, restore the pre-fix file from
`backups/wp-content/themes/vds/statefinance/f-manageEventsStateFinance.php` back
to the same server path via WordPress **Appearance → Theme File Editor**. The
backed-up file is byte-for-byte the pre-change version.

## 6. How to verify after the change

Open `https://backend.vaidicpujas.org/state_coordinator/` and confirm:

- An **"Excel"** button appears in the Events table controls row (next to
  `Show 10 rows` / `Search:`).
- Clicking it downloads the events report as a spreadsheet.

Also, at runtime in the browser console:

```js
document.querySelectorAll('.dt-buttons').length   // should be 1
document.querySelectorAll('.buttons-excel').length // should be 1
```

---

## 7. Applied & verified

Applied to the live site on **2026-10-06** via WordPress **Appearance → Theme
File Editor** (theme `vds`), on this one file only:

- `wp-content/themes/vds/statefinance/f-manageEventsStateFinance.php`

Post-change verification (`https://backend.vaidicpujas.org/state_coordinator/`):

| Check | Before | After |
|---|---|---|
| `.dt-buttons` containers | 0 | **1** |
| `.buttons-excel` buttons | 0 | **1** |
| second jQuery include loaded | no | **yes** |
| editor file size | 82471 bytes | 82559 bytes |

The Excel button (`BUTTON.dt-button buttons-excel buttons-html5`) is now present
in the events table controls row, matching the old test server.

The exact post-change copy is kept under `fixed/` for reference. The live file is
byte-for-byte this `fixed/` copy.

To roll back: restore the file in `backups/` (pre-change version) over the live
file.
