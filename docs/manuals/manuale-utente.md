---
title: "Manuale utente — Lang"
document_type: guide
type: user-manual
status: active
module: Lang
updated: 2026-12-28
qmd: "manuale utente lang file di traduzione lingue pannello"
---

# Manuale utente — Lang

## Scopo

Lang serve a correggere i testi dell'applicazione (etichette, pulsanti, messaggi) nelle lingue disponibili. Non traduce da
solo: i testi li scrive una persona. Il selettore di lingua del sito pubblico cambia solo la lingua mostrata, non i testi.

## Accesso

1. Apri `/lang/admin/login`.
2. Scrivi **Email** e **Password**; «Mostra password» fa vedere ciò che hai digitato.
3. Premi **Accedi**. Se hai perso la password usa «Hai smarrito la password?».

![Pagina di accesso con email, password e pulsante Accedi](assets/lang-login.webp)

*Figura: accesso al pannello — schermata reale del 28 dicembre 2026 (`/lang/admin/login`), istanza di prova con dati sintetici; manifesto `screenshots.json`.*

Dopo l'accesso si apre la **Dashboard**: un riquadro per ogni sezione del pannello, le stesse del menu a sinistra.
Le voci che non vedi dipendono dai permessi del tuo account.

![Dashboard del pannello Lang con i riquadri delle sezioni](assets/lang-dashboard.webp)

*Figura: pagina iniziale del pannello Lang — schermata reale del 28 dicembre 2026 (`/lang/admin`), istanza di prova con dati sintetici; manifesto `screenshots.json`.*

## File di traduzione

Ogni riga è un file di testi. La **chiave** dice di quale modulo è: `xot::yes_no` è il file `yes_no` del modulo Xot. La
colonna del percorso è nascosta e si accende dall'icona a colonne.

![Elenco dei file di traduzione con nome e chiave](assets/lang-file-elenco.webp)

*Figura: elenco dei file di traduzione — schermata reale del 28 dicembre 2026 (`/lang/admin/translation-files`), istanza di prova con dati sintetici; manifesto `screenshots.json`.*

Il pulsante **Lingua: IT** in alto dice in quale lingua stai lavorando e permette di cambiarla. I file non si creano e
non si eliminano da qui: fanno parte del programma.

Per correggere un testo:

1. Cerca il file per nome o chiave e premi l'icona di modifica.
2. Controlla la lingua in alto a destra.
3. Cambia i **testi**. Nome del file e chiave sono in sola lettura.
4. Lascia intatte le parole che iniziano con i due punti, come `:name` o `:count`: l'applicazione le sostituisce.
5. Premi **Salva**, poi riapri la schermata interessata e controlla.

![Modifica dei testi di un file di traduzione, divisi per gruppi](assets/lang-file-modifica.webp)

*Figura: modifica dei testi di un file — schermata reale del 28 dicembre 2026 (`/lang/admin/translation-files/{record}/edit`), istanza di prova con dati sintetici; manifesto `screenshots.json`.*

I campi `icon`, `color` e `sort` non sono testi: cambiarli modifica icone, colori e ordine del menu.

## Impostazioni (solo super-admin)

1. **Lingua di apertura dell'editor**: la lingua con cui si apre la modifica dei testi.
2. **Lingue dell'editor delle traduzioni**: quelle in cui si può scrivere; almeno una. Non cambia le lingue del sito.
3. Premi **Salva**.

![Impostazioni con lingua di apertura e lingue dell’editor](assets/lang-impostazioni.webp)

*Figura: impostazioni delle lingue — schermata reale del 28 dicembre 2026 (`/lang/admin/setting`), istanza di prova con dati sintetici; manifesto `screenshots.json`.*

## Chi può fare cosa

Ricavato dal codice (`app/Models/Policies/LangBasePolicy.php`), non da un collaudo per ruolo.

| Chi | Che cosa |
|---|---|
| Ospite | Vede la pagina di accesso; nel sito cambia lingua con il selettore. |
| Utente con permessi | Lavora sui file con `translation_file.*`. |
| Admin del modulo (`lang::admin`) | Usa tutto il pannello tranne le impostazioni. |
| Super-admin | Tutto, impostazioni comprese. |

## Se qualcosa non va

- **Ho salvato ma leggo il testo vecchio**: ricarica la pagina; se resta, hai cambiato un altro file o un'altra lingua.
- **Compare una chiave al posto del testo** (per esempio `fields.nome.label`): manca la traduzione in quella lingua. Segnala
  pagina e chiave.
- **È sparito un nome o un numero dalla frase**: è stato tolto un segnaposto. Esempio: «Ciao :name» diventa «Ciao Mario»; senza
  `:name` resta «Ciao».
- **La lingua scelta nel sito non resta**: la lingua sta nell'indirizzo (`/it/`, `/en/`); un vecchio collegamento riporta alla sua.

## Tastiera, zoom e telefono

Il pannello deve potersi usare anche solo con **Tab** e **Invio** e con lo zoom del browser (Ctrl e +). Se un
pulsante non si raggiunge o non si legge, segnala pagina e passo: è un difetto da correggere, non un tuo errore.

## Limiti

- Il sito pubblico è in italiano e inglese (`config/laravellocalization.php`). I testi in tedesco esistono, ma quella lingua
  non è attiva: aggiungerla nell'editor non la accende sul sito.
- La scrittura automatica delle chiavi mancanti è spenta (ADR 0010): si accende solo con `LANG_SAVE_MISSING_TRANSLATIONS=true`.
- Il salvataggio di un testo non è stato provato per questo manuale, per non cambiare i file del programma.

## Altri manuali e codice

[Indice](index.md) · [Manuale per attori](../manuale-uso-attori.md) ·
[Risorsa](../../app/Filament/Resources/TranslationFileResource.php) · [Impostazioni](../../app/Filament/Pages/SettingPage.php) ·
[Selettore pubblico](../../app/Filament/Widgets/LanguageSwitcherWidget.php)
