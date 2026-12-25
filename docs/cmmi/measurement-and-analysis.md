# Measurement and analysis

> Product: Zarsx Meet Community (repository ZarscoLTD/zarsmeet). Status: first issue of the full set, written 2026-12-26 from the real
> project records. Owner: Product owner (Name: ____________). Reviewed by: QA (Name: ____________).
> Figures were taken from the repository at commit 1a535ee (master, 2026-12-18). Re-run the commands to refresh them.

**Practice areas:** Managing Performance and Measurement (MPM).

## Measurement objectives

| Need | Measure | Source |
|---|---|---|
| Know how much is delivered | commits and tags per month | git |
| Know release quality | fix commits as a share of all commits | git log |
| Know verification depth | test files and test cases | test folders |
| Know process stability | weekly commits and days between releases with control limits | git |

## Current numbers (git, 2026-12-18)

| Measure | Value | How to check |
|---|---|---|
| First commit | 2026-11-13 | `git log --reverse --format=%ad --date=short \| head -1` |
| Commits | 10 (0 merges) | `git rev-list --count HEAD` |
| Working days with commits | 8 | `git log --format=%ad --date=short \| sort -u \| wc -l` |
| Release tags | 3, latest v2.1.1 | `git tag` |
| Changelog sections | 0 | `grep -c '^## ' CHANGELOG.md` |
| Automated tests | 97 test files, about 560 test cases | find files named *Test.php, *Test.kt, *.test.*, count `function test`, `@Test`, `it(` |
| Fix-type commits | 0 (0 % of commits) | `git log -i -E --grep='fix\|bug\|crash' --oneline \| wc -l` |
| Reverts | 0 | `git log --grep='^Revert'` |

## Commits per month

| Month | Commits |
|---|---|
| 2026-11 | 7 |
| 2026-12 | 3 |

## Releases per month

| Month | Tags |
|---|---|
| 2026-11 | 2 |
| 2026-12 | 1 |

## Baselines and statistical process control

Each measure has a baseline (mean) and control limits (mean plus and minus three standard deviations), calculated from the real history.

- Weekly commits (week 1 starts on the first commit day, 6 weeks, zero weeks included): mean 1.7, standard deviation 1.7, upper control limit 6.8, lower control limit 0.0. Weeks above the upper limit: none.
- Days between releases (tags, 2 intervals): mean 13.0, standard deviation 11.0, longest 24, shortest 2.
- Caution: only 6 weekly points exist. Control limits from fewer than about 20 points are indicative only; they become a real baseline when the history is long enough.

How the limits are used: a point outside the limits (a very busy week, a very long gap between releases) is a special cause. It is looked at in the next review; if it was a problem, it goes to causal-analysis.md. Points inside the limits are normal variation and are not chased one by one.

## Analysis

- Throughput is read from commits per month; a drop or peak is compared with the release dates above.
- Fix-type commits are 0 % of all commits; this is the first defect-rate baseline and is watched from release to release.

## Data quality and storage

Numbers come only from git and the test folders, so anyone can repeat them. Data is stored in this file and refreshed at each minor version.

## Gaps

- Effort and lead time per task are not recorded.
- Defects are counted by commit message words, which is approximate.
