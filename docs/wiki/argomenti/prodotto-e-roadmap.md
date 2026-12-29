---
title: "Lang · Prodotto e roadmap"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, lang, prodotto-e-roadmap]
qmd: "Lang Prodotto e roadmap"
---

# Lang · Prodotto e roadmap

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [Piano di miglioramento — Lang](#piano-miglioramento-de30e1ee26) · `bmad/piano-miglioramento.md` · stato review
- [Changelog](#changelog-517a693f14) · `root-md-files/changelog.md`

<a id="piano-miglioramento-de30e1ee26"></a>

## Piano di miglioramento — Lang

Fonte `bmad/piano-miglioramento.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Piano di miglioramento — Lang"
type: plan
status: review
updated: 2026-11-16
module: Lang
qmd: "piano miglioramento Lang P1 P2 tracker chiavi mancanti test coverage config morta Post hardcoded sequenza criteri"
related:
  - ./audits/lang-audit.md
  - ./epics.md
  - ./decision-log.md
~~~

</details>

Derivato dall'[audit profondo](traduzioni.md#lang-audit-3379e56a34). Epic e AC: [epics.md](../reference/raccolta-storie-e-requisiti.md#epics-b7fd8ae987). Nessun P0.

#### P1

1. **E1** — D-2: cablare o ritirare il tracker DB delle chiavi mancanti.
2. **E2** — applicare le migration `user_id` UUID sul DB sorgente (additive) e riportare `tests/Feature` a verde.
3. **E3** — sostituire i 4 test «coverage» con test di comportamento (D-4).
4. Docs: gap-fill fatto (purpose, architecture, decision-log, epics); resta `docs/business-logic-overview.md` e 111 `.md` con nome non conforme.

#### P2

1. **E4** — togliere le 2 stringhe letterali di `LocaleSwitcherRefresh`.
2. D-1 — `config/lang.php` mai letto.
3. D-3 — `Post` dentro Lang.
4. Codice morto: `WriteTranslationFileAction`, `ReadTranslationFileAction`.
5. `GetTransPathAction`: allowlist di namespace e locale (difesa in profondità).
6. Migration `create_*` in 3 generazioni: ridurre con una story additiva.
7. Dipendenze inverse verso moduli verticali: verificare con `rg` (oggi Lang dipende solo da Xot).
8. Profiling N+1 sulle pagine del pannello.

#### Sequenza e gate

1. Story disgiunte + lock (`bashscripts/lock/`).
2. PHPStan `Modules/Lang` = 0.
3. Pest mirato su scratch DB: nessun `migrate:fresh`/`RefreshDatabase`/`--force`.
4. Aggiornare [ECC](documentazione-e-agenti.md#00-index-f2ea291f2e) e `qmd update`.

#### Criteri di completamento

- [ ] D-2 decisa e attuata
- [ ] `tests/Feature` verde su scratch DB
- [ ] 0 file `*CoverageTest`/`FinalGaps`
- [ ] `rg "->label\('[A-Za-z]" app` = 0 fuori eccezioni dichiarate
- [ ] PHPStan `Modules/Lang` = 0


<a id="changelog-517a693f14"></a>

## Changelog

Fonte `root-md-files/changelog.md`

All notable changes to `:package_name` will be documented in this file.

#### 1.0.0 - 202X-XX-XX

- initial release
