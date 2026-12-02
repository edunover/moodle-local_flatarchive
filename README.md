# Flat Archive for Moodle

**English** · [Français](README.fr.md)

Flat Archive turns selected Moodle course contents into a portable **static HTML archive**. Extract the generated ZIP and open `index.html`; the other files are in `resources/`. It complements Moodle backups and is not a restore format or an interactive course player.

> **Beta — testing only.** Provided as is, without warranty to the extent permitted by applicable law. Use a test instance and synthetic or anonymised data; back up before installation and verify generated archives. Liability limitations do not exclude mandatory legal rights. [Full warning](docs/BETA_WARNING.md#english).

## Current testing release

**0.3.0-beta.3 — build 2026120203 — Moodle 4.4–5.3.**

**[Download the installable ZIP](https://github.com/edunover/moodle-local_flatarchive/releases/download/v0.3.0-beta.3/local_flatarchive-0.3.0-beta.3.zip)** · [Release and checksums](https://github.com/edunover/moodle-local_flatarchive/releases/tag/v0.3.0-beta.3) · [Tester guide](docs/BETA_TESTING.en.md)

No GitHub account is needed to download. Use `local_flatarchive-0.3.0-beta.3.zip` from the release assets, not the automatic “Source code” archives or a ZIP of `main`. Upgrade through Moodle’s normal installer without uninstalling the plugin.

Beta.3 includes native subsections, consistent participant pseudonyms when Participants is cleared, lower-memory HTML finalisation, session unlocking during export/download, and a recorded generation time on the confirmation page. The beta.2 corrections remain included. The export stays synchronous and subject to server limits; attachment contents are not automatically anonymised.

The core plugin supports documented **standard Moodle activities/resources**. IMS/SCORM and `mod_hvp` are excluded; third-party activity exporters belong in extensions. Static H5P support has a documented scope. Real Compilatio compatibility confirmation remains pending in [issue #5](https://github.com/edunover/moodle-local_flatarchive/issues/5); Compilatio reports/scores are not exported.

## Documentation and feedback

- [Full English README for the published version](https://github.com/edunover/moodle-local_flatarchive/blob/v0.3.0-beta.3/README.md)
- [FR/EN release notes](docs/RELEASE-0.3.0-beta.3.md)
- [Architecture](docs/ARCHITECTURE.md), [UML diagrams](docs/UML.md), [dependencies](docs/DEPENDENCIES.md)
- [Security policy](SECURITY.md#english)
- [Beta feedback form](https://github.com/edunover/moodle-local_flatarchive/issues/new?template=beta_feedback.yml), or [christophe@edunover.eu](mailto:christophe@edunover.eu)

Include build **2026120203**, Moodle/PHP/browser, tested options, outcome, duration and ZIP size. Do not post real course archives, personal data or secrets publicly.

This default branch provides the project entry point and current documentation. **[The source corresponding to this release is at tag v0.3.0-beta.3](https://github.com/edunover/moodle-local_flatarchive/tree/v0.3.0-beta.3)**. Previous releases remain available. Plugin code is licensed under GNU GPL v3 or later.
