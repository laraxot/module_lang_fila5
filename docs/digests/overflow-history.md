---
title: "Overflow history (ceiling 100)"
type: digest
status: active
qmd: "digest ceiling 100 overflow-history"
---

# Overflow history (ceiling 100)

Overflow force-cap: 66 file oltre target 100.

### `ARCHITECTURE.md` — Lang Module — Architecture

# Lang Module — Architecture

## Purpose
Translation and localization management module

## Core Components

**Models:**
- `BaseModelLang` —
- `LanguageLine` —
- `Translation` —

**Actions:**
- `SyncTranslationsAction` —
- `ValidateTranslationsAction` —

**Filament Resources:**
- `LangResource` — Main admin resource

## Database Schema

### `CONSOLIDATION-PLAN.md` — Lang Module Docs Consolidation Plan


# Lang Module Docs Consolidation Plan

**Phase:** 2d Aggressive Merge  
**Current:** 579 total files (339 .md at root)  
**Target:** ≤30 files at root  
**Strategy:** Delete duplicates → Consolidate by topic → Move research to wiki/

## Quick Stats

| Category | Current | Target | Action |
|----------|---------|--------|--------|
| Translation files | 65 | 4 | Consolidate by topic |
| Conflict resolution | 17 | 1 | Unified guide |
| Validation | 4 | 2 | Keep both, complementary |
| PHPSTAN | 3 | 2 | Merge fixes into L10 |
| Duplicates (kebab/snake) | ~40 | 0 | Delete all snake_case |
| Obsolete (Italian) | 9 | 0 | Delete all |
| Root .md files | 339 | ~24 | Consolidate |
| **Total files** | **579** | **~150** | **74% reduction** |

### `METODI-DUPLICATI-ANALISI.md` — Metodi Duplicati — Analisi Lang


# Metodi Duplicati — Analisi Lang

Elenco dei metodi duplicati (cross-file e cross-modulo) che coinvolgono il modulo **Lang**, estratti dal report globale generato da `/tmp/metodi_duplicati_domain_report.md`.

## Metodo: `before` (14 occorrenze)

**Moduli coinvolti:** Activity, Gdpr, Job, Lang, Media, Performance, Progressioni, Setting, Sigma, Tenant, UI, User, Xot

**File in Lang:**

- `./laravel/Modules/Lang/app/Models/Policies/LangBasePolicy.php`

[Riflessione: Presente in 13 moduli diversi — forte candidato per refactoring in trait/modulo Xot o helper condiviso]

---

## Metodo: `get` (11 occorrenze)

**Moduli coinvolti:** Lang, Media, Notify, Seo, Xot

### `MIGRATIONS.md` — Migrations — Lang Module


# Migrations — Lang Module

Questo documento descrive le migrazioni nel modulo Lang e come mantengono la conformità con il pattern XotBaseMigration.

## Philosophy

Nel modulo Lang, ogni modello database-backed ha esattamente una migrazione corrispondente:

| Model | Migration | Status |
|-------|-----------|--------|
| `LanguageLine` | `2024_03_20_000001_create_language_lines_table.php` | ✅ DB-backed |
| `Post` | `2026_01_21_211814_create_posts_table.php` | ✅ DB-backed |
| `Translation` | `2026_01_21_211815_create_translations_table.php` | ✅ DB-backed |
| `TranslationFile` | *none* (uses Sushi trait) | ✅ In-memory |

**Parity Rule**: `TranslationFile` estende `BaseModel` con il trait `Sushi` (in-memory model), quindi non richiede una migrazione. Le 3 migrazioni coprono interamente i 3 mo

### `PERFORMANCE-OPTIMIZATION.md` — Performance Optimization — Module **Lang**


# Performance Optimization — Module **Lang**

## Ottimizzazioni Applicate

### 1. On-Demand Loading (principale)

**Prima**: Bootstrap caricava tutte le rules (50K+ token)
**Dopo**: Carico solo what's needed (~2K startup)

\`\`\`diff
- 150+ rules embeddate in AGENTS.md
+ 0 rules embeddate — tutte on-demand
\`\`\`

### 2. Cache Esterna al Repo

\`\`\`diff
- .cache/ (8KB nel repo)
+ ~/.cache/qmd-cache/ (fuori da git)

### `PRODUCT-LAUNCH-PLAN.md` — Lang Module - Product Launch Plan

# Lang Module - Product Launch Plan

**Module:** Lang  
**Version:** 1.0.0  
**Last Updated:** March 12, 2026  
**Owner:** Product Team

---

## Launch Objectives

1. **Product:** Deploy multi-language support
2. **Coverage:** Support 2 languages (EN, ES)
3. **User:** Auto-detect and switch language
4. **Quality:** 90%+ translation accuracy

---

## Pre-Launch Checklist


### `PRODUCT-ROADMAP.md` — Lang Module - Product Roadmap

# Lang Module - Product Roadmap

**Module:** Lang  
**Version:** 1.0.0  
**Last Updated:** March 12, 2026  
**Owner:** Product Team  
**Status:** In Development

---

## Vision Statement

To provide **comprehensive internationalization (i18n) and localization (l10n) capabilities** that enable seamless multi-language experiences, making the platform accessible to users worldwide.

### Vision Pillars

1. **Global Reach:** Support all major languages
2. **Quality Translations:** Accurate, natural translations
3. **Easy Management:** Simple translation workflows
4. **Auto-Detection:** Smart language selection

### `PRODUCT-STRATEGY.md` — Lang Module - Product Strategy

# Lang Module - Product Strategy

**Module:** Lang  
**Version:** 1.0.0  
**Last Updated:** March 12, 2026  
**Owner:** Product Team

---

## Executive Summary

The Lang module enables global accessibility through comprehensive internationalization, allowing the platform to serve users in their preferred language.

---

## Market Analysis

### TAM / SAM / SOM

| Segment | TAM | SAM | SOM (2028) |

### `QUALITY-REPORT.md` — Quality Report — Lang


# Quality Report — Lang

Aggiornato: 2026-08-24. Rigenera con: `bashscripts/tools/quality-report.sh Lang`

| Metrica | Valore |
|---|---|
| File PHP (app/) | 62 |
| LOC app/ | 4552 |
| File test | 25 |
| LOC test | 4700 |
| Test/App LOC ratio | 103.3% |
| PHPStan (level max) |  |

## Come misurare la coverage Pest

```bash
cd laravel
XDEBUG_MODE=coverage php -d memory_limit=2G ./vendor/bin/pest Modules/Lang/tests \
  --coverage-text --colors=never

### `QUICK-REFERENCE.md` — QUICK-REFERENCE


See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep-Modules

### `REDUNDANCY-ANALYSIS.md` — REDUNDANCY-ANALYSIS

Redundancy analysis available: docs/analysis/redundancies/summary.md

### `SPRINT-PLANNING.md` — Lang Module - Sprint Planning

# Lang Module - Sprint Planning

**Module:** Lang  
**Sprint:** Sprint 1 (March 12-25, 2026)  
**Version:** 1.0.0

---

## Sprint Goal

Implement core internationalization system with multi-language support.

**Success Criteria:**
- ✅ Translation system working
- ✅ Language detection functional
- ✅ English and Spanish translations
- ✅ Fallback handling
- ✅ Test coverage >80%

---

### `TECH-SPEC.md` — Technical Specification - Lang Module

# Technical Specification - Lang Module

## Overview
Detailed technical implementation for the Lang module, covering models, actions, Filament resources, and integration touchpoints.

## Models

### Core Models
### `BaseModelLang`$
### `LanguageLine`$
### `Translation`$

Each model extends `XotBaseModel` and follows Laraxot conventions:
- UUID primary key
- Timestamps (created_at, updated_at)
- Soft deletes where applicable
- Cast attributes for JSON fields

## Actions


### `USER-RESEARCH.md` — Lang Module - User Research

# Lang Module - User Research

**Module:** Lang  
**Version:** 1.0.0  
**Last Updated:** March 12, 2026  
**Owner:** Product Team

---

## Research Goals

1. Understand language preferences
2. Identify translation quality expectations
3. Validate language switching UX
4. Determine regional variations

---

## Research Questions


### `api-reference.md` — 📚 **API Reference Modulo Lang - Laraxot**

# 📚 **API Reference Modulo Lang - Laraxot**

## 🎯 **Panoramica**

Questo documento fornisce la documentazione completa delle API del modulo Lang, seguendo i principi **DRY**, **KISS**, **SOLID**, **Robust** e **Laraxot**. Include tutti i metodi, classi e interfacce disponibili.

---

## 🏗️ **Architettura API**

### **Struttura Generale**
```
Lang Module API
├── Services
│   ├── TranslationService
│   ├── ValidationService
│   └── CacheService
├── Commands
│   ├── ValidateCommand
│   ├── CacheCommand

### `architecture/autolabel-flow-complete.md` — AutoLabel Flow - Analisi Completa del Flusso

# AutoLabel Flow - Analisi Completa del Flusso

**Data**: 2026-01-09
**Data**: 2026-01-09
**Tipo**: Documentazione Tecnica Approfondita
**Audience**: Sviluppatori che devono comprendere il meccanismo interno

---

## 📋 Indice

1. [Overview](#overview)
2. [Flusso Step-by-Step](#flusso-step-by-step)
3. [Componenti Coinvolti](#componenti-coinvolti)
4. [Esempio Pratico Completo](#esempio-pratico-completo)
5. [Edge Cases e Fallback](#edge-cases-e-fallback)
6. [Performance e Caching](#performance-e-caching)

---


### `architecture/structure.md` — Modulo Lang

# Modulo Lang

Data: 2025-04-23 19:09:56

## Informazioni generali

- **Namespace principale**: Modules\\Lang
Modules\\Lang\\Database\\Factories
Modules\\Lang\\Database\\Seeders
- **Pacchetto Composer**: laraxot/module_lang_fila5
Marco Sottana
- **Dipendenze**: mcamara/laravel-localization ^2.2 spatie/laravel-sluggable * repositories type path url ../Xot type path url ../Tenant type path url ../UI autoload psr-4
- **Totale file PHP**: 103
- **Totale classi/interfacce**: 50

## Struttura delle directory

```

.git

### `architecture/translation-field-structure-complete.md` — Struttura Completa dei Campi di Traduzione - Standard Laraxot <nome progetto>

# Struttura Completa dei Campi di Traduzione - Standard Laraxot <nome progetto>

## Principi Fondamentali DRY + KISS

### Struttura Obbligatoria per Ogni Campo
Ogni campo di traduzione DEVE includere tutti questi elementi:

```php
<?php

declare(strict_types=1);

return [
    'fields' => [
        'field_name' => [
            'label' => 'Campo Label',                    // OBBLIGATORIO
            'placeholder' => 'Inserisci valore',        // OBBLIGATORIO
            'tooltip' => 'Suggerimento breve',          // OBBLIGATORIO
            'helper_text' => 'Testo di aiuto dettagliato', // OBBLIGATORIO
            'description' => 'Descrizione completa del campo', // OBBLIGATORIO

### `architecture/translation-structure-expanded.md` — Struttura Espansa per File di Traduzione - Progetto <nome progetto>

# Struttura Espansa per File di Traduzione - Progetto <nome progetto>

## Scopo
Definizione della struttura standard espansa per tutti i file di traduzione del progetto, seguendo i principi DRY/KISS per massima usabilità e manutenibilità.

## Principi DRY/KISS Applicati

### DRY (Don't Repeat Yourself)
- **Template standardizzato** per tutti i moduli
- **Struttura coerente** tra lingue diverse
- **Riutilizzo pattern** per campi simili

### KISS (Keep It Simple, Stupid)
- **Struttura prevedibile** e facile da navigare
- **Naming consistente** per tutte le proprietà
- **Documentazione chiara** per ogni elemento

## Struttura Standard Espansa

### Template Base per Campi

### `bmad/architecture/structure.md` — Modulo Lang

# Modulo Lang

Data: 2025-04-23 19:09:56

## Informazioni generali

- **Namespace principale**: Modules\\Lang
Modules\\Lang\\Database\\Factories
Modules\\Lang\\Database\\Seeders
- **Pacchetto Composer**: laraxot/module_lang_fila5
Marco Sottana
- **Dipendenze**: mcamara/laravel-localization ^2.2 spatie/laravel-sluggable * repositories type path url ../Xot type path url ../Tenant type path url ../UI autoload psr-4
- **Totale file PHP**: 103
- **Totale classi/interfacce**: 50

## Struttura delle directory

```

.git

### `bmad/architecture.md` — Architettura — Lang


# Architettura — Lang

Verificata sul codice il 2026-11-16 (72 PHP in `app/`, 0 Services). Sostituisce la versione precedente, che citava `ValidateTranslationsAction`, `LangResource` e `lang_table`: **nessuno dei tre esiste** ([audit P1-2](./audits/lang-audit.md#p1-2--documentazione-che-contraddice-il-codice)). Scopo: [purpose.md](./purpose.md).

## Componenti reali

| Strato | Elementi |
|---|---|
| Provider | `LangServiceProvider` (`boot` → `translatableComponents()`, `registerFilamentLabel()`), `EventServiceProvider` (`$listen` vuoto), `RouteServiceProvider`; `TranslatorTraitPhpstanProbe` (solo per PHPStan) |
| Risoluzione etichette | `Actions/Filament/AutoLabelAction` applicata da `configureUsing` a Field, Entry, Section, Column, BaseFilter, Step, Action |
| Lettura/scrittura file di 

### `bmad/audit.md` — Audit BMAD — Lang


# Audit BMAD — Lang

SSoT dettagliata (inventario, evidenze `path:line`, non-finding): [audits/lang-audit.md](./audits/lang-audit.md).

**Scopo in una frase:** Lang tiene fuori dal codice ogni parola che un utente legge: nessuna etichetta si scrive dentro una classe, si dichiara in un file di lingua ([purpose.md](./purpose.md)).

## Sintesi (2026-11-16)

| Metrica | Valore |
|---|---:|
| PHP `app/` / test PHP / `*Test.php` | 72 / 51 / 29 (ricontato 2026-11-19: 72 / 53 / 29) |
| Test | 51 |
| Resources | 2 |
| Actions / Services / Migration / Lang IT | 17 / 0 / 11 / 33 |
| Services | 0 |
| Policy `return true` | 2, solo in `LangBasePolicy::before()` (bypass `super-admin` / `lang::admin`) |
| Marker conflitto / `RefreshDatabase` / `dd()` | 0 / 0 / 0 |

| Models / Policy / Resource / Widget 

### `bmad/audits/lang-audit.md` — Audit approfondito — Lang


# Audit approfondito — Lang

## Metodo

Source-first (2026-11-16): inventario filesystem, `rg` su policy/marker/label,
lettura purpose esistente, PHPStan globale Modules già a 0 errori. Nessuna UI
inventata. Pest dichiarato solo se eseguito.

## Inventario misurato

| Area | Conteggio |
|---|---:|
| PHP in `app/` | 72 |
| Test PHP | 51 |
| Models (`app/Models/*.php`) | 7 |
| Policy files (approx) | 8 |
| Resource Filament | 2 |
| Actions | 17 |
| Services | 0 |

### `bmad/decision-log.md` — Decision log — Lang


# Decision log — Lang

Le voci di esempio fittizie del template precedente («Filament Widget invece di Livewire» e simili) sono state rimosse: non descrivevano il modulo.

| ID | Data | Stato | Decisione | Perché | Evidenza |
|---|---|---|---|---|---|
| D-4 | 2026-11-16 | PROPOSTA | Sostituire i 4 test "coverage" (2.248 r.) con test di comportamento (`AutoLabelAction`, `SaveTransAction`, policy) | Nominati per la percentuale; non proteggono lo scopo | `tests/Unit/Lang{HundredPercentCoverage,FinalGaps,CoverageGaps,CoverageBoost}Test.php` |
| D-3 | 2026-11-16 | **APERTA** | `Post` resta in Lang o esce? | Modello editoriale senza consumatori fuori da Lang; confine poco chiaro | `Models/Post.php`, `PostPolicy`, 5 migration, `PostSeeder` |
| D-2 | 2026-11-16 | **APERTA** | Tracker DB «chiavi m

### `bmad/epics.md` — Epics — Lang


# Epics — Lang

Sostituisce il template con segnaposto. Ogni epic nasce da un finding dell'[audit](./audits/lang-audit.md); formato: obiettivo, Acceptance (AC), task.

## E1 — Tracker «chiavi mancanti» (P1-1, D-2)

**Obiettivo:** una chiave mancante lascia una traccia affidabile, oppure il meccanismo morto sparisce.

- AC1: D-2 decisa dal committente (cablare o ritirare).
- AC2 (cablare): `registerTranslator()` chiamato da `boot()` con `TranslatorTrait` come unica versione; Pest: `trans('x::y.z')` assente → una riga in `translations`.
- AC2 (ritirare): via `TranslatorAdapter`, `RecordMissingTranslationAction`, `TranslatorTraitPhpstanProbe`, `Translation`/`LanguageLine` e relative migration additive di chiusura (mai `drop` senza approvazione dati).
- Task: lock, decisione, implementazione,

### `bmad/piano-miglioramento.md` — Piano di miglioramento — Lang


# Piano di miglioramento — Lang

Derivato dall'[audit](./audits/lang-audit.md).

## P0

1. Bonificare marker/conflict se presenti (ora: 0).
2. Chiudere policy troppo permissive (`return true` ≈ 2) con matrice ruolo×ability.
3. Blocchi sicurezza runtime (auth panel, mass assignment, export) con test negativi.

## P1

1. Portare Services (0) ad Actions Queueable dove applicabile.
2. Alzare copertura test (attuale 51 test / 72 app PHP).
3. Allineare Filament (resources=2) a XotBase* e traduzioni Lang.
4. Spezzare dipendenze inverse verso verticali peer se rilevate con `rg`.

## P2


### `bmad/purpose.md` — Scopo BMAD — Lang


# Scopo BMAD — Lang

## Lo scopo in una frase **Lang tiene fuori dal codice ogni parola che un utente legge: nessuna etichetta si scrive dentro una classe, si dichiara in un file di lingua.**

SSoT estesa: [../purpose.md](../purpose.md) se presente.

## Lo scopo in una frase

## Lo scopo in una frase

**Lang tiene fuori dal codice ogni parola che un utente legge: nessuna etichetta si scrive dentro una classe, si dichiara in un file di lingua.**

Il perché esteso (regola «niente `->label()`», chiave come ponte, direzioni di miglioramento) è nella SSoT del modulo: [../purpose.md](../purpose.md). Qui solo la sintesi BMAD e il confronto con il codice.

## Perché conta in una PA

I testi di un'applicazione pubblica li rivede chi non programma. Se l'etichetta vive nella classe, ogni correzione 

### `bmad/stories/quality-gates-phpstan-swarm-23.story.md` — PHPStan quality gate swarm — modulo Lang


# PHPStan quality gate swarm — modulo Lang

## Contesto

Swarm di 21 subagent paralleli (uno per Module/Theme) lanciato per eseguire
PHPStan su tutti i Modules/Themes del monorepo e sistemare le segnalazioni
reali, con BMAD + second brain per ogni modulo. Questo agente ha lavorato
esclusivamente su `laravel/Modules/Lang`.

## Stato git iniziale

```
cd laravel/Modules/Lang && git status --short --branch
## dev...laraxot/dev
```

Working tree pulito (nessun file modificato/non tracciato). Nessun
`.git/MERGE_HEAD`, nessun marker di conflitto. `git rev-parse --show-toplevel`
termina correttamente in `Modules/Lang` (repo indipendente, remoto

### `concepts/xotbase-never-extend-filament.md` — Mai `Filament\*` — sempre `Modules\Xot\Filament\...\XotBase*`


# Mai `Filament\*` — sempre `Modules\Xot\Filament\...\XotBase*`

Bridge on-demand. Contenuto canonico: [docs/wiki/rules/xotbase-critical-rules.md](../../../../docs/wiki/rules/xotbase-critical-rules.md).

## Zen (riassunto)

Nessuna classe in `Modules/Lang` estende una classe `Filament\...` direttamente.
Si estende sempre lo "specchio" in `Modules\Xot\Filament\...` allo stesso
percorso relativo (es. `Filament\Tables\Columns\ViewColumn` ->
`Modules\Xot\Filament\Tables\Columns\XotBaseViewColumn`). Se manca il
mirror, va creato in Xot prima di usarlo qui, mai come scorciatoia nel modulo.

Non pre-caricare questo file: leggi la fonte canonica solo quando il task lo richiede.

### `console-commands.md` — Console Commands - Lang Module

# Console Commands - Lang Module

## Panoramica
Il modulo Lang fornisce comandi console per la gestione delle traduzioni, inclusa conversione tra formati e ricerca di traduzioni mancanti.

## Comandi Disponibili

### ConvertTranslations
Converte file di traduzione tra formato PHP e JSON.

#### Funzionalità
- Conversione da PHP a JSON
- Conversione da JSON a PHP
- Gestione di traduzioni annidate
- Supporto per strutture complesse

#### Type Safety Implementata
```php
/**
 * @param array<string, mixed> $array

### `critical-rules/fields-file-is-mandatory.md` — Regola Critica: fields.php è OBBLIGATORIO

# Regola Critica: fields.php è OBBLIGATORIO

**Data**: 2026-01-09
**Data**: 2026-01-09
**Severità**: 🔴 **CRITICAL**
**Status**: ✅ **REGOLA ASSOLUTA**

---

## 🚨 La Regola

**Il file `fields.php` è OBBLIGATORIO per ogni modulo che ha Filament Resources.**

**NON è opzionale. NON può essere omesso. NON può essere sostituito.**

---

## 💡 Perché È Critico

### 1. AutoLabelAction Lo Cerca Per Primo

### `critical-rules/fields-key-litigation-round2.md` — FURIOUS LITIGATION: Why "fields" Key is SACRED and IMMUTABLE

# FURIOUS LITIGATION: Why "fields" Key is SACRED and IMMUTABLE

**Date**: 2026-01-09 (Round 2)
**Severity**: 🔴 **CRITICAL - NEAR MISS**
**File Almost Affected**: `Modules/User/lang/fr/authentication_log.php`
**Status**: ✅ **ERROR PREVENTED BY USER**

---

## 🔥 THE INCIDENT

I was about to remove (or considered removing) the `fields` key from a translation file. AGAIN.

**File in Question**:
```
Modules/User/lang/fr/authentication_log.php
```

**What I Almost Did**: Remove the `fields` nesting level, flattening the structure.


### `documentation_link_conventions.md` — Convenzioni per i Link nella Documentazione

# Convenzioni per i Link nella Documentazione

## Regole Fondamentali per i Link Markdown

### 1. Utilizzare Sempre Percorsi Relativi

I collegamenti nei file di documentazione devono **sempre** utilizzare percorsi relativi, mai percorsi assoluti.

✅ **CORRETTO**:
```markdown
[Regole Generali](../../Xot/docs/translations/translations.md)
[Best Practices](../TRANSLATION_KEYS_BEST_PRACTICES.md)
```

❌ **ERRATO**:
```markdown
[Regole Generali](/var/www/html/<directory progetto>/laravel/Modules/Xot/docs/translations.md)
[Best Practices](/var/www/html/<directory progetto>/laravel/Modules/Lang/docs/TRANSLATION_KEYS_BEST_PRACTICES.md)
```


### `filament-integration.md` — Integrazione di mcamara/laravel-localization con Filament

# Integrazione di mcamara/laravel-localization con Filament

## Indice
1. [Introduzione](#introduzione)
2. [Configurazione Iniziale](#configurazione-iniziale)
   - [Installazione di Filament](#installazione-di-filament)
   - [Configurazione di Laravel-Localization](#configurazione-di-laravel-localization)
3. [Traduzione delle Risorse Filament](#traduzione-delle-risorse-filament)
4. [Middleware per Filament](#middleware-per-filament)
5. [Plugin per la Gestione delle Lingue](#plugin-per-la-gestione-delle-lingue)
6. [Testing](#testing)
7. [Best Practice](#best-practice)
8. [Risoluzione Problemi](#risoluzione-problemi)

## Introduzione

L'integrazione di `mcamara/laravel-localization` con Filament richiede un approccio specifico per garantire che il pannello di amministrazione supporti corrett

### `git-conflict-resolution-31.md` — Audit collisioni Git committate in bashscripts


# Audit collisioni Git committate in bashscripts

Risoluzione deterministica per singolo blocco: lato non vuoto, superset, metadata `updated` più recente, quindi HEAD come spareggio conservativo.

| File | Blocchi | Decisioni | SHA-256 prima → dopo |
|---|---:|---|---|
| `laravel/Modules/Lang/docs/code-quality-improvement-report.md` | 1 | shorter_tiebreak=1 | `5baf0963b27d` → `b23a2ea4e1cc` |

### `lang-service-translation-updates.md` — Aggiornamento File di Traduzione Lang Service - 2025-01-06

# Aggiornamento File di Traduzione Lang Service - 2025-01-06
# Aggiornamento File di Traduzione Lang Service - 2025-01-06
# Aggiornamento File di Traduzione Lang Service - [DATE]
# Aggiornamento File di Traduzione Lang Service - [DATE]
# Aggiornamento File di Traduzione Lang Service - [DATE]
# Aggiornamento File di Traduzione Lang Service - [DATE]
# Aggiornamento File di Traduzione Lang Service - 2025-01-06
# Aggiornamento File di Traduzione Lang Service - 2025-01-06

## Panoramica
Aggiornamento completo dei file di traduzione per il servizio lingue del modulo Lang, applicando la regola critica per `helper_text` e implementando la struttura espansa completa.

## Modifiche Apportate

### 1. File Italiano (`lang/it/lang_service.php`)
- **Aggiunto** `declare(strict_types=1);`
- **Convertito**

### `laravel-localization.md` — Laravel Localization

# Laravel Localization

## Introduzione

Il pacchetto `mcamara/laravel-localization` offre un modo semplice per implementare la localizzazione in applicazioni Laravel. Questo documento analizza le funzionalità del pacchetto e suggerisce modifiche utili per il nostro progetto `<nome progetto>`.

## Funzionalità Principali

- **Gestione delle Lingue**: Supporta la gestione di più lingue tramite URL, sessioni o cookie.
- **Middleware**: Include middleware per il redirect basato sulla lingua.
- **URL Localizzati**: Genera URL specifici per ogni lingua supportata.
- **Route Tradotte**: Permette la traduzione dei parametri delle route.
- **Helper**: Fornisce funzioni helper per ottenere informazioni sulla lingua corrente e supportata.

## Analisi del Progetto `<nome progetto>`

Dopo aver analizz

### `lessons-learned/helper-text-empty-when-redundant.md` — `helper_text` vuoto quando coincide con la chiave del campo


# `helper_text` vuoto quando coincide con la chiave del campo

## L'errore che si è ripetuto (su scala)

In 410 file `lang/it/*.php` di 18 moduli diversi, questo pattern:

```php
'dal' => [
    'label' => 'dal',
    'placeholder' => 'dal',
    'helper_text' => 'dal',   // ← identico alla chiave 'dal'
    'description' => 'dal',
],
```

2805 occorrenze totali corrette.

## Perché è sbagliato


### `lessons-learned/php-array-one-key-per-line.md` — Array lang: una chiave per riga


# Array lang: una chiave per riga

## Errore

File `lang/**/*.php` con nested inline:

```php
'navigation' => ['label' => 'Dipendenti', 'icon' => 'heroicon-o-user'],
```

## Causa

`SaveTransAction` → `SavePhpArrayAction` usava `VarExporter::export()`, che compatta.

## Fix

Exporter custom in `Modules\Xot\Actions\Arr\SavePhpArrayAction`.  
Tool: `bashscripts/tools/expand-lang-arrays-one-key-per-line.php`.  
Always-on: `.cursor/rules/php-array-one-key-per-line.mdc`.  

### `lessons-learned/widget-namespaces-error.md` — Lesson Learned: Errore Namespace Widget di Autenticazione

# Lesson Learned: Errore Namespace Widget di Autenticazione

## ❌ **Errore Commesso**

Durante l'implementazione del `PasswordResetWidget`, ho usato erroneamente:
```php
protected static string $view = 'user::filament.widgets.auth.password-reset';
```

Invece del corretto:
```php
protected static string $view = 'pub_theme::filament.widgets.auth.password.reset';
```

**Nota**: La convenzione corretta usa la struttura gerarchica con punti (`.`) invece di trattini (`-`) per i namespace delle view.

## 🧠 **Analisi dell'Errore**

### Cause dell'Errore
1. **Automatismo**: Ho applicato automaticamente la logica "modulo = namespace modulo"

### `livewire-integration.md` — Integrazione di mcamara/laravel-localization con Livewire

# Integrazione di mcamara/laravel-localization con Livewire

## Indice
1. [Introduzione](#introduzione)
2. [Configurazione Iniziale](#configurazione-iniziale)
   - [Installazione di Livewire](#installazione-di-livewire)
   - [Configurazione di Laravel-Localization](#configurazione-di-laravel-localization)
3. [Middleware per Livewire](#middleware-per-livewire)
4. [Componenti Livewire Localizzati](#componenti-livewire-localizzati)
5. [Gestione dei Form](#gestione-dei-form)
6. [Testing](#testing)
7. [Best Practice](#best-practice)
8. [Risoluzione Problemi](#risoluzione-problemi)

## Introduzione

L'integrazione tra `mcamara/laravel-localization` e Livewire richiede un'attenzione particolare alla gestione dello stato dell'applicazione e al ciclo di vita dei componenti. Questa guida ti mostrerà

### `module-lang.md` — Modulo Lang

# Modulo Lang

## Informazioni Generali
- **Nome**: `laraxot/module_lang_fila5`
- **Descrizione**: Modulo per la gestione delle traduzioni e localizzazione
- **Namespace**: `Modules\Lang`
- **Repository**: https://github.com/laraxot/module_lang_fila5.git
- **Nome**: `laraxot/module_lang_fila3`
- **Descrizione**: Modulo per la gestione delle traduzioni e localizzazione
- **Namespace**: `Modules\Lang`
- **Repository**: https://github.com/laraxot/module_lang_fila3.git

### Versione HEAD

## Collegamenti ai Moduli

### Moduli con Traduzioni
- [Modulo Patient](../../Patient/docs/translations.md) - Traduzioni per il modulo paziente
- [Modulo User](../../User/docs/translations.md) - Traduzioni per la gestione utenti
- [Modulo UI](../../UI/docs/translations.md) - Traduzioni per i componenti UI

### `navigation-translations-audit.md` — Audit Traduzioni con ".navigation" - <nome progetto>

# Audit Traduzioni con ".navigation" - <nome progetto>

## Panoramica
Questo documento elenca tutte le occorrenze di chiavi di traduzione che contengono ".navigation" nei file di lingua dei moduli. Queste chiavi violano le regole di traduzione e devono essere sistematizzate secondo i principi DRY + KISS.

## Regola Violata
**MAI** usare chiavi o valori che terminano con `.navigation` nei file di traduzione. Le chiavi devono essere esplicite e localizzate.

## Occorrenze Trovate

### Modulo User

#### File: `/Modules/User/lang/it/device.php`
- **Linea 88**: `'label' => 'device.navigation',`
- **Linea 89**: `'group' => 'device.navigation',`
- **Linea 90**: `'icon' => 'device.navigation',`

#### File: `/Modules/User/lang/it/permission.php`
- **Linea 39**: `'label' => 'permission.navigation',`

### `navigation-translations-fixes.md` — Correzioni Traduzioni Navigation - Modulo Lang

# Correzioni Traduzioni Navigation - Modulo Lang

## Data Intervento
**2025-08-07** - Sistemazione traduzioni secondo regole DRY + KISS
**2025-08-07** - Sistemazione traduzioni secondo regole DRY + KISS
**[DATE]** - Sistemazione traduzioni secondo regole DRY + KISS

## Analisi File

### File: `lang/en/edit_translation_file.php`
**Status**: Verificato e conforme agli standard

## Verifica Audit Iniziale vs Stato Attuale

### Occorrenze Identificiate nell'Audit
L'audit iniziale aveva identificato 43 occorrenze problematiche nel file `edit_translation_file.php`, tuttavia la verifica diretta ha mostrato che:

1. **File già conforme**: Il contenuto attuale non presenta chiavi hardcoded con ".navigation"
2. **Struttura corretta**: Le traduzioni seguono già la struttura espansa appropriata
3. **L

### `packages/translations.md` — Traduzioni

# Traduzioni

## Pacchetti Utilizzati

### Core
- [spatie/laravel-translatable](https://github.com/spatie/laravel-translatable)
  - Gestione modelli tradotti
  - Supporto multilingua
  - Query builder

## Implementazione

### Modello Tradotto
```php
use Spatie\Translatable\HasTranslations;

class Post extends Model
{
    use HasTranslations;


### `pluralization-and-localization.md` — Plurale/Singolare e Localizzazione Date/Valute

# Plurale/Singolare e Localizzazione Date/Valute

## Pluralizzazione

### Uso di `trans_choice()` e `@choice()`
- Per messaggi che variano in base al conteggio, usa `trans_choice()` o la direttiva Blade `@choice()`.
- Sintassi tipica in PHP:
  ```php
  // lang/en/messages.php
  return [
      'newMessageIndicator' => '{0} You have no new messages|{1} You have 1 new message|[2,*] You have :count new messages',
  ];
  ```
- In Blade:
  ```blade
  @choice('messages.newMessageIndicator', $messagesCount)
  ```
- Sintassi delle regole plurali:
  - `{0}`: caso zero
  - `{1}`: caso singolare

### `prompt-rules-link.md` — Regola prompt condivisi

# Regola prompt condivisi

Per la regola universale sui prompt condivisi (bashscripts/prompts), vedi [Modules/Xot/docs/PROMPT_RULES.md](../../Xot/docs/rules/prompt-rules.md)
Per la regola universale sui prompt condivisi (bashscripts/prompts), vedi [Modules/Xot/docs/PROMPT_RULES.md](../../Xot/docs/rules/prompt-rules.md)
Per la regola universale sui prompt condivisi (bashscripts/prompts), vedi [Modules/Xot/docs/PROMPT_RULES.md](../../Xot/docs/rules/prompt-rules.md)
### Versione HEAD

### Versione Incoming

## Collegamenti tra versioni di PROMPT_RULES_LINK.md
* [PROMPT_RULES_LINK.md](../../../UI/docs/PROMPT_RULES_LINK.md)
* [PROMPT_RULES_LINK.md](../../../Lang/docs/PROMPT_RULES_LINK.md)
* [PROMPT_RULES_LINK.md](../../../Cms/docs/PROMPT_RULES_LINK.md)

## Collegamenti tra versioni di prompt_ru

### `quality-analysis.md` — Quality Analysis Report - Lang Module

# Quality Analysis Report - Lang Module
**Date**: 2025-11-11
**Date**: 2025-11-11
**Date**: [DATE]
**Date**: [DATE]
**Date**: [DATE]
**Date**: 2025-11-11
**Date**: 2025-11-11
**Analyst**: Claude Code
**Tools**: PHPStan Level 10, PHPInsights, PHPMD

---

## Executive Summary

The Lang module has been analyzed using three quality assurance tools:
- **PHPStan Level 10**: ✅ **PASS** (1 error fixed)
- **PHPInsights**: 79/100 Code quality
- **PHPMD**: Multiple design and complexity issues identified


### `redundancy-audit-.md` — Lang redundancy audit 2026-05-21


# Lang redundancy audit 2026-05-21

Static metrics: 1816 files scanned, 25 case-only groups, 294 duplicate hash groups, 0 duplicate FQCN.

Findings:
- Heavy docs duplication: locale management, quick reference, translation strategies/process, implementation guide, and archive/historical copies.
- `docs/archive` and `docs/translations/archive` duplicate active translation docs.
- Migration directory case-only duplicate: `database/Migrations` vs `database/migrations`.
- Docs index variants include `INDEX.md`/`index.md` and `00-INDEX.md`/`00-index.md`.

Risk:
- Lang is foundational; stale translation rules can propagate wrong patterns across modules.
- Migration case-only duplicate is high-risk for autoload/filesystem portability.

Suggested cleanup order:
1. Fix migration casing with a dedi

### `redundancy-audit.md` — Lang redundancy audit 2026-05-21


# Lang redundancy audit 2026-05-21

Static metrics: 1816 files scanned, 25 case-only groups, 294 duplicate hash groups, 0 duplicate FQCN.

Findings:
- Heavy docs duplication: locale management, quick reference, translation strategies/process, implementation guide, and archive/historical copies.
- `docs/archive` and `docs/translations/archive` duplicate active translation docs.
- Migration directory case-only duplicate: `database/Migrations` vs `database/migrations` — **risolto 2026-07-01**; vedi [wiki/concepts/migration-path-canonical.md](wiki/concepts/migration-path-canonical.md).
- Anti-pattern annidato `database/migrations/Migrations/` — reintrodotto per errore in `f840e0cc0`, rimosso; guard in `audit-database-folder-lowercase.sh`.
- Docs index variants include `index.md`/`index.md` an

### `scopo.md` — Lang — scopo, confini e come servirlo meglio


# Lang — scopo, confini e come servirlo meglio

## Lo scopo, dedotto dal codice

Lang è il modulo più piccolo dei tre servizi trasversali — 62 file PHP, 4.545 righe in
`app/` — e ha l'effetto più esteso di tutti: governa **2.920 file `lang/*.php`**
distribuiti su tutti i moduli e i temi del repo
(`find Modules Themes -path '*/lang/*' -name '*.php' | wc -l`). Quarantasette righe di
codice per ogni file di traduzione che tiene in piedi.

Il meccanismo che gli dà quel potere sta in un solo metodo:
`LangServiceProvider::registerFilamentLabel()`. Al boot registra otto `configureUsing()`
sui tipi base di Filament — `Field`, `Select`, `Entry`, `Section`, `BaseFilter`,
`Column`, `Step`, `Action` — e per ognuno chiama `AutoLabelAction`, che deriva la chiave
di traduzione dal nome del componente e 

### `stories/01.larastan-isForwardedQueryBuilderMethod-bug.story.md` — BMAD Story - Larastan isForwardedQueryBuilderMethod Bug


# BMAD Story - Larastan isForwardedQueryBuilderMethod Bug
Date: Sun Sep  6 04:37:55 PM CEST 2026
Status: DOCUMENTED - not fixable via code (internal Larastan bug)
File: Lang/tests/Unit/LangCoverageGapsTest.php:33
Bug report: https://github.com/larastan/larastan/issues (da verificare)

### `stories/06-phpstan-cleanup-lang.dev.md` — [DEV] PHPStan cleanup modulo Lang


# [DEV] PHPStan cleanup modulo Lang

## Technical Plan

1. Script di audit: `use function Safe\{glob,file_get_contents,file_put_contents}`, shape degli array restituiti,
   filtro `is_string()` sui risultati di `Safe\glob()`, rimozione della condizione sempre vera.
2. Stub anonimi dei test: nessun docblock da aggiungere (gia' presenti); modifiche di contenuto reali e utili
   (`private readonly` sul translator avvolto; commento d'intento sul loader vuoto) che rigenerano la entry di cache.
3. Costanti: ripristino dei tipi nativi (`const array`) e conversione degli stati in backed enum.

## Files to Modify

- `laravel/Modules/Lang/docs-archive-2026/helper-text-audit-script.php`
- `laravel/Modules/Lang/docs-archive-2026/italian-text-audit-script.php`
- `laravel/Modules/Lang/docs-archive-2026

### `stories/8.11-phpstan-l10-test-types-fix.story.md` — PHPStan L10 Test Fixtures & Files Type Fixes


# PHPStan L10 Test Fixtures & Files Type Fixes

**Goal**: Fix 16 test-related PHPStan L10 errors in Lang module by adding proper type hints to fixtures and test files.

## Phase 1: Analysis & Partial Fixes (COMPLETED)

**Completed**:
- ✅ Analyzed PHPStan timeout root cause (full-tree analysis on Xot dependencies)
- ✅ Identified 3 primary error patterns in test code
- ✅ Fixed 2 test fixtures with app() type casting
- ✅ Created comprehensive analysis document
- ✅ Documented all files requiring fixes with line numbers

**Errors Identified** (16 + estimated errors):
1. **app() mixed type chains**: 40+ instances
   - Affects: AutoLabelAction, PublishTranslationAction, SaveTransAction, RecordMissingTranslationAction
   - Files: LangHundredPercentCoverageTest, LangFinalGapsTest, Models/* tests



### `stories/lang-docs-conflict-marker-cleanup-22.story.md` — Story: Lang — pulizia marker di conflitto residui in docs/


# Story: Lang — pulizia marker di conflitto residui in docs/

## Status
Done.

## Contesto
Stesso task ricorrente descritto in
`Modules/Media/docs/stories/media-docs-conflict-marker-cleanup-2026-09-22.story.md`
e `Modules/Activity/docs/stories/activity-docs-conflict-marker-cleanup-2026-09-22.story.md`,
applicato a Lang. Stessa causa radice (daemon locale di auto-commit, vedi
`docs/stories/5.122-gitmodules-sync-2026-09-15-safe-subset.story.md` nel repo
principale).

## Trovato
Il grep ha trovato 9 file. Uno, `docs/stories/changelog-case-duplicate-and-
merge-conflict.story.md`, e' stato **escluso di proposito** dopo aver letto
il contesto: i marker al suo interno sono dentro un fence di codice, citati
come esempio documentale del conflitto gia' risolto in `CHANGELOG.md` (root
del modulo, no

### `translatable/best-practices.md` — Best Practices per Laravel Translatable

# Best Practices per Laravel Translatable

Questo documento raccoglie le migliori pratiche per l'utilizzo del pacchetto `spatie/laravel-translatable` nel contesto del progetto.

## Dichiarazione delle Proprietà Traducibili

### ✅ Approccio Raccomandato

```php
class Page extends Model
{
    use HasTranslations;

    /**
     * Gli attributi che sono traducibili.
     *
     * @var array<int, string>
     */
    protected function translatable(): array
    {

### `translatable/gestione-traduzioni-mancanti.md` — Gestione delle Traduzioni Mancanti con Spatie Laravel Translatable

# Gestione delle Traduzioni Mancanti con Spatie Laravel Translatable

Questo documento descrive come gestire i casi in cui un modello non ha una traduzione richiesta utilizzando il pacchetto `spatie/laravel-translatable`.

## Configurazione del Fallback

Il pacchetto permette di configurare diversi comportamenti in caso di traduzioni mancanti. Per configurare questi comportamenti, è necessario utilizzare la facciata `Spatie\Translatable\Facades\Translatable` in un service provider.

### Service Provider per la Configurazione

Tipicamente, questa configurazione viene inserita in un service provider dedicato:

```php
<?php

namespace Modules\Lang\Providers;

use Illuminate\Support\ServiceProvider;
use Spatie\Translatable\Facades\Translatable;
use Illuminate\Support\Facades\Log;

### `translatable/implementation-nel-progetto.md` — Implementazione di Spatie Laravel Translatable nel Progetto

# Implementazione di Spatie Laravel Translatable nel Progetto

Questo documento descrive come è implementato e configurato il pacchetto `spatie/laravel-translatable` nel nostro progetto, con particolare attenzione all'integrazione con i moduli esistenti e il plugin Filament.

## Integrazione con Filament

### Plugin Filament Spatie Translatable

Il progetto utilizza il plugin ufficiale `filament/spatie-laravel-translatable-plugin` per l'integrazione con Filament:

```php
// Modules/<nome progetto>/app/Providers/Filament/AdminPanelProvider.php
use Filament\SpatieLaravelTranslatablePlugin;

public function panel(Panel $panel): Panel
{
    $panel = parent::panel($panel);

    $spatieLaravelTranslatablePlugin = SpatieLaravelTranslatablePlugin::make()
        ->defaultLocales([config('app.local

### `translatable/json-content-translation.md` — Gestione Traduzioni Contenuti JSON

# Gestione Traduzioni Contenuti JSON

Questo documento descrive come gestire le traduzioni per i contenuti JSON nel progetto healthcare_app, con particolare attenzione ai file di contenuto delle pagine.

## Struttura dei Contenuti Traducibili

### File di Contenuto delle Pagine

I contenuti delle pagine sono memorizzati in file JSON nella directory:
```
config/local/healthcare_app/database/content/pages/
```

### Struttura Standard

Ogni file JSON può contenere sezioni traducibili seguendo questo pattern:

```json
{
    "id": "8",

### `translation-keys.md` — Regole per le Chiavi di Traduzione

# Regole per le Chiavi di Traduzione

## Collegamenti correlati
- [Documentazione centrale](README.md)
- [Collegamenti documentazione](./collegamenti-documentazione.md)
- [Implementazione Auth Pages](../../user/docs/auth_pages_implementation.md)
- [Regole Traduzioni User](../../user/docs/translation_keys_rules.md)
- [Documentazione Lang](README.md)

## Regole Fondamentali per le Traduzioni

### 1. Struttura delle Chiavi di Traduzione

Le chiavi di traduzione  devono seguire una struttura gerarchica espansa:

```php
// Corretto
'auth' => [
    'login' => [
        'button' => [

### `translation-preservation.md` — Regole Critiche per la Preservazione delle Traduzioni

# Regole Critiche per la Preservazione delle Traduzioni

## ⚠️ REGOLA ASSOLUTA: MAI RIMUOVERE CONTENUTO

**Le traduzioni sono un patrimonio del progetto che deve essere sempre preservato e mai ridotto.**

## 🎯 TERMINOLOGIA CORRETTA PER LINGUA

### Regola Fondamentale: Traduzioni Appropriate
- **Italiano**: "Referto" (NON "Report") - specialmente in ambito medico/odontoiatrico
- **Inglese**: "Report"
- **Tedesco**: "Bericht"

### Esempi di Terminologia Corretta

#### ✅ CORRETTO - Italiano
```php
// Stati appuntamenti
'report_pending' => [
    'label' => 'Referto in attesa',

### `translation-refactor-complete-summary.md` — Refactor Completo File di Traduzione - Riepilogo Finale

# Refactor Completo File di Traduzione - Riepilogo Finale

## Panoramica del Progetto
Refactor sistematico di tutti i file di traduzione non italiani contenenti le parole chiave "Città", "Provincia", "Regione", e "Accedi" per implementare una struttura standardizzata a 7 elementi e correggere le traduzioni errate.

## Obiettivi Raggiunti

### ✅ Struttura Standardizzata Implementata
Tutti i campi di traduzione ora includono la struttura completa a 7 elementi:
1. **label** - Etichetta del campo
2. **placeholder** - Testo di esempio
3. **tooltip** - Suggerimento breve
4. **helper_text** - Testo di aiuto dettagliato
5. **description** - Descrizione completa del campo
6. **icon** - Icona Heroicons appropriata
7. **color** - Colore del contesto

### ✅ Campi Geografici Standardizzati

#### Campo 

### `translation-standards-links.md` — Collegamenti agli Standard di Traduzione

# Collegamenti agli Standard di Traduzione

## Documentazione Principale
- [Regole Generali Traduzioni](translation_standards.md)
- [Best Practices Filament](filament_translation_best_practices.md)
- [Struttura File Traduzione](translation_file_structure.md)

## Moduli Specifici
- [Modulo User - Traduzioni](laravel/Modules/User/docs/translations.md)
- [Modulo Performance - Traduzioni](laravel/Modules/Performance/docs/translation_guidelines.md)
- [Modulo UI - Componenti](laravel/Modules/UI/docs/components.md)
- [Modulo Xot - Regole Base](../../Xot/docs/translations/translation-rules.md)

## Esempi e Fix
- [Fix Traduzioni Performance](laravel/Modules/Performance/docs/organizzativa-migration-errors.md)
- [Fix Traduzioni Xot Base](laravel/Modules/Xot/docs/xot_base_translation_fix.md)
- [Fix Tr

### `translation_files_update.md` — Aggiornamento File di Traduzione - Gennaio 2025

# Aggiornamento File di Traduzione - Gennaio 2025

## Data Aggiornamento
2025-01-27

## File Modificati

### 1. `Modules/Notify/lang/it/test_smtp.php`
### 2. `Modules/Notify/lang/it/send_email.php`
### 3. `Modules/Lang/lang/it/lang_service.php`

## Modifiche Apportate

### 1. Sintassi Array Moderna
- **Prima**: Utilizzo di `array()` syntax
- **Dopo**: Utilizzo di sintassi array breve `[]`
- **Motivazione**: Conformità alle best practice Laraxot e PSR-12

### 2. Dichiarazione Strict Types
- **Aggiunto**: `declare(strict_types=1);` all'inizio di tutti i file

### `translations-system.md` — Sistema di Traduzioni

# Sistema di Traduzioni

## Collegamenti Bidirezionali
- [Modulo <nome progetto> - Regole Consolidate Traduzioni](../../<nome progetto>/docs/translation-rules-consolidated.md)
- [Modulo <nome progetto> - Implementazione Appointment Report](../../<nome progetto>/docs/appointment_report_translations_implementation.md)
- [Modulo User - Translation Best Practices](../../User/docs/translation_best_practices.md)
- [Modulo User - Translation Best Practices](../../User/docs/translation_best_practices.md)
- [Modulo User - Translation Best Practices](../../User/docs/translation_best_practices.md)

## Panoramica
Il sistema di traduzioni utilizza `LangServiceProvider` per gestire le traduzioni in modo centralizzato e efficiente.

## LangServiceProvider

### Struttura Base
```php
namespace Modules\Lang

### `troubleshooting.md` — 🔧 **Troubleshooting Modulo Lang - Laraxot**

# 🔧 **Troubleshooting Modulo Lang - Laraxot**

## 🎯 **Panoramica**

Questo documento fornisce soluzioni rapide e sistematiche per i problemi più comuni del modulo Lang, seguendo i principi **DRY**, **KISS**, **SOLID**, **Robust** e **Laraxot**.

---

## 🚨 **Problemi Critici**

### **1. Traduzioni Non Caricate**

#### **Sintomi**
- Chiavi di traduzione visibili invece del testo
- Errori "Translation key not found"
- Componenti Filament senza label

#### **Diagnosi Rapida**
```bash
# 1. Verifica cache
