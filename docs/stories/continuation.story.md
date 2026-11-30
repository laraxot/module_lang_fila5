---
tags: [documentation]
<<<<<<< HEAD
created: 2026-09-26
=======
created: 2026-09-11
>>>>>>> laraxot/dev
updated: 2026-09-26
qmd: "continuation 2026 09 11.story"
issues: []
discussions: []
<<<<<<< HEAD
id: story-continuation-lang-module
title: "Lang Module — Table Audit and $model Property"
type: continuation
scope: module:Lang
github: {issues: "https://github.com/laraxot/module_xot_fila5/issues/115", discussions: "https://github.com/laraxot/module_xot_fila5/discussions/117"}
---
# Lang Module — Continuation Task
=======
id: story-continuation-gdpr-module
title: "Gdpr Module — Table Audit and $model Property"
type: continuation
scope: module:Gdpr
github: {issues: "https://github.com/laraxot/module_xot_fila5/issues/115", discussions: "https://github.com/laraxot/module_xot_fila5/discussions/117"}
---
# Gdpr Module — Continuation Task
>>>>>>> laraxot/dev

## Stato
Modulo con modifiche non ancora sincronizzate nel proprio .git.

## Task
1. Aggiungere `protected static string $model =` a tutte le table class mancanti
2. Audit `getTableColumns()` — verificare campi modello
3. Migliorare UI/UX (badge, toggleable, sortable)
4. `php -l` su tutti i file toccati
5. `git commit -m "BMAD: table audit"`

## Modelli attesi (da verificare)
- Tabella: `Modules\$m\Filament\Resources\*`
- Modello: `Modules\$m\Models\*`
