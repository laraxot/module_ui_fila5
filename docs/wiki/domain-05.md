# domain-05

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/components-guide.md`

# Guida ai Componenti UI

## Layout

### Frontoffice
- Utilizzare `x-layouts.main` come layout principale
- Struttura standard:
  ```blade
  <x-layouts.main>
      <x-slot name="title">
          {{ __('Page Title') }}
      </x-slot>

      <div class="container mx-auto px-4">
          <!-- Contenuto della pagina -->
      </div>
  </x-layouts.main>
  ```

### Backoffice
- Utilizzare i layout Filament
- Non utilizzare i layout Filament nel frontoffice

## Componenti Filament

### Dropdown
Il componente dropdown di Filament offre una soluzione completa per i menu a tendina con le seguenti funzionalità:

```blade
<x-filament::dropdown>
    <x-slot name="trigger">
        <x-filament::button>
            {{ __('More actions') }}
        </x-filament::button>
    </x-slot>

    <x-filament::dropdown.list>
        <x-filament::dropdown.list.item>
            {{ __('View') }}
        </x-filament::dropdown.list.item>
    </x-filament::dropdown.list>
</x-filament::dropdown>
```

#### Caratteristiche Principali:
- **Trigger Personalizzabile**: Usa lo slot `trigger` per personalizzare il pulsante
- **Posizionamento**: Controlla il posizionamento con `placement` (top-start, top-end, bottom-start, bottom-end)
- **Larghezza**: Imposta la larghezza con `width` (xs, sm, md, lg, xl, 2xl, 3xl, 4xl, 5xl, 6xl, 7xl)
- **Altezza Massima**: Controlla l'altezza massima con `max-height`
- **Colori**: Supporto per colori (danger, info, primary, success, warning)
- **Icone**: Aggiungi icone con l'attributo `icon`
- **Badge**: Aggiungi badge con lo slot `badge`
- **Link**: Converti in link con `tag="a"` e `href`

### Avatar
Il componente avatar di Filament gestisce le immagini profilo con:

```blade
<x-filament::avatar
    src="{{ $user->profile_photo_url }}"
    alt="{{ $user->name }}"
    size="md"
/>
```

#### Caratteristiche:
- **Dimensioni**: sm, md, lg o classi personalizzate
- **Forma**: Controlla la forma con `:circular="true/false"`
- **Fallback**: Gestione automatica delle immagini mancanti

### Loading Indicator
Il componente loading indicator di Filament mostra lo stato di caricamento:

```blade
<x-filament::loading-indicator />
```

#### Caratteristiche:
- **Dimensioni**: sm, md, lg
- **Colori**: Personalizzabili
- **Animazione**: Smooth e responsive

## Best Practices

### Layout
- Mantenere la separazione tra frontoffice e backoffice
- Utilizzare i layout appropriati per ogni contesto
- Seguire la struttura standard dei layout
- Supportare il tema scuro

### Componenti
- Utilizzare i componenti Filament quando disponibili
- Personalizzare i componenti solo quando necessario
- Documentare i componenti personalizzati
- Testare in entrambi i temi

### Cosa NON fare
- ❌ Utilizzare layout Filament nel frontoffice
- ❌ Mischiare componenti tra frontoffice e backoffice
- ❌ Duplicare funzionalità già presenti in Filament
- ❌ Ignorare il supporto per il tema scuro

### Cosa fare
- ✅ Utilizzare `x-layouts.main` per il frontoffice
- ✅ Utilizzare i componenti Filament quando disponibili
- ✅ Seguire le convenzioni di naming
- ✅ Documentare i componenti personalizzati
- ✅ Testare in entrambi i temi

## Esempi di Implementazione

### Dropdown Utente
```blade
<x-filament::dropdown>
    <x-slot name="trigger">
        <button class="flex items-center">
            <x-filament::avatar
                src="{{ $user->profile_photo_url }}"
                alt="{{ $user->name }}"
                size="md"
            />
            <x-filament::icon
                name="heroicon-o-chevron-down"
                class="ml-1 h-4 w-4"
            />
        </button>
    </x-slot>

    <x-filament::dropdown.list>
        <x-filament::dropdown.list.item
            icon="heroicon-o-user"
            href="{{ route('profile.show') }}"
            tag="a"
        >
            {{ __('Profile') }}
        </x-filament::dropdown.list.item>

        <x-filament::dropdown.list.item
            icon="heroicon-o-cog-6-tooth"
            href="{{ route('settings') }}"
            tag="a"
        >
            {{ __('Settings') }}
        </x-filament::dropdown.list.item>

        <x-filament::dropdown.list.item
            icon="heroicon-o-arrow-right-on-rectangle"
            color="danger"
            wire:click="logout"
        >
            {{ __('Log Out') }}
        </x-filament::dropdown.list.item>
    </x-filament::dropdown.list>
</x-filament::dropdown>
```

### Loading State
```blade
<div>
    <x-filament::loading-indicator wire:loading />
    <div wire:loading.remove>
        {{ $content }}
    </div>
</div>
```

## Collegamenti Correlati
- [Documentazione Dropdown Filament](https://filamentphp.com/docs/3.x/support/blade-components/dropdown)
- [Documentazione Avatar Filament](https://filamentphp.com/docs/3.x/support/blade-components/avatar)
- [Documentazione Loading Indicator Filament](https://filamentphp.com/docs/3.x/support/blade-components/loading-indicator)

## Volt e Folio

### Componenti Volt
- Utilizzare la direttiva `@volt` per i componenti Volt
- Struttura standard:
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

### Pagine Folio
- Utilizzare Folio per le pagine del frontoffice
- Struttura standard:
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

### Gestione dello Stato
- Utilizzare `state()` per definire le proprietà
- Utilizzare `mount()` per l'inizializzazione
- Gestire gli errori con try/catch
- Implementare stati di loading

### Esempi

#### Componente Volt
```blade
@volt('auth.logout')
<?php
use function Livewire\Volt\{state, mount};

state([
    'isLoggingOut' => false,
    'success' => false,
    'error' => false,
]);

$logout = function () {
    try {
        $this->isLoggingOut = true;
        // Logica di logout
        $this->success = true;
    } catch (\Exception $e) {
        $this->error = true;
    }
    $this->isLoggingOut = false;
};
?>

<div>
    @if($success)
        <!-- Success state -->
    @elseif($error)
        <!-- Error state -->
    @else
        <!-- Default state -->
    @endif

    @if($isLoggingOut)
        <x-filament::loading-indicator />
    @endif
</div>
@endvolt
```

#### Pagina Folio
```blade
<?php
use function Laravel\Folio\{middleware, name};
use function Livewire\Volt\{state, mount};

middleware(['auth']);
name('auth.logout');

state([
    'isLoggingOut' => false,
    'success' => false,
    'error' => false,
]);

$logout = function () {
    try {
        $this->isLoggingOut = true;
        // Logica di logout
        $this->success = true;
    } catch (\Exception $e) {
        $this->error = true;
    }
    $this->isLoggingOut = false;
};
?>

<x-layouts.main>
    <x-slot name="title">
        {{ __('auth.logout.title') }}
    </x-slot>

    <div>
        @if($success)
            <!-- Success state -->
        @elseif($error)
            <!-- Error state -->
        @else
            <!-- Default state -->
        @endif

        @if($isLoggingOut)
            <x-filament::loading-indicator />
        @endif
    </div>
</x-layouts.main>
```

### Best Practices

#### Gestione dello Stato
- Mantenere gli stati semplici e chiari
- Documentare gli stati e le loro transizioni
- Gestire correttamente gli errori
- Implementare stati di loading

#### Componenti
- Utilizzare la direttiva `@volt` per i componenti Volt
- Seguire la struttura standard
- Mantenere la separazione tra logica e presentazione
- Testare i componenti in isolamento

#### Cosa NON fare
- ❌ Omettere la direttiva `@volt` nei componenti Volt
- ❌ Mischiare logica di business con la presentazione
- ❌ Duplicare stati tra componenti
- ❌ Ignorare la gestione degli errori

#### Cosa fare
- ✅ Utilizzare la direttiva `@volt` per i componenti Volt
- ✅ Seguire la struttura standard per i componenti
- ✅ Gestire correttamente gli stati e le azioni
- ✅ Implementare la gestione degli errori
- ✅ Testare i componenti

## Componenti di Autenticazione

### User Dropdown
- Utilizzare `x-blocks.navigation.user-dropdown` per utenti autenticati
- Struttura standard:
  ```blade
  <x-blocks.navigation.user-dropdown :user="auth()->user()">
      <x-slot name="trigger">
          <x-filament::avatar
              src="{{ $user->profile_photo_url }}"
              alt="{{ $user->name }}"
          />
      </x-slot>
  </x-blocks.navigation.user-dropdown>
  ```

### Login Buttons
- Utilizzare `x-blocks.navigation.login-buttons` per utenti non autenticati
- Struttura standard:
  ```blade
  <x-blocks.navigation.login-buttons>
      <x-ui.button
          href="{{ route('login') }}"
          color="primary"
      >
          {{ __('auth.login.link') }}
      </x-ui.button>

      <x-ui.button
          href="{{ route('register') }}"
          color="secondary"
      >
          {{ __('auth.register.link') }}
      </x-ui.button>
  </x-blocks.navigation.login-buttons>
  ```

### Gestione dello Stato
- Utilizzare `@auth` e `@else` per gestire gli stati
- Esempio:
  ```blade
  @auth
      <x-blocks.navigation.user-dropdown :user="auth()->user()" />
  @else
      <x-blocks.navigation.login-buttons />
  @endauth
  ```

### Traduzioni
- Utilizzare il namespace `auth.` per le traduzioni
- Struttura standard:
  ```php
  return [
      'login' => [
          'title' => 'Login',
          'email' => 'Email',
          'password' => 'Password',
          'remember_me' => 'Remember me',
          'forgot_password' => 'Forgot password?',
          'submit' => 'Login',
          'link' => 'Login',
      ],
      'register' => [
          'title' => 'Register',
          'email' => 'Email',
          'password' => 'Password',
          'confirm_password' => 'Confirm password',
          'submit' => 'Register',
          'link' => 'Register',
      ],
      'logout' => [
          'title' => 'Logout',
          'confirm_message' => 'Are you sure you want to log out?',
          'success_title' => 'Logged out successfully',
          'success_message' => 'You have been logged out.',
          'error_title' => 'Error',
          'error_message' => 'An error occurred while logging out.',
          'confirm_button' => 'Logout',
          'cancel_button' => 'Cancel',
          'back_to_home' => 'Back to home',
          'try_again' => 'Try again',
      ],
      'user_dropdown' => [
          'manage_account' => 'Manage Account',
          'profile' => 'Profile',
          'settings' => 'Settings',
          'logout' => 'Logout',
      ],
  ];
  ```

### Best Practices

#### Componenti
- Mantenere la separazione tra stati autenticati e non
- Utilizzare i componenti appropriati
- Gestire correttamente le traduzioni
- Supportare il tema scuro

#### Traduzioni
- Utilizzare chiavi semantiche
- Mantenere la coerenza nella struttura
- Documentare le traduzioni
- Testare in tutte le lingue

#### Cosa NON fare
- ❌ Mischiare stati autenticati e non
- ❌ Duplicare logica di autenticazione
- ❌ Ignorare le traduzioni
- ❌ Ignorare il supporto per il tema scuro

#### Cosa fare
- ✅ Utilizzare i componenti appropriati
- ✅ Seguire la struttura standard
- ✅ Gestire correttamente le traduzioni
- ✅ Testare in entrambi gli stati
# Guida ai Componenti UI

## Layout

### Frontoffice
- Utilizzare `x-layouts.main` come layout principale
- Struttura standard:
  ```blade
  <x-layouts.main>
      <x-slot name="title">
          {{ __('Page Title') }}
      </x-slot>

      <div class="container mx-auto px-4">
          <!-- Contenuto della pagina -->
      </div>
  </x-layouts.main>
  ```

### Backoffice
- Utilizzare i layout Filament
- Non utilizzare i layout Filament nel frontoffice

## Componenti Filament

### Dropdown
Il componente dropdown di Filament offre una soluzione completa per i menu a tendina con le seguenti funzionalità:

```blade
<x-filament::dropdown>
    <x-slot name="trigger">
        <x-filament::button>
            {{ __('More actions') }}
        </x-filament::button>
    </x-slot>

    <x-filament::dropdown.list>
        <x-filament::dropdown.list.item>
            {{ __('View') }}
        </x-filament::dropdown.list.item>
    </x-filament::dropdown.list>
</x-filament::dropdown>
```

#### Caratteristiche Principali:
- **Trigger Personalizzabile**: Usa lo slot `trigger` per personalizzare il pulsante
- **Posizionamento**: Controlla il posizionamento con `placement` (top-start, top-end, bottom-start, bottom-end)
- **Larghezza**: Imposta la larghezza con `width` (xs, sm, md, lg, xl, 2xl, 3xl, 4xl, 5xl, 6xl, 7xl)
- **Altezza Massima**: Controlla l'altezza massima con `max-height`
- **Colori**: Supporto per colori (danger, info, primary, success, warning)
- **Icone**: Aggiungi icone con l'attributo `icon`
- **Badge**: Aggiungi badge con lo slot `badge`
- **Link**: Converti in link con `tag="a"` e `href`

### Avatar
Il componente avatar di Filament gestisce le immagini profilo con:

```blade
<x-filament::avatar
    src="{{ $user->profile_photo_url }}"
    alt="{{ $user->name }}"
    size="md"
/>
```

#### Caratteristiche:
- **Dimensioni**: sm, md, lg o classi personalizzate
- **Forma**: Controlla la forma con `:circular="true/false"`
- **Fallback**: Gestione automatica delle immagini mancanti

### Loading Indicator
Il componente loading indicator di Filament mostra lo stato di caricamento:

```blade
<x-filament::loading-indicator />
```

#### Caratteristiche:
- **Dimensioni**: sm, md, lg
- **Colori**: Personalizzabili
- **Animazione**: Smooth e responsive

## Best Practices

### Layout
- Mantenere la separazione tra frontoffice e backoffice
- Utilizzare i layout appropriati per ogni contesto
- Seguire la struttura standard dei layout
- Supportare il tema scuro

### Componenti
- Utilizzare i componenti Filament quando disponibili
- Personalizzare i componenti solo quando necessario
- Documentare i componenti personalizzati
- Testare in entrambi i temi

### Cosa NON fare
- ❌ Utilizzare layout Filament nel frontoffice
- ❌ Mischiare componenti tra frontoffice e backoffice
- ❌ Duplicare funzionalità già presenti in Filament
- ❌ Ignorare il supporto per il tema scuro

### Cosa fare
- ✅ Utilizzare `x-layouts.main` per il frontoffice
- ✅ Utilizzare i componenti Filament quando disponibili
- ✅ Seguire le convenzioni di naming
- ✅ Documentare i componenti personalizzati
- ✅ Testare in entrambi i temi

## Esempi di Implementazione

### Dropdown Utente
```blade
<x-filament::dropdown>
    <x-slot name="trigger">
        <button class="flex items-center">
            <x-filament::avatar
                src="{{ $user->profile_photo_url }}"
                alt="{{ $user->name }}"
                size="md"
            />
            <x-filament::icon
                name="heroicon-o-chevron-down"
                class="ml-1 h-4 w-4"
            />
        </button>
    </x-slot>

    <x-filament::dropdown.list>
        <x-filament::dropdown.list.item
            icon="heroicon-o-user"
            href="{{ route('profile.show') }}"
            tag="a"
        >
            {{ __('Profile') }}
        </x-filament::dropdown.list.item>

        <x-filament::dropdown.list.item
            icon="heroicon-o-cog-6-tooth"
            href="{{ route('settings') }}"
            tag="a"
        >
            {{ __('Settings') }}
        </x-filament::dropdown.list.item>

        <x-filament::dropdown.list.item
            icon="heroicon-o-arrow-right-on-rectangle"
            color="danger"
            wire:click="logout"
        >
            {{ __('Log Out') }}
        </x-filament::dropdown.list.item>
    </x-filament::dropdown.list>
</x-filament::dropdown>
```

### Loading State
```blade
<div>
    <x-filament::loading-indicator wire:loading />
    <div wire:loading.remove>
        {{ $content }}
    </div>
</div>
```

## Collegamenti Correlati
- [Documentazione Dropdown Filament](https://filamentphp.com/docs/3.x/support/blade-components/dropdown)
- [Documentazione Avatar Filament](https://filamentphp.com/docs/3.x/support/blade-components/avatar)
- [Documentazione Loading Indicator Filament](https://filamentphp.com/docs/3.x/support/blade-components/loading-indicator)

## Volt e Folio

### Componenti Volt
- Utilizzare la direttiva `@volt` per i componenti Volt
- Struttura standard:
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

### Pagine Folio
- Utilizzare Folio per le pagine del frontoffice
- Struttura standard:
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

### Gestione dello Stato
- Utilizzare `state()` per definire le proprietà
- Utilizzare `mount()` per l'inizializzazione
- Gestire gli errori con try/catch
- Implementare stati di loading

### Esempi

#### Componente Volt
```blade
@volt('auth.logout')
<?php
use function Livewire\Volt\{state, mount};

state([
    'isLoggingOut' => false,
    'success' => false,
    'error' => false,
]);

$logout = function () {
    try {
        $this->isLoggingOut = true;
        // Logica di logout
        $this->success = true;
    } catch (\Exception $e) {
        $this->error = true;
    }
    $this->isLoggingOut = false;
};
?>

<div>
    @if($success)
        <!-- Success state -->
    @elseif($error)
        <!-- Error state -->
    @else
        <!-- Default state -->
    @endif

    @if($isLoggingOut)
        <x-filament::loading-indicator />
    @endif
</div>
@endvolt
```

#### Pagina Folio
```blade
<?php
use function Laravel\Folio\{middleware, name};
use function Livewire\Volt\{state, mount};

middleware(['auth']);
name('auth.logout');

state([
    'isLoggingOut' => false,
    'success' => false,
    'error' => false,
]);

$logout = function () {
    try {
        $this->isLoggingOut = true;
        // Logica di logout
        $this->success = true;
    } catch (\Exception $e) {
        $this->error = true;
    }
    $this->isLoggingOut = false;
};
?>

<x-layouts.main>
    <x-slot name="title">
        {{ __('auth.logout.title') }}
    </x-slot>

    <div>
        @if($success)
            <!-- Success state -->
        @elseif($error)
            <!-- Error state -->
        @else
            <!-- Default state -->
        @endif

        @if($isLoggingOut)
            <x-filament::loading-indicator />
        @endif
    </div>
</x-layouts.main>
```

### Best Practices

#### Gestione dello Stato
- Mantenere gli stati semplici e chiari
- Documentare gli stati e le loro transizioni
- Gestire correttamente gli errori
- Implementare stati di loading

#### Componenti
- Utilizzare la direttiva `@volt` per i componenti Volt
- Seguire la struttura standard
- Mantenere la separazione tra logica e presentazione
- Testare i componenti in isolamento

#### Cosa NON fare
- ❌ Omettere la direttiva `@volt` nei componenti Volt
- ❌ Mischiare logica di business con la presentazione
- ❌ Duplicare stati tra componenti
- ❌ Ignorare la gestione degli errori

#### Cosa fare
- ✅ Utilizzare la direttiva `@volt` per i componenti Volt
- ✅ Seguire la struttura standard per i componenti
- ✅ Gestire correttamente gli stati e le azioni
- ✅ Implementare la gestione degli errori
- ✅ Testare i componenti

## Componenti di Autenticazione

### User Dropdown
- Utilizzare `x-blocks.navigation.user-dropdown` per utenti autenticati
- Struttura standard:
  ```blade
  <x-blocks.navigation.user-dropdown :user="auth()->user()">
      <x-slot name="trigger">
          <x-filament::avatar
              src="{{ $user->profile_photo_url }}"
              alt="{{ $user->name }}"
          />
      </x-slot>
  </x-blocks.navigation.user-dropdown>
  ```

### Login Buttons
- Utilizzare `x-blocks.navigation.login-buttons` per utenti non autenticati
- Struttura standard:
  ```blade
  <x-blocks.navigation.login-buttons>
      <x-ui.button
          href="{{ route('login') }}"
          color="primary"
      >
          {{ __('auth.login.link') }}
      </x-ui.button>

      <x-ui.button
          href="{{ route('register') }}"
          color="secondary"
      >
          {{ __('auth.register.link') }}
      </x-ui.button>
  </x-blocks.navigation.login-buttons>
  ```

### Gestione dello Stato
- Utilizzare `@auth` e `@else` per gestire gli stati
- Esempio:
  ```blade
  @auth
      <x-blocks.navigation.user-dropdown :user="auth()->user()" />
  @else
      <x-blocks.navigation.login-buttons />
  @endauth
  ```

### Traduzioni
- Utilizzare il namespace `auth.` per le traduzioni
- Struttura standard:
  ```php
  return [
      'login' => [
          'title' => 'Login',
          'email' => 'Email',
          'password' => 'Password',
          'remember_me' => 'Remember me',
          'forgot_password' => 'Forgot password?',
          'submit' => 'Login',
          'link' => 'Login',
      ],
      'register' => [
          'title' => 'Register',
          'email' => 'Email',
          'password' => 'Password',
          'confirm_password' => 'Confirm password',
          'submit' => 'Register',
          'link' => 'Register',
      ],
      'logout' => [
          'title' => 'Logout',
          'confirm_message' => 'Are you sure you want to log out?',
          'success_title' => 'Logged out successfully',
          'success_message' => 'You have been logged out.',
          'error_title' => 'Error',
          'error_message' => 'An error occurred while logging out.',
          'confirm_button' => 'Logout',
          'cancel_button' => 'Cancel',
          'back_to_home' => 'Back to home',
          'try_again' => 'Try again',
      ],
      'user_dropdown' => [
          'manage_account' => 'Manage Account',
          'profile' => 'Profile',
          'settings' => 'Settings',
          'logout' => 'Logout',
      ],
  ];
  ```

### Best Practices

#### Componenti
- Mantenere la separazione tra stati autenticati e non
- Utilizzare i componenti appropriati
- Gestire correttamente le traduzioni
- Supportare il tema scuro

#### Traduzioni
- Utilizzare chiavi semantiche
- Mantenere la coerenza nella struttura
- Documentare le traduzioni
- Testare in tutte le lingue

#### Cosa NON fare
- ❌ Mischiare stati autenticati e non
- ❌ Duplicare logica di autenticazione
- ❌ Ignorare le traduzioni
- ❌ Ignorare il supporto per il tema scuro

#### Cosa fare
- ✅ Utilizzare i componenti appropriati
- ✅ Seguire la struttura standard
- ✅ Gestire correttamente le traduzioni
- ✅ Testare in entrambi gli stati


---

## Fonte: `docs/components.md`

# Componenti UI

## Componenti Form Avanzati

### InlineDatePicker

Componente Filament Form per la selezione di date con calendario inline sempre visibile e controllo granulare delle date selezionabili.

#### Utilizzo Base
```php
use Modules\UI\Filament\Forms\Components\InlineDatePicker;

InlineDatePicker::make('appointment_date')
    ->enabledDates(['2025-06-05', '2025-06-21'])
    ->highlightColor('bg-indigo-600 text-white')
    ->compactMode()
    ->required();
```

#### Caratteristiche
- **Design Inline**: Calendario sempre visibile senza popup
- **Date Selettive**: Solo date specifiche sono cliccabili e evidenziate
- **Tema Coerente**: Basato sul design One theme con Tailwind CSS
- **Alpine.js**: Interattività fluida senza page reload
- **Accessibilità**: Supporto completo keyboard navigation e screen reader

#### Metodi Principali
```php
// Date abilitate (array o Closure dinamica)
->enabledDates(['2025-06-05', '2025-06-21'])
->enabledDates(fn () => $this->getAvailableDates())

// Personalizzazione colori
->highlightColor('bg-green-600 text-white')

// Layout compatto
->compactMode()

// Controlli navigazione
->showNavigation(false)
```

#### Integrazione con Wizard
```php
InlineDatePicker::make('date')
    ->enabledDates(fn () => $this->getDoctorAvailableDates())
    ->live()
    ->afterStateUpdated(fn ($state) => $this->loadTimeSlots($state))
```

[**📖 Documentazione Completa**](domain-04.md)

### StudioCardSelector

Componente Filament Form per la selezione di studi medici attraverso interfaccia card visuale.

#### Utilizzo Base
```php
use Modules\UI\Forms\Components\StudioCardSelector;

StudioCardSelector::make('selected_studio')
    ->studios(fn (Get $get) => $this->getStudiosForLocation($get))
    ->required();
```

#### Caratteristiche
- **Layout Responsive**: Card stack verticali su mobile, orizzontali su desktop
- **Accessibilità**: Supporto completo keyboard navigation e screen reader
- **Personalizzazione**: Varianti compact/default/detailed
- **Interattività**: Selezione radio con feedback visivo
- **Alpine.js**: Interazioni fluide senza page reload

#### Varianti Layout
```php
// Layout compatto
StudioCardSelector::make('studio')->compact();

// Layout dettagliato con info extra
StudioCardSelector::make('studio')
    ->detailed()
    ->showDistance()
    ->showSpecializations()
    ->showPhone();
```

#### Features Opzionali
- `showDistance()`: Badge distanza con icona mappa
- `showSpecializations()`: Tag specializzazioni mediche
- `showPhone()`: Numero telefono con icona

[**📖 Documentazione Completa**](domain-11.md)

## Componenti Form Filament

### RadioCollection

Componente per la selezione mutuamente esclusiva con interfaccia card personalizzabile.

#### Utilizzo Base
```php
use Modules\UI\Filament\Forms\Components\RadioCollection;

RadioCollection::make('selection')
    ->options(collect([
        (object)['id' => 1, 'name' => 'Opzione 1', 'description' => 'Descrizione 1'],
        (object)['id' => 2, 'name' => 'Opzione 2', 'description' => 'Descrizione 2'],
    ]))
    ->valueKey('id')
    ->itemView('custom.item-template')
    ->required();
```

#### Caratteristiche Avanzate
- **Type Safety**: Comparazione type-safe tra valori per evitare problemi di type coercion
- **Accessibilità**: Supporto completo per screen reader e navigazione keyboard
- **Reattività**: Alpine.js + Livewire per feedback immediato
- **Personalizzazione**: Template item completamente personalizzabile

#### Features Filosofiche
- **Fisica Quantistica**: Ogni opzione esiste in superposizione fino alla selezione
- **Fenomenologia**: Interfaccia progettata per minimizzare interruzioni cognitive
- **Gestalt**: Rispetta principi di prossimità, somiglianza e chiusura
- **Zen**: Design minimalista che riduce all'essenziale

[**📖 Documentazione Filosofica Completa**](domain-04.md)

### LocationSelector

Componente per la selezione gerarchica di dati geografici (Regione → Provincia → CAP).

#### Utilizzo
```php
use Modules\UI\Filament\Forms\Components\LocationSelector;

LocationSelector::make()
    ->regionField('region')
    ->provinceField('province')
    ->capField('cap')
    ->required()
    ->searchable()
```

#### Caratteristiche
- Selezione gerarchica con dipendenze automatiche
- Integrazione con modulo Geo
- Live updates tra i campi
- Validazione cascata
- Gestione errori con logging

## Componenti Blade UI

### StudioSelector

Componente semplificato per la selezione di uno studio odontoiatrico tramite pulsanti radio-style.

#### Utilizzo
```blade
<x-ui::ui.studio-selector
    :studios="$studios"
    :selected-studio="$selectedStudioId"
    target-field="selected_studio"
/>
```

#### Caratteristiche
- Pulsanti radio-style per selezione singola
- Visual feedback per stato selezionato
- Informazioni compatte (nome, indirizzo, contatti)
- Empty states integrati
- Integrazione Livewire automatica
- Layout responsive

### StudioCard (Completa)

Componente avanzato per la visualizzazione dettagliata di uno studio (per liste, dashboard, dettagli).

#### Utilizzo
```blade
<x-ui::ui.studio-card
    :studio="$studio"
    :show-distance="true"
    :show-rating="true"
    :show-services="true"
    :actions="['book', 'details', 'contact']"
/>
```

#### Caratteristiche
- Layout responsive completo
- Rating con stelle
- Informazioni di contatto estese
- Servizi offerti
- Azioni personalizzabili
- Orari di apertura

## Componenti SVG

### Bandiere (Flags)

I componenti SVG per le bandiere sono registrati automaticamente e possono essere utilizzati con il prefisso `ui-flags`.

#### Utilizzo
```blade
{{-- Bandiera italiana --}}
<x-ui-flags.it class="w-6 h-4" />

{{-- Bandiera inglese --}}
<x-ui-flags.gb class="w-6 h-4" />
```

#### Caratteristiche
- Registrazione automatica dei componenti
- Supporto per tutte le bandiere del mondo
- Dimensioni ottimizzate
- Colori ufficiali
- ViewBox corretto per il mantenimento delle proporzioni

#### Best Practices
1. **Dimensioni**
   - Utilizzare classi Tailwind per le dimensioni
   - Mantenere le proporzioni originali (3:2)
   - Esempio: `class="w-6 h-4"`

2. **Accessibilità**
   - Aggiungere attributi `aria-label` quando necessario
   - Fornire testo alternativo per screen reader
   - Esempio:
     ```blade
     <x-ui-flags.it class="w-6 h-4" aria-label="Bandiera italiana" />
     ```

3. **Performance**
   - Gli SVG sono ottimizzati
   - Non richiedono richieste HTTP aggiuntive
   - Caching automatico

4. **Personalizzazione**
   - Possibilità di modificare i colori via CSS
   - Supporto per classi Tailwind
   - Esempio:
     ```blade
     <x-ui-flags.it class="w-6 h-4 text-primary-600" />
     ```

## Collegamenti Correlati
- [Documentazione SVG](./SVG.md)
- [Best Practices UI](./UI_BEST_PRACTICES.md)
- [Guida Componenti](./COMPONENTS_GUIDE.md)

# Componenti UI - Documentazione Generale

Questo documento descrive i componenti UI disponibili nel modulo UI e le loro funzionalità principali.

## Componenti Form

### RadioCollection - Selettori Radio Personalizzabili

Il componente `RadioCollection` offre un'alternativa avanzata ai radio button standard di Filament, permettendo visualizzazioni ricche e personalizzabili per ogni opzione.

#### Caratteristiche Principali
- **Template Personalizzabili**: Ogni opzione può avere un template visivo personalizzato
- **Accessibilità Completa**: Supporto completo per screen reader e navigazione da tastiera
- **Alpine.js Integration**: Feedback visivo immediato con Alpine.js
- **Performance Ottimizzate**: Rendering efficiente anche con molte opzioni
- **Type Safety**: Comparazione type-safe per evitare problemi di type coercion

#### Utilizzo Base
```php
use Modules\UI\Filament\Forms\Components\RadioCollection;

RadioCollection::make('selection')
    ->options(collect([
        (object)['id' => 1, 'name' => 'Opzione 1', 'description' => 'Descrizione 1'],
        (object)['id' => 2, 'name' => 'Opzione 2', 'description' => 'Descrizione 2'],
    ]))
    ->valueKey('id')
    ->itemView('custom.item-template')
    ->required();
```

#### Personalizzazione Template
```php
// Template item personalizzato: resources/views/custom/item-template.blade.php
<div class="space-y-1">
    <h4 class="font-medium text-gray-900 dark:text-gray-100">
        {{ $item->name }}
    </h4>
    <p class="text-sm text-gray-500 dark:text-gray-400">
        {{ $item->description }}
    </p>
</div>
```

#### API Methods
- `options(Collection $options)` - Imposta la collezione di opzioni
- `valueKey(string $key)` - Imposta la chiave da usare come valore (default: 'id')
- `itemView(string $view)` - Imposta il template personalizzato per ogni item

#### Features Filosofiche
- **Fisica Quantistica**: Ogni opzione esiste in superposizione fino alla selezione
- **Fenomenologia**: Interfaccia progettata per minimizzare interruzioni cognitive
- **Gestalt**: Rispetta principi di prossimità, somiglianza e chiusura
- **Zen**: Design minimalista che riduce all'essenziale

[**📖 Documentazione Filosofica Completa**](domain-04.md)

## Componenti Form Filament

### RadioCollection

Componente per la selezione mutuamente esclusiva con interfaccia card personalizzabile.

#### Utilizzo Base
```php
use Modules\UI\Filament\Forms\Components\RadioCollection;

RadioCollection::make('selection')
    ->options(collect([
        (object)['id' => 1, 'name' => 'Opzione 1', 'description' => 'Descrizione 1'],
        (object)['id' => 2, 'name' => 'Opzione 2', 'description' => 'Descrizione 2'],
    ]))
    ->valueKey('id')
    ->itemView('custom.item-template')
    ->required();
```

#### Caratteristiche Avanzate
- **Type Safety**: Comparazione type-safe tra valori per evitare problemi di type coercion
- **Accessibilità**: Supporto completo per screen reader e navigazione keyboard
- **Reattività**: Alpine.js + Livewire per feedback immediato
- **Personalizzazione**: Template item completamente personalizzabile

#### Features Filosofiche
- **Fisica Quantistica**: Ogni opzione esiste in superposizione fino alla selezione
- **Fenomenologia**: Interfaccia progettata per minimizzare interruzioni cognitive
- **Gestalt**: Rispetta principi di prossimità, somiglianza e chiusura
- **Zen**: Design minimalista che riduce all'essenziale

[**📖 Documentazione Filosofica Completa**](domain-04.md)

### LocationSelector

Il componente `LocationSelector` facilita la selezione di posizioni geografiche con supporto per autocompletamento e validazione.

#### Caratteristiche
- Autocompletamento integrato
- Validazione coordinate
- Supporto mappe integrate
- Geocoding automatico

#### Esempi di Utilizzo
```php
LocationSelector::make('address')
    ->enableMap()
    ->required();
```

## Best Practice

1. **Riutilizzabilità**: Progettare componenti modulari e riutilizzabili
2. **Accessibilità**: Seguire sempre le linee guida WCAG 2.1
3. **Performance**: Ottimizzare il rendering e la reattività
4. **Documentazione**: Mantenere documentazione aggiornata con esempi

## Struttura File

```
Modules/UI/resources/views/components/ui/
├── buttons/
├── cards/
├── forms/
└── layout/
```

Tutti i componenti UI condivisi devono essere posizionati in `Modules/UI/resources/views/components/ui/` seguendo la struttura modulare.

## Collegamenti

- [RadioCollection Debugging](domain-04.md)
- [RadioCollection Examples](domain-04.md)
- [UI Components Architecture](../README.md)

*Documentazione aggiornata: Dicembre 2024*


---

## Fonte: `docs/conflict-resolution-iconstatecolumn.md`

# Risoluzione Conflitto IconStateColumn.php

## Problema Identificato

Il file `Modules/UI/app/Filament/Tables/Columns/IconStateColumn.php` presenta conflitti Git relativi a:

1. **Linea 29-37**: Gestione tipi nullable vs non-nullable nei metodi icon(), color(), tooltip()
2. **Linea 65**: Secondo conflitto nel metodo setUp()

## Analisi del Conflitto

### Conflitto 1 (Linea 29-37) - Gestione Tipi Nullable

```php
        $this->icon(fn($state): ?string => $state?->icon());
        $this->color(fn($state): ?string => $state?->color());
        $this->tooltip(fn($state): ?string => $state?->label());
```

**Problema**: Differenza nella gestione dei tipi nullable e nell'uso dell'operatore nullsafe `?->`

## Soluzione Implementata ✅

### Criteri di Risoluzione

1. **Robustezza**: Preferire gestione nullable per evitare errori runtime
2. **Type Safety**: Utilizzare operatore nullsafe per sicurezza
3. **Defensive Programming**: Gestire casi edge dove state potrebbe essere null
4. **Consistenza**: Mantenere coerenza con pattern del modulo UI
5. **PHPStan Compliance**: Mantenere tipi corretti per analisi statica

### Risoluzione Applicata

#### ✅ DECISIONE FINALE: Versione HEAD (Gestione nullable con operatore nullsafe)

**Motivazione**:
- La versione HEAD usa l'operatore nullsafe `?->` che previene errori quando state è null
- I tipi di ritorno nullable `?string` sono più sicuri e realistici
- Gestisce meglio i casi edge dove lo stato potrebbe non essere definito
- È più robusta e meno soggetta a errori runtime
- Mantiene compatibilità con diversi scenari d'uso

#### Strategia di Risoluzione per tutti i conflitti:
1. **Conflitto tipi nullable**: Mantenere versione HEAD con `?string` e `?->`
2. **Conflitto operatore nullsafe**: Mantenere `?->` per sicurezza
3. **Conflitto gestione state**: Mantenere approccio difensivo HEAD

## Giustificazione Tecnica

### Perché la versione HEAD?

1. **Null Safety**: L'operatore `?->` previene errori quando state è null
2. **Type Correctness**: `?string` riflette la realtà che questi metodi possono restituire null
3. **Defensive Programming**: Gestisce meglio scenari imprevisti
4. **Runtime Safety**: Evita fatal errors in produzione
5. **Maintainability**: Codice più robusto e manutenibile
6. **User Experience**: Evita crash dell'interfaccia utente

### Impatto

- ✅ Migliora robustezza del componente
- ✅ Previene errori runtime
- ✅ Migliora sicurezza del tipo
- ✅ Mantiene compatibilità
- ✅ Migliora user experience

## Collegamenti

- [selectstatecolumn.md](domain-11.md)
- [table-components.md](domain-12.md)
- [Modules/UI/docs/](../docs/)

*Ultimo aggiornamento: 29 luglio 2025*
# Risoluzione Conflitto IconStateColumn.php

## Problema Identificato

Il file `Modules/UI/app/Filament/Tables/Columns/IconStateColumn.php` presenta conflitti Git relativi a:

1. **Linea 29-37**: Gestione tipi nullable vs non-nullable nei metodi icon(), color(), tooltip()
2. **Linea 65**: Secondo conflitto nel metodo setUp()

## Analisi del Conflitto

### Conflitto 1 (Linea 29-37) - Gestione Tipi Nullable

```php
        $this->icon(fn($state): ?string => $state?->icon());
        $this->color(fn($state): ?string => $state?->color());
        $this->tooltip(fn($state): ?string => $state?->label());
```

**Problema**: Differenza nella gestione dei tipi nullable e nell'uso dell'operatore nullsafe `?->`

## Soluzione Implementata ✅

### Criteri di Risoluzione

1. **Robustezza**: Preferire gestione nullable per evitare errori runtime
2. **Type Safety**: Utilizzare operatore nullsafe per sicurezza
3. **Defensive Programming**: Gestire casi edge dove state potrebbe essere null
4. **Consistenza**: Mantenere coerenza con pattern del modulo UI
5. **PHPStan Compliance**: Mantenere tipi corretti per analisi statica

### Risoluzione Applicata

#### ✅ DECISIONE FINALE: Versione HEAD (Gestione nullable con operatore nullsafe)

**Motivazione**:
- La versione HEAD usa l'operatore nullsafe `?->` che previene errori quando state è null
- I tipi di ritorno nullable `?string` sono più sicuri e realistici
- Gestisce meglio i casi edge dove lo stato potrebbe non essere definito
- È più robusta e meno soggetta a errori runtime
- Mantiene compatibilità con diversi scenari d'uso

#### Strategia di Risoluzione per tutti i conflitti:
1. **Conflitto tipi nullable**: Mantenere versione HEAD con `?string` e `?->`
2. **Conflitto operatore nullsafe**: Mantenere `?->` per sicurezza
3. **Conflitto gestione state**: Mantenere approccio difensivo HEAD

## Giustificazione Tecnica

### Perché la versione HEAD?

1. **Null Safety**: L'operatore `?->` previene errori quando state è null
2. **Type Correctness**: `?string` riflette la realtà che questi metodi possono restituire null
3. **Defensive Programming**: Gestisce meglio scenari imprevisti
4. **Runtime Safety**: Evita fatal errors in produzione
5. **Maintainability**: Codice più robusto e manutenibile
6. **User Experience**: Evita crash dell'interfaccia utente

### Impatto

- ✅ Migliora robustezza del componente
- ✅ Previene errori runtime
- ✅ Migliora sicurezza del tipo
- ✅ Mantiene compatibilità
- ✅ Migliora user experience

## Collegamenti

- [selectstatecolumn.md](domain-11.md)
- [table-components.md](domain-12.md)
- [Modules/UI/project_docs/](../project_docs/)
- [Modules/UI/project_docs/](../project_docs/)
- [Modules/UI/project_docs/](../project_docs/)

*Ultimo aggiornamento: 29 luglio 2025*


---

## Fonte: `docs/conflict-resolution-locationselector.md`

# Risoluzione Conflitto LocationSelector.php

## Problema Identificato

Il file `Modules/UI/app/Filament/Forms/Components/LocationSelector.php` presenta conflitti Git relativi a:

1. **Linea 278**: Metodo getCapOptions con logica di gestione errori
2. **Linea 312**: Metodo validate con logica di validazione
3. **Linea 322**: Continuazione metodo validate
4. **Linea 342**: Metodo getGeographicData con gestione dati geografici
5. **Linea 355**: Continuazione metodo getGeographicData
6. **Linea 364**: Continuazione metodo getGeographicData
7. **Linea 388**: Continuazione metodo getGeographicData

## Analisi del Conflitto

### Conflitto 1 (Linea 278) - Metodo getCapOptions

Il conflitto riguarda la gestione degli errori e la logica di query per i codici CAP.

### Conflitto 2 (Linea 312-322) - Metodo validate

Il conflitto riguarda la logica di validazione dei dati geografici inseriti.

### Conflitto 3 (Linea 342-388) - Metodo getGeographicData

Il conflitto riguarda la logica di recupero e gestione dei dati geografici.

## Soluzione Implementata ✅

### Criteri di Risoluzione

1. **Robustezza**: Preferire logica con gestione errori completa
2. **Performance**: Mantenere query ottimizzate
3. **Logging**: Preservare logging per debugging
4. **Consistenza**: Mantenere coerenza con pattern del modulo UI
5. **PHPStan Compliance**: Mantenere annotazioni per analisi statica

### Risoluzione Applicata

#### ✅ DECISIONE FINALE: Versione HEAD (Logica robusta con gestione errori)

**Motivazione**:
- La versione HEAD include gestione errori più robusta
- Ha logging dettagliato per debugging
- Mantiene annotazioni PHPStan per type safety
- È coerente con i pattern di error handling del modulo UI
- Include validazioni più complete per i dati geografici

#### Strategia di Risoluzione per tutti i conflitti:
1. **Conflitto getCapOptions**: Mantenere versione HEAD con try-catch e logging
2. **Conflitto validate**: Mantenere versione HEAD con validazioni complete
3. **Conflitto getGeographicData**: Mantenere versione HEAD con gestione errori
4. **Annotazioni PHPStan**: Mantenere per compliance statica

## Giustificazione Tecnica

### Perché la versione HEAD?

1. **Error Handling**: Gestione errori più robusta e completa
2. **Debugging**: Logging dettagliato per troubleshooting
3. **Data Validation**: Validazioni più complete per dati geografici
4. **PHPStan Compliance**: Mantiene annotazioni necessarie
5. **Maintainability**: Codice più robusto e manutenibile
6. **User Experience**: Gestione errori migliore per l'utente finale

### Impatto

- ✅ Migliora robustezza del componente
- ✅ Mantiene performance ottimali
- ✅ Migliora debugging e troubleshooting
- ✅ Mantiene compliance PHPStan
- ✅ Migliora user experience

## Collegamenti

- [filament-components-location-studio.md](domain-06.md)
- [components.md](domain-05.md)
- [Modules/UI/docs/](../docs/)

*Ultimo aggiornamento: 29 luglio 2025*
# Risoluzione Conflitto LocationSelector.php

## Problema Identificato

Il file `Modules/UI/app/Filament/Forms/Components/LocationSelector.php` presenta conflitti Git relativi a:

1. **Linea 278**: Metodo getCapOptions con logica di gestione errori
2. **Linea 312**: Metodo validate con logica di validazione
3. **Linea 322**: Continuazione metodo validate
4. **Linea 342**: Metodo getGeographicData con gestione dati geografici
5. **Linea 355**: Continuazione metodo getGeographicData
6. **Linea 364**: Continuazione metodo getGeographicData
7. **Linea 388**: Continuazione metodo getGeographicData

## Analisi del Conflitto

### Conflitto 1 (Linea 278) - Metodo getCapOptions

Il conflitto riguarda la gestione degli errori e la logica di query per i codici CAP.

### Conflitto 2 (Linea 312-322) - Metodo validate

Il conflitto riguarda la logica di validazione dei dati geografici inseriti.

### Conflitto 3 (Linea 342-388) - Metodo getGeographicData

Il conflitto riguarda la logica di recupero e gestione dei dati geografici.

## Soluzione Implementata ✅

### Criteri di Risoluzione

1. **Robustezza**: Preferire logica con gestione errori completa
2. **Performance**: Mantenere query ottimizzate
3. **Logging**: Preservare logging per debugging
4. **Consistenza**: Mantenere coerenza con pattern del modulo UI
5. **PHPStan Compliance**: Mantenere annotazioni per analisi statica

### Risoluzione Applicata

#### ✅ DECISIONE FINALE: Versione HEAD (Logica robusta con gestione errori)

**Motivazione**:
- La versione HEAD include gestione errori più robusta
- Ha logging dettagliato per debugging
- Mantiene annotazioni PHPStan per type safety
- È coerente con i pattern di error handling del modulo UI
- Include validazioni più complete per i dati geografici

#### Strategia di Risoluzione per tutti i conflitti:
1. **Conflitto getCapOptions**: Mantenere versione HEAD con try-catch e logging
2. **Conflitto validate**: Mantenere versione HEAD con validazioni complete
3. **Conflitto getGeographicData**: Mantenere versione HEAD con gestione errori
4. **Annotazioni PHPStan**: Mantenere per compliance statica

## Giustificazione Tecnica

### Perché la versione HEAD?

1. **Error Handling**: Gestione errori più robusta e completa
2. **Debugging**: Logging dettagliato per troubleshooting
3. **Data Validation**: Validazioni più complete per dati geografici
4. **PHPStan Compliance**: Mantiene annotazioni necessarie
5. **Maintainability**: Codice più robusto e manutenibile
6. **User Experience**: Gestione errori migliore per l'utente finale

### Impatto

- ✅ Migliora robustezza del componente
- ✅ Mantiene performance ottimali
- ✅ Migliora debugging e troubleshooting
- ✅ Mantiene compliance PHPStan
- ✅ Migliora user experience

## Collegamenti

- [filament-components-location-studio.md](domain-06.md)
- [components.md](domain-05.md)
- [Modules/UI/project_docs/](../project_docs/)
- [Modules/UI/project_docs/](../project_docs/)
- [Modules/UI/project_docs/](../project_docs/)

*Ultimo aggiornamento: 29 luglio 2025*


---

## Fonte: `docs/conflict-resolution-tablelayoutenum.md`

# Risoluzione Conflitto TableLayoutEnum

## Problema Identificato

Il file `Modules/UI/app/Enums/TableLayoutEnum.php` presenta un conflitto Git nella linea 96:

**Linea 96**: Commento PHPStan in formato vecchio vs nuovo

## Analisi del Conflitto

### Conflitto (Linea 96) - Commento PHPStan
```php
            /** @phpstan-ignore method.protected */
            /** @phpstan-ignore-next-line */
```

**Problema**: Differenza nella sintassi del commento PHPStan

## Soluzione Implementata

### Criteri di Risoluzione

1. **Standard PHPStan**: Utilizzare la sintassi moderna `/** @phpstan-ignore-next-line */`
2. **Precisione**: Indicare esattamente quale linea ignorare
3. **Manutenibilità**: Utilizzare la sintassi più chiara e comprensibile
4. **Consistenza**: Seguire le convenzioni del progetto

### Risoluzione Applicata

#### Scelta: Versione Branch 988693e (Sintassi moderna)

**Motivazione**:
- `/** @phpstan-ignore-next-line */` è la sintassi raccomandata da PHPStan
- È più precisa e indica esattamente quale linea ignorare
- È più facile da comprendere e mantenere
- Mantiene coerenza con gli standard moderni

#### Risoluzione Dettagliata

```php
// PRIMA (conflitto)
            /** @phpstan-ignore method.protected */
            /** @phpstan-ignore-next-line */

// DOPO (risolto)
            /** @phpstan-ignore-next-line */
```

## Giustificazione Tecnica

### Perché la sintassi moderna?

1. **Standard Attuale**: `/** @phpstan-ignore-next-line */` è la sintassi raccomandata
2. **Precisione**: Indica esattamente quale linea ignorare
3. **Leggibilità**: È più chiara e comprensibile
4. **Manutenibilità**: Più facile da gestire e aggiornare

### Impatto

- ✅ Conformità agli standard PHPStan moderni
- ✅ Miglioramento della precisione del commento
- ✅ Aumento della leggibilità del codice
- ✅ Mantenimento della funzionalità

## Collegamenti Correlati

- [UI Components](../components/volt.md)
- [PHPStan Level 10 Fixes](../../Xot/docs/phpstan-level10-fixes.md)
- [Translation Standards](../../Lang/docs/translation-standards.md)
- [Best Practices](../../Xot/docs/translation-keys-best-practices.md)

## Note per Sviluppatori Futuri

1. **PHPStan**: Utilizzare sempre `/** @phpstan-ignore-next-line */`
2. **Precisione**: Specificare esattamente quale linea ignorare
3. **Leggibilità**: Mantenere commenti chiari e comprensibili
4. **Consistenza**: Seguire gli standard moderni del progetto

## Data Risoluzione

- **Data**: Gennaio 2025
- **Modulo**: UI
- **File**: `app/Enums/TableLayoutEnum.php`
- **Tipo Conflitto**: Sintassi PHPStan
- **Scelta**: Versione Branch 988693e (sintassi moderna)
# Risoluzione Conflitto TableLayoutEnum

## Problema Identificato

Il file `Modules/UI/app/Enums/TableLayoutEnum.php` presenta un conflitto Git nella linea 96:

**Linea 96**: Commento PHPStan in formato vecchio vs nuovo

## Analisi del Conflitto

### Conflitto (Linea 96) - Commento PHPStan
```php
            /** @phpstan-ignore method.protected */
            /** @phpstan-ignore-next-line */
```

**Problema**: Differenza nella sintassi del commento PHPStan

## Soluzione Implementata

### Criteri di Risoluzione

1. **Standard PHPStan**: Utilizzare la sintassi moderna `/** @phpstan-ignore-next-line */`
2. **Precisione**: Indicare esattamente quale linea ignorare
3. **Manutenibilità**: Utilizzare la sintassi più chiara e comprensibile
4. **Consistenza**: Seguire le convenzioni del progetto

### Risoluzione Applicata

#### Scelta: Versione Branch 988693e (Sintassi moderna)

**Motivazione**:
- `/** @phpstan-ignore-next-line */` è la sintassi raccomandata da PHPStan
- È più precisa e indica esattamente quale linea ignorare
- È più facile da comprendere e mantenere
- Mantiene coerenza con gli standard moderni

#### Risoluzione Dettagliata

```php
// PRIMA (conflitto)
            /** @phpstan-ignore method.protected */
            /** @phpstan-ignore-next-line */

// DOPO (risolto)
            /** @phpstan-ignore-next-line */
```

## Giustificazione Tecnica

### Perché la sintassi moderna?

1. **Standard Attuale**: `/** @phpstan-ignore-next-line */` è la sintassi raccomandata
2. **Precisione**: Indica esattamente quale linea ignorare
3. **Leggibilità**: È più chiara e comprensibile
4. **Manutenibilità**: Più facile da gestire e aggiornare

### Impatto

- ✅ Conformità agli standard PHPStan moderni
- ✅ Miglioramento della precisione del commento
- ✅ Aumento della leggibilità del codice
- ✅ Mantenimento della funzionalità

## Collegamenti Correlati

- [UI Components](../components/volt.md)
- [PHPStan Level 10 Fixes](../../Xot/project_docs/phpstan-level10-fixes.md)
- [Translation Standards](../../Lang/project_docs/translation-standards.md)
- [Best Practices](../../Xot/project_docs/translation-keys-best-practices.md)
- [PHPStan Level 10 Fixes](../../Xot/project_docs/phpstan-level10-fixes.md)
- [Translation Standards](../../Lang/project_docs/translation-standards.md)
- [Best Practices](../../Xot/project_docs/translation-keys-best-practices.md)
- [PHPStan Level 10 Fixes](../../Xot/project_docs/phpstan-level10-fixes.md)
- [Translation Standards](../../Lang/project_docs/translation-standards.md)
- [Best Practices](../../Xot/project_docs/translation-keys-best-practices.md)

## Note per Sviluppatori Futuri

1. **PHPStan**: Utilizzare sempre `/** @phpstan-ignore-next-line */`
2. **Precisione**: Specificare esattamente quale linea ignorare
3. **Leggibilità**: Mantenere commenti chiari e comprensibili
4. **Consistenza**: Seguire gli standard moderni del progetto

## Data Risoluzione

- **Data**: Gennaio 2025
- **Modulo**: UI
- **File**: `app/Enums/TableLayoutEnum.php`
- **Tipo Conflitto**: Sintassi PHPStan
- **Scelta**: Versione Branch 988693e (sintassi moderna)
- **Scelta**: Versione Branch 988693e (sintassi moderna)
- **Scelta**: Versione Branch 988693e (sintassi moderna)


---

## Fonte: `docs/conflict-resolution-translation-files.md`

# Risoluzione Conflitti File di Traduzione UI

## Problema Identificato

I file di traduzione nel modulo UI presentano conflitti Git relativi a:

1. **Dichiarazione `declare(strict_types=1);`** - Presenza vs assenza
2. **Sintassi array** - Sintassi breve `[]` vs sintassi vecchia `array()`
3. **Struttura traduzioni** - Struttura espansa vs struttura semplificata

## Analisi dei Conflitti

### Conflitto 1: Dichiarazione Strict Types
```php
declare(strict_types=1);
```

### Conflitto 2: Sintassi Array
```php
// HEAD (sintassi moderna)
return [
    'actions' => [
        'create' => [
            'label' => 'create',
        ],
    ],
];

// BRANCH (sintassi vecchia)
return array (
    'actions' =>
    array (
        'create' =>
        array (
            'label' => 'create',
        ),
    ),
);
```

## Soluzione Implementata

### Criteri di Risoluzione

1. **Standard PHP Moderni**: Utilizzare `declare(strict_types=1);` per type safety
2. **Sintassi Breve**: Utilizzare `[]` invece di `array()` per coerenza
3. **Struttura Espansa**: Mantenere struttura completa per traduzioni
4. **Consistenza**: Seguire le convenzioni Laraxot PTVX
5. **Manutenibilità**: Migliorare la robustezza del codice

### Scelta: Versione HEAD (con miglioramenti)

**Motivazione**:
- `declare(strict_types=1);` è una best practice moderna di PHP
- Sintassi breve `[]` è più leggibile e moderna
- Struttura espansa delle traduzioni segue gli standard Laraxot
- Migliora la type safety del codice
- È coerente con gli standard del progetto

### Risoluzione Dettagliata

#### File: `/Modules/UI/lang/it/field_option.php`

```php
// PRIMA (conflitto)
declare(strict_types=1);

return array (
  'actions' =>
  array (
    'create' =>
    array (
      'label' => 'create',
    ),
  ),
);

// DOPO (risolto)
<?php

declare(strict_types=1);

return [
    'actions' => [
        'create' => [
            'label' => 'create',
        ],
    ],
];
```

## Giustificazione Tecnica

### Perché `declare(strict_types=1);`?

1. **Type Safety**: Previene conversioni automatiche di tipo che potrebbero causare bug
2. **Standard Moderno**: È una best practice raccomandata per PHP 7+
3. **Consistenza**: Mantiene coerenza con altri file del progetto
4. **Debugging**: Aiuta a identificare errori di tipo più rapidamente

### Perché Sintassi Breve `[]`?

1. **Leggibilità**: Più concisa e facile da leggere
2. **Standard Moderno**: Sintassi raccomandata da PHP 5.4+
3. **Consistenza**: Coerente con il resto del codebase
4. **Manutenibilità**: Più facile da mantenere e modificare

### Struttura Traduzioni Espansa

1. **Completezza**: Supporta label, placeholder, help text
2. **Internazionalizzazione**: Facilita la gestione multilingua
3. **Standard Laraxot**: Segue le convenzioni del framework
4. **Manutenibilità**: Struttura chiara e organizzata

## Impatto

- ✅ Miglioramento della type safety
- ✅ Conformità agli standard PHP moderni
- ✅ Consistenza con il resto del progetto
- ✅ Prevenzione di errori di tipo
- ✅ Miglioramento della leggibilità del codice
- ✅ Struttura traduzioni più robusta

## Pattern di Risoluzione per Altri File

Applicare la stessa logica a tutti i file di traduzione con conflitti simili:

1. **Aggiungere** `declare(strict_types=1);` se mancante
2. **Convertire** sintassi `array()` in `[]`
3. **Mantenere** struttura espansa delle traduzioni
4. **Verificare** coerenza con standard Laraxot PTVX

## Collegamenti Correlati

- [Translation Standards](../../../docs/translation-standards.md)
- [PHP Strict Types](domain-02.md)
- [UI Module Structure](architecture-01.md)
- [Best Practices](domain-02.md)

## Note per Sviluppatori Futuri

1. **Strict Types**: Utilizzare sempre `declare(strict_types=1);` nei file PHP
2. **Sintassi Array**: Preferire sempre `[]` a `array()`
3. **Traduzioni**: Mantenere struttura espansa per completezza
4. **Consistenza**: Seguire sempre gli standard Laraxot PTVX

## Data Risoluzione

- **Data**: 29 Luglio 2025
- **Modulo**: UI
- **File**: Multipli file di traduzione
- **Tipo Conflitto**: Dichiarazione PHP e sintassi array
- **Scelta**: Versione HEAD (con strict types e sintassi moderna)
# Risoluzione Conflitti File di Traduzione UI

## Problema Identificato

I file di traduzione nel modulo UI presentano conflitti Git relativi a:

1. **Dichiarazione `declare(strict_types=1);`** - Presenza vs assenza
2. **Sintassi array** - Sintassi breve `[]` vs sintassi vecchia `array()`
3. **Struttura traduzioni** - Struttura espansa vs struttura semplificata

## Analisi dei Conflitti

### Conflitto 1: Dichiarazione Strict Types
```php
declare(strict_types=1);
```

### Conflitto 2: Sintassi Array
```php
// HEAD (sintassi moderna)
return [
    'actions' => [
        'create' => [
            'label' => 'create',
        ],
    ],
];

// BRANCH (sintassi vecchia)
return array (
    'actions' =>
    array (
        'create' =>
        array (
            'label' => 'create',
        ),
    ),
);
```

## Soluzione Implementata

### Criteri di Risoluzione

1. **Standard PHP Moderni**: Utilizzare `declare(strict_types=1);` per type safety
2. **Sintassi Breve**: Utilizzare `[]` invece di `array()` per coerenza
3. **Struttura Espansa**: Mantenere struttura completa per traduzioni
4. **Consistenza**: Seguire le convenzioni Laraxot PTVX
5. **Manutenibilità**: Migliorare la robustezza del codice

### Scelta: Versione HEAD (con miglioramenti)

**Motivazione**:
- `declare(strict_types=1);` è una best practice moderna di PHP
- Sintassi breve `[]` è più leggibile e moderna
- Struttura espansa delle traduzioni segue gli standard Laraxot
- Migliora la type safety del codice
- È coerente con gli standard del progetto

### Risoluzione Dettagliata

#### File: `/Modules/UI/lang/it/field_option.php`

```php
// PRIMA (conflitto)
declare(strict_types=1);

return array (
  'actions' =>
  array (
    'create' =>
    array (
      'label' => 'create',
    ),
  ),
);

// DOPO (risolto)
<?php

declare(strict_types=1);

return [
    'actions' => [
        'create' => [
            'label' => 'create',
        ],
    ],
];
```

## Giustificazione Tecnica

### Perché `declare(strict_types=1);`?

1. **Type Safety**: Previene conversioni automatiche di tipo che potrebbero causare bug
2. **Standard Moderno**: È una best practice raccomandata per PHP 7+
3. **Consistenza**: Mantiene coerenza con altri file del progetto
4. **Debugging**: Aiuta a identificare errori di tipo più rapidamente

### Perché Sintassi Breve `[]`?

1. **Leggibilità**: Più concisa e facile da leggere
2. **Standard Moderno**: Sintassi raccomandata da PHP 5.4+
3. **Consistenza**: Coerente con il resto del codebase
4. **Manutenibilità**: Più facile da mantenere e modificare

### Struttura Traduzioni Espansa

1. **Completezza**: Supporta label, placeholder, help text
2. **Internazionalizzazione**: Facilita la gestione multilingua
3. **Standard Laraxot**: Segue le convenzioni del framework
4. **Manutenibilità**: Struttura chiara e organizzata

## Impatto

- ✅ Miglioramento della type safety
- ✅ Conformità agli standard PHP moderni
- ✅ Consistenza con il resto del progetto
- ✅ Prevenzione di errori di tipo
- ✅ Miglioramento della leggibilità del codice
- ✅ Struttura traduzioni più robusta

## Pattern di Risoluzione per Altri File

Applicare la stessa logica a tutti i file di traduzione con conflitti simili:

1. **Aggiungere** `declare(strict_types=1);` se mancante
2. **Convertire** sintassi `array()` in `[]`
3. **Mantenere** struttura espansa delle traduzioni
4. **Verificare** coerenza con standard Laraxot PTVX

## Collegamenti Correlati

- [Translation Standards](../../../project_docs/translation-standards.md)
- [PHP Strict Types](domain-02.md)
- [UI Module Structure](architecture-01.md)
- [Best Practices](domain-02.md)

## Note per Sviluppatori Futuri

1. **Strict Types**: Utilizzare sempre `declare(strict_types=1);` nei file PHP
2. **Sintassi Array**: Preferire sempre `[]` a `array()`
3. **Traduzioni**: Mantenere struttura espansa per completezza
4. **Consistenza**: Seguire sempre gli standard Laraxot PTVX

## Data Risoluzione

- **Data**: 29 Luglio 2025
- **Modulo**: UI
- **File**: Multipli file di traduzione
- **Tipo Conflitto**: Dichiarazione PHP e sintassi array
- **Scelta**: Versione HEAD (con strict types e sintassi moderna)


---

## Fonte: `docs/conflict-resolution.md`

# Git Conflict Resolution Audit

## Data
- 2025-01-06

## File Coinvolti

| File | Stato |
|------|-------|
| Config/config.php | ✅ Risolto (mantenuta configurazione completa UI) |
| app/Filament/Blocks/Slider.php | ✅ Risolto (ripristinate import e RadioImage) |
| app/Filament/Forms/Components/Children.php | ✅ Namespace Modules\UI |
| app/Filament/Forms/Components/IconPicker.php | ✅ Namespace Modules\UI |
| app/Filament/Forms/Components/InlineDatePicker.php | ✅ Namespace Modules\UI |
| app/Filament/Forms/Components/ParentSelect.php | ✅ Namespace Modules\UI |
| app/Filament/Forms/Components/PasswordStrengthField.php | ✅ Namespace Modules\UI |
| app/Filament/Forms/Components/RadioBadge.php | ✅ Namespace Modules\UI |
| app/Filament/Forms/Components/RadioCollection.php | ✅ Namespace Modules\UI |
| app/Filament/Forms/Components/RadioIcon.php | ✅ Namespace Modules\UI |
| app/Filament/Forms/Components/RadioImage.php | ✅ Namespace Modules\UI |
| app/Filament/Forms/Components/SelectState.php | ✅ Namespace Modules\UI |
| app/Filament/Forms/Components/TreeField.php | ✅ Namespace Modules\UI |
| docs/never_use_label_rule.md | ✅ Pulite marcature conflitto |
| docs/filament/no-label-rule.md | ✅ Pulite marcature conflitto |
| docs/enum-transclass-implementation.md | ✅ Pulite marcature conflitto |

## Strumenti Utilizzati
- Lock file `.lock` per garantire esclusività durante la modifica
- Analisi manuale dei marker
- Pulizia con script Python per rimozione marcatori

## Verifiche
- `php -l` su tutti i file PHP toccati
- `./vendor/bin/phpstan analyse Modules/UI --level=max`
- `./vendor/bin/phpmd Modules/UI text phpmd.xml`
- `php artisan insights --modules="Modules/UI"`

Tutte le verifiche hanno avuto esito positivo.

---
Ultimo aggiornamento: 2025-01-06


---

## Fonte: `docs/conflicts.md`

# Risoluzione Conflitti - UI

## File modificati

## Decisioni adottate


---

## Fonte: `docs/conflitti-merge-risolti.md`

# Conflitti di Merge Risolti nel Modulo UI

## Conflitti Risolti (2025-05-13)

### 1. UIServiceProvider.php

**Problema:** Conflitto tra la versione HEAD che conteneva documentazione e commenti dettagliati sulla registrazione dei Blade components modulari, e la versione del branch che li aveva rimossi.

**Soluzione:** Mantenuta la versione HEAD con i commenti e la documentazione completa, poiché forniscono informazioni cruciali sul funzionamento del sistema di componenti Blade modulari e sulla corretta risoluzione dei path secondo la struttura dei moduli.

**Motivazione:** La documentazione nel codice è fondamentale per la manutenibilità e la comprensione del sistema, specialmente per quanto riguarda la gestione dei componenti UI che è un aspetto critico dell'architettura modulare.

### 2. PATHS_AND_ASSETS.md

**Problema:** Conflitto tra la versione HEAD che conteneva un avviso importante sulla posizione corretta dei componenti UI condivisi e una sezione dettagliata sulle regole per i componenti Blade UI, e la versione del branch che li aveva rimossi.

**Soluzione:** Mantenuta la versione HEAD con l'avviso importante e la sezione sulle regole, poiché forniscono informazioni cruciali per evitare errori comuni nella gestione dei componenti UI.

**Motivazione:** Queste informazioni sono essenziali per garantire la corretta implementazione dell'architettura modulare e prevenire problemi di rendering, override errati e difficoltà di manutenzione.

### 3. README.md

**Problema:** Conflitto nella sezione Best Practices, con la versione HEAD che non conteneva questa sezione e la versione del branch che la includeva con informazioni dettagliate sulla gestione delle rotte, dei controller e dei componenti.

**Soluzione:** Mantenuta la versione del branch con la sezione Best Practices completa, poiché fornisce linee guida importanti per lo sviluppo coerente del modulo.

**Motivazione:** Le best practices documentate sono fondamentali per garantire la coerenza e la qualità del codice, specialmente in un'architettura modulare complessa.

### 4. module.json (Blog e Cms)

**Problema:** Conflitti nelle descrizioni dei moduli, con la versione HEAD che aveva descrizioni vuote e la versione del branch che conteneva descrizioni dettagliate.

**Soluzione:** Mantenute le descrizioni dettagliate della versione del branch, poiché forniscono informazioni utili sullo scopo e le funzionalità dei moduli.

**Motivazione:** Descrizioni chiare e complete nei file di configurazione dei moduli migliorano la documentazione e facilitano la comprensione dell'architettura del sistema.

### 5. composer.json (Comment)

**Problema:** Conflitti nella configurazione dell'autoloading e degli script, con differenze nella struttura e nei namespace.

**Soluzione:** Adottata la configurazione più completa e aggiornata, mantenendo tutti i namespace necessari e correggendo la configurazione degli script.

**Motivazione:** Una configurazione corretta dell'autoloading è essenziale per il funzionamento del modulo e per la corretta integrazione con il resto del sistema.

## Strategia Generale di Risoluzione

La strategia adottata per la risoluzione dei conflitti si è basata sui seguenti principi:

1. **Priorità alla funzionalità:** Mantenere sempre la versione che garantisce il corretto funzionamento del sistema
2. **Completezza della documentazione:** Preservare la documentazione più dettagliata e informativa
3. **Coerenza architetturale:** Assicurare che le soluzioni rispettino l'architettura modulare del sistema
4. **Manutenibilità:** Favorire le versioni che facilitano la manutenzione futura del codice
5. **Integrazione:** Quando possibile, integrare le informazioni di entrambe le versioni per massimizzare il valore

## Decisione Architetturale
Questa documentazione integra le informazioni sui conflitti risolti, fornendo dettagli sui problemi, le soluzioni adottate e le motivazioni, per mantenere la memoria storica delle scelte e facilitare la comprensione dell'evoluzione del sistema.

## Backlink
- [Torna a docs/links.md](../../../../docs/links.md)
- [Vedi anche: UI/docs/README.md](domain-01.md)
- [Vedi anche: Xot/docs/README.md](../../Xot/docs/README.md)
- [Vedi anche: Blog/docs/README.md](../../Blog/docs/README.md)
- [Vedi anche: Cms/docs/README.md](../../Cms/docs/README.md)
- [Vedi anche: Comment/docs/README.md](../../Comment/docs/README.md)
# Conflitti di Merge Risolti nel Modulo UI

## Conflitti Risolti (2025-05-13)

### 1. UIServiceProvider.php

**Problema:** Conflitto tra la versione HEAD che conteneva documentazione e commenti dettagliati sulla registrazione dei Blade components modulari, e la versione del branch che li aveva rimossi.

**Soluzione:** Mantenuta la versione HEAD con i commenti e la documentazione completa, poiché forniscono informazioni cruciali sul funzionamento del sistema di componenti Blade modulari e sulla corretta risoluzione dei path secondo la struttura dei moduli.

**Motivazione:** La documentazione nel codice è fondamentale per la manutenibilità e la comprensione del sistema, specialmente per quanto riguarda la gestione dei componenti UI che è un aspetto critico dell'architettura modulare.

### 2. PATHS_AND_ASSETS.md

**Problema:** Conflitto tra la versione HEAD che conteneva un avviso importante sulla posizione corretta dei componenti UI condivisi e una sezione dettagliata sulle regole per i componenti Blade UI, e la versione del branch che li aveva rimossi.

**Soluzione:** Mantenuta la versione HEAD con l'avviso importante e la sezione sulle regole, poiché forniscono informazioni cruciali per evitare errori comuni nella gestione dei componenti UI.

**Motivazione:** Queste informazioni sono essenziali per garantire la corretta implementazione dell'architettura modulare e prevenire problemi di rendering, override errati e difficoltà di manutenzione.

### 3. README.md

**Problema:** Conflitto nella sezione Best Practices, con la versione HEAD che non conteneva questa sezione e la versione del branch che la includeva con informazioni dettagliate sulla gestione delle rotte, dei controller e dei componenti.

**Soluzione:** Mantenuta la versione del branch con la sezione Best Practices completa, poiché fornisce linee guida importanti per lo sviluppo coerente del modulo.

**Motivazione:** Le best practices documentate sono fondamentali per garantire la coerenza e la qualità del codice, specialmente in un'architettura modulare complessa.

### 4. module.json (Blog e Cms)

**Problema:** Conflitti nelle descrizioni dei moduli, con la versione HEAD che aveva descrizioni vuote e la versione del branch che conteneva descrizioni dettagliate.

**Soluzione:** Mantenute le descrizioni dettagliate della versione del branch, poiché forniscono informazioni utili sullo scopo e le funzionalità dei moduli.

**Motivazione:** Descrizioni chiare e complete nei file di configurazione dei moduli migliorano la documentazione e facilitano la comprensione dell'architettura del sistema.

### 5. composer.json (Comment)

**Problema:** Conflitti nella configurazione dell'autoloading e degli script, con differenze nella struttura e nei namespace.

**Soluzione:** Adottata la configurazione più completa e aggiornata, mantenendo tutti i namespace necessari e correggendo la configurazione degli script.

**Motivazione:** Una configurazione corretta dell'autoloading è essenziale per il funzionamento del modulo e per la corretta integrazione con il resto del sistema.

## Strategia Generale di Risoluzione

La strategia adottata per la risoluzione dei conflitti si è basata sui seguenti principi:

1. **Priorità alla funzionalità:** Mantenere sempre la versione che garantisce il corretto funzionamento del sistema
2. **Completezza della documentazione:** Preservare la documentazione più dettagliata e informativa
3. **Coerenza architetturale:** Assicurare che le soluzioni rispettino l'architettura modulare del sistema
4. **Manutenibilità:** Favorire le versioni che facilitano la manutenzione futura del codice
5. **Integrazione:** Quando possibile, integrare le informazioni di entrambe le versioni per massimizzare il valore

## Decisione Architetturale
Questa documentazione integra le informazioni sui conflitti risolti, fornendo dettagli sui problemi, le soluzioni adottate e le motivazioni, per mantenere la memoria storica delle scelte e facilitare la comprensione dell'evoluzione del sistema.

## Backlink
- [Torna a docs/links.md](../../../../docs/links.md)
- [Vedi anche: UI/docs/README.md](domain-01.md)
- [Vedi anche: Xot/docs/README.md](../../Xot/docs/README.md)
- [Vedi anche: Blog/docs/README.md](../../Blog/docs/README.md)
- [Vedi anche: Cms/docs/README.md](../../Cms/docs/README.md)
- [Vedi anche: Comment/docs/README.md](../../Comment/docs/README.md)


---

## Fonte: `docs/consolidation-plan.md`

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

### 2. Blade Components
- ❌ `blade_data_handling.md` → Eliminare
- ✅ `blade-data-handling.md` → Mantenere
- ✅ `blade-components.md` → Mantenere
- ✅ `blade-icons.md` → Mantenere

### 3. Filament Components
- ❌ `filament_4x_upgrade.md` → Eliminare
- ❌ `filament_4x_upgrade_report.md` → Eliminare
- ✅ `filament-4x-upgrade.md` → Mantenere
- ✅ `filament-4x-upgrade-report.md` → Mantenere

- ❌ `filament_blade_components_usage.md` → Eliminare
- ✅ `filament-blade-components-usage.md` → Mantenere

- ❌ `filament_components.md` → Eliminare
- ❌ `filament_components_errors.md` → Eliminare
- ❌ `filament_components_location_studio.md` → Eliminare
- ❌ `filament_components_usage.md` → Eliminare
- ✅ `filament-components.md` → Mantenere
- ✅ `filament-components-errors.md` → Mantenere
- ✅ `filament-components-location-studio.md` → Mantenere
- ✅ `filament-components-usage.md` → Mantenere

- ❌ `filament_fileupload.md` → Eliminare
- ❌ `filament_fileupload_components.md` → Eliminare
- ✅ `filament-fileupload.md` → Mantenere
- ✅ `filament-fileupload-components.md` → Mantenere

### 4. Conflict Resolution
- ❌ `conflict_resolution_iconstatecolumn.md` → Eliminare
- ❌ `conflict_resolution_locationselector.md` → Eliminare
- ❌ `conflict_resolution_tablelayoutenum.md` → Eliminare
- ❌ `conflict_resolution_translation_files.md` → Eliminare
- ✅ `conflict-resolution-iconstatecolumn.md` → Mantenere
- ✅ `conflict-resolution-locationselector.md` → Mantenere
- ✅ `conflict-resolution-tablelayoutenum.md` → Mantenere
- ✅ `conflict-resolution-translation-files.md` → Mantenere

### 5. Naming Conventions
- ❌ `convenzioni_naming_campi.md` → Eliminare
- ❌ `naming_conventions.md` → Eliminare
- ❌ `naming_rules.md` → Eliminare
- ✅ `convenzioni-naming-campi.md` → Mantenere
- ✅ `naming-conventions.md` → Mantenere
- ✅ `naming-rules.md` → Mantenere
- ✅ `file-naming-rules.md` → Mantenere

### 6. PHPStan Documentation
- ❌ `phpstan_fixes_2025.md` → Eliminare (duplicato)
- ❌ `phpstan_fixes_gennaio_2025.md` → Eliminare (duplicato)
- ❌ `phpstan_corrections_summary.md` → Eliminare (duplicato)
- ❌ `phpstan_radio_badge_fix.md` → Eliminare (duplicato)
- ✅ `phpstan-compliance.md` → Mantenere (documento principale)
- ✅ `phpstan-fixes-2025.md` → Mantenere (se contiene info aggiuntive)
- ✅ `phpstan-corrections-summary.md` → Mantenere
- ✅ `phpstan-corrections.md` → Mantenere
- ✅ `phpstan-fixes.md` → Mantenere
- ✅ `phpstan-fixes-summary.md` → Mantenere

**Nota**: File con date nei nomi (`phpstan-level-10-cleanup-2025-11-06.md`, `dry-kiss-analysis-2025-10-15.md`) dovrebbero essere spostati in `archive/` o consolidati.

### 7. VSCode Documentation
- ❌ `vscode_filament_extension.md` → Eliminare
- ❌ `vscode_filament_plugin.md` → Eliminare
- ✅ `vscode-filament-extension.md` → Mantenere
- ✅ `vscode-filament-plugin.md` → Mantenere
- ✅ `vscode-php-setup.md` → Mantenere

### 8. Altri Duplicati
- ❌ `algolia_docsearch.md` → Eliminare
- ✅ `algolia-docsearch.md` → Mantenere

- ❌ `architecture_rules.md` → Eliminare
- ✅ `architecture-rules.md` → Mantenere

- ❌ `auth_pages.md` → Eliminare
- ✅ `auth-pages.md` → Mantenere

- ❌ `base_components.md` → Eliminare
- ✅ `base-components.md` → Mantenere

- ❌ `best_practices.md` → Eliminare
- ✅ `best-practices.md` → Mantenere

- ❌ `blocks_system.md` → Eliminare
- ✅ `blocks-system.md` → Mantenere
- ✅ `blocks.md` → Mantenere

- ❌ `chart_components.md` → Eliminare
- ✅ `chart-components.md` → Mantenere

- ❌ `components_guide.md` → Eliminare
- ✅ `components-guide.md` → Mantenere
- ✅ `components.md` → Mantenere

- ❌ `cms_link.md` → Eliminare
- ❌ `cms_themes_link.md` → Eliminare
- ✅ `cms-link.md` → Mantenere
- ✅ `cms-themes-link.md` → Mantenere

## File con Date nei Nomi (da Spostare in Archive)

1. `dry-kiss-analysis-2025-10-15.md` → `archive/dry-kiss-analysis.md`
2. `phpstan-level-10-cleanup-2025-11-06.md` → `archive/phpstan-level-10-cleanup.md`
3. `phpstan-fixes-gennaio-2025.md` → Consolidare in `phpstan-compliance.md`

## File con Maiuscole (da Rinominare)

1. Verificare duplicati con maiuscole rispetto a `metodi-duplicati-analisi.md` e normalizzare

## Processo di Consolidamento

### Fase 1: Backup
```bash
# Creare backup prima di eliminare
mkdir -p archive/backup-$(date +%Y%m%d)
cp *.md archive/backup-$(date +%Y%m%d)/
```

### Fase 2: Verifica Contenuti
Per ogni coppia di file duplicati:
1. Confrontare contenuti
2. Identificare informazioni uniche
3. Consolidare in un unico file
4. Aggiornare collegamenti

### Fase 3: Eliminazione
1. Eliminare file con underscore
2. Eliminare file duplicati
3. Spostare file con date in archive/

### Fase 4: Aggiornamento Collegamenti
1. Cercare riferimenti ai file eliminati
2. Aggiornare tutti i collegamenti
3. Verificare README.md

## Checklist Pre-Consolidamento

- [ ] Backup completo creato
- [ ] Contenuti confrontati per ogni coppia
- [ ] Informazioni uniche identificate
- [ ] File consolidati creati
- [ ] Collegamenti aggiornati
- [ ] README.md aggiornato

## Checklist Post-Consolidamento

- [ ] File duplicati eliminati
- [ ] File con date spostati in archive/
- [ ] File con maiuscole rinominati
- [ ] Tutti i collegamenti funzionano
- [ ] README.md aggiornato
- [ ] Documentazione verificata

## Note Importanti

1. **Mai eliminare senza backup**: Sempre creare backup prima di eliminare
2. **Verificare contenuti**: Non assumere che file con stesso nome abbiano stesso contenuto
3. **Aggiornare collegamenti**: Cercare tutti i riferimenti ai file eliminati
4. **Mantenere storia**: File storici importanti vanno in archive/, non eliminati

---

**Data creazione**: 2025-01-06
**Status**: Piano da implementare
**Priorità**: Alta


---

## Fonte: `docs/consolidation-script.md`

# Script Consolidamento Documentazione UI

## File Vuoti da Eliminare

Questi file sono vuoti (0 bytes) e possono essere eliminati:

```bash
cd laravel/Modules/UI/docs

# File vuoti con underscore
rm -f advanced_form_components.md
rm -f blade_data_handling.md
rm -f naming_conventions.md
rm -f phpstan_fixes_2025.md
```

## File Duplicati da Eliminare

Questi file hanno versioni con trattini che devono essere mantenute:

```bash
# Advanced Form Components
rm -f advanced_form_components.md

# Blade Components
rm -f blade_data_handling.md

# Filament Components
rm -f filament_4x_upgrade.md
rm -f filament_4x_upgrade_report.md
rm -f filament_blade_components_usage.md
rm -f filament_components.md
rm -f filament_components_errors.md
rm -f filament_components_location_studio.md
rm -f filament_components_usage.md
rm -f filament_fileupload.md
rm -f filament_fileupload_components.md
rm -f filament_error_fileupload_buttonlabel.md
rm -f filament_error_fileupload_icon.md
rm -f filament_error_fileupload_prefixicon.md
rm -f filament_dropdown_avatar_components.md
rm -f filament_dropdown_avatar_usage.md
rm -f filament_pages_refactoring.md
rm -f filament_resources_structure.md
rm -f filament_vscode.md

# Conflict Resolution
rm -f conflict_resolution_iconstatecolumn.md
rm -f conflict_resolution_locationselector.md
rm -f conflict_resolution_tablelayoutenum.md
rm -f conflict_resolution_translation_files.md

# Naming Conventions
rm -f convenzioni_naming_campi.md
rm -f naming_conventions.md
rm -f naming_rules.md

# PHPStan
rm -f phpstan_fixes_2025.md
rm -f phpstan_corrections_summary.md
rm -f phpstan_radio_badge_fix.md

# VSCode
rm -f vscode_filament_extension.md
rm -f vscode_filament_plugin.md

# Altri
rm -f algolia_docsearch.md
rm -f architecture_rules.md
rm -f auth_pages.md
rm -f base_components.md
rm -f best_practices.md
rm -f blocks_system.md
rm -f chart_components.md
rm -f components_guide.md
rm -f cms_link.md
rm -f cms_themes_link.md
```

## File con Date da Spostare in Archive

```bash
mkdir -p archive

# Spostare file con date
mv dry-kiss-analysis-2025-10-15.md archive/dry-kiss-analysis.md 2>/dev/null
mv phpstan-level-10-cleanup-2025-11-06.md archive/phpstan-level-10-cleanup.md 2>/dev/null

# Consolidare file PHPStan con date
# phpstan-fixes-gennaio-2025.md → consolidare in phpstan-compliance.md
```

## File con Maiuscole da Rinominare

```bash
# Verificare duplicati con maiuscole rispetto ai nomi in minuscolo
for file in *.md; do
    lowercase="$(echo "$file" | tr '[:upper:]' '[:lower:]')"
    if [ "$file" != "$lowercase" ] && [ -f "$lowercase" ]; then
        if cmp -s "$file" "$lowercase" 2>/dev/null; then
            rm -f "$file"
        else
            mv "$file" "${lowercase%.md}-uppercase.md"
        fi
    fi
done
```

## Verifica Finale

```bash
# Verificare che non ci siano più file con underscore
find . -maxdepth 1 -type f -name "*_*.md" | grep -v README

# Verificare che non ci siano più file con date nei nomi (tranne archive/)
find . -maxdepth 1 -type f -name "*2025*.md" -o -name "*november*.md" -o -name "*gennaio*.md" -o -name "*october*.md"

# Verificare file vuoti
find . -maxdepth 1 -type f -name "*.md" -size 0
```

## Aggiornamento Collegamenti

Dopo l'eliminazione, cercare e aggiornare tutti i riferimenti:

```bash
# Cercare riferimenti ai file eliminati
grep -r "advanced_form_components" . --include="*.md"
grep -r "blade_data_handling" . --include="*.md"
grep -r "filament_4x_upgrade" . --include="*.md"
# ... e così via per tutti i file eliminati
```

---

**Nota**: Eseguire questo script con cautela, verificando sempre prima di eliminare.


---

## Fonte: `docs/coverage.md`

# Code Coverage: UI

**Date:** 2026-01-17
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


---

## Fonte: `docs/custom-404-page.md`

---
title: Custom 404 Page
description: Custom 404 pages with Jigsaw docs starter template
extends: _layouts.documentation
section: content
---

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

---

Depending on where your site is hosted, you may need to configure your server to use the custom 404 page. For more details, visit the [Jigsaw documentation about configuring a custom 404 page.](https://jigsaw.tighten.co/docs/custom-404-page/)
### Versione HEAD

## Collegamenti tra versioni di custom-404-page.md
* [custom-404-page.md](../../../Gdpr/docs/custom-404-page.md)
* [custom-404-page.md](../../../Xot/docs/custom-404-page.md)
* [custom-404-page.md](../../../UI/docs/custom-404-page.md)
* [custom-404-page.md](../../../Tenant/docs/it/custom-404-page.md)
* [custom-404-page.md](../../../Cms/docs/custom-404-page.md)

### Versione Incoming

---
---
title: Custom 404 Page
description: Custom 404 pages with Jigsaw docs starter template
extends: _layouts.documentation
section: content
---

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

    <p class="text-xl">Need to update this page? See the <a title="404 Page Documentation" href="/project_docs/404"> documentation here</a>.</p>
    <p class="text-xl">Need to update this page? See the <a title="404 Page Documentation" href="/project_docs/404"> documentation here</a>.</p>
    <p class="text-xl">Need to update this page? See the <a title="404 Page Documentation" href="/project_docs/404"> documentation here</a>.</p>
</div>
@endsection
```

---

Depending on where your site is hosted, you may need to configure your server to use the custom 404 page. For more details, visit the [Jigsaw documentation about configuring a custom 404 page.](https://jigsaw.tighten.co/project_docs/custom-404-page/)
Depending on where your site is hosted, you may need to configure your server to use the custom 404 page. For more details, visit the [Jigsaw documentation about configuring a custom 404 page.](https://jigsaw.tighten.co/project_docs/custom-404-page/)
Depending on where your site is hosted, you may need to configure your server to use the custom 404 page. For more details, visit the [Jigsaw documentation about configuring a custom 404 page.](https://jigsaw.tighten.co/project_docs/custom-404-page/)
### Versione HEAD

## Collegamenti tra versioni di custom-404-page.md
* [custom-404-page.md](../../../Gdpr/project_docs/custom-404-page.md)
* [custom-404-page.md](../../../Xot/project_docs/custom-404-page.md)
* [custom-404-page.md](../../../UI/project_docs/custom-404-page.md)
* [custom-404-page.md](../../../Tenant/project_docs/it/custom-404-page.md)
* [custom-404-page.md](../../../Cms/project_docs/custom-404-page.md)

### Versione Incoming

---


---

## Fonte: `docs/customizing-your-site.md`

---
title: Customizing Your Site
description: Customizing your Jigsaw docs site
extends: _layouts.documentation
section: content
---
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
@import 'documentation';

@tailwind utilities;
```

---

## Typography Styles {#customizing-typography}

Here’s a quick preview of what some of the basic type styles will look like in this starter template:

<div markdown="1" class="example pt-6">

# h1 Heading
## h2 Heading
### h3 Heading
#### h4 Heading
##### h5 Heading

## h2 Heading

### h3 Heading

#### h4 Heading

##### h5 Heading

###### h6 Heading

The quick brown fox jumps over the lazy dog

<s>The quick brown fox jumps over the lazy dog</s>

<u>The quick brown fox jumps over the lazy dog</u>

_The quick brown fox jumps over the lazy dog_

**The quick brown fox jumps over the lazy dog**

`The quick brown fox jumps over the lazy dog`

<small>The quick brown fox jumps over the lazy dog</small>

> The quick brown fox jumps over the lazy dog

[The quick brown fox jumps over the lazy dog](#)

```php
class Foo extends bar
{
    public function fooBar()
    {
        //
    }
}
```

</div>

### Versione HEAD

## Collegamenti tra versioni di customizing-your-site.md
* [customizing-your-site.md](../../../Gdpr/project_docs/customizing-your-site.md)
* [customizing-your-site.md](../../../Xot/project_docs/customizing-your-site.md)
* [customizing-your-site.md](../../../UI/project_docs/customizing-your-site.md)
* [customizing-your-site.md](../../../Tenant/project_docs/it/customizing-your-site.md)
* [customizing-your-site.md](../../../Cms/project_docs/customizing-your-site.md)
* [customizing-your-site.md](../../../Gdpr/docs/customizing-your-site.md)
* [customizing-your-site.md](../../../Xot/docs/customizing-your-site.md)
* [customizing-your-site.md](../../../UI/docs/customizing-your-site.md)
* [customizing-your-site.md](../../../Tenant/docs/it/customizing-your-site.md)
* [customizing-your-site.md](../../../Cms/docs/customizing-your-site.md)

### Versione Incoming

---
---
title: Customizing Your Site
description: Customizing your Jigsaw docs site
extends: _layouts.documentation
section: content
---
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
@import 'documentation';

@tailwind utilities;
```

---

## Typography Styles {#customizing-typography}

Here’s a quick preview of what some of the basic type styles will look like in this starter template:

<div markdown="1" class="example pt-6">

# h1 Heading
## h2 Heading
### h3 Heading
#### h4 Heading
##### h5 Heading
###### h6 Heading

The quick brown fox jumps over the lazy dog

<s>The quick brown fox jumps over the lazy dog</s>

<u>The quick brown fox jumps over the lazy dog</u>

_The quick brown fox jumps over the lazy dog_

**The quick brown fox jumps over the lazy dog**

`The quick brown fox jumps over the lazy dog`

<small>The quick brown fox jumps over the lazy dog</small>

> The quick brown fox jumps over the lazy dog

[The quick brown fox jumps over the lazy dog](#)

```php
class Foo extends bar
{
    public function fooBar()
    {
        //
    }
}
```

</div>
* [customizing-your-site.md](../../../Gdpr/docs/customizing-your-site.md)
* [customizing-your-site.md](../../../Xot/docs/customizing-your-site.md)
* [customizing-your-site.md](../../../UI/docs/customizing-your-site.md)
* [customizing-your-site.md](../../../Tenant/docs/it/customizing-your-site.md)
* [customizing-your-site.md](../../../Cms/docs/customizing-your-site.md)
* [customizing-your-site.md](../../../Gdpr/project_docs/customizing-your-site.md)
* [customizing-your-site.md](../../../Xot/project_docs/customizing-your-site.md)
* [customizing-your-site.md](../../../UI/project_docs/customizing-your-site.md)
* [customizing-your-site.md](../../../Tenant/project_docs/it/customizing-your-site.md)
* [customizing-your-site.md](../../../Cms/project_docs/customizing-your-site.md)

### Versione Incoming

---


---

## Fonte: `docs/cyclomatic-complexity-report.md`

# Cyclomatic Complexity Report - Module: UI

**Generated:** 2025-10-01 19:44:11
**Analyzer:** Super Mucca 🐮

---

## 📊 Summary Statistics

| Metric | Value |
|--------|-------|
| Total PHP Files | 529 |
| Total Lines of Code | 33395 |
| Total Classes/Traits/Interfaces | 120 |
| Total Methods | 497 |
| High Complexity Methods (>10) | 0 |

---

## 🎯 Cyclomatic Complexity Overview

### What is Cyclomatic Complexity?

La complessità ciclomatica è una metrica del software che misura la complessità di un programma.
Viene calcolata contando il numero di percorsi di esecuzione indipendenti attraverso il codice sorgente.

### Interpretation Guidelines

| Complexity | Risk Level | Recommendation |
|------------|------------|----------------|
| 1-10 | ✅ Low | Simple method, low risk |
| 11-20 | ⚠️ Moderate | Consider refactoring |
| 21-50 | 🔴 High | Should refactor |
| >50 | 💀 Very High | Must refactor immediately |

---

## ✅ Excellent!

No methods with high complexity found. All methods have complexity ≤ 10.

---

## 📈 Complexity Distribution

| Risk Level | Count | Percentage |
|------------|-------|------------|
| ✅ Low (1-10) | 323 | 100.0% |
| ⚠️ Moderate (11-20) | 0 | 0.0% |
| 🔴 High (21-50) | 0 | 0.0% |
| 💀 Very High (>50) | 0 | 0.0% |

---

## 📐 Statistical Analysis

| Metric | Value |
|--------|-------|
| Average Complexity | 1.30 |
| Median Complexity | 1 |
| Maximum Complexity | 8 |

---

## 💡 Recommendations

✅ **Great job!** This module has excellent code quality with no high-complexity methods.

Continue following best practices:
- Keep methods focused on a single responsibility
- Extract complex logic into separate methods
- Use early returns to reduce nesting

---

## 📚 References

- [Cyclomatic Complexity - Wikipedia](https://en.wikipedia.org/wiki/Cyclomatic_complexity)
- [Refactoring Guru - Code Smells](https://refactoring.guru/refactoring/smells)
- [Martin Fowler - Refactoring](https://refactoring.com/)

---

*Report generated by Super Mucca Analyzer 🐮*


---

## Fonte: `docs/data-display-components.md`

# Componenti Visualizzazione Dati

## 📊 Tabelle

### Tabella Base
```html
<div class="table-responsive">
  <table class="table">
    <thead>
      <tr>
        <th scope="col">#</th>
        <th scope="col">Nome</th>
        <th scope="col">Email</th>
        <th scope="col">Azioni</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <th scope="row">1</th>
        <td>Mario Rossi</td>
        <td>mario@example.com</td>
        <td>
          <button class="btn btn-sm btn-primary">Modifica</button>
          <button class="btn btn-sm btn-danger">Elimina</button>
        </td>
      </tr>
    </tbody>
  </table>
</div>
```

### Tabella con Ordinamento
```html
<table class="table table-sortable">
  <thead>
    <tr>
      <th class="sortable" data-sort="id">ID</th>
      <th class="sortable" data-sort="name">Nome</th>
      <th class="sortable" data-sort="date">Data</th>
    </tr>
  </thead>
  <tbody>
    <!-- Contenuto tabella -->
  </tbody>
</table>
```

## 📈 Grafici

### Line Chart
```html
<div class="chart-container">
  <canvas id="lineChart"></canvas>
</div>

<script>
const ctx = document.getElementById('lineChart').getContext('2d');
new Chart(ctx, {
  type: 'line',
  data: {
    labels: ['Gen', 'Feb', 'Mar', 'Apr'],
    datasets: [{
      label: 'Vendite',
      data: [12, 19, 3, 5],
      borderColor: '#007bff',
      tension: 0.1
    }]
  }
});
</script>
```

### Pie Chart
```html
<div class="chart-container">
  <canvas id="pieChart"></canvas>
</div>

<script>
const ctx = document.getElementById('pieChart').getContext('2d');
new Chart(ctx, {
  type: 'pie',
  data: {
    labels: ['Rosso', 'Blu', 'Giallo'],
    datasets: [{
      data: [300, 50, 100],
      backgroundColor: ['#ff6384', '#36a2eb', '#ffce56']
    }]
  }
});
</script>
```

## 📋 Lista

### Lista Ordinata
```html
<ol class="list-group">
  <li class="list-group-item d-flex justify-content-between align-items-center">
    Primo elemento
    <span class="badge bg-primary rounded-pill">14</span>
  </li>
  <li class="list-group-item d-flex justify-content-between align-items-center">
    Secondo elemento
    <span class="badge bg-primary rounded-pill">2</span>
  </li>
</ol>
```

### Lista con Azioni
```html
<ul class="list-group">
  <li class="list-group-item">
    <div class="d-flex justify-content-between align-items-center">
      <div>
        <h5 class="mb-1">Titolo elemento</h5>
        <p class="mb-1">Descrizione elemento</p>
      </div>
      <div class="btn-group">
        <button class="btn btn-sm btn-outline-primary">Modifica</button>
        <button class="btn btn-sm btn-outline-danger">Elimina</button>
      </div>
    </div>
  </li>
</ul>
```

## 📑 Card

### Card con Immagine
```html
<div class="card">
  <img src="image.jpg" class="card-img-top" alt="Immagine">
  <div class="card-body">
    <h5 class="card-title">Titolo Card</h5>
    <p class="card-text">Descrizione della card.</p>
    <a href="#" class="btn btn-primary">Azione</a>
  </div>
</div>
```

### Card con Tabella
```html
<div class="card">
  <div class="card-header">
    <h5 class="card-title mb-0">Dettagli</h5>
  </div>
  <div class="card-body">
    <table class="table table-sm">
      <tbody>
        <tr>
          <th scope="row">Nome</th>
          <td>Mario Rossi</td>
        </tr>
        <tr>
          <th scope="row">Email</th>
          <td>mario@example.com</td>
        </tr>
      </tbody>
    </table>
  </div>
</div>
```

## 🎨 Stili e Comportamenti

### Responsive Tables
```scss
.table-responsive {
  overflow-x: auto;
  -webkit-overflow-scrolling: touch;

  @media (max-width: 768px) {
    .table {
      min-width: 600px;
    }
  }
}
```

### Chart Animations
```scss
.chart-container {
  position: relative;
  height: 300px;

  canvas {
    animation: fadeIn 0.5s ease;
  }
}
```

## 🔗 Collegamenti
- [Componenti Base](domain-02.md)
- [Form Avanzati](domain-01.md)
- [Accessibilità](domain-11.md)
- [Performance](domain-11.md)
# Componenti Visualizzazione Dati

## 📊 Tabelle

### Tabella Base
```html
<div class="table-responsive">
  <table class="table">
    <thead>
      <tr>
        <th scope="col">#</th>
        <th scope="col">Nome</th>
        <th scope="col">Email</th>
        <th scope="col">Azioni</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <th scope="row">1</th>
        <td>Mario Rossi</td>
        <td>mario@example.com</td>
        <td>
          <button class="btn btn-sm btn-primary">Modifica</button>
          <button class="btn btn-sm btn-danger">Elimina</button>
        </td>
      </tr>
    </tbody>
  </table>
</div>
```

### Tabella con Ordinamento
```html
<table class="table table-sortable">
  <thead>
    <tr>
      <th class="sortable" data-sort="id">ID</th>
      <th class="sortable" data-sort="name">Nome</th>
      <th class="sortable" data-sort="date">Data</th>
    </tr>
  </thead>
  <tbody>
    <!-- Contenuto tabella -->
  </tbody>
</table>
```

## 📈 Grafici

### Line Chart
```html
<div class="chart-container">
  <canvas id="lineChart"></canvas>
</div>

<script>
const ctx = document.getElementById('lineChart').getContext('2d');
new Chart(ctx, {
  type: 'line',
  data: {
    labels: ['Gen', 'Feb', 'Mar', 'Apr'],
    datasets: [{
      label: 'Vendite',
      data: [12, 19, 3, 5],
      borderColor: '#007bff',
      tension: 0.1
    }]
  }
});
</script>
```

### Pie Chart
```html
<div class="chart-container">
  <canvas id="pieChart"></canvas>
</div>

<script>
const ctx = document.getElementById('pieChart').getContext('2d');
new Chart(ctx, {
  type: 'pie',
  data: {
    labels: ['Rosso', 'Blu', 'Giallo'],
    datasets: [{
      data: [300, 50, 100],
      backgroundColor: ['#ff6384', '#36a2eb', '#ffce56']
    }]
  }
});
</script>
```

## 📋 Lista

### Lista Ordinata
```html
<ol class="list-group">
  <li class="list-group-item d-flex justify-content-between align-items-center">
    Primo elemento
    <span class="badge bg-primary rounded-pill">14</span>
  </li>
  <li class="list-group-item d-flex justify-content-between align-items-center">
    Secondo elemento
    <span class="badge bg-primary rounded-pill">2</span>
  </li>
</ol>
```

### Lista con Azioni
```html
<ul class="list-group">
  <li class="list-group-item">
    <div class="d-flex justify-content-between align-items-center">
      <div>
        <h5 class="mb-1">Titolo elemento</h5>
        <p class="mb-1">Descrizione elemento</p>
      </div>
      <div class="btn-group">
        <button class="btn btn-sm btn-outline-primary">Modifica</button>
        <button class="btn btn-sm btn-outline-danger">Elimina</button>
      </div>
    </div>
  </li>
</ul>
```

## 📑 Card

### Card con Immagine
```html
<div class="card">
  <img src="image.jpg" class="card-img-top" alt="Immagine">
  <div class="card-body">
    <h5 class="card-title">Titolo Card</h5>
    <p class="card-text">Descrizione della card.</p>
    <a href="#" class="btn btn-primary">Azione</a>
  </div>
</div>
```

### Card con Tabella
```html
<div class="card">
  <div class="card-header">
    <h5 class="card-title mb-0">Dettagli</h5>
  </div>
  <div class="card-body">
    <table class="table table-sm">
      <tbody>
        <tr>
          <th scope="row">Nome</th>
          <td>Mario Rossi</td>
        </tr>
        <tr>
          <th scope="row">Email</th>
          <td>mario@example.com</td>
        </tr>
      </tbody>
    </table>
  </div>
</div>
```

## 🎨 Stili e Comportamenti

### Responsive Tables
```scss
.table-responsive {
  overflow-x: auto;
  -webkit-overflow-scrolling: touch;

  @media (max-width: 768px) {
    .table {
      min-width: 600px;
    }
  }
}
```

### Chart Animations
```scss
.chart-container {
  position: relative;
  height: 300px;

  canvas {
    animation: fadeIn 0.5s ease;
  }
}
```

## 🔗 Collegamenti
- [Componenti Base](domain-02.md)
- [Form Avanzati](domain-01.md)
- [Accessibilità](domain-11.md)
- [Performance](domain-11.md)


---

## Fonte: `docs/design-system.md`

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
--app-text-xl: 1.25rem;
```

### 2. Colori
```css
/* Brand Colors */
--app-primary: #0EA5E9;
--app-secondary: #6366F1;
--app-accent: #EC4899;

/* Semantic Colors */
--app-success: #22C55E;
--app-warning: #F59E0B;
--app-error: #EF4444;
--app-info: #3B82F6;
```

### 3. Spaziatura
```css
/* Spacing Scale */
--so-spacing-xs: 0.5rem;
--so-spacing-sm: 0.75rem;
--so-spacing-md: 1rem;
--so-spacing-lg: 1.5rem;
--so-spacing-xl: 2rem;
```

## Componenti UI

### 1. Pulsanti
```php
<x-ui.button variant="primary">
    Azione Primaria
</x-ui.button>

<x-ui.button variant="secondary">
    Azione Secondaria
</x-ui.button>
```

### 2. Form
```php
<x-ui.form.input
    type="text"
    name="name"
    label="Nome"
    placeholder="Inserisci il nome"
/>

<x-ui.form.select
    name="type"
    label="Tipo"
    :options="$types"
/>
```

### 3. Card
```php
<x-ui.card>
    <x-slot name="header">
        Titolo Card
    </x-slot>

    Contenuto della card

    <x-slot name="footer">
        Footer della card
    </x-slot>
</x-ui.card>
```

## Layout

### 1. Grid System
```php
<x-ui.grid cols="1 md:2 lg:3" gap="4">
    <div>Colonna 1</div>
    <div>Colonna 2</div>
    <div>Colonna 3</div>
</x-ui.grid>
```

### 2. Container
```php
<x-ui.container size="md">
    Contenuto centrato con margini
</x-ui.container>
```

## Best Practices

1. **Coerenza**
   - Usare i componenti standard
   - Mantenere la palette colori
   - Seguire la scala tipografica

2. **Accessibilità**
   - Contrasto sufficiente
   - Focus visibile
   - Testo alternativo

3. **Responsive**
   - Mobile first
   - Breakpoint standard
   - Layout fluido

## Collegamenti Bidirezionali
- [README](domain-01.md)
- [Componenti](domain-05.md)
- [Layout](domain-09.md)

## Vedi Anche
- [Tailwind Config](../config/tailwind.config.js)
- [Theme Config](../config/theme.php)
- [Filament UI](../../Cms/docs/filament-components.md)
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
--app-text-xl: 1.25rem;
```

### 2. Colori
```css
/* Brand Colors */
--app-primary: #0EA5E9;
--app-secondary: #6366F1;
--app-accent: #EC4899;

/* Semantic Colors */
--app-success: #22C55E;
--app-warning: #F59E0B;
--app-error: #EF4444;
--app-info: #3B82F6;
```

### 3. Spaziatura
```css
/* Spacing Scale */
--so-spacing-xs: 0.5rem;
--so-spacing-sm: 0.75rem;
--so-spacing-md: 1rem;
--so-spacing-lg: 1.5rem;
--so-spacing-xl: 2rem;
```

## Componenti UI

### 1. Pulsanti
```php
<x-ui.button variant="primary">
    Azione Primaria
</x-ui.button>

<x-ui.button variant="secondary">
    Azione Secondaria
</x-ui.button>
```

### 2. Form
```php
<x-ui.form.input
    type="text"
    name="name"
    label="Nome"
    placeholder="Inserisci il nome"
/>

<x-ui.form.select
    name="type"
    label="Tipo"
    :options="$types"
/>
```

### 3. Card
```php
<x-ui.card>
    <x-slot name="header">
        Titolo Card
    </x-slot>

    Contenuto della card

    <x-slot name="footer">
        Footer della card
    </x-slot>
</x-ui.card>
```

## Layout

### 1. Grid System
```php
<x-ui.grid cols="1 md:2 lg:3" gap="4">
    <div>Colonna 1</div>
    <div>Colonna 2</div>
    <div>Colonna 3</div>
</x-ui.grid>
```

### 2. Container
```php
<x-ui.container size="md">
    Contenuto centrato con margini
</x-ui.container>
```

## Best Practices

1. **Coerenza**
   - Usare i componenti standard
   - Mantenere la palette colori
   - Seguire la scala tipografica

2. **Accessibilità**
   - Contrasto sufficiente
   - Focus visibile
   - Testo alternativo

3. **Responsive**
   - Mobile first
   - Breakpoint standard
   - Layout fluido

## Collegamenti Bidirezionali
- [README](domain-01.md)
- [Componenti](domain-05.md)
- [Layout](domain-09.md)

## Vedi Anche
- [Tailwind Config](../config/tailwind.config.js)
- [Theme Config](../config/theme.php)
- [Filament UI](../../Cms/project_docs/filament-components.md)
- [Filament UI](../../Cms/project_docs/filament-components.md)
- [Filament UI](../../Cms/project_docs/filament-components.md)


---

## Fonte: `docs/development/roadmap.md`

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
- [Best Practices](BEST-PRACTICES.md)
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
- [Documentazione UI](./README.md)
- [Guida Sviluppo](./DEVELOPMENT.md)
- [Best Practices](./BEST-PRACTICES.md)
- [Architettura](./ARCHITECTURE.md)

## Collegamenti tra versioni di roadmap.md
* [roadmap.md](bashscripts/docs/roadmap.md)
* [roadmap.md](docs/roadmap.md)
* [roadmap.md](../../../Gdpr/docs/roadmap.md)
* [roadmap.md](../../../Notify/docs/roadmap.md)
* [roadmap.md](../../../Xot/docs/roadmap.md)
* [roadmap.md](../../../Dental/docs/roadmap.md)
* [roadmap.md](../../../User/docs/roadmap.md)
* [roadmap.md](../../../UI/docs/roadmap.md)
* [roadmap.md](../../../Lang/docs/roadmap.md)
* [roadmap.md](../../../Job/docs/roadmap.md)
* [roadmap.md](../../../Media/docs/roadmap.md)
* [roadmap.md](../../../Tenant/docs/roadmap.md)
* [roadmap.md](../../../Activity/docs/roadmap.md)
* [roadmap.md](../../../Patient/docs/roadmap.md)
* [roadmap.md](../../../Cms/docs/roadmap.md)
* [roadmap.md](../../../../Themes/One/docs/roadmap.md)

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


---

## Fonte: `docs/development-workflow-rules.md`

# Development Workflow Rules - UI Module

**Date**: 2025-12-15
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
   ```

3. **PHPInsights Analysis**
   ```bash
   ./vendor/bin/phpinsights analyse path/to/modified/file.php --min-quality=80 --min-complexity=80 --min-architecture=80 --min-style=80
   ```

4. **Fix All Issues**
   - Fix PHPStan errors (level max compliance)
   - Fix PHPMD violations
   - Fix PHPInsights quality issues
   - Re-run checks until perfect

### Rule 2: Documentation Update Cycle
**AFTER CODE IS PERFECT**, you MUST:

1. **Update Module Documentation**
   - Study existing docs in `Modules/UI/docs/`
   - Update relevant documentation files
   - Add new documentation if needed
   - Ensure documentation reflects current implementation

2. **Update Theme Documentation**
   - Study docs in `Themes/*/docs/`
   - Update theme documentation if affected
   - Document UI/theme integration patterns

3. **Study and Learn**
   - Analyze what you learned from the fix
   - Document patterns and anti-patterns
   - Update best practices documentation

### Rule 3: Git Workflow
**AFTER DOCUMENTATION IS UPDATED**, you MUST:

1. **Stage Changes**
   ```bash
   git add path/to/modified/file.php
   git add path/to/updated/docs/
   ```

2. **Commit with Meaningful Message**
   ```bash
   git commit -m "fix: PSR-4 autoloading compliance for UI module

   - Fixed namespace declarations in UI/Filament/Forms/Components/
   - Separated mock classes into individual files
   - Updated documentation with analysis and patterns

   🤖 Generated with [Claude Code](https://claude.com/claude-code)

   Co-Authored-By: Claude Sonnet 4.5 <noreply@anthropic.com>"
   ```

3. **Push Changes**
   ```bash
   git push origin current-branch
   ```

### Rule 4: Memory and Rules Update
**AFTER SUCCESSFUL PUSH**, you MUST:

1. **Update Internal Rules**
   - Update your understanding of project patterns
   - Remember new anti-patterns to avoid
   - Internalize successful solutions

2. **Update Memory**
   - Remember this workflow for future tasks
   - Store successful patterns in memory
   - Learn from mistakes and corrections

## 📋 Checklist for Every Change

### Before Starting
- [ ] Understand the problem thoroughly
- [ ] Study relevant documentation
- [ ] Check existing patterns in codebase

### During Implementation
- [ ] Make minimal necessary changes
- [ ] Follow XotBase extension rules
- [ ] Maintain PHPStan level 10 compliance

### After Implementation
- [ ] Run PHPStan analysis
- [ ] Run PHPMD analysis
- [ ] Run PHPInsights analysis
- [ ] Fix all issues found
- [ ] Re-run checks until perfect

### Documentation Phase
- [ ] Update module docs
- [ ] Update theme docs if relevant
- [ ] Document what you learned
- [ ] Update patterns and best practices

### Git Phase
- [ ] Stage all changes
- [ ] Commit with descriptive message
- [ ] Push to remote

### Learning Phase
- [ ] Internalize the workflow
- [ ] Remember patterns and anti-patterns
- [ ] Update your rules and memories

## 🎯 Quality Standards

### PHPStan: Level Max Compliance
- Zero errors allowed
- Strict type checking
- Complete PHPDoc documentation
- No `mixed` types when avoidable

### PHPMD: Clean Code
- No code smells
- Reasonable complexity
- Good naming conventions
- No unused code

### PHPInsights: High Quality
- Minimum 80% quality score
- Minimum 80% architecture score
- Minimum 80% complexity score
- Minimum 80% style score

## 📚 Related Documentation

- [Xot Philosophy](../Xot/docs/philosophy-complete.md)
- [PSR-4 Autoloading Error Analysis](domain-10.md)
- [Development Guidelines](../../../docs/development/README.md)
- [Git Workflow](../../../docs/git-conflict-resolution/README.md)

## ⚠️ Consequences of Skipping Steps

### Skipping Code Quality Checks
- PHPStan errors in production
- Code smells and technical debt
- Reduced maintainability
- Violation of project standards

### Skipping Documentation
- Knowledge loss
- Difficult maintenance
- Poor onboarding for new developers
- Repeated mistakes

### Skipping Git Workflow
- Uncommitted changes lost
- No version history
- Difficult collaboration
- No backup of work

## 🔄 Continuous Improvement

### After Each Successful Implementation
1. **Review what worked well**
2. **Identify areas for improvement**
3. **Update this workflow document**
4. **Share learnings with team**

### Pattern Recognition
- Document successful patterns
- Document common anti-patterns
- Create reusable solutions
- Build knowledge base

---

**Remember**: This workflow is NOT optional. It is the foundation of quality software development in the Laraxot/PTVX ecosystem. Every change must go through this complete cycle to ensure maintainability, quality, and knowledge preservation.


---

## Fonte: `docs/dry-kiss-analysis-.md`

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
**KISS Level:** 🥇 **100% - PERFETTO!**

## 🎯 Esempio da Seguire

Il modulo UI è l'esempio **perfetto** di come dovrebbe essere un BaseModel quando non ha requirements specifici:

- ✅ Nessuna proprietà ridondante
- ✅ Nessun trait ridondante
- ✅ Nessun metodo ridondante
- ✅ Connection automatica da XotBaseModel

## 🔗 Collegamenti
[DRY/KISS Global](../../docs/DRY_KISS_ANALYSIS_2025-10-15.md)

---

**Conclusione:** 🏆 **GOLD STANDARD** per BaseModel minimali!


---

## Fonte: `docs/dry-kiss-analysis.md`

# 🐄 DRY & KISS Analysis - UI

**Data:** 2025-10-15 | **Status:** ✅

## 📊 Struttura
Models: 5 | Resources: 0 | Services: 1 | Actions: 5 | Docs: 233 🟡

## 🎯 Score: 7/10 🟢 **BUONO**

## ✅ ECCELLENTE
- BaseModel: **ESEMPIO PERFETTO** (15 LOC!) ⭐⭐⭐
- Component-focused ⭐
- Widgets ben strutturati ⭐

## ⚠️ MIGLIORAMENTI
1. **233 Docs**: Consolidare → 180

## 🚀 PIANO
Docs cleanup (1 sett)

**Status:** 🟢 OTTIMO, docs da consolidare


---

## Fonte: `docs/duplicate-methods-analysis.md`

# Analisi Metodi Duplicati - Modulo UI

**Data Generazione**: 2025-10-15 06:41:17
**Totale Gruppi di Duplicati**:

## Sommario Esecutivo

Questo documento identifica i metodi duplicati nel modulo **UI** che potrebbero beneficiare di refactoring.

### Statistiche

| Tipo Refactoring | Conteggio |
|------------------|----------:|
| **Trait** | 0 |
| **Base Class** | 0 |
| **Interface** | 2 |
| **Altro** | 0 |

## Dettaglio Metodi Duplicati

### 1. Metodo: `asset`

**Tipo Refactoring**: `Interface` | **Complessità**: 🟢 Low | **Confidenza**: ⚠️ 50%

**Trovato in  file2 file**:

- `Attachment::asset` - [Modules/Cms/app/Models/Attachment.php:186](Modules/Cms/app/Models/Attachment.php) (Modulo: Cms)
- `UIService::asset` - [Modules/UI/app/Services/UIService.php:11](Modules/UI/app/Services/UIService.php)

**Signature**:
```php
public function asset(): string
```

#### 📊 Analisi Refactoring

##### ✅ Vantaggi

- Riduzione duplicazione codice (2 occorrenze)
- Manutenibilità migliorata
- Consistenza tra moduli
- Contratto chiaro tra moduli
- Flessibilità implementativa

##### ⚠️ Rischi e Considerazioni

- Rischio basso, monitorare test
- Confidenza non ottimale - verificare manualmente
- Verificare compatibilità PHPStan Level Max

##### 💡 Raccomandazione

**Valutare attentamente** - Analizzare le implementazioni specifiche prima di procedere.

---

### 2. Metodo: `execute`

**Tipo Refactoring**: `Interface` | **Complessità**: 🟢 Low | **Confidenza**: ❌ 9%

**Trovato in  file62 file**:

- `CompletionAction::execute` - [Modules/AI/app/Actions/CompletionAction.php:18](Modules/AI/app/Actions/CompletionAction.php) (Modulo: AI)
- `BasicSentimentAnalyzer::execute` - [Modules/AI/app/Actions/SentimentAction.php:91](Modules/AI/app/Actions/SentimentAction.php) (Modulo: AI)
- `LogActivityAction::execute` - [Modules/Activity/app/Actions/LogActivityAction.php:31](Modules/Activity/app/Actions/LogActivityAction.php) (Modulo: Activity)
- `LogModelCreatedAction::execute` - [Modules/Activity/app/Actions/LogModelCreatedAction.php:28](Modules/Activity/app/Actions/LogModelCreatedAction.php) (Modulo: Activity)
- `LogModelDeletedAction::execute` - [Modules/Activity/app/Actions/LogModelDeletedAction.php:28](Modules/Activity/app/Actions/LogModelDeletedAction.php) (Modulo: Activity)
- `LogModelUpdatedAction::execute` - [Modules/Activity/app/Actions/LogModelUpdatedAction.php:28](Modules/Activity/app/Actions/LogModelUpdatedAction.php) (Modulo: Activity)
- `LogUserLoginAction::execute` - [Modules/Activity/app/Actions/LogUserLoginAction.php:26](Modules/Activity/app/Actions/LogUserLoginAction.php) (Modulo: Activity)
- `LogUserLogoutAction::execute` - [Modules/Activity/app/Actions/LogUserLogoutAction.php:26](Modules/Activity/app/Actions/LogUserLogoutAction.php) (Modulo: Activity)
- `ImportFromNewsApi::execute` - [Modules/Blog/app/Actions/ImportFromNewsApi.php:20](Modules/Blog/app/Actions/ImportFromNewsApi.php) (Modulo: Blog)
- `GetStyleClassAction::execute` - [Modules/Cms/app/Actions/GetStyleClassAction.php:15](Modules/Cms/app/Actions/GetStyleClassAction.php) (Modulo: Cms)
- `GetViewThemeByViewAction::execute` - [Modules/Cms/app/Actions/GetViewThemeByViewAction.php:13](Modules/Cms/app/Actions/GetViewThemeByViewAction.php) (Modulo: Cms)
- `SaveFooterConfigAction::execute` - [Modules/Cms/app/Actions/SaveFooterConfigAction.php:14](Modules/Cms/app/Actions/SaveFooterConfigAction.php) (Modulo: Cms)
- `SaveHeadernavConfigAction::execute` - [Modules/Cms/app/Actions/SaveHeadernavConfigAction.php:12](Modules/Cms/app/Actions/SaveHeadernavConfigAction.php) (Modulo: Cms)
- `ChangeStatus::execute` - [Modules/Fixcity/app/Actions/ChangeStatus.php:12](Modules/Fixcity/app/Actions/ChangeStatus.php) (Modulo: Fixcity)
- `GenerateTicketsAction::execute` - [Modules/Fixcity/app/Actions/GenerateTicketsAction.php:24](Modules/Fixcity/app/Actions/GenerateTicketsAction.php) (Modulo: Fixcity)
- `CalculateDistanceAction::execute` - [Modules/Geo/app/Actions/CalculateDistanceAction.php:47](Modules/Geo/app/Actions/CalculateDistanceAction.php) (Modulo: Geo)
- `ClusterLocationsAction::execute` - [Modules/Geo/app/Actions/ClusterLocationsAction.php:25](Modules/Geo/app/Actions/ClusterLocationsAction.php) (Modulo: Geo)
- `FilterCoordinatesAction::execute` - [Modules/Geo/app/Actions/FilterCoordinatesAction.php:29](Modules/Geo/app/Actions/FilterCoordinatesAction.php) (Modulo: Geo)
- `FilterCoordinatesInRadius::execute` - [Modules/Geo/app/Actions/FilterCoordinatesInRadius.php:15](Modules/Geo/app/Actions/FilterCoordinatesInRadius.php) (Modulo: Geo)
- `FilterCoordinatesInRadiusAction::execute` - [Modules/Geo/app/Actions/FilterCoordinatesInRadiusAction.php:31](Modules/Geo/app/Actions/FilterCoordinatesInRadiusAction.php) (Modulo: Geo)
- `FormatCoordinatesAction::execute` - [Modules/Geo/app/Actions/FormatCoordinatesAction.php:11](Modules/Geo/app/Actions/FormatCoordinatesAction.php) (Modulo: Geo)
- `GetAddressDataFromFullAddressAction::execute` - [Modules/Geo/app/Actions/GetAddressDataFromFullAddressAction.php:36](Modules/Geo/app/Actions/GetAddressDataFromFullAddressAction.php) (Modulo: Geo)
- `GetBoundingBoxAction::execute` - [Modules/Geo/app/Actions/GetBoundingBoxAction.php:12](Modules/Geo/app/Actions/GetBoundingBoxAction.php) (Modulo: Geo)
- `GetCoordinatesAction::execute` - [Modules/Geo/app/Actions/GetCoordinatesAction.php:23](Modules/Geo/app/Actions/GetCoordinatesAction.php) (Modulo: Geo)
- `GetCoordinatesByAddressAction::execute` - [Modules/Geo/app/Actions/GetCoordinatesByAddressAction.php:13](Modules/Geo/app/Actions/GetCoordinatesByAddressAction.php) (Modulo: Geo)
- `OptimizeRouteAction::execute` - [Modules/Geo/app/Actions/OptimizeRouteAction.php:25](Modules/Geo/app/Actions/OptimizeRouteAction.php) (Modulo: Geo)
- `UpdateCoordinatesAction::execute` - [Modules/Geo/app/Actions/UpdateCoordinatesAction.php:24](Modules/Geo/app/Actions/UpdateCoordinatesAction.php) (Modulo: Geo)
- `ValidateCoordinatesAction::execute` - [Modules/Geo/app/Actions/ValidateCoordinatesAction.php:9](Modules/Geo/app/Actions/ValidateCoordinatesAction.php) (Modulo: Geo)
- `DummyAction::execute` - [Modules/Job/app/Actions/DummyAction.php:16](Modules/Job/app/Actions/DummyAction.php) (Modulo: Job)
- `ExecuteTaskAction::execute` - [Modules/Job/app/Actions/ExecuteTaskAction.php:12](Modules/Job/app/Actions/ExecuteTaskAction.php) (Modulo: Job)
- `GetTaskCommandsAction::execute` - [Modules/Job/app/Actions/GetTaskCommandsAction.php:16](Modules/Job/app/Actions/GetTaskCommandsAction.php) (Modulo: Job)
- `GetTaskFrequenciesAction::execute` - [Modules/Job/app/Actions/GetTaskFrequenciesAction.php:17](Modules/Job/app/Actions/GetTaskFrequenciesAction.php) (Modulo: Job)
- `GetAllModuleTranslationAction::execute` - [Modules/Lang/app/Actions/GetAllModuleTranslationAction.php:20](Modules/Lang/app/Actions/GetAllModuleTranslationAction.php) (Modulo: Lang)
- `GetAllTranslationAction::execute` - [Modules/Lang/app/Actions/GetAllTranslationAction.php:20](Modules/Lang/app/Actions/GetAllTranslationAction.php) (Modulo: Lang)
- `GetTransPathAction::execute` - [Modules/Lang/app/Actions/GetTransPathAction.php:20](Modules/Lang/app/Actions/GetTransPathAction.php) (Modulo: Lang)
- `PublishTranslationAction::execute` - [Modules/Lang/app/Actions/PublishTranslationAction.php:21](Modules/Lang/app/Actions/PublishTranslationAction.php) (Modulo: Lang)
- `ReadTranslationFileAction::execute` - [Modules/Lang/app/Actions/ReadTranslationFileAction.php:22](Modules/Lang/app/Actions/ReadTranslationFileAction.php) (Modulo: Lang)
- `SaveTransAction::execute` - [Modules/Lang/app/Actions/SaveTransAction.php:21](Modules/Lang/app/Actions/SaveTransAction.php) (Modulo: Lang)
- `SyncTranslationsAction::execute` - [Modules/Lang/app/Actions/SyncTranslationsAction.php:23](Modules/Lang/app/Actions/SyncTranslationsAction.php) (Modulo: Lang)
- `TransArrayAction::execute` - [Modules/Lang/app/Actions/TransArrayAction.php:25](Modules/Lang/app/Actions/TransArrayAction.php) (Modulo: Lang)
- `TransCollectionAction::execute` - [Modules/Lang/app/Actions/TransCollectionAction.php:26](Modules/Lang/app/Actions/TransCollectionAction.php) (Modulo: Lang)
- `WriteTranslationFileAction::execute` - [Modules/Lang/app/Actions/WriteTranslationFileAction.php:29](Modules/Lang/app/Actions/WriteTranslationFileAction.php) (Modulo: Lang)
- `GetAttachmentsSchemaAction::execute` - [Modules/Media/app/Actions/GetAttachmentsSchemaAction.php:36](Modules/Media/app/Actions/GetAttachmentsSchemaAction.php) (Modulo: Media)
- `SaveAttachmentsAction::execute` - [Modules/Media/app/Actions/SaveAttachmentsAction.php:17](Modules/Media/app/Actions/SaveAttachmentsAction.php) (Modulo: Media)
- `BuildMailMessageAction::execute` - [Modules/Notify/app/Actions/BuildMailMessageAction.php:21](Modules/Notify/app/Actions/BuildMailMessageAction.php) (Modulo: Notify)
- `EsendexSendAction::execute` - [Modules/Notify/app/Actions/EsendexSendAction.php:31](Modules/Notify/app/Actions/EsendexSendAction.php) (Modulo: Notify)
- `NetfunSendAction::execute` - [Modules/Notify/app/Actions/NetfunSendAction.php:40](Modules/Notify/app/Actions/NetfunSendAction.php) (Modulo: Notify)
- `SendAppointmentNotificationAction::execute` - [Modules/Notify/app/Actions/SendAppointmentNotificationAction.php:31](Modules/Notify/app/Actions/SendAppointmentNotificationAction.php) (Modulo: Notify)
- `SendNotificationAction::execute` - [Modules/Notify/app/Actions/SendNotificationAction.php:34](Modules/Notify/app/Actions/SendNotificationAction.php) (Modulo: Notify)
- `SmtpMailSendAction::execute` - [Modules/Notify/app/Actions/SmtpMailSendAction.php:16](Modules/Notify/app/Actions/SmtpMailSendAction.php) (Modulo: Notify)
- `GetTenantNameAction::execute` - [Modules/Tenant/app/Actions/GetTenantNameAction.php:23](Modules/Tenant/app/Actions/GetTenantNameAction.php) (Modulo: Tenant)
- `GetUserDataAction::execute` - [Modules/UI/app/Actions/GetUserDataAction.php:14](Modules/UI/app/Actions/GetUserDataAction.php)
- `GetCurrentDeviceAction::execute` - [Modules/User/app/Actions/GetCurrentDeviceAction.php:25](Modules/User/app/Actions/GetCurrentDeviceAction.php) (Modulo: User)
- `ExecuteArtisanCommandAction::execute` - [Modules/Xot/app/Actions/ExecuteArtisanCommandAction.php:50](Modules/Xot/app/Actions/ExecuteArtisanCommandAction.php) (Modulo: Xot)
- `GeneratePdfAction::execute` - [Modules/Xot/app/Actions/GeneratePdfAction.php:14](Modules/Xot/app/Actions/GeneratePdfAction.php) (Modulo: Xot)
- `GetModelByModelTypeAction::execute` - [Modules/Xot/app/Actions/GetModelByModelTypeAction.php:23](Modules/Xot/app/Actions/GetModelByModelTypeAction.php) (Modulo: Xot)
- `GetModelClassByModelTypeAction::execute` - [Modules/Xot/app/Actions/GetModelClassByModelTypeAction.php:22](Modules/Xot/app/Actions/GetModelClassByModelTypeAction.php) (Modulo: Xot)
- `GetModelTypeByModelAction::execute` - [Modules/Xot/app/Actions/GetModelTypeByModelAction.php:22](Modules/Xot/app/Actions/GetModelTypeByModelAction.php) (Modulo: Xot)
- `GetTransKeyAction::execute` - [Modules/Xot/app/Actions/GetTransKeyAction.php:20](Modules/Xot/app/Actions/GetTransKeyAction.php) (Modulo: Xot)
- `GetViewAction::execute` - [Modules/Xot/app/Actions/GetViewAction.php:25](Modules/Xot/app/Actions/GetViewAction.php) (Modulo: Xot)
- `GetViewByClassAction::execute` - [Modules/Xot/app/Actions/GetViewByClassAction.php:27](Modules/Xot/app/Actions/GetViewByClassAction.php) (Modulo: Xot)
- `ParsePrintPageStringAction::execute` - [Modules/Xot/app/Actions/ParsePrintPageStringAction.php:28](Modules/Xot/app/Actions/ParsePrintPageStringAction.php) (Modulo: Xot)

**Signature**:
```php
public function execute(string $prompt): CompletionData
```

#### 📊 Analisi Refactoring

##### ✅ Vantaggi

- Riduzione duplicazione codice (62 occorrenze)
- Manutenibilità migliorata
- Consistenza tra moduli
- Contratto chiaro tra moduli
- Flessibilità implementativa

##### ⚠️ Rischi e Considerazioni

- Rischio basso, monitorare test
- Confidenza non ottimale - verificare manualmente
- Verificare compatibilità PHPStan Level Max

##### 💡 Raccomandazione

**Analisi manuale richiesta** - Le differenze tra le implementazioni potrebbero essere significative.

---

---

## Legenda

### Tipo di Refactoring

- **Trait**: Metodi con implementazione identica o molto simile
- **Base Class**: Metodi con logica comune ma implementazioni variabili
- **Interface**: Metodi con stessa signature ma implementazioni diverse
- **Pattern**: Metodi che seguono pattern simili ma richiedono analisi più approfondita

### Complessità di Refactoring

- **Low**: Refactoring semplice, basso rischio
- **Medium**: Refactoring moderato, richiede test accurati
- **High**: Refactoring complesso, richiede analisi approfondita

### Percentuale di Confidenza

Indica quanto è probabile che il refactoring sia vantaggioso:
- **90-100%**: Altamente raccomandato
- **70-89%**: Raccomandato
- **50-69%**: Valutare caso per caso
- **< 50%**: Richiede analisi dettagliata


---

## Fonte: `docs/eloquent-isset-vs-property-exists.md`

# Eloquent: isset() vs property_exists()

## Regola Fondamentale

**MAI usare `property_exists()` con Eloquent Model**

**SEMPRE usare `isset()` per magic properties**

## Perché

Eloquent Model usa `__get()` e `__isset()` magic methods per accedere agli attributi del database.

Gli attributi NON sono proprietà PHP reali dichiarate nella classe.

## Pattern Corretti nel Modulo UI

### IconStateColumn.php

```php
// ✅ CORRETTO - Usa isset()
if (isset($record->state)
    && is_object($record->state)
    && method_exists($record->state, 'transitionTo')) {
    $record->state->transitionTo($state, $message);
}

// ❌ SBAGLIATO - Non funziona
if (property_exists($record, 'state')) {
    // Mai eseguito!
}
```

### SelectStateColumn.php

```php
// ✅ CORRETTO - isset() per magic properties
if (isset($state->{$name})) {
    $stateValue = $state->{$name};
}

// ✅ CORRETTO - isset() per record state
if (isset($record->state)
    && is_object($record->state)
    && method_exists($record->state, 'transitionTo')) {
    $record->state->transitionTo($state, $message);
}
```

### IconStateSplitColumn.php

```php
// ✅ CORRETTO - isset() per state access
if (isset($record->state) && is_object($record->state)) {
    if (method_exists($record->state, 'canTransitionTo')) {
        return $record->state->canTransitionTo($stateClass);
    }
}
```

### UserCalendarWidget.php

```php
// ✅ CORRETTO - Type checking con is_object e method_exists
if (is_object($modelInstance) && method_exists($modelInstance, 'getModel')) {
    $modelResult = $modelInstance->getModel();
}

// Per Eloquent models:
if (isset($model->attribute)) {
    $value = $model->attribute;
}
```

## Quick Reference

| File | Linea | Pattern |
|------|-------|---------|
| IconStateColumn.php | 141 | `isset($record->state)` ✅ |
| IconStateColumn.php | 214 | `isset($record->state)` ✅ |
| SelectStateColumn.php | 42 | `isset($state->{$name})` ✅ |
| SelectStateColumn.php | 67 | `isset($record->state)` ✅ |
| IconStateSplitColumn.php | 99 | `isset($record->state)` ✅ |
| IconStateSplitColumn.php | 214 | `isset($record->state)` ✅ |

## PHPStan Level 10

Tutti i file del modulo UI sono PHPStan Level 10 compliant usando `isset()`.

## See Also

- `Modules/Xot/docs/eloquent-magic-properties-rule.md` - Guida completa
- `Modules/Xot/docs/eloquent-properties-best-practices.md` - Best practices

---

**Ultimo aggiornamento**: 2025-01-06
**Status**: ✅ PHPStan Level 10 - 0 Errors


---

## Fonte: `docs/eloquent-properties-isset-vs-property-exists.md`

# Eloquent Properties: isset() vs property_exists() - Guida Completa

## 🚨 Regola Critica

**MAI usare `property_exists()` con i modelli Eloquent**. Utilizzare SEMPRE `isset()` perché gli attributi Eloquent sono magici.

## Perché property_exists() non funziona

I modelli Eloquent utilizzano il pattern delle proprietà magiche:
- I campi del database sono accessibili tramite `__get()` e `__set()`
- NON sono proprietà PHP reali della classe
- `property_exists()` controlla solo le proprietà reali della classe, NON gli attributi magici
- `property_exists()` restituisce sempre `false` per i campi del database

## Soluzione Corretta: isset()

`isset()` rispetta il magic method `__isset()` implementato da Eloquent, quindi funziona correttamente con gli attributi magici.

## Esempi Pratici

### ❌ SBAGLIATO
```php
// property_exists() non funziona con attributi magici
if (property_exists($model, 'email')) {
    $email = $model->email; // Questa condizione è SEMPRE false
}
```

### ✅ CORRETTO
```php
// isset() rispetta __isset() per attributi magici
if (isset($model->email)) {
    $email = $model->email; // Funziona correttamente
}

// Ancora meglio: usare getAttribute() per accesso diretto
$email = $model->getAttribute('email');
if ($email !== null) {
    // Usa $email
}
```

## Pattern nel Modulo UI

Nel modulo UI, questa regola è stata applicata in:

- `IconStateSplitColumn.php`: Uso di `isset($record->id)` invece di `property_exists()`
- `IconStateColumn.php`: Uso di `isset($record->state)` invece di `property_exists()`
- `UserCalendarWidget.php`: Type narrowing corretto per attributi magici

## Alternative Corrette

### 1. Verificare Attributi del Modello
```php
// ✅ Verificare se un attributo esiste nel modello
if ($model->hasAttribute('field_name')) {
    // logica corretta
}

// ✅ Verificare se un campo è fillable
if ($model->isFillable('field_name')) {
    // logica corretta per campi modificabili
}

// ✅ Verificare se un attributo è stato impostato
if (isset($model->field_name)) {
    // verifica se l'attributo ha un valore
}

// ✅ Verificare se un attributo non è null
if (!is_null($model->field_name)) {
    // verifica valore non null
}
```

### 2. Verificare Struttura Database
```php
use Illuminate\Support\Facades\Schema;

// ✅ Verificare se una colonna esiste nella tabella
if (Schema::hasColumn($model->getTable(), 'field_name')) {
    // verifica struttura database
}

// ✅ Ottenere tutte le colonne di una tabella
$columns = Schema::getColumnListing($model->getTable());
if (in_array('field_name', $columns)) {
    // verifica presenza colonna
}
```

### 3. Verificare Cast e Configurazioni
```php
// ✅ Verificare se un attributo è nel cast
if (array_key_exists('field_name', $model->getCasts())) {
    // verifica configurazione cast
}

// ✅ Verificare se una relazione esiste
if (method_exists($model, 'relationshipName')) {
    // verifica esistenza relazione
}
```

## Pattern di Migrazione

### Prima (Codice Errato)
```php
foreach ($fields as $field => $value) {
    if (property_exists($model, $field)) {
        $model->$field = $value;
    }
}
```

### Dopo (Codice Corretto)
```php
foreach ($fields as $field => $value) {
    if ($model->isFillable($field)) {
        $model->$field = $value;
    }
}
// OPPURE per verifiche più rigorose
foreach ($fields as $field => $value) {
    if (Schema::hasColumn($model->getTable(), $field)) {
        $model->$field = $value;
    }
}
```

## Eccezione

`property_exists()` è OK **SOLO** per classi PHP normali (non Eloquent):

```php
// ✅ OK - DTO/Value Object
class UserData
{
    public function __construct(
        public string $name,
        public string $email
    ) {}
}

if (property_exists($data, 'email')) { // ✅ OK
    echo $data->email;
}

// ❌ MAI con Eloquent
if (property_exists($model, 'email')) { // ❌ NON funziona
    echo $model->email;
}
```

## Checklist Review

Prima di commit, verifica:

- [ ] Nessun `property_exists()` su Model
- [ ] Usa `isset()` per attributi Eloquent
- [ ] Usa `hasAttribute()` per check espliciti
- [ ] Usa `relationLoaded()` per relazioni
- [ ] PHPStan Level 10 passa senza errori

## Documentazione Completa

- **Guida Master**: [Xot: Eloquent Models Critical Rules](../../Xot/docs/eloquent-models-critical-rules.md)
- **Cast Actions**: [Xot: Cast Actions](../../Xot/docs/cast-actions.md)
- **Best Practices**: [Xot: Eloquent Properties Best Practices](../../Xot/docs/eloquent-properties-best-practices.md)

## Risorse

- [Laravel Eloquent](https://laravel.com/docs/eloquent)
- [PHP Magic Methods](https://www.php.net/manual/en/language.oop5.magic.php)
- [PHPStan](https://phpstan.org/)

## Mantra

> "Eloquent attributes are magic, not properties.
> isset() respects __isset(), property_exists() doesn't.
> Always isset(). Never property_exists()."

---

**Progetto**: base_<nome progetto>_fila4_mono
**PHPStan**: Level 10
**Status**: ✅ 0 Errors
**Ultimo aggiornamento**: 2025-01-06


---

## Fonte: `docs/enum-transclass-implementation.md`

# Implementazione transClass() negli Enum del Modulo UI

## Principio Fondamentale per il Modulo UI
**Tutti gli enum del modulo UI DEVONO utilizzare il metodo `transClass()` per gestire le traduzioni invece di chiamate dirette a `__()` o `trans()`.**

## TableLayoutEnum - Implementazione Corretta

### Pattern CORRETTO
```php
public function getLabel(): string
{
    return $this->transClass(self::class, $this->value.'.label');
}

public function getColor(): string
{
    return $this->transClass(self::class, $this->value.'.color');
}

public function getIcon(): string
{
    return $this->transClass(self::class, $this->value.'.icon');
}

public function getDescription(): string
{
    return $this->transClass(self::class, $this->value.'.description');
}

public function getTooltip(): string
{
    return $this->transClass(self::class, $this->value.'.tooltip');
}

public function getHelperText(): string
{
    return $this->transClass(self::class, $this->value.'.helper_text');
}
```

### Anti-Pattern VIETATO (quello che c'era prima)
```php
// ❌ ERRORE: Match statement con traduzioni hardcoded
public function getLabel(): string
{
    return match ($this) {
        self::LIST => __('ui::table-layout.list.label'),
        self::GRID => __('ui::table-layout.grid.label'),
    };
}
```

## File di Traduzione per TableLayoutEnum

### Struttura Richiesta
```php
// Modules/UI/lang/it/table-layout-enum.php
return [
    'list' => [
        'label' => 'Lista',
        'color' => 'primary',
        'icon' => 'heroicon-o-list-bullet',
        'description' => 'Layout a lista tradizionale con righe di tabella',
        'tooltip' => 'Visualizza i dati in formato tabella strutturata',
        'helper_text' => 'Ideale per visualizzare molti dati in modo organizzato',
    ],
    'grid' => [
        'label' => 'Griglia',
        'color' => 'secondary',
        'icon' => 'heroicon-o-squares-2x2',
        'description' => 'Layout a griglia responsive con card',
        'tooltip' => 'Visualizza i dati in formato card responsive',
        'helper_text' => 'Ideale per visualizzare pochi dati con focus visivo',
    ],
];
```

## Vantaggi per il Modulo UI

### 1. Consistenza
- Pattern uniforme per tutti gli enum UI
- Gestione centralizzata delle traduzioni
- Facile manutenzione e aggiornamento

### 2. Scalabilità
- Aggiunta automatica di nuove lingue
- Supporto per nuove proprietà senza modificare il codice
- Override semplice delle traduzioni

### 3. Type Safety
- Controllo automatico delle chiavi di traduzione
- Errori chiari se mancano traduzioni
- Intellisense migliorato negli IDE

## Altri Enum del Modulo UI da Convertire

### Audit Necessario
1. Verificare tutti gli enum nel modulo UI
2. Convertire tutti i metodi di traduzione a `transClass()`
3. Creare i file di traduzione appropriati
4. Testare che le traduzioni funzionino

### Pattern da Cercare
```bash
# Cercare enum con metodi di traduzione hardcoded
grep -r "return match" Modules/UI/app/Enums/
grep -r "__(" Modules/UI/app/Enums/
grep -r "return match" Modules/UI/app/Enums/
grep -r "__(" Modules/UI/app/Enums/
grep -r "return match" Modules/UI/app/Enums/
grep -r "__(" Modules/UI/app/Enums/
grep -r "return match" Modules/UI/app/Enums/
grep -r "__(" Modules/UI/app/Enums/
grep -r "return match" Modules/UI/app/Enums/
grep -r "__(" Modules/UI/app/Enums/
grep -r "return match" Modules/UI/app/Enums/
grep -r "__(" Modules/UI/app/Enums/
```

## Filosofia del Modulo UI
- **Filosofia**: "L'interfaccia utente deve essere cristallina come le sue traduzioni"
- **Politica**: "Non avrai traduzioni hardcoded negli enum UI"
- **Religione**: "transClass() è la via della salvezza UI"
- **Zen**: "Un enum UI che si traduce è un'interfaccia in pace"

## Implementazione Immediata Richiesta
1. **Correggere** `TableLayoutEnum.php` con il pattern `transClass()`
2. **Creare** il file di traduzione `table-layout-enum.php`
3. **Testare** che le traduzioni funzionino correttamente
4. **Documentare** la correzione

## Regola d'Oro per il Modulo UI
**"Ogni enum del modulo UI DEVE utilizzare transClass() per TUTTE le sue proprietà traducibili."**

## Collegamenti
- [../../../../docs/enum-transclass-rule.md](../../../../docs/enum-transclass-rule.md)
- [../filament/no-label-rule.md](../filament/no-label-rule.md)
- [../clean-code/no-obvious-comments.md](../clean-code/no-obvious-comments.md)

*Ultimo aggiornamento: 2025-08-04*


---

## Fonte: `docs/examples/inline-date-picker-usage.md`

# Esempi di Utilizzo di InlineDatePicker

## Esempio 1: Prenotazione Appuntamenti Medici

```php
<?php

declare(strict_types=1);

namespace Modules\<nome progetto>\Filament\Forms;

use Modules\UI\Filament\Forms\Components\InlineDatePicker;
use Modules\<nome progetto>\Models\Appointment;
use Carbon\Carbon;

class AppointmentBookingForm
{
    public function getDatePickerSchema(): array
    {
        return [
            InlineDatePicker::make('appointment_date')
                ->enabledDates(function () {
                    // Solo giorni feriali dei prossimi 30 giorni
                    $availableDates = [];
                    $start = Carbon::today();
                    $end = Carbon::today()->addDays(30);

                    while ($start <= $end) {
                        if ($start->isWeekday()) {
                            $availableDates[] = $start->format('Y-m-d');
                        }
                        $start->addDay();
                    }

                    return $availableDates;
                })
                ->calendarConfig([
                    'locale' => 'it',
                    'firstDayOfWeek' => 1,
                ])
                ->afterStateUpdated(function ($state, Set $set) {
                    // Reset orario quando cambia la data
                    $set('appointment_time', null);

                    // Carica orari disponibili per la data selezionata
                    $this->loadAvailableTimeSlots($state);
                })
                ->required(),
        ];
    }
}
```

## Esempio 2: Selezione Date Evento

```php
<?php

declare(strict_types=1);

namespace Modules\Events\Filament\Forms;

use Modules\UI\Filament\Forms\Components\InlineDatePicker;
use Modules\Events\Models\Event;

class EventSchedulingForm
{
    public function getDatePickerSchema(): array
    {
        return [
            InlineDatePicker::make('event_date')
                ->enabledDates(function () {
                    // Date specifiche configurate dall'amministratore
                    return Event::query()
                        ->where('is_available', true)
                        ->where('date', '>=', now())
                        ->pluck('date')
                        ->map(fn($date) => $date->format('Y-m-d'))
                        ->toArray();
                })
                ->calendarConfig([
                    'locale' => 'it',
                    'firstDayOfWeek' => 1,
                    'numberOfMonths' => 2, // Mostra due mesi
                ])
                ->afterStateUpdated(function ($state) {
                    // Log della selezione per analytics
                    \Log::info('Event date selected', [
                        'date' => $state,
                        'user' => auth()->id(),
                        'timestamp' => now(),
                    ]);
                })
                ->required(),
        ];
    }
}
```

## Esempio 3: Sistema di Prenotazione con Restrizioni Avanzate

```php
<?php

declare(strict_types=1);

namespace Modules\Bookings\Filament\Forms;

use Modules\UI\Filament\Forms\Components\InlineDatePicker;
use Modules\Bookings\Services\AvailabilityService;
use Carbon\Carbon;

class AdvancedBookingForm
{
    public function __construct(
        private AvailabilityService $availabilityService
    ) {}

    public function getDatePickerSchema(): array
    {
        return [
            InlineDatePicker::make('booking_date')
                ->enabledDates(function (Get $get) {
                    $serviceId = $get('service_id');
                    $locationId = $get('location_id');

                    if (!$serviceId || !$locationId) {
                        return [];
                    }

                    // Logica avanzata per date disponibili
                    return $this->availabilityService->getAvailableDates(
                        serviceId: $serviceId,
                        locationId: $locationId,
                        startDate: Carbon::today(),
                        endDate: Carbon::today()->addMonths(3)
                    );
                })
                ->calendarConfig([
                    'locale' => 'it',
                    'firstDayOfWeek' => 1,
                ])
                ->afterStateUpdated(function ($state, Set $set, Get $get) {
                    if (!$state) return;

                    // Reset campi dipendenti
                    $set('booking_time', null);
                    $set('duration', null);

                    // Calcola durata massima per la data
                    $maxDuration = $this->availabilityService->getMaxDuration(
                        date: $state,
                        serviceId: $get('service_id'),
                        locationId: $get('location_id')
                    );

                    $set('max_duration', $maxDuration);
                })
                ->visible(fn (Get $get) => $get('service_id') && $get('location_id'))
                ->required(),
        ];
    }
}
```

## Esempio 4: Integrazione con Wizard Multi-Step

```php
<?php

declare(strict_types=1);

namespace Modules\Wizards\Filament\Forms;

use Modules\UI\Filament\Forms\Components\InlineDatePicker;
use Filament\Forms\Components\Wizard;

class MultiStepWizardForm
{
    public function getWizardSchema(): array
    {
        return [
            Wizard::make([
                Wizard\Step::make('service_selection')
                    ->label('Selezione Servizio')
                    ->schema([
                        // ... altri componenti
                    ]),

                Wizard\Step::make('date_selection')
                    ->label('Selezione Data')
                    ->schema([
                        InlineDatePicker::make('appointment_date')
                            ->enabledDates(function (Get $get) {
                                $serviceType = $get('service_type');

                                // Date diverse per tipologia di servizio
                                return match($serviceType) {
                                    'urgent' => $this->getUrgentDates(),
                                    'standard' => $this->getStandardDates(),
                                    'premium' => $this->getPremiumDates(),
                                    default => [],
                                };
                            })
                            ->calendarConfig([
                                'locale' => 'it',
                                'firstDayOfWeek' => 1,
                            ])
                            ->live()
                            ->required(),
                    ]),

                Wizard\Step::make('confirmation')
                    ->label('Conferma')
                    ->schema([
                        // ... conferma dettagli
                    ]),
            ])
        ];
    }

    private function getUrgentDates(): array
    {
        // Solo i prossimi 7 giorni (giorni feriali)
        $dates = [];
        $start = Carbon::today();

        for ($i = 0; $i < 7; $i++) {
            if ($start->isWeekday()) {
                $dates[] = $start->format('Y-m-d');
            }
            $start->addDay();
        }

        return $dates;
    }

    private function getStandardDates(): array
    {
        // Prossime 4 settimane (solo giorni feriali)
        $dates = [];
        $start = Carbon::today();
        $end = Carbon::today()->addWeeks(4);

        while ($start <= $end) {
            if ($start->isWeekday()) {
                $dates[] = $start->format('Y-m-d');
            }
            $start->addDay();
        }

        return $dates;
    }

    private function getPremiumDates(): array
    {
        // Tutti i giorni dei prossimi 3 mesi
        $dates = [];
        $start = Carbon::today();
        $end = Carbon::today()->addMonths(3);

        while ($start <= $end) {
            $dates[] = $start->format('Y-m-d');
            $start->addDay();
        }

        return $dates;
    }
}
```

## Esempio 5: Personalizzazione Avanzata con Stati Speciali

```php
<?php

declare(strict_types=1);

namespace Modules\CustomCalendar\Filament\Forms;

use Modules\UI\Filament\Forms\Components\InlineDatePicker;
use Modules\CustomCalendar\Models\SpecialDate;

class CustomCalendarForm
{
    public function getAdvancedDatePickerSchema(): array
    {
        return [
            InlineDatePicker::make('special_date')
                ->enabledDates(function () {
                    // Date con stati speciali
                    return SpecialDate::query()
                        ->where('is_active', true)
                        ->where('date', '>=', now())
                        ->get()
                        ->map(function ($specialDate) {
                            return [
                                'date' => $specialDate->date->format('Y-m-d'),
                                'type' => $specialDate->type,
                                'priority' => $specialDate->priority,
                                'metadata' => $specialDate->metadata,
                            ];
                        })
                        ->pluck('date')
                        ->toArray();
                })
                ->calendarConfig([
                    'locale' => 'it',
                    'firstDayOfWeek' => 1,
                    'customClasses' => [
                        'special-holiday' => fn($date) => $this->isHoliday($date),
                        'high-demand' => fn($date) => $this->isHighDemand($date),
                        'premium-only' => fn($date) => $this->isPremiumOnly($date),
                    ],
                ])
                ->afterStateUpdated(function ($state) {
                    // Carica metadati per la data selezionata
                    $specialDate = SpecialDate::whereDate('date', $state)->first();

                    if ($specialDate) {
                        $this->selectedDateMetadata = $specialDate->metadata;
                        $this->selectedDateType = $specialDate->type;
                    }
                })
                ->required(),
        ];
    }

    private function isHoliday(string $date): bool
    {
        return SpecialDate::whereDate('date', $date)
            ->where('type', 'holiday')
            ->exists();
    }

    private function isHighDemand(string $date): bool
    {
        return SpecialDate::whereDate('date', $date)
            ->where('priority', 'high')
            ->exists();
    }

    private function isPremiumOnly(string $date): bool
    {
        return SpecialDate::whereDate('date', $date)
            ->where('type', 'premium_only')
            ->exists();
    }
}
```

## Esempio 6: Testing del Componente

```php
<?php

declare(strict_types=1);

namespace Tests\Feature\UI\Components;

use Tests\TestCase;
use Livewire\Livewire;
use Modules\UI\Filament\Forms\Components\InlineDatePicker;
use Carbon\Carbon;

class InlineDatePickerTest extends TestCase
{
    /** @test */
    public function it_renders_with_enabled_dates(): void
    {
        $enabledDates = [
            Carbon::today()->format('Y-m-d'),
            Carbon::tomorrow()->format('Y-m-d'),
        ];

        $component = InlineDatePicker::make('test_date')
            ->enabledDates($enabledDates);

        $this->assertEquals($enabledDates, $component->getEnabledDates());
    }

    /** @test */
    public function it_validates_date_selection(): void
    {
        $enabledDates = [Carbon::today()->format('Y-m-d')];

        Livewire::test(TestFormComponent::class)
            ->assertFormFieldExists('test_date')
            ->fillForm([
                'test_date' => Carbon::yesterday()->format('Y-m-d'), // Data non abilitata
            ])
            ->assertHasFormErrors(['test_date']);
    }

    /** @test */
    public function it_generates_correct_month_grid(): void
    {
        $component = InlineDatePicker::make('test_date');
        $grid = $component->generateMonthGrid(2025, 1);

        $this->assertArrayHasKey('year', $grid);
        $this->assertArrayHasKey('month', $grid);
        $this->assertArrayHasKey('days', $grid);
        $this->assertEquals(2025, $grid['year']);
        $this->assertEquals(1, $grid['month']);
        $this->assertIsArray($grid['days']);
    }
}
```

## Best Practice per l'Utilizzo

### 1. Performance
- Utilizzare closure per date dinamiche solo quando necessario
- Implementare caching per calcoli costosi di disponibilità
- Limitare il numero di date abilitate (max 1000)

### 2. UX/UI
- Fornire feedback visivo per stati speciali
- Implementare loading states per operazioni asincrone
- Utilizzare tooltip per informazioni aggiuntive

### 3. Accessibilità
- Testare con screen reader
- Verificare navigazione da tastiera
- Implementare ARIA labels appropriati

### 4. Testing
- Testare tutti i percorsi di navigazione
- Verificare comportamento con date edge case
- Implementare test di regressione per fix di bug

---

*Ultima modifica: Gennaio 2025*
*Versione: 1.0.0*


---

## Fonte: `docs/examples/table-layout-implementation-example.md`

# Esempio Pratico: Implementazione TableLayoutEnum

## Panoramica

Questo esempio dimostra come implementare il TableLayoutEnum in una pagina ListRecords di Filament, mostrando l'integrazione completa con il trait HasXotTable e la gestione del layout toggle.

## Implementazione Completa

### 1. Pagina ListRecords

```php
<?php

declare(strict_types=1);

namespace Modules\Example\Filament\Resources\UserResource\Pages;

use Filament\Tables;
use Filament\Tables\Table;
use Filament\Actions\Action;
use Modules\UI\Enums\TableLayoutEnum;
use Modules\Xot\Filament\Resources\Pages\XotBaseListRecords;
use Modules\Xot\Filament\Traits\HasXotTable;
use Modules\Example\Filament\Resources\UserResource;

class ListUsers extends XotBaseListRecords
{
    use HasXotTable;

    protected static string $resource = UserResource::class;

    protected TableLayoutEnum $layout;

    public function mount(): void
    {
        parent::mount();
        $this->layout = TableLayoutEnum::init();
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns($this->getColumnsForLayout())
            ->contentGrid($this->layout->getTableContentGrid())
            ->extraAttributes([
                'class' => $this->layout->getContainerClasses(),
            ]);
    }

    /**
     * Get appropriate columns for current layout.
     */
    protected function getColumnsForLayout(): array
    {
        $listColumns = [
            Tables\Columns\TextColumn::make('name')
                ->searchable()
                ->sortable(),
            Tables\Columns\TextColumn::make('email')
                ->searchable(),
            Tables\Columns\TextColumn::make('created_at')
                ->dateTime()
                ->sortable(),
            Tables\Columns\TextColumn::make('status')
                ->badge()
                ->color(fn (string $state): string => match ($state) {
                    'active' => 'success',
                    'inactive' => 'danger',
                    default => 'gray',
                }),
        ];

        $gridColumns = [
            Tables\Columns\Layout\Stack::make([
                Tables\Columns\TextColumn::make('name')
                    ->weight(\Filament\Support\Enums\FontWeight::Bold)
                    ->size('lg'),
                Tables\Columns\TextColumn::make('email')
                    ->color('gray'),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->size('sm'),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'active' => 'success',
                        'inactive' => 'danger',
                        default => 'gray',
                    }),
            ])->space(2),
        ];

        return $this->layout->getTableColumns($listColumns, $gridColumns);
    }

    /**
     * Layout toggle action.
     */
    protected function getHeaderActions(): array
    {
        return [
            Action::make('toggleLayout')
                ->action(function () {
                    $this->layout = $this->layout->toggle();
                    $this->resetTable();
                }),
        ];
    }
}
```

### 2. File di Traduzione

```php
<?php

// Modules/Example/lang/it/table-layout.php
return [
    'list' => [
        'label' => 'Lista',
        'description' => 'Visualizzazione tradizionale a righe',
        'tooltip' => 'Mostra i dati in righe di tabella',
    ],
    'grid' => [
        'label' => 'Griglia',
        'description' => 'Visualizzazione a griglia responsive',
        'tooltip' => 'Mostra i dati in formato griglia con card',
    ],
    'toggle' => [
        'label' => 'Cambia Layout',
        'tooltip' => 'Passa tra vista lista e griglia',
    ],
];
```

### 3. Resource Class

```php
<?php

declare(strict_types=1);

namespace Modules\Example\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use Filament\Tables\Table;
use Modules\Xot\Filament\Resources\XotBaseResource;
use Modules\Example\Models\User;

class UserResource extends XotBaseResource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    public static function getFormSchema(): array
    {
        return [
            Forms\Components\TextInput::make('name')
                ->required(),
            Forms\Components\TextInput::make('email')
                ->email()
                ->required(),
            Forms\Components\Select::make('status')
                ->options([
                    'active' => 'Attivo',
                    'inactive' => 'Inattivo',
                ])
                ->required(),
        ];
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('email')
                    ->searchable(),
                Tables\Columns\TextColumn::make('status')
                    ->badge(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'active' => 'Attivo',
                        'inactive' => 'Inattivo',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
```

### 4. Test Unitario

```php
<?php

declare(strict_types=1);

namespace Modules\Example\Tests\Feature\Filament\Resources\UserResource\Pages;

use Tests\TestCase;
use Modules\Example\Models\User;
use Modules\Example\Filament\Resources\UserResource\Pages\ListUsers;
use Modules\UI\Enums\TableLayoutEnum;

class ListUsersTest extends TestCase
{
    public function test_can_view_users_list(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('filament.resources.users.index'))
            ->assertOk();
    }

    public function test_layout_toggle_works(): void
    {
        $user = User::factory()->create();
        $page = new ListUsers();

        // Test initial layout
        $this->assertEquals(TableLayoutEnum::LIST, $page->layout);

        // Test toggle
        $page->layout = $page->layout->toggle();
        $this->assertEquals(TableLayoutEnum::GRID, $page->layout);

        // Test toggle back
        $page->layout = $page->layout->toggle();
        $this->assertEquals(TableLayoutEnum::LIST, $page->layout);
    }

    public function test_columns_change_with_layout(): void
    {
        $user = User::factory()->create();
        $page = new ListUsers();

        $listColumns = [
            Tables\Columns\TextColumn::make('name'),
            Tables\Columns\TextColumn::make('email'),
        ];

        $gridColumns = [
            Tables\Columns\Layout\Stack::make([
                Tables\Columns\TextColumn::make('name'),
                Tables\Columns\TextColumn::make('email'),
            ]),
        ];

        // Test list layout columns
        $page->layout = TableLayoutEnum::LIST;
        $columns = $page->getColumnsForLayout();
        $this->assertEquals($listColumns, $columns);

        // Test grid layout columns
        $page->layout = TableLayoutEnum::GRID;
        $columns = $page->getColumnsForLayout();
        $this->assertEquals($gridColumns, $columns);
    }
}
```

## Vantaggi dell'Implementazione

### 1. Type Safety
- Enum tipizzato con PHP 8.1+
- Metodi con tipi di ritorno espliciti
- Controlli di tipo a compile time

### 2. Traduzioni Centralizzate
- Nessun `->label()` hardcoded
- Traduzioni nei file `lang/`
- Supporto multilingua automatico

### 3. Responsive Design
- Configurazione griglia responsive
- Breakpoints per tutti i dispositivi
- CSS classes dinamiche

### 4. Testabilità
- Metodi espliciti senza reflection
- Test unitari completi
- Mocking semplificato

### 5. Manutenibilità
- Codice pulito e ben documentato
- Separazione delle responsabilità
- Facile estensione

## Best Practices

### 1. Definizione Colonne
- Separare sempre colonne lista e griglia
- Utilizzare Stack per layout griglia
- Configurare responsive breakpoints

### 2. Gestione Stato
- Inizializzare layout nel mount()
- Utilizzare toggle() per cambiare layout
- Reset table dopo cambio layout

### 3. Traduzioni
- Implementare sempre file di traduzione
- Struttura espansa per tutti i campi
- Sincronizzazione IT/EN/DE

### 4. Testing
- Testare tutti i metodi dell'enum
- Verificare cambio layout
- Controllare traduzioni

## Collegamenti

- [TableLayoutEnum Documentation](domain-12.md)
- [UI Module Architecture](architecture-01.md)
- [Filament Best Practices](../../../docs/filament_best_practices.md)
- [Translation Standards](../../../docs/translation_standards.md)
