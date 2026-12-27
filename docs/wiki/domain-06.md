# domain-06

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/feedback-components.md`

# Componenti Feedback e Notifiche

## 🚨 Alert e Notifiche

### Alert Base
```html
<!-- Successo -->
<div class="alert alert-success" role="alert">
  <i class="fas fa-check-circle"></i>
  Operazione completata con successo
</div>

<!-- Errore -->
<div class="alert alert-danger" role="alert">
  <i class="fas fa-exclamation-circle"></i>
  Si è verificato un errore
</div>

<!-- Info -->
<div class="alert alert-info" role="alert">
  <i class="fas fa-info-circle"></i>
  Informazione importante
</div>

<!-- Warning -->
<div class="alert alert-warning" role="alert">
  <i class="fas fa-exclamation-triangle"></i>
  Attenzione: azione richiesta
</div>
```

### Alert Dismissible
```html
<div class="alert alert-warning alert-dismissible fade show" role="alert">
  <strong>Attenzione!</strong> Questa azione non può essere annullata.
  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Chiudi"></button>
</div>
```

## 📢 Toast e Snackbar

### Toast
```html
<div class="toast" role="alert" aria-live="assertive" aria-atomic="true">
  <div class="toast-header">
    <strong class="me-auto">Notifica</strong>
    <small>Ora</small>
    <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Chiudi"></button>
  </div>
  <div class="toast-body">
    Operazione completata con successo
  </div>
</div>
```

### Snackbar
```html
<div class="snackbar" role="alert" aria-live="polite">
  <div class="snackbar-content">
    <span class="snackbar-message">Modifiche salvate</span>
    <button class="snackbar-action">Annulla</button>
  </div>
</div>
```

## 🗨️ Modali e Dialoghi

### Modal Base
```html
<div class="modal" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Titolo Modale</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Chiudi"></button>
      </div>
      <div class="modal-body">
        <p>Contenuto del modale</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annulla</button>
        <button type="button" class="btn btn-primary">Conferma</button>
      </div>
    </div>
  </div>
</div>
```

### Dialogo di Conferma
```html
<div class="modal" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-body text-center">
        <i class="fas fa-question-circle fa-3x mb-3"></i>
        <h5 class="modal-title">Sei sicuro?</h5>
        <p>Questa azione non può essere annullata</p>
      </div>
      <div class="modal-footer justify-content-center">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annulla</button>
        <button type="button" class="btn btn-danger">Elimina</button>
      </div>
    </div>
  </div>
</div>
```

## 💡 Tooltip e Popover

### Tooltip
```html
<button
  type="button"
  class="btn btn-secondary"
  data-bs-toggle="tooltip"
  data-bs-placement="top"
  title="Tooltip in alto"
>
  Tooltip
</button>
```

### Popover
```html
<button
  type="button"
  class="btn btn-secondary"
  data-bs-toggle="popover"
  data-bs-placement="right"
  data-bs-content="Contenuto del popover"
  title="Titolo Popover"
>
  Popover
</button>
```

## ⏳ Progress e Loading States

### Progress Bar
```html
<div class="progress">
  <div
    class="progress-bar progress-bar-striped progress-bar-animated"
    role="progressbar"
    style="width: 75%"
    aria-valuenow="75"
    aria-valuemin="0"
    aria-valuemax="100"
  >
    75%
  </div>
</div>
```

### Skeleton Loading
```html
<div class="skeleton">
  <div class="skeleton-header"></div>
  <div class="skeleton-body">
    <div class="skeleton-line"></div>
    <div class="skeleton-line"></div>
    <div class="skeleton-line"></div>
  </div>
</div>
```

## 🎨 Stili e Comportamenti

### Animazioni
```scss
// Fade in/out
@keyframes fadeIn {
  from { opacity: 0; }
  to { opacity: 1; }
}

@keyframes fadeOut {
  from { opacity: 1; }
  to { opacity: 0; }
}

// Slide in/out
@keyframes slideIn {
  from { transform: translateY(100%); }
  to { transform: translateY(0); }
}

@keyframes slideOut {
  from { transform: translateY(0); }
  to { transform: translateY(100%); }
}
```

### Z-index
```scss
$zindex-dropdown: 1000;
$zindex-sticky: 1020;
$zindex-fixed: 1030;
$zindex-modal-backdrop: 1040;
$zindex-modal: 1050;
$zindex-popover: 1060;
$zindex-tooltip: 1070;
```

## 🔗 Collegamenti
- [Componenti Base](domain-02.md)
- [Layout](domain-09.md)
- [Accessibilità](domain-11.md)
- [Performance](domain-11.md)
# Componenti Feedback e Notifiche

## 🚨 Alert e Notifiche

### Alert Base
```html
<!-- Successo -->
<div class="alert alert-success" role="alert">
  <i class="fas fa-check-circle"></i>
  Operazione completata con successo
</div>

<!-- Errore -->
<div class="alert alert-danger" role="alert">
  <i class="fas fa-exclamation-circle"></i>
  Si è verificato un errore
</div>

<!-- Info -->
<div class="alert alert-info" role="alert">
  <i class="fas fa-info-circle"></i>
  Informazione importante
</div>

<!-- Warning -->
<div class="alert alert-warning" role="alert">
  <i class="fas fa-exclamation-triangle"></i>
  Attenzione: azione richiesta
</div>
```

### Alert Dismissible
```html
<div class="alert alert-warning alert-dismissible fade show" role="alert">
  <strong>Attenzione!</strong> Questa azione non può essere annullata.
  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Chiudi"></button>
</div>
```

## 📢 Toast e Snackbar

### Toast
```html
<div class="toast" role="alert" aria-live="assertive" aria-atomic="true">
  <div class="toast-header">
    <strong class="me-auto">Notifica</strong>
    <small>Ora</small>
    <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Chiudi"></button>
  </div>
  <div class="toast-body">
    Operazione completata con successo
  </div>
</div>
```

### Snackbar
```html
<div class="snackbar" role="alert" aria-live="polite">
  <div class="snackbar-content">
    <span class="snackbar-message">Modifiche salvate</span>
    <button class="snackbar-action">Annulla</button>
  </div>
</div>
```

## 🗨️ Modali e Dialoghi

### Modal Base
```html
<div class="modal" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Titolo Modale</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Chiudi"></button>
      </div>
      <div class="modal-body">
        <p>Contenuto del modale</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annulla</button>
        <button type="button" class="btn btn-primary">Conferma</button>
      </div>
    </div>
  </div>
</div>
```

### Dialogo di Conferma
```html
<div class="modal" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-body text-center">
        <i class="fas fa-question-circle fa-3x mb-3"></i>
        <h5 class="modal-title">Sei sicuro?</h5>
        <p>Questa azione non può essere annullata</p>
      </div>
      <div class="modal-footer justify-content-center">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annulla</button>
        <button type="button" class="btn btn-danger">Elimina</button>
      </div>
    </div>
  </div>
</div>
```

## 💡 Tooltip e Popover

### Tooltip
```html
<button
  type="button"
  class="btn btn-secondary"
  data-bs-toggle="tooltip"
  data-bs-placement="top"
  title="Tooltip in alto"
>
  Tooltip
</button>
```

### Popover
```html
<button
  type="button"
  class="btn btn-secondary"
  data-bs-toggle="popover"
  data-bs-placement="right"
  data-bs-content="Contenuto del popover"
  title="Titolo Popover"
>
  Popover
</button>
```

## ⏳ Progress e Loading States

### Progress Bar
```html
<div class="progress">
  <div
    class="progress-bar progress-bar-striped progress-bar-animated"
    role="progressbar"
    style="width: 75%"
    aria-valuenow="75"
    aria-valuemin="0"
    aria-valuemax="100"
  >
    75%
  </div>
</div>
```

### Skeleton Loading
```html
<div class="skeleton">
  <div class="skeleton-header"></div>
  <div class="skeleton-body">
    <div class="skeleton-line"></div>
    <div class="skeleton-line"></div>
    <div class="skeleton-line"></div>
  </div>
</div>
```

## 🎨 Stili e Comportamenti

### Animazioni
```scss
// Fade in/out
@keyframes fadeIn {
  from { opacity: 0; }
  to { opacity: 1; }
}

@keyframes fadeOut {
  from { opacity: 1; }
  to { opacity: 0; }
}

// Slide in/out
@keyframes slideIn {
  from { transform: translateY(100%); }
  to { transform: translateY(0); }
}

@keyframes slideOut {
  from { transform: translateY(0); }
  to { transform: translateY(100%); }
}
```

### Z-index
```scss
$zindex-dropdown: 1000;
$zindex-sticky: 1020;
$zindex-fixed: 1030;
$zindex-modal-backdrop: 1040;
$zindex-modal: 1050;
$zindex-popover: 1060;
$zindex-tooltip: 1070;
```

## 🔗 Collegamenti
- [Componenti Base](domain-02.md)
- [Layout](domain-09.md)
- [Accessibilità](domain-11.md)
- [Performance](domain-11.md)


---

## Fonte: `docs/filament/actions/attach.md`

```php
AttachAction::make()->modifyRecordSelectUsing(
fn ($select) => $select->getOptionLabelFromRecordUsing(fn ($record) => $record->name . ' ' . $record->organization)
);
```

```php
AttachAction::make()
    ->recordTitle(fn (Model $record) => "{$record->name} ({$record->organisation->name})")
```


---

## Fonte: `docs/filament/actions/pdf.md`

---
title: Filament Action PDF
description: Azioni Filament per creare PDF
extends: _layouts.documentation
section: content
---

# Metodo 1

 file: app/Filament/resources/OrderResource.php
```php

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Blade;

class OrderResource extends \Modules\Xot\Filament\Resources\XotBaseResource
{
    // ...

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                // ...
            ])
            ->filters([
                // ...
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\Action::make('pdf')

                    ->color('success')
                    ->icon('heroicon-s-download')
                    ->action(function (Model $record) {
                        return response()->streamDownload(function () use ($record) {
                            echo Pdf::loadHtml(
                                Blade::render('pdf', ['record' => $record])
                            )->stream();
                        }, $record->number . '.pdf');
                    }),
            ])
            ->bulkActions([
                // ...
            ]);
    }

    // ...
}
```

# Metodo 2 Passando per un controller

 file: routes/web.php

```php
use App\Http\Livewire\Form;
use App\Http\Controllers\PdfController;

\Illuminate\Support\Facades\Route::get('form', Form::class);

Route::get('pdf/{order}', PdfController::class)->name('pdf');
 ```

 file: app/Http/Controllers/PdfController.php
```php
use App\Models\Shop\Order;
use Barryvdh\DomPDF\Facade\Pdf;

class PdfController extends Controller
{
    public function __invoke(Order $order)
    {
        return Pdf::loadView('pdf', ['record' => $order])
            ->download($order->number. '.pdf');
    }
}
 ```

 file: app/Filament/resources/OrderResource.php
 ```php
 class OrderResource extends \Modules\Xot\Filament\Resources\XotBaseResource
{
    // ...

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                // ...
            ])
            ->filters([
                // ...
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\Action::make('pdf')

                    ->color('success')
                    ->icon('heroicon-o-document-arrow-down')
                    ->url(fn (Order $record) => route('pdf', $record))
                    ->openUrlInNewTab(),
            ])
            ->bulkActions([
                // ...
            ]);
    }

    // ...
}
 ```


---

## Fonte: `docs/filament/automatic-translations.md`

# Traduzioni Automatiche nei Componenti Filament

> **NOTA IMPORTANTE**: Questo documento è un riferimento specifico per il modulo UI. La documentazione completa sulle traduzioni automatiche si trova nel [modulo Lang](../../Lang/docs/automatic-translations.md).

## Regola Fondamentale
In il progetto, **NON utilizzare mai** il metodo `->label()` nei componenti Filament. Le etichette vengono gestite automaticamente dal `LangServiceProvider` attraverso i file di traduzione.

## Implementazione Corretta

```php
// ✅ CORRETTO: Non specificare l'etichetta
Forms\Components\TextInput::make('first_name')
    ->required();
```

## Implementazione Errata

```php
// ❌ ERRATO: Specificare manualmente l'etichetta
Forms\Components\TextInput::make('first_name')
    ->label('Nome')
    ->required();
```

## Motivazioni

1. **Coerenza nell'interfaccia utente**: Le traduzioni centralizzate garantiscono coerenza in tutta l'applicazione
2. **Facilità di manutenzione**: Modificare le traduzioni in un unico punto è più efficiente
3. **Supporto multilingua**: I file di traduzione facilitano l'aggiunta di nuove lingue
4. **Automazione**: Il sistema genera automaticamente le chiavi di traduzione mancanti

## Struttura delle Chiavi di Traduzione

Le chiavi di traduzione vengono generate automaticamente seguendo questo formato:
```
{modulo}::{risorsa}.fields.{nome_campo}.label
```

Ad esempio:
```
patient::doctor.fields.first_name.label
```

## Collegamenti Bidirezionali

- [Documentazione Completa sulle Traduzioni Automatiche](../../Lang/docs/automatic-translations.md)
- [Best Practices per i Componenti Filament](domain-06.md)
- [Convenzioni di Traduzione](../../Lang/docs/translation-conventions.md)

## Collegamenti tra versioni di automatic-translations.md
* [automatic-translations.md](../../../Lang/docs/automatic-translations.md)


---

## Fonte: `docs/filament/best-practices.md`

# Best Practices Filament

## Regole fondamentali

1. **MAI utilizzare metodi `->label()` nei componenti Filament**
   - Le etichette devono essere gestite tramite file di traduzione
   - Il sistema utilizza automaticamente il LangServiceProvider per risolvere le traduzioni

2. **Rispettare la visibilità dei metodi delle classi base**
   - Non dichiarare come statici i metodi che nella classe base sono di istanza
   - Non rendere astratti i metodi che nella classe base sono concreti

3. **Utilizzare i componenti nativi di Filament quando disponibili**
   - Non creare componenti personalizzati che duplicano funzionalità esistenti
   - Per separatori nei dropdown, usare HTML diretto: `<div class="border-t border-gray-200 dark:border-gray-700 my-1"></div>`

4. **Non registrare manualmente i componenti Blade**
   - Quando si estende `XotBaseServiceProvider`, la registrazione è automatica
   - I componenti vengono automaticamente scoperti nella directory `View/Components`

## Errori comuni da evitare

### 1. Incompatibilità tra metodi statici e di istanza

**Errore comune:**
```php
// ERRATO ❌
public static function getTableColumns(): array
```

**Soluzione corretta:**
```php
// CORRETTO ✅
public function getTableColumns(): array
```

### 2. Uso di ->label() nei componenti

**Errore comune:**
```php
// ERRATO ❌
TextColumn::make('name')
    ->label('Nome utente')
```

**Soluzione corretta:**
```php
// CORRETTO ✅
TextColumn::make('name')
// La traduzione verrà risolta automaticamente dai file di lingua
```

### 3. Registrazione manuale di componenti Blade

**Errore comune:**
```php
// ERRATO ❌
public function boot(): void
{
    Blade::component('chart-assets', ChartAssets::class);
}
```

**Soluzione corretta:**
```php
// CORRETTO ✅
// Non fare nulla, XotBaseServiceProvider registra automaticamente i componenti
```

### 4. Struttura errata dei componenti dropdown

**Errore comune:**
```blade
<!-- ERRATO ❌ -->
<x-filament::dropdown.item>
    Content
</x-filament::dropdown.item>
```

**Soluzione corretta:**
```blade
<!-- CORRETTO ✅ -->
<x-filament::dropdown.list.item>
    Content
</x-filament::dropdown.list.item>
```

## Riferimenti

- [Filament Forms](https://filamentphp.com/docs/3.x/forms/installation)
- [Filament Tables](https://filamentphp.com/docs/3.x/tables/installation)
- [Filament Blade Components](https://filamentphp.com/docs/3.x/support/blade-components)
- [PSR-4 Autoloading Standard](https://www.php-fig.org/psr/psr-4/)


---

## Fonte: `docs/filament/component-icon-support.md`

# Supporto per Icone nei Componenti Filament

## Riepilogo della Compatibilità

Questa tabella mostra quali componenti Filament supportano quali metodi per le icone:

| Componente          | `icon()`   | `prefixIcon()` | `suffixIcon()` | Alternative |
|---------------------|------------|----------------|----------------|-------------|
| Section             | ✅         | ❌             | ❌             | - |
| Card                | ✅         | ❌             | ❌             | - |
| TextInput           | ❌         | ✅             | ✅             | - |
| Textarea            | ❌         | ✅             | ✅             | - |
| Select              | ❌         | ✅             | ✅             | - |
| Toggle              | ❌         | ✅             | ✅             | - |
| Checkbox            | ❌         | ✅             | ✅             | - |
| Radio               | ❌         | ✅             | ✅             | - |
| FileUpload          | ❌         | ❌             | ❌             | Usare Section o SlotIcon |
| DatePicker          | ❌         | ✅             | ✅             | - |
| TimePicker          | ❌         | ✅             | ✅             | - |
| ColorPicker         | ❌         | ✅             | ✅             | - |
| KeyValue            | ❌         | ❌             | ❌             | - |
| RichEditor          | ❌         | ❌             | ❌             | - |
| Repeater            | ✅         | ❌             | ❌             | - |
| Builder             | ✅         | ❌             | ❌             | - |
| Tabs                | ✅         | ❌             | ❌             | - |
| Tab (Tabs\Tab)      | ✅         | ❌             | ❌             | - |
| Wizard              | ✅         | ❌             | ❌             | - |
| Step (Wizard\Step)  | ✅         | ❌             | ❌             | - |

## Metodi principali per le icone

### `icon()`

Il metodo `icon()` è tipicamente supportato dai componenti di layout e contenitore. Si utilizza così:

```php
Forms\Components\Section::make('Sezione')
    ->icon('heroicon-o-user')
```

### `prefixIcon()` e `suffixIcon()`

I metodi `prefixIcon()` e `suffixIcon()` sono generalmente supportati dai componenti di input. Si utilizzano così:

```php
Forms\Components\TextInput::make('name')
    ->prefixIcon('heroicon-o-user')
```

## Alternative per componenti che non supportano icone

Per i componenti che non supportano direttamente le icone (come FileUpload), ecco alcune alternative:

### 1. Racchiudere in una Section

```php
Forms\Components\Section::make('Documenti')
    ->icon('heroicon-o-document-text')
    ->schema([
        Forms\Components\FileUpload::make('document')
            // configurazione...
    ])
```

### 2. Usare uno slot personalizzato (per componenti che supportano gli slot)

```php
Forms\Components\FileUpload::make('document')
    ->label(function () {
        return new HtmlString('
            <div class="flex items-center gap-x-2">
                <x-filament::icon
                    name="heroicon-o-document-text"
                    class="h-5 w-5 text-gray-500"
                />
                <span>Documento</span>
            </div>
        ');
    })
```

## Errori comuni

### 1. Usare `prefixIcon()` su FileUpload

```php
// ❌ QUESTO CAUSERÀ UN ERRORE
Forms\Components\FileUpload::make('document')
    ->prefixIcon('heroicon-o-document-text')
    // BadMethodCallException: Method Filament\Forms\Components\FileUpload::prefixIcon does not exist.
```

### 2. Usare `icon()` su TextInput

```php
// ❌ QUESTO CAUSERÀ UN ERRORE
Forms\Components\TextInput::make('name')
    ->icon('heroicon-o-user')
    // BadMethodCallException: Method Filament\Forms\Components\TextInput::icon does not exist.
```

## Best Practices

1. **Verificare la documentazione** - Controllare sempre la documentazione ufficiale Filament per il componente specifico
2. **Testare incrementalmente** - Aggiungere un componente alla volta e verificare che funzioni
3. **Utilizzare IDE con autocompletamento** - Gli IDE come PhpStorm possono mostrare i metodi disponibili

## Riferimenti

- [Documentazione Filament Forms](https://filamentphp.com/docs/3.x/forms/fields/overview)
- [API Components Filament](../UI/docs/filament/components-api.md)

> **NOTA**: Questa documentazione segue la regola di centralizzare tutte le documentazioni UI nel modulo UI con collegamenti bidirezionali dagli altri moduli.


---

## Fonte: `docs/filament/component-methods-compatibility.md`

# Compatibilità dei Metodi nei Componenti Filament

## Panoramica

Questo documento descrive la compatibilità dei metodi tra i diversi componenti Filament, con particolare attenzione ai metodi che non sono universalmente supportati da tutti i componenti.

## Problema: Metodi Non Universali

Un errore comune nello sviluppo con Filament è assumere che tutti i componenti supportino gli stessi metodi. Questo può portare a errori di runtime come:

```
Method Filament\Forms\Components\FileUpload::prefixIcon does not exist.
```

## Tabella di Compatibilità dei Metodi

### Metodo `prefixIcon()`

Il metodo `prefixIcon()` è utilizzato per aggiungere un'icona prima del contenuto di un componente.

| Componente | Supporta `prefixIcon()` | Alternativa |
|------------|--------------------------|-------------|
| `TextInput` | ✅ Sì | - |
| `Select` | ✅ Sì | - |
| `Checkbox` | ❌ No | - |
| `FileUpload` | ❌ No | Non disponibile |
| `DatePicker` | ✅ Sì | - |
| `TimePicker` | ✅ Sì | - |
| `Toggle` | ❌ No | - |
| `Textarea` | ✅ Sì | - |

### Metodo `icon()`

Il metodo `icon()` è utilizzato per aggiungere un'icona a un componente.

| Componente | Supporta `icon()` | Alternativa |
|------------|---------------------|-------------|
| `TextInput` | ❌ No | Usare `prefixIcon()` |
| `Select` | ❌ No | Usare `prefixIcon()` |
| `Checkbox` | ❌ No | - |
| `FileUpload` | ❌ No | Non disponibile |
| `DatePicker` | ❌ No | Usare `prefixIcon()` |
| `TimePicker` | ❌ No | Usare `prefixIcon()` |
| `Toggle` | ❌ No | - |
| `Textarea` | ❌ No | Usare `prefixIcon()` |

### Metodo `extraAttributes()`

Il metodo `extraAttributes()` è utilizzato per aggiungere attributi HTML personalizzati ai componenti.

| Componente | Supporta `extraAttributes()` | Alternativa |
|------------|------------------------------|-------------|
| `TextInput` | ✅ Sì | - |
| `Select` | ✅ Sì | - |
| `Checkbox` | ✅ Sì | - |
| `FileUpload` | ❌ No | - |
| `DatePicker` | ✅ Sì | - |
| `TimePicker` | ✅ Sì | - |
| `Toggle` | ✅ Sì | - |
| `Textarea` | ✅ Sì | - |

### Metodo `description()`

Il metodo `description()` è utilizzato per aggiungere una descrizione a un componente.

| Componente | Supporta `description()` | Alternativa |
|------------|--------------------------|-------------|
| `Section` | ✅ Sì | - |
| `Card` | ✅ Sì | - |
| `Tabs` | ✅ Sì | - |
| `Tabs\Tab` | ❌ No | Usare `Section` all'interno |
| `Wizard\Step` | ✅ Sì | - |

## Esempi di Errori Comuni e Correzioni

### Errore con `prefixIcon()` in `FileUpload`

```php
// ERRATO
Forms\Components\FileUpload::make('certification')
    ->label('Certificazione')
    ->prefixIcon('heroicon-o-document-text') // Questo metodo non esiste!
    ->icon('heroicon-o-document-text') // Questo metodo non esiste!
    ->extraAttributes(['class' => 'bg-blue-50/30']) // Questo metodo non esiste!
```

### Correzione

```php
// CORRETTO
Forms\Components\FileUpload::make('certification')
    ->label('Certificazione')
    // Non è possibile aggiungere un'icona al FileUpload
    // Non utilizzare extraAttributes() perché non è supportato
```

## Best Practices

1. **Consultare la documentazione ufficiale**: Verificare sempre la documentazione di Filament per i metodi supportati
2. **Ispezionare il codice sorgente**: In caso di dubbi, esaminare il codice sorgente della classe del componente
3. **Utilizzare l'IDE**: Sfruttare l'autocompletamento dell'IDE per vedere i metodi disponibili
4. **Test incrementali**: Testare piccole modifiche alla volta per identificare rapidamente gli errori

## Collegamenti Bidirezionali

- [Documentazione Filament](domain-06.md)
- [Form Components](domain-07.md)
- [Filament Resources Structure](architecture-01.md)
- [Documentazione specifica nel modulo Patient](../../Patient/docs/filament-component-methods.md)


---

## Fonte: `docs/filament/errors/common-errors.md`

# Errori Comuni in Filament

## Errori di compatibilità metodi statici/instanza

### Descrizione

Uno degli errori più comuni nei componenti Filament è l'incompatibilità tra metodi statici e di istanza:

```
Cannot make non static method Filament\Resources\RelationManagers\RelationManager::getTableColumns() static in class Modules\User\Filament\Resources\UserResource\RelationManagers\TeamsRelationManager
```

Questo errore si verifica quando un metodo è dichiarato come statico in una classe derivata ma è non-statico nella classe base, violando il principio di sostituzione di Liskov.

### Soluzione

```php
// ERRATO ❌
public static function getTableColumns(): array {...}

// CORRETTO ✅
public function getTableColumns(): array {...}
```

### Metodi da verificare
- `getTableColumns()`
- `getHeaderActions()`
- `getTableFilters()`
- `getTableBulkActions()`
- `getFormSchema()` (nei Widget)

## Errori di metodi astratti vs concreti

### Descrizione

Un altro errore comune è tentare di renderare astratto un metodo che nella classe base è concreto:

```
Cannot make non abstract method Filament\Resources\Pages\ListRecords::getTableColumns() abstract in class Modules\Xot\Filament\Resources\Pages\XotBaseListRecords
```

### Soluzione

Implementare il metodo concreto che deleghi al metodo astratto personalizzato:

```php
// CORRETTO ✅
public function getTableColumns(): array
{
    return $this->getListTableColumns();
}

abstract public function getListTableColumns(): array;
```

## Errori di label nei componenti

### Descrizione

In base alle regole del progetto, **non si deve mai usare il metodo `->label()`** nei componenti Filament:

```php
// ERRATO ❌
TextColumn::make('name')
    ->label('Nome utente')
```

### Soluzione

Rimuovere le chiamate `->label()` e utilizzare i file di traduzione:

```php
// CORRETTO ✅
TextColumn::make('name')
```

Con i file di traduzione appropriati:
```php
// resources/lang/it/resource.php
return [
    'fields' => [
        'name' => [
            'label' => 'Nome utente'
        ]
    ]
];
```

## Errori di PSR-4 Autoloading

### Descrizione

Gli errori di autoloading PSR-4 si verificano quando il namespace della classe non corrisponde alla sua posizione nel filesystem:

```
Class App\Filament\Blocks\Page located in ./Modules/UI/app/Filament/Blocks/Page.php does not comply with psr-4 autoloading standard
```

### Soluzione

Assicurarsi che il namespace corrisponda alla posizione del file:

```php
// ERRATO ❌
namespace App\Filament\Blocks;

// CORRETTO ✅
namespace Modules\UI\Filament\Blocks;
```

## Errori nei componenti Dropdown

### Descrizione

I componenti dropdown di Filament hanno una struttura specifica che deve essere rispettata:

```
Unable to locate a class or view for component [filament::dropdown.list.separator].
```

### Soluzione

Per i separatori, utilizzare HTML diretto invece di tentare di creare componenti personalizzati:

```blade
<!-- CORRETTO ✅ -->
<div class="border-t border-gray-200 dark:border-gray-700 my-1"></div>
```

La struttura corretta per i componenti dropdown è:

```blade
<x-filament::dropdown>
    <x-slot name="trigger">
        <!-- Trigger content -->
    </x-slot>

    <x-filament::dropdown.list>
        <x-filament::dropdown.list.item>
            <!-- Item content -->
        </x-filament::dropdown.list.item>

        <!-- Separatore -->
        <div class="border-t border-gray-200 dark:border-gray-700 my-1"></div>

        <x-filament::dropdown.list.item>
            <!-- Another item -->
        </x-filament::dropdown.list.item>
    </x-filament::dropdown.list>
</x-filament::dropdown>
```

## Errori in widget Livewire

### Descrizione

Errori comuni nei widget Livewire:

```
Livewire: [wire:model="data.newsletter"] property does not exist on component: [modules.user.filament.widgets.registration-widget]
```

### Soluzione

Definire esplicitamente tutte le proprietà utilizzate con `wire:model` nella classe del widget:

```php
// CORRETTO ✅
class RegistrationWidget extends XotBaseWidget
{
    public array $data = [
        'newsletter' => false,
        // altri campi
    ];

    // resto del widget
}
```

## Performance e Timeout

Se riscontri timeout durante l'esecuzione di comandi Laravel:

```
The process "'/usr/bin/php8.3' -d allow_url_fopen='1' -d disable_functions='' -d memory_limit='-1' artisan vendor:publish --tag=laravel-assets --ansi --force" exceeded the timeout of 1800 seconds.
```

### Soluzioni

1. **Esegui comandi selettivamente**:
   ```bash
   php artisan vendor:publish --provider="SpecificProvider\ServiceProvider" --force
   ```

2. **Aumenta timeout e memoria**:
   ```bash
   PHP_CLI_SERVER_WORKERS=1 php -d memory_limit=2G -d max_execution_time=3600 artisan vendor:publish
   ```

3. **Esegui in più passaggi**:
   ```bash
   php artisan vendor:publish --tag=config --force
   php artisan vendor:publish --tag=migrations --force
   php artisan vendor:publish --tag=public --force
   ```


---

## Fonte: `docs/filament/errors/dropdown-list-item-tag.md`

# Errore: Tag Mancante nei Dropdown List Items

## Problema

Un errore comune nell'utilizzo dei componenti Filament è dimenticare di specificare il tag HTML corretto per gli elementi del menu dropdown. Questo porta a elementi non cliccabili e comportamenti inaspettati.

## Esempio di Errore

```blade
{{-- ERRATO --}}
<x-filament::dropdown.list.item
    :href="$item['url']"
    :active="request()->routeIs($item['route'])"
    class="cursor-pointer"
>
    {{ $item['label'] }}
</x-filament::dropdown.list.item>
```

## Soluzione

```blade
{{-- CORRETTO --}}
<x-filament::dropdown.list.item
    tag="a"
    :href="$item['url']"
    :active="request()->routeIs($item['route'])"
    class="cursor-pointer"
>
    {{ $item['label'] }}
</x-filament::dropdown.list.item>
```

## Spiegazione

- Il componente `x-filament::dropdown.list.item` di default non ha un tag HTML specifico
- Per renderlo cliccabile, è necessario specificare `tag="a"`
- Senza il tag corretto, l'elemento non avrà il comportamento di un link

## Best Practices

1. **Sempre specificare il tag**: Quando si usa `dropdown.list.item` per link, sempre aggiungere `tag="a"`
2. **Verificare il comportamento**: Testare sempre che gli elementi siano effettivamente cliccabili
3. **Documentare**: Aggiungere commenti per spiegare perché è necessario il tag
4. **Consistenza**: Mantenere lo stesso approccio in tutti i dropdown del progetto

## File da Controllare

- Tutti i file che utilizzano `x-filament::dropdown.list.item`
- In particolare:
  - Componenti di navigazione
  - Menu dropdown
  - Lista di azioni

## Collegamenti Correlati

- [Documentazione Filament Dropdown](https://filamentphp.com/docs/3.x/support/blade-components/dropdown)
- [Best Practices UI](domain-06.md)
- [Component Methods Compatibility](domain-06.md)


---

## Fonte: `docs/filament/errors/static-instance-method-incompatibility.md`

# Errore di incompatibilità tra metodi statici e di istanza in Filament

## Problema

Quando si estendono le classi di Filament, è fondamentale mantenere la stessa modalità di dichiarazione dei metodi (statico o di istanza) della classe base. Un errore comune è dichiarare un metodo come `static` in una classe derivata, mentre nella classe base è un metodo di istanza.

Esempio di errore:
```
Cannot make non static method Filament\Resources\Pages\ListRecords::getTableColumns() static in class ModulesActivity\Filament\Resources\ActivityResource\Pages\ListActivities
```

## Causa

Il problema è una violazione del principio di sostituzione di Liskov (LSP). In PHP, quando si sovrascrive un metodo, la firma del metodo deve essere compatibile con quella del metodo nella classe base.

In particolare:
1. Un metodo statico nella classe base deve rimanere statico nella classe derivata
2. Un metodo di istanza nella classe base deve rimanere un metodo di istanza nella classe derivata

## Soluzione

### 1. Correggere la dichiarazione del metodo

Per risolvere l'errore, modifica la dichiarazione del metodo nella classe derivata per corrispondere alla modalità della classe base:

```php
// ERRATO ❌
public static function getTableColumns(): array
{
    // ...
}

// CORRETTO ✅
public function getTableColumns(): array
{
    // ...
}
```

### 2. Verificare la documentazione ufficiale

Prima di implementare metodi personalizzati, verifica sempre la documentazione ufficiale di Filament per capire se un metodo dovrebbe essere statico o di istanza:
- [Filament Tables Documentation](https://filamentphp.com/docs/3.x/tables/columns/getting-started)
- [Filament Resources Documentation](https://filamentphp.com/docs/3.x/panels/resources/getting-started)

### 3. Se hai bisogno di funzionalità statiche

Se hai bisogno di funzionalità accessibili staticamente, crea un nuovo metodo con un nome diverso invece di sovrascrivere un metodo esistente:

```php
// Metodo statico personalizzato con nome diverso
public static function getCustomColumns(): array
{
    // ...
}

// Metodo di istanza che sovrascrive il metodo della classe base
public function getTableColumns(): array
{
    return static::getCustomColumns();
}
```

## Casi comuni di errore

### ListRecords

I seguenti metodi sono metodi di istanza in `Filament\Resources\Pages\ListRecords`:
- `getTableColumns()`
- `getTableFilters()`
- `getTableRecordsPerPageSelectOptions()`
- `getTableBulkActions()`

### RelationManagers

I seguenti metodi sono metodi di istanza in `Filament\Resources\RelationManagers\RelationManager`:
- `getTableColumns()`
- `getTableFilters()`
- `getTableHeaderActions()`
- `getTableBulkActions()`

### Problema con overriding in XotBaseListRecords

Se stai estendendo `XotBaseListRecords` o altre classi personalizzate, verifica sempre che i metodi nella classe base non siano stati dichiarati in modo incompatibile con quelli di Filament.

### EditRecord / CreateRecord

I seguenti metodi sono metodi di istanza in `Filament\Resources\Pages\EditRecord` e `CreateRecord`:
- `getFormSchema()`
- `getFormStatePath()`
- `getForms()`

## Risorse correlate

- [Filament GitHub Repository](https://github.com/filamentphp/filament)
- [PHP: Visibilità dei metodi](https://www.php.net/manual/en/language.oop5.visibility.php)
- [Principio di sostituzione di Liskov](https://en.wikipedia.org/wiki/Liskov_substitution_principle)


---

## Fonte: `docs/filament/filament-4-components-guide.md`

# Filament 4 Components Development Guide

## Overview

Comprehensive guide for developing custom components in Filament 4, focusing on forms, tables, and custom components.

## Component Types

### 1. Form Components

#### Basic Structure
```php
<?php

namespace App\Filament\Forms\Components;

use Filament\Forms\Components\Field;
use Filament\Schemas\Schema;

class CustomField extends Field
{
    protected string $view = 'filament.forms.components.custom-field';

    protected function setUp(): void
    {
        parent::setUp();

        // Component initialization logic
    }
}
```

#### Complex Form Component Example
```php
<?php

namespace App\Filament\Forms\Components;

use Filament\Forms\Components\Group;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class LocationSelector extends Group
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->schema($this->getChildComponentsSchema());
    }

    protected function getChildComponentsSchema(): array
    {
        return [
            Select::make('region')
                ->options($this->getRegionOptions())
                ->live()
                ->afterStateUpdated(fn($set) => $set('province', null)),

            Select::make('province')
                ->options(fn($get) => $this->getProvinceOptions($get('region')))
                ->disabled(fn($get) => !$get('region')),
        ];
    }

    protected function getRegionOptions(): array
    {
        // Implementation
        return [];
    }

    protected function getProvinceOptions(?string $region): array
    {
        // Implementation
        return [];
    }
}
```

### 2. Table Components

#### Custom Table Column
```php
<?php

namespace App\Filament\Tables\Columns;

use Filament\Tables\Columns\Column;
use Filament\Tables\Table;

class CustomColumn extends Column
{
    protected string $view = 'filament.tables.columns.custom-column';

    protected array $schema = [];

    protected function setUp(): void
    {
        parent::setUp();

        // Column initialization
    }

    public function schema(array $schema): static
    {
        $this->schema = $schema;
        return $this;
    }

    public function table(?Table $table): static
    {
        parent::table($table);

        // Handle child components table assignment
        if ($table !== null) {
            foreach ($this->schema as $child) {
                if ($child instanceof Column && $child->getTable() !== $table) {
                    $child->table($table);
                }
            }
        }

        return $this;
    }

    public function getChildColumns(): array
    {
        return $this->schema;
    }
}
```

#### Advanced Table Column with State
```php
<?php

namespace App\Filament\Tables\Columns;

use Filament\Tables\Columns\Column;
use Filament\Support\Enums\IconPosition;

class IconStateColumn extends Column
{
    protected string $view = 'filament.tables.columns.icon-state-column';

    protected array $stateIcons = [];
    protected array $stateColors = [];
    protected array $stateLabels = [];
    protected IconPosition $iconPosition = IconPosition::Before;

    protected function setUp(): void
    {
        parent::setUp();
    }

    public function stateIcon(string $state, string $icon): static
    {
        $this->stateIcons[$state] = $icon;
        return $this;
    }

    public function stateColor(string $state, string $color): static
    {
        $this->stateColors[$state] = $color;
        return $this;
    }

    public function stateLabel(string $state, string $label): static
    {
        $this->stateLabels[$state] = $label;
        return $this;
    }

    public function iconPosition(IconPosition $position): static
    {
        $this->iconPosition = $position;
        return $this;
    }

    public function getStateIcon($state): ?string
    {
        return $this->stateIcons[$state] ?? null;
    }

    public function getStateColor($state): ?string
    {
        return $this->stateColors[$state] ?? null;
    }

    public function getStateLabel($state): ?string
    {
        return $this->stateLabels[$state] ?? $state;
    }

    public function getIconPosition(): IconPosition
    {
        return $this->iconPosition;
    }
}
```

### 3. Widget Components

#### Basic Widget
```php
<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;

class CustomWidget extends Widget
{
    protected static string $view = 'filament.widgets.custom-widget';

    protected int | string | array $columnSpan = 'full';

    protected function getViewData(): array
    {
        return [
            'data' => $this->getData(),
        ];
    }

    protected function getData(): array
    {
        // Widget data logic
        return [];
    }
}
```

## Livewire Integration

### Form Integration
```php
<?php

namespace App\Livewire;

use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use Livewire\Component;

class CustomForm extends Component implements HasSchemas
{
    use InteractsWithSchemas;

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill();
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                // Form components
            ])
            ->statePath('data');
    }

    public function submit(): void
    {
        $data = $this->form->getState();
        // Handle form submission
    }

    public function render()
    {
        return view('livewire.custom-form');
    }
}
```

### Table Integration
```php
<?php

namespace App\Livewire;

use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Tables\Table;
use Livewire\Component;

class CustomTable extends Component implements HasTable, HasSchemas
{
    use InteractsWithTable;
    use InteractsWithSchemas;

    public function table(Table $table): Table
    {
        return $table
            ->query(Model::query())
            ->columns([
                // Table columns
            ])
            ->filters([
                // Table filters
            ])
            ->actions([
                // Row actions
            ]);
    }

    public function render()
    {
        return view('livewire.custom-table');
    }
}
```

## Best Practices

### 1. Component Initialization
- Always call `parent::setUp()` in custom `setUp()` methods
- Use `setUp()` for component configuration, not `mount()`
- Initialize properties before calling parent methods

### 2. State Management
- Use proper state paths for form components
- Handle reactive updates with `live()` and callbacks
- Validate state changes appropriately

### 3. Performance
- Lazy load options for select components
- Use appropriate caching strategies
- Optimize database queries

### 4. Error Handling
- Provide fallback values for missing data
- Handle exceptions gracefully
- Log errors for debugging

### 5. Type Safety
- Use strict type declarations
- Implement proper return types
- Add PHPDoc annotations for complex types

## Testing

### Component Testing
```php
use Livewire\Livewire;

it('renders custom component correctly', function () {
    Livewire::test(CustomForm::class)
        ->assertStatus(200)
        ->assertSee('Expected content');
});

it('handles form submission', function () {
    Livewire::test(CustomForm::class)
        ->fillForm(['field' => 'value'])
        ->call('submit')
        ->assertHasNoErrors();
});
```

### Table Testing
```php
it('displays table data', function () {
    $records = Model::factory()->count(3)->create();

    Livewire::test(CustomTable::class)
        ->assertCanSeeTableRecords($records);
});
```

## Common Patterns

### 1. Conditional Rendering
```php
protected function setUp(): void
{
    parent::setUp();

    $this->visible(fn() => auth()->user()->can('view-component'));
}
```

### 2. Dynamic Options
```php
public function getStateOptions(): array
{
    return [
        'active' => 'Active',
        'inactive' => 'Inactive',
        'pending' => 'Pending',
    ];
}
```

### 3. Relationship Handling
```php
Select::make('user_id')
    ->relationship('user', 'name')
    ->searchable()
    ->preload();
```

## Troubleshooting

### Common Issues
1. **Missing mount() method**: Use `setUp()` instead
2. **Table not assigned**: Implement proper `table()` method
3. **State not updating**: Check `live()` and callback methods
4. **Missing dependencies**: Verify model imports and existence

### PHPStan Compliance
- Use `@phpstan-ignore` comments when necessary
- Handle nullable types explicitly
- Provide proper type hints for arrays and objects


---

## Fonte: `docs/filament/filament-4-migration-guide.md`

# Filament 4 Migration Guide

## Overview

This document outlines the migration from Filament 3 to Filament 4, highlighting breaking changes, new patterns, and required updates for the UI module.

## Version Information

- **Current Filament Version**: 4.0.19
- **Laravel Version**: 12.30.1
- **PHP Version**: 8.3.25

## Major Changes from Filament 3 to 4

### 1. Schema System Introduction

Filament 4 introduces a unified schema system that consolidates forms, tables, and other components under a single architecture.

#### New Interfaces and Traits
- `HasSchemas` interface replaces component-specific interfaces
- `InteractsWithSchemas` trait consolidates functionality
- `Schema` class provides unified configuration

### 2. Custom Table Columns

#### Filament 3 Pattern (Deprecated)
```php
class CustomColumn extends Column
{
    public static function mount(string $name): static
    {
        return parent::mount($name);
    }
}
```

#### Filament 4 Pattern (Current)
```php
class CustomColumn extends Column
{
    protected function setUp(): void
    {
        parent::setUp();
        // Configuration logic here
    }

    public function table(?Table $table): static
    {
        parent::table($table);
        // Handle table assignment
        return $this;
    }
}
```

### 3. Component Setup Methods

- `mount()` method has been removed from table columns
- Use `setUp()` method for component initialization
- Use `table()` method for table-specific configuration

### 4. Livewire Component Integration

#### Form Components
```php
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;

class CreatePost extends Component implements HasSchemas
{
    use InteractsWithSchemas;

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([...])
            ->statePath('data');
    }
}
```

#### Table Components
```php
use Filament\Tables\Contracts\HasTable;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Schemas\Concerns\InteractsWithSchemas;

class ListProducts extends Component implements HasTable, HasSchemas
{
    use InteractsWithTable;
    use InteractsWithSchemas;

    public function table(Table $table): Table
    {
        return $table->query(Product::query());
    }
}
```

## Breaking Changes Identified

### 1. GroupColumn Issues
- `Column::mount()` method no longer exists
- Need to use `setUp()` for initialization
- Parent-child table assignment requires manual handling

### 2. LocationSelector Issues
- Namespace imports need updating
- Dependency on missing `Comune` model
- Schema structure needs alignment with Filament 4

## Migration Checklist

### Custom Components
- [ ] Remove `mount()` method calls
- [ ] Implement `setUp()` method
- [ ] Update namespace imports
- [ ] Verify model dependencies
- [ ] Test component functionality

### Livewire Integration
- [ ] Implement `HasSchemas` interface
- [ ] Use `InteractsWithSchemas` trait
- [ ] Update form/table method signatures
- [ ] Add schema configuration

### Testing
- [ ] Update component tests
- [ ] Verify PHPStan compliance
- [ ] Test UI functionality
- [ ] Validate accessibility

## Best Practices

### 1. Component Development
- Always extend from appropriate base classes
- Use `setUp()` for initialization logic
- Implement proper parent-child relationships
- Handle null states gracefully

### 2. Error Handling
- Add try-catch blocks for model queries
- Provide fallback values
- Log errors appropriately
- Use PHPStan ignore comments when necessary

### 3. Type Safety
- Use strict types declaration
- Implement proper return types
- Add PHPDoc annotations
- Handle nullable values explicitly

## Resources

- [Filament 4 Documentation](https://filamentphp.com/docs/4.x)
- [Migration Guide](https://filamentphp.com/docs/4.x/upgrade-guide)
- [Schema System](https://filamentphp.com/docs/4.x/schemas)
- [Custom Components](https://filamentphp.com/docs/4.x/custom-components)

## Next Steps

1. Fix PHPStan errors in existing components
2. Update component implementations
3. Test all functionality
4. Update documentation
5. Create comprehensive tests


---

## Fonte: `docs/filament/filament-4-migration-summary.md`

# Filament 4 Migration Summary

## Completed Tasks ✅

### 1. PHPStan Analysis and Error Resolution
- **Initial Errors**: 5 PHPStan errors identified in UI module
- **Final Result**: ✅ **0 errors** - All PHPStan errors resolved
- **Files Fixed**:
  - `GroupColumn.php` - Fixed deprecated `mount()` method usage
  - `LocationSelector.php` - Fixed namespace and component structure

### 2. Documentation Updates
- ✅ Created comprehensive **Filament 4 Migration Guide**
- ✅ Created detailed **Filament 4 Components Development Guide**
- ✅ Updated project **CLAUDE.md** rules for Filament 4
- ✅ Updated version information (PHP 8.3.25, Filament 4.0.19, Laravel 12.30.1)

### 3. Code Updates and Fixes

#### GroupColumn Component (`/Modules/UI/app/Filament/Tables/Columns/GroupColumn.php`)
**Issues Fixed:**
- ❌ **Before**: Used deprecated `Column::mount()` method (doesn't exist in Filament 4)
- ✅ **After**: Implemented `setUp()` method for proper initialization
- ✅ **After**: Maintained proper table assignment logic for child columns
- ✅ **After**: Removed unnecessary `method_exists()` check

**Changes Made:**
```php
// REMOVED: Call to non-existent mount() method
// ADDED: Proper setUp() method for initialization
protected function setUp(): void
{
    parent::setUp();
    // Component initialization logic
}

// IMPROVED: Better table assignment logic
public function table(?Table $table): static
{
    parent::table($table);

    if ($table !== null) {
        foreach ($this->schema as $child) {
            if ($child instanceof Column && $child->getTable() !== $table) {
                $child->table($table);
            }
        }
    }

    return $this;
}
```

#### LocationSelector Component (`/Modules/UI/app/Filament/Forms/Components/LocationSelector.php`)
**Issues Fixed:**
- ❌ **Before**: Incorrect namespace (`Modules\Notify` instead of `Modules\UI`)
- ✅ **After**: Corrected namespace to `Modules\UI\Filament\Forms\Components`
- ✅ **After**: Maintained proper PHPStan ignore comments for missing `Comune` model
- ✅ **After**: Applied Laravel Pint formatting

### 4. Knowledge Base Updates

#### Updated CLAUDE.md Rules
- ✅ Updated Filament version from v3 → **v4**
- ✅ Updated PHP version to **8.3.25**
- ✅ Updated Laravel version to **v12**
- ✅ Added Filament 4 breaking changes documentation
- ✅ Added new component development guidelines
- ✅ Emphasized schema system and `setUp()` method usage

#### New Documentation Files Created
1. **`filament-4-migration-guide.md`** - Comprehensive migration instructions
2. **`filament-4-components-guide.md`** - Detailed component development patterns
3. **`filament-4-migration-summary.md`** - This summary document

## Technical Improvements Made

### 1. Filament 4 Compatibility
- ✅ Removed all deprecated `mount()` method usage
- ✅ Implemented proper `setUp()` initialization pattern
- ✅ Updated component inheritance and structure
- ✅ Maintained backward compatibility where possible

### 2. Code Quality
- ✅ **PHPStan level 10**: All errors resolved
- ✅ **Laravel Pint**: Code formatted to standards
- ✅ **Type Safety**: Proper type hints and declarations
- ✅ **Error Handling**: Maintained exception handling patterns

### 3. Documentation Quality
- ✅ **Comprehensive Guides**: Step-by-step migration instructions
- ✅ **Code Examples**: Real-world implementation patterns
- ✅ **Best Practices**: Filament 4 development guidelines
- ✅ **Troubleshooting**: Common issues and solutions

## Key Learnings and Patterns

### Filament 4 Breaking Changes Addressed
1. **Schema System**: All components now use unified schema architecture
2. **Component Setup**: `setUp()` method replaces deprecated `mount()`
3. **Table Columns**: Custom columns need proper table assignment logic
4. **Livewire Integration**: Must implement `HasSchemas` interface

### Development Guidelines Established
1. **Always use `setUp()`** for component initialization
2. **Never use `mount()`** in custom table columns
3. **Implement proper parent-child relationships** in custom components
4. **Use `@phpstan-ignore` comments** for intentional bypasses
5. **Maintain proper namespacing** across modules

## Testing and Validation

### PHPStan Analysis Results
```bash
./vendor/bin/phpstan analyse --memory-limit=-1 Modules/UI
# Result: [OK] No errors
```

### Code Formatting Results
```bash
vendor/bin/pint --dirty
# Result: ✓ All files properly formatted
```

## Next Steps Recommendations

1. **Apply Similar Fixes** to other modules with Filament components
2. **Test UI Functionality** to ensure components work correctly
3. **Create Unit Tests** for custom components
4. **Monitor for Additional Issues** in other modules
5. **Update Other Modules** following the same patterns

## Resources Created

- 📚 **Migration Guide**: Step-by-step upgrade instructions
- 🔧 **Development Guide**: Component development patterns
- 📋 **Summary**: This comprehensive completion report
- ⚙️ **Updated Rules**: CLAUDE.md with Filament 4 guidelines

---

**Status**: ✅ **COMPLETED SUCCESSFULLY**
**Time**: All tasks completed in single session
**Errors Resolved**: 5/5 PHPStan errors fixed
**Files Updated**: 4 files (2 code, 2 config)
**Documentation Created**: 3 new guide files


---

## Fonte: `docs/filament/file-upload-component.md`

# Componente FileUpload in Filament

## Limitazioni e Metodi Disponibili

### Metodi NON supportati

Il componente `FileUpload` di Filament **non supporta** i seguenti metodi:

- ❌ `icon()` - Non disponibile per FileUpload
- ❌ `hint()` - Usare `helperText()` invece
- ❌ `prefixIcon()` - Non disponibile per FileUpload
- ❌ `uploadButtonLabel()` - Usare `buttonLabel()` invece

### Metodi Supportati

Il componente `FileUpload` supporta i seguenti metodi:

```php
Forms\Components\FileUpload::make('field_name')
    ->label('Etichetta')
    ->helperText('Testo di aiuto')
    ->disk('public')
    ->directory('path/to/directory')
    ->acceptedFileTypes(['application/pdf', 'image/jpeg', 'image/png'])
    ->maxSize(5120) // KB
    ->downloadable()
    ->previewable()
    ->imagePreviewHeight('100')
    ->loadingIndicatorPosition('left')
    ->removeUploadedFileButtonPosition('right')
    ->uploadButtonPosition('left')
    ->uploadProgressIndicatorPosition('left')
    ->columnSpanFull()
```

## Come Aggiungere un'Icona (Alternativa)

Se è necessario associare un'icona a un campo di caricamento file, utilizzare una delle seguenti alternative:

### Opzione 1: Usare Section con un'icona

```php
Forms\Components\Section::make('Documenti')
    ->icon('heroicon-o-document-text')
    ->schema([
        Forms\Components\FileUpload::make('health_card')
            // configurazione del file upload
    ])
```

### Opzione 2: Aggiungere un'icona manualmente nel template

```blade
<div class="flex items-center">
    <x-filament::icon name="heroicon-o-document-text" class="mr-2 h-5 w-5" />
    {{ $getLabel() }}
</div>
```

## Errori Comuni

Un errore comune è tentare di utilizzare il metodo `icon()` direttamente sul componente `FileUpload`:

```php
// ❌ QUESTO CAUSERÀ UN ERRORE
Forms\Components\FileUpload::make('document')
    ->icon('heroicon-o-document-text') // BadMethodCallException: Method Filament\Forms\Components\FileUpload::icon does not exist
```

## Riferimenti

- [Documentazione Filament FileUpload](https://filamentphp.com/docs/3.x/forms/fields/file-upload)
- [API Components Filament](../UI/docs/filament/components-api.md)

> **NOTA**: Questa documentazione segue la regola di centralizzare tutte le documentazioni UI nel modulo UI con collegamenti bidirezionali dagli altri moduli.


---

## Fonte: `docs/filament/label-translation-system.md`

# Sistema di Traduzione Automatica delle Etichette (Label) in Filament

## Regola Fondamentale

> **NON UTILIZZARE MAI IL METODO ->label() NEI COMPONENTI FILAMENT**

Le etichette sono gestite automaticamente dal `LangServiceProvider` e dai file di traduzione del modulo. Usare `->label()` direttamente sovrascrive questo meccanismo, causando inconsistenze e difficoltà di manutenzione.

## Come Funziona

Il sistema di traduzione automatica delle etichette funziona in questo modo:

1. Il `LangServiceProvider` registra handler per i componenti Filament (Field, Column, Filter, ecc.)
2. Quando un componente viene creato, l'`AutoLabelAction` determina automaticamente:
   - Da quale modulo proviene il componente
   - Il nome del campo/componente
   - La chiave di traduzione appropriata

3. La struttura delle chiavi di traduzione segue questa convenzione:
   ```
   modulo::fields.nome_campo.label
   ```

4. Se una traduzione non esiste, viene creata automaticamente

## Vantaggi

- **Coerenza**: Tutte le etichette seguono lo stesso formato
- **Manutenibilità**: Separazione tra codice e testo
- **Multilinguismo**: Facile gestione delle traduzioni
- **Automatizzazione**: Nessun lavoro manuale richiesto

## Implementazione Corretta

```php
// ERRATO ❌
Forms\Components\TextInput::make('first_name')
    ->label('Nome')
    ->required();

// CORRETTO ✅
Forms\Components\TextInput::make('first_name')
    ->required();
```

Le traduzioni vanno definite nel file di traduzione del modulo, ad esempio:

```php
// resources/lang/it/patient.php
return [
    'fields' => [
        'first_name' => [
            'label' => 'Nome',
            'help' => 'Inserisci il nome',
        ],
        // altri campi...
    ],
];
```

## Debugging

Se vedi un'etichetta come `FIX:modulo::fields.nome_campo.label`, significa che il sistema non ha trovato una traduzione e ha generato automaticamente una chiave. Controlla che:

1. I file di traduzione esistano nella posizione corretta
2. La struttura delle chiavi di traduzione sia corretta
3. Il `LangServiceProvider` sia stato registrato correttamente

## Collegamenti

- [Implementazione del LangServiceProvider](Modules/Lang/app/Providers/LangServiceProvider.php)
- [AutoLabelAction](Modules/Lang/app/Actions/Filament/AutoLabelAction.php)
- [Documentazione Filament sui Form](https://filamentphp.com/docs/3.x/forms/fields/getting-started)


---

## Fonte: `docs/filament/list-records.md`

# List Records in Filament

## Estensione Corretta

```php
// ❌ ERRATO: Non estendere ListRecords
use Filament\Resources\Pages\ListRecords;

class ListMyRecords extends ListRecords
{
    // ...
}

// ✅ CORRETTO: Estendere XotBaseListRecords
use Modules\Xot\Filament\Resources\Pages\XotBaseListRecords;

class ListMyRecords extends XotBaseListRecords
{
    protected static string $resource = MyResource::class;

    public function getListTableColumns(): array
    {
        return [
            // definizione colonne
        ];
    }
}
```

## Metodi Obbligatori

Quando si estende `XotBaseListRecords`, è necessario implementare i seguenti metodi:

1. `getListTableColumns()`: Definisce le colonne della tabella
2. `getListTableActions()`: Definisce le azioni per singola riga
3. `getListTableBulkActions()`: Definisce le azioni di massa
4. `getListTableFilters()`: Definisce i filtri della tabella

## Convenzioni Importanti

1. **Prefisso List**:
   - Tutti i metodi relativi alla tabella DEVONO avere il prefisso "List"
   - Es: `getListTableColumns()` invece di `getTableColumns()`

2. **Visibilità dei Metodi**:
   - Tutti i metodi devono essere `public`
   - Non cambiare la visibilità dei metodi ereditati

3. **Namespace**:
   ```php
   use Modules\Xot\Filament\Resources\Pages\XotBaseListRecords;
   ```

## Errori Comuni da Evitare

1. **❌ Estensione Errata**:
   ```php
   // NON estendere mai ListRecords direttamente
   use Filament\Resources\Pages\ListRecords;
   ```

2. **❌ Metodi Senza Prefisso List**:
   ```php
   // NON usare i metodi senza prefisso List
   public function getTableColumns(): array
   public function getTableActions(): array
   public function getTableBulkActions(): array
   ```

3. **❌ Visibilità Errata**:
   ```php
   // NON cambiare la visibilità dei metodi
   protected function getListTableColumns(): array
   ```

## Best Practices

1. **Organizzazione del Codice**:
   ```php
   class ListMyRecords extends XotBaseListRecords
   {
       protected static string $resource = MyResource::class;

       public function getListTableColumns(): array
       {
           return [
               TextColumn::make('id')->sortable(),
               TextColumn::make('name')->searchable(),
           ];
       }

       public function getListTableActions(): array
       {
           return [
               EditAction::make(),
               DeleteAction::make(),
           ];
       }

       public function getListTableBulkActions(): array
       {
           return [
               DeleteBulkAction::make(),
           ];
       }
   }
   ```

2. **Traduzioni**:
   - Usare `static::trans()` per le traduzioni
   - Definire le traduzioni nel file di lingua del modulo

3. **Permessi**:
   - Implementare controlli nei mount()
   - Usare can() per azioni condizionali

## Note Importanti

1. XotBaseListRecords fornisce funzionalità aggiuntive rispetto a ListRecords:
   - Gestione automatica delle traduzioni
   - Integrazione con il sistema di permessi
   - Funzionalità custom del framework

2. La configurazione della tabella deve essere sempre nella classe List, non nel Resource

3. Mantenere la coerenza in tutto il progetto usando sempre XotBaseListRecords

```php
declare(strict_types=1);

namespace Modules\XXX\Filament\Resources\XXXResource\Pages;

use Exception;
use Filament\Actions;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\ActionGroup;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Tables\Actions\ViewAction;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\ActionsPosition;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Table;
use Modules\UI\Enums\TableLayoutEnum;
use Modules\UI\Filament\Actions\Table\TableLayoutToggleTableAction;
use Modules\Xot\Filament\Traits\TransTrait;
use Webmozart\Assert\Assert;
use Modules\Xot\Filament\Resources\Pages\XotBaseListRecords;


class ListXXX extends XotBaseListRecords
{
    
    protected static string $resource = XXXResource::class;

    

    

  

    public function getGridTableColumns(): array
    {
        return [
        ];
    }

    public function getListTableColumns(): array
    {
        return [
        ];
    }

    public function getTableFilters(): array
    {
        return [
        ];
    }

    public function getTableActions(): array
    {
        return [
            
            ViewAction::make()
                ->label(''),
            EditAction::make()
                ->label(''),
            DeleteAction::make()
                ->label('')
                ->requiresConfirmation(),
        ];
    }

    public function getTableBulkActions(): array
    {
        return [
            DeleteBulkAction::make(),
        ];
    }

    public function table(Table $table): Table
    {
        return $table
            // ->columns($this->getTableColumns())
            ->columns($this->layoutView->getTableColumns())
            ->contentGrid($this->layoutView->getTableContentGrid())
            ->headerActions($this->getTableHeaderActions())

            ->filters($this->getTableFilters())
            ->filtersLayout(FiltersLayout::AboveContent)
            ->persistFiltersInSession()
            ->actions($this->getTableActions())
            ->bulkActions($this->getTableBulkActions())
            ->actionsPosition(ActionsPosition::BeforeColumns)
            ->defaultSort(
                column: 'created_at',
                direction: 'DESC',
            );
    }
}
```


---

## Fonte: `docs/filament/modules.md`

---
title: Moduli Filament
description: Moduli Filament
extends: _layouts.documentation
section: content
---

# Moduli Filament {#moduli-filament}

Url di riferimento https://github.com/savannabits/filament-modules
Installare il pacchetto di savannabits
```php
composer require coolsam/modules
```
Al suo interno si avrà già inglobato nwidart/laravel-modules.

Per creare un modulo eseguire i comandi artisan di nwidart
url di riferimento https://nwidart.com/laravel-modules/v6/advanced-tools/artisan-commands
```php
php artisan module:make NomeModulo
```
Per creare l'AdminPanelProvider di filament nel modulo eseguire
```php
php artisan module:make-filament-panel admin NomeModulo # php artisan module:make-filament-panel [id] [module]
```
Sostituire il codice generato con
```php
<?php

declare(strict_types=1);

namespace Modules\NomeModulo\Providers\Filament;

use Modules\Xot\Providers\Filament\XotBasePanelProvider;

class AdminPanelProvider extends XotBasePanelProvider
{
    protected string $module = 'NomeModulo';
}

```


---

## Fonte: `docs/filament/nested-resource.md`

---
title: Nested Resource
description: Nested Resource
extends: _layouts.documentation
section: content
---

# Nested Resource {#nested-resource}

## Installazione

Per creare una nested resource su Filament, e quindi una route annidata, come ad esempio:

```bash
http://sito.com/categories/{category}/products/{product}/variations
```

utilizziamo questo pacchetto:

```bash
https://github.com/laraxot/filament-nested-resources.git
```

Per utilizzare il pacchetto bisogna installarlo come package.

Quindi segui la seguente procedura:

- Nella cartella "laravel" crea la sotto-cartella "packages"

- Nella cartella packages esegui il seguente comando da terminale:

```bash
git submodule add https://github.com/laraxot/filament-nested-resources.git
```

- Nel file composer.json della cartella "laravel" aggiungi le seguenti linee:

Dentro alla sezione "require":

```php
"sevendays-digital/filament-nested-resources": "*",
```

Dentro alla sezione "repositories":

```php
{
    "type": "path",
    "url": "./packages/sevendays-digital/filament-nested-resources"
}
```

Poi dentro al file .gitmodules

```bash
[submodule "packages/sevendays-digital/filament-nested-resources"]
	path = packages/sevendays-digital/filament-nested-resources
	url = https://github.com/laraxot/filament-nested-resources.git
```

Ok, a questo punto il pacchetto dovrebbe funzionare.

## Utilizzo

Il pacchetto può essere utilizzato principalmente in due modi diversi.

### Relazioni hasOne, hasMany (dove l'inversa è BelogsTo)

- Nella Filament Resource figlia, estendi NestedResource al posto di Resource

- inserisci il parent nel metodo getParent

```php
use SevendaysDigital\FilamentNestedResources\Columns\ChildResourceLink;
use SevendaysDigital\FilamentNestedResources\NestedResource;

class ChildModelResource extends NestedResource
{
    public static function getParent(): string
    {
        return ParentModelResource::class;
    }
}
```

- per ogni pagina (List, Edit, Create) della Filament Resource, devi usare questo Trait:

```php
use SevendaysDigital\FilamentNestedResources\ResourcePages\NestedPage;
```

- nella Resource Padre, aggiungi questo bottone alla tabella:

```php
public static function table(Table $table): Table
{
    return $table
        ->columns([
            ChildResourceLink::make(ChildModelResource::class),
        ]);
}
```

- aggiungi la relazione al modello che corrisponde alla Resource Genitore (hasOne, hasMany)

- aggiungi la relazione INVERSA al modello che corrisponde alla Resource Figlia (BelongsTo)

### Relazioni belongsToMany (molti a molti)

- Nella Filament Resource figlia, estendi NestedResource al posto di Resource

- inserisci il parent nel metodo getParent

```php
use SevendaysDigital\FilamentNestedResources\Columns\ChildResourceLink;
use SevendaysDigital\FilamentNestedResources\NestedResource;

class ChildModelResource extends NestedResource
{
    public static function getParent(): string
    {
        return ParentModelResource::class;
    }
}
```

- per ogni pagina (List, Edit, Create) della Filament Resource, devi usare questo Trait:

```php
use SevendaysDigital\FilamentNestedResources\ResourcePages\NestedPage;
```

- nella Resource Padre, aggiungi questo bottone alla tabella:

```php
public static function table(Table $table): Table
{
    return $table
        ->columns([
            ChildResourceLink::make(ChildModelResource::class),
        ]);
}
```

- aggiungi la relazione al modello che corrisponde alla Resource Genitore (belongsToMany)

- aggiungi la relazione INVERSA al modello che corrisponde alla Resource Figlia (belongsToMany)

- IN AGGIUNTA A QUELLO CHE HO SCRITTO SOPRA, aggiungi questo scope al modello FIGLIO

```php
public function scopeOfMODELLO_PADRE($query,$parent)
    {
        return $query->whereRelation('ModelloPadrePlurale', 'ModelloPadrePlurale.key', $parent);
    }
```

### Accedere al genitore

Quando hai bisogno del genitore nel contesto di Livewire, come ad esempio nel form, puoi aggiungere il secondo argomento al tuo metodo di form:

```php
public static function form(Form $form, ?Event $parent = null): Form;
```

Dove Event è il modello che dovrebbe essere il genitore.

### Barra laterale

Per impostazione predefinita, quando sei in un "contesto", la barra laterale registrerà la voce di menu per tale risorsa.

Quindi, se ti trovi all'interno di un Progetto che ha documenti, la barra laterale mostrerà i documenti quando sei su un progetto o su un livello più profondo.

Se non desideri questo comportamento, puoi impostare **shouldRegisterNavigationWhenInContext** su **false** nella risorsa figlia.

### Note

Assicurati semplicemente di impostare uno slug personalizzato per le risorse in modo che generi percorsi univoci.

https://filamentphp.com/project_docs/2.x/admin/resources/getting-started#customizing-the-url-slug


---

## Fonte: `docs/filament/no-label-rule.md`

# REGOLA CRITICA: MAI ->label() nei Componenti Filament UI

## Principio Fondamentale per il Modulo UI
**È ASSOLUTAMENTE VIETATO utilizzare ->label() nei componenti Filament del modulo UI. Le traduzioni devono essere gestite ESCLUSIVAMENTE tramite i file di traduzione del modulo.**

## Violazioni Identificate nel Modulo UI
Il modulo UI contiene numerosi componenti Filament che potrebbero utilizzare ->label() in violazione delle regole di traduzione centralizzata.

## Anti-Pattern VIETATI nel Modulo UI
```php
// ❌ ERRORE CRITICO: ->label() è VIETATO
Components\TextInput::make('name')->label('Nome'),
Components\Select::make('layout')->label('Layout'),
Components\Toggle::make('is_active')->label('Attivo'),
Components\FileUpload::make('icon')->label('Icona'),

// ❌ ERRORE: Anche con traduzioni inline
Components\TextInput::make('name')->label(__('ui::fields.name.label')),
```

## Pattern CORRETTI per il Modulo UI
```php
// ✅ CORRETTO: Nessun ->label(), traduzione automatica
Components\TextInput::make('name'),
Components\Select::make('layout'),
Components\Toggle::make('is_active'),
Components\FileUpload::make('icon'),
```

## Struttura Traduzioni per il Modulo UI
```php
// Modules/UI/lang/it/components.php
return [
    'fields' => [
        'name' => [
            'label' => 'Nome',
            'placeholder' => 'Inserisci il nome',
            'helper_text' => 'Nome del componente UI',
        ],
        'layout' => [
            'label' => 'Layout',
            'placeholder' => 'Seleziona un layout',
            'helper_text' => 'Tipo di layout per la visualizzazione',
        ],
        'is_active' => [
            'label' => 'Attivo',
            'helper_text' => 'Indica se il componente è attivo',
        ],
        'icon' => [
            'label' => 'Icona',
            'placeholder' => 'Carica un\'icona',
            'helper_text' => 'Icona del componente UI',
        ],
    ],
];
```

## Componenti UI Specifici da Verificare
1. **TableLayoutEnum** - Verificare che non usi ->label()
2. **Form Components** - Tutti i componenti form del modulo UI
3. **Widget Components** - Widget e dashboard components
4. **Resource Components** - Risorse Filament del modulo UI

## Filosofia del Modulo UI
- **Filosofia**: "L'interfaccia utente deve essere cristallina come le sue traduzioni"
- **Politica**: "Non avrai ->label() nei componenti UI"
- **Religione**: "La localizzazione UI è sacra e automatica"
- **Zen**: "Silenzio del codice UI, eloquenza delle traduzioni"

## Audit Immediato Richiesto
```bash
# Cerca tutti i ->label() nel modulo UI
grep -r "->label(" Modules/UI/

# Cerca in tutti i file Filament
find Modules/UI/ -name "*.php" -exec grep -l "->label(" {} \;
grep -r "->label(" Modules/UI/

# Cerca in tutti i file Filament
find Modules/UI/ -name "*.php" -exec grep -l "->label(" {} \;
grep -r "->label(" Modules/UI/

# Cerca in tutti i file Filament
find Modules/UI/ -name "*.php" -exec grep -l "->label(" {} \;
grep -r "->label(" Modules/UI/

# Cerca in tutti i file Filament
find Modules/UI/ -name "*.php" -exec grep -l "->label(" {} \;
```

## Processo di Correzione per il Modulo UI
1. **Identificare** tutti i file con ->label()
2. **Rimuovere** sistematicamente ogni ->label()
3. **Verificare** che esistano le traduzioni appropriate
4. **Testare** che i componenti funzionino correttamente

## Regola d'Oro per il Modulo UI
**"Se vedi ->label() in qualsiasi componente del modulo UI, ELIMINALO IMMEDIATAMENTE."**

## Collegamenti
- [../../../docs/filament-no-label-rule.md](../../../../docs/filament-no-label-rule.md)
- [automatic-translations.md](domain-06.md)
- [label-translation-system.md](domain-06.md)
- [best-practices.md](domain-06.md)

*Ultimo aggiornamento: 2025-08-04*


---

## Fonte: `docs/filament/pulse.md`

https://bitbucket.org/modcreative/wayble-pulse/src/main/filament/Widgets/Charts/SignalHitsByCategory.php


---

## Fonte: `docs/filament/resource.md`

---
title: Creazione di una Resource
description: Creazione di una Resource
extends: _layouts.documentation
section: content
---

# Creazione di una Resource {#creazione-resource}

- vedi doc savanna e crea le resource con:

```bash
#Page: Pass the Module name as an argument and the name of page.
php artisan module:make-filament-page {module?} {name?} {--R|resource=} {--T|type=} {--F|force}

#Resources: Pass the Module name as an argument and the name of resources.
php artisan module:make-filament-resource {module?} {name?} {--soft-deletes} {--view} {--G|generate} {--S|simple} {--F|force}

#Widgets: Pass the Module name as an argument and the name of widget.
php artisan module:make-filament-widget {module?} {name?} {--R|resource=} {--C|chart} {--T|table} {--S|stats-overview} {--F|force}

#RelationManagers: Pass the Module name as an argument and the name of RelationManager.
php artisan module:make-filament-relation-manager {module?} {resource?} {relationship?} {recordTitleAttribute?} {--attach} {--associate} {--soft-deletes} {--view} {--F|force}
```

- aggiungi Traits di Savanna alle resource:

namespace YourNamespace\Resources;

use Savannabits\FilamentModules\Concerns\ContextualResource;
use Filament\Resources\Resource;

```bash
class UserResource extends \Modules\Xot\Filament\Resources\XotBaseResource
{
    //
}
```


---

## Fonte: `docs/filament/resources.md`

# Risorse Filament

## Documentazione Dettagliata

- [Componenti](./components.md)
- [Form](./forms.md)
- [Tabelle](./tables.md)

## Struttura delle Risorse

1. **Base**
   - Model associato
   - Service provider
   - Configurazione

2. **Form**
   - Campi personalizzati
   - Validazione
   - Relazioni

3. **Tabelle**
   - Colonne personalizzate
   - Filtri
   - Azioni

## Best Practices

1. **Sviluppo**
   - Utilizzare i trait forniti
   - Personalizzare solo quando necessario
   - Documentare le modifiche

2. **Performance**
   - Ottimizzare le query
   - Utilizzare eager loading
   - Gestire la cache

3. **Manutenzione**
   - Aggiornare con le nuove versioni
   - Verificare la compatibilità
   - Testare le modifiche

## Integrazione

1. **UI**
   - Utilizzare i componenti standard
   - Personalizzare quando necessario
   - Mantenere la coerenza

2. **Traduzioni**
   - Utilizzare le chiavi corrette
   - Mantenere la coerenza
   - Documentare le modifiche

3. **Permessi**
   - Configurare correttamente
   - Testare i permessi
   - Documentare le regole

## Collegamenti tra versioni di resources.md
* [resources.md](docs/tecnico/filament/resources.md)
* [resources.md](../../../UI/docs/filament/resources.md)


---

## Fonte: `docs/filament/theme.md`

https://fly.io/laravel-bytes/filamentphp-adding-some-style/


---

## Fonte: `docs/filament/vendor.md`

---
title: Ripristinare cartella vendor
description: Ripristinare cartella vendor
extends: _layouts.documentation
section: content
---

# Ripristinare la cartella vendor

Per ripristinare la cartella laravel\resources\views\vendor dove si trovano tutti i file di filament eseguire:  

```bash
php artisan vendor:publish
```
digitare il numero 0 e premere invio

NB: La cartella non la sovrascrive perciò bisogna prima spostarla

---

## Fonte: `docs/filament/wizard-best-practices.md`

# Best Practices per i Wizard in Filament

## Regola Fondamentale: Estrazione dei Metodi per gli Step

Quando si implementa un `Wizard` in Filament, **non inserire mai direttamente** gli step all'interno del metodo `make()`, ma **sempre utilizzare metodi dedicati** che restituiscano un oggetto `Forms\Components\Wizard\Step`.

### Approccio Corretto

```php
// ✅ CORRETTO
public static function getFormSchemaWidget(): array
{
    return [
        Forms\Components\Wizard::make([
            self::getPersonalDataStep(),
            self::getContactsStep(),
            self::getPrivacyStep(),
        ])
        ->skippable(false)
    ];
}

protected static function getPersonalDataStep(): Forms\Components\Wizard\Step
{
    return Forms\Components\Wizard\Step::make('Dati Personali')
        ->icon('heroicon-o-user')
        ->description('Inserisci i tuoi dati personali')
        ->schema([
            // ...componenti del form
        ]);
}
```

### Approccio da Evitare

```php
// ❌ ERRATO
public static function getFormSchemaWidget(): array
{
    return [
        Forms\Components\Wizard::make([
            Forms\Components\Wizard\Step::make('Dati Personali')
                ->icon('heroicon-o-user')
                ->description('Inserisci i tuoi dati personali')
                ->schema([
                    // ...componenti del form
                ]),
            Forms\Components\Wizard\Step::make('Contatti')
                ->icon('heroicon-o-envelope')
                ->description('Inserisci i tuoi contatti')
                ->schema([
                    // ...componenti del form
                ]),
            // ...altri step
        ])
        ->skippable(false)
    ];
}
```

## Motivazioni

### 1. Separazione delle Responsabilità

Ogni step di un wizard rappresenta una fase logica distinta del processo. Estrarre ciascuno step in un metodo dedicato rispetta il principio di **Single Responsibility** (Responsabilità Singola) del SOLID, assegnando a ciascun metodo la responsabilità di definire un singolo step.

### 2. Leggibilità e Manutenibilità

- **Riduzione della complessità**: Il metodo principale `getFormSchemaWidget()` diventa più snello e facile da leggere
- **Nomi descrittivi**: I metodi come `getPersonalDataStep()` o `getContactsStep()` comunicano chiaramente il loro scopo
- **Navigazione del codice**: È più facile trovare e navigare tra i diversi step usando l'IDE

### 3. Riutilizzabilità

- Gli step possono essere facilmente riutilizzati in altri wizard o form
- Facilita la creazione di varianti di wizard che condividono alcuni step

### 4. Testabilità

- Ogni step può essere testato in isolamento
- Semplifica la scrittura di test unitari specifici per ciascuno step

### 5. Collaborazione nel Team

- Diversi sviluppatori possono lavorare contemporaneamente su step diversi
- Riduce i conflitti di merge quando più persone modificano lo stesso file

### 6. Scalabilità

- Facilita l'aggiunta, la rimozione o la riorganizzazione degli step
- Permette di gestire wizard complessi con molti step senza perdere in leggibilità

## Esempi Pratici

### Esempio di Implementazione Completa

```php
class PatientResource extends XotBaseResource
{
    public static function getFormSchemaWidget(): array
    {
        return [
            Forms\Components\Wizard::make([
                self::getPersonalDataStep(),
                self::getDocumentsStep(),
                self::getPreVisitStep(),
                self::getPrivacyStep(),
            ])
            ->skippable(false)
            ->submitAction(new HtmlString(self::getSubmitButton()))
        ];
    }

    protected static function getPersonalDataStep(): Forms\Components\Wizard\Step
    {
        return Forms\Components\Wizard\Step::make('Dati Personali')
            ->icon('heroicon-o-user')
            ->description('Inserisci i tuoi dati personali')
            ->schema([
                Forms\Components\TextInput::make('first_name')
                    ->label('Nome')
                    ->required(),
                Forms\Components\TextInput::make('last_name')
                    ->label('Cognome')
                    ->required(),
                // ...altri campi
            ]);
    }

    // ...altri metodi per gli step
}
```

## Gestione di Step Condizionali

L'estrazione in metodi dedicati facilita anche la gestione di step condizionali:

```php
public static function getFormSchemaWidget(): array
{
    $steps = [
        self::getPersonalDataStep(),
        self::getContactsStep(),
    ];

    if (auth()->user()->hasRole('doctor')) {
        $steps[] = self::getMedicalInfoStep();
    }

    $steps[] = self::getPrivacyStep();

    return [
        Forms\Components\Wizard::make($steps)
            ->skippable(false)
    ];
}
```

## Collegamenti Bidirezionali

- [Filament Resources Structure](architecture-01.md)
- [Form Components](domain-07.md)
- [Filament Best Practices](../../Xot/docs/filament-best-practices.md)


---

## Fonte: `docs/filament-4x-upgrade-report.md`

# Rapporto Aggiornamento Filament 4.x - Modulo UI

**Data**: 2025-01-27
**Status**: ✅ COMPLETATO
**Versione Filament**: 4.0.17

## 🔧 Correzioni Implementate

### 1. Widget FullCalendar Disabilitato
**Problema**: Dipendenza da `saade/filament-fullcalendar` non compatibile con Filament 4.x
**Soluzione**: Disabilitazione temporanea del widget

**File disabilitato**:
- `UserCalendarWidget.php` - esteso `FullCalendarWidget` da `saade/filament-fullcalendar`

**Modifiche applicate**:
```php
// PRIMA (errore)
use Saade\FilamentFullCalendar\Widgets\FullCalendarWidget;
class UserCalendarWidget extends FullCalendarWidget
{
    use InteractsWithEvents;
    protected static ?string $view = 'ui::filament.widgets.user-calendar';
}

// DOPO (corretto)
// Temporaneamente commentato per compatibilità Filament 4.x
// use Saade\FilamentFullCalendar\Widgets\FullCalendarWidget;
class UserCalendarWidget extends \Filament\Widgets\Widget
{
    // Temporaneamente commentato per compatibilità Filament 4.x
    // use InteractsWithEvents;
    public string $type;
}
```

**View placeholder creata**:
- `resources/views/filament/widgets/user-calendar.blade.php` - Messaggio di disabilitazione temporanea

## 📦 Pacchetti Coinvolti

### Pacchetti Non Compatibili (Temporaneamente)
- `saade/filament-fullcalendar` - Widget calendario interattivo

### Stato Compatibilità
- ❌ **FullCalendar**: In attesa di aggiornamento pacchetto

## 🔄 Piano di Riattivazione

### Fase 1: Monitoraggio Pacchetti
- [ ] Verificare aggiornamenti `saade/filament-fullcalendar`
- [ ] Controllare compatibilità con Filament 4.x

### Fase 2: Test di Compatibilità
- [ ] Testare pacchetto con Filament 4.x
- [ ] Verificare funzionalità calendario (eventi, drag&drop, modal)
- [ ] Testare performance e stabilità

### Fase 3: Riattivazione
- [ ] Riattivare UserCalendarWidget
- [ ] Aggiornare codice per nuove API
- [ ] Testare integrazione completa

## 🚀 Funzionalità Alternative

### Soluzioni Temporanee
1. **Calendario Base**: Implementazione calendario semplice con HTML/CSS
2. **Integrazione Esterna**: Embed di calendario esterno
3. **API Custom**: Implementazione personalizzata con Livewire

### Esempio Calendario Base
```php
// Widget calendario semplice
class SimpleCalendarWidget extends \Filament\Widgets\Widget
{
    protected static ?string $view = 'ui::filament.widgets.simple-calendar';

    public function getEvents(): array
    {
        // Logica per recuperare eventi
        return [];
    }
}
```

## 🔗 Collegamenti

- [Guida Ufficiale Filament 4.x](https://filamentphp.com/docs/4.x/upgrade-guide)
- [Pacchetto FullCalendar](https://github.com/saade/filament-fullcalendar)
- [Documentazione Modulo UI](../README.md)

## 📋 Checklist Completata

- [x] Disabilitato UserCalendarWidget
- [x] Commentato import FullCalendarWidget
- [x] Commentato trait InteractsWithEvents
- [x] Cambiato ereditarietà a \Filament\Widgets\Widget
- [x] Rimosso proprietà $view conflittuale
- [x] Creato view placeholder per widget disabilitato
- [x] Aggiornamento Filament 4.x completato con successo

## 🎯 Impatto Funzionale

### Funzionalità Temporaneamente Non Disponibili
- Calendario interattivo con eventi
- Drag & drop per eventi
- Modal di creazione/modifica eventi
- Visualizzazione eventi per tipo

### Funzionalità Mantenute
- Tutte le altre funzionalità del modulo UI
- Widget base di Filament 4.x
- Sistema di autenticazione e autorizzazione

*Ultimo aggiornamento: 2025-01-27*
# Rapporto Aggiornamento Filament 4.x - Modulo UI

**Data**: 2025-01-27
**Status**: ✅ COMPLETATO
**Versione Filament**: 4.0.17

## 🔧 Correzioni Implementate

### 1. Widget FullCalendar Disabilitato
**Problema**: Dipendenza da `saade/filament-fullcalendar` non compatibile con Filament 4.x
**Soluzione**: Disabilitazione temporanea del widget

**File disabilitato**:
- `UserCalendarWidget.php` - esteso `FullCalendarWidget` da `saade/filament-fullcalendar`

**Modifiche applicate**:
```php
// PRIMA (errore)
use Saade\FilamentFullCalendar\Widgets\FullCalendarWidget;
class UserCalendarWidget extends FullCalendarWidget
{
    use InteractsWithEvents;
    protected static ?string $view = 'ui::filament.widgets.user-calendar';
}

// DOPO (corretto)
// Temporaneamente commentato per compatibilità Filament 4.x
// use Saade\FilamentFullCalendar\Widgets\FullCalendarWidget;
class UserCalendarWidget extends \Filament\Widgets\Widget
{
    // Temporaneamente commentato per compatibilità Filament 4.x
    // use InteractsWithEvents;
    public string $type;
}
```

**View placeholder creata**:
- `resources/views/filament/widgets/user-calendar.blade.php` - Messaggio di disabilitazione temporanea

## 📦 Pacchetti Coinvolti

### Pacchetti Non Compatibili (Temporaneamente)
- `saade/filament-fullcalendar` - Widget calendario interattivo

### Stato Compatibilità
- ❌ **FullCalendar**: In attesa di aggiornamento pacchetto

## 🔄 Piano di Riattivazione

### Fase 1: Monitoraggio Pacchetti
- [ ] Verificare aggiornamenti `saade/filament-fullcalendar`
- [ ] Controllare compatibilità con Filament 4.x

### Fase 2: Test di Compatibilità
- [ ] Testare pacchetto con Filament 4.x
- [ ] Verificare funzionalità calendario (eventi, drag&drop, modal)
- [ ] Testare performance e stabilità

### Fase 3: Riattivazione
- [ ] Riattivare UserCalendarWidget
- [ ] Aggiornare codice per nuove API
- [ ] Testare integrazione completa

## 🚀 Funzionalità Alternative

### Soluzioni Temporanee
1. **Calendario Base**: Implementazione calendario semplice con HTML/CSS
2. **Integrazione Esterna**: Embed di calendario esterno
3. **API Custom**: Implementazione personalizzata con Livewire

### Esempio Calendario Base
```php
// Widget calendario semplice
class SimpleCalendarWidget extends \Filament\Widgets\Widget
{
    protected static ?string $view = 'ui::filament.widgets.simple-calendar';

    public function getEvents(): array
    {
        // Logica per recuperare eventi
        return [];
    }
}
```

## 🔗 Collegamenti

- [Guida Ufficiale Filament 4.x](https://filamentphp.com/docs/4.x/upgrade-guide)
- [Pacchetto FullCalendar](https://github.com/saade/filament-fullcalendar)
- [Documentazione Modulo UI](../README.md)

## 📋 Checklist Completata

- [x] Disabilitato UserCalendarWidget
- [x] Commentato import FullCalendarWidget
- [x] Commentato trait InteractsWithEvents
- [x] Cambiato ereditarietà a \Filament\Widgets\Widget
- [x] Rimosso proprietà $view conflittuale
- [x] Creato view placeholder per widget disabilitato
- [x] Aggiornamento Filament 4.x completato con successo

## 🎯 Impatto Funzionale

### Funzionalità Temporaneamente Non Disponibili
- Calendario interattivo con eventi
- Drag & drop per eventi
- Modal di creazione/modifica eventi
- Visualizzazione eventi per tipo

### Funzionalità Mantenute
- Tutte le altre funzionalità del modulo UI
- Widget base di Filament 4.x
- Sistema di autenticazione e autorizzazione

*Ultimo aggiornamento: 2025-01-27*


---

## Fonte: `docs/filament-4x-upgrade.md`

# Filament 4.x Upgrade - Modulo UI

**Data**: 2025-09-30
**Status**: ✅ COMPLETATO
**Versione Filament**: 4.0.20

## 🎯 Panoramica

Il modulo UI è stato aggiornato con successo a Filament 4.x. Le modifiche principali riguardano il `UserCalendarWidget`.

## 🔧 Modifiche Applicate

### UserCalendarWidget

**File**: `Modules/UI/app/Filament/Widgets/UserCalendarWidget.php`

**Problema**: Dipendenza da `saade/filament-fullcalendar` non compatibile con Filament 4.x

**Soluzione**: Disabilitazione temporanea del widget calendario

#### Modifiche Specifiche

```php
// PRIMA (Filament 3)
use Saade\FilamentFullCalendar\Widgets\FullCalendarWidget;
use Saade\FilamentFullCalendar\Widgets\Concerns\InteractsWithEvents;

class UserCalendarWidget extends FullCalendarWidget
{
    use InteractsWithEvents;

    protected static ?string $view = 'ui::filament.widgets.user-calendar';
    // ...
}

// DOPO (Filament 4)
// use Saade\FilamentFullCalendar\Widgets\FullCalendarWidget;
// use Saade\FilamentFullCalendar\Widgets\Concerns\InteractsWithEvents;

class UserCalendarWidget extends \Filament\Widgets\Widget
{
    protected string $view = 'ui::filament.widgets.user-calendar';

    // Temporaneamente commentato per compatibilità Filament 4.x
    // use InteractsWithEvents;
    // ...
}
```

#### Dettaglio Cambiamenti

1. **Import commentati**:
   - `use Saade\FilamentFullCalendar\Widgets\FullCalendarWidget;`
   - `use Saade\FilamentFullCalendar\Widgets\Concerns\InteractsWithEvents;`

2. **Classe base cambiata**:
   - Da: `extends FullCalendarWidget`
   - A: `extends \Filament\Widgets\Widget`

3. **Trait commentato**:
   - `use InteractsWithEvents;` → commentato

4. **Proprietà $view aggiornata**:
   - Da: `protected static ?string $view`
   - A: `protected string $view`

5. **Funzionalità mantenute**:
   - `fetchEvents(array $fetchInfo): array` - Per futura riattivazione
   - `getFormSchema(): array` - Per futura riattivazione
   - `onDateSelect()` - Per futura riattivazione
   - `getActionName()` - Logica custom mantenuta

## 📦 Dipendenze

### Pacchetto Non Compatibile

**Nome**: `saade/filament-fullcalendar`
**Status**: ❌ Non compatibile con Filament 4.x
**Repository**: https://github.com/saade/filament-fullcalendar

### Piano di Riattivazione

1. **Monitoraggio**: Verificare aggiornamenti del pacchetto
2. **Testing**: Testare compatibilità con Filament 4.x
3. **Riattivazione**: Decommentare codice e ripristinare funzionalità

```bash
# Verifica versione compatibile
composer show saade/filament-fullcalendar

# Se disponibile versione 4.x
composer require saade/filament-fullcalendar:"^4.0"
```

## 🔄 Codice per Riattivazione

Quando il pacchetto sarà compatibile:

```php
// 1. Decommentare imports
use Saade\FilamentFullCalendar\Widgets\FullCalendarWidget;
use Saade\FilamentFullCalendar\Widgets\Concerns\InteractsWithEvents;

// 2. Ripristinare extends
class UserCalendarWidget extends FullCalendarWidget
{
    // 3. Decommentare trait
    use InteractsWithEvents;

    // 4. Verificare proprietà $view (probabilmente static)
    protected static string $view = 'ui::filament.widgets.user-calendar';

    // ... resto del codice già presente
}
```

## 🎨 View Template

La view `ui::filament.widgets.user-calendar` deve essere aggiornata per mostrare:
- Messaggio temporaneo di disabilitazione
- Link alla documentazione
- Alternativa manuale (se applicabile)

## 🔗 Collegamenti

- [Filament 4.x Upgrade Guide](https://filamentphp.com/docs/4.x/upgrade-guide)
- [Filament Widgets](https://filamentphp.com/docs/4.x/panels/widgets)
- [saade/filament-fullcalendar](https://github.com/saade/filament-fullcalendar)

## 📋 Checklist

- [x] Commentati import da `saade/filament-fullcalendar`
- [x] Cambiato extends da `FullCalendarWidget` a `Widget`
- [x] Commentato trait `InteractsWithEvents`
- [x] Aggiornato proprietà `$view` (rimosso `static`)
- [x] Mantenute funzionalità per riattivazione futura
- [x] Documentazione creata
- [ ] View template aggiornato con messaggio temporaneo
- [ ] Monitoraggio aggiornamenti pacchetto

## 🚨 Note Importanti

1. **Breaking Change**: La proprietà `$view` in Filament 4 **non è più statica**
2. **Compatibilità**: Il widget attuale non renderà il calendario fino all'aggiornamento del pacchetto
3. **Funzionalità**: Metodi `fetchEvents()`, `getFormSchema()`, `onDateSelect()` sono pronti per la riattivazione
4. **Testing**: Testare approfonditamente il widget quando il pacchetto sarà aggiornato

*Ultimo aggiornamento: 2025-09-30*
*Modulo UI compatibile con Filament 4.0.20*
# Filament 4.x Upgrade - Modulo UI

**Data**: 2025-09-30
**Status**: ✅ COMPLETATO
**Versione Filament**: 4.0.20

## 🎯 Panoramica

Il modulo UI è stato aggiornato con successo a Filament 4.x. Le modifiche principali riguardano il `UserCalendarWidget`.

## 🔧 Modifiche Applicate

### UserCalendarWidget

**File**: `Modules/UI/app/Filament/Widgets/UserCalendarWidget.php`

**Problema**: Dipendenza da `saade/filament-fullcalendar` non compatibile con Filament 4.x

**Soluzione**: Disabilitazione temporanea del widget calendario

#### Modifiche Specifiche

```php
// PRIMA (Filament 3)
use Saade\FilamentFullCalendar\Widgets\FullCalendarWidget;
use Saade\FilamentFullCalendar\Widgets\Concerns\InteractsWithEvents;

class UserCalendarWidget extends FullCalendarWidget
{
    use InteractsWithEvents;

    protected static ?string $view = 'ui::filament.widgets.user-calendar';
    // ...
}

// DOPO (Filament 4)
// use Saade\FilamentFullCalendar\Widgets\FullCalendarWidget;
// use Saade\FilamentFullCalendar\Widgets\Concerns\InteractsWithEvents;

class UserCalendarWidget extends \Filament\Widgets\Widget
{
    protected string $view = 'ui::filament.widgets.user-calendar';

    // Temporaneamente commentato per compatibilità Filament 4.x
    // use InteractsWithEvents;
    // ...
}
```

#### Dettaglio Cambiamenti

1. **Import commentati**:
   - `use Saade\FilamentFullCalendar\Widgets\FullCalendarWidget;`
   - `use Saade\FilamentFullCalendar\Widgets\Concerns\InteractsWithEvents;`

2. **Classe base cambiata**:
   - Da: `extends FullCalendarWidget`
   - A: `extends \Filament\Widgets\Widget`

3. **Trait commentato**:
   - `use InteractsWithEvents;` → commentato

4. **Proprietà $view aggiornata**:
   - Da: `protected static ?string $view`
   - A: `protected string $view`

5. **Funzionalità mantenute**:
   - `fetchEvents(array $fetchInfo): array` - Per futura riattivazione
   - `getFormSchema(): array` - Per futura riattivazione
   - `onDateSelect()` - Per futura riattivazione
   - `getActionName()` - Logica custom mantenuta

## 📦 Dipendenze

### Pacchetto Non Compatibile

**Nome**: `saade/filament-fullcalendar`
**Status**: ❌ Non compatibile con Filament 4.x
**Repository**: https://github.com/saade/filament-fullcalendar

### Piano di Riattivazione

1. **Monitoraggio**: Verificare aggiornamenti del pacchetto
2. **Testing**: Testare compatibilità con Filament 4.x
3. **Riattivazione**: Decommentare codice e ripristinare funzionalità

```bash
# Verifica versione compatibile
composer show saade/filament-fullcalendar

# Se disponibile versione 4.x
composer require saade/filament-fullcalendar:"^4.0"
```

## 🔄 Codice per Riattivazione

Quando il pacchetto sarà compatibile:

```php
// 1. Decommentare imports
use Saade\FilamentFullCalendar\Widgets\FullCalendarWidget;
use Saade\FilamentFullCalendar\Widgets\Concerns\InteractsWithEvents;

// 2. Ripristinare extends
class UserCalendarWidget extends FullCalendarWidget
{
    // 3. Decommentare trait
    use InteractsWithEvents;

    // 4. Verificare proprietà $view (probabilmente static)
    protected static string $view = 'ui::filament.widgets.user-calendar';

    // ... resto del codice già presente
}
```

## 🎨 View Template

La view `ui::filament.widgets.user-calendar` deve essere aggiornata per mostrare:
- Messaggio temporaneo di disabilitazione
- Link alla documentazione
- Alternativa manuale (se applicabile)

## 🔗 Collegamenti

- [Filament 4.x Upgrade Guide](https://filamentphp.com/docs/4.x/upgrade-guide)
- [Filament Widgets](https://filamentphp.com/docs/4.x/panels/widgets)
- [saade/filament-fullcalendar](https://github.com/saade/filament-fullcalendar)

## 📋 Checklist

- [x] Commentati import da `saade/filament-fullcalendar`
- [x] Cambiato extends da `FullCalendarWidget` a `Widget`
- [x] Commentato trait `InteractsWithEvents`
- [x] Aggiornato proprietà `$view` (rimosso `static`)
- [x] Mantenute funzionalità per riattivazione futura
- [x] Documentazione creata
- [ ] View template aggiornato con messaggio temporaneo
- [ ] Monitoraggio aggiornamenti pacchetto

## 🚨 Note Importanti

1. **Breaking Change**: La proprietà `$view` in Filament 4 **non è più statica**
2. **Compatibilità**: Il widget attuale non renderà il calendario fino all'aggiornamento del pacchetto
3. **Funzionalità**: Metodi `fetchEvents()`, `getFormSchema()`, `onDateSelect()` sono pronti per la riattivazione
4. **Testing**: Testare approfonditamente il widget quando il pacchetto sarà aggiornato

*Ultimo aggiornamento: 2025-09-30*
*Modulo UI compatibile con Filament 4.0.20*


---

## Fonte: `docs/filament-blade-components-usage.md`

# Utilizzo dei Componenti Blade di Filament

## Indice
- [Panoramica](#panoramica)
- [Componenti Disponibili](#componenti-disponibili)
- [Utilizzo delle Icone](#utilizzo-delle-icone)
- [Migrazione da Componenti Personalizzati](#migrazione-da-componenti-personalizzati)
- [Best Practices](#best-practices)

## Panoramica

Questo documento descrive l'utilizzo corretto dei componenti Blade nativi di Filament , con particolare attenzione alla sostituzione dei componenti personalizzati con quelli forniti da Filament.

## Componenti Disponibili

Filament fornisce una serie di componenti Blade pronti all'uso che dovrebbero essere utilizzati al posto dei componenti personalizzati quando possibile:

### Componenti UI Principali

- `<x-filament::section>` - Sezioni con titolo, descrizione e contenuto
- `<x-filament::card>` - Card con bordi arrotondati e ombreggiatura
- `<x-filament::dropdown>` - Menu a discesa (vedi [Dropdown](#dropdown))
- `<x-filament::modal>` - Finestre modali
- `<x-filament::button>` - Pulsanti stilizzati

### Componenti per Form

- `<x-filament::input>` - Campi di input
- `<x-filament::select>` - Menu a discesa selezionabili
- `<x-filament::checkbox>` - Caselle di controllo
- `<x-filament::textarea>` - Aree di testo

### Componenti per Layout

- `<x-filament::grid>` - Layout a griglia responsive
- `<x-filament::section>` - Sezione con titolo e descrizione

### Layout NON disponibili in Filament

⚠️ **ATTENZIONE**: I seguenti layout **NON esistono** in Filament e non devono essere utilizzati:

- ❌ `<x-filament::layouts.app>` - Non esiste, utilizzare invece `<x-layouts.app>` di
- ❌ `<x-filament::layouts.app>` - Non esiste, utilizzare invece `<x-layouts.app>` di <nome progetto>
- ❌ `<x-filament::layouts.app>` - Non esiste, utilizzare invece `<x-layouts.app>` di
- ❌ `<x-filament::layouts.app>` - Non esiste, utilizzare invece `<x-layouts.app>` di <nome progetto>
- ❌ `<x-filament::layouts.app>` - Non esiste, utilizzare invece `<x-layouts.app>` di
- ❌ `<x-filament::layouts.app>` - Non esiste, utilizzare invece `<x-layouts.app>` di <nome progetto>
- ❌ `<x-filament::layouts.card>` - Non esiste, utilizzare invece una combinazione di `<x-filament::card>` e altri componenti
- ❌ `<x-filament::layouts.base>` - Non esiste

### Componenti per Feedback

- `<x-filament::loading-indicator>` - Indicatore di caricamento
- `<x-filament::badge>` - Badge colorati per stati
- `<x-filament::alert>` - Avvisi e notifiche

## Utilizzo delle Icone

### Componente Icon di Filament

Filament fornisce un componente nativo per le icone che dovrebbe essere utilizzato al posto di componenti personalizzati:

```blade
<!-- ERRATO: Componente personalizzato -->
<x-ui.icon name="user" class="h-5 w-5" />

<!-- CORRETTO: Componente Filament -->
<x-filament::icon
    name="heroicon-o-user"
    class="h-5 w-5"
/>
```

### Set di Icone Supportati

Filament supporta nativamente diversi set di icone:

1. **Heroicons** (predefinito)
   ```blade
   <x-filament::icon name="heroicon-o-user" />  <!-- Outline -->
   <x-filament::icon name="heroicon-s-user" />  <!-- Solid -->
   ```

2. **Icone personalizzate**
   ```blade
   <x-filament::icon name="custom-icon-name" />
   ```

### Dimensioni e Stili

```blade
<x-filament::icon
    name="heroicon-o-user"
    class="h-8 w-8 text-primary-600"
/>
```

## Migrazione da Componenti Personalizzati

### Da ui.icon a filament::icon

| Componente Personalizzato | Componente Filament |
|---------------------------|---------------------|
| `<x-ui.icon name="user" />` | `<x-filament::icon name="heroicon-o-user" />` |
| `<x-ui.icon name="menu" />` | `<x-filament::icon name="heroicon-o-bars-3" />` |
| `<x-ui.icon name="close" />` | `<x-filament::icon name="heroicon-o-x-mark" />` |
| `<x-ui.icon name="logout" />` | `<x-filament::icon name="heroicon-o-arrow-right-on-rectangle" />` |
| `<x-ui.icon name="settings" />` | `<x-filament::icon name="heroicon-o-cog-6-tooth" />` |
| `<x-ui.icon name="home" />` | `<x-filament::icon name="heroicon-o-home" />` |
| `<x-ui.icon name="chevron-down" />` | `<x-filament::icon name="heroicon-o-chevron-down" />` |
| `<x-ui.icon name="default-avatar" />` | `<x-filament::icon name="heroicon-o-user-circle" />` |

### Da ui.button a filament::button

```blade
<!-- ERRATO -->
<x-ui.button type="primary" rounded="md">
    Pulsante
</x-ui.button>

<!-- CORRETTO -->
<x-filament::button>
    Pulsante
</x-filament::button>
```

## Dropdown

### Struttura Corretta dei Dropdown

I dropdown di Filament hanno una struttura specifica che deve essere rispettata. Ecco l'implementazione corretta:

```blade
<x-filament::dropdown placement="bottom-end" width="xs">
    <x-slot name="trigger">
        <!-- Elemento che attiva il dropdown -->
        <button class="...">
            Contenuto del trigger
        </button>
    </x-slot>

    <x-filament::dropdown.list>
        <!-- Intestazione del dropdown -->
        <div class="px-4 py-2 text-xs text-gray-400">
            {{ __('Titolo Sezione') }}
        </div>

        <!-- Elementi del dropdown -->
        <x-filament::dropdown.list.item
            icon="heroicon-o-user"
            href="/{{ LaravelLocalization::getCurrentLocale() }}/percorso"
            tag="a"
        >
            {{ __('Etichetta') }}
        </x-filament::dropdown.list.item>

        <!-- Separatore (IMPORTANTE: usare un div, NON un componente) -->
        <div class="border-t border-gray-200 dark:border-gray-700 my-1"></div>

        <!-- Form per azioni come logout -->
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <x-filament::dropdown.list.item
                tag="button"
                type="submit"
                icon="heroicon-o-arrow-right-on-rectangle"
                color="danger"
            >
                {{ __('Log Out') }}
            </x-filament::dropdown.list.item>
        </form>
    </x-filament::dropdown.list>
</x-filament::dropdown>
```

### Errori Comuni da Evitare

1. **NON utilizzare** `<x-filament::dropdown.list.separator />` o `<x-filament::dropdown.list.divider />` - Questi componenti non esistono in Filament. Utilizzare invece un div con bordo:
   ```blade
   <div class="border-t border-gray-200 dark:border-gray-700 my-1"></div>
   ```

2. **NON utilizzare** `route()` per percorsi frontend - Utilizzare invece percorsi diretti con localizzazione:
   ```blade
   href="/{{ LaravelLocalization::getCurrentLocale() }}/percorso"
   ```

3. **NON nidificare** elementi dropdown in modo errato - Rispettare la struttura gerarchica dei componenti Filament.

## Gestione delle Rotte

### Regole Fondamentali

1. **MAI creare rotte aggiungendole in web.php**
   - Filament gestisce automaticamente le rotte dell'amministrazione
   - Folio gestisce automaticamente le rotte del frontend

2. **Per le pagine frontend**:
   - Creare file Blade in `Themes/One/resources/views/pages/`
   - Creare file Blade in `Themes/One/resources/views/pages/`
   - Creare file Blade in `Themes/One/resources/views/pages/`
   - Creare file Blade in `Themes/One/resources/views/pages/`
   - Creare file Blade in `Themes/One/resources/views/pages/`
   - Creare file Blade in `Themes/One/resources/views/pages/`
   - Utilizzare Folio per il routing automatico
   - Esempio: `/profile/index.blade.php` sarà accessibile come `/it/profile`

3. **Per i link localizzati**:
   - Utilizzare sempre `LaravelLocalization::getCurrentLocale()` per ottenere la lingua corrente
   - Costruire i percorsi con il prefisso della lingua: `/{{ LaravelLocalization::getCurrentLocale() }}/percorso`
   - NON utilizzare `app()->getLocale()` per la localizzazione

4. **Per i form e le azioni**:
   - Utilizzare le rotte predefinite di Laravel/Filament (es. `route('logout')`) solo quando necessario
   - Per le azioni frontend, utilizzare sempre percorsi Folio

## Best Practices

1. **Preferire sempre i componenti nativi di Filament** rispetto a componenti personalizzati
2. **Mantenere la coerenza visiva** utilizzando i componenti Filament in tutta l'applicazione
3. **Evitare di sovrascrivere gli stili** dei componenti Filament a meno che non sia assolutamente necessario
4. **Utilizzare le varianti fornite** dai componenti Filament invece di creare varianti personalizzate
5. **Seguire la documentazione ufficiale** di Filament per l'utilizzo corretto dei componenti

## Risorse Utili

- [Documentazione Ufficiale di Filament](https://filamentphp.com/docs)
- [Componenti Blade di Filament](https://filamentphp.com/docs/3.x/support/blade-components)
- [Icone in Filament](https://filamentphp.com/docs/3.x/support/icons)

## Conclusione

Utilizzando i componenti Blade nativi di Filament, possiamo garantire una maggiore coerenza visiva, una migliore manutenibilità del codice e un'esperienza utente più fluida . Inoltre, possiamo beneficiare degli aggiornamenti e dei miglioramenti futuri di Filament senza dover modificare i nostri componenti personalizzati.
# Utilizzo dei Componenti Blade di Filament

## Indice
- [Panoramica](#panoramica)
- [Componenti Disponibili](#componenti-disponibili)
- [Utilizzo delle Icone](#utilizzo-delle-icone)
- [Migrazione da Componenti Personalizzati](#migrazione-da-componenti-personalizzati)
- [Best Practices](#best-practices)

## Panoramica

Questo documento descrive l'utilizzo corretto dei componenti Blade nativi di Filament , con particolare attenzione alla sostituzione dei componenti personalizzati con quelli forniti da Filament.

## Componenti Disponibili

Filament fornisce una serie di componenti Blade pronti all'uso che dovrebbero essere utilizzati al posto dei componenti personalizzati quando possibile:

### Componenti UI Principali

- `<x-filament::section>` - Sezioni con titolo, descrizione e contenuto
- `<x-filament::card>` - Card con bordi arrotondati e ombreggiatura
- `<x-filament::dropdown>` - Menu a discesa (vedi [Dropdown](#dropdown))
- `<x-filament::modal>` - Finestre modali
- `<x-filament::button>` - Pulsanti stilizzati

### Componenti per Form

- `<x-filament::input>` - Campi di input
- `<x-filament::select>` - Menu a discesa selezionabili
- `<x-filament::checkbox>` - Caselle di controllo
- `<x-filament::textarea>` - Aree di testo

### Componenti per Layout

- `<x-filament::grid>` - Layout a griglia responsive
- `<x-filament::section>` - Sezione con titolo e descrizione

### Layout NON disponibili in Filament

⚠️ **ATTENZIONE**: I seguenti layout **NON esistono** in Filament e non devono essere utilizzati:

- ❌ `<x-filament::layouts.app>` - Non esiste, utilizzare invece `<x-layouts.app>` di <nome progetto>
- ❌ `<x-filament::layouts.card>` - Non esiste, utilizzare invece una combinazione di `<x-filament::card>` e altri componenti
- ❌ `<x-filament::layouts.base>` - Non esiste

### Componenti per Feedback

- `<x-filament::loading-indicator>` - Indicatore di caricamento
- `<x-filament::badge>` - Badge colorati per stati
- `<x-filament::alert>` - Avvisi e notifiche

## Utilizzo delle Icone

### Componente Icon di Filament

Filament fornisce un componente nativo per le icone che dovrebbe essere utilizzato al posto di componenti personalizzati:

```blade
<!-- ERRATO: Componente personalizzato -->
<x-ui.icon name="user" class="h-5 w-5" />

<!-- CORRETTO: Componente Filament -->
<x-filament::icon
    name="heroicon-o-user"
    class="h-5 w-5"
/>
```

### Set di Icone Supportati

Filament supporta nativamente diversi set di icone:

1. **Heroicons** (predefinito)
   ```blade
   <x-filament::icon name="heroicon-o-user" />  <!-- Outline -->
   <x-filament::icon name="heroicon-s-user" />  <!-- Solid -->
   ```

2. **Icone personalizzate**
   ```blade
   <x-filament::icon name="custom-icon-name" />
   ```

### Dimensioni e Stili

```blade
<x-filament::icon
    name="heroicon-o-user"
    class="h-8 w-8 text-primary-600"
/>
```

## Migrazione da Componenti Personalizzati

### Da ui.icon a filament::icon

| Componente Personalizzato | Componente Filament |
|---------------------------|---------------------|
| `<x-ui.icon name="user" />` | `<x-filament::icon name="heroicon-o-user" />` |
| `<x-ui.icon name="menu" />` | `<x-filament::icon name="heroicon-o-bars-3" />` |
| `<x-ui.icon name="close" />` | `<x-filament::icon name="heroicon-o-x-mark" />` |
| `<x-ui.icon name="logout" />` | `<x-filament::icon name="heroicon-o-arrow-right-on-rectangle" />` |
| `<x-ui.icon name="settings" />` | `<x-filament::icon name="heroicon-o-cog-6-tooth" />` |
| `<x-ui.icon name="home" />` | `<x-filament::icon name="heroicon-o-home" />` |
| `<x-ui.icon name="chevron-down" />` | `<x-filament::icon name="heroicon-o-chevron-down" />` |
| `<x-ui.icon name="default-avatar" />` | `<x-filament::icon name="heroicon-o-user-circle" />` |

### Da ui.button a filament::button

```blade
<!-- ERRATO -->
<x-ui.button type="primary" rounded="md">
    Pulsante
</x-ui.button>

<!-- CORRETTO -->
<x-filament::button>
    Pulsante
</x-filament::button>
```

## Dropdown

### Struttura Corretta dei Dropdown

I dropdown di Filament hanno una struttura specifica che deve essere rispettata. Ecco l'implementazione corretta:

```blade
<x-filament::dropdown placement="bottom-end" width="xs">
    <x-slot name="trigger">
        <!-- Elemento che attiva il dropdown -->
        <button class="...">
            Contenuto del trigger
        </button>
    </x-slot>

    <x-filament::dropdown.list>
        <!-- Intestazione del dropdown -->
        <div class="px-4 py-2 text-xs text-gray-400">
            {{ __('Titolo Sezione') }}
        </div>

        <!-- Elementi del dropdown -->
        <x-filament::dropdown.list.item
            icon="heroicon-o-user"
            href="/{{ LaravelLocalization::getCurrentLocale() }}/percorso"
            tag="a"
        >
            {{ __('Etichetta') }}
        </x-filament::dropdown.list.item>

        <!-- Separatore (IMPORTANTE: usare un div, NON un componente) -->
        <div class="border-t border-gray-200 dark:border-gray-700 my-1"></div>

        <!-- Form per azioni come logout -->
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <x-filament::dropdown.list.item
                tag="button"
                type="submit"
                icon="heroicon-o-arrow-right-on-rectangle"
                color="danger"
            >
                {{ __('Log Out') }}
            </x-filament::dropdown.list.item>
        </form>
    </x-filament::dropdown.list>
</x-filament::dropdown>
```

### Errori Comuni da Evitare

1. **NON utilizzare** `<x-filament::dropdown.list.separator />` o `<x-filament::dropdown.list.divider />` - Questi componenti non esistono in Filament. Utilizzare invece un div con bordo:
   ```blade
   <div class="border-t border-gray-200 dark:border-gray-700 my-1"></div>
   ```

2. **NON utilizzare** `route()` per percorsi frontend - Utilizzare invece percorsi diretti con localizzazione:
   ```blade
   href="/{{ LaravelLocalization::getCurrentLocale() }}/percorso"
   ```

3. **NON nidificare** elementi dropdown in modo errato - Rispettare la struttura gerarchica dei componenti Filament.

## Gestione delle Rotte

### Regole Fondamentali

1. **MAI creare rotte aggiungendole in web.php**
   - Filament gestisce automaticamente le rotte dell'amministrazione
   - Folio gestisce automaticamente le rotte del frontend

2. **Per le pagine frontend**:
   - Creare file Blade in `Themes/One/resources/views/pages/`
   - Utilizzare Folio per il routing automatico
   - Esempio: `/profile/index.blade.php` sarà accessibile come `/it/profile`

3. **Per i link localizzati**:
   - Utilizzare sempre `LaravelLocalization::getCurrentLocale()` per ottenere la lingua corrente
   - Costruire i percorsi con il prefisso della lingua: `/{{ LaravelLocalization::getCurrentLocale() }}/percorso`
   - NON utilizzare `app()->getLocale()` per la localizzazione

4. **Per i form e le azioni**:
   - Utilizzare le rotte predefinite di Laravel/Filament (es. `route('logout')`) solo quando necessario
   - Per le azioni frontend, utilizzare sempre percorsi Folio

## Best Practices

1. **Preferire sempre i componenti nativi di Filament** rispetto a componenti personalizzati
2. **Mantenere la coerenza visiva** utilizzando i componenti Filament in tutta l'applicazione
3. **Evitare di sovrascrivere gli stili** dei componenti Filament a meno che non sia assolutamente necessario
4. **Utilizzare le varianti fornite** dai componenti Filament invece di creare varianti personalizzate
5. **Seguire la documentazione ufficiale** di Filament per l'utilizzo corretto dei componenti

## Risorse Utili

- [Documentazione Ufficiale di Filament](https://filamentphp.com/docs)
- [Componenti Blade di Filament](https://filamentphp.com/docs/3.x/support/blade-components)
- [Icone in Filament](https://filamentphp.com/docs/3.x/support/icons)

## Conclusione

Utilizzando i componenti Blade nativi di Filament, possiamo garantire una maggiore coerenza visiva, una migliore manutenibilità del codice e un'esperienza utente più fluida . Inoltre, possiamo beneficiare degli aggiornamenti e dei miglioramenti futuri di Filament senza dover modificare i nostri componenti personalizzati.


---

## Fonte: `docs/filament-components/file-upload.md`

# Componente FileUpload

## Collegamenti Bidirezionali
- [Best Practices UI](domain-02.md)
- [Errori Comuni UI](domain-06.md)
- [Form Schema Rules](../form-schema-rules.md)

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
- `imagePreviewHeight(string $height)`: Imposta l'altezza dell'anteprima
- `loadingIndicatorPosition(string $position)`: Posizione dell'indicatore di caricamento
- `removeUploadedFileButtonPosition(string $position)`: Posizione del pulsante di rimozione
- `uploadButtonPosition(string $position)`: Posizione del pulsante di upload
- `uploadProgressIndicatorPosition(string $position)`: Posizione dell'indicatore di progresso
- `buttonLabel(string $label)`: Etichetta del pulsante di upload

### ❌ Metodi Non Supportati
- `icon()`: Non esiste per FileUpload
- `prefixIcon()`: Non esiste per FileUpload

## Esempio di Implementazione Corretta

```php
use Filament\Forms\Components\FileUpload;

FileUpload::make('certifications')
    ->placeholder(trans("$prefix.fields.certifications.placeholder"))
    ->helperText(trans("$prefix.fields.certifications.help"))
    ->buttonLabel(trans("$prefix.fields.certifications.button_label"))
    ->multiple()
    ->directory('doctors/certifications')
    ->acceptedFileTypes(['application/pdf'])
    ->maxSize(10240)
    ->columnSpanFull()
```

## Note Importanti

1. Il metodo `icon()` non è supportato per FileUpload
2. Per personalizzare l'aspetto visivo, usare i metodi di visualizzazione supportati
3. Per aggiungere icone, considerare l'uso di altri componenti o soluzioni CSS
4. Consultare sempre la documentazione ufficiale di Filament per i metodi supportati

## Collegamenti Correlati

- [Documentazione Filament Forms](https://filamentphp.com/docs/3.x/forms/fields/file-upload)
- [Best Practices Forms](../forms/best-practices.md)
- [Errori Comuni](domain-06.md)
## Collegamenti tra versioni di file-upload.md
* [file-upload.md](domain-03.md)


---

## Fonte: `docs/filament-components-errors.md`

# Errori Comuni nei Componenti Filament UI

## ⚠️ Errori di Metodi Non Supportati

### 1. FileUpload: Uso errato di icon()
❌ **NON FARE**:
```php
FileUpload::make('document')
    ->icon('heroicon-o-document') // ❌ Questo metodo non esiste per FileUpload
```

✅ **FARE**:
```php
FileUpload::make('document')
    ->buttonLabel('Upload Document') // ✅ Usare buttonLabel() per personalizzare il testo
    ->helperText('Upload your document here') // ✅ Usare helperText() per aggiungere descrizioni
```

### 2. FileUpload: Uso errato di prefixIcon
❌ **NON FARE**:
```php
FileUpload::make('document')
    ->prefixIcon('heroicon-o-document') // ❌ Questo metodo non esiste per FileUpload
```

✅ **FARE**:
```php
FileUpload::make('document')
    ->buttonLabel('Upload Document') // ✅ Usare buttonLabel() invece di prefixIcon()
```

### 3. FileUpload: Uso errato di removeButtonPosition
❌ **NON FARE**:
```php
FileUpload::make('document')
    ->removeButtonPosition('right') // ❌ Questo metodo non esiste
```

✅ **FARE**:
```php
FileUpload::make('document')
    ->removeUploadedFileButtonPosition('right') // ✅ Usare il nome corretto del metodo
```

### 4. TextInput: Uso errato di name/surname
❌ **NON FARE**:
```php
TextInput::make('name') // ❌ Non usare 'name' per il nome
TextInput::make('surname') // ❌ Non usare 'surname' per il cognome
```

✅ **FARE**:
```php
TextInput::make('first_name') // ✅ Usare 'first_name' per il nome
TextInput::make('last_name') // ✅ Usare 'last_name' per il cognome
```

### 5. Wizard: Implementazione errata degli Step
❌ **NON FARE**:
```php
Forms\Components\Wizard::make([
    Forms\Components\Wizard\Step::make('step_one') // ❌ Step definito inline
        ->schema([
            // ... schema ...
        ]),
]);
```

✅ **FARE**:
```php
Forms\Components\Wizard::make([
    self::getStepOne(), // ✅ Step definito in un metodo separato
]);

protected static function getStepOne(): Forms\Components\Wizard\Step
{
    return Forms\Components\Wizard\Step::make('step_one')
        ->schema([
            // ... schema ...
        ]);
}
```

### 6. Form Components: Uso errato di label()
❌ **NON FARE**:
```php
TextInput::make('first_name')
    ->label('Nome')  // ❌ Non usare il metodo label()
    ->placeholder('Inserisci il nome');

TextInput::make('first_name')
    ->label(trans('prefix.fields.first_name.label'))  // ❌ Non usare neanche trans()
    ->placeholder('Inserisci il nome');
```

✅ **FARE**:
```php
TextInput::make('first_name')  // ✅ Il LangServiceProvider gestirà automaticamente la label
    ->placeholder('Inserisci il nome');
```

## Regole per la Documentazione degli Errori UI

1. **Posizione della Documentazione**:
   - Gli errori UI devono essere documentati in `Modules/UI/docs/`
   - Creare sottocartelle specifiche per tipo di errore
   - Mantenere una struttura coerente

2. **Struttura del Documento**:
   - Titolo chiaro e descrittivo
   - Esempio dell'errore (❌)
   - Esempio della correzione (✅)
   - Spiegazione del perché
   - Collegamenti bidirezionali

3. **Collegamenti Bidirezionali**:
   - Collegare alla documentazione del componente
   - Collegare alla documentazione delle best practices
   - Collegare a esempi di implementazione corretta

## Best Practices per la Documentazione

1. **Organizzazione**:
   - Raggruppare errori per tipo di componente
   - Mantenere una struttura gerarchica
   - Usare markdown per la formattazione

2. **Contenuto**:
   - Includere sempre esempi di codice
   - Spiegare il perché dell'errore
   - Fornire soluzioni alternative

3. **Manutenzione**:
   - Aggiornare regolarmente la documentazione
   - Verificare i collegamenti
   - Aggiungere nuovi errori quando scoperti

## Collegamenti Bidirezionali

- [Documentazione Componenti Filament](../../../docs/filament/components.md)
- [Best Practices UI](../../best-practices.md)
- [Errori Comuni UI](../../common-errors.md)
- [Implementazione Corretta](../../examples/correct-implementation.md)
- [Convenzioni di Naming dei Campi](architecture-01.md)
- [Gestione degli Step nei Wizard](domain-03.md)
- [Gestione delle Traduzioni](integrations-01.md)
- [Componente FileUpload](domain-06.md)

## Processo di Documentazione

1. **Identificazione**:
   - Riconoscere l'errore come problema UI
   - Categorizzare l'errore
   - Determinare la posizione corretta della documentazione

2. **Documentazione**:
   - Creare/aggiornare il file nella cartella corretta
   - Includere esempi e spiegazioni
   - Aggiungere collegamenti bidirezionali

3. **Verifica**:
   - Controllare la struttura della documentazione
   - Verificare i collegamenti
   - Assicurarsi che sia facilmente trovabile

## Note Importanti

1. La documentazione degli errori UI deve essere sempre in `Modules/UI/docs/`
2. Mantenere collegamenti bidirezionali aggiornati
3. Seguire le convenzioni di naming del progetto
4. Aggiornare la documentazione quando vengono scoperti nuovi errori
# Errori Comuni nei Componenti Filament UI

## ⚠️ Errori di Metodi Non Supportati

### 1. FileUpload: Uso errato di icon()
❌ **NON FARE**:
```php
FileUpload::make('document')
    ->icon('heroicon-o-document') // ❌ Questo metodo non esiste per FileUpload
```

✅ **FARE**:
```php
FileUpload::make('document')
    ->buttonLabel('Upload Document') // ✅ Usare buttonLabel() per personalizzare il testo
    ->helperText('Upload your document here') // ✅ Usare helperText() per aggiungere descrizioni
```

### 2. FileUpload: Uso errato di prefixIcon
❌ **NON FARE**:
```php
FileUpload::make('document')
    ->prefixIcon('heroicon-o-document') // ❌ Questo metodo non esiste per FileUpload
```

✅ **FARE**:
```php
FileUpload::make('document')
    ->buttonLabel('Upload Document') // ✅ Usare buttonLabel() invece di prefixIcon()
```

### 3. FileUpload: Uso errato di removeButtonPosition
❌ **NON FARE**:
```php
FileUpload::make('document')
    ->removeButtonPosition('right') // ❌ Questo metodo non esiste
```

✅ **FARE**:
```php
FileUpload::make('document')
    ->removeUploadedFileButtonPosition('right') // ✅ Usare il nome corretto del metodo
```

### 4. TextInput: Uso errato di name/surname
❌ **NON FARE**:
```php
TextInput::make('name') // ❌ Non usare 'name' per il nome
TextInput::make('surname') // ❌ Non usare 'surname' per il cognome
```

✅ **FARE**:
```php
TextInput::make('first_name') // ✅ Usare 'first_name' per il nome
TextInput::make('last_name') // ✅ Usare 'last_name' per il cognome
```

### 5. Wizard: Implementazione errata degli Step
❌ **NON FARE**:
```php
Forms\Components\Wizard::make([
    Forms\Components\Wizard\Step::make('step_one') // ❌ Step definito inline
        ->schema([
            // ... schema ...
        ]),
]);
```

✅ **FARE**:
```php
Forms\Components\Wizard::make([
    self::getStepOne(), // ✅ Step definito in un metodo separato
]);

protected static function getStepOne(): Forms\Components\Wizard\Step
{
    return Forms\Components\Wizard\Step::make('step_one')
        ->schema([
            // ... schema ...
        ]);
}
```

### 6. Form Components: Uso errato di label()
❌ **NON FARE**:
```php
TextInput::make('first_name')
    ->label('Nome')  // ❌ Non usare il metodo label()
    ->placeholder('Inserisci il nome');

TextInput::make('first_name')
    ->label(trans('prefix.fields.first_name.label'))  // ❌ Non usare neanche trans()
    ->placeholder('Inserisci il nome');
```

✅ **FARE**:
```php
TextInput::make('first_name')  // ✅ Il LangServiceProvider gestirà automaticamente la label
    ->placeholder('Inserisci il nome');
```

## Regole per la Documentazione degli Errori UI

1. **Posizione della Documentazione**:
   - Gli errori UI devono essere documentati in `Modules/UI/project_docs/`
   - Gli errori UI devono essere documentati in `Modules/UI/project_docs/`
   - Gli errori UI devono essere documentati in `Modules/UI/project_docs/`
   - Creare sottocartelle specifiche per tipo di errore
   - Mantenere una struttura coerente

2. **Struttura del Documento**:
   - Titolo chiaro e descrittivo
   - Esempio dell'errore (❌)
   - Esempio della correzione (✅)
   - Spiegazione del perché
   - Collegamenti bidirezionali

3. **Collegamenti Bidirezionali**:
   - Collegare alla documentazione del componente
   - Collegare alla documentazione delle best practices
   - Collegare a esempi di implementazione corretta

## Best Practices per la Documentazione

1. **Organizzazione**:
   - Raggruppare errori per tipo di componente
   - Mantenere una struttura gerarchica
   - Usare markdown per la formattazione

2. **Contenuto**:
   - Includere sempre esempi di codice
   - Spiegare il perché dell'errore
   - Fornire soluzioni alternative

3. **Manutenzione**:
   - Aggiornare regolarmente la documentazione
   - Verificare i collegamenti
   - Aggiungere nuovi errori quando scoperti

## Collegamenti Bidirezionali

- [Documentazione Componenti Filament](../../../project_docs/filament/components.md)
- [Documentazione Componenti Filament](../../../project_docs/filament/components.md)
- [Documentazione Componenti Filament](../../../project_docs/filament/components.md)
- [Best Practices UI](../../best-practices.md)
- [Errori Comuni UI](../../common-errors.md)
- [Implementazione Corretta](../../examples/correct-implementation.md)
- [Convenzioni di Naming dei Campi](architecture-01.md)
- [Gestione degli Step nei Wizard](domain-03.md)
- [Gestione delle Traduzioni](integrations-01.md)
- [Componente FileUpload](domain-06.md)

## Processo di Documentazione

1. **Identificazione**:
   - Riconoscere l'errore come problema UI
   - Categorizzare l'errore
   - Determinare la posizione corretta della documentazione

2. **Documentazione**:
   - Creare/aggiornare il file nella cartella corretta
   - Includere esempi e spiegazioni
   - Aggiungere collegamenti bidirezionali

3. **Verifica**:
   - Controllare la struttura della documentazione
   - Verificare i collegamenti
   - Assicurarsi che sia facilmente trovabile

## Note Importanti

1. La documentazione degli errori UI deve essere sempre in `Modules/UI/project_docs/`
2. Mantenere collegamenti bidirezionali aggiornati
3. Seguire le convenzioni di naming del progetto
4. Aggiornare la documentazione quando vengono scoperti nuovi errori
1. La documentazione degli errori UI deve essere sempre in `Modules/UI/project_docs/`
2. Mantenere collegamenti bidirezionali aggiornati
3. Seguire le convenzioni di naming del progetto
4. Aggiornare la documentazione quando vengono scoperti nuovi errori


---

## Fonte: `docs/filament-components-location-studio.md`

# Componenti Filament per Location e Studio Selection

## Overview

Questi componenti Filament sono stati creati per supportare la selezione geografica e la gestione degli studi odontoiatrici nel widget `FindDoctorAndAppointmentWidget` del modulo <nome progetto>.

## Componenti Implementati

### 1. LocationSelector Component

**Percorso**: `app/Filament/Forms/Components/LocationSelector.php`

#### Descrizione
Componente Filament per la selezione gerarchica di Regione → Provincia → CAP con aggiornamenti live e integrazione con il modulo Geo.

#### Caratteristiche
- ✅ **Selezione Gerarchica**: Regione → Provincia → CAP
- ✅ **Live Updates**: I campi si aggiornano automaticamente
- ✅ **Integrazione Geo**: Utilizza i modelli del modulo Geo
- ✅ **Validazione Cascata**: I campi dipendenti si validano automaticamente
- ✅ **Personalizzazione**: Campi field names configurabili

#### Utilizzo Base

```php
use Modules\UI\Filament\Forms\Components\LocationSelector;

// Utilizzo semplice
LocationSelector::make()
    ->required()

// Utilizzo con field names personalizzati
LocationSelector::make()
    ->regionField('region_code')
    ->provinceField('province_code')
    ->capField('postal_code')
    ->required()
```

### 2. StudioSelector Component (Semplificato)

**Percorso**: `laravel/Modules/UI/resources/views/components/ui/studio-selector.blade.php`

#### Descrizione
Componente Blade per la selezione di studi odontoiatrici tramite pulsanti radio-style che popolano un TextInput.

#### Caratteristiche
- ✅ **Pulsanti Radio-Style**: Selezione singola con visual feedback
- ✅ **Informazioni Compatte**: Nome, indirizzo, contatti essenziali
- ✅ **Empty States**: Gestione caso nessuno studio trovato
- ✅ **Integrazione Livewire**: wire:click automatico
- ✅ **Layout Responsive**: Ottimizzato mobile/desktop

#### Utilizzo Base

```blade
<x-ui::ui.studio-selector
    :studios="$studios"
    :selected-studio="$selectedStudioId"
    target-field="selected_studio"
/>
```

## Integrazione nel FindDoctorAndAppointmentWidget

### Step 1: Search Step (Aggiornato)

```php
protected function getSearchStepSchema(): array
{
    return [
        LocationSelector::make()
            ->regionField('region')
            ->provinceField('province')
            ->capField('cap')
            ->required()
            ->searchable()
    ];
}
```

### Step 2: Studio Step (Semplificato)

```php
protected function getStudioStepSchema(): array
{
    return [
        // Titolo step
        View::make('<nome progetto>::filament.widgets.studio-step-header')
            ->viewData([
                'studiosCount' => $this->getStudiosCount(),
                'geographicArea' => $this->getGeographicAreaName(),
            ])
            ->visible(fn (): bool => $this->hasValidGeographicSelection()),

        // Pulsanti selezione studio
        View::make('<nome progetto>::filament.widgets.studio-selector')
            ->viewData([
                'studios' => $this->getStudiosForSelectedArea(),
                'selectedStudio' => $this->data['selected_studio'] ?? null,
            ])
            ->visible(fn (): bool => $this->hasValidGeographicSelection()),

        // TextInput per mostrare studio selezionato
        TextInput::make('selected_studio_name')
            ->label(__('<nome progetto>::widgets.find_doctor.fields.selected_studio.label'))
            ->placeholder(__('<nome progetto>::widgets.find_doctor.fields.selected_studio.placeholder'))
            ->readonly()
            ->visible(fn (): bool => !empty($this->data['selected_studio']))
            ->suffixIcon('heroicon-o-check-circle')
            ->suffixIconColor('success'),

        // Hidden field per memorizzare ID studio
        Hidden::make('selected_studio'),
    ];
}
```

### Azione Livewire Semplificata

```php
/**
 * Azione Livewire per selezione studio (popola TextInput)
 */
public function selectStudio(int $studioId): void
{
    $studio = Studio::find($studioId);

    if (!$studio || !$studio->active) {
        $this->addError('selected_studio', 'Studio non disponibile');
        return;
    }

    // Aggiorna i dati del form
    $this->data['selected_studio'] = $studioId;
    $this->data['selected_studio_name'] = $studio->name;

    // Notifica il cambio di stato
    $this->dispatch('studio-selected', studioId: $studioId, studioName: $studio->name);
}
```

## Flusso UX Semplificato

### 1. **Step Selezione Area**
- Utente seleziona Regione → Provincia → CAP
- Live updates automatici tra i campi
- Validazione cascata

### 2. **Step Selezione Studio**
- Visualizzazione pulsanti per ogni studio nell'area
- Click su pulsante = selezione studio
- Visual feedback immediato (radio indicator + colori)
- TextInput readonly mostra studio selezionato

### 3. **Vantaggi Approccio Semplificato**
- ✅ **UX Intuitiva**: Pattern radio button familiare
- ✅ **Performance**: Meno componenti complessi
- ✅ **Manutenibilità**: Logica più semplice
- ✅ **Accessibilità**: Supporto keyboard navigation
- ✅ **Mobile Friendly**: Touch target ottimizzati

## Performance e Ottimizzazioni

### Caching Strategy
```php
// Cache risultati studio per area
protected function getStudiosForSelectedArea(): Collection
{
    $cacheKey = "studios_area_{$this->data['region']}_{$this->data['province']}_{$this->data['cap']}";

    return cache()->remember($cacheKey, 300, function () {
        return Studio::query()
            ->active()
            ->with(['addresses'])
            ->whereHas('addresses', function ($query) {
                $query->where('region_code', $this->data['region'])
                      ->where('province_code', $this->data['province'])
                      ->where('postal_code', $this->data['cap']);
            })
            ->limit(10)
            ->get();
    });
}
```

## Testing

### Test Funzionale Semplificato
```php
class FindDoctorWidgetStep2Test extends TestCase
{
    /** @test */
    public function clicking_studio_button_populates_textinput()
    {
        $studio = Studio::factory()->create(['name' => 'Studio Test']);

        $widget = Livewire::test(FindDoctorAndAppointmentWidget::class)
            ->set('data.region', '12')
            ->set('data.province', 'RM')
            ->set('data.cap', '00042')
            ->call('selectStudio', $studio->id);

        $widget->assertSet('data.selected_studio', $studio->id)
               ->assertSet('data.selected_studio_name', 'Studio Test');
    }
}
```

## Migration da Approccio Complesso

### Prima (Complesso)
- StudioCard con molte informazioni
- Azioni multiple (Prenota, Dettagli, Contatti)
- Layout complesso responsive

### Dopo (Semplificato)
- Pulsanti radio-style semplici
- Informazioni essenziali (nome, indirizzo)
- Un'azione sola: selezione studio
- TextInput readonly per conferma

## Best Practices

### 1. **Semplicità Prima di Tutto**
- Componenti focalizzati su un singolo scopo
- UX patterns familiari (radio buttons)
- Meno stato da gestire

### 2. **Performance**
- Componenti Blade leggeri
- Cache appropriato per query
- Lazy loading quando possibile

### 3. **Accessibilità**
- Supporto keyboard navigation
- ARIA labels appropriati
- Contrasti colori sufficienti
- Touch targets ottimizzati

---

**Creato**: 26 Giugno 2025
**Versione**: 2.0 - Semplificato
**Stato**: Implementation Ready
**Approccio**: Pulsanti + TextInput (semplice e diretto)
# Componenti Filament per Location e Studio Selection

## Overview

Questi componenti Filament sono stati creati per supportare la selezione geografica e la gestione degli studi odontoiatrici nel widget `FindDoctorAndAppointmentWidget` del modulo <nome progetto>.
Questi componenti Filament sono stati creati per supportare la selezione geografica e la gestione degli studi odontoiatrici nel widget `FindDoctorAndAppointmentWidget` del modulo <nome progetto>.
Questi componenti Filament sono stati creati per supportare la selezione geografica e la gestione degli studi odontoiatrici nel widget `FindDoctorAndAppointmentWidget` del modulo <nome progetto>.

## Componenti Implementati

### 1. LocationSelector Component

**Percorso**: `app/Filament/Forms/Components/LocationSelector.php`

#### Descrizione
Componente Filament per la selezione gerarchica di Regione → Provincia → CAP con aggiornamenti live e integrazione con il modulo Geo.

#### Caratteristiche
- ✅ **Selezione Gerarchica**: Regione → Provincia → CAP
- ✅ **Live Updates**: I campi si aggiornano automaticamente
- ✅ **Integrazione Geo**: Utilizza i modelli del modulo Geo
- ✅ **Validazione Cascata**: I campi dipendenti si validano automaticamente
- ✅ **Personalizzazione**: Campi field names configurabili

#### Utilizzo Base

```php
use Modules\UI\Filament\Forms\Components\LocationSelector;

// Utilizzo semplice
LocationSelector::make()
    ->required()

// Utilizzo con field names personalizzati
LocationSelector::make()
    ->regionField('region_code')
    ->provinceField('province_code')
    ->capField('postal_code')
    ->required()
```

### 2. StudioSelector Component (Semplificato)

**Percorso**: `laravel/Modules/UI/resources/views/components/ui/studio-selector.blade.php`

#### Descrizione
Componente Blade per la selezione di studi odontoiatrici tramite pulsanti radio-style che popolano un TextInput.

#### Caratteristiche
- ✅ **Pulsanti Radio-Style**: Selezione singola con visual feedback
- ✅ **Informazioni Compatte**: Nome, indirizzo, contatti essenziali
- ✅ **Empty States**: Gestione caso nessuno studio trovato
- ✅ **Integrazione Livewire**: wire:click automatico
- ✅ **Layout Responsive**: Ottimizzato mobile/desktop

#### Utilizzo Base

```blade
<x-ui::ui.studio-selector
    :studios="$studios"
    :selected-studio="$selectedStudioId"
    target-field="selected_studio"
/>
```

## Integrazione nel FindDoctorAndAppointmentWidget

### Step 1: Search Step (Aggiornato)

```php
protected function getSearchStepSchema(): array
{
    return [
        LocationSelector::make()
            ->regionField('region')
            ->provinceField('province')
            ->capField('cap')
            ->required()
            ->searchable()
    ];
}
```

### Step 2: Studio Step (Semplificato)

```php
protected function getStudioStepSchema(): array
{
    return [
        // Titolo step
        View::make('<nome progetto>::filament.widgets.studio-step-header')
        View::make('<nome progetto>::filament.widgets.studio-step-header')
        View::make('<nome progetto>::filament.widgets.studio-step-header')
            ->viewData([
                'studiosCount' => $this->getStudiosCount(),
                'geographicArea' => $this->getGeographicAreaName(),
            ])
            ->visible(fn (): bool => $this->hasValidGeographicSelection()),

        // Pulsanti selezione studio
        View::make('<nome progetto>::filament.widgets.studio-selector')
        View::make('<nome progetto>::filament.widgets.studio-selector')
        View::make('<nome progetto>::filament.widgets.studio-selector')
            ->viewData([
                'studios' => $this->getStudiosForSelectedArea(),
                'selectedStudio' => $this->data['selected_studio'] ?? null,
            ])
            ->visible(fn (): bool => $this->hasValidGeographicSelection()),

        // TextInput per mostrare studio selezionato
        TextInput::make('selected_studio_name')
            ->label(__('<nome progetto>::widgets.find_doctor.fields.selected_studio.label'))
            ->placeholder(__('<nome progetto>::widgets.find_doctor.fields.selected_studio.placeholder'))
            ->label(__('<nome progetto>::widgets.find_doctor.fields.selected_studio.label'))
            ->placeholder(__('<nome progetto>::widgets.find_doctor.fields.selected_studio.placeholder'))
            ->label(__('<nome progetto>::widgets.find_doctor.fields.selected_studio.label'))
            ->placeholder(__('<nome progetto>::widgets.find_doctor.fields.selected_studio.placeholder'))
            ->readonly()
            ->visible(fn (): bool => !empty($this->data['selected_studio']))
            ->suffixIcon('heroicon-o-check-circle')
            ->suffixIconColor('success'),

        // Hidden field per memorizzare ID studio
        Hidden::make('selected_studio'),
    ];
}
```

### Azione Livewire Semplificata

```php
/**
 * Azione Livewire per selezione studio (popola TextInput)
 */
public function selectStudio(int $studioId): void
{
    $studio = Studio::find($studioId);

    if (!$studio || !$studio->active) {
        $this->addError('selected_studio', 'Studio non disponibile');
        return;
    }

    // Aggiorna i dati del form
    $this->data['selected_studio'] = $studioId;
    $this->data['selected_studio_name'] = $studio->name;

    // Notifica il cambio di stato
    $this->dispatch('studio-selected', studioId: $studioId, studioName: $studio->name);
}
```

## Flusso UX Semplificato

### 1. **Step Selezione Area**
- Utente seleziona Regione → Provincia → CAP
- Live updates automatici tra i campi
- Validazione cascata

### 2. **Step Selezione Studio**
- Visualizzazione pulsanti per ogni studio nell'area
- Click su pulsante = selezione studio
- Visual feedback immediato (radio indicator + colori)
- TextInput readonly mostra studio selezionato

### 3. **Vantaggi Approccio Semplificato**
- ✅ **UX Intuitiva**: Pattern radio button familiare
- ✅ **Performance**: Meno componenti complessi
- ✅ **Manutenibilità**: Logica più semplice
- ✅ **Accessibilità**: Supporto keyboard navigation
- ✅ **Mobile Friendly**: Touch target ottimizzati

## Performance e Ottimizzazioni

### Caching Strategy
```php
// Cache risultati studio per area
protected function getStudiosForSelectedArea(): Collection
{
    $cacheKey = "studios_area_{$this->data['region']}_{$this->data['province']}_{$this->data['cap']}";

    return cache()->remember($cacheKey, 300, function () {
        return Studio::query()
            ->active()
            ->with(['addresses'])
            ->whereHas('addresses', function ($query) {
                $query->where('region_code', $this->data['region'])
                      ->where('province_code', $this->data['province'])
                      ->where('postal_code', $this->data['cap']);
            })
            ->limit(10)
            ->get();
    });
}
```

## Testing

### Test Funzionale Semplificato
```php
class FindDoctorWidgetStep2Test extends TestCase
{
    /** @test */
    public function clicking_studio_button_populates_textinput()
    {
        $studio = Studio::factory()->create(['name' => 'Studio Test']);

        $widget = Livewire::test(FindDoctorAndAppointmentWidget::class)
            ->set('data.region', '12')
            ->set('data.province', 'RM')
            ->set('data.cap', '00042')
            ->call('selectStudio', $studio->id);

        $widget->assertSet('data.selected_studio', $studio->id)
               ->assertSet('data.selected_studio_name', 'Studio Test');
    }
}
```

## Migration da Approccio Complesso

### Prima (Complesso)
- StudioCard con molte informazioni
- Azioni multiple (Prenota, Dettagli, Contatti)
- Layout complesso responsive

### Dopo (Semplificato)
- Pulsanti radio-style semplici
- Informazioni essenziali (nome, indirizzo)
- Un'azione sola: selezione studio
- TextInput readonly per conferma

## Best Practices

### 1. **Semplicità Prima di Tutto**
- Componenti focalizzati su un singolo scopo
- UX patterns familiari (radio buttons)
- Meno stato da gestire

### 2. **Performance**
- Componenti Blade leggeri
- Cache appropriato per query
- Lazy loading quando possibile

### 3. **Accessibilità**
- Supporto keyboard navigation
- ARIA labels appropriati
- Contrasti colori sufficienti
- Touch targets ottimizzati

---

**Creato**: 26 Giugno 2025
**Versione**: 2.0 - Semplificato
**Stato**: Implementation Ready
**Approccio**: Pulsanti + TextInput (semplice e diretto)


---

## Fonte: `docs/filament-components-usage.md`

# Utilizzo dei Componenti Filament

## Collegamenti correlati
- [README modulo UI](/laravel/Modules/UI/docs/README.md)
- [Architettura Modulare](/docs/architettura-modulare.md)
- [Percorsi e Asset](/laravel/Modules/UI/docs/PATHS_AND_ASSETS.md)
- [Collegamenti Documentazione](/docs/collegamenti-documentazione.md)

## Panoramica

Questo documento descrive l'utilizzo corretto dei componenti Filament , con particolare attenzione alle icone, avatar e altri elementi UI comuni.

## Struttura dei Componenti Filament

Filament fornisce un ricco set di componenti Blade che possono essere utilizzati in tutta l'applicazione. Questi componenti sono accessibili tramite il prefisso `x-filament::`.

### Componenti Principali

| Componente | Descrizione | Esempio di Utilizzo |
|------------|-------------|---------------------|
| `x-filament::avatar` | Avatar utente | `<x-filament::avatar :src="$user->profile_photo_url" :alt="$user->name" size="md" />` |
| `x-filament::icon` | Icone Heroicon | `<x-filament::icon name="heroicon-o-user" class="h-6 w-6" />` |
| `x-filament::button` | Pulsanti | `<x-filament::button>Clicca qui</x-filament::button>` |
| `x-filament::dropdown` | Menu a discesa | `<x-filament::dropdown>...</x-filament::dropdown>` |
| `x-filament::card` | Card contenitore | `<x-filament::card>Contenuto</x-filament::card>` |

## Utilizzo delle Icone

Filament utilizza le icone [Heroicons](https://heroicons.com/) che sono accessibili tramite il componente `x-filament::icon`. Le icone sono disponibili in stile outline (`heroicon-o-*`) e solid (`heroicon-s-*`).

### Esempi di Utilizzo delle Icone

```blade
<x-filament::icon
    name="heroicon-o-user"
    class="h-6 w-6 text-gray-500"
/>

<x-filament::icon
    name="heroicon-o-home"
    class="h-5 w-5 text-primary-600"
/>

<x-filament::icon
    name="heroicon-s-check"
    class="h-4 w-4 text-success-500"
/>
```

### Icone Comuni

| Nome | Descrizione |
|------|-------------|
| `heroicon-o-user` | Utente (outline) |
| `heroicon-o-user-circle` | Utente circolare (outline) |
| `heroicon-o-home` | Casa (outline) |
| `heroicon-o-cog` | Impostazioni (outline) |
| `heroicon-o-logout` | Logout (outline) |
| `heroicon-o-x-mark` | X/Chiudi (outline) |
| `heroicon-o-bars-3` | Menu hamburger (outline) |
| `heroicon-o-bell` | Notifica (outline) |
| `heroicon-o-envelope` | Email (outline) |
| `heroicon-o-globe-alt` | Globo/Lingua (outline) |

## Utilizzo degli Avatar

Filament fornisce un componente `x-filament::avatar` che può essere utilizzato per visualizzare gli avatar degli utenti.

### Esempio di Utilizzo degli Avatar

```blade
<x-filament::avatar
    :src="$user->profile_photo_url"
    :alt="$user->name"
    size="md"
    class="bg-gray-200 dark:bg-gray-700"
/>
```

### Dimensioni degli Avatar

| Dimensione | Valore |
|------------|--------|
| Extra Small | `xs` |
| Small | `sm` |
| Medium | `md` |
| Large | `lg` |
| Extra Large | `xl` |

## Utilizzo dei Pulsanti

Filament fornisce un componente `x-filament::button` che può essere utilizzato per creare pulsanti con stili coerenti.

### Esempio di Utilizzo dei Pulsanti

```blade
<x-filament::button>
    Pulsante Primario
</x-filament::button>

<x-filament::button color="secondary">
    Pulsante Secondario
</x-filament::button>

<x-filament::button color="danger" size="sm">
    Pulsante Piccolo Pericoloso
</x-filament::button>
```

### Colori dei Pulsanti

| Colore | Descrizione |
|--------|-------------|
| `primary` | Colore primario (default) |
| `secondary` | Colore secondario |
| `success` | Verde/Successo |
| `warning` | Giallo/Avviso |
| `danger` | Rosso/Pericolo |
| `gray` | Grigio/Neutro |

## Utilizzo dei Dropdown

Filament fornisce un componente `x-filament::dropdown` che può essere utilizzato per creare menu a discesa.

### Esempio di Utilizzo dei Dropdown

```blade
<x-filament::dropdown>
    <x-slot name="trigger">
        <x-filament::button>
            Apri Menu
        </x-filament::button>
    </x-slot>

    <x-filament::dropdown.item wire:click="action">
        Azione 1
    </x-filament::dropdown.item>

    <x-filament::dropdown.item href="#">
        Azione 2
    </x-filament::dropdown.item>
</x-filament::dropdown>
```

## Best Practices

1. **SEMPRE utilizzare i componenti Filament** quando disponibili invece di creare componenti personalizzati
2. **SEMPRE utilizzare il prefisso corretto** `x-filament::` per accedere ai componenti Filament
3. **MAI modificare direttamente i componenti Filament**, ma estenderli se necessario
4. **SEMPRE consultare la documentazione ufficiale** di Filament per le ultime funzionalità e best practices
5. **SEMPRE utilizzare le classi Tailwind** fornite da Filament per mantenere la coerenza visiva
6. **SEMPRE verificare il percorso corretto** dei componenti e degli asset

## Errori Comuni

1. **Utilizzo del prefisso errato**: Utilizzare `x-ui-icon` invece di `x-filament::icon`
2. **Percorso errato del provider**: Utilizzare `Modules/UI/Providers/UIServiceProvider.php` invece di `Modules/UI/app/Providers/UIServiceProvider.php`
2. **Percorso errato del provider**: Utilizzare `Modules/UI/Providers/UIServiceProvider.php` invece di `Modules/UI/app/Providers/UIServiceProvider.php`
2. **Percorso errato del provider**: Utilizzare `Modules/UI/Providers/UIServiceProvider.php` invece di `Modules/UI/app/Providers/UIServiceProvider.php`
3. **Creazione di componenti duplicati**: Creare componenti personalizzati che duplicano funzionalità già fornite da Filament
4. **Mancata verifica dei componenti esistenti**: Non controllare se un componente è già disponibile in Filament prima di crearne uno personalizzato

## Riferimenti

- [Documentazione Filament](https://filamentphp.com/docs/3.x/support/blade-components/overview)
- [Heroicons](https://heroicons.com/)
- [Tailwind CSS](https://tailwindcss.com/)
- [Laravel Blade](https://laravel.com/docs/10.x/blade)
# Utilizzo dei Componenti Filament

## Collegamenti correlati
- [README modulo UI](/laravel/Modules/UI/docs/README.md)
- [Architettura Modulare](/docs/architettura-modulare.md)
- [Percorsi e Asset](/laravel/Modules/UI/docs/PATHS_AND_ASSETS.md)
- [Collegamenti Documentazione](/docs/collegamenti-documentazione.md)

## Panoramica

Questo documento descrive l'utilizzo corretto dei componenti Filament , con particolare attenzione alle icone, avatar e altri elementi UI comuni.

## Struttura dei Componenti Filament

Filament fornisce un ricco set di componenti Blade che possono essere utilizzati in tutta l'applicazione. Questi componenti sono accessibili tramite il prefisso `x-filament::`.

### Componenti Principali

| Componente | Descrizione | Esempio di Utilizzo |
|------------|-------------|---------------------|
| `x-filament::avatar` | Avatar utente | `<x-filament::avatar :src="$user->profile_photo_url" :alt="$user->name" size="md" />` |
| `x-filament::icon` | Icone Heroicon | `<x-filament::icon name="heroicon-o-user" class="h-6 w-6" />` |
| `x-filament::button` | Pulsanti | `<x-filament::button>Clicca qui</x-filament::button>` |
| `x-filament::dropdown` | Menu a discesa | `<x-filament::dropdown>...</x-filament::dropdown>` |
| `x-filament::card` | Card contenitore | `<x-filament::card>Contenuto</x-filament::card>` |

## Utilizzo delle Icone

Filament utilizza le icone [Heroicons](https://heroicons.com/) che sono accessibili tramite il componente `x-filament::icon`. Le icone sono disponibili in stile outline (`heroicon-o-*`) e solid (`heroicon-s-*`).

### Esempi di Utilizzo delle Icone

```blade
<x-filament::icon
    name="heroicon-o-user"
    class="h-6 w-6 text-gray-500"
/>

<x-filament::icon
    name="heroicon-o-home"
    class="h-5 w-5 text-primary-600"
/>

<x-filament::icon
    name="heroicon-s-check"
    class="h-4 w-4 text-success-500"
/>
```

### Icone Comuni

| Nome | Descrizione |
|------|-------------|
| `heroicon-o-user` | Utente (outline) |
| `heroicon-o-user-circle` | Utente circolare (outline) |
| `heroicon-o-home` | Casa (outline) |
| `heroicon-o-cog` | Impostazioni (outline) |
| `heroicon-o-logout` | Logout (outline) |
| `heroicon-o-x-mark` | X/Chiudi (outline) |
| `heroicon-o-bars-3` | Menu hamburger (outline) |
| `heroicon-o-bell` | Notifica (outline) |
| `heroicon-o-envelope` | Email (outline) |
| `heroicon-o-globe-alt` | Globo/Lingua (outline) |

## Utilizzo degli Avatar

Filament fornisce un componente `x-filament::avatar` che può essere utilizzato per visualizzare gli avatar degli utenti.

### Esempio di Utilizzo degli Avatar

```blade
<x-filament::avatar
    :src="$user->profile_photo_url"
    :alt="$user->name"
    size="md"
    class="bg-gray-200 dark:bg-gray-700"
/>
```

### Dimensioni degli Avatar

| Dimensione | Valore |
|------------|--------|
| Extra Small | `xs` |
| Small | `sm` |
| Medium | `md` |
| Large | `lg` |
| Extra Large | `xl` |

## Utilizzo dei Pulsanti

Filament fornisce un componente `x-filament::button` che può essere utilizzato per creare pulsanti con stili coerenti.

### Esempio di Utilizzo dei Pulsanti

```blade
<x-filament::button>
    Pulsante Primario
</x-filament::button>

<x-filament::button color="secondary">
    Pulsante Secondario
</x-filament::button>

<x-filament::button color="danger" size="sm">
    Pulsante Piccolo Pericoloso
</x-filament::button>
```

### Colori dei Pulsanti

| Colore | Descrizione |
|--------|-------------|
| `primary` | Colore primario (default) |
| `secondary` | Colore secondario |
| `success` | Verde/Successo |
| `warning` | Giallo/Avviso |
| `danger` | Rosso/Pericolo |
| `gray` | Grigio/Neutro |

## Utilizzo dei Dropdown

Filament fornisce un componente `x-filament::dropdown` che può essere utilizzato per creare menu a discesa.

### Esempio di Utilizzo dei Dropdown

```blade
<x-filament::dropdown>
    <x-slot name="trigger">
        <x-filament::button>
            Apri Menu
        </x-filament::button>
    </x-slot>

    <x-filament::dropdown.item wire:click="action">
        Azione 1
    </x-filament::dropdown.item>

    <x-filament::dropdown.item href="#">
        Azione 2
    </x-filament::dropdown.item>
</x-filament::dropdown>
```

## Best Practices

1. **SEMPRE utilizzare i componenti Filament** quando disponibili invece di creare componenti personalizzati
2. **SEMPRE utilizzare il prefisso corretto** `x-filament::` per accedere ai componenti Filament
3. **MAI modificare direttamente i componenti Filament**, ma estenderli se necessario
4. **SEMPRE consultare la documentazione ufficiale** di Filament per le ultime funzionalità e best practices
5. **SEMPRE utilizzare le classi Tailwind** fornite da Filament per mantenere la coerenza visiva
6. **SEMPRE verificare il percorso corretto** dei componenti e degli asset

## Errori Comuni

1. **Utilizzo del prefisso errato**: Utilizzare `x-ui-icon` invece di `x-filament::icon`
2. **Percorso errato del provider**: Utilizzare `Modules/UI/Providers/UIServiceProvider.php` invece di `Modules/UI/app/Providers/UIServiceProvider.php`
3. **Creazione di componenti duplicati**: Creare componenti personalizzati che duplicano funzionalità già fornite da Filament
4. **Mancata verifica dei componenti esistenti**: Non controllare se un componente è già disponibile in Filament prima di crearne uno personalizzato

## Riferimenti

- [Documentazione Filament](https://filamentphp.com/docs/3.x/support/blade-components/overview)
- [Heroicons](https://heroicons.com/)
- [Tailwind CSS](https://tailwindcss.com/)
- [Laravel Blade](https://laravel.com/docs/10.x/blade)


---

## Fonte: `docs/filament-components.md`

# Componenti Filament UI

## Collegamenti Bidirezionali

### Errori Comuni
- [Errori nei Componenti Filament](domain-06.md)
- [Best Practices UI](../../best-practices.md)
- [Implementazione Corretta](../../examples/correct-implementation.md)

### Componenti Specifici
- [FileUpload](domain-03.md)
- [TextInput](./components/text-input.md)
- [Select](./components/select.md)

## Struttura della Documentazione

1. **Componenti Base**:
   - TextInput
   - Textarea
   - Select
   - Checkbox
   - Radio

2. **Componenti Avanzati**:
   - FileUpload
   - RichEditor
   - DatePicker
   - TimePicker

3. **Componenti di Layout**:
   - Section
   - Grid
   - Tabs
   - Wizard

## Best Practices

1. **Organizzazione**:
   - Documentare ogni componente in un file separato
   - Mantenere collegamenti bidirezionali aggiornati
   - Seguire le convenzioni di naming

2. **Contenuto**:
   - Includere esempi di codice
   - Documentare errori comuni
   - Fornire soluzioni alternative

3. **Manutenzione**:
   - Aggiornare regolarmente la documentazione
   - Verificare i collegamenti
   - Aggiungere nuovi componenti quando necessario

## Note Importanti

1. La documentazione dei componenti UI deve essere in `Modules/UI/docs/`
2. Mantenere collegamenti bidirezionali aggiornati
3. Seguire le convenzioni di naming del progetto
4. Aggiornare la documentazione quando vengono aggiunti nuovi componenti
## Collegamenti tra versioni di filament-components.md
* [filament-components.md](../../User/docs/best-practices/filament-components.md)
* [filament-components.md](../../Cms/docs/best-practices/filament-components.md)
* [filament-components.md](../../Cms/docs/filament-components.md)
* [filament-components.md](../../../docs/rules/filament-components.md)
# Componenti Filament UI

## Collegamenti Bidirezionali

### Errori Comuni
- [Errori nei Componenti Filament](domain-06.md)
- [Best Practices UI](../../best-practices.md)
- [Implementazione Corretta](../../examples/correct-implementation.md)

### Componenti Specifici
- [FileUpload](domain-03.md)
- [TextInput](./components/text-input.md)
- [Select](./components/select.md)

## Struttura della Documentazione

1. **Componenti Base**:
   - TextInput
   - Textarea
   - Select
   - Checkbox
   - Radio

2. **Componenti Avanzati**:
   - FileUpload
   - RichEditor
   - DatePicker
   - TimePicker

3. **Componenti di Layout**:
   - Section
   - Grid
   - Tabs
   - Wizard

## Best Practices

1. **Organizzazione**:
   - Documentare ogni componente in un file separato
   - Mantenere collegamenti bidirezionali aggiornati
   - Seguire le convenzioni di naming

2. **Contenuto**:
   - Includere esempi di codice
   - Documentare errori comuni
   - Fornire soluzioni alternative

3. **Manutenzione**:
   - Aggiornare regolarmente la documentazione
   - Verificare i collegamenti
   - Aggiungere nuovi componenti quando necessario

## Note Importanti

1. La documentazione dei componenti UI deve essere in `Modules/UI/project_docs/`
1. La documentazione dei componenti UI deve essere in `Modules/UI/project_docs/`
1. La documentazione dei componenti UI deve essere in `Modules/UI/project_docs/`
2. Mantenere collegamenti bidirezionali aggiornati
3. Seguire le convenzioni di naming del progetto
4. Aggiornare la documentazione quando vengono aggiunti nuovi componenti
## Collegamenti tra versioni di filament-components.md
* [filament-components.md](../../User/project_docs/best-practices/filament-components.md)
* [filament-components.md](../../Cms/project_docs/best-practices/filament-components.md)
* [filament-components.md](../../Cms/project_docs/filament-components.md)
* [filament-components.md](../../../project_docs/rules/filament-components.md)


---

## Fonte: `docs/filament-custom-columns-relationship-resolution.md`

# Filament Custom Columns - Relationship Resolution Ultimate Guide

## Executive Summary

**Problem**: `TextColumn::make('valutatore.nome_diri')` works in standard Filament tables but fails in custom columns like `GroupColumn`.

**Root Cause**: Custom columns don't inherit Filament's relationship resolution mechanism.

**Solution**: Use closures, model accessors, or implement proper relationship resolution.

---

## Understanding the Problem

### How Standard Filament TextColumn Works

When you use `TextColumn::make('valutatore.nome_diri')` in a standard Filament table:

```php
// In a standard ListRecords class
public function getTableColumns(): array
{
    return [
        TextColumn::make('valutatore.nome_diri'), // ✅ WORKS
    ];
}
```

**Behind the scenes:**

1. **Filament calls**: `$column->getState()`
2. **TextColumn uses**: `HasCellState` trait
3. **HasCellState calls**: `getStateFromRecord()`
4. **Key line**: `return data_get($record, $name);`
5. **Laravel's data_get()**: Navigates `valutatore.nome_diri` → `$record->valutatore->nome_diri`

### How Custom Columns Break This Flow

In `GroupColumn` and derived custom columns:

```php
// In GroupColumn blade template
@foreach ($fields as $field)
    @php
        $name = $field->getName();           // "valutatore.nome_diri"
        $value = $field->getState();         // ❌ Context is wrong
        if ($value === null) {
            $value = data_get($record, $name); // ❌ Sometimes too late
        }
    @endphp
@endforeach
```

**The Problems:**

1. **Lost Context**: Child columns aren't properly mounted to the table
2. **Missing Record**: `$field->getRecord()` returns null/wrong record  
3. **Incomplete Resolution**: `$field->getState()` doesn't work for relationships
4. **Fallback Issues**: `data_get()` fallback might not fire

---

## Technical Deep Dive

### Filament's Relationship Resolution Chain

```php
// TextColumn::getState() calls:
// 1. HasCellState::getState()
// 2. HasCellState::getStateFromRecord()
// 3. HasCellState::getStateRelationship()  // For dot notation
// 4. HasCellState::getRelationshipResults()
// 5. data_get($record, $name)             // Final resolution
```

### What Breaks in GroupColumn

```php
// GroupColumn context problems:
class GroupColumn extends Column
{
    // ❌ Missing: HasCellState trait
    // ❌ Missing: getState() implementation  
    // ❌ Missing: relationship resolution logic
    
    public function getState(): mixed
    {
        // ❌ This doesn't exist or is incomplete
    }
}
```

### The data_get() Function

```php
// Laravel's data_get() - what makes dot notation work
$data = [
    'user' => [
        'profile' => [
            'name' => 'John Doe'
        ]
    ]
];

// ✅ Works: returns 'John Doe'
$name = data_get($data, 'user.profile.name');

// ❌ Problem: $record->{'user.profile.name'} doesn't exist
$name = $record->{'user.profile.name'}; // null
```

---

## Solutions Guide

### Solution 1: Closures (Recommended)

**Best for**: Most use cases, maximum flexibility

```php
class ValutatoreColumn extends GroupColumn
{
    protected static function getSchema(): array
    {
        return [
            TextColumn::make('nome_valutatore')
                ->label('Valutatore')
                ->state(function (Model $record): ?string {
                    // Direct relationship navigation
                    return $record->valutatore?->nome_diri;
                }),
                
            TextColumn::make('email_valutatore')  
                ->label('Email')
                ->state(function (Model $record): ?string {
                    // Safe navigation with null coalescing
                    return $record->valutatore?->email ?? 'N/A';
                }),
                
            TextColumn::make('matricola_valutatore')
                ->label('Matricola')
                ->state(function (Model $record): ?string {
                    // With type safety
                    $matr = $record->valutatore?->matr;
                    return $matr ? (string) $matr : null;
                }),
        ];
    }
}
```

**Pros:**
- ✅ Works with any relationship depth
- ✅ Full control over data formatting
- ✅ Type safety possible
- ✅ Conditional logic supported
- ✅ No model modifications needed

**Cons:**
- ❌ More verbose
- ❌ Duplicated logic if used multiple places

### Solution 2: Model Accessors

**Best for**: Frequently accessed relationship data

```php
// In your Model (e.g., Schede.php)
class Schede extends BaseModel
{
    protected function valutatoreNomeDiri(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->valutatore?->nome_diri,
        );
    }
    
    protected function valutatoreEmail(): Attribute  
    {
        return Attribute::make(
            get: fn () => $this->valutatore?->email,
        );
    }
    
    protected function valutatoreMatr(): Attribute
    {
        return Attribute::make(
            get: fn () => (string) $this->valutatore?->matr,
        );
    }
}

// In Custom Column
class ValutatoreColumn extends GroupColumn  
{
    protected static function getSchema(): array
    {
        return [
            TextColumn::make('valutatore_nome_diri')->label('Valutatore'),
            TextColumn::make('valutatore_email')->label('Email'), 
            TextColumn::make('valutatore_matr')->label('Matricola'),
        ];
    }
}
```

**Pros:**
- ✅ Clean column definitions
- ✅ Reusable across application
- ✅ Single source of truth
- ✅ Can include business logic

**Cons:**
- ❌ Mixes presentation logic in model
- ❌ Requires model modification
- ❌ Can lead to many accessors

### Solution 3: Enhanced GroupColumn

**Best for**: System-wide fix

```php
// Enhanced GroupColumn with proper relationship resolution
class GroupColumn extends Column
{
    use HasCellState; // Add this trait
    
    protected array $schema = [];
    protected string $view = 'ui::filament.tables.columns.group';
    
    // Override getState to use proper resolution
    public function getState(): mixed
    {
        $record = $this->getRecord();
        if (!$record) {
            return null;
        }
        
        // Use Filament's standard resolution
        return data_get($record, $this->getName());
    }
    
    public function getRecord(): Model
    {
        // Ensure we have the correct record
        return parent::getRecord();
    }
}
```

**Updated Blade Template:**
```php
{{-- In group.blade.php --}}
@foreach ($fields as $field)
    @php
        $name = $field->getName();
        
        // Use proper Filament resolution
        $value = $field->getState();
        
        // Format the value
        if (is_object($value) && method_exists($value, '__toString')) {
            $value = (string) $value;
        }
        
        if (is_array($value)) {
            $value = implode(', ', $value);
        }
    @endphp
    
    @if (!empty($value) || $value === 0 || $value === '0')
        {{ $field->getLabel() }}: {{ $value }}<br/>
    @endif
@endforeach
```

**Pros:**
- ✅ Fixes problem at source
- ✅ Maintains Filament compatibility
- ✅ Works with all child columns
- ✅ Most elegant solution

**Cons:**
- ❌ Requires modifying core component
- ❌ Potential breaking changes
- ❌ More complex implementation

---

## Implementation Strategy

### Phase 1: Immediate Fix (Closures)

```php
// Quick win - apply to existing custom columns
class WorkerColumn extends GroupColumn
{
    protected static function getSchema(): array
    {
        return [
            TextColumn::make('matr')->searchable(),
            TextColumn::make('cognome')->searchable(),
            TextColumn::make('nome')->searchable(),
            
            // Fix relationship fields with closures
            TextColumn::make('email')
                ->label('Email')
                ->state(fn (Model $record) => $record->user?->email),
        ];
    }
}
```

### Phase 2: Standardize Accessors

```php
// Create consistent accessors for common relationships
// In User.php
protected function emailAttribute(): Attribute
{
    return Attribute::make(
        get: fn () => $this->email,
    );
}

// In Valutatore.php  
protected function nomeDiriAttribute(): Attribute
{
    return Attribute::make(
        get: fn () => $this->nome_diri,
    );
}
```

### Phase 3: Enhance GroupColumn

```php
// Long-term fix - upgrade GroupColumn itself
class GroupColumn extends Column
{
    use HasCellState;
    
    // Full implementation as shown in Solution 3
}
```

---

## Performance Considerations

### Eager Loading is Critical

```php
// ❌ N+1 Queries - Performance Killer
public function getTableColumns(): array
{
    return [ValutatoreColumn::make('valutatore_info')];
}

// ✅ Optimized - Single Query
public function getTableColumns(): array
{
    return [ValutatoreColumn::make('valutatore_info')];
}

public static function getEloquentQuery(): Builder
{
    return parent::getEloquentQuery()
        ->with(['valutatore', 'user', 'repart']);
}
```

### Memory Usage

```php
// Closures - Low memory overhead
->state(fn (Model $record) => $record->valutatore?->nome_diri)

// Accessors - Slightly more memory
->make('valutatore_nome_diri') // Model stores attribute

// Enhanced GroupColumn - Most memory
// Requires additional processing for all relationships
```

### Query Optimization

```php
// Select only needed fields
public static function getEloquentQuery(): Builder
{
    return parent::getEloquentQuery()
        ->with(['valutatore:id,nome_diri,email']) // Select specific columns
        ->select(['id', 'valutatore_id', 'other_fields']);
}
```

---

## Testing Strategy

### Unit Tests for Custom Columns

```php
// Tests/Feature/ValutatoreColumnTest.php
class ValutatoreColumnTest extends TestCase
{
    public function test_valutatore_column_resolves_relationships()
    {
        $valutatore = Valutatore::factory()->create([
            'nome_diri' => 'Mario Rossi',
            'email' => 'mario@test.com',
        ]);
        
        $scheda = Schede::factory()->create(['valutatore_id' => $valutatore->id]);
        
        $column = ValutatoreColumn::make('valutatore_info');
        $fields = $column->getFields();
        
        // Test relationship resolution
        $nomeField = $fields[0];
        $emailField = $fields[1];
        
        $this->assertEquals('Mario Rossi', $nomeField->getState($scheda));
        $this->assertEquals('mario@test.com', $emailField->getState($scheda));
    }
    
    public function test_handles_null_relationships()
    {
        $scheda = Schede::factory()->create(['valutatore_id' => null]);
        
        $column = ValutatoreColumn::make('valutatore_info');
        $fields = $column->getFields();
        
        foreach ($fields as $field) {
            $this->assertNull($field->getState($scheda));
        }
    }
}
```

### Integration Tests

```php
// Test in actual table context
public function test_custom_column_in_table()
{
    $this->actingAs($this->createUser());
    
    $record = Schede::factory()
        ->withValutatore(['nome_diri' => 'Test Valutatore'])
        ->create();
    
    $response = $this->get(ValutatoreResource::getUrl('index'));
    
    $response->assertSuccessful();
    $response->assertSee('Test Valutatore');
}
```

---

## Migration Guide

### Converting Existing Columns

**Step 1: Identify Problematic Columns**
```php
// Find columns using dot notation in custom columns
grep -r "TextColumn::make('.*\..*')" app/Filament/Tables/Columns/
```

**Step 2: Apply Closures**
```php
// Before
TextColumn::make('valutatore.nome_diri'),

// After  
TextColumn::make('nome_valutatore')
    ->state(fn (Model $record) => $record->valutatore?->nome_diri),
```

**Step 3: Add Eager Loading**
```php
// Add to Resource::getEloquentQuery()
->with(['valutatore'])
```

**Step 4: Test Thoroughly**
```php
// Run your test suite
./vendor/bin/pest --filter="*Column*"
```

---

## Best Practices Checklist

### ✅ Do This

- [ ] Always eager load relationships used in custom columns
- [ ] Use null-safe operators (`?->`) for optional relationships
- [ ] Provide fallback values for null relationships
- [ ] Test with both existing and null relationships
- [ ] Consider performance impact of relationship chains
- [ ] Use type hints in closure parameters
- [ ] Document relationship requirements in column docblocks

### ❌ Don't Do This  

- [ ] Don't use dot notation directly in custom columns
- [ ] Don't forget eager loading (causes N+1 queries)
- [ ] Don't assume relationships always exist
- [ ] Don't mix presentation logic in models unless necessary
- [ ] Don't create accessors for one-off use cases
- [ ] Don't ignore PHPStan errors in custom columns
- [ ] Don't skip testing edge cases (null, empty collections)

---

## Quick Reference

### Closure Patterns

```php
// Simple relationship
->state(fn (Model $record) => $record->relation?->field)

// With fallback
->state(fn (Model $record) => $record->relation?->field ?? 'Default')

// Type casting
->state(fn (Model $record) => (string) $record->relation?->field)

// Multiple relationships  
->state(fn (Model $record) => $record->relation1?->relation2?->field)

// Complex formatting
->state(function (Model $record) {
    $value = $record->relation?->field;
    return $value ? strtoupper($value) : null;
})
```

### Common Relationship Types

```php
// BelongsTo
$record->user?->name
$record->valutatore?->nome_diri

// HasMany  
$record->schede->pluck('nome')->implode(', ')

// BelongsToMany
$record->roles->pluck('name')->implode(', ')

// HasOne
$record->profile?->bio
```

---

## Troubleshooting Guide

### Symptom: Empty Values

**Cause**: Missing eager loading or wrong relationship path

**Fix**: 
```php
// Add eager loading
->with(['valutatore'])

// Check relationship exists
if ($record->relationLoaded('valutatore')) {
    return $record->valutatore?->nome_diri;
}
```

### Symptom: N+1 Queries

**Cause**: Not eager loading relationships

**Fix**:
```php
// In Resource::getEloquentQuery()
->with(['relation1', 'relation2'])
```

### Symptom: PHPStan Errors

**Cause**: Type hints missing in closures

**Fix**:
```php
->state(function (Model $record): ?string {
    return $record->relation?->field;
})
```

### Symptom: Performance Issues

**Cause**: Too many relationships or complex chains

**Fix**:
```php
// Select specific columns
->with(['relation:id,name'])

// Cache expensive operations
->state(function (Model $record) {
    return cache()->remember(
        "field_{$record->id}", 
        3600, 
        fn () => $record->relation?->expensive_field
    );
})
```

---

## Conclusion

The relationship resolution problem in custom Filament columns stems from the difference between how standard TextColumn and GroupColumn handle data access. By using closures, model accessors, or enhancing GroupColumn itself, you can achieve the same dot notation functionality that works in standard contexts.

**Recommendation**: Start with closures for immediate needs, consider accessors for frequently used data, and plan for an enhanced GroupColumn for long-term maintainability.

---

*This document is part of the PTVX development guide. For related documentation, see the UI module documentation and Laraxot architecture guides.*