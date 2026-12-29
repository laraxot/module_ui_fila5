---
title: "UI · Errori risolti"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, ui, errori-risolti]
qmd: "UI Errori risolti"
---

# UI · Errori risolti

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [Bugfix: GroupColumn Architectural Violations](#groupcolumn-architectural-violations-75d9b667f8) · `bugfix/groupcolumn-architectural-violations.md`
- [UI — Troubleshooting Guide](#troubleshooting-9f50835d85) · `troubleshooting.md` · stato approved
- [Root modulo/tema — igiene](#module-theme-root-hygiene-45bdd4ffa6) · `wiki/troubleshooting/module-theme-root-hygiene.md`

<a id="groupcolumn-architectural-violations-75d9b667f8"></a>

## Bugfix: GroupColumn Architectural Violations

Fonte `bugfix/groupcolumn-architectural-violations.md`

**Data Fix**: 11 Novembre 2025
**Status**: ✅ RISOLTO

#### Problema

**Multiple Violazioni Regole Architetturali Laraxot** nel file `GroupColumn.php` e relativa view.

#### 🔴 Violazioni Critiche

##### 1. Reference Diretta a Classe Filament

```php
// ❌ PRIMA - Linea 28
return $item instanceof \Filament\Tables\Columns\Column;
```

**Violazione**: MAI referenziare classi Filament direttamente

**Problema**:
- Contraddice PHPDoc: `@var array<XotBaseColumn>`
- Accoppiamento diretto con Filament
- Viola pattern architetturale XotBase

```php
// ✅ DOPO
return $item instanceof XotBaseColumn;
```

##### 2. Uso di `->getLabel()` nella View

```php
// ❌ PRIMA - group.blade.php linea 37
$label = $field->getLabel() ?? $name;
```

**Violazione Regola Laraxot Fondamentale**:
> **MAI utilizzare `->label()` o `->getLabel()` direttamente**
> Crea accoppiamento stretto e viola la separazione delle responsabilità.
> Utilizzare LangServiceProvider per tutte le traduzioni.

```php
// ✅ DOPO
$label = __('ui::table.columns.' . $name . '.label');
```
##### 2. Gestione Label Localizzate (Aggiornamento 18 Nov 2025)

```php
// ✅ ATTUALE - group.blade.php
$rawLabel = $field->getLabel();
// ... fallback automatici e sanitizzazione
```

**Motivazione aggiornata**:
- LangServiceProvider assegna automaticamente le label ai componenti Filament
- GroupColumn ora utilizza `getLabel()` (che contiene già la traduzione) e applica fallback:
  1. `getLabel()` (inclusi Htmlable/Closure)
  2. `__('ui::table.columns.{name}.label')`
  3. `Str::headline($name)`

Questo garantisce:
- Compatibilità con l'automazione esistente
- Nessuna hardcoded namespace
- Traduzioni sempre presenti anche se mancano le chiavi `ui::table.*`

##### 3. Proprietà Inutilizzata (Dead Code)

```php
// ❌ PRIMA - Linea 11
public array $form = [];
```

**Problema**:
- Dichiarata ma MAI usata
- Solo il parametro `$form` del metodo viene usato
- Codice morto aumenta complessità

```php
// ✅ DOPO
// Proprietà rimossa completamente
```

#### 🟡 Violazioni Medie

##### 4. Return Type Non Ottimale

```php
// ❌ PRIMA
public function schema(array $form): self

// ✅ DOPO - Supporta Late Static Binding
public function schema(array $form): static
```

##### 5. Metodo Vuoto Inutile

```php
// ❌ PRIMA
protected function setUp(): void
{
    parent::setUp();
    // Component initialization logic
}

// ✅ DOPO
// Metodo rimosso completamente
```

##### 6. Output Non Escapato (XSS Risk)

```php
// ❌ PRIMA - group.blade.php linea 41
{!! $displayText !!}<br/>

// ✅ DOPO - Sicuro contro XSS
{{ $displayText }}<br/>
```

#### 🟢 Violazioni Minori

##### 7. Spacing PSR-12

```php
// ❌ PRIMA
$fields=$getFields();
$record=$getRecord();

// ✅ DOPO
$fields = $getFields();
$record = $getRecord();
```

##### 8. getAttribute() vs Direct Access

```php
// ❌ PRIMA
$value = $record->getAttribute($name);

// ✅ DOPO - Pattern Laraxot (attributi magici)
$value = $record->{$name} ?? null;
```

#### Correzioni Applicate

##### File PHP: `GroupColumn.php`

**Modifiche**:
1. ✅ Rimossa proprietà `$form` inutilizzata
2. ✅ Cambiato `instanceof \Filament\Tables\Columns\Column` → `instanceof XotBaseColumn`
3. ✅ Cambiato return type `self` → `static`
4. ✅ Rimosso metodo `setUp()` vuoto

**Prima**:
```php
final class GroupColumn extends XotBaseColumn
{
    public array $form = [];  // ❌ Dead code

    protected array $schema = [];

    public function schema(array $form): self  // ❌ self invece di static
    {
        $this->schema = array_filter($form, function ($item) {
            return $item instanceof \Filament\Tables\Columns\Column;  // ❌ Reference diretta
        });
        return $this;
    }

    protected function setUp(): void  // ❌ Metodo vuoto
    {
        parent::setUp();
    }
}
```

**Dopo**:
```php
final class GroupColumn extends XotBaseColumn
{
    protected array $schema = [];  // ✅ Clean

    public function schema(array $form): static  // ✅ static
    {
        $this->schema = array_filter($form, function ($item) {
            return $item instanceof XotBaseColumn;  // ✅ XotBase
        });
        return $this;
    }
    // ✅ setUp() rimosso
}
```

##### File Blade: `group.blade.php`

**Modifiche**:
1. ✅ Spacing PSR-12 corretto
2. ✅ `->getLabel()` sostituito con `__()` translation
3. ✅ `{!! !!}` sostituito con `{{ }}` (escaped)
4. ✅ `->getAttribute()` sostituito con accesso diretto

**Prima**:
```blade
@php
    $fields=$getFields();  // ❌ No spacing
    $record=$getRecord();
@endphp

@foreach ($fields as $field)
    @php
        $name = $field->getName();
        $value = $record->getAttribute($name);  // ❌ getAttribute
        $label = $field->getLabel() ?? $name;  // ❌ getLabel()
        $displayText = $label . ': ' . $formattedValue;
    @endphp
    {!! $displayText !!}<br/>  // ❌ Unescaped
@endforeach
```

**Dopo**:
```blade
@php
    $fields = $getFields();  // ✅ PSR-12
**Dopo (18 Nov 2025)**:
```blade
@php
    $fields = $getFields();
    $record = $getRecord();
@endphp

@foreach ($fields as $field)
    @php
        $name = $field->getName();
        $value = $record->{$name} ?? null;  // ✅ Direct access
        $label = __('ui::table.columns.' . $name . '.label');  // ✅ Translation
        $displayText = $label . ': ' . $formattedValue;
    @endphp
    {{ $displayText }}<br/>  // ✅ Escaped
        $value = $record->{$name} ?? null;

        if (empty($value) && $value !== 0 && $value !== '0') {
            continue;
        }

        $rawLabel = $field->getLabel();

        if ($rawLabel instanceof \Closure) {
            $rawLabel = $rawLabel($record);
        }

        if ($rawLabel instanceof \Illuminate\Contracts\Support\Htmlable) {
            $labelText = trim(strip_tags($rawLabel->toHtml()));
        } elseif (is_string($rawLabel)) {
            $labelText = trim($rawLabel);
        } else {
            $labelText = '';
        }

        if ($labelText === '') {
            $translationKey = 'ui::table.columns.' . $name . '.label';
            $translated = __($translationKey);
            $labelText = $translated !== $translationKey
                ? $translated
                : \Illuminate\Support\Str::of((string) $name)->replace('_', ' ')->headline()->value();
        }
    @endphp

    {{ $labelText }}: {{ $value }}<br/>
@endforeach
```

#### Verifica

- ✅ Nessuna reference diretta a classi Filament
- ✅ Tutte le label usano sistema traduzione
- ✅ Codice morto rimosso
- ✅ Return type ottimizzato
- ✅ Output escapato (sicuro XSS)
- ✅ PSR-12 compliant
- ✅ PHPDoc consistente con implementazione

#### Pattern Architetturale Corretto

```
Column (Filament - DO NOT REFERENCE)
└── XotBaseColumn (Xot - abstract wrapper)
    └── GroupColumn (UI - final)
```

**Regola**: Mai usare `instanceof \Filament\...\Column`, sempre `instanceof XotBaseColumn`

#### Filosofia Laraxot Applicata

##### 1. No Direct Filament References
✅ Sempre usare XotBase classes

##### 2. No Label Methods
✅ Sempre usare sistema traduzione `__()`
##### 2. Auto Translation First
✅ Usare `getLabel()` (tradotto da LangServiceProvider) con fallback `__()` + `Str::headline`

##### 3. Dead Code Elimination
✅ Rimuovere tutto il codice inutilizzato

##### 4. Type Safety
✅ Usare `static` per Late Static Binding

##### 5. Security First
✅ Escape output per prevenire XSS

##### 6. PSR-12 Compliance
✅ Spacing e formattazione corretti

#### Riferimenti

- [Laraxot Architectural Rules](../../archive/architecture-rules-2.md)
- [Never Use Label Rule](../../archive/never_use_label_rule.md)
- [XotBaseColumn](../../../../../Xot/app/Filament/Tables/Columns/XotBaseColumn.php)
- [Translation Pattern](../../../translations/)
- [docs/blade-components.md](../../../../../docs/blade-components.md)


<a id="troubleshooting-9f50835d85"></a>

## UI — Troubleshooting Guide

Fonte `troubleshooting.md` · stato approved

> Errori comuni, cause radice, e soluzioni nel modulo UI.

#### 📋 Indice Problemi

1. [Blade Components](#troubleshooting-9f50835d85-blade-components)
2. [Filament Widgets & Forms](#troubleshooting-9f50835d85-filament-widgets--forms)
3. [TableLayoutEnum](#troubleshooting-9f50835d85-tablelayoutenum)
4. [Charts & Visualization](#troubleshooting-9f50835d85-charts--visualization)
5. [Asset & Styling](#troubleshooting-9f50835d85-asset--styling)
6. [Testing](#troubleshooting-9f50835d85-testing)

---

<a id="troubleshooting-9f50835d85-blade-components"></a>

#### Blade Components

##### Errore: "View [x-ui::ui.component-name] not found"

**Sintomi**:
- Component utilizza `x-ui::ui.component-name`
- Laravel ritorna: "View not found"
- Admin dashboard non carica

**Cause Comuni**:
1. Component view manca in `resources/views/components/`
2. Namespace registration sbagliato
3. Cache stale

**Soluzione**:

```bash
# 1. Verifica file view esiste
ls laravel/Modules/UI/resources/views/components/

# 2. Verifica registrazione in ServiceProvider
# app/Providers/ViewServiceProvider.php
\Illuminate\Support\Facades\Blade::componentNamespace(
    'Modules\\UI\\View\\Components',
    'ui'
);

# 3. Crea component se manca
# laravel/Modules/UI/resources/views/components/my-component.blade.php
<div {{ $attributes }}>
    {{ $slot }}
</div>

# 4. Clear cache
php artisan view:clear
php artisan config:clear

# 5. Test nel tinker
php artisan tinker --execute="
view('ui::components.my-component');
"
```

**Prevenzione**:
- Testa component rendering dopo creation
- Audit ServiceProvider registration
- Monitor view cache

---

##### Errore: "Unknown slot: header"

**Sintomi**:
```
LogicException: Unknown slot "header"
```

Template usa slot che non è definito nel componente.

**Cause Comuni**:
1. Component non dichiara slot
2. Typo nel nome slot
3. Versione Blade incompatibile

**Soluzione**:

```blade
<!-- ✅ CORRETTO: Dichiara slot -->
<!-- resources/views/components/card.blade.php -->
<div class="card">
  <div class="card-header">
    {{ $header ?? 'Default Header' }}
  </div>
  <div class="card-body">
    {{ $slot }}
  </div>
  @if (isset($footer))
  <div class="card-footer">
    {{ $footer }}
  </div>
  @endif
</div>

<!-- Utilizzo -->
<x-ui::ui.card>
  <x-slot name="header">
    Titolo Card
  </x-slot>
  Contenuto...
  <x-slot name="footer">
    Footer text
  </x-slot>
</x-ui::ui.card>

<!-- ❌ SBAGLIATO: Slot non dichiarato -->
<!-- resources/views/components/card.blade.php -->
<div class="card">
  {{ $slot }}
</div>
```

**Prevenzione**:
- Documenta slot in PHPDoc
- Test component con Pest
- Verifica Blade version

---

##### Errore: "Component properties not accessible in view"

**Sintomi**:
- Componente riceve `@prop` ma view non accede
- Variable undefined nel template

**Cause Comuni**:
1. Manca `@props()` dichiarazione
2. Typo nel nome property
3. Type casting non matching

**Soluzione**:

```blade
<!-- ✅ CORRETTO: Dichiara @props -->
<!-- resources/views/components/button.blade.php -->
@props([
    'label' => 'Click me',
    'color' => 'primary',
    'size' => 'md',
    'disabled' => false,
])

<button class="btn btn-{{ $color }} btn-{{ $size }}" 
    @if ($disabled) disabled @endif>
  {{ $label }}
</button>

<!-- ❌ SBAGLIATO: Manca @props -->
<!-- resources/views/components/button.blade.php -->
<button class="btn">
  {{ $label }} <!-- Undefined variable -->
</button>
```

**Prevenzione**:
- Usa strict types in component class
- PHPDoc su tutti i @props
- Test component in isolation

---

<a id="troubleshooting-9f50835d85-filament-widgets--forms"></a>

#### Filament Widgets & Forms

##### Errore: "Widget not rendering in dashboard"

**Sintomi**:
- Widget estende `Filament\Widgets\Widget`
- Admin dashboard non mostra widget
- No error in log

**Cause Comuni**:
1. Widget non registrato nel admin panel config
2. `getDefaultName()` ritorna null
3. Cache stale

**Soluzione**:

```php
// 1. Verifica registrazione nel panel
// app/Providers/Filament/AdminPanelProvider.php
public function panel(Panel $panel): Panel {
    return $panel
        ->widgets([
            \Modules\UI\Filament\Widgets\StatsOverviewWidget::class,
            \Modules\UI\Filament\Widgets\CalendarWidget::class,
        ]);
}

// 2. Implementa getDefaultName()
class StatsOverviewWidget extends Widget {
    protected static ?string $heading = null; // Load from translation
    
    public function getDefaultName(): ?string {
        return 'stats_overview'; // Unique identifier
    }
}

// 3. Clear cache
php artisan config:clear
php artisan cache:clear
php artisan filament:cache-components

// 4. Test rendering
php artisan tinker --execute="
use Filament\Facades\Filament;
\$widgets = Filament::getPanel('admin')->getWidgets();
dd(\$widgets);
"
```

**Prevenzione**:
- Registrazione esplicita nel AdminPanelProvider
- Test widget isolation in feature test
- Monitor dashboard load time

---

##### Errore: "Form field validation failing silently"

**Sintomi**:
- Form submit non funziona
- No validation error message
- Network request success 200

**Cause Comuni**:
1. Custom field manca implementazione validation
2. Field type non matching database
3. Authorization policy blocking update

**Soluzione**:

```php
// ✅ CORRETTO: Completo validation
class StudioCardSelectorField extends Field {
    protected string $view = 'ui::filament.fields.studio-card-selector';
    
    public function configure(): void {
        parent::configure();
        
        $this->required() // Default validation
             ->rules([
                 'required',
                 'integer',
                 'exists:studio,id', // FK validation
             ]);
    }
    
    public function dehydrate(): mixed {
        $value = parent::dehydrate();
        
        // Custom validation
        if (!Studio::find($value)) {
            $this->addError('Studio not found');
        }
        
        return $value;
    }
}

// 2. Verifica policy authorization
// Modules/UI/Policies/WidgetPolicy.php
class WidgetPolicy {
    public function update(User $user, Model $model): bool {
        return $user->is_admin || $user->id === $model->created_by;
    }
}

// 3. Debug form submission
// Browser DevTools Network → Form POST → Response (verify errors)

// 4. Check Laravel log
tail -f storage/logs/laravel.log
```

**Prevenzione**:
- Implementare validation su custom fields
- Test form submission in feature test
- Monitor browser console per errors

---

<a id="troubleshooting-9f50835d85-tablelayoutenum"></a>

#### TableLayoutEnum

##### Errore: "Call to undefined method on TableLayoutEnum"

**Sintomi**:
```
TypeError: Call to undefined method TableLayoutEnum::fromString()
```

**Cause Comuni**:
1. Enum method doesn't exist (typo)
2. Enum non è di tipo BackedEnum
3. Versione PHP < 8.1

**Soluzione**:

```php
// ✅ CORRETTO: BackedEnum for value handling
namespace Modules\UI\Enums;

enum TableLayoutEnum: string {
    case LIST = 'list';
    case GRID = 'grid';
    
    // Helper methods
    public static function fromString(string $value): ?self {
        return self::tryFrom($value);
    }
    
    public function label(): string {
        return match($this) {
            self::LIST => 'List View',
            self::GRID => 'Grid View',
        };
    }
}

// Utilizzo
$layout = TableLayoutEnum::LIST;
$layoutString = $layout->value; // 'list'
$parsed = TableLayoutEnum::tryFrom('list'); // LIST

// ❌ SBAGLIATO: Metodo inesistente
$layout = TableLayoutEnum::fromString('list'); // Not a real method on basic Enum
```

**Prevenzione**:
- Testa enum methods in unit test
- PHPStan verifica enum usage
- Documentation per helper methods

---

##### Errore: "Cannot persist TableLayoutEnum to session"

**Sintomi**:
```
Exception: Cannot serialize TableLayoutEnum
```

**Cause Comuni**:
1. Session serialization non supporta Enum
2. Storing enum directly in session
3. Cache key inconsistency

**Soluzione**:

```php
// ✅ CORRETTO: Store enum value, not instance
class ToggleTableLayoutAction extends Action {
    public function execute(Request $request): void {
        // Store value, not enum instance
        $layout = TableLayoutEnum::LIST->value; // 'list'
        $request->session()->put('table_layout', $layout);
        
        // Retrieve e convert back
        $storedValue = $request->session()->get('table_layout', 'list');
        $layout = TableLayoutEnum::tryFrom($storedValue);
    }
}

// ❌ SBAGLIATO: Storing enum instance
$request->session()->put('table_layout', TableLayoutEnum::LIST); // Serialization fail
```

**Prevenzione**:
- Always store enum value, not instance
- Test session persistence
- Use typed properties with casting

---

<a id="troubleshooting-9f50835d85-charts--visualization"></a>

#### Charts & Visualization

##### Errore: "ChartJS data labels not displaying"

**Sintomi**:
- Chart renders ma data labels mancano
- ChartJS plugin non loaded
- Console warning: "Plugin not found"

**Cause Comuni**:
1. Plugin datalabels non installato
2. Plugin option configuration sbagliato
3. Chart data format incompatibile

**Soluzione**:

```bash
# 1. Installa plugin
npm install chartjs-plugin-datalabels
npm run build

# 2. Registra plugin in Filament config
# app/Providers/ChartServiceProvider.php
use ChartJs\ChartJs;
use Modules\UI\Plugins\DataLabelsPlugin;

public function boot() {
    ChartJs::addPlugin(new DataLabelsPlugin());
}

# 3. Configura nel chart widget
```

```php
// ✅ CORRETTO: Plugin options
class RevenueChartWidget extends ChartWidget {
    protected function getData(): array {
        return [
            'labels' => ['Jan', 'Feb', 'Mar'],
            'datasets' => [
                [
                    'label' => 'Revenue',
                    'data' => [100, 200, 150],
                    'backgroundColor' => 'rgba(59, 130, 246, 0.5)',
                ],
            ],
        ];
    }
    
    protected function getOptions(): array {
        return [
            'plugins' => [
                'datalabels' => [
                    'display' => true,
                    'color' => '#000',
                    'font' => [
                        'weight' => 'bold',
                    ],
                    'formatter' => 'function(value) { return value.toFixed(0); }',
                ],
                'legend' => [
                    'display' => true,
                ],
            ],
        ];
    }
}
```

**Prevenzione**:
- Test chart rendering in browser
- Verify data format matches ChartJS spec
- Monitor console for plugin errors

---

##### Errore: "Chart timeout on shared hosting"

**Sintomi**:
- Chart rendering slow (>3s)
- Shared hosting CPU limit exceeded
- Client-side timeout

**Causa Comunemente**:
1. Large dataset (1000+ points)
2. Unnecessary animation
3. Memory pressure

**Soluzione**:

```php
// ✅ CORRETTO: Optimized for shared hosting
protected function getData(): array {
    // Limit data points
    $data = $this->getChartData()->take(100); // Max 100 points
    
    return [
        'labels' => $data->pluck('label'),
        'datasets' => [
            [
                'label' => 'Trend',
                'data' => $data->pluck('value'),
                'tension' => 0, // Disable curve animation
                'borderWidth' => 1,
            ],
        ],
    ];
}

protected function getOptions(): array {
    return [
        'animation' => [
            'duration' => 0, // Disable animation
        ],
        'plugins' => [
            'datalabels' => [
                'display' => false, // Disable labels on shared hosting
            ],
        ],
        'maintainAspectRatio' => true,
        'responsive' => true,
    ];
}
```

**Prevenzione**:
- Profila chart performance locally
- Test on shared hosting environment
- Monitor response time in production

---

<a id="troubleshooting-9f50835d85-asset--styling"></a>

#### Asset & Styling

##### Errore: "Tailwind classes not compiling"

**Sintomi**:
- Classes written (`class="bg-blue-600"`) but not rendered
- CSS file not updated after `npm run build`
- Browser shows unstyled component

**Cause Comuni**:
1. `npm run build` not executed
2. Tailwind config not scanning UI module paths
3. CSS import not in main stylesheet

**Soluzione**:

```bash
# 1. Esegui Tailwind build
npm run build

# 2. Verifica tailwind.config.js scans UI module
# tailwind.config.js
module.exports = {
  content: [
    './laravel/Modules/UI/resources/views/**/*.blade.php',
    './laravel/Modules/UI/app/**/*.php',
  ],
  theme: {
    extend: {},
  },
  plugins: [],
}

# 3. Verifica CSS imported in app layout
# resources/views/layout.blade.php
<link rel="stylesheet" href="{{ asset('css/app.css') }}">

# 4. Clear browser cache (Cmd+Shift+R)

# 5. Rebuild e verify
npm run build
```

**Prevenzione**:
- Run build on every Blade change during development
- Use `npm run dev` for hot reload
- Verify in production build pipeline

---

##### Errore: "Inline styles persist despite Tailwind rules"

**Sintomi**:
- Tailwind class aplicato ma inline style wins (specificity)
- Component styling inconsistent

**Causa Comunemente**:
1. Inline style has higher specificity than Tailwind
2. `!important` used incorrectly

**Soluzione**:

```blade
<!-- ❌ SBAGLIATO: Inline style wins -->
<div class="text-gray-600" style="color: red;">
  Text
</div>

<!-- ✅ CORRETTO: Use Tailwind only -->
<div class="text-red-600">
  Text
</div>

<!-- If must override, use !important (rare) -->
<div class="text-red-600 !bg-white">
  Text
</div>
```

**Prevenzione**:
- Audit codebase for inline styles: `rg 'style="'`
- Enforce Tailwind-only rule in code review
- Use Tailwind utilities for all styling

---

<a id="troubleshooting-9f50835d85-testing"></a>

#### Testing

##### Errore: "Component not rendering in Pest test"

**Sintomi**:
```
AssertionError: Component x-ui::ui.button did not render
```

**Cause Comuni**:
1. Component view not registered in test environment
2. Factory or seeder incomplete
3. Test service provider config missing

**Soluzione**:

```php
// ✅ CORRETTO: Feature test with component
use function Pest\Livewire\livewire;

it('renders button component', function () {
    $response = $this->get('/page-with-button');
    $response->assertSee('button'); // Check in HTML
    $response->assertComponentMissing('ui::ui.button-not-exists');
});

// Test component in isolation
it('renders card component with slot', function () {
    $view = view('ui::components.card', [
        'header' => 'Test Header',
    ])->render();
    
    expect($view)
        ->toContain('Test Header')
        ->toContain('card'); // Check for classes
});

// ❌ SBAGLIATO: Component not available in test
// Manca component registration in TestCase
```

**Prevenzione**:
- Run `php artisan test` before commit
- Test component rendering in isolation
- Monitor test coverage for UI components

---

##### Errore: "Form field not validating in test"

**Sintomi**:
```
AssertionError: Validation passed but should fail
```

**Cause Comuni**:
1. Validation rules not defined in test context
2. Request factory incomplete
3. Authorization bypass

**Soluzione**:

```php
// ✅ CORRETTO: Complete form validation test
it('validates studio selector required', function () {
    $form = \Modules\UI\Filament\Forms\MyForm::make()
        ->schema([
            StudioCardSelectorField::make('studio_id')
                ->required(),
        ]);
    
    $data = ['studio_id' => null];
    $errors = $form->validate(); // Get validation errors
    
    expect($errors)->toHaveKey('studio_id');
});

// Test form submission
it('fails on invalid studio', function () {
    $this->post('/api/form-submit', [
        'studio_id' => 99999, // Non-existent
    ])->assertInvalid('studio_id');
});

// ❌ SBAGLIATO: Manca validation setup
$form->validate($data); // No rules defined
```

**Prevenzione**:
- Testa validazione rules in isolation
- Use factory to create valid related data
- Monitor test output for validation errors

---

#### 📞 Quando Escalare

Se il troubleshooting non risolve:

1. **Check Laravel log**:
   ```bash
   tail -f storage/logs/laravel.log | grep -i ui
   ```

2. **PHPStan full scan**:
   ```bash
   ./vendor/bin/phpstan analyse Modules/UI --level=max
   ```

3. **Browser DevTools**:
   - Network tab: Verify API responses
   - Console: Check JavaScript errors
   - Elements: Inspect rendered HTML

4. **Database sanity**:
   ```sql
   SELECT COUNT(*) FROM studio;
   SHOW COLUMNS FROM studio;
   ```

5. **Consulta documentation**:
   - [INDEX](../../index.md) — Complete file listing
   - [PATTERNS](architettura.md#patterns-25969847e2) — Architectural decisions
   - [architecture/component-registration](../reference/raccolta-interfaccia.md#component-registration-1cce033f7f) — Component setup

---

#### 📖 Riferimenti Correlati

- [README](../../README.md) — Overview modulo
- [PATTERNS](architettura.md#patterns-25969847e2) — Decisioni architetturali
- [INDEX](../../INDEX.md) — Indice documentazione completo

- [INDEX](../../index.md) — Indice documentazione completo
- [standards/ui-standards](../../standards/ui-standards.md) — Component standards


<a id="module-theme-root-hygiene-45bdd4ffa6"></a>

## Root modulo/tema — igiene

Fonte `wiki/troubleshooting/module-theme-root-hygiene.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Root modulo/tema — zero .txt, max 4 .md"
type: rule
module: UI
tags: [hygiene, modules, themes, txt, markdown]
created: 2026-07-08
updated: 2026-07-08
qmd: "module theme root txt md hygiene audit fix"
related:
  - ../../../../../../docs/wiki/rules/module-theme-root-no-txt-files.md
  - ../../../../../../docs/wiki/rules/module-theme-root-md-files-limit.md
~~~

</details>

#### Regola

| Root `Modules/*` e `Themes/*` | Consentito |
|---------------------------------|------------|
| `*.txt` | **0** |
| `*.md` | **max 4**: `README.md`, `CHANGELOG.md`, `LICENSE.md`, `AGENTS.md` |
| Cartelle | solo **lowercase** (`app`, `config`, `docs`, …) |

#### Perché

La root è la **superficie tecnica** del package (manifest nwidart, autoload, README). Appunti `.txt` e report `.md` sporcano audit, QMD e push submodule.

#### Audit

```bash
# da root monorepo
bash bashscripts/tools/audit-module-root-hygiene.sh

# solo moduli o un owner
bash bashscripts/tools/audit-module-root-hygiene.sh UI modules

# zero .txt in root
find laravel/Modules laravel/Themes -mindepth 2 -maxdepth 2 -type f -name '*.txt' | wc -l
# atteso: 0
```

#### Fix automatico

```bash
bash bashscripts/tools/fix-module-root-hygiene.sh
bash bashscripts/tools/audit-module-root-hygiene.sh
```

Sposta:

- `.txt` → `docs/root-txt-files/`
- `.md` non ammessi → `docs/root-md-files/` (nome minuscolo kebab-case)

#### Fix manuale (casi frequenti)

| Violazione | Azione |
|------------|--------|
| `api-2.md`, `blocks.md`, `qwen-2.md` in root | `mv` → `docs/root-md-files/` |
| `../../changelog.md` + `CHANGELOG.md` | Tieni `CHANGELOG.md`, sposta duplicato |

| `api-2.md`, `blocks.md`, `qwen-2.md` in root | `mv` → `docs/root-md-files/` |
| `CHANGELOG.md` + `CHANGELOG.md` | Tieni `CHANGELOG.md`, sposta duplicato |
| `readme-2.en.md` / `readme-2.it.md` | Sposta in `docs/root-md-files/`; vetrina = solo `README.md` |
| Cartella `Config/` con `config/` presente | `rm -rf Config/` |
| Cartelle maiuscole legacy (es. `Xot/Datas/`) | Archivia in `docs/root-uppercase-folders/` se **non** in PSR-4 `app/` |
| File vuoto `.md` | Elimina |

#### Bonifica 2026-07-08 (monorepo)

23 violazioni risolte su moduli/temi (Job, Notify, UI, Xot, Zero, …). Audit finale: **OK**.

#### Riferimenti

- Wiki: [module-theme-root-no-txt-files](../../../../../../docs/wiki/rules/module-theme-root-no-txt-files.md)
- Wiki: [module-theme-root-md-files-limit](../../../../../../docs/wiki/rules/module-theme-root-md-files-limit.md)
- Cursor: `.cursor/rules/module-root-hygiene.mdc`
