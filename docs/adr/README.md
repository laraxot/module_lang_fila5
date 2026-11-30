---
title: "Lang — Architecture Decision Records"
type: index
status: active
updated: 2026-11-23
---

# Architecture Decision Records

- [La vista lingua è standalone e riceve URL precomputati](language-switcher-standalone-view.md)
- [Lang possiede i dati di localizzazione](lang-owns-localization-data.md)

## Regola delle chiavi

Le chiavi nuove seguono la forma canonica:

```text
<namespace>::<file>.<collection>.<key>.<type>
```

Il segmento `<file>` è il nome del file PHP in `lang/<locale>`; `<type>` è
sempre esplicito (`label`, `title`, `description`, `message`, ecc.). Perciò
`trade::widgets.signal.none_value` è incompleta: non dichiara il tipo della
foglia e può risolvere un gruppo invece di una stringa. Un esempio completo è
`trade::widgets.signal.empty.value`.

Quando una chiave viene corretta, codice chiamante e cataloghi delle lingue
supportate devono essere aggiornati nello stesso cambiamento, mantenendo i
placeholder. Il riferimento operativo condiviso è
[Xot — protocollo delle chiavi di traduzione](../../Xot/docs/adr/translation-key-protocol.md).
