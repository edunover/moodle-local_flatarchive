# Flat Archive for Moodle

> **Beta — testing only.** Provided as is, without warranty to the extent permitted by applicable law. Use a test instance and synthetic or anonymised data; back up before installation and verify generated archives. Liability limitations do not exclude mandatory legal rights. [FR/EN](docs/BETA_WARNING.md).

**English** | [Français](README.fr.md)

`local_flatarchive` creates a portable, static HTML snapshot of selected course content. Extract the ZIP and open `index.html`; all other pages and assets are under `resources/`. It is a reading archive, **not a Moodle backup or restore format**.

Current code version: **0.3.0-beta.3 / build 2026120200**, maturity **beta**. Minimum Moodle: **4.4**. The CI configuration covers Moodle 4.4–5.3 across their configured PHP versions; a configured matrix is not evidence that every run passed. See the [test runs](https://github.com/edunover/moodle-local_flatarchive/actions/workflows/tests.yml).

This second beta includes the fix for [issue #1](https://github.com/edunover/moodle-local_flatarchive/issues/1) (lessons with a `NULL` description) and [issue #2](https://github.com/edunover/moodle-local_flatarchive/issues/2) (multiple access restrictions in activity, section and Database settings). Restriction descriptions use Moodle's native formatter, then become escaped plain text with preserved AND/OR groupings and no live Moodle links. It also fixes [issue #3](https://github.com/edunover/moodle-local_flatarchive/issues/3): empty or `NULL` Database templates and CSS no longer prevent export. Missing list and single-entry templates use a readable field list with local navigation; existing templates and CSS are preserved, without modifying Moodle data. For [issue #4](https://github.com/edunover/moodle-local_flatarchive/issues/4), course settings now preserve the full category path from root to leaf (for example, `Institution › Faculty › Programme`). Category names are escaped static text, without links to the original Moodle site. The published beta.1 release remains unchanged.

For [issue #5](https://github.com/edunover/moodle-local_flatarchive/issues/5), native Quiz essay questions use an archive-only read-only renderer for the questionnaire and recorded attempts. It preserves authorised responses, embedded media, attachments and teacher comments without invoking plagiarism report callbacks or changing site configuration. Compilatio reports/scores remain outside the core plugin scope. Compatibility tests use a simulated plagiarism integration; validation on a real Compilatio-enabled site remains necessary.

Release notes and targeted LaTeX/Compilatio checks: [0.3.0-beta.2 (FR/EN)](docs/RELEASE-0.3.0-beta.2.md).

**Beta.3 testers** — Install `local_flatarchive-0.3.0-beta.3.zip` on your test site. [Test guide](docs/BETA_TESTING.en.md).

## Installation and use

1. Install the release ZIP using Moodle's plugin installer, or place its `flatarchive` directory in `local/flatarchive` and complete the Moodle upgrade.
2. Open a course → More → Flat archive. Managers and editing teachers receive `local/flatarchive:archive` by default.
3. Select accessible supported activities and generate the archive. Unsupported activities remain visible but cannot be selected.
4. Download the ZIP. Repeated downloads are available for one hour in the same authenticated session. Temporary disk files are subsequently reclaimed by Moodle's temporary-file cleanup; expiry does not guarantee immediate physical erasure.
5. Extract the entire ZIP and open `index.html`. Keep `resources/` alongside it.

The successful generation POST redirects to `download.php`, a read-only confirmation page. Language changes and refreshes preserve the same session-owned ZIP and original expiry. Only the interface language changes; archive contents retain their export language. Expired or cleaned-up archives show the unavailable message.

The selection page has a Course section with Settings, Participants, Grades and Reports selected by default. These options control which course pages are included. Disabling Settings also disables activity settings, including Database settings. Activity reports remain attached to selected activities when course Reports is disabled. Course-only exports are supported; Select all/Deselect all applies to both course options and selectable activities.

Native Moodle subsections appear in their original course position. Select a subsection to include its accessible content, or select individual activities within it.

Clearing **Participants** replaces participant names on generated pages with archive-local pseudonyms such as `flatarchive_anon_0001`. Each person keeps the same pseudonym across activities, grades and reports. Existing activity anonymity rules still apply. Recognised full-name mentions and matching filenames are also replaced. Review the contents of attachments, abbreviated signatures and other clues in free-text responses before sharing an archive.

There is **no Composer installation, mPDF, Node.js, CDN or JavaScript player required to read the generated pages**. Node.js and Composer are used only by development/test tooling. The plugin's Moodle selection interface uses Moodle's AMD JavaScript loader.

## Supported activities and resources

| Moodle module | Archived material and principal limits |
|---|---|
| Page (`page`) | Formatted content and embedded Moodle files. |
| Book (`book`) | Contents page and chapter pages; hidden chapters require the native viewing permission. |
| Text and media (`label`) | Inline content and media in the course index. |
| File (`resource`) | Main file and companion files, preserving original bytes. |
| Folder (`folder`) | Navigable directory tree and original files. |
| URL (`url`) | Description and external link; the destination website is not downloaded. |
| Glossary (`glossary`) | Approved entries, aliases, categories, authors, readable comments and attachments. Pending entries and ratings are excluded. |
| Wiki (`wiki`) | Latest readable page revisions, local links, files, authors and readable comments. No revision history. |
| Feedback (`feedback`) | Questionnaire and permitted submitted individual responses. No drafts; anonymous responses omit identity and date. |
| Choice (`choice`) | Options and results permitted by publication settings, report permissions and group scope. |
| Forum (`forum`) | Accessible discussions/messages, pin status, nested replies, authors and attachments. |
| Lesson (`lesson`) | Teaching content, answers/solutions and accessible attempt reports; edit permission required. Dynamic navigation is described. |
| Quiz (`quiz`) | Questionnaire/solutions for authorised managers and attempts accessible under Moodle review/report rules. No new random draw or grading. |
| Database (`data`) | List and single-record templates, files, approved and unapproved records with badges. Requires entry management; minimum contribution visibility threshold is documented rather than applied. Custom JavaScript is omitted. |
| Assignment (`assign`) | Instructions, supported submissions, stored grades, feedback text/files. No advanced grading forms or PDF annotation rendering. |
| H5P (`h5pactivity`) | Static Course Presentation, Interactive Video, Question Set, Drag and Drop, Drag the Words; supported nested elements, solutions and available recorded reports. Original `.h5p` retained. No interactive player. `mod_hvp` is not supported. |
| Workshop (`workshop`) | Instructions, native assessment forms, examples and permitted submissions/assessments/grades. Supports accumulative, comments, number-of-errors and rubric strategies. Stored scores are not recalculated. |

IMS content packages and SCORM are outside the supported scope.

Course/activity settings are **documentary snapshots of explicitly selected fields**, not complete configuration dumps. Descriptions (including empty fields), visibility, activity tags and supported settings are included. Password values, secrets, user overrides and arbitrary third-party configuration are excluded. Course/content tags are retained where supported. Every generated content page has a route back to the course index.

Exports respect current Moodle capabilities, visibility and the exporter-specific reporting rules. They can contain student names, submissions and grades. An exported ZIP has no Moodle access control or revocation mechanism: store and share it accordingly.

Section settings are also exported when Settings is selected and the user can update the course. Every accessible section, including empty sections, has a Settings link below its heading. The snapshot includes its description and local media, name, number, default-name choice, visibility and readable access restrictions. Third-party course-format options are excluded.

## Reports

The course index navigation is **Settings · Participants · Gradebook · Reports**. Participants and Gradebook appear only when permitted. Participants lists enrolled users (including inactive enrolments), course-effective roles with course aliases, and enrolment status, within the selected group scope; it requires `moodle/course:viewparticipants`. Gradebook opens stored grades directly. Reports opens a local index containing only course reports:

- **Course reports:** course completion with criteria, activity completion, and participation counts. These cover the whole accessible course, independently of the selected content. Each page records its generation date and group scope and links back to Reports and the course index.

**Activity reports** belong to their activity, not to the course Reports index. For Quiz, Lesson, Feedback, Choice, Assignment, H5P and Workshop, **Settings · Reports** appears on one navigation row. Reports opens a dedicated local page named after the activity and its report type, containing the existing authorised results or the explicit empty-state message. Content is moved rather than duplicated; question solutions are not recorded student attempts. Report details retain their existing back-to-activity links.

Each course report requires its native report capability; grades additionally require `moodle/grade:viewall`. Inaccessible reports are labelled rather than linked. The report population uses actively enrolled users: configured gradebook roles for grades/participation and native completion-tracked users for completion. This differs from the Participants directory, which also includes inactive enrolments. Separate-group restrictions and the current Moodle course group apply. Hidden grade values are omitted without `moodle/grade:viewhidden`; course/category totals are then also omitted to avoid indirect disclosure. Stored grades are not recalculated.

Participation uses Moodle's preferred enabled SQL log reader, retained participant-level web/web-service events up to the snapshot timestamp, and distinct event seconds per read/contribution category. Anonymous events require the native permission. It does not include IP addresses, raw event payloads, purged logs, legacy logs or external log stores. Missing log support is stated explicitly. This release does not export every installed custom report, live logs, statistics or analytics: the gradebook and the three course reports above are supported.

## Static content and security boundaries

Generated HTML is cleaned using Moodle APIs and finalised with a restrictive Content Security Policy. Scripts and forms cannot be used as interactive activities; embedded external applications become links. Native image/audio/video playback remains possible. Remote media and external links may require Internet access.

Original attachments, including HTML/SVG/Office documents and source H5P packages, are preserved rather than disinfected. They are outside the generated-page policy. This plugin is not an antivirus, a content sandbox or a guarantee against every attack. Read [SECURITY.md](SECURITY.md) before deployment.

Common LaTeX formulas are converted to static, native MathML in generated pages, without a JavaScript player or a server TeX installation. Unsupported or invalid formulas remain as source with an explicit notice. This is a bounded subset, not a full LaTeX engine: see [supported notation and limits](docs/MATH.md).

Multilingual content markers such as `{mlang}` and FilterCodes `{multilang xx}` are preserved as source content; no additional cross-language navigation is generated. No claim is made that all third-party question types, field plugins or embedded applications can be rendered faithfully.

## Development and verification

```sh
npm ci
npm test
npm run build
git diff --exit-code -- amd/build
phpcs --standard=.phpcs.xml --extensions=php .
python3 scripts/package-plugin.py --output /tmp/local_flatarchive.zip
```

PHPCS must have `moodle-extra` installed. PHPUnit needs a separate Moodle test installation and database: use the workflow in `.github/workflows/tests.yml` or `moodle-plugin-ci phpunit --fail-on-warning` in its configured environment. Never point PHPUnit at a production database. The package builder includes tracked runtime/documentation files only: stage new files before packaging.

- [UML component and sequence diagrams (FR/EN)](docs/UML.md)
- [Architecture and code responsibilities](docs/ARCHITECTURE.md)
- [Runtime, development and CI dependencies](docs/DEPENDENCIES.md)
- [Security model and reporting](SECURITY.md)
- [2026-10-13 review and verification record](docs/AUDIT-2026-10-13.md)

## Institution design

Plugin settings offer three editable CSS starters (Institutional blue, Modern green, Classic typography) and None. The saved CSS is bundled as a local stylesheet for generated archive pages. All body elements receive `flatarchive-*` hooks. See [appearance configuration and selector reference](docs/APPEARANCE.md).

## License

Plugin code: GNU GPL v3 or later, Edunover. Course content and attachments retain their own rights. Icons are copied from installed Moodle modules. See the individual development-tool licenses in the npm lockfile and their distributions.
