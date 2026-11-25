---
title: "Case-Insensitive File Conflicts"
module: "Lang"
type: concept
tags: [phpstan, level10, fixes, 1]
created: 2026-07-14
updated: 2026-07-14
qmd: "phpstan level10 fixes 1"
related:
  - "./italian-text-refined-audit-report.md"
---
# Case-Insensitive File Conflicts

Nel modulo `Lang` sono presenti i seguenti duplicati con differenze solo di maiuscole/minuscole:

<<<<<<< HEAD
- `Modules/Lang/docs`: `LOCALE_MANAGEMENT.md`, `locale_management.md`
- `Modules/Lang/docs`: `QUICK_REFERENCE.md`, `quick_reference.md`
- `Modules/Lang/docs`: `TRANSLATION_STRATEGIES.md`, `translation_strategies.md`
- `Modules/Lang/docs`: `TRANSLATION_PROCESS.md`, `translation_process.md`
- `Modules/Lang/docs`: `MCAMARA_IMPLEMENTATION_GUIDE.md`, `mcamara_implementation_guide.md`
- `Modules/Lang/docs/translations`: `README.it.md`, `readme.it.md`
- `Modules/Lang/docs/translations`: `README.es.md`, `readme.es.md`
=======
- `Modules/Lang/docs`: `LOCALE_MANAGEMENT.md`, `locale-management-3.md`
- `Modules/Lang/docs`: `QUICK_REFERENCE.md`, `quick-reference-3.md`
- `Modules/Lang/docs`: `TRANSLATION_STRATEGIES.md`, `translation-strategies-3.md`
- `Modules/Lang/docs`: `TRANSLATION_PROCESS.md`, `translation-process-3.md`
- `Modules/Lang/docs`: `MCAMARA_IMPLEMENTATION_GUIDE.md`, `mcamara-implementation-guide-3.md`
- `Modules/Lang/docs/translations`: `readme-2.it.md`, `readme-2.it.md`
- `Modules/Lang/docs/translations`: `readme-2.es.md`, `readme-2.es.md`
>>>>>>> laraxot/dev

È necessario mantenere una sola variante per ogni file (ad esempio quella con il prefisso maiuscolo già utilizzato per altri documenti globali) e rimuovere la duplicazione.
