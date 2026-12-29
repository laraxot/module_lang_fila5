---
title: "Manuale Lang"
type: manuals-index
status: active
module: Lang
audience: utente, amministratore, super-admin, agente AI
created: 2026-12-26
updated: 2026-12-29
issues: [1337, 1290]
qmd: "manuale lang indice ingresso pannello ruoli menu problemi"
---

# Manuale Lang

Lang gestisce le **lingue e i testi dell'interfaccia**. Traduce menu, pulsanti e messaggi, non i contenuti scritti dagli utenti.

## In breve

- **Dove**: pannello `/lang/admin`, accesso da `/lang/admin/login`; per il pubblico, il selettore lingua del sito
- **Per chi**: chi cura i testi dell'applicazione; il selettore è per tutti
- **Lingue attive sul sito**: italiano e inglese. Esistono traduzioni in tedesco, ma `de` è commentata in `laravel/config/laravellocalization.php`: il sito in tedesco non è attivo
- **Non fa**: nessuna traduzione automatica: i testi li scrive una persona

## Cosa vuoi fare?

| Voglio… | Vai a |
|---|---|
| Cambiare una parola dell'interfaccia | [Cambiare un testo, passo passo](manuale-utente.md#file-di-traduzione) |
| Usare il sito in un'altra lingua | usa il selettore lingua: cambia l'indirizzo (`/it/…`, `/en/…`) |
| Scegliere le lingue dell'editor | [Impostazioni](manuale-utente.md#impostazioni-solo-super-admin) |

## Chi può fare cosa

| Chi sei | Cosa puoi fare |
|---|---|
| Ospite e utente | Sceglie la lingua dal selettore: cambia l'indirizzo (`/it/…`, `/en/…`) e con esso i testi |
| Chi ha i permessi `translation_file.*`, `translation.*`, `post.*` | Le sole azioni corrispondenti al permesso |
| `lang::admin` | Entra nel pannello e supera le policy del modulo. Non vede le Impostazioni |
| `super-admin` | Tutto, comprese le lingue dell'editor |

## Voci del pannello

| Voce del menu | A cosa serve | Codice |
|---|---|---|
| File di traduzione | Cerca un file per nome, chiave o percorso e modifica i testi | [TranslationFileResource](../../app/Filament/Resources/TranslationFileResource.php) |
| Impostazioni | Lingua di apertura e lingue dell'editor (almeno una): non cambiano le lingue del sito | [SettingPage](../../app/Filament/Pages/SettingPage.php) |

## Tre regole per non rompere i testi

1. Cambia i **valori**, mai le **chiavi**: una chiave rinominata in una sola lingua smette di funzionare.
2. Lascia intatti i segnaposto come `:name` e `:count`: li riempie il programma.
3. Dopo il salvataggio apri la pagina vera e controllala in ogni lingua che hai toccato.

## Se qualcosa non va

| Cosa vedi | Perché | Cosa fare |
|---|---|---|
| Vedi una chiave al posto del testo, per esempio `fields.nome.label` | Manca la traduzione in quella lingua | Segnala pagina e chiave a chi cura i testi |
| Hai salvato ma il testo è ancora quello vecchio | File o lingua diversi da quelli voluti | Ricarica, poi ricontrolla percorso e lingua |
| È sparito un nome o un numero dalla frase | È stato cancellato un segnaposto | Rimettilo identico |
| Non vedi le Impostazioni | Sono solo del super-admin | Chiedi a lui |

## Limiti e stato delle prove

- Le 5 schermate del manuale completo sono del 28 dicembre 2026, prese da super-admin su un'istanza di prova con dati sintetici; date, rotte e impronte in [screenshots.json](screenshots.json). Si rifanno con `node bin/capture-manuals.cjs Lang`. Il salvataggio di un testo non è stato eseguito.
- Aggiungere una lingua nelle Impostazioni non crea le traduzioni e non la attiva sul sito.
- La scrittura automatica delle chiavi mancanti è spenta; si accende solo con `LANG_SAVE_MISSING_TRANSLATIONS=true`.
- Prova per ruolo e prova di accessibilità non ancora eseguite.

## Dove guardare nel codice

Percorsi dalla radice del repository, utili anche agli agenti AI.

- `laravel/config/laravellocalization.php`: lingue attive sul sito (`supportedLocales`)
- `laravel/Modules/Lang/app/Datas/LangConfigData.php`: lingue dell'editor, default `it` ed `en`
- `laravel/Modules/Lang/app/Filament/Widgets/LanguageSwitcherWidget.php`: selettore lingua
- `laravel/Modules/Lang/app/Models/Policies/LangBasePolicy.php`: chi supera i permessi

## PDF derivato

`manuale-utente.pdf` in questa cartella e' rigenerato il 2026-12-28 da `manuale-utente.md` con `bin/build-manuals-pdf.py` (base dev 0173c604c5, sha256 fonte: 435a079834447115b38f8893fcfc6894ab0041ddc04de49386c14216bc25ce96); la fonte canonica resta il Markdown.

## Pagine confluite qui

Il 2026-12-28 (#1337) i contenuti ancora validi di `README.md`, `user.md`, `admin.md`, `superadmin.md`, `user-manual.md` sono stati riuniti in questa pagina. I testi originali si leggono con
`git show 6d27d611d0:<percorso del file>`.

Il 2026-12-29 (#1314) sono state tolte le pagine modello tornate con la sincronizzazione dei moduli (nessuna schermata, ruoli di altri progetti): elenco e testi in `docs/qualita/audits/documenti-consolidati-nelle-raccolte.csv`.

---

[Tutti i manuali](../../../../../docs/manuals/index.md) · [Regole dei file Markdown](../../../../../docs/agenti-e-operazioni/rules/convenzione-file-md-rule.md)
