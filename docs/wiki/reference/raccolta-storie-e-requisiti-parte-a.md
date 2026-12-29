---
title: "UI · Storie e requisiti parte a"
type: reference
qmd: "UI Storie e requisiti parte a indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
created: 2026-12-23
updated: 2026-12-24
---

# UI · Storie e requisiti parte a

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [UI — baseline BMAD e analisi completa](#0037-module-bmad-audit-2-story-2b3ba26235) · `stories/0037-module-bmad-audit-2.story.md`
- [Fix PHPStan Level 10 Errors in UI Module](#0038-phpstan-ui-fixes-story-a06c20085e) · `stories/0038-phpstan-ui-fixes.story.md`
- [UI: risoluzione dei marker del merge HEAD vs laraxot/dev (commit e7e667b11)](#19-ui-merge-conflict-resolution-story-a7c080ac3f) · `stories/19.UI-merge-conflict-resolution.story.md`
- [Niente testi fissi nelle Blade del modulo UI (multilingua it/en/de/es)](../../../../Geo/docs/wiki/reference/raccolta-storie-e-requisiti-parte-f.md#blade-i18n-no-hardcoded-text-story-b5a327b667) · `stories/blade-i18n-no-hardcoded-text.story.md`
- [Cookiebar visual audit and accessibility compliance](#cookiebar-visual-audit-story-087f2f3ec4) · `stories/cookiebar-visual-audit.story.md`
- [Riordino della docs del modulo UI](#docs-organization-ui-story-0d093498ca) · `stories/docs-organization-ui.story.md`
- [UI: studio del modulo e riordino degli ingressi docs](#docs-ui-studio-e-ingressi-story-9d1056730c) · `stories/docs-ui-studio-e-ingressi.story.md`
- [Componenti riusabili per card contenuti](#inbound-content-cards-story-9dcc25a253) · `stories/inbound-content-cards.story.md`
- [STORY  PHPStan zero errori: modulo UI](#phpstan-zero-errors-ui-story-085825b5c4) · `stories/phpstan-zero-errors-ui.story.md`
- [Via le traduzioni segnaposto dai file di lingua](../../../../Geo/docs/wiki/reference/raccolta-storie-e-requisiti-parte-f.md#placeholder-translations-cleanup-story-b8b56ad661) · `stories/placeholder-translations-cleanup.story.md`
- [Fix PSR-4 namespace, duplicate fixture and dead test enum in UI](#psr-4-naming-and-dead-code-story-bac30a8140) · `stories/psr-4-naming-and-dead-code.story.md`
- [STORY  Services -  Actions nel modulo UI (residui riapparsi)](#services-to-actions-ui-story-06e4a1e8bb) · `stories/services-to-actions-ui.story.md`
- [UI: contratto Filament, ritiro del Toast Livewire e copie risorte](#ui-filament-contract-and-livewire-retire-story-50e0ceb728) · `stories/ui-filament-contract-and-livewire-retire.story.md`
- [UI Module BMAD Setup](#ui-module-bmad-setup-story-57ebaa11f3) · `stories/ui-module-bmad-setup.story.md`

<a id="0037-module-bmad-audit-2-story-2b3ba26235"></a>

## UI — baseline BMAD e analisi completa

Fonte `stories/0037-module-bmad-audit-2.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
document_type: story
id: UI/module-bmad-audit-20260928
title: "UI — baseline BMAD e analisi completa"
status: ready-for-dev
module: UI
epic: module-governance
priority: P1
created: 2026-09-28
updated: 2026-12-16
references:
  - ../architecture/module-boundary.md
  - ../brainstorming/module-opportunities.md
  - ../epics/module-roadmap.md
qmd: "bmad audit story baseline analisi completa"
~~~

</details>

# Story — UI: baseline BMAD

Come manutentore del modulo UI, voglio una baseline BMAD verificabile, così da poter pianificare lavoro senza confondere ipotesi, WIP e comportamento osservato.

## Acceptance criteria

- [ ] Confermare API pubblica e confini con riferimenti a codice reale.
- [ ] Inventariare i flussi critici e collegarli a test Pest.
- [ ] Misurare PHPStan/Pest nel contesto stabile del modulo.
- [ ] Registrare dipendenze, rischi e decisioni nel modulo.
- [ ] Aggiornare lo stato reale in `docs/sprint-status.yaml`.

## Task

- [ ] Revisione architettura.
- [ ] Brainstorming con stakeholder.
- [ ] Decomposizione epic in story più piccole.
- [ ] Quality gate e second-brain write-back.


<a id="0038-phpstan-ui-fixes-story-a06c20085e"></a>

## Fix PHPStan Level 10 Errors in UI Module

Fonte `stories/0038-phpstan-ui-fixes.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
id: 1.4-phpstan-ui-fixes
title: Fix PHPStan Level 10 Errors in UI Module
module: UI
type: bugfix
priority: high
status: in_progress
created: 2026-10-01
updated: 2026-10-01
owner: kilo
tags: [phpstan, level-10, type-safety, test]
qmd: "1 4 phpstan ui fixes story"
~~~

</details>

# Story: Fix PHPStan Level 10 Errors in UI Module

## Context
UI module has test file errors referencing non-existent Ptv module.

## Errors to Fix

### 1. UI/tests/Feature/GroupColumnTest.php
- Line 336: Access to constant `Dip` on unknown class `Modules\Ptv\Enums\WorkerType`
- Line 343: Class `Modules\Ptv\Enums\WorkerType` not found
- Line 344: Call to method `getLabel()` on unknown class `Modules\Ptv\Enums\WorkerType`

## Acceptance Criteria
- [ ] All PHPStan errors in UI module resolved
- [ ] `phpstan analyse Modules/UI --memory-limit=-1` passes with 0 errors
- [ ] Tests pass: `pest --test-directory=Modules/UI/tests Modules/UI/tests`
- [ ] Code style: `pint --test --dirty Modules/UI`
- [ ] Docs updated in `Modules/UI/docs/`

## Implementation Notes
- Ptv module doesn't exist - either remove test or mock the enum
- If test is for demonstration, use a local test enum instead

## Definition of Done
- PHPStan clean on UI module
- All tests pass
- Docs updated
- Story marked complete in BMAD


<a id="19-ui-merge-conflict-resolution-story-a7c080ac3f"></a>

## UI: risoluzione dei marker del merge HEAD vs laraxot/dev (commit e7e667b11)

Fonte `stories/19.UI-merge-conflict-resolution.story.md` · stato done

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
  - ./01.UI-phpstan-fix.story.md
  - ./12.1.retire-ui-http-livewire.story.md
  - ../bmad/stories/ensures-ui-database-schema-trait-unused.story.md
  - ../bmad/stories/git-status-fleet-merge-markers-ui.story.md
~~~

</details>

Testo uguale o quasi a [19.UI: risoluzione dei marker del merge HEAD vs laraxot/dev](../argomenti/storie-concluse.md#0048-ui-merge-conflict-resolution-d9a535e6b2). Originale: `git show f6c6bfbc93:laravel/Modules/UI/docs/wiki/reference/raccolta-storie-e-requisiti-parte-a.md`.

Righe presenti solo qui:


**19.UI: risoluzione dei marker del merge HEAD vs laraxot/dev**


**Docs: marker `.md` risolti (7 file)**

| `docs/archive/mcp_integration.md` | stesso testo con `base_predict_fila3_mono` o `base_<nome progetto>_fila5_mono` | scelta la versione agnostica; aggiunta nota di collegamento ai duplicati |

**Residui diff3 trovati oltre l'elenco noto (6 file)**

| `docs/filament_components.md` | coda base con un link duplicato | rimossa la coda; tolti 5 link a path inesistenti (`docs/rules`, `project_docs`) |
| `docs/convenzioni_naming_campi.md` | due code base duplicate | rimosse; tolti link a `docs/api` e `docs/database/best-practices.md` (inesistenti); link alla versione corretto in `./convenzioni-naming-campi.md` |

**Indice e duplicati**

- `docs/archive/bugfix-icons-missing.md` e `docs/archive/mcp_integration.md` collegati ai duplicati in `docs/` e `docs/legacy/`; nessun file cancellato o rinominato.


<a id="blade-i18n-no-hardcoded-text-story-b5a327b667"></a>

## Niente testi fissi nelle Blade del modulo UI (multilingua it/en/de/es)

Fonte `stories/blade-i18n-no-hardcoded-text.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Niente testi fissi nelle Blade del modulo UI (multilingua it/en/de/es)"
type: story
status: implemented
module: UI
updated: 2026-10-30
tags: [i18n, blade, multilingua]
~~~

</details>

# Niente testi fissi nelle Blade del modulo UI

## Scopo

Il sito risponde in italiano, inglese, tedesco e spagnolo: un testo scritto dentro una Blade esce uguale in ogni lingua. Il `fallback_locale` e' `it`, quindi una chiave mancante in `en`/`de`/`es` non da' errore e mostra l'italiano.

## Regola operativa

- Ogni testo visibile passa da `{{ __('ui::contesto.collezione.chiave.tipo') }}`: cinque elementi, dove `contesto` e' il nome del file lingua e `tipo` il genere di testo (`label`, `title`, `description`, `placeholder`, `tooltip`, `helper_text`, `message`, `aria_label`, `alt`; [regola 008](../../../../../docs/wiki/rules/008-translation-5-level-protocol.md)). Mai la frase come chiave: nessun file la traduce, e il traduttore ignora `['default' => ...]`.
- La stringa va in `Modules/UI/lang/{it,en,de,es}/<contesto>.php`, con le stesse chiavi e gli stessi `:parametri` nelle quattro lingue. `it` e' l'originale; `en`, `de`, `es` sono traduzioni vere. Se l'originale era inglese, `en` lo conserva e `it` e' la traduzione.
- Vale anche per `aria-label`, `placeholder`, `title`, `alt`, per i default testuali di `@props` e, in PHP, per `->label()`, `->placeholder()`, `->tooltip()`, `->helperText()`.
- Frasi con variabili: segnaposto `:param` e `trans_choice` per i plurali; il markup resta nella Blade e la frase si spezza solo dove serve.
- Link a pagine CMS: niente `href="/it/..."`, niente `url('/...')`, niente nomi di rotta inventati per pagina. Si usa la rotta generica della shell Folio, `route('container0.view', ['container0' => 'area-personale', 'slug0' => 'notifiche'])`: il prefisso lingua lo aggiunge Folio. L'indice ha un nome diverso per tema (`container0` in Two e Meetup, `container0.index` in Sixteen e TwentyOne): una vista di modulo condivisa tra temi usa `view` oppure riceve l'URL dal chiamante. I nomi Folio veri (`home`, `login`, `logout`) restano validi.
- Non sono errori: marchi e nomi propri, sigle, numeri, valori che arrivano dal modello o dal CMS, `alt=""` decorativo.

## Cosa e' stato fatto

- Rilevatore `bashscripts/tools/i18n/find-hardcoded-blade-text.py` sul modulo: da 2.685 occorrenze in 192 file a 135 in 50 file (stesso strumento, commit di partenza contro stato attuale).
- Oltre 180 Blade convertite: blocchi CMS (hero, CTA, blog, sezioni di funzioni, header, galleria, newsletter, listini, statistiche, testimonianze, appuntamenti, documenti, materiali, idoneita', dashboard paziente, notifiche, profilo), componenti `ui/`, `filament/` e `livewire/`. Portati a `__()` anche i default testuali di `@props` e i `?? 'Testo'`.
- Creati 24 file lingua per ognuna delle quattro lingue, circa 860 chiavi per lingua: 21 di blocchi (`blocks_hero`, `blocks_cta`, `blocks_blog`, `blocks_feature_sections`, `blocks_header`, `blocks_gallery`, `blocks_newsletter`, `blocks_newsletter_archivied`, `blocks_appointments`, `blocks_documents_list`, `blocks_educational_materials`, `blocks_eligibility_checker`, `blocks_notifications_list`, `blocks_patient_dashboard`, `blocks_pricing`, `blocks_pricing_plans`, `blocks_slider`, `blocks_stats`, `blocks_testimonials`, `blocks_user_profile`, `blocks_demo_shared`) e 3 di componenti (`components_ui`, `components_shell`, `components_common`).
- Completati de/es nei file condivisi per le chiavi usate dalle Blade: `auth`, `components`, `datepicker`, `interactive_map`, `navigation`, `redirect`, `services`, `stepper`, `studio-selector`, `widgets`.
- Scelte: gli originali italiani restano identici in `it`; gli originali inglesi (demo Tailwind) sono identici in `en`; il riempitivo latino e' uguale in tutte le lingue; le date demo seguono il formato di ogni lingua; le frasi spezzate dal markup sono scritte perche' la coda resti valida; i parametri sono `:plan`, `:price`, `:count`, `:company`, `:number`.

## Residui dichiarati (135 occorrenze)

| Categoria | N |
|---|---:|
| Direttive Blade e frammenti Alpine (`@error`, `@csrf`, `@svg`, `@teleport`, ...): falsi positivi | 40 |
| Nomi di persona nei blocchi demo (autori, testimonianze) | 37 |
| Riempitivo latino (lorem ipsum), senza lingua | 31 |
| Marchi (social, loghi di clienti demo) | 10 |
| Segnaposto e scaffold di sviluppo | 6 |
| Codice valuta `USD` | 4 |
| Nomi di file in pannelli di codice demo | 4 |
| Luogo (nome proprio) in un annuncio demo | 3 |

Testi in PHP (`->label()` e simili): non cercati in questa campagna sul modulo, quindi non toccati.

## Limiti

- Nessuna verifica a video: chiavi e compilazione sono controllate in modo statico.
- In `blocks_pricing_plans`, `blocks_stats` e `blocks_testimonials` i valori `it` erano l'originale inglese dei demo Tailwind. Sono stati tradotti (148 valori: 100, 44 e 4) con `:parametri` ed entita' `&nbsp;` invariati; restano uguali il lorem ipsum, che e' segnaposto in tutte le lingue, e i nomi di piano che sono nomi di prodotto (Enterprise, Hobby, Premium, Scale, Starter, Startup, Team).
- Alcuni file `de` preesistenti contengono ancora voci in italiano, non sovrascritte; alcune chiavi preesistenti hanno quattro elementi invece di cinque e non sono state rinominate.
- Verifica del 2026-10-30: PHPStan sui moduli senza errori, compilazione Blade dei file convertiti senza errori, nessuna chiave usata dalla campagna manca in `it`, `en`, `de`, `es`.

## Riferimenti

Metodo e regola completa: [story del tema Two](../../../../Themes/Two/docs/stories/blade-i18n-no-hardcoded-text.story.md); protocollo a cinque elementi: [regola 008](../../../../../docs/wiki/rules/008-translation-5-level-protocol.md). Il dettaglio per file e' nel repo privato di audit.

## Seguito: forma delle chiavi

Le chiavi a 2-3 segmenti create da questa campagna sono state in parte portate a `ns::file.collezione.chiave.tipo`: **62 chiavi spostate** in questo proprietario (stesso testo, tutte le lingue, usi riscritti, nessun uso della vecchia chiave rimasto). La frase sui «tre o quattro elementi» qui sopra descrive lo stato precedente: le chiavi rimaste a 3-4 elementi non sono state verificate una per una; la misura assoluta, lo strumento e i residui sono in [la story di Lang](../../../../Lang/docs/bmad/stories/translation-key-shape-rekey.story.md).

## Chiavi mancanti colmate

Il controllo statico `bashscripts/tools/i18n/check-blade-keys.php` (solo `Modules/UI`, 300 Blade, 2.909 usi) segnalava 36 chiavi distinte usate dalle Blade e assenti dai file lingua, tutte anteriori alla campagna. Una chiave assente mostra la chiave grezza (o l'italiano, se manca solo in `en`/`de`/`es`).

| Lingua | Prima | Dopo |
|---|---:|---:|
| `it` | 14 | 0 |
| `en` | 17 | 2 |
| `de` | 23 | 2 |
| `es` | 36 | 2 |

Aggiunti i valori alle chiavi cosi' come le usano le Blade (nessuna rinominata, nessuna Blade toccata). Le chiavi a 3-4 elementi di `studio_selector`, `widgets.user-calendar`, `aws_test` e `pages.s3test` restano nella forma gia' in uso.

| Chiave (famiglia) | Blade | File lingua toccati |
|---|---|---|
| `ui::studio_selector.*` (11) | `ui/studio-selector` | `studio_selector.php` nuovo in `it`, `en`, `de`, `es` |
| `ui::widgets.user-calendar.*` (3) | `filament/widgets/user-calendar` | `widgets.php` in `it`, `en`, `de`, `es` |
| `ui::auth.profile.*`, `ui::auth.logout.cancel_button` (10) | `components/blocks/change_password` | `auth.php` in `de` (requisiti password) e `es` |
| `ui::components.state_icons.no_transitions` | `components/ui/state-icons-split` | `components.php` in `de`, `es` |
| `ui::aws_test.no_results` | `awstest`, `test-results` | `aws_test.php` nuovo in `en`, `de`, `es` (in `it` c'era gia') |
| `ui::pages.s3test.*` (2) | `filament/clusters/test/pages/s3test` | `pages.php` nuovo in `es` |
| `ui::opening_hours.*` (6) | `filament/forms/components/opening-hours-field` | `opening_hours.php` nuovo in `es` |

Note sui valori: `it` e' l'italiano naturale (nessuna Blade aveva un testo di riserva); `en`, `de`, `es` sono traduzioni, con `:studio_name` e `:count` invariati. `doctors_count` e' letto con `trans_choice` e usa il formato `{1} ...|[2,*] ...`. Per `studio_selector` in `es` la parola e' «clinica» e in `de` «Praxis», come nel `studio-selector.php` esistente.

Restano 2 chiavi, fuori dal perimetro di questa passata (non sono in `Modules/UI/lang`): `user::login.page.title` e `user::login.page.subtitle`, usate da `components/layouts/auth-split` e assenti in `en`, `de`, `es` del modulo User.

Da sapere, non toccato: `de/auth.php` ha ancora in italiano `register.*`, la maggior parte di `profile.*` (anche `update_password`, usata da `change_password`), `user_dropdown.*` e `logout.*` (il controllo le conta come presenti perche' la chiave esiste); `en/studio-selector.php` e `de/studio-selector.php` hanno ancora in italiano le voci `actions`, `empty`, `fields`, `accessibility`. Il controllo e' euristico e non cerca chiavi costruite a runtime; nessuna pagina e' stata guardata in un browser.

### Passata 2026-10-30 (sessione 97f16a39, i18n-geo-ui: UI)

Scanner `Modules/UI`: prima 162 occorrenze in 57 file (126 text, 9 attr, 3 route-page-name, 24 route-unknown), dopo 162 in 57 file: nessuna Blade toccata, ogni voce valutata.

- Falsi positivi dello scanner (nessun testo da tradurre): direttive Blade e frammenti Alpine (`@error`, `@csrf`, `@method`, `@svg`, `@teleport`, `@break @case`, `, 'disabled': currentStep` in `stepper`, `aria-label` con `getDayAriaLabel(day)` e con `@js(__('ui::auth.navigation.*'))`).
- Demo Tailwind lasciate: nomi di persona e di luogo («San Francisco, CA»), lorem ipsum, `USD`, marchi (Facebook, Twitter, WhatsApp, loghi `alt` Tuple/Mirage/StaticKit/Transistor/Workcation), nomi di file nei pannelli di codice.
- Scaffold: `index` («Hello World»), `layouts/master` («Module UI»), `components/nav-link` («nav-link»), `filament/table/collapsible-row-content` («AAAAAAA»), `filament/widgets/stat-with-icon` («BBB», la Blade non compila gia' prima: la corregge un altro agente).
- Non toccate per decisione dell'utente: 24 `route-unknown` e 3 `route-page-name` (`profile.edit` in `patient_dashboard`, `user_profile`, `ui/app/header`).
- Controlli: `check-blade-keys` su `Modules/UI`: restano 2 chiavi mancanti, entrambe `user::login.page.*` (modulo User); le altre erano gia' state colmate dalla sezione «Chiavi mancanti colmate» qui sopra (task `ui-missing-lang-keys`), non da questa passata.
- Non verificato: il confronto `en == it` sulle 944 chiavi usate dalle Blade trova 173 (en), 169 (de) e 157 (es) valori uguali all'italiano; la gran parte e' lorem ipsum, nomi di prodotto o termini uguali (Blog, Video, Logo); le voci italiane vere in `de/auth.php` sono gia' elencate sopra e non sono state toccate.


<a id="cookiebar-visual-audit-story-087f2f3ec4"></a>

## Cookiebar visual audit and accessibility compliance

Fonte `stories/cookiebar-visual-audit.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: ui-audit-story
title: Cookiebar visual audit and accessibility compliance
status: todo
links:
  github_issue: 0
  module: UI
  related_stories:
    - ui-module-bmad-setup.story.md
    - phpstan-cleanup-ui.story.md
created: 2026-10-14T13:36:00Z
updated: 2026-10-14T13:36:00Z
~~~

</details>

# Cookiebar Visual Audit

## Objective

Audit the `ui/cookiebar.blade.php` component for visual quality, accessibility, and compliance with cookie consent regulations (GDPR/LDMA).

## Current State

File: `laravel/Modules/UI/resources/views/components/ui/cookiebar.blade.php`

Issues identified:
- Inline `<script>` and `<style>` tags violate Livewire/Blade component isolation
- No `prefers-reduced-motion` media query support
- Auto-hide on scroll is jarring and may confuse users with motor impairments
- No focus management for keyboard navigation
- The `acceptText`, `rejectText`, `customizeText` props use `__()` but the default strings are hardcoded Italian
- Missing `role="dialog"` and `aria-live` for screen readers
- Cookie preference state not persisted in a testable way (`$wire.acceptAllCookies()` called but the Livewire method may not exist)
- No test coverage for the component (see `ComponentFilesExistTest` only checks existence)

## Actors Affected

- **All visitors**: First thing seen on the front-of-house web properties (customer QR menu, waiter portal, public pages)
- **Privacy officers**: Must verify GDPR/LDMA compliance before go-live

## Acceptance Criteria

- [ ] Remove inline `<script>`: move to a dedicated JS module or Livewire `wire:ignore`
- [ ] Remove inline `<style>`: use Tailwind classes (already mostly done) with `@layer components`
- [ ] Add `prefers-reduced-motion: reduce` to the scroll hide/show animation
- [ ] Add `role="dialog" aria-live="polite"` and `aria-label` for screen readers
- [ ] Ensure all buttons are reachable via Tab and have visible focus rings (`focus:ring-2`)
- [ ] Verify `$wire.acceptAllCookies()`, `$wire.rejectAllCookies()`, `$wire.showCookiePreferences()` methods exist on the parent Livewire component
- [ ] Add a Pest feature test that renders the cookiebar and asserts the presence of accept/reject buttons
- [ ] Default strings should use translation keys consistently, not hardcoded Italian

## Implementation Notes

- The cookiebar is rendered on FO web pages (Folio routes). No Filament admin usage.
- Related: the cookie policy URL should be configurable from `CompanyConfig` or the Cms module's settings.
- Consider using the `a11y-accessibility` MCP server for automated accessibility checking.

## Related Links

- Component: `Modules/UI/resources/views/components/ui/cookiebar.blade.php`
- Test: `Modules/UI/tests/Feature/ComponentFilesExistTest.php`
- Convention: `bashscripts/docs/prompts/55-md-conventions.md`


<a id="docs-organization-ui-story-0d093498ca"></a>

## Riordino della docs del modulo UI

Fonte `stories/docs-organization-ui.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Riordino della docs del modulo UI"
type: story
status: partial
created: 2026-10-20
updated: 2026-10-20
module: UI
tags: [docs, ui, bmad, riordino, gitignore, maiuscole, frontmatter]
qmd: "ui docs riordino coppie maiuscole superseded gitignore story phpstan radice docs versionate frontmatter minimo indice canonico 00-INDEX vuoti"
related:
  - ../00-INDEX.md
  - ./docs-ui-studio-e-ingressi.story.md
  - ./phpstan-test-wave-ui.story.md
  - ../../../Lang/docs/stories/docs-organization-lang.story.md
  - ../../../../../bashscripts/docs/modular-bmad-story-policy.md
  - ../../../../../bashscripts/docs/prompts/44-module-docs-continuous.md
~~~

</details>

# Riordino della docs del modulo UI

## Richiesta
Fase BMAD documentazione (lane DOCS, UI, ultimo dei tre moduli). Ordine permanente dell'utente: riordinare di continuo le docs di moduli e temi. Perimetro: solo file `.md`, la loro organizzazione e `docs/.gitignore`. Nessun codice, nessun commit.

## Analisi
- `docs/.gitignore` aveva `phpstan*` (riga 214) con la negazione `!stories/phpstan-*.story.md` (riga 216): le story in `stories/` erano visibili, quelle fuori da `stories/` no. Il `.gitignore` radice del modulo non e' stato toccato.
- Un'altra sessione lavora sulla radice della docs di UI: ha cancellato `readme.md` e `bmad/readme.md`, creato `readme-legacy-snapshot.md` e un `INDEX.md` non tracciato che si dichiara canonico. Questi file non sono stati toccati e spiegano parte della differenza nei numeri sotto (le coppie `readme.md`/`README.md` sono sparite da sole).
- 305 dei 483 `.md` hanno 0 byte.

## Modifiche
- **`docs/.gitignore`**: aggiunta `!phpstan-*.story.md` subito dopo la regola esistente. Prova con `git check-ignore -v -n` e con l'exit code:
  - prima: `docs/phpstan-test-wave-ui.story.md` e il path ipotetico `docs/phpstan-ipotetica-lcu.story.md` coperti da `docs/.gitignore:214:phpstan*` (exit 0, ignorati); `docs/stories/phpstan-ipotetica-lcu.story.md` gia' riabilitato da `:216`.
  - dopo: gli stessi due path risolvono su `docs/.gitignore:218:!phpstan-*.story.md` (exit 1, visibili). `docs/phpstan-ipotetica-lcu.md` (non story) e `docs/phpstan/x.md` restano ignorati, come voluto.
- **Gemelli per maiuscole**: canonico = nome minuscolo (eccezioni `README.md`, `AGENTS.md`, `00-INDEX.md`; per `INDEX.md`/`index.md` nelle sottocartelle, chi ha piu' riferimenti entranti). 7 gemelli marcati `status: superseded` con `superseded_by` (corpo invariato), tra cui la story `bmad/stories/STORY-UI-TABLE-LAYOUT-ENUM-TRANSLATIONS.md` (identica per sha256 al gemello minuscolo; due riferimenti entranti, quindi non cancellata, e le story non si cancellano mai). 1 gia' superseded (`00-index.md`). Nessuna cancellazione: nessun gemello aveva zero riferimenti con corpo equivalente.
- **Frontmatter minimo** (title, type, status: draft, created, updated, module, tags) a 38 file senza, corpo invariato. Escluso `index.md` (famiglia degli indici in lavorazione altrove).
- **Indice**: `00-INDEX.md` aggiornato con i conteggi reali e la sezione "Riordino della docs"; corretta la frase "non esiste `index.md`" (esiste, 2 righe).

## Verifica
Stesso script di misura di Lang e Cms (Python proprio, salta code fence e code span, controprova su cartella di prova), stessi criteri prima e dopo.

| Misura | Prima | Dopo |
|---|---|---|
| File `.md` | 484 | 484 (con questa story; l'altra sessione ha tolto `readme.md` e `bmad/readme.md` e aggiunto `readme-legacy-snapshot.md`) |
| `.md` nella radice di `docs/` | 223 | 223 |
| Coppie di path solo per maiuscole (gruppi) | 15 | 13 |
| Nomi con data o suffisso numerico | 0 | 0 |
| Non vuoti senza frontmatter | 40 | 1 (`index.md`, escluso) |
| `.md` di 0 byte | 305 | 305 |
| Link relativi rotti | 313 | 275 |
| File con marker di conflitto | 0 | 0 |
| `.md` ignorati e non tracciati | 0 | 0 |

Dei 15 gruppi iniziali, 2 sono spariti per la cancellazione di `readme.md` e `bmad/readme.md` fatta dall'altra sessione (verificato: `git ls-files` ha entrambe le coppie `README.md`/`readme.md`), 0 per la mia lane; i 7 gemelli marcati restano come path. Il calo dei link rotti (313 a 275) e' in parte dell'altra sessione: il mio lavoro non ha toccato link. Controprova degli zeri: marker con `rg -P` e `/bin/grep -E`; nomi datati con una regex indipendente (`find | grep -E`); 0 byte con `find -size 0` (305 nei due metodi).

## Decisioni
- Stessa regola di Lang e Cms: canonico minuscolo, gemello superseded, cancellazione solo con zero riferimenti.
- Non ho toccato `INDEX.md`, `index.md`, `readme-legacy-snapshot.md` e le cancellazioni dell'altra sessione.

## Aperto
- **Due indici che si dichiarano canonici**: `00-INDEX.md` (contratto docs e ordine dell'utente) e `INDEX.md` non tracciato con `status: canonical`. Va deciso quale resta; l'altro deve rimandare.
- **Coppie divergenti** (decisione dell'owner): `bmad/00-index.md` (9.9 KB) contro `bmad/00-INDEX.md` (3.5 KB); `wiki/00-index.md` contro `wiki/00-INDEX.md`; `wiki/agents.md` contro `wiki/AGENTS.md`; `wiki/INDEX.md` contro `wiki/index.md`.
- **305 `.md` di 0 byte**: un file vuoto non e' documentazione ma e' tracciato e a volte referenziato (`filament/ListRecords.md` e `filament/listrecords.md` sono entrambi vuoti). Serve la decisione sul destino prima di cancellarli (regola: zero riferimenti, due metodi).
- **Radice di `docs/`**: restano 223 `.md`. Nessuno strumento del repo sposta file tra cartelle riscrivendo i riferimenti.
- **Link rotti**: la riparazione e' dello strumento in lavorazione in un'altra sessione; qui nessun `--fix`.


<a id="docs-ui-studio-e-ingressi-story-9d1056730c"></a>

## UI: studio del modulo e riordino degli ingressi docs

Fonte `stories/docs-ui-studio-e-ingressi.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "UI: studio del modulo e riordino degli ingressi docs"
type: story
status: done
created: 2026-10-14
updated: 2026-10-14
module: UI
tags: [docs, organizzazione, ui, bmad, link]
related: [bmad-output/stories/docs-organization/README.md, bmad-output/docs-architecture/module-theme-docs-contract.md, laravel/Modules/Fixcity/docs/stories/dcp-56-organizzazione-docs-moduli-e-temi.story.md]
qmd: "ui docs studio ingressi readme 00-INDEX architecture verifica link rotti pest phpstan"
~~~

</details>

# UI: studio del modulo e riordino degli ingressi docs

Fase BMAD: documentazione e qualita' (DOC-010 e DOC-002 del piano `bmad-output/stories/docs-organization/`).

## Richiesta

Studiare il codice di `laravel/Modules/UI`, confrontarlo con `docs/` e correggere gli ingressi con soli fatti verificati. Misure di
partenza dell'audit: 294 file `.md`, 96% dei link rotti, nessun `index.md`.

## Analisi

- Il contratto vuole `00-INDEX.md` come indice canonico: UI lo aveva, ma linkava `schema/` (cartella inesistente alla radice di
  `docs/`). Il `README.md` era un elenco di tre link. Non va creato un `index.md`.
- Il modulo e' un kit di primitive: 17 colonne, 19 campi form, 14 blocchi, 12 widget, 6 Actions, 3 modelli piu' `BaseModel`, nessuna
  Resource CRUD, rotte vuote. Consumato da Activity, Blog, Cms, Media, User, Xot.
- La mappa del codice `bmad/architecture.md` e' la migliore descrizione disponibile ma aveva 7 punti superati (cartella `app/Services`
  inesistente, `resources/lang` inesistente, 15 colonne invece di 17, 11 widget invece di 12, PHPStan e Pest "non eseguiti").
- Link: misurati con `--busy-minutes 0` (con il filtro di default il tool salta i file toccati da meno di 10 minuti e sottostima: 4 eventi
  contro 1522). Cause dei 1522 eventi in 159 file: 1255 file del modulo che non esistono (di cui 891 in `_archive/INDEX.md`, un elenco
  generato che punta a sottocartelle sparite), 122 verso docs di altri moduli o temi (soprattutto `Themes/docs/shared-components/`, che
  non esiste), 84 verso `docs/` della radice del repo, 47 fuori dal modulo, 14 verso directory inesistenti.
- Altri difetti: `bmad/purpose.md` e `wiki/purpose.md` hanno lo stesso corpo; `wiki/log.md` era citato da 3 file e non esisteva;
  `investigation/ui-investigation.md` aveva YAML non valido (`#XXX` non quotato); `bmad/architecture.md` ha la chiave `title` doppia;
  `bmad/stories/schema-org-reusable-components.story.md` contiene marker di merge; `laravel/Modules/UI/README.md` (fuori da `docs/`) ha
  marker di merge non risolti e `ARCHITECTURE.md` e `GETTING_STARTED.md` hanno segnaposto `$MOD`.

## Modifiche (solo in `laravel/Modules/UI/docs/`)

| File | Modifica |
|---|---|
| `00-INDEX.md` | tolto `schema/`; directory classificate (canoniche, evidence, legacy); ingressi duplicati dichiarati; stato misurato |
| `README.md` | da elenco di link a identita', ownership, contenuto con conteggi, quick start, limiti |
| `decision-log.md` | voce 2026-10-14 in testa |
| `wiki/log.md` | nuovo, con la voce del giorno |
| `wiki/purpose.md`, `bmad/architecture.md` | in coda sezione "Verifica del 2026-10-14", testo originale intatto |
| `investigation/ui-investigation.md` | YAML valido e `status: stale` con motivo |

Non toccati: `stories/` altrui, `bmad/` (resto), `wiki/` (resto), `_archive/`, nessun file di codice, nessun `--fix` ne' `--annotate` del tool
(`--annotate` agisce su tutta la cartella e non ha filtro per file: 1522 link in 159 file).

## Verifica

```
phpstan analyse Modules/UI                      exit 0
pest Modules/UI/tests (sqlite :memory:)         Tests: 16 failed, 1 risky, 109 skipped, 218 passed (713 assertions), 99.24s
   falliti: GroupColumnTest (3), OpeningHoursColumnTest (1), GetUserDataActionTest (7), UiBasePolicyBehaviorTest (1),
            UiFilamentComponentsCoverageTest (1), UiGapCloser100Test (1), UiRemainingCoverage100Test (2); cause non indagate
   saltati: 84 per "DB ui (themes/categories) non disponibile"
php artisan module:list                          [Enabled] UI
```

Link non risolti sui file toccati (dry-run, `--by-name`, `--busy-minutes 0`, eventi `unresolved`, prima -> dopo): `00-INDEX.md` 1 -> 0 e
`README.md` 1 -> 0 (entrambi il link a `schema/`); `decision-log.md`, `wiki/log.md`, `wiki/purpose.md`, `bmad/architecture.md`,
`investigation/ui-investigation.md` e questa story 0 -> 0. Totale del perimetro 1522 -> 1518 (2 in meno sono i miei, gli altri 2 vengono da altre
passate nello stesso periodo). I rimanenti 1518 sono in file che non ho toccato.

## Decisioni

- Un solo ingresso: `00-INDEX.md`; gli indici di `wiki/` e `bmad/` restano, dichiarati legacy.
- Le verifiche si aggiungono in coda ai documenti altrui, non si riscrivono le loro righe.
- Nessuna annotazione in massa: serve un filtro per file nel tool prima di usare `--annotate` su 159 file.

## Aperto

1. Cause dei 16 test falliti e dei 109 saltati: serve un database `ui` di scratch.
2. Marker di merge in `laravel/Modules/UI/README.md` e in `docs/bmad/stories/schema-org-reusable-components.story.md`.
3. Riordino dei 4 indici di `wiki/` e dei 4 di `bmad/` (DOC-004).
4. `_archive/INDEX.md`: 891 link a sottocartelle inesistenti, da rigenerare o marcare superseded.
5. Il tool dovrebbe accettare `--file` per `links --annotate`.


<a id="inbound-content-cards-story-9dcc25a253"></a>

## Componenti riusabili per card contenuti

Fonte `stories/inbound-content-cards.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
id: IM-UI-001
title: "Componenti riusabili per card contenuti"
type: story
module: UI
epic: "II Contenuti pilota"
status: backlog
priority: P1
owner: module:UI
scope: "laravel/Modules/UI/docs/"
created: 2026-10-15
updated: 2026-10-15
tags: [bmad, ui, card, wcag]
qmd: "card articolo evento CTA accessibile riuso UI"
related: [IM-BLOG-004, IM-CMS-001, IM-SIXTEEN-001]
issues: []
discussions: []
~~~

</details>

# Componenti riusabili per card contenuti

## Richiesta / scopo
Come lettore voglio distinguere rapidamente articolo, evento, data, stato e azione primaria in una card accessibile.

## Acceptance Criteria
- [ ] La card riusa dati Article e non contiene query o regole dominio.
- [ ] Il link ha nome accessibile, focus visibile e target prevedibile.
- [ ] La resa non dipende da font pesanti, colore solo o animazioni.
- [ ] Il componente funziona nei temi owner senza duplicare markup inutilmente.

## Tasks / Subtasks
- [ ] Verificare componenti UI esistenti prima di aggiungere codice.
- [ ] Documentare contratto dati minimo.
- [ ] Coprire mobile, zoom e prefers-reduced-motion.

## Owned File / Module Scope
UI docs/componenti riusabili; nessun dominio Blog.

## Testing / Verifica
Blade/view cache, audit WCAG manuale e snapshot solo se già convenzionale.

## Dipendenze
IM-BLOG-002.


<a id="phpstan-zero-errors-ui-story-085825b5c4"></a>

## STORY  PHPStan zero errori: modulo UI

Fonte `stories/phpstan-zero-errors-ui.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "[STORY] PHPStan zero errori: modulo UI"
type: story
status: done
priority: low
created: 2026-10-28
updated: 2026-10-28
tags: [phpstan, ui, typecoverage, pest, bmad, swarm]
related:
  - "./phpstan-zero-errors-ui.dev.md"
  - "../../../../../docs/stories/all-modules-phpstan-zero-errors.story.md"
~~~

</details>

# Story: PHPStan zero errori: modulo UI

## User Request

Swarm PHPStan (2026-10-28): zero errori in `UI` (2 di baseline).

## Analysis

Una sola causa: `typeCoverage.paramTypeCoverage`, soglia 99 % **di progetto** (non di modulo). Il parametro non tipizzato era `$column` nella closure di `array_map` in `EventColumnTest` e `OrganizationColumnTest`, che verifica la proiezione `fields([...])` delle colonne schema.org. `GroupColumn::getFields()` dichiara `array<Column>` → il parametro e' `Filament\Tables\Columns\Column`.

## Result (verificato 2026-10-28)

- `phpstan analyse Modules/User Modules/Gdpr Modules/UI` → UI **2 → 0**; full-tree: 0 errori in UI e nessun `paramTypeCoverage` nell'albero.
- `php -l` pulito. **Pest non eseguito** (`.env.testing` = MySQL); la modifica e' solo un tipo nativo su una closure.

## Acceptance Criteria

- [x] 0 errori PHPStan in `Modules/UI`
- [x] Nessun `@phpstan-ignore`, baseline o modifica a `phpstan.neon`; nessun file cancellato
- [ ] Pest `EventColumnTest` / `OrganizationColumnTest` in sqlite
- [ ] Commit (il modulo e' in un rebase interattivo dell'utente: nessun commit fatto)

## Decisioni aperte

- `EventColumnTest` e `OrganizationColumnTest` differiscono solo per classe, nomi e numeri attesi: candidati a un dataset Pest unico (non fatto: fuori dallo scopo degli errori).
- `.md` con suffisso numerico nel nome (`phpstan-fixes.md`, `phpstan-radio-badge-fix.md`, `wiki/_integration/*-1.md`): rinomina non fatta (collisioni con i file senza suffisso, da unire a mano).

## GitHub (tracciamento)

### Issues
- TODO (`gh` non installato su questa macchina)
### Discussions
- TODO


<a id="placeholder-translations-cleanup-story-b8b56ad661"></a>

## Via le traduzioni segnaposto dai file di lingua

Fonte `stories/placeholder-translations-cleanup.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: story
slug: placeholder-translations-cleanup
title: "Via le traduzioni segnaposto dai file di lingua"
status: done
created: 2026-11-10
updated: 2026-11-10
related:
  - "../../../Lang/docs/stories/placeholder-translations.story.md"
~~~

</details>

# Via le traduzioni segnaposto dai file di lingua

Rimosse le voci `helper_text`, `placeholder`, `description`, `tooltip`, `label`, `heading` e `hint` uguali al nome del
campo. Le aveva scritte il salvataggio automatico delle chiavi mancanti (`AutoLabelAction`, solo in locale) e
comparivano in produzione come testo sotto e dentro i campi. Eliminati anche i file `.php` senza nome.

Strumento: `php artisan lang:clean-placeholders {Modulo} [--dry-run]` (modulo Lang). Tocca solo i file di soli
dati: quelli che chiamano funzioni restano come sono.


<a id="psr-4-naming-and-dead-code-story-bac30a8140"></a>

## Fix PSR-4 namespace, duplicate fixture and dead test enum in UI

Fonte `stories/psr-4-naming-and-dead-code.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
id: psr-4-naming-and-dead-code
title: Fix PSR-4 namespace, duplicate fixture and dead test enum in UI
module: UI
type: bugfix
status: done
parent: Modules/Xot/docs/bmad/stories/5.301-psr-4-autoload-compliance-fleet.story.md
tags: [ui, psr-4, namespace, fixtures, tests, dead-code]
~~~

</details>

# Fix PSR-4 namespace, duplicate fixture and dead test enum in UI

## Context

`composer dump-autoload` (run from `laravel/`) flagged three UI items. Parent plan: [Story 5.301, PSR-4 autoload compliance fleet](../../../../Xot/docs/wiki/reference/raccolta-storie-e-requisiti.md#5-301-psr-4-autoload-compliance-fleet-story-16d3001a33).

## Decisions

### B. Enum namespace (`Modules\UI\App\Enums` to `Modules\UI\Enums`)

- File: `app/Enums/UiGroupColumnTypeEnum.php`.
- PSR-4 maps `Modules\UI\` to `app/`, so the namespace must be `Modules\UI\Enums`. `App\` also collides with Laravel's root namespace.
- Grep of `laravel/` for `Modules\UI\App` found no code consumer of this enum. Other hits were in docs (`Modules/Xot/CHANGELOG.md`, `Modules/Xot/docs/core/naming-conventions.md`, `Modules/UI/docs/ottimizzazioni-super-dry-kiss.md`). They are historical or illustrative and were left untouched.
- Cases and `getLabel()` are unchanged.
- Note: `Modules/UI/docs/bmad/stories/group-column-type-enum-getlabel-fix.story.md` says the real enum "remains unchanged". The namespace correction is an explicit exception requested for this PSR-4 fix. That story is not edited.

### C. Duplicate fixture (`UiPhpstanTraitProbes.php`)

- `diff` confirmed `tests/Fixtures/UiPhpstanTraitProbes.php` is identical to `tests/Fixtures/EnsuresUiDatabaseSchemaProbe.php`, the correctly named file.
- Repo grep for `UiPhpstanTraitProbes`: code had no references. Only docs referenced it: `Modules/Xot/docs/bmad/stories/5.301-psr-4-autoload-compliance-fleet.story.md`, `Modules/UI/docs/bmad/stories/cluster3-phpstan-swarm.story.md`, `Modules/UI/docs/stories/19.UI-merge-conflict-resolution.story.md`, `Modules/UI/docs/stories/phpstan-test-wave-ui.story.md`. These are historical and were left untouched.
- Decision: delete the duplicate. `EnsuresUiDatabaseSchemaProbe.php` remains.

### D. Dead `TestWorkerType` enum in `tests/Feature/GroupColumnTest.php`

- Grep of `Modules/UI` for `TestWorkerType`: the only code hit was the declaration. Other hits were in `Modules/UI/docs/wiki/index.md` (a title line).
- The test body never uses it. The fixture `Modules\UI\Tests\Fixtures\UiGroupColumnTypeEnum` already provides a BackedEnum with `HasLabel`.
- Decision: remove the declaration and its "Local test enum" comment (15 lines). The rest of the test is unchanged.

## Files changed

- `laravel/Modules/UI/app/Enums/UiGroupColumnTypeEnum.php`: namespace line.
- `laravel/Modules/UI/tests/Fixtures/UiPhpstanTraitProbes.php`: deleted (tracked file).
- `laravel/Modules/UI/tests/Feature/GroupColumnTest.php`: dead enum removed.

## Verification

```
php -l app/Enums/UiGroupColumnTypeEnum.php            -> No syntax errors detected
php -l tests/Feature/GroupColumnTest.php              -> No syntax errors detected

composer dump-autoload
(no warning mentions UiGroupColumnTypeEnum, UiPhpstanTraitProbes or GroupColumnTest;
 the remaining PSR-4 warnings are in Modules/IndennitaResponsabilita only)

./vendor/bin/pest Modules/UI/tests/Feature/GroupColumnTest.php --colors=never
Tests: 3 failed, 15 passed (26 assertions)
Failed:
- GroupColumn view rendering > it renders IconColumn boolean via toEmbeddedHtml instead of raw 1
- GroupColumn view rendering > it applies TextColumn formatState ...
- GroupColumn view rendering > it renders SelectColumn via toEmbedded...
Errors: BindingResolutionException "Target [Illuminate\Contracts\View\Factory] is not instantiable"
        and "Target class [translator] does not exist."
```

The three failures are in tests that call `view()` and `__()` without the application container. `tests/Feature/GroupColumnTest.php` does not declare `uses(\Modules\UI\Tests\TestCase::class)`, which `Modules/UI/tests/Pest.php` requires. The removed enum is not referenced by these tests, so this change does not cause them. This is a pre-existing gap that is out of scope for this story. Fixing it would be a follow-up story. No database error occurred, so the DB guard did not block the run.

## Related

- Sibling story for the Sigma module: `Modules/Sigma/docs/stories/psr-4-web-service-import-table-test.story.md`.


<a id="services-to-actions-ui-story-06e4a1e8bb"></a>

## STORY  Services -  Actions nel modulo UI (residui riapparsi)

Fonte `stories/services-to-actions-ui.story.md` · stato done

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

Testo uguale o quasi a [Services -> Actions nel modulo UI](../argomenti/storie-concluse.md#0027-services-to-actions-ui-2fa0051b55). Originale: `git show f6c6bfbc93:laravel/Modules/UI/docs/wiki/reference/raccolta-storie-e-requisiti-parte-a.md`.

Righe presenti solo qui:


**Services -> Actions nel modulo UI**


<a id="ui-filament-contract-and-livewire-retire-story-50e0ceb728"></a>

## UI: contratto Filament, ritiro del Toast Livewire e copie risorte

Fonte `stories/ui-filament-contract-and-livewire-retire.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "UI: contratto Filament, ritiro del Toast Livewire e copie risorte"
type: story
status: ready-for-dev
priority: P2
created: 2026-10-20
updated: 2026-10-20
module: UI
epic: ../../../Xot/docs/bmad/epic-code-quality-ratchet.md
depends_on: [xot-test-harness-truth, livewire-to-filament-widgets-fleet]
related: [../../../Xot/docs/bmad/stories/livewire-to-filament-widgets-fleet.story.md, ../../../Xot/docs/stories/code-quality-filament-label-audit.story.md, services-to-actions-ui, docs-organization-ui]
tags: [ui, filament, blueprint, livewire, toast, location-selector, label, sqlite, ratchet-w3]
qmd: "ui filament contratto Toast Livewire ToastWidget LocationSelector to_geo location_selector extends diretti blueprint widget label hardcoded skip sqlite TestCase"
~~~

</details>

# UI: contratto Filament, ritiro del Toast Livewire e copie risorte

Fase BMAD: Plan (scheda di lavoro per domani). Scritta in sola lettura, senza Pest ne' PHPStan. Cifre del 2026-10-20 13:50-14:05 UTC, volatili.

## Richiesta
Ordine permanente dell'utente: migliorare la qualita' del codice con BMAD + second brain + filament blueprint, andando alla sorgente e capendo lo scopo, non il messaggio d'errore.

## Scopo
UI fornisce i pezzi di interfaccia condivisi (widget, colonne, campi) usati dai pannelli e dal front office. Il `Toast` doveva mostrare messaggi di feedback all'utente. La story di migrazione ha gia' creato il gemello Filament `ToastWidget` e lo monta nel layout UI, ma ne' la classe Livewire ne' il widget mostrano nulla: le loro viste sono un `<div>` vuoto. Il vero ascoltatore dell'evento `toast` (Alpine, 439 righe) sta in una vista che nessuna classe rende, e 4 file lanciano comunque `dispatch('toast', ...)`. Ritirare il guscio senza decidere dove vive il toast significa spegnere un feedback che forse non si e' mai visto. Il resto sono contratti del blueprint (basi XotBase, lingua, nessuna logica nei form) e copie tornate col pull.

## Stato misurato
- Toast Livewire: `Modules/UI/app/Http/Livewire/Toast.php` (26 righe, render di `ui::livewire.toast`, 8 righe, `<div>` vuoto). `_components.json` di `Http/Livewire` e' `[]`: l'alias `toast` non e' registrato. Tag: `Modules/User/resources/views/components/layouts/main.blade.php:48` `<livewire:toast />` e `UI/resources/views/components/layouts/main.blade.php.stub:23`. Gemello: `Filament/Widgets/ToastWidget.php` (40 righe, `$isDiscovered = false`, vista `ui::filament.widgets.toast` di 7 righe, vuota), montato da `UI/resources/views/components/layouts/main.blade.php:27`. Test: `tests/Unit/UiGapCloser100Test.php:22,46-48` (Toast) e `:51-52` (ToastWidget). `rg -n 'livewire:toast|ToastWidget' Modules --glob '*.php' --glob '*.blade.php' --glob '*.stub'`.
- Ascoltatore vero: `Modules/User/resources/views/livewire/toast.blade.php` (439 righe, `window.addEventListener('toast', ...)`), nessuna classe lo rende. Dispatcher: `Quaeris/.../ViewQuestionChart.php:77,85`, `User/app/Filament/Widgets/Profile/DeleteAccountWidget.php:35,44`, `User/app/Http/Livewire/Profile/DeleteAccount.php:31,41,52` (`rg -n "dispatch\('toast'" Modules/*/app`). Nel layout User c'e' gia' `@livewire('notifications')` (:49).
- `extends` diretti di Filament in `app/Filament`: 1, `Forms/Components/LocationSelector.php` (`Filament\Schemas\Components\Group`); il censimento ne contava 4, ma `OpeningHoursColumn`, `TimestampColumn`, `SortableIdColumn` estendono ormai `XotBaseTextColumn` (modifiche non committate: `git -C Modules/UI status --short`). Script risolto con gli `use`; controprova su Notify trova `ChannelCheckboxList`.
- `LocationSelector`: in UI esistono `app/Filament/Forms/Components/LocationSelector.php` (420 righe), `LocationSelector.php.to_geo` (377 righe) e `lang/{de,en,it}/location_selector.php` (25 righe ciascuno), tutti tracciati; Geo ha la sua `Geo/app/Filament/Forms/Components/LocationSelector.php` (`extends XotBaseGroup`, chiavi `geo::location_selector`, lang presente). Zero chiamanti della copia UI (`rg -n 'Forms\\Components\\LocationSelector' Modules`). Storia: tolta l'8 ottobre (`0ecaedc4`), tornata col pull del 20 ottobre.
- Blueprint: `docs/bmad/filament-blueprint.md:29` dice "Nessuna Resource tipizzata"; i file Filament sono 74: 12 widget (`Widgets/`), 17 colonne (`Tables/Columns`), 21 form (`Forms`), 2 `Components`, 1 pagina. Nessun elenco.
- Etichette hardcoded: 19 (`Components/Schema/PersonForm.php` 18, `Tables/Columns/IDColumn.php:23`); comando: `rg -nP -e "->(label|placeholder|helperText|heading|description|title)\(\s*['\"][^'\"\$]*[A-Za-z][^'\"\$]*['\"]\s*\)" Modules/UI/app/Filament | rg -v '^\S+:\d+:\s*(//|\*|/\*)'` (senza il secondo `rg` conta anche i commenti: 21). Il censimento diceva 20.
- Skip: 22 (`rg -o 'markTestSkipped|->skip\(' Modules/UI/tests --glob '*Test.php' | wc -l`), quasi tutti su temi che non ci sono (`pub_theme`, Sixteen, Kalshi, TwentyOne; in `laravel/Themes` esiste solo `Zero`): `ComponentReorganizationTest.php` 10, `ComponentFilesExistTest.php` 4, `KalshiHeroComponentTest.php` 2.
- sqlite: `tests/TestCase.php:51` (`$connectionsToTransact` con `sqlite`), `:67` `prepareSharedSqliteForTesting()`, `:133` `str_contains($database, 'fixcity_data.sqlite')` (nome di un altro progetto; esiste `XotBaseTestCase::sharedSqlitePath()` a `:258`).

## Lavoro
1. **Decidere dove vive il toast**, poi ritirare il guscio. Opzione A: convertire i 4 file dispatcher a `Filament\Notifications\Notification::make()->...->send()` (gia' montato nel layout) e cancellare vista orfana da 439 righe, `Toast.php`, `ui::livewire.toast`, tag e riga di stub, test `UiGapCloser100Test.php:46-48`. Opzione B: portare l'ascoltatore nella vista di `ToastWidget`. Rischio basso per A, medio per B; i dispatcher sono in Quaeris e User (altri owner).
2. **Cartella `UI/app/Http/Livewire`**: dopo il punto 1 resta solo `_components.json`; la guardia `Xot/tests/Unit/NoLivewireDirectoriesInModulesTest.php` vuole la cartella assente. Rischio basso.
3. **`LocationSelector` e coda** (5 file): cancellare dalla copia UI classe, `.to_geo`, 3 lang (Geo ha il proprio, nessun chiamante); poi `extends` diretti = 0. Rischio basso, ma il prossimo pull li riporta di nuovo: avvisare chi sincronizza (decisione 2).
4. **Blueprint**: aggiungere a `docs/bmad/filament-blueprint.md` l'elenco dei 12 widget, delle colonne e dei campi, togliere "Nessuna". Rischio nullo.
5. **19 etichette**: chiavi in `lang/<locale>/` di UI, `->label()` tolto dove la risoluzione e' automatica; `helperText('schema.org: name')` e' nota tecnica, decidere se e' testo utente. Coordinare con `code-quality-filament-label-audit`.
6. **22 skip su temi assenti**: i test descrivono temi di altri progetti. Spostarli nel tema o cancellarli, non lasciarli verdi per salto.
7. **sqlite**: `TestCase.php:133` usare `sharedSqlitePath()`; sqlite -> MySQL `_test` segue la decisione 1 di `xot-test-harness-truth`.

## Acceptance criteria
- [ ] `rg -n 'livewire:toast' Modules --glob '*.php' --glob '*.blade.php' --glob '*.stub'` non stampa nulla.
- [ ] `ls Modules/UI/app/Http/Livewire` fallisce.
- [ ] Ogni `dispatch('toast'` in `Modules/*/app` e' sparito o ha un ascoltatore montato (comando del Stato misurato).
- [ ] Lo script `extends` diretti stampa 0 su UI.
- [ ] `ls Modules/UI/app/Filament/Forms/Components/LocationSelector.php*` fallisce; `ls Modules/UI/lang/*/location_selector.php` fallisce.
- [ ] Il comando delle etichette (con il filtro dei commenti) stampa 0; `rg -n 'Nessuna' Modules/UI/docs/bmad/filament-blueprint.md` non stampa nulla.
- [ ] `rg -n 'fixcity_data' Modules/UI/tests` non stampa nulla.

## Verifica
Rilanciare i comandi di "Stato misurato"; per ogni zero, ripetere il `rg` su un caso noto (es. `rg -n 'livewire:toast' Modules/User` deve trovare la riga 48 prima della modifica). Dopo la cancellazione, `rg -w` sui nomi in `app`, `resources`, `routes`, `config`, `tests`; PHPStan mirato sui file toccati, in coda.

## Vincoli
- Nessun Pest/PHPUnit finche' la guardia DB non e' dentro e l'utente non ha confermato che i DB `*_test` sono usa-e-getta.
- PHPStan solo mirato e in coda `flock` di `11-phpstan.md`; un solo run completo a swarm fermo e a RAM libera. `laravel/phpstan.neon` immutabile.
- Un solo agente per modulo che edita PHP (UI qui; User e Quaeris per i dispatcher). Forward-only. Pest resta Pest.
- Niente nuovi `*Service`; logica in Spatie QueueableAction con `execute()`. Niente `mixed`, `@var`, ignore di comodo.

## Decisioni aperte
1. Toast: A (Notifiche Filament) o B (ascoltatore nel widget)? Proposta: A, perche' `@livewire('notifications')` e' gia' nel layout. 2. `LocationSelector` in UI: cancellare davvero (e come impedire che il pull lo riporti) o tenerlo come fonte e togliere quello di Geo? 3. Test su temi assenti: spostare nel tema o cancellare. 4. `helperText('schema.org: ...')`: testo tecnico o da tradurre.

## Come ripartire
1. Rilancia i comandi di "Stato misurato"; scrivi le differenze in una nota datata in fondo. Chiedi la decisione 1 all'utente.
2. Esegui le voci 3 e 4 (cancellazione della copia `LocationSelector` dopo `rg -w` con due metodi, aggiornamento del blueprint): rischio basso.
3. Con la decisione 1, converti i dispatcher un modulo alla volta e solo dopo ritira `Toast.php`.


<a id="ui-module-bmad-setup-story-57ebaa11f3"></a>

## UI Module BMAD Setup

Fonte `stories/ui-module-bmad-setup.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: epic-story
title: UI Module BMAD Setup
status: ready-for-dev
links:
  github_issue: 0
  module: UI
~~~

</details>

# UI Module BMAD Setup

## Overview
Initial BMAD documentation setup for the UI module.

## Acceptance Criteria
- [ ] All BMAD docs created in `Modules/UI/docs/`
- [ ] decision-log.md updated
- [ ] PHPStan passes on UI module
- [ ] Pint --dirty passes

## Notes
Module has 1 Controller and 5 Service directories that may need refactoring.
