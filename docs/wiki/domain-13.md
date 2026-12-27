# domain-13

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/ui-module.md`

# UI Module Documentation

## Overview

The UI module provides common Filament components, themes, and utilities used across all PTVX modules.

## Core Components

### GroupColumn
**Location:** `app/Filament/Tables/Columns/GroupColumn.php`  
**View:** `resources/views/filament/tables/columns/group.blade.php`  
**Documentation:** `docs/GroupColumn.md`

A flexible table column that groups multiple fields in a single cell with support for:
- Dot notation relationships (`valutatore.nome_diri`)
- Automatic label translation
- Empty value handling
- Search capabilities

### Theme System
**Location:** `resources/views/themes/`

The UI module provides centralized theming for:
- Table layouts
- Form components  
- Navigation elements
- Responsive design patterns

## Translation System

### Auto-Translation Keys
The module uses structured translation keys following the pattern:
```php
'ui::table.columns.{field_name}.label'
'ui::form.fields.{field_name}.label'
```

### Supported Languages
- `it` (Italian) - Primary language
- `en` (English) - Secondary language

## Utilities

### LangServiceProvider
Provides automatic translation resolution with fallback to auto-generated labels from field names.

### View Components
Reusable Blade components for:
- Form layouts
- Table displays
- Navigation elements
- Status indicators

## Development Guidelines

### Adding New Components
1. Extend base Filament classes when customizing behavior
2. Use translation keys instead of hardcoded strings
3. Follow the established naming conventions
4. Add comprehensive documentation

### Testing
- All components must have feature tests
- Test relationship access with dot notation
- Verify translation fallbacks work correctly
- Ensure graceful handling of null values

## Best Practices

1. **Always use GroupColumn** for multi-field displays
2. **Preload relationships** before using dot notation
3. **Add translation keys** for better UX
4. **Test with empty data** to ensure robustness
5. **Follow the established patterns** from existing components

## Integration with Other Modules

The UI module is designed to be dependency-free but provides:
- Base classes for extension (`XotBaseResource`, `XotBasePage`)
- Shared components for consistent UI
- Translation infrastructure
- Theme utilities

## Configuration

### Module Dependencies
- Laravel Framework
- Filament v5.0+
- PHP 8.2+

### Composer Scripts
No specific scripts - relies on the main project's tooling.

## File Structure

```
Modules/UI/
├── app/
│   └── Filament/
│       └── Tables/
│           └── Columns/
│               └── GroupColumn.php
├── resources/
│   ├── views/
│   │   ├── filament/
│   │   │   └── tables/
│   │   │       └── columns/
│   │   │           └── group.blade.php
│   │   └── themes/
│   └── lang/
│       ├── it/
│       └── en/
├── docs/
│   └── GroupColumn.md
└── tests/
    └── Feature/
        └── GroupColumnTest.php
```

---

## Fonte: `docs/ui-table-layout-enum.md`

# TableLayoutEnum - Sistema di Layout per Tabelle Filament

## Panoramica

Il `TableLayoutEnum` è un componente fondamentale del modulo UI che fornisce un sistema standardizzato per gestire i layout delle tabelle in Filament. Permette agli utenti di alternare tra visualizzazioni a lista e a griglia, migliorando l'esperienza utente e la flessibilità dell'interfaccia.

## Posizione e Implementazione

### File Principale
- **Posizione**: `laravel/Modules/UI/app/Enums/TableLayoutEnum.php`
- **Namespace**: `Modules\UI\Enums`
- **Tipo**: Enum con interfacce Filament

### Caratteristiche Tecniche
- **Strict Types**: `declare(strict_types=1);`
- **Interfacce**: `HasColor`, `HasIcon`, `HasLabel`
- **Layout**: LIST (lista) e GRID (griglia)
- **Responsive**: Configurazione automatica per diversi dispositivi

## Funzionalità Principali

### 1. Gestione Layout
- **LIST**: Visualizzazione tradizionale a tabella con righe e colonne
- **GRID**: Visualizzazione a griglia con carte responsive
- **Toggle**: Alternanza automatica tra i due layout

### 2. Responsive Design
```php
// Configurazione responsive per GRID layout
[
    'sm' => 1,   // Mobile: 1 colonna
    'md' => 2,   // Tablet: 2 colonne
    'lg' => 3,   // Desktop piccolo: 3 colonne
    'xl' => 4,   // Desktop medio: 4 colonne
    '2xl' => 5,  // Desktop grande: 5 colonne
]
```

### 3. Traduzioni
- **File**: `laravel/Modules/UI/lang/it/table-layout.php`
- **Struttura**: Label, description, tooltip per ogni layout
- **Supporto**: Italiano, Inglese, Tedesco

## Utilizzo nelle Classi Filament

### Pattern Standard
```php
use Modules\UI\Enums\TableLayoutEnum;

class YourResourceListRecords extends XotBaseListRecords
{
    protected TableLayoutEnum $layout = TableLayoutEnum::LIST;

    public function table(Table $table): Table
    {
        return $table
            ->columns($this->getColumnsForLayout())
            ->contentGrid($this->layout->getTableContentGrid())
            ->actions([
                Tables\Actions\Action::make('toggleLayout')
                    ->icon($this->layout->getIcon())
                    ->action(function () {
                        $this->layout = $this->layout->toggle();
                    }),
            ]);
    }

    protected function getColumnsForLayout(): array
    {
        $listColumns = [
            Tables\Columns\TextColumn::make('name')
                ->searchable()
                ->sortable(),
            Tables\Columns\TextColumn::make('email')
                ->searchable(),
        ];

        $gridColumns = [
            Tables\Columns\Layout\Stack::make([
                Tables\Columns\TextColumn::make('name')
                    ->weight(\Filament\Support\Enums\FontWeight::Bold),
                Tables\Columns\TextColumn::make('email'),
            ]),
        ];

        return $this->layout->getTableColumns($listColumns, $gridColumns);
    }
}
```

## Metodi Principali

### `getLabel()`
Restituisce l'etichetta tradotta per l'interfaccia utente.

### `getColor()`
Assegna colori specifici per ogni layout (primary per LIST, secondary per GRID).

### `getIcon()`
Fornisce icone Heroicon per i controlli (list-bullet per LIST, squares-2x2 per GRID).

### `toggle()`
Alterna tra i due layout disponibili.

### `getTableContentGrid()`
Restituisce la configurazione responsive per il layout GRID.

### `getTableColumns()`
Seleziona le colonne appropriate in base al layout corrente.

## Best Practices

### 1. Definizione Colonne
- **List Columns**: Usare colonne standard per dati strutturati
- **Grid Columns**: Usare `Layout\Stack` per contenuti complessi
- **Separazione**: Mantenere logica separata per ogni layout

### 2. Performance
- **Lazy Loading**: Caricare colonne solo quando necessario
- **Caching**: Memorizzare il layout preferito dell'utente
- **Optimization**: Minimizzare il numero di colonne per il grid

### 3. Accessibilità
- **ARIA Labels**: Fornire etichette appropriate per screen reader
- **Keyboard Navigation**: Supportare navigazione da tastiera
- **Focus Management**: Gestire correttamente il focus

## Regole Critiche

### 1. Estensione Classi
- **SEMPRE** estendere `XotBaseListRecords` invece di `ListRecords`
- **MAI** estendere direttamente classi Filament

### 2. Traduzioni
- **SEMPRE** usare file di traduzione invece di `->label()`
- **SEMPRE** struttura espansa per tutti i campi
- **SEMPRE** sincronizzare tra lingue IT/EN/DE

### 3. Type Safety
- **SEMPRE** `declare(strict_types=1);`
- **SEMPRE** tipi espliciti per metodi e proprietà
- **SEMPRE** PHPDoc completo

## Troubleshooting

### Problemi Comuni

1. **Layout non cambia**:
   - Verificare che il metodo `toggle()` sia chiamato
   - Controllare che il componente sia reattivo

2. **Colonne non si aggiornano**:
   - Verificare che `getTableColumns()` riceva i parametri corretti
   - Controllare che le colonne siano definite per entrambi i layout

3. **Responsive non funziona**:
   - Verificare che `getTableContentGrid()` restituisca la configurazione corretta
   - Controllare che il CSS sia caricato

## Collegamenti

- [Documentazione Completa TableLayoutEnum](../../laravel/Modules/UI/docs/table-layout-enum-complete-guide.md)
- [Modulo UI](../../laravel/Modules/UI/docs/README.md)
- [Enum Standards](enum_standards.md)
- [Filament Best Practices](filament-widget-best-practices.md)

## Ultimo Aggiornamento
2025-01-27 - Documentazione TableLayoutEnum nella root docs


---

## Fonte: `docs/ui.md`

# Documentazione UI

> **NOTA**: La documentazione UI è stata spostata nella documentazione del modulo UI.

Questo file contiene i collegamenti alla documentazione UI che si trova nel modulo UI.

## Temi e Stili

- [Compilazione Temi](../laravel/Modules/UI/docs/compilazione_temi.md)
## Collegamenti tra versioni di ui.md
* [ui.md](../../../Xot/docs/roadmap/bottlenecks/ui.md)
* [ui.md](../../../UI/docs/ui.md)


---

## Fonte: `docs/validation-files-multilingua.md`

# File Validation Multilingua - Modulo UI

## Panoramica

I file `validation.php` contengono i messaggi di validazione specifici del modulo UI e devono esistere per tutte le lingue supportate dal progetto <nome progetto>.

## Struttura File Validation

### File Creati/Aggiornati
- `Modules/UI/lang/it/validation.php` ✅ (esistente, aggiornato)
- `Modules/UI/lang/en/validation.php` ✅ (creato)
- `Modules/UI/lang/de/validation.php` ✅ (creato)
- `Modules/UI/lang/it/opening_hours.php` ✅ (aggiornato con sezione validation.opening_hours)
- `Modules/UI/lang/en/opening_hours.php` ✅ (aggiornato con sezione validation.opening_hours)
- `Modules/UI/lang/de/opening_hours.php` ✅ (aggiornato con sezione validation.opening_hours)

### Contenuto Standardizzato

Ogni file contiene la sezione `opening_hours` con:

```php
return [
    'opening_hours' => [
        'morning' => 'Mattina|Morning|Vormittag',
        'afternoon' => 'Pomeriggio|Afternoon|Nachmittag',
        'morning_before_afternoon' => 'Messaggio localizzato per sequenza orari',
        'missing_closing_time' => 'Messaggio per orario chiusura mancante',
        'missing_opening_time' => 'Messaggio per orario apertura mancante',
        'opening_before_closing' => 'Messaggio per validazione apertura/chiusura',
    ],
];
```

## Integrazione con TransTrait

### Utilizzo nel Codice
La classe `OpeningHoursRule` ora utilizza il `TransTrait` per accedere alle traduzioni:

```php
use Modules\Xot\Filament\Traits\TransTrait;

class OpeningHoursRule implements ValidationRule
{
    use TransTrait;

    // Utilizzo nelle validazioni
    $fail(static::trans('validation.opening_hours.morning_before_afternoon', params: [
        'day' => $dayLabel
    ]));
}
```

### Vantaggi del TransTrait
1. **Namespace automatico** del modulo corrente
2. **Sintassi semplificata** rispetto a `__('ui::...')`
3. **Supporto parametri** tramite `params:`
4. **Fallback automatico** alle traduzioni di base
5. **Performance ottimizzate** per traduzioni frequenti

## Traduzioni per Lingua

### Italiano (it/validation.php)
```php
'opening_hours' => [
    'morning' => 'Mattina',
    'afternoon' => 'Pomeriggio',
    'morning_before_afternoon' => 'Per :day, l\'orario di chiusura mattina deve essere precedente all\'apertura pomeridiana.',
    'missing_closing_time' => 'Se specifichi l\'orario di apertura :day :session, devi specificare anche quello di chiusura.',
    'missing_opening_time' => 'Se specifichi l\'orario di chiusura :day :session, devi specificare anche quello di apertura.',
    'opening_before_closing' => 'L\'orario di apertura :day :session deve essere precedente a quello di chiusura.',
],
```

### Inglese (en/validation.php)
```php
'opening_hours' => [
    'morning' => 'Morning',
    'afternoon' => 'Afternoon',
    'morning_before_afternoon' => 'For :day, morning closing time must be before afternoon opening time.',
    'missing_closing_time' => 'If you specify :day :session opening time, you must also specify closing time.',
    'missing_opening_time' => 'If you specify :day :session closing time, you must also specify opening time.',
    'opening_before_closing' => 'The :day :session opening time must be before closing time.',
],
```

### Tedesco (de/validation.php)
```php
'opening_hours' => [
    'morning' => 'Vormittag',
    'afternoon' => 'Nachmittag',
    'morning_before_afternoon' => 'Für :day muss die Vormittags-Schließzeit vor der Nachmittags-Öffnungszeit liegen.',
    'missing_closing_time' => 'Wenn Sie :day :session Öffnungszeit angeben, müssen Sie auch die Schließzeit angeben.',
    'missing_opening_time' => 'Wenn Sie :day :session Schließzeit angeben, müssen Sie auch die Öffnungszeit angeben.',
    'opening_before_closing' => 'Die :day :session Öffnungszeit muss vor der Schließzeit liegen.',
],
```

## Parametri Dinamici

### Parametri Supportati
- `:day` - Nome del giorno localizzato (es: "Lunedì", "Monday", "Montag")
- `:session` - Sessione localizzata (es: "mattina", "morning", "Vormittag")

### Esempio di Utilizzo
```php
// Input: day = "Monday", session = "morning"
// Output IT: "Per Monday, l'orario di chiusura mattina deve essere..."
// Output EN: "For Monday, morning closing time must be..."
// Output DE: "Für Monday muss die Vormittags-Schließzeit..."
```

## Best Practices Implementate

### Struttura File
1. **Strict types** declaration in tutti i file
2. **Array syntax breve** `[]` invece di `array()`
3. **Struttura gerarchica** con sezioni logiche
4. **Naming consistente** tra le lingue

### Localizzazione
1. **Nessuna stringa hardcoded** nel codice PHP
2. **Traduzioni complete** per tutte le lingue supportate
3. **Parametri dinamici** per personalizzazione messaggi
4. **Terminologia appropriata** per dominio medico

### Code Quality
1. **TransTrait** per performance e consistenza
2. **Parametri tipizzati** per sicurezza
3. **Messaggi user-friendly** e informativi
4. **Struttura scalabile** per nuove validazioni

## Estensibilità

### Aggiunta Nuove Validazioni
Per aggiungere nuove validazioni agli orari di apertura:

1. **Aggiungere chiave** in tutti e tre i file validation.php
2. **Implementare logica** in OpeningHoursRule.php
3. **Utilizzare TransTrait** per accedere alle traduzioni
4. **Testare** in tutte le lingue

### Aggiunta Nuove Lingue
Per supportare una nuova lingua (es: francese):

1. **Creare** `Modules/UI/lang/fr/validation.php`
2. **Tradurre** tutti i messaggi appropriatamente
3. **Testare** la validazione nella nuova lingua
4. **Aggiornare** documentazione

## Testing Multilingua

### Test per Ogni Lingua
```php
// Test italiano
App::setLocale('it');
$rule = new OpeningHoursRule();
// Verificare messaggi in italiano

// Test inglese
App::setLocale('en');
$rule = new OpeningHoursRule();
// Verificare messaggi in inglese

// Test tedesco
App::setLocale('de');
$rule = new OpeningHoursRule();
// Verificare messaggi in tedesco
```

### Validazione Parametri
Verificare che i parametri `:day` e `:session` vengano sostituiti correttamente in tutte le lingue.

## Benefici della Implementazione

### Per gli Utenti
- **Messaggi nella lingua nativa** per migliore comprensione
- **Terminologia medica appropriata** per ogni cultura
- **User experience coerente** in tutte le lingue

### Per il Team di Sviluppo
- **Codice pulito** senza stringhe hardcoded
- **Manutenibilità migliorata** delle traduzioni
- **Scalabilità** per nuove lingue
- **Conformità** alle best practices Laravel

### Per il Progetto
- **Supporto internazionale** completo
- **Professionalità** nell'approccio multilingua
- **Facilità di espansione** in nuovi mercati

## Collegamenti
- [Opening Hours Rule](../app/Rules/OpeningHoursRule.php)
- [TransTrait Documentation](../../Xot/docs/trans_trait.md)
- [Opening Hours Field](./opening_hours_field.md)
- [Localization Guidelines](./localization_guidelines.md)

*Implementazione completata: gennaio 2025*
# File Validation Multilingua - Modulo UI

## Panoramica

I file `validation.php` contengono i messaggi di validazione specifici del modulo UI e devono esistere per tutte le lingue supportate dal progetto <nome progetto>.

## Struttura File Validation

### File Creati/Aggiornati
- `Modules/UI/lang/it/validation.php` ✅ (esistente, aggiornato)
- `Modules/UI/lang/en/validation.php` ✅ (creato)
- `Modules/UI/lang/de/validation.php` ✅ (creato)
- `Modules/UI/lang/it/opening_hours.php` ✅ (aggiornato con sezione validation.opening_hours)
- `Modules/UI/lang/en/opening_hours.php` ✅ (aggiornato con sezione validation.opening_hours)
- `Modules/UI/lang/de/opening_hours.php` ✅ (aggiornato con sezione validation.opening_hours)

### Contenuto Standardizzato

Ogni file contiene la sezione `opening_hours` con:

```php
return [
    'opening_hours' => [
        'morning' => 'Mattina|Morning|Vormittag',
        'afternoon' => 'Pomeriggio|Afternoon|Nachmittag',
        'morning_before_afternoon' => 'Messaggio localizzato per sequenza orari',
        'missing_closing_time' => 'Messaggio per orario chiusura mancante',
        'missing_opening_time' => 'Messaggio per orario apertura mancante',
        'opening_before_closing' => 'Messaggio per validazione apertura/chiusura',
    ],
];
```

## Integrazione con TransTrait

### Utilizzo nel Codice
La classe `OpeningHoursRule` ora utilizza il `TransTrait` per accedere alle traduzioni:

```php
use Modules\Xot\Filament\Traits\TransTrait;

class OpeningHoursRule implements ValidationRule
{
    use TransTrait;

    // Utilizzo nelle validazioni
    $fail(static::trans('validation.opening_hours.morning_before_afternoon', params: [
        'day' => $dayLabel
    ]));
}
```

### Vantaggi del TransTrait
1. **Namespace automatico** del modulo corrente
2. **Sintassi semplificata** rispetto a `__('ui::...')`
3. **Supporto parametri** tramite `params:`
4. **Fallback automatico** alle traduzioni di base
5. **Performance ottimizzate** per traduzioni frequenti

## Traduzioni per Lingua

### Italiano (it/validation.php)
```php
'opening_hours' => [
    'morning' => 'Mattina',
    'afternoon' => 'Pomeriggio',
    'morning_before_afternoon' => 'Per :day, l\'orario di chiusura mattina deve essere precedente all\'apertura pomeridiana.',
    'missing_closing_time' => 'Se specifichi l\'orario di apertura :day :session, devi specificare anche quello di chiusura.',
    'missing_opening_time' => 'Se specifichi l\'orario di chiusura :day :session, devi specificare anche quello di apertura.',
    'opening_before_closing' => 'L\'orario di apertura :day :session deve essere precedente a quello di chiusura.',
],
```

### Inglese (en/validation.php)
```php
'opening_hours' => [
    'morning' => 'Morning',
    'afternoon' => 'Afternoon',
    'morning_before_afternoon' => 'For :day, morning closing time must be before afternoon opening time.',
    'missing_closing_time' => 'If you specify :day :session opening time, you must also specify closing time.',
    'missing_opening_time' => 'If you specify :day :session closing time, you must also specify opening time.',
    'opening_before_closing' => 'The :day :session opening time must be before closing time.',
],
```

### Tedesco (de/validation.php)
```php
'opening_hours' => [
    'morning' => 'Vormittag',
    'afternoon' => 'Nachmittag',
    'morning_before_afternoon' => 'Für :day muss die Vormittags-Schließzeit vor der Nachmittags-Öffnungszeit liegen.',
    'missing_closing_time' => 'Wenn Sie :day :session Öffnungszeit angeben, müssen Sie auch die Schließzeit angeben.',
    'missing_opening_time' => 'Wenn Sie :day :session Schließzeit angeben, müssen Sie auch die Öffnungszeit angeben.',
    'opening_before_closing' => 'Die :day :session Öffnungszeit muss vor der Schließzeit liegen.',
],
```

## Parametri Dinamici

### Parametri Supportati
- `:day` - Nome del giorno localizzato (es: "Lunedì", "Monday", "Montag")
- `:session` - Sessione localizzata (es: "mattina", "morning", "Vormittag")

### Esempio di Utilizzo
```php
// Input: day = "Monday", session = "morning"
// Output IT: "Per Monday, l'orario di chiusura mattina deve essere..."
// Output EN: "For Monday, morning closing time must be..."
// Output DE: "Für Monday muss die Vormittags-Schließzeit..."
```

## Best Practices Implementate

### Struttura File
1. **Strict types** declaration in tutti i file
2. **Array syntax breve** `[]` invece di `array()`
3. **Struttura gerarchica** con sezioni logiche
4. **Naming consistente** tra le lingue

### Localizzazione
1. **Nessuna stringa hardcoded** nel codice PHP
2. **Traduzioni complete** per tutte le lingue supportate
3. **Parametri dinamici** per personalizzazione messaggi
4. **Terminologia appropriata** per dominio medico

### Code Quality
1. **TransTrait** per performance e consistenza
2. **Parametri tipizzati** per sicurezza
3. **Messaggi user-friendly** e informativi
4. **Struttura scalabile** per nuove validazioni

## Estensibilità

### Aggiunta Nuove Validazioni
Per aggiungere nuove validazioni agli orari di apertura:

1. **Aggiungere chiave** in tutti e tre i file validation.php
2. **Implementare logica** in OpeningHoursRule.php
3. **Utilizzare TransTrait** per accedere alle traduzioni
4. **Testare** in tutte le lingue

### Aggiunta Nuove Lingue
Per supportare una nuova lingua (es: francese):

1. **Creare** `Modules/UI/lang/fr/validation.php`
2. **Tradurre** tutti i messaggi appropriatamente
3. **Testare** la validazione nella nuova lingua
4. **Aggiornare** documentazione

## Testing Multilingua

### Test per Ogni Lingua
```php
// Test italiano
App::setLocale('it');
$rule = new OpeningHoursRule();
// Verificare messaggi in italiano

// Test inglese
App::setLocale('en');
$rule = new OpeningHoursRule();
// Verificare messaggi in inglese

// Test tedesco
App::setLocale('de');
$rule = new OpeningHoursRule();
// Verificare messaggi in tedesco
```

### Validazione Parametri
Verificare che i parametri `:day` e `:session` vengano sostituiti correttamente in tutte le lingue.

## Benefici della Implementazione

### Per gli Utenti
- **Messaggi nella lingua nativa** per migliore comprensione
- **Terminologia medica appropriata** per ogni cultura
- **User experience coerente** in tutte le lingue

### Per il Team di Sviluppo
- **Codice pulito** senza stringhe hardcoded
- **Manutenibilità migliorata** delle traduzioni
- **Scalabilità** per nuove lingue
- **Conformità** alle best practices Laravel

### Per il Progetto
- **Supporto internazionale** completo
- **Professionalità** nell'approccio multilingua
- **Facilità di espansione** in nuovi mercati

## Collegamenti
- [Opening Hours Rule](../app/Rules/OpeningHoursRule.php)
- [TransTrait Documentation](../../Xot/docs/trans_trait.md)
- [Opening Hours Field](./opening_hours_field.md)
- [Localization Guidelines](./localization_guidelines.md)

*Implementazione completata: gennaio 2025*


---

## Fonte: `docs/vscode-filament-extension.md`

# VSCode Filament Extension (doonfrs.vscode-filament)

## Cos'è
Estensione per Visual Studio Code che fornisce **syntax highlighting** e **autocompletamento intelligente** per i componenti UI di Laravel Filament nei file Blade.

---

## Funzionalità principali
- **Autocompletamento dei componenti**: suggerisce tutti i componenti Filament disponibili (UI, Action, Form, Table) mentre si scrive nei file Blade.
- **Autocompletamento degli attributi**: mostra gli attributi disponibili per ciascun componente.
- **Autocompletamento dei valori**: suggerisce valori validi per determinati attributi (es. varianti, size, color).
- **Icon System Autocompletion**: suggerisce i nomi delle icone Filament quando si usano attributi relativi alle icone.
- **Syntax Highlighting**: evidenzia la sintassi Blade specifica dei componenti Filament.

---

## Componenti supportati
- **UI Components**
- **Action Components**
- **Form Components**
- **Table Components**

---

## Esempi d'uso
```blade
<x-filament::button label="Salva" color="primary" />
<x-filament::icon name="heroicon-o-user" />
```

Durante la digitazione di `<x-filament::`, l'estensione suggerisce i componenti e completa automaticamente attributi e valori.

---

## Installazione
- **Marketplace**: Cerca "Filament" su [VS Code Marketplace](https://marketplace.visualstudio.com/items?itemName=doonfrs.vscode-filament) e installa l'estensione.
- **Terminale**:
  ```sh
  code --install-extension doonfrs.vscode-filament
  ```

---

## Analisi e Consigli di Configurazione

L'estensione **doonfrs.vscode-filament** migliora notevolmente lo sviluppo Filament in VSCode offrendo:

- Autocompletamento intelligente di **componenti**, **attributi** e **valori** direttamente in Blade e PHP.
- Suggerimenti per **icon** e **varianti**, evitando errori di metodo non supportato.
- Evidenziazione della sintassi specifica Filament.

**Raccomandazioni di configurazione**:

```jsonc
// .vscode/settings.json
{
  "doonfrs.vscode-filament.enable": true,
  "doonfrs.vscode-filament.fileExtensions": [".blade.php", ".php"],
  "doonfrs.vscode-filament.searchPaths": [
    "app/Filament/Resources",
    "Modules/*/app/Filament/Resources",
    "resources/views",
    "Modules/*/resources/views"
  ]
}
```

- Aggiungere i percorsi dei moduli personalizzati per includere risorse e componenti custom.
- Verificare la compatibilità con le versioni di Filament e aggiornare l’estensione regolarmente.
- Utilizzare l'autocomplete per evitare l’uso di metodi non esistenti (es. `->prefixIcon()` su FileUpload).

**Vantaggi**:

- Riduzione di errori di battitura e di API incompatibili.
- Maggiore velocità nello sviluppo di UI Filament.
- Allineamento con le convenzioni di progetto (naming, namespace, metodi supportati).

**Limiti**:

- Può non riconoscere plugin Filament personalizzati non registrati.
- Richiede una buona configurazione di `searchPaths` per progetti modulati.

---

## Best Practice
- Consigliata per chi sviluppa UI Blade con Filament: velocizza la scrittura, riduce errori di sintassi e omissioni di attributi.
- Utile per scoprire rapidamente le opzioni disponibili di ogni componente.
- Favorisce la standardizzazione dei componenti UI nei progetti Laravel.

---

## Limitazioni e note
- L'autocompletamento è disponibile solo nei file Blade (`.blade.php`).
- Alcuni componenti personalizzati potrebbero non essere riconosciuti se non seguono la convenzione Filament.
- Verifica sempre la documentazione ufficiale Filament per API avanzate.

---

## Link utili
- [Estensione su VSCode Marketplace](https://marketplace.visualstudio.com/items?itemName=doonfrs.vscode-filament)
- [Repository GitHub](https://github.com/doonfrs/vscode-filament)
- [Documentazione Filament](https://filamentphp.com/docs)

---

## Aggiornamenti
Per segnalare bug o suggerire miglioramenti, usa la [pagina GitHub dell'estensione](https://github.com/doonfrs/vscode-filament).
# VSCode Filament Extension (doonfrs.vscode-filament)

## Cos'è
Estensione per Visual Studio Code che fornisce **syntax highlighting** e **autocompletamento intelligente** per i componenti UI di Laravel Filament nei file Blade.

---

## Funzionalità principali
- **Autocompletamento dei componenti**: suggerisce tutti i componenti Filament disponibili (UI, Action, Form, Table) mentre si scrive nei file Blade.
- **Autocompletamento degli attributi**: mostra gli attributi disponibili per ciascun componente.
- **Autocompletamento dei valori**: suggerisce valori validi per determinati attributi (es. varianti, size, color).
- **Icon System Autocompletion**: suggerisce i nomi delle icone Filament quando si usano attributi relativi alle icone.
- **Syntax Highlighting**: evidenzia la sintassi Blade specifica dei componenti Filament.

---

## Componenti supportati
- **UI Components**
- **Action Components**
- **Form Components**
- **Table Components**

---

## Esempi d'uso
```blade
<x-filament::button label="Salva" color="primary" />
<x-filament::icon name="heroicon-o-user" />
```

Durante la digitazione di `<x-filament::`, l'estensione suggerisce i componenti e completa automaticamente attributi e valori.

---

## Installazione
- **Marketplace**: Cerca "Filament" su [VS Code Marketplace](https://marketplace.visualstudio.com/items?itemName=doonfrs.vscode-filament) e installa l'estensione.
- **Terminale**:
  ```sh
  code --install-extension doonfrs.vscode-filament
  ```

---

## Analisi e Consigli di Configurazione

L'estensione **doonfrs.vscode-filament** migliora notevolmente lo sviluppo Filament in VSCode offrendo:

- Autocompletamento intelligente di **componenti**, **attributi** e **valori** direttamente in Blade e PHP.
- Suggerimenti per **icon** e **varianti**, evitando errori di metodo non supportato.
- Evidenziazione della sintassi specifica Filament.

**Raccomandazioni di configurazione**:

```jsonc
// .vscode/settings.json
{
  "doonfrs.vscode-filament.enable": true,
  "doonfrs.vscode-filament.fileExtensions": [".blade.php", ".php"],
  "doonfrs.vscode-filament.searchPaths": [
    "app/Filament/Resources",
    "Modules/*/app/Filament/Resources",
    "resources/views",
    "Modules/*/resources/views"
  ]
}
```

- Aggiungere i percorsi dei moduli personalizzati per includere risorse e componenti custom.
- Verificare la compatibilità con le versioni di Filament e aggiornare l’estensione regolarmente.
- Utilizzare l'autocomplete per evitare l’uso di metodi non esistenti (es. `->prefixIcon()` su FileUpload).

**Vantaggi**:

- Riduzione di errori di battitura e di API incompatibili.
- Maggiore velocità nello sviluppo di UI Filament.
- Allineamento con le convenzioni di progetto (naming, namespace, metodi supportati).

**Limiti**:

- Può non riconoscere plugin Filament personalizzati non registrati.
- Richiede una buona configurazione di `searchPaths` per progetti modulati.

---

## Best Practice
- Consigliata per chi sviluppa UI Blade con Filament: velocizza la scrittura, riduce errori di sintassi e omissioni di attributi.
- Utile per scoprire rapidamente le opzioni disponibili di ogni componente.
- Favorisce la standardizzazione dei componenti UI nei progetti Laravel.

---

## Limitazioni e note
- L'autocompletamento è disponibile solo nei file Blade (`.blade.php`).
- Alcuni componenti personalizzati potrebbero non essere riconosciuti se non seguono la convenzione Filament.
- Verifica sempre la documentazione ufficiale Filament per API avanzate.

---

## Link utili
- [Estensione su VSCode Marketplace](https://marketplace.visualstudio.com/items?itemName=doonfrs.vscode-filament)
- [Repository GitHub](https://github.com/doonfrs/vscode-filament)
- [Documentazione Filament](https://filamentphp.com/docs)

---

## Aggiornamenti
Per segnalare bug o suggerire miglioramenti, usa la [pagina GitHub dell'estensione](https://github.com/doonfrs/vscode-filament).


---

## Fonte: `docs/vscode-filament-plugin.md`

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
- [Form Components](domain-07.md)
- [Naming Conventions](architecture-01.md)
- [Translation System](../../Lang/docs/translation-system.md)

## Vedi Anche
- [VSCode PHP Setup](operations-01.md)
- [Development Tools](development-tools.md)
- [Filament Documentation](https://filamentphp.com/docs)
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
- [Form Components](domain-07.md)
- [Naming Conventions](architecture-01.md)
- [Translation System](../../Lang/project_docs/translation-system.md)
- [Translation System](../../Lang/project_docs/translation-system.md)
- [Translation System](../../Lang/project_docs/translation-system.md)

## Vedi Anche
- [VSCode PHP Setup](operations-01.md)
- [Development Tools](development-tools.md)
- [Filament Documentation](https://filamentphp.com/docs)
- [Filament Documentation](https://filamentphp.com/docs)
- [Filament Documentation](https://filamentphp.com/docs)


---

## Fonte: `docs/widget-optimization.md`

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
- [UI Components](domain-05.md)
- [Development Guidelines](development-guidelines.md)
- [Testing Strategy](testing-strategy.md)

---

*Ultimo aggiornamento: Giugno 2025*
*Autore: Analisi Automatica del Progetto*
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
- [UI Components](domain-05.md)
- [Development Guidelines](development-guidelines.md)
- [Testing Strategy](testing-strategy.md)

---

*Ultimo aggiornamento: Giugno 2025*
*Autore: Analisi Automatica del Progetto*


---

## Fonte: `docs/widgets.md`

# UI Widgets

## Overview

This document provides an overview of the available UI widgets in the application and how to use them.

## Available Widgets

### RedirectWidget

A widget that creates a clickable element that redirects to a specified URL.

#### Configuration

```json
{
    "type": "widget",
    "data": {
        "view": "pub_theme::components.blocks.widget.simple",
        "to": "/admin",
        "widget": "Modules\\UI\\Filament\\Widgets\\RedirectWidget",
        "label": "Go to Admin",
        "icon": "cog",
        "class": "custom-class",
        "external": false
    }
}
```

#### Properties

| Property | Type | Required | Description |
|----------|------|----------|-------------|
| view | string | No | The view to use for rendering the widget. Defaults to `ui::filament.widgets.redirect-widget`. |
| to | string | Yes | The target URL for redirection. |
| label | string | No | The text to display on the button/link. Defaults to 'Vai'. |
| icon | string | No | The Heroicon name to display before the label (without the 'heroicon-o-' prefix). |
| class | string | No | Additional CSS classes to apply to the button/link. |
| external | boolean | No | Whether to open the link in a new tab. Defaults to `false`. |

#### Usage Example

```php
use Modules\UI\Filament\Widgets\RedirectWidget;

// Create a simple redirect button
$widget = RedirectWidget::configure([
    'to' => '/dashboard',
    'label' => 'Go to Dashboard',
    'icon' => 'home',
    'class' => 'bg-blue-500 hover:bg-blue-600',
]);

// In a Blade view
<x-dynamic-component :component="$widget" />
```

### Other Available Widgets

- `GroupWidget`: Groups multiple widgets together
- `HeroWidget`: Displays a hero section
- `OverlookWidget`: Provides an overview of key metrics
- `RowWidget`: Arranges widgets in a row
- `StatWithIconWidget`: Displays a statistic with an icon
- `StatsOverviewWidget`: Shows multiple statistics in a grid
- `UserCalendarWidget`: Displays a user's calendar

## Creating Custom Widgets

To create a new widget:

1. Create a new class in `Modules/UI/app/Filament/Widgets/`
2. Extend `XotBaseWidget`
3. Implement the required methods:
   - `getFormSchema()`: Define the widget's form fields
   - `getViewData()`: Prepare data for the view
   - `canView()`: Determine if the widget should be displayed

## Best Practices

- Keep widget logic minimal and focused on a single responsibility
- Use configuration arrays for customization
- Document all available options and their defaults
- Follow the established naming conventions and patterns
