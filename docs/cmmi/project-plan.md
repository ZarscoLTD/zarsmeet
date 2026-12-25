# Project plan

> Product: Zarsx Meet Community (repository ZarscoLTD/zarsmeet). Status: first issue of the full set, written 2026-12-26 from the real
> project records. Owner: Product owner (Name: ____________). Reviewed by: QA (Name: ____________).
> Figures were taken from the repository at commit 1a535ee (master, 2026-12-18). Re-run the commands to refresh them.

**Practice areas:** Planning (PLAN), Estimating (EST), Monitor and Control (MC).

## Scope

Community edition of Zarsx Meet: chat, voice and video calls, meetings with captions, recording and breakout rooms, mail and calendar, self-hosted by the customer. Free with a short licence; only the basics; updated when needed; pull requests welcome. Built from the Meet repository (zarsmeet) by its make-community script.

Scope source: Feature scope of the Community edition set by the owner (basics only), community pull requests, and the Meet requirements in the zarsmeet repository.

## Life cycle

Iterative and release based. Each cycle: request -> change on the working branch -> checks -> release. Release rule: master only. The community tree is produced from the Meet repository; fixes are made in Meet and carried over, features of the paid editions are removed on purpose.

## Timeline (real)

| Date | Milestone | Evidence |
|---|---|---|
| 2026-11-13 | First commit: "ZARSX Meet Community 1.6.6" | `git log --reverse` (commit 9234869) |
| 2026-12-09 | Latest release: v2.1.1 | `git tag` |
| 2026-12-18 | Current head 1a535ee on master | `git log -1` |

Most recent releases:

| Date | Tag |
|---|---|
| 2026-11-13 | v1.6.6 |
| 2026-11-15 | v1.9.0 |
| 2026-12-09 | v2.1.1 |

## Estimating

No effort estimates (hours or points) are recorded. Planning uses measured throughput instead: 10 commits over 8 working days and 3 tags (measurement-and-analysis.md). Estimates of effort per task are an improvement proposal.

## Monitor and control

- Progress is checked from the commit log and the changelog; open work is kept in the owner's task notes.
- Before each release the checks in verification-and-validation.md are run and the result is recorded in the release commit or tag notes.
- Blockers that only the owner can solve are written down and raised in the same session.

## Roles

| Role | Name | Responsibility |
|---|---|---|
| Product owner | Name: | Gives requirements, sets price / policy / scope, approves each release |
| Developer | Name: | Builds, writes tests, keeps the changelog and notes |
| QA | Name: | Runs the checks in verification-and-validation.md, reviews the evidence |
| Release manager | Name: | Builds, signs, tags and publishes; checks the published result |

## Gaps

- Planned versus actual effort cannot be compared yet.
- The history is short (10 commits): plans and numbers here are a start, not a baseline.
