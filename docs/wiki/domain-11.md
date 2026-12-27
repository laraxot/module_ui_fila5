# domain-11

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/roadmap-.md`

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

## 🧠 **DEEP UNDERSTANDING - The Component Ecosystem**

### **The UI Philosophy Trinity**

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

### **Architectural DNA - The Component Hierarchy**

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

### **The Zen of Component Design**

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

## 🔍 **BUSINESS LOGIC ANALYSIS**

### **Critical Services Provided**

#### **1. Enhanced Table Columns (8 Components)**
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

#### **2. Advanced Form Components (15 Components)**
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

#### **3. Intelligent Widgets (11 Components)**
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

#### **4. CMS Content Blocks (14 Components)**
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

#### **5. Design System Infrastructure**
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

## 🚨 **CURRENT CRITICAL ISSUES**

### **Issue #1: Component Documentation Gaps**
**Error**: Missing PHPDoc for 15+ components, unclear usage examples
**Root Cause**: Fast development without documentation-first approach
**Impact**: Developers duplicate components instead of reusing existing ones

### **Issue #2: File System Clutter**
**Error**: `.bak`, `.disabled`, `.to_geo` files polluting codebase
**Root Cause**: Development artifacts not cleaned up
**Impact**: Confusion about which files are active, PHPStan noise

### **Issue #3: Complex Component Maintainability**
**Error**: `OpeningHoursField` >100 lines, hard to test and extend
**Root Cause**: Single component trying to do too much
**Impact**: Reduced reusability, difficult maintenance

### **Issue #4: Translation Coverage Gaps**
**Error**: Some components still use hardcoded `->label()` calls
**Root Cause**: Incomplete migration to TransTrait system
**Impact**: Inconsistent localization, breaks i18n strategy

---

## 🎯 **2026 ROADMAP PRIORITIES**

### **🔴 PHASE 1: Foundation Cleanup (THIS WEEK)**

#### **1.1 Component Documentation Standardization**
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

#### **1.2 File System Hygiene (DRY Violation)**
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

#### **1.3 Translation Completeness (Religious Violation)**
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

### **🟡 PHASE 2: Component Enhancement (THIS MONTH)**

#### **2.1 Complex Component Refactoring**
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

#### **2.2 Advanced Component Features**
- Add keyboard navigation to all interactive components
- Implement proper ARIA labels and roles for accessibility
- Add component-level caching for expensive operations
- Create component testing utilities for modules

#### **2.3 Design System Consistency**
- Standardize color palettes across all components
- Implement consistent spacing and typography
- Create component variants (small, medium, large)
- Add theme integration for consistent styling

### **🟢 PHASE 3: Next-Generation Features (NEXT QUARTER)**

#### **3.1 AI-Enhanced Components**
- Smart form validation with ML suggestions
- Auto-complete components with intelligent predictions
- Dynamic form generation based on data patterns
- Voice-controlled component interactions

#### **3.2 Advanced Interaction Patterns**
- Drag-and-drop component builders
- Real-time collaborative editing widgets
- Advanced data visualization components
- Virtual scrolling for large datasets

#### **3.3 Performance Optimization**
- Lazy loading for complex widgets
- Component-level code splitting
- Virtual DOM optimization for tables
- Service Worker integration for offline usage

---

## 🧘 **ZEN PHILOSOPHY APPLICATIONS**

### **The Five Elements of Component Harmony**

#### **1. Earth (Stability)**
*"Components are the unshakeable foundation of user experience"*
- Consistent API across all components
- Backward compatibility guaranteed
- Stable component lifecycle

#### **2. Water (Adaptability)**
*"Components flow into any module, any use case"*
- Responsive design by default
- Flexible configuration options
- Theme-aware styling

#### **3. Fire (Performance)**
*"Lightning-fast rendering, smooth interactions"*
- Lazy loading strategies
- Efficient change detection
- Optimized bundle sizes

#### **4. Air (Transparency)**
*"Invisible complexity, obvious functionality"*
- Convention over configuration
- Auto-discovery patterns
- Intuitive component APIs

#### **5. Void (Extensibility)**
*"Infinite possibilities from finite components"*
- Composable component architecture
- Plugin-based extensions
- Custom component creation tools

### **The UI Component Mantras**

> **"Extend without replacing"** - Enhance Filament, never replace it
> **"Reuse without duplicating"** - One component, infinite applications
> **"Translate without hardcoding"** - TransTrait for everything
> **"Adapt without forcing"** - Responsive by design

---

## 🔧 **IMPLEMENTATION STRATEGY**

### **Super Mucca Methodology Application**

#### **DRY (Don't Repeat Yourself)**
- Single component library serving all 17 modules
- Shared design tokens and styling patterns
- Unified translation system via TransTrait
- Common interaction patterns across components

#### **KISS (Keep It Simple, Stupid)**
- Convention over configuration for component usage
- Clear component hierarchies (Table, Form, Widget, Block)
- Obvious naming conventions (InlineDatePicker, IconStateColumn)
- Minimal setup required for common use cases

#### **Deep Understanding**
- Know why each component exists and its primary use case
- Understand the performance implications of component choices
- Document the business value of UI consistency
- Plan for future accessibility and mobile requirements

---

## 📊 **SUCCESS METRICS**

### **Developer Experience Metrics**
- [ ] <5 minutes for new developer to create first form with UI components
- [ ] 90% reduction in custom component creation across modules
- [ ] Zero `->label()` hardcoded strings in codebase
- [ ] 100% component documentation coverage

### **Performance Metrics**
- [ ] <100ms component rendering time for complex forms
- [ ] <50KB JavaScript bundle size per component
- [ ] 90% reduction in CSS duplication across modules
- [ ] 60fps smooth interactions on mobile devices

### **Business Metrics**
- [ ] 95% user satisfaction with form interactions
- [ ] 40% faster form completion times
- [ ] 100% WCAG 2.1 AA accessibility compliance
- [ ] Zero UI-related customer support tickets

### **Technical Metrics**
- [ ] 100% TypeScript coverage for component props
- [ ] 90% test coverage for all interactive components
- [ ] Zero component duplication across 17 modules
- [ ] <1 second component auto-complete in IDEs

---

## 🎯 **IMMEDIATE ACTION ITEMS**

### **Today**
- [ ] Remove all .bak, .disabled, and backup files from UI module
- [ ] Complete PHPDoc for all 56 components with usage examples
- [ ] Convert remaining hardcoded ->label() calls to TransTrait

### **This Week**
- [ ] Refactor OpeningHoursField into composable sub-components
- [ ] Create comprehensive component testing utilities
- [ ] Implement missing accessibility features (ARIA, keyboard navigation)
- [ ] Add component performance monitoring

### **This Month**
- [ ] Launch component documentation website with live examples
- [ ] Implement advanced component features (drag-drop, voice control)
- [ ] Create design system consistency audit tools
- [ ] Add AI-enhanced component suggestions

---

## 🔮 **FUTURE VISION**

### **UI 2.0 (2026 Q2)**
- AI-powered component recommendations
- Real-time collaborative component editing
- Voice-controlled form interactions
- Advanced data visualization components

### **UI 3.0 (2027)**
- Augmented reality component previews
- Neural network-powered layout optimization
- Quantum-enhanced rendering performance
- Brain-computer interface compatibility

---

## 📝 **DECISION LOG**

### **Extension Over Replacement Decision**
**Date**: 2026-01-02
**Decision**: Always extend Filament components, never replace them
**Rationale**: Maintains upgrade compatibility, leverages Filament ecosystem

### **No UIBase Classes Decision**
**Date**: 2026-01-02
**Decision**: UI module consumes XotBase, doesn't provide base classes
**Rationale**: Clear separation of concerns, UI is consumer not foundation

### **TransTrait Mandatory Decision**
**Date**: 2026-01-02
**Decision**: Ban all hardcoded ->label() calls, mandate TransTrait usage
**Rationale**: Consistent i18n strategy, maintainable translations

### **Component Composition Decision**
**Date**: 2026-01-02
**Decision**: Break complex components into composable sub-components
**Rationale**: Better testability, reusability, maintainability

---

## 🏗️ **TECHNICAL ARCHITECTURE DETAILS**

### **Component Hierarchy Philosophy**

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

### **Translation Architecture**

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

### **Responsive Design System**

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

### **Component Extension Patterns**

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
# 🎨 UI MODULE - ROADMAP 2025

**Modulo**: UI (User Interface Components & Design System)
**Status**: 85% COMPLETATO
**Priority**: HIGH
**PHPStan**: ✅ Level 9 (0 errori)
**Filament**: ✅ 4.x Compatibile

---

## 🎯 MODULE OVERVIEW

Il modulo **UI** è il sistema di componenti e design system della piattaforma FixCity, fornendo una libreria completa di componenti riutilizzabili, conformi alle linee guida AGID e compatibili con Filament 4.x.

### 🏗️ Architettura Modulo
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

## ✅ COMPLETED FEATURES

### 🎨 Design System
- [x] **AGID Base Components**: Componenti base conformi AGID
- [x] **Color Palette**: Palette colori AGID compliant
- [x] **Typography System**: Sistema tipografico consistente
- [x] **Spacing System**: Sistema spaziatura unificato
- [x] **Icon Library**: Libreria icone AGID
- [x] **Grid System**: Sistema griglia responsive

### 🧩 Component Library
- [x] **Form Components**: Input, Select, Checkbox, Radio, Textarea
- [x] **Layout Components**: Header, Footer, Sidebar, Container
- [x] **Data Components**: Table, List, Card, Badge
- [x] **Interactive Components**: Button, Modal, Dropdown, Tooltip
- [x] **Navigation Components**: Menu, Breadcrumb, Pagination
- [x] **Feedback Components**: Alert, Notification, Loading

### 🎭 Filament Integration
- [x] **Custom Resources**: Risorse Filament personalizzate
- [x] **Custom Actions**: Azioni personalizzate
- [x] **Custom Widgets**: Widget dashboard personalizzati
- [x] **Theme Customization**: Personalizzazione tema Filament
- [x] **Form Components**: Componenti form Filament
- [x] **Table Components**: Componenti tabella Filament

### 📱 Responsive System
- [x] **Mobile-First**: Approccio mobile-first implementato
- [x] **Breakpoint System**: Sistema breakpoint responsive
- [x] **Touch Interfaces**: Interfacce touch-friendly
- [x] **Orientation Handling**: Gestione orientamento dispositivo

### 🛠️ Technical Excellence
- [x] **PHPStan Level 9**: 0 errori
- [x] **Filament 4.x**: Compatibilità completa
- [x] **Type Safety**: Type hints completi
- [x] **Error Handling**: Gestione errori robusta
- [x] **Testing Setup**: Configurazione test
- [x] **Quality Tools Ecosystem**: PHPMD, PHPCS, Laravel Pint, Psalm
- [x] **Frontend Quality Tools**: HTMLHint, Markdownlint, ESLint, Biome
- [x] **Code Quality Automation**: Pre-commit hooks, CI/CD integration

---

## 🚧 IN PROGRESS FEATURES

### ♿ AGID Compliance Completion (Priority: CRITICAL)
**Status**: 85% COMPLETATO
**Timeline**: Q1 2025

#### 📋 Tasks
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

#### 🎯 Success Criteria
- [ ] WCAG 2.1 AA compliance 100%
- [ ] All AGID components implemented
- [ ] Accessibility testing passed
- [ ] Screen reader compatibility verified

### 📱 Mobile Optimization (Priority: HIGH)
**Status**: 70% COMPLETATO
**Timeline**: Q1 2025

#### 📋 Tasks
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

#### 🎯 Success Criteria
- [ ] Mobile usability score > 90%
- [ ] Touch interface optimized
- [ ] PWA functionality complete
- [ ] Cross-platform compatibility verified

---

## 📅 PLANNED FEATURES

### 🚀 [Feature Name] (Priority: MEDIUM)
**Timeline**: Q2 2025

#### 📋 Features
- [ ] **Feature 1** (Priority: MEDIUM)
  - [ ] Subtask 1
  - [ ] Subtask 2
  - [ ] Subtask 3

#### 🎯 Success Criteria
- [ ] Criterion 1
- [ ] Criterion 2
- [ ] Criterion 3

---

## 🛠️ TECHNICAL IMPROVEMENTS

### 🔧 Code Quality (Priority: HIGH)
**Status**: 0% COMPLETATO

#### 🚧 In Progress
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

#### 🎯 Success Criteria
- [ ] Test coverage > 80%
- [ ] Response time < 200ms
- [ ] Memory usage < 50MB
- [ ] Zero critical issues

---

## 🎯 SUCCESS METRICS

### 📊 Technical Metrics
- [x] **PHPStan Level 9**: 0 errori ✅
- [x] **Filament 4.x**: Compatibile ✅
- [ ] **Test Coverage**: 80% (target)
- [ ] **Response Time**: < 200ms
- [ ] **Memory Usage**: < 50MB
- [ ] **Uptime**: > 99.9%

### 📈 Business Metrics
- [ ] **Feature Adoption**: > 80%
- [ ] **User Satisfaction**: > 4.5/5
- [ ] **Performance Score**: > 90
- [ ] **Error Rate**: < 1%

---

## 🛠️ IMPLEMENTATION PLAN

### 🎯 Q1 2025 (January - March)
**Focus**: Core Development

#### January 2025
- [ ] Module setup
- [ ] Basic features
- [ ] Core functionality
- [ ] Testing setup

#### February 2025
- [ ] Advanced features
- [ ] Integration testing
- [ ] Performance optimization
- [ ] Documentation

#### March 2025
- [ ] Final testing
- [ ] Production deployment
- [ ] User training
- [ ] Monitoring setup

---

## 🎯 IMMEDIATE NEXT STEPS (Next 30 Days)

### Week 1: Module Setup
- [ ] Create module structure
- [ ] Set up basic classes
- [ ] Configure testing
- [ ] Set up documentation

### Week 2: Core Development
- [ ] Implement core features
- [ ] Create services
- [ ] Add utilities
- [ ] Basic testing

### Week 3: Integration
- [ ] Integrate with other modules
- [ ] Test integrations
- [ ] Performance testing
- [ ] Bug fixing

### Week 4: Documentation & Testing
- [ ] Complete documentation
- [ ] Final testing
- [ ] Performance optimization
- [ ] Production preparation

---

## 🏆 SUCCESS CRITERIA

### ✅ Q1 2025 Goals
- [ ] Core features implemented
- [ ] Basic testing complete
- [ ] Documentation started
- [ ] Integration working

### 🎯 2025 Year-End Goals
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


---

## Fonte: `docs/roadmap-and-issues.md`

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
| Themes | 90% | Light/Dark support |
| Accessibility | 85% | WCAG 2.1 AA parziale |

---

## ✅ COMPONENTI IMPLEMENTATI

### Blade Components (50+)
- **Forms**: Input, Select, Textarea, Checkbox, Radio, DatePicker
- **Buttons**: Primary, Secondary, Danger, Success
- **Modals**: Confirmation, Info, Alert
- **Cards**: Base, Stats, Dashboard
- **Tables**: DataTable, SimpleTable
- **Navigation**: Sidebar, Navbar, Breadcrumbs
- **Feedback**: Alert, Toast, Notification
- **Media**: Avatar, Image, Icon
- **Layout**: Container, Grid, Flex

### Filament Components
- **Widgets**: StatsWidget, ChartWidget, TableWidget
- **Custom Fields**: InlineDatePicker, ColorPicker, IconPicker
- **Actions**: BulkActions, RowActions
- **Filters**: DateFilter, SelectFilter, SearchFilter

---

## ⚠️ ISSUE MINORI IDENTIFICATI

### Issue #1: DB:: Query Commentata (Cleanup)
**File**: `app/View/Components/Sidebar.php:38`

```php
//         ->select('categories.title', 'categories.slug', DB::raw('count(*) as total'))
```

**Problema**: Codice morto commentato

**Soluzione**: Rimuovere completamente o implementare se necessario

**Tempo Fix**: 2 minuti
**Priorità**: 🟢 BASSA (cleanup)

---

### Issue #2: Accessibility - ARIA Labels Incomplete
**Analisi**: Alcuni componenti mancano di ARIA labels completi

**Componenti da Migliorare**:
- Modal (aria-labelledby, aria-describedby)
- Sidebar (aria-current, aria-expanded)
- Dropdown (aria-haspopup)

**Soluzione**: Aggiungere ARIA attributes
```blade
<button
    aria-label="{{ __('ui::buttons.close') }}"
    aria-haspopup="true"
    aria-expanded="{{ $isOpen ? 'true' : 'false' }}"
>
```

**Tempo Fix**: 3-4 ore
**Priorità**: 🟡 MEDIA

---

### Issue #3: Dark Mode - Incomplete Coverage
**Analisi**: Alcuni componenti non hanno complete dark mode styles

**Soluzione**: Audit completo dark mode
```css
/* Aggiungere varianti dark: */
.card {
    @apply bg-white dark:bg-gray-800;
    @apply text-gray-900 dark:text-gray-100;
}
```

**Tempo Fix**: 2-3 ore
**Priorità**: 🟡 MEDIA

---

### Issue #4: PHPStan + PHPMD su Factory (BaseModelFactory)
**File**: `database/factories/BaseModelFactory.php`

**Problema**:
- PHPStan: PHPDoc `@var string` su `$model` non covariante con la proprietà `Factory::$model` (attesa `class-string<...>`).
- PHPMD: `UnusedFormalParameter` sulle closure passate a `state()`.

**Fix**:
- Aggiornato PHPDoc a `@var class-string<BaseModel>`.
- Rimosso il parametro inutilizzato dalle closure `static fn () => [...]`.

**Verifiche** (da `laravel/`):
```bash
./vendor/bin/phpstan analyse Modules/UI --level=9 --memory-limit=2G --no-progress
php phpmd.phar Modules/UI/database/factories text cleancode,codesize,controversial,design,naming,unusedcode
./vendor/bin/phpinsights analyse Modules/UI --no-interaction --composer=./composer.lock --disable-security-check
```

**Esito**:
- PHPStan ✅
- PHPMD ✅
- PHPInsights ✅

---

## ROADMAP

### IMMEDIATE (Questa Settimana)

- [ ] **Cleanup Codice Morto** (30 min)
  - Rimuovere commenti DB::
  - Rimuovere imports inutilizzati
  - Cleanup TODO vecchi

- [ ] **Documentation Componenti** (4h)
  - Examples per ogni componente
  - Props documentation
  - Use cases

**Totale**: ~4.5 ore
**Impatto**: Maintainability +20%

---

### BREVE TERMINE (Prossime 2 Settimane)

- [ ] **Accessibility Improvement** (4h)
  - Complete ARIA labels
  - Keyboard navigation
  - Screen reader testing
  - WCAG 2.1 AA compliance

- [ ] **Dark Mode Complete** (3h)
  - Audit tutti componenti
  - Fix inconsistencies
  - Theme switcher enhancement

- [ ] **Storybook/Component Library** (8h)
  - Setup Storybook
  - Document all components
  - Interactive examples

**Totale**: ~15 ore
**Impatto**: DX +50%, Accessibility +40%

---

### MEDIO TERMINE (Prossimo Mese)

- [ ] **Component Testing** (2 settimane)
  - Unit tests per components
  - Visual regression tests
  - Coverage 90%+

- [ ] **Performance Optimization** (1 settimana)
  - Lazy loading components
  - CSS purging optimization
  - Bundle size reduction

- [ ] **Advanced Components** (1 settimana)
  - DataGrid avanzato
  - Kanban Board
  - Timeline component
  - Gantt chart

---

### LUNGO TERMINE (Q1 2026)

- [ ] **Component Library v2**
  - Headless components
  - Unstyled variants
  - Multiple design systems support

- [ ] **AI-Powered Components**
  - Smart forms
  - Auto-completion
  - Predictive inputs

- [ ] **Real-Time Components**
  - Live updates
  - Collaborative editing
  - Presence indicators

---

## 📋 MIGLIORAMENTI SUGGERITI

### Code Quality ✅
- [x] PHPStan level 10 compliant
- [ ] Component prop validation
- [ ] TypeScript definitions
- [ ] JSDoc complete

### Performance ✅
- [x] No DB:: direct usage
- [ ] Component lazy loading
- [ ] CSS optimization
- [ ] Asset bundling

### UX/UI 🎨
- [ ] Complete accessibility
- [ ] Complete dark mode
- [ ] Responsive all components
- [ ] Animation polish

### Developer Experience 🛠️
- [ ] Storybook implementation
- [ ] Component generator CLI
- [ ] Better examples
- [ ] Video tutorials

---

## 💡 BEST PRACTICES CONSOLIDATE

### ✅ Cosa Funziona Bene

1. **Component Architecture**
   - Riutilizzabilità eccellente
   - Naming convention chiara
   - Props ben definiti

2. **Integration Filament**
   - Seamless con Filament
   - Estende senza duplicare
   - Compatibilità garantita

3. **Multi-Language**
   - Tutti i componenti traducibili
   - Structure keys consistent
   - LangServiceProvider integration

### ⚠️ Da Migliorare

1. **Accessibility**
   - ARIA labels incomplete
   - Keyboard navigation gaps
   - Screen reader support partial

2. **Documentation**
   - Examples mancanti per alcuni componenti
   - Props not fully documented
   - Use cases unclear

3. **Testing**
   - No visual regression tests
   - Component tests mancanti
   - E2E tests assenti

---

## 🔗 Collegamenti

- [← UI Module README](../README.md)
- [← Components Documentation](domain-05.md)
- [← Project Roadmap](../../../docs/project-analysis-and-roadmap.md)
- [← Root Documentation](../../../docs/index.md)

---

**Status**: ✅ ECCELLENTE
**PHPStan**: ✅ 0 errori
**Priorità Miglioramenti**: 🟡 MEDIA (già ottimo)
**Focus**: Accessibility + Documentation


---

## Fonte: `docs/roadmap-conflict.md`

# 🎨 UI MODULE - ROADMAP 2025

**Modulo**: UI (User Interface Components & Design System)
**Status**: 85% COMPLETATO
**Priority**: HIGH
**PHPStan**: ✅ level 10 (0 errori)
**Filament**: ✅ 4.x Compatibile

---

## 🎯 MODULE OVERVIEW

Il modulo **UI** è il sistema di componenti e design system della piattaforma FixCity, fornendo una libreria completa di componenti riutilizzabili, conformi alle linee guida AGID e compatibili con Filament 4.x.

### 🏗️ Architettura Modulo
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

## ✅ COMPLETED FEATURES

### 🎨 Design System
- [x] **AGID Base Components**: Componenti base conformi AGID
- [x] **Color Palette**: Palette colori AGID compliant
- [x] **Typography System**: Sistema tipografico consistente
- [x] **Spacing System**: Sistema spaziatura unificato
- [x] **Icon Library**: Libreria icone AGID
- [x] **Grid System**: Sistema griglia responsive

### 🧩 Component Library
- [x] **Form Components**: Input, Select, Checkbox, Radio, Textarea
- [x] **Layout Components**: Header, Footer, Sidebar, Container
- [x] **Data Components**: Table, List, Card, Badge
- [x] **Interactive Components**: Button, Modal, Dropdown, Tooltip
- [x] **Navigation Components**: Menu, Breadcrumb, Pagination
- [x] **Feedback Components**: Alert, Notification, Loading

### 🎭 Filament Integration
- [x] **Custom Resources**: Risorse Filament personalizzate
- [x] **Custom Actions**: Azioni personalizzate
- [x] **Custom Widgets**: Widget dashboard personalizzati
- [x] **Theme Customization**: Personalizzazione tema Filament
- [x] **Form Components**: Componenti form Filament
- [x] **Table Components**: Componenti tabella Filament

### 📱 Responsive System
- [x] **Mobile-First**: Approccio mobile-first implementato
- [x] **Breakpoint System**: Sistema breakpoint responsive
- [x] **Touch Interfaces**: Interfacce touch-friendly
- [x] **Orientation Handling**: Gestione orientamento dispositivo

### 🛠️ Technical Excellence
- [x] **PHPStan level 10**: 0 errori
- [x] **Filament 4.x**: Compatibilità completa
- [x] **Type Safety**: Type hints completi
- [x] **Error Handling**: Gestione errori robusta
- [x] **Testing Setup**: Configurazione test
- [x] **Quality Tools Ecosystem**: PHPMD, PHPCS, Laravel Pint, Psalm
- [x] **Frontend Quality Tools**: HTMLHint, Markdownlint, ESLint, Biome
- [x] **Code Quality Automation**: Pre-commit hooks, CI/CD integration

---

## 🚧 IN PROGRESS FEATURES

### ♿ AGID Compliance Completion (Priority: CRITICAL)
**Status**: 85% COMPLETATO
**Timeline**: Q1 2025

#### 📋 Tasks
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

#### 🎯 Success Criteria
- [ ] WCAG 2.1 AA compliance 100%
- [ ] All AGID components implemented
- [ ] Accessibility testing passed
- [ ] Screen reader compatibility verified

### 📱 Mobile Optimization (Priority: HIGH)
**Status**: 70% COMPLETATO
**Timeline**: Q1 2025

#### 📋 Tasks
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

#### 🎯 Success Criteria
- [ ] Mobile usability score > 90%
- [ ] Touch interface optimized
- [ ] PWA functionality complete
- [ ] Cross-platform compatibility verified

---

## 📅 PLANNED FEATURES

### 🚀 [Feature Name] (Priority: MEDIUM)
**Timeline**: Q2 2025

#### 📋 Features
- [ ] **Feature 1** (Priority: MEDIUM)
  - [ ] Subtask 1
  - [ ] Subtask 2
  - [ ] Subtask 3

#### 🎯 Success Criteria
- [ ] Criterion 1
- [ ] Criterion 2
- [ ] Criterion 3

---

## 🛠️ TECHNICAL IMPROVEMENTS

### 🔧 Code Quality (Priority: HIGH)
**Status**: 0% COMPLETATO

#### 🚧 In Progress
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

#### 🎯 Success Criteria
- [ ] Test coverage > 80%
- [ ] Response time < 200ms
- [ ] Memory usage < 50MB
- [ ] Zero critical issues

---

## 🎯 SUCCESS METRICS

### 📊 Technical Metrics
- [x] **PHPStan level 10**: 0 errori ✅
- [x] **Filament 4.x**: Compatibile ✅
- [ ] **Test Coverage**: 80% (target)
- [ ] **Response Time**: < 200ms
- [ ] **Memory Usage**: < 50MB
- [ ] **Uptime**: > 99.9%

### 📈 Business Metrics
- [ ] **Feature Adoption**: > 80%
- [ ] **User Satisfaction**: > 4.5/5
- [ ] **Performance Score**: > 90
- [ ] **Error Rate**: < 1%

---

## 🛠️ IMPLEMENTATION PLAN

### 🎯 Q1 2025 (January - March)
**Focus**: Core Development

#### January 2025
- [ ] Module setup
- [ ] Basic features
- [ ] Core functionality
- [ ] Testing setup

#### February 2025
- [ ] Advanced features
- [ ] Integration testing
- [ ] Performance optimization
- [ ] Documentation

#### March 2025
- [ ] Final testing
- [ ] Production deployment
- [ ] User training
- [ ] Monitoring setup

---

## 🎯 IMMEDIATE NEXT STEPS (Next 30 Days)

### Week 1: Module Setup
- [ ] Create module structure
- [ ] Set up basic classes
- [ ] Configure testing
- [ ] Set up documentation

### Week 2: Core Development
- [ ] Implement core features
- [ ] Create services
- [ ] Add utilities
- [ ] Basic testing

### Week 3: Integration
- [ ] Integrate with other modules
- [ ] Test integrations
- [ ] Performance testing
- [ ] Bug fixing

### Week 4: Documentation & Testing
- [ ] Complete documentation
- [ ] Final testing
- [ ] Performance optimization
- [ ] Production preparation

---

## 🏆 SUCCESS CRITERIA

### ✅ Q1 2025 Goals
- [ ] Core features implemented
- [ ] Basic testing complete
- [ ] Documentation started
- [ ] Integration working

### 🎯 2025 Year-End Goals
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


---

## Fonte: `docs/roadmap.md`

# Roadmap Modulo UI - Completamento e Miglioramenti

**Data Creazione**: 2026-01-02
**Status**: 📋 IN LAVORAZIONE
**Versione**: 1.0.0

## 🎯 Obiettivo

Completare il modulo UI con tutte le funzionalità mancanti, migliorare qualità e performance, e garantire che tutti i componenti siano riutilizzabili e ben documentati.

## 📊 Stato Attuale

### Metriche
- **File PHP**: 539
- **Test**: 15 (copertura media)
- **Documentazione**: 515 file
- **PHPStan Level 10**: ✅ 0 errori
- **Models**: 5
- **Filament Resources**: 55
- **Actions**: 5

### Componenti Principali
- **Filament Components**: AddressField, RadioBadge, IconStateColumn, ParentSelect (eliminato)
- **Filament Widgets**: UserCalendarWidget, RedirectWidget, IconStateColumn
- **Actions**: GetUserDataAction, GetAllIconsAction
- **Rules**: OpeningHoursRule

## 🚨 TODO e Miglioramenti Identificati

### 1. UserCalendarWidget - Date Selection
**File**: `app/Filament/Widgets/UserCalendarWidget.php:124`
**Problema**: Logica selezione data non implementata
**Priorità**: 🟡 Media
**Stima**: 3-5 ore

### 2. Test Coverage
**Problema**: Copertura test media, da aumentare
**Priorità**: 🟡 Media
**Stima**: 15-20 ore

### 3. Componenti UI Mancanti
**Problema**: Alcuni componenti UI comuni potrebbero essere aggiunti
**Priorità**: 🟢 Bassa
**Stima**: 20-30 ore

## 📋 Roadmap Dettagliata

### Fase 1: Completamento Funzionalità Core (Settimana 1)

#### 1.1 UserCalendarWidget Date Selection
**Obiettivo**: Implementare logica selezione data

**Task**:
- [ ] Analizzare requisiti date selection
- [ ] Implementare `onDateSelect()` method
- [ ] Aggiungere validazione date
- [ ] Gestire eventi calendar
- [ ] Test funzionale
- [ ] Documentazione

**Dipendenze**: Nessuna
**Stima**: 3-5 ore

#### 1.2 Componenti UI Comuni
**Obiettivo**: Aggiungere componenti UI comuni mancanti

**Task**:
- [ ] Analizzare componenti UI necessari
- [ ] Creare componenti mancanti
- [ ] Test componenti
- [ ] Documentazione

**Dipendenze**: Nessuna
**Stima**: 10-15 ore

### Fase 2: Testing e Qualità (Settimana 2-3)

#### 2.1 Aumentare Copertura Test
**Obiettivo**: Portare copertura test da ~50% a > 80%

**Task**:
- [ ] Test unitari per tutti i Components
- [ ] Test feature per Widgets
- [ ] Test integration per Actions
- [ ] Test Rules
- [ ] Test rendering

**Dipendenze**: Fase 1 completata
**Stima**: 15-20 ore

#### 2.2 Test Business Logic
**Obiettivo**: Testare comportamento business componenti

**Task**:
- [ ] Test AddressField validation
- [ ] Test RadioBadge rendering
- [ ] Test IconStateColumn states
- [ ] Test UserCalendarWidget events
- [ ] Test OpeningHoursRule validation

**Dipendenze**: Fase 1 completata
**Stima**: 10-15 ore

### Fase 3: Performance e Ottimizzazioni (Settimana 4)

#### 3.1 Component Rendering Optimization
**Obiettivo**: Ottimizzare rendering componenti

**Task**:
- [ ] Analizzare performance rendering
- [ ] Implementare lazy loading
- [ ] Ottimizzare asset loading
- [ ] Benchmark performance

**Dipendenze**: Fase 2 completata
**Stima**: 6-10 ore

#### 3.2 Icon Loading Optimization
**Obiettivo**: Ottimizzare caricamento icone

**Task**:
- [ ] Analizzare GetAllIconsAction
- [ ] Implementare caching icone
- [ ] Lazy load icone
- [ ] Benchmark performance

**Dipendenze**: Fase 2 completata
**Stima**: 4-8 ore

### Fase 4: Features Avanzate (Settimana 5-8)

#### 4.1 Design System Completo
**Obiettivo**: Creare design system completo

**Task**:
- [ ] Componenti base completi
- [ ] Varianti componenti
- [ ] Theming system
- [ ] Documentation design system
- [ ] Test design system

**Dipendenze**: Fase 3 completata
**Stima**: 30-40 ore

#### 4.2 Advanced Components
**Obiettivo**: Aggiungere componenti avanzati

**Task**:
- [ ] DataTable component
- [ ] FormBuilder component
- [ ] Chart components
- [ ] Map components
- [ ] Test componenti avanzati

**Dipendenze**: Fase 3 completata
**Stima**: 25-35 ore

#### 4.3 Accessibility Improvements
**Obiettivo**: Migliorare accessibilità componenti

**Task**:
- [ ] ARIA labels
- [ ] Keyboard navigation
- [ ] Screen reader support
- [ ] Color contrast
- [ ] Test accessibilità

**Dipendenze**: Fase 3 completata
**Stima**: 15-20 ore

## 🎯 Priorità

### Priorità 1 (Urgente - 1 settimana)
1. ✅ UserCalendarWidget date selection
2. ✅ Componenti UI comuni base

### Priorità 2 (Importante - 2-4 settimane)
1. Testing completo
2. Performance optimization
3. Component rendering optimization

### Priorità 3 (Miglioramenti - 5-8 settimane)
1. Design system completo
2. Advanced components
3. Accessibility improvements

## 📈 Metriche Target

### Qualità Codice
- **PHPStan Level 10**: ✅ 0 errori (già raggiunto)
- **PHPMD Complexity**: < 10 per metodo
- **Test Coverage**: > 80% (attuale ~50%)
- **Componenti Riutilizzabili**: 100%

### Performance
- **Component Rendering**: < 100ms
- **Icon Loading**: < 50ms
- **Asset Loading**: Ottimizzato
- **Memory Usage**: < 64MB

### Architettura
- **Componenti Riutilizzabili**: 100%
- **Design System**: Completo
- **Accessibility**: WCAG 2.1 AA

## 🔗 Dipendenze Inter-Modulo

### Dipendenze da Altri Moduli
- **Xot**: Framework base (dipendenza core)
- **User**: User data (dipendenza opzionale)
- **Geo**: Address data (dipendenza opzionale)

### Dipendenze da UI
- **Tutti i moduli** - Tutti usano componenti UI

**REGOLA ASSOLUTA**: UI fornisce componenti riutilizzabili, non business logic!

## 📚 Documentazione da Aggiornare

1. `docs/philosophy.md` - Aggiornare con nuove decisioni
2. `docs/components.md` - Aggiornare con nuovi componenti
3. `docs/architecture.md` - Aggiornare architettura
4. Consolidare 515 file documentazione
5. Creare `docs/design-system.md` - Design system guide
6. Creare `docs/testing-guide.md` - Guida testing

## 🧪 Testing Strategy

### Unit Tests
- Test per ogni Component
- Test per ogni Widget
- Test per ogni Action
- Test per ogni Rule

### Feature Tests
- Test component rendering
- Test widget functionality
- Test form validation
- Test user interactions

### Integration Tests
- Test component integration
- Test widget integration
- Test Filament integration

## 🚀 Quick Wins (Prima Settimana)

1. ✅ Implementare date selection UserCalendarWidget (3-5 ore)
2. ✅ Aggiungere componenti UI comuni (10-15 ore)
3. ✅ Test componenti base (5-8 ore)

**Totale Quick Wins**: 18-28 ore (3-4 giorni)

## 📝 Note

- UI è modulo BASE - fornisce componenti riutilizzabili
- Nessuna business logic in componenti UI
- Tutte le modifiche devono rispettare filosofia DRY + KISS
- Ogni componente deve essere testato
- Documentazione sempre aggiornata
- PHPStan Level 10 sempre mantenuto
- Accessibility sempre considerata

## 🔗 Collegamenti

- [Filosofia UI](domain-10.md)
- [Components Guide](domain-05.md)
- [Architecture Guide](architecture-01.md)

---

**Filosofia**: UI fornisce componenti riutilizzabili e design system - nessuna business logic, solo presentazione.


---

## Fonte: `docs/s3test.md`

# S3Test Component Documentation

## Overview
The S3Test component is a Filament page that provides diagnostic tools for AWS S3 and CloudFront integration. It allows administrators to test various aspects of the AWS configuration, including S3 connection, permissions, bucket policies, CloudFront signed URLs, and file operations.

## File Location
- **Class**: `Modules/UI/app/Filament/Clusters/Test/Pages/S3Test.php`
- **View**: `Modules/UI/resources/views/filament/components/test-results.blade.php`
- **Translations**: `Modules/UI/lang/it/s3test.php`
- **Class**: `Modules/UI/app/Filament/Clusters/Test/Pages/S3Test.php`
- **View**: `Modules/UI/resources/views/filament/components/test-results.blade.php`
- **Translations**: `Modules/UI/lang/it/s3test.php`

## Features
- S3 connection testing
- S3 permissions verification
- Bucket policy inspection
- CloudFront signed URL generation
- File upload/download operations
- AWS credentials validation
- Debug output for all operations

## Usage
The S3Test page provides a user interface with multiple test actions that can be executed to diagnose AWS integration issues. Each test performs specific checks and displays the results in a formatted output area.

## Test Actions

### 1. Test Credentials
Verifies AWS credentials using STS (Security Token Service) to get the caller identity.

### 2. Test S3 Connection
Tests the connection to the S3 bucket and verifies that the bucket is accessible.

### 3. Test Permissions
Checks S3 permissions by attempting to list, create, read, and delete objects.

### 4. Test Bucket Policy
Retrieves and displays the bucket policy if it exists.

### 5. Test CloudFront
Tests CloudFront configuration and signed URL generation.

### 6. Test File Operations
Tests file upload, download, and deletion operations on S3.

### 7. Debug Config
Displays the current AWS configuration settings.

### 8. Clear Results
Clears all test results from the debug output.

## Implementation Details

### Form Schema
The page includes a form with:
- File upload component for testing file operations
- Debug output textarea for displaying test results

### Error Handling
All AWS operations are wrapped in try-catch blocks to handle exceptions gracefully. Errors are displayed with:
- Clear error messages
- AWS error codes
- Suggested solutions for common issues

### Security Considerations
- AWS credentials are partially masked in debug output
- Test files are automatically cleaned up after tests
- Private keys are verified but not exposed in the UI

## Best Practices Implemented

### 1. Namespace Conventions
- Uses correct namespace: `Modules\UI\Filament\Clusters\Test\Pages`
- Extends `XotBasePage` instead of Filament classes directly

### 2. Translation Usage
- All user-facing strings use translation keys
- No hardcoded labels or messages
- Translation keys follow project conventions

### 3. Type Safety
- Strict types declaration
- Explicit return types for all methods
- Proper null handling for AWS error codes

### 4. ViewField Component Usage
- Uses `viewData()` with closures for dynamic data
- Properly namespaced view paths (`ui::filament.components.test-results`)
- Handles null/undefined cases in view data

### 5. AWS SDK Integration
- Proper error handling for AWS exceptions
- Configuration validation before operations
- Region compatibility checks
- Secure credential management

## Known Issues and Fixes

### Fixed Issues
- Undefined variable `$results` in Blade templates
- Missing implementation of test methods
- Incorrect ViewField usage
- Null handling in AWS error codes
- PHPStan compliance issues

## Related Documentation
- [AWS Test Bugfix Documentation](testing-quality-01.md)
- [Bugfix: Undefined Variable in AWS Test](testing-quality-01.md)
- [Root Documentation: AWS Testing](../../docs/aws-testing.md)

## PHPStan Compliance
The component has been updated to comply with PHPStan level 9 requirements:
The component has been updated to comply with PHPStan level 9 requirements:
The component has been updated to comply with PHPStan level 9 requirements:
- Explicit return types
- Proper null handling
- Correct parameter typing
- Safe function usage

*Last Updated: August 2025*


---

## Fonte: `docs/selectstatecolumn-confirmation-modal.md`

# SelectStateColumn - Aggiunta Modal di Conferma

## Panoramica
Questo documento descrive l'implementazione di una modale di conferma con textarea per il componente `SelectStateColumn`. La modale richiederà all'utente di confermare la transizione di stato e fornire un messaggio opzionale.

## Requisiti
- Aggiungere una modale di conferma prima della transizione di stato
- Includere una textarea per inserire un messaggio
- Passare il messaggio al metodo `transitionTo`
- Mantenere la compatibilità con il funzionamento esistente

## Specifiche Tecniche

### Flusso Utente
1. L'utente seleziona un nuovo stato dal menu a discesa
2. Viene visualizzata una modale di conferma con una textarea
3. L'utente può inserire un messaggio opzionale
4. Alla conferma, viene eseguita la transizione con il messaggio
5. In caso di annullamento, la transizione viene interrotta

### Dati
- Il messaggio della textarea deve essere passato come secondo parametro a `transitionTo`
- La modale deve essere chiusa correttamente in entrambi i casi (conferma/annulla)
- Lo stato del form deve essere resettato dopo la chiusura

### Integrazione con Filament
- Utilizzare i componenti modale di Filament
- Implementare la logica di conferma nel metodo `beforeStateUpdated`
- Gestire lo stato della modale con Livewire

## Considerazioni sulla Sicurezza
- Validare l'input della textarea
- Implementare il rate limiting per evitare abusi
- Verificare i permessi dell'utente prima di consentire la transizione

## Documentazione Correlata
- [SelectStateColumn.md](./SelectStateColumn.md)
- [Filament Modals Documentation](https://filamentphp.com/docs/3.x/panels/modals)
- [State Management](./state-management.md)

## Note di Implementazione
- La modale dovrebbe essere disabilitabile tramite configurazione
- Considerare l'aggiunta di un hook per la validazione personalizzata
- Documentare il formato del messaggio atteso dalle transizioni

## Test
Verificare che:
1. La modale venga visualizzata correttamente
2. Il messaggio venga passato correttamente alla transizione
3. La modale si chiuda in entrambi gli scenari
4. Lo stato venga aggiornato correttamente nel database
5. Gli errori vengano gestiti in modo appropriato
# SelectStateColumn - Aggiunta Modal di Conferma

## Panoramica
Questo documento descrive l'implementazione di una modale di conferma con textarea per il componente `SelectStateColumn`. La modale richiederà all'utente di confermare la transizione di stato e fornire un messaggio opzionale.

## Requisiti
- Aggiungere una modale di conferma prima della transizione di stato
- Includere una textarea per inserire un messaggio
- Passare il messaggio al metodo `transitionTo`
- Mantenere la compatibilità con il funzionamento esistente

## Specifiche Tecniche

### Flusso Utente
1. L'utente seleziona un nuovo stato dal menu a discesa
2. Viene visualizzata una modale di conferma con una textarea
3. L'utente può inserire un messaggio opzionale
4. Alla conferma, viene eseguita la transizione con il messaggio
5. In caso di annullamento, la transizione viene interrotta

### Dati
- Il messaggio della textarea deve essere passato come secondo parametro a `transitionTo`
- La modale deve essere chiusa correttamente in entrambi i casi (conferma/annulla)
- Lo stato del form deve essere resettato dopo la chiusura

### Integrazione con Filament
- Utilizzare i componenti modale di Filament
- Implementare la logica di conferma nel metodo `beforeStateUpdated`
- Gestire lo stato della modale con Livewire

## Considerazioni sulla Sicurezza
- Validare l'input della textarea
- Implementare il rate limiting per evitare abusi
- Verificare i permessi dell'utente prima di consentire la transizione

## Documentazione Correlata
- [SelectStateColumn.md](./SelectStateColumn.md)
- [Filament Modals Documentation](https://filamentphp.com/project_docs/3.x/panels/modals)
- [Filament Modals Documentation](https://filamentphp.com/project_docs/3.x/panels/modals)
- [Filament Modals Documentation](https://filamentphp.com/project_docs/3.x/panels/modals)
- [State Management](./state-management.md)

## Note di Implementazione
- La modale dovrebbe essere disabilitabile tramite configurazione
- Considerare l'aggiunta di un hook per la validazione personalizzata
- Documentare il formato del messaggio atteso dalle transizioni

## Test
Verificare che:
1. La modale venga visualizzata correttamente
2. Il messaggio venga passato correttamente alla transizione
3. La modale si chiuda in entrambi gli scenari
4. Lo stato venga aggiornato correttamente nel database
5. Gli errori vengano gestiti in modo appropriato


---

## Fonte: `docs/selectstatecolumn.md`

# Analisi SelectStateColumn

## Problemi Identificati

### 1. Gestione Stati Null
- Il codice non gestisce correttamente il caso in cui lo stato è null
- Non c'è validazione del risultato di `getDefaultStateFor()`
- Il fallback a `getStatesFor()` potrebbe non essere appropriato

### 2. Gestione Eccezioni
- Il blocco try-catch è troppo generico
- Non viene registrato l'errore per il debugging
- Il fallback a `getStatesFor()` potrebbe non essere appropriato

### 3. Problemi di Tipizzazione
- Non c'è controllo del tipo di `$state`
- L'accesso a `$state::$name` potrebbe fallire se `$state` non è un oggetto valido
- Mancano controlli di tipo per i parametri delle funzioni

### 4. Problemi di Array
- Non c'è controllo se gli array hanno la stessa lunghezza per `array_combine`
- Potrebbe generare warning se gli array sono vuoti
- Non viene validato il risultato di `transitionableStates()`

### 5. Problemi di Transizione
- Non c'è validazione dell'oggetto stato prima della transizione
- Non viene verificata l'esistenza del metodo `transitionTo`
- Mancano controlli di sicurezza per la transizione di stato

## Raccomandazioni

1. **Migliorare la Gestione degli Stati Null**
   - Aggiungere controlli espliciti per `$state === null`
   - Validare il risultato di `getDefaultStateFor()`
   - Implementare un fallback più robusto

2. **Migliorare la Gestione delle Eccezioni**
   - Aggiungere logging dettagliato degli errori
   - Gestire separatamente gli errori per il fallback
   - Tracciare lo stack trace per il debugging

3. **Aggiungere Controlli di Tipo**
   - Verificare che `$state` sia un oggetto valido
   - Controllare l'esistenza del metodo `transitionableStates()`
   - Aggiungere type hints per i parametri delle funzioni

4. **Migliorare la Gestione degli Array**
   - Controllare che gli array non siano vuoti prima di `array_combine`
   - Validare il risultato di `transitionableStates()`
   - Gestire appropriatamente i casi di fallimento

5. **Migliorare la Transizione di Stato**
   - Validare l'oggetto stato prima della transizione
   - Verificare l'esistenza del metodo `transitionTo`
   - Aggiungere controlli di sicurezza

## Esempio di Implementazione Corretta

```php
// Esempio di come dovrebbe essere implementato
protected function setUp(): void
{
    parent::setUp();

    $this->options(function (Model $record, $state): array {
        $name = $this->getName();

        try {
            if ($state === null) {
                $defaultStates = $record->getDefaultStateFor($name);
                if (empty($defaultStates)) {
                    Log::warning("Nessuno stato predefinito trovato per {$name}");
                    return [];
                }
                $states = Arr::wrap($defaultStates);
            } else {
                if (!is_object($state) || !method_exists($state, 'transitionableStates')) {
                    Log::error("Stato non valido per {$name}", ['state' => $state]);
                    return [];
                }

                $states = $state->transitionableStates();
                if (!empty($state::$name)) {
                    $states = [$state::$name, ...$states];
                }
            }

            if (empty($states)) {
                Log::warning("Nessuno stato disponibile per {$name}");
                return [];
            }

            return array_combine($states, $states);

        } catch (Exception $e) {
            Log::error("Errore nel recupero degli stati per {$name}", [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            try {
                $fallbackStates = $record->getStatesFor($name)->toArray();
                return !empty($fallbackStates) ? array_combine($fallbackStates, $fallbackStates) : [];
            } catch (Exception $e) {
                Log::error("Errore nel fallback degli stati per {$name}", [
                    'error' => $e->getMessage()
                ]);
                return [];
            }
        }
    });

    $this->beforeStateUpdated(function (Model $record, $state) {
        try {
            if (!is_object($record->state) || !method_exists($record->state, 'transitionTo')) {
                throw new Exception("Metodo transitionTo non disponibile");
            }
            $record->state->transitionTo($state);
        } catch (Exception $e) {
            Log::error("Errore nella transizione di stato", [
                'error' => $e->getMessage(),
                'state' => $state
            ]);
            throw $e;
        }
    });
}
```

## Note Aggiuntive

- Implementare un sistema di logging appropriato per tracciare gli errori
- Aggiungere test unitari per verificare il comportamento in vari scenari
- Documentare chiaramente i requisiti e le dipendenze
- Considerare l'aggiunta di un sistema di cache per migliorare le performance
- Implementare un meccanismo di fallback più robusto per gli stati non validi


---

## Fonte: `docs/spatie-media-library-migration.md`

# Migrazione da FileUpload a Spatie Media Library

## 🌍 Analisi Multidimensionale della Migrazione
# Migrazione da FileUpload a Spatie Media Library

## 🌍 Analisi Multidimensionale della Migrazione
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

### **Biologia & Chimica del Codice**
- **DNA Superiore**: Architettura genetica più robusta con conversioni automatiche
- **Sistema Immunitario**: Resistenza naturale a bug comuni di file handling
- **Metabolismo**: Processamento più efficiente di upload, conversioni, storage
- **Reazioni Catalitiche**: Conversioni automatiche accelerano workflow

### **Politica & Governance**
- **Democrazia Tecnologica**: Seguire standard di comunità vs autorità interna
- **Transparency**: Comportamenti predicibili e documentati
- **Accountability**: Responsabilità verso utenti finali per soluzioni stabili

---
## 📊 Situazione Attuale (Analisi Completa)

---
## 📊 Situazione Attuale (Analisi Completa)
---
## 📊 Situazione Attuale (Analisi Completa)
### ✅ **Già Migrati a SpatieMediaLibraryFileUpload**
```php
// User Profile
SpatieMediaLibraryFileUpload::make('photo_profile')
// Notify Themes
SpatieMediaLibraryFileUpload::make('logo_src')
// UI Blocks
SpatieMediaLibraryFileUpload::make('image') // ImageSpatie
SpatieMediaLibraryFileUpload::make('video') // VideoSpatie
// CMS Menu
SpatieMediaLibraryFileUpload::make('image')
// Gallery Components
SpatieMediaLibraryFileUpload::make('image') // ImagesGallery
```
### ❌ **Da Migrare (FileUpload Standard)**

// Notify Themes
SpatieMediaLibraryFileUpload::make('logo_src')
// UI Blocks
SpatieMediaLibraryFileUpload::make('image') // ImageSpatie
SpatieMediaLibraryFileUpload::make('video') // VideoSpatie
// CMS Menu
SpatieMediaLibraryFileUpload::make('image')
// Gallery Components
SpatieMediaLibraryFileUpload::make('image') // ImagesGallery
```
### ❌ **Da Migrare (FileUpload Standard)**
// PatientResource (4 documenti)
Forms\Components\FileUpload::make('health_card')
Forms\Components\FileUpload::make('identity_document')
Forms\Components\FileUpload::make('isee_certificate')
Forms\Components\FileUpload::make('pregnancy_certificate')

// DoctorResource
Forms\Components\FileUpload::make('certifications')

// DoctorResource
Forms\Components\FileUpload::make('certifications')
// DoctorResource
Forms\Components\FileUpload::make('certifications')
// DoctorResource
Forms\Components\FileUpload::make('certifications')
// UI Blocks Standard
FileUpload::make('image') // Image block
FileUpload::make('background') // Hero block
FileUpload::make('logo') // InfoBlock, LogoBlock

// Appearance Pages
FileUpload::make('logo') // Logo page
FileUpload::make('background') // Background, Footer, HeaderNav
FileUpload::make('logo_header') // Metatag
// BaseModel  - IMPLEMENTA GIÀ HasMedia + InteractsWithMedia
// BaseModel  - IMPLEMENTA GIÀ HasMedia + InteractsWithMedia
// BaseModel <nome progetto> - IMPLEMENTA GIÀ HasMedia + InteractsWithMedia
```

### 🏗️ **Architettura HasMedia Esistente**
**SCOPERTA CRUCIALE**: I modelli principali implementano già `HasMedia`!
// BaseModel  - IMPLEMENTA GIÀ HasMedia + InteractsWithMedia
// BaseModel  - IMPLEMENTA GIÀ HasMedia + InteractsWithMedia
// BaseModel  - IMPLEMENTA GIÀ HasMedia + InteractsWithMedia
// BaseModel <nome progetto> - IMPLEMENTA GIÀ HasMedia + InteractsWithMedia
// BaseModel  - IMPLEMENTA GIÀ HasMedia + InteractsWithMedia
// BaseModel  - IMPLEMENTA GIÀ HasMedia + InteractsWithMedia
// BaseModel <nome progetto> - IMPLEMENTA GIÀ HasMedia + InteractsWithMedia
```

### 🏗️ **Architettura HasMedia Esistente**
**SCOPERTA CRUCIALE**: I modelli principali implementano già `HasMedia`!
// BaseModel  - IMPLEMENTA GIÀ HasMedia + InteractsWithMedia
// BaseModel  - IMPLEMENTA GIÀ HasMedia + InteractsWithMedia
// BaseModel  - IMPLEMENTA GIÀ HasMedia + InteractsWithMedia
// BaseModel <nome progetto> - IMPLEMENTA GIÀ HasMedia + InteractsWithMedia
### 🏗️ **Architettura HasMedia Esistente**
**SCOPERTA CRUCIALE**: I modelli principali implementano già `HasMedia`!
// BaseModel  - IMPLEMENTA GIÀ HasMedia + InteractsWithMedia
// BaseModel <nome progetto> - IMPLEMENTA GIÀ HasMedia + InteractsWithMedia
abstract class BaseModel extends Model implements HasMedia
{
    use InteractsWithMedia;
    // ... User, Patient, Doctor ereditano automaticamente!
}
// BaseProfile User Module - IMPLEMENTA GIÀ
abstract class BaseProfile extends BaseModel implements ProfileContract
    // ... Profili utente pronti!
// BaseTenant - IMPLEMENTA GIÀ
abstract class BaseTenant extends BaseModel implements HasAvatar, HasMedia
    // ... Tenant multi-studio pronti!
## 🎯 Strategia di Migrazione
### **Fase 1: Documentazione e Preparazione**
#### 1.1 Analisi Impatto Collections
Ogni tipo di documento dovrà avere la sua collection specifica:

// BaseProfile User Module - IMPLEMENTA GIÀ
abstract class BaseProfile extends BaseModel implements ProfileContract
    // ... Profili utente pronti!
// BaseTenant - IMPLEMENTA GIÀ
abstract class BaseTenant extends BaseModel implements HasAvatar, HasMedia
    // ... Tenant multi-studio pronti!
## 🎯 Strategia di Migrazione
### **Fase 1: Documentazione e Preparazione**
#### 1.1 Analisi Impatto Collections
Ogni tipo di documento dovrà avere la sua collection specifica:
// Patient Documents Collections
'health_card' => 'tessere_sanitarie'
'identity_document' => 'documenti_identita'
'isee_certificate' => 'certificazioni_isee'
'pregnancy_certificate' => 'certificati_gravidanza'

// Doctor Documents Collections
'certifications' => 'certificazioni_professionali'

// Doctor Documents Collections
'certifications' => 'certificazioni_professionali'
// Doctor Documents Collections
'certifications' => 'certificazioni_professionali'
// Doctor Documents Collections
'certifications' => 'certificazioni_professionali'
// UI/Appearance Collections
'logos' => 'loghi_sistema'
'backgrounds' => 'sfondi_interfaccia'
'headers' => 'intestazioni'
```

#### 1.2 Configurazione Media Collections
// In ogni modello che usa media
public function registerMediaCollections(): void
```

#### 1.2 Configurazione Media Collections
// In ogni modello che usa media
public function registerMediaCollections(): void
#### 1.2 Configurazione Media Collections
// In ogni modello che usa media
public function registerMediaCollections(): void
    $this->addMediaCollection('tessere_sanitarie')
        ->acceptsMimeTypes(['image/jpeg', 'image/png', 'application/pdf'])
        ->singleFile();

    $this->addMediaCollection('documenti_identita')
    $this->addMediaCollection('certificazioni_isee')
        ->acceptsMimeTypes(['application/pdf'])
    $this->addMediaCollection('certificati_gravidanza')
### **Fase 2: Migrazione Componenti UI Base**
#### 2.1 Creazione Componenti Standardizzati
// Modules/UI/app/Filament/Components/SpatieDocumentUpload.php
class SpatieDocumentUpload
        ->acceptsMimeTypes(['image/jpeg', 'image/png', 'application/pdf'])
        ->singleFile();

        ->acceptsMimeTypes(['image/jpeg', 'image/png', 'application/pdf'])
        ->singleFile();

    $this->addMediaCollection('certificazioni_isee')
        ->acceptsMimeTypes(['application/pdf'])
    $this->addMediaCollection('certificati_gravidanza')
### **Fase 2: Migrazione Componenti UI Base**
#### 2.1 Creazione Componenti Standardizzati
// Modules/UI/app/Filament/Components/SpatieDocumentUpload.php
class SpatieDocumentUpload
    public static function make(string $name, string $collection): SpatieMediaLibraryFileUpload
    {
        return SpatieMediaLibraryFileUpload::make($name)
            ->collection($collection)
            ->disk('local')
            ->preserveFilenames()
            ->openable()
            ->downloadable()
            ->previewable()
            ->maxSize(10240) // 10MB
            ->acceptedFileTypes(['image/jpeg', 'image/png', 'application/pdf']);
    }

    public static function forHealthCard(): SpatieMediaLibraryFileUpload
        return static::make('health_card', 'tessere_sanitarie')
            ->imagePreviewHeight('150')
            ->maxSize(5120); // 5MB per documenti leggeri
    public static function forCertifications(): SpatieMediaLibraryFileUpload
    {
    {
        return static::make('health_card', 'tessere_sanitarie')
            ->imagePreviewHeight('150')
            ->maxSize(5120); // 5MB per documenti leggeri
    public static function forCertifications(): SpatieMediaLibraryFileUpload
        return static::make('certifications', 'certificazioni_professionali')
            ->multiple()
            ->enableReordering()
            ->maxFiles(10)
            ->acceptedFileTypes(['application/pdf']);
#### 2.2 Helper per Immagini UI
// Modules/UI/app/Filament/Components/SpatieImageUpload.php
class SpatieImageUpload
    public static function forLogo(string $collection = 'logos'): SpatieMediaLibraryFileUpload
        return SpatieMediaLibraryFileUpload::make('logo')
    }
}
```

#### 2.2 Helper per Immagini UI
// Modules/UI/app/Filament/Components/SpatieImageUpload.php
class SpatieImageUpload
    public static function forLogo(string $collection = 'logos'): SpatieMediaLibraryFileUpload
        return SpatieMediaLibraryFileUpload::make('logo')
            ->image()
            ->disk('public')
            ->imagePreviewHeight('100')
            ->maxSize(2048) // 2MB
            ->singleFile();
    public static function forBackground(string $collection = 'backgrounds'): SpatieMediaLibraryFileUpload
        return SpatieMediaLibraryFileUpload::make('background')
            ->imagePreviewHeight('200')
            ->maxSize(5120) // 5MB
### **Fase 3: Implementazione Progressiva**
#### 3.1 PatientResource - Priorità MASSIMA (Documenti Sensibili)
// Modules/<nome modulo>/app/Filament/Resources/PatientResource.php - getFormSchema()
// Modules/<nome modulo>/app/Filament/Resources/PatientResource.php - getFormSchema()
// Modules/<nome progetto>/app/Filament/Resources/PatientResource.php - getFormSchema()

    }

// Modules/<nome modulo>/app/Filament/Resources/PatientResource.php - getFormSchema()
// Modules/<nome modulo>/app/Filament/Resources/PatientResource.php - getFormSchema()
// Modules/<nome progetto>/app/Filament/Resources/PatientResource.php - getFormSchema()

    }

    public static function forBackground(string $collection = 'backgrounds'): SpatieMediaLibraryFileUpload
        return SpatieMediaLibraryFileUpload::make('background')
            ->imagePreviewHeight('200')
            ->maxSize(5120) // 5MB
### **Fase 3: Implementazione Progressiva**
#### 3.1 PatientResource - Priorità MASSIMA (Documenti Sensibili)
// Modules/<nome modulo>/app/Filament/Resources/PatientResource.php - getFormSchema()
// Modules/<nome progetto>/app/Filament/Resources/PatientResource.php - getFormSchema()

// Modules/<nome modulo>/app/Filament/Resources/PatientResource.php - getFormSchema()

// Modules/<nome modulo>/app/Filament/Resources/PatientResource.php - getFormSchema()
// Modules/<nome progetto>/app/Filament/Resources/PatientResource.php - getFormSchema()

// Modules/<nome modulo>/app/Filament/Resources/PatientResource.php - getFormSchema()

// Modules/<nome modulo>/app/Filament/Resources/PatientResource.php - getFormSchema()
// Modules/<nome progetto>/app/Filament/Resources/PatientResource.php - getFormSchema()
// PRIMA (FileUpload standard)
'health_card' => Forms\Components\FileUpload::make('health_card')
    ->disk('private')
    ->directory('patient-documents/health-cards')
    ->acceptedFileTypes(['image/jpeg', 'image/png', 'application/pdf'])
    ->maxSize(5120),

// DOPO (SpatieMediaLibraryFileUpload)
'health_card' => \Modules\UI\Filament\Components\SpatieDocumentUpload::forHealthCard()
    ->label(trans('<nome progetto>::patients.fields.health_card.label'))
    ->helperText(trans('<nome progetto>::patients.fields.health_card.help')),
    ->label(trans('<nome progetto>::patients.fields.health_card.label'))
    ->helperText(trans('<nome progetto>::patients.fields.health_card.help')),
#### 3.2 UI Blocks - Standardizzazione Architettura
// Modules/UI/app/Filament/Blocks/Image.php - Refactoring Completo
// PRIMA
FileUpload::make('image'),

// DOPO (SpatieMediaLibraryFileUpload)
'health_card' => \Modules\UI\Filament\Components\SpatieDocumentUpload::forHealthCard()
    ->label(trans('<nome progetto>::patients.fields.health_card.label'))
    ->helperText(trans('<nome progetto>::patients.fields.health_card.help')),
    ->label(trans('<nome progetto>::patients.fields.health_card.label'))
    ->helperText(trans('<nome progetto>::patients.fields.health_card.help')),
```

    ->label(trans('<nome progetto>::patients.fields.health_card.label'))
    ->helperText(trans('<nome progetto>::patients.fields.health_card.help')),
    ->label(trans('<nome progetto>::patients.fields.health_card.label'))
    ->helperText(trans('<nome progetto>::patients.fields.health_card.help')),
```

    ->label(trans('<nome progetto>::patients.fields.health_card.label'))
    ->helperText(trans('<nome progetto>::patients.fields.health_card.help')),
#### 3.2 UI Blocks - Standardizzazione Architettura
// Modules/UI/app/Filament/Blocks/Image.php - Refactoring Completo
// PRIMA
FileUpload::make('image'),
// DOPO
\Modules\UI\Filament\Components\SpatieImageUpload::make('image', 'content_images')
    ->imagePreviewHeight('250')
    ->conversion('thumbnail'),
### **Fase 4: Migrazione Database e Conversioni**
#### 4.1 Migrazione Dati Esistenti
// Database/Migrations/migrate_file_uploads_to_media_library.php
public function up(): void
    // Migrazione automatica dei file esistenti
    $patients = Patient::whereNotNull('health_card')->get();
```

```

### **Fase 4: Migrazione Database e Conversioni**
#### 4.1 Migrazione Dati Esistenti
// Database/Migrations/migrate_file_uploads_to_media_library.php
public function up(): void
    // Migrazione automatica dei file esistenti
    $patients = Patient::whereNotNull('health_card')->get();
    foreach($patients as $patient) {
        if($patient->health_card && Storage::exists($patient->health_card)) {
            $patient->addMediaFromUrl(Storage::url($patient->health_card))
                ->toMediaCollection('tessere_sanitarie');
        }
    }
}
```

#### 4.2 Rimozione Campi Database Obsoleti

```php
#### 4.2 Rimozione Campi Database Obsoleti
#### 4.2 Rimozione Campi Database Obsoleti
#### 4.2 Rimozione Campi Database Obsoleti
// Dopo migrazione completa - rimuovere colonne file paths
Schema::table('users', function (Blueprint $table) {
    $table->dropColumn([
        'health_card',
        'identity_document',
        'isee_certificate',
        'pregnancy_certificate',
        'certifications'
    ]);
});
// Modules/<nome modulo>/app/Models/User.php - Aggiunta registerMediaCollections
// Modules/<nome modulo>/app/Models/User.php - Aggiunta registerMediaCollections
// Modules/<nome progetto>/app/Models/User.php - Aggiunta registerMediaCollections

public function registerMediaCollections(): void
{
// Modules/<nome modulo>/app/Models/User.php - Aggiunta registerMediaCollections
// Modules/<nome modulo>/app/Models/User.php - Aggiunta registerMediaCollections
// Modules/<nome progetto>/app/Models/User.php - Aggiunta registerMediaCollections

public function registerMediaCollections(): void
{
## 🔧 Implementazione Tecnica Dettagliata
### **Media Collections Configuration**
// Modules/<nome modulo>/app/Models/User.php - Aggiunta registerMediaCollections
// Modules/<nome progetto>/app/Models/User.php - Aggiunta registerMediaCollections
    // Documenti paziente
        ->singleFile()
        ->useDisk('private');
    // Certificazioni dottore (multiple)
    $this->addMediaCollection('certificazioni_professionali')
public function registerMediaConversions(Media $media = null): void
```

---

## 🔧 Implementazione Tecnica Dettagliata
### **Media Collections Configuration**
// Modules/<nome modulo>/app/Models/User.php - Aggiunta registerMediaCollections
// Modules/<nome modulo>/app/Models/User.php - Aggiunta registerMediaCollections
// Modules/<nome modulo>/app/Models/User.php - Aggiunta registerMediaCollections
// Modules/<nome progetto>/app/Models/User.php - Aggiunta registerMediaCollections

public function registerMediaCollections(): void
{
## 🔧 Implementazione Tecnica Dettagliata
### **Media Collections Configuration**
// Modules/<nome modulo>/app/Models/User.php - Aggiunta registerMediaCollections
// Modules/<nome modulo>/app/Models/User.php - Aggiunta registerMediaCollections
// Modules/<nome modulo>/app/Models/User.php - Aggiunta registerMediaCollections
// Modules/<nome progetto>/app/Models/User.php - Aggiunta registerMediaCollections

public function registerMediaCollections(): void
{
    // Documenti paziente
        ->singleFile()
        ->useDisk('private');
    // Certificazioni dottore (multiple)
    $this->addMediaCollection('certificazioni_professionali')
public function registerMediaConversions(Media $media = null): void
    $this->addMediaConversion('thumbnail')
        ->width(300)
        ->height(300)
        ->sharpen(10)
        ->performOnCollections('tessere_sanitarie', 'documenti_identita');
    $this->addMediaConversion('preview')
        ->width(600)
        ->height(400)
### **Accessors per Backward Compatibility**
// Modules/<nome modulo>/app/Models/User.php - Accessors di transizione
// Modules/<nome modulo>/app/Models/User.php - Accessors di transizione
// Modules/<nome progetto>/app/Models/User.php - Accessors di transizione

// Modules/<nome modulo>/app/Models/User.php - Accessors di transizione
// Modules/<nome modulo>/app/Models/User.php - Accessors di transizione
// Modules/<nome progetto>/app/Models/User.php - Accessors di transizione

    $this->addMediaConversion('preview')
        ->width(600)
        ->height(400)
### **Accessors per Backward Compatibility**
// Modules/<nome modulo>/app/Models/User.php - Accessors di transizione
// Modules/<nome progetto>/app/Models/User.php - Accessors di transizione

// Modules/<nome modulo>/app/Models/User.php - Accessors di transizione

// Modules/<nome modulo>/app/Models/User.php - Accessors di transizione
// Modules/<nome progetto>/app/Models/User.php - Accessors di transizione

// Modules/<nome modulo>/app/Models/User.php - Accessors di transizione

// Modules/<nome modulo>/app/Models/User.php - Accessors di transizione
// Modules/<nome progetto>/app/Models/User.php - Accessors di transizione
/**
 * Accessor per compatibilità con codice esistente.
 * Restituisce URL del primo media nella collection health_card.
 */
public function getHealthCardAttribute(): ?string
    return $this->getFirstMediaUrl('tessere_sanitarie');
 * Accessor per array di certificazioni (dottori).
public function getCertificationsAttribute(): array
    return $this->getMedia('certificazioni_professionali')
        ->map(fn($media) => $media->getUrl())
        ->toArray();
### **View Components Integration**
{
{
    return $this->getFirstMediaUrl('tessere_sanitarie');
 * Accessor per array di certificazioni (dottori).
public function getCertificationsAttribute(): array
    return $this->getMedia('certificazioni_professionali')
        ->map(fn($media) => $media->getUrl())
        ->toArray();
### **View Components Integration**
```blade
{{-- resources/views/components/patient-documents.blade.php --}}
<div class="grid grid-cols-2 gap-4">
    @if($patient->hasMedia('tessere_sanitarie'))
        <div class="document-preview">
            <h4>{{ __('<nome progetto>::patients.health_card') }}</h4>
            <h4>{{ __('<nome progetto>::patients.health_card') }}</h4>
            <h4>{{ __('<nome progetto>::patients.health_card') }}</h4>
            <h4>{{ __('<nome progetto>::patients.health_card') }}</h4>
            <h4>{{ __('<nome progetto>::patients.health_card') }}</h4>
            <h4>{{ __('<nome progetto>::patients.health_card') }}</h4>
            <h4>{{ __('<nome progetto>::patients.health_card') }}</h4>
            <h4>{{ __('<nome progetto>::patients.health_card') }}</h4>
            <h4>{{ __('<nome progetto>::patients.health_card') }}</h4>
            <h4>{{ __('<nome progetto>::patients.health_card') }}</h4>
            <h4>{{ __('<nome progetto>::patients.health_card') }}</h4>
            <h4>{{ __('<nome progetto>::patients.health_card') }}</h4>
            <img src="{{ $patient->getFirstMediaUrl('tessere_sanitarie', 'thumbnail') }}"
                 alt="Tessera Sanitaria"
                 class="w-full h-32 object-cover rounded">
            <a href="{{ $patient->getFirstMediaUrl('tessere_sanitarie') }}"
               target="_blank"
               class="text-blue-600 text-sm">
                {{ __('<nome progetto>::common.view_document') }}
            </a>
        </div>
    @endif

    @if($patient->hasMedia('certificazioni_isee'))
        <div class="document-preview">
            <h4>{{ __('<nome progetto>::patients.isee_certificate') }}</h4>

    @if($patient->hasMedia('certificazioni_isee'))
        <div class="document-preview">
            <h4>{{ __('<nome progetto>::patients.isee_certificate') }}</h4>
                {{ __('<nome progetto>::common.view_document') }}
                {{ __('<nome progetto>::common.view_document') }}
            </a>
        </div>
    @endif
    @if($patient->hasMedia('certificazioni_isee'))
            <h4>{{ __('<nome progetto>::patients.isee_certificate') }}</h4>
            <h4>{{ __('<nome progetto>::patients.isee_certificate') }}</h4>
            <h4>{{ __('<nome progetto>::patients.isee_certificate') }}</h4>
            <h4>{{ __('<nome progetto>::patients.isee_certificate') }}</h4>
            <h4>{{ __('<nome progetto>::patients.isee_certificate') }}</h4>
            <h4>{{ __('<nome progetto>::patients.isee_certificate') }}</h4>
            <div class="bg-red-100 h-32 flex items-center justify-center rounded">
                <i class="fas fa-file-pdf text-red-600 text-3xl"></i>
            </div>
            <a href="{{ $patient->getFirstMediaUrl('certificazioni_isee') }}"
               target="_blank"
                {{ __('<nome progetto>::common.download_pdf') }}
                {{ __('<nome progetto>::common.download_pdf') }}
</div>
## 🚀 Vantaggi della Migrazione
               class="text-blue-600 text-sm">
                {{ __('<nome progetto>::common.download_pdf') }}
               class="text-blue-600 text-sm">
               class="text-blue-600 text-sm">
                {{ __('<nome progetto>::common.download_pdf') }}
                {{ __('<nome progetto>::common.download_pdf') }}
            </a>
        </div>
    @endif
                {{ __('<nome progetto>::common.download_pdf') }}
                {{ __('<nome progetto>::common.download_pdf') }}
</div>
## 🚀 Vantaggi della Migrazione
               class="text-blue-600 text-sm">
                {{ __('<nome progetto>::common.download_pdf') }}
               class="text-blue-600 text-sm">
               class="text-blue-600 text-sm">
                {{ __('<nome progetto>::common.download_pdf') }}
                {{ __('<nome progetto>::common.download_pdf') }}
            </a>
        </div>
    @endif
                {{ __('<nome progetto>::common.download_pdf') }}
                {{ __('<nome progetto>::common.download_pdf') }}
</div>
## 🚀 Vantaggi della Migrazione
### **Tecnici**
- ✅ **Conversioni Automatiche**: Thumbnail, preview, optimized images
- ✅ **Storage Flessibile**: Multiple disks, cloud storage ready
- ✅ **Meta Data**: Tracking automatico di size, type, nome originale
- ✅ **Security**: Private/public disk management integrato
- ✅ **Performance**: Lazy loading, CDN ready, caching automatico

### **Business Logic**
- ✅ **Audit Trail**: Chi ha caricato cosa e quando
- ✅ **Versioning**: Storia completa delle modifiche documenti
- ✅ **Compliance**: GDPR ready con deletion policies
- ✅ **Multi-tenant**: Isolamento automatico per studio

### **Developer Experience**
- ✅ **Type Safety**: Interface HasMedia garantisce contratti
- ✅ **IDE Support**: Autocompletamento metodi media
- ✅ **Testing**: Mock integrato per unit tests
- ✅ **Documentation**: Spatie docs comprehensive

### **User Experience**
- ✅ **Drag & Drop**: Upload intuitivo
- ✅ **Preview**: Anteprima immediata documenti
- ✅ **Progress**: Indicatori di upload avanzati
- ✅ **Error Handling**: Gestione errori professionale

---

## 🛡️ Sicurezza e Privacy
### **GDPR Compliance**

---

## 🛡️ Sicurezza e Privacy
### **GDPR Compliance**
## 🛡️ Sicurezza e Privacy
### **GDPR Compliance**
// Auto-deletion per privacy compliance
$this->addMediaCollection('documenti_temporanei')
    ->acceptsMimeTypes(['application/pdf'])
    ->useDisk('temp')
    ->deleteIfFileExists(true);
// Retention policies
public function scopeExpiredDocuments($query)
    return $query->whereHas('media', function($q) {
        $q->where('created_at', '<', now()->subYears(7));
    });
### **Access Control**
// Policy-based access
public function downloadDocument(Media $media): Response
    $this->authorize('download', $media);

// Retention policies
public function scopeExpiredDocuments($query)
    return $query->whereHas('media', function($q) {
        $q->where('created_at', '<', now()->subYears(7));
    });
### **Access Control**
// Policy-based access
public function downloadDocument(Media $media): Response
    $this->authorize('download', $media);
    if($media->collection_name === 'tessere_sanitarie') {
        // Log accesso a documento sensibile
        activity()
            ->performedOn($media)
            ->log('downloaded_health_card');
    }

    return response()->download($media->getPath());
## 📋 Checklist Migrazione
    }

    return response()->download($media->getPath());
## 📋 Checklist Migrazione
    return response()->download($media->getPath());
## 📋 Checklist Migrazione
### **Pre-Migrazione**
- [ ] Backup completo database e files
- [ ] Analisi spazio disco necessario (conversioni)
- [ ] Test environment setup
- [ ] Performance baseline measurement

### **Durante Migrazione**
- [ ] Implementazione per feature (non tutto insieme)
- [ ] Test regression dopo ogni batch
- [ ] Monitoring storage usage
- [ ] User communication su downtime

### **Post-Migrazione**
- [ ] Cleanup file obsoleti
- [ ] Performance comparison
- [ ] User training su nuove features
- [ ] Documentation update completa

---

## 🔗 Collegamenti e Riferimenti
### **Documentazione Correlata**

---

## 🔗 Collegamenti e Riferimenti
### **Documentazione Correlata**
## 🔗 Collegamenti e Riferimenti
### **Documentazione Correlata**
- [Spatie Media Library Official Docs](https://spatie.be/project_docs/laravel-medialibrary)
- [Filament Plugin Documentation](https://filamentphp.com/plugins/filament-spatie-media-library)
- [UI Components Docs](./filament-components-rules.md)
- [Modulo Generico Models Architecture](../<nome modulo>/docs/models-architecture.md)
- [Spatie Media Library Official Docs](https://spatie.be/docs/laravel-medialibrary)
- [<nome progetto> Models Architecture](../<nome progetto>/docs/models-architecture.md)

- [Spatie Media Library Official Docs](https://spatie.be/docs/laravel-medialibrary)
- [<nome progetto> Models Architecture](../<nome progetto>/docs/models-architecture.md)

- [Spatie Media Library Official Docs](https://spatie.be/docs/laravel-medialibrary)
- [<nome progetto> Models Architecture](../<nome progetto>/docs/models-architecture.md)
### **Repository e Risorse**
- [GitHub Filament Plugin](https://github.com/filamentphp/spatie-laravel-media-library-plugin)
- [Spatie Media Library](https://github.com/spatie/laravel-medialibrary)
## 📝 Note di Implementazione

---

## 🔗 Collegamenti e Riferimenti

### **Documentazione Correlata**
- [Spatie Media Library Official Docs](https://spatie.be/docs/laravel-medialibrary)
- [<nome progetto> Models Architecture](../<nome progetto>/docs/models-architecture.md)

- [Spatie Media Library Official Docs](https://spatie.be/docs/laravel-medialibrary)
- [<nome progetto> Models Architecture](../<nome progetto>/docs/models-architecture.md)

### **Repository e Risorse**
- [GitHub Filament Plugin](https://github.com/filamentphp/spatie-laravel-media-library-plugin)
- [Spatie Media Library](https://github.com/spatie/laravel-medialibrary)
## 📝 Note di Implementazione
### **Ordine di Priorità**
1. **CRITICO**: PatientResource (documenti sensibili)
2. **ALTO**: DoctorResource (certificazioni professionali)
3. **MEDIO**: UI Blocks (contenuti pubblici)
4. **BASSO**: Appearance pages (configurazioni admin)

### **Rollback Strategy**
- Mantenere FileUpload come fallback per 30 giorni
- Feature flags per switch graduale
- Monitoring errori upload dettagliato
- Rollback automatico su threshold errori

### **Performance Considerations**
- Conversions su queue per files grandi
- CDN configuration per immagini pubbliche
- Database indexing su media collections
- Cleanup automatico temporary uploads
*Compatibilità: Laraxot , Spatie Media Library 11.x, Filament 3.x*
*Compatibilità: Laraxot , Spatie Media Library 11.x, Filament 3.x*
*Compatibilità: Laraxot <nome progetto>, Spatie Media Library 11.x, Filament 3.x*
*Compatibilità: Laraxot , Spatie Media Library 11.x, Filament 3.x*
*Compatibilità: Laraxot , Spatie Media Library 11.x, Filament 3.x*
*Compatibilità: Laraxot <nome progetto>, Spatie Media Library 11.x, Filament 3.x*

---

*Ultimo aggiornamento: Dicembre 2024*
*Versione: 1.0*
*Compatibilità: Laraxot <nome progetto>, Spatie Media Library 11.x, Filament 3.x*
*Compatibilità: Laraxot , Spatie Media Library 11.x, Filament 3.x*
*Compatibilità: Laraxot , Spatie Media Library 11.x, Filament 3.x*
*Ultimo aggiornamento: Dicembre 2024*
*Versione: 1.0*
*Compatibilità: Laraxot , Spatie Media Library 11.x, Filament 3.x*
*Compatibilità: Laraxot <nome progetto>, Spatie Media Library 11.x, Filament 3.x*
*Compatibilità: Laraxot <nome progetto>, Spatie Media Library 11.x, Filament 3.x*
*Compatibilità: Laraxot , Spatie Media Library 11.x, Filament 3.x*
*Compatibilità: Laraxot , Spatie Media Library 11.x, Filament 3.x*
*Ultimo aggiornamento: Dicembre 2024*
*Versione: 1.0*
*Compatibilità: Laraxot , Spatie Media Library 11.x, Filament 3.x*
*Compatibilità: Laraxot <nome progetto>, Spatie Media Library 11.x, Filament 3.x*
*Ultimo aggiornamento: Dicembre 2024*
*Versione: 1.0*
*Compatibilità: Laraxot , Spatie Media Library 11.x, Filament 3.x*
*Compatibilità: Laraxot <nome progetto>, Spatie Media Library 11.x, Filament 3.x*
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

### **Biologia & Chimica del Codice**
- **DNA Superiore**: Architettura genetica più robusta con conversioni automatiche
- **Sistema Immunitario**: Resistenza naturale a bug comuni di file handling
- **Metabolismo**: Processamento più efficiente di upload, conversioni, storage
- **Reazioni Catalitiche**: Conversioni automatiche accelerano workflow

### **Politica & Governance**
- **Democrazia Tecnologica**: Seguire standard di comunità vs autorità interna
- **Transparency**: Comportamenti predicibili e documentati
- **Accountability**: Responsabilità verso utenti finali per soluzioni stabili

---

## 📊 Situazione Attuale (Analisi Completa)

### ✅ **Già Migrati a SpatieMediaLibraryFileUpload**
```php
// User Profile
SpatieMediaLibraryFileUpload::make('photo_profile')

// Notify Themes
SpatieMediaLibraryFileUpload::make('logo_src')

// UI Blocks
SpatieMediaLibraryFileUpload::make('image') // ImageSpatie
SpatieMediaLibraryFileUpload::make('video') // VideoSpatie

// CMS Menu
SpatieMediaLibraryFileUpload::make('image')

// Gallery Components
SpatieMediaLibraryFileUpload::make('image') // ImagesGallery
```

### ❌ **Da Migrare (FileUpload Standard)**
```php
// PatientResource (4 documenti)
Forms\Components\FileUpload::make('health_card')
Forms\Components\FileUpload::make('identity_document')
Forms\Components\FileUpload::make('isee_certificate')
Forms\Components\FileUpload::make('pregnancy_certificate')

// DoctorResource
Forms\Components\FileUpload::make('certifications')

// UI Blocks Standard
FileUpload::make('image') // Image block
FileUpload::make('background') // Hero block
FileUpload::make('logo') // InfoBlock, LogoBlock

// Appearance Pages
FileUpload::make('logo') // Logo page
FileUpload::make('background') // Background, Footer, HeaderNav
FileUpload::make('logo_header') // Metatag
```

### 🏗️ **Architettura HasMedia Esistente**

**SCOPERTA CRUCIALE**: I modelli principali implementano già `HasMedia`!

```php
// BaseModel  - IMPLEMENTA GIÀ HasMedia + InteractsWithMedia
// BaseModel  - IMPLEMENTA GIÀ HasMedia + InteractsWithMedia
// BaseModel  - IMPLEMENTA GIÀ HasMedia + InteractsWithMedia
abstract class BaseModel extends Model implements HasMedia
{
    use InteractsWithMedia;
    // ... User, Patient, Doctor ereditano automaticamente!
}

// BaseProfile User Module - IMPLEMENTA GIÀ
abstract class BaseProfile extends BaseModel implements ProfileContract
{
    use InteractsWithMedia;
    // ... Profili utente pronti!
}

// BaseTenant - IMPLEMENTA GIÀ
abstract class BaseTenant extends BaseModel implements HasAvatar, HasMedia
{
    use InteractsWithMedia;
    // ... Tenant multi-studio pronti!
}
```

---

## 🎯 Strategia di Migrazione

### **Fase 1: Documentazione e Preparazione**

#### 1.1 Analisi Impatto Collections
Ogni tipo di documento dovrà avere la sua collection specifica:

```php
// Patient Documents Collections
'health_card' => 'tessere_sanitarie'
'identity_document' => 'documenti_identita'
'isee_certificate' => 'certificazioni_isee'
'pregnancy_certificate' => 'certificati_gravidanza'

// Doctor Documents Collections
'certifications' => 'certificazioni_professionali'

// UI/Appearance Collections
'logos' => 'loghi_sistema'
'backgrounds' => 'sfondi_interfaccia'
'headers' => 'intestazioni'
```

#### 1.2 Configurazione Media Collections

```php
// In ogni modello che usa media
public function registerMediaCollections(): void
{
    $this->addMediaCollection('tessere_sanitarie')
        ->acceptsMimeTypes(['image/jpeg', 'image/png', 'application/pdf'])
        ->singleFile();

    $this->addMediaCollection('documenti_identita')
        ->acceptsMimeTypes(['image/jpeg', 'image/png', 'application/pdf'])
        ->singleFile();

    $this->addMediaCollection('certificazioni_isee')
        ->acceptsMimeTypes(['application/pdf'])
        ->singleFile();

    $this->addMediaCollection('certificati_gravidanza')
        ->acceptsMimeTypes(['application/pdf'])
        ->singleFile();
}
```

### **Fase 2: Migrazione Componenti UI Base**

#### 2.1 Creazione Componenti Standardizzati

```php
// Modules/UI/app/Filament/Components/SpatieDocumentUpload.php
class SpatieDocumentUpload
{
    public static function make(string $name, string $collection): SpatieMediaLibraryFileUpload
    {
        return SpatieMediaLibraryFileUpload::make($name)
            ->collection($collection)
            ->disk('local')
            ->preserveFilenames()
            ->openable()
            ->downloadable()
            ->previewable()
            ->maxSize(10240) // 10MB
            ->acceptedFileTypes(['image/jpeg', 'image/png', 'application/pdf']);
    }

    public static function forHealthCard(): SpatieMediaLibraryFileUpload
    {
        return static::make('health_card', 'tessere_sanitarie')
            ->imagePreviewHeight('150')
            ->maxSize(5120); // 5MB per documenti leggeri
    }

    public static function forCertifications(): SpatieMediaLibraryFileUpload
    {
        return static::make('certifications', 'certificazioni_professionali')
            ->multiple()
            ->enableReordering()
            ->maxFiles(10)
            ->acceptedFileTypes(['application/pdf']);
    }
}
```

#### 2.2 Helper per Immagini UI

```php
// Modules/UI/app/Filament/Components/SpatieImageUpload.php
class SpatieImageUpload
{
    public static function forLogo(string $collection = 'logos'): SpatieMediaLibraryFileUpload
    {
        return SpatieMediaLibraryFileUpload::make('logo')
            ->collection($collection)
            ->image()
            ->disk('public')
            ->imagePreviewHeight('100')
            ->maxSize(2048) // 2MB
            ->singleFile();
    }

    public static function forBackground(string $collection = 'backgrounds'): SpatieMediaLibraryFileUpload
    {
        return SpatieMediaLibraryFileUpload::make('background')
            ->collection($collection)
            ->image()
            ->disk('public')
            ->imagePreviewHeight('200')
            ->maxSize(5120) // 5MB
            ->singleFile();
    }
}
```

### **Fase 3: Implementazione Progressiva**

#### 3.1 PatientResource - Priorità MASSIMA (Documenti Sensibili)

```php
// Modules/<nome modulo>/app/Filament/Resources/PatientResource.php - getFormSchema()
// Modules/<nome modulo>/app/Filament/Resources/PatientResource.php - getFormSchema()
// Modules/<nome modulo>/app/Filament/Resources/PatientResource.php - getFormSchema()

// PRIMA (FileUpload standard)
'health_card' => Forms\Components\FileUpload::make('health_card')
    ->disk('private')
    ->directory('patient-documents/health-cards')
    ->acceptedFileTypes(['image/jpeg', 'image/png', 'application/pdf'])
    ->maxSize(5120),

// DOPO (SpatieMediaLibraryFileUpload)
'health_card' => \Modules\UI\Filament\Components\SpatieDocumentUpload::forHealthCard()
    ->label(trans('<nome progetto>::patients.fields.health_card.label'))
    ->helperText(trans('<nome progetto>::patients.fields.health_card.help')),
```

#### 3.2 UI Blocks - Standardizzazione Architettura

```php
// Modules/UI/app/Filament/Blocks/Image.php - Refactoring Completo

// PRIMA
FileUpload::make('image'),

// DOPO
\Modules\UI\Filament\Components\SpatieImageUpload::make('image', 'content_images')
    ->imagePreviewHeight('250')
    ->conversion('thumbnail'),
```

### **Fase 4: Migrazione Database e Conversioni**

#### 4.1 Migrazione Dati Esistenti

```php
// Database/Migrations/migrate_file_uploads_to_media_library.php
public function up(): void
{
    // Migrazione automatica dei file esistenti
    $patients = Patient::whereNotNull('health_card')->get();

    foreach($patients as $patient) {
        if($patient->health_card && Storage::exists($patient->health_card)) {
            $patient->addMediaFromUrl(Storage::url($patient->health_card))
                ->toMediaCollection('tessere_sanitarie');
        }
    }
}
```

#### 4.2 Rimozione Campi Database Obsoleti

```php
// Dopo migrazione completa - rimuovere colonne file paths
Schema::table('users', function (Blueprint $table) {
    $table->dropColumn([
        'health_card',
        'identity_document',
        'isee_certificate',
        'pregnancy_certificate',
        'certifications'
    ]);
});
```

---

## 🔧 Implementazione Tecnica Dettagliata

### **Media Collections Configuration**

```php
// Modules/<nome modulo>/app/Models/User.php - Aggiunta registerMediaCollections
// Modules/<nome modulo>/app/Models/User.php - Aggiunta registerMediaCollections
// Modules/<nome modulo>/app/Models/User.php - Aggiunta registerMediaCollections

public function registerMediaCollections(): void
{
    // Documenti paziente
    $this->addMediaCollection('tessere_sanitarie')
        ->acceptsMimeTypes(['image/jpeg', 'image/png', 'application/pdf'])
        ->singleFile()
        ->useDisk('private');

    $this->addMediaCollection('documenti_identita')
        ->acceptsMimeTypes(['image/jpeg', 'image/png', 'application/pdf'])
        ->singleFile()
        ->useDisk('private');

    $this->addMediaCollection('certificazioni_isee')
        ->acceptsMimeTypes(['application/pdf'])
        ->singleFile()
        ->useDisk('private');

    $this->addMediaCollection('certificati_gravidanza')
        ->acceptsMimeTypes(['application/pdf'])
        ->singleFile()
        ->useDisk('private');

    // Certificazioni dottore (multiple)
    $this->addMediaCollection('certificazioni_professionali')
        ->acceptsMimeTypes(['application/pdf'])
        ->useDisk('private');
}

public function registerMediaConversions(Media $media = null): void
{
    $this->addMediaConversion('thumbnail')
        ->width(300)
        ->height(300)
        ->sharpen(10)
        ->performOnCollections('tessere_sanitarie', 'documenti_identita');

    $this->addMediaConversion('preview')
        ->width(600)
        ->height(400)
        ->performOnCollections('tessere_sanitarie', 'documenti_identita');
}
```

### **Accessors per Backward Compatibility**

```php
// Modules/<nome modulo>/app/Models/User.php - Accessors di transizione
// Modules/<nome modulo>/app/Models/User.php - Accessors di transizione
// Modules/<nome modulo>/app/Models/User.php - Accessors di transizione

/**
 * Accessor per compatibilità con codice esistente.
 * Restituisce URL del primo media nella collection health_card.
 */
public function getHealthCardAttribute(): ?string
{
    return $this->getFirstMediaUrl('tessere_sanitarie');
}

/**
 * Accessor per array di certificazioni (dottori).
 */
public function getCertificationsAttribute(): array
{
    return $this->getMedia('certificazioni_professionali')
        ->map(fn($media) => $media->getUrl())
        ->toArray();
}
```

### **View Components Integration**

```blade
{{-- resources/views/components/patient-documents.blade.php --}}
<div class="grid grid-cols-2 gap-4">
    @if($patient->hasMedia('tessere_sanitarie'))
        <div class="document-preview">
            <h4>{{ __('<nome progetto>::patients.health_card') }}</h4>
            <img src="{{ $patient->getFirstMediaUrl('tessere_sanitarie', 'thumbnail') }}"
                 alt="Tessera Sanitaria"
                 class="w-full h-32 object-cover rounded">
            <a href="{{ $patient->getFirstMediaUrl('tessere_sanitarie') }}"
               target="_blank"
               class="text-blue-600 text-sm">
                {{ __('<nome progetto>::common.view_document') }}
            </a>
        </div>
    @endif

    @if($patient->hasMedia('certificazioni_isee'))
        <div class="document-preview">
            <h4>{{ __('<nome progetto>::patients.isee_certificate') }}</h4>
            <div class="bg-red-100 h-32 flex items-center justify-center rounded">
                <i class="fas fa-file-pdf text-red-600 text-3xl"></i>
            </div>
            <a href="{{ $patient->getFirstMediaUrl('certificazioni_isee') }}"
               target="_blank"
               class="text-blue-600 text-sm">
                {{ __('<nome progetto>::common.download_pdf') }}
            </a>
        </div>
    @endif
</div>
```

---

## 🚀 Vantaggi della Migrazione

### **Tecnici**
- ✅ **Conversioni Automatiche**: Thumbnail, preview, optimized images
- ✅ **Storage Flessibile**: Multiple disks, cloud storage ready
- ✅ **Meta Data**: Tracking automatico di size, type, nome originale
- ✅ **Security**: Private/public disk management integrato
- ✅ **Performance**: Lazy loading, CDN ready, caching automatico

### **Business Logic**
- ✅ **Audit Trail**: Chi ha caricato cosa e quando
- ✅ **Versioning**: Storia completa delle modifiche documenti
- ✅ **Compliance**: GDPR ready con deletion policies
- ✅ **Multi-tenant**: Isolamento automatico per studio

### **Developer Experience**
- ✅ **Type Safety**: Interface HasMedia garantisce contratti
- ✅ **IDE Support**: Autocompletamento metodi media
- ✅ **Testing**: Mock integrato per unit tests
- ✅ **Documentation**: Spatie docs comprehensive

### **User Experience**
- ✅ **Drag & Drop**: Upload intuitivo
- ✅ **Preview**: Anteprima immediata documenti
- ✅ **Progress**: Indicatori di upload avanzati
- ✅ **Error Handling**: Gestione errori professionale

---

## 🛡️ Sicurezza e Privacy

### **GDPR Compliance**
```php
// Auto-deletion per privacy compliance
$this->addMediaCollection('documenti_temporanei')
    ->acceptsMimeTypes(['application/pdf'])
    ->useDisk('temp')
    ->deleteIfFileExists(true);

// Retention policies
public function scopeExpiredDocuments($query)
{
    return $query->whereHas('media', function($q) {
        $q->where('created_at', '<', now()->subYears(7));
    });
}
```

### **Access Control**
```php
// Policy-based access
public function downloadDocument(Media $media): Response
{
    $this->authorize('download', $media);

    if($media->collection_name === 'tessere_sanitarie') {
        // Log accesso a documento sensibile
        activity()
            ->performedOn($media)
            ->log('downloaded_health_card');
    }

    return response()->download($media->getPath());
}
```

---

## 📋 Checklist Migrazione

### **Pre-Migrazione**
- [ ] Backup completo database e files
- [ ] Analisi spazio disco necessario (conversioni)
- [ ] Test environment setup
- [ ] Performance baseline measurement

### **Durante Migrazione**
- [ ] Implementazione per feature (non tutto insieme)
- [ ] Test regression dopo ogni batch
- [ ] Monitoring storage usage
- [ ] User communication su downtime

### **Post-Migrazione**
- [ ] Cleanup file obsoleti
- [ ] Performance comparison
- [ ] User training su nuove features
- [ ] Documentation update completa

---

## 🔗 Collegamenti e Riferimenti

### **Documentazione Correlata**
- [Spatie Media Library Official Docs](https://spatie.be/project_docs/laravel-medialibrary)
- [Filament Plugin Documentation](https://filamentphp.com/plugins/filament-spatie-media-library)
- [UI Components Docs](./filament-components-rules.md)
- [Modulo Generico Models Architecture](../<nome modulo>/docs/models-architecture.md)

### **Repository e Risorse**
- [GitHub Filament Plugin](https://github.com/filamentphp/spatie-laravel-media-library-plugin)
- [Spatie Media Library](https://github.com/spatie/laravel-medialibrary)

---

## 📝 Note di Implementazione

### **Ordine di Priorità**
1. **CRITICO**: PatientResource (documenti sensibili)
2. **ALTO**: DoctorResource (certificazioni professionali)
3. **MEDIO**: UI Blocks (contenuti pubblici)
4. **BASSO**: Appearance pages (configurazioni admin)

### **Rollback Strategy**
- Mantenere FileUpload come fallback per 30 giorni
- Feature flags per switch graduale
- Monitoring errori upload dettagliato
- Rollback automatico su threshold errori

### **Performance Considerations**
- Conversions su queue per files grandi
- CDN configuration per immagini pubbliche
- Database indexing su media collections
- Cleanup automatico temporary uploads

---

*Ultimo aggiornamento: Dicembre 2024*
*Versione: 1.0*
*Compatibilità: Laraxot , Spatie Media Library 11.x, Filament 3.x*
*Compatibilità: Laraxot , Spatie Media Library 11.x, Filament 3.x*
*Compatibilità: Laraxot , Spatie Media Library 11.x, Filament 3.x*


---

## Fonte: `docs/standards/README.md`

# Standard UI

Questo documento contiene gli standard specifici per il modulo UI.

## Componenti

### Nomenclatura
- Nome in PascalCase
- Prefisso `XotBase` per le classi base
- Suffisso `Component` per i componenti Blade
- Suffisso `Widget` per i widget Filament

### Struttura
```php
namespace Modules\UI\app\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class XotBaseButton extends Component
{
    public function __construct(
        public string $type = 'button',
        public ?string $color = null,
        public ?string $size = null,
        public bool $disabled = false
    ) {}

    public function render(): View
    {
        return view('ui::components.button');
    }
}
```

### Blade
- Utilizzare componenti Blade per tutto
- Evitare direttive personalizzate
- Mantenere la logica nel componente PHP
- Utilizzare slots per contenuto dinamico

### Stili
- Utilizzare Tailwind CSS
- Evitare CSS personalizzato
- Utilizzare variabili CSS per colori e dimensioni
- Mantenere la coerenza visiva

## Widgets Filament

### Nomenclatura
- Nome in PascalCase
- Suffisso `Widget`
- Prefisso `XotBase` per le classi base

### Struttura
```php
namespace Modules\UI\app\Filament\Widgets;

use Filament\Widgets\Widget;

class XotBaseStatsOverview extends Widget
{
    protected static string $view = 'ui::widgets.stats-overview';

    protected function getViewData(): array
    {
        return [
            'stats' => $this->getStats(),
        ];
    }
}
```

### Performance
- Ottimizzare le query
- Utilizzare cache quando appropriato
- Evitare N+1 query
- Lazy loading per dati pesanti

## Temi

### Struttura
- Un tema per tenant
- Estensione del tema base
- Override solo delle variabili necessarie
- Documentazione delle variabili disponibili

### Personalizzazione
- Utilizzare variabili CSS
- Mantenere la coerenza
- Documentare le personalizzazioni
- Testare su tutti i dispositivi

## Accessibilità

### Requisiti
- WCAG 2.1 AA compliance
- Supporto screen reader
- Navigazione da tastiera
- Contrasto sufficiente

### Testing
- Test automatici
- Test manuali
- Test con screen reader
- Test su diversi dispositivi

## Performance Frontend

### Ottimizzazioni
- Lazy loading immagini
- Code splitting
- Minificazione assets
- Cache browser

### Monitoring
- Core Web Vitals
- Performance budget
- Errori JavaScript
- Tempi di caricamento
## Collegamenti tra versioni di README.md
* [README.md](bashscripts/docs/README.md)
* [README.md](bashscripts/docs/it/README.md)
* [README.md](docs/laravel-app/phpstan/README.md)
* [README.md](docs/laravel-app/README.md)
* [README.md](docs/moduli/struttura/README.md)
* [README.md](docs/moduli/README.md)
* [README.md](docs/moduli/manutenzione/README.md)
* [README.md](docs/moduli/core/README.md)
* [README.md](docs/moduli/installati/README.md)
* [README.md](docs/moduli/comandi/README.md)
* [README.md](docs/phpstan/README.md)
* [README.md](docs/README.md)
* [README.md](docs/module-links/README.md)
* [README.md](docs/troubleshooting/git-conflicts/README.md)
* [README.md](docs/tecnico/laraxot/README.md)
* [README.md](docs/modules/README.md)
* [README.md](docs/conventions/README.md)
* [README.md](docs/amministrazione/backup/README.md)
* [README.md](docs/amministrazione/monitoraggio/README.md)
* [README.md](docs/amministrazione/deployment/README.md)
* [README.md](docs/translations/README.md)
* [README.md](docs/roadmap/README.md)
* [README.md](docs/ide/cursor/README.md)
* [README.md](docs/implementazione/api/README.md)
* [README.md](docs/implementazione/testing/README.md)
* [README.md](docs/implementazione/pazienti/README.md)
* [README.md](docs/implementazione/ui/README.md)
* [README.md](docs/implementazione/dental/README.md)
* [README.md](docs/implementazione/core/README.md)
* [README.md](docs/implementazione/reporting/README.md)
* [README.md](docs/implementazione/isee/README.md)
* [README.md](docs/it/README.md)
* [README.md](laravel/vendor/mockery/mockery/docs/README.md)
* [README.md](../../../Chart/docs/README.md)
* [README.md](../../../Reporting/docs/README.md)
* [README.md](../../../Gdpr/docs/phpstan/README.md)
* [README.md](../../../Gdpr/docs/README.md)
* [README.md](../../../Notify/docs/phpstan/README.md)
* [README.md](../../../Notify/docs/README.md)
* [README.md](../../../Xot/docs/filament/README.md)
* [README.md](../../../Xot/docs/phpstan/README.md)
* [README.md](../../../Xot/docs/exceptions/README.md)
* [README.md](../../../Xot/docs/README.md)
* [README.md](../../../Xot/docs/standards/README.md)
* [README.md](../../../Xot/docs/conventions/README.md)
* [README.md](../../../Xot/docs/development/README.md)
* [README.md](../../../Dental/docs/README.md)
* [README.md](../../../User/docs/phpstan/README.md)
* [README.md](../../../User/docs/README.md)
* [README.md](../../../User/docs/README.md)
* [README.md](../../../UI/docs/phpstan/README.md)
* [README.md](../../../UI/docs/README.md)
* [README.md](../../../UI/docs/standards/README.md)
* [README.md](../../../UI/docs/themes/README.md)
* [README.md](../../../UI/docs/components/README.md)
* [README.md](../../../Lang/docs/phpstan/README.md)
* [README.md](../../../Lang/docs/README.md)
* [README.md](../../../Job/docs/phpstan/README.md)
* [README.md](../../../Job/docs/README.md)
* [README.md](../../../Media/docs/phpstan/README.md)
* [README.md](../../../Media/docs/README.md)
* [README.md](../../../Tenant/docs/phpstan/README.md)
* [README.md](../../../Tenant/docs/README.md)
* [README.md](../../../Activity/docs/phpstan/README.md)
* [README.md](../../../Activity/docs/README.md)
* [README.md](../../../Patient/docs/README.md)
* [README.md](../../../Patient/docs/standards/README.md)
* [README.md](../../../Patient/docs/value-objects/README.md)
* [README.md](../../../Cms/docs/blocks/README.md)
* [README.md](../../../Cms/docs/README.md)
* [README.md](../../../Cms/docs/standards/README.md)
* [README.md](../../../Cms/docs/content/README.md)
* [README.md](../../../Cms/docs/frontoffice/README.md)
* [README.md](../../../Cms/docs/components/README.md)
* [README.md](../../../../Themes/Two/docs/README.md)
* [README.md](../../../../Themes/One/docs/README.md)


---

## Fonte: `docs/standards/accessibility.md`

# Standard di Accessibilità

## 🎯 WCAG 2.1

### Livello A
- [ ] 1.1.1 Contenuti non testuali
- [ ] 1.2.1 Solo audio e solo video preregistrati
- [ ] 1.2.2 Sottotitoli per video preregistrati
- [ ] 1.3.1 Informazioni e relazioni
- [ ] 1.3.2 Sequenza significativa
- [ ] 1.3.3 Caratteristiche sensoriali
- [ ] 1.4.1 Uso del colore
- [ ] 1.4.2 Controllo audio
- [ ] 2.1.1 Tastiera
- [ ] 2.1.2 Nessuna trappola per la tastiera
- [ ] 2.2.1 Timing regolabile
- [ ] 2.2.2 Pausa, ferma, nascondi
- [ ] 2.3.1 Tre lampeggi o soglia inferiore
- [ ] 2.4.1 Evitare blocchi
- [ ] 2.4.2 Titoli di pagina
- [ ] 2.4.3 Ordine focus
- [ ] 2.4.4 Scopo del link
- [ ] 3.1.1 Lingua della pagina
- [ ] 3.2.1 Al focus
- [ ] 3.2.2 All'input
- [ ] 3.3.1 Identificazione errore
- [ ] 3.3.2 Etichette o istruzioni
- [ ] 4.1.1 Parsing
- [ ] 4.1.2 Nome, ruolo, valore

### Livello AA
- [ ] 1.2.4 Sottotitoli per video live
- [ ] 1.2.5 Descrizione audio per video preregistrati
- [ ] 1.4.3 Contrasto minimo
- [ ] 1.4.4 Ridimensionamento testo
- [ ] 1.4.5 Immagini di testo
- [ ] 2.4.5 Percorsi multipli
- [ ] 2.4.6 Intestazioni ed etichette
- [ ] 2.4.7 Focus visibile
- [ ] 3.1.2 Lingua parti
- [ ] 3.2.3 Navigazione coerente
- [ ] 3.2.4 Identificazione coerente
- [ ] 3.3.3 Suggerimenti per errori
- [ ] 3.3.4 Prevenzione errori

## 🛠️ Strumenti

### Validatori
- [WAVE](https://wave.webaim.org/)
- [aXe](https://www.deque.com/axe/)
- [Lighthouse](https://developers.google.com/web/tools/lighthouse)

### Screen Reader
- [NVDA](https://www.nvaccess.org/)
- [JAWS](https://www.freedomscientific.com/products/software/jaws/)
- [VoiceOver](https://www.apple.com/accessibility/mac/vision/)

## 📝 Checklist

### HTML
```html
<!-- Struttura semantica -->
<header>
  <nav aria-label="Navigazione principale">
    <ul>
      <li><a href="/">Home</a></li>
    </ul>
  </nav>
</header>

<main>
  <h1>Titolo principale</h1>

  <section aria-labelledby="section-title">
    <h2 id="section-title">Titolo sezione</h2>
    <p>Contenuto</p>
  </section>
</main>

<footer>
  <p>Copyright © 2024</p>
</footer>
```

### Form
```html
<form>
  <div class="form-group">
    <label for="email">Email</label>
    <input
      type="email"
      id="email"
      name="email"
      required
      aria-required="true"
      aria-describedby="email-help"
    >
    <small id="email-help">Inserisci la tua email</small>
  </div>

  <button type="submit">Invia</button>
</form>
```

### Immagini
```html
<img
  src="logo.png"
  alt="Logo dell'azienda"
  width="200"
  height="100"
>
```

## 🔗 Collegamenti
- [Performance](domain-11.md)
- [UI Standards](domain-11.md)
- [Componenti Base](domain-02.md)


---

## Fonte: `docs/standards/auth-form-standards.md`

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
    </div>
  </div>
</div>
```

### Intestazione
```html
<div class="sm:mx-auto sm:w-full sm:max-w-md">
  <img class="mx-auto h-12 w-auto" src="logo.svg" alt="Logo">
  <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900">
    Titolo del Form
  </h2>
  <p class="mt-2 text-center text-sm text-gray-600">
    Sottotitolo o descrizione
  </p>
</div>
```

### Form
```html
<form class="space-y-6">
  <div>
    <label class="block text-sm font-medium text-gray-700">
      Email
    </label>
    <div class="mt-1">
      <input
        type="email"
        class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-primary-500 focus:border-primary-500 sm:text-sm"
      >
    </div>
  </div>

  <!-- Altri campi -->

  <div>
    <button
      type="submit"
      class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500"
    >
      Invia
    </button>
  </div>
</form>
```

## Responsive Design

### Mobile
- Form a larghezza piena
- Padding ridotto
- Stack verticale per tutti gli elementi

```scss
// Mobile (default)
.auth-container {
  @apply px-4 py-8;
}

.auth-form {
  @apply w-full;
}
```

### Tablet e Desktop
- Form centrato con larghezza massima
- Padding aumentato
- Possibile layout a due colonne per alcuni elementi

```scss
// Tablet (sm)
@screen sm {
  .auth-container {
    @apply px-6 py-12;
  }

  .auth-form {
    @apply max-w-md mx-auto;
  }
}

// Desktop (lg)
@screen lg {
  .auth-container {
    @apply px-8;
  }
}
```

## Elementi Visivi

### Ombreggiature
```scss
.auth-card {
  @apply shadow-sm;

  @screen sm {
    @apply shadow-md;
  }
}
```

### Bordi e Arrotondamenti
```scss
.auth-card {
  @apply rounded-lg;
}

.auth-input {
  @apply rounded-md;
}

.auth-button {
  @apply rounded-md;
}
```

### Spaziatura
```scss
.auth-section {
  @apply space-y-6;
}

.auth-field {
  @apply space-y-1;
}

.auth-actions {
  @apply mt-6;
}
```

## Accessibilità

### Focus Management
```scss
.auth-input:focus {
  @apply outline-none ring-2 ring-primary-500 border-primary-500;
}

.auth-button:focus {
  @apply outline-none ring-2 ring-offset-2 ring-primary-500;
}
```

### ARIA Labels
```html
<div class="auth-field">
  <label id="email-label">Email</label>
  <input
    type="email"
    aria-labelledby="email-label"
    aria-required="true"
  >
</div>
```

## Best Practices

1. **Centratura e Allineamento**
   - Form sempre centrato nella viewport
   - Elementi interni allineati consistentemente
   - Larghezza massima appropriata per la leggibilità

2. **Gerarchia Visiva**
   - Logo/brand in alto
   - Titolo chiaro e descrittivo
   - Campi form ben spaziati
   - Call to action prominente

3. **Feedback Utente**
   - Validazione in tempo reale
   - Messaggi di errore chiari
   - Indicatori di stato (loading, success, error)
   - Focus states visibili

4. **Responsive Design**
   - Layout fluido su tutti i dispositivi
   - Spaziatura adattiva
   - Touch targets appropriati su mobile

5. **Performance**
   - Caricamento ottimizzato
   - Transizioni fluide
   - Gestione efficiente degli stati

6. **Sicurezza**
   - CSRF protection
   - Rate limiting
   - Validazione server-side
   - Sanitizzazione input

## Collegamenti
- [Form Standards](./form_standards.md)
- [UI Standards](domain-11.md)
- [Accessibility](domain-11.md)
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
    </div>
  </div>
</div>
```

### Intestazione
```html
<div class="sm:mx-auto sm:w-full sm:max-w-md">
  <img class="mx-auto h-12 w-auto" src="logo.svg" alt="Logo">
  <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900">
    Titolo del Form
  </h2>
  <p class="mt-2 text-center text-sm text-gray-600">
    Sottotitolo o descrizione
  </p>
</div>
```

### Form
```html
<form class="space-y-6">
  <div>
    <label class="block text-sm font-medium text-gray-700">
      Email
    </label>
    <div class="mt-1">
      <input
        type="email"
        class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-primary-500 focus:border-primary-500 sm:text-sm"
      >
    </div>
  </div>

  <!-- Altri campi -->

  <div>
    <button
      type="submit"
      class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500"
    >
      Invia
    </button>
  </div>
</form>
```

## Responsive Design

### Mobile
- Form a larghezza piena
- Padding ridotto
- Stack verticale per tutti gli elementi

```scss
// Mobile (default)
.auth-container {
  @apply px-4 py-8;
}

.auth-form {
  @apply w-full;
}
```

### Tablet e Desktop
- Form centrato con larghezza massima
- Padding aumentato
- Possibile layout a due colonne per alcuni elementi

```scss
// Tablet (sm)
@screen sm {
  .auth-container {
    @apply px-6 py-12;
  }

  .auth-form {
    @apply max-w-md mx-auto;
  }
}

// Desktop (lg)
@screen lg {
  .auth-container {
    @apply px-8;
  }
}
```

## Elementi Visivi

### Ombreggiature
```scss
.auth-card {
  @apply shadow-sm;

  @screen sm {
    @apply shadow-md;
  }
}
```

### Bordi e Arrotondamenti
```scss
.auth-card {
  @apply rounded-lg;
}

.auth-input {
  @apply rounded-md;
}

.auth-button {
  @apply rounded-md;
}
```

### Spaziatura
```scss
.auth-section {
  @apply space-y-6;
}

.auth-field {
  @apply space-y-1;
}

.auth-actions {
  @apply mt-6;
}
```

## Accessibilità

### Focus Management
```scss
.auth-input:focus {
  @apply outline-none ring-2 ring-primary-500 border-primary-500;
}

.auth-button:focus {
  @apply outline-none ring-2 ring-offset-2 ring-primary-500;
}
```

### ARIA Labels
```html
<div class="auth-field">
  <label id="email-label">Email</label>
  <input
    type="email"
    aria-labelledby="email-label"
    aria-required="true"
  >
</div>
```

## Best Practices

1. **Centratura e Allineamento**
   - Form sempre centrato nella viewport
   - Elementi interni allineati consistentemente
   - Larghezza massima appropriata per la leggibilità

2. **Gerarchia Visiva**
   - Logo/brand in alto
   - Titolo chiaro e descrittivo
   - Campi form ben spaziati
   - Call to action prominente

3. **Feedback Utente**
   - Validazione in tempo reale
   - Messaggi di errore chiari
   - Indicatori di stato (loading, success, error)
   - Focus states visibili

4. **Responsive Design**
   - Layout fluido su tutti i dispositivi
   - Spaziatura adattiva
   - Touch targets appropriati su mobile

5. **Performance**
   - Caricamento ottimizzato
   - Transizioni fluide
   - Gestione efficiente degli stati

6. **Sicurezza**
   - CSRF protection
   - Rate limiting
   - Validazione server-side
   - Sanitizzazione input

## Collegamenti
- [Form Standards](./form_standards.md)
- [UI Standards](domain-11.md)
- [Accessibility](domain-11.md)


---

## Fonte: `docs/standards/form-standards.md`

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
- [UI Standards](domain-11.md)
- [Accessibility](domain-11.md)
- [Performance](domain-11.md)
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
- [UI Standards](domain-11.md)
- [Accessibility](domain-11.md)
- [Performance](domain-11.md)


---

## Fonte: `docs/standards/performance.md`

# Standard di Performance

## 🚀 Metriche Core Web Vitals

### LCP (Largest Contentful Paint)
- Obiettivo: < 2.5s
- Ottimizzazioni:
  - Lazy loading immagini
  - Preload risorse critiche
  - Ottimizzazione server

### FID (First Input Delay)
- Obiettivo: < 100ms
- Ottimizzazioni:
  - Code splitting
  - Defer script non critici
  - Minimizzare task lunghi

### CLS (Cumulative Layout Shift)
- Obiettivo: < 0.1
- Ottimizzazioni:
  - Dimensioni esplicite immagini
  - Riservare spazio per contenuti dinamici
  - Font display swap

## 📊 Ottimizzazioni

### Asset
```html
<!-- Preload risorse critiche -->
<link rel="preload" href="font.woff2" as="font" type="font/woff2" crossorigin>

<!-- Lazy loading immagini -->
<img src="image.jpg" loading="lazy" alt="Descrizione">

<!-- Dimensioni esplicite -->
<img src="image.jpg" width="800" height="600" alt="Descrizione">
```

### JavaScript
```javascript
// Code splitting
import('./module.js').then(module => {
  // Usa il modulo
});

// Defer script non critici
<script src="non-critico.js" defer></script>

// Minimizzare task lunghi
setTimeout(() => {
  // Task pesante
}, 0);
```

### CSS
```css
/* Font display swap */
@font-face {
  font-family: 'Inter';
  src: url('inter.woff2') format('woff2');
  font-display: swap;
}

/* Contenitori con aspect ratio */
.aspect-container {
  position: relative;
  padding-top: 56.25%; /* 16:9 */
}

.aspect-container img {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
}
```

## 🛠 Strumenti di Monitoraggio

### Lighthouse
- Audit completo
- Suggerimenti ottimizzazione
- Metriche Core Web Vitals

### WebPageTest
- Test da diverse location
- Filmstrip rendering
- Waterfall chart

### Chrome DevTools
- Performance panel
- Network panel
- Coverage tool

## 🔗 Collegamenti
- [Standard UI](../ui-standards.md)
- [Accessibilità](domain-11.md)
- [Componenti Base](domain-02.md)
## Collegamenti tra versioni di performance.md
* [performance.md](laravel/vendor/spatie/laravel-data/docs/advanced-usage/performance.md)
* [performance.md](../../../Xot/docs/features/performance.md)
* [performance.md](../../../Xot/docs/packages/performance.md)
* [performance.md](../../../Xot/docs/roadmap/architecture/performance.md)
* [performance.md](../../../UI/docs/standards/performance.md)
* [performance.md](../../../Lang/docs/packages/performance.md)
* [performance.md](../../../Job/docs/packages/performance.md)
* [performance.md](../../../Cms/docs/frontoffice/performance.md)


---

## Fonte: `docs/standards/ui-standards.md`

# Standard UI

## 🎨 Design System

### Colori
```scss
// Palette principale
$primary: #007bff;
$secondary: #6c757d;
$success: #28a745;
$danger: #dc3545;
$warning: #ffc107;
$info: #17a2b8;

// Gradienti
$gradient-primary: linear-gradient(135deg, $primary, darken($primary, 10%));
$gradient-success: linear-gradient(135deg, $success, darken($success, 10%));
```

### Tipografia
```scss
// Font stack
$font-family-base: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
$font-family-heading: 'Montserrat', $font-family-base;

// Scale
$font-size-base: 1rem;
$font-size-sm: 0.875rem;
$font-size-lg: 1.125rem;

// Pesanti
$font-weight-normal: 400;
$font-weight-medium: 500;
$font-weight-bold: 700;
```

### Spaziatura
```scss
// Scale
$spacer: 1rem;
$spacers: (
  0: 0,
  1: $spacer * 0.25,
  2: $spacer * 0.5,
  3: $spacer,
  4: $spacer * 1.5,
  5: $spacer * 3
);
```

## 📱 Componenti

### Bottoni
```html
<!-- Primario -->
<button class="btn btn-primary">
  <i class="fas fa-plus"></i>
  Aggiungi
</button>

<!-- Secondario -->
<button class="btn btn-secondary">
  <i class="fas fa-edit"></i>
  Modifica
</button>

<!-- Pericolo -->
<button class="btn btn-danger">
  <i class="fas fa-trash"></i>
  Elimina
</button>
```

### Form
```html
<!-- Input -->
<div class="form-group">
  <label for="email">Email</label>
  <input type="email" id="email" class="form-control" placeholder="Inserisci email">
  <small class="form-text text-muted">Non condivideremo mai la tua email</small>
</div>

<!-- Select -->
<div class="form-group">
  <label for="role">Ruolo</label>
  <select id="role" class="form-control">
    <option value="">Seleziona un ruolo</option>
    <option value="admin">Amministratore</option>
    <option value="user">Utente</option>
  </select>
</div>
```

### Card
```html
<div class="card">
  <div class="card-header">
    <h5 class="card-title">Titolo Card</h5>
  </div>
  <div class="card-body">
    <p class="card-text">Contenuto della card</p>
  </div>
  <div class="card-footer">
    <button class="btn btn-primary">Azione</button>
  </div>
</div>
```

## 🎨 Stati

### Hover
- Bottoni: `hover:bg-opacity-90`
- Links: `hover:text-primary-600`
- Cards: `hover:shadow-lg`

### Focus
- Input: `focus:ring-2 focus:ring-primary-500`
- Bottoni: `focus:outline-none focus:ring-2 focus:ring-primary-500`

### Disabled
- `opacity-50 cursor-not-allowed`

## 📱 Responsive Design

### Mobile First
```css
/* Base styles (mobile) */
.component {
  padding: 1rem;
}

/* Tablet */
@media (min-width: 768px) {
  .component {
    padding: 1.5rem;
  }
}

/* Desktop */
@media (min-width: 1024px) {
  .component {
    padding: 2rem;
  }
}
```

### Grid System
```html
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
  <div class="col-span-1">Item 1</div>
  <div class="col-span-1">Item 2</div>
  <div class="col-span-1">Item 3</div>
</div>
```

## 🔗 Collegamenti
- [Performance](domain-11.md)
- [Accessibilità](domain-11.md)
- [Componenti Base](domain-02.md)


---

## Fonte: `docs/state-transitions.md`

# State Transitions Guide

## Overview
This document outlines the standards and patterns for implementing state transitions in the application.

## Transition Class Structure

### Required Structure
```php
class ExampleTransition extends Transition
{
    public function __construct(
        public Model $model,
        public ?string $message = ''
    ) {}

    public function handle(): Model
    {
        // Transition logic here
        return $this->model;
    }
}
```

### Key Points
- Always extend `Spatie\ModelStates\Transition`
- Constructor must accept the model as first parameter
- Optional message parameter with empty string as default
- `handle()` must return the updated model

## Implementation Notes

### Required Parameters
1. `$model`: The model instance being transitioned
2. `$message`: Optional message for the transition (default: empty string)

### File Naming
- Use `PascalCase` for transition class names
- Suffix with `Transition` (e.g., `ActiveToSuspendedTransition`)
- Place in `app/States/{ModelName}/Transitions/`

### Best Practices
- Keep transition logic simple and focused
- Use type hints for all parameters
- Document complex transitions with PHPDoc blocks
- Always provide default values for optional parameters

## Related Documentation
- [State Management](./state-management.md)
- [SelectStateColumn Documentation](./select-state-column.md)
# State Transitions Guide

## Overview
This document outlines the standards and patterns for implementing state transitions in the application.

## Transition Class Structure

### Required Structure
```php
class ExampleTransition extends Transition
{
    public function __construct(
        public Model $model,
        public ?string $message = ''
    ) {}

    public function handle(): Model
    {
        // Transition logic here
        return $this->model;
    }
}
```

### Key Points
- Always extend `Spatie\ModelStates\Transition`
- Constructor must accept the model as first parameter
- Optional message parameter with empty string as default
- `handle()` must return the updated model

## Implementation Notes

### Required Parameters
1. `$model`: The model instance being transitioned
2. `$message`: Optional message for the transition (default: empty string)

### File Naming
- Use `PascalCase` for transition class names
- Suffix with `Transition` (e.g., `ActiveToSuspendedTransition`)
- Place in `app/States/{ModelName}/Transitions/`

### Best Practices
- Keep transition logic simple and focused
- Use type hints for all parameters
- Document complex transitions with PHPDoc blocks
- Always provide default values for optional parameters

## Related Documentation
- [State Management](./state-management.md)
- [SelectStateColumn Documentation](./select-state-column.md)


---

## Fonte: `docs/strict-types-implementation.md`

# Implementazione di strict_types nel Modulo UI

## Importanza di declare(strict_types=1)

L'utilizzo di `declare(strict_types=1)` è **obbligatorio** in tutti i file PHP del modulo UI che contengono logica di business, in conformità con le [regole generali del progetto](../../Xot/docs/php-strict-types.md) e per garantire la compatibilità con PHPStan livello 10.

### Vantaggi per il Modulo UI

1. **Sicurezza dei tipi nei componenti UI**: Garantisce che i dati passati ai componenti UI siano del tipo corretto, prevenendo errori di rendering.
2. **Prevenzione di errori nei Service Provider**: Assicura che i metodi di registrazione dei componenti ricevano e restituiscano i tipi corretti.
3. **Compatibilità con PHPStan livello 10**: Requisito fondamentale per superare l'analisi statica al livello più alto.
4. **Coerenza con l'architettura modulare**: Mantiene la coerenza con gli altri moduli del sistema.

## Implementazione Corretta

```php
<?php

declare(strict_types=1);

namespace Modules\UI\YourNamespace;

// Resto del codice
```

## File che Richiedono strict_types nel Modulo UI

- **Providers**: Tutti i Service Provider (`UIServiceProvider.php`, ecc.)
- **Components**: Tutti i componenti Blade personalizzati
- **Helpers**: Funzioni helper specifiche per UI
- **Traits**: Traits utilizzati dai componenti UI
- **Interfaces**: Interfacce per componenti e servizi UI

## Errori Comuni da Evitare

1. **Omissione della dichiarazione**: Non includere `declare(strict_types=1)` nei file PHP
2. **Posizionamento errato**: Inserire la dichiarazione dopo il namespace o altri elementi
3. **Inconsistenza**: Applicare la dichiarazione solo in alcuni file del modulo

## Processo di Verifica

Per verificare che tutti i file PHP del modulo UI abbiano la dichiarazione `strict_types`:

```bash
find Modules/UI -name "*.php" -type f -not -path "*/vendor/*" -exec grep -L "declare(strict_types=1)" {} \;
```

## Risoluzione dei Conflitti Git

Durante la risoluzione dei conflitti Git, è fondamentale assicurarsi che la dichiarazione `declare(strict_types=1)` sia sempre presente e posizionata correttamente nei file PHP, subito dopo il tag di apertura PHP e prima di qualsiasi altro elemento.

## Collegamenti

- [Regole Generali per strict_types](../../Xot/docs/php-strict-types.md)
- [Linee Guida PHPStan Livello 10](../../Xot/docs/PHPStan/LEVEL10_LINEE_GUIDA.md)
- [Conflitti Merge Risolti](./CONFLITTI_MERGE_RISOLTI.md)
- [README del Modulo UI](domain-01.md)
# Implementazione di strict_types nel Modulo UI

## Importanza di declare(strict_types=1)

L'utilizzo di `declare(strict_types=1)` è **obbligatorio** in tutti i file PHP del modulo UI che contengono logica di business, in conformità con le [regole generali del progetto](../../Xot/docs/php-strict-types.md) e per garantire la compatibilità con PHPStan livello 10.

### Vantaggi per il Modulo UI

1. **Sicurezza dei tipi nei componenti UI**: Garantisce che i dati passati ai componenti UI siano del tipo corretto, prevenendo errori di rendering.
2. **Prevenzione di errori nei Service Provider**: Assicura che i metodi di registrazione dei componenti ricevano e restituiscano i tipi corretti.
3. **Compatibilità con PHPStan livello 10**: Requisito fondamentale per superare l'analisi statica al livello più alto.
4. **Coerenza con l'architettura modulare**: Mantiene la coerenza con gli altri moduli del sistema.

## Implementazione Corretta

```php
<?php

declare(strict_types=1);

namespace Modules\UI\YourNamespace;

// Resto del codice
```

## File che Richiedono strict_types nel Modulo UI

- **Providers**: Tutti i Service Provider (`UIServiceProvider.php`, ecc.)
- **Components**: Tutti i componenti Blade personalizzati
- **Helpers**: Funzioni helper specifiche per UI
- **Traits**: Traits utilizzati dai componenti UI
- **Interfaces**: Interfacce per componenti e servizi UI

## Errori Comuni da Evitare

1. **Omissione della dichiarazione**: Non includere `declare(strict_types=1)` nei file PHP
2. **Posizionamento errato**: Inserire la dichiarazione dopo il namespace o altri elementi
3. **Inconsistenza**: Applicare la dichiarazione solo in alcuni file del modulo

## Processo di Verifica

Per verificare che tutti i file PHP del modulo UI abbiano la dichiarazione `strict_types`:

```bash
find Modules/UI -name "*.php" -type f -not -path "*/vendor/*" -exec grep -L "declare(strict_types=1)" {} \;
```

## Risoluzione dei Conflitti Git

Durante la risoluzione dei conflitti Git, è fondamentale assicurarsi che la dichiarazione `declare(strict_types=1)` sia sempre presente e posizionata correttamente nei file PHP, subito dopo il tag di apertura PHP e prima di qualsiasi altro elemento.

## Collegamenti

- [Regole Generali per strict_types](../../Xot/docs/php-strict-types.md)
- [Linee Guida PHPStan Livello 10](../../Xot/docs/PHPStan/LEVEL10_LINEE_GUIDA.md)
- [Conflitti Merge Risolti](./CONFLITTI_MERGE_RISOLTI.md)
- [README del Modulo UI](domain-01.md)


---

## Fonte: `docs/struttura-themes-folio.md`

# Struttura Themes e Folio in
# Struttura Themes e Folio in <nome progetto>
# Struttura Themes e Folio in
# Struttura Themes e Folio in <nome progetto>
# Struttura Themes e Folio in
# Struttura Themes e Folio in <nome progetto>

## ⚠️ ATTENZIONE CRITICA

**NON CREARE MAI FILE IN**: `/laravel/resources/views/pages/`

**CREARE SEMPRE FILE IN**: `/laravel/Themes/One/resources/views/pages/`

## Struttura del Progetto

Il progetto  utilizza un sistema di **Themes** che modifica la struttura standard di Laravel Folio:
Il progetto <nome progetto> utilizza un sistema di **Themes** che modifica la struttura standard di Laravel Folio:
Il progetto  utilizza un sistema di **Themes** che modifica la struttura standard di Laravel Folio:
Il progetto <nome progetto> utilizza un sistema di **Themes** che modifica la struttura standard di Laravel Folio:
Il progetto  utilizza un sistema di **Themes** che modifica la struttura standard di Laravel Folio:
Il progetto <nome progetto> utilizza un sistema di **Themes** che modifica la struttura standard di Laravel Folio:

```
/laravel/
├── resources/views/pages/          # ❌ NON USARE MAI
└── Themes/
    ├── One/                        # Theme principale
    │   └── resources/
    │       └── views/
    │           └── pages/          # ✅ USARE SEMPRE QUESTO
    │               ├── index.blade.php
    │               ├── patient/
    │               │   └── book.blade.php
    │               └── ...
    └── Two/                        # Theme secondario
```

## Configurazione Theme

Il theme attivo è configurato in `/laravel/config/theme.php`:

```php
return [
    'name' => 'One',                              # Theme attivo
    'views_path' => 'Themes/One/resources/views', # Path delle views
    'assets_path' => 'Themes/One/assets',         # Path degli assets
];
```

## Laravel Folio con Themes

### Come Funziona

1. **FolioServiceProvider** standard punta a `resources/views/pages`
2. Ma il sistema di **Themes** sovrascrive questo comportamento
3. Le route vengono risolte da `Themes/One/resources/views/pages/`

### Esempio di Route

URL: `/it/patient/book`

File corretto: `/laravel/Themes/One/resources/views/pages/patient/book.blade.php`

### Struttura File Blade con Folio

```php
<?php
declare(strict_types=1);

use Livewire\Volt\Component;
use function Laravel\Folio\{middleware, name};

name('patient.book'); // Nome della route

new class extends Component
{
    // Logica del componente Volt
};
?>

<x-layouts.app>
    @volt('patient.book')
        <!-- Contenuto della pagina -->
    @endvolt
</x-layouts.app>
```

## Localizzazione con Themes

Il parametro `[locale]` NON è gestito come directory dinamica ma attraverso il middleware di localizzazione:

- URL: `/it/patient/book`
- File: `/Themes/One/resources/views/pages/patient/book.blade.php`
- La locale è gestita da `mcamara/laravel-localization`

## Errori Comuni da Evitare

### ❌ ERRORE 1: Creare file nella struttura standard
```bash

# SBAGLIATO
/laravel/resources/views/pages/[locale]/patient/book.blade.php
```

### ❌ ERRORE 2: Dimenticare il sistema di Themes
```php
// SBAGLIATO - cerca nel posto sbagliato
Folio::path(resource_path('views/pages'));
```

### ❌ ERRORE 3: Creare directory [locale]
```bash

# SBAGLIATO - [locale] non è una directory fisica
mkdir -p resources/views/pages/[locale]/patient
```

## Come Creare Nuove Pagine

### 1. Identifica il Theme Attivo
```bash
cat /laravel/config/theme.php | grep "'name'"
```

### 2. Crea il File nel Theme Corretto
```bash

# Esempio per pagina /it/services/cardiology
touch /laravel/Themes/One/resources/views/pages/services/cardiology.blade.php
```

### 3. Struttura Base del File
```php
<?php
declare(strict_types=1);

use function Laravel\Folio\name;

name('services.cardiology');
?>

<x-layouts.app>
    <!-- Contenuto pagina -->
</x-layouts.app>
```

## Debugging

### Verificare il Theme Attivo
```php
config('theme.name') // Output: "One"
```

### Verificare il Path delle Views
```php
config('theme.views_path') // Output: "Themes/One/resources/views"
```

### Errori Comuni e Soluzioni

1. **404 Not Found**: Verifica che il file sia in `Themes/One/` e non in `resources/views/`
2. **View not found**: Controlla il theme attivo in `config/theme.php`
3. **Route non funzionante**: Assicurati che Folio sia configurato per il theme

## Checklist Pre-Creazione File

- [ ] Ho verificato il theme attivo?
- [ ] Sto creando il file in `Themes/One/resources/views/pages/`?
- [ ] NON sto creando in `resources/views/pages/`?
- [ ] Ho capito che `[locale]` non è una directory fisica?
- [ ] Ho incluso `declare(strict_types=1)`?

## Link Utili

- [Documentazione Laravel Folio](https://laravel.com/docs/folio)
- [mcamara/laravel-localization](https://github.com/mcamara/laravel-localization)
- Configurazione Theme: `/laravel/config/theme.php`
# Struttura Themes e Folio in <nome progetto>

## ⚠️ ATTENZIONE CRITICA

**NON CREARE MAI FILE IN**: `/laravel/resources/views/pages/`

**CREARE SEMPRE FILE IN**: `/laravel/Themes/One/resources/views/pages/`

## Struttura del Progetto

Il progetto <nome progetto> utilizza un sistema di **Themes** che modifica la struttura standard di Laravel Folio:

```
/laravel/
├── resources/views/pages/          # ❌ NON USARE MAI
└── Themes/
    ├── One/                        # Theme principale
    │   └── resources/
    │       └── views/
    │           └── pages/          # ✅ USARE SEMPRE QUESTO
    │               ├── index.blade.php
    │               ├── patient/
    │               │   └── book.blade.php
    │               └── ...
    └── Two/                        # Theme secondario
```

## Configurazione Theme

Il theme attivo è configurato in `/laravel/config/theme.php`:

```php
return [
    'name' => 'One',                              # Theme attivo
    'views_path' => 'Themes/One/resources/views', # Path delle views
    'assets_path' => 'Themes/One/assets',         # Path degli assets
];
```

## Laravel Folio con Themes

### Come Funziona

1. **FolioServiceProvider** standard punta a `resources/views/pages`
2. Ma il sistema di **Themes** sovrascrive questo comportamento
3. Le route vengono risolte da `Themes/One/resources/views/pages/`

### Esempio di Route

URL: `/it/patient/book`

File corretto: `/laravel/Themes/One/resources/views/pages/patient/book.blade.php`

### Struttura File Blade con Folio

```php
<?php
declare(strict_types=1);

use Livewire\Volt\Component;
use function Laravel\Folio\{middleware, name};

name('patient.book'); // Nome della route

new class extends Component
{
    // Logica del componente Volt
};
?>

<x-layouts.app>
    @volt('patient.book')
        <!-- Contenuto della pagina -->
    @endvolt
</x-layouts.app>
```

## Localizzazione con Themes

Il parametro `[locale]` NON è gestito come directory dinamica ma attraverso il middleware di localizzazione:

- URL: `/it/patient/book`
- File: `/Themes/One/resources/views/pages/patient/book.blade.php`
- La locale è gestita da `mcamara/laravel-localization`

## Errori Comuni da Evitare

### ❌ ERRORE 1: Creare file nella struttura standard
```bash

# SBAGLIATO
/laravel/resources/views/pages/[locale]/patient/book.blade.php
```

### ❌ ERRORE 2: Dimenticare il sistema di Themes
```php
// SBAGLIATO - cerca nel posto sbagliato
Folio::path(resource_path('views/pages'));
```

### ❌ ERRORE 3: Creare directory [locale]
```bash

# SBAGLIATO - [locale] non è una directory fisica
mkdir -p resources/views/pages/[locale]/patient
```

## Come Creare Nuove Pagine

### 1. Identifica il Theme Attivo
```bash
cat /laravel/config/theme.php | grep "'name'"
```

### 2. Crea il File nel Theme Corretto
```bash

# Esempio per pagina /it/services/cardiology
touch /laravel/Themes/One/resources/views/pages/services/cardiology.blade.php
```

### 3. Struttura Base del File
```php
<?php
declare(strict_types=1);

use function Laravel\Folio\name;

name('services.cardiology');
?>

<x-layouts.app>
    <!-- Contenuto pagina -->
</x-layouts.app>
```

## Debugging

### Verificare il Theme Attivo
```php
config('theme.name') // Output: "One"
```

### Verificare il Path delle Views
```php
config('theme.views_path') // Output: "Themes/One/resources/views"
```

### Errori Comuni e Soluzioni

1. **404 Not Found**: Verifica che il file sia in `Themes/One/` e non in `resources/views/`
2. **View not found**: Controlla il theme attivo in `config/theme.php`
3. **Route non funzionante**: Assicurati che Folio sia configurato per il theme

## Checklist Pre-Creazione File

- [ ] Ho verificato il theme attivo?
- [ ] Sto creando il file in `Themes/One/resources/views/pages/`?
- [ ] NON sto creando in `resources/views/pages/`?
- [ ] Ho capito che `[locale]` non è una directory fisica?
- [ ] Ho incluso `declare(strict_types=1)`?

## Link Utili

- [Documentazione Laravel Folio](https://laravel.com/docs/folio)
- [mcamara/laravel-localization](https://github.com/mcamara/laravel-localization)
- Configurazione Theme: `/laravel/config/theme.php`


---

## Fonte: `docs/studio-card-selector-implementation.md`

# StudioCardSelector Component - Modulo UI

## 🎯 **Panoramica**
Componente Filament Form altamente riutilizzabile per la selezione di studi medici/odontoiatrici attraverso un'interfaccia card visuale moderna e responsive.

## 🏗️ **Architettura Component**

## 🏗️ **Architettura Component**

## 🏗️ **Architettura Component**

## 🏗️ **Architettura Component**

## 🏗️ **Architettura Component**

## 🏗️ **Architettura Component**

## 🏗️ **Architettura Component**

## 🏗️ **Architettura Component**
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

declare(strict_types=1);
namespace Modules\UI\Forms\Components;
use Filament\Forms\Components\Field;
use Illuminate\Database\Eloquent\Collection;
use Closure;
class StudioCardSelector extends Field
{
    protected string $view = 'ui::forms.components.studio-card-selector';

    // Dati studios da visualizzare
    protected Collection|Closure|null $studios = null;

    // Personalizzazioni UI
    protected bool $showDistance = false;
    protected bool $showSpecializations = false;
    protected bool $showPhone = false;
    protected string $cardLayout = 'default'; // 'default', 'compact', 'detailed'

    // Configure studios data source
    public function studios(Collection|Closure $studios): static
    {
        $this->studios = $studios;
        return $this;
    }
    // Enable/disable features
    public function showDistance(bool $show = true): static
        $this->showDistance = $show;
    public function showSpecializations(bool $show = true): static
        $this->showSpecializations = $show;
    public function showPhone(bool $show = true): static
        $this->showPhone = $show;
    // Layout variants
    public function compact(): static
        $this->cardLayout = 'compact';
    public function detailed(): static
        $this->cardLayout = 'detailed';
    // Data getters for view
    public function getStudios(): Collection
        return $this->evaluate($this->studios) ?? collect();
    public function getCardLayout(): string
        return $this->cardLayout;
    public function shouldShowDistance(): bool
        return $this->showDistance;
    public function shouldShowSpecializations(): bool
        return $this->showSpecializations;
    public function shouldShowPhone(): bool
        return $this->showPhone;
}
```
## 🔧 **Utilizzo nel Widget**
### Implementazione Base
// Nel widget FindDoctorAndAppointmentWidget
use Modules\UI\Forms\Components\StudioCardSelector;
protected function getStudioStepSchema(): array

    // Enable/disable features
    public function showDistance(bool $show = true): static
        $this->showDistance = $show;
    public function showSpecializations(bool $show = true): static
        $this->showSpecializations = $show;
    public function showPhone(bool $show = true): static
        $this->showPhone = $show;
    // Layout variants
    public function compact(): static
        $this->cardLayout = 'compact';
    public function detailed(): static
        $this->cardLayout = 'detailed';
    // Data getters for view
    public function getStudios(): Collection
        return $this->evaluate($this->studios) ?? collect();
    public function getCardLayout(): string
        return $this->cardLayout;
    public function shouldShowDistance(): bool
        return $this->showDistance;
    public function shouldShowSpecializations(): bool
        return $this->showSpecializations;
    public function shouldShowPhone(): bool
        return $this->showPhone;
}
```
## 🔧 **Utilizzo nel Widget**
### Implementazione Base
// Nel widget FindDoctorAndAppointmentWidget
use Modules\UI\Forms\Components\StudioCardSelector;
protected function getStudioStepSchema(): array
    return [
        'selected_studio' => StudioCardSelector::make('selected_studio')
            ->studios(fn (Get $get) => $this->getStudiosForLocation($get))
            ->showDistance()
            ->showPhone()
            ->required()
    ];
private function getStudiosForLocation(Get $get): Collection
    $cap = $get('cap');
    $province = $get('province');
    $region = $get('region');
    if (!$cap || !$province || !$region) {
        return collect();
    return \Modules\<nome modulo>\Models\Studio::whereHas('address', function($q) use ($cap, $province, $region) {
    return \Modules\<nome modulo>\Models\Studio::whereHas('address', function($q) use ($cap, $province, $region) {
    return \Modules\<nome progetto>\Models\Studio::whereHas('address', function($q) use ($cap, $province, $region) {
}

    return \Modules\<nome modulo>\Models\Studio::whereHas('address', function($q) use ($cap, $province, $region) {
    return \Modules\<nome modulo>\Models\Studio::whereHas('address', function($q) use ($cap, $province, $region) {
    return \Modules\<nome progetto>\Models\Studio::whereHas('address', function($q) use ($cap, $province, $region) {
}

private function getStudiosForLocation(Get $get): Collection
    $cap = $get('cap');
    $province = $get('province');
    $region = $get('region');
    if (!$cap || !$province || !$region) {
        return collect();
    return \Modules\<nome modulo>\Models\Studio::whereHas('address', function($q) use ($cap, $province, $region) {
    return \Modules\<nome modulo>\Models\Studio::whereHas('address', function($q) use ($cap, $province, $region) {
    return \Modules\<nome modulo>\Models\Studio::whereHas('address', function($q) use ($cap, $province, $region) {
    return \Modules\<nome progetto>\Models\Studio::whereHas('address', function($q) use ($cap, $province, $region) {
    return \Modules\<nome modulo>\Models\Studio::whereHas('address', function($q) use ($cap, $province, $region) {
    return \Modules\<nome modulo>\Models\Studio::whereHas('address', function($q) use ($cap, $province, $region) {
    return \Modules\<nome modulo>\Models\Studio::whereHas('address', function($q) use ($cap, $province, $region) {
    return \Modules\<nome progetto>\Models\Studio::whereHas('address', function($q) use ($cap, $province, $region) {
    return \Modules\<nome modulo>\Models\Studio::whereHas('address', function($q) use ($cap, $province, $region) {
    return \Modules\<nome progetto>\Models\Studio::whereHas('address', function($q) use ($cap, $province, $region) {
        $q->where('postal_code', $cap)
          ->where('administrative_area_level_3', $province)
          ->where('administrative_area_level_2', $region);
    })
    ->where('active', true)
    ->with(['address', 'doctors', 'specializations'])
    ->get();
}
```

## 🌐 **Sistema Traduzioni**
### File Traduzioni UI
// Modules/UI/lang/it/studio-selector.php
}
```

## 🌐 **Sistema Traduzioni**
### File Traduzioni UI
// Modules/UI/lang/it/studio-selector.php
## 🌐 **Sistema Traduzioni**
### File Traduzioni UI
// Modules/UI/lang/it/studio-selector.php
return [
    'actions' => [
        'select' => [
            'label' => 'Seleziona',
            'description' => 'Scegli questo studio',
        ],
    ],
    'empty' => [
        'title' => 'Nessuno studio trovato',
        'description' => 'Non ci sono studi disponibili per la zona selezionata.',
    ],
    ],
    ],
    ],
    ],
    ],
    'fields' => [
        'distance' => [
            'label' => 'Distanza',
            'helper_text' => 'Distanza approssimativa dalla tua posizione',
        'phone' => [
            'label' => 'Telefono',
            'helper_text' => 'Numero di telefono dello studio',
        'specializations' => [
            'label' => 'Specializzazioni',
            'helper_text' => 'Servizi offerti dallo studio',
];
## 📖 **Collegamenti Documentazione**
### Modulo UI
- [Components Overview](domain-05.md)
- [Form Components Guide](domain-07.md)
### Modulo Generico
- [Widget Analysis](../<nome modulo>/docs/widgets/find-doctor-widget-studio-step-analysis.md)
### Modulo Generico
- [Widget Analysis](../<nome modulo>/docs/widgets/find-doctor-widget-studio-step-analysis.md)
### Modulo Generico
- [Widget Analysis](../<nome modulo>/docs/widgets/find-doctor-widget-studio-step-analysis.md)
### Modulo <nome progetto>
- [Widget Analysis](../<nome progetto>/docs/widgets/find-doctor-widget-studio-step-analysis.md)

---
**Component Status**: 📋 Documented - Ready for Implementation
**Reusability**: 🔄 High - Cross-module compatible
**Last Updated**: January 2025
**Last Updated**: January 2025
        ],

---
**Component Status**: 📋 Documented - Ready for Implementation
**Reusability**: 🔄 High - Cross-module compatible
**Last Updated**: January 2025
**Last Updated**: January 2025
        ],
        'phone' => [
            'label' => 'Telefono',
            'helper_text' => 'Numero di telefono dello studio',
        'specializations' => [
            'label' => 'Specializzazioni',
            'helper_text' => 'Servizi offerti dallo studio',
];
## 📖 **Collegamenti Documentazione**
### Modulo UI
- [Components Overview](domain-05.md)
- [Form Components Guide](domain-07.md)
### Modulo Generico
- [Widget Analysis](../<nome modulo>/docs/widgets/find-doctor-widget-studio-step-analysis.md)
### Modulo Generico
- [Widget Analysis](../<nome modulo>/docs/widgets/find-doctor-widget-studio-step-analysis.md)
### Modulo Generico
- [Widget Analysis](../<nome modulo>/docs/widgets/find-doctor-widget-studio-step-analysis.md)
### Modulo Generico
- [Widget Analysis](../<nome modulo>/docs/widgets/find-doctor-widget-studio-step-analysis.md)
### Modulo Generico
- [Widget Analysis](../<nome modulo>/docs/widgets/find-doctor-widget-studio-step-analysis.md)
### Modulo <nome progetto>
- [Widget Analysis](../<nome progetto>/docs/widgets/find-doctor-widget-studio-step-analysis.md)

---
**Component Status**: 📋 Documented - Ready for Implementation
**Reusability**: 🔄 High - Cross-module compatible
**Last Updated**: January 2025
**Last Updated**: January 2025
**Last Updated**: January 2025

---
**Component Status**: 📋 Documented - Ready for Implementation
**Reusability**: 🔄 High - Cross-module compatible
**Last Updated**: January 2025
**Last Updated**: January 2025
**Last Updated**: January 2025
---
**Component Status**: 📋 Documented - Ready for Implementation
**Reusability**: 🔄 High - Cross-module compatible
**Last Updated**: January 2025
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

class StudioCardSelector extends Field
{
    protected string $view = 'ui::forms.components.studio-card-selector';

    // Dati studios da visualizzare
    protected Collection|Closure|null $studios = null;

    // Personalizzazioni UI
    protected bool $showDistance = false;
    protected bool $showSpecializations = false;
    protected bool $showPhone = false;
    protected string $cardLayout = 'default'; // 'default', 'compact', 'detailed'

    // Configure studios data source
    public function studios(Collection|Closure $studios): static
    {
        $this->studios = $studios;
        return $this;
    }

    // Enable/disable features
    public function showDistance(bool $show = true): static
    {
        $this->showDistance = $show;
        return $this;
    }

    public function showSpecializations(bool $show = true): static
    {
        $this->showSpecializations = $show;
        return $this;
    }

    public function showPhone(bool $show = true): static
    {
        $this->showPhone = $show;
        return $this;
    }

    // Layout variants
    public function compact(): static
    {
        $this->cardLayout = 'compact';
        return $this;
    }

    public function detailed(): static
    {
        $this->cardLayout = 'detailed';
        return $this;
    }

    // Data getters for view
    public function getStudios(): Collection
    {
        return $this->evaluate($this->studios) ?? collect();
    }

    public function getCardLayout(): string
    {
        return $this->cardLayout;
    }

    public function shouldShowDistance(): bool
    {
        return $this->showDistance;
    }

    public function shouldShowSpecializations(): bool
    {
        return $this->showSpecializations;
    }

    public function shouldShowPhone(): bool
    {
        return $this->showPhone;
    }
}
```

## 🔧 **Utilizzo nel Widget**

### Implementazione Base
```php
// Nel widget FindDoctorAndAppointmentWidget
use Modules\UI\Forms\Components\StudioCardSelector;

protected function getStudioStepSchema(): array
{
    return [
        'selected_studio' => StudioCardSelector::make('selected_studio')
            ->studios(fn (Get $get) => $this->getStudiosForLocation($get))
            ->showDistance()
            ->showPhone()
            ->required()
    ];
}

private function getStudiosForLocation(Get $get): Collection
{
    $cap = $get('cap');
    $province = $get('province');
    $region = $get('region');

    if (!$cap || !$province || !$region) {
        return collect();
    }

    return \Modules\<nome modulo>\Models\Studio::whereHas('address', function($q) use ($cap, $province, $region) {
    return \Modules\<nome modulo>\Models\Studio::whereHas('address', function($q) use ($cap, $province, $region) {
    return \Modules\<nome modulo>\Models\Studio::whereHas('address', function($q) use ($cap, $province, $region) {
        $q->where('postal_code', $cap)
          ->where('administrative_area_level_3', $province)
          ->where('administrative_area_level_2', $region);
    })
    ->where('active', true)
    ->with(['address', 'doctors', 'specializations'])
    ->get();
}
```

## 🌐 **Sistema Traduzioni**

### File Traduzioni UI
```php
// Modules/UI/lang/it/studio-selector.php
<?php

return [
    'actions' => [
        'select' => [
            'label' => 'Seleziona',
            'description' => 'Scegli questo studio',
        ],
    ],
    'empty' => [
        'title' => 'Nessuno studio trovato',
        'description' => 'Non ci sono studi disponibili per la zona selezionata.',
    ],
    'fields' => [
        'distance' => [
            'label' => 'Distanza',
            'helper_text' => 'Distanza approssimativa dalla tua posizione',
        ],
        'phone' => [
            'label' => 'Telefono',
            'helper_text' => 'Numero di telefono dello studio',
        ],
        'specializations' => [
            'label' => 'Specializzazioni',
            'helper_text' => 'Servizi offerti dallo studio',
        ],
    ],
];
```

## 📖 **Collegamenti Documentazione**

### Modulo UI
- [Components Overview](domain-05.md)
- [Form Components Guide](domain-07.md)

### Modulo Generico
- [Widget Analysis](../<nome modulo>/docs/widgets/find-doctor-widget-studio-step-analysis.md)
### Modulo Generico
- [Widget Analysis](../<nome modulo>/docs/widgets/find-doctor-widget-studio-step-analysis.md)
### Modulo Generico
- [Widget Analysis](../<nome modulo>/docs/widgets/find-doctor-widget-studio-step-analysis.md)

---

**Component Status**: 📋 Documented - Ready for Implementation
**Reusability**: 🔄 High - Cross-module compatible
**Last Updated**: January 2025
**Last Updated**: January 2025
**Last Updated**: January 2025
