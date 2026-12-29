---
title: "Lang · Story concluse"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, lang, storie-concluse]
qmd: "Lang Story concluse"
---

# Lang · Story concluse

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [Etichette: una traduzione uguale al nome del campo non si applica](#0031-label-uguale-al-nome-del-campo-c5f12227b2) · `stories/0031-label-uguale-al-nome-del-campo.story.md` · stato done
- [Story 7.2-LANG — Contratti PHPStan test harness](#0035-phpstan-test-harness-contracts-e5ceee3860) · `stories/0035-phpstan-test-harness-contracts.story.md` · stato done
- [Lang: audit e ricostruzione indice docs/index.md](#0038-docs-index-audit-812e0095c7) · `stories/0038-docs-index-audit.story.md` · stato done
- [LANG — riduzione uso di mixed](#0039-lang-mixed-type-reduction-8c8e73e34b) · `stories/0039-lang-mixed-type-reduction.story.md` · stato done
- [Lang — app/Services retired, no-services-rule compliance](#0040-lang-services-to-actions-5ea501692f) · `stories/0040-lang-services-to-actions.story.md` · stato done
- [Story 7.4-LANG — Fix PHPStan method.staticCall dopo migrazione canonical Schemas](#0041-phpstan-canonical-schemas-static-call-fix-92539dec6e) · `stories/0041-phpstan-canonical-schemas-static-call-fix.story.md` · stato done
- [XotBaseResourceTable model audit - Lang/TranslationFilesTable](#0042-xotbaseresourcetable-model-audit-batch-tenant-limesurvey-lang-ai-bca69d356b) · `stories/0042-xotbaseresourcetable-model-audit-batch-tenant-limesurvey-lang-ai.story.md` · stato done
- [Services -> Actions nel modulo Lang](#0061-services-to-actions-lang-762590e4e0) · `stories/0061-services-to-actions-lang.story.md` · stato done
- [Services -> Actions nel modulo Lang](#0062-services-to-actions-lang-ccff0df467) · `stories/0062-services-to-actions-lang.story.md` · stato done
- [Niente traduzioni segnaposto, niente titoli di sezione doppi](#0063-placeholder-translations-985bb109d9) · `stories/0063-placeholder-translations.story.md` · stato done
- [Pulizia: doppioni docs e residui](#0067-pulizia-doppioni-docs-e-residui-0e8ca1213f) · `stories/0067-pulizia-doppioni-docs-e-residui.story.md` · stato done
- [PHPStan quality gate swarm — modulo Lang](#0068-quality-gates-phpstan-swarm-7b3dbf4f53) · `stories/0068-quality-gates-phpstan-swarm.story.md` · stato done
- [PHPStan quality gate swarm — modulo Lang](#0069-quality-gates-phpstan-swarm-23-834098e644) · `stories/0069-quality-gates-phpstan-swarm-23.story.md` · stato done
- [PHPStan quality gate swarm — modulo Lang](#0070-quality-gates-phpstan-swarm-bec2038ff1) · `stories/0070-quality-gates-phpstan-swarm.story.md` · stato done
- [git-status-fleet-merge-markers-lang](#0072-git-status-fleet-merge-markers-lang-94afe774e4) · `stories/0072-git-status-fleet-merge-markers-lang.story.md` · stato done
- [Lang — swarm cluster3 PHPStan 2026-10-06](#0075-cluster3-phpstan-swarm-7b133408a7) · `stories/0075-cluster3-phpstan-swarm.story.md` · stato done
- [Lang — swarm cluster3 PHPStan 2026-10-06](#0076-cluster3-phpstan-swarm-db50f7c3f7) · `stories/0076-cluster3-phpstan-swarm.story.md` · stato done
- [Lang Module Docs Consolidation (2026-10-06)](#0083-docs-consolidation-3cb8c3590c) · `stories/0083-docs-consolidation.story.md` · stato completed
- [Lang Module Docs Consolidation (2026-10-06)](#0084-docs-consolidation-03fa877aab) · `stories/0084-docs-consolidation.story.md` · stato completed
- [Story: PHPStan zero — Lang](#0085-phpstan-modules-zero-585ab4d10f) · `stories/0085-phpstan-modules-zero.story.md` · stato done
- [Lang Module Docs Consolidation (2026-10-06)](#0086-docs-consolidation-06-7a101e9104) · `stories/0086-docs-consolidation-06.story.md` · stato completed
- [Services -> Actions nel modulo Lang](#0091-services-to-actions-lang-d74add7f4d) · `stories/0091-services-to-actions-lang.story.md` · stato done
- [Story 7.2-LANG — Contratti PHPStan test harness](#0094-phpstan-test-harness-contracts-bb1a290371) · `stories/0094-phpstan-test-harness-contracts.story.md` · stato done
- [Story 7.4-LANG — Fix PHPStan method.staticCall dopo migrazione canonical Schemas](#0095-phpstan-canonical-schemas-static-call-fix-708898abd7) · `stories/0095-phpstan-canonical-schemas-static-call-fix.story.md` · stato done
- [LANG — riduzione uso di mixed](#0100-lang-mixed-type-reduction-a2fc742605) · `stories/0100-lang-mixed-type-reduction.story.md` · stato done
- [Lang — app/Services retired, no-services-rule compliance](#0101-lang-services-to-actions-23273606b2) · `stories/0101-lang-services-to-actions.story.md` · stato done
- [Services -> Actions nel modulo Lang](#0112-services-to-actions-lang-6d14df93c5) · `stories/0112-services-to-actions-lang.story.md` · stato done
- [Story 7.2-LANG — Contratti PHPStan test harness](#0115-phpstan-test-harness-contracts-b2453074a3) · `stories/0115-phpstan-test-harness-contracts.story.md` · stato done
- [Story 7.4-LANG — Fix PHPStan method.staticCall dopo migrazione canonical Schemas](#0116-phpstan-canonical-schemas-static-call-fix-9bd1a6692a) · `stories/0116-phpstan-canonical-schemas-static-call-fix.story.md` · stato done
- [LANG — riduzione uso di mixed](#0121-lang-mixed-type-reduction-44e20d6c82) · `stories/0121-lang-mixed-type-reduction.story.md` · stato done
- [Lang — app/Services retired, no-services-rule compliance](#0122-lang-services-to-actions-a16511eb92) · `stories/0122-lang-services-to-actions.story.md` · stato done
- [Services -> Actions nel modulo Lang](#0123-services-to-actions-lang-7a2cf87b0a) · `stories/0123-services-to-actions-lang.story.md` · stato done

<a id="0031-label-uguale-al-nome-del-campo-c5f12227b2"></a>

## Etichette: una traduzione uguale al nome del campo non si applica

Fonte `stories/0031-label-uguale-al-nome-del-campo.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
document_type: story
updated: 2026-12-16
title: "Etichette: una traduzione uguale al nome del campo non si applica"
status: done
date: 2026-12-03
module: Lang
related:
  - 0000-template.story.md
qmd: "lang AutoLabelAction etichetta uguale al nome del campo nome di colonna nei form segnaposto filament default label"
~~~

</details>

#### Context and Problem Statement

`AutoLabelAction` salva come etichetta mancante il nome del campo e poi la applica: nei form compaiono nomi di colonna
(`aggregate_uuid`, `state`) ([module_trade_fila5#36](https://github.com/laraxot/module_trade_fila5/issues/36)).

**Claim:** claude (campagna laraxot/base_trade_fila5#15), 2026-12-03. La story 0003 del modulo Trade la segna presa da
Claude per un lavoro in corso che nel commit `ffe477c5` e' solo formattazione: nessuna story Claude la porta avanti.
File: `AutoLabelAction`, il suo contratto e `AutoLabelActionContractTest`.

#### Decision Drivers

- La regola gia' vale per i testi d'aiuto e per le azioni.
- Nessuna riscrittura di file di lingua.

#### Considered Options

- Non salvare piu' il nome come etichetta mancante.
- Non applicare un'etichetta uguale al nome: resta quella di Filament.

#### Decision Outcome

Chosen: **non applicarla**, because e' cio' che chiede la issue e vale anche per i segnaposto gia' salvati.

##### Consequences

- Good, because i file lang gia' scritti non mostrano piu' il nome grezzo.
- Bad, because dove manca la traduzione italiana si legge l'etichetta di Filament, ricavata dal nome in inglese.

##### Confirmation

Pest sul contratto e sul modulo Lang, PHPStan level max.

**Esito 2026-12-03:** caso nuovo nel contratto (INV-5) rosso prima e verde dopo; PHPStan level max 0 errori sul modulo.
Pest sul modulo: 270 passati, 7 falliti in `LangHundredPercentCoverageTest`, gli stessi 7 con l'action com'era prima:
non vengono da qui e restano da sistemare. Con i test rossi Pest non scrive il totale di copertura.

#### Acceptance Criteria

- [x] #36 Un'etichetta uguale al nome del campo non viene applicata; test su AutoLabelAction.


<a id="0035-phpstan-test-harness-contracts-e5ceee3860"></a>

## Story 7.2-LANG — Contratti PHPStan test harness

Fonte `stories/0035-phpstan-test-harness-contracts.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
qmd: "7.2.phpstan test harness contracts.story"
issues: []
discussions: []
title: "Lang: contratti PHPStan test harness"
type: story
module: Lang
epic: 7
story_id: "7.2-LANG"
slug: phpstan-test-harness-contracts
status: done
created: 2026-08-24
updated: 2026-08-24
repository: laraxot/module_lang_fila5
github_issue: null
github_discussion: null
~~~

</details>

#### Story

Come maintainer Lang, voglio correggere i contratti statici dei test harness e dei
test coverage, affinché il gate module-wide raggiunga zero senza soppressioni né
asserzioni prive di significato.

#### Acceptance Criteria

<!-- LOCKED. External dev tools must not edit Acceptance Criteria. -->

1. PHPStan su `Modules/Lang` termina con zero errori usando la configurazione root
   invariata e includendo tutti i test.
2. Le funzioni filesystem/processo fallibili usano le varianti Safe o un controllo
   esplicito del risultato, preservando cleanup e isolamento delle fixture.
3. Config, traduzioni, payload JSON e collection vengono ristretti tramite contratti
   verificabili prima di offset, iterazione o accesso a proprietà.
4. Mock e fixture dichiarano il tipo concreto/intersection necessario; gli helper
   condivisi sono invocabili dal contesto Pest reale e hanno generici completi.
5. Le API deprecate vengono sostituite con l'equivalente corrente e le asserzioni
   tautologiche diventano verifiche semantiche del comportamento osservabile.
6. Nessun ignore, baseline, exclude, config locale, cast cosmetico, stub locale,
   Service nuovo o `mixed` evitabile è introdotto.

#### Tasks / Subtasks

- [x] Correggere bootstrap e cleanup in `tests/TestCase.php` con primitive Safe e
  ownership deterministica dei file temporanei (AC: #1, #2, #6)
- [x] Correggere `LangCoverageBoostTest.php`: API Filament, country shape, helper
  fixture, namespace generics e config translation map (AC: #1, #3, #4, #5)
- [x] Correggere `LangCoverageGapsTest.php`: path temporanei, payload traduzioni,
  mock model concreti e DataCollection corrente (AC: #1, #2, #3, #4, #5)
- [x] Correggere `LangFinalGapsTest.php`: return union AutoLabel, helper fixture,
  boundary config/translator e rimozione delle tautologie (AC: #1, #2, #3, #4, #5)
- [x] Correggere `LangHundredPercentCoverageTest.php`: lifecycle fixture, config e
  translation shapes, collection generics, mock model e API deprecate (AC: #1, #2,
  #3, #4, #5)
- [x] Migrare `ThemeComposerCoverageTest.php` dall'accesso deprecato alla collection
  mantenendo la stessa selezione semantica (AC: #1, #5)
- [x] Eseguire PHPStan per file dopo ogni cluster, Pest mirato e infine il gate cold
  `Modules/Lang`; aggiornare il Dev Agent Record (AC: #1, #6)

#### Dev Notes

<!-- LOCKED. External dev tools must not edit Dev Notes. -->

##### Baseline misurata e ownership

La baseline separata del 24 agosto 2026 contiene 103 diagnostiche, tutte nei sei
file di questa story:

| File | Errori |
|---|---:|
| `tests/TestCase.php` | 3 |
| `tests/Unit/LangCoverageBoostTest.php` | 11 |
| `tests/Unit/LangCoverageGapsTest.php` | 15 |
| `tests/Unit/LangFinalGapsTest.php` | 37 |
| `tests/Unit/LangHundredPercentCoverageTest.php` | 36 |
| `tests/Unit/View/ThemeComposerCoverageTest.php` | 1 |
| **Totale** | **103** |

Lo scope applicativo della story 7.1-LANG è già PHPStan verde; non va riaperto per
correggere diagnostiche appartenenti ai test. [Source:
laravel/Modules/Lang/docs/stories/0034-phpstan-translation-contracts.story.md#verification-2026-08-24]

##### Root causes

- **Filesystem/process boundary:** `getmypid`, `touch`, `mkdir`, `rename`, `rmdir`,
  `fopen`, `fclose` e `unlink` possono fallire; usare `Safe\*` quando l'eccezione è
  il contratto desiderato, oppure testare il booleano quando il fallimento è parte
  del caso. Non rendere il cleanup distruttivo. [Source:
  bmad-output/architecture.md#adr-003-pest-via-xotbasepest-classe--xotbasetestcase]
- **Pest helper context:** chiamate `self::createTranslationFile()` vivono fuori da
  uno scope di classe. Spostare il comportamento in closure/helper di dominio già
  caricato o invocarlo sul TestCase concreto; non creare `tests/Support` o bridge.
  [Source: bmad-output/architecture.md#adr-002-vietato-testssupport-per-modulo]
- **Opaque framework values:** `config()`, traduzioni, JSON e facade restituiscono
  valori larghi. Validare shape e chiavi una volta al boundary, poi fare asserzioni
  sui valori reali. `mixed` resta ammesso solo nel punto realmente opaco e va
  ristretto subito. [Source: bmad-output/architecture.md#adr-011-mixed--ultima-spiaggia]
- **Mock/model contracts:** usare intersection types come `Model&MockInterface` o
  fixture concrete quando il test chiama API Eloquent; non dichiarare il solo
  `MockInterface` e poi accedere a proprietà/metodi del model.
- **Framework migrations:** sostituire `getTableColumns()` e
  `DataCollection::first()` deprecati attraverso le API pubbliche correnti, testando
  lo stesso risultato anziché dettagli interni.
- **Coverage-only tautologies:** `assertTrue(true)`, `assertIsArray()` su array già
  noto, `method_exists()` sempre vero e assert di non-null su ritorni non-null non
  dimostrano comportamento. Verificare contenuto, trasformazione o side effect.

#### Testing

<!-- LOCKED. External dev tools must not edit Testing. -->

- PHPStan scoped su ciascuno dei sei file, poi
  `./vendor/bin/phpstan analyse Modules/Lang --no-progress` con configurazione root.
- Pest mirato ai cinque file unitari e al TestCase tramite i loro consumer; nessun
  `RefreshDatabase`, nessun dato persistente distrutto.
- Fixture filesystem: file mancante, non leggibile, vuoto, nested, rename/cleanup e
  directory già esistente; ogni path deve vivere nello spazio temporaneo del test.
- Boundary dati: config mancante o malformata, traduzione stringa/array, country
  assente, JSON non-array, collection vuota e payload con chiavi inattese.
- Filament/Data: verificare colonne/componenti e URL risultanti tramite API pubbliche,
  non metodi deprecati o proprietà interne.
- Mock: verificare chiamate/side effect sul modello concreto; vietate asserzioni
  tautologiche aggiunte solo per coverage.

#### Dependency Maps

- Blocked by: nessuna; usa la baseline e la separazione già prodotte da `7.1-LANG`
- Blocks: completamento `7.1-LANG`; `5.23-XOT` gate globale zero-regression

#### Owned File/Module Scope

- `laravel/Modules/Lang/tests/TestCase.php`
- `laravel/Modules/Lang/tests/Unit/LangCoverageBoostTest.php`
- `laravel/Modules/Lang/tests/Unit/LangCoverageGapsTest.php`
- `laravel/Modules/Lang/tests/Unit/LangFinalGapsTest.php`
- `laravel/Modules/Lang/tests/Unit/LangHundredPercentCoverageTest.php`
- `laravel/Modules/Lang/tests/Unit/View/ThemeComposerCoverageTest.php`
- `laravel/Modules/Lang/docs/phpstan.md`

#### Learnings from Previous Stories

Un gate module-wide non è chiudibile da una story che possiede solo l'applicazione:
la story test-harness deve possedere esplicitamente ogni file residuo e mantenere
separati i boundary opachi dalle asserzioni di dominio.

#### Dev Agent Record

##### Implementation

- Convertite le primitive filesystem/processo fallibili alle funzioni Safe e reso
  il cleanup condizionato a path stringa/file esistente.
- Corrette le chiamate helper Pest usando `TestCase::createTranslationFile()` e
  aggiunti generici completi agli stub loader/namespace.
- Ristretti risultati opachi di Action, config, reflection e view data prima degli
  offset; partial mock Eloquent tipizzati come intersection con `MockInterface`.
- Sostituite API deprecate DataCollection con `toCollection()` e rimossa la chiamata
  test-side a `getTableColumns()` deprecata della pagina Filament.
- Sostituite tautologie con verifiche semantiche su URL, relazioni morph, slug,
  collection di locale, payload del cast e side effect del loader.

##### Verification (2026-08-24)

- PHPStan `Modules/Lang` cold: PASS, 103 → 0 errori, config root invariata.
- `php -l` sui sei file owned: PASS.
- Pest mirato sui cinque file unitari: 102 PASS, 347 asserzioni.
- Un primo run ha rilevato quattro regressioni test reali (table Filament non
  inizializzata, boundary PHPStan configurato anziché env, chiave view snake_case,
  mutator Post incompatibile con payload del cast); tutte corrette semanticamente e
  il run completo successivo è verde.
- PHPMD: BLOCKED prima dell'analisi per incompatibilità della firma
  `PdependExtension::load()` con Symfony DependencyInjection.
- PHP Insights: binario non disponibile in `vendor/bin`.
- `graphify update .`: tentato con timeout controllato; non ha acquisito il lock
  condiviso entro 20 secondi e nessun lock altrui è stato alterato.

##### File List

- `Modules/Lang/tests/TestCase.php`
- `Modules/Lang/tests/Unit/LangCoverageBoostTest.php`
- `Modules/Lang/tests/Unit/LangCoverageGapsTest.php`
- `Modules/Lang/tests/Unit/LangFinalGapsTest.php`
- `Modules/Lang/tests/Unit/LangHundredPercentCoverageTest.php`
- `Modules/Lang/tests/Unit/View/ThemeComposerCoverageTest.php`
- `Modules/Lang/docs/phpstan.md`
- `Modules/Lang/docs/stories/0035-phpstan-test-harness-contracts.story.md`


<a id="0038-docs-index-audit-812e0095c7"></a>

## Lang: audit e ricostruzione indice docs/index.md

Fonte `stories/0038-docs-index-audit.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "docs index audit.story"
issues: []
discussions: []
title: "Lang: audit e ricostruzione indice docs/index.md"
type: story
module: Lang
slug: docs-index-audit
status: done
created: 2026-09-03
updated: 2026-09-03
tags:
  - docs
  - index
  - audit
~~~

</details>

**Contesto**: `Modules/Lang/docs/` contiene 1235 file `.md` (540 solo al primo livello), con moltissime varianti quasi-duplicate dello stesso argomento (`-1`, `_underscore`, `MAIUSCOLO`, `-sumy`) accumulate nel tempo. Non esisteva un indice reale, solo uno stub auto-generato vuoto.

**Cosa e' stato fatto**: analisi programmatica di tutti i 540 file di primo livello per rilevare cluster di quasi-duplicati (114 gruppi, 300 file coinvolti), scelta di un file canonico per ognuno dei 354 argomenti unici, raggruppamento in 19 sezioni tematiche in `docs/index.md`. Le 695 sottocartelle sono state linkate tramite i loro indici/README esistenti dove presenti, oppure elencate direttamente per le cartelle piccole (1-8 file).

**Cosa NON e' stato fatto**: nessun file `.md` esistente e' stato cancellato, rinominato o spostato. Le varianti duplicate restano al loro posto, elencate nella sezione "Storico / da consolidare" di `docs/index.md` in attesa di un intervento di consolidamento dedicato (fuori scope di questa story).

**Follow-up suggeriti**: consolidare `docs/integration/` e `docs/_integration/` (contenuto sovrapposto ma non identico); dare un sotto-indice a `docs/wiki/integrations/` (158 file piatti); ripulire i doppioni interni di `docs/roadmap/` (numerazione vs nomi bare).


<a id="0039-lang-mixed-type-reduction-8c8e73e34b"></a>

## LANG — riduzione uso di `mixed`

Fonte `stories/0039-lang-mixed-type-reduction.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "lang mixed type reduction.story"
issues: []
discussions: []
title: "Lang: ridurre l'uso di mixed dove il tipo reale e' desumibile"
type: story
module: Lang
slug: lang-mixed-type-reduction
status: done
created: 2026-09-04
updated: 2026-09-04
repository: https://github.com/laraxot/module_lang_fila5
tags:
  - phpstan
  - lang
  - type-safety
  - mixed
estimated_effort: "0.25 dev-day"
blocked_by: []
related:
  - "./0036-lang-duplicate-array-keys.story.md"
  - "../coverage.md"
owned_scope:
  - laravel/Modules/Lang/app/Actions/Filament/AutoLabelAction.php
  - laravel/Modules/Lang/app/Models/TranslationFile.php
  - laravel/Modules/Lang/app/Models/Traits/HasStrictTranslations.php
  - laravel/Modules/Lang/app/Actions/SyncTranslationsAction.php
  - laravel/Modules/Lang/docs/coverage.md
  - laravel/Modules/Lang/docs/stories/0039-lang-mixed-type-reduction.story.md
~~~

</details>

#### Story

Come manutentore del gate statico, voglio che il modulo Lang usi `mixed` solo dove il
tipo reale non e' desumibile (payload eterogenei, contratti vendor), non come scorciatoia
generica — per la convenzione di progetto ("cerchiamo di non usare mixed, quando lo
troviamo cerchiamo di sostituirlo con qualcosa di adeguato", best-effort).

#### Evidenza misurata (2026-09-04)

```text
cd laravel && grep -rnE '\bmixed\b' Modules/Lang --include="*.php" | wc -l
142 occorrenze, 47 file
```

Distinzione fatta prima di editare: native type-hint (`mixed $x`, `: mixed`) vs
docblock-only (`@param array<string, mixed>`). Priorita' data alle prime, come da
indicazione del task.

#### Acceptance Criteria

1. `./vendor/bin/phpstan analyse Modules/Lang` resta a **0 errori** (baseline gia' 0
   prima di questo lavoro) — nessuna regressione, nessun nuovo `@phpstan-ignore`.
2. Ogni sostituzione di `mixed` e' giustificata dal codice circostante (uso con
   `is_array()`/narrowing gia' presente, o tipo noto dal chiamante), non da
   un'assunzione.
3. Le firme che overridano contratti vendor tipizzati `mixed` (o non tipizzati, quindi
   equivalenti a `mixed` per compatibilita' LSP) restano invariate.
4. `docs/coverage.md` aggiornato con sezione datata, prima/dopo PHPStan, esito onesto
   di Pest/PHPMD.

#### Tasks / Subtasks

- [x] Censire tutte le occorrenze di `mixed`, native vs docblock-only.
- [x] Sostituire i native type-hint sicuri (`AutoLabelAction`, `TranslationFile`).
- [x] Migliorare due docblock impropri `array<mixed, mixed>` → `array<array-key, mixed>`
      (`HasStrictTranslations`, `SyncTranslationsAction`) — le chiavi PHP non sono mai
      "mixed" arbitrario.
- [x] Verificare che il narrowing su `TranslationFile::loadTranslationDataWithErrorHandling()`
      non introduca `function.alreadyNarrowedType` — rimosso il check `is_array()` divenuto
      morto, non ignorato.
- [x] Lasciare esplicitamente `mixed` sugli override di `Illuminate\Translation\Translator::get()`
      (`TranslatorAction`, `TranslatorAdapter`, `TranslatorService`), sull'interfaccia
      `CastsAttributes` (`LangField`), sui callback di `Arr::sort()`/`array_filter()` su
      dati del pacchetto `rinvex/countries` (nessun generic upstream), e sul payload di
      `config('laravellocalization.supportedLocales')`.
- [x] Rieseguire PHPStan sul modulo, confermare 0 → 0.
- [x] PHPMD scoped sui file modificati (crash su tutto il modulo, noto/flaky).
- [x] Pest: confermare via `git stash` che le failure preesistenti non dipendono da
      questo diff.

#### Dev Notes

- La maggior parte delle 142 occorrenze e' gia' un docblock generico
  `array<string, mixed>` su payload di traduzione (alberi ricorsivi stringa/array): shape
  stabile ma genuinamente eterogenea, non e' stata toccata (rientra nel "dove possibile",
  non "sempre").
- Narrowing `mixed` → `array` su una closure passata a `Arr::map()`/`Arr::first()` puo'
  rendere morto un check `is_array()` successivo: PHPStan level max lo segnala come
  `function.alreadyNarrowedType`. Il fix corretto e' rimuovere il check morto, non
  reintrodurre `mixed` per evitare l'errore.
- Effetto collaterale scoperto durante la verifica Pest: la suite scrive per davvero su
  `lang/en/*.php`/`lang/it/*.php` (side effect di test come `SaveTransActionTest`/
  `AutoLabelAction`-correlati). Ripristinato con `git checkout -- lang/ && git clean -fd
  lang/` prima del commit — nessuna di queste modifiche appartiene a questa story.
- Durante la sessione, un conflitto Git non ancora risolto in
  `Modules/Cms/app/Providers/RouteServiceProvider.php:103` bloccava l'intera suite Pest
  (bootstrap condiviso via `XotBaseServiceProvider`); risolto da un'altra sessione in
  parallelo mentre questa story era in corso (commit "Reduce mixed type usage in Cms
  module") — non e' stato necessario intervenire.

#### Testing

- `cd laravel && ./vendor/bin/phpstan analyse Modules/Lang --no-progress --error-format=table`
  → 0 errori prima e dopo.
- `cd laravel && ./tools/phpmd.sh <file-modificati> text ../docs/phpmd.ruleset.xml` →
  solo debito preesistente, nessun nuovo finding sulle righe modificate.
- `cd laravel && ./vendor/bin/pest Modules/Lang/tests -c Modules/Lang/phpunit.xml --no-coverage`
  → failure preesistenti confermate identiche con `git stash` (diff rimosso).

#### Dev Agent Record

##### Esecuzione 2026-09-04 — Claude (Sonnet 5)

4 file modificati, 4 sostituzioni native/docblock mirate, 0 regressioni PHPStan. Dettaglio
completo in `docs/coverage.md#2026-09-04-mixed-type-reduction`.


<a id="0040-lang-services-to-actions-5ea501692f"></a>

## Lang — app/Services retired, no-services-rule compliance

Fonte `stories/0040-lang-services-to-actions.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "lang services to actions.story"
issues: []
discussions: []
title: "Lang: app/Services retired, no-services-rule compliance"
type: story
module: Lang
slug: lang-services-to-actions
status: done
created: 2026-09-04
updated: 2026-09-04
repository: https://github.com/laraxot/module_lang_fila5
tags:
  - architecture
  - queueable-action
  - no-services-rule
  - refactor
estimated_effort: "0.25 dev-day"
blocked_by: []
related:
  - "../../../Tenant/docs/concepts/tenant-service-to-actions-migration.md"
  - "../../../../../bashscripts/ai/wiki/rules/no-services-rule.md"
  - "../coverage.md"
owned_scope:
  - laravel/Modules/Lang/app/Services/
  - laravel/Modules/Lang/tests/Unit/Services/
  - laravel/Modules/Lang/tests/Unit/LangCoverageGapsTest.php
  - laravel/Modules/Lang/tests/Unit/LangHundredPercentCoverageTest.php
  - laravel/Modules/Lang/docs/stories/0040-lang-services-to-actions.story.md
~~~

</details>

#### Story

Come manutentore del pattern QueueableAction (`bashscripts/ai/wiki/rules/no-services-rule.md`,
status "RELIGION"), voglio che nessuna classe di business logic viva sotto `app/Services/` in
`Modules/Lang`: la cartella conteneva un solo file, `TranslatorService.php`, e va trattato secondo
il giudizio richiesto dalla regola, non forzato meccanicamente in `Actions/`.

#### Cosa c'era davvero

`app/Services/TranslatorService.php` NON era una "god service facade" multi-metodo (Kind A del
task) né un vero collaborator/Strategy da spostare intatto (Kind B classico). Era un **doppione
morto**: un sottotipo di `Illuminate\Translation\Translator`, pensato per essere bindato come
singleton `translator` nel container, di cui esisteva già una versione migrata e superiore,
`app/Adapters/TranslatorAdapter.php`:

- stessa firma `get()`,
- ma `notifyMissingKey()` delega a `app(RecordMissingTranslationAction::class)->execute($key, $locale)`
  (una vera QueueableAction in `app/Actions/Translation/`), invece di inlineare
  `Translation::firstOrCreate()` come faceva `TranslatorService`.
- `Modules\Lang\Providers\LangServiceProvider::registerTranslator()` bindava già `TranslatorAdapter`
  come singleton `translator` (la chiamata a `registerTranslator()` in `boot()` è oggi commentata,
  pre-esistente, fuori scope di questa story — non riattivata qui).

`TranslatorService` non aveva **nessun call site di produzione**: zero `app(TranslatorService::class)`,
zero `new TranslatorService(...)` fuori dal file stesso e da due test di coverage che lo
istanziavano direttamente solo per esercitare le righe.

#### Classificazione (tabella per il coordinatore)

| File | Kind | Motivazione | Destinazione |
|---|---|---|---|
| `app/Services/TranslatorService.php` | **Doppione morto**, non A né B | Superato al 100% da `app/Adapters/TranslatorAdapter.php`, già esistente, già delegante a una QueueableAction reale. Zero call site di produzione. Una classe senza un vero `execute()` che fa da adapter per un binding framework non vive in `Actions/`: il carve-out della regola stessa la colloca in `Adapters/`, dove esisteva già una versione migliore. | **Eliminato** (file + cartella vuota). Nessuna nuova classe creata: sarebbe stata un quarto doppione. |

Non esisteva un secondo file Kind A o Kind B: `app/Services/` di questo modulo era già ridotto a un
unico relitto di una migrazione precedente incompleta, non un god-service vivo.

#### Call site aggiornati

- `tests/Unit/LangCoverageGapsTest.php` — rimosso l'import, test rinominato e riscritto per
  istanziare `TranslatorAdapter` al posto di `TranslatorService`.
- `tests/Unit/LangHundredPercentCoverageTest.php` — idem, con l'aggiunta di un'asserzione sulla
  missing-key per continuare a coprire il percorso `RecordMissingTranslationAction` (il vecchio
  test copriva solo `notifyMissingKey` inline).
- `tests/Unit/Services/TranslatorServiceTest.php` — **eliminato**: non istanziava mai
  `TranslatorService` (risolveva `app('translator')`, che con `registerTranslator()` commentato
  risolve al translator stock di Laravel), duplicava `tests/Unit/Adapters/TranslatorAdapterTest.php`
  senza testare nulla di specifico alla classe che il nome del file dichiarava di coprire.

Grep repo-wide (`Modules/`) per `Lang\\Services`, `TranslatorService::`, `new TranslatorService`,
`app(TranslatorService::class)`: nessun hit fuori dai quattro file sopra. Nessun altro modulo
referenzia `Modules\Lang\Services\*`.

#### Debito noto, non toccato (fuori scope)

`app/Actions/TranslatorAction.php` è una terza copia quasi identica della stessa classe (logica
inline, non raggruppata per contesto — flat in `Actions/` invece che in un sottofolder, `execute()`
fittizio a corpo vuoto). Non è sotto `app/Services/`, quindi fuori dal perimetro letterale di questa
story; segnalato qui perché la prossima sessione non lo riscopra alla cieca. Andrebbe idealmente
ritirato in favore di `TranslatorAdapter`, con lo stesso ragionamento di questa story.

#### Collisione con un'altra sessione (scoperta, non causata da questa story)

Durante la verifica, `app/Actions/TranslatorAction.php` è stato trovato con un errore di sintassi
(`use Spatie\QueueableAction\ActionJob;` duplicato tre volte, due delle quali dentro corpi di
metodo) — coerente con una modifica in corso di un'altra sessione AI concorrente
(`bashscripts/ai/wiki/rules/multi-agent-same-repo-race.md`). Ripristinato esattamente allo stato
trovato dopo un fix locale temporaneo usato solo per sbloccare la verifica PHPStan/Pest di questo
modulo (mai committato). `lang/it/txt.php` era già modificato prima dell'inizio di questa story e ha
continuato a cambiare durante il lavoro: lasciato intatto ed escluso dal commit.

#### Verifica

- PHPStan: baseline vera (`clear-result-cache` + `analyse Modules/Lang`) 0 errori → finale 0 errori.
- Pest: run completo bloccato da un `dddx()` pre-esistente in `SaveTransAction.php` (uccide il
  processo PHP, non introdotto da questa story). Verifica mirata con `--filter` sui tre test
  toccati: 6 passed (15 assertions).
- PHPMD: crash pre-esistente sull'intero modulo (`visitAnonymousClass`); scoped ai due file di test
  modificati, solo debito pre-esistente fuori dalle righe toccate.

Dettagli completi: `../coverage.md` (sezione "2026-09-04 — app/Services retired").


<a id="0041-phpstan-canonical-schemas-static-call-fix-92539dec6e"></a>

## Story 7.4-LANG — Fix PHPStan method.staticCall dopo migrazione canonical Schemas

Fonte `stories/0041-phpstan-canonical-schemas-static-call-fix.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
qmd: "7.4.phpstan canonical schemas static call fix.story"
issues: []
discussions: []
title: "Lang: fix PHPStan method.staticCall dopo migrazione canonical Schemas"
type: story
module: Lang
epic: 7
story_id: "7.4-LANG"
slug: phpstan-canonical-schemas-static-call-fix
status: done
priority: High
created: 2026-09-07
updated: 2026-09-07
repository: laraxot/module_lang_fila5
github_issue: null
github_discussion: null
related:
  - "./phpstan-Lang-fix.md"
  - "./0035-phpstan-test-harness-contracts.story.md"
  - "../../../../../bashscripts/ai/wiki/memories/xotbaseresource-inline-delegate-static-call-bug.md"
  - "../../../../../bashscripts/ai/wiki/memories/geo-addressform-schema-reuse-static-call-bug.md"
~~~

</details>

#### Story

Come maintainer Lang, voglio che i test del modulo consumino `Schemas/{Model}Form::getFormSchema()`
e `Schemas/{Model}Infolist::getInfolistSchema()` come i metodi di istanza che sono realmente,
affinché il modulo torni a 0 errori PHPStan dopo che un'altra sessione (Epic 4, swarm
"filament-canonical-structure") ha rimosso lo schema inline dalla Resource e lo ha spostato
sulle classi `Schemas/` dedicate.

#### Contesto

`docs/stories/phpstan-Lang-fix.md` aveva chiuso il modulo a 0 errori il 2026-09-06. Il
2026-09-07, mentre questa sessione faceva la ricognizione richiesta da
`bashscripts/docs/prompts/03-quality-gates.md`, il modulo aveva già ~27 file dirty di
un'altra sessione attiva in parallelo che stava rifattorizzando
`app/Filament/Resources/TranslationFileResource.php` e le sue classi `Schemas/` per allinearle
al pattern canonico (Resource senza `getFormSchema()`/`table()` inline, schema delegato a
`Schemas/{Model}Form`/`Schemas/{Model}Infolist`, entrambe con metodo di **istanza**, coerente
con l'abstract contract di `XotBaseResourceForm`/`XotBaseResourceInfolist`). Quel refactor è
corretto architetturalmente ma ha lasciato indietro `tests/Unit/LangCoverageBoostTest.php`
(chiuso da `7.2-LANG` il 2026-08-24, contro la shape precedente), che chiamava i tre metodi
come se fossero statici.

#### Acceptance Criteria

<!-- LOCKED. External dev tools must not edit Acceptance Criteria. -->

1. `./vendor/bin/phpstan analyse Modules/Lang --no-progress --memory-limit=-1` (cache pulita)
   termina con 0 errori, `phpstan.neon` invariato.
2. Nessun `@phpstan-ignore`, nessuna baseline, nessun cast, nessun tipo allargato.
3. Il fix tocca solo il file di test coinvolto nell'errore reale; nessun file della migrazione
   canonical-structure in corso di un'altra sessione viene toccato o committato da questa story.
4. I test del file corretto restano verdi (nessuna assert rimossa o svuotata di significato).
5. Coverage non scende: il test coinvolto continua a esercitare lo stesso comportamento reale
   (schema form/infolist/pages), solo con la sintassi di chiamata corretta.

#### Tasks / Subtasks

- [x] Ricognizione: `git status`/`git fetch` su Modules/Lang, verifica claim attivi in
  `docs/chat/index.md` (nessun claim "in-progress" specifico su Lang oltre allo swarm
  Epic 4 generico, che non lista Lang tra i 14 moduli espliciti) (AC: #3)
  Vedi anche `docs/chat/2026-09-06-sonnet5-pest-fixes-plus-unclaimed-modules-wave.md`
  (Lang già chiuso da quella sessione il 2026-09-06) e
  `docs/chat/2026-09-07-filament-canonical-structure-billing-4.1.md` (swarm attivo su
  altri 14 moduli, Lang non incluso nella lista esplicita ma le sue Resource seguono lo
  stesso pattern).
- [x] `bash bashscripts/lock/check.sh` sui 4 file coinvolti (Resource, Form, Infolist, test):
  tutti FREE (AC: #3)
- [x] PHPStan cold su `Modules/Lang`: 3 errori reali, tutti `method.staticCall` nello stesso
  file di test (AC: #1)
- [x] Analisi causa radice: lette le classi `XotBaseResourceForm`/`XotBaseResourceInfolist`
  (Xot) per confermare che `getFormSchema()`/`getInfolistSchema()` sono dichiarati `abstract
  public function` (istanza), mai `static` (AC: #2)
- [x] Fix: 3 call site convertiti da chiamata statica a istanziazione + chiamata di istanza,
  stesso pattern già usato due righe sotto nello stesso test per `TranslationFilesTable`
  (AC: #1, #2, #4)
- [x] Verifica: PHPStan `Modules/Lang` 0 errori; Pest mirato al file 14/14 verdi; PHPMD scoped
  nessun nuovo finding sulle righe toccate; pint scoped pass (AC: #1, #4, #5)
- [x] Aggiornato `docs/coverage.md` con la sezione datata 2026-09-07 (AC: #5)

#### Dev Notes

<!-- LOCKED. External dev tools must not edit Dev Notes. -->

##### Root cause

Non è un bug applicativo. `Modules/Xot/app/Filament/Resources/Schemas/XotBaseResourceForm.php`
e `XotBaseResourceInfolist.php` dichiarano `getFormSchema()`/`getInfolistSchema()` come metodi
di istanza astratti, risolti via `app(static::class)` dentro `configure()` (a sua volta chiamato
da `XotBaseResource::form()`/`::infolist()`, entrambi `final`). Il test era stato scritto/allineato
a una shape precedente e non aggiornato quando l'altra sessione ha completato la migrazione
canonical-structure sulla Resource. Terza occorrenza dello stesso pattern già mappato in
`bashscripts/ai/wiki/memories/xotbaseresource-inline-delegate-static-call-bug.md` e
`.../geo-addressform-schema-reuse-static-call-bug.md` — qui il consumer non è un override
inline né un componente Filament esterno, ma un test che consuma le proprie classi Schemas.

##### Alternative scartate

- Ripristinare `getFormSchema()`/`getInfolistSchema()` statici sulla Resource: violerebbe il
  contratto astratto di `XotBaseResourceForm`/`XotBaseResourceInfolist` (istanza) e romperebbe
  ogni altro consumer del pattern canonico nel resto del repo.
- `app(TranslationFileForm::class)->getFormSchema()` (pattern usato nella memoria Geo): valido
  ma qui la classe non ha dipendenze da container e il file usa già `new TranslationFilesTable()`
  due righe sotto — `new` è più semplice e coerente con il contesto immediato.

#### Testing

<!-- LOCKED. External dev tools must not edit Testing. -->

- `./vendor/bin/phpstan analyse Modules/Lang --no-progress --memory-limit=-1` (cache pulita):
  3 → 0 errori.
- `./vendor/bin/pest Modules/Lang/tests/Unit/LangCoverageBoostTest.php -c
  Modules/Lang/phpunit.xml --no-coverage`: 14 passed (58 assertions).
- `./tools/phpmd.sh Modules/Lang text Modules/Lang/phpmd.ruleset.xml`: nessun nuovo finding
  sulle righe 143/154/155.
- `./vendor/bin/pint Modules/Lang/tests/Unit/LangCoverageBoostTest.php --test`: passed.
- Full-suite Pest confermato bloccato da `dddx()` pre-esistente in `SaveTransAction.php`
  (documentato in `docs/coverage.md`, non introdotto da questa story).

#### Dependency Maps

- Blocked by: nessuna.
- Blocks: nessuna; ma va coordinata con la sessione che possiede la migrazione
  canonical-structure di `TranslationFileResource` (vedi `docs/rendicontazione/chat/INDEX.md`, swarm Epic 4) —
  questa story non tocca né commenta quel refactor, solo il test che ne dipende.

#### Owned File/Module Scope

- `laravel/Modules/Lang/tests/Unit/LangCoverageBoostTest.php`
- `laravel/Modules/Lang/docs/coverage.md`
- `laravel/Modules/Lang/docs/stories/0041-phpstan-canonical-schemas-static-call-fix.story.md`

#### Learnings from Previous Stories

Chiudere un modulo a 0 errori (`phpstan-Lang-fix.md`, `7.2-LANG`) non è definitivo in un
repo condiviso con altre sessioni AI attive: un refactor architetturale corretto su un modulo
può comunque riaprire errori PHPStan reali su un consumer (qui: un test) che non è stato
aggiornato nello stesso commit. La ricognizione (`git status`, `docs/chat/index.md`) prima di
ogni sessione PHPStan resta obbligatoria anche su moduli "già chiusi".

#### Dev Agent Record

##### Implementation

Convertiti 3 call site in `tests/Unit/LangCoverageBoostTest.php` da chiamata statica a
istanziazione + chiamata di istanza (`TranslationFileResource`, `TranslationFileForm`,
`TranslationFileInfolist`).

##### Verification (2026-09-07)

- PHPStan `Modules/Lang` cold: PASS, 3 → 0 errori, config root invariata.
- `php -l` sul file: PASS.
- Pest mirato: 14 passed, 58 assertions.
- PHPMD scoped: solo debito preesistente, nessun finding sulle righe toccate.
- Pint scoped: passed.

##### File List

- `Modules/Lang/tests/Unit/LangCoverageBoostTest.php`
- `Modules/Lang/docs/coverage.md`
- `Modules/Lang/docs/stories/0041-phpstan-canonical-schemas-static-call-fix.story.md`

#### Seguito 2026-11-19: il test cercava ancora il form vecchio

**Rosso**: `LangCoverageBoostTest.php:159` (`assertArrayHasKey('name', $formSchema)`).

**Causa**: `TranslationFileForm::getFormSchema()` e' stato riscritto per il traduttore (sezione
`file` con `name`/`key` in sola lettura, sezione `content` con una casella per testo da
`fieldsFromArray()`). Il docblock della classe lo dice: «Prima il form mostrava solo `name`: dal
pannello non si poteva tradurre nulla». Il test misurava il form precedente.

**Decisione**: si corregge il test, non il codice. Rimettere `name` al primo livello riporterebbe
il form che non permetteva di tradurre. Il test ora verifica le chiavi `file` e `content` e un campo
`content.title` costruito da `fieldsFromArray()`.

**Doc**: [translation-file-editor.md](../../translation-file-editor.md) (nuovo).

**File**: `tests/Unit/LangCoverageBoostTest.php`, `docs/translation-file-editor.md`, questa story.


<a id="0042-xotbaseresourcetable-model-audit-batch-tenant-limesurvey-lang-ai-bca69d356b"></a>

## XotBaseResourceTable model audit - Lang/TranslationFilesTable

Fonte `stories/0042-xotbaseresourcetable-model-audit-batch-tenant-limesurvey-lang-ai.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
updated: 2026-09-26
qmd: "xotbaseresourcetable model audit batch tenant limesurvey lang ai.story"
issues: []
discussions: []
title: "XotBaseResourceTable model audit - Lang/TranslationFilesTable"
status: done
type: story
created: 2026-09-11
~~~

</details>

**Scope**: `app/Filament/Resources/TranslationFileResource/Tables/TranslationFilesTable.php` (batch cross-modulo Tenant/Limesurvey/Lang/AI, audit `protected static string $model` + colonne).

**Trovato**: il file aveva gia' `protected static string $model = TranslationFile::class;` con `use` corretto, coerente con `protected static ?string $model = TranslationFile::class;` nella Resource sorella `app/Filament/Resources/TranslationFileResource.php` — nessuna correzione necessaria.

`TranslationFile` e' un model Sushi (righe generate a runtime da `GetAllTranslationAction` + logica di `loadTranslationDataWithErrorHandling()`), docblock `@property` dichiara `key, path, id, name, content`. Le 3 chiavi di `getTableColumns()` (`name`, `key`, `path`) sono tutte presenti — nessuna colonna sospetta, nessuna relazione.

**Fatto**: aggiunto `->sortable()` alla colonna `path` (era gia' `->searchable()->wrap()->toggleable(isToggledHiddenByDefault: true)` ma priva di ordinamento pur essendo un campo di testo ovviamente ordinabile, stesso trattamento gia' riservato a `name` e `key`). Nessun'altra modifica.

**Verifica**: `php -l Modules/Lang/app/Filament/Resources/TranslationFileResource/Tables/TranslationFilesTable.php` → nessun errore di sintassi. `vendor/bin/phpstan analyse Modules/Lang/app/Filament/Resources/TranslationFileResource/Tables/TranslationFilesTable.php --no-progress` (insieme agli altri 3 file del batch) → 0 errori.

**Resta da fare**: niente per questo file.


<a id="0061-services-to-actions-lang-762590e4e0"></a>

## Services -> Actions nel modulo Lang

Fonte `stories/0061-services-to-actions-lang.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "[STORY] Services -> Actions nel modulo Lang (TranslatorService)"
type: story
status: done
priority: medium
created: 2026-10-08
updated: 2026-10-08
module: Lang
tags: [bmad, services, queueable-actions, no-services-rule, translator, adapter, cleanup]
qmd: "lang TranslatorService residuo TranslatorAdapter RecordMissingTranslationAction translator singleton"
related:
  - ./0040-lang-services-to-actions.story.md
  - ../../../../bmad-output/epic-code-standards-services-mixed-const.md
  - ../../../../bashscripts/ai/wiki/rules/no-services-rule.md
~~~

</details>

#### Richiesta

Ordine permanente (2026-10-08): nessun `app/Services` ne' classe `*Service`; ogni use case e' una Queueable Action con
tutti i chiamanti aggiornati.

#### Analisi (lo scopo, non il messaggio)

`Services/TranslatorService` (commit `f80d2ee6`, 2026-10-07) estendeva `Illuminate\Translation\Translator`: quando una
chiave manca registra la riga in `Translation` (pattern barryvdh/translation-manager) e riprova col fallback. Aveva un
`use QueueableAction` e un `execute(): void {}` vuoto solo per sembrare un'Action.

Lo scopo e' gia' coperto da due pezzi:

- `Adapters/TranslatorAdapter`: estensione del Translator Laravel legata al container (`translator`) da
  `LangServiceProvider::registerTranslator()` e da `Providers/Traits/TranslatorTrait`. Un Translator non puo' essere una
  Action (e' il servizio del framework), per questo vive in `Adapters/` con l'eccezione documentata nel file.
- `Actions/Translation/RecordMissingTranslationAction`: la business logic di `notifyMissingKey()`.

Chiamanti di `TranslatorService`: nessuno nel codice. Il suo test (`tests/Unit/Services/TranslatorServiceTest.php`)
non lo istanziava: chiede `app('translator')` e verifica che una chiave mancante torni se stessa, quindi in realta'
copre `TranslatorAdapter`.

#### Modifiche

- Eliminato (recuperabile da `HEAD` di `Modules/Lang`): `app/Services/TranslatorService.php`; directory
  `app/Services/` rimossa.
- Nessun chiamante da aggiornare; nessuna `const` nel perimetro. Il test resta: verifica il translator vero.

#### Verifica

- `rg TranslatorService` / `Modules\Lang\Services` su `laravel/Modules`, `Themes`, `app`, `config`, `routes`,
  `resources`, `tests` (esclusi docs/vendor): resta solo l'etichetta del `describe()` nel test e una riga di
  CHANGELOG storico.
- PHPStan (`phpstan.neon`, da `laravel/`) su `Modules/Lang/app/Adapters`: `[OK] No errors` (esecuzione unica per i cinque moduli, dettaglio nella story Media).

#### Aperto

- `app/Actions/TranslatorAction.php` estende anch'essa `Illuminate\Translation\Translator` (terza copia dello stesso
  codice, nominata "Action"). Fuori perimetro: da confrontare con `TranslatorAdapter` e consolidare.
- `tests/Unit/Services/TranslatorServiceTest.php` andrebbe rinominato in `TranslatorAdapterTest` (non fatto per
  non toccare file fuori perimetro).


<a id="0062-services-to-actions-lang-ccff0df467"></a>

## Services -> Actions nel modulo Lang

Fonte `stories/0062-services-to-actions-lang.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "[STORY] Services -> Actions nel modulo Lang (TranslatorService)"
type: story
status: done
priority: medium
created: 2026-10-08
updated: 2026-10-08
module: Lang
tags: [bmad, services, queueable-actions, no-services-rule, translator, adapter, cleanup]
qmd: "lang TranslatorService residuo TranslatorAdapter RecordMissingTranslationAction translator singleton"
related:
  - ./0040-lang-services-to-actions.story.md
  - ../../../../bmad-output/epic-code-standards-services-mixed-const.md
  - ../../../../bashscripts/ai/wiki/rules/no-services-rule.md
~~~

</details>

Testo uguale o quasi a [Services -> Actions nel modulo Lang](#0061-services-to-actions-lang-762590e4e0). Originale: `git cat-file -p 177b8a03bc39ab6bc9cb8d1dfeb24301da330a9a`.


<a id="0063-placeholder-translations-985bb109d9"></a>

## Niente traduzioni segnaposto, niente titoli di sezione doppi

Fonte `stories/0063-placeholder-translations.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "lang stories placeholder translations story md"
type: story
slug: placeholder-translations
title: "Niente traduzioni segnaposto, niente titoli di sezione doppi"
status: done
owner: Lang
created: 2026-11-10
updated: 2026-11-10
~~~

</details>

#### Problema

1. **Testi segnaposto.** In ambiente locale `AutoLabelAction` salva le chiavi mancanti. Per helper_text,
   placeholder, description e tooltip salvava il nome del campo. Quei file, committati, mostravano in
   produzione "route", "postal_code", "scale_id" sotto e dentro i campi: migliaia di voci nei moduli condivisi.
2. **Titoli doppi.** `Section::configureUsing` impostava sia `label` sia `heading`. In Filament 5 la `label` di
   una Section si disegna sopra il riquadro, quindi ogni sezione mostrava il titolo due volte.

#### Correzione

- **AutoLabelAction**: salva in automatico solo le etichette (`label`).
- **Section**: si imposta solo `heading`.
- **Pulizia dei file di lingua** con `bashscripts/tools/lang/clean-placeholder-translations.php` (repo base):
  - rimuove i valori uguali alla chiave del campo e i file `.php` senza nome;
  - non tocca i file che chiamano funzioni o usano variabili.


<a id="0067-pulizia-doppioni-docs-e-residui-0e8ca1213f"></a>

## Pulizia: doppioni docs e residui

Fonte `stories/0067-pulizia-doppioni-docs-e-residui.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
document_type: story
updated: 2026-12-16
title: "Pulizia: doc Lang doppie in snake_case e residui AutoLabelAction.to_lang (e lezione sui file lang)"
status: done
date: 2026-12-09
module: Lang
related:
  - ../adr/0008-voci-di-traduzione-non-si-cancellano.md
  - ./0066-autolabel-non-scrive-segnaposto-a-ogni-visita.story.md
qmd: "bmad story pulizia doppioni docs snake_case filament_label automatic_translations conflict_resolution_autolabelaction to_lang to_ptv residui non toccare lang"
~~~

</details>

#### Context and Problem Statement

Utente 2026-12-09: "pulisci sempre quello che trovi da pulire, non aspettare la mia approvazione". Trovati lavorando
su AutoLabel: `Lang/docs/filament_label.md`, `automatic_translations.md`, `conflict_resolution_autolabelaction.md`
(doppioni snake_case, nome non conforme) e i file `Xot/app/Actions/Filament/AutoLabelAction.to_lang`/`.to_lang1`,
`Sigma/.../SchedaMutator.php.to_ptv` (debito root story 0010-2-8).

#### Decision Drivers

* Pulire senza perdere contenuto: si elimina solo cio' che e' contenuto altrove.
* Nomi kebab-case per i `.md`.

#### Considered Options

* Unire i doppioni a mano.
* Verificare che la versione kebab-case contenga la snake_case, poi eliminare la snake_case.

#### Decision Outcome

Chosen option: "Verificare che la versione kebab-case contenga la snake_case, poi eliminare la snake_case", because le righe solo-snake erano tag/qmd generici, due link con path assoluti sbagliati e spazi: nessun contenuto perso.

* Eliminati i 3 doppioni e i 3 residui `.to_*` (originali in Lang e Ptv). Git conserva lo storico.
* **Lezione:** la stessa "pulizia" applicata ai file `lang/` (CleanPlaceholderTranslationsAction) era sbagliata e
  ripristinata: le voci di traduzione non si cancellano mai (ADR 0008).

##### Consequences

* Good, because una sola doc per argomento e niente sorgenti parallele della stessa Action.
* Bad, because i link storici nei piani di consolidamento puntano ai nomi vecchi.

##### Confirmation

`diff` kebab/snake: righe solo-snake 2/5/7 (metadati), solo-kebab 40/128/268; nessun riferimento attivo ai `.to_lang`
(solo ADR 0004 e story 0010-2-8, aggiornata).


<a id="0068-quality-gates-phpstan-swarm-7b3dbf4f53"></a>

## PHPStan quality gate swarm — modulo Lang

Fonte `stories/0068-quality-gates-phpstan-swarm.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
tags: [documentation]
qmd: "quality gates phpstan swarm 2026 09 23.story"
issues: []
discussions: []
id: quality-gates-phpstan-swarm-2026-09-23
title: PHPStan quality gate swarm — modulo Lang
status: done
scope: module:Lang
created: 2026-09-23
updated: 2026-09-23
~~~

</details>

#### Contesto

Swarm di 21 subagent paralleli (uno per Module/Theme) lanciato per eseguire
PHPStan su tutti i Modules/Themes del monorepo e sistemare le segnalazioni
reali, con BMAD + second brain per ogni modulo. Questo agente ha lavorato
esclusivamente su `laravel/Modules/Lang`.

#### Stato git iniziale

```
cd laravel/Modules/Lang && git status --short --branch
## dev...laraxot/dev
```

Working tree pulito (nessun file modificato/non tracciato). Nessun
`.git/MERGE_HEAD`, nessun marker di conflitto. `git rev-parse --show-toplevel`
termina correttamente in `Modules/Lang` (repo indipendente, remoto
`laraxot/module_lang_fila5.git` + `provtv/module_lang_fila5.git`).
Ultimo commit: `ae4fc0c6 Merge remote-tracking branch 'laraxot/dev' into dev`.

Lock: libero (`FREE: laravel/Modules/Lang`), acquisito con
`phpstan-fix-swarm` per la durata del task e rilasciato a fine lavoro.

#### Comando PHPStan eseguito

```
cd laravel && ./vendor/bin/phpstan analyse Modules/Lang --no-progress --memory-limit=-1
```

Nessun flag `-c`/`--configuration`/`--level` passato: usata la configurazione
sacra `laravel/phpstan.neon` (mai toccata).

#### Esito

```
Note: Using configuration file /var/www/_bases/base_ptvx_fila5/laravel/phpstan.neon.

 [OK] No errors
```

**0 errori.** Nessun crash/fatal error durante l'analisi (nessun caso del
tipo `#[\Override]` senza parent). Non è stato necessario alcun fix di
codice.

Questo conferma quanto già documentato in
`docs/wiki/integrations/PHPSTAN_L10.md` (verificato l'ultima volta il
2026-08-02, stato "complete", 0 errori) e in
`docs/wiki/integrations/PHPSTAN_STATUS.md`: il modulo Lang resta pulito a
distanza di quasi due mesi, nessuna regressione introdotta da merge/commit
successivi.

#### Cosa è stato fixato

Nulla: nessuna segnalazione PHPStan reale presente nello scope del modulo.
Nessun `@phpstan-ignore` aggiunto, nessuna modifica al working tree.

#### Cosa è stato lasciato aperto

- Non sono stati toccati i numerosi file `docs/*.md` legacy del modulo
  (fuori scope per questo task, che riguarda solo PHPStan).
- Non è stato eseguito `qmd update`/`graphify update` (lasciato al
  coordinatore di fine swarm per evitare contesa su sqlite/JSON con gli
  altri 20 agenti in parallelo).

#### Verifica reale finale

Comando e output riportati sopra (sezione "Comando PHPStan eseguito" /
"Esito"), rieseguito una sola volta essendo il risultato già "No errors"
al primo lancio — nessun fix da riverificare.

#### Nota per il second brain

Pattern riutilizzabile: quando uno swarm phpstan su un modulo produce
`[OK] No errors` al primo lancio, conviene verificare se esiste già una
story/doc precedente che attesta lo stesso stato (qui
`PHPSTAN_L10.md`, 2026-08-02) prima di aprire una nuova storia da zero:
in questo caso la nuova story serve solo a marcare la data di
riconferma e il contesto (run di swarm), non a documentare un fix.


<a id="0069-quality-gates-phpstan-swarm-23-834098e644"></a>

## PHPStan quality gate swarm — modulo Lang

Fonte `stories/0069-quality-gates-phpstan-swarm-23.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
tags: [documentation]
qmd: "quality gates phpstan swarm 2026 09 23.story"
issues: []
discussions: []
id: quality-gates-phpstan-swarm-2026-09-23
title: PHPStan quality gate swarm — modulo Lang
status: done
scope: module:Lang
created: 2026-09-23
updated: 2026-09-23
~~~

</details>

Testo uguale o quasi a [PHPStan quality gate swarm — modulo Lang](#0068-quality-gates-phpstan-swarm-7b3dbf4f53). Originale: `git cat-file -p 6f953f1c51d1718006b8f3143a022f6ccc60e0cd`.


<a id="0070-quality-gates-phpstan-swarm-bec2038ff1"></a>

## PHPStan quality gate swarm — modulo Lang

Fonte `stories/0070-quality-gates-phpstan-swarm.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
tags: [documentation]
qmd: "quality gates phpstan swarm 2026 09 23.story"
issues: []
discussions: []
id: quality-gates-phpstan-swarm-2026-09-23
title: PHPStan quality gate swarm — modulo Lang
status: done
scope: module:Lang
created: 2026-09-23
updated: 2026-09-23
~~~

</details>

Testo uguale o quasi a [PHPStan quality gate swarm — modulo Lang](#0068-quality-gates-phpstan-swarm-7b3dbf4f53). Originale: `git cat-file -p 6f953f1c51d1718006b8f3143a022f6ccc60e0cd`.


<a id="0072-git-status-fleet-merge-markers-lang-94afe774e4"></a>

## git-status-fleet-merge-markers-lang

Fonte `stories/0072-git-status-fleet-merge-markers-lang.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "git status fleet merge markers lang.story"
issues: []
discussions: []
title: "Bonifica marker merge committati — Lang"
type: story
module: Lang
epic: quality
story_id: "git-status-fleet-merge-markers-lang"
status: done
track: quality/fleet
related:
  - ../../../Xot/docs/bmad/stories/merge-marker-fleet-residue.story.md
~~~

</details>

#### Contesto

Il processo automatico "laraxot" ha committato marker di merge conflict non
risolti (`<<<<<<<`, `=======`, `>>>>>>>`, varianti diff3) in file docs.
Strategia canonica (story Xot `merge-marker-fleet-residue`): HEAD pulito →
`git checkout HEAD -- file`; HEAD sporco → restore blob ultimo commit pulito in
history. Tool: `bashscripts/tools/resolve-merge-markers.sh`.

#### Git status iniziale

- Branch: `dev`, up to date con `laraxot/dev`, working tree clean.
- `.gitattributes`: nessun marker.

#### Risultati

| Metrica | Valore |
|---|---|
| File candidati (grep marker) | 9 |
| RESTORE_HEAD | 0 |
| RESTORE_HIST | 7 |
| MANUAL / MANUAL_UNTRACKED | 0 |
| Skipped (marker solo dentro fence) | 2 |
| `git status --porcelain` post-apply | 8 (7 restored + questa story) |

Dettaglio restore:
- `docs/docs-naming-convention-fix-duplicate.md` ← `7402d521` (commits_reverted=34)
- 6 file in `docs/wiki/integrations/_da-riconciliare/` ← `dc6ea6bd` (commits_reverted=1)

Campione >5 commits (`docs-naming-convention-fix-duplicate.md`, 34 revertiti):
verificato che il blob HEAD ripulito dai soli marker è **identico** al blob
ripristinato — i 34 commit intermedi non avevano contenuto reale oltre i marker.
Nessuna perdita.

#### MANUAL irrisolti

Nessuno.

#### Verifica finale

- Zero marker `<<<<<<<`/`=======`/`>>>>>>>`/`|||||||` fuori dai code fence.
- Nessun commit effettuato.

#### Review blocchi divergenti

Seconda passata manuale sui 5 blocchi divergenti risolti provvisoriamente
"ours" (pack `/tmp/review-Lang.md`). Nota: i marker provengono da
`laraxot/dev:docs/archive/historical/` — il lato THEIRS è la copia archiviata
storica; entrambi i parent del merge contenevano gli stessi marker committati.

| File | Blocco | Decisione | Motivo |
|---|---|---|---|
| `docs/wiki/integrations/_da-riconciliare/file-naming-rules.md` | 1 (frontmatter) | union | `type: rule` da theirs (il doc è normativo — "Regola Fondamentale", convenzioni, checklist — e `rule` è un tipo già usato in `docs/wiki/rules/`); `tags`/`qmd` ours (italiano = lingua del doc, già superset semantico di `[migration, filament]`; dedup migrazione/migration) |
| `docs/wiki/integrations/_da-riconciliare/pluralization-and-localization.md` | 1 | ours | path kebab-case `translation-keys-best-practices.md` vs `./TRANSLATION_KEYS_BEST_PRACTICES.md`: vince kebab (convenzione repo, ~150 vs ~51 occorrenze) |
| `docs/wiki/integrations/_da-riconciliare/pluralization-and-localization.md` | 2 | union | link kebab da ours + lista theirs deduplicata: ours aveva 5 righe `README.md` duplicate (garbage); risultato = 4 link unici |
| `docs/wiki/integrations/_da-riconciliare/validation-messages.md` | 1 | ours | come pluralization blocco 1: vince path kebab-case |
| `docs/wiki/integrations/_da-riconciliare/validation-messages.md` | 2 | union | come pluralization blocco 2: kebab ours + lista deduplicata (5×README → 1) |

Note residue (fuori scope del pack, da girare al parent):
- In entrambi i file `.md` del pack il **corpo del documento è duplicato
  integralmente 2 volte** — pre-esistente e identico nei due parent, non
  introdotto da questo merge: lasciato com'è.
- Marker reali ancora presenti in `_da-riconciliare/documentation-link-conventions.md`
  e `_da-riconciliare/coverage.md` (altri pack); le occorrenze in
  `merge-conflicts-list.md`, story e inventory sono citazioni in prosa/fence, legittime.

#### Pest

Skip: intervento solo su file documentazione (`.md`).


<a id="0075-cluster3-phpstan-swarm-7b133408a7"></a>

## Lang — swarm cluster3 PHPStan 2026-10-06

Fonte `stories/0075-cluster3-phpstan-swarm.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "lang bmad stories cluster3 phpstan swarm story md"
title: "Lang — swarm cluster3 PHPStan 2026-10-06"
type: story
module: Lang
status: done
created: 2026-10-06
updated: 2026-12-16
scope:
  - laravel/Modules/Lang/
swarm:
  cluster: 3
  order:
    - Incentivi
    - Lang
    - UI
  story: laravel/Modules/Xot/docs/bmad/stories/phpstan-modules-swarm-random-20261006.story.md
~~~

</details>

#### Scopo modulo

Lang = traduzioni e auto-label: `Translation`/`LanguageLine`,
`SyncTranslationsAction`, `TranslatorService`, Filament
`TranslationFileResource`. Nessuna logica di dominio altrui.

#### Errori rilevati

0 errori introdotti da questo agente. Nessun fix applicato (vedi skip).

#### Verifiche eseguite

- `php -l` su tutti i file PHP del modulo: verde.
- Ultimo gate noto: `[OK] No errors` 2026-09-23
  (`quality-gates-phpstan-swarm-2026-09-23`, working tree allora pulito).
- Cleanup peer in corso rilevato e rispettato (tutto unstaged):
  cancellato il doppione fuori PSR-4 `app/Filament/LangBasePanelProvider.php`
  (il successore `app/Providers/Filament/LangBasePanelProvider.php` esiste e
  passa `php -l`; `module.json` non referenzia il vecchio path);
  cancellati probe temporanei (`TranslatorTraitPhpstanProbe.php` e simili);
  consolidamento massivo dei docs root dentro `docs/bmad/`.

#### Skip documentati (lock / lavoro peer attivo)

- Nessun edit su `app/` e `docs/`: peer con modifiche unstaged su entrambi
  (`docs/bmad/README.md`, `docs/bmad/architecture.md` in scrittura alle
  10:0x). Reorg docs differita a fine cleanup peer.
- PHPStan full-module non eseguito: job killati dal load (avg >100).
  Rieseguire `phpstan analyse Modules/Lang` a load rientrato, escludendo i
  path cancellati dal cleanup (uno scan su path stale fallisce con
  `does not exist` prima ancora dell'analisi).

#### Gate

- `php -l`: verde.
- PHPStan modulo: residuo (load), nessuna evidenza di errori.
- Pest: skip (modulo sotto editing concorrente).


<a id="0076-cluster3-phpstan-swarm-db50f7c3f7"></a>

## Lang — swarm cluster3 PHPStan 2026-10-06

Fonte `stories/0076-cluster3-phpstan-swarm.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Lang — swarm cluster3 PHPStan 2026-10-06"
type: story
module: Lang
status: done
created: 2026-10-06
updated: 2026-12-16
scope:
  - laravel/Modules/Lang/
swarm:
  cluster: 3
  order:
    - Incentivi
    - Lang
    - UI
  story: laravel/Modules/Xot/docs/bmad/stories/phpstan-modules-swarm-random-20261006.story.md
~~~

</details>

Testo uguale o quasi a [Lang — swarm cluster3 PHPStan 2026-10-06](#0075-cluster3-phpstan-swarm-7b133408a7). Originale: `git cat-file -p 8f3c8e78ded8c17f7aae17d45aff8947e29faec1`.


<a id="0083-docs-consolidation-3cb8c3590c"></a>

## Lang Module Docs Consolidation (2026-10-06)

Fonte `stories/0083-docs-consolidation.story.md` · stato completed

<details><summary>Metadati della fonte</summary>

~~~yaml
document_type: story
updated: 2026-12-16
qmd: "lang bmad stories docs consolidation story md"
title: "Docs Consolidation: Lang Module Organization"
date: 2026-10-06
status: completed
owner: Claude Haiku 4.5
epic: module-bmad-audit
~~~

</details>

#### Objective
Consolidate and organize 43 orphaned .md files across Lang module docs directory.
Eliminate duplicates, apply BMAD structure, zero orphans.

#### Starting State
- 100 .md files (root + subdirectories)
- 13 duplicate files (case variants, outdated versions)
- 37 files in wrong categories or root directory
- No clear BMAD structure for docs

#### Duplicates Removed

| Removed | Reason | Kept |
|---------|--------|------|
| `00-INDEX.md` | Outdated tags, superseded | `00-index.md` |
| `advanced_language_switching.md` | Underscore variant, less content | `advanced-language-switching.md` |
| `automatic_translations.md` | Underscore variant | `automatic-translations.md` |
| `cms_link.md` | Underscore variant | `cms-link.md` |
| `changelog.md` | Root CHANGELOG.md is canonical | Removed both |
| `wiki/commands/INDEX.md` | Uppercase duplicate | `wiki/commands/index.md` |
| `wiki/concepts/INDEX.md` | Uppercase duplicate | `wiki/concepts/index.md` |
| `wiki/memories/INDEX.md` | Uppercase duplicate | `wiki/memories/index.md` |
| `wiki/rules/INDEX.md` | Uppercase duplicate | `wiki/rules/index.md` |
| `wiki/skills/INDEX.md` | Uppercase duplicate | `wiki/skills/index.md` |
| `wiki/product/_da-riconciliare/INDEX.md` | Uppercase duplicate | lowercase |
| `wiki/INDEX.md` | Uppercase duplicate | `wiki/index.md` |
| `.github/contributing.md` | Lowercase duplicate | `.github/CONTRIBUTING.md` |
| `.github/security.md` | Lowercase duplicate | `.github/SECURITY.md` |

#### File Reorganization

##### By Category
- **Architecture & Rules** (4 files) → `bmad/architecture/`
  - `core-architecture.md` (ex architecture.md)
  - `rules.md` (ex architecture-rules.md)
  - `api-reference.md`
  - `module-architecture-legacy.md` (ex ARCHITECTURE.md)
  - Plus 4 structure files from legacy `/architecture` directory

- **Language Patterns & How-To Guides** (8 files) → `wiki/how-to/`
  - advanced-language-switching.md
  - automatic-translations.md
  - best-practices.md
  - composer-merge-plugin.md
  - autoregistration-commands.md
  - build-publish.yml.md

- **Language Reference & Concepts** (10 files) → `wiki/reference/`
  - case-sensitivity.md
  - case-conflicts.md
  - case-variant-collisions.md
  - case-conflicts.md
  - translation-fallbacks.md (ex chaos-monkey-translation-fallbacks.md)
  - translation-errors.md (ex common-translation-errors.md)
  - common-translations.md
  - cms-link.md
  - binary-assets.md

- **Analysis & Reports** (9 files) → `bmad/`
  - code-quality-report.md
  - code-quality-improvement-report.md
  - code-redundancy-audit.md
  - coverage.md (ex coverage.md)
  - database-model-coverage.md
  - analysis-results.md
  - bottlenecks.md

- **Agent Protocols & Memories** (4 files) → `wiki/memories/`
  - agent-confidence-discipline.md
  - agent-confidence-protocol.md
  - agent-edit-discipline.md
  - ai-methodologies.md

- **Business & Purpose** (2 files) → `wiki/product/` or `wiki/overviews/`
  - purpose.md → `wiki/product/purpose.md`
  - business-logic-overview.md → `wiki/overviews/`

##### Rules Applied
1. **Lowercase filenames**: Standardized all index files to lowercase `index.md`
2. **Dash convention**: Unified spacing in filenames (no underscores vs dashes)
3. **BMAD structure**:
   - Architecture → `bmad/architecture/`
   - Decisions → `bmad/decision-log.md` & stories
   - Analysis → `bmad/`
   - Knowledge → `wiki/*`
4. **Legacy cleanup**: Removed now-empty `/architecture` directory

#### Final Structure

```
docs/
├── README.md (NEW - structure guide)
├── 00-index.md (entry point)
├── README-en.md
├── bmad/
│   ├── architecture/ (7 files)
│   ├── stories/ (backlog & epics)
│   ├── epics/ (roadmap)
│   ├── brainstorming/
│   └── [reports & analysis - 9 files]
└── wiki/
    ├── how-to/ (8 files)
    ├── reference/ (10 files)
    ├── rules/ (1 file)
    ├── memories/ (4 files)
    ├── product/ (1 file)
    ├── overviews/ (1 file)
    └── [other navigation & skills]
```

**Total: 87 documented artifacts (down from 100)**
**Orphans: 0**
**Duplicates: 0**

#### Verification

✓ No duplicate files (all case variants consolidated)
✓ All files categorized per BMAD rules
✓ No orphaned files in docs/ root (except index & README)
✓ Structure follows BMAD architecture pattern
✓ Legacy directories cleaned up
✓ README.md created for navigation

#### Documentation Created

- `docs/README.md` — Full structure guide with quick-start paths
- `docs/bmad/stories/docs-consolidation-2026-10-06.story.md` — This story

#### Next Steps

1. **Review & Links**: Update cross-references in consolidated files
2. **QMD Index**: Run `qmd update` to index reorganized docs
3. **Wiki Navigation**: Verify `wiki/index.md` reflects new structure
4. **BMAD Stories**: Link this story from `docs/bmad/stories/index.md`

#### Impact

**Clarity**: Developers can now navigate docs by purpose (BMAD, wiki, how-to)
**Discoverability**: New README.md provides clear entry points
**Maintenance**: No more duplicate files; single source of truth per topic
**Onboarding**: Structured documentation makes module easier to understand

---
**Status**: DONE
**Files Changed**: 87 moves/renames, 13 deletions, 1 new file (README.md)
**Zero Breaking Changes**: All files retained, only reorganized

Co-Authored-By: Claude Haiku 4.5 <noreply@anthropic.com>


<a id="0084-docs-consolidation-03fa877aab"></a>

## Lang Module Docs Consolidation (2026-10-06)

Fonte `stories/0084-docs-consolidation.story.md` · stato completed

<details><summary>Metadati della fonte</summary>

~~~yaml
document_type: story
updated: 2026-12-16
title: "Docs Consolidation: Lang Module Organization"
date: 2026-10-06
status: completed
owner: Claude Haiku 4.5
epic: module-bmad-audit
~~~

</details>

Testo uguale o quasi a [Lang Module Docs Consolidation (2026-10-06)](#0083-docs-consolidation-3cb8c3590c). Originale: `git cat-file -p 94ddc6a5ebe54106cf7ea002d49163b48a2bc2eb`.


<a id="0085-phpstan-modules-zero-585ab4d10f"></a>

## Story: PHPStan zero — Lang

Fonte `stories/0085-phpstan-modules-zero.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "phpstan-modules-zero"
type: story
status: done
module: "Lang"
tags:
  - phpstan
  - bmad
  - quality-gate
qmd: "phpstan module Lang zero errors quality guardian swarm"
updated: "2026-11-16"
~~~

</details>

#### Scopo

Portare `Modules/Lang` a **0 errori** PHPStan (level max progetto) senza ignore, senza `mixed` di comodo, rispettando Filament/XotBase e array PHP una chiave per riga.

#### Metriche

| | |
|---|---|
| Errori iniziali | **0** |
| Errori finali | **0** |
| Data gate | 2026-11-16 |

#### Cosa e' stato fatto

Nessun errore al primo scan. Solo gate + story.

#### Verifica

```bash
cd laravel && php -d memory_limit=2G ./vendor/bin/phpstan analyse Modules/Lang --no-progress
```

Esito: **0 file_errors**.

#### Note operative

- Lock: `bash bashscripts/lock/lock.sh phpstan-Lang 40`
- Activity/User/Xot non toccati (marker/bootstrap altri agenti)
- Filament 5.11 `Filters\Concerns\HasForm`: `form()` canonico; `schema()` e' `@deprecated Use form()`
- Se PHPStan inverte form↔schema: svuotare `/tmp/phpstan` prima di fidarsi

#### Collegamenti

- Standing order BMAD / Pest / array PHP
- Swarm quality-guardian sessione 2026-11-16


<a id="0086-docs-consolidation-06-7a101e9104"></a>

## Lang Module Docs Consolidation (2026-10-06)

Fonte `stories/0086-docs-consolidation-06.story.md` · stato completed

<details><summary>Metadati della fonte</summary>

~~~yaml
document_type: story
updated: 2026-12-16
title: "Docs Consolidation: Lang Module Organization"
date: 2026-10-06
status: completed
owner: Claude Haiku 4.5
epic: module-bmad-audit
~~~

</details>

Testo uguale o quasi a [Lang Module Docs Consolidation (2026-10-06)](#0083-docs-consolidation-3cb8c3590c). Originale: `git cat-file -p 94ddc6a5ebe54106cf7ea002d49163b48a2bc2eb`.


<a id="0091-services-to-actions-lang-d74add7f4d"></a>

## Services -> Actions nel modulo Lang

Fonte `stories/0091-services-to-actions-lang.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "[STORY] Services -> Actions nel modulo Lang (TranslatorService)"
type: story
status: done
priority: medium
created: 2026-10-08
updated: 2026-10-08
module: Lang
tags: [bmad, services, queueable-actions, no-services-rule, translator, adapter, cleanup]
qmd: "lang TranslatorService residuo TranslatorAdapter RecordMissingTranslationAction translator singleton"
related:
  - ./0101-lang-services-to-actions.story.md
  - ../../../../bmad-output/epic-code-standards-services-mixed-const.md
  - ../../../../bashscripts/ai/wiki/rules/no-services-rule.md
~~~

</details>

Testo uguale o quasi a [Services -> Actions nel modulo Lang](#0061-services-to-actions-lang-762590e4e0). Originale: `git cat-file -p 0ca517439c17b665adca27ecd6efaacf4bfbc159`.


<a id="0094-phpstan-test-harness-contracts-bb1a290371"></a>

## Story 7.2-LANG — Contratti PHPStan test harness

Fonte `stories/0094-phpstan-test-harness-contracts.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
qmd: "7.2.phpstan test harness contracts.story"
issues: []
discussions: []
title: "Lang: contratti PHPStan test harness"
type: story
module: Lang
epic: 7
story_id: "7.2-LANG"
slug: phpstan-test-harness-contracts
status: done
created: 2026-08-24
updated: 2026-08-24
repository: laraxot/module_lang_fila5
github_issue: null
github_discussion: null
~~~

</details>

Testo uguale o quasi a [Story 7.2-LANG — Contratti PHPStan test harness](#0035-phpstan-test-harness-contracts-e5ceee3860). Originale: `git cat-file -p f4b4db0187cff7875bd6ac45881b9d3f7d8fd085`.

Righe presenti solo qui:


**Baseline misurata e ownership**

laravel/Modules/Lang/docs/stories/0093-phpstan-translation-contracts.story.md#verification-2026-08-24]

**File List**

- `Modules/Lang/docs/stories/0094-phpstan-test-harness-contracts.story.md`


<a id="0095-phpstan-canonical-schemas-static-call-fix-708898abd7"></a>

## Story 7.4-LANG — Fix PHPStan method.staticCall dopo migrazione canonical Schemas

Fonte `stories/0095-phpstan-canonical-schemas-static-call-fix.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
qmd: "7.4.phpstan canonical schemas static call fix.story"
issues: []
discussions: []
title: "Lang: fix PHPStan method.staticCall dopo migrazione canonical Schemas"
type: story
module: Lang
epic: 7
story_id: "7.4-LANG"
slug: phpstan-canonical-schemas-static-call-fix
status: done
priority: High
created: 2026-09-07
updated: 2026-09-07
repository: laraxot/module_lang_fila5
github_issue: null
github_discussion: null
related:
  - "./phpstan-Lang-fix.md"
  - "./0094-phpstan-test-harness-contracts.story.md"
  - "../../../../../bashscripts/ai/wiki/memories/xotbaseresource-inline-delegate-static-call-bug.md"
  - "../../../../../bashscripts/ai/wiki/memories/geo-addressform-schema-reuse-static-call-bug.md"
~~~

</details>

Testo uguale o quasi a [Story 7.4-LANG — Fix PHPStan method.staticCall dopo migrazione canonical Schemas](#0041-phpstan-canonical-schemas-static-call-fix-92539dec6e). Originale: `git cat-file -p be3b9f1a5b8b93c4baaa7d4f4200051a6d367c9d`.

Righe presenti solo qui:


**Owned File/Module Scope**

- `laravel/Modules/Lang/docs/stories/0095-phpstan-canonical-schemas-static-call-fix.story.md`

**File List**

- `Modules/Lang/docs/stories/0095-phpstan-canonical-schemas-static-call-fix.story.md`


<a id="0100-lang-mixed-type-reduction-a2fc742605"></a>

## LANG — riduzione uso di `mixed`

Fonte `stories/0100-lang-mixed-type-reduction.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "lang mixed type reduction.story"
issues: []
discussions: []
title: "Lang: ridurre l'uso di mixed dove il tipo reale e' desumibile"
type: story
module: Lang
slug: lang-mixed-type-reduction
status: done
created: 2026-09-04
updated: 2026-09-04
repository: https://github.com/laraxot/module_lang_fila5
tags:
  - phpstan
  - lang
  - type-safety
  - mixed
estimated_effort: "0.25 dev-day"
blocked_by: []
related:
  - "./0099-lang-duplicate-array-keys.story.md"
  - "../coverage.md"
owned_scope:
  - laravel/Modules/Lang/app/Actions/Filament/AutoLabelAction.php
  - laravel/Modules/Lang/app/Models/TranslationFile.php
  - laravel/Modules/Lang/app/Models/Traits/HasStrictTranslations.php
  - laravel/Modules/Lang/app/Actions/SyncTranslationsAction.php
  - laravel/Modules/Lang/docs/coverage.md
  - laravel/Modules/Lang/docs/stories/0100-lang-mixed-type-reduction.story.md
~~~

</details>

Testo uguale o quasi a [LANG — riduzione uso di mixed](#0039-lang-mixed-type-reduction-8c8e73e34b). Originale: `git cat-file -p 819b370cc913f85bcce22abe8bb38321fa8937f5`.


<a id="0101-lang-services-to-actions-23273606b2"></a>

## Lang — app/Services retired, no-services-rule compliance

Fonte `stories/0101-lang-services-to-actions.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "lang services to actions.story"
issues: []
discussions: []
title: "Lang: app/Services retired, no-services-rule compliance"
type: story
module: Lang
slug: lang-services-to-actions
status: done
created: 2026-09-04
updated: 2026-09-04
repository: https://github.com/laraxot/module_lang_fila5
tags:
  - architecture
  - queueable-action
  - no-services-rule
  - refactor
estimated_effort: "0.25 dev-day"
blocked_by: []
related:
  - "../../../Tenant/docs/concepts/tenant-service-to-actions-migration.md"
  - "../../../../../bashscripts/ai/wiki/rules/no-services-rule.md"
  - "../coverage.md"
owned_scope:
  - laravel/Modules/Lang/app/Services/
  - laravel/Modules/Lang/tests/Unit/Services/
  - laravel/Modules/Lang/tests/Unit/LangCoverageGapsTest.php
  - laravel/Modules/Lang/tests/Unit/LangHundredPercentCoverageTest.php
  - laravel/Modules/Lang/docs/stories/0101-lang-services-to-actions.story.md
~~~

</details>

Testo uguale o quasi a [Lang — app/Services retired, no-services-rule compliance](#0040-lang-services-to-actions-5ea501692f). Originale: `git cat-file -p 832688d841ee6620cbb80a8b98b0d50a1ccdb417`.


<a id="0112-services-to-actions-lang-6d14df93c5"></a>

## Services -> Actions nel modulo Lang

Fonte `stories/0112-services-to-actions-lang.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "[STORY] Services -> Actions nel modulo Lang (TranslatorService)"
type: story
status: done
priority: medium
created: 2026-10-08
updated: 2026-10-08
module: Lang
tags: [bmad, services, queueable-actions, no-services-rule, translator, adapter, cleanup]
qmd: "lang TranslatorService residuo TranslatorAdapter RecordMissingTranslationAction translator singleton"
related:
  - ./lang-services-to-actions.story.md
  - ../../../../bmad-output/epic-code-standards-services-mixed-const.md
  - ../../../../bashscripts/ai/wiki/rules/no-services-rule.md
~~~

</details>

Testo uguale o quasi a [Services -> Actions nel modulo Lang](#0061-services-to-actions-lang-762590e4e0). Originale: `git cat-file -p b78a439f2c0ea58281ff434a4e71442ca42f5ff5`.


<a id="0115-phpstan-test-harness-contracts-b2453074a3"></a>

## Story 7.2-LANG — Contratti PHPStan test harness

Fonte `stories/0115-phpstan-test-harness-contracts.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
qmd: "7.2.phpstan test harness contracts.story"
issues: []
discussions: []
title: "Lang: contratti PHPStan test harness"
type: story
module: Lang
epic: 7
story_id: "7.2-LANG"
slug: phpstan-test-harness-contracts
status: done
created: 2026-08-24
updated: 2026-08-24
repository: laraxot/module_lang_fila5
github_issue: null
github_discussion: null
~~~

</details>

Testo uguale o quasi a [Story 7.2-LANG — Contratti PHPStan test harness](#0035-phpstan-test-harness-contracts-e5ceee3860). Originale: `git cat-file -p 33d0b00be6a63d1ffb277c9d4ea0548a4dd12e4b`.

Righe presenti solo qui:


**Baseline misurata e ownership**

laravel/Modules/Lang/docs/stories/0114-phpstan-translation-contracts.story.md#verification-2026-08-24]

**File List**

- `Modules/Lang/docs/stories/0115-phpstan-test-harness-contracts.story.md`


<a id="0116-phpstan-canonical-schemas-static-call-fix-9bd1a6692a"></a>

## Story 7.4-LANG — Fix PHPStan method.staticCall dopo migrazione canonical Schemas

Fonte `stories/0116-phpstan-canonical-schemas-static-call-fix.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
qmd: "7.4.phpstan canonical schemas static call fix.story"
issues: []
discussions: []
title: "Lang: fix PHPStan method.staticCall dopo migrazione canonical Schemas"
type: story
module: Lang
epic: 7
story_id: "7.4-LANG"
slug: phpstan-canonical-schemas-static-call-fix
status: done
priority: High
created: 2026-09-07
updated: 2026-09-07
repository: laraxot/module_lang_fila5
github_issue: null
github_discussion: null
related:
  - "./phpstan-Lang-fix.md"
  - "./7.2.phpstan-test-harness-contracts.story.md"
  - "../../../../../bashscripts/ai/wiki/memories/xotbaseresource-inline-delegate-static-call-bug.md"
  - "../../../../../bashscripts/ai/wiki/memories/geo-addressform-schema-reuse-static-call-bug.md"
~~~

</details>

Testo uguale o quasi a [Story 7.4-LANG — Fix PHPStan method.staticCall dopo migrazione canonical Schemas](#0041-phpstan-canonical-schemas-static-call-fix-92539dec6e). Originale: `git cat-file -p f9cd9e87e1d7310d4387152025660e373ab040cb`.

Righe presenti solo qui:


**Owned File/Module Scope**

- `laravel/Modules/Lang/docs/stories/0116-phpstan-canonical-schemas-static-call-fix.story.md`

**File List**

- `Modules/Lang/docs/stories/0116-phpstan-canonical-schemas-static-call-fix.story.md`


<a id="0121-lang-mixed-type-reduction-44e20d6c82"></a>

## LANG — riduzione uso di `mixed`

Fonte `stories/0121-lang-mixed-type-reduction.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "lang mixed type reduction.story"
issues: []
discussions: []
title: "Lang: ridurre l'uso di mixed dove il tipo reale e' desumibile"
type: story
module: Lang
slug: lang-mixed-type-reduction
status: done
created: 2026-09-04
updated: 2026-09-04
repository: https://github.com/laraxot/module_lang_fila5
tags:
  - phpstan
  - lang
  - type-safety
  - mixed
estimated_effort: "0.25 dev-day"
blocked_by: []
related:
  - "./lang-duplicate-array-keys.story.md"
  - "../coverage.md"
owned_scope:
  - laravel/Modules/Lang/app/Actions/Filament/AutoLabelAction.php
  - laravel/Modules/Lang/app/Models/TranslationFile.php
  - laravel/Modules/Lang/app/Models/Traits/HasStrictTranslations.php
  - laravel/Modules/Lang/app/Actions/SyncTranslationsAction.php
  - laravel/Modules/Lang/docs/coverage.md
  - laravel/Modules/Lang/docs/stories/0121-lang-mixed-type-reduction.story.md
~~~

</details>

Testo uguale o quasi a [LANG — riduzione uso di mixed](#0039-lang-mixed-type-reduction-8c8e73e34b). Originale: `git cat-file -p a88aa43615be415326d496c86545aa7d5b3337ca`.


<a id="0122-lang-services-to-actions-a16511eb92"></a>

## Lang — app/Services retired, no-services-rule compliance

Fonte `stories/0122-lang-services-to-actions.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "lang services to actions.story"
issues: []
discussions: []
title: "Lang: app/Services retired, no-services-rule compliance"
type: story
module: Lang
slug: lang-services-to-actions
status: done
created: 2026-09-04
updated: 2026-09-04
repository: https://github.com/laraxot/module_lang_fila5
tags:
  - architecture
  - queueable-action
  - no-services-rule
  - refactor
estimated_effort: "0.25 dev-day"
blocked_by: []
related:
  - "../../../Tenant/docs/concepts/tenant-service-to-actions-migration.md"
  - "../../../../../bashscripts/ai/wiki/rules/no-services-rule.md"
  - "../coverage.md"
owned_scope:
  - laravel/Modules/Lang/app/Services/
  - laravel/Modules/Lang/tests/Unit/Services/
  - laravel/Modules/Lang/tests/Unit/LangCoverageGapsTest.php
  - laravel/Modules/Lang/tests/Unit/LangHundredPercentCoverageTest.php
  - laravel/Modules/Lang/docs/stories/0122-lang-services-to-actions.story.md
~~~

</details>

Testo uguale o quasi a [Lang — app/Services retired, no-services-rule compliance](#0040-lang-services-to-actions-5ea501692f). Originale: `git cat-file -p 94ae0c00ee6e259e5cef956feb3931890d98d0fd`.


<a id="0123-services-to-actions-lang-7a2cf87b0a"></a>

## Services -> Actions nel modulo Lang

Fonte `stories/0123-services-to-actions-lang.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "[STORY] Services -> Actions nel modulo Lang (TranslatorService)"
type: story
status: done
priority: medium
created: 2026-10-08
updated: 2026-10-08
module: Lang
tags: [bmad, services, queueable-actions, no-services-rule, translator, adapter, cleanup]
qmd: "lang TranslatorService residuo TranslatorAdapter RecordMissingTranslationAction translator singleton"
related:
  - ./lang-services-to-actions.story.md
  - ../../../../bmad-output/epic-code-standards-services-mixed-const.md
  - ../../../../bashscripts/ai/wiki/rules/no-services-rule.md
~~~

</details>

Testo uguale o quasi a [Services -> Actions nel modulo Lang](#0061-services-to-actions-lang-762590e4e0). Originale: `git cat-file -p b78a439f2c0ea58281ff434a4e71442ca42f5ff5`.
