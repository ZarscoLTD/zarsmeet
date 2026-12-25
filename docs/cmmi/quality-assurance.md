# Process quality assurance

> Product: Zarsx Meet Community (repository ZarscoLTD/zarsmeet). Status: first issue of the full set, written 2026-12-26 from the real
> project records. Owner: Product owner (Name: ____________). Reviewed by: QA (Name: ____________).
> Figures were taken from the repository at commit 1a535ee (master, 2026-12-18). Re-run the commands to refresh them.

**Practice areas:** Process Quality Assurance (PQA).

QA objectively checks that the work follows the process in organizational-process-policy.md.

## Audit checks

| Check | When | By |
|---|---|---|
| Branch and tag rule followed (see policy) | each release | QA |
| Version number, changelog and tag agree | each release | QA |
| No secret or customer file committed | each release | QA |
| phpunit passes | each release | QA |
| no paid-edition module in the tree | each release | QA |
| install on a clean server from the README steps | each release | QA |

## Non-compliance

A finding is written in the commit or issue that fixes it. If the same finding happens twice, causal-analysis.md is used to find the cause and prevent it.

## Evidence

`git log`, `git tag`, the release output and the checks in verification-and-validation.md.

## Gaps

- No written audit log yet; from now on each release adds a line to the release notes saying the checks above were run.
