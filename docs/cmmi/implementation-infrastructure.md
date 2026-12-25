# Implementation infrastructure

> Product: Zarsx Meet Community (repository ZarscoLTD/zarsmeet). Status: first issue of the full set, written 2026-12-26 from the real
> project records. Owner: Product owner (Name: ____________). Reviewed by: QA (Name: ____________).
> Figures were taken from the repository at commit 1a535ee (master, 2026-12-18). Re-run the commands to refresh them.

**Practice areas:** Implementation Infrastructure (II), Process Asset Development (PAD).

Implementation infrastructure is what lets the team follow the process every day: tools, environments, templates and places to keep records.

## Environment and tools

| Need | What Zarsx Meet Community uses |
|---|---|
| Stack | Laravel (PHP 8.x) PWA with modules (Modules/), Vite front end, PHPUnit tests in tests/, scripts/make-personal.sh, generate-icons.php |
| Source control | git, remote repository ZarscoLTD/zarsmeet on GitHub (private) |
| Build and release | Generate the community tree, run the tests, update VERSION and README, tag vX.Y.Z on master. |
| Verification | tests under tests/ (Feature, Unit and Browser, counted by the commands in measurement-and-analysis.md) run with phpunit; call features are mapped in docs/CALL_FEATURE_MAP.md. |
| Backups | the Git remote plus the owner's machine; signing keys backed up by the owner outside git |

## Items under control (see configuration-management.md)

- app/, Modules/, routes/, resources/, database/
- VERSION, README.md, LICENSE
- scripts/
- docs/CALL_FEATURE_MAP.md

## Templates and records

- Commit message: one line saying what changed and why.
- Changelog entry: version, date, what changed for the user.
- Risk, decision and cause records: tables in risk-management.md, decision-analysis.md and causal-analysis.md.
- Review record: peer-review.md checklist.

## Maintenance of the infrastructure

The Developer keeps tool versions pinned (lock files, Gradle wrapper, version file) and changes them only through a normal commit with the checks run afterwards. A tool that is unsafe or unmaintained is replaced and the change is written in decision-analysis.md.

## Gaps

- No continuous integration server runs the checks automatically; the release manager runs them before a release. Adding a CI job is an improvement proposal for organizational-performance.md.
