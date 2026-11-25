---
title: "Editor dei file di traduzione nel pannello"
type: guideline
module: Lang
tags: [documentation, filament, translation-file, sushi]
created: 2026-11-19
updated: 2026-11-19
qmd: "TranslationFileForm getFormSchema fieldsFromArray file content traduttore Sushi TranslationFile name key"
issues: []
discussions: []
related:
  - ./filament-table-architecture.md
  - ./stories/7.4.phpstan-canonical-schemas-static-call-fix.story.md
---

# Editor dei file di traduzione nel pannello

`TranslationFile` e' un model Sushi: ogni riga e' un file `lang/<locale>/<nome>.php` di un modulo,
letto da `getRows()`; la colonna `content` (cast `array`) contiene l'array del file.

## Il form (`Schemas/TranslationFileForm`)

`getFormSchema()` restituisce due sezioni, con queste chiavi:

| Chiave | Contenuto |
|---|---|
| `file` | `name` e `key` del file, in sola lettura (`disabled()->dehydrated(false)`) |
| `content` | una casella per ogni testo del file, costruite da `fieldsFromArray($record->content, 'content')` |

`fieldsFromArray()` scende negli array annidati: un sotto-array diventa una `Section` richiudibile,
un testo diventa un `TextInput` (o una `Textarea` sopra gli 80 caratteri). Il nome del campo e' il
percorso con i punti (`content.meta.description`), cosi' lo stato del form ha la stessa forma
dell'array del file.

## Perche' cosi'

Fino a novembre 2026 il form aveva il solo campo `name`: dal pannello non si poteva tradurre nulla.
Un test che cerca ancora `name` al primo livello dello schema misura il form vecchio: la chiave
`name` sta dentro la sezione `file`.

## Guardia

`Modules/Lang/tests/Unit/LangCoverageBoostTest.php` («translation file schemas and pages build
executable structures»): chiavi `file` e `content`, e un campo `content.title` costruito da
`fieldsFromArray()`.

## Contenuto fuso (origine: translation_file_editor)

L'Editor File di Traduzione è un'interfaccia Filament che permette di visualizzare e modificare tutti i file di traduzione dell'applicazione in modo intuitivo e sicuro.

L'editor è accessibile tramite:
- **Menu di navigazione**: Sistema → File di Traduzione
- **URL diretto**: `/admin/translation-files`

La pagina principale mostra:
- **Chiave**: Identificativo univoco del file (es: `user::auth`)
- **Nome File**: Nome del file senza estensione
- **Percorso**: Posizione del file nel filesystem
- **Numero Traduzioni**: Conteggio delle chiavi nel file
- **Ultima Modifica**: Data e ora dell'ultima modifica
- **Dimensione**: Dimensione del file in KB

Cliccando su un file si apre la vista dettagliata che mostra:
- **Informazioni File**: Metadati completi del file
- **Traduzioni**: Chiavi e valori in formato leggibile
- **Azioni**: Pulsanti per modificare o eliminare

L'editor di modifica offre:
- **Editor Key-Value**: Interfaccia intuitiva per modificare le traduzioni
- **Validazione**: Controllo automatico della sintassi PHP
- **Backup Automatico**: Salvataggio di backup prima delle modifiche
- **Notifiche**: Feedback immediato su successo/errore

1. **Accedi** alla lista dei file di traduzione
2. **Clicca** su "Modifica" per il file desiderato
3. **Modifica** le traduzioni nell'editor Key-Value
4. **Salva** le modifiche
5. **Verifica** che le modifiche siano applicate

1. **Apri** il file di traduzione in modalità modifica
2. **Clicca** su "Aggiungi Traduzione"
3. **Inserisci** la chiave e il valore
4. **Salva** le modifiche

1. **Apri** il file di traduzione in modalità modifica
2. **Clicca** sull'icona "Rimuovi" accanto alla traduzione
3. **Salva** le modifiche

Prima di ogni modifica, il sistema:
- Crea un backup del file originale
- Salva il backup in `storage/app/backups/translations/`
- Usa timestamp per evitare conflitti

Il sistema verifica:
- **Sintassi PHP**: Controllo automatico della validità del codice
- **Struttura Array**: Verifica che il contenuto sia un array valido
- **Permessi File**: Controllo dei permessi di scrittura

In caso di errore:
- **Rollback Automatico**: Ripristino del file originale
- **Notifiche**: Messaggi di errore dettagliati
- **Log**: Registrazione degli errori per debugging

```php
// ✅ Corretto - Struttura gerarchica
return [
    'auth' => [
        'login' => [
            'title' => 'Accedi',
            'email' => 'Indirizzo Email',
        ],
    ],
];

// ❌ Errato - Chiavi piatte
return [
    'auth_login_title' => 'Accedi',
    'auth_login_email' => 'Indirizzo Email',
];
```

- **snake_case**: Per tutte le chiavi
- **Gerarchia logica**: Organizzare in gruppi
- **Coerenza**: Mantenere la stessa struttura tra moduli

- **Verificare sintassi**: Prima di salvare
- **Testare modifiche**: In ambiente di sviluppo
- **Backup manuale**: Per modifiche critiche

**Problema**: Impossibile modificare un file
**Soluzione**: 
1. Verificare i permessi del file
2. Controllare che il file non sia in sola lettura
3. Verificare lo spazio su disco

**Problema**: Errore "Sintassi PHP non valida"
**Soluzione**:
1. Controllare le virgole mancanti
2. Verificare le parentesi bilanciate
3. Controllare le virgolette

**Problema**: Le modifiche non si vedono nell'applicazione
**Soluzione**:
1. Pulire la cache: `php artisan cache:clear`
2. Pulire la cache delle traduzioni: `php artisan config:clear`
3. Riavviare il server web

```bash
php artisan lang:backup
```

```bash
php artisan lang:validate
```

```bash
php artisan lang:sync
```

- [Translation Standards](./translation-standards.md)
- [Translation System](./translation-system.md)
- [Best Practices](./translation-keys-best-practices.md)
- [File Management](./translation-file-management.md)

1. **Performance**: I file vengono caricati on-demand
2. **Scalabilità**: Supporto per grandi volumi di traduzioni
3. **Manutenibilità**: Struttura modulare e estendibile
4. **Usabilità**: Interfaccia intuitiva per i traduttori
