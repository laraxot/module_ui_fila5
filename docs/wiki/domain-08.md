# domain-08

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/group-column-fix.md`

# GroupColumn Fix - Risoluzione Errore "Column not mounted to table"

## Problema

Con `GroupColumn` alcuni valori risultano vuoti quando le colonne figlio puntano a relazioni o attributi annidati (es. `valutatore.nome_diri`). In questi casi la tabella non mostra nulla, anche se la stessa colonna funziona quando usata come `TextColumn` standard.

## Causa Tecnica

### Perché `$field->getState()` non funziona

Le colonne figlio nel `GroupColumn` **non sono montate alla tabella Filament**. In Filament, per far funzionare `getState()` su una colonna, questa deve essere:

1. Montata alla tabella (`$column->table($this->getTable())`)
2. Configurata con il record corrente (`$column->record($record)`)

Nel `GroupColumn` le colonne sono semplicemente memorizzate in un array `$schema`, ma non vengono mai preparate per essere usate con il record corrente. Questo significa che `$field->getState()` restituisce sempre `null`.

### La view originale

```php
// ❌ Non risolve la dot notation
$value = $record->{$name} ?? null;
```

Con `$name = 'valutatore.nome_diri'`, questo cerca `$record->{'valutatore.nome_diri'}` che non esiste come proprietà diretta.

## Soluzione Implementata

### View aggiornata con fallback `data_get()`

La view ora usa un approccio a due livelli:

```php
@php
    $name = $field->getName();
    // 1. Prova getState() (non funziona per colonne non montate)
    $value = $field->getState();
    // 2. Fallback: data_get() risolve la dot notation
    if ($value === null) {
        $value = data_get($record, $name);
    }

    // Skip valori vuoti
    if (empty($value) && $value !== 0 && $value !== '0') {
        continue;
    }
@endphp
```

### Perché funziona

`data_get($record, 'valutatore.nome_diri')` attraversa le relazioni:
1. Accede a `$record->valutatore` (che è un oggetto relazione)
2. Poi accede a `->nome_diri` su quell'oggetto

## Requisito: Eager Loading

**IMPORTANTE**: Per funzionare, la relazione deve essere caricata. Assicurarsi che la query della tabella includa:

```php
// Nel Resource o nella List page
public static function getEloquentQuery(): Builder
{
    return parent::getEloquentQuery()
        ->with(['valutatore']); // ← Caricare la relazione
}
```

Senza eager loading, `data_get()` restituirà `null` perché la relazione non è caricata.

## Utilizzo

### Attributi diretti (sempre funziona)

```php
GroupColumn::make('lavoratore')->schema([
    TextColumn::make('matr'),
    TextColumn::make('cognome'),
    TextColumn::make('nome'),
])
```

### Attributi relazionali (richiede eager loading)

```php
GroupColumn::make('valutatore_info')->schema([
    TextColumn::make('valutatore.nome_diri'),
    TextColumn::make('valutatore.stabi_txt'),
])
```

## Alternative per Casi Complessi

### 1. Accessor piatto sul modello

Se il valore relazionale è usato frequentemente:

```php
// Nel Model
public function getNomeDiriAttribute(): ?string
{
    return $this->valutatore?->nome_diri;
}
```

Poi usare direttamente:

```php
TextColumn::make('nome_diri') // ← Senza dot notation
```

### 2. TextColumn standard fuori da GroupColumn

Per campi relazionali singoli, usare TextColumn direttamente (Filament gestisce automaticamente la dot notation):

```php
TextColumn::make('valutatore.nome_diri') // ← Fuori da GroupColumn
```

## Test

I test verificano:
- L'inizializzazione corretta dello schema
- La gestione di schemi vuoti
- Il percorso corretto della view
- La risoluzione della dot notation con `data_get()`

**File test**: `Modules/UI/tests/Feature/GroupColumnTest.php`

## File Coinvolti

- `Modules/UI/app/Filament/Tables/Columns/GroupColumn.php` - Classe colonna
- `Modules/UI/resources/views/filament/tables/columns/group.blade.php` - View con fix
- `Modules/UI/tests/Feature/GroupColumnTest.php` - Test

## Collegamenti

- [Custom Columns (Ptv)](../../Ptv/docs/custom-columns.md)
- [Common Errors (Theme One)](../../../Themes/One/docs/common-errors.md)


---

## Fonte: `docs/groupcolumn-relationship-resolution-analysis.md`

# GroupColumn Relationship Resolution - Analisi Tecnica Dettagliata

## Problema Identificato

Il `TextColumn::make('valutatore.nome_diri')` funziona correttamente in `ListCondizioniLavoroAdms` ma non quando usato all'interno di `GroupColumn` del modulo UI.

## Analisi del Codice Sorgente

### 1. TextColumn Standard - Come Funziona

Il `TextColumn` di Filament utilizza il trait `HasCellState` che implementa il metodo `getStateFromRecord()`:

```php
// Da vendor/filament/support/src/Concerns/HasCellState.php:107-164
public function getStateFromRecord(): mixed
{
    $record = $this->getRecord();

    if ($record instanceof Model) {
        $relationship = $this->getRelationship($record);

        if ($relationship) {
            // Gestione relazioni complesse...
        }
    }

    $name = $this->getName();
    
    // RIGA CHIAVE: Usa data_get() per risolvere la dot notation
    return data_get($record, $name);
}
```

La funzione `data_get()` di Laravel è quella che permette di risolvere `valutatore.nome_diri` navigando le relazioni Eloquent.

### 2. GroupColumn - Implementazione Attuale

Nel file `Modules/UI/resources/views/filament/tables/columns/group.blade.php`:

```php
@foreach ($fields as $field)
    @php
        $name = $field->getName();
        $value = $field->getState();  // RIGA 24
        if ($value === null) {
            $value = data_get($record, $name);  // RIGA 26 - Fallback
        }
    @endphp
@endforeach
```

### 3. Il Problema Principale

Il problema è che `$field->getState()` nel contesto di GroupColumn non ha accesso corretto al record o al contesto della tabella. Quando `TextColumn` è usato direttamente nella tabella, ha accesso a:

- `$this->getRecord()` - Restituisce il record Eloquent corretto
- Contesto della tabella con tutte le relazioni caricate

Quando è usato in GroupColumn, il contesto potrebbe essere incompleto o il record potrebbe non essere impostato correttamente.

## Soluzione Proposta

### Soluzione 1: Fix del GroupColumn (Consigliata)

Modificare il blade template di GroupColumn per usare sempre `data_get()`:

```php
@foreach ($fields as $field)
    @php
        $name = $field->getName();
        
        // Prova con getState() ma fallback sempre a data_get
        $value = $field->getState();
        if ($value === null || $value === '') {
            $value = data_get($record, $name);
        }
        
        // Assicurati che il valore sia formattato correttamente
        if (is_object($value) && method_exists($value, '__toString')) {
            $value = (string) $value;
        }
    @endphp
@endforeach
```

### Soluzione 2: Fix a Livello di Column

Estendere `GroupColumn` per usare il trait corretto:

```php
// In Modules/UI/app/Filament/Tables/Columns/GroupColumn.php
use Filament\Support\Concerns\HasCellState;

class GroupColumn extends Column
{
    use HasCellState; // Aggiungi questo trait
    
    // ... resto del codice
    
    public function getState(): mixed
    {
        // Forza l'uso di data_get per tutti i campi figli
        return data_get($this->getRecord(), $this->getName());
    }
}
```

### Soluzione 3: Workaround con Closure (Immediata)

Per soluzioni immediate, usare le closure come descritto nella documentazione esistente:

```php
GroupColumn::make('valutatore_info')->schema([
    TextColumn::make('nome_valutatore')
        ->state(function (Model $record): ?string {
            return $record->valutatore?->nome_diri;
        }),
])
```

## Raccomandazione

La **Soluzione 1** è la raccomandata perché:
1. Non richiede modifiche al codice esistente che usa GroupColumn
2. Mantiene la compatibilità con tutti i tipi di colonna
3. È la soluzione più robusta e a prova di futuro

## Test da Eseguire

Per verificare che la soluzione funzioni correttamente:

```php
// Test case da aggiungere a Modules/UI/tests/
public function test_group_column_resolves_relationships()
{
    $record = SomeModel::factory()
        ->has(Valutatore::factory(['nome_diri' => 'Test Valutatore']))
        ->create();
    
    $column = GroupColumn::make('info')->schema([
        TextColumn::make('valutatore.nome_diri')
    ]);
    
    // Questo dovrebbe restituire 'Test Valutatore'
    $state = $column->getState();
    $this->assertEquals('Test Valutatore', $state);
}
```

## Conclusione

Il problema è un mismatch tra come TextColumn risolve le relazioni e come GroupColumn gestisce il contesto dei record. La soluzione è garantire che GroupColumn usi sempre `data_get()` per risolvere i nomi dei campi, proprio come fa TextColumn nel contesto standard.

---

## Fonte: `docs/groupcolumn.md`

# GroupColumn Documentation

## Overview

The `GroupColumn` is a custom Filament table column component that allows you to group multiple fields together in a single table cell. It's particularly useful for displaying related information compactly.

## Key Features

### 1. **Dot Notation Support** ✅
The GroupColumn now supports Laravel's dot notation for accessing relationship data:
```php
TextColumn::make('valutatore.nome_diri')  // Works correctly!
TextColumn::make('user.profile.name')     // Works correctly!
```

### 2. **Automatic Label Translation**
Labels are automatically resolved using:
- Explicit label set on the column
- Translation files (`ui::table.columns.{field_name}.label`)
- Auto-generated from field name (snake_case → Title Case)

### 3. **Empty Value Handling**
Empty values are automatically skipped to save visual space, except for:
- `0` (zero)
- `'0'` (string zero)

## Implementation Details

### The Fix for Dot Notation
**Problem:** Originally, GroupColumn could only access direct model attributes using `$record->{$name}`.

**Solution:** The view now uses Laravel's `data_get()` function as fallback:
```php
$value = $field->getState();
if ($value === null) {
    $value = data_get($record, $name); // Supports dot notation
}
```

### View Structure
The GroupColumn renders as a flex container with each field on a new line:
```blade
<div class="fi-ta-icon flex flex-wrap gap-1.5 flex-col px-3 py-4">
    @foreach ($fields as $field)
        {{ $label }}: {{ $value }}<br/>
    @endforeach
</div>
```

## Usage Examples

### Basic Usage
```php
use Modules\UI\Filament\Tables\Columns\GroupColumn;
use Filament\Tables\Columns\TextColumn;

GroupColumn::make('worker_info')
    ->schema([
        TextColumn::make('name'),
        TextColumn::make('email'),
        TextColumn::make('phone'),
    ]);
```

### With Relationships (Dot Notation)
```php
GroupColumn::make('evaluator_info')
    ->schema([
        TextColumn::make('valutatore.nome_diri')
            ->label('Valutatore'),
        TextColumn::make('valutatore.email')
            ->label('Email'),
    ]);
```

### Custom Column Classes
You can extend GroupColumn to create reusable column components:

```php
class ValutatoreColumn extends GroupColumn
{
    protected function setUp(): void
    {
        parent::setUp();
        
        $this->schema([
            TextColumn::make('valutatore.nome_diri')
                ->label('Nome Valutatore')
                ->searchable(),
            TextColumn::make('valutatore.nome_diri_plus')
                ->label('Nome Completo'),
        ])->searchable(['valutatore.nome_diri']);
    }
}
```

## Search Support

GroupColumn supports searchable fields across all its schema columns:

```php
GroupColumn::make('info')
    ->schema([
        TextColumn::make('name'),
        TextColumn::make('email'),
        TextColumn::make('department.name'), // Relationship field
    ])
    ->searchable(['name', 'email', 'department.name']);
```

## Performance Considerations

### Relationship Loading
For optimal performance, ensure relationships are loaded before displaying:
```php
// In your resource or query
Model::with('valutatore', 'department')->get();
```

### Memory Usage
The GroupColumn processes multiple fields but remains memory-efficient thanks to:
- Lazy loading of field states
- Skipping empty values
- Efficient Laravel data_get() usage

## Troubleshooting

### Dot Notation Not Working
**Issue:** `valutatore.nome_diri` shows as blank
**Solution:** Ensure the relationship is loaded in your query:
```php
$records = Model::with('valutatore')->get();
```

### Fields Not Showing
**Issue:** Some fields don't appear in the column
**Solution:** Check that fields have non-empty values. Empty strings/null values are skipped automatically.

### Labels Not Translating
**Issue:** Field labels show as raw field names
**Solution:** Add translations to `ui/lang/it/table/columns.php`:
```php
return [
    'valutatore_nome_diri' => [
        'label' => 'Nome Valutatore',
    ],
];
```

## Available Methods

| Method | Description |
|--------|-------------|
| `schema(array $columns)` | Set the column schema |
| `getFields()` | Get configured fields |
| `searchable(array $fields)` | Set searchable fields |
| `label(string $label)` | Set column label |

## Best Practices

1. **Always preload relationships** used in dot notation
2. **Use specific field names** for better searchability
3. **Provide translation keys** for better UX
4. **Test with null relationships** to ensure graceful degradation
5. **Keep schemas small** to avoid cluttered displays

---

## Fonte: `docs/html2pdf/advanced.md`

# Funzionalità Avanzate

Questa sezione copre funzionalità avanzate come la generazione di codici a barre, QR code, la creazione di segnalibri (bookmark), indici e altri metodi utili della libreria.

**Menu di Navigazione:**
*   [Panoramica e Installazione](domain-08.md)
*   [Utilizzo Base e Layout](domain-08.md)
*   [Guida agli Stili](domain-08.md)
*   [Integrazione con Laravel e Best Practices](domain-08.md)
*   [Configurazione della Sicurezza](domain-08.md)

---

## 📋 Codici a Barre e QR Code

### Barcode
Html2Pdf può generare diversi tipi di codici a barre direttamente nel PDF.

```html
<barcode type="C39" value="HTML2PDF" style="width: 40mm; height: 10mm; color: #000;"></barcode>
```

#### Tipi di Barcode Supportati
| Tipo | Descrizione |
|---|---|
| C39 | Code 39 |
| C128 | Code 128 |
| EAN13 | EAN-13 (richiede 12 cifre) |
| UPC-A | UPC-A (richiede 11 cifre) |
| ... e altri | (Vedi documentazione TCPDF) |

### QR Code
È possibile generare QR code per URL, testi o altri dati.

```html
<qrcode value="https://html2pdf.fr/" ec="H" style="width: 20mm; border: none;"></qrcode>
```

#### Attributi `qrcode`
- `value`: Il contenuto da codificare.
- `ec`: Livello di correzione d'errore (L, M, Q, H). `H` è il più alto.
- `style`: Per definire dimensioni, bordi, etc.

---

## 🔖 Segnalibri e Indice

### Creare Segnalibri (Bookmark)
I segnalibri creano un sommario navigabile nel lettore PDF.

```html
<bookmark title="Capitolo 1" level="0"></bookmark>
<h1>Capitolo 1</h1>
<p>Contenuto del capitolo 1...</p>

<bookmark title="Sezione 1.1" level="1"></bookmark>
<h2>Sezione 1.1</h2>
<p>Contenuto della sezione 1.1...</p>
```
L'attributo `level` definisce il livello di annidamento nell'indice.

### Generazione Automatica di un Indice
È possibile inserire un indice generato automaticamente basato sui segnalibri creati.

```html
<!-- Inserisci questo tag dove vuoi che appaia l'indice -->
<bookmarkcreate title="Indice Documento" />

<!-- I segnalibri successivi verranno aggiunti all'indice -->
<bookmark title="Introduzione" level="0"></bookmark>
<h1>Introduzione</h1>
```

---

## ⚙️ Metodi Utili della Classe `Html2Pdf`

### Modalità Debug
Attiva una modalità che mostra gli errori di parsing HTML in modo dettagliato.
```php
$html2pdf = new Html2Pdf();
$html2pdf->setModeDebug();
```

### Gestione delle Immagini
```php
// Disabilita il controllo sull'esistenza delle immagini (utile per test)
$html2pdf->setTestIsImage(false);

// Imposta un'immagine di fallback se un'immagine non viene trovata
$html2pdf->setFallbackImage('/path/to/fallback.png');
```

### Controllo Contenuto Tabelle
Per impostazione predefinita, Html2Pdf verifica che il contenuto di una cella `<td>` non superi una pagina. Questo può essere disabilitato, ma con cautela.
```php
// Disabilita il controllo (può causare problemi di layout)
$html2pdf->setTestTdInOnePage(false);
```

### Aggiungere Font Personalizzati
È possibile aggiungere e utilizzare font TrueType (.ttf) personalizzati.
```php
// Aggiunge un nuovo font
$html2pdf->addFont('MyCustomFont', '', '/path/to/myfont.ttf');

// Imposta il font come predefinito per il documento
$html2pdf->setDefaultFont('MyCustomFont');
```
Ora puoi usare `font-family: MyCustomFont;` nel tuo CSS inline.

### Impostare il Titolo del Documento
Imposta il titolo visibile nelle proprietà del file PDF.
```php
$html2pdf->pdf->SetTitle('Il Mio Bel Documento');
```


---

## Fonte: `docs/html2pdf/index.md`

# Html2Pdf - Panoramica e Installazione

Questa sezione fornisce una panoramica generale della libreria Html2Pdf, le novità dell'ultima versione, le istruzioni per l'installazione e l'architettura di integrazione nel progetto.

**Menu di Navigazione:**
*   [Utilizzo Base e Layout](domain-08.md)
*   [Guida agli Stili](domain-08.md)
*   [Funzionalità Avanzate](domain-08.md)
*   [Integrazione con Laravel e Best Practices](domain-08.md)
*   [Configurazione della Sicurezza](domain-08.md)

---

## 📋 Panoramica

**Html2Pdf** è una libreria PHP per convertire HTML in PDF, utilizzata in Laraxot/PTVX per generare documenti PDF da template Blade. Basata su TCPDF, supporta PHP 7.2-8.4.

**Repository:** https://github.com/spipu/html2pdf
**Versione utilizzata:** ^5.2 → **Aggiornato a 5.3.3** (Giugno 2025)
**Licenza:** OSL-3.0

---

## 🆕 **Novità Versione 5.3.x (2025)**

### 🔒 **Security Service Avanzato**
Html2Pdf 5.3+ include un [servizio di sicurezza](domain-08.md) configurabile per proteggere da accessi non autorizzati.

### 📝 **Supporto Readonly Attributes**
Nuovo supporto per attributi `readonly` negli elementi input e textarea.

### 📄 **Classe html2pdf-same-page**
Previene la divisione di tabelle tra pagine multiple.

### 🎨 **CSS con Variabili di Pagina**
Utilizzo di `[[page_cu]]` nei nomi delle classi CSS.

### 🏷️ **Nuovi Tag HTML Supportati**
- `<strike>` - Testo barrato
- `<figure>` - Contenitori di figure

### 🔧 **Miglioramenti Tecnici**
- **PHP 8.4 Full Support**
- **TCPDF Updated**
- **Performance e Memory Usage migliorati**

---

## 🚀 Installazione e Configurazione

### Composer Installation
```bash
composer require spipu/html2pdf
```

### Dipendenze Richieste
```json
{
    "require": {
        "php": ">=7.2",
        "spipu/html2pdf": "^5.2",
        "tecnickcom/tcpdf": "^6.6"
    }
}
```

### Estensioni PHP Necessarie
```ini
extension=gd
extension=mbstring
```

---

## 🏗️ Architettura nel Progetto

### Struttura di Integrazione
```
Modules/Xot/
├── app/
│   ├── Actions/
│   │   ├── Pdf/
│   │   │   ├── GetPdfContentByRecordAction.php    # PDF da record
│   │   │   ├── ContentPdfAction.php               # PDF da HTML/view
│   │   │   ├── StreamDownloadPdfAction.php        # Download diretto
│   │   │   └── Engine/
│   │   │       ├── SpipuPdfByHtmlAction.php       # Engine spipu
│   │   │       └── SpatiePdfByHtmlAction.php      # Engine spatie
│   └── Datas/
│       └── PdfData.php                            # DTO PDF
```

### Engine Supportati
```php
enum PdfEngineEnum
{
    case SPIPU;    // spipu/html2pdf (default)
    case SPATIE;   // spatie/laravel-pdf (alternative)
}
```


---

## Fonte: `docs/html2pdf/laravel.md`

# Integrazione con Laravel e Best Practices

Questa guida si concentra su come integrare e utilizzare `Html2Pdf` in un'applicazione Laravel, seguendo le best practice specifiche del progetto Laraxot.

**Menu di Navigazione:**
*   [Panoramica e Installazione](domain-08.md)
*   [Utilizzo Base e Layout](domain-08.md)
*   [Guida agli Stili](domain-08.md)
*   [Funzionalità Avanzate](domain-08.md)
*   [Configurazione della Sicurezza](domain-08.md)

---

## 🔗 Integrazione con Laravel

### Service Provider
È consigliabile registrare `Html2Pdf` nel container di servizi di Laravel per una facile dependency injection.

```php
// In un ServiceProvider, ad esempio PdfServiceProvider.php
public function register()
{
    $this->app->bind(Html2Pdf::class, function () {
        // Imposta qui la configurazione di default per tutto il progetto
        return new Html2Pdf('P', 'A4', 'it', true, 'UTF-8', [10, 15, 10, 15]);
    });
}
```

### Facade (Opzionale)
Se preferisci un accesso statico, puoi creare una Facade.

```php
// 1. Crea la classe Facade
// app/Facades/Pdf.php
namespace App\Facades;
use Illuminate\Support\Facades\Facade;
use Spipu\Html2Pdf\Html2Pdf;

class Pdf extends Facade
{
    protected static function getFacadeAccessor() { return Html2Pdf::class; }
}

// 2. Registra l'alias in config/app.php
'aliases' => Facade::defaultAliases()->merge([
    'Pdf' => App\Facades\Pdf::class,
])->toArray(),
```

---

## 🎯 Best Practices in Laraxot

### 1. Template Blade Puliti e Riusabili
Crea template Blade specifici per i PDF, separando la logica dalla presentazione.

```blade
{{-- resources/views/pdf/documento.blade.php --}}
<page backtop="15mm" backbottom="15mm" backleft="20mm" backright="20mm">
    <page_header>
        @include('pdf.partials.header')
    </page_header>
    <page_footer>
        @include('pdf.partials.footer')
    </page_footer>

    <h1 style="font-size: 18pt; text-align: center;">{{ $title }}</h1>

    <div style="margin: 10mm 0;">
        {!! $content !!}
    </div>
</page>
```

### 2. Gestione delle Immagini
Converti sempre le immagini in Base64 prima di passarle alla view per evitare problemi di path e permessi.

```php
// In un Controller o Action
public function generatePdf()
{
    $logoPath = public_path('images/logo.png');
    $logoBase64 = file_exists($logoPath)
        ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath))
        : null;

    $view = view('pdf.report', compact('logoBase64'))->render();
    // ... genera PDF
}
```

### 3. Test di Generazione PDF
Includi test automatici per verificare che i PDF vengano generati correttamente.

```php
/** @test */
public function it_generates_a_valid_pdf_document()
{
    // Prepara i dati per la view
    $data = ['title' => 'Test Report', 'content' => '<p>Test content</p>'];

    // Usa l'Action di progetto per generare il contenuto del PDF
    $pdfContent = app(ContentPdfAction::class)->execute(
        view: 'pdf.documento',
        data: $data
    );

    // Asserzioni base
    $this->assertIsString($pdfContent);
    $this->assertStringStartsWith('%PDF', $pdfContent); // Controlla l'header del file PDF
    $this->assertGreaterThan(1000, strlen($pdfContent)); // Controlla che il file non sia vuoto
}
```

### 4. Gestione dell'Output
Utilizza i diversi metodi di output in base al contesto.

```php
// Per il download diretto
$html2pdf->output('documento.pdf', 'D');

// Per salvare il file sul server
$html2pdf->output(storage_path('app/pdfs/documento.pdf'), 'F');

// Per allegarlo a una email
$pdfContent = $html2pdf->output(null, 'S');
Mail::to('user@example.com')->send(new ReportMail($pdfContent));
```

---

## 🚨 Troubleshooting Comune

### Errore: "Too many tag closures found for [style]"
**Causa:** Presenza di tag `<style>` nel codice HTML.
**Soluzione:** Rimuovi tutti i tag `<style>` e utilizza solo CSS inline (`style="..."`).

### Errore: Immagine non trovata o non visualizzata
**Causa:** Path errato o problemi di permessi del server web.
**Soluzione:** Usa immagini in formato Base64 embedded nell'HTML.

### Errore: HTML Parsing Exception / Tag non bilanciati
**Causa:** HTML malformato (es. `<div>` non chiuso, `<table>` senza `</table>`).
**Soluzione:** Assicurati che l'HTML sia valido e ben formato. Strumenti come `tidy` possono aiutare a identificare gli errori prima di passarlo a Html2Pdf.

### Problema: Il testo o una tabella vengono spezzati male tra le pagine
**Causa:** Contenuto troppo grande per rimanere in una singola pagina.
**Soluzione:** Usa il tag `<nobreak>` per forzare un blocco di contenuto a rimanere unito, oppure rivedi la struttura per renderla più flessibile.


---

## Fonte: `docs/html2pdf/security.md`

# Configurazione della Sicurezza

A partire dalla versione 5.3, `Html2Pdf` ha introdotto un `Security Service` per controllare l'accesso a risorse esterne (immagini, fogli di stile, etc.) e prevenire vulnerabilità.

**Menu di Navigazione:**
*   [Panoramica e Installazione](domain-08.md)
*   [Utilizzo Base e Layout](domain-08.md)
*   [Guida agli Stili](domain-08.md)
*   [Funzionalità Avanzate](domain-08.md)
*   [Integrazione con Laravel e Best Practices](domain-08.md)

---

## 🛡️ Security Service

Il servizio di sicurezza permette di definire policy per validare gli URI delle risorse esterne.

### Implementazione di una Policy di Sicurezza Personalizzata
È possibile creare una classe che implementa `Spipu\Html2Pdf\Security\SecurityInterface` per definire la propria logica di validazione.

```php
<?php
use Spipu\Html2Pdf\Security\SecurityInterface;

class LaraxotSecurityService implements SecurityInterface
{
    private array $allowedHosts = [];

    public function __construct()
    {
        // Definisci qui gli host considerati sicuri per il progetto
        $this->allowedHosts = [
            'cdn.laraxot.com',
            'images.ptvx.local',
            'fonts.googleapis.com',
        ];
    }

    public function isUriValid(string $uri): bool
    {
        $parsedUrl = parse_url($uri);
        if (!$parsedUrl) {
            return false;
        }

        // Permetti sempre gli URI di tipo 'data' (per immagini Base64)
        if (($parsedUrl['scheme'] ?? '') === 'data') {
            return true;
        }

        // Controlla che lo schema sia http o https
        if (!in_array($parsedUrl['scheme'] ?? '', ['http', 'https'])) {
            return false;
        }

        // Controlla che l'host sia nella whitelist
        $host = $parsedUrl['host'] ?? '';
        return $this->isHostAllowed($host);
    }

    public function isHostAllowed(string $host): bool
    {
        foreach ($this->allowedHosts as $allowedHost) {
            // Usa str_contains per permettere anche sottodomini se necessario
            if (str_contains($host, $allowedHost)) {
                return true;
            }
        }
        return false;
    }

    public function addAllowedHost(string $host): void
    {
        if (!in_array($host, $this->allowedHosts)) {
            $this->allowedHosts[] = $host;
        }
    }
}
```

### Applicare il Servizio di Sicurezza
Una volta creata la classe, puoi associarla all'istanza di `Html2Pdf`.

```php
// In un Service Provider o dove istanzi Html2Pdf
use Spipu\Html2Pdf\Html2Pdf;

$html2pdf = new Html2Pdf('P', 'A4', 'it');

// Applica il servizio di sicurezza personalizzato
$securityService = new LaraxotSecurityService();
$html2pdf->setSecurityService($securityService);
```

### Metodi del Security Service

#### Aggiungere un Host alla Whitelist
```php
// Aggiunge un host specifico dinamicamente
$html2pdf->getSecurityService()->addAllowedHost('special.trusted-site.com');
```

#### Disabilitare il Controllo (Sconsigliato)
Usare questa opzione solo se strettamente necessario e se si ha pieno controllo dell'HTML, poiché espone a rischi.
```php
// DISABILITA il controllo degli host (USA CON ESTREMA CAUTELA)
$html2pdf->getSecurityService()->disableCheckAllowedHosts();
```

---

## 🎯 Best Practices di Sicurezza

#### 1. Usa Whitelist Selettive
Sii il più specifico possibile con gli host consentiti. Evita wildcard ampie.
```php
// ✅ SICURO
$security->addAllowedHost('cdn.trusted-domain.com');

// ❌ RISCHIOSO
// Non c'è un supporto diretto per i wildcard, ma una logica permissiva
// in `isHostAllowed` potrebbe essere pericolosa.
```

#### 2. Privilegia Immagini in Base64
Il metodo più sicuro per includere immagini è tramite URI `data` (Base64), perché non richiede accessi a risorse esterne e viene validato automaticamente come sicuro.
```html
<!-- ✅ RACCOMANDATO -->
<img src="data:image/png;base64,{{ base64_encode($imageData) }}" />
```

#### 3. Sanitizza sempre l'HTML
Se l'HTML proviene da input dell'utente, è **obbligatorio** sanitizzarlo prima di passarlo a `Html2Pdf` per prevenire attacchi XSS o rotture del layout.
```php
// Esempio con una libreria di sanitizzazione
$sanitizedHtml = HtmlSanitizer::sanitize($userInput);

$html2pdf->writeHTML($sanitizedHtml);
```

#### 4. Logging dei Tentativi Falliti
È utile registrare i tentativi di accesso a URI non validi per monitorare potenziali abusi.
```php
// All'interno del metodo isUriValid
public function isUriValid(string $uri): bool
{
    // ... logica di validazione ...

    if (!$isValid) {
        Log::warning('Tentativo di accesso a URI non valido in Html2Pdf', ['uri' => $uri]);
        return false;
    }
    return true;
}
```


---

## Fonte: `docs/html2pdf/styling.md`

# Guida agli Stili, Tabelle e Immagini

Questa guida illustra come applicare stili CSS, creare layout con tabelle e gestire le immagini nei PDF generati con Html2Pdf.

**Menu di Navigazione:**
*   [Panoramica e Installazione](domain-08.md)
*   [Utilizzo Base e Layout](domain-08.md)
*   [Funzionalità Avanzate](domain-08.md)
*   [Integrazione con Laravel e Best Practices](domain-08.md)
*   [Configurazione della Sicurezza](domain-08.md)

---

## 🎨 Stili e CSS

Html2Pdf ha un supporto limitato per i CSS. La regola fondamentale è utilizzare **esclusivamente CSS inline** tramite l'attributo `style`. Tag `<style>` e fogli di stile esterni (`<link>`) non sono supportati.

#### ✅ CSS Inline Corretto
```html
<div style="font-family: Arial; font-size: 12pt; color: #333;">
    <h1 style="font-size: 18pt; text-align: center;">Titolo</h1>
    <p style="margin: 10pt 0;">Paragrafo con <strong style="font-weight: bold;">testo grassetto</strong></p>
</div>
```

#### ❌ Esempi di CSS Non Supportato
```html
<!-- NON FUNZIONA -->
<style>
    .title { font-size: 18pt; }
</style>
<link rel="stylesheet" href="styles.css">
```

### Proprietà CSS Principali

#### Testo e Font
```html
<p style="font-family: Arial; font-size: 12pt; font-weight: bold; font-style: italic; color: #FF0000; text-decoration: underline;">
    Testo formattato
</p>
```

#### Bordi e Sfondo
```html
<div style="border: 1px solid #000; background-color: #F0F0F0; padding: 5mm;">
    Contenuto con bordo e sfondo
</div>
```

#### Dimensioni e Allineamento
```html
<div style="width: 50%; text-align: right; margin: auto;">
    Contenuto allineato a destra, largo al 50%.
</div>
```

---

## 📊 Tabelle e Layout

Le tabelle HTML sono il metodo più affidabile per creare layout complessi e multi-colonna.

### Layout a Colonne con Tabelle
```html
<table style="width: 100%; border-collapse: collapse;">
    <thead>
        <tr style="background-color: #E0E0E0;">
            <th style="border: 1px solid #000; padding: 5pt; text-align: left;">Colonna 1</th>
            <th style="border: 1px solid #000; padding: 5pt; text-align: left;">Colonna 2</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td style="border: 1px solid #000; padding: 5pt;">Dato 1</td>
            <td style="border: 1px solid #000; padding: 5pt;">Dato 2</td>
        </tr>
    </tbody>
</table>
```

### Tabelle Nidificate per Layout Complessi
```html
<table style="width: 100%;">
    <tr>
        <td style="width: 50%; vertical-align: top;">
            <table style="width: 100%; border: 1px solid #000;">
                <tr><td>Tabella interna 1</td></tr>
            </table>
        </td>
        <td style="width: 50%; vertical-align: top;">
            <table style="width: 100%; border: 1px solid #000;">
                <tr><td>Tabella interna 2</td></tr>
            </table>
        </td>
    </tr>
</table>
```

---

## 🖼️ Immagini

### Formati Supportati
- **JPEG/JPG**
- **PNG** (con trasparenza)
- **GIF**
- **SVG** (supporto limitato, la conversione in Base64 è consigliata)

### Metodi di Inclusione

#### 1. Path Relativo al Filesystem
```html
<img src="./images/logo.png" style="width: 50mm;" />
```

#### 2. URL Assoluta (più lenta e richiede configurazione di sicurezza)
```html
<img src="https://example.com/logo.png" style="width: 50mm;" />
```

#### 3. Base64 Embedded (Raccomandato per performance e portabilità)
Questo metodo include l'immagine direttamente nel codice HTML, evitando richieste esterne.
```html
<img src="data:image/png;base64,iVBORw0KGgoAAAANS..." style="width: 50mm;" />
```

### Generazione Base64 da Laravel
È buona pratica convertire le immagini in Base64 prima di passarle alla view.

```php
// In un Controller o Action
$imagePath = public_path('images/logo.png');
$imageData = base64_encode(file_get_contents($imagePath));
$src = 'data:image/png;base64,' . $imageData;

// Passa la stringa $src alla view
return view('pdf.template', compact('src'));
```


---

## Fonte: `docs/html2pdf/usage.md`

# Utilizzo Base e Layout

Questa sezione descrive l'utilizzo di base della libreria, come istanziare la classe `Html2Pdf` e come gestire il layout delle pagine con i tag speciali.

**Menu di Navigazione:**
*   [Panoramica e Installazione](domain-08.md)
*   [Guida agli Stili](domain-08.md)
*   [Funzionalità Avanzate](domain-08.md)
*   [Integrazione con Laravel e Best Practices](domain-08.md)
*   [Configurazione della Sicurezza](domain-08.md)

---

## 🔧 Utilizzo Base

### Istanza Html2Pdf
```php
use Spipu\Html2Pdf\Html2Pdf;

$html2pdf = new Html2Pdf(
    orientation: 'P',              // P=Portrait, L=Landscape
    format: 'A4',                 // A4, Letter, Legal, A3, etc.
    lang: 'it',                   // Lingua per traduzioni
    unicode: true,                // Supporto Unicode
    encoding: 'UTF-8',            // Encoding
    margins: [10, 10, 10, 10]     // Margini [top, right, bottom, left] mm
);
```

### Generazione PDF Semplice
```php
use Spipu\Html2Pdf\Exception\Html2PdfException;
use Spipu\Html2Pdf\Exception\ExceptionFormatter;

try {
    $html2pdf = new Html2Pdf('P', 'A4', 'it');
    $html2pdf->writeHTML('<h1>Hello World</h1><p>Contenuto PDF</p>');
    $html2pdf->output('documento.pdf');
} catch (Html2PdfException $e) {
    $formatter = new ExceptionFormatter($e);
    echo $formatter->getHtmlMessage();
}
```

---

## 📄 Gestione Pagine e Layout

### Tag Speciali Html2Pdf

#### `<page>` - Controllo Pagina
Il tag `<page>` è il contenitore principale per ogni pagina del documento e permette di definirne le proprietà.

```html
<page backtop="10mm" backbottom="10mm" backleft="15mm" backright="15mm"
      orientation="P" format="A4">
    <page_header>
        <h1>Intestazione</h1>
    </page_header>

    <page_footer>
        <p>Pagina [[page_cu]] di [[page_nb]]</p>
    </page_footer>

    <h1>Contenuto Principale</h1>
    <p>Testo del documento...</p>
</page>
```

#### Attributi `<page>`
| Attributo | Default | Descrizione |
|-----------|---------|-------------|
| `backtop` | 0 | Margine superiore (mm, px, pt, %) |
| `backbottom` | 0 | Margine inferiore |
| `backleft` | 0 | Margine sinistro |
| `backright` | 0 | Margine destro |
| `orientation` | - | P=Portrait, L=Landscape |
| `format` | - | A4, Letter, Legal, A3, etc. |
| `pageset` | new | `old` riutilizza il layout della pagina precedente. |
| `pagegroup` | old | `new` crea un nuovo gruppo di pagine. |

#### `<page_header>` e `<page_footer>`
Questi tag definiscono contenuti che verranno ripetuti in cima e in fondo a ogni pagina.

```html
<page backtop="20mm" backbottom="20mm">
    <page_header>
        <table style="width: 100%;">
            <tr>
                <td style="width: 50%;">Logo Azienda</td>
                <td style="width: 50%; text-align: right;">Data: [[date_d/m/Y]]</td>
            </tr>
        </table>
    </page_header>

    <page_footer>
        <table style="width: 100%;">
            <tr>
                <td style="width: 50%;">Documento Confidenziale</td>
                <td style="width: 50%; text-align: right;">Pag. [[page_cu]]/[[page_nb]]</td>
            </tr>
        </table>
    </page_footer>

    <!-- Contenuto principale -->
</page>
```

#### `<nobreak>` - Evita Interruzioni Pagina
Il contenuto all'interno di questo tag non verrà spezzato tra due pagine.

```html
<nobreak>
    <h2>Sezione Importante</h2>
    <table>
        <tr><td>Riga 1</td></tr>
        <tr><td>Riga 2</td></tr>
        <!-- Questa sezione rimarrà unita -->
    </table>
</nobreak>
```


---

## Fonte: `docs/icon-state-column-business-logic.md`

# IconStateColumn business logic

 ## Obiettivo

 Garantire che la colonna `IconStateColumn`:

 - usi callback sicuri per icona/colore
 - configuri l'azione di cambio stato durante `setUp()`
 - usi traduzioni (niente stringhe hardcoded e niente `->label()`/`->tooltip()` manuali)

 ## Comportamento

 - **Render**: icon + color provengono dallo state object (`StateContract`).
 - **Cambio stato**: azione `change-state` con `form()` (schema Filament Forms) e transizione tramite Spatie Model States.
 - **Opzioni transizione**:
   - se lo stato è nullo, usa stati di default (se supportati dal record)
   - se lo stato esiste, propone solo stati transitionable (con fallback)
 - **Messaggio**: può essere richiesto in base alla classe dello stato di destinazione.
 - **Notifica**: usa `Notification::make()` con label tradotta `pub_theme::*_states.*.label`.

 ## Riferimenti

 - codice: `Modules/UI/app/Filament/Tables/Columns/IconStateColumn.php`
 - regola: [never-use-label-rule.md](domain-09.md)

**Business Logic:**
- Esegue la transizione utilizzando Spatie Model States
- Include messaggio opzionale nella transizione
- Notifica l'utente del successo dell'operazione
- Gestione errori implicita tramite Spatie

## Architettura e Pattern

### Design Patterns Utilizzati
1. **State Pattern**: Gestione degli stati tramite Spatie Model States
2. **Strategy Pattern**: Diversi comportamenti per diversi tipi di stato
3. **Observer Pattern**: Notifiche automatiche sui cambiamenti di stato
4. **Template Method**: Struttura fissa con variazioni per tipo di modello

### Integrazione con Filament
- Estende `IconColumn` mantenendo compatibilità
- Utilizza il sistema di azioni di Filament
- Integra form validation nativo
- Supporta notifiche toast

## Casi d'Uso Tipici

### 1. **Gestione Stati Utenti**
- Attivo/Inattivo/Sospeso
- Approvazione registrazioni
- Processo di onboarding

### 2. **Workflow Documenti**
- Bozza → In Revisione → Approvato → Pubblicato
- Con messaggi di motivazione per rifiuti

### 3. **Stati Ordini E-commerce**
- Nuovo → Confermato → In Preparazione → Spedito → Consegnato
- Gestione cancellazioni e resi

### 4. **Moderazione Contenuti**
- In Attesa → Approvato → Rifiutato
- Messaggi obbligatori per moderazione

## Configurazione Required

### 1. **Modello con Spatie States**
```php
class User extends Model implements HasStatesContract
{
    use HasStates;

    protected $casts = [
        'state' => UserState::class,
    ];
}
```

### 2. **File di Traduzione**
```php
// lang/it/user_states.php
return [
    'active' => ['label' => 'Attivo'],
    'inactive' => ['label' => 'Inattivo'],
    // ...
];
```

### 3. **Uso nella Tabella**
```php
IconStateColumn::make('state')
    ->sortable();
```

## Vantaggi Business

1. **UX Migliorata**: Cambio stato diretto dalla tabella
2. **Controllo Flussi**: Solo transizioni valide mostrate
3. **Audit Trail**: Messaggi opzionali per storico
4. **Multilingue**: Supporto completo traduzioni
5. **Consistenza**: Pattern uniforme per tutti i modelli
6. **Sicurezza**: Validazione transizioni lato server

## Limitazioni

1. **Dipendenza Spatie**: Richiede Spatie Model States
2. **Convention over Configuration**: Pattern traduzioni fisso
3. **Single State**: Gestisce un solo campo stato per volta
4. **Performance**: Query aggiuntive per ogni riga

## Conclusioni

Questa implementazione fornisce una soluzione robusta e user-friendly per la gestione degli stati dei modelli in contesti amministrativi, con particolare attenzione all'esperienza utente e alla sicurezza delle transizioni.


---

## Fonte: `docs/icon-system.md`

# 🎨 Sistema Icone UI

## Panoramica

Il modulo UI fornisce un sistema completo di icone SVG personalizzate integrate con Blade Icons e Filament. Tutte le icone sono registrate automaticamente e disponibili in tutta l'applicazione.

## 🚀 Caratteristiche

- **Registrazione Automatica**: Le icone SVG vengono registrate automaticamente
- **Prefisso Unificato**: Tutte le icone usano il prefisso `ui-`
- **Integrazione Filament**: Compatibile con tutti i componenti Filament
- **Blade Icons**: Utilizza il sistema Blade Icons di Laravel
- **Type Safety**: Supporto completo per PHPStan

## 📁 Struttura File

```
Modules/UI/resources/svg/
├── login.svg          # Icona login
├── archive-box.svg    # Icona archivio
├── article.svg        # Icona articolo
├── bathroom.svg       # Icona bagno
├── brain.svg          # Icona cervello
├── building-office.svg # Icona ufficio
├── categories.svg     # Icona categorie
├── chatgpt.svg        # Icona ChatGPT
├── clean.svg          # Icona pulizia
├── document-report.svg # Icona report
├── globe-alt.svg      # Icona globo
├── google.svg         # Icona Google
├── hello.svg          # Icona saluto
├── history.svg        # Icona cronologia
├── hourglass.svg      # Icona clessidra
├── light-bulb.svg     # Icona lampadina
├── loading.svg        # Icona caricamento
├── logo.svg           # Logo applicazione
├── marker-add.svg     # Icona aggiungi marker
├── marker-plus.svg    # Icona plus marker
├── pages.svg          # Icona pagine
├── pause.svg          # Icona pausa
├── play.svg           # Icona play
├── repair.svg         # Icona riparazione
├── shield-check.svg   # Icona scudo
├── sparkles.svg       # Icona scintille
├── status.svg         # Icona stato
├── superman.svg       # Icona superman
├── tags.svg           # Icona tag
├── telegram.svg       # Icona Telegram
├── trash.svg          # Icona cestino
├── ui-icon.svg        # Icona UI
├── widgets.svg        # Icona widget
├── wrench.svg         # Icona chiave inglese
├── cancel.svg         # Icona annulla
├── save.svg           # Icona salva
├── logout.svg         # Icona logout
├── showPassword.svg   # Icona mostra password
├── user-main.svg      # Icona utenti principali
├── user-team.svg      # Icona team utenti
└── user-user-tenant.svg # Icona tenant utenti
```

## 🔧 Configurazione

### Registrazione Automatica

Le icone vengono registrate automaticamente nel `UIServiceProvider`:

```php
public function registerBladeIcons(): void
{
    $this->callAfterResolving(BladeIconsFactory::class, function (BladeIconsFactory $factory) {
        $assetsPath = app(GetModulePathByGeneratorAction::class)->execute($this->name, 'assets');
        $svgPath = $assetsPath.'/../svg';
        $factory->add($this->nameLower, ['path' => $svgPath, 'prefix' => $this->nameLower]);
    });
}
```

### Prefisso Icone

- **Prefisso**: `ui`
- **Formato**: `ui-{nome-icona}`
- **Esempio**: `login.svg` → `ui-login`

## 📖 Utilizzo

### In Blade Templates

```blade
{{-- Utilizzo base --}}
@svg('ui-login')
@svg('ui-authenticate')

{{-- Con classi CSS --}}
@svg('ui-login', 'w-6 h-6 text-blue-500')
@svg('ui-authenticate', 'w-6 h-6 text-green-500')

{{-- Con attributi personalizzati --}}
@svg('ui-login', ['class' => 'w-6 h-6', 'id' => 'login-icon', 'data-tooltip' => 'Login'])
@svg('ui-authenticate', ['class' => 'w-6 h-6', 'id' => 'auth-icon', 'data-tooltip' => 'Authenticate'])
```

### Nei Componenti Filament

#### Form Components
```php
Forms\Components\TextInput::make('email')
    ->prefixIcon('ui-login')
    ->suffixIcon('ui-google')

Forms\Components\TextInput::make('verification_code')
    ->prefixIcon('ui-authenticate')
    ->label('Verification Code')

Forms\Components\Select::make('category')
    ->options($categories)
    ->prefixIcon('ui-categories')
```

#### Table Columns
```php
Tables\Columns\TextColumn::make('name')
    ->icon('ui-user')
    ->sortable()

Tables\Columns\IconColumn::make('status')
    ->icon('ui-status')
    ->boolean()
```

#### Actions
```php
Actions\Action::make('login')
    ->icon('ui-login')
    ->url('/login')

Actions\Action::make('authenticate')
    ->icon('ui-authenticate')
    ->url('/authenticate')

Actions\Action::make('delete')
    ->icon('ui-trash')
    ->color('danger')
    ->requiresConfirmation()
```

#### Menu Items
```php
MenuItem::make()
    ->label('Dashboard')
    ->icon('ui-dashboard')
    ->url('/dashboard')

MenuItem::make()
    ->label('Settings')
    ->icon('ui-settings')
    ->url('/settings')
```

### Nei Widget Filament

```php
class StatsWidget extends Widget
{
    protected static string $view = 'ui::widgets.stats';

    public function getViewData(): array
    {
        return [
            'icon' => 'ui-chart',
            'title' => 'Statistics',
            'value' => $this->getStats(),
        ];
    }
}
```

## 🎨 Personalizzazione

### Aggiungere Nuove Icone

1. **Crea il file SVG** in `Modules/UI/resources/svg/`
2. **Usa un nome descrittivo** (es. `user-profile.svg`)
3. **L'icona sarà disponibile** come `ui-user-profile`

### Esempio di Icona SVG

```svg
<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
  <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75" />
</svg>
```

### Best Practices per le Icone

1. **Dimensioni**: Usa `viewBox="0 0 24 24"` per consistenza
2. **Stile**: Usa `stroke="currentColor"` per ereditare il colore
3. **Classi**: Aggiungi `class="w-6 h-6"` per dimensioni base
4. **Nomi**: Usa nomi descrittivi e kebab-case
5. **Ottimizzazione**: Rimuovi attributi non necessari

## 🔍 Debugging

### Verificare Icone Registrate

```bash
# Lista tutte le icone registrate
php artisan tinker
>>> app('blade-icons')->getRegisteredSets()
```

### Testare Icone

```blade
{{-- Test icona in Blade --}}
@svg('ui-login')

{{-- Test con fallback --}}
@svg('ui-login', 'w-6 h-6', 'fallback-icon')
```

### Icone Disponibili

#### Icone Base
- `ui-create` - Icona per creare nuovi elementi
- `ui-edit` - Icona per modificare elementi
- `ui-delete` - Icona per eliminare elementi
- `ui-save` - Icona per salvare modifiche
- `ui-cancel` - Icona per annullare operazioni
- `ui-login` - Icona per il login
- `ui-authenticate` - Icona per l'autenticazione

#### Icone di Navigazione
- `ui-profile` - Icona per il profilo utente
- `ui-logout` - Icona per il logout
- `ui-register` - Icona per la registrazione

#### Icone di Tabella
- `ui-reorder` - Icona per riordinare elementi
- `ui-reorderRecords` - Icona per riordinare record
- `ui-openColumnManager` - Icona per aprire il gestore colonne
- `ui-applyTableColumnManager` - Icona per applicare modifiche colonne
- `ui-resetFilters` - Icona per resettare i filtri
- `ui-applyFilters` - Icona per applicare i filtri
- `ui-openFilters` - Icona per aprire i filtri

#### Icone di Esportazione
- `ui-exportPdf` - Icona per esportare PDF
- `ui-alert` - Icona per avvisi
- `ui-email` - Icona per email

#### Icone Geo
- `ui-geo-location` - Icona per posizioni geografiche
- `ui-geo-map` - Icona per mappe
- `ui-geo-place` - Icona per luoghi
- `ui-geo-menu` - Icona per menu geografici

#### Icone Sistema
- `ui-dashboard` - Icona per la dashboard
- `ui-settings` - Icona per le impostazioni
- `ui-associate` - Icona per associare elementi
- `ui-moveUp` - Icona per spostare in alto

## 📚 Esempi Avanzati

### Icone Condizionali

```blade
@svg($user->isActive ? 'ui-check' : 'ui-x', 'w-4 h-4')
```

### Icone Dinamiche

```php
$iconMap = [
    'admin' => 'ui-shield',
    'user' => 'ui-user',
    'guest' => 'ui-login',
];

$icon = $iconMap[$user->role] ?? 'ui-question';
```

### Icone con Stati

```blade
@svg('ui-status', [
    'class' => 'w-6 h-6',
    'data-status' => $status,
    'data-tooltip' => $statusText
])
```

## 🚀 Performance

### Caching

Le icone vengono cachate automaticamente da Blade Icons. Per forzare il refresh:

```bash
php artisan view:clear
php artisan config:clear
```

### Ottimizzazione

- Le icone SVG sono ottimizzate per il web
- Utilizzano il sistema di cache di Laravel
- Caricamento lazy quando possibile

## 🔗 Integrazione

### Con Altri Moduli

```php
// In altri moduli, usa le icone UI
@svg('ui-login')

// O in PHP
$icon = 'ui-login';
```

### Con Filament

Tutte le icone sono compatibili con Filament 4.x e versioni successive.

## 📝 Changelog

### v1.1.0 - 2025-01-27
- **🔧 Icone Aggiuntive**: Aggiunte icone mancanti (cancel, save, logout, showPassword, user-main, user-team, user-user-tenant)
- **🐛 Bug Fix**: Risolto errore "SvgNotFound" per icona "cancel"
- **📝 Traduzioni**: Aggiornati file di traduzione per utilizzare prefisso "ui-" corretto

### v1.0.0 - 2025-01-27
- **🎨 Sistema Icone**: Implementato sistema completo di icone SVG
- **🔧 Registrazione Automatica**: Icone registrate automaticamente
- **📚 Documentazione**: Documentazione completa del sistema
- **🎯 Integrazione Filament**: Compatibilità completa con Filament 4.x

## ♻️ Manutenzione 2025-11

- Refactor `Modules\UI\app\Actions\Icon\GetAllIconsAction` per garantire array `array<string, array<string, mixed>>` in tutta la catena.
- Validazione sicura dei percorsi: uso di `Symfony\Component\Finder\SplFileInfo` prima di costruire i nomi delle icone.
- Prefisso garantito stringa: cast esplicito e fallback `''` per i set personalizzati.
- Verifiche qualità: PHPStan L10 ✅, PHPMD ✅, PHPInsights ✅ (nota: soglia complessità legacy ancora 20).
- Documentare nuove icone o prefissi aggiuntivi in questa sezione prima del rilascio.


---

## Fonte: `docs/icons.md`

# Sistema di Icone

## Utilizzo
Il modulo UI utilizza un sistema di icone standardizzato basato su:
- Heroicons per icone di sistema
- Font Awesome per icone aggiuntive
- Custom SVG per icone specifiche

## Implementazione
### Versione Dettagliata
1. **Heroicons**
   - Utilizzare i componenti Blade
   - Supporto per stili solid/outline
   - Dimensioni standard definite

2. **Font Awesome**
   - Classe CSS fa-*
   - Supporto per stili regular/solid/brands
   - Dimensioni configurabili

3. **Custom SVG**
   - Salvare in resources/icons/
   - Utilizzare il componente x-icon
   - Supporto per colori e dimensioni

### Versione Alternativa
(vedi marker git, integrare eventuali dettagli tecnici aggiuntivi dalle versioni branch)

## Action GetAllIconsAction
- Scopo: carica dinamicamente tutte le icone disponibili per un determinato contesto UI (es. form, table).
- Parametri:
  - `string $context`: contesto di utilizzo delle icone.
- Ritorna: `array<string, array<string, mixed>>` una mappa di set di icone che include prefisso, nome e lista di icone.
- Utilizzo: invocata da componenti Livewire o controller per popolare dropdown o palette di icone.

[Classe GetAllIconsAction](/laravel/Modules/UI/app/Actions/Icon/GetAllIconsAction.php)

## Best Practices
- Mantenere consistenza nell'uso delle icone
- Preferire Heroicons per UI di sistema
- Usare Font Awesome per icone social/brand
- Custom SVG solo per icone specifiche del progetto

## Decisione Architetturale
Questa documentazione integra entrambe le versioni emerse dal conflitto per fornire sia una panoramica rapida sia una guida dettagliata, facilitando la consultazione a diversi livelli di approfondimento.

## Backlink
- [Torna a docs/links.md](../../../../docs/links.md)
- [Vedi anche: UI/docs/components.md](domain-05.md)
- [Vedi anche: Xot/docs/README.md](../../Xot/docs/README.md)

## Esempi
```blade
<x-heroicon-o-user class="w-6 h-6" />
<i class="fa fa-user"></i>
<x-icon name="custom-logo" class="w-8 h-8" />
```

## Collegamenti
- [Componenti UI](laravel/Modules/UI/docs/components.md)
- [Documentazione Filament](laravel/Modules/UI/docs/filament/README.md)
- [Convenzioni di Naming](laravel/Modules/UI/docs/naming-conventions.md)


---

## Fonte: `docs/iconstatesplitcolumn-actions-implementation.md`

# IconStateSplitColumn Actions Implementation - Soluzione Semplice

## Problem Statement

Il problema era che il `wire:click` non funziona direttamente nelle colonne di Filament perché non sono componenti Livewire. Quando clicchi sull'icona nel `IconStateSplitColumn`, il metodo `prova()` non viene chiamato.

## Soluzione Semplice Implementata

### 1. Template Blade Semplificato
```blade
@php
    $record = $getRecord();
@endphp

<div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-1 p-1">
    <x-filament::icon-button
        icon="heroicon-m-plus"
        wire:click="prova({{ $record->id }})"
        label="Test Azione"
    />
</div>
```

### 2. Metodo nel Componente PHP
```php
/**
 * Metodo per testare le azioni
 */
public function prova($recordId): void
{
    // Logica per testare l'azione
    \Filament\Notifications\Notification::make()
        ->title('Test Azione')
        ->body("Record ID: {$recordId}")
        ->success()
        ->send();
}
```

## Come Funziona

### 1. **wire:click Diretto**
- Il `wire:click` viene gestito dal componente Livewire padre
- Passa il `record->id` come parametro
- Chiama direttamente il metodo `prova()` nel componente padre

### 2. **Componente Filament**
- Usa `x-filament::icon-button` che supporta `wire:click`
- Passa automaticamente il record ID
- Gestisce l'evento a livello di componente padre

### 3. **Notifiche**
- Usa il sistema di notifiche di Filament
- Mostra feedback immediato all'utente
- Gestisce errori gracefully

## Vantaggi della Soluzione Semplice

### ✅ **KISS (Keep It Simple, Stupid)**
- **Codice minimo**: Solo poche righe di codice
- **Logica diretta**: wire:click funziona direttamente
- **Nessun JavaScript**: Non serve codice JavaScript personalizzato

### ✅ **DRY (Don't Repeat Yourself)**
- **Riutilizzo componenti**: Usa componenti Filament esistenti
- **Logica centralizzata**: Metodo semplice nel componente
- **Template pulito**: Nessuna logica complessa nel template

### ✅ **Funzionalità**
- **Test immediato**: Clicca e vedi la notifica
- **Debug facile**: Logica semplice da tracciare
- **Estendibile**: Facile aggiungere altre azioni

## Utilizzo

### Nel Template
```blade
<x-filament::icon-button
    icon="heroicon-m-plus"
    wire:click="prova({{ $record->id }})"
    label="Test Azione"
/>
```

### Nel Componente PHP
```php
public function prova($recordId): void
{
    \Filament\Notifications\Notification::make()
        ->title('Test Azione')
        ->body("Record ID: {$recordId}")
        ->success()
        ->send();
}
```

## Risultato

Ora quando clicchi sull'icona:
1. ✅ Il `wire:click` funziona correttamente
2. ✅ Il metodo `prova()` viene chiamato
3. ✅ La notifica viene mostrata
4. ✅ Il record ID viene passato correttamente

## Estensione per Altre Azioni

Per aggiungere altre azioni, basta:

### 1. Aggiungere il metodo nel componente PHP
```php
public function transitionState($recordId, $stateClass): void
{
    // Logica per la transizione di stato
    $record = $this->modelClass::find($recordId);
    $record->state->transitionTo($stateClass);

    \Filament\Notifications\Notification::make()
        ->title('Transizione Completata')
        ->success()
        ->send();
}
```

### 2. Aggiungere il pulsante nel template
```blade
<x-filament::icon-button
    icon="heroicon-o-arrow-right"
    wire:click="transitionState({{ $record->id }}, '{{ $stateClass }}')"
    label="Cambia Stato"
/>
```

## Conclusione

La soluzione semplice è la migliore perché:
- **Funziona subito**: Nessuna configurazione complessa
- **Facile da capire**: Logica diretta e chiara
- **Facile da mantenere**: Codice minimo e pulito
- **Seguendo KISS e DRY**: Principi rispettati completamente

---

**Last Updated**: June 2025
**Version**: 2.3
**Compatibility**: Filament 3.x, Laravel 10.x
# IconStateSplitColumn Actions Implementation - Soluzione Semplice

## Problem Statement

Il problema era che il `wire:click` non funziona direttamente nelle colonne di Filament perché non sono componenti Livewire. Quando clicchi sull'icona nel `IconStateSplitColumn`, il metodo `prova()` non viene chiamato.

## Soluzione Semplice Implementata

### 1. Template Blade Semplificato
```blade
@php
    $record = $getRecord();
@endphp

<div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-1 p-1">
    <x-filament::icon-button
        icon="heroicon-m-plus"
        wire:click="prova({{ $record->id }})"
        label="Test Azione"
    />
</div>
```

### 2. Metodo nel Componente PHP
```php
/**
 * Metodo per testare le azioni
 */
public function prova($recordId): void
{
    // Logica per testare l'azione
    \Filament\Notifications\Notification::make()
        ->title('Test Azione')
        ->body("Record ID: {$recordId}")
        ->success()
        ->send();
}
```

## Come Funziona

### 1. **wire:click Diretto**
- Il `wire:click` viene gestito dal componente Livewire padre
- Passa il `record->id` come parametro
- Chiama direttamente il metodo `prova()` nel componente padre

### 2. **Componente Filament**
- Usa `x-filament::icon-button` che supporta `wire:click`
- Passa automaticamente il record ID
- Gestisce l'evento a livello di componente padre

### 3. **Notifiche**
- Usa il sistema di notifiche di Filament
- Mostra feedback immediato all'utente
- Gestisce errori gracefully

## Vantaggi della Soluzione Semplice

### ✅ **KISS (Keep It Simple, Stupid)**
- **Codice minimo**: Solo poche righe di codice
- **Logica diretta**: wire:click funziona direttamente
- **Nessun JavaScript**: Non serve codice JavaScript personalizzato

### ✅ **DRY (Don't Repeat Yourself)**
- **Riutilizzo componenti**: Usa componenti Filament esistenti
- **Logica centralizzata**: Metodo semplice nel componente
- **Template pulito**: Nessuna logica complessa nel template

### ✅ **Funzionalità**
- **Test immediato**: Clicca e vedi la notifica
- **Debug facile**: Logica semplice da tracciare
- **Estendibile**: Facile aggiungere altre azioni

## Utilizzo

### Nel Template
```blade
<x-filament::icon-button
    icon="heroicon-m-plus"
    wire:click="prova({{ $record->id }})"
    label="Test Azione"
/>
```

### Nel Componente PHP
```php
public function prova($recordId): void
{
    \Filament\Notifications\Notification::make()
        ->title('Test Azione')
        ->body("Record ID: {$recordId}")
        ->success()
        ->send();
}
```

## Risultato

Ora quando clicchi sull'icona:
1. ✅ Il `wire:click` funziona correttamente
2. ✅ Il metodo `prova()` viene chiamato
3. ✅ La notifica viene mostrata
4. ✅ Il record ID viene passato correttamente

## Estensione per Altre Azioni

Per aggiungere altre azioni, basta:

### 1. Aggiungere il metodo nel componente PHP
```php
public function transitionState($recordId, $stateClass): void
{
    // Logica per la transizione di stato
    $record = $this->modelClass::find($recordId);
    $record->state->transitionTo($stateClass);

    \Filament\Notifications\Notification::make()
        ->title('Transizione Completata')
        ->success()
        ->send();
}
```

### 2. Aggiungere il pulsante nel template
```blade
<x-filament::icon-button
    icon="heroicon-o-arrow-right"
    wire:click="transitionState({{ $record->id }}, '{{ $stateClass }}')"
    label="Cambia Stato"
/>
```

## Conclusione

La soluzione semplice è la migliore perché:
- **Funziona subito**: Nessuna configurazione complessa
- **Facile da capire**: Logica diretta e chiara
- **Facile da mantenere**: Codice minimo e pulito
- **Seguendo KISS e DRY**: Principi rispettati completamente

---

**Last Updated**: June 2025
**Version**: 2.3
**Compatibility**: Filament 3.x, Laravel 10.x
**Compatibility**: Filament 3.x, Laravel 10.x
**Compatibility**: Filament 3.x, Laravel 10.x


---

## Fonte: `docs/iconstatesplitcolumn-implementation.md`

# IconStateSplitColumn Implementation

## Overview
The `IconStateSplitColumn` is a custom Filament table column component designed to display state transition icons in a compact, responsive grid layout. It extends Filament's `Column` component to provide an optimized user experience for state management in tables.
## Key Features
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
use Modules\<nome modulo>\States\Appointment\AppointmentState;
use Modules\<nome modulo>\Models\Appointment;
use Modules\<nome modulo>\States\Appointment\AppointmentState;
use Modules\<nome modulo>\Models\Appointment;
use Modules\<nome modulo>\States\Appointment\AppointmentState;
use Modules\<nome modulo>\Models\Appointment;
use Modules\<nome progetto>\States\Appointment\AppointmentState;
use Modules\<nome progetto>\Models\Appointment;

## Implementation
### Basic Usage
```php
use Modules\UI\Filament\Tables\Columns\IconStateSplitColumn;
use Modules\<nome modulo>\States\Appointment\AppointmentState;
use Modules\<nome modulo>\Models\Appointment;
use Modules\<nome progetto>\States\Appointment\AppointmentState;
use Modules\<nome progetto>\Models\Appointment;

use Modules\<nome modulo>\States\Appointment\AppointmentState;
use Modules\<nome modulo>\Models\Appointment;

use Modules\<nome modulo>\States\Appointment\AppointmentState;
use Modules\<nome modulo>\Models\Appointment;

// In your Filament resource table configuration
'states' => IconStateSplitColumn::make()
    ->stateClass(AppointmentState::class, Appointment::class),
```

### Advanced Configuration
// Custom configuration

### Advanced Configuration
// Custom configuration
### Advanced Configuration
// Custom configuration
    ->stateClass(AppointmentState::class, Appointment::class)
    ->label('Azioni Stato')
    ->extraAttributes([
        'class' => 'custom-state-grid gap-2 p-2',
    ]),
```

## Architecture
### Class Structure
```

## Architecture
### Class Structure
## Architecture
### Class Structure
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
        // Configure states and model
    public function getRecordStates(): array
        // Return array of available states
    public function canTransitionTo($recordId, $stateClass): bool
        // Check if transition is possible
}
### State Integration
The component integrates with Spatie's Laravel State package:

    public function stateClass(string $stateClass, string $modelClass): static
        // Configure states and model
    public function getRecordStates(): array
        // Return array of available states
    public function canTransitionTo($recordId, $stateClass): bool
        // Check if transition is possible
}
### State Integration
The component integrates with Spatie's Laravel State package:
1. **State Mapping**: Uses `getStateMapping()` to retrieve available states
2. **State Validation**: Checks current state for transition possibilities
3. **Error Handling**: Comprehensive error catching with logging
4. **Performance**: Efficient state calculations with proper caching

## Visual Design

## Visual Design

## Visual Design

## Visual Design

## Visual Design

## Visual Design

## Visual Design

## Visual Design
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

## Template Structure

## Template Structure

## Template Structure

## Template Structure

## Template Structure

## Template Structure

## Template Structure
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
## Best Practices
}

.state-icon-button:hover {
    transform: scale(1.1);
## Best Practices
.state-icon-button:hover {
    transform: scale(1.1);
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

## Error Handling

## Error Handling

## Error Handling

## Error Handling

## Error Handling

## Error Handling

## Error Handling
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

## Performance Considerations

## Performance Considerations

## Performance Considerations

## Performance Considerations

## Performance Considerations

## Performance Considerations

## Performance Considerations
## Performance Considerations
### Efficient Rendering
- **Lazy Loading**: Only renders visible state transitions
- **Caching**: State mappings are cached appropriately
- **Minimal DOM**: Compact HTML structure
### Memory Management
- **Clean References**: Proper cleanup of event listeners
- **Efficient Queries**: Optimized database queries for state checks
## Accessibility Features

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

## Mobile Optimization

## Mobile Optimization

## Mobile Optimization

## Mobile Optimization

## Mobile Optimization

## Mobile Optimization

## Mobile Optimization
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
// In AppointmentResource
'state_actions' => IconStateSplitColumn::make()
    ->label('Azioni'),
### Patient Records

## Integration Examples
### Appointment Management
// In AppointmentResource
'state_actions' => IconStateSplitColumn::make()
    ->label('Azioni'),
### Patient Records
// In PatientResource
'status_actions' => IconStateSplitColumn::make()
    ->stateClass(PatientState::class, Patient::class)
    ->label('Stato Paziente'),
```

## Troubleshooting
### Common Issues
```

## Troubleshooting
### Common Issues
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

2. **Actions Not Working**
   - Verify modal action setup
   - Check state transition logic
2. **Actions Not Working**
   - Verify modal action setup
   - Check state transition logic
2. **Actions Not Working**
   - Verify modal action setup
   - Check state transition logic
3. **Styling Issues**
   - Check CSS class conflicts
   - Verify responsive breakpoints
   - Test on different screen sizes

### Debug Tips

### Debug Tips

### Debug Tips

### Debug Tips

### Debug Tips

### Debug Tips

### Debug Tips

### Debug Tips
### Debug Tips
1. **Enable Debug Mode**: Check browser console for errors
2. **State Inspection**: Verify state instances are created correctly
3. **Modal Testing**: Test modal forms independently
4. **Accessibility Testing**: Use screen reader and keyboard navigation

## Recent Fixes (June 2025)

## Recent Fixes (June 2025)

## Recent Fixes (June 2025)

## Recent Fixes (June 2025)

## Recent Fixes (June 2025)

## Recent Fixes (June 2025)

## Recent Fixes (June 2025)

## Recent Fixes (June 2025)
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

### Action System Implementation
#### Problem Analysis
The main issue was that `wire:click` doesn't work directly in Filament table columns because they are not Livewire components. The solution implements a custom event system:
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
});

// Event listener for Livewire integration
document.addEventListener('state-transition', function(event) {
    const { recordId, stateClass, action } = event.detail;
    if (window.Livewire) {
        window.Livewire.find(document.querySelector('[wire\\:id]').getAttribute('wire:id'))
            .call(action, recordId, stateClass);
});
#### Key Features
1. **Custom Event System**: Uses JavaScript CustomEvent for action dispatching
2. **Livewire Integration**: Connects to parent Livewire component for server communication
3. **Error Handling**: Graceful fallback for missing Livewire context
4. **State Validation**: Checks transition possibility before showing actions

#### Usage Example
// In your Filament resource

#### Usage Example
// In your Filament resource
#### Usage Example
// In your Filament resource
// The component automatically handles:
// - State validation
// - Action dispatching
// - Error handling
// - UI feedback
```

```

```

```

```

```

### Code Quality Improvements
1. **DRY Principle**: Removed duplicate code and centralized logic
2. **KISS Principle**: Simplified API and reduced complexity
3. **Error Handling**: Added proper error handling without logging
4. **Type Safety**: Improved type checking and validation
5. **Action System**: Implemented proper action handling for table columns
**Compatibility**: Filament 3.x, Laravel 10.x
**Compatibility**: Filament 3.x, Laravel 10.x

---
**Last Updated**: June 2025
**Version**: 2.1
**Compatibility**: Filament 3.x, Laravel 10.x
**Compatibility**: Filament 3.x, Laravel 10.x
**Compatibility**: Filament 3.x, Laravel 10.x
**Compatibility**: Filament 3.x, Laravel 10.x
**Compatibility**: Filament 3.x, Laravel 10.x
**Compatibility**: Filament 3.x, Laravel 10.x

---
**Last Updated**: June 2025
**Version**: 2.1
**Compatibility**: Filament 3.x, Laravel 10.x
**Compatibility**: Filament 3.x, Laravel 10.x
**Compatibility**: Filament 3.x, Laravel 10.x
**Compatibility**: Filament 3.x, Laravel 10.x
---
**Last Updated**: June 2025
**Version**: 2.1
**Compatibility**: Filament 3.x, Laravel 10.x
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
**Compatibility**: Filament 3.x, Laravel 10.x
**Compatibility**: Filament 3.x, Laravel 10.x


---

## Fonte: `docs/index.md`

# UI Module Documentation

## Overview
The UI module provides shared user interface components, widgets, and styling for the Laraxot system. It includes specialized components for chart rendering, PDF generation interfaces, and survey data visualization. The module integrates with Chart and Quaeris modules to provide professional UI experiences for survey data analysis and reporting.

## Key Features
- **Chart Components**: Reusable chart components with multiple visualization options
- **PDF Generation UI**: Interfaces for PDF report generation with chart embedding
- **Survey Widgets**: Specialized widgets for survey data visualization
- **Responsive Design**: Mobile-first responsive design principles
- **Theme Support**: Integration with Laraxot's theme system
- **Accessibility**: WCAG 2.1 compliant components

## Core Components

### Chart Components
- `ChartWidget` - Interactive chart widget with export capabilities
- `ChartRenderer` - Server-side chart rendering component
- `ChartExportModal` - Modal interface for chart export options
- `PdfChartPreview` - Preview component for charts in PDF context

### PDF Components
- `PdfGeneratorForm` - Form for PDF generation configuration
- `PdfPreview` - Preview component for PDF content
- `PdfExportButton` - Specialized button for PDF exports
- `PdfTemplateSelector` - Component for selecting PDF templates

### Survey Components
- `QuestionChartAnswersTableWidget` - Table widget for question answers
- `SurveyResponseView` - View component for survey responses
- `SurveyFilterPanel` - Filtering interface for survey data

## Chart Integration with PDF Generation

### Chart Component Architecture with Dual Approach Support
```blade
{{-- ChartWidget Component with Support for Both Dynamic and Flip Approaches --}}
<x-filament-widgets::widget class="chart-widget">
    <div class="chart-container" id="chart-{{ $chartId }}">
        <div class="chart-header">
            <select id="data-approach-{{ $chartId }}" onchange="changeDataApproach('{{ $chartId }}')">
                <option value="dynamic" {{ $selectedApproach === 'dynamic' ? 'selected' : '' }}>Dynamic Model</option>
                <option value="flip" {{ $selectedApproach === 'flip' ? 'selected' : '' }}>Flip Approach</option>
            </select>
        </div>
        
        <canvas id="chart-canvas-{{ $chartId }}"></canvas>
        
        <div class="chart-actions">
            <x-ui::button 
                type="button" 
                onclick="exportChartToPng('{{ $chartId }}')"
                class="btn-secondary"
            >
                Export PNG
            </x-ui::button>
            
            <x-ui::button 
                type="button" 
                onclick="exportChartToPdf('{{ $chartId }}')"
                class="btn-primary"
            >
                Export PDF
            </x-ui::button>
        </div>
    </div>
    
    <script>
        function changeDataApproach(chartId) {
            const approachSelect = document.getElementById('data-approach-' + chartId);
            const selectedApproach = approachSelect.value;
            
            // Reload chart with new approach
            fetch('/api/charts/data/' + chartId + '?approach=' + selectedApproach, {
                method: 'GET',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                // Update chart with new data
                updateChart(chartId, data);
            });
        }
        
        function exportChartToPng(chartId) {
            const canvas = document.getElementById('chart-canvas-' + chartId);
            const pngData = canvas.toDataURL('image/png');
            
            // Get selected approach
            const approachSelect = document.getElementById('data-approach-' + chartId);
            const selectedApproach = approachSelect.value;
            
            // Send to server for processing
            fetch('/api/charts/export/png', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    chartId: chartId,
                    pngData: pngData,
                    approach: selectedApproach
                })
            });
        }
        
        function exportChartToPdf(chartId) {
            // Get selected approach
            const approachSelect = document.getElementById('data-approach-' + chartId);
            const selectedApproach = approachSelect.value;
            
            // Generate PDF with chart embedded
            fetch('/api/charts/export/pdf', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    chartId: chartId,
                    engine: 'html2pdf', // or 'spatie'
                    approach: selectedApproach
                })
            }).then(response => {
                if (response.ok) {
                    response.blob().then(blob => {
                        const url = window.URL.createObjectURL(blob);
                        const a = document.createElement('a');
                        a.href = url;
                        a.download = 'chart_' + chartId + '.pdf';
                        a.click();
                        window.URL.revokeObjectURL(url);
                    });
                }
            });
        }
        
        function updateChart(chartId, data) {
            const ctx = document.getElementById('chart-canvas-' + chartId).getContext('2d');
            
            // Destroy existing chart if it exists
            if (window.charts && window.charts[chartId]) {
                window.charts[chartId].destroy();
            }
            
            const chart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: data.labels,
                    datasets: [{
                        label: 'Responses',
                        data: data.values,
                        backgroundColor: [
                            '#3b82f6', '#ef4444', '#10b981', '#f59e0b',
                            '#8b5cf6', '#ec4899', '#06b6d4', '#84cc16'
                        ]
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top',
                        },
                        title: {
                            display: true,
                            text: 'Survey Responses'
                        }
                    }
                }
            });
            
            // Store chart reference
            if (!window.charts) window.charts = {};
            window.charts[chartId] = chart;
        }
    </script>
</x-filament-widgets::widget>
```

### PDF Generation Component
```blade
{{-- PdfGeneratorForm Component --}}
<x-ui::form wire:submit.prevent="generatePdf">
    <div class="pdf-generator-form">
        <div class="form-group">
            <x-ui::label for="survey_pdf_id">Survey PDF Template</x-ui::label>
            <x-ui::select 
                id="survey_pdf_id" 
                wire:model="surveyPdfId"
                class="form-control"
            >
                <option value="">Select a template</option>
                @foreach($surveyPdfs as $pdf)
                    <option value="{{ $pdf->id }}">{{ $pdf->name }}</option>
                @endforeach
            </x-ui::select>
        </div>
        
        <div class="form-group">
            <x-ui::label for="pdf_engine">PDF Engine</x-ui::label>
            <x-ui::select 
                id="pdf_engine" 
                wire:model="pdfEngine"
                class="form-control"
            >
                <option value="html2pdf">HTML2PDF</option>
                <option value="spatie">Spatie PDF</option>
            </x-ui::select>
        </div>
        
        <div class="form-group">
            <x-ui::label for="include_charts">Include Charts</x-ui::label>
            <x-ui::checkbox 
                id="include_charts" 
                wire:model="includeCharts"
            />
        </div>
        
        <div class="form-actions">
            <x-ui::button type="submit" class="btn-primary">
                Generate PDF
            </x-ui::button>
        </div>
    </div>
</x-ui::form>
```

## Advanced Chart Integration

### Chart with Dynamic Data from LimeSurvey
```blade
{{-- Chart with LimeSurvey Dynamic Model Integration --}}
<div class="chart-with-dynamic-data">
    <div class="chart-header">
        <h3>{{ $questionText }}</h3>
        <p>Survey: {{ $surveyId }} | Question: {{ $questionId }}</p>
    </div>
    
    <div class="chart-content">
        <canvas id="dynamic-chart-{{ $chartId }}"></canvas>
        
        <div class="chart-data-source">
            <small>Data from lime_survey_{{ $surveyId }} table</small>
        </div>
    </div>
    
    <script>
        // Initialize chart with data from dynamic model
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('dynamic-chart-{{ $chartId }}').getContext('2d');
            
            // Fetch data using dynamic model
            fetch('/api/limesurvey/data/{{ $surveyId }}/{{ $questionId }}')
                .then(response => response.json())
                .then(data => {
                    new Chart(ctx, {
                        type: '{{ $chartType }}',
                        data: {
                            labels: data.labels,
                            datasets: [{
                                label: 'Responses',
                                data: data.values,
                                backgroundColor: [
                                    '#3b82f6', '#ef4444', '#10b981', '#f59e0b',
                                    '#8b5cf6', '#ec4899', '#06b6d4', '#84cc16'
                                ]
                            }]
                        },
                        options: {
                            responsive: true,
                            plugins: {
                                legend: {
                                    display: true,
                                    position: 'top',
                                },
                                title: {
                                    display: true,
                                    text: '{{ $questionText }}'
                                }
                            }
                        }
                    });
                });
        });
    </script>
</div>
```

### PDF Template Component
```blade
{{-- PDF Template with Chart Embedding --}}
<div class="pdf-template" style="font-family: Arial, sans-serif; max-width: 21cm; margin: 0 auto;">
    <header class="pdf-header">
        <h1>{{ $title }}</h1>
        <p>Generated on: {{ now()->format('F j, Y \a\t g:i A') }}</p>
    </header>
    
    <main class="pdf-content">
        @foreach($charts as $chart)
            <section class="chart-section">
                <h2>{{ $chart['title'] }}</h2>
                @if($chart['image_path'])
                    <img src="{{ public_path($chart['image_path']) }}" 
                         alt="{{ $chart['title'] }}"
                         style="width: 100%; height: auto; border: 1px solid #ddd;">
                @else
                    <div class="chart-placeholder">
                        <p>No chart data available for: {{ $chart['title'] }}</p>
                    </div>
                @endif
                
                @if($chart['data_table'])
                    <table class="chart-data-table">
                        <thead>
                            <tr>
                                <th>Response</th>
                                <th>Count</th>
                                <th>Percentage</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($chart['data_table'] as $row)
                                <tr>
                                    <td>{{ $row['label'] }}</td>
                                    <td>{{ $row['count'] }}</td>
                                    <td>{{ $row['percentage'] }}%</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </section>
        @endforeach
    </main>
    
    <footer class="pdf-footer">
        <p>Page <span class="page-number"></span> of <span class="total-pages"></span></p>
    </footer>
</div>
```

## Server-Side Chart Generation for PDFs

### JpGraph Integration in Components
```php
use Modules\Limesurvey\Models\SurveyResponse;

class PdfChartGenerator
{
    public function generateChartForPdf(string $surveyId, string $fieldName, array $data): string
    {
        $graph = new \Graph(800, 400);
        $graph->SetScale('textlin');
        
        // Set title
        $graph->title->Set($data['title']);
        $graph->title->SetFont(FF_ARIAL, FS_BOLD, 12);
        
        // Create plot
        $plot = new \BarPlot($data['values']);
        $plot->SetFillColor('#3b82f6');
        
        // Add value labels
        $plot->value->Show();
        $plot->value->SetFormat('%.0f');
        
        $graph->Add($plot);
        
        // Generate chart image
        $filename = 'temp_charts/pdf_chart_' . time() . '.png';
        $fullPath = public_path($filename);
        
        // Ensure directory exists
        $dir = dirname($fullPath);
        if (!file_exists($dir)) {
            mkdir($dir, 0755, true);
        }
        
        $graph->Stroke($fullPath);
        
        return $filename;
    }
    
    public function generatePieChartForPdf(string $surveyId, string $fieldName, array $data): string
    {
        $graph = new \PieGraph(600, 400);
        $graph->title->Set($data['title']);
        $graph->title->SetFont(FF_ARIAL, FS_BOLD, 12);
        
        $p1 = new \PiePlot($data['values']);
        $p1->SetLegends($data['labels']);
        $p1->SetSliceColors(['#3b82f6', '#ef4444', '#10b981', '#f59e0b']);
        
        $graph->Add($p1);
        
        $filename = 'temp_charts/pdf_pie_chart_' . time() . '.png';
        $fullPath = public_path($filename);
        
        $dir = dirname($fullPath);
        if (!file_exists($dir)) {
            mkdir($dir, 0755, true);
        }
        
        $graph->Stroke($fullPath);
        
        return $filename;
    }
}
```

### Multi-Engine PDF Component
```php
use Spipu\Html2Pdf\Html2Pdf;
use Spatie\LaravelPdf\Facades\Pdf as SpatiePdf;
use Modules\Limesurvey\Models\SurveyResponse;

class MultiEnginePdfComponent
{
    public function generatePdfWithCharts(array $chartData, string $engine = 'html2pdf'): \Symfony\Component\HttpFoundation\BinaryFileResponse|\Illuminate\Http\Response
    {
        switch ($engine) {
            case 'spatie':
                return $this->generateWithSpatie($chartData);
            case 'html2pdf':
            default:
                return $this->generateWithHtml2Pdf($chartData);
        }
    }
    
    private function generateWithHtml2Pdf(array $chartData): \Symfony\Component\HttpFoundation\BinaryFileResponse
    {
        $chartGenerator = new PdfChartGenerator();
        $chartImages = [];
        
        foreach ($chartData as $index => $data) {
            $imagePath = $chartGenerator->generateChartForPdf(
                $data['survey_id'],
                $data['field_name'],
                [
                    'title' => $data['title'],
                    'values' => $data['values']
                ]
            );
            $chartImages[$index] = $imagePath;
        }
        
        $html = $this->buildPdfHtml($chartData, $chartImages);
        
        $html2pdf = new Html2Pdf('L', 'A4', 'en');
        $html2pdf->setTestIsImage(true);
        $html2pdf->setDefaultFont('Arial');
        $html2pdf->writeHTML($html);
        
        $filename = 'survey_report_' . date('Y-m-d') . '.pdf';
        $path = storage_path('app/reports/' . $filename);
        $html2pdf->output($path, 'F');
        
        // Clean up temporary images
        $this->cleanupTempImages($chartImages);
        
        return response()->download($path);
    }
    
    private function generateWithSpatie(array $chartData): \Symfony\Component\HttpFoundation\BinaryFileResponse
    {
        $chartGenerator = new PdfChartGenerator();
        $processedCharts = [];
        
        foreach ($chartData as $index => $data) {
            $imagePath = $chartGenerator->generateChartForPdf(
                $data['survey_id'],
                $data['field_name'],
                [
                    'title' => $data['title'],
                    'values' => $data['values']
                ]
            );
            
            $imageData = file_get_contents(public_path($imagePath));
            $base64Image = 'data:image/png;base64,' . base64_encode($imageData);
            
            $processedCharts[] = [
                'title' => $data['title'],
                'image_base64' => $base64Image,
                'data_table' => $data['data_table'] ?? []
            ];
        }
        
        return SpatiePdf::view('ui.pdf.survey-report', [
            'charts' => $processedCharts,
            'title' => 'Survey Report',
            'date' => now()
        ])
        ->format('a4')
        ->name('survey_report_' . date('Y-m-d') . '.pdf');
    }
    
    private function buildPdfHtml(array $chartData, array $chartImages): string
    {
        $html = '<page backtop="20mm" backbottom="20mm" backleft="15mm" backright="15mm">';
        $html .= '<h1 style="text-align: center; font-size: 18pt; margin-bottom: 20px;">Survey Report</h1>';
        $html .= '<p style="text-align: center; margin-bottom: 20px;">Generated on: ' . date('F j, Y \a\t g:i A') . '</p>';
        
        foreach ($chartData as $index => $data) {
            if (isset($chartImages[$index])) {
                $html .= '<div style="margin: 20px 0; page-break-inside: avoid;">';
                $html .= '<h2 style="font-size: 14pt; margin-bottom: 10px;">' . e($data['title']) . '</h2>';
                $html .= '<img src="' . public_path($chartImages[$index]) . '" style="width: 100%; height: auto; border: 1px solid #ddd;">';
                
                if (!empty($data['data_table'])) {
                    $html .= '<table style="width: 100%; border-collapse: collapse; margin-top: 10px;">';
                    $html .= '<thead><tr><th style="border: 1px solid #ddd; padding: 8px; text-align: left;">Response</th><th style="border: 1px solid #ddd; padding: 8px; text-align: left;">Count</th><th style="border: 1px solid #ddd; padding: 8px; text-align: left;">Percentage</th></tr></thead>';
                    $html .= '<tbody>';
                    
                    foreach ($data['data_table'] as $row) {
                        $html .= '<tr>';
                        $html .= '<td style="border: 1px solid #ddd; padding: 8px;">' . e($row['label']) . '</td>';
                        $html .= '<td style="border: 1px solid #ddd; padding: 8px;">' . e($row['count']) . '</td>';
                        $html .= '<td style="border: 1px solid #ddd; padding: 8px;">' . e($row['percentage']) . '%</td>';
                        $html .= '</tr>';
                    }
                    
                    $html .= '</tbody></table>';
                }
                
                $html .= '</div>';
            }
        }
        
        $html .= '</page>';
        
        return $html;
    }
    
    private function cleanupTempImages(array $images): void
    {
        foreach ($images as $imagePath) {
            $fullPath = public_path($imagePath);
            if (file_exists($fullPath)) {
                unlink($fullPath);
            }
        }
    }
}
```

## Styling and Theming

### CSS for Chart Components
```css
.chart-container {
    position: relative;
    width: 100%;
    height: 400px;
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 0.5rem;
    padding: 1rem;
    box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
}

.chart-actions {
    margin-top: 1rem;
    display: flex;
    gap: 0.5rem;
    justify-content: flex-end;
}

.pdf-generator-form {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 0.5rem;
    padding: 1.5rem;
    max-width: 600px;
    margin: 0 auto;
}

.form-group {
    margin-bottom: 1rem;
}

.form-actions {
    margin-top: 1.5rem;
    text-align: right;
}

.chart-section {
    margin: 2rem 0;
    page-break-inside: avoid;
}

.chart-placeholder {
    text-align: center;
    padding: 2rem;
    background: #f9fafb;
    border: 1px dashed #d1d5db;
    border-radius: 0.5rem;
    color: #6b7280;
}

.chart-data-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 1rem;
    font-size: 0.875rem;
}

.chart-data-table th,
.chart-data-table td {
    border: 1px solid #d1d5db;
    padding: 0.5rem;
    text-align: left;
}

.chart-data-table th {
    background-color: #f3f4f6;
    font-weight: 600;
}
```

### Responsive Design
```css
@media (max-width: 768px) {
    .chart-container {
        height: 300px;
        padding: 0.5rem;
    }
    
    .pdf-generator-form {
        padding: 1rem;
        margin: 0.5rem;
    }
    
    .chart-data-table {
        font-size: 0.75rem;
    }
    
    .chart-data-table th,
    .chart-data-table td {
        padding: 0.25rem;
    }
}

@media (max-width: 480px) {
    .chart-container {
        height: 250px;
    }
    
    .chart-actions {
        flex-direction: column;
    }
    
    .chart-actions > * {
        width: 100%;
    }
}
```

## Accessibility Features

### ARIA Attributes for Charts
```blade
<canvas 
    id="accessible-chart-{{ $chartId }}"
    role="img"
    aria-label="Chart showing survey responses for {{ $questionText }}"
    aria-describedby="chart-desc-{{ $chartId }}"
></canvas>

<div id="chart-desc-{{ $chartId }}" class="sr-only">
    Survey responses for "{{ $questionText }}". 
    @foreach($chartData['data_table'] as $row)
        {{ $row['label'] }}: {{ $row['count'] }} responses ({{ $row['percentage'] }}%).
    @endforeach
</div>
```

### Keyboard Navigation
```javascript
document.addEventListener('DOMContentLoaded', function() {
    const chartCanvases = document.querySelectorAll('.chart-container canvas');
    
    chartCanvases.forEach(canvas => {
        canvas.setAttribute('tabindex', '0');
        canvas.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                // Trigger chart export or other action
                exportChartToPng(canvas.id.replace('chart-canvas-', ''));
            }
        });
    });
});
```

## Integration with Other Modules

### Integration with Quaeris Module
```blade
{{-- Survey PDF Generation Interface --}}
<div class="survey-pdf-generator">
    <h2>Generate Survey PDF Report</h2>
    
    <x-ui::form wire:submit.prevent="generateSurveyPdf">
        <div class="form-group">
            <x-ui::label for="survey_pdf_template">PDF Template</x-ui::label>
            <x-ui::select 
                id="survey_pdf_template" 
                wire:model="selectedTemplate"
            >
                <option value="">Select a template</option>
                @foreach($surveyPdfTemplates as $template)
                    <option value="{{ $template->id }}">{{ $template->name }}</option>
                @endforeach
            </x-ui::select>
        </div>
        
        <div class="form-group">
            <x-ui::label>Include Charts</x-ui::label>
            <x-ui::checkbox 
                wire:model="includeCharts"
                id="include_charts"
            />
            <x-ui::label for="include_charts">Show charts in report</x-ui::label>
        </div>
        
        <div class="form-group">
            <x-ui::label for="chart_engine">Chart Engine</x-ui::label>
            <x-ui::select 
                id="chart_engine" 
                wire:model="chartEngine"
            >
                <option value="chartjs">Chart.js</option>
                <option value="jpgraph">JpGraph</option>
            </x-ui::select>
        </div>
        
        <div class="form-actions">
            <x-ui::button type="submit" class="btn-primary">
                Generate Report
            </x-ui::button>
        </div>
    </x-ui::form>
</div>
```

### Integration with Chart Module
```blade
{{-- Chart Configuration Interface --}}
<div class="chart-configurator">
    <h3>Configure Chart</h3>
    
    <x-ui::form wire:submit.prevent="updateChartConfig">
        <div class="form-group">
            <x-ui::label for="chart_type">Chart Type</x-ui::label>
            <x-ui::select 
                id="chart_type" 
                wire:model="chart.type"
            >
                <option value="bar1">Vertical Bar</option>
                <option value="bar2">Vertical Bar (Styled)</option>
                <option value="bar3">Vertical Bar (Detailed)</option>
                <option value="horizbar1">Horizontal Bar</option>
                <option value="horizbar2">Horizontal Bar (Styled)</option>
                <option value="pie1">Pie Chart</option>
                <option value="pieAvg">Pie Chart with Average</option>
                <option value="line1">Line Chart</option>
                <option value="lineSubQuestion">Line Chart (Sub-questions)</option>
            </x-ui::select>
        </div>
        
        <div class="form-group">
            <x-ui::label for="chart_width">Width</x-ui::label>
            <x-ui::input 
                id="chart_width" 
                type="number" 
                wire:model="chart.width"
                min="400"
                max="1200"
            />
        </div>
        
        <div class="form-group">
            <x-ui::label for="chart_height">Height</x-ui::label>
            <x-ui::input 
                id="chart_height" 
                type="number" 
                wire:model="chart.height"
                min="200"
                max="800"
            />
        </div>
        
        <div class="form-group">
            <x-ui::label for="chart_color">Color</x-ui::label>
            <x-ui::input 
                id="chart_color" 
                type="color" 
                wire:model="chart.list_color"
            />
        </div>
        
        <div class="form-actions">
            <x-ui::button type="submit" class="btn-primary">
                Update Chart
            </x-ui::button>
        </div>
    </x-ui::form>
</div>
```

## Advanced PDF Features

### Custom PDF Templates with Dual Approach Support
```blade
{{-- Custom PDF Template with Advanced Features and Approach Selection --}}
<div class="pdf-template advanced" 
     style="font-family: Arial, sans-serif; max-width: 21cm; margin: 0 auto; background: white; padding: 2cm;">
    
    <header class="pdf-header">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <div>
                <h1 style="font-size: 1.5em; margin: 0; color: #1f2937;">{{ $title }}</h1>
                <p style="margin: 0.5em 0 0; color: #6b7280;">Survey ID: {{ $surveyId }} | Data Approach: {{ $dataApproach }}</p>
            </div>
            <div style="text-align: right;">
                <p style="margin: 0;">Report generated on</p>
                <p style="font-size: 1.2em; font-weight: bold; margin: 0;">{{ $date->format('F j, Y') }}</p>
            </div>
        </div>
        <hr style="margin: 1em 0; border: none; border-top: 1px solid #e5e7eb;">
    </header>
    
    <main class="pdf-content">
        <section class="executive-summary" style="background: #f9fafb; padding: 1em; border-radius: 0.5em; margin-bottom: 2em;">
            <h2 style="font-size: 1.2em; margin-top: 0;">Executive Summary</h2>
            <p>Total responses: {{ $totalResponses }}</p>
            <p>Date range: {{ $dateRange }}</p>
            <p>Data approach: {{ $dataApproach }} (Dynamic Model: {{ $dataApproach === 'dynamic' ? 'Direct field access' : 'Normalized EAV' }})</p>
        </section>
        
        @foreach($charts as $chart)
            <section class="chart-section" style="margin-bottom: 2em;">
                <h2 style="font-size: 1.1em; margin-top: 0; color: #1f2937;">{{ $chart['title'] }}</h2>
                
                @if($chart['image_path'])
                    <div style="display: flex; align-items: flex-start; gap: 1em; margin: 1em 0;">
                        <img src="{{ public_path($chart['image_path']) }}" 
                             alt="{{ $chart['title'] }}"
                             style="width: 60%; height: auto; border: 1px solid #ddd; border-radius: 0.25em;">
                        
                        @if($chart['data_table'])
                            <div style="flex: 1;">
                                <h3 style="font-size: 1em; margin-top: 0;">Detailed Data</h3>
                                <table style="width: 100%; border-collapse: collapse; font-size: 0.9em;">
                                    <thead>
                                        <tr style="background-color: #f3f4f6;">
                                            <th style="border: 1px solid #d1d5db; padding: 0.5em; text-align: left;">Response</th>
                                            <th style="border: 1px solid #d1d5db; padding: 0.5em; text-align: right;">Count</th>
                                            <th style="border: 1px solid #d1d5db; padding: 0.5em; text-align: right;">%</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($chart['data_table'] as $row)
                                            <tr>
                                                <td style="border: 1px solid #d1d5db; padding: 0.5em;">{{ $row['label'] }}</td>
                                                <td style="border: 1px solid #d1d5db; padding: 0.5em; text-align: right;">{{ $row['count'] }}</td>
                                                <td style="border: 1px solid #d1d5db; padding: 0.5em; text-align: right;">{{ $row['percentage'] }}%</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                @else
                    <div class="chart-placeholder" style="text-align: center; padding: 2em; background: #fef2f2; border: 1px dashed #fecaca; border-radius: 0.5em; color: #dc2626;">
                        <p>No data available for this chart</p>
                    </div>
                @endif
            </section>
        @endforeach
    </main>
    
    <footer class="pdf-footer" style="margin-top: 2em; padding-top: 1em; border-top: 1px solid #e5e7eb; text-align: center; color: #6b7280; font-size: 0.9em;">
        <p>Page <span class="page-number"></span> of <span class="total-pages"></span></p>
        <p>Generated by Laraxot Survey System | Data Approach: {{ $dataApproach }}</p>
    </footer>
</div>
```

### Backend Implementation for Dual Approach PDF Generation
```php
use Modules\Limesurvey\Models\SurveyResponse;
use Modules\Limesurvey\Models\SurveyFlipResponse;

class DualApproachPdfGenerator
{
    public function generatePdfWithCharts(array $chartData, string $surveyId, string $approach = 'dynamic', array $options = []): string
    {
        $chartGenerator = new JpGraphGenerator();
        $chartImages = [];
        
        foreach ($chartData as $index => $chart) {
            if ($approach === 'flip') {
                // Use SurveyFlipResponse (EAV approach)
                $imagePath = $chartGenerator->generateChartFromFlipData(
                    $chart,
                    $surveyId,
                    $chart['question_id'] ?? '',
                    $chart['title'] ?? 'Chart'
                );
            } else {
                // Use SurveyResponse (dynamic table approach)
                $imagePath = $chartGenerator->generateChartFromSurveyData(
                    $chart,
                    $surveyId,
                    $chart['field_name'] ?? '',
                    $chart['title'] ?? 'Chart'
                );
            }
            
            $chartImages[] = $imagePath;
        }
        
        $html = $this->buildPdfHtml($chartData, $chartImages, $approach);
        
        $html2pdf = new Html2Pdf('L', 'A4', 'en');
        $html2pdf->setTestIsImage(true);
        $html2pdf->setDefaultFont('Arial');
        $html2pdf->writeHTML($html);
        
        $filename = 'survey_report_' . $surveyId . '_' . $approach . '_' . date('Y-m-d') . '.pdf';
        $path = storage_path('app/reports/' . $filename);
        $html2pdf->output($path, 'F');
        
        $this->cleanupTempImages($chartImages);
        
        return $path;
    }
    
    public function generateComparisonPdf(array $chartData, string $surveyId): string
    {
        $chartGenerator = new JpGraphGenerator();
        $chartImages = [];
        
        foreach ($chartData as $index => $chart) {
            // Generate charts using both approaches for comparison
            $imagePath = $chartGenerator->generateComparisonChart(
                $chart,
                $surveyId,
                $chart['question_id'] ?? '',
                $chart['field_name'] ?? '',
                $chart['title'] ?? 'Chart'
            );
            
            $chartImages[] = $imagePath;
        }
        
        $html = $this->buildComparisonPdfHtml($chartData, $chartImages);
        
        $html2pdf = new Html2Pdf('L', 'A4', 'en');
        $html2pdf->setTestIsImage(true);
        $html2pdf->setDefaultFont('Arial');
        $html2pdf->writeHTML($html);
        
        $filename = 'survey_comparison_report_' . $surveyId . '_' . date('Y-m-d') . '.pdf';
        $path = storage_path('app/reports/' . $filename);
        $html2pdf->output($path, 'F');
        
        $this->cleanupTempImages($chartImages);
        
        return $path;
    }
    
    private function buildPdfHtml(array $chartData, array $chartImages, string $approach): string
    {
        $html = '<page backtop="20mm" backbottom="20mm" backleft="15mm" backright="15mm">';
        $html .= '<h1 style="text-align: center; font-size: 18pt; margin-bottom: 10px;">Survey Report</h1>';
        $html .= '<p style="text-align: center; margin-bottom: 10px;">Survey ID: ' . e($chartData[0]['survey_id'] ?? 'N/A') . ' | Data Approach: ' . ucfirst($approach) . '</p>';
        $html .= '<p style="text-align: center; margin-bottom: 20px;">Generated on: ' . date('F j, Y \a\t g:i A') . '</p>';
        
        foreach ($chartData as $index => $data) {
            if (isset($chartImages[$index])) {
                $html .= '<div style="margin: 20px 0; page-break-inside: avoid;">';
                $html .= '<h2 style="font-size: 14pt; margin-bottom: 10px;">' . e($data['title']) . '</h2>';
                $html .= '<img src="' . public_path($chartImages[$index]) . '" style="width: 100%; height: auto; border: 1px solid #ddd;">';
                
                if (!empty($data['data_table'])) {
                    $html .= '<table style="width: 100%; border-collapse: collapse; margin-top: 10px; font-size: 0.8em;">';
                    $html .= '<thead><tr style="background-color: #f3f4f6;"><th style="border: 1px solid #d1d5db; padding: 0.5em; text-align: left;">Response</th><th style="border: 1px solid #d1d5db; padding: 0.5em; text-align: right;">Count</th><th style="border: 1px solid #d1d5db; padding: 0.5em; text-align: right;">%</th></tr></thead>';
                    $html .= '<tbody>';
                    
                    foreach ($data['data_table'] as $row) {
                        $html .= '<tr>';
                        $html .= '<td style="border: 1px solid #d1d5db; padding: 0.5em;">' . e($row['label']) . '</td>';
                        $html .= '<td style="border: 1px solid #d1d5db; padding: 0.5em; text-align: right;">' . e($row['count']) . '</td>';
                        $html .= '<td style="border: 1px solid #d1d5db; padding: 0.5em; text-align: right;">' . e($row['percentage']) . '%</td>';
                        $html .= '</tr>';
                    }
                    
                    $html .= '</tbody></table>';
                }
                
                $html .= '</div>';
            }
        }
        
        $html .= '</page>';
        
        return $html;
    }
    
    private function buildComparisonPdfHtml(array $chartData, array $chartImages): string
    {
        $html = '<page backtop="20mm" backbottom="20mm" backleft="15mm" backright="15mm">';
        $html .= '<h1 style="text-align: center; font-size: 18pt; margin-bottom: 10px;">Survey Data Comparison Report</h1>';
        $html .= '<p style="text-align: center; margin-bottom: 10px;">Survey ID: ' . e($chartData[0]['survey_id'] ?? 'N/A') . '</p>';
        $html .= '<p style="text-align: center; margin-bottom: 20px;">Comparing Dynamic Model vs Flip Approach | Generated on: ' . date('F j, Y \a\t g:i A') . '</p>';
        
        foreach ($chartData as $index => $data) {
            if (isset($chartImages[$index])) {
                $html .= '<div style="margin: 20px 0; page-break-inside: avoid;">';
                $html .= '<h2 style="font-size: 14pt; margin-bottom: 10px;">' . e($data['title']) . '</h2>';
                $html .= '<img src="' . public_path($chartImages[$index]) . '" style="width: 100%; height: auto; border: 1px solid #ddd;">';
                $html .= '<p style="text-align: center; font-style: italic;">Comparison of Dynamic Model (blue) vs Flip Approach (red)</p>';
                $html .= '</div>';
            }
        }
        
        $html .= '</page>';
        
        return $html;
    }
}
```

## Performance Optimization

### Chart Caching Component
```php
use Illuminate\Support\Facades\Cache;

class CachedChartComponent
{
    public function getChartWithCache(string $surveyId, string $fieldName, array $options = []): array
    {
        $cacheKey = "ui_chart_{$surveyId}_{$fieldName}_" . md5(serialize($options));
        $ttl = now()->addMinutes(30); // Cache for 30 minutes
        
        return Cache::remember($cacheKey, $ttl, function() use ($surveyId, $fieldName, $options) {
            // Generate chart data using dynamic models
            return $this->generateChartData($surveyId, $fieldName, $options);
        });
    }
    
    private function generateChartData(string $surveyId, string $fieldName, array $options): array
    {
        use Modules\Limesurvey\Models\SurveyResponse;
        
        $query = SurveyResponse::getResponsesForSurvey($surveyId)
            ->select([
                DB::raw("{$fieldName} as answer"),
                DB::raw('COUNT(*) as count')
            ])
            ->whereNotNull($fieldName)
            ->groupBy($fieldName)
            ->orderBy('count', 'desc');
            
        if (isset($options['date_from'])) {
            $query->where('submitdate', '>=', $options['date_from']);
        }
        
        if (isset($options['date_to'])) {
            $query->where('submitdate', '<=', $options['date_to']);
        }
        
        if (isset($options['limit'])) {
            $query->limit($options['limit']);
        }
        
        $results = $query->get();
        
        $total = $results->sum('count');
        
        $dataTable = $results->map(function($item) use ($total) {
            return [
                'label' => $item->answer,
                'count' => $item->count,
                'percentage' => $total > 0 ? round(($item->count / $total) * 100, 2) : 0
            ];
        });
        
        return [
            'labels' => $results->pluck('answer')->toArray(),
            'values' => $results->pluck('count')->toArray(),
            'data_table' => $dataTable->toArray(),
            'total' => $total
        ];
    }
}
```

## Security Considerations
- **Input Validation**: Validate all chart configuration inputs
- **File Security**: Secure chart image file paths and access
- **XSS Prevention**: Sanitize all data before rendering
- **PDF Content**: Validate HTML content before PDF generation
- **Dynamic Model Access**: Validate survey IDs before accessing dynamic tables
- **CSRF Protection**: Implement CSRF protection for all forms

## Performance Optimization
1. **Caching**: Cache chart data and configurations
2. **Asynchronous Processing**: Generate large charts in background jobs
3. **Image Optimization**: Optimize chart images for size and quality
4. **Memory Management**: Monitor memory usage for large datasets
5. **Database Indexing**: Proper indexing for survey response tables

## Troubleshooting
Common issues and solutions:
- **Chart not displaying**: Check file permissions and paths
- **PDF generation failures**: Verify PDF library dependencies
- **Performance issues**: Implement proper caching and queuing
- **Font rendering**: Ensure proper font libraries are installed
- **Dynamic model access**: Validate survey IDs before accessing dynamic tables
- **Memory issues**: Monitor and adjust memory limits for large reports

## Best Practices
1. **Responsive Design**: Ensure components work on all device sizes
2. **Accessibility**: Implement proper ARIA attributes and keyboard navigation
3. **Performance**: Use caching and async processing for large datasets
4. **Security**: Validate all inputs and secure file paths
5. **Dynamic Models**: Always use dynamic models (SurveyResponse) for LimeSurvey data access
6. **Error Handling**: Implement comprehensive error handling
7. **Testing**: Test components with various data types and edge cases

## Related Modules
- [Chart Module](../Chart/docs/index.md) - Chart generation and data processing
- [Quaeris Module](../Quaeris/docs/index.md) - Survey management and question charts
- [LimeSurvey Module](../Limesurvey/docs/index.md) - Survey data access with dynamic models
- [Xot Module](../Xot/docs/index.md) - Base UI infrastructure and component patterns

## Statistical Analysis for Question Type Y

### Enhanced Statistical Widgets
For question type Y (Yes/No responses), the system provides enhanced statistical analysis capabilities:

```php
namespace Modules\Quaeris\Filament\Widgets;

use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Modules\Limesurvey\Models\SurveyResponse;
use Modules\Quaeris\Models\QuestionChart;
use Modules\Xot\Filament\Widgets\XotBaseTableWidget;

class QuestionChartAnswersYTypeWidget extends XotBaseTableWidget
{
    public ?QuestionChart $record = null;

    public function getTableColumns(): array
    {
        if ($this->record && $this->record->question_type === 'Y') {
            return [
                TextColumn::make('_id')
                    ->badge()
                    ->color('gray')
                    ->sortable(),
                TextColumn::make('submitdate')
                    ->dateTime('Y-m-d H:i:s')
                    ->sortable(),
                TextColumn::make('label'),
                TextColumn::make('value')->badge(),
                TextColumn::make('Y_count')->badge()->label('Yes Count'),
                TextColumn::make('N_count')->badge()->label('No Count'),
                TextColumn::make('answer'),
                TextColumn::make('answer_lang'),
                TextColumn::make('yes_percentage')
                    ->label('Yes %')
                    ->formatStateUsing(function ($record) {
                        if (isset($record->Y_count) && isset($record->total_count) && $record->total_count > 0) {
                            return round(($record->Y_count / $record->total_count) * 100, 2) . '%';
                        }
                        return 'N/A';
                    }),
            ];
        }
        
        // Fallback to default columns for non-Y types
        return parent::getTableColumns();
    }

    protected function getTableQuery(): Builder
    {
        if ($this->record && $this->record->question_type === 'Y') {
            $field_name = $this->record->field_name;
            $qid = $this->record->question;
            
            return SurveyResponse::getResponsesForSurvey($this->record->surveyId)
                ->withAnswersLabel($qid, $field_name)
                ->selectRaw("
                    submitdate,
                    {$field_name} as value,
                    SUM({$field_name} = 'Y') as Y_count,
                    SUM({$field_name} = 'N') as N_count,
                    COUNT(*) as total_count,
                    (SUM({$field_name} = 'Y') * 100.0 / COUNT(*)) as yes_percentage
                ")
                ->whereNotNull($field_name)
                ->groupBy('submitdate', $field_name)
                ->orderBy('submitdate', 'desc');
        }
        
        // Fallback to default query for non-Y types
        return parent::getTableQuery();
    }
}
```

### Statistical Chart Generation for Y Type Questions
For question type Y, specialized chart generation includes percentage calculations:

```php
class YTypeChartGenerator
{
    public function generateYTypeChart(string $surveyId, string $fieldName): array
    {
        $results = SurveyResponse::getResponsesForSurvey($surveyId)
            ->select([
                DB::raw("{$fieldName} as answer"),
                DB::raw('COUNT(*) as count')
            ])
            ->whereNotNull($fieldName)
            ->groupBy($fieldName)
            ->get();
        
        $total = $results->sum('count');
        
        $labels = [];
        $values = [];
        $percentages = [];
        
        foreach ($results as $result) {
            $labels[] = $result->answer;
            $values[] = $result->count;
            $percentages[] = $total > 0 ? round(($result->count / $total) * 100, 2) : 0;
        }
        
        // Calculate average for Y type (percentage of 'Y' responses)
        $yesCount = collect($results)->firstWhere('answer', 'Y')?->count ?? 0;
        $averagePercentage = $total > 0 ? round(($yesCount / $total) * 100, 2) : 0;
        
        return [
            'labels' => $labels,
            'values' => $values,
            'percentages' => $percentages,
            'total' => $total,
            'average_percentage' => $averagePercentage,
            'chart_type' => 'pie' // or 'bar' depending on preference
        ];
    }
    
    public function generateYTypeTrendChart(string $surveyId, string $fieldName, string $groupBy = 'date:Y-m'): array
    {
        $sqlGroupBy = $this->getSql($surveyId, $groupBy, 'name');
        
        $results = SurveyResponse::getResponsesForSurvey($surveyId)
            ->selectRaw("
                {$sqlGroupBy} as period,
                COUNT(*) as total,
                SUM(CASE WHEN {$fieldName} = 'Y' THEN 1 ELSE 0 END) as yes_count,
                SUM(CASE WHEN {$fieldName} = 'N' THEN 1 ELSE 0 END) as no_count,
                AVG(CASE WHEN {$fieldName} = 'Y' THEN 1 ELSE 0 END) * 100 as percentage
            ")
            ->whereNotNull($fieldName)
            ->groupBy(DB::raw($sqlGroupBy))
            ->orderBy('period')
            ->get();
        
        return [
            'labels' => $results->pluck('period')->toArray(),
            'values' => $results->pluck('percentage')->toArray(),
            'total_responses' => $results->pluck('total')->toArray(),
            'yes_counts' => $results->pluck('yes_count')->toArray(),
            'no_counts' => $results->pluck('no_count')->toArray(),
            'chart_type' => 'line'
        ];
    }
}
```

### UI Components for Y Type Statistics
Specialized UI components for displaying statistics of Y type questions:

```blade
{{-- Y Type Statistics Component --}}
<div class="y-type-statistics" x-data="yTypeStats({{ $surveyId }}, {{ $questionId }})">
    <div class="stats-grid">
        <div class="stat-card">
            <h3>Total Responses</h3>
            <p class="stat-value" x-text="stats.total"></p>
        </div>
        
        <div class="stat-card">
            <h3>Yes Responses</h3>
            <p class="stat-value" x-text="stats.yes_count"></p>
            <p class="stat-subtext" x-text="`(${stats.yes_percentage}%)`"></p>
        </div>
        
        <div class="stat-card">
            <h3>No Responses</h3>
            <p class="stat-value" x-text="stats.no_count"></p>
            <p class="stat-subtext" x-text="`(${stats.no_percentage}%)`"></p>
        </div>
        
        <div class="stat-card">
            <h3>Average</h3>
            <p class="stat-value" x-text="`${stats.average_percentage}%`"></p>
            <p class="stat-subtext">Yes responses</p>
        </div>
    </div>
    
    <div class="chart-container">
        <canvas id="y-type-chart" width="400" height="200"></canvas>
    </div>
    
    <script>
        function yTypeStats(surveyId, questionId) {
            return {
                stats: {
                    total: 0,
                    yes_count: 0,
                    no_count: 0,
                    yes_percentage: 0,
                    no_percentage: 0,
                    average_percentage: 0
                },
                
                async init() {
                    const response = await fetch(`/api/stats/y-type/${surveyId}/${questionId}`);
                    const data = await response.json();
                    this.stats = data;
                    this.renderChart();
                },
                
                renderChart() {
                    const ctx = document.getElementById('y-type-chart').getContext('2d');
                    
                    new Chart(ctx, {
                        type: 'doughnut',
                        data: {
                            labels: ['Yes', 'No'],
                            datasets: [{
                                data: [this.stats.yes_percentage, this.stats.no_percentage],
                                backgroundColor: [
                                    '#10B981',  // Green for Yes
                                    '#EF4444'   // Red for No
                                ]
                            }]
                        },
                        options: {
                            responsive: true,
                            plugins: {
                                legend: {
                                    position: 'bottom'
                                },
                                title: {
                                    display: true,
                                    text: 'Yes/No Distribution'
                                }
                            }
                        }
                    });
                }
            };
        }
    </script>
</div>
```

---

## Fonte: `docs/infolist-schema-guidelines.md`

# Linee Guida per l'Implementazione di getInfolistSchema

## Requisiti Fondamentali

La funzione `getInfolistSchema()` deve **sempre** restituire un array con chiavi di tipo stringa. Questo documento fornisce le linee guida per garantire un'implementazione corretta e coerente in tutto il progetto.

## Implementazione Corretta

### Struttura Base

L'unico approccio corretto per implementare `getInfolistSchema()` è utilizzare array associativi con chiavi di tipo stringa:

```php
/**
 * Restituisce lo schema dell'infolist per la visualizzazione dei dettagli del record.
 *
 * @return array<string, \Filament\Infolists\Components\Component>
 */
protected function getInfolistSchema(): array
{
    return [
        'id' => TextEntry::make('id'),
        'nome' => TextEntry::make('nome'),
        'email' => TextEntry::make('email'),
        // Altri componenti...
    ];
}
```

### Documentazione PHPDoc Corretta

Per PHPStan livello 9 e superiore, è fondamentale documentare correttamente il tipo di array restituito:

```php
/**
 * Restituisce lo schema dell'infolist per la visualizzazione dei dettagli del record.
 *
 * @return array<string, \Filament\Infolists\Components\Component>
 */
protected function getInfolistSchema(): array
```

## Esempi Pratici

### Struttura con Sezioni e Griglie

```php
/**
 * Restituisce lo schema dell'infolist per la visualizzazione dei dettagli del record.
 *
 * @return array<string, \Filament\Infolists\Components\Component>
 */
protected function getInfolistSchema(): array
{
    return [
        'informazioni_personali' => Section::make('Informazioni Personali')
            ->schema([
                'grid0'=>Grid::make(['default' => 2])
                    ->schema([
                        'nome'=>TextEntry::make('nome')
                            ,
                        'cognome'=>TextEntry::make('cognome')
                            ,
                        'email'=>TextEntry::make('email')
                            ,
                        'telefono'=>TextEntry::make('telefono')
                            ,
                    ]),
            ]),

        'dettagli_account' => Section::make('Dettagli Account')
            ->schema([
                // Altri componenti...
            ]),
    ];
}
```

### Struttura con Componenti Personalizzati

```php
/**
 * Restituisce lo schema dell'infolist per la visualizzazione dei dettagli del record.
 *
 * @return array<string, \Filament\Infolists\Components\Component>
 */
protected function getInfolistSchema(): array
{
    return [
        'info_personali' => Section::make('Informazioni Personali')
            ->schema([
                // Componenti per informazioni personali...
            ]),
        'dettagli_account' => Section::make('Dettagli Account')
            ->schema([
                // Componenti per dettagli account...
            ]),
        'preferenze' => Section::make('Preferenze')
            ->schema([
                // Componenti per preferenze...
            ]),
    ];
}
```

## Vantaggi dell'Uso di Chiavi di Tipo Stringa

1. **Accesso Diretto ai Componenti**: Le chiavi di tipo stringa consentono di accedere direttamente ai componenti dell'array
2. **Maggiore Leggibilità**: Il codice è più chiaro e facile da comprendere
3. **Prevenzione di Errori**: Evita problemi quando si accede ai componenti tramite chiave
4. **Compatibilità con PHPStan**: Aiuta a superare le verifiche di PHPStan di livello 9 e 10

## Casi Speciali

### Combinazione di Components e Layouts

Quando si utilizzano sia componenti di visualizzazione che componenti di layout (Section, Grid, etc.), è importante mantenere sempre chiavi di tipo stringa:

```php
/**
 * Restituisce lo schema dell'infolist per la visualizzazione dei dettagli del record.
 *
 * @return array<string, \Filament\Infolists\Components\Component>
 */
protected function getInfolistSchema(): array
{
    return [
        'identificativo' => TextEntry::make('id'),
        'informazioni' => Section::make('Informazioni')
            ->schema([
                // Componenti all'interno della sezione...
            ]),
    ];
}
```

### Array con Sezioni Generate Dinamicamente

Quando si generano sezioni dinamicamente, è importante assegnare chiavi stringa significative:

```php
/**
 * Restituisce lo schema dell'infolist per la visualizzazione dei dettagli del record.
 *
 * @return array<string, \Filament\Infolists\Components\Component>
 */
public function getInfolistSchema(): array
{
    $sections = [];

    // Aggiungiamo dinamicamente le sezioni con chiavi stringa
    $sections['informazioni_base'] = Section::make('Informazioni Base')
        ->schema([
            // Componenti...
        ]);

    if ($this->record->hasDocuments()) {
        $sections['documenti'] = Section::make('Documenti')
            ->schema([
                // Componenti per documenti...
            ]);
    }

    return $sections;
}
```

## Migrando da Array Numerici ad Array Associativi

Se hai implementazioni esistenti che utilizzano array numerici, segui questi passaggi per correggerle:

1. Identifica tutti i componenti nell'array
2. Assegna a ciascun componente una chiave stringa significativa
3. Aggiorna il PHPDoc per specificare `@return array<string, \Filament\Infolists\Components\Component>`
4. Testa la vista per assicurarti che funzioni correttamente

### Prima:
```php
return [
    TextEntry::make('id'),
    TextEntry::make('nome'),
];
```

### Dopo:
```php
return [
    'id_entry' => TextEntry::make('id'),
    'nome_entry' => TextEntry::make('nome'),
];
```

## Migliori Pratiche

1. **Usa SEMPRE Chiavi di Tipo Stringa**: Non utilizzare mai array sequenziali con indici numerici impliciti
2. **Documentazione PHPDoc Accurata**: Specifica sempre `@return array<string, \Filament\Infolists\Components\Component>`
3. **Nomi Significativi per le Chiavi**: Scegli nomi di chiave che riflettano il contenuto o lo scopo del componente
4. **Rispetta la Struttura di Filament**: Segui le convenzioni di Filament per la struttura dei componenti

## Conclusione

Seguendo queste linee guida, garantirai un'implementazione corretta e coerente del metodo `getInfolistSchema()`, facilitando la manutenzione del codice e prevenendo errori di tipo rilevati da PHPStan. Ricorda: usa **sempre** chiavi di tipo stringa per gli array restituiti.
# Linee Guida per l'Implementazione di getInfolistSchema

## Requisiti Fondamentali

La funzione `getInfolistSchema()` deve **sempre** restituire un array con chiavi di tipo stringa. Questo documento fornisce le linee guida per garantire un'implementazione corretta e coerente in tutto il progetto.

## Implementazione Corretta

### Struttura Base

L'unico approccio corretto per implementare `getInfolistSchema()` è utilizzare array associativi con chiavi di tipo stringa:

```php
/**
 * Restituisce lo schema dell'infolist per la visualizzazione dei dettagli del record.
 *
 * @return array<string, \Filament\Infolists\Components\Component>
 */
protected function getInfolistSchema(): array
{
    return [
        'id' => TextEntry::make('id'),
        'nome' => TextEntry::make('nome'),
        'email' => TextEntry::make('email'),
        // Altri componenti...
    ];
}
```

### Documentazione PHPDoc Corretta

Per PHPStan livello 9 e superiore, è fondamentale documentare correttamente il tipo di array restituito:

```php
/**
 * Restituisce lo schema dell'infolist per la visualizzazione dei dettagli del record.
 *
 * @return array<string, \Filament\Infolists\Components\Component>
 */
protected function getInfolistSchema(): array
```

## Esempi Pratici

### Struttura con Sezioni e Griglie

```php
/**
 * Restituisce lo schema dell'infolist per la visualizzazione dei dettagli del record.
 *
 * @return array<string, \Filament\Infolists\Components\Component>
 */
protected function getInfolistSchema(): array
{
    return [
        'informazioni_personali' => Section::make('Informazioni Personali')
            ->schema([
                'grid0'=>Grid::make(['default' => 2])
                    ->schema([
                        'nome'=>TextEntry::make('nome')
                            ,
                        'cognome'=>TextEntry::make('cognome')
                            ,
                        'email'=>TextEntry::make('email')
                            ,
                        'telefono'=>TextEntry::make('telefono')
                            ,
                    ]),
            ]),

        'dettagli_account' => Section::make('Dettagli Account')
            ->schema([
                // Altri componenti...
            ]),
    ];
}
```

### Struttura con Componenti Personalizzati

```php
/**
 * Restituisce lo schema dell'infolist per la visualizzazione dei dettagli del record.
 *
 * @return array<string, \Filament\Infolists\Components\Component>
 */
protected function getInfolistSchema(): array
{
    return [
        'info_personali' => Section::make('Informazioni Personali')
            ->schema([
                // Componenti per informazioni personali...
            ]),
        'dettagli_account' => Section::make('Dettagli Account')
            ->schema([
                // Componenti per dettagli account...
            ]),
        'preferenze' => Section::make('Preferenze')
            ->schema([
                // Componenti per preferenze...
            ]),
    ];
}
```

## Vantaggi dell'Uso di Chiavi di Tipo Stringa

1. **Accesso Diretto ai Componenti**: Le chiavi di tipo stringa consentono di accedere direttamente ai componenti dell'array
2. **Maggiore Leggibilità**: Il codice è più chiaro e facile da comprendere
3. **Prevenzione di Errori**: Evita problemi quando si accede ai componenti tramite chiave
4. **Compatibilità con PHPStan**: Aiuta a superare le verifiche di PHPStan di livello 9 e 10

## Casi Speciali

### Combinazione di Components e Layouts

Quando si utilizzano sia componenti di visualizzazione che componenti di layout (Section, Grid, etc.), è importante mantenere sempre chiavi di tipo stringa:

```php
/**
 * Restituisce lo schema dell'infolist per la visualizzazione dei dettagli del record.
 *
 * @return array<string, \Filament\Infolists\Components\Component>
 */
protected function getInfolistSchema(): array
{
    return [
        'identificativo' => TextEntry::make('id'),
        'informazioni' => Section::make('Informazioni')
            ->schema([
                // Componenti all'interno della sezione...
            ]),
    ];
}
```

### Array con Sezioni Generate Dinamicamente

Quando si generano sezioni dinamicamente, è importante assegnare chiavi stringa significative:

```php
/**
 * Restituisce lo schema dell'infolist per la visualizzazione dei dettagli del record.
 *
 * @return array<string, \Filament\Infolists\Components\Component>
 */
public function getInfolistSchema(): array
{
    $sections = [];

    // Aggiungiamo dinamicamente le sezioni con chiavi stringa
    $sections['informazioni_base'] = Section::make('Informazioni Base')
        ->schema([
            // Componenti...
        ]);

    if ($this->record->hasDocuments()) {
        $sections['documenti'] = Section::make('Documenti')
            ->schema([
                // Componenti per documenti...
            ]);
    }

    return $sections;
}
```

## Migrando da Array Numerici ad Array Associativi

Se hai implementazioni esistenti che utilizzano array numerici, segui questi passaggi per correggerle:

1. Identifica tutti i componenti nell'array
2. Assegna a ciascun componente una chiave stringa significativa
3. Aggiorna il PHPDoc per specificare `@return array<string, \Filament\Infolists\Components\Component>`
4. Testa la vista per assicurarti che funzioni correttamente

### Prima:
```php
return [
    TextEntry::make('id'),
    TextEntry::make('nome'),
];
```

### Dopo:
```php
return [
    'id_entry' => TextEntry::make('id'),
    'nome_entry' => TextEntry::make('nome'),
];
```

## Migliori Pratiche

1. **Usa SEMPRE Chiavi di Tipo Stringa**: Non utilizzare mai array sequenziali con indici numerici impliciti
2. **Documentazione PHPDoc Accurata**: Specifica sempre `@return array<string, \Filament\Infolists\Components\Component>`
3. **Nomi Significativi per le Chiavi**: Scegli nomi di chiave che riflettano il contenuto o lo scopo del componente
4. **Rispetta la Struttura di Filament**: Segui le convenzioni di Filament per la struttura dei componenti

## Conclusione

Seguendo queste linee guida, garantirai un'implementazione corretta e coerente del metodo `getInfolistSchema()`, facilitando la manutenzione del codice e prevenendo errori di tipo rilevati da PHPStan. Ricorda: usa **sempre** chiavi di tipo stringa per gli array restituiti.


---

## Fonte: `docs/inline-date-picker.md`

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

## ♻️ Manutenzione

- Rafforzata la tipizzazione delle settimane generate (`array<int, array<int, array<string, mixed>>>`).
- Annotazioni esplicite sui container `$weeks` e `$week` per coerenza PHPStan L10.
- Chiusure di dehydratazione rese statiche con gestione esplicita del parametro inutilizzato.
- Verifiche qualità: PHPStan L10 ✅, PHPMD ✅, PHPInsights ✅ (avvisi legacy su proprietà pubbliche già tracciati).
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

## Fonte: `docs/internal-debate-psr4-resolution.md`

# Internal Debate: PSR-4 Autoloading Resolution Strategy

**Date**: 2025-12-15
**Context**: Resolving `composer dumpautoload -o` PSR-4 compliance errors
**Debate Format**: Pro/Con analysis of different approaches

## 🎭 The Debate: Me vs Myself

### **Side A: The Purist (Strict Standards Adherent)**
> "We must follow PSR-4 exactly! One class per file, correct namespaces, no exceptions!"

### **Side B: The Pragmatist (Practical Problem Solver)**
> "We need a working solution that maintains functionality while fixing standards compliance."

## 💭 Thought Process

### Issue 1: Test File with Multiple Classes

**Side A (Purist)**:
- "PSR-4 is clear: one class per file. `BaseCalendarWidgetTest.php` contains `MockCalendarWidget` and `MockEventModel`."
- "This is a clear violation. We must separate them immediately."
- "Test files should only contain test code, not production classes."

**Side B (Pragmatist)**:
- "But these are mock classes used only in tests. They're not production code."
- "Separating them creates more files and complexity for test-only code."
- "Maybe we can use anonymous classes instead?"

**Compromise Reached**:
- Mock classes in test files violate PSR-4 when autoloaded
- Even test-only classes must follow standards if they're being autoloaded
- Solution: Move to separate files in `tests/Mocks/` directory
- Maintains standards while keeping test organization

### Issue 2: Wrong Namespace in UI Files

**Side A (Purist)**:
- "Files in `Modules/UI/app/Filament/Forms/Components/` declare `Modules\Notify\` namespace!"
- "This is completely wrong. Namespace must match directory structure."
- "We must fix all 11 files immediately."

**Side B (Pragmatist)**:
- "But why are they in UI module if they belong to Notify?"
- "Maybe there's a reason - shared components between modules?"
- "Changing namespace might break Notify module functionality."

**Investigation Findings**:
- Notify module `composer.json` references UI module as path repository
- These components are likely shared UI components used by Notify
- But they're physically in UI module, so namespace should be `Modules\UI\`
- Notify module should import them from UI namespace

**Compromise Reached**:
- Files are in UI module, so namespace must be `Modules\UI\`
- Update Notify module imports to use correct namespace
- Maintains physical/virtual alignment (PSR-4 principle)

### Issue 3: Project Philosophy Alignment

**Side A (Purist)**:
- "Xot Philosophy Rule #8: PSR-4: Solo `app/` Directory"
- "Code in `tests/` directory being autoloaded violates this rule"
- "We must uphold the philosophical principles!"

**Side B (Pragmatist)**:
- "But test mocks need to be autoloaded for tests to work"
- "The spirit of the rule is about production code organization"
- "We need a practical solution that works within constraints"

**Philosophical Analysis**:
- Rule #8 primarily addresses production code organization
- Test infrastructure has different requirements
- But PSR-4 compliance is still required for autoloaded classes
- Solution: Organize test mocks properly within `tests/` directory

## ⚖️ Decision Matrix

### Option 1: Do Nothing (Rejected)
- ❌ Violates PSR-4 standards
- ❌ Causes autoloader warnings
- ❌ Sets bad precedent
- ❌ Violates project philosophy

### Option 2: Fix Namespaces Only (Partial Solution)
- ✅ Fixes main namespace issues
- ❌ Leaves test file violation
- ⚠️ Incomplete solution
- ⚠️ Partial standards compliance

### Option 3: Complete Fix (Chosen)
- ✅ Full PSR-4 compliance
- ✅ Maintains functionality
- ✅ Aligns with project philosophy
- ✅ Sets good precedent
- ⚠️ More work required

## 🧠 Learning Points

### Technical Learnings:
1. **PSR-4 is strict**: One class per file, namespace matches directory
2. **Composer merge plugin**: Merges module autoload configurations
3. **Test organization**: Even test classes must follow standards if autoloaded
4. **Namespace consistency**: Critical for autoloader performance

### Philosophical Learnings:
1. **Standards vs Practicality**: Sometimes you need both
2. **Project philosophy**: Guides decisions but needs interpretation
3. **Quality workflow**: Check, fix, document, commit cycle is essential
4. **Knowledge preservation**: Documentation captures decisions and reasoning

### Process Learnings:
1. **Analysis first**: Understand root cause before fixing
2. **Document decisions**: Capture reasoning for future reference
3. **Consider all angles**: Debate different approaches
4. **Implement completely**: Half-measures create technical debt

## 🎯 Final Resolution Strategy

### Phase 1: Test Mock Separation
1. Create `tests/Mocks/` directory
2. Move `MockCalendarWidget` to `tests/Mocks/MockCalendarWidget.php`
3. Move `MockEventModel` to `tests/Mocks/MockEventModel.php`
4. Update test imports

### Phase 2: Namespace Correction
1. For each of 11 files in `UI/app/Filament/Forms/Components/`:
   - Change namespace from `Modules\Notify\` to `Modules\UI\`
   - Update any internal references
2. Check Notify module imports
3. Update imports if needed

### Phase 3: Validation
1. Run `composer dumpautoload -o` - should have zero errors
2. Run PHPStan analysis
3. Run tests for both UI and Notify modules
4. Verify functionality

## 📚 Philosophical Alignment Check

✅ **Xot Religion Rule #8**: Code organization maintained
✅ **Xot Politics Principle #2**: Consistency improved
✅ **Xot Zen Principle #1**: Infrastructure simplified
✅ **Project Standards**: PSR-4 compliance achieved
✅ **Quality Workflow**: Complete check/fix/document cycle

## 🔄 Implementation Mindset

### Remember:
1. **Every change must be checked** with PHPStan, PHPMD, PHPInsights
2. **Documentation must be updated** with learnings
3. **Git workflow must be followed** for version control
4. **Knowledge must be internalized** for future work

### This is not just fixing a bug - it's:
- Upholding project standards
- Preserving architectural integrity
- Building maintainable code
- Creating knowledge assets
- Following established workflow

---

**Decision**: Proceed with complete fix (Option 3). Uphold standards, maintain functionality, follow project philosophy, and document everything.


---

## Fonte: `docs/italian-language-corrections.md`

# Correzioni Lingua Italiana - Opening Hours

## Problema Identificato

Le traduzioni italiane nel file `opening_hours.php` contenevano errori grammaticali e espressioni poco naturali che compromettevano la qualità dell'interfaccia utente.

## Correzioni Applicate

### 1. **Terminologia "Mattina" → "Mattino"**

#### ❌ Prima (Scorretto)
```php
'morning' => 'Mattina',
'headers' => ['morning' => 'Mattina'],
'periods' => ['morning' => 'Mattina'],
'labels' => ['morning' => 'Mattina'],
```

#### ✅ Dopo (Corretto)
```php
'morning' => 'Mattino',
'headers' => ['morning' => 'Mattino'],
'periods' => ['morning' => 'Mattino'],
'labels' => ['morning' => 'Mattino'],
```

**Motivazione**: In italiano corretto si dice "il mattino" e non "la mattina" quando si riferisce a un periodo temporale specifico.

### 2. **Aggiunta Articoli Determinativi**

#### ❌ Prima (Innaturale)
```php
'missing_closing_time' => 'Se specifichi l\'orario di apertura :session per :day, devi specificare anche quello di chiusura.',
'opening_before_closing' => 'L\'orario di apertura :session per :day deve essere precedente a quello di chiusura.',
```

#### ✅ Dopo (Naturale)
```php
'missing_closing_time' => 'Se specifichi l\'orario di apertura del :session per :day, devi specificare anche quello di chiusura.',
'opening_before_closing' => 'L\'orario di apertura del :session per :day deve essere precedente a quello di chiusura.',
```

**Motivazione**: L'aggiunta dell'articolo determinativo "del" rende le frasi più naturali e scorrevoli in italiano.

### 3. **Correzione Errore di Battitura**

#### ❌ Prima (Errore)
```php
'to_after_from' => 'L\'orario "Alle" deve essere successivo all\'orario "Alle"',
```

#### ✅ Dopo (Corretto)
```php
'to_after_from' => 'L\'orario "Alle" deve essere successivo all\'orario "Dalle"',
```

**Motivazione**: Errore di copia-incolla che rendeva il messaggio privo di senso.

### 4. **Miglioramento Frasi Complesse**

#### ❌ Prima (Artificioso)
```php
'morning_before_afternoon' => 'Per :day, l\'orario di chiusura mattina deve essere precedente all\'apertura pomeridiana.',
```

#### ✅ Dopo (Naturale)
```php
'morning_before_afternoon' => 'Per :day, l\'orario di chiusura del mattino deve essere precedente all\'apertura del pomeriggio.',
```

**Motivazione**: Aggiunta degli articoli e uso di termini più naturali.

### 5. **Consistenza Terminologica**

#### Placeholder Migliorati
```php
// Prima
'morning_hours' => 'Orario mattutino',
'afternoon_hours' => 'Orario pomeridiano',

// Dopo
'morning_hours' => 'Orari del mattino',
'afternoon_hours' => 'Orari del pomeriggio',
```

## Principi di Correzione Applicati

### 1. **Naturalezza**
- Uso di espressioni che un italiano nativo utilizzerebbe spontaneamente
- Evitare traduzioni letterali dall'inglese
- Preferire costruzioni sintattiche italiane

### 2. **Consistenza**
- Stesso termine usato in tutto il file ("mattino" vs "mattina")
- Struttura delle frasi coerente
- Terminologia uniforme

### 3. **Chiarezza**
- Messaggi di errore chiari e comprensibili
- Istruzioni precise per l'utente
- Terminologia appropriata per il contesto medico

### 4. **Professionalità**
- Linguaggio formale ma accessibile
- Terminologia tecnica appropriata
- Tono professionale per ambiente sanitario

## Impatto delle Correzioni

### User Experience
- **Messaggi più chiari** per gli utenti italiani
- **Comprensione immediata** degli errori di validazione
- **Interfaccia più professionale** per ambiente medico

### Qualità del Software
- **Localizzazione di qualità** per mercato italiano
- **Coerenza terminologica** in tutta l'applicazione
- **Standard professionali** per software sanitario

### Manutenibilità
- **Traduzioni corrette** facilitano future modifiche
- **Struttura chiara** per traduttori
- **Esempio di qualità** per altre sezioni

## Best Practices per Traduzioni Italiane

### Grammatica
1. **Articoli determinativi**: Sempre usare quando appropriato
2. **Concordanze**: Rispettare genere e numero
3. **Preposizioni**: Usare quelle corrette ("del", "per", "a")

### Terminologia
1. **Consistenza**: Stesso termine per stesso concetto
2. **Naturalezza**: Preferire espressioni italiane native
3. **Contesto**: Adattare al dominio (medico/sanitario)

### Stile
1. **Formalità**: Linguaggio professionale ma accessibile
2. **Chiarezza**: Messaggi diretti e comprensibili
3. **Completezza**: Informazioni sufficienti per l'utente

## Controllo Qualità

### Verifica Linguistica
- ✅ Grammatica italiana corretta
- ✅ Sintassi naturale e scorrevole
- ✅ Terminologia appropriata
- ✅ Consistenza terminologica

### Verifica Tecnica
- ✅ Parametri `:day` e `:session` corretti
- ✅ Struttura gerarchica mantenuta
- ✅ Compatibilità con TransTrait
- ✅ Nessuna stringa hardcoded

## Collegamenti
- [Opening Hours Rule](../app/Rules/OpeningHoursRule.php)
- [Validation Files Multilingua](integrations-01.md)
- [Linee Guida Localizzazione](./localization_guidelines.md)

*Correzioni completate: gennaio 2025*
# Correzioni Lingua Italiana - Opening Hours

## Problema Identificato

Le traduzioni italiane nel file `opening_hours.php` contenevano errori grammaticali e espressioni poco naturali che compromettevano la qualità dell'interfaccia utente.

## Correzioni Applicate

### 1. **Terminologia "Mattina" → "Mattino"**

#### ❌ Prima (Scorretto)
```php
'morning' => 'Mattina',
'headers' => ['morning' => 'Mattina'],
'periods' => ['morning' => 'Mattina'],
'labels' => ['morning' => 'Mattina'],
```

#### ✅ Dopo (Corretto)
```php
'morning' => 'Mattino',
'headers' => ['morning' => 'Mattino'],
'periods' => ['morning' => 'Mattino'],
'labels' => ['morning' => 'Mattino'],
```

**Motivazione**: In italiano corretto si dice "il mattino" e non "la mattina" quando si riferisce a un periodo temporale specifico.

### 2. **Aggiunta Articoli Determinativi**

#### ❌ Prima (Innaturale)
```php
'missing_closing_time' => 'Se specifichi l\'orario di apertura :session per :day, devi specificare anche quello di chiusura.',
'opening_before_closing' => 'L\'orario di apertura :session per :day deve essere precedente a quello di chiusura.',
```

#### ✅ Dopo (Naturale)
```php
'missing_closing_time' => 'Se specifichi l\'orario di apertura del :session per :day, devi specificare anche quello di chiusura.',
'opening_before_closing' => 'L\'orario di apertura del :session per :day deve essere precedente a quello di chiusura.',
```

**Motivazione**: L'aggiunta dell'articolo determinativo "del" rende le frasi più naturali e scorrevoli in italiano.

### 3. **Correzione Errore di Battitura**

#### ❌ Prima (Errore)
```php
'to_after_from' => 'L\'orario "Alle" deve essere successivo all\'orario "Alle"',
```

#### ✅ Dopo (Corretto)
```php
'to_after_from' => 'L\'orario "Alle" deve essere successivo all\'orario "Dalle"',
```

**Motivazione**: Errore di copia-incolla che rendeva il messaggio privo di senso.

### 4. **Miglioramento Frasi Complesse**

#### ❌ Prima (Artificioso)
```php
'morning_before_afternoon' => 'Per :day, l\'orario di chiusura mattina deve essere precedente all\'apertura pomeridiana.',
```

#### ✅ Dopo (Naturale)
```php
'morning_before_afternoon' => 'Per :day, l\'orario di chiusura del mattino deve essere precedente all\'apertura del pomeriggio.',
```

**Motivazione**: Aggiunta degli articoli e uso di termini più naturali.

### 5. **Consistenza Terminologica**

#### Placeholder Migliorati
```php
// Prima
'morning_hours' => 'Orario mattutino',
'afternoon_hours' => 'Orario pomeridiano',

// Dopo
'morning_hours' => 'Orari del mattino',
'afternoon_hours' => 'Orari del pomeriggio',
```

## Principi di Correzione Applicati

### 1. **Naturalezza**
- Uso di espressioni che un italiano nativo utilizzerebbe spontaneamente
- Evitare traduzioni letterali dall'inglese
- Preferire costruzioni sintattiche italiane

### 2. **Consistenza**
- Stesso termine usato in tutto il file ("mattino" vs "mattina")
- Struttura delle frasi coerente
- Terminologia uniforme

### 3. **Chiarezza**
- Messaggi di errore chiari e comprensibili
- Istruzioni precise per l'utente
- Terminologia appropriata per il contesto medico

### 4. **Professionalità**
- Linguaggio formale ma accessibile
- Terminologia tecnica appropriata
- Tono professionale per ambiente sanitario

## Impatto delle Correzioni

### User Experience
- **Messaggi più chiari** per gli utenti italiani
- **Comprensione immediata** degli errori di validazione
- **Interfaccia più professionale** per ambiente medico

### Qualità del Software
- **Localizzazione di qualità** per mercato italiano
- **Coerenza terminologica** in tutta l'applicazione
- **Standard professionali** per software sanitario

### Manutenibilità
- **Traduzioni corrette** facilitano future modifiche
- **Struttura chiara** per traduttori
- **Esempio di qualità** per altre sezioni

## Best Practices per Traduzioni Italiane

### Grammatica
1. **Articoli determinativi**: Sempre usare quando appropriato
2. **Concordanze**: Rispettare genere e numero
3. **Preposizioni**: Usare quelle corrette ("del", "per", "a")

### Terminologia
1. **Consistenza**: Stesso termine per stesso concetto
2. **Naturalezza**: Preferire espressioni italiane native
3. **Contesto**: Adattare al dominio (medico/sanitario)

### Stile
1. **Formalità**: Linguaggio professionale ma accessibile
2. **Chiarezza**: Messaggi diretti e comprensibili
3. **Completezza**: Informazioni sufficienti per l'utente

## Controllo Qualità

### Verifica Linguistica
- ✅ Grammatica italiana corretta
- ✅ Sintassi naturale e scorrevole
- ✅ Terminologia appropriata
- ✅ Consistenza terminologica

### Verifica Tecnica
- ✅ Parametri `:day` e `:session` corretti
- ✅ Struttura gerarchica mantenuta
- ✅ Compatibilità con TransTrait
- ✅ Nessuna stringa hardcoded

## Collegamenti
- [Opening Hours Rule](../app/Rules/OpeningHoursRule.php)
- [Validation Files Multilingua](integrations-01.md)
- [Linee Guida Localizzazione](./localization_guidelines.md)

*Correzioni completate: gennaio 2025*
