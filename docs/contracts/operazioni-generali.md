---
title: "Contratti: operazioni generali — modulo Lang"
type: contract-group
module: Lang
owner: Lang
status: accepted
created: 2026-12-24
updated: 2026-12-24
qmd: "Lang Contratti: operazioni generali contratto invarianti"
---

# Contratti: operazioni generali

Contratti di comportamento delle operazioni di questo dominio, uno per sezione, a testo integrale. Il docblock di ogni classe rimanda qui con `@contract`.

- [<operazione> — contratto comportamentale](_template.md) · `contracts/_template.md` · stato proposed
- [AutoLabelAction](#auto-label-action-09ce570b50) · `contracts/auto-label-action.md` · stato accepted
- [CleanPlaceholderTranslationsAction](#clean-placeholder-translations-action-f5874e8615) · `contracts/clean-placeholder-translations-action.md` · stato accepted
- [GetAllModuleTranslationAction](#get-all-module-translation-action-f36c63b9cd) · `contracts/get-all-module-translation-action.md` · stato superseded
- [GetAllTranslationAction](#get-all-translation-action-abdb2030e7) · `contracts/get-all-translation-action.md` · stato accepted
- [GetDefaultTranslatableLocaleAction](#get-default-translatable-locale-action-f304cb7f27) · `contracts/get-default-translatable-locale-action.md` · stato accepted
- [GetTransPathAction](#get-trans-path-action-426e79a8cc) · `contracts/get-trans-path-action.md` · stato accepted
- [GetTranslatableLocalesAction](#get-translatable-locales-action-66114d0e5c) · `contracts/get-translatable-locales-action.md` · stato accepted
- [LanguageSwitcher: il markup della vista](#language-switcher-component-be06a715a4) · `contracts/language-switcher-component.md` · stato accepted
- [LanguageSwitcherWidget](#language-switcher-view-data-83346e14cb) · `contracts/language-switcher-view-data.md` · stato accepted
- [ListLocaleOptionsAction](#list-locale-options-action-97fa62c60e) · `contracts/list-locale-options-action.md` · stato accepted
- [MergeTranslationsAction](#merge-translations-action-b026096332) · `contracts/merge-translations-action.md` · stato accepted
- [PublishTranslationAction](#publish-translation-action-29d3ddaac4) · `contracts/publish-translation-action.md` · stato accepted
- [ReadTranslationFileAction](#read-translation-file-action-5ba88e267c) · `contracts/read-translation-file-action.md` · stato accepted
- [RecordMissingTranslationAction](#record-missing-translation-action-1074317653) · `contracts/record-missing-translation-action.md` · stato accepted
- [SaveTransAction](#save-trans-action-26cf0fc7e4) · `contracts/save-trans-action.md` · stato accepted
- [SyncTranslationsAction](#sync-translations-action-070aeabbf6) · `contracts/sync-translations-action.md` · stato accepted
- [TransArrayAction](#trans-array-action-b7b4f1b5e2) · `contracts/trans-array-action.md` · stato accepted
- [TransCollectionAction](#trans-collection-action-83c42de12f) · `contracts/trans-collection-action.md` · stato accepted
- [WriteTranslationFileAction](#write-translation-file-action-e9cac47d24) · `contracts/write-translation-file-action.md` · stato accepted

<a id="auto-label-action-09ce570b50"></a>

## AutoLabelAction

Fonte `contracts/auto-label-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — AutoLabelAction"
action: "Modules\\Lang\\Actions\\Filament\\AutoLabelAction"
module: Lang
status: accepted
tags: [contract, action, filament, translations, labels]
created: 2026-11-24
updated: 2026-12-03
qmd: "AutoLabelAction etichetta automatica Filament componente chiave traduzione chiamante stack debug_backtrace label helperText icon LANG-AUTOLABEL"
related:
  - ../adr/0004-filament-labels-from-module-translation-files.md
  - ../adr/0003-filament-labels-are-autoconfigured-by-lang-provider.md
  - ../adr/0004-filament-labels-from-module-translation-files.md
  - ../../app/Actions/Filament/AutoLabelAction.php
  - ../../app/Providers/LangServiceProvider.php
  - ../../tests/Feature/AutoLabelActionContractTest.php
~~~

</details>

Dà a ogni componente Filament (campo, colonna, filtro, entry, step, sezione, azione) l'etichetta e i testi presi dal
file di lingua del modulo che lo usa. È applicata a **tutti** i componenti da `LangServiceProvider::registerFilamentLabel()`
con `configureUsing()` (`app/Providers/LangServiceProvider.php:48-145`). Perché: [ADR 0003](../adr/0003-filament-labels-are-autoconfigured-by-lang-provider.md)
e [ADR 0004](../adr/0004-filament-labels-from-module-translation-files.md).
Sorgente: `app/Actions/Filament/AutoLabelAction.php:32-284`.

Test: `cd laravel && vendor/bin/pest Modules/Lang/tests/Feature/AutoLabelActionContractTest.php` (oppure `--group=LANG-AUTOLABEL-INV-1`).

### Input

| Parametro | Tipo | Note |
|---|---|---|
| `$component` | `Field\|Entry\|BaseFilter\|Column\|Step\|Action\|Section` | il componente appena creato |
| `$type` | `string` | `label` (default), `placeholder`, `helperText`, `description`, `heading`, `icon`, `tooltip` |

La chiave nasce dalla classe chiamante: `findCallerFrame()` scarta due frame del backtrace (`:73-74`) e prende il primo che è
un oggetto o una classe `Modules\…` concreta diversa dal componente (`:76-97`); la classe diventa chiave con Xot
`GetTransKeyAction` (es. `blog::article`, `:159`). Senza frame, la chiave è `lang::txt` (`:161`). Poi
`<chiave>.fields.<nome>.<tipo>` (`sections.<titolo>`, `steps.<etichetta>`, `actions.<nome>`), con il tipo in snake_case (`:200`).

### Output

- Lo stesso componente, modificato sul posto (anche quando non cambia niente).

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| LANG-AUTOLABEL-INV-1 | Se la chiave esiste nel file di lingua del modulo chiamante, il suo valore diventa l'etichetta (o il testo del tipo chiesto). Se cade, i pannelli mostrano il nome del campo. | `LANG-AUTOLABEL-INV-1` |
| LANG-AUTOLABEL-INV-2 | Una chiave mancante si chiede di salvarla (`SaveTransAction::execute`) solo per `label` (`:216`): mai per placeholder, testo d'aiuto, descrizione; e quei testi restano vuoti. Se cade, nei campi compare il nome del campo come testo d'aiuto. | `LANG-AUTOLABEL-INV-2` |
| LANG-AUTOLABEL-INV-3 | Un testo ausiliario (placeholder, helperText, …) uguale al nome del campo non si applica (`:219-221`). | `LANG-AUTOLABEL-INV-3` |
| LANG-AUTOLABEL-INV-4 | Una sezione senza titolo usa il segmento `empty` ma salva il valore vuoto, mai la parola «empty» (`:176-184`). Se cade, la sezione mostra «empty» come intestazione. | — (non dimostrato) |
| LANG-AUTOLABEL-INV-5 | Un'etichetta uguale al nome del componente (`executed_price`, `edit`) non si applica: resta quella di Filament; vale per tutti i tipi tranne `icon` (che per le azioni resta compreso). Se cade, nei form compaiono nomi di colonna (module_trade_fila5#36). | `LANG-AUTOLABEL-INV-5` |
| LANG-AUTOLABEL-INV-6 | Una traduzione che è un array, non una stringa, produce l'etichetta `FIX:<chiave>`, visibile, invece di un errore (`:227-231`). | — (non dimostrato) |

### Effetti collaterali

In ordine:

1. `debug_backtrace()` a ogni componente creato (`:73`): costo misurabile nelle pagine con molte colonne.
2. `GetTransKeyAction::execute()` per ricavare la chiave dalla classe chiamante.
3. `trans($label_key)` (lettura del file di lingua).
4. Solo per `label` con chiave mancante: `SaveTransAction::execute()` (`:216-218`), che scrive nel file di lingua solo dove
   l'interruttore lo permette (vedi [save-trans-action](#save-trans-action-26cf0fc7e4)).
5. Modifica del componente (`label()`, `placeholder()`, `helperText()`, `icon()`, …); per `icon` anche `iconButton()` quando esiste (`:251-272`).

### Errori

- Frame chiamante trovato ma senza `object` né `class` utilizzabile: il componente torna invariato, nessuna eccezione e nessuna
  scrittura (`:132-157`). Prima di questa versione lanciava `\Exception('No object class found')`: il vecchio testo del
  contratto era superato.
- Un `Step`, o un campo/azione senza nome stringa, fa fallire `Webmozart\Assert` (`:171`, `:191`, `:196`).
- Traduzione non stringa: etichetta `FIX:<chiave>` (INV-6), non un'eccezione.

### Non fa

- Non traduce i testi passati esplicitamente con `->label('…')`: il `configureUsing` gira alla creazione, una
  `->label()` successiva vince. Per questo nelle Resource non si scrivono etichette a mano: si aggiunge la chiave al file.
- Non crea le chiavi di placeholder, helper text o descrizione: vanno scritte a mano nel file di lingua.
- Non pulisce i segnaposto salvati in passato: lo fa [CleanPlaceholderTranslationsAction](#clean-placeholder-translations-action-f5874e8615).
- Non è la classe omonima `Modules\Xot\Actions\Filament\AutoLabelAction`: quella non è registrata in `configureUsing`.

### Limiti noti

- La chiave dipende dalla posizione nello stack: spostare un form in un'altra classe, o cambiare lo scarto `2` di
  `findCallerFrame()` (`:74`), riscrive le chiavi e quindi i file di lingua su disco.
- INV-4 e INV-6 non hanno un test che le provi: i test esistenti che esercitano quei rami
  (`tests/Unit/LangFinalGapsTest.php:321`, `LangCoverageGapsTest.php:359`, `LangHundredPercentCoverageTest.php:438`) asseriscono solo
  che `execute()` restituisca lo stesso oggetto componente, cosa che vale in ogni ramo.

### Riconciliazione documentale (2026-11-27)

Questo file aveva un conflitto Git irrisolto. La base è la variante più recente del contratto, con il riferimento a `app/Actions/Filament/AutoLabelAction.php` **esistente su `dev`**; la sua semantica, i group Pest citati e gli eventuali effetti non sono stati rieseguiti in questa sessione. Il confronto con il codice e i test resta il gate ECC della story owner. [Tracciamento root #15](https://github.com/laraxot/base_ptvx_fila5/issues/15).


<a id="clean-placeholder-translations-action-f5874e8615"></a>

## CleanPlaceholderTranslationsAction

Fonte `contracts/clean-placeholder-translations-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — CleanPlaceholderTranslationsAction"
action: "Modules\\Lang\\Actions\\CleanPlaceholderTranslationsAction"
module: Lang
status: accepted
tags: [contract, action, translations, lang-files, cleanup]
created: 2026-11-24
updated: 2026-11-26
qmd: "CleanPlaceholderTranslationsAction segnaposto helper_text placeholder label uguale al nome campo file lingua pulizia LANG-CLEAN"
related:
  - auto-label-action.md
  - ../../app/Actions/CleanPlaceholderTranslationsAction.php
  - ../../app/Console/Commands/CleanPlaceholderTranslationsCommand.php
  - ../../tests/Feature/CleanPlaceholderTranslationsActionTest.php
~~~

</details>

Toglie dai file di lingua le «traduzioni segnaposto» che `AutoLabelAction` scriveva in passato: `helper_text`,
`placeholder`, `description`, `tooltip`, `label`, `heading`, `hint` (`PLACEHOLDER_TYPES`, `:32`) uguali al nome del campo che li
contiene (comparivano in produzione come «route», «postal_code» sotto i campi). Chiamante verificato:
`php artisan lang:clean-placeholders {moduli?*} {--dry-run}` (`app/Console/Commands/CleanPlaceholderTranslationsCommand.php:19`).
Sorgente: `app/Actions/CleanPlaceholderTranslationsAction.php:28-151`.

Test: `cd laravel && vendor/bin/pest Modules/Lang/tests/Feature/CleanPlaceholderTranslationsActionTest.php`.

### Input

- `string $directory`: cartella da visitare ricorsivamente (di solito `lang/` di un modulo).
- `bool $dryRun = false`: solo elenco, nessuna scrittura.

### Output

- `array{files: list<string>, removed: int}`: file toccati (o da toccare) e numero di voci tolte, compresi i gruppi
  rimasti vuoti (`:115-118`). Cartella inesistente = `['files' => [], 'removed' => 0]` (`:41-43`).

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| LANG-CLEAN-INV-1 | Si toglie solo una voce di tipo segnaposto il cui valore è uguale alla chiave del gruppo che la contiene (`:125`); le traduzioni vere restano; un gruppo rimasto vuoto si toglie. Se cade, si perdono traduzioni vere. | `LANG-CLEAN-INV-1` |
| LANG-CLEAN-INV-2 | Un file che non è «solo dati» (variabili, funzioni, `new`, `::`, `use`, include, operatori: `isPureData`, `:83-104`) non si riscrive. Se cade, un file con logica resta «congelato» al valore calcolato qui. | `LANG-CLEAN-INV-2` |
| LANG-CLEAN-INV-3 | I file chiamati solo `.php` (senza nome) si cancellano (`:52-58`). | `LANG-CLEAN-INV-3` |
| LANG-CLEAN-INV-4 | Con `$dryRun` nessun file viene scritto o cancellato (`:54-56`, `:75-77`); il risultato è lo stesso. | — (non dimostrato) |

### Effetti collaterali

In ordine, per ogni file `.php` della cartella:

1. `unlink` dei file `.php` senza nome (solo se non `$dryRun`).
2. `file_get_contents` + controllo «solo dati» (`isPureData`).
3. `include` del file che passa il controllo (`:64`).
4. Se ci sono voci da togliere e non `$dryRun`: riscrittura con `<?php declare(strict_types=1); return [...]` (`:76`, formattazione
   propria: commenti e allineamenti originali si perdono).

### Errori

- Errori di lettura, scrittura o cancellazione escono come eccezioni PHP: un file a metà non viene ripristinato.

### Non fa

- Non tocca i file con logica: restano da pulire a mano.
- Non conosce le lingue né i moduli: lavora sulla cartella che riceve (il comando sceglie i moduli).
- Non impedisce che i segnaposto tornino: lo garantisce [AutoLabelAction](#auto-label-action-09ce570b50) (LANG-AUTOLABEL-INV-2).
- Non fa backup: usarla su un albero sotto git e controllare il diff.

### Limiti noti

- Un gruppo che era già vuoto prima della pulizia viene tolto e contato in `removed` come un segnaposto (`:115-118`).
- INV-4 non è provata: l'unico test esistente chiama `execute($dir)` senza `$dryRun`.

### Riconciliazione documentale (2026-11-27)

Questo file aveva un conflitto Git irrisolto. La base è la variante più recente del contratto, con il riferimento a `app/Actions/CleanPlaceholderTranslationsAction.php` **esistente su `dev`**; la sua semantica, i group Pest citati e gli eventuali effetti non sono stati rieseguiti in questa sessione. Il confronto con il codice e i test resta il gate ECC della story owner. [Tracciamento root #15](https://github.com/laraxot/base_ptvx_fila5/issues/15).


<a id="get-all-module-translation-action-f36c63b9cd"></a>

## GetAllModuleTranslationAction

Fonte `contracts/get-all-module-translation-action.md` · stato superseded

<details><summary>Metadati della fonte</summary>

~~~yaml
status: superseded
~~~

</details>

Azione gemella rimossa il 24 dicembre 2026 (#1286). Vale il contratto di
[GetAllTranslationAction](#get-all-translation-action-abdb2030e7), che faceva la stessa cosa.


<a id="get-all-translation-action-abdb2030e7"></a>

## GetAllTranslationAction

Fonte `contracts/get-all-translation-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — GetAllTranslationAction"
action: "Modules\\Lang\\Actions\\GetAllTranslationAction"
module: Lang
status: accepted
updated: 2026-11-26
qmd: "GetAllTranslationAction elenco file traduzione moduli locale sessione TranslationFileRowLoader LANG-ALLTRANS"
~~~

</details>

Elenca i file di traduzione di tutti i moduli per la lingua corrente: è la sorgente delle righe del modello `TranslationFile`
(Sushi) usato dall'editor Lang. Sorgente: `app/Actions/GetAllTranslationAction.php:20-59`. Corpo identico a
[get-all-module-translation-action](#get-all-module-translation-action-f36c63b9cd): duplicato.

Nessun test con il gruppo `LANG-ALLTRANS-INV-1` esiste oggi.

### Input

- Nessun argomento. Stessa lettura di sessione e stesso `setLocale` di `get-all-module-translation-action` (`:31-34`).

### Output

- `list<array{key: string, path: string}>`: `key` = `<modulo minuscolo>::<file>`, `path` = percorso assoluto.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| LANG-ALLTRANS-INV-1 | Elenca i file `Modules/*/lang/<locale>/*.php` con chiave `<modulo minuscolo>::<file>`, con la locale corrente dopo l'eventuale override di sessione `it`/`en`. Se cade, l'editor delle traduzioni elenca file della lingua sbagliata. | — (non dimostrato) |

### Effetti collaterali

- `app()->setLocale()` con sessione `it`/`en`: effetto globale sulla richiesta.
- Sola lettura del filesystem (`Safe\glob`).

### Errori

- Nessuna eccezione propria.

### Non fa

- Non deduplica con l'Action gemella.
- Chiamante verificato: `app/Models/Traits/TranslationFileRowLoader.php:35`. `database/seeders/TranslationFileSeeder.php` la cita solo in un commento.

### Limiti noti

- Il group è sul test `tests/Unit/LangHundredPercentCoverageTest.php:159`, che dipende dall'albero reale dei moduli (vedi il limite di
  `get-all-module-translation-action`). I test in `tests/Unit/Actions/GetAllTranslationActionTest.php` asseriscono `count >= 0` e non
  provano nulla: non hanno group.
- Il docblock `@see Modules/Lang/docs/translation-files.md` rimanda a un documento fuori da `docs/contracts/`: nessun conflitto, solo contesto.


<a id="get-default-translatable-locale-action-f304cb7f27"></a>

## GetDefaultTranslatableLocaleAction

Fonte `contracts/get-default-translatable-locale-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — GetDefaultTranslatableLocaleAction"
action: "Modules\\Lang\\Actions\\GetDefaultTranslatableLocaleAction"
module: Lang
status: accepted
updated: 2026-11-26
qmd: "GetDefaultTranslatableLocaleAction lingua di apertura editor default_locale fallback LangConfigData LANG-DEFLOC"
~~~

</details>

Sceglie la lingua con cui si apre l'editor delle traduzioni. Sorgente: `app/Actions/GetDefaultTranslatableLocaleAction.php:18-32`.
Nome: prima `ResolveDefaultTranslatableLocaleAction`; [ADR Xot 0016](../../../Xot/docs/adr/0016-action-names-get-not-resolve.md)
vieta il prefisso `Resolve`. La vecchia classe esiste ancora in `app/Actions/ResolveDefaultTranslatableLocaleAction.php` (corpo identico,
senza `@contract`): vedi Limiti noti.

Test: `cd laravel && vendor/bin/pest Modules/Lang/tests/Unit/Datas/LangConfigDataTest.php` (oppure `--group=LANG-DEFLOC-INV-1`).

### Input

- `string $fallback`: lingua di ripiego del chiamante (es. `app.locale` per le Resource, `it` per il selettore).

### Output

- `string`: il `default_locale` salvato se è tra le lingue di [GetTranslatableLocalesAction](#get-translatable-locales-action-66114d0e5c),
  altrimenti `$fallback` (`:24-30`).

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| LANG-DEFLOC-INV-1 | Un default salvato fuori dalle lingue scelte viene ignorato e si usa `$fallback`. Se cade, l'editor si apre in una lingua che non si può modificare. | `LANG-DEFLOC-INV-1` |
| LANG-DEFLOC-INV-2 | Senza default salvato (`null`) si usa `$fallback`: finché nessuno salva le impostazioni, le Resource rispondono come prima (`app.locale`). | `LANG-DEFLOC-INV-2` |
| LANG-DEFLOC-INV-3 | Un default salvato che è tra le lingue scelte viene restituito al posto di `$fallback`. Se cade, la scelta fatta nella pagina Impostazioni non ha effetto. | `LANG-DEFLOC-INV-3` |

### Effetti collaterali

- Nessuno: legge `LangConfigData::make()` (config del tenant) e chiama `GetTranslatableLocalesAction`.

### Errori

- Nessuna eccezione propria.

### Non fa

- Non salva nulla e non valida `$fallback`: un `$fallback` fuori dalle lingue scelte viene restituito com'è.
- Chiamanti verificati (produzione): `app/Filament/Resources/TranslationFileResource.php:22`, `app/Filament/Resources/LangBaseResource.php:20`,
  `app/Filament/Actions/LocaleSwitcherRefresh.php:26`. `Datas/LangConfigData.php` la cita solo in un `@see`.

### Limiti noti

- `ResolveDefaultTranslatableLocaleAction` è codice morto: `rg "ResolveDefaultTranslatableLocale"` in `laravel/` (esclusi `vendor/`, `node_modules/`)
  trova solo il file stesso e un cenno in `docs/bmad/architecture.md`. Candidata alla rimozione; la rimozione spetta al proprietario del modulo.
- INV-2 è provata passando dalla Resource (`TranslationFileResource::getDefaultTranslatableLocale()`), non dall'Action chiamata direttamente.


<a id="get-trans-path-action-426e79a8cc"></a>

## GetTransPathAction

Fonte `contracts/get-trans-path-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — GetTransPathAction"
action: "Modules\\Lang\\Actions\\GetTransPathAction"
module: Lang
status: accepted
updated: 2026-11-26
qmd: "GetTransPathAction percorso file traduzione chiave modulo lingua locale GetModulePathByGeneratorAction LANG-PATH"
~~~

</details>

Dalla chiave di traduzione ricava il percorso del file PHP di lingua. Sorgente: `app/Actions/GetTransPathAction.php:16-38`.

Test: `cd laravel && vendor/bin/pest Modules/Lang/tests/Unit/Actions/GetTransPathActionTest.php` (oppure `--group=LANG-PATH-INV-1`).

### Input

- `string $key`: forma `<modulo>::<gruppo>.<voce>...` (`:25-27`).

### Output

- `string`: `<cartella lang del modulo>/<locale corrente>/<primo segmento di gruppo>.php` (`:36`).

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| LANG-PATH-INV-1 | Il nome del file è il primo segmento del gruppo (`explode('.')[0]` dopo `::`), anche con chiavi a più punti. Se cade, `SaveTransAction` scrive in un file che `trans()` non legge. | `LANG-PATH-INV-1` |
| LANG-PATH-INV-2 | Se il generatore non risolve il modulo, usa `base_path('Modules/<modulo>/lang')` senza errore (`:29-33`). | — (non dimostrato) |
| LANG-PATH-INV-3 | La cartella è quella della locale corrente (`app()->getLocale()`, `:28`). | — (non dimostrato) |

### Effetti collaterali

- Nessuno: calcolo puro, nessuna creazione di cartelle né verifica di esistenza del file.

### Errori

- Nessuna eccezione propria. Qualsiasi `\Throwable` dal generatore (`GetModulePathByGeneratorAction`) viene ingoiato senza log (`:31-33`).

### Non fa

- Non crea la cartella né il file.
- Non valida la chiave: una chiave senza `::` usa l'intera chiave come namespace (`Str::before` restituisce la stringa intera) e come gruppo. Non verificato a runtime.
- Chiamante verificato (produzione): `SaveTransAction::persist()` (`app/Actions/SaveTransAction.php:68`).

### Limiti noti

- Il test che porta il group prova il nome del file (`messages.php`, `validation.php`, `file.php`) ma non la locale: `extracts language from app locale`
  asserisce solo che il percorso contenga `lang/`. Per questo la parte «locale» è INV-3, non dimostrata.


<a id="get-translatable-locales-action-66114d0e5c"></a>

## GetTranslatableLocalesAction

Fonte `contracts/get-translatable-locales-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — GetTranslatableLocalesAction"
action: "Modules\\Lang\\Actions\\GetTranslatableLocalesAction"
module: Lang
status: accepted
updated: 2026-11-26
qmd: "GetTranslatableLocalesAction lingue editor traduzioni lista vuota default LangConfigData supported_locales LANG-TRANSLOC"
~~~

</details>

Restituisce le lingue con cui lavora l'editor delle traduzioni. Sorgente: `app/Actions/GetTranslatableLocalesAction.php:18-34`.
Nome: prima `ResolveTranslatableLocalesAction` ([ADR Xot 0016](../../../Xot/docs/adr/0016-action-names-get-not-resolve.md) vieta `Resolve*`);
la vecchia classe (`app/Actions/ResolveTranslatableLocalesAction.php`, corpo identico) esiste ancora: vedi Limiti noti.

Test: `cd laravel && vendor/bin/pest Modules/Lang/tests/Unit/Datas/LangConfigDataTest.php` (oppure `--group=LANG-TRANSLOC-INV-1`).

### Input

- Nessun argomento. Legge `LangConfigData::make()->supported_locales` (config del tenant, `Datas/LangConfigData.php:40`).

### Output

- `list<string>`: solo stringhe non vuote, riindicizzate (`:27-31`).

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| LANG-TRANSLOC-INV-1 | Mai lista vuota: se non resta nulla, torna il default della Data (`['it', 'en']`, `LangConfigData.php:40`, `:32`). Se cade, un file del tenant rovinato a mano lascia l'editor senza lingue. | `LANG-TRANSLOC-INV-1` |
| LANG-TRANSLOC-INV-2 | Valori non stringa o stringhe vuote vengono scartati. | — (non dimostrato) |
| LANG-TRANSLOC-INV-3 | Le lingue salvate valide tornano nell'ordine salvato. Se cade, la scelta nella pagina Impostazioni non ha effetto sull'editor. | `LANG-TRANSLOC-INV-3` |

### Effetti collaterali

- Nessuno: sola lettura della config del tenant.

### Errori

- Nessuna eccezione propria.

### Non fa

- Non verifica che le lingue siano codici validi né che esistano in `laravellocalization.supportedLocales`.
- Chiamanti verificati (produzione): `app/Filament/Resources/TranslationFileResource.php:30`, `app/Filament/Resources/LangBaseResource.php:28`,
  `app/Filament/Resources/TranslationFileResource/Pages/EditTranslationFile.php:25`, `app/Filament/Actions/LocaleSwitcherRefresh.php:23`,
  e `GetDefaultTranslatableLocaleAction`.

### Limiti noti

- `ResolveTranslatableLocalesAction` è codice morto: `rg "ResolveTranslatableLocales"` in `laravel/` (esclusi `vendor/`, `node_modules/`) trova solo
  il file stesso e `ResolveDefaultTranslatableLocaleAction` (a sua volta senza chiamanti). Candidata alla rimozione (decisione del proprietario).
- INV-2 non ha test: `tests/Unit/Datas/LangConfigDataTest.php` prova solo la lista vuota, non i valori non stringa.


<a id="language-switcher-component-be06a715a4"></a>

## LanguageSwitcher: il markup della vista

Fonte `contracts/language-switcher-component.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml

title: "Contratto — LanguageSwitcher (markup della vista)"
action: "Modules\\Lang\\View\\Components\\LanguageSwitcher"
module: Lang
status: accepted
updated: 2026-11-26
qmd: "language-switcher vista blade markup a href details summary aria-current senza Livewire senza JavaScript lang::components.language-switcher LANG-SWITCHVIEW"
~~~

</details>

Cosa promette la vista `resources/views/components/language-switcher.blade.php` ai temi che la incorporano. I dati arrivano da
[language-switcher](language-switcher.md); la classe è la stessa (`app/View/Components/LanguageSwitcher.php`). Perché una vista autonoma senza Livewire:
[ADR 0006](../adr/0006-language-switcher-standalone-view.md).

Test: `cd laravel && vendor/bin/pest Modules/Lang/tests/Unit/LangCoverageBoostTest.php` (oppure `--group=LANG-SWITCHVIEW-INV-1`).

### Input

- `$current_locale` (stringa) e `$available_locales` (collezione con `code`, `name`, `native_name`, `flag`, `url`): vedi la tabella di [language-switcher](language-switcher.md).

### Output

- Un elemento `<li class="language-switcher-container">` con un `<details class="dropdown">`: il `<summary>` mostra bandiera e codice della lingua corrente (`:12-30`),
  l'elenco ha un `<a href>` per ogni lingua (`:34-39`).

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| LANG-SWITCHVIEW-INV-1 | Ogni lingua è un `<a href="{{ $locale['url'] }}">` con l'URL ricevuto, non un pulsante né un'azione Livewire (`:36`). Se cade, il cambio lingua non funziona senza JavaScript e non è indicizzabile. | `LANG-SWITCHVIEW-INV-1` |
| LANG-SWITCHVIEW-INV-2 | La vista non usa `$this`, né `wire:` né Alpine: funziona come componente Blade anonimo fuori da Livewire (`$this` in un componente Blade senza classe rompe il render). | `LANG-SWITCHVIEW-INV-2` |
| LANG-SWITCHVIEW-INV-3 | La lingua corrente ha `aria-current="page"` (`:38`). Se cade, i lettori di schermo non annunciano quale lingua è attiva. | — (non dimostrato) |
| LANG-SWITCHVIEW-INV-4 | Il menu si apre con `<details>`/`<summary>` nativi, senza JavaScript obbligatorio (`:12-13`). | — (non dimostrato) |

### Effetti collaterali

- Nessuno: sola resa. Usa `<x-heroicon-o-chevron-down>` e `<x-heroicon-o-check>` (pacchetto delle icone Heroicons): se mancano, il render fallisce.

### Errori

- Una lingua senza chiave `flag`, `native_name` o `name` produce un errore Blade (indice non definito): la vista si fida dei dati di `getAvailableLocales()`, che li produce sempre.

### Non fa

- Non calcola gli URL e non sceglie le lingue.
- Non carica CSS né JS: le classi (`dropdown`, `menu`, `btn`) sono del tema che la incorpora; fuori da un tema con quelle classi il menu è un elenco non stilato.
- Non salva la preferenza di lingua: lo fa la rotta localizzata.

### Limiti noti

- Il test di INV-1 e INV-2 (`tests/Unit/LangCoverageBoostTest.php:195-221`) asserisce solo `href=` e l'assenza della stringa `$this` nell'HTML renderizzato: non verifica che l'URL sia quello del widget né l'assenza di `wire:`.
- La vista ha l'etichetta `aria-label` presa da `lang::widgets.language_switcher.select_language`: la chiave non è verificata da un test in questa passata.


<a id="language-switcher-view-data-83346e14cb"></a>

## LanguageSwitcherWidget

Fonte `contracts/language-switcher-view-data.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml

title: "Contratto — LanguageSwitcherWidget (lingue, URL, cambio lingua)"
action: "Modules\\Lang\\Filament\\Widgets\\LanguageSwitcherWidget"
module: Lang
status: accepted
updated: 2026-11-26
qmd: "LanguageSwitcherWidget lingue disponibili getLanguageUrl changeLanguage redirect getViewData langs LaravelLocalization UnsupportedLocaleException LANG-SWITCHWIDGET"
~~~

</details>

Il widget Livewire/Filament che offre le lingue supportate, gli URL localizzati e il cambio lingua. È la sorgente dei dati del componente
[language-switcher](language-switcher.md). Sorgente: `app/Filament/Widgets/LanguageSwitcherWidget.php`
(`canView` `:42`, `getAvailableLocales` `:73`, `changeLanguage` `:100`, `getLanguageUrl` `:116`, `getViewData` `:135`, `isValidLocale` `:156`).
Perché `LaravelLocalization` e non un elenco fisso: [ADR 0001](../adr/0001-cambio-lingua-con-url-localizzato.md).

Test: `cd laravel && vendor/bin/pest Modules/Lang/tests/Unit/Filament/LanguageSwitcherWidgetTest.php` (oppure `--group=LANG-SWITCHWIDGET-INV-1`).

### Input

- `changeLanguage(string $locale)`, `getLanguageUrl(string $locale)`; `getAvailableLocales()` e `exposeViewData()` senza argomenti.

### Output

- `getAvailableLocales()`: `Collection` di `code`, `name`, `native_name`, `flag` (`null` se la configurazione della lingua non ha la chiave `flag`, `:84`).
- `getLanguageUrl()`: `string`.
- `exposeViewData()` / `getViewData()`: `array{available_locales: Collection, lang: string, langs: Collection}`, dove `langs` mappa `codice => ['url', 'native']` (`:135-153`).

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| LANG-SWITCHWIDGET-INV-1 | Le lingue disponibili sono quelle di `LaravelLocalization::getSupportedLocales()`, nell'ordine della configurazione: nessun elenco fisso `it/en/de`. Se cade, aggiungere una lingua alla config non la mostra nel selettore. | `LANG-SWITCHWIDGET-INV-1` |
| LANG-SWITCHWIDGET-INV-2 | `getLanguageUrl()` ripiega su `/<codice>` se `LaravelLocalization` non restituisce una stringa (`:116-124`). | `LANG-SWITCHWIDGET-INV-2` |
| LANG-SWITCHWIDGET-INV-3 | `getLanguageUrl()` ripiega su `/<codice>` se `LaravelLocalization` lancia `UnsupportedLocaleException` (`:120-122`). | — (non dimostrato) |
| LANG-SWITCHWIDGET-INV-4 | `changeLanguage()` con una lingua supportata reindirizza all'URL localizzato (`:106`). | `LANG-SWITCHWIDGET-INV-4` |
| LANG-SWITCHWIDGET-INV-5 | `changeLanguage()` con una lingua non supportata non reindirizza (`:102-104`). Se cade, un parametro manipolato porta a un URL arbitrario `/<testo>`. | — (non dimostrato) |
| LANG-SWITCHWIDGET-INV-6 | I dati per la vista hanno le chiavi `available_locales`, `lang` e `langs` (`:148-152`). | `LANG-SWITCHWIDGET-INV-6` |
| LANG-SWITCHWIDGET-INV-7 | Il widget non è auto-scoperto dai pannelli Filament (`$isDiscovered = false`, `:37`). Se cade, compare in ogni dashboard. | `LANG-SWITCHWIDGET-INV-7` |

### Effetti collaterali

- `changeLanguage()` chiama `$this->redirect()` di Livewire: nessuna scrittura di sessione né di cookie da parte del widget; la lingua cambia con la richiesta all'URL localizzato.
- Una chiamata a `LaravelLocalization::getLocalizedURL($locale, null, [], true)` per ogni lingua a ogni `getViewData()`.

### Errori

- Nessuna eccezione al chiamante: `UnsupportedLocaleException` è catturata (INV-3), una lingua non valida è ignorata (INV-5).

### Non fa

- Non cambia `app()->setLocale()`.
- Non salva la lingua preferita dell'utente.
- Non decide se mostrarsi: `canView()` restituisce sempre `true` (vedi Limiti noti).

### Limiti noti

- `canView()` (`:42-45`) non legge nessuna configurazione. `lang.language_switcher.enabled` non è letta in `app/` né in `config/` (`rg language_switcher.enabled` trova solo i test):
  il ramo «disabilitato» di `LanguageSwitcher::render()` è raggiungibile solo sostituendo il widget nei test.
- INV-5 non ha un'asserzione: `tests/Unit/LangHundredPercentCoverageTest.php` chiama `changeLanguage` con una lingua non supportata senza verificare l'assenza di redirect.
- INV-6 e INV-4 condividono il test `tests/Unit/LangHundredPercentCoverageTest.php:620-647` (gruppo doppio) e `LanguageSwitcherWidgetTest.php:67` (INV-4).


<a id="list-locale-options-action-97fa62c60e"></a>

## ListLocaleOptionsAction

Fonte `contracts/list-locale-options-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — ListLocaleOptionsAction"
action: "Modules\\Lang\\Actions\\ListLocaleOptionsAction"
module: Lang
status: accepted
updated: 2026-11-26
qmd: "ListLocaleOptionsAction etichette lingue bandiera nome nativo laravellocalization supportedLocales selettore LANG-LOCOPT"
~~~

</details>

Produce le etichette dei selettori di lingua: bandiera dal codice regionale e nome nativo. Sorgente: `app/Actions/ListLocaleOptionsAction.php:20-64`.

Test: `cd laravel && vendor/bin/pest Modules/Lang/tests/Unit/Datas/LangConfigDataTest.php` (oppure `--group=LANG-LOCOPT-INV-1`).

### Input

- `?array $codes`: codici da elencare, nell'ordine dato. `null`: tutte le lingue di `laravellocalization.supportedLocales` (`:30-31`).

### Output

- `array<string, string>`: `codice => "<bandiera> <Nome nativo>"`, con il trim finale (`:41`). Il nome nativo ha la prima lettera maiuscola (`Str::ucfirst`, `:40`).

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| LANG-LOCOPT-INV-1 | Le chiavi seguono l'ordine di `$codes`; con `null` l'ordine di `supportedLocales`. Se cade, i selettori mostrano le lingue in un ordine diverso da quello scelto nelle impostazioni. | `LANG-LOCOPT-INV-1` |
| LANG-LOCOPT-INV-2 | Un codice assente da `supportedLocales`, o senza nome nativo, produce come etichetta il solo codice (`:40`). | `LANG-LOCOPT-INV-2` (solo il caso «assente da config») |
| LANG-LOCOPT-INV-3 | La bandiera è vuota se il regionale non ha un paese di due lettere alfabetiche (`it` senza `_IT`: `:52-55`). | — (non dimostrato) |

### Effetti collaterali

- Nessuno: sola lettura di `config('laravellocalization.supportedLocales')`.

### Errori

- Nessuna eccezione. Una config non array diventa lista vuota (`:31`).

### Non fa

- Non valida i codici passati: un codice inesistente compare con la sola etichetta-codice.
- Chiamanti verificati (produzione): `app/Filament/Pages/SettingPage.php:26` e `app/Filament/Actions/LocaleSwitcherRefresh.php:23`.

### Limiti noti

- Il test `locale options show flag and native name, in the order asked` copre il caso `['xx']` (codice assente da config) ma non quello di un codice
  presente senza `native`: per quello INV-2 è dimostrata solo a metà.


<a id="merge-translations-action-b026096332"></a>

## MergeTranslationsAction

Fonte `contracts/merge-translations-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — MergeTranslationsAction"
action: "Modules\\Lang\\Actions\\MergeTranslationsAction"
module: Lang
status: accepted
updated: 2026-11-26
qmd: "MergeTranslationsAction fonde file traduzione array_merge override ultimo vince LANG-MERGE"
~~~

</details>

Fonde più array di traduzione in uno. Sorgente: `app/Actions/MergeTranslationsAction.php:17-37`.

Test: `cd laravel && vendor/bin/pest --group=LANG-MERGE-INV-1`.

### Input

- `array $translationFiles`: lista di array associativi, uno per file.

### Output

- `array<string, mixed>`: risultato di `array_merge` applicato in sequenza (`:30-35`).

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| LANG-MERGE-INV-1 | Per le chiavi stringa vince l'ultimo file della lista; le chiavi presenti solo nei file precedenti restano. Il docblock dice «LIFO»: il comportamento reale è «ultimo vince». | `LANG-MERGE-INV-1` |
| LANG-MERGE-INV-2 | La fusione è superficiale: un array annidato del file successivo sostituisce quello precedente intero, non viene fuso in profondità. | — (non dimostrato) |

### Effetti collaterali

- Nessuno.

### Errori

- Nessuno proprio. Un elemento non array fa lanciare `array_merge` (`TypeError`).

### Non fa

- Non fonde in profondità (vedi INV-2).
- Non ha chiamanti nel codice di produzione: `rg MergeTranslationsAction` fuori da `tests/` e `docs/` non trova altro che il file stesso. Candidata alla rimozione (decisione del proprietario).

### Limiti noti

- `array_merge` riaccoda le chiavi numeriche invece di sovrascriverle: INV-1 vale per le sole chiavi stringa.


<a id="publish-translation-action-29d3ddaac4"></a>

## PublishTranslationAction

Fonte `contracts/publish-translation-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — PublishTranslationAction"
action: "Modules\\Lang\\Actions\\PublishTranslationAction"
module: Lang
status: accepted
updated: 2026-11-26
qmd: "PublishTranslationAction pubblica traduzione singola voce item value SaveArrayAction file lingua LANG-PUB"
~~~

</details>

Imposta una singola voce di un file di traduzione e riscrive il file se il contenuto cambia. Sorgente: `app/Actions/PublishTranslationAction.php:17-54`.

Test: `cd laravel && vendor/bin/pest --group=LANG-PUB-INV-1`.

### Input

- `TranslationData $translationData`: fornisce `getFilename()`, `getData()`, `item` e `value` (`:34`, `:41`, `:43`).

### Output

- `void`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| LANG-PUB-INV-1 | Il file viene riscritto solo se l'array dopo `Arr::set` è diverso da quello letto (`:44`). Se la voce ha già quel valore, nessuna scrittura. Se cade, ogni pubblicazione riscrive il file anche a vuoto. | `LANG-PUB-INV-1` |
| LANG-PUB-INV-2 | Quando il valore cambia, la scrittura va al percorso `getFilename()` con l'array aggiornato (`:46-51`). | `LANG-PUB-INV-2` |

### Effetti collaterali

In ordine: lettura dei dati correnti (`getData()`), `Arr::set` su una copia, confronto, poi (solo se diverso) scrittura del file di lingua con
`Modules\Xot\Actions\Arr\SaveArrayAction`. Nessun backup, nessuna pulizia della cache.

### Errori

- Le eccezioni di `SaveArrayAction` si propagano.

### Non fa

- Non valida `item` né `value`.
- Non crea backup (a differenza di [write-translation-file-action](#write-translation-file-action-e9cac47d24)).
- Non ha chiamanti nel codice di produzione: `rg PublishTranslationAction` fuori da `tests/` e `docs/` non trova altro che il file stesso. Candidata alla rimozione (decisione del proprietario).

### Limiti noti

- Restano due blocchi di codice commentato (`:26-40`, vecchia lettura del file): non attivi.
- INV-2 è provata sul percorso e sul valore scritti, non sull'identità della classe che scrive (nel test `writes when item value changes` gira la `SaveArrayAction` reale).


<a id="read-translation-file-action-5ba88e267c"></a>

## ReadTranslationFileAction

Fonte `contracts/read-translation-file-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — ReadTranslationFileAction"
action: "Modules\\Lang\\Actions\\ReadTranslationFileAction"
module: Lang
status: accepted
updated: 2026-11-26
qmd: "ReadTranslationFileAction legge file traduzione require array toPhp rendering PHP LANG-READ"
~~~

</details>

Legge un file di traduzione PHP e ne rende il contenuto come codice PHP. Sorgente: `app/Actions/ReadTranslationFileAction.php:16-105`.
Due responsabilità nello stesso file: lettura (`execute`, `:28-55`) e rendering (`toPhp`, `:63-70`).

Test: `cd laravel && vendor/bin/pest Modules/Lang/tests/Unit/Actions/ReadTranslationFileActionTest.php` (oppure `--group=LANG-READ-INV-4`).

### Input

- `execute(string $filePath)`: percorso di un file che restituisce un array.
- `toPhp(array $translations)`: array con chiavi stringa (annidate incluse).

### Output

- `execute`: `array<string, mixed>`, il valore restituito dal file.
- `toPhp`: stringa `<?php\n\nreturn [...];\n`, indentata a 4 spazi.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| LANG-READ-INV-1 | File inesistente: `\Exception` «File di traduzione non trovato» (`:30-32`). Se cade, `require` produce un warning PHP invece di un errore leggibile. | `LANG-READ-INV-1` |
| LANG-READ-INV-2 | File non leggibile: `\Exception` «non leggibile» (`:34-36`). | `LANG-READ-INV-2` (il test salta se gira come root: i bit di permesso non si applicano) |
| LANG-READ-INV-3 | Il file deve restituire un array: altrimenti `\Exception` «non valido» (`:41-43`). | `LANG-READ-INV-3` |
| LANG-READ-INV-4 | `toPhp` produce chiavi e valori con escape, array annidati come `[...]` indentati, numeri, booleani e null con il loro tipo, `Htmlable`, `Stringable` ed enum come testo; ogni altro oggetto lancia `\InvalidArgumentException`. Se cade, il file scritto da [write-translation-file-action](#write-translation-file-action-e9cac47d24) cambia significato o non si carica. | `LANG-READ-INV-4` |

### Effetti collaterali

- `execute` esegue il codice del file con `require` (`:39`). Il modello di fiducia assume file di lingua del progetto.
- Nessuna scrittura.

### Errori

- `\Exception` per file mancante, non leggibile, non array (INV-1..3).
- `Webmozart\Assert\InvalidArgumentException` per chiavi non stringa, nel file letto (`:48`) o annidate in `toPhp` (`:89`): non dimostrato da un test.

### Non fa

- Non verifica la sintassi dell'output di `toPhp`: lo fa `write-translation-file-action` prima di scrivere.
- Non scrive il file.
- Chiamante verificato (produzione) per `toPhp`: `WriteTranslationFileAction` (`app/Actions/WriteTranslationFileAction.php:39-40`). `execute` non ha chiamanti fuori dai test.

### Limiti noti

- Il test di INV-2 (`throws exception for unreadable file`) è marcato `skip` quando l'utente è root: nelle esecuzioni come root la regola non viene provata.


<a id="record-missing-translation-action-1074317653"></a>

## RecordMissingTranslationAction

Fonte `contracts/record-missing-translation-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — RecordMissingTranslationAction"
action: "Modules\\Lang\\Actions\\Translation\\RecordMissingTranslationAction"
module: Lang
status: accepted
updated: 2026-11-26
qmd: "RecordMissingTranslationAction traduzione mancante database firstOrCreate translator adapter namespace group item LANG-MISS"
~~~

</details>

Registra nel database una chiave di traduzione mancante. Sorgente: `app/Actions/Translation/RecordMissingTranslationAction.php:21-56`.

Test: `cd laravel && vendor/bin/pest --group=LANG-MISS-INV-2`.

### Input

- `string $key`: `<namespace>::<gruppo>.<voce>`, oppure `<gruppo>.<voce>`, oppure `<gruppo>` (`parseKey`, `:40-55`).
- `string $locale`.

### Output

- `void`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| LANG-MISS-INV-1 | Una riga per combinazione `(lang, namespace, group, item)`: `firstOrCreate` (`:29-34`). Se cade, ogni chiamata aggiunge un duplicato. | — (non dimostrato) |
| LANG-MISS-INV-2 | Senza `::` il namespace è `*`; senza `.` l'`item` è `null`. Se cade, la riga finisce con namespace e gruppo sbagliati. | `LANG-MISS-INV-2` |

### Effetti collaterali

- Una SELECT e, se assente, una INSERT sul modello `Models/Translation`. Nessuna transazione.

### Errori

- Le eccezioni del database si propagano.

### Non fa

- Non scrive nei file di lingua. Non traduce.
- Chiamante verificato (produzione): `app/Adapters/TranslatorAdapter.php:102`. L'adattatore non è registrato: `registerTranslator()` è commentata in
  `LangServiceProvider::boot()` (`app/Providers/LangServiceProvider.php:43`), quindi oggi l'Action non gira in produzione.

### Limiti noti

- `firstOrCreate` non è atomico: due richieste concorrenti possono creare duplicati. `rg unique database/migrations/*translation*` non trova indici univoci
  nelle migrazioni di `translations` (verificato 2026-11-26).
- INV-1 non ha un test: `LangHundredPercentCoverageTest.php:279` chiama l'Action con tre chiavi diverse e conta 3 righe, ma non la richiama con la stessa chiave.


<a id="save-trans-action-26cf0fc7e4"></a>

## SaveTransAction

Fonte `contracts/save-trans-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — SaveTransAction"
action: "Modules\\Lang\\Actions\\SaveTransAction"
module: Lang
status: accepted
tags: [contract, action, translations, lang-files]
created: 2026-11-24
updated: 2026-12-23
qmd: "SaveTransAction salva chiave traduzione file lingua save_missing_translations isLocal persist pannello Lang LANG-SAVETRANS"
related:
  - ../adr/0010-chiavi-mancanti-mai-scritte-da-una-visita.md
  - ../adr/0007-missing-translations-written-only-in-local.md
  - ../../../../config/lang.php
  - ../../app/Actions/SaveTransAction.php
  - ../../tests/Feature/SaveTransActionDefaultTest.php
  - ../../tests/Feature/SaveTransActionRespectsSwitchTest.php
~~~

</details>

Scrive una chiave di traduzione nel file PHP di lingua del modulo. Due ingressi con regole diverse (sorgente `app/Actions/SaveTransAction.php`):

- `execute()` (`:30-48`): la chiama `AutoLabelAction` quando un'etichetta manca; scrive solo se l'interruttore lo permette.
- `persist()` (`:56-109`): la chiama il pannello di traduzione (`app/Filament/Resources/TranslationFileResource/Pages/EditTranslationFile.php:137`) quando il
  traduttore preme «Salva»; scrive sempre.

Perché l'interruttore: [ADR 0010](../adr/0010-chiavi-mancanti-mai-scritte-da-una-visita.md) (supera l'[ADR 0007](../adr/0007-missing-translations-written-only-in-local.md)).

Test: `cd laravel && vendor/bin/pest Modules/Lang/tests/Feature/SaveTransActionDefaultTest.php Modules/Lang/tests/Feature/SaveTransActionRespectsSwitchTest.php Modules/Lang/tests/Unit/LangCoverageGapsTest.php Modules/Lang/tests/Unit/LangHundredPercentCoverageTest.php Modules/Lang/tests/Unit/NoAutoWrittenUserMenuKeysTest.php` (INV-1..6 nei due Feature, INV-11 e INV-1 sulla config distribuita in `NoAutoWrittenUserMenuKeysTest.php`, INV-7 in `LangCoverageGapsTest.php:156`, INV-8 e INV-9 in `LangHundredPercentCoverageTest.php`).

### Input

| Parametro | Tipo | Note |
|---|---|---|
| `$key` | `string` | chiave completa `modulo::file.percorso.nel.file` (es. `blog::article.fields.title.label`) |
| `$data` | `array\|int\|string\|Htmlable\|null` | valore da scrivere in quel punto |

Il file è risolto da [GetTransPathAction](#get-trans-path-action-426e79a8cc): `<cartella lang del modulo>/<locale corrente>/<file>.php`. L'interruttore è
`Config::get('lang.save_missing_translations', false)`, impostato da `laravel/config/lang.php` con `LANG_SAVE_MISSING_TRANSLATIONS` (assente = spento).

### Output

- `void`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| LANG-SAVETRANS-INV-1 | Senza configurazione esplicita `execute()` non scrive: né in produzione, né in staging, né sotto test; `laravel/config/lang.php` distribuito ha l'interruttore spento. Se cade, un file di lingua riscritto a runtime può far cadere in 500 ogni pagina che lo carica. | `LANG-SAVETRANS-INV-1` |
| LANG-SAVETRANS-INV-2 | Senza configurazione esplicita non scrive neanche in `local`, anche quando la richiesta arriva da `AutoLabelAction` per un'azione senza etichetta (#1284). Se cade, ogni pagina aperta in locale modifica i file di lingua del repository. | `LANG-SAVETRANS-INV-2` |
| LANG-SAVETRANS-INV-3 | `lang.save_missing_translations` impostata (`true` o `false`) vince sempre sull'ambiente. | `LANG-SAVETRANS-INV-3` |
| LANG-SAVETRANS-INV-4 | `persist()` scrive anche con l'interruttore spento: il salvataggio dal pannello funziona in produzione. | `LANG-SAVETRANS-INV-4` |
| LANG-SAVETRANS-INV-5 | Aggiungere una chiave conserva tutte le altre del file (lettura, `Arr::set`, riscrittura: `:78`, `:91-93`). | `LANG-SAVETRANS-INV-5` |
| LANG-SAVETRANS-INV-6 | Una chiave senza nome file (`modulo::` o `modulo::.x`) non produce `lang/<locale>/.php`: l'errore va a `report()` e non si scrive (`:58-64`). | `LANG-SAVETRANS-INV-6` |
| LANG-SAVETRANS-INV-7 | Un file di lingua esistente ma illeggibile (`getRequire` lancia `\Exception`) non viene riscritto: l'errore va a `report()` e la chiave si perde (`:77-85`). Se cade, il file viene sostituito dalla sola chiave nuova. | `LANG-SAVETRANS-INV-7` |
| LANG-SAVETRANS-INV-8 | Una chiave senza parte dopo il nome del file con `$data` non array lancia `\Exception('Error in SaveTransAction')` e non scrive (`:91-100`). | `LANG-SAVETRANS-INV-8` |
| LANG-SAVETRANS-INV-9 | Se il file non esiste, `persist()` lo crea e vi scrive la chiave annidata (`:70-75`). | `LANG-SAVETRANS-INV-9` |
| LANG-SAVETRANS-INV-11 | Nessun file di lingua del repository contiene `actions.{billing,profile,register,logout}` con il solo nome come valore (`label`/`icon`/`tooltip`): sono le voci che la scrittura automatica produceva (`tests/Unit/NoAutoWrittenUserMenuKeysTest.php`). | `LANG-SAVETRANS-INV-11` |
| LANG-SAVETRANS-INV-10 | `execute()` aggiunge chiavi mancanti e non sostituisce un testo: con `actions.compare => 'Confronta'` nel file, `actions.compare.label` non si scrive. Se cade, la traduzione diventa un array e la pagina che la legge risponde 500 dalla visita successiva. | `LANG-SAVETRANS-INV-10` |

### Effetti collaterali

In ordine, per `persist()` (a cui `execute()` arriva dopo il controllo dell'interruttore):

1. `report()` e uscita se la chiave non ha nome file (INV-6).
2. `GetTransPathAction::execute($key)` per il percorso.
3. `File::getRequire()` del file, o array vuoto se il file non esiste; se fallisce `report()` e uscita (INV-7).
4. `Arr::set($cont, $piece, $data)` e [WriteTranslationFileAction](#write-translation-file-action-e9cac47d24) sul file di lingua, nell'albero dei sorgenti del modulo: in sviluppo il
   file compare in `git status`.

### Errori

- Chiave senza nome file: `report(InvalidArgumentException)`, nessuna eccezione al chiamante (`:60-61`).
- File illeggibile: `report($e)` e ritorno senza scrivere (`:82-84`).
- Contenuto finale non array: `\Exception('Error in SaveTransAction')` (`:99`), protegge INV-8.
- Gli errori di scrittura arrivano al chiamante.

### Non fa

- Non decide quale chiave manca: lo fa [AutoLabelAction](#auto-label-action-09ce570b50) (solo per le etichette).
- Non registra le chiavi mancanti nel DB (`RecordMissingTranslationAction`, usata solo dal `TranslatorAdapter`, oggi non registrato: `registerTranslator()` è
  commentato in `LangServiceProvider::boot()`, `app/Providers/LangServiceProvider.php:43`).
- Non conserva commenti ed espressioni del file: lo riscrive a partire dai valori.
- Non scrive nei file di altre lingue: solo quella corrente (`app()->getLocale()`).

### Limiti noti

- Risolto il 2026-12-23 (#1284): la chiave morta `'save_missing_translations' => true` di `Modules/Lang/config/lang.php` (montata come `lang.lang`, mai letta) è tolta;
  l'interruttore vero è `laravel/config/lang.php`.
- `AutoLabelAction` cerca ancora le voci del menu utente nel namespace della pagina aperta: con la scrittura spenta non produce file, ma una voce tradotta
  vale solo nella pagina del suo namespace.
- Rispetto alla versione precedente di questo contratto, INV-6 è la chiave senza nome file (come nel test `->group('LANG-SAVETRANS-INV-6')`); il caso «file illeggibile»,
  che prima portava lo stesso numero, è ora INV-7.

### Riconciliazione documentale (2026-11-27)

Questo file aveva un conflitto Git irrisolto. La base è la variante più recente del contratto, con il riferimento a `app/Actions/SaveTransAction.php` **esistente su `dev`**; la sua semantica, i group Pest citati e gli eventuali effetti non sono stati rieseguiti in questa sessione. Il confronto con il codice e i test resta il gate ECC della story owner. [Tracciamento root #15](https://github.com/laraxot/base_ptvx_fila5/issues/15).


<a id="sync-translations-action-070aeabbf6"></a>

## SyncTranslationsAction

Fonte `contracts/sync-translations-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — SyncTranslationsAction"
action: "Modules\\Lang\\Actions\\SyncTranslationsAction"
module: Lang
status: accepted
updated: 2026-11-26
qmd: "SyncTranslationsAction sincronizza traduzioni lingua sorgente lingue target moduli merge file lang LANG-SYNC"
~~~

</details>

Copia nelle lingue target le chiavi mancanti della lingua sorgente, file per file, modulo per modulo. Sorgente: `app/Actions/SyncTranslationsAction.php:16-278`.

Test: `cd laravel && vendor/bin/pest --group=LANG-SYNC-INV-2`. I test che chiamano l'Action su moduli reali riscrivono `Modules/Lang/lang/en`
(vedi `docs/testing.md`).

### Input

- `string $sourceLang = 'it'`.
- `array $targetLangs = ['en', 'de']`.
- `?string $specificModule = null`: se dato, sincronizza solo quel modulo (`:34`).

### Output

- `array`: `total_modules` (tutti i moduli esaminati, anche saltati), `total_files`, `total_translations`, e `modules` con l'esito per modulo (`completed` o `skipped` con motivo) (`:36-55`).

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| LANG-SYNC-INV-1 | Un valore già presente nel target non viene mai sovrascritto. La sorgente riempie solo le chiavi mancanti o `null` (`mergeTranslations`, `:216-235`: `! isset($merged[$key])`). Se cade, si perdono traduzioni vere. | — (non dimostrato) |
| LANG-SYNC-INV-2 | Modulo senza `lang/` o senza cartella della lingua sorgente: esito `skipped` con motivo (`:70-87`). | `LANG-SYNC-INV-2` |
| LANG-SYNC-INV-3 | Un file target si riscrive solo se il contenuto cambia. | — (non dimostrato) |
| LANG-SYNC-INV-4 | `translations_added` conta solo la differenza di numero di chiavi di primo livello (`:124-125`), non le chiavi annidate. | — (non dimostrato) |

### Effetti collaterali

In ordine: moduli in ordine di cartella (`File::directories`, `:145`), file sorgente in ordine di glob, poi lingue target.

1. `File::makeDirectory` della cartella della lingua target se manca (`:111-113`).
2. `require` del file sorgente e del file target (`loadTranslations`, `:164-189`).
3. Fusione in memoria (`mergeTranslations`).
4. `File::put` del file target con `<?php return [...]` (`:243-250`). Nessun backup, nessuna pulizia della cache, nessuna transazione; il valore di ritorno di `File::put` non viene controllato.

### Errori

- `loadTranslations` ingoia ogni `\Exception` e restituisce `[]` (`:186-188`). Conseguenza: un file target che non si carica viene **sovrascritto** con i soli dati sorgente. Rischio di perdita dati.
  Un `ParseError` (che estende `\Error`) non viene catturato e interrompe l'Action.

### Non fa

- Non fa backup dei file target.
- Non valida `$specificModule`: entra nel percorso `base_path("Modules/{$module}/lang")` (`:68`) senza controlli, quindi un valore con `../` uscirebbe da `Modules/`.
- Non traduce: copia la sorgente nelle lingue target come valore provvisorio.
- Non ha chiamanti nel codice di produzione: `rg SyncTranslationsAction` fuori da `tests/` e `docs/` non trova altro che il file stesso. Candidata alla rimozione o a un comando artisan (decisione del proprietario).

### Limiti noti

- Difetto di sicurezza potenziale (path traversal su `$specificModule`) e di perdita dati (target illeggibile sovrascritto): documentati, non corretti in questa passata.
- `tests/Unit/Actions/LangActionsCoverageTest.php:19-35` prova solo firma e default dei parametri. I test che portano INV-2 (`LangHundredPercentCoverageTest.php:361`) asseriscono lo stato `skipped`, non l'assenza di scritture.


<a id="trans-array-action-b7b4f1b5e2"></a>

## TransArrayAction

Fonte `contracts/trans-array-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — TransArrayAction"
action: "Modules\\Lang\\Actions\\TransArrayAction"
module: Lang
status: accepted
updated: 2026-11-26
qmd: "TransArrayAction traduce array elementi chiave base label underscore ripiego originale export intestazioni LANG-TRANSARR"
~~~

</details>

Traduce gli elementi di un array con una chiave base, con ripiego sul valore originale. È la sorgente delle intestazioni tradotte negli export Xot.
Sorgente: `app/Actions/TransArrayAction.php:18-101`.

Test: `cd laravel && vendor/bin/pest Modules/Lang/tests/Unit/Actions/TransArrayActionTest.php` (oppure `--group=LANG-TRANSARR-INV-1`).

### Input

- `array $array`: elementi da tradurre (le chiavi restano).
- `?string $transKey`: chiave base. `null`: solo cast a stringa con `SafeStringCastAction` (`:32-44`).

### Output

- `array<int|string, string>`: stesse chiavi dell'ingresso, valori stringa (`:46-58`). Il ramo che mette `''` per un valore non stringa (`:37`, `:52`) è una guardia
  di tipo: `trans()` e `SafeStringCastAction::cast()` restituiscono sempre `string`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| LANG-TRANSARR-INV-1 | Per ogni elemento prova, in ordine: `<transKey>.<item>.label` (`:79`), poi `<transKey>.<item con . sostituiti da _>` (`:89-90`), altrimenti l'elemento originale (`:99`). Se cade, le intestazioni degli export compaiono in forma grezza. | `LANG-TRANSARR-INV-1` |
| LANG-TRANSARR-INV-2 | Un elemento vuoto o `'0'` resta invariato, senza ricerca (`:74`). | `LANG-TRANSARR-INV-2` |
| LANG-TRANSARR-INV-3 | Le chiavi dell'array in ingresso sono conservate (`Arr::map`). | `LANG-TRANSARR-INV-3` (provato solo con `$transKey = null`) |

### Effetti collaterali

- Imposta la proprietà pubblica `$this->transKey` a ogni chiamata (`:46`): stato condiviso se l'istanza è un singleton del container.
- Lettura delle traduzioni caricate (`trans()`), nessuna scrittura.

### Errori

- Nessuna eccezione propria.

### Non fa

- Differenza rispetto a [trans-collection-action](#trans-collection-action-83c42de12f): qui la prima ricerca usa il suffisso `.label`; la versione Collection cerca la chiave diretta.
- Non scrive le chiavi mancanti: a differenza di [AutoLabelAction](#auto-label-action-09ce570b50), un elemento senza traduzione resta com'è.
- Chiamanti verificati (produzione): `Modules/Xot/app/Exports/CollectionExport.php:83` e `:100`, `Modules/Xot/app/Exports/XotBaseExporter.php:198`.

### Limiti noti

- I test `converts array elements to strings without transKey` (conta solo gli elementi) e quello di INV-3 non provano nulla sul ramo con `$transKey`; INV-1 e INV-2 sono provate
  dal test `TransArrayAction and TransCollectionAction hit label and underscore branches` (`tests/Unit/LangHundredPercentCoverageTest.php:414`), che usa il traduttore reale con `addLines`.


<a id="trans-collection-action-83c42de12f"></a>

## TransCollectionAction

Fonte `contracts/trans-collection-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — TransCollectionAction"
action: "Modules\\Lang\\Actions\\TransCollectionAction"
module: Lang
status: accepted
updated: 2026-11-26
qmd: "TransCollectionAction traduce collection elementi chiave base underscore ripiego originale export intestazioni LANG-TRANSCOL"
~~~

</details>

Versione su `Collection` di [trans-array-action](#trans-array-action-b7b4f1b5e2). Sorgente: `app/Actions/TransCollectionAction.php:18-80`.

Test: `cd laravel && vendor/bin/pest Modules/Lang/tests/Unit/Actions/TransCollectionActionTest.php` (oppure `--group=LANG-TRANSCOL-INV-1`).

### Input

- `Collection $collection`.
- `?string $transKey`: `null` = solo cast a stringa (`:32-34`).

### Output

- `Collection<int|string, string>`, chiavi conservate (`map`, `:38`).

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| LANG-TRANSCOL-INV-1 | Prova in ordine `<transKey>.<item>` (senza `.label`, `:59`), poi la forma con `_` (`:68-69`), altrimenti l'originale (`:78`). Se cade, le intestazioni degli export compaiono in forma grezza. | `LANG-TRANSCOL-INV-1` |
| LANG-TRANSCOL-INV-2 | Un elemento vuoto o `'0'` resta invariato (`:54`). | `LANG-TRANSCOL-INV-2` (provato solo con `''`; `'0'` non ha un test) |

### Effetti collaterali

- Imposta `$this->transKey` a ogni chiamata (`:36`), come la versione array.
- Lettura delle traduzioni caricate, nessuna scrittura.

### Errori

- Nessuna eccezione propria.

### Non fa

- Non scrive le chiavi mancanti.
- Non cerca il suffisso `.label`.
- Chiamanti verificati (produzione): `Modules/Xot/app/Exports/QueryExport.php:96` e `Modules/Xot/app/Exports/LazyCollectionExport.php:93`.

### Limiti noti

- Esiste una seconda classe con lo stesso nome corto, `Modules/Xot/app/Actions/Collection/TransCollectionAction.php:18`: chi la importa sbagliata ottiene un comportamento diverso senza
  errore. Non verificato quale delle due sia attesa dai chiamanti elencati: tutti importano `Modules\Lang\Actions\TransCollectionAction` (`QueryExport.php:19`, `LazyCollectionExport.php:15`).
- Il test di INV-1/INV-2 è condiviso con la versione array: `tests/Unit/LangHundredPercentCoverageTest.php:414`.


<a id="write-translation-file-action-e9cac47d24"></a>

## WriteTranslationFileAction

Fonte `contracts/write-translation-file-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — WriteTranslationFileAction"
action: "Modules\\Lang\\Actions\\WriteTranslationFileAction"
module: Lang
status: accepted
updated: 2026-11-26
qmd: "WriteTranslationFileAction scrive file traduzione backup validazione sintassi cache loader flush LANG-WRITE"
~~~

</details>

Scrive un intero file di traduzione con backup, validazione della sintassi e pulizia delle cache. Sorgente: `app/Actions/WriteTranslationFileAction.php`.

Test: `cd laravel && vendor/bin/pest Modules/Lang/tests/Unit/LangFinalGapsTest.php Modules/Lang/tests/Unit/LangHundredPercentCoverageTest.php` (oppure `--group=LANG-WRITE-INV-2`).

### Input

- `string $filePath`: file di destinazione.
- `array $translations`: contenuto completo del file (chiavi stringa).

### Output

- `bool`: `true` dopo scrittura e pulizia delle cache (`:59`); altrimenti eccezione.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| LANG-WRITE-INV-1 | Se il file esiste, viene copiato in `storage/app/backups/translations/<data>_<casuale>_<percorso dal progetto con __>` prima della sostituzione; se la copia non riesce il file non si tocca. File nuovo: nessun backup. Se cade, una sostituzione sbagliata non è recuperabile. | — (provato da `tests/Feature/PanelSaveKeepsBackupTest.php`) |
| LANG-WRITE-INV-2 | Il PHP generato viene analizzato nel processo corrente (`PhpToken::tokenize` con `TOKEN_PARSE`) prima della scrittura; se la sintassi è invalida lancia `\Exception("Sintassi PHP non valida: …")`. Se cade, un file di lingua rotto manda in 500 ogni pagina che lo carica. | `LANG-WRITE-INV-2` (il test non asserisce che la destinazione resti intatta) |
| LANG-WRITE-INV-3 | La cartella di destinazione viene creata se manca; un errore di scrittura lancia un'eccezione. | — (non dimostrato) |
| LANG-WRITE-INV-4 | A scrittura riuscita il file caricato contiene i valori nuovi e le traduzioni si rileggono dal disco. | `LANG-WRITE-INV-4` |

### Effetti collaterali

In ordine:

1. Rendering del PHP con `ReadTranslationFileAction::toPhp()` e controllo della sintassi (INV-2).
2. Copia di sicurezza del file esistente (INV-1).
3. Scrittura atomica: file temporaneo nella stessa cartella, permessi del file sostituito, `rename()`, `opcache_invalidate()`. Se fallisce il temporaneo viene tolto.
4. Rilettura delle sole traduzioni: `translation.loader->flush()` se esiste e `Translator::setLoaded([])`. La cache dell'applicazione non viene toccata.

### Errori

- `\Exception` per sintassi non valida o scrittura fallita; `\RuntimeException` se la copia di sicurezza non riesce.
- Nessun ripristino automatico dal backup.

### Non fa

- Non aggiorna database o cataloghi esterni.
- Non cancella le copie vecchie: `storage/app/backups/translations/` va pulita da chi gestisce il server.

Chiamante: `SaveTransAction::persist()`.
