---
title: "UI · Componenti UI"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, ui, componenti-ui]
qmd: "UI Componenti UI"
---

# UI · Componenti UI

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [Bugfix: IconColumn View Path Mismatch](#iconcolumn-view-path-fix-f66d1eca3f) · `bugfix/iconcolumn-view-path-fix.md`
- [Utilizzo dei Componenti Filament Dropdown e Avatar](#filamentropdown-avatar-usage-2870dc349b) · `filamentropdown-avatar-usage.md`
- [✅ SVG Icons - Automatic Registration](#svg-icons-automatic-registration-8b42317346) · `svg-icons-automatic-registration.md`
- [✅ SVG Icons - Automatic Registration COMPLETE](#svg-icons-complete-79400d4095) · `svg-icons-complete.md`
- [Topic svg-icons](#svg-icons-3b482f765d) · `wiki/topics/svg-icons.md` · stato active
- [UI api](#ui-api-98e9364b12) · `wiki/ui/UI-api.md`
- [UI blocks](#ui-blocks-28be894e12) · `wiki/ui/UI-blocks.md`
- [UI carousel slider](#ui-carousel-slider-a7095e868d) · `wiki/ui/UI-carousel-slider.md`
- [UI chunk](#ui-chunk-546f3e16d3) · `wiki/ui/UI-chunk.md`
- [UI ci](#ui-ci-040bb97db3) · `wiki/ui/UI-ci.md`
- [UI custom firm fields](#ui-custom-firm-fields-2a42b233a1) · `wiki/ui/UI-custom-firm-fields.md`
- [UI custom theme](#ui-custom-theme-74fce82785) · `wiki/ui/UI-custom-theme.md`
- [UI eav](#ui-eav-d793ee6dc0) · `wiki/ui/UI-eav.md`
- [UI effetcts](#ui-effetcts-ebc7688fc1) · `wiki/ui/UI-effetcts.md`
- [UI filament](#ui-filament-a7e33892e6) · `wiki/ui/UI-filament.md`
- [UI flip cards](#ui-flip-cards-cce78a79c7) · `wiki/ui/UI-flip-cards.md`
- [UI global search](#ui-global-search-e203a296ce) · `wiki/ui/UI-global-search.md`
- [UI links](#ui-links-30445ad4a6) · `wiki/ui/UI-links.md`
- [UI media](#ui-media-3f6b29a98d) · `wiki/ui/UI-media.md`
- [UI megamenu](#ui-megamenu-bcd83ec3ac) · `wiki/ui/UI-megamenu.md`
- [UI navbar](#ui-navbar-21adb94727) · `wiki/ui/UI-navbar.md`
- [UI page builder](#ui-page-builder-3fa8cd5904) · `wiki/ui/UI-page-builder.md`
- [UI qrcode](#ui-qrcode-8c34d2e22e) · `wiki/ui/UI-qrcode.md`
- [UI ratings](#ui-ratings-70ecf348c3) · `wiki/ui/UI-ratings.md`
- [UI tailwind themes](#ui-tailwind-themes-7406baef40) · `wiki/ui/UI-tailwind-themes.md`
- [UI test](#ui-test-41f9493d87) · `wiki/ui/UI-test.md`
- [UI theme](#ui-theme-d1afb384c6) · `wiki/ui/UI-theme.md`
- [UI ubuntu](#ui-ubuntu-e697809700) · `wiki/ui/UI-ubuntu.md`
- [UI widgets](#ui-widgets-63a5dcc9f9) · `wiki/ui/UI-widgets.md`
- [Block rendering e servizi opzionali](#block-rendering-and-optional-services-3c1d442f5f) · `wiki/concepts/block-rendering-and-optional-services.md`
- [Guida Completa: Multiple Labels con chartjs-plugin-datalabels in Filament 5.x (Modulo UI)](#chartjs-datalabels-multiple-labels-complete-guide-0e33d6ff1f) · `charts/chartjs-datalabels-multiple-labels-complete-guide.md`

<a id="iconcolumn-view-path-fix-f66d1eca3f"></a>

## Bugfix: IconColumn View Path Mismatch

Fonte `bugfix/iconcolumn-view-path-fix.md`

**Data Fix**: 11 Novembre 2025
**Status**: ✅ RISOLTO

#### Problema

**View Path Non Corrispondente**:

Il file `IconColumn.php` referenziava una view che non esisteva:

```php
protected string $view = 'ui::filament.tables.columns.icon-column';
// Cercava: icon-column.blade.php
// Esisteva: icon.blade.php
```

**Impatto**: Errore 404 quando la colonna veniva renderizzata.

#### Causa Radice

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

#### Soluzione Applicata

##### 1. Correzione Path View (IconColumn.php)

```php
// ❌ PRIMA
protected string $view = 'ui::filament.tables.columns.icon-column';

// ✅ DOPO
protected string $view = 'ui::filament.tables.columns.icon';
```

##### 2. Miglioramento Blade View (icon.blade.php)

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

#### Gerarchia Classi

```
FilamentIconColumn (Filament)
└── XotBaseIconColumn (Xot - abstract)
    └── IconColumn (UI - non final, estendibile)
        └── IconStateColumn (UI - final)
```

**Nota**: `IconColumn` NON è `final` perché estesa da `IconStateColumn`.

#### Verifica

- ✅ View path corretto
- ✅ File view esiste
- ✅ Assignment in conditional eliminato
- ✅ Blade syntax PSR-12 compliant
- ✅ Gerarchia classi rispettata

#### File da Correggere (Same Issue)

Altri file con lo stesso problema:

- [ ] `TreeColumn.php` → cambiare view da `tree-column` a `tree`
- [ ] `DummyActionsColumn.php` → cambiare view da `dummy-actions-column` a `dummy-actions`
- [ ] `IconStateSplitColumn.php` → cambiare view da `icon-state-split-column` a `icon-state-split`

#### Best Practice

**Convenzione Naming View**:
- File classe: `{Name}Column.php` (con suffisso `-column`)
- File view: `{name}.blade.php` (senza suffisso `-column`)

**Esempio**:
```php
// File: IconColumn.php
protected string $view = 'ui::filament.tables.columns.icon';
// View: icon.blade.php
```

#### Riferimenti

- [Laraxot Architectural Rules](../../archive/architecture-rules-2.md)
- [XotBaseIconColumn](../../../../../Xot/app/Filament/Tables/Columns/XotBaseIconColumn.php)
- [Blade Best Practices](https://laravel.com/docs/blade)


<a id="filamentropdown-avatar-usage-2870dc349b"></a>

## Utilizzo dei Componenti Filament Dropdown e Avatar

Fonte `filamentropdown-avatar-usage.md`

#### Collegamenti correlati
- [README modulo UI](/laravel/modules/ui/docs/readme.md)

- [README modulo UI](/laravel/Modules/UI/docs/README.md)
- [Utilizzo Componenti Filament](/laravel/modules/ui/docs/filament-components-usage-2.md)
- [Architettura Modulare](/docs/architettura-modulare.md)
- [Collegamenti Documentazione](/docs/collegamenti-documentazione.md)

#### Panoramica

Questo documento descrive l'implementazione e l'utilizzo dei componenti dropdown e avatar di Filament , con particolare attenzione alla gestione degli utenti e alle azioni correlate.

#### Componente Avatar

Il componente `x-filament::avatar` è utilizzato per visualizzare l'immagine del profilo dell'utente. Questo componente accetta diverse proprietà per personalizzare l'aspetto dell'avatar.

##### Esempio di Utilizzo dell'Avatar

```blade
<x-filament::avatar
    :src="$user?->profile_photo_url"
    :alt="$user?->name"
    size="md"
    class="ring-2 ring-white ring-opacity-50 shadow-sm"
/>
```

##### Proprietà dell'Avatar

| Proprietà | Descrizione | Valori possibili |
|-----------|-------------|------------------|
| `src` | URL dell'immagine | Stringa URL |
| `alt` | Testo alternativo | Stringa |
| `size` | Dimensione dell'avatar | `xs`, `sm`, `md`, `lg`, `xl` |
| `class` | Classi CSS aggiuntive | Stringa di classi CSS |

#### Dropdown Utente con Alpine.js

, il dropdown utente è implementato utilizzando Alpine.js per la gestione degli stati e delle transizioni. Questo approccio è preferito rispetto all'utilizzo diretto di `x-filament::dropdown` quando si necessita di maggiore controllo sull'interattività e sull'aspetto del dropdown.

##### Gestione degli Utenti Autenticati e Non Autenticati

Il componente user-dropdown gestisce sia gli utenti autenticati che quelli non autenticati:

- Per gli utenti autenticati, mostra un dropdown con avatar e opzioni come profilo, impostazioni e logout
- Per gli utenti non autenticati, mostra i link di login e registrazione

Questo comportamento è implementato utilizzando la condizione `@if(auth()->check())` che verifica se l'utente è autenticato.

##### Esempio di Implementazione del Dropdown Utente

```blade
@props([
    'user' => null,
])
{{ ... }}
@props([
    'user' => null,
])

@php
    $user = $user ?? auth()->user();
    $locale = LaravelLocalization::getCurrentLocale();
    $isLoggedIn = auth()->check();
@endphp

@if($isLoggedIn)
    {{-- Dropdown per utente loggato --}}
    <div class="relative" x-data="{ open: false }" @click.away="open = false">
        <button
            @click="open = ! open"
            class="flex items-center text-sm font-medium text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300 focus:outline-none transition duration-150 ease-in-out"
        >
            <div>
                <x-filament::avatar
                    :src="$user?->profile_photo_url"
                    :alt="$user?->name"
                    size="md"
{{ ... }}
                    name="heroicon-o-chevron-down"
                    class="h-4 w-4"
                />
            </div>
        </button>

        <div
            x-show="open"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="transform opacity-0 scale-95"
            x-transition:enter-end="transform opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-75"
            x-transition:leave-start="transform opacity-100 scale-100"
            x-transition:leave-end="transform opacity-0 scale-95"
            class="absolute z-50 mt-2 w-48 rounded-md shadow-lg origin-top-right right-0"
            style="display: none;"
        >
            <div class="rounded-md ring-1 ring-black ring-opacity-5 py-1 bg-white dark:bg-gray-800">
                <!-- Account Management -->
                <div class="block px-4 py-2 text-xs text-gray-400">
                    {{ __('auth.user_dropdown.manage_account') }}
                </div>

                <a href="/{{ $locale }}/profile" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 focus:outline-none focus:bg-gray-100 dark:focus:bg-gray-700 transition duration-150 ease-in-out">
                    <div class="flex items-center">
                        <x-filament::icon
                            name="heroicon-o-user"
                            class="mr-3 h-5 w-5 text-gray-400 dark:text-gray-500"
                        />
                        <span>{{ __('auth.user_dropdown.profile') }}</span>
                    </div>
                </a>

                <a href="/{{ $locale }}/settings" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 focus:outline-none focus:bg-gray-100 dark:focus:bg-gray-700 transition duration-150 ease-in-out">
                    <div class="flex items-center">
                        <x-filament::icon
                            name="heroicon-o-cog-6-tooth"
                            class="mr-3 h-5 w-5 text-gray-400 dark:text-gray-500"
                        />
                        <span>{{ __('auth.user_dropdown.settings') }}</span>
                    </div>
                </a>

                <div class="border-t border-gray-200 dark:border-gray-700 my-1"></div>

                <!-- Authentication -->
                <form method="POST" action="/{{ $locale }}/auth/logout">
                    @csrf
                    <button type="submit" class="w-full text-left block px-4 py-2 text-red-600 dark:text-red-400 hover:bg-gray-100 dark:hover:bg-gray-700 focus:outline-none focus:bg-gray-100 dark:focus:bg-gray-700 transition duration-150 ease-in-out">
                        <div class="flex items-center">
                            <x-filament::icon
                                name="heroicon-o-arrow-right-on-rectangle"
                                class="mr-3 h-5 w-5 text-red-500 dark:text-red-400"
                            />
                            <span>{{ __('auth.user_dropdown.logout') }}</span>
                        </div>
                    </button>
                </form>
            </div>
        </div>
    </div>
@else
    {{-- Link di login/register per utente non loggato --}}
    <div class="flex items-center space-x-4">
        <a href="/{{ $locale }}/auth/login" class="text-sm font-medium text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300 transition duration-150 ease-in-out">
            {{ __('auth.login.title') }}
        </a>
        <a href="/{{ $locale }}/auth/register" class="text-sm font-medium text-primary-600 hover:text-primary-700 dark:text-primary-500 dark:hover:text-primary-400 transition duration-150 ease-in-out">
            {{ __('auth.register.title') }}
        </a>
    </div>
@endif
```

#### Pagine Volt e Folio

Quando si utilizzano Volt e Folio insieme, è importante seguire alcune regole specifiche per evitare errori.

##### Struttura Corretta di una Pagina Volt in Folio

```blade
@php
declare(strict_types=1);

use Illuminate\Support\Facades\Auth;
use function Laravel\Folio\{middleware, name};
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

middleware(['auth']);
name('page-name');
@endphp

@volt
<?php
use Illuminate\Support\Facades\Auth;

$this->layout('layouts.main', [
    'title' => __('page.title')
]);

$this->mount(function () {
    // Logica di inizializzazione
});

// Altre funzioni Volt
?>

<!-- Contenuto HTML della pagina -->
<div class="container">
    <!-- Contenuto della pagina -->
</div>
@endvolt
```

##### Regole Importanti per Volt e Folio

1. **Direttiva @volt obbligatoria**: Quando si utilizzano componenti Volt anonimi in pagine Folio, la direttiva `@volt` è obbligatoria
2. **Layout tramite $this->layout()**: Utilizzare `$this->layout()` invece di wrappare il contenuto in un componente layout
3. **Mount tramite $this->mount()**: Utilizzare `$this->mount()` per la logica di inizializzazione
4. **Separazione delle direttive PHP**: Utilizzare `@php` per le direttive Folio e `<?php` all'interno di `@volt` per la logica Volt

#### Gestione delle Traduzioni

Le traduzioni per il dropdown utente sono definite nei file di traduzione di Laravel sotto il namespace `auth.user_dropdown`. È importante seguire lo standard di <nome progetto> per le traduzioni, utilizzando sempre le chiavi di traduzione appropriate e mantenendo la coerenza tra le diverse lingue.

##### Struttura delle Traduzioni

```php
// /laravel/Modules/Lang/lang/it/auth.php

// Traduzioni per il dropdown utente
'user_dropdown' => [
    'manage_account' => 'Gestisci Account',
    'profile' => 'Profilo',
    'settings' => 'Impostazioni',
    'logout' => 'Disconnetti',
],

// Traduzioni per login/register utilizzate anche nel dropdown
'login' => [
    'title' => 'Accedi al tuo account',
    // ...
    'link' => 'Accedi',  // Utilizzato nel dropdown utente
],

'register' => [
    'title' => 'Crea un nuovo account',
    // ...
    'link' => 'Registrati',  // Utilizzato nel dropdown utente
],
```

##### Utilizzo delle Traduzioni nel Componente

```blade
<!-- Per utenti autenticati -->
<span>{{ __('auth.user_dropdown.profile') }}</span>

<!-- Per utenti non autenticati -->
<a href="/{{ $locale }}/auth/login">
    {{ __('auth.login.link') }}
</a>
```

##### Convenzioni di Naming

Seguire queste convenzioni per le chiavi di traduzione:

1. Utilizzare il namespace appropriato (`auth.user_dropdown` per il dropdown utente)
2. Utilizzare nomi descrittivi e coerenti per le chiavi
3. Utilizzare snake_case per le chiavi di traduzione
4. Mantenere la coerenza tra le diverse lingue

#### Best Practices

1. **Utilizzare sempre la localizzazione per i testi**: Utilizzare `{{ __('auth.user_dropdown.profile') }}` invece di `{{ __('Profile') }}`
2. **Gestire sia gli utenti loggati che non loggati**: Utilizzare `@if(auth()->check())` per mostrare contenuti diversi in base allo stato di autenticazione
3. **Utilizzare Alpine.js per l'interattività**: Utilizzare `x-data`, `x-show`, `@click` e altre direttive Alpine per gestire l'interattività del dropdown
4. **Includere la localizzazione negli URL**: Utilizzare `LaravelLocalization::getCurrentLocale()` per includere la lingua corrente negli URL
5. **Utilizzare gli attributi nullable**: Utilizzare `$user?->profile_photo_url` invece di `$user->profile_photo_url` per evitare errori se l'utente è null
6. **Evitare componenti non disponibili**: Non utilizzare componenti che non sono disponibili in Filament come `x-filament::dropdown.list.separator` o `filament::layouts.card`
7. **Utilizzare percorsi assoluti con localizzazione**: Utilizzare `/{{ $locale }}/profile` invece di route named come `{{ route('profile.show') }}` a meno che non siano esplicitamente definite

#### Errori Comuni da Evitare

1. **Utilizzo di componenti non esistenti**: `x-filament::dropdown.list.separator` non esiste, utilizzare `<div class="border-t border-gray-200 dark:border-gray-700 my-1"></div>` invece
2. **Riferimento a route non definite**: Utilizzare percorsi assoluti con la lingua corrente, ad esempio `/{{ $locale }}/profile` invece di `{{ route('profile.show') }}`
3. **Utilizzo di componenti layout non disponibili**: `filament::layouts.card` non esiste, utilizzare componenti disponibili o creare un componente personalizzato
4. **Mancata gestione degli utenti non autenticati**: Non mostrare il dropdown utente se l'utente non è autenticato
5. **Mancata inclusione della localizzazione negli URL**: Includere sempre la lingua corrente negli URL per supportare il multilinguismo
6. **Mancanza della direttiva @volt**: Quando si utilizzano componenti Volt anonimi in pagine Folio, la direttiva `@volt` è obbligatoria
7. **Utilizzo di layout nidificati**: Non utilizzare `<x-layouts.main>` all'interno di una pagina Volt, utilizzare invece `$this->layout('layouts.main')`

#### Riferimenti

- [Documentazione Filament - Avatar](https://filamentphp.com/docs/3.x/support/blade-components/avatar)
- [Documentazione Filament - Dropdown](https://filamentphp.com/docs/3.x/support/blade-components/dropdown)
- [Documentazione Filament - Loading Indicator](https://filamentphp.com/docs/3.x/support/blade-components/loading-indicator)
- [Heroicons](https://heroicons.com/)
- [Tailwind CSS](https://tailwindcss.com/)


<a id="svg-icons-automatic-registration-8b42317346"></a>

## ✅ SVG Icons - Automatic Registration

Fonte `svg-icons-automatic-registration.md`

**Data**: 2026-03-30  
**Stato**: ✅ **CORRETTO**

#### 🎯 Concetto Chiave

**Gli SVG vengono registrati AUTOMATICAMENTE da Laravel!**

Non serve:
- ❌ Service Provider personalizzati
- ❌ Registrazione manuale con FilamentAsset
- ❌ Blade::anonymousComponentPath()

Basta:
- ✅ Mettere i file SVG in `resources/svg/`
- ✅ Usare `<x-svg name="folder.icon-name" />`

#### 📁 Directory Structure

```
laravel/Modules/UI/resources/svg/
└── brands/
    ├── facebook.svg    → <x-svg name="brands.facebook" />
    ├── twitter.svg     → <x-svg name="brands.twitter" />
    ├── youtube.svg     → <x-svg name="brands.youtube" />
    ├── telegram.svg    → <x-svg name="brands.telegram" />
    ├── whatsapp.svg    → <x-svg name="brands.whatsapp" />
    └── rss.svg         → <x-svg name="brands.rss" />
```

#### 🎨 Usage

##### Correct Way (Automatic Registration) ✅

```blade
{{-- Single icon --}}
<x-svg name="brands.facebook" class="icon icon-sm icon-white" />

{{-- Dynamic icon --}}
<x-svg :name="'brands.' . $platform" class="icon icon-sm" />

{{-- In footer --}}
@foreach($socialLinks as $social)
    <x-svg :name="'brands.' . $social['icon']" class="icon icon-sm icon-white" />
@endforeach
```

##### Wrong Way (Don't Do This) ❌

```blade
{{-- DON'T register manually --}}
<x-filament::icon icon="ui-brands.facebook" />

{{-- DON'T use Service Provider --}}
FilamentAsset::register([...])

{{-- DON'T use Blade::anonymousComponentPath --}}
Blade::anonymousComponentPath(...)
```

#### 📋 Files Created

##### SVG Icons (6)
- ✅ `resources/svg/brands/facebook.svg`
- ✅ `resources/svg/brands/twitter.svg`
- ✅ `resources/svg/brands/youtube.svg`
- ✅ `resources/svg/brands/telegram.svg`
- ✅ `resources/svg/brands/whatsapp.svg`
- ✅ `resources/svg/brands/rss.svg`

##### Documentation
- ✅ `svg-icons-automatic-registration-2.md` (this file)

#### 🔧 How It Works

Laravel automatically:
1. Scans `resources/svg/` directory
2. Registers each SVG as anonymous component
3. Makes it available as `<x-svg name="folder.file" />`

**No configuration needed!**

#### ✅ Verification

```bash
# Check SVG files exist
ls -la laravel/Modules/UI/resources/svg/brands/

# Clear cache (optional)
php artisan view:clear

# Test in browser
# http://<nome progetto>.local/it/tests/homepage
# http://app.local/it/tests/homepage
# http://fixcity.local/it/tests/homepage

# http://<nome progetto>.local/it/tests/homepage
# http://app.local/it/tests/homepage
# http://fixcity.local/it/tests/homepage
# http://app.local/it/tests/homepage
# http://<nome progetto>.local/it/tests/homepage
```

#### 📊 Icon Inventory

| Icon | Path | Usage |
|------|------|-------|
| Facebook | `brands/facebook.svg` | `<x-svg name="brands.facebook" />` |
| Twitter | `brands/twitter.svg` | `<x-svg name="brands.twitter" />` |
| YouTube | `brands/youtube.svg` | `<x-svg name="brands.youtube" />` |
| Telegram | `brands/telegram.svg` | `<x-svg name="brands.telegram" />` |
| WhatsApp | `brands/whatsapp.svg` | `<x-svg name="brands.whatsapp" />` |
| RSS | `brands/rss.svg` | `<x-svg name="brands.rss" />` |

#### 🎯 Lessons Learned

##### Before (Wrong) ❌
- Created UiServiceProvider
- Registered with FilamentAsset
- Used `<x-filament::icon>`
- Over-engineered

##### After (Correct) ✅
- Just SVG files in directory
- Laravel auto-registers
- Use `<x-svg>`
- Simple and clean

#### 🔗 References

##### Laravel Documentation
- [Anonymous Components](https://laravel.com/docs/blade#anonymous-components)
- [Component Libraries](https://laravel.com/docs/blade#managing-component-libraries)

##### Project Documentation
- [brands-icons-integration-2.md](../../brands-icons-integration-2.md) - Old (with mistakes)
- [brands-icons-integration-2.md](../../brands-icons-integration-2.md) - Old (with mistakes)
- [brands-icons-integration-2.md](../../brands-icons-integration.md) - Old (with mistakes)
- [brands-icons-integration-2.md](../../brands-icons-integration-2.md) - Old (with mistakes)
- [brands-icons-integration-2.md](../../brands-icons-integration-2.md) - Old (with mistakes)
- [BUG_FIX_SOCIAL_ICONS.md](../../BUG_FIX_SOCIAL_ICONS.md) - Bug fix report

---

**Stato**: ✅ **CORRETTO - AUTOMATICO**  
**Usage**: `<x-svg name="brands.facebook" />`  
**Config**: ❌ **NON SERVONO CONFIGURAZIONI**


<a id="svg-icons-complete-79400d4095"></a>

## ✅ SVG Icons - Automatic Registration COMPLETE

Fonte `svg-icons-complete.md`

**Data**: 2026-03-30  
**Stato**: ✅ **COMPLETATO**

#### 🎯 Concetto Chiave

**Gli SVG vengono registrati AUTOMATICAMENTE da Filament!**

#### 📁 SVG Files Created (6)

**Path**: `laravel/Modules/UI/resources/svg/brands/`

| File | Icon Name | Usage |
|------|-----------|-------|
| `facebook.svg` | `ui-brands.facebook` | `<x-filament::icon icon="ui-brands.facebook" />` |
| `twitter.svg` | `ui-brands.twitter` | `<x-filament::icon icon="ui-brands.twitter" />` |
| `youtube.svg` | `ui-brands.youtube` | `<x-filament::icon icon="ui-brands.youtube" />` |
| `telegram.svg` | `ui-brands.telegram` | `<x-filament::icon icon="ui-brands.telegram" />` |
| `whatsapp.svg` | `ui-brands.whatsapp` | `<x-filament::icon icon="ui-brands.whatsapp" />` |
| `rss.svg` | `ui-brands.rss` | `<x-filament::icon icon="ui-brands.rss" />` |

#### 🔧 How It Works

##### Automatic Registration

```
Modules/UI/resources/svg/brands/facebook.svg
  ↓
Filament scans automatically
  ↓
Registers as: ui-brands.facebook
  ↓
Available via: <x-filament::icon icon="ui-brands.facebook" />
```

##### Naming Formula

```
{module-lowercase}-{folder}.{filename-without-extension}

Example:
Modules/UI/resources/svg/brands/facebook.svg
  ↓
ui - brands.facebook
```

#### 🎨 Usage

##### Footer Social Icons

```blade
<ul class="list-inline text-start social">
    @foreach($socialLinks as $social)
    <li class="list-inline-item">
        <a class="p-1 text-white" href="{{ $social['url'] }}" target="_blank">
            <x-filament::icon
                :icon="'ui-brands.' . $social['icon']"
                class="icon icon-sm icon-white align-top"
            />
            <span class="visually-hidden">{{ ucfirst($social['platform']) }}</span>
        </a>
    </li>
    @endforeach
</ul>
```

##### Single Icon

```blade
<x-filament::icon
    icon="ui-brands.facebook"
    class="w-6 h-6 text-blue-600"
/>
```

#### ✅ Benefits

1. **No External Dependencies**
   - ❌ blade-heroicons NOT needed
   - ✅ SVG files only

2. **Automatic Registration**
   - ❌ No manual registration
   - ✅ Filament does it automatically

3. **Brand-Specific**
   - ❌ Generic Heroicons
   - ✅ Custom brand icons

4. **Filament-Native**
   - ❌ Third-party packages
   - ✅ Built-in Filament feature

#### 📊 Verification

##### Check Files
```bash
ls -la laravel/Modules/UI/resources/svg/brands/
# Should show 6 SVG files
```

##### Test Icons
```blade
<x-filament::icon icon="ui-brands.facebook" class="w-6 h-6" />
```

#### 📚 Documentation

##### Files Created
- ✅ `svg-icons-automatic-registration-2.md` - Complete guide
- ✅ `SVG_ICONS_BUG_FIX.md` - Bug fix report

##### References
- [svg-icons-automatic-registration-2.md](../../svg-icons-automatic-registration-2.md) - Full guide
- [SOCIAL_ICONS_FIX_COMPLETE.md](../../SOCIAL_ICONS_FIX_COMPLETE.md) - Social icons

---

**Stato**: ✅ **SVG REGISTRATI AUTOMATICAMENTE**  
**Icone**: **6 social brands**  
**Utilizzo**: **`<x-filament::icon icon="ui-brands.facebook" />`**  
**Dependency**: **NESSUNA!**


<a id="svg-icons-3b482f765d"></a>

## Topic svg-icons

Fonte `wiki/topics/svg-icons.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic svg-icons"
type: digest
status: active
qmd: "digest ceiling 100 svg-icons"
~~~

</details>

Sintesi automatica di 3 documenti (chiave `svg-icons`).

#### ✅ SVG Icons - Automatic Registration

_Fonte: `svg-icons-automatic-registration-2.md`_

### ✅ SVG Icons - Automatic Registration

**Data**: 2026-03-30  
**Stato**: ✅ **CORRETTO**

#### 🎯 Concetto Chiave

**Gli SVG vengono registrati AUTOMATICAMENTE da Laravel!**

Non serve:
- ❌ Service Provider personalizzati
- ❌ Registrazione manuale con FilamentAsset
- ❌ Blade::anonymousComponentPath()

Basta:
- ✅ Mettere i file SVG in `resources/svg/`
- ✅ Usare `<x-svg name="folder.icon-name" />`

#### 📁 Directory Structure

```
laravel/Modules/UI/resources/svg/
└── brands/
    ├── facebook.svg    → <x-svg name="brands.facebook" />
    ├── twitter.svg     → <x-svg name="brands.twitter" />
    ├── youtube.svg     → <x-svg name="brands.youtube" />
    ├── telegram.svg    → <x-svg name="brands.telegram" />
    ├── whatsapp.svg    → <x-svg name="brands.whatsapp" />
    └── rss.svg         → <x-svg name="brands.rss" />

## ✅ SVG Icons - Automatic Registration

_Fonte: `svg-icons-automatic-registration.md`_

# ✅ SVG Icons - Automatic Registration

**Data**: 2026-03-30  
**Stato**: ✅ **CORRETTO**

## 🎯 Concetto Chiave

**Gli SVG vengono registrati AUTOMATICAMENTE da Laravel!**

Non serve:
- ❌ Service Provider personalizzati
- ❌ Registrazione manuale con FilamentAsset
- ❌ Blade::anonymousComponentPath()

Basta:
- ✅ Mettere i file SVG in `resources/svg/`
- ✅ Usare `<x-svg name="folder.icon-name" />`

## 📁 Directory Structure

```
laravel/Modules/UI/resources/svg/
└── brands/
    ├── facebook.svg    → <x-svg name="brands.facebook" />
    ├── twitter.svg     → <x-svg name="brands.twitter" />
    ├── youtube.svg     → <x-svg name="brands.youtube" />
    ├── telegram.svg    → <x-svg name="brands.telegram" />
    ├── whatsapp.svg    → <x-svg name="brands.whatsapp" />
    └── rss.svg         → <x-svg name="brands.rss" />

#### ✅ SVG Icons - Automatic Registration COMPLETE

_Fonte: `svg-icons-complete.md`_

### ✅ SVG Icons - Automatic Registration COMPLETE

**Data**: 2026-03-30  
**Stato**: ✅ **COMPLETATO**

#### 🎯 Concetto Chiave

**Gli SVG vengono registrati AUTOMATICAMENTE da Filament!**

#### 📁 SVG Files Created (6)

**Path**: `laravel/Modules/UI/resources/svg/brands/`

| File | Icon Name | Usage |
|------|-----------|-------|
| `facebook.svg` | `ui-brands.facebook` | `<x-filament::icon icon="ui-brands.facebook" />` |
| `twitter.svg` | `ui-brands.twitter` | `<x-filament::icon icon="ui-brands.twitter" />` |
| `youtube.svg` | `ui-brands.youtube` | `<x-filament::icon icon="ui-brands.youtube" />` |
| `telegram.svg` | `ui-brands.telegram` | `<x-filament::icon icon="ui-brands.telegram" />` |
| `whatsapp.svg` | `ui-brands.whatsapp` | `<x-filament::icon icon="ui-brands.whatsapp" />` |
| `rss.svg` | `ui-brands.rss` | `<x-filament::icon icon="ui-brands.rss" />` |

#### 🔧 How It Works

##### Automatic Registration

```
Modules/UI/resources/svg/brands/facebook.svg
  ↓
```


<a id="ui-api-98e9364b12"></a>

## UI api

Fonte `wiki/ui/UI-api.md`

-------------------------------------------------------------------------------------------------
Render HTTP JSON Responses for API-based Projects in Laravel
https://codebrisk.com/blog/render-http-json-responses-for-api-based-projects-in-laravel
composer require kennedy-osaze/laravel-api-response
---------------------------------------------------------------------------------------------


<a id="ui-blocks-28be894e12"></a>

## UI blocks

Fonte `wiki/ui/UI-blocks.md`

https://github.com/whitecube/nova-flexible-content

https://filamentphp.com/plugins/statik-flexible-content-blocks

https://tailblocks.cc/
https://tailwindcomponents.com/
https://flowbite.com/docs/getting-started/introduction/
https://merakiui.com/
https://tailwindui.com/
https://www.tailwindtoolbox.com/
https://tw-elements.com/docs/standard/navigation/navbar/

https://freefrontend.com/tailwind-navbars/

https://preline.co/docs/mega-menu.html


<a id="ui-carousel-slider-a7095e868d"></a>

## UI carousel slider

Fonte `wiki/ui/UI-carousel-slider.md`

https://www.embla-carousel.com/examples/predefined/

https://tw-elements.com/docs/standard/components/carousel/

https://keen-slider.io/examples

https://thefullstack.network/u/MananTank/project/blaze-slider-the-fastest-slider-library


<a id="ui-chunk-546f3e16d3"></a>

## UI chunk

Fonte `wiki/ui/UI-chunk.md`

https://github.com/owainjones74/filament-chunked-file-uploads/tree/main


<a id="ui-ci-040bb97db3"></a>

## UI ci

Fonte `wiki/ui/UI-ci.md`

---------------------------------------------------------------------------------------------------
Automatic Code formatting for Apps with Laravel Code Style
https://codebrisk.com/blog/automatic-code-formatting-for-apps-with-laravel-code-style
composer require jubeki/laravel-code-style --dev
---------------------------------------------------------------------------------------------------
Control the Complexity of Php Methods by Checking Arguments
https://codebrisk.com/blog/control-the-complexity-of-php-methods-by-checking-arguments
composer require degraciamathieu/php-arguments-detector --dev
------------------------------------------------------------------------------------------------------


<a id="ui-custom-firm-fields-2a42b233a1"></a>

## UI custom firm fields

Fonte `wiki/ui/UI-custom-firm-fields.md`

https://github.com/tanthammar/filament-extras

//--- with nested ?
https://github.com/saade/filament-extra

https://laracasts.com/discuss/channels/livewire/laravel-filament-custom-field-call-function


<a id="ui-custom-theme-74fce82785"></a>

## UI custom theme

Fonte `wiki/ui/UI-custom-theme.md`

https://blog.jpat.dev/build-custom-components-inside-a-filament-v3-panel-with-livewire-and-tailwindcss

php artisan make:filament-theme admin

add resources/css/filament/admin/theme.css entry to vite.config.js

in app/Providers/Filament/AdminPanelProvider.php
->viteTheme('resources/css/filament/admin/theme.css')


<a id="ui-eav-d793ee6dc0"></a>

## UI eav

Fonte `wiki/ui/UI-eav.md`

https://github.com/yemenpoint/filament-custom-fields


<a id="ui-effetcts-ebc7688fc1"></a>

## UI effetcts

Fonte `wiki/ui/UI-effetcts.md`

https://mridul2820.github.io/css-js/

https://github.com/Mridul2820/css-js

https://www.mridul.tech/projects/3d-responsive-flip-card-effect

https://codepen.io/eshnil/pen/NWRwyvb

https://codebase-frontend-library.github.io/codebase-5/docs/7-alpinejs-components/animations/

Aceternity
https://ui.aceternity.com/components/typewriter-effect

Motion


<a id="ui-filament-a7e33892e6"></a>

## UI filament

Fonte `wiki/ui/UI-filament.md`

https://github.com/savannabits/filament-signature-pad

https://github.com/bezhanSalleh/filament-exceptions?tab=readme-ov-file

https://github.com/shuvroroy/filament-spatie-laravel-health

--- Select Tree ---
https://filamentphp.com/plugins/saade-adjacency-list
https://filamentphp.com/plugins/codewithdennis-select-tree
https://github.com/beholdr/filament-trilist


<a id="ui-flip-cards-cce78a79c7"></a>

## UI flip cards

Fonte `wiki/ui/UI-flip-cards.md`

https://github.com/Mridul2820/css-js/tree/master/CSS-Projects/3d-responsive-flip-card-effect

https://codepen.io/desandro/pen/LmWozd

https://codepen.io/riizkyyrmdnn/pen/dyaKgxJ

https://dev.to/adetutu/how-to-design-a-css-card-flip-animation-creating-flipping-cards-on-hover-5ha6

https://www.smashingmagazine.com/2020/02/magic-flip-cards-common-sizing-problem/

https://helpcenter.flourish.studio/hc/en-us/articles/8761537838095-How-to-create-flip-cards-with-custom-HTML


<a id="ui-global-search-e203a296ce"></a>

## UI global search

Fonte `wiki/ui/UI-global-search.md`

https://github.com/spatie/laravel-searchable


<a id="ui-links-30445ad4a6"></a>

## UI links

Fonte `wiki/ui/UI-links.md`

---------------------------------------------------------------------------------------------------
Laravel URL Redirects with Optional Protected Url Passwords
https://codebrisk.com/blog/laravel-url-redirects-with-optional-protected-url-passwords
composer require yorcreative/laravel-urlshortener
---------------------------------------------------------------------------------------------------


<a id="ui-media-3f6b29a98d"></a>

## UI media

Fonte `wiki/ui/UI-media.md`

https://naxon.dev/blog/laravel-media-library-load-only-1st-picture-efficiently

https://www.answeroverflow.com/m/1158821463168659496


<a id="ui-megamenu-bcd83ec3ac"></a>

## UI megamenu

Fonte `wiki/ui/UI-megamenu.md`

https://www.tailwindtoolbox.com/components/megamenu

https://tw-elements.com/docs/standard/navigation/mega-menu/

https://flowbite.com/docs/components/mega-menu/

https://kopi.dev/tailwind/navbar-responsive-mega-menu-using-tailwind-ui/

https://medium.com/themesberg-blog/how-to-build-a-mega-menu-with-tailwind-css-and-flowbite-8fd7143daad2


<a id="ui-navbar-21adb94727"></a>

## UI navbar

Fonte `wiki/ui/UI-navbar.md`

https://tw-elements.com/docs/standard/navigation/navbar/

https://flowbite.com/docs/components/navbar/

https://tailwindflex.com/tag/navbar

https://freefrontend.com/tailwind-navbars/


<a id="ui-page-builder-3fa8cd5904"></a>

## UI page builder

Fonte `wiki/ui/UI-page-builder.md`

https://medium.com/landing-page-tips/5-best-drag-drop-tailwind-css-page-builders-9c251758d891


<a id="ui-qrcode-8c34d2e22e"></a>

## UI qrcode

Fonte `wiki/ui/UI-qrcode.md`

https://github.com/tecnickcom/TCPDF

simplesoftwareio/simple-qrcode  
https://laravel-news.com/package/simplesoftwareio-simple-qrcode

https://github.com/giauphan/laravel-qr-code


<a id="ui-ratings-70ecf348c3"></a>

## UI ratings

Fonte `wiki/ui/UI-ratings.md`

-------------------------------------------------------------------------------------------------
Add Ratings and Reviews for Laravel's Eloquent Models
https://codebrisk.com/blog/add-ratings-and-reviews-for-laravel-s-eloquent-models
composer require mtvs/laravel-reviews
https://github.com/mtvs/eloquent-aggregate-rating
-------------------------------------------------------------------------------------------------


<a id="ui-tailwind-themes-7406baef40"></a>

## UI tailwind themes

Fonte `wiki/ui/UI-tailwind-themes.md`

https://dev.to/mariann93502220/30-free-tailwind-css-templates-to-kick-start-your-next-project-3igo

https://merakiui.com/


<a id="ui-test-41f9493d87"></a>

## UI test

Fonte `wiki/ui/UI-test.md`


<a id="ui-theme-d1afb384c6"></a>

## UI theme

Fonte `wiki/ui/UI-theme.md`

https://dev.to/themesberg/how-to-build-a-blog-template-with-tailwind-css-and-flowbite-5e4n

https://tailwindcomponents.com/component/social-media-layout

https://tailwindcomponents.com/component/tailwind-css-sigup-form

https://tailwindcomponents.com/component/blog-page

https://tailwindcomponents.com/component/blog-homepage

https://tailwindcomponents.com/component/free-tailwind-css-blogs-component

---- repo
https://github.com/ixartz/Astro-boilerplate
https://github.com/abhinavs/cookie
https://github.com/reeseschultz/11r
https://github.com/timlrx/tailwind-nextjs-starter-blog
https://github.com/shenlu89/jekyll-tailwindcss-starter

--- paid
https://web3templates.com/templates/stablo-minimal-blog-website-template
https://uideck.com/templates/clarity-tailwind-blog/


<a id="ui-ubuntu-e697809700"></a>

## UI ubuntu

Fonte `wiki/ui/UI-ubuntu.md`

sudo apt-get install jpegoptim
sudo apt-get install optipng
sudo apt-get install pngquant // For PNG Image
sudo npm install -g svgo
sudo apt-get install gifsicle
sudo apt-get install webp
sudo apt-get install libavif-bin # minimum 0.9.3


<a id="ui-widgets-63a5dcc9f9"></a>

## UI widgets

Fonte `wiki/ui/UI-widgets.md`

https://ahmedash.dev/blog/laravel-core-bits/volt-live-users-stats/


<a id="block-rendering-and-optional-services-3c1d442f5f"></a>

## Block rendering e servizi opzionali

Fonte `wiki/concepts/block-rendering-and-optional-services.md`

#### Scopo

Il modulo **UI** fornisce componenti Blade/Livewire riusabili per pagine marketing e admin. Due filiere distinte:

1. **Block CMS** — composizione pagina da blocchi JSON (Filament Blocks).
2. **Mappa interattiva** — widget Livewire con marker e filtri (opzionale senza modulo Geo).

#### Catena di utilizzo — Block

```mermaid
flowchart LR
  A[Filament Blocks in Modules/*/Filament/Blocks] --> B[GetAllBlocksAction]
  B --> C[ComponentFileData collection]
  D[x-render.blocks v1/v2] --> E[x-render.block]
  E --> F[Render\Block]
  F --> G[GetLocalizedBlockDataAction]
  G --> H{Modulo Cms presente?}
  H -->|sì| I[Cms GetLocalizedBlockDataAction]
  H -->|no| J[pass-through view data]
  F --> K[view Blade del blocco]
```

| Artefatto | Ruolo | Consumer noti |
|-----------|-------|---------------|
| `GetAllBlocksAction` | Scansiona `Modules/*/Filament/Blocks/*.php` e produce catalogo `ComponentFileData` | Inventario componenti (`_components.json`); tooling admin (nessun caller PHP diretto nel mono attuale) |
| `View\Components\Render\Block` | Risolve view del singolo blocco + dati localizzati | `resources/views/components/render/blocks/v1.blade.php`, `v2.blade.php`; `User/resources/views/filament/pages/home.blade.php` (`<x-render.block>`) |
| `GetLocalizedBlockDataAction` | Bridge verso Cms opzionale | Solo `Render\Block::render()` |
| `Filament/Blocks/*` | Definizione schema blocchi (Page, Post, Contact, …) | Filament page builder cross-modulo |

#### Catena di utilizzo — Mappa

| Artefatto | Ruolo | Consumer noti |
|-----------|-------|---------------|
| `InteractiveMap` (Livewire) | Marker, filtri, export, geocoding | `resources/views/livewire/components/map/interactive-map.blade.php`; integrazione documentata in `docs/map-integration-guide.md` |
| `MapServiceContract` | Contratto marker/stats/export | **nessuno**: non è legato al container |
| `GeocodingServiceContract` | Contratto ricerca indirizzi | **nessuno**: non è legato al container |
| `NullMapServiceAdapter` / `NullGeocodingServiceAdapter` | Implementazioni nulle dei due contratti | **nessuno**: nessun provider le registra |

Le tre righe qui sopra dicevano il contrario — «Registrato in `UIServiceProvider` →
`NullMapService` di default», «Container Laravel (singleton)» — e sono state
corrette il 2026-11-20 perché il codice dice un'altra cosa, da sempre
(base_quaeris_fila5#247). `UIServiceProvider` non contiene **nessun** binding, e
lo dichiara nel proprio commento a riga 16: *«Nessun binding Geo/Map/Location:
dominio geografico non appartiene a UI»*. Il provider e questo documento si
contraddicevano, e il provider aveva ragione.

Quindi oggi il pattern null object **non è attivo**: i due contratti hanno una
sola implementazione ciascuno e niente le risolve. Chiedere
`app(MapServiceContract::class)` solleva un errore di risoluzione, non restituisce
un fallback. Chi vuole il fallback deve prima aggiungere il binding.

C'erano anche, fino al 2026-11-20, due copie carattere per carattere dei due
Adapter in `app/Services/Map/`, cancellate con tutte le altre classi di
`app/Services/`: erano doppioni morti, non il fallback che questo documento
descriveva.

Quando il modulo **Geo** sarà installato, il binding da aggiungere (non da
sostituire: non c'è) va in `UIServiceProvider`, e `InteractiveMap` non si tocca.

| `MapServiceContract` | Contratto marker/stats/export | Registrato in `UIServiceProvider` → `NullMapService` di default |
| `GeocodingServiceContract` | Contratto ricerca indirizzi | `NullGeocodingService` di default |
| `NullMapService` / `NullGeocodingService` | Fallback quando Geo assente | Container Laravel (singleton) |

Quando il modulo **Geo** sarà installato, sostituire il binding in `UIServiceProvider` senza toccare `InteractiveMap`.

#### Regola PHPStan

- Non importare `Modules\Geo\*` o `Modules\Cms\*` nel consumer UI.
- Usare contratti/action locali + `class_exists()` per delega opzionale.
- Array dinamici: normalizzare chiavi stringa prima del passaggio a servizi tipizzati (vedi [phpstan-dynamic-array-normalization](../concepts/phpstan-dynamic-array-normalization.md)).

#### Verifica

```bash
cd laravel && ./vendor/bin/phpstan analyse Modules/UI
```


<a id="chartjs-datalabels-multiple-labels-complete-guide-0e33d6ff1f"></a>

## Guida Completa: Multiple Labels con chartjs-plugin-datalabels in Filament 5.x (Modulo UI)

Fonte `charts/chartjs-datalabels-multiple-labels-complete-guide.md`

**Versione:** 1.0
**Data:** Gennaio 2026
**Target:** Filament 5.x, Laravel 12.x, Modulo UI
**Livello:** Guida "a prova di stupido" - passo dopo passo

> **Riferimento Ufficiale:** [chartjs-plugin-datalabels - Multiple Labels Sample](https://chartjs-plugin-datalabels.netlify.app/samples/advanced/multiple-labels.html)
> **Guida Generale:** [Guida Completa Chart Module](#chartjs-datalabels-multiple-labels-complete-guide-0e33d6ff1f)

---

#### 📋 Indice

1. [Introduzione](#chartjs-datalabels-multiple-labels-complete-guide-0e33d6ff1f-introduzione)
2. [Prerequisiti Modulo UI](#chartjs-datalabels-multiple-labels-complete-guide-0e33d6ff1f-prerequisiti-modulo-ui)
3. [Installazione nel Modulo UI](#chartjs-datalabels-multiple-labels-complete-guide-0e33d6ff1f-installazione-nel-modulo-ui)
4. [Configurazione Widget UI](#chartjs-datalabels-multiple-labels-complete-guide-0e33d6ff1f-configurazione-widget-ui)
5. [Esempi Specifici UI](#chartjs-datalabels-multiple-labels-complete-guide-0e33d6ff1f-esempi-specifici-ui)
6. [Integrazione con Componenti UI](#chartjs-datalabels-multiple-labels-complete-guide-0e33d6ff1f-integrazione-con-componenti-ui)
7. [Troubleshooting UI](#chartjs-datalabels-multiple-labels-complete-guide-0e33d6ff1f-troubleshooting-ui)

---

<a id="chartjs-datalabels-multiple-labels-complete-guide-0e33d6ff1f-introduzione"></a>

#### Introduzione

Questa guida è specifica per l'uso di **multiple labels** con `chartjs-plugin-datalabels` nei **widget del modulo UI** in Filament 5.x.

**Differenze con Chart Module:**
- Il modulo UI si concentra su componenti riutilizzabili e design system
- I widget UI devono essere compatibili con il tema attivo
- Le configurazioni devono rispettare le linee guida AGID (se applicabili)

**Per la guida completa generale, vedere:**
- [Guida Completa Chart Module](#chartjs-datalabels-multiple-labels-complete-guide-0e33d6ff1f)

---

<a id="chartjs-datalabels-multiple-labels-complete-guide-0e33d6ff1f-prerequisiti-modulo-ui"></a>

#### Prerequisiti Modulo UI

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

<a id="chartjs-datalabels-multiple-labels-complete-guide-0e33d6ff1f-installazione-nel-modulo-ui"></a>

#### Installazione nel Modulo UI

##### ⚠️ IMPORTANTE: Plugin Registrato nel Modulo Chart (Centralizzazione)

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

Per dettagli completi, vedere [chart-assets-centralization-rule.md](../../../chart/docs/chart-assets-centralization-rule.md).

##### Se Usi un Panel Separato per UI

Se il modulo UI ha un **panel Filament separato**, devi:

1. **Installa il plugin:**
   ```bash
cd ./laravel/Modules/UI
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

<a id="chartjs-datalabels-multiple-labels-complete-guide-0e33d6ff1f-configurazione-widget-ui"></a>

#### Configurazione Widget UI

##### Pattern Base per Widget UI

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

##### Integrazione con Design System UI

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

<a id="chartjs-datalabels-multiple-labels-complete-guide-0e33d6ff1f-esempi-specifici-ui"></a>

#### Esempi Specifici UI

##### Esempio 1: Widget Statistiche UI con Multiple Labels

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

##### Esempio 2: Widget Componenti UI con Doughnut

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

<a id="chartjs-datalabels-multiple-labels-complete-guide-0e33d6ff1f-integrazione-con-componenti-ui"></a>

#### Integrazione con Componenti UI

##### Widget UI in Dashboard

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

##### Personalizzazione per Tema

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

<a id="chartjs-datalabels-multiple-labels-complete-guide-0e33d6ff1f-troubleshooting-ui"></a>

#### Troubleshooting UI

##### Problema: Widget UI Non Mostra Labels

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

##### Problema: Colori Non Compatibili con Tema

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

#### Collegamenti e Riferimenti

##### Documentazione Modulo UI

- [Filament Chart.js Guide](../../charts/filament-chart-js-guide.md)
- [UI Components Documentation](../../components/readme.md)

- [UI Components Documentation](../reference/raccolta-interfaccia.md#readme-84e458b4ef)

##### Documentazione Generale

- [Guida Completa Chart Module](#chartjs-datalabels-multiple-labels-complete-guide-0e33d6ff1f)
- [Filament 5.x Installation Guide](../../../chart/docs/filament-5-installation-guide.md)
- [SimpleChartWidget con Sfondi](../../<nome progetto>/docs/simplechartwidget-labels-backgrounds.md) - ⭐ Esempio completo con sfondi ottimizzati per UI/UX

##### Documentazione Ufficiale

- [chartjs-plugin-datalabels - Multiple Labels](https://chartjs-plugin-datalabels.netlify.app/samples/advanced/multiple-labels.html)
- [Filament 5.x - Charts Widgets](https://filamentphp.com/docs/5.x/widgets/charts)

---

**Versione:** 1.0
**Ultimo Aggiornamento:** Gennaio 2026
**Mantenuto da:** <nome progetto> Development Team
