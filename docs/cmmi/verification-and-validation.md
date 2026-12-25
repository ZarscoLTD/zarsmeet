# Verification and validation

> Product: Zarsx Meet Community (repository ZarscoLTD/zarsmeet). Status: first issue of the full set, written 2026-12-26 from the real
> project records. Owner: Product owner (Name: ____________). Reviewed by: QA (Name: ____________).
> Figures were taken from the repository at commit 1a535ee (master, 2026-12-18). Re-run the commands to refresh them.

**Practice areas:** Verification and Validation (VV), Technical Solution (TS), Product Integration (PI).

## Verification (built right)

tests under tests/ (Feature, Unit and Browser, counted by the commands in measurement-and-analysis.md) run with phpunit; call features are mapped in docs/CALL_FEATURE_MAP.md.

Measured at commit 1a535ee: 97 automated test files, about 560 test cases (counted by pattern, see measurement-and-analysis.md). Locations (folder, files): tests (62), tests/Browser (35).

## Release check list

- phpunit passes
- no paid-edition module in the tree
- install on a clean server from the README steps
- version number, changelog and tag agree
- no secret or customer file in the commit list

## Validation (right thing built)

The Product owner uses the new version on a real device or server before it is announced. User feedback from the previous version is read first and each point is either fixed in the next version or written down as not done.

## Technical solution and integration

- Design notes: Laravel (PHP 8.x) PWA with modules (Modules/), Vite front end, PHPUnit tests in tests/, scripts/make-personal.sh, generate-icons.php.
- Integration: the parts of the product (see configuration-management.md) are built together by the release path, so a version is always one consistent set.

## Peer review

See peer-review.md.

## Gaps

- Test coverage per area is not measured; only the number of files and cases is.
