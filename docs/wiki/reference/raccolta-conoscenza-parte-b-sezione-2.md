---
title: "Lang · Conoscenza parte b, sezione 2"
type: reference
qmd: "Lang Conoscenza parte b indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
created: 2026-12-23
updated: 2026-12-24
---

# Lang · Conoscenza parte b

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [Lang Module — Mappa Graphify](#graphify-map-0e65711e0b) · `wiki/integrations/graphify-map.md` · stato draft
- [lang — Consolidated Documentation](#lang-consolidated-bec1fd33bf) · `wiki/integrations/lang-consolidated.md` · stato draft
- [navigation — Consolidated Documentation](#navigation-consolidated-c183e8eabb) · `wiki/integrations/navigation-consolidated.md` · stato draft
- [ottimizzazioni — Consolidated Documentation](#ottimizzazioni-consolidated-c37c53810b) · `wiki/integrations/ottimizzazioni-consolidated.md` · stato draft
- [Lang — Scopo (Nota Second Brain 2026-10-06)](#lang-purpose-c94f0ae039) · `wiki/lang-purpose.md` · stato draft
- [Lang Wiki Activity Log](#log-4440800135) · `wiki/log.md`
- [AI Methodologies Handbook](#ai-methodologies-5abcdfd0c8) · `wiki/memories/ai-methodologies.md`
- [Lang Module - memories Index](#index-ea9abe25cb) · `wiki/memories/index.md` · stato draft
- [Translation Study Guide — Laravel Lang Module](#translation-study-guide-613259ee6a) · `wiki/procedures/translation-study-guide.md` · stato draft
- [lang — product](#index-2e6579d7e6) · `wiki/product/_da-riconciliare/index.md` · stato superseded
- [Lang: scopo del modulo e come raggiungerlo meglio](#purpose-0b0fc3f7dd) · `wiki/product/purpose.md`
- [Lang — perche' esiste](#purpose-cdcef9b403) · `wiki/purpose.md` · stato active
- [🌐 Lang — English presentation](#readme-en-08ffe3d403) · `wiki/readme-en.md` · stato draft
- [Asset binari](#binary-assets-5ccd04f2ec) · `wiki/reference/binary-assets.md`
- [Case-Insensitive File Conflicts](#case-conflicts-930cd08b1b) · `wiki/reference/case-conflicts.md`
- [Case Sensitivity Rules - Lang Module](#case-sensitivity-647850d90f) · `wiki/reference/case-sensitivity.md`
- [Collisioni di nome per sola differenza di maiuscole](#case-variant-collisions-55d9288471) · `wiki/reference/case-variant-collisions.md`
- [Case-Insensitive File Conflicts](#cases-7268c8eb89) · `wiki/reference/cases.md`
- [Collegamento al Modulo Cms](#cms-link-7de4ef3d1f) · `wiki/reference/cms-link.md`
- [Errori comuni nei file di traduzione](#common-translations-819b2b2b1a) · `wiki/reference/common-translations.md`
- [Chaos Monkey Translation Fallbacks (Lang)](#translation-fallbacks-653557e9bc) · `wiki/reference/translation-fallbacks.md`
- [Colonne delle Resource — verifica 2026-09-10](#resource-table-columns-05dd232eca) · `wiki/resource-table-columns.md` · stato draft
- [Case Sensitivity Rules - Lang Module](#case-sensitivity-rules-d47ca08baa) · `wiki/rules/case-sensitivity-rules.md`
- [Rules — Lang Module Wiki](#index-fb08723a83) · `wiki/rules/index.md` · stato superseded
- [Translation factory: auto-increment id](#translation-factory-auto-increment-id-77057f93d9) · `wiki/rules/translation-factory-auto-increment-id.md`
- [Translation Key Governance](#translation-key-governance-bd149a4360) · `wiki/rules/translation-key-governance.md` · stato draft
- [Wiki Schema](#schema-ea76a1bc83) · `wiki/schema.md`
- [Guida all'Implementazione di mcamara/laravel-localization](#mcamara-implementation-guide-652f85fd0e) · `MCAMARA_IMPLEMENTATION_GUIDE.md`
- [Lang Module Philosophy](#philosophy-0ecf9cd08d) · `PHILOSOPHY.md`
- [QUICK REFERENCE](#quick-reference-8d7c914644) · `QUICK_REFERENCE.md`
- [📚 **API Reference Modulo Lang - Laraxot**](#api-reference-2cd4e8db51) · `api-reference.md` · stato draft
- [Convenzioni per i Link nella Documentazione](#documentation-link-conventions-8cf755ace7) · `best-practices/documentation-link-conventions.md` · stato draft
- [📚 **Best Practices Modulo Lang - Laraxot**](#best-practices-85c42c903f) · `best-practices.md` · stato draft
- [Massimizzare il livello di confidenza](#confidence-guidelines-610b14ddfd) · `confidence-guidelines.md`
- [Massimizzare il livello di confidenza](#confidence-guidelines-84640a1bd6) · `confidence_guidelines.md`
- [Decision Log — Lang](#decision-log-bb8b5a454e) · `decision-log.md` · stato draft
- [Laravel Folio + Volt - Best Practices and Patterns Analysis](#folio-volt-best-practices-c484da2994) · `folio-volt-best-practices.md`
- [Guida Migrazione Step By Step](#guida-migrazione-step-by-step-43b16640f8) · `guida-migrazione-step-by-step.md`
- [LaravelLocalization - Best Practices](#laravel-localization-best-practices-98c1bc6366) · `laravel-localization-best-practices.md`

<a id="graphify-map-0e65711e0b"></a>

## Lang Module — Mappa Graphify

Fonte `wiki/integrations/graphify-map.md` · stato draft

**Versione:** 1.0.0 | **Modulo:** Lang | **Data:** 2026-08-02

---

#### 📌 Cosa fa il modulo Lang

Il modulo **Lang** gestisce:
- **Gestione traduzioni** — CRUD traduzioni per molteplici lingue (IT, EN, DE)
- **Sincronizzazione file translation** — lettura/scrittura file `.php` per lingue supportate
- **Fallback chain e locale switching** — cambio lingua dinamico con fallback chain
- **Integrazione Filament** — UI admin per gestire traduzioni e file di traduzione
- **Database-backed translations** — persistenza traduzioni su DB con `translations` e `language_lines`
- **Multi-module translation aggregation** — raccolta traduzioni da tutti i moduli

---

#### 🏗️ Architettura Essenziale

##### Entry Points

| Tipo | Classe | Path |
|------|--------|------|
| **Model** | `Translation` | `app/Models/Translation.php` |
| **Model** | `TranslationFile` | `app/Models/TranslationFile.php` |
| **Model** | `LanguageLine` | `app/Models/LanguageLine.php` |
| **Action** | `SaveTransAction` | `app/Actions/SaveTransAction.php` |
| **Action** | `GetAllTranslationAction` | `app/Actions/GetAllTranslationAction.php` |
| **Action** | `ReadTranslationFileAction` | `app/Actions/ReadTranslationFileAction.php` |
| **Action** | `WriteTranslationFileAction` | `app/Actions/WriteTranslationFileAction.php` |
| **Action** | `SyncTranslationsAction` | `app/Actions/SyncTranslationsAction.php` |
| **Action** | `TransArrayAction` | `app/Actions/TransArrayAction.php` |
| **Action** | `TransCollectionAction` | `app/Actions/TransCollectionAction.php` |
| **Action** | `TranslatorAction` | `app/Actions/TranslatorAction.php` |
| **Service** | `TranslatorService` | `app/Services/TranslatorService.php` |
| **Filament** | `TranslationFileResource` | `app/Filament/Resources/TranslationFileResource.php` |
| **Filament** | `LangBaseResource` | `app/Filament/Resources/LangBaseResource.php` |
| **Widget** | `LanguageSwitcherWidget` | `app/Filament/Widgets/LanguageSwitcherWidget.php` |
| **Test** | `SaveTransActionTest` | `tests/Unit/Actions/SaveTransActionTest.php` |

##### Dependencies (Incoming)

```
Performance → Lang (SaveTransAction per generare etichette traduzioni)
UI → Lang (SaveTransAction per calendar widgets)
Xot → Lang (SaveTransAction per AutoLabelAction, TransCollectionAction per export)
IndennitaResponsabilita → Lang (LangBasePanelProvider per admin panel)
```

##### Dependencies (Outgoing)

```
Lang → Laravel i18n (app()->getLocale(), trans() facade)
Lang → Xot (XotBaseResource, XotBaseMigration, ProfileContract)
Lang → Illuminate (File, Arr, Facades)
Lang → Spatie Media (QueueableAction per azioni async)
```

---

#### 📊 Grafo Locale (Query Rapide)

##### Scoprire Entità Core

```bash
graphify query "Lang module models actions translations file management"
```

##### Tracciare Flusso Principale

```bash
graphify path --from "SaveTransAction" --to "TranslationFile"
```

##### Trovare Dipendenze

```bash
graphify query "modules using Lang SaveTransAction"
```

##### Estendere Traduzioni

```bash
graphify path --from "GetAllTranslationAction" --to "TranslationFile"
```

---

#### 🔗 Relazioni Dati (Schema Logico)

##### Tabelle Principali

```
translations (DB-backed)
  ├── id (PK)
  ├── lang (nullable, indexed) — codice lingua: 'it', 'en', 'de'
  ├── namespace (nullable, indexed) — es. 'modules.performance'
  ├── group (nullable, indexed) — es. 'widgets', 'messages'
  ├── item (nullable) — specifica chiave dentro il gruppo
  ├── key (nullable, indexed) — chiave completa: 'lang.group.item'
  ├── value (text, nullable) — testo tradotto
  ├── locale (nullable, indexed) — locale IETF: 'it-IT', 'en-US'
  ├── user_id (nullable, indexed, FK → users)
  └── timestamps (created_at, updated_at)

language_lines (Spatie multi-language)
  ├── id (PK)
  ├── group (indexed) — es. 'messages', 'auth'
  ├── key (indexed) — es. 'welcome', 'login'
  ├── text (JSON) — { "it": "...", "en": "...", "de": "..." }
  ├── locale (indexed) — locale corrente
  └── unique(group, key, locale)

posts (test model, può estendersi)
  ├── id (PK)
  ├── title
  ├── content
  └── timestamps
```

##### Relazioni tra Modelli

```
Translation ──*:1──> User (creator/updater via ProfileContract)
LanguageLine ──1:N──> Translation (stesso key/locale)
TranslationFile ──1:N──> Translation (stesso file, via Sushi model)
```

---

#### 🎯 Task Comuni + Graphify

##### Task 1: Aggiungere una nuova traduzione per modulo

**Domanda Graphify:**
```bash
graphify query "SaveTransAction workflow save translation to file"
```

**Workflow:**
1. Invocare `SaveTransAction->execute(key: 'modulo.group.item', data: 'Testo italiano')`
2. Action legge il file di traduzione via `GetTransPathAction`
3. Merge con dati esistenti via `Arr::set()` (Illuminate)
4. Scrivi file PHP via `SaveArrayAction` (da Xot)
5. Optional: Sincronizza DB via `SyncTranslationsAction`

**Esempio di implementazione:**
```php
// In Service o Controller
app(SaveTransAction::class)->execute(
    key: 'performance.widgets.total_revenue',
    data: 'Ricavi Totali'
);
```

---

##### Task 2: Passare da una lingua all'altra con fallback

**Domanda Graphify:**
```bash
graphify query "Lang locale switching fallback chain translation loading"
```

**Workflow:**
1. Widget o Filament action chiama `LocaleSwitcherRefresh` action
2. Session locale viene aggiornato: `session()->put('locale', 'en')`
3. `GetAllTranslationAction` legge i file della nuova lingua con `app()->getLocale()`
4. Se traduzioni non trovate, fallback a locale di default
5. Translations aggiunte a `translations` table via `SyncTranslationsAction`

**Punti chiave:**
- Fallback chain: EN → IT (default)
- Session persiste tra richieste via middleware
- File translations hanno precedenza su DB

---

##### Task 3: Aggregare traduzioni da tutti i moduli

**Domanda Graphify:**
```bash
graphify query "GetAllTranslationAction glob pattern module translation files"
```

**Workflow:**
1. `GetAllTranslationAction` usa glob: `Modules/*/lang/{locale}/*.php`
2. Estrae module name da path (tra `Modules/` e `/lang/`)
3. Costruisce chiave: `modulo_lowercase::nomefile`
4. Ritorna array di traduzioni aggregato
5. Scrive risultati su DB via `TranslationFile` (Sushi model, in-memory)

**Esempio:**
```php
$translations = app(GetAllTranslationAction::class)->execute();
// Risultato:
// [
//   ['key' => 'performance::widgets', 'path' => '/Modules/Performance/lang/it/widgets.php'],
//   ['key' => 'ui::messages', 'path' => '/Modules/UI/lang/it/messages.php'],
// ]
```

---

##### Task 4: Tradurre array/collection per export

**Domanda Graphify:**
```bash
graphify query "TransArrayAction TransCollectionAction translate array keys values"
```

**Workflow:**
1. Moduli come Xot (export) passano array/collection a Lang
2. `TransArrayAction->execute()` traduce ogni valore tramite `trans()`
3. `TransCollectionAction->execute()` applica a collection Illuminate
4. Ritorna struttura tradotta, pronta per esport (Excel, CSV)

**Esempio di uso in Xot:**
```php
// In CollectionExport (Xot)
$translated = app(TransArrayAction::class)->execute(
    array: $data->toArray(),
    locale: app()->getLocale()
);
```

---

##### Task 5: Gestire fallback e missing translations

**Domanda Graphify:**
```bash
graphify query "RecordMissingTranslationAction translation not found fallback"
```

**Workflow:**
1. Quando chiave non trovata: `trans('modulo.nonexistent')`
2. Laravel fallback a default locale
3. Optional: `RecordMissingTranslationAction` registra su DB per audit
4. Admin può aggiungere traduzione via Filament UI
5. File PHP viene aggiornato via `WriteTranslationFileAction`

**Fallback chain:**
- Locale richiesto (es. `en`) → File lang/en/*.php
- Locale fallback (es. `it`) → File lang/it/*.php
- Key fallback → Chiave stessa (es. `modulo.missing`)

---

#### 📋 Test Coverage Map

```bash
graphify query "Lang module test coverage actions models"
```

##### Checklist Copertura

- [x] `app/Models/Translation.php` → `SaveTransActionTest`
- [x] `app/Models/TranslationFile.php` → `ReadTranslationFileActionTest`
- [x] `app/Models/LanguageLine.php` → `LangActionsCoverageTest`
- [x] `app/Actions/SaveTransAction.php` → `SaveTransActionTest`
- [x] `app/Actions/GetAllTranslationAction.php` → `GetAllTranslationActionTest`
- [x] `app/Actions/ReadTranslationFileAction.php` → `ReadTranslationFileActionTest`
- [x] `app/Actions/TransArrayAction.php` → `TransArrayActionTest`
- [x] `app/Actions/TransCollectionAction.php` → `TransCollectionActionTest`
- [x] `app/Actions/GetTransPathAction.php` → `GetTransPathActionTest`
- [ ] `app/Filament/Resources/TranslationFileResource.php` → coverage needed
- [ ] `app/Services/TranslatorService.php` → coverage needed

---

#### 🚀 Comandi Rapidi

##### Esplora architettura completa

```bash
# Modelli e azioni principali
graphify query "Lang module architecture models actions services"

# Flusso di salvataggio
graphify path --from "SaveTransAction" --to "Translation"

# Flusso di lettura aggregata
graphify path --from "GetAllTranslationAction" --to "TranslationFile"
```

##### Scopri dipendenze

```bash
# Chi dipende da Lang?
graphify query "modules importing from Modules.Lang"

# Quali azioni di Lang sono usate?
graphify query "Lang SaveTransAction TransArrayAction usage"
```

##### Analiza coverage test

```bash
graphify query "Lang module test coverage gaps"

graphify query "LangActionsCoverageTest implementation"
```

##### Query per feature specifiche

```bash
# Locale switching e fallback
graphify query "Lang LocaleSwitcherRefresh locale switching workflow"

# Multi-language handling
graphify query "Lang LanguageLine text JSON locale storage"

# Filament UI
graphify query "Lang TranslationFileResource Filament pages forms"
```

---

#### 📚 Riferimenti

- **Graphify Central:** `docs/graphify-integration.md`
- **Module Discipline:** `docs/wiki/rules/module-naming-discipline.md`
- **Lang Config:** `config/lang.php`
- **Laravel i18n Docs:** https://laravel.com/docs/localization
- **Language Lines (Spatie):** https://github.com/spatie/laravel-translatable

---

#### 🔄 Flow Diagrams (Concettuale)

##### Flusso di Salvataggio Traduzione

```
User Filament UI
    ↓
SaveTransAction::execute(key, data)
    ↓
GetTransPathAction::execute(key) → path
    ↓
ReadTranslationFileAction → array
    ↓
Arr::set(array, piece, data) → merge
    ↓
SaveArrayAction → write to file
    ↓
SyncTranslationsAction → update DB
    ↓
Translation model updated
```

##### Flusso di Lettura Aggregata

```
Session::get('locale') → app()->setLocale()
    ↓
GetAllTranslationAction::execute()
    ↓
glob('Modules/*/lang/{locale}/*.php')
    ↓
Parse each file → [key, path]
    ↓
TranslationFile (Sushi model) in-memory
    ↓
Filament TranslationFileResource displays
```

---

**Responsabile:** @marco76tv | **Last updated:** 2026-08-02

<details><summary>Righe della copia precedente che non stanno altrove</summary>

~~~~~~text
# Lang Module: Mappa Graphify
~~~~~~

</details>


<a id="lang-consolidated-bec1fd33bf"></a>

## lang — Consolidated Documentation

Fonte `wiki/integrations/lang-consolidated.md` · stato draft

<a id="lang-consolidated-bec1fd33bf-lang-link"></a>
<a id="lang-consolidated-bec1fd33bf-lang-service-helper-text-fix"></a>
<a id="lang-consolidated-bec1fd33bf-lang-service-helper-text"></a>
<a id="lang-consolidated-bec1fd33bf-lang-service-provider-backlink"></a>
<a id="lang-consolidated-bec1fd33bf-lang-service-provider-improvements"></a>
<a id="lang-consolidated-bec1fd33bf-lang-service-provider"></a>
<a id="lang-consolidated-bec1fd33bf-lang-service-translation-updates-"></a>
<a id="lang-consolidated-bec1fd33bf-lang-service-translation-updates"></a>
<a id="lang-consolidated-bec1fd33bf-lang_link"></a>
<a id="lang-consolidated-bec1fd33bf-lang_service_helper_text_fix"></a>
<a id="lang-consolidated-bec1fd33bf-lang_service_provider"></a>
<a id="lang-consolidated-bec1fd33bf-lang_service_provider_improvements"></a>
<a id="lang-consolidated-bec1fd33bf-langbase-classes-requirements"></a>

Testo uguale o quasi a [LangServiceProvider: Analisi e Proposte di Miglioramento](raccolta-funzionalita.md#lang-service-provider-f93d9299c5), [LangBase Classes - Requisiti e Pattern](raccolta-funzionalita-parte-a.md#langbase-classes-requirements-942e546081), [Aggiornamento File di Traduzione Lang Service - 2025-01-06](raccolta-funzionalita-parte-a.md#lang-service-translation-updates-91be044479), [Miglioramenti LangServiceProvider](raccolta-funzionalita.md#lang-service-provider-improvements-11c10aa31b), [Topic lang-service](../argomenti/traduzioni.md#lang-service-972867af19), [Collegamento alle Traduzioni del Modulo Chart](raccolta-funzionalita.md#lang-link-321cd99265), [translation — Consolidated Documentation](raccolta-conoscenza-parte-d.md#translation-consolidated-328be1128a). Originale: `git cat-file -p e76ec18f76b3c303d8cbb8fdc0bb2c65fd741b2b`. Pagina prima della riduzione: `git show f6c6bfbc93:laravel/Modules/Lang/docs/wiki/reference/raccolta-conoscenza-parte-b-sezione-2.md`.

Righe presenti solo qui:

Consolidated from **13** individual files.

**lang-link**

*Consolidated from: `lang-link.md`*
title: "Collegamento alle Traduzioni del Modulo Chart"

**lang-service-helper-text-fix**

*Consolidated from: `lang-service-helper-text-fix.md`*
title: "Lang Service Helper Text Fix"

**lang-service-helper-text**

*Consolidated from: `lang-service-helper-text.md`*
title: "Lang Service Helper Text"

**lang-service-provider-backlink**

*Consolidated from: `lang-service-provider-backlink.md`*
title: "LangServiceProvider"

**lang-service-provider-improvements**

*Consolidated from: `lang-service-provider-improvements.md`*
title: "Miglioramenti LangServiceProvider"

**lang-service-provider**

*Consolidated from: `lang-service-provider.md`*
title: "LangServiceProvider: Analisi e Proposte di Miglioramento"

**lang-service-translation-updates-**

*Consolidated from: `lang-service-translation-updates-.md`*
title: "Aggiornamento File di Traduzione Lang Service - 2025-01-06"

**lang-service-translation-updates**

*Consolidated from: `lang-service-translation-updates.md`*
title: "Aggiornamento File di Traduzione Lang Service - 2025-01-06"
tags: [test, 1]
qmd: "test 1"

**lang_link**

*Consolidated from: `lang_link.md`*
title: "Collegamento alle Traduzioni del Modulo Chart"

**lang_service_helper_text_fix**

*Consolidated from: `lang_service_helper_text_fix.md`*
title: "Lang Service Helper Text Fix"

**lang_service_provider**

*Consolidated from: `lang_service_provider.md`*
title: "LangServiceProvider: Analisi e Proposte di Miglioramento"

**Analisi dell'Implementazione Attuale**

Il `LangServiceProvider` è un componente fondamentale di <nome progetto>corrente che gestisce automaticamente le traduzioni per i componenti Filament senza richiedere l'uso esplicito del metodo `->label()`. Questo approccio garantisce:

**Implementazione Attuale**

`[project-root]/laravel/Modules/Lang/app/Providers/LangServiceProvider.php`
`[project-root]/laravel/Modules/Lang/app/Actions/Filament/AutoLabelAction.php`

**1. Estensione Supporto Componenti (Priorità: Alta)**

```text
        Column::class,        Entry::class,
```

**lang_service_provider_improvements**

*Consolidated from: `lang_service_provider_improvements.md`*
title: "Miglioramenti LangServiceProvider"

**langbase-classes-requirements**

*Consolidated from: `langbase-classes-requirements.md`*
title: "LangBase Classes - Requisiti e Pattern"


<a id="navigation-consolidated-c183e8eabb"></a>

## navigation — Consolidated Documentation

Fonte `wiki/integrations/navigation-consolidated.md` · stato draft

<a id="navigation-consolidated-c183e8eabb-navigation-corrections"></a>
<a id="navigation-consolidated-c183e8eabb-navigation-translations-completion"></a>
<a id="navigation-consolidated-c183e8eabb-navigation-translations-fixes"></a>
<a id="navigation-consolidated-c183e8eabb-navigation-translations"></a>
<a id="navigation-consolidated-c183e8eabb-navigation-translationses"></a>

Testo uguale o quasi a [Correzioni Pattern '.navigation' - Gennaio 2025](raccolta-architettura.md#correzioni-navigation-pattern-a122e9f5de), [Navigation Translations Completion - Global Roadmap](raccolta-funzionalita-parte-a.md#navigation-translations-completion-a06df3509a), [Traduzioni con ".navigation" - Audit Completo 2025](raccolta-funzionalita-parte-b.md#traduzioni-navigation-8d14808a8f), [Correzioni Traduzioni Navigation - Modulo Lang](raccolta-funzionalita-parte-a.md#navigation-translations-fixes-19a5bdf97d), [translation — Consolidated Documentation](raccolta-conoscenza-parte-d.md#translation-consolidated-328be1128a), [Topic docs-naming](../argomenti/documentazione-e-agenti.md#docs-naming-cb23b72199). Originale: `git cat-file -p 2a49c559443bc4be3c984e29e4509af7df4d7f0e`. Pagina prima della riduzione: `git show f6c6bfbc93:laravel/Modules/Lang/docs/wiki/reference/raccolta-conoscenza-parte-b-sezione-2.md`.

Righe presenti solo qui:


**navigation-corrections**

*Consolidated from: `correzioni-navigation.md`*
title: "Correzioni Pattern '.navigation' - Gennaio 2025"

**navigation-translations-completion**

*Consolidated from: `navigation-translations-completion.md`*
title: "Navigation Translations Completion - Global Roadmap"

**navigation-translations-fixes**

*Consolidated from: `navigation-translations-fixes.md`*
title: "Correzioni Traduzioni Navigation - Modulo Lang"

**navigation-translations**

*Consolidated from: `navigation-translations.md`*
title: "Traduzioni con '.navigation' - Audit Completo 2025"

**navigation-translationses**

*Consolidated from: `navigation-translationses.md`*
title: "Correzioni Traduzioni Navigation - Modulo Lang"

<details><summary>Righe della copia precedente che non stanno altrove</summary>

~~~~~~text
# navigation: Consolidated Documentation
*Consolidated from: `navigation-corrections.md`*
~~~~~~

</details>


<a id="ottimizzazioni-consolidated-c37c53810b"></a>

## ottimizzazioni — Consolidated Documentation

Fonte `wiki/integrations/ottimizzazioni-consolidated.md` · stato draft

<a id="ottimizzazioni-consolidated-c37c53810b-ottimizzazioni-approfondite-modulo-lang"></a>
<a id="ottimizzazioni-consolidated-c37c53810b-ottimizzazioni-correzioni"></a>
<a id="ottimizzazioni-consolidated-c37c53810b-ottimizzazioni-lang"></a>
<a id="ottimizzazioni-consolidated-c37c53810b-ottimizzazioni-super-dry-kiss"></a>
<a id="ottimizzazioni-consolidated-c37c53810b-ottimizzazioni-superry-kiss"></a>

Testo uguale o quasi a [Ottimizzazioni Approfondite Modulo Lang - DRY + KISS](raccolta-funzionalita-parte-a.md#ottimizzazioni-approfondite-modulo-lang-d98635467f), [Ottimizzazioni Super DRY + KISS - Modulo Lang](raccolta-funzionalita-parte-a.md#ottimizzazioni-super-dry-kiss-4ca0d1a195), [Ottimizzazioni Modulo Lang](raccolta-funzionalita-parte-a.md#ottimizzazioni-lang-e425e08d88), [translation — Consolidated Documentation](raccolta-conoscenza-parte-d.md#translation-consolidated-328be1128a). Originale: `git cat-file -p edc490ae0eead9ba6e08aeabb3f918e6f96ec0bd`. Pagina prima della riduzione: `git show f6c6bfbc93:laravel/Modules/Lang/docs/wiki/reference/raccolta-conoscenza-parte-b-sezione-2.md`.

Righe presenti solo qui:

Consolidated from **5** individual files.

**ottimizzazioni-approfondite-modulo-lang**

*Consolidated from: `ottimizzazioni-approfondite-modulo-lang.md`*
title: "Ottimizzazioni Approfondite Modulo Lang - DRY + KISS"

**Ottimizzazioni Approfondite Modulo Lang - DRY + KISS**


**ottimizzazioni-correzioni**

*Consolidated from: `ottimizzazioni-correzioni.md`*
title: "Ottimizzazioni Correzioni"

**ottimizzazioni-lang**

*Consolidated from: `ottimizzazioni-lang.md`*
title: "Ottimizzazioni Modulo Lang"

**ottimizzazioni-super-dry-kiss**

*Consolidated from: `ottimizzazioni-super-dry-kiss.md`*
title: "Ottimizzazioni Super DRY + KISS - Modulo Lang"

**ottimizzazioni-superry-kiss**

*Consolidated from: `ottimizzazioni-superry-kiss.md`*
title: "Ottimizzazioni Super DRY + KISS - Modulo Lang"

<details><summary>Righe della copia precedente che non stanno altrove</summary>

~~~~~~text
# ottimizzazioni: Consolidated Documentation
~~~~~~

</details>


<a id="lang-purpose-c94f0ae039"></a>

## Lang — Scopo (Nota Second Brain 2026-10-06)

Fonte `wiki/lang-purpose.md` · stato draft

# Lang: Scopo (Nota Second Brain 2026-10-06)

## Funzione
Moduli `Lang` = internazionalizzazione / multi-lingua della piattaforma Fila5. Gestisce traduzioni, locale, file lang, selettori di lingua nell'UI.

- Namespace: `Modules\Lang\`
- Provider: `XotBaseServiceProvider` con `$name = 'Lang'` (obbligatorio, altrimenti boot fallisce "name is empty").
- Non è un modulo di correzione errori: è il dominio "lingua".
- Stato PHPStan: 0 errori.


<a id="log-4440800135"></a>

## Lang Wiki Activity Log

Fonte `wiki/log.md`

# Lang - Wiki Activity Log

## [2026-10-14] docs | Studio del codice e correzione degli ingressi

- Verificato: `__()` non scrive; il writer e' `SaveTransAction` via `AutoLabelAction` (acceso fuori dai test perche' `config('lang.save_missing_translations')` e' NULL a runtime); `TranslatorAdapter` non agganciato. README sostituito, `index.md` con 41 link ripuntati a `best-practices.md`/`api-reference.md`.
- Story: [2026-10-14-docs-lang-studio](raccolta-storie-e-requisiti-parte-a.md#docs-lang-studio-story-80369b26a8). Memoria: [nota di memoria](../../../../../bashscripts/ai/wiki/memories/docs-cms-lang-tenant-seo-studio.md)

## [2026-06-12] testing | TranslationFactory auto-increment id

- Pest coverage STORY-345 ha evidenziato `UNIQUE constraint failed: translations.id`.
- Fix: `TranslationFactory` non valorizza piu' `id`; la migration usa `$table->id()` e l'id resta al database.
- Nuova regola: [translation-factory-auto-increment-id](#translation-factory-auto-increment-id-77057f93d9).

## [2026-06-05] docs | HackerNoon harness: tips 001-022 in wiki locale

- Stub/checklist: second-brain → canon Xot, ai-harness, [hackernoon map](../../../../../docs/wiki/concepts/hackernoon-ai-coding-tips-progetto corrente-map.md), [llm-wiki.txt](../../../../../../bashscripts/tools/prompts/llm-wiki.txt) _(target mancante, verificato 2026-10-14)_
- GitHub: [#272](https://github.com/laraxot/platform/issues/272) / [D#273](https://github.com/laraxot/platform/discussions/273)

## [2026-05-11] Wiki Structure Created

- Created wiki structure: rules/, skills/, commands/, memories/, concepts/
- Created index.md for each section
- Created module index.md
- Ready for on-demand loading via QMD

## [2026-05-12] docs | lang wiki routing-first indicization

- riscritti `rules/index.md` e `skills/index.md` per esporre regole e skill realmente caricabili on-demand.
- aggiunte `rules/translation-key-governance.md` e `skills/translation-key-audit.md`.
- aggiornato `index.md` con focus operativo su chiavi, path e ownership delle traduzioni.


<a id="ai-methodologies-5abcdfd0c8"></a>

## AI Methodologies Handbook

Fonte `wiki/memories/ai-methodologies.md`

# AI Methodologies Handbook

This file is a DRY local index for AI workflows in this module or theme.

## Canonical Sources

- [OpenViking Integration Guide](../../../../../../docs/openviking-integration.md)
- [AI Methodologies Integration](../../../../docs/project/ai-methodologies-integration.md)
- [Root Docs Index](../../index.md)

## Local Workflow

1. Read the local docs index before changing anything in this module or theme.
2. Update the relevant local docs file.
3. Update the local docs index (`README.md`, `index.md`, or `00-index.md`).
4. Only then index the docs folder with OpenViking.
5. Use BMAD for requirements, GSD for execution, and Ralph Loop for longer autonomous iterations.

## OpenViking Rule

Do not duplicate installation or runtime setup here. Keep operational details only in the canonical guide and use this file as a local routing document.


<a id="index-ea9abe25cb"></a>

## Lang Module - memories Index

Fonte `wiki/memories/index.md` · stato draft

#### Purpose
Index for Lang module memories.

#### On-Demand Loading

```bash
qmd search "Lang memories" --limit 5
```

#### See Also
- [Root Trigger Map](../../../../../docs/wiki/rules/00-TRIGGER_MAP.md)
- [Root Wiki](../)

*Updated: 2026-05-11*


<a id="translation-study-guide-613259ee6a"></a>

## Translation Study Guide — Laravel Lang Module

Fonte `wiki/procedures/translation-study-guide.md` · stato draft

#### Context
This module handles Laravel application translations. Translation errors have occurred in past development cycles, requiring deeper understanding of spatie/laravel-translatable.

#### Study Resources

##### Primary Reference
- **Spatie Laravel Translatable** (v6): https://spatie.be/docs/laravel-translatable/v6/introduction
- **GitHub Repository**: https://github.com/spatie/laravel-translatable

#### Key Study Areas

1. **Model Setup**: How to configure translatable attributes on Eloquent models
2. **Data Structure**: Understanding translation storage (pivot table vs. JSON)
3. **Attribute Access**: Correct patterns for accessing translated fields
4. **Fallback Logic**: Handling missing translations and language fallbacks
5. **Query Filtering**: Scoping queries by language and translation content

#### Discipline

- Study the documentation thoroughly before implementing translation features
- Pay attention to version-specific behaviors (this guide targets v6)
- Test translation queries and edge cases (missing translations, null values, language switching)

#### Related Documentation
- Lang module README
- [Git Push Procedure](raccolta-strumenti.md#git-push-procedure-5491eaaf55)


<a id="index-2e6579d7e6"></a>

## lang — product

Fonte `wiki/product/_da-riconciliare/index.md` · stato superseded

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "INDEX"
issues: []
discussions: []
title: "Lang — Product"
module: lang
type: product
tags: [product, modules, lang]
created: 2026-08-24
updated: 2026-12-24
status: superseded
superseded_by: INDEX.md
~~~

</details>

Documentation for `lang` module categorized as **product**.

#### Files

- [`index.md`](#index-2e6579d7e6)
- [`product-strategy.md`](raccolta-funzionalita-parte-b.md#product-strategy-cf7b020e8f)
- [`strategy.md`](../product/_da-riconciliare/strategy.md)

---
*Generated by Phase 2e wiki consolidation*


<a id="purpose-0b0fc3f7dd"></a>

## Lang: scopo del modulo e come raggiungerlo meglio

Fonte `wiki/product/purpose.md` · stato superseded

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Lang: scopo del modulo e come raggiungerlo meglio"
type: concept
created: 2026-09-02
tags: [lang, purpose, traduzioni, label, filament, chiavi]
qmd: "lang scopo modulo traduzioni label placeholder helper text filament chiavi mancanti fallback"
updated: 2026-09-02
issues:
  # DA CREARE: `gh` non autenticato: mai numeri inventati.
  # gh issue create --repo provtv/module_lang_fila5 --title "<argomento del file>"
  - "https://github.com/provtv/module_lang_fila5/issues/"
discussions:
  # DA CREARE: vedi sopra.
  - "https://github.com/provtv/module_lang_fila5/discussions/"
status: superseded
superseded_by: ../purpose.md
~~~

</details>

Testo uguale o quasi a [Lang — perche' esiste](raccolta-funzionalita-parte-b.md#purpose-8379d77865). Originale: `git show f6c6bfbc93:laravel/Modules/Lang/docs/wiki/reference/raccolta-conoscenza-parte-b-sezione-2.md`.


<a id="purpose-cdcef9b403"></a>

## Lang — perche' esiste

Fonte `wiki/purpose.md` · stato active

Testo uguale o quasi a [Lang — perche' esiste](raccolta-funzionalita-parte-b.md#purpose-8379d77865). Originale: `git cat-file -p b5eb4d92a862d9ffa1a9545a179fc805669bd1a4`.


<a id="readme-en-08ffe3d403"></a>

## 🌐 Lang — English presentation

Fonte `wiki/readme-en.md` · stato draft

[![Domain-i18n](https://img.shields.io/badge/Domain-i18n-5E35B1.svg)](#readme-en-08ffe3d403)
[![Laravel 13](https://img.shields.io/badge/Laravel-12-red.svg)](https://laravel.com/)
[![Filament 5](https://img.shields.io/badge/Filament-5-ffab00.svg)](https://filamentphp.com/)
[![PHP 8.4+](https://img.shields.io/badge/PHP-8.4+-777BB4.svg)](https://php.net/)
[![PHPStan Level 10](https://img.shields.io/badge/PHPStan-Level%2010-brightgreen.svg)](https://phpstan.org/)
[![PSR-12](https://img.shields.io/badge/Code-PSR--12-blue.svg)](https://www.php-fig.org/psr/psr-12/)
[![Strict Types](https://img.shields.io/badge/PHP-strict__types-1-informational.svg)](#readme-en-08ffe3d403)
[![Laraxot Modules](https://img.shields.io/badge/Architecture-Modular-purple.svg)](#readme-en-08ffe3d403)
[![Current Platform](https://img.shields.io/badge/Platform-progetto corrente-008758.svg)](#readme-en-08ffe3d403)

> **Italian in UI, English in code.** Structured keys, no hardcoded `->label()` — i18n that scales across 20 modules.

---

#### Why it exists

Centralizes translations and Filament/Livewire label conventions.

#### Superpowers

- Cross-module LangServiceProvider
- Expanded label/placeholder/tooltip structure
- Multi-locale support
- Key sync and quality checks

#### Certifications

| Certification | Status |
|---------------|--------|
| PHPStan level 10 | Project target |
| `declare(strict_types=1)` | On new PHP code |
| Filament 5 + XotBase | Enterprise admin |
| PHPUnit / Pest tests | Module suite |
| Wiki documentation | `docs/` folder |

#### Join the team

Details matter: **every string in the right place**.

Frontoffice stack: **Tailwind · Alpine · Lit · DaisyUI · Flowbite · Filament v5** — see [STORY-133](../../../../docs/stories/STORY-133-frontend-stack-religion-tailwind-alpine-lit.md).

---

#### Documentation

| Language | Link |
|----------|------|
| 🇮🇹 Presentation | [../README.md](../../README.md) |
| 🇬🇧 Business card | This file |
| 📚 Technical wiki | [./](../) |

---

**Module** `lang` · **Laraxot** · **Current Platform** · PHPStan 10 · Filament 5


<a id="binary-assets-5ccd04f2ec"></a>

## Asset binari

Fonte `wiki/reference/binary-assets.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Asset binari"
module: lang
type: integration
tags: [integrations, modules, lang]
created: 2026-08-24
updated: 2026-08-24
qmd: "asset binari lang"
status: superseded
superseded_by: ../binary-assets.md
~~~

</details>

# Asset binari

Gli asset binari sono file normali del repository.

Regole:
- non aggiungere filtri o backend di storage esterno in `.gitattributes`;
- non committare file pointer al posto del contenuto reale;
- se un asset manca, recuperare il binario originale e committarlo direttamente;
- prima del push verificare che immagini, font, archivi e PDF siano contenuti reali.


<a id="case-conflicts-930cd08b1b"></a>

## Case-Insensitive File Conflicts

Fonte `wiki/reference/case-conflicts.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Case-Insensitive File Conflicts"
type: alias
status: superseded
canonical: "wiki/reference/cases.md"
qmd: "case-conflicts alias superseded"
~~~

</details>

# Case-Insensitive File Conflicts

Documento identico al canonico: [cases.md](#cases-7268c8eb89).

Canonico: `laravel/Modules/Lang/docs/wiki/reference/cases.md`. Qui non ci sono istruzioni: seguire il file collegato.


<a id="case-sensitivity-647850d90f"></a>

## Case Sensitivity Rules - Lang Module

Fonte `wiki/reference/case-sensitivity.md` · stato superseded

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Case Sensitivity Rules - Lang Module"
module: "Lang"
type: concept
tags: [filament4, migration]
created: 2026-07-14
updated: 2026-07-14
qmd: "filament4 migration"
related:
  - "../../italian-text-refined-audit-report.md"
status: superseded
superseded_by: ../../case-sensitivity.md
~~~

</details>

Testo uguale o quasi a [Case Sensitivity Rules - Lang Module](#case-sensitivity-rules-d47ca08baa), [Case Sensitivity Rules - Lang Module](raccolta-funzionalita.md#case-sensitivity-6d1d6d8ab7). Originale: `git show f6c6bfbc93:laravel/Modules/Lang/docs/wiki/reference/raccolta-conoscenza-parte-b-sezione-2.md`.


<a id="case-variant-collisions-55d9288471"></a>

## Collisioni di nome per sola differenza di maiuscole

Fonte `wiki/reference/case-variant-collisions.md` · stato superseded

<details><summary>Metadati della fonte</summary>

~~~yaml
bmad: true
module: Lang
title: "Collisioni di nome per sola differenza di maiuscole"
type: note
updated: 2026-10-08
tags: [docs, lang, wiki]
qmd: "collisioni di nome per sola differenza di maiuscole lang"
status: superseded
superseded_by: ../../case-variant-collisions.md
~~~

</details>

Testo uguale o quasi a [case variant collisions](raccolta-funzionalita.md#case-variant-collisions-c048a665e8). Originale: `git cat-file -p 31eef017012d290272a6c495d9bf18482b91f3a2`.


<a id="cases-7268c8eb89"></a>

## Case-Insensitive File Conflicts

Fonte `wiki/reference/cases.md`

# Case-Insensitive File Conflicts

Nel modulo `Lang` sono presenti i seguenti duplicati con differenze solo di maiuscole/minuscole:

- `Modules/Lang/docs`: `LOCALE_MANAGEMENT.md`, `locale_management.md`
- `Modules/Lang/docs`: `QUICK_REFERENCE.md`, `quick_reference.md`
- `Modules/Lang/docs`: `TRANSLATION_STRATEGIES.md`, `translation_strategies.md`
- `Modules/Lang/docs`: `TRANSLATION_PROCESS.md`, `translation_process.md`
- `Modules/Lang/docs`: `MCAMARA_IMPLEMENTATION_GUIDE.md`, `mcamara_implementation_guide.md`
- `Modules/Lang/docs/translations`: `README.it.md`, `readme.it.md`
- `Modules/Lang/docs/translations`: `README.es.md`, `readme.es.md`

È necessario mantenere una sola variante per ogni file (ad esempio quella con il prefisso maiuscolo già utilizzato per altri documenti globali) e rimuovere la duplicazione.


<a id="cms-link-7de4ef3d1f"></a>

## Collegamento al Modulo Cms

Fonte `wiki/reference/cms-link.md`

Testo uguale o quasi a [Topic cms-link](../argomenti/documentazione-e-agenti.md#cms-link-c5b24bc2a2). Originale: `git show f6c6bfbc93:laravel/Modules/Lang/docs/wiki/reference/raccolta-conoscenza-parte-b-sezione-2.md`.

Righe presenti solo qui:


**Punti di Integrazione**

- **AutoLabelAction**: Applicata automaticamente ai componenti Filament nel modulo Cms

**Collegamenti Bidirezionali**

- [Convenzioni Namespace Filament](../../Cms/project_docs/convenzioni-namespace-filament.md)
- [Lang Link nel modulo Cms](raccolta-funzionalita.md#lang-link-321cd99265)
- [Convenzioni Namespace Filament](../../Cms/project_docs/convenzioni-namespace-filament.md)
- [Lang Link nel modulo Cms](raccolta-funzionalita.md#lang-link-321cd99265)
- [Convenzioni Namespace Filament](../../Cms/project_docs/convenzioni-namespace-filament.md)
- [Lang Link nel modulo Cms](raccolta-funzionalita.md#lang-link-321cd99265)

**Nota Importante**

Quando aggiungi nuovi componenti Filament nel modulo Cms, ricorda di:
1. NON utilizzare mai `->label()` direttamente
2. Aggiungere le traduzioni appropriate nei file di lingua
3. Mantenere aggiornata la documentazione in entrambi i moduli

**Collegamenti tra versioni di cms-link.md**


**Punti di Integrazione**

- **AutoLabelAction**: Applicata automaticamente ai componenti Filament nel modulo Cms

**Collegamenti Bidirezionali**

- [Convenzioni Namespace Filament](../../../../Cms/docs/wiki/reference/raccolta-interfaccia.md#convenzioni-namespace-filament-24fe25af78)
- [Lang Link nel modulo Cms](../../../../Cms/docs/wiki/reference/raccolta-funzionalita-parte-a.md#lang-link-321cd99265)
- [Convenzioni Namespace Filament](../../../../Cms/docs/wiki/reference/raccolta-interfaccia.md#convenzioni-namespace-filament-24fe25af78)
- [Lang Link nel modulo Cms](../../../../Cms/docs/wiki/reference/raccolta-funzionalita-parte-a.md#lang-link-321cd99265)
- [Convenzioni Namespace Filament](../../../../Cms/docs/wiki/reference/raccolta-interfaccia.md#convenzioni-namespace-filament-24fe25af78)
- [Lang Link nel modulo Cms](../../../../Cms/docs/wiki/reference/raccolta-funzionalita-parte-a.md#lang-link-321cd99265)

**Nota Importante**

Quando aggiungi nuovi componenti Filament nel modulo Cms, ricorda di:
1. NON utilizzare mai `->label()` direttamente
2. Aggiungere le traduzioni appropriate nei file di lingua
3. Mantenere aggiornata la documentazione in entrambi i moduli

**Collegamenti tra versioni di cms-link.md**


<a id="common-translations-819b2b2b1a"></a>

## Errori comuni nei file di traduzione

Fonte `wiki/reference/common-translations.md` · stato superseded

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Errori comuni nei file di traduzione"
module: "Lang"
type: concept
tags: [REDUNDANCY, ANALYSIS]
created: 2026-07-14
updated: 2026-07-14
qmd: "redundancy analysis"
related:
  - "./italian-text-refined-audit-report.md"
status: superseded
superseded_by: ../../common-translations.md
~~~

</details>

Testo uguale o quasi a [Errori comuni nei file di traduzione](raccolta-diagnostica.md#common-translation-errors-d27ac5cbcb). Originale: `git cat-file -p 1d72e13d5c5d279790739d8c86270fed2e6a1824`.


<a id="translation-fallbacks-653557e9bc"></a>

## Chaos Monkey Translation Fallbacks (Lang)

Fonte `wiki/reference/translation-fallbacks.md`

Testo uguale o quasi a [Chaos Monkey Translation Fallbacks (Lang)](raccolta-conoscenza-parte-a.md#chaos-monkey-translation-fallbacks-cc122413ac). Originale: `git show f6c6bfbc93:laravel/Modules/Lang/docs/wiki/reference/raccolta-conoscenza-parte-b-sezione-2.md`.


<a id="resource-table-columns-05dd232eca"></a>

## Colonne delle Resource — verifica 2026-09-10

Fonte `wiki/resource-table-columns.md` · stato draft

#### Evidenze e decisioni

TranslationFile usa Sushi: getRows produce id, key, name, path, content; nessuna data di creazione. Distinguere file omonimi mediante key e path.

#### Contratto e verifica

Ogni getTableColumns restituisce array<string, Column>. Le colonne primarie supportano lettura e ricerca; metadati tecnici restano selezionabili. Nessun campo aggiunto senza evidenza nel modello e nello schema/produttore Sushi. QMD search tentato prima delle modifiche: indisponibile per incompatibilità ABI better-sqlite3 (127/147); consultati direttamente sorgenti e documentazione.


<a id="case-sensitivity-rules-d47ca08baa"></a>

## Case Sensitivity Rules - Lang Module

Fonte `wiki/rules/case-sensitivity-rules.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Case Sensitivity Rules - Lang Module"
module: "Lang"
type: rule
tags: [migrazione, filament, 4]
created: 2026-07-14
updated: 2026-07-14
qmd: "migrazione filament 4"
related:
  - "../../italian-text-refined-audit-report.md"
status: draft
~~~

</details>

# Case Sensitivity Rules - Lang Module

## Problema / Problem

**NON possono esistere file con lo stesso nome che differiscono solo per maiuscole/minuscole nella stessa directory.**

Riferimento completo: [Xot Module Case Sensitivity Rules](../../xot/docs/case-sensitivity-rules.md)

## File/Directory Rimossi da Lang Module

I seguenti file/directory sono stati eliminati perché violavano le regole:

```
✗ Removed: database/Migrations/ (entire directory)
✗ Removed: database/migrations/Migrations/ (nested anti-pattern: 2026-07-01)
✓ Kept:    database/migrations/ (flat, solo file .php)
```

Dettaglio incidente e verifica: [wiki/concepts/migration-path-canonical.md](raccolta-architettura.md#migration-path-canonical-44ac5f43c5).

## Convenzioni

### Directory Structure
- **Formato**: lowercase
- **Esempio**: `database/migrations/`
- ❌ **Errato**: `database/Migrations/`, `Database/Migrations/`, `database/migrations/Migrations/`

### Motivazione

Laravel usa la convenzione `database/migrations/` (lowercase) per:
1. Compatibilità con filesystem Unix/Linux
2. Standard della community
3. Compatibilità con Artisan commands (`php artisan make:migration`)

## Update Log

- **2025-11-04**: Removed `database/Migrations/` uppercase directory
- **2026-07-01**: Removed nested `database/migrations/Migrations/` (reintroduced per errore automazione in `f840e0cc0`; fix `247054abb`)


<a id="index-fb08723a83"></a>

## Rules — Lang Module Wiki

Fonte `wiki/rules/index.md` · stato superseded

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Rules Index"
type: "index"
tags: [rules, lang, translations, localization]
module: "Lang"
created: 2026-05-12
updated: 2026-12-24
qmd: "Lang rules translation governance factory auto increment id pest sqlite"
issues:
  - "https://github.com/laraxot/base_fixcity_fila5/issues/345"
discussions:
  - "https://github.com/laraxot/base_fixcity_fila5/discussions/273"
status: superseded
superseded_by: INDEX.md
~~~

</details>

Testo uguale o quasi a [Topic index](../argomenti/documentazione-e-agenti.md#index-eb31e6d9e2). Originale: `git cat-file -p bf3fef974a3ddd19c76513ccb6684bb1e45634de`.


<a id="translation-factory-auto-increment-id-77057f93d9"></a>

## Translation factory: auto-increment id

Fonte `wiki/rules/translation-factory-auto-increment-id.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Translation factory: auto-increment id"
type: rule
module: Lang
tags: [lang, pest, factory, sqlite, auto-increment]
created: 2026-06-12
updated: 2026-06-12
qmd: "Lang TranslationFactory auto increment id sqlite unique constraint randomNumber factory"
issues:
  - "https://github.com/laraxot/platform/issues/345"
discussions:
  - "https://github.com/laraxot/platform/discussions/273"
related:
  - ../../../../../docs/wiki/rules/testing-modules-pest.md
  - ../../../../../docs/wiki/bmad/architecture-phpunit-central-config.md
  - ../../../../../../docs/wiki/rules/testing-modules-pest.md
  - ../../../../../../docs/wiki/bmad/architecture-phpunit-central-config.md
status: draft
~~~

</details>

# Translation factory: auto-increment id

## Regola

`translations.id` e' creato con `$table->id()`, quindi `TranslationFactory` non deve valorizzare manualmente `id`.

Vietato:

```php
'id' => fake()->randomNumber(5),
```

Corretto: lasciare che sqlite/mysql assegnino l'id auto-increment.

## Perche'

Durante i run Pest coverage di STORY-345, `TranslationFactory` ha generato un `id` gia' presente nel database condiviso `database.sqlite`, causando:

```text
UNIQUE constraint failed: translations.id
```

Il problema non appartiene a PHPUnit/Pest: e' una factory che contraddice lo schema.

## Checklist

- Se la migration usa `$table->id()`, la factory non imposta `id`.
- Se serve un id specifico in un test, passarlo esplicitamente solo in quel test e garantire isolamento.
- Le factory devono produrre dati ripetibili senza dipendere da collisioni probabilistiche.

## Verifica

```bash
cd laravel
./vendor/bin/pest Modules/Lang/tests/ --configuration phpunit.xml --coverage --coverage-filter=Modules/Lang/app --only-summary-for-coverage-text --colors=never --compact
```


<a id="translation-key-governance-bd149a4360"></a>

## Translation Key Governance

Fonte `wiki/rules/translation-key-governance.md` · stato draft

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "translation key governance"
issues: []
discussions: []
title: "Translation Key Governance"
type: "rule"
tags: [translations, lang, filament, governance]
module: "Lang"
created: 2026-05-12
updated: 2026-10-22
status: draft
~~~

</details>

# Translation Key Governance

<!--
Harness: qmd + BMAD + agent wiki (Lang rules). Cambia comportamento agenti:
no stringhe FO hardcoded, no ->label(), owner vs pub_theme. File già
canone governance; aggiornamento FO/multilingua. User: «ricordati che il
sito e' in multilingua e le chiavi delle traduzioni seguono delle
convenzioni , fa tutto con bmad + second brain + filament blueprint».
-->

## Regola

Nel progetto Laraxot le traduzioni devono restare:

- nel modulo owner della business logic (`Modules/<Modulo>/lang/<locale>/`)
- chrome FO del tema in `Themes/<Tema>/lang/<locale>/` via `pub_theme::`
- sotto `lang/{locale}/...`, non `resources/lang/...`
- richiamate con chiavi semantiche, non con frasi inline
- presenti per `it`, `en`, `de`, `es` (fallback Laravel se manca una locale)

## Conseguenze operative

- **mai** usare frasi complete come chiavi di traduzione
- **mai** usare `->label()` come sorgente primaria delle label Filament
- **mai** stringhe UI hardcoded nei Blade FO (né italiano né altre lingue)
- le label devono essere risolte dal `LangServiceProvider` e dai file lingua
- se una funzionalita' appartiene a un modulo, la copy deve vivere nel modulo, non nel tema
- breadcrumb/nav/cta tema: `pub_theme::navigation.*` / `pub_theme::header.*.label`

## Pattern minimo corretto

```text
module::context.collection.element.type
```

Esempi:

- `user::auth.login.form.email.label`
- `user::auth.login.form.password.placeholder`
- `lang::translations.audit.summary.label`

## Path canonico

Per i moduli il path valido resta:

```text
laravel/Modules/<Module>/lang/<locale>/...
```

Non documentare come standard:

```text
laravel/Modules/<Module>/resources/lang/...
```

## Filament

Nei componenti Filament:

- evitare `->label()`, `->placeholder()`, `->tooltip()` hardcoded
- preferire chiavi modulo e risoluzione automatica via `LangServiceProvider`

## Vedi anche

- [laravel12-lang-path-rule](raccolta-conoscenza-parte-a.md#laravel12-lang-path-rule-fc6a31d3bd)
- [schema-conventions](../../../../../../docs/wiki/rules/schema-conventions.md)
- [filament-rules-summary](../../../../../../docs/wiki/rules/filament-rules-summary.md)
- FO chrome + URL: [frontoffice-link-conventions](../../../../Fixcity/docs/frontoffice-link-conventions.md)

<details><summary>Righe della copia precedente che non stanno altrove</summary>

~~~~~~text
- nel modulo owner della business logic
~~~~~~

</details>


<a id="schema-ea76a1bc83"></a>

## Wiki Schema

Fonte `wiki/schema.md`

# Wiki Schema - Lang

Istruzioni per l'LLM su come mantenere questa wiki.

## Struttura

```
docs/
├── wiki/
│   ├── index.md           # Catalogo
│   ├── log.md             # Registro
│   ├── schema.md          # Questo file
│   ├── concepts/          # Pattern, architettura
│   ├── entities/          # Modelli, azioni
│   ├── sources/           # Doc esterna
│   └── comparisons/       # Tabelle comparative
└── raw/                   # Sorgenti immutable
```

## Convenzioni

- File: kebab-case (es. `entity-user.md`)
- Frontmatter: title, description, tags, created
- Cross-ref: `[Link](../concepts/name.md)`
- NON modificare mai `docs/raw/`


<a id="mcamara-implementation-guide-652f85fd0e"></a>

## Guida all'Implementazione di mcamara/laravel-localization

Fonte `MCAMARA_IMPLEMENTATION_GUIDE.md` · stato superseded

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Guida all'Implementazione di mcamara/laravel-localization"
module: "Lang"
type: how-to
tags: [git, conflicts, resolution, summary]
created: 2026-07-14
updated: 2026-07-14
qmd: "git conflicts resolution summary"
related:
  - "./italian-text-refined-audit-report.md"
status: superseded
superseded_by: wiki/integrations/_da-riconciliare/mcamara-implementation-guide.md
~~~

</details>

<a id="mcamara-implementation-guide-652f85fd0e-panoramica"></a>
<a id="mcamara-implementation-guide-652f85fd0e-installazione"></a>
<a id="mcamara-implementation-guide-652f85fd0e-configurazione"></a>
<a id="mcamara-implementation-guide-652f85fd0e-gestione-delle-route"></a>
<a id="mcamara-implementation-guide-652f85fd0e-interruttore-di-lingua"></a>
<a id="mcamara-implementation-guide-652f85fd0e-traduzione-delle-route"></a>
<a id="mcamara-implementation-guide-652f85fd0e-gestione-della-cache"></a>
<a id="mcamara-implementation-guide-652f85fd0e-risoluzione-dei-problemi"></a>
<a id="mcamara-implementation-guide-652f85fd0e-best-practice"></a>

Testo uguale o quasi a [Guida all'Implementazione di mcamara/laravel-localization](raccolta-funzionalita-parte-a.md#mcaa-implementation-331cb2a0d8). Originale: `git show f6c6bfbc93:laravel/Modules/Lang/docs/wiki/reference/raccolta-conoscenza-parte-b-sezione-2.md`.


<a id="philosophy-0ecf9cd08d"></a>

## Lang Module Philosophy

Fonte `PHILOSOPHY.md` · stato stable

# Lang Module: A Philosophy of Localization

> **The Essence**: Italiano in UI, English in code. Structured keys, zero hardcoded labels in Filament, unified translations across 20 modular subsystems.

---

## RELIGIONE (i18n Dogmas)

The Lang module enshrines five immutable principles:

### 1. The PHP File Hierarchy is Sacred

Translations live in **native PHP arrays**, not databases, not JSON. Why?

- **Immutability by revision control**: Changes to translations are Git-tracked, audited, versioned.
- **Structure scales**: Nested keys allow context: `patient.profile.name.label` is unambiguous across modules.
- **Performance**: No database round-trips. Artisan can validate file syntax before deploy.
- **Simplicity**: A translator receives `/lang/en/patient.php`, edits values, returns it. No UI needed.

**Dogma**: Each module owns its `/lang/{locale}/` directory. Central sync ensures no island translations.

### 2. Three Sacred Languages

- **it**: Italian. The default, the homeland, the lingua franca of the UI.
- **en**: English. The lingua of code comments, error logs, developer docs, fallback.
- **de**: German. The proof that the system scales beyond 2 languages.

Exactly three. No more. No less. Locales are not a kitchen sink.

### 3. Fallback Chain is Law

```
User requests 'de' → German file found? YES → return German
User requests 'de' → German file found? NO → fallback to 'en' → English file found? YES → return English
User requests 'de' → German file found? NO → English file found? NO → return KEY (last resort)
```

**Dogma**: Never return untranslated keys to users in production. Either translate completely or fallback gracefully.

### 4. Filament Labels Resolve Automatically

The **LangServiceProvider** intercepts component `make('field_name')` and resolves:

```
TextInput::make('email')
  → looks for: it/user::field.email.label
  → looks for: it/user::field.email (shorthand fallback)
  → looks for: it/field.email.label (global)
  → returns: TextInput with label auto-set
```

No `->label('Email')` cluttering component definitions. **Write once, translate once.**

### 5. Missing Keys Are Recorded, Not Ignored

When a key is requested but not found, the **TranslatorAdapter** catches it, logs it to the database via **RecordMissingTranslationAction**, and proceeds with fallback. This creates a living audit trail of what remains untranslated.

---

## FILOSOFIA (Why Lang Exists)

### The Problem Lang Solves

In a 20-module Laravel platform:

- **FixCity**: admin, geo, survey, communication, analytics, reports, settings: each with their own UI.
- **Without Lang**: Each module hardcodes labels in Blade/Filament. Translators receive Blade files. Nightmarish.
- **With Lang**: Each module contributes `/lang/it/module.php`. Translators work with PHP arrays. Sync ensures consistency.

### Why Not Native Laravel Localization?

Laravel's default localization (`resources/lang/`) is:

- **Centralized to the core app**, not module-aware.
- **Weak on structure**: `trans('messages.welcome')` doesn't scale to 500+ keys per module.
- **Silent on fallback**: Returns the key if missing, cluttering UI.
- **Not Filament-integrated**: Filament components require explicit labels.

**Lang improves by**:

1. **Module ownership**: Each module manages its translations. No central bottleneck.
2. **Hierarchical keys**: `patient.profile.name.label` is self-documenting.
3. **Audited missing keys**: Missing translations are tracked and reported.
4. **Filament hooks**: Labels auto-resolve from files, not hardcoded.
5. **File sync**: Keeps all languages in sync structurally, even if translation lags.

### The Architecture Insight

Lang is a **facade over Laravel's translator**, not a replacement. It:

- Extends `Illuminate\Translation\Translator` via **TranslatorAdapter**.
- Respects Laravel's fallback chain but adds **database audit trail**.
- Works alongside **Spatie Translatable** for model-level multi-language attributes.

Two layers:

| Layer | Tool | Use Case |
|-------|------|----------|
| **UI/System Strings** | Lang (PHP files) | "Save", "Delete", validation messages, page titles |
| **Model Attributes** | Spatie Translatable + HasTranslations | Survey title (translatable in DB), product description, patient notes |

---

## POLITICA (Supported Languages & RTL Handling)

### Configured Locales

```php
'available_locales' => ['it', 'en', 'de'],
'default_locale' => 'it',
'fallback_locale' => 'en',
```

### Language Metadata

| Locale | Name | Native | Direction | Status |
|--------|------|--------|-----------|--------|
| `it` | Italiano | Italiano | LTR | Default, complete |
| `en` | English | English | LTR | Fallback, complete |
| `de` | Deutsch | Deutsch | LTR | Complete |

### RTL Support (Future)

The architecture **prepares for RTL** (e.g., Arabic, Hebrew):

- **No hardcoded `dir="ltr"`** in UI. Direction resolves from config.
- **Flag component** (`app/View/Components/Flag.php`) is locale-aware.
- **Config structure** allows per-locale metadata (not yet enabled).

**Current state**: LTR only. RTL requires:

1. Additional locales in config: `ar`, `he`.
2. Direction metadata per locale.
3. CSS alignment flips (Tailwind handles this).
4. Testing with native speakers.

---

## SCOPO (Purpose in FixCity)

The Lang module exists to serve a **20+ module healthcare platform** where:

- **Users in Italy, Germany, Austria** expect Italian, English, German UI.
- **Admin screens** (Filament) need consistent, professional labeling across all modules.
- **API responses** return localized validation messages, notifications, errors.
- **Reports, surveys, patient communications** are fully translatable.
- **Changelog, audit logs** stay in English for developer access.

**Specific FixCity responsibilities**:

1. **Quaeris integration**: Survey titles, chart labels, question translations.
2. **CMS integration**: Page content, menu titles, rich text descriptions.
3. **Email/Notification templates**: Multi-language messages, dynamic placeholders.
4. **Form validation**: 50+ validation rules, each translated to 3 languages.
5. **Admin UI**: 200+ Filament fields auto-labeled from translation files.

---

## ZEN (The Essence)

```
Italiano in UI. English in code.
```

This is the whole philosophy compressed:

- **End-user sees Italian**. Everything in the UI is Italian-first.
- **Developers write English**. Comments, variable names, docstrings, keys are in English.
- **Translators work once per release**. They receive PHP files, edit values, submit.
- **Scale is automatic**. Add a field, add a key, run sync, field is available in all 3 languages.

The system trusts that:

1. **Structure beats configuration**. A well-named key (`patient.profile.email.label`) is clearer than a dropdown menu.
2. **Files beat databases**. Translations are code, not user data. Git tracks them.
3. **Consistency beats flexibility**. All modules follow the same naming convention. Developers know where to look.

---

## LIBRERIE DA INSTALLARE (Dependencies)

### Required

1. **spatie/laravel-translatable** (v6.8+)
   - Model-level multi-language attribute storage.
   - Used by `HasStrictTranslations` trait.
   - Stores JSON in database columns: `title` becomes `{"it": "...", "en": "..."}`.

2. **spatie/laravel-queueable-action** (v3.0+)
   - Queues long-running translation operations.
   - Used by `SyncTranslationsAction`, `PublishTranslationAction`.
   - Decouples translation sync from HTTP request cycle.

### Optional (Future)

1. **google/cloud-translate** (v1.15+)
   - Auto-translation via Google Translate API.
   - Config flag: `auto_translate.enabled = false` (not yet enabled).
   - When enabled: `SyncTranslationsAction` auto-fills missing target languages.

2. **locale/helper** (custom)
   - Language detection from Accept-Language header, User-Agent, geolocation.
   - **Not yet bundled**. Future middleware: `SetLocaleFromRequest`.

3. **phpstan/phpstan** (v1.10+, dev-only)
   - Validates type coverage on Translation model.
   - Config: `paramTypeCoverage` level 100% for Lang module (current: 85%).

### Bundled (in packages/ folder)

1. **lara-zeus/spatie-translatable**
   - Filament integration for Spatie Translatable.
   - Provides form component: `TranslationEditor`.
   - Lives in `Modules/Lang/packages/lara-zeus/spatie-translatable/`.

---

## FUTURE IMPLEMENTAZIONI (Planned Features)

Based on config structure, these are roadmapped:

### 1. Auto-Translation Service

```php
'auto_translate' => [
    'enabled' => false,
    'provider' => 'google',
    'api_key' => null,
    'fallback_chain' => [
        'it' => ['en', 'de'],
        'de' => ['en', 'it'],
        'en' => ['it', 'de'],
    ],
    'quality_check' => true,
],
```

When enabled:

- New keys in Italian auto-translate to EN/DE via Google Translate API.
- Quality check runs: word count must stay within ±30% of source.
- Flagged for human review if quality suspect.

**Timeline**: Q4 2026 (pending API budget approval).

### 2. Advanced Missing Key Detection

Current: Keys are logged when requested but not found.

Planned:

- Artisan command: `php artisan lang:audit --module=Quaeris --threshold=90`
- Report: "Module Quaeris has 87% translation coverage. Missing: 15 keys in German."
- Dashboard widget in Filament showing coverage per module per language.

**Timeline**: Q3 2026.

### 3. Translation Memory / Glossary

Store a glossary of recurring terms (`patient_id`, `appointment`, `status`):

```php
$glossary = [
    'patient_id' => [
        'it' => 'ID Paziente',
        'en' => 'Patient ID',
        'de' => 'Patienten-ID',
    ],
];
```

Translator consults glossary before translating new strings. Ensures `patient_id` is always translated the same way, never as `paziente_numero` or `patient_numero`.

**Timeline**: Q2 2027.

### 4. RTL Support (Arabic, Hebrew, Farsi)

- Add locales `ar`, `he`, `fa` to config.
- Metadata: `'direction' => 'rtl'`.
- UI flips via Tailwind's `dir="rtl"` attribute.
- Validation messages adapt (e.g., date format).

**Timeline**: 2027 (pending business requirement).

### 5. Multi-Workspace Translations

Per-workspace language overrides:

```php
Workspace::find(1)->setSetting('language', 'de');
// This workspace sees all translations in German, ignoring user locale.
```

**Timeline**: Pending organization/multi-tenancy feature (roadmap TBD).

---

## COMPETITORS & INSPIRATIONS

### Spatie Translatable

**What it does**: Model-level multi-language attributes stored as JSON columns.

**Overlap**: None. Lang handles *UI strings*; Spatie handles *model data*.

**Lesson learned**: Separation of concerns is elegant. Don't conflate string translations with content translations.

### Laravel's Native Localization (`resources/lang/`)

**What it does**: File-based translations, centralized in the app, simple and proven.

**Why Lang extends it**:

- Laravel localization is monolithic. Lang is modular (each module owns `/lang/`).
- Laravel doesn't audit missing keys. Lang does (via database logging).
- Laravel requires explicit Filament labels. Lang auto-resolves them.

**Lesson learned**: Don't replace, extend. `TranslatorAdapter` inherits from Laravel's `Translator`.

### Gettext (`.po` / `.pot` files)

**What it does**: Standard translation format, supported by professional translation tools.

**Why Lang doesn't use it**:

- Gettext is verbose. A single translated string generates multiple lines in `.po`.
- Gettext is compiled (`.mo` files). Requires build step.
- PHP arrays are simpler, faster, and version-control-friendly.

**Lesson learned**: Simplicity over standards. PHP arrays are good enough and understood by all Laravel developers.

### i18next (JavaScript)

**What it does**: Client-side i18n for single-page apps, JSON-based, with namespaces and nesting.

**How Lang differs**:

- i18next is **client-heavy**. Translations are bundled with JS.
- Lang is **server-heavy**. Translator resolves on the server, sends rendered HTML.
- i18next is **JSON-native**. Lang is **PHP-native**.

**Lesson learned**: Server-side translation is simpler for server-rendered apps (Laravel Blade + Filament). Avoids exposing translation keys to users.

---

## BEST PRACTICES

### 1. Namespace by Module

Each module owns its namespace:

```php
// Modules/Patient/lang/it/patient.php
return [
    'profile' => [
        'name' => [
            'label' => 'Nome',
            'placeholder' => 'Inserisci nome',
            'help' => 'Nome completo del paziente',
        ],
    ],
];
```

Access: `__('patient::patient.profile.name.label')`.

**Why**: Avoids collisions. `patient.php` in module Patient is unambiguous.

### 2. Expand Keys for UI Components

Every Filament/Livewire component needs 3 keys: label, placeholder, help text.

```php
'field' => [
    '{field_name}' => [
        'label' => '...',
        'placeholder' => '...',
        'help' => '...',
    ],
],
```

The **AutoLabelAction** in Filament reads these automatically:

```php
TextInput::make('name')
  // Filament resolves: it/patient::field.name.label, placeholder, help
  // Result: TextInput is fully localized
```

### 3. Sync Before Deploy

Run before each release:

```bash
php artisan lang:sync --module=Patient --source=it --target=en,de
```

This ensures:

- All keys in Italian exist in English/German (even if empty).
- No orphaned keys.
- Consistent structure across languages.

### 4. Test Translations

Write tests for untranslated keys:

```php
test('patient module has all keys in german', function () {
    $de = include base_path('Modules/Patient/lang/de/patient.php');
    $it = include base_path('Modules/Patient/lang/it/patient.php');

    expect(count($de))->toBe(count($it));
});
```

Prevents silent partial translations.

### 5. Use Validation Messages from Files

Never hardcode validation messages:

```php
// WRONG
->rule('required', __('Obbligatorio'))

// RIGHT
->rule('required') // Resolves from lang/it/validation.php
```

Validation rules are language-agnostic. Let the translator handle the message.

### 6. Pluralization via trans_choice()

For counts:

```php
// lang/it/messages.php
return [
    'messages' => '{0} Nessun messaggio|{1} Un messaggio|[2,*] :count messaggi',
];

// In Blade
{{ trans_choice('messages.messages', $count) }}
// Output (count=0): "Nessun messaggio"
// Output (count=1): "Un messaggio"
// Output (count=5): "5 messaggi"
```

**Why**: Pluralization rules vary by language. English: `{1} item` vs `{2,*} items`. Italian: `{0} elementi|{1} elemento|[2,*] elementi`. Store the rule, not hardcoded conditions.

### 7. Comment Keys for Translators

```php
// File: lang/it/patient.php
return [
    'profile' => [
        'name' => [
            // Translator note: This is the patient's full legal name.
            // Max 100 chars. Used on ID card, reports.
            'label' => 'Nome Completo',
        ],
    ],
];
```

**Why**: Translators need context. A comment in the source file saves back-and-forth emails.

### 8. Lazy-Load Large Translation Files

For modules with 500+ keys:

```php
// Instead of loading all 500 keys:
$all = trans('patient');

// Load a subset:
$profile = trans('patient.profile');
```

Config enables `'lazy_loading' => true`. Only requested groups are loaded.

---

## BAD PRACTICES (Anti-Patterns)

### 1. Hardcoded Labels in Blade

```blade
<!-- WRONG -->
<label>{{ 'Email' }}</label>

<!-- RIGHT -->
<label>{{ __('patient::field.email.label') }}</label>
```

Hardcoded strings are invisible to translators. They slip into production untranslated.

### 2. Translation Keys That Change

```php
// WRONG: Key changes per release
'label_' . date('Y') => 'Label for Year ' . date('Y')

// RIGHT: Key is stable
'annual_label' => 'Annual Report Label'
```

Changing keys breaks existing translations. Keys are contracts.

### 3. Storing Translations in Database for System UI

```php
// WRONG
Translation::create([
    'key' => 'welcome_message',
    'locale' => 'it',
    'value' => 'Benvenuto',
]);

// RIGHT: Store in lang/it/messages.php
return [
    'welcome_message' => 'Benvenuto',
];
```

Database translations should be for **user-generated content** (posts, surveys), not **system UI** (buttons, labels). System UI is code.

### 4. Missing Fallback

```php
// WRONG: No fallback
$text = trans('patient.profile.title', [], 'de', false);
// Returns key if missing: "patient.profile.title" (visible to user, ugly)

// RIGHT: With fallback
$text = trans('patient.profile.title', [], 'de', true);
// Returns key if missing, then tries fallback 'en'
```

Always enable fallback. Users shouldn't see keys.

### 5. Mixing Languages in a Single File

```php
// WRONG
return [
    'name' => 'Nome',  // Italian
    'email' => 'Email',  // English (oops)
    'address' => 'Indirizzo',  // Italian
];

// RIGHT: One language per file
// lang/it/patient.php returns Italian
// lang/en/patient.php returns English
```

One language per file. Easy to spot inconsistencies.

### 6. Using Keys as Display Text

```blade
<!-- WRONG -->
{{ __('patient.profile.email.label') }} <!-- Outputs: "patient.profile.email.label" if missing -->

<!-- RIGHT: Always verify key exists -->
{{ __('patient.profile.email.label') ?? 'Email' }}
```

The `??` fallback is a safety net. Prevents ugly key-dumps in UI.

### 7. Not Syncing Before Translating

```bash
# WRONG: Translate without knowing what keys exist
translator$ nano lang/en/patient.php
translator$ (edits 10 keys, misses 5 new keys added yesterday)

# RIGHT: Sync first
admin$ php artisan lang:sync --module=Patient --source=en --target=de
translator$ nano lang/de/patient.php
translator$ (all keys are present, can't miss any)
```

Sync ensures translator works on a complete, consistent set.

---

## FALSE FRIENDS (Easy Mistakes)

### 1. Locale vs Language

| Term | Meaning | Example |
|------|---------|---------|
| **Locale** | Language + regional variant | `it_IT`, `en_US`, `de_AT` |
| **Language** | Just the language code | `it`, `en`, `de` |

**Lang uses**: Language codes only (`it`, `en`, `de`). No regional variants.

**Mistake**: Calling `setLocale()` with `it_IT` when code expects `it`.

**Fix**: In Lang, always use 2-letter codes.

### 2. Translation vs Localization

| Term | Meaning |
|------|---------|
| **Translation** | Converting text from one language to another |
| **Localization (L10n)** | Adapting UI, date/time format, currency, RTL, etc. for a region |

**Lang does**: Both. It translates strings AND provides hooks for locale-specific formatting (date/time, currency).

**Mistake**: Thinking Lang only handles text translation. It also handles cultural adaptation (via config).

### 3. Pluralization vs Plurals

| Term | Meaning |
|------|---------|
| **Pluralization rule** | Logic: how many forms? (English: 2; Polish: 4) |
| **Plural form** | The actual string (e.g., "1 item" vs "2 items") |

**Lang uses**: CLDR (Common Locale Data Repository) pluralization rules. English has 2 forms; Italian also has 2 forms; German has 2 forms.

**Mistake**: Thinking English plural logic works everywhere. Polish has: zero, one, few, many, other (5 forms).

**Fix**: Don't hardcode plural logic. Use `trans_choice()` and let Laravel handle CLDR rules.

### 4. Timezone vs Language

| Concept | Handled By |
|---------|------------|
| **Timezone** (e.g., UTC, CET, PST) | Laravel config, middleware, User model |
| **Language/Locale** (e.g., it, en) | Lang module |

**Mistake**: Setting timezone in the locale config. They're orthogonal.

```php
// WRONG
'timezone' => 'Europe/Rome',  // In lang.php config

// RIGHT
// lang.php handles languages
// app.php handles timezone
'timezone' => 'Europe/Rome',  // In config/app.php
```

### 5. Translation Files vs Translation Models

| Type | Storage | Use Case |
|------|---------|----------|
| **Translation files** (`lang/it/patient.php`) | Filesystem, versioned | System UI: buttons, labels, validation messages |
| **Translation models** (`Translation` Eloquent model) | Database, user-managed | User content: posts, surveys, reports (via Spatie Translatable) |

**Mistake**: Using the `Translation` model for UI strings.

**Fix**: UI strings live in files. Content lives in the database.

---

## COME USARLO (Usage Guide)

### A. Basic Translation in Blade

```blade
<!-- Get a translation -->
<p>{{ __('patient::messages.welcome') }}</p>

<!-- With parameters -->
<p>{{ __('patient::messages.greeting', ['name' => $patient->name]) }}</p>

<!-- Fallback if key missing -->
<p>{{ __('patient::messages.welcome') ?? 'Welcome' }}</p>
```

### B. Translation in Controller / Action

```php
namespace Modules\Patient\Http\Controllers;

class PatientController
{
    public function show(Patient $patient)
    {
        $title = __('patient::patient.profile.title');

        return view('patient.show', [
            'title' => $title,
            'patient' => $patient,
        ]);
    }
}
```

### C. Filament Auto-Label (No Hardcoding)

```php
namespace Modules\Patient\Filament\Resources\PatientResource;

use Filament\Forms;

class PatientForm
{
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name'),
                  // Automatically resolves it/patient::field.name.label
                  // No ->label('Nome') needed

                Forms\Components\TextInput::make('email'),
                  // Automatically resolves it/patient::field.email.label

                Forms\Components\Textarea::make('notes'),
                  // Automatically resolves it/patient::field.notes.label
            ]);
    }
}
```

### D. Using with Spatie Translatable (Model Attributes)

```php
namespace Modules\Survey\Models;

use Spatie\Translatable\HasTranslations;

class Survey extends BaseModel
{
    use HasTranslations;

    public array $translatable = ['title', 'description'];
}

// Usage
$survey = Survey::find(1);
$survey->setTranslation('title', 'it', 'Questionario Soddisfazione');
$survey->setTranslation('title', 'en', 'Satisfaction Survey');
$survey->setTranslation('title', 'de', 'Zufriedenheitsumfrage');
$survey->save();

// Retrieve
echo $survey->getTranslation('title', 'de');  // 'Zufriedenheitsumfrage'
```

### E. Syncing Translations Across Modules

```bash
# Sync Patient module: ensure all keys exist in EN and DE (source is IT)
php artisan lang:sync --module=Patient --source=it --target=en,de

# Sync all modules at once
php artisan lang:sync

# Sync with specific target language
php artisan lang:sync --module=Quaeris --target=de
```

### F. Validating Translation Completeness

```bash
# Check Patient module: all keys translated?
php artisan lang:validate --module=Patient

# Check all modules
php artisan lang:validate --all

# Report coverage percentage
php artisan lang:coverage
```

### G. Recording Missing Translations Manually

```php
use Modules\Lang\Actions\Translation\RecordMissingTranslationAction;

app(RecordMissingTranslationAction::class)->execute(
    key: 'patient::patient.profile.age.label',
    locale: 'it',
);
// This logs the missing key to the database for later translation.
```

### H. Fallback Chain in Action

```php
// User is set to German (de)
// But German file doesn't have the key

// Step 1: Look in de/patient.php
$result = trans('patient::patient.profile.title', [], 'de');
// Not found

// Step 2: Fallback to en/patient.php
// Found! Return English version.

// Step 3 (never reached): Return key
```

---

## COME INSTALLARLO (Installation Guide)

### Prerequisites

- Laravel 13+
- PHP 8.3+
- Filament 5 (optional, for admin UI)

### Step 1: Enable the Module

```bash
cd laravel
php artisan module:enable Lang
```

### Step 2: Run Migrations

```bash
php artisan migrate
```

Creates tables:

- `translations`: Record of all translation keys/values
- `translation_files`: File sync metadata
- `language_lines`: Missing key audit trail (optional)

### Step 3: Publish Config (Optional)

```bash
php artisan vendor:publish --provider="Modules\Lang\Providers\LangServiceProvider" --tag="config"
```

Copies config to `config/lang.php` (or edit `Modules/Lang/config/lang.php` directly).

### Step 4: Create Language Files

```bash
# Create structure
mkdir -p Modules/YourModule/lang/{it,en,de}

# Create base file in Italian
cat > Modules/YourModule/lang/it/yourmodule.php << 'EOF'
<?php

declare(strict_types=1);

return [
    'profile' => [
        'name' => [
            'label' => 'Nome',
            'placeholder' => 'Inserisci nome',
        ],
    ],
];
EOF
```

### Step 5: Sync to Other Languages

```bash
php artisan lang:sync --module=YourModule --source=it --target=en,de
```

Creates `Modules/YourModule/lang/en/yourmodule.php` and `de/yourmodule.php` with same keys (values empty, ready to translate).

### Step 6: Register in Service Provider (If Not Auto-Discovered)

```php
// Modules/YourModule/Providers/YourModuleServiceProvider.php

public function boot()
{
    $this->loadTranslationsFrom(
        base_path('Modules/YourModule/lang'),
        'yourmodule'
    );
}
```

### Step 7: Use in Blade

```blade
<label>{{ __('yourmodule::profile.name.label') }}</label>
<input placeholder="{{ __('yourmodule::profile.name.placeholder') }}" />
```

### Step 8: Filament Auto-Label (If Using Filament)

```php
// No extra setup needed
Forms\Components\TextInput::make('name')
  // Automatically looks for it/yourmodule::field.name.label, etc.
```

### Step 9: Test

```bash
# Check completeness
php artisan lang:validate --module=YourModule

# View coverage
php artisan lang:coverage
```

### Optional: Configure Auto-Translation (Q4 2026)

```php
// config/lang.php
'auto_translate' => [
    'enabled' => true,
    'provider' => 'google',
    'api_key' => env('GOOGLE_TRANSLATE_API_KEY'),
],

// .env
GOOGLE_TRANSLATE_API_KEY=your_api_key_here
```

Then run:

```bash
php artisan lang:auto-translate --module=YourModule
```

---

## COVERAGE ANALYSIS

### Current State

| Metric | Value | Status |
|--------|-------|--------|
| **Modules with Lang** | 20+ | Green |
| **Languages Supported** | 3 (IT/EN/DE) | Green |
| **Translation Completeness** | ~95% (IT), 85% (EN), 80% (DE) | Yellow |
| **Auto-Label Coverage** | 95% of Filament fields | Green |
| **Missing Key Audit** | Active (database logged) | Green |
| **Test Coverage** | 75% (unit + feature) | Yellow |
| **PHPStan Level** | 10 | Green |
| **Type Strictness** | 85% type coverage | Yellow |

### Bottlenecks

1. **German Translation Lag**
   - German translations often fall back to English.
   - Cause: Limited German speakers on team.
   - Fix: Hire translator for ongoing localization.

2. **Missing Keys in Edge Cases**
   - New Filament components sometimes lack label keys.
   - Cause: Developers forget to add keys before launching.
   - Fix: Pre-commit hook checks for missing keys.

3. **Spatie Translatable Type Safety**
   - `HasTranslations` returns `mixed`. PHPStan complains.
   - Cause: Spatie's return types are loose.
   - Fix: Use `HasStrictTranslations` trait (narrows return types).

### Future Metrics (2026-2027)

| Goal | Target | Timeline |
|------|--------|----------|
| Auto-translation API integrated | 100% new keys auto-translated | Q4 2026 |
| Translation memory | 99% consistency (glossary) | Q2 2027 |
| RTL support | 2+ RTL languages | 2027 |
| Type coverage | 100% | Q3 2026 |
| Test coverage | 95% | Q3 2026 |

---

## Summary: The Lang Philosophy Compressed

| Principle | Implementation |
|-----------|-----------------|
| **Dogma: Files are Law** | All translations live in `/lang/{locale}/` PHP arrays, versioned in Git. |
| **Dogma: Three Languages** | IT (default), EN (fallback), DE (proof of scale). No more, no less. |
| **Dogma: Auto-Label Filament** | Components resolve labels automatically. Zero hardcoded labels. |
| **Dogma: Audit Missing Keys** | Missing translations are logged to database, creating a living audit trail. |
| **Dogma: Modular Ownership** | Each module owns its `/lang/` directory. No central bottleneck. |
| **Pattern: Expand Keys** | Every field needs label, placeholder, help. `field.{name}.{type}` structure. |
| **Pattern: Sync Before Deploy** | Run `lang:sync` before each release. Ensures all languages have same structure. |
| **Anti-Pattern: Hardcoded Strings** | Never embed text in Blade/PHP. Always use translation keys. |
| **Anti-Pattern: Mixed Languages** | One language per file. Easy to spot errors. |
| **Tool: Spatie Translatable** | For model attributes (user-generated content), not system UI. |
| **Tool: Fallback Chain** | IT → EN → Key. Ensures users never see untranslated keys. |
| **Tool: File Sync** | `SyncTranslationsAction` keeps all languages in sync structurally. |

---

**Last Updated**: 2026-09-06
**Module Status**: Stable, production-ready
**Next Review**: Q4 2026 (post auto-translation release)


<a id="quick-reference-8d7c914644"></a>

## QUICK REFERENCE

Fonte `QUICK_REFERENCE.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "QUICK REFERENCE"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "QUICK REFERENCE"
issues: []
discussions: []
module: theme
topic: QUICK_REFERENCE
canonical: ../../../Themes/docs/shared-components/.gitkeep-Modules
status: superseded
superseded_by: quick_reference.md
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep-Modules


<a id="api-reference-2cd4e8db51"></a>

## 📚 **API Reference Modulo Lang - Laraxot**

Fonte `api-reference.md` · stato draft

Testo uguale o quasi a [📚 **API Reference Modulo Lang - Laraxot**](raccolta-storie-e-requisiti.md#api-reference-2b0f733bee). Originale: `git cat-file -p 8222595f9a31e5bfe5d7c67c2d118c93ab31519d`.


<a id="documentation-link-conventions-8cf755ace7"></a>

## Convenzioni per i Link nella Documentazione

Fonte `best-practices/documentation-link-conventions.md` · stato draft

Testo uguale o quasi a [Convenzioni per i Link nella Documentazione](raccolta-funzionalita.md#documentation-link-conventions-2120f25c55). Originale: `git cat-file -p 3289b331da7b2d76377d35d85ace6a1c0a26a754`.


<a id="best-practices-85c42c903f"></a>

## 📚 **Best Practices Modulo Lang - Laraxot**

Fonte `best-practices.md` · stato draft

Testo uguale o quasi a [📚 **Best Practices Modulo Lang - Laraxot**](raccolta-conoscenza-parte-a.md#best-practices-567ca02b1f). Originale: `git cat-file -p e26366a805f3dda0452185ed104bf482ae60f630`.


<a id="confidence-guidelines-610b14ddfd"></a>

## Massimizzare il livello di confidenza

Fonte `confidence-guidelines.md`

# Massimizzare il livello di confidenza

1. **Test automatizzati**: copertura >90%, includi test unitari, integrazione, e fine‑to‑end.
2. **CI/CD**: esegui tutti i test su ogni commit, blocca merge se falliscono.
3. **Analisi statica**: PHPStan, Psalm e Laravel Pint al livello massimo.
4. **Revisione del codice**: code‑review obbligatoria con checklist di qualità.
5. **Monitoraggio in produzione**: New Relic / Sentry per errori e performance.
6. **Documentazione**: mantieni aggiornati doc e changelog.
7. **Rollback rapido**: feature flags e versioni per tornare indietro.


<a id="confidence-guidelines-84640a1bd6"></a>

## Massimizzare il livello di confidenza

Fonte `confidence_guidelines.md` · stato superseded

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Massimizzare il livello di confidenza"
module: "Lang"
type: how-to
tags: [phpstan, level10, fixes, 1]
created: 2026-07-14
updated: 2026-07-14
qmd: "phpstan level10 fixes 1"
related:
  - "./italian-text-refined-audit-report.md"
status: superseded
superseded_by: confidence-guidelines.md
~~~

</details>

Testo uguale o quasi a [Massimizzare il livello di confidenza](#confidence-guidelines-610b14ddfd). Originale: `git show f6c6bfbc93:laravel/Modules/Lang/docs/wiki/reference/raccolta-conoscenza-parte-b-sezione-2.md`.


<a id="decision-log-bb8b5a454e"></a>

## Decision Log — Lang

Fonte `decision-log.md` · stato draft

<details><summary>Metadati della fonte</summary>

~~~yaml
type: decision-log
title: "Decision Log: Lang"
links: {github_issue: "#XXX", discussion: "#XXX"}
status: draft
updated: 2026-10-08
tags: [docs, lang]
qmd: "decision log   lang lang"
~~~

</details>

# Decision Log: Lang

## Decisions

### 2026-10-08: Riallineamento dell'intero modulo all'ultimo commit buono `acc43fc4`
- **Choose**: Confronto a tre vie dell'intero modulo (app, config, routes, resources, lang, database, tests) con `acc43fc4` (07/10 06:38), l'ultimo commit prima del re-import `f80d2ee6` (07/10 13:01).
- **Over**: Fermarsi ai 15 file della voce sotto, scelti con un confronto basato sul monorepo.
- **Because**: Ogni contenuto sovrascritto o eliminato e' stato verificato come gia' esistente prima del 07/10 (645 su 645).
  - 408 toccati solo dagli eventi del 07/10: contenuto da `acc43fc4`. Molti differivano solo nel permesso registrato nel commit.
  - 237 aggiunti solo dalle copie vecchie: eliminati. 218 sono `*.svg_Zone.Identifier` in `resources/svg/flag` (scarti Windows: le 266 bandiere restano, usate da `NationalFlagSelect`), altri `*_Zone.Identifier`, la cartella legacy `resources/lang`, `Http/Livewire/Lang/{Change,Switcher}` (ritirati il 21/09), `app/Filament/LangBasePanelProvider.php` (doppione di `app/Providers/Filament/LangBasePanelProvider.php`, quello usato).
  - Lavoro nuovo di Marco l'08/10 (story `2026-10-08-services-to-actions-lang`, commit `82ba42b3`, `a5317b55`): `TranslatorService` e `TranslatorAction` restano eliminati, i tre test che li usavano uniti a tre vie (conflitto in `LangFinalGapsTest` risolto con `TranslatorAdapter` di Marco). Nessun riferimento residuo alle due classi, nemmeno da altri moduli.
  - I 13 file del ripristino di stamattina erano gia' identici ad `acc43fc4` nel contenuto.
- **Verifica**: `php -l` pulito, nessun marcatore di conflitto; PHPStan su `Modules` senza errori in Lang; `php artisan about` si avvia. Pest prima/dopo a blocchi: nessun peggioramento, ma i test Lang falliscono tutti in entrambi gli stati con 0 asserzioni (`tests/Pest.php` del modulo non caricato lanciando dalla root), quindi non danno segnale.

### 2026-10-08: Ripristino dei file regrediti dal re-import del 07/10
- **Choose**: Ripristinare dallo stato del monorepo al 06/10 (`51570adf3`) 15 file: `lang/it/txt.php`, `lang/en/{txt,edit_translation_file,widgets,translations,nationalities,header,countries,auth,view_translation_file,lang_base_list_records,lang_base_edit_record,lang_base_create_record}.php`, `LanguageSwitcherWidget` e la sua vista.
- **Over**: Tenere le versioni portate dal commit `f80d2ee6` (07/10 13:01, senza genitori, 1918 file), re-import da una copia vecchia.
- **Because**: Confronto per chiave, non per righe (le righe gonfiano le perdite per la sola riformattazione): `en/txt.php` aveva perso 740 voci su 782, `en/edit_translation_file.php` 213 su 274, `it/txt.php` tornava alla chiave grezza `txt` al posto di "Testo"; le voci "nuove" erano solo il segnaposto vecchio `navigation.group => 'Missing Group'`. `LanguageSwitcherWidget` attuale coincideva con la versione del 10/09, prima della conversione a widget del 21/09. Nessun commit successivo al re-import tocca questi file. Criterio: contenuto attuale identico byte per byte a una versione più vecchia già sostituita; per ogni file controllata la storia completa (`--full-history`) per non perdere commit successivi.
- **Verifica**: `php -l`; PHPStan su `Modules` senza errori in Lang; test Lang prima/dopo identici.
## Open Questions


<a id="folio-volt-best-practices-c484da2994"></a>

## Laravel Folio + Volt - Best Practices and Patterns Analysis

Fonte `folio-volt-best-practices.md`

# Laravel Folio + Volt - Best Practices and Patterns Analysis

## Overview

Based on research of multiple Laravel Folio + Volt repositories and official documentation, this document outlines the best practices and patterns for implementing Folio + Volt in applications.

## Key Patterns Identified

### 1. File Structure
- **Pages Directory**: Folio automatically maps files in `resources/views/pages/` to routes
  - Example: `resources/views/pages/events.blade.php` → `/events`
  - Example: `resources/views/pages/events/[event].blade.php` → `/events/{event}`
- **Subdirectories**: Organize related pages in subdirectories (e.g., `resources/views/pages/auth/`)
- **Blade Components**: Store reusable UI components in `resources/views/components/`

### 2. Volt Component Structure
- Volt components can exist within Folio pages using the `@volt` directive
- Components can also be standalone files in `resources/views/livewire/` or custom mounted directories
- Single-file components combine PHP logic and Blade template

Example of a Volt component in a Folio page:
```blade
<?php
use App\Models\Event;
use function Livewire\Volt\{computed, mount};

$events = computed(fn () => Event::upcoming()->get());
?>

<x-layout>
    @volt('events-list')
        <div class="events-container">
            @foreach($this->events as $event)
                <div class="event-card">
                    <h3>{{ $event->title }}</h3>
                    <p>{{ $event->date }}</p>
                </div>
            @endforeach
        </div>
    @endvolt
</x-layout>
```

### 3. Authentication Patterns
- Apply middleware using the `middleware()` function within page files
- Common authentication routes: `login.blade.php`, `register.blade.php`, `verify.blade.php`
- Use `middleware(['auth', 'verified'])` for protected pages
- Authentication files typically located in `resources/views/pages/auth/`

### 4. Layout and Component Structure
- Create a main layout component (e.g., `resources/views/components/layout.blade.php`)
- Use anonymous Blade components for consistent page structure
- Implement a consistent navigation component that can be included across pages

### 5. Data Handling
- Use `computed()` for data that should be cached until dependencies change
- Use `state()` for reactive properties
- Use `mount()` for initialization logic when component loads
- Sushi package can be used for dummy data in development

### 6. Middleware Application
Middleware can be applied in multiple ways:
- Per page: `middleware(['auth'])` inside the page file
- Per directory: Using Folio path configuration with middleware
- Globally: Through Laravel's HTTP kernel

Example:
```php
<?php
use function Laravel\Folio\middleware;

middleware(['auth', 'verified']);
```

### 7. Naming and Routing Conventions
- Folio automatically creates routes based on file names
- Use `[parameter].blade.php` for route parameters (e.g., `[event].blade.php` → `/events/{event}`)
- Use `[...wildcard].blade.php` for wildcard parameters
- Use `index.blade.php` for default page in a directory (e.g., `events/index.blade.php` → `/events`)

### 8. Component Organization
- Reusable components go in `resources/views/components/`
- Page-specific interactive elements can use inline `@volt` directive
- Complex reusable components can be full Livewire class components

## Best Practices Summary
1. Keep page logic minimal and focused
2. Use computed properties for data that doesn't change frequently
3. Apply appropriate middleware for access control
4. Organize files in a logical directory structure
5. Use consistent layouts across the application
6. Leverage Laravel's built-in authentication features
7. Take advantage of route caching with `php artisan route:cache`
8. Use type hints and return types where possible for better code quality

## References
- Laravel Folio Documentation: https://laravel.com/docs/folio
- Laravel Volt Documentation: https://livewire.laravel.com/docs/volt
- Jason Beggs Laravel News Example: https://github.com/jasonlbeggs/laravel-news-volt-folio-example
- Genesis Starter Kit: https://github.com/thedevdojo/genesis

## Date
2025-11-29
2025-11-29
[DATE]
[DATE]
[DATE]
[DATE]
2025-11-29
2025-11-29


<a id="guida-migrazione-step-by-step-43b16640f8"></a>

## Guida Migrazione Step By Step

Fonte `guida-migrazione-step-by-step.md`


<a id="laravel-localization-best-practices-98c1bc6366"></a>

## LaravelLocalization - Best Practices

Fonte `laravel-localization-best-practices.md`

# LaravelLocalization - Best Practices

## Overview

This document describes the correct usage of `mcamara/laravel-localization` package following the official documentation.

## Installation & Configuration

### Middleware Registration

Register in `bootstrap/app.php`:

```php
->withMiddleware(function (Middleware $middleware) {
    $middleware->alias([
        'localize' => \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRoutes::class,
        'localizationRedirect' => \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRedirectFilter::class,
        'localeSessionRedirect' => \Mcamara\LaravelLocalization\Middleware\LocaleSessionRedirect::class,
    ]);
})
```

### Config File

```php
// config/laravellocalization.php
return [
    'supportedLocales' => [
        'it' => ['name' => 'Italian', 'native' => 'italiano'],
        'en' => ['name' => 'English', 'native' => 'English'],
    ],
    'hideDefaultLocaleInURL' => false,
    'useAcceptLanguageHeader' => true,
];
```

## Route Groups

### Traditional Routes (web.php)

```php
Route::group([
    'prefix' => LaravelLocalization::setLocale(),
    'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localize']
], function () {
    Route::get('/', fn() => view('home'));
    Route::get('/about', fn() => view('about'));
});
```

### Folio Routes (Service Provider)

For Folio, the locale is set via middleware:

```php
// In FolioVoltServiceProvider
$base_middleware[] = \Modules\Cms\Http\Middleware\SetLocaleFromUrl::class;
$base_middleware[] = LocaleSessionRedirect::class;
$base_middleware[] = LaravelLocalizationRedirectFilter::class;

// Then register Folio paths
foreach ($supportedLocales as $locale) {
    Folio::path($theme_path)
        ->uri($locale)
        ->middleware(['*' => $base_middleware]);
}
```

## Helpers Reference

### Correct Methods

| Task | Correct Usage |
|------|---------------|
| Localize link | `LaravelLocalization::localizeUrl('/path')` |
| Get URL for locale | `LaravelLocalization::getLocalizedURL('en', '/path')` |
| Language switcher | `LaravelLocalization::getLocalizedURL($code, null, [], true)` |
| Current locale | `LaravelLocalization::getCurrentLocale()` |
| Supported locales | `LaravelLocalization::getSupportedLocales()` |
| Get locales keys | `array_keys(config('laravellocalization.supportedLocales'))` |

### Incorrect Usage

```php
// ❌ WRONG - Method doesn't exist
LaravelLocalization::getSupportedLocalesKeys()
LaravelLocalization::getSupportedLanguagesKeys()

// ✅ CORRECT - Get keys from config
array_keys(config('laravellocalization.supportedLocales'))
```

## Blade Templates

### Links

```blade
{{-- ✅ CORRECT --}}
<a href="{{ LaravelLocalization::localizeUrl('/events') }}">Events</a>
<a href="{{ LaravelLocalization::localizeUrl('/login') }}">Login</a>

{{-- ❌ WRONG - Hardcoded locale --}}
<a href="/it/events">Events</a>
```

### Language Selector

```blade
@foreach(LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
    <a href="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}"
       rel="alternate"
       hreflang="{{ $localeCode }}">
        {{ $properties['native'] }}
    </a>
@endforeach
```

### Forms

```blade
{{-- ✅ CORRECT - Localized action prevents POST→GET redirect --}}
<form action="{{ LaravelLocalization::localizeUrl('/login') }}" method="POST">

{{-- ❌ WRONG - Will cause MethodNotAllowedHttpException --}}
<form action="/logout" method="POST">
```

## Testing

### PHPUnit

```php
use Mcamara\LaravelLocalization\LaravelLocalization;

protected function refreshApplicationWithLocale(string $locale): void
{
    self::tearDown();
    putenv(LaravelLocalization::ENV_ROUTE_KEY . '=' . $locale);
    self::setUp();
}

public function test_homepage_en()
{
    $this->refreshApplicationWithLocale('en');
    $response = $this->get('/en');
    $response->assertStatus(200);
}
```

### Pest

```php
function refreshApplicationWithLocale(string $locale): void
{
    test()->tearDown();
    putenv(LaravelLocalization::ENV_ROUTE_KEY . '=' . $locale);
    test()->setUp();
}

test('homepage responds in english', function () {
    refreshApplicationWithLocale('en');
    $this->get('/en')->assertStatus(200);
});
```

## Common Issues

### POST not working
- Cause: Form action not localized, causes redirect POST→GET
- Fix: Use `LaravelLocalization::localizeUrl('/action')`

### Validation messages in wrong locale
- Cause: Form returns to default locale after redirect
- Fix: Localize form action URL

### MethodNotAllowedHttpException
- Cause: POST redirect changes to GET
- Fix: Always localize action URLs

## References

- [Official Documentation](https://github.com/mcamara/laravel-localization)
- [Laravel 11 Middleware Setup](https://github.com/mcamara/laravel-localization#register-middleware)
