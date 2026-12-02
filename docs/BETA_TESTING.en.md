# Test guide — Flat Archive 0.3.0-beta.3

> **Beta — testing only.** Provided as is, without warranty to the extent permitted by applicable law. Use a test instance and synthetic or anonymised data; back up before installation and verify generated archives. Liability limitations do not exclude mandatory legal rights. [FR/EN](BETA_WARNING.md).

[Français](BETA_TESTING.fr.md) · [README](../README.md)

Build **2026120203**. This beta adds native subsections, participant pseudonyms, lower-memory HTML finalisation, session unlocking and a displayed generation time.

## Prepare your environment

Use a test instance, dummy accounts and synthetic or anonymised data. Back up the instance before installation or upgrade. Record exact Moodle, PHP and plugin versions, theme, course format and relevant plugins. The declared minimum is Moodle 4.4; the repository workflow defines the automated matrix.

Download **[local_flatarchive-0.3.0-beta.3.zip](https://github.com/edunover/moodle-local_flatarchive/releases/download/v0.3.0-beta.3/local_flatarchive-0.3.0-beta.3.zip)** from the [beta.3 release](https://github.com/edunover/moodle-local_flatarchive/releases/tag/v0.3.0-beta.3), not the “Source code” archives. No GitHub account is needed. Use Moodle’s standard plugin installer without uninstalling the plugin. Build **2026120203** also supersedes earlier local beta.3, fix.1 and fix.2 test builds. Check this build in the footer of a newly generated archive; upgrading does not change older archives.

Archives may contain personal data. Never attach real archives, student names, grades, submissions, passwords, tokens or session keys to public issues. Do not serve archives under Moodle's authenticated origin.

## Beta.3 checks

1. In a course with native subsections enabled, place an activity on either side of a subsection containing two activities. Export the entire subsection, then just one child. Check the order in the offline index and that excluded activities are absent.
2. Have one test account submit an assignment, answer a choice and complete a quiz. Export these activities with Grades and Reports selected and Participants cleared. Check for the same pseudonym across the three activities and the gradebook. Give a second account the same name and verify its results use a distinct pseudonym.
3. Repeat with Participants selected and check the names your role can see. Also test a blind-marked assignment and anonymous feedback in both modes.
4. Put the participant’s full name in a response and an attachment filename. Check that the generated page and filename show the pseudonym and the attachment link opens. Review the document itself before sharing it.

5. On a large test course (for example 1,001 participants), export Participants only, then relevant Grades/Reports, then activities. Compare participant/result counts against the accessible Moodle scope and inspect the final rows. Record duration, ZIP size and server limits.
6. During a long export, open the dashboard or another course in a second tab **in the same session**. Repeat while downloading a large ZIP. Navigation should no longer wait for Flat Archive’s session lock; server load can still slow it down.
7. On “Archive generated”, check the ZIP size and **generation time**. Refresh, change language and download twice: the duration and ZIP remain unchanged, the label is translated and no new export starts. Downloading must not extend the original one-hour window after generation.

A course with 1,001 participants on Moodle 5.3 and participant pseudonyms were manually validated using the preparatory fix. Concurrent browsing and generation-time display still need confirmation on testers’ sites with this published build.

## Targeted beta.2 checks

- **LaTeX — issue #6:** use the original content from the report, with inline and display formulas in a Page, a text/media area and an activity description. Export with and without Settings, then inspect the extracted archive offline. Common notation should render as static MathML; unsupported notation must retain the full source with a notice. Report browser/version and a non-sensitive formula if the result differs. M01 passed the maintainer's Moodle 4.5 checks with and without Settings on the fix.6 build; confirmation on the reporter's content remains welcome. See [math scope](MATH.md).
- **Quiz + Compilatio — issue #5:** on a test site with Compilatio enabled for Quiz, reproduce the original export. Include a native Essay question and, where possible, a recorded attempt with text and an attachment. Inspect Questionnaire and solutions, recorded responses, attachments and authorised teacher feedback. The archive should generate without the usage-ID-0 exception; Compilatio settings must stay unchanged. **Real Compilatio validation is still pending and issue #5 remains open.** Q01 passed internally, and automated tests use a simulated plagiarism integration. Compilatio reports/scores are not exported.
- Reply in the existing [issue #6](https://github.com/edunover/moodle-local_flatarchive/issues/6) or [issue #5](https://github.com/edunover/moodle-local_flatarchive/issues/5), specifying plugin build **2026120203**, Moodle/PHP/browser versions, the tested cases and the result. Public downloads need no GitHub account; issue replies do. Feedback can also be sent privately to [christophe@edunover.eu](mailto:christophe@edunover.eu), without sensitive course archives.

## Validation checklist

Record **Pass / Fail / Not tested**, the observed result and reproduction steps for each case. “Not tested” is not a pass.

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
Test case and status (Pass / Fail / Not tested):
Reproduction steps using dummy data:
Expected result:
Observed result:
Export duration / ZIP size / approximate course volume:
Error message with personal data and secrets removed:
```

Successful feedback is useful: list the activity types actually tested. For vulnerabilities, use the private route described in SECURITY.md; do not publish exploit details in a public issue.
