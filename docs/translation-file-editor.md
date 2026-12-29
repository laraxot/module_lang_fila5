---

title: "Editor dei file di traduzione (pannello Lang)"
type: reference
module: Lang
tags: [documentation, filament, translation-file, sushi]
created: 2026-11-19
updated: 2026-12-29
qmd: "TranslationFileResource editor traduzioni Sushi TranslationFile LangConfigData SettingPage LocaleSwitcherRefresh TranslationEditor policy translation_file permessi lingue editor TranslationFileForm getFormSchema fieldsFromArray file content traduttore name key"
issues: []
discussions: []
related:
  - ./translation-files.md
  - ./language-switcher-and-flags.md
  - ./adr/0007-missing-translations-written-only-in-local.md
  - wiki/reference/raccolta-interfaccia.md#filament-table-architecture-6fd8db3506
---
# Editor dei file di traduzione

Il pannello Lang elenca i file `lang/<locale>/*.php` di tutti i moduli e permette a un traduttore di modificarne i testi dal browser.

## Pezzi

| Pezzo | Classe | Note |
|---|---|---|
| Pannello | `Providers\Filament\AdminPanelProvider` (`XotBasePanelProvider`, modulo `Lang`) | plugin `SpatieTranslatablePlugin` con `defaultLocales(['en', 'it'])`; il percorso del pannello e' quello standard di `XotBasePanelProvider` |
| Modello | `Models\TranslationFile` (trait **Sushi**, nessuna tabella) | `getRows()` costruisce le righe da `GetAllTranslationAction` (`id` = chiave `modulo::file`, `name` = nome file, `content` = contenuto); se la lettura fallisce logga un warning e restituisce `[]` |
| Risorsa | `Filament\Resources\TranslationFileResource` (`XotBaseResource`) | pagine `index`, `create`, `edit`; niente `view` |
| Lista | `Pages\ListTranslationFiles`, `Tables\TranslationFilesTable` | colonne `name`, `key` ricercabili e ordinabili, `path` nascosta di default; in testata il selettore `LocaleSwitcherRefresh` |
| Form | `Schemas\TranslationFileForm` | sezione `file` (`name`, `key` in sola lettura) e sezione `content`: una `Section` collassabile per ogni sotto-array, un `TextInput` per ogni testo (un `Textarea` se supera 80 caratteri); la chiave del campo e' il percorso con i punti, e un punto dentro una chiave (`description.required`) diventa `%2E` |
| Modifica | `Pages\EditTranslationFile` | `mutateFormDataBeforeSave` unisce i testi cambiati al contenuto del file con `MergeEditedTranslationsAction`, poi chiama `SaveTransAction::persist()`: la scrittura da pannello e' voluta anche in produzione; `afterSave` ricarica il record |
| Campo | `Forms\Components\TranslationEditor` (`XotBaseField`) | editor ricorsivo chiave-valore (`lang::filament.forms.components.translation-editor`) |
| Policy | `Models\Policies\TranslationFilePolicy` su `LangBasePolicy` | permessi `translation_file.viewAny|view|create|update|delete|restore|forceDelete`; `super-admin` e `lang::admin` passano sempre (`before()`) |

La modifica scrive nel file della **lingua corrente dell'app** (`GetTransPathAction` usa `app()->getLocale()`): per tradurre in un'altra lingua si cambia lingua con il selettore
in testata, poi si apre il file.

## Lingue dell'editor

Sono le lingue in cui si **modificano** le traduzioni, distinte dalle lingue del sito ([laravel-localization-mcamara-reference.md](wiki/reference/raccolta-conoscenza-parte-c.md#laravel-localization-mcamara-reference-05c201fef5)).

- `Datas\LangConfigData` legge `config/{tenant}/lang.php` (trait `MakesFromTenantConfig`, file letto direttamente, non `config()`, per restare valido con `config:cache`):
  `supported_locales` (default `['it', 'en']`) e `default_locale` (default `null`, cioe' `app.locale`).
- `GetTranslatableLocalesAction` filtra le voci non stringa; una lista vuota (file del tenant rovinato) torna al default della Data.
  `GetDefaultTranslatableLocaleAction` restituisce `default_locale` solo se e' fra le lingue scelte, altrimenti il fallback del chiamante.
- `Filament\Pages\SettingPage` (`BaseSettingPage`, solo super-admin) scrive quel file: `default_locale` (select) e `supported_locales` (almeno una), con le opzioni di
  `ListLocaleOptionsAction` (lingue note a `laravellocalization`). Se il file del tenant non esiste valgono i default.
- Le lingue erano scritte a mano in quattro punti (`TranslationFileResource`, `LangBaseResource`, `EditTranslationFile`, `LocaleSwitcherRefresh`); ora passano tutte da qui.
  `LangBaseResource` (base per le risorse di altri moduli) espone gli stessi due metodi statici.
- Le chiavi `default_locale` e `available_locales` che `config/lang.php` del modulo dichiarava non le leggeva nessuno e sono state tolte.

## Sicurezza e limiti

- Il salvataggio da pannello passa da `SaveTransAction::persist()` e `WriteTranslationFileAction`: controllo della sintassi, copia in `storage/app/backups/translations/`, scrittura atomica. PHP deve poter scrivere nella cartella della lingua, non solo nel file.
- Comanda il file, non il form: `MergeEditedTranslationsAction` cambia solo i testi modificati. Testi vuoti, gruppi vuoti, numeri, booleani e chiavi con un punto restano com'erano. Prima un salvataggio senza modifiche trasformava ogni testo vuoto in `null`, e `trans()` mostrava la chiave grezza.
- Un file che non e' "dati puri" (chiama funzioni, usa variabili o include altri file) si legge ma non si salva: `WriteTranslationFileAction` si ferma e il pannello mostra il motivo e la riga. L'avviso di sola lettura compare gia' all'apertura. `Classe::class` conta come dato.
- Il salvataggio scrive nel file aperto, anche se nel frattempo la lingua della sessione e' cambiata, e si ferma se qualcun altro ha modificato quel file.
- Le etichette dei campi usano `translateLabel(false)`: una chiave come `validation` e' anche un file di lingua, la traduzione restituiva un array e la pagina rispondeva 500.

## Il form e perche' ha due sezioni

`TranslationFileForm::getFormSchema()` restituisce le sezioni `file` (`name` e `key` in sola lettura, `disabled()->dehydrated(false)`) e `content` (costruita da `fieldsFromArray($record->content, 'content')`). Il nome del campo e' il percorso con i punti (`content.meta.description`), cosi' lo stato del form ha la stessa forma dell'array del file.

Fino a novembre 2026 il form aveva il solo campo `name`: dal pannello non si poteva tradurre nulla. Un test che cerca ancora `name` al primo livello dello schema misura il form vecchio: la chiave `name` sta dentro la sezione `file`.

## Guardia

`Modules/Lang/tests/Unit/LangCoverageBoostTest.php` («translation file schemas and pages build executable structures»): chiavi `file` e `content`, e un campo `content.title` costruito da `fieldsFromArray()`.

`Modules/Lang/tests/Feature/PanelSaveKeepsFileShapeTest.php`: apre, salva e rilegge un file con tutti i casi sopra.
