# Test guide — Flat Archive 0.3.0-beta.3

> **Beta — testing only.** Provided as is, without warranty to the extent permitted by applicable law. Use a test instance and synthetic or anonymised data; back up before installation and verify generated archives. Liability limitations do not exclude mandatory legal rights. [FR/EN](BETA_WARNING.md).

[Français](BETA_TESTING.fr.md) · [README](../README.md)

**Version to test: 0.3.0-beta.3 — build 2026120203.** Guide revised **3 December 2026**. This beta adds native subsections, participant pseudonyms, lower-memory HTML finalisation, session unlocking and a displayed generation time.

## Prepare your environment

Use a test instance, dummy accounts and synthetic or anonymised data. Back up the instance before installation or upgrade. Record exact Moodle, PHP and plugin versions, theme, course format and relevant plugins. The declared minimum is Moodle 4.4; the repository workflow defines the automated matrix.

Download **[local_flatarchive-0.3.0-beta.3.zip](https://github.com/edunover/moodle-local_flatarchive/releases/download/v0.3.0-beta.3/local_flatarchive-0.3.0-beta.3.zip)** from the [beta.3 release](https://github.com/edunover/moodle-local_flatarchive/releases/tag/v0.3.0-beta.3), not the “Source code” archives. No GitHub account is needed. Use Moodle’s standard plugin installer without uninstalling the plugin. Build **2026120203** also supersedes earlier local beta.3, fix.1 and fix.2 test builds. Check this build in the footer of a newly generated archive; upgrading does not change older archives.

Archives may contain personal data. Never attach real archives, student names, grades, submissions, passwords, tokens or session keys to public issues. Do not serve archives under Moodle's authenticated origin.

## Beta.3-specific validation journeys

Run every check below using **0.3.0-beta.3 (2026120203)**, including regression checks for earlier fixes. You do not need to reinstall beta.2.

For each identifier, record **Pass / Fail / Not tested / Not applicable**, explaining the last two statuses. A feature absent from your Moodle version is “Not applicable”; an unperformed test is not a pass. Use only dummy accounts and synthetic data for these journeys.

| Identifier | Journey | Required setup |
|---|---|---|
| [B3-01](#b3-01) | Install/upgrade and verify the build | A Moodle test instance |
| [B3-02](#b3-02) | Complete and partial native subsections | Native subsections available and enabled |
| [B3-03](#b3-03) | Consistent pseudonyms across results | Dummy accounts with responses and grades |
| [B3-04](#b3-04) | Names in text/files and native anonymity | A fictitious signature and attachment |
| [B3-05](#b3-05) | Large courses and complete reports | Synthetic data, ideally 1,001 participants |
| [B3-06](#b3-06) | Browse during generation and transfer | A long enough export, two same-session tabs |
| [B3-07](#b3-07) | ZIP size, duration and language changes | Completed export; FR/EN if installed |
| [B3-08](#b3-08) | Repeat downloads, session and expiry | Two separate sessions; follow-up after one hour |
| [B3-09](#b3-09) | Offline viewing | Fully extracted ZIP |

<a id="b3-01"></a>
### B3-01 — Install and identify the tested version

1. Record the current plugin version and saved CSS, then install the official beta.3 ZIP on your test instance. When upgrading from beta.2 or a preparatory build, do not uninstall the plugin.
2. Complete the Moodle upgrade and open Flat Archive from an accessible course.
3. Generate a small archive containing a native Page and Settings, then inspect its footer.

**Expected:** installation completes, courses and CSS remain intact, and the plugin is accessible. The new archive footer shows **0.3.0-beta.3 (2026120203)** and Beta maturity. Archives generated before the upgrade keep their previous footer.

**Report:** fresh installation or upgrade, starting version, observed build and outcome.

<a id="b3-02"></a>
### B3-02 — Select native subsections

**Setup:** an activity before and after a subsection containing two native activities. If native subsections are unavailable, record “Not applicable”; do not install a third-party plugin for this check.

1. Select the whole subsection and neighbouring activities in Flat Archive, then export.
2. Repeat with only one activity inside the subsection selected.
3. Repeat with Settings enabled and disabled; follow the links in each archive.

**Expected:** course order is preserved, every selected activity appears once, excluded activities are absent, and links open the correct contents. Disabling Settings excludes course, section and activity settings pages. Access permissions still apply.

**Report:** Moodle version, course format, exact selection, and any duplicates, omissions or broken links.

<a id="b3-03"></a>
### B3-03 — Check pseudonyms across activities and reports

**Setup:** two dummy accounts with identifiable responses in an Assignment, Choice and Quiz, with grades. Export as an account authorised to view these results and participants.

1. Select these activities and Grades/Reports, with Participants cleared.
2. Locate one dummy account’s response in all three activities and the gradebook.
3. Repeat with Participants enabled. As an additional check, give both dummy accounts the same full name to test distinct identities in user-attributed results.

**Expected:** with Participants cleared, its page and link are absent; result identities use names such as `flatarchive_anon_0001`. One person keeps the same pseudonym **within an archive**, while two accounts with the same name have distinct pseudonyms in their results. With Participants enabled, names visible under Moodle permissions are retained. Pseudonyms need not stay identical across separate exports; their number is not the Moodle user ID.

**Report:** checked activities/reports, selected options and pseudonym consistency; use fictitious examples only.

<a id="b3-04"></a>
### B3-04 — Check mentions, files and existing anonymity

1. Put a dummy participant’s full name in a response and an attachment filename, then export with Participants cleared.
2. Check replacement of the recognised name on the generated page and in the archived filename; open the attachment through its exported link.
3. If an anonymous Feedback and a blind-marked Assignment are available, export them with and without Participants. Compare with what the same exporting account is allowed to see in Moodle.

**Expected:** recognised full names are replaced and renamed file links work. A free-text name shared by two accounts must not be arbitrarily attributed to either account’s pseudonym. Native anonymity protections still apply according to the exporting account’s permissions.

**Limit to check:** internal attachment contents remain unchanged. Abbreviated signatures, addresses and other identifying clues can remain; this option does not guarantee complete anonymisation before sharing.

<a id="b3-05"></a>
### B3-05 — Export a large course without losing the final rows

**Setup:** a test course with many synthetic accounts, ideally 1,001, and recorded results. Note actual participant counts and results accessible under your role/group scope. A smaller sample is still useful: report its size.

1. Export Settings only, with no activities, as a baseline.
2. Export Participants only, still with no activities.
3. Gradually add Grades, Reports and activities with results; repeat with Participants cleared to exercise pseudonymous mode too.
4. Compare exported counts/results against the authorised Moodle scope. Explicitly check the last participant and the final rows of each large report, including their links.

**Expected:** a complete archive is produced within available resources; results are not silently truncated. Participant-directory and report counts may differ because of active enrolments, groups and permissions: compare each page against its own scope.

**Report:** participant count, activities/results, options, duration, ZIP size, Moodle/PHP versions and memory/time limits if known. On failure, identify the exact stage and sanitised error. The plugin requests Moodle’s extra resources and 300 seconds; hosting limits still apply and not every volume is guaranteed.

<a id="b3-06"></a>
### B3-06 — Continue browsing in the same session

1. Open two Moodle tabs in the same browser and account, using **the same ordinary session**. Check that the dashboard responds before starting.
2. Start the long B3-05 export in the first tab. While it is generating, open the dashboard or another course in the second tab.
3. After generation, repeat during transfer of a ZIP large enough to observe the download.

**Expected:** the second tab no longer waits for generation/transfer to finish because of Flat Archive’s session lock. High server load can still slow pages down. An instantaneous export cannot demonstrate concurrency: record “Not tested” for that check.

**Report:** browsing during generation and during transfer separately, observed waiting time, and whether waiting ends exactly when export completes. If Moodle slows down, also compare with a private session or another account to distinguish session locking from general server load.

<a id="b3-07"></a>
### B3-07 — Display and preserve generation time

1. Generate an archive and roughly time the wait until confirmation, excluding ZIP transfer.
2. On “Archive generated”, record the ZIP size and **generation time** in the success message. The main heading remains short; duration belongs in the message.
3. Refresh the page, switch between English/French if installed, and download the ZIP again.

**Expected:** size and duration are displayed. Duration covers generation and compression, not time spent on the confirmation page or downloading. It rounds up to whole seconds and may differ from browser timing because of network steps. Refreshing/changing language preserves the recorded duration and ZIP; only labels and duration formatting change. Archived contents retain their export language.

**Report:** before/after message, approximate measured time and any language or unintended-regeneration problem.

<a id="b3-08"></a>
### B3-08 — Preserve download protections

1. Download the same archive twice within one hour of completed generation, using the same session. Compare the files (SHA-256 if a suitable tool is available).
2. In a private window, authenticate separately with the same account, then open that archive’s confirmation link. Do not publish the link in your feedback.
3. In the original session, retry more than one hour after completed generation without starting a new export. This step may be checked later and should be reported separately.

**Expected:** authorised downloads return the same ZIP; another session cannot retrieve it even using the same account. After expiry, the old link is refused. Refreshing, changing language or downloading does not extend the deadline. Access expiry does not imply immediate deletion of temporary server files.

<a id="b3-09"></a>
### B3-09 — View the result offline

1. Fully extract an archive from the previous journeys, disconnect and open `index.html`.
2. Browse exported subsections, activities, settings, grades and reports; check return links to the index.
3. Open local images/attachments, including pseudonym-renamed files. Check institutional styling and some common formulas if present in the course.

**Expected:** only `index.html` and `resources/` are at the root; local pages, styles and files work without Moodle. Contents remain static and activities cannot be replayed. External destinations and remote media may need Internet. Report unresolved double-bracket translation markers or broken local links.

## Regression checks to run on beta.3

These cases originated in earlier reports, but **all must be tested on build 2026120203**. They are not instructions to install beta.2.

| Case | Action on beta.3 | Expected result |
|---|---|---|
| R-01 — Lesson, #1 | Export a Lesson without a description, with/without Settings. Reuse an existing `NULL`-description reproduction fixture if available; do not directly alter a production database. | No failure due to empty/`NULL` description. |
| R-02 — Restrictions, #2 | Export section/activity settings with multiple AND/OR conditions. | Readable conditions and preserved groupings, with no type exception. |
| R-03 — Database, #3 | Export an empty activity, then one with records, using empty list/single templates and CSS; reuse a `NULL` fixture if available. Repeat with/without Settings. | Successful export, readable fallback and working local links. |
| R-04 — Categories, #4 | Export settings for a course inside nested categories. | Complete root-to-course category path. |
| R-05 — Essay/Compilatio, #5 | On an already equipped site, export a Quiz containing an Essay, response and attachment with Compilatio enabled. Otherwise mark the Compilatio case “Not applicable” and check native Essay rendering. | No usage-ID-0 error; authorised responses, files and comments preserved; Compilatio settings unchanged. Its reports/scores are not exported. |
| R-06 — LaTeX, #6 | Export inline/display formulas in a Page, text/media area and description, with/without Settings; inspect offline. | Supported notation becomes static MathML; other notation retains its full source with a notice. See [math scope](MATH.md). |

**Validation status:** pseudonyms and a 1,001-participant export on Moodle 5.3 were manually confirmed using the preparatory fix. Concurrent browsing and displayed duration still need confirmation on testers’ sites with the released build. Passing automated tests does not replace these site checks. Real Compilatio validation remains pending in [issue #5](https://github.com/edunover/moodle-local_flatarchive/issues/5); automated tests simulate this integration. Feedback on original formulas is welcome in [issue #6](https://github.com/edunover/moodle-local_flatarchive/issues/6).

## Additional general checks

These checks complement B3-01 to B3-09. Use the same statuses and identify the activity types actually checked.

| Case | Action | Expected result |
|---|---|---|
| Fresh installation | Install the ZIP through Moodle on an instance without Flat Archive. | Installation completes, version 0.3.0-beta.3, selection and plugin settings accessible. |
| Upgrade | On another test instance or copy, upgrade from beta.2 or a preparatory beta.3 build; also check beta.1 or beta.1+fix; retain the older 0.2.0 upgrade case where applicable. | Courses and saved CSS preserved; upgrade completes. |
| Settings access | Use Site administration → Plugins → Local plugins → Flat archive, or the administrator link on the selection page. | Settings accessible; some local-plugin list screens do not offer this link. |
| Styles | Choose each of the three presets, then None; edit and save CSS; reopen settings. | Presets fill the field, saved edits persist, new archives use the chosen CSS. |
| Selection | Select some activities; try Select all/Deselect all. | Unsupported activities disabled; course options also selectable. |
| Course options | Export with and without Settings, Participants, Grades and Reports; also export course options only. | Pages match choices and permissions. Disabling Settings excludes course, section and activity settings. |
| Sections | Use empty, hidden and restricted sections, including a description with an image. | Accessible section settings, local media, badges and return links work. |
| Content | Test modules present in your course with files, images, links and accented characters. | Content readable within each module's README limitations. |
| Reports | Compare exports with Moodle data available to the same account. | Course/activity reports separated; anonymity, groups and hidden-grade rules respected. |
| Roles | Repeat as an editing teacher and a restricted account, not only as administrator. | Effective permissions control access; accounts without archive capability are rejected. |
| Download | Download twice within one hour, then change the confirmation language. | Same ZIP available, no regeneration or second-download error. |
| Expiry | Retry after an hour or in a different test session. | Old link cannot download outside its owning session or validity window. |
| Offline viewing | Extract the entire ZIP, disconnect and open index.html. | Pages, CSS and local media work; root contains only index.html and resources/. External links need not work offline. |
| Navigation | Visit index, activities, settings, reports and nested pages. | Internal/return links work; no unresolved double-bracket translation markers. |
| Footer | Inspect several page types. | Version, build and Beta maturity appear in the export language. |
| Volume | Gradually try larger courses on the test instance. | Record duration, ZIP size and errors; no maximum size or duration is guaranteed. |

## Known limitations

- Reading archive, not a restorable backup or interactive activity player. Grades are not recalculated.
- IMS/SCORM and `mod_hvp` excluded. Native H5P: Course Presentation, Interactive Video, Question Set, Drag and Drop, Drag the Words, with supported nested elements.
- Generation is synchronous: server memory, time and disk limits may affect large courses.
- Authorised exports request Moodle’s extra memory allowance (`MEMORY_EXTRA`) and a 300-second execution window. Administrator and hosting limits still apply. HTML finalisation walks nodes incrementally instead of collecting complete node lists. Documents themselves are still loaded into memory, so a very large report can exceed available resources.
- The browser session lock is released before generation and ZIP transfer, allowing other tabs in the same session to continue. Download ownership is reserved before unlocking; the ZIP becomes available only after successful completion, for one hour. This does not remove server CPU, memory or database load.
- Settings snapshots cover selected documentary fields; third-party course-format options are excluded.
- External links/media depend on their providers. Original attachments are not disinfected.
- Beta maturity does not guarantee regulatory compliance, unlimited retention or freedom from vulnerabilities. Read [SECURITY.md](../SECURITY.md).

## Submit feedback

Open the [beta feedback form](https://github.com/edunover/moodle-local_flatarchive/issues/new?template=beta_feedback.yml) and fill in the fields. A GitHub account is required. You can also find it under Issues → New issue → Beta feedback / Retour bêta. The template below remains available to prepare your feedback.

```text
Plugin version/build:
Moodle / PHP / browser:
Theme / course format / relevant plugins:
Role and specific permissions (no personal identifiers):
Journey identifier (B3-01 to B3-09 or R-01 to R-06):
Status (Pass / Fail / Not tested / Not applicable) and reason:
Settings / Participants / Grades / Reports options:
Reproduction steps using dummy data:
Expected result:
Observed result:
Displayed duration / approximate observed duration / ZIP size:
Participant / activity / result counts / group scope:
B3-06: browsing during generation / during transfer:
Error message with personal data and secrets removed:
```

Successful feedback is useful: list the activity types actually tested. For vulnerabilities, use the private route described in SECURITY.md; do not publish exploit details in a public issue.
