# domain-12

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/table-components.md`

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
- [Componenti Base](domain-02.md)
- [Componenti Form](domain-07.md)
- [Componenti Chart](domain-03.md)
- [Componenti Layout](domain-09.md)
- [Documentazione Frontend](../Cms/docs/frontend-architecture.md)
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
- [Componenti Base](domain-02.md)
- [Componenti Form](domain-07.md)
- [Componenti Chart](domain-03.md)
- [Componenti Layout](domain-09.md)
- [Documentazione Frontend](../Cms/project_docs/frontend-architecture.md)
- [Documentazione Frontend](../Cms/project_docs/frontend-architecture.md)
- [Documentazione Frontend](../Cms/project_docs/frontend-architecture.md)


---

## Fonte: `docs/table-layout-enum-analysis.md`

# Analisi Completa TableLayoutEnum

## Data: 2025-01-06

## Panoramica

Il `TableLayoutEnum` è un enum PHP che gestisce i layout delle tabelle nei componenti Filament UI. Fornisce un sistema standardizzato per alternare tra visualizzazioni a lista e griglia con configurazioni responsive appropriate.

## Scopo e Funzionalità

### Obiettivo Principale
- **Gestione Layout**: Alternare tra layout lista e griglia
- **Responsive Design**: Configurazioni grid per diverse dimensioni schermo
- **Type Safety**: Implementazione con interfacce Filament per colori, icone e label
- **UX Consistency**: Esperienza utente coerente attraverso l'applicazione

### Caso d'Uso
```php
// Esempio di utilizzo in ListRecords
class ListUsers extends ListRecords
{
    protected TableLayoutEnum $layout = TableLayoutEnum::LIST;

    public function table(Table $table): Table
    {
        return $table
            ->columns($this->getColumnsForLayout())
            ->contentGrid($this->layout->getTableContentGrid());
    }
}
```

## Analisi Tecnica

### Interfacce Implementate
- `HasColor`: Fornisce colori per UI components
- `HasIcon`: Fornisce icone Heroicon
- `HasLabel`: Fornisce label tradotte

### Metodi Principali

#### 1. `init()` - Layout di Default
```php
public static function init(): self
{
    return self::LIST;
}
```
- **Scopo**: Fornisce layout predefinito
- **Valore**: `LIST` (layout tradizionale)

#### 2. `getLabel()` - Traduzioni
```php
public function getLabel(): string
{
    return match ($this) {
        self::LIST => __('ui::table-layout.list.label'),
        self::GRID => __('ui::table-layout.grid.label'),
    };
}
```
- **Scopo**: Label tradotte per UI
- **Dipendenze**: File traduzioni `ui::table-layout.*`

#### 3. `getColor()` - Colori UI
```php
public function getColor(): string
{
    return match ($this) {
        self::LIST => 'primary',
        self::GRID => 'secondary',
    };
}
```
- **Scopo**: Colori per componenti UI
- **Valori**: `primary` per lista, `secondary` per griglia

#### 4. `getIcon()` - Icone Heroicon
```php
public function getIcon(): string
{
    return match ($this) {
        self::LIST => 'heroicon-o-list-bullet',
        self::GRID => 'heroicon-o-squares-2x2',
    };
}
```
- **Scopo**: Icone per toggle buttons
- **Icone**: Lista e griglia con Heroicon

#### 5. `toggle()` - Alternanza Layout
```php
public function toggle(): self
{
    return match ($this) {
        self::LIST => self::GRID,
        self::GRID => self::LIST,
    };
}
```
- **Scopo**: Alternare tra layout
- **Pattern**: Bidirezionale LIST ↔ GRID

#### 6. `getTableContentGrid()` - Configurazione Responsive
```php
public function getTableContentGrid(): ?array
{
    return $this->isGridLayout()
        ? [
            'sm' => 1,
            'md' => 2,
            'lg' => 3,
            'xl' => 4,
            '2xl' => 5,
        ]
        : null;
}
```
- **Scopo**: Grid responsive per layout griglia
- **Breakpoints**: sm, md, lg, xl, 2xl
- **Colonne**: 1-5 colonne in base alla dimensione

#### 7. `getTableColumns()` - Colonne Dinamiche
```php
public function getTableColumns(array $listColumns, array $gridColumns): array
{
    return $this->isGridLayout() ? $gridColumns : $listColumns;
}
```
- **Scopo**: Selezionare colonne appropriate per layout
- **Parametri**: Array espliciti per type safety
- **Approccio**: Esplicito invece di debug_backtrace

## Architettura e Design Patterns

### 1. Enum Pattern
- **Vantaggi**: Type safety, immutabilità, centralizzazione
- **Uso**: Gestione stati layout con valori predefiniti

### 2. Strategy Pattern
- **Implementazione**: Metodi che cambiano comportamento in base al layout
- **Esempio**: `getTableColumns()` con strategie diverse per lista/griglia

### 3. Factory Pattern
- **Implementazione**: `getOptions()` crea array di opzioni
- **Uso**: Popolamento dropdown e select

### 4. Interface Segregation
- **Interfacce**: `HasColor`, `HasIcon`, `HasLabel`
- **Vantaggio**: Implementazione selettiva delle funzionalità

## Dipendenze e Integrazione

### Traduzioni Richieste
```php
// File: Modules/UI/lang/it/table-layout.php
return [
    'list' => [
        'label' => 'Lista',
        'description' => 'Visualizzazione a lista tradizionale',
        'tooltip' => 'Mostra elementi in formato lista',
    ],
    'grid' => [
        'label' => 'Griglia',
        'description' => 'Visualizzazione a griglia con card',
        'tooltip' => 'Mostra elementi in formato griglia',
    ],
];
```

### Integrazione Filament
- **Table Components**: Integrazione con `Filament\Tables`
- **Content Grid**: Supporto per `contentGrid()` method
- **Responsive Design**: Breakpoints Tailwind CSS

## Best Practices Implementate

### 1. Type Safety
- `declare(strict_types=1);`
- Type hints espliciti
- Return types specifici

### 2. PHPDoc Completo
- Documentazione per ogni metodo
- Esempi di utilizzo
- Collegamenti a documentazione correlata

### 3. Naming Conventions
- Metodi descrittivi (`isGridLayout()`, `isListLayout()`)
- Costanti chiare (`LIST`, `GRID`)
- Nomi file in minuscolo

### 4. Error Handling
- Match expressions per gestione sicura
- Valori di default appropriati
- Null safety per grid configuration

## Esempi di Utilizzo

### 1. ListRecords Implementation
```php
class ListUsers extends ListRecords
{
    protected TableLayoutEnum $layout;

    public function mount(): void
    {
        $this->layout = TableLayoutEnum::init();
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('toggleLayout')
                ->icon($this->layout->getIcon())
                ->color($this->layout->getColor())
                ->label($this->layout->getLabel())
                ->action(function () {
                    $this->layout = $this->layout->toggle();
                }),
        ];
    }
}
```

### 2. Table Configuration
```php
public function table(Table $table): Table
{
    return $table
        ->columns($this->getColumnsForLayout())
        ->contentGrid($this->layout->getTableContentGrid())
        ->paginated([10, 25, 50])
        ->defaultSort('created_at', 'desc');
}
```

### 3. Column Selection
```php
protected function getColumnsForLayout(): array
{
    $listColumns = [
        Tables\Columns\TextColumn::make('name')->sortable(),
        Tables\Columns\TextColumn::make('email')->searchable(),
        Tables\Columns\TextColumn::make('created_at')->dateTime(),
    ];

    $gridColumns = [
        Tables\Columns\Layout\Stack::make([
            Tables\Columns\TextColumn::make('name')->weight(FontWeight::Bold),
            Tables\Columns\TextColumn::make('email'),
        ]),
    ];

    return $this->layout->getTableColumns($listColumns, $gridColumns);
}
```

## Considerazioni di Performance

### 1. Memory Usage
- **Enum**: Valori immutabili, memoria efficiente
- **Match**: Più veloce di switch per enum

### 2. CPU Usage
- **Match Expressions**: Ottimizzate dal compilatore PHP
- **Method Calls**: Minimi overhead

### 3. Network Impact
- **Responsive Grid**: CSS nativo, nessun JS aggiuntivo
- **Icon Loading**: Heroicon già caricato

## Sicurezza e Validazione

### 1. Input Validation
- **Enum Values**: Solo valori predefiniti validi
- **Type Safety**: Previene errori runtime

### 2. XSS Prevention
- **Label Translation**: Escape automatico da Laravel
- **Icon Names**: Stringhe sicure, non user input

### 3. CSRF Protection
- **Toggle Actions**: Protezione CSRF di Filament
- **Form Submissions**: Token automatici

## Testing Strategy

### 1. Unit Tests
```php
class TableLayoutEnumTest extends TestCase
{
    public function test_init_returns_list(): void
    {
        $this->assertEquals(TableLayoutEnum::LIST, TableLayoutEnum::init());
    }

    public function test_toggle_switches_layout(): void
    {
        $layout = TableLayoutEnum::LIST;
        $this->assertEquals(TableLayoutEnum::GRID, $layout->toggle());
        $this->assertEquals(TableLayoutEnum::LIST, $layout->toggle()->toggle());
    }
}
```

### 2. Integration Tests
- Test con componenti Filament reali
- Verifica responsive behavior
- Test traduzioni

## Roadmap e Miglioramenti

### 1. Short Term
- [ ] Implementare traduzioni mancanti
- [ ] Aggiungere test unitari completi
- [ ] Documentare esempi avanzati

### 2. Medium Term
- [ ] Supporto per layout personalizzati
- [ ] Animazioni di transizione
- [ ] Persistenza preferenze utente

### 3. Long Term
- [ ] Layout masonry
- [ ] Layout timeline
- [ ] Layout calendar

## Collegamenti

- [Usage Guide](domain-12.md)
- [Conflict Resolution](domain-05.md)
- [Translation Standards](../../../docs/translation_standards.md)
- [Filament Best Practices](../../../docs/filament_best_practices.md)

*Ultimo aggiornamento: 2025-01-06*
# Analisi Completa TableLayoutEnum

## Data: 2025-01-06

## Panoramica

Il `TableLayoutEnum` è un enum PHP che gestisce i layout delle tabelle nei componenti Filament UI. Fornisce un sistema standardizzato per alternare tra visualizzazioni a lista e griglia con configurazioni responsive appropriate.

## Scopo e Funzionalità

### Obiettivo Principale
- **Gestione Layout**: Alternare tra layout lista e griglia
- **Responsive Design**: Configurazioni grid per diverse dimensioni schermo
- **Type Safety**: Implementazione con interfacce Filament per colori, icone e label
- **UX Consistency**: Esperienza utente coerente attraverso l'applicazione

### Caso d'Uso
```php
// Esempio di utilizzo in ListRecords
class ListUsers extends ListRecords
{
    protected TableLayoutEnum $layout = TableLayoutEnum::LIST;

    public function table(Table $table): Table
    {
        return $table
            ->columns($this->getColumnsForLayout())
            ->contentGrid($this->layout->getTableContentGrid());
    }
}
```

## Analisi Tecnica

### Interfacce Implementate
- `HasColor`: Fornisce colori per UI components
- `HasIcon`: Fornisce icone Heroicon
- `HasLabel`: Fornisce label tradotte

### Metodi Principali

#### 1. `init()` - Layout di Default
```php
public static function init(): self
{
    return self::LIST;
}
```
- **Scopo**: Fornisce layout predefinito
- **Valore**: `LIST` (layout tradizionale)

#### 2. `getLabel()` - Traduzioni
```php
public function getLabel(): string
{
    return match ($this) {
        self::LIST => __('ui::table-layout.list.label'),
        self::GRID => __('ui::table-layout.grid.label'),
    };
}
```
- **Scopo**: Label tradotte per UI
- **Dipendenze**: File traduzioni `ui::table-layout.*`

#### 3. `getColor()` - Colori UI
```php
public function getColor(): string
{
    return match ($this) {
        self::LIST => 'primary',
        self::GRID => 'secondary',
    };
}
```
- **Scopo**: Colori per componenti UI
- **Valori**: `primary` per lista, `secondary` per griglia

#### 4. `getIcon()` - Icone Heroicon
```php
public function getIcon(): string
{
    return match ($this) {
        self::LIST => 'heroicon-o-list-bullet',
        self::GRID => 'heroicon-o-squares-2x2',
    };
}
```
- **Scopo**: Icone per toggle buttons
- **Icone**: Lista e griglia con Heroicon

#### 5. `toggle()` - Alternanza Layout
```php
public function toggle(): self
{
    return match ($this) {
        self::LIST => self::GRID,
        self::GRID => self::LIST,
    };
}
```
- **Scopo**: Alternare tra layout
- **Pattern**: Bidirezionale LIST ↔ GRID

#### 6. `getTableContentGrid()` - Configurazione Responsive
```php
public function getTableContentGrid(): ?array
{
    return $this->isGridLayout()
        ? [
            'sm' => 1,
            'md' => 2,
            'lg' => 3,
            'xl' => 4,
            '2xl' => 5,
        ]
        : null;
}
```
- **Scopo**: Grid responsive per layout griglia
- **Breakpoints**: sm, md, lg, xl, 2xl
- **Colonne**: 1-5 colonne in base alla dimensione

#### 7. `getTableColumns()` - Colonne Dinamiche
```php
public function getTableColumns(array $listColumns, array $gridColumns): array
{
    return $this->isGridLayout() ? $gridColumns : $listColumns;
}
```
- **Scopo**: Selezionare colonne appropriate per layout
- **Parametri**: Array espliciti per type safety
- **Approccio**: Esplicito invece di debug_backtrace

## Architettura e Design Patterns

### 1. Enum Pattern
- **Vantaggi**: Type safety, immutabilità, centralizzazione
- **Uso**: Gestione stati layout con valori predefiniti

### 2. Strategy Pattern
- **Implementazione**: Metodi che cambiano comportamento in base al layout
- **Esempio**: `getTableColumns()` con strategie diverse per lista/griglia

### 3. Factory Pattern
- **Implementazione**: `getOptions()` crea array di opzioni
- **Uso**: Popolamento dropdown e select

### 4. Interface Segregation
- **Interfacce**: `HasColor`, `HasIcon`, `HasLabel`
- **Vantaggio**: Implementazione selettiva delle funzionalità

## Dipendenze e Integrazione

### Traduzioni Richieste
```php
// File: Modules/UI/lang/it/table-layout.php
return [
    'list' => [
        'label' => 'Lista',
        'description' => 'Visualizzazione a lista tradizionale',
        'tooltip' => 'Mostra elementi in formato lista',
    ],
    'grid' => [
        'label' => 'Griglia',
        'description' => 'Visualizzazione a griglia con card',
        'tooltip' => 'Mostra elementi in formato griglia',
    ],
];
```

### Integrazione Filament
- **Table Components**: Integrazione con `Filament\Tables`
- **Content Grid**: Supporto per `contentGrid()` method
- **Responsive Design**: Breakpoints Tailwind CSS

## Best Practices Implementate

### 1. Type Safety
- `declare(strict_types=1);`
- Type hints espliciti
- Return types specifici

### 2. PHPDoc Completo
- Documentazione per ogni metodo
- Esempi di utilizzo
- Collegamenti a documentazione correlata

### 3. Naming Conventions
- Metodi descrittivi (`isGridLayout()`, `isListLayout()`)
- Costanti chiare (`LIST`, `GRID`)
- Nomi file in minuscolo

### 4. Error Handling
- Match expressions per gestione sicura
- Valori di default appropriati
- Null safety per grid configuration

## Esempi di Utilizzo

### 1. ListRecords Implementation
```php
class ListUsers extends ListRecords
{
    protected TableLayoutEnum $layout;

    public function mount(): void
    {
        $this->layout = TableLayoutEnum::init();
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('toggleLayout')
                ->icon($this->layout->getIcon())
                ->color($this->layout->getColor())
                ->label($this->layout->getLabel())
                ->action(function () {
                    $this->layout = $this->layout->toggle();
                }),
        ];
    }
}
```

### 2. Table Configuration
```php
public function table(Table $table): Table
{
    return $table
        ->columns($this->getColumnsForLayout())
        ->contentGrid($this->layout->getTableContentGrid())
        ->paginated([10, 25, 50])
        ->defaultSort('created_at', 'desc');
}
```

### 3. Column Selection
```php
protected function getColumnsForLayout(): array
{
    $listColumns = [
        Tables\Columns\TextColumn::make('name')->sortable(),
        Tables\Columns\TextColumn::make('email')->searchable(),
        Tables\Columns\TextColumn::make('created_at')->dateTime(),
    ];

    $gridColumns = [
        Tables\Columns\Layout\Stack::make([
            Tables\Columns\TextColumn::make('name')->weight(FontWeight::Bold),
            Tables\Columns\TextColumn::make('email'),
        ]),
    ];

    return $this->layout->getTableColumns($listColumns, $gridColumns);
}
```

## Considerazioni di Performance

### 1. Memory Usage
- **Enum**: Valori immutabili, memoria efficiente
- **Match**: Più veloce di switch per enum

### 2. CPU Usage
- **Match Expressions**: Ottimizzate dal compilatore PHP
- **Method Calls**: Minimi overhead

### 3. Network Impact
- **Responsive Grid**: CSS nativo, nessun JS aggiuntivo
- **Icon Loading**: Heroicon già caricato

## Sicurezza e Validazione

### 1. Input Validation
- **Enum Values**: Solo valori predefiniti validi
- **Type Safety**: Previene errori runtime

### 2. XSS Prevention
- **Label Translation**: Escape automatico da Laravel
- **Icon Names**: Stringhe sicure, non user input

### 3. CSRF Protection
- **Toggle Actions**: Protezione CSRF di Filament
- **Form Submissions**: Token automatici

## Testing Strategy

### 1. Unit Tests
```php
class TableLayoutEnumTest extends TestCase
{
    public function test_init_returns_list(): void
    {
        $this->assertEquals(TableLayoutEnum::LIST, TableLayoutEnum::init());
    }

    public function test_toggle_switches_layout(): void
    {
        $layout = TableLayoutEnum::LIST;
        $this->assertEquals(TableLayoutEnum::GRID, $layout->toggle());
        $this->assertEquals(TableLayoutEnum::LIST, $layout->toggle()->toggle());
    }
}
```

### 2. Integration Tests
- Test con componenti Filament reali
- Verifica responsive behavior
- Test traduzioni

## Roadmap e Miglioramenti

### 1. Short Term
- [ ] Implementare traduzioni mancanti
- [ ] Aggiungere test unitari completi
- [ ] Documentare esempi avanzati

### 2. Medium Term
- [ ] Supporto per layout personalizzati
- [ ] Animazioni di transizione
- [ ] Persistenza preferenze utente

### 3. Long Term
- [ ] Layout masonry
- [ ] Layout timeline
- [ ] Layout calendar

## Collegamenti

- [Usage Guide](domain-12.md)
- [Conflict Resolution](domain-05.md)
- [Translation Standards](../../../docs/translation_standards.md)
- [Filament Best Practices](../../../docs/filament_best_practices.md)

*Ultimo aggiornamento: 2025-01-06*


---

## Fonte: `docs/table-layout-enum-complete-guide.md`

# TableLayoutEnum - Guida Completa

## Panoramica

Il `TableLayoutEnum` è un componente fondamentale del modulo UI che gestisce i layout delle tabelle in Filament. Fornisce un sistema standardizzato per alternare tra visualizzazioni a lista e a griglia, migliorando l'esperienza utente e la flessibilità dell'interfaccia.

## Scopo e Funzionalità

### Obiettivo Principale
- **Gestione Layout**: Fornisce due modalità di visualizzazione per le tabelle Filament
- **Responsive Design**: Adatta automaticamente il layout per diversi dispositivi
- **User Experience**: Permette agli utenti di scegliere la visualizzazione preferita
- **Consistenza**: Standardizza il comportamento dei layout in tutto il progetto

### Layout Disponibili

#### 1. LIST Layout
- **Tipo**: Visualizzazione tradizionale a tabella
- **Icona**: `heroicon-o-list-bullet`
- **Colore**: `primary`
- **Caratteristiche**:
  - Righe di tabella standard
  - Colonne ben definite
  - Ordinamento e filtri tradizionali
  - Ideale per dati strutturati

#### 2. GRID Layout
- **Tipo**: Visualizzazione a griglia con carte
- **Icona**: `heroicon-o-squares-2x2`
- **Colore**: `secondary`
- **Caratteristiche**:
  - Carte responsive
  - Layout adattivo per dispositivi mobili
  - Visualizzazione più moderna
  - Ideale per contenuti multimediali

## Implementazione Tecnica

### Struttura Base

```php
<?php

declare(strict_types=1);

namespace Modules\UI\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;

enum TableLayoutEnum: string implements HasColor, HasIcon, HasLabel
{
    case LIST = 'list';
    case GRID = 'grid';

    // Metodi di implementazione...
}
```

### Interfacce Implementate

1. **HasLabel**: Fornisce etichette tradotte per l'interfaccia
2. **HasColor**: Assegna colori specifici per ogni layout
3. **HasIcon**: Fornisce icone Heroicon per i controlli

### Metodi Principali

#### `getLabel()`
```php
public function getLabel(): string
{
    return match ($this) {
        self::LIST => __('ui::table-layout.list.label'),
        self::GRID => __('ui::table-layout.grid.label'),
    };
}
```

#### `getColor()`
```php
public function getColor(): string
{
    return match ($this) {
        self::LIST => 'primary',
        self::GRID => 'secondary',
    };
}
```

#### `getIcon()`
```php
public function getIcon(): string
{
    return match ($this) {
        self::LIST => 'heroicon-o-list-bullet',
        self::GRID => 'heroicon-o-squares-2x2',
    };
}
```

#### `toggle()`
```php
public function toggle(): self
{
    return match ($this) {
        self::LIST => self::GRID,
        self::GRID => self::LIST,
    };
}
```

#### `getTableContentGrid()`
```php
public function getTableContentGrid(): ?array
{
    return $this->isGridLayout()
        ? [
            'sm' => 1,
            'md' => 2,
            'lg' => 3,
            'xl' => 4,
            '2xl' => 5,
        ]
        : null;
}
```

#### `getTableColumns()`
```php
public function getTableColumns(array $listColumns, array $gridColumns): array
{
    return $this->isGridLayout() ? $gridColumns : $listColumns;
}
```

## Utilizzo nelle Classi Filament

### Esempio Completo

```php
<?php

declare(strict_types=1);

namespace Modules\YourModule\Filament\Resources;

use Filament\Tables;
use Filament\Tables\Table;
use Modules\UI\Enums\TableLayoutEnum;
use Modules\Xot\Filament\Resources\XotBaseListRecords;

class YourResourceListRecords extends XotBaseListRecords
{
    protected TableLayoutEnum $layout = TableLayoutEnum::LIST;

    public function mount(): void
    {
        parent::mount();
        $this->layout = TableLayoutEnum::LIST;
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns($this->getColumnsForLayout())
            ->contentGrid($this->layout->getTableContentGrid())
            ->actions([
                Tables\Actions\Action::make('toggleLayout')
                    ->icon($this->layout->getIcon())
                    ->color($this->layout->getColor())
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
            Tables\Columns\TextColumn::make('created_at')
                ->dateTime(),
        ];

        $gridColumns = [
            Tables\Columns\Layout\Stack::make([
                Tables\Columns\TextColumn::make('name')
                    ->weight(\Filament\Support\Enums\FontWeight::Bold),
                Tables\Columns\TextColumn::make('email'),
            ]),
            Tables\Columns\Layout\Stack::make([
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime(),
            ]),
        ];

        return $this->layout->getTableColumns($listColumns, $gridColumns);
    }
}
```

## Configurazione Responsive

### Breakpoint Grid
Il layout GRID utilizza una configurazione responsive:

```php
[
    'sm' => 1,   // Mobile: 1 colonna
    'md' => 2,   // Tablet: 2 colonne
    'lg' => 3,   // Desktop piccolo: 3 colonne
    'xl' => 4,   // Desktop medio: 4 colonne
    '2xl' => 5,  // Desktop grande: 5 colonne
]
```

### CSS Classes
Ogni layout ha le sue classi CSS:

```php
public function getContainerClasses(): string
{
    return match ($this) {
        self::LIST => 'table-layout-list',
        self::GRID => 'table-layout-grid',
    };
}
```

## Traduzioni

### Struttura File di Traduzione
```php
// laravel/Modules/UI/lang/it/table-layout.php
return [
    'list' => [
        'label' => 'Lista',
        'description' => 'Visualizzazione tradizionale in formato tabella',
        'tooltip' => 'Mostra i dati in righe di tabella',
    ],
    'grid' => [
        'label' => 'Griglia',
        'description' => 'Visualizzazione a griglia responsive',
        'tooltip' => 'Mostra i dati in formato griglia con carte',
    ],
    'toggle' => [
        'label' => 'Cambia Layout',
        'tooltip' => 'Alterna tra visualizzazione lista e griglia',
    ],
];
```

## Best Practices

### 1. Definizione Colonne
- **List Columns**: Usare colonne standard per dati strutturati
- **Grid Columns**: Usare `Layout\Stack` per contenuti complessi
- **Separazione**: Mantenere logica separata per ogni layout

### 2. Traduzioni Enum
- **SEMPRE** usare `transClass()` negli enum per le traduzioni
- **MAI** usare `__()` o `trans()` direttamente negli enum
- **SEMPRE** struttura espansa nei file di traduzione
- **SEMPRE** `use TransTrait;` negli enum

### 2. Performance
- **Lazy Loading**: Caricare colonne solo quando necessario
- **Caching**: Memorizzare il layout preferito dell'utente
- **Optimization**: Minimizzare il numero di colonne per il grid

### 3. Accessibilità
- **ARIA Labels**: Fornire etichette appropriate per screen reader
- **Keyboard Navigation**: Supportare navigazione da tastiera
- **Focus Management**: Gestire correttamente il focus

### 4. Responsive Design
- **Mobile First**: Progettare prima per mobile
- **Breakpoints**: Utilizzare breakpoint standard
- **Touch Friendly**: Rendere i controlli touch-friendly

## Testing

### Test Unitari
```php
<?php

declare(strict_types=1);

namespace Modules\UI\Tests\Unit\Enums;

use Modules\UI\Enums\TableLayoutEnum;
use Tests\TestCase;

class TableLayoutEnumTest extends TestCase
{
    /** @test */
    public function it_returns_correct_labels(): void
    {
        $this->assertEquals('Lista', TableLayoutEnum::LIST->getLabel());
        $this->assertEquals('Griglia', TableLayoutEnum::GRID->getLabel());
    }

    /** @test */
    public function it_toggles_correctly(): void
    {
        $this->assertEquals(TableLayoutEnum::GRID, TableLayoutEnum::LIST->toggle());
        $this->assertEquals(TableLayoutEnum::LIST, TableLayoutEnum::GRID->toggle());
    }

    /** @test */
    public function it_returns_correct_grid_configuration(): void
    {
        $gridConfig = TableLayoutEnum::GRID->getTableContentGrid();

        $this->assertIsArray($gridConfig);
        $this->assertEquals(1, $gridConfig['sm']);
        $this->assertEquals(5, $gridConfig['2xl']);
    }
}
```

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

### Debug
```php
// Debug del layout corrente
dd($this->layout->value);

// Debug delle colonne
dd($this->getColumnsForLayout());

// Debug della configurazione grid
dd($this->layout->getTableContentGrid());
```

## Collegamenti

- [UI Components](../components.md)
- [Filament Tables](https://filamentphp.com/docs/3.x/tables/overview)
- [Translation Standards](../../Xot/docs/translation-standards.md)
- [Enum Standards](../../../docs/enum_standards.md)

## Ultimo Aggiornamento
2025-01-27 - Documentazione completa TableLayoutEnum


---

## Fonte: `docs/table-layout-enum-comprehensive.md`

# TableLayoutEnum - Documentazione Completa

## Panoramica

Il `TableLayoutEnum` è un componente fondamentale del modulo UI che gestisce i layout delle tabelle in Filament. Fornisce un sistema standardizzato per alternare tra visualizzazioni lista e griglia, con supporto completo per traduzioni, icone e colori.

## REGOLA CRITICA: SEMPRE TransTrait

**ALWAYS use TransTrait and transClass() for enum translations, NEVER implement match() manually**

### Implementazione Corretta con TransTrait

```php
<?php

declare(strict_types=1);

namespace Modules\UI\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Modules\Xot\Filament\Traits\TransTrait;

enum TableLayoutEnum: string implements HasColor, HasIcon, HasLabel
{
    use TransTrait;

    case LIST = 'list';
    case GRID = 'grid';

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

    // Metodi di utilità
    public static function init(): self
    {
        return self::LIST;
    }

    public function toggle(): self
    {
        return match ($this) {
            self::LIST => self::GRID,
            self::GRID => self::LIST,
        };
    }

    public function isListLayout(): bool
    {
        return $this === self::LIST;
    }

    public function isGridLayout(): bool
    {
        return $this === self::GRID;
    }

    public function getTableContentGrid(): ?array
    {
        return match ($this) {
            self::LIST => null,
            self::GRID => [
                'sm' => 1,
                'md' => 2,
                'lg' => 3,
                'xl' => 4,
                '2xl' => 5,
            ],
        };
    }

    public function getTableColumns(array $listColumns, array $gridColumns): array
    {
        return match ($this) {
            self::LIST => $listColumns,
            self::GRID => $gridColumns,
        };
    }

    public function getOptions(): array
    {
        return [
            'list' => self::LIST,
            'grid' => self::GRID,
        ];
    }

    public function getContainerClasses(): string
    {
        return match ($this) {
            self::LIST => 'table-layout-list',
            self::GRID => 'table-layout-grid',
        };
    }
}
```

### Perché TransTrait è Obbligatorio

1. **DRY Principle**: Elimina duplicazione di codice
2. **Framework Consistency**: Approccio uniforme in tutti gli enum
3. **Automatic Fallbacks**: Meccanismi di fallback integrati
4. **Performance**: Cache delle traduzioni ottimizzata
5. **Maintainability**: Logica di traduzione centralizzata

## Scopo e Funzionalità

### Obiettivo Principale
- **Gestione Layout**: Fornisce un enum tipizzato per gestire i layout delle tabelle
- **Interfaccia Filament**: Implementa le interfacce `HasColor`, `HasIcon`, `HasLabel` per integrazione nativa
- **Responsive Design**: Supporta configurazioni responsive per diversi dispositivi
- **Type Safety**: Garantisce type safety completo con PHP 8.1+ enum

### Funzionalità Core

#### 1. Layout Types
```php
enum TableLayoutEnum: string
{
    case LIST = 'list';  // Layout tradizionale a righe
    case GRID = 'grid';  // Layout a griglia responsive
}
```

#### 2. Interfacce Filament
```php
implements HasColor, HasIcon, HasLabel
```
- `HasColor`: Fornisce colori per UI
- `HasIcon`: Fornisce icone per UI
- `HasLabel`: Fornisce etichette tradotte

#### 3. Metodi di Traduzione (TransTrait)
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
```

## File di Traduzione

### Struttura Obbligatoria
```php
// Modules/UI/lang/it/table-layout.php
return [
    'list' => [
        'label' => 'Lista',
        'color' => 'primary',
        'icon' => 'heroicon-o-list-bullet',
        'description' => 'Visualizzazione tradizionale a righe',
        'tooltip' => 'Mostra i dati in righe di tabella',
        'helper_text' => 'Layout ottimizzato per dati tabellari',
    ],
    'grid' => [
        'label' => 'Griglia',
        'color' => 'secondary',
        'icon' => 'heroicon-o-squares-2x2',
        'description' => 'Visualizzazione a griglia responsive',
        'tooltip' => 'Mostra i dati in formato griglia con card',
        'helper_text' => 'Layout ottimizzato per dispositivi mobili',
    ],
];
```

### Lingue Supportate
- `Modules/UI/lang/it/table-layout.php` (Italiano)
- `Modules/UI/lang/en/table-layout.php` (Inglese)
- `Modules/UI/lang/de/table-layout.php` (Tedesco)

## Utilizzo nelle Pagine Filament

### Esempio Completo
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
            ])->space(2),
        ];

        return $this->layout->getTableColumns($listColumns, $gridColumns);
    }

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

## API Reference

### Metodi Principali

#### `init(): self`
Restituisce il layout di default (LIST).

#### `toggle(): self`
Alterna tra LIST e GRID.

#### `isListLayout(): bool`
Verifica se il layout corrente è LIST.

#### `isGridLayout(): bool`
Verifica se il layout corrente è GRID.

#### `getTableContentGrid(): ?array`
Restituisce la configurazione responsive per il layout griglia.

#### `getTableColumns(array $listColumns, array $gridColumns): array`
Restituisce le colonne appropriate per il layout corrente.

#### `getOptions(): array`
Restituisce tutte le opzioni di layout come array.

#### `getContainerClasses(): string`
Restituisce le classi CSS per il styling del container.

### Metodi di Traduzione (TransTrait)

#### `getLabel(): string`
Restituisce l'etichetta tradotta per il layout.

#### `getColor(): string`
Restituisce il colore per il layout.

#### `getIcon(): string`
Restituisce l'icona per il layout.

#### `getDescription(): string`
Restituisce la descrizione tradotta per il layout.

#### `getTooltip(): string`
Restituisce il tooltip tradotto per il layout.

#### `getHelperText(): string`
Restituisce il testo di aiuto tradotto per il layout.

## Configurazione Responsive

### Layout Griglia
```php
[
    'sm' => 1,   // 1 colonna su schermi piccoli
    'md' => 2,   // 2 colonne su schermi medi
    'lg' => 3,   // 3 colonne su schermi grandi
    'xl' => 4,   // 4 colonne su schermi extra grandi
    '2xl' => 5,  // 5 colonne su schermi 2xl
]
```

### CSS Classes
```css
.table-layout-list {
    /* Stili per layout lista */
}

.table-layout-grid {
    /* Stili per layout griglia */
    display: grid;
    gap: 1rem;
}
```

## Best Practices

### 1. Implementazione Enum
- **SEMPRE** usare `TransTrait`
- **SEMPRE** usare `transClass()` per le traduzioni
- **MAI** implementare traduzioni manualmente
- **MAI** usare `match()` per le traduzioni

### 2. File di Traduzione
- Struttura espansa obbligatoria
- Tutte le lingue supportate
- Chiavi in inglese, valori nella lingua target

### 3. Utilizzo nelle Pagine
- Inizializzare layout nel `mount()`
- Usare `toggle()` per cambiare layout
- Reset table dopo cambio layout

### 4. Testing
- Testare tutti i metodi dell'enum
- Verificare traduzioni
- Controllare cambio layout

## Troubleshooting

### Problema: Traduzioni non visualizzate
**Soluzione**: Verificare che il file di traduzione esista e contenga le chiavi corrette.

### Problema: Layout non cambia
**Soluzione**: Verificare che il metodo `toggle()` sia chiamato correttamente.

### Problema: Errori PHPStan
**Soluzione**: Verificare che tutti i metodi abbiano tipi di ritorno espliciti.

## Collegamenti

- [TransTrait Documentation](../../Xot/docs/filament/trans-trait.md)
- [UI Module Architecture](architecture-01.md)
- [Filament Best Practices](../../../docs/filament_best_practices.md)
- [Translation Standards](../../../docs/translation_standards.md)
- [Table Components](domain-12.md)

---

**Ultimo aggiornamento**: Gennaio 2025
**Versione**: 2.0.0
**Compatibilità**: Filament 3.x, Laravel 10.x, PHP 8.1+


---

## Fonte: `docs/table-layout-enum-implementation-example.md`

# Esempio Implementazione TableLayoutEnum

## Data: 2025-01-27

## Scenario
Implementazione di una lista utenti con toggle tra layout lista e griglia utilizzando il `TableLayoutEnum`.

## Implementazione Completa

### 1. ListRecords Class

```php
<?php

declare(strict_types=1);

namespace Modules\User\Filament\Resources\UserResource\Pages;

use Filament\Actions\Action;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Filament\Support\Enums\FontWeight;
use Modules\UI\Enums\TableLayoutEnum;
use Modules\Xot\Filament\Resources\XotBaseListRecords;

class ListUsers extends XotBaseListRecords
{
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
            ->paginated([10, 25, 50])
            ->defaultSort('created_at', 'desc')
            ->searchable()
            ->filterable();
    }

    /**
     * Restituisce le colonne appropriate per il layout corrente
     */
    protected function getColumnsForLayout(): array
    {
        $listColumns = [
            TextColumn::make('name')
                ->searchable()
                ->sortable(),
            TextColumn::make('email')
                ->searchable()
                ->sortable(),
            TextColumn::make('created_at')
                ->dateTime()
                ->sortable(),
            TextColumn::make('status')
                ->badge()
                ->color(fn (string $state): string => match ($state) {
                    'active' => 'success',
                    'inactive' => 'danger',
                    default => 'gray',
                }),
        ];

        $gridColumns = [
            Stack::make([
                TextColumn::make('name')
                    ->weight(FontWeight::Bold)
                    ->searchable(),
                TextColumn::make('email')
                    ->searchable(),
                TextColumn::make('created_at')
                    ->dateTime(),
            ]),
            TextColumn::make('status')
                ->badge()
                ->color(fn (string $state): string => match ($state) {
                    'active' => 'success',
                    'inactive' => 'danger',
                    default => 'gray',
                }),
        ];

        return $this->layout->getTableColumns($listColumns, $gridColumns);
    }

    /**
     * Azioni header con toggle layout
     */
    protected function getHeaderActions(): array
    {
        return [
            Action::make('toggleLayout')
                ->icon($this->layout->getIcon())
                ->color($this->layout->getColor())
                ->action(function () {
                    $this->layout = $this->layout->toggle();
                }),
            // Altre azioni...
        ];
    }

    /**
     * Azioni bulk per il layout corrente
     */
    protected function getBulkActions(): array
    {
        return [
            Tables\Actions\BulkAction::make('activate')
                ->icon('heroicon-o-check-circle')
                ->action(function ($records) {
                    // Logica attivazione
                })
                ->visible(fn () => $this->layout->isListLayout()),
            Tables\Actions\BulkAction::make('deactivate')
                ->icon('heroicon-o-x-circle')
                ->action(function ($records) {
                    // Logica disattivazione
                })
                ->visible(fn () => $this->layout->isListLayout()),
        ];
    }
}
```

### 2. Traduzioni Richieste

#### File: `Modules/User/lang/it/fields.php`
```php
<?php

declare(strict_types=1);

return [
    'name' => [
        'label' => 'Nome',
        'placeholder' => 'Inserisci nome',
        'tooltip' => 'Nome completo dell\'utente',
        'helper_text' => 'Nome e cognome dell\'utente',
    ],
    'email' => [
        'label' => 'Email',
        'placeholder' => 'Inserisci email',
        'tooltip' => 'Indirizzo email dell\'utente',
        'helper_text' => 'Email valida per le comunicazioni',
    ],
    'created_at' => [
        'label' => 'Data Creazione',
        'placeholder' => '',
        'tooltip' => 'Data di registrazione dell\'utente',
        'helper_text' => 'Data di creazione dell\'account',
    ],
    'status' => [
        'label' => 'Stato',
        'placeholder' => '',
        'tooltip' => 'Stato attuale dell\'utente',
        'helper_text' => 'Stato attivo o inattivo',
    ],
];
```

#### File: `Modules/User/lang/it/actions.php`
```php
<?php

declare(strict_types=1);

return [
    'activate' => [
        'label' => 'Attiva',
        'tooltip' => 'Attiva gli utenti selezionati',
        'helper_text' => 'Rendi attivi gli utenti selezionati',
    ],
    'deactivate' => [
        'label' => 'Disattiva',
        'tooltip' => 'Disattiva gli utenti selezionati',
        'helper_text' => 'Rendi inattivi gli utenti selezionati',
    ],
];
```

#### File: `Modules/UI/lang/it/table-layout.php` (aggiornato)
```php
<?php

declare(strict_types=1);

return [
    'list' => [
        'label' => 'Lista',
        'color' => 'primary',
        'icon' => 'heroicon-o-list-bullet',
        'description' => 'Visualizzazione a lista tradizionale',
        'tooltip' => 'Mostra elementi in formato lista',
        'helper_text' => 'Layout tradizionale con righe e colonne',
    ],
    'grid' => [
        'label' => 'Griglia',
        'color' => 'success',
        'icon' => 'heroicon-o-squares-2x2',
        'description' => 'Visualizzazione a griglia con card',
        'tooltip' => 'Mostra elementi in formato griglia',
        'helper_text' => 'Layout a griglia con card responsive',
    ],
    'toggle' => [
        'label' => 'Cambia Layout',
        'tooltip' => 'Alterna tra visualizzazione lista e griglia',
        'helper_text' => 'Cambia il tipo di visualizzazione',
    ],
];
```

### 3. CSS Personalizzato (Opzionale)

```css
/* File: Modules/UI/resources/css/table-layout.css */
.table-layout-list {
    @apply bg-white rounded-lg shadow-sm;
}

.table-layout-grid {
    @apply bg-gray-50 rounded-lg p-4;
}

.table-layout-grid .filament-tables-table {
    @apply grid gap-4;
}

.table-layout-grid .filament-tables-row {
    @apply bg-white rounded-lg shadow-sm p-4;
}
```

### 4. Test Unitario

```php
<?php

declare(strict_types=1);

namespace Modules\UI\Tests\Unit\Enums;

use Modules\UI\Enums\TableLayoutEnum;
use PHPUnit\Framework\TestCase;

class TableLayoutEnumTest extends TestCase
{
    public function test_init_returns_list(): void
    {
        $this->assertEquals(TableLayoutEnum::LIST, TableLayoutEnum::init());
    }

    public function test_toggle_switches_layout(): void
    {
        $layout = TableLayoutEnum::LIST;
        $this->assertEquals(TableLayoutEnum::GRID, $layout->toggle());
        $this->assertEquals(TableLayoutEnum::LIST, $layout->toggle()->toggle());
    }

    public function test_get_label_returns_translated_string(): void
    {
        $listLabel = TableLayoutEnum::LIST->getLabel();
        $gridLabel = TableLayoutEnum::GRID->getLabel();

        $this->assertIsString($listLabel);
        $this->assertIsString($gridLabel);
        $this->assertNotEmpty($listLabel);
        $this->assertNotEmpty($gridLabel);
    }

    public function test_get_color_returns_valid_color(): void
    {
        $listColor = TableLayoutEnum::LIST->getColor();
        $gridColor = TableLayoutEnum::GRID->getColor();

        $this->assertIsString($listColor);
        $this->assertIsString($gridColor);
        $this->assertNotEmpty($listColor);
        $this->assertNotEmpty($gridColor);
    }

    public function test_get_icon_returns_valid_icon(): void
    {
        $listIcon = TableLayoutEnum::LIST->getIcon();
        $gridIcon = TableLayoutEnum::GRID->getIcon();

        $this->assertIsString($listIcon);
        $this->assertIsString($gridIcon);
        $this->assertNotEmpty($listIcon);
        $this->assertNotEmpty($gridIcon);
    }

    public function test_get_table_content_grid_returns_null_for_list(): void
    {
        $this->assertNull(TableLayoutEnum::LIST->getTableContentGrid());
    }

    public function test_get_table_content_grid_returns_array_for_grid(): void
    {
        $grid = TableLayoutEnum::GRID->getTableContentGrid();

        $this->assertIsArray($grid);
        $this->assertArrayHasKey('sm', $grid);
        $this->assertArrayHasKey('md', $grid);
        $this->assertArrayHasKey('lg', $grid);
        $this->assertArrayHasKey('xl', $grid);
        $this->assertArrayHasKey('2xl', $grid);
    }

    public function test_get_table_columns_returns_correct_columns(): void
    {
        $listColumns = ['name', 'email'];
        $gridColumns = ['stack'];

        $result = TableLayoutEnum::LIST->getTableColumns($listColumns, $gridColumns);
        $this->assertEquals($listColumns, $result);

        $result = TableLayoutEnum::GRID->getTableColumns($listColumns, $gridColumns);
        $this->assertEquals($gridColumns, $result);
    }

    public function test_is_grid_layout_returns_correct_boolean(): void
    {
        $this->assertTrue(TableLayoutEnum::GRID->isGridLayout());
        $this->assertFalse(TableLayoutEnum::LIST->isGridLayout());
    }

    public function test_is_list_layout_returns_correct_boolean(): void
    {
        $this->assertTrue(TableLayoutEnum::LIST->isListLayout());
        $this->assertFalse(TableLayoutEnum::GRID->isListLayout());
    }

    public function test_get_options_returns_all_options(): void
    {
        $options = TableLayoutEnum::getOptions();

        $this->assertIsArray($options);
        $this->assertArrayHasKey('list', $options);
        $this->assertArrayHasKey('grid', $options);
        $this->assertCount(2, $options);
    }

    public function test_get_container_classes_returns_valid_classes(): void
    {
        $listClasses = TableLayoutEnum::LIST->getContainerClasses();
        $gridClasses = TableLayoutEnum::GRID->getContainerClasses();

        $this->assertEquals('table-layout-list', $listClasses);
        $this->assertEquals('table-layout-grid', $gridClasses);
    }
}
```

## Vantaggi dell'Implementazione

### 1. Type Safety
- Enum garantisce valori validi
- Type hints espliciti
- Previene errori runtime

### 2. Responsive Design
- Grid configurabile per breakpoints
- CSS nativo senza JS aggiuntivo
- Performance ottimizzata

### 3. UX Consistency
- Icone e colori coerenti
- Traduzioni centralizzate
- Comportamento prevedibile

### 4. Maintainability
- Codice DRY e riutilizzabile
- Separazione responsabilità
- Testabilità migliorata

## Regole Critiche Implementate

### ❌ MAI usare ->label()
```php
// ERRORE - Non fare mai questo
TextColumn::make('name')->label('Nome')

// ✅ CORRETTO - Usa il sistema di traduzioni automatico
TextColumn::make('name')
```

### ✅ Sistema Traduzioni Automatico
- Il LangServiceProvider gestisce automaticamente le traduzioni
- Le chiavi vengono generate automaticamente dal nome del campo
- Struttura: `modulo::risorsa.fields.campo.label`

### ✅ Enum Translation Pattern
- **SEMPRE** usare `transClass()` negli enum per le traduzioni
- **MAI** usare `__()` o `trans()` direttamente negli enum
- **SEMPRE** struttura espansa nei file di traduzione
- **SEMPRE** `use TransTrait;` negli enum

## Collegamenti

- [Analisi TableLayoutEnum](integrations-01.md)
- [Usage Guide](domain-12.md)
- [Translation Standards](../../../docs/translation_standards.md)
- [Filament Best Practices](../../../docs/filament_best_practices.md)
- [Enum Translation Pattern](../../../docs/enum-translation-pattern.md)

*Ultimo aggiornamento: 2025-01-27*
# Esempio Implementazione TableLayoutEnum

## Data: 2025-01-27

## Scenario
Implementazione di una lista utenti con toggle tra layout lista e griglia utilizzando il `TableLayoutEnum`.

## Implementazione Completa

### 1. ListRecords Class

```php
<?php

declare(strict_types=1);

namespace Modules\User\Filament\Resources\UserResource\Pages;

use Filament\Actions\Action;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Filament\Support\Enums\FontWeight;
use Modules\UI\Enums\TableLayoutEnum;
use Modules\Xot\Filament\Resources\XotBaseListRecords;

class ListUsers extends XotBaseListRecords
{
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
            ->paginated([10, 25, 50])
            ->defaultSort('created_at', 'desc')
            ->searchable()
            ->filterable();
    }

    /**
     * Restituisce le colonne appropriate per il layout corrente
     */
    protected function getColumnsForLayout(): array
    {
        $listColumns = [
            TextColumn::make('name')
                ->searchable()
                ->sortable(),
            TextColumn::make('email')
                ->searchable()
                ->sortable(),
            TextColumn::make('created_at')
                ->dateTime()
                ->sortable(),
            TextColumn::make('status')
                ->badge()
                ->color(fn (string $state): string => match ($state) {
                    'active' => 'success',
                    'inactive' => 'danger',
                    default => 'gray',
                }),
        ];

        $gridColumns = [
            Stack::make([
                TextColumn::make('name')
                    ->weight(FontWeight::Bold)
                    ->searchable(),
                TextColumn::make('email')
                    ->searchable(),
                TextColumn::make('created_at')
                    ->dateTime(),
            ]),
            TextColumn::make('status')
                ->badge()
                ->color(fn (string $state): string => match ($state) {
                    'active' => 'success',
                    'inactive' => 'danger',
                    default => 'gray',
                }),
        ];

        return $this->layout->getTableColumns($listColumns, $gridColumns);
    }

    /**
     * Azioni header con toggle layout
     */
    protected function getHeaderActions(): array
    {
        return [
            Action::make('toggleLayout')
                ->icon($this->layout->getIcon())
                ->color($this->layout->getColor())
                ->action(function () {
                    $this->layout = $this->layout->toggle();
                }),
            // Altre azioni...
        ];
    }

    /**
     * Azioni bulk per il layout corrente
     */
    protected function getBulkActions(): array
    {
        return [
            Tables\Actions\BulkAction::make('activate')
                ->icon('heroicon-o-check-circle')
                ->action(function ($records) {
                    // Logica attivazione
                })
                ->visible(fn () => $this->layout->isListLayout()),
            Tables\Actions\BulkAction::make('deactivate')
                ->icon('heroicon-o-x-circle')
                ->action(function ($records) {
                    // Logica disattivazione
                })
                ->visible(fn () => $this->layout->isListLayout()),
        ];
    }
}
```

### 2. Traduzioni Richieste

#### File: `Modules/User/lang/it/fields.php`
```php
<?php

declare(strict_types=1);

return [
    'name' => [
        'label' => 'Nome',
        'placeholder' => 'Inserisci nome',
        'tooltip' => 'Nome completo dell\'utente',
        'helper_text' => 'Nome e cognome dell\'utente',
    ],
    'email' => [
        'label' => 'Email',
        'placeholder' => 'Inserisci email',
        'tooltip' => 'Indirizzo email dell\'utente',
        'helper_text' => 'Email valida per le comunicazioni',
    ],
    'created_at' => [
        'label' => 'Data Creazione',
        'placeholder' => '',
        'tooltip' => 'Data di registrazione dell\'utente',
        'helper_text' => 'Data di creazione dell\'account',
    ],
    'status' => [
        'label' => 'Stato',
        'placeholder' => '',
        'tooltip' => 'Stato attuale dell\'utente',
        'helper_text' => 'Stato attivo o inattivo',
    ],
];
```

#### File: `Modules/User/lang/it/actions.php`
```php
<?php

declare(strict_types=1);

return [
    'activate' => [
        'label' => 'Attiva',
        'tooltip' => 'Attiva gli utenti selezionati',
        'helper_text' => 'Rendi attivi gli utenti selezionati',
    ],
    'deactivate' => [
        'label' => 'Disattiva',
        'tooltip' => 'Disattiva gli utenti selezionati',
        'helper_text' => 'Rendi inattivi gli utenti selezionati',
    ],
];
```

#### File: `Modules/UI/lang/it/table-layout.php` (aggiornato)
```php
<?php

declare(strict_types=1);

return [
    'list' => [
        'label' => 'Lista',
        'color' => 'primary',
        'icon' => 'heroicon-o-list-bullet',
        'description' => 'Visualizzazione a lista tradizionale',
        'tooltip' => 'Mostra elementi in formato lista',
        'helper_text' => 'Layout tradizionale con righe e colonne',
    ],
    'grid' => [
        'label' => 'Griglia',
        'color' => 'success',
        'icon' => 'heroicon-o-squares-2x2',
        'description' => 'Visualizzazione a griglia con card',
        'tooltip' => 'Mostra elementi in formato griglia',
        'helper_text' => 'Layout a griglia con card responsive',
    ],
    'toggle' => [
        'label' => 'Cambia Layout',
        'tooltip' => 'Alterna tra visualizzazione lista e griglia',
        'helper_text' => 'Cambia il tipo di visualizzazione',
    ],
];
```

### 3. CSS Personalizzato (Opzionale)

```css
/* File: Modules/UI/resources/css/table-layout.css */
.table-layout-list {
    @apply bg-white rounded-lg shadow-sm;
}

.table-layout-grid {
    @apply bg-gray-50 rounded-lg p-4;
}

.table-layout-grid .filament-tables-table {
    @apply grid gap-4;
}

.table-layout-grid .filament-tables-row {
    @apply bg-white rounded-lg shadow-sm p-4;
}
```

### 4. Test Unitario

```php
<?php

declare(strict_types=1);

namespace Modules\UI\Tests\Unit\Enums;

use Modules\UI\Enums\TableLayoutEnum;
use PHPUnit\Framework\TestCase;

class TableLayoutEnumTest extends TestCase
{
    public function test_init_returns_list(): void
    {
        $this->assertEquals(TableLayoutEnum::LIST, TableLayoutEnum::init());
    }

    public function test_toggle_switches_layout(): void
    {
        $layout = TableLayoutEnum::LIST;
        $this->assertEquals(TableLayoutEnum::GRID, $layout->toggle());
        $this->assertEquals(TableLayoutEnum::LIST, $layout->toggle()->toggle());
    }

    public function test_get_label_returns_translated_string(): void
    {
        $listLabel = TableLayoutEnum::LIST->getLabel();
        $gridLabel = TableLayoutEnum::GRID->getLabel();

        $this->assertIsString($listLabel);
        $this->assertIsString($gridLabel);
        $this->assertNotEmpty($listLabel);
        $this->assertNotEmpty($gridLabel);
    }

    public function test_get_color_returns_valid_color(): void
    {
        $listColor = TableLayoutEnum::LIST->getColor();
        $gridColor = TableLayoutEnum::GRID->getColor();

        $this->assertIsString($listColor);
        $this->assertIsString($gridColor);
        $this->assertNotEmpty($listColor);
        $this->assertNotEmpty($gridColor);
    }

    public function test_get_icon_returns_valid_icon(): void
    {
        $listIcon = TableLayoutEnum::LIST->getIcon();
        $gridIcon = TableLayoutEnum::GRID->getIcon();

        $this->assertIsString($listIcon);
        $this->assertIsString($gridIcon);
        $this->assertNotEmpty($listIcon);
        $this->assertNotEmpty($gridIcon);
    }

    public function test_get_table_content_grid_returns_null_for_list(): void
    {
        $this->assertNull(TableLayoutEnum::LIST->getTableContentGrid());
    }

    public function test_get_table_content_grid_returns_array_for_grid(): void
    {
        $grid = TableLayoutEnum::GRID->getTableContentGrid();

        $this->assertIsArray($grid);
        $this->assertArrayHasKey('sm', $grid);
        $this->assertArrayHasKey('md', $grid);
        $this->assertArrayHasKey('lg', $grid);
        $this->assertArrayHasKey('xl', $grid);
        $this->assertArrayHasKey('2xl', $grid);
    }

    public function test_get_table_columns_returns_correct_columns(): void
    {
        $listColumns = ['name', 'email'];
        $gridColumns = ['stack'];

        $result = TableLayoutEnum::LIST->getTableColumns($listColumns, $gridColumns);
        $this->assertEquals($listColumns, $result);

        $result = TableLayoutEnum::GRID->getTableColumns($listColumns, $gridColumns);
        $this->assertEquals($gridColumns, $result);
    }

    public function test_is_grid_layout_returns_correct_boolean(): void
    {
        $this->assertTrue(TableLayoutEnum::GRID->isGridLayout());
        $this->assertFalse(TableLayoutEnum::LIST->isGridLayout());
    }

    public function test_is_list_layout_returns_correct_boolean(): void
    {
        $this->assertTrue(TableLayoutEnum::LIST->isListLayout());
        $this->assertFalse(TableLayoutEnum::GRID->isListLayout());
    }

    public function test_get_options_returns_all_options(): void
    {
        $options = TableLayoutEnum::getOptions();

        $this->assertIsArray($options);
        $this->assertArrayHasKey('list', $options);
        $this->assertArrayHasKey('grid', $options);
        $this->assertCount(2, $options);
    }

    public function test_get_container_classes_returns_valid_classes(): void
    {
        $listClasses = TableLayoutEnum::LIST->getContainerClasses();
        $gridClasses = TableLayoutEnum::GRID->getContainerClasses();

        $this->assertEquals('table-layout-list', $listClasses);
        $this->assertEquals('table-layout-grid', $gridClasses);
    }
}
```

## Vantaggi dell'Implementazione

### 1. Type Safety
- Enum garantisce valori validi
- Type hints espliciti
- Previene errori runtime

### 2. Responsive Design
- Grid configurabile per breakpoints
- CSS nativo senza JS aggiuntivo
- Performance ottimizzata

### 3. UX Consistency
- Icone e colori coerenti
- Traduzioni centralizzate
- Comportamento prevedibile

### 4. Maintainability
- Codice DRY e riutilizzabile
- Separazione responsabilità
- Testabilità migliorata

## Regole Critiche Implementate

### ❌ MAI usare ->label()
```php
// ERRORE - Non fare mai questo
TextColumn::make('name')->label('Nome')

// ✅ CORRETTO - Usa il sistema di traduzioni automatico
TextColumn::make('name')
```

### ✅ Sistema Traduzioni Automatico
- Il LangServiceProvider gestisce automaticamente le traduzioni
- Le chiavi vengono generate automaticamente dal nome del campo
- Struttura: `modulo::risorsa.fields.campo.label`

### ✅ Enum Translation Pattern
- **SEMPRE** usare `transClass()` negli enum per le traduzioni
- **MAI** usare `__()` o `trans()` direttamente negli enum
- **SEMPRE** struttura espansa nei file di traduzione
- **SEMPRE** `use TransTrait;` negli enum

## Collegamenti

- [Analisi TableLayoutEnum](integrations-01.md)
- [Usage Guide](domain-12.md)
- [Translation Standards](../../../docs/translation_standards.md)
- [Filament Best Practices](../../../docs/filament_best_practices.md)
- [Enum Translation Pattern](../../../docs/enum-translation-pattern.md)

*Ultimo aggiornamento: 2025-01-27*


---

## Fonte: `docs/table-layout-enum-usage.md`

# TableLayoutEnum Usage Guide

## Nuovo Approccio (Corretto)

Dopo la correzione del problema di visibilità, il metodo `getTableColumns()` ora richiede parametri espliciti invece di usare debug_backtrace.

### Esempio di uso nelle classi ListRecords:

```php
use Modules\UI\Enums\TableLayoutEnum;
## Overview

The `TableLayoutEnum` provides standardized layout options for Filament tables and data grids, allowing users to toggle between list and grid views with appropriate styling and column configurations.

## Features

- **Type Safety**: Complete PHPDoc documentation and explicit parameter types
- **Translation Support**: Multilingual labels via TransTrait and transClass()
- **Responsive Design**: Enhanced grid configuration with multiple breakpoints
- **Clean API**: No more debug_backtrace, explicit parameter passing
- **Framework Compliance**: Uses TransTrait for all translation methods
- **Extensible**: Additional utility methods for layout management

## CRITICAL RULE: TransTrait Usage

**ALWAYS use TransTrait and transClass() for enum translations, NEVER implement match() manually**

### Correct Implementation

```php
use Modules\Xot\Filament\Traits\TransTrait;

enum TableLayoutEnum: string implements HasColor, HasIcon, HasLabel
{
    use TransTrait;

    case LIST = 'list';
    case GRID = 'grid';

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
}
```

### Why TransTrait is Required

1. **DRY Principle**: Eliminates code duplication
2. **Framework Consistency**: Uniform approach across all enums
3. **Automatic Fallbacks**: Built-in translation fallback mechanisms
4. **Performance**: Optimized translation caching
5. **Maintainability**: Centralized translation logic

## New Approach (Implemented)

After resolving Git conflicts and removing the deprecated debug_backtrace approach, the `getTableColumns()` method now requires explicit parameters for better type safety and testability.

### Example Usage in ListRecords Classes

```php
use Modules\UI\Enums\TableLayoutEnum;
use Filament\Tables\Table;
use Filament\Tables\Actions\Action;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Support\Enums\FontWeight;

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
            Tables\Columns\TextColumn::make('name')
                ->searchable()
                ->sortable(),
            Tables\Columns\TextColumn::make('email')
                ->searchable(),
            Tables\Columns\TextColumn::make('created_at')
                ->dateTime()
                ->sortable(),
        ];

        $gridColumns = [
            Stack::make([
                Tables\Columns\TextColumn::make('name')
                    ->weight(FontWeight::Bold)
                    ->size('lg'),
                Tables\Columns\TextColumn::make('email')
                    ->color('gray'),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->size('sm'),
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

### Vantaggi del nuovo approccio:

1. **Type Safety**: Non usa più reflection o debug_backtrace
2. **Chiarezza**: Esplicito su quali colonne usare per ogni layout
3. **Testabilità**: Più facile da testare senza dipendenze nascoste
4. **Performance**: Nessun overhead di debug_backtrace

### Breaking Change:

Il metodo `getTableColumns()` ora richiede due parametri:
- `$listColumns`: Array delle colonne per layout lista
- `$gridColumns`: Array delle colonne per layout griglia
### Advantages of the New Approach

1. **Type Safety**: No longer uses reflection or debug_backtrace
2. **Clarity**: Explicit about which columns to use for each layout
3. **Testability**: Easier to test without hidden dependencies
4. **Performance**: No debug_backtrace overhead
5. **Documentation**: Complete PHPDoc and translations
6. **Maintainability**: Clean, well-structured code

### Breaking Change

The `getTableColumns()` method now requires two parameters:

- `$listColumns`: Array of columns for list layout
- `$gridColumns`: Array of columns for grid layout

### New Features Added

1. **Complete PHPDoc**: All methods now have comprehensive documentation
2. **Translation Support**: Labels are now translatable via `ui::table-layout.*`
3. **Additional Methods**: `isListLayout()`, `getOptions()`, `getContainerClasses()`
4. **Improved Grid Configuration**: Enhanced responsive breakpoints
5. **Better Color Scheme**: Distinct colors for list (primary) and grid (secondary)

## Translation Files

The enum now supports multilingual labels through translation files:

- `Modules/UI/lang/it/table-layout.php` (Italian)
- `Modules/UI/lang/en/table-layout.php` (English)
- `Modules/UI/lang/de/table-layout.php` (German)

### Translation Structure

```php
return [
    'list' => [
        'label' => 'List',
        'description' => 'Traditional table row display',
        'tooltip' => 'Show data in table rows',
    ],
    'grid' => [
        'label' => 'Grid',
        'description' => 'Responsive grid card display',
        'tooltip' => 'Show data in grid format with cards',
    ],
    'toggle' => [
        'label' => 'Toggle Layout',
        'tooltip' => 'Switch between list and grid view',
    ],
];
```

## API Reference

### Methods

- `init()`: Returns the default layout (LIST)
- `getLabel()`: Returns translated label for the layout
- `getColor()`: Returns color identifier (primary/secondary)
- `getIcon()`: Returns Heroicon identifier
- `toggle()`: Switches between LIST and GRID
- `isGridLayout()`: Checks if current layout is GRID
- `isListLayout()`: Checks if current layout is LIST
- `getTableContentGrid()`: Returns responsive grid configuration
- `getTableColumns()`: Returns appropriate columns for layout
- `getOptions()`: Returns all layout options as array
- `getContainerClasses()`: Returns CSS classes for styling

### Grid Configuration

The responsive grid configuration includes:

```php
[
    'sm' => 1,   // 1 column on small screens
    'md' => 2,   // 2 columns on medium screens
    'lg' => 3,   // 3 columns on large screens
    'xl' => 4,   // 4 columns on extra large screens
    '2xl' => 5,  // 5 columns on 2xl screens
]
```

## Migration Guide

### From Old Approach

```php
// OLD (deprecated)
$columns = $this->layout->getTableColumns();

// NEW (required)
$columns = $this->layout->getTableColumns($listColumns, $gridColumns);
```

### Update Your ListRecords Classes

1. Define separate column arrays for list and grid layouts
2. Pass both arrays to `getTableColumns()`
3. Use `getContainerClasses()` for styling
4. Implement proper toggle actions with new methods

## Related Documentation

- [UI Module Architecture](architecture-01.md)
- [Filament Components Guide](domain-05.md)
- [Translation Standards](domain-12.md)
- [Table Components](domain-12.md)
- [HasXotTable Trait](../../Xot/docs/has-xot-table.md)
- [Root Documentation: UI Components](../../../docs/components/ui-components.md)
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

## Fonte: `docs/tasks/001-design-system-components.md`

# Task 001: Implement Design System and Reusable Components

## Description
Create comprehensive design system with reusable UI components, design tokens, theme support, and accessibility features.

## Context
The UI module needs a robust design system with consistent components, theming capabilities, and accessibility support for building cohesive user interfaces.

## Requirements

### Functional Requirements
- Component library (buttons, forms, cards, modals, etc.)
- Design tokens (colors, typography, spacing, shadows)
- Theme system (light/dark, custom themes)
- Responsive components
- Accessibility (WCAG 2.1 AA)
- Icon system
- Animation utilities
- Form validation components
- Data display components
- Navigation components

### Technical Requirements
- Use PHP 8.3 strict typing
- PHPStan Level 10 compliance
- Tailwind CSS
- Livewire components
- Alpine.js for interactivity
- DatabaseTransactions for tests

## Implementation Steps

### 1. Design Tokens
- [ ] Create color tokens
  - Primary colors
  - Secondary colors
  - Semantic colors (success, warning, error, info)
  - Neutral colors (grays)
  - Color palettes

- [ ] Create typography tokens
  - Font families
  - Font sizes
  - Font weights
  - Line heights
  - Letter spacing

- [ ] Create spacing tokens
  - Scale (4px base)
  - Spacing values
  - Layout spacing

- [ ] Create shadow tokens
  - Elevation levels
  - Shadow definitions

- [ ] Create radius tokens
  - Border radius values

### 2. Component Library

#### Buttons
- [ ] Create `UiButton` component (Livewire)
  - Variants: primary, secondary, ghost, link
  - Sizes: sm, md, lg
  - States: default, hover, active, disabled
  - Icons support
  - Loading state

#### Forms
- [ ] Create `UiInput` component
- [ ] Create `UiTextarea` component
- [ ] Create `UiSelect` component
- [ ] Create `UiCheckbox` component
- [ ] Create `UiRadio` component
- [ ] Create `UiSwitch` component
- [ ] Create `UiDatePicker` component
- [ ] Create `UiFileUpload` component
- [ ] Create `UiForm` component (wrapper with validation)

#### Cards
- [ ] Create `UiCard` component
  - Header, body, footer
  - Image support
  - Actions slot

#### Modals
- [ ] Create `UiModal` component
  - Open/close states
  - Backdrop
  - Size variants
  - Animation

#### Alerts
- [ ] Create `UiAlert` component
  - Types: success, warning, error, info
  - Dismissible
  - Icons

#### Badges
- [ ] Create `UiBadge` component
  - Variants
  - Sizes

#### Tables
- [ ] Create `UiTable` component
  - Sortable columns
  - Pagination
  - Row selection
  - Actions

#### Lists
- [ ] Create `UiList` component
  - Ordered/unordered
  - Nested lists
  - Custom markers

#### Dropdowns
- [ ] Create `UiDropdown` component
  - Trigger types
  - Menu items
  - Keyboard navigation

#### Tabs
- [ ] Create `UiTabs` component
  - Tab navigation
  - Tab content
  - Dynamic tabs

#### Progress
- [ ] Create `UiProgressBar` component
- [ ] Create `UiSpinner` component

#### Tooltips
- [ ] Create `UiTooltip` component
  - Position variants
  - Trigger types

#### Avatars
- [ ] Create `UiAvatar` component
  - Image/initials
  - Sizes
  - Status indicator

### 3. Icon System
- [ ] Create `UiIcon` component
  - Heroicons support
  - Custom icons
  - Sizes
  - Colors

### 4. Theme System
- [ ] Create theme configuration
  - Light theme
  - Dark theme
  - Custom theme support

- [ ] Create `UiThemeProvider` component
  - Theme switching
  - Theme persistence

### 5. Animation Utilities
- [ ] Create animation utilities
  - Fade
  - Slide
  - Scale
  - Rotate
  - Bounce

### 6. Layout Components
- [ ] Create `UiContainer` component
- [ ] Create `UiGrid` component
- [ ] Create `UiFlex` component
- [ ] Create `UiStack` component

### 7. Navigation Components
- [ ] Create `UiNavbar` component
- [ ] Create `UiSidebar` component
- [ ] Create `UiBreadcrumb` component
- [ ] Create `UiPagination` component

### 8. Data Display Components
- [ ] Create `UiEmptyState` component
- [ ] Create `UiSkeleton` component
- [ ] Create `UiStatCard` component

### 9. Component Service
- [ ] Create `UiComponentService`
  - `registerComponent(string $name, string $class): void`
  - `getComponent(string $name): string`
  - `listComponents(): array`

### 10. Filament Integration
- [ ] Create `UiComponentPreviewResource`
  - Component showcase
  - Interactive examples
  - Code snippets

- [ ] Create `UiThemeResource`
  - Theme management
  - Token customization
  - Theme preview

### 11. Accessibility
- [ ] Implement ARIA labels
- [ ] Keyboard navigation
- [ ] Focus management
- [ ] Screen reader support
- [ ] Color contrast compliance

### 12. Documentation
- [ ] Create component documentation
  - Props
  - Slots
  - Examples
  - Best practices

- [ ] Create design tokens reference
- [ ] Create theme customization guide
- [ ] Add accessibility guidelines

### 13. Tests
- [ ] Create component tests
- [ ] Create accessibility tests
- [ ] Create theme tests

## Acceptance Criteria
- [ ] All components render correctly
- [ ] Components are reusable
- [ ] Theme switching works
- [ ] Accessibility standards met
- [ ] Components are responsive
- [ ] Documentation is complete
- [ ] All tests pass with 85%+ coverage
- [ ] PHPStan Level 10 compliant

## Dependencies
- Xot module (base classes)
- Tailwind CSS
- Alpine.js
- Livewire
- Filament 5.x

## Estimated Time
- Design tokens: 6 hours
- Component library: 40 hours (20 components × 2h)
- Icon system: 3 hours
- Theme system: 4 hours
- Animation utilities: 3 hours
- Layout components: 4 hours
- Navigation components: 4 hours
- Data display components: 3 hours
- Component service: 2 hours
- Filament integration: 4 hours
- Accessibility: 6 hours
- Documentation: 8 hours
- Tests: 8 hours

**Total: 95 hours (~12 days)**

## Priority
**High** - Core UI foundation

## Related Tasks
- Task 002: Advanced UI Features

## Notes
- Follow WCAG 2.1 AA guidelines
- Use semantic HTML
- Implement proper focus states
- Support keyboard navigation
- Test with screen readers
- Maintain consistent design language
- Document component usage patterns
- Provide accessible color palettes

---

**Created**: 2026-01-31
**Status**: Pending
**Assignee**: TBD

---

## Fonte: `docs/tasks/cleanup-redundant-files.md`

# Task: Cleanup Redundant Files (UI Module)

## 📋 Obiettivo
Ripulire il modulo UI da file di backup, duplicati e file temporanei che creano rumore e potenziali conflitti.

## 🚨 Problemi Identificati
- File con estensione `.bak`, `.old`, `.disabled`, `.to_geo`.
- File che differiscono solo per il case (es. `TimeclockWidget.php` vs `TimeClockWidget.php`).
- Documentazione duplicata o obsoleta in `docs/archive/`.

## ✅ Checklist
- [ ] Identificare tutti i file `.bak`, `.old`, `.disabled`, `.to_geo` nel modulo UI.
- [ ] Verificare se il contenuto di questi file è già presente nelle versioni attive.
- [ ] Rimuovere i file ridondanti.
- [ ] Identificare conflitti di naming case-sensitive tramite script.
- [ ] Risolvere i conflitti mantenendo le versioni conformi a PascalCase.
- [ ] Verificare che il sistema continui a funzionare dopo la pulizia.

## 🔗 Riferimenti
- [Roadmap UI](domain-11.md)
- [Filosofia UI](domain-07.md)


---

## Fonte: `docs/tasks/filament-v5-alignment.md`

# Task: Filament v5 Alignment (UI Module)

## 📋 Obiettivo
Verificare e aggiornare tutti i componenti custom del modulo UI per garantire la piena compatibilità e sfruttare le nuove funzionalità di Filament v5.

## 🚨 Azioni Richieste
- Verificare i cambiamenti nelle classi base di Filament (Forms, Tables, Widgets).
- Aggiornare i componenti che usano metodi deprecati o rimossi in v5.
- Sfruttare le nuove API di v5 (es. nuove modalità di rendering, miglioramenti nelle azioni).
- Verificare il sistema di temi e asset con il nuovo sistema di build di v5.

## ✅ Checklist
- [ ] Audit dei 56 componenti Filament vs v5 docs.
    - [ ] Columns
    - [ ] Form Components
    - [ ] Widgets
    - [ ] Actions
- [ ] Aggiornamento di `TableLayoutEnum` per integrazione ottimale con v5.
- [ ] Verifica compatibilità con il nuovo sistema di notifiche e modal di v5.
- [ ] Test di regressione su tutti i moduli che consumano UI.

## 🔗 Riferimenti
- [Roadmap UI](domain-11.md)
- [Upgrade Guide Filament v5](https://filamentphp.com/docs/3.x/upgrade-guide) <!-- Sostituire con link v5 quando disponibile -->


---

## Fonte: `docs/tasks/refactor-complex-components.md`

# Task: Refactoring Componenti Complessi - UI

**Modulo**: UI  
**Fase**: 2 - Filament v5 & Refactoring  
**Priorità**: Media

## Obiettivo

Refactoring di componenti che superano 100/200 righe (es. OpeningHoursField): scomporre in sub-componenti rispettando KISS.

## Sottotask

- [ ] Refactoring OpeningHoursField in sub-componenti
- [ ] Identificare altri componenti da scomporre
- [ ] Mantenere API pubblica invariata dove possibile
- [ ] Test regressione
- [ ] Documentazione

## Dipendenze

Nessuna.

## Collegamenti

- [Roadmap UI](domain-11.md)
- [Indice task UI](domain-12.md)


---

## Fonte: `docs/tasks/tasks-index.md`

# Indice task - Modulo UI

Lista dei task del modulo con link ai file .md separati. Ogni task è un file nella cartella `tasks/`. Dettagli dalla [roadmap](domain-11.md).

## Fase 1: Qualità e Pulizia

| Task | File | Priorità |
|------|------|----------|
| Pulizia files backup e duplicati | [cleanup-redundant-files.md](domain-12.md) | Alta |

## Fase 2: Filament v5 & Refactoring

| Task | File | Priorità |
|------|------|----------|
| Allineamento Filament v5 | [filament-v5-alignment.md](domain-12.md) | Alta |
| Refactoring componenti complessi | [refactor-complex-components.md](domain-12.md) | Media |

## Fase 3: Testing & Docs

| Task | File | Priorità |
|------|------|----------|
| Completamento PHPDoc e type safety | [complete-phpdoc-coverage.md](complete-phpdoc-coverage.md) | Media |
| Incremento test coverage (Pest) | [increase-test-coverage.md](testing-quality-02.md) | Alta |

## Collegamenti

- [Roadmap UI](domain-11.md)
- [Scopo moduli progetto](../../../../docs/moduli-scopo.md)


---

## Fonte: `docs/tasks/ui-cleanup-docs.md`

# Task: UI Docs Cleanup

## 📋 Obiettivo
Riorganizzare la mastodontica cartella docs del modulo UI (280+ file) per renderla utile agli sviluppatori.

## 🚨 Problemi Identificati
- File duplicati con nomi simili (`algolia-docsearch-1.md` vs `algolia-docsearch.md`).
- Guide obsolete per Filament v3 mescolate con v4/v5.
- File di log della ridenominazione e archivi non strutturati.

## ✅ Checklist
- [ ] Rimozione sistematica dei file duplicati (mantenendo la versione più recente).
- [ ] Separazione chiara tra documentazione `Blade` e `Filament`.
- [ ] Consolidamento delle guide sull'architettura dei componenti.
- [ ] Eliminazione di file frammentari come `altro.md` (11 byte) o `chunk.txt`.

## 🔗 Riferimenti
- [Index Documentazione](domain-01.md)


---

## Fonte: `docs/tasks/ui-filament-v5.md`

# Task: UI Filament v5 \u0026 Tailwind v4 Alignment

## 📋 Obiettivo
Aggiornare il pacchetto UI per sfruttare appieno le potenzialità di Filament v5 e la nuova engine di Tailwind CSS v4.

## ✅ Checklist
- [ ] Verifica compatibilità di tutti i componenti custom `XotBaseColumn` con Filament v5.
- [ ] Migrazione dei file CSS globali alla sintassi Tailwind v4.
- [ ] Refactoring dei componenti che usano `@apply` obsoleti.
- [ ] Implementazione dei nuovi **Theme Clusters** per la gestione separata dei temi Frontend e Admin.

## 🔗 Riferimenti
- [Roadmap UI](domain-11.md)


---

## Fonte: `docs/testing/pest-testing-guide.md`

# Pest Testing Guide - UI Module

## 🎯 Overview

Comprehensive guide for implementing and maintaining Pest tests in the UI module, focusing on theme management, component testing, and UI business logic following Laraxot conventions.

## ✅ Laraxot Testing Standards

### **Header Standard**
```php
<?php

declare(strict_types=1);

use Modules\UI\Models\Component;
use Modules\UI\Models\Theme;
use Modules\UI\Models\Asset;
use Modules\UI\Services\ComponentService;
use Modules\UI\Services\ThemeService;

uses(\Modules\UI\Tests\TestCase::class);
```

### **Critical Rules** 🔧
1. ✅ **Only** `declare(strict_types=1);` in header
2. ✅ **NEVER** declare namespace in test files
3. ✅ **ALWAYS** use module-specific TestCase
4. ✅ **Direct imports** of tested classes

## 🎯 UI Module Patterns

### **Custom Expectations**
```php
expect()->extend('toBeComponent', function () {
    return $this->toBeInstanceOf(\Modules\UI\Models\Component::class);
});

expect()->extend('toBeTheme', function () {
    return $this->toBeInstanceOf(\Modules\UI\Models\Theme::class);
});

expect()->extend('toBeAsset', function () {
    return $this->toBeInstanceOf(\Modules\UI\Models\Asset::class);
});
```

### **Helper Functions**
```php
function createTheme(array $attributes = []): \Modules\UI\Models\Theme
{
    return \Modules\UI\Models\Theme::factory()->create($attributes);
}

function createComponent(array $attributes = []): \Modules\UI\Models\Component
{
    return \Modules\UI\Models\Component::factory()->create($attributes);
}

function createAsset(array $attributes = []): \Modules\UI\Models\Asset
{
    return \Modules\UI\Models\Asset::factory()->create($attributes);
}
```

## 🏗️ Test Organization

### **Theme Management Tests**
```php
describe('UI Business Logic Integration', function () {
    beforeEach(function () {
        $this->theme = createTheme([
            'name' => 'Default Theme',
            'is_active' => true
        ]);

        $this->component = createComponent([
            'name' => 'test-component',
            'theme_id' => $this->theme->id,
            'is_active' => true
        ]);
    });

    describe('Theme Management Business Rules', function () {
        it('enforces theme activation rules', function () {
            $theme = createTheme([
                'name' => 'Test Theme',
                'is_active' => false
            ]);

            expect($theme->is_active)->toBeFalse();

            $theme->update(['is_active' => true]);
            expect($theme->is_active)->toBeTrue();

            $activeThemes = Theme::where('is_active', true)->get();
            expect($activeThemes)->toHaveCount(2);
        });
    });
});
```

### **Component Testing Patterns**
```php
describe('Component Management', function () {
    it('creates components with proper relationships', function () {
        $theme = createTheme(['name' => 'Test Theme']);

        $component = createComponent([
            'name' => 'header-component',
            'theme_id' => $theme->id,
            'type' => 'navigation',
            'is_active' => true
        ]);

        expect($component)->toBeComponent()
            ->and($component->theme_id)->toBe($theme->id)
            ->and($component->name)->toBe('header-component')
            ->and($component->is_active)->toBeTrue();
    });

    it('validates component configuration', function () {
        $component = createComponent([
            'name' => 'test-widget',
            'config' => ['color' => 'blue', 'size' => 'large']
        ]);

        expect($component->config)->toBeArray()
            ->and($component->config['color'])->toBe('blue')
            ->and($component->config['size'])->toBe('large');
    });
});
```

## 🎨 UI-Specific Testing Patterns

### **Dark Mode Toggle Testing**
```php
describe('Dark Mode Functionality', function () {
    it('toggles dark mode state correctly', function () {
        // Test dark mode toggle logic
        $initialState = false;
        $toggledState = !$initialState;

        expect($toggledState)->toBeTrue();

        // Test persistence
        $persistedState = $toggledState;
        expect($persistedState)->toBe($toggledState);
    });

    it('applies correct CSS classes for dark mode', function () {
        $darkModeClass = 'dark';
        $lightModeClass = 'light';

        expect($darkModeClass)->toBe('dark')
            ->and($lightModeClass)->toBe('light');
    });
});
```

### **Component Rendering Tests**
```php
describe('Component Rendering', function () {
    it('renders category tabs component correctly', function () {
        $categories = ['Technology', 'Design', 'Business'];

        expect($categories)->toBeArray()
            ->and($categories)->toHaveCount(3)
            ->and($categories[0])->toBe('Technology');
    });

    it('handles empty component states', function () {
        $emptyCategories = [];

        expect($emptyCategories)->toBeArray()
            ->and($emptyCategories)->toHaveCount(0);
    });
});
```

## 🛡️ Service Layer Testing

### **Theme Service Tests**
```php
describe('Theme Service Integration', function () {
    it('activates themes through service layer', function () {
        $themeService = app(ThemeService::class);
        $theme = createTheme(['is_active' => false]);

        $result = $themeService->activate($theme);

        expect($result)->toBeTrue()
            ->and($theme->fresh()->is_active)->toBeTrue();
    });

    it('deactivates previous theme when activating new one', function () {
        $activeTheme = createTheme(['is_active' => true]);
        $newTheme = createTheme(['is_active' => false]);

        $themeService = app(ThemeService::class);
        $themeService->activate($newTheme);

        expect($activeTheme->fresh()->is_active)->toBeFalse()
            ->and($newTheme->fresh()->is_active)->toBeTrue();
    });
});
```

### **Component Service Tests**
```php
describe('Component Service Integration', function () {
    it('registers components correctly', function () {
        $componentService = app(ComponentService::class);

        $componentData = [
            'name' => 'dynamic-widget',
            'type' => 'widget',
            'config' => ['position' => 'sidebar']
        ];

        $component = $componentService->register($componentData);

        expect($component)->toBeComponent()
            ->and($component->name)->toBe('dynamic-widget')
            ->and($component->type)->toBe('widget');
    });
});
```

## 🚀 Performance Testing

### **Asset Loading Tests**
```php
describe('Asset Management Performance', function () {
    it('loads assets efficiently', function () {
        $assets = collect();

        for ($i = 0; $i < 10; $i++) {
            $assets->push(createAsset([
                'name' => "asset-{$i}",
                'type' => 'css',
                'size' => rand(1000, 5000)
            ]));
        }

        expect($assets)->toHaveCount(10);

        $totalSize = $assets->sum('size');
        expect($totalSize)->toBeGreaterThan(0);
    });
});
```

## 📊 Test Coverage Areas

### **Core UI Components**
- ✅ Theme activation/deactivation
- ✅ Component registration and management
- ✅ Asset loading and optimization
- ✅ Dark mode functionality

### **Business Logic**
- ✅ Theme switching logic
- ✅ Component configuration validation
- ✅ Service layer integration
- ✅ State management

### **User Interface**
- ✅ Component rendering
- ✅ Interactive elements
- ✅ Responsive behavior
- ✅ Accessibility features

## 🎯 Modern Testing Syntax

### **Using `it()` instead of `test()`**
```php
// ✅ PREFERRED - More readable for UI tests
it('renders hero component with correct props', function () {
    $heroProps = [
        'title' => 'Welcome',
        'subtitle' => 'Get started today',
        'buttonText' => 'Learn More'
    ];

    expect($heroProps['title'])->toBe('Welcome')
        ->and($heroProps['subtitle'])->toBe('Get started today')
        ->and($heroProps['buttonText'])->toBe('Learn More');
});

// ✅ ALSO ACCEPTABLE - Traditional syntax
test('validates component configuration', function () {
    // Test implementation
});
```

## 🔧 Error Handling Patterns

### **Graceful Degradation Tests**
```php
describe('Error Handling', function () {
    it('handles missing theme gracefully', function () {
        $component = createComponent(['theme_id' => 999]);

        expect($component->theme)->toBeNull();

        // Should not throw exception
        $fallbackTheme = $component->theme ?? createTheme(['name' => 'Fallback']);
        expect($fallbackTheme)->toBeTheme();
    });

    it('validates component configuration with fallbacks', function () {
        $component = createComponent(['config' => null]);

        $config = $component->config ?? [];
        expect($config)->toBeArray();
    });
});
```

## 🎉 Current Performance Metrics

Based on existing UI module tests:
- **Multiple test files** covering different UI aspects
- **Business logic integration** tests
- **Component-specific** testing patterns
- **Service layer** validation

## 🔗 Related Documentation

### **Module Documentation**
- [UI Module README](domain-01.md)
- [Component Architecture](domain-05.md)
- [Theme System](../themes.md)

### **Testing Resources**
- [CMS Testing Best Practices](../../Cms/project_docs/tests/pestphp-best-practices.md)
- [Employee Testing Guide](../../Employee/project_docs/testing/pest-testing-guide.md)
- [CMS Testing Best Practices](../../Cms/docs/tests/pestphp-best-practices.md)
- [Employee Testing Guide](../../Employee/docs/testing/pest-testing-guide.md)
- [CMS Testing Best Practices](../../Cms/docs/tests/pestphp-best-practices.md)
- [Employee Testing Guide](../../Employee/docs/testing/pest-testing-guide.md)
- [CMS Testing Best Practices](../../Cms/docs/tests/pestphp-best-practices.md)
- [Employee Testing Guide](../../Employee/docs/testing/pest-testing-guide.md)

### **Implementation Files**
- [UIBusinessLogicTest.php](../../tests/Feature/UIBusinessLogicTest.php)
- [DarkModeToggleTest.php](../../tests/Feature/DarkModeToggleTest.php)
- [CategoryTabsComponentTest.php](../../tests/Feature/CategoryTabsComponentTest.php)

---
**Last Updated**: September 2025
**Status**: ✅ PRODUCTION READY
**Coverage**: UI Components + Business Logic + Service Integration


---

## Fonte: `docs/testing-rules.md`

# Testing Rules Summary

## Regole Fondamentali dei Test

### 1. **Pest Testing Mandatory**
- **MAI** usare PHPUnit class-based (`class Test extends TestCase`)
- **SEMPRE** usare Pest functional syntax (`test()`, `it()`)
- I test devono essere scritti in formato Pest, non PHPUnit

### 2. **NO RefreshDatabase - MAI**
- **MAI** usare `use RefreshDatabase` nei test
- **MAI** usare `RefreshDatabase` trait
- Utilizzare `.env.testing` con SQLite in-memory
- Usare `DatabaseTransactions` se necessario (raro)

### 3. **Configurazione Testing**
- Tutti i test devono leggere `.env.testing`
- PHPStan usa configurazione da `phpstan.neon` (non passare livello come parametro)
- Script di conversione vanno in `bashscripts/`, non nella root di Laravel

### 4. **XotBase/LangBase Extension**
- **MAI** estendere classi Filament direttamente
- **SEMPRE** estendere `XotBase*` o `LangBase*` a seconda del modulo
- Controllare se il modulo è multilingue prima di scegliere

### 5. **property_exists() Prohibition**
- **MAI** usare `property_exists()` con modelli Eloquent
- Usare `isset()` per proprietà magiche

## Struttura dei Test

### File di Configurazione
- `.env.testing` - configurazione ottimizzata per test veloci
- `phpunit.xml` - configurazione principale
- `phpstan.neon` - configurazione PHPStan (livello già impostato)

### Directory dei Test
```
laravel/tests/              # Test principali
laravel/Modules/*/tests/    # Test dei moduli
laravel/Themes/*/tests/     # Test dei temi
```

### File Pest
Ogni modulo può avere il proprio `Pest.php` con:
- Estensioni personalizzate
- Helper functions
- Custom expectations

## Comandi Importanti

### PHPStan
```bash
# ❌ ERRATO - Non passare il livello
./vendor/bin/phpstan analyse --level=8 Modules

# ✅ CORRETTO - Usa configurazione da phpstan.neon
./vendor/bin/phpstan analyse Modules --memory-limit=-1
```

### Testing
```bash
# Run all tests
composer test

# Run Pest tests
./vendor/bin/pest

# Test specific module
cd Modules/ModuleName && ./vendor/bin/pest
```

### Conversione PHPUnit → Pest
```bash
# Script di conversione (in bashscripts/)
php bashscripts/test_conversion/convert_phpunit_to_pest.php
```

## Errori Comuni da Evitare

### ❌ Errori Gravi
1. Usare `RefreshDatabase` in qualsiasi test
2. Scrivere test PHPUnit class-based invece di Pest
3. Passare livello a PHPStan come parametro
4. Mettere script nella root di Laravel invece che in `bashscripts/`
5. Estendere classi Filament direttamente invece di XotBase/LangBase

### ✅ Best Practices
1. Usare `.env.testing` con SQLite in-memory
2. Scrivere test in formato Pest functional
3. Usare `DatabaseTransactions` invece di `RefreshDatabase`
4. Seguire la struttura esistente dei test
5. Documentare le regole nei file `docs/` dei moduli

## Documentazione

Ogni modulo e tema deve documentare:
1. Regole specifiche del modulo
2. Configurazione testing
3. Esempi di test corretti
4. Errori comuni da evitare

I file di documentazione vanno nelle cartelle `docs/` dentro ogni modulo/tema.


---

## Fonte: `docs/testing.md`

# Testing Documentation

## Overview

This document provides testing guidelines and examples for the UI module in Laraxot.

## Test Structure

### Directory Structure

```
Modules/UI/tests/
├── Feature/
│   ├── (feature tests)
├── Unit/
│   └── (unit tests)
├── TestCase.php
└── Pest.php
```

### Test Files

- **TestCase.php** - Base test case with database configuration
- **Pest.php** - Pest configuration and extensions
- **Feature/** - Feature tests for UI functionality
- **Unit/** - Unit tests for UI components

## Testing Configuration

### TestCase Configuration

The UI TestCase extends the base testing configuration and provides:
- Database connection setup
- Module-specific configuration
- Test environment setup
- Database cleanup

### Database Configuration

UI module uses the following database connections:
- `ui` - Main UI module connection
- `mysql` - Default connection
- All connections configured to use test database

## Testing Best Practices

### 1. Database Transactions

Use database transactions for test isolation:

```php
use Illuminate\Foundation\Testing\DatabaseTransactions;
```

### 2. Test Isolation

Each test should be independent:

```php
protected function tearDown(): void
{
    parent::tearDown();
    // Clean up test data
}
```

### 3. Module Configuration

Configure UI-specific settings:

```php
protected function setUp(): void
{
    parent::setUp();
    
    // Configure UI module
    config(['ui.default_theme' => 'default']);
    config(['ui.cache_enabled' => false]);
}
```

## Test Examples

### Basic UI Test

```php
test('ui component can be created', function () {
    $component = \Modules\UI\Models\UIComponent::create([
        'name' => 'Test Component',
        'type' => 'button',
        'properties' => ['key' => 'value'],
    ]);
    
    expect($component)->toBeInstanceOf(\Modules\UI\Models\UIComponent::class));
    expect($component->name)->toBe('Test Component');
});
```

### Configuration Test

```php
test('ui configuration is loaded', function () {
    $uiConfig = config('ui');
    
    expect($uiConfig['default_theme'])->toBe('default');
    expect($uiConfig['cache_enabled'])->toBe(false);
});
```

### Service Provider Test

```php
test('ui service provider is registered', function () {
    $app = app();
    
    expect($app->bound(\Modules\UI\Providers\UIServiceProvider::class))->toBeTrue());
});
```

## Testing Commands

### Running Tests

```bash
# Run all UI module tests
./vendor/bin/pest Modules/UI/tests

# Run tests with coverage
./vendor/bin/pest Modules/UI/tests --coverage

# Run tests with verbose output
./vendor/bin/pest Modules/UI/tests --verbose
```

### Quality Checks

```bash
# Run PHPStan on UI module
./vendor/bin/phpstan analyze Modules/UI

# Run PHPMD on UI module
./vendor/bin/phpmd Modules/UI/src

# Run PHPInsights on UI module
./vendor/bin/phpinsights analyse Modules/UI
```

## Testing Issues and Solutions

### 1. Configuration Issues

**Problem**: UI configuration not loaded

**Solution**: Ensure proper configuration in TestCase:

```php
protected function setUp(): void
{
    parent::setUp();
    
    config(['ui.default_theme' => 'default']);
    config(['ui.cache_enabled' => false]);
}
```

### 2. Database Issues

**Problem**: Database connection issues

**Solution**: Configure database connections properly:

```php
protected function createApplication()
{
    $app = parent::createApplication();
    
    $app['config']->set([
        'database.connections.ui.database' => 'quaeris_data_test',
    ]);
    
    return $app;
}
```

## Testing Goals

### Coverage Requirements

- Aim for 100% code coverage
- Test all public methods
- Test all edge cases
- Test all error scenarios

### Performance Requirements

- Tests should run in <200ms each
- Use database transactions for isolation
- Optimize database queries
- Minimize test data

### Quality Requirements

- All tests must pass PHPStan level 9+
- All tests must follow DRY, KISS, SOLID principles
- All tests must be maintainable
- All tests must be robust

## Testing Workflow

### 1. Setup Phase

1. Configure testing environment
2. Set up database connections
3. Install testing dependencies
4. Verify configuration

### 2. Development Phase

1. Write tests for new features
2. Update existing tests
3. Add regression tests
4. Maintain test coverage

### 3. Quality Assurance

1. Run tests
2. Run quality checks
3. Fix any issues
4. Update documentation

### 4. Deployment Phase

1. Ensure all tests pass
2. Verify coverage requirements
3. Update documentation
4. Commit changes

## Testing Documentation

### Module Documentation

- Update this file when adding new tests
- Document any special testing requirements
- Add examples for new test types
- Keep documentation current

### Root Documentation

- Update root documentation when module testing changes
- Add backlinks to this file
- Keep documentation consistent
- Update troubleshooting guides

## Testing Resources

### External Resources

- [Laravel 12.x Testing Documentation](https://laravel.com/docs/12.x/testing)
- [Pest Installation Guide](https://pestphp.com/docs/installation)
- [PHPStan Documentation](https://phpstan.org/user-guide/getting-started)

### Internal Resources

- [Testing Setup Guide](../../docs/testing-setup.md)
- [Testing Best Practices](../../docs/testing-best-practices.md)
- [Troubleshooting Guide](../../docs/troubleshooting.md)

## Testing Examples

### Model Tests

```php
test('ui component can be created', function () {
    $component = \Modules\UI\Models\UIComponent::create([
        'name' => 'Test Component',
        'type' => 'button',
        'properties' => ['key' => 'value'],
    ]);
    
    expect($component)->toBeInstanceOf(\Modules\UI\Models\UIComponent::class));
    expect($component->name)->toBe('Test Component'));
});
```

### Service Tests

```php
test('ui service can create component', function () {
    $component = \Modules\UI\Services\UIService::createComponent([
        'name' => 'Test Component',
        'type' => 'button',
        'properties' => ['key' => 'value'],
    ]);
    
    expect($component)->toBeInstanceOf(\Modules\UI\Models\UIComponent::class));
    expect($component->name)->toBe('Test Component'));
});
```

### API Tests

```php
test('ui api can create component', function () {
    $componentData = [
        'name' => 'Test Component',
        'type' => 'button',
        'properties' => ['key' => 'value'],
    ];
    
    $response = $this->post('/api/ui/components', $componentData);
    $response->assertStatus(201);
    $response->assertJson([
        'name' => 'Test Component',
        'type' => 'button',
        'properties' => ['key' => 'value'],
    ]);
});
```

## Testing Checklist

### Before Writing Tests

- [ ] Understand the feature to test
- [ ] Review existing tests
- [ ] Plan test scenarios
- [ ] Prepare test data

### While Writing Tests

- [ ] Use descriptive test names
- [ ] Use proper assertions
- [ ] Clean up test data
- [ ] Document tests

### After Writing Tests

- [ ] Run tests
- [ ] Check coverage
- [ ] Run quality checks
- [ ] Update documentation

### Before Committing

- [ ] All tests pass
- [ ] Coverage requirements met
- [ ] Quality checks pass
- [ ] Documentation updated

## Testing Conclusion

Following these guidelines will ensure your UI module tests are:
- Fast and reliable
- Maintainable and scalable
- Comprehensive and thorough
- Consistent and robust

Remember: Good tests are the foundation of reliable software development.

---

*Last updated: January 2025*

---

## Fonte: `docs/theme-build.md`

# Theme Build & Publish Guide

## Installazione dipendenze

All'interno di `Themes/One`, installa i plugin necessari per Filament 3.x con:
```bash
npm install tailwindcss@3 @tailwindcss/forms @tailwindcss/typography postcss postcss-nesting autoprefixer --save-dev
```

Per aggiornare il tema **One**, eseguire i seguenti passi all'interno della cartella del tema:

```bash
cd Themes/One

# 1. Compilare asset (Tailwind, JavaScript, CSS):
npm run build

# 2. Pubblicare asset nella cartella pubblica:
npm run copy
```

> **Requisito:** Filament 3.x supporta solo **Tailwind CSS 3.x**. Verificare in `package.json` di avere `"tailwindcss": "^3.x"` come dipendenza.

Se è la prima volta, verificare di aver eseguito `npm install` per le dipendenze.


---

## Fonte: `docs/theme-translation-sync.md`

# Sincronizzazione Traduzioni Temi

## Panoramica

Questo documento descrive il processo di sincronizzazione delle traduzioni per i temi One e Two del progetto .
Questo documento descrive il processo di sincronizzazione delle traduzioni per i temi One e Two del progetto <nome progetto>.
Questo documento descrive il processo di sincronizzazione delle traduzioni per i temi One e Two del progetto .
Questo documento descrive il processo di sincronizzazione delle traduzioni per i temi One e Two del progetto <nome progetto>.
Questo documento descrive il processo di sincronizzazione delle traduzioni per i temi One e Two del progetto .
Questo documento descrive il processo di sincronizzazione delle traduzioni per i temi One e Two del progetto <nome progetto>.

## Struttura dei Temi

### Tema One
- **Percorso**: `/laravel/Themes/One/lang/`
- **Lingue supportate**: `it/`, `en/`, `de/`
- **File di traduzione**: 12 file per lingua (aggiornato)

### Tema Two
- **Percorso**: `/laravel/Themes/Two/lang/`
- **Lingue supportate**: `it/`, `en/`, `de/`
- **File di traduzione**: 12 file per lingua (aggiornato)

## File di Traduzione

Entrambi i temi contengono i seguenti file di traduzione:

1. `auth.php` - Autenticazione e registrazione
2. `password-reset.php` - Reset password
3. `appointment.php` - Gestione appuntamenti (aggiornato con sezione fields)
4. `appointment_states.php` - Stati degli appuntamenti
5. `doctor.php` - Gestione dottori
6. `opening_hours.php` - Orari di apertura
7. `patient_states.php` - Stati del paziente
8. `txt.php` - Testi generali (corretto per multilingua, aggiornato con sezione report)
9. `widgets.php` - Widget Filament (nuovo)
10. `doctor_states.php` - Stati del dottore
11. `patient.php` - Gestione pazienti
12. `studio.php` - Gestione studi

## Correzioni Applicate (2025-01-06)

### 1. Problema: Traduzione mancante `pub_theme::appointment.fields.state.label`

**Causa**: Il file `appointment/item.blade.php` cercava una traduzione che non esisteva.

**Soluzione**: Aggiunta sezione `fields` completa in tutti i file `appointment.php`:
- `laravel/Themes/One/lang/it/appointment.php`
- `laravel/Themes/One/lang/en/appointment.php`
- `laravel/Themes/One/lang/de/appointment.php`

### 2. Problema: Traduzioni in italiano nei file inglesi e tedeschi

**Causa**: I file `txt.php` in inglese e tedesco contenevano ancora traduzioni in italiano.

**Soluzione**: Corrette tutte le traduzioni:
- `laravel/Themes/One/lang/en/txt.php` - Traduzioni in inglese
- `laravel/Themes/One/lang/de/txt.php` - Traduzioni in tedesco

### 3. Problema: Sezione fields mancante in appointment.php

**Causa**: I file `appointment.php` non avevano la sezione `fields` necessaria per i form.

**Soluzione**: Aggiunta sezione completa con tutti i campi:
- `state` - Stato appuntamento
- `date` - Data
- `time` - Orario
- `notes` - Note
- `patient` - Paziente
- `doctor` - Dottore
- `studio` - Studio
- `service` - Servizio
- `duration` - Durata
- `emergency` - Emergenza

### 4. Problema: Testo hardcoded in italiano per i referti (2025-01-06)

**Causa**: Il file `appointment/item.blade.php` conteneva testo hardcoded in italiano per la sezione referti:
- "Il tuo referto è pronto!"
- "Scarica referto!"

**Soluzione**:
1. Aggiunta sezione `report` in tutti i file `txt.php`:
   - `laravel/Themes/One/lang/it/txt.php`
   - `laravel/Themes/One/lang/en/txt.php`
   - `laravel/Themes/One/lang/de/txt.php`

2. Aggiornato il template Blade per usare le traduzioni:
   - Sostituito testo hardcoded con `@lang('pub_theme::txt.report.ready_title')`
   - Sostituito testo hardcoded con `@lang('pub_theme::txt.report.download_button')`

**Traduzioni aggiunte**:
```php
'report' => [
    'ready_title' => 'Il tuo referto è pronto!', // IT
    'ready_title' => 'Your report is ready!',     // EN
    'ready_title' => 'Ihr Bericht ist bereit!',   // DE
    'download_button' => 'Scarica referto!',      // IT
    'download_button' => 'Download report!',      // EN
    'download_button' => 'Bericht herunterladen!', // DE
],
```

## Struttura Standard per File di Traduzione

### Sintassi Array Breve
```php
<?php

declare(strict_types=1);

return [
    'section' => [
        'key' => [
            'label' => 'Label',
            'placeholder' => 'Placeholder',
            'help' => 'Help text',
        ],
    ],
];
```

### Sezione Fields Completa
Ogni file che gestisce form deve avere una sezione `fields` con:
- `label` - Etichetta del campo
- `placeholder` - Testo placeholder
- `help` - Testo di aiuto

### Sezione Report (Nuova)
Per la gestione dei referti, aggiungere sezione `report` in `txt.php`:
- `ready_title` - Titolo quando il referto è pronto
- `download_button` - Testo del pulsante di download

## Regole di Sincronizzazione

### 1. Coerenza Strutturale
- Tutti i file devono avere la stessa struttura
- Se un file ha una sezione, tutti i file nelle altre lingue devono averla
- Mantenere l'ordine delle chiavi identico

### 2. Traduzioni Semantiche
- Non tradurre letteralmente, ma semanticamente
- Considerare il contesto sanitario
- Mantenere la professionalità del linguaggio

### 3. Sintassi Standard
- Utilizzare sempre `declare(strict_types=1);`
- Utilizzare sempre sintassi array breve `[]`
- Organizzare gerarchicamente le traduzioni

### 4. Controlli Qualità
- Verificare che non ci siano traduzioni hardcoded
- Controllare che tutte le lingue abbiano le stesse sezioni
- Validare la coerenza terminologica

### 5. Multilingua Obbligatorio
- **MAI** usare testo hardcoded in qualsiasi lingua
- **SEMPRE** usare `@lang()` o `{{ __('') }}` per tutti i testi
- **SEMPRE** aggiungere traduzioni per tutte le lingue supportate

## Processo di Aggiornamento

### Fase 1: Identificazione
1. Cercare errori di traduzione nei log
2. Verificare file Blade per riferimenti `@lang()`
3. Controllare coerenza tra file di traduzione
4. Cercare testo hardcoded nelle view

### Fase 2: Correzione
1. Aggiungere sezioni mancanti
2. Correggere traduzioni errate
3. Mantenere coerenza strutturale
4. Sostituire testo hardcoded con traduzioni

### Fase 3: Validazione
1. Testare tutte le lingue
2. Verificare che non ci siano errori
3. Aggiornare documentazione

## File di Riferimento

### Template Standard
```php
<?php

declare(strict_types=1);

return [
    'section' => [
        'key' => [
            'label' => 'Label',
            'placeholder' => 'Placeholder',
            'help' => 'Help text',
            'tooltip' => 'Tooltip text',
        ],
    ],
    'actions' => [
        'action_name' => [
            'label' => 'Action Label',
            'success' => 'Success message',
            'error' => 'Error message',
        ],
    ],
    'messages' => [
        'message_key' => 'Message text',
    ],
    'report' => [
        'ready_title' => 'Report ready message',
        'download_button' => 'Download button text',
    ],
];
```

## Note Importanti

1. **Mai rimuovere**: Non eliminare mai traduzioni esistenti
2. **Solo aggiungere**: Aggiungere o migliorare traduzioni
3. **Coerenza**: Mantenere coerenza tra tutte le lingue
4. **Documentazione**: Aggiornare sempre la documentazione
5. **Multilingua**: Mai usare testo hardcoded, sempre traduzioni

## Collegamenti

- [Theme Widget Translations](domain-12.md)
- [Translation Helper Text Standards](translation-helper-text-standards.md)
- [Modules/<nome modulo>/docs/translation_quality_standards.md](../laravel/Modules/<nome modulo>/docs/translation_quality_standards.md)
- [Modules/<nome progetto>/docs/translation_quality_standards.md](../laravel/Modules/<nome progetto>/docs/translation_quality_standards.md)
- [Modules/<nome modulo>/docs/translation_quality_standards.md](../laravel/Modules/<nome modulo>/docs/translation_quality_standards.md)
- [Modules/<nome progetto>/docs/translation_quality_standards.md](../laravel/Modules/<nome progetto>/docs/translation_quality_standards.md)
- [Modules/<nome modulo>/docs/translation_quality_standards.md](../laravel/Modules/<nome modulo>/docs/translation_quality_standards.md)
- [Modules/<nome progetto>/docs/translation_quality_standards.md](../laravel/Modules/<nome progetto>/docs/translation_quality_standards.md)

---

**Ultimo aggiornamento**: 2025-01-06
**Versione**: 2.2
**Autore**: AI Assistant


---

## Fonte: `docs/theme-widget-translations.md`

# Regole per Traduzioni Widget nel Tema

## Panoramica

Questo documento descrive le regole e le best practice per gestire le traduzioni dei widget Filament nei temi One e Two del progetto .
Questo documento descrive le regole e le best practice per gestire le traduzioni dei widget Filament nei temi One e Two del progetto <nome progetto>.
Questo documento descrive le regole e le best practice per gestire le traduzioni dei widget Filament nei temi One e Two del progetto .
Questo documento descrive le regole e le best practice per gestire le traduzioni dei widget Filament nei temi One e Two del progetto <nome progetto>.
Questo documento descrive le regole e le best practice per gestire le traduzioni dei widget Filament nei temi One e Two del progetto .
Questo documento descrive le regole e le best practice per gestire le traduzioni dei widget Filament nei temi One e Two del progetto <nome progetto>.

## Struttura File di Traduzione

### File widgets.php
Ogni tema deve contenere un file `widgets.php` in ogni cartella di lingua:

```
laravel/Themes/One/lang/
├── it/
│   └── widgets.php
├── en/
│   └── widgets.php
└── de/
    └── widgets.php
```

### Struttura Standard
```php
<?php

declare(strict_types=1);

return [
    'doctor' => [
        'profile' => [
            'title' => 'I miei dati',
        ],
        'appointments' => [
            'title' => 'I miei appuntamenti',
            'empty' => [
                'title' => 'Nessun appuntamento',
                'description' => 'Non hai appuntamenti programmati',
            ],
        ],
    ],
    'patient' => [
        'profile' => [
            'title' => 'Il mio profilo',
        ],
    ],
];
```

## Namespace del Tema

### Utilizzo Corretto
Le traduzioni del tema utilizzano il namespace `pub_theme::`:

```blade
{{-- ✅ CORRETTO --}}
<h2>{{ __('pub_theme::widgets.doctor.profile.title') }}</h2>
<p>{{ __('pub_theme::widgets.doctor.appointments.empty.description') }}</p>
```

### Namespace Alternativi
- `pub_theme::` - Per traduzioni del tema attivo
- `<nome progetto>::` - Per traduzioni del modulo
- `<nome progetto>::` - Per traduzioni del modulo <nome progetto>
- `<nome progetto>::` - Per traduzioni del modulo
- `<nome progetto>::` - Per traduzioni del modulo <nome progetto>
- `<nome progetto>::` - Per traduzioni del modulo
- `<nome progetto>::` - Per traduzioni del modulo <nome progetto>
- `ui::` - Per traduzioni del modulo UI

## Caso Studio: Profilo Dottore

### Problema Identificato
Il file `/laravel/Themes/One/resources/views/filament/widgets/doctor/profile.blade.php` conteneva testo hardcoded:

```blade
{{-- ❌ ERRATO --}}
<h2>I miei dati</h2>
```

### Soluzione Implementata
1. **Creazione file di traduzione**: `laravel/Themes/One/lang/{locale}/widgets.php`
2. **Struttura gerarchica**: `doctor.profile.title`
3. **Sostituzione hardcoded**: `{{ __('pub_theme::widgets.doctor.profile.title') }}`

### Risultato
- **Italiano**: "I miei dati"
- **Inglese**: "My Data"
- **Tedesco**: "Meine Daten"

## Best Practices

### 1. Struttura Gerarchica
Organizza le traduzioni in gruppi logici:
```php
'doctor' => [
    'profile' => [...],
    'appointments' => [...],
    'calendar' => [...],
],
'patient' => [
    'profile' => [...],
    'bookings' => [...],
],
```

### 2. Naming Convention
- Usa nomi descrittivi e in minuscolo
- Mantieni coerenza tra moduli
- Evita abbreviazioni ambigue

### 3. Gestione Stati Vuoti
Sempre includere traduzioni per stati vuoti:
```php
'empty' => [
    'title' => 'Nessun elemento',
    'description' => 'Non ci sono elementi da visualizzare',
],
```

### 4. Pluralizzazione
Usa `trans_choice` per pluralizzazione:
```blade
{{ trans_choice('pub_theme::widgets.appointments.count', $count, ['count' => $count]) }}
```

## Regole di Qualità

### 1. No Testo Hardcoded
```blade
{{-- ❌ MAI fare questo --}}
<h2>I miei dati</h2>
<button>Salva</button>

{{-- ✅ SEMPRE fare questo --}}
<h2>{{ __('pub_theme::widgets.doctor.profile.title') }}</h2>
<button>{{ __('pub_theme::widgets.actions.save') }}</button>
```

### 2. Struttura Completa
Ogni widget deve avere traduzioni complete:
```php
'widget_name' => [
    'title' => 'Titolo del widget',
    'description' => 'Descrizione del widget',
    'actions' => [
        'save' => 'Salva',
        'cancel' => 'Annulla',
    ],
    'messages' => [
        'success' => 'Operazione completata',
        'error' => 'Si è verificato un errore',
    ],
],
```

### 3. Coerenza Linguistica
- Mantieni lo stesso tono in tutte le lingue
- Usa terminologia coerente
- Rispetta le convenzioni culturali

## Sincronizzazione

### Script Automatico
Lo script `ThemeTranslationSynchronizer` gestisce automaticamente:
- Creazione file mancanti
- Sincronizzazione chiavi
- Mantenimento traduzioni esistenti

### Comando Manuale
```bash
cd var/www/html/_bases/base_<nome progetto>
cd var/www/html/_bases/base_<nome progetto>
cd var/www/html/_bases/base_<nome progetto>
php bashscripts/translations/sync_theme_translations.php
```

## Testing

### Verifica Traduzioni
1. Controlla che tutte le chiavi siano presenti
2. Verifica la sintassi dei file PHP
3. Testa le traduzioni nell'interfaccia

### Controllo Qualità
```bash

# Verifica sintassi PHP
php -l laravel/Themes/One/lang/it/widgets.php

# Controlla chiavi mancanti
grep -r "pub_theme::widgets" laravel/Themes/One/resources/views/
```

## Documentazione

### Aggiornamento Docs
Ogni modifica alle traduzioni widget deve essere documentata:
1. Aggiorna questo documento
2. Aggiorna `theme-translation-sync.md`
3. Crea collegamenti bidirezionali

### Esempi di Utilizzo
Includi sempre esempi pratici:
```blade
{{-- Esempio di widget con traduzioni complete --}}
<div class="widget">
    <h2>{{ __('pub_theme::widgets.doctor.profile.title') }}</h2>
    <p>{{ __('pub_theme::widgets.doctor.profile.description') }}</p>

    @if($items->isEmpty())
        <div class="empty-state">
            <h3>{{ __('pub_theme::widgets.doctor.profile.empty.title') }}</h3>
            <p>{{ __('pub_theme::widgets.doctor.profile.empty.description') }}</p>
        </div>
    @endif
</div>
```

## Collegamenti

- [Sincronizzazione Temi](domain-12.md)
- [Standard Traduzioni](translation-standards.md)
- [Best Practice Traduzioni](translation-best-practices.md)

---

*Ultimo aggiornamento: Dicembre 2024*


---

## Fonte: `docs/themes/README.md`

# Temi

Questa cartella contiene la documentazione relativa ai temi e allo styling.

## File Contenuti

- `compilation.md` - Compilazione dei temi
- `customization.md` - Personalizzazione dei temi
- `components.md` - Componenti dei temi
- `variables.md` - Variabili e configurazione

## Note

Questa documentazione descrive come gestire e personalizzare i temi del progetto.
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

## Fonte: `docs/themes/asset-management.md`

# Gestione degli Asset

## Struttura delle Directory

```
public_html/
└── assets/
    └── [module_name]/
        └── [asset_type]/
            └── [files]

bashscripts/
└── verify_assets.sh    # Script di verifica asset
```

## Permessi e Proprietari

1. **Proprietario**: www-data
2. **Gruppo**: www-data
3. **Permessi**: 775 per le directory, 664 per i file

## Best Practices

1. **Verifica dei Permessi**:
   ```bash
   sudo chown -R www-data:www-data /path/to/public_html
   sudo chmod -R 775 /path/to/public_html
   ```

2. **Controlli Preventivi**:
   - Verificare l'esistenza della directory di destinazione
   - Controllare i permessi prima della copia
   - Implementare try-catch per gestire gli errori
   - Utilizzare lo script di verifica in `bashscripts/verify_assets.sh`

3. **Gestione degli Errori**:
   ```php
   try {
       // Operazione di copia
   } catch (\Exception $e) {
       // Log dell'errore
       // Notifica all'amministratore
       // Fallback a asset di default
   }
   ```

## Automazione

Gli script di automazione si trovano nella directory `bashscripts/`:
1. `verify_assets.sh` - Verifica e corregge la struttura degli asset
2. Altri script di gestione asset

## Monitoraggio

- Implementare un sistema di logging per gli errori di asset
- Creare alert per problemi di permessi
- Monitorare lo spazio disponibile
- Verificare periodicamente l'integrità degli asset
- Utilizzare lo script di verifica prima di ogni deploy
# Gestione degli Asset

## Struttura delle Directory

```
public_html/
└── assets/
    └── [module_name]/
        └── [asset_type]/
            └── [files]

bashscripts/
└── verify_assets.sh    # Script di verifica asset
```

## Permessi e Proprietari

1. **Proprietario**: www-data
2. **Gruppo**: www-data
3. **Permessi**: 775 per le directory, 664 per i file

## Best Practices

1. **Verifica dei Permessi**:
   ```bash
   sudo chown -R www-data:www-data /path/to/public_html
   sudo chmod -R 775 /path/to/public_html
   ```

2. **Controlli Preventivi**:
   - Verificare l'esistenza della directory di destinazione
   - Controllare i permessi prima della copia
   - Implementare try-catch per gestire gli errori
   - Utilizzare lo script di verifica in `bashscripts/verify_assets.sh`

3. **Gestione degli Errori**:
   ```php
   try {
       // Operazione di copia
   } catch (\Exception $e) {
       // Log dell'errore
       // Notifica all'amministratore
       // Fallback a asset di default
   }
   ```

## Automazione

Gli script di automazione si trovano nella directory `bashscripts/`:
1. `verify_assets.sh` - Verifica e corregge la struttura degli asset
2. Altri script di gestione asset

## Monitoraggio

- Implementare un sistema di logging per gli errori di asset
- Creare alert per problemi di permessi
- Monitorare lo spazio disponibile
- Verificare periodicamente l'integrità degli asset
- Utilizzare lo script di verifica prima di ogni deploy


---

## Fonte: `docs/themes/components.md`

# Componenti del Tema

## Logo

Il componente logo è uno degli elementi più importanti dell'interfaccia utente. Deve essere utilizzato in modo coerente in tutta l'applicazione.

### Utilizzo

```blade
<x-blocks.logo
    src="/path/to/logo.svg"
    alt="Nome Azienda"
    size="h-12 w-auto"  // Dimensione predefinita
/>
```

### Proprietà

- `src`: Percorso dell'immagine del logo
- `alt`: Testo alternativo per accessibilità
- `size`: Dimensioni del logo (default: h-12 w-auto)
- `url`: Link di destinazione (opzionale)
- `title`: Titolo da mostrare accanto al logo (opzionale)
- `description`: Descrizione da mostrare accanto al logo (opzionale)

### Best Practices

1. **Dimensioni**:
   - Header principale: h-12 w-auto
   - Footer: h-8 w-auto
   - Mobile: h-10 w-auto

2. **Accessibilità**:
   - Fornire sempre un testo alternativo significativo
   - Assicurarsi che il contrasto sia sufficiente
   - Mantenere una dimensione minima di 24x24px

3. **Consistenza**:
   - Utilizzare lo stesso logo in tutta l'applicazione
   - Mantenere proporzioni coerenti
   - Evitare distorsioni dell'immagine

4. **Responsive**:
   - Il logo deve essere scalabile
   - Utilizzare `w-auto` per mantenere le proporzioni
   - Testare su diverse dimensioni di schermo

### Esempi

```blade
{{-- Logo nell'header --}}
<x-blocks.logo
    src="/images/logo.svg"
    alt="il progetto"
    size="h-12 w-auto"
/>

{{-- Logo nel footer --}}
<x-blocks.logo
    src="/images/logo.svg"
    alt="il progetto"
    size="h-8 w-auto"
/>

{{-- Logo con titolo --}}
<x-blocks.logo
    src="/images/logo.svg"
    alt="il progetto"
    title="il progetto"
    description="La tua salute al primo posto"
/>
```

## Collegamenti tra versioni di components.md
* [components.md](../../../UI/docs/components.md)
* [components.md](../../../UI/docs/themes/components.md)
* [components.md](../../../Cms/docs/components.md)
* [components.md](../../../../Themes/One/docs/components.md)


---

## Fonte: `docs/themes/optimizations.md`

# Themes - Ottimizzazioni e Correzioni

## 🎯 Overview
Documentazione delle ottimizzazioni, correzioni e miglioramenti per il sistema di temi del progetto Laravel - gestione styling, performance frontend e user experience.

## 📋 Stato Attuale

### ✅ Punti di Forza del Theme System
- **Theme "One"**: Tema base configurato con Tailwind CSS
- **Flowbite Integration**: Componenti UI pre-costruiti
- **Responsive Design**: Layout adattivo mobile-first
- **Typography**: Font Inter personalizzabile
- **Color System**: Schema colori primary ben definito
- **Plugin Ecosystem**: Forms e Typography Tailwind inclusi

### ⚠️ Aree da Migliorare
- **Single Theme Limitation**: Solo tema "One" disponibile
- **Performance CSS**: Bundle CSS non ottimizzato
- **Customization**: Opzioni personalizzazione limitate
- **Dark Mode**: Supporto modalità scura non implementato
- **Component Library**: Libreria componenti non sistematizzata
- **Asset Optimization**: Minification e compression non configurati

## 🚀 Ottimizzazioni Tecniche

### 1. Multi-Theme Architecture

#### Theme Configuration System
```php
// ✅ config/themes.php
return [
    'default' => env('APP_THEME', 'one'),

    'available' => [
        'one' => [
            'name' => 'Default Theme',
            'description' => 'Clean and modern default theme',
            'version' => '1.0.0',
            'author' => '<nome progetto> Team',
            'supports' => ['dark_mode', 'rtl', 'responsive'],
            'config_file' => 'themes/one/tailwind.config.js',
            'css_entry' => 'themes/one/app.css',
            'js_entry' => 'themes/one/app.js',
        ],
        'two' => [
            'name' => 'Healthcare Theme',
            'description' => 'Specialized theme for healthcare applications',
            'version' => '1.0.0',
            'author' => '<nome progetto> Team',
            'supports' => ['dark_mode', 'accessibility', 'medical_icons'],
            'config_file' => 'themes/two/tailwind.config.js',
            'css_entry' => 'themes/two/app.css',
            'js_entry' => 'themes/two/app.js',
        ],
        'admin' => [
            'name' => 'Admin Dashboard Theme',
            'description' => 'Professional admin interface theme',
            'version' => '1.0.0',
            'supports' => ['dark_mode', 'data_visualization', 'charts'],
            'config_file' => 'themes/admin/tailwind.config.js',
            'css_entry' => 'themes/admin/app.css',
            'js_entry' => 'themes/admin/app.js',
        ],
    ],

    'features' => [
        'theme_switching' => env('THEME_SWITCHING_ENABLED', true),
        'user_preferences' => env('USER_THEME_PREFERENCES', true),
        'auto_dark_mode' => env('AUTO_DARK_MODE', true),
        'rtl_support' => env('RTL_SUPPORT', false),
    ],

    'performance' => [
        'css_purge' => env('CSS_PURGE_ENABLED', true),
        'asset_versioning' => env('ASSET_VERSIONING', true),
        'critical_css' => env('CRITICAL_CSS_ENABLED', true),
        'css_minification' => env('CSS_MINIFICATION', true),
    ],
];
```

#### Theme Manager Service
```php
// ✅ ThemeManager per gestione temi dinamica
class ThemeManager
{
    private string $currentTheme;
    private array $themeConfig;

    public function __construct()
    {
        $this->currentTheme = $this->resolveCurrentTheme();
        $this->themeConfig = config("themes.available.{$this->currentTheme}");
    }

    public function setTheme(string $theme): void
    {
        if (!$this->isThemeAvailable($theme)) {
            throw new ThemeNotFoundException("Theme '{$theme}' not found");
        }

        $this->currentTheme = $theme;
        $this->themeConfig = config("themes.available.{$theme}");

        // Update user preference if logged in
        if (auth()->check()) {
            auth()->user()->update(['preferred_theme' => $theme]);
        }

        // Store in session for guests
        session(['theme' => $theme]);

        // Clear compiled assets cache
        $this->clearThemeCache();
    }

    public function getCurrentTheme(): array
    {
        return array_merge($this->themeConfig, ['key' => $this->currentTheme]);
    }

    public function getAssetPath(string $asset): string
    {
        $themePath = "themes/{$this->currentTheme}";
        return mix("{$themePath}/{$asset}", "public/build");
    }

    public function getCSSPath(): string
    {
        return $this->getAssetPath($this->themeConfig['css_entry'] ?? 'app.css');
    }

    public function getJSPath(): string
    {
        return $this->getAssetPath($this->themeConfig['js_entry'] ?? 'app.js');
    }

    public function supportsFeature(string $feature): bool
    {
        return in_array($feature, $this->themeConfig['supports'] ?? []);
    }

    private function resolveCurrentTheme(): string
    {
        // Priority: User preference > Session > Config default
        if (auth()->check() && auth()->user()->preferred_theme) {
            return auth()->user()->preferred_theme;
        }

        if (session('theme')) {
            return session('theme');
        }

        return config('themes.default', 'one');
    }

    private function clearThemeCache(): void
    {
        Artisan::call('view:clear');
        Cache::tags(['theme', $this->currentTheme])->flush();
    }
}
```

### 2. Advanced Tailwind Configuration

#### Enhanced Tailwind Config per Theme "One"
```javascript
// ✅ Modules/UI/resources/views/themes/one/tailwind.config.js
const colors = require('tailwindcss/colors');

/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
    "./Modules/**/resources/views/**/*.blade.php",
    "./node_modules/flowbite/**/*.js"
  ],
  darkMode: 'class', // Enable dark mode
  theme: {
    extend: {
      colors: {
        // Healthcare-focused color palette
        primary: {
          50: '#f0f9ff',
          100: '#e0f2fe',
          200: '#bae6fd',
          300: '#7dd3fc',
          400: '#38bdf8',
          500: '#0ea5e9', // Main brand color
          600: '#0284c7',
          700: '#0369a1',
          800: '#075985',
          900: '#0c4a6e',
          950: '#082f49',
        },
        secondary: {
          50: '#f8fafc',
          100: '#f1f5f9',
          200: '#e2e8f0',
          300: '#cbd5e1',
          400: '#94a3b8',
          500: '#64748b',
          600: '#475569',
          700: '#334155',
          800: '#1e293b',
          900: '#0f172a',
          950: '#020617',
        },
        success: colors.emerald,
        warning: colors.amber,
        error: colors.red,
        info: colors.blue,
        // Medical specific colors
        medical: {
          emergency: '#dc2626',
          urgent: '#ea580c',
          routine: '#059669',
          completed: '#6366f1',
        }
      },
      fontFamily: {
        sans: ['Inter var', 'Inter', 'system-ui', 'sans-serif'],
        mono: ['JetBrains Mono', 'Menlo', 'Monaco', 'monospace'],
      },
      fontSize: {
        'xs': ['0.75rem', { lineHeight: '1rem' }],
        'sm': ['0.875rem', { lineHeight: '1.25rem' }],
        'base': ['1rem', { lineHeight: '1.5rem' }],
        'lg': ['1.125rem', { lineHeight: '1.75rem' }],
        'xl': ['1.25rem', { lineHeight: '1.75rem' }],
        '2xl': ['1.5rem', { lineHeight: '2rem' }],
        '3xl': ['1.875rem', { lineHeight: '2.25rem' }],
        '4xl': ['2.25rem', { lineHeight: '2.5rem' }],
      },
      spacing: {
        '18': '4.5rem',
        '88': '22rem',
        '128': '32rem',
      },
      animation: {
        'fade-in': 'fadeIn 0.5s ease-in-out',
        'slide-in': 'slideIn 0.3s ease-out',
        'pulse-subtle': 'pulse 3s cubic-bezier(0.4, 0, 0.6, 1) infinite',
      },
      keyframes: {
        fadeIn: {
          '0%': { opacity: '0' },
          '100%': { opacity: '1' },
        },
        slideIn: {
          '0%': { transform: 'translateX(-100%)' },
          '100%': { transform: 'translateX(0)' },
        },
      },
      boxShadow: {
        'soft': '0 2px 15px -3px rgba(0, 0, 0, 0.07), 0 10px 20px -2px rgba(0, 0, 0, 0.04)',
        'medical': '0 4px 6px -1px rgba(59, 130, 246, 0.1), 0 2px 4px -1px rgba(59, 130, 246, 0.06)',
      },
    },
  },
  plugins: [
    require('flowbite/plugin'),
    require('@tailwindcss/forms'),
    require('@tailwindcss/typography'),
    require('@tailwindcss/aspect-ratio'),
    require('@tailwindcss/container-queries'),
    // Custom plugins
    plugin(function({ addUtilities }) {
      addUtilities({
        '.scrollbar-hide': {
          '-ms-overflow-style': 'none',
          'scrollbar-width': 'none',
          '&::-webkit-scrollbar': {
            display: 'none'
          }
        },
        '.glass': {
          'backdrop-filter': 'blur(16px) saturate(180%)',
          'background-color': 'rgba(255, 255, 255, 0.75)',
          'border': '1px solid rgba(255, 255, 255, 0.125)',
        }
      })
    })
  ],
}
```

### 3. Performance Optimizations

#### Vite Configuration ottimizzata
```javascript
// ✅ vite.config.js - Ottimizzato per themes
import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                // Theme-specific entries
                'resources/themes/one/css/app.css',
                'resources/themes/one/js/app.js',
                'resources/themes/two/css/app.css',
                'resources/themes/two/js/app.js',
                'resources/themes/admin/css/app.css',
                'resources/themes/admin/js/app.js',
                // Common assets
                'resources/css/common.css',
                'resources/js/common.js',
            ],
            refresh: [
                'resources/views/**',
                'Modules/**/resources/views/**',
                'resources/themes/**',
            ],
        }),
    ],
    build: {
        rollupOptions: {
            output: {
                manualChunks: {
                    // Split vendor libraries
                    vendor: ['alpinejs', 'flowbite'],
                    // Theme-specific chunks
                    'theme-one': ['./resources/themes/one/js/app.js'],
                    'theme-two': ['./resources/themes/two/js/app.js'],
                }
            }
        },
        cssCodeSplit: true,
        minify: 'esbuild',
        target: 'es2018',
    },
    css: {
        devSourcemap: true,
    },
    server: {
        hmr: {
            host: 'localhost',
        },
    },
});
```

#### Critical CSS Generation
```php
// ✅ Artisan command per critical CSS
class GenerateCriticalCSSCommand extends Command
{
    protected $signature = 'theme:critical-css {theme?}';
    protected $description = 'Generate critical CSS for themes';

    public function handle(): void
    {
        $theme = $this->argument('theme') ?? config('themes.default');

        if (!$this->isValidTheme($theme)) {
            $this->error("Theme '{$theme}' not found");
            return;
        }

        $this->info("Generating critical CSS for theme: {$theme}");

        $criticalCSS = $this->generateCriticalCSS($theme);

        $outputPath = public_path("build/themes/{$theme}/critical.css");
        file_put_contents($outputPath, $criticalCSS);

        $this->info("Critical CSS generated: {$outputPath}");
        $this->info("Size: " . number_format(filesize($outputPath) / 1024, 2) . " KB");
    }

    private function generateCriticalCSS(string $theme): string
    {
        // Use tools like critical or puppeteer to extract above-the-fold CSS
        return Process::run([
            'npx', 'critical',
            '--base', public_path(),
            '--src', "themes/{$theme}/index.html",
            '--css', public_path("build/themes/{$theme}/app.css"),
            '--width', '1300',
            '--height', '900',
            '--minify'
        ])->output();
    }
}
```

### 4. Dark Mode Implementation

#### Enhanced Dark Mode Support
```php
// ✅ DarkMode service
class DarkModeService
{
    public function __construct(private ThemeManager $themeManager) {}

    public function toggle(): void
    {
        $currentMode = $this->getCurrentMode();
        $newMode = $currentMode === 'dark' ? 'light' : 'dark';

        $this->setMode($newMode);
    }

    public function setMode(string $mode): void
    {
        if (!in_array($mode, ['light', 'dark', 'auto'])) {
            throw new InvalidArgumentException("Invalid mode: {$mode}");
        }

        if (auth()->check()) {
            auth()->user()->update(['dark_mode_preference' => $mode]);
        }

        session(['dark_mode' => $mode]);

        // Emit event for real-time updates
        broadcast(new ThemeChangedEvent(auth()->id(), $mode));
    }

    public function getCurrentMode(): string
    {
        // User preference > Session > System preference > Default
        if (auth()->check() && auth()->user()->dark_mode_preference) {
            return auth()->user()->dark_mode_preference;
        }

        if (session('dark_mode')) {
            return session('dark_mode');
        }

        return 'light';
    }

    public function shouldUseDarkMode(): bool
    {
        $mode = $this->getCurrentMode();

        return match($mode) {
            'dark' => true,
            'light' => false,
            'auto' => $this->isSystemDarkMode(),
            default => false
        };
    }

    private function isSystemDarkMode(): bool
    {
        // Use user agent hints or time-based logic
        $hour = now()->hour;
        return $hour < 7 || $hour > 19; // Dark between 7 PM and 7 AM
    }
}
```

### 5. Component Library Enhancement

#### Theme-Aware Component System
```php
// ✅ ThemeComponent base class
abstract class ThemeComponent extends Component
{
    use WithThemeSupport;

    protected string $componentName = '';
    protected array $themeVariants = [];

    public function render(): View
    {
        $theme = app(ThemeManager::class)->getCurrentTheme();

        // Try theme-specific view first
        $themeView = "themes.{$theme['key']}.components.{$this->componentName}";

        if (view()->exists($themeView)) {
            return view($themeView, $this->getViewData());
        }

        // Fallback to default component view
        return view("components.{$this->componentName}", $this->getViewData());
    }

    protected function getViewData(): array
    {
        return array_merge([
            'theme' => app(ThemeManager::class)->getCurrentTheme(),
            'darkMode' => app(DarkModeService::class)->shouldUseDarkMode(),
            'variant' => $this->resolveVariant(),
        ], $this->data());
    }

    protected function resolveVariant(): string
    {
        $theme = app(ThemeManager::class)->getCurrentTheme();
        return $this->themeVariants[$theme['key']] ?? 'default';
    }

    abstract protected function data(): array;
}
```

## 🔧 Correzioni e Miglioramenti Specifici

### 1. Asset Management Enhancement
```php
// ✅ Enhanced asset management
class AssetManager
{
    public function __construct(
        private ThemeManager $themeManager,
        private CacheManager $cache
    ) {}

    public function getOptimizedAssets(): array
    {
        return $this->cache->remember('theme_assets', 3600, function() {
            return $this->buildAssetManifest();
        });
    }

    private function buildAssetManifest(): array
    {
        $theme = $this->themeManager->getCurrentTheme();

        return [
            'css' => [
                'critical' => $this->getCriticalCSS($theme['key']),
                'main' => $this->getMainCSS($theme['key']),
                'async' => $this->getAsyncCSS($theme['key']),
            ],
            'js' => [
                'preload' => $this->getPreloadJS($theme['key']),
                'main' => $this->getMainJS($theme['key']),
                'defer' => $this->getDeferJS($theme['key']),
            ],
            'fonts' => $this->getFontPreloads($theme['key']),
            'icons' => $this->getIconSprite($theme['key']),
        ];
    }

    private function getCriticalCSS(string $theme): string
    {
        return mix("themes/{$theme}/critical.css");
    }
}
```

### 2. Accessibility Improvements
```css
/* ✅ Enhanced accessibility CSS */
.sr-only {
    position: absolute;
    width: 1px;
    height: 1px;
    padding: 0;
    margin: -1px;
    overflow: hidden;
    clip: rect(0, 0, 0, 0);
    white-space: nowrap;
    border: 0;
}

/* Focus management */
.focus-visible:focus-visible {
    @apply ring-2 ring-primary-500 ring-offset-2 ring-offset-white;
}

/* High contrast mode support */
@media (prefers-contrast: high) {
    .btn {
        @apply border-2 border-current;
    }
}

/* Reduced motion support */
@media (prefers-reduced-motion: reduce) {
    * {
        animation-duration: 0.01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: 0.01ms !important;
    }
}
```

### 3. Performance Monitoring
```php
// ✅ Theme performance monitoring
class ThemePerformanceMonitor
{
    public function measureLoadTime(string $theme): array
    {
        $start = microtime(true);

        // Simulate theme loading
        app(ThemeManager::class)->setTheme($theme);

        $loadTime = (microtime(true) - $start) * 1000;

        return [
            'theme' => $theme,
            'load_time_ms' => round($loadTime, 2),
            'css_size_kb' => $this->getCSSSize($theme),
            'js_size_kb' => $this->getJSSize($theme),
            'total_requests' => $this->getRequestCount($theme),
            'performance_score' => $this->calculatePerformanceScore($theme)
        ];
    }

    private function calculatePerformanceScore(string $theme): int
    {
        // Scoring based on size, load time, etc.
        $cssSize = $this->getCSSSize($theme);
        $jsSize = $this->getJSSize($theme);

        $score = 100;

        // Penalize large assets
        if ($cssSize > 100) $score -= 10; // > 100KB CSS
        if ($jsSize > 200) $score -= 15;   // > 200KB JS

        return max(0, $score);
    }
}
```

## 📊 Nuovi Temi da Implementare

### 1. Healthcare Theme (Two)
```javascript
// ✅ themes/two/tailwind.config.js
module.exports = {
    theme: {
        extend: {
            colors: {
                primary: {
                    // Medical green palette
                    500: '#10b981', // Emerald
                },
                medical: {
                    emergency: '#ef4444',
                    warning: '#f59e0b',
                    success: '#10b981',
                    info: '#3b82f6',
                }
            },
            fontFamily: {
                sans: ['Source Sans Pro', 'sans-serif'], // More medical/professional
            }
        }
    }
}
```

### 2. Admin Dashboard Theme
```javascript
// ✅ themes/admin/tailwind.config.js
module.exports = {
    theme: {
        extend: {
            colors: {
                primary: {
                    // Professional blue-gray palette
                    500: '#6366f1', // Indigo
                },
                admin: {
                    sidebar: '#1f2937',
                    nav: '#374151',
                    content: '#f9fafb',
                }
            }
        }
    }
}
```

## 🎯 Metriche di Successo per Temi

### Performance Targets
- **CSS Bundle Size**: < 100KB dopo purge
- **JS Bundle Size**: < 200KB after minification
- **First Paint**: < 1.2 secondi
- **Largest Contentful Paint**: < 2.5 secondi
- **Cumulative Layout Shift**: < 0.1
- **Performance Score**: > 90/100

### User Experience Targets
- **Theme Switch Time**: < 300ms
- **Dark Mode Toggle**: < 200ms
- **Accessibility Score**: > 95/100
- **Mobile Lighthouse Score**: > 85/100
- **Cross-browser Compatibility**: 99%

### Development Efficiency
- **Theme Creation Time**: < 4 ore per nuovo tema
- **Component Reusability**: > 80%
- **CSS Maintainability**: Organized in modules
- **Documentation Coverage**: > 90%

---

*Documentazione aggiornata: $(date +%Y-%m-%d)*


---

## Fonte: `docs/transclass-rule.md`

# REGOLA CRITICA: Usa SEMPRE transClass() negli Enum

## Data: 2025-01-06

## ✅ CORRETTO - Implementazione Enum con TransTrait

```php
<?php

declare(strict_types=1);

namespace Modules\UI\Enums;

use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;
use Modules\Xot\Filament\Traits\TransTrait;

enum TableLayoutEnum: string implements HasColor, HasIcon, HasLabel
{
    use TransTrait;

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

    public function getIcon(): string
    {
        return $this->transClass(self::class, $this->value . '.icon');
    }

    public function getDescription(): string
    {
        return $this->transClass(self::class, $this->value . '.description');
    }

    public function getTooltip(): string
    {
        return $this->transClass(self::class, $this->value . '.tooltip');
    }

    public function getHelperText(): string
    {
        return $this->transClass(self::class, $this->value . '.helper_text');
    }
}
```

## ❌ ERRORE - Non fare mai questo

```php
// ❌ ERRORE - Non usare mai match() per traduzioni
public function getLabel(): string
{
    return match ($this) {
        self::LIST => __('ui::table-layout.list.label'),
        self::GRID => __('ui::table-layout.grid.label'),
    };
}

// ❌ ERRORE - Non hardcodare valori
public function getColor(): string
{
    return match ($this) {
        self::LIST => 'primary',
        self::GRID => 'secondary',
    };
}
```

## Perché questa Regola è Critica

### 1. Centralizzazione Traduzioni
- Tutte le traduzioni sono nei file `lang/`
- Facile manutenzione e aggiornamento
- Sincronizzazione automatica tra lingue

### 2. Type Safety
- Il `transClass()` gestisce automaticamente le traduzioni
- Controllo automatico delle traduzioni mancanti
- Struttura coerente per tutti gli enum

### 3. Performance
- Cache delle traduzioni ottimizzata
- Nessun overhead di match() per ogni chiamata
- Codice più pulito e manutenibile

### 4. Estensibilità
- Facile aggiungere nuove proprietà
- Struttura scalabile per enum complessi
- Pattern riutilizzabile

## Struttura Traduzioni Obbligatoria

### File: `Modules/UI/lang/it/table-layout.php`
```php
<?php

declare(strict_types=1);

return [
    'list' => [
        'label' => 'Lista',
        'description' => 'Visualizzazione a lista tradizionale',
        'tooltip' => 'Mostra elementi in formato lista',
        'helper_text' => 'Layout tradizionale con righe e colonne',
        'color' => 'primary',
        'icon' => 'heroicon-o-list-bullet',
    ],
    'grid' => [
        'label' => 'Griglia',
        'description' => 'Visualizzazione a griglia con card',
        'tooltip' => 'Mostra elementi in formato griglia',
        'helper_text' => 'Layout a griglia con card responsive',
        'color' => 'secondary',
        'icon' => 'heroicon-o-squares-2x2',
    ],
];
```

## Pattern Standard per Enum

### 1. Import TransTrait
```php
use Modules\Xot\Filament\Traits\TransTrait;

enum MyEnum: string implements HasColor, HasIcon, HasLabel
{
    use TransTrait;

    case VALUE1 = 'value1';
    case VALUE2 = 'value2';
}
```

### 2. Metodi Standard
```php
public function getLabel(): string
{
    return $this->transClass(self::class, $this->value . '.label');
}

public function getColor(): string
{
    return $this->transClass(self::class, $this->value . '.color');
}

public function getIcon(): string
{
    return $this->transClass(self::class, $this->value . '.icon');
}

public function getDescription(): string
{
    return $this->transClass(self::class, $this->value . '.description');
}

public function getTooltip(): string
{
    return $this->transClass(self::class, $this->value . '.tooltip');
}

public function getHelperText(): string
{
    return $this->transClass(self::class, $this->value . '.helper_text');
}
```

### 3. Struttura Traduzioni
```php
// File: Modules/ModuleName/lang/it/enum_name.php
return [
    'value1' => [
        'label' => 'Etichetta 1',
        'description' => 'Descrizione 1',
        'tooltip' => 'Tooltip 1',
        'helper_text' => 'Helper text 1',
        'color' => 'primary',
        'icon' => 'heroicon-o-icon1',
    ],
    'value2' => [
        'label' => 'Etichetta 2',
        'description' => 'Descrizione 2',
        'tooltip' => 'Tooltip 2',
        'helper_text' => 'Helper text 2',
        'color' => 'secondary',
        'icon' => 'heroicon-o-icon2',
    ],
];
```

## Checklist Pre-Implementazione

Prima di creare un nuovo Enum:

- [ ] Importare `TransTrait`
- [ ] Implementare tutti i metodi standard con `transClass()`
- [ ] Creare file traduzioni in `lang/it/`, `lang/en/`, `lang/de/`
- [ ] Struttura espansa completa per ogni valore
- [ ] Sincronizzazione IT/EN/DE
- [ ] Testare traduzioni in ambiente di sviluppo

## Esempi di Errori Comuni

### ❌ ERRORE - Match per traduzioni
```php
public function getLabel(): string
{
    return match ($this) {
        self::LIST => __('ui::table-layout.list.label'),
        self::GRID => __('ui::table-layout.grid.label'),
    };
}
```

### ✅ CORRETTO - transClass()
```php
public function getLabel(): string
{
    return $this->transClass(self::class, $this->value . '.label');
}
```

### ❌ ERRORE - Valori hardcoded
```php
public function getColor(): string
{
    return match ($this) {
        self::LIST => 'primary',
        self::GRID => 'secondary',
    };
}
```

### ✅ CORRETTO - transClass()
```php
public function getColor(): string
{
    return $this->transClass(self::class, $this->value . '.color');
}
```

## Verifica Automatica

### PHPStan Rule (Ideale)
```php
// Regola PHPStan per rilevare match() in enum
// Implementare in phpstan.neon
rules:
    - rule: Never use match() for translations in enums
```

### Code Review Checklist
- [ ] TransTrait importato
- [ ] Tutti i metodi usano `transClass()`
- [ ] Nessun `match()` per traduzioni
- [ ] Traduzioni implementate in tutte le lingue
- [ ] Struttura espansa completa

## Penalità per Violazioni

### Livello 1 - Warning
- Commento nel code review
- Richiesta di correzione

### Livello 2 - Blocco
- Blocco del merge
- Correzione obbligatoria

### Livello 3 - Sanzione
- Documentazione della violazione
- Training obbligatorio

## Collegamenti

- [Translation Standards](../../../docs/translation_standards.md)
- [Filament Best Practices](../../../docs/filament_best_practices.md)
- [TransTrait Documentation](../../Xot/docs/trans_trait_usage.md)

## Memoria Permanente

**RICORDA SEMPRE**:
- SEMPRE `TransTrait` negli enum
- SEMPRE `transClass()` per traduzioni
- MAI `match()` per traduzioni
- SEMPRE struttura espansa nelle traduzioni
- SEMPRE sincronizzazione IT/EN/DE

*Ultimo aggiornamento: 2025-01-06*
# REGOLA CRITICA: Usa SEMPRE transClass() negli Enum

## Data: 2025-01-06

## ✅ CORRETTO - Implementazione Enum con TransTrait

```php
<?php

declare(strict_types=1);

namespace Modules\UI\Enums;

use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;
use Modules\Xot\Filament\Traits\TransTrait;

enum TableLayoutEnum: string implements HasColor, HasIcon, HasLabel
{
    use TransTrait;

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

    public function getIcon(): string
    {
        return $this->transClass(self::class, $this->value . '.icon');
    }

    public function getDescription(): string
    {
        return $this->transClass(self::class, $this->value . '.description');
    }

    public function getTooltip(): string
    {
        return $this->transClass(self::class, $this->value . '.tooltip');
    }

    public function getHelperText(): string
    {
        return $this->transClass(self::class, $this->value . '.helper_text');
    }
}
```

## ❌ ERRORE - Non fare mai questo

```php
// ❌ ERRORE - Non usare mai match() per traduzioni
public function getLabel(): string
{
    return match ($this) {
        self::LIST => __('ui::table-layout.list.label'),
        self::GRID => __('ui::table-layout.grid.label'),
    };
}

// ❌ ERRORE - Non hardcodare valori
public function getColor(): string
{
    return match ($this) {
        self::LIST => 'primary',
        self::GRID => 'secondary',
    };
}
```

## Perché questa Regola è Critica

### 1. Centralizzazione Traduzioni
- Tutte le traduzioni sono nei file `lang/`
- Facile manutenzione e aggiornamento
- Sincronizzazione automatica tra lingue

### 2. Type Safety
- Il `transClass()` gestisce automaticamente le traduzioni
- Controllo automatico delle traduzioni mancanti
- Struttura coerente per tutti gli enum

### 3. Performance
- Cache delle traduzioni ottimizzata
- Nessun overhead di match() per ogni chiamata
- Codice più pulito e manutenibile

### 4. Estensibilità
- Facile aggiungere nuove proprietà
- Struttura scalabile per enum complessi
- Pattern riutilizzabile

## Struttura Traduzioni Obbligatoria

### File: `Modules/UI/lang/it/table-layout.php`
```php
<?php

declare(strict_types=1);

return [
    'list' => [
        'label' => 'Lista',
        'description' => 'Visualizzazione a lista tradizionale',
        'tooltip' => 'Mostra elementi in formato lista',
        'helper_text' => 'Layout tradizionale con righe e colonne',
        'color' => 'primary',
        'icon' => 'heroicon-o-list-bullet',
    ],
    'grid' => [
        'label' => 'Griglia',
        'description' => 'Visualizzazione a griglia con card',
        'tooltip' => 'Mostra elementi in formato griglia',
        'helper_text' => 'Layout a griglia con card responsive',
        'color' => 'secondary',
        'icon' => 'heroicon-o-squares-2x2',
    ],
];
```

## Pattern Standard per Enum

### 1. Import TransTrait
```php
use Modules\Xot\Filament\Traits\TransTrait;

enum MyEnum: string implements HasColor, HasIcon, HasLabel
{
    use TransTrait;

    case VALUE1 = 'value1';
    case VALUE2 = 'value2';
}
```

### 2. Metodi Standard
```php
public function getLabel(): string
{
    return $this->transClass(self::class, $this->value . '.label');
}

public function getColor(): string
{
    return $this->transClass(self::class, $this->value . '.color');
}

public function getIcon(): string
{
    return $this->transClass(self::class, $this->value . '.icon');
}

public function getDescription(): string
{
    return $this->transClass(self::class, $this->value . '.description');
}

public function getTooltip(): string
{
    return $this->transClass(self::class, $this->value . '.tooltip');
}

public function getHelperText(): string
{
    return $this->transClass(self::class, $this->value . '.helper_text');
}
```

### 3. Struttura Traduzioni
```php
// File: Modules/ModuleName/lang/it/enum_name.php
return [
    'value1' => [
        'label' => 'Etichetta 1',
        'description' => 'Descrizione 1',
        'tooltip' => 'Tooltip 1',
        'helper_text' => 'Helper text 1',
        'color' => 'primary',
        'icon' => 'heroicon-o-icon1',
    ],
    'value2' => [
        'label' => 'Etichetta 2',
        'description' => 'Descrizione 2',
        'tooltip' => 'Tooltip 2',
        'helper_text' => 'Helper text 2',
        'color' => 'secondary',
        'icon' => 'heroicon-o-icon2',
    ],
];
```

## Checklist Pre-Implementazione

Prima di creare un nuovo Enum:

- [ ] Importare `TransTrait`
- [ ] Implementare tutti i metodi standard con `transClass()`
- [ ] Creare file traduzioni in `lang/it/`, `lang/en/`, `lang/de/`
- [ ] Struttura espansa completa per ogni valore
- [ ] Sincronizzazione IT/EN/DE
- [ ] Testare traduzioni in ambiente di sviluppo

## Esempi di Errori Comuni

### ❌ ERRORE - Match per traduzioni
```php
public function getLabel(): string
{
    return match ($this) {
        self::LIST => __('ui::table-layout.list.label'),
        self::GRID => __('ui::table-layout.grid.label'),
    };
}
```

### ✅ CORRETTO - transClass()
```php
public function getLabel(): string
{
    return $this->transClass(self::class, $this->value . '.label');
}
```

### ❌ ERRORE - Valori hardcoded
```php
public function getColor(): string
{
    return match ($this) {
        self::LIST => 'primary',
        self::GRID => 'secondary',
    };
}
```

### ✅ CORRETTO - transClass()
```php
public function getColor(): string
{
    return $this->transClass(self::class, $this->value . '.color');
}
```

## Verifica Automatica

### PHPStan Rule (Ideale)
```php
// Regola PHPStan per rilevare match() in enum
// Implementare in phpstan.neon
rules:
    - rule: Never use match() for translations in enums
```

### Code Review Checklist
- [ ] TransTrait importato
- [ ] Tutti i metodi usano `transClass()`
- [ ] Nessun `match()` per traduzioni
- [ ] Traduzioni implementate in tutte le lingue
- [ ] Struttura espansa completa

## Penalità per Violazioni

### Livello 1 - Warning
- Commento nel code review
- Richiesta di correzione

### Livello 2 - Blocco
- Blocco del merge
- Correzione obbligatoria

### Livello 3 - Sanzione
- Documentazione della violazione
- Training obbligatorio

## Collegamenti

- [Translation Standards](../../../docs/translation_standards.md)
- [Filament Best Practices](../../../docs/filament_best_practices.md)
- [TransTrait Documentation](../../Xot/docs/trans_trait_usage.md)

## Memoria Permanente

**RICORDA SEMPRE**:
- SEMPRE `TransTrait` negli enum
- SEMPRE `transClass()` per traduzioni
- MAI `match()` per traduzioni
- SEMPRE struttura espansa nelle traduzioni
- SEMPRE sincronizzazione IT/EN/DE

*Ultimo aggiornamento: 2025-01-06*


---

## Fonte: `docs/translations-update-january-2026.md`

# Aggiornamento Traduzioni Modulo UI - Gennaio 2026

## Data Intervento
**2026-01-22** - Sistemazione traduzioni secondo regole DRY + KISS

## Traduzioni Aggiunte

### 1. `table_layout.actions.toggle.label`

**Problema**: La traduzione `ui::table_layout.actions.toggle.label` era mancante in alcune lingue.

**Soluzione**: Aggiunta la sezione `actions.toggle.label` mancante in tutte le lingue.

**Lingue aggiornate**:
- ✅ Italiano (it) - già presente
- ✅ Inglese (en) - già presente
- ✅ Spagnolo (es) - già presente
- ✅ Francese (fr) - già presente
- ✅ Tedesco (de) - già presente
- ✅ Portoghese Brasile (pt_BR) - già presente
- ✅ Portoghese Portogallo (pt_PT) - **AGGIUNTA**
- ✅ Arabo (ar) - **AGGIUNTA**
- ✅ Olandese (nl) - già presente
- ✅ Ceco (cs) - **AGGIUNTA**
- ✅ Russo (ru) - **AGGIUNTA**

**File modificati**:
- `lang/ar/table_layout_toggle_table.php`
- `lang/cs/table_layout_toggle_table.php`
- `lang/ru/table_layout_toggle_table.php`
- `lang/pt_PT/table_layout_toggle_table.php`

### 2. Miglioramenti Traduzioni Esistenti

**Aggiunto campo `help` mancante** in `fields.layout` per tutte le lingue:

- ✅ Italiano: "Scegli il tipo di layout più adatto per visualizzare i dati"
- ✅ Inglese: "Choose the most suitable layout type to display the data"
- ✅ Spagnolo: "Elija el tipo de diseño más adecuado para visualizar los datos"
- ✅ Francese: "Choisissez le type de disposition le plus adapté pour afficher les données"
- ✅ Tedesco: "Wählen Sie den am besten geeigneten Layout-Typ zur Anzeige der Daten"
- ✅ Portoghese Brasile: "Escolha o tipo de layout mais adequado para visualizar os dados"
- ✅ Portoghese Portogallo: "Escolha o tipo de layout adequado para visualizar os dados"
- ✅ Arabo: "اختر نوع التخطيط المناسب لعرض البيانات"
- ✅ Olandese: "Kies het meest geschikte indelingstype om de gegevens weer te geven"
- ✅ Ceco: "Vyberte vhodný typ rozložení pro zobrazení dat"
- ✅ Russo: "Выберите подходящий тип макета для отображения данных"

### 3. Traduzioni `icon_state.messages`

**Problema**: Le traduzioni `icon_state.messages.*` erano mancanti in tutte le lingue.

**Soluzione**: Aggiunta la sezione `messages` completa in tutti i file `icon_state.php`.

**Traduzioni aggiunte**:
- `invalid_state_instance` - Istanza di stato non valida
- `record_not_found` - Record non trovato
- `transition_completed.title` - Transizione completata
- `transition_completed.body` - La transizione di stato è stata completata con successo
- `transition_error.title` - Errore durante la transizione

**File creati/modificati**:
- `lang/it/icon_state.php` - **AGGIUNTA sezione messages**
- `lang/en/icon_state.php` - **AGGIUNTA sezione messages**
- `lang/de/icon_state.php` - **AGGIUNTA sezione messages**
- `lang/es/icon_state.php` - **CREATO file completo**
- `lang/fr/icon_state.php` - **CREATO file completo**
- `lang/pt_BR/icon_state.php` - **CREATO file completo**
- `lang/pt_PT/icon_state.php` - **CREATO file completo**
- `lang/ar/icon_state.php` - **CREATO file completo**
- `lang/nl/icon_state.php` - **CREATO file completo**
- `lang/cs/icon_state.php` - **CREATO file completo**
- `lang/ru/icon_state.php` - **CREATO file completo**

### 4. Traduzioni `actions.test_action` e `actions.prova`

**Problema**: Le traduzioni `actions.test_action` e `actions.prova` erano mancanti in tutte le lingue tranne l'italiano.

**Soluzione**: Creati i file `actions.php` mancanti in tutte le lingue.

**Traduzioni aggiunte**:
- `confirm` - Conferma
- `cancel` - Annulla
- `test_action.title` - Azione di Test
- `test_action.body` - Questo è un messaggio di test per il record con ID: :id
- `prova.title` - Prova
- `prova.body` - Questo è un messaggio di prova per il record con ID: :id

**File creati**:
- `lang/en/actions.php` - **CREATO**
- `lang/es/actions.php` - **CREATO**
- `lang/fr/actions.php` - **CREATO**
- `lang/de/actions.php` - **CREATO**
- `lang/pt_BR/actions.php` - **CREATO**
- `lang/pt_PT/actions.php` - **CREATO**
- `lang/ar/actions.php` - **CREATO**
- `lang/nl/actions.php` - **CREATO**
- `lang/cs/actions.php` - **CREATO**
- `lang/ru/actions.php` - **CREATO**

**File modificati**:
- `lang/it/actions.php` - **AGGIUNTE traduzioni test_action e prova**

## Regole Applicate

### DRY (Don't Repeat Yourself)
- Eliminata duplicazione di chiavi non tradotte
- Raggruppamento logico per coerenza
- Struttura espansa completa per tutti i campi

### KISS (Keep It Simple, Stupid)
- Traduzioni dirette e chiare
- Nomi descrittivi e intuitivi
- Struttura semplice e leggibile

### Struttura Espansa Obbligatoria
Tutte le traduzioni seguono la struttura espansa:
```php
'field_name' => [
    'label' => 'Label',
    'placeholder' => 'Placeholder',
    'tooltip' => 'Tooltip',
    'help' => 'Help text',
],
```

## Validazione

- ✅ PHPStan Level 10: Nessun errore
- ✅ Tutti i file di traduzione presenti in tutte le lingue
- ✅ Struttura espansa completa per tutti i campi
- ✅ Traduzioni appropriate e localizzate

## Benefici Ottenuti

1. **Completezza**: Tutte le traduzioni necessarie presenti in tutte le lingue
2. **Coerenza**: Struttura uniforme tra tutte le lingue
3. **Manutenibilità**: Eliminazione di chiavi hardcoded
4. **Standard Compliance**: Rispetto delle regole di traduzione Laraxot

## Collegamenti

- [Laraxot Translation Philosophy](../../Xot/docs/translation-philosophy.md)
- [Translation Standards](../../Xot/docs/translation-standards.md)
- [UI Module Documentation](../README.md)

*Intervento completato il: 2026-01-22*
*Conforme alle regole DRY + KISS*


---

## Fonte: `docs/translations.md`

# Traduzioni del Modulo UI

## Collegamenti

- [Modulo Lang](../../Lang/docs/module_lang.md) - Documentazione principale sulle traduzioni
- [Regole Generali Traduzioni](../../Xot/docs/translations.md)

## Struttura

```
Modules/UI/
└── lang/
    ├── it/
    │   └── ui.php
    └── en/
        └── ui.php
```

## Contenuto

Il file `ui.php` contiene le traduzioni per:
- Componenti base
- Widget
- Layout
- Temi
- Stili
- Icone
- Messaggi di sistema
- Errori
- Avvisi

## Esempi

```php
return [
    'components' => [
        'button' => [
            'label' => 'Pulsante',
            'tooltip' => 'Clicca per eseguire un\'azione'
        ],
        'input' => [
            'label' => 'Campo di input',
            'tooltip' => 'Inserisci il testo'
        ]
    ],
    'messages' => [
        'success' => 'Operazione completata con successo',
        'error' => 'Si è verificato un errore',
        'warning' => 'Attenzione'
    ]
];
```
## Collegamenti tra versioni di translations.md
* [translations.md](../../../Chart/docs/translations.md)
* [translations.md](../../../Reporting/docs/translations.md)
* [translations.md](../../../Gdpr/docs/translations.md)
* [translations.md](../../../Notify/docs/translations.md)
* [translations.md](../../../Xot/docs/roadmap/lang/translations.md)
* [translations.md](../../../Xot/docs/translations.md)
* [translations.md](../../../Dental/docs/translations.md)
* [translations.md](../../../User/docs/translations.md)
* [translations.md](../../../UI/docs/translations.md)
* [translations.md](../../../Lang/docs/packages/translations.md)
* [translations.md](../../../Lang/docs/translations.md)
* [translations.md](../../../Job/docs/translations.md)
* [translations.md](../../../Media/docs/translations.md)
* [translations.md](../../../Tenant/docs/translations.md)
* [translations.md](../../../Activity/docs/translations.md)
* [translations.md](../../../Patient/docs/translations.md)
* [translations.md](../../../Cms/docs/translations.md)
