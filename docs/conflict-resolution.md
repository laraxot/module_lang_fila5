---
issues: []
discussions: []
title: "Conflict Resolution — Module Lang"
module: "Lang"
type: concept
tags: [ottimizzazioni, correzioni]
created: 2026-07-14
<<<<<<< HEAD
updated: 2026-11-24
=======
updated: 2026-07-14
>>>>>>> laraxot/dev
qmd: "ottimizzazioni correzioni"
related:
  - "./italian-text-refined-audit-report.md"
---
# Conflict Resolution — Module Lang

## Summary
- **Files resolved**: 14
- **Strategy**: Keep HEAD/local (ours) side
- **Root cause**: Nested stash-on-merge conflicts

## PHP Files
- database/Migrations_old/2024_03_20_000001_create_language_lines_table.php

## Documentation Files
- docs/documentation_link_conventions.md
- docs/english_translation_audit.md
- docs/integration_mc_laravel_localization.md
- docs/laravel_localization_implementation.md
- docs/laravel_localization_usage.md
- docs/nestedset-migration-best-practices.md
- docs/translation-refactor-complete-summary.md
- docs/translation_audit_completion.md
- docs/translation_completeness_audit.md
- docs/translation_errors_correction.md
- docs/translation-keys-best-practices.md
- docs/translation_keys_rules.md
- docs/translation_notify_conversion.md

## Backlinks
- [Root conflict resolution report](../../../../docs/conflict-resolution-report.md)
<<<<<<< HEAD

## Marcatori di conflitto nel codice dopo il sync del 24/11/2026

`bashscripts/git/subtrees/merge_remote_repo_2.sh` ha committato (`commit -am .`) marcatori `<<<<<<<` / `=======` / `>>>>>>>`, anche annidati,
in 11 file PHP e 1 vista Blade del modulo. Con i marcatori `phpstan analyse Modules` non parte. Per ogni file si e' risalito
allo scopo (chiamanti, test, contratto in `docs/contracts/`), non si e' scelto un lato a caso. Riferimento buono: commit root `6e32612c`
(nessun marcatore nel codice di produzione). Storia: `stories/17.5.lang-sync-marker-repair.story.md`.

| File | A cosa serve | Risoluzione |
|---|---|---|
| `app/Actions/CleanPlaceholderTranslationsAction.php`, `SaveTransAction.php`, `WriteTranslationFileAction.php` | Pulizia segnaposto, scrittura di una chiave, scrittura sicura del file di lingua | solo docblock in conflitto: tenuti `@contract` (richiesto da `Xot/tests/Unit/Docs/ActionContractsAreCompleteTest.php`) e `@see` verso il contratto |
| `app/Actions/GetAllTranslationAction.php`, `GetAllModuleTranslationAction.php` | Elenco dei file di lingua dei moduli per la lingua corrente (corpo identico, vedi i due contratti) | docblock con descrizione, `@see` e `@contract`; nessuna modifica al corpo |
| `app/Actions/Filament/AutoLabelAction.php` (9 blocchi) | Etichette e testi d'aiuto dei componenti Filament dai file di lingua del modulo del chiamante | i lati differivano solo per stile (`@return` con doppio spazio, `'label' === $type`): tenuta la forma Pint; aggiunti `@see` su classe, `findCallerFrame()` e `execute()` |
| `app/Models/Post.php` | Modello `lang.posts` (slug, URL per lingua) | tolto `use Illuminate\Support\Str` (mai usato nel file, un lato era gia' vuoto) |
| `resources/views/components/language-switcher.blade.php` | Dropdown lingue del componente `LanguageSwitcher` | tenuta la vista che legge `$locale['url']` dal widget; scartata la variante con `$this->getLanguageUrl()`, `wire:click` e la funzione globale `getLanguageUrl()` definita nella vista: il contratto `language-switcher-component.md` e `LangCoverageBoostTest` vietano `$this` e funzioni globali |
| `tests/Pest.php`, `tests/Support/Ensure.php`, `tests/Feature/AutoLabelActionContractTest.php` | Helper e contratto dei test del modulo | forma Pint (`new X` senza parentesi, `@param` con doppio spazio), helper `makeLangServiceProvider()` con FQCN come nel riferimento buono |

Attenzione: il repository del modulo (`laraxot/module_lang_fila5`, ramo `dev`) contiene ancora gli stessi marcatori in `Pest.php`, `Ensure.php`,
`AutoLabelActionContractTest.php` e nella vista. Finche' non sono puliti la', il prossimo sync li riporta qui.
=======
>>>>>>> laraxot/dev
