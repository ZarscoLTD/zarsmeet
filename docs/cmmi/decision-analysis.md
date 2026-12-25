# Decision analysis and resolution

> Product: Zarsx Meet Community (repository ZarscoLTD/zarsmeet). Status: first issue of the full set, written 2026-12-26 from the real
> project records. Owner: Product owner (Name: ____________). Reviewed by: QA (Name: ____________).
> Figures were taken from the repository at commit 1a535ee (master, 2026-12-18). Re-run the commands to refresh them.

**Practice areas:** Decision Analysis and Resolution (DAR).

## When a formal decision is made

A formal decision is written when a choice is costly to reverse: changing the technology stack, the signing key or package id, the data format, the release path, a supplier, or a policy that customers see.

## Method

1. State the problem and the criteria (cost, risk, user effect, effort, reversibility).
2. List at least two options, one of them "do nothing".
3. Compare against the criteria.
4. The Product owner decides; the decision is written below with the date and the commit.

## Decision records

| Date | Decision | Alternatives | Reason | Evidence |
|---|---|---|---|---|
| 2026-11-13 | Start the repository and keep one working branch flow: master only. The community tree is produced from the Meet repository; fixes are made in Meet and carried over, features of the paid editions | other flows | smallest process that still gives tagged baselines | git history |
| 2026-11-13 | Stack: Laravel (PHP 8.x) PWA with modules (Modules/), Vite front end, PHPUnit tests in tests/, scripts/make-personal.sh, generate-icons.php | other stacks | fits the team and the owner's existing products | repository layout |

New decisions are added at the bottom as a new row, with the commit hash that carries them.

## Gaps

- Earlier decisions made in chat are only partly written down. Important ones found later are added with their real date.
