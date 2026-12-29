---
title: "UI · Interfaccia parte a"
type: reference
qmd: "UI Interfaccia parte a indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
created: 2026-12-23
updated: 2026-12-24
---

# UI · Interfaccia parte a

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [Ottimizzazioni Widget - Modulo UI](#widget-optimization-fd62187f94) · `widget_optimization.md`
- [widgets](#widgets-5710badf32) · `wiki/_integration/widgets.md`
- [UI — Filament Blade canonical (modulo UI)](#filament-first-blade-canonical-4b80b281bb) · `wiki/concepts/filament-first-blade-canonical.md`
- [Module Filament Component Autoload Rule](#module-filament-component-autoload-rule-8ba25a418d) · `wiki/concepts/module-filament-component-autoload-rule.md`
- [XotBaseField – No $view Property Rule](#xotbasefield-no-view-rule-d06bfbf1ad) · `wiki/concepts/xotbasefield-no-view-rule.md`
- [Wiki Overview](#overview-a7c4ded483) · `wiki/overview.md`
- [Standard Form di Autenticazione](#auth-form-standards-a3461447d5) · `wiki/standards/auth-form-standards.md`
- [auth form standards](#auth-form-standards-ff9957df70) · `wiki/standards/auth_form_standards.md`
- [Standard Form nei Temi](#form-standards-666d1ba0e7) · `wiki/standards/form-standards.md`
- [form standards](#form-standards-40f241c51e) · `wiki/standards/form_standards.md`

<a id="widget-optimization-fd62187f94"></a>

## Ottimizzazioni Widget - Modulo UI

Fonte `widget_optimization.md`

# Ottimizzazioni Widget - Modulo UI

## Panoramica
Il modulo UI contiene diversi widget che possono essere ottimizzati seguendo i principi DRY + KISS. Questo documento identifica le opportunità specifiche e propone soluzioni concrete.

## 🚨 Widget Non Standardizzati Identificati

### 1. StatsOverviewWidget - Estensione Diretta Filament

**File**: `Modules/UI/app/Filament/Widgets/StatsOverviewWidget.php`

**Problema**: Estende direttamente `Filament\Widgets\StatsOverviewWidget as BaseWidget` invece di usare XotBase.

**Codice Attuale**:
```php
use Filament\Widgets\StatsOverviewWidget as BaseWidget;

class StatsOverviewWidget extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Unique views', '192.1k'),
            Stat::make('Bounce rate', '21%'),
            Stat::make('Average time on page', '3:12'),
        ];
    }
}
```

**Soluzione DRY + KISS**:
```php
use Modules\Xot\Filament\Widgets\XotBaseStatsOverviewWidget;

class StatsOverviewWidget extends XotBaseStatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Unique views', '192.1k'),
            Stat::make('Bounce rate', '21%'),
            Stat::make('Average time on page', '3:12'),
        ];
    }
}
```

### 2. TestWidget - Estensione Diretta Filament

**File**: `Modules/UI/app/Filament/Widgets/TestWidget.php`

**Problema**: Estende direttamente `Filament\Widgets\Widget as BaseWidget` invece di usare XotBase.

**Codice Attuale**:
```php
use Filament\Widgets\Widget as BaseWidget;

class TestWidget extends BaseWidget
{
    public array $widgets = [];
    protected static string $view = 'ui::filament.widgets.test-widget';
}
```

**Soluzione DRY + KISS**:
```php
use Modules\Xot\Filament\Widgets\XotBaseWidget;

class TestWidget extends XotBaseWidget
{
    public array $widgets = [];
    protected static string $view = 'ui::filament.widgets.test-widget';
}
```

### 3. HeroWidget - Estensione Diretta Filament

**File**: `Modules/UI/app/Filament/Widgets/HeroWidget.php`

**Problema**: Estende direttamente `Filament\Widgets\Widget as BaseWidget` invece di usare XotBase.

**Soluzione DRY + KISS**:
```php
use Modules\Xot\Filament\Widgets\XotBaseWidget;

class HeroWidget extends XotBaseWidget
{
    // Implementazione esistente
}
```

## 🔧 Widget Base Standardizzati da Creare

### 1. UIBaseStatsWidget

**Scopo**: Widget base per tutte le statistiche UI con configurazioni comuni.

**Implementazione**:
```php
<?php

declare(strict_types=1);

namespace Modules\UI\Filament\Widgets;

use Modules\Xot\Filament\Widgets\XotBaseStatsOverviewWidget;

abstract class UIBaseStatsWidget extends XotBaseStatsOverviewWidget
{
    protected static ?int $sort = 0;
    protected static ?string $pollingInterval = null;
    protected static ?bool $isLazyLoaded = true;

    // Configurazioni comuni per tutti i widget di statistiche UI
    protected static function getDefaultStats(): array
    {
        return [
            // Statistiche di default
        ];
    }

    // Metodi helper comuni
    protected function formatNumber(int|float $number): string
    {
        return number_format($number);
    }

    protected function formatPercentage(int|float $percentage): string
    {
        return number_format($percentage, 1) . '%';
    }
}
```

### 2. UIBaseTestWidget

**Scopo**: Widget base per tutti i widget di test UI con configurazioni comuni.

**Implementazione**:
```php
<?php

declare(strict_types=1);

namespace Modules\UI\Filament\Widgets;

use Modules\Xot\Filament\Widgets\XotBaseWidget;

abstract class UIBaseTestWidget extends XotBaseWidget
{
    protected static string $view = 'ui::filament.widgets.base-test';
    protected static ?bool $isLazyLoaded = true;
    protected static ?string $pollingInterval = null;

    // Configurazioni comuni per tutti i widget di test UI
    public array $widgets = [];

    // Metodi helper comuni
    protected function getTestData(): array
    {
        return [
            'timestamp' => now()->toISOString(),
            'environment' => config('app.env'),
            'debug_mode' => config('app.debug'),
        ];
    }
}
```

### 3. UIBaseChartWidget

**Scopo**: Widget base per tutti i grafici UI con configurazioni comuni.

**Implementazione**:
```php
<?php

declare(strict_types=1);

namespace Modules\UI\Filament\Widgets;

use Modules\Xot\Filament\Widgets\XotBaseChartWidget;

abstract class UIBaseChartWidget extends XotBaseChartWidget
{
    protected static ?string $heading = null;
    protected static ?string $description = null;
    protected static ?string $pollingInterval = null;

    // Configurazioni comuni per tutti i grafici UI
    protected function getDefaultChartOptions(): array
    {
        return [
            'responsive' => true,
            'maintainAspectRatio' => false,
            'plugins' => [
                'legend' => [
                    'position' => 'top',
                ],
            ],
        ];
    }

    // Metodi helper comuni
    protected function formatChartData(array $data): array
    {
        // Formattazione comune per i dati dei grafici
        return $data;
    }
}
```

## 📊 Impatto delle Ottimizzazioni

### File da Modificare
- **StatsOverviewWidget**: Migrazione a XotBaseStatsOverviewWidget
- **TestWidget**: Migrazione a XotBaseWidget
- **HeroWidget**: Migrazione a XotBaseWidget
- **Altri widget**: Migrazione ai widget base appropriati

### Benefici
- **Standardizzazione**: Tutti i widget seguono lo stesso pattern
- **Manutenzione**: Logica comune centralizzata
- **Consistenza**: Comportamento uniforme tra widget
- **Estensibilità**: Facile aggiungere nuovi widget

## 🚀 Piano di Implementazione

### Fase 1: Creazione Widget Base (Giorno 1-2)
1. Creare `UIBaseStatsWidget`
2. Creare `UIBaseTestWidget`
3. Creare `UIBaseChartWidget`
4. Testare widget base

### Fase 2: Migrazione Widget Esistenti (Giorno 3-4)
1. Migrare `StatsOverviewWidget`
2. Migrare `TestWidget`
3. Migrare `HeroWidget`
4. Testare funzionalità

### Fase 3: Aggiornamento Documentazione (Giorno 5)
1. Aggiornare documentazione widget
2. Creare esempi di utilizzo
3. Aggiornare linee guida sviluppo

## 📝 Esempi di Utilizzo

### Widget di Statistiche Standard
```php
<?php

declare(strict_types=1);

namespace Modules\UI\Filament\Widgets;

class UserStatsWidget extends UIBaseStatsWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Users', User::count())
                ->description('Registered users')
                ->color('success'),
            Stat::make('Active Users', User::where('active', true)->count())
                ->description('Currently active')
                ->color('info'),
            Stat::make('New Users', User::whereDate('created_at', today())->count())
                ->description('Today\'s registrations')
                ->color('warning'),
        ];
    }
}
```

### Widget di Test Standard
```php
<?php

declare(strict_types=1);

namespace Modules\UI\Filament\Widgets;

class SystemTestWidget extends UIBaseTestWidget
{
    protected static string $view = 'ui::filament.widgets.system-test';

    public function getViewData(): array
    {
        return array_merge(
            parent::getTestData(),
            [
                'system_info' => $this->getSystemInfo(),
                'database_status' => $this->getDatabaseStatus(),
            ]
        );
    }

    private function getSystemInfo(): array
    {
        return [
            'php_version' => PHP_VERSION,
            'laravel_version' => app()->version(),
            'memory_usage' => memory_get_usage(true),
        ];
    }

    private function getDatabaseStatus(): array
    {
        try {
            \DB::connection()->getPdo();
            return ['status' => 'connected', 'error' => null];
        } catch (\Exception $e) {
            return ['status' => 'disconnected', 'error' => $e->getMessage()];
        }
    }
}
```

## ⚠️ Considerazioni Importanti

### Compatibilità
- **Retrocompatibilità**: I widget esistenti continueranno a funzionare
- **Breaking Changes**: Nessun breaking change per gli utilizzatori
- **Migrazione Graduale**: Possibilità di migrare un widget alla volta

### Performance
- **Lazy Loading**: Tutti i widget base supportano lazy loading
- **Polling**: Configurazione flessibile per aggiornamenti automatici
- **Caching**: Supporto per caching integrato

### Testing
- **Unit Tests**: Test per tutti i widget base
- **Integration Tests**: Test per l'integrazione con Filament
- **Regression Tests**: Test per verificare funzionalità esistenti

## 🔗 Collegamenti Correlati

- [XotBase Patterns](../../../../Xot/docs/wiki/reference/raccolta-funzionalita.md#optimization-opportunities-17e0d1c850)
- [UI Components](raccolta-interfaccia-parte-f.md#components-000ec40866)
- [Development Guidelines](development-guidelines.md)
- [Testing Strategy](testing-strategy.md)

---

*Ultimo aggiornamento: Giugno 2025*
*Autore: Analisi Automatica del Progetto*


<a id="widgets-5710badf32"></a>

## widgets

Fonte `wiki/_integration/widgets.md`

# widgets

<!-- Contenuto migrato da _docs/widgets.txt -->

https://ahmedash.dev/blog/laravel-core-bits/volt-live-users-stats/


<a id="filament-first-blade-canonical-4b80b281bb"></a>

## UI — Filament Blade canonical (modulo UI)

Fonte `wiki/concepts/filament-first-blade-canonical.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "ui wiki concepts filament first blade canonical md"
title: "UI — Filament Blade canonical (modulo UI)"
type: concept
status: active
created: 2026-05-28
tags: [filament, ui, blade]
related:
  - ../../../../../../docs/wiki/rules/filament-first-rule.md
  - ../../../../Cms/docs/filament-components-2.md
~~~

</details>

# UI — Filament Blade canonical

Il modulo **UI** documenta l’uso dei componenti Blade Filament condivisi tra temi e moduli.

## Regola

Leggere prima [filament-first-rule.md](../../../../../../docs/wiki/rules/filament-first-rule.md) (Rule 019). Il file [filament-components-2.md](../../../../Cms/docs/filament-components-2.md) elenca mapping tag → anti-pattern.

## Filament 5

- Overview: https://filamentphp.com/docs/5.x/components/overview
- Tabs: https://filamentphp.com/docs/5.x/components/tabs

## Non duplicare

I file in `Themes/docs/shared-components/` restano storici CMS; per nuovo lavoro usare questa catena: **wiki root → UI blade → tema Sixteen**.


<a id="module-filament-component-autoload-rule-8ba25a418d"></a>

## Module Filament Component Autoload Rule

Fonte `wiki/concepts/module-filament-component-autoload-rule.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Module Filament Component Autoload Rule"
type: rule
tags: [module, filament, component, autoload]
created: 2026-07-14
updated: 2026-07-14
qmd: "module-filament-component-autoload-rule module filament component autoload rule"
issues: ["https://github.com/provtv/<nome repository>/issues/124"]
discussions: ["https://github.com/provtv/<nome repository>/discussions/1"]
related:
  - "./auth-register-focus-loss-overlay.md"
  - "./block-rendering-and-optional-services.md"
  - "./claude-audit-static.md"
  - "./code-redundancy-ui.md"
  - "./context-overflow-prevention.md"
  - "./enum-select-best-practices.md"
  - "./enum-select-component.md"
  - "./enum-select-contract-and-false-friends.md"
status: draft
~~~

</details>

# Module Filament Component Autoload Rule

## Regola

Nei moduli Laraxot i componenti PHP autoloadabili devono stare sotto `app/`. Per i componenti Filament del modulo UI il path corretto e':

`Modules/UI/app/Filament/Forms/Components/...`

Non usare path paralleli fuori da `app/` per classi namespaced `Modules\UI\...`.

## Perche'

L'errore recente su `EnumSelect` non era un problema del widget Fixcity ma di autoload: il file era stato creato nel path sbagliato e Laravel non trovava la classe `Modules\UI\Filament\Forms\Components\EnumSelect`.
L'errore recente su `EnumSelect` non era un problema del widget <nome progetto> ma di autoload: il file era stato creato nel path sbagliato e Laravel non trovava la classe `Modules\UI\Filament\Forms\Components\EnumSelect`.
L'errore recente su `EnumSelect` non era un problema del widget progetto corrente ma di autoload: il file era stato creato nel path sbagliato e Laravel non trovava la classe `Modules\UI\Filament\Forms\Components\EnumSelect`.

## Best Practices

- creare classi PHP del modulo solo sotto `app/` salvo convenzioni esplicite diverse
- verificare sempre namespace e PSR-4 insieme al path fisico
- dopo aggiunta/spostamento classe, fare un controllo rapido sulla route che la usa
- tenere i componenti Filament riusabili nel modulo owner, non duplicati in tema o modulo consumer

## Bad Practices

- mettere una classe namespaced `Modules\UI\...` in `Modules/UI/Filament/...`
- avere due copie della stessa classe in path diversi
- correggere il codice consumer quando il problema reale e' l'autoload
- introdurre workaround nel widget per compensare una classe non trovata

## False Friends

- `php -l` sul file non garantisce che Composer lo autoloaddi
- una classe "esiste nel repo" non significa che Laravel la possa risolvere
- il fatal su un widget consumer non implica che il bug sia nel consumer
- `optimize:clear` non basta se il file sta nel namespace/path sbagliato

## Check rapido

1. namespace coerente con il path sotto `app/`
2. file unico, nessun duplicato shadow
3. route reale che istanzia il componente
4. solo dopo, eventuale clear cache


<a id="xotbasefield-no-view-rule-d06bfbf1ad"></a>

## XotBaseField – No `$view` Property Rule

Fonte `wiki/concepts/xotbasefield-no-view-rule.md`

# XotBaseField – No `$view` Property Rule

## Summary
Classes extending `Modules\Xot\Filament\Forms\Components\XotBaseField` **must not** define a `protected string $view` property. The view path is resolved automatically by the base class based on the component name, ensuring consistent naming and avoiding duplication.

## Why
- **Single source of truth**: view resolution logic lives in `XotBaseField`; overriding it creates divergence.
- **Maintainability**: reduces boilerplate and prevents mismatches when component names change.
- **Convention**: aligns with the project‑wide rule that view paths are calculated, not hard‑coded.

## Affected Files (current violations)
- `laravel/Modules/UI/app/Filament/Forms/Components/AddressField.php` – line 24 declares `$view = 'filament-schemas::components.grid'`.
- `laravel/Modules/UI/app/Filament/Forms/Components/OpeningHoursField.php` – line 22 declares `$view = 'ui::filament.forms.components.opening-hours-field'`.
- `laravel/Modules/UI/app/Filament/Forms/Components/RadioCollection.php` – line 13 declares `$view = 'ui::filament.forms.components.radio-collection'`.
- `laravel/Modules/UI/app/Filament/Forms/Components/Field/QrReader.php` – line 11 declares `$view = 'ui::filament.forms.components.field.qr-reader'`.

## Recommended Action
1. **Remove** the `$view` property from each listed class.
2. **Rely** on the inherited view resolution (the component name will map to a blade view under the module’s `resources/views` folder).
3. **Add** a unit test ensuring that `getView()` returns the expected path without a custom property.

## Documentation
- Add this rule to each module’s `docs/wiki/concepts/` folder.
- Update the module‑level `docs/wiki/index.md` to include a link to this rule.

---


<a id="overview-a7c4ded483"></a>

## Wiki Overview

Fonte `wiki/overview.md`

# UI Wiki Overview

> **Based on:** Andrej Karpathy's LLM Knowledge Base pattern
> **Created:** 2026-04-15T08:28:51Z

## What This Wiki Is

This is a **self-maintaining knowledge base** for the UI module. AI agents ingest raw documents, synthesize wiki pages, and keep everything organized.

## How to Use

### For Humans

1. **Drop raw documents** in `raw/articles/`, `raw/code-examples/`, etc.
2. **Tell AI:** "Ingest docs/raw/articles/{filename}"
3. **Ask questions:** "Based on the wiki, how does {feature} work?"
4. **Search:** `qmd search "your question"` (in docs/ folder)

### For AI Agents

1. **Read** `wiki/index.md` for overview
2. **Ingest** raw documents → create wiki pages with YAML frontmatter
3. **Update** `wiki/index.md` and `wiki/log.md` after each operation
4. **Link** related pages in frontmatter `related:` field
5. **Commit** after each ingest/query/lint

## Structure

```
docs/
├── wiki/           # LLM-generated knowledge
│   ├── index.md    # Content catalog
│   ├── log.md      # Activity log
│   ├── overview.md # This file
│   ├── concepts/   # Topics and themes
│   ├── entities/   # People, orgs, models
│   ├── sources/    # Raw file summaries
│   └── comparisons/# Synthesized analyses
├── raw/            # Immutable source material
│   ├── articles/
│   ├── papers/
│   ├── code-examples/
│   └── decisions/
└── schema.md       # Module-specific schema
```

## Quick Stats

- **Wiki Pages:** 0
- **Raw Sources:** 0
- **Last Ingest:** None
- **Last Query:** None
- **Last Lint:** None

---

**Status:** 🟢 Initialized, ready for ingest
**Maintained By:** All AI agents working on UI


<a id="auth-form-standards-a3461447d5"></a>

## Standard Form di Autenticazione

Fonte `wiki/standards/auth-form-standards.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Standard Form di Autenticazione"
type: rule
tags: [auth, form, standards]
created: 2026-07-14
updated: 2026-07-14
qmd: "auth-form-standards standard form di autenticazione"
issues: ["https://github.com/provtv/<nome repository>/issues/124"]
discussions: ["https://github.com/provtv/<nome repository>/discussions/1"]
related:
  - "./accessibility.md"
  - "./auth-form-standards-1.md"
  - "./form-standards-1.md"
  - "./form-standards.md"
  - "./performance.md"
  - "./ui-standards.md"
status: draft
~~~

</details>

Testo uguale o quasi a [Standard Form di Autenticazione](../argomenti/filament.md#auth-form-standards-288f7a3a20). Originale: `git show f6c6bfbc93:laravel/Modules/UI/docs/wiki/reference/raccolta-interfaccia-parte-a.md`.


<a id="auth-form-standards-ff9957df70"></a>

## auth form standards

Fonte `wiki/standards/auth_form_standards.md`

Testo uguale o quasi a [Standard Form di Autenticazione](../argomenti/filament.md#auth-form-standards-288f7a3a20). Originale: `git show f6c6bfbc93:laravel/Modules/UI/docs/wiki/reference/raccolta-interfaccia-parte-a.md`.


<a id="form-standards-666d1ba0e7"></a>

## Standard Form nei Temi

Fonte `wiki/standards/form-standards.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Standard Form nei Temi"
type: rule
tags: [form, standards]
created: 2026-07-14
updated: 2026-07-14
qmd: "form-standards standard form nei temi"
issues: ["https://github.com/provtv/<nome repository>/issues/124"]
discussions: ["https://github.com/provtv/<nome repository>/discussions/1"]
related:
  - "./accessibility.md"
  - "./auth-form-standards-1.md"
  - "./auth-form-standards.md"
  - "./form-standards-1.md"
  - "./performance.md"
  - "./ui-standards.md"
status: draft
~~~

</details>

# Standard Form nei Temi

## Principi Generali

### Layout e Allineamento
- I form devono essere centrati nella pagina con margini appropriati
- Utilizzare una larghezza massima per garantire leggibilità
- Mantenere una spaziatura consistente tra gli elementi

```html
<div class="container mx-auto max-w-4xl px-4 py-8">
  <form class="w-full space-y-6">
    <!-- Contenuto del form -->
  </form>
</div>
```

### Grid System
- Utilizzare il grid system di Tailwind per layout responsivi
- Su mobile: colonna singola
- Su tablet e desktop: layout a due colonne dove appropriato

```html
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
  <div class="col-span-1">
    <!-- Campo 1 -->
  </div>
  <div class="col-span-1">
    <!-- Campo 2 -->
  </div>
</div>
```

### Spaziatura
```scss
// Margini e padding consistenti
.form-container {
  @apply p-6 md:p-8;
}

.form-group {
  @apply mb-4 md:mb-6;
}

.form-section {
  @apply mb-8 md:mb-12;
}
```

## Componenti Form

### Input Text
```html
<div class="form-group">
  <label class="block text-sm font-medium text-gray-700 mb-2">
    Nome
  </label>
  <input
    type="text"
    class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-primary-500"
  >
</div>
```

### Select
```html
<div class="form-group">
  <label class="block text-sm font-medium text-gray-700 mb-2">
    Ruolo
  </label>
  <select class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-primary-500">
    <option>Seleziona...</option>
  </select>
</div>
```

### Checkbox e Radio
```html
<div class="form-group">
  <div class="flex items-center">
    <input
      type="checkbox"
      class="h-4 w-4 text-primary-600 border-gray-300 rounded focus:ring-primary-500"
    >
    <label class="ml-2 text-sm text-gray-700">
      Accetto i termini
    </label>
  </div>
</div>
```

## Responsive Design

### Mobile First
```scss
// Base styles (mobile)
.form-container {
  width: 100%;
  padding: 1rem;
}

// Tablet (md)
@screen md {
  .form-container {
    padding: 2rem;
    max-width: 768px;
    margin: 0 auto;
  }
}

// Desktop (lg)
@screen lg {
  .form-container {
    max-width: 1024px;
  }
}
```

### Breakpoints
```scss
// Tailwind breakpoints
screens: {
  'sm': '640px',
  'md': '768px',
  'lg': '1024px',
  'xl': '1280px',
  '2xl': '1536px',
}
```

## Validazione e Feedback

### Errori
```html
<div class="form-group">
  <label class="block text-sm font-medium text-gray-700 mb-2">
    Email
  </label>
  <input
    type="email"
    class="w-full px-4 py-2 border border-red-300 rounded-md focus:ring-2 focus:ring-red-500"
    aria-invalid="true"
    aria-describedby="email-error"
  >
  <p id="email-error" class="mt-2 text-sm text-red-600">
    Inserisci un indirizzo email valido
  </p>
</div>
```

### Successo
```html
<div class="form-group">
  <label class="block text-sm font-medium text-gray-700 mb-2">
    Username
  </label>
  <input
    type="text"
    class="w-full px-4 py-2 border border-green-300 rounded-md focus:ring-2 focus:ring-green-500"
    aria-invalid="false"
  >
  <p class="mt-2 text-sm text-green-600">
    Username disponibile
  </p>
</div>
```

## Accessibilità

### ARIA Labels
```html
<div class="form-group">
  <label id="email-label" class="block text-sm font-medium text-gray-700 mb-2">
    Email
  </label>
  <input
    type="email"
    aria-labelledby="email-label"
    aria-required="true"
    class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-primary-500"
  >
</div>
```

### Focus States
```scss
// Focus visibile e consistente
.form-input:focus {
  @apply outline-none ring-2 ring-primary-500 border-transparent;
}

// Focus visibile per keyboard navigation
.form-input:focus-visible {
  @apply ring-2 ring-primary-500 ring-offset-2;
}
```

## Performance

### Loading States
```html
<button
  type="submit"
  class="btn btn-primary"
  disabled
>
  <span class="spinner" aria-hidden="true"></span>
  <span>Caricamento...</span>
</button>
```

### Lazy Loading
```javascript
// Lazy load form validation library
const loadValidator = () => import('./validator.js');

form.addEventListener('submit', async (e) => {
  const validator = await loadValidator();
  // Validate form
});
```

## Best Practices

1. **Centratura e Allineamento**
   - Tutti i form devono essere centrati nella pagina
   - Utilizzare container con larghezza massima
   - Mantenere margini consistenti

2. **Responsive Design**
   - Layout a colonna singola su mobile
   - Grid system per schermi più grandi
   - Breakpoint standard di Tailwind

3. **Spaziatura**
   - Margini verticali consistenti tra gruppi di campi
   - Padding interno consistente per i container
   - Gap appropriato nel grid system

4. **Validazione**
   - Feedback visivo immediato
   - Messaggi di errore chiari
   - Stati di successo appropriati

5. **Accessibilità**
   - ARIA labels per tutti i campi
   - Focus states visibili
   - Messaggi di errore associati ai campi

6. **Performance**
   - Lazy loading di script pesanti
   - Stati di loading appropriati
   - Ottimizzazione delle risorse

## Collegamenti
- [UI Standards](raccolta-conoscenza.md#ui-standards-884bf84567)
- [Accessibility](./accessibility.md)
- [Performance](./performance.md)
# Standard Form nei Temi
## Principi Generali
### Layout e Allineamento
- I form devono essere centrati nella pagina con margini appropriati
- Utilizzare una larghezza massima per garantire leggibilità
- Mantenere una spaziatura consistente tra gli elementi
```html
<div class="container mx-auto max-w-4xl px-4 py-8">
  <form class="w-full space-y-6">
    <!-- Contenuto del form -->
  </form>
</div>
```
### Grid System
- Utilizzare il grid system di Tailwind per layout responsivi
- Su mobile: colonna singola
- Su tablet e desktop: layout a due colonne dove appropriato
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
  <div class="col-span-1">
    <!-- Campo 1 -->
  </div>
    <!-- Campo 2 -->
### Spaziatura
```scss
// Margini e padding consistenti
.form-container {
  @apply p-6 md:p-8;
}
.form-group {
  @apply mb-4 md:mb-6;
.form-section {
  @apply mb-8 md:mb-12;
## Componenti Form
### Input Text
<div class="form-group">
  <label class="block text-sm font-medium text-gray-700 mb-2">
    Nome
  </label>
  <input
    type="text"
    class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-primary-500"
  >
### Select
    Ruolo
  <select class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-primary-500">
    <option>Seleziona...</option>
  </select>
### Checkbox e Radio
  <div class="flex items-center">
    <input
      type="checkbox"
      class="h-4 w-4 text-primary-600 border-gray-300 rounded focus:ring-primary-500"
    >
    <label class="ml-2 text-sm text-gray-700">
      Accetto i termini
    </label>
## Responsive Design
### Mobile First
// Base styles (mobile)
  width: 100%;
  padding: 1rem;
// Tablet (md)
@screen md {
  .form-container {
    padding: 2rem;
    max-width: 768px;
    margin: 0 auto;
  }
// Desktop (lg)
@screen lg {
    max-width: 1024px;
### Breakpoints
// Tailwind breakpoints
screens: {
  'sm': '640px',
  'md': '768px',
  'lg': '1024px',
  'xl': '1280px',
  '2xl': '1536px',
## Validazione e Feedback
### Errori
    Email
    type="email"
    class="w-full px-4 py-2 border border-red-300 rounded-md focus:ring-2 focus:ring-red-500"
    aria-invalid="true"
    aria-describedby="email-error"
  <p id="email-error" class="mt-2 text-sm text-red-600">
    Inserisci un indirizzo email valido
  </p>
### Successo
    Username
    class="w-full px-4 py-2 border border-green-300 rounded-md focus:ring-2 focus:ring-green-500"
    aria-invalid="false"
  <p class="mt-2 text-sm text-green-600">
    Username disponibile
## Accessibilità
### ARIA Labels
  <label id="email-label" class="block text-sm font-medium text-gray-700 mb-2">
    aria-labelledby="email-label"
    aria-required="true"
### Focus States
// Focus visibile e consistente
.form-input:focus {
  @apply outline-none ring-2 ring-primary-500 border-transparent;
// Focus visibile per keyboard navigation
.form-input:focus-visible {
  @apply ring-2 ring-primary-500 ring-offset-2;
## Performance
### Loading States
<button
  type="submit"
  class="btn btn-primary"
  disabled
>
  <span class="spinner" aria-hidden="true"></span>
  <span>Caricamento...</span>
</button>
### Lazy Loading
```javascript
// Lazy load form validation library
const loadValidator = () => import('./validator.js');
form.addEventListener('submit', async (e) => {
  const validator = await loadValidator();
  // Validate form
});
## Best Practices
1. **Centratura e Allineamento**
   - Tutti i form devono essere centrati nella pagina
   - Utilizzare container con larghezza massima
   - Mantenere margini consistenti
2. **Responsive Design**
   - Layout a colonna singola su mobile
   - Grid system per schermi più grandi
   - Breakpoint standard di Tailwind
3. **Spaziatura**
   - Margini verticali consistenti tra gruppi di campi
   - Padding interno consistente per i container
   - Gap appropriato nel grid system
4. **Validazione**
   - Feedback visivo immediato
   - Messaggi di errore chiari
   - Stati di successo appropriati
5. **Accessibilità**
   - ARIA labels per tutti i campi
   - Focus states visibili
   - Messaggi di errore associati ai campi
6. **Performance**
   - Lazy loading di script pesanti
   - Stati di loading appropriati
   - Ottimizzazione delle risorse
## Collegamenti
- [UI Standards](raccolta-conoscenza.md#ui-standards-884bf84567)
- [Accessibility](./accessibility.md)

```


<a id="form-standards-40f241c51e"></a>

## form standards

Fonte `wiki/standards/form_standards.md`

Testo uguale o quasi a [Standard Form nei Temi](#form-standards-666d1ba0e7). Originale: `git show f6c6bfbc93:laravel/Modules/UI/docs/wiki/reference/raccolta-interfaccia-parte-a.md`.
