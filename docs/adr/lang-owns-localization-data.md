---
status: accepted
module: Lang
---

# Lang possiede i dati di localizzazione

## Contesto

Le lingue supportate attraversano routing, contenuti CMS, notifiche e interfacce.

## Decisione

Lang governa selezione e dati di traduzione; i moduli owner forniscono le chiavi e il tema non duplica traduzioni di dominio.

La forma delle chiavi è un contratto condiviso, non una convenzione locale del
modulo che la consuma:

```text
<namespace>::<file>.<collection>.<key>.<type>
```

Il namespace resta quello dell’owner del testo, il file è il catalogo PHP e
la foglia termina con un tipo esplicito. Di conseguenza,
`__('trade::widgets.signal.none_value')` è errata: manca il tipo finale e non
consente di distinguere una foglia stringa da un gruppo di traduzioni. La
forma corretta deve riflettere la struttura del catalogo, per esempio
`__('trade::widgets.signal.empty.value')`.

Questa regola vale per Blade, PHP e componenti Filament. La migrazione di una
chiave aggiorna insieme tutti i chiamanti e i cataloghi `it`/`en` (e le altre
lingue supportate), senza fallback o testo hardcoded per nascondere una
struttura errata.

## Driver della decisione

- Mantenere fallback e routing coerenti.

## Alternative scartate

- Hardcodare le stringhe nelle view.
- Gestire una configurazione lingua indipendente per ogni tema.

## Conseguenze

Le lingue restano coerenti tra superfici; una nuova chiave deve avere una sorgente owner e fallback verificabile.

## Conferma

Verificare risoluzione locale, fallback e cataloghi del modulo Lang.
Verificare inoltre che ogni chiave nuova abbia quattro segmenti dopo `::`, che
la foglia sia una stringa in ogni catalogo e che i placeholder coincidano tra
le lingue.
