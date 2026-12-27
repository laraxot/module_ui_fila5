# architecture-01

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/architecture/component-registration.md`

# Registrazione dei Componenti nei Moduli

## Regola Fondamentale

> **IMPORTANTE**: Non registrare manualmente i componenti Blade nei ServiceProvider che estendono XotBaseServiceProvider.

## Funzionamento Corretto

XotBaseServiceProvider implementa già un metodo `registerBladeComponents()` che:

1. Registra automaticamente il namespace dei componenti con `Blade::componentNamespace()`
2. Utilizza `RegisterBladeComponentsAction` per registrare tutti i componenti nel percorso standard

## Errore Comune

Un errore comune è aggiungere manualmente registrazioni di componenti nei ServiceProvider dei moduli:

```php
// ERRATO ❌
class UserServiceProvider extends XotBaseServiceProvider
{
    public function boot(): void
    {
        parent::boot(); // Già chiama registerBladeComponents()

        // Registrazione ridondante ed errata
        Blade::component('user-profile-dropdown', \Modules\User\View\Components\Profile\Dropdown::class);
    }
}
```

## Implementazione Corretta

La registrazione avviene automaticamente se si segue la struttura corretta:

```php
// CORRETTO ✅
class UserServiceProvider extends XotBaseServiceProvider
{
    public string $name = 'User';

    public function boot(): void
    {
        parent::boot(); // Questo è sufficiente!

        // Eventuale codice aggiuntivo specifico...
    }
}
```

## Struttura Corretta dei Componenti

I componenti devono essere organizzati nel percorso standard del modulo:

```
Modules/
└── ModuleName/
    └── View/
        └── Components/
            └── ComponentName.php
```

Il componente sarà registrato automaticamente come `module-name::component-name`.

## Richiesta di Modifiche Personalizzate

Se hai bisogno di personalizzazioni nella registrazione dei componenti:

1. Crea un trait specifico per il tuo modulo
2. Estendi `RegisterBladeComponentsAction` con una versione specifica per il tuo modulo
3. Sovrascrivi il metodo `registerBladeComponents()` nel tuo ServiceProvider **solo se assolutamente necessario**

## Riferimenti

- [XotBaseServiceProvider](Modules/Xot/app/Providers/XotBaseServiceProvider.php)
- [RegisterBladeComponentsAction](Modules/Xot/Actions/Blade/RegisterBladeComponentsAction.php)


---

## Fonte: `docs/architecture/filament-pages-structure.md`

# Struttura Pagine Filament - Modulo UI

## Panoramica
Il modulo UI gestisce pagine Filament per test e funzionalità di sistema. Ogni pagina deve seguire le convenzioni di naming e struttura.

## Struttura Directory

```
Modules/UI/
├── app/Filament/
│   ├── Clusters/
│   │   └── Test/
│   │       └── Pages/
│   │           └── S3Test.php
│   └── Widgets/
├── resources/views/
│   └── filament/
│       ├── clusters/
│       │   └── test/
│       │       └── pages/
│       │           └── s3test.blade.php
│       ├── pages/
│       └── widgets/
```

## Convenzioni Naming

### File PHP
- **Clusters**: PascalCase (es. `Test.php`)
- **Pages**: PascalCase (es. `S3Test.php`)
- **Namespace**: `Modules\UI\Filament\Clusters\{Cluster}\Pages`

### File Blade
- **Directory**: lowercase con separatori (es. `clusters/test/pages/`)
- **File**: lowercase con separatori (es. `s3test.blade.php`)
- **View Path**: `ui::filament.clusters.test.pages.s3test`

## Struttura View Blade

### Template Base per Pagine Filament
```blade
<x-filament::page>
    <x-filament::section>
        <x-slot name="heading">
            {{ __('ui::pages.s3test.heading') }}
        </x-slot>

        <x-slot name="description">
            {{ __('ui::pages.s3test.description') }}
        </x-slot>

        {{-- Contenuto della pagina --}}
        <div class="space-y-6">
            {{ $this->form }}
        </div>
    </x-filament::section>
</x-filament::page>
```

### Template per Pagine con Form
```blade
<x-filament::page>
    <x-filament::section>
        <x-slot name="heading">
            {{ __('ui::pages.s3test.heading') }}
        </x-slot>

        <x-slot name="description">
            {{ __('ui::pages.s3test.description') }}
        </x-slot>

        {{-- Form principale --}}
        <form wire:submit="sendEmail">
            {{ $this->emailForm }}

            {{-- Azioni del form --}}
            <div class="flex justify-end gap-4 mt-6">
                {{ $this->getEmailFormActions() }}
            </div>
        </form>
    </x-filament::section>
</x-filament::page>
```

## Traduzioni

### Struttura File Traduzione
```php
// Modules/UI/lang/it/pages.php
return [
    's3test' => [
        'heading' => 'Test Invio Email S3',
        'description' => 'Pagina di test per l\'invio di email tramite S3',
        'fields' => [
            'to' => [
                'label' => 'Destinatario',
                'placeholder' => 'Inserisci l\'indirizzo email',
            ],
            'subject' => [
                'label' => 'Oggetto',
                'placeholder' => 'Inserisci l\'oggetto dell\'email',
            ],
            'body_html' => [
                'label' => 'Contenuto',
                'placeholder' => 'Inserisci il contenuto dell\'email',
            ],
        ],
        'actions' => [
            'send_email' => [
                'label' => 'Invia Email',
                'success' => 'Email inviata con successo',
                'error' => 'Errore durante l\'invio dell\'email',
            ],
        ],
    ],
];
```

## Best Practices

### 1. **Estensione Classi Base**
- ✅ Estendere sempre `XotBasePage` invece di `Page`
- ✅ Non ridichiarare trait già presenti nella classe base
- ✅ Utilizzare metodi della classe base quando possibile

### 2. **Struttura View**
- ✅ Utilizzare `<x-filament::page>` come wrapper principale
- ✅ Organizzare contenuto in sezioni con heading e description
- ✅ Utilizzare traduzioni per tutti i testi

### 3. **Form Handling**
- ✅ Utilizzare `wire:submit` per azioni del form
- ✅ Gestire stati di loading e errori
- ✅ Fornire feedback all'utente tramite notifiche

### 4. **Responsive Design**
- ✅ Utilizzare classi Tailwind per layout responsive
- ✅ Testare su diversi dispositivi
- ✅ Mantenere accessibilità

## Esempi di Implementazione

### Pagina S3Test
```php
// S3Test.php
class S3Test extends XotBasePage
{
    protected static string $view = 'ui::filament.clusters.test.pages.s3test';

    public function emailForm(Form $form): Form
    {
        return $form->schema([
            // Schema del form
        ]);
    }
}
```

```blade
{{-- s3test.blade.php --}}
<x-filament::page>
    <x-filament::section>
        <x-slot name="heading">
            {{ __('ui::pages.s3test.heading') }}
        </x-slot>

        <form wire:submit="sendEmail">
            {{ $this->emailForm }}

            <div class="flex justify-end gap-4 mt-6">
                {{ $this->getEmailFormActions() }}
            </div>
        </form>
    </x-filament::section>
</x-filament::page>
```

## Collegamenti
- [Filament Extension Rules](../../../.cursor/rules/filament-extension-rules.mdc)
- [UI Module README](./README.md)
- [Blade Components](./blade-components.md)

*Ultimo aggiornamento: 2025-01-06*


---

## Fonte: `docs/architecture/filament-resources-structure.md`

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
    └── {ModuleName}/
        └── app/
            └── Filament/
                └── Resources/
                    └── {Model}Resource.php
```

## Classi Base di Xot
Le classi base di Xot forniscono funzionalità comuni a tutte le resources:

1. **XotBaseListRecords**
   - Gestione della lista dei record
   - Filtri e ordinamento
   - Azioni di massa

2. **XotBaseCreateRecord**
   - Creazione di nuovi record
   - Validazione dei dati
   - Gestione delle traduzioni

3. **XotBaseEditRecord**
   - Modifica dei record esistenti
   - Validazione dei dati
   - Gestione delle traduzioni

## Namespace e Import
Le classi base devono essere importate dal namespace corretto:
```php
use Modules\Xot\Filament\Resources\Pages\XotBaseListRecords;
use Modules\Xot\Filament\Resources\Pages\XotBaseCreateRecord;
use Modules\Xot\Filament\Resources\Pages\XotBaseEditRecord;
```

## Documentazione Correlata
- [Documentazione CMS Module](../laravel/Modules/Cms/docs/filament-resources.md)
- [Documentazione Xot Module](../laravel/Modules/Xot/docs/filament-resources.md)

## Best Practices
1. **Namespace**
   - Usa sempre il namespace completo
   - Importa le classi base dal percorso corretto
   - Mantieni la coerenza tra i moduli

2. **Ereditarietà**
   - Estendi sempre le classi base di Xot
   - Usa il prefisso "Base" per le classi base
   - Implementa solo le funzionalità specifiche del modulo

3. **Documentazione**
   - Mantieni aggiornata la documentazione
   - Crea collegamenti bidirezionali
   - Documenta le dipendenze

## Note Importanti
- Le classi base sono nel namespace `Modules\Xot\Filament\Resources\Pages\`
- Non esistono classi senza il prefisso "Base"
- La documentazione deve essere mantenuta sincronizzata

## Links
- [Documentazione Filament](https://filamentphp.com/)
- [Laravel Modules](module-structure.md)
- [Best Practices](best-practices.md)

## Note
Questa documentazione è collegata bidirezionalmente con la documentazione specifica dei moduli. Per dettagli su resources specifiche, consultare la documentazione del modulo corrispondente.


---

## Fonte: `docs/architecture/structure.md`

# Modulo UI

Data: 2025-04-23 19:09:56

## Informazioni generali

- **Namespace principale**: Modules\\UI
Modules\\UI\\Database\\Factories
Modules\\UI\\Database\\Seeders
- **Pacchetto Composer**: laraxot/module_ui_fila3
Marco Sottana
- **Dipendenze**: owenvoke/blade-fontawesome * repositories type path url ../User type path url ../Tenant type path url ../Xot scripts post-autoload-dump1 @php vendor/bin/testbench package:discover --ansi
- **Totale file PHP**: 330
- **Totale classi/interfacce**: 56

## Struttura delle directory

```

.git
.git/branches
.git/hooks
.git/info
.git/logs
.git/logs/refs
.git/logs/refs/heads
.git/logs/refs/remotes
.git/logs/refs/remotes/aurmich
.git/objects
.git/objects/00
.git/objects/01
.git/objects/02
.git/objects/03
.git/objects/04
.git/objects/05
.git/objects/06
.git/objects/07
.git/objects/08
.git/objects/09
.git/objects/0a
.git/objects/0b
.git/objects/0c
.git/objects/0d
.git/objects/0e
.git/objects/0f
.git/objects/10
.git/objects/11
.git/objects/12
.git/objects/13
.git/objects/14
.git/objects/15
.git/objects/16
.git/objects/17
.git/objects/18
.git/objects/19
.git/objects/1a
.git/objects/1b
.git/objects/1c
.git/objects/1d
.git/objects/1e
.git/objects/1f
.git/objects/21
.git/objects/22
.git/objects/23
.git/objects/24
.git/objects/25
.git/objects/26
.git/objects/27
.git/objects/28
.git/objects/29
.git/objects/2a
.git/objects/2b
.git/objects/2c
.git/objects/2d
.git/objects/2e
.git/objects/2f
.git/objects/30
.git/objects/31
.git/objects/32
.git/objects/33
.git/objects/34
.git/objects/35
.git/objects/36
.git/objects/37
.git/objects/38
.git/objects/39
.git/objects/3a
.git/objects/3b
.git/objects/3c
.git/objects/3d
.git/objects/3e
.git/objects/3f
.git/objects/40
.git/objects/41
.git/objects/42
.git/objects/43
.git/objects/44
.git/objects/45
.git/objects/46
.git/objects/47
.git/objects/48
.git/objects/49
.git/objects/4a
.git/objects/4b
.git/objects/4c
.git/objects/4d
.git/objects/4e
.git/objects/4f
.git/objects/50
.git/objects/51
.git/objects/52
.git/objects/53
.git/objects/54
.git/objects/55
.git/objects/56
.git/objects/57
.git/objects/58
.git/objects/59
.git/objects/5a
.git/objects/5b
.git/objects/5c
.git/objects/5d
.git/objects/5e
.git/objects/5f
.git/objects/60
.git/objects/61
.git/objects/62
.git/objects/63
.git/objects/64
.git/objects/65
.git/objects/66
.git/objects/67
.git/objects/68
.git/objects/69
.git/objects/6a
.git/objects/6b
.git/objects/6c
.git/objects/6d
.git/objects/6e
.git/objects/6f
.git/objects/70
.git/objects/71
.git/objects/72
.git/objects/73
.git/objects/74
.git/objects/75
.git/objects/76
.git/objects/77
.git/objects/78
.git/objects/79
.git/objects/7a
.git/objects/7b
.git/objects/7c
.git/objects/7d
.git/objects/7e
.git/objects/7f
.git/objects/80
.git/objects/81
.git/objects/82
.git/objects/83
.git/objects/84
.git/objects/85
.git/objects/86
.git/objects/87
.git/objects/88
.git/objects/89
.git/objects/8a
.git/objects/8b
.git/objects/8c
.git/objects/8d
.git/objects/8e
.git/objects/8f
.git/objects/90
.git/objects/91
.git/objects/92
.git/objects/93
.git/objects/94
.git/objects/95
.git/objects/96
.git/objects/97
.git/objects/98
.git/objects/99
.git/objects/9a
.git/objects/9b
.git/objects/9c
.git/objects/9d
.git/objects/9e
.git/objects/9f
.git/objects/a0
.git/objects/a1
.git/objects/a2
.git/objects/a3
.git/objects/a4
.git/objects/a5
.git/objects/a6
.git/objects/a7
.git/objects/a8
.git/objects/a9
.git/objects/aa
.git/objects/ab
.git/objects/ac
.git/objects/ad
.git/objects/ae
.git/objects/af
.git/objects/b0
.git/objects/b1
.git/objects/b2
.git/objects/b3
.git/objects/b4
.git/objects/b5
.git/objects/b6
.git/objects/b7
.git/objects/b8
.git/objects/b9
.git/objects/ba
.git/objects/bb
.git/objects/bc
.git/objects/bd
.git/objects/be
.git/objects/bf
.git/objects/c0
.git/objects/c2
.git/objects/c3
.git/objects/c4
.git/objects/c5
.git/objects/c6
.git/objects/c7
.git/objects/c8
.git/objects/c9
.git/objects/ca
.git/objects/cb
.git/objects/cc
.git/objects/cd
.git/objects/ce
.git/objects/cf
.git/objects/d0
.git/objects/d1
.git/objects/d2
.git/objects/d3
.git/objects/d4
.git/objects/d5
.git/objects/d6
.git/objects/d7
.git/objects/d8
.git/objects/d9
.git/objects/da
.git/objects/db
.git/objects/dc
.git/objects/dd
.git/objects/de
.git/objects/df
.git/objects/e0
.git/objects/e1
.git/objects/e2
.git/objects/e3
.git/objects/e4
.git/objects/e5
.git/objects/e6
.git/objects/e7
.git/objects/e9
.git/objects/ea
.git/objects/eb
.git/objects/ec
.git/objects/ed
.git/objects/ee
.git/objects/ef
.git/objects/f0
.git/objects/f1
.git/objects/f2
.git/objects/f3
.git/objects/f4
.git/objects/f5
.git/objects/f6
.git/objects/f7
.git/objects/f8
.git/objects/f9
.git/objects/fa
.git/objects/fb
.git/objects/fc
.git/objects/fd
.git/objects/fe
.git/objects/ff
.git/objects/info
.git/objects/pack
.git/refs
.git/refs/heads
.git/refs/remotes
.git/refs/remotes/aurmich
.git/refs/tags
.github
.github/ISSUE_TEMPLATE
.github/workflows
.vscode
_docs
app
app/Actions
app/Actions/Block
app/Actions/Icon
app/Console
app/Console/Commands
app/Datas
app/Enums
app/Filament
app/Filament/Actions
app/Filament/Actions/Header
app/Filament/Actions/Table
app/Filament/Blocks
app/Filament/Forms
app/Filament/Forms/Components
app/Filament/Forms/Components/Field
app/Filament/Pages
app/Filament/Resources
app/Filament/Resources/Pages
app/Filament/Tables
app/Filament/Tables/Columns
app/Filament/Widgets
app/Http
app/Http/Controllers
app/Http/Livewire
app/Http/Middleware
app/Http/Requests
app/Models
app/Models/Policies
app/Providers
app/Providers/Filament
app/Services
app/Traits
app/View
app/View/Components
app/View/Components/Page
app/View/Components/Render
app/View/Composers
app/View/View
app/View/View/Components
app_old
config
config_old
database
database/Factories_
database/factories
database/migrations
database/seeders
database_old
docs
docs/actions
docs/components
docs/layouts
docs/phpstan
docs/roadmap
lang
lang/ar
lang/cs
lang/de
lang/en
lang/es
lang/fr
lang/it
lang/nl
lang/pt_BR
lang/pt_PT
lang/ru
resources
resources/assets
resources/assets/js
resources/assets/sass
resources/css
resources/dist
resources/img
resources/img/flags
resources/img/screenshots
resources/js
resources/svg
resources/svg/flags
resources/views
resources/views/components
resources/views/components/blocks
resources/views/components/blocks/blog
resources/views/components/blocks/blog/archivied
resources/views/components/blocks/cta
resources/views/components/blocks/cta/archivied
resources/views/components/blocks/feature_sections
resources/views/components/blocks/feature_sections/archivied
resources/views/components/blocks/header
resources/views/components/blocks/header/archivied
resources/views/components/blocks/hero
resources/views/components/blocks/images_gallery
resources/views/components/blocks/newsletter
resources/views/components/blocks/newsletter/archivied
resources/views/components/blocks/paragraph
resources/views/components/blocks/pricing
resources/views/components/blocks/pricing/archivied
resources/views/components/blocks/slider
resources/views/components/blocks/stats
resources/views/components/blocks/stats/archived
resources/views/components/blocks/testimonials
resources/views/components/blocks/testimonials/archivied
resources/views/components/blocks/title
resources/views/components/bread-link
resources/views/components/buttons
resources/views/components/headernav
resources/views/components/layouts
resources/views/components/logo
resources/views/components/menu
resources/views/components/navigation
resources/views/components/navigation/back
resources/views/components/navigation/forward
resources/views/components/navigation/navscroll
resources/views/components/navigation/thumbnav
resources/views/components/navigation/toolbar
resources/views/components/navigation/top
resources/views/components/page
resources/views/components/page/with-sidebar
resources/views/components/profile
resources/views/components/render
resources/views/components/render/block
resources/views/components/render/blocks
resources/views/components/std
resources/views/components/svg
resources/views/components/ui
resources/views/components/ui/app
resources/views/components/ui/marketing
resources/views/filament
resources/views/filament/forms
resources/views/filament/forms/components
resources/views/filament/forms/components/field
resources/views/filament/pages
resources/views/filament/table
resources/views/filament/tables
resources/views/filament/tables/columns
resources/views/filament/widgets
resources/views/layouts
resources/views/livewire
resources/views/livewire/dark-mode
resources/views/svg
resources/views/svg/flags
resources/views/svg/illustrations
resources_old
routes
routes_old
tests
tests/Feature
tests/Unit
tests_old
```

## Namespace e autoload

```json
    "autoload": {
        "psr-4": {
            "Modules\\UI\\": "app/",
            "Modules\\UI\\Database\\Factories\\": "database/factories/",
            "Modules\\UI\\Database\\Seeders\\": "database/seeders/"
        }
    },
    "require": {
        "owenvoke/blade-fontawesome": "*"
    },
    "require-dev": {},
    "repositories": [
        {
            "type": "path",
            "url": "../User"
        },
--
        "post-autoload-dump1": [
            "@php vendor/bin/testbench package:discover --ansi"
        ],
        "post-update-cmd": [
            "Illuminate\\Foundation\\ComposerScripts::postUpdate"
        ],
        "analyse": "vendor/bin/phpstan analyse",
        "test": "./vendor/bin/pest --no-coverage",
        "test-coverage": "vendor/bin/pest --coverage-html coverage",
        "format": "vendor/bin/php-cs-fixer fix --allow-risky=yes"
    },
    "config": {
        "sort-packages": true,
        "allow-plugins": {
            "pestphp/pest-plugin": true,
            "dealerdirect/phpcodesniffer-composer-installer": true,
```

## Dipendenze da altri moduli

-       8 Modules\Xot\Actions\GetViewAction;
-       5 Modules\Xot\View\Components\XotBaseComponent;
-       4 Modules\Xot\Actions\Filament\Block\GetViewBlocksOptionsByTypeAction;
-       3 Modules\Xot\Actions\View\GetViewsSiblingsAndSelfAction;
-       1 Modules\Xot\Providers\XotBaseServiceProvider;
-       1 Modules\Xot\Providers\XotBaseRouteServiceProvider;
-       1 Modules\Xot\Providers\Filament\XotBasePanelProvider;
-       1 Modules\Xot\Filament\Widgets\XotBaseWidget;
-       1 Modules\Xot\Filament\Resources\Pages\XotBaseListRecords;
-       1 Modules\Xot\Filament\Blocks\XotBaseBlock;

## Collegamenti alla documentazione generale

- [Analisi strutturale complessiva](/docs/phpstan/modules_structure_analysis.md)
- [Report PHPStan](/docs/phpstan/)

## Collegamenti tra versioni di structure.md
* [structure.md](bashscripts/docs/structure.md)
* [structure.md](../../../Gdpr/docs/structure.md)
* [structure.md](../../../Notify/docs/structure.md)
* [structure.md](../../../Xot/docs/structure.md)
* [structure.md](../../../Xot/docs/base/structure.md)
* [structure.md](../../../Xot/docs/config/structure.md)
* [structure.md](../../../User/docs/structure.md)
* [structure.md](../../../UI/docs/structure.md)
* [structure.md](../../../Lang/docs/structure.md)
* [structure.md](../../../Job/docs/structure.md)
* [structure.md](../../../Media/docs/structure.md)
* [structure.md](../../../Tenant/docs/structure.md)
* [structure.md](../../../Activity/docs/structure.md)
* [structure.md](../../../Cms/docs/structure.md)
* [structure.md](../../../Cms/docs/themes/structure.md)
* [structure.md](../../../Cms/docs/components/structure.md)


---

## Fonte: `docs/architecture-.md`

# UI Module - Architecture Guide (2025)

> **Last Updated:** 2025-11-19
> **PHPStan Level:** 10
> **Status:** Shared UI Components & Filament Customizations

## Table of Contents

1. [Module Overview](#module-overview)
2. [Key Components](#key-components)
3. [Architecture](#architecture)
4. [Integration Guide](#integration-guide)
5. [Code Quality](#code-quality)

---

## Module Overview

### Primary Purpose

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

## Key Components

### 1. Filament Form Components

#### IconPicker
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

#### OpeningHoursField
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

#### Other Form Components

- **InlineDatePicker** - Calendar date selection
- **LocationSelector** - Geolocation field with map integration
- **RadioIcon/RadioImage/RadioBadge** - Rich selection variants
- **AddressField** - Structured address input with validation

### 2. Filament Table Columns

#### IconStateColumn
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

#### Other Table Columns

- **IconStateGroupColumn** - Grouped state columns
- **IconStateSplitColumn** - Split-view state management
- **SelectStateColumn** - Dropdown-based state transitions
- **GroupColumn** - Column grouping for complex data

### 3. Filament Widgets

#### StatsOverviewWidget / HeroWidget
**File:** `Modules/UI/app/Filament/Widgets/StatsOverviewWidget.php`

Dashboard stat displays:
- Customizable layouts
- Real-time data updates
- Responsive design

#### UserCalendarWidget
**File:** `Modules/UI/app/Filament/Widgets/UserCalendarWidget.php`

Event-driven calendar:
- Dynamic form schemas via Actions
- Event CRUD operations
- Integration with scheduling systems

#### DarkModeSwitcherWidget
**File:** `Modules/UI/app/Filament/Widgets/DarkModeSwitcherWidget.php`

Theme toggle:
- Livewire-powered switching
- User preference persistence
- System preference detection

#### Layout Widgets

- **RowWidget** - Row layout helper
- **GroupWidget** - Widget grouping

### 4. Blocks System (Content Management)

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

### 5. Table Layout System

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

## Architecture

### Integration Patterns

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

### Dependency Structure

```
UI Module
├── Depends on: Xot (base classes, actions, traits)
├── Depends on: User (for user data actions)
├── Depends on: Tenant (multi-tenancy support)
└── Uses: Spatie packages (QueueableAction, ModelStates, LaravelData)
```

### Key Traits & Interfaces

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

### Actions Pattern

**GetAllIconsAction**
- Reflection-based icon extraction
- Factory wrapping
- Safe error handling

**GetAllBlocksAction**
- Dynamic block discovery
- Namespace scanning
- Block registration automation

---

## Integration Guide

### Using Custom Form Components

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

### Using Table Columns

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

### Implementing Table Layout Toggle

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

### Creating Custom Blocks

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

## Code Quality

### Well-Structured Areas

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

### Areas for Improvement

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

### PHPStan Level 10 Compliance

**Current Status:** ✅ Passing PHPStan Level 10

**Key Type Safety Features:**
- Proper generic type annotations
- Type narrowing in state columns
- Safe array access patterns
- Return type declarations throughout

---

## Testing Strategy

### Test Coverage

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

## Documentation Topics

### Priority Topics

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

## Dependencies

### Core Dependencies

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

## Best Practices

### Form Component Development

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

### Widget Development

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

## Recommendations

### Immediate Actions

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

### Long-term Improvements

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

## File Paths Reference

### Key Files

- Icon Picker: `Modules/UI/app/Filament/Forms/Components/IconPicker.php`
- Table Layout Enum: `Modules/UI/app/Enums/TableLayoutEnum.php`
- Icon State Column: `Modules/UI/app/Filament/Tables/Columns/IconStateColumn.php`
- User Calendar Widget: `Modules/UI/app/Filament/Widgets/UserCalendarWidget.php`
- Get All Icons Action: `Modules/UI/app/Actions/GetAllIconsAction.php`
- Table Layout Trait: `Modules/UI/app/Traits/TableLayoutTrait.php`

### Configuration

- Module Config: `Modules/UI/module.json`
- Composer: `Modules/UI/composer.json`
- Service Provider: `Modules/UI/app/Providers/UIServiceProvider.php`

---

## Conclusion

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
# UI Module - Architecture Guide (2025)

> **Last Updated:** 2025-11-19
> **PHPStan Level:** 10
> **Status:** Shared UI Components & Filament Customizations

## Table of Contents

1. [Module Overview](#module-overview)
2. [Key Components](#key-components)
3. [Architecture](#architecture)
4. [Integration Guide](#integration-guide)
5. [Code Quality](#code-quality)

---

## Module Overview

### Primary Purpose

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

## Key Components

### 1. Filament Form Components

#### IconPicker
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

#### OpeningHoursField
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

#### Other Form Components

- **InlineDatePicker** - Calendar date selection
- **LocationSelector** - Geolocation field with map integration
- **RadioIcon/RadioImage/RadioBadge** - Rich selection variants
- **AddressField** - Structured address input with validation

### 2. Filament Table Columns

#### IconStateColumn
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

#### Other Table Columns

- **IconStateGroupColumn** - Grouped state columns
- **IconStateSplitColumn** - Split-view state management
- **SelectStateColumn** - Dropdown-based state transitions
- **GroupColumn** - Column grouping for complex data

### 3. Filament Widgets

#### StatsOverviewWidget / HeroWidget
**File:** `Modules/UI/app/Filament/Widgets/StatsOverviewWidget.php`

Dashboard stat displays:
- Customizable layouts
- Real-time data updates
- Responsive design

#### UserCalendarWidget
**File:** `Modules/UI/app/Filament/Widgets/UserCalendarWidget.php`

Event-driven calendar:
- Dynamic form schemas via Actions
- Event CRUD operations
- Integration with scheduling systems

#### DarkModeSwitcherWidget
**File:** `Modules/UI/app/Filament/Widgets/DarkModeSwitcherWidget.php`

Theme toggle:
- Livewire-powered switching
- User preference persistence
- System preference detection

#### Layout Widgets

- **RowWidget** - Row layout helper
- **GroupWidget** - Widget grouping

### 4. Blocks System (Content Management)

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

### 5. Table Layout System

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

## Architecture

### Integration Patterns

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

### Dependency Structure

```
UI Module
├── Depends on: Xot (base classes, actions, traits)
├── Depends on: User (for user data actions)
├── Depends on: Tenant (multi-tenancy support)
└── Uses: Spatie packages (QueueableAction, ModelStates, LaravelData)
```

### Key Traits & Interfaces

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

### Actions Pattern

**GetAllIconsAction**
- Reflection-based icon extraction
- Factory wrapping
- Safe error handling

**GetAllBlocksAction**
- Dynamic block discovery
- Namespace scanning
- Block registration automation

---

## Integration Guide

### Using Custom Form Components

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

### Using Table Columns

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

### Implementing Table Layout Toggle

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

### Creating Custom Blocks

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

## Code Quality

### Well-Structured Areas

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

### Areas for Improvement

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

### PHPStan Level 10 Compliance

**Current Status:** ✅ Passing PHPStan Level 10

**Key Type Safety Features:**
- Proper generic type annotations
- Type narrowing in state columns
- Safe array access patterns
- Return type declarations throughout

---

## Testing Strategy

### Test Coverage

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

## Documentation Topics

### Priority Topics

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

## Dependencies

### Core Dependencies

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

## Best Practices

### Form Component Development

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

### Widget Development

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

## Recommendations

### Immediate Actions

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

### Long-term Improvements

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

## File Paths Reference

### Key Files

- Icon Picker: `Modules/UI/app/Filament/Forms/Components/IconPicker.php`
- Table Layout Enum: `Modules/UI/app/Enums/TableLayoutEnum.php`
- Icon State Column: `Modules/UI/app/Filament/Tables/Columns/IconStateColumn.php`
- User Calendar Widget: `Modules/UI/app/Filament/Widgets/UserCalendarWidget.php`
- Get All Icons Action: `Modules/UI/app/Actions/GetAllIconsAction.php`
- Table Layout Trait: `Modules/UI/app/Traits/TableLayoutTrait.php`

### Configuration

- Module Config: `Modules/UI/module.json`
- Composer: `Modules/UI/composer.json`
- Service Provider: `Modules/UI/app/Providers/UIServiceProvider.php`

---

## Conclusion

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

## Fonte: `docs/architecture-rules-1.md`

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


---

## Fonte: `docs/architecture-rules.md`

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

4. **Risorse Statiche**
   - Le immagini pubbliche devono essere in `/public_html/images`
   - I file SVG dei componenti devono essere in `Modules/UI/resources/svg`
   - Non utilizzare percorsi hardcoded per le risorse statiche
   - Utilizzare sempre gli helper di Laravel per i percorsi delle risorse

5. **Service Provider**
   - I service provider devono essere in `Modules/[ModuleName]/app/Providers`
   - Ereditare da `XotBaseServiceProvider` per i moduli
   - Non duplicare la registrazione dei componenti già registrati
   - Utilizzare i trait e le interfacce fornite dai service provider base

6. **Componenti UI**
   - Utilizzare sempre i componenti Blade di Filament quando disponibili
   - Non creare componenti personalizzati se esiste già un equivalente Filament
   - Seguire le convenzioni di naming e stile di Filament
   - Utilizzare i componenti Filament per:
     - Avatar
     - Badge
     - Breadcrumbs
     - Button
     - Checkbox
     - Dropdown
     - Fieldset
     - Icon button
     - Input
     - Input wrapper
     - Link
     - Loading indicator
     - Modal
     - Pagination
     - Section
     - Select
     - Tabs

## Struttura del Progetto

### Filament
- Tutte le risorse devono essere in `app/Filament/Resources`
- Utilizzare i trait e le interfacce fornite da Filament
- Seguire le convenzioni di naming di Filament
- Utilizzare i componenti Blade di Filament per l'interfaccia utente

### Folio
- Tutte le pagine devono essere in `resources/views/pages`
- Utilizzare i middleware di Folio
- Seguire le convenzioni di routing di Folio

### Localizzazione
- Utilizzare Laravel Localization per la gestione delle traduzioni
- Non implementare soluzioni personalizzate per la localizzazione
- Seguire le best practices di Laravel Localization

### Risorse Statiche
- `/public_html/images` - Immagini pubbliche
- `Modules/UI/resources/svg` - SVG dei componenti
- `Modules/UI/resources/css` - Stili dei componenti
- `Modules/UI/resources/js` - Script dei componenti

### Service Provider
- `Modules/UI/app/Providers` - Service provider del modulo UI
- `Modules/Xot/app/Providers` - Service provider base
- `app/Providers` - Service provider dell'applicazione

## Best Practices

1. **Filament**
   - Utilizzare i form builder di Filament
   - Utilizzare i table builder di Filament
   - Utilizzare i widget di Filament
   - Localizzare le risorse usando Laravel Localization
   - Utilizzare i componenti Blade di Filament per l'interfaccia utente

2. **Folio**
   - Organizzare le pagine per lingua
   - Utilizzare i componenti Blade
   - Localizzare le pagine usando Laravel Localization

3. **Localizzazione**
   - Utilizzare i file di traduzione in `resources/lang`
   - Utilizzare le funzioni helper di Laravel (`__()`, `trans()`)
   - Non hardcodare testi nelle view

4. **Risorse Statiche**
   - Utilizzare `asset()` per le risorse pubbliche
   - Utilizzare `Vite::asset()` per le risorse compilate
   - Utilizzare i componenti SVG registrati per le icone
   - Non hardcodare percorsi delle risorse

5. **Service Provider**
   - Verificare sempre i service provider esistenti prima di crearne di nuovi
   - Utilizzare l'ereditarietà per estendere le funzionalità
   - Non duplicare la registrazione dei componenti
   - Seguire le convenzioni di naming dei moduli

6. **Componenti UI**
   - Preferire i componenti Filament ai componenti personalizzati
   - Seguire le convenzioni di stile di Filament
   - Utilizzare i componenti Filament per la consistenza dell'interfaccia
   - Documentare eventuali personalizzazioni dei componenti Filament

## Esempi

### ❌ Non Fare

```php
// Non creare controller manualmente
class ExampleController extends Controller
{
    public function index()
    {
        return view('example');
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
<img src="public/images/avatar.png">
<img src="public/images/avatar.png">

// Non duplicare la registrazione dei componenti
Blade::component('ui::components.icon', 'ui.icon');

// Non creare componenti personalizzati se esiste un equivalente Filament
<x-ui.button>Click me</x-ui.button>
```

### ✅ Fare

```php
// Utilizzare Filament per le risorse
class ExampleResource extends Resource
{
    public static function getNavigationLabel(): string
    {
        return __('example.title');
    }
}

// Utilizzare Folio per le pagine
// resources/views/pages/example.blade.php
<x-layout>
    <h1>{{ __('example.title') }}</h1>
</x-layout>

// Utilizzare i middleware di Laravel Localization
Route::middleware(['localize'])->group(function () {
    // Le route verranno gestite da Filament e Folio
});

// Utilizzare gli helper per le risorse
<img src="{{ asset('images/avatar.png') }}">
<x-filament::avatar />

// Ereditare dal service provider base
class UIServiceProvider extends XotBaseServiceProvider
{
    public function boot()
    {
        parent::boot();
        // Aggiungere solo le funzionalità specifiche
    }
}

// Utilizzare i componenti Filament
<x-filament::button>Click me</x-filament::button>
<x-filament::input />
<x-filament::dropdown />
```

## Collegamenti Correlati
- [Documentazione Filament](https://filamentphp.com/docs)
- [Documentazione Folio](https://laravel.com/docs/folio)
- [Documentazione Laravel Localization](https://github.com/mcamara/laravel-localization)
- [Best Practices UI](./UI_BEST_PRACTICES.md)
- [Guida Componenti](./COMPONENTS_GUIDE.md)
- [Componenti Blade Filament](https://filamentphp.com/docs/3.x/support/blade-components/overview)

## Gestione delle Rotte

### Frontoffice (Folio)
- Utilizzare Folio per tutte le rotte del frontoffice
- Le pagine devono essere posizionate in `Themes/One/resources/views/pages/`
- Non creare manualmente rotte in `web.php` o altri file di routing
- Utilizzare la struttura delle cartelle per definire le rotte
- Esempio:
  ```
  /pages/
    ├── auth/
    │   ├── login.blade.php
    │   └── register.blade.php
    ├── profile/
    │   └── show.blade.php
    └── index.blade.php
  ```

### Backoffice (Filament)
- Utilizzare Filament per tutte le rotte di amministrazione
- Non creare manualmente rotte per le funzionalità di amministrazione
- Utilizzare i Resource e le Page di Filament
- Le rotte vengono generate automaticamente da Filament

### Cosa NON Fare
❌ Non creare manualmente rotte in `web.php`
❌ Non definire rotte personalizzate per funzionalità già gestite da Filament
❌ Non utilizzare controller tradizionali per il frontoffice
❌ Non mescolare approcci diversi per la stessa funzionalità

### Cosa Fare
✅ Utilizzare Folio per il frontoffice
✅ Utilizzare Filament per il backoffice
✅ Seguire la struttura delle cartelle per definire le rotte
✅ Mantenere la separazione tra frontoffice e backoffice

## Layout e Struttura

### Layout Frontoffice
- Utilizzare `x-layouts.main` per le pagine del frontoffice
- Non utilizzare i layout di Filament (`filament::layouts.*`) nel frontoffice
- I layout devono essere in `Themes/One/resources/views/components/layouts/`
- Struttura standard:
  ```
  /layouts/
    ├── main.blade.php      # Layout principale
    ├── app.blade.php       # Layout applicazione
    └── guest.blade.php     # Layout per utenti non autenticati
  ```

### Layout Backoffice
- Utilizzare i layout di Filament per il backoffice
- Non mescolare layout frontoffice e backoffice
- Seguire le convenzioni di Filament per i layout

### Cosa NON Fare
❌ Non utilizzare `filament::layouts.*` nel frontoffice
❌ Non creare layout personalizzati se non necessario
❌ Non mescolare approcci diversi per lo stesso scopo

### Cosa Fare
✅ Utilizzare `x-layouts.main` per il frontoffice
✅ Utilizzare i layout Filament per il backoffice
✅ Mantenere la separazione tra frontoffice e backoffice

## Volt e Folio

### Volt
- Utilizzare la direttiva `@volt` per i componenti Volt in Folio
- Struttura standard per i componenti Volt:
  ```blade
  @volt('component.name')
  <?php
  use function Livewire\Volt\{state, mount};

  state([
      'property' => null,
  ]);

  $action = function () {
      // Logica dell'azione
  };
  ?>

  <div>
      <!-- Template del componente -->
  </div>
  @endvolt
  ```

### Folio
- Utilizzare Folio per le pagine del frontoffice
- Struttura standard per le pagine Folio:
  ```blade
  <?php
  use function Laravel\Folio\{middleware, name};
  use function Livewire\Volt\{state, mount};

  middleware(['auth']);
  name('page.name');

  state([
      'property' => null,
  ]);
  ?>

  <x-layouts.main>
      <!-- Contenuto della pagina -->
  </x-layouts.main>
  ```

### Best Practices
- Mantenere la separazione tra logica e presentazione
- Utilizzare state per la gestione dello stato
- Documentare le azioni e gli stati
- Testare i componenti in isolamento

### Cosa NON fare
- ❌ Omettere la direttiva `@volt` nei componenti Volt
- ❌ Mischiare logica di business con la presentazione
- ❌ Duplicare stati tra componenti
- ❌ Ignorare la gestione degli errori

### Cosa fare
- ✅ Utilizzare la direttiva `@volt` per i componenti Volt
- ✅ Seguire la struttura standard per i componenti
- ✅ Gestire correttamente gli stati e le azioni
- ✅ Implementare la gestione degli errori
- ✅ Testare i componenti

## Traduzioni

### Struttura
- Utilizzare il namespace `auth.` per le traduzioni relative all'autenticazione
- Organizzare le traduzioni per contesto:
  ```
  auth/
    ├── login/
    │   ├── title
    │   ├── email
    │   ├── password
    │   ├── remember_me
    │   ├── forgot_password
    │   ├── submit
    │   └── link
    ├── register/
    │   ├── title
    │   ├── email
    │   ├── password
    │   ├── confirm_password
    │   ├── submit
    │   └── link
    ├── logout/
    │   ├── title
    │   ├── confirm_message
    │   ├── success_title
    │   ├── success_message
    │   ├── error_title
    │   ├── error_message
    │   ├── confirm_button
    │   ├── cancel_button
    │   ├── back_to_home
    │   └── try_again
    └── user_dropdown/
        ├── manage_account
        ├── profile
        ├── settings
        └── logout
  ```

### Best Practices
- Utilizzare chiavi di traduzione semantiche
- Mantenere la coerenza nella struttura
- Documentare le traduzioni
- Testare in tutte le lingue supportate

### Cosa NON fare
- ❌ Hardcodare testi nelle view
- ❌ Duplicare chiavi di traduzione
- ❌ Utilizzare chiavi non semantiche
- ❌ Ignorare il supporto multilingua

### Cosa fare
- ✅ Utilizzare il namespace appropriato
- ✅ Seguire la struttura standard
- ✅ Documentare le traduzioni
- ✅ Testare in tutte le lingue

## Gestione dell'Autenticazione

### Componenti
- Utilizzare `x-blocks.navigation.user-dropdown` per utenti autenticati
- Utilizzare `x-blocks.navigation.login-buttons` per utenti non autenticati
- Struttura standard:
  ```blade
  @auth
      <x-blocks.navigation.user-dropdown :user="auth()->user()" />
  @else
      <x-blocks.navigation.login-buttons />
  @endauth
  ```

### Best Practices
- Mantenere la separazione tra stati autenticati e non
- Utilizzare i componenti appropriati
- Gestire correttamente le traduzioni
- Supportare il tema scuro

### Cosa NON fare
- ❌ Mischiare stati autenticati e non
- ❌ Duplicare logica di autenticazione
- ❌ Ignorare le traduzioni
- ❌ Ignorare il supporto per il tema scuro

### Cosa fare
- ✅ Utilizzare i componenti appropriati
- ✅ Seguire la struttura standard
- ✅ Gestire correttamente le traduzioni
- ✅ Testare in entrambi gli stati

## Regole di Navigazione

### Gestione degli Stati di Autenticazione

1. **Componenti di Navigazione**:
   - Utilizzare `@auth` e `@else` per gestire gli stati di autenticazione
   - Passare l'utente autenticato ai componenti che lo richiedono
   - Utilizzare le traduzioni per tutti i testi

2. **Struttura**:
   - Desktop: Menu principale e dropdown utente
   - Mobile: Menu responsive con opzioni di autenticazione
   - Mantenere la coerenza tra desktop e mobile

3. **Traduzioni**:
   - Utilizzare le chiavi di traduzione standard:
     - `auth.user_dropdown.*` per il dropdown utente
     - `auth.login.*` per il login
     - `auth.register.*` per la registrazione

4. **Cosa NON Fare**:
   - Non mescolare componenti Filament con componenti front office
   - Non hardcodare testi
   - Non duplicare la logica di autenticazione

5. **Cosa Fare**:
   - Utilizzare i componenti responsive appropriati
   - Mantenere la coerenza con il tema dark/light
   - Gestire correttamente il logout con CSRF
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

4. **Risorse Statiche**
   - Le immagini pubbliche devono essere in `/public_html/images`
   - I file SVG dei componenti devono essere in `Modules/UI/resources/svg`
   - Non utilizzare percorsi hardcoded per le risorse statiche
   - Utilizzare sempre gli helper di Laravel per i percorsi delle risorse

5. **Service Provider**
   - I service provider devono essere in `Modules/[ModuleName]/app/Providers`
   - Ereditare da `XotBaseServiceProvider` per i moduli
   - Non duplicare la registrazione dei componenti già registrati
   - Utilizzare i trait e le interfacce fornite dai service provider base

6. **Componenti UI**
   - Utilizzare sempre i componenti Blade di Filament quando disponibili
   - Non creare componenti personalizzati se esiste già un equivalente Filament
   - Seguire le convenzioni di naming e stile di Filament
   - Utilizzare i componenti Filament per:
     - Avatar
     - Badge
     - Breadcrumbs
     - Button
     - Checkbox
     - Dropdown
     - Fieldset
     - Icon button
     - Input
     - Input wrapper
     - Link
     - Loading indicator
     - Modal
     - Pagination
     - Section
     - Select
     - Tabs

## Struttura del Progetto

### Filament
- Tutte le risorse devono essere in `app/Filament/Resources`
- Utilizzare i trait e le interfacce fornite da Filament
- Seguire le convenzioni di naming di Filament
- Utilizzare i componenti Blade di Filament per l'interfaccia utente

### Folio
- Tutte le pagine devono essere in `resources/views/pages`
- Utilizzare i middleware di Folio
- Seguire le convenzioni di routing di Folio

### Localizzazione
- Utilizzare Laravel Localization per la gestione delle traduzioni
- Non implementare soluzioni personalizzate per la localizzazione
- Seguire le best practices di Laravel Localization

### Risorse Statiche
- `/public_html/images` - Immagini pubbliche
- `Modules/UI/resources/svg` - SVG dei componenti
- `Modules/UI/resources/css` - Stili dei componenti
- `Modules/UI/resources/js` - Script dei componenti

### Service Provider
- `Modules/UI/app/Providers` - Service provider del modulo UI
- `Modules/Xot/app/Providers` - Service provider base
- `app/Providers` - Service provider dell'applicazione

## Best Practices

1. **Filament**
   - Utilizzare i form builder di Filament
   - Utilizzare i table builder di Filament
   - Utilizzare i widget di Filament
   - Localizzare le risorse usando Laravel Localization
   - Utilizzare i componenti Blade di Filament per l'interfaccia utente

2. **Folio**
   - Organizzare le pagine per lingua
   - Utilizzare i componenti Blade
   - Localizzare le pagine usando Laravel Localization

3. **Localizzazione**
   - Utilizzare i file di traduzione in `resources/lang`
   - Utilizzare le funzioni helper di Laravel (`__()`, `trans()`)
   - Non hardcodare testi nelle view

4. **Risorse Statiche**
   - Utilizzare `asset()` per le risorse pubbliche
   - Utilizzare `Vite::asset()` per le risorse compilate
   - Utilizzare i componenti SVG registrati per le icone
   - Non hardcodare percorsi delle risorse

5. **Service Provider**
   - Verificare sempre i service provider esistenti prima di crearne di nuovi
   - Utilizzare l'ereditarietà per estendere le funzionalità
   - Non duplicare la registrazione dei componenti
   - Seguire le convenzioni di naming dei moduli

6. **Componenti UI**
   - Preferire i componenti Filament ai componenti personalizzati
   - Seguire le convenzioni di stile di Filament
   - Utilizzare i componenti Filament per la consistenza dell'interfaccia
   - Documentare eventuali personalizzazioni dei componenti Filament

## Esempi

### ❌ Non Fare

```php
// Non creare controller manualmente
class ExampleController extends Controller
{
    public function index()
    {
        return view('example');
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
<img src="public/images/avatar.png">

// Non duplicare la registrazione dei componenti
Blade::component('ui::components.icon', 'ui.icon');

// Non creare componenti personalizzati se esiste un equivalente Filament
<x-ui.button>Click me</x-ui.button>
```

### ✅ Fare

```php
// Utilizzare Filament per le risorse
class ExampleResource extends Resource
{
    public static function getNavigationLabel(): string
    {
        return __('example.title');
    }
}

// Utilizzare Folio per le pagine
// resources/views/pages/example.blade.php
<x-layout>
    <h1>{{ __('example.title') }}</h1>
</x-layout>

// Utilizzare i middleware di Laravel Localization
Route::middleware(['localize'])->group(function () {
    // Le route verranno gestite da Filament e Folio
});

// Utilizzare gli helper per le risorse
<img src="{{ asset('images/avatar.png') }}">
<x-filament::avatar />

// Ereditare dal service provider base
class UIServiceProvider extends XotBaseServiceProvider
{
    public function boot()
    {
        parent::boot();
        // Aggiungere solo le funzionalità specifiche
    }
}

// Utilizzare i componenti Filament
<x-filament::button>Click me</x-filament::button>
<x-filament::input />
<x-filament::dropdown />
```

## Collegamenti Correlati
- [Documentazione Filament](https://filamentphp.com/docs)
- [Documentazione Folio](https://laravel.com/docs/folio)
- [Documentazione Laravel Localization](https://github.com/mcamara/laravel-localization)
- [Best Practices UI](./UI_BEST_PRACTICES.md)
- [Guida Componenti](./COMPONENTS_GUIDE.md)
- [Componenti Blade Filament](https://filamentphp.com/docs/3.x/support/blade-components/overview)

## Gestione delle Rotte

### Frontoffice (Folio)
- Utilizzare Folio per tutte le rotte del frontoffice
- Le pagine devono essere posizionate in `Themes/One/resources/views/pages/`
- Non creare manualmente rotte in `web.php` o altri file di routing
- Utilizzare la struttura delle cartelle per definire le rotte
- Esempio:
  ```
  /pages/
    ├── auth/
    │   ├── login.blade.php
    │   └── register.blade.php
    ├── profile/
    │   └── show.blade.php
    └── index.blade.php
  ```

### Backoffice (Filament)
- Utilizzare Filament per tutte le rotte di amministrazione
- Non creare manualmente rotte per le funzionalità di amministrazione
- Utilizzare i Resource e le Page di Filament
- Le rotte vengono generate automaticamente da Filament

### Cosa NON Fare
❌ Non creare manualmente rotte in `web.php`
❌ Non definire rotte personalizzate per funzionalità già gestite da Filament
❌ Non utilizzare controller tradizionali per il frontoffice
❌ Non mescolare approcci diversi per la stessa funzionalità

### Cosa Fare
✅ Utilizzare Folio per il frontoffice
✅ Utilizzare Filament per il backoffice
✅ Seguire la struttura delle cartelle per definire le rotte
✅ Mantenere la separazione tra frontoffice e backoffice

## Layout e Struttura

### Layout Frontoffice
- Utilizzare `x-layouts.main` per le pagine del frontoffice
- Non utilizzare i layout di Filament (`filament::layouts.*`) nel frontoffice
- I layout devono essere in `Themes/One/resources/views/components/layouts/`
- Struttura standard:
  ```
  /layouts/
    ├── main.blade.php      # Layout principale
    ├── app.blade.php       # Layout applicazione
    └── guest.blade.php     # Layout per utenti non autenticati
  ```

### Layout Backoffice
- Utilizzare i layout di Filament per il backoffice
- Non mescolare layout frontoffice e backoffice
- Seguire le convenzioni di Filament per i layout

### Cosa NON Fare
❌ Non utilizzare `filament::layouts.*` nel frontoffice
❌ Non creare layout personalizzati se non necessario
❌ Non mescolare approcci diversi per lo stesso scopo

### Cosa Fare
✅ Utilizzare `x-layouts.main` per il frontoffice
✅ Utilizzare i layout Filament per il backoffice
✅ Mantenere la separazione tra frontoffice e backoffice

## Volt e Folio

### Volt
- Utilizzare la direttiva `@volt` per i componenti Volt in Folio
- Struttura standard per i componenti Volt:
  ```blade
  @volt('component.name')
  <?php
  use function Livewire\Volt\{state, mount};

  state([
      'property' => null,
  ]);

  $action = function () {
      // Logica dell'azione
  };
  ?>

  <div>
      <!-- Template del componente -->
  </div>
  @endvolt
  ```

### Folio
- Utilizzare Folio per le pagine del frontoffice
- Struttura standard per le pagine Folio:
  ```blade
  <?php
  use function Laravel\Folio\{middleware, name};
  use function Livewire\Volt\{state, mount};

  middleware(['auth']);
  name('page.name');

  state([
      'property' => null,
  ]);
  ?>

  <x-layouts.main>
      <!-- Contenuto della pagina -->
  </x-layouts.main>
  ```

### Best Practices
- Mantenere la separazione tra logica e presentazione
- Utilizzare state per la gestione dello stato
- Documentare le azioni e gli stati
- Testare i componenti in isolamento

### Cosa NON fare
- ❌ Omettere la direttiva `@volt` nei componenti Volt
- ❌ Mischiare logica di business con la presentazione
- ❌ Duplicare stati tra componenti
- ❌ Ignorare la gestione degli errori

### Cosa fare
- ✅ Utilizzare la direttiva `@volt` per i componenti Volt
- ✅ Seguire la struttura standard per i componenti
- ✅ Gestire correttamente gli stati e le azioni
- ✅ Implementare la gestione degli errori
- ✅ Testare i componenti

## Traduzioni

### Struttura
- Utilizzare il namespace `auth.` per le traduzioni relative all'autenticazione
- Organizzare le traduzioni per contesto:
  ```
  auth/
    ├── login/
    │   ├── title
    │   ├── email
    │   ├── password
    │   ├── remember_me
    │   ├── forgot_password
    │   ├── submit
    │   └── link
    ├── register/
    │   ├── title
    │   ├── email
    │   ├── password
    │   ├── confirm_password
    │   ├── submit
    │   └── link
    ├── logout/
    │   ├── title
    │   ├── confirm_message
    │   ├── success_title
    │   ├── success_message
    │   ├── error_title
    │   ├── error_message
    │   ├── confirm_button
    │   ├── cancel_button
    │   ├── back_to_home
    │   └── try_again
    └── user_dropdown/
        ├── manage_account
        ├── profile
        ├── settings
        └── logout
  ```

### Best Practices
- Utilizzare chiavi di traduzione semantiche
- Mantenere la coerenza nella struttura
- Documentare le traduzioni
- Testare in tutte le lingue supportate

### Cosa NON fare
- ❌ Hardcodare testi nelle view
- ❌ Duplicare chiavi di traduzione
- ❌ Utilizzare chiavi non semantiche
- ❌ Ignorare il supporto multilingua

### Cosa fare
- ✅ Utilizzare il namespace appropriato
- ✅ Seguire la struttura standard
- ✅ Documentare le traduzioni
- ✅ Testare in tutte le lingue

## Gestione dell'Autenticazione

### Componenti
- Utilizzare `x-blocks.navigation.user-dropdown` per utenti autenticati
- Utilizzare `x-blocks.navigation.login-buttons` per utenti non autenticati
- Struttura standard:
  ```blade
  @auth
      <x-blocks.navigation.user-dropdown :user="auth()->user()" />
  @else
      <x-blocks.navigation.login-buttons />
  @endauth
  ```

### Best Practices
- Mantenere la separazione tra stati autenticati e non
- Utilizzare i componenti appropriati
- Gestire correttamente le traduzioni
- Supportare il tema scuro

### Cosa NON fare
- ❌ Mischiare stati autenticati e non
- ❌ Duplicare logica di autenticazione
- ❌ Ignorare le traduzioni
- ❌ Ignorare il supporto per il tema scuro

### Cosa fare
- ✅ Utilizzare i componenti appropriati
- ✅ Seguire la struttura standard
- ✅ Gestire correttamente le traduzioni
- ✅ Testare in entrambi gli stati

## Regole di Navigazione

### Gestione degli Stati di Autenticazione

1. **Componenti di Navigazione**:
   - Utilizzare `@auth` e `@else` per gestire gli stati di autenticazione
   - Passare l'utente autenticato ai componenti che lo richiedono
   - Utilizzare le traduzioni per tutti i testi

2. **Struttura**:
   - Desktop: Menu principale e dropdown utente
   - Mobile: Menu responsive con opzioni di autenticazione
   - Mantenere la coerenza tra desktop e mobile

3. **Traduzioni**:
   - Utilizzare le chiavi di traduzione standard:
     - `auth.user_dropdown.*` per il dropdown utente
     - `auth.login.*` per il login
     - `auth.register.*` per la registrazione

4. **Cosa NON Fare**:
   - Non mescolare componenti Filament con componenti front office
   - Non hardcodare testi
   - Non duplicare la logica di autenticazione

5. **Cosa Fare**:
   - Utilizzare i componenti responsive appropriati
   - Mantenere la coerenza con il tema dark/light
   - Gestire correttamente il logout con CSRF


---

## Fonte: `docs/architecture.md`

# UI Module - Architecture Guide (2025)

> **Last Updated:** 2025-11-19
> **PHPStan Level:** 10
> **Status:** Shared UI Components & Filament Customizations

## Table of Contents

1. [Module Overview](#module-overview)
2. [Key Components](#key-components)
3. [Architecture](#architecture)
4. [Integration Guide](#integration-guide)
5. [Code Quality](#code-quality)

---

## Module Overview

### Primary Purpose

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

## Key Components

### 1. Filament Form Components

#### IconPicker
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

#### OpeningHoursField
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

#### Other Form Components

- **InlineDatePicker** - Calendar date selection
- **LocationSelector** - Geolocation field with map integration
- **RadioIcon/RadioImage/RadioBadge** - Rich selection variants
- **AddressField** - Structured address input with validation

### 2. Filament Table Columns

#### IconStateColumn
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

#### Other Table Columns

- **IconStateGroupColumn** - Grouped state columns
- **IconStateSplitColumn** - Split-view state management
- **SelectStateColumn** - Dropdown-based state transitions
- **GroupColumn** - Column grouping for complex data

### 3. Filament Widgets

#### StatsOverviewWidget / HeroWidget
**File:** `Modules/UI/app/Filament/Widgets/StatsOverviewWidget.php`

Dashboard stat displays:
- Customizable layouts
- Real-time data updates
- Responsive design

#### UserCalendarWidget
**File:** `Modules/UI/app/Filament/Widgets/UserCalendarWidget.php`

Event-driven calendar:
- Dynamic form schemas via Actions
- Event CRUD operations
- Integration with scheduling systems

#### DarkModeSwitcherWidget
**File:** `Modules/UI/app/Filament/Widgets/DarkModeSwitcherWidget.php`

Theme toggle:
- Livewire-powered switching
- User preference persistence
- System preference detection

#### Layout Widgets

- **RowWidget** - Row layout helper
- **GroupWidget** - Widget grouping

### 4. Blocks System (Content Management)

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

### 5. Table Layout System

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

## Architecture

### Integration Patterns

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

### Dependency Structure

```
UI Module
├── Depends on: Xot (base classes, actions, traits)
├── Depends on: User (for user data actions)
├── Depends on: Tenant (multi-tenancy support)
└── Uses: Spatie packages (QueueableAction, ModelStates, LaravelData)
```

### Key Traits & Interfaces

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

### Actions Pattern

**GetAllIconsAction**
- Reflection-based icon extraction
- Factory wrapping
- Safe error handling

**GetAllBlocksAction**
- Dynamic block discovery
- Namespace scanning
- Block registration automation

---

## Integration Guide

### Using Custom Form Components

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

### Using Table Columns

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

### Implementing Table Layout Toggle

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

### Creating Custom Blocks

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

## Code Quality

### Well-Structured Areas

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

### Areas for Improvement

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

### PHPStan Level 10 Compliance

**Current Status:** ✅ Passing PHPStan Level 10

**Key Type Safety Features:**
- Proper generic type annotations
- Type narrowing in state columns
- Safe array access patterns
- Return type declarations throughout

---

## Testing Strategy

### Test Coverage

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

## Documentation Topics

### Priority Topics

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

## Dependencies

### Core Dependencies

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

## Best Practices

### Form Component Development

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

### Widget Development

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

## Recommendations

### Immediate Actions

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

### Long-term Improvements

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

## File Paths Reference

### Key Files

- Icon Picker: `Modules/UI/app/Filament/Forms/Components/IconPicker.php`
- Table Layout Enum: `Modules/UI/app/Enums/TableLayoutEnum.php`
- Icon State Column: `Modules/UI/app/Filament/Tables/Columns/IconStateColumn.php`
- User Calendar Widget: `Modules/UI/app/Filament/Widgets/UserCalendarWidget.php`
- Get All Icons Action: `Modules/UI/app/Actions/GetAllIconsAction.php`
- Table Layout Trait: `Modules/UI/app/Traits/TableLayoutTrait.php`

### Configuration

- Module Config: `Modules/UI/module.json`
- Composer: `Modules/UI/composer.json`
- Service Provider: `Modules/UI/app/Providers/UIServiceProvider.php`

---

## Conclusion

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

## Fonte: `docs/architecture_rules.md`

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

4. **Risorse Statiche**
   - Le immagini pubbliche devono essere in `/public_html/images`
   - I file SVG dei componenti devono essere in `Modules/UI/resources/svg`
   - Non utilizzare percorsi hardcoded per le risorse statiche
   - Utilizzare sempre gli helper di Laravel per i percorsi delle risorse

5. **Service Provider**
   - I service provider devono essere in `Modules/[ModuleName]/app/Providers`
   - Ereditare da `XotBaseServiceProvider` per i moduli
   - Non duplicare la registrazione dei componenti già registrati
   - Utilizzare i trait e le interfacce fornite dai service provider base

6. **Componenti UI**
   - Utilizzare sempre i componenti Blade di Filament quando disponibili
   - Non creare componenti personalizzati se esiste già un equivalente Filament
   - Seguire le convenzioni di naming e stile di Filament
   - Utilizzare i componenti Filament per:
     - Avatar
     - Badge
     - Breadcrumbs
     - Button
     - Checkbox
     - Dropdown
     - Fieldset
     - Icon button
     - Input
     - Input wrapper
     - Link
     - Loading indicator
     - Modal
     - Pagination
     - Section
     - Select
     - Tabs

## Struttura del Progetto

### Filament
- Tutte le risorse devono essere in `app/Filament/Resources`
- Utilizzare i trait e le interfacce fornite da Filament
- Seguire le convenzioni di naming di Filament
- Utilizzare i componenti Blade di Filament per l'interfaccia utente

### Folio
- Tutte le pagine devono essere in `resources/views/pages`
- Utilizzare i middleware di Folio
- Seguire le convenzioni di routing di Folio

### Localizzazione
- Utilizzare Laravel Localization per la gestione delle traduzioni
- Non implementare soluzioni personalizzate per la localizzazione
- Seguire le best practices di Laravel Localization

### Risorse Statiche
- `/public_html/images` - Immagini pubbliche
- `Modules/UI/resources/svg` - SVG dei componenti
- `Modules/UI/resources/css` - Stili dei componenti
- `Modules/UI/resources/js` - Script dei componenti

### Service Provider
- `Modules/UI/app/Providers` - Service provider del modulo UI
- `Modules/Xot/app/Providers` - Service provider base
- `app/Providers` - Service provider dell'applicazione

## Best Practices

1. **Filament**
   - Utilizzare i form builder di Filament
   - Utilizzare i table builder di Filament
   - Utilizzare i widget di Filament
   - Localizzare le risorse usando Laravel Localization
   - Utilizzare i componenti Blade di Filament per l'interfaccia utente

2. **Folio**
   - Organizzare le pagine per lingua
   - Utilizzare i componenti Blade
   - Localizzare le pagine usando Laravel Localization

3. **Localizzazione**
   - Utilizzare i file di traduzione in `resources/lang`
   - Utilizzare le funzioni helper di Laravel (`__()`, `trans()`)
   - Non hardcodare testi nelle view

4. **Risorse Statiche**
   - Utilizzare `asset()` per le risorse pubbliche
   - Utilizzare `Vite::asset()` per le risorse compilate
   - Utilizzare i componenti SVG registrati per le icone
   - Non hardcodare percorsi delle risorse

5. **Service Provider**
   - Verificare sempre i service provider esistenti prima di crearne di nuovi
   - Utilizzare l'ereditarietà per estendere le funzionalità
   - Non duplicare la registrazione dei componenti
   - Seguire le convenzioni di naming dei moduli

6. **Componenti UI**
   - Preferire i componenti Filament ai componenti personalizzati
   - Seguire le convenzioni di stile di Filament
   - Utilizzare i componenti Filament per la consistenza dell'interfaccia
   - Documentare eventuali personalizzazioni dei componenti Filament

## Esempi

### ❌ Non Fare

```php
// Non creare controller manualmente
class ExampleController extends Controller
{
    public function index()
    {
        return view('example');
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
<img src="/var/www/html/saluteora/laravel/public/images/avatar.png">

// Non duplicare la registrazione dei componenti
Blade::component('ui::components.icon', 'ui.icon');

// Non creare componenti personalizzati se esiste un equivalente Filament
<x-ui.button>Click me</x-ui.button>
```

### ✅ Fare

```php
// Utilizzare Filament per le risorse
class ExampleResource extends Resource
{
    public static function getNavigationLabel(): string
    {
        return __('example.title');
    }
}

// Utilizzare Folio per le pagine
// resources/views/pages/example.blade.php
<x-layout>
    <h1>{{ __('example.title') }}</h1>
</x-layout>

// Utilizzare i middleware di Laravel Localization
Route::middleware(['localize'])->group(function () {
    // Le route verranno gestite da Filament e Folio
});

// Utilizzare gli helper per le risorse
<img src="{{ asset('images/avatar.png') }}">
<x-filament::avatar />

// Ereditare dal service provider base
class UIServiceProvider extends XotBaseServiceProvider
{
    public function boot()
    {
        parent::boot();
        // Aggiungere solo le funzionalità specifiche
    }
}

// Utilizzare i componenti Filament
<x-filament::button>Click me</x-filament::button>
<x-filament::input />
<x-filament::dropdown />
```

## Collegamenti Correlati
- [Documentazione Filament](https://filamentphp.com/docs)
- [Documentazione Folio](https://laravel.com/docs/folio)
- [Documentazione Laravel Localization](https://github.com/mcamara/laravel-localization)
- [Best Practices UI](./UI_BEST_PRACTICES.md)
- [Guida Componenti](./COMPONENTS_GUIDE.md)
- [Componenti Blade Filament](https://filamentphp.com/docs/3.x/support/blade-components/overview)

## Gestione delle Rotte

### Frontoffice (Folio)
- Utilizzare Folio per tutte le rotte del frontoffice
- Le pagine devono essere posizionate in `Themes/One/resources/views/pages/`
- Non creare manualmente rotte in `web.php` o altri file di routing
- Utilizzare la struttura delle cartelle per definire le rotte
- Esempio:
  ```
  /pages/
    ├── auth/
    │   ├── login.blade.php
    │   └── register.blade.php
    ├── profile/
    │   └── show.blade.php
    └── index.blade.php
  ```

### Backoffice (Filament)
- Utilizzare Filament per tutte le rotte di amministrazione
- Non creare manualmente rotte per le funzionalità di amministrazione
- Utilizzare i Resource e le Page di Filament
- Le rotte vengono generate automaticamente da Filament

### Cosa NON Fare
❌ Non creare manualmente rotte in `web.php`
❌ Non definire rotte personalizzate per funzionalità già gestite da Filament
❌ Non utilizzare controller tradizionali per il frontoffice
❌ Non mescolare approcci diversi per la stessa funzionalità

### Cosa Fare
✅ Utilizzare Folio per il frontoffice
✅ Utilizzare Filament per il backoffice
✅ Seguire la struttura delle cartelle per definire le rotte
✅ Mantenere la separazione tra frontoffice e backoffice

## Layout e Struttura

### Layout Frontoffice
- Utilizzare `x-layouts.main` per le pagine del frontoffice
- Non utilizzare i layout di Filament (`filament::layouts.*`) nel frontoffice
- I layout devono essere in `Themes/One/resources/views/components/layouts/`
- Struttura standard:
  ```
  /layouts/
    ├── main.blade.php      # Layout principale
    ├── app.blade.php       # Layout applicazione
    └── guest.blade.php     # Layout per utenti non autenticati
  ```

### Layout Backoffice
- Utilizzare i layout di Filament per il backoffice
- Non mescolare layout frontoffice e backoffice
- Seguire le convenzioni di Filament per i layout

### Cosa NON Fare
❌ Non utilizzare `filament::layouts.*` nel frontoffice
❌ Non creare layout personalizzati se non necessario
❌ Non mescolare approcci diversi per lo stesso scopo

### Cosa Fare
✅ Utilizzare `x-layouts.main` per il frontoffice
✅ Utilizzare i layout Filament per il backoffice
✅ Mantenere la separazione tra frontoffice e backoffice

## Volt e Folio

### Volt
- Utilizzare la direttiva `@volt` per i componenti Volt in Folio
- Struttura standard per i componenti Volt:
  ```blade
  @volt('component.name')
  <?php
  use function Livewire\Volt\{state, mount};
  
  state([
      'property' => null,
  ]);
  
  $action = function () {
      // Logica dell'azione
  };
  ?>
  
  <div>
      <!-- Template del componente -->
  </div>
  @endvolt
  ```

### Folio
- Utilizzare Folio per le pagine del frontoffice
- Struttura standard per le pagine Folio:
  ```blade
  <?php
  use function Laravel\Folio\{middleware, name};
  use function Livewire\Volt\{state, mount};
  
  middleware(['auth']);
  name('page.name');
  
  state([
      'property' => null,
  ]);
  ?>
  
  <x-layouts.main>
      <!-- Contenuto della pagina -->
  </x-layouts.main>
  ```

### Best Practices
- Mantenere la separazione tra logica e presentazione
- Utilizzare state per la gestione dello stato
- Documentare le azioni e gli stati
- Testare i componenti in isolamento

### Cosa NON fare
- ❌ Omettere la direttiva `@volt` nei componenti Volt
- ❌ Mischiare logica di business con la presentazione
- ❌ Duplicare stati tra componenti
- ❌ Ignorare la gestione degli errori

### Cosa fare
- ✅ Utilizzare la direttiva `@volt` per i componenti Volt
- ✅ Seguire la struttura standard per i componenti
- ✅ Gestire correttamente gli stati e le azioni
- ✅ Implementare la gestione degli errori
- ✅ Testare i componenti

## Traduzioni

### Struttura
- Utilizzare il namespace `auth.` per le traduzioni relative all'autenticazione
- Organizzare le traduzioni per contesto:
  ```
  auth/
    ├── login/
    │   ├── title
    │   ├── email
    │   ├── password
    │   ├── remember_me
    │   ├── forgot_password
    │   ├── submit
    │   └── link
    ├── register/
    │   ├── title
    │   ├── email
    │   ├── password
    │   ├── confirm_password
    │   ├── submit
    │   └── link
    ├── logout/
    │   ├── title
    │   ├── confirm_message
    │   ├── success_title
    │   ├── success_message
    │   ├── error_title
    │   ├── error_message
    │   ├── confirm_button
    │   ├── cancel_button
    │   ├── back_to_home
    │   └── try_again
    └── user_dropdown/
        ├── manage_account
        ├── profile
        ├── settings
        └── logout
  ```

### Best Practices
- Utilizzare chiavi di traduzione semantiche
- Mantenere la coerenza nella struttura
- Documentare le traduzioni
- Testare in tutte le lingue supportate

### Cosa NON fare
- ❌ Hardcodare testi nelle view
- ❌ Duplicare chiavi di traduzione
- ❌ Utilizzare chiavi non semantiche
- ❌ Ignorare il supporto multilingua

### Cosa fare
- ✅ Utilizzare il namespace appropriato
- ✅ Seguire la struttura standard
- ✅ Documentare le traduzioni
- ✅ Testare in tutte le lingue

## Gestione dell'Autenticazione

### Componenti
- Utilizzare `x-blocks.navigation.user-dropdown` per utenti autenticati
- Utilizzare `x-blocks.navigation.login-buttons` per utenti non autenticati
- Struttura standard:
  ```blade
  @auth
      <x-blocks.navigation.user-dropdown :user="auth()->user()" />
  @else
      <x-blocks.navigation.login-buttons />
  @endauth
  ```

### Best Practices
- Mantenere la separazione tra stati autenticati e non
- Utilizzare i componenti appropriati
- Gestire correttamente le traduzioni
- Supportare il tema scuro

### Cosa NON fare
- ❌ Mischiare stati autenticati e non
- ❌ Duplicare logica di autenticazione
- ❌ Ignorare le traduzioni
- ❌ Ignorare il supporto per il tema scuro

### Cosa fare
- ✅ Utilizzare i componenti appropriati
- ✅ Seguire la struttura standard
- ✅ Gestire correttamente le traduzioni
- ✅ Testare in entrambi gli stati

## Regole di Navigazione

### Gestione degli Stati di Autenticazione

1. **Componenti di Navigazione**:
   - Utilizzare `@auth` e `@else` per gestire gli stati di autenticazione
   - Passare l'utente autenticato ai componenti che lo richiedono
   - Utilizzare le traduzioni per tutti i testi

2. **Struttura**:
   - Desktop: Menu principale e dropdown utente
   - Mobile: Menu responsive con opzioni di autenticazione
   - Mantenere la coerenza tra desktop e mobile

3. **Traduzioni**:
   - Utilizzare le chiavi di traduzione standard:
     - `auth.user_dropdown.*` per il dropdown utente
     - `auth.login.*` per il login
     - `auth.register.*` per la registrazione

4. **Cosa NON Fare**:
   - Non mescolare componenti Filament con componenti front office
   - Non hardcodare testi
   - Non duplicare la logica di autenticazione

5. **Cosa Fare**:
   - Utilizzare i componenti responsive appropriati
   - Mantenere la coerenza con il tema dark/light
   - Gestire correttamente il logout con CSRF


---

## Fonte: `docs/archive/convenzioni-naming-campi-1.md`

# Convenzioni di Naming dei Campi

## Collegamenti Bidirezionali
- [Best Practices UI](domain-02.md)
- [Errori Comuni UI](domain-06.md)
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
```

### ✅ FARE - Caso 2: Campo Unico
```php
TextInput::make('full_name')   // ✅ Chiaro: nome completo (nome + cognome)
```

## Motivazioni

1. **Standardizzazione**:
   - `first_name` e `last_name` sono standard internazionali per campi separati
   - `full_name` è lo standard per il nome completo in un unico campo
   - Facilita l'integrazione con API esterne
   - Migliora la compatibilità con sistemi di terze parti

2. **Chiarezza Semantica**:
   - `first_name`: indica chiaramente il nome di battesimo
   - `last_name`: indica chiaramente il cognome
   - `full_name`: indica chiaramente che contiene nome e cognome insieme
   - Evita ambiguità in contesti multilingua

3. **Consistenza del Database**:
   - Facilita le query SQL
   - Migliora la leggibilità del database
   - Standardizza le relazioni tra tabelle

4. **Validazione e Formattazione**:
   - Permette validazioni specifiche per tipo di nome
   - Facilita la formattazione corretta
   - Migliora la gestione dei casi speciali

## Best Practices

1. **Naming**:
   - Usare `first_name` per il nome quando separato
   - Usare `last_name` per il cognome quando separato
   - Usare `full_name` per nome e cognome insieme
   - Evitare variazioni come `name`, `surname`, `given_name`

2. **Scelta del Tipo di Campo**:
   - Campi separati (`first_name`/`last_name`): quando serve manipolare nome e cognome separatamente
   - Campo unico (`full_name`): quando il nome completo è sufficiente e non serve separarlo

3. **Validazione**:
   - Implementare regole specifiche per ogni tipo di campo
   - Considerare le regole di formattazione per paese
   - Adattare le validazioni al contesto d'uso

## Esempi di Implementazione

### Campi Separati
```php
TextInput::make('first_name')
    ->label('Nome')
    ->required()
    ->maxLength(255)
    ->rules(['alpha', 'min:2'])

TextInput::make('last_name')
    ->label('Cognome')
    ->required()
    ->maxLength(255)
    ->rules(['alpha', 'min:2'])
```

### Campo Unico
```php
TextInput::make('full_name')
    ->label('Nome e Cognome')
    ->required()
    ->maxLength(255)
    ->rules(['string', 'min:5'])
```

## Note Importanti

1. Questa convenzione è obbligatoria per tutto il progetto
2. Applicare a tutti i moduli e componenti
3. Mantenere coerenza in database, API e UI
4. Considerare le implicazioni per l'internazionalizzazione

## Collegamenti Correlati

- [Documentazione Filament Forms](https://filamentphp.com/docs/3.x/forms/fields/text-input)
- [Best Practices Database](../../../docs/database/best-practices.md)
- [Convenzioni API](../../../docs/api/convenzioni.md)
## Collegamenti tra versioni di convenzioni-naming-campi.md
* [convenzioni-naming-campi.md](../../../../docs/convenzioni-naming-campi.md)


---

## Fonte: `docs/archive/naming-conventions-1.md`

## Collegamenti tra versioni di naming-conventions.md
* [naming-conventions.md](../../../../docs/naming-conventions.md)
* [naming-conventions.md](../../Xot/docs/naming-conventions.md)
* [naming-conventions.md](../../Patient/docs/naming-conventions.md)


---

## Fonte: `docs/archive/naming-rules-1.md`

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

✅ **Corretto**:
```md
# Design System
Il design system definisce...
```

### Dove Usare i Nomi Specifici
I nomi specifici dell'applicazione devono apparire solo:
1. Nella documentazione principale (`/docs`)
2. Nei file di configurazione specifici dell'applicazione
3. Nei file di traduzione specifici dell'applicazione

### Best Practices
1. Usare termini generici nella documentazione dei moduli
2. Riferirsi all'applicazione come "l'applicazione" o "il sistema"
3. Mantenere la documentazione modulare e riutilizzabile
4. Usare esempi generici nelle spiegazioni

## Collegamenti Bidirezionali
- [README](README.md)
- [Design System](design-system.md)
- [Componenti](components.md)

## Vedi Anche
- [Documentazione Principale](../../../docs/README.md)
- [Standard di Codice](../../../docs/standards/coding-standards.md)
- [Best Practices](../../../docs/standards/best-practices.md)


---

## Fonte: `docs/bugfix/groupcolumn-architectural-violations.md`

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

**Problema**:
- Contraddice PHPDoc: `@var array<XotBaseColumn>`
- Accoppiamento diretto con Filament
- Viola pattern architetturale XotBase

```php
// ✅ DOPO
return $item instanceof XotBaseColumn;
```

### 2. Uso di `->getLabel()` nella View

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
### 2. Gestione Label Localizzate (Aggiornamento 18 Nov 2025)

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

### 3. Proprietà Inutilizzata (Dead Code)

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

## 🟡 Violazioni Medie

### 4. Return Type Non Ottimale

```php
// ❌ PRIMA
public function schema(array $form): self

// ✅ DOPO - Supporta Late Static Binding
public function schema(array $form): static
```

### 5. Metodo Vuoto Inutile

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

### 6. Output Non Escapato (XSS Risk)

```php
// ❌ PRIMA - group.blade.php linea 41
{!! $displayText !!}<br/>

// ✅ DOPO - Sicuro contro XSS
{{ $displayText }}<br/>
```

## 🟢 Violazioni Minori

### 7. Spacing PSR-12

```php
// ❌ PRIMA
$fields=$getFields();
$record=$getRecord();

// ✅ DOPO
$fields = $getFields();
$record = $getRecord();
```

### 8. getAttribute() vs Direct Access

```php
// ❌ PRIMA
$value = $record->getAttribute($name);

// ✅ DOPO - Pattern Laraxot (attributi magici)
$value = $record->{$name} ?? null;
```

## Correzioni Applicate

### File PHP: `GroupColumn.php`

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

### File Blade: `group.blade.php`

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

## Verifica

- ✅ Nessuna reference diretta a classi Filament
- ✅ Tutte le label usano sistema traduzione
- ✅ Codice morto rimosso
- ✅ Return type ottimizzato
- ✅ Output escapato (sicuro XSS)
- ✅ PSR-12 compliant
- ✅ PHPDoc consistente con implementazione

## Pattern Architetturale Corretto

```
Column (Filament - DO NOT REFERENCE)
└── XotBaseColumn (Xot - abstract wrapper)
    └── GroupColumn (UI - final)
```

**Regola**: Mai usare `instanceof \Filament\...\Column`, sempre `instanceof XotBaseColumn`

## Filosofia Laraxot Applicata

### 1. No Direct Filament References
✅ Sempre usare XotBase classes

### 2. No Label Methods
✅ Sempre usare sistema traduzione `__()`
### 2. Auto Translation First
✅ Usare `getLabel()` (tradotto da LangServiceProvider) con fallback `__()` + `Str::headline`

### 3. Dead Code Elimination
✅ Rimuovere tutto il codice inutilizzato

### 4. Type Safety
✅ Usare `static` per Late Static Binding

### 5. Security First
✅ Escape output per prevenire XSS

### 6. PSR-12 Compliance
✅ Spacing e formattazione corretti

## Riferimenti

- [Laraxot Architectural Rules](../../architecture_rules.md)
- [Never Use Label Rule](integrations-01.md)
- [XotBaseColumn](../../../../Xot/app/Filament/Tables/Columns/XotBaseColumn.php)
- [Translation Pattern](../../translations/)
- [docs/blade-components.md](../../../docs/blade-components.md)


---

## Fonte: `docs/convenzioni-naming-campi.md`

# Convenzioni di Naming dei Campi

## Collegamenti Bidirezionali
- [Best Practices UI](../best-practices.md)
- [Errori Comuni UI](../filament-components-errors.md)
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
```

### ✅ FARE - Caso 2: Campo Unico
```php
TextInput::make('full_name')   // ✅ Chiaro: nome completo (nome + cognome)
```

## Motivazioni

1. **Standardizzazione**:
   - `first_name` e `last_name` sono standard internazionali per campi separati
   - `full_name` è lo standard per il nome completo in un unico campo
   - Facilita l'integrazione con API esterne
   - Migliora la compatibilità con sistemi di terze parti

2. **Chiarezza Semantica**:
   - `first_name`: indica chiaramente il nome di battesimo
   - `last_name`: indica chiaramente il cognome
   - `full_name`: indica chiaramente che contiene nome e cognome insieme
   - Evita ambiguità in contesti multilingua

3. **Consistenza del Database**:
   - Facilita le query SQL
   - Migliora la leggibilità del database
   - Standardizza le relazioni tra tabelle

4. **Validazione e Formattazione**:
   - Permette validazioni specifiche per tipo di nome
   - Facilita la formattazione corretta
   - Migliora la gestione dei casi speciali

## Best Practices

1. **Naming**:
   - Usare `first_name` per il nome quando separato
   - Usare `last_name` per il cognome quando separato
   - Usare `full_name` per nome e cognome insieme
   - Evitare variazioni come `name`, `surname`, `given_name`

2. **Scelta del Tipo di Campo**:
   - Campi separati (`first_name`/`last_name`): quando serve manipolare nome e cognome separatamente
   - Campo unico (`full_name`): quando il nome completo è sufficiente e non serve separarlo

3. **Validazione**:
   - Implementare regole specifiche per ogni tipo di campo
   - Considerare le regole di formattazione per paese
   - Adattare le validazioni al contesto d'uso

## Esempi di Implementazione

### Campi Separati
```php
TextInput::make('first_name')
    ->label('Nome')
    ->required()
    ->maxLength(255)
    ->rules(['alpha', 'min:2'])

TextInput::make('last_name')
    ->label('Cognome')
    ->required()
    ->maxLength(255)
    ->rules(['alpha', 'min:2'])
```

### Campo Unico
```php
TextInput::make('full_name')
    ->label('Nome e Cognome')
    ->required()
    ->maxLength(255)
    ->rules(['string', 'min:5'])
```

## Note Importanti

1. Questa convenzione è obbligatoria per tutto il progetto
2. Applicare a tutti i moduli e componenti
3. Mantenere coerenza in database, API e UI
4. Considerare le implicazioni per l'internazionalizzazione

## Collegamenti Correlati

- [Documentazione Filament Forms](https://filamentphp.com/docs/3.x/forms/fields/text-input)
- [Best Practices Database](../../../docs/database/best-practices.md)
- [Convenzioni API](../../../docs/api/convenzioni.md)
## Collegamenti tra versioni di convenzioni-naming-campi.md
* [convenzioni-naming-campi.md](../../../../docs/convenzioni-naming-campi.md)
# Convenzioni di Naming dei Campi

## Collegamenti Bidirezionali
- [Best Practices UI](../best-practices.md)
- [Errori Comuni UI](../filament-components-errors.md)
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
```

### ✅ FARE - Caso 2: Campo Unico
```php
TextInput::make('full_name')   // ✅ Chiaro: nome completo (nome + cognome)
```

## Motivazioni

1. **Standardizzazione**:
   - `first_name` e `last_name` sono standard internazionali per campi separati
   - `full_name` è lo standard per il nome completo in un unico campo
   - Facilita l'integrazione con API esterne
   - Migliora la compatibilità con sistemi di terze parti

2. **Chiarezza Semantica**:
   - `first_name`: indica chiaramente il nome di battesimo
   - `last_name`: indica chiaramente il cognome
   - `full_name`: indica chiaramente che contiene nome e cognome insieme
   - Evita ambiguità in contesti multilingua

3. **Consistenza del Database**:
   - Facilita le query SQL
   - Migliora la leggibilità del database
   - Standardizza le relazioni tra tabelle

4. **Validazione e Formattazione**:
   - Permette validazioni specifiche per tipo di nome
   - Facilita la formattazione corretta
   - Migliora la gestione dei casi speciali

## Best Practices

1. **Naming**:
   - Usare `first_name` per il nome quando separato
   - Usare `last_name` per il cognome quando separato
   - Usare `full_name` per nome e cognome insieme
   - Evitare variazioni come `name`, `surname`, `given_name`

2. **Scelta del Tipo di Campo**:
   - Campi separati (`first_name`/`last_name`): quando serve manipolare nome e cognome separatamente
   - Campo unico (`full_name`): quando il nome completo è sufficiente e non serve separarlo

3. **Validazione**:
   - Implementare regole specifiche per ogni tipo di campo
   - Considerare le regole di formattazione per paese
   - Adattare le validazioni al contesto d'uso

## Esempi di Implementazione

### Campi Separati
```php
TextInput::make('first_name')
    ->label('Nome')
    ->required()
    ->maxLength(255)
    ->rules(['alpha', 'min:2'])

TextInput::make('last_name')
    ->label('Cognome')
    ->required()
    ->maxLength(255)
    ->rules(['alpha', 'min:2'])
```

### Campo Unico
```php
TextInput::make('full_name')
    ->label('Nome e Cognome')
    ->required()
    ->maxLength(255)
    ->rules(['string', 'min:5'])
```

## Note Importanti

1. Questa convenzione è obbligatoria per tutto il progetto
2. Applicare a tutti i moduli e componenti
3. Mantenere coerenza in database, API e UI
4. Considerare le implicazioni per l'internazionalizzazione

## Collegamenti Correlati

- [Documentazione Filament Forms](https://filamentphp.com/project_docs/3.x/forms/fields/text-input)
- [Best Practices Database](../../../project_docs/database/best-practices.md)
- [Convenzioni API](../../../project_docs/api/convenzioni.md)
## Collegamenti tra versioni di convenzioni-naming-campi.md
* [convenzioni-naming-campi.md](../../../../project_docs/convenzioni-naming-campi.md)
- [Documentazione Filament Forms](https://filamentphp.com/project_docs/3.x/forms/fields/text-input)
- [Best Practices Database](../../../project_docs/database/best-practices.md)
- [Convenzioni API](../../../project_docs/api/convenzioni.md)


---

## Fonte: `docs/core/architecture.md`

# Architettura Modulo UI

## 🏗️ Panoramica Architetturale

Il modulo UI è il **modulo base** per tutti i componenti UI, interfacce e design system del sistema Laraxot.

## 🎯 Principi Fondamentali

### **DRY (Don't Repeat Yourself)**
- **Componenti Riutilizzabili:** Evitare duplicazione di componenti UI
- **Design System Centralizzato:** Stili e componenti uniformi
- **Template Standardizzati:** Strutture uniformi per tutti i componenti

### **KISS (Keep It Simple, Stupid)**
- **Interfacce Semplici:** Componenti facili da usare e capire
- **API Minimali:** Solo i metodi e proprietà essenziali
- **Struttura Lineare:** Organizzazione logica e prevedibile

## 🏛️ Struttura delle Classi Base

### **BaseComponent**
```php
<?php

declare(strict_types=1);

namespace Modules\UI\Components;

use Illuminate\View\Component;

abstract class BaseComponent extends Component
{
    // Funzionalità comuni per tutti i componenti UI
}
```

### **BaseWidget**
```php
<?php

declare(strict_types=1);

namespace Modules\UI\Filament\Widgets;

use Filament\Widgets\Widget;

abstract class BaseWidget extends Widget
{
    // Funzionalità comuni per tutti i widget
}
```

## 🔄 Flusso di Ereditarietà

```
BaseComponent → Component (UI) → Componente concreto
BaseWidget → Widget (UI) → Widget concreto
```

## 📋 Regole di Implementazione

### **1. Estensione Obbligatoria**
- **MAI** estendere direttamente `Illuminate\View\Component`
- **MAI** estendere direttamente `Filament\Widgets\Widget`
- **SEMPRE** estendere le classi base appropriate del modulo

### **2. Naming Conventions**
- **File:** lowercase con hyphens (`ui-component.md`)
- **Cartelle:** lowercase con hyphens (`filament-widgets/`)
- **Classi:** PascalCase (`UIComponent`)
- **Metodi:** camelCase (`getComponentData`)

### **3. Struttura Standard**
```
app/
├── components/       # Componenti UI
├── widgets/          # Widget Filament
├── views/            # Template Blade
├── assets/           # CSS, JS, immagini
├── lang/             # Traduzioni
└── providers/        # Service provider
```

## 🚫 Anti-pattern da Evitare

### **1. Estensione Diretta**
```php
// MAI fare questo
class Button extends \Illuminate\View\Component
{
    // ...
}
```

### **2. Duplicazione Componenti**
```php
// MAI duplicare componenti già esistenti
class CustomButton extends BaseComponent
{
    // Duplicazione di Button esistente
}
```

### **3. Convenzioni Inconsistenti**
```php
// MAI usare convenzioni diverse
class UIButton extends BaseComponent // ✅ Corretto
class uibutton extends BaseComponent // ❌ Sbagliato
```

## ✅ Best Practices

### **1. Utilizzo Classi Base**
```php
<?php

declare(strict_types=1);

namespace Modules\UI\Components;

use Modules\UI\Components\BaseComponent;

class Button extends BaseComponent
{
    // Implementazione specifica del modulo UI
}
```

### **2. Componenti Riutilizzabili**
```php
<?php

declare(strict_types=1);

namespace Modules\UI\Components;

use Modules\UI\Components\BaseComponent;

class Card extends BaseComponent
{
    public function render()
    {
        return view('ui::components.card');
    }
}
```

### **3. Widget Standardizzati**
```php
<?php

declare(strict_types=1);

namespace Modules\UI\Filament\Widgets;

use Modules\UI\Filament\Widgets\BaseWidget;

class StatsOverview extends BaseWidget
{
    // Implementazione specifica del modulo UI
}
```

## 🔧 Configurazione e Setup

### **1. Service Provider Registration**
```php
// Modules/UI/Providers/UIServiceProvider.php
public function boot(): void
{
    parent::boot();

    // Registrazione componenti UI
    Blade::componentNamespace('Modules\\UI\\Components', 'ui');
}
```

### **2. Configurazione Modulo**
```php
// Modules/UI/config/config.php
return [
    'name' => 'UI Module',
    'version' => '1.0.0',
    // ...
];
```

### **3. Asset Registration**
```php
// Modules/UI/Providers/UIServiceProvider.php
public function boot(): void
{
    parent::boot();

    // Registrazione asset
    $this->publishes([
        __DIR__.'/../resources/assets' => public_path('modules/ui'),
    ], 'ui-assets');
}
```

## 📊 Metriche di Qualità

### **PHPStan Compliance**
- **Livello Minimo:** 9
- **Livello Target:** 10
- **Tipizzazione:** 100% esplicita
- **PHPDoc:** Completo per tutte le classi

### **Code Coverage**
- **Test Unitari:** 100% dei componenti
- **Test di Integrazione:** 100% delle funzionalità
- **Test di Regressione:** Dopo ogni modifica

## 🔗 Collegamenti

- [Best Practices Sistema](../../../docs/core/best-practices.md)
- [Convenzioni Sistema](../../../docs/core/conventions.md)
- [Template Modulo](../../../docs/templates/module-template.md)
- [PHPStan Guide](../development/phpstan-guide.md)

---

**Ultimo aggiornamento:** Gennaio 2025
**Versione:** 2.0 - Consolidata DRY + KISS


---

## Fonte: `docs/filament/wizard-step-naming.md`

# Convenzioni di Naming per i Wizard Step in Filament

## Regola Fondamentale

Quando si definiscono gli step di un wizard Filament, è necessario seguire queste regole:

1. **Utilizzare stringhe semplici con suffisso '_step'** come identificatori
2. **NON utilizzare `->description()` o `->label()`** sui wizard step
3. **NON utilizzare funzioni di traduzione come `__()`** nell'identificatore dello step

## Implementazione Corretta

```php
// ✅ CORRETTO
protected static function getDocumentsStep(): Forms\Components\Wizard\Step
{
    return Forms\Components\Wizard\Step::make('documents_step')
        ->schema([
            // Schema del form
        ]);
}
```

## Implementazioni Errate da Evitare

```php
// ❌ ERRATO: Utilizzo di traduzione nell'identificatore
protected static function getDocumentsStep(): Forms\Components\Wizard\Step
{
    return Forms\Components\Wizard\Step::make(__('module::resource.steps.documents.label'))
        ->schema([
            // Schema del form
        ]);
}

// ❌ ERRATO: Manca il suffisso '_step'
protected static function getDocumentsStep(): Forms\Components\Wizard\Step
{
    return Forms\Components\Wizard\Step::make('documents')
        ->schema([
            // Schema del form
        ]);
}

// ❌ ERRATO: Utilizzo di ->description()
protected static function getDocumentsStep(): Forms\Components\Wizard\Step
{
    return Forms\Components\Wizard\Step::make('documents_step')
        ->description('Carica i tuoi documenti')
        ->schema([
            // Schema del form
        ]);
}

// ❌ ERRATO: Utilizzo di ->label()
protected static function getDocumentsStep(): Forms\Components\Wizard\Step
{
    return Forms\Components\Wizard\Step::make('documents_step')
        ->label('Documenti')
        ->schema([
            // Schema del form
        ]);
}
```

## Motivazione

1. **Convenzione di naming coerente**: Facilita l'identificazione degli step nei vari moduli
2. **Evita confusione con metodi non supportati**: Alcuni metodi potrebbero non essere supportati o avere comportamenti inaspettati
3. **Separazione tra identificatore tecnico e etichetta visualizzata**: L'identificatore è un valore tecnico, mentre l'etichetta visualizzata è gestita internamente

## Collegamenti Bidirezionali

- [Best Practices per i Wizard](domain-06.md)
- [Clean Code per Wizard Steps](domain-03.md)
- [Errori Comuni nei Componenti Filament](domain-06.md)


---

## Fonte: `docs/filament-resources-structure.md`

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
    └── {ModuleName}/
        └── app/
            └── Filament/
                └── Resources/
                    └── {Model}Resource.php
```

## Classi Base di Xot
Le classi base di Xot forniscono funzionalità comuni a tutte le resources:

1. **XotBaseListRecords**
   - Gestione della lista dei record
   - Filtri e ordinamento
   - Azioni di massa

2. **XotBaseCreateRecord**
   - Creazione di nuovi record
   - Validazione dei dati
   - Gestione delle traduzioni

3. **XotBaseEditRecord**
   - Modifica dei record esistenti
   - Validazione dei dati
   - Gestione delle traduzioni

## Namespace e Import
Le classi base devono essere importate dal namespace corretto:
```php
use Modules\Xot\Filament\Resources\Pages\XotBaseListRecords;
use Modules\Xot\Filament\Resources\Pages\XotBaseCreateRecord;
use Modules\Xot\Filament\Resources\Pages\XotBaseEditRecord;
```

## Documentazione Correlata

- [Filament class extension rules (Xot)](../Xot/docs/filament-class-extension-rules.md)

## Best Practices
1. **Namespace**
   - Usa sempre il namespace completo
   - Importa le classi base dal percorso corretto
   - Mantieni la coerenza tra i moduli

2. **Ereditarietà**
   - Estendi sempre le classi base di Xot
   - Usa il prefisso "Base" per le classi base
   - Implementa solo le funzionalità specifiche del modulo

3. **Documentazione**
   - Mantieni aggiornata la documentazione
   - Crea collegamenti bidirezionali
   - Documenta le dipendenze

## Note Importanti
- Le classi base sono nel namespace `Modules\Xot\Filament\Resources\Pages\`
- Non esistono classi senza il prefisso "Base"
- La documentazione deve essere mantenuta sincronizzata

## Links
- [Documentazione Filament](https://filamentphp.com/)
- [Laravel Modules](module-structure.md)
- [Best Practices](domain-02.md)

## Note
Questa documentazione è collegata bidirezionalmente con la documentazione specifica dei moduli. Per dettagli su resources specifiche, consultare la documentazione del modulo corrispondente.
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
    └── {ModuleName}/
        └── app/
            └── Filament/
                └── Resources/
                    └── {Model}Resource.php
```

## Classi Base di Xot
Le classi base di Xot forniscono funzionalità comuni a tutte le resources:

1. **XotBaseListRecords**
   - Gestione della lista dei record
   - Filtri e ordinamento
   - Azioni di massa

2. **XotBaseCreateRecord**
   - Creazione di nuovi record
   - Validazione dei dati
   - Gestione delle traduzioni

3. **XotBaseEditRecord**
   - Modifica dei record esistenti
   - Validazione dei dati
   - Gestione delle traduzioni

## Namespace e Import
Le classi base devono essere importate dal namespace corretto:
```php
use Modules\Xot\Filament\Resources\Pages\XotBaseListRecords;
use Modules\Xot\Filament\Resources\Pages\XotBaseCreateRecord;
use Modules\Xot\Filament\Resources\Pages\XotBaseEditRecord;
```

## Documentazione Correlata
- [Documentazione CMS Module](../laravel/Modules/Cms/project_docs/filament-resources.md)
- [Documentazione Xot Module](../laravel/Modules/Xot/project_docs/filament-resources.md)
- [Documentazione CMS Module](../laravel/Modules/Cms/project_docs/filament-resources.md)
- [Documentazione Xot Module](../laravel/Modules/Xot/project_docs/filament-resources.md)
- [Documentazione CMS Module](../laravel/Modules/Cms/project_docs/filament-resources.md)
- [Documentazione Xot Module](../laravel/Modules/Xot/project_docs/filament-resources.md)

## Best Practices
1. **Namespace**
   - Usa sempre il namespace completo
   - Importa le classi base dal percorso corretto
   - Mantieni la coerenza tra i moduli

2. **Ereditarietà**
   - Estendi sempre le classi base di Xot
   - Usa il prefisso "Base" per le classi base
   - Implementa solo le funzionalità specifiche del modulo

3. **Documentazione**
   - Mantieni aggiornata la documentazione
   - Crea collegamenti bidirezionali
   - Documenta le dipendenze

## Note Importanti
- Le classi base sono nel namespace `Modules\Xot\Filament\Resources\Pages\`
- Non esistono classi senza il prefisso "Base"
- La documentazione deve essere mantenuta sincronizzata

## Links
- [Documentazione Filament](https://filamentphp.com/)
- [Laravel Modules](module-structure.md)
- [Best Practices](domain-02.md)

## Note
Questa documentazione è collegata bidirezionalmente con la documentazione specifica dei moduli. Per dettagli su resources specifiche, consultare la documentazione del modulo corrispondente.


---

## Fonte: `docs/file-naming-rules.md`

# Regole di Naming per File

## 🎯 Regola Fondamentale: NO Duplicati Case-Insensitive

### Problema

Su filesystem case-insensitive (Windows, macOS default), file con nomi che differiscono solo per maiuscole/minuscole causano conflitti:

```
❌ ERRATO - Duplicati case-insensitive:
- readme.md e README.md
- Activity.php e activity.php
- ListRecords.md e listrecords.md
```

### Soluzione

**Mantenere SOLO la versione con naming corretto secondo le convenzioni:**

## 📋 Convenzioni di Naming

### File PHP

```
✅ CORRETTO:
- Models: PascalCase → Activity.php, User.php
- Controllers: PascalCase → ActivityController.php
- Tests: PascalCase → ActivityTest.php, ActivityTest.pest.php
- Factories: PascalCase → ActivityFactory.php
- Migrations: snake_case → 2024_01_01_000000_create_activities_table.php
```

### File Markdown

```
✅ CORRETTO:
- README.md (maiuscolo - convenzione universale)
- ROADMAP.md (maiuscolo - convenzione universale)
- CHANGELOG.md (maiuscolo - convenzione universale)
- LICENSE.md (maiuscolo - convenzione universale)
- CONTRIBUTING.md (maiuscolo - convenzione universale)
- SECURITY.md (maiuscolo - convenzione universale)

- Tutti gli altri: kebab-case minuscolo
  → file-naming-rules.md
  → phpstan-fixes.md
  → api-integration.md
```

### File Blade

```
✅ CORRETTO:
- Views: kebab-case minuscolo
  → content-start.blade.php
  → wide-image.blade.php
  → footer.blade.php
```

### File Config

```
✅ CORRETTO:
- Config: kebab-case minuscolo
  → database.php
  → filesystems.php
  → app-config.php
```

## 🔧 Come Identificare Duplicati

```bash
# Script per trovare duplicati case-insensitive
find Modules -type f \( -name "*.php" -o -name "*.md" \) -exec bash -c '
    dir=$(dirname "{}")
    base=$(basename "{}")
    find "$dir" -maxdepth 1 -iname "$base" ! -name "$base" 2>/dev/null
' \; | grep -v "^$"
```

## 🗑️ Quale File Eliminare

### Regola Generale

**Elimina il file che NON rispetta le convenzioni:**

1. **README.md vs readme.md** → Elimina `readme.md`
2. **Activity.php vs activity.php** → Elimina `activity.php`
3. **ListRecords.md vs listrecords.md** → Elimina `listrecords.md`
4. **ROADMAP.md vs roadmap.md** → Elimina `roadmap.md` (tranne se contiene info diverse)

### Eccezioni

Se entrambi i file contengono contenuto diverso:
1. Unisci il contenuto nel file con naming corretto
2. Elimina il duplicato
3. Committa con messaggio chiaro

## ✅ Checklist Pre-Commit

- [ ] Nessun file con nome duplicato case-insensitive
- [ ] File PHP in PascalCase (tranne migrations)
- [ ] File .md documentazione in kebab-case minuscolo
- [ ] File .md standard (README, LICENSE, etc.) in MAIUSCOLO
- [ ] File blade in kebab-case minuscolo
- [ ] Nessun carattere speciale nei nomi file (solo a-z, 0-9, -, _)

## 🚀 Script di Pulizia

```bash
# Rimuovi duplicati automaticamente (ATTENZIONE: verifica prima!)
./bashscripts/cleanup-duplicate-files.sh --dry-run
```

## 📚 Riferimenti

- PSR-4: Autoloading Standard
- Laravel Naming Conventions
- Filament Best Practices
- Git Case Sensitivity Issues


---

## Fonte: `docs/naming-conventions.md`

## Collegamenti tra versioni di naming-conventions.md
* [naming-conventions.md](../../../../docs/naming-conventions.md)
* [naming-conventions.md](../../Xot/docs/naming-conventions.md)
* [naming-conventions.md](../../Patient/docs/naming-conventions.md)
## Collegamenti tra versioni di naming-conventions.md
* [naming-conventions.md](../../../../project_docs/naming-conventions.md)
* [naming-conventions.md](../../Xot/project_docs/naming-conventions.md)
* [naming-conventions.md](../../Patient/project_docs/naming-conventions.md)


---

## Fonte: `docs/naming-rules.md`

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

✅ **Corretto**:
```md

# Design System
Il design system definisce...
```

### Dove Usare i Nomi Specifici
I nomi specifici dell'applicazione devono apparire solo:
1. Nella documentazione principale (`/docs`)
2. Nei file di configurazione specifici dell'applicazione
3. Nei file di traduzione specifici dell'applicazione

### Best Practices
1. Usare termini generici nella documentazione dei moduli
2. Riferirsi all'applicazione come "l'applicazione" o "il sistema"
3. Mantenere la documentazione modulare e riutilizzabile
4. Usare esempi generici nelle spiegazioni

## Collegamenti Bidirezionali
- [README](domain-01.md)
- [Design System](domain-05.md)
- [Componenti](domain-05.md)

## Vedi Anche
- [Documentazione Principale](../../../docs/README.md)
- [Standard di Codice](../../../docs/standards/coding-standards.md)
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

✅ **Corretto**:
```md
# Design System
Il design system definisce...
```

### Dove Usare i Nomi Specifici
I nomi specifici dell'applicazione devono apparire solo:
1. Nella documentazione principale (`/docs`)
2. Nei file di configurazione specifici dell'applicazione
3. Nei file di traduzione specifici dell'applicazione

### Best Practices
1. Usare termini generici nella documentazione dei moduli
2. Riferirsi all'applicazione come "l'applicazione" o "il sistema"
3. Mantenere la documentazione modulare e riutilizzabile
4. Usare esempi generici nelle spiegazioni

## Collegamenti Bidirezionali
- [README](domain-01.md)
- [Design System](domain-05.md)
- [Componenti](domain-05.md)

## Vedi Anche
- [Documentazione Principale](../../../project_docs/README.md)
- [Standard di Codice](../../../project_docs/standards/coding-standards.md)
- [Best Practices](../../../project_docs/standards/best-practices.md)
