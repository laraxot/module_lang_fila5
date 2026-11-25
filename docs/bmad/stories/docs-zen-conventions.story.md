---
title: "Lang — bonifica docs .md (convenzioni zen)"
type: story
status: done
module: Lang
epic: docs-second-brain
created: 2026-11-25
updated: 2026-11-25
parent: ../../../../Xot/docs/bmad/stories/docs-zen-conventions-swarm.story.md
qmd: "lang docs bonifica kebab-case duplicati md5 frontmatter qmd template fabbricati da-riconciliare divergenza fusione"
---
# Lang — bonifica docs `.md`

## Context and Problem Statement

Rumore nei docs (copie esatte, nomi UPPERCASE/underscore, template generici) degrada QMD e confonde gli agenti.
Story ombrello: `laravel/Modules/Xot/docs/bmad/stories/docs-zen-conventions-swarm.story.md` (lane C).

## Decision Drivers

- Richiesta utente / acceptance criteria della story
- Vincoli BMAD, second brain, Pest gate e dati sacri

## Considered Options

- Status quo (non fare)
- Implementare come descritto nel Decision Outcome

## Decision Outcome

Scelta: **implementare**, perché i driver sopra.

## Perche'

Rumore nei docs (copie esatte, nomi UPPERCASE/underscore, template generici) degrada QMD e confonde gli agenti.
Story ombrello: `laravel/Modules/Xot/docs/bmad/stories/docs-zen-conventions-swarm.story.md` (lane C).

## Prima / Dopo

| Metrica | Prima | Dopo |
|---|---:|---:|
| file `.md` | 1148 | 872 (con questa story) |
| copie esatte (md5) oltre la prima | 160 | 17 (solo `*.story.md`) |
| nomi datati | 0 | 0 |
| non kebab | 229 | 1 (`wiki/AGENTS.md`) |
| senza frontmatter | 3 | 0 |
| senza `qmd` | 10 | 0 |
| annidamenti generati | 0 | 0 |

## Cosa e' stato eliminato/fuso e perche'

- **143 copie esatte** rimosse; canonica scelta per: nome kebab > senza suffisso `-N`/`-` > `wiki/{how-to,reference,...}` > `bmad/architecture/` (architettura resta in bmad) > fuori da `_da-riconciliare`. Link riscritti (path relativi, repo-relativi, frontmatter `related`).
- **184 rinomine kebab**: 9 rinomine pure, 49 sorgenti gia' contenute nel gemello kebab (eliminate), 76 **fusioni** (paragrafi unici accodati sotto `## Contenuto fuso (origine: <vecchio-nome>)`).
- `wiki/integrations/_da-riconciliare/`: 50 varianti `.DIVERGENZA`/UPPERCASE rinominate con suffisso libero `-N.divergenza.md` (NON fuse: la cartella e' una quarantena di versioni divergenti da riconciliare a mano).
- **Template fabbricati eliminati** (nessuna classe/tabella/comando del modulo verificabile nel codice): `product-roadmap`, `product-strategy`, `product-launch-plan`, `launch-plan`, `sprint-planning`, `sprint-planning-meeting`, `user-research`, `confidence-guidelines`, `duplicate-methods-report` (report grep cross-modulo stantio). Link reindirizzati a `roadmap/index.md` o `prd.md`.
- Frontmatter/`qmd` aggiunti a 8 file; YAML riparato in 2 story (lista `related` spezzata) e 3 contratti (backslash FQCN in doppi apici → apici singoli).

## Casi lasciati in dubbio

- 17 copie esatte tra `*.story.md` (es. `stories/continuation*.story.md` x5, `8.10.phpstan-cluster2-*` x4): la regola vieta di eliminarle → da marcare `superseded` da chi possiede le story.
- `wiki/AGENTS.md`: nome-convenzione per harness LLM, lasciato.
- `prd.md`, `product-requirements.md`: semi-generici ("Author: Product Team") ma con riferimenti al dominio; lasciati.
- `llm-wiki/_templates/*.md`: frontmatter con placeholder `{{date}}` (YAML non valido per design, sono template).
- Le 76 fusioni sono meccaniche a livello di paragrafo: le sezioni `Contenuto fuso (origine: ...)` vanno rilette e compattate.

## Gate

Solo `.md` modificati: PHPStan/Pint/Pest non applicabili (skip documentato; PHPStan gia' 0). Verifica: misura md5/kebab/frontmatter ripetuta, YAML frontmatter parse (residui solo template), 0 riferimenti a path rimossi in `laravel/Modules/*/docs`, `laravel/Themes/*/docs`, `docs/`, `bashscripts/ai/wiki`.


### Consequences

- Buono, perché chiude il gap descritto nel Context
- Cattivo, perché richiede write-back docs, lock e quality gate

### Confirmation

Aggiungere prova ripetibile (Pest exit code + conteggio, PHPStan, o skip host documentato).
