# Risk and opportunity management

> Product: Zarsx Meet Community (repository ZarscoLTD/zarsmeet). Status: first issue of the full set, written 2026-12-26 from the real
> project records. Owner: Product owner (Name: ____________). Reviewed by: QA (Name: ____________).
> Figures were taken from the repository at commit 1a535ee (master, 2026-12-18). Re-run the commands to refresh them.

**Practice areas:** Risk and Opportunity Management (RSK).

## Method

Risks are listed with impact and the action already in place. The Product owner reviews the list at each minor version and whenever a new risk is found. A risk that happens becomes a record in causal-analysis.md.

## Risk register

| No | Risk | Impact | Mitigation | Status |
|---|---|---|---|---|
| 1 | Community tree falls behind security fixes made in Meet | known holes in customer installs | carry over every security fix with the next community tag; note the Meet commit in the commit message | open, reviewed each minor version |
| 2 | Paid-edition code leaks into the free tree | business loss | make-community script removes it; check the file list before tagging | open, reviewed each minor version |
| 3 | Self-hosted installs on unknown servers | support load, weak setups | README lists requirements and install steps; no promise of support | open, reviewed each minor version |
| 4 | VERSION file and README / tag disagree | confusing updates | check the three agree before tagging (VERSION 2.1.0 vs README / tag 2.1.1 was found on 2026-12-26 and is recorded as a gap) | open, reviewed each minor version |

## Opportunities

- Reuse of the shared ZARSCO shells and scripts across products lowers cost per release.
- Each fixed defect gets a test or a checklist line, which lowers the risk of the same defect returning.

## Gaps

- Risk likelihood is not scored numerically; the owner judges high / medium / low in the review.
