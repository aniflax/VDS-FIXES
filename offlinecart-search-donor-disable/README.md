# Fix: Hide "Search Donor by Past Payments" on the Offline Cart

Date: **2026-10-11**
Site: `backend.vaidicpujas.org` (WordPress child theme `vds`, parent theme `onepress`)
Page: `https://backend.vaidicpujas.org/offlinecart/` ("Offline Payments [Multi
Registration]" → tab "Sankalpa Cart")

This folder is the **backup + record** for this change. It holds the
**original (unmodified)** copy of the file that was changed, so the change can be
rolled back at any time. Nothing here is auto-deployed — it is a manual record.

---

## 1. What was asked

Temporarily **comment out** the "Search Donor by Past Payments" section at the
top of the Offline Cart so the page starts **directly at "Step 1 : User/Donor
Details"**. The code is kept (commented) so it can be re-enabled later.

## 2. Where the page comes from

- The page is WordPress post ID **806587** (slug `offlinecart`, title "Offline
  Sankalpa Cart"). Its stored content is a **single shortcode**:
  `[vds_manage_cart_offline_single_payments]`.
- That shortcode is registered by the theme file
  `wp-content/themes/vds/cartpayments/v-vds_manage_cart_offline_single_payments.php`
  (required in `functions.php`, line 209).
- So the whole cart page — including the "Search Donor" block and "Step 1" — is
  rendered by that one file.

## 3. File being changed

```
wp-content/themes/vds/cartpayments/v-vds_manage_cart_offline_single_payments.php
```

Original backed up in this folder at:

```
backups/wp-content/themes/vds/cartpayments/v-vds_manage_cart_offline_single_payments.php
```

SHA-256 of the original:

```
c0ba36938171f3f082523ff59e0d7bcaa68c5dbb4f6aee7ec1af7c16aa04877b
```

Size: 110104 bytes.

(This matches the copy already recorded as the live file in
`recurring-event-calendar-fix/README.md`, confirming it is current.)

## 4. The section

Lines **410–481** (pre-change) form one self-contained block:

| Line | Content |
|---|---|
| 410 | `<div class="form-style-10">` — opens the search block |
| 411 | `<!-- <h3>Get User…</h3>-->` |
| 412 | `<div id="searchUserSectin" class="section">…Search Donor by Past Payments </div>` |
| 413 | `<div id="searchUserWrap" class="inner-wrap">` |
| 414–477 | mobile/name inputs, the `user_search.php` JS, and the results table |
| 478–479 | close `#searchUsers` / `#searchUserWrap` |
| 481 | `</div>` — closes the block |
| 483 | the next `<div class="form-style-10">` is the **Step 1** block (`#hostDetails`) |

## 5. The change

Wrap the whole block (lines 410–481) in a **PHP block comment** by inserting one
line before it and one line after it.

Before line 410:

```php
<?php /* --- Search Donor by Past Payments: temporarily disabled (kept for later) ---
```

After line 481:

```php
--- end temporarily-disabled Search Donor section --- */ ?>
```

No other line is touched. No database change is made.

### Why a PHP comment (not an HTML comment)

The block already contains `-->` (lines 411 and 460–465), so an HTML comment
(`<!-- … -->`) around it would close early and leak markup. A PHP `/* … */`
comment ignores those sequences, so it safely disables the whole block, while
keeping every line intact for later re-enabling.

## 6. How to roll back

Restore the pre-change file from
`backups/wp-content/themes/vds/cartpayments/v-vds_manage_cart_offline_single_payments.php`
over the live file (via WordPress **Appearance → Theme File Editor**, or SFTP).
The backed-up file is byte-for-byte the pre-change version.

## 7. How to verify after the change

Open `https://backend.vaidicpujas.org/offlinecart/` and confirm the page now
begins with **"Step 1 : User/Donor Details"** and there is **no** "Search Donor by
Past Payments" box.

---

## 8. Applied & verified

Applied to the live site on **2026-10-11** via WordPress **Appearance → Theme File
Editor** (theme `vds`), on this one file only:

```
wp-content/themes/vds/cartpayments/v-vds_manage_cart_offline_single_payments.php
```

The exact post-change copy is kept under `fixed/`.

SHA-256 / size:

```
c0ba36938171f3f082523ff59e0d7bcaa68c5dbb4f6aee7ec1af7c16aa04877b   110104 bytes  backups/... (pre-change)
a8a6304c9413543eccb34d610d10639c52dd5441cd4aa04a7c19bac10087a83b   110274 bytes  fixed/...   (post-change)
```

The only difference between the two files (verified with `diff`):

```
409a410
> <?php /* --- Search Donor by Past Payments: temporarily disabled (kept for later) ---
481a483
> --- end temporarily-disabled Search Donor section --- */ ?>
```

Two lines added, nothing else changed.

Post-change verification (`https://backend.vaidicpujas.org/offlinecart/`):

| Check | Before | After |
|---|---|---|
| "Search Donor by Past Payments" heading present | yes | **no** |
| element `#searchUserSectin` / `#search-mobile` present | yes | **no** |
| first section on the page | Search Donor | **Step 1 : User/Donor Details** |
| sections shown | … | Step 1, Step 2, Step 3, Step 4 |
| PHP fatal / parse errors | none | none |

WordPress's own "sandbox" check (which test-includes the proposed file before
saving) passed, so the file has no syntax error.

## 9. How to re-enable later

Delete the two wrapper lines at 410 and 483 (or restore the pre-change file from
`backups/`) — the "Search Donor by Past Payments" section then returns exactly as
it was.
