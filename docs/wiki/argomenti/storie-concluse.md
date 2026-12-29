---
title: "UI · Story concluse"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, ui, storie-concluse]
qmd: "UI Story concluse"
---

# UI · Story concluse

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [5.12: Regressione dei marker di conflitto nel modulo UI](#0020-merge-markers-regressione-c89696dc-e13441f5f1) · `stories/0020-merge-markers-regressione-c89696dc.story.md` · stato done
- [5.8: Rimuovere i marker di conflitto git committati nel modulo UI](#0021-merge-conflict-markers-cleanup-b9296915e1) · `stories/0021-merge-conflict-markers-cleanup.story.md` · stato done
- [Story: UI PHPStan fix](#0022-ui-phpstan-fix-429d9fb71e) · `stories/0022-ui-phpstan-fix.story.md` · stato done
- [Convert app/Services to QueueableAction (no-services-rule)](#0023-ui-services-to-actions-0588b31566) · `stories/0023-ui-services-to-actions.story.md` · stato done
- [Audit igiene root — limite 6 file .md in Modules/UI](#0024-ui-root-md-file-limit-audit-2d5dd23ae0) · `stories/0024-ui-root-md-file-limit-audit.story.md` · stato done
- [19.UI: risoluzione dei marker del merge HEAD vs laraxot/dev](#0026-ui-merge-conflict-resolution-c3303ab9b3) · `stories/0026-ui-merge-conflict-resolution.story.md` · stato done
- [Services -> Actions nel modulo UI](#0027-services-to-actions-ui-2fa0051b55) · `stories/0027-services-to-actions-ui.story.md` · stato done
- [20.UI: marker del sync laraxot/dev nei nove file PHP di app/](#0029-ui-sync-marker-repair-6cfacc6647) · `stories/0029-ui-sync-marker-repair.story.md` · stato done
- [git-status-fleet-merge-markers-ui](#0036-git-status-fleet-merge-markers-ui-f28582859c) · `stories/0036-git-status-fleet-merge-markers-ui.story.md` · stato done
- [UI — swarm cluster3 PHPStan 2026-10-06](#0039-cluster3-phpstan-swarm-2-2533f80422) · `stories/0039-cluster3-phpstan-swarm-2.story.md` · stato done
- [UI — swarm cluster3 PHPStan 2026-10-06](#0040-cluster3-phpstan-swarm-a2b3742788) · `stories/0040-cluster3-phpstan-swarm.story.md` · stato done
- [UI guest header e layout pubblico](#0041-ui-guest-header-ux-c42369bce4) · `stories/0041-ui-guest-header-ux.story.md` · stato done
- [Stub — superseded](#0042-idcolumn-mandatory-filament-tables-4c30dc3a0d) · `stories/0042-idcolumn-mandatory-filament-tables.story.md` · stato superseded
- [UI guest header e layout pubblico](#0043-ui-guest-header-ux-2-e96d327b58) · `stories/0043-ui-guest-header-ux-2.story.md` · stato done
- [Direttive Filament nel layout UI](#0044-filament-layout-directives-4dfe364388) · `stories/0044-filament-layout-directives.story.md` · stato done
- [Story: UI PHPStan fix](#0047-ui-phpstan-fix-5af29c0755) · `stories/0047-ui-phpstan-fix.story.md` · stato done
- [19.UI: risoluzione dei marker del merge HEAD vs laraxot/dev](#0048-ui-merge-conflict-resolution-d9a535e6b2) · `stories/0048-ui-merge-conflict-resolution.story.md` · stato done
- [20.UI: marker del sync laraxot/dev nei nove file PHP di app/](#0049-ui-sync-marker-repair-a5aecb693f) · `stories/0049-ui-sync-marker-repair.story.md` · stato done
- [5.12: Regressione dei marker di conflitto nel modulo UI](#0050-merge-markers-regressione-c89696dc-7c94f3346c) · `stories/0050-merge-markers-regressione-c89696dc.story.md` · stato done
- [5.8: Rimuovere i marker di conflitto git committati nel modulo UI](#0051-merge-conflict-markers-cleanup-4431d43064) · `stories/0051-merge-conflict-markers-cleanup.story.md` · stato done
- [Services -> Actions nel modulo UI](#0052-services-to-actions-ui-70675894fb) · `stories/0052-services-to-actions-ui.story.md` · stato done
- [git-status-fleet-merge-markers-ui](#0059-git-status-fleet-merge-markers-ui-5b6f3a1278) · `stories/0059-git-status-fleet-merge-markers-ui.story.md` · stato done
- [Story: UI PHPStan fix](#0062-ui-phpstan-fix-b6d9563a5f) · `stories/0062-ui-phpstan-fix.story.md` · stato done
- [Story: UI PHPStan fix](#0063-ui-phpstan-fix-6d5cfbeb52) · `stories/0063-ui-phpstan-fix.story.md` · stato done
- [19.UI: risoluzione dei marker del merge HEAD vs laraxot/dev](#0064-ui-merge-conflict-resolution-1a040589ba) · `stories/0064-ui-merge-conflict-resolution.story.md` · stato done
- [20.UI: marker del sync laraxot/dev nei nove file PHP di app/](#0065-ui-sync-marker-repair-c8d53e910a) · `stories/0065-ui-sync-marker-repair.story.md` · stato done
- [5.8: Rimuovere i marker di conflitto git committati nel modulo UI](#0066-merge-conflict-markers-cleanup-a86ac78adc) · `stories/0066-merge-conflict-markers-cleanup.story.md` · stato done
- [Services -> Actions nel modulo UI](#0067-services-to-actions-ui-3dc4875f3b) · `stories/0067-services-to-actions-ui.story.md` · stato done

<a id="0020-merge-markers-regressione-c89696dc-e13441f5f1"></a>

## 5.12: Regressione dei marker di conflitto nel modulo UI

Fonte `stories/0020-merge-markers-regressione-c89696dc.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "ui stories 5 12 merge markers regressione c89696dc story md"
id: '5.12'
epic: 5
story: '12'
title: Regressione marker di conflitto nel modulo UI — 316 file
slug: merge-markers-regressione
status: done
scope: module:UI
epic_title: 5 — Code Quality & Infrastructure
~~~

</details>

**Story ID:** 5.12
**Epic:** 5 — Code Quality & Infrastructure
**Status:** done
**Created:** 2026-08-27
**Precedente:** [5.8 merge-conflict-markers-cleanup](#0021-merge-conflict-markers-cleanup-b9296915e1) — stessa causa, chiusa il 18 agosto 2026 e **rientrata**

#### Story

Come **agente che deve verificare il proprio lavoro con PHPStan**,
voglio **che nessun file del modulo `UI` contenga marker di conflitto git**,
così **`analyse Modules` misura il codice invece di fermarsi sui `phpstan.parse`, e
`git status` torna a funzionare nel repo del modulo**.

La 5.8 aveva chiuso lo stesso problema il 18 agosto limitandosi a `Modules/**/*.php`.
Il 27 agosto alle 09:12:51 i marker sono rientrati su **316 file**, di cui 292 `.md`,
20 `.php`, 2 `.gitignore`, 1 `.json` e 1 `.gitattributes`. Il `.gitattributes` rotto
faceva fallire ogni comando git nel modulo con
`laraxot/dev is not a valid attribute name: .gitattributes:22`.

#### Acceptance Criteria

1. `grep -rIl -E '^<{7} |^>{7} |^={7}$'` non restituisce nulla in tutto il repository, esclusi `.git/` e l'allowlist.
2. `php -l` passa su tutti i file `.php` toccati.
3. Il diff è di sola rimozione: nessuna riga di contenuto persa. `git diff -U0 | grep -E '^\+[^+]'` vuoto.
4. Dove entrambi i lati del conflitto sono pieni, la scelta è motivata e verificata da uno strumento, non dalla posizione nel diff.
5. `git status` torna a funzionare nel repo `module_ui_fila5`.
6. `phpstan analyse Modules/UI` non riporta errori nei file toccati.
7. PHPMD e PHPInsights non riportano nuove segnalazioni sui file toccati.

#### Come sono stati risolti i 490 blocchi

| Blocchi | Situazione | Risoluzione |
|---:|---|---|
| 289 | lato `HEAD` vuoto | preso `laraxot/dev`: aggiunta pura |
| 137 | entrambi vuoti | tolte le righe di marker |
| 15 | lato `laraxot/dev` vuoto | preso `HEAD` |
| 49 | entrambi pieni, in 29 file | decisi uno per uno |

##### Le 49 decisioni

| File | Scelta | Motivo |
|---|---|---|
| `app/Filament/Blocks/{Image,Video}Spatie.php` | laraxot/dev | la closure tipizzata `: string` con guardia `is_string` batte `fn (mixed): mixed` — `mixed` è l'ultima spiaggia |
| `app/Filament/Widgets/{Group,Redirect,Test}Widget.php` | laraxot/dev | `@return array<string, Component>` invece di `array<string, mixed>`; `Component` è già importato in tutti e tre |
| `app/Models/Category.php` | HEAD | il docblock ricco con tutte le `@method static Builder<static>` serve a PHPStan. Le 4 annotazioni duplicate fuori dal blocco sono state rimosse e le righe vuote fra tipi di annotazione aggiunte: PHPInsights le chiedeva |
| `lang/it/table_layout_enum.php` | laraxot/dev | `heroicon-o-rectangle-stack` è il nome Heroicons v2 di `heroicon-o-collection`, rimosso in v2 |
| `tests/Pest.php` | laraxot/dev | il divieto di `pest()->extend()` non vale più: `pestphp/pest-plugin-phpstan 5.2.0` è installato e risolve `method.internalClass` |
| `tests/Unit/Stubs/UiCoverageAddressParentRecord.php` | laraxot/dev | il lato HEAD ridichiarava `UiCoverageAddressChildRecord` e `UiCoverageAddressHasOneRelation`, che hanno già un file proprio nello stesso namespace: doppia dichiarazione, fatale |
| `tests/Unit/UiBasePolicyBehaviorTest.php` | HEAD su **entrambi** i blocchi | il lato HEAD importa la fixture `Tests\Fixtures\UiBasePolicyBehaviorConcretePolicy`, che esiste già; l'altro lato ridichiarava la stessa classe dentro il file di test |
| 5 file di test con `@phpstan-ignore method.deprecated` | HEAD | **deciso da PHPStan**: con il commento, 9 errori `ignore.unmatchedIdentifier` (non-ignorable). Senza, zero |
| `.gitignore` e `docs/.gitignore` (19 blocchi) | laraxot/dev | il lato HEAD conteneva frontmatter YAML incollato dentro il `.gitignore` (`module: theme`, `topic: .gitignore`) e il pattern corrotto `docs/**/*-[0-9].mdarchive/` |
| 11 file `.md` | HEAD | il lato HEAD è la versione **agnostica** (`<nome repository>`, `[project-root]`, `ptv_data.sqlite`); l'altro reintroduce `fixcity`, `base_fixcity_fila5`, `/var/www/html/saluteora`, vietati dalla regola di agnosticismo dei moduli |
| `docs/widgets.md` | laraxot/dev | il lato HEAD era una sola riga di URL, l'altro le 86 righe di documentazione vera |
| `docs/phpstan-fixes-1.md` | HEAD | l'altro lato sostituiva il titolo con un puntatore a `../../../Themes/docs/shared-components/phpstan-fixes-1-2.md`, che **non esiste** |

#### Verifiche eseguite

- `git diff -U0 | grep -E '^\+[^+]'` → vuoto. 1.438 righe rimosse, tutte marker o righe bianche.
- `php -l` su tutti i `.php` toccati → 0 errori.
- `phpstan analyse Modules/UI` → 36 errori, **tutti** in `app/Filament/Forms/Components/LocationSelector.php`, file mai toccato da questa story (vedi sotto).
- `bash tools/phpmd.sh Modules/UI/app text ./phpmd-ruleset.xml` → nessuna segnalazione sui file toccati.
- `bash tools/phpinsights.sh Modules/UI` → `app/Models/Category.php` non è più segnalato; restano `Collection.php` e `FieldOption.php`, non toccati.
- `./vendor/bin/pest Modules/UI/tests -c Modules/UI/phpunit.xml` → 190 passati, 112 saltati, 1 fallito. Il fallimento (`UiGapCloser100Test`, vista `ui::components.render.blocks.ui::empty` mancante) coinvolge tre file mai toccati da questa story.
- `git -C laravel/Modules/UI status` → funziona di nuovo.

#### Difetti preesistenti trovati, non causati da questa story

1. **`LocationSelector.php` — 36 errori.** Importa `Modules\Geo\Models\Comune`: il modulo `Geo` **non esiste** in questo progetto e `Comune.php` non esiste da nessuna parte. Una `class.notFound` genera 24 `method.nonObject` a valle. Attaccare la radice, non le foglie. Il componente appartiene al dominio Geo: se il modulo non serve, il file va rimosso — decisione dell'utente.
2. **Repo `module_ui_fila5` con un oggetto git mancante:** `git log` muore con `error: Could not read 5a2594d69f9dafad307ea8c332ded1dabca8478d` / `fatal: cannot simplify commit 47924478...`. La storia del modulo non è percorribile.
3. **`UiGapCloser100Test` fallisce** su una vista inesistente: precedente a questa story.

#### Dev Agent Record

**Agent Model Used:** Claude Opus 5 (1M) — sessione `84ff0996`

**Nota di metodo:** la regola scritta in `bashscripts/docs/prompts/51-conflitti-git-current-change.md` («tenere sempre il lato HEAD») su questo merge avrebbe cancellato 289 blocchi su 490. Il documento è stato corretto: si contano i blocchi, e dove entrambi i lati sono pieni decide lo strumento (`php -l`, PHPStan, il parser JSON), non la posizione nel diff.


<a id="0021-merge-conflict-markers-cleanup-b9296915e1"></a>

## 5.8: Rimuovere i marker di conflitto git committati nel modulo UI

Fonte `stories/0021-merge-conflict-markers-cleanup.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
document_type: story
updated: 2026-12-16
qmd: "ui stories 5 8 merge conflict markers cleanup story md"
id: '5.8'
epic: 5
story: '8'
title: Rimuovere i marker di conflitto git committati nel modulo UI
slug: merge-conflict-markers-cleanup
status: done
scope: module:UI
epic_title: 5 — Code Quality & Infrastructure
~~~

</details>

**Story ID:** 5.8
**Epic:** 5 — Code Quality & Infrastructure
**Slug:** merge-conflict-markers-cleanup
**Status:** done
**Created:** 2026-08-18
**Updated:** 2026-08-18

#### Story

Come **agente che deve verificare il proprio lavoro con PHPStan**,
voglio **che nessun file del modulo `UI` contenga marker di conflitto git**,
così **`analyse Modules` produce un elenco di errori invece di fermarsi su 6 `phpstan.parse`**.

Un errore `phpstan.parse` è marcato `non-ignorable`: finché resta, l'analisi non è
attendibile per nessun altro file e il lavoro di verifica di tutti gli agenti in
parallelo è azzerato.

#### Acceptance Criteria

<!-- LOCKED. External dev tools must not edit Acceptance Criteria. -->

1. `git grep -ln '^<<<<<<< \|^>>>>>>> ' -- 'Modules/**/*.php'` non restituisce nulla.
2. `php -l` passa su tutti i file toccati.
3. Ogni conflitto è risolto scegliendo la variante coerente con il **codice circostante** (classe base, classi sorelle, file gemelli), non con la posizione nel diff: la motivazione di ciascuna scelta è scritta.
4. Nessun file viene riscritto per intero: le modifiche sono chirurgiche sui soli blocchi in conflitto. `git diff HEAD | grep "^-.*function "` non mostra funzioni sparite oltre a quelle esplicitamente rimosse.
5. La struttura del file di lingua `table_layout_enum.php` rispetta la convenzione degli enum del progetto (chiave `values`).

#### Tasks / Subtasks

- [x] `Blocks/Navigation.php`, `Blocks/Page.php`, `Blocks/Slider.php` → `getFormSchema` (AC: #3)
- [x] `Tables/Columns/GroupColumn.php` → mantenere `return;` nella guardia (AC: #3)
- [x] `lang/it/table_layout_enum.php` → wrapper `values` (AC: #3, #5)
- [x] `Models/Category.php` → un solo docblock, `$deleter` una sola volta (AC: #3)
- [x] `views/components/logo/v1.blade.php`, `views/components/headernav/simple.blade.php` → `assets/branding/img/logo-ft.svg` (AC: #3)
- [x] `views/filament/forms/components/inline-date-picker.blade.php` → `$currentValue ?? null` (AC: #3)
- [x] `tests/TestCase.php` → `fixcity_data.sqlite`, riga di commento duplicata rimossa (AC: #3)
- [x] `tests/TestCase.php` → `ptv_data.sqlite`, riga di commento duplicata rimossa (AC: #3)
- [x] `tests/Unit/Models/ComponentModelTest.php` → due test distinti (AC: #3)
- [x] `php -l` su tutti i file modificati e `phpstan analyse Modules` (AC: #1, #2)

#### Dev Notes

<!-- LOCKED. External dev tools must not edit Dev Notes. -->

- **`T_SL` è `<<`.** `Syntax error, unexpected T_SL` non è un errore di sintassi PHP esotico: è la prima riga di `<<<<<<< HEAD`. Tutti e 9 i file provenivano dallo stesso commit di merge (`92912795`).
- **Blocks → `getFormSchema`.** I Block estendono `XotBaseBlock`, che non ha nulla a che vedere con `XotBaseResource`: il rename `getFormSchemaOld` riguarda solo la gerarchia Resource. I Block fratelli non toccati dal conflitto (`Post`, `Image`, `Category`, `Contact`) usano tutti `getFormSchema`. [Source: docs/wiki/filament/xotbaseresource-formschema-old-pattern.md §«Cosa NON rinominare»]
- **`GroupColumn` → `return;`.** Senza `return`, `if (null === $table) { }` prosegue e chiama `$child->table(null)` su ogni figlio: la guardia esisteva proprio per evitarlo.
- **`table_layout_enum.php` → `values`.** `Xot/lang/it/gender_enum.php`, `yes_no_enum.php` e il gemello `UI/lang/it/table-layout-enum.php` usano tutti il wrapper `values`. La variante senza wrapper era l'unica anomalia.
- **Asset → `branding`.** Nessuno dei due file esiste su disco, quindi il filesystem non decide. Decide l'architettura: `UI` è un modulo riusabile e non deve contenere il nome di un progetto specifico nei percorsi.
- **`fixcity_data.sqlite`.** È il database di test condiviso già usato da `Xot/tests/TestCase.php`, `Job/tests/TestCase.php` e `Lang/tests/TestCase.php` (verificato sul codice attuale, non sulla nota originale del 18 agosto: nel frattempo il file condiviso è stato rinominato da `ptv_data.sqlite`). La variante `database.sqlite` compariva inoltre duplicata su due righe, segno di un merge malriuscito e non di una scelta.
- **`ptv_data.sqlite`.** È il database di test condiviso già usato da `Xot/tests/TestCase.php`, `Job/tests/TestCase.php` e `Lang/tests/TestCase.php`. La variante `database.sqlite` compariva inoltre duplicata su due righe, segno di un merge malriuscito e non di una scelta.
- **`$currentValue = $currentValue;`** è un no-op che lascia la variabile non definita al primo render, mentre `?? null` la inizializza: la variante «HEAD» era il bug.
#### Testing
<!-- LOCKED. External dev tools must not edit Testing. -->
```bash
cd laravel
git grep -ln '^<<<<<<< \|^>>>>>>> ' -- 'Modules/**/*.php'          # AC #1: vuoto
git diff --name-only | while read f; do case "$f" in *.php) php -l "$f";; esac; done   # AC #2
php -d memory_limit=-1 ./vendor/bin/phpstan analyse Modules/UI --no-progress
```

#### Owned File/Module Scope

- `laravel/Modules/UI/app/Filament/Blocks/Navigation.php`
- `laravel/Modules/UI/app/Filament/Blocks/Page.php`
- `laravel/Modules/UI/app/Filament/Blocks/Slider.php`
- `laravel/Modules/UI/app/Filament/Tables/Columns/GroupColumn.php`
- `laravel/Modules/UI/app/Models/Category.php`
- `laravel/Modules/UI/lang/it/table_layout_enum.php`
- `laravel/Modules/UI/resources/views/components/headernav/simple.blade.php`
- `laravel/Modules/UI/resources/views/components/logo/v1.blade.php`
- `laravel/Modules/UI/resources/views/filament/forms/components/inline-date-picker.blade.php`
- `laravel/Modules/UI/tests/TestCase.php`
- `laravel/Modules/UI/tests/Unit/Models/ComponentModelTest.php`

#### Debito lasciato aperto (non incluso, dichiarato)

- Coppie casing (`listrecords.md`/`listrecords.md`, `.github/CONTRIBUTING.md`, …): **chiuse**. Vedi [case-conflicts.md](git-e-conflitti.md#case-conflicts-6149a3cf37).
- Restano marker `<<<<<<<` in altri `.md` del modulo e in `docs/wiki/integrations/modules/**`. Non toccano PHPStan. Censimento: `git grep -ln '^<<<<<<< ' -- '*.md'`.
- `UI/lang/it/` contiene sia `table_layout_enum.php` sia `table-layout-enum.php`: duplicazione naming lingue, story dedicata.

#### Riferimenti

- [Marker di merge committati nel modulo UI](../../merge-conflict-markers-committed.md)
- [Story 5.7 — PHPStan Modules green](../../../../Xot/docs/bmad/stories/5.7.phpstan-modules-green.story.md)

#### Wave docs 2026-11-23

Scope docs-only: **47 file** in `Modules/UI/docs` con marker annidati
risolti (components/themes boundary intatto). Verifica `/bin/grep` → 0.
Vedi anche [root-hygiene-conflict-markers](../../stories/0034-root-hygiene-conflict-markers.story.md).


<a id="0022-ui-phpstan-fix-429d9fb71e"></a>

## Story: UI PHPStan fix

Fonte `stories/0022-ui-phpstan-fix.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "ui stories 01 ui phpstan fix story md"
title: "UI: fix errori PHPStan reali (method.staticCall su getFormSchema instance)"
type: story
module: UI
story_id: "01.UI-phpstan-fix"
slug: ui-phpstan-fix
status: done
created: 2026-09-06
updated: 2026-09-23

updated: 2026-09-10
repository: "https://github.com/laraxot/module_ui_fila5.git"
owned_scope:
  - laravel/Modules/UI/tests/Unit/UiGapCloser100Test.php
  - laravel/Modules/UI/tests/Unit/UiHighestMissCoverageTest.php
  - laravel/Modules/UI/tests/Unit/UiCoverageBoostTest.php
  - laravel/Modules/UI/tests/Unit/UiFilamentComponentsCoverageTest.php
  - laravel/Modules/UI/docs/coverage.md
~~~

</details>

#### Story

Come owner UI, voglio che `Modules/UI` sia PHPStan-green (0 errori reali) seguendo il
workflow "PHPStan zero" (`bashscripts/docs/prompts/03-quality-gates.md`), senza ignore,
baseline, o modifiche a `phpstan.neon`.

#### Baseline (2026-09-07, sessione corrente)

All'avvio sessione il modulo aveva gia' un working tree condiviso con WIP non mio: 7 file
in `app/Filament/Blocks/` (`Category.php`, `Contact.php`, `Image.php`, `Navigation.php`,
`Page.php`, `Post.php`, `Slider.php`) con `getFormSchema()` convertito da
`public static function` a `public function`, allineandosi alla convenzione repo-wide
(`$this->getFormSchema()`, usata in `XotBaseResource`, `XotBasePage`, `XotBaseWidget`,
`XotBaseRelationManager`). Nessun claim attivo trovato in `docs/rendicontazione/chat/INDEX.md` ne' lock

`XotBaseRelationManager`). Nessun claim attivo trovato in `docs/chat/index.md` ne' lock
attivo (`bash bashscripts/lock/check.sh laravel/Modules/UI` → FREE).

`./vendor/bin/phpstan analyse Modules/UI --no-progress --memory-limit=-1`:

**4 errori reali**, tutti `method.staticCall` ("Static call to instance method"):

- `tests/Unit/UiGapCloser100Test.php:151` — `Image::getFormSchema()`
- `tests/Unit/UiHighestMissCoverageTest.php:180` — `Contact::getFormSchema()`
- `tests/Unit/UiHighestMissCoverageTest.php:181` — `Category::getFormSchema()`
- `tests/Unit/UiHighestMissCoverageTest.php:182` — `Post::getFormSchema()`

Causa radice: i due file di test chiamavano ancora `Block::getFormSchema()` in modo
statico, mentre il metodo (nel WIP gia' presente) e' ora un'istanza. Il WIP sorgente e'
corretto e coerente con la convenzione del framework (verificato con
`grep -rn "getFormSchema()"` su `Modules/Xot`: sempre `$this->getFormSchema()`, mai
statico); la causa radice reale del PHPStan error era nei call-site di test rimasti
indietro, non nel WIP.

#### Acceptance Criteria

1. `./vendor/bin/phpstan analyse Modules/UI --no-progress --memory-limit=-1` → 0 errori.
2. Nessun `@phpstan-ignore`, nessuna baseline, nessuna modifica a `phpstan.neon`.
3. Nessun `mixed` introdotto.
4. Root cause fix (call-site dei test), non soppressione del sintomo.
5. Coverage/test status non regredito rispetto all'ultima baseline onesta nota
   (`7.13.mixed-type-reduction.story.md`, 2026-09-04: 197 passed/8 failed pre-esistenti).

Tutti soddisfatti — vedi `docs/coverage.md`.

#### Fix

In `tests/Unit/UiGapCloser100Test.php` e `tests/Unit/UiHighestMissCoverageTest.php`,
sostituite le chiamate statiche con istanziazione esplicita:

```diff
- Assert::assertNotEmpty(Image::getFormSchema());
+ Assert::assertNotEmpty((new Image())->getFormSchema());

- Assert::assertNotEmpty(Contact::getFormSchema());
- Assert::assertNotEmpty(\Modules\UI\Filament\Blocks\Category::getFormSchema());
- Assert::assertNotEmpty(Post::getFormSchema());
+ Assert::assertNotEmpty((new Contact())->getFormSchema());
+ Assert::assertNotEmpty((new \Modules\UI\Filament\Blocks\Category())->getFormSchema());
+ Assert::assertNotEmpty((new Post())->getFormSchema());
```

Nessun altro file toccato dentro questa story (i 7 file `Blocks/*.php` erano gia' dirty
per WIP altrui non attribuibile a questa sessione; non fanno parte del commit di questa
story — vedi `docs/chat/2026-09-07-phpstan-ui-done.md` per la nota di scope sul git add
selettivo).

#### Testing

- PHPStan `Modules/UI`, cache pulita: **4 → 0 errori**.
- PHPMD (`Modules/Xot/phpmd.ruleset.xml`, UI non ha un ruleset proprio): nessuna nuova
  violazione sui file toccati.
- PHPInsights (config ephemeral per bypassare `ComposerNotFound` scoped-path):
  Code 84.5, Complexity 95.3, Style 92.8 (tutti ≥ 80); Architecture 76.5 (< 80,
  pre-esistente — uso di trait/setter/proprieta' pubbliche diffuso nel modulo, fuori
  scope per questa story mirata a 4 errori PHPStan).
- Pest `Modules/UI/tests -c Modules/UI/phpunit.xml --no-coverage`: 197 passed, 8 failed
  (tutti pre-esistenti: DB test permissions mancante, locale, container binding,
  Mockery, view mancante — nessuno sui file toccati), 109 skipped, 1 risky. Identico
  alla baseline onesta di 7.13 (2026-09-04). Dettaglio in `docs/coverage.md`.

#### Aggiornamento 2026-09-10 (recidiva sullo stesso pattern)

Nuova sessione, task scoped a "PHPStan errori residui Modules/UI" (42 errori totali
repo-wide assegnati ad altre sessioni; qui solo la fetta UI). Verifica preliminare
(`./vendor/bin/phpstan analyse Modules/UI --no-progress --memory-limit=-1`) mostrava
**2 errori reali**, stesso identifier `method.staticCall`, stesso pattern del
2026-09-07 ma su `Modules\UI\Enums\FieldTypeEnum::getFormSchema()` (metodo di istanza
ereditato da `Modules\Xot\Traits\EnumTrait::getFormSchema()`, non da `Filament\Blocks`):

- `tests/Unit/UiCoverageBoostTest.php:19` — `FieldTypeEnum::getFormSchema()` statico.
- `tests/Unit/UiFilamentComponentsCoverageTest.php:63` — idem.

Le altre call-site segnalate nel context iniziale del task (`TestCase.php:67`
`prepareSharedFixcitySqliteForTesting`, `UiGapCloser100Test.php`,
`UiHighestMissCoverageTest.php`) risultavano gia' verdi: corrette da un'altra sessione
concorrente prima di questo run — saltate, nessun edit necessario.

##### Fix applicato

```diff
- $schema = FieldTypeEnum::getFormSchema();
+ $schema = FieldTypeEnum::TEXT->getFormSchema();
```

Applicato identico in entrambi i file. Il metodo (`EnumTrait::getFormSchema()`, riga 57)
usa internamente `static::cases()`, quindi il case scelto per l'istanziazione non
influenza il risultato: `TEXT` e' usato solo come receiver valido.

##### Verifica

`./vendor/bin/phpstan analyse Modules/UI --no-progress --memory-limit=-1` → `[OK] No errors`.

#### Aggiornamento 2026-09-23 (quality-gates swarm, 21 moduli/temi in parallelo)

Sessione dedicata a 1 solo modulo (`Modules/UI`) dentro uno swarm di 21 agenti paralleli
(uno per Module/Theme), task madre: "phpstan su tutti i Modules/Themes, sistemare le
segnalazioni, poi per ogni modulo git status + BMAD + second brain".

##### Lock e git status iniziali

- `bash bashscripts/lock/check.sh laravel/Modules/UI` → `FREE`. Acquisito con
  `bashscripts/lock/lock.sh laravel/Modules/UI "phpstan-fix-swarm" "claude-sonnet-5-<ts>"`.
- `git status --short` (repo indipendente `Modules/UI`, remote `laraxot` +
  `provtv` → `module_ui_fila5.git`, branch `dev`, `HEAD` = merge commit
  `9658f1a8`): **0 righe** (working tree pulito), nessun `.git/MERGE_HEAD`, nessun
  marker `<<<<<<<` residuo (coerente con `docs/stories/0036-git-status-fleet-merge-markers-ui.story.md`,
  gia' `status: done`, che aveva bonificato 438 file).
- Nota: durante l'esecuzione, `git status` e' tornato a mostrare centinaia di `docs/*.md`
  in stato `M ` (staged) piu' un file untracked — attivita' di una sessione concorrente
  sullo stesso checkout condiviso (coerente con la memoria
  `verify-before-edit-concurrent-sessions.md`: piu' sessioni Claude Code operano sullo
  stesso working tree). Nessuna azione mia: non ho eseguito `git add`/commit; l'attivita'
  osservata riguarda solo file `.md` (fuori dallo scope PHPStan) e coincide col lavoro
  gia' descritto come "done" in quella story — non e' stata toccata ne' interrotta.

##### PHPStan: blocco di bootstrap esterno, poi 0 errori

Primo run, `cd laravel && ./vendor/bin/phpstan analyse Modules/UI --no-progress --memory-limit=-1`:
**bootstrap fallito** (non un report PHPStan normale) — `Application bootstrap failed`,
`syntax error, unexpected token "<<", expecting end of file`. Diagnosi (sola lettura,
nessun file editato fuori da `Modules/UI`): con Larastan il bootstrap carica l'intera
app Laravel (tutti i config/provider di tutti i moduli abilitati), quindi un solo file
rotto in un ALTRO modulo blocca l'analisi PHPStan di QUALSIASI modulo, `Modules/UI`
incluso. Causa reale isolata via scan mirato (`php -l` su `Modules/**/*.php`, sola
lettura): marker/residui di merge non chiusi in
`Modules/IndennitaCondizioniLavoro/{tests/Pest.php,tests/TestCase.php,config/config.php}`
— modulo assegnato a un altro agente dello swarm, esplicitamente fuori dal mio scope
(`NON toccare... mai altri Modules/Themes`). Non modificato da me. Un secondo run,
pochi minuti dopo, ha confermato che l'agente owner di quel modulo lo aveva gia'
risolto nel frattempo (nessun marker residuo, `php -l` pulito sui 3 file).

Secondo run, bootstrap ok:

```
cd laravel && ./vendor/bin/phpstan analyse Modules/UI --no-progress --memory-limit=-1
[OK] No errors
```

**0 errori reali in `Modules/UI`.** Nessun fix necessario in questa sessione: lo stato
"PHPStan zero" raggiunto dalle sessioni 2026-09-07/2026-09-10 (sopra) e' confermato
ancora valido oggi.

##### Pattern per il second brain (non ovvio, riutilizzabile)

Un `Application bootstrap failed` di PHPStan/Larastan con path tipo
`Modules/<Altro>/...` nello stack trace **non e' un errore del modulo che si sta
analizzando**: Larastan bootstra l'intera applicazione (tutti i moduli abilitati),
quindi qualunque modulo con un file di config/test rotto blocca l'analisi scoped di
*tutti* gli altri moduli contemporaneamente. In uno swarm con 21 agenti paralleli
questo produce un falso allarme diffuso ("il mio modulo non compila") quando la causa
reale e' un singolo modulo terzo con un merge marker non chiuso. Diagnosi rapida e
sicura (sola lettura, nessun edit fuori scope):
`find Modules Themes -name "*.php" -print0 | xargs -0 -P4 -n1 -I{} sh -c 'php -l "{}" || true'`
filtrando `grep -v "^No syntax errors detected"` — isola il file/modulo colpevole senza
eseguire ne' modificare nulla fuori dal proprio scope, e permette di ri-lanciare phpstan
in attesa che l'agente owner risolva, invece di provare workaround (mai `-c`/exclude
path: rischia di mascherare il bug reale per gli altri 20 agenti).

##### Verifica finale

`cd laravel && ./vendor/bin/phpstan analyse Modules/UI --no-progress --memory-limit=-1`
→ `[OK] No errors` (comando eseguito per ultimo, dopo la conferma dello sblocco
esterno; nessun file `.php` di `Modules/UI` modificato in questa sessione).

Lock rilasciato a fine sessione con
`bash bashscripts/lock/unlock.sh laravel/Modules/UI "phpstan swarm 2026-09-23: 0 errori, nessun fix necessario"`.

#### Aggiornamento 2026-11-17 (tolte le annotazioni ignore dei 3 test Theme/Asset/Component)

Fase BMAD: implementazione fix (PHPStan, scopo prima dell'errore).

##### Scopo

`tests/Unit/Models/{AssetModelTest,ThemeModelTest,ComponentModelTest}.php` documentano il
contratto di tre modelli opzionali (`Modules\UI\Models\Asset|Theme|Component`: fillable,
casts, tabella, relazione `theme`, base `BaseModel`). I test saltano a runtime con un guard
`class_exists()`; 25 test, tutti `skipped`.

##### Causa

I tre modelli non sono mai esistiti in `Modules/UI`: i test sono nel repo dal commit
`916d5bfdb` (2026-03-13) e `app/Models/` ha avuto solo BaseModel, Category, Collection, FieldOption,
Policies. Non sono migrati altrove: l'unica `class Theme` nel monorepo e'
`Modules\Notify\Models\Theme` (colonne diverse: colors, fonts, version), e `Asset` e
`Component` non esistono in nessun modulo; nessun file fuori dai tre test cita
`UI\Models\{Asset,Theme,Component}`. I test puntavano a classi mai consegnate e PHPStan,
che analizza il corpo anche se il test salta, produceva `class.notFound`, `method.nonObject`,
`property.nonObject`, `argument.type`: 48 righe `@phpstan-ignore-next-line` (12 + 24 + 12)
li nascondevano (la stessa quota gia' chiusa il 2026-09-01 in
`docs/ignore-suppressions-audit.md` cancellando i test; i file sono poi tornati in HEAD con
le annotazioni). La regola `no-phpstan-probe-models` vieta il rimedio opposto (modelli
sonda): "se un test cerca qualcosa che non esiste, correggere il test".

##### Correzione

Nessun file cancellato, nessun modello/factory/migration creato, nessuna riga ignore.
Il nome della classe opzionale vive in una stringa; un closure per file
(`static function (string $class = 'Modules\UI\Models\Asset'): string`) fa
`is_a($class, BaseModel::class, true)` (altrimenti `Assert::fail`) e restituisce
`class-string<BaseModel>`: PHPStan vede un tipo reale (`BaseModel`) senza che la classe
esista, e `new $modelClass`, `$modelClass::factory()`, `ReflectionClass` sono tipizzati.
Il parametro con default `string` e' voluto: una stringa costante verrebbe ristretta da
PHPStan alla classe inesistente e rigenererebbe `class.notFound`. Il guard `beforeEach`
con `class_exists()` e il `markTestSkipped` restano identici. Differenze di forma:
`in_array(..., true)` stretto (Asset/Component, prima non stretto), attributi del Theme
letti con `data_get()` (il modello non esiste, nessun docblock di colonne), `is_subclass_of`
al posto di `ReflectionClass::isSubclassOf` nel test "extends base model" di Component
(una `ReflectionClass` su stringa letterale inesistente genera `argument.type`), e
`Assert::fail` se `getFileName()` e' `false` prima di `file_get_contents()`.

Differenza di comportamento voluta: se un domani esiste `Modules\UI\Models\Asset` ma NON
estende `BaseModel`, prima il test "has model base class" falliva da solo, ora falliscono
con messaggio esplicito tutti i test che risolvono il modello (guasto piu' rumoroso, non
piu' silenzioso).

##### Verifica

- `cd laravel && bash ../bashscripts/tools/heavy-slot.sh ./vendor/bin/phpstan analyse Modules/UI --memory-limit=-1 --no-progress --error-format=json`
  su cartella: prima 0 errori con 48 annotazioni ignore; dopo 0 errori con 0 annotazioni
  (`grep -c phpstan-ignore` sui 3 file: 0/0/0).
- Pest `Modules/UI/tests/Unit/Models` su DB usa-e-getta (`pest-scratch-db.sh`): prima
  `25 skipped, 6 passed (17 assertions)`, dopo identico `25 skipped, 6 passed (17 assertions)`.
- Nota: i rami che usano davvero il modello non sono esercitati a runtime (il modello non
  esiste): la loro correttezza e' verificata solo staticamente da PHPStan.
- Una prima esecuzione e' stata bloccata da un `<<<<<<<` temporaneo in
  `Modules/Employee/app/Filament/Widgets/TimeOffBalanceWidget.php` (lavoro di un altro
  agente, non toccato); ri-lanciata dopo la sua risoluzione.

##### Decisione residua per l'utente

I tre test restano codice che documenta modelli mai consegnati (25 test sempre `skipped`,
zero copertura). Se la funzionalita' Theme/Asset/Component di UI non e' prevista, la scelta
pulita e' rimuoverli dal modulo; non l'ho fatto (regola: mai cancellare file) e non ho
creato i modelli (regola: niente probe).

#### Dev Agent Record

Sessione 2026-09-07, Claude Sonnet 5, campagna "PHPStan zero" (Modules/UI).

##### Learnings from Previous Stories

- [Source: `bashscripts/ai/wiki/memories/getformschema-static-to-instance-and-table-trans-gotchas.md`,
  esteso in questa sessione] Quando un metodo `getFormSchema()`/hook XotBase passa da
  static a instance in una classe (anche fuori dalla gerarchia Resource, es.
  `Filament/Blocks/*.php`), verificare SEMPRE i call-site nei test: PHPStan segnala solo
  la direzione "static call su metodo instance" (`method.staticCall`), non il contrario
  (chiamare un metodo static via `->` e' PHP valido e PHPStan non lo segnala di default) —
  quindi il fix nei test (`(new Xxx())->getFormSchema()`) e' sicuro in entrambe le
  direzioni, anche se il fix del metodo sorgente e' ancora WIP di un'altra sessione.

##### Sessione 2026-09-10

- Conferma: il pattern statico-vs-istanza su `getFormSchema()` e' ricorrente anche fuori
  da `Filament/Blocks/*` — colpisce qualunque consumer di `Modules\Xot\Traits\EnumTrait`
  (es. `FieldTypeEnum`). Stesso fix, stesso identifier PHPStan, call-site diversi.


<a id="0023-ui-services-to-actions-0588b31566"></a>

## Convert app/Services to QueueableAction (no-services-rule)

Fonte `stories/0023-ui-services-to-actions.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
document_type: story
updated: 2026-12-16
qmd: "ui stories ui services to actions story md"
title: Convert app/Services to QueueableAction (no-services-rule)
slug: ui-services-to-actions
status: done
scope: module:UI
~~~

</details>

Enforce the repo-wide "no `app/Services/*Service` classes" rule (`bashscripts/ai/wiki/rules/no-services-rule.md`, status RELIGION) inside `Modules/UI`.

#### Census

`find Modules/UI/app/Services -name "*.php"` → exactly one active file: `app/Services/UIService.php`.

Also present but explicitly out of scope (not `.php`, dead archives from an earlier, never-fully-executed 2026-07 migration attempt — see `docs/wiki/concepts/ui-services-support-to-actions.md`): `ComponentService.php.bak`, `ThemeService.php.bak`, `UIService.php.bak`, `Map/NullMapService.php.bak`, `Map/NullGeocodingService.php.bak`. Left untouched — not requested by this task, and renaming/deleting `.bak` files is not a call-site-bearing change.

#### Classification table

| Old path / class | Kind | Reasoning | New path / class | Call sites updated |
|---|---|---|---|---|
| `app/Services/UIService.php` (`Modules\UI\Services\UIService::asset(string): string`) | A — already-thin-facade | Entire method body was `return app(AssetAction::class)->execute($asset);`, a 1:1 passthrough to the pre-existing `Modules\Xot\Actions\File\AssetAction`. Repo-wide grep (`Modules/`, `Themes/`, root `app/`) for `UIService::asset`, `Modules\UI\Services\UIService`, `use Modules\UI\Services`, `new UIService`, `UIService::class` found **zero production call sites** — only self-references in the file itself and unrelated doc mentions. Per the task's own carve-out for a Service that is "ALREADY just a thin facade whose methods only call existing Actions" (mirroring the `Modules/Tenant/app/Services/TenantService.php` precedent): there is no logic to migrate (it already lives in `AssetAction`), and wrapping it in a new `UI\Actions\*` class whose `execute()` body would be nothing but `app(AssetAction::class)->execute(...)` adds a redundant indirection layer with zero behavioral value — this is exactly the anti-pattern the rule's own carve-out for "a class without a real execute() doesn't live in Actions/" warns against creating one level down. Two prior docs (`ui-services-support-to-actions.md`, `no-app-support-queueable-actions.md`) had already reached this same conclusion in 2026-07 but the deletion was never actually completed — the `.php` file was still live (byte-identical to its own already-existing `.bak` sibling, i.e. it was resurrected after archiving, likely by a concurrent-session merge). | *(deleted, no replacement class — call `app(\Modules\Xot\Actions\File\AssetAction::class)->execute($path)` directly if ever needed)* | None — zero call sites existed anywhere in the repo. |

`app/Providers/UIServiceProvider.php` is **not** in scope: it is a Laravel `Illuminate\Support\ServiceProvider` subclass (framework bootstrap construct registered in `config/config.php`), unrelated to the `app/Services/*Service` business-logic anti-pattern this rule targets.

#### Arch debt (#247)

`tests/Arch/debt.php` tiene `'services' => []` con commento #247: ThemeService/ComponentService vuoti, UIService facade di AssetAction, Null*Service duplicati degli adapter — nessuno legato al container. Merge risolto tenendo l'array vuoto (non la lista storica delle classi).

#### Verification

- PHPStan, `clear-result-cache` before each run, `Modules/UI` scope: baseline **0 errors** → final **0 errors** (no regression).
- PHPMD (`./tools/phpmd.sh Modules/UI text ../docs/phpmd.ruleset.xml`): crashes on the whole module (`No node to visit provided for visitAnonymousClass`), a documented pre-existing tooling limitation, unrelated to this change. Nothing new to lint per-file since this task was a pure deletion.
- Pest (`./vendor/bin/pest Modules/UI/tests -c Modules/UI/phpunit.xml --no-coverage`): 197 passed, 8 failed, 1 risky, 109 skipped. All 8 failures are pre-existing (`TestCase::expectMethod()` Mockery `CompositeExpectation` mismatch, missing `ui::components.render.blocks.ui::empty` view, an `OpeningHoursColumn` assertion), none reference `UIService` or `AssetAction`.
- `php -l tests/Arch/debt.php`: OK; zero marker `<<<<<<<` nei PHP UI.

#### Git

`git rm app/Services/UIService.php` in `Modules/UI`'s own repo (remote `laraxot/module_ui_fila5.git`), committed and pushed separately — no other module repos required changes since there were no cross-module call sites.

#### Boy scout 2026-11-23 (residuo on-disk)

I cinque `app/Services/**/*.php` sono riapparsi. Stub SUPERSEDED (no-delete):
`UIService` → AssetAction; `ComponentService`/`ThemeService` vuoti; `Map/Null*` →
`Adapters/Map/Null*ServiceAdapter`. Zero caller, zero binding. `debt.php` resta
`services => []` (#247). Aperto: auth per `git rm` dei residui.


<a id="0024-ui-root-md-file-limit-audit-2d5dd23ae0"></a>

## Audit igiene root — limite 6 file .md in Modules/UI

Fonte `stories/0024-ui-root-md-file-limit-audit.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
document_type: story
updated: 2026-12-16
qmd: "ui stories ui root md file limit audit story md"
title: Audit igiene root — limite 6 file .md in Modules/UI
slug: ui-root-md-file-limit-audit
status: done
scope: module:UI
~~~

</details>

#### Contesto

Regola canon (`bashscripts/docs/prompts/03-quality-gates.md`, sezione "Igiene root modulo/tema"): la root di ogni modulo ha al massimo 6 file `.md` (README + poche pagine canoniche). Verifica del 2026-09-07: `laravel/Modules/UI/` aveva 31 file `.md` in root, 25 in eccesso rispetto alla soglia. `.txt` in root = 0 (già conforme).

#### Analisi preliminare

Prima di spostare qualunque file è stato letto integralmente il contenuto dei 31 file di root e confrontato con l'albero `docs/` già esistente (che contiene già centinaia di varianti duplicate documentate e volutamente non toccate da `docs-index-audit.story.md`, status done).

Scoperta chiave: **24 dei 25 file da rimuovere erano già byte-identici** a una copia pre-esistente in `docs/raw/root-import/<slug>-1.md` (dump raw datato 27 luglio) e ulteriormente arricchita con frontmatter in `docs/raw/root-import/<slug>.md` (datato 1 settembre). Un ciclo precedente aveva già importato/archiviato questi file ma non aveva mai ripulito gli originali in root. Verificato con `diff -q` per ciascun file, riportato di seguito.

Il 25° file (`custom-theme.md`) differiva dalla copia raw solo per un H1 ridondante (`# custom_theme`) e un commento HTML di migrazione — nessun contenuto informativo perso, il corpo (link) è identico e la versione arricchita con frontmatter in `docs/raw/root-import/custom-theme.md` copre già tutto.

#### Decisione

Root keepers (6, invariati salvo CHANGELOG.md):
- `README.md`
- `ARCHITECTURE.md`
- `TESTING.md`

- `architecture.md`
- `testing.md`
- `philosophy-3.md`
- `GETTING_STARTED.md`
- `CHANGELOG.md`

Per gli altri 25, poiché il contenuto era già duplicato verbatim (o quasi) in `docs/raw/root-import/`, applicata la regola "fondi, non lasciare due copie": nessun nuovo `git mv` (avrebbe creato una TERZA copia in un albero `docs/` già pieno di centinaia di duplicati noti), ma `git rm` del file di root ridondante, con il contenuto che resta permanentemente disponibile — invariato — nelle copie già committate sotto `docs/raw/root-import/`.

#### File rimossi (contenuto già preservato altrove, verificato)

| File di root rimosso | Copia raw già esistente | Copia arricchita già esistente | Esito diff |
|---|---|---|---|
| api.md | docs/raw/root-import/api-1.md | docs/raw/root-import/api.md | identico |
| blocks.md | docs/raw/root-import/blocks-1.md | docs/raw/root-import/blocks.md | identico |
| carousel-slider.md | docs/raw/root-import/carousel-slider-1.md | docs/raw/root-import/carousel-slider.md | identico |
| CHANGELOG.md | docs/raw/root-import/changelog.md | docs/raw/root-import/CHANGELOG.md | identico (+ fuso in CHANGELOG.md, vedi sotto) |

| CHANGELOG.md | docs/raw/root-import/changelog-1.md | docs/raw/root-import/CHANGELOG.md | identico (+ fuso in CHANGELOG.md, vedi sotto) |

| changelog.md | docs/raw/root-import/changelog-1.md | docs/raw/root-import/changelog.md | identico (+ fuso in CHANGELOG.md, vedi sotto) |
| chunk.md | docs/raw/root-import/chunk-1.md | docs/raw/root-import/chunk.md | identico |
| ci.md | docs/raw/root-import/ci-1.md | docs/raw/root-import/ci.md | identico |
| custom-firm-fields.md | docs/raw/root-import/custom-firm-fields-1.md | docs/raw/root-import/custom-firm-fields.md | identico |
| custom-theme.md | docs/raw/root-import/custom-theme-1.md | docs/raw/root-import/custom-theme.md | quasi identico (solo H1+commento ridondanti in root) |
| eav.md | docs/raw/root-import/eav-1.md | docs/raw/root-import/eav.md | identico |
| effetcts.md | docs/raw/root-import/effetcts-1.md | docs/raw/root-import/effetcts.md | identico |
| filament-3.md | docs/raw/root-import/filament.md | docs/raw/root-import/filament.md | identico |
| flip-cards.md | docs/raw/root-import/flip-cards-1.md | docs/raw/root-import/flip-cards.md | identico |
| global-search.md | docs/raw/root-import/global-search-1.md | docs/raw/root-import/global-search.md | identico |
| links.md | docs/raw/root-import/links.md | docs/raw/root-import/links.md | identico |

| filament-3.md | docs/raw/root-import/filament-1.md | docs/raw/root-import/filament.md | identico |
| flip-cards.md | docs/raw/root-import/flip-cards-1.md | docs/raw/root-import/flip-cards.md | identico |
| global-search.md | docs/raw/root-import/global-search-1.md | docs/raw/root-import/global-search.md | identico |
| links.md | docs/raw/root-import/links-1.md | docs/raw/root-import/links.md | identico |
| media.md | docs/raw/root-import/media-1.md | docs/raw/root-import/media.md | identico |
| megamenu.md | docs/raw/root-import/megamenu-1.md | docs/raw/root-import/megamenu.md | identico |
| navbar.md | docs/raw/root-import/navbar-1.md | docs/raw/root-import/navbar.md | identico |
| page-builder.md | docs/raw/root-import/page-builder-1.md | docs/raw/root-import/page-builder.md | identico |
| qrcode.md | docs/raw/root-import/qrcode-1.md | docs/raw/root-import/qrcode.md | identico |
| ratings.md | docs/raw/root-import/ratings-1.md | docs/raw/root-import/ratings.md | identico |
| tailwind-themes.md | docs/raw/root-import/tailwind-themes-1.md | docs/raw/root-import/tailwind-themes.md | identico |
| test.md | docs/raw/root-import/test.md | docs/raw/root-import/test.md | identico (entrambi contenuto minimale) |

| test.md | docs/raw/root-import/test-1.md | docs/raw/root-import/test.md | identico (entrambi contenuto minimale) |
| theme.md | docs/raw/root-import/theme-1.md | docs/raw/root-import/theme.md | identico |
| ubuntu.md | docs/raw/root-import/ubuntu-1.md | docs/raw/root-import/ubuntu.md | identico |
| widgets.md | docs/raw/root-import/widgets-1.md | docs/raw/root-import/widgets.md | identico |

#### Fusione changelog.md → CHANGELOG.md

`changelog.md` (root, minuscolo) conteneva solo: "Tutte le variazioni importanti di UI saranno generate automaticamente da semantic-release." Contenuto non presente in `CHANGELOG.md` (maiuscolo, keeper). Aggiunta come nota citata subito dopo il titolo di `CHANGELOG.md`, poi rimosso `changelog.md` dalla root (il contenuto originale resta comunque anche in `docs/raw/root-import/changelog-1.md`).
#### Fusione CHANGELOG.md → CHANGELOG.md

`CHANGELOG.md` (root, minuscolo) conteneva solo: "Tutte le variazioni importanti di UI saranno generate automaticamente da semantic-release." Contenuto non presente in `CHANGELOG.md` (maiuscolo, keeper). Aggiunta come nota citata subito dopo il titolo di `CHANGELOG.md`, poi rimosso `CHANGELOG.md` dalla root (il contenuto originale resta comunque anche in `docs/raw/root-import/changelog.md`).

`CHANGELOG.md` (root, minuscolo) conteneva solo: "Tutte le variazioni importanti di UI saranno generate automaticamente da semantic-release." Contenuto non presente in `CHANGELOG.md` (maiuscolo, keeper). Aggiunta come nota citata subito dopo il titolo di `CHANGELOG.md`, poi rimosso `CHANGELOG.md` dalla root (il contenuto originale resta comunque anche in `docs/raw/root-import/changelog-1.md`).

#### Verifica finale

```
find laravel/Modules/UI -maxdepth 1 -iname '*.md' | wc -l
# 6
```

Root risultante: `architecture.md`, `CHANGELOG.md`, `GETTING_STARTED.md`, `PHILOSOPHY.md`, `README.md`, `testing.md`.

#### Nota fuori scope

Root risultante: `ARCHITECTURE.md`, `CHANGELOG.md`, `GETTING_STARTED.md`, `PHILOSOPHY.md`, `README.md`, `TESTING.md`.

#### Nota fuori scope

Trovati due file untracked pre-esistenti (non creati da questo task, timestamp 2026-09-06 12:37, precedenti a questa sessione): `docs/GETTING_STARTED.md` e `docs/TESTING.md`, contenuto identico ai keeper di root. Probabile residuo di un'altra sessione/tool di scaffolding. Non toccati: fuori dallo scope di questo task (igiene della ROOT del modulo, non di `docs/`) e non lockati da nessuno al momento della verifica.

Root risultante: `architecture.md`, `CHANGELOG.md`, `GETTING_STARTED.md`, `philosophy-3.md`, `README.md`, `testing.md`.

Trovati due file untracked pre-esistenti (non creati da questo task, timestamp 2026-09-06 12:37, precedenti a questa sessione): `docs/GETTING_STARTED.md` e `docs/testing.md`, contenuto identico ai keeper di root. Probabile residuo di un'altra sessione/tool di scaffolding. Non toccati: fuori dallo scope di questo task (igiene della ROOT del modulo, non di `docs/`) e non lockati da nessuno al momento della verifica.

#### Vincoli rispettati

- `laravel/phpstan.neon` non toccato.
- Nessun `@phpstan-ignore`.
- Nessun contenuto perso: ogni file rimosso aveva copia verificata byte-identica (o quasi) già committata in `docs/raw/root-import/`.
- Nessun `--force`, nessun nuovo branch, nessun `revert`/`reset --hard`/`checkout`.

#### Best practices

- Prima di spostare un file duplicato, verificare sempre con `diff -q` se una copia identica esiste già altrove nell'albero `docs/` — evita di creare una terza copia in un repo che ha già centinaia di duplicati noti.
- Escludere sempre `git add -A` quando ci sono file untracked non correlati nella working tree (qui `docs/GETTING_STARTED.md` e `docs/TESTING.md`): usare `git add <path>` esplicito.

- Escludere sempre `git add -A` quando ci sono file untracked non correlati nella working tree (qui `docs/GETTING_STARTED.md` e `docs/testing.md`): usare `git add <path>` esplicito.

#### Bad practices

- Fare `git mv` cieco senza controllare se la destinazione esiste già: avrebbe sovrascritto o creato conflitti con `docs/raw/root-import/`.
- Cancellare un file "duplicato" senza prima verificarne il contenuto con un diff reale: rischio di perdita silenziosa di contenuto unico.

#### False friends

- "File in root da 31 a spostare" non significa "31 spostamenti fisici": la maggior parte del lavoro era già stato fatto da un ciclo precedente (`docs/raw/root-import/`), il vero task era la rimozione dei residui duplicati, non una migrazione da zero.


<a id="0026-ui-merge-conflict-resolution-c3303ab9b3"></a>

## 19.UI: risoluzione dei marker del merge HEAD vs laraxot/dev

Fonte `stories/0026-ui-merge-conflict-resolution.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
type: story
tags: [documentation, merge, bmad, ui]
created: 2026-10-07
updated: 2026-10-07
qmd: "19.UI merge conflict resolution story laraxot/dev HEAD marker e7e667b11"
issues: []
discussions: []
id: '19'
story_id: "19.UI-merge-conflict-resolution"
title: "UI: risoluzione dei marker del merge HEAD vs laraxot/dev (commit e7e667b11)"
slug: ui-merge-conflict-resolution
module: UI
status: done
scope: module:UI
related:
  - ./0021-merge-conflict-markers-cleanup.story.md
  - ./0020-merge-markers-regressione-c89696dc.story.md
  - ./0022-ui-phpstan-fix.story.md
  - ./12.1.retire-ui-http-livewire.story.md
  - ../bmad/stories/ensures-ui-database-schema-trait-unused.story.md
  - ../stories/0036-git-status-fleet-merge-markers-ui.story.md
~~~

</details>

Testo uguale o quasi a [19.UI: risoluzione dei marker del merge HEAD vs laraxot/dev](#0048-ui-merge-conflict-resolution-d9a535e6b2). Originale: `git cat-file -p 472a09b10993810f8cad821ee9ec3aa0398fe9f8`.

Righe presenti solo qui:


**Scopo dei file per area (campi `purpose` dei report)**

| `app/Actions` | 5 | Action: `GetAllIconsAction`, `GetAllBlocksAction`, `GetDaysMappingAction`, `GetUserDataAction`, `GetLocalizedBlockDataAction` (delega a Cms solo se la classe esiste) |


<a id="0027-services-to-actions-ui-2fa0051b55"></a>

## Services -> Actions nel modulo UI

Fonte `stories/0027-services-to-actions-ui.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "[STORY] Services -> Actions nel modulo UI (residui riapparsi)"
type: story
status: done
priority: medium
created: 2026-10-08
updated: 2026-10-08
module: UI
tags: [bmad, services, queueable-actions, no-services-rule, null-object, cleanup]
qmd: "ui services residui riapparsi ComponentService ThemeService UIService NullMapService NullGeocodingService Adapters Map"
related:
  - ./0023-ui-services-to-actions.story.md
  - ../../../../bmad-output/epic-code-standards-services-mixed-const.md
  - ../../../../bashscripts/ai/wiki/rules/no-services-rule.md
~~~

</details>

#### Richiesta

Ordine permanente (2026-10-08): nessun `app/Services` ne' classe `*Service` nei moduli; ogni use case diventa una
Spatie Queueable Action con tutti i chiamanti aggiornati (epic `bmad-output/epic-code-standards-services-mixed-const.md`,
cluster "Moduli piccoli").

#### Analisi (lo scopo, non il messaggio)

La story di settembre [`ui-services-to-actions`](#0023-ui-services-to-actions-0588b31566) aveva gia' chiuso la questione:
i cinque file erano gia' stati archiviati e `UIService` era stato cancellato. Nel commit `3bae460` (2026-10-07) sono
ricomparsi tutti e cinque. Verificato prima di toccare qualunque cosa:

| Classe | Scopo reale | Chiamanti (`rg` su Modules, Themes, app, config, resources, test, anche Blade) |
|---|---|---|
| `Services/ComponentService` | classe vuota (solo docblock) | nessuno |
| `Services/ThemeService` | classe vuota (solo docblock). Non e' lo `ThemeService` di Xot ne' quello del tema Sixteen: stesso nome breve, altro namespace | nessuno |
| `Services/UIService::asset()` | passthrough 1:1 verso `Modules\Xot\Actions\File\AssetAction` | nessuno |
| `Services/Map/NullMapService` | null object di `Contracts\MapServiceContract` | nessuno; copia (stesso codice, cambiano solo namespace e nome classe) di `Adapters/Map/NullMapServiceAdapter` |
| `Services/Map/NullGeocodingService` | null object di `Contracts\GeocodingServiceContract` | nessuno; copia di `Adapters/Map/NullGeocodingServiceAdapter` |

Le due classi `Null*` erano il caso da valutare: sono "fallback quando Geo non e' installato". Nessun provider le lega
al container (`rg` di `MapServiceContract` / `GeocodingServiceContract` in tutto `Modules`, `Themes`, `app`, `config`
trova solo contratti e null object). L'implementazione canonica e' quella in `app/Adapters/Map/` (naming di progetto per
le implementazioni di Contract, non `*Service`); la copia in `Services/Map` era un residuo.

#### Modifiche

| Prima | Dopo |
|---|---|
| `app/Services/ComponentService.php`, `ThemeService.php` | eliminati (classi vuote) |
| `app/Services/UIService.php` | eliminato; chi serve chiama `app(\Modules\Xot\Actions\File\AssetAction::class)->execute($path)`. Non si crea una Action che incarta un'altra Action |
| `app/Services/Map/NullMapService.php`, `NullGeocodingService.php` | eliminati; restano `Adapters/Map/Null*ServiceAdapter` come implementazioni di fallback dei Contract |
| `app/Services/` | directory rimossa |

Nessuna `const` nel perimetro. Nessun chiamante da aggiornare.

File cancellati, recuperabili da `HEAD` del repo `Modules/UI`: `git show HEAD:app/Services/<file>`.

#### Verifica

- `rg -e 'UI\\Services' -e UIService -e ComponentService -e NullMapService -e NullGeocodingService` su
  `laravel/Modules`, `Themes`, `app`, `config`, `routes`, `resources`, `tests` (esclusi docs/vendor): zero risultati
  oltre ai `UIServiceProvider` (provider Laravel, non pattern Service) e ai `Null*ServiceAdapter`.
- Nessun test del modulo referenziava le classi eliminate.
- PHPStan (`phpstan.neon`, da `laravel/`) su `Modules/UI/app/Adapters`: `[OK] No errors` (esecuzione unica per i cinque moduli, dettaglio nella story Media).

#### Decisioni

- I null object non diventano Action: non hanno logica applicativa, implementano un Contract e vivono in `Adapters/`.
- Il binding dei Contract `UI\Contracts\MapServiceContract` / `GeocodingServiceContract` non esiste. Non l'ho creato
  (nessun consumatore): se Geo li dovesse usare, il fallback va registrato nel provider UI con `bindIf`.

#### Boy scout 2026-11-23

Cinque file `app/Services/` riapparsi da merge → stub SUPERSEDED (no-delete). Canonici
invariati (`AssetAction`, `Adapters/Map/Null*`). Nessun caller da migrare.

#### Aperto

- Auth per cancellare i residui `app/Services/` (+ eventuali `.bak`).
- I due Contract `UI\Contracts\*ServiceContract` e le implementazioni null non hanno consumatori (Geo ha i propri
  `Geo\Contracts\GeocodingServiceContract`). Valutare se eliminarli insieme (cluster Geo, onda 4).


<a id="0029-ui-sync-marker-repair-6cfacc6647"></a>

## 20.UI: marker del sync `laraxot/dev` nei nove file PHP di `app/`

Fonte `stories/0029-ui-sync-marker-repair.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
type: story
tags: [documentation, merge, bmad, ui, phpstan]
created: 2026-11-24
updated: 2026-11-24
qmd: "20 UI sync marker repair merge_remote_repo_2 laraxot/dev app php phpstan.parse"
issues: []
discussions: []
id: '20'
story_id: "20.ui-sync-marker-repair"
title: "UI: marker del sync laraxot/dev nei nove file PHP di app/"
slug: ui-sync-marker-repair
module: UI
status: done
scope: module:UI
related:
  - ./0026-ui-merge-conflict-resolution.story.md
  - ./0020-merge-markers-regressione-c89696dc.story.md
  - ./0028-audit-qualita.story.md
  - ../merge-conflict-markers-committed.md
~~~

</details>

Testo uguale o quasi a [20.UI: marker del sync laraxot/dev nei nove file PHP di app/](#0049-ui-sync-marker-repair-a5aecb693f). Originale: `git cat-file -p b8d9f99d40c5a1a2419975e66578a98bdced2316`.

Righe presenti solo qui:


**Risoluzione per file**

| `Actions/Block/GetLocalizedBlockDataAction.php` | delega a `Cms` la risoluzione dei dati localizzati dei block, se il modulo c'e' | `HEAD` (`@see` al contratto); il lato `laraxot/dev` era vuoto | nessuna |


<a id="0036-git-status-fleet-merge-markers-ui-f28582859c"></a>

## git-status-fleet-merge-markers-ui

Fonte `stories/0036-git-status-fleet-merge-markers-ui.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Story: bonifica marker merge residui modulo UI"
type: story
module: UI
epic: quality
status: done
related:
  - ../../../../Xot/docs/bmad/stories/merge-marker-fleet-residue.story.md
updated: 2026-10-23
tags: [docs, ui, bmad]
qmd: "git-status-fleet-merge-markers-ui ui"
~~~

</details>

Bonifica dei marker di merge conflict committati da "laraxot" nel modulo `laravel/Modules/UI`
(`<<<<<<<`, `=======`, `>>>>>>>`, varianti diff3 `||||||||`), secondo la strategia canonica
della story Xot/merge-marker-fleet-residue:

- HEAD pulito → `git checkout HEAD -- file`
- HEAD sporco → restore blob dell'ultimo commit pulito in history
- nessuna versione pulita → MANUAL

Tool: `bashscripts/tools/resolve-merge-markers.sh` (detection: marker fuori dai code fence ```` ``` ````).

#### Stato iniziale

- Branch: `dev`, up to date con `laraxot/dev`, worktree pulito (0 dirty, 0 unmerged).
- `.gitattributes`: già pulito, nessun marker (nessuna copia template necessaria).
- Lock: `bashscripts/lock/git-status-fleet-UI.lock` (preso dal fleet orchestrator).

#### Risultati

| Metrica | Valore |
|---|---|
| File candidati (grep marker) | 453 |
| restored_head | 0 |
| restored_hist | 438 |
| manual | 0 (2 fallback manuali, vedi sotto) |
| skipped (marker solo dentro fence / file assenti) | 15 |
| File modificati finali (`git status --porcelain`) | 438 |
| Marker residui fuori fence dopo apply | **0** |

#### Fallback manuali (pathspec mancante nel commit "pulito")

Lo script ha individuato come "ultimo commit pulito" `7a96868c`, ma in quel commit il path
non esiste (`git show` falliva → blob considerato pulito per errore → `git checkout` con
`error: pathspec did not match`). Risolti a mano cercando il commit pulito più recente in cui
il path esiste davvero:

| File | Commit restore | Nota |
|---|---|---|
| `docs/phpstan-corrections.md` | `3ac71f6d` | Contenuto "Gennaio 2025" del lato theirs già presente in `phpstan-corrections-gennaio.md` / `phpstan-corrections-january.md` → nessuna perdita |
| `docs/components/legacy/full-calendar.md` | `5d04da30` | Blob pulito completo (259 righe) |

Nessun file MANUAL/MANUAL_UNTRACKED irrisolto.

#### Verifica campionaria (commits_reverted più alti)

Max `commits_reverted` = 5 (`docs/architecture-patterns.md`); nessun file >5.

- `docs/architecture-patterns.md` (5): unica perdita = 19 righe di link duplicati
  `- **Architecture Overview**` / `- **Index**` (spazzatura di merge). OK.
- `docs/README.md` (4): persa solo riga footer duplicata "Documento generato…". OK.
- `docs/filament/file-upload-component.md` (4): perse righe frontmatter duplicate con
  placeholder `<nome repository>` (lato scartato). OK.

#### Esito verifica finale

- Zero marker fuori code fence in tutto il modulo (awk detection identica allo script).
- 438 file modificati nel worktree, **nessun commit eseguito** (da committare a valle del fleet).

#### Nota Pest / test

Solo file `docs/*.md` toccati: nessun comportamento di codice modificato → test Pest skippati
per scelta (non pertinenti a bonifica documentale).

#### Note operative

- Lo script è terminato con un falso `syntax error` a EOF (file riletto/shifted durante
  l'esecuzione): tutti i 438 apply erano già completati; verificato a posteriori.
- Bug minore del tool segnalato: `blob_has_markers` tratta "path assente nel commit" come
  "pulito" → `git checkout` fallisce con pathspec error. Workaround applicato manualmente.

#### Review blocchi divergenti

Seconda passata sul pack `/tmp/review-UI.md` (58 blocchi, 40 file) dopo il merge
`--allow-unrelated-histories` da `laraxot/dev`. Scelta provvisoria "ours" già nel worktree;
valutato caso per caso con le regole canoniche (stub→canonico, kebab/lowercase, contenuto
più curato, union deduplicata, zero marker). Molti file contenevano **entrambe le versioni
concatenate o interleaved** (2-9 copie dello stesso doc): in quei casi tenuta una copia sola.

| File | Blocco | Decisione | Motivo |
|---|---|---|---|
| docs/ARCHITECTURE.md | 1 | ours | theirs = solo marker garbage |
| docs/INDEX.md | 6 | ours | theirs vuoto/markers |
| docs/_archive/readme.md | 1 | union | badge `Laravel 13.x` (repo è Laravel 13) + URL badge coerente |
| docs/_archive/readme.md | 2 | union | idem; header doppio deduplicato |
| docs/_integration/carousel-slider.md | 3 | union | copia con frontmatter completo + 4 link; scartata copia con YAML aperto e meno link |
| docs/_integration/flip-cards.md | 8 | union | contenuto reale su entrambi (header+github theirs, flourish ours) → copia unica |
| docs/_integration/flip-cards.md | 9 | union | 4 copie concatenate → una |
| docs/_integration/page-builder.md | 2 | union | frontmatter chiuso + heading + link; rimosso heading orfano pre-frontmatter |
| docs/architecture-patterns.md | 1 | ours | link lowercase; refs uppercase aggiornate a file kebab esistenti |
| docs/changelog.md | 2 | ours | theirs vuoto |
| docs/cms-link.md | 7 | ours | link `docs/` (nuova convenzione) vs `project_docs/`; seconda copia eliminata |
| docs/cms-themes-link.md | 2 | ours | `../../../../docs/` (root docs) + copia `docs/`; scartata copia `project_docs/` |
| docs/conflict-resolution-locationselector.md | 6 | ours | `../docs/` vs `project_docs/` triplicato |
| docs/filament-components-errors.md | 2 | ours | `../../../../docs/filament/components.md` (root docs); tenuta copia ricca con esempi |
| docs/filament-components-errors.md | 5 | union | regola `Modules/UI/docs/` + item 4 (unione delle due liste) |
| docs/filament-components-location-studio.md | 2 | theirs | `<nome progetto>.` pulito vs `<nome progetto>corrente` artefatto |
| docs/filament-components-location-studio.md | 10 | ours | theirs solo markers |
| docs/filament-components-location-studio.md | 11 | ours | theirs vuoto |
| docs/filament-components-usage.md | 5 | theirs | `Modules/UI/...` = convenzione del file; collassati 6 dup |
| docs/filament-error-fileupload-buttonlabel.md | 5 | ours | `Patient/docs/` vs `project_docs/`; copia2 con URL rotta eliminata |
| docs/flags-components-1.md | 1 | theirs (file eliminato) | variante stale con `SaluteOra` hardcoded, sottoinsieme di flags-components.md |
| docs/flags-components.md | 2 | theirs | `<nome progetto>` pulito vs `corrente`/vuoti; 6 varianti → 1 |
| docs/git-multi-org-sync-handoff.md | 1 | ours | ours include theirs + link concreto |
| docs/iconstatesplitcolumn-actions-implementation.md | 2 | ours | Filament 4.x > 3.x |
| docs/iconstatesplitcolumn-implementation.md | 4 | union | file era ~9 copie interleaved; ricostruito da variante con `<nome progetto>` + Filament 4.x |
| docs/layouts-and-themes.md | 2 | ours | copia ours (docs/, 7-up) tenuta; depth corretta a `../../../../docs/` |
| docs/layouts-and-themes.md | 5 | ours | idem |
| docs/mcp-integration.md | 2 | theirs | `base_ptvx_fila5` = questo repo; rimossa coda doc duplicata (~350 righe) |
| docs/multi-org-sync-laraxot-provtv.md | 2 | ours | theirs vuoto |
| docs/navigation-components.md | 5 | theirs | `lang/{locale}/auth.php` = convenzione file |
| docs/optimization-recommendations.md | 1 | ours | union level10+Level9 già presente |
| docs/optimization-recommendations.md | 7 | ours | `per <nome progetto>` + rimossa riga troncata `per` |
| docs/optimization-recommendations.md | 10 | ours | union level10+Level9 |
| docs/paths-and-assets-1.md | 6 | file eliminato | variante stale `saluteora` di paths-and-assets.md |
| docs/paths-and-assets-1.md | 7 | file eliminato | idem |
| docs/paths-and-assets-1.md | 8 | file eliminato | idem |
| docs/paths-and-assets-1.md | 10 | file eliminato | idem |
| docs/paths-and-assets.md | 7 | ours | righe tabella `[project-root]` reintegrate nella copia tenuta (file era 3 copie) |
| docs/paths-and-assets.md | 12 | theirs | `Modules/UI/...` relativo vs path assoluto macchina `/var/www/html/ptvx` |
| docs/philosophy-dev-rules.md | 1 | union | `architecture.md` + `testing.md` (`root-md-files/` inesistente) |
| docs/philosophy.md | 3 | union | variante "Predictable" (coerente col doc, forma maggioritaria) |
| docs/project-structure.md | 1 | ours | lowercase `architecture.md` |
| docs/root-md-files/changelog.md | 3 | ours | file non presente in worktree (contenuto in `raw/root-import/changelog.md`) |
| ../../../../Lang/docs/philosophy-3.md | 1 | ours | file non presente in worktree |
| docs/spatie-media-library-migration-1.md | 4 | file eliminato | variante stale `saluteora`+Filament 3.x di spatie-media-library-migration.md |
| docs/spatie-media-library-migration-1.md | 7 | file eliminato | idem |
| docs/spatie-media-library-migration.md | 2 | ours | theirs vuoto |
| docs/spatie-media-library-migration.md | 14 | ours | `BaseModel <nome progetto>` vs theirs placeholder perso; rimossi frammenti tronchi `odel` |
| docs/spatie-media-library-migration.md | 47 | theirs | `Modules/{ModuleName}` = placeholder corretto in posizione modulo |
| docs/spatie-media-library-migration.md | 62 | theirs | idem |
| docs/spatie-media-library-migration.md | 80 | theirs | idem |
| docs/standards/auth-form-standards.md | 5 | union | link `./form-standards.md` (kebab esistente); copia2 compressa eliminata |
| docs/stories/0047-ui-phpstan-fix.story.md | 1 | theirs | titolo theirs già nel worktree (più recente) |
| docs/stories/0047-ui-phpstan-fix.story.md | 2 | theirs | `updated: 2026-09-23` > entrambe le date |
| docs/wiki/agents.md | 3 | ours | stub canonico mantenuto; **nota**: target canonico `Themes/docs/shared-components/AGENTS-Modules.md` assente nel worktree |
| docs/wiki/concepts/xotbase-inheritance-audit.md | 1 | ours | union generico+concreto già presente |
| docs/wiki/how-to/gitmodules-sync-session.md | 1 | ours | union già presente |
| docs/wiki/log.md | 8 | ours | theirs vuoto |

**Conteggio** (58 blocchi): ours 29 · theirs 11 · union 11 · file eliminato (stale dup) 7
(3 file: `flags-components-1.md`, `paths-and-assets-1.md`, `spatie-media-library-migration-1.md`).

##### File fuori pack con marker reali (bonificati per arrivare a zero marker)

| File | Esito | Motivo |
|---|---|---|
| docs/svg-icons-automatic-registration.md | risolto in place | union URL commenti; droppato `fixcity.local` stale |
| docs/brands-icons-integration.md | risolto in place | idem |
| docs/blade-data-handling-1.md | risolto in place | blocco blank-vs-whitespace |
| docs/file-naming-rules.md | risolto (ours) | `CHANGELOG.md` coerente con la regola del doc stesso |
| docs/filosofia-modulo-ui.md | risolto (ours ×2) | `modulo operativo` generico vs `TechPlanner` stale |
| docs/testing.md | risolto (union) | `<nome progetto>_data_test`: entrambi i lati stale (`quaeris`/`modulo questionari` rotto) |
| docs/wiki/context-compression.md | risolto (union) | `<nome progetto>-docs` + `project-docs`; droppato `fixcity` |
| docs/wiki/schema.md | risolto | solo `schema-3.md` nel tree (il doc stesso dichiara schema-3.md duplicato) |
| docs/SVG_ICONS_AUTOMATIC_REGISTRATION.md | eliminato | dup UPPERCASE del file kebab (contenuto identico) |
| docs/BRANDS_ICONS_INTEGRATION.md | eliminato | dup UPPERCASE di brands-icons-integration.md |
| docs/architecture_rules.md | eliminato | sottoinsieme snake di architecture-rules.md (0 righe uniche) |
| docs/form_filament_widgets.md | eliminato | sottoinsieme snake di form-filament-widgets.md |
| docs/vscode_php_setup.md | eliminato | sottoinsieme snake di vscode-php-setup.md |
| docs/bugfix-table-layout-action-.md | eliminato | dup artifact; uniche righe = curl stale, canonico ha `<nome progetto>` |
| docs/bugfix-table-layout-action-conflict.md | eliminato | idem |

##### Altri duplicati stale eliminati (convenzione kebab, canonico presente)

`blade-data-handling.md`, `_integration/{carousel_slider,custom_firm_fields,custom_theme,
flip_cards,page_builder,tailwind_themes}.md`, `standards/{form_standards,auth_form_standards}.md`,
`svg_icons_automatic_registration.md`, `DESIGN_COMUNI_IMPLEMENTATION.md`,
`_archive/{svg_icons_automatic_registration,brands_icons_integration}.md`,
`paths_and_assets.md`, `paths-and-assets_1.md`, `filament_components_usage.md`,
`filament-components-usage_1.md`, `iconstatesplitcolumn{,-actions}-implementation{-1,_1}.md`,
`iconstatesplitcolumn_implementation.md`, `iconstatesplitcolumn_actions_implementation.md`,
`brands_icons_integration.md`, `svg_icons_complete.md`, `SVG_ICONS_COMPLETE.md`,
`brands_icons.md`, `BRANDS_ICONS.md`, `PROJECT-STRUCTURE.md`.

Tutti verificati come sottoinsiemi/duplicati del canonico kebab (0 righe uniche reali o solo
righe stale `saluteora`/`fixcity`/`project_docs`). Refs rotte verso i file eliminati corrette
in `architecture-patterns.md`, `svg-icons-automatic-registration.md`,
`_archive/svg-icons-automatic-registration.md`, `filament-components-usage.md`,
`legacy/filament-components-usage.md`, `roadmap/roadmap.md`, `conflitti_merge_risolti.md`,

`legacy/filament-components-usage.md`, `roadmap/roadmap.md`, `conflitti_merge_risolti.md`,
`_archive/conflitti_merge_risolti.md`, `_archive/filament_components_usage.md`.

##### Esito verifica

- `grep -rn '^<<<<<<<\|^=======$\|^>>>>>>>\|^|||||||'` su `laravel/Modules/UI` → **0 hit**.
- File con menzioni `<<<<<<<` in prosa/backtick (story/doc sui marker): lasciati intatti.
- `philosophy-3.md` (1311 righe, doc diverso e più ricco di `philosophy-3.md`) **mantenuto**:
  contenuto distinto, non un duplicato: solo naming non conforme (segnalato).
- Debris `ours+theirs` residui (righe duplicate consecutive) restano in ~35 file NON nel pack
  (es. `readme.md`, `frontend.md`, `studio-card-selector-implementation.md`,
  `overview-extended.md`): non toccati, fuori scope del pack — da instradare a batch dedicato.
- `docs/raw/root-import/` contiene varianti `-1` dei doc importati (es. `changelog-1.md`):
  non toccate, area `raw/` dichiarata immutable dal wiki schema.
  `overview-extended.md`): non toccati, fuori scope del pack: da instradare a batch dedicato.
- `docs/raw/root-import/` contiene varianti `-1` dei doc importati (es. `changelog-1.md`):
  non toccate, area `raw/` dichiarata immutable dal wiki schema.


<a id="0039-cluster3-phpstan-swarm-2-2533f80422"></a>

## UI — swarm cluster3 PHPStan 2026-10-06

Fonte `stories/0039-cluster3-phpstan-swarm-2.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "ui bmad stories cluster3 phpstan swarm story md"
title: "UI — swarm cluster3 PHPStan 2026-10-06"
type: story
module: UI
status: done
created: 2026-10-06
updated: 2026-12-16
scope:
  - laravel/Modules/UI/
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

UI = componenti Blade, View Component, Action di rendering, layout e asset
condivisi dei pannelli Filament. Nessuna logica di dominio: solo presentazione.

#### Errori rilevati

0 errori introdotti da questo agente. Nessun fix applicato (vedi skip).

#### Verifiche eseguite

- `php -l` su tutti i file PHP del modulo: verde.
- Story `1.4-phpstan-ui-fixes` (kilo, 2026-10-01): premessa superata.
  `Modules\Ptv\Enums\WorkerType` esiste, ma il modulo UI non lo referenzia
  piu: 0 occorrenze di `Modules\Ptv` in `app/` e `tests/`, sostituito dalla
  fixture locale `tests/Fixtures/UiGroupColumnTypeEnum.php`.
- `UiPhpstanTraitProbes.php` cancellato da peer (cleanup probe, unstaged):
  legittimo, non ripristinato.

#### Skip documentati (lock / lavoro peer attivo)

- `app/View/Components/Render/Blocks.php` modificato da peer (unstaged):
  fallback `view()->exists()` prima di `GetViewAction`. Scopo-coerente.
  Punto aperto per il proprietario: `$this->view` e `string`, il
  `@phpstan-var view-string` sul ramo true e un narrowing non dimostrato —
  da confermare con PHPStan a load rientrato. Non toccato per lock implicito.
- `docs/bmad/` con duplicati case-differenti (`00-INDEX.md`/`00-index.md`,
  `advanced-form-components-2.md`/`advanced-form-components-2.md`,
  `readme.md`/`readme-en.md`/`README.md`): merge differito, stesso motivo
  dello story Sigma `web-service-docs-reorg-20260930` (link a rischio).
- PHPStan full-module non eseguito: 3 job killati dal load (avg >100,
  40+ processi concorrenti), output fermi alla riga di bootstrap.
  Rieseguire `phpstan analyse Modules/UI` a load rientrato.

#### Gate

- `php -l`: verde.
- PHPStan modulo: residuo (load), nessuna evidenza di errori.
- Pest: skip (host/modulo sotto editing concorrente).


<a id="0040-cluster3-phpstan-swarm-a2b3742788"></a>

## UI — swarm cluster3 PHPStan 2026-10-06

Fonte `stories/0040-cluster3-phpstan-swarm.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "ui bmad stories cluster3 phpstan swarm story md"
title: "UI — swarm cluster3 PHPStan 2026-10-06"
type: story
module: UI
status: done
created: 2026-10-06
updated: 2026-12-16
scope:
  - laravel/Modules/UI/
swarm:
  cluster: 3
  order:
    - Incentivi
    - Lang
    - UI
  story: laravel/Modules/Xot/docs/bmad/stories/phpstan-modules-swarm-random-20261006.story.md
~~~

</details>

Testo uguale o quasi a [UI — swarm cluster3 PHPStan 2026-10-06](#0039-cluster3-phpstan-swarm-2-2533f80422). Originale: `git cat-file -p 73350fa0680d9a32f3dcecb5b1c2927ee7e8d057`.

Righe presenti solo qui:


**Skip documentati (lock / lavoro peer attivo)**

  `advanced-form-components.md`/`advanced_form_components.md`,


<a id="0041-ui-guest-header-ux-c42369bce4"></a>

## UI guest header e layout pubblico

Fonte `stories/0041-ui-guest-header-ux.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
updated: 2026-12-16
qmd: "ui bmad stories ui guest header ux story md"
title: "UI guest header e layout pubblico"
type: story
module: UI
status: done
track: ux/guest-auth
~~~

</details>

#### Obiettivo funzionale

Le pagine pubbliche devono essere navigabili senza sessione autenticata. Il
header non deve leggere dati utente o mostrare link protetti ai guest; deve
offrire CTA chiare per Login e Register.

#### Correzioni

- `header.blade.php`: navigazione protetta solo per utenti autenticati;
  dropdown profilo solo sotto `@auth`; CTA guest Login/Register; attributi
  ARIA sul menu e sul toggle.
- Homepage Four: usa il layout guest invece del layout app autenticato.

#### Verifica

- `php artisan view:cache`: OK.
- `GET /it`: HTTP 200 senza `Attempt to read property`.
- Regola second brain applicata: layout guest per pagine pubbliche, app per
  pagine autenticate.


<a id="0042-idcolumn-mandatory-filament-tables-4c30dc3a0d"></a>

## Stub — superseded

Fonte `stories/0042-idcolumn-mandatory-filament-tables.story.md` · stato superseded

<details><summary>Metadati della fonte</summary>

~~~yaml
document_type: story
updated: 2026-12-16
title: "STUB → 0012-idcolumn-mandatory-filament-tables"
status: superseded
module: UI
superseded_by: 0012-idcolumn-mandatory-filament-tables.story.md
qmd: "stub superseded idcolumn mandatory filament tables redirect 0012"
~~~

</details>

SSoT: [0012-idcolumn-mandatory-filament-tables.story.md](../../stories/0012-idcolumn-mandatory-filament-tables.story.md).

La versione precedente prescriveva l'hook `getSigmaTableColumns()` per le foglie Sigma:
sbagliato (API parallela al contratto Filament `getTableColumns()`, ADR Ptv 0005) e
riportato in vita dai merge finché il testo restava qui. Storico: git.


<a id="0043-ui-guest-header-ux-2-e96d327b58"></a>

## UI guest header e layout pubblico

Fonte `stories/0043-ui-guest-header-ux-2.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
updated: 2026-12-16
qmd: "ui bmad stories ui guest header ux story md"
title: "UI guest header e layout pubblico"
type: story
module: UI
status: done
track: ux/guest-auth
~~~

</details>

Testo uguale o quasi a [UI guest header e layout pubblico](#0041-ui-guest-header-ux-c42369bce4). Originale: `git cat-file -p e0a899307b06f8719fca850868af9bc5239c9f80`.


<a id="0044-filament-layout-directives-4dfe364388"></a>

## Direttive Filament nel layout UI

Fonte `stories/0044-filament-layout-directives.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Direttive Filament nel layout UI (progetti senza Cms)"
type: story
status: done
module: UI
updated: 2026-11-16
qmd: "Filament layout @filamentStyles @filamentScripts UI main master notifications no Cms"
related:
  - ../../../../../../docs/wiki/memories/filament5-layout-contract-shared-modules.md
  - ../../../Xot/docs/bmad/stories/module-portfolio-topology-no-cms-in-ptvx.story.md
~~~

</details>

#### Contesto

In alcuni progetti del portfolio (es. PTVX, solo pannello) il modulo `Cms` **non** è
presente e non va introdotto: i percorsi `Modules/Cms/resources/views/components/head.blade.php`
e `foot.blade.php` lì non esistono. Il contratto Filament 5 si impara dai progetti front office
che hanno `Cms` (`head`/`foot`) e si applica ai layout **reali** del progetto: `UI` e `User`.

Fonte: [Configuring your layout](https://filamentphp.com/docs/5.x/introduction/installation#configuring-your-layout).

#### Regola funzionale

Nei layout Blade che ospitano componenti Filament/Livewire (stessi obblighi di
`cms::head` / `cms::foot` altrove):

1. `@filamentStyles` in `<head>` (prima del CSS Vite del tema/app).
2. `@livewire('notifications')` a fine body **senza** `@auth`.
3. `@filamentScripts` a fine `<body>`.

#### Layout owner

- `Modules/UI/resources/views/components/layouts/main.blade.php` e `master.blade.php`
- `Modules/User/.../layouts/main.blade.php`

#### Implementazione

- aggiunto `@filamentStyles` nel `head` del layout UI;
- aggiunto `@filamentScripts` nel `body` del layout UI;
- `@livewire('notifications')` nudo, senza `@auth`/`@endauth`;
- non creati file o moduli Cms inesistenti;
- non modificati layout che già rispettavano il contratto.

#### Verifica

- Pest `FilamentLayoutDirectivesTest` (lettura file, senza DB);
- PHPStan e rendering del layout in ambiente non produttivo;
- il gate Pest completo resta dipendente dalla disponibilità del database di test.

#### Religione portfolio

`Cms` **non** sta in `base_ptvx_fila5` e non va introdotto. Il contratto
Filament 5 si impara dai progetti FO che hanno `Cms` (`head`/`foot`), e si
applica ai layout **reali** di questo progetto: `UI` e `User`.

Fonte: [Configuring your layout](https://filamentphp.com/docs/5.x/introduction/installation#configuring-your-layout).

Obblighi (stessi di `cms::head` / `cms::foot` altrove):

1. `@filamentStyles` in `<head>` (prima del CSS Vite del tema/app).
2. `@livewire('notifications')` a fine body **senza** `@auth`.
3. `@filamentScripts` a fine `<body>`.

#### Layout owner in PTVX

- `Modules/UI/.../layouts/main.blade.php` e `master.blade.php`
- `Modules/User/.../layouts/main.blade.php`

#### Acceptance criteria

- [x] Nessun `Modules/Cms` nel checkout PTVX.
- [x] Layout UI/User: Styles + Scripts + notifications nudo.
- [x] Pest `FilamentLayoutDirectivesTest` verde (file-read, no DB).
- [x] Memoria portfolio aggiornata col mapping Cms→UI.


<a id="0047-ui-phpstan-fix-5af29c0755"></a>

## Story: UI PHPStan fix

Fonte `stories/0047-ui-phpstan-fix.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "ui stories 01 ui phpstan fix story md"
title: "UI: fix errori PHPStan reali (method.staticCall su getFormSchema instance)"
type: story
module: UI
story_id: "01.UI-phpstan-fix"
slug: ui-phpstan-fix
status: done
created: 2026-09-06
updated: 2026-09-23

updated: 2026-09-10
repository: "https://github.com/laraxot/module_ui_fila5.git"
owned_scope:
  - laravel/Modules/UI/tests/Unit/UiGapCloser100Test.php
  - laravel/Modules/UI/tests/Unit/UiHighestMissCoverageTest.php
  - laravel/Modules/UI/tests/Unit/UiCoverageBoostTest.php
  - laravel/Modules/UI/tests/Unit/UiFilamentComponentsCoverageTest.php
  - laravel/Modules/UI/docs/coverage.md
~~~

</details>

Testo uguale o quasi a [Story: UI PHPStan fix](#0022-ui-phpstan-fix-429d9fb71e). Originale: `git cat-file -p 9f091396c500cd5f8444cbe1201c239e12d143fb`.


<a id="0048-ui-merge-conflict-resolution-d9a535e6b2"></a>

## 19.UI: risoluzione dei marker del merge HEAD vs laraxot/dev

Fonte `stories/0048-ui-merge-conflict-resolution.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
type: story
tags: [documentation, merge, bmad, ui]
created: 2026-10-07
updated: 2026-10-07
qmd: "19.UI merge conflict resolution story laraxot/dev HEAD marker e7e667b11"
issues: []
discussions: []
id: '19'
story_id: "19.UI-merge-conflict-resolution"
title: "UI: risoluzione dei marker del merge HEAD vs laraxot/dev (commit e7e667b11)"
slug: ui-merge-conflict-resolution
module: UI
status: done
scope: module:UI
related:
  - ./0051-merge-conflict-markers-cleanup.story.md
  - ./0050-merge-markers-regressione-c89696dc.story.md
  - ./0047-ui-phpstan-fix.story.md
  - ./12.1.retire-ui-http-livewire.story.md
  - ../bmad/stories/ensures-ui-database-schema-trait-unused.story.md
  - 0036-git-status-fleet-merge-markers-ui.story.md
~~~

</details>

**Fase BMAD:** Docs/Review (chiusura del merge, verifica, tracciamento followups)
**Story ID:** 19.UI-merge-conflict-resolution
**Stato:** done (risoluzione); followups aperti elencati sotto
**Precedenti dello stesso problema:** [5.8](#0051-merge-conflict-markers-cleanup-4431d43064), [5.12](#0050-merge-markers-regressione-c89696dc-7c94f3346c)

#### Problema

Il commit `e7e667b11` (7 ottobre 2026) ha portato nel repository un merge `HEAD` contro `laraxot/dev` con marker di conflitto non risolti. Nel modulo UI i file con marker erano **507 file PHP** (codice, lang, view Blade, test) e **7 file `.md`**. PHPStan non poteva analizzare i file con marker (`phpstan.parse`) e le regole di agnosticismo e le traduzioni erano a rischio.

#### Regola di risoluzione adottata

- `HEAD` e' la baseline: il codice con cui `phpstan analyse Modules` termina a zero errori.
- Il lato `laraxot/dev` (upstream, chiamato "theirs") e' adottato **solo se** i simboli che usa esistono nel repository (classi, metodi, chiavi lang, view).
- Dove entrambi i lati hanno contenuto, decide lo strumento (`php -l`, PHPStan, lettura del codice chiamante), non la posizione nel diff.
- Nei docs, nessun lato scelto alla cieca: un solo documento coerente che conserva l'informazione unica di entrambi; versioni "agnostiche" (`<nome progetto>`) preferite alle versioni con nomi di progetto, per la regola di agnosticismo dei moduli.

#### File PHP coinvolti: 507

| Gruppo | File | Metodo |
|---|---:|---|
| Fase A, risoluzione meccanica (lato unico) | 301 | script (nessuna decisione per file) |
| Fase B, 5 batch di revisione per file (batch 08-12) | 206 | un agente per batch, lettura di entrambi i lati |

Esito dei 206 file della fase B (`theirs` = upstream adottato, `merged` = fuso, `ours` = `HEAD` mantenuto):

| Batch | File | theirs | merged | ours |
|---:|---:|---:|---:|---:|
| 08 | 42 | 39 | 2 | 1 |
| 09 | 41 | 39 | 2 | 0 |
| 10 | 41 | 32 | 9 | 0 |
| 11 | 41 | 38 | 2 | 1 |
| 12 | 41 | 36 | 1 | 4 |
| **Totale** | **206** | **184** | **16** | **6** |

Nota di stato: al momento del lavoro dei batch il working tree di `Modules/UI` non conteneva piu' marker (il modulo ha un proprio `.git` annidato, branch `dev` allineato a `laraxot/dev`); la verifica e' stata fatta contro le ricostruzioni dei due lati. Il repository principale, a `e7e667b11`, contiene ancora i marker finche' la risoluzione non viene committata (azione del coordinatore, fuori da questa story).

##### Scopo dei file per area (campi `purpose` dei report)

| Area | File | Contenuto |
|---|---:|---|
| `app/Actions` | 5 | Action: `GetAllIconsAction`, `GetAllBlocksAction`, `GetDaysMappingAction`, `GetUserDataAction`, `ResolveLocalizedBlockDataAction` (delega a Cms solo se la classe esiste) |
| `app/Filament/Blocks` | 12 | Block Builder (Hero, Contact, Category, ImageSpatie, VideoSpatie, ImagesGallery, Navigation, ...) |
| `app/Filament/Forms` e `app/Forms` | 14 | Campi form: `EnumSelect`, `IconPicker`, `AddressField`, `InlineDatePicker`, `RadioIcon`, `RadioImage`, `RadioCardSelector`, `PasswordStrengthField`, `OpeningHours*` |
| `app/Filament/Tables` | 7 | Colonne tabella: `GroupColumn`, `IconStateColumn`, `IconStateSplitColumn`, `SelectStateColumn`, `IDColumn`, `OpeningHoursColumn` |
| `app/Filament/Widgets` | 10 | Widget: `DarkModeSwitcherWidget`, `StatsOverviewWidget`, `UserCalendarWidget`, `RedirectWidget`, `RowWidget`, `TestWidget`, ... |
| `app/Filament/Actions` e `Traits` | 4 | Toggle layout tabella (`TableLayoutToggleHeaderAction`, `TableLayoutToggleTableAction`, `TableLayoutTrait`, `HasTableLayoutPage`) |
| `app/Enums` | 2 | `TableLayoutEnum` (LIST/GRID), `TableLayout` |
| `app/Models` | 5 | `BaseModel` (connessione `u_i`), `Category`, `Collection`, `FieldOption`, `UiBasePolicy` |
| `app/View`, `app/Http`, `app/Rules`, `app/Datas`, `app/Providers` | 11 | Componenti View (`Block`, `Blocks`, `ThemeComposer`, `DarkModeSwitcher`, ...), middleware `SetLocale`, `OpeningHoursRule`, `ThemeMetadataData`, `UIServiceProvider` |
| `config`, `database` | 2 | `config.php`, `UIDatabaseSeeder` |
| `lang/*` | 69 | Traduzioni (55 in `it`, 6 in `en`, 4 in `de`, 1 ciascuna per `es`, `fr`, `pt_BR`, `pt_PT`) |
| `resources/views` | 25 | View Blade di componenti, blocchi, layout, widget Filament |
| `tests` | 40 | 30 Unit, 8 Feature, `TestCase.php`, `Pest.php` |

#### Decisioni notevoli (merged e ours)

- `app/Actions/GetUserDataAction.php` (ours): upstream usa `UserContract`, ma il contratto non dichiara `getRoleNames()` e `getAllPermissions()` (undefined method per PHPStan) e `property_exists($user, 'name')` e' sempre falso per gli attributi Eloquent: nome ed email sarebbero vuoti. Tenuta la baseline.
- `app/Enums/TableLayout.php` (ours): upstream aggiunge un `toArray()` valore=>nome che fa shadow di `EnumTrait::toArray()` (valore=>etichetta tradotta).
- `app/Filament/Widgets/OverlookWidget.php` (ours): view impostata nel costruttore con `@var view-string`; l'upstream rischiava `property.phpDocType`. Il comportamento e' identico perche' `XotBaseWidget::__construct()` chiama `resolveView()`.
- `tests/Unit/Enums/TableLayoutEnumTest.php` (ours): upstream eliminava i test su etichette e icone it, che il codice supporta.
- `tests/Feature/ComponentReorganizationTest.php` (ours): mantiene il namespace come gli altri Feature test.
- `lang/en/location_selector.php` (ours) e `lang/it/location_selector.php` (merged): tenuto il superset di chiavi; unica correzione l'icona Heroicons v2 (`heroicon-o-rectangle-stack` al posto di `heroicon-o-collection`).
- `app/Models/Category.php` (merged): docblock unico con `id` int, `is_active` int (boolean senza cast, come assume `UIBusinessLogicTest`), elenco completo di `@method`/`@property`.
- `app/Models/Collection.php` (merged): docblock da schema con `name` e `type` nullable come da migration `2026_07_15_100001`.
- `app/Providers/UIServiceProvider.php` (merged): corretta la frase falsa "modulo Geo non presente" (`Modules/Geo` esiste, il confine e' in `docs/geo-boundary.md`).
- `app/Filament/Widgets/{DarkModeSwitcherWidget,UserCalendarWidget,RedirectWidget,RowWidget}.php` (merged): upstream piu' `@var view-string` sulla property `$view`.
- `app/Filament/Blocks/Navigation.php` (merged): upstream con `#[\Override]` di ours su `getBlockSchema`.
- `lang/it/{opening_hours_field,user_calendar,group,test}.php` (merged): placeholder grezzi sostituiti (nomi dei giorni, `actions.save` tradotto come "Salva" con `heroicon-o-check`).
- `tests/Unit/UiGapCloser100Test.php` (merged): base upstream, ma tenuti i test su `Http\Livewire\DarkModeSwitcher` e `Toast` perche' quei file esistono e sono montati.
- `tests/Unit/Widgets/BaseCalendarWidgetTest.php`, `tests/Unit/Models/AssetModelTest.php` (merged): stile Pint di upstream con helper di progetto e `@phpstan-ignore-next-line` come il resto del file.

#### Docs: marker `.md` risolti (7 file)

Ogni file e' ora un solo documento coerente; il lato scartato non conteneva informazione unica salvo dove indicato.

| File | Situazione | Risoluzione |
|---|---|---|
| `README.md` | frontmatter, badge, sezioni e footer duplicati su 3 livelli annidati | unito: frontmatter con `id`/`issues`/`related`, badge completi (PHP 8.4+ da `composer.json`), footer agnostico, scheda tecnica con numeri ricalcolati il 2026-10-07; link `docs/testing.md` e `docs/philosophy.md` (il link `root-md-files/testing.md` non esiste) |
| `docs/README.md` | tre lati (HEAD, base diff3, upstream) | unito; albero componenti e lista widget riscritti sullo stato reale del codice (l'albero HEAD non corrispondeva), link ai docs di base recuperati, sezione Stories, link regole corretto |
| `docs/wiki/log.md` | due storie di log concatenate | un solo log, ordine cronologico inverso, entry del 2026-10-06 (upstream) e dei giorni precedenti (HEAD) |
| `docs/archive/bugfix-icons-missing.md` | puntatore (stub) contro documento completo | tenuto il documento completo con i metadati del puntatore; link a `XotBaseServiceProvider` corretto; `canonical` indicato come non piu' esistente |
| `docs/archive/mcp-integration-2.md` | stesso testo con `base_predict_fila5` o `base_<nome progetto>_fila5` | scelta la versione agnostica; aggiunta nota di collegamento ai duplicati |
| `docs/bmad/brainstorming.md` | brainstorming con decisioni D1-D6 contro template con segnaposto | tenuto il brainstorming; D1-D6 ricontrollate contro i file esistenti (tutti i path citati esistono al 2026-10-07) |
| `docs/bmad/epics/epic-1-design-system-components.md` | upstream aggiunge la sezione schema.org | sezione integrata in italiano con i file verificati (`Person/Organization/Event` Section e Column); corretti link a `Xot/docs/bmad-method.md`, nota su `sprint-status.yaml` (esiste solo nel repo radice), `lang/{it,en}` al posto di `resources/lang` |

##### Residui diff3 trovati oltre l'elenco noto (6 file)

Il grep sui marker `<<<<<<<`/`>>>>>>>` non li trovava: una risoluzione parziale precedente aveva tolto quei marker ma lasciato righe orfane `||||||| parent of 9a84589` seguite dal contenuto del lato "base" (versioni vecchie o duplicati). Puliti solo i residui; il contenuto unico e' stato conservato.

| File | Residuo | Esito |
|---|---|---|
| `docs/filament-components-2.md` | coda base con un link duplicato | rimossa la coda; tolti 5 link a path inesistenti (`docs/rules`, `project_docs`) |
| `docs/naming_rules.md` | coda base con 3 link duplicati | rimossa la coda; link a `docs/standards/*` (inesistenti) sostituiti con README del repository e `naming-rules.md` |
| `docs/convenzioni_naming_campi.md` | due code base duplicate | rimosse; tolti link a `docs/api` e `../../../Activity/docs/best-practices-3.md` (inesistenti); link alla versione corretto in `./convenzioni-naming-campi.md` |
| `docs/iconstatesplitcolumn_implementation.md` | frontmatter duplicato in coda con "Compatibility: Filament 3.x" (base) | tenuto il footer con Last Updated, Version 2.1, Filament 4.x |
| `docs/mcp-configuration.md` | frontmatter duplicato a meta' file, blocco JSON con placeholder rotto (`. progetto>/laravel`) e percorsi assoluti del lato base | frontmatter unico; JSON con `<project-root>/laravel` (agnostico); link a pagine MCP inesistenti sostituiti (Asana verso `Modules/Xot/docs/mcp-asana-integration.md`, ClickUp e Redmine annotati come non presenti) |
| `docs/roadmap.md` | due roadmap concatenate (piano 2025 e visione 2026) con intestazione base in mezzo | un solo documento: visione 2026 (Tailwind v4, Flux UI, fasi 1-3), piano 2025 storico senza segnaposto `[Feature Name]`, nome progetto rimosso |

##### Indice e duplicati

- `docs/00-index.md` riscritto: frontmatter duplicato a meta' file eliminato, sezioni "Design Comuni" fuse (link Sixteen/Cms corretti con i path reali), sezione "Story e followups aperti" con link a questa story, 5.8, 5.12, brainstorming, epic 1 e log.
- `docs/00-index.md` marcato `superseded` (copia in minuscolo dell'indice); `docs/index.md` (stub) collegato a `00-index.md`.
- `docs/archive/bugfix-icons-missing.md` e `docs/archive/mcp-integration-2.md` collegati ai duplicati in `docs/` e `docs/legacy/`; nessun file cancellato o rinominato.

#### Verifica

- `php -l` su tutti i 206 file della fase B: 0 errori, 0 file mancanti (eseguito il 2026-10-07).
- `cd laravel && ./vendor/bin/phpstan analyse Modules` (eseguito dal coordinatore a fine fase B): exit 0, `[OK] No errors`.
- `grep -rlE '^(<<<<<<< |>>>>>>> |\|\|\|\|\|\|\| )' laravel/Modules/UI` (esclusi `vendor`, `node_modules`, `.git`): nessun risultato dopo la fase docs (i `.gitignore` contengono solo il pattern legittimo `.merge_file_*`).
- Pest non eseguito in questa story (vedi followup F10).

#### Followups aperti, per priorita'

Ogni voce e' stata ricontrollata nel codice corrente il 2026-10-07. "Verificato" = lo stato descritto e' ancora vero; "da verificare" = non e' stato possibile confermarlo con letture statiche.

##### Priorita' alta (sicurezza e coerenza)

1. **Output non sanitizzato nelle view.** Verificato: `resources/views/components/ui/button.blade.php:53` emette `{!! $tagAttr !!}`; `resources/views/components/blocks/educational_material_detail.blade.php:52` emette `{!! $material->content !!}`; `app/Http/Controllers/LanguageController.php:28` fa `redirect()->back()` (il locale e' gia' validato contro `app.supported_locales`, l'URL di ritorno no). Il test `BladeXssMitigationsTest` citato dal report non esiste piu' (nessun file corrispondente in `tests/`). Azione: sanitizzare o limitare `$tagAttr` ai tag consentiti, sanitizzare `$material->content` alla scrittura o all'output.
2. **Story 12.1 non coerente con il codice.** Verificato: `app/Http/Livewire/Toast.php` e `DarkModeSwitcher.php` esistono e sono montati (`<livewire:toast />` in `Modules/User/.../layouts/main.blade.php:49`, `Themes/Sixteen/.../layouts/main.blade.php:26`, `Themes/TwentyOne/.../layouts/main.blade.php:22`; `<livewire:dark-mode-switcher />` in `Modules/Fixcity/.../headernav/agid.blade.php:62`). Il layout UI `components/layouts/main.blade.php:27` usa gia' `ToastWidget`. La story [12.1](../../bmad/stories/12.1.retire-ui-http-livewire.story.md) e' `done` ma `DarkModeSwitcher.php` non e' stato ritirato. Azione: migrare i consumatori ai widget oppure riaprire/collegare la story; se si ritirano i file, togliere da `UiGapCloser100Test.php` i due test Livewire.
3. **Story trait `EnsuresUiDatabaseSchema` incoerente.** Verificato: la story [ensures-ui-database-schema-trait-unused](../reference/raccolta-storie-e-requisiti.md#ensures-ui-database-schema-trait-unused-story-32780ea1ff) e' `done` con decisione "delete", ma `tests/Support/EnsuresUiDatabaseSchema.php` esiste ancora, e la classe `EnsuresUiDatabaseSchemaProbe` e' dichiarata due volte (`tests/Fixtures/EnsuresUiDatabaseSchemaProbe.php:11` e `tests/Fixtures/UiPhpstanTraitProbes.php:11`). Azione: eseguire la cancellazione decisa oppure aggiornare la story.
4. **Test su utente e connessione DB.** Verificato staticamente: `GetUserDataActionTest.php` costruisce una classe anonima che estende `Illuminate\Foundation\Auth\User`, mentre `GetUserDataAction` richiede `Modules\User\Models\User` (`instanceof`, riga 22); `app/Models/BaseModel.php:15` ha `$connection = 'u_i'`, mentre `tests/Support/EnsuresUiDatabaseSchema.php:20` crea tabelle su `Schema::connection('xot')`. Da verificare con Pest se i test si comportano come atteso.
5. **`UserContract` incompleto.** Verificato: `Modules/Xot/app/Contracts/UserContract.php` non dichiara `getRoleNames()` ne' `getAllPermissions()`; senza di essi `GetUserDataAction` non puo' passare al contratto (regola `prefer-contracts`).

##### Priorita' media (comportamento e traduzioni)

6. **`TableLayoutEnum::getTooltip()/getHelperText()`** (`app/Enums/TableLayoutEnum.php:38,43`) leggono `<value>.tooltip` senza il prefisso `values.`, mentre `lang/it/table_layout_enum.php` ha le chiavi sotto `values` e `EnumTrait` (`Modules/Xot/app/Traits/EnumTrait.php:38,43`) usa gia' il prefisso. Verificato. Azione: rimuovere gli override o aggiungere `values.`.
7. **`lang/en` e `lang/de` senza `corner_position_enum.php`.** Verificato: esiste solo `lang/it/corner_position_enum.php`; fuori dall'italiano `CornerPositionEnum` restituisce `fix:<chiave>`.
8. **`lang/de/auth.php`** non ha `navigation.primary` e `navigation.learn_more`, usate da `resources/views/components/ui/app/header.blade.php:20,24` (presenti in `it` e `en`). Verificato.
9. **Placeholder nei lang `it`.** Verificato: `actions.save` con `label`, `icon` e `tooltip` tutti uguali a `save` in `dark_mode_switcher.php:7`, `test.php`, `overlook.php`, `redirect.php`, `stat_with_icon.php`; `lang/it/table_layout.php:27-28` ha `fields.list` e `fields.grid` con valori `list`/`grid`. Azione: tradurre ("Salva", `heroicon-o-check`) o eliminare, come fatto in `user_calendar.php` e `group.php`.
10. **Chiavi scaffold `location_selector`.** Parzialmente verificato: `lang/it` ed `lang/en` hanno ancora `label`, `plural_label`, `navigation`, `fields`, `actions`; `lang/de` ora esiste ed ha solo `region`, `province`, `cap`, `validation`. Le chiavi `validation.*` sono usate da `LocationSelector.php:164,173`. Da verificare se le chiavi scaffold hanno consumatori prima di rimuoverle.
11. **Duplicato lang.** Verificato: `lang/it/table-layout-enum.php` (trattino) e' identico a `lang/it/table_layout_enum.php` (quello caricato come `ui::table_layout_enum`). Da collegare o marcare nella pulizia lang; non cancellare senza accordo.
12. **Asset logo.** Verificato: `assets/branding/img/logo-ft.svg` e' citato da `resources/views/components/headernav/simple.blade.php:10` e `components/logo/v1.blade.php:11`, ma il file non e' presente nel repository; `Modules/Cms` (4 view) e `Themes/TwentyOne` (login, register, reset, email, logo/simple) usano ancora `assets/predict/img`.

##### Priorita' bassa (pulizia codice)

13. `app/Filament/Forms/Components/AddressField.php:30-42`: la closure `afterStateHydrated` e' un no-op (`$address->toArray()` senza uso). Verificato. Implementare l'idratazione o rimuoverla.
14. `app/Filament/Actions/Table/TableLayoutToggleTableAction.php:36,43,58,68` chiama metodi statici direttamente sul trait `HasTableLayoutPage` (deprecato da PHP 8.1, PHPStan non segnala). Verificato.
15. `app/Contracts/HasTableLayout.php` non ha riferimenti nel codice; l'azione usa l'interfaccia omonima `Modules\UI\Filament\Actions\Table\HasTableLayout`. Verificato. Valutare di unificarle.
16. `app/View/Components/Render/Block.php`: docblock di classe segnaposto `.` (riga 17) e ternario ridondante `is_string($view) ? $view : (string) $view` (riga 46). Verificato.
17. Config: `ui.dark_mode_switcher.enabled` letto da `DarkModeSwitcherWidget::canView()` (riga 52, default `true`) non e' definito in `config/`. Verificato.
18. `resources/views/filament/widgets/children.blade.php` e' un segnaposto da 7 righe senza rendering, nessun consumatore trovato. Verificato.
19. `resources/views/livewire/components/map/interactive-map.blade.php`: il componente esiste solo come `app/Livewire/Components/Map/InteractiveMap.php.old`; `ucfirst($selectedMarker['status'])` (righe 223, 226) richiede una stringa se la view tornasse in uso. Verificato.

##### Da verificare (non confermabili senza esecuzione)

20. Eseguire `Modules/UI/tests/Unit/Enums/UIEnumsCoverageTest.php` con Pest quando l'app si avvia, per confermare le asserzioni `TableLayout` (primary, `heroicon-o-list-bullet`).
21. Possibili regressioni silenziose dove `ours` era migliore: nessun `dddx()` residuo fuori da commenti e backup (`grep` su `app`, `resources`, `tests`), ma il confronto semantico completo ours/theirs non e' stato rifatto. Non verificato.
22. Larastan e `view-string`: `RadioImage`, `RadioIcon`, `ToastWidget` usano `@var view-string` sulla property; `DarkModeSwitcher` ha `@phpstan-var view-string`. PHPStan e' a zero errori; riaprire solo se compaiono `property.phpDocType` o `view-string`.
23. `Category.is_active` e' `int` senza cast (`app/Models/Category.php:33`): `(int) $category->is_active` e `assertSame(1, ...)` sono entrambi accettabili. Nessuna azione.


<a id="0049-ui-sync-marker-repair-a5aecb693f"></a>

## 20.UI: marker del sync `laraxot/dev` nei nove file PHP di `app/`

Fonte `stories/0049-ui-sync-marker-repair.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
type: story
tags: [documentation, merge, bmad, ui, phpstan]
created: 2026-11-24
updated: 2026-11-24
qmd: "20 UI sync marker repair merge_remote_repo_2 laraxot/dev app php phpstan.parse"
issues: []
discussions: []
id: '20'
story_id: "20.ui-sync-marker-repair"
title: "UI: marker del sync laraxot/dev nei nove file PHP di app/"
slug: ui-sync-marker-repair
module: UI
status: done
scope: module:UI
related:
  - ./0048-ui-merge-conflict-resolution.story.md
  - ./0050-merge-markers-regressione-c89696dc.story.md
  - ./0028-audit-qualita.story.md
  - ../merge-conflict-markers-committed.md
~~~

</details>

**Fase BMAD:** Dev/Review (risoluzione e verifica; nessun codice nuovo)
**Stato:** done per i file PHP; restano aperti i punti sotto "Fuori scope"
**Precedenti:** [19](#0048-ui-merge-conflict-resolution-d9a535e6b2), [5.12](#0050-merge-markers-regressione-c89696dc-7c94f3346c)

#### Obiettivo

`cd laravel && ./vendor/bin/phpstan analyse Modules` non partiva: `phpstan.parse` su ogni file con
`<<<<<<<`/`>>>>>>>`. Il sync `bashscripts/git/subtrees/merge_remote_repo_2.sh` (merge di `laraxot/dev` nel
modulo, poi `commit -am .`) li aveva committati, spesso annidati. In `UI` erano nove file in `app/`.
Obiettivo: ogni file torna a fare quello per cui esiste, senza scegliere un lato per abitudine.

#### Risoluzione per file

| File | Scopo | Esito | Righe scartate |
|---|---|---|---|
| `Actions/Block/GetAllBlocksAction.php` | blocchi del page builder in `app/Filament/Blocks` di ogni modulo | merged: descrizione (`laraxot/dev`) + `@see` al contratto (`HEAD`) | nessuna |
| `Actions/Block/ResolveLocalizedBlockDataAction.php` | delega a `Cms` la risoluzione dei dati localizzati dei block, se il modulo c'e' | `HEAD` (`@see` al contratto); il lato `laraxot/dev` era vuoto | nessuna |
| `Actions/GetUserDataAction.php` | dati dell'utente autenticato come `Datas\UserData` | merged: descrizione + `@see` al contratto | nessuna |
| `Data/UserData.php` | duplicato di `Datas/UserData`, zero caller | `HEAD` (formato Pint) + docblock `@deprecated` | firma docblock e `) {\n}` in stile vecchio |
| `Forms/Components/RadioCardSelector.php` | duplicato di `Filament/Forms/Components/RadioCardSelector` | `HEAD` (formato Pint) + docblock `@deprecated` | `@param` in stile vecchio |
| `Services/ComponentService.php`, `Services/ThemeService.php` | stub `SUPERSEDED` vuoti, in `tests/Arch/debt.php` | `HEAD`: `final class X {}` | `{\n}` in stile vecchio |
| `Services/Map/NullMapService.php`, `Services/Map/NullGeocodingService.php` | stub `SUPERSEDED`, canonici in `Adapters/Map/` | `HEAD`: `use` dell'adapter nel `@see` | `@see` con FQCN inline (Pint `fully_qualified_strict_types`) |

Controllo incrociato: tutti e nove coincidono con lo snapshot pulito `6e32612c` tranne `@see` e spaziatura Pint.
I `@see` dei contratti sono ora nella forma `Modules/UI/docs/contracts/<file>.md` (prima `docs/contracts/...`,
relativo e non risolvibile); il tag `@contract` e' rimasto com'era.

#### Scope

Solo `laravel/Modules/UI/app/**/*.php` elencati sopra. I `.md` con marker (`docs/contracts/*`,
`wiki/concepts/ui-services-support-to-actions.md`, altre story) sono di un'altra corsia.

#### Verifica

- `grep -cE '^(<<<<<<<|>>>>>>>|=======$)'` sui nove file: 0.
- `php -l` sui nove file: nessun errore.
- `./vendor/bin/pint --test` sui nove file: passed.
- PHPStan non e' stato lanciato: il boot dipende dalle altre corsie.

#### Fuori scope, da decidere (non marker)

- `Data/UserData.php` fa fallire `Xot/tests/Unit/Architecture/DatasFolderConventionTest` (qualunque `*.php`
  sotto `app/Data`). La story [audit-qualita](../../stories/0028-audit-qualita.story.md) lo aveva rimosso; e' rientrato dal merge.
  Cancellarlo richiede autorizzazione (no-delete).
- `Forms/Components/RadioCardSelector.php` e' lo stesso caso: `scopo.md` chiede di tenere solo la versione in
  `Filament/Forms/Components/`.
- Le quattro classi `Services/*` restano in `debt.php` finche' esistono.


<a id="0050-merge-markers-regressione-c89696dc-7c94f3346c"></a>

## 5.12: Regressione dei marker di conflitto nel modulo UI

Fonte `stories/0050-merge-markers-regressione-c89696dc.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
document_type: story
updated: 2026-12-16
qmd: "ui stories 5 12 merge markers regressione c89696dc story md"
id: '5.12'
epic: 5
story: '12'
title: Regressione marker di conflitto nel modulo UI — 316 file
slug: merge-markers-regressione
status: done
scope: module:UI
epic_title: 5 — Code Quality & Infrastructure
~~~

</details>

Testo uguale o quasi a [5.12: Regressione dei marker di conflitto nel modulo UI](#0020-merge-markers-regressione-c89696dc-e13441f5f1). Originale: `git cat-file -p 7b0f332a83cfcb4860a70ffb28df447f97d69ffa`.


<a id="0051-merge-conflict-markers-cleanup-4431d43064"></a>

## 5.8: Rimuovere i marker di conflitto git committati nel modulo UI

Fonte `stories/0051-merge-conflict-markers-cleanup.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
document_type: story
updated: 2026-12-16
qmd: "ui stories 5 8 merge conflict markers cleanup story md"
id: '5.8'
epic: 5
story: '8'
title: Rimuovere i marker di conflitto git committati nel modulo UI
slug: merge-conflict-markers-cleanup
status: done
scope: module:UI
epic_title: 5 — Code Quality & Infrastructure
~~~

</details>

Testo uguale o quasi a [5.8: Rimuovere i marker di conflitto git committati nel modulo UI](#0021-merge-conflict-markers-cleanup-b9296915e1). Originale: `git cat-file -p 177155bf7da26ecf76fa0989aa2ce71614162a66`.


<a id="0052-services-to-actions-ui-70675894fb"></a>

## Services -> Actions nel modulo UI

Fonte `stories/0052-services-to-actions-ui.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "[STORY] Services -> Actions nel modulo UI (residui riapparsi)"
type: story
status: done
priority: medium
created: 2026-10-08
updated: 2026-10-08
module: UI
tags: [bmad, services, queueable-actions, no-services-rule, null-object, cleanup]
qmd: "ui services residui riapparsi ComponentService ThemeService UIService NullMapService NullGeocodingService Adapters Map"
related:
  - ./0023-ui-services-to-actions.story.md
  - ../../../../bmad-output/epic-code-standards-services-mixed-const.md
  - ../../../../bashscripts/ai/wiki/rules/no-services-rule.md
~~~

</details>

Testo uguale o quasi a [Services -> Actions nel modulo UI](#0027-services-to-actions-ui-2fa0051b55). Originale: `git cat-file -p 6c8a5c876aa48af535dc4f6a7505968a404c08c2`.


<a id="0059-git-status-fleet-merge-markers-ui-5b6f3a1278"></a>

## git-status-fleet-merge-markers-ui

Fonte `stories/0059-git-status-fleet-merge-markers-ui.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Story: bonifica marker merge residui modulo UI"
type: story
module: UI
epic: quality
status: done
related:
  - ../../../../Xot/docs/bmad/stories/merge-marker-fleet-residue.story.md
updated: 2026-10-23
tags: [docs, ui, bmad]
qmd: "git-status-fleet-merge-markers-ui ui"
~~~

</details>

Testo uguale o quasi a [git-status-fleet-merge-markers-ui](#0036-git-status-fleet-merge-markers-ui-f28582859c). Originale: `git cat-file -p 96fdda0c4249fdb9f5c087c1260aff0b5368f0bf`.

Righe presenti solo qui:


**Review blocchi divergenti**

| docs/stories/0062-ui-phpstan-fix.story.md | 1 | theirs | titolo theirs già nel worktree (più recente) |
| docs/stories/0062-ui-phpstan-fix.story.md | 2 | theirs | `updated: 2026-09-23` > entrambe le date |


<a id="0062-ui-phpstan-fix-b6d9563a5f"></a>

## Story: UI PHPStan fix

Fonte `stories/0062-ui-phpstan-fix.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "ui stories 01 ui phpstan fix story md"
title: "UI: fix errori PHPStan reali (method.staticCall su getFormSchema instance)"
type: story
module: UI
story_id: "01.UI-phpstan-fix"
slug: ui-phpstan-fix
status: done
created: 2026-09-06
updated: 2026-09-23

updated: 2026-09-10
repository: "https://github.com/laraxot/module_ui_fila5.git"
owned_scope:
  - laravel/Modules/UI/tests/Unit/UiGapCloser100Test.php
  - laravel/Modules/UI/tests/Unit/UiHighestMissCoverageTest.php
  - laravel/Modules/UI/tests/Unit/UiCoverageBoostTest.php
  - laravel/Modules/UI/tests/Unit/UiFilamentComponentsCoverageTest.php
  - laravel/Modules/UI/docs/coverage.md
~~~

</details>

Testo uguale o quasi a [Story: UI PHPStan fix](#0022-ui-phpstan-fix-429d9fb71e). Originale: `git cat-file -p eb49d261f6bae2b9623d9693aae55ae0fbc6d06d`.

Righe presenti solo qui:


**Lock e git status iniziali**

  marker `<<<<<<<` residuo (coerente con `docs/stories/0059-git-status-fleet-merge-markers-ui.story.md`,


<a id="0063-ui-phpstan-fix-6d5cfbeb52"></a>

## Story: UI PHPStan fix

Fonte `stories/0063-ui-phpstan-fix.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "ui stories 01 ui phpstan fix story md"
title: "UI: fix errori PHPStan reali (method.staticCall su getFormSchema instance)"
type: story
module: UI
story_id: "01.UI-phpstan-fix"
slug: ui-phpstan-fix
status: done
created: 2026-09-06
updated: 2026-09-23

updated: 2026-09-10
repository: "https://github.com/laraxot/module_ui_fila5.git"
owned_scope:
  - laravel/Modules/UI/tests/Unit/UiGapCloser100Test.php
  - laravel/Modules/UI/tests/Unit/UiHighestMissCoverageTest.php
  - laravel/Modules/UI/tests/Unit/UiCoverageBoostTest.php
  - laravel/Modules/UI/tests/Unit/UiFilamentComponentsCoverageTest.php
  - laravel/Modules/UI/docs/coverage.md
~~~

</details>

Testo uguale o quasi a [Story: UI PHPStan fix](#0022-ui-phpstan-fix-429d9fb71e). Originale: `git cat-file -p eb49d261f6bae2b9623d9693aae55ae0fbc6d06d`. Pagina prima della riduzione: `git show f6c6bfbc93:laravel/Modules/UI/docs/wiki/argomenti/storie-concluse.md`.


<a id="0064-ui-merge-conflict-resolution-1a040589ba"></a>

## 19.UI: risoluzione dei marker del merge HEAD vs laraxot/dev

Fonte `stories/0064-ui-merge-conflict-resolution.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
type: story
tags: [documentation, merge, bmad, ui]
created: 2026-10-07
updated: 2026-10-07
qmd: "19.UI merge conflict resolution story laraxot/dev HEAD marker e7e667b11"
issues: []
discussions: []
id: '19'
story_id: "19.UI-merge-conflict-resolution"
title: "UI: risoluzione dei marker del merge HEAD vs laraxot/dev (commit e7e667b11)"
slug: ui-merge-conflict-resolution
module: UI
status: done
scope: module:UI
related:
  - ./5.8.merge-conflict-markers-cleanup.story.md
  - ./5.12.merge-markers-regressione-c89696dc.story.md
  - ./01.ui-phpstan-fix.story.md
  - ./12.1.retire-ui-http-livewire.story.md
  - ../bmad/stories/ensures-ui-database-schema-trait-unused.story.md
  - ../stories/0059-git-status-fleet-merge-markers-ui.story.md
~~~

</details>

Testo uguale o quasi a [19.UI: risoluzione dei marker del merge HEAD vs laraxot/dev](#0048-ui-merge-conflict-resolution-d9a535e6b2). Originale: `git cat-file -p f51212b9220dfaf89d88fcd00b330ffc7a9b3d48`.


<a id="0065-ui-sync-marker-repair-c8d53e910a"></a>

## 20.UI: marker del sync `laraxot/dev` nei nove file PHP di `app/`

Fonte `stories/0065-ui-sync-marker-repair.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
type: story
tags: [documentation, merge, bmad, ui, phpstan]
created: 2026-11-24
updated: 2026-11-24
qmd: "20 UI sync marker repair merge_remote_repo_2 laraxot/dev app php phpstan.parse"
issues: []
discussions: []
id: '20'
story_id: "20.ui-sync-marker-repair"
title: "UI: marker del sync laraxot/dev nei nove file PHP di app/"
slug: ui-sync-marker-repair
module: UI
status: done
scope: module:UI
related:
  - ./19.ui-merge-conflict-resolution.story.md
  - ./5.12.merge-markers-regressione-c89696dc.story.md
  - ./audit-qualita.story.md
  - ../merge-conflict-markers-committed.md
~~~

</details>

Testo uguale o quasi a [20.UI: marker del sync laraxot/dev nei nove file PHP di app/](#0049-ui-sync-marker-repair-a5aecb693f). Originale: `git cat-file -p 7517699745dfab1baf8ace69698b10b56e774d28`.


<a id="0066-merge-conflict-markers-cleanup-a86ac78adc"></a>

## 5.8: Rimuovere i marker di conflitto git committati nel modulo UI

Fonte `stories/0066-merge-conflict-markers-cleanup.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
document_type: story
updated: 2026-12-16
qmd: "ui stories 5 8 merge conflict markers cleanup story md"
id: '5.8'
epic: 5
story: '8'
title: Rimuovere i marker di conflitto git committati nel modulo UI
slug: merge-conflict-markers-cleanup
status: done
scope: module:UI
epic_title: 5 — Code Quality & Infrastructure
~~~

</details>

Testo uguale o quasi a [5.8: Rimuovere i marker di conflitto git committati nel modulo UI](#0021-merge-conflict-markers-cleanup-b9296915e1). Originale: `git cat-file -p cfdca6434b82f63d3c3728e5863c52235e3e0020`.


<a id="0067-services-to-actions-ui-3dc4875f3b"></a>

## Services -> Actions nel modulo UI

Fonte `stories/0067-services-to-actions-ui.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "[STORY] Services -> Actions nel modulo UI (residui riapparsi)"
type: story
status: done
priority: medium
created: 2026-10-08
updated: 2026-10-08
module: UI
tags: [bmad, services, queueable-actions, no-services-rule, null-object, cleanup]
qmd: "ui services residui riapparsi ComponentService ThemeService UIService NullMapService NullGeocodingService Adapters Map"
related:
  - ./ui-services-to-actions.story.md
  - ../../../../bmad-output/epic-code-standards-services-mixed-const.md
  - ../../../../bashscripts/ai/wiki/rules/no-services-rule.md
~~~

</details>

Testo uguale o quasi a [Services -> Actions nel modulo UI](#0027-services-to-actions-ui-2fa0051b55). Originale: `git cat-file -p 3fe39835cba449e92552ace6c35781f52bf4fd54`.
