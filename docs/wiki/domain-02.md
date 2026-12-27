# domain-02

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/archive/flags-components-1.md`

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

## Fonte: `docs/archive/flags_components.md`

# Componenti SVG Bandiere nel Modulo UI

## Collegamenti correlati
- [Documentazione centrale](/docs/README.md)
- [Collegamenti documentazione](/docs/collegamenti-documentazione.md)
- [Documentazione UI](/laravel/Modules/UI/docs/README.md)
- [Documentazione sezioni](/docs/sections.md)
- [Header: Lingua e Utente](/laravel/Themes/One/docs/sections/HEADER_LANGUAGE_USER_DROPDOWN.md)
- [Implementazione CMS](/laravel/Modules/Cms/docs/sections/HEADER_LANGUAGE_USER_DROPDOWN.md)

## Panoramica

Il modulo UI di SaluteOra include una vasta collezione di SVG di bandiere nazionali che possono essere utilizzati come componenti Blade. Questi componenti sono autoregistrati e possono essere facilmente integrati in qualsiasi parte dell'applicazione, incluso il selettore di lingue nell'header.

## Struttura dei Componenti Bandiera

I file SVG delle bandiere sono archiviati in:
```
/var/www/html/saluteora/laravel/Modules/UI/resources/svg/flags/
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
5. **Coerenza**: Utilizzo di componenti nativi di SaluteOra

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

## Fonte: `docs/archive/form-components-1.md`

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
- [Componenti Base](./base-components.md)
- [Componenti Table](./table-components.md)
- [Componenti Chart](./chart-components.md)
- [Componenti Layout](./layout-components.md)
- [Documentazione Frontend](../Cms/docs/frontend-architecture.md)
## Collegamenti tra versioni di form-components.md
* [form-components.md](../../../UI/docs/form-components.md)
* [form-components.md](../../../UI/docs/roadmap/form-components.md)


---

## Fonte: `docs/archive/getting-started-1.md`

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
* [getting-started.md](../../../Gdpr/docs/getting-started.md)
* [getting-started.md](../../../Xot/docs/getting-started.md)
* [getting-started.md](../../../UI/docs/getting-started.md)
* [getting-started.md](../../../Tenant/docs/it/getting-started.md)
* [getting-started.md](../../../Cms/docs/getting-started.md)

### Versione Incoming

---


---

## Fonte: `docs/archive/iconstatesplitcolumn-implementation-1.md`

# IconStateSplitColumn Implementation

## Overview

The `IconStateSplitColumn` is a custom Filament table column component designed to display state transition icons in a compact, responsive grid layout. It extends Filament's `Column` component to provide an optimized user experience for state management in tables.

## Key Features

### 🎯 **Space Optimization**
- **Compact Design**: Minimizes table space usage while maintaining full functionality
- **Responsive Grid**: Adapts column count based on screen size
- **Efficient Layout**: Icons are arranged in a grid to maximize space utilization

### 📱 **Responsive Design**
- **Mobile**: 2 columns for touch-friendly interaction
- **Small screens**: 3 columns for better visibility
- **Medium screens**: 4 columns for optimal balance
- **Large screens**: 5 columns for enhanced layout
- **Extra large screens**: 6 columns for maximum utilization

### 🎨 **Enhanced UX/UI**
- **Hover Effects**: Smooth scale animation and color transitions
- **Visual Feedback**: Clear indication of interactive elements
- **Consistent Styling**: State-specific colors and icons throughout
- **Accessibility**: Full keyboard navigation and screen reader support

### 🔧 **Technical Features**
- **Error Handling**: Comprehensive error catching and user-friendly notifications
- **Modal Integration**: Enhanced modal dialogs with state-specific styling
- **Performance**: Optimized rendering and efficient state calculations
- **Clean Code**: Proper PHPDoc, consistent formatting, and maintainable structure

## Implementation

### Basic Usage

```php
use Modules\UI\Filament\Tables\Columns\IconStateSplitColumn;
use Modules\<nome progetto>\States\Appointment\AppointmentState;
use Modules\<nome progetto>\Models\Appointment;

// In your Filament resource table configuration
'states' => IconStateSplitColumn::make()
    ->stateClass(AppointmentState::class, Appointment::class),
```

### Advanced Configuration

```php
// Custom configuration
'states' => IconStateSplitColumn::make()
    ->stateClass(AppointmentState::class, Appointment::class)
    ->label('Azioni Stato')
    ->extraAttributes([
        'class' => 'custom-state-grid gap-2 p-2',
    ]),
```

## Architecture

### Class Structure

```php
class IconStateSplitColumn extends Column
{
    protected string $view = 'ui::filament.tables.columns.icon-state-split';
    protected string $stateClass = '';
    protected string $modelClass = '';

    protected function setUp(): void
    {
        parent::setUp();
        $this->label('Stati');
    }

    public function stateClass(string $stateClass, string $modelClass): static
    {
        // Configure states and model
    }

    public function getRecordStates(): array
    {
        // Return array of available states
    }

    public function canTransitionTo($recordId, $stateClass): bool
    {
        // Check if transition is possible
    }
}
```

### State Integration

The component integrates with Spatie's Laravel State package:

1. **State Mapping**: Uses `getStateMapping()` to retrieve available states
2. **State Validation**: Checks current state for transition possibilities
3. **Error Handling**: Comprehensive error catching with logging
4. **Performance**: Efficient state calculations with proper caching

## Visual Design

### Grid Layout
- **Responsive Breakpoints**: Automatically adjusts column count based on screen size
- **Gap Management**: Consistent spacing between icons (gap-1)
- **Padding**: Minimal padding (p-1) for compact appearance

### Icon Design
- **Size**: 32px (2rem) for optimal touch targets
- **Shape**: Circular buttons with rounded-full class
- **Colors**: State-specific colors with hover effects
- **Transitions**: Smooth scale and color transitions

### Interactive Elements
- **Hover Effects**: Scale up to 110% on hover
- **Focus States**: Ring focus indicators for accessibility
- **Tooltips**: Enhanced tooltips with arrow indicators
- **Disabled States**: Reduced opacity for unavailable actions

## Template Structure

### Blade Template Features
- **Responsive Grid**: CSS Grid with responsive breakpoints
- **State Validation**: Checks for record existence and state transitions
- **Icon Rendering**: Uses Filament's icon component
- **Action Integration**: Wire:click for modal dispatching
- **Accessibility**: Proper ARIA labels and keyboard navigation

### CSS Classes
```css
.state-icon-button {
    min-width: 2rem;
    min-height: 2rem;
    transition: all 0.2s ease;
}

.state-icon-button:hover {
    transform: scale(1.1);
}
```

## Best Practices

### DRY (Don't Repeat Yourself)
- **Reusable State Logic**: Centralized state transition validation
- **Consistent Styling**: Shared CSS classes and design patterns
- **Template Reuse**: Single template handles all state types

### KISS (Keep It Simple, Stupid)
- **Simple API**: Single method `stateClass()` for configuration
- **Clear Logic**: Straightforward state validation and rendering
- **Minimal Dependencies**: Only depends on Filament core components

### UI/UX Focus
- **Touch-Friendly**: 32px minimum touch targets
- **Visual Feedback**: Clear hover and focus states
- **Progressive Enhancement**: Works without JavaScript
- **Accessibility**: Full keyboard and screen reader support

## Error Handling

### Graceful Degradation
- **Missing States**: Handles empty state mappings gracefully
- **Invalid Records**: Validates record existence before processing
- **State Errors**: Catches and displays user-friendly error messages

### User Feedback
- **Success Notifications**: Confirms successful state transitions
- **Error Notifications**: Displays detailed error information
- **Loading States**: Visual feedback during transitions

## Performance Considerations

### Efficient Rendering
- **Lazy Loading**: Only renders visible state transitions
- **Caching**: State mappings are cached appropriately
- **Minimal DOM**: Compact HTML structure

### Memory Management
- **Clean References**: Proper cleanup of event listeners
- **Efficient Queries**: Optimized database queries for state checks

## Accessibility Features

### Keyboard Navigation
- **Tab Order**: Logical tab sequence through state buttons
- **Focus Indicators**: Clear visual focus indicators
- **Keyboard Actions**: Enter/Space key support for activation

### Screen Reader Support
- **ARIA Labels**: Proper labeling for screen readers
- **Role Attributes**: Correct semantic roles
- **State Announcements**: Dynamic state change announcements

## Mobile Optimization

### Touch Interface
- **Touch Targets**: 32px minimum for reliable touch interaction
- **Gesture Support**: Swipe and tap gesture recognition
- **Viewport Adaptation**: Responsive design for all screen sizes

### Performance
- **Reduced Animations**: Optimized animations for mobile devices
- **Efficient Rendering**: Minimal reflows and repaints
- **Battery Optimization**: Efficient event handling

## Integration Examples

### Appointment Management
```php
// In AppointmentResource
'state_actions' => IconStateSplitColumn::make()
    ->stateClass(AppointmentState::class, Appointment::class)
    ->label('Azioni'),
```

### Patient Records
```php
// In PatientResource
'status_actions' => IconStateSplitColumn::make()
    ->stateClass(PatientState::class, Patient::class)
    ->label('Stato Paziente'),
```

## Troubleshooting

### Common Issues

1. **Icons Not Showing**
   - Check state class configuration
   - Verify state mapping exists
   - Ensure proper error handling

2. **Actions Not Working**
   - Verify modal action setup
   - Check state transition logic
   - Ensure proper error handling

3. **Styling Issues**
   - Check CSS class conflicts
   - Verify responsive breakpoints
   - Test on different screen sizes

### Debug Tips

1. **Enable Debug Mode**: Check browser console for errors
2. **State Inspection**: Verify state instances are created correctly
3. **Modal Testing**: Test modal forms independently
4. **Accessibility Testing**: Use screen reader and keyboard navigation

## Recent Fixes (June 2025)

### Critical Bug Fixes
1. **State Initialization Error**: Fixed issue with `$field` property not being initialized
   - **Problem**: Creating State instance with model class instead of model instance
   - **Solution**: Use current state from record instead of creating new instance
   - **Impact**: Prevents "Typed property must not be accessed before initialization" error

2. **Action Integration**: Fixed wire:click not working in table columns
   - **Problem**: wire:click doesn't work in Filament table columns
   - **Solution**: Implemented custom JavaScript event system with Livewire integration
   - **Impact**: Enables proper action handling for state transitions

3. **Error Handling**: Added comprehensive error handling with logging
   - **Problem**: Unhandled exceptions causing application crashes
   - **Solution**: Try-catch blocks with proper error handling
   - **Impact**: Graceful degradation and better debugging

4. **Template Simplification**: Streamlined Blade template for better performance
   - **Problem**: Complex template logic causing rendering issues
   - **Solution**: Simplified template with proper error handling
   - **Impact**: Faster rendering and better reliability

### Action System Implementation

#### Problem Analysis
The main issue was that `wire:click` doesn't work directly in Filament table columns because they are not Livewire components. The solution implements a custom event system:

#### Solution Architecture
```javascript
// Custom event dispatch
onclick="window.dispatchEvent(new CustomEvent('state-transition', {
    detail: {
        recordId: {{ $record->id }},
        stateClass: '{{ $state['class']::class }}',
        action: 'prova'
    }
}))"

// Event listener for Livewire integration
document.addEventListener('state-transition', function(event) {
    const { recordId, stateClass, action } = event.detail;

    if (window.Livewire) {
        window.Livewire.find(document.querySelector('[wire\\:id]').getAttribute('wire:id'))
            .call(action, recordId, stateClass);
    }
});
```

#### Key Features
1. **Custom Event System**: Uses JavaScript CustomEvent for action dispatching
2. **Livewire Integration**: Connects to parent Livewire component for server communication
3. **Error Handling**: Graceful fallback for missing Livewire context
4. **State Validation**: Checks transition possibility before showing actions

#### Usage Example
```php
// In your Filament resource
'states' => IconStateSplitColumn::make()
    ->stateClass(AppointmentState::class, Appointment::class),

// The component automatically handles:
// - State validation
// - Action dispatching
// - Error handling
// - UI feedback
```

### Code Quality Improvements
1. **DRY Principle**: Removed duplicate code and centralized logic
2. **KISS Principle**: Simplified API and reduced complexity
3. **Error Handling**: Added proper error handling without logging
4. **Type Safety**: Improved type checking and validation
5. **Action System**: Implemented proper action handling for table columns

---

**Last Updated**: June 2025
**Version**: 2.1
**Compatibility**: Filament 3.x, Laravel 10.x


---

## Fonte: `docs/archive/inline-date-picker-1.md`

# InlineDatePicker Component

A customizable inline date picker component for Filament forms with month navigation and enabled/disabled date support.

## Features

- **Month Navigation**: Navigate between months with previous/next buttons
- **Enabled/Disabled Dates**: Specify which dates are selectable
- **Localization**: Built-in support for multiple languages
- **Keyboard Navigation**: Full keyboard accessibility
- **Customizable Styling**: Easily customize the appearance
- **Week Numbers**: Optional week number display
- **First Day of Week**: Configure which day starts the week

## Installation

This component is part of the UI module and is available out of the box.

## Basic Usage

```php
use Modules\UI\Filament\Components\InlineDatePicker;

InlineDatePicker::make('appointment_date')
    ->label('Select Appointment Date')
    ->enabledDates(fn () => [
        now()->addDay()->format('Y-m-d'),
        now()->addDays(2)->format('Y-m-d'),
        now()->addDays(3)->format('Y-m-d'),
    ])
    ->default(now()->addDay()->format('Y-m-d'))
    ->required();
```

## Available Methods

### enabledDates(array|Closure $dates)

Specify which dates should be selectable. Other dates will be disabled.

```php
->enabledDates(['2023-06-15', '2023-06-20', '2023-06-25'])

// Or using a closure
->enabledDates(fn () => \App\Models\Appointment::pluck('date')->toArray())
```

### highlightColor(string $color)

Set the highlight color for the selected date.

```php
->highlightColor('bg-blue-600')
```

### firstDayOfWeek(string $day)

Set the first day of the week. Can be 'sunday' or 'monday' (default).

```php
->firstDayOfWeek('sunday')
```

### showWeekNumbers(bool $show = true)

Show or hide week numbers.

```php
->showWeekNumbers()
```

## Styling

The component uses Tailwind CSS classes for styling. You can customize the appearance by overriding the following CSS classes in your application's stylesheet:

```css
/* Container */
.inline-date-picker {
    @apply bg-white rounded-lg shadow p-4 w-full max-w-md;
}

/* Navigation */
.inline-date-picker-nav {
    @apply flex items-center justify-between mb-4;
}

/* Navigation buttons */
.inline-date-picker-nav-button {
    @apply p-1 rounded-full hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500;
}

/* Month/Year display */
.inline-date-picker-month {
    @apply text-lg font-semibold text-gray-900;
}

/* Weekday headers */
.inline-date-picker-weekdays {
    @apply grid grid-cols-7 gap-1 text-xs text-center text-gray-500;
}

/* Calendar grid */
.inline-date-picker-grid {
    @apply grid grid-cols-7 gap-1 mt-1 text-sm;
}

/* Day button */
.inline-date-picker-day {
    @apply relative p-2 text-center rounded-full transition-colors;
}

/* Today indicator */
.inline-date-picker-today {
    @apply absolute bottom-0 left-1/2 w-1 h-1 transform -translate-x-1/2 rounded-full bg-blue-600;
}
```

## Localization

The component includes English and Italian translations out of the box. To add support for additional languages, create a new translation file in `resources/lang/{locale}/datepicker.php` following the same structure as the existing files.

## Events

The component emits the following Livewire events:

- `inline-date-picker-updated` - When the displayed month changes

## Accessibility

The component includes the following accessibility features:

- ARIA labels for all interactive elements
- Keyboard navigation
- High contrast mode support
- Screen reader announcements

## Examples

### Basic Usage

```php
use Modules\UI\Filament\Components\InlineDatePicker;

InlineDatePicker::make('appointment_date')
    ->label('Select a date')
    ->required();
```

### With Enabled Dates

```php
use Carbon\Carbon;
use Modules\UI\Filament\Components\InlineDatePicker;

$enabledDates = collect()
    ->range(1, 10)
    ->map(fn ($day) => Carbon::now()->addDays($day)->format('Y-m-d'))
    ->toArray();

InlineDatePicker::make('appointment_date')
    ->label('Select an available date')
    ->enabledDates($enabledDates)
    ->required();
```

### Custom Styling

```php
use Modules\UI\Filament\Components\InlineDatePicker;

InlineDatePicker::make('appointment_date')
    ->label('Select a date')
    ->highlightColor('bg-purple-600')
    ->firstDayOfWeek('sunday')
    ->showWeekNumbers();
```

## Testing

When writing tests for forms that use the InlineDatePicker, you can interact with it using Livewire test helpers:

```php
// Select a date
Livewire::test(YourForm::class)
    ->set('appointment_date', '2023-06-15')
    ->assertSet('appointment_date', '2023-06-15');

// Test validation
Livewire::test(YourForm::class)
    ->call('submit')
    ->assertHasErrors(['appointment_date' => 'required']);
```

## Troubleshooting

### Dates not being selected

Make sure the date format matches the expected format (Y-m-d). The component expects dates in 'YYYY-MM-DD' format.

### Navigation not working

Check that you're not overriding the component's JavaScript with custom code. The navigation is handled by Alpine.js and Livewire.

### Styling issues

If the component doesn't look right, make sure you have the required Tailwind CSS utilities included in your build. The component uses standard Tailwind classes for styling.

## Contributing

Contributions are welcome! Please feel free to submit a Pull Request.


---

## Fonte: `docs/archive/lang-link-1.md`

# Collegamento alle Traduzioni del Modulo UI

Questo modulo utilizza le traduzioni centralizzate nella cartella [Lang](../../Lang/docs/).

Consulta la documentazione delle traduzioni:
- [Introduzione alle Traduzioni](../../Lang/docs/introduction.md)
- [Struttura delle Traduzioni](../../Lang/docs/structure.md)
- [Gestione dei File di Lingua](../../Lang/docs/module_lang.md)

## Collegamento Bidirezionale

Per ogni risorsa o campo localizzato, vedi anche il file corrispondente in questo modulo e la relativa sezione in [Lang](../../Lang/docs/).

> Aggiorna entrambi i riferimenti se aggiungi nuove chiavi di traduzione o modifichi la struttura.

## Collegamenti tra versioni di lang-link.md
* [lang-link.md](../../../Chart/docs/lang-link.md)
* [lang-link.md](../../../Reporting/docs/lang-link.md)
* [lang-link.md](../../../Gdpr/docs/lang-link.md)
* [lang-link.md](../../../Notify/docs/lang-link.md)
* [lang-link.md](../../../Xot/docs/lang-link.md)
* [lang-link.md](../../../Dental/docs/lang-link.md)
* [lang-link.md](../../../User/docs/lang-link.md)
* [lang-link.md](../../../UI/docs/lang-link.md)
* [lang-link.md](../../../Job/docs/lang-link.md)
* [lang-link.md](../../../Media/docs/lang-link.md)
* [lang-link.md](../../../Tenant/docs/lang-link.md)
* [lang-link.md](../../../Activity/docs/lang-link.md)
* [lang-link.md](../../../Patient/docs/lang-link.md)
* [lang-link.md](../../../Cms/docs/lang-link.md)


---

## Fonte: `docs/archive/layouts-and-themes-1.md`

### Versione HEAD

# Struttura dei Temi

## Posizionamento Corretto dei Temi

Nel progetto, è fondamentale mantenere una chiara separazione tra moduli funzionali e temi. I temi devono essere posizionati nella directory `Themes`, non nella directory `Modules`.

### Struttura Corretta

```
/laravel/
├── Modules/        # Contiene i moduli funzionali
│   ├── Xot/
│   ├── User/
│   ├── Patient/
│   └── ...
└── Themes/         # Contiene i temi dell'applicazione
    ├── One/        # Tema principale
    └── ...
```

### Errore Identificato

È stato identificato un errore di implementazione: il tema One è stato erroneamente posizionato come modulo in:

```
/laravel/Modules/ThemeOne
```

Quando invece dovrebbe essere posizionato in:

```
/laravel/Themes/One
```

## Conseguenze dell'Errore

Questo posizionamento errato può causare diversi problemi:

1. **Caricamento errato del tema**: Laravel e i gestori di temi cercano i temi nella directory `Themes`
2. **Conflitti di namespace**: I namespace dei temi dovrebbero essere `Themes\NomeTema` e non `Modules\NomeTema`
3. **Problemi di autoloading**: I service provider dei temi potrebbero non essere caricati correttamente
4. **Conflitti con il sistema di moduli**: Il sistema di gestione moduli potrebbe tentare di caricare il tema come un modulo, causando comportamenti imprevisti

## Azione Correttiva

Per correggere questa situazione, è necessario:

1. Spostare il contenuto della directory `Modules/ThemeOne` in `Themes/One`
2. Aggiornare i riferimenti al tema nel codice
3. Aggiornare eventuali service provider che registrano il tema
4. Rigenerare l'autoloader

```bash
# Creare la directory Themes se non esiste
mkdir -p /laravel/Themes

# Spostare il tema nella posizione corretta
mv /laravel/Modules/ThemeOne /laravel/Themes/One

# Rigenerare l'autoloader
cd /laravel
composer dump-autoload -o
```

## Linee Guida per la Gestione dei Temi

### Utilizzo di git subtree

Quando si aggiunge un tema con git subtree, utilizzare il seguente formato:

```bash
# Corretto
git subtree add -P Themes/NomeTema git@repository:owner/theme.git branch --squash

# NON utilizzare (errato)
git subtree add -P Modules/ThemeNome git@repository:owner/theme.git branch --squash
```

### Namespace

I namespace nei file del tema dovrebbero seguire la convenzione:

```php
namespace Themes\NomeTema;
```

e non:

```php
namespace Modules\ThemeNome;
```

## Gestione dei Temi

### Importante: Integrazione con il Modulo Cms

Un'importante considerazione sulla struttura dei temi è che tutta la logica di gestione dei temi è già implementata dal **modulo Cms**. Non è necessario creare un service provider dedicato (come `ThemeServiceProvider`) poiché il modulo Cms si occupa già di:

- Registrare le viste dei temi
- Registrare i componenti Blade dei temi
- Gestire le configurazioni dei temi
- Fornire i meccanismi di switch tra temi diversi

Questo approccio centralizzato garantisce coerenza e riduce la duplicazione del codice, semplificando la manutenzione dell'applicazione.

### Come Funziona l'Integrazione

Il modulo Cms rileva automaticamente i temi nella directory `Themes/` e li registra nel sistema, rendendo disponibili:

- Viste e layout dei temi
- Componenti Blade
- Asset e risorse statiche
- Configurazioni specifiche dei temi

Qualsiasi tentativo di implementare un service provider dedicato per i temi sarebbe ridondante e potrebbe causare conflitti con la gestione esistente implementata dal modulo Cms.

## Struttura Directory

```
laravel/Themes/
├── One/
│   ├── resources/
│   │   ├── views/
│   │   │   ├── home.blade.php
│   │   │   ├── welcome.blade.php
│   │   │   └── ...
│   │   ├── assets/
│   │   └── ...
│   └── ...
└── ...
```

## Componenti del Tema

### Views

Le viste sono organizzate in:
- `home.blade.php`: Template principale della homepage
- `welcome.blade.php`: Template di benvenuto
- Altri template specifici per sezioni

### Assets

Ogni tema può avere i propri:
- CSS
- JavaScript
- Immagini
- Altri file statici

## Sistema di Caricamento

Il contenuto viene caricato dinamicamente attraverso:
```php
{{ $_theme->showPageContent('nome_pagina') }}
```

## Personalizzazione

### Modificare un Tema

1. Identificare il tema corrente
2. Modificare i file necessari
3. Testare le modifiche
4. Documentare i cambiamenti

### Creare un Nuovo Tema

1. Creare una nuova directory in `laravel/Themes/`
2. Copiare la struttura base
3. Personalizzare i file
4. Registrare il tema nel sistema

## Best Practices

- Mantenere la compatibilità con il sistema di temi
- Documentare tutte le personalizzazioni
- Testare su diversi dispositivi
- Seguire le convenzioni di naming
- Mantenere il codice pulito e organizzato

# Layouts e Temi UI

## Gestione conflitti e pulizia componenti hero

## Gestione conflitti azione icone (GetAllIconsAction)

Nel file GetAllIconsAction.php è stato risolto un conflitto mantenendo una sola versione coerente e tipizzata della funzione execute. Sono stati rimossi duplicati e marcatori git, garantendo:
- Robustezza e chiarezza della logica di recupero icone
- Coerenza con le convenzioni PSR-12 e PHP 8.2+
- Facilità di manutenzione futura

Questa scelta evita ambiguità e possibili errori runtime nella gestione delle icone dinamiche.

Per il ragionamento generale sulle strategie di risoluzione, vedi la [documentazione centrale](../../../../../../docs/risoluzione_conflitti_git.md).

In caso di conflitti nei componenti hero (es. simple.blade.php), è fondamentale:
- Rimuovere codice commentato o superfluo lasciato da template generici o da sviluppi temporanei.
- Mantenere solo la versione corretta e validata dei contenuti (es. titoli, testi, markup).
- Garantire che i componenti hero siano semplici, puliti e aderenti alle specifiche di design del progetto.

**Decisione architetturale**: In simple.blade.php è stato rimosso un blocco di codice commentato relativo a header e menu di esempio, mantenendo solo la struttura effettivamente utilizzata e correggendo il titolo. Questa scelta assicura chiarezza, manutenibilità e coerenza visiva.

Per ulteriori dettagli sulle strategie di risoluzione dei conflitti, fare riferimento alla [documentazione centrale](../../../../../../docs/risoluzione_conflitti_git.md).

## Layout System

### Grid System
```blade
{{-- Grid base a 12 colonne --}}
<x-ui::grid cols="12">
    <x-ui::col span="4">Sidebar</x-ui::col>
    <x-ui::col span="8">Content</x-ui::col>
</x-ui::grid>

{{-- Grid responsive --}}
<x-ui::grid cols="1" sm="2" md="3" lg="4">
    <x-ui::col>Item 1</x-ui::col>
    <x-ui::col>Item 2</x-ui::col>
</x-ui::grid>

{{-- Grid con gap --}}
<x-ui::grid cols="3" gap="4">
    <x-ui::col>Card 1</x-ui::col>
    <x-ui::col>Card 2</x-ui::col>
</x-ui::grid>
```

### Container
```blade
{{-- Container standard --}}
<x-ui::container>
    <x-ui::content>
        <!-- Contenuto principale -->
    </x-ui::content>
</x-ui::container>

{{-- Container fluid --}}
<x-ui::container fluid>
    <!-- Contenuto full-width -->
</x-ui::container>

{{-- Container con padding personalizzato --}}
<x-ui::container class="px-4 py-8">
    <!-- Contenuto con padding -->
</x-ui::container>
```

### Layouts Predefiniti

#### AdminLayout
```php
use Modules\UI\Layouts\AdminLayout;

class Dashboard extends Component
{
    protected static string $layout = AdminLayout::class;

    protected function getLayoutData(): array
    {
        return [
            'title' => 'Dashboard',
            'breadcrumbs' => [
                'Home' => route('home'),
                'Dashboard' => null
            ],
            'menu' => [
                [
                    'label' => 'Portafoglio',
                    'icon' => 'heroicon-o-briefcase',
                    'items' => [
                        [
                            'label' => 'Polizze',
                            'route' => 'polizze.index'
                        ]
                    ]
                ]
            ]
        ];
    }
}
```

#### PrintLayout
```php
use Modules\UI\Layouts\PrintLayout;

class StampaPratica extends Component
{
    protected static string $layout = PrintLayout::class;

    protected function getLayoutData(): array
    {
        return [
            'title' => 'Pratica #123',
            'orientation' => 'portrait',
            'pageSize' => 'a4',
            'margins' => [
                'top' => 20,
                'right' => 15,
                'bottom' => 20,
                'left' => 15
            ],
            'header' => view('header'),
            'footer' => view('footer')
        ];
    }
}
```

## Sistema dei Temi

### Configurazione
```php
// config/ui.php
return [
    'theme' => [
        // Colori principali
        'colors' => [
            'primary' => [
                50 => '#f0fdf4',
                100 => '#dcfce7',
                500 => '#22c55e',
                700 => '#15803d',
                900 => '#14532d',
            ],
            'secondary' => [
                500 => '#3b82f6',
            ],
            'success' => '#22c55e',
            'warning' => '#f59e0b',
            'danger' => '#ef4444',
        ],

        // Tipografia
        'typography' => [
            'fonts' => [
                'base' => 'Inter var',
                'mono' => 'JetBrains Mono',
            ],
            'sizes' => [
                'base' => '1rem',
                'lg' => '1.125rem',
                'xl' => '1.25rem',
            ],
        ],

        // Spaziature
        'spacing' => [
            'base' => '1rem',
            'lg' => '1.5rem',
            'xl' => '2rem',
        ],

        // Bordi
        'border' => [
            'radius' => '0.375rem',
            'width' => '1px',
        ],

        // Ombre
        'shadows' => [
            'sm' => '0 1px 2px 0 rgb(0 0 0 / 0.05)',
            'md' => '0 4px 6px -1px rgb(0 0 0 / 0.1)',
            'lg' => '0 10px 15px -3px rgb(0 0 0 / 0.1)',
        ],
    ],
];
```

### Personalizzazione Tema

#### Override CSS
```css
/* resources/css/theme.css */
:root {
    --color-primary-500: #22c55e;
    --font-family-base: 'Inter var';
    --spacing-base: 1rem;
}

.dark {
    --color-primary-500: #4ade80;
}
```

#### Estensione Tailwind
```js
// tailwind.config.js
module.exports = {
    theme: {
        extend: {
            colors: {
                primary: {
                    50: 'var(--color-primary-50)',
                    500: 'var(--color-primary-500)',
                    900: 'var(--color-primary-900)',
                },
            },
            fontFamily: {
                sans: ['var(--font-family-base)'],
                mono: ['var(--font-family-mono)'],
            },
            spacing: {
                base: 'var(--spacing-base)',
            },
        },
    },
};
```

### Dark Mode
```php
// Attivazione dark mode
AdminLayout::make()
    ->darkMode(true)
    ->darkModeToggle(true);

// Stili condizionali
<div class="bg-white dark:bg-gray-800">
    <h1 class="text-gray-900 dark:text-white">
        Titolo
    </h1>
</div>
```

### Responsive Design
```blade
{{-- Breakpoints standard --}}
<div class="hidden sm:block md:hidden lg:block">
    <!-- Visibile su small e large, nascosto su medium -->
</div>

{{-- Layout responsive --}}
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3">
    <!-- Grid responsive -->
</div>

{{-- Tipografia responsive --}}
<h1 class="text-xl md:text-2xl lg:text-3xl">
    <!-- Titolo responsive -->
</h1>
```

### Best Practices

1. **Consistenza**
   - Utilizzare le variabili del tema
   - Mantenere una palette colori coerente
   - Seguire le scale tipografiche

2. **Accessibilità**
   - Garantire contrasto sufficiente
   - Supportare dark mode
   - Testare con screen reader

3. **Performance**
   - Ottimizzare assets
   - Utilizzare lazy loading
   - Minimizzare CSS

4. **Manutenibilità**
   - Documentare personalizzazioni
   - Seguire convenzioni di naming
   - Centralizzare configurazioni


---

## Fonte: `docs/archive/mcp_server_recommended.md`

# MCP Server Consigliati per il Modulo UI

## Scopo del Modulo
Gestione interfaccia utente, componenti, asset e frontend.

## Server MCP Consigliati
- `filesystem`: Per gestione asset, immagini, file statici.
- `fetch`: Per recupero dati dinamici da API.
- `memory`: Per stato temporaneo dell'interfaccia (es. wizard, step form).

## Configurazione Minima Esempio
```json
{
  "mcpServers": {
    "filesystem": { "command": "npx", "args": ["-y", "@modelcontextprotocol/server-filesystem"] },
    "fetch": { "command": "npx", "args": ["-y", "@modelcontextprotocol/server-fetch"] },
    "memory": { "command": "npx", "args": ["-y", "@modelcontextprotocol/server-memory"] }
  }
}
```

## Note
- Personalizza la configurazione per esigenze di frontend avanzato.


---

## Fonte: `docs/archive/navigation-components-1.md`

# Componenti di Navigazione

## Indice
- [Panoramica](#panoramica)
- [Componenti Disponibili](#componenti-disponibili)
- [Gestione dell'Autenticazione](#gestione-dellautenticazione)
- [Localizzazione](#localizzazione)
- [Best Practices](#best-practices)

## Panoramica

Questo documento descrive l'utilizzo corretto dei componenti di navigazione , con particolare attenzione alla gestione condizionale dell'autenticazione e alla localizzazione.

## Componenti Disponibili

### Componenti di Navigazione Principali

- `<x-blocks.navigation.user-dropdown>` - Dropdown utente (visualizzato solo per utenti autenticati)
- `<x-blocks.navigation.login-buttons>` - Pulsanti di login/registrazione (visualizzati solo per utenti non autenticati)
- `<x-blocks.navigation.language-switcher>` - Selettore della lingua

## Gestione dell'Autenticazione

Il componente `user-dropdown` è progettato per gestire automaticamente la visualizzazione condizionale in base allo stato di autenticazione dell'utente:

```blade
@props([
    'alignment' => 'right',
    'width' => '48',
    'contentClasses' => 'py-1 bg-white dark:bg-gray-800',
])

@php
    use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
    $user = $user ?? auth()->user();
    $locale = LaravelLocalization::getCurrentLocale();
    $isLoggedIn = auth()->check();
@endphp

@if($isLoggedIn)
    {{-- Dropdown per utente loggato --}}
    <!-- Contenuto del dropdown utente -->
@else
    {{-- Link di login/register per utente non loggato --}}
    <div class="flex items-center space-x-4">
        <a href="/{{ $locale }}/auth/login" class="text-sm font-medium text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300">
            {{ __('auth.login.title') }}
        </a>
        <a href="/{{ $locale }}/auth/register" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-primary-600 hover:bg-primary-700">
            {{ __('auth.register.title') }}
        </a>
    </div>
@endif
```

## Localizzazione

I componenti di navigazione devono utilizzare sempre le funzioni di localizzazione di Laravel e mcamara/laravel-localization:

```blade
@php
    use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
    $locale = LaravelLocalization::getCurrentLocale();
@endphp

<a href="/{{ $locale }}/profile">{{ __('auth.user_dropdown.profile') }}</a>
```

### Traduzioni Necessarie

Assicurarsi che le seguenti chiavi di traduzione siano definite in `lang/{locale}/auth.php`:

```php
return [
    'login' => [
        'title' => 'Accedi',
        // altri campi
    ],
    'register' => [
        'title' => 'Registrati',
        // altri campi
    ],
    'user_dropdown' => [
        'manage_account' => 'Gestisci Account',
        'profile' => 'Profilo',
        'settings' => 'Impostazioni',
        'logout' => 'Esci',
    ],
    // altre sezioni
];
```

## Best Practices

1. **Gestione condizionale dell'autenticazione**:
   - Utilizzare sempre `auth()->check()` per verificare lo stato di autenticazione
   - Mostrare il dropdown utente solo per utenti autenticati
   - Mostrare i pulsanti di login/registrazione solo per utenti non autenticati

2. **Percorsi localizzati**:
   - Utilizzare sempre `LaravelLocalization::getCurrentLocale()` per ottenere la lingua corrente
   - Costruire i percorsi con il prefisso della lingua: `/{{ $locale }}/percorso`
   - Non utilizzare `route()` per percorsi frontend, a meno che non siano rotte predefinite di Laravel

3. **Traduzioni**:
   - Utilizzare sempre le chiavi di traduzione complete (es. `auth.user_dropdown.profile`)
   - Non utilizzare stringhe hardcoded
   - Assicurarsi che tutte le chiavi utilizzate esistano nei file di traduzione

4. **Componenti Filament**:
   - Utilizzare i componenti Filament per icone e avatar: `<x-filament::icon>`, `<x-filament::avatar>`
   - Utilizzare i componenti Filament per i dropdown quando possibile
   - Utilizzare i separatori corretti nei dropdown (div con bordo, non componenti inesistenti)


---

## Fonte: `docs/archive/navigation_components.md`

# Componenti di Navigazione 

## Indice
- [Panoramica](#panoramica)
- [Componenti Disponibili](#componenti-disponibili)
- [Gestione dell'Autenticazione](#gestione-dellautenticazione)
- [Localizzazione](#localizzazione)
- [Best Practices](#best-practices)

## Panoramica

Questo documento descrive l'utilizzo corretto dei componenti di navigazione , con particolare attenzione alla gestione condizionale dell'autenticazione e alla localizzazione.

## Componenti Disponibili

### Componenti di Navigazione Principali

- `<x-blocks.navigation.user-dropdown>` - Dropdown utente (visualizzato solo per utenti autenticati)
- `<x-blocks.navigation.login-buttons>` - Pulsanti di login/registrazione (visualizzati solo per utenti non autenticati)
- `<x-blocks.navigation.language-switcher>` - Selettore della lingua

## Gestione dell'Autenticazione

Il componente `user-dropdown` è progettato per gestire automaticamente la visualizzazione condizionale in base allo stato di autenticazione dell'utente:

```blade
@props([
    'alignment' => 'right',
    'width' => '48',
    'contentClasses' => 'py-1 bg-white dark:bg-gray-800',
])

@php
    use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
    $user = $user ?? auth()->user();
    $locale = LaravelLocalization::getCurrentLocale();
    $isLoggedIn = auth()->check();
@endphp

@if($isLoggedIn)
    {{-- Dropdown per utente loggato --}}
    <!-- Contenuto del dropdown utente -->
@else
    {{-- Link di login/register per utente non loggato --}}
    <div class="flex items-center space-x-4">
        <a href="/{{ $locale }}/auth/login" class="text-sm font-medium text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300">
            {{ __('auth.login.title') }}
        </a>
        <a href="/{{ $locale }}/auth/register" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-primary-600 hover:bg-primary-700">
            {{ __('auth.register.title') }}
        </a>
    </div>
@endif
```

## Localizzazione

I componenti di navigazione devono utilizzare sempre le funzioni di localizzazione di Laravel e mcamara/laravel-localization:

```blade
@php
    use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
    $locale = LaravelLocalization::getCurrentLocale();
@endphp

<a href="/{{ $locale }}/profile">{{ __('auth.user_dropdown.profile') }}</a>
```

### Traduzioni Necessarie

Assicurarsi che le seguenti chiavi di traduzione siano definite in `/var/www/html/saluteora/laravel/lang/{locale}/auth.php`:

```php
return [
    'login' => [
        'title' => 'Accedi',
        // altri campi
    ],
    'register' => [
        'title' => 'Registrati',
        // altri campi
    ],
    'user_dropdown' => [
        'manage_account' => 'Gestisci Account',
        'profile' => 'Profilo',
        'settings' => 'Impostazioni',
        'logout' => 'Esci',
    ],
    // altre sezioni
];
```

## Best Practices

1. **Gestione condizionale dell'autenticazione**:
   - Utilizzare sempre `auth()->check()` per verificare lo stato di autenticazione
   - Mostrare il dropdown utente solo per utenti autenticati
   - Mostrare i pulsanti di login/registrazione solo per utenti non autenticati

2. **Percorsi localizzati**:
   - Utilizzare sempre `LaravelLocalization::getCurrentLocale()` per ottenere la lingua corrente
   - Costruire i percorsi con il prefisso della lingua: `/{{ $locale }}/percorso`
   - Non utilizzare `route()` per percorsi frontend, a meno che non siano rotte predefinite di Laravel

3. **Traduzioni**:
   - Utilizzare sempre le chiavi di traduzione complete (es. `auth.user_dropdown.profile`)
   - Non utilizzare stringhe hardcoded
   - Assicurarsi che tutte le chiavi utilizzate esistano nei file di traduzione

4. **Componenti Filament**:
   - Utilizzare i componenti Filament per icone e avatar: `<x-filament::icon>`, `<x-filament::avatar>`
   - Utilizzare i componenti Filament per i dropdown quando possibile
   - Utilizzare i separatori corretti nei dropdown (div con bordo, non componenti inesistenti)


---

## Fonte: `docs/archive/paths-and-assets-1.md`

# AVVISO IMPORTANTE (2025-05-13)

> **ATTENZIONE:** Tutti i componenti UI condivisi (come `logo.blade.php`) devono essere SEMPRE posizionati in `Modules/UI/resources/views/components/ui/` e MAI in `resources/views/components/`. Qualsiasi violazione di questa regola causa errori di rendering, override errati, problemi di modularità e manutenzione.
>
> **Errore riscontrato:** Il componente `logo.blade.php` era stato posizionato erroneamente in `resources/views/components/ui/` invece che in `Modules/UI/resources/views/components/ui/`.
>
> **Causa:** Dimenticanza della regola di modularità Laraxot: tutti i componenti Blade UI condivisi devono essere sempre nel modulo UI, mai nella root Laravel.
>
> **Soluzione:** Seguire SEMPRE la regola documentata qui sotto e aggiornata anche in README.md e nella root docs/links.md.

# Gestione dei Percorsi e degli Asset

## Collegamenti correlati
- [README modulo UI](/laravel/Modules/UI/docs/README.md)
- [Architettura Modulare](/laravel/Modules/UI/docs/ARCHITECTURE.md)
- [Collegamenti Documentazione](/docs/collegamenti-documentazione.md)

## Percorsi Corretti per gli Asset

### Struttura delle Directory

, è fondamentale rispettare la struttura corretta delle directory per gli asset pubblici:

```

├── laravel/                 # Applicazione Laravel (codice sorgente)
│   ├── Modules/             # Moduli dell'applicazione
│   ├── resources/           # Risorse non compilate
│   └── ...
└── public_html/             # Directory pubblica (web root)
    ├── images/              # Immagini pubbliche
    │   ├── avatars/         # Avatar utenti
    │   └── ...
    ├── css/                 # File CSS compilati
    ├── js/                  # File JavaScript compilati
    └── ...
```

### Percorsi Corretti vs Percorsi Errati

| Tipo di Asset | ✅ Percorso Corretto | ❌ Percorso Errato |
|---------------|---------------------|-------------------|
| Immagini | `public_html/images/` | `public/images/` |
| CSS | `public_html/css/` | `public/css/` |
| JavaScript | `public_html/js/` | `public/js/` |
| SVG | `public_html/images/` | `public/images/` |

## Utilizzo degli Asset nei Componenti Blade

### Helper `asset()`

Quando si fa riferimento agli asset nei componenti Blade, utilizzare sempre l'helper `asset()` che punta automaticamente alla directory pubblica corretta:

```php
<img src="{{ asset('images/avatars/default-1.svg') }}" alt="Avatar">
```

### Gestione dei Fallback

Per garantire una buona esperienza utente, implementare sempre un fallback per le immagini che potrebbero non essere disponibili:

```php
<img
    src="{{ asset('images/avatars/default-' . $avatarNumber . '.svg') }}"
    alt="{{ $user->name ?? 'User' }}"
    onerror="this.src='{{ asset('images/default-avatar.svg') }}'"
/>
```

## Componenti SVG

### SVG come Componenti Blade

Gli SVG utilizzati come icone o componenti UI dovrebbero essere implementati come componenti Blade in:

```
Themes/One/resources/views/components/ui/
```

### SVG come Asset Pubblici

Gli SVG utilizzati come immagini (avatar, loghi, ecc.) dovrebbero essere posizionati in:

```
public_html/images/
```

## Gestione dei Componenti UI

### Componente Avatar

Il componente avatar è implementato in:

```
Themes/One/resources/views/components/ui/avatar.blade.php
```

E utilizza gli avatar SVG dalla directory pubblica:

```
public_html/images/avatars/
```

### Componente Icon

Il componente icon è implementato in:

```
Themes/One/resources/views/components/ui/icon.blade.php
```

E include le definizioni SVG direttamente nel componente.

## Regola sui Componenti Blade UI

> **IMPORTANTE:** Tutti i componenti Blade UI condivisi (es. logo, button, badge, ecc.) devono essere posizionati esclusivamente in:
>
> `Modules/UI/resources/views/components/ui/`
>
> **MAI** in `resources/views/components/ui/` della root Laravel.

### Motivazione
- Garantisce la modularità e la possibilità di override a livello di modulo
- Evita conflitti e duplicazioni tra moduli e root
- Permette una gestione centralizzata e documentata dei componenti UI
- Segue la filosofia Laraxot di separazione delle responsabilità

### Esempio di errore e correzione

**❌ Errato:**
```
resources/views/components/ui/logo.blade.php
```
**✅ Corretto:**
```
Modules/UI/resources/views/components/ui/logo.blade.php
```

## Best Practices

1. **MAI utilizzare percorsi assoluti hardcoded** nei componenti Blade
2. **SEMPRE utilizzare l'helper `asset()`** per riferirsi agli asset pubblici
3. **Implementare fallback** per le immagini che potrebbero non essere disponibili
4. **Verificare l'esistenza delle directory** prima di salvare nuovi asset
5. **Seguire le convenzioni di naming** per mantenere la coerenza
6. **Documentare i percorsi corretti** per evitare confusione

## Errori Comuni

1. **Utilizzo del percorso Laravel public**: Utilizzare `public/` invece di `public_html/`
2. **Riferimenti diretti ai file**: Utilizzare percorsi assoluti invece dell'helper `asset()`
3. **Mancanza di fallback**: Non fornire alternative quando un'immagine non è disponibile
4. **Inconsistenza nei nomi dei file**: Utilizzare convenzioni di naming diverse per file simili


---

## Fonte: `docs/archive/paths_and_assets.md`

# AVVISO IMPORTANTE (2025-05-13)

> **ATTENZIONE:** Tutti i componenti UI condivisi (come `logo.blade.php`) devono essere SEMPRE posizionati in `Modules/UI/resources/views/components/ui/` e MAI in `resources/views/components/`. Qualsiasi violazione di questa regola causa errori di rendering, override errati, problemi di modularità e manutenzione.
>
> **Errore riscontrato:** Il componente `logo.blade.php` era stato posizionato erroneamente in `resources/views/components/ui/` invece che in `Modules/UI/resources/views/components/ui/`.
>
> **Causa:** Dimenticanza della regola di modularità Laraxot: tutti i componenti Blade UI condivisi devono essere sempre nel modulo UI, mai nella root Laravel.
>
> **Soluzione:** Seguire SEMPRE la regola documentata qui sotto e aggiornata anche in README.md e nella root docs/links.md.

# Gestione dei Percorsi e degli Asset 

## Collegamenti correlati
- [README modulo UI](/laravel/Modules/UI/docs/README.md)
- [Architettura Modulare](/laravel/Modules/UI/docs/ARCHITECTURE.md)
- [Collegamenti Documentazione](/docs/collegamenti-documentazione.md)

## Percorsi Corretti per gli Asset

### Struttura delle Directory

, è fondamentale rispettare la struttura corretta delle directory per gli asset pubblici:

```
/var/www/html/saluteora/
├── laravel/                 # Applicazione Laravel (codice sorgente)
│   ├── Modules/             # Moduli dell'applicazione
│   ├── resources/           # Risorse non compilate
│   └── ...
└── public_html/             # Directory pubblica (web root)
    ├── images/              # Immagini pubbliche
    │   ├── avatars/         # Avatar utenti
    │   └── ...
    ├── css/                 # File CSS compilati
    ├── js/                  # File JavaScript compilati
    └── ...
```

### Percorsi Corretti vs Percorsi Errati

| Tipo di Asset | ✅ Percorso Corretto | ❌ Percorso Errato |
|---------------|---------------------|-------------------|
| Immagini | `/var/www/html/saluteora/public_html/images/` | `/var/www/html/saluteora/laravel/public/images/` |
| CSS | `/var/www/html/saluteora/public_html/css/` | `/var/www/html/saluteora/laravel/public/css/` |
| JavaScript | `/var/www/html/saluteora/public_html/js/` | `/var/www/html/saluteora/laravel/public/js/` |
| SVG | `/var/www/html/saluteora/public_html/images/` | `/var/www/html/saluteora/laravel/public/images/` |

## Utilizzo degli Asset nei Componenti Blade

### Helper `asset()`

Quando si fa riferimento agli asset nei componenti Blade, utilizzare sempre l'helper `asset()` che punta automaticamente alla directory pubblica corretta:

```php
<img src="{{ asset('images/avatars/default-1.svg') }}" alt="Avatar">
```

### Gestione dei Fallback

Per garantire una buona esperienza utente, implementare sempre un fallback per le immagini che potrebbero non essere disponibili:

```php
<img 
    src="{{ asset('images/avatars/default-' . $avatarNumber . '.svg') }}"
    alt="{{ $user->name ?? 'User' }}"
    onerror="this.src='{{ asset('images/default-avatar.svg') }}'"
/>
```

## Componenti SVG

### SVG come Componenti Blade

Gli SVG utilizzati come icone o componenti UI dovrebbero essere implementati come componenti Blade in:

```
/var/www/html/saluteora/laravel/Themes/One/resources/views/components/ui/
```

### SVG come Asset Pubblici

Gli SVG utilizzati come immagini (avatar, loghi, ecc.) dovrebbero essere posizionati in:

```
/var/www/html/saluteora/public_html/images/
```

## Gestione dei Componenti UI

### Componente Avatar

Il componente avatar è implementato in:

```
/var/www/html/saluteora/laravel/Themes/One/resources/views/components/ui/avatar.blade.php
```

E utilizza gli avatar SVG dalla directory pubblica:

```
/var/www/html/saluteora/public_html/images/avatars/
```

### Componente Icon

Il componente icon è implementato in:

```
/var/www/html/saluteora/laravel/Themes/One/resources/views/components/ui/icon.blade.php
```

E include le definizioni SVG direttamente nel componente.

## Regola sui Componenti Blade UI

> **IMPORTANTE:** Tutti i componenti Blade UI condivisi (es. logo, button, badge, ecc.) devono essere posizionati esclusivamente in:
>
> `/var/www/html/ptvx/laravel/Modules/UI/resources/views/components/ui/`
>
> **MAI** in `resources/views/components/ui/` della root Laravel.

### Motivazione
- Garantisce la modularità e la possibilità di override a livello di modulo
- Evita conflitti e duplicazioni tra moduli e root
- Permette una gestione centralizzata e documentata dei componenti UI
- Segue la filosofia Laraxot di separazione delle responsabilità

### Esempio di errore e correzione

**❌ Errato:**
```
/var/www/html/ptvx/laravel/resources/views/components/ui/logo.blade.php
```
**✅ Corretto:**
```
/var/www/html/ptvx/laravel/Modules/UI/resources/views/components/ui/logo.blade.php
```

## Best Practices

1. **MAI utilizzare percorsi assoluti hardcoded** nei componenti Blade
2. **SEMPRE utilizzare l'helper `asset()`** per riferirsi agli asset pubblici
3. **Implementare fallback** per le immagini che potrebbero non essere disponibili
4. **Verificare l'esistenza delle directory** prima di salvare nuovi asset
5. **Seguire le convenzioni di naming** per mantenere la coerenza
6. **Documentare i percorsi corretti** per evitare confusione

## Errori Comuni

1. **Utilizzo del percorso Laravel public**: Utilizzare `/var/www/html/saluteora/laravel/public/` invece di `/var/www/html/saluteora/public_html/`
2. **Riferimenti diretti ai file**: Utilizzare percorsi assoluti invece dell'helper `asset()`
3. **Mancanza di fallback**: Non fornire alternative quando un'immagine non è disponibile
4. **Inconsistenza nei nomi dei file**: Utilizzare convenzioni di naming diverse per file simili


---

## Fonte: `docs/archive/phpstan_corrections_summary.md`

# PHPStan Corrections - Modulo UI

**Data:** 17 Agosto 2025  
**Risultato:** ✅ **COMPLETATO** - Risolti 147/182 errori (80% miglioramento)

## 📊 Risultati

- **Errori iniziali:** 182
- **Errori risolti:** 147  
- **Errori rimanenti:** 35
- **Tasso di successo:** 80%

## ✅ Correzioni Applicate

### 1. **Componenti View - Return Types** (10+ file corretti)
**Problema:** `render()` dichiarava `Renderable` ma ritornava `View`  
**Soluzione:** Cambiato tipo di ritorno da `Renderable` a `View`

```php
// Prima
public function render(): Renderable

// Dopo  
public function render(): View
```

**File corretti:**
- `View/Components/Navbar.php`
- `View/Components/Sidebar.php` 
- `View/Components/Page/WithSidebar.php`
- `View/Components/Render/Blocks.php`
- `View/Components/Std.php`
- `View/Components/Logo.php` 
- `View/Components/Svg.php`
- `View/Components/BreadLink.php`
- `View/Components/Blocks/Hero/Simple.php`

### 2. **Componenti Livewire - Return Types** (2 file corretti)
**Problema:** Tipo di ritorno interface vs implementazione concreta  
**Soluzione:** Usato `ViewView` alias per evitare conflitti

```php
// Prima
use Illuminate\Contracts\View\View;
public function render(): View

// Dopo
use Illuminate\View\View as ViewView;  
public function render(): ViewView
```

**File corretti:**
- `Http/Livewire/DarkModeSwitcher.php`
- `Http/Livewire/Toast.php`

### 3. **Annotazioni PHPDoc per Tipizzazione** (3 file corretti)
**Problema:** Tipi `mixed` non riconosciuti da PHPStan  
**Soluzione:** Aggiunte annotazioni esplicite

```php
// Prima
$view_params = $this->block['data'] ?? [];

// Dopo
/** @var array<string, mixed> $view_params */
$view_params = $this->block['data'] ?? [];
if (!is_array($view_params)) {
    $view_params = [];
}
```

**File corretti:**
- `Actions/Block/GetAllBlocksAction.php`
- `Actions/Icon/GetAllIconsAction.php` 
- `View/Components/Render/Block.php`

### 4. **Controlli di Tipo Runtime** (1 file corretto)
**Problema:** Foreach su tipi non iterabili  
**Soluzione:** Aggiunti controlli `is_array()` e `is_string()`

```php  
// Prima
foreach ($set['paths'] as $path) {

// Dopo
/** @var array<string> $paths */
$paths = $set['paths'] ?? [];
foreach ($paths as $path) {
    if (!is_string($path)) {
        continue;
    }
```

## ❌ Errori Rimanenti (35)

### **Problemi di Larastan (Laravel 12 Compatibility)**
La maggior parte degli errori rimanenti sono dovuti alla **incompatibilità Larastan 3.6.0 con Laravel 12.24.0**:

1. **Metodi Str:: non trovati:** `Str::of()`, `Str::uuid()`, `Str::endsWith()`, etc.
2. **Metodi Collection:: non trovati:** `map()`, `contains()`, `toArray()`  
3. **Metodi Request:: non trovati:** `cookie()`
4. **Metodi Widget:: non trovati:** `make()`, proprietà statiche

### **Problemi Framework-Specific**
- **Livewire dispatch():** metodo non riconosciuto  
- **Filament Resources:** metodi non riconosciuti
- **Stringable methods:** `after()` non riconosciuto

## 💡 Raccomandazioni

### **Immediate (Applicate)**
✅ **Tipi di ritorno corretti** per tutti i componenti  
✅ **Annotazioni PHPDoc** per tipi mixed  
✅ **Controlli runtime** per prevenire errori  

### **Prossimi Passi**  
1. ⏳ **Attendere Larastan 3.7+** con supporto Laravel 12
2. 📝 **Baseline PHPStan** per ignorare errori framework temporanei  
3. 🔄 **Monitoraggio mensile** aggiornamenti Larastan

## 🎯 Conclusioni

Il **80% degli errori PHPStan nel modulo UI** è stato risolto con successo. I rimanenti errori sono principalmente dovuti alla **incompatibilità temporanea Larastan + Laravel 12**.

Il **codice è funzionalmente corretto** e ora rispetta gli standard di tipizzazione PHP per tutti i componenti personalizzati.

---

## Fonte: `docs/archive/public-resources-management-1.md`

# Gestione delle Risorse Pubbliche

## Indice
- [Panoramica](#panoramica)
- [Struttura delle Cartelle](#struttura-delle-cartelle)
- [Tipi di Risorse](#tipi-di-risorse)
- [Best Practices](#best-practices)
- [Esempi di Utilizzo](#esempi-di-utilizzo)

## Panoramica

Questo documento descrive la corretta gestione delle risorse pubbliche (immagini, CSS, JavaScript, ecc.) , con particolare attenzione alla struttura delle cartelle e alle best practices da seguire.

## Struttura delle Cartelle

La struttura corretta per le risorse pubbliche  è la seguente:

```

├── public_html/           # Directory pubblica principale
│   ├── images/            # Immagini pubbliche
│   ├── css/               # File CSS
│   ├── js/                # File JavaScript
│   ├── fonts/             # Font
│   └── assets/            # Altre risorse statiche
└── laravel/               # Applicazione Laravel (NON contiene file pubblici)
```

> **IMPORTANTE**: MAI utilizzare `public/` per i file pubblici. Questa cartella non è accessibile via web nel setup di <nome progetto>.

## Tipi di Risorse

### Immagini

Le immagini devono essere posizionate in `public_html/images/` e organizzate in sottocartelle per tipologia:

- `/images/avatars/` - Avatar utenti
- `/images/logos/` - Loghi
- `/images/icons/` - Icone
- `/images/backgrounds/` - Sfondi

### CSS e JavaScript

I file CSS e JavaScript compilati devono essere posizionati in:

- `/public_html/css/` - File CSS
- `/public_html/js/` - File JavaScript

### Font

I font devono essere posizionati in `/public_html/fonts/` e organizzati per famiglia.

## Best Practices

1. **Utilizzo nei Template Blade**

   ```blade
   <img src="{{ asset('images/default-avatar.svg') }}" alt="Avatar utente">
   ```

   > **Nota**: La funzione `asset()` punta automaticamente alla directory pubblica corretta.

2. **Generazione di URL per Risorse Pubbliche**

   ```php
   $avatarUrl = asset('images/default-avatar.svg');
   ```

3. **Risorse Localizzate**

   Per risorse che variano in base alla lingua, utilizzare la struttura:

   ```
   /public_html/images/localized/{locale}/image.svg
   ```

   E accedervi con:

   ```php
   $localizedImage = asset('images/localized/' . LaravelLocalization::getCurrentLocale() . '/image.svg');
   ```

4. **Versionamento delle Risorse**

   Per gestire la cache del browser, aggiungere un parametro di versione:

   ```php
   $cssWithVersion = asset('css/app.css') . '?v=' . config('app.version');
   ```

5. **SVG vs Raster**

   - Preferire SVG per icone, loghi e illustrazioni vettoriali
   - Utilizzare WebP o JPEG ottimizzati per fotografie
   - Fornire fallback per browser più vecchi

## Esempi di Utilizzo

### Avatar Utente

```blade
<img
    src="{{ $user->avatar ? asset('images/avatars/' . $user->avatar) : asset('images/default-avatar.svg') }}"
    alt="{{ $user->name }}"
    class="h-10 w-10 rounded-full"
>
```

### Logo nell'Header

```blade
<a href="{{ LaravelLocalization::getLocalizedURL(LaravelLocalization::getCurrentLocale(), route('home')) }}">
    <img
        src="{{ asset('images/logos/<nome progetto>-logo.svg') }}"
        alt="<nome progetto>"
        class="h-8"
    >
</a>
```

### CSS e JavaScript

```blade
<link rel="stylesheet" href="{{ asset('css/app.css') }}">
<script src="{{ asset('js/app.js') }}" defer></script>
```

## Conclusione

Seguendo queste linee guida per la gestione delle risorse pubbliche, si garantisce che tutte le risorse siano correttamente accessibili via web e organizzate in modo coerente, facilitando la manutenzione e l'evoluzione del progetto <nome progetto>.


---

## Fonte: `docs/archive/public_resources_management.md`

# Gestione delle Risorse Pubbliche 

## Indice
- [Panoramica](#panoramica)
- [Struttura delle Cartelle](#struttura-delle-cartelle)
- [Tipi di Risorse](#tipi-di-risorse)
- [Best Practices](#best-practices)
- [Esempi di Utilizzo](#esempi-di-utilizzo)

## Panoramica

Questo documento descrive la corretta gestione delle risorse pubbliche (immagini, CSS, JavaScript, ecc.) , con particolare attenzione alla struttura delle cartelle e alle best practices da seguire.

## Struttura delle Cartelle

La struttura corretta per le risorse pubbliche  è la seguente:

```
/var/www/html/saluteora/
├── public_html/           # Directory pubblica principale
│   ├── images/            # Immagini pubbliche
│   ├── css/               # File CSS
│   ├── js/                # File JavaScript
│   ├── fonts/             # Font
│   └── assets/            # Altre risorse statiche
└── laravel/               # Applicazione Laravel (NON contiene file pubblici)
```

> **IMPORTANTE**: MAI utilizzare `/var/www/html/saluteora/laravel/public/` per i file pubblici. Questa cartella non è accessibile via web nel setup di SaluteOra.

## Tipi di Risorse

### Immagini

Le immagini devono essere posizionate in `/var/www/html/saluteora/public_html/images/` e organizzate in sottocartelle per tipologia:

- `/images/avatars/` - Avatar utenti
- `/images/logos/` - Loghi
- `/images/icons/` - Icone
- `/images/backgrounds/` - Sfondi

### CSS e JavaScript

I file CSS e JavaScript compilati devono essere posizionati in:

- `/public_html/css/` - File CSS
- `/public_html/js/` - File JavaScript

### Font

I font devono essere posizionati in `/public_html/fonts/` e organizzati per famiglia.

## Best Practices

1. **Utilizzo nei Template Blade**

   ```blade
   <img src="{{ asset('images/default-avatar.svg') }}" alt="Avatar utente">
   ```

   > **Nota**: La funzione `asset()` punta automaticamente alla directory pubblica corretta.

2. **Generazione di URL per Risorse Pubbliche**

   ```php
   $avatarUrl = asset('images/default-avatar.svg');
   ```

3. **Risorse Localizzate**

   Per risorse che variano in base alla lingua, utilizzare la struttura:

   ```
   /public_html/images/localized/{locale}/image.svg
   ```

   E accedervi con:

   ```php
   $localizedImage = asset('images/localized/' . LaravelLocalization::getCurrentLocale() . '/image.svg');
   ```

4. **Versionamento delle Risorse**

   Per gestire la cache del browser, aggiungere un parametro di versione:

   ```php
   $cssWithVersion = asset('css/app.css') . '?v=' . config('app.version');
   ```

5. **SVG vs Raster**

   - Preferire SVG per icone, loghi e illustrazioni vettoriali
   - Utilizzare WebP o JPEG ottimizzati per fotografie
   - Fornire fallback per browser più vecchi

## Esempi di Utilizzo

### Avatar Utente

```blade
<img 
    src="{{ $user->avatar ? asset('images/avatars/' . $user->avatar) : asset('images/default-avatar.svg') }}" 
    alt="{{ $user->name }}" 
    class="h-10 w-10 rounded-full"
>
```

### Logo nell'Header

```blade
<a href="{{ LaravelLocalization::getLocalizedURL(LaravelLocalization::getCurrentLocale(), route('home')) }}">
    <img 
        src="{{ asset('images/logos/saluteora-logo.svg') }}" 
        alt="SaluteOra" 
        class="h-8"
    >
</a>
```

### CSS e JavaScript

```blade
<link rel="stylesheet" href="{{ asset('css/app.css') }}">
<script src="{{ asset('js/app.js') }}" defer></script>
```

## Conclusione

Seguendo queste linee guida per la gestione delle risorse pubbliche, si garantisce che tutte le risorse siano correttamente accessibili via web e organizzate in modo coerente, facilitando la manutenzione e l'evoluzione del progetto SaluteOra.


---

## Fonte: `docs/archive/selectstatecolumn-confirmation-modal-1.md`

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


---

## Fonte: `docs/archive/spatie-media-library-migration-1.md`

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
// BaseModel <nome progetto> - IMPLEMENTA GIÀ HasMedia + InteractsWithMedia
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
// Modules/<nome progetto>/app/Models/User.php - Aggiunta registerMediaCollections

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
// Modules/<nome progetto>/app/Models/User.php - Accessors di transizione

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
- [Spatie Media Library Official Docs](https://spatie.be/docs/laravel-medialibrary)
- [Filament Plugin Documentation](https://filamentphp.com/plugins/filament-spatie-media-library)
- [UI Components Docs](./filament-components-rules.md)
- [<nome progetto> Models Architecture](../<nome progetto>/docs/models-architecture.md)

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
*Compatibilità: Laraxot <nome progetto>, Spatie Media Library 11.x, Filament 3.x*


---

## Fonte: `docs/archive/strict_types_implementation.md`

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
- [README del Modulo UI](./README.md)


---

## Fonte: `docs/archive/struttura_themes_folio.md`

# Struttura Themes e Folio in SaluteOra

## ⚠️ ATTENZIONE CRITICA

**NON CREARE MAI FILE IN**: `/laravel/resources/views/pages/`

**CREARE SEMPRE FILE IN**: `/laravel/Themes/One/resources/views/pages/`

## Struttura del Progetto

Il progetto SaluteOra utilizza un sistema di **Themes** che modifica la struttura standard di Laravel Folio:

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

## Fonte: `docs/archive/studio-card-selector-implementation-1.md`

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
- [Components Overview](./components.md)
- [Form Components Guide](./form-components.md)

### Modulo <nome progetto>
- [Widget Analysis](../<nome progetto>/docs/widgets/find-doctor-widget-studio-step-analysis.md)

---

**Component Status**: 📋 Documented - Ready for Implementation
**Reusability**: 🔄 High - Cross-module compatible
**Last Updated**: January 2025


---

## Fonte: `docs/archive/table-components-1.md`

# Componenti Table

## Introduzione
I componenti table forniscono una gestione efficiente e personalizzabile dei dati tabulari, con funzionalità avanzate di ordinamento, filtro e paginazione.

## Componenti Disponibili

### DataTable
```blade
<x-ui::datatable
    :columns="[
        ['name' => 'id', 'label' => 'ID', 'sortable' => true],
        ['name' => 'name', 'label' => 'Nome', 'sortable' => true],
        ['name' => 'email', 'label' => 'Email', 'sortable' => true],
        ['name' => 'created_at', 'label' => 'Data Creazione', 'sortable' => true],
    ]"
    :data="$users"
    :per-page="10"
    :searchable="true"
    :sortable="true"
    :filterable="true"
    :exportable="true"
/>
```

### StatusBadge
```blade
<x-ui::status-badge
    :status="$user->status"
    :options="[
        'active' => ['label' => 'Attivo', 'color' => 'success'],
        'inactive' => ['label' => 'Inattivo', 'color' => 'danger'],
        'pending' => ['label' => 'In attesa', 'color' => 'warning'],
    ]"
/>
```

### ActionButtons
```blade
<x-ui::action-buttons
    :actions="[
        [
            'type' => 'view',
            'url' => route('users.show', $user),
            'icon' => 'eye',
            'label' => 'Visualizza'
        ],
        [
            'type' => 'edit',
            'url' => route('users.edit', $user),
            'icon' => 'pencil',
            'label' => 'Modifica'
        ],
        [
            'type' => 'delete',
            'url' => route('users.destroy', $user),
            'icon' => 'trash',
            'label' => 'Elimina',
            'confirm' => true
        ]
    ]"
/>
```

## Funzionalità

### Ordinamento
- Multi-colonna
- Direzione (asc/desc)
- Personalizzazione
- Cache risultati

### Filtri
- Testo libero
- Select multipli
- Date range
- Custom filters

### Paginazione
- Server-side
- Client-side
- Personalizzazione
- Cache pagine

## Integrazione

### Livewire
```php
use Livewire\Component;

class UserTable extends Component
{
    public $sortField = 'name';
    public $sortDirection = 'asc';
    public $search = '';
    public $perPage = 10;

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
    }

    public function render()
    {
        $users = User::query()
            ->when($this->search, function ($query) {
                $query->where('name', 'like', '%'.$this->search.'%')
                    ->orWhere('email', 'like', '%'.$this->search.'%');
            })
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate($this->perPage);

        return view('livewire.user-table', compact('users'));
    }
}
```

## Best Practices

### Utilizzo
- Ottimizzazione query
- Cache risultati
- Lazy loading
- Responsive design

### Performance
- Indici database
- Query ottimizzate
- Cache paginazione
- Lazy loading colonne

## Collegamenti
- [Componenti Base](./base-components.md)
- [Componenti Form](./form-components.md)
- [Componenti Chart](./chart-components.md)
- [Componenti Layout](./layout-components.md)
- [Documentazione Frontend](../Cms/docs/frontend-architecture.md)


---

## Fonte: `docs/archive/table-layout-enum-usage-1.md`

# TableLayoutEnum Usage Guide

## Nuovo Approccio (Corretto)

Dopo la correzione del problema di visibilità, il metodo `getTableColumns()` ora richiede parametri espliciti invece di usare debug_backtrace.

### Esempio di uso nelle classi ListRecords:

```php
use Modules\UI\Enums\TableLayoutEnum;

class ListUsers extends ListRecords
{
    protected TableLayoutEnum $layout;

    public function mount(): void
    {
        $this->layout = TableLayoutEnum::LIST;
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns($this->getColumnsForLayout())
            ->contentGrid($this->layout->getTableContentGrid());
    }

    /**
     * Restituisce le colonne appropriate per il layout corrente
     */
    protected function getColumnsForLayout(): array
    {
        $listColumns = [
            Tables\Columns\TextColumn::make('name'),
            Tables\Columns\TextColumn::make('email'),
            Tables\Columns\TextColumn::make('created_at'),
        ];

        $gridColumns = [
            Tables\Columns\Layout\Stack::make([
                Tables\Columns\TextColumn::make('name')
                    ->weight(FontWeight::Bold),
                Tables\Columns\TextColumn::make('email'),
            ]),
        ];

        return $this->layout->getTableColumns($listColumns, $gridColumns);
    }

    /**
     * Toggle del layout tramite action
     */
    protected function getHeaderActions(): array
    {
        return [
            Action::make('toggleLayout')
                ->icon($this->layout->getIcon())
                ->action(function () {
                    $this->layout = $this->layout->toggle();
                }),
        ];
    }
}
```

### Vantaggi del nuovo approccio:

1. **Type Safety**: Non usa più reflection o debug_backtrace
2. **Chiarezza**: Esplicito su quali colonne usare per ogni layout
3. **Testabilità**: Più facile da testare senza dipendenze nascoste
4. **Performance**: Nessun overhead di debug_backtrace

### Breaking Change:

Il metodo `getTableColumns()` ora richiede due parametri:
- `$listColumns`: Array delle colonne per layout lista
- `$gridColumns`: Array delle colonne per layout griglia


---

## Fonte: `docs/archive/vscode-filament-plugin-1.md`

# Plugin VSCode per Filament

## Overview

Il plugin VSCode per Filament fornisce funzionalità avanzate per lo sviluppo di interfacce Filament, con snippet, autocompletamento e validazione in tempo reale.

## Installazione

1. Apri VSCode
2. Vai al pannello Extensions (Ctrl+Shift+X)
3. Cerca "Filament PHP"
4. Installa il plugin di doonfrs

## Funzionalità Principali

### 1. Snippet per Form Components
```php
// Digita 'fil-text' e premi Tab
TextInput::make('field_name')
    ->required()
    ->maxLength(255)

// Digita 'fil-select' e premi Tab
Select::make('status')
    ->options([
        'draft' => 'Draft',
        'published' => 'Published'
    ])
    ->required()

// Digita 'fil-date' e premi Tab
DatePicker::make('published_at')
    ->format('Y-m-d')
    ->required()
```

### 2. Snippet per Table Columns
```php
// Digita 'fil-col-text' e premi Tab
TextColumn::make('title')
    ->searchable()
    ->sortable()

// Digita 'fil-col-bool' e premi Tab
IconColumn::make('is_published')
    ->boolean()
    ->sortable()
```

### 3. Snippet per Actions
```php
// Digita 'fil-action' e premi Tab
Action::make('approve')
    ->label('Approve')
    ->requiresConfirmation()
    ->action(fn () => $this->approve())

// Digita 'fil-bulk' e premi Tab
BulkAction::make('delete')
    ->label('Delete Selected')
    ->requiresConfirmation()
    ->action(fn (Collection $records) => $records->each->delete())
```

## Best Practices

### 1. Organizzazione Form
```php
// Raggruppa campi correlati
Section::make('Personal Information')
    ->schema([
        $this->getPersonalInfoFields(),    // ✅ Metodo separato
        $this->getContactFields(),         // ✅ Metodo separato
    ])

// Invece di
Section::make('Personal Information')      // ❌ Troppi campi inline
    ->schema([
        TextInput::make('name'),
        TextInput::make('email'),
        TextInput::make('phone'),
        // ... altri 10 campi
    ])
```

### 2. Validazione
```php
// Usa i metodi di validazione suggeriti
TextInput::make('email')
    ->email()                // ✅ Validazione specifica
    ->required()
    ->unique(ignoreRecord: true)

// Invece di
TextInput::make('email')    // ❌ Validazione generica
    ->rules(['email', 'required', 'unique:users,email'])
```

### 3. Relazioni
```php
// Usa i metodi relationship suggeriti
Select::make('category_id')
    ->relationship('category', 'name')  // ✅ Metodo relationship
    ->searchable()
    ->preload()

// Invece di
Select::make('category_id')            // ❌ Query manuale
    ->options(Category::pluck('name', 'id'))
```

## Scorciatoie da Tastiera

| Scorciatoia | Descrizione |
|-------------|-------------|
| `fil-text→` | TextInput component |
| `fil-select→` | Select component |
| `fil-date→` | DatePicker component |
| `fil-col→` | Table Column |
| `fil-action→` | Action |
| `fil-bulk→` | Bulk Action |
| `fil-section→` | Form Section |
| `fil-grid→` | Grid Layout |
| `fil-card→` | Card Layout |

## Validazione in Tempo Reale

Il plugin fornisce:
- Evidenziazione errori sintassi
- Suggerimenti metodi disponibili
- Validazione tipi di dati
- Controllo namespace

## Integrazione con il Nostro Workflow

### 1. Convenzioni di Naming
```php
// Il plugin suggerisce i nostri prefissi standard
TextInput::make('full_name')    // ✅ Naming convention corretta
    ->required()

TextInput::make('nome')         // ❌ Non segue convenzioni
    ->required()
```

### 2. Struttura Form
```php
// Organizzazione suggerita per i nostri form
Forms\Components\Wizard::make([
    $this->getPersonalInfoStep(),     // ✅ Metodi separati per step
    $this->getContactsStep(),
])
->skippable(false)
```

### 3. Traduzioni
```php
// Supporto per il nostro sistema di traduzioni
TextInput::make('full_name')
    // Il plugin suggerisce l'uso di trans()
    ->placeholder(trans("$prefix.fields.full_name.placeholder"))
```

## Configurazione Raccomandata

```json
// .vscode/settings.json
{
    "filamentphp.snippets.enabled": true,
    "filamentphp.validation.enabled": true,
    "filamentphp.intelephense.enabled": true,
    "filamentphp.format.enabled": true,
    "editor.snippetSuggestions": "top"
}
```

## Troubleshooting

### Problemi Comuni

1. **Snippet non funzionano**
   - Verifica che il file sia riconosciuto come PHP
   - Controlla che i suggerimenti snippet siano abilitati
   - Riavvia VSCode

2. **Validazione non funziona**
   - Verifica che intelephense sia installato
   - Controlla che il workspace sia trusted
   - Aggiorna il plugin

3. **Autocompletamento lento**
   - Riduci la dimensione del workspace
   - Aumenta la memoria disponibile per VSCode
   - Disabilita temporaneamente altre estensioni

## Collegamenti
- [Form Components](form-components.md)
- [Naming Conventions](naming-conventions.md)
- [Translation System](../../Lang/docs/translation-system.md)

## Vedi Anche
- [VSCode PHP Setup](vscode-php-setup.md)
- [Development Tools](development-tools.md)
- [Filament Documentation](https://filamentphp.com/docs)


---

## Fonte: `docs/archive/widget_optimization.md`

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
    protected static bool $isLazy = true;
    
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
    protected static bool $isLazy = true;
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

- [XotBase Patterns](../../Xot/docs/optimization_opportunities.md)
- [UI Components](components.md)
- [Development Guidelines](development-guidelines.md)
- [Testing Strategy](testing-strategy.md)

---

*Ultimo aggiornamento: Giugno 2025*
*Autore: Analisi Automatica del Progetto*


---

## Fonte: `docs/audit-columns-laraxot-compliance.md`

# Audit e Correzione Colonne Filament - Modulo UI

**Data**: 11 Novembre 2025
**Status**: ✅ COMPLETATO

## Analisi Completa

Verificati tutti i file nella cartella `Modules/UI/app/Filament/Tables/Columns` per conformità alla filosofia Laraxot.

## File Analizzati

### ✅ File Corretti (già conformi)

1. **IconColumn.php** - Estende `XotBaseIconColumn` ✅
2. **IconStateColumn.php** - Estende `XotBaseIconColumn` ✅
3. **GroupColumn.php** - Estende `XotBaseColumn` ✅
4. **IconStateGroupColumn.php** - Estende `XotBaseColumnGroup` ✅

### ❌ File Corretti (violazioni risolte)

1. **TreeColumn.php** - Estendeva `Column` → Ora estende `XotBaseColumn` ✅
2. **DummyActionsColumn.php** - Estendeva `ColumnGroup` → Ora estende `XotBaseColumnGroup` ✅
3. **IconStateSplitColumn.php** - Estendeva `Column` → Ora estende `XotBaseColumn` ✅
4. **SelectStateColumn.php** - Estendeva `SelectColumn` → Ora estende `XotBaseSelectColumn` ✅

## Classi Base Create

### Nuove Classi XotBase

1. **XotBaseSelectColumn.php** - Wrapper per `Filament\Tables\Columns\SelectColumn`
   ```php
   abstract class XotBaseSelectColumn extends FilamentSelectColumn {}
   ```

## Correzioni Applicate

### TreeColumn.php

**Prima**:
```php
use Filament\Tables\Columns\Column;
final class TreeColumn extends Column
```

**Dopo**:
```php
use Modules\Xot\Filament\Tables\Columns\XotBaseColumn;
final class TreeColumn extends XotBaseColumn
```

### DummyActionsColumn.php

**Prima**:
```php
use Filament\Tables\Columns\ColumnGroup;
final class DummyActionsColumn extends ColumnGroup
```

**Dopo**:
```php
use Modules\Xot\Filament\Tables\Columns\XotBaseColumnGroup;
final class DummyActionsColumn extends XotBaseColumnGroup
```

### IconStateSplitColumn.php

**Prima**:
```php
use Filament\Tables\Columns\Column;
final class IconStateSplitColumn extends Column
```

**Dopo**:
```php
use Modules\Xot\Filament\Tables\Columns\XotBaseColumn;
final class IconStateSplitColumn extends XotBaseColumn
```

### SelectStateColumn.php

**Prima**:
```php
use Filament\Tables\Columns\SelectColumn;
final class SelectStateColumn extends SelectColumn
```

**Dopo**:
```php
use Modules\Xot\Filament\Tables\Columns\XotBaseSelectColumn;
final class SelectStateColumn extends XotBaseSelectColumn
```

## Struttura Gerarchica Finale

```
Filament\Tables\Columns\Column
└── XotBaseColumn ✅
    ├── GroupColumn ✅
    ├── TreeColumn ✅
    └── IconStateSplitColumn ✅

Filament\Tables\Columns\ColumnGroup
└── XotBaseColumnGroup ✅
    ├── IconStateGroupColumn ✅
    └── DummyActionsColumn ✅

Filament\Tables\Columns\IconColumn
└── XotBaseIconColumn ✅
    ├── IconColumn (UI) ✅
    └── IconStateColumn ✅

Filament\Tables\Columns\SelectColumn
└── XotBaseSelectColumn ✅
    └── SelectStateColumn ✅
```

## Verifica Finale

- ✅ Tutti i file sintatticamente corretti
- ✅ Tutti i file rispettano pattern Laraxot
- ✅ Nessuna estensione diretta di classi Filament
- ✅ Autoload aggiornato

## Pattern da Seguire

Quando si crea una nuova colonna personalizzata:

```php
<?php

declare(strict_types=1);

namespace Modules\{Module}\Filament\Tables\Columns;

use Modules\Xot\Filament\Tables\Columns\XotBaseColumn; // o XotBaseIconColumn, XotBaseSelectColumn, ecc.

final class MyCustomColumn extends XotBaseColumn
{
    protected string $view = 'module::filament.tables.columns.my-custom-column';
}
```

## Riferimenti

- [Laraxot Architectural Rules](../../../../.windsurf/rules/laraxot-architectural-rules.md)
- [IconColumn Fix](../bugfix/iconcolumn-extends-filament-column.md)


---

## Fonte: `docs/auth-pages.md`

# Pagine di Autenticazione

## Pagina di Logout con Folio e Volt

### Struttura
```php
// Themes/One/resources/views/pages/auth/logout.blade.php

<?php

use function Livewire\Volt\{state, mount};

state([
    'confirmingLogout' => false,
]);

$logout = function() {
    auth()->logout();
    session()->invalidate();
    session()->regenerateToken();
    return redirect('/');
};

?>

<div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-100">
    <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white shadow-md overflow-hidden sm:rounded-lg">
        <div class="text-center">
            <h2 class="text-2xl font-bold mb-4">{{ __('Stai per essere disconnesso') }}</h2>
            <p class="text-gray-600 mb-6">{{ __('Sei sicuro di voler uscire?') }}</p>

            <div class="flex justify-center space-x-4">
                <button
                    wire:click="logout"
                    class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2"
                >
                    {{ __('Esci') }}
                </button>

                <a
                    href="{{ url()->previous() }}"
                    class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2"
                >
                    {{ __('Annulla') }}
                </a>
            </div>
        </div>
    </div>
</div>
```

### Caratteristiche
1. **Architettura**
   - Utilizzo di Folio per il routing delle pagine
   - Implementazione con Volt per la gestione dello stato
   - Componente Livewire reattivo

2. **Funzionalità**
   - Gestione dello stato con Volt
   - Logout sicuro con invalidazione della sessione
   - Redirect automatico dopo il logout
   - Opzione di annullamento con ritorno alla pagina precedente

3. **Sicurezza**
   - Invalidazione della sessione
   - Rigenerazione del token CSRF
   - Protezione contro attacchi CSRF
   - Gestione sicura del logout

4. **UX/UI**
   - Design responsive con Tailwind
   - Feedback visivo immediato
   - Doppia opzione (conferma/annulla)
   - Animazioni fluide

5. **Accessibilità**
   - Testi tradotti
   - Struttura semantica
   - Focus visibile
   - Supporto tastiera

### Best Practices
1. Utilizzare Volt per la gestione dello stato
2. Implementare feedback visivi per le azioni
3. Garantire la sicurezza del processo di logout
4. Fornire opzioni di annullamento
5. Mantenere la coerenza con il design system

### Note Tecniche
1. **Folio**
   - La pagina viene automaticamente mappata alla rotta `/logout`
   - Non è necessario definire rotte manualmente
   - Supporto nativo per i middleware

2. **Volt**
   - Gestione reattiva dello stato
   - Metodi e proprietà automaticamente disponibili
   - Integrazione nativa con Livewire

3. **Livewire**
   - Interazioni reattive senza refresh
   - Gestione automatica degli stati
   - Ottimizzazione delle performance

### Best Practices
1. Mantenere il design semplice e intuitivo
2. Fornire feedback chiari all'utente
3. Garantire la sicurezza del processo di logout
4. Assicurare la responsività su tutti i dispositivi
5. Utilizzare le traduzioni per il supporto multilingua
# Pagine di Autenticazione

## Pagina di Logout con Folio e Volt

### Struttura
```php
// Themes/One/resources/views/pages/auth/logout.blade.php

<?php

use function Livewire\Volt\{state, mount};

state([
    'confirmingLogout' => false,
]);

$logout = function() {
    auth()->logout();
    session()->invalidate();
    session()->regenerateToken();
    return redirect('/');
};

?>

<div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-100">
    <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white shadow-md overflow-hidden sm:rounded-lg">
        <div class="text-center">
            <h2 class="text-2xl font-bold mb-4">{{ __('Stai per essere disconnesso') }}</h2>
            <p class="text-gray-600 mb-6">{{ __('Sei sicuro di voler uscire?') }}</p>

            <div class="flex justify-center space-x-4">
                <button
                    wire:click="logout"
                    class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2"
                >
                    {{ __('Esci') }}
                </button>

                <a
                    href="{{ url()->previous() }}"
                    class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2"
                >
                    {{ __('Annulla') }}
                </a>
            </div>
        </div>
    </div>
</div>
```

### Caratteristiche
1. **Architettura**
   - Utilizzo di Folio per il routing delle pagine
   - Implementazione con Volt per la gestione dello stato
   - Componente Livewire reattivo

2. **Funzionalità**
   - Gestione dello stato con Volt
   - Logout sicuro con invalidazione della sessione
   - Redirect automatico dopo il logout
   - Opzione di annullamento con ritorno alla pagina precedente

3. **Sicurezza**
   - Invalidazione della sessione
   - Rigenerazione del token CSRF
   - Protezione contro attacchi CSRF
   - Gestione sicura del logout

4. **UX/UI**
   - Design responsive con Tailwind
   - Feedback visivo immediato
   - Doppia opzione (conferma/annulla)
   - Animazioni fluide

5. **Accessibilità**
   - Testi tradotti
   - Struttura semantica
   - Focus visibile
   - Supporto tastiera

### Best Practices
1. Utilizzare Volt per la gestione dello stato
2. Implementare feedback visivi per le azioni
3. Garantire la sicurezza del processo di logout
4. Fornire opzioni di annullamento
5. Mantenere la coerenza con il design system

### Note Tecniche
1. **Folio**
   - La pagina viene automaticamente mappata alla rotta `/logout`
   - Non è necessario definire rotte manualmente
   - Supporto nativo per i middleware

2. **Volt**
   - Gestione reattiva dello stato
   - Metodi e proprietà automaticamente disponibili
   - Integrazione nativa con Livewire

3. **Livewire**
   - Interazioni reattive senza refresh
   - Gestione automatica degli stati
   - Ottimizzazione delle performance

### Best Practices
1. Mantenere il design semplice e intuitivo
2. Fornire feedback chiari all'utente
3. Garantire la sicurezza del processo di logout
4. Assicurare la responsività su tutti i dispositivi
5. Utilizzare le traduzioni per il supporto multilingua


---

## Fonte: `docs/authentication.md`

# Autenticazione

## Architettura

Il sistema di autenticazione utilizza:
- **Folio** per la gestione delle pagine di autenticazione
- **Livewire Volt** per la gestione dello stato e delle interazioni
- **Laravel Localization** per la gestione delle traduzioni

## Struttura

### Pagine di Autenticazione
Le pagine di autenticazione si trovano in `Themes/One/resources/views/pages/auth/`:
- `login.blade.php` - Pagina di accesso
- `register.blade.php` - Pagina di registrazione
- `forgot-password.blade.php` - Pagina di recupero password
- `reset-password.blade.php` - Pagina di reset password

### Componenti UI
I componenti UI utilizzati si trovano in `Themes/One/resources/views/components/ui/`:
- `input.blade.php` - Campo di input
- `button.blade.php` - Pulsante
- `checkbox.blade.php` - Checkbox
- `text-link.blade.php` - Link testuale
- `logo.blade.php` - Logo

## Best Practices

### 1. Folio
- Utilizzare il middleware `guest` per le pagine di autenticazione
- Definire il nome della pagina con `name()`
- Utilizzare il layout principale con `<x-layouts.main>`

```php
use function Laravel\Folio\{middleware, name};

middleware(['guest']);
name('login');
```

### 2. Livewire Volt
- Utilizzare attributi di validazione
- Gestire gli eventi di autenticazione
- Utilizzare i componenti UI esistenti

```php
use Livewire\Attributes\Validate;
use Livewire\Volt\Component;

new class extends Component
{
    #[Validate('required|email')]
    public $email = '';

    #[Validate('required')]
    public $password = '';

    public function authenticate()
    {
        $this->validate();
        // Logica di autenticazione
    }
};
```

### 3. Localizzazione
- Utilizzare le chiavi di traduzione per i testi
- Non hardcodare i testi nelle view
- Utilizzare i file di traduzione in `resources/lang`

```blade
<h2>{{ __('auth.login.title') }}</h2>
<x-ui.button>{{ __('auth.login.submit') }}</x-ui.button>
```

### 4. UI/UX
- Utilizzare i componenti UI esistenti
- Mantenere la coerenza visiva
- Supportare il tema scuro
- Rendere l'interfaccia responsive

```blade
<x-ui.input
    label="{{ __('auth.login.email') }}"
    type="email"
    id="email"
    name="email"
    wire:model="email"
/>
```

## Esempi

### ❌ Non Fare

```php
// Non creare controller manualmente
class AuthController extends Controller
{
    public function login()
    {
        return view('auth.login');
    }
}

// Non aggiungere route manualmente
Route::get('/login', [AuthController::class, 'login']);

// Non hardcodare i testi
<h2>Sign in to your account</h2>
```

### ✅ Fare

```php
// Utilizzare Folio per la pagina
use function Laravel\Folio\{middleware, name};

middleware(['guest']);
name('login');

// Utilizzare Livewire Volt per la logica
new class extends Component
{
    #[Validate('required|email')]
    public $email = '';

    public function authenticate()
    {
        $this->validate();
        // Logica di autenticazione
    }
};

// Utilizzare i componenti UI e le traduzioni
<x-layouts.main>
    <h2>{{ __('auth.login.title') }}</h2>
    <x-ui.input label="{{ __('auth.login.email') }}" />
</x-layouts.main>
```

## Collegamenti Correlati
- [Documentazione Folio](https://laravel.com/docs/folio)
- [Documentazione Livewire Volt](https://livewire.laravel.com/docs/volt)
- [Documentazione Laravel Localization](https://github.com/mcamara/laravel-localization)
- [Best Practices UI](./UI_BEST_PRACTICES.md)
- [Regole Architetturali](./ARCHITECTURE_RULES.md)


---

## Fonte: `docs/base-components.md`

# Componenti Base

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

### Alert
```html
<!-- Successo -->
<div class="alert alert-success">
  <i class="fas fa-check-circle"></i>
  Operazione completata con successo
</div>

<!-- Errore -->
<div class="alert alert-danger">
  <i class="fas fa-exclamation-circle"></i>
  Si è verificato un errore
</div>

<!-- Info -->
<div class="alert alert-info">
  <i class="fas fa-info-circle"></i>
  Informazione importante
</div>
```

### Badge
```html
<!-- Primario -->
<span class="badge badge-primary">Nuovo</span>

<!-- Successo -->
<span class="badge badge-success">Completato</span>

<!-- Pericolo -->
<span class="badge badge-danger">Errore</span>
```

### Progress Bar
```html
<div class="progress">
  <div class="progress-bar" role="progressbar" style="width: 75%" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100">
    75%
  </div>
</div>
```

### Spinner
```html
<div class="spinner-border text-primary" role="status">
  <span class="sr-only">Caricamento...</span>
</div>
```

## 🔗 Collegamenti
- [Performance](domain-11.md)
- [Accessibilità](domain-11.md)
- [UI Standards](domain-11.md)
# Componenti Base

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

### Alert
```html
<!-- Successo -->
<div class="alert alert-success">
  <i class="fas fa-check-circle"></i>
  Operazione completata con successo
</div>

<!-- Errore -->
<div class="alert alert-danger">
  <i class="fas fa-exclamation-circle"></i>
  Si è verificato un errore
</div>

<!-- Info -->
<div class="alert alert-info">
  <i class="fas fa-info-circle"></i>
  Informazione importante
</div>
```

### Badge
```html
<!-- Primario -->
<span class="badge badge-primary">Nuovo</span>

<!-- Successo -->
<span class="badge badge-success">Completato</span>

<!-- Pericolo -->
<span class="badge badge-danger">Errore</span>
```

### Progress Bar
```html
<div class="progress">
  <div class="progress-bar" role="progressbar" style="width: 75%" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100">
    75%
  </div>
</div>
```

### Spinner
```html
<div class="spinner-border text-primary" role="status">
  <span class="sr-only">Caricamento...</span>
</div>
```

## 🔗 Collegamenti
- [Performance](domain-11.md)
- [Accessibilità](domain-11.md)
- [UI Standards](domain-11.md)


---

## Fonte: `docs/best-practices.md`

# Best Practices UI

## Principi Generali

### 1. Consistenza
- Utilizzare componenti standard
- Mantenere uno stile uniforme
- Seguire le convenzioni di naming
- Riutilizzare pattern comuni

### 2. Accessibilità
- Supportare la navigazione da tastiera
- Utilizzare attributi ARIA
- Mantenere contrasto adeguato
- Fornire testi alternativi

### 3. Performance
- Ottimizzare il caricamento
- Minimizzare le dipendenze
- Utilizzare lazy loading
- Implementare caching

### 4. Responsive Design
- Mobile-first approach
- Breakpoint standard
- Layout fluidi
- Testing multi-device

## Sviluppo Componenti

### 1. Struttura
```php
class CustomComponent extends Component
{
    // Proprietà pubbliche con type hint
    public string $label;
    public ?string $hint = null;

    // Proprietà private per stato interno
    private bool $isLoading = false;

    // Metodi pubblici con return type
    public function render(): View
    {
        return view('ui::components.custom');
    }
}
```

### 2. Template
```blade
<div class="custom-component">
    {{-- Utilizzare slot nominati --}}
    <div class="header">
        {{ $header ?? '' }}
    </div>

    {{-- Gestire stati condizionali --}}
    <div class="content {{ $isLoading ? 'loading' : '' }}">
        {{ $slot }}
    </div>

    {{-- Fornire fallback --}}
    <div class="footer">
        {{ $footer ?? 'Default Footer' }}
    </div>
</div>
```

### 3. Stili
```scss
// Utilizzare BEM naming
.custom-component {
    &__header { }
    &__content { }
    &__footer { }

    // Stati
    &--loading { }
    &--disabled { }

    // Varianti
    &--primary { }
    &--secondary { }
}
```

## Form Components

### 1. Validazione
```php
// Definire regole di validazione
public array $rules = [
    'email' => ['required', 'email'],
    'password' => ['required', 'min:8'],
];

// Messaggi personalizzati
public array $messages = [
    'email.required' => 'trans.validation.email.required',
];
```

### 2. Eventi
```php
// Emettere eventi standard
$this->emit('saved');
$this->emit('deleted', $id);

// Ascoltare eventi
protected $listeners = [
    'refresh' => '$refresh',
];
```

### 3. Loading States
```php
// Gestire stati di caricamento
public function save()
{
    $this->loading = true;
    // ...
    $this->loading = false;
}
```

## Table Components

### 1. Configurazione
```php
// Definire colonne in modo chiaro
protected function getColumns(): array
{
    return [
        Column::make('name')->sortable()->searchable(),
        Column::make('email')->searchable(),
    ];
}

// Configurare filtri
protected function getFilters(): array
{
    return [
        Filter::make('active')->query(fn ($query) => $query->where('active', true)),
    ];
}
```

### 2. Actions
```php
// Definire azioni in modo modulare
protected function getActions(): array
{
    return [
        Action::make('edit')->visible(fn ($record) => $this->can('edit', $record)),
        Action::make('delete')->requiresConfirmation(),
    ];
}
```

## Chart Components

### 1. Dati
```php
// Formattare dati in modo standard
protected function getData(): array
{
    return [
        'labels' => ['Gen', 'Feb', 'Mar'],
        'datasets' => [
            [
                'label' => 'Vendite',
                'data' => [10, 20, 30],
            ],
        ],
    ];
}
```

### 2. Opzioni
```php
// Configurare opzioni in modo chiaro
protected function getOptions(): array
{
    return [
        'responsive' => true,
        'maintainAspectRatio' => false,
        'plugins' => [
            'legend' => [
                'position' => 'bottom',
            ],
        ],
    ];
}
```

## Testing

### 1. Unit Tests
```php
public function test_component_renders()
{
    $component = Livewire::test(CustomComponent::class);
    $component->assertSee('Expected Content');
}
```

### 2. Browser Tests
```php
public function test_component_interaction()
{
    $this->browse(function (Browser $browser) {
        $browser->visit('/page')
            ->click('@button')
            ->assertSee('Result');
    });
}
```

## Documentazione

### 1. PHPDoc
```php
/**
 * Componente per la gestione di form avanzati.
 *
 * @property string $label Label del componente
 * @property string|null $hint Suggerimento opzionale
 *
 * @method void save() Salva i dati del form
 * @method void reset() Resetta il form
 */
class AdvancedForm extends Component
```

### 2. README
- Descrizione chiara
- Esempi di utilizzo
- Configurazioni disponibili
### Versione HEAD

- Breaking changes
## Collegamenti tra versioni di best-practices.md
* [best-practices.md](docs/tecnico/filament/best-practices.md)
* [best-practices.md](../../../Xot/docs/laraxot/best-practices.md)
* [best-practices.md](../../../UI/docs/best-practices.md)
* [best-practices.md](../../../../Themes/One/docs/best-practices.md)

### Versione Incoming

- Breaking changes

---
# Best Practices UI

## Principi Generali

### 1. Consistenza
- Utilizzare componenti standard
- Mantenere uno stile uniforme
- Seguire le convenzioni di naming
- Riutilizzare pattern comuni

### 2. Accessibilità
- Supportare la navigazione da tastiera
- Utilizzare attributi ARIA
- Mantenere contrasto adeguato
- Fornire testi alternativi

### 3. Performance
- Ottimizzare il caricamento
- Minimizzare le dipendenze
- Utilizzare lazy loading
- Implementare caching

### 4. Responsive Design
- Mobile-first approach
- Breakpoint standard
- Layout fluidi
- Testing multi-device

## Sviluppo Componenti

### 1. Struttura
```php
class CustomComponent extends Component
{
    // Proprietà pubbliche con type hint
    public string $label;
    public ?string $hint = null;

    // Proprietà private per stato interno
    private bool $isLoading = false;

    // Metodi pubblici con return type
    public function render(): View
    {
        return view('ui::components.custom');
    }
}
```

### 2. Template
```blade
<div class="custom-component">
    {{-- Utilizzare slot nominati --}}
    <div class="header">
        {{ $header ?? '' }}
    </div>

    {{-- Gestire stati condizionali --}}
    <div class="content {{ $isLoading ? 'loading' : '' }}">
        {{ $slot }}
    </div>

    {{-- Fornire fallback --}}
    <div class="footer">
        {{ $footer ?? 'Default Footer' }}
    </div>
</div>
```

### 3. Stili
```scss
// Utilizzare BEM naming
.custom-component {
    &__header { }
    &__content { }
    &__footer { }

    // Stati
    &--loading { }
    &--disabled { }

    // Varianti
    &--primary { }
    &--secondary { }
}
```

## Form Components

### 1. Validazione
```php
// Definire regole di validazione
public array $rules = [
    'email' => ['required', 'email'],
    'password' => ['required', 'min:8'],
];

// Messaggi personalizzati
public array $messages = [
    'email.required' => 'trans.validation.email.required',
];
```

### 2. Eventi
```php
// Emettere eventi standard
$this->emit('saved');
$this->emit('deleted', $id);

// Ascoltare eventi
protected $listeners = [
    'refresh' => '$refresh',
];
```

### 3. Loading States
```php
// Gestire stati di caricamento
public function save()
{
    $this->loading = true;
    // ...
    $this->loading = false;
}
```

## Table Components

### 1. Configurazione
```php
// Definire colonne in modo chiaro
protected function getColumns(): array
{
    return [
        Column::make('name')->sortable()->searchable(),
        Column::make('email')->searchable(),
    ];
}

// Configurare filtri
protected function getFilters(): array
{
    return [
        Filter::make('active')->query(fn ($query) => $query->where('active', true)),
    ];
}
```

### 2. Actions
```php
// Definire azioni in modo modulare
protected function getActions(): array
{
    return [
        Action::make('edit')->visible(fn ($record) => $this->can('edit', $record)),
        Action::make('delete')->requiresConfirmation(),
    ];
}
```

## Chart Components

### 1. Dati
```php
// Formattare dati in modo standard
protected function getData(): array
{
    return [
        'labels' => ['Gen', 'Feb', 'Mar'],
        'datasets' => [
            [
                'label' => 'Vendite',
                'data' => [10, 20, 30],
            ],
        ],
    ];
}
```

### 2. Opzioni
```php
// Configurare opzioni in modo chiaro
protected function getOptions(): array
{
    return [
        'responsive' => true,
        'maintainAspectRatio' => false,
        'plugins' => [
            'legend' => [
                'position' => 'bottom',
            ],
        ],
    ];
}
```

## Testing

### 1. Unit Tests
```php
public function test_component_renders()
{
    $component = Livewire::test(CustomComponent::class);
    $component->assertSee('Expected Content');
}
```

### 2. Browser Tests
```php
public function test_component_interaction()
{
    $this->browse(function (Browser $browser) {
        $browser->visit('/page')
            ->click('@button')
            ->assertSee('Result');
    });
}
```

## Documentazione

### 1. PHPDoc
```php
/**
 * Componente per la gestione di form avanzati.
 *
 * @property string $label Label del componente
 * @property string|null $hint Suggerimento opzionale
 *
 * @method void save() Salva i dati del form
 * @method void reset() Resetta il form
 */
class AdvancedForm extends Component
```

### 2. README
- Descrizione chiara
- Esempi di utilizzo
- Configurazioni disponibili
### Versione HEAD

- Breaking changes
## Collegamenti tra versioni di best-practices.md
* [best-practices.md](docs/tecnico/filament/best-practices.md)
* [best-practices.md](../../../Xot/project_docs/laraxot/best-practices.md)
* [best-practices.md](../../../UI/project_docs/best-practices.md)
* [best-practices.md](../../../../Themes/One/project_docs/best-practices.md)
* [best-practices.md](../../../Xot/project_docs/laraxot/best-practices.md)
* [best-practices.md](../../../UI/project_docs/best-practices.md)
* [best-practices.md](../../../../Themes/One/project_docs/best-practices.md)
* [best-practices.md](../../../Xot/project_docs/laraxot/best-practices.md)
* [best-practices.md](../../../UI/project_docs/best-practices.md)
* [best-practices.md](../../../../Themes/One/project_docs/best-practices.md)

### Versione Incoming

- Breaking changes

---


---

## Fonte: `docs/blade/component-registration.md`

# Registrazione Componenti Blade nei Moduli

## Architettura dei componenti Blade

Nei moduli che estendono `XotBaseServiceProvider`, la registrazione dei componenti Blade avviene **automaticamente** seguendo una struttura ben definita.

## Struttura corretta

1. **Posizionamento dei file**:
   - Classe del componente: `Modules/<Module>/View/Components/<NomeComponente>.php`
   - Vista del componente: `Modules/<Module>/resources/views/components/<nome-componente>.blade.php`

2. **Namespace**:
   - Le classi dei componenti devono essere nel namespace `Modules\<Module>\View\Components`

3. **Naming**:
   - La classe PHP: PascalCase (es. `ChartAssets.php`)
   - Il file Blade: kebab-case (es. `chart-assets.blade.php`)

4. **Prefissi**:
   - Il nome del modulo in minuscolo viene utilizzato come prefisso per i componenti
   - Esempio: `<x-reporting-chart-assets />` per il componente `ReportingChartAssets` nel modulo `Reporting`

## Esempio completo

**Classe del componente**:
```php
// File: Modules/Reporting/View/Components/ReportingChartAssets.php
namespace Modules\Reporting\View\Components;

use Illuminate\View\Component;

class ReportingChartAssets extends Component
{
    public function render(): \Illuminate\View\View
    {
        return view('reporting::components.chart-assets');
    }
}
```

**Vista del componente**:
```blade
{{-- File: Modules/Reporting/resources/views/components/chart-assets.blade.php --}}
@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@endpush
```

**Utilizzo del componente**:
```blade
<x-reporting-chart-assets />
```

## Come funziona la registrazione automatica

1. `XotBaseServiceProvider::registerBladeComponents()` viene chiamato durante il boot
2. Questo metodo utilizza `RegisterBladeComponentsAction` per trovare tutti i componenti
3. Registra il namespace del modulo con un prefisso usando `Blade::componentNamespace()`
4. Registra ogni componente specifico usando `Blade::component()`

## Errori comuni da evitare

1. ❌ Registrare manualmente i componenti in ServiceProvider
2. ❌ Utilizzare namespace errati per i componenti
3. ❌ Posizionare i componenti in directory non standard
4. ❌ Posizionare le viste in percorsi non corretti
5. ❌ Non rispettare le convenzioni di naming (PascalCase per classi, kebab-case per viste)

## Riferimenti

- [XotBaseServiceProvider::registerBladeComponents()](../../Xot/app/Providers/XotBaseServiceProvider.php)
- [RegisterBladeComponentsAction](../../Xot/app/Actions/Blade/RegisterBladeComponentsAction.php)
- [Laravel Blade Components Documentation](https://laravel.com/docs/blade#components)


---

## Fonte: `docs/blade/filament-components.md`

# Utilizzo dei componenti Blade di Filament

## Regola fondamentale

Nel progetto <nome progetto>, esiste una regola fondamentale: **utilizzare sempre i componenti Blade forniti da Filament quando disponibili**, invece di creare componenti personalizzati duplicati.

## Vantaggi dei componenti Filament

I componenti Filament offrono numerosi vantaggi:

- **Design system coerente** con l'intero ecosistema Filament
- **Accessibilità già implementata** secondo standard moderni
- **Temi e personalizzazione** tramite configurazione centralizzata
- **Responsive design** ottimizzato per diverse dimensioni di schermo
- **Manutenzione semplificata** grazie agli aggiornamenti automatici
- **Documentazione completa e aggiornata**

## Componenti disponibili

Filament mette a disposizione molti componenti Blade riutilizzabili:

| Componente | Tag Filament | Non usare (personalizzati) |
|------------|--------------|----------------------------|
| Dropdown | `<x-filament::dropdown>` | `<x-profile.dropdown>` |
| Button | `<x-filament::button>` | Pulsanti personalizzati |
| Card | `<x-filament::card>` | Card personalizzate |
| Icon | `<x-filament::icon>` | Icon personalizzate |
| Modal | `<x-filament::modal>` | Modal personalizzate |
| Tabs | `<x-filament::tabs>` | Tab personalizzati |

## Esempi di utilizzo

### Dropdown (menu a tendina)

```blade
<x-filament::dropdown>
    <x-slot name="trigger">
        <button>
            {{ __('Menu') }}
        </button>
    </x-slot>

    <x-filament::dropdown.list>
        <x-filament::dropdown.list.item>
            {{ __('Profile') }}
        </x-filament::dropdown.list.item>

        {{-- Separatore --}}
        <div class="border-t border-gray-200 dark:border-gray-700 my-1"></div>

        <x-filament::dropdown.list.item>
            {{ __('Settings') }}
        </x-filament::dropdown.list.item>
    </x-filament::dropdown.list>
</x-filament::dropdown>
```

### Card (schede)

```blade
<x-filament::card>
    <x-slot name="heading">
        Titolo della scheda
    </x-slot>

    <x-slot name="description">
        Descrizione opzionale della scheda.
    </x-slot>

    Contenuto della scheda...

    <x-slot name="footer">
        <x-filament::button>
            Azione
        </x-filament::button>
    </x-slot>
</x-filament::card>
```

## Migrazione da componenti personalizzati a Filament

Per migrare da componenti personalizzati a componenti Filament:

1. **Identificare** i componenti personalizzati nel codice
2. **Trovare** l'equivalente Filament nella documentazione
3. **Sostituire** il componente personalizzato con quello Filament
4. **Adattare** eventuali slot o proprietà alle convenzioni Filament

## Errori comuni da evitare

1. ❌ **Non creare componenti personalizzati** che duplicano funzionalità già presenti in Filament
2. ❌ **Non modificare i componenti base di Filament**, ma estenderli se necessario
3. ❌ **Non mescolare stili personalizzati** con componenti Filament senza necessità
4. ❌ **Non usare versioni obsolete** dei componenti Filament

## Documentazione di riferimento

- [Documentazione ufficiale Filament Blade Components](https://filamentphp.com/docs/3.x/support/blade-components)
- [Dropdown](https://filamentphp.com/docs/3.x/support/blade-components/dropdown)
- [Button](https://filamentphp.com/docs/3.x/support/blade-components/button)
- [Card](https://filamentphp.com/docs/3.x/support/blade-components/card)
- [Icon](https://filamentphp.com/docs/3.x/support/blade-components/icon)
- [Modal](https://filamentphp.com/docs/3.x/support/blade-components/modal)

## Moduli correlati

- [User](../../User/docs/blade/using-filament-components.md) - Implementazione dei componenti profilo con Filament


---

## Fonte: `docs/blade-components.md`

# Componenti Blade

## Registrazione Automatica

I componenti Blade vengono registrati automaticamente da `XotBaseServiceProvider`. Non è necessario registrare manualmente i componenti nei Service Provider dei moduli.

## Struttura dei Componenti

I componenti Blade devono essere posizionati nella seguente struttura:

```
Modules/
  └── ModuleName/
      └── resources/
          └── views/
              └── components/
                  └── ComponentName.blade.php
```

## Namespace dei Componenti

Il namespace dei componenti viene gestito automaticamente seguendo questa convenzione:

```php
Modules\ModuleName\View\Components
```

## Esempio di Componente

```php
<?php

namespace Modules\ModuleName\View\Components;

use Illuminate\View\Component;

class ExampleComponent extends Component
{
    public function __construct()
    {
        // Inizializzazione del componente
    }

    public function render()
    {
        return view('module-name::components.example-component');
    }
}
```

## Traduzioni

Le traduzioni per i componenti devono essere definite nei file di traduzione del modulo:

```php
// resources/lang/it/module-name.php
return [
    'components' => [
        'example-component' => [
            'title' => 'Titolo',
            'description' => 'Descrizione'
        ]
    ]
];
```

## Best Practices

1. ✅ Usa sempre il namespace corretto
2. ✅ Posiziona i componenti nella cartella corretta
3. ✅ Definisci le traduzioni nei file di traduzione
4. ✅ Non registrare manualmente i componenti
5. ✅ Segui le convenzioni di naming

## Errori Comuni

1. ❌ Registrazione manuale dei componenti
   ```php
   // ERRATO
   Blade::componentNamespace('Modules\\ModuleName\\View\\Components', 'module-name');
   ```

2. ❌ Posizionamento errato dei componenti
   ```
   // ERRATO
   Modules/ModuleName/View/Components/ComponentName.blade.php
   ```

3. ❌ Namespace errato
   ```php
   // ERRATO
   namespace App\View\Components;
   ```

## Note Importanti

1. La registrazione dei componenti è gestita automaticamente
2. Seguire la struttura delle cartelle corretta
3. Usare i namespace appropriati
4. Definire le traduzioni nei file di traduzione
5. Non duplicare la logica di registrazione
