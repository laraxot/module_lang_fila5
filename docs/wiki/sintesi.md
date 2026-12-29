---
created: 2026-12-24
title: "Lang in breve: decisioni, regole e contratti"
document_type: synthesis
module: Lang
status: active
updated: 2026-12-24
qmd: "lang sintesi decisioni regole contratti etichette filament traduzioni lingua selettore editor"
issues:
  - "https://github.com/quaeris-tv/base_quaeris_fila5/issues/1290"
---

# Lang in breve

Da leggere per prima. Riassume ciò che vale oggi, controllato sul codice il 24 dicembre 2026.
I dettagli stanno nei contratti e negli ADR collegati. Se questa pagina e il codice divergono, vale il codice.

## Che cosa fa

Lang possiede la localizzazione ([ADR 0005](../adr/0005-lang-owns-localization-data.md)): dà le etichette ai componenti
Filament, legge e scrive i file di lingua dei moduli, offre un editor nel pannello e il selettore di lingua.
Fornisce anche le classi base per le risorse Filament con campi traducibili.

| Serve | Punto di ingresso | Chi lo usa fuori da Lang |
|---|---|---|
| Etichette automatiche | `LangServiceProvider`, che chiama `AutoLabelAction` | i pannelli, senza scrivere codice |
| Risorsa con campi traducibili | `LangBaseResource`, `LangBaseListRecords`, `LangBaseCreateRecord`, `LangBaseEditRecord` | Cms e Notify, 4 o 5 file per classe |
| Vista di un record traducibile | `LangBaseViewRecord` | Cms, un file |
| Tradurre le intestazioni di un export | `TransArrayAction`, `TransCollectionAction` | gli export di Xot, due file ciascuna |
| Salvare una voce mancante | `SaveTransAction::execute()` | tre file di Xot |
| Selettore di lingua | `<x-lang::language-switcher />`, `LanguageSwitcherWidget` | le testate di UI |

`TransArrayAction` cerca `<chiave>.<voce>.label`; `TransCollectionAction` cerca `<chiave>.<voce>`, senza `.label`.
`LangBasePanelProvider`, `NationalFlagSelect`, `TranslationEditor` e `ThemeComposer` oggi non hanno usi negli altri moduli.

## Come nasce un'etichetta

`LangServiceProvider` configura campi, colonne, filtri, azioni, sezioni, passi ed entry di Filament.
`AutoLabelAction` risale alla classe del modulo che crea il componente e ne ricava la chiave:

`<modulo>::<classe>.<fields|actions|sections|steps>.<nome>.<label|placeholder|helper_text|description|heading|icon|tooltip>`

Il testo sta in `Modules/<Modulo>/lang/<lingua>/<classe>.php`. Se manca, il componente tiene il testo di Filament.
Se la chiave contiene un array invece di un testo, a video compare `FIX:<chiave>`.
Dettagli nel [contratto di AutoLabelAction](../contracts/operazioni-generali.md#auto-label-action-09ce570b50).

## Quale lingua vale

| Dove | Da dove viene la lingua |
|---|---|
| Pannelli | `users.lang`, con un middleware di Xot; l'URL non ha il prefisso della lingua |
| Pagine pubbliche | prefisso nell'URL, con `mcamara/laravel-localization`; i middleware li applica Cms |
| Editor delle traduzioni | lingua in sessione, scelta con il selettore in testata |

Le lingue del sito sono `it` e `en`, in `laravel/config/laravellocalization.php`. Quelle dell'editor sono un'altra
lista: `config/{tenant}/lang.php`, che un super-admin modifica dalla pagina delle impostazioni di Lang.

## Regole

1. Nel codice Filament non si scrive `->label()`, `->placeholder()` o `->helperText()`: il testo va nel file di lingua del modulo
   ([ADR 0003](../adr/0003-filament-labels-are-autoconfigured-by-lang-provider.md),
   [ADR 0004](../adr/0004-filament-labels-from-module-translation-files.md)).
2. Una chiave ha la forma `<modulo>::<file>.<collezione>.<nome>.<tipo>`
   ([ADR 0002](../adr/0002-translation-key-shape.md), [ADR Xot 0037](../../../Xot/docs/adr/0037-translation-key-protocol.md)).
3. Una visita non scrive nei file di lingua, nemmeno in locale. Si accende solo con `LANG_SAVE_MISSING_TRANSLATIONS=true`
   ([ADR 0010](../adr/0010-chiavi-mancanti-mai-scritte-da-una-visita.md), che sostituisce lo 0007).
4. Voci e file di lingua non si cancellano, neanche se sembrano doppi, e `lang:clean-placeholders` non si lancia.
   Unica eccezione registrata: 418 segnaposto tolti dopo un controllo, descritti nell'ADR 0010
   ([ADR 0008](../adr/0008-voci-di-traduzione-non-si-cancellano.md)).
5. Sulle pagine pubbliche si cambia lingua andando all'URL localizzato
   ([ADR 0001](../adr/0001-cambio-lingua-con-url-localizzato.md)).
6. Il selettore ha una vista propria, indipendente dal tema ([ADR 0006](../adr/0006-language-switcher-standalone-view.md),
   [contratto](../contracts/language-switcher.md)).
7. I messaggi del validatore stanno in `laravel/lang/<lingua>/validation.php`. Nei campi Filament prevalgono però quelli di
   `Modules/User/lang/<lingua>/validation.php`
   ([regola sulle traduzioni](../../../../../docs/agenti-e-operazioni/rules/traduzioni-rule.md)).

## Dati e configurazione

- La fonte dei testi dell'interfaccia sono i file PHP. `TranslationFile` è un modello Sushi: non ha una tabella.
- I modelli su database usano la connessione `lang`; se il tenant non la dichiara, coincide con quella predefinita.
- Le migrazioni creano `posts`, `translations` e `language_lines`. Nel codice attivo non risulta chi vi scriva:
  il traduttore che registrerebbe le voci mancanti in `translations` è commentato in `LangServiceProvider`.
- L'interruttore di scrittura è in `laravel/config/lang.php`. Il file `config/lang.php` del modulo si legge invece come
  `lang.lang`, e nessuna classe in `app` ne legge le chiavi (cache, validazione, traduzione automatica).
- `lang.language_switcher.enabled` a `false` nasconde `LanguageSwitcherWidget`; se manca, il widget è visibile.

## Trappole

- `LANG_SAVE_MISSING_TRANSLATIONS=1` non accende nulla: il confronto è con `true`.
- Il salvataggio dal pannello cambia solo i testi modificati, ma perde i commenti; un file con codice non si salva e
  l'avviso dice la riga ([editor](../translation-file-editor.md#sicurezza-e-limiti)). Prima di scrivere lascia una copia in
  `storage/app/backups/translations/`, con modulo e lingua nel nome; le copie vecchie non si cancellano da sole.
- `lang:clean-placeholders` cancella senza chiedere conferma. Solo `--dry-run` lo rende innocuo.
- `SaveTransAction` scrive nel file della lingua corrente. Il pannello la riporta a quella del file aperto prima di salvare.
- Un'etichetta mancante non dà errori: resta il testo generico di Filament. La lingua di ripiego è `it`, quindi una voce
  assente in inglese appare in italiano. Per trovarla usare `Lang::hasForLocale()`.
- L'ADR 0004 non descrive lo stato reale: nelle cartelle `app/Filament` dei moduli restano centinaia di `->label()`.
- Il contratto del selettore dice che `canView()` è sempre vero, ma il codice legge la configurazione. Il contratto di
  `SyncTranslationsAction` dice che il file di arrivo è sempre riscritto, ma succede solo se il contenuto cambia.
- `SyncTranslationsAction`, `MergeTranslationsAction` e `PublishTranslationAction` esistono ma l'applicazione non le chiama.
- `posts` e `translations` hanno più migrazioni di creazione e quattro `update_*`, contro
  l'[ADR Xot 0004](../../../Xot/docs/adr/0004-one-model-one-migration.md): è debito noto, da non imitare.

Le invarianti dei contratti sono state lette, non provate: per questa pagina non è stato eseguito alcun test.

## Dove cercare il resto

- [Indice dei contratti](../contracts/index.md) e [indice degli ADR](../adr/index.md). Vale il numero dell'ADR: nella
  cartella restano anche copie senza numero.
- [Editor dei file di traduzione](../translation-file-editor.md) e [formato dei file](topics/translation-files.md).
- [Selettore e bandiere](../language-switcher-and-flags.md), [modelli traducibili](../model-translations.md).
- [Etichette segnaposto](../etichette-segnaposto.md), [prove del modulo](../testing.md).
- [Storie aperte](argomenti/storie-aperte.md). Le pagine `reference/raccolta-*` sono in gran parte storiche.
