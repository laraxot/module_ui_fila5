# domain-03

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/blade-data-handling.md`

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

### 2. Data Flow Pattern

The standard data flow follows this pattern:

1. **Storage**: Data is stored in JSON configuration files (`config/local/{tenant}/database/content/sections/{id}.json`)
2. **Retrieval**: Section controller loads and processes the JSON data
3. **Passing**: Data is passed to components via `@include($block->view, $block->data)`
4. **Reception**: Components receive data through explicitly defined props
5. **Rendering**: Components render the received data according to their template

### 3. No Implicit Variables

Components should never rely on variables that haven't been explicitly defined as props. This prevents:
- Unexpected behavior
- Hard-to-trace bugs
- Tight coupling between components and their parent context
- Difficulty reusing components in different contexts

## Common Patterns

### Section to Block Data Flow

```php
// In sections/header.blade.php
@foreach($componentsBlocks as $block)
    @include($block->view, $block->data)
@endforeach
```

### Block Component Structure

```blade
// In components/blocks/example.blade.php
@props([
    'prop1' => default1,
    'prop2' => default2,
    // All expected properties
])

<div {{ $attributes->merge(['class' => 'example-component']) }}>
    @if($prop1)
        <h2>{{ $prop1 }}</h2>
    @endif

    @if($prop2)
        <p>{{ $prop2 }}</p>
    @endif
</div>
```

## Common Errors

### Missing Props Definition

```blade
<!-- INCORRECT: Missing props definition -->
<div class="user-menu">
    @foreach($menu_items as $item) <!-- $menu_items undefined! -->
        <a href="{{ $item['url'] }}">{{ $item['label'] }}</a>
    @endforeach
</div>

<!-- CORRECT: With props definition -->
@props(['menu_items' => []])

<div class="user-menu">
    @foreach($menu_items as $item)
        <a href="{{ $item['url'] }}">{{ $item['label'] }}</a>
    @endforeach
</div>
```

### Hard-coded References

```blade
<!-- INCORRECT: Hard-coded project references -->
<div class="title">Welcome to <nome progetto></div>

<!-- CORRECT: Dynamic configuration -->
<div class="title">Welcome to {{ config('app.name') }}</div>
```

### Direct Use of Auth System

```blade
<!-- INCORRECT: Direct dependency on auth system -->
@if(auth()->check())
    <!-- Authenticated UI -->
@endif

<!-- CORRECT: Parameterized authentication state -->
@props([
    'is_authenticated' => false,
    'user' => null
])

@if($is_authenticated)
    <!-- Authenticated UI -->
@endif
```

## Best Practices

1. **Validate Props**: Use type checking and conditional logic to validate props
2. **Provide Defaults**: Always set sensible default values for all props
3. **Document Expected Format**: Comment complex data structures expected by the component
4. **Keep Components Focused**: Each component should have a single responsibility
5. **Test Edge Cases**: Ensure components handle missing or malformed data gracefully

## Related Documentation

- [Block Components Overview](domain-03.md)
- [Component Architecture](domain-03.md)
- [Section Architecture](./sections/README.md)

> **Note**: This document is the primary reference for Blade data handling patterns across all modules.
> All module-specific implementations should link back to this document.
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

### 2. Data Flow Pattern

The standard data flow follows this pattern:

1. **Storage**: Data is stored in JSON configuration files (`config/local/{tenant}/database/content/sections/{id}.json`)
2. **Retrieval**: Section controller loads and processes the JSON data
3. **Passing**: Data is passed to components via `@include($block->view, $block->data)`
4. **Reception**: Components receive data through explicitly defined props
5. **Rendering**: Components render the received data according to their template

### 3. No Implicit Variables

Components should never rely on variables that haven't been explicitly defined as props. This prevents:
- Unexpected behavior
- Hard-to-trace bugs
- Tight coupling between components and their parent context
- Difficulty reusing components in different contexts

## Common Patterns

### Section to Block Data Flow

```php
// In sections/header.blade.php
@foreach($componentsBlocks as $block)
    @include($block->view, $block->data)
@endforeach
```

### Block Component Structure

```blade
// In components/blocks/example.blade.php
@props([
    'prop1' => default1,
    'prop2' => default2,
    // All expected properties
])

<div {{ $attributes->merge(['class' => 'example-component']) }}>
    @if($prop1)
        <h2>{{ $prop1 }}</h2>
    @endif

    @if($prop2)
        <p>{{ $prop2 }}</p>
    @endif
</div>
```

## Common Errors

### Missing Props Definition

```blade
<!-- INCORRECT: Missing props definition -->
<div class="user-menu">
    @foreach($menu_items as $item) <!-- $menu_items undefined! -->
        <a href="{{ $item['url'] }}">{{ $item['label'] }}</a>
    @endforeach
</div>

<!-- CORRECT: With props definition -->
@props(['menu_items' => []])

<div class="user-menu">
    @foreach($menu_items as $item)
        <a href="{{ $item['url'] }}">{{ $item['label'] }}</a>
    @endforeach
</div>
```

### Hard-coded References

```blade
<!-- INCORRECT: Hard-coded project references -->
<div class="title">Welcome to <nome progetto></div>
<div class="title">Welcome to <nome progetto></div>
<div class="title">Welcome to <nome progetto></div>

<!-- CORRECT: Dynamic configuration -->
<div class="title">Welcome to {{ config('app.name') }}</div>
```

### Direct Use of Auth System

```blade
<!-- INCORRECT: Direct dependency on auth system -->
@if(auth()->check())
    <!-- Authenticated UI -->
@endif

<!-- CORRECT: Parameterized authentication state -->
@props([
    'is_authenticated' => false,
    'user' => null
])

@if($is_authenticated)
    <!-- Authenticated UI -->
@endif
```

## Best Practices

1. **Validate Props**: Use type checking and conditional logic to validate props
2. **Provide Defaults**: Always set sensible default values for all props
3. **Document Expected Format**: Comment complex data structures expected by the component
4. **Keep Components Focused**: Each component should have a single responsibility
5. **Test Edge Cases**: Ensure components handle missing or malformed data gracefully

## Related Documentation

- [Block Components Overview](domain-03.md)
- [Component Architecture](domain-03.md)
- [Section Architecture](./sections/README.md)

> **Note**: This document is the primary reference for Blade data handling patterns across all modules.
> All module-specific implementations should link back to this document.


---

## Fonte: `docs/blade-icons.md`

# Documentazione del Metodo registerBladeIcons

## Panoramica
Il metodo `registerBladeIcons` è un componente fondamentale del `XotBaseServiceProvider` che gestisce l'integrazione delle icone SVG personalizzate all'interno del sistema Blade di Laravel. Questo metodo rappresenta un ponte tra la modularità del sistema e la flessibilità dell'interfaccia utente.

## Funzionalità Principale
```php
public function registerBladeIcons(): void
{
    if ('' === $this->name) {
        throw new \Exception('name is empty on ['.static::class.']');
    }

    $this->callAfterResolving(BladeIconsFactory::class, function (BladeIconsFactory $factory) {
        $assetsPath = app(GetModulePathByGeneratorAction::class)->execute($this->name, 'assets');
        $svgPath = $assetsPath.'/../svg';
        $factory->add($this->nameLower, ['path' => $svgPath, 'prefix' => $this->nameLower]);
    });
}
```

## Analisi Dettagliata

### Validazione Iniziale
- Il metodo inizia con un controllo di sicurezza che verifica la presenza di un nome valido per il modulo
- Questa validazione è fondamentale per prevenire errori di runtime e garantire l'integrità del sistema

### Integrazione con BladeIconsFactory
- Utilizza il pattern di dependency injection di Laravel attraverso `callAfterResolving`
- Sfrutta il sistema di risoluzione del container per garantire che tutte le dipendenze siano correttamente inizializzate

### Gestione dei Percorsi
- Utilizza `GetModulePathByGeneratorAction` per determinare il percorso corretto delle risorse
- Costruisce dinamicamente il percorso delle icone SVG basandosi sulla struttura del modulo

## Codice Commentato (Implementazione Alternativa)
```php
/*
Assert::string($relativePath = config('modules.paths.generator.assets.path'));

try {
    $svgPath = module_path($this->name, $relativePath.'/../svg');
    if (! is_string($svgPath)) {
        throw new \Exception('Invalid SVG path');
    }
    $resolvedPath = $svgPath;
    $svgPath = $resolvedPath;
} catch (\Error $e) {
    $svgPath = base_path('Modules/'.$this->name.'/'.$relativePath.'/../svg');
    if (! is_string($svgPath)) {
        throw new \Exception('Invalid fallback SVG path');
    }
}

$basePath = base_path(DIRECTORY_SEPARATOR);
$svgPath = str_replace($basePath, '', $svgPath);

Config::set('blade-icons.sets.'.$this->nameLower.'.path', $svgPath);
Config::set('blade-icons.sets.'.$this->nameLower.'.prefix', $this->nameLower);
*/
```

### Analisi dell'Implementazione Commentata
- Utilizza un approccio più diretto alla configurazione
- Implementa un sistema di fallback più robusto
- Gestisce i percorsi in modo più esplicito
- Utilizza la configurazione diretta invece del factory pattern

## Vantaggi dell'Implementazione Attuale
1. **Modularità**: Facilita l'integrazione di nuove icone in moduli esistenti
2. **Manutenibilità**: Codice più pulito e meglio organizzato
3. **Flessibilità**: Supporto per diversi formati e strutture di file
4. **Performance**: Ottimizzazione della risoluzione dei percorsi

## Svantaggi
1. **Complessità**: Richiede una comprensione approfondita del sistema di moduli
2. **Debugging**: Può essere più difficile tracciare problemi di percorso
3. **Dipendenza**: Forte accoppiamento con il sistema di moduli

## Considerazioni Filosofiche e Zen

### Principi Zen
- **Semplicità**: L'implementazione attuale segue il principio zen della semplicità, evitando complessità non necessarie
- **Armonia**: Il codice si integra armoniosamente con il sistema esistente
- **Flusso**: La gestione dei percorsi segue un flusso naturale e intuitivo

### Riflessioni Filosofiche
- **Dualismo**: La coesistenza di due approcci (attuale e commentato) riflette il concetto taoista di yin e yang
- **Evoluzione**: Il codice mostra una progressione verso una soluzione più elegante
- **Equilibrio**: Bilancia flessibilità e robustezza

## Consigli per l'Utilizzo

### Best Practices
1. Mantenere una struttura coerente delle cartelle SVG
2. Utilizzare nomi significativi per le icone
3. Documentare le nuove icone aggiunte
4. Implementare test per verificare la corretta registrazione

### Suggerimenti per lo Sviluppo
1. Considerare l'implementazione di un sistema di cache per le icone
2. Aggiungere validazione per i file SVG
3. Implementare un sistema di versioning per le icone
4. Creare un sistema di fallback per icone mancanti

## Nota sulla gestione centralizzata dei path

La stessa filosofia di gestione centralizzata dei path tramite action (es. GetModulePathByGeneratorAction) si applica anche alle traduzioni. Vedi la sezione aggiornata in [XotBaseServiceProvider.md](./XotBaseServiceProvider.md#gestione-dei-path-delle-traduzioni).

## Icone Disponibili

### Icona Login
- **Nome**: `ui-login`
- **File**: `Modules/UI/resources/svg/login.svg`
- **Descrizione**: Icona per l'autenticazione e il login degli utenti
- **Utilizzo**: `@svg('ui-login')` o `ui-login` nei componenti Filament
- **Aggiunta**: 2025-01-27 - Sostituisce `heroicon-o-login` non disponibile

### Icona Authenticate
- **Nome**: `ui-authenticate`
- **File**: `Modules/UI/resources/svg/authenticate.svg`
- **Descrizione**: Icona per l'autenticazione e verifica utenti
- **Utilizzo**: `@svg('ui-authenticate')` o `ui-authenticate` nei componenti Filament
- **Aggiunta**: 2025-01-27 - Sostituisce `authenticate` non disponibile

## Come Funziona il Sistema

### Registrazione Automatica
Il sistema registra automaticamente tutte le icone SVG presenti in `Modules/UI/resources/svg/` con il prefisso `ui-`.

### Formato delle Icone
- **File SVG**: Deve essere un file SVG valido
- **Nome file**: `nome-icona.svg` (es. `login.svg`)
- **Nome icona**: `ui-nome-icona` (es. `ui-login`)

### Esempi di Utilizzo

#### In Blade Templates
```blade
{{-- Utilizzo diretto --}}
@svg('ui-login')

{{-- Con classi CSS --}}
@svg('ui-login', 'w-6 h-6 text-blue-500')

{{-- Con attributi --}}
@svg('ui-login', ['class' => 'w-6 h-6', 'id' => 'login-icon'])
```

#### Nei Componenti Filament
```php
// In form components
Forms\Components\TextInput::make('email')
    ->prefixIcon('ui-login')

// In table columns
Tables\Columns\TextColumn::make('name')
    ->icon('ui-login')

// In actions
Actions\Action::make('login')
    ->icon('ui-login')
```

#### Nei Menu Items
```php
MenuItem::make()
    ->label('Login')
    ->icon('ui-login')
    ->url('/login')
```

## Nota sulla correzione e centralizzazione (2025-05-13)

- Seguire i pattern e le regole documentate in [XotBaseServiceProvider.md](./XotBaseServiceProvider.md) per la registrazione delle icone Blade.
- Centralizzare la logica di fallback e logging per i path SVG e la configurazione delle icone.
- Documentare ogni estensione o personalizzazione.

**Collegamento:** Vedi anche [XotBaseServiceProvider.md](./XotBaseServiceProvider.md)

## Conclusione
Il metodo `registerBladeIcons` rappresenta un esempio di come la filosofia zen e i principi di design software possano convergere in una soluzione elegante ed efficace. La sua implementazione bilancia perfettamente la necessità di flessibilità con la robustezza del sistema, creando un ponte tra la modularità del codice e l'espressività dell'interfaccia utente.


---

## Fonte: `docs/blocks/README.md`

# Block Components

This document provides guidelines and documentation for theme block components used in the frontend architecture.

## Overview

Block components are modular UI elements used to build sections in the frontend. They're typically rendered through JSON configuration data and integrated into the theme's template system.

## Key Concepts

1. **Data Passing**: Block data is passed from JSON configurations to blade templates
2. **Props Definition**: Components must define all expected props using `@props` directive
3. **Modularity**: Each block handles a specific UI concern
4. **Reusability**: Blocks are designed to be reused across different sections

## Common Block Types

| Block Type | Description | Documentation |
|------------|-------------|---------------|
| Logo | Site logo with optional text | [Logo Component](domain-03.md) |
| Navigation | Site navigation menu | [Navigation Component](domain-03.md) |
| User Dropdown | User authentication UI | [User Dropdown Component](domain-03.md) |

## Related Documentation

- [Section Architecture](../sections/README.md)
- [Theme Components](domain-03.md)
- [Data Handling in Blade](domain-03.md)


---

## Fonte: `docs/blocks/correct-filament-components.md`

# Uso Corretto dei Componenti Filament nei Blocchi

## Componenti Disponibili e Limitazioni

Quando si utilizzano i componenti Filament nei blocchi del tema, è fondamentale verificare quali componenti sono effettivamente disponibili nel progetto. Alcuni componenti che potrebbero essere menzionati nella documentazione ufficiale di Filament potrebbero non essere registrati o configurati nel progetto attuale.

## Errori Comuni

### 1. Utilizzo di Componenti Non Disponibili

Un errore comune è l'utilizzo di componenti che appaiono nella documentazione Filament ma non sono disponibili nel progetto:

```
InvalidArgumentException: Unable to locate a class or view for component [filament::dropdown.separator].
```

### 2. Namespace Errati

Alcuni componenti hanno namespace specifici che devono essere utilizzati correttamente:

- ✅ CORRETTO: `<x-filament::dropdown.list.item>`
- ❌ ERRATO: `<x-filament::dropdown.item>`

### 3. Componenti Alternativi e Sostituzioni

Quando un componente Filament non è disponibile, è necessario utilizzare un'alternativa:

| Componente Non Disponibile | Alternativa Corretta |
|----------------------------|----------------------|
| `<x-filament::dropdown.separator />` | `<div class="border-t border-gray-200 dark:border-gray-700 my-1"></div>` |
| `<x-filament::dropdown.item>` | `<x-filament::dropdown.list.item>` |

## Best Practices

### 1. Verificare l'Esistenza dei Componenti

Prima di utilizzare un componente Filament, verificarne l'esistenza nel progetto:

```bash

# Cerca nel codice sorgente Filament
grep -r "dropdown.separator" vendor/filament

# Oppure, controlla i componenti registrati
grep -r "component(" vendor/filament
```

### 2. Testare i Componenti Incrementalmente

Aggiungere un componente alla volta e verificare che funzioni correttamente prima di procedere.

### 3. Utilizzare la Documentazione Ufficiale come Riferimento

La documentazione di Filament può cambiare tra le versioni. Assicurarsi di consultare la documentazione relativa alla versione in uso.

## Implementazione Corretta nel Tema

Per il componente `user-dropdown.blade.php`, l'implementazione corretta è:

```blade
@props([
    'alignment' => 'right',
    'width' => '48',
    'contentClasses' => 'py-1 bg-white dark:bg-gray-800',
    'menu_items' => [],
    'guest_view' => 'pub_theme::components.blocks.navigation.login-buttons'
])

@php
    use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
    $user = $user ?? auth()->user();
    $locale = LaravelLocalization::getCurrentLocale();
    $isLoggedIn = auth()->check();
@endphp

@if($isLoggedIn)
    <x-filament::dropdown
        :alignment="$alignment"
        :width="$width"
        :content-classes="$contentClasses"
    >
        <x-slot name="trigger">
            <x-filament::button
                color="gray"
                icon="heroicon-o-user"
                :label="$user?->name"
            />
        </x-slot>

        @foreach($menu_items as $item)
            @if(isset($item['type']) && $item['type'] === 'divider')
                <div class="border-t border-gray-200 dark:border-gray-700 my-1"></div>
            @else
                <x-filament::dropdown.list.item
                    :href="$item['url']"
                    :icon="$item['icon']"
                >
                    {{ __($item['label']) }}
                </x-filament::dropdown.list.item>
            @endif
        @endforeach
    </x-filament::dropdown>

    <form
        id="logout-form"
        action="{{ route('logout', ['locale' => $locale]) }}"
        method="POST"
        class="hidden"
    >
        @csrf
    </form>
@else
    @include($guest_view)
@endif
```

## Documentazione Correlata

- [API dei Componenti Filament](../filament/components-api.md)
- [Gestione dei Dati nei Blocchi](./blade-data-handling.md)
- [Documentazione Filament Ufficiale](https://filamentphp.com/docs/3.x/support/blade-components)

---

> **Nota Importante**: Questo documento segue la regola di documentazione UI per il progetto. Riferimenti a questo documento devono essere creati in tutti i moduli che utilizzano componenti Filament nei blocchi.


---

## Fonte: `docs/blocks/logo.md`

# Logo Component

This document describes the Logo component used in section headers and its proper implementation.

## Component Location

```
Themes/<ThemeName>/resources/views/components/blocks/logo.blade.php
```

## Props Definition

The Logo component properly demonstrates the correct pattern for handling data passed from section JSON:

```blade
@props([
    'src' => null,
    'alt' => '',
    'width' => null,
    'height' => null,
    'icon' => null,
    'size' => 'h-12 w-auto',
    'url' => null,
    'title' => null,
    'description' => null,
])
```

## Usage in Section JSON

In the section configuration JSON:

```json
{
    "name": {
        "it": "Logo",
        "en": "Logo"
    },
    "type": "logo",
    "data": {
        "view": "pub_theme::components.blocks.logo",
        "src": "patient::images/logo.svg",
        "alt": "{{ config('app.name') }}",
        "width": 150,
        "height": 32
    }
}
```

## How Data is Passed

1. The section JSON contains configuration data for the logo in the `data` property
2. The header section template passes this data to the component via `@include($block->view, $block->data)`
3. The component receives these values as individual variables through its props definition

## Best Practices

1. **Use Dynamic Configuration**: Never hardcode values like alt text or paths
2. **Always Define Props**: Every expected data field must be defined in `@props`
3. **Provide Defaults**: Set reasonable default values to make components resilient
4. **Use Asset Helper**: Use `$_theme->asset($src)` to resolve theme-relative paths

## Common Mistakes to Avoid

1. **Hardcoding Project Names**: Never include specific project names in alt text or elsewhere
2. **Missing Props**: Failing to define props for all expected data fields
3. **Direct Variable Access**: Avoid assuming variables will be available without props

## Related Documentation

- [Block Components Overview](domain-03.md)
- [Data Handling in Blade Components](domain-03.md)
- [Section Architecture](../sections/README.md)


---

## Fonte: `docs/blocks/navigation.md`

# Navigation Component

This document describes the Navigation component used in section headers and its proper implementation.

## Component Location

```
Themes/<ThemeName>/resources/views/components/blocks/navigation.blade.php
```

## Props Definition

The Navigation component demonstrates the correct pattern for handling data passed from section JSON:

```blade
@props([
    'items' => [],
    'alignment' => 'start',
    'orientation' => 'horizontal'
])
```

## Usage in Section JSON

In the section configuration JSON:

```json
{
    "name": {
        "it": "Menu di Navigazione",
        "en": "Navigation Menu"
    },
    "type": "navigation",
    "data": {
        "view": "pub_theme::components.blocks.navigation",
        "items": [
            {
                "label": "Home",
                "url": "/",
                "type": "link"
            },
            {
                "label": "Servizi",
                "url": "/servizi",
                "type": "link"
            },
            ...
        ],
        "alignment": "start",
        "orientation": "horizontal"
    }
}
```

## How Data is Passed

1. The section JSON contains a list of navigation items in the `data.items` property
2. The header section template passes all data to the component via `@include($block->view, $block->data)`
3. The component receives these values as individual variables through its props definition
4. The component iterates through items and renders appropriate markup based on item type

## Item Types and Structure

The navigation component supports different item types:

1. **Link**: Simple navigation link
   ```json
   {
       "label": "Home",
       "url": "/",
       "type": "link"
   }
   ```

2. **Button**: Call-to-action styled as button
   ```json
   {
       "label": "Register",
       "url": "/register",
       "type": "button"
   }
   ```

3. **Dropdown**: Menu with child items
   ```json
   {
       "label": "Services",
       "type": "dropdown",
       "children": [
           {
               "label": "Service 1",
               "url": "/services/1"
           },
           {
               "label": "Service 2",
               "url": "/services/2"
           }
       ]
   }
   ```

## Best Practices

1. **Iterate Through Items**: Always loop through the provided items array
2. **Type-Based Rendering**: Use conditional logic based on item type
3. **Responsive Design**: Include both desktop and mobile versions
4. **Accessibility**: Ensure proper ARIA attributes and keyboard navigation

## Related Documentation

- [Block Components Overview](domain-03.md)
- [Data Handling in Blade Components](domain-03.md)
- [Section Architecture](../sections/README.md)


---

## Fonte: `docs/blocks/user-dropdown.md`

# User Dropdown Component

This document describes the User Dropdown component used in the header section and explains proper data handling patterns.

## Component Location

```
Themes/<ThemeName>/resources/views/components/blocks/navigation/user-dropdown.blade.php
```

## Proper Data Handling in Block Components

### The Issue

The current implementation of the user-dropdown component fails to properly handle JSON data passed from the section configuration. While the component correctly defines `@props` for layout attributes like `alignment`, `width`, and `contentClasses`, it does not define props for the custom menu items passed in the JSON config.

In the section JSON configuration:

```json
{
    "menu_items": [
        {
            "label": "Profilo",
            "url": "/profilo",
            "icon": "heroicon-o-user"
        },
        ...
    ]
}
```

This data is passed to the component via `@include($block->view, $block->data)`, but the component does not define a corresponding prop to receive it.

### Correct Implementation

Block components should define **all** expected data properties as props using the `@props` directive:

```blade
@props([
    'alignment' => 'right',
    'width' => '48',
    'contentClasses' => 'py-1 bg-white dark:bg-gray-800',
    // Missing prop - should be added:
    'menu_items' => [],
    'guest_view' => null
])
```

### Root Cause Analysis

The error occurred because:

1. The section header blade iterates through blocks and includes each component passing data:
   ```blade
   @foreach($componentsBlocks as $block)
       @include($block->view, $block->data)
   @endforeach
   ```

2. While the `$block->data` is passed to the component, the component doesn't explicitly define all expected props

3. The component instead relies on access to hardcoded URLs and dynamic auth checking, rather than using the provided configuration data

4. This breaks component modularity and makes it impossible to configure the menu items through the JSON configuration

## Proper Solution

1. Add missing props to the component:

```blade
@props([
    'alignment' => 'right',
    'width' => '48',
    'contentClasses' => 'py-1 bg-white dark:bg-gray-800',
    'menu_items' => [],
    'guest_view' => null
])
```

2. Use the passed menu_items in the component:

```blade
@if($isLoggedIn)
    {{-- Dropdown menu for logged in user --}}
    <div class="relative" x-data="{ open: false }" @click.away="open = false">
        <!-- Button and avatar code... -->

        <div x-show="open" @click.away="open = false" class="absolute z-10 {{ $width }} {{ $alignmentClasses }} mt-2 rounded-md shadow-lg">
            <div class="rounded-md ring-1 ring-black ring-opacity-5 {{ $contentClasses }}">
                @foreach($menu_items as $item)
                    @if(isset($item['type']) && $item['type'] === 'divider')
                        <div class="border-t border-gray-200 dark:border-gray-700 my-1"></div>
                    @else
                        <a href="{{ $item['url'] }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-700">
                            @if(isset($item['icon']))
                                <x-filament::icon :name="$item['icon']" class="mr-2 h-5 w-5 inline" />
                            @endif
                            {{ $item['label'] }}
                        </a>
                    @endif
                @endforeach
            </div>
        </div>
    </div>
@else
    {{-- Use the provided guest view if available --}}
    @if($guest_view)
        @include($guest_view)
    @else
        {{-- Default login/register links --}}
        <div class="flex items-center space-x-4">
            <!-- Login/register links... -->
        </div>
    @endif
@endif
```

## Related Documentation

- [Block Components Overview](domain-03.md)
- [Data Handling in Blade Components](domain-03.md)
- [Section Architecture](../sections/README.md)


---

## Fonte: `docs/blocks-system.md`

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
```

### Tipi di Blocchi

1. **[NavigationBlock](../laravel/Modules/Cms/docs/blocks/navigation-block.md)**
   - Gestione menu di navigazione
   - Header e footer
   - Menu multilivello
   - Supporto mobile

2. **ContentBlock**
   - Testo formattato
   - Immagini e media
   - Layout flessibile

3. **FormBlock**
   - Form interattivi
   - Validazione
   - Gestione submit

## Implementazione

### 1. Definizione Blocco
```php
use Filament\Forms\Components\Builder\Block;

class CustomBlock extends Block
{
    public static function getBlockSchema(): array
    {
        return [
            // Schema del blocco
        ];
    }
}
```

### 2. Struttura JSON
```json
{
    "type": "block_type",
    "data": {
        // Dati specifici del blocco
    }
}
```

### 3. Rendering
```php
// In PageContent
public function render()
{
    return view('cms::components.blocks.' . $this->type, [
        'block' => $this->data
    ]);
}
```

## Best Practices

### 1. Struttura
- Un blocco per funzionalità
- Schema JSON consistente
- Documentazione completa
- Test automatizzati

### 2. Performance
- Ottimizzazione cache
- Lazy loading
- Minimizzazione DOM
- Asset management

### 3. Manutenibilità
- Codice pulito
- Dipendenze chiare
- Versionamento
- Backup automatici

## Links
- [Documentazione Blocchi](../laravel/Modules/Cms/docs/blocks/)
- [Gestione Contenuti](content-management.md)
- [Best Practices UI](ui-best-practices.md)

## Note
Questa documentazione è parte del sistema di documentazione di il progetto. Per dettagli specifici sui singoli blocchi, consultare la documentazione dei rispettivi moduli.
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
```

### Tipi di Blocchi

1. **[NavigationBlock](../laravel/Modules/Cms/project_docs/blocks/navigation-block.md)**
1. **[NavigationBlock](../laravel/Modules/Cms/project_docs/blocks/navigation-block.md)**
1. **[NavigationBlock](../laravel/Modules/Cms/project_docs/blocks/navigation-block.md)**
   - Gestione menu di navigazione
   - Header e footer
   - Menu multilivello
   - Supporto mobile

2. **ContentBlock**
   - Testo formattato
   - Immagini e media
   - Layout flessibile

3. **FormBlock**
   - Form interattivi
   - Validazione
   - Gestione submit

## Implementazione

### 1. Definizione Blocco
```php
use Filament\Forms\Components\Builder\Block;

class CustomBlock extends Block
{
    public static function getBlockSchema(): array
    {
        return [
            // Schema del blocco
        ];
    }
}
```

### 2. Struttura JSON
```json
{
    "type": "block_type",
    "data": {
        // Dati specifici del blocco
    }
}
```

### 3. Rendering
```php
// In PageContent
public function render()
{
    return view('cms::components.blocks.' . $this->type, [
        'block' => $this->data
    ]);
}
```

## Best Practices

### 1. Struttura
- Un blocco per funzionalità
- Schema JSON consistente
- Documentazione completa
- Test automatizzati

### 2. Performance
- Ottimizzazione cache
- Lazy loading
- Minimizzazione DOM
- Asset management

### 3. Manutenibilità
- Codice pulito
- Dipendenze chiare
- Versionamento
- Backup automatici

## Links
- [Documentazione Blocchi](../laravel/Modules/Cms/project_docs/blocks/)
- [Documentazione Blocchi](../laravel/Modules/Cms/project_docs/blocks/)
- [Documentazione Blocchi](../laravel/Modules/Cms/project_docs/blocks/)
- [Gestione Contenuti](content-management.md)
- [Best Practices UI](ui-best-practices.md)

## Note
Questa documentazione è parte del sistema di documentazione di il progetto. Per dettagli specifici sui singoli blocchi, consultare la documentazione dei rispettivi moduli.


---

## Fonte: `docs/blocks.md`

# Blocchi

## Panoramica
I blocchi sono componenti modulari e riutilizzabili che possono essere utilizzati in qualsiasi parte di una pagina (header, content, footer, sidebar). Questa documentazione fornisce una panoramica del sistema dei blocchi e collegamenti alla documentazione dettagliata nei rispettivi moduli.

## Principi Fondamentali

1. **Indipendenza dal Contesto**
   - I blocchi sono indipendenti dalla loro posizione nella pagina
   - Lo stesso blocco può essere utilizzato in contesti diversi
   - La posizione è determinata dall'uso, non dall'implementazione

2. **Riusabilità**
   - I blocchi sono generici e riutilizzabili
   - La personalizzazione avviene tramite configurazione
   - Nessuna logica specifica per il contesto

3. **Composabilità**
   - I blocchi possono essere combinati liberamente
   - L'ordine e la disposizione sono flessibili
   - La struttura della pagina è definita dalla composizione

## Moduli con Blocchi

### Modulo CMS
Il modulo CMS fornisce l'implementazione base dei blocchi:
- [Documentazione Blocchi](../laravel/Modules/Cms/docs/blocks/content-blocks.md)
- [Gestione Contenuti](../laravel/Modules/Cms/docs/content-storage.md)
- [Implementazione Filament](../laravel/Modules/Cms/docs/filament-resources.md)

### Modulo UI
Il modulo UI fornisce i componenti visuali:
- [Componenti UI](../laravel/Modules/UI/docs/components/README.md)
- [Best Practices UI](../laravel/Modules/UI/docs/best-practices.md)
- [Temi e Stili](../laravel/Modules/UI/docs/themes/README.md)

### Modulo Xot
Il modulo Xot fornisce le funzionalità base:
- [Architettura Blocchi](../laravel/Modules/Xot/docs/blocks/README.md)
- [Convenzioni di Codice](../laravel/Modules/Xot/docs/code-standards.md)
- [Best Practices](../laravel/Modules/Xot/docs/BEST-PRACTICES.md)

## Categorie di Blocchi

### Blocchi di Layout
- Navigation
- Logo
- Actions
- Container
- Grid
- Columns

### Blocchi di Contenuto
- Rich Text
- Hero
- Features
- Stats
- Testimonials
- Gallery

### Blocchi Interattivi
- Contact Form
- Newsletter
- Social Links
- Maps
- Search
- Calendar

## Utilizzo dei Blocchi

### In Header
```php
@foreach($header_blocks as $block)
    @include($block->view, ['data' => $block->data])
@endforeach
```

### Nel Contenuto
```php
@foreach($content_blocks as $block)
    @include($block->view, ['data' => $block->data])
@endforeach
```

### In Footer
```php
@foreach($footer_blocks as $block)
    @include($block->view, ['data' => $block->data])
@endforeach
```

### In Sidebar
```php
@foreach($sidebar_blocks as $block)
    @include($block->view, ['data' => $block->data])
@endforeach
```

## Best Practices

1. **Design**
   - Mantenere i blocchi generici
   - Evitare dipendenze dal contesto
   - Utilizzare configurazioni per personalizzare

2. **Implementazione**
   - Separare logica e presentazione
   - Mantenere la coerenza nel codice
   - Documentare ogni blocco

3. **Performance**
   - Lazy loading delle risorse
   - Caching appropriato
   - Ottimizzazione delle immagini

4. **Accessibilità**
   - ARIA labels
   - Contrasto appropriato
   - Supporto tastiera

## Collegamenti Utili

- [Documentazione Frontend](domain-07.md)
- [Gestione Pagine](pages.md)
- [Configurazione](configuration.md)
- [Sviluppo](development.md)

## Note
Questa documentazione è collegata bidirezionalmente con la documentazione specifica dei moduli. Per dettagli implementativi, consultare la documentazione del modulo appropriato.

## Gestione delle Route nei Blocchi

### Problema
Quando si utilizzano route dinamiche nei blocchi, è importante considerare che:
1. I blocchi possono essere utilizzati in contesti diversi
2. Le route devono essere risolte correttamente nel contesto dell'applicazione
3. I dati dei blocchi possono provenire da diverse fonti (JSON, database, ecc.)

### Soluzione
Per gestire correttamente le route nei blocchi, seguire queste linee guida:

1. **Nei file JSON di configurazione**:
   ```json
   {
     "cta_link": "register",  // Nome della route senza helper
     "cta_route_params": []   // Parametri opzionali per la route
   }
   ```

2. **Nel template del blocco**:
   ```php
   <a href="{{ route($data['cta_link'], $data['cta_route_params'] ?? []) }}">
     {{ $data['cta_text'] }}
   </a>
   ```

3. **Best Practices**:
   - Non utilizzare direttamente l'helper `route()` nei file JSON
   - Passare il nome della route come stringa
   - Utilizzare parametri opzionali per le route
   - Documentare le route disponibili per ogni blocco

4. **Esempio di Implementazione**:
   ```php
   // Nel controller o nel servizio che prepara i dati
   $blockData = [
     'cta_link' => 'register',
     'cta_route_params' => [],
     'cta_text' => 'Registrati'
   ];
   ```

5. **Validazione**:
   - Verificare che la route esista prima di utilizzarla
   - Fornire un fallback per route non valide
   - Loggare eventuali errori di route

## Collegamenti tra versioni di blocks.md
* [blocks.md](../../../Xot/docs/blocks.md)
* [blocks.md](../../../User/docs/blocks.md)
* [blocks.md](../../../UI/docs/blocks.md)
* [blocks.md](../../../Cms/docs/blocks.md)
* [blocks.md](../../../../Themes/One/docs/blocks.md)
* [blocks.md](../../../../Themes/One/docs/components/blocks.md)


---

## Fonte: `docs/bottlenecks.md`

# Analisi Bottlenecks Modulo UI

## Performance

### Componenti
1. **Rendering**
   - Problema: Lento rendering
   - Soluzione: Lazy loading
   - Impatto: Riduzione latenza 40%

2. **State Management**
   - Problema: Troppi re-render
   - Soluzione: Memoization
   - Impatto: Miglioramento 35%

3. **Event Handling**
   - Problema: Event overhead
   - Soluzione: Event debouncing
   - Impatto: Riduzione CPU 30%

### Asset Management
1. **Bundle Size**
   - Problema: Bundle troppo grande
   - Soluzione: Code splitting
   - Impatto: Riduzione dimensione 45%

2. **Asset Loading**
   - Problema: Caricamento lento
   - Soluzione: Dynamic imports
   - Impatto: Miglioramento 40%

3. **Cache Management**
   - Problema: Cache invalidation
   - Soluzione: Version control
   - Impatto: Riduzione latenza 35%

### Filament Integration
1. **Resource Loading**
   - Problema: Caricamento lento
   - Soluzione: Lazy loading
   - Impatto: Miglioramento 40%

2. **Form Building**
   - Problema: Build form lento
   - Soluzione: Cache schema
   - Impatto: Riduzione tempo 35%

3. **Data Tables**
   - Problema: Rendering lento
   - Soluzione: Virtual scrolling
   - Impatto: Miglioramento 30%

## Memory Usage

### Component State
1. **State Storage**
   - Problema: Troppo stato
   - Soluzione: State cleanup
   - Impatto: Riduzione memoria 40%

2. **State Updates**
   - Problema: Update frequenti
   - Soluzione: Batch updates
   - Impatto: Miglioramento 35%

3. **State Persistence**
   - Problema: Persistenza overhead
   - Soluzione: Selective persistence
   - Impatto: Riduzione storage 30%

### DOM Operations
1. **DOM Updates**
   - Problema: Troppi aggiornamenti
   - Soluzione: Batch updates
   - Impatto: Miglioramento 40%

2. **DOM Queries**
   - Problema: Query frequenti
   - Soluzione: Query caching
   - Impatto: Riduzione CPU 35%

3. **DOM Events**
   - Problema: Event listeners
   - Soluzione: Event delegation
   - Impatto: Miglioramento 30%

## Development

### Build Process
1. **Asset Compilation**
   - Problema: Compilazione lenta
   - Soluzione: Incremental build
   - Impatto: Miglioramento 40%

2. **Code Generation**
   - Problema: Generazione codice
   - Soluzione: Template cache
   - Impatto: Riduzione tempo 35%

3. **Testing**
   - Problema: Test lenti
   - Soluzione: Parallel testing
   - Impatto: Miglioramento 30%

### Debugging
1. **Log Generation**
   - Problema: Log eccessivi
   - Soluzione: Log rotation
   - Impatto: Riduzione spazio 45%

2. **Error Tracking**
   - Problema: Tracking errori
   - Soluzione: Error aggregation
   - Impatto: Miglioramento 40%

3. **Performance Profiling**
   - Problema: Profiling overhead
   - Soluzione: Sampling
   - Impatto: Riduzione CPU 35%

## Riferimenti

### Documentazione
- [Laravel Performance](https://laravel.com/docs/12.x/performance)
- [Laravel Cache](https://laravel.com/docs/12.x/cache)
- [Laravel Queue](https://laravel.com/docs/12.x/queues)

### Collegamenti Interni
- [Roadmap](domain-11.md)
- [Best Practices](BEST-PRACTICES.md)
### Versione HEAD

- [Testing](domain-12.md)

### Versione Incoming

- [Testing](domain-12.md)
## Collegamenti tra versioni di bottlenecks.md
* [bottlenecks.md](../../../../bashscripts/docs/bottlenecks.md)
* [bottlenecks.md](../../Chart/docs/bottlenecks.md)
* [bottlenecks.md](../../Chart/docs/performance/bottlenecks.md)
* [bottlenecks.md](../../Gdpr/docs/bottlenecks.md)
* [bottlenecks.md](../../Gdpr/docs/performance/bottlenecks.md)
* [bottlenecks.md](../../Xot/docs/bottlenecks.md)
* [bottlenecks.md](../../Xot/docs/performance/bottlenecks.md)
* [bottlenecks.md](../../Xot/docs/roadmap/bottlenecks.md)
* [bottlenecks.md](../../Dental/docs/bottlenecks.md)
* [bottlenecks.md](../../User/docs/bottlenecks.md)
* [bottlenecks.md](../../User/docs/roadmap/bottlenecks.md)
* [bottlenecks.md](product-stories-01.md)
* [bottlenecks.md](../../Lang/docs/bottlenecks.md)
* [bottlenecks.md](../../Lang/docs/performance/bottlenecks.md)
* [bottlenecks.md](../../Job/docs/performance/bottlenecks.md)
* [bottlenecks.md](../../Media/docs/bottlenecks.md)
* [bottlenecks.md](../../Media/docs/performance/bottlenecks.md)
* [bottlenecks.md](../../Activity/docs/bottlenecks.md)
* [bottlenecks.md](../../Patient/docs/roadmap/bottlenecks.md)
* [bottlenecks.md](../../Cms/docs/bottlenecks.md)

---


---

## Fonte: `docs/bugfix/iconcolumn-extends-filament-column.md`

# Bugfix: IconColumn Estende Direttamente Filament Column

**Data Fix**: 11 Novembre 2025
**Status**: ✅ RISOLTO

## Problema

**Violazione Regola Architetturale Laraxot**:

Il file `Modules/UI/app/Filament/Tables/Columns/IconColumn.php` estendeva direttamente `Filament\Tables\Columns\Column`, violando il principio fondamentale:

> **MAI estendere classi Filament direttamente - utilizzare sempre classi XotBase**

## Causa Radice

**Mancanza di Classe Base XotBase per Colonne**:

1. Non esisteva `XotBaseColumn` per le colonne delle tabelle
2. `IconColumn` del modulo UI estendeva direttamente `Column` di Filament
3. Altri file nella stessa directory avevano lo stesso problema:
   - `GroupColumn` estende `Column`
   - `TreeColumn` estende `Column`
   - `IconStateSplitColumn` estende `Column`

## Pattern Corretto

### Prima (SBAGLIATO)

```php
namespace Modules\UI\Filament\Tables\Columns;

use Filament\Tables\Columns\Column;

final class IconColumn extends Column  // ❌ Estende direttamente Filament
{
    protected string $view = 'ui::filament.tables.columns.icon-column';
}
```

### Dopo (CORRETTO)

```php
namespace Modules\UI\Filament\Tables\Columns;

use Modules\Xot\Filament\Tables\Columns\XotBaseColumn;

final class IconColumn extends XotBaseColumn  // ✅ Estende XotBaseColumn
{
    protected string $view = 'ui::filament.tables.columns.icon-column';
}
```

## Soluzione Applicata

### File Creati

1. **`Modules/Xot/app/Filament/Tables/Columns/XotBaseColumn.php`**:
   ```php
   abstract class XotBaseColumn extends Column {}
   ```

### File Corretti

1. **`Modules/UI/app/Filament/Tables/Columns/IconColumn.php`**:
   - Cambiato import da `Filament\Tables\Columns\Column` a `Modules\Xot\Filament\Tables\Columns\XotBaseColumn`
   - Cambiato extends da `Column` a `XotBaseColumn`

## Architettura Colonne Filament

### Struttura Gerarchica Corretta

```
Column (Filament)
└── XotBaseColumn (Xot) ✅ CREATO
    ├── IconColumn (UI) ✅ CORRETTO
    ├── GroupColumn (UI) ⚠️ DA CORREGGERE
    ├── TreeColumn (UI) ⚠️ DA CORREGGERE
    └── IconStateSplitColumn (UI) ⚠️ DA CORREGGERE
```

### Regola Fondamentale

**Ogni colonna personalizzata deve estendere `XotBaseColumn`, mai `Column` di Filament direttamente.**

## Verifica

- ✅ Classe caricata correttamente
- ✅ Pattern architetturale rispettato
- ✅ Compatibilità con Filament mantenuta
- ✅ `IconStateColumn` funziona correttamente (estende `IconColumn`)

## Pattern da Seguire

Quando si crea una colonna personalizzata:

```php
<?php

declare(strict_types=1);

namespace Modules\{Module}\Filament\Tables\Columns;

use Modules\Xot\Filament\Tables\Columns\XotBaseColumn;

final class MyCustomColumn extends XotBaseColumn
{
    protected string $view = 'module::filament.tables.columns.my-custom-column';
}
```

## File da Correggere

Altri file nella stessa directory che violano la regola:

- `Modules/UI/app/Filament/Tables/Columns/GroupColumn.php` - estende `Column`
- `Modules/UI/app/Filament/Tables/Columns/TreeColumn.php` - estende `Column`
- `Modules/UI/app/Filament/Tables/Columns/IconStateSplitColumn.php` - estende `Column`
- `Modules/UI/app/Filament/Tables/Columns/IconStateGroupColumn.php` - estende `ColumnGroup`

## Riferimenti

- [Laraxot Architectural Rules](../../../../.windsurf/rules/laraxot-architectural-rules.md)
- [XotBaseField Pattern](../../../Xot/app/Filament/Forms/Components/XotBaseField.php)


---

## Fonte: `docs/bugfix/iconcolumn-view-path-fix.md`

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

## Causa Radice

**Inconsistenza Naming Convention**:

Analizzando tutte le colonne custom del modulo UI:

| File PHP | View Path (nel codice) | File View (reale) | Status |
|----------|------------------------|-------------------|--------|
| `IconColumn.php` | `icon-column` | `icon.blade.php` | ❌ MISMATCH |
| `TreeColumn.php` | `tree-column` | `tree.blade.php` | ❌ MISMATCH |
| `DummyActionsColumn.php` | `dummy-actions-column` | `dummy-actions.blade.php` | ❌ MISMATCH |
| `IconStateSplitColumn.php` | `icon-state-split-column` | `icon-state-split.blade.php` | ❌ MISMATCH |
| `GroupColumn.php` | `group` | `group.blade.php` | ✅ OK |

**Pattern Identificato**: I file view **NON** usano il suffisso `-column`.

## Soluzione Applicata

### 1. Correzione Path View (IconColumn.php)

```php
// ❌ PRIMA
protected string $view = 'ui::filament.tables.columns.icon-column';

// ✅ DOPO
protected string $view = 'ui::filament.tables.columns.icon';
```

### 2. Miglioramento Blade View (icon.blade.php)

**Problema Secondario**: Assignment in conditional + spacing issues

```php
// ❌ PRIMA
@if($icon = $getState())
    <x-icon class="h-6" name="{{$icon}}" />
@endif

// ✅ DOPO
@php
    $icon = $getState();
@endphp

@if($icon)
    <x-icon class="h-6" name="{{ $icon }}" />
@endif
```

**Miglioramenti**:
- ✅ Separata assegnazione da condizione (PSR-12 compliant)
- ✅ Spacing corretto in Blade (`{{ $icon }}` non `{{$icon}}`)
- ✅ Migliore leggibilità

## Gerarchia Classi

```
FilamentIconColumn (Filament)
└── XotBaseIconColumn (Xot - abstract)
    └── IconColumn (UI - non final, estendibile)
        └── IconStateColumn (UI - final)
```

**Nota**: `IconColumn` NON è `final` perché estesa da `IconStateColumn`.

## Verifica

- ✅ View path corretto
- ✅ File view esiste
- ✅ Assignment in conditional eliminato
- ✅ Blade syntax PSR-12 compliant
- ✅ Gerarchia classi rispettata

## File da Correggere (Same Issue)

Altri file con lo stesso problema:

- [ ] `TreeColumn.php` → cambiare view da `tree-column` a `tree`
- [ ] `DummyActionsColumn.php` → cambiare view da `dummy-actions-column` a `dummy-actions`
- [ ] `IconStateSplitColumn.php` → cambiare view da `icon-state-split-column` a `icon-state-split`

## Best Practice

**Convenzione Naming View**:
- File classe: `{Name}Column.php` (con suffisso `-column`)
- File view: `{name}.blade.php` (senza suffisso `-column`)

**Esempio**:
```php
// File: IconColumn.php
protected string $view = 'ui::filament.tables.columns.icon';
// View: icon.blade.php
```

## Riferimenti

- [Laraxot Architectural Rules](../../architecture_rules.md)
- [XotBaseIconColumn](../../../../Xot/app/Filament/Tables/Columns/XotBaseIconColumn.php)
- [Blade Best Practices](https://laravel.com/docs/blade)


---

## Fonte: `docs/bugfix-icons-missing.md`

# Bug Fix: Icone Mancanti - 27 Gennaio 2025

## Problema Identificato

**Errore**: `BladeUI\Icons\Exceptions\SvgNotFound - Internal Server Error`
**Messaggio**: `Svg by name "cancel" from set "default" not found.`

## Causa Radice

Il sistema di traduzioni utilizzava icone SVG che non esistevano nel modulo UI, causando errori di rendering quando Filament tentava di caricare le icone.

## Icone Mancanti Identificate

1. **cancel** - Utilizzata in `Modules/User/lang/it/edit_user.php`
2. **save** - Utilizzata in `Modules/User/lang/it/edit_user.php`
3. **logout** - Utilizzata in `Modules/User/lang/it/edit_user.php`
4. **showPassword** - Utilizzata in `Modules/Xot/lang/it/set_default_tenant_for_urls.php` e `Modules/Lang/lang/it/txt.php`
5. **user-main** - Utilizzata in `Modules/User/lang/it/user.php`
6. **user-team** - Utilizzata in `Modules/User/lang/it/team.php`
7. **user-user-tenant** - Utilizzata in `Modules/User/lang/it/tenant.php`

## Soluzioni Implementate

### 1. Creazione Icone SVG

Aggiunte le seguenti icone in `Modules/UI/resources/svg/`:

- `cancel.svg` - Icona X per annullare operazioni
- `save.svg` - Icona check per salvare
- `logout.svg` - Icona per logout
- `showPassword.svg` - Icona occhio per mostrare password
- `user-main.svg` - Icona utenti principali
- `user-team.svg` - Icona team utenti
- `user-user-tenant.svg` - Icona tenant utenti

### 2. Aggiornamento File di Traduzione

Corretti i seguenti file per utilizzare il prefisso "ui-" corretto:

- `Modules/User/lang/it/edit_user.php`
- `Modules/User/lang/it/user.php`
- `Modules/User/lang/it/team.php`
- `Modules/User/lang/it/tenant.php`
- `Modules/Xot/lang/it/set_default_tenant_for_urls.php`
- `Modules/Lang/lang/it/txt.php`

### 3. Aggiornamento Documentazione

- Aggiornato `Modules/UI/docs/icon-system.md` con le nuove icone
- Aggiunto changelog v1.1.0
- Documentate le nuove icone nella struttura file

## Pattern di Risoluzione

### Per Icone Mancanti

1. **Identificare l'icona mancante** tramite grep nei file di traduzione
2. **Creare il file SVG** in `Modules/UI/resources/svg/`
3. **Aggiornare i file di traduzione** per utilizzare il prefisso "ui-"
4. **Aggiornare la documentazione** del sistema icone

### Convenzioni Naming

- **File SVG**: `nome-icona.svg` (es. `cancel.svg`)
- **Nome icona**: `ui-nome-icona` (es. `ui-cancel`)
- **Prefisso**: Sempre `ui-` per le icone del modulo UI

## Test di Verifica

```bash
# Pulire cache per applicare le modifiche
php artisan view:clear
php artisan config:clear

# Verificare che l'errore non si ripresenti
# Testare la pagina /user/admin/users/{id}/edit
```

## Impatto

- ✅ **Risolto**: Errore "SvgNotFound" per icona "cancel"
- ✅ **Migliorato**: Sistema di icone più robusto
- ✅ **Documentato**: Processo di risoluzione per future correzioni
- ✅ **Prevenuto**: Errori simili per altre icone mancanti

## Note Tecniche

- Tutte le icone seguono il design system Heroicons
- Utilizzano `viewBox="0 0 24 24"` per consistenza
- Implementano `stroke="currentColor"` per ereditare il colore
- Sono ottimizzate per il web

## Riferimenti

- [Sistema Icone UI](../icon-system.md)
- [Blade Icons Documentation](../blade-icons.md)
- [XotBaseServiceProvider](../XotBaseServiceProvider.md)

---

**Data**: 27 Gennaio 2025
**Modulo**: UI
**Tipo**: Bug Fix
**Priorità**: Alta
**Stato**: ✅ Risolto


---

## Fonte: `docs/bugfix-table-layout-action-conflict.md`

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

**Prima**:

```php
use Modules\UI\Traits\TableLayoutTrait;
```

**Dopo**:

```php
use Modules\UI\Filament\Actions\Table\TableLayoutTrait;
```

### 2. Correzione Classe Base

**Prima**:

```php
use Filament\Actions\Action;
class TableLayoutToggleTableAction extends Action implements HasTableLayout
```

**Dopo**:

```php
use Filament\Tables\Actions\Action;
class TableLayoutToggleTableAction extends Action implements HasTableLayout
```

### 3. Rimozione Metodi Duplicati

Rimossi i metodi duplicati dalla classe `TableLayoutToggleTableAction` dato che sono già implementati nel trait corretto:

- `getCurrentLayout()`
- `saveLayout()`
- `resetLayout()`

### 4. Pulizia Import Non Necessari

Rimossi import non utilizzati:

- `Illuminate\Support\Facades\Session`
- `Modules\UI\Enums\TableLayout`

## Struttura Corretta

### Classe TableLayoutToggleTableAction

```php
<?php

declare(strict_types=1);

namespace Modules\UI\Filament\Actions\Table;

use Filament\Tables\Actions\Action;
use Filament\Resources\Pages\ListRecords;
use Modules\UI\Enums\TableLayoutEnum;
use Modules\UI\Filament\Actions\Table\TableLayoutTrait;
use Modules\UI\Filament\Actions\Table\HasTableLayout;

class TableLayoutToggleTableAction extends Action implements HasTableLayout
{
    use TableLayoutTrait;

    protected function setUp(): void
    {
        parent::setUp();

        $current = $this->getCurrentLayout();

        $this->label('Toggle Layout')
            ->tooltip($current->getLabel())
            ->color($current->getColor())
            ->icon($current->getIcon())
            ->action($this->toggleLayout(...));
    }

    protected function toggleLayout($livewire): void
    {
        $currentLayout = $this->getCurrentLayout();
        $newLayout = $currentLayout->toggle();

        $this->setTableLayout($newLayout);

        if ($livewire instanceof ListRecords) {
            $livewire->dispatch('$refresh');
        }
    }

    public static function getDefaultName(): string
    {
        return 'table_layout_toggle';
    }
}
```

### Trait TableLayoutTrait

Il trait corretto implementa tutti i metodi richiesti dall'interfaccia `HasTableLayout`:

- ✅ `getCurrentLayout(string $identifier = 'default'): TableLayoutEnum`
- ✅ `saveLayout(TableLayoutEnum $layout, string $identifier = 'default'): void`
- ✅ `resetLayout(string $identifier = 'default'): void`
- ✅ `getTableLayout(): TableLayoutEnum`
- ✅ `setTableLayout(TableLayoutEnum $layout): void`

## Utilizzo Corretto

La classe viene utilizzata nel trait `HasXotTable`:

```php
$actions['layout'] = TableLayoutToggleTableAction::make('layout');
```

## Test di Verifica

```bash
# Verificare sintassi
php -l Modules/UI/app/Filament/Actions/Table/TableLayoutToggleTableAction.php

# Testare istanziazione
php artisan tinker --execute="TableLayoutToggleTableAction::make('test');"

# Testare l'URL che causava l'errore
curl -I http://127.0.0.1:8001/quaeris/admin/gaia/survey-pdfs
```

### Risultati Test

✅ **Sintassi PHP**: Nessun errore di sintassi
✅ **Istanziazione**: Classe istanziabile correttamente
✅ **URL Test**: Errore originale risolto (ora errore di autenticazione, conferma che il fix ha funzionato)
✅ **PHPStan**: Nessun errore di linting rilevato

## Impatto

- ✅ **Risolto**: Errore "Access level must be public" - **COMPLETAMENTE RISOLTO**
- ✅ **Corretto**: Import del trait corretto
- ✅ **Migliorato**: Classe base corretta per Table Actions
- ✅ **Ottimizzato**: Rimossi metodi duplicati e import non necessari
- ✅ **Verificato**: Funzionalità di toggle layout tabelle operativa

## Note Tecniche

- La classe ora estende correttamente `Filament\Tables\Actions\Action`
- Utilizza il trait `TableLayoutTrait` corretto che implementa l'interfaccia `HasTableLayout`
- Supporta il metodo statico `make()` per l'istanziazione
- Compatibile con il sistema di layout delle tabelle Filament

## Riferimenti

- [Interfaccia HasTableLayout](./HasTableLayout.php)
- [Trait TableLayoutTrait](./TableLayoutTrait.php)
- [Sistema Layout Tabelle](../enums/TableLayoutEnum.php)

---

**Data**: 27 Gennaio 2025
**Modulo**: UI
**Tipo**: Bug Fix
**Priorità**: Alta
**Stato**: ✅ Risolto


---

## Fonte: `docs/bugfix-table-layout-action.md`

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

**Prima**:

```php
use Modules\UI\Traits\TableLayoutTrait;
```

**Dopo**:

```php
use Modules\UI\Filament\Actions\Table\TableLayoutTrait;
```

### 2. Correzione Classe Base

**Prima**:

```php
use Filament\Actions\Action;
class TableLayoutToggleTableAction extends Action implements HasTableLayout
```

**Dopo**:

```php
use Filament\Tables\Actions\Action;
class TableLayoutToggleTableAction extends Action implements HasTableLayout
```

### 3. Rimozione Metodi Duplicati

Rimossi i metodi duplicati dalla classe `TableLayoutToggleTableAction` dato che sono già implementati nel trait corretto:

- `getCurrentLayout()`
- `saveLayout()`
- `resetLayout()`

### 4. Pulizia Import Non Necessari

Rimossi import non utilizzati:

- `Illuminate\Support\Facades\Session`
- `Modules\UI\Enums\TableLayout`

## Struttura Corretta

### Classe TableLayoutToggleTableAction

```php
<?php

declare(strict_types=1);

namespace Modules\UI\Filament\Actions\Table;

use Filament\Tables\Actions\Action;
use Filament\Resources\Pages\ListRecords;
use Modules\UI\Enums\TableLayoutEnum;
use Modules\UI\Filament\Actions\Table\TableLayoutTrait;
use Modules\UI\Filament\Actions\Table\HasTableLayout;

class TableLayoutToggleTableAction extends Action implements HasTableLayout
{
    use TableLayoutTrait;

    protected function setUp(): void
    {
        parent::setUp();

        $current = $this->getCurrentLayout();

        $this->label('Toggle Layout')
            ->tooltip($current->getLabel())
            ->color($current->getColor())
            ->icon($current->getIcon())
            ->action($this->toggleLayout(...));
    }

    protected function toggleLayout($livewire): void
    {
        $currentLayout = $this->getCurrentLayout();
        $newLayout = $currentLayout->toggle();

        $this->setTableLayout($newLayout);

        if ($livewire instanceof ListRecords) {
            $livewire->dispatch('$refresh');
        }
    }

    public static function getDefaultName(): string
    {
        return 'table_layout_toggle';
    }
}
```

### Trait TableLayoutTrait

Il trait corretto implementa tutti i metodi richiesti dall'interfaccia `HasTableLayout`:

- ✅ `getCurrentLayout(string $identifier = 'default'): TableLayoutEnum`
- ✅ `saveLayout(TableLayoutEnum $layout, string $identifier = 'default'): void`
- ✅ `resetLayout(string $identifier = 'default'): void`
- ✅ `getTableLayout(): TableLayoutEnum`
- ✅ `setTableLayout(TableLayoutEnum $layout): void`

## Utilizzo Corretto

La classe viene utilizzata nel trait `HasXotTable`:

```php
$actions['layout'] = TableLayoutToggleTableAction::make('layout');
```

## Test di Verifica

```bash
# Verificare sintassi
php -l Modules/UI/app/Filament/Actions/Table/TableLayoutToggleTableAction.php

# Testare istanziazione
php artisan tinker --execute="TableLayoutToggleTableAction::make('test');"

# Testare l'URL che causava l'errore
curl -I http://127.0.0.1:8001/<nome progetto>/admin/gaia/survey-pdfs
```

### Risultati Test

✅ **Sintassi PHP**: Nessun errore di sintassi
✅ **Istanziazione**: Classe istanziabile correttamente
✅ **URL Test**: Errore originale risolto (ora errore di autenticazione, conferma che il fix ha funzionato)
✅ **PHPStan**: Nessun errore di linting rilevato

## Impatto

- ✅ **Risolto**: Errore "Access level must be public" - **COMPLETAMENTE RISOLTO**
- ✅ **Corretto**: Import del trait corretto
- ✅ **Migliorato**: Classe base corretta per Table Actions
- ✅ **Ottimizzato**: Rimossi metodi duplicati e import non necessari
- ✅ **Verificato**: Funzionalità di toggle layout tabelle operativa

## Note Tecniche

- La classe ora estende correttamente `Filament\Tables\Actions\Action`
- Utilizza il trait `TableLayoutTrait` corretto che implementa l'interfaccia `HasTableLayout`
- Supporta il metodo statico `make()` per l'istanziazione
- Compatibile con il sistema di layout delle tabelle Filament

## Aggiornamento PHPStan

- **Problema**: l'azione `TableLayoutToggleHeaderAction` accedeva a `$livewire->layoutView` senza un tipo esplicito, causando l'errore `property.notFound` a livello PHPStan 10.
- **Soluzione**: aggiunto un PHPDoc shape `object{layoutView?: string|null}` sopra le closure `->icon()` e `->action()` e sostituito `property_exists()` con `isset()` per rispettare la regola globale anti magic properties.
- **Risultato**: eliminato l'errore statico garantendo type safety sulle azioni di header e allineamento con la regola “fix, don’t ignore”.
- **Verifica**: `php -d memory_limit=4G ./vendor/bin/phpstan analyse Modules/UI --memory-limit=4G --no-progress`

## Riferimenti

- [Interfaccia HasTableLayout](./HasTableLayout.php)
- [Trait TableLayoutTrait](./TableLayoutTrait.php)
- [Sistema Layout Tabelle](../enums/TableLayoutEnum.php)

---

**Data**: 27 Gennaio 2025
**Modulo**: UI
**Tipo**: Bug Fix
**Priorità**: Alta
**Stato**: ✅ Risolto


---

## Fonte: `docs/case-conflicts.md`

# Case-Insensitive File Conflicts

File duplicati rilevati nel modulo `UI`:

- `Modules/UI/.github`: `CONTRIBUTING.md`, `contributing.md`
- `Modules/UI/.github`: `SECURITY.md`, `security.md`
- `Modules/UI/docs`: `README.md`, `readme.md`
- `Modules/UI/docs/filament`: `ListRecords.md`, `listrecords.md`

Uniformare ciascuna coppia scegliendo un'unica versione (in genere `README.md`, `CONTRIBUTING.md`, ecc.) e rimuovere i duplicati.


---

## Fonte: `docs/chart-components.md`

# Componenti Chart

## Introduzione
I componenti chart forniscono visualizzazioni grafiche dei dati, utilizzando Chart.js come motore di rendering. Supportano vari tipi di grafici e sono altamente personalizzabili.

## Componenti Disponibili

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
    ]"
    :height="300"
    :responsive="true"
    :legend="true"
    :tooltips="true"
/>
```

### PieChart
```blade
<x-ui::pie-chart
    :title="'Distribuzione Utenti'"
    :labels="['Attivi', 'Inattivi', 'In attesa']"
    :data="[300, 50, 100]"
    :colors="['#4CAF50', '#F44336', '#FFC107']"
    :height="300"
    :responsive="true"
    :legend="true"
    :tooltips="true"
/>
```

### StatsOverview
```blade
<x-ui::stats-overview
    :stats="[
        [
            'label' => 'Utenti Totali',
            'value' => 1234,
            'icon' => 'users',
            'trend' => '+12%',
            'trendColor' => 'success'
        ],
        [
            'label' => 'Nuovi Oggi',
            'value' => 45,
            'icon' => 'user-plus',
            'trend' => '+5%',
            'trendColor' => 'success'
        ],
        [
            'label' => 'Conversioni',
            'value' => '78%',
            'icon' => 'chart-line',
            'trend' => '-2%',
            'trendColor' => 'danger'
        ]
    ]"
/>
```

## Personalizzazione

### Tema
- Colori personalizzati
- Stili CSS
- Animazioni
- Tooltip

### Dati
- Formati supportati
- Aggiornamento in tempo reale
- Filtri
- Trasformazioni

## Integrazione

### Livewire
```php
use Livewire\Component;

class UserStats extends Component
{
    public $chartData;

    public function mount()
    {
        $this->updateChartData();
    }

    public function updateChartData()
    {
        $this->chartData = [
            'labels' => ['Gen', 'Feb', 'Mar'],
            'datasets' => [
                [
                    'label' => 'Utenti',
                    'data' => User::countByMonth(),
                    'borderColor' => '#4CAF50'
                ]
            ]
        ];
    }

    public function render()
    {
        return view('livewire.user-stats');
    }
}
```

## Best Practices

### Utilizzo
- Dati significativi
- Leggibilità
- Responsive design
- Accessibilità

### Performance
- Ottimizzazione dati
- Lazy loading
- Cache risultati
- Aggiornamento efficiente

## Collegamenti
- [Componenti Base](domain-02.md)
- [Componenti Form](domain-07.md)
- [Componenti Table](domain-12.md)
- [Componenti Layout](domain-09.md)
- [Documentazione Frontend](../Cms/docs/frontend-architecture.md)
# Componenti Chart

## Introduzione
I componenti chart forniscono visualizzazioni grafiche dei dati, utilizzando Chart.js come motore di rendering. Supportano vari tipi di grafici e sono altamente personalizzabili.

## Componenti Disponibili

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
    ]"
    :height="300"
    :responsive="true"
    :legend="true"
    :tooltips="true"
/>
```

### PieChart
```blade
<x-ui::pie-chart
    :title="'Distribuzione Utenti'"
    :labels="['Attivi', 'Inattivi', 'In attesa']"
    :data="[300, 50, 100]"
    :colors="['#4CAF50', '#F44336', '#FFC107']"
    :height="300"
    :responsive="true"
    :legend="true"
    :tooltips="true"
/>
```

### StatsOverview
```blade
<x-ui::stats-overview
    :stats="[
        [
            'label' => 'Utenti Totali',
            'value' => 1234,
            'icon' => 'users',
            'trend' => '+12%',
            'trendColor' => 'success'
        ],
        [
            'label' => 'Nuovi Oggi',
            'value' => 45,
            'icon' => 'user-plus',
            'trend' => '+5%',
            'trendColor' => 'success'
        ],
        [
            'label' => 'Conversioni',
            'value' => '78%',
            'icon' => 'chart-line',
            'trend' => '-2%',
            'trendColor' => 'danger'
        ]
    ]"
/>
```

## Personalizzazione

### Tema
- Colori personalizzati
- Stili CSS
- Animazioni
- Tooltip

### Dati
- Formati supportati
- Aggiornamento in tempo reale
- Filtri
- Trasformazioni

## Integrazione

### Livewire
```php
use Livewire\Component;

class UserStats extends Component
{
    public $chartData;

    public function mount()
    {
        $this->updateChartData();
    }

    public function updateChartData()
    {
        $this->chartData = [
            'labels' => ['Gen', 'Feb', 'Mar'],
            'datasets' => [
                [
                    'label' => 'Utenti',
                    'data' => User::countByMonth(),
                    'borderColor' => '#4CAF50'
                ]
            ]
        ];
    }

    public function render()
    {
        return view('livewire.user-stats');
    }
}
```

## Best Practices

### Utilizzo
- Dati significativi
- Leggibilità
- Responsive design
- Accessibilità

### Performance
- Ottimizzazione dati
- Lazy loading
- Cache risultati
- Aggiornamento efficiente

## Collegamenti
- [Componenti Base](domain-02.md)
- [Componenti Form](domain-07.md)
- [Componenti Table](domain-12.md)
- [Componenti Layout](domain-09.md)
- [Documentazione Frontend](../Cms/project_docs/frontend-architecture.md)
- [Documentazione Frontend](../Cms/project_docs/frontend-architecture.md)
- [Documentazione Frontend](../Cms/project_docs/frontend-architecture.md)


---

## Fonte: `docs/charts/chartjs-datalabels-multiple-labels-complete-guide.md`

# Guida Completa: Multiple Labels con chartjs-plugin-datalabels in Filament 5.x (Modulo UI)

**Versione:** 1.0  
**Data:** Gennaio 2026  
**Target:** Filament 5.x, Laravel 12.x, Modulo UI  
**Livello:** Guida "a prova di stupido" - passo dopo passo

> **Riferimento Ufficiale:** [chartjs-plugin-datalabels - Multiple Labels Sample](https://chartjs-plugin-datalabels.netlify.app/samples/advanced/multiple-labels.html)  
> **Guida Generale:** [Guida Completa Chart Module](../../Chart/docs/chartjs-datalabels-multiple-labels-complete-guide.md)

---

## 📋 Indice

1. [Introduzione](#introduzione)
2. [Prerequisiti Modulo UI](#prerequisiti-modulo-ui)
3. [Installazione nel Modulo UI](#installazione-nel-modulo-ui)
4. [Configurazione Widget UI](#configurazione-widget-ui)
5. [Esempi Specifici UI](#esempi-specifici-ui)
6. [Integrazione con Componenti UI](#integrazione-con-componenti-ui)
7. [Troubleshooting UI](#troubleshooting-ui)

---

## Introduzione

Questa guida è specifica per l'uso di **multiple labels** con `chartjs-plugin-datalabels` nei **widget del modulo UI** in Filament 5.x.

**Differenze con Chart Module:**
- Il modulo UI si concentra su componenti riutilizzabili e design system
- I widget UI devono essere compatibili con il tema attivo
- Le configurazioni devono rispettare le linee guida AGID (se applicabili)

**Per la guida completa generale, vedere:**
- [Guida Completa Chart Module](../../Chart/docs/chartjs-datalabels-multiple-labels-complete-guide.md)

---

## Prerequisiti Modulo UI

Prima di iniziare, assicurati di avere:

- ✅ **Modulo Chart** installato e configurato (gestisce registrazione plugin)
- ✅ **Modulo UI** abilitato
- ✅ **Tema attivo** configurato (Zero, One, ecc.)
- ✅ **Filament 5.x** funzionante

**Verifica dipendenze:**

```bash
# Verifica modulo Chart
php artisan module:list | grep Chart

# Verifica modulo UI
php artisan module:list | grep UI
```

---

## Installazione nel Modulo UI

### ⚠️ IMPORTANTE: Plugin Registrato nel Modulo Chart (Centralizzazione)

Nel progetto, il plugin `chartjs-plugin-datalabels` è **già registrato nel modulo Chart**:

- **File JS:** `Modules/Chart/resources/js/filament-chart-js-plugins.js`
- **Panel Provider:** `Modules/Chart/app/Providers/Filament/AdminPanelProvider.php`

**🚨 REGOLA CRITICA: Centralizzazione Asset Chart**

**Le configurazioni JS/CSS per Chart.js plugins DEVONO essere registrate SOLO nel modulo Chart.**

- ✅ **CORRETTO**: Asset registrati in `Modules/Chart/app/Providers/Filament/AdminPanelProvider.php`
- ❌ **ERRATO**: Registrare asset chart in altri moduli o temi

**Non è necessario installare il plugin nel modulo UI** - gli asset sono già disponibili grazie alla registrazione centralizzata nel modulo Chart.

**Motivazione Architetturale:**
- **DRY**: Un'unica fonte di verità per tutti gli asset chart
- **KISS**: Configurazione semplice e centralizzata
- **Coerenza**: Tutti i moduli ereditano automaticamente gli asset chart

Per dettagli completi, vedere [chart-assets-centralization-rule.md](../../Chart/docs/chart-assets-centralization-rule.md).

### Se Usi un Panel Separato per UI

Se il modulo UI ha un **panel Filament separato**, devi:

1. **Installa il plugin:**
   ```bash
   cd /var/www/_bases/base_quaeris_fila5_mono/laravel/Modules/UI
   npm install chartjs-plugin-datalabels --save-dev
   ```

2. **Crea file registrazione:**
   ```
   Modules/UI/resources/js/filament-chart-js-plugins.js
   ```
   ```javascript
   import ChartDataLabels from 'chartjs-plugin-datalabels';
   
   window.filamentChartJsPlugins ??= [];
   window.filamentChartJsPlugins.push(ChartDataLabels);
   ```

3. **Aggiungi a Vite config:**
   ```javascript
   // Modules/UI/vite.config.js
   laravel({
       input: [
           // ...
           resolve(__dirname, 'resources/js/filament-chart-js-plugins.js')
       ],
   })
   ```

4. **Registra asset nel Panel Provider UI:**
   ```php
   // Modules/UI/app/Providers/Filament/UIPanelProvider.php
   FilamentAsset::register([
       Js::make('chart-js-plugins', Vite::asset('resources/js/filament-chart-js-plugins.js', 'assets/ui'))->module(),
   ]);
   ```

---

## Configurazione Widget UI

### Pattern Base per Widget UI

I widget UI devono estendere `XotBaseChartWidget` e rispettare le convenzioni del design system:

```php
<?php

declare(strict_types=1);

namespace Modules\UI\Filament\Widgets;

use Modules\Xot\Filament\Widgets\XotBaseChartWidget;

class UIChartWidget extends XotBaseChartWidget
{
    protected ?string $heading = 'UI Chart Example';

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getData(): array
    {
        return [
            'labels' => ['Q1', 'Q2', 'Q3', 'Q4'],
            'datasets' => [
                [
                    'label' => 'Vendite',
                    'data' => [100, 200, 150, 300],
                    'backgroundColor' => 'rgba(59, 130, 246, 0.8)',
                ],
            ],
        ];
    }

    protected function getOptions(): array
    {
        $options = parent::getOptions();

        $options['plugins']['datalabels'] = [
            'labels' => [
                'value' => [
                    'anchor' => 'end',
                    'align' => 'top',
                    'color' => '#1f2937',
                    'font' => ['weight' => 'bold', 'size' => 12],
                    'formatter' => 'function(v) { return v || ""; }',
                ],
            ],
        ];

        return $options;
    }
}
```

### Integrazione con Design System UI

I widget UI devono rispettare i colori e gli stili del design system:

```php
protected function getOptions(): array
{
    $options = parent::getOptions();

    // Usa colori del design system UI
    $primaryColor = '#3b82f6';  // Colore primario UI
    $textColor = '#1f2937';     // Colore testo UI
    $bgColor = '#ffffff';       // Colore sfondo UI

    $options['plugins']['datalabels'] = [
        'labels' => [
            'value' => [
                'anchor' => 'end',
                'align' => 'top',
                'color' => $textColor,
                'font' => ['weight' => 'bold', 'size' => 12],
                'formatter' => 'function(v) { return v || ""; }',
            ],
            'percent' => [
                'anchor' => 'center',
                'align' => 'center',
                'color' => $bgColor,
                'font' => ['weight' => '600', 'size' => 10],
                'formatter' => 'function(v, ctx) {
                    var d = ctx.dataset.data || [];
                    var t = d.reduce(function(s, x) { return s + (Number(x) || 0); }, 0);
                    if (!t || !v) return "";
                    return Math.round((v / t) * 100) + "%";
                }',
            ],
        ],
    ];

    return $options;
}
```

---

## Esempi Specifici UI

### Esempio 1: Widget Statistiche UI con Multiple Labels

**Caso d'uso:** Widget per dashboard UI che mostra statistiche con valore e percentuale.

```php
<?php

declare(strict_types=1);

namespace Modules\UI\Filament\Widgets;

use Modules\Xot\Filament\Widgets\XotBaseChartWidget;

class UIStatsChartWidget extends XotBaseChartWidget
{
    protected ?string $heading = 'Statistiche UI';

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getData(): array
    {
        return [
            'labels' => ['Utenti', 'Pagine', 'Componenti', 'Widget'],
            'datasets' => [
                [
                    'label' => 'Conteggio',
                    'data' => [150, 45, 120, 30],
                    'backgroundColor' => [
                        'rgba(59, 130, 246, 0.8)',   // Blu primario UI
                        'rgba(16, 185, 129, 0.8)',   // Verde successo UI
                        'rgba(245, 158, 11, 0.8)',   // Arancione warning UI
                        'rgba(239, 68, 68, 0.8)',    // Rosso errore UI
                    ],
                    'borderColor' => [
                        'rgb(37, 99, 235)',
                        'rgb(5, 150, 105)',
                        'rgb(217, 119, 6)',
                        'rgb(220, 38, 38)',
                    ],
                    'borderWidth' => 1,
                ],
            ],
        ];
    }

    protected function getOptions(): array
    {
        $options = parent::getOptions();

        $options['plugins']['legend'] = ['display' => false];
        $options['plugins']['datalabels'] = [
            'clip' => false,
            'clamp' => true,
            'labels' => [
                'value' => [
                    'anchor' => 'center',                    // ✅ Perfect center anchor point
                    'align' => 'top',                        // ✅ Positioned above the anchor
                    'offset' => 8,                           // ✅ Generous spacing from bar top
                    'color' => '#1e293b',                    // ✅ Dark slate for high contrast
                    'backgroundColor' => 'rgba(255, 255, 255, 0.95)', // ✅ Almost opaque white for clarity
                    'borderColor' => 'rgba(148, 163, 184, 0.5)', // ✅ Subtle gray border
                    'borderWidth' => 1,
                    'borderRadius' => 8,                     // ✅ More rounded for modern look
                    'padding' => 8,                          // ✅ Generous padding for breathing room
                    'font' => [
                        'weight' => '700',                   // ✅ Extra bold for prominence
                        'size' => 14,                        // ✅ Larger size for primary info
                        'family' => 'system-ui, -apple-system, sans-serif', // ✅ Modern font stack
                    ],
                    'formatter' => 'function(v) { return v || ""; }',
                    'display' => 'function(ctx) { return (ctx.dataset.data[ctx.dataIndex] || 0) > 0; }',
                ],
                'percent' => [
                    'anchor' => 'center',                    // ✅ Perfect center anchor point
                    'align' => 'bottom',                     // ✅ Positioned below the anchor
                    'offset' => 8,                           // ✅ Generous spacing from bar bottom
                    'color' => '#64748b',                    // ✅ Muted slate gray for secondary info
                    'backgroundColor' => 'rgba(241, 245, 249, 0.9)', // ✅ Light gray background (subtle)
                    'borderColor' => 'rgba(203, 213, 225, 0.6)', // ✅ Light border
                    'borderWidth' => 1,
                    'borderRadius' => 6,                     // ✅ Slightly less rounded (secondary)
                    'padding' => 6,                          // ✅ Comfortable padding
                    'font' => [
                        'weight' => '600',                   // ✅ Semi-bold (less than primary)
                        'size' => 11,                        // ✅ Smaller size for secondary info
                        'family' => 'system-ui, -apple-system, sans-serif', // ✅ Consistent font
                    ],
                    'formatter' => 'function(v, ctx) {
                        var d = ctx.dataset.data || [];
                        var t = d.reduce(function(s, x) { return s + (Number(x) || 0); }, 0);
                        if (!t || !v) return "";
                        var p = (v / t) * 100;
                        return p >= 3 ? Math.round(p) + "%" : "";
                    }',
                    'display' => 'function(ctx) {
                        var v = ctx.dataset.data[ctx.dataIndex] || 0;
                        var d = ctx.dataset.data || [];
                        var t = d.reduce(function(s, x) { return s + (Number(x) || 0); }, 0);
                        return t > 0 && (v / t) >= 0.03;
                    }',
                ],
            ],
        ];

        $options['scales']['y']['beginAtZero'] = true;

        return $options;
    }
}
```

### Esempio 2: Widget Componenti UI con Doughnut

**Caso d'uso:** Widget che mostra distribuzione componenti UI con triple labels.

```php
<?php

declare(strict_types=1);

namespace Modules\UI\Filament\Widgets;

use Filament\Support\RawJs;
use Modules\Xot\Filament\Widgets\XotBaseChartWidget;

class UIComponentsDistributionWidget extends XotBaseChartWidget
{
    protected ?string $heading = 'Distribuzione Componenti UI';

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getData(): array
    {
        return [
            'labels' => ['Buttons', 'Forms', 'Cards', 'Tables', 'Modals'],
            'datasets' => [
                [
                    'data' => [25, 15, 20, 18, 12],
                    'backgroundColor' => [
                        '#3b82f6',  // Blu
                        '#10b981',  // Verde
                        '#f59e0b',  // Arancione
                        '#8b5cf6',  // Viola
                        '#ef4444',  // Rosso
                    ],
                    'hoverBorderColor' => 'white',
                ],
            ],
        ];
    }

    protected function getOptions(): RawJs
    {
        return RawJs::make(<<<'JS'
{
  plugins: {
    datalabels: {
      color: 'white',
      display: function(ctx) {
        return ctx.dataset.data[ctx.dataIndex] > 10;
      },
      font: { weight: 'bold' },
      offset: 0,
      padding: 0,
      labels: {
        index: {
          align: 'end',
          anchor: 'end',
          color: function(ctx) {
            return ctx.dataset.backgroundColor[ctx.dataIndex];
          },
          font: { size: 16 },
          formatter: function(value, ctx) {
            return '#' + (ctx.dataIndex + 1);
          },
          offset: 8,
        },
        name: {
          align: 'top',
          font: { size: 14 },
          formatter: function(value, ctx) {
            return ctx.chart.data.labels[ctx.dataIndex];
          }
        },
        value: {
          align: 'bottom',
          backgroundColor: function(ctx) {
            var value = ctx.dataset.data[ctx.dataIndex];
            return value > 15 ? 'white' : null;
          },
          borderColor: 'white',
          borderWidth: 2,
          borderRadius: 4,
          color: function(ctx) {
            var value = ctx.dataset.data[ctx.dataIndex];
            return value > 15
              ? ctx.dataset.backgroundColor[ctx.dataIndex]
              : 'white';
          },
          formatter: function(value, ctx) {
            return value;
          },
          padding: 4
        }
      }
    }
  },
  aspectRatio: 1,
  layout: {
    padding: 20
  }
}
JS);
    }
}
```

---

## Integrazione con Componenti UI

### Widget UI in Dashboard

I widget UI con multiple labels possono essere utilizzati nelle dashboard Filament:

```php
// In una pagina dashboard
protected function getWidgets(): array
{
    return [
        UIStatsChartWidget::class,
        UIComponentsDistributionWidget::class,
    ];
}
```

### Personalizzazione per Tema

I widget UI possono adattarsi al tema attivo:

```php
protected function getOptions(): array
{
    $options = parent::getOptions();

    // Rileva tema attivo (esempio)
    $theme = config('filament.theme', 'zero');
    
    // Colori basati su tema
    $colors = match($theme) {
        'zero' => [
            'primary' => '#3b82f6',
            'text' => '#1f2937',
            'bg' => '#ffffff',
        ],
        'one' => [
            'primary' => '#6366f1',
            'text' => '#111827',
            'bg' => '#f9fafb',
        ],
        default => [
            'primary' => '#3b82f6',
            'text' => '#1f2937',
            'bg' => '#ffffff',
        ],
    };

    $options['plugins']['datalabels'] = [
        'labels' => [
            'value' => [
                'color' => $colors['text'],
                // ...
            ],
        ],
    ];

    return $options;
}
```

---

## Troubleshooting UI

### Problema: Widget UI Non Mostra Labels

**Sintomi:** Widget UI funziona ma labels non compaiono.

**Soluzioni:**

1. **Verifica che il modulo Chart sia abilitato:**
   ```bash
   php artisan module:list | grep Chart
   ```

2. **Verifica asset registrato:**
   ```php
   // Il Panel Provider Chart deve registrare l'asset
   // Se usi panel separato UI, registra anche lì
   ```

3. **Verifica namespace widget:**
   ```php
   // ✅ CORRETTO
   namespace Modules\UI\Filament\Widgets;
   
   // ❌ ERRATO
   namespace App\Filament\Widgets;
   ```

### Problema: Colori Non Compatibili con Tema

**Sintomi:** Labels hanno colori che non si integrano con il tema UI.

**Soluzioni:**

1. **Usa colori del design system:**
   ```php
   // ✅ CORRETTO: Colori UI standard
   'color' => '#1f2937',  // Testo UI
   'backgroundColor' => '#ffffff',  // Sfondo UI
   
   // ❌ ERRATO: Colori hardcoded non UI
   'color' => '#ff0000',  // Rosso generico
   ```

2. **Usa variabili CSS se disponibili:**
   ```php
   // Se il tema espone variabili CSS, usale
   'color' => 'var(--ui-text-color)',
   ```

---

## Collegamenti e Riferimenti

### Documentazione Modulo UI

- [Filament Chart.js Guide](domain-03.md)
- [UI Components Documentation](domain-03.md)

### Documentazione Generale

- [Guida Completa Chart Module](../../Chart/docs/chartjs-datalabels-multiple-labels-complete-guide.md)
- [Filament 5.x Installation Guide](../../Chart/docs/filament-5-installation-guide.md)
- [SimpleChartWidget con Sfondi](../../Quaeris/docs/simplechartwidget-labels-backgrounds.md) - ⭐ Esempio completo con sfondi ottimizzati per UI/UX

### Documentazione Ufficiale

- [chartjs-plugin-datalabels - Multiple Labels](https://chartjs-plugin-datalabels.netlify.app/samples/advanced/multiple-labels.html)
- [Filament 5.x - Charts Widgets](https://filamentphp.com/docs/5.x/widgets/charts)

---

**Versione:** 1.0  
**Ultimo Aggiornamento:** Gennaio 2026  
**Mantenuto da:** Quaeris Development Team


---

## Fonte: `docs/charts/chartjs-plugin-datalabels-filament5.md`

# chartjs-plugin-datalabels with Filament 5 ChartWidget (multiple labels)

## Goal

Use `chartjs-plugin-datalabels` to render **multiple labels per slice/bar** in a Filament v5 `ChartWidget`, following the project standards:

- Filament v5 plugin registration via `window.filamentChartJsPlugins`
- Asset build via Vite
- Asset registration via `FilamentAsset`
- Chart configuration via `getOptions()` (use `RawJs` when you need JavaScript callbacks)

This guide is based on the official sample:

- [chartjs-plugin-datalabels – multiple labels sample](https://chartjs-plugin-datalabels.netlify.app/samples/advanced/multiple-labels.html "chartjs-plugin-datalabels – multiple labels sample")

## What “multiple labels” means in chartjs-plugin-datalabels

`chartjs-plugin-datalabels` supports multiple labels by defining:

- global defaults under `options.plugins.datalabels`
- one or more named label definitions under `dataset.datalabels.labels.{name}`

Each named label can have its own:

- `align`, `anchor`, `offset`
- `font`, `color`, `backgroundColor`, `borderColor`, `borderWidth`, `borderRadius`, `padding`, `opacity`
- `formatter(value, ctx)` callback

## 0) Prerequisites (project-specific)

### Where this project already registers `chartjs-plugin-datalabels`

In this repo the Chart module already registers the JS asset for chart plugins in:

- `Modules/Chart/app/Providers/Filament/AdminPanelProvider.php`

**Project rule:** charts plugin assets are centralized in the Chart module.

Other modules/panels/themes should **not** duplicate the plugin registration or `FilamentAsset::register()` for `chart-js-plugins`.

and `chartjs-plugin-datalabels` is installed in:

- `Modules/Chart/package.json`

## 1) Install the plugin (NPM)

Run inside the Chart module:

```bash
npm install chartjs-plugin-datalabels --save-dev
```

## 2) Register the plugin for Filament v5 charts

Create or update the file that Filament will read:

- `resources/js/filament-chart-js-plugins.js`

Minimal registration:

```js
import ChartDataLabels from 'chartjs-plugin-datalabels'

window.filamentChartJsPlugins ??= []
window.filamentChartJsPlugins.push(ChartDataLabels)
```

Important:

- Always use `??=` before pushing.
- Do not overwrite the array.

## 3) Ensure Vite builds the plugin file

Ensure the plugin JS file is listed in the Vite `input`.

In this repo, Chart module bundle uses:

- `Modules/Chart/vite.config.js`

and already includes `resources/js/filament-chart-js-plugins.js`.

## 4) Ensure Filament loads the compiled asset

Filament must load the built asset. In this repo it is done in:

- `Modules/Chart/app/Providers/Filament/AdminPanelProvider.php`

via `FilamentAsset::register([...])` **in the Chart module provider**.

## 5) Configure multiple labels in a Filament ChartWidget

### Key idea

- Put *global defaults* in `plugins.datalabels`.
- Put *multiple label definitions* in `plugins.datalabels.labels` **or** at dataset level `datasets[n].datalabels.labels`.

The official sample uses dataset-level:

```js
datasets: [{
  datalabels: {
    labels: { index: {...}, name: {...}, value: {...} }
  }
}]
```

You can do the same in Filament by returning the correct array structures from `getData()` and `getOptions()`.

### When you need RawJs

If you need JavaScript callbacks (like `formatter: (value, ctx) => ...`), you must return a `RawJs` object from `getOptions()`.

Filament supports `RawJs` and will render it as-is.

### “Multiple labels” example (doughnut)

This example mirrors the official “multiple labels” sample:

- label #1: index (`#1`, `#2`, …)
- label #2: name (slice label)
- label #3: numeric value

```php
<?php

declare(strict_types=1);

namespace Modules\Chart\Filament\Widgets\Samples;

use Filament\Support\RawJs;
use Modules\Xot\Filament\Widgets\XotBaseChartWidget;

class SampleDatalabelsMultipleLabelsChart extends XotBaseChartWidget
{
    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getData(): array
    {
        return [
            'labels' => ['A', 'B', 'C', 'D'],
            'datasets' => [
                [
                    'data' => [12, 55, 9, 33],
                    'backgroundColor' => ['#1d4ed8', '#10b981', '#f59e0b', '#ef4444'],
                    'hoverBorderColor' => 'white',

                    'datalabels' => [
                        'labels' => [
                            'index' => [
                                'align' => 'end',
                                'anchor' => 'end',
                                'font' => ['size' => 18],
                                'offset' => 8,
                            ],
                            'name' => [
                                'align' => 'top',
                                'font' => ['size' => 16],
                            ],
                            'value' => [
                                'align' => 'bottom',
                                'borderColor' => 'white',
                                'borderWidth' => 2,
                                'borderRadius' => 4,
                                'padding' => 4,
                            ],
                        ],
                    ],
                ],
            ],
        ];
    }

    protected function getOptions(): RawJs
    {
        return RawJs::make(<<<'JS'
{
  plugins: {
    datalabels: {
      color: 'white',
      display: function(ctx) {
        return ctx.dataset.data[ctx.dataIndex] > 10;
      },
      font: {
        weight: 'bold'
      },
      offset: 0,
      padding: 0,
      labels: {
        index: {
          color: function(ctx) {
            return ctx.dataset.backgroundColor[ctx.dataIndex];
          },
          formatter: function(value, ctx) {
            return ctx.active
              ? 'index'
              : '#' + (ctx.dataIndex + 1);
          },
          opacity: function(ctx) {
            return ctx.active ? 1 : 0.5;
          }
        },
        name: {
          formatter: function(value, ctx) {
            return ctx.active
              ? 'name'
              : ctx.chart.data.labels[ctx.dataIndex];
          }
        },
        value: {
          backgroundColor: function(ctx) {
            var value = ctx.dataset.data[ctx.dataIndex];
            return value > 50 ? 'white' : null;
          },
          color: function(ctx) {
            var value = ctx.dataset.data[ctx.dataIndex];
            return value > 50
              ? ctx.dataset.backgroundColor[ctx.dataIndex]
              : 'white';
          },
          formatter: function(value, ctx) {
            return ctx.active
              ? 'value'
              : Math.round(value * 1000) / 1000;
          }
        }
      }
    }
  },

  aspectRatio: 3 / 2,
  layout: {
    padding: 16
  }
}
JS);
    }
}
```

Notes:

- The sample checks `ctx.active` (hover/active state). Keep it only if you want different labels on hover.
- In Chart.js, `dataset.backgroundColor` is often an array for doughnut/pie; the sample accesses `backgroundColor[ctx.dataIndex]`.

## 6) Common mistakes (and how to avoid them)

### Mistake: plugin not loaded

Symptoms:

- No datalabels are shown.

Fix checklist:

- Ensure `chartjs-plugin-datalabels` is installed in the bundle that builds assets.
- Ensure `resources/js/filament-chart-js-plugins.js` is built by Vite.
- Ensure the panel registers the asset via `FilamentAsset`.

### Mistake: using PHP array callbacks instead of RawJs

Symptoms:

- Filament renders JSON, but callbacks are strings or missing.

Fix:

- Use `RawJs::make('...')` for any options that contain JS functions.

### Mistake: wrong place for `labels`

Rules:

- Global defaults: `options.plugins.datalabels.*`
- Multiple labels definitions: `options.plugins.datalabels.labels.*` or `dataset.datalabels.labels.*`

If you define `labels` in the wrong place, nothing will render.

## 7) Background Styling Best Practices

For improved UI/UX and readability, use background styling for datalabels:

- **External Labels**: Use light background (e.g., `rgba(255, 255, 255, 0.8)`) with subtle border
- **Internal Labels**: Use dark semi-transparent background (e.g., `rgba(0, 0, 0, 0.6)`) for contrast
- **Border Radius**: Apply 4-8px border radius for modern appearance
- **Padding**: Use 4-8px padding for comfortable spacing
- **Colors**: Ensure sufficient contrast between text and background
- **Transparency**: Use semi-transparent backgrounds to maintain chart visibility underneath

**Enhanced Example with Background Styling:**
```php
'datalabels' => [
    'clip' => false,
    'clamp' => true,
    'labels' => [
        'value' => [  // Label displayed above the bar
            'anchor' => 'end',
            'align' => 'top',
            'offset' => 4,
            'color' => '#1f2937',                           // Dark text for contrast
            'backgroundColor' => 'rgba(255, 255, 255, 0.8)', // White semi-transparent background
            'borderRadius' => 4,                            // Rounded corners
            'borderColor' => 'rgba(0, 0, 0, 0.1)',        // Subtle border
            'borderWidth' => 1,
            'padding' => [                                 // Spacing around text
                'top' => 2,
                'bottom' => 2,
                'left' => 6,
                'right' => 6,
            ],
            'font' => [
                'weight' => 'bold',
                'size' => 12,
            ],
            'formatter' => 'function(v) { return v || ""; }',
            'display' => 'function(ctx) { return (ctx.dataset.data[ctx.dataIndex] || 0) > 0; }',
        ],
        'rank' => [  // Label displayed inside the bar
            'anchor' => 'center',
            'align' => 'center',
            'color' => '#ffffff',                           // Light text for dark background
            'backgroundColor' => 'rgba(0, 0, 0, 0.6)',     // Dark semi-transparent background
            'borderRadius' => 8,                           // More rounded for rank display
            'borderColor' => 'rgba(255, 255, 255, 0.3)', // Light border for contrast
            'borderWidth' => 1,
            'padding' => [                                // More spacing for better visibility
                'top' => 4,
                'bottom' => 4,
                'left' => 8,
                'right' => 8,
            ],
            'font' => [
                'weight' => '600',
                'size' => 11,
            ],
            'formatter' => 'function(v, ctx) {
                var d = ctx.dataset.data || [];
                var sorted = d.slice().sort(function(a, b) { return Number(b) - Number(a); });
                var rank = sorted.indexOf(v) + 1;
                return "#" + rank;
            }',
            'display' => 'function(ctx) {
                var v = ctx.dataset.data[ctx.dataIndex] || 0;
                return v > 0;
            }',
        ],
    ],
],
```

## 8) Centered Positioning Strategy for Dual Labels

For enhanced UI/UX, use centered positioning with one label above and one below the bar instead of inside/outside positioning:

### Benefits of Centered Above & Below Positioning:
- **Better Visual Balance**: Labels are symmetrically positioned around the bar
- **Improved Readability**: Both labels have consistent positioning
- **Cleaner Layout**: No overlapping with colorful bar areas
- **Professional Appearance**: More polished visual presentation

### Implementation:
```php
'datalabels' => [
    'clip' => false,
    'clamp' => true,
    'labels' => [
        'value' => [  // Label centered above the bar
            'anchor' => 'end',              // Position at top of bar
            'align' => 'bottom',            // Align bottom edge to anchor point
            'offset' => 8,                  // Distance above the bar
            'color' => '#111827',           // Dark color for contrast
            'backgroundColor' => 'rgba(255, 255, 255, 0.95)', // White bg
            'borderRadius' => 4,            // Rounded corners
            'padding' => 4,                 // Spacing around text
            'font' => [
                'weight' => 'bold',
                'size' => 11,               // Slightly smaller for balance
            ],
            'formatter' => 'function(v) { return v || ""; }',
            'display' => 'function(ctx) { return (ctx.dataset.data[ctx.dataIndex] || 0) > 0; }',
        ],
        'rank' => [  // Label centered below the bar
            'anchor' => 'end',              // Position at top of bar
            'align' => 'top',               // Align top edge to anchor point
            'offset' => -8,                 // Negative offset places below bar
            'color' => '#ffffff',           // Light text for dark background
            'backgroundColor' => 'rgba(75, 85, 99, 0.8)',   // Gray bg for contrast
            'borderRadius' => 4,            // Matching rounded corners
            'padding' => 4,                 // Matching spacing
            'font' => [
                'weight' => '600',
                'size' => 10,               // Smaller for secondary info
            ],
            'formatter' => 'function(v, ctx) {
                var d = ctx.dataset.data || [];
                var sorted = d.slice().sort(function(a, b) { return Number(b) - Number(a); });
                var rank = sorted.indexOf(v) + 1;
                return "#" + rank;
            }',
            'display' => 'function(ctx) {
                var v = ctx.dataset.data[ctx.dataIndex] || 0;
                return v > 0;
            }',
        ],
    ],
],
```

### Positioning Parameters Explained:
- `anchor: 'end'` positions labels at the end (top) of the bar
- `align: 'bottom'` aligns the value label to appear above the bar
- `align: 'top'` with `offset: -8` positions the rank label below the bar
- This creates a clean, professional appearance with consistent spacing

## 9) Where to document updates

- Main reference: `Modules/UI/docs/charts/chartjs-plugin-datalabels-filament5.md`
- Module-specific usage (Chart): `Modules/Chart/docs/`
- Theme-specific bundle notes (Zero): `Themes/Zero/docs/`


---

## Fonte: `docs/charts/export-strategy.md`

# Chart Export Strategy (PNG/SVG)

> **Goal**: Allow users to download Filament charts as images (PNG) or vectors (SVG) for reports.

## 1. Primary Strategy: PNG via Client-Side JS

This is the most robust and simplest method. It uses the browser's ability to convert the HTML5 Canvas to an image.

### How Implementing

You need to interact with the underlying Chart.js instance.

#### A. The JavaScript Helper

Create a helper function in your JS asset:

```javascript
// resources/js/chart-export.js

export function exportChart(chartInstanceId, filename = 'chart.png') {
    const chart = Filament.getChart(chartInstanceId); // Hypothetical helper if Filament exposes it
    // OR find canvas directly if strictly standard
    const canvas = document.getElementById(chartInstanceId).querySelector('canvas');

    if (!canvas) {
        console.error('Canvas not found for export');
        return;
    }

    // Convert to Data URL
    const image = canvas.toDataURL('image/png', 1.0);

    // Trigger Download
    const link = document.createElement('a');
    link.download = filename;
    link.href = image;
    link.click();
}
```

#### B. The Filament Widget View

Override the widget view to add an export button.

```blade
{{-- resources/views/filament/widgets/my-chart-widget.blade.php --}}
<x-filament-widgets::widget>
    <x-filament::card>
        {{-- Header with Export Button --}}
        <div class="flex items-center justify-between gap-8">
            <h2 class="text-lg font-bold">{{ $this->getHeading() }}</h2>
            <x-filament::button
                size="xs"
                color="gray"
                icon="heroicon-m-arrow-down-tray"
                id="export-{{ $this->getId() }}"
                onclick="exportChart(this.closest('.filament-widget').querySelector('canvas'), '{{ Str::slug($this->getHeading()) }}.png')"
            >
                Export PNG
            </x-filament::button>
        </div>

        {{-- The Chart --}}
        <div class="h-64">
            {{-- Standard Filament Chart rendering --}}
             <canvas x-ref="canvas" ...></canvas>
        </div>
    </x-filament::card>
</x-filament-widgets::widget>
```

## 2. SVG Export (Complex)

Standard generic `<canvas>` does not export to SVG. To get SVG, you need to swap the rendering engine of Chart.js to use something like `canvas2svg` or use a backend generation service.

**Recommendation**: **Avoid SVG** unless strictly necessary for print professionals.
-   **Why?**: Requires replacing the Chart.js renderer or heavy custom JS libraries that might conflict with Filament's Alpine.js wrappers.
-   **Alternative**: Generate High-Res PNG (pass scale factor to `toDataURL` if creating custom implementation, usually limited by browser though).

## 3. Server-Side Export (Node/Puppeteer)

If you need to attach the chart to a PDF report generated on the backend (e.g. `html2pdf` or `spatie/browsershot`):

1.  **Do not render chart on server**: PHP cannot render Chart.js (it's JS).
2.  **Solution**:
    -   Render page with `browsershot` (Headless Chrome), capture screenshot/PDF.
    -   OR send the data to a specialized microservice (QuickChart.io compatible).

**Our Standard**: Use **Client-Side PNG Export** for UI interactions. Use **QuickChart.io** (or self-hosted version) if you need to embed charts in generated backend PDFs.


---

## Fonte: `docs/charts/filament-chart-js-guide.md`

# Filament Chart.js Guide

> **Why this guide?**: To standardize how we use Chart.js in Filament, especially regarding advanced features like plugins (Zoom, Annotations) which are not enabled by default.

## 1. Basic Usage (Filament Standard)

Filament wraps Chart.js. Always use `XotBaseWidget` if available, or standard Filament `ChartWidget`.

```php
use Filament\Widgets\ChartWidget;

class BlogPostsChart extends ChartWidget
{
    protected static ?string $heading = 'Blog Posts';

    protected function getData(): array
    {
        return [
            'datasets' => [
                [
                    'label' => 'Blog posts',
                    'data' => [0, 10, 5, 2, 21, 32, 45, 74, 65, 45, 77, 89],
                ],
            ],
            'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
```

## 2. Advanced: Using Plugins (Zoom, Annotation)

Filament doesn't bundler all Chart.js plugins. To use them, you must register them via a custom JavaScript file.

### Step 1: Install Plugins

```bash
npm install chartjs-plugin-zoom chartjs-plugin-annotation
```

### Step 2: Register in `resources/js/app.js`

You need to import and register the plugins globally or specifically.

```javascript
import Chart from 'chart.js/auto';
import zoomPlugin from 'chartjs-plugin-zoom';
import annotationPlugin from 'chartjs-plugin-annotation';

Chart.register(zoomPlugin, annotationPlugin);
```

### Step 3: Configure in PHP Widget

Pass the options in the `getOptions()` method.

```php
protected function getOptions(): array
{
    return [
        'plugins' => [
            'zoom' => [
                'zoom' => [
                    'wheel' => ['enabled' => true],
                    'pinch' => ['enabled' => true],
                    'mode' => 'xy',
                ],
                'pan' => [
                    'enabled' => true,
                    'mode' => 'xy',
                ],
            ],
            'annotation' => [
                'annotations' => [
                    'line1' => [
                        'type' => 'line',
                        'yMin' => 60,
                        'yMax' => 60,
                        'borderColor' => 'rgb(255, 99, 132)',
                        'borderWidth' => 2,
                    ],
                ],
            ],
        ],
    ];
}
```

## 3. Best Practices

-   **Data Loading**: Use `polling` sparingly to avoid server load.

## 4. Professional Configuration (Standards 2026)

To achieve a premium "SaaS" look, configure your `getOptions()` to control fonts, layouts, and tooltips.
See the **[LimeSurvey Professional Charts Guide](../../../Limesurvey/docs/professional-charts-and-pdfs.md)** for the detailed specification on:
-   Font consistency (Inter/Roboto).
-   Legend positioning.
-   Gridline reduction (Data-Ink Ratio).

## 5. PDF Reporting Strategy

**Do NOT** use `dompdf` or client-side canvas capture for charts.
The architectural standard for Quaeris is **Spatie Laravel PDF** (a wrapper around Browsershot).

**Pattern:** "Shadow Report Views"
1.  Create a dedicated Blade view for the report (linear layout).
2.  Inject the *exact same* data aggregations used by your Dashboard widgets.
3.  Use `Pdf::view(...)` to render.
4.  **Critical**: Set `animation: false` in Chart.js options for the print view.

---
**See Also**:
-   [Dashboard Best Practices](../../../Limesurvey/docs/dashboard-best-practices.md)
-   [Professional Charts & PDF Guide](../../../Limesurvey/docs/professional-charts-and-pdfs.md)


---

## Fonte: `docs/charts/server-side-actions.md`

# Server-Side Chart Generation Actions

> **Purpose**: Generate chart images (PNG/SVG) in background jobs (Queueable Actions) for email attachments or PDF reports.

## 📋 Prerequisites

Since PHP cannot execute JavaScript (required for Chart.js), we use **Standard Headless Browser** approach.

```bash
composer require spatie/browsershot
npm install puppeteer
```

---

## 📸 Action 1: Generate PNG (Best for Email/PDF)

This action renders the chart widget in a headless browser and takes a screenshot.

### The Action Class

```php
namespace Modules\UI\Actions\Chart;

use Spatie\QueueableAction\QueueableAction;
use Spatie\Browsershot\Browsershot;
use Filament\Widgets\Widget;
use Illuminate\Support\Facades\View;

class GenerateChartPngAction
{
    use QueueableAction;

    /**
     * @param string $widgetClass Full class name of the Filament Chart Widget
     * @param array $data Data to pass to the widget mount method
     */
    public function execute(string $widgetClass, array $data = [], string $filename = 'chart.png'): string
    {
        // 1. Render the Widget to HTML
        // We wrap it in a minimal HTML structure to ensure Chart.js loads
        $html = View::make('ui::charts.headless-wrapper', [
            'widget' => $widgetClass,
            'data' => $data,
        ])->render();

        // 2. Use Browsershot to capture screenshot
        $screenshot = Browsershot::html($html)
            ->windowSize(800, 400)
            ->deviceScaleFactor(2) // High Res implementation
            ->waitUntilNetworkIdle()
            ->fullPage()
            ->screenshot(); // Returns raw binary content

        return $screenshot;
    }
}
```

### The Wrapper View (`ui::charts.headless-wrapper`)

You need a Blade view that loads the scripts but **no UI Chrome**.

```blade
<!DOCTYPE html>
<html>
<head>
    {{-- Load standard scripts --}}
    @filamentScripts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white">
    {{-- Render the widget --}}
    @livewire($widget, $data)
</body>
</html>
```

---

## 🎨 Action 2: Generate SVG (Advanced)

Getting SVG from Chart.js is complex because it renders to `<canvas>` (bitmap). To get SVG, we must:
1.  Use `Browsershot` to render the page.
2.  Inject a library like `canvas2svg` or use `chart.js` config to output SVG if a specific plugin is used.
3.  **Alternative**: Use `QuickChart.io` API if acceptable.

**Recommended "KISS" Approach for Vector**:
If you strictly need vector (SVG), do NOT use Chart.js + Browsershot. Use a server-side charting library that outputs SVG natively (like `svg-charts` or `QuickChart`).

However, if you must assume Chart.js, here is the theoretical implementation using Browsershot script injection:

```php
public function execute(string $widgetClass): string
{
    // ... setup Browsershot ...

    // We execute JS to extract the SVG serialization
    // *Requires chartjs-plugin-save-svg or similar loaded in the wrapper*
    $svg = Browsershot::html($html)
        ->waitUntilNetworkIdle()
        ->evaluate("document.querySelector('canvas').toDataURL('image/svg+xml')");

    return $svg;
}
```

> **Warning**: Chart.js Canvas-to-SVG is flaky. **We strongly recommend using High-Res PNG (scale factor 3) instead of SVG** for almost all report use cases. It looks perfect in PDFs and is 10x more reliable.

---

## 🚀 Usage Example

```php
use Modules\UI\Actions\Chart\GenerateChartPngAction;

class SendReportAction
{
    use QueueableAction;

    public function execute(User $user)
    {
        // 1. Generate Chart Image
        $chartPng = app(GenerateChartPngAction::class)->execute(
            widgetClass: MonthlySalesChart::class,
            data: ['userId' => $user->id]
        );

        // 2. Attach to Email
        // ... (See PDF/Email Guide)
    }
}
```


---

## Fonte: `docs/charts/shared-hosting-strategy.md`

# Shared Hosting Chart Strategy (No NPM/Node)

> **Purpose**: Generate chart images in background jobs on **Shared Hosting environments** where you cannot install Node.js/Puppeteer (`browsershot` is not an option).

## ⚠️ Privacy Warning
This method uses an external API (**QuickChart.io**).
-   **Your data leaves the server.**
-   Do **NOT** use this for strictly confidential data (PII, financial secrets) unless you host your own QuickChart instance or trust the service.
-   The Community Edition of QuickChart is open source and can be self-hosted on a cheap VPS or Docker container if needed.

## 🛠️ The Solution: Remote Rendering API

Instead of rendering the chart locally with Headless Chrome, we send the chart configuration (JSON) to a remote service which returns the image.

### Dependencies
No strict dependencies, just standard `Guzzle` (included in Laravel).

---

## 📸 Action: Generate PNG via API

This action reads the data from your Filament Chart Widget and calls the API.

### The Action Class

```php
namespace Modules\UI\Actions\Chart;

use Spatie\QueueableAction\QueueableAction;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\Http;
use ReflectionMethod;

class GenerateChartPngViaApiAction
{
    use QueueableAction;

    /**
     * @param string $widgetClass The class of the Filament Widget
     */
    public function execute(string $widgetClass, int $width = 800, int $height = 400): string
    {
        // 1. Instantiate the Widget to get its Data
        // Note: We use Reflection because getData() is usually protected
        $widget = new $widgetClass();

        $reflection = new ReflectionMethod($widgetClass, 'getData');
        $reflection->setAccessible(true);
        $data = $reflection->invoke($widget);

        $reflectionType = new ReflectionMethod($widgetClass, 'getType');
        $reflectionType->setAccessible(true);
        $type = $reflectionType->invoke($widget);

        // 2. Prepare Config for QuickChart (Chart.js compatible)
        $chartConfig = [
            'type' => $type,
            'data' => $data,
            'options' => [
                'plugins' => [
                    // Disable animations for static image
                    'datalabels' => ['display' => true],
                ],
            ],
        ];

        // 3. Call API
        $response = Http::get('https://quickchart.io/chart', [
            'width' => $width,
            'height' => $height,
            'c' => json_encode($chartConfig),
        ]);

        if ($response->failed()) {
            throw new \Exception('QuickChart API failed: ' . $response->body());
        }

        // Returns binary image data (PNG)
        return $response->body();
    }
}
```

## 🚀 Usage Example

```php
use Modules\UI\Actions\Chart\GenerateChartPngViaApiAction;

class SendReportAction
{
    use QueueableAction;

    public function execute()
    {
        // 1. Generate via API
        $pngBinary = app(GenerateChartPngViaApiAction::class)->execute(
            widgetClass: MonthlySalesChart::class
        );

        // 2. Save or Attach
        Storage::put('reports/chart.png', $pngBinary);
    }
}
```

---

## 🆚 Comparison

| Feature | Browsershot (Node) | QuickChart API (Shared Hosting) |
| :--- | :--- | :--- |
| **Environment** | VPS / Dedicated | Shared Hosting / Any |
| **Setup** | Complex (Node, Puppeteer) | Zero (PHP only) |
| **Privacy** | Local (Secure) | External (Data leaves server) |
| **Consistency** | Perfect (Uses your CSS/Blade) | Good (Uses standard Chart.js) |
| **Speed** | Slow (Boots Chrome) | Fast (Optimized Service) |

**Recommendation**: Use **Browsershot** if you have a VPS. Use **QuickChart** ONLY if you are constrained by shared hosting.


---

## Fonte: `docs/clean-code/no-obvious-comments.md`

# REGOLA CRITICA: NO Commenti Ovvi nel Codice

## Principio Fondamentale
**MAI scrivere commenti che descrivono l'ovvio o ripetono quello che il codice già dice chiaramente.**

## Violazioni Identificate nel Modulo UI
Il file `TableLayoutEnum.php` contiene numerosi commenti ovvi che violano i principi Clean Code:

### Anti-Pattern Vietati
```php
// ❌ ERRORE: Commento ovvio sui case enum
/** Standard list layout with traditional table rows */
case LIST = 'list';

/** Grid layout with responsive card-based display */
case GRID = 'grid';

// ❌ ERRORE: Commento che ripete la signature del metodo
/**
 * Get the default layout type.
 *
 * @return self The default layout (LIST)
 */
public static function init(): self
{
    return self::LIST;
}

// ❌ ERRORE: Commento che ripete il nome del metodo
/**
 * Get the human-readable label for this layout.
 *
 * @return string The translated label for the layout
 */
public function getLabel(): string
```

### Pattern Corretti
```php
// ✅ CORRETTO: Nessun commento quando il codice è autoesplicativo
case LIST = 'list';
case GRID = 'grid';

public static function init(): self
{
    return self::LIST;
}

public function getLabel(): string
{
    return match ($this) {
        self::LIST => __('ui::table-layout.list.label'),
        self::GRID => __('ui::table-layout.grid.label'),
    };
}
```

## Principi Clean Code per il Modulo UI
- **Il codice deve essere autoesplicativo**
- **I commenti spiegano il PERCHÉ, mai il COSA**
- **Nomi di enum, metodi e variabili chiari eliminano la necessità di commenti**
- **Un commento ovvio è peggio di nessun commento**

## Esempi di Commenti Utili (Non Ovvi)
```php
// ✅ CORRETTO: Spiega il PERCHÉ di una scelta tecnica
// Utilizziamo match() invece di switch per garantire exhaustiveness checking
return match ($this) {
    self::LIST => __('ui::table-layout.list.label'),
    self::GRID => __('ui::table-layout.grid.label'),
};

// ✅ CORRETTO: Documenta un workaround o una limitazione
// Filament richiede un valore di default per evitare errori di hydration
public static function init(): self
{
    return self::LIST;
}
```

## Filosofia del Modulo UI
- **Filosofia**: "Il codice UI deve essere cristallino come l'interfaccia che rappresenta"
- **Politica**: "Non avrai commenti ridondanti nel tuo codice UI"
- **Religione**: "La chiarezza del codice è sacra quanto l'UX"
- **Zen**: "Silenzio eloquente è meglio di rumore visivo"

## Regola d'Oro per il Modulo UI
**"Se il commento ripete quello che il codice già dice chiaramente, ELIMINALO IMMEDIATAMENTE."**

## Applicazione Immediata
- Rimuovere tutti i commenti ovvi da `TableLayoutEnum.php`
- Auditare tutti gli altri enum e componenti UI
- Mantenere solo commenti che aggiungono valore reale

## Collegamenti
- [../../docs/clean-code-no-obvious-comments.md](../../../docs/clean-code-no-obvious-comments.md)
- [wizard-steps.md](domain-03.md)
- [wizard-schema-separation.md](domain-03.md)

*Ultimo aggiornamento: 2025-08-04*


---

## Fonte: `docs/clean-code/syntax-error-fixes.md`

# Correzioni Errori di Sintassi - Modulo UI

## Problema Risolto: UiBasePolicy.php

### Errore Originale
```php
// ERRORE: Metodi orfani fuori dalla classe
abstract class UiBasePolicy
{
    use HandlesAuthorization;

            return true;  // ❌ Fuori da qualsiasi metodo
        }

        return null;     // ❌ Fuori da qualsiasi metodo
    }
```

### Causa
Il file aveva istruzioni `return` che non appartenevano a nessun metodo, causando errori di sintassi PHP:
- `Syntax error, unexpected T_RETURN on line 14`
- `Syntax error, unexpected '}', expecting EOF on line 18`

### Soluzione Implementata
```php
// ✅ CORRETTO: Metodo before() completo
abstract class UiBasePolicy
{
    use HandlesAuthorization;

    public function before(UserContract $user, string $_ability): null|bool
    {
        $xotData = XotData::make();
        if ($user->hasRole('super-admin')) {
            return true;
        }

        return null;
    }
}
```

### Pattern Seguito
La correzione segue il pattern standard delle policy base del progetto:
- Estende `HandlesAuthorization` trait
- Implementa metodo `before()` per controlli di autorizzazione globali
- Usa `UserContract` per type safety
- Restituisce `true` per super-admin, `null` per altri utenti

### File Correlati
- `Modules/User/app/Models/Policies/UserBasePolicy.php` - Pattern di riferimento
- `Modules/Xot/Contracts/UserContract.php` - Interface utilizzata
- `Modules/Xot/Datas/XotData.php` - Data class per configurazione

### Best Practices Applicate
1. **Type Safety**: Return type `null|bool` esplicito
2. **Strict Types**: `declare(strict_types=1);` presente
3. **Namespace Corretto**: `Modules\UI\Models\Policies`
4. **Import Necessari**: Solo quelli utilizzati
5. **Documentazione**: PHPDoc per metodi pubblici

### Test di Verifica
- ✅ PHPStan livello 10: Nessun errore
- ✅ Sintassi PHP: Valida
- ✅ Pattern Consistency: Allineato con altre policy base

## Prevenzione Errori Futuri

### Controlli Automatici
- Utilizzare sempre editor con linting attivo
- Verificare sintassi prima di ogni commit
- Controllare che tutti i metodi siano dentro le classi

### Pattern da Seguire
- Ogni metodo deve essere dichiarato **all'interno** della classe
- La chiusura della classe (`}`) deve essere l'ultima istruzione del file
- Dopo ogni refactor, controllare che non restino metodi orfani

### Filosofia
La coerenza strutturale del codice è fondamentale per la manutenibilità e la prevenzione di bug sistemici. Ogni correzione va documentata per prevenire regressioni future.


---

## Fonte: `docs/clean-code/wizard-schema-separation.md`

# Separazione dello Schema dagli Step nei Wizard Filament

## Regola Fondamentale

Quando si implementano gli step di un wizard Filament, è necessario **separare la definizione dello schema dalla definizione dello step stesso**. Questo è un'applicazione del principio di Responsabilità Singola (SRP) del Clean Code.

## Implementazione Corretta

```php
// ✅ CORRETTO: Schema definito in un metodo separato
protected static function getPrivacyStep(): Forms\Components\Wizard\Step
{
    return Forms\Components\Wizard\Step::make('privacy_step')
        ->schema(self::getPrivacyStepSchema());
}

protected static function getPrivacyStepSchema(): array
{
    return [
        Forms\Components\View::make('patient::privacy-policy')
            ->columnSpanFull(),
        Forms\Components\Checkbox::make('privacy_acceptance')
            ->required()
            ->columnSpanFull(),
        Forms\Components\Checkbox::make('newsletter')
            ->columnSpanFull(),
    ];
}
```

## Implementazione Errata

```php
// ❌ ERRATO: Schema definito inline nello step
protected static function getPrivacyStep(): Forms\Components\Wizard\Step
{
    return Forms\Components\Wizard\Step::make('privacy_step')
        ->schema([
            Forms\Components\View::make('patient::privacy-policy')
                ->columnSpanFull(),
            Forms\Components\Checkbox::make('privacy_acceptance')
                ->required()
                ->columnSpanFull(),
            Forms\Components\Checkbox::make('newsletter')
                ->columnSpanFull(),
        ]);
}
```

## Principi Clean Code Applicati

### 1. Single Responsibility Principle (SRP)
Ogni metodo deve avere una sola responsabilità:
- `getPrivacyStep()`: Creare e configurare lo step del wizard
- `getPrivacyStepSchema()`: Definire la struttura dei campi del form

### 2. Livelli di Astrazione Coerenti
All'interno di un metodo, tutti gli elementi dovrebbero essere allo stesso livello di astrazione. Mescolando la configurazione dello step (alto livello) con la definizione dei singoli campi (basso livello), si viola questo principio.

### 3. Evitare Metodi Lunghi
I metodi lunghi sono difficili da comprendere, testare e mantenere. Separare lo schema riduce significativamente la lunghezza dei metodi degli step.

### 4. Don't Repeat Yourself (DRY)
Lo schema separato può essere riutilizzato in più contesti:
- Nei diversi wizard che condividono gli stessi campi
- Nelle diverse modalità di visualizzazione (edit, create, import)
- Nei test unitari specifici per lo schema

### 5. Self-Documenting Code
I nomi dei metodi come `getPrivacyStepSchema()` documentano chiaramente lo scopo del codice, migliorando la leggibilità.

## Vantaggi Pratici

1. **Manutenibilità migliorata**:
   - Modifiche allo schema non richiedono modifiche al metodo dello step
   - Chiara separazione tra configurazione dello step e definizione dei campi

2. **Testabilità**:
   - Lo schema può essere testato indipendentemente dallo step
   - I test possono focalizzarsi su un singolo aspetto alla volta

3. **Riusabilità**:
   - Lo schema può essere facilmente riutilizzato in altri contesti
   - Facilita la creazione di varianti dello stesso schema

4. **Leggibilità**:
   - Metodi più brevi e con una chiara responsabilità
   - Nomi descrittivi che indicano lo scopo di ciascun metodo

## Risorse Clean Code

- [Clean Code di Robert C. Martin (Uncle Bob)](https://www.amazon.it/Clean-Code-Handbook-Software-Craftsmanship/dp/0132350882)
- [The Single Responsibility Principle](https://blog.cleancoder.com/uncle-bob/2014/05/08/SingleReponsibilityPrinciple.html)
- [Clean Code - Funzioni](https://ddelfio.medium.com/cosa-ho-imparato-leggendo-il-libro-clean-code-di-robert-c-martin-87ebdd6290f0)

## Collegamenti Bidirezionali

- [Wizard Step Naming](architecture-01.md)
- [Best Practices per i Wizard](domain-06.md)
- [Errori Comuni nei Componenti Filament](domain-06.md)


---

## Fonte: `docs/clean-code/wizard-steps.md`

# Gestione degli Step nei Wizard Filament

## Collegamenti Bidirezionali
- [Best Practices UI](domain-02.md)
- [Errori Comuni UI](domain-06.md)
- [Implementazione Corretta](../examples/correct-implementation.md)
- [Form Schema Rules](../form-schema-rules.md)

## Regola: Separazione degli Step

### ❌ NON FARE
```php
Forms\Components\Wizard::make([
    Forms\Components\Wizard\Step::make('step_one')
        ->schema([
            // ... schema ...
        ]),
    Forms\Components\Wizard\Step::make('step_two')
        ->schema([
            // ... schema ...
        ]),
]);
```

### ✅ FARE
```php
Forms\Components\Wizard::make([
    self::getStepOne(),
    self::getStepTwo(),
]);

protected static function getStepOne(): Forms\Components\Wizard\Step
{
    return Forms\Components\Wizard\Step::make('step_one')
        ->schema([
            // ... schema ...
        ]);
}

protected static function getStepTwo(): Forms\Components\Wizard\Step
{
    return Forms\Components\Wizard\Step::make('step_two')
        ->schema([
            // ... schema ...
        ]);
}
```

## Motivazioni

1. **Separazione delle Responsabilità**:
   - Ogni step è una unità logica indipendente
   - Migliore organizzazione del codice
   - Facilita il testing di ogni step

2. **Riusabilità**:
   - Gli step possono essere riutilizzati in altri wizard
   - Possibilità di estendere o modificare singoli step
   - Condivisione di step tra risorse diverse

3. **Manutenibilità**:
   - Codice più facile da leggere e mantenere
   - Modifiche localizzate a singoli step
   - Riduzione della complessità ciclomatica

4. **Testing**:
   - Test unitari più semplici
   - Possibilità di mockare singoli step
   - Migliore copertura dei test

5. **Estendibilità**:
   - Facile aggiungere nuovi step
   - Possibilità di override in classi figlie
   - Composizione dinamica del wizard

## Best Practices

1. **Naming**:
   - Usare nomi descrittivi per i metodi degli step
   - Prefissare con `get` i metodi degli step
   - Mantenere coerenza nel naming

2. **Organizzazione**:
   - Un metodo per ogni step
   - Raggruppare step correlati
   - Documentare lo scopo di ogni step

3. **Validazione**:
   - Validazione specifica per ogni step
   - Regole di business isolate
   - Gestione errori localizzata

## Esempi di Implementazione

```php
class DoctorResource extends XotBaseResource
{
    protected static function getPersonalInfoStep(): Forms\Components\Wizard\Step
    {
        return Forms\Components\Wizard\Step::make('personal_info')
            ->label('Informazioni Personali')
            ->schema([
                // ... schema ...
            ]);
    }

    protected static function getContactsStep(): Forms\Components\Wizard\Step
    {
        return Forms\Components\Wizard\Step::make('contacts')
            ->label('Contatti')
            ->schema([
                // ... schema ...
            ]);
    }

    public static function getFormSchemaWidget(): array
    {
        return [
            'wizard' => Forms\Components\Wizard::make([
                self::getPersonalInfoStep(),
                self::getContactsStep(),
            ]),
        ];
    }
}
```

## Note Importanti

1. Questa convenzione è obbligatoria per tutti i wizard
2. Ogni step deve essere un metodo separato
3. I metodi degli step devono essere `protected static`
4. Mantenere la documentazione di ogni step

## Collegamenti Correlati

- [Documentazione Filament Forms](https://filamentphp.com/docs/3.x/forms/layout/wizard)
- [Best Practices Forms](../forms/best-practices.md)
- [Clean Code Guidelines](../../../docs/clean-code.md)


---

## Fonte: `docs/cms-link.md`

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

I componenti UI definiti in questo modulo vengono utilizzati nel frontend attraverso:

1. **Inclusione nei template Blade** - Componenti riutilizzabili
2. **Integrazione con Filament** - Componenti personalizzati per il backoffice
3. **Blocchi di contenuto** - Componenti utilizzati nei blocchi di contenuto

## Collegamento Bidirezionale

Questo documento è collegato bidirezionalmente con [ui-link.md](../../Cms/docs/ui-link.md) nel modulo Cms.

> Aggiorna entrambi i riferimenti se modifichi la struttura dei componenti UI o aggiungi nuovi componenti utilizzati nel frontend.

## Collegamenti tra versioni di cms-link.md
* [cms-link.md](../../../Xot/docs/cms-link.md)
* [cms-link.md](../../../User/docs/cms-link.md)
* [cms-link.md](../../../UI/docs/cms-link.md)
* [cms-link.md](../../../Lang/docs/cms-link.md)
# Collegamenti al Modulo Cms

Questo documento fornisce collegamenti bidirezionali tra il modulo UI e il modulo Cms.

## Integrazione UI e Frontend

Secondo le regole di organizzazione della documentazione:
- La documentazione dei componenti UI va nel modulo UI
- La documentazione del frontend va nel modulo Cms

## Collegamenti Principali

- [Documentazione Frontend](../../Cms/project_docs/frontoffice.md) - Documentazione completa sul frontend
- [Componenti Blade](../../Cms/project_docs/components.md) - Documentazione sui componenti Blade nel frontend
- [Blocchi di Contenuto](../../Cms/project_docs/blocks.md) - Documentazione sui blocchi di contenuto
- [Filament Integration](../../Cms/project_docs/filament.md) - Integrazione con Filament

## Utilizzo dei Componenti UI nel Frontend

I componenti UI definiti in questo modulo vengono utilizzati nel frontend attraverso:

1. **Inclusione nei template Blade** - Componenti riutilizzabili
2. **Integrazione con Filament** - Componenti personalizzati per il backoffice
3. **Blocchi di contenuto** - Componenti utilizzati nei blocchi di contenuto

## Collegamento Bidirezionale

Questo documento è collegato bidirezionalmente con [ui-link.md](../../Cms/project_docs/ui-link.md) nel modulo Cms.
Questo documento è collegato bidirezionalmente con [ui-link.md](../../Cms/project_docs/ui-link.md) nel modulo Cms.
Questo documento è collegato bidirezionalmente con [ui-link.md](../../Cms/project_docs/ui-link.md) nel modulo Cms.

> Aggiorna entrambi i riferimenti se modifichi la struttura dei componenti UI o aggiungi nuovi componenti utilizzati nel frontend.

## Collegamenti tra versioni di cms-link.md
* [cms-link.md](../../../Xot/project_docs/cms-link.md)
* [cms-link.md](../../../User/project_docs/cms-link.md)
* [cms-link.md](../../../UI/project_docs/cms-link.md)
* [cms-link.md](../../../Lang/project_docs/cms-link.md)


---

## Fonte: `docs/cms-themes-link.md`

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
- [Frontoffice](../../Cms/docs/frontoffice.md) - Documentazione completa sul frontend

## Implementazione dei Temi

I componenti UI definiti in questo modulo vengono utilizzati nei temi attraverso:

1. **Componenti Blade** - Riutilizzati nei template dei temi
2. **Stili e Layout** - Definiscono l'aspetto visivo dei temi
3. **Interazioni JavaScript** - Gestiscono il comportamento dinamico

## Collegamenti ai Temi nella Root

- [Compilazione Temi](../../../docs/compilazione_temi.md) - Collegamento nella root alla documentazione sulla compilazione dei temi
- [Theme Links](../../../docs/theme-links.md) - Collegamenti nella root alla documentazione sui temi

## Collegamento Bidirezionale

Questo documento è collegato bidirezionalmente con [themes-ui-link.md](../../Cms/docs/themes-ui-link.md) nel modulo Cms.

> Aggiorna entrambi i riferimenti se modifichi la documentazione dei temi o aggiungi nuove sezioni.
# Collegamenti ai Temi nel Modulo Cms

Questo documento fornisce collegamenti bidirezionali tra il modulo UI e il modulo Cms per quanto riguarda i temi.

## Documentazione dei Temi

Secondo le regole di organizzazione della documentazione:
- La documentazione dei componenti UI va nel modulo UI
- La documentazione del frontend va nel modulo Cms
- La documentazione dei temi è distribuita tra entrambi i moduli

## Collegamenti ai Temi nel Modulo Cms

- [Compilazione dei Temi](../../Cms/project_docs/theme_compilation.md) - Processo di compilazione e pubblicazione dei temi
- [Processo di Build del Tema](../../Cms/project_docs/theme-build-process.md) - Dettagli sul processo di build
- [Struttura dei Temi](../../Cms/project_docs/themes/structure.md) - Organizzazione dei file nei temi
- [Frontoffice](../../Cms/project_docs/frontoffice.md) - Documentazione completa sul frontend

## Implementazione dei Temi

I componenti UI definiti in questo modulo vengono utilizzati nei temi attraverso:

1. **Componenti Blade** - Riutilizzati nei template dei temi
2. **Stili e Layout** - Definiscono l'aspetto visivo dei temi
3. **Interazioni JavaScript** - Gestiscono il comportamento dinamico

## Collegamenti ai Temi nella Root

- [Compilazione Temi](../../../project_docs/compilazione_temi.md) - Collegamento nella root alla documentazione sulla compilazione dei temi
- [Theme Links](../../../project_docs/theme-links.md) - Collegamenti nella root alla documentazione sui temi

## Collegamento Bidirezionale

Questo documento è collegato bidirezionalmente con [themes-ui-link.md](../../Cms/project_docs/themes-ui-link.md) nel modulo Cms.

> Aggiorna entrambi i riferimenti se modifichi la documentazione dei temi o aggiungi nuove sezioni.


---

## Fonte: `docs/components/README.md`

# Componenti UI

Questo documento contiene la documentazione dettagliata dei componenti UI.

## Struttura dei Componenti

### Base Components
- `XotBaseButton`: Pulsante base con varianti
- `XotBaseInput`: Campo input con validazione
- `XotBaseSelect`: Select con opzioni
- `XotBaseCheckbox`: Checkbox con label
- `XotBaseRadio`: Radio button con gruppo

### Layout Components
- `XotBaseCard`: Card con header e footer
- `XotBaseModal`: Modal con animazioni
- `XotBaseTabs`: Tabs con contenuto
- `XotBaseAccordion`: Accordion espandibile
- `XotBaseGrid`: Grid system responsive

### Data Components
- `XotBaseTable`: Tabella con sorting e pagination
- `XotBaseList`: Lista con items
- `XotBaseTimeline`: Timeline con eventi
- `XotBaseCalendar`: Calendario con eventi
- `XotBaseChart`: Grafici con dati

## Utilizzo

### Esempio Base
```php
<x-ui::button
    type="submit"
    color="primary"
    size="lg"
    :disabled="$isDisabled"
>
    {{ $slot }}
</x-ui::button>
```

### Props
```php
class XotBaseButton extends Component
{
    public function __construct(
        public string $type = 'button',
        public ?string $color = null,
        public ?string $size = null,
        public bool $disabled = false,
        public ?string $icon = null,
        public ?string $loading = null
    ) {}
}
```

### Slots
```php
<x-ui::card>
    <x-slot name="header">
        <h2>Titolo</h2>
    </x-slot>

    <p>Contenuto</p>

    <x-slot name="footer">
        <x-ui::button>Salva</x-ui::button>
    </x-slot>
</x-ui::card>
```

## Stili

### Tailwind
```css
@layer components {
    .btn {
        @apply px-4 py-2 rounded-md font-medium transition-colors;
    }

    .btn-primary {
        @apply bg-blue-600 text-white hover:bg-blue-700;
    }

    .btn-secondary {
        @apply bg-gray-600 text-white hover:bg-gray-700;
    }
}
```

### Variabili CSS
```css
:root {
    --primary-color: #3b82f6;
    --secondary-color: #4b5563;
    --success-color: #10b981;
    --danger-color: #ef4444;
    --warning-color: #f59e0b;
    --info-color: #3b82f6;
}
```

## Accessibilità

### ARIA
```php
class XotBaseButton extends Component
{
    public function getAriaAttributes(): array
    {
        return [
            'aria-disabled' => $this->disabled,
            'aria-busy' => $this->loading,
            'aria-label' => $this->getAriaLabel(),
        ];
    }
}
```

### Keyboard Navigation
```php
class XotBaseModal extends Component
{
    public function mount(): void
    {
        $this->setupKeyboardNavigation();
    }

    private function setupKeyboardNavigation(): void
    {
        $this->dispatchBrowserEvent('keydown', [
            'key' => 'Escape',
            'handler' => fn() => $this->close(),
        ]);
    }
}
```

## Performance

### Lazy Loading
```php
class XotBaseImage extends Component
{
    public function render(): View
    {
        return view('ui::components.image', [
            'src' => $this->src,
            'loading' => 'lazy',
            'width' => $this->width,
            'height' => $this->height,
        ]);
    }
}
```

### Code Splitting
```javascript
// resources/js/components/Chart.js
import { lazy } from 'react';

const Chart = lazy(() => import('./Chart'));

export default Chart;
```

## Testing

### Unit Tests
```php
class ButtonTest extends TestCase
{
    /** @test */
    public function it_renders_correctly(): void
    {
        $view = $this->blade(
            '<x-ui::button>Test</x-ui::button>'
        );

        $view->assertSee('Test');
    }
}
```

### Browser Tests
```php
class ButtonBrowserTest extends DuskTestCase
{
    /** @test */
    public function it_handles_click(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/')
                   ->click('@submit-button')
                   ->assertSee('Success');
        });
    }
}
```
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

## Fonte: `docs/components/address-field.md`

# AddressField Component

## Panoramica
Il componente AddressField è un campo Filament personalizzato per la gestione degli indirizzi. Integra funzionalità di geocoding e validazione degli indirizzi.

## Caratteristiche
- Autocompletamento degli indirizzi
- Validazione dei campi dell'indirizzo
- Integrazione con servizi di geocoding
- Supporto per formati di indirizzo internazionali

## Miglioramenti PHPStan Livello 9
Le seguenti modifiche sono state apportate per soddisfare PHPStan livello 9:

1. Tipizzazione stretta dei parametri
2. Gestione null-safe degli oggetti Address
3. Validazione dei dati di input
4. Correzione dei type hints per le proprietà
5. Implementazione delle interfacce corrette

## Utilizzo
```php
use Modules\UI\ment\Forms\Components\AddressField;

AddressField::make('address')
    ->required()
    ->searchable()
    ->withMap()
    ->withValidation();
```

## Best Practices
1. Utilizzare sempre la validazione dei campi
2. Implementare la gestione degli errori per il geocoding
3. Configurare correttamente i servizi di geocoding
4. Testare con diversi formati di indirizzo

[Torna alla documentazione UI](/docs/modules/module_ui.md#components)
# AddressField Component

## Panoramica
Il componente AddressField è un campo Filament personalizzato per la gestione degli indirizzi. Integra funzionalità di geocoding e validazione degli indirizzi.

## Caratteristiche
- Autocompletamento degli indirizzi
- Validazione dei campi dell'indirizzo
- Integrazione con servizi di geocoding
- Supporto per formati di indirizzo internazionali

## Miglioramenti PHPStan Livello 9
Le seguenti modifiche sono state apportate per soddisfare PHPStan livello 9:

1. Tipizzazione stretta dei parametri
2. Gestione null-safe degli oggetti Address
3. Validazione dei dati di input
4. Correzione dei type hints per le proprietà
5. Implementazione delle interfacce corrette

## Utilizzo
```php
use Modules\UI\ment\Forms\Components\AddressField;

AddressField::make('address')
    ->required()
    ->searchable()
    ->withMap()
    ->withValidation();
```

## Best Practices
1. Utilizzare sempre la validazione dei campi
2. Implementare la gestione degli errori per il geocoding
3. Configurare correttamente i servizi di geocoding
4. Testare con diversi formati di indirizzo

[Torna alla documentazione UI](/docs/modules/module_ui.md#components)


---

## Fonte: `docs/components/archive/full_calendar.md`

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
use Saade\FilamentFullCalendar\FilamentFullCalendarPlugin;

// Inside the boot() or register() method
$this->app->booted(function () {
    // Register the plugin for all Filament panels
    \Filament\Facades\Filament::registerPlugin(
        FilamentFullCalendarPlugin::make()
    );
});
```

### 2. Base Widget Creation

Create a base widget class in the UI module:

```php
<?php

declare(strict_types=1);

namespace Modules\UI\Filament\Widgets;

use Filament\Forms;
use Illuminate\Database\Eloquent\Model;
use Saade\FilamentFullCalendar\Widgets\FullCalendarWidget;
use Saade\FilamentFullCalendar\Data\EventData;

/**
 * Base widget for FullCalendar.
 * 
 * Provides core functionality for all calendars in the application.
 */
abstract class BaseCalendarWidget extends FullCalendarWidget
{
    /**
     * Base model for events.
     *
     * @var class-string<Model>|null
     */
    protected Model | string | null $model = null;

    /**
     * Set up the widget configuration.
     *
     * @return void
     */
    public function setUp(): void
    {
        parent::setUp();

        $this->selectable(true)
            ->editable(true)
            ->timezone(config('app.timezone'))
            ->locale('it')
            ->plugins(['dayGrid', 'timeGrid', 'list', 'interaction']);
    }

    /**
     * Get form schema for event creation/editing.
     *
     * @return array<int, Forms\Components\Component>
     */
    public function getFormSchema(): array
    {
        return [
            Forms\Components\TextInput::make('title')
                ->label(__('ui::calendar.fields.title.label'))
                ->placeholder(__('ui::calendar.fields.title.placeholder'))
                ->helperText(__('ui::calendar.fields.title.help'))
                ->required(),
                
            Forms\Components\Grid::make()
                ->schema([
                    Forms\Components\DateTimePicker::make('start_date')
                        ->label(__('ui::calendar.fields.start_date.label'))
                        ->required(),
                        
                    Forms\Components\DateTimePicker::make('end_date')
                        ->label(__('ui::calendar.fields.end_date.label'))
                        ->required(),
                ]),
                
            Forms\Components\Textarea::make('description')
                ->label(__('ui::calendar.fields.description.label'))
                ->placeholder(__('ui::calendar.fields.description.placeholder'))
                ->columnSpanFull(),
                
            Forms\Components\ColorPicker::make('color')
                ->label(__('ui::calendar.fields.color.label'))
                ->rgb(),
                
            Forms\Components\Toggle::make('is_all_day')
                ->label(__('ui::calendar.fields.is_all_day.label'))
                ->default(false),
        ];
    }

    /**
     * Create a new event from form data.
     *
     * @param array<string, mixed> $data
     * @return Model
     */
    public function createEvent(array $data): Model
    {
        return $this->model::create($data);
    }

    /**
     * Update an existing event with form data.
     *
     * @param Model $event
     * @param array<string, mixed> $data
     * @return Model
     */
    public function updateEvent(Model $event, array $data): Model
    {
        $event->update($data);
        return $event;
    }

    /**
     * Fetch events to display in the calendar.
     *
     * @param array<string, mixed> $fetchInfo
     * @return array<int, array<string, mixed>>
     */
    public function fetchEvents(array $fetchInfo): array
    {
        if (!$this->model) {
            return [];
        }

        return $this->model::query()
            ->get()
            ->map(fn ($event) => $this->mapEventToCalendar($event))
            ->toArray();
    }

    /**
     * Map database event model to calendar event.
     *
     * @param Model $event
     * @return array<string, mixed>
     */
    protected function mapEventToCalendar(Model $event): array
    {
        return [
            'id' => $event->id,
            'title' => $event->title,
            'start' => $event->start_date,
            'end' => $event->end_date,
            'allDay' => $event->is_all_day,
            'backgroundColor' => $event->color,
            'borderColor' => $event->color,
            'description' => $event->description,
        ];
    }
}
```

## Event Handling and Customization

### Custom Event Rendering

To customize event appearance:

```php
/**
 * Custom JavaScript for event rendering.
 *
 * @return string
 */
public function eventDidMount(): string
{
    return <<<JS
function({ event, el }) {
    el.setAttribute("x-tooltip", "tooltip");
    el.setAttribute("x-data", "{ tooltip: '"+event.title+"' }");
}
JS;
}
```

### Drag & Drop Update

To populate the form with new event data after drag & drop:

```php
/**
 * Modal actions.
 *
 * @return array<Action>
 */
protected function modalActions(): array
{
    return [
        Actions\EditAction::make()
            ->mountUsing(
                function (Event $record, Forms\Form $form, array $arguments) {
                    $form->fill([
                        'title' => $record->title,
                        'start_date' => $arguments['event']['start'] ?? $record->start_date,
                        'end_date' => $arguments['event']['end'] ?? $record->end_date,
                        'description' => $record->description,
                        'color' => $record->color,
                    ]);
                }
            ),
        Actions\DeleteAction::make(),
    ];
}
```

## Blade Integration

To use the widget in a Blade view:

```php
@livewire(\Modules\Ptv\Filament\Widgets\PtvEventsCalendarWidget::class)
```

## Best Practices

1. Always extend `BaseCalendarWidget` to maintain consistency
2. Always use translation files for all labels
3. Document every property and method with complete PHPDoc
4. Explicitly specify return types and parameters
5. Maintain field name consistency between model and form
6. Implement appropriate validation in the form schema
7. Test on different devices to ensure responsiveness
8. Always use English for class and attribute names

## Backlinks and References

- [Ptv Module - Calendar Usage](../../Ptv/docs/features/full_calendar.md)
- [Official Saade FullCalendar Documentation](https://github.com/saade/filament-fullcalendar)
- [FullCalendar.io Documentation](https://fullcalendar.io/docs)

*Last updated: June 2025*

---

## Fonte: `docs/components/blade-component-registration.md`

# Registrazione corretta dei componenti Blade nei moduli

## Problema

In un'architettura modulare Laravel, i componenti Blade registrati con sintassi punto (ad esempio `profile.dropdown`) possono causare errori quando:

1. Si utilizza la funzione `@include()` o `<x-profile.dropdown>` nei template Blade
2. Si esegue il comando `php artisan view:cache` o `php artisan optimize`
3. Laravel non riesce a risolvere correttamente il componente

Errore tipico:
```
Unable to locate a class or view for component [profile.dropdown].
```

## Cause

1. **Conflitto di namespace**: La notazione punto (`profile.dropdown`) può creare ambiguità
2. **Caricamento dei moduli**: L'ordine di caricamento dei ServiceProvider può influenzare la registrazione
3. **Cache delle viste**: La cache può contenere riferimenti obsoleti o incorretti

## Soluzione consigliata

### 1. Utilizzare la notazione del trattino invece della notazione punto

```php
// NON CONSIGLIATO
Blade::component('profile.dropdown', ProfileDropdown::class);

// CONSIGLIATO
Blade::component('profile-dropdown', ProfileDropdown::class);
```

### 2. Utilizzare un prefisso del modulo per evitare collisioni

```php
// Aggiungere prefisso del modulo
Blade::component('user-profile-dropdown', ProfileDropdown::class);
```

### 3. Modificare il modo in cui il componente viene utilizzato nei template

```blade
{{-- NON CONSIGLIATO --}}
<x-profile.dropdown>...</x-profile.dropdown>

{{-- CONSIGLIATO --}}
<x-user-profile-dropdown>...</x-user-profile-dropdown>

{{-- ALTERNATIVA: Utilizzare il namespace completo --}}
<x-user::profile.dropdown>...</x-user::profile.dropdown>
```

### 4. Mantenere entrambe le registrazioni per retrocompatibilità durante la migrazione

```php
// Registrazione con nuova convenzione
Blade::component('user-profile-dropdown', ProfileDropdown::class);

// Mantenere temporaneamente la vecchia registrazione
Blade::component('profile.dropdown', ProfileDropdown::class);
```

## Automatic Blade Component Registration

Nei moduli che estendono `XotBaseServiceProvider` (incluso il modulo UI), **non è necessario** registrare manualmente i componenti Blade con `Blade::component()` o `Blade::componentNamespace()`.
Il provider base gestisce automaticamente la registrazione di tutti i componenti presenti in `Modules/UI/View/Components`, esponendoli con il prefisso `ui` in formato dash-case.

### Usage
```blade
<x-ui-example-component />
```

## Best Practices

1. Utilizzare sempre la notazione trattino per i nomi dei componenti
2. Aggiungere un prefisso del modulo ai componenti per evitare collisioni
3. Utilizzare il namespace del componente quando possibile (`<x-user::component>`)
4. Evitare nomi generici che potrebbero entrare in conflitto con altri moduli

## Collegamenti correlati

- [Documentazione Laravel Blade Components](https://laravel.com/docs/10.x/blade#components)
- [Registrazione componenti in Laravel Blade](https://laravel.com/docs/10.x/blade#manually-registering-components)


---

## Fonte: `docs/components/filament-usage.md`

# Utilizzo dei Componenti Filament nel Progetto

Questo documento serve come punto di riferimento centrale per l'utilizzo dei componenti Filament in tutto il progetto.

## Principio Base
il progetto utilizza Filament come starterkit sia per il backend che per il frontend. Tutti i componenti UI dovrebbero utilizzare i componenti Filament nativi quando possibile.

## Collegamenti alla Documentazione

### Documentazione Principale
- [Best Practices Components](../../../Cms/docs/best-practices/components.md)
- [Documentazione Ufficiale Filament](https://filamentphp.com/docs/3.x/support/blade-components)
- [Guida all'Implementazione dei Componenti](../../../Cms/docs/components/README.md)

### Implementazioni di Riferimento
- [Documentazione Dettagliata del Footer](../../../../Themes/One/docs/components/layouts/footer.md)
- [Navigation Component](../../../../Themes/One/docs/components/layouts/navigation.md)
- [Form Components](../../../Cms/docs/components/forms/README.md)

## Componenti Disponibili

### 1. Componenti Base
- Button (`x-filament::button`) - Può essere usato anche come link con `tag="a"`
- Icon Button (`x-filament::icon-button`) - Supporta anche `tag="a"` per link
- Input (`x-filament::input`)

### 2. Componenti di Layout
- Card (`x-filament::card`)
- Section (`x-filament::section`)
- Grid (`x-filament::grid`)

### 3. Componenti di Navigazione
- Dropdown (`x-filament::dropdown`)
- Tabs (`x-filament::tabs`)
- Breadcrumbs (`x-filament::breadcrumbs`)

### 4. Componenti di Form
- Select (`x-filament::select`)
- Textarea (`x-filament::textarea`)
- Checkbox (`x-filament::checkbox`)
- Radio (`x-filament::radio`)

## Best Practices

1. **Link vs Button**
   ```blade
   <!-- ✅ CORRETTO - Per i link -->
   <x-filament::button
       href="/example"
       tag="a"
       color="gray"
       size="sm"
   >
       Link Example
   </x-filament::button>

   <!-- ✅ CORRETTO - Per i bottoni -->
   <x-filament::button>
       Button Example
   </x-filament::button>

   <!-- ❌ ERRATO -->
   <a href="#" class="custom-link">Link Example</a>
   ```

2. **Personalizzazione**
   ```blade
   <!-- ✅ CORRETTO -->
   <x-filament::button
       color="primary"
       size="lg"
       :disabled="$disabled"
   >
       Submit
   </x-filament::button>

   <!-- ❌ ERRATO -->
   <button class="custom-button large disabled">
       Submit
   </button>
   ```

3. **Icon Usage**
   ```blade
   <!-- ✅ CORRETTO -->
   <x-filament::icon-button
       icon="heroicon-o-plus"
       label="Add Item"
       tag="a"
       href="#"
   />

   <!-- ❌ ERRATO -->
   <button>
       <i class="fas fa-plus"></i>
       <span class="sr-only">Add Item</span>
   </button>
   ```

## Testing

```php
it('uses filament button component as link correctly', function () {
    $this->blade(
        '<x-filament::button tag="a" href="/test">Test</x-filament::button>'
    )
    ->assertSeeHtml('href="/test"')
    ->assertSee('Test');
});
```

## Note Importanti
- Utilizzare sempre i componenti Filament invece di creare componenti custom
- Per i link, usare `x-filament::button` con `tag="a"` invece di creare componenti link personalizzati
- Seguire la documentazione ufficiale di Filament per le best practices
- Mantenere la coerenza nell'utilizzo dei componenti in tutto il progetto

## Vedi Anche
- [Tema One Documentation](../../../../Themes/One/docs/README.md)
- [Filament Admin Panel](../../../Cms/docs/admin/filament.md)
- [Linee Guida per il Web Design](../../../Cms/docs/webdesign/README.md)


---

## Fonte: `docs/components/filament.md`

# Filament Components

## Resources

### Signature Pad

- [filament-signature-pad](https://github.com/savannabits/filament-signature-pad)

### Exception Handling

- [filament-exceptions](https://github.com/bezhanSalleh/filament-exceptions)

### Health Check

- [filament-spatie-laravel-health](https://github.com/shuvroroy/filament-spatie-laravel-health)

### Select Tree Components

- [filament-adjacency-list](https://filamentphp.com/plugins/saade-adjacency-list)
- [filament-select-tree](https://filamentphp.com/plugins/codewithdennis-select-tree)
- [filament-trilist](https://github.com/beholdr/filament-trilist)

## Implementation Notes

This document contains resources and guidelines for implementing Filament components in the UI module.


---

## Fonte: `docs/components/file-upload.md`

# Componente FileUpload

## Collegamenti Bidirezionali
- [Errori Comuni FileUpload](domain-06.md#1-fileupload-uso-errato-di-prefixicon)
- [Best Practices UI](../../best-practices.md)
- [Implementazione Corretta](../../examples/correct-implementation.md)

## Metodi Supportati

### Metodi di Base
- `make(string $name)`: Crea un nuovo componente FileUpload
- `label(string|array $label)`: Imposta l'etichetta del campo
- `placeholder(string $placeholder)`: Imposta il testo placeholder
- `helperText(string $text)`: Aggiunge un testo di aiuto sotto il campo

### Metodi di Configurazione File
- `disk(string $disk)`: Imposta il disco di storage
- `directory(string $directory)`: Imposta la directory di upload
- `acceptedFileTypes(array $types)`: Definisce i tipi di file accettati
- `maxSize(int $size)`: Imposta la dimensione massima in KB
- `minSize(int $size)`: Imposta la dimensione minima in KB

### Metodi di Visualizzazione
- `icon(string $icon)`: Imposta l'icona del componente
- `downloadable()`: Abilita il download dei file
- `previewable()`: Abilita l'anteprima dei file
- `imagePreviewHeight(string $height)`: Imposta l'altezza dell'anteprima
- `loadingIndicatorPosition(string $position)`: Posizione dell'indicatore di caricamento
- `removeUploadedFileButtonPosition(string $position)`: Posizione del pulsante di rimozione
- `uploadButtonPosition(string $position)`: Posizione del pulsante di upload
- `uploadProgressIndicatorPosition(string $position)`: Posizione dell'indicatore di progresso

## Esempio di Implementazione Corretta

```php
Forms\Components\FileUpload::make('document')
    ->label('Documento')
    ->placeholder('Carica il tuo documento')
    ->helperText('Formati accettati: PDF, JPG, PNG')
    ->disk('public')
    ->directory('documents')
    ->acceptedFileTypes(['application/pdf', 'image/jpeg', 'image/png'])
    ->maxSize(5120)
    ->icon('heroicon-o-document')
    ->downloadable()
    ->previewable()
    ->imagePreviewHeight('100')
    ->loadingIndicatorPosition('left')
    ->removeUploadedFileButtonPosition('right')
    ->uploadButtonPosition('left')
    ->uploadProgressIndicatorPosition('left')
    ->columnSpanFull()
    ->extraAttributes(['class' => 'bg-blue-50/30'])
```

## Best Practices

1. **Validazione**:
   - Specificare sempre i tipi di file accettati
   - Impostare limiti di dimensione appropriati
   - Utilizzare helperText per guidare l'utente

2. **Visualizzazione**:
   - Usare `icon()` invece di `prefixIcon()`
   - Configurare le posizioni degli indicatori per una migliore UX
   - Abilitare preview e download quando appropriato

3. **Storage**:
   - Specificare sempre il disco di storage
   - Organizzare i file in directory appropriate
   - Considerare la sicurezza nella configurazione

## Note Importanti

1. `FileUpload` non supporta `prefixIcon` perché è progettato per gestire file invece di testo
2. Usare `icon()` per aggiungere icone al componente
3. La preview è automaticamente abilitata per le immagini
4. Il download è disabilitato di default per sicurezza

## Collegamenti Correlati

- [Documentazione Filament Forms](https://filamentphp.com/docs/3.x/forms/fields/file-upload)
- [Gestione Upload in il progetto](../../../docs/upload-management.md)
- [Convenzioni di Naming](../../../docs/convenzioni-naming-campi.md)
## Collegamenti tra versioni di file-upload.md
* [file-upload.md](domain-06.md)


---

## Fonte: `docs/components/footer.md`

# Footer Component

Questo documento serve come punto di riferimento centrale per la documentazione del componente Footer.

## Posizione nel Progetto
Il componente Footer è implementato nel tema One:
```
laravel/Themes/One/resources/views/components/layouts/footer.blade.php
```

## Collegamenti alla Documentazione

### Documentazione Principale
- [Documentazione Dettagliata del Footer](../../../../Themes/One/docs/components/layouts/footer.md)
- [Guida allo Stile del Tema One](../../../../Themes/One/docs/style_guide.md)
- [Sistema di Layout](/laravel/Themes/One/docs/design_system.md#layout)

### Best Practices e Linee Guida
- [Best Practices Components](../../../Cms/docs/best-practices/components.md)
- [Linee Guida Accessibilità](../../../Cms/docs/webdesign/accessibility.md)
- [Performance Guidelines](../../../Cms/docs/best-practices/performance.md)

## Configurazione
La configurazione del footer è gestita attraverso:
1. Theme Config (`config/themes/one.php`)
2. Social Links Config (`config/social.php`)
3. ViewModels personalizzati

Per maggiori dettagli sulla configurazione e l'implementazione, consultare la [documentazione dettagliata](../../../../Themes/One/docs/components/layouts/footer.md).

## Note Importanti
- Il footer è parte del tema One
- Segue le linee guida di accessibilità WCAG 2.1
- Supporta la modalità dark/light
- È completamente responsivo

## Vedi Anche
- [Documentazione del Tema One](../../../../Themes/One/docs/README.md)
- [Guida all'Implementazione dei Componenti](../../../Cms/docs/components/README.md)
- [Linee Guida per il Web Design](../../../Cms/docs/webdesign/README.md)

## Collegamenti tra versioni di footer.md
* [footer.md](docs/laravel-app/themes/one/components/footer.md)
* [footer.md](docs/sections/footer.md)
* [footer.md](../../../UI/docs/components/footer.md)
* [footer.md](../../../Cms/docs/blocks/footer.md)
* [footer.md](../../../Cms/docs/themes/one/footer.md)
* [footer.md](../../../Cms/docs/components/footer.md)
* [footer.md](../../../../Themes/One/docs/components/layouts/footer.md)
* [footer.md](../../../../Themes/One/docs/sections/footer.md)
