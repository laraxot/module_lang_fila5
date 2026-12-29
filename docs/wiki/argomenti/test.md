---
title: "Lang · Test"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, lang, test]
qmd: "Lang Test"
---

# Lang · Test

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [Testing in Lang](#testing-4cb1e93da5) · `wiki/concepts/testing.md`

<a id="testing-4cb1e93da5"></a>

## Testing in Lang

Fonte `wiki/concepts/testing.md`

Questo componente segue lo standard globale di progetto per il testing.

#### Pest PHP

Tutti i test devono essere scritti utilizzando **Pest PHP**. L'uso di classi PHPUnit è vietato.

##### Convenzioni locali

- Ogni test deve dichiarare `uses()` con la classe TestCase appropriata.
- I test risiedono in `tests/Unit/` e `tests/Feature/`.

##### Quality Gate

Prima di ogni commit, i test devono passare i seguenti controlli:
1. Pest: `cd laravel && ./vendor/bin/pest laravel/Modules/Lang/tests`
2. PHPStan: `cd laravel && ./vendor/bin/phpstan analyse laravel/Modules/Lang/tests --level=5`
3. PHPMD: `phpmd laravel/Modules/Lang/tests text phpmd.xml`
