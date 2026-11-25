---
title: "Riorganizzazione docs core Lang"
type: story
tags: [docs, bmad, lang, reorganization]
qmd: "riorganizzazione docs core Lang"
---
# Story — riorganizzazione docs core: Lang

## Context and Problem Statement

Problema e obiettivo sono descritti nel Decision Outcome (migrazione automatica a MADR).

## Decision Drivers

- Richiesta utente / acceptance criteria della story
- Vincoli BMAD, second brain, Pest gate e dati sacri

## Considered Options

- Status quo (non fare)
- Implementare come descritto nel Decision Outcome

## Decision Outcome

Scelta: **implementare**, perché i driver sopra.

- **ID:** `2026-10-09-docs-reorg-core-lang`
- **Status:** done
- **Scope:** sola documentazione del modulo Lang.

## Acceptance criteria

- [x] Esiste l'indice canonico [docs/bmad/index.md](../index.md).
- [x] Sono indicate directory canoniche e legacy con link relativi.
- [x] Inventario marker eseguito: nessun marker di merge nei `docs/` posseduti.
- [x] Nessun file di codice modificato.

## Inventario

Canoniche: [`docs/bmad/architecture`](../architecture/), [`brainstorming`](../brainstorming/), [`epics`](../epics/), [`stories`](../stories/), [`docs/wiki`](../../wiki/).

Legacy: [`docs/integration`](../../integration/), [`docs/_integration`](../../_integration/), [`docs/raw`](../../raw/), [`docs/roadmap`](../../roadmap/), [`docs/chat`](../../chat/), [`docs/translations/archive`](../../translations/archive/), [`docs/translations/legacy`](../../translations/legacy/).

## Esito

I vari `00-index`, `ARCHITECTURE`, README e nomi duplicati non sono stati cancellati o accorpati perché il contenuto prevalente non è determinabile dal solo inventario.


### Consequences

- Buono, perché chiude il gap descritto nel Context
- Cattivo, perché richiede write-back docs, lock e quality gate

### Confirmation

Aggiungere prova ripetibile (Pest exit code + conteggio, PHPStan, o skip host documentato).
