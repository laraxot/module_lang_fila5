---
title: "Lang · Documentazione, wiki e strumenti per agenti"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, lang, documentazione-e-agenti]
qmd: "Lang Documentazione, wiki e strumenti per agenti"
---

# Lang · Documentazione, wiki e strumenti per agenti

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [Lang Module — Architecture](#architecture-variante-del-modulo-7684e76797) · `bmad/architecture-variante-del-modulo.md` · stato active
- [Audit BMAD — Lang](#audit-47e20ca7c9) · `bmad/audit.md` · stato review
- [Scopo BMAD — Lang](#purpose-b767d8ef75) · `bmad/purpose.md` · stato active
- [Lang Module — Documentation](#readme-variante-del-modulo-ded11826a9) · `bmad/readme-variante-del-modulo.md` · stato active
- [ECC — modulo Lang](#00-index-f2ea291f2e) · `ecc/00-index.md` · stato in-progress
- [📚 **Indice Documentazione Modulo Lang**](#00-index-f489bcc7b9) · `wiki/00-index.md`
- [Risultati Analisi Modulo Lang - 2025-01-06](#analysis-results-06-a08f46f8b9) · `wiki/integrations/_da-riconciliare/analysis-results-06.md`
- [Risultati Analisi Modulo Lang - 2025-01-06](#analysis-results-18f0219d1c) · `wiki/integrations/_da-riconciliare/analysis-results-.md`
- [Localizzazione di Date e Valute](#localizing-dates-and-currencies-cbec34b80e) · `wiki/integrations/_da-riconciliare/localizing-dates-and-currencies.md`
- [Localizzazione di Date e Valute](#localizing-dates-currencies-a19218d1a3) · `wiki/integrations/_da-riconciliare/localizing-dates-currencies.md`
- [Analisi Modelli, Factory e Seeder - Modulo Lang](#modelli-factory-seeder-analisi-0e7662de29) · `wiki/integrations/_da-riconciliare/modelli-factory-seeder-analisi.md`
- [Rinvex Countries Usage in Lang Module](#rinvex-countries-usage-189abdc82f) · `wiki/integrations/_da-riconciliare/rinvex-countries-usage.md`
- [LLM Wiki (module)](#readme-07203d48e8) · `wiki/readme.md`
- [Topic 00-index](#00-index-0bef96c0ba) · `wiki/topics/00-index.md` · stato active
- [Topic agent-edit](#agent-edit-3d2de78e87) · `wiki/topics/agent-edit.md` · stato active
- [Topic architecture](#architecture-0d2bbe31a6) · `wiki/topics/architecture.md` · stato active
- [Topic cms-link](#cms-link-c5b24bc2a2) · `wiki/topics/cms-link.md` · stato active
- [Topic docs-naming](#docs-naming-cb23b72199) · `wiki/topics/docs-naming.md` · stato active
- [Topic documentation-link](#documentation-link-d1741523c4) · `wiki/topics/documentation-link.md` · stato active
- [Topic index](#index-eb31e6d9e2) · `wiki/topics/index.md` · stato active
- [Topic italian-text](#italian-text-172728c72b) · `wiki/topics/italian-text.md` · stato active
- [Topic links](#links-2bd7abfad0) · `wiki/topics/links.md` · stato active
- [Topic localizing-dates](#localizing-dates-7039e53912) · `wiki/topics/localizing-dates.md` · stato active
- [Topic modelli-factory](#modelli-factory-3b8aebd51d) · `wiki/topics/modelli-factory.md` · stato active
- [Topic on-demand](#on-demand-7c5c1071bc) · `wiki/topics/on-demand.md` · stato active
- [Topic purpose](#purpose-cb867c86a2) · `wiki/topics/purpose.md` · stato active
- [Topic quick-reference](#quick-reference-05621b1c05) · `wiki/topics/quick-reference.md` · stato active
- [Topic readme](#readme-a395b6e490) · `wiki/topics/readme.md` · stato active
- [Topic structure](#structure-1e503e6161) · `wiki/topics/structure.md` · stato active
- [Topic working-with](#working-with-43aec9bd2d) · `wiki/topics/working-with.md` · stato active

<a id="architecture-variante-del-modulo-7684e76797"></a>

## Lang Module — Architecture

Fonte `bmad/architecture-variante-del-modulo.md` · stato active

Testo uguale o quasi a [Lang Module — Architecture](architettura.md#architecture-b82bfe7e81). Originale: `git cat-file -p adee4ebc3bcd0150b4d452f94c4496694f16944e`.

Righe presenti solo qui:

> **Variante arrivata con la sincronizzazione del modulo, non riconciliata.** Collide per maiuscole con `architecture.md` (stessa cartella) e il contenuto e' diverso, quindi non e' stata fusa: rinominata, nulla e' stato perso. Chi cura il modulo decide cosa tenere (story 1810, voce 1206).


<a id="audit-47e20ca7c9"></a>

## Audit BMAD — Lang

Fonte `bmad/audit.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Audit BMAD — Lang"
type: audit
status: review
updated: 2026-11-16
module: Lang
qmd: "audit BMAD Lang sintesi gate tracker chiavi mancanti non cablato test coverage schema user_id Post fuori scope config morta"
related:
  - ./audits/lang-audit.md
  - ./piano-miglioramento.md
  - ../ecc/lang-ecc-audit.md
~~~

</details>

SSoT dettagliata (inventario, evidenze `path:line`, non-finding): [audits/lang-audit.md](traduzioni.md#lang-audit-3379e56a34).

**Scopo in una frase:** Lang tiene fuori dal codice ogni parola che un utente legge: nessuna etichetta si scrive dentro una classe, si dichiara in un file di lingua ([purpose.md](#purpose-b767d8ef75)).

#### Sintesi (2026-11-16)

| Metrica | Valore |
|---|---:|
| PHP `app/` / test PHP / `*Test.php` | 72 / 51 / 29 (ricontato 2026-11-19: 72 / 53 / 29) |
| Models / Policy / Resource / Widget | 7 / 4 / 2 / 1 |
| Actions / Services / Migration / Lang IT | 17 / 0 / 11 / 33 |
| Marker conflitto / `RefreshDatabase` / `dd()` | 0 / 0 / 0 |
| Policy `return true` | 2, solo in `LangBasePolicy::before()` (bypass `super-admin` / `lang::admin`) |
| `.md` in `docs/` | 955 (1 senza frontmatter, 111 nome non conforme) |

#### Finding principali

| # | Sev | Finding |
|---|---|---|
| 1 | P1 | Tracker DB «chiavi mancanti» non cablato: `registerTranslator()` commentato (`LangServiceProvider.php:43`), trait usato solo da una sonda PHPStan; `translations` senza scrittore in produzione |
| 2 | P1 | Docs contraddicono il codice: architettura con `ValidateTranslationsAction`, `LangResource`, `lang_table` inesistenti; decision-log fittizio (gap-fill fatto) |
| 3 | P1 | Test: 4 file «coverage» da 2.248 righe; `tests/Feature` 10 pass / 13 fail su scratch DB (`user_id` bigint vs UUID) |
| 4 | P2 | `LocaleSwitcherRefresh.php:34,45` con stringhe letterali in un modulo che le vieta |
| 5 | P2 | `config/lang.php` mai letto; `Post` (CMS) senza consumatori fuori da Lang; `Write/ReadTranslationFileAction` morte |

Nessun P0: policy corrette (`LangBasePolicy::before()` con bypass `super-admin`/`lang::admin`, deny-by-default sul resto).

#### Gate

- PHPStan `Modules/Lang`: **0 errori**.
- Pest: **parziale** — `tests/Feature` 10 pass / 13 fail (schema `user_id`, [P1-3](traduzioni.md#lang-audit-3379e56a34-p1-3--test-copertura-inseguita-e-suite-non-verde-su-scratch-db)); `tests/Unit` non eseguito (macchina con load ≈ 50).
- Gap-fill BMAD: [purpose](#purpose-b767d8ef75), [architecture](../reference/raccolta-storie-e-requisiti.md#architecture-93fb08bfac), [decision-log](../reference/raccolta-storie-e-requisiti.md#decision-log-844831935a), [epics](../reference/raccolta-storie-e-requisiti.md#epics-b7fd8ae987), [brainstorming](../reference/raccolta-storie-e-requisiti.md#brainstorming-7630b6d385).

#### Riferimenti

[Piano](prodotto-e-roadmap.md#piano-miglioramento-de30e1ee26) · [Epics](../reference/raccolta-storie-e-requisiti.md#epics-b7fd8ae987) · [Decision log](../reference/raccolta-storie-e-requisiti.md#decision-log-844831935a) · [ECC](traduzioni.md#lang-ecc-audit-4c2514d5ca) · [Story](storie-aperte.md#0087-module-bmad-audit-c5be213cf7)


<a id="purpose-b767d8ef75"></a>

## Scopo BMAD — Lang

Fonte `bmad/purpose.md` · stato active

Testo uguale o quasi a [Topic purpose](#purpose-cb867c86a2). Originale: `git cat-file -p d1aa407ea2767d5e005ea08069ff7a9db67dd1ea`.

Righe presenti solo qui:


**Stato del codice rispetto allo scopo (verificato 2026-11-16)**

| Chiave mancante visibile e non persa | **parziale** — nel file solo in `local`; su DB non cablato | `LangServiceProvider.php:43` ([P1-1](traduzioni.md#lang-audit-3379e56a34-p1-1--il-tracker-chiavi-mancanti-su-db-non-è-cablato)) |
| Il modulo rispetta la propria regola | **violata in 2 punti** | `LocaleSwitcherRefresh.php:34,45` |
| Confini chiari | **da definire** | `Post` (CMS) dentro Lang, nessun consumatore esterno |

**Riferimenti**

[Audit](#audit-47e20ca7c9) · [Architettura](../reference/raccolta-storie-e-requisiti.md#architecture-93fb08bfac) · [Decision log](../reference/raccolta-storie-e-requisiti.md#decision-log-844831935a) · [Epics](../reference/raccolta-storie-e-requisiti.md#epics-b7fd8ae987)


<a id="readme-variante-del-modulo-ded11826a9"></a>

## Lang Module — Documentation

Fonte `bmad/readme-variante-del-modulo.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
created: 2026-12-01
title: "Lang Module — Documentation"
document_type: story
status: active
updated: 2026-12-16
qmd: "lang bmad readme md"
bmad: true
module: Lang
~~~

</details>

> **Variante arrivata con la sincronizzazione del modulo, non riconciliata.** Collide per maiuscole con `README.md` (stessa cartella) e il contenuto e' diverso, quindi non e' stata fusa: rinominata, nulla e' stato perso. Chi cura il modulo decide cosa tenere (story 1810, voce 1206).

Complete translation and localization management system for Laravel applications.

#### Structure (BMAD)

```
docs/
├── README.md                    # This file
├── 00-index.md                 # Documentation index
├── README-en.md                # English version
├── bmad/                        # BMAD — architecture & decisions
│   ├── architecture/           # Design specs & rules
│   │   ├── core-architecture.md
│   │   ├── api-reference.md
│   │   ├── rules.md
│   │   ├── module-architecture-legacy.md
│   │   ├── autolabel-flow-complete.md
│   │   ├── translation-structure-expanded.md
│   │   └── translation-field-structure-complete.md
│   ├── stories/                # BMAD story tracking
│   ├── epics/                  # Epic roadmap
│   ├── brainstorming/          # Brainstorming artifacts
│   ├── decision-log.md         # Decision history
│   ├── bugfix/                 # Bug fixes & analysis
│   ├── analysis-results.md     # Analysis findings
│   ├── code-quality-report.md  # Quality gates
│   ├── code-quality-improvement-report.md
│   ├── code-redundancy-audit.md
│   ├── coverage.md
│   ├── database-model-coverage.md
│   └── bottlenecks.md
├── wiki/                        # Knowledge & patterns
│   ├── how-to/                 # Implementation guides
│   ├── reference/              # Language patterns & concepts
│   ├── rules/                  # Local rules & constraints
│   ├── memories/               # Agent protocols & methodologies
│   ├── product/                # Product specs & purpose
│   ├── overviews/              # Business logic overviews
│   ├── skills/                 # Skills & tool references
│   ├── commands/               # Command reference
│   ├── concepts/               # Concepts & terminology
│   └── index.md                # Wiki navigation
├── bugfix/                      # Bug reports & fixes
├── best-practices/             # Legacy best practices
└── [other]/                    # Raw research, screenshots, tasks
```

#### Key Categories

##### BMAD: Architecture & Decisions
- **bmad/architecture/**: Core design, rules, API contract
- **[../stories/](../../stories/)**: Epic tracking & backlog
- **bmad/decision-log.md**: All architectural decisions

##### Wiki: Knowledge Base
- **wiki/how-to/**: Implementation guides (language switching, automatic translations, etc.)
- **wiki/reference/**: Language patterns (case sensitivity, translation errors, etc.)
- **wiki/rules/**: Local constraints & rules
- **wiki/memories/**: Agent protocols (confidence, edit discipline, AI methodologies)

#### Quick Start

1. **Understanding the module**: Read `00-index.md` and `wiki/product/purpose.md`
2. **Architecture overview**: Start with `bmad/architecture/core-architecture.md`
3. **How to implement**: Browse `wiki/how-to/` for practical guides
4. **Understanding patterns**: See `wiki/reference/` for language-specific concepts

#### Consolidation Status (2026-10-06)

✓ Removed 13 duplicate files (case variants, outdated versions)
✓ Reorganized 37 orphaned files into BMAD structure
✓ Cleaned up legacy directories
✓ Total: 87 documented artifacts, zero orphans

---
Last updated: 2026-10-06 by Claude Haiku 4.5 (BMAD consolidation task)


<a id="00-index-f2ea291f2e"></a>

## ECC — modulo Lang

Fonte `ecc/00-index.md` · stato in-progress

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "ECC — indice operativo Lang"
type: index
status: in-progress
updated: 2026-11-16
module: Lang
qmd: "ECC indice Lang stato controlli verification gates PHPStan Pest security"
~~~

</details>

Collega le verifiche ECC al workflow PTVX (BMAD → lock → fix → PHPStan/Pest → docs).

| Controllo | Stato | Evidenza |
|---|---|---|
| Inventario statico | verificato (2026-11-16) | [audit profondo](traduzioni.md#lang-audit-3379e56a34) |
| PHPStan `Modules/Lang` | **0 errori**; 0 anche sul tree `Modules` (2026-11-16) | comando in audit |
| Pest | parziale: `tests/Feature` 10 pass / 13 fail | [audit § Gate](traduzioni.md#lang-audit-3379e56a34-gate) |
| Security review | nessun P0/P1; P2 su `GetTransPathAction` | [finding](traduzioni.md#lang-audit-3379e56a34-finding) |
| Docs pack | aggiornato (gap-fill) | [audit](#audit-47e20ca7c9), [epics](../reference/raccolta-storie-e-requisiti.md#epics-b7fd8ae987), [architecture](../reference/raccolta-storie-e-requisiti.md#architecture-93fb08bfac) |

Dettaglio: [lang-ecc-audit.md](traduzioni.md#lang-ecc-audit-4c2514d5ca)


<a id="00-index-f489bcc7b9"></a>

## 📚 **Indice Documentazione Modulo Lang**

Fonte `wiki/00-index.md`

**Status**: ✅ PHPStan Level 10 Compliant
**Module Version**: 1.5.0

#### 🎯 **Lettura Essenziale**
1. [readme.md](#readme-07203d48e8) - Panoramica del sistema di internazionalizzazione.
2. [roadmap.md](../roadmap.md) - Evoluzione 2026: Traduzioni AI e centralizzazione.
3. [philosophy.md](../philosophy.md) - La lingua come infrastruttura: filosofia Laraxot.

#### 🏗️ **Configurazione e Setup**
- 🌍 **[Locale Management](../locale-management.md)** - Gestione delle lingue attive e default.
- 🛣️ **[Route Localization](../reference/raccolta-funzionalita-parte-a.md#laravel-localization-folio-integration-9652cdcea5)** - Integrazione con Folio e Volt per URL localizzati.
- ⚙️ **[Service Provider](../reference/raccolta-funzionalita.md#lang-service-provider-improvements-11c10aa31b)** - Architettura del caricamento dinamico delle traduzioni.

#### 🏷️ **Naming & Standards**
- 🚫 **[No Hardcoded Labels](../reference/raccolta-interfaccia.md#filament-label-8555a40e33)** - Perché non usiamo mai `->label()` o `->placeholder()`.
- 🗂️ **[Translation Keys](../reference/raccolta-conoscenza-parte-c.md#translation-keys-best-practices-beb0767b93)** - Convenzioni per la struttura delle chiavi (module::file.key).
- 📜 **[Enum Translation](../enum-translation-pattern-implementation.md)** - Pattern per la traduzione automatica degli Enum.

#### 🚀 **Funzionalità Avanzate**
- ⚡ **[Auto-Registration](../autoregistration-commands.md)** - Comandi Artisan per scoprire e registrare nuove chiavi.
- 🤖 **[Automatic Translations](../automatic-translations.md)** - (DAB) Integrazione con motori di traduzione esterna.
- 📝 **[Translation File Editor](../../translation-file-editor.md)** - UI per la modifica dei file `.php` di lingua.

#### 🧪 **Qualità e Testing**
- ✅ **[PHPStan Analysis](../phpstan-analysis-lang.md)** - Report di conformità Level 10.
- 🔬 **[Testing Guidelines](../testing.md)** - Verifica della presenza delle chiavi di traduzione.
- 🐒 **[Chaos Monkey Translation Fallbacks](../reference/raccolta-conoscenza-parte-a.md#chaos-monkey-translation-fallbacks-cc122413ac)** - Protocollo di recovery su regressioni i18n.

#### 🧹 **Manutenzione**
- 🗑️ **[Cleanup Plan](../docs-naming-convention-fix.md)** - Rimozione dei 260+ file obsoleti.
- 📁 **[Path canonico migrazioni](../reference/raccolta-architettura.md#migration-path-canonical-44ac5f43c5)** — solo `database/migrations/`; mai `Migrations/` annidata.

#### 🔗 **Moduli Correlati**
- [Xot](../../../xot/docs/readme.md) - Base framework e classi `XotBaseChartWidget`.
- [UI](../../../ui/docs/readme.md) - Componenti Blade e Filament che consumano le traduzioni.

- [Xot](../../../xot/docs/readme.md) - Base framework e classi `XotBaseChartWidget`.
- [UI](../../../ui/docs/readme.md) - Componenti Blade e Filament che consumano le traduzioni.

---
*Documentazione conforme agli standard Laraxot - DRY + KISS + SOLID*

#### Dependency Intelligence

- [Dependency intelligence](../reference/raccolta-funzionalita.md#dependency-intelligence-535a24e29f)


<a id="analysis-results-06-a08f46f8b9"></a>

## Risultati Analisi Modulo Lang - 2025-01-06

Fonte `wiki/integrations/_da-riconciliare/analysis-results-06.md`

Testo uguale o quasi a [Risultati Analisi Modulo Lang - 2025-01-06](../reference/raccolta-funzionalita.md#analysis-results-risultati-analisi-modulo-lang-4de361ac4f). Originale: `git cat-file -p 64d61760742df0729c512a50360817e60f6277f6`.


<a id="analysis-results-18f0219d1c"></a>

## Risultati Analisi Modulo Lang - 2025-01-06

Fonte `wiki/integrations/_da-riconciliare/analysis-results-.md`

Testo uguale o quasi a [Risultati Analisi Modulo Lang - 2025-01-06](../reference/raccolta-funzionalita.md#analysis-results-risultati-analisi-modulo-lang-4de361ac4f). Originale: `git cat-file -p ad6b0570134c7a164653d1cd6ea551084998ba98`.


<a id="localizing-dates-and-currencies-cbec34b80e"></a>

## Localizzazione di Date e Valute

Fonte `wiki/integrations/_da-riconciliare/localizing-dates-and-currencies.md`

Testo uguale o quasi a [Localizzazione di Date e Valute](../reference/raccolta-funzionalita-parte-a.md#localizing-dates-and-currencies-3c73b2fa53). Originale: `git cat-file -p 081763135aeeea9ef76897d7306660b3ebb1ca9c`.

Righe presenti solo qui:


**Introduzione**

La localizzazione di date e valute è un aspetto cruciale per un'applicazione multilingue come `<nome progetto>corrente`. Tradurre manualmente mesi, giorni e simboli di valuta per ogni lingua sarebbe un lavoro enorme. Fortunatamente, Laravel e PHP offrono strumenti potenti come Carbon per le date e `NumberFormatter` per le valute, che gestiscono automaticamente la formattazione in base alla lingua. Questa documentazione, basata sul corso di Laravel Daily, esplora come implementare queste funzionalità nel pr<nome progetto>rogetto corrente`.

**Analisi e Ragionamento per il Progetto `<nome progetto>corrente`**

Nel contesto di `<nome progetto>corrente`, un'applicazione sanitaria multilingue, la localizzazione di date e valute è essenziale per garantire un'interfaccia utente coerente e comprensibile in diverse lingue. Propongo di:

**Modifiche Proposte**

Di seguito elenco i file che modificherei e le modifiche specifiche che apporterei per implementare la localizzazione di date e valute nel progetto `<nome progetto>corrente`:
   - File: `[project-root]/laravel/app/Providers/AppServiceProvider.php`
   - **Ragionamento**: Impostare il locale di Carbon con `app()->getLocale()` garantisce che le date siano formattate correttamente in base alla lingua corrente dell'utente (es. 'it' o 'en'), rispettando le convenzioni di formattazione di ogni lingua. Questo è particolarmente importante per un'applicazione come `<nome progetto>corrente`, dove date di appuntamenti o trattamenti devono essere chiare per gli utenti. L'uso di `app()->getLocale()` si integra con il sistema di localizzazione esistente basato su `mcamara/laravel-localization`.
   - File: `[project-root]/laravel/app/helpers.php`
   - **Ragionamento**: Un helper per formattare le valute centralizza la logica di localizzazione, rendendola accessibile in tutte le viste e i controller. Impostare il locale di default con `app()->getLocale()` (es. 'it_IT') garantisce coerenza con la lingua corrente dell'utente, mentre permettere di specificare un locale o una valuta diversi offre flessibilità (es. per mostrare costi in USD). Questo è utile per `<nome progetto>corrente` in scenari di fatturazione o pagamenti internazionali.
   - File: `[project-root]/laravel/Modules/Dental/Resources/views/appointments/index.blade.php`
   - **Ragionamento**: Usare `isoFormat()` di Carbon per mostrare la data in un formato localizzato (es. 'lunedì, 3 aprile 2023' in italiano) e `longRelativeDiffForHumans()` per differenze temporali leggibili (es. '1 ora 30 minuti fa') migliora la comprensione per gli utenti. L'helper `formatCurrency()` formatta il costo secondo le convenzioni locali (es. '35,50 €' in italiano). Questo approccio è coerente con l'obiettivo di usabilità di `<nome progetto>corrente` e si integra con il sistema di localizzazione.
   - **Ragionamento**: `NumberFormatter` richiede l'estensione `intl` per funzionare. Senza di essa, la formattazione delle valute fallirà. Verificare questa configurazione nel ambiente di sviluppo e produzione di `<nome progetto>corrente` è essenziale per evitare errori runtime, specialmente per funzionalità di pagamento o fatturazione.


<a id="localizing-dates-currencies-a19218d1a3"></a>

## Localizzazione di Date e Valute

Fonte `wiki/integrations/_da-riconciliare/localizing-dates-currencies.md`

#### Introduzione

La localizzazione di date e valute è un aspetto cruciale per un'applicazione multilingue come `<nome progetto>corrente`. Questa documentazione, basata sul corso di Laravel Daily, esplora come utilizzare Carbon per localizzare date e differenze temporali, e la classe `NumberFormatter` di PHP per formattare valute in base alla lingua corrente dell'utente.

#### Localizzazione di Date con Carbon

Carbon, la libreria di gestione delle date integrata in Laravel, rende semplice la localizzazione delle date. È sufficiente impostare il locale di Carbon in base alla lingua corrente dell'applicazione.

**Configurazione in `AppServiceProvider`**:
```php
use Carbon\Carbon;

class AppServiceProvider extends ServiceProvider
{
    public function boot()
    {
        // ...
        Carbon::setLocale(app()->getLocale());
        // ...
    }
}
```

Con questa configurazione, Carbon utilizzerà automaticamente il locale corrente per formattare le date.

**Esempio in una Vista Blade**:
```blade
{{ now()->isoFormat('dddd, D MMMM YYYY') }}
```

**Risultati in Diverse Lingue**:
- Inglese: `Monday, 3 April 2023`
- Italiano: `lunedì, 3 aprile 2023`
- Spagnolo: `lunes, 3 abril 2023`
- Tedesco: `Montag, 3 April 2023`

**Vantaggi**: Non è necessario tradurre manualmente i nomi dei mesi o dei giorni; Carbon gestisce tutto automaticamente in base al locale impostato.

#### Localizzazione delle Differenze Temporali

Carbon permette anche di localizzare le differenze tra date in un formato leggibile per l'utente, utilizzando il metodo `diffForHumans`.

**Esempio in un Controller**:
```php
$start = now()->subMinutes(56)->subSeconds(33)->subHour();
$end = now();
$difference = $end->longRelativeDiffForHumans($start, 5);
dd($difference);
```

**Risultati in Diverse Lingue**:
- Inglese: `1 hour 56 minutes 33 seconds after`
- Italiano: `1 ora 56 minuti 33 secondi dopo`
- Spagnolo: `1 hora 56 minutos 33 segundos después`
- Tedesco: `1 Stunde 56 Minuten 33 Sekunden später`

**Vantaggi**: Questo approccio è utile per mostrare agli utenti quanto tempo è passato da un evento (es. creazione di un appuntamento) in modo intuitivo e localizzato.

#### Localizzazione di Valute

La formattazione delle valute varia tra paesi per posizione del simbolo, separatori decimali e migliaia. PHP offre la classe `NumberFormatter` per gestire queste differenze.

**Nota**: È necessario abilitare l'estensione `intl` di PHP nel file `php.ini` per utilizzare `NumberFormatter`.

**Esempio in un Controller**:
```php
$formatter = new NumberFormatter('it_IT', NumberFormatter::CURRENCY);
dd($formatter->formatCurrency(35578.883, 'EUR'));
```

**Risultati per EUR in Diversi Locali**:
- `it_IT`: `35.578,88 €`
- `en_US`: `€35,578.88`
- `es_ES`: `35.578,88 €`
- `de_DE`: `35.578,88 €`

**Esempio per GBP**:
```php
$formatter = new NumberFormatter('en_GB', NumberFormatter::CURRENCY);
dd($formatter->formatCurrency(35578.883, 'GBP'));
```

**Risultati per GBP in Diversi Locali**:
- `en_GB`: `£35,578.88`
- `it_IT`: `35.578,88 GBP`
- `es_ES`: `35.578,88 GBP`
- `de_DE`: `35.578,88 £`

**Vantaggi**: `NumberFormatter` gestisce automaticamente il posizionamento del simbolo della valuta e i separatori, evitando errori manuali nella formattazione.

#### Creazione di una Funzione Helper per le Valute

Per semplificare l'uso di `NumberFormatter` nelle viste o in altre parti del sistema, si può creare una funzione helper.

**Esempio in `app/helpers.php`**:
```php
if (!function_exists('formatCurrency')) {
    function formatCurrency($amount, $locale = 'it_IT', $currency = 'EUR')
    {
        $formatter = new NumberFormatter($locale, NumberFormatter::CURRENCY);
        return $formatter->formatCurrency($amount, $currency);
    }
}
```

**Uso in una Vista Blade**:
```blade
{{ formatCurrency(35578.883) }}
```

**Risultato**:
- `35.578,88 €` (per locale `it_IT` e valuta `EUR`)

**Vantaggi**: Una funzione helper rende la formattazione delle valute accessibile ovunque nell'applicazione senza dover ripetere il codice di inizializzazione di `NumberFormatter`.

#### Analisi e Ragionamento per il Progetto `<nome progetto>corrente`

Nel contesto del progetto `<nome progetto>corrente`, la localizzazione di date e valute è essenziale per garantire un'esperienza utente coerente e comprensibile in diverse lingue. Propongo di:
- Configurare Carbon per utilizzare il locale corrente in `AppServiceProvider`, garantendo che date e differenze temporali siano mostrate correttamente in italiano, inglese o altre lingue supportate.
- Implementare una funzione helper per formattare valute, considerando che in un'applicazione sanitaria potrebbero essere visualizzati costi di trattamenti o servizi. Usare `NumberFormatter` assicura che i prezzi siano formattati correttamente in base alla lingua e al paese dell'utente.

Questo approccio è coerente con le regole di localizzazione del progetto, che richiedono l'uso di `app()->getLocale()` per determinare la lingua corrente e garantire che tutti gli elementi siano tradotti correttamente.

#### Modifiche Proposte

Di seguito elenco i file che modificherei e le modifiche specifiche che apporterei per implementare la localizzazione di date e valute nel progetto `<nome progetto>corrente`:

1. **Configurazione di Carbon per la Localizzazione delle Date**:
   - File: `[project-root]/laravel/app/Providers/AppServiceProvider.php`
   - Modifica: Aggiungere la configurazione del locale di Carbon nel metodo `boot()`:
     ```php
     use Carbon\Carbon;

     class AppServiceProvider extends ServiceProvider
     {
         public function boot()
         {
             // ...
             Carbon::setLocale(app()->getLocale());
             // ...
         }
     }
     ```
   - **Ragionamento**: Impostare il locale di Carbon con `app()->getLocale()` garantisce che tutte le date e differenze temporali siano formattate in base alla lingua corrente dell'utente (es. 'it' o 'en'). Questo è essenziale per un'applicazione multilingue come `<nome progetto>corrente`, dove gli utenti devono vedere date nei formati familiari della loro lingua, come 'lunedì, 3 aprile 2023' in italiano. Questa modifica è coerente con le regole di localizzazione del progetto che richiedono l'uso del locale corrente.

2. **Creazione di una Funzione Helper per Formattare Valute**:
   - File: `[project-root]/laravel/app/helpers.php`
   - Modifica: Creare o aggiornare il file con la funzione `formatCurrency()`:
     ```php
     if (!function_exists('formatCurrency')) {
         function formatCurrency($amount, $locale = null, $currency = 'EUR')
         {
             $locale = $locale ?? app()->getLocale();
             $formatter = new NumberFormatter($locale, NumberFormatter::CURRENCY);
             return $formatter->formatCurrency($amount, $currency);
         }
     }
     ```
   - **Ragionamento**: Una funzione helper per formattare valute rende facile visualizzare prezzi in modo localizzato in tutta l'applicazione `<nome progetto>corrente`. Usare `app()->getLocale()` come valore predefinito per il locale garantisce che la formattazione rispetti la lingua corrente dell'utente, come richiesto dalle regole di localizzazione del progetto. Impostare 'EUR' come valuta predefinita è appropriato per un contesto italiano, ma la funzione è flessibile per altre valute se necessario. Questo approccio è utile per mostrare costi di trattamenti o servizi in modo chiaro e corretto.

3. **Uso della Localizzazione nelle Viste per Date e Valute**:
   - File: `[project-root]/laravel/Modules/Dental/Resources/views/appointment.blade.php`
   - Modifica: Usare Carbon e la funzione helper per formattare date e valute:
     ```blade
     <!-- Data dell'appuntamento -->
     <p>Data: {{ $appointment->date->isoFormat('dddd, D MMMM YYYY') }}</p>
     <!-- Tempo trascorso -->
     <p>Creato: {{ $appointment->created_at->longRelativeDiffForHumans(now(), 5) }}</p>
     <!-- Costo del trattamento -->
     <p>Costo: {{ formatCurrency($appointment->cost) }}</p>
     ```
   - **Ragionamento**: Nelle viste di `<nome progetto>corrente`, come quelle per gli appuntamenti dentistici, mostrare date e differenze temporali con Carbon garantisce che siano localizzate automaticamente in base alla lingua dell'utente (es. 'lunedì, 3 aprile 2023' in italiano). Usare la funzione `formatCurrency()` per i costi assicura che i prezzi siano formattati correttamente (es. '35,578.88 €' in italiano). Questo migliora l'usabilità e rispetta le regole di localizzazione del progetto che richiedono l'uso del locale corrente per tutti gli elementi visibili all'utente.


<a id="modelli-factory-seeder-analisi-0e7662de29"></a>

## Analisi Modelli, Factory e Seeder - Modulo Lang

Fonte `wiki/integrations/_da-riconciliare/modelli-factory-seeder-analisi.md`

Testo uguale o quasi a [Analisi Modelli, Factory e Seeder - Modulo Lang](../reference/raccolta-architettura.md#modelli-factory-seeder-analisi-b248e73702). Originale: `git cat-file -p d063bc797f0077749f9f600425843366e9dcca4b`. Pagina prima della riduzione: `git show f6c6bfbc93:laravel/Modules/Lang/docs/wiki/argomenti/documentazione-e-agenti.md`.

Righe presenti solo qui:


**Translation - Traduzioni Dinamiche**

**Business Logic <nome progetto>corrente**:

**Moduli Collegati**

- [<nome progetto>corrente Module<nome progetto>rogetto corrente/docs/modelli_factory_seeder_analisi.md) - Traduzioni mediche


<a id="rinvex-countries-usage-189abdc82f"></a>

## Rinvex Countries Usage in Lang Module

Fonte `wiki/integrations/_da-riconciliare/rinvex-countries-usage.md`

Testo uguale o quasi a [Rinvex Countries Usage in Lang Module](../reference/raccolta-funzionalita-parte-b.md#rinvex-countries-usage-a2e1cf4401), [Rinvex Countries Usage in Lang Module](../reference/raccolta-funzionalita-parte-b.md#rinvex-countries-usage-fefae08b12). Originale: `git cat-file -p 8ea14bb1c9fc3f1d43755904aa58aefd5de650e8`.

Righe presenti solo qui:


**Usage in NationalFlagSelect Component**

The `NationalFlagSelect` component in `/var/www/html/_bases/base_<nome progetto>corrente/laravel/Modules/Lang/app/Filament/Forms/Components/NationalFlagSelect.php` demonstrates practical usage:


<a id="readme-07203d48e8"></a>

## LLM Wiki (module)

Fonte `wiki/readme.md`

This folder is the module's LLM wiki (docs/wiki). Use it to store synthesized, curated docs optimized for LLM ingestion.

Structure:
- raw/: original source docs
- wiki/: distilled summaries and canonical pages for LLM
- archived/: historical/obsolete docs

Use qmd to serve or convert these documents (https://github.com/tobi/qmd).
### LLM Wiki

Questa cartella contiene pagine curate per l'uso con LLM (wiki). Mettere qui sintesi, convenzioni e pagine curate.


<a id="00-index-0bef96c0ba"></a>

## Topic 00-index

Fonte `wiki/topics/00-index.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic 00-index"
type: digest
status: active
qmd: "digest ceiling 100 00-index"
~~~

</details>

Sintesi automatica di 5 documenti (chiave `00-index`).

#### 📚 **Indice Documentazione Modulo Lang**

_Fonte: `00-index.md`_

### 📚 **Indice Documentazione Modulo Lang**

**Status**: ✅ PHPStan Level 10 Compliant
**Module Version**: 1.5.0

#### 🎯 **Lettura Essenziale**
1. [readme.md](#readme-a395b6e490) - Panoramica del sistema di internazionalizzazione.
2. [roadmap.md](../topics/roadmap.md) - Evoluzione 2026: Traduzioni AI e centralizzazione.
3. [philosophy.md](../topics/philosophy.md) - La lingua come infrastruttura: filosofia Laraxot.

#### 🏗️ **Configurazione e Setup**
- 🌍 **[Locale Management](../topics/locale-management.md)** - Gestione delle lingue attive e default.
- 🛣️ **[Route Localization](../reference/raccolta-funzionalita-parte-a.md#laravel-localization-folio-integration-9652cdcea5)** - Integrazione con Folio e Volt per URL localizzati.
- ⚙️ **[Service Provider](../reference/raccolta-funzionalita.md#lang-service-provider-improvements-11c10aa31b)** - Architettura del caricamento dinamico delle traduzioni.

#### 🏷️ **Naming & Standards**
- 🚫 **[No Hardcoded Labels](../reference/raccolta-interfaccia.md#filament-label-8555a40e33)** - Perché non usiamo mai `->label()` o `->placeholder()`.
- 🗂️ **[Translation Keys](../reference/raccolta-conoscenza-parte-c.md#translation-keys-best-practices-beb0767b93)** - Convenzioni per la struttura delle chiavi (module::file.key).
- 📜 **[Enum Translation](../topics/enum-translation-pattern-implementation.md)** - Pattern per la traduzione automatica degli Enum.

#### 🚀 **Funzionalità Avanzate**
- ⚡ **[Auto-Registration](../topics/autoregistration-commands.md)** - Comandi Artisan per scoprire e registrare nuove chiavi.
- 🤖 **[Automatic Translations](../topics/automatic-translations.md)** - (DAB) Integrazione con motori di traduzione esterna.
- 📝 **[Translation File Editor](../../translation-file-editor.md)** - UI

#### Indice BMAD — Lang

_Fonte: `bmad/00-index.md`_

### Indice BMAD — Lang

- [Purpose](#purpose-cb867c86a2)
- [Audit](../topics/audit.md)
- [Audit dettagliato](traduzioni.md#lang-audit-3379e56a34)
- [Architettura](#architecture-0d2bbe31a6)
- [Decision log](../topics/decision-log.md)
- [Epics](../topics/epics.md)
- [Brainstorming](../topics/brainstorming.md)
- [Piano di miglioramento](prodotto-e-roadmap.md#piano-miglioramento-de30e1ee26)
- [ECC audit](traduzioni.md#lang-ecc-audit-4c2514d5ca)
- [Story audit modulo](../topics/stories/0031-module-bmad-audit.story.md)
- [ECC](../ecc/00-index.md)
- [Purpose root](../reference/raccolta-conoscenza-parte-b-sezione-2.md#purpose-cdcef9b403)

#### Lang Module - Roadmap

_Fonte: `roadmap/00-index.md`_

### Lang Module - Roadmap

> Gestione linguistica: traduzioni, multilingue, AI content generation.

#### Indice

- [Visione](../topics/vision.md)
- [Fasi di sviluppo](../topics/phases.md)
- [Checklist qualità](../topics/quality.md)

#### Metriche rapide

| Metrica | Valore |
|---------|--------|
| PHPStan Level 10 | ✅ |
| Hardcoded strings | Da eliminare |

#### Collegamenti

- [00-index modulo](#00-index-f489bcc7b9)

#### 📚 **Indice Documentazione Modulo Lang**

_Fonte: `wiki/00-index.md`_

### 📚 **Indice Documentazione Modulo Lang**

**Status**: ✅ PHPStan Level 10 Compliant
**Module Version**: 1.5.0

#### 🎯 **Lettura Essenziale**
1. [readme.md](#readme-a395b6e490) - Panoramica del sistema di internazionalizzazione.
2. [roadmap.md](../topics/roadmap.md) - Evoluzione 2026: Traduzioni AI e centralizzazione.
3. [philosophy-3.md](../philosophy-3.md) - La lingua come infrastruttura: filosofia Laraxot.

#### 🏗️ **Configurazione e Setup**
- 🌍 **[Locale Management](../topics/locale-management.md)** - Gestione delle lingue attive e default.
- 🛣️ **[Route Localization](../laravel-localization-folio-integration-2.md)** - Integrazione con Folio e Volt per URL localizzati.
- ⚙️ **[Service Provider](../lang-service-provider-improvements-2.md)** - Architettura del caricamento dinamico delle traduzioni.

#### 🏷️ **Naming & Standards**
- 🚫 **[No Hardcoded Labels](../filament-label-2.md)** - Perché non usiamo mai `->label()` o `->placeholder()`.
- 🗂️ **[Translation Keys](../translation-keys-best-practices-3.md)** - Convenzioni per la struttura delle chiavi (module::file.key).
- 📜 **[Enum Translation](../topics/enum-translation-pattern-implementation.md)** - Pattern per la traduzione automatica degli Enum.

#### 🚀 **Funzionalità Avanzate**
- ⚡ **[Auto-Registration](../topics/autoregistration-commands.md)** - Comandi Artisan per scoprire e registrare nuove chiavi.
- 🤖 **[Automatic Translations](../topics/automatic-translations.md)** - (DAB) Integrazione con motori di traduzione esterna.
- 📝 **[Translation File Editor](../translation-file

#### 📚 **Indice Documentazione Modulo Lang**

_Fonte: `wiki/integrations/_da-riconciliare/00-index.md`_

### 📚 **Indice Documentazione Modulo Lang**

**Status**: ✅ PHPStan Level 10 Compliant
**Module Version**: 1.5.0

#### 🎯 **Lettura Essenziale**
1. [readme.md](#readme-a395b6e490) - Panoramica del sistema di internazionalizzazione.
2. [roadmap.md](../topics/roadmap.md) - Evoluzione 2026: Traduzioni AI e centralizzazione.
3. [philosophy-3.md](../../../philosophy-3.md) - La lingua come infrastruttura: filosofia Laraxot.

#### 🏗️ **Configurazione e Setup**
- 🌍 **[Locale Management](../topics/locale-management.md)** - Gestione delle lingue attive e default.
- 🛣️ **[Route Localization](../../../laravel-localization-folio-integration-2.md)** - Integrazione con Folio e Volt per URL localizzati.
- ⚙️ **[Service Provider](../../../lang-service-provider-improvements-2.md)** - Architettura del caricamento dinamico delle traduzioni.

#### 🏷️ **Naming & Standards**
- 🚫 **[No Hardcoded Labels](../../../filament-label-2.md)** - Perché non usiamo mai `->label()` o `->placeholder()`.
- 🗂️ **[Translation Keys](../../../translation-keys-best-practices-3.md)** - Convenzioni per la struttura delle chiavi (module::file.key).
- 📜 **[Enum Translation](../topics/enum-translation-pattern-implementation.md)** - Pattern per la traduzione automatica degli Enum.

#### 🚀 **Funzionalità Avanzate**
- ⚡ **[Auto-Registration](../topics/autoregistration-commands.md)** - Comandi Artisan per scoprire e registrare nuove chiavi.
- 🤖 **[Automatic Translations](../topics/automatic-translations.md)** - (DAB) Integrazione con motori di traduzione esterna.
- 📝 **[Translation Fi


<a id="agent-edit-3d2de78e87"></a>

## Topic agent-edit

Fonte `wiki/topics/agent-edit.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic agent-edit"
type: digest
status: active
qmd: "digest ceiling 100 agent-edit"
~~~

</details>

Sintesi automatica di 3 documenti (chiave `agent-edit`).

#### Disciplina edit e qualità (puntatore)

_Fonte: `wiki/agent-edit-discipline.md`_

### Disciplina edit e qualità (puntatore)

Stub **DRY**: policy nella wiki di progetto; discussioni GitHub issue [#124](https://github.com/provtv/base_ptv_fila5_mono/issues/124) e [#138](https://github.com/provtv/base_ptv_fila5_mono/issues/138).

#### Link operativi

- Regola canonica: [../../../../docs/wiki/rules/validation-post-edit-rule.md](../../../../docs/wiki/rules/validation-post-edit-rule.md)
- How-to issue ↔ wiki: [../../../../docs/wiki/how-to/github-issue-agent-discipline.md](../../../../docs/wiki/how-to/github-issue-agent-discipline.md)
- Context overflow / Autocompact: [../../../../docs/wiki/how-to/autocompact-thrashing-recovery.md](../../../../docs/wiki/how-to/autocompact-thrashing-recovery.md)
- Deduplica docs: [../../../../docs/wiki/how-to/module-docs-deduplication.md](../../../../docs/wiki/how-to/module-docs-deduplication.md)
- Prompt LLM: [../../../../bashscripts/tools/prompts/llm-wiki.txt](../../../../bashscripts/tools/prompts/llm-wiki.txt) §2.1
- Autocompact thrashing (recovery): [../../../../docs/wiki/how-to/autocompact-thrashing-recovery.md](../../../../docs/wiki/how-to/autocompact-thrashing-recovery.md)

#### Divergenza: `agent-edit-discipline.md`

_Fonte: `wiki/integrations/_da-riconciliare/agent-edit-discipline.divergenza.md`_

### Divergenza: `agent-edit-discipline.md`

Questo file veniva da `docs/wiki/integrations/modules/lang/agent-edit-discipline.md`, cancellato dal working tree senza migrazione. Il modulo ha gia' un file con lo stesso nome, ma con **corpo diverso**:

- versione del modulo: `laravel/Modules/Lang/docs/agent-edit-discipline.md`
- versione recuperata: `laravel/Modules/Lang/docs/wiki/integrations/_da-riconciliare/agent-edit-discipline.md`

Vanno confrontate e fuse a mano. Quando la fusione e' fatta, questo file e la nota vanno rimossi.

Vedi [XOT-5.39](../../../stories/5.39.wiki-integrations-ownership.story.md).

#### Disciplina edit e qualità (puntatore)

_Fonte: `wiki/integrations/_da-riconciliare/agent-edit-discipline.md`_

### Disciplina edit e qualità (puntatore)

Stub **DRY**: policy nella wiki di progetto; discussioni GitHub issue [#124](https://github.com/provtv/<nome repository>/issues/138).

#### Link operativi

- Regola canonica: [../../../../docs/wiki/rules/validation-post-edit-rule.md](../../../../docs/wiki/rules/validation-post-edit-rule.md)
- How-to issue ↔ wiki: [../../../../docs/wiki/how-to/github-issue-agent-discipline.md](../../../../docs/wiki/how-to/github-issue-agent-discipline.md)
- Context overflow / Autocompact: [../../../../docs/wiki/how-to/autocompact-thrashing-recovery.md](../../../../docs/wiki/how-to/autocompact-thrashing-recovery.md)
- Deduplica docs: [../../../../docs/wiki/how-to/module-docs-deduplication.md](../../../../docs/wiki/how-to/module-docs-deduplication.md)
- Prompt LLM: [../../../../bashscripts/tools/prompts/llm-wiki.txt](../../../../bashscripts/tools/prompts/llm-wiki.txt) §2.1
- Autocompact thrashing (recovery): [../../../../docs/wiki/how-to/autocompact-thrashing-recovery.md](../../../../docs/wiki/how-to/autocompact-thrashing-recovery.md)


<a id="architecture-0d2bbe31a6"></a>

## Topic architecture

Fonte `wiki/topics/architecture.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic architecture"
type: digest
status: active
qmd: "digest ceiling 100 architecture"
~~~

</details>

Sintesi automatica di 3 documenti (chiave `architecture`).

#### Architectural Rules & Guidelines

_Fonte: `architecture.md`_

### Architectural Rules & Guidelines

This module adheres to the **Laraxot Architecture** and **Super Cow Methodology**.

For strict coding standards, Filament extension rules, and PHPStan guidelines, please refer to the central documentation in the **Xot Module**:

-   [Super Cow Methodology](../../xot/docs/super_cow_methodology.md)
-   [PHP Quality Guide](../../xot/docs/php_quality_guide.md)
-   [Filament Extension Rules](../../xot/docs/filament-extension-rules-2.md)

**Key Principles:**
1.  **DRY & KISS**: Don't repeat yourself, keep it simple.
2.  **Zero Errors**: PHPStan Level 10 compliance is mandatory.
3.  **XotBase**: Always extend `XotBase` classes, never Filament classes directly.
4.  **Translations**: Use `LangServiceProvider` for automatic label resolution.

#### Collegamenti correlati
- [Composer merge plugin](../topics/composer-merge-plugin.md)

#### Architettura — Lang

_Fonte: `bmad/architecture.md`_

### Architettura — Lang

Verificata sul codice il 2026-11-16 (72 PHP in `app/`, 0 Services). Sostituisce la versione precedente, che citava `ValidateTranslationsAction`, `LangResource` e `lang_table`: **nessuno dei tre esiste** ([audit P1-2](traduzioni.md#lang-audit-3379e56a34-p1-2--documentazione-che-contraddice-il-codice)). Scopo: [purpose.md](#purpose-cb867c86a2).

#### Componenti reali

| Strato | Elementi |
|---|---|
| Provider | `LangServiceProvider` (`boot` → `translatableComponents()`, `registerFilamentLabel()`), `EventServiceProvider` (`$listen` vuoto), `RouteServiceProvider`; `TranslatorTraitPhpstanProbe` (solo per PHPStan) |
| Risoluzione etichette | `Actions/Filament/AutoLabelAction` applicata da `configureUsing` a Field, Entry, Section, Column, BaseFilter, Step, Action |
| Lettura/scrittura file di lingua | `GetTransPathAction`, `SaveTransAction` (`execute` filtrato, `persist` diretto), `WriteTranslationFileAction`, `ReadTranslationFileAction` |
| Pannello | `TranslationFileResource` (modello Sushi `TranslationFile`), `LocaleSwitcherRefresh`, `LanguageSwitcherWidget`, `View/Components/LanguageSwitcher` |
| Locale | `GetTranslatableLocalesAction`, `GetDefaultTranslatableLocaleAction`, `ListLocaleOptionsAction`, `Datas/LangConfigData` |
| DB | `Translation`, `LanguageLine`, `Post` (11 migration, 3 generazioni) — non scritte in produzione dal modulo (vedi P1-1) |
| Tracker DB (non cablato) | `Adapters/TranslatorAdapter` → `Actions/Translation/RecordM

#### Architettura Modulo Lang

_Fonte: `core/architecture.md`_

### Architettura Modulo Lang

#### 🏗️ Panoramica Architetturale

Il modulo Lang è il **modulo specializzato** per la gestione delle lingue, traduzioni e internazionalizzazione del sistema Laraxot.

#### 🎯 Principi Fondamentali

##### **DRY (Don't Repeat Yourself)**
- **Traduzioni Centralizzate:** Evitare duplicazione di testi
- **Sistema Lingue Unificato:** Gestione uniforme delle traduzioni
- **Template Standardizzati:** Strutture uniformi per tutte le lingue

##### **KISS (Keep It Simple, Stupid)**
- **API Semplici:** Metodi facili da usare per le traduzioni
- **Struttura Chiara:** Organizzazione logica dei file di lingua
- **Gestione Lineare:** Processo semplice per aggiungere nuove lingue

#### 🏛️ Struttura delle Classi Base

##### **BaseModel (Modulo Lang)**
```php
<?php

declare(strict_types=1);

namespace Modules\Lang\Models;

use Modules\Xot\Models\XotBaseModel;
```


<a id="cms-link-c5b24bc2a2"></a>

## Topic cms-link

Fonte `wiki/topics/cms-link.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic cms-link"
type: digest
status: active
qmd: "digest ceiling 100 cms-link"
~~~

</details>

Sintesi automatica di 3 documenti (chiave `cms-link`).

#### Collegamento al Modulo Cms

_Fonte: `bmad/cms-link.md`_

### Collegamento al Modulo Cms

Questo documento descrive le relazioni e i collegamenti tra il modulo Lang e il modulo Cms per quanto riguarda le traduzioni e l'internazionalizzazione.

#### Traduzioni nei Componenti Filament

Il modulo Lang fornisce il sistema di traduzione utilizzato dal modulo Cms nei suoi componenti Filament. È fondamentale seguire le [regole per le traduzioni in Filament](../filament-translations-2.md) quando si lavora con i componenti nel modulo Cms.

#### Convenzioni di Namespace e Struttura

Il modulo Cms segue specifiche convenzioni di namespace documentate in [Convenzioni Namespace Filament](../../../Cms/docs/convenzioni-namespace-filament-2.md) che si integrano con il sistema di traduzioni di questo modulo.
Il modulo Cms segue specifiche convenzioni di namespace documentate in [Convenzioni Namespace Filament](../../../Cms/docs/convenzioni-namespace-filament-2.md) che si integrano con il sistema di traduzioni di questo modulo.
Il modulo Cms segue specifiche convenzioni di namespace documentate in [Convenzioni Namespace Filament](../../../Cms/docs/convenzioni-namespace-filament-2.md) che si integrano con il sistema di traduzioni di questo modulo.

#### Punti di Integrazione

- **LangServiceProvider**: Gestisce automaticamente le etichette dei componenti Filament nel modulo Cms
- **File di traduzione**: I file di traduzione in `Modules/Cms/lang/<lingua>/` seguono la struttura definita da questo modulo
- **AutoLabelAction**: Applicata automaticamente ai compon

#### Collegamento al Modulo Cms

_Fonte: `cms-link.md`_

### Collegamento al Modulo Cms

Questo documento descrive le relazioni e i collegamenti tra il modulo Lang e il modulo Cms per quanto riguarda le traduzioni e l'internazionalizzazione.

#### Traduzioni nei Componenti Filament

Il modulo Lang fornisce il sistema di traduzione utilizzato dal modulo Cms nei suoi componenti Filament. È fondamentale seguire le [regole per le traduzioni in Filament](../reference/raccolta-interfaccia.md#filament-translations-75ae805fd0) quando si lavora con i componenti nel modulo Cms.

#### Convenzioni di Namespace e Struttura

Il modulo Cms segue specifiche convenzioni di namespace documentate in [Convenzioni Namespace Filament](../../Cms/docs/convenzioni-namespace-filament-2.md) che si integrano con il sistema di traduzioni di questo modulo.
Il modulo Cms segue specifiche convenzioni di namespace documentate in [Convenzioni Namespace Filament](../../Cms/docs/convenzioni-namespace-filament-2.md) che si integrano con il sistema di traduzioni di questo modulo.
Il modulo Cms segue specifiche convenzioni di namespace documentate in [Convenzioni Namespace Filament](../../Cms/docs/convenzioni-namespace-filament-2.md) che si integrano con il sistema di traduzioni di questo modulo.

#### Punti di Integrazione

- **LangServiceProvider**: Gestisce automaticamente le etichette dei componenti Filament nel modulo Cms
- **File di traduzione**: I file di traduzione in `Modules/Cms/lang/<lingua>/` seguono la struttura definita da questo modulo
- **AutoLabelAction**: Applicata automaticamente ai componenti Filamen

#### Collegamento al Modulo Cms

_Fonte: `wiki/reference/cms-link.md`_

### Collegamento al Modulo Cms

Questo documento descrive le relazioni e i collegamenti tra il modulo Lang e il modulo Cms per quanto riguarda le traduzioni e l'internazionalizzazione.

#### Traduzioni nei Componenti Filament

Il modulo Lang fornisce il sistema di traduzione utilizzato dal modulo Cms nei suoi componenti Filament. È fondamentale seguire le [regole per le traduzioni in Filament](../../filament-translations-2.md) quando si lavora con i componenti nel modulo Cms.

#### Convenzioni di Namespace e Struttura

Il modulo Cms segue specifiche convenzioni di namespace documentate in [Convenzioni Namespace Filament](../../../../Cms/docs/convenzioni-namespace-filament-2.md) che si integrano con il sistema di traduzioni di questo modulo.
Il modulo Cms segue specifiche convenzioni di namespace documentate in [Convenzioni Namespace Filament](../../../../Cms/docs/convenzioni-namespace-filament-2.md) che si integrano con il sistema di traduzioni di questo modulo.
Il modulo Cms segue specifiche convenzioni di namespace documentate in [Convenzioni Namespace Filament](../../../../Cms/docs/convenzioni-namespace-filament-2.md) che si integrano con il sistema di traduzioni di questo modulo.

#### Punti di Integrazione

- **LangServiceProvider**: Gestisce automaticamente le etichette dei componenti Filament nel modulo Cms
- **File di traduzione**: I file di traduzione in `Modules/Cms/lang/<lingua>/` seguono la struttura definita da questo modulo
- **AutoLabelAction**: Applicata automaticamen


<a id="docs-naming-cb23b72199"></a>

## Topic docs-naming

Fonte `wiki/topics/docs-naming.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic docs-naming"
type: digest
status: active
qmd: "digest ceiling 100 docs-naming"
~~~

</details>

Sintesi automatica di 5 documenti (chiave `docs-naming`).

#### Correzione Convenzione Naming Cartelle Docs - Gennaio 2025

_Fonte: `docs-naming-convention-fix-duplicate.md`_

title: "Correzione Convenzione Naming Cartelle Docs - Gennaio 2025"
module: "Lang"
type: concept
tags: [phpstan, level10, fixes, 1]
created: 2026-07-14
updated: 2026-07-14
qmd: "phpstan level10 fixes 1"
related:
  - "./italian-text-refined-audit-report.md"
---
### Correzione Convenzione Naming Cartelle Docs - Gennaio 2025

#### Data Aggiornamento
2025-01-27

#### Problema Identificato
Le cartelle `docs` contenevano file e sottocartelle con caratteri maiuscoli, violando la convenzione di utilizzare solo caratteri minuscoli (eccetto `readme.md`).

#### Convenzione Applicata
- ✅ Tutti i file devono utilizzare solo caratteri minuscoli
- ✅ Eccetto `readme.md` che può contenere caratteri maiuscoli
- ✅ Tutte le sottocartelle devono utilizzare solo caratteri minuscoli
- ✅ Separatori: trattini (`-`) o underscore (`_`)

#### File Corretti

##### Modulo Xot
- ✅ `naming-conventions.md` → `naming-conventions-uppercase.md`
- ✅ `php-strict-types.md` → `php-strict-types.md`
- ✅ `testing_best_practices.md` → `testing-best-practices-uppercase.md`

#### Correzione Convenzione Naming Cartelle Docs - Gennaio 2025

_Fonte: `docs-naming-convention-fix.md`_

### Correzione Convenzione Naming Cartelle Docs - Gennaio 2025

#### Data Aggiornamento
2025-01-27
[DATE]

#### Problema Identificato
Le cartelle `docs` contenevano file e sottocartelle con caratteri maiuscoli, violando la convenzione di utilizzare solo caratteri minuscoli (eccetto `readme.md`).

#### Convenzione Applicata
- ✅ Tutti i file devono utilizzare solo caratteri minuscoli
- ✅ Eccetto `readme.md` che può contenere caratteri maiuscoli
- ✅ Tutte le sottocartelle devono utilizzare solo caratteri minuscoli
- ✅ Separatori: trattini (`-`) o underscore (`_`)

#### File Corretti

##### Modulo Xot
- ✅ `naming-conventions.md` → `naming-conventions-uppercase.md`
- ✅ `php-strict-types.md` → `php-strict-types.md`
- ✅ `testing_best_practices.md` → `testing-best-practices-uppercase.md`
- ✅ `filament-best-practices-2.md` → `filament-best-practices-uppercase.md`
- ✅ `../../Xot/docs/consolidated/filament/infinite-loop-getstepbyname-fix-2.md` → `../../Xot/docs/consolidated/filament/infinite-loop-getstepbyname-fix-2.md`

##### Modulo Geo
- ✅ `mcp-server-recommended-3.md` → `mcp-server-recommended-uppercase-2.md`
- ✅ `phpstan-fixes.md` → `phpstan-fixes-uppercase.md`

##### Modulo UI
- ✅ `INLINE_DATE_PICKER.md` → `inline-date-picker.md`

#### Convenzioni di Naming per Documentazione

_Fonte: `docs-naming-convention.md`_

### Convenzioni di Naming per Documentazione

#### Data: 2025-01-27
#### Data: 2025-01-27
#### Data: [DATE]
#### Data: [DATE]
#### Data: [DATE]
#### Data: [DATE]
#### Data: 2025-01-27
#### Data: 2025-01-27

#### REGOLA CRITICA: SEMPRE MINUSCOLO IN DOCS

##### Principio Fondamentale
Tutti i file e le cartelle all'interno delle directory `docs/` DEVONO utilizzare **esclusivamente caratteri minuscoli**.

##### Pattern Corretti

###### ✅ CORRETTO - File
- `my-document.md`
- `translation-guide.md`
- `phpstan-fixes.md`
- `git-conflicts-resolution.md`
- `table-layout-enum-usage.md`

###### ✅ CORRETTO - Cartelle
- `examples/`
- `standards/`
- `components/`
- `filament/`

#### Divergenza: `docs-naming-convention-fix-2.md`

_Fonte: `wiki/integrations/_da-riconciliare/docs-naming-convention-fix.divergenza.md`_

### Divergenza: `docs-naming-convention-fix-2.md`

Questo file veniva da `../../../docs-naming-convention-fix-2.md`, cancellato dal working tree senza migrazione. Il modulo ha gia' un file con lo stesso nome, ma con **corpo diverso**:

- versione del modulo: `laravel/Modules/Lang/docs/docs-naming-convention-fix-2.md`
- versione recuperata: `laravel/Modules/Lang/docs/wiki/integrations/_da-riconciliare/docs-naming-convention-fix-2.md`

Vanno confrontate e fuse a mano. Quando la fusione e' fatta, questo file e la nota vanno rimossi.

Vedi [XOT-5.39](../../../stories/5.39.wiki-integrations-ownership.story.md).

#### Correzione Convenzione Naming Cartelle Docs - Gennaio 2025

_Fonte: `wiki/integrations/_da-riconciliare/docs-naming-convention-fix.md`_

### Correzione Convenzione Naming Cartelle Docs - Gennaio 2025

#### Data Aggiornamento
2025-01-27

#### Problema Identificato
Le cartelle `docs` contenevano file e sottocartelle con caratteri maiuscoli, violando la convenzione di utilizzare solo caratteri minuscoli (eccetto `readme.md`).

#### Convenzione Applicata
- ✅ Tutti i file devono utilizzare solo caratteri minuscoli
- ✅ Eccetto `readme.md` che può contenere caratteri maiuscoli
- ✅ Tutte le sottocartelle devono utilizzare solo caratteri minuscoli
- ✅ Separatori: trattini (`-`) o underscore (`_`)

#### File Corretti

##### Modulo Xot
- ✅ `naming-conventions.md` → `naming-conventions-uppercase.md`
- ✅ `php-strict-types.md` → `php-strict-types.md`
- ✅ `testing_best_practices.md` → `testing-best-practices-uppercase.md`
- ✅ `filament-best-practices-2.md` → `filament-best-practices-uppercase.md`
- ✅ `../../../../../Xot/docs/consolidated/filament/infinite-loop-getstepbyname-fix-2.md` → `../../../../../Xot/docs/consolidated/filament/infinite-loop-getstepbyname-fix-2.md`

##### Modulo Geo
- ✅ `mcp_server_recommended.md` → `mcp_server_recommended.md`

- ✅ `mcp_server_recommended.md` → `mcp_server_recommended.md`
- ✅ `phpstan-fixes.md` → `phpstan-fixes-uppercase.md`

##### Modulo UI


<a id="documentation-link-d1741523c4"></a>

## Topic documentation-link

Fonte `wiki/topics/documentation-link.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic documentation-link"
type: digest
status: active
qmd: "digest ceiling 100 documentation-link"
~~~

</details>

Sintesi automatica di 3 documenti (chiave `documentation-link`).

#### Convenzioni per i Link nella Documentazione

_Fonte: `best-practices/documentation-link-conventions.md`_

### Convenzioni per i Link nella Documentazione

#### Regole Fondamentali per i Link Markdown

##### 1. Utilizzare Sempre Percorsi Relativi

I collegamenti nei file di documentazione devono **sempre** utilizzare percorsi relativi, mai percorsi assoluti.

✅ **CORRETTO**:
```markdown
[Regole Generali](../../Xot/docs/translations.md)
[Best Practices](../reference/raccolta-conoscenza-parte-c.md#translation-keys-best-practices-beb0767b93)
[Regole Generali](../../xot/docs/translations.md)
[Best Practices](../reference/raccolta-conoscenza-parte-c.md#translation-keys-best-practices-beb0767b93)
```

❌ **ERRATO**:
```markdown
[Regole Generali](Modules/Xot/docs/translations.md)
[Best Practices](Modules/Lang/docs/TRANSLATION_KEYS_BEST_PRACTICES.md)
[Regole Generali](modules/xot/docs/translations.md)
[Best Practices](../reference/raccolta-conoscenza-parte-c.md#translation-keys-best-practices-beb0767b93)
```

##### 2. Navigazione Tra Cartelle

Per navigare nella struttura delle cartelle, utilizzare:
- `../` per salire di un livello
- `../../` per salire di due livelli
- E così via...

#### Convenzioni per i Link nella Documentazione

_Fonte: `documentation-link-conventions.md`_

### Convenzioni per i Link nella Documentazione

#### Collegamenti correlati
- [Composer merge plugin](../topics/composer-merge-plugin.md)

#### Regole Fondamentali per i Link Markdown

##### 1. Utilizzare Sempre Percorsi Relativi

I collegamenti nei file di documentazione devono **sempre** utilizzare percorsi relativi, mai percorsi assoluti.

✅ **CORRETTO**:
```markdown
[Regole Generali](../../Xot/project_docs/translations.md)
[Best Practices](../TRANSLATION_KEYS_BEST_PRACTICES.md)
[Regole Generali](../../Xot/project_docs/translations.md)
[Best Practices](../TRANSLATION_KEYS_BEST_PRACTICES.md)
[Regole Generali](../../Xot/project_docs/translations.md)
[Best Practices](../TRANSLATION_KEYS_BEST_PRACTICES.md)
```

❌ **ERRATO**:
```markdown
[Regole Generali](Modules/Xot/project_docs/translations.md)
[Best Practices](Modules/Lang/project_docs/TRANSLATION_KEYS_BEST_PRACTICES.md)
[Regole Generali](Modules/Xot/project_docs/translations.md)
[Best Practices](Modules/Lang/project_docs/TRANSLATION_KEYS_BEST_PRACTICES.md)
[Regole Generali](Modules/Xot/project_docs/translations.md)
[Best Practices](Modules/Lang/project_docs/TRANSLATION_KEYS_BEST_PRACTICES.md)
```

#### Convenzioni per i Link nella Documentazione

_Fonte: `wiki/integrations/_da-riconciliare/documentation-link-conventions.md`_

### Convenzioni per i Link nella Documentazione

#### Collegamenti correlati
- [Composer merge plugin](../topics/composer-merge-plugin.md)

#### Regole Fondamentali per i Link Markdown

##### 1. Utilizzare Sempre Percorsi Relativi

I collegamenti nei file di documentazione devono **sempre** utilizzare percorsi relativi, mai percorsi assoluti.

✅ **CORRETTO**:
```markdown
[Regole Generali](../../Xot/project_docs/translations.md)
[Best Practices](../TRANSLATION_KEYS_BEST_PRACTICES.md)
[Regole Generali](../../Xot/project_docs/translations.md)
[Best Practices](../TRANSLATION_KEYS_BEST_PRACTICES.md)
[Regole Generali](../../Xot/project_docs/translations.md)
[Best Practices](../TRANSLATION_KEYS_BEST_PRACTICES.md)
---
```

❌ **ERRATO**:
```markdown
[Regole Generali](Modules/Xot/project_docs/translations.md)
[Best Practices](Modules/Lang/project_docs/TRANSLATION_KEYS_BEST_PRACTICES.md)
[Regole Generali](Modules/Xot/project_docs/translations.md)
[Best Practices](Modules/Lang/project_docs/TRANSLATION_KEYS_BEST_PRACTICES.md)
[Regole Generali](Modules/Xot/project_docs/translations.md)
[Best Practices](Modules/Lang/project_docs/TRANSLATION_KEYS_BEST_PRACTICES.md)
```


<a id="index-eb31e6d9e2"></a>

## Topic index

Fonte `wiki/topics/index.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic index"
type: digest
status: active
qmd: "digest ceiling 100 index"
~~~

</details>

Sintesi automatica di 19 documenti (chiave `index`).

#### Lang — indice BMAD

_Fonte: `bmad/index.md`_

### Lang — indice BMAD

#### Canonico

- [Entry point audit 2026-11-16](#00-index-0bef96c0ba): [purpose](#purpose-cb867c86a2), [architecture](#architecture-0d2bbe31a6), [decision-log](../topics/decision-log.md), [epics](../topics/epics.md), [brainstorming](../topics/brainstorming.md), [audit](../topics/audit.md), [piano](prodotto-e-roadmap.md#piano-miglioramento-de30e1ee26), [story](../topics/stories/0031-module-bmad-audit.story.md)
- [README BMAD](#readme-a395b6e490)
- [Architettura](../topics/architecture/)
- [Brainstorming](../topics/brainstorming/)
- [Epiche](../topics/epics/)
- [Stories](../topics/stories/)
- [Wiki del modulo](../wiki/)

#### Legacy da consultare, non da estendere

- [Integration](../integration/)
- [Integration storiche](../reference/raccolta-conoscenza-parte-c.md)
- [Raw/import](../raw/)
- [Roadmap](../roadmap/)
- [Chat](../chat/)
- [Traduzioni archiviate](../translations/archive/)
- [Traduzioni legacy](../translations/legacy/)

La documentazione nuova va in `docs/bmad/`; i duplicati con underscore, maiuscole o suffissi restano referenziati finché una story ne decide la migrazione.

#### Lang Module Wiki Index

_Fonte: `llm-wiki/index.md`_

### Lang Module Wiki Index

> **Module**: Lang
> **Purpose**: Module-specific knowledge catalog
> **Created**: 2026-04-15

---

#### Concepts

_No concept pages created yet_

#### Entities

_No entity pages created yet_

#### Sources

_No source summaries created yet_

#### Patterns

_No pattern pages created yet_

#### Decisions

_No architecture decision records yet_

#### Troubleshooting

#### Lang Module - Roadmap

_Fonte: `roadmap/index.md`_

### Lang Module - Roadmap

> Gestione linguistica: traduzioni, multilingue, AI content generation.

#### Indice

- [Visione](../topics/vision.md)
- [Fasi di sviluppo](../topics/phases.md)
- [Checklist qualità](../topics/quality.md)

#### Metriche rapide

| Metrica | Valore |
|---------|--------|
| PHPStan Level 10 | ✅ |
| Hardcoded strings | Da eliminare |

#### Collegamenti

- [00-index modulo](#00-index-f489bcc7b9)

#### Lang Module Wiki

_Fonte: `wiki/INDEX.md`_

- "https://github.com/laraxot/base_fixcity_fila5/issues/272"
discussions:
  - "https://github.com/laraxot/base_fixcity_fila5/discussions/273"
related:
  - ../../../../docs/wiki/concepts/hackernoon-ai-coding-tips-fixcity-map.md
  - ../../../../docs/wiki/bmad/architecture.md
  - ../../../../docs/wiki/rules/wiki-markdown-frontmatter-mandatory.md
  - ../../docs/wiki/concepts/ai-harness-module-discipline.md
---

### Lang Module Wiki
#### AI / second brain

- [hackernoon-ai-coding-tips-progetto corrente-map](../../../../docs/wiki/concepts/hackernoon-ai-coding-tips-progetto corrente-map.md)
---
- [hackernoon-ai-coding-tips-fixcity-map](../../../../docs/wiki/concepts/hackernoon-ai-coding-tips-fixcity-map.md)
- [bmad/architecture](../../../../docs/wiki/bmad/architecture.md)
- [frontmatter + GitHub](../../../../docs/wiki/rules/wiki-markdown-frontmatter-mandatory.md)
- [ai-harness-module-discipline](../../docs/wiki/concepts/ai-harness-module-discipline.md)
- [second-brain-local-discipline](../reference/raccolta-conoscenza-parte-a.md#second-brain-local-discipline-3dfc91984d) → canon Xot

#### Indices

- [Rules](../topics/rules/INDEX.md)
- [Skills](../topics/skills/INDEX.md)
- [Commands](../topics/commands/INDEX.md)
- [Memories](../topics/memories/INDEX.md)
- [Concepts](../topics/concepts/INDEX.md)

#### Lang Module - commands Index

_Fonte: `wiki/commands/INDEX.md`_

### Lang Module - commands Index

#### Purpose
Index for Lang module commands.

#### On-Demand Loading

```bash
qmd search "Lang commands" --limit 5
```

#### See Also
- [Root Trigger Map](../../../../../docs/wiki/rules/00-TRIGGER_MAP.md)
- [Root Wiki](../)

---
title: "INDEX"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "INDEX"
issues: []
discussions: []
*Updated: 2026-05-11*

#### Lang Module - commands Index

_Fonte: `wiki/commands/index.md`_

### Lang Module - commands Index

#### Purpose
Index for Lang module commands.

#### On-Demand Loading

```bash
qmd search "Lang commands" --limit 5
```

#### See Also
- [Root Trigger Map](../../../../../docs/wiki/rules/00-TRIGGER_MAP.md)
- [Root Wiki](../)

---
title: "index"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "index"
issues: []
discussions: []
*Updated: 2026-05-11*

#### Contenuto fuso (origine: INDEX)

---

#### Lang Module - concepts Index

_Fonte: `wiki/concepts/INDEX.md`_

### Lang Module - concepts Index

#### Purpose
Index for Lang module concepts.

#### On-Demand Loading

```bash
qmd search "Lang concepts" --limit 5
```

#### See Also
- [Root Trigger Map](../../../../../docs/wiki/rules/00-TRIGGER_MAP.md)
- [Root Wiki](../)

---
title: "INDEX"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "INDEX"
issues: []
discussions: []
*Updated: 2026-05-11*

#### Lang Module - concepts Index

_Fonte: `wiki/concepts/index.md`_

### Lang Module - concepts Index

#### Purpose
Index for Lang module concepts.

#### On-Demand Loading

```bash
qmd search "Lang concepts" --limit 5
```

#### See Also
- [Root Trigger Map](../../../../../docs/wiki/rules/00-TRIGGER_MAP.md)
- [Root Wiki](../)

---
title: "index"

title: "INDEX"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "index"

qmd: "INDEX"
issues: []
discussions: []
*Updated: 2026-05-11*

#### Lang Module Wiki

_Fonte: `wiki/index.md`_

### Lang Module Wiki
#### AI / second brain

- [hackernoon-ai-coding-tips-progetto corrente-map](../../../../docs/wiki/concepts/hackernoon-ai-coding-tips-progetto corrente-map.md)
- [bmad/architecture](../../../../docs/wiki/bmad/architecture.md)
- [frontmatter + GitHub](../../../../docs/wiki/rules/wiki-markdown-frontmatter-mandatory.md)
- [ai-harness-module-discipline](../../docs/wiki/concepts/ai-harness-module-discipline.md)
- [second-brain-local-discipline](../reference/raccolta-conoscenza-parte-a.md#second-brain-local-discipline-3dfc91984d) → canon Xot

#### Indices

- [Rules](../topics/rules/index.md)
- [Skills](../topics/skills/index.md)
- [Commands](../topics/commands/index.md)
- [Memories](../topics/memories/index.md)
- [Concepts](../topics/concepts/index.md)

#### On-Demand Focus

- [translation-key-governance](../reference/raccolta-conoscenza-parte-b-sezione-2.md#translation-key-governance-bd149a4360) — regola canonica su chiavi, path e ownership delle traduzioni
- [translation-factory-auto-increment-id](../reference/raccolta-conoscenza-parte-b-sezione-2.md#translation-factory-auto-increment-id-77057f93d9) — `TranslationFactory` non imposta `id` quando la migration usa `$table->id()`
- [translation-key-audit](../topics/skills/translation-key-audit.md) — skill operativa per audit rapido tra modulo, tema e Filament
- [laravel12-lang-path-rule](../reference/raccolta-conoscenza-parte-a.md#laravel12-lang-path-rule-fc6a31d3bd) — promemoria locale sul path `lang/`

#### On-Demand Workflow

```bash
qmd search "Lang <topic>" --limit 5

## lang — integrations

_Fonte: `wiki/integrations/_da-riconciliare/INDEX.md`_

# lang — integrations

Documentation for `lang` module categorized as **integrations**.

## Files

- [`00-INDEX.md`](./00-index.md)
- [`00-index.md`](./00-index.md)
- [`INDEX.md`](./index.md)
- [`LOCALE_MANAGEMENT.md`](./LOCALE_MANAGEMENT.md)
- [`MCAMARA_IMPLEMENTATION_GUIDE.md`](./MCAMARA_IMPLEMENTATION_GUIDE.md)
- [`METODI_DUPLICATI_ANALISI.md`](./METODI_DUPLICATI_ANALISI.md)
- [`MIGRATIONS.md`](./MIGRATIONS.md)
- [`ON-DEMAND-PATTERN.md`](./ON-DEMAND-PATTERN.md)
- [`PERFORMANCE-OPTIMIZATION.md`](./PERFORMANCE-OPTIMIZATION.md)
- [`PHPSTAN-FIXES.md`](./PHPSTAN-FIXES.md)
- [`PHPSTAN_L10.md`](./PHPSTAN_L10.md)
- [`PHPSTAN_STATUS.md`](./PHPSTAN_STATUS.md)
- [`PRODUCT_LAUNCH_PLAN.md`](./PRODUCT_LAUNCH_PLAN.md)
- [`PRODUCT_STRATEGY.md`](./PRODUCT_STRATEGY.md)
- [`PROJECT-STRUCTURE.md`](./PROJECT-STRUCTURE.md)
- [`QMD-SETUP.md`](../../qmd-setup.md)
- [`QUICK_REFERENCE.md`](./QUICK_REFERENCE.md)
- [`REDUNDANCY_ANALYSIS.md`](./REDUNDANCY_ANALYSIS.md)
- [`SPRINT_PLANNING.md`](./SPRINT_PLANNING.md)
- [`TRANSLATION_PROCESS.md`](./TRANSLATION_PROCESS.md)
- [`TRANSLATION_STRATEGIES.md`](./TRANSLATION_STRATEGIES.md)
- [`USER_RESEARCH.md`](./USER_RESEARCH.md)
- [`advanced-language-switching.md`](./advanced-language-switching.md)

## lang — integrations

_Fonte: `wiki/integrations/_da-riconciliare/index.md`_

# lang — integrations

Documentation for `lang` module categorized as **integrations**.

## Files

- [`00-index.md`](./00-index.md)
- [`00-index.md`](./00-index.md)
- [`index.md`](./index.md)
- [`LOCALE_MANAGEMENT.md`](../reference/raccolta-funzionalita-parte-a.md#locale-management-07e6c8320e)
- [`MCAMARA_IMPLEMENTATION_GUIDE.md`](../../mcamara_implementation_guide.md)
- [`metodi_duplicati_analisi.md`](../../metodi_duplicati_analisi.md)
- [`migrations-3.md`](../../../migrations-3.md)
- [`on-demand-pattern.md`](./on-demand-pattern.md)
- [`performance-optimization.md`](./performance-optimization.md)
- [`phpstan-fixes-2.md`](phpstan-fixes-2.md)
- [`phpstan-l10-2.md`](../phpstan-l10-2.md)
- [`phpstan-status-2.md`](../phpstan-status-2.md)
- [`product-launch-plan.md`](../../product-launch-plan.md)
- [`product-strategy.md`](../../product-strategy.md)
- [`project-structure.md`](./project-structure.md)
- [`qmd-setup-3.md`](../../../qmd-setup-3.md)
- [`QUICK_REFERENCE.md`](../../quick_reference.md)
- [`redundancy_analysis.md`](./redundancy_analysis.md)
- [`sprint-planning.md`](../../sprint-planning.md)
- [`TRANSLATION_PROCESS.md`](../reference/raccolta-funzionalita-parte-b.md#translation-process-d768ca5c7f)
- [`TRANSLATION_STRATEGIES.md`](../reference/raccolta-funzionalita-parte-c.md#translation-strategies-0de8a85b89)
- [`user-research.md`](../../user-research.md)
- [`advanced-language-switching.md`](./advanced-language-switching.md)

## Lang Module - memories Index

_Fonte: `wiki/memories/INDEX.md`_

# Lang Module - memories Index

## Purpose
Index for Lang module memories.

## On-Demand Loading

```bash
qmd search "Lang memories" --limit 5
```

#### See Also
- [Root Trigger Map](../../../../../docs/wiki/rules/00-TRIGGER_MAP.md)
- [Root Wiki](../)

---
title: "INDEX"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "INDEX"
issues: []
discussions: []
*Updated: 2026-05-11*

#### Lang Module - memories Index

_Fonte: `wiki/memories/index.md`_

### Lang Module - memories Index

#### Purpose
Index for Lang module memories.

#### On-Demand Loading

```bash
qmd search "Lang memories" --limit 5
```

#### See Also
- [Root Trigger Map](../../../../../docs/wiki/rules/00-TRIGGER_MAP.md)
- [Root Wiki](../)

---
title: "index"

title: "INDEX"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "index"

qmd: "INDEX"
issues: []
discussions: []
*Updated: 2026-05-11*

#### lang — product

_Fonte: `wiki/product/_da-riconciliare/INDEX.md`_

### lang — product

Documentation for `lang` module categorized as **product**.

#### Files

- [`INDEX.md`](#index-eb31e6d9e2)
- [`product-strategy.md`](../reference/raccolta-funzionalita-parte-b.md#product-strategy-cf7b020e8f)
- [`strategy.md`](../topics/strategy.md)

---
*Generated by Phase 2e wiki consolidation*

#### lang — product

_Fonte: `wiki/product/_da-riconciliare/index.md`_

### lang — product

Documentation for `lang` module categorized as **product**.

#### Files

- [`index-3.md`](#index-eb31e6d9e2)

- [`index.md`](#index-eb31e6d9e2)
- [`product-strategy.md`](../reference/raccolta-funzionalita-parte-b.md#product-strategy-cf7b020e8f)
- [`strategy.md`](../topics/strategy.md)

---
*Generated by Phase 2e wiki consolidation*

#### Rules — Lang Module Wiki

_Fonte: `wiki/rules/INDEX.md`_

### Rules — Lang Module Wiki

> Regole ricorrenti del modulo Lang. Load on-demand.

#### Available Rules
- [context-overflow-prevention](../../../../../docs/wiki/rules/context-overflow-prevention.md) — prevenzione 262K token overflow; file vietati; tool output compression

- [translation-key-governance](../reference/raccolta-conoscenza-parte-b-sezione-2.md#translation-key-governance-bd149a4360) — ownership delle chiavi, struttura semantica e divieto di `->label()`/stringhe inline
- [translation-factory-auto-increment-id](../reference/raccolta-conoscenza-parte-b-sezione-2.md#translation-factory-auto-increment-id-77057f93d9) — factory Lang: non impostare `id` manuale su colonne auto-increment
- [laravel12-lang-path-rule](../reference/raccolta-conoscenza-parte-a.md#laravel12-lang-path-rule-fc6a31d3bd) — il path canonico resta `lang/` e non `resources/lang/`
- [schema-conventions](../../../../../docs/wiki/rules/schema-conventions.md) — convenzioni globali per label e traduzioni gestite da `LangServiceProvider`
- [filament-rules-summary](../../../../../docs/wiki/rules/filament-rules-summary.md) — guardrail Filament che impattano anche il modulo Lang

#### Usage

```bash
qmd search "Lang module rule translation key" --limit 5
```

---

**Upstream:** [Root Trigger Map](../../../../../docs/wiki/rules/00-TRIGGER_MAP.md)

#### Rules — Lang Module Wiki

_Fonte: `wiki/rules/index.md`_

### Rules — Lang Module Wiki

> Regole ricorrenti del modulo Lang. Load on-demand.

#### Available Rules
- [context-overflow-prevention](../../../../../docs/wiki/rules/context-overflow-prevention.md) — prevenzione 262K token overflow; file vietati; tool output compression

- [translation-key-governance](../reference/raccolta-conoscenza-parte-b-sezione-2.md#translation-key-governance-bd149a4360) — ownership delle chiavi, struttura semantica e divieto di `->label()`/stringhe inline
- [translation-factory-auto-increment-id](../reference/raccolta-conoscenza-parte-b-sezione-2.md#translation-factory-auto-increment-id-77057f93d9) — factory Lang: non impostare `id` manuale su colonne auto-increment
- [laravel12-lang-path-rule](../reference/raccolta-conoscenza-parte-a.md#laravel12-lang-path-rule-fc6a31d3bd) — il path canonico resta `lang/` e non `resources/lang/`
- [schema-conventions](../../../../Notify/docs/schema-conventions-2.md) — convenzioni globali per label e traduzioni gestite da `LangServiceProvider`
- [filament-rules-summary](../../../../../docs/wiki/rules/filament-rules-summary.md) — guardrail Filament che impattano anche il modulo Lang

#### Usage

```bash
qmd search "Lang module rule translation key" --limit 5
```

---

**Upstream:** [Root Trigger Map](../../../../../docs/wiki/rules/00-TRIGGER_MAP.md)

#### Skills — Lang Module Wiki

_Fonte: `wiki/skills/INDEX.md`_

### Skills — Lang Module Wiki

> Skill operative del modulo Lang. Load on-demand.

#### Available Skills

- [translation-key-audit](../topics/translation-key-audit.md) — audit di chiavi, path e ownership delle traduzioni modulo/tema/Filament

#### Usage

```bash
qmd search "Lang module skill translation audit" --limit 5
```

---

**Upstream:** [Root Trigger Map](../../../../../docs/wiki/rules/00-TRIGGER_MAP.md)

#### Topic index

_Fonte: `wiki/topics/index.md`_

### Topic index

Sintesi automatica di 3 documenti (chiave `index`).

#### Html2Pdf — index

_Fonte: `html2pdf/index.md`_

### Html2Pdf — index

Stub **DRY**. Documentazione canonica nel modulo **Media** (issue [#124](https://github.com/provtv/base_ptv_fila5_mono/issues/124)).

→ [index.md](../../../Media/docs/html2pdf/index.md)

#### 📚 **Indice Documentazione Modulo Lang - Laraxot**

_Fonte: `legacy/historical/index.md`_

### 📚 **Indice Documentazione Modulo Lang - Laraxot**

#### 🎯 **Panoramica**

Questo indice fornisce una mappa completa della documentazione del modulo Lang, organizzata per argomenti e livelli di competenza. Segue i principi **DRY**, **KISS**, **SOLID**, **Robust** e **Laraxot**.

---

#### 🚀 **Inizio Rapido**

##### **Per Sviluppatori**


<a id="italian-text-172728c72b"></a>

## Topic italian-text

Fonte `wiki/topics/italian-text.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic italian-text"
type: digest
status: active
qmd: "digest ceiling 100 italian-text"
~~~

</details>

Sintesi automatica di 4 documenti (chiave `italian-text`).

#### Italian Text in Non-Italian Translation Files - Audit Report

_Fonte: `italian-text-audit-report.md`_

### Italian Text in Non-Italian Translation Files - Audit Report

**Data**: 2025-08-08 11:19:40
**Data**: 2025-08-08 11:19:40

#### Problemi Identificati

##### File: `auth.php` (English)

**Path completo**: `resources/lang/en/auth.php`

- **Linea 8**: Pattern italiano `email` trovato
  ```php
  'email' => 'Email',
  ```

- **Linea 20**: Pattern italiano `email` trovato
  ```php
  'email' => 'Email',
  ```

- **Linea 43**: Pattern italiano `email` trovato
  ```php
  'email' => 'Email',
  ```

- **Linea 49**: Pattern italiano `email` trovato
  ```php
  'email' => 'Email',
  ```

#### Refined Italian Text Audit Report

_Fonte: `italian-text-refined-audit-report.md`_

### Refined Italian Text Audit Report

**Data**: 2025-08-08 11:20:44
**Data**: 2025-08-08 11:20:44
**Scope**: Identificazione di VERI testi italiani in file non italiani (escludendo falsi positivi)

#### ✅ Risultato Audit

**Nessun testo italiano reale trovato nei file di traduzione non italiani!**

Tutti i file di traduzione sono conformi e non contengono testi italiani residui.

#### Riepilogo

- **File con problemi reali**: 0
- **Problemi reali totali**: 0

#### Metodologia

Questo audit esclude falsi positivi come:
- Termini internazionali: `email`, `password`, `admin`, `login`, ecc.
- Termini tecnici comuni in più lingue
- Nomi di proprietà o chiavi tecniche

Si concentra su:
- Frasi chiaramente italiane
- Articoli e preposizioni italiane
- Verbi coniugati in italiano
- Caratteri accentati italiani
- Sostantivi tipicamente italiani

#### Refined Italian Text Audit Report

_Fonte: `italian-text-refined.md`_

### Refined Italian Text Audit Report

**Scope**: Identificazione di VERI testi italiani in file non italiani (escludendo falsi positivi)

#### ✅ Risultato Audit

**Nessun testo italiano reale trovato nei file di traduzione non italiani!**

Tutti i file di traduzione sono conformi e non contengono testi italiani residui.

#### Riepilogo

- **File con problemi reali**: 0
- **Problemi reali totali**: 0

#### Metodologia

Questo audit esclude falsi positivi come:
- Termini internazionali: `email`, `password`, `admin`, `login`, ecc.
- Termini tecnici comuni in più lingue
- Nomi di proprietà o chiavi tecniche

Si concentra su:
- Frasi chiaramente italiane
- Articoli e preposizioni italiane
- Verbi coniugati in italiano
- Caratteri accentati italiani
- Sostantivi tipicamente italiani

#### Regola Applicata

#### Italian Text in Non-Italian Translation Files - Audit Report

_Fonte: `italian-text.md`_

### Italian Text in Non-Italian Translation Files - Audit Report

#### Problemi Identificati

##### File: `auth.php` (English)

**Path completo**: `resources/lang/en/auth.php`

- **Linea 8**: Pattern italiano `email` trovato
  ```php
  'email' => 'Email',
  ```

- **Linea 20**: Pattern italiano `email` trovato
  ```php
  'email' => 'Email',
  ```

- **Linea 43**: Pattern italiano `email` trovato
  ```php
  'email' => 'Email',
  ```

- **Linea 49**: Pattern italiano `email` trovato
  ```php
  'email' => 'Email',
  ```

- **Linea 9**: Pattern italiano `password` trovato


<a id="links-2bd7abfad0"></a>

## Topic links

Fonte `wiki/topics/links.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic links"
type: digest
status: active
qmd: "digest ceiling 100 links"
~~~

</details>

Sintesi automatica di 6 documenti (chiave `links`).

#### links

_Fonte: `.github/links.md`_

https://gist.github.com/milon/5173255b58564a0e50548cfbe879181e

#### links

_Fonte: `_integration/links.md`_

### links

<!-- Contenuto migrato da _docs/links.txt -->

///---
https://freek.dev/593-a-laravel-package-to-store-language-lines-in-the-database
https://github.com/spatie/laravel-translation-loader
//----

https://github.com/statikbe/laravel-filament-chained-translation-manager

-----------------

https://github.com/barryvdh/laravel-translation-manager

---

https://github.com/tanmuhittin/laravel-google-translate

----

https://github.com/Astrotomic/laravel-translatable

https://github.com/dimsav/laravel-translatable#step-1-install-package

#### Links — risorse esterne

_Fonte: `github/github-temp/links.md`_

### Links — risorse esterne

> Fonti raccolte durante lo studio dell'argomento. Una fonte vale quando la si
> collega a un punto del codice: leggila, poi trova dove è già applicata.

#### Riferimenti

- <https://gist.github.com/milon/5173255b58564a0e50548cfbe879181e>

#### links

_Fonte: `github/links.md`_

https://gist.github.com/milon/5173255b58564a0e50548cfbe879181e

#### Gestione delle Traduzioni in Laravel

_Fonte: `links.md`_

### Gestione delle Traduzioni in Laravel

#### Pacchetti Raccomandati

##### Gestione Base delle Traduzioni
- [spatie/laravel-translation-loader](https://github.com/spatie/laravel-translation-loader)
  > Pacchetto avanzato per la gestione delle traduzioni che permette di memorizzare le stringhe nel database. Ottimo per progetti che richiedono gestione dinamica delle traduzioni.

- [barryvdh/laravel-translation-manager](https://github.com/barryvdh/laravel-translation-manager)
  > Interfaccia web per gestire le traduzioni. Ideale per team che necessitano di un'interfaccia user-friendly per gestire le stringhe di traduzione.

##### Traduzioni Automatiche
- [tanmuhittin/laravel-google-translate](https://github.com/tanmuhittin/laravel-google-translate)
  > Integrazione con Google Translate per traduzioni automatiche. Utile per progetti che necessitano di traduzioni rapide e automatizzate.

##### Gestione Modelli Multilingua
- [Astrotomic/laravel-translatable](https://github.com/Astrotomic/laravel-translatable)
  > Soluzione moderna per gestire modelli multilingua. Offre un'API pulita e funzionalità avanzate per la gestione dei contenuti tradotti.

##### Gestione UI Multilingua
- [statikbe/laravel-filament-chained-translation-manager](https://github.com/statikbe/laravel-filament-chained-translation-manager)
  > Manager delle traduzioni integrato con Filament. Perfetto per progetti che utilizzano Filament come pannello amministrativo.

#### Risorse di Apprendimento

##### Tutorial e Guide
- [Larave

#### links

_Fonte: `wiki/_integration/links.md`_

### links

<!-- Contenuto migrato da _docs/links.txt -->

///---
https://freek.dev/593-a-laravel-package-to-store-language-lines-in-the-database
https://github.com/spatie/laravel-translation-loader
//----

https://github.com/statikbe/laravel-filament-chained-translation-manager

-----------------

https://github.com/barryvdh/laravel-translation-manager

---

https://github.com/tanmuhittin/laravel-google-translate

----

https://github.com/Astrotomic/laravel-translatable

https://github.com/dimsav/laravel-translatable#step-1-install-package

#### Fonti fuse (2026-10-05, agente-2 docs-merge)

Da `links01.md` (fuso qui):

https://github.com/JoggApp/laravel-google-translate


<a id="localizing-dates-7039e53912"></a>

## Topic localizing-dates

Fonte `wiki/topics/localizing-dates.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic localizing-dates"
type: digest
status: active
qmd: "digest ceiling 100 localizing-dates"
~~~

</details>

Sintesi automatica di 3 documenti (chiave `localizing-dates`).

#### Localizzazione di Date e Valute

_Fonte: `localizing-dates-and-currencies.md`_

### Localizzazione di Date e Valute

#### Introduzione

La localizzazione di date e valute è un aspetto cruciale per un'applicazione multilingue come `<nome progetto>`. Tradurre manualmente mesi, giorni e simboli di valuta per ogni lingua sarebbe un lavoro enorme. Fortunatamente, Laravel e PHP offrono strumenti potenti come Carbon per le date e `NumberFormatter` per le valute, che gestiscono automaticamente la formattazione in base alla lingua. Questa documentazione, basata sul corso di Laravel Daily, esplora come implementare queste funzionalità nel progetto `<nome progetto>`.

#### Localizzazione di Date con Carbon

Carbon, la libreria di gestione delle date integrata in Laravel, rende la localizzazione delle date estremamente semplice. È sufficiente impostare il locale di Carbon in base alla lingua corrente dell'applicazione.

**Configurazione in `AppServiceProvider`**:
```php
use Carbon\Carbon;

class AppServiceProvider extends ServiceProvider
{
    public function boot()
    {
        // ...
        Carbon::setLocale(app()->getLocale());
        // ...
    }
}
```

Con questa configurazione, Carbon formatterà automaticamente le date in base al locale corrente. Ad esempio, in una vista Blade:
```blade
{{ now()->isoFormat('dddd, D MMMM YYYY') }}
```

#### Divergenza: `localizing_dates_and_currencies.md`

_Fonte: `wiki/integrations/_da-riconciliare/localizing-dates-and-currencies.divergenza.md`_

### Divergenza: `localizing_dates_and_currencies.md`

Questo file veniva da `docs/wiki/integrations/modules/lang/localizing_dates_and_currencies.md`, cancellato dal working tree senza migrazione. Il modulo ha gia' un file con lo stesso nome, ma con **corpo diverso**:

- versione del modulo: `laravel/Modules/Lang/docs/localizing_dates_and_currencies.md`
- versione recuperata: `laravel/Modules/Lang/docs/wiki/integrations/_da-riconciliare/localizing_dates_and_currencies.md`

Vanno confrontate e fuse a mano. Quando la fusione e' fatta, questo file e la nota vanno rimossi.

Vedi [XOT-5.39](../../../stories/5.39.wiki-integrations-ownership.story.md).

#### Divergenza: `localizing_dates_currencies.md`

_Fonte: `wiki/integrations/_da-riconciliare/localizing-dates-currencies.divergenza.md`_

### Divergenza: `localizing_dates_currencies.md`

Questo file veniva da `docs/wiki/integrations/modules/lang/localizing_dates_currencies.md`, cancellato dal working tree senza migrazione. Il modulo ha gia' un file con lo stesso nome, ma con **corpo diverso**:

- versione del modulo: `laravel/Modules/Lang/docs/localizing_dates_currencies.md`
- versione recuperata: `laravel/Modules/Lang/docs/wiki/integrations/_da-riconciliare/localizing_dates_currencies.md`

Vanno confrontate e fuse a mano. Quando la fusione e' fatta, questo file e la nota vanno rimossi.

Vedi [XOT-5.39](../../../stories/5.39.wiki-integrations-ownership.story.md).


<a id="modelli-factory-3b8aebd51d"></a>

## Topic modelli-factory

Fonte `wiki/topics/modelli-factory.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic modelli-factory"
type: digest
status: active
qmd: "digest ceiling 100 modelli-factory"
~~~

</details>

Sintesi automatica di 4 documenti (chiave `modelli-factory`).

#### Analisi Modelli, Factory e Seeder - Modulo Lang

_Fonte: `modelli-factory-seeder-analisi.md`_

### Analisi Modelli, Factory e Seeder - Modulo Lang

#### Panoramica
Questo documento analizza tutti i modelli del modulo Lang verificando la presenza di factory e seeder corrispondenti, identificando modelli non utilizzati nella business logic principale.

#### Modelli Attivi e Business Logic

##### Modelli Core Translation (Utilizzati)
| Modello | Factory | Seeder | Utilizzo Business Logic |
|---------|---------|---------|------------------------|
| **Translation** | ✅ TranslationFactory | ✅ LangDatabaseSeeder | Core - Traduzioni dinamiche |
| **TranslationFile** | ✅ TranslationFileFactory | ❌ | Core - File traduzioni |
| **Post** | ✅ PostFactory | ❌ | Content - Contenuti multilingua |

##### Modelli Base (Utilizzati)
| Modello | Factory | Seeder | Utilizzo Business Logic |
|---------|---------|---------|------------------------|
| **BaseModel** | ❌ | ❌ | Abstract - Non necessita factory/seeder |
| **BaseModelLang** | ❌ | ❌ | Abstract - Base modelli multilingua |
| **BaseMorphPivot** | ❌ | ❌ | Abstract - Non necessita factory/seeder |

#### Modelli Obsoleti/Problematici

##### File Duplicati/Backup
| File | Stato | Motivazione |
|------|-------|-------------|
| **post.php.fixed** | 🗑️ Backup | File backup da rimuovere |
| **Post.php.fixed** | 🗑️ Backup | File backup da rimuovere |

#### Divergenza: `modelli_factory_seeder_analisi.md`

_Fonte: `wiki/integrations/_da-riconciliare/modelli-factory-seeder-analisi.divergenza.md`_

### Divergenza: `modelli_factory_seeder_analisi.md`

Questo file veniva da `docs/wiki/integrations/modules/lang/modelli_factory_seeder_analisi.md`, cancellato dal working tree senza migrazione. Il modulo ha gia' un file con lo stesso nome, ma con **corpo diverso**:

- versione del modulo: `laravel/Modules/Lang/docs/modelli-factory-seeder-analisi-2.md`
- versione recuperata: `laravel/Modules/Lang/docs/wiki/integrations/_da-riconciliare/modelli-factory-seeder-analisi-2.md`

Vanno confrontate e fuse a mano. Quando la fusione e' fatta, questo file e la nota vanno rimossi.

Vedi [XOT-5.39](../../../stories/5.39.wiki-integrations-ownership.story.md).

#### Divergenza: `modelli_factory_seeder_analisi.md`

_Fonte: `wiki/integrations/_da-riconciliare/modelli-factory-seeder-analisi.divergenza.md`_

### Divergenza: `modelli_factory_seeder_analisi.md`

Questo file veniva da `docs/wiki/integrations/modules/lang/modelli_factory_seeder_analisi.md`, cancellato dal working tree senza migrazione. Il modulo ha gia' un file con lo stesso nome, ma con **corpo diverso**:

- versione del modulo: `laravel/Modules/Lang/docs/modelli-factory-seeder-analisi.md`
- versione recuperata: `laravel/Modules/Lang/docs/wiki/integrations/_da-riconciliare/modelli_factory_seeder_analisi.md`

Vanno confrontate e fuse a mano. Quando la fusione e' fatta, questo file e la nota vanno rimossi.

Vedi [XOT-5.39](../../../stories/5.39.wiki-integrations-ownership.story.md).

#### Analisi Modelli, Factory e Seeder - Modulo Lang

_Fonte: `wiki/integrations/_da-riconciliare/modelli-factory-seeder-analisi.md`_

### Analisi Modelli, Factory e Seeder - Modulo Lang

#### Panoramica
Questo documento analizza tutti i modelli del modulo Lang verificando la presenza di factory e seeder corrispondenti, identificando modelli non utilizzati nella business logic principale.

#### Modelli Attivi e Business Logic

##### Modelli Core Translation (Utilizzati)
| Modello | Factory | Seeder | Utilizzo Business Logic |
|---------|---------|---------|------------------------|
| **Translation** | ✅ TranslationFactory | ✅ LangDatabaseSeeder | Core - Traduzioni dinamiche |
| **TranslationFile** | ✅ TranslationFileFactory | ❌ | Core - File traduzioni |
| **Post** | ✅ PostFactory | ❌ | Content - Contenuti multilingua |

##### Modelli Base (Utilizzati)
| Modello | Factory | Seeder | Utilizzo Business Logic |
|---------|---------|---------|------------------------|
| **BaseModel** | ❌ | ❌ | Abstract - Non necessita factory/seeder |
| **BaseModelLang** | ❌ | ❌ | Abstract - Base modelli multilingua |
| **BaseMorphPivot** | ❌ | ❌ | Abstract - Non necessita factory/seeder |

#### Modelli Obsoleti/Problematici

##### File Duplicati/Backup
| File | Stato | Motivazione |
|------|-------|-------------|
| **post.php.fixed** | 🗑️ Backup | File backup da rimuovere |
| **Post.php.fixed** | 🗑️ Backup | File backup da rimuovere |

#### Analisi Dettagliata Modelli


<a id="on-demand-7c5c1071bc"></a>

## Topic on-demand

Fonte `wiki/topics/on-demand.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic on-demand"
type: digest
status: active
qmd: "digest ceiling 100 on-demand"
~~~

</details>

Sintesi automatica di 3 documenti (chiave `on-demand`).

#### Divergenza: `on-demand-pattern-3.md`

_Fonte: `wiki/integrations/_da-riconciliare/on-demand-pattern-2.divergenza.md`_

### Divergenza: `on-demand-pattern-3.md`

Questo file veniva da `on-demand-pattern-3.md`, cancellato dal working tree senza migrazione. Il modulo ha gia' un file con lo stesso nome, ma con **corpo diverso**:

- versione del modulo: `laravel/Modules/Lang/docs/on-demand-pattern-2.md`
- versione recuperata: `laravel/Modules/Lang/docs/wiki/integrations/_da-riconciliare/on-demand-pattern-2.md`

Vanno confrontate e fuse a mano. Quando la fusione e' fatta, questo file e la nota vanno rimossi.

Vedi [XOT-5.39](../../../stories/5.39.wiki-integrations-ownership.story.md).

#### Divergenza: `on-demand-pattern.md`

_Fonte: `wiki/integrations/_da-riconciliare/on-demand-pattern.divergenza.md`_

### Divergenza: `on-demand-pattern.md`

Questo file veniva da `docs/wiki/integrations/modules/lang/on-demand-pattern.md`, cancellato dal working tree senza migrazione. Il modulo ha gia' un file con lo stesso nome, ma con **corpo diverso**:

- versione del modulo: `laravel/Modules/Lang/docs/on-demand-pattern.md`
- versione recuperata: `laravel/Modules/Lang/docs/wiki/integrations/_da-riconciliare/on-demand-pattern.md`

Vanno confrontate e fuse a mano. Quando la fusione e' fatta, questo file e la nota vanno rimossi.

Vedi [XOT-5.39](../../../stories/5.39.wiki-integrations-ownership.story.md).

#### On-Demand Pattern — Module **Lang**

_Fonte: `wiki/integrations/_da-riconciliare/on-demand-pattern.md`_

### On-Demand Pattern — Module **Lang**

**Fonte canonica**: [../../docs/wiki/rules/on-demand-pattern.md](../../docs/wiki/rules/on-demand-pattern.md)

#### Principio

Questo module segue il **pattern on-demand** per rules, skills, commands e memories:

- ✅ **Vivono solo nel wiki** — ../../docs/wiki/
- ✅ **Caricati on-demand** — via trigger map o `qmd search`
- ❌ **NON pre-caricati** — mai embeddare nei bootstrap files
- ❌ **Nessuna duplicazione** — wiki = sorgente di verità unica

#### Perché On-Demand?

1. **Contesto minimo** — Carico solo le regole pertinenti al task corrente
2. **Token efficient** — Nessun carico inutile all'avvio (~50K → ~2K token)
3. **Scalabile** — Aggiungere nuove rules non richiede modifiche ai bootstrap
4. **Manutenibile** — Una sola fonte di verità (wiki)

#### Come Funziona

##### Step-by-Step

\`\`\`bash
### 1. Identifico il trigger nel task
### 2. Consulto la trigger map globale
Read ../../docs/wiki/rules/00-TRIGGER_MAP.md


<a id="purpose-cb867c86a2"></a>

## Topic purpose

Fonte `wiki/topics/purpose.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic purpose"
type: digest
status: active
qmd: "digest ceiling 100 purpose"
~~~

</details>

Sintesi automatica di 3 documenti (chiave `purpose`).

#### Scopo BMAD — Lang

_Fonte: `bmad/purpose.md`_

### Scopo BMAD — Lang

#### Lo scopo in una frase

**Lang tiene fuori dal codice ogni parola che un utente legge: nessuna etichetta si scrive dentro una classe, si dichiara in un file di lingua.**

Il perché esteso (regola «niente `->label()`», chiave come ponte, direzioni di miglioramento) è nella SSoT del modulo: [../purpose.md](../reference/raccolta-conoscenza-parte-b-sezione-2.md#purpose-cdcef9b403). Qui solo la sintesi BMAD e il confronto con il codice.

#### Perché conta in una PA

I testi di un'applicazione pubblica li rivede chi non programma. Se l'etichetta vive nella classe, ogni correzione di una parola è una modifica di codice; se vive in un file di lingua, è una modifica di contenuto.

#### Confini

- Lang **risolve e custodisce** le chiavi; il significato del testo è del modulo che lo usa.
- La scrittura dei file di lingua passa da `SaveTransAction`/`SaveArrayAction` (Xot), mai da codice di dominio.

#### Stato del codice rispetto allo scopo (verificato 2026-11-16)

| Promessa | Stato | Evidenza |
|---|---|---|
| Etichette risolte da chiave | **mantenuta** | `LangServiceProvider.php:48-125` (`configureUsing` su Field, Entry, Section, Column, Action, Filter, Step) → `AutoLabelAction` |
| Testi modificabili senza toccare il codice | **mantenuta** | `TranslationFileResource` + `EditTranslationFile` → `SaveTransAction::persist` |
| Il salvataggio non rompe le pagine | **mantenuta** | `SaveTransAction.php:68-75`: file illeggibile non riscritto; scrittura automatica solo in `local` (`:33`) |
| Chiave mancante visibile e non persa | **p

#### Lang — perche' esiste

_Fonte: `purpose.md`_

### Lang — perche' esiste

#### Lo scopo in una frase

**Lang tiene fuori dal codice ogni parola che un utente legge: nessuna etichetta si
scrive dentro una classe, si dichiara in un file di lingua.**

#### L'evidenza

- `LangBase`, `TranslationFile`: i file di traduzione sono **gestibili**, non solo
  presenti su disco.
- 14 Action, 1 Widget, 62 file PHP — e **704 documenti** in `docs/`.

Quel rapporto (62 file di codice, 704 di documentazione) e' il segnale piu' onesto del
modulo: il problema che risolve e' fatto di regole e convenzioni molto piu' che di
codice.

#### La regola che genera tutto il resto

In questo progetto e' **vietato** usare `->label()`, `->placeholder()` e
`->helperText()` nelle classi Filament. Il testo si risolve per convenzione dalla
chiave del campo nel file di lingua del modulo.

Non e' pedanteria. Tre conseguenze concrete:

1. Un'etichetta scritta inline e' invisibile a chi cura le traduzioni.
2. La stessa cosa finisce chiamata in due modi in due schermate.
3. Nessuno puo' rivedere i testi senza toccare il codice — e in una PA i testi li
   rivede chi non programma.

#### Lang — perche' esiste

_Fonte: `wiki/purpose.md`_

### Lang — perche' esiste

#### Lo scopo in una frase

**Lang tiene fuori dal codice ogni parola che un utente legge: nessuna etichetta si
scrive dentro una classe, si dichiara in un file di lingua.**

#### L'evidenza

- `LangBase`, `TranslationFile`: i file di traduzione sono **gestibili**, non solo
  presenti su disco.
- 14 Action, 1 Widget, 62 file PHP — e **704 documenti** in `docs/`.

Quel rapporto (62 file di codice, 704 di documentazione) e' il segnale piu' onesto del
modulo: il problema che risolve e' fatto di regole e convenzioni molto piu' che di
codice.

#### La regola che genera tutto il resto

In questo progetto e' **vietato** usare `->label()`, `->placeholder()` e
`->helperText()` nelle classi Filament. Il testo si risolve per convenzione dalla
chiave del campo nel file di lingua del modulo.

Non e' pedanteria. Tre conseguenze concrete:

1. Un'etichetta scritta inline e' invisibile a chi cura le traduzioni.
2. La stessa cosa finisce chiamata in due modi in due schermate.
3. Nessuno puo' rivedere i testi senza toccare il codice — e in una PA i testi li
   rivede chi non programma.


<a id="quick-reference-05621b1c05"></a>

## Topic quick-reference

Fonte `wiki/topics/quick-reference.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic quick-reference"
type: digest
status: active
qmd: "digest ceiling 100 quick-reference"
~~~

</details>

Sintesi automatica di 3 documenti (chiave `quick-reference`).

#### Lang — quick reference

_Fonte: `bmad/quick-reference.md`_

### Lang — quick reference

> **SUMMARY**: riferimento rapido per lo sviluppo su `Modules\Lang`:
> modelli, action traduzione, adapter, resource Filament, widget e config.
> Tutto derivato da file reali del modulo.

#### Namespace e providers

- Namespace: `Modules\Lang`
- Provider principale: `Modules\Lang\Providers\LangServiceProvider`
  (`app/Providers/LangServiceProvider.php:25`, estende `XotBaseServiceProvider`)

#### Modelli principali

| Modello | File | Estende | Tabella |
|---|---|---|---|
| `LanguageLine` | `app/Models/LanguageLine.php` | `BaseModel` | `language_lines` |
| `Translation` | `app/Models/Translation.php` | `BaseModel` | `translations` |
| `TranslationFile` | `app/Models/TranslationFile.php` | `BaseModel` | — |
| `Post` | `app/Models/Post.php` | `BaseModel` | `posts` |
| `BaseModel` | `app/Models/BaseModel.php` | `XotBaseModel` | — |
| `BaseModelLang` | `app/Models/BaseModelLang.php` | `BaseModel` | — |
| `BaseMorphPivot` | `app/Models/BaseMorphPivot.php` | — | — |

#### Traits modello

| Trait | File |
|---|---|
| `HasStrictTranslations` | `app/Models/Traits/HasStrictTranslations.php` |

#### Guida Rapida alle Traduzioni

_Fonte: `quick-reference.md`_

### Guida Rapida alle Traduzioni

#### Struttura Base

```
lang/
├── it/                 # Traduzioni in italiano
│   ├── auth.php        # Testi di autenticazione
│   ├── validation.php  # Messaggi di validazione
│   └── modules/        # Moduli personalizzati
│       ├── patient.php
│       └── doctor.php
└── en/                 # Traduzioni in inglese
    └── ...
```

#### Utilizzo Base

##### Nei File Blade
```blade
{{ __('Benvenuto, :name', ['name' => $user->name]) }}

{{ __('patient.profile.title') }}
```

##### Nei Controller/Classi PHP
```php
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Lang;

## Guida Rapida alle Traduzioni

_Fonte: `wiki/integrations/_da-riconciliare/quick-reference.md`_

# Guida Rapida alle Traduzioni

## Struttura Base

```
lang/
├── it/                 # Traduzioni in italiano
│   ├── auth.php        # Testi di autenticazione
│   ├── validation.php  # Messaggi di validazione
│   └── modules/        # Moduli personalizzati
│       ├── patient.php
│       └── doctor.php
└── en/                 # Traduzioni in inglese
    └── ...
```

## Utilizzo Base

### Nei File Blade
```blade
{{ __('Benvenuto, :name', ['name' => $user->name]) }}

{{ __('patient.profile.title') }}
```

##### Nei Controller/Classi PHP
```php
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Lang;
```


<a id="readme-a395b6e490"></a>

## Topic readme

Fonte `wiki/topics/readme.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic readme"
type: digest
status: active
qmd: "digest ceiling 100 readme"
~~~

</details>

Sintesi automatica di 3 documenti (chiave `readme`).

#### Graphify Knowledge Graph

_Fonte: `graphify/readme.md`_

### Graphify Knowledge Graph

#### Overview

This directory contains the knowledge graph for the **Lang** module, generated using [Graphify](https://graphify.dev/). The graph provides a comprehensive visualization of code dependencies, architecture, and relationships within the module.

#### Quick Start

##### View the Graph

1. **Open in Graphify Visualizer**
   ```bash
   cd graphify-out
   graphify visualize .
   ```

2. **Analyze Graph Statistics**
   - **Nodes**: 658 (code entities: classes, functions, types)
   - **Edges**: 857 (dependencies and relationships)
   - **Communities**: 116 (logical clusters of related code)

##### Key Files

- **graph.json** — Full knowledge graph in JSON format
- **.graphify_analysis.json** — Analysis metadata and statistics
- **GRAPH_REPORT.md** — Generated community names and cluster analysis

#### Graph Interpretation

#### LLM Wiki Outputs

_Fonte: `outputs/readme.md`_

### LLM Wiki Outputs

Persistent answers, research reports, and generated summaries derived from this package wiki belong here.

Outputs should cite the wiki or raw files they used, so later agents can audit the reasoning.

#### readme

_Fonte: `wiki/_integration/readme.md`_

### readme

<!-- Contenuto migrato da _docs/readme.txt -->

https://github.com/dimsav/laravel-translatable

https://github.com/Astrotomic/laravel-translatable !!

https://github.com/spatie/laravel-translatable

https://blog.quickadminpanel.com/10-best-laravel-packages-for-multi-language-translations/


<a id="structure-1e503e6161"></a>

## Topic structure

Fonte `wiki/topics/structure.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic structure"
type: digest
status: active
qmd: "digest ceiling 100 structure"
~~~

</details>

Sintesi automatica di 3 documenti (chiave `structure`).

#### Modulo Lang

_Fonte: `architecture/structure.md`_

### Modulo Lang

Data: 2025-04-23 19:09:56

#### Informazioni generali

- **Namespace principale**: Modules\\Lang
Modules\\Lang\\Database\\Factories
Modules\\Lang\\Database\\Seeders
- **Pacchetto Composer**: laraxot/module_lang_fila5
Marco Sottana
- **Dipendenze**: mcamara/laravel-localization ^2.2 spatie/laravel-sluggable * repositories type path url ../Xot type path url ../Tenant type path url ../UI autoload psr-4
- **Totale file PHP**: 103
- **Totale classi/interfacce**: 50

#### Struttura delle directory

```

.git
.git/branches
.git/hooks
.git/info
.git/logs
.git/logs/refs
.git/logs/refs/heads
.git/logs/refs/remotes
.git/logs/refs/remotes/aurmich
.git/objects
.git/objects/00

## Modulo Lang

_Fonte: `structure.md`_

# Modulo Lang

Data: 2025-04-23 19:09:56
Data: 2025-04-23 19:09:56
Data: [DATE] 19:09:56
Data: [DATE] 19:09:56
Data: [DATE] 19:09:56
Data: [DATE] 19:09:56
Data: 2025-04-23 19:09:56
Data: 2025-04-23 19:09:56

## Informazioni generali

- **Namespace principale**: Modules\\Lang
Modules\\Lang\\Database\\Factories
Modules\\Lang\\Database\\Seeders
- **Pacchetto Composer**: laraxot/module_lang_fila5
- **Pacchetto Composer**: laraxot/module_lang_fila3
- **Pacchetto Composer**: laraxot/module_lang_fila3
- **Pacchetto Composer**: laraxot/module_lang_fila3
Marco Sottana
- **Dipendenze**: mcamara/laravel-localization ^2.2 spatie/laravel-sluggable * repositories type path url ../Xot type path url ../Tenant type path url ../UI autoload psr-4
- **Totale file PHP**: 103
- **Totale classi/interfacce**: 50

## Struttura delle directory

```

.git

#### Modulo Lang

_Fonte: `wiki/architecture/structure.md`_

### Modulo Lang

Data: 2025-04-23 19:09:56

#### Informazioni generali

- **Namespace principale**: Modules\\Lang
Modules\\Lang\\Database\\Factories
Modules\\Lang\\Database\\Seeders
- **Pacchetto Composer**: laraxot/module_lang_fila5
Marco Sottana
- **Dipendenze**: mcamara/laravel-localization ^2.2 spatie/laravel-sluggable * repositories type path url ../Xot type path url ../Tenant type path url ../UI autoload psr-4
- **Totale file PHP**: 103
- **Totale classi/interfacce**: 50

#### Struttura delle directory

```

.git
.git/branches
.git/hooks
.git/info
.git/logs
.git/logs/refs
.git/logs/refs/heads
.git/logs/refs/remotes
.git/logs/refs/remotes/aurmich
.git/objects
.git/objects/00
```


<a id="working-with-43aec9bd2d"></a>

## Topic working-with

Fonte `wiki/topics/working-with.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic working-with"
type: digest
status: active
qmd: "digest ceiling 100 working-with"
~~~

</details>

Sintesi automatica di 3 documenti (chiave `working-with`).

#### Divergenza: `working-with-locales-2.md`

_Fonte: `wiki/integrations/_da-riconciliare/working-with-locales.divergenza.md`_

### Divergenza: `working-with-locales-2.md`

Questo file veniva da `../../../working-with-locales-2.md`, cancellato dal working tree senza migrazione. Il modulo ha gia' un file con lo stesso nome, ma con **corpo diverso**:

- versione del modulo: `laravel/Modules/Lang/docs/working-with-locales-2.md`
- versione recuperata: `laravel/Modules/Lang/docs/wiki/integrations/_da-riconciliare/working-with-locales-2.md`

Vanno confrontate e fuse a mano. Quando la fusione e' fatta, questo file e la nota vanno rimossi.

Vedi [XOT-5.39](../../../stories/5.39.wiki-integrations-ownership.story.md).

#### Gestione delle Lingue (Locales) in Laravel

_Fonte: `wiki/integrations/_da-riconciliare/working-with-locales.md`_

### Gestione delle Lingue (Locales) in Laravel

#### Introduzione

In Laravel, la gestione delle lingue (locales) è fondamentale per determinare quale lingua utilizzare per le traduzioni. Ogni progetto Laravel ha una lingua predefinita e una di fallback. Questa documentazione, basata sul corso di Laravel Daily, esplora come configurare queste impostazioni e propone modifiche per il progetto `<nome progetto>corrente`.

#### Configurazione della Lingua Predefinita

Per impostare la lingua predefinita dell'applicazione, modificare il file `config/app.php`:

```php
'locale' => 'it',
// Deve corrispondere al nome della cartella in `lang/FOLDER` o al nome del file `lang/KEY.json`.
```

Questa sarà la lingua predefinita per tutti gli utenti dell'applicazione. È importante non lasciare il valore predefinito 'en' se l'applicazione è destinata a un pubblico con una lingua diversa.

#### Configurazione della Lingua di Fallback

La lingua di fallback viene utilizzata quando una traduzione non è disponibile nella lingua predefinita. Configurarla in `config/app.php`:

```php
'fallback_locale' => 'en',
```

Quando una traduzione manca nella lingua predefinita, Laravel cercherà la traduzione nella lingua di fallback. Ad esempio, se la lingua predefinita è 'it' e manca una traduzione per 'register', Laravel utilizzerà la traduzione da `lang/en/auth.php`:

```php
return [
    // ...

## Gestione delle Lingue (Locales) in Laravel

_Fonte: `working-with-locales.md`_

# Gestione delle Lingue (Locales) in Laravel

## Introduzione

In Laravel, la gestione delle lingue (locales) è fondamentale per determinare quale lingua utilizzare per le traduzioni. Ogni progetto Laravel ha una lingua predefinita e una di fallback. Questa documentazione, basata sul corso di Laravel Daily, esplora come configurare queste impostazioni e propone modifiche per il progetto `<nome progetto>`.

## Configurazione della Lingua Predefinita

Per impostare la lingua predefinita dell'applicazione, modificare il file `config/app.php`:

```php
'locale' => 'it',
// Deve corrispondere al nome della cartella in `lang/FOLDER` o al nome del file `lang/KEY.json`.
```

Questa sarà la lingua predefinita per tutti gli utenti dell'applicazione. È importante non lasciare il valore predefinito 'en' se l'applicazione è destinata a un pubblico con una lingua diversa.

#### Configurazione della Lingua di Fallback

La lingua di fallback viene utilizzata quando una traduzione non è disponibile nella lingua predefinita. Configurarla in `config/app.php`:

```php
'fallback_locale' => 'en',
```

Quando una traduzione manca nella lingua predefinita, Laravel cercherà la traduzione nella lingua di fallback. Ad esempio, se la lingua predefinita è 'it' e manca una traduzione per 'register', Laravel utilizzerà la traduzione da `lang/en/auth.php`:

```php
return [
    // ...
```
