# domain-07

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/filament-dropdown-avatar-components.md`

# Componenti Dropdown, Avatar e Loading Indicator di Filament

## Indice
- [Panoramica](#panoramica)
- [Componente Dropdown](#componente-dropdown)
- [Componente Avatar](#componente-avatar)
- [Componente Loading Indicator](#componente-loading-indicator)
- [Implementazione nel Dropdown Utente](#implementazione-nel-dropdown-utente)
- [Best Practices](#best-practices)

## Panoramica

Questo documento descrive l'utilizzo corretto dei componenti Blade nativi di Filament per dropdown, avatar e indicatori di caricamento . Questi componenti offrono un'interfaccia utente coerente e professionale, seguendo le convenzioni di design di Filament.

## Componente Dropdown

### Struttura Base

Il componente Dropdown di Filament è composto da tre parti principali:

1. **Trigger** - L'elemento che attiva l'apertura del dropdown
2. **List** - Il contenitore degli elementi del dropdown
3. **Item** - Gli elementi individuali all'interno del dropdown

```blade
<x-filament::dropdown>
    <x-slot name="trigger">
        <!-- Contenuto del trigger -->
    </x-slot>

    <!-- Elementi del dropdown -->
    <x-filament::dropdown.list>
        <x-filament::dropdown.item href="#" icon="heroicon-o-user">
            Profilo
        </x-filament::dropdown.item>
    </x-filament::dropdown.list>
</x-filament::dropdown>
```

### Posizionamento

È possibile controllare il posizionamento del dropdown rispetto al trigger:

```blade
<x-filament::dropdown placement="bottom-start">
    <!-- Contenuto -->
</x-filament::dropdown>
```

Opzioni di posizionamento:
- `top`
- `top-start`
- `top-end`
- `right`
- `right-start`
- `right-end`
- `bottom` (predefinito)
- `bottom-start`
- `bottom-end`
- `left`
- `left-start`
- `left-end`

### Larghezza

È possibile controllare la larghezza del dropdown:

```blade
<x-filament::dropdown width="xs">
    <!-- Contenuto -->
</x-filament::dropdown>
```

Opzioni di larghezza:
- `xs` - 20rem
- `sm` - 24rem
- `md` - 28rem
- `lg` - 32rem
- `xl` - 36rem
- `2xl` - 42rem
- `3xl` - 48rem
- `4xl` - 56rem
- `5xl` - 64rem
- `6xl` - 72rem
- `7xl` - 80rem
- `screen-sm` - 640px
- `screen-md` - 768px
- `screen-lg` - 1024px
- `screen-xl` - 1280px
- `screen-2xl` - 1536px

### Elementi con Icone

```blade
<x-filament::dropdown.item icon="heroicon-o-user">
    Profilo
</x-filament::dropdown.item>
```

### Elementi con Badge

```blade
<x-filament::dropdown.item>
    Notifiche

    <x-slot name="badge">
        3
    </x-slot>
</x-filament::dropdown.item>
```

### Elementi con Colore

```blade
<x-filament::dropdown.item icon="heroicon-o-trash" color="danger">
    Elimina
</x-filament::dropdown.item>
```

## Componente Avatar

### Utilizzo Base

```blade
<x-filament::avatar
    src="https://example.com/avatar.jpg"
    alt="John Doe"
/>
```

### Dimensioni

```blade
<x-filament::avatar
    src="https://example.com/avatar.jpg"
    alt="John Doe"
    size="md"
/>
```

Opzioni di dimensione:
- `xs` - 1.5rem (24px)
- `sm` - 2rem (32px)
- `md` (predefinito) - 2.5rem (40px)
- `lg` - 3rem (48px)
- `xl` - 4rem (64px)

### Arrotondamento

```blade
<x-filament::avatar
    src="https://example.com/avatar.jpg"
    alt="John Doe"
    circular
/>
```

### Avatar Generati Automaticamente

Se non viene fornito un URL dell'immagine, Filament genererà automaticamente un avatar basato sulle iniziali dell'utente:

```blade
<x-filament::avatar
    alt="John Doe"
/>
```

## Componente Loading Indicator

### Utilizzo Base

```blade
<x-filament::loading-indicator class="h-5 w-5" />
```

### Dimensioni

```blade
<x-filament::loading-indicator class="h-10 w-10" />
```

### Colori

```blade
<x-filament::loading-indicator class="h-5 w-5 text-primary-500" />
```

## Implementazione nel Dropdown Utente

Ecco un esempio completo di implementazione del dropdown utente utilizzando i componenti nativi di Filament:

```blade
<x-filament::dropdown placement="bottom-end" width="xs">
    <x-slot name="trigger">
        <button class="flex items-center text-sm font-medium text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300 focus:outline-none transition duration-150 ease-in-out">
            <x-filament::avatar
                :src="$user?->profile_photo_url"
                :alt="$user?->name"
                size="md"
                class="ring-2 ring-white ring-opacity-50 shadow-sm"
            />

            <div class="ml-1">
                <x-filament::icon
                    name="heroicon-o-chevron-down"
                    class="h-4 w-4"
                />
            </div>
        </button>
    </x-slot>

    <x-filament::dropdown.list>
        <div class="px-4 py-2 text-xs text-gray-400">
            {{ __('Manage Account') }}
        </div>

        <x-filament::dropdown.item href="{{ route('profile.show') }}" icon="heroicon-o-user">
            {{ __('Profile') }}
        </x-filament::dropdown.item>

        <x-filament::dropdown.item href="{{ route('profile.show') }}" icon="heroicon-o-cog-6-tooth">
            {{ __('Settings') }}
        </x-filament::dropdown.item>

        <x-filament::dropdown.separator />

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <x-filament::dropdown.item
                href="{{ route('logout') }}"
                icon="heroicon-o-arrow-right-on-rectangle"
                tag="button"
                type="submit"
            >
                {{ __('Log Out') }}
            </x-filament::dropdown.item>
        </form>
    </x-filament::dropdown.list>
</x-filament::dropdown>
```

## Best Practices

1. **Utilizzare sempre i componenti nativi di Filament** per mantenere la coerenza visiva
2. **Evitare di personalizzare eccessivamente i componenti** per mantenere l'esperienza utente coerente
3. **Utilizzare le proprietà fornite dai componenti** invece di aggiungere classi CSS personalizzate
4. **Seguire le convenzioni di Filament** per i nomi delle icone e i colori
5. **Utilizzare i componenti in modo semantico** (ad esempio, utilizzare il colore `danger` per le azioni distruttive)

## Risorse Utili

- [Documentazione Dropdown di Filament](https://filamentphp.com/docs/3.x/support/blade-components/dropdown)
- [Documentazione Avatar di Filament](https://filamentphp.com/docs/3.x/support/blade-components/avatar)
- [Documentazione Loading Indicator di Filament](https://filamentphp.com/docs/3.x/support/blade-components/loading-indicator)
- [Documentazione Icone di Filament](https://filamentphp.com/docs/3.x/support/icons)
# Componenti Dropdown, Avatar e Loading Indicator di Filament

## Indice
- [Panoramica](#panoramica)
- [Componente Dropdown](#componente-dropdown)
- [Componente Avatar](#componente-avatar)
- [Componente Loading Indicator](#componente-loading-indicator)
- [Implementazione nel Dropdown Utente](#implementazione-nel-dropdown-utente)
- [Best Practices](#best-practices)

## Panoramica

Questo documento descrive l'utilizzo corretto dei componenti Blade nativi di Filament per dropdown, avatar e indicatori di caricamento . Questi componenti offrono un'interfaccia utente coerente e professionale, seguendo le convenzioni di design di Filament.

## Componente Dropdown

### Struttura Base

Il componente Dropdown di Filament è composto da tre parti principali:

1. **Trigger** - L'elemento che attiva l'apertura del dropdown
2. **List** - Il contenitore degli elementi del dropdown
3. **Item** - Gli elementi individuali all'interno del dropdown

```blade
<x-filament::dropdown>
    <x-slot name="trigger">
        <!-- Contenuto del trigger -->
    </x-slot>

    <!-- Elementi del dropdown -->
    <x-filament::dropdown.list>
        <x-filament::dropdown.item href="#" icon="heroicon-o-user">
            Profilo
        </x-filament::dropdown.item>
    </x-filament::dropdown.list>
</x-filament::dropdown>
```

### Posizionamento

È possibile controllare il posizionamento del dropdown rispetto al trigger:

```blade
<x-filament::dropdown placement="bottom-start">
    <!-- Contenuto -->
</x-filament::dropdown>
```

Opzioni di posizionamento:
- `top`
- `top-start`
- `top-end`
- `right`
- `right-start`
- `right-end`
- `bottom` (predefinito)
- `bottom-start`
- `bottom-end`
- `left`
- `left-start`
- `left-end`

### Larghezza

È possibile controllare la larghezza del dropdown:

```blade
<x-filament::dropdown width="xs">
    <!-- Contenuto -->
</x-filament::dropdown>
```

Opzioni di larghezza:
- `xs` - 20rem
- `sm` - 24rem
- `md` - 28rem
- `lg` - 32rem
- `xl` - 36rem
- `2xl` - 42rem
- `3xl` - 48rem
- `4xl` - 56rem
- `5xl` - 64rem
- `6xl` - 72rem
- `7xl` - 80rem
- `screen-sm` - 640px
- `screen-md` - 768px
- `screen-lg` - 1024px
- `screen-xl` - 1280px
- `screen-2xl` - 1536px

### Elementi con Icone

```blade
<x-filament::dropdown.item icon="heroicon-o-user">
    Profilo
</x-filament::dropdown.item>
```

### Elementi con Badge

```blade
<x-filament::dropdown.item>
    Notifiche

    <x-slot name="badge">
        3
    </x-slot>
</x-filament::dropdown.item>
```

### Elementi con Colore

```blade
<x-filament::dropdown.item icon="heroicon-o-trash" color="danger">
    Elimina
</x-filament::dropdown.item>
```

## Componente Avatar

### Utilizzo Base

```blade
<x-filament::avatar
    src="https://example.com/avatar.jpg"
    alt="John Doe"
/>
```

### Dimensioni

```blade
<x-filament::avatar
    src="https://example.com/avatar.jpg"
    alt="John Doe"
    size="md"
/>
```

Opzioni di dimensione:
- `xs` - 1.5rem (24px)
- `sm` - 2rem (32px)
- `md` (predefinito) - 2.5rem (40px)
- `lg` - 3rem (48px)
- `xl` - 4rem (64px)

### Arrotondamento

```blade
<x-filament::avatar
    src="https://example.com/avatar.jpg"
    alt="John Doe"
    circular
/>
```

### Avatar Generati Automaticamente

Se non viene fornito un URL dell'immagine, Filament genererà automaticamente un avatar basato sulle iniziali dell'utente:

```blade
<x-filament::avatar
    alt="John Doe"
/>
```

## Componente Loading Indicator

### Utilizzo Base

```blade
<x-filament::loading-indicator class="h-5 w-5" />
```

### Dimensioni

```blade
<x-filament::loading-indicator class="h-10 w-10" />
```

### Colori

```blade
<x-filament::loading-indicator class="h-5 w-5 text-primary-500" />
```

## Implementazione nel Dropdown Utente

Ecco un esempio completo di implementazione del dropdown utente utilizzando i componenti nativi di Filament:

```blade
<x-filament::dropdown placement="bottom-end" width="xs">
    <x-slot name="trigger">
        <button class="flex items-center text-sm font-medium text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300 focus:outline-none transition duration-150 ease-in-out">
            <x-filament::avatar
                :src="$user?->profile_photo_url"
                :alt="$user?->name"
                size="md"
                class="ring-2 ring-white ring-opacity-50 shadow-sm"
            />

            <div class="ml-1">
                <x-filament::icon
                    name="heroicon-o-chevron-down"
                    class="h-4 w-4"
                />
            </div>
        </button>
    </x-slot>

    <x-filament::dropdown.list>
        <div class="px-4 py-2 text-xs text-gray-400">
            {{ __('Manage Account') }}
        </div>

        <x-filament::dropdown.item href="{{ route('profile.show') }}" icon="heroicon-o-user">
            {{ __('Profile') }}
        </x-filament::dropdown.item>

        <x-filament::dropdown.item href="{{ route('profile.show') }}" icon="heroicon-o-cog-6-tooth">
            {{ __('Settings') }}
        </x-filament::dropdown.item>

        <x-filament::dropdown.separator />

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <x-filament::dropdown.item
                href="{{ route('logout') }}"
                icon="heroicon-o-arrow-right-on-rectangle"
                tag="button"
                type="submit"
            >
                {{ __('Log Out') }}
            </x-filament::dropdown.item>
        </form>
    </x-filament::dropdown.list>
</x-filament::dropdown>
```

## Best Practices

1. **Utilizzare sempre i componenti nativi di Filament** per mantenere la coerenza visiva
2. **Evitare di personalizzare eccessivamente i componenti** per mantenere l'esperienza utente coerente
3. **Utilizzare le proprietà fornite dai componenti** invece di aggiungere classi CSS personalizzate
4. **Seguire le convenzioni di Filament** per i nomi delle icone e i colori
5. **Utilizzare i componenti in modo semantico** (ad esempio, utilizzare il colore `danger` per le azioni distruttive)

## Risorse Utili

- [Documentazione Dropdown di Filament](https://filamentphp.com/docs/3.x/support/blade-components/dropdown)
- [Documentazione Avatar di Filament](https://filamentphp.com/docs/3.x/support/blade-components/avatar)
- [Documentazione Loading Indicator di Filament](https://filamentphp.com/docs/3.x/support/blade-components/loading-indicator)
- [Documentazione Icone di Filament](https://filamentphp.com/docs/3.x/support/icons)


---

## Fonte: `docs/filament-dropdown-avatar-usage.md`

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

```blade
<x-filament::avatar
    :src="$user?->profile_photo_url"
    :alt="$user?->name"
    size="md"
    class="ring-2 ring-white ring-opacity-50 shadow-sm"
/>
```

### Proprietà dell'Avatar

| Proprietà | Descrizione | Valori possibili |
|-----------|-------------|------------------|
| `src` | URL dell'immagine | Stringa URL |
| `alt` | Testo alternativo | Stringa |
| `size` | Dimensione dell'avatar | `xs`, `sm`, `md`, `lg`, `xl` |
| `class` | Classi CSS aggiuntive | Stringa di classi CSS |

## Dropdown Utente con Alpine.js

, il dropdown utente è implementato utilizzando Alpine.js per la gestione degli stati e delle transizioni. Questo approccio è preferito rispetto all'utilizzo diretto di `x-filament::dropdown` quando si necessita di maggiore controllo sull'interattività e sull'aspetto del dropdown.

### Gestione degli Utenti Autenticati e Non Autenticati

Il componente user-dropdown gestisce sia gli utenti autenticati che quelli non autenticati:

- Per gli utenti autenticati, mostra un dropdown con avatar e opzioni come profilo, impostazioni e logout
- Per gli utenti non autenticati, mostra i link di login e registrazione

Questo comportamento è implementato utilizzando la condizione `@if(auth()->check())` che verifica se l'utente è autenticato.

### Esempio di Implementazione del Dropdown Utente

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

## Pagine Volt e Folio

Quando si utilizzano Volt e Folio insieme, è importante seguire alcune regole specifiche per evitare errori.

### Struttura Corretta di una Pagina Volt in Folio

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

### Regole Importanti per Volt e Folio

1. **Direttiva @volt obbligatoria**: Quando si utilizzano componenti Volt anonimi in pagine Folio, la direttiva `@volt` è obbligatoria
2. **Layout tramite $this->layout()**: Utilizzare `$this->layout()` invece di wrappare il contenuto in un componente layout
3. **Mount tramite $this->mount()**: Utilizzare `$this->mount()` per la logica di inizializzazione
4. **Separazione delle direttive PHP**: Utilizzare `@php` per le direttive Folio e `<?php` all'interno di `@volt` per la logica Volt

## Gestione delle Traduzioni

Le traduzioni per il dropdown utente sono definite nei file di traduzione di Laravel sotto il namespace `auth.user_dropdown`. È importante seguire lo standard di  per le traduzioni, utilizzando sempre le chiavi di traduzione appropriate e mantenendo la coerenza tra le diverse lingue.
Le traduzioni per il dropdown utente sono definite nei file di traduzione di Laravel sotto il namespace `auth.user_dropdown`. È importante seguire lo standard di <nome progetto> per le traduzioni, utilizzando sempre le chiavi di traduzione appropriate e mantenendo la coerenza tra le diverse lingue.
Le traduzioni per il dropdown utente sono definite nei file di traduzione di Laravel sotto il namespace `auth.user_dropdown`. È importante seguire lo standard di  per le traduzioni, utilizzando sempre le chiavi di traduzione appropriate e mantenendo la coerenza tra le diverse lingue.
Le traduzioni per il dropdown utente sono definite nei file di traduzione di Laravel sotto il namespace `auth.user_dropdown`. È importante seguire lo standard di <nome progetto> per le traduzioni, utilizzando sempre le chiavi di traduzione appropriate e mantenendo la coerenza tra le diverse lingue.
Le traduzioni per il dropdown utente sono definite nei file di traduzione di Laravel sotto il namespace `auth.user_dropdown`. È importante seguire lo standard di  per le traduzioni, utilizzando sempre le chiavi di traduzione appropriate e mantenendo la coerenza tra le diverse lingue.
Le traduzioni per il dropdown utente sono definite nei file di traduzione di Laravel sotto il namespace `auth.user_dropdown`. È importante seguire lo standard di <nome progetto> per le traduzioni, utilizzando sempre le chiavi di traduzione appropriate e mantenendo la coerenza tra le diverse lingue.

### Struttura delle Traduzioni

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

### Utilizzo delle Traduzioni nel Componente

```blade
<!-- Per utenti autenticati -->
<span>{{ __('auth.user_dropdown.profile') }}</span>

<!-- Per utenti non autenticati -->
<a href="/{{ $locale }}/auth/login">
    {{ __('auth.login.link') }}
</a>
```

### Convenzioni di Naming

Seguire queste convenzioni per le chiavi di traduzione:

1. Utilizzare il namespace appropriato (`auth.user_dropdown` per il dropdown utente)
2. Utilizzare nomi descrittivi e coerenti per le chiavi
3. Utilizzare snake_case per le chiavi di traduzione
4. Mantenere la coerenza tra le diverse lingue

## Best Practices

1. **Utilizzare sempre la localizzazione per i testi**: Utilizzare `{{ __('auth.user_dropdown.profile') }}` invece di `{{ __('Profile') }}`
2. **Gestire sia gli utenti loggati che non loggati**: Utilizzare `@if(auth()->check())` per mostrare contenuti diversi in base allo stato di autenticazione
3. **Utilizzare Alpine.js per l'interattività**: Utilizzare `x-data`, `x-show`, `@click` e altre direttive Alpine per gestire l'interattività del dropdown
4. **Includere la localizzazione negli URL**: Utilizzare `LaravelLocalization::getCurrentLocale()` per includere la lingua corrente negli URL
5. **Utilizzare gli attributi nullable**: Utilizzare `$user?->profile_photo_url` invece di `$user->profile_photo_url` per evitare errori se l'utente è null
6. **Evitare componenti non disponibili**: Non utilizzare componenti che non sono disponibili in Filament come `x-filament::dropdown.list.separator` o `filament::layouts.card`
7. **Utilizzare percorsi assoluti con localizzazione**: Utilizzare `/{{ $locale }}/profile` invece di route named come `{{ route('profile.show') }}` a meno che non siano esplicitamente definite

## Errori Comuni da Evitare

1. **Utilizzo di componenti non esistenti**: `x-filament::dropdown.list.separator` non esiste, utilizzare `<div class="border-t border-gray-200 dark:border-gray-700 my-1"></div>` invece
2. **Riferimento a route non definite**: Utilizzare percorsi assoluti con la lingua corrente, ad esempio `/{{ $locale }}/profile` invece di `{{ route('profile.show') }}`
3. **Utilizzo di componenti layout non disponibili**: `filament::layouts.card` non esiste, utilizzare componenti disponibili o creare un componente personalizzato
4. **Mancata gestione degli utenti non autenticati**: Non mostrare il dropdown utente se l'utente non è autenticato
5. **Mancata inclusione della localizzazione negli URL**: Includere sempre la lingua corrente negli URL per supportare il multilinguismo
6. **Mancanza della direttiva @volt**: Quando si utilizzano componenti Volt anonimi in pagine Folio, la direttiva `@volt` è obbligatoria
7. **Utilizzo di layout nidificati**: Non utilizzare `<x-layouts.main>` all'interno di una pagina Volt, utilizzare invece `$this->layout('layouts.main')`

## Riferimenti

- [Documentazione Filament - Avatar](https://filamentphp.com/docs/3.x/support/blade-components/avatar)
- [Documentazione Filament - Dropdown](https://filamentphp.com/docs/3.x/support/blade-components/dropdown)
- [Documentazione Filament - Loading Indicator](https://filamentphp.com/docs/3.x/support/blade-components/loading-indicator)
- [Heroicons](https://heroicons.com/)
- [Tailwind CSS](https://tailwindcss.com/)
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

```blade
<x-filament::avatar
    :src="$user?->profile_photo_url"
    :alt="$user?->name"
    size="md"
    class="ring-2 ring-white ring-opacity-50 shadow-sm"
/>
```

### Proprietà dell'Avatar

| Proprietà | Descrizione | Valori possibili |
|-----------|-------------|------------------|
| `src` | URL dell'immagine | Stringa URL |
| `alt` | Testo alternativo | Stringa |
| `size` | Dimensione dell'avatar | `xs`, `sm`, `md`, `lg`, `xl` |
| `class` | Classi CSS aggiuntive | Stringa di classi CSS |

## Dropdown Utente con Alpine.js

, il dropdown utente è implementato utilizzando Alpine.js per la gestione degli stati e delle transizioni. Questo approccio è preferito rispetto all'utilizzo diretto di `x-filament::dropdown` quando si necessita di maggiore controllo sull'interattività e sull'aspetto del dropdown.

### Gestione degli Utenti Autenticati e Non Autenticati

Il componente user-dropdown gestisce sia gli utenti autenticati che quelli non autenticati:

- Per gli utenti autenticati, mostra un dropdown con avatar e opzioni come profilo, impostazioni e logout
- Per gli utenti non autenticati, mostra i link di login e registrazione

Questo comportamento è implementato utilizzando la condizione `@if(auth()->check())` che verifica se l'utente è autenticato.

### Esempio di Implementazione del Dropdown Utente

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

## Pagine Volt e Folio

Quando si utilizzano Volt e Folio insieme, è importante seguire alcune regole specifiche per evitare errori.

### Struttura Corretta di una Pagina Volt in Folio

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

### Regole Importanti per Volt e Folio

1. **Direttiva @volt obbligatoria**: Quando si utilizzano componenti Volt anonimi in pagine Folio, la direttiva `@volt` è obbligatoria
2. **Layout tramite $this->layout()**: Utilizzare `$this->layout()` invece di wrappare il contenuto in un componente layout
3. **Mount tramite $this->mount()**: Utilizzare `$this->mount()` per la logica di inizializzazione
4. **Separazione delle direttive PHP**: Utilizzare `@php` per le direttive Folio e `<?php` all'interno di `@volt` per la logica Volt

## Gestione delle Traduzioni

Le traduzioni per il dropdown utente sono definite nei file di traduzione di Laravel sotto il namespace `auth.user_dropdown`. È importante seguire lo standard di <nome progetto> per le traduzioni, utilizzando sempre le chiavi di traduzione appropriate e mantenendo la coerenza tra le diverse lingue.

### Struttura delle Traduzioni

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

### Utilizzo delle Traduzioni nel Componente

```blade
<!-- Per utenti autenticati -->
<span>{{ __('auth.user_dropdown.profile') }}</span>

<!-- Per utenti non autenticati -->
<a href="/{{ $locale }}/auth/login">
    {{ __('auth.login.link') }}
</a>
```

### Convenzioni di Naming

Seguire queste convenzioni per le chiavi di traduzione:

1. Utilizzare il namespace appropriato (`auth.user_dropdown` per il dropdown utente)
2. Utilizzare nomi descrittivi e coerenti per le chiavi
3. Utilizzare snake_case per le chiavi di traduzione
4. Mantenere la coerenza tra le diverse lingue

## Best Practices

1. **Utilizzare sempre la localizzazione per i testi**: Utilizzare `{{ __('auth.user_dropdown.profile') }}` invece di `{{ __('Profile') }}`
2. **Gestire sia gli utenti loggati che non loggati**: Utilizzare `@if(auth()->check())` per mostrare contenuti diversi in base allo stato di autenticazione
3. **Utilizzare Alpine.js per l'interattività**: Utilizzare `x-data`, `x-show`, `@click` e altre direttive Alpine per gestire l'interattività del dropdown
4. **Includere la localizzazione negli URL**: Utilizzare `LaravelLocalization::getCurrentLocale()` per includere la lingua corrente negli URL
5. **Utilizzare gli attributi nullable**: Utilizzare `$user?->profile_photo_url` invece di `$user->profile_photo_url` per evitare errori se l'utente è null
6. **Evitare componenti non disponibili**: Non utilizzare componenti che non sono disponibili in Filament come `x-filament::dropdown.list.separator` o `filament::layouts.card`
7. **Utilizzare percorsi assoluti con localizzazione**: Utilizzare `/{{ $locale }}/profile` invece di route named come `{{ route('profile.show') }}` a meno che non siano esplicitamente definite

## Errori Comuni da Evitare

1. **Utilizzo di componenti non esistenti**: `x-filament::dropdown.list.separator` non esiste, utilizzare `<div class="border-t border-gray-200 dark:border-gray-700 my-1"></div>` invece
2. **Riferimento a route non definite**: Utilizzare percorsi assoluti con la lingua corrente, ad esempio `/{{ $locale }}/profile` invece di `{{ route('profile.show') }}`
3. **Utilizzo di componenti layout non disponibili**: `filament::layouts.card` non esiste, utilizzare componenti disponibili o creare un componente personalizzato
4. **Mancata gestione degli utenti non autenticati**: Non mostrare il dropdown utente se l'utente non è autenticato
5. **Mancata inclusione della localizzazione negli URL**: Includere sempre la lingua corrente negli URL per supportare il multilinguismo
6. **Mancanza della direttiva @volt**: Quando si utilizzano componenti Volt anonimi in pagine Folio, la direttiva `@volt` è obbligatoria
7. **Utilizzo di layout nidificati**: Non utilizzare `<x-layouts.main>` all'interno di una pagina Volt, utilizzare invece `$this->layout('layouts.main')`

## Riferimenti

- [Documentazione Filament - Avatar](https://filamentphp.com/docs/3.x/support/blade-components/avatar)
- [Documentazione Filament - Dropdown](https://filamentphp.com/docs/3.x/support/blade-components/dropdown)
- [Documentazione Filament - Loading Indicator](https://filamentphp.com/docs/3.x/support/blade-components/loading-indicator)
- [Heroicons](https://heroicons.com/)
- [Tailwind CSS](https://tailwindcss.com/)


---

## Fonte: `docs/filament-error-fileupload-buttonlabel.md`

# Errore: Metodo `buttonLabel()` su FileUpload di Filament

## Descrizione
Il metodo `buttonLabel()` **NON esiste** sul componente `Filament\Forms\Components\FileUpload`. L'uso di questo metodo genera un errore fatale.

## Componenti coinvolti
- `FileUpload` **(non supporta)**
- Consultare la documentazione ufficiale Filament per i metodi supportati.

## Soluzione
- **Non usare mai** `->buttonLabel()` su FileUpload.
- Per personalizzare il testo del bottone, usare le opzioni di traduzione dedicate nei file di lingua oppure override via slot Blade se disponibile.

## Best Practice
- Consultare sempre la [documentazione ufficiale Filament](https://filamentphp.com/docs/3.x/forms/fields/file-upload) prima di usare metodi non standard.
- Seguire la tabella di compatibilità dei metodi nei componenti Filament (vedi doc modulo Patient e Xot).

## Collegamenti
- [Errore e best practice modulo Patient](../../Patient/docs/filament-error-fileupload-buttonlabel.md)
- [Tabella metodi supportati](filament-component-methods.md)

---

> **NOTA IMPORTANTE**: Questo documento è la fonte principale per la gestione degli errori legati a FileUpload. Ogni modulo che implementa FileUpload DEVE collegarsi a questa doc e rispettare la regola.

## Regola vincolante
Questa doc va sempre consultata e linkata in ogni review e sviluppo che coinvolga FileUpload. Ogni modulo coinvolto deve avere un collegamento bidirezionale a questa doc.

## Collegamenti tra versioni di filament-error-fileupload-buttonlabel.md
* [filament-error-fileupload-buttonlabel.md](../../Patient/docs/filament-error-fileupload-buttonlabel.md)
# Errore: Metodo `buttonLabel()` su FileUpload di Filament

## Descrizione
Il metodo `buttonLabel()` **NON esiste** sul componente `Filament\Forms\Components\FileUpload`. L'uso di questo metodo genera un errore fatale.

## Componenti coinvolti
- `FileUpload` **(non supporta)**
- Consultare la documentazione ufficiale Filament per i metodi supportati.

## Soluzione
- **Non usare mai** `->buttonLabel()` su FileUpload.
- Per personalizzare il testo del bottone, usare le opzioni di traduzione dedicate nei file di lingua oppure override via slot Blade se disponibile.

## Best Practice
- Consultare sempre la [documentazione ufficiale Filament](https://filamentphp.com/project_docs/3.x/forms/fields/file-upload) prima di usare metodi non standard.
- Seguire la tabella di compatibilità dei metodi nei componenti Filament (vedi doc modulo Patient e Xot).

## Collegamenti
- [Errore e best practice modulo Patient](../../Patient/project_docs/filament-error-fileupload-buttonlabel.md)
- [Tabella metodi supportati](filament-component-methods.md)

---

> **NOTA IMPORTANTE**: Questo documento è la fonte principale per la gestione degli errori legati a FileUpload. Ogni modulo che implementa FileUpload DEVE collegarsi a questa doc e rispettare la regola.

## Regola vincolante
Questa doc va sempre consultata e linkata in ogni review e sviluppo che coinvolga FileUpload. Ogni modulo coinvolto deve avere un collegamento bidirezionale a questa doc.

## Collegamenti tra versioni di filament-error-fileupload-buttonlabel.md
* [filament-error-fileupload-buttonlabel.md](../../Patient/project_docs/filament-error-fileupload-buttonlabel.md)
* [filament-error-fileupload-buttonlabel.md](../../Patient/project_docs/filament-error-fileupload-buttonlabel.md)
* [filament-error-fileupload-buttonlabel.md](../../Patient/project_docs/filament-error-fileupload-buttonlabel.md)


---

## Fonte: `docs/filament-error-fileupload-icon.md`

# Errore: Metodo `icon()` su FileUpload di Filament

## Descrizione
Il metodo `icon()` **NON esiste** sul componente `Filament\Forms\Components\FileUpload`. Tentare di utilizzarlo genera un errore fatale.

## Componenti coinvolti
- `FileUpload` **(non supporta)**
- `TextInput`, `Select`, `DatePicker`, `TimePicker` **(supportano)**

## Soluzione
- **Non usare mai** `->icon()` su FileUpload.
- Se serve un'icona, implementare una soluzione custom (ad esempio via slot Blade o CSS personalizzato).
- Per le icone su altri componenti, usare solo dove documentato nell'API ufficiale.

## Best Practice
- Consultare sempre la [documentazione ufficiale Filament](https://filamentphp.com/docs/3.x/forms/fields/file-upload) prima di usare metodi non standard.
- Seguire la tabella di compatibilità dei metodi nei componenti Filament (vedi doc di modulo Patient e Xot).

## Collegamenti
- [Errore e best practice modulo Patient](../../Patient/docs/filament-error-fileupload-icon.md)
- [Tabella metodi supportati](filament-component-methods.md)

## Collegamenti tra versioni di filament-error-fileupload-icon.md
* [filament-error-fileupload-icon.md](../../Patient/docs/filament-error-fileupload-icon.md)
# Errore: Metodo `icon()` su FileUpload di Filament

## Descrizione
Il metodo `icon()` **NON esiste** sul componente `Filament\Forms\Components\FileUpload`. Tentare di utilizzarlo genera un errore fatale.

## Componenti coinvolti
- `FileUpload` **(non supporta)**
- `TextInput`, `Select`, `DatePicker`, `TimePicker` **(supportano)**

## Soluzione
- **Non usare mai** `->icon()` su FileUpload.
- Se serve un'icona, implementare una soluzione custom (ad esempio via slot Blade o CSS personalizzato).
- Per le icone su altri componenti, usare solo dove documentato nell'API ufficiale.

## Best Practice
- Consultare sempre la [documentazione ufficiale Filament](https://filamentphp.com/project_docs/3.x/forms/fields/file-upload) prima di usare metodi non standard.
- Seguire la tabella di compatibilità dei metodi nei componenti Filament (vedi doc di modulo Patient e Xot).

## Collegamenti
- [Errore e best practice modulo Patient](../../Patient/project_docs/filament-error-fileupload-icon.md)
- [Tabella metodi supportati](filament-component-methods.md)

## Collegamenti tra versioni di filament-error-fileupload-icon.md
* [filament-error-fileupload-icon.md](../../Patient/project_docs/filament-error-fileupload-icon.md)


---

## Fonte: `docs/filament-error-fileupload-prefixicon.md`

# Errore UI: Uso di `prefixIcon` su FileUpload di Filament

## Descrizione
Nel codice di un modulo è stato usato il metodo `prefixIcon` sul componente `Filament\Forms\Components\FileUpload`.

```php
FileUpload::make('certification')->prefixIcon('heroicon-o-document-text')
```

Questo metodo **non è supportato** da FileUpload. È disponibile solo su alcuni componenti (ad esempio TextInput, Textarea, Password), ma **non** su FileUpload.

## Impatto UI/UX
- L’uso improprio genera errori di runtime e impedisce la visualizzazione corretta del form.
- L’utente non vede l’icona desiderata e il form può risultare bloccato.

## Best Practice UI
- Consultare sempre la documentazione ufficiale Filament per ogni componente.
- Usare solo i metodi previsti dall’API del componente.
- Per aggiungere icone a FileUpload, customizzare la view o usare slot, non metodi non previsti.

## Regola
**Mai usare `prefixIcon` su FileUpload.**
Se serve un’icona, usare solo i metodi previsti dalla documentazione Filament.

---

**Collegamento bidirezionale:**
- Questo errore si è manifestato nel modulo Patient: vedere [Patient/docs/filament-error-fileupload-prefixicon.md](../../Patient/docs/filament-error-fileupload-prefixicon.md)

**Questa regola è parte delle convenzioni UI trasversali a tutti i moduli.**

## Collegamenti tra versioni di filament-error-fileupload-prefixicon.md
* [filament-error-fileupload-prefixicon.md](../../Patient/docs/filament-error-fileupload-prefixicon.md)
# Errore UI: Uso di `prefixIcon` su FileUpload di Filament

## Descrizione
Nel codice di un modulo è stato usato il metodo `prefixIcon` sul componente `Filament\Forms\Components\FileUpload`.

```php
FileUpload::make('certification')->prefixIcon('heroicon-o-document-text')
```

Questo metodo **non è supportato** da FileUpload. È disponibile solo su alcuni componenti (ad esempio TextInput, Textarea, Password), ma **non** su FileUpload.

## Impatto UI/UX
- L’uso improprio genera errori di runtime e impedisce la visualizzazione corretta del form.
- L’utente non vede l’icona desiderata e il form può risultare bloccato.

## Best Practice UI
- Consultare sempre la documentazione ufficiale Filament per ogni componente.
- Usare solo i metodi previsti dall’API del componente.
- Per aggiungere icone a FileUpload, customizzare la view o usare slot, non metodi non previsti.

## Regola
**Mai usare `prefixIcon` su FileUpload.**
Se serve un’icona, usare solo i metodi previsti dalla documentazione Filament.

---

**Collegamento bidirezionale:**
- Questo errore si è manifestato nel modulo Patient: vedere [Patient/project_docs/filament-error-fileupload-prefixicon.md](../../Patient/project_docs/filament-error-fileupload-prefixicon.md)
- Questo errore si è manifestato nel modulo Patient: vedere [Patient/project_docs/filament-error-fileupload-prefixicon.md](../../Patient/project_docs/filament-error-fileupload-prefixicon.md)
- Questo errore si è manifestato nel modulo Patient: vedere [Patient/project_docs/filament-error-fileupload-prefixicon.md](../../Patient/project_docs/filament-error-fileupload-prefixicon.md)

**Questa regola è parte delle convenzioni UI trasversali a tutti i moduli.**

## Collegamenti tra versioni di filament-error-fileupload-prefixicon.md
* [filament-error-fileupload-prefixicon.md](../../Patient/project_docs/filament-error-fileupload-prefixicon.md)
* [filament-error-fileupload-prefixicon.md](../../Patient/project_docs/filament-error-fileupload-prefixicon.md)
* [filament-error-fileupload-prefixicon.md](../../Patient/project_docs/filament-error-fileupload-prefixicon.md)


---

## Fonte: `docs/filament-extension-fixes.md`

# Correzione Estensione Filament - S3Test.php

## Problema Identificato
Il file `S3Test.php` violava le regole fondamentali di estensione Filament:

1. **Estensione Diretta**: Estendeva `Filament\Pages\Page` invece di `XotBasePage`
2. **Violazione DRY**: Ridichiarava `HasForms` e `InteractsWithForms` già presenti in XotBasePage
3. **Duplicazione Codice**: Implementava metodi già presenti nella classe base

## Soluzione Implementata

### Prima (ERRATO)
```php
class S3Test extends Page implements HasForms
{
    use InteractsWithForms; // ERRORE: già presente in XotBasePage

    public function emailForm(Form $form): Form { /* duplicazione */ }
    protected function getUser(): Authenticatable&Model { /* duplicazione */ }
}
```

### Dopo (CORRETTO)
```php
class S3Test extends XotBasePage
{
    // NIENTE implements HasForms (già implementato)
    // NIENTE use InteractsWithForms (già presente)

    protected function getFormSchema(): array { /* sovrascrittura specifica */ }
    protected function getFormActions(): array { /* sovrascrittura specifica */ }
}
```

## Miglioramenti Applicati

### 1. **Estensione Corretta**
- ✅ Estende `XotBasePage` invece di `Page`
- ✅ Eredita automaticamente `HasForms` e `InteractsWithForms`

### 2. **Eliminazione Duplicazione**
- ✅ Rimosso `implements HasForms` (già implementato)
- ✅ Rimosso `use InteractsWithForms` (già presente)
- ✅ Rimosso `getUser()` (già presente in XotBasePage)

### 3. **Utilizzo Metodi Base**
- ✅ Utilizza `getFormSchema()` per configurare il form
- ✅ Utilizza `getFormActions()` per configurare le azioni
- ✅ Utilizza `form` invece di `emailForm` per consistenza

### 4. **Semplificazione Codice**
- ✅ Ridotto da 124 righe a 95 righe
- ✅ Eliminato codice duplicato
- ✅ Migliorata leggibilità

## Principi Applicati

### DRY (Don't Repeat Yourself)
- Evitata duplicazione di trait e interfacce
- Riutilizzati metodi della classe base
- Centralizzata logica comune

### KISS (Keep It Simple, Stupid)
- Codice più semplice e leggibile
- Meno complessità architetturale
- Responsabilità chiare

### Manutenibilità
- Funzionalità comuni centralizzate
- Modifiche future più semplici
- Coerenza con il resto del progetto

## Regole da Ricordare

1. **MAI** estendere direttamente classi Filament
2. **SEMPRE** usare classi base Xot con prefisso `XotBase`
3. **STUDIARE** sempre la classe base prima di estendere
4. **NON** ridichiarare trait/interfacce già presenti
5. **UTILIZZARE** metodi della classe base quando possibile

## Collegamenti
- [Regole Estensione Filament](../../../.cursor/rules/filament-extension-rules.mdc)
*Ultimo aggiornamento: 2025-01-06*
- [XotBasePage Implementation](../../Xot/project_docs/xotbasepage_implementation.md)
- [Filament Best Practices](../../../project_docs/FILAMENT-BEST-PRACTICES.md)

*Ultimo aggiornamento: 2025-01-06*
*Ultimo aggiornamento: 2025-01-06*


---

## Fonte: `docs/filament-fileupload-components.md`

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
    ->directory('certifications')
    ->acceptedFileTypes(['application/pdf'])
    ->maxSize(10240);
```

## Metodi Disponibili per FileUpload

### Metodi Base
- `make(string $name)`: Crea una nuova istanza del componente
- `label(string $label)`: Imposta la label del componente
- `icon(string $icon)`: Imposta l'icona del pulsante di upload
- `buttonLabel(string $label)`: Imposta il testo del pulsante di upload
- `disk(string $disk)`: Imposta il disco di storage
- `directory(string $directory)`: Imposta la directory di destinazione
- `acceptedFileTypes(array $types)`: Imposta i tipi di file accettati
- `maxSize(int $size)`: Imposta la dimensione massima del file in KB

### Best Practices

1. **UI/UX**
   - Usare icone appropriate per il tipo di file
   - Fornire feedback visivo durante l'upload
   - Mostrare preview dei file quando possibile
   - Implementare validazione client-side

2. **Sicurezza**
   - Limitare i tipi di file accettati
   - Impostare una dimensione massima ragionevole
   - Validare i file lato server
   - Usare nomi file sicuri

3. **Performance**
   - Ottimizzare la dimensione dei file
   - Implementare upload asincroni
   - Gestire correttamente gli errori
   - Fornire feedback di progresso

## Collegamenti
- [README](../../Patient/docs/README.md)
- [Filament Resources](../../Patient/docs/filament-resources.md)
- [Form Components](../../Patient/docs/filament-form-components.md)

## Vedi Anche
- [Filament FileUpload Documentation](https://filamentphp.com/docs/forms/fields#file-upload)
- [Best Practices](../../Xot/docs/filament-best-practices.md)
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
    ->directory('certifications')
    ->acceptedFileTypes(['application/pdf'])
    ->maxSize(10240);
```

## Metodi Disponibili per FileUpload

### Metodi Base
- `make(string $name)`: Crea una nuova istanza del componente
- `label(string $label)`: Imposta la label del componente
- `icon(string $icon)`: Imposta l'icona del pulsante di upload
- `buttonLabel(string $label)`: Imposta il testo del pulsante di upload
- `disk(string $disk)`: Imposta il disco di storage
- `directory(string $directory)`: Imposta la directory di destinazione
- `acceptedFileTypes(array $types)`: Imposta i tipi di file accettati
- `maxSize(int $size)`: Imposta la dimensione massima del file in KB

### Best Practices

1. **UI/UX**
   - Usare icone appropriate per il tipo di file
   - Fornire feedback visivo durante l'upload
   - Mostrare preview dei file quando possibile
   - Implementare validazione client-side

2. **Sicurezza**
   - Limitare i tipi di file accettati
   - Impostare una dimensione massima ragionevole
   - Validare i file lato server
   - Usare nomi file sicuri

3. **Performance**
   - Ottimizzare la dimensione dei file
   - Implementare upload asincroni
   - Gestire correttamente gli errori
   - Fornire feedback di progresso

## Collegamenti
- [README](../../Patient/project_docs/README.md)
- [Filament Resources](../../Patient/project_docs/filament-resources.md)
- [Form Components](../../Patient/project_docs/filament-form-components.md)

## Vedi Anche
- [Filament FileUpload Documentation](https://filamentphp.com/project_docs/forms/fields#file-upload)
- [Best Practices](../../Xot/project_docs/filament-best-practices.md)


---

## Fonte: `docs/filament-fileupload.md`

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
    ->imagePreviewHeight('250')
    ->panelLayout('integrated')
    ->panelAspectRatio('16:9')
    ->loadingIndicatorPosition('right')
    ->removeUploadedFileButtonPosition('right')
    ->uploadProgressIndicatorPosition('right')
```

## ⚠️ Errori Comuni

### 1. Uso di prefixIcon
❌ **NON FARE**:
```php
FileUpload::make('document')
    ->prefixIcon('heroicon-o-document') // Questo metodo non esiste!
```

✅ **FARE**:
```php
FileUpload::make('document')
    ->buttonIcon('heroicon-o-document') // Usa buttonIcon per l'icona del pulsante
```

### 2. Uso di label()
❌ **NON FARE**:
```php
FileUpload::make('document')
    ->label('Documento') // Non usare label() direttamente
```

✅ **FARE**:
```php
// Usa il file di traduzione invece
// lang/it/resource.php
return [
    'fields' => [
        'document' => [
            'label' => 'Documento',
            'placeholder' => 'Carica un documento',
            'help' => 'Formato PDF, max 10MB',
        ],
    ],
];
```

## Best Practices

1. **Sicurezza**
   - Limita sempre i tipi di file accettati
   - Imposta una dimensione massima appropriata
   - Usa directory specifiche per tipo di file
   - Implementa validazione server-side

2. **Performance**
   - Ottimizza le dimensioni dei file
   - Usa disk appropriati per lo storage
   - Implementa gestione errori
   - Fornisci feedback di progresso

3. **UX**
   - Usa icone appropriate
   - Fornisci preview quando possibile
   - Mostra messaggi di errore chiari
   - Implementa drag & drop

4. **Manutenibilità**
   - Usa costanti per configurazioni comuni
   - Centralizza la logica di upload
   - Documenta requisiti specifici
   - Segui le convenzioni di naming

## Collegamenti
- [Translation System](../../Lang/docs/translation-system.md)
- [Form Components](../../Patient/docs/filament-form-components.md)
- [Best Practices](../../Xot/docs/filament-best-practices.md)

## Vedi Anche
- [Filament File Upload](https://filamentphp.com/docs/forms/fields/file-upload)
- [Laravel File Storage](https://laravel.com/docs/filesystem)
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
    ->imagePreviewHeight('250')
    ->panelLayout('integrated')
    ->panelAspectRatio('16:9')
    ->loadingIndicatorPosition('right')
    ->removeUploadedFileButtonPosition('right')
    ->uploadProgressIndicatorPosition('right')
```

## ⚠️ Errori Comuni

### 1. Uso di prefixIcon
❌ **NON FARE**:
```php
FileUpload::make('document')
    ->prefixIcon('heroicon-o-document') // Questo metodo non esiste!
```

✅ **FARE**:
```php
FileUpload::make('document')
    ->buttonIcon('heroicon-o-document') // Usa buttonIcon per l'icona del pulsante
```

### 2. Uso di label()
❌ **NON FARE**:
```php
FileUpload::make('document')
    ->label('Documento') // Non usare label() direttamente
```

✅ **FARE**:
```php
// Usa il file di traduzione invece
// lang/it/resource.php
return [
    'fields' => [
        'document' => [
            'label' => 'Documento',
            'placeholder' => 'Carica un documento',
            'help' => 'Formato PDF, max 10MB',
        ],
    ],
];
```

## Best Practices

1. **Sicurezza**
   - Limita sempre i tipi di file accettati
   - Imposta una dimensione massima appropriata
   - Usa directory specifiche per tipo di file
   - Implementa validazione server-side

2. **Performance**
   - Ottimizza le dimensioni dei file
   - Usa disk appropriati per lo storage
   - Implementa gestione errori
   - Fornisci feedback di progresso

3. **UX**
   - Usa icone appropriate
   - Fornisci preview quando possibile
   - Mostra messaggi di errore chiari
   - Implementa drag & drop

4. **Manutenibilità**
   - Usa costanti per configurazioni comuni
   - Centralizza la logica di upload
   - Documenta requisiti specifici
   - Segui le convenzioni di naming

## Collegamenti
- [Translation System](../../Lang/project_docs/translation-system.md)
- [Form Components](../../Patient/project_docs/filament-form-components.md)
- [Best Practices](../../Xot/project_docs/filament-best-practices.md)

## Vedi Anche
- [Filament File Upload](https://filamentphp.com/project_docs/forms/fields/file-upload)
- [Laravel File Storage](https://laravel.com/project_docs/filesystem)


---

## Fonte: `docs/filament-groupcolumn-and-custom-columns.md`

# Guida all'utilizzo di GroupColumn e Colonne Custom

Questo documento spiega le cause e le soluzioni per un problema comune riscontrato con il componente custom `GroupColumn`: la mancata visualizzazione di dati provenienti da relazioni Eloquent (campi con notazione "dot notation").

**AGGIORNAMENTO**: Il componente `GroupColumn` è stato aggiornato per supportare nativamente la "dot notation". Le soluzioni manuali descritte di seguito sono ancora valide per scenari complessi ma non più necessarie per il caso d'uso standard. La corretta funzionalità è garantita da un test automatizzato.

## Soluzione Definitiva (Core-level Fix)

Il componente `GroupColumn` è stato modificato per utilizzare la funzione `data_get()` di Laravel, allineando il suo comportamento a quello dei componenti standard di Filament. Ora è possibile utilizzare la "dot notation" direttamente.

**Esempio corretto (ora supportato):**
```php
GroupColumn::make('valutatore_info')->schema([
    TextColumn::make('valutatore.nome_diri'), // <-- ORA FUNZIONA
    TextColumn::make('valutatore.email'),     // <-- ORA FUNZIONA
])
```

---

## Workaround Manuali (Legacy)

Le seguenti soluzioni erano necessarie prima dell'aggiornamento del componente e rimangono utili per logiche di visualizzazione custom.

### Il Problema: Campi relazionali vuoti

Quando si utilizza un `TextColumn` (o simile) per mostrare un campo da una relazione (es. `valutatore.nome_diri`) all'interno di uno schema di `GroupColumn`, il valore non viene visualizzato.


**Esempio problematico:**

```php
use Modules\UI\Filament\Tables\Columns\GroupColumn;
use Filament\Tables\Columns\TextColumn;

GroupColumn::make('valutatore_info')->schema([
    TextColumn::make('valutatore.nome_diri'), // <-- QUESTO NON FUNZIONA
    TextColumn::make('valutatore.email'),     // <-- E NEMMENO QUESTO
])
```

La stessa `TextColumn::make('valutatore.nome_diri')` funziona perfettamente se usata direttamente nella sezione `columns` di una tabella Filament.

## La Causa

Il problema risiede nell'implementazione del componente `GroupColumn`. A differenza delle tabelle standard di Filament che utilizzano internamente la funzione `data_get()` per risolvere la "dot notation" e navigare le relazioni Eloquent, la view associata a `GroupColumn` (`ui::filament.tables.columns.group`) accede alle proprietà direttamente dall'oggetto `$record`.

In pratica, cerca di accedere a `$record->{'valutatore.nome_diri'}`, che non è una proprietà valida sul modello. Il risultato è `null` e la colonna appare vuota.

## Soluzioni

Ci sono due modi principali per risolvere questo problema.

### 1. Usare una Closure (Soluzione Raccomandata)

Questa è la soluzione più pulita e flessibile. Si utilizza il metodo `state()` della colonna per definire una `Closure` che recupera manualmente il dato. La closure riceve l'intero record della riga, permettendo di navigare la relazione.

**Esempio corretto:**

```php
use Modules\UI\Filament\Tables\Columns\GroupColumn;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Model;

GroupColumn::make('valutatore_info')->schema([
    TextColumn::make('nome_valutatore') // Usiamo un nome descrittivo e univoco
        ->state(function (Model $record): ?string {
            // Naviga manualmente la relazione
            return $record->valutatore?->nome_diri;
        }),
    TextColumn::make('email_valutatore')
        ->state(function (Model $record): ?string {
            return $record->valutatore?->email;
        }),
])
```

**Vantaggi:**
- Non richiede modifiche ai modelli.
- Mantiene la logica di presentazione all'interno della definizione della UI.
- È esplicito e facile da capire.

### 2. Creare un Accessor sul Modello

Un'altra opzione è creare un "accessor" sul modello Eloquent per fornire una versione "piatta" del dato relazionale.

**Esempio (nel modello `Schede.php` o simile):**

```php
// In Schede.php
use Illuminate\Database\Eloquent\Casts\Attribute;

// ...

protected function valutatoreNomeDiri(): Attribute
{
    return Attribute::make(
        get: fn () => $this->valutatore?->nome_diri,
    );
}
```

Una volta definito l'accessor, puoi usarlo direttamente in `GroupColumn`:

```php
// Nella definizione della tabella
GroupColumn::make('valutatore_info')->schema([
    TextColumn::make('valutatore_nome_diri'), // Ora si riferisce all'accessor
])
```

**Vantaggi:**
- Riutilizzabile in altre parti dell'applicazione.

**Svantaggi:**
- Aggiunge logica di presentazione al modello, che potrebbe non essere desiderabile.
- Può portare a un numero elevato di accessor se ci sono molti campi di questo tipo.

---

In sintesi, **la soluzione con la Closure è quasi sempre da preferire** per la sua flessibilità e per mantenere la logica confinata allo strato di presentazione.


---

## Fonte: `docs/filament-pages-refactoring.md`

# Filament Pages Refactoring - UI Module

## S3Test.php Refactoring

### Problema Identificato

Il file `S3Test.php` non rispettava le best practice Filament di Laraxot:

1. **Estendeva direttamente** `Filament\Pages\Page` ❌
2. **Implementava `HasForms`** ❌ (già presente in XotBasePage)
3. **Usava `InteractsWithForms` trait** ❌ (già presente in XotBasePage)

### Soluzione Implementata

Refactoring per estendere `Modules\Xot\Filament\Pages\XotBasePage`:

```php
<?php

declare(strict_types=1);

namespace Modules\UI\Filament\Clusters\Test\Pages;

use Modules\Xot\Filament\Pages\XotBasePage;
use Filament\Actions\Action;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Mail;
use Modules\Notify\Datas\EmailData;
use Modules\Notify\Emails\EmailDataEmail;
use Modules\UI\Filament\Clusters\Test;

/**
 * @property ComponentContainer $emailForm
 */
class S3Test extends XotBasePage
{
    public ?array $emailData = [];

    protected static ?string $navigationIcon = 'heroicon-o-paper-airplane';

    protected static string $view = 'notify::filament.pages.send-email';

    protected static ?string $cluster = Test::class;

    public function mount(): void
    {
        $this->fillForms();
    }

    public function emailForm(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make()
                    ->schema([
                        Forms\Components\TextInput::make('to')
                            ->email()
                            ->required(),
                        Forms\Components\TextInput::make('subject')
                            ->required(),
                        Forms\Components\RichEditor::make('body_html')
                            ->required(),
                    ]),
            ])
            ->model($this->getUser())
            ->statePath('emailData');
    }

    public function sendEmail(): void
    {
        $data = $this->emailForm->getState();
        $email_data = EmailData::from($data);

        Mail::to($data['to'])
            ->send(new EmailDataEmail($email_data));

        Notification::make()
            ->success()
            ->title(__('check your email client'))
            ->send();
    }

    protected function getForms(): array
    {
        return [
            'emailForm',
        ];
    }

    protected function getEmailFormActions(): array
    {
        return [
            Action::make('emailFormActions')
                ->submit('emailFormActions'),
        ];
    }

    protected function fillForms(): void
    {
        $this->emailForm->fill();
    }
}
```

## Cambiamenti Principali

### ✅ Rimosso
- `implements HasForms` (già implementato in XotBasePage)
- `use InteractsWithForms` (già presente in XotBasePage)
- `extends Page` (sostituito con XotBasePage)

### ✅ Mantenuto
- Tutta la logica specifica della pagina
- Metodi `emailForm()`, `sendEmail()`, `getForms()`, `getEmailFormActions()`
- Proprietà e configurazioni specifiche

### ✅ Migliorato
- **DRY**: Non duplica trait già presenti
- **KISS**: Implementazione più semplice
- **Coerenza**: Segue il pattern Laraxot

## Motivazione

1. **DRY (Don't Repeat Yourself)**: Evita duplicazione di `HasForms` e `InteractsWithForms`
2. **KISS (Keep It Simple, Stupid)**: Semplifica l'implementazione
3. **Coerenza**: Uniformità con altre pagine del progetto
4. **Manutenibilità**: Funzionalità comuni centralizzate in XotBasePage

## Verifica Post-Refactoring

- [x] La pagina funziona correttamente
- [x] Non ci sono errori di compilazione
- [x] I form funzionano come prima
- [x] Le traduzioni sono gestite correttamente
- [x] La documentazione è aggiornata

## Collegamenti

- [Filament Best Practices](../../Xot/docs/filament_best_practices.md)
- [XotBasePage Implementation](../../Xot/docs/xotbasepage_implementation.md)
- [DRY + KISS Principles](../../Xot/docs/dry_kiss_principles.md)

*Ultimo aggiornamento: giugno 2025*
# Filament Pages Refactoring - UI Module

## S3Test.php Refactoring

### Problema Identificato

Il file `S3Test.php` non rispettava le best practice Filament di Laraxot:

1. **Estendeva direttamente** `Filament\Pages\Page` ❌
2. **Implementava `HasForms`** ❌ (già presente in XotBasePage)
3. **Usava `InteractsWithForms` trait** ❌ (già presente in XotBasePage)

### Soluzione Implementata

Refactoring per estendere `Modules\Xot\Filament\Pages\XotBasePage`:

```php
<?php

declare(strict_types=1);

namespace Modules\UI\Filament\Clusters\Test\Pages;

use Modules\Xot\Filament\Pages\XotBasePage;
use Filament\Actions\Action;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Mail;
use Modules\Notify\Datas\EmailData;
use Modules\Notify\Emails\EmailDataEmail;
use Modules\UI\Filament\Clusters\Test;

/**
 * @property ComponentContainer $emailForm
 */
class S3Test extends XotBasePage
{
    public ?array $emailData = [];

    protected static ?string $navigationIcon = 'heroicon-o-paper-airplane';

    protected static string $view = 'notify::filament.pages.send-email';

    protected static ?string $cluster = Test::class;

    public function mount(): void
    {
        $this->fillForms();
    }

    public function emailForm(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make()
                    ->schema([
                        Forms\Components\TextInput::make('to')
                            ->email()
                            ->required(),
                        Forms\Components\TextInput::make('subject')
                            ->required(),
                        Forms\Components\RichEditor::make('body_html')
                            ->required(),
                    ]),
            ])
            ->model($this->getUser())
            ->statePath('emailData');
    }

    public function sendEmail(): void
    {
        $data = $this->emailForm->getState();
        $email_data = EmailData::from($data);

        Mail::to($data['to'])
            ->send(new EmailDataEmail($email_data));

        Notification::make()
            ->success()
            ->title(__('check your email client'))
            ->send();
    }

    protected function getForms(): array
    {
        return [
            'emailForm',
        ];
    }

    protected function getEmailFormActions(): array
    {
        return [
            Action::make('emailFormActions')
                ->submit('emailFormActions'),
        ];
    }

    protected function fillForms(): void
    {
        $this->emailForm->fill();
    }
}
```

## Cambiamenti Principali

### ✅ Rimosso
- `implements HasForms` (già implementato in XotBasePage)
- `use InteractsWithForms` (già presente in XotBasePage)
- `extends Page` (sostituito con XotBasePage)

### ✅ Mantenuto
- Tutta la logica specifica della pagina
- Metodi `emailForm()`, `sendEmail()`, `getForms()`, `getEmailFormActions()`
- Proprietà e configurazioni specifiche

### ✅ Migliorato
- **DRY**: Non duplica trait già presenti
- **KISS**: Implementazione più semplice
- **Coerenza**: Segue il pattern Laraxot

## Motivazione

1. **DRY (Don't Repeat Yourself)**: Evita duplicazione di `HasForms` e `InteractsWithForms`
2. **KISS (Keep It Simple, Stupid)**: Semplifica l'implementazione
3. **Coerenza**: Uniformità con altre pagine del progetto
4. **Manutenibilità**: Funzionalità comuni centralizzate in XotBasePage

## Verifica Post-Refactoring

- [x] La pagina funziona correttamente
- [x] Non ci sono errori di compilazione
- [x] I form funzionano come prima
- [x] Le traduzioni sono gestite correttamente
- [x] La documentazione è aggiornata

## Collegamenti

- [Filament Best Practices](../../Xot/docs/filament_best_practices.md)
- [XotBasePage Implementation](../../Xot/docs/xotbasepage_implementation.md)
- [DRY + KISS Principles](../../Xot/docs/dry_kiss_principles.md)

*Ultimo aggiornamento: giugno 2025*


---

## Fonte: `docs/filament-v4-theme-upgrade.md`

# Filament v4 Theme Upgrade Guide - Modulo UI
**Data**: 10 Dicembre 2025
**Modulo**: UI (Theme Components)
**Versione**: 4.0
**Stato**: Ready for Implementation

## 🎨 TAILWIND CSS V4 MIGRATION

### 1. 🚨 CRITICAL: Custom Theme CSS Changes

#### Problema
Filament v4 richiede Tailwind CSS v4 con sintassi completamente diversa.

#### File da Aggiornare
- [ ] `resources/css/filament/theme.css`
- [ ] `tailwind.config.js` → NON PIÙ UTILIZZATO
- [ ] Componenti custom UI

#### ✅ Nuova Sintassi Tailwind v4
```css
/* ❌ VECCHIO - tailwind.config.js */
@import '../../../../vendor/filament/filament/resources/css/theme.css';
@config 'tailwind.config.js';

/* ✅ NUOVO - Tailwind v4 */
@import '../../../../vendor/filament/filament/resources/css/theme.css';
@source '../../../../app/Filament';
@source '../../../../resources/views/filament';
@source '../../../../laravel/Modules/*/resources/views/filament';

/* Configurazione Tailwind v4 in CSS */
@theme {
  /* Colori custom PTVX */
  --color-primary: #3b82f6;
  --color-secondary: #64748b;
  --color-success: #10b981;
  --color-warning: #f59e0b;
  --color-danger: #ef4444;

  /* Font custom */
  --font-family-sans: 'Inter', system-ui, sans-serif;

  /* Spazi custom */
  --spacing-xs: 0.25rem;
  --spacing-sm: 0.5rem;
  --spacing-md: 1rem;
  --spacing-lg: 1.5rem;
  --spacing-xl: 2rem;
}
```

### 2. 🎯 COMPONENTI CUSTOM UI

#### Componenti da Verificare
- [ ] `CardComponent` - Layout con Grid
- [ ] `StatComponent` - Layout responsive
- [ ] `ChartComponent` - Container sizing
- [ ] `TableComponent` - Layout tabelle
- [ ] `FormComponent` - Layout form

#### ✅ Pattern Corretto per Componenti
```php
// CardComponent - Layout corretto v4
class CardComponent extends Component
{
    public function render(): View
    {
        return view('ui::components.card')
            ->with('columnSpanFull', true); // Supporto layout v4
    }
}
```

```blade
<!-- resources/views/components/ui/card.blade.php -->
<div {{ $attributes->merge(['class' => 'bg-white rounded-lg shadow-md p-6']) }}>
    <!-- Layout con supporto columnSpanFull -->
    <div class="space-y-4 {{ $columnSpanFull ? 'col-span-full' : '' }}">
        {{ $slot }}
    </div>
</div>
```

### 3. 🎨 FILAMENT PANEL CUSTOMIZATIONS

#### File di Configurazione
- [ ] `config/filament.php`
- [ ] Panel provider custom
- [ ] Theme configurations

#### ✅ Configurazione Panel v4
```php
// config/filament.php
return [
    'panels' => [
        'default' => [
            'brand' => [
                'name' => 'PTVX',
                'logo' => asset('images/logo-ptvx.png'),
            ],
            'colors' => [
                'primary' => '#3b82f6',
                'secondary' => '#64748b',
                'success' => '#10b981',
                'warning' => '#f59e0b',
                'danger' => '#ef4444',
            ],
            'font' => 'Inter',
            'theme' => [
                'dark' => false,
            ],
        ],
    ],
];
```

### 4. 📱 RESPONSIVE DESIGN UPDATES

#### Breakpoint Changes
Tailwind v4 ha breakpoints di default diversi:

```css
/* ✅ Tailwind v4 breakpoints */
@theme {
  --breakpoint-sm: 640px;
  --breakpoint-md: 768px;
  --breakpoint-lg: 1024px;
  --breakpoint-xl: 1280px;
  --breakpoint-2xl: 1536px;
}
```

#### Componenti Responsive
```blade
<!-- Componente responsive corretto -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
    <!-- Cards responsive -->
</div>
```

### 5. 🎯 UI COMPONENTS LIBRARY

#### Componenti Core da Aggiornare
- [ ] `ButtonComponent` - Stili e varianti
- [ ] `InputComponent` - Form styling
- [ ] `ModalComponent` - Layout e overlay
- [ ] `TableComponent` - Layout tabelle
- [ ] `CardComponent` - Layout cards
- [ ] `BadgeComponent` - Stili badge

#### ✅ ButtonComponent v4
```php
// ButtonComponent con supporto v4
class ButtonComponent extends Component
{
    public string $variant = 'primary';
    public string $size = 'md';
    public bool $disabled = false;

    public function render(): View
    {
        return view('ui::components.button');
    }
}
```

```blade
<!-- resources/views/components/ui/button.blade.php -->
<button
    {{ $attributes->merge([
        'class' => match($variant) {
            'primary' => 'bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-md transition-colors',
            'secondary' => 'bg-gray-200 hover:bg-gray-300 text-gray-800 font-medium py-2 px-4 rounded-md transition-colors',
            'success' => 'bg-green-600 hover:bg-green-700 text-white font-medium py-2 px-4 rounded-md transition-colors',
            'warning' => 'bg-yellow-600 hover:bg-yellow-700 text-white font-medium py-2 px-4 rounded-md transition-colors',
            'danger' => 'bg-red-600 hover:bg-red-700 text-white font-medium py-2 px-4 rounded-md transition-colors',
            default => 'bg-gray-600 hover:bg-gray-700 text-white font-medium py-2 px-4 rounded-md transition-colors',
        },
        'disabled' => $disabled ? 'opacity-50 cursor-not-allowed' : ''
    ]) }}
>
    {{ $slot }}
</button>
```

### 6. 🎨 THEME CUSTOMIZATIONS

#### Colori PTVX
```css
/* Colori brand PTVX */
@theme {
  --color-ptvx-blue: #1e40af;
  --color-ptvx-blue-light: #3b82f6;
  --color-ptvx-blue-dark: #1e3a8a;

  --color-ptvx-green: #059669;
  --color-ptvx-green-light: #10b981;

  --color-ptvx-orange: #ea580c;
  --color-ptvx-orange-light: #f97316;

  --color-ptvx-red: #dc2626;
  --color-ptvx-red-light: #ef4444;

  --color-ptvx-gray: #374151;
  --color-ptvx-gray-light: #6b7280;
}
```

#### Componenti Brand
```blade
<!-- Logo PTVX -->
<div class="flex items-center space-x-2">
    <div class="w-8 h-8 bg-ptvx-blue rounded-lg flex items-center justify-center">
        <span class="text-white font-bold text-sm">PTV</span>
    </div>
    <span class="text-xl font-semibold text-gray-800">X</span>
</div>
```

### 7. 📱 MOBILE OPTIMIZATIONS

#### Touch Targets
```blade
<!-- Touch targets ottimizzati per mobile -->
<button class="min-h-[44px] min-w-[44px] p-4 md:p-2">
    <!-- Icona o testo -->
</button>
```

#### Responsive Typography
```css
/* Tipografia responsive */
@theme {
  --font-size-xs: clamp(0.75rem, 0.7rem + 0.25vw, 0.875rem);
  --font-size-sm: clamp(0.875rem, 0.8rem + 0.375vw, 1rem);
  --font-size-base: clamp(1rem, 0.9rem + 0.5vw, 1.125rem);
  --font-size-lg: clamp(1.125rem, 1rem + 0.625vw, 1.25rem);
  --font-size-xl: clamp(1.25rem, 1.1rem + 0.75vw, 1.5rem);
}
```

## 🔄 MIGRATION PROCESS

### 1. Backup Current Theme
```bash
# Backup tema esistente
cp -r resources/css/filament resources/css/filament.backup
cp tailwind.config.js tailwind.config.backup
```

### 2. Install Tailwind v4
```bash
# Upgrade a Tailwind v4
npm uninstall tailwindcss @tailwindcss/forms @tailwindcss/typography
npm install @tailwindcss/v4@next
```

### 3. Run Migration Tool
```bash
# Strumento di migrazione automatica
npx @tailwindcss/upgrade
```

### 4. Update Theme Files
```bash
# Aggiornare file tema
cp resources/css/filament/theme.css.new resources/css/filament/theme.css
```

### 5. Build Assets
```bash
# Ricompilare assets
npm run build
```

## 🧪 TESTING CHECKLIST

### Visual Testing
- [ ] Layout forms corretto
- [ ] Componenti responsive
- [ ] Colori brand applicati
- [ ] Tipografia leggibile
- [ ] Icone allineate

### Functional Testing
- [ ] Button interactions
- [ ] Form submissions
- [ ] Modal overlays
- [ ] Table sorting
- [ ] Mobile navigation

### Browser Testing
- [ ] Chrome/Chromium
- [ ] Firefox
- [ ] Safari
- [ ] Edge
- [ ] Mobile browsers

## 📊 PERFORMANCE OPTIMIZATIONS

### CSS Purge
```css
/* Ottimizzazione CSS */
@source 'resources/views/**/*.blade';
@source 'app/Filament/**/*.php';
@source 'laravel/Modules/*/resources/views/**/*.blade';
```

### Lazy Loading Components
```blade
<!-- Lazy loading per componenti pesanti -->
<div x-data="{ open: false }">
    <button @click="open = true">Carica Dettagli</button>
    <div x-show="open" x-transition>
        <!-- Contenuto caricato su richiesta -->
    </div>
</div>
```

## 🚨 RISCHI E MITIGAZIONI

### 1. Breaking Changes
- **Rischio**: Layout rotto in componenti custom
- **Mitigazione**: Test completo su tutti i componenti

### 2. Performance Impact
- **Rischio**: CSS size aumentato
- **Mitigazione**: Ottimizzazione purging e lazy loading

### 3. Browser Compatibility
- **Rischio**: Problemi browser legacy
- **Mitigazione**: Polyfills e fallback CSS

---

## 🎯 NEXT STEPS

1. **Week 1**: Migrare tema base e componenti core
2. **Week 2**: Test responsive e mobile
3. **Week 3**: Ottimizzazione performance
4. **Week 4**: Documentazione e formazione

---

**Versione**: 1.0
**Stato**: Ready for Implementation
**Priority**: HIGH
**Deadline**: 31 Dicembre 2025


---

## Fonte: `docs/filament-vscode.md`

# Filament VSCode Extension

## Panoramica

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
- `fil-rich` → RichEditor

#### Table Components
- `fil-table` → Table Builder
- `fil-col` → Table Column
- `fil-action` → Table Action
- `fil-bulk` → Bulk Action

#### Layout Components
- `fil-card` → Card
- `fil-grid` → Grid
- `fil-section` → Section
- `fil-tabs` → Tabs
- `fil-wizard` → Wizard

### 2. Autocompletamento

- Nomi dei componenti Filament
- Proprietà dei componenti
- Metodi disponibili
- Eventi
- Slot

### 3. Hover Information

Mostra documentazione al passaggio del mouse su:
- Componenti
- Metodi
- Proprietà

### 4. Diagnostica

- Validazione della sintassi
- Controllo dei tipi
- Verifica delle dipendenze

## Installazione

1. Aprire VSCode
2. Premere `Ctrl+P`
3. Incollare `ext install doonfrs.filament-snippets`
4. Premere `Enter`

## Configurazione

```json
{
    "filament.snippets.enable": true,
    "filament.hover.enable": true,
    "filament.diagnostics.enable": true,
    "filament.completion.enable": true
}
```

## Esempi di Utilizzo

### Form Builder

```php
// Digitare 'fil-form' e premere Tab
public static function form(Form $form): Form
public static function form(Form $form): Form
public static function form(Form $form): Form
{
    return $form->schema([
        // Digitare 'fil-text' e premere Tab
        TextInput::make('title')
            ->required()
            ->maxLength(255),

        // Digitare 'fil-select' e premere Tab
        Select::make('status')
            ->options([
                'draft' => 'Draft',
                'published' => 'Published',
            ])
            ->required(),

        // Digitare 'fil-rich' e premere Tab
        RichEditor::make('content')
            ->required()
            ->columnSpanFull(),
    ]);
}
```

### Table Builder

```php
// Digitare 'fil-table' e premere Tab
public static function table(Table $table): Table
{
    return $table
        ->columns([
            // Digitare 'fil-col' e premere Tab
            TextColumn::make('title')
                ->searchable()
                ->sortable(),

            // Digitare 'fil-col' e premere Tab
            IconColumn::make('status')
                ->boolean(),
        ])
        ->filters([
            // Digitare 'fil-filter' e premere Tab
            SelectFilter::make('status')
                ->options([
                    'draft' => 'Draft',
                    'published' => 'Published',
                ]),
        ])
        ->actions([
            // Digitare 'fil-action' e premere Tab
            Tables\Actions\EditAction::make(),
            Tables\Actions\DeleteAction::make(),
        ])
        ->bulkActions([
            // Digitare 'fil-bulk' e premere Tab
            Tables\Actions\BulkActionGroup::make([
                Tables\Actions\DeleteBulkAction::make(),
            ]),
        ]);
}
```

### Layout Components

```php
// Digitare 'fil-wizard' e premere Tab
Forms\Components\Wizard::make([
    Forms\Components\Wizard\Step::make('Personal Information')
        ->schema([
            // Digitare 'fil-grid' e premere Tab
            Forms\Components\Grid::make(2)
                ->schema([
                    // Digitare 'fil-text' e premere Tab
                    Forms\Components\TextInput::make('first_name')
                        ->required(),

                    Forms\Components\TextInput::make('last_name')
                        ->required(),
                ]),
        ]),
]);
```

## Best Practices

1. **Organizzazione del Codice**
   - Usare gli snippet per mantenere una struttura consistente
   - Raggruppare componenti correlati in sezioni
   - Utilizzare i commenti per documentare la logica complessa

2. **Autocompletamento**
   - Sfruttare l'autocompletamento per esplorare le API disponibili
   - Verificare i tipi di dati supportati
   - Controllare i metodi disponibili

3. **Diagnostica**
   - Prestare attenzione agli avvisi dell'estensione
   - Correggere gli errori segnalati
   - Seguire le best practices suggerite

## Scorciatoie da Tastiera

| Comando | Descrizione |
|---------|-------------|
| `Ctrl+Space` | Attiva l'autocompletamento |
| `Ctrl+Shift+Space` | Mostra la firma del metodo |
| `F12` | Vai alla definizione |
| `Alt+F12` | Mostra la definizione |
| `Shift+F12` | Mostra tutti i riferimenti |

## Troubleshooting

1. **Gli snippet non funzionano**
   - Verificare che l'estensione sia installata
   - Controllare che il file sia riconosciuto come PHP
   - Riavviare VSCode

2. **Autocompletamento non funziona**
   - Verificare che il progetto abbia le dipendenze Filament
   - Controllare che il file `composer.json` sia valido
   - Rigenerare l'autoload di Composer

3. **Errori di diagnostica errati**
   - Pulire la cache di VSCode
   - Aggiornare l'estensione
   - Verificare la versione di PHP

## Vedi Anche

- [Filament Documentation](https://filamentphp.com)
- [VSCode PHP Extension](https://marketplace.visualstudio.com/items?itemName=bmewburn.vscode-intelephense-client)
- [Laravel Extension Pack](https://marketplace.visualstudio.com/items?itemName=onecentlin.laravel-extension-pack)
# Filament VSCode Extension

## Panoramica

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
- `fil-rich` → RichEditor

#### Table Components
- `fil-table` → Table Builder
- `fil-col` → Table Column
- `fil-action` → Table Action
- `fil-bulk` → Bulk Action

#### Layout Components
- `fil-card` → Card
- `fil-grid` → Grid
- `fil-section` → Section
- `fil-tabs` → Tabs
- `fil-wizard` → Wizard

### 2. Autocompletamento

- Nomi dei componenti Filament
- Proprietà dei componenti
- Metodi disponibili
- Eventi
- Slot

### 3. Hover Information

Mostra documentazione al passaggio del mouse su:
- Componenti
- Metodi
- Proprietà

### 4. Diagnostica

- Validazione della sintassi
- Controllo dei tipi
- Verifica delle dipendenze

## Installazione

1. Aprire VSCode
2. Premere `Ctrl+P`
3. Incollare `ext install doonfrs.filament-snippets`
4. Premere `Enter`

## Configurazione

```json
{
    "filament.snippets.enable": true,
    "filament.hover.enable": true,
    "filament.diagnostics.enable": true,
    "filament.completion.enable": true
}
```

## Esempi di Utilizzo

### Form Builder

```php
// Digitare 'fil-form' e premere Tab
public static function form(Form $form): Form
public static function form(Form $form): Form
{
    return $form->schema([
        // Digitare 'fil-text' e premere Tab
        TextInput::make('title')
            ->required()
            ->maxLength(255),

        // Digitare 'fil-select' e premere Tab
        Select::make('status')
            ->options([
                'draft' => 'Draft',
                'published' => 'Published',
            ])
            ->required(),

        // Digitare 'fil-rich' e premere Tab
        RichEditor::make('content')
            ->required()
            ->columnSpanFull(),
    ]);
}
```

### Table Builder

```php
// Digitare 'fil-table' e premere Tab
public static function table(Table $table): Table
{
    return $table
        ->columns([
            // Digitare 'fil-col' e premere Tab
            TextColumn::make('title')
                ->searchable()
                ->sortable(),

            // Digitare 'fil-col' e premere Tab
            IconColumn::make('status')
                ->boolean(),
        ])
        ->filters([
            // Digitare 'fil-filter' e premere Tab
            SelectFilter::make('status')
                ->options([
                    'draft' => 'Draft',
                    'published' => 'Published',
                ]),
        ])
        ->actions([
            // Digitare 'fil-action' e premere Tab
            Tables\Actions\EditAction::make(),
            Tables\Actions\DeleteAction::make(),
        ])
        ->bulkActions([
            // Digitare 'fil-bulk' e premere Tab
            Tables\Actions\BulkActionGroup::make([
                Tables\Actions\DeleteBulkAction::make(),
            ]),
        ]);
}
```

### Layout Components

```php
// Digitare 'fil-wizard' e premere Tab
Forms\Components\Wizard::make([
    Forms\Components\Wizard\Step::make('Personal Information')
        ->schema([
            // Digitare 'fil-grid' e premere Tab
            Forms\Components\Grid::make(2)
                ->schema([
                    // Digitare 'fil-text' e premere Tab
                    Forms\Components\TextInput::make('first_name')
                        ->required(),

                    Forms\Components\TextInput::make('last_name')
                        ->required(),
                ]),
        ]),
]);
```

## Best Practices

1. Organizzazione del codice


---

## Fonte: `docs/filament-widgets-frontend.md`

# Filament Widgets for Frontend Components

## Overview
This document outlines the guidelines and best practices for using Filament widgets instead of Livewire components in frontend views.

## Key Principles

### 1. Module-Based Widget Organization
- **UI Module**: Contains common UI widgets (DarkModeSwitcher, ThemeSwitcher, etc.)
- **Lang Module**: Contains language-related widgets (LanguageSwitcher, TranslationManager, etc.)
- **User Module**: Contains authentication widgets (Login, Register, Logout, etc.)

### 2. Widget Structure
```php
namespace Modules\{Module}\Filament\Widgets;

use Modules\Xot\Filament\Widgets\XotBaseWidget;

class WidgetName extends XotBaseWidget
{
    protected static string $view = 'module::filament.widgets.widget-name';

    // Widget logic here
}
```

### 3. View Usage in Blade Templates
Replace Livewire components:
```blade
{{-- OLD: Livewire components --}}
<livewire:dark-mode-switcher />
<livewire:lang.switcher />

{{-- NEW: Filament widgets --}}
<x-filament-widgets::widget :widget="\Modules\UI\Filament\Widgets\DarkModeSwitcherWidget::class" />
<x-filament-widgets::widget :widget="\Modules\Lang\Filament\Widgets\LanguageSwitcherWidget::class" />
```

## Benefits of Filament Widgets over Livewire

1. **Better Integration**: Seamless integration with Filament admin panel
2. **Consistent Patterns**: Uniform widget structure across the application
3. **Enhanced Security**: Built-in Filament security features
4. **Performance**: Optimized rendering and state management
5. **Maintainability**: Clear separation of concerns by module

## Implementation Examples

### Dark Mode Switcher Widget (UI Module)
**Location**: `Modules/UI/app/Filament/Widgets/DarkModeSwitcherWidget.php`
**View**: `Modules/UI/resources/views/filament/widgets/dark-mode-switcher.blade.php`

### Language Switcher Widget (Lang Module)
**Location**: `Modules/Lang/app/Filament/Widgets/LanguageSwitcherWidget.php`
**View**: `Modules/Lang/resources/views/filament/widgets/language-switcher.blade.php`

## Migration Checklist

1. ✅ Identify Livewire components in frontend views
2. ✅ Create corresponding Filament widgets in appropriate modules
3. ✅ Update blade templates to use Filament widgets
4. ✅ Test functionality and ensure proper rendering
5. ✅ Remove deprecated Livewire components
6. ✅ Update documentation and guidelines

## Rules and Conventions

1. **Naming**: Widget classes should end with "Widget" (e.g., `DarkModeSwitcherWidget`)
2. **Location**: Widgets must be placed in their respective module's `Filament/Widgets` directory
3. **Views**: Widget views should use module namespace (e.g., `ui::filament.widgets.widget-name`)
4. **Inheritance**: All widgets should extend `XotBaseWidget` for consistency
5. **Dependencies**: Widgets should not have external dependencies outside their module

## Common Patterns

### State Management
```php
public bool $darkMode = false;

public function mount(): void
{
    $this->darkMode = filter_var(request()->cookie('dark_mode', 'false'), FILTER_VALIDATE_BOOLEAN);
}

public function toggleDarkMode(): void
{
    $this->darkMode = !$this->darkMode;
    Cookie::queue('dark_mode', $this->darkMode ? 'true' : 'false', 60 * 24 * 30);
    $this->dispatch('darkModeUpdated', ['darkMode' => $this->darkMode]);
}
```

### Event Handling
```blade
<button
    x-data="{ darkMode: {{ $darkMode ? 'true' : 'false' }} }"
    @click="
        darkMode = !darkMode;
        $dispatch('darkModeUpdated', { darkMode: darkMode });
        $wire.toggleDarkMode();
    "
>
    <!-- Content -->
</button>
```

## Testing

Widgets should be tested for:
- ✅ Proper rendering in different contexts
- ✅ State management and persistence
- ✅ Event handling and dispatching
- ✅ Cross-browser compatibility
- ✅ Accessibility compliance

## Performance Considerations

1. **Minimal JavaScript**: Use Alpine.js for simple interactions
2. **Efficient Rendering**: Leverage Filament's optimized rendering
3. **Caching**: Implement appropriate caching strategies for static content
4. **Lazy Loading**: Consider lazy loading for complex widgets

## Security Considerations

1. **CSRF Protection**: Filament widgets include built-in CSRF protection
2. **XSS Prevention**: Use proper escaping in blade templates
3. **Input Validation**: Validate all user inputs in widget methods
4. **Authorization**: Implement proper authorization checks where needed

## Troubleshooting

### Common Issues
1. **Widget not rendering**: Check if widget is properly registered
2. **Events not firing**: Verify Alpine.js and Livewire integration
3. **State not persisting**: Check cookie/localStorage implementation
4. **Styling issues**: Ensure proper CSS classes and responsive design

### Debugging Tips
1. Use browser developer tools to inspect widget elements
2. Check Laravel logs for any backend errors
3. Verify widget view paths and namespaces
4. Test widget functionality in isolation

## Future Enhancements

1. **Widget Registry**: Centralized widget registration system
2. **Theme Support**: Widget theming capabilities
3. **Internationalization**: Multi-language support for widget labels
4. **Accessibility**: Enhanced accessibility features
5. **Analytics**: Usage tracking and analytics integration


---

## Fonte: `docs/filosofia-modulo-ui.md`

# Analisi Approfondita del Modulo UI

> **Generato**: 2025-12-24
> **Scopo**: Documentare la filosofia, logica, business logic e architettura del modulo UI

---

## 1. LOGICA - Come Funziona il Modulo UI

### Architettura Componenti Custom Filament

Il modulo UI è **il layer di estensione e personalizzazione di Filament v4**, strutturato su tre pilastri:

**A) Custom Filament Components (56 file PHP)**
```
app/Filament/
├── Tables/Columns/        # 8 colonne custom (IconStateColumn, GroupColumn, etc.)
├── Forms/Components/      # 15 form fields custom (InlineDatePicker, RadioBadge, LocationSelector)
├── Widgets/              # 11 widgets (StatsOverviewWidget, UserCalendarWidget, DarkModeSwitcherWidget)
├── Blocks/               # 14 blocchi CMS (Hero, Heading, Paragraph, Image, Video, etc.)
└── Actions/              # 2 azioni (TableLayoutToggleHeaderAction, TableLayoutToggleTableAction)
```

**B) Blade View Components (11+ file PHP)**
```
app/View/Components/
├── Blocks/Hero/Simple.php
├── Render/Block.php, Blocks.php
├── Navbar.php, Sidebar.php, Logo.php, Svg.php
└── DarkModeSwitcher.php, BreadLink.php, Std.php
```

**C) Sistema di Enums & Traits**
- `TableLayoutEnum` - Gestione layout LIST/GRID con traduzioni automatiche
- `TableLayoutTrait` - Session persistence per scelta layout utente
- `TransTrait` - Traduzioni automatiche via `transClass()`

### Pattern di Estensione

**Estende Filament, NON lo sostituisce:**

```php
// IconStateColumn estende IconColumn (Filament)
class IconStateColumn extends IconColumn {
    // Aggiunge integrazione con Spatie ModelStates
    // Aggiunge modal per transizioni di stato
    // Mantiene 100% compatibilità Filament
}

// InlineDatePicker estende DatePicker (Filament)
class InlineDatePicker extends DatePicker {
    // Aggiunge calendario inline sempre visibile
    // Aggiunge date selettive con enabledDates()
    // Aggiunge localizzazione Carbon automatica
}

// RadioBadge estende Radio (Filament)
class RadioBadge extends Radio {
    // Aggiunge badge colorati per opzioni
    // Integra HasColor/HasIcon da enum
    // Mantiene validazione Filament
}
```

**NO UIBase - Usa XotBase:**

Il modulo UI **NON** ha classi UIBase. Tutti i componenti:
- Estendono direttamente classi Filament native (Column, Field, Widget, Block)
- **OPPURE** estendono classi XotBase del modulo Xot (XotBaseWidget, XotBaseColumn, XotBasePage, ecc.)

Questo è intenzionale: UI è un **consumer** di Xot, non un base layer.

---

## 2. FILOSOFIA - Principi di Design UI/UX ed Estensibilità

### Principi Core

**A) Riusabilità Senza Duplicazione (DRY)**

Ogni componente è progettato per essere riutilizzato in più moduli senza duplicazione:

```php
// InlineDatePicker - Usato in TechPlanner, Employee, Cms
// LocationSelector - Usato in TechPlanner, Employee, Geo
// IconStateColumn - Usato in tutti i moduli con Spatie ModelStates
// RadioCollection - Usato per selezioni complesse multimodulo
```

**B) KISS - Keep It Simple, Stupid**

I componenti seguono il principio KISS:

```php
// InlineDatePicker - Codice documentato come esempio:
/**
 * Principi:
 * - DRY: Don't Repeat Yourself - Codice senza duplicazioni
 * - KISS: Keep It Simple, Stupid - Semplicità sopra tutto
 * - Carbon First: Localizzazione automatica tramite Carbon
 * - Design One Theme: UI/UX conforme al tema standard
 */
```

**C) Estensibilità per Composizione**

Componenti sono estensibili tramite composizione, non ereditarietà multipla:

```php
// TableLayoutEnum - Composizione di interfacce
enum TableLayoutEnum: string implements HasColor, HasIcon, HasLabel
{
    use TransTrait;  // Composizione via trait

    case LIST = 'list';
    case GRID = 'grid';

    // Metodi specifici per layout
    public function getTableContentGrid(): ?array { ... }
    public function toggle(): self { ... }
}
```

**D) Auto-Discovery e Convention Over Configuration**

Il modulo preferisce auto-discovery a configurazione esplicita:

```php
// UIServiceProvider estende XotBaseServiceProvider
class UIServiceProvider extends XotBaseServiceProvider
{
    public string $name = 'UI';

    // Componenti Blade auto-scoperti da directory
    public function getComponentViewPath(): string
    {
        return app(GetModulePathByGeneratorAction::class)
            ->execute($this->name, 'component-view');
    }
}
```

---

## 3. BUSINESS LOGIC - Componenti Forniti

### Categorie Componenti

**A) Table Columns (8 componenti)**

| Componente | Scopo Business | Pattern Utilizzato |
|------------|----------------|-------------------|
| `IconStateColumn` | Visualizza e transiziona stati (Spatie ModelStates) | State Machine + Modal Action |
| `IconStateSplitColumn` | Stati split in due colonne (stato corrente + prossimo) | Complex State Transition |
| `SelectStateColumn` | Transizione stati via dropdown | Inline State Selection |
| `IconStateGroupColumn` | Raggruppa più stati in column group | State Aggregation |
| `GroupColumn` | Raggruppa più colonne logicamente | Logical Grouping |
| `TreeColumn` | Visualizza dati gerarchici (nested sets) | Tree Navigation |
| `IconColumn` | Icone custom estendibili | Icon Display |
| `DummyActionsColumn` | Placeholder per azioni | Placeholder Pattern |

**B) Form Components (15 componenti)**

| Componente | Scopo Business | Use Case |
|------------|----------------|----------|
| `InlineDatePicker` | Selezione date con calendario inline | Appuntamenti, prenotazioni, scadenze |
| `RadioBadge` | Radio con badge colorati (enum HasColor) | Stato, priorità, categoria |
| `RadioCollection` | Radio con item custom (template personalizzabile) | Selezione studi medici, sedi, prodotti |
| `RadioIcon` | Radio con icone | Scelta icona, tipo attività |
| `RadioImage` | Radio con immagini | Selezione tema, layout, prodotto |
| `LocationSelector` | Geolocation (Regione → Provincia → CAP) | Indirizzi, sedi, clienti |
| `OpeningHoursField` | Orari apertura business (mattina/pomeriggio) | Studi, negozi, uffici |
| `IconPicker` | Selezione icona da pack | Personalizzazione UI |
| `AddressField` | Indirizzo completo strutturato | Indirizzi clienti, sedi |
| `TreeField` | Selezione gerarchica | Categorie, organizzazione |
| `SelectState` | Select per transizioni stato | Workflow management |
| `PasswordStrengthField` | Password con strength indicator | Sicurezza account |
| `QrReader` | Lettura QR code | Check-in, inventario |
| `ParentSelect` | Select parent per alberi | Categorie, organizzazione |
| `Children` | Gestione figli (nested) | Relazioni parent-child |

**C) Widgets (11 componenti)**

| Widget | Scopo Business |
|--------|----------------|
| `StatsOverviewWidget` | Dashboard statistiche overview |
| `HeroWidget` | Banner hero homepage |
| `UserCalendarWidget` | Calendario eventi utente |
| `DarkModeSwitcherWidget` | Toggle tema chiaro/scuro |
| `RowWidget` | Layout helper per righe |
| `GroupWidget` | Raggruppamento widget |
| `OverlookWidget` | Panoramica dati |
| `RedirectWidget` | Redirect automatico |
| `TestWidget`, `TestChartWidget` | Testing e sviluppo |
| `StatWithIconWidget` | Stat singola con icona |

**D) Blocks CMS (14 componenti)**

Sistema per composizione pagine dinamiche:

```
Hero, Heading, Paragraph, Image, VideoSpatie, Slider, Contact,
Category, Navigation, Post, Page, ImagesGallery, Title, + altri
```

Utilizzati dal modulo Cms per costruire pagine senza hard-coding HTML.

---

## 4. POLITICA - Regole per Naming, Convenzioni Blade/Livewire

### Regole Critiche

**A) MAI usare `->label()` - SEMPRE traduzioni automatiche**

Questa è la **regola religiosa più importante** del modulo:

```php
// ❌ GRAVEMENTE ERRATO - NON FARE MAI QUESTO
TextColumn::make('name')->label('Nome')
Action::make('save')->label('Salva')

// ✅ CORRETTO - Traduzioni automatiche da lang/
TextColumn::make('name')  // Traduzione: ui::fields.name.label
Action::make('save')      // Traduzione: ui::actions.save.label
```

**Perché:**
- Sistema traduzioni automatico del `LangServiceProvider`
- Centralizzazione in file `lang/`
- Type safety e controllo PHPStan
- Performance ottimizzata

**B) Struttura Traduzioni Espansa**

Ogni campo deve avere struttura completa:

```php
// lang/it/fields.php
'name' => [
    'label' => 'Nome',
    'placeholder' => 'Inserisci nome',
    'tooltip' => 'Nome completo dell\'utente',
    'helper_text' => 'Nome e cognome dell\'utente',
],
```

**C) MAI `property_exists()` con Eloquent - SEMPRE `isset()`**

```php
// ❌ GRAVEMENTE ERRATO
if (property_exists($model, 'email')) { ... }

// ✅ CORRETTO - isset() rispetta __isset() magico
if (isset($model->email)) { ... }
```

**D) Naming Conventions**

- **Componenti Blade**: `kebab-case` (es. `inline-date-picker`)
- **Classi PHP**: `PascalCase` (es. `InlineDatePicker`)
- **Views**: `kebab-case` (es. `filament/forms/components/inline-date-picker.blade.php`)
- **Props componenti**: `camelCase` con type hints

**E) Case-Sensitive File Naming**

**CRITICO**: Mai creare file che differiscono solo per case:

```
❌ ERRATO - Conflitto cross-filesystem
TimeclockWidget.php
TimeClockWidget.php

✅ CORRETTO - Consistente PascalCase
TimeClockWidget.php  # Solo questo
```

### Convenzioni Blade/Livewire

**Slots Nominati:**
```blade
<x-ui.component>
    <x-slot:header>...</x-slot>
    <x-slot:footer>...</x-slot>
    {{ $slot }}  <!-- Contenuto principale -->
</x-ui.component>
```

**Props Tipizzate:**
```php
class CustomComponent extends Component
{
    public function __construct(
        public readonly string $label,
        public readonly ?string $hint = null,
        public readonly bool $required = false,
    ) {}
}
```

---

## 5. RELIGIONE - Dogmi (Mai label, Sempre traduzioni, UIBase vs XotBase)

### Dogmi Inviolabili

**A) DOGMA #1: Mai usare `->label()`, SEMPRE traduzioni**

Questo è il **dogma religioso centrale**:

- **Pentimento**: Ogni `->label()` nel codice è un peccato mortale
- **Penitenza**: Implementare traduzione in `lang/it/`, `lang/en/`, `lang/de/`
- **Redenzione**: Rimuovere `->label()` e testare traduzione automatica

**Documentazione ufficiale:** `docs/never-use-label-rule.md`

**B) DOGMA #2: UIBase NON ESISTE - Usa XotBase**

**Rivelazione critica:** Il modulo UI **NON** ha classi UIBase.

```php
// ❌ NON ESISTE
use Modules\UI\Filament\Resources\UIBaseResource;

// ✅ ESISTE - Usa sempre XotBase
use Modules\Xot\Filament\Resources\XotBaseResource;
use Modules\Xot\Filament\Pages\XotBasePage;
use Modules\Xot\Filament\Widgets\XotBaseWidget;
```

**Perché:** UI è un **modulo consumer**, non un base layer. XotBase è il layer di base.

**C) DOGMA #3: TransTrait per Enum - Mai hardcoded labels**

Enum devono sempre usare `TransTrait` per label/color/icon:

```php
enum TableLayoutEnum: string implements HasColor, HasIcon, HasLabel
{
    use TransTrait;  // ← DOGMA

    case LIST = 'list';
    case GRID = 'grid';

    public function getLabel(): string
    {
        return $this->transClass(self::class, $this->value . '.label');
    }

    public function getColor(): string
    {
        return $this->transClass(self::class, $this->value . '.color');
    }
}
```

**D) DOGMA #4: PHPStan Level 10 - Zero Tolerance**

Ogni file deve passare PHPStan Level 10:
- Type hints completi
- No `@phpstan-ignore` senza justification
- No generic non risolti

**E) DOGMA #5: Strict Types Everywhere**

```php
<?php

declare(strict_types=1);  // ← SEMPRE in ogni file PHP

namespace Modules\UI\...;
```

---

## 6. SCOPO - Obiettivo: Libreria Componenti Riusabili

### Mission Statement

**Fornire una libreria completa di componenti UI riusabili che:**

1. **Estende Filament v4** senza sostituirlo
2. **Elimina duplicazione** tra moduli
3. **Centralizza pattern UI** comuni
4. **Garantisce consistenza** visiva
5. **Facilita localizzazione** automatica
6. **Ottimizza performance** rendering

### Use Cases Principali

**A) Module Consumer Pattern**

Altri moduli consumano componenti UI:

```php
// In TechPlanner/Filament/Resources/DeviceResource.php
use Modules\UI\Filament\Forms\Components\InlineDatePicker;
use Modules\UI\Filament\Tables\Columns\IconStateColumn;

public static function form(Form $form): Form
{
    return $form->schema([
        InlineDatePicker::make('installation_date')
            ->enabledDates(fn () => $this->getAvailableDates()),
    ]);
}

public static function table(Table $table): Table
{
    return $table->columns([
        IconStateColumn::make('status'),
    ]);
}
```

**B) CMS Content Builder**

Il modulo Cms usa Blocks UI per costruire pagine:

```php
// In Cms/Models/Page.php
use Filament\Forms\Components\Builder;
use Modules\UI\Filament\Blocks\{HeroBlock, HeadingBlock, ParagraphBlock};

public static function form(Form $form): Form
{
    return $form->schema([
        Builder::make('content')
            ->blocks([
                HeroBlock::make(),
                HeadingBlock::make(),
                ParagraphBlock::make(),
                // ... altri blocchi UI
            ]),
    ]);
}
```

**C) Dashboard Widgets**

Tutti i moduli usano widgets UI per dashboard:

```php
// Dashboard di qualsiasi modulo
class Dashboard extends XotBaseDashboard
{
    protected function getWidgets(): array
    {
        return [
            StatsOverviewWidget::class,
            UserCalendarWidget::class,
            // ... altri widget UI
        ];
    }
}
```

---

## 7. ZEN - L'Essenza del Sistema Componenti UI

### Il Cuore del Sistema

**"I componenti si scoprono da soli, le traduzioni emergono automaticamente, il layout si adatta responsivamente."**

### Principi Zen

**A) Auto-Discovery (Wu Wei - 無為)**

Non forzare la registrazione dei componenti, lascia che emergano:

```php
// UIServiceProvider - Auto-discovery senza configurazione
public function boot(): void
{
    // Auto-discovery dei componenti Blade dalla directory
    $componentPath = $this->getComponentViewPath();
    if (file_exists($componentPath)) {
        // Componenti auto-registrati
    }
}
```

**B) Convention Over Configuration (道 - Tao)**

Segui il Tao delle convenzioni:

```
app/Filament/Forms/Components/InlineDatePicker.php
  → resources/views/filament/forms/components/inline-date-picker.blade.php
    → Registrato automaticamente come 'ui::filament.forms.components.inline-date-picker'
```

**C) Semplicità Emergente (簡 - Kan)**

I componenti più semplici emergono come pattern comuni:

```php
// RadioBadge - Emergente da pattern ripetuto
// Prima: RadioButton + Badge hardcoded ovunque
// Dopo: RadioBadge componente riusabile
class RadioBadge extends Radio {
    // Tutta la logica badge centralizzata
}
```

**D) Flow State (流 - Ryu)**

Il layout fluisce naturalmente tra LIST e GRID:

```php
// TableLayoutEnum - Flow tra stati
public function toggle(): self
{
    return match ($this) {
        self::LIST => self::GRID,
        self::GRID => self::LIST,
    };
}
```

**E) Unità nella Molteplicità (一 - Ichi)**

Un sistema, molti componenti, una filosofia:

```
UI Module (1)
  ├── 8 Table Columns
  ├── 15 Form Components
  ├── 11 Widgets
  └── 14 Blocks
= 48 componenti, 1 filosofia coerente
```

### L'Essenza (精髓)

**Il cuore del sistema UI è:**

> **"Estendere senza sostituire, riutilizzare senza duplicare, tradurre senza hardcodare, adattare senza forzare."**

Ogni componente:
- **Estende** Filament (non lo sostituisce)
- **Riutilizza** logica comune (no duplicazione)
- **Traduce** automaticamente (no `->label()`)
- **Si adatta** responsivamente (LIST/GRID fluido)

---

## DIFFERENZA CRITICA: UIBase vs XotBase

### Verità Rivelata

**UIBase NON ESISTE nel modulo UI.**

Il modulo UI **non fornisce classi base**, ma **consuma XotBase**:

```php
// Modulo Xot fornisce le basi:
XotBaseResource
XotBasePage
XotBaseWidget
XotBaseColumn
XotBaseServiceProvider
// ... ecc.

// Modulo UI estende le basi Xot:
class StatsOverviewWidget extends BaseWidget  // Filament native
class IconStateColumn extends IconColumn      // Filament native
class TreeColumn extends XotBaseColumn        // Xot base
class UIServiceProvider extends XotBaseServiceProvider  // Xot base
```

### Gerarchia di Estensione

```
Filament v4 Native
  ├── Column, Field, Widget, Block, Action
  │
  └── Modulo Xot (Layer Base)
      ├── XotBaseResource
      ├── XotBasePage
      ├── XotBaseWidget
      └── XotBaseServiceProvider
      │
      └── Modulo UI (Consumer Layer)
          ├── IconStateColumn extends IconColumn (Filament)
          ├── InlineDatePicker extends DatePicker (Filament)
          ├── TreeColumn extends XotBaseColumn (Xot)
          └── UIServiceProvider extends XotBaseServiceProvider (Xot)
```

### Pattern Decisionale

**Quando UI estende Filament direttamente:**
- Se non serve logica base custom (es. IconStateColumn)
- Se il componente è auto-contenuto

**Quando UI estende XotBase:**
- Se serve logica base condivisa (es. TreeColumn usa XotBaseColumn)
- Se serve ServiceProvider modulare (UIServiceProvider estende XotBaseServiceProvider)

---

## INTEGRAZIONE CON TEMI

### Struttura Temi

Il modulo UI si integra con il sistema temi (Sixteen, Two, Zero):

```
laravel/Themes/Sixteen/
├── vite.config.js      # Build config tema-specifico
├── resources/
│   └── views/
│       └── components/  # Override componenti UI
└── lang/               # Traduzioni tema-specifico
```

### Override Pattern

I temi possono override componenti UI:

```blade
<!-- Default UI view -->
Modules/UI/resources/views/filament/forms/components/inline-date-picker.blade.php

<!-- Theme override (se esiste) -->
Themes/Sixteen/resources/views/filament/forms/components/inline-date-picker.blade.php
```

Laravel risolve automaticamente override temi con view namespace precedence.

---

## CONCLUSIONI

### Punti di Forza

1. **56 componenti Filament** ben organizzati e documentati
2. **PHPStan Level 10 compliant** su file core
3. **Sistema traduzioni automatico** via TransTrait
4. **TableLayoutEnum** elegante per LIST/GRID responsive
5. **Blocks CMS** per composizione pagine dinamiche
6. **No UIBase** - Architettura pulita consumer di XotBase

### Aree di Miglioramento

1. **Documentazione inline** - Alcuni componenti mancano PHPDoc completo
2. **File backup** - Rimuovere `.bak`, `.to_geo`, `.disabled`
3. **Complessità** - `OpeningHoursField` >100 righe, considerare refactoring
4. **Testing** - Coverage migliorabile

### Raccomandazioni

**Immediate:**
- Completare PHPDoc per tutti i componenti
- Rimuovere file backup/disabled
- Aggiornare docs per chiarire "NO UIBase"

**Long-term:**
- Estrarre sub-componenti da form complessi
- Aumentare test coverage
- Implementare E2E tests per workflow completi

---

**Modulo**: UI
**Versione**: 4.1.0
**Framework**: Laravel 12 + Filament 4
**PHPStan**: Level 10 ✅
**Filosofia**: Estendere, Riutilizzare, Tradurre, Adattare
**Zen**: I componenti si scoprono da soli 禅

---

## Collegamenti Utili

- [Never Use Label Rule](domain-09.md)
- [Components Guide](domain-05.md)
- [Filament 4 Migration Guide](domain-06.md)
- [Architecture Documentation](architecture-01.md)


---

## Fonte: `docs/flags-components.md`

# Componenti SVG Bandiere nel Modulo UI

## Collegamenti correlati
- [Documentazione centrale](/docs/README.md)
- [Collegamenti documentazione](/docs/collegamenti-documentazione.md)
- [Documentazione UI](/laravel/Modules/UI/docs/README.md)
- [Documentazione sezioni](/docs/sections.md)
- [Header: Lingua e Utente](/laravel/Themes/One/docs/sections/HEADER_LANGUAGE_USER_DROPDOWN.md)
- [Implementazione CMS](/laravel/Modules/Cms/docs/sections/HEADER_LANGUAGE_USER_DROPDOWN.md)

## Panoramica

Il modulo UI di  include una vasta collezione di SVG di bandiere nazionali che possono essere utilizzati come componenti Blade. Questi componenti sono autoregistrati e possono essere facilmente integrati in qualsiasi parte dell'applicazione, incluso il selettore di lingue nell'header.
Il modulo UI di <nome progetto> include una vasta collezione di SVG di bandiere nazionali che possono essere utilizzati come componenti Blade. Questi componenti sono autoregistrati e possono essere facilmente integrati in qualsiasi parte dell'applicazione, incluso il selettore di lingue nell'header.
Il modulo UI di <nome progetto> include una vasta collezione di SVG di bandiere nazionali che possono essere utilizzati come componenti Blade. Questi componenti sono autoregistrati e possono essere facilmente integrati in qualsiasi parte dell'applicazione, incluso il selettore di lingue nell'header.

## Struttura dei Componenti Bandiera

I file SVG delle bandiere sono archiviati in:
```
Modules/UI/resources/svg/flags/
Modules/UI/resources/svg/flags/
Modules/UI/resources/svg/flags/
```

Ogni bandiera è rappresentata da un file SVG con il codice ISO del paese come nome file (ad esempio, `it.svg` per l'Italia, `gb.svg` per il Regno Unito).

## Registrazione Automatica

I componenti SVG sono autoregistrati tramite il metodo `registerBladeIcons()` nel `XotBaseServiceProvider`. Questo metodo configura i set di icone Blade con il prefisso del modulo, consentendo di utilizzare i componenti SVG delle bandiere in qualsiasi vista Blade.

```php
public function registerBladeIcons(): void
{
    // ...
    $svgPath = module_path($this->name, $relativePath.'/../svg');
    // ...
    Config::set('blade-icons.sets.'.$this->nameLower.'.path', $svgPath);
    Config::set('blade-icons.sets.'.$this->nameLower.'.prefix', $this->nameLower);
}
```

## Utilizzo dei Componenti Bandiera

### Sintassi Base

I componenti SVG delle bandiere possono essere utilizzati con la seguente sintassi:

```blade
<x-ui-flags.it class="h-5 w-5" />
<x-ui-flags.gb class="h-5 w-5" />
<x-ui-flags.fr class="h-5 w-5" />
```

Dove:
- `ui` è il prefisso del modulo (in minuscolo)
- `flags` è la sottodirectory all'interno della cartella `svg`
- `it`, `gb`, `fr` sono i codici ISO dei paesi

### Attributi Supportati

I componenti SVG supportano tutti gli attributi HTML standard, inclusi:

- `class`: Per applicare classi CSS
- `style`: Per applicare stili inline
- `width` e `height`: Per dimensionare l'SVG
- `title`: Per aggiungere un titolo accessibile
- `aria-*`: Per migliorare l'accessibilità

### Esempio con Attributi

```blade
<x-ui-flags.it
    class="h-6 w-6 rounded-full shadow-sm"
    title="Italiano"
    aria-label="Seleziona lingua italiana"
/>
```

## Utilizzo dei Componenti Bandiera con Filament

### Sintassi Corretta
Le bandiere devono essere utilizzate come icone Filament:

```blade
{{-- Per icone semplici --}}
<x-filament::icon
    :icon="'ui-flags.' . $flagCode"
    class="h-5 w-5 text-gray-500 dark:text-gray-400"
    :label="$flagCode"
    aria-hidden="true"
/>

{{-- Per pulsanti con icone --}}
<x-filament::icon-button
    :icon="'ui-flags.' . $flagCode"
    class="h-5 w-5"
    :label="$flagCode"
    aria-hidden="true"
/>
```

### Vantaggi dell'Uso dei Componenti Filament
1. **Coerenza**: Mantiene lo stile del design system
2. **Tema Scuro**: Gestione automatica del tema scuro
3. **Accessibilità**: Componenti già ottimizzati per l'accessibilità
4. **Manutenibilità**: Codice più pulito e standardizzato

### Implementazione nel Selettore di Lingue
```blade
<x-filament::dropdown>
    <x-slot name="trigger">
        <x-filament::icon-button
            :icon="'ui-flags.' . $flagCode"
            class="h-5 w-5"
            :label="$flagCode"
            aria-hidden="true"
        />
    </x-slot>

    <x-filament::dropdown.list>
        @foreach($languages as $code => $language)
            <x-filament::dropdown.list.item>
                <x-filament::icon
                    :icon="'ui-flags.' . $code"
                    class="h-5 w-5 text-gray-500 dark:text-gray-400"
                    :label="$code"
                />
                <span>{{ $language['name'] }}</span>
            </x-filament::dropdown.list.item>
        @endforeach
    </x-filament::dropdown.list>
</x-filament::dropdown>
```

## Vantaggi dell'Utilizzo dei Componenti SVG

1. **Qualità Visiva**: Gli SVG sono vettoriali e mantengono la qualità a qualsiasi dimensione
2. **Personalizzazione**: Facile da personalizzare con classi CSS
3. **Prestazioni**: Gli SVG sono leggeri e non richiedono richieste HTTP aggiuntive
4. **Accessibilità**: Possibilità di aggiungere attributi di accessibilità
5. **Coerenza**: Utilizzo di componenti nativi di
5. **Coerenza**: Utilizzo di componenti nativi di <nome progetto>
5. **Coerenza**: Utilizzo di componenti nativi di <nome progetto>

## Bandiere Disponibili

Il modulo UI include bandiere per tutti i paesi ISO, tra cui:

- `it.svg`: Italia
- `gb.svg`: Regno Unito
- `fr.svg`: Francia
- `de.svg`: Germania
- `es.svg`: Spagna
- `us.svg`: Stati Uniti
- ... e molti altri

## Gestione delle Proporzioni delle Bandiere

### Proporzioni Originali
Le bandiere SVG hanno proporzioni specifiche che devono essere rispettate:
- Bandiere standard: rapporto 3:2 (es. Italia, Francia)
- Bandiere speciali: rapporto 2:1 (es. Regno Unito)

### Implementazione Corretta
Per visualizzare correttamente le bandiere, è necessario:

1. **Contenitore**:
   ```blade
   <div class="relative w-6 h-6 overflow-hidden rounded-full">
   ```

2. **Bandiera**:
   ```blade
   <x-dynamic-component
       :component="'ui-flags.' . $flagCode"
       class="w-6 h-4 absolute inset-0 object-contain"
       aria-hidden="true"
   />
   ```

### Note Importanti
- Usare `object-contain` invece di `object-cover` per mantenere le proporzioni
- Impostare l'altezza della bandiera a 2/3 della larghezza per il rapporto 3:2
- Per bandiere con rapporto 2:1, usare altezza = larghezza/2

### Esempio di Implementazione
```blade
<div class="relative w-6 h-6 overflow-hidden rounded-full ring-1 ring-gray-200">
    <x-dynamic-component
        :component="'ui-flags.' . $flagCode"
        class="w-6 h-4 absolute inset-0 object-contain"
        aria-hidden="true"
    />
</div>
```
# Componenti SVG Bandiere nel Modulo UI

## Collegamenti correlati
- [Documentazione centrale](/docs/README.md)
- [Collegamenti documentazione](/docs/collegamenti-documentazione.md)
- [Documentazione UI](/laravel/Modules/UI/docs/README.md)
- [Documentazione sezioni](/docs/sections.md)
- [Header: Lingua e Utente](/laravel/Themes/One/docs/sections/HEADER_LANGUAGE_USER_DROPDOWN.md)
- [Implementazione CMS](/laravel/Modules/Cms/docs/sections/HEADER_LANGUAGE_USER_DROPDOWN.md)

## Panoramica

Il modulo UI di <nome progetto> include una vasta collezione di SVG di bandiere nazionali che possono essere utilizzati come componenti Blade. Questi componenti sono autoregistrati e possono essere facilmente integrati in qualsiasi parte dell'applicazione, incluso il selettore di lingue nell'header.

## Struttura dei Componenti Bandiera

I file SVG delle bandiere sono archiviati in:
```
Modules/UI/resources/svg/flags/
```

Ogni bandiera è rappresentata da un file SVG con il codice ISO del paese come nome file (ad esempio, `it.svg` per l'Italia, `gb.svg` per il Regno Unito).

## Registrazione Automatica

I componenti SVG sono autoregistrati tramite il metodo `registerBladeIcons()` nel `XotBaseServiceProvider`. Questo metodo configura i set di icone Blade con il prefisso del modulo, consentendo di utilizzare i componenti SVG delle bandiere in qualsiasi vista Blade.

```php
public function registerBladeIcons(): void
{
    // ...
    $svgPath = module_path($this->name, $relativePath.'/../svg');
    // ...
    Config::set('blade-icons.sets.'.$this->nameLower.'.path', $svgPath);
    Config::set('blade-icons.sets.'.$this->nameLower.'.prefix', $this->nameLower);
}
```

## Utilizzo dei Componenti Bandiera

### Sintassi Base

I componenti SVG delle bandiere possono essere utilizzati con la seguente sintassi:

```blade
<x-ui-flags.it class="h-5 w-5" />
<x-ui-flags.gb class="h-5 w-5" />
<x-ui-flags.fr class="h-5 w-5" />
```

Dove:
- `ui` è il prefisso del modulo (in minuscolo)
- `flags` è la sottodirectory all'interno della cartella `svg`
- `it`, `gb`, `fr` sono i codici ISO dei paesi

### Attributi Supportati

I componenti SVG supportano tutti gli attributi HTML standard, inclusi:

- `class`: Per applicare classi CSS
- `style`: Per applicare stili inline
- `width` e `height`: Per dimensionare l'SVG
- `title`: Per aggiungere un titolo accessibile
- `aria-*`: Per migliorare l'accessibilità

### Esempio con Attributi

```blade
<x-ui-flags.it
    class="h-6 w-6 rounded-full shadow-sm"
    title="Italiano"
    aria-label="Seleziona lingua italiana"
/>
```

## Utilizzo dei Componenti Bandiera con Filament

### Sintassi Corretta
Le bandiere devono essere utilizzate come icone Filament:

```blade
{{-- Per icone semplici --}}
<x-filament::icon
    :icon="'ui-flags.' . $flagCode"
    class="h-5 w-5 text-gray-500 dark:text-gray-400"
    :label="$flagCode"
    aria-hidden="true"
/>

{{-- Per pulsanti con icone --}}
<x-filament::icon-button
    :icon="'ui-flags.' . $flagCode"
    class="h-5 w-5"
    :label="$flagCode"
    aria-hidden="true"
/>
```

### Vantaggi dell'Uso dei Componenti Filament
1. **Coerenza**: Mantiene lo stile del design system
2. **Tema Scuro**: Gestione automatica del tema scuro
3. **Accessibilità**: Componenti già ottimizzati per l'accessibilità
4. **Manutenibilità**: Codice più pulito e standardizzato

### Implementazione nel Selettore di Lingue
```blade
<x-filament::dropdown>
    <x-slot name="trigger">
        <x-filament::icon-button
            :icon="'ui-flags.' . $flagCode"
            class="h-5 w-5"
            :label="$flagCode"
            aria-hidden="true"
        />
    </x-slot>

    <x-filament::dropdown.list>
        @foreach($languages as $code => $language)
            <x-filament::dropdown.list.item>
                <x-filament::icon
                    :icon="'ui-flags.' . $code"
                    class="h-5 w-5 text-gray-500 dark:text-gray-400"
                    :label="$code"
                />
                <span>{{ $language['name'] }}</span>
            </x-filament::dropdown.list.item>
        @endforeach
    </x-filament::dropdown.list>
</x-filament::dropdown>
```

## Vantaggi dell'Utilizzo dei Componenti SVG

1. **Qualità Visiva**: Gli SVG sono vettoriali e mantengono la qualità a qualsiasi dimensione
2. **Personalizzazione**: Facile da personalizzare con classi CSS
3. **Prestazioni**: Gli SVG sono leggeri e non richiedono richieste HTTP aggiuntive
4. **Accessibilità**: Possibilità di aggiungere attributi di accessibilità
5. **Coerenza**: Utilizzo di componenti nativi di <nome progetto>

## Bandiere Disponibili

Il modulo UI include bandiere per tutti i paesi ISO, tra cui:

- `it.svg`: Italia
- `gb.svg`: Regno Unito
- `fr.svg`: Francia
- `de.svg`: Germania
- `es.svg`: Spagna
- `us.svg`: Stati Uniti
- ... e molti altri

## Gestione delle Proporzioni delle Bandiere

### Proporzioni Originali
Le bandiere SVG hanno proporzioni specifiche che devono essere rispettate:
- Bandiere standard: rapporto 3:2 (es. Italia, Francia)
- Bandiere speciali: rapporto 2:1 (es. Regno Unito)

### Implementazione Corretta
Per visualizzare correttamente le bandiere, è necessario:

1. **Contenitore**:
   ```blade
   <div class="relative w-6 h-6 overflow-hidden rounded-full">
   ```

2. **Bandiera**:
   ```blade
   <x-dynamic-component
       :component="'ui-flags.' . $flagCode"
       class="w-6 h-4 absolute inset-0 object-contain"
       aria-hidden="true"
   />
   ```

### Note Importanti
- Usare `object-contain` invece di `object-cover` per mantenere le proporzioni
- Impostare l'altezza della bandiera a 2/3 della larghezza per il rapporto 3:2
- Per bandiere con rapporto 2:1, usare altezza = larghezza/2

### Esempio di Implementazione
```blade
<div class="relative w-6 h-6 overflow-hidden rounded-full ring-1 ring-gray-200">
    <x-dynamic-component
        :component="'ui-flags.' . $flagCode"
        class="w-6 h-4 absolute inset-0 object-contain"
        aria-hidden="true"
    />
</div>
```

## Conclusione

L'utilizzo dei componenti SVG delle bandiere del modulo UI è il modo più efficace per rendere il selettore di lingue nell'header più accattivante e visibile. Questi componenti sono già integrati  e possono essere facilmente utilizzati in qualsiasi parte dell'applicazione.


---

## Fonte: `docs/folio-volt-best-practices.md`

# Laravel Folio + Volt - Best Practices and Patterns Analysis

## Overview

Based on research of multiple Laravel Folio + Volt repositories and official documentation, this document outlines the best practices and patterns for implementing Folio + Volt in applications.

## Key Patterns Identified

### 1. File Structure
- **Pages Directory**: Folio automatically maps files in `resources/views/pages/` to routes
  - Example: `resources/views/pages/events.blade.php` → `/events`
  - Example: `resources/views/pages/events/[event].blade.php` → `/events/{event}`
- **Subdirectories**: Organize related pages in subdirectories (e.g., `resources/views/pages/auth/`)
- **Blade Components**: Store reusable UI components in `resources/views/components/`

### 2. Volt Component Structure
- Volt components can exist within Folio pages using the `@volt` directive
- Components can also be standalone files in `resources/views/livewire/` or custom mounted directories
- Single-file components combine PHP logic and Blade template

Example of a Volt component in a Folio page:
```blade
<?php
use App\Models\Event;
use function Livewire\Volt\{computed, mount};

$events = computed(fn () => Event::upcoming()->get());
?>

<x-layout>
    @volt('events-list')
        <div class="events-container">
            @foreach($this->events as $event)
                <div class="event-card">
                    <h3>{{ $event->title }}</h3>
                    <p>{{ $event->date }}</p>
                </div>
            @endforeach
        </div>
    @endvolt
</x-layout>
```

### 3. Authentication Patterns
- Apply middleware using the `middleware()` function within page files
- Common authentication routes: `login.blade.php`, `register.blade.php`, `verify.blade.php`
- Use `middleware(['auth', 'verified'])` for protected pages
- Authentication files typically located in `resources/views/pages/auth/`

### 4. Layout and Component Structure
- Create a main layout component (e.g., `resources/views/components/layout.blade.php`)
- Use anonymous Blade components for consistent page structure
- Implement a consistent navigation component that can be included across pages

### 5. Data Handling
- Use `computed()` for data that should be cached until dependencies change
- Use `state()` for reactive properties
- Use `mount()` for initialization logic when component loads
- Sushi package can be used for dummy data in development

### 6. Middleware Application
Middleware can be applied in multiple ways:
- Per page: `middleware(['auth'])` inside the page file
- Per directory: Using Folio path configuration with middleware
- Globally: Through Laravel's HTTP kernel

Example:
```php
<?php
use function Laravel\Folio\middleware;

middleware(['auth', 'verified']);
```

### 7. Naming and Routing Conventions
- Folio automatically creates routes based on file names
- Use `[parameter].blade.php` for route parameters (e.g., `[event].blade.php` → `/events/{event}`)
- Use `[...wildcard].blade.php` for wildcard parameters
- Use `index.blade.php` for default page in a directory (e.g., `events/index.blade.php` → `/events`)

### 8. Component Organization
- Reusable components go in `resources/views/components/`
- Page-specific interactive elements can use inline `@volt` directive
- Complex reusable components can be full Livewire class components

## Best Practices Summary
1. Keep page logic minimal and focused
2. Use computed properties for data that doesn't change frequently
3. Apply appropriate middleware for access control
4. Organize files in a logical directory structure
5. Use consistent layouts across the application
6. Leverage Laravel's built-in authentication features
7. Take advantage of route caching with `php artisan route:cache`
8. Use type hints and return types where possible for better code quality

## References
- Laravel Folio Documentation: https://laravel.com/docs/folio
- Laravel Volt Documentation: https://livewire.laravel.com/docs/volt
- Jason Beggs Laravel News Example: https://github.com/jasonlbeggs/laravel-news-volt-folio-example
- Genesis Starter Kit: https://github.com/thedevdojo/genesis

## Date
2025-11-29


---

## Fonte: `docs/form-components.md`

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
        'firstDayOfWeek' => 1, // Lunedì come primo giorno della settimana
        'numberOfMonths' => 1, // Numero di mesi da mostrare
    ])
    ->required();
```
#### Caratteristiche Principali
- **Selezione Controllata**: Solo le date specificate in `enabledDates()` sono selezionabili
- **Interfaccia Intuitiva**: Navigazione tra mesi con frecce e visualizzazione chiara
- **Accessibilità Completa**: Supporto per screen reader e navigazione da tastiera
- **Design Responsivo**: Si adatta perfettamente a qualsiasi dispositivo
- **Personalizzabile**: Aspetto e comportamento completamente personalizzabili
- **Internazionalizzazione**: Supporto integrato per diverse lingue e formati di data
- **Performance Ottimizzate**: Caricamento lazy dei dati e rendering efficiente
#### Metodi Disponibili
| Metodo | Parametri | Descrizione |
|--------|-----------|-------------|
| `enabledDates` | `array|Closure $dates` | Imposta le date selezionabili (formato Y-m-d) |
| `calendarConfig` | `array $config` | Configura i parametri del calendario |
| `getEnabledDates` | - | Restituisce l'array delle date abilitate |
| `isDateEnabled` | `string $date` | Verifica se una data è abilitata |
| `generateMonthGrid` | `?int $year`, `?int $month` | Genera la griglia del mese per visualizzazione |
#### Configurazione Avanzata
    ->enabledDates(function () {
        // Logica dinamica per generare le date abilitate
        return [
            now()->format('Y-m-d'),
            now()->addDays(2)->format('Y-m-d'),
            now()->addWeek()->format('Y-m-d'),
        ];
    })
        'locale' => app()->getLocale(),
        'firstDayOfWeek' => 1, // Lunedì
        'numberOfMonths' => 2,  // Mostra 2 mesi affiancati
        'inline' => true,       // Mostra sempre il calendario
    ]);
#### Personalizzazione dello Stile
Lo stile del componente può essere personalizzato sovrascrivendo le classi CSS nel file di vista:
`resources/views/vendor/filament/forms/components/inline-date-picker.blade.php`
#### Gestione degli Eventi
    ->enabledDates($enabledDates)
    ->live()
    ->afterStateUpdated(function (Set $set, $state) {
        // Azioni da eseguire quando viene selezionata una data
        $set('related_field', $state);
    });
#### Accesso ai Dati
// Ottenere le date abilitate
$enabledDates = $datePicker->getEnabledDates();
// Verificare se una data è abilitata
$isEnabled = $datePicker->isDateEnabled('2025-06-15');
// Generare la griglia di un mese specifico
$monthGrid = $datePicker->generateMonthGrid(2025, 6);
#### Best Practice
1. **Performance**: Per un gran numero di date, utilizzare una closure per generare le date abilitate in modo lazy
2. **Accessibilità**: Assicurarsi che il componente sia accessibile da tastiera
3. **Localizzazione**: Configurare correttamente la lingua e il formato della data
4. **Validazione**: Aggiungere sempre la validazione appropriata per il campo data
5. **Stati di Caricamento**: Implementare indicatori di caricamento per operazioni asincrone
#### Esempio Completo
use Filament\Forms\Form;
use Filament\Forms\Components\Section;
public function form(Form $form): Form
public function form(Form $form): Form
public function form(Form $form): Form
{
    return $form->schema([
        Section::make('Prenotazione Appuntamento')
            ->schema([
                InlineDatePicker::make('appointment_date')
                    ->label('Seleziona una data')
                    ->enabledDates(function () {
                        // Esempio: abilita solo i prossimi 30 giorni lavorativi
                        $dates = [];
                        $date = now();
                        $count = 0;

                        while ($count < 30) {
                            if (!$date->isWeekend()) {
                                $dates[] = $date->format('Y-m-d');
                                $count++;
                            }
                            $date->addDay();
                        }
                        return $dates;
                    })
                    ->calendarConfig([
                        'locale' => 'it',
                        'firstDayOfWeek' => 1,
                        'numberOfMonths' => 2,
                    ])
                    ->required()
                    ->columnSpanFull(),
            ])
}
### Input
```blade
<x-ui::input
    name="email"
    type="email"
    label="Email"
    placeholder="Inserisci la tua email"
    :required="true"
    :disabled="false"
    :readonly="false"
    :autofocus="false"
    :autocomplete="true"
    :error="$errors->first('email')"
/>
### Select
<x-ui::select
    name="role"
    label="Ruolo"
    :options="[
        'admin' => 'Amministratore',
        'user' => 'Utente',
        'guest' => 'Ospite'
    ]"
    :multiple="false"
    :searchable="true"
    :clearable="true"
    :error="$errors->first('role')"
### Checkbox
<x-ui::checkbox
    name="terms"
    label="Accetto i termini e condizioni"
    :checked="false"
    :error="$errors->first('terms')"
### Radio
<x-ui::radio
    name="gender"
    label="Genere"
        'male' => 'Maschio',
        'female' => 'Femmina',
        'other' => 'Altro'
    :error="$errors->first('gender')"
### Textarea
<x-ui::textarea
    name="message"
    label="Messaggio"
    placeholder="Inserisci il tuo messaggio"
    :rows="4"
    :error="$errors->first('message')"
## Validazione
### Regole
- Required
- Min/Max length
- Pattern
- Custom rules
### Messaggi
- Personalizzazione messaggi errore
- Localizzazione
- Tooltip di aiuto
## Integrazione
### Livewire
use Livewire\Component;
class UserForm extends Component
    public $name;
    public $email;

    protected $rules = [
        'name' => 'required|min:3',
        'email' => 'required|email',
    ];
    public function save()
    {
        $this->validate();
        // Salva i dati
    }
### JavaScript
```javascript
// Validazione lato client
const form = document.querySelector('form');
form.addEventListener('submit', (e) => {
    if (!form.checkValidity()) {
        e.preventDefault();
        // Mostra errori
});
## Best Practices
### Utilizzo
- Validazione lato server e client
- Feedback immediato
- Accessibilità
- UX ottimizzata
### Performance
- Lazy loading
- Debounce input
- Cache validazione
- Ottimizzazione risorse
## Collegamenti
- [Componenti Base](domain-02.md)
- [Componenti Table](domain-12.md)
- [Componenti Chart](domain-03.md)
- [Componenti Layout](domain-09.md)
- [Documentazione Frontend](../Cms/project_docs/frontend-architecture.md)
## Collegamenti tra versioni di form-components.md
* [form-components.md](../../../UI/project_docs/form-components.md)
* [form-components.md](../../../UI/project_docs/roadmap/form-components.md)
- [Documentazione Frontend](../Cms/docs/frontend-architecture.md)
* [form-components.md](../../../UI/docs/form-components.md)
* [form-components.md](../../../UI/docs/roadmap/form-components.md)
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
        'firstDayOfWeek' => 1, // Lunedì come primo giorno della settimana
        'numberOfMonths' => 1, // Numero di mesi da mostrare
    ])
    ->required();
```

#### Caratteristiche Principali

- **Selezione Controllata**: Solo le date specificate in `enabledDates()` sono selezionabili
- **Interfaccia Intuitiva**: Navigazione tra mesi con frecce e visualizzazione chiara
- **Accessibilità Completa**: Supporto per screen reader e navigazione da tastiera
- **Design Responsivo**: Si adatta perfettamente a qualsiasi dispositivo
- **Personalizzabile**: Aspetto e comportamento completamente personalizzabili
- **Internazionalizzazione**: Supporto integrato per diverse lingue e formati di data
- **Performance Ottimizzate**: Caricamento lazy dei dati e rendering efficiente

#### Metodi Disponibili

| Metodo | Parametri | Descrizione |
|--------|-----------|-------------|
| `enabledDates` | `array|Closure $dates` | Imposta le date selezionabili (formato Y-m-d) |
| `calendarConfig` | `array $config` | Configura i parametri del calendario |
| `getEnabledDates` | - | Restituisce l'array delle date abilitate |
| `isDateEnabled` | `string $date` | Verifica se una data è abilitata |
| `generateMonthGrid` | `?int $year`, `?int $month` | Genera la griglia del mese per visualizzazione |

#### Configurazione Avanzata

```php
InlineDatePicker::make('appointment_date')
    ->enabledDates(function () {
        // Logica dinamica per generare le date abilitate
        return [
            now()->format('Y-m-d'),
            now()->addDays(2)->format('Y-m-d'),
            now()->addWeek()->format('Y-m-d'),
        ];
    })
    ->calendarConfig([
        'locale' => app()->getLocale(),
        'firstDayOfWeek' => 1, // Lunedì
        'numberOfMonths' => 2,  // Mostra 2 mesi affiancati
        'inline' => true,       // Mostra sempre il calendario
    ]);
```

#### Personalizzazione dello Stile

Lo stile del componente può essere personalizzato sovrascrivendo le classi CSS nel file di vista:
`resources/views/vendor/filament/forms/components/inline-date-picker.blade.php`

#### Gestione degli Eventi

```php
InlineDatePicker::make('appointment_date')
    ->enabledDates($enabledDates)
    ->live()
    ->afterStateUpdated(function (Set $set, $state) {
        // Azioni da eseguire quando viene selezionata una data
        $set('related_field', $state);
    });
```

#### Accesso ai Dati

```php
// Ottenere le date abilitate
$enabledDates = $datePicker->getEnabledDates();

// Verificare se una data è abilitata
$isEnabled = $datePicker->isDateEnabled('2025-06-15');

// Generare la griglia di un mese specifico
$monthGrid = $datePicker->generateMonthGrid(2025, 6);
```

#### Best Practice

1. **Performance**: Per un gran numero di date, utilizzare una closure per generare le date abilitate in modo lazy
2. **Accessibilità**: Assicurarsi che il componente sia accessibile da tastiera
3. **Localizzazione**: Configurare correttamente la lingua e il formato della data
4. **Validazione**: Aggiungere sempre la validazione appropriata per il campo data
5. **Stati di Caricamento**: Implementare indicatori di caricamento per operazioni asincrone

#### Esempio Completo

```php
use Filament\Forms\Form;
use Filament\Forms\Components\Section;
use Modules\UI\Filament\Forms\Components\InlineDatePicker;

public function form(Form $form): Form
public function form(Form $form): Form
public function form(Form $form): Form
{
    return $form->schema([
        Section::make('Prenotazione Appuntamento')
            ->schema([
                InlineDatePicker::make('appointment_date')
                    ->label('Seleziona una data')
                    ->enabledDates(function () {
                        // Esempio: abilita solo i prossimi 30 giorni lavorativi
                        $dates = [];
                        $date = now();
                        $count = 0;

                        while ($count < 30) {
                            if (!$date->isWeekend()) {
                                $dates[] = $date->format('Y-m-d');
                                $count++;
                            }
                            $date->addDay();
                        }

                        return $dates;
                    })
                    ->calendarConfig([
                        'locale' => 'it',
                        'firstDayOfWeek' => 1,
                        'numberOfMonths' => 2,
                    ])
                    ->required()
                    ->columnSpanFull(),
            ])
    ]);
}
```

### Input
```blade
<x-ui::input
    name="email"
    type="email"
    label="Email"
    placeholder="Inserisci la tua email"
    :required="true"
    :disabled="false"
    :readonly="false"
    :autofocus="false"
    :autocomplete="true"
    :error="$errors->first('email')"
/>
```

### Select
```blade
<x-ui::select
    name="role"
    label="Ruolo"
    :options="[
        'admin' => 'Amministratore',
        'user' => 'Utente',
        'guest' => 'Ospite'
    ]"
    :required="true"
    :multiple="false"
    :searchable="true"
    :clearable="true"
    :error="$errors->first('role')"
/>
```

### Checkbox
```blade
<x-ui::checkbox
    name="terms"
    label="Accetto i termini e condizioni"
    :required="true"
    :checked="false"
    :disabled="false"
    :error="$errors->first('terms')"
/>
```

### Radio
```blade
<x-ui::radio
    name="gender"
    label="Genere"
    :options="[
        'male' => 'Maschio',
        'female' => 'Femmina',
        'other' => 'Altro'
    ]"
    :required="true"
    :error="$errors->first('gender')"
/>
```

### Textarea
```blade
<x-ui::textarea
    name="message"
    label="Messaggio"
    placeholder="Inserisci il tuo messaggio"
    :rows="4"
    :required="true"
    :disabled="false"
    :readonly="false"
    :error="$errors->first('message')"
/>
```

## Validazione

### Regole
- Required
- Min/Max length
- Pattern
- Custom rules

### Messaggi
- Personalizzazione messaggi errore
- Localizzazione
- Tooltip di aiuto

## Integrazione

### Livewire
```php
use Livewire\Component;

class UserForm extends Component
{
    public $name;
    public $email;

    protected $rules = [
        'name' => 'required|min:3',
        'email' => 'required|email',
    ];

    public function save()
    {
        $this->validate();
        // Salva i dati
    }
}
```

### JavaScript
```javascript
// Validazione lato client
const form = document.querySelector('form');
form.addEventListener('submit', (e) => {
    if (!form.checkValidity()) {
        e.preventDefault();
        // Mostra errori
    }
});
```

## Best Practices

### Utilizzo
- Validazione lato server e client
- Feedback immediato
- Accessibilità
- UX ottimizzata

### Performance
- Lazy loading
- Debounce input
- Cache validazione
- Ottimizzazione risorse

## Collegamenti
- [Componenti Base](domain-02.md)
- [Componenti Table](domain-12.md)
- [Componenti Chart](domain-03.md)
- [Componenti Layout](domain-09.md)
- [Documentazione Frontend](../Cms/project_docs/frontend-architecture.md)
## Collegamenti tra versioni di form-components.md
* [form-components.md](../../../UI/project_docs/form-components.md)
* [form-components.md](../../../UI/project_docs/roadmap/form-components.md)


---

## Fonte: `docs/form-filament-widgets.md`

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

La scelta di utilizzare i widget Filament per tutti i form di il progetto è basata su diversi fattori chiave:

### 1. Consistenza dell'Interfaccia Utente

Utilizzando lo stesso sistema di componenti per tutti i form, il progetto garantisce una consistenza visiva e funzionale in tutta l'applicazione. Questo migliora l'esperienza utente, riducendo la curva di apprendimento e creando un'interfaccia coerente e professionale.

### 2. Integrazione con l'Ecosistema Laravel

Filament è progettato specificamente per Laravel e si integra perfettamente con tutte le sue funzionalità, inclusi:
- Sistema di validazione
- Gestione delle autorizzazioni
- ORM Eloquent
- Sistema di localizzazione

### 3. Tipizzazione Forte e Robustezza

il progetto adotta un approccio fortemente tipizzato in tutto il codice. I widget Filament supportano nativamente la tipizzazione forte, migliorando la robustezza del codice e facilitando il refactoring.

### 4. Riduzione del Tempo di Sviluppo

L'utilizzo di componenti predefiniti e ben testati riduce significativamente il tempo necessario per sviluppare nuove funzionalità, permettendo al team di concentrarsi sulla logica di business piuttosto che sull'implementazione dell'interfaccia utente.

## Vantaggi nell'Ecosistema il progetto

Nel contesto specifico di il progetto, l'utilizzo dei widget Filament offre ulteriori vantaggi:

### 1. Modularità e Riutilizzo

il progetto è strutturato in moduli indipendenti. I widget Filament facilitano la creazione di componenti riutilizzabili che possono essere condivisi tra moduli diversi, riducendo la duplicazione del codice e migliorando la manutenibilità.

### 2. Gestione Avanzata dei Contenuti

Per un'applicazione come il progetto, che gestisce contenuti complessi come pagine, profili utente e dati medici, i widget Filament offrono funzionalità avanzate come:
- Editor WYSIWYG
- Upload di file e immagini
- Selezione di relazioni
- Form dinamici basati sulle condizioni

### 3. Accessibilità

il progetto deve essere accessibile a un'ampia gamma di utenti, inclusi quelli con disabilità. I widget Filament sono progettati con l'accessibilità in mente, rispettando gli standard WCAG.

### 4. Estensibilità

Il sistema è stato esteso con componenti personalizzati specifici per il progetto, come:
- `PageContent` per la gestione dei blocchi di contenuto delle pagine
- `LeftSidebarContent` per la gestione dei contenuti della sidebar
- Campi personalizzati per la gestione di dati medici specifici

## Esempi di Implementazione

In il progetto, i form Filament sono implementati attraverso la classe base `XotBaseResource` che tutti i Resource estendono. Ecco un esempio semplificato di come viene definito un form per la gestione delle pagine:

```php
public static function getFormSchema(): array
{
    return [
        Forms\Components\Grid::make()->columns(2)->schema([
            Forms\Components\TextInput::make('title')
                ->columnSpan(1)
                ->required()
                ->lazy()
                ->afterStateUpdated(static function ($set, $get, $state): void {
                    if ($get('slug')) {
                        return;
                    }
                    $set('slug', Str::slug($state));
                }),

            Forms\Components\TextInput::make('slug')
                ->required()
                ->columnSpan(1),
        ]),

        Forms\Components\Section::make('Contenuto della Pagina')->schema([
            PageContent::make('content_blocks')
                ->label('Blocchi Contenuto')
                ->required()
                ->columnSpanFull(),
        ]),
    ];
}
```

Questo approccio dichiarativo permette di definire form complessi in modo chiaro e manutenibile.

## Documentazione Dettagliata

Per una documentazione più approfondita sull'utilizzo dei widget Filament in il progetto, consulta:

- [Utilizzo dei Widget Filament per i Form](../laravel/Modules/Cms/docs/filament_forms.md) - Documentazione tecnica dettagliata
- [Creazione di Componenti Personalizzati](../laravel/Modules/Cms/docs/custom_filament_components.md) (da creare)
- [Best Practices per i Form in il progetto](../laravel/Modules/Cms/docs/form_best_practices.md) (da creare)

## Conclusione

L'utilizzo esclusivo dei widget Filament per i form in il progetto rappresenta una scelta strategica che ha portato a un'interfaccia utente coerente, robusta e facilmente manutenibile. Questa decisione architetturale supporta gli obiettivi del progetto in termini di qualità del codice, velocità di sviluppo e esperienza utente.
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

La scelta di utilizzare i widget Filament per tutti i form di il progetto è basata su diversi fattori chiave:

### 1. Consistenza dell'Interfaccia Utente

Utilizzando lo stesso sistema di componenti per tutti i form, il progetto garantisce una consistenza visiva e funzionale in tutta l'applicazione. Questo migliora l'esperienza utente, riducendo la curva di apprendimento e creando un'interfaccia coerente e professionale.

### 2. Integrazione con l'Ecosistema Laravel

Filament è progettato specificamente per Laravel e si integra perfettamente con tutte le sue funzionalità, inclusi:
- Sistema di validazione
- Gestione delle autorizzazioni
- ORM Eloquent
- Sistema di localizzazione

### 3. Tipizzazione Forte e Robustezza

il progetto adotta un approccio fortemente tipizzato in tutto il codice. I widget Filament supportano nativamente la tipizzazione forte, migliorando la robustezza del codice e facilitando il refactoring.

### 4. Riduzione del Tempo di Sviluppo

L'utilizzo di componenti predefiniti e ben testati riduce significativamente il tempo necessario per sviluppare nuove funzionalità, permettendo al team di concentrarsi sulla logica di business piuttosto che sull'implementazione dell'interfaccia utente.

## Vantaggi nell'Ecosistema il progetto

Nel contesto specifico di il progetto, l'utilizzo dei widget Filament offre ulteriori vantaggi:

### 1. Modularità e Riutilizzo

il progetto è strutturato in moduli indipendenti. I widget Filament facilitano la creazione di componenti riutilizzabili che possono essere condivisi tra moduli diversi, riducendo la duplicazione del codice e migliorando la manutenibilità.

### 2. Gestione Avanzata dei Contenuti

Per un'applicazione come il progetto, che gestisce contenuti complessi come pagine, profili utente e dati medici, i widget Filament offrono funzionalità avanzate come:
- Editor WYSIWYG
- Upload di file e immagini
- Selezione di relazioni
- Form dinamici basati sulle condizioni

### 3. Accessibilità

il progetto deve essere accessibile a un'ampia gamma di utenti, inclusi quelli con disabilità. I widget Filament sono progettati con l'accessibilità in mente, rispettando gli standard WCAG.

### 4. Estensibilità

Il sistema è stato esteso con componenti personalizzati specifici per il progetto, come:
- `PageContent` per la gestione dei blocchi di contenuto delle pagine
- `LeftSidebarContent` per la gestione dei contenuti della sidebar
- Campi personalizzati per la gestione di dati medici specifici

## Esempi di Implementazione

In il progetto, i form Filament sono implementati attraverso la classe base `XotBaseResource` che tutti i Resource estendono. Ecco un esempio semplificato di come viene definito un form per la gestione delle pagine:

```php
public static function getFormSchema(): array
{
    return [
        Forms\Components\Grid::make()->columns(2)->schema([
            Forms\Components\TextInput::make('title')
                ->columnSpan(1)
                ->required()
                ->lazy()
                ->afterStateUpdated(static function ($set, $get, $state): void {
                    if ($get('slug')) {
                        return;
                    }
                    $set('slug', Str::slug($state));
                }),

            Forms\Components\TextInput::make('slug')
                ->required()
                ->columnSpan(1),
        ]),

        Forms\Components\Section::make('Contenuto della Pagina')->schema([
            PageContent::make('content_blocks')
                ->label('Blocchi Contenuto')
                ->required()
                ->columnSpanFull(),
        ]),
    ];
}
```

Questo approccio dichiarativo permette di definire form complessi in modo chiaro e manutenibile.

## Documentazione Dettagliata

Per una documentazione più approfondita sull'utilizzo dei widget Filament in il progetto, consulta:

- [Utilizzo dei Widget Filament per i Form](../laravel/Modules/Cms/docs/filament_forms.md) - Documentazione tecnica dettagliata
- [Creazione di Componenti Personalizzati](../laravel/Modules/Cms/docs/custom_filament_components.md) (da creare)
- [Best Practices per i Form in il progetto](../laravel/Modules/Cms/docs/form_best_practices.md) (da creare)

## Conclusione

L'utilizzo esclusivo dei widget Filament per i form in il progetto rappresenta una scelta strategica che ha portato a un'interfaccia utente coerente, robusta e facilmente manutenibile. Questa decisione architetturale supporta gli obiettivi del progetto in termini di qualità del codice, velocità di sviluppo e esperienza utente.


---

## Fonte: `docs/frontend.md`

# Frontend e Sistema di Componenti

## Struttura della Homepage

La homepage del sito è costruita utilizzando un sistema di componenti modulare basato su blocchi. La configurazione della homepage si trova in:

```
config/local/<nome progetto>/database/content/pages/1.json
config/local/<nome progetto>/database/content/pages/1.json
config/local/<nome progetto>/database/content/pages/1.json
config/local/<nome progetto>/database/content/pages/1.json
config/local/<nome progetto>/database/content/pages/1.json
config/local/<nome progetto>/database/content/pages/1.json
```

### Componenti Disponibili

Il modulo UI fornisce i seguenti blocchi per la costruzione delle pagine:

1. **Hero**
   - Sezione principale con titolo, sottotitolo e immagine di sfondo
   - Supporto per CTA (Call to Action)

2. **Feature Sections**
   - Sezioni con icone e descrizioni
   - Ideale per presentare caratteristiche o servizi

3. **Stats**
   - Visualizzazione di statistiche e numeri
   - Supporto per icone e etichette

4. **Testimonials**
   - Testimonianze di utenti o professionisti
   - Supporto per immagini e citazioni

5. **Blog**
   - Lista di articoli del blog
   - Supporto per immagini e preview

6. **Newsletter**
   - Form di iscrizione alla newsletter
   - Personalizzabile con titolo e descrizione

7. **CTA (Call to Action)**
   - Sezioni di invito all'azione
   - Supporto per pulsanti e link

8. **Image Gallery**
   - Galleria di immagini
   - Supporto per lightbox e filtri

9. **Slider**
   - Carosello di contenuti
   - Supporto per immagini e testo

10. **Paragraph**
    - Blocchi di testo
    - Supporto per formattazione

### Come Funziona

1. **Configurazione JSON**
   - Ogni pagina è definita in un file JSON
   - I blocchi sono organizzati in `content_blocks`
   - Supporto multilingua con chiavi per ogni lingua

2. **Rendering**
   - Il tema One (`../Themes/One`) gestisce il rendering
   - Il tema One (`../Themes/One`) gestisce il rendering
   - Il tema One (`../Themes/One`) gestisce il rendering
   - Il tema One (`../Themes/One`) gestisce il rendering
   - Il tema One (`../Themes/One`) gestisce il rendering
   - Il tema One (`../Themes/One`) gestisce il rendering
   - I componenti sono caricati dinamicamente dal modulo UI
   - Il layout è gestito da `x-layouts.marketing`

3. **Personalizzazione**
   - Ogni blocco può essere personalizzato tramite il JSON
   - Supporto per stili e classi CSS
   - Possibilità di aggiungere nuovi blocchi

### Best Practices

1. **Struttura**
   - Mantenere una gerarchia logica dei blocchi
   - Usare titoli e sottotitoli appropriati
   - Includere CTA strategici

2. **Contenuti**
   - Mantenere i testi concisi e chiari
   - Usare immagini di alta qualità
   - Assicurare la coerenza del messaggio

3. **Performance**
   - Ottimizzare le immagini
   - Minimizzare il numero di blocchi
   - Usare lazy loading quando possibile

### Esempio di Configurazione

```json
{
    "content_blocks": {
        "it": [
            {
                "type": "hero",
                "data": {
                    "title": "Titolo",
                    "subtitle": "Sottotitolo",
                    "image": "/img/hero.jpg",
                    "cta_text": "Scopri di più",
                    "cta_link": "#about"
                }
            }
        ]
    }
}
```

## Manutenzione

### Aggiungere Nuovi Blocchi

1. Creare il componente in `laravel/Modules/UI/resources/views/components/blocks/`
2. Aggiungere la logica nel service provider del modulo UI
3. Aggiornare la documentazione

### Modificare Blocchi Esistenti

1. Modificare il componente nel modulo UI
2. Aggiornare la configurazione JSON
3. Testare la retrocompatibilità

### Debugging

1. Verificare i log di Laravel
2. Controllare la console del browser
3. Verificare la struttura JSON


---

## Fonte: `docs/full-calendar.md`

# FullCalendar (saade/filament-fullcalendar) – Integrazione PTVX

## Introduzione
FullCalendar è il plugin di riferimento per la gestione di calendari interattivi in Filament. Permette la visualizzazione, creazione, modifica e cancellazione di eventi tramite modali e azioni Filament, con supporto multilingua, tema scuro e ampia personalizzazione.

## Requisiti e Installazione
- Laravel >= 10
- Filament >= 3.x
- Composer

Installa il pacchetto:
```bash
composer require saade/filament-fullcalendar
```

Aggiungi il plugin al provider Filament:
```php
use Saade\FilamentFullCalendar\FilamentFullCalendarPlugin;

$panel->plugin(
    FilamentFullCalendarPlugin::make()
        ->schedulerLicenseKey()
        ->selectable()
        ->editable()
        ->timezone()
        ->locale()
        ->plugins()
        ->config()
);
```

## Creazione Widget
```bash
php artisan make:filament-widget CalendarWidget
```
Estendi la classe:
```php
use Saade\FilamentFullCalendar\Widgets\FullCalendarWidget;

class CalendarWidget extends FullCalendarWidget
{
    public function fetchEvents(array $fetchInfo): array
    {
        // Vedi esempi sotto
        return [];
    }
}
```
**Attenzione:** rimuovi la proprietà `protected static string $view` dal widget generato.

## Esempi Pratici
### 1. fetchEvents con array
```php
public function fetchEvents(array $fetchInfo): array
{
    return Event::query()
        ->where('starts_at', '>=', $fetchInfo['start'])
        ->where('ends_at', '<=', $fetchInfo['end'])
        ->get()
        ->map(fn (Event $event) => [
            'title' => $event->name,
            'start' => $event->starts_at,
            'end' => $event->ends_at,
        ])->all();
}
```
### 2. fetchEvents con EventData
```php
use Saade\FilamentFullCalendar\Data\EventData;
public function fetchEvents(array $fetchInfo): array
{
    return Event::query()
        ->where('starts_at', '>=', $fetchInfo['start'])
        ->where('ends_at', '<=', $fetchInfo['end'])
        ->get()
        ->map(fn (Event $event) => EventData::make()
            ->id($event->uuid)
            ->title($event->name)
            ->start($event->starts_at)
            ->end($event->ends_at)
        )->toArray();
}
```
### 3. Configurazione avanzata
```php
public function config(): array
{
    return [
        'firstDay' => 1,
        'headerToolbar' => [
            'left' => 'dayGridWeek,dayGridDay',
            'center' => 'title',
            'right' => 'prev,next today',
        ],
    ];
}
```
### 4. Azioni custom e form
```php
public Model|string|null $model = Event::class;
public function getFormSchema(): array
{
    return [
        Forms\Components\TextInput::make('name'),
        Forms\Components\Grid::make()->schema([
            Forms\Components\DateTimePicker::make('starts_at'),
            Forms\Components\DateTimePicker::make('ends_at'),
        ]),
    ];
}
```
### 5. Hooks JS (es. tooltip)
```php
public function eventDidMount(): string
{
    return <<<JS
        function({ event, el }){
            el.setAttribute("x-tooltip", "tooltip");
            el.setAttribute("x-data", "{ tooltip: '"+event.title+"' }");
        }
    JS;
}
```

## Best Practice
- Usare sempre tipi espliciti e PHPDoc
- Validare i dati in fetchEvents
- Gestire i permessi con le policy Filament
- Documentare ogni personalizzazione
- Aggiornare la doc UI e root ad ogni variazione

## Cosa NON fare (Anti-pattern)
- Non duplicare la logica di fetchEvents in più widget
- Non lasciare azioni senza validazione
- Non usare stringhe hardcoded per label/tooltip
- Non ignorare la gestione degli errori JS

## Template per nuova regola/integrazione
```md
### [Titolo Regola]
- **Ambito**: [UI/root]
- **Motivazione**: [perché è importante]
- **Regola**: [enunciato chiaro]
- **Esempio pratico**:
  ```php
  // Codice di esempio
  ```
- **Anti-pattern**:
  ```php
  // Codice da evitare
  ```
- **Collegamenti**: [link a doc correlate]
```

## Collegamenti e Risorse
- [Documentazione ufficiale](https://filamentphp.com/plugins/saade-fullcalendar)
- [GitHub](https://github.com/saade/filament-fullcalendar)
- [Esempio Laravel Daily](https://laraveldaily.com/post/filament-show-calendar-of-tasks-with-fullcalendar)
- [Modules/UI/docs/full-calendar.md](../Modules/UI/docs/full-calendar.md)
- [Regole .mdc](../.cursor/rules/cursor.mdc), [../.windsurf/rules/windsurf.mdc]

## Ultimo aggiornamento
2025-06-04


---

## Fonte: `docs/getting-started.md`

---
title: Getting Started
description: Getting started with Jigsaw's docs starter template is as easy as 1, 2, 3.
extends: _layouts.documentation
section: content
---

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
    'siteDescription' => 'Give your documentation a boost with Jigsaw.',
    'docsearchApiKey' => '',
    'docsearchIndexName' => '',
    'navigation' => require_once('navigation.php'),
];
```

> Tip: This configuration file is also where you’ll define any "collections" (for example, a collection of the contributors to your site, or a collection of blog posts). Check out the official [Jigsaw documentation](https://jigsaw.tighten.co/docs/collections/) to learn more.

---

### Adding Content {#getting-started-adding-content}

You can write your content using a [variety of file types](http://jigsaw.tighten.co/docs/content-other-file-types/). By default, this starter template expects your content to be located in the `source/docs` folder. If you change this, be sure to update the URL references in [navigation.php](/docs/navigation.php).

[Read more about navigation.](/docs/navigation)

The first section of each content page contains a YAML header that specifies how it should be rendered. The `title` attribute is used to dynamically generate HTML `title` and OpenGraph tags for each page. The `extends` attribute defines which parent Blade layout this content file will render with (e.g. `_layouts.documentation` will render with `source/_layouts/documentation.blade.php`), and the `section` attribute defines the Blade "section" that expects this content to be placed into it.

```yaml
---
title: Navigation
description: Building a navigation menu for your site
extends: _layouts.documentation
section: content
---
```

[Read more about Jigsaw layouts.](https://jigsaw.tighten.co/docs/content-blade/)

---

### Adding Assets {#getting-started-adding-assets}

Any assets that need to be compiled (such as JavaScript, Less, or Sass files) can be added to the `source/_assets/` directory, and Laravel Mix will process them when running `npm run dev` or `npm run prod`. The processed assets will be stored in `/source/assets/build/` (note there is no underscore on this second `assets` directory).

Then, when Jigsaw builds your site, the entire `/source/assets/` directory containing your built files (and any other directories containing static assets, such as images or fonts, that you choose to store there) will be copied to the destination build folders (`build_local`, on your local machine).

Files that don't require processing (such as images and fonts) can be added directly to `/source/assets/`.

[Read more about compiling assets in Jigsaw using Laravel Mix.](http://jigsaw.tighten.co/docs/compiling-assets/)

---

## Building Your Site {#getting-started-building-your-site}

Now that you’ve edited your configuration variables and know how to customize your styles and content, let’s build the site.

```bash

# build static files with Jigsaw
./vendor/bin/jigsaw build

# compile assets with Laravel Mix

# options: dev, prod
npm run dev
```

### Versione HEAD

## Collegamenti tra versioni di getting-started.md
* [getting-started.md](../../../Gdpr/project_docs/getting-started.md)
* [getting-started.md](../../../Xot/project_docs/getting-started.md)
* [getting-started.md](../../../UI/project_docs/getting-started.md)
* [getting-started.md](../../../Tenant/project_docs/it/getting-started.md)
* [getting-started.md](../../../Cms/project_docs/getting-started.md)
* [getting-started.md](../../../Gdpr/docs/getting-started.md)
* [getting-started.md](../../../Xot/docs/getting-started.md)
* [getting-started.md](../../../UI/docs/getting-started.md)
* [getting-started.md](../../../Tenant/docs/it/getting-started.md)
* [getting-started.md](../../../Cms/docs/getting-started.md)

### Versione Incoming

---
---
title: Getting Started
description: Getting started with Jigsaw's docs starter template is as easy as 1, 2, 3.
extends: _layouts.documentation
section: content
---

# Getting Started {#getting-started}

This is a starter template for creating a beautiful, customizable documentation site for your project with minimal effort. You’ll only have to change a few settings and you’re ready to go.

## Configuration {#getting-started-configuration}

As with all Jigsaw sites, configuration settings can be found in `config.php`; you can update the variables in that file with settings specific to your project. You can also add new configuration variables there to use across your site; take a look at the [Jigsaw documentation](http://jigsaw.tighten.co/project_docs/site-variables/) to learn more.

```php
// config.php
return [
    'baseUrl' => 'https://my-awesome-jigsaw-site.com/',
    'production' => false,
    'siteName' => 'My Site',
    'siteDescription' => 'Give your documentation a boost with Jigsaw.',
    'docsearchApiKey' => '',
    'docsearchIndexName' => '',
    'navigation' => require_once('navigation.php'),
];
```

> Tip: This configuration file is also where you’ll define any "collections" (for example, a collection of the contributors to your site, or a collection of blog posts). Check out the official [Jigsaw documentation](https://jigsaw.tighten.co/project_docs/collections/) to learn more.

---

### Adding Content {#getting-started-adding-content}

You can write your content using a [variety of file types](http://jigsaw.tighten.co/project_docs/content-other-file-types/). By default, this starter template expects your content to be located in the `source/docs` folder. If you change this, be sure to update the URL references in [navigation.php](/project_docs/navigation.php).

[Read more about navigation.](/project_docs/navigation)

The first section of each content page contains a YAML header that specifies how it should be rendered. The `title` attribute is used to dynamically generate HTML `title` and OpenGraph tags for each page. The `extends` attribute defines which parent Blade layout this content file will render with (e.g. `_layouts.documentation` will render with `source/_layouts/documentation.blade.php`), and the `section` attribute defines the Blade "section" that expects this content to be placed into it.

```yaml
---
title: Navigation
description: Building a navigation menu for your site
extends: _layouts.documentation
section: content
---
```

[Read more about Jigsaw layouts.](https://jigsaw.tighten.co/project_docs/content-blade/)
[Read more about Jigsaw layouts.](https://jigsaw.tighten.co/project_docs/content-blade/)
[Read more about Jigsaw layouts.](https://jigsaw.tighten.co/project_docs/content-blade/)

---

### Adding Assets {#getting-started-adding-assets}

Any assets that need to be compiled (such as JavaScript, Less, or Sass files) can be added to the `source/_assets/` directory, and Laravel Mix will process them when running `npm run dev` or `npm run prod`. The processed assets will be stored in `/source/assets/build/` (note there is no underscore on this second `assets` directory).

Then, when Jigsaw builds your site, the entire `/source/assets/` directory containing your built files (and any other directories containing static assets, such as images or fonts, that you choose to store there) will be copied to the destination build folders (`build_local`, on your local machine).

Files that don't require processing (such as images and fonts) can be added directly to `/source/assets/`.

[Read more about compiling assets in Jigsaw using Laravel Mix.](http://jigsaw.tighten.co/project_docs/compiling-assets/)
[Read more about compiling assets in Jigsaw using Laravel Mix.](http://jigsaw.tighten.co/project_docs/compiling-assets/)
[Read more about compiling assets in Jigsaw using Laravel Mix.](http://jigsaw.tighten.co/project_docs/compiling-assets/)

---

## Building Your Site {#getting-started-building-your-site}

Now that you’ve edited your configuration variables and know how to customize your styles and content, let’s build the site.

```bash
# build static files with Jigsaw
./vendor/bin/jigsaw build

# compile assets with Laravel Mix
# options: dev, prod
npm run dev
```
### Versione HEAD

## Collegamenti tra versioni di getting-started.md
* [getting-started.md](../../../Gdpr/project_docs/getting-started.md)
* [getting-started.md](../../../Xot/project_docs/getting-started.md)
* [getting-started.md](../../../UI/project_docs/getting-started.md)
* [getting-started.md](../../../Tenant/project_docs/it/getting-started.md)
* [getting-started.md](../../../Cms/project_docs/getting-started.md)

### Versione Incoming

---


---

## Fonte: `docs/git-conflicts-inventory.md`

# Inventario Conflitti Git - UI Module

## File con conflitti di merge non risolti

### File PHP
- `Config/config.php`
- `app/Filament/Forms/Components/RadioBadge.php`
- `app/Filament/Forms/Components/InlineDatePicker.php`
- `app/Filament/Forms/Components/RadioCollection.php`
- `app/Filament/Forms/Components/SelectState.php`
- `app/Filament/Forms/Components/RadioIcon.php`
- `app/Filament/Forms/Components/PasswordStrengthField.php`
- `app/Filament/Forms/Components/IconPicker.php`
- `app/Filament/Forms/Components/ParentSelect.php`
- `app/Filament/Forms/Components/Children.php`
- `app/Filament/Forms/Components/RadioImage.php`
- `app/Filament/Forms/Components/TreeField.php`
- `app/Filament/Blocks/VideoSpatie.php`
- `app/Filament/Blocks/Slider.php`

### File Markdown
- `docs/filament/no-label-rule.md`
- `docs/enum-transclass-implementation.md`
- `docs/never_use_label_rule.md`

**Totale file con conflitti: 17**

## Stato
- ❌ Conflitti da risolvere
- 📅 Data rilevamento: 2025-11-12
- 🔄 Priorità: ALTA - Componenti UI critici


---

## Fonte: `docs/git-conflicts-resolution-summary.md`

# Risoluzione Conflitti Git - Modulo UI

## Data Risoluzione
4 Agosto 2025 - 11:23:35

## File Risolti

### Documentazione
- `docs/README.md` - Documentazione principale modulo UI
- `docs/components.md` - Documentazione componenti UI

### Configurazione Componenti
- `app/View/Components/_components.json` - Configurazione componenti

## Modifiche Applicate

### Sistema Componenti UI
Il modulo UI ora include documentazione aggiornata per:
- **Componenti Blade**: Sistema completo di componenti riutilizzabili
- **Layout System**: Layout responsive e modulari
- **Design System**: Guidelines e standard di design
- **Component Library**: Libreria completa di componenti

### Architettura Componenti
La documentazione copre:
- Struttura gerarchica dei componenti
- Naming convention per componenti
- Props e slot management
- Composizione e riutilizzabilità

### Configurazione JSON
Il file `_components.json` definisce:
- Registrazione automatica componenti
- Metadata per ciascun componente
- Dipendenze e relazioni
- Configurazioni di rendering

## Conformità Standards

Tutti i file risolti rispettano:
- ✅ Documentazione completa componenti
- ✅ Naming convention corrette
- ✅ Struttura modulare
- ✅ Principi DRY e KISS

## Collegamenti

- [Documentazione Root UI](../../../docs/modules/ui.md)
- [Components Documentation](domain-05.md)
- [Design System Guidelines](../../../docs/design-system.md)

---
*Aggiornato automaticamente dopo risoluzione conflitti Git*
