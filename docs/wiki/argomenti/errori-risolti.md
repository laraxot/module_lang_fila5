---
title: "Lang · Errori risolti"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, lang, errori-risolti]
qmd: "Lang Errori risolti"
---

# Lang · Errori risolti

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [Correzioni Errori Sintassi File Traduzione - Gennaio 2025](#correzioni-errori-sintassi-b25204f636) · `wiki/integrations/_da-riconciliare/correzioni-errori-sintassi.md`
- [Correzione Convenzione Naming Cartelle Docs - Gennaio 2025](#docs-naming-convention-fix-19a17fcac6) · `wiki/integrations/_da-riconciliare/docs-naming-convention-fix.md`
- [Topic fixes-syntax](#fixes-syntax-007eef8e7e) · `wiki/topics/fixes-syntax.md` · stato active

<a id="correzioni-errori-sintassi-b25204f636"></a>

## Correzioni Errori Sintassi File Traduzione - Gennaio 2025

Fonte `wiki/integrations/_da-riconciliare/correzioni-errori-sintassi.md`

Testo uguale o quasi a [Correzioni Errori Sintassi File Traduzione - Gennaio 2025](../reference/raccolta-diagnostica.md#correzioni-errori-sintassi-147f8a324d). Originale: `git cat-file -p ed07aa8b2e431743480b2df164b40ec7e113c637`.


<a id="docs-naming-convention-fix-19a17fcac6"></a>

## Correzione Convenzione Naming Cartelle Docs - Gennaio 2025

Fonte `wiki/integrations/_da-riconciliare/docs-naming-convention-fix.md`

Testo uguale o quasi a [Correzione Convenzione Naming Cartelle Docs - Gennaio 2025](../reference/raccolta-funzionalita.md#docs-naming-convention-fix-de8368b95e). Originale: `git cat-file -p 7de393d5b95d6a0861bf3d6afeebdc5825d9a23a`.

Righe presenti solo qui:


**Modulo <nome progetto>corrente**


<a id="fixes-syntax-007eef8e7e"></a>

## Topic fixes-syntax

Fonte `wiki/topics/fixes-syntax.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic fixes-syntax"
type: digest
status: active
qmd: "digest ceiling 100 fixes-syntax"
~~~

</details>

Sintesi automatica di 3 documenti (chiave `fixes-syntax`).

#### Fix Errore Sintassi TransArrayAction

_Fonte: `fixes-syntax-error-transarrayaction.md`_

### Fix Errore Sintassi TransArrayAction

#### Data: 2025-01-27
#### Data: 2025-01-27
#### Data: [DATE]

#### Problema Identificato

Errore di sintassi PHP nel file `Modules/Lang/app/Actions/TransArrayAction.php`:

```
Syntax error, unexpected '<', expecting ';' or '{' on line 30
Syntax error, unexpected '}', expecting EOF on line 38
```

#### Causa

Trailing comma non supportata nei parametri di funzione alla riga 29:

```php
public function execute(
    array $array,
    ?string $transKey,  // ← Virgola finale non supportata
): array {
```

#### Soluzione Implementata

Rimossa la virgola finale dai parametri di funzione:

#### Correzioni Errori Sintassi File Traduzione - Gennaio 2025

_Fonte: `fixes-syntax-errors.md`_

### Correzioni Errori Sintassi File Traduzione - Gennaio 2025

#### Riepilogo Problemi Risolti

##### Errori Critici Identificati

1. **Dichiarazione `declare(strict_types=1)` posizionata erroneamente**
   - **File**: `laravel/Modules/Chart/lang/it/mixed_chart.php`
   - **Problema**: `declare(strict_types=1);` posizionato dopo `return`
   - **Soluzione**: Spostato prima di `return`

2. **Traduzioni non tradotte (chiavi inglesi)**
   - **File**: Tutti i file corretti
   - **Problema**: Valori impostati a chiavi non tradotte (es. `'label' => 'id'`)
   - **Soluzione**: Sostituite con traduzioni appropriate in italiano

3. **Struttura array non conforme**
   - **Problema**: Indentazione inconsistente e struttura non standard
   - **Soluzione**: Standardizzata struttura con indentazione coerente

#### File Corretti

##### 1. Chart/lang/it/chart.php
**Problemi risolti**:
- ✅ Rimosse traduzioni non tradotte (`'label' => 'id'` → `'label' => 'ID'`)
- ✅ Aggiunta struttura espansa completa per tutti i campi
- ✅ Migliorata indentazione e organizzazione
- ✅ Aggiunte traduzioni appropriate per contesto grafici

**Campi corretti**:

#### Fix Errore Sintassi TransArrayAction

_Fonte: `fixes-syntax-transarrayaction.md`_

### Fix Errore Sintassi TransArrayAction

#### Data: [DATE]

#### Problema Identificato

Errore di sintassi PHP nel file `Modules/Lang/app/Actions/TransArrayAction.php`:

```
Syntax error, unexpected '<', expecting ';' or '{' on line 30
Syntax error, unexpected '}', expecting EOF on line 38
```

#### Causa

Trailing comma non supportata nei parametri di funzione alla riga 29:

```php
public function execute(
    array $array,
    ?string $transKey,  // ← Virgola finale non supportata
): array {
```

#### Soluzione Implementata

Rimossa la virgola finale dai parametri di funzione:

```php
public function execute(
```
