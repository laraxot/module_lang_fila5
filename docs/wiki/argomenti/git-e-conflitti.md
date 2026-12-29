---
title: "Lang · Git, sincronizzazione e conflitti"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, lang, git-e-conflitti]
qmd: "Lang Git, sincronizzazione e conflitti"
---

# Lang · Git, sincronizzazione e conflitti

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [Topic case-variant](#case-variant-4d26d59582) · `wiki/topics/case-variant.md` · stato active
- [Topic git-multi](#git-multi-cf35322536) · `wiki/topics/git-multi.md` · stato active
- [Topic merge-conflict](#merge-conflict-78d8cdd1f3) · `wiki/topics/merge-conflict.md` · stato active
- [Topic merge-conflicts](#merge-conflicts-b3af9c1613) · `wiki/topics/merge-conflicts.md` · stato active

<a id="case-variant-4d26d59582"></a>

## Topic case-variant

Fonte `wiki/topics/case-variant.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic case-variant"
type: digest
status: active
qmd: "digest ceiling 100 case-variant"
~~~

</details>

Sintesi automatica di 3 documenti (chiave `case-variant`).

#### Collisioni di nome per sola differenza di maiuscole

_Fonte: `case-variant-collisions.md`_

### Collisioni di nome per sola differenza di maiuscole

**Misurato**: 2026-08-31
**Regola violata**: `no-case-variations`, `case_sensitive_naming_critical`
**Quadro generale**: [Modules/Xot/docs/stato-qualita-progetto-2026-08-31.md](../../Xot/docs/stato-qualita-progetto.md)

#### Il problema

In questo modulo esistono percorsi che differiscono solo per maiuscole. Su Linux
convivono. Su filesystem case-insensitive, cioe' macOS di default e Windows, i due
percorsi sono lo stesso percorso: al clone uno dei due file sovrascrive l'altro, in
modo non deterministico. Il repository risulta corrotto senza che nulla segnali
l'errore.

Riproduzione:

```bash
cd laravel && find Modules/Lang -name '*.php' -not -path '*/vendor/*' \
  | awk '{print tolower($0)}' | sort | uniq -d
```

#### Coppie a contenuto identico (15)

Pura duplicazione. Si tiene la variante conforme a PSR-4 e si cancella l'altra.

```
Modules/Lang/tests/feature/LangBusinessLogicTest.php
Modules/Lang/tests/Feature/LangBusinessLogicTest.php

## Collisioni di nome per sola differenza di maiuscole

_Fonte: `wiki/case-variant-collisions.md`_

# Collisioni di nome per sola differenza di maiuscole

**Misurato**: 2026-08-31
**Regola violata**: `no-case-variations`, `case_sensitive_naming_critical`
**Quadro generale**: [Modules/Xot/docs/stato-qualita-progetto-2026-08-31.md](../../../Xot/docs/stato-qualita-progetto.md)

## Il problema

In questo modulo esistono percorsi che differiscono solo per maiuscole. Su Linux
convivono. Su filesystem case-insensitive, cioe' macOS di default e Windows, i due
percorsi sono lo stesso percorso: al clone uno dei due file sovrascrive l'altro, in
modo non deterministico. Il repository risulta corrotto senza che nulla segnali
l'errore.

Riproduzione:

```bash
cd laravel && find Modules/Lang -name '*.php' -not -path '*/vendor/*' \
  | awk '{print tolower($0)}' | sort | uniq -d
```

#### Coppie a contenuto identico (15)

Pura duplicazione. Si tiene la variante conforme a PSR-4 e si cancella l'altra.

```
Modules/Lang/tests/feature/LangBusinessLogicTest.php
Modules/Lang/tests/Feature/LangBusinessLogicTest.php

Modules/Lang/tests/unit/actions/GetAllTranslationActionTest.php

## Collisioni di nome per sola differenza di maiuscole

_Fonte: `wiki/reference/case-variant-collisions.md`_

# Collisioni di nome per sola differenza di maiuscole

**Misurato**: 2026-08-31
**Regola violata**: `no-case-variations`, `case_sensitive_naming_critical`
**Quadro generale**: [Modules/Xot/docs/stato-qualita-progetto-2026-08-31.md](../../../../Xot/docs/wiki/reference/raccolta-verifiche.md#stato-qualita-progetto-292c3d1272)

## Il problema

In questo modulo esistono percorsi che differiscono solo per maiuscole. Su Linux
convivono. Su filesystem case-insensitive, cioe' macOS di default e Windows, i due
percorsi sono lo stesso percorso: al clone uno dei due file sovrascrive l'altro, in
modo non deterministico. Il repository risulta corrotto senza che nulla segnali
l'errore.

Riproduzione:

```bash
cd laravel && find Modules/Lang -name '*.php' -not -path '*/vendor/*' \
  | awk '{print tolower($0)}' | sort | uniq -d
```

#### Coppie a contenuto identico (15)

Pura duplicazione. Si tiene la variante conforme a PSR-4 e si cancella l'altra.

```
Modules/Lang/tests/feature/LangBusinessLogicTest.php
Modules/Lang/tests/Feature/LangBusinessLogicTest.php

Modules/Lang/tests/unit/actions/GetAllTranslationActionTest.php
```


<a id="git-multi-cf35322536"></a>

## Topic git-multi

Fonte `wiki/topics/git-multi.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic git-multi"
type: digest
status: active
qmd: "digest ceiling 100 git-multi"
~~~

</details>

Sintesi automatica di 3 documenti (chiave `git-multi`).

#### Handoff — multi-org sync (STORY-003)

_Fonte: `git-multi-org-sync-handoff.md`_

### Handoff — multi-org sync (STORY-003)

#### Scopo

Allineare questo owner ai remote raggiungibili (**0 0**, working tree clean) e documentare decisioni di sessione 2026-07-21.

#### Perché

Un tree dirty o un remote dietro/avanti **non** è sincronizzato, anche se l’altro org è a posto. Su PTVX i path vivono in `gitmodules.ini` con org `provtv` (+ `laraxot` se esiste).

#### Link

| Tipo | URL |
|------|-----|
| Issue owner | https://github.com/provtv/module_lang_fila5/issues/16 |
| Discussion | https://github.com/provtv/base_ptv_fila5/discussions/204 |
| Hub base issue | https://github.com/provtv/base_ptv_fila5/issues/203 |
| Hub base discussion | https://github.com/provtv/base_ptv_fila5/discussions/204 |
| Story monorepo | `docs/stories/STORY-003-multi-org-sync-geo-boundary-bashscripts.md` |

#### Regole rapide

1. `cd` owner → `git remote -v` → fetch tutti → merge senza force → push tutti
2. Dopo edit PHP: phpstan/phpmd/phpinsights scoped (prompt `02-gitmodules-sync.md`)
3. Mai `git restore` — forward-only
4. UI: non reintrodurre `InteractiveMap` (dominio Geo)

#### Note owner

#### Divergenza: `git-multi-org-sync-handoff.md`

_Fonte: `wiki/integrations/_da-riconciliare/git-multi-org-sync-handoff.divergenza.md`_

### Divergenza: `git-multi-org-sync-handoff.md`

Questo file veniva da `docs/wiki/integrations/modules/lang/git-multi-org-sync-handoff.md`, cancellato dal working tree senza migrazione. Il modulo ha gia' un file con lo stesso nome, ma con **corpo diverso**:

- versione del modulo: `laravel/Modules/Lang/docs/git-multi-org-sync-handoff.md`
- versione recuperata: `laravel/Modules/Lang/docs/wiki/integrations/_da-riconciliare/git-multi-org-sync-handoff.md`

Vanno confrontate e fuse a mano. Quando la fusione e' fatta, questo file e la nota vanno rimossi.

Vedi [XOT-5.39](../../../stories/5.39.wiki-integrations-ownership.story.md).

#### Handoff — multi-org sync (STORY-003)

_Fonte: `wiki/integrations/_da-riconciliare/git-multi-org-sync-handoff.md`_

### Handoff — multi-org sync (STORY-003)

#### Scopo

Allineare questo owner ai remote raggiungibili (**0 0**, working tree clean) e documentare decisioni di sessione 2026-07-21.

#### Perché

Un tree dirty o un remote dietro/avanti **non** è sincronizzato, anche se l’altro org è a posto. Su PTVX i path vivono in `gitmodules.ini` con org `provtv` (+ `laraxot` se esiste).

#### Link

| Tipo | URL |
|------|-----|
| Issue owner | https://github.com/provtv/module_lang_fila5/issues/16 |
| Discussion | https://github.com/provtv/<nome repository>/discussions/204 |
| Hub base issue | https://github.com/provtv/<nome repository>/issues/203 |
| Hub base discussion | https://github.com/provtv/<nome repository>/discussions/204 |
| Story monorepo | `docs/stories/STORY-003-multi-org-sync-geo-boundary-bashscripts.md` |

#### Regole rapide

1. `cd` owner → `git remote -v` → fetch tutti → merge senza force → push tutti
2. Dopo edit PHP: phpstan/phpmd/phpinsights scoped (prompt `02-gitmodules-sync.md`)
3. Mai `git restore` — forward-only
4. UI: non reintrodurre `InteractiveMap` (dominio Geo)

#### Note owner


<a id="merge-conflict-78d8cdd1f3"></a>

## Topic merge-conflict

Fonte `wiki/topics/merge-conflict.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic merge-conflict"
type: digest
status: active
qmd: "digest ceiling 100 merge-conflict"
~~~

</details>

Sintesi automatica di 3 documenti (chiave `merge-conflict`).

#### Merge Conflict Files List

_Fonte: `merge-conflict-files-list.md`_

### Merge Conflict Files List

This file contains a comprehensive list of files with merge conflict markers (`<` or `<<<< .merge_file`) that need to be resolved.

#### Total Files Found: 96

#### Files by Module/Theme:

##### Core Modules (16 files)
- ./.planning/debug/knowledge-base.md
- ./.planning/debug/resolved/sqlite-model-contract-fix.md
- ./_bmad/bmm/4-implementation/bmad-create-story/stories/1-1-segnalazione-ui-ux-improvement.md
- ./bashscripts/ai/.agents/projects/-var-www--bases-base-ptvx-fila4-mono/77bfad8e-8a4c-4b6d-a3f8-f82002ebfe74/session-memory/summary.md
- ./bashscripts/ai/.agents/projects/-var-www--bases-base-fila4-mono/9882f009-bf64-44ad-992e-e6c36de2142c/session-memory/summary.md
- ./bashscripts/ai/.agents/projects/-var-www--bases-base-fila4-mono/b370da1e-b6d8-4a5a-a4bf-9597f57425ee/session-memory/summary.md
- ./bashscripts/ai/.agents/skills/directory-structure/SKILL.md
- ./bashscripts/ai/.agents/skills/module-roadmap/SKILL.md
- ./bashscripts/ai/.agents/todos/0607894a-18a3-4b7e-a867-cf1d0ceecac0-agent-0607894a-18a3-4b7e-a867-cf1d0ceecac0.json
- ./bashscripts/ai/.agents/todos/705a5446-baea-4f45-923e-fe7358d13721-agent-705a5446-baea-4f45-923e-fe7358d13721.json
- ./bashscripts/ai/.agents/todos/77bfad8e-8a4c-4b6d-a3f8-f82002ebfe74-agent-77bfad8e-8a4c-4b6d-a3f8-f82002ebfe74.json
- ./bashscripts/ai/.agents/todos/b26fa754-634c-4cfa-a8c4-d91800a82785-agent-b26fa754-634c-4cfa-a8c4-d91800a82785.json
- ./bashscripts/ai/.agents/todos/d9137a96-37be-463e-a0f0-547a53d2d86c-agent-

#### Divergenza: `merge-conflict-files-list.md`

_Fonte: `wiki/integrations/_da-riconciliare/merge-conflict-files-list.divergenza.md`_

### Divergenza: `merge-conflict-files-list.md`

Questo file veniva da `docs/wiki/integrations/modules/lang/merge-conflict-files-list.md`, cancellato dal working tree senza migrazione. Il modulo ha gia' un file con lo stesso nome, ma con **corpo diverso**:

- versione del modulo: `laravel/Modules/Lang/docs/merge-conflict-files-list.md`
- versione recuperata: `laravel/Modules/Lang/docs/wiki/integrations/_da-riconciliare/merge-conflict-files-list.md`

Vanno confrontate e fuse a mano. Quando la fusione e' fatta, questo file e la nota vanno rimossi.

Vedi [XOT-5.39](../../../stories/5.39.wiki-integrations-ownership.story.md).

#### Merge Conflict Files List

_Fonte: `wiki/integrations/_da-riconciliare/merge-conflict-files-list.md`_

### Merge Conflict Files List

This file contains a comprehensive list of files with merge conflict markers (`<` or `<<<< .merge_file`) that need to be resolved.

#### Total Files Found: 96

#### Files by Module/Theme:

##### Core Modules (16 files)
- ./.planning/debug/knowledge-base.md
- ./.planning/debug/resolved/sqlite-model-contract-fix.md
- ./_bmad/bmm/4-implementation/bmad-create-story/stories/1-1-segnalazione-ui-ux-improvement.md
- ./bashscripts/ai/.agents/projects/-var-www--bases-base-ptvx-fila4-mono/77bfad8e-8a4c-4b6d-a3f8-f82002ebfe74/session-memory/summary.md
- ./bashscripts/ai/.agents/projects/-var-www--bases-base-techplanner-fila4-mono/9882f009-bf64-44ad-992e-e6c36de2142c/session-memory/summary.md
- ./bashscripts/ai/.agents/projects/-var-www--bases-base-techplanner-fila4-mono/b370da1e-b6d8-4a5a-a4bf-9597f57425ee/session-memory/summary.md
- ./bashscripts/ai/.agents/projects/-var-www--bases-base-fila4-mono/9882f009-bf64-44ad-992e-e6c36de2142c/session-memory/summary.md
- ./bashscripts/ai/.agents/projects/-var-www--bases-base-fila4-mono/b370da1e-b6d8-4a5a-a4bf-9597f57425ee/session-memory/summary.md
- ./bashscripts/ai/.agents/skills/directory-structure/SKILL.md
- ./bashscripts/ai/.agents/skills/module-roadmap/SKILL.md
- ./bashscripts/ai/.agents/todos/0607894a-18a3-4b7e-a867-cf1d0ceecac0-agent-0607894a-18a3-4b7e-a867-cf1d0ceecac0.json
- ./bashscripts/ai/.agents/todos/705a5446-baea-4f45-923e-fe7358d13721-agent-705a5446-baea-4f45-923e-fe7358d13721.json
- ./bashscripts/ai/.agents


<a id="merge-conflicts-b3af9c1613"></a>

## Topic merge-conflicts

Fonte `wiki/topics/merge-conflicts.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic merge-conflicts"
type: digest
status: active
qmd: "digest ceiling 100 merge-conflicts"
~~~

</details>

Sintesi automatica di 3 documenti (chiave `merge-conflicts`).

#### Merge conflict markers — file list

_Fonte: `merge-conflicts-list.md`_

### Merge conflict markers — file list

Elenco dei file trovati contenenti marker di merge (<<<<<<<, >>>>>>>, .merge_file). Seguire la lista per assegnare task agli agenti.

#### Lista (auto-generata)

- memory/MEMORY.md
- _bmad/bmm/4-implementation/bmad-create-story/stories/1-1-segnalazione-ui-ux-improvement.md
- laravel/Themes/Sixteen/public/manifest.json
- bashscripts/ai/wiki/concepts/modules-structure-rules.md#no-docs-archive-rule
- docs/wiki/index.md
- docs/wiki/log.md
- laravel/Themes/Sixteen/docs/wiki/index.md
- laravel/Themes/Sixteen/docs/wiki/log.md
- laravel/Modules/Lang/docs/module-analysis.md
- laravel/Modules/Lang/docs/translatable/json-content-translation.md
- laravel/Modules/Lang/docs/module.md
- laravel/Modules/Notify/docs/wiki/index.md
- laravel/Modules/Geo/resources/js/components/coordinate-picker-styles.js
- laravel/Modules/Geo/docs/wiki/index.md
- laravel/Modules/Geo/docs/wiki/log.md
- laravel/Modules/Geo/docs/wiki/AGENTS.md
- laravel/Modules/Project/docs/wiki/index.md
- laravel/Modules/Project/docs/wiki/log.md
- laravel/Modules/Project/docs/wiki/readme.md
- laravel/Modules/Xot/docs/phpstan-fixes.md
- laravel/Modules/Project/resources/views/filament/widgets/ticket-create-wizard.blade.php
- laravel/Modules/Xot/docs/phpstan-audit.md
- laravel/Modules/Xot/docs/filament-4-laraxot-e5a872.md
- laravel/Modules/Xot/docs/mcp-database-tools.md

#### Divergenza: `merge-conflicts-list.md`

_Fonte: `wiki/integrations/_da-riconciliare/merge-conflicts-list.divergenza.md`_

### Divergenza: `merge-conflicts-list.md`

Questo file veniva da `docs/wiki/integrations/modules/lang/merge-conflicts-list.md`, cancellato dal working tree senza migrazione. Il modulo ha gia' un file con lo stesso nome, ma con **corpo diverso**:

- versione del modulo: `laravel/Modules/Lang/docs/merge-conflicts-list.md`
- versione recuperata: `laravel/Modules/Lang/docs/wiki/integrations/_da-riconciliare/merge-conflicts-list.md`

Vanno confrontate e fuse a mano. Quando la fusione e' fatta, questo file e la nota vanno rimossi.

Vedi [XOT-5.39](../../../stories/5.39.wiki-integrations-ownership.story.md).

#### Merge conflict markers — file list

_Fonte: `wiki/integrations/_da-riconciliare/merge-conflicts-list.md`_

### Merge conflict markers — file list

Elenco dei file trovati contenenti marker di merge (<<<<<<<, >>>>>>>, .merge_file). Seguire la lista per assegnare task agli agenti.

#### Lista (auto-generata)

- memory/MEMORY.md
- _bmad/bmm/4-implementation/bmad-create-story/stories/1-1-segnalazione-ui-ux-improvement.md
- laravel/Themes/Sixteen/public/manifest.json
- bashscripts/ai/wiki/concepts/modules-structure-rules.md#no-docs-archive-rule
- docs/wiki/index.md
- docs/wiki/log.md
- laravel/Themes/Sixteen/docs/wiki/index.md
- laravel/Themes/Sixteen/docs/wiki/log.md
- laravel/Modules/Lang/docs/module-analysis.md
- laravel/Modules/Lang/docs/translatable/json-content-translation.md
- laravel/Modules/Lang/docs/module.md
- laravel/Modules/Notify/docs/wiki/index.md
- laravel/Modules/Geo/resources/js/components/coordinate-picker-styles.js
- laravel/Modules/Geo/docs/wiki/index.md
- laravel/Modules/Geo/docs/wiki/log.md
- laravel/Modules/Geo/docs/wiki/AGENTS.md
- laravel/Modules/<nome progetto>/docs/wiki/index.md
- laravel/Modules/<nome progetto>/docs/wiki/log.md
- laravel/Modules/<nome progetto>/docs/wiki/readme.md
- laravel/Modules/Xot/docs/phpstan-fixes.md
- laravel/Modules/<nome progetto>/resources/views/filament/widgets/ticket-create-wizard.blade.php
- laravel/Modules/Project/docs/wiki/index.md
- laravel/Modules/Project/docs/wiki/log.md
- laravel/Modules/Project/docs/wiki/readme.md
