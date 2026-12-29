---
title: "UI · Architettura e principi"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, ui, architettura]
qmd: "UI Architettura e principi"
---

# UI · Architettura e principi

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [UI Module - Architecture Guide (2025)](#architecture-b82bfe7e81) · `architecture.md`
- [Architecture Patterns — UI Module](#architecture-patterns-dced09e0b9) · `architecture-patterns.md` · stato approved
- [Rimosso InteractiveMap — violava regola "UI non importa Geo"](#geo-dependency-violation-interactive-map-ac890b89d0) · `geo-dependency-violation-interactive-map.md`
- [🎨 **UI Module** - Sistema Avanzato Componenti Interfaccia](#overview-extended-1e3589b3ea) · `overview-extended.md`
- [UI — Decisioni Architetturali e Patterns](#patterns-25969847e2) · `patterns.md` · stato approved
- [Project Structure — Module **UI**](#project-structure-5e1a1756ac) · `project-structure.md`
- [$MOD Architecture](#architecture-f9cc2d6797) · `root-md-files/architecture.md`
- [UI Operating Model](#ui-operating-model-ddaa590880) · `wiki/concepts/ui-operating-model.md`

<a id="architecture-b82bfe7e81"></a>

## UI Module - Architecture Guide (2025)

Fonte `architecture.md`

> **
> **PHPStan Level:** 10
> **Status:** Shared UI Components & Filament Customizations

#### Table of Contents

1. [Module Overview](#architecture-b82bfe7e81-module-overview)
2. [Key Components](#architecture-b82bfe7e81-key-components)
3. [Architecture](#architecture-b82bfe7e81-architecture)
4. [Integration Guide](#architecture-b82bfe7e81-integration-guide)
5. [Code Quality](#architecture-b82bfe7e81-code-quality)

---

<a id="architecture-b82bfe7e81-module-overview"></a>

#### Module Overview

##### Primary Purpose

The UI module is a **Filament v4 customization and shared components library** that provides:
- ✨ Specialized form fields and table columns extending Filament's base components
- 🧩 Reusable Filament widgets for dashboards and layouts
- 🎨 Blade view components for frontend integration
- 🌓 Theme management and dark mode support
- 🧱 Block system for structured content management
- 📋 Table layout switching (list/grid views)
- 🎯 Icon management and selection tools

**Core Role:** Central UI abstraction layer serving all other modules' admin panel needs without reimplementing common patterns.

---

<a id="architecture-b82bfe7e81-key-components"></a>

#### Key Components

##### 1. Filament Form Components

###### IconPicker
**File:** `Modules/UI/app/Filament/Forms/Components/IconPicker.php`

Interactive icon selector with pack organization:
- Reflection-based icon extraction
- Factory wrapping for BladeUI Icons
- Safe array handling
- Dynamic icon discovery via `GetAllIconsAction`

**Usage:**
```php
use Modules\UI\Filament\Forms\Components\IconPicker;

IconPicker::make('icon')
    ->label('Select Icon')
    ->required();
```

###### OpeningHoursField
**File:** `Modules/UI/app/Filament/Forms/Components/OpeningHoursField.php`

Complex time picker for business hours:
- Morning/afternoon slots per day
- Validation for time ranges
- Structured data output

**Usage:**
```php
use Modules\UI\Filament\Forms\Components\OpeningHoursField;

OpeningHoursField::make('hours')
    ->label('Business Hours');
```

###### Other Form Components

- **InlineDatePicker** - Calendar date selection
- **LocationSelector** - Geolocation field with map integration
- **RadioIcon/RadioImage/RadioBadge** - Rich selection variants
- **AddressField** - Structured address input with validation

##### 2. Filament Table Columns

###### IconStateColumn
**File:** `Modules/UI/app/Filament/Tables/Columns/IconStateColumn.php`

Spatie ModelStates integration:
- State transition modal actions
- Visual state indicators
- Type-safe state management

**Usage:**
```php
use Modules\UI\Filament\Tables\Columns\IconStateColumn;

IconStateColumn::make('status')
    ->label('Status')
    ->sortable();
```

###### Other Table Columns

- **IconStateGroupColumn** - Grouped state columns
- **IconStateSplitColumn** - Split-view state management
- **SelectStateColumn** - Dropdown-based state transitions
- **GroupColumn** - Column grouping for complex data

##### 3. Filament Widgets

###### StatsOverviewWidget / HeroWidget
**File:** `Modules/UI/app/Filament/Widgets/StatsOverviewWidget.php`

Dashboard stat displays:
- Customizable layouts
- Real-time data updates
- Responsive design

###### UserCalendarWidget
**File:** `Modules/UI/app/Filament/Widgets/UserCalendarWidget.php`

Event-driven calendar:
- Dynamic form schemas via Actions
- Event CRUD operations
- Integration with scheduling systems

###### DarkModeSwitcherWidget
**File:** `Modules/UI/app/Filament/Widgets/DarkModeSwitcherWidget.php`

Theme toggle:
- Livewire-powered switching
- User preference persistence
- System preference detection

###### Layout Widgets

- **RowWidget** - Row layout helper
- **GroupWidget** - Widget grouping

##### 4. Blocks System (Content Management)

**Location:** `Modules/UI/app/Filament/Blocks/`

**14 Block Types:**
- Hero
- Heading
- Paragraph
- Image
- Video
- Slider
- Contact
- Category
- Navigation
- Post
- Gallery
- And more...

**Features:**
- Extends Filament's Builder Block
- Structured content composition
- Dynamic block discovery via `GetAllBlocksAction`
- Blade rendering per block type

**Usage:**
```php
use Filament\Forms\Components\Builder;
use Modules\UI\Filament\Blocks\HeroBlock;

Builder::make('content')
    ->blocks([
        HeroBlock::make(),
        // ... other blocks
    ]);
```

##### 5. Table Layout System

**Files:**
- `Modules/UI/app/Enums/TableLayoutEnum.php`
- `Modules/UI/app/Contracts/HasTableLayout.php`
- `Modules/UI/app/Traits/TableLayoutTrait.php`

**Features:**
- LIST/GRID layout modes
- Responsive grid configurations
- Session-based persistence
- User-facing layout switchers

**Implementation:**
```php
use Modules\UI\Enums\TableLayoutEnum;
use Modules\UI\Traits\TableLayoutTrait;
use Modules\UI\Contracts\HasTableLayout;

class ListRecords extends BaseListRecords implements HasTableLayout
{
    use TableLayoutTrait;

    protected function getHeaderActions(): array
    {
        return [
            TableLayoutToggleHeaderAction::make(),
        ];
    }

    public function getTableLayout(): TableLayoutEnum
    {
        return $this->getLayout();
    }
}
```

---

<a id="architecture-b82bfe7e81-architecture"></a>

#### Architecture

##### Integration Patterns

**Service Provider:**
```php
class UIServiceProvider extends XotBaseServiceProvider
{
    // Extends Xot base functionality
    // Registers UI components
    // Loads Blade components
}
```

**Panel Provider:**
```php
class UIPanelProvider extends XotBasePanelProvider
{
    // Filament panel customization
    // Widget registration
    // Theme configuration
}
```

##### Dependency Structure

```
UI Module
├── Depends on: Xot (base classes, actions, traits)
├── Depends on: User (for user data actions)
├── Depends on: Tenant (multi-tenancy support)
└── Uses: Spatie packages (QueueableAction, ModelStates, LaravelData)
```

##### Key Traits & Interfaces

**TableLayoutTrait**
- Manages session-based layout persistence
- Provides `getLayout()` and `setLayout()` methods
- Integrates with TableLayoutEnum

**TransTrait**
- Internationalization support
- Translation keys per enum value
- Automatic label resolution

**HasTableLayout** (Interface)
- Standard contract for layout-aware components
- Required methods: `getTableLayout()`, `setTableLayout()`

##### Actions Pattern

**GetAllIconsAction**
- Reflection-based icon extraction
- Factory wrapping
- Safe error handling

**GetAllBlocksAction**
- Dynamic block discovery
- Namespace scanning
- Block registration automation

---

<a id="architecture-b82bfe7e81-integration-guide"></a>

#### Integration Guide

##### Using Custom Form Components

```php
use Modules\UI\Filament\Forms\Components\IconPicker;
use Modules\UI\Filament\Forms\Components\OpeningHoursField;
use Modules\UI\Filament\Forms\Components\LocationSelector;

public static function form(Form $form): Form
{
    return $form
        ->schema([
            IconPicker::make('icon')
                ->label('Icon'),

            OpeningHoursField::make('business_hours')
                ->label('Business Hours'),

            LocationSelector::make('location')
                ->label('Location')
                ->required(),
        ]);
}
```

##### Using Table Columns

```php
use Modules\UI\Filament\Tables\Columns\IconStateColumn;
use Modules\UI\Filament\Tables\Columns\GroupColumn;

public static function table(Table $table): Table
{
    return $table
        ->columns([
            IconStateColumn::make('status')
                ->label('Status'),

            GroupColumn::make('info')
                ->label('Information')
                ->columns([
                    TextColumn::make('name'),
                    TextColumn::make('email'),
                ]),
        ]);
}
```

##### Implementing Table Layout Toggle

```php
use Modules\UI\Traits\TableLayoutTrait;
use Modules\UI\Contracts\HasTableLayout;
use Modules\UI\Enums\TableLayoutEnum;

class ListProducts extends BaseListRecords implements HasTableLayout
{
    use TableLayoutTrait;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
            TableLayoutToggleHeaderAction::make(),
        ];
    }

    public function getTableLayout(): TableLayoutEnum
    {
        return $this->getLayout();
    }
}
```

##### Creating Custom Blocks

```php
use Filament\Forms\Components\Builder\Block;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\RichEditor;

class CustomBlock extends Block
{
    public static function make(): static
    {
        return Block::make('custom')
            ->schema([
                TextInput::make('title')
                    ->required(),

                RichEditor::make('content')
                    ->required(),
            ])
            ->label('Custom Block');
    }
}
```

---

<a id="architecture-b82bfe7e81-code-quality"></a>

#### Code Quality

##### Well-Structured Areas

1. **IconPicker Component**
   - Excellent separation of concerns
   - Reflection-based icon extraction
   - Factory wrapping for extensibility
   - Safe array handling

2. **TableLayoutEnum**
   - Comprehensive enum implementation
   - Multiple query methods
   - Type-safe toggle logic
   - Responsive grid configuration

3. **IconStateColumn**
   - Sophisticated state machine integration
   - Proper type narrowing for PHPStan Level 10
   - Conditional logic for state transitions

4. **Actions Pattern**
   - GetAllIconsAction: Proper reflection usage
   - Error handling
   - File iteration safety

5. **Testing**
   - 13 test files
   - Pest framework
   - Feature and unit test coverage
   - Mock implementations (MockCalendarWidget, MockEventModel)

##### Areas for Improvement

1. **File Cleanup**
   - Remove `.bak` and `.to_geo` backup files
   - Clean up duplicate `Datas/` and `Data/` directories

2. **Component Complexity**
   - OpeningHoursField (>100 lines) - extract to smaller components
   - LocationSelector complexity - consider sub-components

3. **Documentation**
   - Limited inline PHPDoc for complex features
   - Block system needs architecture documentation
   - Widget customization patterns undocumented

4. **Error Handling**
   - Generic Exception catching without specific logging
   - Improve error reporting in actions

##### PHPStan Level 10 Compliance

**Current Status:** ✅ Passing PHPStan Level 10

**Key Type Safety Features:**
- Proper generic type annotations
- Type narrowing in state columns
- Safe array access patterns
- Return type declarations throughout

---

#### Testing Strategy

##### Test Coverage

**Feature Tests:**
- Form component rendering
- Widget functionality
- Block system integration
- Layout switching behavior

**Unit Tests:**
- Enum methods
- Trait functionality
- Action execution
- Data transformation

**Example:**
```php
use Pest\Livewire;

it('can toggle table layout', function () {
    Livewire::test(ListProducts::class)
        ->assertSet('layout', TableLayoutEnum::LIST)
        ->call('toggleLayout')
        ->assertSet('layout', TableLayoutEnum::GRID);
});
```

---

#### Documentation Topics

##### Priority Topics

1. **Table Layout System**
   - Implementation guide
   - Session persistence
   - Responsive configuration

2. **Custom Form Components**
   - IconPicker customization
   - OpeningHoursField data structure
   - LocationSelector integration

3. **Widgets Reference**
   - UserCalendarWidget setup
   - StatsOverviewWidget configuration
   - Custom widget development

4. **Block System**
   - Block registration
   - Custom block creation
   - Blade rendering

5. **Spatie ModelStates Integration**
   - IconStateColumn patterns
   - State transition UI
   - Custom state methods

6. **Icon Management**
   - Icon discovery process
   - Multi-pack support
   - Custom icon sets

---

#### Dependencies

##### Core Dependencies

- **Xot Module** - Base classes, actions, traits
- **User Module** - User data actions
- **Tenant Module** - Multi-tenancy support
- **Filament v4** - Admin panel framework
- **Spatie Packages**:
  - QueueableAction
  - ModelStates
  - LaravelData
- **BladeUI Icons** - Icon management

---

#### Best Practices

##### Form Component Development

```php
// Good: Type-safe, documented, extensible
class MyFormComponent extends Field
{
    /**
     * @param  string  $name
     * @return static
     */
    public static function make(string $name): static
    {
        return parent::make($name)
            ->defaultValue(fn () => collect());
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->dehydrated();
        $this->validateUsing([/* validation rules */]);
    }
}

// Non aggiungere route manualmente
Route::get('/example', [ExampleController::class, 'index']);

// Non creare middleware personalizzati
class CustomMiddleware
{
    public function handle($request, Closure $next)
    {
        // ...
    }
}

// Non hardcodare percorsi delle risorse
<img src="/var/www/html/<nome progetto>/laravel/public/images/avatar.png">

// Non duplicare la registrazione dei componenti
Blade::component('ui::components.icon', 'ui.icon');

// Non creare componenti personalizzati se esiste un equivalente Filament
<x-ui.button>Click me</x-ui.button>
```

##### Widget Development

```php
// Good: Clear data loading, cached results
class MyWidget extends Widget
{
    protected static string $view = 'ui::widgets.my-widget';

    protected function getViewData(): array
    {
        return cache()->remember('my-widget-data', 300, function () {
            return [
                'stats' => $this->calculateStats(),
            ];
        });
    }

    private function calculateStats(): array
    {
        // Calculation logic
        return [];
    }
}
```

---

#### Recommendations

##### Immediate Actions

1. **Documentation**
   - Complete inline PHPDoc for complex components
   - Create usage guides for each form component
   - Document block system architecture

2. **Code Cleanup**
   - Remove backup files (`.bak`, `.to_geo`)
   - Consolidate `Datas/` directories
   - Clean up unused imports

3. **Refactoring**
   - Extract complex components into smaller units
   - Improve error handling in actions
   - Add more specific exception types

##### Long-term Improvements

1. **Testing**
   - Increase coverage to 90%+
   - Add E2E tests for complex workflows
   - Performance testing for large datasets

2. **Performance**
   - Optimize icon discovery
   - Cache block registry
   - Lazy load widget data

3. **Accessibility**
   - ARIA labels for custom components
   - Keyboard navigation improvements
   - Screen reader support

---

#### File Paths Reference

##### Key Files

- Icon Picker: `Modules/UI/app/Filament/Forms/Components/IconPicker.php`
- Table Layout Enum: `Modules/UI/app/Enums/TableLayoutEnum.php`
- Icon State Column: `Modules/UI/app/Filament/Tables/Columns/IconStateColumn.php`
- User Calendar Widget: `Modules/UI/app/Filament/Widgets/UserCalendarWidget.php`
- Get All Icons Action: `Modules/UI/app/Actions/GetAllIconsAction.php`
- Table Layout Trait: `Modules/UI/app/Traits/TableLayoutTrait.php`

##### Configuration

- Module Config: `Modules/UI/module.json`
- Composer: `Modules/UI/composer.json`
- Service Provider: `Modules/UI/app/Providers/UIServiceProvider.php`

---

#### Conclusion

The UI module is a **well-architected, feature-rich Filament customization layer** with strong extensibility. It provides essential UI components used across all modules, following solid design patterns and maintaining PHPStan Level 10 compliance.

**Key Strengths:**
- 🎨 Rich set of reusable components
- 🔧 Excellent Filament v4 integration
- 🧪 Good test coverage
- 📐 Solid architectural patterns
- ✅ PHPStan Level 10 compliant

**Primary Focus Areas:**
- 📚 Complete documentation for all components
- 🧹 Code cleanup and consolidation
- 🔨 Refactor complex components
- 📈 Expand test coverage

---

**Document Version:** 1.0
**Author:** Claude Code Analysis

---

#### Contenuto unito da `architecture.md`

### UI Module - Architecture Guide (2025)

> **Last Updated:** 2025-11-19
> **PHPStan Level:** 10
> **Status:** Shared UI Components & Filament Customizations

#### Table of Contents

1. [Module Overview](#architecture-b82bfe7e81-module-overview)
2. [Key Components](#architecture-b82bfe7e81-key-components)
3. [Architecture](#architecture-b82bfe7e81-architecture)
4. [Integration Guide](#architecture-b82bfe7e81-integration-guide)
5. [Code Quality](#architecture-b82bfe7e81-code-quality)

---

#### Module Overview

##### Primary Purpose

The UI module is a **Filament v4 customization and shared components library** that provides:
- ✨ Specialized form fields and table columns extending Filament's base components
- 🧩 Reusable Filament widgets for dashboards and layouts
- 🎨 Blade view components for frontend integration
- 🌓 Theme management and dark mode support
- 🧱 Block system for structured content management
- 📋 Table layout switching (list/grid views)
- 🎯 Icon management and selection tools

**Core Role:** Central UI abstraction layer serving all other modules' admin panel needs without reimplementing common patterns.

---

#### Key Components

##### 1. Filament Form Components

###### IconPicker
**File:** `Modules/UI/app/Filament/Forms/Components/IconPicker.php`

Interactive icon selector with pack organization:
- Reflection-based icon extraction
- Factory wrapping for BladeUI Icons
- Safe array handling
- Dynamic icon discovery via `GetAllIconsAction`

**Usage:**
```php
use Modules\UI\Filament\Forms\Components\IconPicker;

IconPicker::make('icon')
    ->label('Select Icon')
    ->required();
```

###### OpeningHoursField
**File:** `Modules/UI/app/Filament/Forms/Components/OpeningHoursField.php`

Complex time picker for business hours:
- Morning/afternoon slots per day
- Validation for time ranges
- Structured data output

**Usage:**
```php
use Modules\UI\Filament\Forms\Components\OpeningHoursField;

OpeningHoursField::make('hours')
    ->label('Business Hours');
```

###### Other Form Components

- **InlineDatePicker** - Calendar date selection
- **LocationSelector** - Geolocation field with map integration
- **RadioIcon/RadioImage/RadioBadge** - Rich selection variants
- **AddressField** - Structured address input with validation

##### 2. Filament Table Columns

###### IconStateColumn
**File:** `Modules/UI/app/Filament/Tables/Columns/IconStateColumn.php`

Spatie ModelStates integration:
- State transition modal actions
- Visual state indicators
- Type-safe state management

**Usage:**
```php
use Modules\UI\Filament\Tables\Columns\IconStateColumn;

IconStateColumn::make('status')
    ->label('Status')
    ->sortable();
```

###### Other Table Columns

- **IconStateGroupColumn** - Grouped state columns
- **IconStateSplitColumn** - Split-view state management
- **SelectStateColumn** - Dropdown-based state transitions
- **GroupColumn** - Column grouping for complex data

##### 3. Filament Widgets

###### StatsOverviewWidget / HeroWidget
**File:** `Modules/UI/app/Filament/Widgets/StatsOverviewWidget.php`

Dashboard stat displays:
- Customizable layouts
- Real-time data updates
- Responsive design

###### UserCalendarWidget
**File:** `Modules/UI/app/Filament/Widgets/UserCalendarWidget.php`

Event-driven calendar:
- Dynamic form schemas via Actions
- Event CRUD operations
- Integration with scheduling systems

###### DarkModeSwitcherWidget
**File:** `Modules/UI/app/Filament/Widgets/DarkModeSwitcherWidget.php`

Theme toggle:
- Livewire-powered switching
- User preference persistence
- System preference detection

###### Layout Widgets

- **RowWidget** - Row layout helper
- **GroupWidget** - Widget grouping

##### 4. Blocks System (Content Management)

**Location:** `Modules/UI/app/Filament/Blocks/`

**14 Block Types:**
- Hero
- Heading
- Paragraph
- Image
- Video
- Slider
- Contact
- Category
- Navigation
- Post
- Gallery
- And more...

**Features:**
- Extends Filament's Builder Block
- Structured content composition
- Dynamic block discovery via `GetAllBlocksAction`
- Blade rendering per block type

**Usage:**
```php
use Filament\Forms\Components\Builder;
use Modules\UI\Filament\Blocks\HeroBlock;

Builder::make('content')
    ->blocks([
        HeroBlock::make(),
        // ... other blocks
    ]);
```

##### 5. Table Layout System

**Files:**
- `Modules/UI/app/Enums/TableLayoutEnum.php`
- `Modules/UI/app/Contracts/HasTableLayout.php`
- `Modules/UI/app/Traits/TableLayoutTrait.php`

**Features:**
- LIST/GRID layout modes
- Responsive grid configurations
- Session-based persistence
- User-facing layout switchers

**Implementation:**
```php
use Modules\UI\Enums\TableLayoutEnum;
use Modules\UI\Traits\TableLayoutTrait;
use Modules\UI\Contracts\HasTableLayout;

class ListRecords extends BaseListRecords implements HasTableLayout
{
    use TableLayoutTrait;

    protected function getHeaderActions(): array
    {
        return [
            TableLayoutToggleHeaderAction::make(),
        ];
    }

    public function getTableLayout(): TableLayoutEnum
    {
        return $this->getLayout();
    }
}
```

---

#### Architecture

##### Integration Patterns

**Service Provider:**
```php
class UIServiceProvider extends XotBaseServiceProvider
{
    // Extends Xot base functionality
    // Registers UI components
    // Loads Blade components
}
```

**Panel Provider:**
```php
class UIPanelProvider extends XotBasePanelProvider
{
    // Filament panel customization
    // Widget registration
    // Theme configuration
}
```

##### Dependency Structure

```
UI Module
├── Depends on: Xot (base classes, actions, traits)
├── Depends on: User (for user data actions)
├── Depends on: Tenant (multi-tenancy support)
└── Uses: Spatie packages (QueueableAction, ModelStates, LaravelData)
```

##### Key Traits & Interfaces

**TableLayoutTrait**
- Manages session-based layout persistence
- Provides `getLayout()` and `setLayout()` methods
- Integrates with TableLayoutEnum

**TransTrait**
- Internationalization support
- Translation keys per enum value
- Automatic label resolution

**HasTableLayout** (Interface)
- Standard contract for layout-aware components
- Required methods: `getTableLayout()`, `setTableLayout()`

##### Actions Pattern

**GetAllIconsAction**
- Reflection-based icon extraction
- Factory wrapping
- Safe error handling

**GetAllBlocksAction**
- Dynamic block discovery
- Namespace scanning
- Block registration automation

---

#### Integration Guide

##### Using Custom Form Components

```php
use Modules\UI\Filament\Forms\Components\IconPicker;
use Modules\UI\Filament\Forms\Components\OpeningHoursField;
use Modules\UI\Filament\Forms\Components\LocationSelector;

public static function form(Form $form): Form
{
    return $form
        ->schema([
            IconPicker::make('icon')
                ->label('Icon'),

            OpeningHoursField::make('business_hours')
                ->label('Business Hours'),

            LocationSelector::make('location')
                ->label('Location')
                ->required(),
        ]);
}
```

##### Using Table Columns

```php
use Modules\UI\Filament\Tables\Columns\IconStateColumn;
use Modules\UI\Filament\Tables\Columns\GroupColumn;

public static function table(Table $table): Table
{
    return $table
        ->columns([
            IconStateColumn::make('status')
                ->label('Status'),

            GroupColumn::make('info')
                ->label('Information')
                ->columns([
                    TextColumn::make('name'),
                    TextColumn::make('email'),
                ]),
        ]);
}
```

##### Implementing Table Layout Toggle

```php
use Modules\UI\Traits\TableLayoutTrait;
use Modules\UI\Contracts\HasTableLayout;
use Modules\UI\Enums\TableLayoutEnum;

class ListProducts extends BaseListRecords implements HasTableLayout
{
    use TableLayoutTrait;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
            TableLayoutToggleHeaderAction::make(),
        ];
    }

    public function getTableLayout(): TableLayoutEnum
    {
        return $this->getLayout();
    }
}
```

##### Creating Custom Blocks

```php
use Filament\Forms\Components\Builder\Block;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\RichEditor;

class CustomBlock extends Block
{
    public static function make(): static
    {
        return Block::make('custom')
            ->schema([
                TextInput::make('title')
                    ->required(),

                RichEditor::make('content')
                    ->required(),
            ])
            ->label('Custom Block');
    }
}
```

---

#### Code Quality

##### Well-Structured Areas

1. **IconPicker Component**
   - Excellent separation of concerns
   - Reflection-based icon extraction
   - Factory wrapping for extensibility
   - Safe array handling

2. **TableLayoutEnum**
   - Comprehensive enum implementation
   - Multiple query methods
   - Type-safe toggle logic
   - Responsive grid configuration

3. **IconStateColumn**
   - Sophisticated state machine integration
   - Proper type narrowing for PHPStan Level 10
   - Conditional logic for state transitions

4. **Actions Pattern**
   - GetAllIconsAction: Proper reflection usage
   - Error handling
   - File iteration safety

5. **Testing**
   - 13 test files
   - Pest framework
   - Feature and unit test coverage
   - Mock implementations (MockCalendarWidget, MockEventModel)

##### Areas for Improvement

1. **File Cleanup**
   - Remove `.bak` and `.to_geo` backup files
   - Clean up duplicate `Datas/` and `Data/` directories

2. **Component Complexity**
   - OpeningHoursField (>100 lines) - extract to smaller components
   - LocationSelector complexity - consider sub-components

3. **Documentation**
   - Limited inline PHPDoc for complex features
   - Block system needs architecture documentation
   - Widget customization patterns undocumented

4. **Error Handling**
   - Generic Exception catching without specific logging
   - Improve error reporting in actions

##### PHPStan Level 10 Compliance

**Current Status:** ✅ Passing PHPStan Level 10

**Key Type Safety Features:**
- Proper generic type annotations
- Type narrowing in state columns
- Safe array access patterns
- Return type declarations throughout

---

#### Testing Strategy

##### Test Coverage

**Feature Tests:**
- Form component rendering
- Widget functionality
- Block system integration
- Layout switching behavior

**Unit Tests:**
- Enum methods
- Trait functionality
- Action execution
- Data transformation

**Example:**
```php
use Pest\Livewire;

it('can toggle table layout', function () {
    Livewire::test(ListProducts::class)
        ->assertSet('layout', TableLayoutEnum::LIST)
        ->call('toggleLayout')
        ->assertSet('layout', TableLayoutEnum::GRID);
});
```

---

#### Documentation Topics

##### Priority Topics

1. **Table Layout System**
   - Implementation guide
   - Session persistence
   - Responsive configuration

2. **Custom Form Components**
   - IconPicker customization
   - OpeningHoursField data structure
   - LocationSelector integration

3. **Widgets Reference**
   - UserCalendarWidget setup
   - StatsOverviewWidget configuration
   - Custom widget development

4. **Block System**
   - Block registration
   - Custom block creation
   - Blade rendering

5. **Spatie ModelStates Integration**
   - IconStateColumn patterns
   - State transition UI
   - Custom state methods

6. **Icon Management**
   - Icon discovery process
   - Multi-pack support
   - Custom icon sets

---

#### Dependencies

##### Core Dependencies

- **Xot Module** - Base classes, actions, traits
- **User Module** - User data actions
- **Tenant Module** - Multi-tenancy support
- **Filament v4** - Admin panel framework
- **Spatie Packages**:
  - QueueableAction
  - ModelStates
  - LaravelData
- **BladeUI Icons** - Icon management

---

#### Best Practices

##### Form Component Development

```php
// Good: Type-safe, documented, extensible
class MyFormComponent extends Field
{
    /**
     * @param  string  $name
     * @return static
     */
    public static function make(string $name): static
    {
        return parent::make($name)
            ->defaultValue(fn () => collect());
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->dehydrated();
        $this->validateUsing([/* validation rules */]);
    }
}
```

##### Widget Development

```php
// Good: Clear data loading, cached results
class MyWidget extends Widget
{
    protected static string $view = 'ui::widgets.my-widget';

    protected function getViewData(): array
    {
        return cache()->remember('my-widget-data', 300, function () {
            return [
                'stats' => $this->calculateStats(),
            ];
        });
    }

    private function calculateStats(): array
    {
        // Calculation logic
        return [];
    }
}
```

---

#### Recommendations

##### Immediate Actions

1. **Documentation**
   - Complete inline PHPDoc for complex components
   - Create usage guides for each form component
   - Document block system architecture

2. **Code Cleanup**
   - Remove backup files (`.bak`, `.to_geo`)
   - Consolidate `Datas/` directories
   - Clean up unused imports

3. **Refactoring**
   - Extract complex components into smaller units
   - Improve error handling in actions
   - Add more specific exception types

##### Long-term Improvements

1. **Testing**
   - Increase coverage to 90%+
   - Add E2E tests for complex workflows
   - Performance testing for large datasets

2. **Performance**
   - Optimize icon discovery
   - Cache block registry
   - Lazy load widget data

3. **Accessibility**
   - ARIA labels for custom components
   - Keyboard navigation improvements
   - Screen reader support

---

#### File Paths Reference

##### Key Files

- Icon Picker: `Modules/UI/app/Filament/Forms/Components/IconPicker.php`
- Table Layout Enum: `Modules/UI/app/Enums/TableLayoutEnum.php`
- Icon State Column: `Modules/UI/app/Filament/Tables/Columns/IconStateColumn.php`
- User Calendar Widget: `Modules/UI/app/Filament/Widgets/UserCalendarWidget.php`
- Get All Icons Action: `Modules/UI/app/Actions/GetAllIconsAction.php`
- Table Layout Trait: `Modules/UI/app/Traits/TableLayoutTrait.php`

##### Configuration

- Module Config: `Modules/UI/module.json`
- Composer: `Modules/UI/composer.json`
- Service Provider: `Modules/UI/app/Providers/UIServiceProvider.php`

---

#### Conclusion

The UI module is a **well-architected, feature-rich Filament customization layer** with strong extensibility. It provides essential UI components used across all modules, following solid design patterns and maintaining PHPStan Level 10 compliance.

**Key Strengths:**
- 🎨 Rich set of reusable components
- 🔧 Excellent Filament v4 integration
- 🧪 Good test coverage
- 📐 Solid architectural patterns
- ✅ PHPStan Level 10 compliant

**Primary Focus Areas:**
- 📚 Complete documentation for all components
- 🧹 Code cleanup and consolidation
- 🔨 Refactor complex components
- 📈 Expand test coverage

---

**Document Version:** 1.0
**Generated:** 2025-11-19
**Author:** Claude Code Analysis
### UI Module - Architecture Guide (2025)

> **Last Updated:** 2025-11-19
> **PHPStan Level:** 10
> **Status:** Shared UI Components & Filament Customizations

#### Table of Contents

1. [Module Overview](#architecture-b82bfe7e81-module-overview)
2. [Key Components](#architecture-b82bfe7e81-key-components)
3. [Architecture](#architecture-b82bfe7e81-architecture)
4. [Integration Guide](#architecture-b82bfe7e81-integration-guide)
5. [Code Quality](#architecture-b82bfe7e81-code-quality)

---

#### Module Overview

##### Primary Purpose

The UI module is a **Filament v4 customization and shared components library** that provides:
- ✨ Specialized form fields and table columns extending Filament's base components
- 🧩 Reusable Filament widgets for dashboards and layouts
- 🎨 Blade view components for frontend integration
- 🌓 Theme management and dark mode support
- 🧱 Block system for structured content management
- 📋 Table layout switching (list/grid views)
- 🎯 Icon management and selection tools

**Core Role:** Central UI abstraction layer serving all other modules' admin panel needs without reimplementing common patterns.

---

#### Key Components

##### 1. Filament Form Components

###### IconPicker
**File:** `Modules/UI/app/Filament/Forms/Components/IconPicker.php`

Interactive icon selector with pack organization:
- Reflection-based icon extraction
- Factory wrapping for BladeUI Icons
- Safe array handling
- Dynamic icon discovery via `GetAllIconsAction`

**Usage:**
```php
use Modules\UI\Filament\Forms\Components\IconPicker;

IconPicker::make('icon')
    ->label('Select Icon')
    ->required();
```

###### OpeningHoursField
**File:** `Modules/UI/app/Filament/Forms/Components/OpeningHoursField.php`

Complex time picker for business hours:
- Morning/afternoon slots per day
- Validation for time ranges
- Structured data output

**Usage:**
```php
use Modules\UI\Filament\Forms\Components\OpeningHoursField;

OpeningHoursField::make('hours')
    ->label('Business Hours');
```

###### Other Form Components

- **InlineDatePicker** - Calendar date selection
- **LocationSelector** - Geolocation field with map integration
- **RadioIcon/RadioImage/RadioBadge** - Rich selection variants
- **AddressField** - Structured address input with validation

##### 2. Filament Table Columns

###### IconStateColumn
**File:** `Modules/UI/app/Filament/Tables/Columns/IconStateColumn.php`

Spatie ModelStates integration:
- State transition modal actions
- Visual state indicators
- Type-safe state management

**Usage:**
```php
use Modules\UI\Filament\Tables\Columns\IconStateColumn;

IconStateColumn::make('status')
    ->label('Status')
    ->sortable();
```

###### Other Table Columns

- **IconStateGroupColumn** - Grouped state columns
- **IconStateSplitColumn** - Split-view state management
- **SelectStateColumn** - Dropdown-based state transitions
- **GroupColumn** - Column grouping for complex data

##### 3. Filament Widgets

###### StatsOverviewWidget / HeroWidget
**File:** `Modules/UI/app/Filament/Widgets/StatsOverviewWidget.php`

Dashboard stat displays:
- Customizable layouts
- Real-time data updates
- Responsive design

###### UserCalendarWidget
**File:** `Modules/UI/app/Filament/Widgets/UserCalendarWidget.php`

Event-driven calendar:
- Dynamic form schemas via Actions
- Event CRUD operations
- Integration with scheduling systems

###### DarkModeSwitcherWidget
**File:** `Modules/UI/app/Filament/Widgets/DarkModeSwitcherWidget.php`

Theme toggle:
- Livewire-powered switching
- User preference persistence
- System preference detection

###### Layout Widgets

- **RowWidget** - Row layout helper
- **GroupWidget** - Widget grouping

##### 4. Blocks System (Content Management)

**Location:** `Modules/UI/app/Filament/Blocks/`

**14 Block Types:**
- Hero
- Heading
- Paragraph
- Image
- Video
- Slider
- Contact
- Category
- Navigation
- Post
- Gallery
- And more...

**Features:**
- Extends Filament's Builder Block
- Structured content composition
- Dynamic block discovery via `GetAllBlocksAction`
- Blade rendering per block type

**Usage:**
```php
use Filament\Forms\Components\Builder;
use Modules\UI\Filament\Blocks\HeroBlock;

Builder::make('content')
    ->blocks([
        HeroBlock::make(),
        // ... other blocks
    ]);
```

##### 5. Table Layout System

**Files:**
- `Modules/UI/app/Enums/TableLayoutEnum.php`
- `Modules/UI/app/Contracts/HasTableLayout.php`
- `Modules/UI/app/Traits/TableLayoutTrait.php`

**Features:**
- LIST/GRID layout modes
- Responsive grid configurations
- Session-based persistence
- User-facing layout switchers

**Implementation:**
```php
use Modules\UI\Enums\TableLayoutEnum;
use Modules\UI\Traits\TableLayoutTrait;
use Modules\UI\Contracts\HasTableLayout;

class ListRecords extends BaseListRecords implements HasTableLayout
{
    use TableLayoutTrait;

    protected function getHeaderActions(): array
    {
        return [
            TableLayoutToggleHeaderAction::make(),
        ];
    }

    public function getTableLayout(): TableLayoutEnum
    {
        return $this->getLayout();
    }
}
```

---

#### Architecture

##### Integration Patterns

**Service Provider:**
```php
class UIServiceProvider extends XotBaseServiceProvider
{
    // Extends Xot base functionality
    // Registers UI components
    // Loads Blade components
}
```

**Panel Provider:**
```php
class UIPanelProvider extends XotBasePanelProvider
{
    // Filament panel customization
    // Widget registration
    // Theme configuration
}
```

##### Dependency Structure

```
UI Module
├── Depends on: Xot (base classes, actions, traits)
├── Depends on: User (for user data actions)
├── Depends on: Tenant (multi-tenancy support)
└── Uses: Spatie packages (QueueableAction, ModelStates, LaravelData)
```

##### Key Traits & Interfaces

**TableLayoutTrait**
- Manages session-based layout persistence
- Provides `getLayout()` and `setLayout()` methods
- Integrates with TableLayoutEnum

**TransTrait**
- Internationalization support
- Translation keys per enum value
- Automatic label resolution

**HasTableLayout** (Interface)
- Standard contract for layout-aware components
- Required methods: `getTableLayout()`, `setTableLayout()`

##### Actions Pattern

**GetAllIconsAction**
- Reflection-based icon extraction
- Factory wrapping
- Safe error handling

**GetAllBlocksAction**
- Dynamic block discovery
- Namespace scanning
- Block registration automation

---

#### Integration Guide

##### Using Custom Form Components

```php
use Modules\UI\Filament\Forms\Components\IconPicker;
use Modules\UI\Filament\Forms\Components\OpeningHoursField;
use Modules\UI\Filament\Forms\Components\LocationSelector;

public static function form(Form $form): Form
{
    return $form
        ->schema([
            IconPicker::make('icon')
                ->label('Icon'),

            OpeningHoursField::make('business_hours')
                ->label('Business Hours'),

            LocationSelector::make('location')
                ->label('Location')
                ->required(),
        ]);
}
```

##### Using Table Columns

```php
use Modules\UI\Filament\Tables\Columns\IconStateColumn;
use Modules\UI\Filament\Tables\Columns\GroupColumn;

public static function table(Table $table): Table
{
    return $table
        ->columns([
            IconStateColumn::make('status')
                ->label('Status'),

            GroupColumn::make('info')
                ->label('Information')
                ->columns([
                    TextColumn::make('name'),
                    TextColumn::make('email'),
                ]),
        ]);
}
```

##### Implementing Table Layout Toggle

```php
use Modules\UI\Traits\TableLayoutTrait;
use Modules\UI\Contracts\HasTableLayout;
use Modules\UI\Enums\TableLayoutEnum;

class ListProducts extends BaseListRecords implements HasTableLayout
{
    use TableLayoutTrait;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
            TableLayoutToggleHeaderAction::make(),
        ];
    }

    public function getTableLayout(): TableLayoutEnum
    {
        return $this->getLayout();
    }
}
```

##### Creating Custom Blocks

```php
use Filament\Forms\Components\Builder\Block;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\RichEditor;

class CustomBlock extends Block
{
    public static function make(): static
    {
        return Block::make('custom')
            ->schema([
                TextInput::make('title')
                    ->required(),

                RichEditor::make('content')
                    ->required(),
            ])
            ->label('Custom Block');
    }
}
```

---

#### Code Quality

##### Well-Structured Areas

1. **IconPicker Component**
   - Excellent separation of concerns
   - Reflection-based icon extraction
   - Factory wrapping for extensibility
   - Safe array handling

2. **TableLayoutEnum**
   - Comprehensive enum implementation
   - Multiple query methods
   - Type-safe toggle logic
   - Responsive grid configuration

3. **IconStateColumn**
   - Sophisticated state machine integration
   - Proper type narrowing for PHPStan Level 10
   - Conditional logic for state transitions

4. **Actions Pattern**
   - GetAllIconsAction: Proper reflection usage
   - Error handling
   - File iteration safety

5. **Testing**
   - 13 test files
   - Pest framework
   - Feature and unit test coverage
   - Mock implementations (MockCalendarWidget, MockEventModel)

##### Areas for Improvement

1. **File Cleanup**
   - Remove `.bak` and `.to_geo` backup files
   - Clean up duplicate `Datas/` and `Data/` directories

2. **Component Complexity**
   - OpeningHoursField (>100 lines) - extract to smaller components
   - LocationSelector complexity - consider sub-components

3. **Documentation**
   - Limited inline PHPDoc for complex features
   - Block system needs architecture documentation
   - Widget customization patterns undocumented

4. **Error Handling**
   - Generic Exception catching without specific logging
   - Improve error reporting in actions

##### PHPStan Level 10 Compliance

**Current Status:** ✅ Passing PHPStan Level 10

**Key Type Safety Features:**
- Proper generic type annotations
- Type narrowing in state columns
- Safe array access patterns
- Return type declarations throughout

---

#### Testing Strategy

##### Test Coverage

**Feature Tests:**
- Form component rendering
- Widget functionality
- Block system integration
- Layout switching behavior

**Unit Tests:**
- Enum methods
- Trait functionality
- Action execution
- Data transformation

**Example:**
```php
use Pest\Livewire;

it('can toggle table layout', function () {
    Livewire::test(ListProducts::class)
        ->assertSet('layout', TableLayoutEnum::LIST)
        ->call('toggleLayout')
        ->assertSet('layout', TableLayoutEnum::GRID);
});
```

---

#### Documentation Topics

##### Priority Topics

1. **Table Layout System**
   - Implementation guide
   - Session persistence
   - Responsive configuration

2. **Custom Form Components**
   - IconPicker customization
   - OpeningHoursField data structure
   - LocationSelector integration

3. **Widgets Reference**
   - UserCalendarWidget setup
   - StatsOverviewWidget configuration
   - Custom widget development

4. **Block System**
   - Block registration
   - Custom block creation
   - Blade rendering

5. **Spatie ModelStates Integration**
   - IconStateColumn patterns
   - State transition UI
   - Custom state methods

6. **Icon Management**
   - Icon discovery process
   - Multi-pack support
   - Custom icon sets

---

#### Dependencies

##### Core Dependencies

- **Xot Module** - Base classes, actions, traits
- **User Module** - User data actions
- **Tenant Module** - Multi-tenancy support
- **Filament v4** - Admin panel framework
- **Spatie Packages**:
  - QueueableAction
  - ModelStates
  - LaravelData
- **BladeUI Icons** - Icon management

---

#### Best Practices

##### Form Component Development

```php
// Good: Type-safe, documented, extensible
class MyFormComponent extends Field
{
    /**
     * @param  string  $name
     * @return static
     */
    public static function make(string $name): static
    {
        return parent::make($name)
            ->defaultValue(fn () => collect());
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->dehydrated();
        $this->validateUsing([/* validation rules */]);
    }
}
```

##### Widget Development

```php
// Good: Clear data loading, cached results
class MyWidget extends Widget
{
    protected static string $view = 'ui::widgets.my-widget';

    protected function getViewData(): array
    {
        return cache()->remember('my-widget-data', 300, function () {
            return [
                'stats' => $this->calculateStats(),
            ];
        });
    }

    private function calculateStats(): array
    {
        // Calculation logic
        return [];
    }
}
```

---

#### Recommendations

##### Immediate Actions

1. **Documentation**
   - Complete inline PHPDoc for complex components
   - Create usage guides for each form component
   - Document block system architecture

2. **Code Cleanup**
   - Remove backup files (`.bak`, `.to_geo`)
   - Consolidate `Datas/` directories
   - Clean up unused imports

3. **Refactoring**
   - Extract complex components into smaller units
   - Improve error handling in actions
   - Add more specific exception types

##### Long-term Improvements

1. **Testing**
   - Increase coverage to 90%+
   - Add E2E tests for complex workflows
   - Performance testing for large datasets

2. **Performance**
   - Optimize icon discovery
   - Cache block registry
   - Lazy load widget data

3. **Accessibility**
   - ARIA labels for custom components
   - Keyboard navigation improvements
   - Screen reader support

---

#### File Paths Reference

##### Key Files

- Icon Picker: `Modules/UI/app/Filament/Forms/Components/IconPicker.php`
- Table Layout Enum: `Modules/UI/app/Enums/TableLayoutEnum.php`
- Icon State Column: `Modules/UI/app/Filament/Tables/Columns/IconStateColumn.php`
- User Calendar Widget: `Modules/UI/app/Filament/Widgets/UserCalendarWidget.php`
- Get All Icons Action: `Modules/UI/app/Actions/GetAllIconsAction.php`
- Table Layout Trait: `Modules/UI/app/Traits/TableLayoutTrait.php`

##### Configuration

- Module Config: `Modules/UI/module.json`
- Composer: `Modules/UI/composer.json`
- Service Provider: `Modules/UI/app/Providers/UIServiceProvider.php`

---

#### Conclusion

The UI module is a **well-architected, feature-rich Filament customization layer** with strong extensibility. It provides essential UI components used across all modules, following solid design patterns and maintaining PHPStan Level 10 compliance.

**Key Strengths:**
- 🎨 Rich set of reusable components
- 🔧 Excellent Filament v4 integration
- 🧪 Good test coverage
- 📐 Solid architectural patterns
- ✅ PHPStan Level 10 compliant

**Primary Focus Areas:**
- 📚 Complete documentation for all components
- 🧹 Code cleanup and consolidation
- 🔨 Refactor complex components
- 📈 Expand test coverage

---

**Document Version:** 1.0
**Generated:** 2025-11-19
**Author:** Claude Code Analysis

---

#### Contenuto unito da `architecture.md`

See canonical documentation: ../../../Themes/docs/shared-components/architecture-2.md


<a id="architecture-patterns-dced09e0b9"></a>

## Architecture Patterns — UI Module

Fonte `architecture-patterns.md` · stato approved

> **Component Library & Design System.** Reusable Blade components, design tokens, and frontend patterns for consistent UI across Laraxot applications.

#### Overview

The UI module provides:
- **Blade Components** (5+ core components)
- **Design System** (Bootstrap Italia / Design Comuni integration)
- **Datas/DTOs** (Type-safe configuration objects)
- **Contracts** (Interface definitions for theming)
- **Services** (Component rendering and theming)
- **Livewire Integration** (Dynamic component updates)
- **Icons & Branding** (SVG icons, brand assets)

#### Architettura Principale

##### 1. Component Architecture

**Base Component Pattern** — All UI components extend a base class:
```php
namespace Modules\UI\App\View\Components;

abstract class BaseComponent extends Component
{
    // Lifecycle hooks
    public function render(): string | View
    
    // Data preparation
    protected function prepareData(): array
    
    // State management
    public function getState(): array
}
```

**Component Categories**:

###### Core Blade Components (5 models reference)
- **Alert Component** (`<x-ui::alert />`)
  - Configurable severity (info, warning, danger, success)
  - Icon support, dismissible option
  - Theme-aware styling
  
- **Button Component** (`<x-ui::button />`)
  - Variants (primary, secondary, outline, ghost)
  - Sizes (sm, md, lg)
  - Icon integration
  - Loading states
  
- **Badge Component** (`<x-ui::badge />`)
  - Color variants
  - Icon badges
  - Dismissible option
  
- **Card Component** (`<x-ui::card />`)
  - Header/footer slots
  - Hover effects
  - Image integration
  
- **Modal Component** (`<x-ui::modal />`)
  - Responsive sizing
  - Header/footer/body slots
  - Action buttons

###### Advanced Components
- **Table Component** — Sortable, filterable tables
- **Form Components** — Input, select, checkbox, radio wrappers
- **Navigation** — Breadcrumbs, tabs, sidebars
- **Media** — Image gallery, lightbox, video player
- **Notification** — Toast, alerts, popovers
- **DataDisplay** — Lists, grids, timelines
- **Charts** — Chart.js integration components
- **Disabled Components** (documented in `disabled-components.md`)

##### 2. Data Transfer Objects (DTOs)

**Component Configuration Datas**:
```php
namespace Modules\UI\App\Data;

// Alert configuration
class AlertData extends Data
{
    public function __construct(
        public string $type,           // info, warning, danger, success
        public string $title,
        public string $message,
        public ?bool $dismissible = true,
        public ?string $icon = null,
    ) {}
}

// Button configuration
class ButtonData extends Data
{
    public function __construct(
        public string $label,
        public string $variant = 'primary',     // primary, secondary, outline, ghost
        public ?string $href = null,
        public string $size = 'md',             // sm, md, lg
        public ?string $icon = null,
        public bool $loading = false,
        public bool $disabled = false,
    ) {}
}

// Card configuration
class CardData extends Data
{
    public function __construct(
        public string $title,
        public ?string $subtitle = null,
        public ?string $imageUrl = null,
        public array $actions = [],
        public bool $hoverable = false,
    ) {}
}
```

**Theme Configuration**:
```php
class ThemeData extends Data
{
    public function __construct(
        public string $name,            // 'bootstrap', 'tailwind', 'design-comuni'
        public array $colors,           // Color palette
        public array $typography,       // Font config
        public array $spacing,          // Spacing scale
        public array $breakpoints,      // Responsive breakpoints
    ) {}
}
```

##### 3. Filament Integration

**UI Module Resources**:
- Minimal Filament resources (1 primary)
- Mostly used as dependency by other modules
- Configuration management via service provider

##### 4. Contracts & Interfaces

**Component Contract**:
```php
namespace Modules\UI\App\Contracts;

interface Component
{
    public function render(): string | View;
    public function getData(): array;
}
```

**Theme Provider Contract**:
```php
interface ThemeProvider
{
    public function getTheme(): ThemeData;
    public function apply(ThemeData $theme): void;
}
```

**Component Factory Contract**:
```php
interface ComponentFactory
{
    public function create(string $name, array $config): Component;
}
```

##### 5. Services Layer

**ComponentRenderingService**:
```php
class ComponentRenderingService
{
    // Render component with data
    public function render(string $componentName, array $data): string
    
    // Register custom component
    public function register(string $name, string $class): void
    
    // Get available components
    public function getAvailable(): Collection
}
```

**ThemeService**:
```php
class ThemeService
{
    // Get current theme
    public function current(): ThemeData
    
    // Switch theme
    public function switch(string $themeName): void
    
    // Get color from palette
    public function color(string $name): string
}
```

**IconService**:
```php
class IconService
{
    // Get icon SVG
    public function get(string $name): string
    
    // List available icons
    public function list(): array
    
    // Register custom icon
    public function register(string $name, string $svgPath): void
}
```

##### 6. Design System Integration

**Bootstrap Italia Integration**:
```
UI Module
├── resources/
│   ├── css/
│   │   ├── bootstrap-italia.css
│   │   ├── theme-overrides.css
│   │   └── components.css
│   ├── js/
│   │   ├── bootstrap-italia.js
│   │   └── components.js
│   └── views/
│       └── components/           (5+ components)
├── app/
│   ├── Data/                     (Component configuration)
│   ├── Services/                 (Rendering, theming)
│   └── Contracts/                (Interfaces)
```

**Design Comuni Compliance**:
- Color palette alignment with Design Comuni
- Responsive grid system
- Typography hierarchy
- Spacing/sizing scales consistent with guidelines

##### 7. Enums for Component Configuration

**Component Types**:
```php
enum ComponentType: string
{
    case Alert = 'alert';
    case Button = 'button';
    case Badge = 'badge';
    case Card = 'card';
    case Modal = 'modal';
    case Form = 'form';
    case Table = 'table';
}
```

**Color/Variant Enums**:
```php
enum ButtonVariant: string
{
    case Primary = 'primary';
    case Secondary = 'secondary';
    case Outline = 'outline';
    case Ghost = 'ghost';
}

enum AlertType: string
{
    case Info = 'info';
    case Warning = 'warning';
    case Danger = 'danger';
    case Success = 'success';
}
```

##### 8. Livewire Component Integration

**Livewire Components** (where needed):
```php
class DynamicSelectComponent extends Component
{
    #[Reactive]
    public string $searchQuery = '';
    
    public Collection $options;
    
    #[Computed]
    public function filteredOptions(): Collection
    {
        return $this->options->filter(fn($o) => 
            str_contains(strtolower($o->label), strtolower($this->searchQuery))
        );
    }
    
    public function render(): View
    {
        return view('ui::components.dynamic-select');
    }
}
```

##### 9. Icons & Branding

**Icon Management**:
```
resources/
├── icons/
│   ├── solid/              (SVG files)
│   ├── outline/            (SVG files)
│   └── brands/             (Brand icons)
├── images/
│   ├── logos/
│   └── illustrations/
└── fonts/
    └── custom-icons/       (Icon fonts, if needed)
```

##### 10. Disabled Components Documentation

**[disabled-components.md](interfaccia.md#disabled-components-220b7f6ccd)** documents:
- Components no longer in use
- Reason for deprecation
- Migration path for users
- Replacement components
- Timeline for removal

#### Component Relationships

```
BaseComponent (abstract)
├── AlertComponent
├── ButtonComponent
├── BadgeComponent
├── CardComponent
├── ModalComponent
├── FormComponent
│   ├── InputComponent
│   ├── SelectComponent
│   └── CheckboxComponent
├── TableComponent
└── ... (advanced components)

ThemeService ↔ ComponentRenderingService
    ↓
ThemeProvider (interface)
    ├── BootstrapItaliaProvider
    ├── DesignComuniProvider
    └── CustomProvider

IconService
    ├── FontAwesome icons
    ├── Bootstrap icons
    └── Custom icons
```

#### Best Practices

##### 1. Component Design
- **Single Responsibility** — Each component does one thing well
- **Composition** — Use slots for content, avoid complex nesting
- **Accessibility** — ARIA labels, keyboard navigation, color contrast
- **Responsive** — Mobile-first design, test on all breakpoints

##### 2. Component Usage
```blade
<!-- Basic usage -->
<x-ui::alert type="info" title="Information" message="This is an alert" />

<!-- With slots -->
<x-ui::card title="Card Title">
    <x-slot name="body">
        Card content here
    </x-slot>
    <x-slot name="footer">
        <x-ui::button label="Close" />
    </x-slot>
</x-ui::card>
```

##### 3. Theme Implementation
- Use `ThemeService` for dynamic colors
- CSS variables for theming (not inline styles)
- Support dark mode via theme variants
- Document color palette in wiki

##### 4. Styling Approach
- **CSS-first** for performance
- Minimal JavaScript (Livewire only when necessary)
- Utility classes over custom CSS (Bootstrap/Tailwind)
- BEM naming for custom styles

##### 5. Icon Usage
- Use SVG icons (scalable, customizable)
- Register icons via `IconService`
- Provide fallback text for all icons
- Document icon naming conventions

#### Development Workflow

##### Adding New Component
1. Create component class extending `BaseComponent`
2. Create Blade view in `resources/views/components/`
3. Create corresponding `Data` class
4. Add to `ComponentFactory`
5. Document with examples
6. Test accessibility
7. Update `disabled-components.md` if replacing old component

##### Updating Theme
1. Update `ThemeData` and related Datas
2. Update CSS/SCSS in `resources/css/`
3. Test across all components
4. Document changes in CHANGELOG
5. Update wiki/architecture docs

#### Backlinks & References

- **Root README**: [UI Module](../../README.md)
- **Framework Base**: [Xot Architecture Patterns](../../../../Xot/docs/architecture-patterns.md)
- **Disabled Components**: [disabled-components.md](interfaccia.md#disabled-components-220b7f6ccd)
- **Architecture Overview**: [architecture-2.md](../../architecture-2.md)
- **Index**: [index-2.md](../../index-2.md)

- **Architecture Overview**: [architecture.md](#architecture-b82bfe7e81)
- **Index**: [index.md](../../index.md)
- **Design System**: [design-comuni-implementation-2.md](../../design-comuni-implementation-2.md)
- **Icon Integration**: [brands-icons-integration-2.md](../../brands-icons-integration-2.md)

---

**Document Type**: Architecture Reference  
**Module**: UI  
**Last Updated**: 2026-06-18  
**Maintainers**: Development Team  
**Status**: Approved


<a id="geo-dependency-violation-interactive-map-ac890b89d0"></a>

## Rimosso InteractiveMap — violava regola "UI non importa Geo"

Fonte `geo-dependency-violation-interactive-map.md`

#### Problema

`Modules/UI/app/Livewire/Components/Map/InteractiveMap.php` importava 5 classi di `Modules\Geo\Actions\{Map,Geocoding}\*` che **non esistevano** (`class.notFound` in PHPStan), e violava comunque la regola architetturale non negoziabile: `Modules/UI` non deve dipendere da `Modules/Geo` (la direzione corretta è Geo → UI).

#### Analisi prima di intervenire

- Nessun file nel monorepo referenzia `InteractiveMap` (né tag Livewire, né route/page, né altro componente): `grep -rln "InteractiveMap" Modules` non trova nulla fuori dal componente stesso.
- Le 5 Action Geo richieste (`GetMapMarkersAction`, `GetMapStatsAction`, `ExportMapDataAction`, `GeocodeAddressAction`, `GetGeocodingSuggestionsAction`) non esistono in `Modules/Geo/app/Actions/` — non è un import rotto da refactor, è una feature mai completata.

#### Decisione

Componente completamente inutilizzato + dipendenze mai implementate + violazione di dipendenza = non ha senso costruire 5 Action speculative per una feature che nessuno chiama (YAGNI/ponytail). Archiviato forward-only, non cancellato:
- `Modules/UI/app/Livewire/Components/Map/` → `Modules/UI/docs/archive/Livewire/Map.old/`
- `Modules/UI/resources/views/livewire/components/map/interactive-map.blade.php{,.old}` → `Modules/UI/docs/archive/views/livewire/components/map/`
#### Se in futuro serve una mappa interattiva
Costruirla **dentro `Modules/Geo`** (dominio corretto), con le Action reali (`Spatie\QueueableAction`, `execute()`), e semmai esporre un Blade component/Livewire consumabile da `UI` o dai temi — mai il contrario.
Componente inutilizzato + dipendenze Geo + violazione di direzione = **cancellare**, non archiviare in `docs/archive/` e non inventare Action Geo in UI.

2026-08-18: `InteractiveMap.php`, `.old` e Blade non sono più sotto `app/` / `resources/views`. `git grep Modules\\Geo -- app` è vuoto.

Se in futuro serve una mappa: **dentro `Modules/Geo`**, con Action reali (`Spatie\QueueableAction`, `execute()`), eventualmente consumate da un tema. Mai il contrario.

Canon: [geo-boundary.md](../../geo-boundary.md).


<a id="overview-extended-1e3589b3ea"></a>

## 🎨 **UI Module** - Sistema Avanzato Componenti Interfaccia

Fonte `overview-extended.md`

Testo uguale o quasi a [Documentation](documentazione-e-agenti.md#readme-variante-del-modulo-ded11826a9). Originale: `git cat-file -p 03a34615c0dfd09f04f9d4019f65d10d3f6aade6`.


<a id="patterns-25969847e2"></a>

## UI — Decisioni Architetturali e Patterns

Fonte `patterns.md` · stato approved

> **Scopo**: Raccogliere decisioni architetturali, workflow core, e anti-pattern da evitare nel modulo UI.

#### 🎯 Decisioni Architetturali Fondamentali

##### 1. Blade Components con Prefisso x-ui::ui.

**Decisione**: Tutti i Blade components devono usare il prefisso `x-ui::ui.` per distinguerli da componenti Filament e package third-party.

**Motivo**:
- Evita collisioni di naming con Filament native components
- Rende evidente l'origine del componente (UI module)
- Facilita namespace organization e discovery

**Implementazione**:

```blade
<!-- ✅ CORRETTO: Prefisso x-ui::ui. -->
<x-ui::ui.button :label="'Submit'" color="primary" />
<x-ui::ui.card>
  <x-slot name="header">Titolo</x-slot>
  Contenuto...
</x-ui::ui.card>

<!-- ❌ SBAGLIATO: Nessun prefisso (collisione) -->
<x-button label="Submit" />
```

**Validazione**:
- Grep per `<x-` (non `<x-ui::ui.`) nel codebase
- Verificare registrazione in `ServiceProvider`
- Screenshot UI per visual confirmation

##### 2. Filament Integration: No Hardcoded Labels

**Decisione**: Tutti i labels di navigazione, form, e UI vengono caricati da translation files, mai hardcoded in classi.

**Motivo**:
- Consente multilingua automatico (IT/EN)
- Centralizza labels (single source of truth)
- Facilita refactoring globale

**Implementazione**:

```php
// ✅ CORRETTO: Labels da translation
namespace Modules\UI\Filament\Widgets;

class StatsOverviewWidget extends Widget {
    protected static ?string $heading = null; // Loads from lang file
    // lang/it/widgets.php:
    // 'stats_overview' => ['heading' => 'Panoramica Statistiche']
}

// ❌ SBAGLIATO: Hardcoded
class StatsOverviewWidget extends Widget {
    protected static ?string $heading = 'Panoramica Statistiche';
}
```

**Validazione**:
- Verifica file traduzione IT/EN completezza
- Test UI switching language (hard refresh browser)
- PHPStan compliance

##### 3. TableLayoutEnum per Type-Safe Layout Toggle

**Decisione**: Utilizzo di Enum per state management del layout (LIST vs GRID) invece di string magic values.

**Motivo**:
- Type safety a compile-time
- Autocomplete IDE
- Evita typo-related bugs

**Implementazione**:

```php
// ✅ CORRETTO: Enum type-safe
use Modules\UI\Enums\TableLayoutEnum;

class ToggleTableLayoutAction extends Action {
    public function execute(TableLayoutEnum $layout): void {
        if ($layout === TableLayoutEnum::LIST) {
            // Render as list
        } else if ($layout === TableLayoutEnum::GRID) {
            // Render as grid
        }
    }
}

// ❌ SBAGLIATO: String magic values
public function execute(string $layout): void {
    if ($layout === 'list') { } // Prone to typos
}
```

**Validazione**:
- PHPStan verifica type hints
- Test enum switching behavior
- Screenshot sia LIST che GRID layout

##### 4. Asset Management: Tailwind Compilation Required

**Decisione**: Tutti gli stili CSS compilati via Tailwind, no inline styles in Blade templates.

**Motivo**:
- Ottimizzazione file size (tree-shaking)
- Consistency across UI
- Separazione concerns (style vs markup)

**Implementazione**:

```blade
<!-- ✅ CORRETTO: Tailwind utilities -->
<div class="bg-blue-600 p-4 rounded-lg shadow-md text-white">
  <p class="text-lg font-semibold">Titolo</p>
</div>

<!-- ❌ SBAGLIATO: Inline styles -->
<div style="background-color: #2563eb; padding: 16px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); color: white;">
  <p style="font-size: 18px; font-weight: 600;">Titolo</p>
</div>
```

**Validazione**:
- Audit resources/css/ per custom rules
- Verifica npm run build prima di deploy
- Lighthouse performance score

##### 5. Custom Form Fields: Filament Integration Pattern

**Decisione**: Custom form field components (AddressField, FileUpload, etc.) estendono Filament\Forms\Components\Field e registrati via plugin auto-discovery.

**Motivo**:
- Reusability across Filament resources
- Coesistenza con native Filament fields
- Lazy loading via module service provider

**Implementazione**:

```php
// ✅ CORRETTO: Estensione Filament field
namespace Modules\UI\Filament\Fields;

use Filament\Forms\Components\Field;

class AddressField extends Field {
    protected string $view = 'ui::filament.fields.address';
    
    public function getDefaultName(): ?string {
        return 'address_field';
    }
}

// Registration via UIServiceProvider
class UIServiceProvider extends ServiceProvider {
    public function boot() {
        Form::macro('addressField', function() {
            return AddressField::make('address');
        });
    }
}

// ❌ SBAGLIATO: Custom class senza ereditarietà
class AddressField {
    // Non compatible con Filament form schema
}
```

**Validazione**:
- Testa campo in Filament resource form
- Verificare validation integration
- PHPStan Level 10 compliance

---

#### 🔄 Workflow Core Patterns

##### Component Registration Workflow

1. **Crea Blade component** in `resources/views/components/`
2. **Registra** in `ServiceProvider` (auto-discover via namespace)
3. **Documenta** parametri con PHPDoc
4. **Testa** in isolation (Pest test o feature test)
5. **Aggiungi** file traduzione se labels hardcoded
6. **Deploy** con Tailwind build

##### Filament Widget Integration Workflow

1. **Estendi** `Filament\Widgets\Widget` o `Filament\Widgets\ChartWidget`
2. **Implementa** `getDefaultName()` per auto-naming
3. **Usa translation** per labels (no hardcode)
4. **Registra** nel admin panel config
5. **Test** rendering con Pest
6. **Performance audit** per heavy rendering (ChartJS, etc.)

##### Styling Cascade Pattern

1. **Base styles** in `resources/css/components/`
2. **Tailwind utilities** in templates (90% coverage)
3. **Custom CSS** only per complex animations/effects
4. **Responsive breakpoints** via Tailwind classes (`md:`, `lg:`, etc.)
5. **Theme overrides** in `themes/` folder

---

#### ❌ Anti-Patterns: Cosa NON Fare

##### 1. Hardcoded Navigation/Form Labels

```php
// ❌ SBAGLIATO
class CalendarWidget extends Widget {
    protected static ?string $heading = 'Calendar';
    protected static ?string $navigationLabel = 'Events';
}

// ✅ CORRETTO: Leggi da translation
class CalendarWidget extends Widget {
    protected static ?string $heading = null;
    // lang/it/widgets.php:
    // 'calendar' => ['heading' => 'Calendario', ...]
}
```

**Motivo**: Hardcoding impedisce multilingua; translation system consente IT/EN switching.

##### 2. Inline Styles in Blade Templates

```blade
<!-- ❌ SBAGLIATO -->
<div style="color: red; font-size: 16px; margin: 8px;">
  Errore
</div>

<!-- ✅ CORRETTO -->
<div class="text-red-600 text-base m-2">
  Errore
</div>
```

**Motivo**: Inline styles non compilati, non tree-shaked, non responsive.

##### 3. String Magic Values Instead of Enums

```php
// ❌ SBAGLIATO
if ($request->layout === 'list') { }

// ✅ CORRETTO
if ($request->layout === TableLayoutEnum::LIST) { }
```

**Motivo**: Enums eliminano typo risk, aggiungono IDE autocomplete.

##### 4. Duplicating Filament Native Components

```php
// ❌ SBAGLIATO: Reimplementa TextInput
class CustomTextInput extends Component {
    // Duplicate logica Filament
}

// ✅ CORRETTO: Estendi oppure usa composition
class SpecializedTextInput extends \Filament\Forms\Components\TextInput {
    // Override solo comportamento specifico
}
```

**Motivo**: Duplicazione causa maintenance burden; inheritance/composition è preferito.

##### 5. Mixing Concerns: Component Logic in Views

```blade
<!-- ❌ SBAGLIATO: Logica nel template -->
<div>
  @foreach ($users as $user)
    @if ($user->role === 'admin')
      <span>{{ strtoupper($user->name) }}</span>
    @endif
  @endforeach
</div>

<!-- ✅ CORRETTO: Logica in PHP class -->
<!-- Controller/Service prepara $adminUsers -->
<div>
  @foreach ($adminUsers as $user)
    <span>{{ $user->name }}</span>
  @endforeach
</div>
```

**Motivo**: Separation of concerns; testablità; reusability.

##### 6. ChartJS Without Data Label Plugin

```php
// ❌ SBAGLIATO: Chart senza labels
ChartWidget::make([
    'datasets' => [
        [
            'label' => 'Revenue',
            'data' => [100, 200, 150],
        ],
    ],
]);

// ✅ CORRETTO: Con data labels per clarity
ChartWidget::make([
    'options' => [
        'plugins' => [
            'datalabels' => [
                'display' => true,
                'color' => '#000',
            ],
        ],
    ],
]);
```

**Motivo**: Data labels migliorano chart readability; accessibilità.

---

#### ✅ Checklist Implementazione

Quando aggiungi feature nuova a UI:

- [ ] Component segue naming convention x-ui::ui.*
- [ ] File traduzione `lang/it/` + `lang/en/` creati
- [ ] Navigation labels da translation (no hardcode)
- [ ] Nessun inline style; solo Tailwind utilities
- [ ] Enum usato per state/type management (se applicabile)
- [ ] PHPStan Level 10 passa
- [ ] Pest test aggiunto (feature test minimo)
- [ ] README.md aggiornato per nuova feature
- [ ] Nessuna circular dependency su components
- [ ] Tailwind build tested locally (`npm run build`)

---

#### 📖 Riferimenti Correlati

- [README](../../README.md) — Overview modulo
- [INDEX](../../INDEX.md) — Documentazione index completo

- [INDEX](../../index.md) — Documentazione index completo

- [INDEX](../../index.md) — Documentazione index completo

- [TROUBLESHOOTING](errori-risolti.md#troubleshooting-9f50835d85) — Errori comuni e soluzioni
- [architecture/component-registration](../reference/raccolta-interfaccia.md#component-registration-1cce033f7f) — Registrazione dettagliata
- [standards/ui-standards](../../standards/ui-standards.md) — UI component standards


<a id="project-structure-5e1a1756ac"></a>

## Project Structure — Module **UI**

Fonte `project-structure.md`

#### Directory Structure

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
│   │   ├── index-2.md
│   │   └── *.md
│   ├── memories/                 # Memorie progettuali
│   │   ├── index-2.md
│   │   └── *.md
│   ├── decisions/                # Architecture decision records
│   └── troubleshooting/          # Bug fixes, error resolutions
├── ON-DEMAND-PATTERN.md          # 🌟 QUESTO FILE — Pattern on-demand
├── qmd-setup-3.md                  # Configurazione QMD
├── PERFORMANCE-OPTIMIZATION.md    # Metriche e best practice
├── architecture.md                # (opzionale) Architettura modulo

├── architecture-2.md               # (opzionale) Architettura modulo

│   │   ├── 00-index.md          # Indice regole
│   │   ├── 00-TRIGGER_MAP.md    # Trigger map (link a globale)
│   │   └── *.md                 # Regole specifiche modulo
│   ├── skills/                   # Skill progettuali
│   │   ├── index.md
│   │   └── *.md
│   ├── commands/                 # Comandi progettuali
│   │   ├── index.md
│   │   └── *.md
│   ├── memories/                 # Memorie progettuali
│   │   ├── index.md
│   │   └── *.md
│   ├── decisions/                # Architecture decision records
│   └── troubleshooting/          # Bug fixes, error resolutions
├── on-demand-pattern.md          # 🌟 QUESTO FILE — Pattern on-demand
├── qmd-setup.md                  # Configurazione QMD
├── performance-optimization.md    # Metriche e best practice
├── architecture.md                # (opzionale) Architettura modulo

├── architecture.md               # (opzionale) Architettura modulo
└── README.md                     # (opzionale) Overview modulo
\`\`\`

#### File Chiave

| File | Purpose |
|------|---------|
| `wiki/index.md` | Catalogo di tutto il sapere del modulo |
| `wiki/log.md` | Storico attività (ingest/query/lint) |
| `wiki/rules/` | Regole + trigger map locale |
| `wiki/concepts/` | Concetti specifici del modulo |
| `ON-DEMAND-PATTERN.md` | **Leggi prima** — pattern da seguire |

| `on-demand-pattern.md` | **Leggi prima** — pattern da seguire |

#### Convenzioni

##### Naming

- **Filenames**: lowercase-kebab-case.md
- **Directories**: lowercase
- **Titles**: Title Case

##### Frontmatter Schema

\`\`\`yaml
---
title: "Page Title"
type: concept|entity|source|comparison|decision|troubleshooting
sources: []  # Solo per raw sources
confidence: high|medium|low
created: YYYY-MM-DD
updated: YYYY-MM-DD
tags: [tag1, tag2]
related:
  - ../concepts/related.md
---
\`\`\`

##### Link Rules

- **Interno modulo**: `[[concepts/page]]` o `[link](../../concepts/page.md)`
- **Modulo altro**: `[[../../OtherModule/docs/wiki/concepts/page]]`
- **Project wiki**: `[Global rule](../../../../docs/wiki/rules/rule.md)`

#### Workflow con On-Demand Pattern

\`\`\`mermaid
graph TD
    A[Task Received] --> B{Has trigger?}
    B -->|Yes| C[Read trigger_map]
    C --> D[Load specific file]
    B -->|No| E[qmd search]
    E --> D
    D --> F[Apply knowledge]
    F --> G[Update wiki/log]
\`\`\`

#### Riferimenti Globali

- [Project Wiki Root](../../../../docs/wiki/)
- [Global Rules](../../../../docs/wiki/rules/)
- [Global Skills](../../../../docs/wiki/skills/)
- [Global Commands](../../../../docs/wiki/commands/)
- [Global Memories](../../../../docs/wiki/memories/)

#### Setup Iniziale (per nuovi moduli)

\`\`\`bash
### 1. Crea struttura wiki
mkdir -p docs/wiki/{rules,skills,commands,memories,concepts,entities,decisions,troubleshooting}

### 2. Crea INDEX files (già creati)
cp docs/wiki/rules/index-2.md docs/wiki/rules/

cp docs/wiki/rules/index.md docs/wiki/rules/
### ... etc

### 3. Aggiungi a QMD collection (opzionale, già incluso global)
### Il .qmd/index.yml include automaticamente docs/**/wiki/

### 4. Committa
git add docs/
git commit -m "docs: add wiki structure for UI"
\`\`\`

---
*Pattern: On-Demand | Source: docs/wiki/*


<a id="architecture-f9cc2d6797"></a>

## $MOD Architecture

Fonte `root-md-files/architecture.md`

Core components and design decisions.

#### Structure

- `app/Models/` — Eloquent models
- `app/Actions/` — Business logic (QueueableAction)
- `app/Filament/Resources/` — Admin resources
- `app/Filament/Pages/` — Admin pages
- `config/` — Configuration
- `database/migrations/` — Database schema
- `lang/` — Translations

See README.md for overview. See CONTRIBUTING.md for development workflow.
---
title: "ARCHITECTURE"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "ARCHITECTURE"
issues: []
discussions: []
### UI Module Architecture

#### Overview
The UI module provides Filament-based admin interface components, themes, and utilities.

#### Components
- **Filament Resources**: AdminPanel resources for data management
- **Widgets**: Dashboard widgets and custom controls
- **Themes**: Tailwind CSS theme system
- **Layout Components**: Navbar, blocks, page builder

#### Subsystems
- **Page Builder**: Drag-and-drop content builder
- **Theme System**: Multi-theme support with Tailwind
- **Components**: Reusable Vue/Blade components
- **Admin Panel**: Filament admin interface

#### Related Docs
- Wiki: `docs/wiki/ui/`
- Components: `docs/wiki/ui/UI-*.md`
- Filament: `docs/wiki/concepts/UI-filament-patterns.md`


<a id="ui-operating-model-ddaa590880"></a>

## UI Operating Model

Fonte `wiki/concepts/ui-operating-model.md`

> Stable summary of what the UI module is for and how to reason about its architecture.

#### Role

The UI module is the shared abstraction layer for interface primitives across the repository:

- Blade components
- Filament custom form fields and columns
- dashboard and layout widgets
- block-based content composition
- reusable layout behaviors such as table view switching

#### Architectural Guardrails

- Reusable interface primitives belong in `UI`, not scattered across feature modules.
- UI abstractions should centralize shared admin-panel behavior instead of letting modules reimplement common patterns.
- Integration with Filament should still respect Xot architectural rules.
- Documentation drift is a real risk because the raw docs mix architecture, product, bugs, migration notes, and duplicated filename variants.

#### Retrieval Heuristic

Use the UI wiki first when a task involves:

- component placement
- Filament UI extension patterns
- block system decisions
- theme integration boundaries

Then open only the raw docs cluster directly tied to the component or interaction being changed.

#### UI-local Second Brain Loop

When a task concerns shared interface behavior:

1. Start from UI wiki concepts to clarify user-facing intent and reuse boundaries.
2. Inspect only raw docs directly related to the component under change.
3. Distill the outcome into one canonical UI rule/page to avoid duplication.
4. Update local `log.md` with the architectural rationale.
5. Escalate cross-module conventions to root `docs/wiki/` when they become global.

#### Risks Seen in Raw Docs

- repeated files across kebab, snake, archive, and suffixed variants
- multiple architecture summaries with overlapping scope
- a very large raw corpus that is expensive to query repeatedly without local summaries

#### References

- [[UI Architecture Sources]]
- `../../README.md`
- `../../ARCHITECTURE.md`
- `../../product-strategy-2.md`

- `../../architecture.md`
- `../../product-strategy-2.md`
- `../../architecture/structure.md`
