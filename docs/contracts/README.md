---
title: "Contratti del modulo Lang"
type: index
tags: [contracts, actions, interfaces, lang, translations]
module: Lang
created: 2026-11-18
updated: 2026-12-08
qmd: "contratti lang metodo harness contratto comportamento action input output invarianti effetti collaterali stato copertura backlog"
---

# Contratti del modulo Lang

Cosa promette la superficie pubblica di questo pacchetto: le Action che scrivono dati, chiamano servizi esterni o hanno effetti collaterali — in particolare quelle che **scrivono file di lingua** o decidono il testo di ogni componente Filament, le uniche del modulo che possono rompere la produzione (un file di lingua con errore di sintassi = 500 su ogni pagina che lo carica) o sporcare l'albero dei sorgenti — e le interfacce (`app/Contracts`). La superficie include anche il language switcher, che è un contratto di presentazione e non di Action.

Un contratto descrive una singola operazione pubblica con effetti collaterali, chiamate esterne o invarianti di dominio. Documenta il comportamento osservabile, inclusi errori e non-goals, senza trasformare ogni metodo interno in un contratto. Documenta il comportamento di oggi, anche dove è discutibile: i difetti stanno in «Limiti noti», non nascosti.

Leggili prima di chiamare o modificare una di queste Action. Le invarianti con group si verificano con
`cd laravel && vendor/bin/pest Modules/Lang/tests --group=<ID>`; `—` è debito dichiarato.

## Formato del contratto

Le Action sono riunite in un file per dominio, `type: contract-group`, con una sezione per Action: nei metadati della sezione c'è `action: <FQCN>` e i sei titoli sono di terzo livello. Un contratto può anche restare da solo: nome in kebab-case della classe (`save-trans-action.md`), frontmatter `type: contract`, `action: <FQCN>`, `module`, `status`, `updated`, e queste sei sezioni nell'ordine:

```markdown
## Input
## Output
## Invarianti
## Effetti collaterali
## Errori
## Non fa
```

Più, dove serve, `## Limiti noti`. La tabella delle invarianti ha le colonne `| ID | Regola | Group Pest |`.

Ogni invariante ha un ID stabile nel formato `LANG-<AREA>-INV-N` (es. `LANG-SAVETRANS-INV-4`); il test Pest corrispondente usa lo stesso ID come group (`vendor/bin/pest --group=LANG-SAVETRANS-INV-4`). Dove nessun test lo prova, la colonna «Group Pest» dice «— (non dimostrato)». La classe implementatrice contiene `@see docs/contracts/<file>.md` e `@contract docs/contracts/<file>.md` (il marker verificato dai test; la riga legacy `Contratto di comportamento: docs/contracts/<file>.md` può restare); contratto, codice e test cambiano nello stesso commit.

Regola: [action-behavioral-contract](../../../Xot/docs/adr/rules/action-behavioral-contract.md). Nome delle Action: `Get*`, mai `Resolve*` ([Xot ADR 0016](../../../Xot/docs/adr/0016-action-names-get-not-resolve.md)).

## File per dominio

- [Contratti: operazioni generali](operazioni-generali.md): 19 contratti

## Indice

Le tre Action a maggior rischio:

- [AutoLabelAction](operazioni-generali.md#auto-label-action-09ce570b50) — etichette e testi di ogni componente Filament dal file di lingua del modulo chiamante; salva solo le etichette mancanti.
- [SaveTransAction](operazioni-generali.md#save-trans-action-26cf0fc7e4) — scrive una chiave nel file di lingua: `execute()` solo dove l'interruttore lo permette, `persist()` sempre (pannello).
- [CleanPlaceholderTranslationsAction](operazioni-generali.md#clean-placeholder-translations-action-f5874e8615) — toglie dai file «solo dati» i segnaposto uguali al nome del campo; cancella i file `.php` senza nome.

Tutte le Action:

| Contratto | Classe | Invarianti (con group / totali) | Chiamanti in produzione |
|---|---|---|---|
| [auto-label-action](operazioni-generali.md#auto-label-action-09ce570b50) | `Actions\Filament\AutoLabelAction` | 3 / 6 | `LangServiceProvider::registerFilamentLabel()` |
| [clean-placeholder-translations-action](operazioni-generali.md#clean-placeholder-translations-action-f5874e8615) | `Actions\CleanPlaceholderTranslationsAction` | 3 / 4 | comando `lang:clean-placeholders` |
| [get-all-module-translation-action](operazioni-generali.md#get-all-module-translation-action-f36c63b9cd) | `Actions\GetAllModuleTranslationAction` | 1 / 1 | nessuno (duplicato del successivo) |
| [get-all-translation-action](operazioni-generali.md#get-all-translation-action-abdb2030e7) | `Actions\GetAllTranslationAction` | 1 / 1 | `Models\Traits\TranslationFileRowLoader` |
| [get-default-translatable-locale-action](operazioni-generali.md#get-default-translatable-locale-action-f304cb7f27) | `Actions\GetDefaultTranslatableLocaleAction` | 3 / 3 | `TranslationFileResource`, `LangBaseResource`, `LocaleSwitcherRefresh` |
| [get-translatable-locales-action](operazioni-generali.md#get-translatable-locales-action-66114d0e5c) | `Actions\GetTranslatableLocalesAction` | 2 / 3 | `TranslationFileResource`, `LangBaseResource`, `EditTranslationFile`, `LocaleSwitcherRefresh` |
| [get-trans-path-action](operazioni-generali.md#get-trans-path-action-426e79a8cc) | `Actions\GetTransPathAction` | 1 / 3 | `SaveTransAction` |
| [list-locale-options-action](operazioni-generali.md#list-locale-options-action-97fa62c60e) | `Actions\ListLocaleOptionsAction` | 2 / 3 | `SettingPage`, `LocaleSwitcherRefresh` |
| [merge-translations-action](operazioni-generali.md#merge-translations-action-b026096332) | `Actions\MergeTranslationsAction` | 1 / 2 | nessuno |
| [publish-translation-action](operazioni-generali.md#publish-translation-action-29d3ddaac4) | `Actions\PublishTranslationAction` | 2 / 2 | nessuno |
| [read-translation-file-action](operazioni-generali.md#read-translation-file-action-5ba88e267c) | `Actions\ReadTranslationFileAction` | 4 / 4 | `WriteTranslationFileAction` (solo `toPhp`) |
| [record-missing-translation-action](operazioni-generali.md#record-missing-translation-action-1074317653) | `Actions\Translation\RecordMissingTranslationAction` | 1 / 2 | `TranslatorAdapter` (non registrato) |
| [save-trans-action](operazioni-generali.md#save-trans-action-26cf0fc7e4) | `Actions\SaveTransAction` | 9 / 9 | `AutoLabelAction`, `EditTranslationFile` |
| [sync-translations-action](operazioni-generali.md#sync-translations-action-070aeabbf6) | `Actions\SyncTranslationsAction` | 1 / 4 | nessuno |
| [trans-array-action](operazioni-generali.md#trans-array-action-b7b4f1b5e2) | `Actions\TransArrayAction` | 3 / 3 | export Xot (`CollectionExport`, `XotBaseExporter`) |
| [trans-collection-action](operazioni-generali.md#trans-collection-action-83c42de12f) | `Actions\TransCollectionAction` | 2 / 2 | export Xot (`QueryExport`, `LazyCollectionExport`) |
| [write-translation-file-action](operazioni-generali.md#write-translation-file-action-e9cac47d24) | `Actions\WriteTranslationFileAction` | 3 / 4 | nessuno |

Origine dei numeri: conteggio delle righe `| LANG-…-INV-N |` di ogni file; «con group» = la colonna Group Pest non dice «non dimostrato». Il conteggio si rifà da `laravel/Modules/Lang` con `grep -c "^| LANG-" docs/contracts/*.md` (invarianti) e `grep -rho "group('LANG-[A-Z]*-INV-[0-9]*" tests | sort -u | wc -l` (group distinti nei test).

## Language switcher

Contratti di presentazione (non Action): tre documenti sullo stesso componente (`LanguageSwitcher` e `LanguageSwitcherWidget`), tre livelli sulla stessa superficie.

| Contratto | Classe | Cosa copre | Invarianti (con group / totali) |
|---|---|---|---|
| [language-switcher](language-switcher.md) | `View\Components\LanguageSwitcher` (dati alla vista) | In inglese: ogni lingua è un'ancora normale, link dall'URL localizzato del widget, lingua corrente con `aria-current="page"`. | 1 / 2 |
| [language-switcher-component](operazioni-generali.md#language-switcher-component-be06a715a4) | `View\Components\LanguageSwitcher` (markup della vista) | View Blade stateless con URL preparati dal widget. | 2 / 4 |
| [language-switcher-view-data](operazioni-generali.md#language-switcher-view-data-83346e14cb) | `Filament\Widgets\LanguageSwitcherWidget` | Cosa restituisce `getAvailableLocales()` (codice, nomi, bandiera, URL già localizzato); la vista non dipende da Livewire. | 5 / 7 |

I vecchi ID `LANG-SWITCHER-001..003` di `language-switcher.md` non esistono più: sono `LANG-SWITCHER-INV-N`, `LANG-SWITCHVIEW-INV-N` e `LANG-SWITCHWIDGET-INV-N`.

## Stato di copertura

Misura del 2026-11-26.

- 20 contratti (17 Action, 3 di presentazione); tutte le Action di `app/Actions` hanno un contratto, tranne le due `Resolve*` (vedi sotto).
- 69 invarianti, 50 con group Pest (72 %), 19 senza. I group provati sono 50 e coincidono con gli ID dei contratti.
- «Con group» non vuol dire «provata a fondo»: i test di `AutoLabelAction` per i rami `INV-4..6`, di `GetAllTranslationAction` (`count >= 0`) e di `GetTransPathAction` (parte locale) asseriscono poco; le note stanno in «Limiti noti» di ciascun contratto.
- Pest non è stato eseguito in questa revisione (vincolo del lavoro): i group sono stati aggiunti per sostituzione puntuale e controllati con `php -l`, ma non ho il verde dei test. In particolare il test `LanguageSwitcher blade component empty branch when disabled` (`tests/Unit/LangHundredPercentCoverageTest.php:649`) si aspetta una vista che oggi il codice non può produrre (vedi `language-switcher.md`, «Limiti noti»): è verosimilmente rosso.

## Backlog contract

Superfici che scrivono, ma senza contratto proprio:

- `Casts/LangField::set()` (`app/Casts/LangField.php:41-48`): scrive su un modello con `$post->save()`.
- `Filament/Resources/TranslationFileResource/Pages/EditTranslationFile.php:137`: ingresso del pannello di traduzione, chiama `SaveTransAction::persist()` (il contratto è sull'Action, non sulla pagina).
- `Console/Commands/CleanPlaceholderTranslationsCommand` (`lang:clean-placeholders`): cancella e riscrive file di lingua; il comportamento è nel contratto dell'Action, non c'è un contratto sul comando (opzioni, codici d'uscita).
- `Adapters/TranslatorAdapter` (`app/Adapters/TranslatorAdapter.php:102`): scrive nel DB tramite `RecordMissingTranslationAction`, ma non è registrato.

Classi senza chiamanti, candidate alla rimozione (nessun test né contratto da perdere; decide il proprietario del modulo):

- `app/Actions/ResolveDefaultTranslatableLocaleAction.php` e `app/Actions/ResolveTranslatableLocalesAction.php`: nome vietato da Xot ADR 0016, sostituite da `GetDefaultTranslatableLocaleAction` e `GetTranslatableLocalesAction`. Prova: da `laravel/`, `rg "ResolveDefaultTranslatableLocale|ResolveTranslatableLocales" Modules Themes app config routes database -g '*.php' -g '*.blade.php'` trova solo i due file e il richiamo della prima verso la seconda. Restano citate in `docs/bmad/architecture.md`.
- `GetAllModuleTranslationAction`, `MergeTranslationsAction`, `PublishTranslationAction`, `SyncTranslationsAction`, `WriteTranslationFileAction`: solo test e docs, nessun chiamante in produzione (comando di prova per ciascuna nella sezione «Non fa» del suo contratto).

## Backlog test

Invarianti con contratto ma senza group Pest (19), da scrivere:

| ID | Cosa asserire |
|---|---|
| `LANG-AUTOLABEL-INV-4` | sezione senza titolo: segmento `empty` ma valore vuoto salvato, mai «empty» |
| `LANG-AUTOLABEL-INV-5` | azione con traduzione uguale al nome: etichetta di Filament invariata |
| `LANG-AUTOLABEL-INV-6` | traduzione array: etichetta `FIX:<chiave>` |
| `LANG-CLEAN-INV-4` | con `$dryRun` nessun file scritto né cancellato |
| `LANG-LOCOPT-INV-3` | bandiera vuota se il regionale non ha paese a due lettere |
| `LANG-MERGE-INV-2` | fusione superficiale: l'array annidato successivo sostituisce il precedente |
| `LANG-MISS-INV-1` | stessa chiave due volte: una sola riga |
| `LANG-PATH-INV-2` | generatore che lancia: percorso `base_path('Modules/<m>/lang')` |
| `LANG-PATH-INV-3` | la cartella usa `app()->getLocale()` |
| `LANG-SWITCHER-INV-2` | `canView()` falso: vista `lang::components.empty` (oggi irraggiungibile) |
| `LANG-SWITCHVIEW-INV-3` | `aria-current="page"` sulla lingua corrente |
| `LANG-SWITCHVIEW-INV-4` | `<details>`/`<summary>` nativi, nessun JavaScript obbligatorio |
| `LANG-SWITCHWIDGET-INV-3` | `UnsupportedLocaleException`: URL `/<codice>` |
| `LANG-SWITCHWIDGET-INV-5` | lingua non supportata: nessun redirect |
| `LANG-SYNC-INV-1` | un valore già presente nel target non si sovrascrive |
| `LANG-SYNC-INV-3` | il file target si riscrive solo se cambia |
| `LANG-SYNC-INV-4` | `translations_added` conta solo le chiavi di primo livello |
| `LANG-TRANSLOC-INV-2` | valori non stringa o vuoti scartati |
| `LANG-WRITE-INV-1` | backup del file esistente in `storage/app/backups/translations/` |

Test deboli da rafforzare (hanno group ma asseriscono poco): `GetAllTranslationActionTest` (`count >= 0`), parte «locale» di `GetTransPathActionTest`, `converts array elements to strings without transKey` di `TransArrayActionTest` (solo conteggio), `LangHundredPercentCoverageTest.php:163` che mocka `File::glob` mentre le Action usano `Safe\glob` (il mock non ha effetto).

## Indici e template

- index.md / index.md — inventario machine-readable (due file identici, che differiscono solo per le maiuscole: su filesystem insensibili alle maiuscole collidono; l'unificazione è una decisione aperta).
- [_template.md](_template.md) — template `type: contract` con `action: <FQCN>` e le sei sezioni.

<!-- harness:owner-map:v1 -->

## Harness: ownership, evidenza e recupero (2026-11-27)

Owner: **Modules/Lang** (repository Git `module_lang_fila5`, potenzialmente indipendente). I contratti restano accanto alle Action, interfacce o superfici di questo package: root e Xot definiscono lo standard, non copiano le promesse. Il formato dei contratti è quello descritto sopra. Ogni ID di invariante è stabile e punta a un `->group('<ID>')` Pest effettivo, oppure è segnato `non dimostrata`; senza classe PHP non si inventano Action o contratti. Ogni promessa nuova richiede riscontro nel codice owner e prova Pest o browser.

Riferimenti: [decisione harness del progetto](https://github.com/festionali/base_restaurant_fila5/blob/dev/docs/adr/harness-adoption.md) · [esecuzione dell'harness](https://github.com/festionali/base_restaurant_fila5/blob/dev/.harness/README.md) · [Xot ADR 0018, harness](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0018-agent-harness.md) · [Xot ADR 0012, governance dei contratti](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0012-behavioral-contract-governance.md) · [standard di authoring Xot](https://github.com/laraxot/module_xot_fila5/blob/dev/docs/contracts/contract-authoring-standard.md) · [issue #95](https://github.com/festionali/base_restaurant_fila5/issues/95) · [ADR del package](../adr/README.md).

- **BMAD**: la Story dell'owner è il Task Contract; prima di cambiare una decisione o una promessa fissa `scope`, `must_not_change`, `evidence`, `approval_required` nei task rischiosi.
- **Verifica**: `php .harness/bin/verify` dalla root controlla solo la struttura; la prova funzionale (Pest dell'owner, browser E2E) è separata. Senza group Pest o con suite non eseguita lo stato è **NON DIMOSTRATO**, mai PASS presunto.
- **ECC**: un indice con marker di merge è invalido; citare una suite non significa averla eseguita (`pass`, `fail`, `non eseguito`).
- **Second Brain**: QMD/Graphify e `.harness/memory/{facts,lessons}.md` sono puntatori a evidenza datata, non copie dei contratti.
