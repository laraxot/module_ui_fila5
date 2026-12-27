# product-stories-01

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/development/roadmap/bottlenecks.md`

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
* [bottlenecks.md](../../../Gdpr/docs/performance/bottlenecks.md)
* [bottlenecks.md](../../../Xot/docs/bottlenecks.md)
* [bottlenecks.md](../../../Xot/docs/performance/bottlenecks.md)
* [bottlenecks.md](../../../Xot/docs/roadmap/bottlenecks.md)
* [bottlenecks.md](../../../User/docs/roadmap/bottlenecks.md)
* [bottlenecks.md](../../../UI/docs/roadmap/bottlenecks.md)
* [bottlenecks.md](../../../Lang/docs/performance/bottlenecks.md)
* [bottlenecks.md](../../../Job/docs/performance/bottlenecks.md)
* [bottlenecks.md](../../../Media/docs/performance/bottlenecks.md)
* [bottlenecks.md](../../../Patient/docs/roadmap/bottlenecks.md)


---

## Fonte: `docs/development/roadmap/component-system.md`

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

- [Component Architecture](docs/architecture/components.md)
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


---

## Fonte: `docs/development/roadmap/form-component.md`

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

- [Form Architecture](docs/architecture/forms.md)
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


---

## Fonte: `docs/development/roadmap/form-components.md`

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
* [form-components.md](../../../UI/docs/form-components.md)
* [form-components.md](../../../UI/docs/roadmap/form-components.md)


---

## Fonte: `docs/development/roadmap/theme-system.md`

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

- [Theme Architecture](docs/architecture/themes.md)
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


---

## Fonte: `docs/roadmap/archive/component_system.md`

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

- [Component Architecture](docs/architecture/components.md)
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

---

## Fonte: `docs/roadmap/archive/form_component.md`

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

- [Form Architecture](docs/architecture/forms.md)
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

---

## Fonte: `docs/roadmap/archive/theme_system.md`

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

- [Theme Architecture](docs/architecture/themes.md)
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

---

## Fonte: `docs/roadmap/component-system.md`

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

- [Component Architecture](docs/architecture/components.md)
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

- [Component Architecture](docs/architecture/components.md)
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


---

## Fonte: `docs/roadmap/form-component.md`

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

- [Form Architecture](docs/architecture/forms.md)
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

- [Form Architecture](docs/architecture/forms.md)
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


---

## Fonte: `docs/roadmap/q4-roadmap.md`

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
- 0 PHPStan errors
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
- 0 PHPStan errors


---

## Fonte: `docs/roadmap/theme-system.md`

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

- [Theme Architecture](docs/architecture/themes.md)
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

- [Theme Architecture](docs/architecture/themes.md)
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
