---
title: "Activity · Git, sincronizzazione e conflitti"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, activity, git-e-conflitti]
qmd: "Activity Git, sincronizzazione e conflitti"
---

# Activity · Git, sincronizzazione e conflitti

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [testcase hierarchy decision](#testcase-hierarchy-decision-6c0a69e1b9) · `wiki/memories/testcase-hierarchy-decision-.md` · stato deprecated
- [git merge conflict inventory](#git-merge-conflict-inventory-789721d8b6) · `wiki/troubleshooting/git-merge-conflict-inventory-.md` · stato deprecated
- [Git Conflict Inventory](#git-merge-conflict-inventory-april-3f269392ba) · `wiki/troubleshooting/git-merge-conflict-inventory-april.md`

<a id="testcase-hierarchy-decision-6c0a69e1b9"></a>

## testcase hierarchy decision

Fonte `wiki/memories/testcase-hierarchy-decision-.md` · stato deprecated

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "testcase hierarchy decision (alias)"
type: alias
status: deprecated
updated: 2026-11-17
qmd: "alias superseded testcase-hierarchy-decision-.md"
superseded_by: "./testcase-hierarchy-decision.md"
~~~

</details>

Stub alias post-strip data/timestamp. Canonico: [./testcase-hierarchy-decision.md](../reference/raccolta-verifiche-parte-b.md#testcase-hierarchy-decision-e9551a9b04).


<a id="git-merge-conflict-inventory-789721d8b6"></a>

## git merge conflict inventory

Fonte `wiki/troubleshooting/git-merge-conflict-inventory-.md` · stato deprecated

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "git merge conflict inventory (alias)"
type: alias
status: deprecated
updated: 2026-11-17
qmd: "alias superseded git-merge-conflict-inventory-.md"
superseded_by: "./git-merge-conflict-inventory.md"
~~~

</details>

Stub alias post-strip data/timestamp. Canonico: [./git-merge-conflict-inventory.md](../reference/raccolta-strumenti.md#git-merge-conflict-inventory-537ef5e8b0).


<a id="git-merge-conflict-inventory-april-3f269392ba"></a>

## Git Conflict Inventory

Fonte `wiki/troubleshooting/git-merge-conflict-inventory-april.md`

- Date: 2026-04-28
- Owner: Modules/Activity
- Files with conflict markers: 21

#### Files

- docs/anti-pattern-model-env-hack.md
- docs/archive/module-analysis.md
- docs/business-logic-analysis-1.md
- docs/business-logic-analysis.md
- docs/business-logic.md
- docs/coverage-full.md
- docs/dual-label-chart-widget-implementation.md
- docs/env-development-configuration.md
- docs/errori/subject-id-causer-id-uuid-migration-fix.md
- docs/filament-5-nested-resources-complete-guide.md
- docs/filament/archive/filament-v4-icon-size-fix.md
- docs/filament/filament-v4-icon-size-fix.md
- docs/index.md
- docs/jpgraph-class-reference-comprehensive-analysis.md
- docs/module.md
- docs/nested-resources.md
- docs/prd.md
- docs/roadmap/README.md
- docs/roadmap/legacy/legacy-roadmap-vision.md
- docs/simplechartwidget-quality-analysis.md
- docs/testing.md

#### Notes

- Inventory generated from `rg -l "^(<<<<<<<|=======|>>>>>>>)"`.
- Use this list as a volatile coordination map; re-open each file before editing because other agents may resolve items in parallel.
