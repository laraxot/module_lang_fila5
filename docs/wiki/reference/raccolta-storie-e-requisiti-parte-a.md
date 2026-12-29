---
title: "Lang · Storie e requisiti parte a"
type: reference
qmd: "Lang Storie e requisiti parte a indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
created: 2026-12-23
updated: 2026-12-24
---

# Lang · Storie e requisiti parte a

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [Ritiro Lang HTTP Switcher/Change su widget cablato nel tema](#0092-retire-lang-http-switchers-story-dbb518969d) · `stories/0092-retire-lang-http-switchers.story.md`
- [Lang: AutoLabelAction hardening and type safety](#0096-lang-autolabelaction-hardening-story-d96b555d3b) · `stories/0096-lang-autolabelaction-hardening.story.md`
- [lang docs conflict marker cleanup 2026 09 22.story](#0097-lang-docs-conflict-marker-cleanup-story-085d0bcef2) · `stories/0097-lang-docs-conflict-marker-cleanup.story.md`
- [lang docs conflict marker cleanup 2026 09 22.story](#0098-lang-docs-conflict-marker-cleanup-22-story-3dc1f953bb) · `stories/0098-lang-docs-conflict-marker-cleanup-22.story.md`
- [Lang: fix array_replace_recursive TypeError in FileLoader](#0102-lang-translation-loading-fix-story-4541d0dacc) · `stories/0102-lang-translation-loading-fix.story.md`
- [lang docs conflict marker cleanup 2026 09 22.story](#0103-lang-docs-conflict-marker-cleanup-story-1643b8702b) · `stories/0103-lang-docs-conflict-marker-cleanup.story.md`
- [Ritiro Lang HTTP Switcher/Change su widget cablato nel tema](#0113-retire-lang-http-switchers-story-8cde497e85) · `stories/0113-retire-lang-http-switchers.story.md`
- [lang docs conflict marker cleanup 2026 09 22.story](#0117-lang-docs-conflict-marker-cleanup-story-c14710575a) · `stories/0117-lang-docs-conflict-marker-cleanup.story.md`
- [Ritiro Lang HTTP Switcher/Change su widget cablato nel tema](#12-1-retire-lang-http-switchers-story-73ab6bc634) · `stories/12.1.retire-lang-http-switchers.story.md`
- [Lang: contratti PHPStan test harness](#7-2-phpstan-test-harness-contracts-story-fa165b8f12) · `stories/7.2.phpstan-test-harness-contracts.story.md`
- [LANG-7.3: PHPStan: dichiarare i param type mancanti (gate typeCoverage 99 % full-tree)](#7-3-phpstan-paramtype-coverage-story-edc565047f) · `stories/7.3.phpstan-paramtype-coverage.story.md`
- [Lang: fix PHPStan method.staticCall dopo migrazione canonical Schemas](#7-4-phpstan-canonical-schemas-static-call-fix-story-81d70f4b28) · `stories/7.4.phpstan-canonical-schemas-static-call-fix.story.md`
- [Story 8.11: PHPStan L10 test fixtures and test files type fixes](#8-11-phpstan-l10-test-types-fix-story-c3355a8939) · `stories/8.11-phpstan-l10-test-types-fix.story.md`
- [Niente testi fissi nelle Blade del modulo Lang (multilingua it/en/de/es)](../../../../Geo/docs/wiki/reference/raccolta-storie-e-requisiti-parte-f.md#blade-i18n-no-hardcoded-text-story-b5a327b667) · `stories/blade-i18n-no-hardcoded-text.story.md`
- [changelog case duplicate and merge conflict.story](#changelog-case-duplicate-and-merge-conflict-story-a3152ea4b6) · `stories/changelog-case-duplicate-and-merge-conflict.story.md`
- [Lang Module: Table Audit and $model Property](../../../../Geo/docs/wiki/reference/raccolta-storie-e-requisiti-parte-f.md#continuation-story-40fba35a1b) · `stories/continuation.story.md`
- [DCP-436: il traduttore registra le chiavi dinamiche di validation.attributes](#dcp-436-traduttore-registra-le-chiavi-dinamiche-di-validatio-712859e5ad) · `stories/dcp-436-traduttore-registra-le-chiavi-dinamiche-di-validation-attributes.story.md`
- [Lang: audit e ricostruzione indice docs/index.md](../../../../Geo/docs/wiki/reference/raccolta-storie-e-requisiti-parte-f.md#docs-index-audit-story-c3fe3fa749) · `stories/docs-index-audit.story.md`
- [Docs Lang: studio del codice e correzione degli ingressi (DOC-010, DOC-002)](#docs-lang-studio-story-80369b26a8) · `stories/docs-lang-studio.story.md`
- [Riordino della docs del modulo Lang](#docs-organization-lang-story-976bbda9ec) · `stories/docs-organization-lang.story.md`
- [Localizzazione editoriale e URL canonici](#inbound-content-localization-story-e6fa16a87f) · `stories/inbound-content-localization.story.md`
- [Lang: AutoLabelAction hardening and type safety](#lang-autolabelaction-hardening-story-643580556c) · `stories/lang-autolabelaction-hardening.story.md`
- [lang docs conflict marker cleanup 2026 09 22.story](#lang-docs-conflict-marker-cleanup-story-story-d461868b21) · `stories/lang-docs-conflict-marker-cleanup-story.story.md`
- [lang docs conflict marker cleanup 2026 09 22.story](#lang-docs-conflict-marker-cleanup-story-3b39f5c937) · `stories/lang-docs-conflict-marker-cleanup.story.md`
- [Decidere il destino di docs/graphify e resources/lang tracciati in Lang](#lang-docs-graphify-tracked-story-8a035f10ec) · `stories/lang-docs-graphify-tracked.story.md`
- [Lang: ridurre l'uso di mixed dove il tipo reale e' desumibile](#lang-mixed-type-reduction-story-f7586be742) · `stories/lang-mixed-type-reduction.story.md`
- [Lang: app/Services retired, no-services-rule compliance](#lang-services-to-actions-story-d141f1a101) · `stories/lang-services-to-actions.story.md`
- [Lang: fix array_replace_recursive TypeError in FileLoader](#lang-translation-loading-fix-story-c48751c5ee) · `stories/lang-translation-loading-fix.story.md`
- [Lang: scritture di traduzione in produzione, sonde PHPStan e residui Livewire](#lang-translation-writes-and-probes-story-235c25dbb6) · `stories/lang-translation-writes-and-probes.story.md`
- [Lingue supportate in un solo posto](#locales-single-source-story-76e978a8fc) · `stories/locales-single-source.story.md`
- [Rimozione @phpstan-ignore da Lang (trait.unused)](../../../../Geo/docs/wiki/reference/raccolta-storie-e-requisiti-parte-f.md#phpstan-ignore-removal-story-f0473d16d5) · `stories/phpstan-ignore-removal.story.md`
- [Niente traduzioni segnaposto, niente titoli di sezione doppi](#placeholder-translations-story-2d8861a498) · `stories/placeholder-translations.story.md`
- [STORY  Services -  Actions nel modulo Lang (TranslatorService)](#services-to-actions-lang-story-b6f7604847) · `stories/services-to-actions-lang.story.md`
- [XotBaseResourceTable model audit - Lang/TranslationFilesTable](#xotbaseresourcetable-model-audit-batch-tenant-limesurvey-lan-6ef4146fea) · `stories/xotbaseresourcetable-model-audit-batch-tenant-limesurvey-lang-ai.story.md`
- [BMAD Method v6.3 operativo nel progetto](../../../../Geo/docs/wiki/reference/raccolta-storie-e-requisiti-parte-f.md#bmad-method-58f06866a8) · `wiki/bmad-method.md`

<a id="0092-retire-lang-http-switchers-story-dbb518969d"></a>

## Ritiro Lang HTTP Switcher/Change su widget cablato nel tema

Fonte `stories/0092-retire-lang-http-switchers.story.md` · stato ready-for-dev

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "12.1.retire lang http switchers.story"
issues: []
discussions: []
id: "12.1"
epic: 12
story: "1"
title: "Ritiro Lang HTTP Switcher/Change su widget cablato nel tema"
slug: retire-lang-http-switchers
status: ready-for-dev
scope: module:Lang
epic_title: 12 — Lang Http/Livewire → widget
github:
  repository: https://github.com/laraxot/module_lang_fila5
  issues: https://github.com/laraxot/module_lang_fila5/issues/56
  discussions: https://github.com/laraxot/module_lang_fila5/discussions/57
  issue_status: "aperta"
related: []
~~~

</details>

Testo uguale o quasi a [12.1: Ritiro Lang HTTP Switcher/Change su widget cablato nel tema](../argomenti/storie-aperte.md#0046-retire-lang-http-switchers-fbfa31549d). Originale: `git show f6c6bfbc93:laravel/Modules/Lang/docs/wiki/reference/raccolta-storie-e-requisiti-parte-a.md`.

Righe presenti solo qui:


**12.1: Ritiro Lang HTTP Switcher/Change su widget cablato nel tema**


<a id="0096-lang-autolabelaction-hardening-story-d96b555d3b"></a>

## Lang: AutoLabelAction hardening and type safety

Fonte `stories/0096-lang-autolabelaction-hardening.story.md` · stato ready-for-dev

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "lang autolabelaction hardening.story"
issues: []
discussions: []
title: "Lang: AutoLabelAction hardening and type safety"
type: story
module: Lang
slug: lang-autolabelaction-hardening
status: ready-for-dev
created: 2026-09-14
updated: 2026-09-14
repository: https://github.com/laraxot/module_lang_fila5
tags:
  - refactoring
  - hardening
  - type-safety
  - pest
  - phpstan
estimated_effort: "1.25 dev-day"
blocked_by: []
related:
  - "lang-translation-loading-fix.story.md"
  - "../docs/performance-optimization.md"
owned_scope:
  - laravel/Modules/Lang/app/Actions/Filament/AutoLabelAction.php
  - laravel/Modules/Lang/tests/Unit/Actions/Filament/AutoLabelActionTest.php
~~~

</details>

Testo uguale o quasi a [Lang — AutoLabelAction hardening and type safety](../argomenti/storie-aperte.md#0043-lang-autolabelaction-hardening-f49823c69c), [Lang: AutoLabelAction hardening and type safety](raccolta-storie-e-requisiti.md#0043-lang-autolabelaction-hardening-story-ce69f21537), [Lang — AutoLabelAction hardening and type safety](../argomenti/storie-aperte.md#0096-lang-autolabelaction-hardening-670ff8c9a6). Originale: `git show f6c6bfbc93:laravel/Modules/Lang/docs/wiki/reference/raccolta-storie-e-requisiti-parte-a.md`.


<a id="0097-lang-docs-conflict-marker-cleanup-story-085d0bcef2"></a>

## lang docs conflict marker cleanup 2026 09 22.story

Fonte `stories/0097-lang-docs-conflict-marker-cleanup.story.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
status: active
title: "lang docs conflict marker cleanup 2026 09 22.story"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "lang docs conflict marker cleanup 2026 09 22.story"
issues: []
discussions: []
~~~

</details>

Testo uguale o quasi a [Story: Lang — pulizia marker di conflitto residui in docs/](../argomenti/storie-aperte.md#0053-lang-docs-conflict-marker-cleanup-5463f065ea), [Story: Lang — pulizia marker di conflitto residui in docs/](../argomenti/storie-aperte.md#0097-lang-docs-conflict-marker-cleanup-a006aa4006), [lang docs conflict marker cleanup 2026 09 22.story](#0103-lang-docs-conflict-marker-cleanup-story-1643b8702b). Originale: `git show f6c6bfbc93:laravel/Modules/Lang/docs/wiki/reference/raccolta-storie-e-requisiti-parte-a.md`.


<a id="0098-lang-docs-conflict-marker-cleanup-22-story-3dc1f953bb"></a>

## lang docs conflict marker cleanup 2026 09 22.story

Fonte `stories/0098-lang-docs-conflict-marker-cleanup-22.story.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
status: active
title: "lang docs conflict marker cleanup 2026 09 22.story"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "lang docs conflict marker cleanup 2026 09 22.story"
issues: []
discussions: []
~~~

</details>

Testo uguale o quasi a [Story: Lang — pulizia marker di conflitto residui in docs/](../argomenti/storie-aperte.md#0053-lang-docs-conflict-marker-cleanup-5463f065ea), [lang docs conflict marker cleanup 2026 09 22.story](#0103-lang-docs-conflict-marker-cleanup-story-1643b8702b). Originale: `git show f6c6bfbc93:laravel/Modules/Lang/docs/wiki/reference/raccolta-storie-e-requisiti-parte-a.md`.


<a id="0102-lang-translation-loading-fix-story-4541d0dacc"></a>

## Lang: fix array_replace_recursive TypeError in FileLoader

Fonte `stories/0102-lang-translation-loading-fix.story.md` · stato ready-for-dev

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "lang translation loading fix.story"
issues: []
discussions: []
title: "Lang: fix array_replace_recursive TypeError in FileLoader"
type: story
module: Lang
slug: lang-translation-loading-fix
status: ready-for-dev
created: 2026-09-14
updated: 2026-09-14
repository: https://github.com/laraxot/module_lang_fila5
tags:
  - bugfix
  - translation
  - file-loader
  - phpstan
  - pest
estimated_effort: "0.5 dev-day"
blocked_by: []
related:
  - "../../../User/lang/it/user/validation.php"
  - "../../../User/lang/lang/it/validation.php"
owned_scope:
  - laravel/Modules/Lang/app/Actions/Filament/AutoLabelAction.php
  - laravel/Modules/Lang/app/Providers/LangServiceProvider.php
  - laravel/Modules/User/lang/it/user/validation.php
  - laravel/Modules/User/lang/lang/it/validation.php
  - laravel/Modules/Lang/tests/
~~~

</details>

Testo uguale o quasi a [Lang — Fix array_replace_recursive TypeError in FileLoader](../argomenti/storie-aperte.md#0044-lang-translation-loading-fix-7d7e283954), [Lang — Fix array_replace_recursive TypeError in FileLoader](../argomenti/storie-aperte.md#0102-lang-translation-loading-fix-49fe112cba), [Lang: fix array_replace_recursive TypeError in FileLoader](raccolta-storie-e-requisiti.md#0044-lang-translation-loading-fix-story-392737e744). Originale: `git show f6c6bfbc93:laravel/Modules/Lang/docs/wiki/reference/raccolta-storie-e-requisiti-parte-a.md`.


<a id="0103-lang-docs-conflict-marker-cleanup-story-1643b8702b"></a>

## lang docs conflict marker cleanup 2026 09 22.story

Fonte `stories/0103-lang-docs-conflict-marker-cleanup.story.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
status: active
title: "lang docs conflict marker cleanup 2026 09 22.story"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "lang docs conflict marker cleanup 2026 09 22.story"
issues: []
discussions: []
~~~

</details>

Testo uguale o quasi a [Story: Lang — pulizia marker di conflitto residui in docs/](../argomenti/storie-aperte.md#0053-lang-docs-conflict-marker-cleanup-5463f065ea). Originale: `git show f6c6bfbc93:laravel/Modules/Lang/docs/wiki/reference/raccolta-storie-e-requisiti-parte-a.md`.

Righe presenti solo qui:


**Story: Lang — pulizia marker di conflitto residui in docs/**


<a id="0113-retire-lang-http-switchers-story-8cde497e85"></a>

## Ritiro Lang HTTP Switcher/Change su widget cablato nel tema

Fonte `stories/0113-retire-lang-http-switchers.story.md` · stato ready-for-dev

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "12.1.retire lang http switchers.story"
issues: []
discussions: []
id: "12.1"
epic: 12
story: "1"
title: "Ritiro Lang HTTP Switcher/Change su widget cablato nel tema"
slug: retire-lang-http-switchers
status: ready-for-dev
scope: module:Lang
epic_title: 12 — Lang Http/Livewire → widget
github:
  repository: https://github.com/laraxot/module_lang_fila5
  issues: https://github.com/laraxot/module_lang_fila5/issues/56
  discussions: https://github.com/laraxot/module_lang_fila5/discussions/57
  issue_status: "aperta"
related: []
~~~

</details>

Testo uguale o quasi a [12.1: Ritiro Lang HTTP Switcher/Change su widget cablato nel tema](../argomenti/storie-aperte.md#0046-retire-lang-http-switchers-fbfa31549d). Originale: `git show f6c6bfbc93:laravel/Modules/Lang/docs/wiki/reference/raccolta-storie-e-requisiti-parte-a.md`.


<a id="0117-lang-docs-conflict-marker-cleanup-story-c14710575a"></a>

## lang docs conflict marker cleanup 2026 09 22.story

Fonte `stories/0117-lang-docs-conflict-marker-cleanup.story.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
status: active
title: "lang docs conflict marker cleanup 2026 09 22.story"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "lang docs conflict marker cleanup 2026 09 22.story"
issues: []
discussions: []
~~~

</details>

Testo uguale o quasi a [Story: Lang — pulizia marker di conflitto residui in docs/](../argomenti/storie-aperte.md#0053-lang-docs-conflict-marker-cleanup-5463f065ea), [Story: Lang — pulizia marker di conflitto residui in docs/](../argomenti/storie-aperte.md#0097-lang-docs-conflict-marker-cleanup-a006aa4006), [lang docs conflict marker cleanup 2026 09 22.story](#0103-lang-docs-conflict-marker-cleanup-story-1643b8702b). Originale: `git show f6c6bfbc93:laravel/Modules/Lang/docs/wiki/reference/raccolta-storie-e-requisiti-parte-a.md`.


<a id="12-1-retire-lang-http-switchers-story-73ab6bc634"></a>

## Ritiro Lang HTTP Switcher/Change su widget cablato nel tema

Fonte `stories/12.1.retire-lang-http-switchers.story.md` · stato ready-for-dev

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "12.1.retire lang http switchers.story"
issues: []
discussions: []
id: "12.1"
epic: 12
story: "1"
title: "Ritiro Lang HTTP Switcher/Change su widget cablato nel tema"
slug: retire-lang-http-switchers
status: ready-for-dev
scope: module:Lang
epic_title: 12: Lang Http/Livewire → widget
github:
  repository: https://github.com/laraxot/module_lang_fila5
  issues: https://github.com/laraxot/module_lang_fila5/issues/56
  discussions: https://github.com/laraxot/module_lang_fila5/discussions/57
  issue_status: "aperta"
related:
  - ../bmad/livewire-inventory.md
  - ../bmad/livewire-widget-prd.md
  - ../bmad/livewire-widget-architecture.md
  - ../bmad/livewire-widget-tech-spec.md
  - ../bmad/livewire-widget-epics.md
~~~

</details>

Testo uguale o quasi a [12.1: Ritiro Lang HTTP Switcher/Change su widget cablato nel tema](../argomenti/storie-aperte.md#0046-retire-lang-http-switchers-fbfa31549d). Originale: `git show f6c6bfbc93:laravel/Modules/Lang/docs/wiki/reference/raccolta-storie-e-requisiti-parte-a.md`.

Righe presenti solo qui:


**GitHub (tracciamento)**

```text
gh -R laraxot/module_lang_fila5 issue create --title "12.1 Ritiro Http/Livewire Lang Switcher e Change" --body "Canon: laravel/Modules/Lang/docs/stories/12.1.retire-lang-http-switchers.story.md"
```


<a id="7-2-phpstan-test-harness-contracts-story-fa165b8f12"></a>

## Lang: contratti PHPStan test harness

Fonte `stories/7.2.phpstan-test-harness-contracts.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
qmd: "7.2.phpstan test harness contracts.story"
issues: []
discussions: []
title: "Lang: contratti PHPStan test harness"
type: story
module: Lang
epic: 7
story_id: "7.2-LANG"
slug: phpstan-test-harness-contracts
status: done
created: 2026-08-24
updated: 2026-08-24
repository: laraxot/module_lang_fila5
github_issue: null
github_discussion: null
~~~

</details>

Testo uguale o quasi a [Story 7.2-LANG — Contratti PHPStan test harness](../argomenti/storie-concluse.md#0035-phpstan-test-harness-contracts-e5ceee3860). Originale: `git show f6c6bfbc93:laravel/Modules/Lang/docs/wiki/reference/raccolta-storie-e-requisiti-parte-a.md`.

Righe presenti solo qui:


**Story 7.2-LANG: Contratti PHPStan test harness**


**Baseline misurata e ownership**

laravel/Modules/Lang/docs/stories/7.1.phpstan-translation-contracts.story.md#verification-2026-08-24]

**File List**

- `Modules/Lang/docs/stories/7.2.phpstan-test-harness-contracts.story.md`


<a id="7-3-phpstan-paramtype-coverage-story-edc565047f"></a>

## LANG-7.3: PHPStan: dichiarare i param type mancanti (gate typeCoverage 99 % full-tree)

Fonte `stories/7.3.phpstan-paramtype-coverage.story.md` · stato ready-for-dev

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
qmd: "7.3.phpstan paramtype coverage.story"
issues: []
discussions: []
title: "LANG-7.3: PHPStan: dichiarare i param type mancanti (gate typeCoverage 99 % full-tree)"
type: story
module: Lang
epic: "7 - PHPStan contracts"
story_id: "LANG-7.3"
slug: phpstan-paramtype-coverage
status: ready-for-dev
points: 2
created: 2026-09-03
updated: 2026-09-03
repository: git@github.com:laraxot/module_lang_fila5.git
related:
  - "../../../Xot/docs/stories/17.17.phpstan-modules-typecoverage-zero.story.md"
  - "../../../../../bashscripts/ai/wiki/memories/typecoverage-global-threshold-full-tree-only.md"
~~~

</details>

Testo uguale o quasi a [LANG-7.3 — Param type mancanti nel modulo Lang](../argomenti/storie-aperte.md#0037-phpstan-paramtype-coverage-92ae10f29b). Originale: `git show f6c6bfbc93:laravel/Modules/Lang/docs/wiki/reference/raccolta-storie-e-requisiti-parte-a.md`.

Righe presenti solo qui:


**LANG-7.3: Param type mancanti nel modulo Lang**


<a id="7-4-phpstan-canonical-schemas-static-call-fix-story-81d70f4b28"></a>

## Lang: fix PHPStan method.staticCall dopo migrazione canonical Schemas

Fonte `stories/7.4.phpstan-canonical-schemas-static-call-fix.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
qmd: "7.4.phpstan canonical schemas static call fix.story"
issues: []
discussions: []
title: "Lang: fix PHPStan method.staticCall dopo migrazione canonical Schemas"
type: story
module: Lang
epic: 7
story_id: "7.4-LANG"
slug: phpstan-canonical-schemas-static-call-fix
status: done
priority: High
created: 2026-09-07
updated: 2026-09-07
repository: laraxot/module_lang_fila5
github_issue: null
github_discussion: null
related:
  - "./phpstan-Lang-fix.md"
  - "./7.2.phpstan-test-harness-contracts.story.md"
  - "../../../../../bashscripts/ai/wiki/memories/xotbaseresource-inline-delegate-static-call-bug.md"
  - "../../../../../bashscripts/ai/wiki/memories/geo-addressform-schema-reuse-static-call-bug.md"
~~~

</details>

Testo uguale o quasi a [Story 7.4-LANG — Fix PHPStan method.staticCall dopo migrazione canonical Schemas](../argomenti/storie-concluse.md#0041-phpstan-canonical-schemas-static-call-fix-92539dec6e). Originale: `git show f6c6bfbc93:laravel/Modules/Lang/docs/wiki/reference/raccolta-storie-e-requisiti-parte-a.md`.

Righe presenti solo qui:


**Story 7.4-LANG: Fix PHPStan method.staticCall dopo migrazione canonical Schemas**


**Owned File/Module Scope**

- `laravel/Modules/Lang/docs/stories/7.4.phpstan-canonical-schemas-static-call-fix.story.md`

**File List**

- `Modules/Lang/docs/stories/7.4.phpstan-canonical-schemas-static-call-fix.story.md`


<a id="8-11-phpstan-l10-test-types-fix-story-c3355a8939"></a>

## Story 8.11: PHPStan L10 test fixtures and test files type fixes

Fonte `stories/8.11-phpstan-l10-test-types-fix.story.md` · stato analysis-complete-partial-fix

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Story 8.11: PHPStan L10 test fixtures and test files type fixes"
type: story
module: Lang
epic: "8 - Quality / PHPStan"
story_id: "8.11"
slug: phpstan-l10-lang-test-types-fix-2026-10-06
status: analysis-complete-partial-fix
created: 2026-10-06
author: claude-haiku
~~~

</details>

Testo uguale o quasi a [PHPStan L10 Test Fixtures & Files Type Fixes](../argomenti/storie-aperte.md#0059-phpstan-l10-test-types-fix-79b44204af). Originale: `git show f6c6bfbc93:laravel/Modules/Lang/docs/wiki/reference/raccolta-storie-e-requisiti-parte-a.md`.

Righe presenti solo qui:


**PHPStan L10 Test Fixtures & Files Type Fixes**


<a id="blade-i18n-no-hardcoded-text-story-b5a327b667"></a>

## Niente testi fissi nelle Blade del modulo Lang (multilingua it/en/de/es)

Fonte `stories/blade-i18n-no-hardcoded-text.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Niente testi fissi nelle Blade del modulo Lang (multilingua it/en/de/es)"
type: story
status: implemented
module: Lang
updated: 2026-10-30
tags: [i18n, blade, multilingua]
~~~

</details>

# Niente testi fissi nelle Blade del modulo Lang

## GitHub (tracciamento)

| Tipo | Repo | # | URL |
|------|------|---|-----|
| Issue (coordinamento) | laraxot/base_techplanner_fila5 | 18 | https://github.com/laraxot/base_techplanner_fila5/issues/18 |
| **Discussion** (canon) | laraxot/base_techplanner_fila5 | 54 | https://github.com/laraxot/base_techplanner_fila5/discussions/54 |

Nulla e' stato pubblicato da questa story: i riferimenti servono al tracciamento.

## Scopo

Il sito risponde in italiano, inglese, tedesco e spagnolo: un testo scritto dentro una Blade esce uguale in ogni lingua. Il `fallback_locale` e' `it`, quindi una chiave mancante in `en`/`de`/`es` non da' errore e mostra l'italiano.

## Regola operativa

- Ogni testo visibile passa da `{{ __('lang::contesto.collezione.chiave.tipo') }}`: cinque elementi, dove `contesto` e' il nome del file lingua e `tipo` il genere di testo (`label`, `title`, `description`, `placeholder`, `tooltip`, `helper_text`, `message`, `aria_label`, `alt`; [regola 008](../../../../../docs/wiki/rules/008-translation-5-level-protocol.md)). Mai la frase come chiave.
- La stringa va in `Modules/Lang/lang/{it,en,de,es}/<contesto>.php`, con le stesse chiavi e gli stessi `:parametri` nelle quattro lingue. `it` e' l'originale; `en`, `de`, `es` sono traduzioni vere.
- Non sono errori: marchi e nomi propri, sigle, numeri, valori del modello, frammenti di direttive Blade, stub e pagine di sviluppo non instradati.

## Cosa e' stato fatto

- Prima di questa story il modulo non aveva un documento di tracciamento per la campagna. La misura di partenza e' quella della passata 2026-10-30 qui sotto (3 occorrenze in 2 file).

## Riferimenti

Metodo e regola completa: [story del tema Two](../../../../Themes/Two/docs/stories/blade-i18n-no-hardcoded-text.story.md); protocollo a cinque elementi: [regola 008](../../../../../docs/wiki/rules/008-translation-5-level-protocol.md).

## Dev Agent Record

### Passata 2026-10-30 (sessione 97f16a39, i18n-small-modules: Lang)

Scanner `Modules/Lang`: prima 3 occorrenze in 2 file (3 text), dopo 3 in 2 file (invariato: stub).

- Nessuna Blade toccata. Nuovo `lang/es/widgets.php` con `language_switcher.*` (6 chiavi: seleziona lingua, lingua corrente, cambia a `:language`, nomi delle tre lingue): la usa `components/language-switcher.blade.php` e mancava in `es`. `check-blade-keys` su `Modules/Lang` da 1 chiave mancante a 0; compilazione 10 file OK; `php -l` pulito.
- Residui (3): stub `index` e `layouts/master` («Hello World», «This view is loaded from module:», «Module Lang»), non instradati.
- Non verificato: nessuna pagina guardata.


<a id="changelog-case-duplicate-and-merge-conflict-story-a3152ea4b6"></a>

## changelog case duplicate and merge conflict.story

Fonte `stories/changelog-case-duplicate-and-merge-conflict.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "changelog case duplicate and merge conflict.story"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "changelog case duplicate and merge conflict.story"
issues: []
discussions: []
~~~

</details>

Testo uguale o quasi a [Story: Lang — CHANGELOG.MD duplicato + conflitto di merge non risolto in CHANGELOG.md](../argomenti/storie-aperte.md#0047-changelog-case-duplicate-and-merge-conflict-926191d2c5). Originale: `git show f6c6bfbc93:laravel/Modules/Lang/docs/wiki/reference/raccolta-storie-e-requisiti-parte-a.md`.

Righe presenti solo qui:


**Story: Lang: CHANGELOG.MD duplicato + conflitto di merge non risolto in CHANGELOG.md**


<a id="continuation-story-40fba35a1b"></a>

## Lang Module: Table Audit and $model Property

Fonte `stories/continuation.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "continuation 2026 09 11.story"
issues: []
discussions: []
id: story-continuation-lang-module
title: "Lang Module: Table Audit and $model Property"
type: continuation
scope: module:Lang
github: {issues: "https://github.com/laraxot/module_xot_fila5/issues/115", discussions: "https://github.com/laraxot/module_xot_fila5/discussions/117"}
~~~

</details>

# Lang Module: Continuation Task

## Stato
Modulo con modifiche non ancora sincronizzate nel proprio .git.

## Task
1. Aggiungere `protected static string $model =` a tutte le table class mancanti
2. Audit `getTableColumns()`: verificare campi modello
3. Migliorare UI/UX (badge, toggleable, sortable)
4. `php -l` su tutti i file toccati
5. `git commit -m "BMAD: table audit"`

## Modelli attesi (da verificare)
- Tabella: `Modules\$m\Filament\Resources\*`
- Modello: `Modules\$m\Models\*`


<a id="dcp-436-traduttore-registra-le-chiavi-dinamiche-di-validatio-712859e5ad"></a>

## DCP-436: il traduttore registra le chiavi dinamiche di `validation.attributes`

Fonte `stories/dcp-436-traduttore-registra-le-chiavi-dinamiche-di-validation-attributes.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "DCP-436: il traduttore registra le chiavi dinamiche di `validation.attributes`"
type: story
status: ready-for-dev
module: Lang
created: 2026-10-27
updated: 2026-10-27
tags: [bmad, story, lang, translator, livewire, upload, da-riprodurre]
qmd: "lang translator adapter notifyMissingKey validation attributes livewire upload firstOrCreate translations"
related:
  - ./lang-translation-writes-and-probes.story.md
  - ../../../Fixcity/docs/bmad/stories/mobile-camera-upload.story.md
~~~

</details>

# DCP-436: il traduttore registra le chiavi dinamiche di `validation.attributes`

## Richiesta (verbatim)

«crea tutte le bmad stories»

## Origine

Rilievo di un revisore indipendente sulla story [mobile-camera-upload](../../../Fixcity/docs/bmad/stories/mobile-camera-upload.story.md) (2026-10-27). Il percorso nel codice l'ho riletto io; l'effetto sul database no.

## Evidenza

- Livewire `WithFileUploads::_uploadErrored` (vendor, righe 90-94) chiede `validation.attributes.{nome del campo}` per costruire il messaggio; il nome interno di un allegato e' diverso per ogni file (`data.images.f<chiave>`).
- `Modules/Lang/app/Adapters/TranslatorAdapter.php`, `get()` (righe 38-47): se il risultato e' uguale alla chiave chiama `notifyMissingKey()`, senza filtri di gruppo o prefisso.
- `Modules/Lang/app/Actions/Translation/RecordMissingTranslationAction.php`: `Translation::firstOrCreate` con lingua, namespace, gruppo, voce.
- Osservato il 2026-10-27: 0 righe in `fixcity_data.translations`. Non ho verificato che sia la tabella del modello `Translation`.

**Non provato**: che un upload fallito crei una riga per file. Se la tabella ha 0 righe, o la registrazione non parte o non scrive li'. Va riprodotto prima di correggere.

La story [lang-translation-writes-and-probes](raccolta-storie-e-requisiti-parte-a.md#lang-translation-writes-and-probes-story-235c25dbb6) (ready-for-dev) riguarda il writer su file e le sonde PHPStan; questa riguarda solo la registrazione nel database e non la sostituisce.

## Acceptance criteria

1. Una chiave `validation.attributes.<nome dinamico>` non crea righe in `translations`.
2. Le chiavi reali e mancanti si registrano ancora.
3. Un errore di scrittura su `translations` non trasforma una risposta 422 o 413 in un 500.
4. Il test nuovo fallisce prima della correzione.

## Tasks

- [ ] Riprodurre su database di prova (mai su quello di sviluppo): contare le righe, chiamare `trans('validation.attributes.data.images.fprova')` in it, riconteggiare.
- [ ] Se non scrive: capire perche' (tabella, connessione, modello) e chiudere la story con la causa.
- [ ] Se scrive: filtrare per prefisso in `notifyMissingKey()` o nell'Action, con `try/catch` e log.
- [ ] Test Pest in `Modules/Lang/tests` con `pest-scratch-db.sh`.

## Owned file scope

`laravel/Modules/Lang/app/Adapters/TranslatorAdapter.php`, `laravel/Modules/Lang/app/Actions/Translation/RecordMissingTranslationAction.php`, `laravel/Modules/Lang/tests/`. Fuori scope: il vendor Livewire.

## Coordinamento

| Data | Agente | Scope | Nota |
|------|--------|-------|------|
| 2026-10-27 | Claude | stesura | nessun lavoro avviato |


<a id="docs-index-audit-story-c3fe3fa749"></a>

## Lang: audit e ricostruzione indice docs/index.md

Fonte `stories/docs-index-audit.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "docs index audit.story"
issues: []
discussions: []
title: "Lang: audit e ricostruzione indice docs/index.md"
type: story
module: Lang
slug: docs-index-audit
status: done
created: 2026-09-03
updated: 2026-09-03
tags:
  - docs
  - index
  - audit
~~~

</details>

Testo uguale o quasi a [Lang: audit e ricostruzione indice docs/index.md](../argomenti/storie-concluse.md#0038-docs-index-audit-812e0095c7). Originale: `git show f6c6bfbc93:laravel/Modules/Lang/docs/wiki/reference/raccolta-storie-e-requisiti-parte-a.md`.

Righe presenti solo qui:


**Lang: audit e ricostruzione indice docs/index.md**


<a id="docs-lang-studio-story-80369b26a8"></a>

## Docs Lang: studio del codice e correzione degli ingressi (DOC-010, DOC-002)

Fonte `stories/docs-lang-studio.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Docs Lang: studio del codice e correzione degli ingressi (DOC-010, DOC-002)"
type: story
status: done
created: 2026-10-14
updated: 2026-10-14
module: Lang
tags: [docs, lang, autolabel, savetransaction, translator, docs-organizer, bmad]
qmd: "lang docs studio 2026-10-14 AutoLabelAction SaveTransAction save_missing_translations TranslatorAdapter non agganciato README falso best_practices api_reference"
related:
  - ../../../../../bmad-output/docs-architecture/module-theme-docs-contract.md
  - ../../../Fixcity/docs/stories/dcp-56-organizzazione-docs-moduli-e-temi.story.md
  - ./lang-autolabelaction-hardening.story.md
~~~

</details>

# Docs Lang: studio del codice e correzione degli ingressi

## Richiesta
Fase BMAD documentazione/qualita' (DOC-010 + DOC-002): studiare Lang con attenzione al writer dei file di lingua (nel brief: «`__()` su chiave mancante crea righe nel DB e il writer scrive i file»), correggere `README.md`, `00-INDEX.md`, `index.md` solo con fatti verificati.

## Analisi
Il brief va precisato: oggi `__()` da solo non scrive nulla. Verificato il 2026-10-14:
- `app('translator')` e' `Illuminate\Translation\Translator` (tinker). `Adapters\TranslatorAdapter`, che con `RecordMissingTranslationAction` registrerebbe le chiavi mancanti in `Translation` (DB), non e' agganciato: in `LangServiceProvider::boot()` la riga `$this->registerTranslator()` e' commentata e il trait `TranslatorTrait` e' usato solo da una classe-sonda per PHPStan.
- Chi scrive i file e' `Actions\SaveTransAction`, chiamata da `AutoLabelAction` (registrata via `configureUsing` su Select, Field, Entry, Section, BaseFilter, Column, Step, Action), da `Xot` `NavigationLabelTrait` e `TransFuncTrait`, e da `EditTranslationFile`. `AutoLabelAction` costruisce `<modulo>::<file>.fields|sections|steps|actions.<nome>.<label|placeholder|helper_text|...>`, chiama `trans()` e, se torna la chiave, la scrive con il nome del componente come valore.
- Interruttore: `Config::get('lang.save_missing_translations', ! app()->runningUnitTests())`. `config/lang.php` lo imposta a `true`, ma `config('lang.save_missing_translations')` e' `NULL` a runtime: vale il ripiego, cioe' acceso fuori dai test. `git status` su `Modules/Lang` fuori da `docs/` era pulito all'inizio di questa verifica.
- Lingue: il modulo dichiara `it,en,de`; il sito pubblica `de,en,es,it` (`laravellocalization.supportedLocales`, `app.locale` e `fallback_locale` entrambi `it`). `lang/` del modulo ha `de|en|it`.
- Il vecchio README citava `Services/TranslationService`, trait `HasTranslator`, chiamate statiche `ReadTranslationFileAction::execute([...])` (la firma e' `execute(string $filePath)`, istanza via `app()`), `laravel/config/local/lang/config.php` con chiavi inesistenti, `resources/lang`, `trans_has()`: nessuno esiste (nessun `app/Services`, `app/Traits`, `resources/lang`).
- `index.md` linkava 41 volte `best_practices.md`, `BEST_PRACTICES.md`, `api_reference.md`, `API_REFERENCE.md` (23 con ancora): i file esistono come `best-practices.md` e `api-reference.md` (stesso titolo "Modulo Lang - Laraxot").

## Modifiche
- `README.md`: sostituito il blocco da "# Documentation" a "Dipendenze" con identita', cosa fa, attenzione al writer (con interruttore e prova), lingue, cosa non c'e', test, mappa; footer "Production" sostituito dalla data di verifica. `status: active`.
- `00-INDEX.md`: stato verificato al posto di "PHPStan Level 10 Compliant / Module Version 1.5.0" (non in `module.json`), sezione sul writer, mappa delle directory, 3 voci corrette (`autoregistration-commands.md` stale, `automatic-translations.md` descrive l'auto-label non motori esterni, `phpstan-analysis-lang.md` del 2025-11-05).
- `index.md`: 41 link ripuntati a `best-practices.md` e `api-reference.md` (ancore tolte, perche' i titoli hanno emoji), 5 link a file mancanti annotati.
- `wiki/index.md` e `wiki/log.md`: 3 link morti annotati; voce datata in `wiki/log.md`.
- `docs-organizer.py stale --fix`: `autoregistration-commands.md` (il modulo non ha comandi) e `phpstan-analysis-lang.md`.

## Verifica
- tinker: `Illuminate\Translation\Translator` e `NULL` per `config('lang.save_missing_translations')`; `php artisan list`: dei comandi di Lang solo `lang:publish`, che e' del framework.
- Link (eventi `unresolved` con `--busy-minutes 0`, solo i 7 file toccati): prima 50, dopo 9, tutti annotati (senza annotazione: 0). Intero modulo: 2435 prima, 2394 dopo. Con la metrica di `audit` (link rotti nei soli file indice) il brief indicava 67, ora 26.
- Frontmatter in dry-run: 307 eventi `frontmatter-dry` ancora in attesa nel modulo (308 prima: `README.md` e `00-INDEX.md` ora hanno `status`); gli altri non sono stati toccati.
- Test non eseguiti: `SaveTransAction` scrive nei file di lingua dell'albero di lavoro; il README indica come lanciarli.

## Decisioni
- Nessun file spostato o cancellato; nessuna modifica al codice. Il README non promette `TranslatorAdapter` finche' non e' agganciato.

## Aperto
- Decidere se agganciare `TranslatorAdapter` (registrazione nel DB) o eliminare l'adapter e `RecordMissingTranslationAction`.
- `config('lang.*')` e' `NULL` a runtime: la config del modulo non e' caricata con quel nome; per spegnere il writer in sviluppo serve oggi `config([...])` a runtime.
- Migration duplicate di `posts` e `translations` (2026-01-21 e 2026-08-06).
- `wiki/` ha 286 file, `wiki/integrations/translation-consolidated.md` da solo 296 link irrisolti.


<a id="docs-organization-lang-story-976bbda9ec"></a>

## Riordino della docs del modulo Lang

Fonte `stories/docs-organization-lang.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Riordino della docs del modulo Lang"
type: story
status: partial
created: 2026-10-20
updated: 2026-10-20
module: Lang
tags: [docs, lang, bmad, riordino, gitignore, maiuscole, frontmatter]
qmd: "lang docs riordino coppie maiuscole superseded gitignore story phpstan versionate frontmatter minimo DIVERGENZA indice canonico 00-INDEX"
related:
  - ../00-INDEX.md
  - ./docs-lang-studio.story.md
  - ./phpstan-test-wave-lang.story.md
  - ../../../../../bashscripts/docs/modular-bmad-story-policy.md
  - ../../../../../bashscripts/docs/prompts/44-module-docs-continuous.md
~~~

</details>

# Riordino della docs del modulo Lang

## Richiesta
Fase BMAD documentazione (lane DOCS, Lang). Ordine permanente dell'utente: riordinare di continuo le docs di moduli e temi. Perimetro: solo file `.md`, la loro organizzazione e `docs/.gitignore`. Nessun codice, nessun commit.

## Analisi
La docs di Lang aveva quattro difetti misurabili:
1. Le story `phpstan-*.story.md` erano nascoste dal `phpstan*` del `.gitignore` radice del modulo (riga 123, pensato per cache e baseline): il commit automatico non le raccoglieva. Erano 4 story piu' 1 pagina.
2. 94 coppie di path che differiscono solo per le maiuscole (es. `PRD.md` e `prd.md`), di cui 38 sono note di divergenza `*.DIVERGENZA.md` / `*.divergenza.md` in `wiki/integrations/_da-riconciliare/`.
3. 19 file non vuoti senza frontmatter.
4. 16 nomi con data o suffisso numerico (10 in `raw/`, immutabile per policy).

## Modifiche
- **`docs/.gitignore`**: aggiunte `!stories/phpstan-*.story.md` e `!phpstan-*.story.md`. Il `.gitignore` radice del modulo non e' stato toccato. Prova con `git check-ignore -v -n`: prima `phpstan*` (riga 123 del `.gitignore` radice) copriva tutti i path; dopo la regola `docs/.gitignore:55:!phpstan-*.story.md` li riabilita (story esistenti e path ipotetico). `docs/phpstan-corrections-subagent.md` (non e' una story) resta ignorato, come `docs/phpstan/`.
- **Gemelli per maiuscole**: canonico = nome minuscolo (eccezioni `README.md`, `CHANGELOG.md`, `AGENTS.md`, `00-INDEX.md`; per `INDEX.md`/`index.md` e `README.*` nelle sottocartelle, chi ha piu' riferimenti entranti). 45 gemelli marcati `status: superseded` con `superseded_by` (frontmatter, corpo invariato); 4 erano gia' superseded. 37 duplicati `*.DIVERGENZA.md` cancellati: corpo identico al gemello `*.divergenza.md`, frontmatter uguale a meno delle maiuscole, tracciati e puliti in git, zero riferimenti entranti con due metodi indipendenti (indice Python dei token `*.md` su tutto il repo e `grep -F` ricorsivo con controprova positiva su `00-INDEX.md`), mtime oltre 120 secondi. Controllo dopo la cancellazione: `rg -F` sui 37 nomi in `laravel`, `bashscripts`, `docs`, `bmad-output` = 0 risultati (controprova positiva sullo stesso comando).
- **Indice**: `index.md` marcato superseded da `00-INDEX.md`; `00-INDEX.md` aggiornato con i conteggi reali per cartella e la sezione "Riordino della docs". `00-INDEX.md` non e' in conflitto (`git status` senza `UU/DU/UD/AA`, nessun marker).
- **Frontmatter minimo** (title, type, status: draft, created, updated, module, tags) a 19 file senza, corpo invariato (`git diff --numstat`: solo righe aggiunte). Date da `git log` o mtime.
- **Rinomina con `md-filenames.py apply`**: `quality-analysis-report-media-module.md` diventa `quality-analysis-report-lang-module.md` (nessun riferimento riscritto, 0 file toccati).

## Verifica
Misura con uno script Python proprio (salta code fence e code span; controprova su una cartella di prova con link valido, link rotto, marker, coppia di maiuscole, nome datato e file senza frontmatter), stessi criteri prima e dopo.

| Misura | Prima | Dopo |
|---|---|---|
| File `.md` | 1014 | 978 |
| `.md` nella radice di `docs/` | 512 | 512 |
| Coppie di path solo per maiuscole (gruppi) | 94 | 57 |
| Nomi con data o suffisso numerico (10 in `raw/`) | 16 | 15 |
| Non vuoti senza frontmatter | 19 | 0 |
| `.md` di 0 byte | 0 | 0 |
| Link relativi rotti | 2449 | 2412 |
| File con marker di conflitto | 0 | 0 |
| `.md` ignorati e non tracciati | 5 | 1 |

I link rotti non sono aumentati: calo di 37 per i duplicati cancellati. Controprova degli zeri: marker con `rg -P` e con `/bin/grep -E` (stesso zero, sonda positiva su un file di prova); 0 byte con `find -size 0`.

## Decisioni
- Canonico minuscolo anche quando il gemello maiuscolo ha piu' riferimenti: i link verso il gemello superseded continuano a risolvere, e la regola dei nomi vince sulla popolarita'.
- Cancellati solo i duplicati senza alcun riferimento; tutto il resto resta, marcato.
- Le coppie con contenuto diverso (similarita' sotto 0.9) non sono state marcate: nascondere un documento sostanziale dietro un puntatore e' peggio di un gemello in piu'.

## Aperto
- **Coppie divergenti non risolte** (decisione dell'owner): `PHILOSOPHY.md` (29 KB, stable, 9 riferimenti) contro `philosophy.md` (8 KB, 90 riferimenti); `PHPSTAN-FIXES.md` contro `phpstan-fixes.md`; `bmad/ARCHITECTURE.md` contro `bmad/architecture.md`; `AGENTS.md` contro `agents.md` in `llm-wiki/` e `wiki/` (7 KB contro 3 KB); `wiki/INDEX.md` contro `wiki/index.md`; la coppia `pluralization-and-localization.DIVERGENZA.md` (le due note riguardano file diversi).
- **`INDEX.md` contro `index.md` in radice**: `INDEX.md` era in modifica non committata di un'altra sessione, non toccato. `index.md` rimanda a `00-INDEX.md`.
- **5 nomi datati non rinominati**: `analysis-results-risultati-analisi-modulo-lang.md`, `enum-translation-pattern-implementation-implementazione-regola-critica.md`, `lang-service-translation-updates-aggiornamento-file-traduzione.md`, `quality-improvements-miglioramenti-qualita-codice-modulo.md`, `translation-refactor-complete-summary-completo-file-traduzione-riepilogo.md`. Il dry-run preciso di `md-filenames.py apply` mostra che riscriverebbe anche file di altri moduli (Geo, Notify, Xot, temi), il registro `bashscripts/docs/md-collisions-migration-map.json` e `bashscripts/ai/.ai/guidelines/documentation-rename-plan.md` (tabelle vecchio/nuovo che diventerebbero nuovo/nuovo): fuori perimetro, quindi lasciati. Serve una modalita' di `apply` limitata a un modulo che salti i registri di rinomina.
- **Radice di `docs/`**: restano 512 `.md`. Nessuno strumento del repo sposta file tra cartelle riscrivendo i riferimenti (`md-filenames.py` cambia solo il nome, `docs-organizer.py` non sposta); spostare a mano romperebbe link. Da fare quando esiste lo strumento.
- **`docs/phpstan-corrections-subagent.md`** e' un rapporto non-story ancora nascosto da `phpstan*` e non tracciato: decidere se versionarlo con `!phpstan-corrections-subagent.md`.
- I 2412 link rotti restano: la riparazione dei link e' dello strumento in lavorazione in un'altra sessione.


<a id="inbound-content-localization-story-e6fa16a87f"></a>

## Localizzazione editoriale e URL canonici

Fonte `stories/inbound-content-localization.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
id: IM-LANG-001
title: "Localizzazione editoriale e URL canonici"
type: story
module: Lang
epic: "I Governance editoriale"
status: backlog
priority: P1
owner: module:Lang
scope: "laravel/Modules/Lang/docs/"
created: 2026-10-15
updated: 2026-10-15
tags: [bmad, localization, accessibility, seo]
qmd: "blog event locale translation localized URL canonical"
related: [IM-BLOG-002, IM-SEO-001, IM-SIXTEEN-001]
issues: []
discussions: []
~~~

</details>

# Localizzazione editoriale e URL canonici

## Richiesta / scopo
Come persona che usa una lingua supportata voglio contenuto, date, CTA e URL coerenti, senza chiavi grezze o redirect inventati.

## Acceptance Criteria
- [ ] Lingua, alternate/canonical e route usano i meccanismi Laravel esistenti.
- [ ] Fallback è esplicito e non mischia contenuti non tradotti senza indicazione.
- [ ] Date e timezone sono formattate nella locale corretta.
- [ ] Header/footer JSON e contenuti Blog seguono lo stesso contratto.

## Tasks / Subtasks
- [ ] Mappare helper di localizzazione già presenti.
- [ ] Documentare fallback e contenuto mancante.
- [ ] Testare IT/EN e una locale aggiuntiva supportata.

## Owned File / Module Scope
Docs Lang e integrazioni soltanto quando le story owner sono ready.

## Testing / Verifica
Route/link check localizzato e test di fallback.

## Dipendenze
IM-BLOG-002, IM-SEO-001.


<a id="lang-autolabelaction-hardening-story-643580556c"></a>

## Lang: AutoLabelAction hardening and type safety

Fonte `stories/lang-autolabelaction-hardening.story.md` · stato ready-for-dev

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "lang autolabelaction hardening.story"
issues: []
discussions: []
title: "Lang: AutoLabelAction hardening and type safety"
type: story
module: Lang
slug: lang-autolabelaction-hardening
status: ready-for-dev
created: 2026-09-14
updated: 2026-09-14
repository: https://github.com/laraxot/module_lang_fila5
tags:
  - refactoring
  - hardening
  - type-safety
  - pest
  - phpstan
estimated_effort: "1.25 dev-day"
blocked_by: []
related:
  - "lang-translation-loading-fix.story.md"
  - "../conflict_resolution_autolabelaction.md"
  - "../docs/PERFORMANCE-OPTIMIZATION.md"
owned_scope:
  - laravel/Modules/Lang/app/Actions/Filament/AutoLabelAction.php
  - laravel/Modules/Lang/tests/Unit/Actions/Filament/AutoLabelActionTest.php
~~~

</details>

Testo uguale o quasi a [Lang — AutoLabelAction hardening and type safety](../argomenti/storie-aperte.md#0043-lang-autolabelaction-hardening-f49823c69c), [Lang: AutoLabelAction hardening and type safety](raccolta-storie-e-requisiti.md#0043-lang-autolabelaction-hardening-story-ce69f21537), [Lang — AutoLabelAction hardening and type safety](../argomenti/storie-aperte.md#0096-lang-autolabelaction-hardening-670ff8c9a6). Originale: `git show f6c6bfbc93:laravel/Modules/Lang/docs/wiki/reference/raccolta-storie-e-requisiti-parte-a.md`.


<a id="lang-docs-conflict-marker-cleanup-story-story-d461868b21"></a>

## lang docs conflict marker cleanup 2026 09 22.story

Fonte `stories/lang-docs-conflict-marker-cleanup-story.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "lang docs conflict marker cleanup 2026 09 22.story"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "lang docs conflict marker cleanup 2026 09 22.story"
issues: []
discussions: []
~~~

</details>

Testo uguale o quasi a [Story: Lang — pulizia marker di conflitto residui in docs/](../argomenti/storie-aperte.md#0053-lang-docs-conflict-marker-cleanup-5463f065ea), [lang docs conflict marker cleanup 2026 09 22.story](#0103-lang-docs-conflict-marker-cleanup-story-1643b8702b). Originale: `git show f6c6bfbc93:laravel/Modules/Lang/docs/wiki/reference/raccolta-storie-e-requisiti-parte-a.md`.

Righe presenti solo qui:


**Contesto**

`Modules/Media/docs/stories/media-docs-conflict-marker-cleanup.story.md`
e `Modules/Activity/docs/stories/activity-docs-conflict-marker-cleanup-story-pulizia-conflitto-residui.story.md`,

**Verifica**

```text
# atteso: solo docs/stories/changelog-case-duplicate-and-merge-conflict.story.md
```


<a id="lang-docs-conflict-marker-cleanup-story-3b39f5c937"></a>

## lang docs conflict marker cleanup 2026 09 22.story

Fonte `stories/lang-docs-conflict-marker-cleanup.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "lang docs conflict marker cleanup 2026 09 22.story"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "lang docs conflict marker cleanup 2026 09 22.story"
issues: []
discussions: []
~~~

</details>

Testo uguale o quasi a [Story: Lang — pulizia marker di conflitto residui in docs/](../argomenti/storie-aperte.md#0053-lang-docs-conflict-marker-cleanup-5463f065ea), [lang docs conflict marker cleanup 2026 09 22.story](#lang-docs-conflict-marker-cleanup-story-story-d461868b21), [lang docs conflict marker cleanup 2026 09 22.story](#0103-lang-docs-conflict-marker-cleanup-story-1643b8702b). Originale: `git show f6c6bfbc93:laravel/Modules/Lang/docs/wiki/reference/raccolta-storie-e-requisiti-parte-a.md`.

Righe presenti solo qui:


**Contesto**

e `Modules/Activity/docs/stories/activity-docs-conflict-marker-cleanup.story.md`,


<a id="lang-docs-graphify-tracked-story-8a035f10ec"></a>

## Decidere il destino di docs/graphify e resources/lang tracciati in Lang

Fonte `stories/lang-docs-graphify-tracked.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
id: lang-docs-graphify-tracked
title: "Decidere il destino di docs/graphify e resources/lang tracciati in Lang"
type: story
status: open
priority: P2
owner: module:Lang
module: Lang
tags: [git, igiene, graphify, lang]
related: [notify-tracked-github-skills-hygiene, rating-docs-graphify-tracked]
~~~

</details>

# Decidere il destino di docs/graphify e resources/lang in Lang

Fase BMAD: Planning (decisione, serve conferma).

## Stato misurato
- `docs/graphify` è tracciato in Lang, Notify e Rating: output generato di un tool, non documentazione.
- `resources/lang` è tracciato in Lang e Notify, ma le traduzioni del modulo stanno in `Modules/<Mod>/lang`.

## Decisione da prendere
Per `docs/graphify`: rimuovere dal tracciamento e aggiungere a `.gitignore`. Per `resources/lang`: confermare che sia obsoleto, poi rimuovere.

## Azioni
1. Verificare che nessun codice carichi `resources/lang` del modulo.
2. Commit separato per ogni rimozione dal tracciamento.

## Verifica
- `ModuleRootHygieneTest` verde per Lang.


<a id="lang-mixed-type-reduction-story-f7586be742"></a>

## Lang: ridurre l'uso di mixed dove il tipo reale e' desumibile

Fonte `stories/lang-mixed-type-reduction.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "lang mixed type reduction.story"
issues: []
discussions: []
title: "Lang: ridurre l'uso di mixed dove il tipo reale e' desumibile"
type: story
module: Lang
slug: lang-mixed-type-reduction
status: done
created: 2026-09-04
updated: 2026-09-04
repository: https://github.com/laraxot/module_lang_fila5
tags:
  - phpstan
  - lang
  - type-safety
  - mixed
estimated_effort: "0.25 dev-day"
blocked_by: []
related:
  - "./lang-duplicate-array-keys.story.md"
  - "../coverage.md"
owned_scope:
  - laravel/Modules/Lang/app/Actions/Filament/AutoLabelAction.php
  - laravel/Modules/Lang/app/Models/TranslationFile.php
  - laravel/Modules/Lang/app/Models/Traits/HasStrictTranslations.php
  - laravel/Modules/Lang/app/Actions/SyncTranslationsAction.php
  - laravel/Modules/Lang/docs/coverage.md
  - laravel/Modules/Lang/docs/stories/lang-mixed-type-reduction.story.md
~~~

</details>

Testo uguale o quasi a [LANG — riduzione uso di mixed](../argomenti/storie-concluse.md#0039-lang-mixed-type-reduction-8c8e73e34b). Originale: `git show f6c6bfbc93:laravel/Modules/Lang/docs/wiki/reference/raccolta-storie-e-requisiti-parte-a.md`.

Righe presenti solo qui:


**LANG: riduzione uso di `mixed`**


<a id="lang-services-to-actions-story-d141f1a101"></a>

## Lang: app/Services retired, no-services-rule compliance

Fonte `stories/lang-services-to-actions.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "lang services to actions.story"
issues: []
discussions: []
title: "Lang: app/Services retired, no-services-rule compliance"
type: story
module: Lang
slug: lang-services-to-actions
status: done
created: 2026-09-04
updated: 2026-09-04
repository: https://github.com/laraxot/module_lang_fila5
tags:
  - architecture
  - queueable-action
  - no-services-rule
  - refactor
estimated_effort: "0.25 dev-day"
blocked_by: []
related:
  - "../../../Tenant/docs/concepts/tenant-service-to-actions-migration.md"
  - "../../../../../bashscripts/ai/wiki/rules/no-services-rule.md"
  - "../coverage.md"
owned_scope:
  - laravel/Modules/Lang/app/Services/
  - laravel/Modules/Lang/tests/Unit/Services/
  - laravel/Modules/Lang/tests/Unit/LangCoverageGapsTest.php
  - laravel/Modules/Lang/tests/Unit/LangHundredPercentCoverageTest.php
  - laravel/Modules/Lang/docs/stories/lang-services-to-actions.story.md
~~~

</details>

Testo uguale o quasi a [Lang — app/Services retired, no-services-rule compliance](../argomenti/storie-concluse.md#0040-lang-services-to-actions-5ea501692f). Originale: `git show f6c6bfbc93:laravel/Modules/Lang/docs/wiki/reference/raccolta-storie-e-requisiti-parte-a.md`.

Righe presenti solo qui:


**Lang: app/Services retired, no-services-rule compliance**


<a id="lang-translation-loading-fix-story-c48751c5ee"></a>

## Lang: fix array_replace_recursive TypeError in FileLoader

Fonte `stories/lang-translation-loading-fix.story.md` · stato ready-for-dev

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "lang translation loading fix.story"
issues: []
discussions: []
title: "Lang: fix array_replace_recursive TypeError in FileLoader"
type: story
module: Lang
slug: lang-translation-loading-fix
status: ready-for-dev
created: 2026-09-14
updated: 2026-09-14
repository: https://github.com/laraxot/module_lang_fila5
tags:
  - bugfix
  - translation
  - file-loader
  - phpstan
  - pest
estimated_effort: "0.5 dev-day"
blocked_by: []
related:
  - "../epics/lang-epics-and-stories.md"
  - "../conflict_resolution_autolabelaction.md"
  - "../../../User/lang/it/user/validation.php"
  - "../../../User/lang/lang/it/validation.php"
owned_scope:
  - laravel/Modules/Lang/app/Actions/Filament/AutoLabelAction.php
  - laravel/Modules/Lang/app/Providers/LangServiceProvider.php
  - laravel/Modules/User/lang/it/user/validation.php
  - laravel/Modules/User/lang/lang/it/validation.php
  - laravel/Modules/Lang/tests/
~~~

</details>

Testo uguale o quasi a [Lang — Fix array_replace_recursive TypeError in FileLoader](../argomenti/storie-aperte.md#0044-lang-translation-loading-fix-7d7e283954), [Lang — Fix array_replace_recursive TypeError in FileLoader](../argomenti/storie-aperte.md#0102-lang-translation-loading-fix-49fe112cba), [Lang: fix array_replace_recursive TypeError in FileLoader](raccolta-storie-e-requisiti.md#0044-lang-translation-loading-fix-story-392737e744). Originale: `git show f6c6bfbc93:laravel/Modules/Lang/docs/wiki/reference/raccolta-storie-e-requisiti-parte-a.md`.


<a id="lang-translation-writes-and-probes-story-235c25dbb6"></a>

## Lang: scritture di traduzione in produzione, sonde PHPStan e residui Livewire

Fonte `stories/lang-translation-writes-and-probes.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Lang: scritture di traduzione in produzione, sonde PHPStan e residui Livewire"
type: story
status: ready-for-dev
priority: P1
created: 2026-10-20
updated: 2026-10-20
module: Lang
epic: ../../../Xot/docs/bmad/epic-code-quality-ratchet.md
depends_on:
  - ../../../Xot/docs/stories/test-database-guard.story.md
  - ./docs-lang-studio.story.md
  - ./12.1.retire-lang-http-switchers.story.md
tags: [bmad, lang, save-trans, config, lock, atomic-write, probe, livewire, sqlite, w1, w2, w4]
~~~

</details>

# Lang: scritture di traduzione in produzione, sonde PHPStan e residui Livewire

Fase BMAD: Create Story (waves W1, W2 e W4 dell'epic, lane Lang, riga n. 5). Solo documentazione: nessun PHP toccato per scriverla.

## Richiesta

Ordine permanente dell'utente (2026-10-20): "migliora qualità codice , fa tutto con bmad + second brain + filament blueprint". Qui: capire perche' il modulo Lang riscrive file di lingua durante le richieste e togliere i silenziatori che coprono codice morto. Epic: [epic-code-quality-ratchet](../../../../Xot/docs/wiki/reference/raccolta-storie-e-requisiti.md#epic-code-quality-ratchet-4fcd9d7551). Lo scopo del writer e' gia' ricostruito in [docs-lang-studio](raccolta-storie-e-requisiti-parte-a.md#docs-lang-studio-story-80369b26a8) (analisi del 2026-10-14): non si ripete. Il ritiro degli switcher e' in [12.1](raccolta-storie-e-requisiti-parte-a.md#12-1-retire-lang-http-switchers-story-73ab6bc634): qui solo il residuo.

## Scopo

- `Actions/SaveTransAction.php` scrive in `Modules/<M>/lang/<locale>/<file>.php` la chiave mancante, con un testo di ripiego, cosi' chi sviluppa vede subito l'etichetta nuova da tradurre. E' chiamata da `AutoLabelAction` (`Actions/Filament/AutoLabelAction.php:115`, registrata con `configureUsing` su Select, Field, Entry, Section, Column, Action), da `Xot/.../NavigationLabelTrait.php:61`, `TransFuncTrait.php:124` e da `EditTranslationFile.php:137`. In produzione conta perche' una richiesta di lettura puo' diventare una scrittura su disco.
- `TranslatorAdapter` + `RecordMissingTranslationAction` dovevano registrare le chiavi mancanti nel DB (`Translation`): scopo diverso e parallelo al writer su file.
- `TranslatorTrait` e `HasStrictTranslations` sono trait di quell'idea. `Providers/TranslatorTraitPhpstanProbe.php` esiste solo per far "usare" il primo e zittire PHPStan.

## Stato misurato

Misura del 2026-10-20 tra le 13:35 e le 14:05 UTC. Cifre volatili.

- `SaveTransAction.php:30`: `Config::get('lang.save_missing_translations', ! app()->runningUnitTests())` e' acceso di default fuori dai test, quindi in produzione. `config/lang.php:211` lo mette a `true`, ma il file viene registrato come `lang.lang` (`Xot/app/Providers/XotBaseServiceProvider.php:199` fa `Config::set($this->nameLower.'.'.$filename, ...)` e `LangServiceProvider` non ridefinisce `registerConfig`): la chiave letta e' sempre `NULL` a runtime (tinker del 2026-10-14 in `docs-lang-studio`). Spegnerlo con la config non funziona senza correggere il nome.
- Nessun lock, nessuna scrittura atomica: lettura con `File::getRequire` (riga 46) e scrittura con `SaveArrayAction` (riga 73) che arriva a `Xot/.../SavePhpArrayAction.php:31`, `file_put_contents` senza `LOCK_EX` ne' rename. Due richieste concorrenti perdono una delle due chiavi. Lo schema atomico esiste gia' in repo: `Xot/app/Actions/File/AssetAction.php:189-200` (copia su temporaneo e `rename`).
- Il `dddx` nel `catch` non c'e' piu' nel working tree: `git -C laravel/Modules/Lang diff -- app/Actions/SaveTransAction.php` mostra `report($e); return;` (file modificato alle 13:24, non committato, di un'altra sessione). `catch (\Exception)` non prende `ParseError`, che `require` solleva su un file corrotto.
- `registerTranslator()`: `rg -n 'registerTranslator' laravel/Modules/Lang/app` trova la definizione `LangServiceProvider.php:147`, il trait `TranslatorTrait.php:14` e la chiamata commentata `LangServiceProvider.php:43`; nessuna chiamata attiva (controprova: `rg -n 'registerFilamentLabel' laravel/Modules/Lang/app` trova la chiamata attiva alla riga 45). `TranslatorAdapter` e' costruito solo da quei due punti.
- Sonda e ignore: `rg -n 'phpstan-ignore' laravel/Modules/Lang/app` stampa `Models/Traits/HasStrictTranslations.php:12` e `Providers/Traits/TranslatorTrait.php:11` (`trait.unused`). `TranslatorTraitPhpstanProbe` (`final class ... extends XotBaseServiceProvider`, `use TranslatorTrait`) e' istanziata solo da `tests/Unit/LangHundredPercentCoverageTest.php:58,888`; `HasStrictTranslations` solo dal fixture `tests/Fixtures/StrictTranslationsHost.php:12`, usato a `LangHundredPercentCoverageTest.php:679`.
- Livewire: `Http/Livewire/Lang/{Change,Switcher}.php` sono cancellati dal commit `30be5133` (2026-10-20 12:17 UTC); l'ultima modifica `9dd9c955` (10:29 UTC, normalizza la locale) e' precedente, quindi non c'e' conflitto. Resta `app/Http/Livewire/` con `.gitkeep` e `_components.json` (`[]`): la guardia `Xot/tests/Unit/NoLivewireDirectoriesInModulesTest.php:21-30` pretende zero cartelle `Modules/*/app/Http/Livewire`. Il gemello `Filament/Widgets/LanguageSwitcherWidget.php` e' montato in `UI/resources/views/components/headernav/simple.blade.php:59`; i tag `<livewire:lang.change>` rimasti in Cms sono commentati (`Cms/resources/views/components/headernav/simple.blade.php:43`).
- `Filament/Actions/LocaleSwitcherRefresh.php` (usata da `TranslationFilesTable.php:32`): `redirect(request()->header('Referer'))` alla riga 43 senza validare l'host; etichette con testo alle righe 34 e 45.
- Test: wiring sqlite in `tests/TestCase.php:32-48` (rimappa ogni connessione sqlite su `database/database.sqlite`) e file temporanei in `LangCoverageGapsTest.php:70-100` e `LangHundredPercentCoverageTest.php:117-146` (contro la regola MySQL, decisione 7.4 dell'epic). Skip: il censimento ne contava 6, ma `rg -n -e '(->|\b)(skip|todo|markTestSkipped)\w*\(' laravel/Modules/Lang/tests` stampa 0 (controprova: stesso pattern su `laravel/Modules/Activity/tests` ne stampa 20): i 6 erano parole "skip" nei nomi dei test. 4 tautologie `assertGreaterThanOrEqual(0, ...)` in `tests/Unit/Actions/GetAllTranslationActionTest.php:22,39,47,53`.

## Lavoro

1. `SaveTransAction.php:30`: default spento fuori da `local` (`Config::get('lang.save_missing_translations', app()->isLocal())`) e correggere il nome letto (`lang.lang.save_missing_translations`) oppure decidere con l'utente sul prefisso (decisione 1). Il test `SaveTransActionRespectsSwitchTest` imposta la chiave a mano e non prova il default. Rischio medio: chi oggi dipende dalla scrittura in staging.
2. Lock e scrittura atomica: avvolgere lettura e scrittura in `Cache::lock('lang-save:'.$filename)` e scrivere su temporaneo piu' `rename` (da riusare nello `SavePhpArrayAction` di Xot: coordinare con la lane Xot). Sostituire `catch (\Exception)` con `\Throwable` (ParseError). Rischio medio.
3. Decidere il destino di `TranslatorAdapter`: agganciarlo (decommentare `LangServiceProvider.php:43`) o cancellare `TranslatorAdapter`, `RecordMissingTranslationAction`, `TranslatorTrait`, `TranslatorTraitPhpstanProbe`, `HasStrictTranslations` e i test collegati (righe 58, 679, 862-890 di `LangHundredPercentCoverageTest`, il fixture). Cancellare e' la scelta della regola 25; mai un altro ignore. Rischio basso. Decisione 2.
4. Cancellare `app/Http/Livewire/` (due file) e annotare in coda alla 12.1 che i punti 1-5 dei suoi task sono chiusi dal `30be5133`. Rischio basso.
5. `LocaleSwitcherRefresh.php:43`: redirect solo verso lo stesso host; righe 34 e 45 verso chiavi `lang::`. Rischio basso.
6. Test: portare `TestCase` e i 2 test inline a MySQL con tabella temporanea (modello: Quaeris `GetAnswersByQuestionChartTest.php`) dopo la decisione 7.4; sostituire le 4 tautologie con asserzioni sul contenuto. Rischio medio.

## Acceptance criteria

- [ ] `rg -n 'phpstan-ignore' laravel/Modules/Lang/app` stampa 0 righe (prima: 2) e `/usr/bin/find laravel/Modules/Lang/app -name '*Probe*'` stampa 0 file.
- [ ] `ls laravel/Modules/Lang/app/Http/Livewire` risponde "No such file or directory" (controprova: `ls laravel/Modules/Lang/app/Http`).
- [ ] Con `APP_ENV=production` simulato nel test di `SaveTransAction` la chiave non viene scritta (test scritto, eseguito solo dopo la guardia DB); con lock, due scritture concorrenti conservano entrambe le chiavi.
- [ ] `rg -n 'file_put_contents' laravel/Modules/Xot/app/Actions/Arr/SavePhpArrayAction.php` non e' piu' l'unico passo di scrittura (rename atomico presente).
- [ ] `rg -n 'registerTranslator' laravel/Modules/Lang/app` coerente con la decisione 2 (0 righe, oppure una chiamata attiva).
- [ ] `phpstan analyse` mirato sui file toccati: `[OK] No errors`; nessun ignore, nessun `mixed` nuovo.

## Verifica

Da `laravel/`, solo lettura: i comandi di "Stato misurato". Ogni zero va controprovato con il comando gemello. Non lanciare nessun test di Lang prima del via sulla guardia: `SaveTransAction` riscrive i file di lingua dell'albero di lavoro (vedi `docs-lang-studio`).

## Vincoli

Nessun Pest/PHPUnit finche' la guardia DB (`Xot/tests/Support/TestDatabaseGuard.php`) non e' dentro e l'utente non ha confermato che i DB `*_test` sono usa-e-getta; in Lang vale anche per il rischio di riscrivere `lang/`. PHPStan solo mirato, in coda `flock` di `bashscripts/docs/prompts/11-phpstan.md`; un solo run completo, a swarm fermo e a RAM libera. Un solo agente per modulo che edita PHP (oggi `SaveTransAction.php` e' di un'altra sessione). `laravel/phpstan.neon` immutabile. Forward-only. Pest resta Pest. Niente nuovi `*Service`: il lock e' in `execute()` di una Action. Niente `mixed`, `@var` o ignore di comodo.

## Decisioni aperte

1. Prefisso della config di modulo: leggere `lang.lang.*` o cambiare `registerConfig` di Xot (tocca tutti i moduli)?
2. Registrare le chiavi mancanti nel DB (agganciare l'adapter) oppure ritirare tutto?
3. La scrittura delle chiavi mancanti deve restare in staging?

## Come ripartire

1. Chiedere alla sessione che ha `SaveTransAction.php` aperto di finire; rileggere il file e `git -C laravel/Modules/Lang status --short app`.
2. Scrivere il test (non eseguirlo) per il default spento fuori da `local` e per il nome di config, poi il fix del punto 1.
3. Aprire la decisione 2 con l'utente; se e' "cancella", il punto 3 e 4 sono a rischio basso e si fanno in un colpo.


<a id="locales-single-source-story-76e978a8fc"></a>

## Lingue supportate in un solo posto

Fonte `stories/locales-single-source.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Lingue supportate in un solo posto"
status: backlog
module: Lang (owner)
created: 2026-10-28
repository: "https://github.com/provtv/base_ptv_fila5_mono"
github_issue: "https://github.com/provtv/base_ptv_fila5_mono/issues"
github_discussion: "https://github.com/provtv/base_ptv_fila5_mono/discussions"
related:
  - ../../../Xot/docs/stories/module-setting-pages.epic.md
  - ../../../Progressioni/docs/stories/progressioni-audit.epic.md
~~~

</details>

# Lingue supportate in un solo posto

## Fase BMAD

Architettura. Nata dall'audit del 2026-10-28 (epic `progressioni-audit`).

## Problema (verificato)

L'elenco delle lingue `['it','en']` e' scritto a mano in 7 punti (`LangBaseResource:26`, `TranslationFileResource:28`, `EditTranslationFile:24`, `GetAllTranslationAction:25`, `GetAllModuleTranslationAction:25`, `UI/Http/Middleware/SetLocale:26`, `Xot/Providers/RouteServiceProvider:68`), mentre `config/laravellocalization.php` dichiara en/es/it e `Lang/config/lang.php` ha `available_locales` mai usato.

## Requisiti

- Una sola fonte (config o Data) letta dai 7 punti.
- Solo dopo valutare una SettingPage di Lang (il routing la legge al boot).

## Criteri di accettazione

- [ ] grep: nessun elenco di lingue scritto nel codice fuori dalla fonte unica.

## File coinvolti

- `vedi elenco`

## Verifica

PHPStan livello 10 sui file toccati, Pint; Pest su ambiente di sviluppo (non su 10.100.200.15).


<a id="phpstan-ignore-removal-story-f0473d16d5"></a>

## Rimozione @phpstan-ignore da Lang (trait.unused)

Fonte `stories/phpstan-ignore-removal.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Rimozione @phpstan-ignore da Lang (trait.unused)"
type: story
module: Lang
status: done
created: 2026-10-30
updated: 2026-10-30
tags: [phpstan, lang, trait, phpstan-ignore]
qmd: "phpstan-ignore-removal lang"
~~~

</details>

# Rimozione @phpstan-ignore da Lang

Regola del progetto: mai `@phpstan-ignore`, mai baseline.

## Esito

| File | Prima | Dopo | Correzione |
|---|---|---|---|
| `app/Models/Traits/HasStrictTranslations.php` | 1 | 0 | `trait.unused` obsoleto: il trait e' usato dal fixture `tests/Fixtures/StrictTranslationsHost.php`, dentro `Modules/` e quindi analizzato. |
| `app/Providers/Traits/TranslatorTrait.php` | 1 | 0 | `trait.unused` obsoleto: il trait e' usato da `Providers/TranslatorTraitPhpstanProbe.php`. |

PHPStan pulito sui 4 file (trait e relativi utilizzatori). Nessun cambio di comportamento.

## Non rimosso (con motivo)

Nulla rimosso a forza. Nota di codice morto da valutare (non toccato): `TranslatorTrait` e `HasStrictTranslations` risultano usati solo da probe/fixture, non da codice di produzione.

## Non verificato

- Analisi completa `analyse Modules` (spetta al coordinatore).
- Pest non eseguito (il DB di test contiene dati reali).


<a id="placeholder-translations-story-2d8861a498"></a>

## Niente traduzioni segnaposto, niente titoli di sezione doppi

Fonte `stories/placeholder-translations.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
type: story
slug: placeholder-translations
title: "Niente traduzioni segnaposto, niente titoli di sezione doppi"
status: done
owner: Lang
created: 2026-11-10
updated: 2026-11-10
~~~

</details>

Testo uguale o quasi a [Niente traduzioni segnaposto, niente titoli di sezione doppi](../argomenti/storie-concluse.md#0063-placeholder-translations-985bb109d9). Originale: `git show f6c6bfbc93:laravel/Modules/Lang/docs/wiki/reference/raccolta-storie-e-requisiti-parte-a.md`.

Righe presenti solo qui:


**Niente traduzioni segnaposto, niente titoli di sezione doppi**


<a id="services-to-actions-lang-story-b6f7604847"></a>

## STORY  Services -  Actions nel modulo Lang (TranslatorService)

Fonte `stories/services-to-actions-lang.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "[STORY] Services -> Actions nel modulo Lang (TranslatorService)"
type: story
status: done
priority: medium
created: 2026-10-08
updated: 2026-10-08
module: Lang
tags: [bmad, services, queueable-actions, no-services-rule, translator, adapter, cleanup]
qmd: "lang TranslatorService residuo TranslatorAdapter RecordMissingTranslationAction translator singleton"
related:
  - ./lang-services-to-actions.story.md
  - ../../../../bmad-output/epic-code-standards-services-mixed-const.md
  - ../../../../bashscripts/ai/wiki/rules/no-services-rule.md
~~~

</details>

Testo uguale o quasi a [Services -> Actions nel modulo Lang](../argomenti/storie-concluse.md#0061-services-to-actions-lang-762590e4e0). Originale: `git show f6c6bfbc93:laravel/Modules/Lang/docs/wiki/reference/raccolta-storie-e-requisiti-parte-a.md`.

Righe presenti solo qui:


**Services -> Actions nel modulo Lang**


<a id="xotbaseresourcetable-model-audit-batch-tenant-limesurvey-lan-6ef4146fea"></a>

## XotBaseResourceTable model audit - Lang/TranslationFilesTable

Fonte `stories/xotbaseresourcetable-model-audit-batch-tenant-limesurvey-lang-ai.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
updated: 2026-09-26
qmd: "xotbaseresourcetable model audit batch tenant limesurvey lang ai.story"
issues: []
discussions: []
title: "XotBaseResourceTable model audit - Lang/TranslationFilesTable"
status: done
type: story
created: 2026-09-11
~~~

</details>

Testo uguale o quasi a [XotBaseResourceTable model audit - Lang/TranslationFilesTable](../argomenti/storie-concluse.md#0042-xotbaseresourcetable-model-audit-batch-tenant-limesurvey-lang-ai-bca69d356b). Originale: `git show f6c6bfbc93:laravel/Modules/Lang/docs/wiki/reference/raccolta-storie-e-requisiti-parte-a.md`.

Righe presenti solo qui:


**XotBaseResourceTable model audit - Lang/TranslationFilesTable**


<a id="bmad-method-58f06866a8"></a>

## BMAD Method v6.3 operativo nel progetto

Fonte `wiki/bmad-method.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "BMAD Method v6.3 operativo nel progetto"
module: "Lang"
type: concept
tags: [migration, filament]
created: 2026-07-14
updated: 2026-07-14
qmd: "migration filament"
related:
  - "./italian-text-refined-audit-report.md"
  - "../italian-text-refined-audit-report.md"
status: draft
~~~

</details>

# BMAD Method v6.3 operativo nel progetto

## Regola pratica

BMAD non e' un generatore casuale di codice: e' il processo di delivery. Prima si sceglie il track, poi si produce il minimo artefatto utile, poi si implementa con story verificabili.

## Track da usare

- Quick Flow: bug fix, manutenzioni piccole, refactor localizzati, modifiche chiare gia' comprese.
- BMad Method: feature di prodotto, dashboard, workflow utente, cambiamenti con requisiti e architettura da allineare.
- Enterprise: compliance, multi-tenant, sicurezza, integrazioni critiche, impatti cross-progetto.

## Flusso obbligatorio quando il task non e' banale

1. Consultare LLM Wiki/QMD prima di toccare codice o documentazione.
2. Invocare `bmad-help` se lo stato del lavoro non e' evidente.
3. Usare chat/contesto fresco per ogni workflow BMAD sostanziale.
4. Per BMad Method: `bmad-create-prd` -> `bmad-create-architecture` -> `bmad-create-epics-and-stories` -> `bmad-check-implementation-readiness` -> `bmad-sprint-planning` -> `bmad-create-story` -> `bmad-dev-story` -> `bmad-code-review`.
5. Per Quick Flow: `bmad-quick-dev`, ma solo se scope e impatti sono realmente contenuti.
6. Aggiornare `docs/wiki` del modulo/tema coinvolto e reindicizzare con QMD.

## Regole Laraxot da mantenere

- Non creare nuovi moduli: riusare quelli esistenti.
- Git forward-only: leggere la storia e' consentito, tornare indietro con checkout/reset/revert no, salvo richiesta esplicita.
- Prima di operazioni GitHub o sincronizzazione git: `git remote -v`.
- Logica applicativa in Actions/Queueable Actions, non in Services.
- Quality gate proporzionati al cambio; per PHP almeno `php -l`, PHPStan mirato e `git diff --check`.

## LLM Wiki locale

- Raw ufficiale BMAD: `docs/raw/bmad/llms-full.txt`.
- Sintesi progetto: `docs/wiki/bmad-method-v63.md`.
- Ogni modulo/tema mantiene questa nota in `docs/wiki/bmad-method.md` come promemoria operativo.
