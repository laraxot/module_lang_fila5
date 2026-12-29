---
title: "Lang · Altri argomenti"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, lang, altri-argomenti]
qmd: "Lang Altri argomenti"
---

# Lang · Altri argomenti

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [Glossario di dominio Lang](#glossary-d3ab3df725) · `glossary.md`

<a id="glossary-d3ab3df725"></a>

## Glossario di dominio Lang

Fonte `glossary.md`

Le parole del modulo e dove stanno nel codice. Se glossario e codice divergono, vale il codice. Percorsi relativi a `laravel/Modules/Lang/`.

| Termine | Significato | Nel codice |
|---|---|---|
| Lingue traducibili | Elenco delle lingue su cui si possono modificare le traduzioni. | `app/Actions/GetTranslatableLocalesAction.php` |
| Lingua predefinita | Lingua con cui si apre l'editor: quella salvata se è tra le lingue scelte, altrimenti il fallback del chiamante. | `app/Actions/GetDefaultTranslatableLocaleAction.php` |
| File di traduzione | File PHP o JSON modificato dall'editor Filament. | `app/Filament/Resources/TranslationFileResource.php` |
| Pubblicazione | Scrittura delle traduzioni verso i file del progetto. | `app/Actions/PublishTranslationAction.php` |
| Unione | Fusione di chiavi di traduzione. | `app/Actions/MergeTranslationsAction.php` |
