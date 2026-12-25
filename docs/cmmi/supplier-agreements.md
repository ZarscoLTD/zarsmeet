# Supplier agreement management

> Product: Zarsx Meet Community (repository ZarscoLTD/zarsmeet). Status: first issue of the full set, written 2026-12-26 from the real
> project records. Owner: Product owner (Name: ____________). Reviewed by: QA (Name: ____________).
> Figures were taken from the repository at commit 1a535ee (master, 2026-12-18). Re-run the commands to refresh them.

**Practice areas:** Supplier Agreement Management (SAM).

## Suppliers and tools used

| Supplier | Used for | How it is controlled |
|---|---|---|
| Laravel, Composer packages, npm packages | application and build | composer.lock and package-lock.json pin versions |
| Meet (zarsmeet repository) | source of all community code | internal supplier |
| Community contributors | pull requests | reviewed by the owner before merge (peer-review.md) |

## Rules

1. A supplier is chosen with the criteria in decision-analysis.md (cost, risk, licence, maintenance).
2. Versions are pinned (lock files, Gradle wrapper, version numbers) so a build is repeatable.
3. A new or upgraded supplier component is tested before release.
4. Licences are checked: no component is used whose licence forbids our use.
5. A supplier problem (security fix, end of life) is handled as a risk (risk-management.md).

## Gaps

- No written service-level agreements exist with external suppliers; their public terms apply.
