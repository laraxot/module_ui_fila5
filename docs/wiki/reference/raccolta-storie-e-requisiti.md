---
title: "UI · Storie e requisiti"
type: reference
qmd: "UI Storie e requisiti indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
created: 2026-12-23
updated: 2026-12-24
---

# UI · Storie e requisiti

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [🧩 UI Components - Documentation Index](#00-index-85fc381b2e) · `bmad/00-INDEX.md`
- [Indice BMAD — UI](#00-index-0e6117235f) · `bmad/00-index.md` · stato active
- [04 datas](#04-datas-b740e7e804) · `bmad/04-datas.md`
- [UI — Design System E Integrazione BMAD](#readme-5ed3023f34) · `bmad/README.md`
- [Componenti Form Avanzati](#advanced-form-components-3e3e1561be) · `bmad/advanced-form-components.md`
- [Componenti Form Avanzati](#advanced-form-components-e1ddf8f3b3) · `bmad/advanced_form_components.md`
- [Disciplina agenti per massimizzare la confidenza](#agent-confidence-discipline-376e6c84d5) · `bmad/agent-confidence-discipline.md`
- [Massima confidenza agente](#agent-confidence-protocol-9f93f9596f) · `bmad/agent-confidence-protocol.md`
- [agent edit discipline](#agent-edit-discipline-5f7d4837fa) · `bmad/agent-edit-discipline.md`
- [ai methodologies](#ai-methodologies-106f54876d) · `bmad/ai-methodologies.md`
- [UI: architettura BMAD](#module-boundary-b02a929320) · `bmad/architecture/module-boundary.md`
- [UI: Architettura BMAD](#architecture-93fb08bfac) · `bmad/architecture.md`
- [UI: BMAD dossier](#bmad-dossier-155dd63c2b) · `bmad/bmad-dossier.md`
- [BMAD Planning: UI](#bmad-planning-355dbd317e) · `bmad/bmad-planning.md`
- [UI: brainstorming BMAD](#module-opportunities-7f8b1a9f86) · `bmad/brainstorming/module-opportunities.md`
- [UI — Brainstorming](#brainstorming-7630b6d385) · `bmad/brainstorming.md` · stato draft
- [BMAD completion pack: UI](#completion-dc474e88b9) · `bmad/completion.md`
- [coverage](#coverage-7277d07fef) · `bmad/coverage.md`
- [Decision log — UI](#decision-log-844831935a) · `bmad/decision-log.md` · stato review
- [Epic 1 - Consolidamento primitive Form/Table del modulo UI](#epic-1-design-system-components-de5db45ab3) · `bmad/epics/epic-1-design-system-components.md`
- [UI: epic roadmap BMAD](#module-roadmap-2025dc0a4b) · `bmad/epics/module-roadmap.md`
- [Epic e story — UI](#epics-b7fd8ae987) · `bmad/epics.md` · stato review
- [Inventario UI: Livewire HTTP → Filament widget](#livewire-inventory-2296922195) · `bmad/livewire-inventory.md` · stato implemented
- [Architecture: UI widget](#livewire-widget-architecture-e6c9bc4da1) · `bmad/livewire-widget-architecture.md`
- [Brainstorming: dark mode HTTP](#livewire-widget-brainstorming-c8b308bfea) · `bmad/livewire-widget-brainstorming.md`
- [Conversione Livewire → widget: UI](#livewire-widget-conversion-0245a07aa2) · `bmad/livewire-widget-conversion.md`
- [Decision log: UI Livewire](#livewire-widget-decision-log-ffde0d1b90) · `bmad/livewire-widget-decision-log.md`
- [Epics: UI Livewire](#livewire-widget-epics-84ca95e082) · `bmad/livewire-widget-epics.md`
- [PRD: Livewire UI → widget](#livewire-widget-prd-33d155a459) · `bmad/livewire-widget-prd.md`
- [Product brief: ritiro Livewire UI](#livewire-widget-product-brief-c720f95d37) · `bmad/livewire-widget-product-brief.md`
- [Project context: widget UI](#livewire-widget-project-context-17f32edc3e) · `bmad/livewire-widget-project-context.md`
- [Tech spec: UI ritiro HTTP](#livewire-widget-tech-spec-ad798516f2) · `bmad/livewire-widget-tech-spec.md`
- [UX: dark mode](#livewire-widget-ux-66994ff207) · `bmad/livewire-widget-ux.md`
- [UI Module: Philosophy, Purpose, and Design Principles](#philosophy-6a565ca156) · `bmad/philosophy.md` · stato draft
- [Piano di completamento — UI](#completion-plan-9f2d1a600b) · `bmad/plans/completion-plan.md`
- [Project context: UI](#project-context-ea3f0ed968) · `bmad/project-context.md`
- [UI: scopo del modulo e come raggiungerlo meglio](#purpose-700e645eb4) · `bmad/purpose.md`
- [UI: BMAD Quick Reference](#quick-reference-82a7904bc7) · `bmad/quick-reference.md`
- [UI: English presentation](#readme-en-c8f47ad8ea) · `bmad/readme-en.md`
- [Documentation](#readme-e634f2eee1) · `bmad/readme.md`
- [UI: BMAD Setup Guide](#setup-guide-44acebc671) · `bmad/setup-guide.md`
- [status](#status-bce3bf3dd4) · `bmad/status.md`
- [Fix PHPStan Level 10 Errors in UI Module](#1-4-phpstan-ui-fixes-story-56bf594f2b) · `bmad/stories/1.4-phpstan-ui-fixes.story.md`
- [UI: swarm cluster3 PHPStan 2026-10-06](#cluster3-phpstan-swarm-story-f82f6de784) · `bmad/stories/cluster3-phpstan-swarm.story.md`
- [Continuazione domani](#continuazione-domani-story-a15f0d5614) · `bmad/stories/continuazione-domani.story.md`
- [Story: trait.unused EnsuresUiDatabaseSchema (delete)](#ensures-ui-database-schema-trait-unused-story-32780ea1ff) · `bmad/stories/ensures-ui-database-schema-trait-unused.story.md`
- [Story: bonifica marker merge residui modulo UI](#git-status-fleet-merge-markers-ui-story-cae60eea7f) · `bmad/stories/git-status-fleet-merge-markers-ui.story.md`
- [Fix UiGroupColumnTypeEnum fixture for UI tests (add getLabel() method)](#group-column-type-enum-getlabel-fix-story-ae98a0c6d7) · `bmad/stories/group-column-type-enum-getlabel-fix.story.md`
- [UI: baseline BMAD e analisi completa](#module-bmad-audit-story-8ee01854da) · `bmad/stories/module-bmad-audit.story.md`
- [Story: componenti riutilizzabili schema.org](#schema-org-reusable-components-story-fd8a742679) · `bmad/stories/schema-org-reusable-components.story.md`
- [SettingPage di UI con campo reale](#setting-page-campi-reali-story-47a083e70a) · `bmad/stories/setting-page-campi-reali.story.md`
- [SettingPage di UI, pagina impostazioni senza campi](#setting-page-story-cf24d2eade) · `bmad/stories/setting-page.story.md`
- [UI: Allineare le traduzioni italiane di TableLayoutEnum](#story-ui-table-layout-enum-translations-da3676cda3) · `bmad/stories/story-ui-table-layout-enum-translations.md`
- [UI guest header e layout pubblico](#ui-guest-header-ux-layout-pubblico-story-438cf464f5) · `bmad/stories/ui-guest-header-ux-layout-pubblico.story.md`
- [UI guest header e layout pubblico](#ui-guest-header-ux-story-c6d5761e3a) · `bmad/stories/ui-guest-header-ux.story.md`
- [BMAD Brainstorming: UI](#bmad-brainstorming-e796c49dcf) · `bmad-brainstorming.md`
- [UI Module: BMAD Stories & Remaining Work](#bmad-remaining-work-1595bb0913) · `bmad-remaining-work.md`
- [UI: completion backlog](#completion-backlog-ccc3d56ca6) · `completion-backlog.md`
- [bottlenecks](#bottlenecks-0b945821e2) · `development/roadmap/bottlenecks.md`
- [component system](#component-system-3997c8517a) · `development/roadmap/component-system.md`
- [form component](#form-component-d003cd3cf4) · `development/roadmap/form-component.md`
- [form components](#form-components-72d55ab365) · `development/roadmap/form-components.md`
- [theme system](#theme-system-dd8dfef7ab) · `development/roadmap/theme-system.md`
- [roadmap](#roadmap-9733d1b51b) · `development/roadmap.md`
- [Overflow history (ceiling 100)](#overflow-history-551bb2d4b6) · `digests/overflow-history.md`
- [Story condensate](#stories-log-3b3f08630c) · `digests/stories-log.md`
- [UI Module Roadmap](../../../../Geo/docs/wiki/reference/raccolta-storie-e-requisiti-parte-e.md#readme-c274e4859c) · `roadmap/README.md`
- [bottlenecks](#bottlenecks-0674073caf) · `roadmap/bottlenecks.md`
- [component system](#component-system-445982c6b0) · `roadmap/component-system.md`
- [Sistema Componenti UI](#component-system-ddccc4d4fb) · `roadmap/component_system.md`
- [form component](#form-component-f3a1891d4a) · `roadmap/form-component.md`
- [form components](#form-components-e8027a317b) · `roadmap/form-components.md`
- [Form Component](#form-component-ef9689bf7b) · `roadmap/form_component.md`
- [theme system](#theme-system-6de9b1da58) · `roadmap/theme-system.md`
- [Sistema di Theming](#theme-system-95712a8ea9) · `roadmap/theme_system.md`
- [UI Module - Complete Roadmap 2026](../../../../Geo/docs/wiki/reference/raccolta-storie-e-requisiti-parte-f.md#roadmap-51abe96bc4) · `roadmap.md` · stato draft
- [STORY —  !-- problema + soluzione in una riga --](#0000-template-story-db2282d44a) · `stories/0000-template.story.md`
- [Audit qualita' modulo UI](#0028-audit-qualita-story-9e14ca6133) · `stories/0028-audit-qualita.story.md`
- [UI Module — Table Audit and $model Property](#0030-continuation-2-story-21d4b48513) · `stories/0030-continuation-2.story.md`
- [Story: componenti riutilizzabili schema.org](#0033-schema-org-reusable-components-story-7c9ad7e661) · `stories/0033-schema-org-reusable-components.story.md`
- [ui audit](#ui-audit-29c214264c) · `stories/ui-audit.md`

<a id="00-index-85fc381b2e"></a>

## 🧩 UI Components - Documentation Index

Fonte `bmad/00-INDEX.md`

Testo uguale o quasi a [📚 **Indice Documentazione Modulo UI**](../argomenti/documentazione-e-agenti.md#00-index-f489bcc7b9). Originale: `git show f6c6bfbc93:laravel/Modules/UI/docs/wiki/reference/raccolta-storie-e-requisiti.md`.


<a id="00-index-0e6117235f"></a>

## Indice BMAD — UI

Fonte `bmad/00-index.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Indice BMAD — UI"
type: index
status: active
updated: 2026-11-16
module: UI
qmd: "indice BMAD UI audit purpose piano stories"
issues: https://github.com/laraxot/module_ui_fila5/issues
discussions: https://github.com/laraxot/module_ui_fila5/discussions
~~~

</details>

- [Purpose](../argomenti/documentazione-e-agenti.md#purpose-cb867c86a2)
- [Audit](../argomenti/documentazione-e-agenti.md#audit-47e20ca7c9)
- [Audit dettagliato](../argomenti/documentazione-e-agenti.md#ui-audit-8866591d48)
- [Piano di miglioramento](../../bmad/piano-miglioramento.md)
- [Epic e story](#epics-b7fd8ae987)
- [Decision log](#decision-log-844831935a)
- [Brainstorming](#brainstorming-7630b6d385)
- [Story audit modulo](../../stories/0045-module-bmad-audit.story.md)
- [ECC](../argomenti/documentazione-e-agenti.md#00-index-f2ea291f2e)
- [Purpose root](raccolta-funzionalita.md#purpose-8379d77865)


<a id="04-datas-b740e7e804"></a>

## 04 datas

Fonte `bmad/04-datas.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "04 datas"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "04 datas"
issues: []
discussions: []
status: superseded
superseded_by: ../wiki/04-datas.md
~~~

</details>

# Datas in UI Module

All data objects in the UI module use the `Spatie\LaravelData\Data` contract for type safety and serialization.

## Available Data Classes

Located in `UI/app/Datas/`:

- `UserData` - User data representation with permissions and settings
- `SliderData` - Slider component data
- `SliderDataCollection` - Collection of slider items

## Usage Examples

### User Data
```php
use Modules\UI\app\Datas\UserData;

$user = UserData::from([
    'id' => 1,
    'name' => 'John Doe',
    'email' => 'john@example.com',
    'permissions' => ['read', 'write'],
    'settings' => ['theme' => 'dark'],
]);
```

### Slider Data
```php
use Modules\UI\app\Datas\SliderData;

$slider = SliderData::from([
    'title' => 'Featured Products',
    'items' => $items,
]);
```

## Migration Notes

Previously located in `app/Data/` folder, all data classes were migrated to `app/Datas/` following the Laraxot standard:
- All classes extend `Spatie\LaravelData\Data`
- Naming convention: `*Data.php`
- Automatic serialization/deserialization support
- Full PHPStan level max compliance


<a id="readme-5ed3023f34"></a>

## UI — Design System E Integrazione BMAD

Fonte `bmad/README.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "UI — Design System E Integrazione BMAD"
type: documentation
tags: [ui, bmad, design-system, filament, componenti, traduzioni]
created: 2026-05-27
updated: 2026-12-03
qmd: "UI Design System E Integrazione BMAD"
issues: [122, 123, 166, 176]
discussions: []
module: UI
alias: ui
bmad_version: "6.2.0"
bmad_track: design-system
bmad_status: active
scope: ui-docs
status: core-foundation
priority: 0
php_version: "^8.1"
license: MIT
dependencies: ["Xot"]
~~~

</details>

# UI — Design System e Integrazione BMAD

[![Laravel 13.x](https://img.shields.io/badge/Laravel-13.x-red.svg)](https://laravel.com/)
[![Filament 5.x](https://img.shields.io/badge/Filament-5.x-blue.svg)](https://filamentphp.com/)
[![PHPStan max](https://img.shields.io/badge/PHPStan-max-brightgreen.svg)](https://phpstan.org/)
[![Blade Components](https://img.shields.io/badge/Blade-Components%20Ready-orange.svg)](https://laravel.com/docs/blade)
[![Design System](https://img.shields.io/badge/Design-System%20Ready-purple.svg)](https://designsystem.digital.gov/)

> **Modulo UI**: componenti Blade, widget Filament e design system condivisi da
> tutti i moduli e da tutti i temi dell'ecosistema.

## Nota sulla provenienza di questo documento

Questo file nasce dall'unione di `README.md` e `readme.md`, che convivevano in
questa cartella differendo solo per le maiuscole. Due file tracciati che
differiscono solo per il caso **non possono coesistere su macOS e Windows**:
`git clone` ne scrive uno sopra l'altro e lascia l'albero sporco, quindi il
repository non era clonabile
([docs/qualita/audits/collisioni-maiuscole-nomi-file.md](../../../../../../docs/qualita/audits/collisioni-maiuscole-nomi-file.md)).
Il nome maiuscolo resta perche' `README` e' fra i nomi convenzionali esentati
dalla regola del minuscolo
([docs/agenti-e-operazioni/rules/convenzione-file-md-rule.md](../../../../../../docs/agenti-e-operazioni/rules/convenzione-file-md-rule.md)).

Entrambi i file erano il prodotto di merge automatici mal risolti (vedi
[stories/0026-ui-merge-conflict-resolution.story.md](../../../../Activity/docs/wiki/reference/raccolta-storie-e-requisiti.md#stories-log-3b3f08630c)
e [stories/0025-ui-readme-architecture-conflict-cleanup.story.md](../../../../Activity/docs/wiki/reference/raccolta-storie-e-requisiti.md#stories-log-3b3f08630c)):
sezioni ripetute tre volte, frontmatter YAML finiti nel corpo del testo, recinti
di codice ```` ``` ```` spariti da meta' del documento. Nell'unione le
ripetizioni sono state eliminate una volta sola e **ogni affermazione su come
funziona il codice e' stata verificata contro `laravel/Modules/UI/`**: dove i
due lati si contraddicevano, o dove entrambi dicevano il falso, il testo riporta
oggi il comportamento reale con il riferimento `file:riga`. Le sezioni
"Verificato contro il codice" raccolgono le correzioni piu' rilevanti.

## Scopo

UI e' il sistema di componenti riutilizzabili e il design system per interfacce
utente coerenti. Fornisce i building block visivi che tutti i moduli
condividono: componenti Tailwind, layout, temi, pattern di design per Filament
v5. Garantisce che ogni modulo dell'ecosistema abbia la stessa esperienza visiva
senza dover reinventare la ruota.

In BMAD questo modulo rappresenta l'**esperienza utente** su cui tutti gli altri
moduli fanno affidamento.

Cosa fornisce:

- **Componenti Blade** riutilizzabili e modulari
- **Widget Filament** personalizzati per il pannello admin
- **Layout responsive** adattivo
- **Traduzioni automatiche** tramite il sistema `Lang`/`TransTrait`
- **Design system** coerente
- **Gestione orari di apertura** e componenti calendario
- **`TableLayoutEnum`**: layout lista/griglia per le tabelle Filament

## Religione

- **"Il sistema di componenti e' sacro"**: ogni modulo che estende Xot deve usare i componenti del sistema
- **"Tailwind e' l'unico linguaggio visivo"**: nessun CSS custom fuori da Tailwind, nessun framework CSS alternativo
- **"Filament v5 e' il patto admin"**: tutti i componenti admin devono essere costruiti sopra i pattern Filament
- **"XotBase come fondamento"**: `XotBaseResource`, `XotBasePage`, `XotBaseWidget` e le loro specializzazioni sono i punti di ingresso obbligatori
- **"Design tokens da config"**: `MetatagData` (title, logo, colors) e' la fonte unica di verita' per il branding

## Filosofia

UI crede che **la coerenza visiva sia un diritto dell'utente, non un optional**.
Ogni componente condiviso e' un patto: l'utente che naviga tra moduli diversi
non dovrebbe mai percepire un cambio di paradigma visivo. Il sistema e'
progettato per l'**estensione controllata**: i moduli possono specializzare i
componenti ma non possono rompere il contratto visivo.

Vedi anche philosophy.md, che approfondisce purpose, zen e
business logic del modulo.

## Politica

- **Design system vs custom components**: ogni modulo che crea un componente deve chiedersi "questo e' riutilizzabile in altri moduli?" Se si', va in UI.
- **Tailwind config condivisa**: `tailwind.config.js` e' la configurazione di sistema
- **Filament v5 come standard**: l'admin panel non e' un design pattern, e' il framework di riferimento
- **Responsive by default**: ogni componente deve essere responsive senza configurazione aggiuntiva
- **Accessibility come politica**: WCAG 2.1 AA e' il livello minimo accettabile

## Zen

> **"Semplicita' vince sulla complessita'. Il codice chiaro e' piu' potente di mille righe di commenti."**

Lo Zen di UI e' la **chiarezza visiva**. Ogni componente deve comunicare il suo
scopo senza ambiguita'. Se un utente deve chiedersi "cos'e' questo?", il
componente ha fallito.

## Perche' esiste

L'ecosistema condivide una sola interfaccia admin fra tutti i moduli. Senza un
design system ogni modulo avrebbe creato i propri componenti, portando a
frammentazione visiva e incoerenza. UI esiste per **centralizzare la decisione
visiva** e rendere ogni modulo coerente con il resto.

> **Verificato contro il codice**: i due file originali dichiaravano "40+
> moduli" ed `extended_by: 40`. Il repository ne ha **19** (`laravel/Modules/`:
> AI, Activity, Chart, CloudStorage, Cms, DbForge, Gdpr, Geo, Job, Lang,
> Limesurvey, Media, Notify, Quaeris, Setting, Tenant, UI, User, Xot), quindi 18
> oltre a UI stesso. Il "40+" e' un residuo di un altro progetto della stessa
> famiglia.

## Struttura dei componenti

```
Modules/UI/resources/views/components/
├── ui/                     # componenti del design system
│   ├── button.blade.php
│   ├── card.blade.php
│   ├── input.blade.php
│   ├── modal.blade.php
│   ├── badge.blade.php
│   ├── accordion.blade.php
│   ├── slide-over.blade.php
│   ├── light-dark-switch.blade.php
│   ├── app/
│   └── marketing/
├── std/                    # varianti "standard" (button, card, input, select)
├── buttons/
├── layouts/
├── blocks/
├── filament/
├── menu/  dropdown/  page/  profile/  render/  svg/  logo/  headernav/
├── nav-item.blade.php
├── nav-link.blade.php
└── icon.blade.php
```

### Come si usano i componenti

```blade
{{-- forma idiomatica, usata in tutto il codice --}}
<x-ui.button variant="primary">Salva</x-ui.button>

<x-ui.card>
    <x-slot:header><h2>Dashboard</h2></x-slot>
    <x-ui.button variant="primary">Crea Nuovo</x-ui.button>
</x-ui.card>

{{-- componenti fuori da components/ui/, via namespace del modulo --}}
<x-ui::nav-item :href="$href" />
```

> **Verificato contro il codice (contraddizione fra i due file)**: il lato
> maiuscolo imponeva `<x-ui::ui.componente />` come "prefisso obbligatorio", il
> lato minuscolo usava `<x-ui.card>`. Vince il secondo.
> `Modules/Xot/app/Providers/XotBaseServiceProvider.php:127` registra
> `Blade::anonymousComponentPath($componentViewPath)` **senza prefisso**, quindi
> `components/ui/button.blade.php` si raggiunge come `<x-ui.button>`; e' la
> forma usata nel codice (25 occorrenze di `<x-ui.button>`, 25 di
> `<x-ui.nav-link>`, 14 di `<x-ui.input>`).
> `XotBaseServiceProvider.php:100` fa anche `loadViewsFrom($viewPath, 'ui')`, e
> `XotBaseServiceProvider.php:136` registra il namespace di classe
> `Modules\UI\View\Components` come `ui`, quindi `<x-ui::nav-item>` risolve i
> componenti che stanno direttamente sotto `components/`. Entrambe le forme
> funzionano: `<x-ui.*>` e' quella corrente per i componenti del design system.

> **Verificato contro il codice**: i due file originali dedicavano tre sezioni
> ("Data Display", "Form Components", "Interactive Components") a esempi di
> `<x-ui.data-table>`, `<x-ui.form>`, `<x-ui.select>` e `<x-ui.calendar>` con
> props, slot e paginazione. **Nessuno di quei quattro componenti esiste**: sotto
> `components/` non c'e' alcun `data-table.blade.php`, `form.blade.php`,
> `calendar.blade.php`, e `select.blade.php` esiste solo come `std/select.blade.php`
> (quindi `<x-std.select>`, non `<x-ui.select>`). Esistono e si usano come
> documentato `ui/button`, `ui/input`, `ui/card`, `ui/modal`, `ui/badge`. Gli
> esempi inventati sono stati rimossi invece di essere riportati: un esempio che
> non compila e' peggio di nessun esempio. Se `data-table` e `form` servono, sono
> due componenti da scrivere, non da documentare.

### Posizionamento e regole fondamentali

1. **MAI posizionare componenti nella root** `resources/views/components/` dell'applicazione — solo in `Modules/UI/resources/views/components/`, e i componenti del design system in `components/ui/`
2. **Nomi file in minuscolo**
3. **PHPDoc completo** per ogni componente
4. **Organizzazione in sottocartelle logiche**
5. **Props sempre tipizzate**
6. **ARIA label sempre implementate**

Il percorso dei componenti non e' hardcoded: `UIServiceProvider::getComponentViewPath()`
lo ricava da `GetModulePathByGeneratorAction` per rispettare la struttura dei
moduli (`Modules/UI/app/Providers/UIServiceProvider.php:29-32`).

## Widget Filament

I 12 widget di produzione stanno in `Modules/UI/app/Filament/Widgets/`:

| Widget | Base |
|--------|------|
| `UserCalendarWidget` | `XotBaseSchemaWidget` |
| `HeroWidget`, `GroupWidget`, `RowWidget`, `ToastWidget`, `RedirectWidget`, `OverlookWidget`, `DarkModeSwitcherWidget`, `TestWidget` | `XotBaseSchemaWidget` |
| `StatsOverviewWidget`, `StatWithIconWidget` | `XotBaseStatsOverviewWidget` |
| `TestChartWidget` | `XotBaseChartWidget` |

```php
// Widget calendario: la view e' una proprieta' di istanza, non statica
class UserCalendarWidget extends XotBaseSchemaWidget
{
    public string $type;

    /** @var view-string */
    protected string $view;

    public function __construct()
    {
        /** @var view-string $view */
        $view = 'ui::filament.widgets.user-calendar';
        $this->view = $view;

        parent::__construct();
    }
}
```

> **Verificato contro il codice**: entrambi i file mostravano
> `class UserCalendarWidget extends XotBaseWidget` con
> `protected static string $view` e un metodo `getViewData()`. Nessuna delle tre
> cose e' vera oggi. `XotBaseWidget` esiste
> (`Modules/Xot/app/Filament/Widgets/XotBaseWidget.php`) ma nessun widget di UI
> lo estende direttamente; `UserCalendarWidget` estende `XotBaseSchemaWidget`
> (`Modules/UI/app/Filament/Widgets/UserCalendarWidget.php:15`), `$view` e' una
> proprieta' **non statica** assegnata nel costruttore (righe 19-28) e
> `getViewData()` non esiste. Il passaggio a `static` e' impossibile: il valore
> dipende da `$this`.

Il componente calendario integra FullCalendar; `StatsOverviewWidget` espone le
statistiche di dashboard, `TestChartWidget` i grafici.

## Enum e utilities

### TableLayoutEnum

- **Scopo**: gestione del layout delle tabelle Filament (lista/griglia)
- **Funzionalita'**: toggle, configurazione responsive, traduzioni, colori, icone
- **Interfacce**: `HasColor`, `HasIcon`, `HasLabel`
- **Pattern**: selezione esplicita delle colonne per layout. I due file lo
  chiamavano "Strategy Pattern per colonne dinamiche"; il PHPDoc di
  `getTableColumns()` dice perche' la forma attuale e' quella giusta — «replaces
  the old `debug_backtrace` approach with explicit parameter passing for better
  type safety and testability»
  (`Modules/UI/app/Enums/TableLayoutEnum.php:85-94`). Le colonne si passano come
  argomenti, non si indovinano dallo stack di chiamata.
- **Implementazione**: `Modules\Xot\Traits\EnumTrait` (che a sua volta usa `TransTrait`)

```php
// Modules/UI/app/Enums/TableLayoutEnum.php
enum TableLayoutEnum: string implements HasColor, HasIcon, HasLabel
{
    use EnumTrait;              // Modules\Xot\Traits\EnumTrait

    case LIST = 'list';
    case GRID = 'grid';

    public static function init(): self
    {
        return self::LIST;
    }

    public function toggle(): self
    {
        return match ($this) {
            self::LIST => self::GRID,
            self::GRID => self::LIST,
        };
    }

    /** @return array<string, int>|null null per il layout lista */
    public function getTableContentGrid(): ?array
    {
        return $this->isGridLayout()
            ? ['sm' => 1, 'md' => 2, 'lg' => 3, 'xl' => 4, '2xl' => 5]
            : null;
    }

    /**
     * @param  array<Column|ColumnGroup|Component>  $listColumns
     * @param  array<Column|ColumnGroup|Component>  $gridColumns
     * @return array<Column|ColumnGroup|Component>
     */
    public function getTableColumns(array $listColumns, array $gridColumns): array
    {
        return $this->isGridLayout() ? $gridColumns : $listColumns;
    }
}
```

Utilizzo in una pagina Filament:

```php
use Modules\UI\Enums\TableLayoutEnum;

class ListUsers extends ListRecords
{
    protected TableLayoutEnum $layout = TableLayoutEnum::LIST;

    public function table(Table $table): Table
    {
        return $table
            ->columns($this->layout->getTableColumns($listColumns, $gridColumns))
            ->contentGrid($this->layout->getTableContentGrid());
    }
}
```

> **Verificato contro il codice (tre affermazioni false in entrambi i file)**:
>
> 1. **Il trait non e' `TransTrait`**. Entrambi i file mostravano
>    `use Modules\Xot\Filament\Traits\TransTrait;`. Il codice usa
>    `Modules\Xot\Traits\EnumTrait`
>    (`Modules/UI/app/Enums/TableLayoutEnum.php:13,26`), che include `TransTrait`
>    al suo interno (`Modules/Xot/app/Traits/EnumTrait.php:14`) e fornisce
>    `getLabel()`, `getColor()`, `getIcon()`, `getDescription()` gia' pronti.
>    Per questo l'enum non li ridefinisce: i `getLabel()`/`getColor()` scritti a
>    mano nei due file originali non esistono nel codice.
> 2. **La griglia non e' quella documentata**. I due file dicevano
>    `self::LIST => ['md' => 1]` e `self::GRID => ['md' => 2, 'lg' => 3]`. Il
>    codice restituisce `null` per la lista e
>    `['sm' => 1, 'md' => 2, 'lg' => 3, 'xl' => 4, '2xl' => 5]` per la griglia, e
>    il tipo di ritorno e' `?array`
>    (`Modules/UI/app/Enums/TableLayoutEnum.php:72-83`). `contentGrid(null)`
>    disattiva la griglia: e' il motivo per cui il tipo e' nullable.
> 3. **La chiave di traduzione non e' `ui::table-layout.*`**. La regola
>    "MAI usa `match()` per le traduzioni" era illustrata con
>    `__('ui::table-layout.list.label')`. La chiave reale la calcola
>    `TransTrait::getKeyTransClass()`
>    (`Modules/Xot/app/Filament/Traits/TransTrait.php:53-69`) dal FQCN: per
>    `Modules\UI\Enums\TableLayoutEnum` diventa `ui::table_layout_enum`, e
>    `EnumTrait::getLabel()` vi aggiunge `values.<case>.label`
>    (`Modules/Xot/app/Traits/EnumTrait.php:16-19`). La traduzione effettiva sta
>    quindi in `lang/{locale}/table_layout_enum.php` sotto `values.list.label`,
>    non in `table-layout.php`.
>
> **Difetto noto, non corretto qui** (questo documento non modifica codice):
> `TableLayoutEnum::getTooltip()` e `getHelperText()` sovrascrivono i metodi di
> `EnumTrait` usando la chiave `$this->value.'.tooltip'`
> (`Modules/UI/app/Enums/TableLayoutEnum.php:36-44`), cioe' **senza** il
> segmento `values.` che il file di lingua usa. Entrambe finiscono nel ramo di
> fallback di `transClass()` (`TransTrait.php:81-93`) e restituiscono
> `fix:ui::table_layout_enum.<case>.tooltip`. Vanno allineate a
> `'values.'.$this->value.'.tooltip'` oppure rimosse, perche' `EnumTrait` le
> fornisce gia' corrette.

## Traduzioni

### Sistema automatico

- `LangServiceProvider` gestisce automaticamente le traduzioni
- Le chiavi vengono generate dal nome del campo
- Struttura: `modulo::risorsa.fields.campo.label`
- **SEMPRE** implementare le traduzioni nei file `lang/` **prima** di usare i componenti

### MAI usare `->label()`

```php
// ERRORE - non fare mai questo
TextColumn::make('name')->label('Nome')
Action::make('save')->label('Salva')

// CORRETTO - il sistema di traduzioni automatico se ne occupa
TextColumn::make('name')
Action::make('save')
```

### MAI usare `match()` per le traduzioni negli Enum

```php
// ERRORE - la traduzione finisce nel codice
public function getLabel(): string
{
    return match ($this) {
        self::LIST => __('ui::table_layout_enum.values.list.label'),
        self::GRID => __('ui::table_layout_enum.values.grid.label'),
    };
}

// CORRETTO - usa EnumTrait, che implementa getLabel() via transClass()
use Modules\Xot\Traits\EnumTrait;
```

### Enum con traduzioni automatiche

```php
enum StatusEnum: string implements HasColor, HasIcon, HasLabel
{
    use EnumTrait;

    case ACTIVE = 'active';
    case INACTIVE = 'inactive';
}
// getLabel() cerca <modulo>::status_enum.values.active.label
```

### Componenti modulari

```php
class DataTableComponent extends Component
{
    public function __construct(
        public readonly Collection $data,
        public readonly array $columns,
        public readonly TableLayoutEnum $layout = TableLayoutEnum::LIST,
    ) {}

    public function render(): View
    {
        return view('ui::components.data-table', [
            'data' => $this->data,
            'columns' => $this->columns,
            'layout' => $this->layout,
        ]);
### ❌ MAI usa match() per traduzioni negli Enum
```

```php
// ❌ ERRORE - Non fare mai questo
public function getLabel(): string
{
    return match ($this) {
        self::LIST => __('ui::table-layout.list.label'),
        self::GRID => __('ui::table-layout.grid.label'),
    };
}
```

### Sistema Traduzioni Automatico
- Il LangServiceProvider gestisce automaticamente le traduzioni
- Le chiavi vengono generate automaticamente dal nome del campo
- Struttura: `modulo::risorsa.fields.campo.label`
- **SEMPRE** implementare traduzioni nei file lang/ prima di usare i componenti

### Sincronizzazione Lingue
- **TUTTI** i file `lang/en/` devono avere le stesse voci di `lang/it/`
- **SEMPRE** confrontare file IT e EN prima di modifiche
- **SEMPRE** aggiungere nuove voci in entrambe le lingue
- **NUOVO**: Aggiungere sempre anche traduzioni tedesche (DE)

### Struttura Traduzioni
- Struttura espansa obbligatoria per tutti i campi
- Sintassi moderna `[]` invece di `array()`
- `declare(strict_types=1);` sempre presente
- `tooltip` e `helper_text` per ogni campo

## Componenti UI

### Posizionamento
- **SEMPRE** in `Modules/UI/resources/views/components/ui/`
- **MAI** nella root `resources/views/components/`

### Convenzioni
- Nomi file in minuscolo
- PHPDoc completo per ogni componente
- Organizzazione in sottocartelle logiche

## Enums e Utilities

### TableLayoutEnum
- **Scopo**: Gestione layout tabelle Filament (lista/griglia)
- **Funzionalità**: Toggle responsive, traduzioni, colori, icone
- **Interfacce**: HasColor, HasIcon, HasLabel
- **Pattern**: Strategy Pattern per colonne dinamiche
- **Implementazione**: TransTrait con transClass()

### Utilizzo TableLayoutEnum
```php
use Modules\UI\Enums\TableLayoutEnum;

class ListUsers extends ListRecords
{
    protected TableLayoutEnum $layout = TableLayoutEnum::LIST;

    public function table(Table $table): Table
    {
        return $table
            ->columns($this->getColumnsForLayout())
            ->contentGrid($this->layout->getTableContentGrid());
    }
}
```

### Sincronizzazione lingue

- **TUTTI** i file `lang/en/` devono avere le stesse voci di `lang/it/`
- **SEMPRE** confrontare IT e EN prima di una modifica
- **SEMPRE** aggiungere le nuove voci in entrambe le lingue
- Aggiungere anche il tedesco (DE)

### Struttura dei file di traduzione

- Struttura espansa obbligatoria per tutti i campi
- Sintassi moderna `[]` invece di `array()`
- `declare(strict_types=1);` sempre presente
- `tooltip` e `helper_text` per ogni campo
- `helper_text` vuoto quando sarebbe uguale alla chiave

### File di traduzione principali

| File | Contenuto |
|------|-----------|
| `opening_hours.php` | gestione orari di apertura |
| `opening_hours_field.php` | campi orari, con sincronizzazione fra lingue |
| `user_calendar.php` | calendario utente |
| `components.php` | componenti UI |
| `table_layout_enum.php` | `TableLayoutEnum` — **la chiave letta dall'enum** |
| `table-layout.php` | variante a chiavi piatte, residuo storico |

> **Verificato contro il codice**: i due file elencavano solo `table-layout.php`
> e dichiaravano "Languages: 3 (IT, EN, DE)". `Modules/UI/lang/` contiene **11
> locale** (ar, cs, de, en, es, fr, it, nl, pt_BR, pt_PT, ru) piu' `it.json`.
> `opening_hours.php`, `opening_hours_field.php`, `user_calendar.php`,
> `components.php` e `table-layout.php` esistono in it/en/de;
> `table_layout_enum.php` — l'unico che l'enum legge davvero — esiste in **it ed
> en, ma non in de**: in tedesco le etichette di `TableLayoutEnum` ricadono sul
> fallback. Ridurre la famiglia `table-layout*.php` / `table_layout*.php` a un
> solo file e aggiungere la versione DE sono due interventi aperti.

## Quick start

### Abilitare il modulo

```bash
# dalla cartella laravel/
php artisan module:enable UI

# compilare gli asset
npm run build
```

### Configurazione

La configurazione del modulo e' `Modules/UI/config/config.php`, caricata da
`XotBaseServiceProvider::registerConfig()`, che fa il glob di tutti i `*.php`
sotto `config/` del modulo (`XotBaseServiceProvider.php:181-188`):

```php
// Modules/UI/config/config.php
return [
    'name' => 'UI',
    'description' => 'Modulo per la gestione dell\'interfaccia utente e componenti',
    'icon' => 'ui-icon',
    'navigation' => [
        'enabled' => true,
        'sort' => 90,
    ],
    'routes' => [
        'enabled' => true,
        'middleware' => ['web', 'auth'],
    ],
    'providers' => [
        'Modules\\UI\\Providers\\UIServiceProvider',
    ],
];
```

### Test

```bash
cd laravel

# i due argomenti servono entrambi: --test-directory dice a Pest dove fare il
# bootstrap, il percorso limita la raccolta al modulo (vedi laravel/AGENTS.md)
vendor/bin/pest --test-directory=Modules/UI/tests Modules/UI/tests

# analisi statica
vendor/bin/phpstan analyse Modules/UI
```

> **Verificato contro il codice**: il "Quick Start" dei due file era inventato
> per intero e qui e' stato riscritto, non riportato.
> `php artisan vendor:publish --tag=ui-config` non pubblica niente e
> `config/ui.php` non esiste (la config del modulo e' `config/config.php`);
> `php artisan ui:publish-components`, `ui:list-components` e
> `ui:test-components` non esistono — `Modules/UI/app/Console/Commands/`
> contiene solo `_components.json`, nessun comando;
> `php artisan test --testsuite=UI` non esiste, `phpunit.xml:13-15` definisce
> una sola testsuite, `Application`, su `Modules/*/tests`;
> `./vendor/bin/phpstan analyze Modules/UI --level=9` sbaglia due cose — il
> sottocomando e' `analyse` e il livello non va passato, perche' `phpstan.neon:65`
> fissa `level: max`.
>
> Il `config/ui.php` immaginario dichiarava quattro cose che restano desiderata
> utili, non implementate: `components.prefix`, `components.auto_discovery`,
> `components.cache`, `themes.default`/`themes.dark_mode` e
> `table_layouts.default`. Oggi il prefisso dei componenti non e' configurabile
> (lo fissa `anonymousComponentPath`, senza prefisso), il dark mode vive in
> `DarkModeSwitcherWidget` e in `ui/light-dark-switch.blade.php`, e il layout di
> default lo da' `TableLayoutEnum::init()`, che restituisce `LIST`
> (`Modules/UI/app/Enums/TableLayoutEnum.php:31-34`). Se la configurabilita'
> serve, sono feature da aprire come issue.

## Troubleshooting

### Componente non trovato

Controllare che il file stia sotto `Modules/UI/resources/views/components/` e che
il nome sia in minuscolo. Non esiste un comando `artisan` che elenchi i
componenti: la registrazione avviene a runtime in
`XotBaseServiceProvider::registerBladeComponents()` (riga 121), che ignora
silenziosamente un percorso non valido (righe 126-130) — un componente che non
compare e' quasi sempre un percorso sbagliato, non una cache.

```bash
php artisan view:clear
php artisan optimize:clear
```

### Traduzione mancante, oppure a schermo compare `fix:...`

`TransTrait::transClass()` restituisce `fix:<chiave completa>` quando non trova
niente (`TransTrait.php:93`): la stringa `fix:` sullo schermo dice esattamente
quale chiave manca. Controllare `Modules/UI/lang/{locale}/`, ricordando che per
gli Enum la chiave e' `<modulo>::<classe_snake>.values.<case>.<campo>`.

### Layout non responsive

Verificare il valore di `TableLayoutEnum`: `getTableContentGrid()` restituisce
`null` per `LIST`, e `contentGrid(null)` **disattiva** la griglia. Per avere le
colonne responsive serve `TableLayoutEnum::GRID`.

## Integrazione BMAD

### Kit BMAD owner (canonico)

- Indice BMAD del modulo
- Audit
- Epic e story
- Brainstorming
- Decision log
- Philosophy
- Inventario Livewire
- [Story del modulo](../../stories)

### Workflow consigliati

#### Fase 1 — Analysis

```bash
bmad-domain-research      # Studio design system, componenti
bmad-technical-research   # Valutazione Tailwind, Filament v5
```

#### Fase 2 — Planning

```bash
bmad-create-prd           # PRD design system: tokens, componenti, temi
bmad-create-ux-design     # UX per componenti UI
```

#### Fase 3 — Solutioning

```bash
bmad-create-architecture        # Architettura design system
bmad-create-epics-and-stories   # Epic: componenti, temi, tokens
```

#### Fase 4 — Implementation

```bash
bmad-sprint-planning      # Sprint planning
bmad-dev-story            # Implementazione componenti
bmad-code-review          # Review con focus su accessibilita'
```

### Agenti specializzati

| Agente | Ruolo | Quando usarlo |
|--------|-------|---------------|
| Sally | UX Designer | Design system, componenti |
| Amelia | Developer | Implementazione componenti |
| Quinn | QA | Test di accessibilita' |

## Contributing

### Checklist

- [ ] Il codice passa `vendor/bin/phpstan analyse Modules/UI` (`level: max`)
- [ ] Test aggiunti ed eseguiti con Pest sul modulo
- [ ] Documentazione aggiornata
- [ ] Traduzioni complete e sincronizzate (almeno IT/EN/DE)
- [ ] Componenti testati
- [ ] Responsive design verificato
- [ ] ARIA label presenti

### Convenzioni

- **Nomi dei componenti**: sempre minuscoli, separati da trattini
- **Chiavi di traduzione**: `modulo::component.field.label`
- **Props**: sempre tipizzate
- **Accessibility**: ARIA label sempre
- **Nomi dei file `.md`**: minuscoli, senza date; le date stanno nel frontmatter
  ([convenzione-file-md-rule.md](../../../../../../docs/agenti-e-operazioni/rules/convenzione-file-md-rule.md))

## Stato qualita'

| Voce | Valore | Fonte |
|------|--------|-------|
| PHPStan | `level: max` configurato per tutti i moduli | `laravel/phpstan.neon:65` |
| Laravel | `^13.0` | `Modules/Xot/composer.json` |
| Filament | `^5.11.2` | `Modules/Xot/composer.json` |
| Componenti Blade | 248 file `.blade.php` sotto `components/` | conteggio su disco |
| Widget Filament | 12 in `app/Filament/Widgets/` | conteggio su disco |
| Locale di traduzione | 11 (+ `it.json`) | `Modules/UI/lang/` |
| Moduli nell'ecosistema | 19, di cui 18 oltre a UI | `laravel/Modules/` |
| Licenza | MIT | `Modules/UI/composer.json` |

> **Verificato contro il codice**: la tabella sostituisce i blocchi "Stato
> Qualita' / Achievements / Statistics" dei due file, che erano ripetuti tre
> volte a testa e si contraddicevano fra "PHPStan Level 9" e "PHPStan level 10"
> nella stessa riga. `phpstan.neon:65` fissa `level: max`, quindi entrambe le
> etichette sono superate: il livello e' quello massimo che la versione
> installata di PHPStan offre, e non va riscritto a mano nei documenti.
> "50+ Blade components" e "20+ widget" erano sottostimati il primo (248) e
> sovrastimati il secondo (12). Le metriche non verificabili dei due file —
> "Component Rendering < 50ms", "Bundle Size < 200KB", "Accessibility Score
> 98/100", "Test Coverage 95%", "Performance Score 97/100" — non sono riportate:
> nessuna misura nel repository le sostiene, e nessuno dei due file citava uno
> strumento che le avesse prodotte. Vanno rimesse solo insieme al comando che le
> genera. Anche la licenza era in contraddizione: il frontmatter del lato
> maiuscolo diceva `Proprietary`, il corpo diceva `MIT`; `composer.json` dice
> MIT.

### CI e semantic versioning

Workflow: `.github/workflows/semantic-versioning.yml`.
Il rispetto della convenzione sui nomi e sul frontmatter dei file `.md` e'
verificato da `.github/workflows/guard.yml` sui soli file aggiunti o modificati
dalla pull request.

## Gap analysis

Cosa mancherebbe al design system, dal piu' al meno urgente:

| Gap | Severita' | Suggerimento |
|-----|-----------|--------------|
| Nessun sistema di componenti React/Vue separato | Alta | Creare `UI/Components` come package JS separato con storybook |
| Manca un tema dark/light mode nativo | Alta | Aggiungere un componente `ThemeSwitch` e la configurazione in `MetatagData` |
| Nessuna component library per il frontend pubblico | Alta | Creare `UI/PublicComponents` con componenti Folio/Volt esportabili |
| Mancano design tokens per tipografia e spacing | Media | Definire `DesignTokens` con scala tipografica e spacing system |
| Nessun sistema di componenti iconografici | Media | Aggiungere `IconRegistry` con SVG sprites |
| Manca documentazione visuale dei componenti | Media | Creare `UI/ComponentCatalogue` con esempi interattivi |
| Nessun sistema di responsive preview | Bassa | Aggiungere un tool di preview per dispositivi |
| Mancano componenti per dashboard avanzate | Bassa | Chart widget avanzati (grafici, mappe, heatmap) |
| Nessun a11y testing automatizzato | Bassa | Aggiungere `pa11y` o `axe-core` nella pipeline CI |

### Roadmap

Temi, in ordine di priorita' e senza date — i due file originali li attribuivano
a "Q1/Q2/Q3 2025", trimestri gia' passati alla data di questa unione:

- **Advanced Components** — componenti interattivi avanzati
- **Theme System** — sistema di temi personalizzabili
- **Animation Library** — libreria di animazioni CSS
- **Component Builder** — builder visuale dei componenti
- **Accessibility Tools** — strumenti di accessibilita'
- **Performance Monitoring** — monitoraggio delle performance dei componenti
- **Advanced Layouts** — layout avanzati e dinamici
- **AI Component Generation** — generazione automatica di componenti
- **Real-time Collaboration** — collaborazione in tempo reale

## Collegamenti

### Documentazione del modulo (esiste)

- Indice docs UI · [00-index](../../00-index.md)
- Architettura · Pattern di architettura
- ADR · Contratti delle Action
- Philosophy · Philosophy e regole dev
- On-Demand Pattern · Performance · Project Structure
- Glossario · Pattern · Troubleshooting
- Conflitti di maiuscole nel modulo
- Bugfix: icone mancanti · Bugfix: action di table layout
- Analisi DRY/KISS · Audit di ridondanza
- Manuale d'uso per attori · [Manuali](../../manuals)
- ECC · [LLM wiki](../llm-wiki) · [Standard](raccolta-funzionalita.md)
- Report upgrade Filament 4.x · [Changelog](raccolta-funzionalita.md#changelog-3bd14d0781)

### Moduli collegati

- [Xot](../../../../Xot/docs) — framework core e convenzioni
- [User](../../../../User/docs) — gestione utenti e autenticazione
- [Lang](../../../../Lang/docs) — gestione traduzioni
- [Cms](../../../../Cms/docs) — blocchi e contenuti
- [Media](../../../../Media/docs) — asset e upload

> **Verificato contro il codice (contraddizione fra i due file)**: il lato
> minuscolo linkava i moduli come `../Xot/docs/README.md`, il lato maiuscolo come
> `../../../Xot/docs/README.md`. Vince il secondo: da
> `Modules/UI/docs/bmad/`, `../../../` risale a `Modules/`. Il lato maiuscolo
> sbagliava comunque `Performance`, `Progressioni` (`../Performance/docs/`) e
> questi due moduli **non esistono** in questo repository — vengono da un altro
> progetto della stessa famiglia e sono stati rimossi dalla lista.

### Regole di progetto

- [Regole operative](../../../../../../docs/agenti-e-operazioni/rules)
- [Convenzione dei file markdown](../../../../../../docs/agenti-e-operazioni/rules/convenzione-file-md-rule.md)
- [Collisioni di maiuscole nei nomi dei file](../../../../../../docs/qualita/audits/collisioni-maiuscole-nomi-file.md)
- [AGENTS.md](../../../../../AGENTS.md) — stack con le versioni reali e quick start

### Documenti citati dai file originali che non esistono

Conservati qui perche' il riferimento e' informazione — qualcuno aveva in mente
questi documenti — ma **non linkati**, per non alimentare il 61% di link rotti
della documentazione ([#225](https://github.com/laraxot/base_quaeris_fila5/issues/225)).
Da scrivere o da cancellare dalla lista:

`components.md`, `design-system.md`, `best-practices-3.md`, `blade-components.md`,
`form-components.md`, `table-components.md`, `filament-components-2.md`,
`table-layout-enum-complete-guide.md`, `table-layout-enum-usage.md`,
`filament-fileupload.md`, `filament-best-practices-2.md`,
`theme-translation-sync.md`, `translation_rules.md`,
`opening_hours_translation_improvement.md`, `widgets.md`, `phpstan/README.md`,
`clean-code/README.md`, `ai-methodologies.md`, `qmd-setup.md`,
`bmad/quick-reference.md`, `bmad/setup-guide.md`, `bmad/filament-blueprint.md`,
`bmad/project-context.md`, `bmad-planning.md`, `bmad-brainstorming.md`,
`archive/architecture-rules-2.md`, `archive/navigation-components.md`,
`archive/table_layout_enum_analysis.md`, `archive/never_use_label_rule.md`,
`archive/transclass_rule.md`, `archive/opening_hours_translation_fix.md`,
`wiki/_integration/widgets.md`, `s3test-bugfix-null-errorcode.md`,
`awstest-bugfix-undefined-variable.md`, `s3test-method-duplication-bugfix.md`,
`phpstan-level10-bugfixes-comprehensive.md`,
`../../.cursor/rules/ui-components-rules.mdc`.

Stessa sorte per la sezione "Standard Rules & Workflow", che puntava a tre
documenti di metodologia fuori dal modulo, nessuno dei quali esiste:
`docs/wiki/concepts/bmad-method.md`,
`docs/wiki/concepts/llm-wiki-governance.md` e
`bashscripts/ai/wiki/concepts/context-token-optimization.md#context-engineering`.
E' lo stesso buco che `CLAUDE.md` documenta per `docs/wiki/rules/`: le regole
vere stanno in [docs/rules/](../../../../../../docs/agenti-e-operazioni/rules), la wiki `concepts/` non
e' mai stata scritta.

I quattro bugfix `s3test*`/`awstest*` riguardano il modulo `CloudStorage`, non
UI: erano arrivati qui con uno dei merge automatici.

## Support e maintainer

- **Team**: Laraxot Development Team
- **Issue**: [GitHub Issues del progetto](https://github.com/laraxot/base_quaeris_fila5/issues)
- **Repository del modulo**: [laraxot/module_ui_fila5](https://github.com/laraxot/module_ui_fila5)
- **Autore**: Marco Sottana — `marco.sottana@gmail.com` (`Modules/UI/composer.json`)

> **Verificato contro il codice**: i due file indicavano `ui@laraxot.com`,
> `https://github.com/laraxot/ui-module/issues`, `https://docs.laraxot.com/ui` e
> un invito Discord. Nessuno dei quattro corrisponde a qualcosa in questo
> repository: `Modules/UI/composer.json` dichiara
> `homepage: https://github.com/laraxot/module_ui_fila5.git` e un solo autore.
> I recapiti non verificabili sono stati rimossi.


<a id="advanced-form-components-3e3e1561be"></a>

## Componenti Form Avanzati

Fonte `bmad/advanced-form-components.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
bmad_status: active
scope: ui-docs
updated: 2026-10-06
title: "Componenti Form Avanzati"
type: note
status: draft
tags: [docs, ui, bmad]
qmd: "componenti form avanzati ui"
~~~

</details>

# Componenti Form Avanzati

## 📝 Input Avanzati

### Input con Icona
```html
<div class="input-group">
  <span class="input-group-text">
    <i class="fas fa-user"></i>
  </span>
  <input type="text" class="form-control" placeholder="Username">
</div>
```

### Input con Validazione
```html
<div class="form-group">
  <label for="email">Email</label>
  <input
    type="email"
    id="email"
    type="email"
    id="email"
    class="form-control is-invalid"
    aria-describedby="email-error"
  >
  <div id="email-error" class="invalid-feedback">
    Inserisci un indirizzo email valido
  </div>
</div>
```

### Input con Autocompletamento
```html
<div class="form-group">
  <label for="search">Cerca</label>
  <input
    type="text"
    id="search"
    type="text"
    id="search"
    class="form-control"
    list="suggestions"
    autocomplete="off"
  >
  <datalist id="suggestions">
    <option value="Suggerimento 1">
    <option value="Suggerimento 2">
  </datalist>
</div>
```

## 📅 Selezione Data e Ora

### DatePicker
```html
<div class="form-group">
  <label for="date">Data</label>
  <div class="input-group datepicker">
    <input
      type="text"
      id="date"
      type="text"
      id="date"
      class="form-control"
      data-date-format="dd/mm/yyyy"
    >
    <span class="input-group-text">
      <i class="fas fa-calendar"></i>
    </span>
  </div>
</div>
```

### TimePicker
```html
<div class="form-group">
  <label for="time">Ora</label>
  <div class="input-group timepicker">
    <input
      type="text"
      id="time"
      type="text"
      id="time"
      class="form-control"
      data-time-format="HH:mm"
    >
    <span class="input-group-text">
      <i class="fas fa-clock"></i>
    </span>
  </div>
</div>
```

## 📊 Input Numerici

### Range Slider
```html
<div class="form-group">
  <label for="range">Range</label>
  <input
    type="range"
    id="range"
    type="range"
    id="range"
    class="form-range"
    min="0"
    max="100"
    step="1"
  >
  <div class="range-value">50</div>
</div>
```

### Input con Step
```html
<div class="form-group">
  <label for="quantity">Quantità</label>
  <div class="input-group">
    <button class="btn btn-outline-secondary" type="button">-</button>
    <input
      type="number"
      id="quantity"
      type="number"
      id="quantity"
      class="form-control text-center"
      min="0"
      max="100"
      step="1"
      value="1"
    >
    <button class="btn btn-outline-secondary" type="button">+</button>
  </div>
</div>
```

## 📎 Upload File

### Drag & Drop
```html
<div class="upload-area">
  <input type="file" id="file" class="d-none">
  <label for="file" class="upload-label">
    <i class="fas fa-cloud-upload-alt"></i>
    <span>Trascina i file qui o clicca per selezionare</span>
  </label>
  <div class="upload-preview"></div>
</div>
```

### Preview Immagini
```html
<div class="image-upload">
  <input type="file" id="image" accept="image/*" class="d-none">
  <label for="image" class="image-preview">
    <img src="placeholder.jpg" alt="Preview">
    <div class="image-overlay">
      <i class="fas fa-camera"></i>
      <span>Cambia immagine</span>
    </div>
  </label>
</div>
```

## 🎨 Stili e Comportamenti

### Focus States
```scss
.form-control {
  &:focus {
    border-color: $primary;
    box-shadow: 0 0 0 0.2rem rgba($primary, 0.25);
  }

  &.is-invalid {
    border-color: $danger;


  &.is-invalid {
    border-color: $danger;

    &:focus {
      box-shadow: 0 0 0 0.2rem rgba($danger, 0.25);
    }
  }
}
```

### Animazioni
```scss
.input-group {
  transition: all 0.3s ease;
  &:focus-within {
    transform: translateY(-1px);
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
  }
}
```

## 🔗 Collegamenti
- [Componenti Base](./base-components.md)
- [Feedback](./feedback-components.md)
- [Accessibilità](./standards/accessibility.md)
- [Performance](./standards/performance.md)
# Componenti Form Avanzati
## 📝 Input Avanzati
### Input con Icona
```html
<div class="input-group">
  <span class="input-group-text">
    <i class="fas fa-user"></i>
  </span>
  <input type="text" class="form-control" placeholder="Username">
</div>
```
### Input con Validazione
<div class="form-group">
  <label for="email">Email</label>
  <input
    type="email"
    id="email"
    class="form-control is-invalid"
    aria-describedby="email-error"
  >
  <div id="email-error" class="invalid-feedback">
    Inserisci un indirizzo email valido
  </div>
### Input con Autocompletamento
  <label for="search">Cerca</label>
    type="text"
    id="search"
    class="form-control"
    list="suggestions"
    autocomplete="off"
  <datalist id="suggestions">
    <option value="Suggerimento 1">
    <option value="Suggerimento 2">
  </datalist>
## 📅 Selezione Data e Ora
### DatePicker
  <label for="date">Data</label>
  <div class="input-group datepicker">
    <input
      type="text"
      id="date"
      class="form-control"
      data-date-format="dd/mm/yyyy"
    >
    <span class="input-group-text">
      <i class="fas fa-calendar"></i>
    </span>
### TimePicker
  <label for="time">Ora</label>
  <div class="input-group timepicker">
      id="time"
      data-time-format="HH:mm"
      <i class="fas fa-clock"></i>
## 📊 Input Numerici
### Range Slider
  <label for="range">Range</label>
    type="range"
    id="range"
    class="form-range"
    min="0"
    max="100"
    step="1"
  <div class="range-value">50</div>
### Input con Step
  <label for="quantity">Quantità</label>
  <div class="input-group">
    <button class="btn btn-outline-secondary" type="button">-</button>
      type="number"
      id="quantity"
      class="form-control text-center"
      min="0"
      max="100"
      step="1"
      value="1"
    <button class="btn btn-outline-secondary" type="button">+</button>
## 📎 Upload File
### Drag & Drop
<div class="upload-area">
  <input type="file" id="file" class="d-none">
  <label for="file" class="upload-label">
    <i class="fas fa-cloud-upload-alt"></i>
    <span>Trascina i file qui o clicca per selezionare</span>
  </label>
  <div class="upload-preview"></div>
### Preview Immagini
<div class="image-upload">
  <input type="file" id="image" accept="image/*" class="d-none">
  <label for="image" class="image-preview">
    <img src="placeholder.jpg" alt="Preview">
    <div class="image-overlay">
      <i class="fas fa-camera"></i>
      <span>Cambia immagine</span>
    </div>
## 🎨 Stili e Comportamenti
### Focus States
```scss
.form-control {
  &:focus {
    border-color: $primary;
    box-shadow: 0 0 0 0.2rem rgba($primary, 0.25);
  }
  &.is-invalid {
    border-color: $danger;
    &:focus {
      box-shadow: 0 0 0 0.2rem rgba($danger, 0.25);
    }
}
### Animazioni
.input-group {
  transition: all 0.3s ease;
  &:focus-within {
    transform: translateY(-1px);
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
## 🔗 Collegamenti
- [Componenti Base](./base-components.md)
- [Feedback](./feedback-components.md)
- [Accessibilità](./standards/accessibility.md)

```


<a id="advanced-form-components-e1ddf8f3b3"></a>

## Componenti Form Avanzati

Fonte `bmad/advanced_form_components.md`

Testo uguale o quasi a [Componenti Form Avanzati](#advanced-form-components-3e3e1561be). Originale: `git show f6c6bfbc93:laravel/Modules/UI/docs/wiki/reference/raccolta-storie-e-requisiti.md`.


<a id="agent-confidence-discipline-376e6c84d5"></a>

## Disciplina agenti per massimizzare la confidenza

Fonte `bmad/agent-confidence-discipline.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Disciplina agenti per massimizzare la confidenza"
type: rule
tags: [agent, confidence, verification]
created: "2026-05-26"
updated: "2026-05-26"
related:
  - "../../Xot/docs/wiki/concepts/agent-confidence-discipline.md"
issue: "https://github.com/provtv/<nome repository>/issues/152"
qmd: "disciplina agenti per massimizzare la confidenza ui"
status: superseded
superseded_by: ../wiki/agent-confidence-discipline.md
~~~

</details>

# Disciplina agenti per massimizzare la confidenza

Regola canonica: [../../Xot/docs/wiki/concepts/agent-confidence-discipline.md](../../Xot/docs/wiki/concepts/agent-confidence-discipline.md).

Sintesi: verificare prima di affermare; riprodurre prima di correggere; documentare prove, dubbi e rischio residuo; rispondere in italiano sintetico.


<a id="agent-confidence-protocol-9f93f9596f"></a>

## Massima confidenza agente

Fonte `bmad/agent-confidence-protocol.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Massima confidenza agente"
type: reference
tags: [agents, confidence, verification]
created: "2026-05-26"
updated: "2026-05-26"
related:
  - "../../../../../docs/wiki/rules/agent-confidence-protocol.md"
status: superseded
superseded_by: ../wiki/agent-confidence-protocol.md
~~~

</details>

# Massima confidenza agente

Stub DRY. Regola canonica: [../../../../docs/wiki/rules/agent-confidence-protocol.md](../../../../../docs/wiki/rules/agent-confidence-protocol.md).

Checklist locale: issue GitHub, wiki owner, file letti a chunk, gate eseguiti, log aggiornato, limiti dichiarati.


<a id="agent-edit-discipline-5f7d4837fa"></a>

## agent edit discipline

Fonte `bmad/agent-edit-discipline.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
module: theme
topic: agent-edit-discipline
canonical: ../../../Themes/docs/shared-components/agent-edit-discipline.md
title: "agent edit discipline"
type: note
updated: 2026-10-07
tags: [docs, ui, bmad]
qmd: "agent edit discipline ui"
status: superseded
superseded_by: ../wiki/agent-edit-discipline.md
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/agent-edit-discipline.md


<a id="ai-methodologies-106f54876d"></a>

## ai methodologies

Fonte `bmad/ai-methodologies.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
module: theme
topic: ai-methodologies
canonical: ../../../Themes/docs/shared-components/ai-methodologies.md
title: "ai methodologies"
type: note
updated: 2026-10-07
tags: [docs, ui, bmad]
qmd: "ai methodologies ui"
status: superseded
superseded_by: ../wiki/ai-methodologies.md
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/ai-methodologies.md


<a id="module-boundary-b02a929320"></a>

## UI: architettura BMAD

Fonte `bmad/architecture/module-boundary.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "UI: architettura BMAD"
type: architecture
status: active
module: UI
created: 2026-09-28
updated: 2026-09-28
qmd: "UI architettura confini componenti PHP Laravel Filament"
tags: [docs, ui, bmad]
~~~

</details>

# UI: architettura

## Scopo osservato

Componenti UI riutilizzabili e design system. Scheda derivata da `module.json`, struttura `app/` e conteggi del repository; non sostituisce decisioni architetturali non ancora approvate.

## Inventario verificato

- PHP in `app/`: 121 file.
- Test PHP in `tests/`: 77 file.
- Aree applicative: `Enums`, `Forms`, `Http`, `Filament`, `Services`, `Contracts`, `Models`, `Console`, `Data`, `Actions`, `Traits`, `Providers`, `View`, `Rules`, `Datas`, `Livewire`, `Adapters`.
- Persistenza: `database/factories`, `database/migrations`, `database/seeders` presenti.

## Confini

Il modulo espone risorse, azioni e contratti verso i consumatori; la logica di dominio deve restare nelle Action e nei modelli del modulo. Le dipendenze verso Xot, User, Tenant e UI vanno verificate tramite namespace/import reali prima di ogni estensione.

## Decisioni da confermare

1. API pubblica e invarianti.
2. Flussi che richiedono transazioni, autorizzazione e audit.
3. Copertura Pest rappresentativa.
4. Integrazioni esterne obbligatorie od opzionali.

## Gate

PHPStan level max con `laravel/phpstan.neon` immutabile, Pint, Pest nello scope e verifica dei marker di merge. Ogni modifica deve avere lock e story BMAD.


<a id="architecture-93fb08bfac"></a>

## UI: Architettura BMAD

Fonte `bmad/architecture.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "UI: Architettura BMAD"
type: architecture
tags: [bmad, ui, architecture, design-system]
created: 2026-09-26
updated: 2026-09-28
qmd: "UI architettura mappa reale modelli colonne form azioni provider"
module: UI
related:
  - ./architecture/module-boundary.md
  - ./brainstorming.md
  - ./README.md
  - ./epics/epic-1-design-system-components.md
status: draft
~~~

</details>

# UI: Architettura

> **SUMMARY**: mappa reale del modulo UI: namespace `Modules\UI`, 4 modelli Eloquent senza Resource CRUD, 15 colonne Tabella, 18 campi Form (+1 in `app/Forms`), 14 blocchi, 11 widget Filament, 6 Action, 3 contratti, servizi con fallback `Null*` per Map/Geocoding, 4 provider. Derivata da `find app -type d` e `ls` sui file, non da supposizioni.

## Shard di architettura

- [architecture/module-boundary.md](raccolta-storie-e-requisiti.md#module-boundary-b02a929320): confini, conteggi, decisioni da confermare, gate

## Namespace e composizione

- Root: `Modules\UI`, alias modulo `ui` (`module.json`).
- Provider dichiarati in `module.json`: `Modules\UI\Providers\UIServiceProvider`, `Modules\UI\Providers\Filament\AdminPanelProvider`.
- Inventario: **121 file PHP in `app/`**, **77 file PHP in `tests/`** (18 in `tests/Feature/`).

## Modelli

`app/Models/`: tutti estendono `Modules\Xot\Models\BaseModel` (i docblock dichiarano esplicitamente l'assenza del modulo FormBuilder).

| Modello | Ruolo | Note |
|---------|-------|------|
| `Category.php` | categorie: `parent_id`, `sort_order`, `is_active`, `slug`, `icon` (tabella `categories`) | factory `Modules\UI\Database\Factories\CategoryFactory`; nessun metodo di relazione, la gerarchia è portata dalla colonna `parent_id` |
| `Collection.php` | contenitori con `name`, `type`, `description` | factory `CollectionFactory` |
| `FieldOption.php` | opzioni dei campi selezione | factory `FieldOptionFactory` |
| `Policies/UiBasePolicy.php` | policy base del modulo | provata da `tests/Fixtures/UiBasePolicyBehaviorConcretePolicy.php` |

Relazioni autoreferenziate: il modello non dichiara metodi `children`/`parent`; l'albero è ricostruito lato UI dai campi `app/Filament/Forms/Components/Children.php` e `ParentSelect.php` sulla colonna `parent_id`.

## Risorse Filament

- `app/Filament/Resources/` contiene **solo** `Pages/BaseListRecords.php`: il modulo non dichiara Resource CRUD proprie.
- `app/Filament/Pages/Dashboard.php`, `app/Filament/Clusters/Test.php`.
- Le Resource di dominio vivono nei moduli consumatori; UI fornisce solo le primitive.

## Primitive UI

### Colonne Tabella (`app/Filament/Tables/Columns/`)

`AddressColumn`, `DummyActionsColumn`, `GroupColumn`, `IconColumn`, `IconStateColumn`, `IconStateGroupColumn`, `IconStateSplitColumn`, `IDColumn`, `OpeningHoursColumn`, `OrderColumn`, `PersonColumn`, `SelectStateColumn`, `SortableIdColumn`, `TimestampColumn`, `TreeColumn`.

### Campi Form

- `app/Filament/Forms/Components/`: `AddressField`, `Children`, `EnumSelect`, `IconPicker`, `InlineDatePicker`, `OpeningHoursField`, `OrderColumn`, `ParentSelect`, `PasswordStrengthField`, `PersonSection`, `RadioBadge`, `RadioCollection`, `RadioIcon`, `RadioImage`, `SelectState`, `TreeField`, `YearSelect`, `Field/QrReader`.
- `app/Forms/Components/RadioCardSelector.php`: selettore a card, fuori dal namespace Filament.
- `app/Filament/Components/SpatieDocumentUpload.php`: upload documenti con Spatie.
- Versioni non attive: `LocationSelector.php.old`, `LocationSelector.php.to_geo`.

### Blocchi e View component

- `app/Filament/Blocks/`: `Category`, `Contact`, `Heading`, `Hero`, `Image`, `ImagesGallery`, `ImageSpatie`, `Navigation`, `Page`, `Paragraph`, `Post`, `Slider`, `Title`, `VideoSpatie`.
- Rendering: `app/View/Components/Render/Block.php` e `Render/Blocks.php`.
- Layout: `BreadLink`, `DarkModeSwitcher`, `Logo`, `Navbar`, `Sidebar`, `Std`, `Svg`, `Page/WithSidebar`, `Blocks/Hero/Simple`.

### Widget Filament (`app/Filament/Widgets/`)

`DarkModeSwitcherWidget`, `GroupWidget`, `HeroWidget`, `OverlookWidget`, `RedirectWidget`, `RowWidget`, `StatWithIconWidget`, `StatsOverviewWidget`, `TestChartWidget`, `TestWidget`, `UserCalendarWidget`. Varianti non attive presenti come file disabilitati: `UserCalendarWidget.php.disabled`, `.disabled2`, `.fila3`.

### Azioni di tabella

`app/Filament/Actions/Header/TableLayoutToggleHeaderAction.php`, `app/Filament/Actions/Table/TableLayoutToggleTableAction.php`, con i trait `Table/TableLayoutTrait.php` e `Table/HasTableLayout.php`.

## Action

| File | Responsabilità |
|------|----------------|
| `app/Actions/Block/GetAllBlocksAction.php` | elenco dei blocchi disponibili |
| `app/Actions/Block/ResolveLocalizedBlockDataAction.php` | dati blocco tradotti |
| `app/Actions/Datetime/GetDaysMappingAction.php` | mapping giorni localizzati |
| `app/Actions/Icon/GetAllIconsAction.php` | catalogo icone |
| `app/Actions/GetUserDataAction.php` | dati utente per la UI |
| `app/Actions/Panel/ApplyCalendarToPanelAction.php` | applica il calendario al pannello (`.disabled` = versione parkata) |

## Contratti, enum, dati, regole

- Contratti: `HasTableLayout` (implementato da `TableLayoutTrait`), `MapServiceContract`, `GeocodingServiceContract`.
- Enum: `CornerPositionEnum`, `FieldTypeEnum`, `TableLayout` (enum string con `EnumTrait`), `TableLayoutEnum` (enum Filament con `HasColor`/`HasIcon`/`HasLabel`).
- Dati: `app/Datas/{SliderData,SliderDataCollection,ThemeMetadataData,UserData}.php` e `app/Data/UserData.php`.
- Regole: `app/Rules/OpeningHoursRule.php` (test `tests/Unit/OpeningHoursRuleTest.php`).

## Servizi e dipendenze

- Nessuna classe applicativa in `app/Services`: gli use case vivono in `app/Actions/`.
- Fallback Map/Geocoding: `app/Adapters/Map/NullMapServiceAdapter.php`, `NullGeocodingServiceAdapter.php`. I docblock li descrivono come *"Fallback quando il modulo Geo non è installato"*.
- Dipendenza da Xot: `XotBaseServiceProvider`, `XotBaseRouteServiceProvider`, `XotBasePanelProvider`, `Xot\Models\BaseModel`, `Xot\Traits\EnumTrait`, `GetModulePathByGeneratorAction` (registrazione Blade component).

## Config, traduzioni, database

- `config/config.php`, `config/laravel-localization.php`, `config/laravellocalization.php` (ultimi due con nome duplicato: rischio di divergenza).
- `resources/lang/it` e `resources/lang/en`: `auth.php`, `blocks.php`, `datepicker.php`, `ui.php`.
- `database/factories/`, `database/migrations/`, `database/seeders/`.

## Test

- `tests/Feature/`: 18 file (colonne, campi, componenti, `UIBusinessLogicTest`, `WidgetBusinessLogicTest`, `DarkModeToggleTest`, `Filament/Widgets/StatsOverviewWidgetTest`).
- `tests/Unit/`: widget (`RowWidgetTest`, `StatWithIconWidgetTest`), enum (`TableLayoutEnumTest`, `UIEnumsCoverageTest`), trait (`Traits/HasTableLayoutPageContractTest`), sicurezza (`Security/BladeXssMitigationsTest`), policy (`UiBasePolicyBehaviorTest`).
- Supporto: `tests/Support/EnsuresUiDatabaseSchema.php` (cfr. story `stories/ensures-ui-database-schema-trait-unused.story.md`).

## Tabella file → responsabilità (sintesi)

| File | Responsabilità |
|------|----------------|
| `app/Providers/UIServiceProvider.php` | bootstrap modulo, registrazione Blade component |
| `app/Providers/Filament/AdminPanelProvider.php` | pannello Filament del modulo |
| `app/Contracts/HasTableLayout.php` | contratto layout tabella |
| `app/Enums/TableLayoutEnum.php` | valori layout supportati da Filament |
| `app/Filament/Tables/Columns/*` | rendering colonne riusabili |
| `app/Filament/Forms/Components/*` | campi form riusabili |
| `app/Filament/Blocks/*` | blocchi di contenuto |
| `app/Services/Map/Null*` e `app/Adapters/Map/Null*` | fallback quando Geo non è installato |
| `app/Models/Category.php` | gerarchia categorie tramite colonna `parent_id` (tabella `categories`) |

## Stato qualità e milestone

- PHPStan: da verificare con `./vendor/bin/phpstan analyse Modules/UI` (non eseguito in questa campagna).
- Pest: da eseguire in ambiente non produzione (host `10.100.200.15` escluso).
- Marker di merge e lock: monitorati dalle story `stories/root-hygiene-conflict-markers.story.md` e `stories/git-status-fleet-merge-markers-ui.story.md`.

## Verifica del 2026-10-14

Confronto di questa mappa con `laravel/Modules/UI`; il testo sopra non e' stato riscritto. Dove diverge, vale questa sezione.

| Affermazione sopra | Stato reale |
|---|---|
| `app/Services/UIService.php`, `ComponentService.php`, `ThemeService.php`, `app/Services/Map/Null*` | residui rimossi; gli use case vivono in Actions e restano gli adapter in `app/Adapters/Map/` |
| `resources/lang/it` e `resources/lang/en` | `resources/lang` non esiste; le traduzioni sono in `lang/` con 11 lingue e `it.json` |
| 15 colonne tabella, 11 widget | 17 colonne (all'elenco mancano `EventColumn` e `OrganizationColumn`), 12 widget (manca `ToastWidget`) |
| 121 file PHP in `app/`, 77 in `tests/` | 123 in `app/`, 81 in `tests/` |
| `LocationSelector.php.old` e `.to_geo` in `Forms/Components` | non ci sono; i file parcheggiati sono `ApplyCalendarToPanelAction.php.disabled`, tre varianti di `UserCalendarWidget.php`, `Http/Kernel.php.no`, `Livewire/Components/Map/InteractiveMap.php.old`, `Traits/TableLayoutTrait.php.bak` |
| PHPStan "non eseguito in questa campagna" | `phpstan analyse Modules/UI` exit 0 il 2026-10-14 |
| Pest "da eseguire in ambiente non produzione" | eseguito con sqlite in memoria: 218 passati, 16 falliti, 1 risky, 109 saltati |

Il frontmatter di questo file ha la chiave `title` ripetuta due volte.


<a id="bmad-dossier-155dd63c2b"></a>

## UI: BMAD dossier

Fonte `bmad/bmad-dossier.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "UI: BMAD dossier"
type: bmad-dossier
module: UI
updated: 2026-10-07
tags: [bmad, ui, accessibility, components]
qmd: "UI module product brief PRD architecture UX security epics gaps release"
issues: ["https://github.com/laraxot/base_fixcity_fila5/issues/383"]
discussions: ["https://github.com/laraxot/base_fixcity_fila5/discussions/392"]
status: draft
~~~

</details>

# UI: BMAD dossier
## Product brief / PRD
Provide one accessible shared UI vocabulary instead of module-specific forks.
## Architecture / UX / security
UI supplies presentation contracts/options; themes compose them and domain modules retain meaning/validation.
## Epics and stories
Component contract; accessibility states; deprecation/duplication cleanup.
## Gaps / release
Complete inventory, keyboard/focus/contrast states and version/deprecation policy need a verified catalog.


<a id="bmad-planning-355dbd317e"></a>

## BMAD Planning: UI

Fonte `bmad/bmad-planning.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "BMAD Planning: UI"
type: bmad-planning
status: active
module: UI
track: quick-flow
created: 2026-10-16
updated: 2026-10-16
tags: [bmad, planning, second-brain, filament-blueprint, ui]
qmd: "bmad planning ui scopo onde filament"
related:
  - ./bmad/brainstorming.md
  - ./bmad/bmad-dossier.md
  - ./bmad-brainstorming.md
  - ./bmad/filament-blueprint.md
~~~

</details>

# Obiettivo

Fornire un vocabolario UI accessibile condiviso invece di fork per-modulo.

## Perché questo owner

- **Utenti:** theme author, module developer
- **Track BMAD:** `quick-flow`
- **Religione:** Actions + Folio/Volt/Filament `XotBase*`; mai Controllers; docs solo in questo `docs/` (mai `bmad-output/`).

## Scope

### In
- contratti presentazione/options
- enum/layout condivisi
- a11y primitives

### Out
- business validation
- Design Comuni page ownership

## Onde di delivery

| Wave | Deliverable | Owner |
|---|---|---|
| 1 | Eliminare duplicazioni layout/trait | UI |
| 2 | Contratto componenti shared | UI + Sixteen |
| 3 | Gate a11y primitives | UI |

## Filament blueprint

Resource/widget di competenza:

- (nessuna Resource Filament in questo owner)

Dettaglio contratto: [filament-blueprint.md](./bmad/filament-blueprint.md).

## Second brain

- Costituzione sintetica: questo file + brainstorming gemello.
- Decisioni durature -> `docs/bmad/decision-log.md` (o dossier topic se gia esiste).
- QMD: indicizzare titoli/qmd; ownership resta nel modulo/tema.

## Definition of Done (planning)

- [ ] Scope in/out condiviso e non contraddetto dal codice owner
- [ ] Onde senza dipendenze circolari cross-owner
- [ ] Blueprint Filament aggiornato (o esplicitamente N/A)
- [ ] Link bidirezionali ai dossier/topic gia esistenti
- [ ] Nessun artefatto in `bmad-output/`


<a id="module-opportunities-7f8b1a9f86"></a>

## UI: brainstorming BMAD

Fonte `bmad/brainstorming/module-opportunities.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "UI: brainstorming BMAD"
type: brainstorming
status: active
module: UI
created: 2026-09-28
updated: 2026-09-28
qmd: "UI brainstorming rischi opportunità domande aperte"
tags: [docs, ui, bmad]
~~~

</details>

# UI: brainstorming

## Punto di partenza

Componenti UI riutilizzabili e design system. L'inventario corrente misura 121 file applicativi e 77 file di test.

## Domande ad alto valore

- Quale problema utente risolve il modulo e quale comportamento è vincolante?
- Quali dati sono autorevoli e quali sono proiezioni o cache?
- Quali ruoli possono leggere, creare, modificare o approvare?
- Quale errore deve essere osservabile senza esporre dati sensibili?
- Quale parte è riusabile e quale è specifica del dominio PTVX?

## Ipotesi da validare

- Le Action sono il punto di orchestrazione del caso d'uso.
- Le Resource Filament sono adattatori, non il luogo della regola di business.
- I test esistenti sono evidenza parziale e vanno confrontati con i flussi esposti.

## Rischi

- Duplicazione tra moduli o tra Form/Table.
- Contratti impliciti nei modelli Eloquent.
- Drift tra documentazione, codice e story status.
- WIP concorrente e marker di merge che falsano i gate.

## Output atteso

Le risposte devono diventare story BMAD con acceptance criteria misurabili, riferimenti a file reali e gate di verifica.


<a id="brainstorming-7630b6d385"></a>

## UI — Brainstorming

Fonte `bmad/brainstorming.md` · stato draft

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "ui bmad brainstorming md"
title: "UI — Brainstorming"
type: note
tags: [bmad, ui, brainstorming, decisioni]
created: 2026-09-28
updated: 2026-09-28
status: draft
~~~

</details>

title: "UI - Brainstorming"
type: note
tags: [bmad, ui, brainstorming, decisioni]
created: 2026-09-28
bmad_status: active
qmd: "UI brainstorming duplicazioni trait enum Map fallback dati config decisioni aperte"
module: UI
related:
  - ./brainstorming/module-opportunities.md
  - ./architecture.md
  - ./architecture/module-boundary.md
  - ./epics/epic-1-design-system-components.md
  - ./stories/STORY-UI-TABLE-LAYOUT-ENUM-TRANSLATIONS.md
---

scope: ui-docs
updated: 2026-10-07
---

### UI - Brainstorming

> **SUMMARY**: il file radice era uno stub (`TODO: brainstorming notes`). Qui si raccoglie l'indice degli shard e le decisioni realmente ancorate ai file del modulo: cinque duplicazioni rilevate con `ls`/`grep` (trait layout, enum layout, fallback Map, `UserData`, config localization) e i file parcheggiati che vanno decisi esplicitamente.

#### Shard

- [brainstorming/module-opportunities.md](raccolta-storie-e-requisiti.md#module-opportunities-7f8b1a9f86) — domande ad alto valore, ipotesi e rischi del modulo

#### Decisioni da prendere (evidenza sui file)

##### D1 — Due implementazioni di `TableLayoutTrait`
- [brainstorming/module-opportunities.md](raccolta-storie-e-requisiti.md#module-opportunities-7f8b1a9f86) - domande ad alto valore, ipotesi e rischi del modulo

#### Decisioni da prendere (evidenza sui file)

##### D1 - Due implementazioni di `TableLayoutTrait`

`app/Traits/TableLayoutTrait.php` e `app/Filament/Actions/Table/TableLayoutTrait.php` espongono entrambe `getTableLayout()`/`setTableLayout()` da sessione, e il contratto `app/Contracts/HasTableLayout.php` è soddisfatto da entrambe. Accanto al primo esiste `app/Traits/TableLayoutTrait.php.bak`.
**Domanda**: quale dei due è il SSoT e l'altro diventa alias? Test di riferimento: `tests/Unit/Traits/HasTableLayoutPageContractTest.php`, `tests/Unit/Enums/TableLayoutEnumTest.php`.

##### D2 — Due enum per il layout
##### D2 - Due enum per il layout

`app/Enums/TableLayout.php` è un enum string con `EnumTrait`; `app/Enums/TableLayoutEnum.php` è un enum Filament che implementa `HasColor`, `HasIcon`, `HasLabel`. Le traduzioni delle label sono tracciate in [stories/STORY-UI-TABLE-LAYOUT-ENUM-TRANSLATIONS.md](../../bmad/stories/STORY-UI-TABLE-LAYOUT-ENUM-TRANSLATIONS.md).
**Domanda**: conversione in enum `HasLabel` o fusione in un unico enum?

##### D3 — Fallback Map/Geocoding duplicati
##### D3 - Fallback Map/Geocoding duplicati

`app/Services/Map/NullMapService.php` e `app/Adapters/Map/NullMapServiceAdapter.php` implementano entrambi `MapServiceContract` con lo stesso docblock *"Fallback quando il modulo Geo non è installato"*; stesso per `NullGeocodingService` e `NullGeocodingServiceAdapter`. Accanto, `app/Filament/Forms/Components/LocationSelector.php.old` e `.to_geo` restano come varianti congelate.
**Domanda**: `Services/Map` resta o si cancella a favore di `Adapters/Map`?

##### D4 — `UserData` in due directory
##### D4 - `UserData` in due directory

`app/Data/UserData.php` e `app/Datas/UserData.php` coesistono (la maggior parte dei data object è in `app/Datas/`: `SliderData`, `SliderDataCollection`, `ThemeMetadataData`).
**Domanda**: directory canonica `Datas` e `app/Data` va ridotta o rimossa?

##### D5 — Config localization duplicato

`config/laravel-localization.php` e `config/laravellocalization.php` differiscono solo per il nome del file. Quale dei due viene letto dal provider va verificato prima di scegliere il SSoT.

##### D6 — Widget congelati
##### D5 - Config localization duplicato

`config/laravel-localization.php` e `config/laravellocalization.php` differiscono solo per il nome del file. Quale dei due viene letto dal provider va verificato prima di scegliere il SSoT.

##### D6 - Widget congelati

In `app/Filament/Widgets/` coesistono `UserCalendarWidget.php` attivo e le varianti `.disabled`, `.disabled2`, `.fila5`. `TestWidget.php` e `TestChartWidget.php` restano in produzione accanto a `app/Filament/Clusters/Test.php` e `app/Filament/Pages/Dashboard.php`.
**Domanda**: i file `.disabled` sono backlog o spazzatura? Lo storico della conversione Livewire → Filament è in [livewire-widget-decision-log.md](raccolta-storie-e-requisiti.md#livewire-widget-decision-log-ffde0d1b90).

#### Ipotesi già registrate nel modulo

- Le Action (`app/Actions/`) sono il punto di orchestrazione: `GetAllBlocksAction`, `GetLocalizedBlockDataAction`, `GetAllIconsAction`, `GetDaysMappingAction`, `GetUserDataAction`, `Panel/ApplyCalendarToPanelAction`.
- Le Resource Filament sono adattatori: il modulo non ha Resource CRUD proprie, solo `app/Filament/Resources/Pages/BaseListRecords.php`.
- I test esistenti (77 file) sono evidenza parziale: i nomi `UiGapCloser100Test`, `UiRemainingCoverage100Test`, `UiHighestMissCoverageTest` indicano campionamento guidato dal gap, non copertura esaustiva del design system.

#### Prossime mosse

1. Risolvere D1–D5 in [epics/epic-1-design-system-components.md](raccolta-storie-e-requisiti.md#epic-1-design-system-components-de5db45ab3).
2. Aggiornare [architecture.md](raccolta-storie-e-requisiti.md#architecture-93fb08bfac) quando una duplicazione viene sciolta.
3. Portare ogni decisione chiusa nelle story in `stories/`.
### Brainstorming - Modulo UI

#### Idee iniziali

- [IDEA 1]
- [IDEA 2]
- [IDEA 3]

#### Problemi da risolvere

- [PROBLEMA 1]
- [PROBLEMA 2]

#### Soluzioni proposte

- [SOLUZIONE 1]
- [SOLUZIONE 2]

#### Domande aperte

- [DOMANDA 1]
- [DOMANDA 2]
1. Risolvere D1-D5 in [epics/epic-1-design-system-components.md](raccolta-storie-e-requisiti.md#epic-1-design-system-components-de5db45ab3).
2. Aggiornare [architecture.md](raccolta-storie-e-requisiti.md#architecture-93fb08bfac) quando una duplicazione viene sciolta.
3. Portare ogni decisione chiusa nelle story in `stories/`.

#### Opzioni sui finding (2026-11-16)

##### Dashboard

- svuotare e lasciare il default Xot
- portare un solo widget reale (es. conteggio componenti)
- spostare la demo in `tests/Fixtures`

**Scelta lazy (KISS):** svuotare; i consumatori hanno la loro dashboard.

##### Test fantasma

- cancellare
- creare il modello Asset reale

**Scelta lazy (KISS):** cancellare: nessun consumatore dichiarato dell'Asset.

##### Domande aperte

- `Category/Collection/FieldOption` sono usati da altri moduli? (`rg "Modules\\UI\\Models"`)
- Il pannello `ui::admin` serve ancora o è solo libreria?

<details><summary>Righe della copia precedente che non stanno altrove</summary>

~~~~~~text
In `app/Filament/Widgets/` coesistono `UserCalendarWidget.php` attivo e le varianti `.disabled`, `.disabled2`, `.fila3`. `TestWidget.php` e `TestChartWidget.php` restano in produzione accanto a `app/Filament/Clusters/Test.php` e `app/Filament/Pages/Dashboard.php`.
- Le Action (`app/Actions/`) sono il punto di orchestrazione: `GetAllBlocksAction`, `ResolveLocalizedBlockDataAction`, `GetAllIconsAction`, `GetDaysMappingAction`, `GetUserDataAction`, `Panel/ApplyCalendarToPanelAction`.
~~~~~~

</details>


<a id="completion-dc474e88b9"></a>

## BMAD completion pack: UI

Fonte `bmad/completion.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "BMAD completion pack: UI"
type: note
status: draft
updated: 2026-10-26
tags: [docs, ui, bmad]
qmd: "bmad completion pack   ui ui"
~~~

</details>

# BMAD completion pack: UI

This is the owner-local BMAD entry point. Cross-owner contracts are in plans/fixcity-completion-architecture.md; the backlog is in docs/completion-backlog.md.

## Architecture

Boundary: shared UI primitives and accessibility.
- Inputs, outputs, authorization, persistence owner, failure behavior and localization must be recorded before implementation.
- Reuse XotBase, Queueable Actions, Folio/Volt, Filament schemas and shared theme components where applicable.
- No new Controller, Service, Bootstrap component, duplicate migration or mixed shortcut without an explicit decision.
- Shared files are serialized; owned files are declared in the story before parallel work.

## Brainstorming

- 5 Whys: identify why the current behavior exists before changing it.
- SCAMPER: reuse, simplify and remove duplicated paths before adding abstractions.
- Reverse brainstorm: list privacy, accessibility, migration, localization and provider failure modes.
- Top question: what user or operator promise does this owner protect?

## Stories

- Primary story map: plans/fixcity-completion-epics.md.
- Owner backlog: ../completion-backlog.md.
- New stories must use plans/stories, include Acceptance Criteria, Testing and Owned File/Module Scope.
- Mark work verified only with live evidence; historical status documents are context, not proof.

## Definition of done

- Intended behavior and caller map are documented.
- Focused test/static/UI evidence is recorded, with blockers explicit.
- Localization, security/privacy and accessibility impact are checked.
- Second Brain/Hindsight receives durable corrections and Graphify is updated after code changes.


<a id="coverage-7277d07fef"></a>

## coverage

Fonte `bmad/coverage.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "coverage"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "coverage"
issues: []
discussions: []
status: draft
~~~

</details>

# Code Coverage: UI

**Lines Coverage:** N/A (Failed to parse)
**Test Exit Code:** 2

## Output

```text
endor/laravel/framework/src/Illuminate/Container/Container.php:1415
    1411▕         } else {
    1412▕             $message = "Target [$concrete] is not instantiable.";
    1413▕         }
    1414▕
  ➜ 1415▕         throw new BindingResolutionException($message);
    1416▕     }
    1417▕
    1418▕     /**
    1419▕      * Throw an exception for an unresolvable primitive.

      [2m+8 vendor frames [22m
  9   Modules/Xot/app/Filament/Widgets/XotBaseWidget.php:233
  10  Modules/Xot/app/Filament/Widgets/XotBaseWidget.php:69

  ──────────────────────────────────────────────────────────────────────────────────────
   FAILED  Modules\UI\tests\Unit\Widgets\BaseCalendarWidge…  BindingResolutionException
  Target [Illuminate\Contracts\View\Factory] is not instantiable.

  at vendor/laravel/framework/src/Illuminate/Container/Container.php:1415
    1411▕         } else {
    1412▕             $message = "Target [$concrete] is not instantiable.";
    1413▕         }
    1414▕
  ➜ 1415▕         throw new BindingResolutionException($message);
    1416▕     }
    1417▕
    1418▕     /**
    1419▕      * Throw an exception for an unresolvable primitive.

      [2m+8 vendor frames [22m
  9   Modules/Xot/app/Filament/Widgets/XotBaseWidget.php:233
  10  Modules/Xot/app/Filament/Widgets/XotBaseWidget.php:69

  ──────────────────────────────────────────────────────────────────────────────────────
   FAILED  Modules\UI\tests\Unit\Widgets\BaseCalendarWidge…  BindingResolutionException
  Target [Illuminate\Contracts\View\Factory] is not instantiable.

  at vendor/laravel/framework/src/Illuminate/Container/Container.php:1415
    1411▕         } else {
    1412▕             $message = "Target [$concrete] is not instantiable.";
    1413▕         }
    1414▕
  ➜ 1415▕         throw new BindingResolutionException($message);
    1416▕     }
    1417▕
    1418▕     /**
    1419▕      * Throw an exception for an unresolvable primitive.

      [2m+8 vendor frames [22m
  9   Modules/Xot/app/Filament/Widgets/XotBaseWidget.php:233
  10  Modules/Xot/app/Filament/Widgets/XotBaseWidget.php:69

  ──────────────────────────────────────────────────────────────────────────────────────
   FAILED  Modules\UI\tests\Unit\Widgets\BaseCalendarWidge…  BindingResolutionException
  Target [Illuminate\Contracts\View\Factory] is not instantiable.

  at vendor/laravel/framework/src/Illuminate/Container/Container.php:1415
    1411▕         } else {
    1412▕             $message = "Target [$concrete] is not instantiable.";
    1413▕         }
    1414▕
  ➜ 1415▕         throw new BindingResolutionException($message);
    1416▕     }
    1417▕
    1418▕     /**
    1419▕      * Throw an exception for an unresolvable primitive.

      [2m+8 vendor frames [22m
  9   Modules/Xot/app/Filament/Widgets/XotBaseWidget.php:233
  10  Modules/Xot/app/Filament/Widgets/XotBaseWidget.php:69


  Tests:    76 failed, 1 risky, 39 skipped, 42 passed (90 assertions)
  Duration: 33.74s


```


<a id="decision-log-844831935a"></a>

## Decision log — UI

Fonte `bmad/decision-log.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Decision log — UI"
type: decision-log
status: review
bmad_status: active
scope: ui-docs
updated: 2026-11-16
module: UI
qmd: "decision log ADR UI audit policy confini"
~~~

</details>

#### Audit source-first 2026-11-16

Decisioni proposte dall'audit. Formato: ADR breve (stato, impatto, decisione, perché, evidenza).

##### ADR-UI-01 — Dashboard UI senza dati finti

- **Data:** 2026-11-16
- **Stato:** PROPOSTA (da approvare dal titolare del modulo; nessun codice cambiato dall'audit)
- **Impatto:** Medio
- **Decisione:** La dashboard del pannello `ui::admin` mostra solo widget reali; `TestWidget`/`TestChartWidget` passano a `tests/Fixtures`.
- **Perché:** Un admin non deve leggere metriche inventate; UI è il vocabolario condiviso, non una vetrina.
- **Evidenza:** [audits/ui-audit.md](../argomenti/documentazione-e-agenti.md#ui-audit-8866591d48)

##### ADR-UI-02 — Nessun test per modelli inesistenti

- **Data:** 2026-11-16
- **Stato:** PROPOSTA (da approvare dal titolare del modulo; nessun codice cambiato dall'audit)
- **Impatto:** Basso
- **Decisione:** I 3 test su Asset/Component/Theme si cancellano finché il modello non esiste (regola `no-phpstan-probe-models`); niente `@phpstan-ignore` per tacere PHPStan.
- **Perché:** Il rapporto test/app non deve contare test che si auto-saltano.
- **Evidenza:** [audits/ui-audit.md](../argomenti/documentazione-e-agenti.md#ui-audit-8866591d48)

##### ADR-UI-03 — `UiBasePolicy` estende `XotBasePolicy`

- **Data:** 2026-11-16
- **Stato:** PROPOSTA (da approvare dal titolare del modulo; nessun codice cambiato dall'audit)
- **Impatto:** Medio
- **Decisione:** Prima di creare una Resource UI la base policy eredita `DeniesUndeclaredFilamentAbilities`.
- **Perché:** Filament concede le abilità non dichiarate: senza base la prima Resource sarebbe aperta a tutti.
- **Evidenza:** [audits/ui-audit.md](../argomenti/documentazione-e-agenti.md#ui-audit-8866591d48)

#### 2026-11-16 — Filament Styles/Scripts: owner UI, non Cms

- **Decisione:** in PTVX l'obbligo Filament 5 `@filamentStyles` / `@filamentScripts`
  vive nei layout UI/User, non in `Modules/Cms/.../head|foot` (modulo assente).
- **Perché:** topologia portfolio (HR panel-only); rsync Cms già revertito.
- **Fonte:** https://filamentphp.com/docs/5.x/introduction/installation#configuring-your-layout

#### 2026-11-16 — notifications SENZA @auth

- **Decisione:** `@livewire('notifications')` nudo; mai `@auth`/`@endauth`.
- **Fonte:** Filament 5 configuring-your-layout; memoria portfolio filament5-layout-contract.
- **Owner PTVX:** UI/User layouts (Cms assente).

<details><summary>Righe della copia precedente che non stanno altrove</summary>

~~~~~~text
# Decision Log - Modulo UI
## Formato
- **Data:** YYYY-MM-DD
- **Decisione:** Breve descrizione della decisione presa
- **Stato:** PROPOSTA, APPROVATA, RIFIUTATA, OBSOLETA
- **Impatto:** Alto/Medio/Basso
- **Alternatives considerate:** Elenco delle alternative valutate
- **Conseguenze:** Implicazioni della decisione
## Registro delle decisioni
### 2026-09-29
**Decisione:** [Esempio: Utilizzare Filament Widget invece di Livewire per i componenti di UI]
**Stato:** APPROVATA
**Impatto:** Alto
**Alternatives considerate:**
- Mantenere Livewire
- Utilizzare componenti Blade tradizionali
**Conseguenze:**
- Migliore integrazione con Filament
- Riduzione della complessità del codice
- Necessità di migrare componenti esistenti
### 2026-09-30
**Decisione:** [Esempio: Adottare la convenzione "una chiave per riga" per gli array PHP]
- Array inline
- Array multi-linea senza convenzione fissa
- Migliore leggibilità e gestione dei conflitti in git
- Necessità di refactor esistente
~~~~~~

</details>


<a id="epic-1-design-system-components-de5db45ab3"></a>

## Epic 1 - Consolidamento primitive Form/Table del modulo UI

Fonte `bmad/epics/epic-1-design-system-components.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Epic 1 - Consolidamento primitive Form/Table del modulo UI"
type: epic
tags: [bmad, ui, epic, design-system, form, table]
created: 2026-09-28
updated: 2026-10-07
qmd: "UI epic consolidamento componenti form table layout trait enum duplicazioni"
module: UI
status: proposed
related:
  - ./module-roadmap.md
  - ../architecture.md
  - ../brainstorming.md
  - ../../../Xot/docs/bmad-method.md
~~~

</details>

# Epic 1: Consolidamento primitive Form/Table
  - ../../../../Xot/docs/bmad-method.md
---

# Epic 1 - Consolidamento primitive Form/Table

> **SUMMARY**: epic che porta le primitive del design system UI a una sola sorgente per layout tabella, enum layout, fallback Map/Geocoding e data object, e allinea la copertura Pest. Scope limitato a `app/Traits`, `app/Filament/Actions/Table`, `app/Enums`, `app/Services/Map`, `app/Adapters/Map`, `app/Data`, `app/Datas`, `config/`.

## Numero e nome

Epic 1: "UI primitives: un SSoT per layout, enum, fallback e data".

## Perché ora

Le duplicazioni rilevate in [../brainstorming.md](raccolta-storie-e-requisiti.md#brainstorming-7630b6d385) sono tutte all'interno del modulo e hanno effetti osservabili: due trait con gli stessi metodi, due enum con scopi diversi, due fallback Map identici, due `UserData`, due config localization. Ogni consumatore deve indovin quale sia quella giusta.

## Scope

### Schema.org semantic primitives

UI now provides `OrganizationSection` and `OrganizationColumn` as a paired
Form/Table primitive for the common `schema.org/Organization` properties.
The pair follows the existing `PersonSection`/`PersonColumn` convention:
custom fields remain supported and no domain model is introduced.

`EventSection` and `EventColumn` extend the same minimal Form/Table pattern to
the common `schema.org/Event` fields. Event location, organizer and performer
are intentionally scalar fields: UI does not impose domain relationships.

**In scope**

- `app/Traits/TableLayoutTrait.php` (e `.bak`), `app/Filament/Actions/Table/TableLayoutTrait.php`, `app/Filament/Actions/Table/HasTableLayout.php`, `app/Contracts/HasTableLayout.php`.
- `app/Enums/TableLayout.php`, `app/Enums/TableLayoutEnum.php` e relative chiavi di traduzione in `resources/lang/{it,en}`.
Epic 1 - "UI primitives: un SSoT per layout, enum, fallback e data".

## Perché ora

Le duplicazioni rilevate in [../brainstorming.md](raccolta-storie-e-requisiti.md#brainstorming-7630b6d385) sono tutte all'interno del modulo e hanno effetti osservabili: due trait con gli stessi metodi, due enum con scopi diversi, due fallback Map identici, due `UserData`, due config localization. Ogni consumatore deve indovinare quale sia quella giusta.

## Scope

### Primitive semantiche schema.org (stato attuale)

Il modulo UI fornisce `OrganizationSection` e `OrganizationColumn` come coppia Form/Table per le proprietà comuni di `schema.org/Organization`. La coppia segue la convenzione esistente di `PersonSection`/`PersonColumn`: i campi personalizzati restano supportati e non viene introdotto alcun modello di dominio.

`EventSection` e `EventColumn` estendono lo stesso schema minimo Form/Table ai campi comuni di `schema.org/Event`. Luogo, organizzatore ed esecutore dell'evento sono volutamente campi scalari: UI non impone relazioni di dominio.

File (verificati il 2026-10-07): `app/Filament/Forms/Components/{Person,Organization,Event}Section.php` e `app/Filament/Tables/Columns/{Person,Organization,Event}Column.php`. Queste primitive sono già consolidate e fuori dal perimetro di deduplicazione sotto, ma sono il riferimento per la Parità Form/Table (AC 6).

**In scope**

- `app/Traits/TableLayoutTrait.php` (e `.bak`), `app/Filament/Actions/Table/TableLayoutTrait.php`, `app/Filament/Actions/Table/HasTableLayout.php`, `app/Contracts/HasTableLayout.php`.
- `app/Enums/TableLayout.php`, `app/Enums/TableLayoutEnum.php` e relative chiavi di traduzione in `lang/{it,en}`.
- `app/Services/Map/Null*` e `app/Adapters/Map/Null*Adapter`, `app/Contracts/MapServiceContract.php`, `app/Contracts/GeocodingServiceContract.php`.
- `app/Data/UserData.php` e `app/Datas/UserData.php`.
- `config/laravel-localization.php`, `config/laravellocalization.php`.
- Test in `tests/Unit/Traits`, `tests/Unit/Enums`, `tests/Unit/UiFilamentSchemaCoverageTest.php`, `tests/Feature/OrderColumnTest.php`.

**Fuori scope**

- Blocchi Blade (`app/Filament/Blocks/`) e View component: nessuna duplicazione rilevata.
- Widget Filament attivi: la conversione Livewire è già tracciata nei documenti `livewire-widget-*.md`.
- Moduli consumatori: nessuna modifica fuori `Modules/UI`.

## Acceptance Criteria

1. **Un solo trait di layout**: `HasTableLayout::getTableLayout()`/`setTableLayout()` è implementato da un unico file; il file `.bak` non è più nel sorgente attivo e il secondo trait è alias o rimosso, senza cambi di comportamento.
2. **Un solo enum per il layout**: i consumer di `TableLayout` e `TableLayoutEnum` sono elencati con `grep` e migrati all'unico enum rimasto; le label passano da `resources/lang/{it,en}` senza stringhe hardcoded.
3. **Un solo fallback Map/Geocoding**: `Services/Map` o `Adapters/Map` è dichiarato SSoT; l'altra coppia è rimossa e i binding del provider puntano all'unico set.
4. **Un solo `UserData`**: `app/Data` o `app/Datas` è la directory canonica; il riferimento duplicato è rimosso e i test `tests/Unit/Datas/UIDatasCoverageTest.php` restano verdi.
5. **Un solo config localization**: il file effettivamente letto dal provider è identificato con `grep` su `UIServiceProvider.php`; l'altro è rimosso o documentato come alias.
6. **Parità Form/Table**: ogni colonna in `app/Filament/Tables/Columns/` che ha un campo Form gemello mantiene comportamento coerente: coperto da test Pest, non da ispezione manuale.
7. **Qualità**: `./vendor/bin/pint` pulito e `./vendor/bin/pest --filter` sui test toccati verde in ambiente non produzione (host `10.100.200.15` escluso).
8. **Documentazione allineata**: [../architecture.md](raccolta-storie-e-requisiti.md#architecture-93fb08bfac) e [../brainstorming.md](raccolta-storie-e-requisiti.md#brainstorming-7630b6d385) aggiornati con la scelta presa per D1–D5, e AC chiuse riportate in `docs/sprint-status.yaml`.
2. **Un solo enum per il layout**: i consumer di `TableLayout` e `TableLayoutEnum` sono elencati con `grep` e migrati all'unico enum rimasto; le label passano da `lang/{it,en}` senza stringhe hardcoded.
3. **Un solo fallback Map/Geocoding**: `Services/Map` o `Adapters/Map` è dichiarato SSoT; l'altra coppia è rimossa e i binding del provider puntano all'unico set.
4. **Un solo `UserData`**: `app/Data` o `app/Datas` è la directory canonica; il riferimento duplicato è rimosso e i test `tests/Unit/Datas/UIDatasCoverageTest.php` restano verdi.
5. **Un solo config localization**: il file effettivamente letto dal provider è identificato con `grep` su `UIServiceProvider.php`; l'altro è rimosso o documentato come alias.
6. **Parità Form/Table**: ogni colonna in `app/Filament/Tables/Columns/` che ha un campo Form gemello mantiene comportamento coerente - coperto da test Pest, non da ispezione manuale.
7. **Qualità**: `./vendor/bin/pint` pulito e `./vendor/bin/pest --filter` sui test toccati verde in ambiente non produzione (host `10.100.200.15` escluso).
8. **Documentazione allineata**: [../architecture.md](raccolta-storie-e-requisiti.md#architecture-93fb08bfac) e [../brainstorming.md](raccolta-storie-e-requisiti.md#brainstorming-7630b6d385) aggiornati con la scelta presa per D1-D5, e AC chiuse riportate in `docs/sprint-status.yaml` del repository radice (il modulo UI non ne ha uno proprio).

## Rischi

- Rimuovere un trait può rompere classi che lo `use` fuori dal modulo: mitigazione = `grep` completo prima della rimozione.
- Le label degli enum hanno consumatori in altri moduli: mitigazione = stessa scansione.
- File `.old`, `.disabled*`, `.bak` possono essere l'unico riferimento a una variante attesa da un test.

## Tracciabilità

- Epica di roadmap: [module-roadmap.md](raccolta-storie-e-requisiti.md#module-roadmap-2025dc0a4b), sezione "Epic A: Contratto e architettura" e "Epic B: Qualità verificabile".
- Metodo: [bmad-method.md](../../../Xot/docs/bmad-method.md).
- Epica di roadmap: [module-roadmap.md](raccolta-storie-e-requisiti.md#module-roadmap-2025dc0a4b), sezione "Epic A - Contratto e architettura" e "Epic B - Qualità verificabile".
- Metodo: [bmad-method.md](../../../../Xot/docs/bmad-method.md).
- Stato di avanzamento: da riportare nelle story in `../stories/` (non create in questa campagna).


<a id="module-roadmap-2025dc0a4b"></a>

## UI: epic roadmap BMAD

Fonte `bmad/epics/module-roadmap.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "UI: epic roadmap BMAD"
type: epic
status: active
module: UI
created: 2026-09-28
updated: 2026-09-28
qmd: "UI epic roadmap qualità architettura test documentazione"
tags: [docs, ui, bmad]
~~~

</details>

# UI: epic roadmap

## Epic A: Contratto e architettura

Documentare API pubbliche, dipendenze, confini e invarianti del modulo.

## Epic B: Qualità verificabile

Ridurre finding PHPStan, mantenere test Pest eseguibili e registrare evidence ripetibile.

## Epic C: UX e integrazione

Verificare parità Form/Table, traduzioni, autorizzazioni, error handling e integrazioni dichiarate.

## Epic D: Documentazione viva

Collegare ogni decisione a story BMAD, mantenere il second brain e chiudere i duplicati senza cancellare storia.

## Definition of Done

- acceptance criteria verificabili;
- lock rispettati;
- PHPStan/Pest/gate applicabili eseguiti;
- documentazione del modulo aggiornata;
- esito reale riportato in `docs/sprint-status.yaml`.


<a id="epics-b7fd8ae987"></a>

## Epic e story — UI

Fonte `bmad/epics.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Epic e story — UI"
type: epics
status: review
bmad_status: active
scope: ui-docs
updated: 2026-11-16
module: UI
qmd: "epic story BMAD UI audit P0 P1 policy"
~~~

</details>

Scopo del modulo: vocabolario visivo condiviso (componenti, widget, colonne, layout tabella) consumato da tutti i moduli ([purpose.md](../argomenti/documentazione-e-agenti.md#purpose-cb867c86a2)).

#### Epic da audit 2026-11-16

Ogni story nasce da un finding di [audits/ui-audit.md](../argomenti/documentazione-e-agenti.md#ui-audit-8866591d48); prima del fix:
lock (`bashscripts/lock/lock.sh`), Pest rosso, PHPStan max, poi `unlock.sh`. Nessun `migrate:fresh`, solo migrate additivo.

##### Epic UI-A — Rimuovere demo e dati finti (P1)

| Story (da creare) | Cosa | Criterio di accettazione |
|---|---|---|
| `ui-dashboard-real-widgets` | Dashboard con soli widget reali o vuota | nessun valore letterale in `Dashboard.php`; `TestWidget` solo in tests |
| `ui-remove-phantom-model-tests` | Eliminare Asset/Component/ThemeModelTest | 0 `@phpstan-ignore` in `tests/Unit/Models`; PHPStan 0 |

##### Epic UI-B — Igiene (P2)

| Story (da creare) | Cosa | Criterio di accettazione |
|---|---|---|
| `ui-personform-lang-or-delete` | PersonForm tradotto via Lang o eliminato | 0 `->label('testo')` in `app/` |
| `ui-policy-base-xot` | UiBasePolicy → XotBasePolicy + test `before` | test Pest `ui::admin`/utente estraneo |
| `ui-cleanup-stray-files` | Rimuovere `.disabled/.disabled2/.fila3`, `ComponentService` vuoto | file assenti, PHPStan 0 |

<details><summary>Righe della copia precedente che non stanno altrove</summary>

~~~~~~text
# Epics e User Stories - Modulo UI
## Epics
### Epic 1: [Nome Epic]
**Descrizione:** [Descrizione epic]
**Storia utente associate:**
- US-1: [Descrizione storia]
- US-2: [Descrizione storia]
### Epic 2: [Nome Epic]
- US-3: [Descrizione storia]
- US-4: [Descrizione storia]
## User Stories dettagliate
### US-1: [Titolo storia]
**Come** [tipo di utente]
**Voglio** [azione da eseguire]
**Per** [beneficio ottenuto]
- [ ] Criterio 1
- [ ] Criterio 2
- [ ] Criterio 3
- [ ] Task 1
- [ ] Task 2
### US-2: [Titolo storia]
~~~~~~

</details>


<a id="livewire-inventory-2296922195"></a>

## Inventario UI: Livewire HTTP → Filament widget

Fonte `bmad/livewire-inventory.md` · stato implemented

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Inventario UI — Livewire HTTP → Filament widget"

title: "Inventario UI: Livewire HTTP → Filament widget"
type: inventory
module: UI
status: implemented
related:
  - ./livewire-widget-prd.md
  - ./livewire-widget-architecture.md
  - ./livewire-widget-tech-spec.md
  - ./livewire-widget-epics.md
  - ./livewire-widget-decision-log.md
  - ./livewire-widget-product-brief.md
  - ./livewire-widget-conversion.md
  - ../../Xot/docs/bmad/livewire-widget-project-context.md
  - ../../User/docs/bmad/livewire-inventory.md
  - ../stories/12.1.retire-ui-http-livewire.story.md

  - ../../../User/docs/bmad/livewire-inventory.md
  - ../../Xot/docs/bmad/livewire-to-filament-widgets-inventory.md
  - ../../Xot/docs/bmad/stories/livewire-to-filament-widgets-fleet.story.md
updated: 2026-10-20
tags: [docs, ui, bmad]
qmd: "inventario ui: livewire http → filament widget ui"
~~~

</details>

Questo file è la SSoT per il modulo UI sul tema "conversione Livewire → widget Filament". Story **12.1 implementata**: ritirato l'HTTP `DarkModeSwitcher`; `Toast` resta. Gli altri documenti in `docs/bmad/` che trattano lo stesso argomento vanno letti come satelliti di questo, non come fonti alternative (vedi la sezione "Correzione" più sotto).

Questo file è la SSoT per il modulo UI sul tema "conversione Livewire → widget Filament". Story **12.1 implementata**: ritirato l'HTTP `DarkModeSwitcher`; `Toast` resta. Allineamento fleet **W0 ✓** (2026-10-20): [inventario Xot](../../../Xot/docs/bmad/livewire-to-filament-widgets-inventory.md) · [fleet story](../../../Xot/docs/bmad/stories/livewire-to-filament-widgets-fleet.story.md): panel-first **REUSE**, niente HTTP orfani per il chrome tema. Gli altri documenti in `docs/bmad/` che trattano lo stesso argomento vanno letti come satelliti di questo, non come fonti alternative (vedi la sezione "Correzione" più sotto).

#### Metodo

Dopo il ritiro 12.1, `app/Http/Livewire` contiene solo `Toast.php`; esiste però anche una classe Livewire **fuori** dal percorso `Http/`, sotto `app/Livewire/Components/Map/`:

```bash
find laravel/Modules/UI/app/Http/Livewire -name '*.php'
# Modules/UI/app/Http/Livewire/Toast.php
find laravel/Modules/UI/app/Livewire -name '*.php'
# Modules/UI/app/Livewire/Components/Map/InteractiveMap.php (+ .old)
grep -rn "InteractiveMap\|interactive-map" --include="*.php" --include="*.blade.php" .
```

Per ciascuna sono stati verificati, sul codice e non a memoria: il contenuto integrale della classe, il montaggio (alias `@livewire('...')`, tag `<livewire:.../>` o `Livewire::component()`), l'eventuale hook nel panel provider Filament del modulo, e l'esistenza di un gemello sotto `app/Filament/Widgets`.

```bash
cat laravel/Modules/UI/app/Providers/Filament/AdminPanelProvider.php
grep -rn "registerRenderHook\|RenderHook" laravel/Modules/UI/app
grep -rn "<livewire:toast\|<livewire:dark-mode\|@livewire('toast'\|@livewire('dark-mode" laravel --include="*.blade.php"
grep -rln "DarkModeSwitcherWidget" laravel --include="*.php" --include="*.blade.php"
```

Risultato: `Modules/UI/app/Providers/Filament/AdminPanelProvider.php` (righe 12-41) non registra nessun `registerRenderHook`; si limita a `return parent::panel($panel);` alla riga 19, col resto del metodo commentato. Il modulo UI **non ha alcun hook di chrome Filament attivo**: questo esclude a priori il Cluster A (nessuna classe montata via render hook nel panel provider).

#### Le classi

##### `Http\Livewire\Toast` (`Modules/UI/app/Http/Livewire/Toast.php`, 25 righe, letta per intero)

Componente minimo: nessuna property, nessun metodo di business, `render()` (righe 16-24) ritorna `view('ui::livewire.toast')` senza parametri utili. La sua vista dedicata è `Modules/UI/resources/views/livewire/toast.blade.php` (50 byte).

Il montaggio reale non è un hook di panel, ma un tag Blade diretto: `Modules/UI/resources/views/components/layouts/main.blade.php:28` contiene `<livewire:toast />`, dentro il `<body>` del layout HTML di base del modulo. Questo layout è la radice di tutta la catena dei layout front‑office di UI: `Modules/UI/resources/views/components/layouts/guest.blade.php:6`, `marketing.blade.php:6`, `auth-split.blade.php:6` e `app.blade.php:6` avvolgono tutti `<x-layouts.main>`, che Laravel risolve proprio su `Modules/UI/resources/views/components/layouts/main.blade.php`. La stessa risoluzione è condivisa fuori modulo: le pagine Folio di `Themes/Zero/resources/views/pages/home.blade.php:1` e `auth/login.blade.php:1`, e le pagine auth del modulo User (`Modules/User/resources/views/pages/auth/verify.blade.php:35`, `password/reset.blade.php:38`, `password/[token].blade.php:55`, `password/confirm.blade.php:29`) aprono tutte con `<x-layouts.main>`.

Secondo punto di montaggio verificato: `Modules/User/resources/views/components/layouts/main.blade.php:49` ha anch'esso `<livewire:toast />` (accanto a `@livewire('notifications')`, riga 50) — l'alias `toast` risolve su `Modules\UI\Http\Livewire\Toast`, unica classe con quel nome registrata in tutto il repo (`Modules/UI/app/Http/Livewire/_components.json`).

Secondo punto di montaggio verificato: `Modules/User/resources/views/components/layouts/main.blade.php:49` ha anch'esso `<livewire:toast />` (accanto a `@livewire('notifications')`, riga 50): l'alias `toast` risolve su `Modules\UI\Http\Livewire\Toast`, unica classe con quel nome registrata in tutto il repo (`Modules/UI/app/Http/Livewire/_components.json`).

In altre parole: `Toast` non è affatto orfano. È il contenitore delle notifiche toast lato front‑office, montato una volta sola nel layout HTML radice e quindi presente, per costruzione, su ogni pagina pubblica che usa i layout del modulo UI. Non è un caso isolato dimenticato: è infrastruttura di layout.

Il meccanismo che rende disponibile il tag `<livewire:toast />` senza una registrazione manuale per-modulo è `Modules/Xot/app/Actions/Livewire/RegisterLivewireComponentsAction.php:20` (`Livewire::component($comp->name, $comp->ns)`), che scopre e registra automaticamente ogni classe sotto `Http/Livewire` di ciascun modulo. La cache `_components.json` dopo 12.1 contiene solo `toast`.

##### `Http\Livewire\DarkModeSwitcher` — **ritirato** (story 12.1)

##### `Http\Livewire\DarkModeSwitcher`: **ritirato** (story 12.1)

Classe e vista rimosse: `app/Http/Livewire/DarkModeSwitcher.php` e `resources/views/livewire/dark-mode/switcher.blade.php`. La cache `app/Http/Livewire/_components.json` elenca solo `toast`. Il namespace originale era `Modules\Ui\Http\Livewire` (i minuscola): grep repo-wide su quel FQCN deve restare a zero.

**Il gemello esiste già ed è funzionalmente equivalente**, non va scritto da zero:

- `Modules/UI/app/Filament/Widgets/DarkModeSwitcherWidget.php` (namespace `Modules\UI\Filament\Widgets`, riga 5) estende `XotBaseSchemaWidget` (riga 12). Riproduce la stessa logica: `mount()` righe 20-23 legge lo stesso cookie `dark_mode`; `toggleDarkMode()` righe 25-34 la stessa inversione più `Cookie::queue()` (riga 30) e lo stesso evento `darkModeUpdated` (riga 33); `canView()` righe 49-52 la rende disattivabile via `config('ui.dark_mode_switcher.enabled', true)` — chiave che oggi non è definita in nessun file sotto `Modules/UI/config/`, quindi il widget è sempre visibile per default finché nessuno aggiunge quella config.

- `Modules/UI/app/Filament/Widgets/DarkModeSwitcherWidget.php` (namespace `Modules\UI\Filament\Widgets`, riga 5) estende `XotBaseSchemaWidget` (riga 12). Riproduce la stessa logica: `mount()` righe 20-23 legge lo stesso cookie `dark_mode`; `toggleDarkMode()` righe 25-34 la stessa inversione più `Cookie::queue()` (riga 30) e lo stesso evento `darkModeUpdated` (riga 33); `canView()` righe 49-52 la rende disattivabile via `config('ui.dark_mode_switcher.enabled', true)`: chiave che oggi non è definita in nessun file sotto `Modules/UI/config/`, quindi il widget è sempre visibile per default finché nessuno aggiunge quella config.
- `Modules/UI/app/View/Components/DarkModeSwitcher.php` (letta per intero) è un componente Blade che avvolge esplicitamente il widget: il docblock alla riga 14 lo dichiara ("Wrappa il DarkModeSwitcherWidget per l'uso nei temi tramite sintassi Blade"), il costruttore istanzia `new DarkModeSwitcherWidget()` (righe 28-29, con una duplicazione dell'istanziazione che è probabilmente un refuso ma non tocca la classificazione), e `render()` (righe 35-46) verifica `DarkModeSwitcherWidget::canView()` (riga 38) prima di restituire la vista condivisa `ui::filament.widgets.dark-mode-switcher` (riga 45).

**Nessuno dei due gemelli è oggi effettivamente montato**: nessun `<livewire:dark-mode` nel repo, `DarkModeSwitcherWidget::class` non compare in nessun `getWidgets()`/`getHeaderWidgets()`, nessun `<x-dark-mode-switcher` nei template. Il test `UiGapCloser100Test` ora istanzia `DarkModeSwitcherWidget` (`mount`/`toggleDarkMode`/`render`); `Toast` resta invariato. Collegare il widget a un punto di montaggio reale resta fuori da 12.1.

##### `Livewire\Components\Map\InteractiveMap` (`Modules/UI/app/Livewire/Components/Map/InteractiveMap.php`, 380 righe, letta per intero)

Terza classe Livewire del modulo, ma **fuori da `Http/Livewire`**: namespace `Modules\UI\Livewire\Components\Map` (riga 5), `final class` (riga 20). È un componente di contenuto completo — mappa interattiva con marker, filtri, ricerca indirizzi, export csv/geojson/kml — non chrome.

Terza classe Livewire del modulo, ma **fuori da `Http/Livewire`**: namespace `Modules\UI\Livewire\Components\Map` (riga 5), `final class` (riga 20). È un componente di contenuto completo: mappa interattiva con marker, filtri, ricerca indirizzi, export csv/geojson/kml: non chrome.

Verifica di registrazione e montaggio, tutti i canali a zero:

- **Non auto-registrata**: `RegisterLivewireComponentsAction` scansiona solo `$module_dir/../Http/Livewire` (`Modules/Xot/app/Providers/XotBaseServiceProvider.php:143-144` → `RegisterLivewireComponentsAction.php:17`). `app/Livewire/` non è coperto e non ha un proprio `_components.json`.
- **Nessuna registrazione manuale**: zero `Livewire::component(...)` attivi in tutto il repo fuori dall'action di discovery.
- **Zero chiamanti**: `grep -rn "InteractiveMap\|interactive-map" --include="*.php" --include="*.blade.php" .` trova solo la classe stessa, la sua vista e l'artefatto IDE `.phpstorm.meta.php`. Nessun `<livewire:...>`, `@livewire(...)`, rotta o pagina Folio la raggiunge.
- **Vista esistente**: `Modules/UI/resources/views/livewire/components/map/interactive-map.blade.php` (454 righe) — a differenza di Media `Clip`, qui la vista c'è; manca il montaggio, non la vista.
- **Dipendenze assenti**: importa `Modules\Geo\Services\GeocodingService` e `MapService` (righe 9-10, usati a righe 140, 169, 201, 249), ma `Modules/Geo/app` non ha alcuna directory `Services` — ogni `app(MapService::class)` è marcato `@phpstan-ignore-next-line class.notFound`. Se montata, `loadMarkers()` (righe 134-152) cadrebbe nel `catch` a runtime. La violazione di confine Geo è già documentata in `../stories/7.15-interactivemap-geo-boundary-violation.story.md`.
- **Artefatto `.old`**: `InteractiveMap.php.old` (382 righe, diverso dal `.php`) convive nella stessa cartella — ulteriore segno di codice sperimentale non consolidato.

È quindi un componente **non registrato e non montato**: orfano puro, stesso caso di Media `Clip` — con la complicazione ulteriore delle dipendenze mancanti.

#### Classificazione

##### Cluster A — montato via render hook nel chrome Filament

Nessuna classe. `Modules/UI/app/Providers/Filament/AdminPanelProvider.php` non registra alcun `registerRenderHook` (vedi Metodo, sopra); non c'è quindi nessun candidato reale a un nuovo `XotBaseWidget` per aggancio a un hook di panel.

##### Cluster B — gemello Filament già esistente, si ritira solo l'HTTP orfano

- **Vista esistente**: `Modules/UI/resources/views/livewire/components/map/interactive-map.blade.php` (454 righe): a differenza di Media `Clip`, qui la vista c'è; manca il montaggio, non la vista.
- **Dipendenze assenti**: importa `Modules\Geo\Services\GeocodingService` e `MapService` (righe 9-10, usati a righe 140, 169, 201, 249), ma `Modules/Geo/app` non ha alcuna directory `Services`: ogni `app(MapService::class)` è marcato `@phpstan-ignore-next-line class.notFound`. Se montata, `loadMarkers()` (righe 134-152) cadrebbe nel `catch` a runtime. La violazione di confine Geo è già documentata in `../stories/7.15-interactivemap-geo-boundary-violation.story.md`.
- **Artefatto `.old`**: `InteractiveMap.php.old` (382 righe, diverso dal `.php`) convive nella stessa cartella: ulteriore segno di codice sperimentale non consolidato.

È quindi un componente **non registrato e non montato**: orfano puro, stesso caso di Media `Clip`: con la complicazione ulteriore delle dipendenze mancanti.

##### Cluster A: montato via render hook nel chrome Filament

##### Cluster B: gemello Filament già esistente, si ritira solo l'HTTP orfano

| Classe | Gemello | Evidenza |
|---|---|---|
| `Http\Livewire\DarkModeSwitcher` | `Filament\Widgets\DarkModeSwitcherWidget` + `View\Components\DarkModeSwitcher` | **Ritirato** (12.1): PHP + vista HTTP cancellati; gemelli Filament/Blade invariati; test puntato al widget |

La storia collegata è `12.1.retire-ui-http-livewire.story.md` (implementata): HTTP ritirato, test sul widget, gemelli non toccati.

##### Cluster C — componente strutturale, non candidato widget

##### Cluster C: componente strutturale, non candidato widget

| Classe | Perché è esclusa | Evidenza |
|---|---|---|
| `Http\Livewire\Toast` (`Modules/UI/app/Http/Livewire/Toast.php`) | Non è chrome di un panel Filament: è montata con `<livewire:toast />` dentro il layout HTML di base del front‑office (`Modules/UI/resources/views/components/layouts/main.blade.php:28`), ereditato da tutti i layout e da pagine Folio/altri moduli, e nel layout `main` del modulo User (`Modules/User/resources/views/components/layouts/main.blade.php:49`). Nessun panel provider la registra come hook, nessun widget la sostituisce | `main.blade.php:28`; catena `guest.blade.php:6`, `marketing.blade.php:6`, `auth-split.blade.php:6`, `app.blade.php:6`; `Themes/Zero/.../home.blade.php:1`, `.../auth/login.blade.php:1`; `Modules/User/resources/views/pages/auth/*.blade.php`; `Modules/User/.../layouts/main.blade.php:49` |
| `Livewire\Components\Map\InteractiveMap` (`Modules/UI/app/Livewire/Components/Map/InteractiveMap.php`) | Componente di contenuto (mappa full-feature con filtri/export/geocoding), non chrome di panel — e in più **non registrato** (fuori da `Http/Livewire`, nessun `Livewire::component`) e **non montato** (zero hit repo-wide). Dipendenze `Modules\Geo\Services\*` assenti: cadrebbe a runtime. Orfano puro, stesso caso di Media `Clip` | `XotBaseServiceProvider.php:143-144`; `RegisterLivewireComponentsAction.php:17`; grep `InteractiveMap` → solo self+vista+meta; `Modules/Geo/app` senza `Services/`; story 7.15 |

| `Livewire\Components\Map\InteractiveMap` (`Modules/UI/app/Livewire/Components/Map/InteractiveMap.php`) | Componente di contenuto (mappa full-feature con filtri/export/geocoding), non chrome di panel: e in più **non registrato** (fuori da `Http/Livewire`, nessun `Livewire::component`) e **non montato** (zero hit repo-wide). Dipendenze `Modules\Geo\Services\*` assenti: cadrebbe a runtime. Orfano puro, stesso caso di Media `Clip` | `XotBaseServiceProvider.php:143-144`; `RegisterLivewireComponentsAction.php:17`; grep `InteractiveMap` → solo self+vista+meta; `Modules/Geo/app` senza `Services/`; story 7.15 |

Ritirare `Toast` in questa campagna sarebbe un errore: toglierebbe il contenitore delle notifiche a tutte le pagine pubbliche che passano dai layout di UI. Non è nemmeno un candidato a `XotBaseWidget`, perché i widget Filament vivono dentro un panel, mentre questo componente serve il front‑office indipendentemente da Filament. Nessuna azione richiesta oltre a questa nota.

#### Correzione rispetto ai documenti precedenti del modulo

Prima di scrivere, questo file (nella sua versione precedente) e diversi satelliti nella stessa cartella affermavano che `Toast` fosse orfano o "senza chiamanti", proponendo di cancellarlo insieme a `DarkModeSwitcher`. Il grep usato in quei documenti (`grep 'ui::livewire.toast'` in `livewire-widget-tech-spec.md`) verificava solo il nome della vista, non il tag di montaggio `<livewire:toast` nei layout: per questo l'uso reale in `main.blade.php:28` era sfuggito. Sono stati corretti in questa sessione, riportando il riferimento a questo file come SSoT invece di ripetere l'affermazione errata:

- `livewire-widget-architecture.md` — la riga `Toast HTTP → delete (orfano)` era falsa; corretta.
- `livewire-widget-tech-spec.md` — la condizione "se solo self, delete" non si verifica: esiste un chiamante reale; corretta.
- `livewire-widget-epics.md` — la riga dell'epic 12.1 citava "Toast orfano"; corretta.
- `livewire-widget-product-brief.md` — "Toast orfano escono" e la metrica "`app/Http/Livewire` vuoto" erano sbagliate (il file resta, la directory non sarà vuota); corretta.
- `livewire-widget-decision-log.md` — aggiunta una voce che registra la correzione con data.
- `../stories/12.1.retire-ui-http-livewire.story.md` — titolo e Acceptance Criteria includevano il ritiro di `Toast`; corretti per limitare lo scope a `DarkModeSwitcher`.

`livewire-widget-conversion.md` (rinominato da `livewire-widget-conversion-2.md` da una sessione concorrente su questo stesso modulo) era già marcato `status: superseded-stale` con puntatore a questo file: non necessita ulteriori modifiche, ma la sua diagnosi di fondo (niente `ThemeToggleWidget`/`ToastNotificationWidget` nuovi, perché un gemello Filament di `DarkModeSwitcher` esiste già) resta corretta e concorde con quanto verificato qui.

`livewire-widget-prd.md` (FR-UI-002: "HTTP Toast assente se nessun chiamante") non necessita correzioni: è formulato come condizione, e la condizione ("nessun chiamante") qui risulta verificata come falsa, quindi il requisito semplicemente non si applica — non prescrive comunque il ritiro.

#### Riepilogo

- 1 classe Livewire HTTP rimasta: `Toast` (Cluster C, chrome front-office, non ritirare — montata in `UI main.blade.php:28` e `User main.blade.php:49`).

- `livewire-widget-architecture.md`: la riga `Toast HTTP → delete (orfano)` era falsa; corretta.
- `livewire-widget-tech-spec.md`: la condizione "se solo self, delete" non si verifica: esiste un chiamante reale; corretta.
- `livewire-widget-epics.md`: la riga dell'epic 12.1 citava "Toast orfano"; corretta.
- `livewire-widget-product-brief.md`: "Toast orfano escono" e la metrica "`app/Http/Livewire` vuoto" erano sbagliate (il file resta, la directory non sarà vuota); corretta.
- `livewire-widget-decision-log.md`: aggiunta una voce che registra la correzione con data.
- `../stories/12.1.retire-ui-http-livewire.story.md`: titolo e Acceptance Criteria includevano il ritiro di `Toast`; corretti per limitare lo scope a `DarkModeSwitcher`.

`livewire-widget-prd.md` (FR-UI-002: "HTTP Toast assente se nessun chiamante") non necessita correzioni: è formulato come condizione, e la condizione ("nessun chiamante") qui risulta verificata come falsa, quindi il requisito semplicemente non si applica: non prescrive comunque il ritiro.

- 1 classe Livewire HTTP rimasta: `Toast` (Cluster C, chrome front-office, non ritirare: montata in `UI main.blade.php:28` e `User main.blade.php:49`).
- 1 classe Livewire fuori da `Http/` non registrata né montata: `InteractiveMap` (Cluster C / orfano puro; dipendenze `Geo\Services\*` assenti; esclusa, eventuale rimozione in story di pulizia separata).
- Cluster A: 0. Cluster B: `DarkModeSwitcher` HTTP **ritirato** (12.1); gemello `DarkModeSwitcherWidget` invariato.
- `UI/resources/views/filament/widgets/{group,row,test-widget}` montano già FQCN via `$widget['class']`: corretti, non toccare.

<details><summary>Righe della copia precedente che non stanno altrove</summary>

~~~~~~text
`livewire-widget-conversion.md` (rinominato da `LIVEWIRE-WIDGET-CONVERSION.md` da una sessione concorrente su questo stesso modulo) era già marcato `status: superseded-stale` con puntatore a questo file: non necessita ulteriori modifiche, ma la sua diagnosi di fondo (niente `ThemeToggleWidget`/`ToastNotificationWidget` nuovi, perché un gemello Filament di `DarkModeSwitcher` esiste già) resta corretta e concorde con quanto verificato qui.
~~~~~~

</details>


<a id="livewire-widget-architecture-e6c9bc4da1"></a>

## Architecture: UI widget

Fonte `bmad/livewire-widget-architecture.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Architecture: UI widget"
type: architecture
module: UI
related:
  - ./livewire-inventory.md
  - ./livewire-widget-prd.md
status: draft
updated: 2026-10-07
tags: [docs, ui, bmad]
qmd: "architecture ui ui"
~~~

</details>

# Architecture UI

```
Tema Blade DarkModeSwitcher → DarkModeSwitcherWidget
Http/Livewire/DarkModeSwitcher → delete
Toast HTTP → resta: montato in components/layouts/main.blade.php:28 (+ User main.blade.php:49), non è orfano
Livewire/Components/Map/InteractiveMap → orfano: fuori Http/Livewire (non auto-registrato), zero montaggi, deps Geo\Services assenti
filament/widgets/group|row → già FQCN
```

ADR: gemello esistente batte classe nuova (stesso di User SocialLogin).

**Correzione 2026-09-21:** la riga "Toast HTTP → delete (orfano)" era sbagliata. `Toast` è montato con `<livewire:toast />` in `Modules/UI/resources/views/components/layouts/main.blade.php:28`, layout radice ereditato da tutti i layout front-office del modulo e da pagine fuori modulo. Dettaglio e citazioni complete: [livewire-inventory.md](raccolta-storie-e-requisiti.md#livewire-inventory-2296922195).


<a id="livewire-widget-brainstorming-c8b308bfea"></a>

## Brainstorming: dark mode HTTP

Fonte `bmad/livewire-widget-brainstorming.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Brainstorming: dark mode HTTP"
type: brainstorming
module: UI
related:
  - ./livewire-inventory.md
status: draft
updated: 2026-10-07
tags: [docs, ui, bmad]
qmd: "brainstorming ui"
~~~

</details>

# Brainstorming

Scartato: terzo switcher; convertire Toast in widget dashboard (non è KPI); convertire `InteractiveMap` in widget panel (è contenuto FO, non chrome: e oggi non è nemmeno registrato/montato, vedi [livewire-inventory.md](raccolta-storie-e-requisiti.md#livewire-inventory-2296922195)).


<a id="livewire-widget-conversion-0245a07aa2"></a>

## Conversione Livewire → widget: UI

Fonte `bmad/livewire-widget-conversion.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Conversione Livewire → widget: UI"
type: pointer
module: UI
status: superseded-stale
related:
  - ./livewire-inventory.md
  - ./livewire-widget-prd.md
  - ../../Xot/docs/bmad/livewire-widget-project-context.md
updated: 2026-10-07
tags: [docs, ui, bmad]
qmd: "ui   canone (non l’analisi 2026-08-25) ui"
~~~

</details>

# UI: canone (non l’analisi 2026-08-25)

SSoT: [livewire-inventory.md](raccolta-storie-e-requisiti.md#livewire-inventory-2296922195).

**Scartato** (file maiuscolo precedente):

- creare `ThemeToggleWidget`: esiste già `DarkModeSwitcherWidget`
- creare `ToastNotificationWidget`: toast panel = Filament Notifications / `@livewire('notifications')`
- “UI non ha widget Filament”: falso: 14 widget sotto `Filament/Widgets`
- Epic 10 / story 10.1–10.2 UI: numerazione User; UI è **12.1 ritiro HTTP**

Verdetto: ritiro gemelli HTTP, non nuovi widget. `Toast` resta (montato nel layout radice). `InteractiveMap` (sotto `app/Livewire`, non `Http/Livewire`) è orfano e fuori scope widget: vedi inventario.


<a id="livewire-widget-decision-log-ffde0d1b90"></a>

## Decision log: UI Livewire

Fonte `bmad/livewire-widget-decision-log.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Decision log: UI Livewire"
type: decision-log
module: UI
related:
  - ./livewire-inventory.md
status: draft
updated: 2026-10-07
tags: [docs, ui, bmad]
qmd: "decision log ui"
~~~

</details>

# Decision log

## [2026-09-21] Ritiro, non rewrite

DarkModeSwitcherWidget è SSoT. HTTP `DarkModeSwitcher` esce. Docs only.

## [2026-09-21] Toast non è orfano: rimosso dallo scope del ritiro

Diversi documenti satelliti (architecture, tech-spec, epics, product-brief) e la storia 12.1 includevano `Toast` fra le classi da ritirare, basandosi su un grep che verificava solo il nome della vista (`ui::livewire.toast`) e non il tag di montaggio. Verifica ripetuta con `grep -rn "<livewire:toast" --include="*.blade.php" .`: `Toast` è montato in `Modules/UI/resources/views/components/layouts/main.blade.php:28`, layout radice del front-office del modulo, ereditato da `guest`/`marketing`/`auth-split`/`app` e da pagine Folio/altri moduli: più un secondo mount in `Modules/User/resources/views/components/layouts/main.blade.php:49`. Non è candidabile a widget (non è chrome di un panel Filament) e non va ritirato (romperebbe le notifiche toast del front-office). Tutti i documenti citati sono stati corretti per riflettere questo; la SSoT resta [livewire-inventory.md](raccolta-storie-e-requisiti.md#livewire-inventory-2296922195).

## [2026-09-21] InteractiveMap classificata: orfano, Cluster C, fuori campagna

`Modules/UI/app/Livewire/Components/Map/InteractiveMap.php` non era coperta dall'inventario perché sta sotto `app/Livewire`, non `Http/Livewire`: quindi non viene auto-registrata da `RegisterLivewireComponentsAction`. Verifica repo-wide: zero montaggi, nessun `Livewire::component`, dipendenze `Modules\Geo\Services\{MapService,GeocodingService}` inesistenti (story 7.15). Esclusa dalla campagna widget; eventuale rimozione è pulizia dead-code separata.


<a id="livewire-widget-epics-84ca95e082"></a>

## Epics: UI Livewire

Fonte `bmad/livewire-widget-epics.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Epics: UI Livewire"
type: epics
module: UI
related:
  - ../stories/12.1.retire-ui-http-livewire.story.md
  - ./livewire-inventory.md
status: draft
updated: 2026-10-07
tags: [docs, ui, bmad]
qmd: "epic 12: http/livewire ui vuoto ui"
~~~

</details>

# Epic 12: Http/Livewire UI vuoto

| ID | Intent | Status |
|----|--------|--------|
| 12.1 | Ritiro DarkModeSwitcher HTTP (Toast verificato non orfano, escluso: vedi [livewire-inventory.md](raccolta-storie-e-requisiti.md#livewire-inventory-2296922195)) | done |

Fuori epic: `Livewire/Components/Map/InteractiveMap`: orfano/non registrato, escluso dalla campagna widget (inventario, Cluster C).


<a id="livewire-widget-prd-33d155a459"></a>

## PRD: Livewire UI → widget

Fonte `bmad/livewire-widget-prd.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "PRD: Livewire UI → widget"
type: prd
module: UI
related:
  - ./livewire-inventory.md
  - ./livewire-widget-architecture.md
status: draft
updated: 2026-10-07
tags: [docs, ui, bmad]
qmd: "prd ui ui"
~~~

</details>

# PRD UI

### FR-UI-001 [MUST] HTTP DarkMode assente; widget + Blade wrapper restano.
### FR-UI-002 [MUST] HTTP Toast assente se nessun chiamante.: condizione verificata **falsa**: chiamanti reali in `UI layouts/main.blade.php:28` e `User layouts/main.blade.php:49`; il requisito non si applica, Toast resta.
### FR-UI-003 [MUST] Nessun widget nuovo. Nessun `->widgets()` per dark mode chrome se `$isDiscovered` già gestito.
### FR-UI-004 [MUST] `InteractiveMap` non diventa widget: contenuto non-chrome, non registrato/montato, deps Geo assenti ([livewire-inventory.md](raccolta-storie-e-requisiti.md#livewire-inventory-2296922195)).

Out: implementare in questa sessione; toccare Filament native dark mode panel.


<a id="livewire-widget-product-brief-c720f95d37"></a>

## Product brief: ritiro Livewire UI

Fonte `bmad/livewire-widget-product-brief.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Product brief: ritiro Livewire UI"
type: product-brief
module: UI
related:
  - ./livewire-inventory.md
status: draft
updated: 2026-10-07
tags: [docs, ui, bmad]
qmd: "brief ui"
~~~

</details>

# Brief

Un solo switcher tema: `DarkModeSwitcherWidget`. HTTP `DarkModeSwitcher` esce. `Toast` **non** è orfano (montato in `components/layouts/main.blade.php:28` + `User layouts/main.blade.php:49`, chrome del front-office) e resta fuori da questa campagna. `InteractiveMap` (`app/Livewire/Components/Map`) è orfano e fuori scope: nessun widget mappa. Vedi [livewire-inventory.md](raccolta-storie-e-requisiti.md#livewire-inventory-2296922195). Metrica corretta: `app/Http/Livewire` contiene solo `Toast.php` dopo il ritiro, non è vuoto.


<a id="livewire-widget-project-context-17f32edc3e"></a>

## Project context: widget UI

Fonte `bmad/livewire-widget-project-context.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Project context: widget UI"
type: constitution
module: UI
related:
  - ./livewire-inventory.md
  - ../../Xot/docs/bmad/livewire-widget-project-context.md
status: draft
updated: 2026-10-07
tags: [docs, ui, bmad]
qmd: "context ui ui"
~~~

</details>

# Context UI

UI è design system. Il chrome (dark mode) nel panel/tema passa dal **widget**, non da un secondo Livewire HTTP. Toast HTTP non è il canale notifiche Filament ma è infrastruttura di layout FO (resta). `InteractiveMap` è un componente di contenuto sperimentale fuori `Http/Livewire`: non registrato, non montato, dipendenze Geo assenti: fuori dalla campagna widget.


<a id="livewire-widget-tech-spec-ad798516f2"></a>

## Tech spec: UI ritiro HTTP

Fonte `bmad/livewire-widget-tech-spec.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Tech spec: UI ritiro HTTP"
type: tech-spec
module: UI
related:
  - ./livewire-inventory.md
  - ./livewire-widget-prd.md
status: draft
updated: 2026-10-07
tags: [docs, ui, bmad]
qmd: "tech spec ui ui"
~~~

</details>

# Tech spec UI

Grep prima del delete: `DarkModeSwitcher` HTTP vs Widget vs View Component. Tenere Widget + View\Components. Delete `app/Http/Livewire/DarkModeSwitcher.php` e vista `livewire/dark-mode/switcher`. Aggiornare `UiGapCloser100Test` al widget.

Toast: la condizione originale era "grep `ui::livewire.toast`; se solo self, delete classe+vista". Quel grep cercava solo il nome della vista, non il tag di montaggio. Ripetuto correttamente con `grep -rn "<livewire:toast" --include="*.blade.php" .`, il risultato non è "solo self": `Modules/UI/resources/views/components/layouts/main.blade.php:28` e `Modules/User/resources/views/components/layouts/main.blade.php:49` montano `<livewire:toast />`. La condizione di cancellazione non si verifica: **non cancellare** `Toast`, resta in scope.

`InteractiveMap`: fuori da `Http/Livewire` → non auto-registrato (`XotBaseServiceProvider.php:143-144` scansiona solo `Http/Livewire`); grep `InteractiveMap|interactive-map` → zero hit fuori da self/vista/meta; `Modules/Geo/app/Services` non esiste (deps `MapService`/`GeocodingService` mancanti). Escluso; non creare widget mappa.

Non toccare `phpstan.neon`.


<a id="livewire-widget-ux-66994ff207"></a>

## UX: dark mode

Fonte `bmad/livewire-widget-ux.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "UX: dark mode"
type: ux-design
module: UI
related:
  - ./livewire-inventory.md
status: draft
updated: 2026-10-07
tags: [docs, ui, bmad]
qmd: "ux ui"
~~~

</details>

# UX

Nessun cambio visivo: il wrapper Blade tema resta. L’utente non deve vedere due toggle. `InteractiveMap` non è presente in nessuna interfaccia viva (zero montaggi): nessun impatto UX.


<a id="philosophy-6a565ca156"></a>

## UI Module: Philosophy, Purpose, and Design Principles

Fonte `bmad/philosophy.md` · stato draft

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "ui bmad philosophy md"
title: "UI Module: Philosophy, Purpose, and Design Principles"
description: "Filosofia, regole e principi di design del modulo UI"
updated: 2026-09-24
status: draft
~~~

</details>

**Date:** December 23, 2025

#### 🎯 Purpose and Core Responsibilities

The `UI` module is the dedicated component responsible for managing and standardizing the application's User Interface (UI) elements, components, and overall presentation logic. Its core purpose is to provide a consistent, reusable, and efficient foundation for frontend development across all other modules. Given the minimalist nature of its `ServiceProvider`, the module is designed to:

1.  **Modular UI Component Discovery:** Serve as the central mechanism for discovering and registering modular Blade components, Livewire components, and other UI-related assets that can be reused throughout the application. The `getComponentViewPath()` method, leveraging `GetModulePathByGeneratorAction`, is key to this.
2.  **Encapsulation of UI Logic:** Act as the dedicated container for all common UI patterns, styles, scripts, and interactive elements, enforcing a clear separation of concerns for the presentation layer.
3.  **Module Registration:** Register itself with the application, allowing its UI resources (views, components, assets) to be discovered and integrated into the overall system.
4.  **Leverage `Xot` Base Functionality:** By extending `XotBaseServiceProvider`, it implicitly inherits and utilizes the foundational bootstrapping, configuration, and architectural patterns provided by the `Xot` module, ensuring consistency and adherence to the project's modular structure.

#### 💡 Philosophy & Zen (Guiding Principles)

The `UI` module, while concise in its service provider, embodies several key design principles:

*   **Component-Driven UI Development:** The module's philosophy strongly advocates for a component-driven approach to UI development. It aims to make individual UI elements (like buttons, forms, navigation items) reusable, easily discoverable, and independently manageable, fostering consistency and accelerating frontend development.
*   **Separation of Concerns for the Presentation Layer:** It strictly enforces the principle of separating UI-related concerns from business logic. This makes the UI layer more independent, easier to manage, test, and evolve without impacting the application's core functionalities.
*   **Architectural Conformity and Consistency (`Xot` Alignment):** The module's adherence to `XotBaseServiceProvider` signifies its commitment to the project's overarching modular architecture. It operates in harmony with other modules, benefiting from `Xot`'s established patterns without needing to redefine them.
*   **"Politics" (UI Standardization and Governance):** The "politics" of this module revolve around establishing and enforcing UI standardization across the entire application. It dictates the patterns for creating, organizing, and consuming reusable UI components, thereby ensuring a consistent and predictable user experience and streamlining frontend governance.
*   **"Religion" (User Experience as the Ultimate Priority):** The "religion" here is a fundamental belief in the paramount importance of a consistent, intuitive, and aesthetically pleasing user experience. The module is built on the principle that a well-structured and thoughtfully designed UI is key to user satisfaction, adoption, and long-term retention.
*   **"Zen" (Harmonious and Predictable User Interface):** The "zen" of the `UI` module is to provide a harmonious, predictable, and delightful user interface. It aims for a state where users can effortlessly interact with the application, finding familiarity and ease of use in every interaction. For developers, it fosters a calm environment where new features can be built confidently using a consistent set of UI components, creating an intuitive and visually appealing digital environment.

#### 🤝 Business Logic (Supporting Role - User Experience & Branding)

The `UI` module's business logic is primarily supportive, focusing on **enhancing the application's user experience and presentation**. It significantly aids the core business by:

*   **Brand Consistency:** Ensuring a unified and consistent look and feel across the entire application, which is crucial for reinforcing brand identity and recognition.
*   **Development Efficiency and Speed:** Providing a library of reusable UI components and established patterns that accelerate frontend development, reduce duplication, and decrease time-to-market for new features and updates.
*   **Improved User Adoption and Retention:** A well-designed, intuitive, and consistent UI contributes significantly to user satisfaction, leading to higher adoption rates, increased engagement, and better user retention.
*   **Accessibility Foundation:** By standardizing UI components and design patterns, it provides a solid foundation for building accessible interfaces that cater to a wider range of users.

Thus, the `UI` module is a fundamental enabler of a high-quality user experience, translating the application's functionalities into an engaging and effective visual form.

#### 🤖 Integration with Model Context Protocol (MCP)

The `UI` module, as the guardian of the application's user interface, can significantly benefit from integration with Model Context Protocol (MCP) servers. MCPs offer enhanced capabilities for inspecting, managing, and debugging UI components and assets, aligning perfectly with `UI`'s philosophy of component-driven development and harmonious user interfaces.

##### Alignment with `UI`'s Philosophy:

*   **Component-Driven UI Development:** MCPs provide tools to inspect and validate UI component registrations, view paths, and associated assets. Filesystem MCP is crucial for verifying the physical presence and structure of Blade components and their styles/scripts.
*   **Separation of Concerns for the Presentation Layer:** By providing intelligent access to UI resources, MCPs can help ensure that UI logic remains distinct from business logic, promoting cleaner code and easier maintenance.
*   **Developer Experience (DX) Enhancement:** For frontend developers, quickly inspecting loaded UI components, debugging Livewire interactions, or validating asset loading via Laravel Boost or Filesystem MCP can significantly accelerate development and debugging cycles. Playwright/Puppeteer MCPs are invaluable for visual regression testing and UI automation.
*   **"Zen" (Harmonious and Predictable User Interface):** MCPs contribute to this zen by making UI component management more transparent, verifiable, and manageable, leading to a calmer and more confident development and operational environment for the user interface.

##### Key MCPs for `UI`'s Operations:

1.  **Laravel Boost (MCP)**: Invaluable for inspecting loaded Blade components, Livewire components, and their associated data. It can help debug interactive UI elements and ensure correct data binding.
2.  **Filesystem (MCP)**: Essential for navigating UI component directories, inspecting Blade files, CSS, JavaScript assets, and verifying path resolution.
3.  **Memory (MCP)**: Can store and retrieve best practices for UI component design, common frontend pitfalls, and architectural decisions related to UI frameworks, enhancing knowledge transfer and consistency.
4.  **Git (MCP)**: Aids in reviewing changes to UI components, styles, scripts, or layout files, ensuring visual consistency and adherence to design systems.
5.  **Playwright/Puppeteer (MCP)**: Crucial for end-to-end testing of UI components, visual regression testing, and verifying responsiveness across different devices and browsers, directly supporting a high-quality user experience.

By leveraging these MCPs, the `UI` module can ensure its critical role in delivering an engaging and effective user interface is more efficient, verifiable, and transparent, ultimately contributing to a superior user experience.
### UI Module: Design System & Components

> **Reusable Form/Table Components** — Filament-integrated, consistent styling, multi-module usage.

---

#### Zen

**"Component library is DRY. No copy-paste UI logic."**

UI is not a domain; it's a toolkit for all modules.

---

#### Quick

##### Models (4)
- **Category** — Component/asset taxonomy
- **Collection** — Grouped components
- **FieldOption** — Enum-like picker (for form/table dropdowns)

##### Components (26 total)

**Forms (15)**
- AddressField, Children, EnumSelect, RangeInput, SectionCollapsible, TagsInput, etc.

**Tables (11)**
- AddressColumn, DummyActionsColumn, GroupColumn, KeyValueColumn, SlugColumn, etc.

##### Pattern
```
Module needs form field for address
  ↓
Import UI.AddressField
  ↓
Use in Filament::form()
  ↓
Automatic i18n, validation, styling
```

##### Traits (1)
- **TableLayoutTrait** — Grid/list layout switching

---

#### Integration

- **Every module** uses UI components
- **Filament** abstraction layer
- **Styling** centralized (Tailwind, dark mode)

---

#### Best/Bad

✓ Component reusability (no duplication)
✓ Consistent UX across modules
✓ Type-safe prop passing
❌ Custom form fields (use UI components)

---

#### Parity: Forms ↔ Tables

**Rule**: For each form component, there exists a table column counterpart.
- `AddressField` ↔ `AddressColumn`
- `EnumSelect` ↔ `EnumColumn`

Tracked in: `docs/form-column-parity.md`

---

#### Roadmap

- Component documentation (Storybook-like)
- Dark mode variants
- Accessibility audit (WCAG AA)
- Responsive breakpoint testing

---

```
┌──────────────────────────┐
│ UI (Design System)       │
├──────────────────────────┤
│ Purpose: Component lib   │
│ Models: 4                │
│ Forms: 15                │
│ Tables: 11               │
│ Status: Stable           │
│ Reverse Deps: All        │
└──────────────────────────┘
```

---

- **Generated**: 2026-09-06

---

#### Regole operative (migrate da `../philosophy-2.md` in root, 2026-09-24)

> Questo blocco stava nella root del modulo, dove sono ammessi solo README,
> CHANGELOG, LICENSE, AGENTS e CLAUDE. Il contenuto non era duplicato qui
> dentro, quindi è stato accodato invece che cancellato: va integrato nelle
> sezioni sopra. Titoli declassati di un livello.

Reusable components, design system, and patterns for Filament, Folio, and Volt across all 47 modules.

##### First Principle

> **One component library, infinite uses. Filament for admin, Folio+Volt for public, DRY everywhere.**

UI components are shared, not reinvented per module. Patterns are consistent. Base classes from Xot are extended, not bypassed.

##### The Rules

###### 1. Xot-First Components, Never Filament Direct

All UI components extend Xot base classes:
```php
// Resources
class MyResource extends XotBaseResource { }

// Widgets
class MyWidget extends XotBaseChartWidget { }

// Pages
class MyPage extends XotBasePage { }
```

**Never** import Filament classes directly into resources.

**Why:** Filament upgrades change in one place (Xot). Direct Filament usage locks module to Filament version.

###### 2. Folio + Volt for Public Sites, Filament for Admin

- **Public pages**: `resources/views/pages/` (Folio routes), Volt components for interactivity
- **Admin**: Filament resources, pages, widgets in `Modules/{Mod}/app/Filament/`

No controllers in public routes. No direct `routes/web.php` entries for Folio pages.

**Why:** Folio is file-based and scales with page count. Filament is declarative and scales with resource count. Clean separation.

###### 3. Theme-Aware Styling, Not Hard-Coded Colors

Components read from `config()` or theme files:
```blade
<div class="bg-{{ config('app.theme.primary') }}">
```

**Never** hardcode Tailwind color classes.

**Why:** Multi-tenant apps have different brands. Light/dark mode switching requires theme abstraction.

###### 4. Reusable Components Over Repetition

Before writing a component:
1. Check `Modules/UI/app/Filament/Components/`
2. Check sibling modules for similar patterns
3. Extract to UI if it's used in 2+ places

**Why:** Three similar components = unmaintainable. Extract early.

###### 5. i18n for Every Label

All labels come from translation files:
```php
->label(trans('ui::button.save'))
->options(trans('ui::enum.status.*'))
```

**Never** hardcode English text in components.

**Why:** Folio sites serve global audiences. Label extraction is expensive if embedded.

###### 6. Blade Components as Fragments, Volt as Stateful

- **Blade**: Simple markup (buttons, badges, cards) — no state
- **Volt**: Complex interactivity (forms, searches, filters) — stateful

```blade
<!-- Simple: Blade component -->
<x-ui::button>Save</x-ui::button>

<!-- Complex: Volt component -->
<livewire:search-products />
```

**Why:** Volt adds request overhead. Blade components are fast. Use the right tool.

###### 7. PHPStan L10 + Strict TypeScript

All components are type-checked:
- PHP: no `any`, no mixed types
- Blade: no undefined variables
- Volt: no loose property definitions

**Why:** Typos in component props = silent failures. Type safety catches them.

##### The Zen of UI

> **See once, reuse forever. Update once, everywhere changes.**

- One button style = everywhere uses it
- One input pattern = all forms consistent
- One widget design = dashboard stays coherent
- Filament version updates = one file changes (Xot)
- Theme changes = config swap, no code changes

##### Breaking the Rules

If you think a rule is wrong:
1. **Document the exception** in your module's README
2. **Extract if repeated** — don't duplicate components
3. **Never hardcode colors or text** — always use config/i18n
4. **Never use Filament directly** — extend Xot base
5. **Notify UI maintainers** if a pattern should be core

##### See Also

- [architecture.md](raccolta-storie-e-requisiti.md#architecture-93fb08bfac) — component organization and Filament patterns
- [testing.md](../concepts/testing.md) — component testing strategies
- `filament-patterns.md` (non ancora scritto) — Filament resource best practices
- `folio-volt-integration.md` (non ancora scritto) — Folio+Volt workflow
- `theme-system.md` (non ancora scritto) — multi-tenant theming
- `i18n-in-components.md` (non ancora scritto) — translation integration

<details><summary>Righe della copia precedente che non stanno altrove</summary>

~~~~~~text
## Regole operative (migrate da `PHILOSOPHY.md` in root, 2026-09-24)
~~~~~~

</details>


<a id="completion-plan-9f2d1a600b"></a>

## Piano di completamento — UI

Fonte `bmad/plans/completion-plan.md`

# Piano di completamento — UI

## Scopo
Fornire componenti, layout e primitive condivise per interfacce Filament e frontoffice coerenti e accessibili.

## Piano BMAD

1. Mappare componenti, contratti di rendering, icone, form, tabelle, layout e temi consumatori.
2. Uniformare API Filament supportate, stati vuoti, accessibilità e traduzioni senza creare wrapper inutili.
3. Verificare `live()`/reattività, rendering icone e compatibilità con i pannelli.
4. Verificare `SettingPage` e configurazione UI solo dove esiste una decisione reale.
5. Chiudere PHPStan, test Livewire/Filament, lint e audit visuale mirato.

## Criteri di accettazione
I componenti sono riusabili, tipizzati, accessibili e non impongono assunzioni di dominio ai moduli consumatori.


<a id="project-context-ea3f0ed968"></a>

## Project context: UI

Fonte `bmad/project-context.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Project context: UI"
type: constitution
module: UI
track: quick-flow
status: active
created: 2026-10-16
updated: 2026-10-16
tags: [bmad, constitution, ui]
qmd: "project context ui costituzione"
related:
  - ../bmad-planning.md
  - ../bmad-brainstorming.md
  - ./filament-blueprint.md
~~~

</details>

# Costituzione: UI

Fornire un vocabolario UI accessibile condiviso invece di fork per-modulo.

## Utenti

theme author, module developer

## Vincoli

1. Docs solo in questo owner (`docs/`), mai `bmad-output/`.
2. Actions + XotBase Filament; mai Controllers.
3. Non assorbire scope degli owner collegati (vedi Out nel planning).

## Artefatti

- [bmad-planning.md](../bmad-planning.md)
- [bmad-brainstorming.md](../../../../Media/docs/wiki/reference/raccolta-storie-e-requisiti.md#bmad-brainstorming-e796c49dcf)
- [filament-blueprint.md](../argomenti/filament.md#filament-blueprint-82c6c23695)


<a id="purpose-700e645eb4"></a>

## UI: scopo del modulo e come raggiungerlo meglio

Fonte `bmad/purpose.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "UI: scopo del modulo e come raggiungerlo meglio"
type: concept
status: active
created: 2026-09-02
tags: [ui, purpose, design-system, componenti, accessibilita, blade]
qmd: "ui scopo modulo design system componenti blade widget accessibilita agid coerenza visiva"
updated: 2026-09-02
issues:
  # DA CREARE: `gh` non autenticato: mai numeri inventati.
  # gh issue create --repo provtv/module_ui_fila5 --title "<argomento del file>"
  - "https://github.com/provtv/module_ui_fila5/issues/"
discussions:
  # DA CREARE: vedi sopra.
  - "https://github.com/provtv/module_ui_fila5/discussions/"
~~~

</details>

# UI: perche' esiste

## Lo scopo in una frase

**UI e' il vocabolario visivo condiviso: fa si' che la stessa cosa abbia lo stesso
aspetto e lo stesso comportamento in tutti i moduli, senza che nessuno debba
ricordarselo.**

## L'evidenza

- **Zero Resource, 11 Widget, 107 file PHP.** Non ha dominio: e' composto di pezzi che
  altri usano.
- 779 documenti in `docs/`: e' il quarto modulo per volume documentale. Sproporzionato
  rispetto al codice, e il segnale che qui si e' discusso molto.

## Perche' un modulo separato, e non "componenti nel tema"

Il tema decide **come appare** questo progetto. UI decide **cosa esiste** come mattone.
La distinzione conta:

- Un componente in UI e' riusabile in un altro progetto dell'ecosistema.
- Un componente nel tema e' legato a questo progetto.

Se un pezzo generico finisce nel tema, il progetto successivo lo riscrive. Se un pezzo
specifico finisce in UI, lo importa chi non lo vuole. **Il confine e' la riusabilita',
non la comodita' del momento.**

## Il criterio per estrarre un componente

Regola gia' fissata nel progetto e da tenere ferma: **si estrae solo dopo aver misurato
la duplicazione** (`grep -rl`), mai in previsione. Un componente creato per un solo
consumatore e' un'astrazione senza evidenza, e va mantenuta comunque.

Corollario verificato: una `Section` estratta senza heading di default **perde il
titolo** rispetto all'inline: regressione muta, nessun errore.

## Come raggiungerlo **meglio**

### 1. L'accessibilita' e' un requisito di legge, non una rifinitura

Un portale di pubblica amministrazione italiana e' soggetto agli obblighi di
accessibilita'. Se l'accessibilita' non e' nei componenti, va rifatta in ogni pagina -
cioe' non si fa.

**Azione:** ogni componente dichiara nel proprio doc il comportamento con tastiera, i
ruoli ARIA e il contrasto. E un test automatico di contrasto sui token di colore. E'
il contributo piu' alto che questo modulo puo' dare al progetto.

### 2. Serve una vetrina, non solo la documentazione

779 documenti e nessun posto dove **vedere** i componenti. Chi deve scegliere apre il
codice, non trova, e ne scrive uno nuovo: e' cosi' che nasce la duplicazione che il
modulo dovrebbe evitare.

**Azione:** una pagina catalogo (anche una Folio protetta) che renda ogni componente
nei suoi stati: normale, con errore, disabilitato, vuoto, in caricamento.

### 3. Gli stati "brutti" vanno progettati una volta per tutte

Vuoto, errore, caricamento, permesso negato: sono gli stati che ogni modulo reinventa
peggio.

**Azione:** un componente per ciascuno, e la regola che nessuna schermata li scriva a
mano. La qualita' percepita di un gestionale si misura li', non sul caso felice.

### 4. La parita' Forms ↔ Tables vale anche qui

La regola nata in Ptv: a ogni componente di form corrisponde una colonna che mostra lo
stesso concetto: e' una regola di **vocabolario**, e il vocabolario e' questo modulo.

**Azione:** dove UI offre un componente di input per un concetto ricorrente, offrire
anche la colonna corrispondente.

### 5. La documentazione va ridotta per essere usata

Come Xot, Notify e Activity: un `index.md` a una schermata, un canonico per argomento.

## Confini: cosa **non** appartiene a UI

- Il **tema** e le scelte cromatiche di questo progetto: `Themes/`.
- Qualunque **regola di dominio**. Un componente che sa cos'e' una scheda non e' un
  componente di UI: e' un componente di Ptv.
- Le **classi base Filament**: Xot.

## Collegamenti

- `laravel/Modules/Ptv/docs/form-column-parity.md`: la parita' come regola
- `docs/wiki/rules/filament-form-components-vocabulary.md`: quando estrarre
- `./architecture.md`: architettura tecnica del modulo (componenti, Filament, Blocks)


<a id="quick-reference-82a7904bc7"></a>

## UI: BMAD Quick Reference

Fonte `bmad/quick-reference.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "UI: BMAD Quick Reference"
description: "Comandi rapidi BMAD per il modulo UI"
module: "UI"
alias: "ui"
documentation_date: "2026-05-27"
bmad_version: "6.2.0"
type: note
status: draft
updated: 2026-10-07
tags: [docs, ui, bmad]
qmd: "ui   bmad quick reference ui"
~~~

</details>

# UI: BMAD Quick Reference

## Comandi Rapidi

### Workflow UI

```bash
# Phase 1
bmad-domain-research      # Studio design system
bmad-technical-research   # Valutazione stack

# Phase 2
bmad-create-prd           # PRD design system
bmad-create-ux-design    # UX componenti

# Phase 3
bmad-create-architecture  # Architettura design system
bmad-create-epics-and-stories  # Epic componenti

# Phase 4
bmad-sprint-planning     # Sprint planning
bmad-dev-story           # Implementazione
bmad-code-review         # Review
```

### Agenti per UI

| Agente | Skill | Scopo |
|--------|-------|-------|
| Sally (ux) | `skill: "bmad-agent-ux-designer"` | design system |
| Amelia (dev) | `skill: "bmad-agent-dev"` | implementazione |
| Quinn (qa) | `skill: "bmad-agent-qa"` | test accessibilità |

## Vedi Anche

- [setup-guide](../../../../Media/docs/wiki/reference/raccolta-storie-e-requisiti.md#setup-guide-44acebc671)

---

*UI · BMAD Quick Reference · data 2026-05-27*


<a id="readme-en-c8f47ad8ea"></a>

## UI: English presentation

Fonte `bmad/readme-en.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
bmad_status: active
scope: ui-docs
updated: 2026-10-06
title: "UI: English presentation"
type: note
status: draft
tags: [docs, ui, bmad]
qmd: "ui   english presentation ui"
~~~

</details>

# 🎨 UI: English presentation

[![Domain-UI](https://img.shields.io/badge/Domain-UI%20Kit-7B1FA2.svg)](#)
[![Laravel 12](https://img.shields.io/badge/Laravel-12-red.svg)](https://laravel.com/)
[![Laravel 13](https://img.shields.io/badge/Laravel-12-red.svg)](https://laravel.com/)
[![Filament 5](https://img.shields.io/badge/Filament-5-ffab00.svg)](https://filamentphp.com/)
[![PHP 8.4+](https://img.shields.io/badge/PHP-8.4+-777BB4.svg)](https://php.net/)
[![PHPStan Level 10](https://img.shields.io/badge/PHPStan-Level%2010-brightgreen.svg)](https://phpstan.org/)
[![PSR-12](https://img.shields.io/badge/Code-PSR--12-blue.svg)](https://www.php-fig.org/psr/psr-12/)
[![Strict Types](https://img.shields.io/badge/PHP-strict__types-1-informational.svg)](#)
[![Laraxot Modules](https://img.shields.io/badge/Architecture-Modular-purple.svg)](#)
[![FixCity Platform](https://img.shields.io/badge/Platform-FixCity-008758.svg)](#)
[![<nome progetto> Platform](https://img.shields.io/badge/Platform-<nome progetto>-008758.svg)](#)
[![Current Platform](https://img.shields.io/badge/Platform-progetto corrente-008758.svg)](#)

> **Components that don't reinvent the wheel.** Shared design system across modules and theme.

---

## Why it exists

Visual consistency and DRY across Blade/Livewire/Filament.

## Superpowers

- Reusable component library
- Documented tokens and patterns
- Tailwind/DaisyUI integration
- Filament custom components

## Certifications

| Certification | Status |
|---------------|--------|
| PHPStan level 10 | Project target |
| `declare(strict_types=1)` | On new PHP code |
| Filament 5 + XotBase | Enterprise admin |
| PHPUnit / Pest tests | Module suite |
| Wiki documentation | `docs/` folder |

## Join the team

**Consistent UI** = strong public-sector brand.

Frontoffice stack: **Tailwind · Alpine · Lit · DaisyUI · Flowbite · Filament v5**: see [STORY-133](../../../../../docs/stories/STORY-133-frontend-stack-religion-tailwind-alpine-lit.md).

---

## Documentation

| Language | Link |
|----------|------|
| 🇮🇹 Presentation | [../README.md](../../README.md) |
| 🇬🇧 Business card | This file |
| 📚 Technical wiki | [./](../../bmad) |

---

**Module** `ui` · **Laraxot** · **FixCity Platform** · PHPStan 10 · Filament 5
**Module** `ui` · **Laraxot** · **<nome progetto> Platform** · PHPStan 10 · Filament 5
**Module** `ui` · **Laraxot** · **Current Platform** · PHPStan 10 · Filament 5


<a id="readme-e634f2eee1"></a>

## Documentation

Fonte `bmad/readme.md`

Testo uguale o quasi a [Documentation](../argomenti/documentazione-e-agenti.md#readme-variante-del-modulo-ded11826a9). Originale: `git show f6c6bfbc93:laravel/Modules/UI/docs/wiki/reference/raccolta-storie-e-requisiti.md`.


<a id="setup-guide-44acebc671"></a>

## UI: BMAD Setup Guide

Fonte `bmad/setup-guide.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "UI: BMAD Setup Guide"
description: "Setup e configurazione BMAD per il modulo UI"
module: "UI"
alias: "ui"
documentation_date: "2026-05-27"
bmad_version: "6.2.0"
type: note
status: draft
updated: 2026-10-07
tags: [docs, ui, bmad]
qmd: "ui   bmad setup guide ui"
~~~

</details>

# UI: BMAD Setup Guide

## Scopo

Rendere ripetibile e verificabile l'uso del BMAD Method per il modulo UI.

## Struttura Directory (Canonical)

- **`_bmad/`**: moduli/agent/skills + configurazione
- **`_bmad-output/`**: artefatti generati
- **`docs/bmad/`**: questa documentazione

## Verifica Minima ("Funziona")

- **skills disponibili**: cartella `_bmad/` presente e popolata
- **output**: la cartella `_bmad-output/` contiene almeno `project-context.md`
- **tailwind.config.js**: configurazione design tokens
- **accessibilità WCAG 2.1 AA**: ogni componente rispetta lo standard

## Vedi Anche

- [quick-reference](#quick-reference-82a7904bc7)

---

*UI · BMAD Setup Guide · data 2026-05-27*


<a id="status-bce3bf3dd4"></a>

## status

Fonte `bmad/status.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
bmad_status: active
scope: ui-docs
updated: 2026-10-06
title: "status"
type: note
status: draft
tags: [docs, ui, bmad]
qmd: "status ui"
~~~

</details>

BMAD STATUS: UI
- Inventario docs: docs/, docs/wiki/, docs/prd.json, docs/Config.bak/
- PHPStan: 0 errori (OK)
- Wiki aggiornata: docs/wiki/scope.md (scopo: componenti visivi riusabili, contratti blocchi/temi)


<a id="1-4-phpstan-ui-fixes-story-56bf594f2b"></a>

## Fix PHPStan Level 10 Errors in UI Module

Fonte `bmad/stories/1.4-phpstan-ui-fixes.story.md` · stato in_progress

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
qmd: "story: fix phpstan level 10 errors in ui module ui"
~~~

</details>

Testo uguale o quasi a [Fix PHPStan Level 10 Errors in UI Module](raccolta-storie-e-requisiti-parte-a.md#0038-phpstan-ui-fixes-story-a06c20085e). Originale: `git show f6c6bfbc93:laravel/Modules/UI/docs/wiki/reference/raccolta-storie-e-requisiti.md`.


<a id="cluster3-phpstan-swarm-story-f82f6de784"></a>

## UI: swarm cluster3 PHPStan 2026-10-06

Fonte `bmad/stories/cluster3-phpstan-swarm.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "UI: swarm cluster3 PHPStan 2026-10-06"
type: story
module: UI
status: done
created: 2026-10-06
scope:
  - laravel/Modules/UI/
swarm:
  cluster: 3
  order:
    - Incentivi
    - Lang
    - UI
  story: laravel/Modules/Xot/docs/bmad/stories/phpstan-modules-swarm-random-20261006.story.md
updated: 2026-10-07
tags: [docs, ui, bmad]
qmd: "ui   swarm cluster3 phpstan 2026-10-06 ui"
~~~

</details>

Testo uguale o quasi a [UI — swarm cluster3 PHPStan 2026-10-06](../argomenti/storie-concluse.md#0039-cluster3-phpstan-swarm-2-2533f80422), [UI — swarm cluster3 PHPStan 2026-10-06](../argomenti/storie-concluse.md#0040-cluster3-phpstan-swarm-a2b3742788). Originale: `git show f6c6bfbc93:laravel/Modules/UI/docs/wiki/reference/raccolta-storie-e-requisiti.md`.

Righe presenti solo qui:


**UI: swarm cluster3 PHPStan 2026-10-06**


<a id="continuazione-domani-story-a15f0d5614"></a>

## Continuazione domani

Fonte `bmad/stories/continuazione-domani.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
status: backlog
title: "Continuazione domani"
type: story
updated: 2026-10-07
tags: [docs, ui, bmad]
qmd: "continuazione domani ui"
~~~

</details>

# Continuazione domani

TODO: story description


<a id="ensures-ui-database-schema-trait-unused-story-32780ea1ff"></a>

## Story: trait.unused EnsuresUiDatabaseSchema (delete)

Fonte `bmad/stories/ensures-ui-database-schema-trait-unused.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Story: trait.unused EnsuresUiDatabaseSchema (delete)"
type: story
module: UI
epic: phpstan-modules-2026-09-24
status: done
related:
  - ../../../../Xot/docs/stories/17.1.phpstan-modules-202-errors-fix.story.md
  - ../../wiki/concepts/testing.md
  - ../../../../../../docs/wiki/memories/ensures-ui-database-schema-trait-deleted.md
updated: 2026-10-15
tags: [docs, ui, bmad]
qmd: "ensures-ui-database-schema-trait-unused ui"
~~~

</details>

# ensures-ui-database-schema-trait-unused

## Obiettivo

Azzerare l'errore PHPStan `trait.unused` su
`Modules/UI/tests/Support/EnsuresUiDatabaseSchema.php`.

## Decisione: **delete** (già applicata in history)

Non **wire**. Motivazioni:

1. Il file **non esiste** nel working tree né in `HEAD` (`tests/Support/` assente).
2. `rg EnsuresUiDatabaseSchema Modules/UI` → zero match di codice.
3. `git log -S EnsuresUiDatabaseSchema`: trait creato e usato da `TestCase`
   (`use EnsuresUiDatabaseSchema` + `ensureUiSchema()`), poi rimosso in
   `e4d16be2d` (2026-08-19) insieme all'uso in `TestCase`.
4. Pattern attuale: skip offline via `TestCase::uiDbUnavailable()` /
   gruppi Pest `ui-db` / `no-ui-db`: **non** bootstrap DDL in-test
   (allineato a dati sacri / sqlite condiviso).
5. `tests/Pest.php` vieta `tests/Support/` (ADR-002).

Wire avrebbe ricreato DDL runtime in test e violato ADR-002: fuori scope.

## Verifica

```bash
rg EnsuresUiDatabaseSchema Modules/UI   # vuoto
cd laravel && php -d memory_limit=2G ./vendor/bin/phpstan analyse Modules/UI --no-progress
# [OK] No errors
```

Nessun edit codice (dead code già cancellato). Nessun `@phpstan-ignore`,
nessun edit `phpstan.neon`, nessun PhpstanProbe.

## Pest gate

Skip documentato: host di lavoro con vincolo no-Pest su produzione
(`10.100.200.15`); AC di questa story è solo PHPStan + assenza trait.
PHPUnit/Pest non applicabile a file già assente.

## Status

**done**: 2026-09-24, agent `cursor-swarm-ui`.


<a id="git-status-fleet-merge-markers-ui-story-cae60eea7f"></a>

## Story: bonifica marker merge residui modulo UI

Fonte `bmad/stories/git-status-fleet-merge-markers-ui.story.md` · stato done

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

Testo uguale o quasi a [git-status-fleet-merge-markers-ui](../argomenti/storie-concluse.md#0036-git-status-fleet-merge-markers-ui-f28582859c). Originale: `git show f6c6bfbc93:laravel/Modules/UI/docs/wiki/reference/raccolta-storie-e-requisiti.md`.

Righe presenti solo qui:


**git-status-fleet-merge-markers-ui**


**Review blocchi divergenti**

| docs/root-md-files/philosophy.md | 1 | ours | file non presente in worktree |
| docs/stories/01.UI-phpstan-fix.story.md | 1 | theirs | titolo theirs già nel worktree (più recente) |
| docs/stories/01.UI-phpstan-fix.story.md | 2 | theirs | `updated: 2026-09-23` > entrambe le date |

**File fuori pack con marker reali (bonificati per arrivare a zero marker)**

| docs/wiki/schema.md | risolto | solo `schema.md` nel tree (il doc stesso dichiara SCHEMA.md duplicato) |

**Esito verifica**

- `PHILOSOPHY.md` (1311 righe, doc diverso e più ricco di `philosophy.md`) **mantenuto**:


<a id="group-column-type-enum-getlabel-fix-story-ae98a0c6d7"></a>

## Fix UiGroupColumnTypeEnum fixture for UI tests (add getLabel() method)

Fonte `bmad/stories/group-column-type-enum-getlabel-fix.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
id: 2.0-group-column-type-enum-getlabel-fix
title: Fix UiGroupColumnTypeEnum fixture for UI tests (add getLabel() method)
module: UI
type: bugfix
priority: high
status: in_progress
created: 2026-10-15
updated: 2026-10-15
owner: kilo
tags: [ui, tests, enum, getLabel, phpstan]
qmd: "story: fix UiGroupColumnTypeEnum fixture for UI tests"
~~~

</details>

## Context

The UI tests for GroupColumn rely on a fixture enum `UiGroupColumnTypeEnum` located in `Modules\UI\Tests\Fixtures`. The fixture was missing a proper `getLabel()` method that returns a human-readable label instead of the raw enum value.

## Errors to Fix

- The fixture `UiGroupColumnTypeEnum` defined a case `Dip = 'Dip'` with `getLabel()` returning `$this->value` ('Dip'), but the test expected the label `'Dipendente'`.
- This mismatch caused the test to fail when verifying that the enum label is correctly rendered in the UI.

## Acceptance Criteria

- [ ] Fixture `UiGroupColumnTypeEnum` exists in `laravel/Modules/UI/tests/Fixtures/UiGroupColumnTypeEnum.php`.
- [ ] The enum has a `getLabel()` method that returns `'Dipendente'` for the `Dip` case.
- [ ] All related UI tests pass, including the test that checks the label rendering.
- [ ] PHPStan analysis on the UI module passes with 0 errors.
- [ ] Documentation is updated in `Modules/UI/docs/` (if applicable).

## Implementation Notes

- Updated the fixture enum to map the `Dip` case to the translated label `'Dipendente'`.
- The real enum in `laravel/Modules/UI/app/Enums/UiGroupColumnTypeEnum.php` already had a correct `getLabel()` method for its cases (TEXT, NUMBER, BOOLEAN, DATE) and remains unchanged.
- No changes were needed in the production enum; only the test fixture was corrected.

## Definition of Done

- [x] Fixture file `UiGroupColumnTypeEnum.php` exists in `laravel/Modules/UI/tests/Fixtures/` with correct `getLabel()` method.
- [x] The test `Modules/UI/tests/Feature/GroupColumnTest.php` passes.
- [x] PHPStan analysis on `Modules/UI` module passes with 0 errors.
- [x] Story file created in `laravel/Modules/UI/docs/bmad/stories/` with proper metadata.
- [x] All verification steps completed.

## Related Items

- Fixture file: `Modules/UI/tests/Fixtures/UiGroupColumnTypeEnum.php`
- Test file: `laravel/Modules/UI/tests/Feature/GroupColumnTest.php`
- Real enum: `laravel/Modules/UI/app/Enums/UiGroupColumnTypeEnum.php`


<a id="module-bmad-audit-story-8ee01854da"></a>

## UI: baseline BMAD e analisi completa

Fonte `bmad/stories/module-bmad-audit.story.md` · stato ready-for-dev

<details><summary>Metadati della fonte</summary>

~~~yaml
id: UI/module-bmad-audit-20260928
title: "UI: baseline BMAD e analisi completa"
status: ready-for-dev
module: UI
epic: module-governance
priority: P1
created: 2026-09-28
references:
  - ../architecture/module-boundary.md
  - ../brainstorming/module-opportunities.md
  - ../epics/module-roadmap.md
type: story
updated: 2026-10-07
tags: [docs, ui, bmad]
qmd: "story   ui: baseline bmad ui"
~~~

</details>

Testo uguale o quasi a [UI — baseline BMAD e analisi completa](raccolta-storie-e-requisiti-parte-a.md#0037-module-bmad-audit-2-story-2b3ba26235). Originale: `git show f6c6bfbc93:laravel/Modules/UI/docs/wiki/reference/raccolta-storie-e-requisiti.md`.


<a id="schema-org-reusable-components-story-fd8a742679"></a>

## Story: componenti riutilizzabili schema.org

Fonte `bmad/stories/schema-org-reusable-components.story.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Story: componenti riutilizzabili schema.org"
type: story
status: active
bmad_status: active
scope: ui-docs
updated: 2026-10-23
tags: [docs, ui, bmad]
qmd: "story: componenti riutilizzabili schema.org ui"
~~~

</details>

Testo uguale o quasi a [Story: componenti riutilizzabili schema.org](#0033-schema-org-reusable-components-story-7c9ad7e661). Originale: `git show f6c6bfbc93:laravel/Modules/UI/docs/wiki/reference/raccolta-storie-e-requisiti.md`.


<a id="setting-page-campi-reali-story-47a083e70a"></a>

## SettingPage di UI con campo reale

Fonte `bmad/stories/setting-page-campi-reali.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: SettingPage di UI con campo reale
status: done
module: UI
type: story
created: 2026-11-04
related:
  - ../../../../Xot/docs/bmad/stories/setting-page-campi-reali.story.md
  - ./setting-page.story.md
~~~

</details>

# SettingPage di UI con campo reale

## Fase BMAD

Build. Contratto e matrice: story madre in Xot. Supera [setting-page](#setting-page-story-cf24d2eade) ("pagina senza campi").

## Campo esposto

| Campo | Default | Lettore | Decisione |
|-------|---------|---------|-----------|
| `dark_mode_switcher_enabled` | `true` | `app/Filament/Widgets/DarkModeSwitcherWidget.php` `canView()` (e, per questa via, `app/View/Components/DarkModeSwitcher.php`, che chiama `canView()`) | esposto. Era `config('ui.dark_mode_switcher.enabled', true)`; `ui.dark_mode_switcher.enabled` diventa `dark_mode_switcher_enabled` (nessun file tenant definiva la chiave) |

Altro configurabile nel modulo: niente. L'unico altro `config('ui.…')` e' `config('ui.name')` in
`resources/views/index.blade.php` (il nome del modulo, non un'impostazione) e il resto sono `config('app.*')` e
`config('metatag.*')`, che appartengono ad altri moduli. La durata del cookie `dark_mode` (30 giorni) e' scritta nel
widget e non passa da config: non e' un'impostazione esistente, resta fuori.

## Campi di Codex sostituiti

Il working tree conteneva `dark_mode` (default `false`) e `compact_navigation` (default `false`), aggiunti senza lettore:
`grep` su Modules, Themes e resources non trova nessun punto che legga `compact_navigation`, e `dark_mode` e' solo il
nome del cookie del widget, non una chiave di config. Inoltre il default reale del selettore e' `true`, non `false`.
Rimossi entrambi, sostituiti da `dark_mode_switcher_enabled`.

## Lettori cambiati

- `app/Filament/Widgets/DarkModeSwitcherWidget.php`: `canView()` legge `UIConfigData::make()->dark_mode_switcher_enabled`
  (prima `config()`, che con `config:cache` non vedrebbe un valore salvato).

## Test e gate

- `tests/Unit/Datas/UIConfigDataTest.php` (esteso, 8 test, 2 gia' esistenti): default `true`, override del tenant, file
  mancante, `DarkModeSwitcherWidget::canView()` segue il valore salvato, chiavi dello schema uguali alle proprieta' della
  Data, etichette `it` e `en`. Rosso prima (5 su 8), verde dopo.
- `tests/Support/FakeTenantUiConfig.php` (nuovo): seam di test. Il contenitore risolve `GetTenantConfigArrayAction`,
  quindi si sostituisce l'istanza e `UIConfigData::make()` legge un file finto.
- `UiGapCloser100Test` (usa il widget): 13 test verdi.
- PHPStan livello max: 0 errori sui file toccati. Pint: pulito.


<a id="setting-page-story-cf24d2eade"></a>

## SettingPage di UI, pagina impostazioni senza campi

Fonte `bmad/stories/setting-page.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: SettingPage di UI, pagina impostazioni senza campi
qmd: "UI SettingPage configurazione tenant BaseSettingPage Filament"
status: superseded
module: UI (owner)
created: 2026-11-04
related:
  - ../../../Xot/docs/bmad/stories/setting-page-tutti-i-moduli.story.md
~~~

</details>

# SettingPage di UI

## Fase BMAD

Build. Decisione dell'utente (2026-11-04): la pagina Impostazioni va in tutti i moduli. Storia
di decisione in Xot: `Modules/Xot/docs/bmad/stories/setting-page-tutti-i-moduli.story.md`.

> Superata da [setting-page-campi-reali](#setting-page-campi-reali-story-47a083e70a): la pagina ora ha un campo con lettore.

## Intento

Il super-admin trova la voce Impostazioni in `UI`, su `/ui/admin/setting`. Il form e' vuoto:
il modulo non ha ancora valori da cambiare senza deploy.

## File

- `app/Datas/UIConfigData.php`: Data di configurazione, senza proprieta', legge `config/{tenant}/ui.php`.
- `app/Filament/Pages/SettingPage.php`: estende `BaseSettingPage`, `getFormSchema()` vuoto.
- `lang/it/setting.php`, `lang/en/setting.php`: navigazione, titolo, azioni.
- `tests/Unit/Datas/UIConfigDataTest.php`: convenzione nome e file tenant.

## Verifica

- Test: vedi il riepilogo di Xot (`setting-page-tutti-i-moduli.story.md`).


<a id="story-ui-table-layout-enum-translations-da3676cda3"></a>

## UI: Allineare le traduzioni italiane di TableLayoutEnum

Fonte `bmad/stories/story-ui-table-layout-enum-translations.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
id: story-ui-table-layout-enum-translations
slug: ui-table-layout-enum-translations
title: "UI: Allineare le traduzioni italiane di TableLayoutEnum"
description: "Mantiene le voci enum sotto values, come richiesto da EnumTrait, e impedisce che Filament interpreti la chiave di traduzione come nome SVG."
document_type: story
category: quality
status: in_progress
version: 1.0.0
language: it-IT
project: FixCity Fila5
created_at: '2026-09-27'
updated_at: '2026-09-27'
author: Codex
priority: Must
issues:
  - "https://github.com/laraxot/base_fixcity_fila5/issues/383"
discussions:
  - "https://github.com/laraxot/base_fixcity_fila5/discussions/392"
related:
  - ../../stories/5.8.merge-conflict-markers-cleanup.story.md
  - ../../../../Xot/app/Traits/EnumTrait.php
  - ../../../lang/it/table_layout_enum.php
  - ../../../tests/Unit/Enums/TableLayoutEnumTest.php
type: note
updated: 2026-10-23
tags: [docs, ui, bmad]
qmd: "problema ui"
~~~

</details>

# Problema

`EnumTrait::getIcon()` e `getLabel()` leggono `values.{case}.{property}`. Il catalogo
italiano aveva invece `list` e `grid` al livello radice. La traduzione restituiva la
chiave `fix:ui::table_layout_enum.values.grid.icon` al posto del nome Heroicon; le
tabelle Filament fallivano con `SvgNotFound` durante il rendering.

## Criteri di accettazione

- [x] Le opzioni italiane `list` e `grid` sono annidate sotto `values`.
- [x] Il test enum verifica label e nomi icona per entrambi i casi in italiano.
- [x] La suite Feature Filament Fixcity passa senza `SvgNotFound` (66 test / 277 asserzioni).
- [ ] PHPStan, Pint e quality gate wiki sono verdi sullo stato finale.

## Implementazione e prova

Corretto `Modules/UI/lang/it/table_layout_enum.php` secondo il contratto di
`EnumTrait` e aggiunta la regressione a `Modules/UI/tests/Unit/Enums/TableLayoutEnumTest.php`.
La suite Feature Filament eseguita con SQLite isolato passa: 66 test / 277 asserzioni.
Il precedente run completo Fixcity aveva errori SVG nelle pagine resource; la verifica
mirata conferma il rendering delle pagine Filament dopo la correzione.

## Rischio residuo

Resta necessario ripetere la suite completa e distinguere i fallimenti non correlati
all'enum. Le chiavi inglesi sono già annidate sotto `values`; la regressione era nel
catalogo italiano.


<a id="ui-guest-header-ux-layout-pubblico-story-438cf464f5"></a>

## UI guest header e layout pubblico

Fonte `bmad/stories/ui-guest-header-ux-layout-pubblico.story.md` · stato superseded

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "UI guest header e layout pubblico"
type: story
module: UI
track: ux/guest-auth
status: superseded
superseded_by: ui-guest-header-ux.story.md
~~~

</details>

Testo uguale o quasi a [UI guest header e layout pubblico](../argomenti/storie-concluse.md#0041-ui-guest-header-ux-c42369bce4). Originale: `git show f6c6bfbc93:laravel/Modules/UI/docs/wiki/reference/raccolta-storie-e-requisiti.md`.


<a id="ui-guest-header-ux-story-c6d5761e3a"></a>

## UI guest header e layout pubblico

Fonte `bmad/stories/ui-guest-header-ux.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "UI guest header e layout pubblico"
type: story
module: UI
status: done
track: ux/guest-auth
updated: 2026-10-07
tags: [docs, ui, bmad]
qmd: "ui guest header ux 2026 10 06.story ui"
~~~

</details>

Testo uguale o quasi a [UI guest header e layout pubblico](../argomenti/storie-concluse.md#0041-ui-guest-header-ux-c42369bce4). Originale: `git show f6c6bfbc93:laravel/Modules/UI/docs/wiki/reference/raccolta-storie-e-requisiti.md`.


<a id="bmad-brainstorming-e796c49dcf"></a>

## BMAD Brainstorming: UI

Fonte `bmad-brainstorming.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "BMAD Brainstorming: UI"
type: bmad-brainstorming
status: synthesized
module: UI
track: quick-flow
created: 2026-10-16
updated: 2026-10-16
tags: [bmad, brainstorming, scamper, starbursting, second-brain, ui]
qmd: "bmad brainstorming ui perche insight rischi"
related:
  - ./bmad/brainstorming.md
  - ./bmad/bmad-dossier.md
  - ./bmad-planning.md
  - ./bmad/filament-blueprint.md
~~~

</details>

# Domanda guida

Quali primitive UI devono essere shared e quali restano del tema per non creare un mega-design-system morto?

## 5 Whys (sintesi)

1. L'utente sente frizione o opacita sul valore di **UI**.
2. La frizione nasce da confini poco chiari tra owner e consumer.
3. I confini si offuscano quando UI, persistenza e policy vivono nello stesso file "comodo".
4. Senza contratto, ogni fix locale crea una seconda verita.
5. Serve planning BMAD + blueprint Filament + docs owner come unica memoria operativa.

## Starbursting

- **Chi:** theme author, module developer
- **Cosa:** Fornire un vocabolario UI accessibile condiviso invece di fork per-modulo.
- **Quando:** a ogni incremento che tocca questo owner; decisioni in decision-log.
- **Dove:** `laravel/Modules/UI/docs/` (+ `docs/bmad/`).
- **Perché:** parallelismo sicuro, DRY, auditabilita, nessun `bmad-output/`.
- **Come:** track `quick-flow` -> planning -> (architecture/UX se serve) -> stories ready-for-dev.

## SCAMPER

| Leva | Idea | Impatto | Fattibilita |
|---|---|---:|---:|
| Substitute | Servizi ad-hoc -> Actions + XotBase Filament in UI | H | H |
| Combine | Planning BMAD + second brain docs owner + blueprint Filament | H | H |
| Adapt | Pattern Fixcity (policy, ledger, tenant) dove il modulo tocca dati civici | H | M |
| Modify | Ridurre superficie API pubblica ai contratti consumer | H | M |
| Eliminate | Duplicazioni di verita (second store, Livewire legacy, Controllers) | H | H |
| Reverse | Progettare dai failure mode privacy/authz prima delle feature | H | H |

## Reverse brainstorming: come romperlo

- Copiare planning Ticket in questo owner (gia successo: stub da correggere).
- Mettere business rules nel tema o Controllers.
- Inventare store paralleli (es. timeline duplicata).
- Estendere Filament core invece di `XotBase*`.
- Scrivere docs in `bmad-output/`.

## Insight selezionati

1. Lo scopo di **UI** e: Fornire un vocabolario UI accessibile condiviso invece di fork per-modulo.
2. Tutto cio che e in **Out** va linkato all'owner vero, non reimplementato.
3. Filament e chrome/admin o widget FO montato: non e il dominio.
4. Il second brain vive accanto al codice owner; QMD trova, non possiede.

## Prossimo step BMAD

Vedi [bmad-planning.md](./bmad-planning.md): eseguire la Wave 1 e aggiornare il decision-log owner.


<a id="bmad-remaining-work-1595bb0913"></a>

## UI Module: BMAD Stories & Remaining Work

Fonte `bmad-remaining-work.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "UI Module: BMAD Stories & Remaining Work"
type: concept
sources: ["../../AGENTS.md"]
confidence: medium
created: 2026-10-26
updated: 2026-10-26
tags: [bmad, ui, module, stories, remaining-work]
related:
  - ../../docs/second-brain/project/bmad-architecture.md
status: draft
qmd: "ui module   bmad stories & remaining work ui"
~~~

</details>

# UI Module: BMAD Stories & Remaining Work

## Module Overview
The UI module provides shared UI components, design patterns, and interface utilities.

## Remaining Work
1. PHPStan Zero Verification ✅
2. Component Library: Verify shared component architecture
3. Design System Integration: Verify design-comuni alignment
4. Module Documentation 📋
5. BMAD Stories 📋

## Next Actions
- Create module-specific story files
- Verify contracts pass PHPStan level 10
- Add gate files


<a id="completion-backlog-ccc3d56ca6"></a>

## UI: completion backlog

Fonte `completion-backlog.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "UI: completion backlog"
type: note
status: draft
updated: 2026-10-26
tags: [docs, ui]
qmd: "ui   completion backlog ui"
~~~

</details>

# UI: completion backlog

Status: partial and evidence-driven. This file is the canonical owner-local list for future work.

## Scope

This owner covers shared UI primitives, accessibility contracts, design tokens and cross-theme reuse.

## Remaining work

- [ ] Inventory public, admin, queued and integration entry points; link each to a caller and test.
- [ ] Verify source purpose and domain invariant before editing any diagnostic or duplication.
- [ ] Audit authorization, privacy, nullable relations, localization and failure paths.
- [ ] Run focused syntax/PHPStan/tests from the documented Laravel root; mark bootstrap failures UNVERIFIED.
- [ ] Review Filament resources against XotBase and shared components against the data-driven reuse rule.
- [ ] Consolidate contradictory status documents by linking them here; do not delete historical evidence.
- [ ] Add or update a BMAD story in plans/stories and record durable decisions in this docs directory.

## Quality gates

- PHPStan uses laravel/phpstan.neon and mixed is last resort only at a real trust boundary.
- New business logic uses Queueable Actions/models/Data/events; no new Service or Controller without an ADR.
- Tests and fixtures are scoped to an isolated environment and never use destructive production commands.
- Any front-office change is checked at 375px, 768px and 1440px where applicable.
- After code changes run graphify update .; after durable findings update Second Brain/Hindsight.

## Evidence ledger

| Area | State | Evidence to add |
|---|---|---|
| Runtime behavior | unknown | focused command and output |
| Tests | partial | test path, bootstrap and result |
| PHPStan | verified at project gate | current command output |
| Security/privacy | partial | policy/allow-list and negative test |
| Localization | partial | locale matrix and missing-key audit |
| Documentation | partial | this file and linked decision/story |

## Open questions

- Which behavior is contractual for users and which is legacy compatibility?
- Which connection, filesystem disk or external provider is authoritative?
- Which failure must be retried, surfaced, redacted or skipped?

## Handoff

Work is ready for implementation only when the relevant story has explicit Acceptance Criteria, Testing strategy and Owned File/Module Scope.


<a id="bottlenecks-0b945821e2"></a>

## bottlenecks

Fonte `development/roadmap/bottlenecks.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "bottlenecks"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "bottlenecks"
issues: []
discussions: []
status: draft
~~~

</details>

# Colli di Bottiglia - Modulo UI

## 1. Performance Componenti [85%]

### Problema
- Re-rendering non necessario dei componenti
- Bundle size eccessivo
- Caricamento lento dei componenti dinamici

### Soluzione Step-by-Step
1. **Ottimizzare Re-rendering [Q2 2024]**
   ```php
   class DynamicComponent extends Component
   {
       #[Computed]
       public function data(): array
       {
           return cache()->remember(
               "component_data_{$this->id}",
               3600,
               fn() => $this->expensiveComputation()
           );
       }
   }
   ```

2. **Code Splitting [Q2 2024]**
   ```js
   // Prima
   import { AllComponents } from './components';

   // Dopo
   const DynamicComponent = () => import('./components/DynamicComponent');
   ```

3. **Lazy Loading [Q2 2024]**
   ```php
   <div wire:init="loadData">
       @if($isLoaded)
           <x-dynamic-content :data="$data" />
       @else
           <x-loading-skeleton />
       @endif
   </div>
   ```

## 2. Accessibilità [60%]

### Problema
- ARIA labels mancanti
- Navigazione da tastiera non ottimale
- Contrasto colori insufficiente

### Soluzione Step-by-Step
1. **ARIA Implementation [Q2 2024]**
   ```php
   class AccessibleButton extends Component
   {
       public function render()
       {
           return view('ui::components.button', [
               'attributes' => $this->attributes->merge([
                   'role' => 'button',
                   'aria-label' => $this->getAccessibleLabel(),
                   'aria-pressed' => $this->isPressed ? 'true' : 'false',
               ])
           ]);
       }
   }
   ```

2. **Keyboard Navigation [Q3 2024]**
   ```js
   document.addEventListener('keydown', (e) => {
       if (e.key === 'Tab') {
           document.body.classList.add('keyboard-navigation');
       }
   });
   ```

3. **Color System [Q3 2024]**
   ```scss
   // _variables.scss
   $color-contrast-ratio: 4.5;

   @function check-contrast($color) {
       @return if(contrast($color, $background) >= $color-contrast-ratio,
           $color,
           adjust-color($color, $lightness: 10%));
   }
   ```

## 3. Bundle Size [65%]

### Problema
- JS/CSS bundle troppo grande
- Dipendenze non ottimizzate
- Assets non compressi

### Soluzione Step-by-Step
1. **Tree Shaking [Q2 2024]**
   ```js
   // webpack.mix.js
   mix.js('resources/js/app.js', 'public/js')
      .vue({ version: 3 })
      .postCss('resources/css/app.css', 'public/css', [
          require('postcss-import'),
          require('tailwindcss'),
      ])
      .webpackConfig({
          optimization: {
              usedExports: true,
              sideEffects: true
          }
      });
   ```

2. **Asset Optimization [Q2 2024]**
   ```php
   // config/ui.php
   return [
       'assets' => [
           'minify' => true,
           'combine' => true,
           'version' => true,
           'cache_time' => 3600
       ]
   ];
   ```

3. **Dynamic Imports [Q3 2024]**
   ```js
   // Prima
   import { Chart } from 'chart.js';

   // Dopo
   const Chart = () => import('chart.js').then(m => m.Chart);
   ```

## 4. Testing Coverage [65%]

### Problema
- Test visivi mancanti
- Test di accessibilità insufficienti
- Test di performance non automatizzati

### Soluzione Step-by-Step
1. **Visual Testing [Q2 2024]**
   ```php
   class ButtonTest extends TestCase
   {
       public function test_button_renders_correctly()
       {
           $this->browse(function (Browser $browser) {
               $browser->visit('/ui-test')
                      ->assertVisible('@primary-button')
                      ->assertScreenshot('@primary-button', 'button-primary');
           });
       }
   }
   ```

2. **Accessibility Testing [Q3 2024]**
   ```php
   class AccessibilityTest extends TestCase
   {
       public function test_component_meets_wcag()
       {
           $this->browse(function (Browser $browser) {
               $browser->visit('/ui-test')
                      ->assertAccessible('@component');
           });
       }
   }
   ```

3. **Performance Testing [Q3 2024]**
   ```php
   class PerformanceTest extends TestCase
   {
       public function test_component_performance()
       {
           $metrics = $this->measurePerformance(function() {
               $component = new DynamicComponent();
               $component->render();
           });

           $this->assertLessThan(100, $metrics['renderTime']);
       }
   }
   ```

## Metriche di Successo

### Performance
- First Paint: <1s
- Time to Interactive: <2s
- Bundle Size: <200KB
- Memory Usage: <10MB

### Accessibilità
- WCAG 2.1 AA Compliance
- Keyboard Navigation: 100%
- Screen Reader Support: 100%

### Testing
- Visual Coverage: >90%
- A11y Coverage: >95%
- Performance Benchmarks: Pass

## Note
- Priorità a performance e accessibilità
- Monitoraggio continuo bundle size
- Automazione test visivi
- Documentazione aggiornata
## Collegamenti tra versioni di bottlenecks.md
* [bottlenecks.md](../../../gdpr/docs/performance/bottlenecks.md)
* [bottlenecks.md](../../../xot/docs/bottlenecks.md)
* [bottlenecks.md](../../../xot/docs/performance/bottlenecks.md)
* [bottlenecks.md](../../../xot/docs/roadmap/bottlenecks.md)
* [bottlenecks.md](../../../user/docs/roadmap/bottlenecks.md)
* [bottlenecks.md](../../../ui/docs/roadmap/bottlenecks.md)
* [bottlenecks.md](../../../lang/docs/performance/bottlenecks.md)
* [bottlenecks.md](../../../job/docs/performance/bottlenecks.md)
* [bottlenecks.md](../../../media/docs/performance/bottlenecks.md)
* [bottlenecks.md](../../../patient/docs/roadmap/bottlenecks.md)


<a id="component-system-3997c8517a"></a>

## component system

Fonte `development/roadmap/component-system.md`

Testo uguale o quasi a [component system](#component-system-445982c6b0). Originale: `git show f6c6bfbc93:laravel/Modules/UI/docs/wiki/reference/raccolta-storie-e-requisiti.md`.


<a id="form-component-d003cd3cf4"></a>

## form component

Fonte `development/roadmap/form-component.md`

Testo uguale o quasi a [form component](#form-component-f3a1891d4a). Originale: `git show f6c6bfbc93:laravel/Modules/UI/docs/wiki/reference/raccolta-storie-e-requisiti.md`.


<a id="form-components-72d55ab365"></a>

## form components

Fonte `development/roadmap/form-components.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "form components"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "form components"
issues: []
discussions: []
status: draft
~~~

</details>

# Form Components - 95% Completato

## Descrizione
I componenti form forniscono un'interfaccia standardizzata per la creazione e gestione di form nel sistema.

## Componenti

### Input Components [100%]
- [✓] Text Input
- [✓] Number Input
- [✓] Email Input
- [✓] Password Input
- [✓] Textarea
- [✓] Rich Text Editor

### Select Components [95%]
- [✓] Single Select
- [✓] Multi Select
- [✓] Searchable Select
- [✓] Ajax Select
- [-] Tree Select [90%]

### Date & Time [90%]
- [✓] Date Picker
- [✓] Time Picker
- [✓] DateTime Picker
- [-] Range Picker [80%]

### File Upload [95%]
- [✓] Single File
- [✓] Multi File
- [✓] Image Upload
- [✓] Drag & Drop
- [-] Progress Bar [85%]

## Passi Completati

### 1. Core Components
- [✓] Base Component Class
- [✓] Form Layout System
- [✓] Validation Integration
- [✓] Error Handling

### 2. Styling
- [✓] Base Styles
- [✓] Theme Support
- [✓] Dark Mode
- [✓] Responsive Design

### 3. Interactivity
- [✓] Real-time Validation
- [✓] Dynamic Forms
- [✓] Conditional Logic
- [-] Form Wizard [80%]

### 4. Accessibilità
- [✓] ARIA Labels
- [✓] Keyboard Navigation
- [✓] Screen Reader Support
- [-] High Contrast [85%]

## Prossimi Passi

### Q2 2024
1. Completare Tree Select [90% → 100%]
2. Migliorare Range Picker [80% → 100%]
3. Ottimizzare Progress Bar [85% → 100%]

### Q3 2024
1. Implementare Form Wizard [80% → 100%]
2. Migliorare accessibilità [90% → 100%]
3. Aggiungere nuovi componenti

## Metriche

### Performance
- First Paint: <100ms
- Time to Interactive: <200ms
- Bundle Size: <50KB
- Memory Usage: <2MB

### Qualità
- Test Coverage: 95%
- Accessibility Score: 98%
- Browser Support: 100%
- Documentation: 95%

## Note
- Mantenere compatibilità browser
- Focus su accessibilità
- Ottimizzare performance
- Aggiornare documentazione
## Collegamenti tra versioni di form-components.md
* [form-components.md](../../../ui/docs/form-components.md)
* [form-components.md](../../../ui/docs/roadmap/form-components.md)


<a id="theme-system-dd8dfef7ab"></a>

## theme system

Fonte `development/roadmap/theme-system.md`

Testo uguale o quasi a [theme system](#theme-system-6de9b1da58). Originale: `git show f6c6bfbc93:laravel/Modules/UI/docs/wiki/reference/raccolta-storie-e-requisiti.md`.


<a id="roadmap-9733d1b51b"></a>

## roadmap

Fonte `development/roadmap.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "roadmap"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "roadmap"
issues: []
discussions: []
status: draft
~~~

</details>

### Versione HEAD

# Roadmap Modulo UI

## Funzionalità Future

### Componenti Base
1. **Core Components**
   - Component system
   - State management
   - Event system

2. **Layout System**
   - Grid system
   - Responsive design
   - Theme system

3. **Form System**
   - Form builder
   - Validation
   - Error handling

### Filament Integration
1. **Resource Management**
   - CRUD components
   - Bulk operations
   - Search/Filter

2. **Form Builder**
   - Custom fields
   - Validation rules
   - Custom widgets

3. **UI Components**
   - Data tables
   - Charts
   - Maps

### Livewire + Volt
1. **Component System**
   - Real-time updates
   - State management
   - Event handling

2. **Form Handling**
   - Validation
   - Error handling
   - Success feedback

3. **UI Updates**
   - Partial updates
   - Animations
   - Transitions

## Miglioramenti Pianificati

### Performance
1. **Asset Management**
   - JS/CSS minification
   - CDN integration
   - Version control

2. **Component Loading**
   - Lazy loading
   - Code splitting
   - Dynamic imports

3. **State Management**
   - State caching
   - State persistence
   - State sync

### Developer Experience
1. **Development Tools**
   - Component generator
   - Theme builder
   - Style guide

2. **IDE Support**
   - Code completion
   - Type hints
   - Documentation

3. **CLI Tools**
   - Component commands
   - Theme commands
   - Build commands

### Integration
1. **Third Party**
   - UI libraries
   - Icon sets
   - Animation libraries

2. **Module System**
   - Module discovery
   - Dependency management
   - Version control

3. **Deployment**
   - CI/CD integration
   - Environment management
   - Configuration

## Timeline

### Q1 2024
- Component system
- Layout system
- Form system

### Q2 2024
- Resource management
- Form builder
- UI components

### Q3 2024
- Development tools
- IDE support
- CLI tools

### Q4 2024
- Third party integration
- Module system
- Deployment tools

## Contribuire

### Come Contribuire
1. Fork repository
2. Crea branch feature
3. Commit changes
4. Push branch
5. Crea Pull Request

### Standard di Codice
- PSR-12 compliance
- PHPDoc comments
- Unit tests
- Integration tests

### Processo di Review
1. Code review
2. Test automation
3. Documentation
4. Merge approval

## Riferimenti

### Documentazione
- [Laravel Blade](https://laravel.com/docs/12.x/blade)
- [Filament Documentation](https://filamentphp.com/docs)
- [Livewire Documentation](https://livewire.laravel.com/docs)

### Collegamenti Interni
- [Bottlenecks](bottlenecks.md)
- [Best Practices](best-practices.md)
- [Testing](testing.md)

### Versione HEAD

### Versione Incoming

- [Documentazione Componenti](./components.md) - Guida ai componenti UI
- [Guida Theming](./theming.md) - Sistema di temi
- [Best Practices UI](./best-practices.md) - Linee guida per lo sviluppo UI

## Note
- Priorità alta: Performance e Accessibilità
- Focus su riusabilità componenti
- Mantenere coerenza design system

## Collegamenti
- [Documentazione UI](./readme.md)
- [Guida Sviluppo](./development.md)
- [Best Practices](./best-practices.md)
- [Architettura](./architecture.md)

## Collegamenti tra versioni di roadmap.md
* [roadmap.md](bashscripts/docs/roadmap.md)
* [roadmap.md](docs/roadmap.md)
* [roadmap.md](../../../gdpr/docs/roadmap.md)
* [roadmap.md](../../../notify/docs/roadmap.md)
* [roadmap.md](../../../xot/docs/roadmap.md)
* [roadmap.md](../../../dental/docs/roadmap.md)
* [roadmap.md](../../../user/docs/roadmap.md)
* [roadmap.md](../../../ui/docs/roadmap.md)
* [roadmap.md](../../../lang/docs/roadmap.md)
* [roadmap.md](../../../job/docs/roadmap.md)
* [roadmap.md](../../../media/docs/roadmap.md)
* [roadmap.md](../../../tenant/docs/roadmap.md)
* [roadmap.md](../../../activity/docs/roadmap.md)
* [roadmap.md](../../../patient/docs/roadmap.md)
* [roadmap.md](../../../cms/docs/roadmap.md)
* [roadmap.md](../../../../themes/one/docs/roadmap.md)

---
### Versione Incoming

# UI Module Roadmap

## Module Progress Overview
Overall Module Completion: 60%
- Core Features: 75% complete
- High Priority Features: 70% complete
- Medium Priority Features: 50% complete
- Low Priority Features: 30% complete
- Technical Debt: 60% complete

## Technical Metrics Overview

### Code Quality
* Maintainability Index: 85/100
* Cyclomatic Complexity: Avg 2.5
* Technical Debt Ratio: 15%
* PHPStan Level: 5 (target: Level 7)
* Code Duplication: 5%
* Clean Code Score: 85/100
* Type Safety: 80%

### Performance
* Average Response Time: 200ms
* 95th Percentile Response: 400ms
* Database Query Time: 150ms
* Cache Hit Rate: 85%
* Memory Peak Usage: 75MB
* CPU Utilization: 40%

### Security
* OWASP Compliance: 95%
* Security Scan Issues: 0 Critical, 3 Medium
* Authentication Coverage: 100%
* Authorization Coverage: 95%
* Input Validation: 98%
* XSS Protection: 100%

### Testing
* Overall Test Coverage: 75%
* Unit Test Pass Rate: 100%
* Integration Test Pass Rate: 95%
* E2E Test Pass Rate: 90%
* Security Test Coverage: 85%
* Performance Test Coverage: 70%

## Current Sprint Focus
1. PHPStan Level 7 Compliance
   - Fix return type declarations
   - Add missing parameter types
   - Complete property annotations
   - Priority: High

2. Code Quality Improvements
   - Implement missing tests
   - Reduce code duplication
   - Priority: High

3. Documentation
   - Complete API documentation
   - Update integration guides
   - Priority: Medium

## Technical Debt
1. Code Quality
   - Complete PHPStan fixes
   - Improve test coverage
   - Priority: High

2. Documentation
   - API documentation
   - Integration guides
   - Priority: Medium

3. Performance
   - Query optimization
   - Cache implementation
   - Priority: High

# 🗺️ UI Module Roadmap

## 📊 Progress Overview

| Category | Progress |
|----------|----------|
| Core Components | 75% |
| Theming System | 85% |
| Documentation | 60% |
| PHPStan Levels | 55% |
| Test Coverage | 65% |
| Accessibility | 70% |

## 🎯 Tasks & Progress

### Component System Enhancement [75%]
- [x] Base Components [docs/roadmap/components_base.md]
- [x] Form Components [docs/roadmap/form_components.md]
- [ ] Data Display Components [docs/roadmap/data_display.md]
- [ ] Navigation Components [docs/roadmap/navigation.md]
- [x] Layout Components [docs/roadmap/layout.md]

### Theme System [85%]
- [x] Theme Contract [docs/roadmap/theme_contract.md]
- [x] Theme Inheritance [docs/roadmap/theme_inheritance.md]
- [x] CSS Framework Integration [docs/roadmap/css_integration.md]
- [ ] Dynamic Theme Switching [docs/roadmap/theme_switching.md]
- [x] Custom Variables [docs/roadmap/theme_variables.md]

### Accessibility Implementation [70%]
- [x] ARIA Labels [docs/roadmap/aria_labels.md]
- [x] Keyboard Navigation [docs/roadmap/keyboard_nav.md]
- [ ] Screen Reader Support [docs/roadmap/screen_readers.md]
- [ ] Color Contrast [docs/roadmap/color_contrast.md]
- [x] Focus Management [docs/roadmap/focus_management.md]

### Performance Optimization [80%]
- [x] Asset Bundling [docs/roadmap/asset_bundling.md]
- [x] Lazy Loading [docs/roadmap/lazy_loading.md]
- [x] CSS Optimization [docs/roadmap/css_opt.md]
- [ ] JavaScript Optimization [docs/roadmap/js_opt.md]
- [x] Image Optimization [docs/roadmap/image_opt.md]

### Documentation Enhancement [60%]
- [x] Component API [docs/roadmap/component_api.md]
- [x] Theme Guide [docs/roadmap/theme_guide.md]
- [ ] Storybook Integration [docs/roadmap/storybook.md]
- [ ] Visual Regression Tests [docs/roadmap/visual_tests.md]
- [x] Usage Examples [docs/roadmap/examples.md]

### Testing Framework [65%]
- [x] Component Tests [docs/roadmap/component_tests.md]
- [x] Theme Tests [docs/roadmap/theme_tests.md]
- [ ] E2E Tests [docs/roadmap/e2e_tests.md]
- [ ] Accessibility Tests [docs/roadmap/a11y_tests.md]
- [x] Performance Tests [docs/roadmap/perf_tests.md]

### Mobile Responsiveness [90%]
- [x] Breakpoint System [docs/roadmap/breakpoints.md]
- [x] Mobile First Design [docs/roadmap/mobile_first.md]
- [x] Touch Interactions [docs/roadmap/touch.md]
- [ ] PWA Support [docs/roadmap/pwa.md]
- [x] Responsive Images [docs/roadmap/responsive_images.md]

## 🔄 Daily Tasks

### Week 1 - Component System
1. ✅ Audit existing components
2. ✅ Standardize component APIs
3. 🏗️ Implement missing components
4. 📝 Document component usage
5. 🧪 Add component tests

### Week 2 - Accessibility
1. ✅ ARIA implementation
2. ✅ Keyboard navigation
3. 🏗️ Screen reader optimization
4. 📝 Accessibility documentation
5. 🧪 A11y testing suite

[More details in docs/roadmap/weekly/week2.md]

---


<a id="overflow-history-551bb2d4b6"></a>

## Overflow history (ceiling 100)

Fonte `digests/overflow-history.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
created: 2026-11-30
updated: 2026-12-16
title: "Overflow history (ceiling 100)"
type: digest
status: active
qmd: "digest ceiling 100 overflow-history"
~~~

</details>

# Overflow history (ceiling 100)

Overflow force-cap: 211 file oltre target 100.

### `_integration/archive/flip_cards.md` — flip_cards


See canonical documentation: ../../../../../Themes/docs/shared-components/.gitkeep-Modules

### `algolia-docsearch-1.md` — Algolia DocSearch {#algolia-docsearch}


# Algolia DocSearch {#algolia-docsearch}

This starter template includes support for [DocSearch](https://community.algolia.com/docsearch/), a documentation indexing and search tool provided by Algolia for free. To configure this tool, you’ll need to sign up with Algolia and set your API Key and index name in `config.php`. Algolia will then crawl your documentation regularly, and index all your content.

[Get your DocSearch credentials here.](https://community.algolia.com/docsearch/#join-docsearch-program)

```php
// config.php
return [
    'docsearchApiKey' => '',
    'docsearchIndexName' => '',
];
```

Once the `docsearchApiKey` and `docsearchIndexName` values are set in `config.php`, the search field at the top of the page is ready to use.

<img class="block m-auto" src="/assets/img/doc

### `architecture-archive-1.md` — UI Module - Architecture Guide (2025)


# UI Module - Architecture Guide (2025)

> **Last Updated:** 2025-11-19
> **PHPStan Level:** 10
> **Status:** Shared UI Components & Filament Customizations

## Table of Contents

1. [Module Overview](#overflow-history-551bb2d4b6-module-overview)
2. [Key Components](#key-components)
3. [Architecture](#architecture)
4. [Integration Guide](#integration-guide)
5. [Code Quality](#code-quality)

---

## <a id="overflow-history-551bb2d4b6-module-overview"></a>Module Overview

### Primary Purpose

### `architecture-patterns.md` — Architecture Patterns — UI Module


# Architecture Patterns — UI Module

> **Component Library & Design System.** Reusable Blade components, design tokens, and frontend patterns for consistent UI across Laraxot applications.

## Overview

The UI module provides:
- **Blade Components** (5+ core components)
- **Design System** (Bootstrap Italia / Design Comuni integration)
- **Datas/DTOs** (Type-safe configuration objects)
- **Contracts** (Interface definitions for theming)
- **Services** (Component rendering and theming)
- **Livewire Integration** (Dynamic component updates)
- **Icons & Branding** (SVG icons, brand assets)

## Architettura Principale

### 1. Component Architecture

### `architecture-rules-1.md` — Architectural Rules & Guidelines

# Architectural Rules & Guidelines

This module adheres to the **Laraxot Architecture** and **Super Cow Methodology**.

For strict coding standards, Filament extension rules, and PHPStan guidelines, please refer to the central documentation in the **Xot Module**:

-   [Super Cow Methodology](../../Xot/docs/super_cow_methodology.md)
-   [PHP Quality Guide](../../Xot/docs/php_quality_guide.md)
-   [Filament Extension Rules](../../Xot/docs/filament_extension_rules.md)

**Key Principles:**
1.  **DRY & KISS**: Don't repeat yourself, keep it simple.
2.  **Zero Errors**: PHPStan Level 10 compliance is mandatory.
3.  **XotBase**: Always extend `XotBase` classes, never Filament classes directly.
4.  **Translations**: Use `LangServiceProvider` for automatic label resolution.

### `architecture-rules_1.md` — architecture-rules_1


See canonical documentation: ../../../Themes/docs/shared-components/architecture-rules-Modules.md

### `architecture.md` — UI Module - Architecture Guide (2025)


# UI Module - Architecture Guide (2025)

> **
> **PHPStan Level:** 10
> **Status:** Shared UI Components & Filament Customizations

## Table of Contents

1. [Module Overview](#overflow-history-551bb2d4b6-module-overview)
2. [Key Components](#key-components)
3. [Architecture](#architecture)
4. [Integration Guide](#integration-guide)
5. [Code Quality](#code-quality)

---

## Module Overview

### Primary Purpose

### `audits/quality-gates.md` — UI quality gate audit


# UI quality gate audit

Conditional tenant-default tests use PHPUnit's supported skip API and remain
explicit about why the fixture cannot be observed in a tenant-configured run.

### `best-practices-1.md` — Best Practices UI


# Best Practices UI

## Principi Generali

### 1. Consistenza
- Utilizzare componenti standard
- Mantenere uno stile uniforme
- Seguire le convenzioni di naming
- Riutilizzare pattern comuni

### 2. Accessibilità
- Supportare la navigazione da tastiera
- Utilizzare attributi ARIA
- Mantenere contrasto adeguato
- Fornire testi alternativi

### 3. Performance
- Ottimizzare il caricamento
- Minimizzare le dipendenze

### `blade-data-handling-1.md` — Data Handling in Blade Components


# Data Handling in Blade Components

This document outlines best practices for data handling in Blade components, particularly in theme blocks used for content sections.

## Core Principles

### 1. Explicit Props Definition

All Blade components should explicitly define their expected properties using the `@props` directive:

```blade
@props([
    'title' => null,
    'description' => null,
    'url' => null,
    'items' => [],
    // Additional props with sensible defaults
])
```

### `blocks-system-1.md` — Sistema di Blocchi


# Sistema di Blocchi

## Introduzione
Il sistema di blocchi di il progetto è un'architettura modulare che permette di costruire pagine e componenti attraverso blocchi riutilizzabili. Ogni blocco è un componente Filament che genera una struttura JSON standardizzata e viene renderizzato attraverso un componente Blade dedicato.

## Architettura

### Struttura Base
```
laravel/Modules/Cms/
├── app/
│   └── Filament/
│       └── Blocks/           # Definizioni Filament dei blocchi
├── Resources/
│   └── views/
│       └── components/
│           └── blocks/       # Componenti Blade per il rendering
└── docs/
    └── blocks/              # Documentazione dei blocchi

### `bmad/audit.md` — Audit BMAD — UI


# Audit BMAD — UI

SSoT dettagliata: [audits/ui-audit.md](./audits/ui-audit.md) · scopo: [purpose.md](documenti-condensati.md)

**In una frase:** UI è il vocabolario visivo condiviso (componenti, widget, colonne, layout tabella): fa sì che la stessa cosa abbia lo stesso aspetto e lo stesso comportamento in tutti i moduli che lo consumano.

## Inventario misurato (2026-11-16)

| Voce | N |
|---|---:|
| PHP `app/` | 133 |
| Test PHP | 87 |
| Models | 4 |
| Policy (`return true`) | 1 (2) |
| Resource | 0 |
| Widget | 12 |
| Actions | 6 in `app/Actions/*.php` (11 file PHP con `Action` nel percorso) |
| Services | 5 |
| Migration | 3 |

### `bmad/audits/ui-audit.md` — Audit approfondito — UI


# Audit approfondito — UI

## Scopo (il perché)

UI è il **vocabolario visivo condiviso**: la stessa cosa ha lo stesso aspetto e comportamento
in tutti i moduli (colonne, widget, layout tabella, blocchi, icone). Non ha dominio HR e non
ha Resource proprie: è una libreria consumata da Xot, User, Incentivi, Indennita*
([purpose.md](../../wiki/topics/purpose.md)). Il rischio qui è la **deriva**: componenti demo, dati finti e
stringhe letterali che si propagano a tutti i consumatori.

## Metodo

Source-first, 2026-11-16: `find`/`grep` su `app/`, `tests/`, `database/`; lettura di
`Filament/Pages/Dashboard.php`, `Models/Policies/UiBasePolicy.php`, `Filament/Components/Schema/PersonForm.php`,
`Services/*`, 3 test di modello; PHPStan sul solo modulo. Nessuna UI inventata, nessun DB toccato.

## I

### `bmad/brainstorming.md` — UI — Brainstorming

title: "UI - Brainstorming"
type: note
tags: [bmad, ui, brainstorming, decisioni]
created: 2026-09-28
bmad_status: active
qmd: "UI brainstorming duplicazioni trait enum Map fallback dati config decisioni aperte"
module: UI
related:
  - ./brainstorming/module-opportunities.md
  - ./architecture.md
  - ./architecture/module-boundary.md
  - ./epics/epic-1-design-system-components.md
  - ./stories/STORY-UI-TABLE-LAYOUT-ENUM-TRANSLATIONS.md
---

# UI — Brainstorming
scope: ui-docs
updated: 2026-10-07
---

### `bmad/decision-log.md` — Decision log — UI


# Decision log — UI

## Audit source-first 2026-11-16

Decisioni proposte dall'audit. Formato: ADR breve (stato, impatto, decisione, perché, evidenza).

### ADR-UI-01 — Dashboard UI senza dati finti

- **Data:** 2026-11-16
- **Stato:** PROPOSTA (da approvare dal titolare del modulo; nessun codice cambiato dall'audit)
- **Impatto:** Medio
- **Decisione:** La dashboard del pannello `ui::admin` mostra solo widget reali; `TestWidget`/`TestChartWidget` passano a `tests/Fixtures`.
- **Perché:** Un admin non deve leggere metriche inventate; UI è il vocabolario condiviso, non una vetrina.
- **Evidenza:** [audits/ui-audit.md](./audits/ui-audit.md)

### ADR-UI-02 — Nessun test per modelli inesistenti

- **Data:** 2026-11-16
- **Stato:** PROPOSTA (da approvare dal titolare del modulo; nessun codice

### `bmad/epics.md` — Epic e story — UI


# Epic e story — UI

Scopo del modulo: vocabolario visivo condiviso (componenti, widget, colonne, layout tabella) consumato da tutti i moduli ([purpose.md](documenti-condensati.md)).

## Epic da audit 2026-11-16

Ogni story nasce da un finding di [audits/ui-audit.md](./audits/ui-audit.md); prima del fix:
lock (`bashscripts/lock/lock.sh`), Pest rosso, PHPStan max, poi `unlock.sh`. Nessun `migrate:fresh`, solo migrate additivo.

### Epic UI-A — Rimuovere demo e dati finti (P1)

| Story (da creare) | Cosa | Criterio di accettazione |
|---|---|---|
| `ui-dashboard-real-widgets` | Dashboard con soli widget reali o vuota | nessun valore letterale in `Dashboard.php`; `TestWidget` solo in tests |
| `ui-remove-phantom-model-tests` | Eliminare Asset/Component/ThemeModelTest | 0 `@phpstan-ignore`

### `bmad/livewire-inventory.md` — Inventario UI: Livewire HTTP → Filament widget


# Inventario UI: Livewire HTTP → Filament widget

Questo file è la SSoT per il modulo UI sul tema "conversione Livewire → widget Filament". Story **12.1 implementata**: ritirato l'HTTP `DarkModeSwitcher`; `Toast` resta. Gli altri documenti in `docs/bmad/` che trattano lo stesso argomento vanno letti come satelliti di questo, non come fonti alternative (vedi la sezione "Correzione" più sotto).

Questo file è la SSoT per il modulo UI sul tema "conversione Livewire → widget Filament". Story **12.1 implementata**: ritirato l'HTTP `DarkModeSwitcher`; `Toast` resta. Allineamento fleet **W0 ✓** (2026-10-20): [inventario Xot](../../Xot/docs/bmad/livewire-to-filament-widgets-inventory.md) · [fleet story](../../Xot/docs/bmad/stories/livewire-to-filament-widgets-fleet.story.md): panel-first **REUSE*

### `bmad/philosophy.md` — UI Module: Philosophy, Purpose, and Design Principles


# UI Module: Philosophy, Purpose, and Design Principles

**Date:** December 23, 2025

## 🎯 Purpose and Core Responsibilities

The `UI` module is the dedicated component responsible for managing and standardizing the application's User Interface (UI) elements, components, and overall presentation logic. Its core purpose is to provide a consistent, reusable, and efficient foundation for frontend development across all other modules. Given the minimalist nature of its `ServiceProvider`, the module is designed to:

1.  **Modular UI Component Discovery:** Serve as the central mechanism for discovering and registering modular Blade components, Livewire components, and other UI-related assets that can be reused throughout the application. The `getComponentViewPath()` method, leveraging `GetModul

### `stories/0033-schema-org-reusable-components.story.md` — Story: componenti riutilizzabili schema.org

# Story: componenti riutilizzabili schema.org

## Context and Problem Statement

Problema e obiettivo sono descritti nel Decision Outcome (migrazione automatica a MADR).

## Decision Drivers

- Richiesta utente / acceptance criteria della story
- Vincoli BMAD, second brain, Pest gate e dati sacri

## Considered Options

- Status quo (non fare)
- Implementare come descritto nel Decision Outcome

## Decision Outcome

Scelta: **implementare**, perché i driver sopra.

### `stories/0038-phpstan-ui-fixes.story.md` — Story: Fix PHPStan Level 10 Errors in UI Module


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

### `stories/0039-cluster3-phpstan-swarm-2.story.md` — UI — swarm cluster3 PHPStan 2026-10-06


# UI — swarm cluster3 PHPStan 2026-10-06

## Scopo modulo

UI = componenti Blade, View Component, Action di rendering, layout e asset
condivisi dei pannelli Filament. Nessuna logica di dominio: solo presentazione.

## Errori rilevati

0 errori introdotti da questo agente. Nessun fix applicato (vedi skip).

## Verifiche eseguite

- `php -l` su tutti i file PHP del modulo: verde.
- Story `1.4-phpstan-ui-fixes` (kilo, 2026-10-01): premessa superata.
  `Modules\Ptv\Enums\WorkerType` esiste, ma il modulo UI non lo referenzia
  piu: 0 occorrenze di `Modules\Ptv` in `app/` e `tests/`, sostituito dalla
  fixture locale `tests/Fixtures/UiGroupColumnTypeEnum.php`.
- `UiPhpstanTraitProbes.php` cancellato da peer (cleanup probe, unstaged):

### `stories/0040-cluster3-phpstan-swarm.story.md` — UI — swarm cluster3 PHPStan 2026-10-06


# UI — swarm cluster3 PHPStan 2026-10-06

## Scopo modulo

UI = componenti Blade, View Component, Action di rendering, layout e asset
condivisi dei pannelli Filament. Nessuna logica di dominio: solo presentazione.

## Errori rilevati

0 errori introdotti da questo agente. Nessun fix applicato (vedi skip).

## Verifiche eseguite

- `php -l` su tutti i file PHP del modulo: verde.
- Story `1.4-phpstan-ui-fixes` (kilo, 2026-10-01): premessa superata.
  `Modules\Ptv\Enums\WorkerType` esiste, ma il modulo UI non lo referenzia
  piu: 0 occorrenze di `Modules\Ptv` in `app/` e `tests/`, sostituito dalla
  fixture locale `tests/Fixtures/UiGroupColumnTypeEnum.php`.
- `UiPhpstanTraitProbes.php` cancellato da peer (cleanup probe, unstaged):

### `bmad/stories/0020-continuazione-domani.md` — UI — Continuazione Domani


# UI — Continuazione Domani

## Stato verificato ora (sessione 2026-09-22, post cleanup marker root)

- Commit recenti reali: `fdda5618` (rimossi `ARCHITECTURE.md`/`PHILOSOPHY.md`/`TESTING.md` root con marker irrisolti) e `e6bb00a1` (risolti marker in `.github/contributing.md` e `README.md` root, corretto `.gitignore` graphify-out) — verificato: `README.md` root ora **0 marker**.
- Story `docs/stories/0034-root-hygiene-conflict-markers.story.md` (status `review`) copre esattamente questi due commit — lavoro fatto, manca solo il flip a `done`.
- **Il modulo e' scritto in questo momento da un daemon auto-commit concorrente** (commit `.`, autore `marco76tv`/`Marco Xot`): durante *questa stessa sessione* e' arrivato un nuovo commit `c6a14359` (`.`) che ha committato i due file BMAD boilerplat

### `stories/0044-filament-layout-directives.story.md` — Direttive Filament nel layout UI


# Direttive Filament nel layout UI

## Contesto

In alcuni progetti del portfolio (es. PTVX, solo pannello) il modulo `Cms` **non** è
presente e non va introdotto: i percorsi `Modules/Cms/resources/views/components/head.blade.php`
e `foot.blade.php` lì non esistono. Il contratto Filament 5 si impara dai progetti front office
che hanno `Cms` (`head`/`foot`) e si applica ai layout **reali** del progetto: `UI` e `User`.

Fonte: [Configuring your layout](https://filamentphp.com/docs/5.x/introduction/installation#configuring-your-layout).

## Regola funzionale

Nei layout Blade che ospitano componenti Filament/Livewire (stessi obblighi di
`cms::head` / `cms::foot` altrove):

1. `@filamentStyles` in `<head>` (prima del CSS Vite del tema/app).
2. `@livewire('notifications')` a fine body **senza*

### `bmad/stories/0023-git-status-fleet-merge-markers-ui.story.md` — git-status-fleet-merge-markers-ui


# git-status-fleet-merge-markers-ui

Bonifica dei marker di merge conflict committati da "laraxot" nel modulo `laravel/Modules/UI`
(`<<<<<<<`, `=======`, `>>>>>>>`, varianti diff3 `||||||||`), secondo la strategia canonica
della story Xot/merge-marker-fleet-residue:

- HEAD pulito → `git checkout HEAD -- file`
- HEAD sporco → restore blob dell'ultimo commit pulito in history
- nessuna versione pulita → MANUAL

Tool: `bashscripts/tools/resolve-merge-markers.sh` (detection: marker fuori dai code fence ```` ``` ````).

## Stato iniziale

- Branch: `dev`, up to date con `laraxot/dev`, worktree pulito (0 dirty, 0 unmerged).
- `.gitattributes`: già pulito, nessun marker (nessuna copia template necessaria).
- Lock: `bashscripts/lock/git-status-fleet-UI.lock` (preso dal fleet orchestrator).

## R

### `stories/0037-module-bmad-audit-2.story.md` — Story — UI: baseline BMAD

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

### `stories/0041-ui-guest-header-ux.story.md` — Obiettivo funzionale


## Obiettivo funzionale

Le pagine pubbliche devono essere navigabili senza sessione autenticata. Il
header non deve leggere dati utente o mostrare link protetti ai guest; deve
offrire CTA chiare per Login e Register.

## Correzioni

- `header.blade.php`: navigazione protetta solo per utenti autenticati;
  dropdown profilo solo sotto `@auth`; CTA guest Login/Register; attributi
  ARIA sul menu e sul toggle.
- Homepage Four: usa il layout guest invece del layout app autenticato.

## Verifica

- `php artisan view:cache`: OK.
- `GET /it`: HTTP 200 senza `Attempt to read property`.
- Regola second brain applicata: layout guest per pagine pubbliche, app per
  pagine autenticate.

### `bugfix/groupcolumn-architectural-violations.md` — Bugfix: GroupColumn Architectural Violations


# Bugfix: GroupColumn Architectural Violations

**Data Fix**: 11 Novembre 2025
**Status**: ✅ RISOLTO

## Problema

**Multiple Violazioni Regole Architetturali Laraxot** nel file `GroupColumn.php` e relativa view.

## 🔴 Violazioni Critiche

### 1. Reference Diretta a Classe Filament

```php
// ❌ PRIMA - Linea 28
return $item instanceof \Filament\Tables\Columns\Column;
```

**Violazione**: MAI referenziare classi Filament direttamente

### `bugfix/iconcolumn-view-path-fix.md` — Bugfix: IconColumn View Path Mismatch


# Bugfix: IconColumn View Path Mismatch

**Data Fix**: 11 Novembre 2025
**Status**: ✅ RISOLTO

## Problema

**View Path Non Corrispondente**:

Il file `IconColumn.php` referenziava una view che non esisteva:

```php
protected string $view = 'ui::filament.tables.columns.icon-column';
// Cercava: icon-column.blade.php
// Esisteva: icon.blade.php
```

**Impatto**: Errore 404 quando la colonna veniva renderizzata.

### `bugfix-icons-missing.md` — bugfix-icons-missing


See canonical documentation: ../../../Themes/docs/shared-components/bugfix-icons-missing.md

### `bugfix-table-layout-action.md` — Bug Fix: TableLayoutToggleTableAction Access Level Error - 27 Gennaio 2025


# Bug Fix: TableLayoutToggleTableAction Access Level Error - 27 Gennaio 2025

## Problema Identificato

**Errore**: `Symfony\Component\ErrorHandler\Error\FatalError - Internal Server Error`
**Messaggio**: `Access level to Modules\UI\Filament\Actions\Table\TableLayoutToggleTableAction::getCurrentLayout() must be public (as in class Modules\UI\Filament\Actions\Table\HasTableLayout)`

## Causa Radice

La classe `TableLayoutToggleTableAction` aveva due problemi principali:

1. **Import del trait sbagliato**: Stava importando `Modules\UI\Traits\TableLayoutTrait` invece di `Modules\UI\Filament\Actions\Table\TableLayoutTrait`
2. **Classe base errata**: Estendeva `Filament\Actions\Action` invece di `Filament\Tables\Actions\Action`

## Soluzioni Implementate

### 1. Correzione Import Trait

**Prim

### `case-conflicts.md` — Case-Insensitive File Conflicts


# Case-Insensitive File Conflicts

File duplicati rilevati nel modulo `UI`:

- `Modules/UI/.github`: `CONTRIBUTING.md`, `contributing.md`
- `Modules/UI/.github`: `SECURITY.md`, `security-2.md`
- `Modules/UI/docs`: `README.md`, `readme.md`
- `Modules/UI/docs/filament`: `listrecords.md`, `listrecords.md`

- `Modules/UI/.github`: `CONTRIBUTING.md`, `CONTRIBUTING.md`
- `Modules/UI/.github`: `SECURITY.md`, `SECURITY.md`
- `Modules/UI/docs`: `README.md`, `README.md`
- `Modules/UI/docs/filament`: `listrecords.md`, `listrecords.md`

Uniformare ciascuna coppia scegliendo un'unica versione (in genere `README.md`, `CONTRIBUTING.md`, ecc.) e rimuovere i duplicati.

### `chart-components-1.md` — Componenti Chart


# Componenti Chart

## Introduzione
I componenti chart forniscono visualizzazioni grafiche dei dati, utilizzando Chart.js come motore di rendering. Supportano vari tipi di grafici e sono altamente personalizzabili.

## <a id="overflow-history-551bb2d4b6-componenti-disponibili"></a>Componenti Disponibili

### LineChart
```blade
<x-ui::line-chart
    :title="'Andamento Utenti'"
    :labels="['Gen', 'Feb', 'Mar', 'Apr', 'Mag', 'Giu']"
    :datasets="[
        [
            'label' => 'Nuovi Utenti',
            'data' => [65, 59, 80, 81, 56, 55],
            'borderColor' => '#4CAF50',
            'tension' => 0.1
        ]

### `charts/chartjs-datalabels-multiple-labels-complete-guide.md` — Guida Completa: Multiple Labels con chartjs-plugin-datalabels in Filament 5.x (Modulo UI)


# Guida Completa: Multiple Labels con chartjs-plugin-datalabels in Filament 5.x (Modulo UI)

**Versione:** 1.0
**Data:** Gennaio 2026
**Target:** Filament 5.x, Laravel 12.x, Modulo UI
**Livello:** Guida "a prova di stupido" - passo dopo passo

> **Riferimento Ufficiale:** [chartjs-plugin-datalabels - Multiple Labels Sample](https://chartjs-plugin-datalabels.netlify.app/samples/advanced/multiple-labels.html)
> **Guida Generale:** [Guida Completa Chart Module](chartjs-datalabels-multiple-labels-complete-guide.md)

---

## 📋 Indice

1. [Introduzione](#introduzione)
2. [Prerequisiti Modulo UI](#prerequisiti-modulo-ui)
3. [Installazione nel Modulo UI](#installazione-nel-modulo-ui)
4. [Configurazione Widget UI](#configurazione-widget-ui)
5. [Esempi Specifici UI](#esempi-specifici-ui)

### `cms-link-1.md` — Collegamenti al Modulo Cms


# Collegamenti al Modulo Cms

Questo documento fornisce collegamenti bidirezionali tra il modulo UI e il modulo Cms.

## Integrazione UI e Frontend

Secondo le regole di organizzazione della documentazione:
- La documentazione dei componenti UI va nel modulo UI
- La documentazione del frontend va nel modulo Cms

## Collegamenti Principali

- [Documentazione Frontend](../../Cms/docs/frontoffice.md) - Documentazione completa sul frontend
- [Componenti Blade](../../Cms/docs/components.md) - Documentazione sui componenti Blade nel frontend
- [Blocchi di Contenuto](../../Cms/docs/blocks.md) - Documentazione sui blocchi di contenuto
- [Filament Integration](../../Cms/docs/filament.md) - Integrazione con Filament

## Utilizzo dei Componenti UI nel Frontend

### `cms-themes-link.md` — Collegamenti ai Temi nel Modulo Cms


# Collegamenti ai Temi nel Modulo Cms

Questo documento fornisce collegamenti bidirezionali tra il modulo UI e il modulo Cms per quanto riguarda i temi.

## Documentazione dei Temi

Secondo le regole di organizzazione della documentazione:
- La documentazione dei componenti UI va nel modulo UI
- La documentazione del frontend va nel modulo Cms
- La documentazione dei temi è distribuita tra entrambi i moduli

## Collegamenti ai Temi nel Modulo Cms

- [Compilazione dei Temi](../../Cms/docs/theme_compilation.md) - Processo di compilazione e pubblicazione dei temi
- [Processo di Build del Tema](../../Cms/docs/theme-build-process.md) - Dettagli sul processo di build
- [Struttura dei Temi](../../Cms/docs/themes/structure.md) - Organizzazione dei file nei temi
- [Frontoffice](../../Cms/docs/fron

### `cms-themes-link_1.md` — cms-themes-link_1


See canonical documentation: ../../../Themes/docs/shared-components/cms-themes-link-1.md

### `components/archive/full-calendar.md` — FullCalendar Component for Filament

# FullCalendar Component for Filament

## Introduction
This document describes the implementation and usage of Saade's FullCalendar component for Filament within the UI modules of Laraxot PTVX. This component offers complete integration of the popular FullCalendar JavaScript plugin with Filament, allowing users to view and manage events in an intuitive calendar interface.

## Installation

To install the component:

```bash
composer require saade/filament-fullcalendar:^3.0
```

## Configuration in UI Module

### 1. Plugin Registration

In the UI module service provider (`Modules/UI/Providers/UIServiceProvider.php`), register the FullCalendar plugin:

```php

### `components/archive/full_calendar.md` — FullCalendar Component for Filament

# FullCalendar Component for Filament

## Introduction
This document describes the implementation and usage of Saade's FullCalendar component for Filament within the UI modules of Laraxot PTVX. This component offers complete integration of the popular FullCalendar JavaScript plugin with Filament, allowing users to view and manage events in an intuitive calendar interface.

## Installation

To install the component:

```bash
composer require saade/filament-fullcalendar:^3.0
```

## Configuration in UI Module

### 1. Plugin Registration

In the UI module service provider (`Modules/UI/Providers/UIServiceProvider.php`), register the FullCalendar plugin:

```php

### `components/legacy/full-calendar.md` — FullCalendar Component for Filament


# FullCalendar Component for Filament

## Introduction
This document describes the implementation and usage of Saade's FullCalendar component for Filament within the UI modules of Laraxot PTVX. This component offers complete integration of the popular FullCalendar JavaScript plugin with Filament, allowing users to view and manage events in an intuitive calendar interface.

## Installation

To install the component:

```bash
composer require saade/filament-fullcalendar:^3.0
```

## Configuration in UI Module

### 1. Plugin Registration

In the UI module service provider (`Modules/UI/Providers/UIServiceProvider.php`), register the FullCalendar plugin:

### `concepts/xotbase-never-extend-filament.md` — Mai `Filament\*` — sempre `Modules\Xot\Filament\...\XotBase*`


# Mai `Filament\*` — sempre `Modules\Xot\Filament\...\XotBase*`

Bridge on-demand. Contenuto canonico: [docs/wiki/rules/xotbase-critical-rules.md](../../../../docs/wiki/rules/xotbase-critical-rules.md).

## Zen (riassunto)

Nessuna classe in `Modules/UI` estende una classe `Filament\...` direttamente.
Si estende sempre lo "specchio" in `Modules\Xot\Filament\...` allo stesso
percorso relativo (es. `Filament\Tables\Columns\ViewColumn` ->
`Modules\Xot\Filament\Tables\Columns\XotBaseViewColumn`). Se manca il
mirror, va creato in Xot prima di usarlo qui, mai come scorciatoia nel modulo.

Non pre-caricare questo file: leggi la fonte canonica solo quando il task lo richiede.

### `conflict-resolution.md` — Conflict Resolution — Module UI


# Conflict Resolution — Module UI

## Summary
- **Files resolved**: 48
- **Strategy**: Keep HEAD/local (ours) side
- **Root cause**: Nested stash-on-merge conflicts

## PHP Files
- app/View/Components/Render/Block.php

## Documentation Files
- docs/algolia-docsearch-2.md
- docs/architecture.md
- ../../Activity/docs/best-practices-3.md
- docs/blade_data_handling.md
- docs/blocks_system.md
- docs/bugfix-table-layout-action.md
- docs/chart_components.md
- docs/cms_link.md

### `conflitti-merge-risolti.md` — Conflitti di Merge Risolti nel Modulo UI


# Conflitti di Merge Risolti nel Modulo UI

## Conflitti Risolti (2025-05-13)

### 1. UIServiceProvider.php

**Problema:** Conflitto tra la versione HEAD che conteneva documentazione e commenti dettagliati sulla registrazione dei Blade components modulari, e la versione del branch che li aveva rimossi.

**Soluzione:** Mantenuta la versione HEAD con i commenti e la documentazione completa, poiché forniscono informazioni cruciali sul funzionamento del sistema di componenti Blade modulari e sulla corretta risoluzione dei path secondo la struttura dei moduli.

**Motivazione:** La documentazione nel codice è fondamentale per la manutenibilità e la comprensione del sistema, specialmente per quanto riguarda la gestione dei componenti UI che è un aspetto critico dell'architettura modulare.

### 2

### `consolidation-plan.md` — Piano Consolidamento Documentazione - Modulo UI


# Piano Consolidamento Documentazione - Modulo UI

## Obiettivo

Consolidare la documentazione rimuovendo duplicati e file obsoleti, mantenendo una sola fonte di verità per ogni argomento.

## Regole di Consolidamento

1. **Convenzione naming**: Usare sempre trattini (`-`) invece di underscore (`_`)
2. **Nomi file**: Maiuscole solo per `README.md`, tutto il resto minuscolo
3. **Date nei nomi**: Rimuovere date dai nomi file (spostare in archive se necessario)
4. **Versione da mantenere**: Mantenere sempre la versione più completa e aggiornata

## File Duplicati da Consolidare

### 1. Advanced Form Components
- ❌ `advanced_form_components.md` → Eliminare
- ✅ `advanced-form-components.md` → Mantenere

### `consolidation-script.md` — Script Consolidamento Documentazione UI


# Script Consolidamento Documentazione UI

## File Vuoti da Eliminare

Questi file sono vuoti (0 bytes) e possono essere eliminati:

```bash
cd laravel/Modules/UI/docs

# File vuoti con underscore
rm -f advanced_form_components.md
rm -f blade_data_handling.md
rm -f naming-conventions.md
rm -f phpstan_fixes_2025.md
rm -f phpstan_fixes.md
```

## File Duplicati da Eliminare

### `convenzioni-naming-campi-1.md` — Convenzioni di Naming dei Campi


# Convenzioni di Naming dei Campi

## Collegamenti Bidirezionali
- [Best Practices UI](../../Activity/docs/best-practices-3.md)
- [Errori Comuni UI](raccolta-interfaccia-parte-f.md#filament-components-errors-489a9e5045)
- [Implementazione Corretta](../examples/correct-implementation.md)

## Campi Nome e Cognome

### ❌ NON FARE
```php
TextInput::make('name')  // ❌ Ambiguo: potrebbe essere solo nome o nome completo
TextInput::make('surname')
```

### ✅ FARE - Caso 1: Campi Separati
```php
TextInput::make('first_name')  // ✅ Chiaro: solo nome
TextInput::make('last_name')   // ✅ Chiaro: solo cognome

### `copilot-redundancy-audit.md` — copilot-redundancy-audit


Copilot Redundancy Audit — 2026-05-25

Sintesi
- Componenti UI e snippet CSS/Blade ripetuti tra temi e moduli; duplicazioni possono essere DRYed in pattern library.

Raccomandazioni
- Estrarre componenti riutilizzabili e documentarli nella theme/module shared library.
- Aggiornare "second brain" indicando dove trovare il componente canonico e come usarlo.

Autore: Copilot CLI

### `custom-404-page-1.md` — Custom 404 Page {#custom-404-page}


# Custom 404 Page {#custom-404-page}

This starter template includes a custom __404 Not Found__ error page, located at `/source/404.blade.php`. [To preview the 404 page](/404), you can visit `/404` in your browser.

```html
<!-- source/404.blade.php -->
@extends('_layouts.master')

@section('body')
<div class="flex flex-col items-center mt-32 text-gray-700">
    <h1 class="text-6xl leading-none mb-2">404</h1>
    <h2 class="text-3xl">Page not found</h2>

    <hr class="block w-full max-w-lg mx-auto my-8 border">

    <p class="text-xl">Need to update this page? See the <a title="404 Page Documentation" href="/docs/404"> documentation here</a>.</p>
</div>
@endsection
```

### `customizing-your-site-1.md` — Customizing Your Site {#customizing}

# Customizing Your Site {#customizing}

## Styles

This starter template comes pre-loaded with [Tailwind CSS](https://tailwindcss.com), a utility CSS framework that allows you to customize and build complex designs without touching a line of CSS. There are also a few base Sass files in the `/source/_assets/sass` folder, set up with the expectation that you can add any custom CSS into `_documentation.scss`.

> You can re-work the architecture of the Sass includes any way you’d like; just make sure to keep the `@tailwind` references in your final files.

```scss
// source/_assets/sass/main.scss

@tailwind preflight;
@tailwind components;

// Code syntax highlighting,
// powered by https://highlightjs.org
@import '~highlight.js/styles/a11y-light.css';

@import 'base';
@import 'navigation';

### `design-system-1.md` — Design System


# Design System

## Panoramica
Il design system definisce gli standard visivi e di interazione per garantire coerenza in tutta l'applicazione.

## Componenti Base

### 1. Tipografia
```css
/* Font Family */
--app-font-sans: 'Inter', sans-serif;
--app-font-serif: 'Merriweather', serif;
--app-font-mono: 'JetBrains Mono', monospace;

/* Font Sizes */
--app-text-xs: 0.75rem;
--app-text-sm: 0.875rem;
--app-text-base: 1rem;
--app-text-lg: 1.125rem;

### `development-workflow-rules.md` — Development Workflow Rules - UI Module


# Development Workflow Rules - UI Module

**Date**: [DATE]
**Status**: Active
**Purpose**: Document the mandatory development workflow for UI module

## 🚨 Mandatory Workflow Rules

### Rule 1: Code Quality Check Cycle
**AFTER EVERY FILE MODIFICATION**, you MUST:

1. **PHPStan Analysis**
   ```bash
   ./vendor/bin/phpstan analyse path/to/modified/file.php --level=max
   ```

2. **PHPMD Analysis**
   ```bash
   ./vendor/bin/phpmd path/to/modified/file.php text cleancode,codesize,design,naming,unusedcode

### `disabled-components.md` — Disabled/Stale Components in UI Module


# Disabled/Stale Components in UI Module

**Status**: Documentation of unavailable dependencies
**Date**: 2026-06-18

## Overview

UI module contains several components that depend on modules not installed in this project.
These are documented here for reference and future restoration if those modules are added.

## Disabled Components

### 1. InteractiveMap.php (Livewire Component)

**Location**: `app/Livewire/Components/Map/InteractiveMap.php.old`
**Status**: ❌ Disabled (renamed to .old)
**Reason**: Depends on `Modules\Geo\Services` which is not installed

#### Dependencies

### `dry-kiss-analysis.md` — DRY & KISS Analysis - Modulo UI


# DRY & KISS Analysis - Modulo UI

**Data:** 15 Ottobre 2025
**DRY Score:** 🥇 **99%** - CAMPIONE!
**KISS Score:** 🥇 **98%** - CAMPIONE!

## 🏆 Hall of Fame

### BaseModel PERFETTO
```php
abstract class BaseModel extends XotBaseModel
{
    // COMPLETAMENTE VUOTO!
    // Tutto ereditato da XotBaseModel
}
```

**Righe:** 4 (solo dichiarazione classe)
**DRY Level:** 🥇 **99% - IL MIGLIORE!**

### `duplicate-methods-report.md` — Report: Metodi con nome duplicato nei moduli e nei temi


# Report: Metodi con nome duplicato nei moduli e nei temi

## Introduzione
Questo documento elenca i metodi PHP presenti nei sotto‑directory `laravel/Modules` e `laravel/Themes` che compaiono più di una volta nel codicebase.
L’analisi è stata effettuata mediante **grep** ricorsivo sui file `.php` e il conteggio delle occorrenze è mostrato per ciascun metodo.

## Metodologia
```bash
grep -rhE "function\s+[a-zA-Z_][a-zA-Z0-9_]*\s*\(\)" laravel/Modules --include="*.php" | \
  grep -oE "[a-zA-Z_][a-zA-Z0-9_]*\s*\(\)" | \
  sed 's/($//' | \
  sort | \
  uniq -c | \
  sort -rn
```

Il comando restituisce il numero di occorrenze di ogni firma di metodo (`function nome()`).
Sono stati considerati tutti i metodi pubblici, protetti e privati dichiarati all’interno dei file PHP dei moduli e dei

### `filament/listrecords.md` — List Records in Filament


# List Records in Filament

## Estensione Corretta

```php
// ❌ ERRATO: Non estendere ListRecords
use Filament\Resources\Pages\ListRecords;

class ListMyRecords extends ListRecords
{
    // ...
}

// ✅ CORRETTO: Estendere XotBaseListRecords
use Modules\Xot\Filament\Resources\Pages\XotBaseListRecords;

class ListMyRecords extends XotBaseListRecords
{
    protected static string $resource = MyResource::class;

### `filament-4x-upgrade-report.md` — Rapporto Aggiornamento Filament 4.x - Modulo UI


# Rapporto Aggiornamento Filament 4.x - Modulo UI

**Status**: ✅ COMPLETATO
**Versione Filament**: 4.0.17

## 🔧 Correzioni Implementate

### 1. Widget FullCalendar Disabilitato
**Problema**: Dipendenza da `saade/filament-fullcalendar` non compatibile con Filament 4.x
**Soluzione**: Disabilitazione temporanea del widget

**File disabilitato**:
- `UserCalendarWidget.php` - esteso `FullCalendarWidget` da `saade/filament-fullcalendar`

**Modifiche applicate**:
```php
// PRIMA (errore)
use Saade\FilamentFullCalendar\Widgets\FullCalendarWidget;
class UserCalendarWidget extends FullCalendarWidget

### `filament-blade-components-usage-1.md` — Utilizzo dei Componenti Blade di Filament


# Utilizzo dei Componenti Blade di Filament

## Indice
- [Panoramica](#panoramica)
- [Componenti Disponibili](#componenti-disponibili)
- [Utilizzo delle Icone](#utilizzo-delle-icone)
- [Migrazione da Componenti Personalizzati](#migrazione-da-componenti-personalizzati)
- [Best Practices](#best-practices)

## Panoramica

Questo documento descrive l'utilizzo corretto dei componenti Blade nativi di Filament , con particolare attenzione alla sostituzione dei componenti personalizzati con quelli forniti da Filament.

## Componenti Disponibili

Filament fornisce una serie di componenti Blade pronti all'uso che dovrebbero essere utilizzati al posto dei componenti personalizzati quando possibile:

### Componenti UI Principali

### `filament-dropdown-avatar-usage-1.md` — Utilizzo dei Componenti Filament Dropdown e Avatar


# Utilizzo dei Componenti Filament Dropdown e Avatar

## Collegamenti correlati
- [README modulo UI](/laravel/Modules/UI/docs/README.md)
- [Utilizzo Componenti Filament](/laravel/Modules/UI/docs/archive/filament-components-usage-2.md)
- [Architettura Modulare](/docs/architettura-modulare.md)
- [Collegamenti Documentazione](/docs/collegamenti-documentazione.md)

## Panoramica

Questo documento descrive l'implementazione e l'utilizzo dei componenti dropdown e avatar di Filament , con particolare attenzione alla gestione degli utenti e alle azioni correlate.

## Componente Avatar

Il componente `x-filament::avatar` è utilizzato per visualizzare l'immagine del profilo dell'utente. Questo componente accetta diverse proprietà per personalizzare l'aspetto dell'avatar.

### Esempio di Utilizzo de

### `filament-fileupload-1.md` — FileUpload Component in Filament


# FileUpload Component in Filament

## Metodi Disponibili

### Configurazione Base
```php
FileUpload::make('document')
    // Non usare ->label() - Le label sono gestite dal LangServiceProvider
    ->disk('public')
    ->directory('documents')
    ->acceptedFileTypes(['application/pdf'])
    ->maxSize(10240)
```

### UI/UX
```php
FileUpload::make('document')
    ->downloadable()
    ->previewable()

### `filament-fileupload-components-1.md` — Componenti FileUpload in Filament


# Componenti FileUpload in Filament

## Errore Comune: prefixIcon
Il metodo `prefixIcon()` non esiste nel componente FileUpload di Filament. Questo è un errore comune quando si confondono i componenti TextInput (che hanno il metodo prefixIcon) con i componenti FileUpload.

### ❌ Errato
```php
Forms\Components\FileUpload::make('certifications')
    ->prefixIcon('heroicon-o-document-text') // Questo metodo non esiste!
    ->label('Certificazioni');
```

### ✅ Corretto
```php
Forms\Components\FileUpload::make('certifications')
    ->label('Certificazioni')
    ->icon('heroicon-o-document-text') // Usare icon() invece di prefixIcon()
    ->buttonLabel('Carica certificazioni')
    ->disk('public')

### `filament-resources-structure-1.md` — Struttura delle Filament Resources


# Struttura delle Filament Resources

## Panoramica
Questo documento descrive la struttura e l'organizzazione delle Filament Resources nel progetto il progetto, con particolare attenzione all'integrazione con il modulo Xot.

## Struttura Base
Le Filament Resources seguono una struttura gerarchica standardizzata:

```
laravel/
└── Modules/
    ├── Xot/
    │   └── app/
    │       └── Filament/
    │           └── Resources/
    │               └── Pages/
    │                   ├── XotBaseListRecords.php
    │                   ├── XotBaseCreateRecord.php
    │                   └── XotBaseEditRecord.php

### `filament-vscode-1.md` — Filament VSCode Extension


# Filament VSCode Extension

## <a id="overflow-history-551bb2d4b6-panoramica"></a>Panoramica

L'estensione VSCode per Filament fornisce un set completo di strumenti per sviluppare applicazioni Filament in modo più efficiente.

## Caratteristiche

### 1. Snippets

#### Form Components
- `fil-text` → TextInput
- `fil-select` → Select
- `fil-textarea` → Textarea
- `fil-checkbox` → Checkbox
- `fil-toggle` → Toggle
- `fil-date` → DatePicker
- `fil-time` → TimePicker
- `fil-file` → FileUpload

### `filamentropdown-avatar-usage.md` — Utilizzo dei Componenti Filament Dropdown e Avatar


# Utilizzo dei Componenti Filament Dropdown e Avatar

## Collegamenti correlati
- [README modulo UI](/laravel/modules/ui/docs/readme.md)

- [README modulo UI](/laravel/Modules/UI/docs/README.md)
- [Utilizzo Componenti Filament](/laravel/modules/ui/docs/filament-components-usage-2.md)
- [Architettura Modulare](/docs/architettura-modulare.md)
- [Collegamenti Documentazione](/docs/collegamenti-documentazione.md)

## Panoramica

Questo documento descrive l'implementazione e l'utilizzo dei componenti dropdown e avatar di Filament , con particolare attenzione alla gestione degli utenti e alle azioni correlate.

## Componente Avatar

Il componente `x-filament::avatar` è utilizzato per visualizzare l'immagine del profilo dell'utente. Questo componente accetta diverse proprietà per personalizzare

### `flags-components-1.md` — Componenti SVG Bandiere nel Modulo UI


# Componenti SVG Bandiere nel Modulo UI

## Collegamenti correlati
- [Documentazione centrale](/docs/README.md)
- [Collegamenti documentazione](/docs/collegamenti-documentazione.md)
- [Documentazione UI](/laravel/Modules/UI/docs/README.md)
- [Documentazione sezioni](/docs/sections.md)
- [Header: Lingua e Utente](/laravel/Modules/Cms/docs/sections/header-language-user-dropdown-3.md)
- [Implementazione CMS](/laravel/Modules/Cms/docs/sections/header-language-user-dropdown-3.md)

## Panoramica

Il modulo UI di <nome progetto> include una vasta collezione di SVG di bandiere nazionali che possono essere utilizzati come componenti Blade. Questi componenti sono autoregistrati e possono essere facilmente integrati in qualsiasi parte dell'applicazione, incluso il selettore di lingue nell'header.

#

### `form-components-1.md` — Componenti Form


# Componenti Form

## Introduzione

I componenti form forniscono elementi di input e validazione per la creazione di form complessi e interattivi.

## Componenti Disponibili

### InlineDatePicker

Un componente avanzato per la selezione di date che mostra un calendario inline con la possibilità di abilitare/disabilitare date specifiche.

```php
use Modules\UI\Filament\Forms\Components\InlineDatePicker;

InlineDatePicker::make('appointment_date')
    ->enabledDates(['2025-06-05', '2025-06-21', '2025-06-25'])
    ->calendarConfig([
        'locale' => 'it',

### `form-filament-widgets.md` — Utilizzo dei Widget Filament per i Form in il progetto


# Utilizzo dei Widget Filament per i Form in il progetto

## Indice
- [Introduzione](#introduzione)
- [Perché Filament per i Form](#perché-filament-per-i-form)
- [Vantaggi nell'Ecosistema il progetto](#vantaggi-nellecosistema-<nome progetto>)
- [Esempi di Implementazione](#esempi-di-implementazione)
- [Documentazione Dettagliata](#documentazione-dettagliata)

## Introduzione

il progetto utilizza esclusivamente i widget Filament per la creazione e gestione dei form in tutta l'applicazione. Questa scelta architetturale non è casuale, ma il risultato di una valutazione attenta dei vantaggi che questo approccio offre in termini di sviluppo, manutenibilità e coerenza dell'interfaccia utente.

## Perché Filament per i Form

La scelta di utilizzare i widget Filament per tutti i form di il proge

### `geo-dependency-violation-interactive-map.md` — Rimosso InteractiveMap — violava regola "UI non importa Geo"


# Rimosso InteractiveMap — violava regola "UI non importa Geo"

## Problema

`Modules/UI/app/Livewire/Components/Map/InteractiveMap.php` importava 5 classi di `Modules\Geo\Actions\{Map,Geocoding}\*` che **non esistevano** (`class.notFound` in PHPStan), e violava comunque la regola architetturale non negoziabile: `Modules/UI` non deve dipendere da `Modules/Geo` (la direzione corretta è Geo → UI).

## Analisi prima di intervenire

- Nessun file nel monorepo referenzia `InteractiveMap` (né tag Livewire, né route/page, né altro componente): `grep -rln "InteractiveMap" Modules` non trova nulla fuori dal componente stesso.
- Le 5 Action Geo richieste (`GetMapMarkersAction`, `GetMapStatsAction`, `ExportMapDataAction`, `GeocodeAddressAction`, `GetGeocodingSuggestionsAction`) non esistono in `Modu

### `getting-started-1.md` — Getting Started {#getting-started}


# Getting Started {#getting-started}

This is a starter template for creating a beautiful, customizable documentation site for your project with minimal effort. You’ll only have to change a few settings and you’re ready to go.

## Configuration {#getting-started-configuration}

As with all Jigsaw sites, configuration settings can be found in `config.php`; you can update the variables in that file with settings specific to your project. You can also add new configuration variables there to use across your site; take a look at the [Jigsaw documentation](http://jigsaw.tighten.co/docs/site-variables/) to learn more.

```php
// config.php
return [
    'baseUrl' => 'https://my-awesome-jigsaw-site.com/',
    'production' => false,
    'siteName' => 'My Site',
    'siteDescription' => 'Give your

### `glossary.md` — Glossario di dominio UI

# Glossario di dominio UI

<!-- Le parole del dominio e dove stanno nel codice. Topology di AGENTS.md punta qui.
     Un termine per riga; se glossario e codice non coincidono, vale il codice e si corregge il glossario. -->

| Termine | Significato | Nel codice |
|---|---|---|
| <!-- termine --> | <!-- cosa vuol dire per il business, con unità e stati se servono --> | <!-- classe, colonna, rotta --> |

### `iconstatesplitcolumn-implementation-1.md` — IconStateSplitColumn Implementation


# IconStateSplitColumn Implementation

## Overview

The `IconStateSplitColumn` is a custom Filament table column component designed to display state transition icons in a compact, responsive grid layout. It extends Filament's `Column` component to provide an optimized user experience for state management in tables.

## Key Features

### 🎯 **Space Optimization**
- **Compact Design**: Minimizes table space usage while maintaining full functionality
- **Responsive Grid**: Adapts column count based on screen size
- **Efficient Layout**: Icons are arranged in a grid to maximize space utilization

### 📱 **Responsive Design**
- **Mobile**: 2 columns for touch-friendly interaction
- **Small screens**: 3 columns for better visibility
- **Medium screens**: 4 columns for optimal balance
- **Large sc

### `id-column-record-anchor.md` — IDColumn: colonna id e ancora della riga


# IDColumn: colonna id e ancora della riga

SSoT decisione: [ADR 0002](adr/0002-idcolumn-mandatory-on-tables.md).
Sigma history: foglie = `getTableColumns()` + `withIdColumn()` (ADR Ptv
[0005](../../Ptv/docs/adr/0005-gettablecolumns-not-domain-prefix.md)) — mai
`getSigmaTableColumns`.

```php
'id' => IDColumn::make('id'),
```

Rendering: self-link `#record-{id}` + `copyable()` sull'id grezzo.

### `inline-date-picker_1.md` — inline-date-picker_1


See canonical documentation: ../../../Themes/docs/shared-components/inline-date-picker-1.md

### `investigation/ui-investigation.md` — Investigation: UI Component System

# Investigation: UI Component System

## Problem Statement
Il modulo UI ha 33 stories ma manca un'investigation che analizzi le feature mancanti e proponga miglioramenti architetturali.

## Current State
- Stories: 33 (phpstan cleanup, component refactoring, Filament integration)
- Architettura: Actions, Filament, Livewire, Components, Forms, Models, Providers, Rules, Services, Traits
- Decision-log: presente (threaded record)

## Feature Missing
1. **Design System Tokens** - Token mapping per tutti i componenti (colori, spacing, radius, elevation)
2. **Component Library** - Documentazione componenti riutilizzabili con API pubblica
3. **Accessibility Audit** - Verifica APCA contrast, stati focus-visible, prefers-reduced-motion
4. **Visual Regression** - Baseline screenshots per componenti

### `lang-link-1.md` — Collegamento alle Traduzioni del Modulo UI


# Collegamento alle Traduzioni del Modulo UI

Questo modulo utilizza le traduzioni centralizzate nella cartella [Lang](../../Lang/docs/).

Consulta la documentazione delle traduzioni:
- [Introduzione alle Traduzioni](../../Lang/docs/introduction.md)
- [Struttura delle Traduzioni](../../Lang/docs/structure.md)
- [Gestione dei File di Lingua](../../Lang/docs/module_lang.md)

## Collegamento Bidirezionale

Per ogni risorsa o campo localizzato, vedi anche il file corrispondente in questo modulo e la relativa sezione in [Lang](../../Lang/docs/).

> Aggiorna entrambi i riferimenti se aggiungi nuove chiavi di traduzione o modifichi la struttura.

## Collegamenti tra versioni di lang-link-2.md
* [lang-link-2.md](../../Lang/docs/lang-link-2.md)
* [lang-link-2.md](../../Lang/docs/lang-link-2.md)
*

### `layouts-and-themes-1.md` — Versione HEAD


### Versione HEAD

# Struttura dei Temi

## Posizionamento Corretto dei Temi

Nel progetto, è fondamentale mantenere una chiara separazione tra moduli funzionali e temi. I temi devono essere posizionati nella directory `Themes`, non nella directory `Modules`.

### Struttura Corretta

```
/laravel/
├── Modules/        # Contiene i moduli funzionali
│   ├── Xot/
│   ├── User/
│   ├── Patient/
│   └── ...
└── Themes/         # Contiene i temi dell'applicazione
    ├── One/        # Tema principale

### `legacy/architecture-rules.md` — Regole Architetturali


# Regole Architetturali

## Principi Fondamentali

1. **No Controller Manuali**
   - Non creare controller manualmente
   - Utilizzare Filament per la gestione del backend
   - Utilizzare Folio per la gestione delle pagine

2. **No Route Manuali**
   - Non modificare `web.php`
   - Non aggiungere route manualmente
   - Lasciare che Filament e Folio gestiscano le rotte

3. **No Middleware Personalizzati**
   - Utilizzare i middleware forniti da Filament e Folio
   - Non creare middleware personalizzati per la gestione delle rotte
   - Utilizzare i middleware di localizzazione forniti da Laravel Localization

### `legacy/bugfix-table-layout-action.md` — Bug Fix: TableLayoutToggleTableAction Access Level Error - 27 Gennaio 2025


# Bug Fix: TableLayoutToggleTableAction Access Level Error - 27 Gennaio 2025

## Problema Identificato

**Errore**: `Symfony\Component\ErrorHandler\Error\FatalError - Internal Server Error`
**Messaggio**: `Access level to Modules\UI\Filament\Actions\Table\TableLayoutToggleTableAction::getCurrentLayout() must be public (as in class Modules\UI\Filament\Actions\Table\HasTableLayout)`

## Causa Radice

La classe `TableLayoutToggleTableAction` aveva due problemi principali:

1. **Import del trait sbagliato**: Stava importando `Modules\UI\Traits\TableLayoutTrait` invece di `Modules\UI\Filament\Actions\Table\TableLayoutTrait`
2. **Classe base errata**: Estendeva `Filament\Actions\Action` invece di `Filament\Tables\Actions\Action`

## Soluzioni Implementate

### 1. Correzione Import Trait

**Prim

### `legacy/filament_dropdown_avatar_usage.md` — Utilizzo dei Componenti Filament Dropdown e Avatar


# Utilizzo dei Componenti Filament Dropdown e Avatar

## Collegamenti correlati
- [README modulo UI](/laravel/Modules/UI/docs/README.md)
- [Utilizzo Componenti Filament](/laravel/Modules/UI/docs/FILAMENT_COMPONENTS_USAGE.md)
- [Architettura Modulare](/docs/architettura-modulare.md)
- [Collegamenti Documentazione](/docs/collegamenti-documentazione.md)

## Panoramica

Questo documento descrive l'implementazione e l'utilizzo dei componenti dropdown e avatar di Filament , con particolare attenzione alla gestione degli utenti e alle azioni correlate.

## Componente Avatar

Il componente `x-filament::avatar` è utilizzato per visualizzare l'immagine del profilo dell'utente. Questo componente accetta diverse proprietà per personalizzare l'aspetto dell'avatar.

### Esempio di Utilizzo dell'Avatar

### `legacy/flags-components.md` — Componenti SVG Bandiere nel Modulo UI


# Componenti SVG Bandiere nel Modulo UI

## Collegamenti correlati
- [Documentazione centrale](/docs/README.md)
- [Collegamenti documentazione](/docs/collegamenti-documentazione.md)
- [Documentazione UI](/laravel/Modules/UI/docs/README.md)
- [Documentazione sezioni](/docs/sections.md)
- [Header: Lingua e Utente](/laravel/Themes/One/docs/sections/HEADER_LANGUAGE_USER_DROPDOWN.md)
- [Implementazione CMS](/laravel/Modules/Cms/docs/sections/HEADER_LANGUAGE_USER_DROPDOWN.md)

## Panoramica

Il modulo UI di Quaeris include una vasta collezione di SVG di bandiere nazionali che possono essere utilizzati come componenti Blade. Questi componenti sono autoregistrati e possono essere facilmente integrati in qualsiasi parte dell'applicazione, incluso il selettore di lingue nell'header.

## Struttura d

### `legacy/mcp-integration.md` — Integrazione dei Server MCP con il Modulo UI


# Integrazione dei Server MCP con il Modulo UI

## Panoramica

Questo documento fornisce linee guida per l'integrazione dei server MCP (Model Context Protocol) con il modulo UI, seguendo le regole di sviluppo e le convenzioni di codice stabilite per i progetti base_predict_fila3_mono.
Questo documento fornisce linee guida per l'integrazione dei server MCP (Model Context Protocol) con il modulo UI, seguendo le regole di sviluppo e le convenzioni di codice stabilite per i progetti base_predict_fila5_mono.

## Server MCP Consigliati

Per il modulo UI, si consigliano i seguenti server MCP:

### 1. Puppeteer

**Scopo**: Automazione del browser per testing, screenshot e interazioni con l'interfaccia utente.

**Casi d'uso**:
- Generazione automatica di screenshot per documentazione
- Testing aut

### `legacy/paths-and-assets.md` — AVVISO IMPORTANTE (2025-05-13)


# AVVISO IMPORTANTE (2025-05-13)

> **ATTENZIONE:** Tutti i componenti UI condivisi (come `logo.blade.php`) devono essere SEMPRE posizionati in `Modules/UI/resources/views/components/ui/` e MAI in `resources/views/components/`. Qualsiasi violazione di questa regola causa errori di rendering, override errati, problemi di modularità e manutenzione.
>
> **Errore riscontrato:** Il componente `logo.blade.php` era stato posizionato erroneamente in `resources/views/components/ui/` invece che in `Modules/UI/resources/views/components/ui/`.
>
> **Causa:** Dimenticanza della regola di modularità Laraxot: tutti i componenti Blade UI condivisi devono essere sempre nel modulo UI, mai nella root Laravel.
>
> **Soluzione:** Seguire SEMPRE la regola documentata qui sotto e aggiornata anche in README.md e

### `manuale-uso-attori.md` — Manuale d'uso per attori — UI

# Manuale d'uso per attori — UI

## Scopo e perimetro

UI fornisce componenti Blade, tema/chrome Filament, tabelle, blocchi, icone,
widget e dati di presentazione. Legge alcuni dati dell'utente autenticato e
preferenze UI, ma non è il modulo che decide identità, ruoli o autorizzazioni.

## Attori e capacità effettive

| Attore | Capacità nel modulo UI |
|---|---|
| Ospite | Può ricevere la resa UI pubblica. `GetUserDataAction` restituisce `null` in assenza di autenticazione; non viene quindi attribuito un profilo UI autenticato. |
| Utente autenticato | La UI può mostrare nome, email, avatar, primo ruolo e permessi restituiti dall'azione dati utente. Può usare le preferenze esposte dal tema, come il cambio modalità scura quando abilitato. |
| Utente in gruppo/ruolo | N/A come capacità di d

### `merge-conflict-markers-committed.md` — Marker di merge committati nel modulo UI


# Marker di merge committati nel modulo UI

> `phpstan analyse Modules` si fermava a **6 errori `phpstan.parse`** senza analizzare
> nulla: `Syntax error, unexpected T_SL`. `T_SL` è l'operatore `<<`, cioè l'inizio di
> `<<<<<<< HEAD`. Nove file del modulo `UI` erano stati committati con i marker di
> conflitto dentro.
## Come si riconosce
Un errore `phpstan.parse` **non è ignorabile** e blocca il resto dell'analisi. Se il
messaggio cita `T_SL` o `unexpected EOF`, cerca i marker prima di qualsiasi altra ipotesi:
```bash
cd laravel && git grep -ln '^<<<<<<< ' -- 'Modules/**/*.php'
```
## I nove file e il criterio applicato
| File | Le due varianti | Criterio |
|---|---|---|
| `Blocks/Navigation.php`, `Blocks/Page.php`, `Blocks/Slider.php` | `getFormSchema` vs `getFormSchemaOld` | **`getForm

### `module-ui.md` — Modulo UI


# Modulo UI

## Informazioni Generali
- **Nome**: `laraxot/module_ui_fila3`
- **Descrizione**: Modulo per la gestione dell'interfaccia utente
- **Namespace**: `Modules\UI`
- **Repository**: https://github.com/laraxot/module_ui_fila5.git

- **Repository**: https://github.com/laraxot/module_ui_fila3.git

- **Nome**: `laraxot/module_ui_fila5`
- **Descrizione**: Modulo per la gestione dell'interfaccia utente
- **Namespace**: `Modules\UI`
- **Repository**: https://github.com/laraxot/module_ui_fila5.git

## Service Providers
1. `Modules\UI\Providers\UIServiceProvider`
2. `Modules\UI\Providers\Filament\AdminPanelProvider`

### `multi-org-sync-laraxot-provtv.md` — Sincronizzazione multi-organizzazione (laraxot + provtv)


# Sincronizzazione multi-organizzazione (laraxot + provtv)

## Cosa è stato fatto

Questo repository è tracciato da due remote GitHub (`laraxot` = org upstream canonica,
`provtv` = org operativa del progetto ptvx). Il 2026-07-21 è stata eseguita una
sincronizzazione completa seguendo `bashscripts/tools/prompts/02-gitmodules-sync.md`:
fetch di tutti i remote, quality gates (PHPStan L10, PHPMD), risincronizzazione dopo ogni modifica.

## Problemi riscontrati e risolti

- **Clone shallow**: il repo era stato clonato con storia troncata, causando push
  respinti (`did not receive expected object`). Fix: `git fetch --unshallow` su tutti i remote.
- **Storie scollegate ("unrelated histories")**: alcuni repo avevano un branch `dev`
  remoto rigenerato senza antenato comune con la storia locale.

### `naming-conventions-1.md` — Collegamenti tra versioni di naming-conventions.md


## Collegamenti tra versioni di naming-conventions.md
* [naming-conventions.md](../../../../docs/naming-conventions.md)
* [naming-conventions.md](../../Xot/docs/naming-conventions.md)
* [naming-conventions.md](../../Patient/docs/naming-conventions.md)

### `naming-rules-1.md` — Regole di Naming nei Moduli


# Regole di Naming nei Moduli

## Regola: No Nomi Specifici dell'Applicazione

### Motivazione
I moduli devono essere generici e riutilizzabili. L'uso di nomi specifici dell'applicazione (come "il progetto") nella documentazione dei moduli:
1. Riduce la riutilizzabilità del modulo
2. Crea accoppiamento stretto con l'applicazione specifica
3. Rende più difficile il riutilizzo in altri progetti
4. Viola il principio di modularità

### Esempi

❌ **Non Corretto**:
```md
# Design System il progetto
Il design system di il progetto definisce...
```

### `navigation-components-1.md` — Componenti di Navigazione


# Componenti di Navigazione

## Indice
- [Panoramica](#overflow-history-551bb2d4b6-panoramica)
- [Componenti Disponibili](#overflow-history-551bb2d4b6-componenti-disponibili)
- [Gestione dell'Autenticazione](#gestione-dellautenticazione)
- [Localizzazione](#localizzazione)
- [Best Practices](#best-practices)

## Panoramica

Questo documento descrive l'utilizzo corretto dei componenti di navigazione , con particolare attenzione alla gestione condizionale dell'autenticazione e alla localizzazione.

## Componenti Disponibili

### Componenti di Navigazione Principali

- `<x-blocks.navigation.user-dropdown>` - Dropdown utente (visualizzato solo per utenti autenticati)
- `<x-blocks.navigation.login-buttons>` - Pulsanti di login/registrazione (visualizzati solo per utenti non autenticati)

### `on-demand-pattern.md` — On-Demand Pattern — Module **UI**


# On-Demand Pattern — Module **UI**

**Fonte canonica**: [../../docs/wiki/rules/on-demand-pattern.md](../../docs/wiki/rules/on-demand-pattern.md)

## Principio

Questo module segue il **pattern on-demand** per rules, skills, commands e memories:

- ✅ **Vivono solo nel wiki** — ../../docs/wiki/
- ✅ **Caricati on-demand** — via trigger map o `qmd search`
- ❌ **NON pre-caricati** — mai embeddare nei bootstrap files
- ❌ **Nessuna duplicazione** — wiki = sorgente di verità unica

## Perché On-Demand?

1. **Contesto minimo** — Carico solo le regole pertinenti al task corrente
2. **Token efficient** — Nessun carico inutile all'avvio (~50K → ~2K token)
3. **Scalabile** — Aggiungere nuove rules non richiede modifiche ai bootstrap
4. **Manutenibile** — Una sola fonte di verità (wiki)

### `overview-extended.md` — 🎨 **UI Module** - Sistema Avanzato Componenti Interfaccia


# 🎨 **UI Module** - Sistema Avanzato Componenti Interfaccia

[![Laravel 12.x](https://img.shields.io/badge/Laravel-12.x-red.svg)](https://laravel.com/)
[![Filament 3.x](https://img.shields.io/badge/Filament-3.x-blue.svg)](https://filamentphp.com/)
[![PHPStan level 10](https://img.shields.io/badge/PHPStan-Level%209-brightgreen.svg)](https://phpstan.org/)
# 🎨 **UI Module** - Sistema Avanzato Componenti Interfaccia

[![Laravel 12.x](https://img.shields.io/badge/Laravel-12.x-red.svg)](https://laravel.com/)
[![Filament 4.x](https://img.shields.io/badge/Filament-3.x-blue.svg)](https://filamentphp.com/)
[![PHPStan Level 9](https://img.shields.io/badge/PHPStan-Level%209-brightgreen.svg)](https://phpstan.org/)
[![PHPStan Level 9](https://img.shields.io/badge/PHPStan-Level%209-brightgreen.svg)](htt

### `paths-and-assets-1.md` — AVVISO IMPORTANTE (2025-05-13)


# AVVISO IMPORTANTE (2025-05-13)

> **ATTENZIONE:** Tutti i componenti UI condivisi (come `logo.blade.php`) devono essere SEMPRE posizionati in `Modules/UI/resources/views/components/ui/` e MAI in `resources/views/components/`. Qualsiasi violazione di questa regola causa errori di rendering, override errati, problemi di modularità e manutenzione.
>
> **Errore riscontrato:** Il componente `logo.blade.php` era stato posizionato erroneamente in `resources/views/components/ui/` invece che in `Modules/UI/resources/views/components/ui/`.
>
> **Causa:** Dimenticanza della regola di modularità Laraxot: tutti i componenti Blade UI condivisi devono essere sempre nel modulo UI, mai nella root Laravel.
>
> **Soluzione:** Seguire SEMPRE la regola documentata qui sotto e aggiornata anche in README.md e

### `patterns.md` — UI — Decisioni Architetturali e Patterns


# UI — Decisioni Architetturali e Patterns

> **Scopo**: Raccogliere decisioni architetturali, workflow core, e anti-pattern da evitare nel modulo UI.

## 🎯 Decisioni Architetturali Fondamentali

### 1. Blade Components con Prefisso x-ui::ui.

**Decisione**: Tutti i Blade components devono usare il prefisso `x-ui::ui.` per distinguerli da componenti Filament e package third-party.

**Motivo**:
- Evita collisioni di naming con Filament native components
- Rende evidente l'origine del componente (UI module)
- Facilita namespace organization e discovery

**Implementazione**:

```blade
<!-- ✅ CORRETTO: Prefisso x-ui::ui. -->

### `performance-optimization.md` — Performance Optimization — Module **UI**


# Performance Optimization — Module **UI**

## Ottimizzazioni Applicate

### 1. On-Demand Loading (principale)

**Prima**: Bootstrap caricava tutte le rules (50K+ token)
**Dopo**: Carico solo what's needed (~2K startup)

\`\`\`diff
- 150+ rules embeddate in AGENTS.md
+ 0 rules embeddate — tutte on-demand
\`\`\`

### 2. Cache Esterna al Repo

\`\`\`diff
- .cache/ (8KB nel repo)
+ ~/.cache/qmd-cache/ (fuori da git)

### `philosophy-dev-rules.md` — UI Module Philosophy


# UI Module Philosophy

Reusable components, design system, and patterns for Filament, Folio, and Volt across all 47 modules.

## First Principle

> **One component library, infinite uses. Filament for admin, Folio+Volt for public, DRY everywhere.**

UI components are shared, not reinvented per module. Patterns are consistent. Base classes from Xot are extended, not bypassed.

## The Rules

### 1. Xot-First Components, Never Filament Direct

All UI components extend Xot base classes:
```php
// Resources
class MyResource extends XotBaseResource { }

### `phpmd-improvements.md` — Miglioramenti PHPMD e PHP Insights - Modulo UI - Aggiornamento Finale


# Miglioramenti PHPMD e PHP Insights - Modulo UI - Aggiornamento Finale

## Riepilogo Correzioni Completate

### Problemi Critici Risolti

#### 1. CyclomaticComplexity Ridotta

**IconStateColumn::configureIconCallbacks()**: Da 10 → <10
- Estratta logica in metodi separati:
  - `getIconFromState()`
  - `getColorFromState()`
  - `getLabelFromState()`

**GetAllIconsAction::execute()**: Da 10 → <10
- Estratta logica in metodi separati:
  - `extractIconsFromFactory()`
  - `processIconSets()`
  - `extractIconsFromSet()`

### `phpstan-error-analysis-strategy.md` — Strategia Correzione Errori PHPStan - RadioBadge.php


# Strategia Correzione Errori PHPStan - RadioBadge.php

**File**: `app/Filament/Forms/Components/RadioBadge.php`
**Errori**: 3

## 🔍 Analisi Approfondita Errori

### Errore #1: PHPDoc Parse Error (Line 24)

**Messaggio PHPStan**:
```
PHPDoc tag @return has invalid value
(BackedEnum&HasColor&HasIcon|null): Unexpected token "|", expected TOKEN_OTHER at offset 94
```

**Codice Attuale**:
```php
/**
 * Get enum value from string value.

### `phpstan-error-analysis.md` — Analisi Errori PHPStan - Modulo UI


# Analisi Errori PHPStan - Modulo UI

**Modulo**: UI
**Livello PHPStan**: max
**Status**: ✅ Corretto (0 errori)

## 📊 Risultati PHPStan

**Comando eseguito**: `./vendor/bin/phpstan analyse Modules/UI --memory-limit=-1`
**Livello**: max
**File con errori**: `app/Filament/Forms/Components/RadioBadge.php`
**Errori totali**: 0 (dopo correzione)

## 🔍 Errori Risolti

### Errore #1: PHPDoc Parse Error (Line 24) ✅

**Problema**: Sintassi PHPDoc non valida `BackedEnum&HasColor&HasIcon|null`

### `phpstan-fixes_2.md` — phpstan-fixes_2


See canonical documentation: ../../../Themes/docs/shared-components/phpstan-fixes-2.md

### `phpstan-level-10-cleanup.md` — PHPStan Level 10 Cleanup Session - [DATE]


# PHPStan Level 10 Cleanup Session - [DATE]

## Executive Summary

- Session precedente ([DATE]): ✅ zero errori PHPStan Level 10.
- Nuova esecuzione ([DATE]): ⚠️ rilevato 1 parse error in `UI/app/Filament/Blocks/Title.php` (`unexpected EOF`).
- Obiettivo attuale: ripristinare il blocco Title seguendo le specifiche documentate in `./index.md` e `./core/architecture.md`, quindi rilanciare `phpstan`.

**Metriche aggiornate**:
- **Starting errors (nuova run)**: 1 parse error
- **Final errors**: da risolvere
- **Files impattati**: `Blocks/Title.php`
- **Azioni richieste**: ricostruire blocco, aggiungere test snapshot

### Bloccante attuale

- **File**: `UI/app/Filament/Blocks/Title.php`
- **Errore**: `Syntax error, unexpected EOF on line 23`
- **Contesto**: blocco utilizzato nei layout descrit

### `phpstan-level-10-compliance.md` — PHPStan Level 10 Compliance - UI Module


# PHPStan Level 10 Compliance - UI Module

**Ultimo aggiornamento**: [DATE]
**Status**: ✅ Completamente conforme a PHPStan Level 10

## 📊 Stato Corrente
- **Errori PHPStan**: 0
- **Livello analisi**: Level 10 (massimo)
- **Data ultima verifica**: [DATE]

## 🔧 Correzioni Applicate

### 1. Instanceof Sempre Vero
**Problema**: Controllo instanceof tra stessa classe sempre vero
- **File corretto**: `app/Filament/Tables/Columns/SelectStateColumn.php`
- **Errore**: `instanceof.alwaysTrue`
- **Soluzione**: Rimosso controllo ridondante

```php

### `phpstan-level10-bugfixes-comprehensive.md` — PHPStan Level 10 Comprehensive Bugfixes


# PHPStan Level 10 Comprehensive Bugfixes

## Problema Generale
Errori PHPStan Level 9+ rilevati durante la scansione multi-modulo: Media, <nome progetto>, , UI, Xot.
Errori PHPStan Level 9+ rilevati durante la scansione multi-modulo: Media, <nome progetto>, <nome progetto>, UI, Xot.
Errori PHPStan Level 9+ rilevati durante la scansione multi-modulo: Media, <nome progetto>, , UI, Xot.
Errori PHPStan Level 9+ rilevati durante la scansione multi-modulo: Media, <nome progetto>, <nome progetto>, UI, Xot.
Errori PHPStan Level 9+ rilevati durante la scansione multi-modulo: Media, <nome progetto>, , UI, Xot.
Errori PHPStan Level 9+ rilevati durante la scansione multi-modulo: Media, <nome progetto>, <nome progetto>, UI, Xot.

## Moduli Interessati e Correzioni

### 🟢 **Media Module** - S3 Actions

### `phpstan-namespace-correction.md` — Correzione Namespace nel Modulo UI


# Correzione Namespace nel Modulo UI

## Problema Identificato
L'analisi PHPStan ha rilevato un errore nel namespace del modulo UI. Il namespace attuale è:
```php
namespace Modules\UI\app\Actions;
```

Mentre dovrebbe essere:
```php
namespace Modules\UI\Actions;
```

## Analisi dell'Errore

### Struttura Corretta dei Namespace
In un'applicazione Laravel modulare, la struttura dei namespace dovrebbe seguire questa convenzione:
```
Modules\{NomeModulo}\{TipoComponente}

### `phpstan-patterns.md` — PHPStan Level 10 - Pattern Riutilizzabili


# PHPStan Level 10 - Pattern Riutilizzabili

> **Modulo**: UI
> **Scopo**: Pattern pratici per raggiungere PHPStan Level 10 senza compromessi
> **Filosofia**: DRY + KISS - Pattern semplici, riutilizzabili, focalizzati sul PERCHÉ

---

## 🎯 Perché Questi Pattern

### Business Logic

**Type Safety = Meno Bug in Production**

Ogni `@phpstan-ignore` è un potenziale bug nascosto. PHPStan Level 10 garantisce che:
- Il codice fa ciò che dichiara di fare
- Gli errori sono catturati a compile-time, non a runtime
- Il refactoring è sicuro e affidabile
- L'IDE fornisce autocompletion accurato

### `phpstan-property-exists-elimination.md` — PHPStan Property Exists Elimination - UI Module


# PHPStan Property Exists Elimination - UI Module

## Overview
Documentazione della correzione dell'anti-pattern `property_exists()` nel modulo UI.

## Critical Rule Applied

### ❌ ANTI-PATTERN: property_exists()
```php
// SBAGLIATO - Non funziona con Eloquent magic properties
if (property_exists($model, 'attribute')) {
    $value = $model->attribute; // $value sarà sempre null/undefined
}
```

### ✅ CORRECT: isset() per Eloquent
```php
// CORRETTO - Rispetta __isset() magic method
if (isset($model->attribute)) {

### `phpstan-radio-badge-fix-1.md` — Correzione Errori PHPStan - RadioBadge.php


# Correzione Errori PHPStan - RadioBadge.php

## Data Aggiornamento
2025-01-27

## File Modificato
`Modules/UI/app/Filament/Forms/Components/RadioBadge.php`

## Errori PHPStan Risolti

### 1. **PHPDoc tag @return con sintassi non valida**
- **Errore**: `PHPDoc tag @return has invalid value (null|BackedEnum&HasColor): Unexpected token "&"`
- **Causa**: Sintassi non corretta per l'intersezione di tipi in PHPDoc
- **Soluzione**: Corretta la sintassi PHPDoc per includere entrambe le interfacce

### 2. **Metodo senza tipo di ritorno**
- **Errore**: `Method getEnumValue() has no return type specified`
- **Causa**: Metodo `getEnumValue()` mancava del tipo di ritorno
- **Soluzione**: Aggiunto tipo di ritorno `?BackedEnum`

### `phpstan-radio-badge-fix.md` — Correzione Errori PHPStan - RadioBadge.php


# Correzione Errori PHPStan - RadioBadge.php

## Data Aggiornamento
[DATE]

## File Modificato
`Modules/UI/app/Filament/Forms/Components/RadioBadge.php`

## Errori PHPStan Risolti

### 1. **PHPDoc tag @return con sintassi non valida**
- **Errore**: `PHPDoc tag @return has invalid value (null|BackedEnum&HasColor): Unexpected token "&"`
- **Causa**: Sintassi non corretta per l'intersezione di tipi in PHPDoc
- **Soluzione**: Corretta la sintassi PHPDoc per includere entrambe le interfacce

### 2. **Metodo senza tipo di ritorno**
- **Errore**: `Method getEnumValue() has no return type specified`
- **Causa**: Metodo `getEnumValue()` mancava del tipo di ritorno
- **Soluzione**: Aggiunto tipo di ritorno `?BackedEnum`

### `phpstan-roadmap.md` — PHPStan Roadmap - UI Module


# PHPStan Roadmap - UI Module

> **Date**: [DATE]
> **Status**: ✅ Fully Compliant (Level 10)
> **Errors**: 0

## Current Status
The **UI** module is fully compliant with PHPStan Level 10. No errors were reported in the latest analysis.

## Maintenance Strategy
1.  **Strict Typing**: Ensure all new code uses strict types (`declare(strict_types=1);`).
2.  **Regular Checks**: Run PHPStan before every commit.
3.  **Documentation**: Keep PHPDocs up-to-date for complex types.

## Future Goals
- Maintain 0 errors.
- Periodic review of ignored errors (if any exist in `phpstan.neon`, though none should).

### `phpstan-status.md` — PHPStan Status — UI Module


# PHPStan Status — UI Module

## Current Status: PASSED

- **Level**: max (root `laravel/phpstan.neon`)
- **Errors**: **0**
- **Last Checked**: 2026-11-16
- **Story**: [stories/0026-phpstan-modules-zero.story.md](stories/0026-phpstan-modules-zero.story.md)

## Measure

```bash
cd laravel && php -d memory_limit=2G ./vendor/bin/phpstan analyse Modules/UI
# [OK] No errors
```

Inventario di partenza swarm: 112 `file_errors` → 0.

## Perché

### `phpstan.md` — phpstan


See canonical documentation: ../../../Themes/docs/shared-components/phpstan.md

### `phpstan_corrections_summary.md` — phpstan_corrections_summary


See canonical documentation: ../../../Themes/docs/shared-components/phpstan-corrections.md

### `phpstan_fixes.md` — Contenuto unito da `phpstan_fixes.md`


See canonical documentation: ../../../Themes/docs/shared-components/phpstan-fixes_1.md

---

## Contenuto unito da `phpstan_fixes.md`

# Correzioni PHPStan - Modulo UI

Questo documento traccia gli errori PHPStan identificati nel modulo UI e le relative soluzioni implementate.

## Errori Risolti - Gennaio 2025

### 1. Property Access Issues - IconStateSplitColumn

**Problema**: Accesso a proprietà su oggetti potenzialmente null.

**Errore PHPStan**:

```text

### `ponytail-audit-over-engineering.md` — Ponytail audit — UI (over-engineering)


# Ponytail audit — UI (over-engineering)

**Ultimo run:** 2026-07-01
**Modulo:** design system, componenti Filament/Blade condivisi.
**Hub:** [../../../../docs/audit/ponytail-audit.md](../../../../docs/audit/ponytail-audit.md)
**Remediation:** [../../../../docs/project/ponytail-audit-remediation.md](../../../../docs/project/ponytail-audit-remediation.md)
**GitHub monorepo:** [Issue #221](https://github.com/laraxot/base_predict_fila5/issues/221) · [Discussion #222](https://github.com/laraxot/base_predict_fila5/discussions/222) · [Discussion #228](https://github.com/laraxot/base_predict_fila5/discussions/228)

## Findings

| # | Tag | Cosa | Sostituzione | Path | Stato |
|---|-----|------|--------------|------|-------|
| UI0 | `delete` | Layer Map/Geocoding speculativo (contratto + `N

### `project-structure.md` — Project Structure — Module **UI**


# Project Structure — Module **UI**

## Directory Structure

\`\`\`
./laravel/Modules/UI/docs/
├── wiki/                          # Knowledge base locale (LLM Wiki)
│   ├── index.md                  # Master catalog
│   ├── log.md                    # Activity log
│   ├── concepts/                 # Topic/theme pages
│   ├── entities/                 # Organization/person pages
│   ├── rules/                    # ⚠️ 151+ regole progettuali
│   │   ├── 00-INDEX.md          # Indice regole
│   │   ├── 00-TRIGGER_MAP.md    # Trigger map (link a globale)
│   │   └── *.md                 # Regole specifiche modulo
│   ├── skills/                   # Skill progettuali
│   │   ├── index-2.md
│   │   └── *.md
│   ├── commands/                 # Comandi progettuali

### `psr4-fix-implementation-plan.md` — 🔧 PSR-4 Fix Implementation Plan - UI Module


# 🔧 PSR-4 Fix Implementation Plan - UI Module

**Modulo**: UI
**Tipo Fix**: Namespace correction (Modules\Notify → Modules\UI)

---

## 📊 Analisi Completa File Affetti

### File UI con Namespace Errato (11 totali)

Tutti in `Modules/UI/app/Filament/Forms/Components/`:

| # | File | Riga | Namespace Attuale (ERRATO) | Namespace Corretto |
|---|------|------|----------------------------|-------------------|
| 1 | `Children.php` | 10 | `Modules\Notify\Filament\Forms\Components` | `Modules\UI\Filament\Forms\Components` |
| 2 | `IconPicker.php` | 10 | `Modules\Notify\Filament\Forms\Components` | `Modules\UI\Filament\Forms\Components` |
| 3 | `InlineDatePicker.php` | 10 | `Modules\Notify\Filament\Forms\Components` | `Modules\UI\Filament\Forms\Components` |
| 4 | `ParentSelect.php` | 10 | `Modul

### `psr4-namespace-violations.md` — 🚨 PSR-4 Namespace Violations - UI Module


# 🚨 PSR-4 Namespace Violations - UI Module

**Data Scoperta**: Dicembre 15, 2025
**Severity**: CRITICA
**Impact**: Autoload fallito, classi non caricabili
**Status**: 🔴 Da risolvere

---

## 📋 Problema Rilevato

Durante `composer dumpautoload -o`, rilevate **11 classi** nel modulo UI con **namespace errato**:

```
Class Modules\Notify\Filament\Forms\Components\ParentSelect
  located in ./Modules/UI/app/Filament/Forms/Components/ParentSelect.php
  does not comply with psr-4 autoloading standard
  (rule: Modules\UI\ => ./Modules/UI/app). Skipping.
```

### `public-resources-management-1.md` — Gestione delle Risorse Pubbliche


# Gestione delle Risorse Pubbliche

## Indice
- [Panoramica](#panoramica)
- [Struttura delle Cartelle](#struttura-delle-cartelle)
- [Tipi di Risorse](#tipi-di-risorse)
- [Best Practices](#best-practices)
- [Esempi di Utilizzo](#esempi-di-utilizzo)

## Panoramica

Questo documento descrive la corretta gestione delle risorse pubbliche (immagini, CSS, JavaScript, ecc.) , con particolare attenzione alla struttura delle cartelle e alle best practices da seguire.

## Struttura delle Cartelle

La struttura corretta per le risorse pubbliche  è la seguente:

```

### `redundancy-audit-.md` — UI redundancy audit 2026-05-21


# UI redundancy audit 2026-05-21

High-risk findings:
- Config files exist in both `Config/` and `config/`, including `config.php`, `laravel-localization.php`, and `laravellocalization.php`.
- Many UI components are byte-identical with `Modules/User`, including `button`, `modal`, `input`, `checkbox`, `badge`, `link`, `nav-link`, `text-link`, `placeholder`, and marketing/layout components.
- Block stats are duplicated under both `archived/` and `superseded/`.
- Docs have case-only duplicates such as `ARCHITECTURE.md` and `architecture.md`, plus duplicate index variants.

- Docs have case-only duplicates such as `architecture.md` and `architecture.md`, plus duplicate index variants.

Risk:
- UI should be the shared owner. Duplicating primitives in User makes fixes diverge.
- `Config/` vs `c

### `redundancy-audit.md` — UI redundancy audit 2026-05-21


# UI redundancy audit 2026-05-21

High-risk findings:
- Config files exist in both `Config/` and `config/`, including `config.php`, `laravel-localization.php`, and `laravellocalization.php`.
- Many UI components are byte-identical with `Modules/User`, including `button`, `modal`, `input`, `checkbox`, `badge`, `link`, `nav-link`, `text-link`, `placeholder`, and marketing/layout components.
- Block stats are duplicated under both `archived/` and `superseded/`.
- Docs have case-only duplicates such as `architecture-2.md` and `architecture.md`, plus duplicate index variants.

- Docs have case-only duplicates such as `architecture.md` and `architecture.md`, plus duplicate index variants.

Risk:
- UI should be the shared owner. Duplicating primitives in User makes fixes diverge.
- `Config/` vs

### `roadmap/2025-q4-roadmap.md` — UI Module Roadmap (2025 Q4)


# UI Module Roadmap (2025 Q4)

## Vision & Scope
- Provide reusable UI components and Filament integrations aligned with Laraxot rules and design system.

## Key Outcomes
- PHPStan 0 errors in `Modules/UI/`
- Filament v4 migration complete (forms, tables, widgets)
- Theme integration clear: assets, Blade components, translations

## Milestones
- [ ] Audit Filament v4 changes in components/pages
- [ ] Replace labels with translations (expanded structure)
- [ ] Optimize icons/assets; document in `docs/paths_and_assets.md`
- [ ] Strengthen tests for critical widgets

## Acceptance Criteria
- No direct Filament base class extensions
- `getFormSchema()` used consistently

### `roadmap/archive/component-system.md` — Sistema Componenti UI

# Sistema Componenti UI

## 📊 Stato Implementazione
Completamento: 35%

## 🎯 Obiettivi
1. Creare un sistema di componenti tipizzato e riutilizzabile
2. Garantire consistenza visiva e comportamentale
3. Migliorare la developer experience
4. Ottimizzare le performance di rendering

## 🤔 Sfide di Design

### 1. Tipizzazione Componenti
- Necessità di mantenere type safety tra props e rendering
- Gestione stati complessi nei componenti dinamici
- Validazione props a runtime

### 2. Theming System
- Integrazione con il sistema di temi

### `roadmap/archive/form-component.md` — Form Component

# Form Component

## 📊 Stato Implementazione
Completamento: 45%

## 🎯 Obiettivi
1. Creare un form builder tipizzato e flessibile
2. Integrare validazione lato client e server
3. Supportare form dinamici e nested
4. Ottimizzare la UX con feedback immediato

## 🤔 Sfide di Design

### 1. Type Safety
- Validazione input tipizzata
- Gestione form nidificati
- Type inference per campi dinamici

### 2. Validazione
- Sincronizzazione client/server

### `roadmap/archive/theme-system.md` — Sistema di Theming

# Sistema di Theming

## 📊 Stato Implementazione
Completamento: 40%

## 🎯 Obiettivi
1. Sistema di theming flessibile e tipizzato
2. Supporto per temi multi-tenant
3. Dark/Light mode automatico
4. Customizzazione component-level

## 🤔 Sfide di Design

### 1. Theme Configuration
- Gestione gerarchica dei temi
- Override per tenant specifici
- Tipizzazione configurazioni

### 2. Runtime Theming
- Switch tema dinamico

### `roadmap/q4-roadmap.md` — UI Module Roadmap (2025 Q4)


# UI Module Roadmap (2025 Q4)

## Vision & Scope
- Provide reusable UI components and Filament integrations aligned with Laraxot rules and design system.

## Key Outcomes
- PHPStan 0 errors in `Modules/UI/`
- Filament v4 migration complete (forms, tables, widgets)
- Theme integration clear: assets, Blade components, translations

## Milestones
- [ ] Audit Filament v4 changes in components/pages
- [ ] Replace labels with translations (expanded structure)
- [ ] Optimize icons/assets; document in `docs/paths-and-assets-2.md`
- [ ] Strengthen tests for critical widgets

## Acceptance Criteria
- No direct Filament base class extensions
- `getFormSchema()` used consistently

### `roadmap/roadmap.md` — UI Module Roadmap (2025 Q4)


# UI Module Roadmap (2025 Q4)

## Vision & Scope
- Provide reusable UI components and Filament integrations aligned with Laraxot rules and design system.

## Key Outcomes
- PHPStan 0 errors in `Modules/UI/`
- Filament v4 migration complete (forms, tables, widgets)
- Theme integration clear: assets, Blade components, translations

## Milestones
- [ ] Audit Filament v4 changes in components/pages
- [ ] Replace labels with translations (expanded structure)
- [ ] Optimize icons/assets; document in `docs/paths-and-assets-2.md`
- [ ] Strengthen tests for critical widgets

## Acceptance Criteria
- No direct Filament base class extensions
- `getFormSchema()` used consistently

### `roadmap-and-issues.md` — UI Module - Roadmap, Issues & Optimization


# UI Module - Roadmap, Issues & Optimization

**Modulo**: UI (User Interface Components)
**Data Analisi**: 1 Ottobre 2025
**Maintainer**: Laraxot Core Team
**Status PHPStan**: ✅ 0 errori (level 10)

---

## 📊 STATO ATTUALE

### Completezza Funzionale: 95%

| Area | Completezza | Note |
|------|-------------|------|
| Blade Components | 100% | 50+ componenti |
| Filament Widgets | 100% | Dashboard widgets |
| Form Components | 95% | Custom inputs |
| Layouts | 100% | Multiple layouts |

### `roadmap-miglioramenti.md` — UI — cosa migliorerei se questo modulo fosse mio per un mese


# UI — cosa migliorerei se questo modulo fosse mio per un mese

> I numeri misurati sono in [`docs/cosa-migliorare.md`](cosa-migliorare.md),
> rilevati da un'altra sessione il 2026-09-01: PHPStan 0, PHPMD `app/` **67**,
> Code 91.8, Arch 92.9, 290 casi test. Questo file non rimisura: legge quei
> numeri e ci mette sopra la lente.

107 file in `app/`, due dipendenze runtime (icone: FontAwesome, Heroicons),
`require-dev` completamente vuoto e **nessun `phpstan.neon` proprio**. UI è
il modulo "solo presentazione" per definizione architetturale del progetto
(vedi la memoria "componente nel modulo del suo dominio" — se un componente
UI serve solo un dominio specifico, non appartiene qui). Eppure ha 8
`dd()`/`dddx()` e 4 `@phpstan-ignore` per 107 file: una densità di debito
per-file più alta di

### `roadmap.md` — UI Module - Complete Roadmap 2026


# UI Module - Complete Roadmap 2026

**Generated**: 2026-01-02
**Status**: Component Library & Design System
**Methodology**: Super Mucca (DRY + KISS + Deep Understanding)
**PHPStan Level**: 10 ✅ (0 errors)

---

## 🎯 **MODULE IDENTITY**

### **Domain**: Component Library & Design System
### **Purpose**: Unified UI/UX layer for all modules through Filament extensions
### **Philosophy**: "Extend without replacing, reuse without duplicating"

**Core Mission**: Provide a comprehensive, reusable component library that extends Filament v4 capabilities while maintaining consistency, accessibility, and developer happiness across all 17 modules.

---

### `selectstatecolumn-confirmation-modal_1.md` — selectstatecolumn-confirmation-modal_1


See canonical documentation: ../../../Themes/docs/shared-components/selectstatecolumn-confirmation-modal-1.md

### `spatie-media-library-migration-1.md` — Migrazione da FileUpload a Spatie Media Library


# Migrazione da FileUpload a Spatie Media Library

## 🌍 Analisi Multidimensionale della Migrazione

### **Filosofia & Spiritualità**
- **Evoluzione Paradigmatica**: Passaggio da gestione **atomistica** (FileUpload singoli) a gestione **sistemica** (Media Library ecosystem)
- **Humilitas Technologica**: Riconoscere la superiorità di soluzioni specializzate mature
- **Zen del Non-Agire**: Wu wei - non combattere contro l'ecosistema, fluire con esso

### **Economia & Sostenibilità**
- **ROI Esponenziale**: Riduzione drammatica dei costi di manutenzione
- **Debito Tecnico**: Eliminazione di custom implementations fragili
- **Economia Circolare**: Riuso di componenti testati e ottimizzati
- **Efficienza Energetica**: Codice più performante = minor consumo server

### **Biologia & Chimica del C

### `standards/auth-form-standards.md` — Standard Form di Autenticazione


# Standard Form di Autenticazione

## Principi di Design

### Layout
- I form di autenticazione devono essere centrati sia orizzontalmente che verticalmente
- Utilizzare una larghezza massima appropriata per garantire leggibilità
- Mantenere una gerarchia visiva chiara con spaziatura consistente

### Container
```html
<div class="min-h-screen flex flex-col justify-center py-12 sm:px-6 lg:px-8">
  <div class="sm:mx-auto sm:w-full sm:max-w-md">
    <!-- Logo o intestazione -->
  </div>

  <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
    <div class="bg-white py-8 px-4 shadow sm:rounded-lg sm:px-10">
      <!-- Form -->

### `stories/0022-ui-phpstan-fix.story.md` — Story: UI PHPStan fix


# Story: UI PHPStan fix

## Story

Come owner UI, voglio che `Modules/UI` sia PHPStan-green (0 errori reali) seguendo il
workflow "PHPStan zero" (`bashscripts/docs/prompts/03-quality-gates.md`), senza ignore,
baseline, o modifiche a `phpstan.neon`.

## Baseline (2026-09-07, sessione corrente)

All'avvio sessione il modulo aveva gia' un working tree condiviso con WIP non mio: 7 file
in `app/Filament/Blocks/` (`Category.php`, `Contact.php`, `Image.php`, `Navigation.php`,
`Page.php`, `Post.php`, `Slider.php`) con `getFormSchema()` convertito da
`public static function` a `public function`, allineandosi alla convenzione repo-wide
(`$this->getFormSchema()`, usata in `XotBaseResource`, `XotBasePage`, `XotBaseWidget`,
`XotBaseRelationManager`). Nessun claim attivo trovato in `docs/rendicontazione/chat/INDEX.md`

### `stories/0026-ui-merge-conflict-resolution.story.md` — 19.UI: risoluzione dei marker del merge HEAD vs laraxot/dev


# 19.UI: risoluzione dei marker del merge HEAD vs laraxot/dev

**Fase BMAD:** Docs/Review (chiusura del merge, verifica, tracciamento followups)
**Story ID:** 19.UI-merge-conflict-resolution
**Stato:** done (risoluzione); followups aperti elencati sotto
**Precedenti dello stesso problema:** [5.8](./0021-merge-conflict-markers-cleanup.story.md), [5.12](./0020-merge-markers-regressione-c89696dc.story.md)

## Problema

Il commit `e7e667b11` (7 ottobre 2026) ha portato nel repository un merge `HEAD` contro `laraxot/dev` con marker di conflitto non risolti. Nel modulo UI i file con marker erano **507 file PHP** (codice, lang, view Blade, test) e **7 file `.md`**. PHPStan non poteva analizzare i file con marker (`phpstan.parse`) e le regole di agnosticismo e le traduzioni erano a rischio.

## Re

### `stories/0029-ui-sync-marker-repair.story.md` — 20.UI: marker del sync `laraxot/dev` nei nove file PHP di `app/`


# 20.UI: marker del sync `laraxot/dev` nei nove file PHP di `app/`

**Fase BMAD:** Dev/Review (risoluzione e verifica; nessun codice nuovo)
**Stato:** done per i file PHP; restano aperti i punti sotto "Fuori scope"
**Precedenti:** [19](./0026-ui-merge-conflict-resolution.story.md), [5.12](./0020-merge-markers-regressione-c89696dc.story.md)

## Obiettivo

`cd laravel && ./vendor/bin/phpstan analyse Modules` non partiva: `phpstan.parse` su ogni file con
`<<<<<<<`/`>>>>>>>`. Il sync `bashscripts/git/subtrees/merge_remote_repo_2.sh` (merge di `laraxot/dev` nel
modulo, poi `commit -am .`) li aveva committati, spesso annidati. In `UI` erano nove file in `app/`.
Obiettivo: ogni file torna a fare quello per cui esiste, senza scegliere un lato per abitudine.

## Risoluzione per file

| File | Scopo

### `stories/0020-merge-markers-regressione-c89696dc.story.md` — 5.12: Regressione dei marker di conflitto nel modulo UI


# 5.12: Regressione dei marker di conflitto nel modulo UI

**Story ID:** 5.12
**Epic:** 5 — Code Quality & Infrastructure
**Status:** done
**Created:** 2026-08-27
**Precedente:** [5.8 merge-conflict-markers-cleanup](0021-merge-conflict-markers-cleanup.story.md) — stessa causa, chiusa il 18 agosto 2026 e **rientrata**

## Story

Come **agente che deve verificare il proprio lavoro con PHPStan**,
voglio **che nessun file del modulo `UI` contenga marker di conflitto git**,
così **`analyse Modules` misura il codice invece di fermarsi sui `phpstan.parse`, e
`git status` torna a funzionare nel repo del modulo**.

La 5.8 aveva chiuso lo stesso problema il 18 agosto limitandosi a `Modules/**/*.php`.
Il 27 agosto alle 09:12:51 i marker sono rientrati su **316 file**, di cui 292 `.md`,
20 `.php`, 2 `

### `stories/0021-merge-conflict-markers-cleanup.story.md` — 5.8: Rimuovere i marker di conflitto git committati nel modulo UI


# 5.8: Rimuovere i marker di conflitto git committati nel modulo UI

**Story ID:** 5.8
**Epic:** 5 — Code Quality & Infrastructure
**Slug:** merge-conflict-markers-cleanup
**Status:** done
**Created:** 2026-08-18
**Updated:** 2026-08-18

## Story

Come **agente che deve verificare il proprio lavoro con PHPStan**,
voglio **che nessun file del modulo `UI` contenga marker di conflitto git**,
così **`analyse Modules` produce un elenco di errori invece di fermarsi su 6 `phpstan.parse`**.

Un errore `phpstan.parse` è marcato `non-ignorable`: finché resta, l'analisi non è
attendibile per nessun altro file e il lavoro di verifica di tutti gli agenti in
parallelo è azzerato.

### `stories/0011-audit-qualita.story.md` — Audit qualita' — modulo UI


# Audit qualita' — modulo UI

Story BMAD dell'audit di qualita' coordinato nella issue
[#64](https://github.com/laraxot/base_techplanner_fila5/issues/64).
Ambito: solo `Modules/UI` (documentazione e `app/`).

## Baseline e risultato

| Verifica | Prima | Dopo |
|---|---|---|
| PHPStan max (`Modules/UI`) | 0 errori | 0 errori |
| Pest (`Modules/UI/tests`) | 11 falliti / 223 passati / 116 skipped | 11 falliti / 223 passati / 116 skipped |
| Occorrenze `mixed` in `app/` | 103 | 97 |

## Documentazione

- File `.md` con data/timestamp nel nome: 7 rinominati, 15 uniti al file canonico
  omonimo (contenuto unico conservato sotto "Contenuto unito da ..."), 14 rimossi perche' vuoti
  o gia' contenuti nel canonico. La data originale e' ora nel frontmatter `created:`.

### `stories/0014-continuation.story.md` — UI Module — Continuation Task

# UI Module — Continuation Task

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

### `stories/phpstan-zero-errors-ui.dev.md` — [DEV] PHPStan zero errori — modulo UI


# [DEV] PHPStan zero errori — modulo UI

## Files to Modify

- `tests/Feature/EventColumnTest.php`, `tests/Feature/OrganizationColumnTest.php` — `use Filament\Tables\Columns\Column;` e `static fn (Column $column): string`
- `docs/phpstan-patterns.md` (write-back)

## Implementation Steps

- [x] Tipo letto da `GroupColumn::getFields()` (`@return array<Column>`)
- [x] `php -l` + `phpstan analyse` modulo e full-tree

## Testing

Pest non eseguito (MySQL in `.env.testing`).

## Verification

```bash

### `stories/0027-services-to-actions-ui.story.md` — Services -> Actions nel modulo UI


# Services -> Actions nel modulo UI

## Richiesta

Ordine permanente (2026-10-08): nessun `app/Services` ne' classe `*Service` nei moduli; ogni use case diventa una
Spatie Queueable Action con tutti i chiamanti aggiornati (epic `bmad-output/epic-code-standards-services-mixed-const.md`,
cluster "Moduli piccoli").

## Analisi (lo scopo, non il messaggio)

La story di settembre [`ui-services-to-actions`](./0023-ui-services-to-actions.story.md) aveva gia' chiuso la questione:
i cinque file erano gia' stati archiviati e `UIService` era stato cancellato. Nel commit `3bae460` (2026-10-07) sono
ricomparsi tutti e cinque. Verificato prima di toccare qualunque cosa:

| Classe | Scopo reale | Chiamanti (`rg` su Modules, Themes, app, config, resources, test, anche Blade) |
|---|---|---|
| `Services/Compon

### `stories/0025-ui-readme-architecture-conflict-cleanup.story.md` — Risolve conflitti README + consolida docs/architecture case-dupes


# Risolve conflitti README + consolida docs/architecture case-dupes

## Contesto

Continuazione di un cleanup igiene-root del modulo (max 1 `.code-workspace`, max 5 `.md`
in root) che aveva spostato `ARCHITECTURE.md`/`TESTING.md`/`GETTING_STARTED.md`/`PHILOSOPHY.md`

in root) che aveva spostato `architecture.md`/`testing.md`/`GETTING_STARTED.md`/`PHILOSOPHY.md`
dalla root a `docs/root-md-files/`, segnalando ma non risolvendo due problemi fuori scope
in quel momento: marker di conflitto non risolti in `README.md` di root e una famiglia di
file case/name-duplicati sotto `docs/architecture*`.

Root cause nota (non ri-derivata, gia' documentata): `docs/sprint-status.yaml` story
`5.122-gitmodules-sync-2026-09-15-safe-subset` (done-partial) — un daemon locale di
auto-commit ("Marco Xot", msg ".

### `stories/0024-ui-root-md-file-limit-audit.story.md` — Audit igiene root — limite 6 file .md in Modules/UI


# Audit igiene root — limite 6 file .md in Modules/UI

## Contesto

Regola canon (`bashscripts/docs/prompts/03-quality-gates.md`, sezione "Igiene root modulo/tema"): la root di ogni modulo ha al massimo 6 file `.md` (README + poche pagine canoniche). Verifica del 2026-09-07: `laravel/Modules/UI/` aveva 31 file `.md` in root, 25 in eccesso rispetto alla soglia. `.txt` in root = 0 (già conforme).

## Analisi preliminare

Prima di spostare qualunque file è stato letto integralmente il contenuto dei 31 file di root e confrontato con l'albero `docs/` già esistente (che contiene già centinaia di varianti duplicate documentate e volutamente non toccate da `docs-index-audit.story.md`, status done).

Scoperta chiave: **24 dei 25 file da rimuovere erano già byte-identici** a una copia pre-esistente

### `stories/0023-ui-services-to-actions.story.md` — Convert app/Services to QueueableAction (no-services-rule)


# Convert app/Services to QueueableAction (no-services-rule)

Enforce the repo-wide "no `app/Services/*Service` classes" rule (`bashscripts/ai/wiki/rules/no-services-rule.md`, status RELIGION) inside `Modules/UI`.

## Census

`find Modules/UI/app/Services -name "*.php"` → exactly one active file: `app/Services/UIService.php`.

Also present but explicitly out of scope (not `.php`, dead archives from an earlier, never-fully-executed 2026-07 migration attempt — see `docs/wiki/concepts/ui-services-support-to-actions.md`): `ComponentService.php.bak`, `ThemeService.php.bak`, `UIService.php.bak`, `Map/NullMapService.php.bak`, `Map/NullGeocodingService.php.bak`. Left untouched — not requested by this task, and renaming/deleting `.bak` files is not a call-site-bearing change.

## Classification ta

### `studio-card-selector-implementation-1.md` — StudioCardSelector Component - Modulo UI


# StudioCardSelector Component - Modulo UI

## 🎯 **Panoramica**
Componente Filament Form altamente riutilizzabile per la selezione di studi medici/odontoiatrici attraverso un'interfaccia card visuale moderna e responsive.

## 🏗️ **Architettura Component**

### Classe PHP
```php
// Modules/UI/app/Forms/Components/StudioCardSelector.php
<?php

declare(strict_types=1);

namespace Modules\UI\Forms\Components;

use Filament\Forms\Components\Field;
use Illuminate\Database\Eloquent\Collection;
use Closure;

### `table-components-1.md` — Componenti Table


# Componenti Table

## Introduzione
I componenti table forniscono una gestione efficiente e personalizzabile dei dati tabulari, con funzionalità avanzate di ordinamento, filtro e paginazione.

## Componenti Disponibili

### DataTable
```blade
<x-ui::datatable
    :columns="[
        ['name' => 'id', 'label' => 'ID', 'sortable' => true],
        ['name' => 'name', 'label' => 'Nome', 'sortable' => true],
        ['name' => 'email', 'label' => 'Email', 'sortable' => true],
        ['name' => 'created_at', 'label' => 'Data Creazione', 'sortable' => true],
    ]"
    :data="$users"
    :per-page="10"
    :searchable="true"

### `table-layout-enum-usage-1.md` — TableLayoutEnum Usage Guide


# TableLayoutEnum Usage Guide

## Nuovo Approccio (Corretto)

Dopo la correzione del problema di visibilità, il metodo `getTableColumns()` ora richiede parametri espliciti invece di usare debug_backtrace.

### Esempio di uso nelle classi ListRecords:

```php
use Modules\UI\Enums\TableLayoutEnum;

class ListUsers extends ListRecords
{
    protected TableLayoutEnum $layout;

    public function mount(): void
    {
        $this->layout = TableLayoutEnum::LIST;
    }

### `tasks/cleanup-redundant-files.md` — Task: Cleanup Redundant Files (UI Module)


# Task: Cleanup Redundant Files (UI Module)

## 📋 Obiettivo
Ripulire il modulo UI da file di backup, duplicati e file temporanei che creano rumore e potenziali conflitti.

## 🚨 Problemi Identificati
- File con estensione `.bak`, `.old`, `.disabled`, `.to_geo`.
- File che differiscono solo per il case (es. `TimeclockWidget.php` vs `TimeClockWidget.php`).
- Documentazione duplicata o obsoleta in `docs/archived/`.

## ✅ Checklist
- [ ] Identificare tutti i file `.bak`, `.old`, `.disabled`, `.to_geo` nel modulo UI.
- [ ] Verificare se il contenuto di questi file è già presente nelle versioni attive.
- [ ] Rimuovere i file ridondanti.
- [ ] Identificare conflitti di naming case-sensitive tramite script.
- [ ] Risolvere i conflitti mantenendo le versioni conformi a PascalCase.
- [ ] Verificare

### `tasks/design-system-components.md` — Task 001: Implement Design System and Reusable Components


# Task 001: Implement Design System and Reusable Components

## Description
Create comprehensive design system with reusable UI components, design tokens, theme support, and accessibility features.

## Context
The UI module needs a robust design system with consistent components, theming capabilities, and accessibility support for building cohesive user interfaces.

## Requirements

### Functional Requirements
- Component library (buttons, forms, cards, modals, etc.)
- Design tokens (colors, typography, spacing, shadows)
- Theme system (light/dark, custom themes)
- Responsive components
- Accessibility (WCAG 2.1 AA)
- Icon system
- Animation utilities
- Form validation components

### `tasks/filament-v5-alignment.md` — Task: Filament v5 Alignment (UI Module)


# Task: Filament v5 Alignment (UI Module)

## 📋 Obiettivo
Verificare e aggiornare tutti i componenti custom del modulo UI per garantire la piena compatibilità e sfruttare le nuove funzionalità di Filament v5.

## 🚨 Azioni Richieste
- Verificare i cambiamenti nelle classi base di Filament (Forms, Tables, Widgets).
- Aggiornare i componenti che usano metodi deprecati o rimossi in v5.
- Sfruttare le nuove API di v5 (es. nuove modalità di rendering, miglioramenti nelle azioni).
- Verificare il sistema di temi e asset con il nuovo sistema di build di v5.

## ✅ Checklist
- [ ] Audit dei 56 componenti Filament vs v5 docs.
    - [ ] Columns
    - [ ] Form Components
    - [ ] Widgets
    - [ ] Actions
- [ ] Aggiornamento di `TableLayoutEnum` per integrazione ottimale con v5.
- [ ] Verifica compat

### `tasks/increase-test-coverage.md` — Task: Incremento Test Coverage (Pest) - UI


# Task: Incremento Test Coverage (Pest) - UI

**Modulo**: UI
**Fase**: 3 - Testing & Docs
**Priorità**: Alta

## Obiettivo

Aumentare la copertura test sui componenti UI con Pest: suite di test per ogni componente core.

## Sottotask

- [ ] Creazione suite test Pest per componenti core (Tables, Forms, Widgets)
- [ ] Test IconStateColumn, GroupColumn, TreeColumn
- [ ] Test form components (InlineDatePicker, RadioBadge, ecc.)
- [ ] Test widget (StatsOverviewWidget, UserCalendarWidget)
- [ ] Obiettivo copertura > 80%
- [ ] Documentazione

### `tasks/refactor-complex-components.md` — Task: Refactoring Componenti Complessi - UI


# Task: Refactoring Componenti Complessi - UI

**Modulo**: UI
**Fase**: 2 - Filament v5 & Refactoring
**Priorità**: Media

## Obiettivo

Refactoring di componenti che superano 100/200 righe (es. OpeningHoursField): scomporre in sub-componenti rispettando KISS.

## Sottotask

- [ ] Refactoring OpeningHoursField in sub-componenti
- [ ] Identificare altri componenti da scomporre
- [ ] Mantenere API pubblica invariata dove possibile
- [ ] Test regressione
- [ ] Documentazione

## Dipendenze

### `tasks/tasks-index.md` — Indice task - Modulo UI


# Indice task - Modulo UI

Lista dei task del modulo con link ai file .md separati. Ogni task è un file nella cartella `tasks/`. Dettagli dalla roadmap.

## Fase 1: Qualità e Pulizia

| Task | File | Priorità |
|------|------|----------|
| Pulizia files backup e duplicati | [cleanup-redundant-files.md](cleanup-redundant-files.md) | Alta |

## Fase 2: Filament v5 & Refactoring

| Task | File | Priorità |
|------|------|----------|
| Allineamento Filament v5 | [filament-v5-alignment.md](filament-v5-alignment.md) | Alta |
| Refactoring componenti complessi | [refactor-complex-components.md](refactor-complex-components.md) | Media |

## Fase 3: Testing & Docs

### `tasks/ui-cleanup-docs.md` — Task: UI Docs Cleanup


# Task: UI Docs Cleanup

## 📋 Obiettivo
Riorganizzare la mastodontica cartella docs del modulo UI (280+ file) per renderla utile agli sviluppatori.

## 🚨 Problemi Identificati
- File duplicati con nomi simili (`algolia-docsearch-1.md` vs `algolia-docsearch.md`).
- Guide obsolete per Filament v3 mescolate con v4/v5.
- File di log della ridenominazione e archivi non strutturati.

## ✅ Checklist
- [ ] Rimozione sistematica dei file duplicati (mantenendo la versione più recente).
- [ ] Separazione chiara tra documentazione `Blade` e `Filament`.
- [ ] Consolidamento delle guide sull'architettura dei componenti.
- [ ] Eliminazione di file frammentari come `altro.md` (11 byte) o `chunk.txt`.

## 🔗 Riferimenti
- [Index Documentazione](../00-index.md)

### `tasks/ui-filament-v5.md` — Task: UI Filament v5 \u0026 Tailwind v4 Alignment


# Task: UI Filament v5 \u0026 Tailwind v4 Alignment

## 📋 Obiettivo
Aggiornare il pacchetto UI per sfruttare appieno le potenzialità di Filament v5 e la nuova engine di Tailwind CSS v4.

## ✅ Checklist
- [ ] Verifica compatibilità di tutti i componenti custom `XotBaseColumn` con Filament v5.
- [ ] Migrazione dei file CSS globali alla sintassi Tailwind v4.
- [ ] Refactoring dei componenti che usano `@apply` obsoleti.
- [ ] Implementazione dei nuovi **Theme Clusters** per la gestione separata dei temi Frontend e Admin.

## 🔗 Riferimenti
- Roadmap UI

### `test-conflicts-resolution.md` — Test di Risoluzione Conflitti nel Modulo UI


# Test di Risoluzione Conflitti nel Modulo UI

## Descrizione

Questo documento descrive i test automatici creati per verificare la corretta risoluzione dei conflitti git nei file del modulo UI.

## Test Implementati

### TableLayoutToggleTest

Il test `TableLayoutToggleTest` verifica che il componente `TableLayoutToggleTableAction` sia stato correttamente risolto e funzioni come previsto:

- `test_table_layout_toggle_action_exists()`: Verifica che la classe e l'interfaccia `HasTableLayout` esistano.
- `test_table_layout_toggle_action_make()`: Verifica che il metodo `make()` costruisca correttamente l'istanza.

### AddressFieldTest

Il test `AddressFieldTest` verifica che il componente `AddressField` sia stato correttamente risolto e funzioni come previsto:

### `theme-build.md` — Theme Build & Publish Guide


# Theme Build & Publish Guide

> Gli asset dei temi arrivano in document root con un **symlink**, non con una copia.
> Canonico: [Xot theme-assets-workflow](../../../../Xot/docs/theme-assets-workflow.md).
> `public_path()` = `public_html/` (mai `laravel/public`).

## Installazione dipendenze

Nella cartella del tema (es. `Themes/One`):

```bash
npm install
```

## Build e link

```bash
cd laravel/Themes/<Tema>
npm run build

### `translations-update-archive.md` — Aggiornamento Traduzioni Modulo UI - Gennaio 2026


# Aggiornamento Traduzioni Modulo UI - Gennaio 2026

## Data Intervento
**2026-01-22** - Sistemazione traduzioni secondo regole DRY + KISS

## Traduzioni Aggiunte

### 1. `table_layout.actions.toggle.label`

**Problema**: La traduzione `ui::table_layout.actions.toggle.label` era mancante in alcune lingue.

**Soluzione**: Aggiunta la sezione `actions.toggle.label` mancante in tutte le lingue.

**Lingue aggiornate**:
- ✅ Italiano (it) - già presente
- ✅ Inglese (en) - già presente
- ✅ Spagnolo (es) - già presente
- ✅ Francese (fr) - già presente
- ✅ Tedesco (de) - già presente

### `translations-update.md` — Aggiornamento Traduzioni Modulo UI - Gennaio 2026


# Aggiornamento Traduzioni Modulo UI - Gennaio 2026

## Data Intervento
**2026-01-22** - Sistemazione traduzioni secondo regole DRY + KISS

## Traduzioni Aggiunte

### 1. `table_layout.actions.toggle.label`

**Problema**: La traduzione `ui::table_layout.actions.toggle.label` era mancante in alcune lingue.

**Soluzione**: Aggiunta la sezione `actions.toggle.label` mancante in tutte le lingue.

**Lingue aggiornate**:
- ✅ Italiano (it) - già presente
- ✅ Inglese (en) - già presente
- ✅ Spagnolo (es) - già presente
- ✅ Francese (fr) - già presente
- ✅ Tedesco (de) - già presente

### `troubleshooting.md` — UI — Troubleshooting Guide


# UI — Troubleshooting Guide

> Errori comuni, cause radice, e soluzioni nel modulo UI.

## 📋 Indice Problemi

1. [Blade Components](#blade-components)
2. [Filament Widgets & Forms](#filament-widgets--forms)
3. [TableLayoutEnum](#tablelayoutenum)
4. [Charts & Visualization](#charts--visualization)
5. [Asset & Styling](#asset--styling)
6. [Testing](#testing)

---

## Blade Components

### Errore: "View [x-ui::ui.component-name] not found"

### `vscode-filament-plugin-1.md` — Plugin VSCode per Filament


# Plugin VSCode per Filament

## Overview

Il plugin VSCode per Filament fornisce funzionalità avanzate per lo sviluppo di interfacce Filament, con snippet, autocompletamento e validazione in tempo reale.

## Installazione

1. Apri VSCode
2. Vai al pannello Extensions (Ctrl+Shift+X)
3. Cerca "Filament PHP"
4. Installa il plugin di doonfrs

## Funzionalità Principali

### 1. Snippet per Form Components
```php
// Digita 'fil-text' e premi Tab
TextInput::make('field_name')

### `wiki/concepts/block-rendering-and-optional-services.md` — Block rendering e servizi opzionali


# Block rendering e servizi opzionali

## Scopo

Il modulo **UI** fornisce componenti Blade/Livewire riusabili per pagine marketing e admin. Due filiere distinte:

1. **Block CMS** — composizione pagina da blocchi JSON (Filament Blocks).
2. **Mappa interattiva** — widget Livewire con marker e filtri (opzionale senza modulo Geo).

## Catena di utilizzo — Block

```mermaid
flowchart LR
  A[Filament Blocks in Modules/*/Filament/Blocks] --> B[GetAllBlocksAction]
  B --> C[ComponentFileData collection]
  D[x-render.blocks v1/v2] --> E[x-render.block]
  E --> F[Render\Block]
  F --> G[ResolveLocalizedBlockDataAction]
  G --> H{Modulo Cms presente?}

### `wiki/concepts/code-redundancy-ui.md` — Ridondanza — UI


# Ridondanza — UI

## Scopo

Componenti Filament estesi (`XotBaseField`, layout tabella, icone), enum layout, asset SVG condivisi. UI **non** deve reimplementare `HasXotTable` — solo estendere.

## P1 — trait layout tabella

| Path | Namespace |
|------|-----------|
| `app/Traits/TableLayoutTrait.php` | `Modules\UI\Traits` |
| `app/Filament/Actions/Table/TableLayoutTrait.php` | `Modules\UI\Filament\Actions\Table` |
| `HasTableLayout.php` | trait aggiuntivo |

**Azione:** unificare in un trait canonico; l’altro delega o `@deprecated`.

## P2 — viste blade duplicate

- `stat-with-icon.blade.php` vs `statwithicon.blade.php`

### `wiki/concepts/filament-first-blade-canonical.md` — UI — Filament Blade canonical


# UI — Filament Blade canonical

Il modulo **UI** documenta l’uso dei componenti Blade Filament condivisi tra temi e moduli.

## Regola

Leggere prima [filament-first-rule.md](../../../../../../docs/wiki/rules/filament-first-rule.md) (Rule 019). Il file [filament-components-2.md](../../../../Cms/docs/filament-components-2.md) elenca mapping tag → anti-pattern.

## Filament 5

- Overview: https://filamentphp.com/docs/5.x/components/overview
- Tabs: https://filamentphp.com/docs/5.x/components/tabs

## Non duplicare

I file in `Themes/docs/shared-components/` restano storici CMS; per nuovo lavoro usare questa catena: **wiki root → UI blade → tema Sixteen**.

### `wiki/concepts/phpstan-dynamic-array-normalization.md` — PHPStan Dynamic Array Normalization


# PHPStan Dynamic Array Normalization

## Scopo

Quando componenti UI ricevono output dinamico da action risolte via `app()` o da
stato Livewire, PHPStan non puo' assumere che l'array abbia chiavi e valori
compatibili con il contratto del metodo chiamato.

## Regola

Normalizzare l'array nel codice, elemento per elemento, invece di usare
`@var` inline per sovrascrivere l'inferenza.

## Pattern

- Per `array<int, array<string, mixed>>`, ricostruire ogni item accettando solo
  chiavi stringa.
- Per `array<string, mixed>`, copiare solo le chiavi stringa prima di passare il
  valore a service tipizzati.

### `wiki/concepts/ui-operating-model.md` — UI Operating Model


# UI Operating Model

> Stable summary of what the UI module is for and how to reason about its architecture.

## Role

The UI module is the shared abstraction layer for interface primitives across the repository:

- Blade components
- Filament custom form fields and columns
- dashboard and layout widgets
- block-based content composition
- reusable layout behaviors such as table view switching

## Architectural Guardrails

- Reusable interface primitives belong in `UI`, not scattered across feature modules.
- UI abstractions should centralize shared admin-panel behavior instead of letting modules reimplement common patterns.
- Integration with Filament should still respect Xot architectural rules.

### `wiki/context-compression.md` — Context Compression Setup


# Context Compression Setup

## Panoramica
Il sistema di compressione del contesto ora usa il setup reale del progetto:

- `qmd` per retrieval mirato
- `@ooples/token-optimizer-mcp` per comprimere e cache-izzare output MCP e tool payload ripetitivi

Questo sostituisce la precedente nota speculativa con una configurazione effettivamente installata.

## Configurazione Reale

- config condivisa: `/.mcp.json`
- config compatibilita': `/.claude/mcp_servers.json`
- config Kilo progetto: `/.kilo/kilo.jsonc`
- ignore Kilo progetto: `/.kilocodeignore`
- cache locale: `/.claude/token-optimizer-cache`
- installazione package: `bashscripts/mcp/package.json`

### `wiki/integrazioni-valutate.md` — Integrazioni valutate per il modulo UI


# Integrazioni valutate per il modulo UI

## Che cos'e' questo elenco

Erano **26 file `.txt` da una riga** in `docs/wiki/_integration/`, uno per
argomento, ciascuno contenente solo l'indirizzo di un pacchetto. Separati non
si trovavano e non si leggevano: nessuno apre ventisei file per sapere quali
pacchetti sono stati guardati.

Sono appunti di valutazione, non decisioni: la presenza di un pacchetto qui
**non** significa che sia installato o scelto. Per quello che il progetto usa
davvero vale `composer.json`.


| Argomento | Riferimenti |
|---|---|
| Api | `-------------------------------------------------------------------------------------------------` <br> `Render HTTP JSON Responses for API-based Projects in Laravel` <br> <https://codebrisk.com/blog/render-http-json-responses-for-ap

### `wiki/topics/custom-firm.md` — Topic custom-firm


# Topic custom-firm

Sintesi automatica di 4 documenti (chiave `custom-firm`).

## custom_firm_fields

_Fonte: `_integration/custom-firm-fields.md`_

# custom_firm_fields

<!-- Contenuto migrato da _docs/custom_firm_fields.txt -->

https://github.com/tanthammar/filament-extras

//--- with nested ?
https://github.com/saade/filament-extra

https://laracasts.com/discuss/channels/livewire/laravel-filament-custom-field-call-function

### `wiki/topics/enum-select.md` — Topic enum-select


# Topic enum-select

Sintesi automatica di 5 documenti (chiave `enum-select`).

## enum-select

_Fonte: `prompts/enum-select.md`_

bmad-create-story Agisci come un senior Laravel engineer specializzato in Filament v5 e Livewire v4 e devi progettare e implementare da zero un componente riutilizzabile chiamato EnumSelect nel namespace Modules\UI\Filament\Forms\Components seguendo rigorosamente le best practices ufficiali e producendo codice production-ready ultra DRY, KISS e clean code; prima di scrivere codice devi studiare attentamente e usare come riferimento primario le fonti ufficiali verificate Filament v5 Select docs https://filamentphp.com/docs/5.x/forms/select
 Filament v5 custom fields https://filamentphp.com/docs/5.x/forms/custom-fields
 Filament v5 forms overview https://filamen

### `wiki/topics/filament-4x.md` — Topic filament-4x


# Topic filament-4x

Sintesi automatica di 4 documenti (chiave `filament-4x`).

## Filament 4.x Upgrade - Modulo UI

_Fonte: `filament-4x-upgrade-2.md`_

# Filament 4.x Upgrade - Modulo UI

**Data**: 2025-09-30
**Status**: ✅ COMPLETATO
**Versione Filament**: 4.0.20

## 🎯 Panoramica

Il modulo UI è stato aggiornato con successo a Filament 4.x. Le modifiche principali riguardano il `UserCalendarWidget`.

## 🔧 Modifiche Applicate

### `wiki/topics/filament-components.md` — Topic filament-components


# Topic filament-components

Sintesi automatica di 5 documenti (chiave `filament-components`).

## Componenti Filament UI

_Fonte: `filament-components-1.md`_

# Componenti Filament UI

## Collegamenti Bidirezionali

### Errori Comuni
- [Errori nei Componenti Filament](./filament-components-errors.md)
- [Best Practices UI](../../Activity/docs/best-practices-3.md)
- [Implementazione Corretta](../../examples/correct-implementation.md)

### Componenti Specifici
- [FileUpload](./components/file-upload.md)

### `wiki/topics/filament-error.md` — Topic filament-error


# Topic filament-error

Sintesi automatica di 3 documenti (chiave `filament-error`).

## Errore: Metodo `buttonLabel()` su FileUpload di Filament

_Fonte: `filament-error-fileupload-buttonlabel-1.md`_

# Errore: Metodo `buttonLabel()` su FileUpload di Filament

## Descrizione
Il metodo `buttonLabel()` **NON esiste** sul componente `Filament\Forms\Components\FileUpload`. L'uso di questo metodo genera un errore fatale.

## Componenti coinvolti
- `FileUpload` **(non supporta)**
- Consultare la documentazione ufficiale Filament per i metodi supportati.

## Soluzione
- **Non usare mai** `->buttonLabel()` su FileUpload.

### `wiki/topics/flip-cards.md` — Topic flip-cards


# Topic flip-cards

Sintesi automatica di 3 documenti (chiave `flip-cards`).

## flip_cards

_Fonte: `_integration/flip-cards.md`_

# flip_cards

<!-- Contenuto migrato da _docs/flip_cards.txt -->

https://github.com/Mridul2820/css-js/tree/master/CSS-Projects/3d-responsive-flip-card-effect

https://codepen.io/desandro/pen/LmWozd

https://codepen.io/riizkyyrmdnn/pen/dyaKgxJ

https://dev.to/adetutu/how-to-design-a-css-card-flip-animation-creating-flipping-cards-on-hover-5ha6

### `wiki/topics/legacy-roadmap.md` — Topic legacy-roadmap


# Topic legacy-roadmap

Sintesi automatica di 3 documenti (chiave `legacy-roadmap`).

## UI Module - Roadmap, Issues & Optimization

_Fonte: `roadmap/legacy/legacy-roadmap-and-issues.md`_

# UI Module - Roadmap, Issues & Optimization

**Modulo**: UI (User Interface Components)
**Data Analisi**: 1 Ottobre 2025
**Maintainer**: Laraxot Core Team
**Status PHPStan**: ✅ 0 errori (level 10)

---

## 📊 STATO ATTUALE

### `wiki/topics/page-builder.md` — Topic page-builder


# Topic page-builder

Sintesi automatica di 3 documenti (chiave `page-builder`).

## page_builder

_Fonte: `_integration/page-builder.md`_

# page_builder

<!-- Contenuto migrato da _docs/page_builder.txt -->

https://medium.com/landing-page-tips/5-best-drag-drop-tailwind-css-page-builders-9c251758d891
# page_builder

<!-- Contenuto migrato da _docs/page_builder.txt -->

https://medium.com/landing-page-tips/5-best-drag-drop-tailwind-css-page-builders-9c251758d891

### `wiki/topics/phpstan-compliance.md` — Topic phpstan-compliance


# Topic phpstan-compliance

Sintesi automatica di 3 documenti (chiave `phpstan-compliance`).

## PHPStan Level 10 Compliance Status

_Fonte: `phpstan-compliance-status.md`_

# PHPStan Level 10 Compliance Status


**Status**: ✅ FULLY COMPLIANT (0 errors)

## Summary
The UI module is fully compliant with PHPStan Level max. Ultimo round (2026-11-17): 14 errori live `view-string` azzerati; dettaglio in [wiki/troubleshooting/phpstan-fixes.md](wiki/troubleshooting/phpstan-fixes.md).

## Fixed Issues

### 1. Instanceof Always True Error

### `wiki/topics/phpstan-corrections.md` — Topic phpstan-corrections


# Topic phpstan-corrections

Sintesi automatica di 5 documenti (chiave `phpstan-corrections`).

## Correzioni PHPStan Completate - Gennaio 2025

_Fonte: `phpstan-corrections-final.md`_

# Correzioni PHPStan Completate - Gennaio 2025

## Riepilogo Finale

✅ **Tutti gli errori PHPStan corretti** - 0 errori in tutti i moduli

## Correzioni Applicate

### 1. GetAllIconsAction.php

**Problemi risolti**:

### `wiki/topics/phpstan-errors.md` — Topic phpstan-errors


# Topic phpstan-errors

Sintesi automatica di 3 documenti (chiave `phpstan-errors`).

## PHPStan Errori LocationSelector - Analisi e Correzione

_Fonte: `phpstan-errors-locationselector.md`_

# PHPStan Errori LocationSelector - Analisi e Correzione

## Problema Identificato

Il componente `LocationSelector` presenta errori PHPStan livello 10:

1. **Classe non trovata**: `Modules\Geo\Models\Comune` non esiste
2. **Metodi su mixed**: Tutti i metodi chiamati su `Comune` risultano su `mixed` perché la classe non è trovata

## Analisi Business Logic

### `wiki/topics/phpstan-fixes.md` — Topic phpstan-fixes


# Topic phpstan-fixes

Sintesi automatica di 7 documenti (chiave `phpstan-fixes`).

## Correzioni PHPStan Livello 7 - Modulo UI

_Fonte: `phpstan-fixes-1.md`_

# Correzioni PHPStan Livello 7 - Modulo UI

Questo documento traccia gli errori PHPStan di livello 7 identificati nel modulo UI e le relative soluzioni implementate.

## Errori Identificati

### 1. Errori in TableLayoutToggleTableAction.php

```
Metodo toggleLayout() ha il parametro $livewire senza type hint specificato.
Cannot call method dispatch() on class-string|object.

### `wiki/topics/svg-icons.md` — Topic svg-icons


# Topic svg-icons

Sintesi automatica di 3 documenti (chiave `svg-icons`).

## ✅ SVG Icons - Automatic Registration

_Fonte: `svg-icons-automatic-registration.md`_

# ✅ SVG Icons - Automatic Registration

**Data**: 2026-03-30
**Stato**: ✅ **CORRETTO**

## 🎯 Concetto Chiave

**Gli SVG vengono registrati AUTOMATICAMENTE da Laravel!**

Non serve:
- ❌ Service Provider personalizzati

### `wiki/topics/ui-module.md` — Topic ui-module


# Topic ui-module

Sintesi automatica di 3 documenti (chiave `ui-module`).

## Analisi Qualità - Modulo UI

_Fonte: `quality-analysis/ui-module-quality-report.md`_

# Analisi Qualità - Modulo UI

**Data Analisi**: 2025-01-22
**Analista**: AI Assistant
**Status**: In Progress

## 📊 Risultati Strumenti Qualità

### PHPStan Livello 10 ✅
- **Errori**: **0** ✅
- **Status**: Perfetto

### `wiki/troubleshooting/git-merge-conflict-inventory.md` — Git Conflict Inventory


# Git Conflict Inventory

- Date: 2026-04-28
- Owner: Modules/UI
- Files with conflict markers: 2

## Files

- docs/strategy.md
- docs/studio_card_selector_implementation.md

## Notes

- Inventory generated from `rg -l "^(<<<<<<<|=======|>>>>>>>)"`.
- Use this list as a volatile coordination map; re-open each file before editing because other agents may resolve items in parallel.

### `wiki/troubleshooting/module-theme-root-hygiene.md` — Root modulo/tema — igiene


# Root modulo/tema — igiene

## Regola

| Root `Modules/*` e `Themes/*` | Consentito |
|---------------------------------|------------|
| `*.txt` | **0** |
| `*.md` | **max 4**: `README.md`, `CHANGELOG.md`, `LICENSE.md`, `AGENTS.md` |
| Cartelle | solo **lowercase** (`app`, `config`, `docs`, …) |

## Perché

La root è la **superficie tecnica** del package (manifest nwidart, autoload, README). Appunti `.txt` e report `.md` sporcano audit, QMD e push submodule.

## Audit

```bash
# da root monorepo
bash bashscripts/tools/audit-module-root-hygiene.sh

### `wiki/ui/UI-carousel-slider.md` — UI-carousel-slider


https://www.embla-carousel.com/examples/predefined/



https://tw-elements.com/docs/standard/components/carousel/

https://keen-slider.io/examples

https://thefullstack.network/u/MananTank/project/blaze-slider-the-fastest-slider-library

### `wiki/ui/UI-custom-firm-fields.md` — UI-custom-firm-fields


https://github.com/tanthammar/filament-extras


//--- with nested ?
https://github.com/saade/filament-extra


https://laracasts.com/discuss/channels/livewire/laravel-filament-custom-field-call-function

### `wiki/ui/UI-custom-theme.md` — UI-custom-theme


https://blog.jpat.dev/build-custom-components-inside-a-filament-v3-panel-with-livewire-and-tailwindcss


php artisan make:filament-theme admin

add resources/css/filament/admin/theme.css entry to vite.config.js

in app/Providers/Filament/AdminPanelProvider.php
->viteTheme('resources/css/filament/admin/theme.css')

### `wiki/ui/UI-flip-cards.md` — UI-flip-cards


https://github.com/Mridul2820/css-js/tree/master/CSS-Projects/3d-responsive-flip-card-effect


https://codepen.io/desandro/pen/LmWozd

https://codepen.io/riizkyyrmdnn/pen/dyaKgxJ

https://dev.to/adetutu/how-to-design-a-css-card-flip-animation-creating-flipping-cards-on-hover-5ha6

https://www.smashingmagazine.com/2020/02/magic-flip-cards-common-sizing-problem/



https://helpcenter.flourish.studio/hc/en-us/articles/8761537838095-How-to-create-flip-cards-with-custom-HTML

### `wiki/ui/UI-global-search.md` — UI-global-search


https://github.com/spatie/laravel-searchable

### `wiki/ui/UI-page-builder.md` — UI-page-builder


https://medium.com/landing-page-tips/5-best-drag-drop-tailwind-css-page-builders-9c251758d891

### `wiki/ui/UI-tailwind-themes.md` — UI-tailwind-themes


https://dev.to/mariann93502220/30-free-tailwind-css-templates-to-kick-start-your-next-project-3igo

https://merakiui.com/

### `blocks-and-cms.md` — Blocchi e integrazione con Cms


# Blocchi e integrazione con Cms

UI definisce *come si compone* una pagina da blocchi; il contenuto e la localizzazione vivono in Cms (dipendenza
**opzionale**, vedi [ADR 0004](adr/0004-optional-cms-delegation-for-block-data.md) e
[ADR 0005](adr/0005-ui-blocks-use-cms-localization.md)).

## Definizione dei blocchi

`app/Filament/Blocks/` contiene 14 blocchi per il Builder di Filament: `Category`, `Contact`, `Heading`, `Hero`, `Image`,
`ImageSpatie`, `ImagesGallery`, `Navigation`, `Page`, `Paragraph`, `Post`, `Slider`, `Title`, `VideoSpatie`.
Due stili coesistono: classi che estendono `XotBaseBlock` (`Category`, `Contact`, `Navigation`, `Page`, `Post`) e
fabbriche statiche `Nome::make(string $name = '...', string $context = 'form'): Block`. Gli upload dei blocchi:
[media-upload.md](media-

### `stories/0040-cluster3-phpstan-swarm.story.md` — UI — swarm cluster3 PHPStan 2026-10-06


# UI — swarm cluster3 PHPStan 2026-10-06

## Scopo modulo

UI = componenti Blade, View Component, Action di rendering, layout e asset
condivisi dei pannelli Filament. Nessuna logica di dominio: solo presentazione.

## Errori rilevati

0 errori introdotti da questo agente. Nessun fix applicato (vedi skip).

## Verifiche eseguite

- `php -l` su tutti i file PHP del modulo: verde.
- Story `1.4-phpstan-ui-fixes` (kilo, 2026-10-01): premessa superata.
  `Modules\Ptv\Enums\WorkerType` esiste, ma il modulo UI non lo referenzia
  piu: 0 occorrenze di `Modules\Ptv` in `app/` e `tests/`, sostituito dalla
  fixture locale `tests/Fixtures/UiGroupColumnTypeEnum.php`.
- `UiPhpstanTraitProbes.php` cancellato da peer (cleanup probe, unstaged):

### `bmad/stories/continuazione-domani.md` — UI — Continuazione Domani


# UI — Continuazione Domani

## Stato verificato ora (sessione 2026-09-22, post cleanup marker root)

- Commit recenti reali: `fdda5618` (rimossi `ARCHITECTURE.md`/`PHILOSOPHY.md`/`TESTING.md` root con marker irrisolti) e `e6bb00a1` (risolti marker in `.github/contributing.md` e `README.md` root, corretto `.gitignore` graphify-out) — verificato: `README.md` root ora **0 marker**.
- Story `docs/stories/0034-root-hygiene-conflict-markers.story.md` (status `review`) copre esattamente questi due commit — lavoro fatto, manca solo il flip a `done`.
- **Il modulo e' scritto in questo momento da un daemon auto-commit concorrente** (commit `.`, autore `marco76tv`/`Marco Xot`): durante *questa stessa sessione* e' arrivato un nuovo commit `c6a14359` (`.`) che ha committato i due file BMAD boilerplat

### `stories/0044-filament-layout-directives.story.md` — Direttive Filament nel layout UI


# Direttive Filament nel layout UI

## Contesto

In alcuni progetti del portfolio (es. PTVX, solo pannello) il modulo `Cms` **non** è
presente e non va introdotto: i percorsi `Modules/Cms/resources/views/components/head.blade.php`
e `foot.blade.php` lì non esistono. Il contratto Filament 5 si impara dai progetti front office
che hanno `Cms` (`head`/`foot`) e si applica ai layout **reali** del progetto: `UI` e `User`.

Fonte: [Configuring your layout](https://filamentphp.com/docs/5.x/introduction/installation#configuring-your-layout).

## Regola funzionale

Nei layout Blade che ospitano componenti Filament/Livewire (stessi obblighi di
`cms::head` / `cms::foot` altrove):

1. `@filamentStyles` in `<head>` (prima del CSS Vite del tema/app).
2. `@livewire('notifications')` a fine body **senza*

### `bmad/stories/git-status-fleet-merge-markers-ui.story.md` — git-status-fleet-merge-markers-ui


# git-status-fleet-merge-markers-ui

Bonifica dei marker di merge conflict committati da "laraxot" nel modulo `laravel/Modules/UI`
(``legacy/filament-components-usage.md`, `roadmap/roadmap.md`, `conflitti_merge_risolti.md`,


`legacy/filament-components-usage.md`, `roadmap/roadmap.md`, `conflitti_merge_risolti.md`,
`_archive/conflitti_merge_risolti.md`, `_archive/filament_components_usage.md`.

### Esito verifica

- `grep -rn '^<<<<<<<\|^=======$\|^>>>>>>>\|^|||||||'` su `laravel/Modules/UI` → **0 hit**.
- File con menzioni `<<<<<<<` in prosa/backtick (story/doc sui marker): lasciati intatti.
- `PHILOSOPHY.md` (1311 righe, doc diverso e più ricco di `philosophy.md`) **mantenuto**:
  contenuto distinto, non un duplicato — solo naming non conforme (segnalato).
- Debris `ours+theirs` residui

### `stories/0041-ui-guest-header-ux.story.md` — Obiettivo funzionale


## Obiettivo funzionale

Le pagine pubbliche devono essere navigabili senza sessione autenticata. Il
header non deve leggere dati utente o mostrare link protetti ai guest; deve
offrire CTA chiare per Login e Register.

## Correzioni

- `header.blade.php`: navigazione protetta solo per utenti autenticati;
  dropdown profilo solo sotto `@auth`; CTA guest Login/Register; attributi
  ARIA sul menu e sul toggle.
- Homepage Four: usa il layout guest invece del layout app autenticato.

## Verifica

- `php artisan view:cache`: OK.
- `GET /it`: HTTP 200 senza `Attempt to read property`.
- Regola second brain applicata: layout guest per pagine pubbliche, app per
  pagine autenticate.

### `form-components.md` — Componenti form


# Componenti form

Codice: `app/Filament/Forms/Components/` (21 classi + `Field/QrReader`), view in
`resources/views/filament/forms/components/`. Stessa regola delle colonne: si estende lo specchio `XotBase*`, mai
`Filament\*` ([conventions.md](conventions.md)). Gemelli lista: [table-columns.md](table-columns.md) e
[form-column-parity.md](form-column-parity.md).

## Catalogo

| Classe | Base | Note |
|---|---|---|
| `EnumSelect` | `XotBaseSelect` | select di enum PHP backed: `->enum(Class::class)`, `icons()`, `htmlLabels()`, `placeholderWhenNoSelection()`; `native(false)` (Tom Select) |
| `SelectState` | `XotBaseSelect` | opzioni dagli stati del modello (`getStatesFor()`, `getDefaultStateFor()`), per `spatie/laravel-model-states` |
| `YearSelect` | `XotBaseSelect` | anni da `past()`/`futu

### `icons-and-svg.md` — Icone e SVG


# Icone e SVG

## Regola: mai SVG inline nelle Blade

Un SVG ripetuto in una view e' manutenzione moltiplicata e nessun tema. Si crea il file `.svg` e si richiama con il
componente icone:

```blade
<x-filament::icon icon="ui-google" class="w-5 h-5" />
@svg('ui-brands.github', 'w-5 h-5')
```

- sorgenti: `resources/svg/` del modulo che possiede l'icona (UI: **83 SVG** alla radice piu' `brands/` (31),
  `avatars/` (4 SVG), `flags/` (258 bandiere, nome = codice ISO) e `files/`);
- prefisso del set = alias minuscolo del modulo (`ui`); la registrazione e' automatica
  (`XotBaseServiceProvider::registerBladeIcons()` aggiunge `resources/svg` a Blade Icons): niente provider
  personalizzati, niente `FilamentAsset`, niente `Blade::anonymousComponentPath()`;
- sottocartelle: il separatore e' il pun

### `media-upload.md` — Upload file


# Upload file

## Scelta: Spatie Media Library per i file di dominio

Il modulo preferisce `SpatieMediaLibraryFileUpload` (conversioni, collection, dischi, ownership via `HasMedia`) al
`FileUpload` di Filament che salva un path in una colonna. Stato osservato nel codice (2026-11-25):

| Blocco / componente | Upload usato |
|---|---|
| `Blocks\ImageSpatie`, `Blocks\VideoSpatie`, `Blocks\ImagesGallery` | `SpatieMediaLibraryFileUpload` |
| `Blocks\Image`, `Blocks\Hero` (`background`), `Blocks\Post` | `FileUpload` standard (non ancora migrati) |
| `Filament\Components\SpatieDocumentUpload` | helper statico sopra Spatie, vedi sotto |

I modelli base di User (`BaseUser`, `BaseProfile`, `BaseTenant`) usano gia' `InteractsWithMedia`: migrare un campo non richiede di toccare il modello, solo di di

### `phpstan-corrections.md` — PHPStan Corrections - Gennaio 2025


# PHPStan Corrections - Gennaio 2025

## Riepilogo

Correzioni sistematiche degli errori PHPStan livello 10 per migliorare la qualità del codice e la conformità architetturale.

## Correzioni Implementate

### 1. Componenti View - Proprietà Mancanti

#### Problema
I componenti View accedevano a proprietà non dichiarate nel costruttore, causando errori PHPStan `property.notFound`.

#### Soluzione
Aggiunte proprietà pubbliche nel costruttore per tutti i componenti View:

- **`Render/Blocks`**: Già corretto con proprietà `$view`, `$blocks`, `$model`
- **`Render/Block`**: Aggiunta proprietà `$block` nel costruttore
- **`Std`**: Aggiunta proprietà `$tpl` nel costruttore

### `phpstan-fixes.md` — Correzioni e Audit Qualità - Modulo UI (PHPStan Level 10)


# Correzioni e Audit Qualità - Modulo UI (PHPStan Level 10)

Questo documento traccia l'audit di qualità e le correzioni basate sulla "PHPStan Code Quality Guide - Laraxot".

## Obiettivi Gennaio 2026
- **PHPStan Level 10**: Compliance totale (0 errori).
- **Architectural Rules**: Rimozione metodi UI proibiti (`label`, `placeholder`, `tooltip`, `helperText`).
- **Complexity**: Riduzione complessità ciclomica (< 10).
- **Naming & Styles**: Lowercase filenames e Pint formatting.

---

## 🏗️ Regole Architetturali Applicate

### 1. Rimozione Metodi UI Proibiti
**Regola**: NON usare `->label()`, `->placeholder()`, `->tooltip()`, `->helperText()` direttamente nei componenti.
**Soluzione**: Fare affidamento su `LangServiceProvider` e file di traduzione in `Modules/UI/lang/`.

#### File Identific

### `scope-and-boundaries.md` — Scopo e confini del modulo UI


# Scopo e confini del modulo UI

## Cosa e' UI

Libreria condivisa di componenti di interfaccia: campi form, colonne tabella, widget, blocchi del page builder,
componenti Blade/Livewire, icone SVG, layout. Non conosce il dominio applicativo di nessun altro modulo. Alias `ui`,
namespace `Modules\UI\` -> `app/`, provider `UIServiceProvider` (minimo, solo `getComponentViewPath()`) e
`Filament\AdminPanelProvider`. `module.json` richiede `Xot` e `User`.

Filosofia e regole di sviluppo: [philosophy.md](philosophy.md). Architettura e convenzioni: le decisioni sono in [docs/adr/](adr/) e le regole di sviluppo in [philosophy.md](philosophy.md).

## Direzione delle dipendenze

```
Xot  <-  UI  <-  (Geo, User, Tenant, Activity, Cms, Notify, ... e i temi)
```

`X <- Y` significa "Y dipende da X". Sta

### `stories/01.UI-phpstan-fix.story.md` — Story: UI PHPStan fix


# Story: UI PHPStan fix

## Story

Come owner UI, voglio che `Modules/UI` sia PHPStan-green (0 errori reali) seguendo il
workflow "PHPStan zero" (`bashscripts/docs/prompts/03-quality-gates.md`), senza ignore,
baseline, o modifiche a `phpstan.neon`.

## Baseline (2026-09-07, sessione corrente)

All'avvio sessione il modulo aveva gia' un working tree condiviso con WIP non mio: 7 file
in `app/Filament/Blocks/` (`Category.php`, `Contact.php`, `Image.php`, `Navigation.php`,
`Page.php`, `Post.php`, `Slider.php`) con `getFormSchema()` convertito da
`public static function` a `public function`, allineandosi alla convenzione repo-wide
(`$this->getFormSchema()`, usata in `XotBaseResource`, `XotBasePage`, `XotBaseWidget`,
`XotBaseRelationManager`). Nessun claim attivo trovato in `docs/chat/index.md`

### `stories/audit-qualita.story.md` — Audit qualita' — modulo UI


# Audit qualita' — modulo UI

Story BMAD dell'audit di qualita' coordinato nella issue
[#64](https://github.com/laraxot/base_techplanner_fila5/issues/64).
Ambito: solo `Modules/UI` (documentazione e `app/`).

## Baseline e risultato

| Verifica | Prima | Dopo |
|---|---|---|
| PHPStan max (`Modules/UI`) | 0 errori | 0 errori |
| Pest (`Modules/UI/tests`) | 11 falliti / 223 passati / 116 skipped | 11 falliti / 223 passati / 116 skipped |
| Occorrenze `mixed` in `app/` | 103 | 97 |

## Documentazione

- File `.md` con data/timestamp nel nome: 7 rinominati, 15 uniti al file canonico
  omonimo (contenuto unico conservato sotto "Contenuto unito da ..."), 14 rimossi perche' vuoti
  o gia' contenuti nel canonico. La data originale e' ora nel frontmatter `created:`.

### `stories/continuation.story.md` — UI Module — Continuation Task

# UI Module — Continuation Task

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

### `stories/phpstan-modules-zero-remediation.story.md` — Scopo


## Scopo

Portare a zero gli errori `phpstan analyse Modules` nella fetta UI (con Lang, Media e Notify, stessa lane dello swarm di remediation), correggendo la sorgente e non il messaggio.

## Causa alla sorgente

1. `pest.expectation.redundant` in `tests/Unit/Views/FilamentLayoutDirectivesTest.php`: `Safe\glob()` restituisce `list<string>`, quindi dentro il `foreach` `$layout` e' sempre `string`. L'asserzione `expect($layout)->toBeString()` e la guardia `if (! is_string($layout)) { continue; }` erano codice morto: non potevano mai fallire.
2. `phpstan.path` ("File ... does not exist") su `ResolveLocalizedBlockDataAction.php`: non e' un difetto di tipo. Il file e' stato rinominato da un altro processo in `GetLocalizedBlockDataAction.php` (nel working tree: ` D` per il vecchio nome, `??` p

### `stories/ui-readme-architecture-conflict-cleanup.story.md` — Risolve conflitti README + consolida docs/architecture case-dupes


# Risolve conflitti README + consolida docs/architecture case-dupes

## Contesto

Continuazione di un cleanup igiene-root del modulo (max 1 `.code-workspace`, max 5 `.md`
in root) che aveva spostato `architecture.md`/`testing.md`/`GETTING_STARTED.md`/`PHILOSOPHY.md`
dalla root a `docs/root-md-files/`, segnalando ma non risolvendo due problemi fuori scope
in quel momento: marker di conflitto non risolti in `README.md` di root e una famiglia di
file case/name-duplicati sotto `docs/architecture*`.

Root cause nota (non ri-derivata, gia' documentata): `docs/sprint-status.yaml` story
`5.122-gitmodules-sync-2026-09-15-safe-subset` (done-partial) — un daemon locale di
auto-commit ("Marco Xot", msg ".") a volte fa merge col remote divergente e COMMITTA
marker di conflitto non risolti; UI era stat

### `table-columns.md` — Colonne tabella


# Colonne tabella

Codice: `app/Filament/Tables/Columns/` (17 classi), view in `resources/views/filament/tables/columns/`
(`group`, `icon`, `icon-state-split`, `tree`, `dummy-actions`). Ogni colonna estende la base speculare
`Modules\Xot\Filament\Tables\Columns\XotBase*` (vedi [conventions.md](conventions.md)). La regola di parita'
con i componenti form e' in [form-column-parity.md](form-column-parity.md).

## Catalogo

| Classe | Base | A cosa serve |
|---|---|---|
| `IDColumn` | `XotBaseTextColumn` | PK obbligatoria in ogni tabella ([ADR 0002](adr/0002-idcolumn-mandatory-on-tables.md)): ordinabile, copiabile, la cella emette l'ancora `#record-{id}` |
| `SortableIdColumn` | `XotBaseTextColumn` | `id` "di convenzione": `sortable()->copyable()->toggleable(isToggledHiddenByDefault: true)`;

### `table-layout.md` — Layout tabella: lista / griglia


# Layout tabella: lista / griglia

Il bottone **Cambia layout** e' un controllo solo UX: alterna due presentazioni degli stessi record (lista = confronto
denso di molti campi, griglia = card responsive) senza toccare query o filtri.

## Pezzi (codice)

| File | Ruolo |
|---|---|
| `app/Enums/TableLayoutEnum.php` | `LIST` / `GRID` (`HasColor`, `HasIcon`, `HasLabel`); `init()` = `LIST`; `toggle()`, `isGridLayout()`, `getTableContentGrid()` (griglia `sm=1 md=2 lg=3 xl=4 2xl=5`, `null` per la lista), `getTableColumns($list, $grid)`, `getContainerClasses()`; tooltip e helper tradotti via `transClass` |
| `app/Filament/Actions/Table/TableLayoutToggleTableAction.php` | azione (`XotBaseAction`, nome `table_layout_toggle`): bottone grigio senza etichetta, icona e tooltip dinamici sul layout *di de

### `tasks/001-design-system-components.md` — Task 001: Implement Design System and Reusable Components


# Task 001: Implement Design System and Reusable Components

## Description
Create comprehensive design system with reusable UI components, design tokens, theme support, and accessibility features.

## Context
The UI module needs a robust design system with consistent components, theming capabilities, and accessibility support for building cohesive user interfaces.

## Requirements

### Functional Requirements
- Component library (buttons, forms, cards, modals, etc.)
- Design tokens (colors, typography, spacing, shadows)
- Theme system (light/dark, custom themes)
- Responsive components
- Accessibility (WCAG 2.1 AA)
- Icon system
- Animation utilities
- Form validation components

### `widgets.md` — Widget, Livewire e grafici


# Widget, Livewire e grafici

## Widget Filament (`app/Filament/Widgets/`, 12 file)

Tutti estendono basi `XotBase*` (`XotBaseSchemaWidget`, `XotBaseStatsOverviewWidget`, `XotBaseChartWidget`); gli audit
che segnalavano `StatsOverviewWidget`/`TestWidget` come estensioni dirette di Filament sono stati chiusi.

| Widget | Scopo |
|---|---|
| `DarkModeSwitcherWidget` | toggle chiaro/scuro: legge il cookie `dark_mode`, `toggleDarkMode()` lo riscrive (30 giorni) ed emette l'evento `darkModeUpdated`; `canView()` segue `UIConfigData::dark_mode_switcher_enabled` |
| `RedirectWidget` | bottone/link verso `$to` (con `$label`, `$icon`); pensato per i blocchi JSON dei contenuti (`"widget": "Modules\\UI\\Filament\\Widgets\\RedirectWidget"`, `"to": "/admin"`) |
| `UserCalendarWidget` | calendario utent

### `wiki/troubleshooting/phpstan-fixes.md` — PHPStan Fixes - 2026-05-06


# PHPStan Fixes - 2026-05-06

## Issue: Modules\UI\Filament\Forms\Components\IconPicker

PHPStan reported:
- `varTag.variableNotFound`: `Variable $packsOptions in PHPDoc tag @var does not exist`.

## Root Cause
Likely a ghost error or a mismatched file version. Grep didn't find the variable.

## Issue: Modules\UI\Filament\Forms\Components\InlineDatePicker

PHPStan reported:
- `return.type`: `getViewData()` and `generateCalendarData()` return `array` instead of `array<string, mixed>`.

## Root Cause
`array_merge` and `collect()->toArray()` often return `array<mixed, mixed>` or just `array` in PHPStan's view, which violates level 10 strictness when a more specific array type is declared in PHPDoc.

## Fix Strategy


<a id="stories-log-3b3f08630c"></a>

## Story condensate

Fonte `digests/stories-log.md` · stato active

Testo uguale o quasi a [Overflow history (ceiling 100)](#overflow-history-551bb2d4b6), [Stub — superseded](../argomenti/storie-concluse.md#0042-idcolumn-mandatory-filament-tables-4c30dc3a0d), [git-status-fleet-merge-markers-ui](../argomenti/storie-concluse.md#0036-git-status-fleet-merge-markers-ui-f28582859c), [5.8: Rimuovere i marker di conflitto git committati nel modulo UI](../argomenti/storie-concluse.md#0021-merge-conflict-markers-cleanup-b9296915e1), [UI — swarm cluster3 PHPStan 2026-10-06](../argomenti/storie-concluse.md#0039-cluster3-phpstan-swarm-2-2533f80422), [19.UI: risoluzione dei marker del merge HEAD vs laraxot/dev](../argomenti/storie-concluse.md#0048-ui-merge-conflict-resolution-d9a535e6b2), [5.12: Regressione dei marker di conflitto nel modulo UI](../argomenti/storie-concluse.md#0020-merge-markers-regressione-c89696dc-e13441f5f1), [Direttive Filament nel layout UI](../argomenti/storie-concluse.md#0044-filament-layout-directives-4dfe364388), [Convert app/Services to QueueableAction (no-services-rule)](../argomenti/storie-concluse.md#0023-ui-services-to-actions-0588b31566). Originale: `git show f6c6bfbc93:laravel/Modules/UI/docs/wiki/reference/raccolta-storie-e-requisiti.md`.

Righe presenti solo qui:


**Story condensate**

Voci condensate per il tetto di 100 `.md` (ADR Xot 0045). Testo integrale: `git show a8166970f0ba:docs/<file>` nel repo del pacchetto (serve la storia: `git fetch --unshallow`).

**Regressione marker di conflitto nel modulo UI — 316 file**

`stories/0020-merge-markers-regressione-c89696dc.story.md` · done

**Rimuovere i marker di conflitto git committati nel modulo UI**

`stories/0021-merge-conflict-markers-cleanup.story.md` · done · 2026-12-16

**UI: fix errori PHPStan reali (method.staticCall su getFormSchema instance)**

`stories/0022-ui-phpstan-fix.story.md` · done · 2026-09-23

**Convert app/Services to QueueableAction (no-services-rule)**

`stories/0023-ui-services-to-actions.story.md` · done · 2026-12-16

**Audit igiene root — limite 6 file .md in Modules/UI**

`stories/0024-ui-root-md-file-limit-audit.story.md` · done · 2026-12-16

**Risolve conflitti README + consolida docs/architecture case-dupes**

`stories/0025-ui-readme-architecture-conflict-cleanup.story.md` · done-partial · 2026-12-16
marker di conflitto non risolti; UI era stata esplicitamente deferred in quella sessione […]

**UI: risoluzione dei marker del merge HEAD vs laraxot/dev (commit e7e667b11)**

`stories/0026-ui-merge-conflict-resolution.story.md` · done · 2026-10-07

**[STORY] Services -> Actions nel modulo UI (residui riapparsi)**

`stories/0027-services-to-actions-ui.story.md` · done · 2026-10-08

**UI: marker del sync laraxot/dev nei nove file PHP di app/**

`stories/0029-ui-sync-marker-repair.story.md` · done · 2026-11-24

**Story: bonifica marker merge residui modulo UI**

`stories/0036-git-status-fleet-merge-markers-ui.story.md` · done · 2026-10-23

**UI — swarm cluster3 PHPStan 2026-10-06**

`stories/0039-cluster3-phpstan-swarm-2.story.md` · done · 2026-12-16

**UI — swarm cluster3 PHPStan 2026-10-06**

`stories/0040-cluster3-phpstan-swarm.story.md` · done · 2026-12-16

**UI guest header e layout pubblico**

`stories/0041-ui-guest-header-ux.story.md` · done · 2026-12-16

**STUB → 0012-idcolumn-mandatory-filament-tables**

`stories/0042-idcolumn-mandatory-filament-tables.story.md` · superseded · 2026-12-16

**UI guest header e layout pubblico**

`stories/0043-ui-guest-header-ux-2.story.md` · done · 2026-12-16

**Direttive Filament nel layout UI (progetti senza Cms)**

`stories/0044-filament-layout-directives.story.md` · done · 2026-11-16

**UI: fix errori PHPStan reali (method.staticCall su getFormSchema instance)**

`stories/0047-ui-phpstan-fix.story.md` · done · 2026-09-23

**UI: risoluzione dei marker del merge HEAD vs laraxot/dev (commit e7e667b11)**

`stories/0048-ui-merge-conflict-resolution.story.md` · done · 2026-10-07

**UI: marker del sync laraxot/dev nei nove file PHP di app/**

`stories/0049-ui-sync-marker-repair.story.md` · done · 2026-11-24

**Regressione marker di conflitto nel modulo UI — 316 file**

`stories/0050-merge-markers-regressione-c89696dc.story.md` · done · 2026-12-16

**Rimuovere i marker di conflitto git committati nel modulo UI**

`stories/0051-merge-conflict-markers-cleanup.story.md` · done · 2026-12-16

**[STORY] Services -> Actions nel modulo UI (residui riapparsi)**

`stories/0052-services-to-actions-ui.story.md` · done · 2026-10-08

**Story: bonifica marker merge residui modulo UI**

`stories/0059-git-status-fleet-merge-markers-ui.story.md` · done · 2026-10-23

**UI: fix errori PHPStan reali (method.staticCall su getFormSchema instance)**

`stories/0062-ui-phpstan-fix.story.md` · done · 2026-09-23

**UI: fix errori PHPStan reali (method.staticCall su getFormSchema instance)**

`stories/0063-ui-phpstan-fix.story.md` · done · 2026-09-23

**UI: risoluzione dei marker del merge HEAD vs laraxot/dev (commit e7e667b11)**

`stories/0064-ui-merge-conflict-resolution.story.md` · done · 2026-10-07

**UI: marker del sync laraxot/dev nei nove file PHP di app/**

`stories/0065-ui-sync-marker-repair.story.md` · done · 2026-11-24

**Rimuovere i marker di conflitto git committati nel modulo UI**

`stories/0066-merge-conflict-markers-cleanup.story.md` · done · 2026-12-16

**[STORY] Services -> Actions nel modulo UI (residui riapparsi)**

`stories/0067-services-to-actions-ui.story.md` · done · 2026-10-08


<a id="readme-c274e4859c"></a>

## UI Module Roadmap

Fonte `roadmap/README.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "UI Module Roadmap"
qmd: "ui roadmap readme md"
type: note
tags: [documentation]
~~~

</details>

> "UI components and design system for the Laraxot ecosystem with reusable components and design tokens."

#### 🎯 Vision

Provide a **comprehensive UI toolkit** that includes:

- ✅ Reusable components
- ✅ Design system
- ✅ Theme support
- ✅ Responsive design
- ✅ Accessibility features
- ✅ Component documentation

#### 📊 Current Status

##### Overall Progress: 60% Complete

| Category | Status | Progress |
|----------|--------|----------|
| Components | 🔄 In Progress | 70% |
| Design System | 🔄 In Progress | 60% |
| Theme Support | ✅ Complete | 100% |
| Responsive Design | 🔄 In Progress | 50% |
| Accessibility | 🔄 In Progress | 40% |
| Documentation | 🔄 In Progress | 30% |

#### 🏗️ Key Features

##### 1. Components
- Button components
- Form components
- Card components
- Navigation components
- Modal components

##### 2. Design System
- Color palette
- Typography scale
- Spacing system
- Border radius
- Shadow system

##### 3. Theme Support
- Light theme
- Dark theme
- Custom themes
- Theme switching
- Theme persistence

##### 4. Responsive Design
- Mobile-first design
- Breakpoint system
- Grid system
- Responsive components
- Touch-friendly

##### 5. Accessibility
- ARIA labels
- Keyboard navigation
- Screen reader support
- Color contrast
- Focus indicators

---


<a id="bottlenecks-0674073caf"></a>

## bottlenecks

Fonte `roadmap/bottlenecks.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "bottlenecks"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "bottlenecks"
issues: []
discussions: []
module: theme
topic: bottlenecks
canonical: ../../../../Themes/docs/shared-components/bottlenecks-Modules.md
status: stub
~~~

</details>

See canonical documentation: ../../../../Themes/docs/shared-components/bottlenecks-Modules.md


<a id="component-system-445982c6b0"></a>

## component system

Fonte `roadmap/component-system.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "component system"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "component system"
issues: []
discussions: []
status: draft
~~~

</details>

# Sistema Componenti UI

## 📊 Stato Implementazione
Completamento: 35%

## 🎯 Obiettivi
1. Creare un sistema di componenti tipizzato e riutilizzabile
2. Garantire consistenza visiva e comportamentale
3. Migliorare la developer experience
4. Ottimizzare le performance di rendering

## 🤔 Sfide di Design

### 1. Tipizzazione Componenti
- Necessità di mantenere type safety tra props e rendering
- Gestione stati complessi nei componenti dinamici
- Validazione props a runtime

### 2. Theming System
- Integrazione con il sistema di temi
- Supporto per dark/light mode
- Customizzazione per tenant specifici

### 3. Performance
- Lazy loading dei componenti
- Ottimizzazione del rendering
- Caching view compilate

## 💡 Soluzioni Proposte

### 1. Component Base Class
```php
abstract class XotBaseUIComponent
{
    protected array $props = [];
    protected ?View $compiledView = null;

    abstract public function render(): View;

    protected function validateProps(): void
    {
        // Implementazione validazione
    }

    protected function compileView(): View
    {
        if ($this->compiledView === null) {
            $this->compiledView = $this->render();
        }
        return $this->compiledView;
    }
}
```

### 2. Component Registry
```php
class ComponentRegistry
{
    /** @var array<string, class-string<XotBaseUIComponent>> */
    protected array $components = [];

    public function register(string $name, string $componentClass): void
    {
        $this->components[$name] = $componentClass;
    }
}
```

## 📝 Steps Implementazione

### Fase 1: Foundation (✅ Completato)
1. ✅ Definire interfacce base
2. ✅ Implementare component registry
3. ✅ Setup sistema di build
4. ✅ Configurare testing environment

### Fase 2: Core Components (🏗️ In Progress)
1. ✅ Button component
2. ✅ Input component
3. 🏗️ Form component
4. 📝 Table component
5. 📝 Modal component

### Fase 3: Advanced Features
1. 📝 Lazy loading
2. 📝 State management
3. 📝 Animation system
4. 📝 Accessibility hooks
5. 📝 Performance monitoring

## 🎭 Edge Cases

1. **Dynamic Props**
```php
// Problema: Props dinamiche non tipizzate
public function setProps(array $props)

// Soluzione: Type guard con validazione
public function setProps(ComponentProps $props): void
{
    $this->validateProps($props);
    $this->props = $props->toArray();
}
```

2. **Nested Components**
```php
// Problema: Perdita type safety in nesting
$component->addChild($child)

// Soluzione: Type constraints
public function addChild(XotBaseUIComponent $child): void
{
    $this->validateChildComponent($child);
    $this->children[] = $child;
}
```

## ✅ Code Review Checklist

1. Type Safety
   - [ ] Props tipizzate
   - [ ] Return types definiti
   - [ ] Validazioni implementate

2. Performance
   - [ ] View caching configurato
   - [ ] Lazy loading dove necessario
   - [ ] Asset optimization

3. Testing
   - [ ] Unit tests per ogni componente
   - [ ] Integration tests
   - [ ] Performance benchmarks

## 🚀 Performance Considerations

1. **View Caching**
```php
protected function getCachedView(): View
{
    $cacheKey = $this->getCacheKey();
    return Cache::remember($cacheKey, now()->addHour(), function () {
        return $this->render();
    });
}
```

2. **Lazy Props**
```php
protected function resolveLazyProp(string $key): mixed
{
    return $this->props[$key] instanceof Closure
        ? ($this->props[$key])()
        : $this->props[$key];
}
```

## 📚 Lessons Learned

1. Importanza della type safety per maintainability
2. Bilanciamento tra flessibilità e type constraints
3. Performance impact del view caching
4. Necessità di documentazione dettagliata

## 🔗 Resources

- [Component Architecture](../../../../../../docs/architettura/architecture/components.md)
- [Type System](docs/types/component_types.md)
- [Performance Guide](docs/performance/view_caching.md)
- [Testing Strategy](docs/testing/component_testing.md)

## 🤝 Contributing

1. Fork il repository
2. Crea un branch (`feature/component-name`)
3. Implementa i test
4. Documenta le modifiche
5. Submitti una PR

## ⚠️ Known Issues

1. **View Compilation**
   - Memory leak in nested components
   - Solution: Implement view garbage collection

2. **Prop Validation**
   - Performance impact con molti props
   - Solution: Lazy validation strategy

## 🎯 Next Steps

1. Completare form component
2. Implementare lazy loading
3. Migliorare test coverage
4. Documentare best practices
5. Ottimizzare performance
# Sistema Componenti UI

## 📊 Stato Implementazione
Completamento: 35%

## 🎯 Obiettivi
1. Creare un sistema di componenti tipizzato e riutilizzabile
2. Garantire consistenza visiva e comportamentale
3. Migliorare la developer experience
4. Ottimizzare le performance di rendering

## 🤔 Sfide di Design

### 1. Tipizzazione Componenti
- Necessità di mantenere type safety tra props e rendering
- Gestione stati complessi nei componenti dinamici
- Validazione props a runtime

### 2. Theming System
- Integrazione con il sistema di temi
- Supporto per dark/light mode
- Customizzazione per tenant specifici

### 3. Performance
- Lazy loading dei componenti
- Ottimizzazione del rendering
- Caching view compilate

## 💡 Soluzioni Proposte

### 1. Component Base Class
```php
abstract class XotBaseUIComponent
{
    protected array $props = [];
    protected ?View $compiledView = null;

    abstract public function render(): View;

    protected function validateProps(): void
    {
        // Implementazione validazione
    }

    protected function compileView(): View
    {
        if ($this->compiledView === null) {
            $this->compiledView = $this->render();
        }
        return $this->compiledView;
    }
}
```

### 2. Component Registry
```php
class ComponentRegistry
{
    /** @var array<string, class-string<XotBaseUIComponent>> */
    protected array $components = [];

    public function register(string $name, string $componentClass): void
    {
        $this->components[$name] = $componentClass;
    }
}
```

## 📝 Steps Implementazione

### Fase 1: Foundation (✅ Completato)
1. ✅ Definire interfacce base
2. ✅ Implementare component registry
3. ✅ Setup sistema di build
4. ✅ Configurare testing environment

### Fase 2: Core Components (🏗️ In Progress)
1. ✅ Button component
2. ✅ Input component
3. 🏗️ Form component
4. 📝 Table component
5. 📝 Modal component

### Fase 3: Advanced Features
1. 📝 Lazy loading
2. 📝 State management
3. 📝 Animation system
4. 📝 Accessibility hooks
5. 📝 Performance monitoring

## 🎭 Edge Cases

1. **Dynamic Props**
```php
// Problema: Props dinamiche non tipizzate
public function setProps(array $props)

// Soluzione: Type guard con validazione
public function setProps(ComponentProps $props): void
{
    $this->validateProps($props);
    $this->props = $props->toArray();
}
```

2. **Nested Components**
```php
// Problema: Perdita type safety in nesting
$component->addChild($child)

// Soluzione: Type constraints
public function addChild(XotBaseUIComponent $child): void
{
    $this->validateChildComponent($child);
    $this->children[] = $child;
}
```

## ✅ Code Review Checklist

1. Type Safety
   - [ ] Props tipizzate
   - [ ] Return types definiti
   - [ ] Validazioni implementate

2. Performance
   - [ ] View caching configurato
   - [ ] Lazy loading dove necessario
   - [ ] Asset optimization

3. Testing
   - [ ] Unit tests per ogni componente
   - [ ] Integration tests
   - [ ] Performance benchmarks

## 🚀 Performance Considerations

1. **View Caching**
```php
protected function getCachedView(): View
{
    $cacheKey = $this->getCacheKey();
    return Cache::remember($cacheKey, now()->addHour(), function () {
        return $this->render();
    });
}
```

2. **Lazy Props**
```php
protected function resolveLazyProp(string $key): mixed
{
    return $this->props[$key] instanceof Closure
        ? ($this->props[$key])()
        : $this->props[$key];
}
```

## 📚 Lessons Learned

1. Importanza della type safety per maintainability
2. Bilanciamento tra flessibilità e type constraints
3. Performance impact del view caching
4. Necessità di documentazione dettagliata

## 🔗 Resources

- [Component Architecture](../../../../../../docs/architettura/architecture/components.md)
- [Type System](docs/types/component_types.md)
- [Performance Guide](docs/performance/view_caching.md)
- [Testing Strategy](docs/testing/component_testing.md)

## 🤝 Contributing

1. Fork il repository
2. Crea un branch (`feature/component-name`)
3. Implementa i test
4. Documenta le modifiche
5. Submitti una PR

## ⚠️ Known Issues

1. **View Compilation**
   - Memory leak in nested components
   - Solution: Implement view garbage collection

2. **Prop Validation**
   - Performance impact con molti props
   - Solution: Lazy validation strategy

## 🎯 Next Steps

1. Completare form component
2. Implementare lazy loading
3. Migliorare test coverage
4. Documentare best practices
5. Ottimizzare performance


<a id="component-system-ddccc4d4fb"></a>

## Sistema Componenti UI

Fonte `roadmap/component_system.md` · stato superseded

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Sistema Componenti UI"
type: note
created: 2026-01-20
updated: 2026-10-18
module: UI
tags: [docs, ui, roadmap]
status: superseded
superseded_by: ../development/roadmap/component-system.md
~~~

</details>

Testo uguale o quasi a [component system](#component-system-445982c6b0). Originale: `git show f6c6bfbc93:laravel/Modules/UI/docs/wiki/reference/raccolta-storie-e-requisiti.md`.


<a id="form-component-f3a1891d4a"></a>

## form component

Fonte `roadmap/form-component.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "form component"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "form component"
issues: []
discussions: []
status: draft
~~~

</details>

# Form Component

## 📊 Stato Implementazione
Completamento: 45%

## 🎯 Obiettivi
1. Creare un form builder tipizzato e flessibile
2. Integrare validazione lato client e server
3. Supportare form dinamici e nested
4. Ottimizzare la UX con feedback immediato

## 🤔 Sfide di Design

### 1. Type Safety
- Validazione input tipizzata
- Gestione form nidificati
- Type inference per campi dinamici

### 2. Validazione
- Sincronizzazione client/server
- Validazione real-time
- Custom validation rules

### 3. State Management
- Form state tracking
- Dirty checking
- Error handling

## 💡 Soluzioni Proposte

### 1. Form Builder
```php
class FormBuilder extends XotBaseUIComponent
{
    /** @var array<string, FormField> */
    protected array $fields = [];

    /** @var array<string, mixed> */
    protected array $values = [];

    public function addField(string $name, FormField $field): self
    {
        $this->fields[$name] = $field;
        return $this;
    }

    public function validate(): ValidationResult
    {
        return $this->validator->validate($this->values);
    }
}
```

### 2. Form Field Type System
```php
abstract class FormField
{
    protected string $name;
    protected string $label;
    protected bool $required = false;
    protected ?string $placeholder = null;
    protected array $validators = [];

    abstract public function render(): View;
    abstract public function validate($value): ValidationResult;
}

class InputField extends FormField
{
    protected string $type = 'text';
    protected ?int $maxLength = null;
    protected ?string $pattern = null;

    public function setType(string $type): self
    {
        $this->type = $type;
        return $this;
    }
}
```

## 📝 Steps Implementazione

### Fase 1: Core (✅ Completato)
1. ✅ Form builder base
2. ✅ Field type system
3. ✅ Basic validation
4. ✅ Event system

### Fase 2: Fields (🏗️ In Progress)
1. ✅ Text input
2. ✅ Select
3. 🏗️ Checkbox/Radio
4. 🏗️ File upload
5. 📝 Rich text editor

### Fase 3: Advanced Features
1. 📝 Dynamic fields
2. 📝 Nested forms
3. 📝 Custom validators
4. 📝 Auto-save
5. 📝 Multi-step forms

## 🎭 Edge Cases

1. **Nested Data**
```php
// Problema: Validazione dati nidificati
$form->validate(['user' => ['name' => 'John']])

// Soluzione: Dot notation validator
class NestedValidator implements ValidatorInterface
{
    public function validate(array $data): ValidationResult
    {
        return $this->validateNested(Arr::dot($data));
    }
}
```

2. **Dynamic Fields**
```php
// Problema: Type safety con campi dinamici
$form->addDynamicField('custom_field')

// Soluzione: Field type registry
class DynamicField extends FormField
{
    public function __construct(
        protected FieldTypeRegistry $registry,
        protected string $fieldType
    ) {
        $this->validator = $registry->getValidator($fieldType);
    }
}
```

## ✅ Code Review Checklist

1. Type Safety
   - [ ] Field types definiti
   - [ ] Validation rules tipizzate
   - [ ] Event handlers typed

2. Validation
   - [ ] Client validation
   - [ ] Server validation
   - [ ] Custom rules support

3. UX
   - [ ] Error messages
   - [ ] Loading states
   - [ ] Success feedback

## 🚀 Performance Considerations

1. **Lazy Validation**
```php
protected function validateField(string $name): void
{
    if (!isset($this->dirtyFields[$name])) {
        return;
    }

    $result = $this->fields[$name]->validate(
        $this->values[$name]
    );

    $this->errors[$name] = $result->errors();
}
```

2. **State Management**
```php
class FormState
{
    /** @var array<string, mixed> */
    protected array $initialValues = [];

    /** @var array<string, mixed> */
    protected array $currentValues = [];

    public function isDirty(string $field): bool
    {
        return $this->initialValues[$field] !==
               $this->currentValues[$field];
    }
}
```

## 📚 Lessons Learned

1. Importanza della validazione incrementale
2. Necessità di type safety per nested data
3. UX critical per form complessi
4. Performance impact della validazione real-time

## 🔗 Resources

- [Form Architecture](../../../../../../docs/architettura/architecture/forms.md)
- [Validation System](docs/validation/rules.md)
- [Field Types](docs/fields/types.md)
- [State Management](docs/state/form_state.md)

## 🤝 Contributing

1. Implementa nuovi field types
2. Aggiungi custom validators
3. Migliora la documentazione
4. Scrivi test
5. Ottimizza performance

## ⚠️ Known Issues

1. **Nested Validation**
   - Performance con form deeply nested
   - Solution: Validation caching

2. **Dynamic Fields**
   - Type safety compromessa
   - Solution: Typed field registry

## 🎯 Next Steps

1. Completare checkbox/radio components
2. Implementare file upload
3. Aggiungere nested form support
4. Migliorare validation performance
5. Documentare best practices
# Form Component

## 📊 Stato Implementazione
Completamento: 45%

## 🎯 Obiettivi
1. Creare un form builder tipizzato e flessibile
2. Integrare validazione lato client e server
3. Supportare form dinamici e nested
4. Ottimizzare la UX con feedback immediato

## 🤔 Sfide di Design

### 1. Type Safety
- Validazione input tipizzata
- Gestione form nidificati
- Type inference per campi dinamici

### 2. Validazione
- Sincronizzazione client/server
- Validazione real-time
- Custom validation rules

### 3. State Management
- Form state tracking
- Dirty checking
- Error handling

## 💡 Soluzioni Proposte

### 1. Form Builder
```php
class FormBuilder extends XotBaseUIComponent
{
    /** @var array<string, FormField> */
    protected array $fields = [];

    /** @var array<string, mixed> */
    protected array $values = [];

    public function addField(string $name, FormField $field): self
    {
        $this->fields[$name] = $field;
        return $this;
    }

    public function validate(): ValidationResult
    {
        return $this->validator->validate($this->values);
    }
}
```

### 2. Form Field Type System
```php
abstract class FormField
{
    protected string $name;
    protected string $label;
    protected bool $required = false;
    protected ?string $placeholder = null;
    protected array $validators = [];

    abstract public function render(): View;
    abstract public function validate($value): ValidationResult;
}

class InputField extends FormField
{
    protected string $type = 'text';
    protected ?int $maxLength = null;
    protected ?string $pattern = null;

    public function setType(string $type): self
    {
        $this->type = $type;
        return $this;
    }
}
```

## 📝 Steps Implementazione

### Fase 1: Core (✅ Completato)
1. ✅ Form builder base
2. ✅ Field type system
3. ✅ Basic validation
4. ✅ Event system

### Fase 2: Fields (🏗️ In Progress)
1. ✅ Text input
2. ✅ Select
3. 🏗️ Checkbox/Radio
4. 🏗️ File upload
5. 📝 Rich text editor

### Fase 3: Advanced Features
1. 📝 Dynamic fields
2. 📝 Nested forms
3. 📝 Custom validators
4. 📝 Auto-save
5. 📝 Multi-step forms

## 🎭 Edge Cases

1. **Nested Data**
```php
// Problema: Validazione dati nidificati
$form->validate(['user' => ['name' => 'John']])

// Soluzione: Dot notation validator
class NestedValidator implements ValidatorInterface
{
    public function validate(array $data): ValidationResult
    {
        return $this->validateNested(Arr::dot($data));
    }
}
```

2. **Dynamic Fields**
```php
// Problema: Type safety con campi dinamici
$form->addDynamicField('custom_field')

// Soluzione: Field type registry
class DynamicField extends FormField
{
    public function __construct(
        protected FieldTypeRegistry $registry,
        protected string $fieldType
    ) {
        $this->validator = $registry->getValidator($fieldType);
    }
}
```

## ✅ Code Review Checklist

1. Type Safety
   - [ ] Field types definiti
   - [ ] Validation rules tipizzate
   - [ ] Event handlers typed

2. Validation
   - [ ] Client validation
   - [ ] Server validation
   - [ ] Custom rules support

3. UX
   - [ ] Error messages
   - [ ] Loading states
   - [ ] Success feedback

## 🚀 Performance Considerations

1. **Lazy Validation**
```php
protected function validateField(string $name): void
{
    if (!isset($this->dirtyFields[$name])) {
        return;
    }

    $result = $this->fields[$name]->validate(
        $this->values[$name]
    );

    $this->errors[$name] = $result->errors();
}
```

2. **State Management**
```php
class FormState
{
    /** @var array<string, mixed> */
    protected array $initialValues = [];

    /** @var array<string, mixed> */
    protected array $currentValues = [];

    public function isDirty(string $field): bool
    {
        return $this->initialValues[$field] !==
               $this->currentValues[$field];
    }
}
```

## 📚 Lessons Learned

1. Importanza della validazione incrementale
2. Necessità di type safety per nested data
3. UX critical per form complessi
4. Performance impact della validazione real-time

## 🔗 Resources

- [Form Architecture](../../../../../../docs/architettura/architecture/forms.md)
- [Validation System](docs/validation/rules.md)
- [Field Types](docs/fields/types.md)
- [State Management](docs/state/form_state.md)

## 🤝 Contributing

1. Implementa nuovi field types
2. Aggiungi custom validators
3. Migliora la documentazione
4. Scrivi test
5. Ottimizza performance

## ⚠️ Known Issues

1. **Nested Validation**
   - Performance con form deeply nested
   - Solution: Validation caching

2. **Dynamic Fields**
   - Type safety compromessa
   - Solution: Typed field registry

## 🎯 Next Steps

1. Completare checkbox/radio components
2. Implementare file upload
3. Aggiungere nested form support
4. Migliorare validation performance
5. Documentare best practices


<a id="form-components-e8027a317b"></a>

## form components

Fonte `roadmap/form-components.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "form components"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "form components"
issues: []
discussions: []
module: theme
topic: form-components
canonical: ../../../../Themes/docs/shared-components/form-components.md
status: stub
~~~

</details>

See canonical documentation: ../../../../Themes/docs/shared-components/form-components.md


<a id="form-component-ef9689bf7b"></a>

## Form Component

Fonte `roadmap/form_component.md` · stato superseded

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Form Component"
type: note
created: 2026-01-20
updated: 2026-10-18
module: UI
tags: [docs, ui, roadmap]
status: superseded
superseded_by: ../development/roadmap/form-component.md
~~~

</details>

Testo uguale o quasi a [form component](#form-component-f3a1891d4a). Originale: `git show f6c6bfbc93:laravel/Modules/UI/docs/wiki/reference/raccolta-storie-e-requisiti.md`.


<a id="theme-system-6de9b1da58"></a>

## theme system

Fonte `roadmap/theme-system.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "theme system"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "theme system"
issues: []
discussions: []
status: draft
~~~

</details>

# Sistema di Theming

## 📊 Stato Implementazione
Completamento: 40%

## 🎯 Obiettivi
1. Sistema di theming flessibile e tipizzato
2. Supporto per temi multi-tenant
3. Dark/Light mode automatico
4. Customizzazione component-level

## 🤔 Sfide di Design

### 1. Theme Configuration
- Gestione gerarchica dei temi
- Override per tenant specifici
- Tipizzazione configurazioni

### 2. Runtime Theming
- Switch tema dinamico
- Caching configurazioni
- Performance ottimizzazione

### 3. Component Integration
- Theme props injection
- Styled components
- CSS-in-JS solution

## 💡 Soluzioni Proposte

### 1. Theme Registry
```php
class ThemeRegistry
{
    /** @var array<string, Theme> */
    protected array $themes = [];

    /** @var array<string, array<string, mixed>> */
    protected array $overrides = [];

    public function register(Theme $theme): void
    {
        $this->themes[$theme->getName()] = $theme;
    }

    public function override(string $tenant, array $config): void
    {
        $this->overrides[$tenant] = $config;
    }
}
```

### 2. Theme Configuration
```php
class Theme
{
    public function __construct(
        protected string $name,
        protected array $config,
        protected ?string $parent = null
    ) {}

    public function resolve(string $path, $default = null)
    {
        return Arr::get($this->config, $path, $default);
    }

    public function extend(array $overrides): self
    {
        return new self(
            $this->name,
            array_merge($this->config, $overrides),
            $this->parent
        );
    }
}
```

## 📝 Steps Implementazione

### Fase 1: Core (✅ Completato)
1. ✅ Theme registry
2. ✅ Base configuration
3. ✅ Theme inheritance
4. ✅ Basic overrides

### Fase 2: Features (🏗️ In Progress)
1. ✅ Dark/Light mode
2. ✅ Tenant overrides
3. 🏗️ Component theming
4. 🏗️ Runtime switching
5. 📝 CSS-in-JS

### Fase 3: Advanced
1. 📝 Theme presets
2. 📝 Custom schemes
3. 📝 Theme builder
4. 📝 Export/Import
5. 📝 Theme preview

## 🎭 Edge Cases

1. **Theme Inheritance**
```php
// Problema: Risoluzione conflitti
$theme->resolve('button.primary.color')

// Soluzione: Cascade resolver
class ThemeResolver
{
    public function resolve(Theme $theme, string $path)
    {
        $value = $theme->resolve($path);
        if ($value === null && $theme->hasParent()) {
            return $this->resolve(
                $theme->getParent(),
                $path
            );
        }
        return $value;
    }
}
```

2. **Runtime Changes**
```php
// Problema: Cache invalidation
$theme->updateConfig(['color' => 'blue'])

// Soluzione: Version-based cache
class ThemeCache
{
    public function get(Theme $theme): array
    {
        $version = $theme->getVersion();
        return Cache::tags(['theme'])
            ->remember(
                "theme:{$theme->getName()}:$version",
                now()->addDay(),
                fn() => $theme->all()
            );
    }
}
```

## ✅ Code Review Checklist

1. Configuration
   - [ ] Theme structure
   - [ ] Inheritance chain
   - [ ] Override system

2. Performance
   - [ ] Cache strategy
   - [ ] CSS optimization
   - [ ] Runtime switching

3. Integration
   - [ ] Component support
   - [ ] Tenant handling
   - [ ] Mode switching

## 🚀 Performance Considerations

1. **Theme Caching**
```php
class CachedTheme extends Theme
{
    protected function resolveValue(string $path): mixed
    {
        return Cache::tags(['theme', $this->name])
            ->remember(
                "theme:{$this->name}:$path",
                now()->addHour(),
                fn() => parent::resolveValue($path)
            );
    }
}
```

2. **CSS Generation**
```php
class ThemeCompiler
{
    public function compile(Theme $theme): string
    {
        return Cache::tags(['theme-css'])
            ->remember(
                "theme-css:{$theme->getName()}",
                now()->addDay(),
                fn() => $this->generateCSS($theme)
            );
    }
}
```

## 📚 Lessons Learned

1. Importanza della cache per performance
2. Necessità di type safety in configurazione
3. Flessibilità per multi-tenant
4. Ottimizzazione CSS runtime

## 🔗 Resources

- [Theme Architecture](../../../../../../docs/architettura/architecture/themes.md)
- [Configuration Guide](docs/themes/config.md)
- [Component Theming](docs/themes/components.md)
- [Performance Tips](docs/themes/performance.md)

## 🤝 Contributing

1. Crea nuovi preset
2. Migliora performance
3. Aggiungi features
4. Documenta uso
5. Testa compatibilità

## ⚠️ Known Issues

1. **CSS Generation**
   - Memory usage con molti temi
   - Solution: Chunked compilation

2. **Theme Switching**
   - Flash of unstyled content
   - Solution: Critical CSS injection

## 🎯 Next Steps

1. Completare component theming
2. Implementare CSS-in-JS
3. Ottimizzare caching
4. Aggiungere theme builder
5. Migliorare documentazione
# Sistema di Theming

## 📊 Stato Implementazione
Completamento: 40%

## 🎯 Obiettivi
1. Sistema di theming flessibile e tipizzato
2. Supporto per temi multi-tenant
3. Dark/Light mode automatico
4. Customizzazione component-level

## 🤔 Sfide di Design

### 1. Theme Configuration
- Gestione gerarchica dei temi
- Override per tenant specifici
- Tipizzazione configurazioni

### 2. Runtime Theming
- Switch tema dinamico
- Caching configurazioni
- Performance ottimizzazione

### 3. Component Integration
- Theme props injection
- Styled components
- CSS-in-JS solution

## 💡 Soluzioni Proposte

### 1. Theme Registry
```php
class ThemeRegistry
{
    /** @var array<string, Theme> */
    protected array $themes = [];

    /** @var array<string, array<string, mixed>> */
    protected array $overrides = [];

    public function register(Theme $theme): void
    {
        $this->themes[$theme->getName()] = $theme;
    }

    public function override(string $tenant, array $config): void
    {
        $this->overrides[$tenant] = $config;
    }
}
```

### 2. Theme Configuration
```php
class Theme
{
    public function __construct(
        protected string $name,
        protected array $config,
        protected ?string $parent = null
    ) {}

    public function resolve(string $path, $default = null)
    {
        return Arr::get($this->config, $path, $default);
    }

    public function extend(array $overrides): self
    {
        return new self(
            $this->name,
            array_merge($this->config, $overrides),
            $this->parent
        );
    }
}
```

## 📝 Steps Implementazione

### Fase 1: Core (✅ Completato)
1. ✅ Theme registry
2. ✅ Base configuration
3. ✅ Theme inheritance
4. ✅ Basic overrides

### Fase 2: Features (🏗️ In Progress)
1. ✅ Dark/Light mode
2. ✅ Tenant overrides
3. 🏗️ Component theming
4. 🏗️ Runtime switching
5. 📝 CSS-in-JS

### Fase 3: Advanced
1. 📝 Theme presets
2. 📝 Custom schemes
3. 📝 Theme builder
4. 📝 Export/Import
5. 📝 Theme preview

## 🎭 Edge Cases

1. **Theme Inheritance**
```php
// Problema: Risoluzione conflitti
$theme->resolve('button.primary.color')

// Soluzione: Cascade resolver
class ThemeResolver
{
    public function resolve(Theme $theme, string $path)
    {
        $value = $theme->resolve($path);
        if ($value === null && $theme->hasParent()) {
            return $this->resolve(
                $theme->getParent(),
                $path
            );
        }
        return $value;
    }
}
```

2. **Runtime Changes**
```php
// Problema: Cache invalidation
$theme->updateConfig(['color' => 'blue'])

// Soluzione: Version-based cache
class ThemeCache
{
    public function get(Theme $theme): array
    {
        $version = $theme->getVersion();
        return Cache::tags(['theme'])
            ->remember(
                "theme:{$theme->getName()}:$version",
                now()->addDay(),
                fn() => $theme->all()
            );
    }
}
```

## ✅ Code Review Checklist

1. Configuration
   - [ ] Theme structure
   - [ ] Inheritance chain
   - [ ] Override system

2. Performance
   - [ ] Cache strategy
   - [ ] CSS optimization
   - [ ] Runtime switching

3. Integration
   - [ ] Component support
   - [ ] Tenant handling
   - [ ] Mode switching

## 🚀 Performance Considerations

1. **Theme Caching**
```php
class CachedTheme extends Theme
{
    protected function resolveValue(string $path): mixed
    {
        return Cache::tags(['theme', $this->name])
            ->remember(
                "theme:{$this->name}:$path",
                now()->addHour(),
                fn() => parent::resolveValue($path)
            );
    }
}
```

2. **CSS Generation**
```php
class ThemeCompiler
{
    public function compile(Theme $theme): string
    {
        return Cache::tags(['theme-css'])
            ->remember(
                "theme-css:{$theme->getName()}",
                now()->addDay(),
                fn() => $this->generateCSS($theme)
            );
    }
}
```

## 📚 Lessons Learned

1. Importanza della cache per performance
2. Necessità di type safety in configurazione
3. Flessibilità per multi-tenant
4. Ottimizzazione CSS runtime

## 🔗 Resources

- [Theme Architecture](../../../../../../docs/architettura/architecture/themes.md)
- [Configuration Guide](docs/themes/config.md)
- [Component Theming](docs/themes/components.md)
- [Performance Tips](docs/themes/performance.md)

## 🤝 Contributing

1. Crea nuovi preset
2. Migliora performance
3. Aggiungi features
4. Documenta uso
5. Testa compatibilità

## ⚠️ Known Issues

1. **CSS Generation**
   - Memory usage con molti temi
   - Solution: Chunked compilation

2. **Theme Switching**
   - Flash of unstyled content
   - Solution: Critical CSS injection

## 🎯 Next Steps

1. Completare component theming
2. Implementare CSS-in-JS
3. Ottimizzare caching
4. Aggiungere theme builder
5. Migliorare documentazione


<a id="theme-system-95712a8ea9"></a>

## Sistema di Theming

Fonte `roadmap/theme_system.md` · stato superseded

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Sistema di Theming"
type: note
created: 2026-01-20
updated: 2026-10-18
module: UI
tags: [docs, ui, roadmap]
status: superseded
superseded_by: ../development/roadmap/theme-system.md
~~~

</details>

Testo uguale o quasi a [theme system](#theme-system-6de9b1da58). Originale: `git show f6c6bfbc93:laravel/Modules/UI/docs/wiki/reference/raccolta-storie-e-requisiti.md`.


<a id="roadmap-51abe96bc4"></a>

## UI Module - Complete Roadmap 2026

Fonte `roadmap.md` · stato draft

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "UI Module - Complete Roadmap 2026"
qmd: "ui roadmap md"
type: note
tags: [documentation]
created: 2025
status: draft
~~~

</details>

**Generated**: 2026-01-02
**Status**: Component Library & Design System
**Methodology**: Super Mucca (DRY + KISS + Deep Understanding)
**PHPStan Level**: 10 ✅ (0 errors)

---

#### 🎯 **MODULE IDENTITY**

##### **Domain**: Component Library & Design System
##### **Purpose**: Unified UI/UX layer for all modules through Filament extensions
##### **Philosophy**: "Extend without replacing, reuse without duplicating"

**Core Mission**: Provide a comprehensive, reusable component library that extends Filament v4 capabilities while maintaining consistency, accessibility, and developer happiness across all 17 modules.

---

#### 🧠 **DEEP UNDERSTANDING - The Component Ecosystem**

##### **The UI Philosophy Trinity**

**UI** (from "User Interface") embodies the **THREE PILLARS OF VISUAL HARMONY**:

```
EXTEND ←→ REUSE ←→ TRANSLATE

Enhance Filament   Zero Duplication   Auto Localization
     ↓                   ↓                    ↓
Custom Components    Shared Library     TransTrait System
IconStateColumn     DRY Components      No ->label() Ever
InlineDatePicker    56 Components       Convention Over
RadioBadge          14 Blocks           Configuration
```

##### **Architectural DNA - The Component Hierarchy**

```
UI Module Architecture (The Sacred Extension Pattern):
├── Table Columns (8)              # Enhanced data visualization
│   ├── IconStateColumn            # State machine integration
│   ├── TreeColumn                 # Hierarchical data display
│   └── GroupColumn                # Logical column grouping
├── Form Components (15)           # Enhanced user input
│   ├── InlineDatePicker           # Always-visible calendar
│   ├── LocationSelector           # Geographic data selection
│   └── OpeningHoursField          # Business hours management
├── Widgets (11)                   # Dashboard & display elements
│   ├── UserCalendarWidget         # Event calendar integration
│   ├── DarkModeSwitcherWidget     # Theme switching
│   └── StatsOverviewWidget        # KPI dashboard
├── Blocks (14)                    # CMS content building
│   ├── HeroBlock                  # Homepage hero sections
│   ├── ContactBlock               # Contact forms
│   └── GalleryBlock               # Image galleries
└── Design System                  # Consistent styling & patterns
    ├── TableLayoutEnum            # LIST/GRID responsive switching
    ├── TransTrait                 # Automatic translations
    └── Convention Over Config     # Zero-configuration usage
```

##### **The Zen of Component Design**

*"A component that needs explanation is a component that needs redesigning."*

**Seven Sacred Principles of UI Design**:
1. **Extension Over Replacement**: Enhance Filament, never replace it
2. **Reusability**: One component, infinite uses across modules
3. **Auto-Translation**: Never hardcode labels - always use TransTrait
4. **Convention Over Configuration**: Smart defaults, minimal setup
5. **Responsive by Design**: Components adapt to any screen size
6. **Accessibility First**: WCAG 2.1 AA compliance built-in
7. **Developer Happiness**: Simple to use, powerful when needed

---

#### 🔍 **BUSINESS LOGIC ANALYSIS**

##### **Critical Services Provided**

###### **1. Enhanced Table Columns (8 Components)**
```php
// State management visualization
IconStateColumn {
  Integration: Spatie ModelStates    // Seamless state transitions
  Features: Modal actions, tooltips   // Enhanced user interaction
  Usage: Status tracking, workflows   // Business process visibility

  // In any resource:
  IconStateColumn::make('status')
    ->transitions()  // Auto-discovers state transitions
    ->tooltip()      // Shows current state description
}

// Hierarchical data display
TreeColumn {
  Integration: Nested Set Models     // Tree structure visualization
  Features: Expand/collapse, icons   // Interactive hierarchy
  Usage: Categories, organizations   // Organizational charts

  TreeColumn::make('name')
    ->hierarchical()
    ->icons(['folder', 'file'])
}
```

###### **2. Advanced Form Components (15 Components)**
```php
// Always-visible date picker
InlineDatePicker {
  Philosophy: "No clicks to see calendar"
  Features: Enabled dates, Carbon localization
  Usage: Appointments, deadlines, schedules

  InlineDatePicker::make('appointment_date')
    ->enabledDates(fn() => $this->getAvailableDates())
    ->locale(app()->getLocale())
}

// Geographic location selector
LocationSelector {
  Philosophy: "Region → Province → CAP hierarchy"
  Features: Cascade selection, validation
  Usage: Addresses, service areas

  LocationSelector::make('location')
    ->regions()      // Auto-loads regions
    ->provinces()    // Filters by region
    ->postcodes()    // Filters by province
}

// Business hours management
OpeningHoursField {
  Philosophy: "Morning/afternoon split common in Italy"
  Features: Time ranges, closed days
  Usage: Business schedules, availability

  OpeningHoursField::make('hours')
    ->morningAfternoonSplit()
    ->closedDays(['sunday'])
}
```

###### **3. Intelligent Widgets (11 Components)**
```php
// User calendar with events
UserCalendarWidget {
  Integration: FullCalendar.js
  Features: Month/week/day views, drag-drop
  Usage: Scheduling, appointments, events

  protected function getEvents(): array
  {
    return $this->user->events()
      ->whereBetween('start', [$this->start, $this->end])
      ->get()
      ->map(fn($event) => [
        'title' => $event->title,
        'start' => $event->start,
        'color' => $event->type->getColor()
      ])
      ->toArray();
  }
}

// Dark mode theme switcher
DarkModeSwitcherWidget {
  Philosophy: "Instant theme switching without page reload"
  Features: System preference detection
  Usage: User preferences, accessibility

  // Auto-detects system dark mode
  // Persists user preference
  // Smooth transition animations
}
```

###### **4. CMS Content Blocks (14 Components)**
```php
// Hero section builder
HeroBlock {
  Features: Background images, call-to-action buttons
  Usage: Landing pages, marketing content

  HeroBlock::make()
    ->schema([
      TextInput::make('title'),
      Textarea::make('subtitle'),
      FileUpload::make('background_image'),
      TextInput::make('cta_text'),
      TextInput::make('cta_url')
    ])
}

// Contact form builder
ContactBlock {
  Features: Custom fields, validation, email delivery
  Usage: Customer inquiries, support requests

  ContactBlock::make()
    ->emailTo(config('mail.contact_email'))
    ->successMessage('Thank you for your message!')
}
```

###### **5. Design System Infrastructure**
```php
// Responsive table layout system
TableLayoutEnum {
  Philosophy: "LIST ↔ GRID seamless switching"
  Features: Session persistence, responsive breakpoints
  Usage: Any data table in any module

  enum TableLayoutEnum: string implements HasColor, HasIcon, HasLabel
  {
    use TransTrait;

    case LIST = 'list';
    case GRID = 'grid';

    public function toggle(): self {
      return $this === self::LIST ? self::GRID : self::LIST;
    }
  }
}

// Automatic translation trait
TransTrait {
  Philosophy: "Never use ->label() - always translate"
  Features: Multi-language support, fallbacks
  Usage: Every component, every text

  public function getLabel(): string {
    return $this->transClass(self::class, $this->value . '.label');
  }
}
```

---

#### 🚨 **CURRENT CRITICAL ISSUES**

##### **Issue #1: Component Documentation Gaps**
**Error**: Missing PHPDoc for 15+ components, unclear usage examples
**Root Cause**: Fast development without documentation-first approach
**Impact**: Developers duplicate components instead of reusing existing ones

##### **Issue #2: File System Clutter**
**Error**: `.bak`, `.disabled`, `.to_geo` files polluting codebase
**Root Cause**: Development artifacts not cleaned up
**Impact**: Confusion about which files are active, PHPStan noise

##### **Issue #3: Complex Component Maintainability**
**Error**: `OpeningHoursField` >100 lines, hard to test and extend
**Root Cause**: Single component trying to do too much
**Impact**: Reduced reusability, difficult maintenance

##### **Issue #4: Translation Coverage Gaps**
**Error**: Some components still use hardcoded `->label()` calls
**Root Cause**: Incomplete migration to TransTrait system
**Impact**: Inconsistent localization, breaks i18n strategy

---

#### 🎯 **2026 ROADMAP PRIORITIES**

##### **🔴 PHASE 1: Foundation Cleanup (THIS WEEK)**

###### **1.1 Component Documentation Standardization**
```php
// Problem: Missing documentation leads to component duplication
// Solution: Comprehensive PHPDoc with examples

/**
 * InlineDatePicker - Always-visible calendar component
 *
 * @purpose Eliminate date selection friction in forms
 * @philosophy "No clicks to see calendar"
 * @usage Appointments, deadlines, event scheduling
 *
 * @example
 * InlineDatePicker::make('appointment_date')
 *   ->enabledDates(fn() => $this->getAvailableDates())
 *   ->locale(app()->getLocale())
 *   ->minDate(now())
 *   ->maxDate(now()->addMonths(3))
 *
 * @extends \Filament\Forms\Components\DatePicker
 * @implements Carbon localization, enabled dates filtering
 */
class InlineDatePicker extends DatePicker
{
    // Implementation with full type hints
}
```

###### **1.2 File System Hygiene (DRY Violation)**
```bash
# Problem: Development artifacts cluttering codebase
# Solution: Clean removal and .gitignore updates

# Remove all backup/disabled files
find Modules/UI -name "*.bak" -delete
find Modules/UI -name "*.disabled" -delete
find Modules/UI -name "*.to_geo" -delete
find Modules/UI -name "*_backup" -delete

# Update .gitignore to prevent future pollution
echo "*.bak" >> .gitignore
echo "*.disabled" >> .gitignore
echo "*_backup" >> .gitignore
```

###### **1.3 Translation Completeness (Religious Violation)**
```php
// Problem: Hardcoded ->label() calls violate sacred rule
// Solution: Convert all hardcoded labels to TransTrait

// BEFORE (Heresy):
TextColumn::make('name')->label('Name')
Action::make('save')->label('Save')

// AFTER (Enlightenment):
TextColumn::make('name')  // Auto-translates via TransTrait
Action::make('save')      // Auto-translates via TransTrait

// In lang/en/fields.php:
'name' => [
    'label' => 'Name',
    'placeholder' => 'Enter name',
    'tooltip' => 'Full name of the person'
],

// In lang/en/actions.php:
'save' => [
    'label' => 'Save',
    'tooltip' => 'Save changes to database'
]
```

##### **🟡 PHASE 2: Component Enhancement (THIS MONTH)**

###### **2.1 Complex Component Refactoring**
```php
// Problem: OpeningHoursField is too complex (>100 lines)
// Solution: Extract sub-components

// BEFORE (Monolith):
class OpeningHoursField extends Field
{
    // 100+ lines handling:
    // - Morning/afternoon time slots
    // - Closed days management
    // - Validation rules
    // - UI rendering
}

// AFTER (Composition):
class OpeningHoursField extends Field
{
    protected function setUp(): void
    {
        $this->view('ui::forms.components.opening-hours-field');

        $this->childComponents([
            TimeSlot::make('morning'),
            TimeSlot::make('afternoon'),
            ClosedDays::make('closed_days'),
        ]);
    }
}

class TimeSlot extends Field { /* Focused on time range */ }
class ClosedDays extends Field { /* Focused on day selection */ }
```

###### **2.2 Advanced Component Features**
- Add keyboard navigation to all interactive components
- Implement proper ARIA labels and roles for accessibility
- Add component-level caching for expensive operations
- Create component testing utilities for modules

###### **2.3 Design System Consistency**
- Standardize color palettes across all components
- Implement consistent spacing and typography
- Create component variants (small, medium, large)
- Add theme integration for consistent styling

##### **🟢 PHASE 3: Next-Generation Features (NEXT QUARTER)**

###### **3.1 AI-Enhanced Components**
- Smart form validation with ML suggestions
- Auto-complete components with intelligent <nome progetto>ions
- Dynamic form generation based on data patterns
- Voice-controlled component interactions

###### **3.2 Advanced Interaction Patterns**
- Drag-and-drop component builders
- Real-time collaborative editing widgets
- Advanced data visualization components
- Virtual scrolling for large datasets

###### **3.3 Performance Optimization**
- Lazy loading for complex widgets
- Component-level code splitting
- Virtual DOM optimization for tables
- Service Worker integration for offline usage

---

#### 🧘 **ZEN PHILOSOPHY APPLICATIONS**

##### **The Five Elements of Component Harmony**

###### **1. Earth (Stability)**
*"Components are the unshakeable foundation of user experience"*
- Consistent API across all components
- Backward compatibility guaranteed
- Stable component lifecycle

###### **2. Water (Adaptability)**
*"Components flow into any module, any use case"*
- Responsive design by default
- Flexible configuration options
- Theme-aware styling

###### **3. Fire (Performance)**
*"Lightning-fast rendering, smooth interactions"*
- Lazy loading strategies
- Efficient change detection
- Optimized bundle sizes

###### **4. Air (Transparency)**
*"Invisible complexity, obvious functionality"*
- Convention over configuration
- Auto-discovery patterns
- Intuitive component APIs

###### **5. Void (Extensibility)**
*"Infinite possibilities from finite components"*
- Composable component architecture
- Plugin-based extensions
- Custom component creation tools

##### **The UI Component Mantras**

> **"Extend without replacing"** - Enhance Filament, never replace it
> **"Reuse without duplicating"** - One component, infinite applications
> **"Translate without hardcoding"** - TransTrait for everything
> **"Adapt without forcing"** - Responsive by design

---

#### 🔧 **IMPLEMENTATION STRATEGY**

##### **Super Mucca Methodology Application**

###### **DRY (Don't Repeat Yourself)**
- Single component library serving all 17 modules
- Shared design tokens and styling patterns
- Unified translation system via TransTrait
- Common interaction patterns across components

###### **KISS (Keep It Simple, Stupid)**
- Convention over configuration for component usage
- Clear component hierarchies (Table, Form, Widget, Block)
- Obvious naming conventions (InlineDatePicker, IconStateColumn)
- Minimal setup required for common use cases

###### **Deep Understanding**
- Know why each component exists and its primary use case
- Understand the performance implications of component choices
- Document the business value of UI consistency
- Plan for future accessibility and mobile requirements

---

#### 📊 **SUCCESS METRICS**

##### **Developer Experience Metrics**
- [ ] <5 minutes for new developer to create first form with UI components
- [ ] 90% reduction in custom component creation across modules
- [ ] Zero `->label()` hardcoded strings in codebase
- [ ] 100% component documentation coverage

##### **Performance Metrics**
- [ ] <100ms component rendering time for complex forms
- [ ] <50KB JavaScript bundle size per component
- [ ] 90% reduction in CSS duplication across modules
- [ ] 60fps smooth interactions on mobile devices

##### **Business Metrics**
- [ ] 95% user satisfaction with form interactions
- [ ] 40% faster form completion times
- [ ] 100% WCAG 2.1 AA accessibility compliance
- [ ] Zero UI-related customer support tickets

##### **Technical Metrics**
- [ ] 100% TypeScript coverage for component props
- [ ] 90% test coverage for all interactive components
- [ ] Zero component duplication across 17 modules
- [ ] <1 second component auto-complete in IDEs

---

#### 🎯 **IMMEDIATE ACTION ITEMS**

##### **Today**
- [ ] Remove all .bak, .disabled, and backup files from UI module
- [ ] Complete PHPDoc for all 56 components with usage examples
- [ ] Convert remaining hardcoded ->label() calls to TransTrait

##### **This Week**
- [ ] Refactor OpeningHoursField into composable sub-components
- [ ] Create comprehensive component testing utilities
- [ ] Implement missing accessibility features (ARIA, keyboard navigation)
- [ ] Add component performance monitoring

##### **This Month**
- [ ] Launch component documentation website with live examples
- [ ] Implement advanced component features (drag-drop, voice control)
- [ ] Create design system consistency audit tools
- [ ] Add AI-enhanced component suggestions

---

#### 🔮 **FUTURE VISION**

##### **UI 2.0 (2026 Q2)**
- AI-powered component recommendations
- Real-time collaborative component editing
- Voice-controlled form interactions
- Advanced data visualization components

##### **UI 3.0 (2027)**
- Augmented reality component previews
- Neural network-powered layout optimization
- Quantum-enhanced rendering performance
- Brain-computer interface compatibility

---

#### 📝 **DECISION LOG**

##### **Extension Over Replacement Decision**
**Date**: 2026-01-02
**Decision**: Always extend Filament components, never replace them
**Rationale**: Maintains upgrade compatibility, leverages Filament ecosystem

##### **No UIBase Classes Decision**
**Date**: 2026-01-02
**Decision**: UI module consumes XotBase, doesn't provide base classes
**Rationale**: Clear separation of concerns, UI is consumer not foundation

##### **TransTrait Mandatory Decision**
**Date**: 2026-01-02
**Decision**: Ban all hardcoded ->label() calls, mandate TransTrait usage
**Rationale**: Consistent i18n strategy, maintainable translations

##### **Component Composition Decision**
**Date**: 2026-01-02
**Decision**: Break complex components into composable sub-components
**Rationale**: Better testability, reusability, maintainability

---

#### 🏗️ **TECHNICAL ARCHITECTURE DETAILS**

##### **Component Hierarchy Philosophy**

```php
// Filament Native (Foundation)
DatePicker, IconColumn, Widget, Block

// Xot Foundation (When shared logic needed)
XotBaseWidget, XotBaseColumn, XotBaseServiceProvider

// UI Extensions (Business Logic)
InlineDatePicker extends DatePicker {
  // Business-specific enhancements
  // Maintains full Filament compatibility
}

// Module Usage (Consumer)
// In any module resource:
public function form(Form $form): Form {
  return $form->schema([
    InlineDatePicker::make('date'),  // Zero configuration
    LocationSelector::make('location'), // Smart defaults
  ]);
}
```

##### **Translation Architecture**

```php
// TransTrait Pattern (Used by all components)
trait TransTrait
{
    public function getLabel(): string
    {
        return $this->transClass(
            self::class,
            $this->value . '.label'
        );
    }

    protected function transClass(string $class, string $key): string
    {
        $module = $this->getModuleFromClass($class);
        return trans("{$module}::{$key}");
    }
}

// Directory Structure
lang/
├── en/
│   ├── fields.php      // name.label, email.placeholder
│   ├── actions.php     // save.label, cancel.tooltip
│   └── components.php  // inline-date-picker.tooltip
├── it/
└── de/

// Auto-resolution Pattern
InlineDatePicker::make('appointment_date')
// Auto-resolves to: trans('ui::fields.appointment_date.label')
```

##### **Responsive Design System**

```php
// TableLayoutEnum Pattern
enum TableLayoutEnum: string implements HasColor, HasIcon, HasLabel
{
    use TransTrait;

    case LIST = 'list';
    case GRID = 'grid';

    public function toggle(): self
    {
        return match ($this) {
            self::LIST => self::GRID,
            self::GRID => self::LIST,
        };
    }

    public function getTableContentGrid(): ?array
    {
        return match ($this) {
            self::LIST => null,
            self::GRID => [
                'md' => 2,
                'xl' => 3,
                '2xl' => 4,
            ],
        };
    }
}

// Usage in any table
HeaderAction::make('layout')
    ->icon(fn() => $this->tableLayout->getIcon())
    ->action(fn() => $this->toggleTableLayout())
    ->tooltip(fn() => $this->tableLayout->getLabel())
```

##### **Component Extension Patterns**

```php
// Pattern 1: Direct Filament Extension (Simple components)
class IconStateColumn extends IconColumn
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->state(fn($record) => $record->status);
        $this->icon(fn($state) => $state->getIcon());
        $this->color(fn($state) => $state->getColor());
    }
}

// Pattern 2: XotBase Extension (Shared logic needed)
class TreeColumn extends XotBaseColumn
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->hierarchical()
            ->expandable()
            ->tree();
    }
}

// Pattern 3: Complex Composition (Advanced features)
class UserCalendarWidget extends XotBaseWidget
{
    protected static string $view = 'ui::widgets.user-calendar';

    public function getFormSchema(): array
    {
        return [
            DatePicker::make('start_date'),
            DatePicker::make('end_date'),
            Select::make('view_mode')
                ->options([
                    'month' => 'Month',
                    'week' => 'Week',
                    'day' => 'Day'
                ]),
        ];
    }
}
```

---

**Status**: 🎯 Component Library Analysis Complete - Ready for Foundation Cleanup
**Next**: Clean file system, complete documentation, enhance complex components

**"The best component is one so intuitive that it feels like magic to use, yet so simple that it feels obvious to build."**
*- Super Mucca Methodology*
### 🎨 UI MODULE - ROADMAP 2025

**Modulo**: UI (User Interface Components & Design System)
**Status**: 85% COMPLETATO
**Priority**: HIGH
**PHPStan**: ✅ Level 10 (0 errori)
**Filament**: ✅ 4.x Compatibile

---

#### 🎯 MODULE OVERVIEW

Il modulo **UI** è il sistema di componenti e design system della piattaforma FixCity, fornendo una libreria completa di componenti riutilizzabili, conformi alle linee guida AGID e compatibili con Filament 4.x.

##### 🏗️ Architettura Modulo
```
UI Module
├── 🎨 Design System (Core)
│   ├── AGID Components
│   ├── Color Palette
│   ├── Typography System
│   └── Spacing System
│
├── 🧩 Component Library
│   ├── Form Components
│   ├── Layout Components
│   ├── Data Components
│   └── Interactive Components
│
├── 🎭 Filament Integration
│   ├── Custom Resources
│   ├── Custom Actions
│   ├── Custom Widgets
│   └── Theme Customization
│
└── 📱 Responsive System
    ├── Mobile Components
    ├── Touch Interfaces
    ├── Breakpoint System
    └── Orientation Handling
```

---

#### ✅ COMPLETED FEATURES

##### 🎨 Design System
- [x] **AGID Base Components**: Componenti base conformi AGID
- [x] **Color Palette**: Palette colori AGID compliant
- [x] **Typography System**: Sistema tipografico consistente
- [x] **Spacing System**: Sistema spaziatura unificato
- [x] **Icon Library**: Libreria icone AGID
- [x] **Grid System**: Sistema griglia responsive

##### 🧩 Component Library
- [x] **Form Components**: Input, Select, Checkbox, Radio, Textarea
- [x] **Layout Components**: Header, Footer, Sidebar, Container
- [x] **Data Components**: Table, List, Card, Badge
- [x] **Interactive Components**: Button, Modal, Dropdown, Tooltip
- [x] **Navigation Components**: Menu, Breadcrumb, Pagination
- [x] **Feedback Components**: Alert, Notification, Loading

##### 🎭 Filament Integration
- [x] **Custom Resources**: Risorse Filament personalizzate
- [x] **Custom Actions**: Azioni personalizzate
- [x] **Custom Widgets**: Widget dashboard personalizzati
- [x] **Theme Customization**: Personalizzazione tema Filament
- [x] **Form Components**: Componenti form Filament
- [x] **Table Components**: Componenti tabella Filament

##### 📱 Responsive System
- [x] **Mobile-First**: Approccio mobile-first implementato
- [x] **Breakpoint System**: Sistema breakpoint responsive
- [x] **Touch Interfaces**: Interfacce touch-friendly
- [x] **Orientation Handling**: Gestione orientamento dispositivo

##### 🛠️ Technical Excellence
- [x] **PHPStan Level 10**: 0 errori
- [x] **Filament 4.x**: Compatibilità completa
- [x] **Type Safety**: Type hints completi
- [x] **Error Handling**: Gestione errori robusta
- [x] **Testing Setup**: Configurazione test
- [x] **Quality Tools Ecosystem**: PHPMD, PHPCS, Laravel Pint, Psalm
- [x] **Frontend Quality Tools**: HTMLHint, Markdownlint, ESLint, Biome
- [x] **Code Quality Automation**: Pre-commit hooks, CI/CD integration

---

#### 🚧 IN PROGRESS FEATURES

##### ♿ AGID Compliance Completion (Priority: CRITICAL)
**Status**: 85% COMPLETATO
**Timeline**: Q1 2025

###### 📋 Tasks
- [ ] **WCAG 2.1 AA Full Compliance** (Priority: CRITICAL)
  - [ ] Color contrast verification (4.5:1 ratio)
  - [ ] Focus indicators enhancement
  - [ ] Screen reader optimization
  - [ ] Keyboard navigation improvement
  - [ ] Alternative text for images
  - [ ] Form label associations

- [ ] **AGID Component Library** (Priority: HIGH)
  - [ ] Header component AGID compliant
  - [ ] Footer component AGID compliant
  - [ ] Navigation menu AGID compliant
  - [ ] Form components AGID compliant
  - [ ] Button components AGID compliant
  - [ ] Card components AGID compliant

- [ ] **Accessibility Testing** (Priority: HIGH)
  - [ ] Automated accessibility testing
  - [ ] Manual accessibility testing
  - [ ] Screen reader testing
  - [ ] Keyboard-only testing
  - [ ] Color blindness testing
  - [ ] Mobile accessibility testing

###### 🎯 Success Criteria
- [ ] WCAG 2.1 AA compliance 100%
- [ ] All AGID components implemented
- [ ] Accessibility testing passed
- [ ] Screen reader compatibility verified

##### 📱 Mobile Optimization (Priority: HIGH)
**Status**: 70% COMPLETATO
**Timeline**: Q1 2025

###### 📋 Tasks
- [ ] **Mobile-First Enhancement** (Priority: HIGH)
  - [ ] Touch target optimization (min 44px)
  - [ ] Gesture support implementation
  - [ ] Mobile navigation optimization
  - [ ] Mobile forms optimization
  - [ ] Mobile performance optimization

- [ ] **Progressive Web App** (Priority: MEDIUM)
  - [ ] PWA manifest configuration
  - [ ] Service worker implementation
  - [ ] Offline support
  - [ ] Push notifications
  - [ ] App-like experience

- [ ] **Cross-Platform Testing** (Priority: MEDIUM)
  - [ ] iOS Safari testing
  - [ ] Android Chrome testing
  - [ ] Responsive testing
  - [ ] Performance testing

###### 🎯 Success Criteria
- [ ] Mobile usability score > 90%
- [ ] Touch interface optimized
- [ ] PWA functionality complete
- [ ] Cross-platform compatibility verified

---

#### 📅 PLANNED FEATURES

##### 🚀 [Feature Name] (Priority: MEDIUM)
**Timeline**: Q2 2025

###### 📋 Features
- [ ] **Feature 1** (Priority: MEDIUM)
  - [ ] Subtask 1
  - [ ] Subtask 2
  - [ ] Subtask 3

###### 🎯 Success Criteria
- [ ] Criterion 1
- [ ] Criterion 2
- [ ] Criterion 3

---

#### 🛠️ TECHNICAL IMPROVEMENTS

##### 🔧 Code Quality (Priority: HIGH)
**Status**: 0% COMPLETATO

###### 🚧 In Progress
- [ ] **Testing Coverage** (Priority: HIGH)
  - [ ] Unit tests for models
  - [ ] Feature tests for resources
  - [ ] Integration tests for API
  - [ ] Browser tests for UI

- [ ] **Performance Optimization** (Priority: MEDIUM)
  - [ ] Database query optimization
  - [ ] Caching implementation
  - [ ] Memory usage optimization
  - [ ] Response time improvement

###### 🎯 Success Criteria
- [ ] Test coverage > 80%
- [ ] Response time < 200ms
- [ ] Memory usage < 50MB
- [ ] Zero critical issues

---

#### 🎯 SUCCESS METRICS

##### 📊 Technical Metrics
- [x] **PHPStan Level 10**: 0 errori ✅
- [x] **Filament 4.x**: Compatibile ✅
- [ ] **Test Coverage**: 80% (target)
- [ ] **Response Time**: < 200ms
- [ ] **Memory Usage**: < 50MB
- [ ] **Uptime**: > 99.9%

##### 📈 Business Metrics
- [ ] **Feature Adoption**: > 80%
- [ ] **User Satisfaction**: > 4.5/5
- [ ] **Performance Score**: > 90
- [ ] **Error Rate**: < 1%

---

#### 🛠️ IMPLEMENTATION PLAN

##### 🎯 Q1 2025 (January - March)
**Focus**: Core Development

###### January 2025
- [ ] Module setup
- [ ] Basic features
- [ ] Core functionality
- [ ] Testing setup

###### February 2025
- [ ] Advanced features
- [ ] Integration testing
- [ ] Performance optimization
- [ ] Documentation

###### March 2025
- [ ] Final testing
- [ ] Production deployment
- [ ] User training
- [ ] Monitoring setup

---

#### 🎯 IMMEDIATE NEXT STEPS (Next 30 Days)

##### Week 1: Module Setup
- [ ] Create module structure
- [ ] Set up basic classes
- [ ] Configure testing
- [ ] Set up documentation

##### Week 2: Core Development
- [ ] Implement core features
- [ ] Create services
- [ ] Add utilities
- [ ] Basic testing

##### Week 3: Integration
- [ ] Integrate with other modules
- [ ] Test integrations
- [ ] Performance testing
- [ ] Bug fixing

##### Week 4: Documentation & Testing
- [ ] Complete documentation
- [ ] Final testing
- [ ] Performance optimization
- [ ] Production preparation

---

#### 🏆 SUCCESS CRITERIA

##### ✅ Q1 2025 Goals
- [ ] Core features implemented
- [ ] Basic testing complete
- [ ] Documentation started
- [ ] Integration working

##### 🎯 2025 Year-End Goals
- [ ] All planned features implemented
- [ ] Test coverage > 80%
- [ ] Performance optimized
- [ ] Documentation complete
- [ ] Production ready
- [ ] User satisfaction > 4.5/5

---

**Status**: 🚧 ACTIVE DEVELOPMENT
**Confidence Level**: 90%

---

*Questa roadmap è specifica per il modulo UI e viene aggiornata regolarmente in base ai progressi e alle nuove esigenze.*

---

#### Contenuto unito da `roadmap.md`

### 🎨 UI MODULE - ROADMAP 2025

**Modulo**: UI (User Interface Components & Design System)  
**Status**: 85% COMPLETATO  
**Priority**: HIGH  
**PHPStan**: ✅ level 10 (0 errori)  
**Filament**: ✅ 4.x Compatibile  

---

#### 🎯 MODULE OVERVIEW

Il modulo **UI** è il sistema di componenti e design system della piattaforma FixCity, fornendo una libreria completa di componenti riutilizzabili, conformi alle linee guida AGID e compatibili con Filament 4.x.

##### 🏗️ Architettura Modulo
```
UI Module
├── 🎨 Design System (Core)
│   ├── AGID Components
│   ├── Color Palette
│   ├── Typography System
│   └── Spacing System
│
├── 🧩 Component Library
│   ├── Form Components
│   ├── Layout Components
│   ├── Data Components
│   └── Interactive Components
│
├── 🎭 Filament Integration
│   ├── Custom Resources
│   ├── Custom Actions
│   ├── Custom Widgets
│   └── Theme Customization
│
└── 📱 Responsive System
    ├── Mobile Components
    ├── Touch Interfaces
    ├── Breakpoint System
    └── Orientation Handling
```

---

#### ✅ COMPLETED FEATURES

##### 🎨 Design System
- [x] **AGID Base Components**: Componenti base conformi AGID
- [x] **Color Palette**: Palette colori AGID compliant
- [x] **Typography System**: Sistema tipografico consistente
- [x] **Spacing System**: Sistema spaziatura unificato
- [x] **Icon Library**: Libreria icone AGID
- [x] **Grid System**: Sistema griglia responsive

##### 🧩 Component Library
- [x] **Form Components**: Input, Select, Checkbox, Radio, Textarea
- [x] **Layout Components**: Header, Footer, Sidebar, Container
- [x] **Data Components**: Table, List, Card, Badge
- [x] **Interactive Components**: Button, Modal, Dropdown, Tooltip
- [x] **Navigation Components**: Menu, Breadcrumb, Pagination
- [x] **Feedback Components**: Alert, Notification, Loading

##### 🎭 Filament Integration
- [x] **Custom Resources**: Risorse Filament personalizzate
- [x] **Custom Actions**: Azioni personalizzate
- [x] **Custom Widgets**: Widget dashboard personalizzati
- [x] **Theme Customization**: Personalizzazione tema Filament
- [x] **Form Components**: Componenti form Filament
- [x] **Table Components**: Componenti tabella Filament

##### 📱 Responsive System
- [x] **Mobile-First**: Approccio mobile-first implementato
- [x] **Breakpoint System**: Sistema breakpoint responsive
- [x] **Touch Interfaces**: Interfacce touch-friendly
- [x] **Orientation Handling**: Gestione orientamento dispositivo

##### 🛠️ Technical Excellence
- [x] **PHPStan level 10**: 0 errori
- [x] **Filament 4.x**: Compatibilità completa
- [x] **Type Safety**: Type hints completi
- [x] **Error Handling**: Gestione errori robusta
- [x] **Testing Setup**: Configurazione test
- [x] **Quality Tools Ecosystem**: PHPMD, PHPCS, Laravel Pint, Psalm
- [x] **Frontend Quality Tools**: HTMLHint, Markdownlint, ESLint, Biome
- [x] **Code Quality Automation**: Pre-commit hooks, CI/CD integration

---

#### 🚧 IN PROGRESS FEATURES

##### ♿ AGID Compliance Completion (Priority: CRITICAL)
**Status**: 85% COMPLETATO  
**Timeline**: Q1 2025

###### 📋 Tasks
- [ ] **WCAG 2.1 AA Full Compliance** (Priority: CRITICAL)
  - [ ] Color contrast verification (4.5:1 ratio)
  - [ ] Focus indicators enhancement
  - [ ] Screen reader optimization
  - [ ] Keyboard navigation improvement
  - [ ] Alternative text for images
  - [ ] Form label associations

- [ ] **AGID Component Library** (Priority: HIGH)
  - [ ] Header component AGID compliant
  - [ ] Footer component AGID compliant
  - [ ] Navigation menu AGID compliant
  - [ ] Form components AGID compliant
  - [ ] Button components AGID compliant
  - [ ] Card components AGID compliant

- [ ] **Accessibility Testing** (Priority: HIGH)
  - [ ] Automated accessibility testing
  - [ ] Manual accessibility testing
  - [ ] Screen reader testing
  - [ ] Keyboard-only testing
  - [ ] Color blindness testing
  - [ ] Mobile accessibility testing

###### 🎯 Success Criteria
- [ ] WCAG 2.1 AA compliance 100%
- [ ] All AGID components implemented
- [ ] Accessibility testing passed
- [ ] Screen reader compatibility verified

##### 📱 Mobile Optimization (Priority: HIGH)
**Status**: 70% COMPLETATO  
**Timeline**: Q1 2025

###### 📋 Tasks
- [ ] **Mobile-First Enhancement** (Priority: HIGH)
  - [ ] Touch target optimization (min 44px)
  - [ ] Gesture support implementation
  - [ ] Mobile navigation optimization
  - [ ] Mobile forms optimization
  - [ ] Mobile performance optimization

- [ ] **Progressive Web App** (Priority: MEDIUM)
  - [ ] PWA manifest configuration
  - [ ] Service worker implementation
  - [ ] Offline support
  - [ ] Push notifications
  - [ ] App-like experience

- [ ] **Cross-Platform Testing** (Priority: MEDIUM)
  - [ ] iOS Safari testing
  - [ ] Android Chrome testing
  - [ ] Responsive testing
  - [ ] Performance testing

###### 🎯 Success Criteria
- [ ] Mobile usability score > 90%
- [ ] Touch interface optimized
- [ ] PWA functionality complete
- [ ] Cross-platform compatibility verified

---

#### 📅 PLANNED FEATURES

##### 🚀 [Feature Name] (Priority: MEDIUM)
**Timeline**: Q2 2025

###### 📋 Features
- [ ] **Feature 1** (Priority: MEDIUM)
  - [ ] Subtask 1
  - [ ] Subtask 2
  - [ ] Subtask 3

###### 🎯 Success Criteria
- [ ] Criterion 1
- [ ] Criterion 2
- [ ] Criterion 3

---

#### 🛠️ TECHNICAL IMPROVEMENTS

##### 🔧 Code Quality (Priority: HIGH)
**Status**: 0% COMPLETATO

###### 🚧 In Progress
- [ ] **Testing Coverage** (Priority: HIGH)
  - [ ] Unit tests for models
  - [ ] Feature tests for resources
  - [ ] Integration tests for API
  - [ ] Browser tests for UI

- [ ] **Performance Optimization** (Priority: MEDIUM)
  - [ ] Database query optimization
  - [ ] Caching implementation
  - [ ] Memory usage optimization
  - [ ] Response time improvement

###### 🎯 Success Criteria
- [ ] Test coverage > 80%
- [ ] Response time < 200ms
- [ ] Memory usage < 50MB
- [ ] Zero critical issues

---

#### 🎯 SUCCESS METRICS

##### 📊 Technical Metrics
- [x] **PHPStan level 10**: 0 errori ✅
- [x] **Filament 4.x**: Compatibile ✅
- [ ] **Test Coverage**: 80% (target)
- [ ] **Response Time**: < 200ms
- [ ] **Memory Usage**: < 50MB
- [ ] **Uptime**: > 99.9%

##### 📈 Business Metrics
- [ ] **Feature Adoption**: > 80%
- [ ] **User Satisfaction**: > 4.5/5
- [ ] **Performance Score**: > 90
- [ ] **Error Rate**: < 1%

---

#### 🛠️ IMPLEMENTATION PLAN

##### 🎯 Q1 2025 (January - March)
**Focus**: Core Development

###### January 2025
- [ ] Module setup
- [ ] Basic features
- [ ] Core functionality
- [ ] Testing setup

###### February 2025
- [ ] Advanced features
- [ ] Integration testing
- [ ] Performance optimization
- [ ] Documentation

###### March 2025
- [ ] Final testing
- [ ] Production deployment
- [ ] User training
- [ ] Monitoring setup

---

#### 🎯 IMMEDIATE NEXT STEPS (Next 30 Days)

##### Week 1: Module Setup
- [ ] Create module structure
- [ ] Set up basic classes
- [ ] Configure testing
- [ ] Set up documentation

##### Week 2: Core Development
- [ ] Implement core features
- [ ] Create services
- [ ] Add utilities
- [ ] Basic testing

##### Week 3: Integration
- [ ] Integrate with other modules
- [ ] Test integrations
- [ ] Performance testing
- [ ] Bug fixing

##### Week 4: Documentation & Testing
- [ ] Complete documentation
- [ ] Final testing
- [ ] Performance optimization
- [ ] Production preparation

---

#### 🏆 SUCCESS CRITERIA

##### ✅ Q1 2025 Goals
- [ ] Core features implemented
- [ ] Basic testing complete
- [ ] Documentation started
- [ ] Integration working

##### 🎯 2025 Year-End Goals
- [ ] All planned features implemented
- [ ] Test coverage > 80%
- [ ] Performance optimized
- [ ] Documentation complete
- [ ] Production ready
- [ ] User satisfaction > 4.5/5

---

**Last Updated**: 2025-10-01
**Next Review**: 2025-11-01
**Status**: 🚧 ACTIVE DEVELOPMENT  
**Confidence Level**: 90%  

---

*Questa roadmap è specifica per il modulo UI e viene aggiornata regolarmente in base ai progressi e alle nuove esigenze.*

<details><summary>Righe della copia precedente che non stanno altrove</summary>

~~~~~~text
# Roadmap del modulo UI
**Modulo**: UI (componenti di interfaccia e design system)
**Priorita'**: alta
**PHPStan**: livello 10, `phpstan analyse Modules` a zero errori (verifica del 2026-10-07)
**Filament**: la roadmap 2025 fu scritta per 4.x; il modulo oggi e' su Filament 5 (vedi [README](../../../README.md))
Questo file unisce due versioni della roadmap che il merge `HEAD` vs `laraxot/dev` aveva concatenato: la direzione 2026 (Tailwind v4, Flux UI) e il piano 2025 (AGID, mobile, qualita'). Il piano 2025 e' storico e non e' stato riallineato.
> "L'interfaccia e' l'essenza: rendere l'esperienza indimenticabile."
## Visione (evoluzione 2026)
Creare un ecosistema UI "Headless-first" che permetta di cambiare radicalmente il look-and-feel di un tenant tramite semplici configurazioni JSON, sfruttando Tailwind CSS v4 e le animazioni native del browser.
**Fase 1: Modernization (in corso)**
- [x] PHPStan Level 10 compliance
- [ ] Completamento migrazione a **Tailwind CSS v4**
- [ ] Implementazione di **Flux UI** per i componenti interattivi di base
- [ ] Rimozione definitiva dei 280+ file obsoleti
**Fase 2: Component Studio (pianificata)**
- [ ] "Gallery" live per testare i componenti UI isolati
- [ ] Sistema di **Design Tokens** centralizzato, esportabile in vari formati
- [ ] Nuovi componenti avanzati per **Data Visualization** (integrazione Chart)
**Fase 3: AI Design (futura)**
- [ ] **AI Theme Generator**: palette colori accessibili generate da un'immagine di brand
- [ ] **Dynamic Layout Optimization**: l'AI suggerisce layout migliori in base al contenuto
- [ ] **Predictive Prefetching**: caricamento anticipato delle risorse UI in base ai pattern di navigazione
### Checklist qualita'
- [x] PHPStan Level 10
- [ ] Accessibilita' WCAG 2.1 (AA) verificata su tutti i componenti core
- [ ] Performance Lighthouse > 90 su pagine UI intensive
## Panoramica del modulo
Il modulo **UI** e' il sistema di componenti e design system della piattaforma: una libreria di componenti riutilizzabili, conformi alle linee guida AGID e compatibili con Filament.
├── Design System (core): componenti AGID, palette, tipografia, spaziatura
├── Component Library: form, layout, data, interattivi
├── Filament Integration: risorse, azioni, widget, personalizzazione tema
└── Responsive System: mobile, touch, breakpoint, orientamento
## Piano 2025 (storico)
### Funzionalita' completate
- **Design system**: componenti base AGID, palette AGID, tipografia, spaziatura, libreria icone, griglia responsive
- **Component library**: form (Input, Select, Checkbox, Radio, Textarea), layout (Header, Footer, Sidebar, Container), data (Table, List, Card, Badge), interattivi (Button, Modal, Dropdown, Tooltip), navigazione (Menu, Breadcrumb, Pagination), feedback (Alert, Notification, Loading)
- **Filament integration**: risorse, azioni e widget personalizzati, tema, componenti form e tabella
- **Responsive**: mobile-first, breakpoint, interfacce touch, gestione orientamento
- **Eccellenza tecnica**: PHPStan level 10 a zero errori, type hints completi, gestione errori, setup test, strumenti qualita' (PHPMD, PHPCS, Laravel Pint, Psalm, HTMLHint, Markdownlint, ESLint, Biome), pre-commit hooks e CI/CD
### In corso
**Completamento AGID** (priorita' critica, 85% completato, previsto Q1 2025)
- WCAG 2.1 AA completo: contrasto colori 4.5:1, indicatori di focus, ottimizzazione per screen reader, navigazione da tastiera, testi alternativi, associazione label dei form
- Libreria componenti AGID: header, footer, menu di navigazione, form, button, card
- Test di accessibilita': automatici, manuali, screen reader, solo tastiera, daltonismo, mobile
- Criteri di successo: WCAG 2.1 AA al 100%, tutti i componenti AGID implementati, test di accessibilita' superati
**Ottimizzazione mobile** (priorita' alta, 70% completato, previsto Q1 2025)
- Mobile-first: touch target minimo 44px, gesture, navigazione e form mobile, performance mobile
- Progressive Web App (media): manifest, service worker, offline, push, esperienza app-like
- Test cross-platform (media): iOS Safari, Android Chrome, responsive, performance
- Criteri di successo: usabilita' mobile > 90%, PWA completa, compatibilita' verificata
### Miglioramenti tecnici (priorita' alta)
- Copertura test: unit test per i model, feature test per le resource, integration test per le API, browser test per la UI
- Performance (media): ottimizzazione query, caching, memoria, tempi di risposta
- Obiettivi: copertura > 80%, risposta < 200ms, memoria < 50MB, zero problemi critici
- Tecniche: PHPStan level 10 a zero errori (raggiunto), compatibilita' Filament 4.x (raggiunta), copertura 80%, risposta < 200ms, memoria < 50MB, uptime > 99.9%
- Business: adozione feature > 80%, soddisfazione utenti > 4.5/5, performance score > 90, error rate < 1%
### Piano trimestrale Q1 2025
- Gennaio: setup del modulo, funzionalita' di base, setup test
- Febbraio: funzionalita' avanzate, integration test, ottimizzazione, documentazione
- Marzo: test finali, deploy in produzione, formazione utenti, monitoraggio
### Obiettivi 2025
- Q1: funzionalita' core implementate, test di base completi, documentazione avviata, integrazioni funzionanti
- Fine anno: tutte le funzionalita' pianificate, copertura > 80%, performance ottimizzata, documentazione completa, pronto per la produzione, soddisfazione > 4.5/5
**Ultimo aggiornamento della sezione 2025**: 2025-10-01 (prossima revisione prevista 2025-11-01, stato "sviluppo attivo", confidenza 90%)
**Unione delle due versioni**: 2026-10-07
*Questa roadmap e' specifica per il modulo UI e va aggiornata in base ai progressi e alle nuove esigenze.*
~~~~~~

</details>


<a id="0000-template-story-db2282d44a"></a>

## STORY —  !-- problema + soluzione in una riga --

Fonte `stories/0000-template.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
created: 2026-11-30
updated: 2026-12-16
title: "STORY — <!-- problema + soluzione in una riga -->"
type: story
status: proposed            # proposed | in-progress | review | done | cancelled
date: YYYY-MM-DD
module: <!-- NomeModulo -->
decision-makers:
qmd: "bmad story MADR template Context Drivers Options Outcome Confirmation"
related: []
~~~

</details>

<!-- File: docs/bmad/stories/<slug>.story.md (o docs/stories/).
     Formato obbligatorio: MADR breve (stesso scheletro del harness ADR).
     SSoT template: Modules/Xot/docs/stories/0000-template.story.md
     Gate: Modules/Xot/tests/Unit/Docs/BmadStoriesAreMadrFormatTest.php -->

# <!-- Titolo: il problema risolto e la soluzione scelta -->

## Context and Problem Statement

<!-- 2-3 frasi. Chiudi con la domanda a cui la story risponde. -->

## Decision Drivers

- <!-- forza, vincolo, reclamo utente, invariante di dominio -->

## Considered Options

- <!-- status quo / non fare -->
- <!-- opzione scelta -->

## Decision Outcome

Scelta: **<!-- opzione -->**, perché <!-- driver -->.

### Consequences

- Buono, perché <!-- … -->
- Cattivo, perché <!-- … -->

### Confirmation

<!-- Pest (exit code + conteggio), PHPStan, o skip documentato host 10.100.200.15. -->


<a id="0028-audit-qualita-story-9e14ca6133"></a>

## Audit qualita' modulo UI

Fonte `stories/0028-audit-qualita.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Audit qualita' modulo UI"
type: story
status: in-review
module: UI
created: 2026-11-19
updated: 2026-11-19
issues: ["laraxot/base_techplanner_fila5#64"]
tags: [audit, qualita, docs, phpstan, pest]
~~~

</details>

# Audit qualita' — modulo UI

Story BMAD dell'audit di qualita' coordinato nella issue
[#64](https://github.com/laraxot/base_techplanner_fila5/issues/64).
Ambito: solo `Modules/UI` (documentazione e `app/`).

## Baseline e risultato

| Verifica | Prima | Dopo |
|---|---|---|
| PHPStan max (`Modules/UI`) | 0 errori | 0 errori |
| Pest (`Modules/UI/tests`) | 11 falliti / 223 passati / 116 skipped | 11 falliti / 223 passati / 116 skipped |
| Occorrenze `mixed` in `app/` | 103 | 97 |

## Documentazione

- File `.md` con data/timestamp nel nome: 7 rinominati, 15 uniti al file canonico
  omonimo (contenuto unico conservato sotto "Contenuto unito da ..."), 14 rimossi perche' vuoti
  o gia' contenuti nel canonico. La data originale e' ora nel frontmatter `created:`.
- Duplicati esatti (contenuto identico) rimossi: 37; tenuta la copia meglio collocata
  (no `archive/`, `raw/`, suffissi `-1`/`_1`, maiuscole o underscore) e link interni aggiornati.
- `docs/index.md` (indice canonico): aggiunta la sezione "Mappa delle cartelle" con link relativi
  a tutte le aree; link rotti agli altri moduli corretti dove la destinazione era determinabile.

## Codice (`app/`)

- Rimossi file morti non caricati dall'autoloader: `Filament/Widgets/UserCalendarWidget.php.{fila3,disabled,disabled2}`, `Actions/Panel/ApplyCalendarToPanelAction.php.disabled`, `Http/Kernel.php.no`
- Rimossi duplicati senza riferimenti (grep dell'intero `laravel/`): `app/Data/UserData.php` (cartella `Data` vietata da `DatasFolderConventionTest`, resta `Datas/UserData`), `app/Forms/Components/RadioCardSelector.php` (resta `Filament/Forms/Components/RadioCardSelector`), `app/Contracts/HasTableLayout.php` (resta `Filament/Actions/Table/HasTableLayout`)

## Scoperte da gestire (non risolte in questo audit)

- Restano due `TableLayoutTrait` (`Traits/` e `Filament/Actions/Table/`) entrambi referenziati: unificarli richiede di toccare consumatori in altri moduli
- Le 11 failure Pest sono preesistenti e legate all'ambiente (non toccate)
- Nell'indice restano link rotti verso file mai esistiti o di altri progetti: da rivedere a mano.
- `docs/` contiene ancora `INDEX.md`, `README.md` e `index.md` affiancati (collisione su filesystem
  case-insensitive): da consolidare in un solo indice con decisione condivisa.

## Criteri di accettazione

- [x] PHPStan max a 0 errori senza ignore/baseline
- [x] Nessun `.md` con data nel nome
- [x] Nessun duplicato esatto in `docs/`
- [x] Test Pest non peggiorati
- [ ] Punti aperti sopra risolti


<a id="0030-continuation-2-story-21d4b48513"></a>

## UI Module — Table Audit and $model Property

Fonte `stories/0030-continuation-2.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
status: active
updated: 2026-12-16
qmd: "ui stories continuation story md"
id: story-continuation-ui-module
title: "UI Module — Table Audit and $model Property"
type: continuation
scope: module:UI
github: {issues: "https://github.com/laraxot/module_xot_fila5/issues/115", discussions: "https://github.com/laraxot/module_xot_fila5/discussions/117"}
~~~

</details>

# UI Module — Continuation Task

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


<a id="0033-schema-org-reusable-components-story-7c9ad7e661"></a>

## Story: componenti riutilizzabili schema.org

Fonte `stories/0033-schema-org-reusable-components.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Story: componenti riutilizzabili schema.org"
type: story
status: active
bmad_status: active
scope: ui-docs
updated: 2026-10-23
tags: [docs, ui, bmad]
qmd: "story: componenti riutilizzabili schema.org ui"
~~~

</details>

# Story: componenti riutilizzabili schema.org

## Context and Problem Statement

Problema e obiettivo sono descritti nel Decision Outcome (migrazione automatica a MADR).

## Decision Drivers

- Richiesta utente / acceptance criteria della story
- Vincoli BMAD, second brain, Pest gate e dati sacri

## Considered Options

- Status quo (non fare)
- Implementare come descritto nel Decision Outcome

## Decision Outcome

Scelta: **implementare**, perché i driver sopra.

## Obiettivo

Fornire componenti Filament riutilizzabili per dati strutturati comuni,
senza legare il modulo UI a un dominio specifico.

## Criteri di accettazione

- `PersonSection`, `AddressField` e `OrganizationSection` coprono i dati già presenti.
- `EventSection` espone i principali campi di `schema.org/Event`.
- `PersonColumn`, `AddressColumn`, `OrganizationColumn` ed `EventColumn` sono proiezioni tabellari configurabili.
- Le basi applicative Xot restano l'unico punto di estensione Filament.
- Ogni colonna supporta una lista ridotta di campi tramite `fields()`.
- PHPStan e Pest del modulo UI passano.

## Decisioni

I valori dello stato e della modalità di partecipazione evento usano i
vocabolari schema.org come chiavi persistibili. Location, organizer e
performer restano campi testuali per non imporre relazioni o modelli che il
modulo UI non può conoscere.


### Consequences

- Buono, perché chiude il gap descritto nel Context
- Cattivo, perché richiede write-back docs, lock e quality gate

### Confirmation

Aggiungere prova ripetibile (Pest exit code + conteggio, PHPStan, o skip host documentato).


<a id="ui-audit-29c214264c"></a>

## ui audit

Fonte `stories/ui-audit.md`

---
