# Fix: State Coordinator sees only a few participants on the Coordinator Report

Page: `https://backend.vaidicpujas.org/coordinator_reports/?q_eventID=...`
(WordPress theme `vds`, live site `backend.vaidicpujas.org`).

---

## 1. The bug (symptom)

Opening the report for one event showed **different numbers** depending on who
was logged in, for the **same event**.

Example, Event ID `E87348` (Chandi Homa, Guwahati, 18 Oct 2026):

| Logged in as | Participants shown |
|---|---|
| Administrator | **31** (all participants of the event) |
| State Coordinator (Assam) | **4** (wrong) |

The "Download All Details" button, however, exported the **full** list for both
users — so only the on-screen table was short.

## 2. Root cause

The report always sends the logged-in user's **responsible state(s)** to the
table endpoint as an extra filter. For the Assam coordinator that filter is
`eventstate IN ('Assam')`.

For this event, the `eventstate` column is **not** the event's state — it is the
**registration state of each individual participant**. So the same event has
participants with `eventstate` = Assam, Karnataka, West Bengal, Haryana,
Gujarat, Tamil Nadu, Delhi, ... (people joined a Chandi Homa held at their own
local venue).

Result: the Assam coordinator only saw the rows whose state was `Assam`
(4–6 rows), while the administrator (who has no state restriction) saw the
whole event.

Verified live (read-only) against the report's own endpoint, Event `E87348`,
status = Final:

```
no state filter                     -> 33 rows
eventstate IN ('Assam')             ->  6 rows
```

The export/download path never applied this state filter, which is why the
download was always complete — the table was the odd one out.

## 3. Files being changed

One file only, in the active theme:

```
wp-content/themes/vds/coordinators/f-vdsCoordinatorRole.php
```

This file defines the `[vds_coordinator_only_registration_list]` shortcode used
by the Coordinator Reports page. The original is backed up in this repo under:

```
backups/wp-content/themes/vds/coordinators/f-vdsCoordinatorRole.php
```

SHA-256 of the original:

```
bb2ee2a3b6574999b7d67f093486375f6d11672508bee365f5ef53a6b0e44fe4  f-vdsCoordinatorRole.php
```

## 4. The change

Only the JavaScript in this file is touched (no database change, no other file).

Before loading the participant table, the page now asks the event's own
details (`api_get_event_details.php`) and checks whether the logged-in user is
the **owner** of that event (or an admin / national user).

- **Owner (or admin / national):** the "responsible state / purpose" filter is
  **not** applied, so the table lists **every participant of the event** —
  matching the administrator and matching the download.
- **Not the owner:** the behaviour is unchanged — the responsible state /
  purpose filter still applies, so an unrelated coordinator keeps seeing only
  their own area's registrations.

Technically, the existing `getRegistrationList()` function was split so the
ownership check runs first (`getRegistrationList`) and the table is then built
by `buildRegistrationList(showAllParticipants)`; when `showAllParticipants` is
true the two values `statesResponsible` and `responsiblePurpose` are cleared
before being sent to the table endpoint.

No other line is touched. The "Search for Registrations" button keeps its
existing authorisation message for other coordinators' events.

## 5. How to roll back

Restore the original file from this repo's `backups/` folder back to the same
server path (WordPress **Appearance → Theme File Editor**, paste the original
content, Save), or copy it over SFTP. The backed-up file is byte-for-byte the
pre-change version.

## 6. How to verify after the change

Open `https://backend.vaidicpujas.org/coordinator_reports/?q_eventID=E87348`
as the Assam State Coordinator. The table header and the
"Download All Details : All N Results" button should now show the **same number
as the administrator** (all participants of the event), not just the Assam ones.

## 7. Notes / follow-up

- Deeper cause: the `eventstate` column stores the participant's own
  registration state, not the event's state. Reports that treat it as "the
  event's state" will keep producing surprising counts. Standardising that data
  is a separate task.
- The same idea (an event report should show the whole event) is what the
  sibling report `coordinators/f-coordinatorReportsDatatable.php` already does —
  it filters by Event ID only, with no state restriction.

## 8. Applied & verified

| Date | Action |
|---|---|
| 2026-10-22 | Original backed up in this repo (commit 1) |
| 2026-10-22 | Fix applied to the live site via Appearance → Theme File Editor (commit 2) |

Post-change copy in this repo (`fixed/…`) is **byte-for-byte identical** to the
live file (SHA-256 `5981d1a329627326c0d7ea2c126bad3fe8c42da35139c60d8b54079367d9de9d`).

Verified live after the change:

| View | Before | After |
|---|---|---|
| Report page, Assam State Coordinator, `E87348` | 6 | **34** |
| Report page, Administrator, `E87348` | 34 | **34** |
| Report page, Assam SC, a foreign event `E73967` (not the owner) | – | **3** (still restricted to their own state) |

The last row confirms that the restriction was **not** removed for events a
coordinator does not own — only the owner (and admins/national users) now see
the whole event.
