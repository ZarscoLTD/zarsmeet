# Requirements management

> Product: Zarsx Meet Community (repository ZarscoLTD/zarsmeet). Status: first issue of the full set, written 2026-12-26 from the real
> project records. Owner: Product owner (Name: ____________). Reviewed by: QA (Name: ____________).
> Figures were taken from the repository at commit 1a535ee (master, 2026-12-18). Re-run the commands to refresh them.

**Practice areas:** Requirements Development and Management (RDM).

## Sources of requirements

Feature scope of the Community edition set by the owner (basics only), community pull requests, and the Meet requirements in the zarsmeet repository.

## How a requirement is handled

1. Requirement arrives (owner message, user feedback, bug report, backlog line).
2. It is written as a task with a clear result the user can see.
3. It is built and checked (verification-and-validation.md).
4. It is listed in the changelog of the version that delivers it, which is the trace from request to release.
5. A change of requirement is a new task; the old line is deleted, not left behind.

## Traceability

| From | To | How to trace |
|---|---|---|
| Request | Commit | commit message names the feature; `git log --grep` |
| Commit | Release | `git tag --contains <hash>` |
| Release | Changelog | tag notes and commit messages (no CHANGELOG.md in this repository) |
| Requirement | Test | tests under tests/ (Feature, Unit and Browser, counted by the commands in measurement-and-analysis.md) run with phpunit; call features are mapped in docs/CALL_FEATURE_MAP.md. |

## Requirement quality rules

- One request, one visible result.
- Wording is simple; a non-technical person can read it.
- No feature is claimed that does not exist; planned items are marked as planned.

## Gaps

- Requirements are not given numeric ids; the commit and changelog line are the id. A requirement id column is an improvement proposal.
