# Process asset library

> Product: Zarsx Meet Community (repository ZarscoLTD/zarsmeet). Status: first issue of the full set, written 2026-12-26 from the real
> project records. Owner: Product owner (Name: ____________). Reviewed by: QA (Name: ____________).
> Figures were taken from the repository at commit 1a535ee (master, 2026-12-18). Re-run the commands to refresh them.

**Practice areas:** Process Asset Development (PAD), Implementation Infrastructure (II).

The library is the set of real files used to plan, build, check and release Zarsx Meet Community. All live in the repository unless noted.

| Asset | Where | Used for |
|---|---|---|
| README | README.md (where present) | What the product is and how to build it |
| Changelog | CHANGELOG.md (0 sections) or the commit log | What changed in each version |
| Release path | Generate the community tree, run the tests, update VERSION and README, tag vX.Y.Z on master. | Producing and publishing a version |
| Tests | tests under tests/ (Feature, Unit and Browser, counted by the commands in measurement-and-analysis.md) run with phpunit; call features are mapped in docs/CALL_FEATURE_MAP.md. | Automated and manual verification |
| CMMI set | docs/cmmi/*.md | This process description |
| app/, Modules/, routes/, resources/, database/ | in the repository | part of the product |
| VERSION, README.md, LICENSE | in the repository | part of the product |
| scripts/ | in the repository | part of the product |
| docs/CALL_FEATURE_MAP.md | in the repository | part of the product |

Cross-product notes outside the repository (owner's machine): `~/zarsco/MEMORY.md` and `~/zarsco/memory/`.

## Maintenance

An asset is changed in a normal commit; the message says what changed. Out-of-date rules are deleted, not left to confuse.
