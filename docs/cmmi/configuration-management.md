# Configuration management

> Product: Zarsx Meet Community (repository ZarscoLTD/zarsmeet). Status: first issue of the full set, written 2026-12-26 from the real
> project records. Owner: Product owner (Name: ____________). Reviewed by: QA (Name: ____________).
> Figures were taken from the repository at commit 1a535ee (master, 2026-12-18). Re-run the commands to refresh them.

**Practice areas:** Configuration Management (CM).

## Configuration items

- app/, Modules/, routes/, resources/, database/
- VERSION, README.md, LICENSE
- scripts/
- docs/CALL_FEATURE_MAP.md

## Version control

- All items are in git, remote ZarscoLTD/zarsmeet (private). Branch rule: master only. The community tree is produced from the Meet repository; fixes are made in Meet and carried over, features of the paid editions are removed on purpose.
- Commits: 10 (0 merge commits). Branch now: master.
- Releases: 3 tags, latest v2.1.1 (2026-12-09). A tag is never moved after publishing.

## Baselines

A release tag is the baseline for that version. The tag, the version number inside the product (version file / build.gradle.kts / package file) and the changelog must agree before the tag is pushed.

## Change control

1. A change is made on the working branch.
2. Checks are run (verification-and-validation.md).
3. The commit message states the change.
4. Release goes through the release path: Generate the community tree, run the tests, update VERSION and README, tag vX.Y.Z on master.

## Secrets and signing

Keys, keystores, passwords, client credential files and customer data are kept out of git and listed in .gitignore. The release manager checks the file list before tagging.

## Status accounting

`git status`, `git log`, `git tag` give the status of every item at any time.

## Gaps

- Configuration audits (comparing the built package with the tag) are done by hand when releasing; a checksum file in each release is the aim.
