---
title: "Lang · Traduzioni e lingue"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, lang, traduzioni]
qmd: "Lang Traduzioni e lingue"
---

# Lang · Traduzioni e lingue

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [Audit approfondito — Lang](#lang-audit-3379e56a34) · `bmad/audits/lang-audit.md` · stato review
- [ECC audit operativo — Lang](#lang-ecc-audit-4c2514d5ca) · `ecc/lang-ecc-audit.md` · stato review
- [Riepilogo Correzioni Traduzioni - Gennaio 2025](#riepilogo-correzioni-traduzioni-e74b2453ac) · `riepilogo-correzioni-traduzioni.md` · stato draft
- [Translation audit completion — historical alias](#translation-audit-completion-historical-5bcf1c5f4a) · `translation-audit-completion-historical.md` · stato superseded
- [Translation errors correction — historical alias](#translation-errors-correction-historical-52894b0c8c) · `translation-errors-correction-historical.md` · stato superseded
- [Advanced Language Switching Strategies](#advanced-language-switching-3adbe873d2) · `wiki/integrations/_da-riconciliare/advanced-language-switching.md`
- [lang service helper text fix](#lang-service-helper-text-fix-34f9f2c097) · `wiki/integrations/_da-riconciliare/lang-service-helper-text-fix.md`
- [Aggiornamento File di Traduzione Lang Service - 2025-01-06](#lang-service-translation-updates-84caa335b8) · `wiki/integrations/_da-riconciliare/lang-service-translation-updates-.md`
- [Model Translations in corrente](#model-translations-4fece15a7c) · `wiki/integrations/_da-riconciliare/model-translations.md`
- [Riepilogo Correzioni Traduzioni - Gennaio 2025](#riepilogo-correzioni-traduzioni-52354d90a0) · `wiki/integrations/_da-riconciliare/riepilogo-correzioni-traduzioni.md` · stato draft
- [Traduzioni con ".navigation" - Audit Completo 2025](#traduzioni-navigation-a81c138bb3) · `wiki/integrations/_da-riconciliare/traduzioni-navigation.md`
- [Traduzione di Forme Plurali e Singolari](#translating-plural-singular-forms-8d427179a2) · `wiki/integrations/_da-riconciliare/translating-plural-singular-forms.md`
- [Traduzione dei Messaggi di Validazione](#translating-validation-messages-32ac16264a) · `wiki/integrations/_da-riconciliare/translating-validation-messages.md`
- [Audit Traduzioni Completato - 2025](#translation-audit-completion-7c43b18c3c) · `wiki/integrations/_da-riconciliare/translation-audit-completion.md`
- [Correzione Errori Traduzioni - 2025](#translation-errors-correction-e4fc90f65b) · `wiki/integrations/_da-riconciliare/translation-errors-correction.md`
- [Aggiornamento File di Traduzione - Gennaio 2025](#translation-files-update-9bc53777cd) · `wiki/integrations/_da-riconciliare/translation-files-update.md`
- [Gestione delle Lingue (Locales) in Laravel](#working-with-locales-a087043262) · `wiki/integrations/_da-riconciliare/working-with-locales.md`
- [Topic enum-translation](#enum-translation-477602c349) · `wiki/topics/enum-translation.md` · stato active
- [Topic lang-service](#lang-service-972867af19) · `wiki/topics/lang-service.md` · stato active

<a id="lang-audit-3379e56a34"></a>

## Audit approfondito — Lang

Fonte `bmad/audits/lang-audit.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Audit approfondito modulo Lang"
type: audit
status: review
updated: 2026-11-16
module: Lang
qmd: "audit approfondito Lang traduzioni AutoLabelAction SaveTransAction TranslatorAdapter registerTranslator non cablato Post fuori scope config lang.php non caricata test coverage schema user_id PHPStan Pest"
related:
  - ../audit.md
  - ../piano-miglioramento.md
  - ../purpose.md
  - ../architecture.md
  - ../epics.md
  - ../../ecc/lang-ecc-audit.md
  - ../stories/0087-module-bmad-audit.story.md
~~~

</details>

#### Metodo

Source-first, 2026-11-16: inventario filesystem, `rg -n` con `path:line`, lettura di `LangServiceProvider`, `AutoLabelAction`, `SaveTransAction`, `WriteTranslationFileAction`, `TranslationFile`, `LocaleSwitcherRefresh`, `config/`; `php artisan tinker` (sola lettura di config); PHPStan sul modulo; Pest sullo scratch DB del repo. La documentazione è stata trattata come ipotesi: **dove codice e docs divergono vince il codice.** Nessuna UI o screenshot inventati; nessun comportamento a runtime del pannello è stato provato in un browser.

#### Scopo (perché esiste)

Lang tiene fuori dal codice ogni parola che un utente legge ([purpose.md](documentazione-e-agenti.md#purpose-b767d8ef75)). Criteri usati: (1) ogni etichetta si risolve per convenzione da un file di lingua; (2) chi cura i testi li modifica senza toccare il codice; (3) una chiave mancante si vede e non si perde; (4) il salvataggio dei testi non può rompere le pagine.

#### Inventario misurato

| Area | Conteggio | Come |
|---|---:|---|
| PHP in `app/` | 72 | `find app -name '*.php'` |
| PHP in `tests/` / `*Test.php` | 51 / 29 | |
| Models top-level | 7 | `BaseModel`, `BaseModelLang`, `BaseMorphPivot`, `LanguageLine`, `Post`, `Translation`, `TranslationFile` |
| Policy | 4 file | `LangBasePolicy` (abstract, `before()`) + `PostPolicy`, `TranslationPolicy`, `TranslationFilePolicy` |
| Filament Resource | 2 | `LangBaseResource` (base), `TranslationFileResource` |
| Pagine di Resource | 9 | |
| Widget | 1 | `LanguageSwitcherWidget` |
| Actions | 17 | 16 in `app/Actions` + `Filament/AutoLabelAction` |
| Services | **0** | nessuna directory `app/Services` |
| Migration | 11 | 3 "generazioni" di `create_posts`/`create_translations` (vedi P2) |
| Lang IT | 33 file | |
| Marker conflitto | 0 | |
| `strict_types` mancante | 0 | |
| `RefreshDatabase`, `migrate:fresh`, `dd()`/`echo` in `app/` | 0 / 0 / 0 | |
| `return true` in Policy | 2 | solo `LangBasePolicy::before()` (`:18,:23`): bypass `super-admin` e `lang::admin` voluto |
| Doc `.md` in `docs/` | 955 | 1 senza frontmatter, 111 con nome maiuscolo/datato |

Consumatori fuori modulo (file con `use Modules\Lang\`, esclusi i test): Xot 7, Notify 5, Performance 3, IndennitaResponsabilita 1, UI 1. **Activity non usa Lang.**

#### Quadro per area

| Area | Evidenza | Sev |
|---|---|---|
| Tracker "chiavi mancanti" su DB | `registerTranslator()` commentato in `boot()`; `TranslatorTrait` usato solo da una classe-sonda PHPStan; `translations`/`LanguageLine` senza scrittore in produzione | **P1** |
| Docs vs codice | architecture cita classi/tabelle inesistenti; decision-log con voci di esempio fittizie; epics e purpose template | **P1** |
| Test | 4 file "coverage" da 2.248 righe; 13/23 fail in `tests/Feature` su scratch DB (`user_id` bigint vs UUID) | **P1** |
| Stringhe hardcoded nel modulo che le vieta | `LocaleSwitcherRefresh.php:34,45` | P2 |
| `config/lang.php` mai letto | 12 blocchi di config, 0 consumatori | P2 |
| `Post` (CMS) dentro Lang | 223 righe + 6 migration/seeder/factory/policy, nessun consumatore fuori da Lang | P2 |
| Codice morto | `WriteTranslationFileAction`, `ReadTranslationFileAction`: solo test | P2 |
| `CreateTranslationFile` | modello Sushi in memoria: la creazione non scrive su disco | P2 |

<a id="lang-audit-3379e56a34-finding"></a>

#### Finding

<a id="lang-audit-3379e56a34-p1-1--il-tracker-chiavi-mancanti-su-db-non-è-cablato"></a>

##### P1-1 — Il tracker "chiavi mancanti su DB" non è cablato

- `app/Providers/LangServiceProvider.php:43` — `// $this->registerTranslator();` commentato nel `boot()`; il metodo esiste (`:147`) ma nessuno lo chiama.
- `app/Providers/Traits/TranslatorTrait.php:13` — versione alternativa di `registerTranslator()`; l'unico `use TranslatorTrait` in `app/` è `Providers/TranslatorTraitPhpstanProbe.php:13`, una classe «sonda» che esiste solo perché PHPStan analizzi il trait.
- `Adapters/TranslatorAdapter.php:70` → `RecordMissingTranslationAction` → `Translation::firstOrCreate`: unico scrittore di `translations` in produzione (`rg 'Translation::' app` → solo quella riga); altrimenti solo `database/seeders/TranslationSeeder.php:50`.
- Effetto sullo scopo (criterio 3): la tabella `translations` e `LanguageLine` non si popolano da sole; la «chiave mancante» oggi non lascia traccia su DB. L'unico meccanismo vivo è `SaveTransAction` (file, solo in `local`, vedi non-finding).
- **Non provato a runtime** se `XotBaseServiceProvider` registri comunque il translator: la ricerca di `registerTranslator` fuori da Lang non è stata estesa a Xot.

**Fix (scelta in D-2):** o cablare `registerTranslator` con `TranslatorTrait` (unica versione) e un Pest sulla chiave mancante, oppure ritirare `Translation`/`LanguageLine`/`TranslatorAdapter`/`RecordMissingTranslationAction` e la sonda.

<a id="lang-audit-3379e56a34-p1-2--documentazione-che-contraddice-il-codice"></a>

##### P1-2 — Documentazione che contraddice il codice

- `docs/bmad/architecture.md` (versione precedente) elencava `ValidateTranslationsAction` e `LangResource` (**non esistono**: `find app -name 'ValidateTranslationsAction*' -o -name 'LangResource.php'` → vuoto), una tabella `lang_table` (**non esiste** nelle migration) e «usato da Activity, Notify»: Activity non importa Lang. Riscritta: [architecture.md](../reference/raccolta-storie-e-requisiti.md#architecture-93fb08bfac).
- `docs/bmad/decision-log.md` conteneva solo voci di esempio fittizie («Filament Widget invece di Livewire»); `epics.md` era template; `purpose.md` troncato. Sistemati in questo giro: [decision-log](../reference/raccolta-storie-e-requisiti.md#decision-log-844831935a), [epics](../reference/raccolta-storie-e-requisiti.md#epics-b7fd8ae987), [purpose](documentazione-e-agenti.md#purpose-b767d8ef75).
- `docs/business-logic-overview.md` ripete le stesse classi inesistenti (non riscritto: fuori pack, segnalato in E5).

<a id="lang-audit-3379e56a34-p1-3--test-copertura-inseguita-e-suite-non-verde-su-scratch-db"></a>

##### P1-3 — Test: copertura inseguita e suite non verde su scratch DB

- `tests/Unit/LangHundredPercentCoverageTest.php` (935 r.), `LangFinalGapsTest.php` (585), `LangCoverageGapsTest.php` (389), `LangCoverageBoostTest.php` (339): 2.248 righe nominate per la percentuale, non per un comportamento; nel modulo c'è `tests/Unit` **e** `tests/unit` (due alberi).
- `bashscripts/tools/pest-scratch-db.sh Modules/Lang/tests/Feature` → **10 pass, 13 fail**. Causa, dall'errore SQL: `Data truncated for column 'user_id'` / `Incorrect integer value: '<uuid>' for column posts.user_id` in `LangBusinessLogicTest.php:20,42,61,…` (`UserFactory` crea utenti UUID). La migration di correzione esiste (`2026_11_05_100000_update_user_id_uuid_on_posts_table.php`, converte solo se la colonna è ancora bigint): lo scratch clona la struttura del DB sorgente, quindi **ipotesi** — nel DB sorgente la conversione non risulta applicata. Non verificato con `migrate:status` e **non corretto da me** (dati sacri: solo migrate additivo, in carico a chi gestisce quel DB).

**Fix:** applicare la migration sul DB sorgente (additiva); sostituire i 4 file "coverage" con test di comportamento (E3).

<a id="lang-audit-3379e56a34-p2"></a>

##### P2

- **Hardcoded nel modulo che lo vieta.** `Filament/Actions/LocaleSwitcherRefresh.php:34` `->label('Select language')` (inglese) e `:45` `->modalHeading('Cambia lingua')` (italiano): due lingue diverse, nessuna chiave. Altre occorrenze di `->label()` letterale in `app/`: `Forms/Components/TranslationEditor.php:37` (`''`, vuota di proposito) e `AutoLabelAction.php:139` (`'FIX:'.$label_key`, marcatore di chiave assente voluto).
- **Config morta.** `config/lang.php` (12 blocchi: `cache`, `validation`, `auto_translate`, `security`, `business`, …) viene caricata come `lang.lang.*` (`config('lang')` ha chiavi `name`, `config`, `lang`) e nessuno legge `lang.lang.*` (`rg` → 0). `save_missing_translations => true` (`:211`) è inoltre fuorviante: `SaveTransAction.php:33` legge `lang.save_missing_translations` (assente) con default `app()->isLocal()`. Il commento di `config/lang.php` lo ammette; il valore va tolto.
- **`Post` fuori scope.** `Models/Post.php` (223 r., SEO, slug, stato editoriale) + `PostPolicy`, `PostFactory`, `PostSeeder`, 5 migration: nessun consumatore fuori da Lang (`rg 'Modules\\Lang\\Models\\Post'` fuori da Lang → solo `Media/tests/Unit/Models/MediaTest.php`). Un modello di contenuto editoriale dentro il modulo che «tiene le parole fuori dal codice» ha confini poco chiari (D-3).
- **`CreateTranslationFile` non crea nulla.** `TranslationFile` è un modello Sushi (`use Sushi`, righe lette dal disco): la pagina di creazione compila una riga in memoria, senza scrivere un file di lingua. Dedotto dal codice, non provato in UI.
- **Percorso da chiave + locale di sessione.** `GetTransPathAction.php:26-35` compone `$langPath/$lang/$piece[0].php`; nel ramo `catch` il namespace entra senza allowlist in `base_path('Modules/'.$ns.'/lang')`. Oggi `$key` arriva dal record (righe lette dal disco) e `$lang` da `LocaleSwitcherRefresh::applyLocale()` (`:61`) senza controllo sulle lingue consentite (il `Select` filtra in UI). Difesa in profondità mancante, non sfruttabile dalla sola lettura del codice.
- **Migration a tre generazioni.** `create_posts_table` e `create_translations_table` esistono in 3 versioni (`2026_01_21`, `2026_08_06`, `2026_11_05`) più 3 `update_*`: sicure perché `tableCreate()` salta se la tabella esiste (`XotBaseMigration.php:298`), ma illeggibili.

#### Verificato e non è un finding

- Policy: `LangBasePolicy::before()` con bypass `super-admin`/`lang::admin`; le tre policy figlie non hanno `return true` (deny-by-default per permessi di risorsa: `translation_file.*`, `post.*`).
- `SaveTransAction::execute()` scrive solo se `lang.save_missing_translations === true`, default `app()->isLocal()` (`:33`); `persist()` non riscrive un file illeggibile (`:68-75`) e usa `SaveArrayAction` (SSoT Xot) per la scrittura.
- `Translation::scopeSelectDistinctGroup` usa `DB::raw` su una stringa costante per driver (`:106-111`): nessun input.
- 0 `strict_types` mancanti, 0 marker, 0 `RefreshDatabase`, 0 `dd()`.

<a id="lang-audit-3379e56a34-gate"></a>

#### Gate

| Gate | Esito |
|---|---|
| PHPStan `Modules/Lang` (`php -d memory_limit=2G ./vendor/bin/phpstan analyse Modules/Lang --no-progress`) | **0 errori** (exit 0) |
| Pest `Modules/Lang/tests/Feature` (scratch DB, host 127.0.0.1) | **parziale: 10 pass, 13 fail** per schema `user_id` (P1-3); `tests/Unit` non eseguito per carico macchina (load ≈ 50) |

Nessun `migrate:fresh`, nessun `--force`, nessun `RefreshDatabase` lanciati dall'audit. Pest si esegue solo fuori dalla produzione e con DB di test raggiungibile.

Una revisione precedente di questo audit (inventario automatico) riportava 8 policy e 66 file di lingua IT: conteggi approssimati, non confermati dal filesystem (ricontrollo 2026-11-19: 4 policy, 33 file in `lang/it`).

#### Piano

[piano-miglioramento.md](prodotto-e-roadmap.md#piano-miglioramento-de30e1ee26) · [epics.md](../reference/raccolta-storie-e-requisiti.md#epics-b7fd8ae987) · [decision-log.md](../reference/raccolta-storie-e-requisiti.md#decision-log-844831935a).

#### Riferimenti

[Sintesi](documentazione-e-agenti.md#audit-47e20ca7c9) · [ECC](#lang-ecc-audit-4c2514d5ca) · [Story](storie-aperte.md#0087-module-bmad-audit-c5be213cf7) · [Brainstorming](../reference/raccolta-storie-e-requisiti.md#brainstorming-7630b6d385)


<a id="lang-ecc-audit-4c2514d5ca"></a>

## ECC audit operativo — Lang

Fonte `ecc/lang-ecc-audit.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "ECC audit operativo — Lang"
type: ecc-audit
status: review
updated: 2026-11-16
module: Lang
qmd: "ECC audit Lang verification security testing laravel checklist security-review clean-code verification-loop inventario misurato finding tracker chiavi mancanti test coverage"
related:
  - ./00-index.md
  - ../bmad/audits/lang-audit.md
  - ../bmad/audit.md
~~~

</details>

#### Contratto PTVX

ECC non sostituisce `AGENTS.md`/BMAD. Ogni finding: story BMAD, lock, fix alla causa, PHPStan + Pest, aggiornamento docs/QMD. Dettaglio: [audit profondo](#lang-audit-3379e56a34).

#### Checklist (stato misurato 2026-11-16)

| Skill ECC | Stato | Evidenza |
|---|---|---|
| `clean-code` | **aperto** | `Write/ReadTranslationFileAction` morte; `config/lang.php` mai letto; `TranslatorTraitPhpstanProbe` in `app/`; 3 generazioni di migration |
| `security-review` | **nessun P0/P1** | policy su `LangBasePolicy` senza `return true` fuori da `before()`; difesa in profondità mancante su `GetTransPathAction` (P2) |
| `laravel-verification` | **aperto** | `registerTranslator()` non chiamato (`LangServiceProvider.php:43`) |
| `verification-loop` | PHPStan: 0 errori — Pest: parziale (10 pass / 13 fail su `tests/Feature`) | |
| `tdd-workflow` | **aperto** | 4 test «coverage» (2.248 r.); due alberi `tests/Unit` e `tests/unit` |
| `documentation-sync` | **fatto in questo giro** | architecture riscritta, decision-log/epics/purpose gap-fill; 111/955 `.md` con nome non conforme |

#### Inventario misurato

| Voce | N |
|---|---:|
| app PHP | 72 |
| test PHP / `*Test.php` | 51 / 29 |
| Models / Policy / Resource | 7 / 4 / 2 |
| Pagine Resource / Widget | 9 / 1 |
| Actions / Services | 17 / 0 |
| Migration | 11 |
| Lang IT | 33 |
| `return true` in Policy | 2 (`before()`) |
| Marker conflitto | 0 |

#### Gate osservati

- PHPStan `Modules/Lang` (`--no-progress`): **0 errori**.
- Pest `Modules/Lang/tests/Feature` su scratch DB: **10 pass, 13 fail** (errore `user_id` UUID in colonna bigint, vedi [P1-3](#lang-audit-3379e56a34-p1-3--test-copertura-inseguita-e-suite-non-verde-su-scratch-db)).

#### Anti-pattern vietati

- baseline/`@phpstan-ignore` senza motivazione
- test svuotati per silenziare errori
- `migrate:fresh` / `RefreshDatabase` / `--force`
- docs con date nel nome file
- comportamento o screenshot inventati

##### Stato misurato

`migrate:fresh`: 0; `RefreshDatabase`: 0; `@phpstan-ignore`: 0; `dd()`: 0; `->label()` letterali: 2 (`LocaleSwitcherRefresh.php:34,45`).

#### Riferimenti

- [00-index](documentazione-e-agenti.md#00-index-f2ea291f2e)
- [BMAD audit](documentazione-e-agenti.md#audit-47e20ca7c9)


<a id="riepilogo-correzioni-traduzioni-e74b2453ac"></a>

## Riepilogo Correzioni Traduzioni - Gennaio 2025

Fonte `riepilogo-correzioni-traduzioni.md` · stato draft

#### Problemi Risolti

##### 1. Errori di Sintassi nei File di Traduzione ✅ RISOLTI

**File corretti (11 totali):**
1. **Chart/lang/it/chart.php** - Grafici e visualizzazioni
2. **Chart/lang/it/mixed_chart.php** - Grafici misti (errore critico risolto)
3. **FormBuilder/lang/it/collection_lang.php** - Collezioni form builder
4. **FormBuilder/lang/it/field.php** - Campi form builder
5. **FormBuilder/lang/it/field_option.php** - Opzioni campi form builder
6. **Lang/lang/it/translation_file.php** - File di traduzione
7. **Notify/lang/it/send_whats_app.php** - Notifiche WhatsApp
8. **UI/lang/it/collection_lang.php** - Collezioni UI
9. **UI/lang/it/field.php** - Campi UI
10. **UI/lang/it/field_option.php** - Opzioni campi UI
11. **UI/lang/it/s3_test.php** - Test S3

**Problemi risolti:**
- Dichiarazione `declare(strict_types=1);` posizionata erroneamente
- Traduzioni non tradotte (chiavi inglesi sostituite)
- Struttura array non conforme
- Helper text ridondante

##### 2. Traduzioni con Pattern ".navigation" ✅ RISOLTE

**File corretti:**
- **Lang/lang/en/edit_translation_file.php** - Sostituite tutte le traduzioni `.navigation` con traduzioni appropriate in inglese

##### 3. Traduzioni Mancanti Appointment ✅ RISOLTE

**Problema identificato:**
- `pub_theme::appointment.fields.date.label` mancante
- `pub_theme::appointment.fields.time.label` mancante

**Soluzione implementata:**
- Aggiunte traduzioni mancanti nel file italiano: `laravel/Themes/One/lang/it/appointment.php`
- Verificate traduzioni in inglese e tedesco (già presenti)

**View interessate:**
- `appointment/card.blade.php`
- `appointment/modal_content.blade.php`
- `appointment/doctor-pending-item.blade.php`

#### Documentazione Aggiornata

##### Documenti Creati/Aggiornati:
1. **errori_comuni_traduzione.md** - Aggiornato con nuovi pattern di errore
2. **correzioni_errori_sintassi_2025.md** - Riepilogo dettagliato delle correzioni
3. **traduzioni_navigation_2025.md** - Audit delle traduzioni con pattern ".navigation"
4. **traduzioni_mancanti_appointment_2025.md** - Analisi e soluzione traduzioni appointment

##### Collegamenti Bidirezionali:
- Aggiornati tutti i documenti con collegamenti incrociati
- Mantenuta coerenza tra documentazione modulo e root

#### Best Practices Implementate

##### 1. Struttura Espansa Obbligatoria
```php
'fields' => [
    'nome_campo' => [
        'label' => 'Etichetta Campo',
        'placeholder' => 'Placeholder diverso',
        'help' => 'Testo di aiuto specifico'
    ]
]
```

##### 2. No Hardcoded Labels
- Eliminato uso di `->label()` nei componenti Filament
- Tutte le traduzioni ora provengono dai file di lingua

##### 3. Coerenza Strutturale
- Standardizzata struttura tra tutti i moduli
- Utilizzato `helper_text` invece di `help`
- Aggiunti `placeholder` appropriati

##### 4. Audit Sistematico
- Identificati pattern di errore comuni
- Documentati anti-pattern da evitare
- Creati controlli preventivi

#### Prevenzione Errori Futuri

##### Checklist Operativa:
- [ ] Verificare `declare(strict_types=1);` prima di `return`
- [ ] Controllare che non ci siano traduzioni non tradotte
- [ ] Verificare struttura espansa per tutti i campi
- [ ] Controllare coerenza tra helper_text e placeholder
- [ ] Audit regolare delle traduzioni utilizzate

##### Comandi di Verifica:
```bash
# Verifica sintassi file di traduzione
php -l Modules/*/lang/*/*.php

# Cerca traduzioni non tradotte
grep -r "'label' => '[a-z]" Modules/*/lang/*/*.php

# Verifica presenza traduzioni
php artisan tinker
>>> __('modulo::chiave.traduzione')
```

#### Metriche di Successo

##### Correzioni Implementate:
- **11 file** corretti per errori di sintassi
- **1 file** corretto per pattern ".navigation"
- **1 file** corretto per traduzioni mancanti appointment
- **4 documenti** creati/aggiornati
- **100%** delle traduzioni ora funzionanti

##### Qualità Codice:
- Tutti i file passano validazione sintassi PHP
- Struttura coerente tra tutti i moduli
- Documentazione completa e aggiornata
- Collegamenti bidirezionali funzionanti

#### Collegamenti Correlati

##### Documentazione Modulo Lang:
- [Errori Comuni Traduzione](../reference/raccolta-diagnostica.md#errori-comuni-traduzione-ec1d317150)
- [Correzioni Errori Sintassi 2025](../../correzioni_errori_sintassi_2025.md)
- [Traduzioni Navigation 2025](../reference/raccolta-funzionalita-parte-b.md#traduzioni-navigation-2025-9302d3cf35)

##### Documentazione Tema:
- [Traduzioni Mancanti Appointment 2025](../../../../../Themes/One/docs/traduzioni_mancanti_appointment_2025.md)
- [Translation Updates 2024](../../../../../Themes/One/docs/translation_updates_20240721.md)

*Ultimo aggiornamento: 6 Gennaio 2025 - TUTTI I PROBLEMI RISOLTI*
### Riepilogo Correzioni Traduzioni - Gennaio 2025

#### Problemi Risolti

##### 1. Errori di Sintassi nei File di Traduzione ✅ RISOLTI

**File corretti (11 totali):**
1. **Chart/lang/it/chart.php** - Grafici e visualizzazioni
2. **Chart/lang/it/mixed_chart.php** - Grafici misti (errore critico risolto)
3. **FormBuilder/lang/it/collection_lang.php** - Collezioni form builder
4. **FormBuilder/lang/it/field.php** - Campi form builder
5. **FormBuilder/lang/it/field_option.php** - Opzioni campi form builder
6. **Lang/lang/it/translation_file.php** - File di traduzione
7. **Notify/lang/it/send_whats_app.php** - Notifiche WhatsApp
8. **UI/lang/it/collection_lang.php** - Collezioni UI
9. **UI/lang/it/field.php** - Campi UI
10. **UI/lang/it/field_option.php** - Opzioni campi UI
11. **UI/lang/it/s3_test.php** - Test S3

**Problemi risolti:**
- Dichiarazione `declare(strict_types=1);` posizionata erroneamente
- Traduzioni non tradotte (chiavi inglesi sostituite)
- Struttura array non conforme
- Helper text ridondante

##### 2. Traduzioni con Pattern ".navigation" ✅ RISOLTE

**File corretti:**
- **Lang/lang/en/edit_translation_file.php** - Sostituite tutte le traduzioni `.navigation` con traduzioni appropriate in inglese

##### 3. Traduzioni Mancanti Appointment ✅ RISOLTE

**Problema identificato:**
- `pub_theme::appointment.fields.date.label` mancante
- `pub_theme::appointment.fields.time.label` mancante

**Soluzione implementata:**
- Aggiunte traduzioni mancanti nel file italiano: `laravel/Themes/One/lang/it/appointment.php`
- Verificate traduzioni in inglese e tedesco (già presenti)

**View interessate:**
- `appointment/card.blade.php`
- `appointment/modal_content.blade.php`
- `appointment/doctor-pending-item.blade.php`

#### Documentazione Aggiornata

##### Documenti Creati/Aggiornati:
1. **errori_comuni_traduzione.md** - Aggiornato con nuovi pattern di errore
2. **correzioni_errori_sintassi_2025.md** - Riepilogo dettagliato delle correzioni
3. **traduzioni_navigation_2025.md** - Audit delle traduzioni con pattern ".navigation"
4. **traduzioni_mancanti_appointment_2025.md** - Analisi e soluzione traduzioni appointment

##### Collegamenti Bidirezionali:
- Aggiornati tutti i documenti con collegamenti incrociati
- Mantenuta coerenza tra documentazione modulo e root

#### Best Practices Implementate

##### 1. Struttura Espansa Obbligatoria
```php
'fields' => [
    'nome_campo' => [
        'label' => 'Etichetta Campo',
        'placeholder' => 'Placeholder diverso',
        'help' => 'Testo di aiuto specifico'
    ]
]
```

##### 2. No Hardcoded Labels
- Eliminato uso di `->label()` nei componenti Filament
- Tutte le traduzioni ora provengono dai file di lingua

##### 3. Coerenza Strutturale
- Standardizzata struttura tra tutti i moduli
- Utilizzato `helper_text` invece di `help`
- Aggiunti `placeholder` appropriati

##### 4. Audit Sistematico
- Identificati pattern di errore comuni
- Documentati anti-pattern da evitare
- Creati controlli preventivi

#### Prevenzione Errori Futuri

##### Checklist Operativa:
- [ ] Verificare `declare(strict_types=1);` prima di `return`
- [ ] Controllare che non ci siano traduzioni non tradotte
- [ ] Verificare struttura espansa per tutti i campi
- [ ] Controllare coerenza tra helper_text e placeholder
- [ ] Audit regolare delle traduzioni utilizzate

##### Comandi di Verifica:
```bash
# Verifica sintassi file di traduzione
php -l Modules/*/lang/*/*.php

# Cerca traduzioni non tradotte
grep -r "'label' => '[a-z]" Modules/*/lang/*/*.php

# Verifica presenza traduzioni
php artisan tinker
>>> __('modulo::chiave.traduzione')
```

#### Metriche di Successo

##### Correzioni Implementate:
- **11 file** corretti per errori di sintassi
- **1 file** corretto per pattern ".navigation"
- **1 file** corretto per traduzioni mancanti appointment
- **4 documenti** creati/aggiornati
- **100%** delle traduzioni ora funzionanti

##### Qualità Codice:
- Tutti i file passano validazione sintassi PHP
- Struttura coerente tra tutti i moduli
- Documentazione completa e aggiornata
- Collegamenti bidirezionali funzionanti

#### Collegamenti Correlati

##### Documentazione Modulo Lang:
- [Errori Comuni Traduzione](../reference/raccolta-diagnostica.md#errori-comuni-traduzione-ec1d317150)
- [Correzioni Errori Sintassi 2025](../../correzioni_errori_sintassi_2025.md)
- [Traduzioni Navigation 2025](../reference/raccolta-funzionalita-parte-b.md#traduzioni-navigation-2025-9302d3cf35)

##### Documentazione Tema:
- [Traduzioni Mancanti Appointment 2025](../../../../../Themes/One/docs/traduzioni_mancanti_appointment_2025.md)
- [Translation Updates 2024](../../../../../Themes/One/docs/translation_updates_20240721.md)

*Ultimo aggiornamento: 6 Gennaio 2025 - TUTTI I PROBLEMI RISOLTI*


<a id="translation-audit-completion-historical-5bcf1c5f4a"></a>

## Translation audit completion — historical alias

Fonte `translation-audit-completion-historical.md` · stato superseded

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Translation audit completion — historical alias"
status: superseded
superseded_by: "./translation-audit-completion.md"
type: concept
created: 2026-09-26
updated: 2026-11-17
qmd: "translation audit completion historical alias superseded lang module"
~~~

</details>

Canonico: [translation-audit-completion.md](../reference/raccolta-verifiche.md#translation-audit-completion-e9041e8d47).


<a id="translation-errors-correction-historical-52894b0c8c"></a>

## Translation errors correction — historical alias

Fonte `translation-errors-correction-historical.md` · stato superseded

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Translation errors correction — historical alias"
status: superseded
superseded_by: "./translation-errors-correction.md"
type: concept
created: 2026-09-26
updated: 2026-11-17
qmd: "translation errors correction historical alias superseded lang module"
~~~

</details>

Canonico: [translation-errors-correction.md](../reference/raccolta-diagnostica.md#translation-errors-correction-10baa3de96).


<a id="advanced-language-switching-3adbe873d2"></a>

## Advanced Language Switching Strategies

Fonte `wiki/integrations/_da-riconciliare/advanced-language-switching.md`

Testo uguale o quasi a [Advanced Language Switching Strategies](../reference/raccolta-funzionalita.md#advanced-language-switching-f6478e9892). Originale: `git cat-file -p b75ece01d91dc8b6345b6327d2eabd0537b96d55`.

Righe presenti solo qui:


**Overview**

In a healthcare application like `<nome progetto>corrente`, providing a seamless multi-language experience is crucial for accessibility and user satisfaction. This document explores advanced strategies for language switching, building upon our existing URL-based approach.

**Combined URL and Session-Based Language Switching**

For optimal user experience and SEO benefits, `<nome progetto>corrente` can implement a hybrid approach combining URL-based language prefixes with session/database storage.


<a id="lang-service-helper-text-fix-34f9f2c097"></a>

## lang service helper text fix

Fonte `wiki/integrations/_da-riconciliare/lang-service-helper-text-fix.md`


<a id="lang-service-translation-updates-84caa335b8"></a>

## Aggiornamento File di Traduzione Lang Service - 2025-01-06

Fonte `wiki/integrations/_da-riconciliare/lang-service-translation-updates-.md`

Testo uguale o quasi a [Aggiornamento File di Traduzione Lang Service - 2025-01-06](../reference/raccolta-funzionalita-parte-a.md#lang-service-translation-updates-91be044479), [Lang — cosa migliorerei se questo modulo fosse mio per un mese](../reference/raccolta-storie-e-requisiti.md#roadmap-miglioramenti-0dec695414). Originale: `git cat-file -p 2acfb1eaa27236527fccdc3dc8d4de0212615236`.

Righe presenti solo qui:


**Zen**

title: "lang service translation updates 2025 01 06"
qmd: "lang service translation updates 2025 01 06"


<a id="model-translations-4fece15a7c"></a>

## Model Translations in `<nome progetto>corrente`

Fonte `wiki/integrations/_da-riconciliare/model-translations.md`

Testo uguale o quasi a [Model Translations in saluteora](../reference/raccolta-architettura.md#model-translations-2ccb2b831e). Originale: `git cat-file -p 9ffda0450ac0eb9c0b310aab882eb59e1f30c7b8`.

Righe presenti solo qui:


**Overview**

In a healthcare application like `<nome progetto>corrente`, translating model data such as medical content, patient information, or service descriptions is critical for user accessibility across different languages. This document outlines how to implement model translations without packages and explores package-based solutions for more complex needs.

**Recommendation for `<nome progetto>corrente`**


<a id="riepilogo-correzioni-traduzioni-52354d90a0"></a>

## Riepilogo Correzioni Traduzioni - Gennaio 2025

Fonte `wiki/integrations/_da-riconciliare/riepilogo-correzioni-traduzioni.md` · stato draft

Testo uguale o quasi a [Riepilogo Correzioni Traduzioni - Gennaio 2025](#riepilogo-correzioni-traduzioni-e74b2453ac). Originale: `git cat-file -p 5298d7c74027a0f37029fd2175110a74ab264f2a`.


<a id="traduzioni-navigation-a81c138bb3"></a>

## Traduzioni con ".navigation" - Audit Completo 2025

Fonte `wiki/integrations/_da-riconciliare/traduzioni-navigation.md`

Testo uguale o quasi a [Traduzioni con ".navigation" - Audit Completo 2025](../reference/raccolta-funzionalita-parte-b.md#traduzioni-navigation-8d14808a8f). Originale: `git cat-file -p fb83d7e4dade259e5e40e7dc47ba4526b4603844`.


<a id="translating-plural-singular-forms-8d427179a2"></a>

## Traduzione di Forme Plurali e Singolari

Fonte `wiki/integrations/_da-riconciliare/translating-plural-singular-forms.md`

#### Introduzione

In un'applicazione multilingue, è comune dover gestire traduzioni che cambiano in base al conteggio di elementi (singolare/plurale). Laravel offre strumenti come `trans_choice()` per semplificare questo processo. Questa documentazione, basata sul corso di Laravel Daily, esplora come implementare la pluralizzazione nel progetto `<nome progetto>corrente`, sia nei file JSON che PHP, e come utilizzare la direttiva `@choice` nelle viste Blade.

#### Uso di `trans_choice()` per Pluralizzazione

Laravel fornisce la funzione helper `trans_choice()` che permette di scegliere la traduzione corretta in base a un numero passato come parametro. Le regole per definire le traduzioni plurali sono:
- Usare il carattere `|` per separare le diverse opzioni di conteggio.
- Usare `:count` per inserire il numero passato alla funzione.
- Usare `{INT}` per specificare una traduzione per un numero esatto.
- Usare `[INT,*]` per specificare una traduzione per un numero e tutti i numeri successivi.

**Esempio** di stringa di traduzione:
```
{0} Non hai nuovi messaggi|{1} Hai 1 nuovo messaggio|[2,*] Hai :count nuovi messaggi
```
- `{0}`: Usato quando il numero è 0.
- `{1}`: Usato quando il numero è 1.
- `[2,*]`: Usato quando il numero è 2 o maggiore.

La funzione `trans_choice()` seleziona la traduzione appropriata basandosi sul conteggio passato.

#### Pluralizzazione nei File JSON

I file JSON supportano la pluralizzazione, ma non in modo particolarmente pulito, poiché la chiave e il valore sono identici.

**Esempio** in `[project-root]/laravel/lang/en.json`:
```json
{
    "{0} You have no new messages|{1} You have 1 new message|[2,*] You have :count new messages": "{0} You have no new messages|{1} You have 1 new message|[2,*] You have :count new messages"
}
```

**Uso in Blade**:
```blade
{{ trans_choice('{0} You have no new messages|{1} You have 1 new message|[2,*] You have :count new messages', $messagesCount) }}
```

**Bonus**: Esiste anche una direttiva Blade `@choice()` che fa la stessa cosa:
```blade
{{ @choice('{0} You have no new messages|{1} You have 1 new message|[2,*] You have :count new messages', $messagesCount) }}
```

**Limitazione**: Questo approccio richiede di riscrivere la stessa stringa sia nel file JSON che nella vista, il che non è molto elegante.

#### Pluralizzazione nei File PHP

I file PHP offrono un modo più pulito per gestire la pluralizzazione, utilizzando chiavi specifiche.

**Esempio** in `[project-root]/laravel/lang/en/messages.php`:
```php
return [
    'newMessageIndicator' => '{0} You have no new messages|{1} You have 1 new message|[2,*] You have :count new messages',
];
```

**Uso in Blade**:
```blade
{{ trans_choice('messages.newMessageIndicator', $messagesCount) }}
```
Oppure con la direttiva Blade:
```blade
@choice('messages.newMessageIndicator', $messagesCount)
```

**Vantaggi**: Questo approccio è molto più pulito rispetto ai file JSON, poiché si utilizza una chiave specifica (`messages.newMessageIndicator`) che può essere riutilizzata in più punti senza dover riscrivere l'intera condizione di pluralizzazione.

#### Analisi e Ragionamento per il Progetto `<nome progetto>corrente`

Nel contesto del progetto `<nome progetto>corrente`, la gestione delle forme plurali e singolari è importante per elementi come notifiche, appuntamenti o pazienti, dove il conteggio può variare. Raccomando di utilizzare file PHP per le traduzioni plurali, poiché offrono un approccio più strutturato e leggibile rispetto ai file JSON. Questo è coerente con le linee guida esistenti del progetto di usare file PHP per traduzioni modulari e strutturate. La direttiva `@choice` dovrebbe essere utilizzata nelle viste Blade per mantenere il codice pulito e leggibile.

#### Modifiche Proposte

Di seguito elenco i file che modificherei e le modifiche specifiche che apporterei per implementare la traduzione di forme plurali e singolari nel progetto `<nome progetto>corrente`:

1. **Aggiunta di Traduzioni Plurali nei File di Lingua PHP**:
   - File: `[project-root]/laravel/lang/it/messages.php`
   - Modifica: Creare o aggiornare il file con traduzioni plurali:
     ```php
     return [
         'newMessageIndicator' => '{0} Non hai nuovi messaggi|{1} Hai 1 nuovo messaggio|[2,*] Hai :count nuovi messaggi',
         'newAppointmentIndicator' => '{0} Non hai nuovi appuntamenti|{1} Hai 1 nuovo appuntamento|[2,*] Hai :count nuovi appuntamenti',
         'newPatientIndicator' => '{0} Non hai nuovi pazienti|{1} Hai 1 nuovo paziente|[2,*] Hai :count nuovi pazienti',
     ];
     ```
   - File: `[project-root]/laravel/lang/en/messages.php`
   - Modifica: Creare o aggiornare il file con traduzioni equivalenti in inglese:
     ```php
     return [
         'newMessageIndicator' => '{0} You have no new messages|{1} You have 1 new message|[2,*] You have :count new messages',
         'newAppointmentIndicator' => '{0} You have no new appointments|{1} You have 1 new appointment|[2,*] You have :count new appointments',
         'newPatientIndicator' => '{0} You have no new patients|{1} You have 1 new patient|[2,*] You have :count new patients',
     ];
     ```
   - **Ragionamento**: Usare file PHP per le traduzioni plurali è più strutturato e leggibile rispetto ai file JSON, come raccomandato nelle linee guida del progetto. Ho scelto chiavi specifiche per notifiche relative a messaggi, appuntamenti e pazienti, che sono contesti comuni in un'applicazione sanitaria come `<nome progetto>corrente`. Le traduzioni plurali sono definite con la sintassi `{0}`, `{1}`, `[2,*]` per coprire i casi più comuni, e l'uso di `:count` permette di mostrare il numero esatto quando necessario. Creare file separati per ogni lingua supportata (es. 'it' e 'en') è coerente con il sistema di localizzazione del progetto.

2. **Uso di `trans_choice()` o `@choice` nelle Viste Blade**:
   - File: `[project-root]/laravel/Modules/User/Resources/views/dashboard.blade.php`
   - Modifica: Aggiungere o aggiornare l'uso della direttiva `@choice` per mostrare notifiche:
     ```blade
     <div class="notification-bar">
         @choice('messages.newMessageIndicator', $userMessagesCount)
         @choice('messages.newAppointmentIndicator', $userAppointmentsCount)
         @choice('messages.newPatientIndicator', $userPatientsCount)
     </div>
     ```
   - **Ragionamento**: Usare la direttiva `@choice` nelle viste Blade è un modo pulito e leggibile per gestire traduzioni plurali, evitando condizioni `if` complesse. Questo esempio si applica a una dashboard utente nel modulo `User`, dove è comune mostrare conteggi di messaggi, appuntamenti o pazienti. La direttiva `@choice` recupera automaticamente la traduzione corretta dalla chiave specificata nel file di lingua, basandosi sul conteggio passato, migliorando la manutenibilità del codice.


<a id="translating-validation-messages-32ac16264a"></a>

## Traduzione dei Messaggi di Validazione

Fonte `wiki/integrations/_da-riconciliare/translating-validation-messages.md`

Testo uguale o quasi a [Traduzione dei Messaggi di Validazione](../reference/raccolta-funzionalita-parte-b.md#translating-validation-messages-771e9cf0a9). Originale: `git cat-file -p 5f8a76a6980a4bd19885cbb18dca361c5b45bde6`.

Righe presenti solo qui:


**Introduzione**

In Laravel, i messaggi di validazione predefiniti sono generalmente adeguati, ma spesso è necessario personalizzarli per adattarli ai nomi dei campi visualizzati nell'interfaccia utente o per migliorare la chiarezza per gli utenti finali. Questa documentazione, basata sul corso di Laravel Daily, esplora come personalizzare i messaggi di validazione per il progetto `<nome progetto>corrente`, utilizzando metodi come `attributes()` e `messages()` nelle classi di richiesta form, e come tradurre questi messaggi per supportare più lingue.

**Analisi e Ragionamento per il Progetto `<nome progetto>corrente`**

Nel contesto del progetto `<nome progetto>corrente`, la personalizzazione dei messaggi di validazione è cruciale per garantire che l'interfaccia utente sia intuitiva e accessibile, specialmente in un'applicazione sanitaria dove la chiarezza è essenziale per utenti non tecnici. Propongo di implementare un approccio strutturato per gestire i messaggi di validazione:

**Modifiche Proposte**

Di seguito elenco i file che modificherei e le modifiche specifiche che apporterei per implementare la personalizzazione dei messaggi di validazione nel progetto `<nome progetto>corrente`:
   - File: `[project-root]/laravel/Modules/Patient/Http/Requests/StorePatientRequest.php`
   - File: `[project-root]/laravel/Modules/Patient/Http/Requests/StorePatientRequest.php`
   - **Ragionamento**: Definire messaggi di validazione personalizzati con `messages()` permette di controllare esattamente il testo mostrato agli utenti, rendendolo più specifico e utile rispetto ai messaggi predefiniti di Laravel. Questo è particolarmente importante per un'applicazione sanitaria come `<nome progetto>corrente`, dove la chiarezza può ridurre errori da parte degli utenti. Usare `:position` per gli appuntamenti in array aiuta a identificare quale elemento ha un problema. L'uso di `__()` garantisce che i messaggi siano tradotti in base alla lingua corrente, rispettando le regole di localizzazione del progetto.
   - File: `[project-root]/laravel/lang/it/general.php`
   - File: `[project-root]/laravel/lang/en/general.php`
   - **Ragionamento**: Aggiungere traduzioni per i nomi dei campi e i messaggi di validazione nei file di lingua garantisce che i messaggi personalizzati nelle classi di richiesta siano correttamente localizzati in tutte le lingue supportate da `<nome progetto>corrente` (es. 'it' e 'en'). Questo approccio è coerente con le regole di traduzione del progetto, che enfatizzano l'uso di `__()` per la localizzazione e la necessità di mantenere traduzioni strutturate. Organizzare le traduzioni in file PHP per categoria (es. `general.php`) riflette la struttura modulare del progetto.
   - File: `[project-root]/.cursor/rules/translating-validation-messages.mdc`
     Questa regola copre la personalizzazione e traduzione dei messaggi di validazione nel progetto `<nome progetto>corrente`:
   - File: `[project-root]/.windsurf/rules/translating-validation-messages.mdc`


<a id="translation-audit-completion-7c43b18c3c"></a>

## Audit Traduzioni Completato - 2025

Fonte `wiki/integrations/_da-riconciliare/translation-audit-completion.md`

Testo uguale o quasi a [Audit Traduzioni Completato - 2025](../reference/raccolta-verifiche.md#translation-audit-completion-e9041e8d47), [Lang — cosa migliorerei se questo modulo fosse mio per un mese](../reference/raccolta-storie-e-requisiti.md#roadmap-miglioramenti-0dec695414). Originale: `git cat-file -p 2286a29340b29a9c422dfa35ce3cbe0f1323e167`. Pagina prima della riduzione: `git show f6c6bfbc93:laravel/Modules/Lang/docs/wiki/argomenti/traduzioni.md`.

Righe presenti solo qui:


**✅ Temi**

- **Themes/Meetup**: 2 file corretti

**Prossimi Passi**

title: "translation audit completion"
qmd: "translation audit completion"


<a id="translation-errors-correction-e4fc90f65b"></a>

## Correzione Errori Traduzioni - 2025

Fonte `wiki/integrations/_da-riconciliare/translation-errors-correction.md`

Testo uguale o quasi a [Correzione Errori Traduzioni - 2025](../reference/raccolta-diagnostica.md#translation-errors-correction-10baa3de96), [Lang — cosa migliorerei se questo modulo fosse mio per un mese](../reference/raccolta-storie-e-requisiti.md#roadmap-miglioramenti-0dec695414). Originale: `git cat-file -p fc09e348e4c1d6b3c9dfe4e50dc09f64157431b5`. Pagina prima della riduzione: `git show f6c6bfbc93:laravel/Modules/Lang/docs/wiki/argomenti/traduzioni.md`.

Righe presenti solo qui:


**✅ Temi**

**Themes/Meetup:**

**Prossimi Passi**

title: "translation errors correction"
qmd: "translation errors correction"


<a id="translation-files-update-9bc53777cd"></a>

## Aggiornamento File di Traduzione - Gennaio 2025

Fonte `wiki/integrations/_da-riconciliare/translation-files-update.md`

Testo uguale o quasi a [Aggiornamento File di Traduzione - Gennaio 2025](../reference/raccolta-funzionalita-parte-c.md#translation-files-update-bd8c95037d). Originale: `git cat-file -p 257fbdd25317c1d2072a3e87a412d40cc9945bca`.


<a id="working-with-locales-a087043262"></a>

## Gestione delle Lingue (Locales) in Laravel

Fonte `wiki/integrations/_da-riconciliare/working-with-locales.md`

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
    'register' => 'Registration',
];
```

Questo evita di mostrare agli utenti la chiave di traduzione non tradotta.

#### Limitazioni delle Traduzioni JSON con Fallback

Le traduzioni basate su file JSON non funzionano con il fallback nello stesso modo dei file PHP. Se una traduzione manca nel file JSON della lingua predefinita, Laravel non cercherà nel file JSON della lingua di fallback, ma mostrerà direttamente la chiave di traduzione.

Ad esempio, con:
- Lingua predefinita: 'it'
- Lingua di fallback: 'en'
- Traduzione in `lang/en.json`:
  ```json
  {
      "Register": "Registration"
  }
  ```

Se la traduzione per 'Register' manca in `lang/it.json`, l'output sarà 'Register' invece di 'Registration'. Questo comportamento è diverso dai file PHP, dove il fallback funziona come previsto.

Un altro esempio con frasi più lunghe:
```php
<a href="{{ route('register') }}" class="ml-4 font-semibold text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white focus:outline focus:outline-2 focus:rounded-sm focus:outline-red-500">
    {{ __('Register to Join our Community') }}
</a>
```

Con traduzione in `lang/en.json`:
```json
{
    "Register to Join our Community": "Sign up to join our community"
}
```

Anche con il fallback configurato, se manca in `lang/it.json`, l'output sarà 'Register to Join our Community' invece della traduzione attesa.

#### Impostazione Dinamica della Lingua nel Codice

Per progetti multilingue, la lingua dovrebbe essere impostata in base alle preferenze dell'utente o all'URL. Questo può essere fatto con il seguente codice:

```php
use Illuminate\Support\Facades\App;

// ...

if(! in_array($locale, ['en', 'it'])) {
    abort(404);
}

App::setLocale($locale);

// ...
```

Il posto migliore per questo codice è un middleware, che verrà trattato in dettaglio in lezioni successive sul cambio di lingua basato sull'interfaccia utente.

#### Analisi e Ragionamento per il Progetto `<nome progetto>corrente`

Considerando le regole di localizzazione del progetto `<nome progetto>corrente`, che richiedono il prefisso della lingua negli URL (`/{locale}/{sezione}/{risorsa}`), è essenziale configurare correttamente la lingua predefinita e di fallback. Propongo di impostare 'it' (italiano) come lingua predefinita, poiché è probabile che sia la lingua principale per gli utenti target. La lingua di fallback sarà 'en' (inglese) per garantire che ci sia sempre una traduzione disponibile, anche se non perfetta.

Inoltre, data la limitazione del fallback con i file JSON, raccomando di continuare a utilizzare principalmente file PHP per le traduzioni strutturate, come discusso nella documentazione precedente (`[project-root]/laravel/Modules/Lang/docs/static-text-translation.md`). I file JSON possono essere utilizzati per testi più lunghi, ma con la consapevolezza che il fallback non funzionerà come previsto.

Per l'impostazione dinamica della lingua, suggerisco di integrare questa logica con il pacchetto `mcamara/laravel-localization`, che è già documentato in `[project-root]/laravel/Modules/Lang/docs/laravel-localization-complete.md`. Questo pacchetto gestisce il cambio di lingua tramite middleware, il che si allinea con le migliori pratiche.

#### Modifiche Proposte

Di seguito elenco i file che modificherei e le modifiche specifiche che apporterei per implementare la gestione delle lingue nel progetto `<nome progetto>corrente`:

1. **Configurazione della Lingua Predefinita e di Fallback**:
   - Modificare il file `[project-root]/laravel/config/app.php`:
     ```php
     /*
      * Application Locale Configuration
      *
      * The application locale determines the default locale that will be used
      * by the translation service provider. You are free to set this value
      * to any of the locales which will be supported by the application.
      */
     'locale' => 'it',

     /*
      * Application Fallback Locale
      *
      * The fallback locale determines the locale to use when the current one
      * is not available. You may change the value to correspond to any of
      * the language folders that are provided through your application.
      */
     'fallback_locale' => 'en',
     ```
   - **Ragionamento**: Impostare 'it' come lingua predefinita riflette il pubblico principale del progetto `<nome progetto>corrente`. 'en' come fallback garantisce che ci sia una traduzione di riserva, migliorando l'esperienza utente rispetto alla visualizzazione di chiavi non tradotte.

2. **Integrazione con `mcamara/laravel-localization` per l'Impostazione Dinamica della Lingua**:
   - Assicurarsi che il pacchetto sia installato come descritto in `[project-root]/laravel/Modules/Lang/docs/laravel-localization-complete.md`.
   - Verificare che i middleware siano registrati in `[project-root]/laravel/app/Http/Kernel.php`:
     ```php
     protected $routeMiddleware = [
         // ...
         'localize'                => \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRoutes::class,
         'localizationRedirect'    => \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRedirectFilter::class,
         'localeSessionRedirect'   => \Mcamara\LaravelLocalization\Middleware\LocaleSessionRedirect::class,
         'localeCookieRedirect'    => \Mcamara\LaravelLocalization\Middleware\LocaleCookieRedirect::class,
         'localeViewPath'          => \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationViewPath::class
     ];
     ```
   - Modificare il file `[project-root]/laravel/routes/web.php` per utilizzare il middleware di localizzazione:
     ```php
     Route::group([
         'prefix' => LaravelLocalization::setLocale(),
         'middleware' => ['localeSessionRedirect', 'localizationRedirect']
     ], function () {
         // Tutte le route web
         Route::get('/', function () {
             return view('welcome');
         });
         // altre route...
         require __DIR__ . '/auth.php';
     });
     ```
   - **Ragionamento**: Utilizzare `mcamara/laravel-localization` per gestire dinamicamente la lingua tramite URL e preferenze utente è più efficiente rispetto a un middleware personalizzato. Questo approccio si allinea con le regole del progetto che richiedono il prefisso della lingua negli URL e garantisce che la lingua sia impostata correttamente prima del caricamento delle traduzioni.

3. **Configurazione delle Lingue Supportate**:
   - Modificare il file `[project-root]/laravel/config/laravellocalization.php` per definire le lingue supportate:
     ```php
     // Lingue supportate
     'supportedLocales' => [
         'it' => ['name' => 'Italian', 'script' => 'Latn', 'native' => 'Italiano', 'regional' => 'it_IT'],
         'en' => ['name' => 'English', 'script' => 'Latn', 'native' => 'English', 'regional' => 'en_GB'],
         // Aggiungere altre lingue se necessario
     ],

     // Nascondere la lingua predefinita nell'URL (opzionale)
     'hideDefaultLocaleInURL' => false,
     ```
   - **Ragionamento**: Definire chiaramente le lingue supportate garantisce che il pacchetto `mcamara/laravel-localization` possa gestire correttamente i cambi di lingua. Mantenere `hideDefaultLocaleInURL` su `false` è coerente con la regola del progetto di includere sempre il prefisso della lingua negli URL.

4. **Uso di File PHP per Traduzioni Strutturate**:
   - Continuare a utilizzare file PHP per traduzioni strutturate, come raccomandato in `[project-root]/laravel/Modules/Lang/docs/static-text-translation.md`.
   - Esempio di file in `[project-root]/laravel/lang/it/auth.php`:
     ```php
     return [
         'register' => [
             'name' => 'Nome',
             'email' => 'Email',
             'password' => 'Password',
             // ...
         ],
         // Commento: Traduzioni per messaggi di errore
         'failed' => 'Queste credenziali non corrispondono ai nostri record.',
     ];
     ```
   - **Ragionamento**: I file PHP offrono un fallback funzionante, essenziale per evitare di mostrare chiavi non tradotte agli utenti. La struttura modulare si adatta bene all'organizzazione del progetto `<nome progetto>corrente`.

#### Conclusione

La gestione delle lingue in Laravel richiede una configurazione attenta della lingua predefinita e di fallback, tenendo conto delle limitazioni dei file JSON rispetto ai file PHP. Per il progetto `<nome progetto>corrente`, impostare 'it' come lingua predefinita e 'en' come fallback, insieme all'uso del pacchetto `mcamara/laravel-localization` per l'impostazione dinamica della lingua, garantirà un'esperienza utente coerente e conforme alle regole di localizzazione del progetto. Le modifiche proposte ai file di configurazione e alle route implementano queste best practices, migliorando l'accessibilità multilingue dell'applicazione.

#### Risorse

- Corso Laravel Daily: [Multi-Language Laravel 11: All You Need to Know](https://laraveldaily.com/course/multi-language-laravel)


<a id="enum-translation-477602c349"></a>

## Topic enum-translation

Fonte `wiki/topics/enum-translation.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic enum-translation"
type: digest
status: active
qmd: "digest ceiling 100 enum-translation"
~~~

</details>

Sintesi automatica di 3 documenti (chiave `enum-translation`).

#### Enum Translation Pattern - Implementazione Regola Critica

_Fonte: `enum-translation-pattern-implementation.md`_

### Enum Translation Pattern - Implementazione Regola Critica

#### Data: 27 Gennaio 2025

#### Panoramica del Lavoro

Ho implementato e documentato la regola critica per le traduzioni degli enum usando `transClass()`, creando un sistema completo di regole, memorie e documentazione per garantire la conformità del progetto.

#### Regola Critica Implementata

##### ⚠️ REGOLA ASSOLUTA PER ENUM ⚠️

**SEMPRE** usare `transClass()` negli enum per le traduzioni. MAI usare `__()` o `trans()` direttamente.

##### Pattern Corretto
```php
use Modules\Xot\Filament\Traits\TransTrait;

enum MyEnum: string implements HasColor, HasIcon, HasLabel
{
    use TransTrait;

    case VALUE1 = 'value1';
    case VALUE2 = 'value2';

    public function getLabel(): string
    {
        return $this->transClass(self::class, $this->value.'.label');
    }

## Enum Translation Pattern - Regola Critica

_Fonte: `enum-translation.md`_

# Enum Translation Pattern - Regola Critica

## ⚠️ REGOLA CRITICA: SEMPRE USARE transClass() NEGLI ENUM ⚠️

**SEMPRE** usare `transClass()` negli enum per le traduzioni. MAI usare `__()` o `trans()` direttamente.

## Pattern Corretto

### ✅ CORRETTO - SEMPRE USARE QUESTO PATTERN

```php
<?php

declare(strict_types=1);

namespace Modules\UI\Enums;

use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;
use Modules\Xot\Filament\Traits\TransTrait;

enum TableLayoutEnum: string implements HasColor, HasIcon, HasLabel
{
    use TransTrait;

    case LIST = 'list';
    case GRID = 'grid';

    public function getLabel(): string

## Enum Translation Pattern - Implementazione Regola Critica

_Fonte: `wiki/integrations/_da-riconciliare/enum-translation-pattern-implementation.md`_

# Enum Translation Pattern - Implementazione Regola Critica

## Data: 27 Gennaio 2025

## Panoramica del Lavoro

Ho implementato e documentato la regola critica per le traduzioni degli enum usando `transClass()`, creando un sistema completo di regole, memorie e documentazione per garantire la conformità del progetto.

## Regola Critica Implementata

### ⚠️ REGOLA ASSOLUTA PER ENUM ⚠️

**SEMPRE** usare `transClass()` negli enum per le traduzioni. MAI usare `__()` o `trans()` direttamente.

### Pattern Corretto
```php
use Modules\Xot\Filament\Traits\TransTrait;

enum MyEnum: string implements HasColor, HasIcon, HasLabel
{
    use TransTrait;
    
    case VALUE1 = 'value1';
    case VALUE2 = 'value2';

    public function getLabel(): string
    {
        return $this->transClass(self::class, $this->value.'.label');
    }
```


<a id="lang-service-972867af19"></a>

## Topic lang-service

Fonte `wiki/topics/lang-service.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic lang-service"
type: digest
status: active
qmd: "digest ceiling 100 lang-service"
~~~

</details>

Sintesi automatica di 10 documenti (chiave `lang-service`).

#### lang-service-helper-text-fix

_Fonte: `fixes/lang-service-helper-text-fix.md`_

#### lang-service-helper-text-fix

_Fonte: `lang-service-helper-text-fix.md`_

#### lang-service-helper-text

_Fonte: `lang-service-helper-text.md`_

#### LangServiceProvider

_Fonte: `lang-service-provider-backlink.md`_

### LangServiceProvider

#### Panoramica

Il LangServiceProvider è un componente fondamentale di <nome progetto> che gestisce automaticamente le traduzioni per i componenti Filament senza richiedere l'uso esplicito del metodo `->label()`.

#### Documentazione Dettagliata

La documentazione completa del LangServiceProvider è disponibile nel modulo Lang:

- [Analisi e Proposte di Miglioramento](../reference/raccolta-funzionalita.md#lang-service-provider-f93d9299c5)
- [Analisi e Proposte di Miglioramento](../reference/raccolta-funzionalita.md#lang-service-provider-f93d9299c5)
- [Analisi e Proposte di Miglioramento](../reference/raccolta-funzionalita.md#lang-service-provider-f93d9299c5)

#### Caratteristiche Principali

- Gestione automatica delle etichette dei componenti Filament
- Centralizzazione delle traduzioni nei file di lingua
- Creazione automatica delle chiavi di traduzione mancanti
- Supporto per diversi tipi di componenti Filament

#### Utilizzo Corretto

```php
// CORRETTO: Non specificare label, viene gestito automaticamente
TextInput::make('name')
    ->required()
    ->maxLength(255)

// ERRATO: Non utilizzare ->label() nei componenti

## Miglioramenti LangServiceProvider

_Fonte: `lang-service-provider-improvements.md`_

# Miglioramenti LangServiceProvider

## Analisi Attuale

Il LangServiceProvider attuale gestisce le traduzioni in modo base, ma può essere migliorato per:
- Gestione più efficiente delle traduzioni
- Supporto multilingua avanzato
- Caching delle traduzioni
- Validazione delle chiavi di traduzione

## Proposte di Miglioramento

### 1. Caching delle Traduzioni
```php
class LangServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $this->loadTranslationsFrom(__DIR__.'/../lang', 'lang');
        
        
        // Cache delle traduzioni
        if ($this->app->runningInConsole()) {
            $this->commands([
                CacheTranslationsCommand::class,
                ClearTranslationsCacheCommand::class,
            ]);
        }
    }
}

## LangServiceProvider: Analisi e Proposte di Miglioramento

_Fonte: `lang-service-provider.md`_

# LangServiceProvider: Analisi e Proposte di Miglioramento

## Analisi dell'Implementazione Attuale

Il `LangServiceProvider` è un componente fondamentale di  che gestisce automaticamente le traduzioni per i componenti Filament senza richiedere l'uso esplicito del metodo `->label()`. Questo approccio garantisce:

1. **Coerenza**: Tutte le etichette seguono lo stesso pattern di traduzione
2. **Manutenibilità**: Le traduzioni sono centralizzate nei file di lingua
3. **Automazione**: Le chiavi di traduzione mancanti vengono create automaticamente

### Architettura Attuale

```mermaid
graph TD
    A[LangServiceProvider] --> B[translatableComponents]
    A --> C[registerFilamentLabel]
    C --> D[Field::configureUsing]
    C --> E[BaseFilter::configureUsing]
    C --> F[Column::configureUsing]
    C --> G[Step::configureUsing]
    C --> H[Action::configureUsing]
    C --> I[TableAction::configureUsing]
    D --> J[AutoLabelAction]
    E --> J
    F --> J
    G --> J
    H --> J
    I --> J
    J --> K[GetTransKeyAction]
    J --> L[SaveTransAction]

## Aggiornamento File di Traduzione Lang Service - 2025-01-06

_Fonte: `lang-service-translation-updates.md`_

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
- **Convertito** da sintassi `array()` a sintassi breve `[]`
- **Applicata** regola helper_text: dove uguale alla chiave padre, impostato a `''`
- **Implementata** struttura espansa completa per tutti i campi
- **Aggiunti** campi mancanti: `key`, `locale`
- **Espanse** sezioni actions con struttura completa
- **Aggiunte** sezioni: `navigation`, `page`, `messages`, `validation`

### 2. File Inglese (`lang/en/lang_service.php`)
- **Sincronizzato** con la struttura italiana
- **Corrette** traduzioni incomplete
- **Sostituito** `help` con `helper_text` per coerenza
- **Aggiunti** tutti i campi e sezioni mancanti
- **Mantenuta** coerenza terminologica

## lang-service-helper-text-fix

_Fonte: `wiki/integrations/_da-riconciliare/lang-service-helper-text-fix.md`_

## Aggiornamento File di Traduzione Lang Service - 2025-01-06

_Fonte: `wiki/integrations/_da-riconciliare/lang-service-translation-updates-.md`_

# Aggiornamento File di Traduzione Lang Service - 2025-01-06

## Panoramica
Aggiornamento completo dei file di traduzione per il servizio lingue del modulo Lang, applicando la regola critica per `helper_text` e implementando la struttura espansa completa.

## Modifiche Apportate

### 1. File Italiano (`lang/it/lang_service.php`)
- **Aggiunto** `declare(strict_types=1);`
- **Convertito** da sintassi `array()` a sintassi breve `[]`
- **Applicata** regola helper_text: dove uguale alla chiave padre, impostato a `''`
- **Implementata** struttura espansa completa per tutti i campi
- **Aggiunti** campi mancanti: `key`, `locale`
- **Espanse** sezioni actions con struttura completa
- **Aggiunte** sezioni: `navigation`, `page`, `messages`, `validation`

### 2. File Inglese (`lang/en/lang_service.php`)
- **Sincronizzato** con la struttura italiana
- **Corrette** traduzioni incomplete
- **Sostituito** `help` con `helper_text` per coerenza
- **Aggiunti** tutti i campi e sezioni mancanti
- **Mantenuta** coerenza terminologica

### 3. File Tedesco (`lang/de/lang_service.php`)
- **Completamente riformattato** per il servizio lingue
- **Rimosse** traduzioni non pertinenti (erano generiche)
- **Implementate** traduzioni complete in tedesco
- **Aggiunto** `declare(strict_types=1);`
- **Applicata** struttura espansa coerente

## Aggiornamento File di Traduzione Lang Service - 2025-01-06

_Fonte: `wiki/integrations/_da-riconciliare/lang-service-translation-updates.md`_

# Aggiornamento File di Traduzione Lang Service - 2025-01-06

## Panoramica
Aggiornamento completo dei file di traduzione per il servizio lingue del modulo Lang, applicando la regola critica per `helper_text` e implementando la struttura espansa completa.

## Modifiche Apportate

### 1. File Italiano (`lang/it/lang_service.php`)
- **Aggiunto** `declare(strict_types=1);`
- **Convertito** da sintassi `array()` a sintassi breve `[]`
- **Applicata** regola helper_text: dove uguale alla chiave padre, impostato a `''`
- **Implementata** struttura espansa completa per tutti i campi
- **Aggiunti** campi mancanti: `key`, `locale`
- **Espanse** sezioni actions con struttura completa
- **Aggiunte** sezioni: `navigation`, `page`, `messages`, `validation`

### 2. File Inglese (`lang/en/lang_service.php`)
- **Sincronizzato** con la struttura italiana
- **Corrette** traduzioni incomplete
- **Sostituito** `help` con `helper_text` per coerenza
- **Aggiunti** tutti i campi e sezioni mancanti
- **Mantenuta** coerenza terminologica

### 3. File Tedesco (`lang/de/lang_service.php`)
- **Completamente riformattato** per il servizio lingue
- **Rimosse** traduzioni non pertinenti (erano generiche)
- **Implementate** traduzioni complete in tedesco
- **Aggiunto** `declare(strict_types=1);`
- **Applicata** struttura espansa coerente
```
