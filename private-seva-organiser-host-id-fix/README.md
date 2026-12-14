# Private Seva creation fails: "Organiser ID and Host ID are not created/available"

Site: `backend.vaidicpujas.org` (WordPress theme `vds`)
Page: `/create_event/` (also `/edit/?transid=...` and the assign form)

## 1. Symptom

A state coordinator fills the "Create a Seva Request" form, submits it, sees the
summary (Host / Organiser / Imprest / Live sections) and then:

```
Failure
Private Seva: Organiser ID and Host ID are not created/available. Please check your system administrator
```

The form is discarded (`exit()`), the event is not created and no useful reason is
shown.

## 2. Root cause

The message is printed by this guard (create / edit / assign forms):

```php
if (strcmp($sevaType,'private')==0) {
    if (($lastOrganiserID == null) || ($lastHostID == null)) {
        echo "... Private Seva: Organiser ID and Host ID are not created/available ...";
        exit();
    }
}
```

`$lastHostID` / `$lastOrganiserID` are the result of `$wpdb->insert_id`. When an
INSERT fails, `insert_id` is `0`, and in PHP `0 == null` is **true** - so any
failed insert produces this "not created/available" message, even though the real
problem is a rejected INSERT.

Two inserts can fail (the server runs MySQL 8 with `STRICT_TRANS_TABLES`):

### (a) Host insert - `wp_vds_host.mobile` is `varchar(10)`

The host "Mobile" input has **no `maxlength`**, and the only client-side rule is
`digits` (no length check). A coordinator pasting `+91 98765 43210` or
`919876543210` (11-12 digits) passes form validation and the INSERT fails:

```
ERROR 1406 (22001): Data too long for column 'mobile' at row 1
```

The organiser "Mobile" input does have `maxlength="10"`, so only the host is
affected by this.

### (b) Organiser insert - `wp_vds_organiser.wp_user` is `bigint NOT NULL`

`vds_get_organiser_wp_user()` (`helpers/f-standardfunctions.php`) creates the WP
user for a new organiser:

```php
$uname = strtolower(str_replace(" ", "_", $uname));
$iteration = 1;
do {
    $check = get_user_by('login', $uname); // checks "preetha"
    $uname .= $iteration;                  // then submits "preetha1"
    $iteration++;
} while ($check);
```

The loop tests the **unsuffixed** login but submits the **suffixed** one, so a
collision is never detected. When that login already exists (same organiser name
registered earlier with another email) `wp_insert_user()` returns
`WP_Error('existing_user_login')`. That object is stored in `$data['wp_user']`;
`wpdb::_real_escape()` returns `''` for a non-scalar, so the INSERT gets
`wp_user = ''` and fails:

```
ERROR 1366 (HY000): Incorrect integer value: '' for column 'wp_user' at row 1
```

### (c) Duplicate handling is client-side only

The forms try to avoid duplicates with a JS `change` handler on the organiser /
host email fields which calls `api_get_organiser_details.php` and fills the hidden
`organiserid` / `hostid`. That endpoint works (all recent calls returned HTTP 200),
but it is bypassed when the typed email does not exactly match a stored email
(typo, case, host vs organiser table) or when the field never loses focus. In that
case a new row is inserted, which is what hits (a)/(b).

## 3. Evidence collected from the live database (read-only)

```
wp_vds_organiser: 11538 rows, 368 of them with wp_user = 0
  -> e.g. "Sumathi Srinivasan" (sumsri2000@gmail.com) while the WP user
     sumsathi_srinivasan1 / sumathi_srinivasan1 already exists
     "Preetha"    -> preetha1 already exists
     "Sajayan"    -> sajayan1 already exists
     "Radhika KV" -> radhika_kv1 already exists
```

Those rows are the pre-strict-mode outcome of the same bug (`''` was silently
stored as `0`). After the MySQL 8 / strict-mode move the same input makes the
INSERT fail instead, which is why coordinators started seeing the message.

Insert tests (inside rolled-back transactions, nothing written):

```
INSERT ... wp_vds_organiser ... wp_user = ''           -> ERROR 1366
INSERT ... wp_vds_host ... mobile = '919876543210'     -> ERROR 1406
```

## 4. Files changed

```
wp-content/themes/vds/helpers/f-standardfunctions.php   (vds_get_organiser_wp_user)
wp-content/themes/vds/events/f-createEvents.php         (create form)
wp-content/themes/vds/events/f-editEvents.php           (edit form)
wp-content/themes/vds/f-createEventsAssign.php          (assign form)
```

Originals are in `backups/` (byte-for-byte, checksums below); post-change copies
are in `fixed/`.

SHA-256 of the originals:

```
c00dfe09fdbac5d9bd7003fe9a0724eef9ec6ef93948e77f538a3c539178ac78  helpers/f-standardfunctions.php
220dfde339ab617c35d884693a754e27d7aab4a8794d6f72636fbac8c50b580a  events/f-createEvents.php
a00756ceeec852d6cb0ed8be7d7b55bedbd2bd6dd341921c62218ec74b03f3c5  events/f-editEvents.php
816c626d86552925b2a15de32a40aca66cc50b2dbc0ded3c92053ccfe6ee6e1c  f-createEventsAssign.php
```

## 5. The change

1. **Reuse before insert (server side).** After the POST fields are read, if the
   hidden `hostid` / `organiserid` are empty, the row is looked up by the posted
   email and that ID is used. A duplicate row can no longer be created when the
   browser-side lookup misses.

   ```php
   if (empty($hostid) && !empty($email)) {
       $hostid = $wpdb->get_var($wpdb->prepare(
           "SELECT id FROM {$wpdb->prefix}vds_host WHERE email = %s ORDER BY id DESC LIMIT 1", $email));
   }
   if (empty($organiserid) && !empty($organiseremail)) {
       $organiserid = $wpdb->get_var($wpdb->prepare(
           "SELECT id FROM {$wpdb->prefix}vds_organiser WHERE email = %s ORDER BY id DESC LIMIT 1", $organiseremail));
   }
   ```

2. **Mobile normalised to 10 digits** before the host/organiser insert
   (`+91 98765 43210` -> `9876543210`), so the `varchar(10)` column cannot reject
   the row.

3. **Unique WP login for a new organiser** (`vds_get_organiser_wp_user`): the
   loop now tests the candidate it will actually submit (`name`, then `name1`,
   `name2`, ...), and a `WP_Error` from `wp_insert_user()` is stored as `0`
   instead of poisoning the INSERT.

4. **Honest failure message.** The guard uses `empty()` and logs the real
   `$wpdb->last_error` to the PHP error log, so a genuine failure is diagnosable
   instead of silently pointing at "system administrator".

No database schema change, no data migration, existing rows untouched.

## 6. Roll back

Copy the four files from `backups/` back to the same server paths.

## 7. Verify after the change

1. Private event with an **existing** organiser email (e.g. one that already
   exists in `wp_vds_organiser`): event must be created, no new organiser row.
2. Private event with a **new** organiser whose name already exists as a WP login
   (e.g. "Preetha") and a new email: event must be created and a WP user with a
   `preetha2`-style login must be created.
3. Private event with a host mobile entered as `+91 98765 43210`: event must be
   created and `wp_vds_host.mobile` must be `9876543210`.
4. `php -l` on all four files.

---

## 8. Applied on 2026-12-14 — checks run

Change applied to the live theme files listed in section 4. Post-change copies are
in `fixed/`.

SHA-256 of the changed files:

```
eb2101de175dacc298c0bded8d26ffab21e834046d1d0dee3157dca86b6e7279  helpers/f-standardfunctions.php
e415ae5c17815dc4594972eb2c5258b46947ccf5e2006f379875e01078836f43  events/f-createEvents.php
b3ad85bcfb1be10db816272df899ebea85db01ab5a1129580ba6a3b855971454  events/f-editEvents.php
41ba706381918872fab118c638ae261dd68195977fb1f6b5a283d7750adc4648  f-createEventsAssign.php
```

| Check | Result |
|---|---|
| `php -l` on all four files | no syntax errors |
| `vds_normalize_mobile('+91 98765 43210')` | `9876543210` |
| `vds_normalize_mobile('09876543210')` | `9876543210` |
| `vds_resolve_event_host_organiser_ids('', 'sumsri2000@gmail.com', '', 'shreaunsh.53@gmail.com')` | host `22098`, organiser `11879` (existing rows reused) |
| New-login generation for `Preetha` / `Sajayan` / `Sumathi Srinivasan` | `preetha` / `sajayan` / `sumathi_srinivasan` (free base login, was previously forced to `preetha1` etc. and collided) |
| New-login generation for a non-Latin name (`श्रीराम`) | `organiser` → `organiser1` ... (was an empty login → `WP_Error`) |
| `vds_get_organiser_wp_user()` with an email that already has a WP user | returns the existing user ID (`15036`), no insert |

Not changed: `wp_vds_organiser` / `wp_vds_host` schema, existing rows (including the
368 legacy `wp_user = 0` rows), JS duplicate-lookup behaviour.

Note: `vds_create_private_samoohik_events_assign()` is not registered on any
published page (the `f-createEventsAssign.php` shortcode is not in use), but the
guard was fixed there too for consistency.

## 9. End-to-end test of the real handler (live code, rolled back)

The actual shortcode handler `vds_create_private_samoohik_events()` was executed
with a real `$_POST` payload as user `172` (`vds_coordinator` +
`um_state-coordinator`), inside `START TRANSACTION` / `ROLLBACK` (a shutdown hook
rolled back too, in case `exit()` fired). No schema change, no kept data.

| Scenario | Input | Result |
|---|---|---|
| A - existing host + existing organiser | host `sumsri2000@gmail.com`, organiser `shreaunsh.53@gmail.com` | **Success**; event created with `host_id = 22098`, `organiser_id = 11879`; 0 new host/organiser rows |
| B - new organiser with a colliding name | organiser name `Preetha`, new email (WP login `preetha1` already exists, ID `15036`) | **Success**; event created; new organiser row + WP user `59592` with login `preetha`; no "not created/available" |
| C - host mobile with country code | host mobile `+91 98765 43210` | **Success**; host row created with `mobile = 9876543210` |

Post-run verification:

```
hosts 25903, organisers 11539, events 89419, wp_users 53064  (same as before the test)
QA events / hosts / organisers / users left behind: 0
```

Scenario B is the exact case that used to fail: the old code always submitted
`preetha1` (which already exists, ID 15036), so `wp_insert_user()` returned
`WP_Error` and the organiser INSERT died on `wp_user = ''`.

## 10. Roll back

Restore the four files from `backups/`.


