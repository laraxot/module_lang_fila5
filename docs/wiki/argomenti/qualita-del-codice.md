---
title: "Lang · Qualità del codice"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, lang, qualita-del-codice]
qmd: "Lang Qualità del codice"
---

# Lang · Qualità del codice

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [Lang redundancy audit 2026-05-21](#redundancy-audit-21-1139455ee7) · `redundancy-audit-21.md`
- [Lang redundancy audit 2026-05-21](#redundancy-audit-09036b75ff) · `redundancy-audit-.md`
- [Quality Analysis Report - Lang Module](#quality-analysis-b12b3dc3d7) · `wiki/integrations/_da-riconciliare/quality-analysis-.md`
- [Miglioramenti Qualità Codice - Modulo Lang - 2025-01-06](#quality-improvements-06-1e5cdf13d3) · `wiki/integrations/_da-riconciliare/quality-improvements-06.md`
- [Miglioramenti Qualità Codice - Modulo Lang - 2025-01-06](#quality-improvements-49907ea633) · `wiki/integrations/_da-riconciliare/quality-improvements-.md`
- [Traduzione di Testi Statici in Laravel](#static-text-translation-2a11fe4d93) · `wiki/integrations/_da-riconciliare/static-text-translation.md`
- [Refactor Completo File di Traduzione - Riepilogo Finale](#translation-refactor-complete-summary-99cac4883f) · `wiki/integrations/_da-riconciliare/translation-refactor-complete-summary-.md`
- [PHPStan Level 10 Compliance — Lang Module](#phpstan-l10-79ed16714e) · `wiki/integrations/PHPSTAN-L10.md` · stato complete
- [PHPStan Status — Lang Module](#phpstan-status-d6292d87ed) · `wiki/integrations/PHPSTAN-STATUS.md`
- [Topic bottlenecks](#bottlenecks-4f36d6ac4a) · `wiki/topics/bottlenecks.md` · stato active
- [Topic code-quality](#code-quality-1c9bc3fed1) · `wiki/topics/code-quality.md` · stato active
- [Topic static-text](#static-text-ea5adb5182) · `wiki/topics/static-text.md` · stato active

<a id="redundancy-audit-21-1139455ee7"></a>

## Lang redundancy audit 2026-05-21

Fonte `redundancy-audit-21.md`

Testo uguale o quasi a [Lang redundancy audit 2026-05-21](#redundancy-audit-09036b75ff). Originale: `git cat-file -p 849a0cd7d5557f13001c727053c5aae3ef11ac43`.


<a id="redundancy-audit-09036b75ff"></a>

## Lang redundancy audit 2026-05-21

Fonte `redundancy-audit-.md`

Static metrics: 1816 files scanned, 25 case-only groups, 294 duplicate hash groups, 0 duplicate FQCN.

Findings:
- Heavy docs duplication: locale management, quick reference, translation strategies/process, implementation guide, and archive/historical copies.
- `docs/archive` and `docs/translations/archive` duplicate active translation docs.
- Migration directory case-only duplicate: `database/Migrations` vs `database/migrations`.
- Docs index variants include `INDEX.md`/`index.md` and `00-INDEX.md`/`00-index.md`.

- Docs index variants include `index.md`/`index.md` and `00-index.md`/`00-index.md`.

Risk:
- Lang is foundational; stale translation rules can propagate wrong patterns across modules.
- Migration case-only duplicate is high-risk for autoload/filesystem portability.

Suggested cleanup order:
1. Fix migration casing with a dedicated code issue and migration discovery check.
2. Consolidate translation docs into canonical lowercase-kebab-case active pages.
3. Remove archive duplicates only after preserving any unique historical decision in `docs/wiki` or log.

Evidence commands:
- Per-owner static scan for case-only paths, byte-identical files, and duplicate FQCN.
- GitHub tracker: issue #89.


<a id="quality-analysis-b12b3dc3d7"></a>

## Quality Analysis Report - Lang Module

Fonte `wiki/integrations/_da-riconciliare/quality-analysis-.md`

Testo uguale o quasi a [Quality Analysis Report - Lang Module](../reference/raccolta-verifiche.md#quality-analysis-0beb0a3894), [Lang — cosa migliorerei se questo modulo fosse mio per un mese](../reference/raccolta-storie-e-requisiti.md#roadmap-miglioramenti-0dec695414). Originale: `git cat-file -p d636c6c1d8d47087db441d9c8212f1db0ded6036`.

Righe presenti solo qui:

title: "quality analysis 2025 11 11"
qmd: "quality analysis 2025 11 11"


<a id="quality-improvements-06-1e5cdf13d3"></a>

## Miglioramenti Qualità Codice - Modulo Lang - 2025-01-06

Fonte `wiki/integrations/_da-riconciliare/quality-improvements-06.md`

Testo uguale o quasi a [Miglioramenti Qualità Codice - Modulo Lang - 2025-01-06](../reference/raccolta-verifiche.md#quality-improvements-215769d2f1). Originale: `git cat-file -p 1b66aa4c284120621ee1426ce14271fa54f48444`.


<a id="quality-improvements-49907ea633"></a>

## Miglioramenti Qualità Codice - Modulo Lang - 2025-01-06

Fonte `wiki/integrations/_da-riconciliare/quality-improvements-.md`

Testo uguale o quasi a [Miglioramenti Qualità Codice - Modulo Lang - 2025-01-06](../reference/raccolta-verifiche.md#quality-improvements-215769d2f1). Originale: `git cat-file -p 557ba456ccaaac02f0fe9ccb9e325fa611ea9758`.


<a id="static-text-translation-2a11fe4d93"></a>

## Traduzione di Testi Statici in Laravel

Fonte `wiki/integrations/_da-riconciliare/static-text-translation.md`

Testo uguale o quasi a [Traduzione di Testi Statici in Laravel](../reference/raccolta-funzionalita-parte-b.md#static-text-translation-da1b028e4c), [Topic static-text](#static-text-ea5adb5182). Originale: `git cat-file -p 263a2f7c25e7c19dc16fa897e3b523b9f8d8fa51`.

Righe presenti solo qui:


**File JSON**

La traduzione corrispondente sarebbe in `[project-root]/laravel/lang/it.json`:

**Problemi nel Mescolare File PHP e JSON**

Mescolare i due approcci può causare problemi se una chiave JSON corrisponde al nome di un file PHP. Ad esempio, se esiste un file `[project-root]/laravel/lang/it/auth.php` e una chiave `"Auth": "Autenticazione"` in `[project-root]/laravel/lang/it.json`, chiamare `__('Auth')` restituirà il contenuto di `auth.php` invece della traduzione attesa.

**Analisi e Ragionamento per il Progetto `<nome progetto>corrente`**

Considerando la struttura del progetto `<nome progetto>corrente` e le regole di localizzazione esistenti, propongo di adottare principalmente l'approccio con file PHP per le seguenti ragioni:
2. **Contesto**: Le chiavi nidificate offrono maggiore chiarezza e contesto, utili in un'applicazione complessa come `<nome progetto>corrente`.

**Modifiche Proposte**

Di seguito elenco i file che modificherei e le modifiche specifiche che apporterei per implementare il sistema di traduzione nel progetto `<nome progetto>corrente`:
   - Questo creerà la cartella `[project-root]/laravel/lang/` con le sottocartelle per le lingue supportate (es. `en`, `it`).
   - Creare file di traduzione per ogni modulo in `[project-root]/laravel/lang/it/` e `[project-root]/laravel/lang/en/`.
   - Esempio per il modulo di autenticazione in `[project-root]/laravel/lang/it/auth.php`:
   - Creare file JSON per testi lunghi o frasi complete in `[project-root]/laravel/lang/it.json` e `[project-root]/laravel/lang/en.json`.
   - Esempio per `[project-root]/laravel/lang/it.json`:
   - Esempio per `[project-root]/laravel/resources/views/auth/login.blade.php`:
   - Assicurarsi che il pacchetto `mcamara/laravel-localization` sia installato e configurato come descritto nella documentazione `[project-root]/laravel/Modules/Lang/docs/laravel-localization-complete.md`.
   - Modificare il file `[project-root]/laravel/routes/web.php` per aggiungere il prefisso della lingua:
   - Modificare il file `[project-root]/laravel/resources/views/layouts/navigation.blade.php` per aggiungere un selettore di lingua:

**Conclusione**

Implementare un sistema di traduzione per testi statici nel progetto `<nome progetto>corrente` migliorerà l'accessibilità e l'esperienza utente per utenti di diverse lingue. L'approccio con file PHP è raccomandato per la maggior parte delle traduzioni a causa della sua flessibilità e organizzazione, mentre i file JSON possono essere utilizzati per testi più lunghi o frasi complete. Le modifiche proposte ai file Blade, ai file di traduzione e alle route garantiranno che il sistema di localizzazione sia robusto e conforme alle regole del progetto, come l'uso del prefisso della lingua negli URL.


<a id="translation-refactor-complete-summary-99cac4883f"></a>

## Refactor Completo File di Traduzione - Riepilogo Finale

Fonte `wiki/integrations/_da-riconciliare/translation-refactor-complete-summary-.md`

Testo uguale o quasi a [Refactor Completo File di Traduzione - Riepilogo Finale](../reference/raccolta-funzionalita-parte-c.md#translation-refactor-complete-summary-completo-file-traduzio-404207e6c4), [Refactor Completo File di Traduzione - Riepilogo Finale](../reference/raccolta-funzionalita-parte-c.md#translation-refactor-complete-summary-26763fcc04), [Lang — cosa migliorerei se questo modulo fosse mio per un mese](../reference/raccolta-storie-e-requisiti.md#roadmap-miglioramenti-0dec695414). Originale: `git cat-file -p a83e90747653f1b9b2ac6f295b63afd5e0fc4ffa`.

Righe presenti solo qui:


**Collegamenti alla Documentazione**

title: "translation refactor complete summary 2025 08 08"
qmd: "translation refactor complete summary 2025 08 08"


<a id="phpstan-l10-79ed16714e"></a>

## PHPStan Level 10 Compliance — Lang Module

Fonte `wiki/integrations/PHPSTAN-L10.md` · stato complete

#### Summary

| Aspect | Value |
|--------|-------|
| **PHPStan L10** | ✅ 0 errors |
| **Status** | Complete |
| **Last verified** | 2026-08-02 |

#### Patterns Applied

##### 1. Language Line Types
```php
/**
 * @return Collection<LanguageLine>
 */
public function getLanguageLines(): Collection { }

/** @return LanguageLine|null */
public function getLine(string $key): ?LanguageLine { }
```

##### 2. Translation Arrays
```php
/**
 * @return array<string, string>
 */
public function getTranslations(string $locale): array { }

/**
 * @param array<string, mixed> $data
 * @return void
 */
public function syncTranslations(array $data): void { }
```

##### 3. Type Narrowing in i18n
```php
if (!is_string($translation)) {
    throw new InvalidArgumentException('Translation must be string');
}
// PHPStan knows $translation is string here
```

#### Verification

```bash
cd laravel/Modules/Lang
phpstan analyse app --level=10
# Expected: 0 errors found
```

#### Related Docs

- [`phpstan-l10-compliance.md`](../rules/phpstan-l10-compliance.md)
- [GitHub Repo](https://github.com/laraxot/module_lang_fila5)

**Status:** ✅ Compliant (2026-08-02)


<a id="phpstan-status-d6292d87ed"></a>

## PHPStan Status — Lang Module

Fonte `wiki/integrations/PHPSTAN-STATUS.md`

#### Latest Analysis

- **Updated:** 2026-08-02
- **Status:** See `build/phpstan-final-2026-08-02.txt` for full results
- **Strategy:** See `build/PHPSTAN_102_ERRORS_CONSOLIDATED.md` for remediation plan

#### Progress

- Fixed errors in this module are tracked in `docs/chat/`
- Lock coordination: Check `docs/chat/multi-agent-standing-coordination.md`

#### Next Steps

Use BMAD orchestration per `build/PHPSTAN_102_ERRORS_CONSOLIDATED.md` Phase 1-3.

---
*This file is auto-generated. Do not edit manually.*


<a id="bottlenecks-4f36d6ac4a"></a>

## Topic bottlenecks

Fonte `wiki/topics/bottlenecks.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic bottlenecks"
type: digest
status: active
qmd: "digest ceiling 100 bottlenecks"
~~~

</details>

Sintesi automatica di 3 documenti (chiave `bottlenecks`).

#### Analisi Bottlenecks Modulo Lang

_Fonte: `bottlenecks.md`_

### Analisi Bottlenecks Modulo Lang

#### Performance

##### Translation System
1. **Translation Loading**
   - Problema: Caricamento lento
   - Soluzione: Cache system
   - Impatto: Riduzione latenza 40%

2. **Translation Cache**
   - Problema: Cache invalidation
   - Soluzione: Cache tags
   - Impatto: Miglioramento 35%

3. **Translation Validation**
   - Problema: Validazione lenta
   - Soluzione: Validation cache
   - Impatto: Riduzione tempo 30%

##### File System
1. **File Loading**
   - Problema: Caricamento lento
   - Soluzione: File cache
   - Impatto: Miglioramento 40%

2. **File Validation**
   - Problema: Validazione lenta
   - Soluzione: Validation cache
   - Impatto: Riduzione tempo 35%

#### Lang Module Performance Bottlenecks

_Fonte: `performance/bottlenecks.md`_

### Lang Module Performance Bottlenecks

#### Translation Management

##### 1. AutoLabelAction
File: `app/Actions/Filament/AutoLabelAction.php`

**Bottlenecks:**
- Generazione ripetitiva di chiavi di traduzione
- Lookup inefficiente nei file di traduzione
- Cache non utilizzato per chiavi frequenti

**Soluzioni:**
```php
// 1. Cache per chiavi frequenti
public function execute($object_class) {
    $cacheKey = "translation_key_".md5($object_class);
    return Cache::tags(['translations'])
        ->remember($cacheKey, now()->addDay(),
            fn() => $this->generateTransKey($object_class)
        );
}

// 2. Ottimizzare lookup
protected function findTranslation($key) {
    return LazyCollection::make(function() {
        yield from $this->getTranslationFiles();
    })->first(fn($file) =>
        isset($file[$key])
    );

## Analisi Bottlenecks Modulo Lang

_Fonte: `wiki/bottlenecks.md`_

# Analisi Bottlenecks Modulo Lang

## Performance

### Translation System
1. **Translation Loading**
   - Problema: Caricamento lento
   - Soluzione: Cache system
   - Impatto: Riduzione latenza 40%

2. **Translation Cache**
   - Problema: Cache invalidation
   - Soluzione: Cache tags
   - Impatto: Miglioramento 35%

3. **Translation Validation**
   - Problema: Validazione lenta
   - Soluzione: Validation cache
   - Impatto: Riduzione tempo 30%

### File System
1. **File Loading**
   - Problema: Caricamento lento
   - Soluzione: File cache
   - Impatto: Miglioramento 40%

2. **File Validation**
   - Problema: Validazione lenta
   - Soluzione: Validation cache
   - Impatto: Riduzione tempo 35%
```


<a id="code-quality-1c9bc3fed1"></a>

## Topic code-quality

Fonte `wiki/topics/code-quality.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic code-quality"
type: digest
status: active
qmd: "digest ceiling 100 code-quality"
~~~

</details>

Sintesi automatica di 3 documenti (chiave `code-quality`).

#### Code Quality Improvement Report — Lang

_Fonte: `bmad/code-quality-improvement-report.md`_

### Code Quality Improvement Report — Lang

> Baseline statica riproducibile per orientare il miglioramento. I conteggi sono segnali, non sostituiscono PHPStan, Pest o la review del flusso reale.

#### GitHub (repo del componente)

```bash
cd laravel/Modules/Lang && git remote -v
# atteso: laraxot/module_lang_fila5
```

**Lezione grave:** in un conflitto Git, *entrambe* le parti possono essere sbagliate (`base_project_*` vs `base_workorder_*`). Non scegliere a caso: `git remote -v` nella cartella del modulo/tema.

#### Baseline

| Indicatore | Valore |
|---|---:|
| File PHP applicativi/database/route | 72 |
| File di test PHP | 18 |
| Rapporto test/file PHP | 25% |
| Candidati senza strict types | 72 |
| Marker TODO/FIXME/HACK/XXX | 1 |
| Estensioni Filament potenzialmente dirette | 0 |
| Controller da classificare FO/BO | 0 |
| Classi in app/Services o app/Support | 0 |
| Priorità iniziale | **media** |

Rilevazione del 17 luglio 2026 sul working tree locale; esclusi vendor e dipendenze esterne.

#### Code Quality Improvement Report — Lang

_Fonte: `code-quality-improvement-report.md`_

### Code Quality Improvement Report — Lang

> Baseline statica riproducibile per orientare il miglioramento. I conteggi sono segnali, non sostituiscono PHPStan, Pest o la review del flusso reale.

#### GitHub (repo del componente)

```bash
cd laravel/Modules/Lang && git remote -v
# atteso: laraxot/module_lang_fila5
```

**Lezione grave:** in un conflitto Git, *entrambe* le parti possono essere sbagliate (`base_project_*` vs `base_workorder_*`). Non scegliere a caso: `git remote -v` nella cartella del modulo/tema.

#### Baseline

| Indicatore | Valore |
|---|---:|
| File PHP applicativi/database/route | 72 |
| File di test PHP | 18 |
| Rapporto test/file PHP | 25% |
| Candidati senza strict types | 72 |
| Marker TODO/FIXME/HACK/XXX | 1 |
| Estensioni Filament potenzialmente dirette | 0 |
| Controller da classificare FO/BO | 0 |
| Classi in app/Services o app/Support | 0 |
| Priorità iniziale | **media** |

Rilevazione del 17 luglio 2026 sul working tree locale; esclusi vendor e dipendenze esterne.

#### Code quality — modulo Lang

_Fonte: `code-quality-report.md`_

### Code quality — modulo Lang

Report locale (2026-07-17). Metodo: `phpstan analyse` livello max, `phpmd` (ruleset codesize+unusedcode), grep mirati (TODO/FIXME/@deprecated, dd()/dump(), facade in app/Actions, extends Filament diretto), rapporto file test/app.

#### Numeri

- File in `app/`: 60
- File di test: 18 — rapporto test/app: 30%
- File con TODO/FIXME/@deprecated: 1
- PHPStan: 0 errori (livello max, sweep repo-wide 2026-07-16/17)
- Violazioni PHPMD (codesize+unusedcode): 15
- File in `app/Actions/` che importano Facade Laravel direttamente (violazione pattern QueueableAction, vedi skill `queueable-action-trait`): 3

##### File con Facade in Actions da convertire

- Modules/Lang/app/Actions/SaveTransAction.php
- Modules/Lang/app/Actions/SyncTranslationsAction.php
- Modules/Lang/app/Actions/WriteTranslationFileAction.php

##### Complessità / dimensione classi da rivedere

- Modules/Lang/app/Actions/Filament/AutoLabelAction.php:32                                          CyclomaticComplexity      The method execute() has a Cyclomatic Complexity of 34. The configured cyclomatic complexity threshold is 10.
- Modules/Lang/app/Actions/Filament/AutoLabelAction.php:32                                          ExcessiveMethodLength     The method execute() has 133 lines of code. Current threshold is set to 100. Avoid really long methods.
- Modules/Lang/app/Filament/Forms/Components/NationalFlagSelect.php:82                              CyclomaticComplexity      The method getFilteredCo


<a id="static-text-ea5adb5182"></a>

## Topic static-text

Fonte `wiki/topics/static-text.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic static-text"
type: digest
status: active
qmd: "digest ceiling 100 static-text"
~~~

</details>

Sintesi automatica di 3 documenti (chiave `static-text`).

#### Traduzione di Testi Statici in Laravel

_Fonte: `static-text-translation.md`_

### Traduzione di Testi Statici in Laravel

#### Introduzione

La traduzione di testi statici in Laravel può essere gestita utilizzando due approcci principali: file PHP e file JSON. Questa documentazione, basata sul corso di Laravel Daily, analizza entrambi i metodi, evidenziando vantaggi e svantaggi, e propone un'implementazione per il progetto `<nome progetto>`.

#### Opzioni di Archiviazione delle Traduzioni

##### File PHP

I file PHP sono stati il metodo predefinito per lungo tempo. Le traduzioni sono organizzate in file separati per lingua e funzionalità.

**Esempio**:
In un file Blade come `resources/views/auth/register.blade.php`, potremmo avere:
In un file Blade come `resources/views/auth/register.blade.php`, potremmo avere:
In un file Blade come `/var/www/html/<nome progetto>/laravel/resources/views/auth/register.blade.php`, potremmo avere:
In un file Blade come `/var/www/html/<nome progetto>/laravel/resources/views/auth/register.blade.php`, potremmo avere:
In un file Blade come `/var/www/html/<nome progetto>/laravel/resources/views/auth/register.blade.php`, potremmo avere:
In un file Blade come `/var/www/html/<nome progetto>/laravel/resources/views/auth/register.blade.php`, potremmo avere:
In un file Blade come `resources/views/auth/register.blade.php`, potremmo avere:
In un file Blade come `resources/views/auth/register.blade.php`, potremmo avere:
```php
<!-- Nome -->
<div>
    <x-input-label for="name" :value="__('auth.register.name')" />
    <x-text-input id="name" cla

## Divergenza: `static-text-translation-2.md`

_Fonte: `wiki/integrations/_da-riconciliare/static-text-translation.divergenza.md`_

# Divergenza: `static-text-translation-2.md`

Questo file veniva da `../../../static-text-translation-2.md`, cancellato dal working tree senza migrazione. Il modulo ha gia' un file con lo stesso nome, ma con **corpo diverso**:

- versione del modulo: `laravel/Modules/Lang/docs/static-text-translation-2.md`
- versione recuperata: `laravel/Modules/Lang/docs/wiki/integrations/_da-riconciliare/static-text-translation-2.md`

Vanno confrontate e fuse a mano. Quando la fusione e' fatta, questo file e la nota vanno rimossi.

Vedi [XOT-5.39](../../../stories/5.39.wiki-integrations-ownership.story.md).

## Traduzione di Testi Statici in Laravel

_Fonte: `wiki/integrations/_da-riconciliare/static-text-translation.md`_

# Traduzione di Testi Statici in Laravel

## Introduzione

La traduzione di testi statici in Laravel può essere gestita utilizzando due approcci principali: file PHP e file JSON. Questa documentazione, basata sul corso di Laravel Daily, analizza entrambi i metodi, evidenziando vantaggi e svantaggi, e propone un'implementazione per il progetto `<nome progetto>corrente`.

## Opzioni di Archiviazione delle Traduzioni

### File PHP

I file PHP sono stati il metodo predefinito per lungo tempo. Le traduzioni sono organizzate in file separati per lingua e funzionalità.

**Esempio**:
In un file Blade come `[project-root]/laravel/resources/views/auth/register.blade.php`, potremmo avere:
```php
<!-- Nome -->
<div>
    <x-input-label for="name" :value="__('auth.register.name')" />
    <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
    <x-input-error :messages="$errors->get('name')" class="mt-2" />
</div>
```

La traduzione corrispondente sarebbe in `[project-root]/laravel/lang/it/auth.php`:
```php
return [
    'register' => [
        'name' => 'Nome',
        'email' => 'Email',
        // ...
```
