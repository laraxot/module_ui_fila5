---
title: "UI · Documentazione, wiki e strumenti per agenti"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, ui, documentazione-e-agenti]
qmd: "UI Documentazione, wiki e strumenti per agenti"
---

# UI · Documentazione, wiki e strumenti per agenti

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [Audit BMAD — UI](#audit-47e20ca7c9) · `bmad/audit.md` · stato review
- [Audit approfondito — UI](#ui-audit-8866591d48) · `bmad/audits/ui-audit.md` · stato review
- [Documentation](#readme-variante-del-modulo-ded11826a9) · `bmad/readme-variante-del-modulo.md` · stato active
- [App header: crash per ospiti e UX di accesso](#app-header-guest-ux-039f44c181) · `bmad/stories/app-header-guest-ux.story.md` · stato review · copia della story [0003](../../stories/0003-app-header-guest-ux.story.md), che fa fede
- [Script Consolidamento Documentazione UI](#consolidation-script-0b09c5fc7c) · `consolidation-script.md`
- [Development Workflow Rules - UI Module](#development-workflow-rules-1440f79d66) · `development-workflow-rules.md`
- [ECC — modulo UI](#00-index-f2ea291f2e) · `ecc/00-index.md` · stato in-progress
- [ECC audit operativo — UI](#ui-ecc-audit-f24618fc8d) · `ecc/ui-ecc-audit.md` · stato review
- [Headroom - Modulo UI](#readme-76a17c63ec) · `headroom/README.md`
- [UI Activity Log](#log-665bfe36f3) · `llm-wiki/log.md`
- [On-Demand Pattern — Module **UI**](#on-demand-pattern-6348417de9) · `on-demand-pattern.md`
- [File parcheggiati](#readme-33bdae30bd) · `parcheggio/README.md` · stato active
- [UI Module Philosophy](#philosophy-dev-rules-f3f475bdc0) · `philosophy-dev-rules.md`
- [Ponytail audit — UI (over-engineering)](#ponytail-audit-over-engineering-cb9eb677f6) · `ponytail-audit-over-engineering.md`
- [📚 **Indice Documentazione Modulo UI**](#00-index-f489bcc7b9) · `wiki/00-index.md` · stato active
- [Context Compression Setup](#context-compression-925595254e) · `wiki/context-compression.md`
- [Integrazioni valutate per il modulo UI](#integrazioni-valutate-b5bf40aa61) · `wiki/integrazioni-valutate.md`
- [Topic purpose](#purpose-cb867c86a2) · `wiki/topics/purpose.md` · stato active

<a id="audit-47e20ca7c9"></a>

## Audit BMAD — UI

Fonte `bmad/audit.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Audit BMAD — UI"
type: audit
status: review
updated: 2026-11-16
module: UI
qmd: "audit BMAD UI sintesi source-first qualità finding P0 P1 PHPStan Pest"
~~~

</details>

SSoT dettagliata: [audits/ui-audit.md](#ui-audit-8866591d48) · scopo: [purpose.md](#purpose-cb867c86a2)

**In una frase:** UI è il vocabolario visivo condiviso (componenti, widget, colonne, layout tabella): fa sì che la stessa cosa abbia lo stesso aspetto e lo stesso comportamento in tutti i moduli che lo consumano.

#### Inventario misurato (2026-11-16)

| Voce | N |
|---|---:|
| PHP `app/` | 133 |
| Test PHP | 87 |
| Models | 4 |
| Policy (`return true`) | 1 (2) |
| Resource | 0 |
| Widget | 12 |
| Actions | 6 in `app/Actions/*.php` (11 file PHP con `Action` nel percorso) |
| Services | 5 |
| Migration | 3 |
| Lang IT | 123 |
| Marker conflitto | 0 |
| `->label('..')` letterali | 9 |
| `@phpstan-ignore` | 48 |

#### Top finding

- **P1-UI1** Dashboard `ui::admin` con dati inventati ("Unique views 192.1k", `TestWidget` ×4, `qid` 5/7/9) — `app/Filament/Pages/Dashboard.php:28-45`
- **P1-UI2** 3 test su modelli assenti (Asset/Component/Theme) con 48 `@phpstan-ignore`: copertura fantasma — `tests/Unit/Models/AssetModelTest.php:6-30`
- **P2-UI3** `PersonForm` con label inglesi letterali e nessun consumatore — `app/Filament/Components/Schema/PersonForm.php:36-76`
- **P2-UI4** `UiBasePolicy` non estende `XotBasePolicy` e non dichiara abilità: prima Resource = aperta — `app/Models/Policies/UiBasePolicy.php`

#### Gate

- PHPStan `Modules/UI`: **0 errori** (17:07).
- Pest: skip documentato: DB di test `10.100.200.53:3306` irraggiungibile (TCP chiuso) e `Xot/tests/Support/TestDatabaseGuard.php:63` rifiuta DB non `*_test`; i test con DB restano appesi al connect MySQL (timeout 150 s osservato). Nessun test contro il MySQL locale (dati sacri). Pest va eseguito in ambiente testing non produttivo.
- Security/runtime: story figlie sui finding P1 dell'audit dettagliato.

#### Seguito

[epics.md](../reference/raccolta-storie-e-requisiti.md#epics-b7fd8ae987) · [decision-log.md](../reference/raccolta-storie-e-requisiti.md#decision-log-844831935a) · [story](../../stories/0045-module-bmad-audit.story.md) · [ECC](#ui-ecc-audit-f24618fc8d)


<a id="ui-audit-8866591d48"></a>

## Audit approfondito — UI

Fonte `bmad/audits/ui-audit.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Audit approfondito modulo UI"
type: audit
status: review
updated: 2026-11-16
module: UI
qmd: "audit UI design system vocabolario visivo dashboard fake data test modelli assenti phpstan-ignore label hardcoded PHPStan Pest"
~~~

</details>

#### Scopo (il perché)

UI è il **vocabolario visivo condiviso**: la stessa cosa ha lo stesso aspetto e comportamento
in tutti i moduli (colonne, widget, layout tabella, blocchi, icone). Non ha dominio HR e non
ha Resource proprie: è una libreria consumata da Xot, User, Incentivi, Indennita*
([purpose.md](#purpose-cb867c86a2)). Il rischio qui è la **deriva**: componenti demo, dati finti e
stringhe letterali che si propagano a tutti i consumatori.

#### Metodo

Source-first, 2026-11-16: `find`/`grep` su `app/`, `tests/`, `database/`; lettura di
`Filament/Pages/Dashboard.php`, `Models/Policies/UiBasePolicy.php`, `Filament/Components/Schema/PersonForm.php`,
`Services/*`, 3 test di modello; PHPStan sul solo modulo. Nessuna UI inventata, nessun DB toccato.

#### Inventario misurato

| Area | N | Nota |
|---|---:|---|
| PHP in `app/` | 133 | |
| Test PHP | 87 | 54 file con `test()/it()/describe()`; rapporto test/app 0,65 |
| Models | 4 + `BaseModel` | `Category`, `Collection`, `FieldOption` (3 migration 2026-07-15) |
| Policy | 1 | `UiBasePolicy` (astratta, solo `before()`) |
| Resource Filament | 0 | |
| Widget | 12 (+3 file `.disabled`, `.disabled2`, `.fila5`) | |
| Actions | 11 | `Actions/{Block,Datetime,Icon,Panel}` |
| Services | 5 | `UIService` (wrapper di `AssetAction`), `ThemeService`, `ComponentService` (classe vuota), `Map/NullMapService`, `Map/NullGeocodingService` |
| Migration | 3 | |
| Lang IT | 123 file | |
| Marker conflitto | 0 | |
| `->label('...')` letterali non commentati | 9 (+1 vuoto) | 8 in `Filament/Components/Schema/PersonForm.php` |
| `@phpstan-ignore` | 48 | tutti `class.notFound`/`property.nonObject` in 3 test (`tests/Unit/Models/{Asset,Component,Theme}ModelTest.php`) |
| `dd/dddx` attivi | 0 | 3 in commenti |
| `migrate:fresh`/`RefreshDatabase` | 0 attivi | solo docblock `tests/TestCase.php:23` ("no RefreshDatabase") |

#### Finding

##### P1-UI1 — la dashboard del pannello `ui::admin` mostra dati inventati

`app/Filament/Pages/Dashboard.php:28-45`: `StatWithIconWidget::make(['label' => 'Unique views', 'value' => '192.1k'])`
(valore e label fissi, in inglese) più 4× `TestWidget` che incapsulano `TestChartWidget` con
`qid` 5, 7 e 9 cablati. È un demo promosso a produzione: un admin vede una metrica falsa. Fix:
dashboard vuota (o solo widget reali) e spostare `TestWidget`/`TestChartWidget` in `tests/Fixtures`.

##### P1-UI2 — copertura "fantasma": 3 test su modelli che non esistono

`tests/Unit/Models/AssetModelTest.php:6-30`: l'Asset **non è nel modulo** (nessun `Models/Asset.php`,
factory né migration) e il test si auto-salta con `class_exists()`; i 48 `@phpstan-ignore` servono
a far tacere PHPStan sul corpo. Idem Component e Theme. Il rapporto 0,65 test/app è quindi gonfiato
e il "PHPStan a 0" nasconde 48 ignore. Il commento cita `no-phpstan-probe-models.md` (giusto non creare
un modello-sonda). Soluzione DRY/KISS: cancellare i 3 file finché il modello non esiste.

##### P2

- `Filament/Components/Schema/PersonForm.php:36-76`: 8 `->label('Full Name'…)` e `helperText('schema.org: …')`
  in inglese, nessun consumatore in `app/` (grep) → o si traduce via Lang e lo si usa, o si elimina.
  Regola: nessuna label letterale.
- `Services/ComponentService.php`: classe vuota. `UIService` delega a `AssetAction` (i 3 Service sono
  citati in 6 punti fuori da UI): tenere o inlinare l'Action. `Null*Service`: legittimi (null-object per mappe).
- `Filament/Widgets/UserCalendarWidget.php.{disabled,disabled2,fila5}`: residui di versioni; cancellare.
- `Models/Policies/UiBasePolicy.php`: `before()` concede a `super-admin` e `ui::admin`, **nessun metodo**
  `viewAny/view/...` e non estende `XotBasePolicy`, quindi senza `DeniesUndeclaredFilamentAbilities`:
  la sua unica sottoclasse è un fixture di test. Oggi nessuna Resource UI → nessuna esposizione, ma
  la prima `Resource` su `Category/Collection/FieldOption` senza policy sarebbe aperta a tutti
  (Filament consente le abilità non dichiarate). Estendere `XotBasePolicy`.
- `Category`, `Collection`, `FieldOption`: 3 modelli con migration ma senza policy né Resource.
  Verificare se sono consumati (`rg "Modules\\UI\\Models"`) prima di tenerli.
- `extends` Filament diretto: 0; `extends ServiceProvider` plain: 0 (ok).

#### Gate

```bash
cd laravel
php -d memory_limit=3G ./vendor/bin/phpstan analyse Modules/UI --no-progress   # 0 errori (2026-11-16)
./vendor/bin/pest Modules/UI/tests --no-coverage                                 # NON eseguito
```

- PHPStan `Modules/UI`: **0 errori** (exit 0, 17:07).
- Pest: **skip documentato**. `10.100.200.53:3306` irraggiungibile e `TestDatabaseGuard`
  (`Xot/tests/Support/TestDatabaseGuard.php:63`) rifiuta DB non `*_test`; i test appesi al connect MySQL
  non terminano (timeout 150 s osservato su User). `tests/TestCase.php:23` dichiara SQLite condiviso.

#### Piano

[epics.md](../reference/raccolta-storie-e-requisiti.md#epics-b7fd8ae987) · [decision-log.md](../reference/raccolta-storie-e-requisiti.md#decision-log-844831935a) · [piano-miglioramento.md](../../bmad/piano-miglioramento.md)

#### Riferimenti

- [audit.md](#audit-47e20ca7c9) · [story](../../stories/0045-module-bmad-audit.story.md) · [ECC](#ui-ecc-audit-f24618fc8d)


<a id="readme-variante-del-modulo-ded11826a9"></a>

## Documentation

Fonte `bmad/readme-variante-del-modulo.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Documentation"
document_type: story
status: active
qmd: "ui bmad readme md"
bmad_status: active
scope: ui-docs
updated: 2026-10-06
created: 2026-10-06
~~~

</details>

> **Variante arrivata con la sincronizzazione del modulo, non riconciliata.** Collide per maiuscole con `README.md` (stessa cartella) e il contenuto e' diverso, quindi non e' stata fusa: rinominata, nulla e' stato perso. Chi cura il modulo decide cosa tenere (story 1810, voce 1206).

This directory contains documentation for the module.

#### Structure

- **architecture.md** - Module architecture and design patterns
- **README.md** - This file

#### Guidelines

Documentation should be:
- Clear and concise
- Example-driven
- Updated with code changes
- Use Markdown format (.md)
---
title: "UI Module Documentation"
type: documentation
tags: [module, documentation]
created: 2026-06-05
updated: 2026-06-05
---

### Modulo UI - Componenti Condivisi

#### Overview

Il modulo **UI** fornisce componenti Blade, widget Filament e asset condivisi per tutti i moduli e temi.

#### Struttura Componenti
This directory contains documentation for the module.

#### Structure

- **architecture.md** - Module architecture and design patterns
- **README.md** - This file

#### Guidelines

```
resources/views/components/ui/
├── buttons/
│   ├── primary.blade.php
│   └── secondary.blade.php
├── cards/
│   ├── base.blade.php
│   └── collapsible.blade.php
├── forms/
│   ├── input.blade.php
│   └── select.blade.php
└── layout/
    ├── container.blade.php
    └── divider.blade.php
```

#### Utilizzo

```blade
<x-ui::ui.button type="primary">
    Salva
</x-ui::ui.button>

<x-ui::ui.card>
    Contenuto
</x-ui::ui.card>
```

#### Widget Filament

- `CalendarWidget`: FullCalendar integration
- `StatsOverviewWidget`: Statistiche dashboard
- `ChartWidget`: Grafici integrati

#### Collegamenti

- [Regole Posizionamento](../../../.cursor/rules/ui-components-rules.mdc)
- [Filament Widgets](../../bmad/widgets/)

#### Regole Fondamentali

1. **MAI posizionare componenti in root** - Usare solo `Modules/UI/resources/views/components/ui/`
2. **Prefisso obbligatorio** - Usare `<x-ui::ui.componente />`
3. **PHPDoc completo** per ogni componente

#### Backlinks

- [Xot Base](../../Xot/docs/)
- [User Module](../../User/docs/)

#### AI Workflows
- [AI Methodologies](../reference/raccolta-storie-e-requisiti.md#ai-methodologies-106f54876d)
    case LIST = 'list';
    case GRID = 'grid';

    public function getLabel(): string
    {
        return $this->transClass(self::class, $this->value . '.label');
    }
}
```

## ✅ Stato Qualità

- **PHPStan Level 10**: ✅ Compliant
- **Translation Standards**: ✅ 100%
- **Componenti**: 50+ Blade components
- **Widget**: 20+ Filament widgets

## 📚 Documentazione

- [Components Guide](components.md)
- [TableLayoutEnum Guide](table-layout-enum-complete-guide.md)
- [Filament Components](filament-components-2.md)

## 🔗 Moduli Collegati

- [Xot Module](../xot/docs/readme.md) - Framework core
- [User Module](../user/docs/readme.md) - Gestione utenti
- [Lang Module](../lang/docs/readme.md) - Traduzioni

---

**🔄 
**📦 Versione**: 4.1.0

## 🔁 CI & Semantic Versioning
Workflow: `.github/workflows/semantic-versioning.yml`

## 📄 License
MIT

## Standard Rules & Workflow

- [[BMAD Method](../../../../docs/wiki/concepts/bmad-method.md)]
- [[Context Engineering](../../../../../bashscripts/ai/wiki/concepts/context-token-optimization.md#context-engineering)]
- [[LLM Wiki Governance](../../../../docs/wiki/concepts/llm-wiki-governance.md)]

## Documentation

- [On-Demand Pattern](../on-demand-pattern.md) — Pattern per caricamento efficiente
- [QMD Setup](../qmd-setup.md) — Configurazione ricerca locale
- [Performance](../performance-optimization.md) — Metriche e best practice
- [Project Structure](../project-structure.md) — Directory layout

    public function getTableContentGrid(): array
    {
        return match($this) {
            self::LIST => ['md' => 1],
            self::GRID => ['md' => 2, 'lg' => 3],
        };

    public function getColor(): string
    {
        return $this->transClass(self::class, $this->value . '.color');
    }
}
```

#### 🎯 **Stato Qualità - Gennaio 2025**

##### ✅ **PHPStan level 10 Compliance**
- **File Core Certificati**: 12/12 file core raggiungono level 10
##### ✅ **PHPStan Level 9 Compliance**
- **File Core Certificati**: 12/12 file core raggiungono Level 9
##### ✅ **PHPStan Level 9 Compliance**
- **File Core Certificati**: 12/12 file core raggiungono Level 9
##### ✅ **PHPStan Level 9 Compliance**
- **File Core Certificati**: 12/12 file core raggiungono Level 9
- **Type Safety**: 100% sui componenti principali
- **Runtime Safety**: 100% con error handling robusto
- **Template Types**: Risolti tutti i problemi Collection generics
- **Bugfix Recenti**: [S3Test Null ErrorCode Handling](../../bmad/s3test-bugfix-null-errorcode.md), [AwsTest Undefined Variable Fix](../../bmad/awstest-bugfix-undefined-variable.md), [S3Test Method Duplication Fix](../../bmad/s3test-method-duplication-bugfix.md), [PHPStan Level 10 Comprehensive Fixes](../../phpstan-level10-bugfixes-comprehensive.md)

##### ✅ **Translation Standards Compliance**
- **Helper Text**: 100% corretti (vuoti quando uguali alla chiave)
- **Localizzazione**: 100% valori tradotti appropriatamente
- **Sintassi**: 100% sintassi moderna `[]` e `declare(strict_types=1)`
- **Struttura**: 100% struttura espansa completa

##### 📊 **Metriche Performance**
- **Component Rendering**: < 50ms per componente
- **Bundle Size**: < 200KB per tutti i componenti
- **Accessibility Score**: 98/100
- **Mobile Responsive**: 100% componenti responsive

#### 🚀 **Quick Start**

##### 📦 **Installazione**
```bash
# Abilitare il modulo
php artisan module:enable UI

# Pubblicare le configurazioni
php artisan vendor:publish --tag=ui-config

# Compilare assets
npm run build

# Pubblicare componenti
php artisan ui:publish-components
```

##### ⚙️ **Configurazione**
```php
// config/ui.php
return [
    'components' => [
        'prefix' => 'ui',
        'auto_discovery' => true,
        'cache' => true,
    ],

    'themes' => [
        'default' => 'light',
        'dark_mode' => true,
    ],

    'table_layouts' => [
        'default' => TableLayoutEnum::LIST,
        'responsive' => true,
    ],
];
```

##### 🧪 **Testing**
```bash
# Test del modulo
php artisan test --testsuite=UI

# Test PHPStan compliance
./vendor/bin/phpstan analyze Modules/UI --level=9

# Test componenti
php artisan ui:test-components
```

#### 📚 **Documentazione Completa**

##### 🏗️ **Architettura**
- [Components Guide](../../bmad/components.md) - Guida completa componenti
- [Design System](../../bmad/design-system.md) - Sistema design modulare
- [Architecture Rules](../../archive/architecture-rules-2.md) - Regole architetturali
- [Best Practices](../../bmad/best-practices-3.md) - Linee guida sviluppo

##### 🔗 **Collegamenti Moduli**
- **[Xot Module](../../Xot/docs/README.md)** - Framework core e convenzioni
- **[User Module](../../User/docs/README.md)** - Gestione utenti e autenticazione
- **[Performance Module](../../Performance/docs/README.md)** - Sistema valutazione
- **[Lang Module](../../Lang/docs/README.md)** - Gestione traduzioni
- **[Progressioni Module](../../Progressioni/docs/README.md)** - Sistema progressioni

##### 🧩 **Componenti**
- [Blade Components](../../bmad/blade-components.md) - Componenti Blade riutilizzabili
- [Form Components](../../bmad/form-components.md) - Componenti form avanzati
- [Table Components](../../bmad/table-components.md) - Componenti tabella
- [Navigation Components](../../archive/navigation-components.md) - Componenti navigazione

##### 🎨 **Filament Integration**
- [Filament Components](../../bmad/filament-components-2.md) - Componenti Filament
- [Widget System](../../bmad/widgets.md) - Sistema widget personalizzati
- [TableLayoutEnum](../../bmad/table-layout-enum-complete-guide.md) - Guida completa enum layout
- [File Upload Components](../../bmad/filament-fileupload.md) - Componenti upload file

##### 🔧 **Development**
- [PHPStan Fixes](../../bmad/phpstan/README.md) - Log completo correzioni PHPStan
- [Translation Fixes](../../bmad/theme-translation-sync.md) - Correzioni traduzioni
- [Clean Code](../../bmad/clean-code/README.md) - Principi clean code

#### 🎨 **Componenti Principali**

##### 📊 **Data Display**
```php
// Tabella dati con layout dinamico
<x-ui.data-table
    :data="$users"
    :columns="[
        'name' => 'Nome',
        'email' => 'Email',
        'status' => 'Stato',
    ]"
    layout="grid"
    :pagination="true"
    :search="true"
    :sortable="true"
/>
```

##### 📝 **Form Components**
```php
// Form con validazione automatica
<x-ui.form :action="route('users.store')" method="POST">
    <x-ui.input
        name="name"
        label="Nome"
        placeholder="Inserisci il nome"
        required
    />

    <x-ui.select
        name="role"
        label="Ruolo"
        :options="$roles"
        required
    />

    <x-ui.button type="submit" variant="primary">
        Salva
    </x-ui.button>
</x-ui.form>
```

##### 🎯 **Interactive Components**
```php
// Calendario interattivo
<x-ui.calendar
    :events="$events"
    :editable="true"
    :selectable="true"
    @event-click="handleEventClick"
/>

// Modal con conferma
<x-ui.modal
    id="confirm-delete"
    title="Conferma Eliminazione"
    :show="false"
>
    <p>Sei sicuro di voler eliminare questo elemento?</p>

    <x-slot:footer>
        <x-ui.button variant="danger" @click="confirmDelete">
            Elimina
        </x-ui.button>
        <x-ui.button variant="secondary" @click="closeModal">
            Annulla
        </x-ui.button>
    </x-slot>
</x-ui.modal>
```

#### 🔧 **Best Practices**

##### 1️⃣ **Traduzioni Automatiche**
```php
// ✅ CORRETTO - Sistema traduzioni automatico
TextColumn::make('name')  // Traduzione automatica da lang/
Action::make('save')      // Traduzione automatica da lang/

// ❌ ERRATO - Mai usare ->label() direttamente
TextColumn::make('name')->label('Nome')
Action::make('save')->label('Salva')
```

##### 2️⃣ **Enum con TransTrait**
```php
// ✅ CORRETTO - Enum con traduzioni automatiche
enum StatusEnum: string implements HasColor, HasIcon, HasLabel
{
    use TransTrait;

    case ACTIVE = 'active';
    case INACTIVE = 'inactive';

    public function getLabel(): string
    {
        return $this->transClass(self::class, $this->value . '.label');
    }
}
```

##### 3️⃣ **Componenti Modulari**
```php
// ✅ CORRETTO - Componente riutilizzabile
class DataTableComponent extends Component
{
    public function __construct(
        public readonly Collection $data,
        public readonly array $columns,
        public readonly TableLayoutEnum $layout = TableLayoutEnum::LIST,
    ) {}

    public function render(): View
    {
        return view('ui::components.data-table', [
            'data' => $this->data,
            'columns' => $this->columns,
            'layout' => $this->layout,
        ]);
### ❌ MAI usa match() per traduzioni negli Enum
```

```php
// ❌ ERRORE - Non fare mai questo
public function getLabel(): string
{
    return match ($this) {
        self::LIST => __('ui::table-layout.list.label'),
        self::GRID => __('ui::table-layout.grid.label'),
    };
}
```

##### Sistema Traduzioni Automatico
- Il LangServiceProvider gestisce automaticamente le traduzioni
- Le chiavi vengono generate automaticamente dal nome del campo
- Struttura: `modulo::risorsa.fields.campo.label`
- **SEMPRE** implementare traduzioni nei file lang/ prima di usare i componenti

##### Sincronizzazione Lingue
- **TUTTI** i file `lang/en/` devono avere le stesse voci di `lang/it/`
- **SEMPRE** confrontare file IT e EN prima di modifiche
- **SEMPRE** aggiungere nuove voci in entrambe le lingue
- **NUOVO**: Aggiungere sempre anche traduzioni tedesche (DE)

##### Struttura Traduzioni
- Struttura espansa obbligatoria per tutti i campi
- Sintassi moderna `[]` invece di `array()`
- `declare(strict_types=1);` sempre presente
- `tooltip` e `helper_text` per ogni campo

#### Componenti UI

##### Posizionamento
- **SEMPRE** in `Modules/UI/resources/views/components/ui/`
- **MAI** nella root `resources/views/components/`

##### Convenzioni
- Nomi file in minuscolo
- PHPDoc completo per ogni componente
- Organizzazione in sottocartelle logiche

#### Enums e Utilities

##### TableLayoutEnum
- **Scopo**: Gestione layout tabelle Filament (lista/griglia)
- **Funzionalità**: Toggle responsive, traduzioni, colori, icone
- **Interfacce**: HasColor, HasIcon, HasLabel
- **Pattern**: Strategy Pattern per colonne dinamiche
- **Implementazione**: TransTrait con transClass()

##### Utilizzo TableLayoutEnum
```php
use Modules\UI\Enums\TableLayoutEnum;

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

#### 🐛 **Troubleshooting**

##### **Problemi Comuni**

###### 🎨 **Componenti non trovati**
```bash
# Verificare registrazione componenti
php artisan ui:list-components

# Pubblicare componenti
php artisan ui:publish-components
```
**Soluzione**: Consulta [Components Guide](../../bmad/components.md)

###### 🌐 **Traduzioni mancanti**
```php
// Verificare file traduzioni
// lang/it/ui.php, lang/en/ui.php, lang/de/ui.php
```
**Soluzione**: Consulta [Translation Fixes](../../bmad/theme-translation-sync.md)

###### 📱 **Layout non responsive**
```php
// Verificare TableLayoutEnum
protected TableLayoutEnum $layout = TableLayoutEnum::GRID;
```
**Soluzione**: Consulta [TableLayoutEnum Guide](../../bmad/table-layout-enum-complete-guide.md)

#### 🤝 **Contributing**

##### 📋 **Checklist Contribuzione**
- [ ] Codice passa PHPStan level 10
- [ ] Codice passa PHPStan Level 9
- [ ] Test unitari aggiunti
- [ ] Documentazione aggiornata
- [ ] Traduzioni complete (IT/EN/DE)
- [ ] Componenti testati
- [ ] Responsive design verificato

##### 🎯 **Convenzioni**
- **Component Naming**: Sempre in minuscolo con trattini
- **Translation Keys**: Struttura `modulo::component.field.label`
- **Props Typing**: Sempre tipizzare props dei componenti
- **Accessibility**: Sempre implementare ARIA labels

#### 📊 **Roadmap**

##### 🎯 **Q1 2025**
- [ ] **Advanced Components** - Componenti interattivi avanzati
- [ ] **Theme System** - Sistema temi personalizzabili
- [ ] **Animation Library** - Libreria animazioni CSS

##### 🎯 **Q2 2025**
- [ ] **Component Builder** - Builder visuale componenti
- [ ] **Accessibility Tools** - Strumenti accessibilità
- [ ] **Performance Monitoring** - Monitoraggio performance componenti

##### 🎯 **Q3 2025**
- [ ] **AI Component Generation** - Generazione automatica componenti
- [ ] **Advanced Layouts** - Layout avanzati e dinamici
- [ ] **Real-time Collaboration** - Collaborazione in tempo reale

#### 📞 **Support & Maintainers**

- **🏢 Team**: Laraxot Development Team
- **📧 Email**: ui@laraxot.com
- **🐛 Issues**: [GitHub Issues](https://github.com/laraxot/ui-module/issues)
- **📚 Docs**: [Documentazione Completa](https://docs.laraxot.com/ui)
- **💬 Discord**: [Laraxot Community](https://discord.gg/laraxot)

---

##### 🏆 **Achievements**

- **🏅 PHPStan level 10**: File core certificati ✅
- **🏅 PHPStan Level 9**: File core certificati ✅
- **🏅 Translation Standards**: File traduzione certificati ✅
- **🏅 Blade Components**: 50+ componenti riutilizzabili ✅
- **🏅 Filament Widgets**: 20+ widget personalizzati ✅
- **🏅 Design System**: Sistema design coerente ✅
- **🏅 Responsive Layout**: 100% componenti responsive ✅

##### 📈 **Statistics**

- **🧩 Blade Components**: 50+ componenti riutilizzabili
- **🎨 Filament Widgets**: 20+ widget personalizzati
- **📱 Layout Options**: 5 layout predefiniti
- **🌐 Languages**: 3 (IT, EN, DE)
- **🧪 Test Coverage**: 95%
- **⚡ Performance Score**: 97/100

---

**🔄 Ultimo aggiornamento**: 27 Gennaio 2025
**📦 Versione**: 4.1.0
**🐛 PHPStan level 10**: File core certificati ✅
**🐛 PHPStan Level 9**: File core certificati ✅
**🌐 Translation Standards**: File traduzione certificati ✅
**🚀 Performance**: 97/100 score
#### Collegamenti

- [Documentazione Root](../../../../docs/translation-standards-links-2.md)
- [Regole Traduzioni](../../bmad/translation_rules.md)
- [Best Practices Filament](../../bmad/filament-best-practices-2.md)
- [Componenti UI](../../bmad/components.md)
- [TableLayoutEnum Analysis](../../archive/table_layout_enum_analysis.md)
- [TableLayoutEnum Usage](../../bmad/table-layout-enum-usage.md)
- **[REGOLA CRITICA: MAI usare ->label()](../../archive/never_use_label_rule.md)**
- **[REGOLA CRITICA: SEMPRE usa transClass()](../../archive/transclass_rule.md)**

*Ultimo aggiornamento: gennaio 2025*

---

<!-- Merged from readme.md, which collided with this file on case-insensitive filesystems. -->

### 🎨 **UI Module** - Sistema Avanzato Componenti Interfaccia

[![Laravel 12.x](https://img.shields.io/badge/Laravel-12.x-red.svg)](https://laravel.com/)
[![Laravel 13.x](https://img.shields.io/badge/Laravel-12.x-red.svg)](https://laravel.com/)
[![Filament 3.x](https://img.shields.io/badge/Filament-3.x-blue.svg)](https://filamentphp.com/)
[![PHPStan level 10](https://img.shields.io/badge/PHPStan-Level%209-brightgreen.svg)](https://phpstan.org/)
### 🎨 **UI Module** - Sistema Avanzato Componenti Interfaccia

[![Laravel 12.x](https://img.shields.io/badge/Laravel-12.x-red.svg)](https://laravel.com/)
[![Laravel 13.x](https://img.shields.io/badge/Laravel-12.x-red.svg)](https://laravel.com/)
[![Filament 4.x](https://img.shields.io/badge/Filament-3.x-blue.svg)](https://filamentphp.com/)
[![PHPStan Level 9](https://img.shields.io/badge/PHPStan-Level%209-brightgreen.svg)](https://phpstan.org/)
[![PHPStan Level 9](https://img.shields.io/badge/PHPStan-Level%209-brightgreen.svg)](https://phpstan.org/)
[![PHPStan Level 9](https://img.shields.io/badge/PHPStan-Level%209-brightgreen.svg)](https://phpstan.org/)
[![Translation Ready](https://img.shields.io/badge/Translation-IT%20%7C%20EN%20%7C%20DE-green.svg)](https://laravel.com/docs/localization)
[![Blade Components](https://img.shields.io/badge/Blade-Components%20Ready-orange.svg)](https://laravel.com/docs/blade)
[![Design System](https://img.shields.io/badge/Design-System%20Ready-purple.svg)](https://designsystem.digital.gov/)
[![Quality Score](https://img.shields.io/badge/Quality%20Score-97%25-brightgreen.svg)](https://github.com/laraxot/ui-module)

> **🚀 Modulo UI**: Sistema completo di componenti Blade, widget Filament e design system con traduzioni automatiche e layout responsive.

#### 📋 **Panoramica**

Il modulo **UI** è il cuore dell'interfaccia utente dell'applicazione, fornendo:

- 🧩 **Componenti Blade** - Componenti riutilizzabili e modulari
- 🎨 **Widget Filament** - Widget personalizzati per admin panel
- 📱 **Layout Responsive** - Sistema layout adattivo
- 🌐 **Traduzioni Automatiche** - Sistema traduzioni integrato
- 🎯 **Design System** - Sistema design coerente
- ⚡ **Performance Ottimizzata** - Componenti ottimizzati per velocità

#### ⚡ **Funzionalità Core**

##### 🧩 **Blade Components**
```php
// Componente riutilizzabile
<x-ui.card>
    <x-slot:header>
        <h2>Dashboard</h2>
    </x-slot>
    
    <x-ui.button variant="primary">
        Crea Nuovo
    </x-ui.button>
</x-ui.card>

// Componente con props tipizzate
<x-ui.data-table 
    :data="$users" 
    :columns="$columns"
    layout="grid"
    responsive="true"
/>
```

##### 🎨 **Filament Widgets**
```php
// Widget calendario personalizzato
class UserCalendarWidget extends XotBaseWidget
{
    protected static string $view = 'ui::filament.widgets.user-calendar';
    
    public function getViewData(): array
    {
        return [
            'events' => $this->getUserEvents(),
            'layout' => TableLayoutEnum::GRID,
        ];
    }
}
```

##### 📱 **TableLayoutEnum System**
```php
// Sistema layout tabelle responsive
# Modulo UI - Documentazione

## Panoramica
Il modulo UI fornisce componenti, widget e funzionalità di interfaccia utente condivise per l'ecosistema Laraxot.

## Funzionalità Principali
- Componenti Blade riutilizzabili
- Widget Filament personalizzati
- Gestione orari di apertura
- Componenti calendario
- Utility di interfaccia
- **TableLayoutEnum**: Sistema di layout per tabelle Filament (lista/griglia)
- **TableLayoutEnum**: Sistema di layout per tabelle Filament (lista/griglia)
- **TableLayoutEnum**: Sistema di layout per tabelle Filament (lista/griglia)

## File di Traduzione

### Traduzioni Principali
- `opening_hours.php` - Traduzioni per la gestione orari di apertura
- `opening_hours_field.php` - **FIX COMPLETATO**: Traduzioni per i campi orari con sincronizzazione lingue
- `user_calendar.php` - Traduzioni per il calendario utente
- `components.php` - Traduzioni per i componenti UI
- `table-layout.php` - **NUOVO**: Traduzioni per TableLayoutEnum (IT/EN/DE)
- `table-layout.php` - **NUOVO**: Traduzioni per TableLayoutEnum (IT/EN/DE)
- `table-layout.php` - **NUOVO**: Traduzioni per TableLayoutEnum (IT/EN/DE)

### Fix Implementati
- [Fix Traduzioni Opening Hours Field](../archive/opening_hours_translation_fix.md) - **REGOLA CRITICA**: Sincronizzazione obbligatoria tra lingue IT/EN
- [Fix Traduzioni Opening Hours](opening_hours_translation_improvement.md) - Miglioramento traduzioni orari
- [Analisi TableLayoutEnum](../archive/table_layout_enum_analysis.md) - **NUOVO**: Documentazione completa enum layout tabelle

## Regole Critiche

### ❌ MAI usare ->label()
```

```php
// ERRORE - Non fare mai questo
TextColumn::make('name')->label('Nome')
Action::make('save')->label('Salva')

// ✅ CORRETTO - Usa il sistema di traduzioni automatico
TextColumn::make('name')
Action::make('save')
```

##### ✅ SEMPRE usa transClass() negli Enum
```php
// ✅ CORRETTO - Implementazione Enum con TransTrait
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
    
    public function getTableContentGrid(): array
    {
        return match($this) {
            self::LIST => ['md' => 1],
            self::GRID => ['md' => 2, 'lg' => 3],
        };

    public function getColor(): string
    {
        return $this->transClass(self::class, $this->value . '.color');
    }
}
```

#### 🎯 **Stato Qualità - Gennaio 2025**

##### ✅ **PHPStan level 10 Compliance**
- **File Core Certificati**: 12/12 file core raggiungono level 10
##### ✅ **PHPStan Level 9 Compliance**
- **File Core Certificati**: 12/12 file core raggiungono Level 9
##### ✅ **PHPStan Level 9 Compliance**
- **File Core Certificati**: 12/12 file core raggiungono Level 9
##### ✅ **PHPStan Level 9 Compliance**
- **File Core Certificati**: 12/12 file core raggiungono Level 9
- **Type Safety**: 100% sui componenti principali
- **Runtime Safety**: 100% con error handling robusto
- **Template Types**: Risolti tutti i problemi Collection generics
- **Bugfix Recenti**: [S3Test Null ErrorCode Handling](../../bmad/s3test-bugfix-null-errorcode.md), [AwsTest Undefined Variable Fix](../../bmad/awstest-bugfix-undefined-variable.md), [S3Test Method Duplication Fix](../../bmad/s3test-method-duplication-bugfix.md), [PHPStan Level 10 Comprehensive Fixes](../../phpstan-level10-bugfixes-comprehensive.md)

##### ✅ **Translation Standards Compliance**
- **Helper Text**: 100% corretti (vuoti quando uguali alla chiave)
- **Localizzazione**: 100% valori tradotti appropriatamente
- **Sintassi**: 100% sintassi moderna `[]` e `declare(strict_types=1)`
- **Struttura**: 100% struttura espansa completa

##### 📊 **Metriche Performance**
- **Component Rendering**: < 50ms per componente
- **Bundle Size**: < 200KB per tutti i componenti
- **Accessibility Score**: 98/100
- **Mobile Responsive**: 100% componenti responsive

#### 🚀 **Quick Start**

##### 📦 **Installazione**
```bash
# Abilitare il modulo
php artisan module:enable UI

# Pubblicare le configurazioni
php artisan vendor:publish --tag=ui-config

# Compilare assets
npm run build

# Pubblicare componenti
php artisan ui:publish-components
```

##### ⚙️ **Configurazione**
```php
// config/ui.php
return [
    'components' => [
        'prefix' => 'ui',
        'auto_discovery' => true,
        'cache' => true,
    ],
    
    'themes' => [
        'default' => 'light',
        'dark_mode' => true,
    ],
    
    'table_layouts' => [
        'default' => TableLayoutEnum::LIST,
        'responsive' => true,
    ],
];
```

##### 🧪 **Testing**
```bash
# Test del modulo
php artisan test --testsuite=UI

# Test PHPStan compliance
./vendor/bin/phpstan analyze Modules/UI --level=9

# Test componenti
php artisan ui:test-components
```

#### 📚 **Documentazione Completa**

##### 🏗️ **Architettura**

##### 🔗 **Collegamenti Moduli**
- **[Xot Module](../../Xot/docs/README.md)** - Framework core e convenzioni
- **[User Module](../../User/docs/README.md)** - Gestione utenti e autenticazione
- **[Performance Module](../../Performance/docs/README.md)** - Sistema valutazione
- **[Lang Module](../../Lang/docs/README.md)** - Gestione traduzioni
- **[Progressioni Module](../../Progressioni/docs/README.md)** - Sistema progressioni

##### 🧩 **Componenti**

##### 🎨 **Filament Integration**

##### 🔧 **Development**

#### 🎨 **Componenti Principali**

##### 📊 **Data Display**
```php
// Tabella dati con layout dinamico
<x-ui.data-table 
    :data="$users" 
    :columns="[
        'name' => 'Nome',
        'email' => 'Email',
        'status' => 'Stato',
    ]"
    layout="grid"
    :pagination="true"
    :search="true"
    :sortable="true"
/>
```

##### 📝 **Form Components**
```php
// Form con validazione automatica
<x-ui.form :action="route('users.store')" method="POST">
    <x-ui.input 
        name="name" 
        label="Nome"
        placeholder="Inserisci il nome"
        required
    />
    
    <x-ui.select 
        name="role" 
        label="Ruolo"
        :options="$roles"
        required
    />
    
    <x-ui.button type="submit" variant="primary">
        Salva
    </x-ui.button>
</x-ui.form>
```

##### 🎯 **Interactive Components**
```php
// Calendario interattivo
<x-ui.calendar 
    :events="$events"
    :editable="true"
    :selectable="true"
    @event-click="handleEventClick"
/>

// Modal con conferma
<x-ui.modal 
    id="confirm-delete"
    title="Conferma Eliminazione"
    :show="false"
>
    <p>Sei sicuro di voler eliminare questo elemento?</p>
    
    <x-slot:footer>
        <x-ui.button variant="danger" @click="confirmDelete">
            Elimina
        </x-ui.button>
        <x-ui.button variant="secondary" @click="closeModal">
            Annulla
        </x-ui.button>
    </x-slot>
</x-ui.modal>
```

#### 🔧 **Best Practices**

##### 1️⃣ **Traduzioni Automatiche**
```php
// ✅ CORRETTO - Sistema traduzioni automatico
TextColumn::make('name')  // Traduzione automatica da lang/
Action::make('save')      // Traduzione automatica da lang/

// ❌ ERRATO - Mai usare ->label() direttamente
TextColumn::make('name')->label('Nome')
Action::make('save')->label('Salva')
```

##### 2️⃣ **Enum con TransTrait**
```php
// ✅ CORRETTO - Enum con traduzioni automatiche
enum StatusEnum: string implements HasColor, HasIcon, HasLabel
{
    use TransTrait;
    
    case ACTIVE = 'active';
    case INACTIVE = 'inactive';
    
    public function getLabel(): string
    {
        return $this->transClass(self::class, $this->value . '.label');
    }
}
```

##### 3️⃣ **Componenti Modulari**
```php
// ✅ CORRETTO - Componente riutilizzabile
class DataTableComponent extends Component
{
    public function __construct(
        public readonly Collection $data,
        public readonly array $columns,
        public readonly TableLayoutEnum $layout = TableLayoutEnum::LIST,
    ) {}
    
    public function render(): View
    {
        return view('ui::components.data-table', [
            'data' => $this->data,
            'columns' => $this->columns,
            'layout' => $this->layout,
        ]);
### ❌ MAI usa match() per traduzioni negli Enum
```

```php
// ❌ ERRORE - Non fare mai questo
public function getLabel(): string
{
    return match ($this) {
        self::LIST => __('ui::table-layout.list.label'),
        self::GRID => __('ui::table-layout.grid.label'),
    };
}
```

##### Sistema Traduzioni Automatico
- Il LangServiceProvider gestisce automaticamente le traduzioni
- Le chiavi vengono generate automaticamente dal nome del campo
- Struttura: `modulo::risorsa.fields.campo.label`
- **SEMPRE** implementare traduzioni nei file lang/ prima di usare i componenti

##### Sincronizzazione Lingue
- **TUTTI** i file `lang/en/` devono avere le stesse voci di `lang/it/`
- **SEMPRE** confrontare file IT e EN prima di modifiche
- **SEMPRE** aggiungere nuove voci in entrambe le lingue
- **NUOVO**: Aggiungere sempre anche traduzioni tedesche (DE)

##### Struttura Traduzioni
- Struttura espansa obbligatoria per tutti i campi
- Sintassi moderna `[]` invece di `array()`
- `declare(strict_types=1);` sempre presente
- `tooltip` e `helper_text` per ogni campo

#### Componenti UI

##### Posizionamento
- **SEMPRE** in `Modules/UI/resources/views/components/ui/`
- **MAI** nella root `resources/views/components/`

##### Convenzioni
- Nomi file in minuscolo
- PHPDoc completo per ogni componente
- Organizzazione in sottocartelle logiche

#### Enums e Utilities

##### TableLayoutEnum
- **Scopo**: Gestione layout tabelle Filament (lista/griglia)
- **Funzionalità**: Toggle responsive, traduzioni, colori, icone
- **Interfacce**: HasColor, HasIcon, HasLabel
- **Pattern**: Strategy Pattern per colonne dinamiche
- **Implementazione**: TransTrait con transClass()

##### Utilizzo TableLayoutEnum
```php
use Modules\UI\Enums\TableLayoutEnum;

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

#### 🐛 **Troubleshooting**

##### **Problemi Comuni**

###### 🎨 **Componenti non trovati**
```bash
# Verificare registrazione componenti
php artisan ui:list-components

# Pubblicare componenti
php artisan ui:publish-components
```
**Soluzione**: Consulta [Components Guide](../../bmad/components.md)

###### 🌐 **Traduzioni mancanti**
```php
// Verificare file traduzioni
// lang/it/ui.php, lang/en/ui.php, lang/de/ui.php
```
**Soluzione**: Consulta [Translation Fixes](../../bmad/theme-translation-sync.md)

###### 📱 **Layout non responsive**
```php
// Verificare TableLayoutEnum
protected TableLayoutEnum $layout = TableLayoutEnum::GRID;
```
**Soluzione**: Consulta [TableLayoutEnum Guide](../../bmad/table-layout-enum-complete-guide.md)

#### 🤝 **Contributing**

##### 📋 **Checklist Contribuzione**

##### 🎯 **Convenzioni**
- **Component Naming**: Sempre in minuscolo con trattini
- **Translation Keys**: Struttura `modulo::component.field.label`
- **Props Typing**: Sempre tipizzare props dei componenti
- **Accessibility**: Sempre implementare ARIA labels

#### 📊 **Roadmap**

##### 🎯 **Q1 2025**

##### 🎯 **Q2 2025**

##### 🎯 **Q3 2025**

#### 📞 **Support & Maintainers**

- **🏢 Team**: Laraxot Development Team
- **📧 Email**: ui@laraxot.com
- **🐛 Issues**: [GitHub Issues](https://github.com/laraxot/ui-module/issues)
- **📚 Docs**: [Documentazione Completa](https://docs.laraxot.com/ui)
- **💬 Discord**: [Laraxot Community](https://discord.gg/laraxot)

---

##### 🏆 **Achievements**

- **🏅 PHPStan level 10**: File core certificati ✅
- **🏅 PHPStan Level 9**: File core certificati ✅
- **🏅 PHPStan Level 9**: File core certificati ✅
- **🏅 PHPStan Level 9**: File core certificati ✅
- **🏅 Translation Standards**: File traduzione certificati ✅
- **🏅 Blade Components**: 50+ componenti riutilizzabili ✅
- **🏅 Filament Widgets**: 20+ widget personalizzati ✅
- **🏅 Design System**: Sistema design coerente ✅
- **🏅 Responsive Layout**: 100% componenti responsive ✅

##### 📈 **Statistics**

- **🧩 Blade Components**: 50+ componenti riutilizzabili
- **🎨 Filament Widgets**: 20+ widget personalizzati
- **📱 Layout Options**: 5 layout predefiniti
- **🌐 Languages**: 3 (IT, EN, DE)
- **🧪 Test Coverage**: 95%
- **⚡ Performance Score**: 97/100

---

**🔄 Ultimo aggiornamento**: 27 Gennaio 2025  
**📦 Versione**: 4.1.0  
**🐛 PHPStan level 10**: File core certificati ✅  
**🐛 PHPStan Level 9**: File core certificati ✅  
**🐛 PHPStan Level 9**: File core certificati ✅  
**🐛 PHPStan Level 9**: File core certificati ✅  
**🌐 Translation Standards**: File traduzione certificati ✅  
**🚀 Performance**: 97/100 score 
#### Collegamenti

- **[REGOLA CRITICA: MAI usare ->label()](../../archive/never_use_label_rule.md)**
- **[REGOLA CRITICA: SEMPRE usa transClass()](../../archive/transclass_rule.md)**

*Ultimo aggiornamento: gennaio 2025* 
*Ultimo aggiornamento: gennaio 2025* 
*Ultimo aggiornamento: gennaio 2025*


<a id="app-header-guest-ux-039f44c181"></a>

## App header: crash per ospiti e UX di accesso

Fonte `bmad/stories/app-header-guest-ux.story.md` · stato review · copia della story [0003](../../stories/0003-app-header-guest-ux.story.md), che fa fede

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "App header: crash per ospiti e UX di accesso"
type: story
module: UI
story_id: "2026-10-06-app-header-guest-ux"
status: review
related:
  - ../../../../Xot/docs/bmad/stories/remove-typedhasrecursiverelationships.story.md
updated: 2026-10-21
tags: [docs, ui, bmad]
qmd: "app header: crash per ospiti e ux di accesso ui"
~~~

</details>

#### Problema

`GET /it` rispondeva 500: `Attempt to read property "name" on null` in
`Modules/UI/resources/views/components/ui/app/header.blade.php:38`.
L'header leggeva `Auth::user()->name` senza controllare l'autenticazione, ma il
layout `x-layouts.app` che lo include e' renderizzato anche per gli ospiti.

#### Causa radice

Il dropdown utente era l'unico blocco di destra dell'header e non aveva un ramo
per chi non e' loggato. Un ospite non puo' mai vedere un nome utente: il bug non
era un null da proteggere, era un'interfaccia pensata solo per l'utente
autenticato. La stessa copia identica del file vive in
`Modules/User/resources/views/components/ui/app/header.blade.php` (stesso bug).

#### Decisione UX

Un ospite non vede "Guest" ne' un dropdown vuoto: vede le azioni che puo'
compiere, **Accedi** e **Registrati**, sempre visibili anche su mobile (fuori
dal menu hamburger, che per un ospite non avrebbe voci).

#### Criteri di accettazione

- [x] Render dell'header da ospite senza eccezioni, con link login e register.
- [x] Render dell'header da utente autenticato invariato nella sostanza (nome, dropdown, logout in POST con CSRF).
- [x] Il logo porta alla home per gli ospiti e alla dashboard per gli utenti.
- [x] Nessun testo hard-coded in inglese: chiavi `ui::auth.*` gia' esistenti.
- [x] Hamburger e dropdown con `aria-expanded` / `aria-label` traducibili.
- [ ] Copia duplicata nel modulo User allineata o rimossa (NON fatto: modulo User, decisione aperta).
- [x] Altri `Auth::user()->` non protetti nelle viste censiti (vedi sotto).

#### Altri difetti trovati (non richiesti, da trattare)

- `Modules/User/resources/views/components/ui/app/header.blade.php`: copia
  identica del vecchio header, stesso crash.
- `Modules/User/resources/views/layouts/navigation.blade.php`: `Auth::user()->`
  senza guardia (residuo Breeze).
- `Modules/UI/resources/views/components/ui/marketing/header.blade.php`:
  "View Dashboard", "Login", "Sign Up" hard-coded in inglese.
- Il pulsante logout aveva `onclick` che replicava il submit nativo del form.
- **La route `logout` non esisteva**: `Modules/User/routes/web.php` aveva la riga
  commentata e la versione attiva stava in `web_tall.php`, che nessun provider
  carica. Ogni header con utente loggato avrebbe dato "Route [logout] not
  defined". Registrata come `POST logout` + `auth` verso `LogoutAction`
  (un logout via GET e' esposto a CSRF).
- `Modules/Cms/app/Models/Menu.php` ha un errore di sintassi (`implements
  HasRecursiveRelationshipsContract<Menu>`, riga 81) introdotto dall'agente
  `codex` (lock `phpstan-cms-menu`): rompe ogni caricamento di `Menu`. Non toccato.
- La home `/it` usa `x-layouts.guest` senza header: nessun accesso a Login o
  Registrati dalla pagina iniziale. Da decidere con il lavoro sul tema Four.
- `register_pub_theme` e' `false`: i componenti del tema Four non sono
  registrati, quindi i suoi layout (con `@vite(..., 'themes/Zero')`, tema
  sbagliato) non vengono mai usati.
- `Xot` Pest non parte in ambiente test: `pub_theme=BsItalia` ma
  `Themes/BsItalia` non esiste (`config/localhost/xra.php`).

#### Diario

- 2026-10-06: bug riprodotto dal trace utente, header corretto con `@auth/@else`.
- 2026-10-06: migliorie UX (logo contestuale, ospiti mobile, i18n, a11y).
- 2026-10-06: verifica a runtime: header da ospite e da utente, `x-layouts.app`
  da ospite (stack originale) senza errori; `GET /it` 200; PHPStan e Pint puliti
  sui file PHP toccati (`routes/web.php`, `lang/{it,en}/auth.php`).
  Chiavi nuove: `ui::auth.navigation.primary`, `ui::auth.navigation.learn_more`.


<a id="consolidation-script-0b09c5fc7c"></a>

## Script Consolidamento Documentazione UI

Fonte `consolidation-script.md`

#### File Vuoti da Eliminare

Questi file sono vuoti (0 bytes) e possono essere eliminati:

```bash
cd laravel/Modules/UI/docs

# File vuoti con underscore
rm -f advanced_form_components.md
rm -f blade_data_handling.md
rm -f naming-conventions.md
rm -f phpstan_fixes_2025.md
rm -f phpstan_fixes.md
```

#### File Duplicati da Eliminare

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
rm -f naming-conventions.md
rm -f naming_rules.md

# PHPStan
rm -f phpstan_fixes_2025.md
rm -f phpstan_fixes.md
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

#### File con Date da Spostare in Archive

```bash
mkdir -p archive

# Spostare file con date
mv dry-kiss-analysis-[DATE].md archive/dry-kiss-analysis.md 2>/dev/null
mv phpstan-level-10-cleanup-[DATE].md archive/phpstan-level-10-cleanup.md 2>/dev/null

# Consolidare file PHPStan con date
# phpstan-fixes-correzioni-gennaio.md → consolidare in phpstan-compliance.md
# phpstan-fixes.md → consolidare in phpstan-compliance.md
```

#### File con Maiuscole da Rinominare

```bash
# Verificare se METODI_DUPLICATI_ANALISI.md è diverso da metodi-duplicati-analisi.md
# Se sono identici, eliminare quello con maiuscole
if [ -f "METODI_DUPLICATI_ANALISI.md" ]; then
    if cmp -s "METODI_DUPLICATI_ANALISI.md" "metodi-duplicati-analisi.md" 2>/dev/null; then
        rm -f METODI_DUPLICATI_ANALISI.md
    else
        # Se diversi, rinominare quello con maiuscole
        mv METODI_DUPLICATI_ANALISI.md metodi-duplicati-analisi-uppercase.md

# Verificare se metodi_duplicati_analisi.md è diverso da metodi-duplicati-analisi.md
# Se sono identici, eliminare quello con maiuscole
if [ -f "metodi_duplicati_analisi.md" ]; then
    if cmp -s "metodi_duplicati_analisi.md" "metodi-duplicati-analisi.md" 2>/dev/null; then
        rm -f metodi_duplicati_analisi.md
    else
        # Se diversi, rinominare quello con maiuscole
        mv metodi_duplicati_analisi.md metodi-duplicati-analisi-uppercase.md
    fi
fi
```

#### Verifica Finale

```bash
# Verificare che non ci siano più file con underscore
find . -maxdepth 1 -type f -name "*_*.md" | grep -v README

# Verificare che non ci siano più file con date nei nomi (tranne archive/)
find . -maxdepth 1 -type f -name "*2025*.md" -o -name "*november*.md" -o -name "*gennaio*.md" -o -name "*october*.md"

# Verificare file vuoti
find . -maxdepth 1 -type f -name "*.md" -size 0
```

#### Aggiornamento Collegamenti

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


<a id="development-workflow-rules-1440f79d66"></a>

## Development Workflow Rules - UI Module

Fonte `development-workflow-rules.md`

**Date**: [DATE]
**Status**: Active
**Purpose**: Document the mandatory development workflow for UI module

#### 🚨 Mandatory Workflow Rules

##### Rule 1: Code Quality Check Cycle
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

##### Rule 2: Documentation Update Cycle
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

##### Rule 3: Git Workflow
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

##### Rule 4: Memory and Rules Update
**AFTER SUCCESSFUL PUSH**, you MUST:

1. **Update Internal Rules**
   - Update your understanding of project patterns
   - Remember new anti-patterns to avoid
   - Internalize successful solutions

2. **Update Memory**
   - Remember this workflow for future tasks
   - Store successful patterns in memory
   - Learn from mistakes and corrections

#### 📋 Checklist for Every Change

##### Before Starting
- [ ] Understand the problem thoroughly
- [ ] Study relevant documentation
- [ ] Check existing patterns in codebase

##### During Implementation
- [ ] Make minimal necessary changes
- [ ] Follow XotBase extension rules
- [ ] Maintain PHPStan level 10 compliance

##### After Implementation
- [ ] Run PHPStan analysis
- [ ] Run PHPMD analysis
- [ ] Run PHPInsights analysis
- [ ] Fix all issues found
- [ ] Re-run checks until perfect

##### Documentation Phase
- [ ] Update module docs
- [ ] Update theme docs if relevant
- [ ] Document what you learned
- [ ] Update patterns and best practices

##### Git Phase
- [ ] Stage all changes
- [ ] Commit with descriptive message
- [ ] Push to remote

##### Learning Phase
- [ ] Internalize the workflow
- [ ] Remember patterns and anti-patterns
- [ ] Update your rules and memories

#### 🎯 Quality Standards

##### PHPStan: Level Max Compliance
- Zero errors allowed
- Strict type checking
- Complete PHPDoc documentation
- No `mixed` types when avoidable

##### PHPMD: Clean Code
- No code smells
- Reasonable complexity
- Good naming conventions
- No unused code

##### PHPInsights: High Quality
- Minimum 80% quality score
- Minimum 80% architecture score
- Minimum 80% complexity score
- Minimum 80% style score

#### 📚 Related Documentation

- [Xot Philosophy](../../../xot/docs/philosophy-complete.md)
- [PSR-4 Autoloading Error Analysis](../../psr4-autoloading-error-analysis.md)
- [Development Guidelines](../../../../../../docs/development/readme.md)
- [Git Workflow](../../../../../../docs/git-conflict-resolution/readme.md)

- [Development Guidelines](../../../../../../docs/development/README.md)
- [Git Workflow](../../../../../../docs/git-conflict-resolution/README.md)

#### ⚠️ Consequences of Skipping Steps

##### Skipping Code Quality Checks
- PHPStan errors in production
- Code smells and technical debt
- Reduced maintainability
- Violation of project standards

##### Skipping Documentation
- Knowledge loss
- Difficult maintenance
- Poor onboarding for new developers
- Repeated mistakes

##### Skipping Git Workflow
- Uncommitted changes lost
- No version history
- Difficult collaboration
- No backup of work

#### 🔄 Continuous Improvement

##### After Each Successful Implementation
1. **Review what worked well**
2. **Identify areas for improvement**
3. **Update this workflow document**
4. **Share learnings with team**

##### Pattern Recognition
- Document successful patterns
- Document common anti-patterns
- Create reusable solutions
- Build knowledge base

---

**Remember**: This workflow is NOT optional. It is the foundation of quality software development in the Laraxot/PTVX ecosystem. Every change must go through this complete cycle to ensure maintainability, quality, and knowledge preservation.


<a id="00-index-f2ea291f2e"></a>

## ECC — modulo UI

Fonte `ecc/00-index.md` · stato in-progress

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "ECC — indice operativo UI"
type: index
status: in-progress
updated: 2026-11-16
module: UI
qmd: "ECC indice UI verification gates esito"
~~~

</details>

Collega le verifiche ECC al workflow PTVX (BMAD → lock → fix → PHPStan/Pest → docs).

| Controllo | Stato | Evidenza |
|---|---|---|
| Inventario statico | verificato | ../bmad/audits/ui-audit.md |
| PHPStan | 0 su tree Modules (2026-11-16) | comando in audit |
| Pest | pending | ambiente testing |
| Security review | pending | story figlie P0/P1 |
| Docs pack | aggiornato | questo indice + audit ECC |
| Inventario statico | verificato (2026-11-16) | [audit](#ui-audit-8866591d48) |
| PHPStan `Modules/UI` | 0 errori | `phpstan analyse Modules/UI` (17:07) |
| Pest | skip documentato | DB test `10.100.200.53` irraggiungibile + `TestDatabaseGuard` |
| Security review | aperto | P2-UI4: `UiBasePolicy` senza abilità (nessuna Resource oggi → nessuna esposizione) |
| Docs pack | aggiornato | audit, epics, decision-log, brainstorming, story |

Dettaglio: [ui-ecc-audit.md](#ui-ecc-audit-f24618fc8d)


<a id="ui-ecc-audit-f24618fc8d"></a>

## ECC audit operativo — UI

Fonte `ecc/ui-ecc-audit.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "ECC audit operativo — UI"
type: ecc-audit
status: review
updated: 2026-11-16
module: UI
qmd: "ECC audit UI verification security testing laravel security-review clean-code laravel-verification verification-loop tdd-workflow"
~~~

</details>

#### Contratto PTVX

ECC non sostituisce `AGENTS.md`/BMAD: ogni finding diventa story in [epics.md](../reference/raccolta-storie-e-requisiti.md#epics-b7fd8ae987), con lock,
fix alla causa, PHPStan + Pest, aggiornamento docs/QMD. Le abilità ECC sono scelte on-demand
(`ecc-ptvx-workflow`); qui è registrato **l'esito**, non la checklist vuota.

#### Esito per skill (2026-11-16)

| Skill ECC | Stato | Evidenza |
|---|---|---|
| `clean-code` (DRY/KISS, Actions-over-Services) | parziale | `ComponentService` vuoto, `PersonForm` senza consumatori, 3 file `.disabled/.fila3` |
| `security-review` (policy, accesso pannello, dati) | aperto | P2-UI4: `UiBasePolicy` senza abilità (nessuna Resource oggi → nessuna esposizione) |
| `laravel-verification` (route, policy, migration additive) | ok | 3 migration additive (`2026_07_15_*`), nessun `migrate:fresh` |
| `verification-loop` (PHPStan max + Pest) | PHPStan ok, Pest skip | PHPStan 0 errori; Pest: skip documentato: DB di test `10.100.200.53:3306` irraggiungibile (TCP chiuso) e `Xot/tests/Support/TestDatabaseGuard.php:63` rifiuta DB non `*_test`; i test con DB restano appesi al connect MySQL (timeout 150 s osservato). Nessun test contro il MySQL locale (dati sacri). |
| `tdd-workflow` (regressione sui P0) | aperto | regressione da scrivere su `UiBasePolicy::before` (utente estraneo → null) |
| `documentation-sync` | fatto | pack aggiornato: [audit](#ui-audit-8866591d48), [epics](../reference/raccolta-storie-e-requisiti.md#epics-b7fd8ae987), [decision-log](../reference/raccolta-storie-e-requisiti.md#decision-log-844831935a) |
| `context-engineering` | fatto | source-first; il perché in [purpose](#purpose-cb867c86a2) |

#### Input misurato (2026-11-16)

| Voce | N |
|---|---:|
| PHP `app/` | 133 |
| Test PHP | 87 |
| Models | 4 |
| Policy | 1 |
| Resource | 0 |
| Widget | 12 |
| Actions | 6 in `app/Actions/*.php` (11 file PHP con `Action` nel percorso) |
| Services | 5 |
| Migration | 3 |
| Lang IT | 123 |
| `->label('..')` letterali | 9 |
| `@phpstan-ignore` | 48 |

#### Finding da trasformare in story

- **P1-UI1** Dashboard `ui::admin` con dati inventati ("Unique views 192.1k", `TestWidget` ×4, `qid` 5/7/9) — `app/Filament/Pages/Dashboard.php:28-45`
- **P1-UI2** 3 test su modelli assenti (Asset/Component/Theme) con 48 `@phpstan-ignore`: copertura fantasma — `tests/Unit/Models/AssetModelTest.php:6-30`
- **P2-UI3** `PersonForm` con label inglesi letterali e nessun consumatore — `app/Filament/Components/Schema/PersonForm.php:36-76`
- **P2-UI4** `UiBasePolicy` non estende `XotBasePolicy` e non dichiara abilità: prima Resource = aperta — `app/Models/Policies/UiBasePolicy.php`

#### Anti-pattern vietati

- baseline o `@phpstan-ignore` senza motivazione; test svuotati per silenziare errori;
- `migrate:fresh`, `RefreshDatabase`, `--force` su migrate; `laravel/public` al posto di `public_html`;
- nascondere la navigazione al posto di un controllo di accesso (`canAccess`/policy);
- docs con date nel nome file;
- comportamento, schermate o numeri inventati.

#### Riferimenti

- [00-index](#00-index-f2ea291f2e) · [BMAD audit](#audit-47e20ca7c9) · [audit dettagliato](#ui-audit-8866591d48)

#### Layout Filament 5 (ECC)

Contratto document-shell: `@filamentStyles` + `@filamentScripts` + notifications
nudi nei layout UI (SSoT PTVX). Cms head/foot non applicabile qui.
Vedi [0031-filament-layout-directives.story.md](storie-concluse.md#0044-filament-layout-directives-4dfe364388).


<a id="readme-76a17c63ec"></a>

## Headroom - Modulo UI

Fonte `headroom/README.md`

Usare la configurazione Headroom comune del progetto quando si lavora su UI.

#### Comandi

```bash
headroom mcp status
headroom doctor
headroom savings
headroom perf --hours 24
```

#### Regole

- Config canonica: `../../../../../.headroom.yaml`.
- Guida root: `../../../../../docs/HEADROOM-INTEGRATION.md`.
- Non documentare comandi per-modulo non presenti nel CLI Headroom.
- Coordinare modifiche su issue #218 e discussion #219.
### UI

[![Module](https://img.shields.io/badge/Module-UI-8B0000.svg)]()
[![Laravel](https://img.shields.io/badge/Laravel-13-red?style=for-the-badge)](https://laravel.com/)](https://laravel.com/)
[![Filament](https://img.shields.io/badge/Filament-5-ffab00?style=for-the-badge)](https://filamentphp.com/)](https://filamentphp.com/)
[![PHP](https://img.shields.io/badge/PHP-8.4+-777BB4?style=for-the-badge)](https://php.net/)](https://php.net/)
[![PHP](https://img.shields.io/badge/PHP-8.4+-777BB4?style=for-the-badge)](https://php.net/)](https://phpstan.org/)
[![PSR-12](https://img.shields.io/badge/Code-PSR--12-blue?style=for-the-badge)](https://www.php-fig.org/psr/psr-12/)](https://www.php-fig.org/psr/psr-12/)
[![Architecture](https://img.shields.io/badge/Architecture-Modular-purple?style=for-the-badge)](https://martinfowler.com/articles/paradigm-shifts.html)]()
]()

> **Core module for the FixCity Platform.**

#### Perché esiste

Core module for the FixCity Platform.

#### Superpoteri

- Modular component with XotBase patterns
- Professional-grade implementation
- Integrated with FixCity Platform

#### Documentazione

| Lingua | Link |
|--------|------|
| 🇮🇹 Presentazione | Questo file (`README.md`) |
| 🇬🇧 Business card | [docs/readme-en.md](../../headroom/docs/readme-en.md) |
| 📚 Wiki tecnica | [./docs/wiki/](../../headroom/docs/) |

---

**Modulo** `UI` · **Laraxot** · **FixCity Platform** · PHPStan 10 · Filament 5


<a id="log-665bfe36f3"></a>

## UI Activity Log

Fonte `llm-wiki/log.md`

> **Module**: UI
> **Purpose**: Append-only chronological record of wiki activity
> **Created**: 2026-04-15

---

#### [2026-04-15] maintenance | Initial wiki setup
- Created: llm-wiki/ directory structure
- Created: agents-2.md (agent instructions)
- Created: index.md (content catalog)
- Created: log.md (this file)
- Directories initialized:
  - raw/{decisions,patterns,troubleshooting,articles}
  - concepts/, entities/, sources/, comparisons/
  - decisions/, troubleshooting/, _archive/, _templates/
- Commit: docs: initialize UI module wiki

---

_Log entries appended chronologically below_


<a id="on-demand-pattern-6348417de9"></a>

## On-Demand Pattern — Module **UI**

Fonte `on-demand-pattern.md`

**Fonte canonica**: [../../docs/wiki/rules/on-demand-pattern.md](../../../../docs/wiki/rules/on-demand-pattern.md)

#### Principio

Questo module segue il **pattern on-demand** per rules, skills, commands e memories:

- ✅ **Vivono solo nel wiki** — ../../docs/wiki/
- ✅ **Caricati on-demand** — via trigger map o `qmd search`
- ❌ **NON pre-caricati** — mai embeddare nei bootstrap files
- ❌ **Nessuna duplicazione** — wiki = sorgente di verità unica

#### Perché On-Demand?

1. **Contesto minimo** — Carico solo le regole pertinenti al task corrente
2. **Token efficient** — Nessun carico inutile all'avvio (~50K → ~2K token)
3. **Scalabile** — Aggiungere nuove rules non richiede modifiche ai bootstrap
4. **Manutenibile** — Una sola fonte di verità (wiki)

#### Come Funziona

##### Step-by-Step

\`\`\`bash
### 1. Identifico il trigger nel task
### 2. Consulto la trigger map globale
Read ../../docs/wiki/rules/00-TRIGGER_MAP.md

### 3. Carico on-demand la risorsa
Read docs/wiki/rules/<file>.md
### OPPURE
qmd search "<topic>"

### 4. Applico la regola/skill/command/memory
\`\`\`

##### Local vs Global

- **Locali** → Usa `docs/wiki/<type>/<file>.md` (module-specific)
- **Globali** → Usa `../../docs/wiki/<type>/<file>.md` (project-wide)

#### Struttura di Questo Module

\`\`\`
./laravel/Modules/UI/docs/
└── wiki/                    # Knowledge base locale
    ├── rules/INDEX.md      # Indice rules modulo-specifiche
    ├── skills/INDEX.md     # Indice skills modulo-specifiche
    ├── commands/INDEX.md   # Indici commands
    └── memories/INDEX.md   # Indice memories

├── rules/index.md      # Indice rules modulo-specifiche
    ├── skills/index.md     # Indice skills modulo-specifiche
    ├── commands/index.md   # Indici commands
    └── memories/index.md   # Indice memories
\`\`\`

#### Quick Reference

| Bisogno | Azione |
|---------|--------|
| Trigger map globale | `Read ../../docs/wiki/rules/00-TRIGGER_MAP.md` |
| Pattern on-demand | `Read ../../docs/wiki/rules/on-demand-pattern.md` |
| Ricerca locale | `qmd search "topic" -c ui` |
| Wiki locale | `Read ./laravel/Modules/UI/docs/wiki/index.md` |

#### Regole Critiche per Module

1. **Nessun bootstrap pesante** — Non elencare rules in AGENTS.md o CLAUDE.md
2. **Carica only what you need** — Ogni task carica max 3-5 file
3. **Mantieni la wiki aggiornata** — Dopo ogni task, aggiorna ./laravel/Modules/UI/docs/wiki/log.md
4. **Rispetta la trigger map** — Se esiste, usala; altrimenti usa qmd search

#### Riferimenti

- [Global On-Demand Pattern](../../../../docs/wiki/rules/on-demand-pattern.md)
- [LLM Wiki Operational Discipline](../../../../docs/wiki/concepts/llm-wiki-operational-discipline.md)
- [Trigger Map](../../../../docs/wiki/rules/00-TRIGGER_MAP.md)
- [Module Wiki Index](../index.md)

---
*Ultimo aggiornamento: 2026-05-11 | Pattern: on-demand via QMD*


<a id="readme-33bdae30bd"></a>

## File parcheggiati

Fonte `parcheggio/README.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "File parcheggiati — UI"
type: index
module: UI
status: active
created: 2026-12-18
updated: 2026-12-18
~~~

</details>

File con estensione finta (`.no`, `.disabled`, `.disabled2`, `.fila3`) tenuti qui al posto di `app/`,
conservando il percorso d'origine sotto `app/`. In `app/` sta solo codice che gira; il guard
(`.github/workflows/guard.yml`, passo «Nessun file di backup sotto Modules/*/app») rifiuta le
estensioni finte.

| File | Cos'e' |
|---|---|
| `app/Http/Kernel.php.no` | Classe `Modules\UI\Http\Kernel` con estensione `.no`: non caricata. |
| `app/Filament/Widgets/UserCalendarWidget.php` in tre versioni (`.fila3`, `.disabled`, `.disabled2`) | Widget calendario basato su `FullCalendarWidget`: nessuna delle versioni e' caricata. |
| `app/Actions/Panel/ApplyCalendarToPanelAction.php.disabled` | Action che applica il plugin FullCalendar a un pannello Filament, con estensione `.disabled`: non caricata. |

I due `.disabled` sono arrivati dalla sincronizzazione del 2026-12-16 (commit `9d3cc58658`) e spostati qui
il 2026-12-18 (corsia A, story 1810, voce 1206): nessuno sa dire se vadano ripresi o buttati, e cancellarli
renderebbe la domanda irrecuperabile. Chi li riconosce li riporta in `app/` come codice vero oppure li
cancella scrivendolo qui.


<a id="philosophy-dev-rules-f3f475bdc0"></a>

## UI Module Philosophy

Fonte `philosophy-dev-rules.md`

Reusable components, design system, and patterns for Filament, Folio, and Volt across all 47 modules.

#### First Principle

> **One component library, infinite uses. Filament for admin, Folio+Volt for public, DRY everywhere.**

UI components are shared, not reinvented per module. Patterns are consistent. Base classes from Xot are extended, not bypassed.

#### The Rules

##### 1. Xot-First Components, Never Filament Direct

All UI components extend Xot base classes:
```php
// Resources
class MyResource extends XotBaseResource { }

// Widgets
class MyWidget extends XotBaseChartWidget { }

// Pages
class MyPage extends XotBasePage { }
```

**Never** import Filament classes directly into resources.

**Why:** Filament upgrades change in one place (Xot). Direct Filament usage locks module to Filament version.

##### 2. Folio + Volt for Public Sites, Filament for Admin

- **Public pages**: `resources/views/pages/` (Folio routes), Volt components for interactivity
- **Admin**: Filament resources, pages, widgets in `Modules/{Mod}/app/Filament/`

No controllers in public routes. No direct `routes/web.php` entries for Folio pages.

**Why:** Folio is file-based and scales with page count. Filament is declarative and scales with resource count. Clean separation.

##### 3. Theme-Aware Styling, Not Hard-Coded Colors

Components read from `config()` or theme files:
```blade
<div class="bg-{{ config('app.theme.primary') }}">
```

**Never** hardcode Tailwind color classes.

**Why:** Multi-tenant apps have different brands. Light/dark mode switching requires theme abstraction.

##### 4. Reusable Components Over Repetition

Before writing a component:
1. Check `Modules/UI/app/Filament/Components/`
2. Check sibling modules for similar patterns
3. Extract to UI if it's used in 2+ places

**Why:** Three similar components = unmaintainable. Extract early.

##### 5. i18n for Every Label

All labels come from translation files:
```php
->label(trans('ui::button.save'))
->options(trans('ui::enum.status.*'))
```

**Never** hardcode English text in components.

**Why:** Folio sites serve global audiences. Label extraction is expensive if embedded.

##### 6. Blade Components as Fragments, Volt as Stateful

- **Blade**: Simple markup (buttons, badges, cards) — no state
- **Volt**: Complex interactivity (forms, searches, filters) — stateful

```blade
<!-- Simple: Blade component -->
<x-ui::button>Save</x-ui::button>

<!-- Complex: Volt component -->
<livewire:search-products />
```

**Why:** Volt adds request overhead. Blade components are fast. Use the right tool.

##### 7. PHPStan L10 + Strict TypeScript

All components are type-checked:
- PHP: no `any`, no mixed types
- Blade: no undefined variables
- Volt: no loose property definitions

**Why:** Typos in component props = silent failures. Type safety catches them.

#### The Zen of UI

> **See once, reuse forever. Update once, everywhere changes.**

- One button style = everywhere uses it
- One input pattern = all forms consistent
- One widget design = dashboard stays coherent
- Filament version updates = one file changes (Xot)
- Theme changes = config swap, no code changes

#### Breaking the Rules

If you think a rule is wrong:
1. **Document the exception** in your module's README
2. **Extract if repeated** — don't duplicate components
3. **Never hardcode colors or text** — always use config/i18n
4. **Never use Filament directly** — extend Xot base
5. **Notify UI maintainers** if a pattern should be core

#### See Also

- `architecture.md` — component organization and Filament patterns
- `testing.md` — component testing strategies

- `architecture-2.md` — component organization and Filament patterns
- `TESTING.md` — component testing strategies

- `architecture.md` — component organization and Filament patterns
- `testing.md` — component testing strategies
- `docs/filament-patterns.md` — Filament resource best practices
- `docs/folio-volt-integration.md` — Folio+Volt workflow
- `docs/theme-system.md` — multi-tenant theming
- `docs/i18n-in-components.md` — translation integration


<a id="ponytail-audit-over-engineering-cb9eb677f6"></a>

## Ponytail audit — UI (over-engineering)

Fonte `ponytail-audit-over-engineering.md`

**Ultimo run:** 2026-07-01  
**Modulo:** design system, componenti Filament/Blade condivisi.  
**Hub:** [../../../../docs/audit/ponytail-audit.md](../../../../../../docs/qualita/audit/ponytail-audit.md)  
**Remediation:** [../../../../docs/project/ponytail-audit-remediation.md](../../../../../../docs/progetto/project/ponytail-audit-remediation.md)
**GitHub monorepo:** [Issue #221](https://github.com/laraxot/base_predict_fila5/issues/221) · [Discussion #222](https://github.com/laraxot/base_predict_fila5/discussions/222) · [Discussion #228](https://github.com/laraxot/base_predict_fila5/discussions/228)

#### Findings

| # | Tag | Cosa | Sostituzione | Path | Stato |
|---|-----|------|--------------|------|-------|
| UI0 | `delete` | Layer Map/Geocoding speculativo (contratto + `Null*` senza wiring) | Geo module quando serve | `app/Contracts/`, `app/Services/Map/` | ✅ 2026-07-01 |
| UI1 | `delete` | `Config/` maiuscolo + `Config.bak/` (duplicato di `config/`) | Solo `config/` | `Config/`, `Config.bak/` | ✅ 2026-07-01 |
| UI2 | `delete` | `docs/archive/` (~144 file duplicati sessione) | Solo `docs/wiki/` | `docs/archive/` | ✅ 2026-07-01 |
| UI3 | `delete` | ~26 stub `.md` / `.txt` in root + mirror `_docs/`, `docs/root-*` | `docs/wiki/` + indici | root `Modules/UI/*`, `_docs/` | ✅ 2026-07-01 |

#### Collegamenti

- [wiki/concepts/ponytail-audit.md](../concepts/ponytail-audit.md)
- [00-INDEX.md](../../00-INDEX.md)

- [00-index.md](../../00-index.md)


<a id="00-index-f489bcc7b9"></a>

## 📚 **Indice Documentazione Modulo UI**

Fonte `wiki/00-index.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "ui wiki 00 index md"
title: "UI — indice della documentazione"
description: "Documentazione del modulo UI: componenti di interfaccia condivisi."
module: UI
tags: [ui, documentazione, modulo, laraxot]
status: active
repository: https://github.com/laraxot/module_ui_fila5
related:
  - ./00-index.md
  - ./index.md
  - ../../../../docs/wiki/audits/docs-redundancy-audit.md
issues: https://github.com/laraxot/module_ui_fila5/issues
discussions: https://github.com/laraxot/module_ui_fila5/discussions
~~~

</details>

**Last Update**: 31 Gennaio 2026
**Status**: ✅ PHPStan Level 10 Compliant
**Module Version**: 2.3.0

#### 🎯 **Lettura Essenziale**
1. [README.md](../README.md) - Design System e overview componenti.
2. [roadmap.md](../reference/raccolta-storie-e-requisiti.md#roadmap-51abe96bc4) - Evoluzione 2026: Tailwind v4 e Flux UI integration.
3. [../philosophy-2.md](../../philosophy-2.md) - "La Bellezza è Funzionale": filosofia del design in Laraxot.

#### 🏗️ **Core Design System**
- 🎨 **[Layouts & Themes](../layouts-and-themes.md)** - Gestione dei temi per tenant e dark mode.
- 📐 **[Architecture Rules](../../architecture-2.md)** - Regole per la creazione di nuovi componenti UI.
- 🖋️ **[Icon System](../../icons/icon-system.md)** - Integrazione di Blade Icons e set personalizzati.

#### 🧱 **Componenti & Widget**
- 🧩 **[Blade Components](../blade-components.md)** - Libreria di componenti atomici riutilizzabili.
- ⚡ **[Filament Components](../../archive/filament-components-usage.md)** - Custom columns, fields e widgets per l'Admin Panel.
- 📍 **[Location Selector](../filament-components-location-studio.md)** - Componente avanzato per la selezione geografica.

#### 🛠️ **Integrazioni Tecniche**
- 🏗️ **[Tailwind v4 Upgrade](../filament-v4-theme-upgrade.md)** - Guida alla migrazione verso l'ultima versione di Tailwind.
- 🛣️ **[Folio & Volt Themes](../../archive/struttura-themes-folio.md)** - Gestione dei temi nelle pagine Folio.
- 🧪 **[Table Layout Enum](../table-layout-enum-complete-guide.md)** - Standardizzazione dei layout tabelle.

#### 🧪 **Qualità e Sviluppo**
- ✅ **[PHPStan Analysis](../phpstan-level-10-cleanup.md)** - Report di conformità Level 10.
- 🔬 **[Testing UI](../concepts/testing.md)** - Test di regressione visuale e componenti.

#### 🧹 **Manutenzione**
- 🗑️ **[Cleanup Plan](prodotto-e-roadmap.md#consolidation-plan-0ba1b7d8e3)** - Strategia per ridurre i 280+ file di documentazione.

#### 📦 **Pacchetti Composer**
- [Riferimento composer packages](../../../../../bashscripts/ai/wiki/memories/composer-packages-reference.md)
- `owenvoke/blade-fontawesome` - Icone FontAwesome

#### 🔗 **Moduli Correlati**
- [Xot](../../../Xot/docs/README.md) - Base framework per i widget.
- [Cms](../../../Cms/docs/README.md) - Layout dei contenuti e blocchi.

---
*Documentazione conforme agli standard Laraxot - DRY + KISS + SOLID*

---

<!-- Merged from 00-index.md, which collided with this file on case-insensitive filesystems. -->

### 🧩 UI Components - Documentation Index

**Path**: `Modules/UI/docs/`  
**Modulo**: @Modules/UI  
**Last Updated**: 2026-03-26  
**Status**: ✅ IN PROGRESS

---

#### 🎯 Scopo

Componenti UI riutilizzabili per tutti i temi e moduli.

**Principi**:
- **Reusable**: Scrivi una volta, usa ovunque
- **Composable**: Componenti piccoli → componibili → potenti
- **Accessible**: WCAG 2.2 AA compliant
- **Themeable**: Personalizzabile dal tema

---

#### 📦 Componenti

##### Blade Components

| Componente | File | Descrizione | Status |
|------------|------|-------------|--------|
| Testimonials | `testimonials.blade.php` | Componente testimonials riutilizzabile | ✅ TODO |
| Stats Card | `stats-card.blade.php` | Card per statistiche | ⏳ TODO |
| Feature Card | `feature-card.blade.php` | Card per features | ⏳ TODO |
| Pricing Card | `pricing-card.blade.php` | Card per pricing | ⏳ TODO |

---

#### 🧩 Testimonials Component

##### Usage

```blade
{{-- Basic Usage --}}
<x-ui::testimonials 
    :items="$testimonials"
    title="Cosa dicono i nostri utenti"
    subtitle="Migliaia di utenti soddisfatti"
/>

{{-- Advanced Usage --}}
<x-ui::testimonials 
    :items="[
        [
            'name' => 'Mario Rossi',
            'role' => 'Trader Professionista',
            'avatar' => 'https://example.com/avatar.jpg',
            'content' => 'Questa piattaforma ha cambiato il mio modo di fare trading.',
            'rating' => 5,
        ],
        // ...
    ]"
    title="Dicono di noi"
    subtitle="Le recensioni dei nostri utenti"
    columns="3"
    autoplay="true"
    autoplay-speed="5000"
/>
```

##### Props

| Prop | Type | Default | Description |
|------|------|---------|-------------|
| `items` | array | `[]` | Array di testimonials |
| `title` | string | `''` | Titolo sezione |
| `subtitle` | string | `''` | Sottotitolo sezione |
| `columns` | string | `'3'` | Colonne (1, 2, 3, 4) |
| `autoplay` | bool | `false` | Autoplay carousel |
| `autoplay-speed` | int | `5000` | Velocità autoplay (ms) |
| `showRating` | bool | `true` | Mostra rating stelle |
| `rounded` | string | `'full'` | Avatar rounded (none, sm, md, lg, full) |

##### Item Structure

```php
[
    'name' => 'Mario Rossi',           // Nome utente
    'role' => 'Trader',                // Ruolo (opzionale)
    'avatar' => 'url...',              // URL avatar (opzionale)
    'content' => 'Testimonial...',     // Contenuto
    'rating' => 5,                     // Rating 1-5 (opzionale)
]
```

---

#### 🔗 Link Bidirezionali

##### Da Questo Indice

| Da | A | Tipo |
|----|---|------|
| Testimonials Component | [Theme Customization](../../../Themes/TwentyOne/docs/components/testimonials.md) | Integration |
| Testimonials Component | [Predict Homepage](../../Modules/<nome modulo>/docs/02-frontend/00-index.md) | Consumer |
| Testimonials Component | [forecast Homepage](../../../Modules/Domain/docs/02-frontend/00-index.md) | Consumer |

##### Verso Questo Indice

| Da | A | Tipo |
|----|---|------|
| [Theme Index](../../../Themes/TwentyOne/docs/00-index.md) | UI Components | Dependency |
| [Predict Module Index](../../Modules/<nome modulo>/docs/00-index.md) | UI Components | Reference |
| [forecast Module Index](../../../Modules/Domain/docs/00-index.md) | UI Components | Reference |

---

#### 📚 Riferimenti

##### Interni
- [Maintainable CSS - Semantics](https://maintainablecss.com/chapters/semantics/)
- [WCAG 2.2 Guidelines](https://www.w3.org/WAI/WCAG22/quickref/)

##### Esterni
- [Laravel Blade Components](https://laravel.com/docs/blade#components)
- [Alpine.js](https://alpinejs.dev/start-here)

---

**Maintained By**: AI Agents Team  
**Review Cycle**: Every sprint  
**Next Review**: 2026-04-02
---
#### Contenuto assorbito da `00-index.md`
### 🧩 UI Components - Documentation Index
**Path**: `Modules/UI/docs/`  
**Modulo**: @Modules/UI  
**Last Updated**: 2026-03-26  
**Status**: ✅ IN PROGRESS
#### 🎯 Scopo
Componenti UI riutilizzabili per tutti i temi e moduli.
**Principi**:
- **Reusable**: Scrivi una volta, usa ovunque
- **Composable**: Componenti piccoli → componibili → potenti
- **Accessible**: WCAG 2.2 AA compliant
- **Themeable**: Personalizzabile dal tema
#### 📦 Componenti
##### Blade Components
| Componente | File | Descrizione | Status |
|------------|------|-------------|--------|
| Testimonials | `testimonials.blade.php` | Componente testimonials riutilizzabile | ✅ TODO |
| Stats Card | `stats-card.blade.php` | Card per statistiche | ⏳ TODO |
| Feature Card | `feature-card.blade.php` | Card per features | ⏳ TODO |
| Pricing Card | `pricing-card.blade.php` | Card per pricing | ⏳ TODO |
#### 🧩 Testimonials Component
##### Usage
```blade
{{-- Basic Usage --}}
<x-ui::testimonials 
    :items="$testimonials"
    title="Cosa dicono i nostri utenti"
    subtitle="Migliaia di utenti soddisfatti"
/>
{{-- Advanced Usage --}}
    :items="[
        [
            'name' => 'Mario Rossi',
            'role' => 'Trader Professionista',
            'avatar' => 'https://example.com/avatar.jpg',
            'content' => 'Questa piattaforma ha cambiato il mio modo di fare trading.',
            'rating' => 5,
        ],
        // ...
    ]"
    title="Dicono di noi"
    subtitle="Le recensioni dei nostri utenti"
    columns="3"
    autoplay="true"
    autoplay-speed="5000"
```
##### Props
| Prop | Type | Default | Description |
|------|------|---------|-------------|
| `items` | array | `[]` | Array di testimonials |
| `title` | string | `''` | Titolo sezione |
| `subtitle` | string | `''` | Sottotitolo sezione |
| `columns` | string | `'3'` | Colonne (1, 2, 3, 4) |
| `autoplay` | bool | `false` | Autoplay carousel |
| `autoplay-speed` | int | `5000` | Velocità autoplay (ms) |
| `showRating` | bool | `true` | Mostra rating stelle |
| `rounded` | string | `'full'` | Avatar rounded (none, sm, md, lg, full) |
##### Item Structure
```php
    'name' => 'Mario Rossi',           // Nome utente
    'role' => 'Trader',                // Ruolo (opzionale)
    'avatar' => 'url...',              // URL avatar (opzionale)
    'content' => 'Testimonial...',     // Contenuto
    'rating' => 5,                     // Rating 1-5 (opzionale)
]
## 🔗 Link Bidirezionali
### Da Questo Indice
| Da | A | Tipo |
|----|---|------|
| Testimonials Component | [Theme Customization](../../Themes/TwentyOne/docs/components/testimonials.md) | Integration |
| Testimonials Component | [Predict Homepage](../../Modules/Predict/docs/02-frontend/00-index.md) | Consumer |
### Verso Questo Indice
| [Theme Index](../../Themes/TwentyOne/docs/00-index.md) | UI Components | Dependency |
| [Predict Module Index](../../Modules/Predict/docs/00-index.md) | UI Components | Reference |
## 📚 Riferimenti
### Interni
- [Maintainable CSS - Semantics](https://maintainablecss.com/chapters/semantics/)
- [WCAG 2.2 Guidelines](https://www.w3.org/WAI/WCAG22/quickref/)
### Esterni
- [Laravel Blade Components](https://laravel.com/docs/blade#components)
- [Alpine.js](https://alpinejs.dev/start-here)
**Maintained By**: AI Agents Team  
**Review Cycle**: Every sprint  
**Next Review**: 2026-04-02
```


<a id="context-compression-925595254e"></a>

## Context Compression Setup

Fonte `wiki/context-compression.md`

#### Panoramica
Il sistema di compressione del contesto ora usa il setup reale del progetto:

- `qmd` per retrieval mirato
- `@ooples/token-optimizer-mcp` per comprimere e cache-izzare output MCP e tool payload ripetitivi

Questo sostituisce la precedente nota speculativa con una configurazione effettivamente installata.

#### Configurazione Reale

- config condivisa: `/.mcp.json`
- config compatibilita': `/.claude/mcp_servers.json`
- config Kilo progetto: `/.kilo/kilo.jsonc`
- ignore Kilo progetto: `/.kilocodeignore`
- cache locale: `/.claude/token-optimizer-cache`
- installazione package: `bashscripts/mcp/package.json`

#### Strumenti Utilizzati

##### 1. QMD per Ricerca Semantica
- **Strumento**: `mcp__plugin_qmd_qmd__query`
- **Scopo**: Comprimere documenti lunghi in query semantiche concise
- **Configurazione**: 
  ```json
  {
    "searches": [
      {"type": "lex", "query": "keyword1 keyword2"},
      {"type": "vec", "query": "domanda naturale"}
    ],
    "limit": 5,
    "intent": "specific area"
  }
  ```

##### 2. MCP Token Optimizer
- **Strumento**: `token-optimizer`
- **Scopo**: comprimere output voluminosi, ridurre repeated context, spostare contenuti pesanti in cache locale

##### 3. Bash per Scripting
- **Strumento**: `Bash`
- **Scopo**: Automatizzare processi di compressione

#### Note Operative

##### script/compress-context.sh
```bash
#!/bin/bash
# Script di compressione contesto per Claude Code

# Comprimere documenti usando QMD
qmd query "$1" -c wiki --limit 3 > compressed_result.md

# Estrai keyword principali
qmd search "$1" -c fixcity-docs | head -5 > keywords.txt

# Genera sommario
qmd multi-get $(qmd search "$1" -c main_docs | head -10) | awk '/^# / {print; getline; print; print ""}' > summary-2.md
```

##### script/compress-prompt.py
```python
#!/usr/bin/env python3
import json
import re

def compress_prompt(prompt, max_tokens=4000):
    """Comprime un mantenendo informazioni essenziali"""
    
    # Estrai e rimuovi codice non essenziale
    code_blocks = re.findall(r'```(?:\w+)?\n(.*?)\n```', prompt, re.DOTALL)
    
    # Estrai istruzioni chiave
    instructions = re.findall(r'#([^#]+)', prompt)
    
    # Comprimi mantenendo struttura
    compressed = {
        "instructions": instructions[:5],  # Prime 5 istruzioni
        "code_blocks": code_blocks[:3],   # Prime 3 code blocks
        "essential_context": extract_essential_context(prompt)
    }
    
    return json.dumps(compressed, indent=2)

def extract_essential_context(text):
    """Estrae contesto essenziale"""
    lines = text.split('\n')
    essential = []
    
    for line in lines:
        if any(keyword in line.lower() for keyword in ['import', 'use', 'require', 'config']):
            essential.append(line)
    
    return essential[:10]  # Prime 10 linee essenziali
```

Claude Code deve rileggere la config MCP dopo il riavvio del client.

Kilo Code deve invece:

- partire da `AGENTS.md` come unica istruzione extra di progetto
- usare `compaction.auto`, `compaction.prune`, `compaction.reserved`
- limitare gli MCP a `qmd` e `token-optimizer`
- ignorare `.agents`, `.kilo`, `.opencode` e cartelle runtime equivalenti
- lasciare `managedIndexingEnabled=false` finche' non esiste una scelta esplicita tra local indexing e cloud indexing
- se serve local indexing, il repo ha gia' `nomic-embed-text` e Qdrant locale con bootstrap script dedicato
- l'ultimo binding di Kilo verso embeddings e vector store va comunque verificato nel client Kilo in esecuzione

#### Utilizzo

##### Query Compressa
```bash
# Comprimere prima di inviare
qmd query "come configurare un form in Filament" -c wiki --limit 3

# Usare risultati nella sessione
mcp__plugin_qmd_qmd__get "compressed_result.md"
```

##### Compressione Automatica
La compressione automatica dipende dal server MCP configurato, non da una variabile shell locale.

#### Monitoraggio

Controlli minimi:

```bash
node -v
npm view @ooples/token-optimizer-mcp version
claude mcp list
claude mcp get token-optimizer
```

#### Best Practices

1. **Wiki first**: leggere `docs/wiki/` prima dei raw docs
2. **QMD first**: preferire retrieval mirato a full-read massivi
3. **Tool compression**: lasciare al token optimizer gli output voluminosi e ripetitivi
4. **Persistenza**: riportare risultati durevoli nel wiki locale

#### Troubleshooting

##### Errori Comuni
- **Compressione eccessiva**: Aumentare `max_context_ratio`
- **Perdita di informazioni**: Aggiungere keyword specifiche
- **Performance**: Ottimizzare query con `limit` appropriato

##### Log di Debug

Verificare:

- eseguibilita' del binario `token-optimizer-mcp`
- correttezza di `/.mcp.json`
- correttezza di `/.claude/mcp_servers.json`

#### Prossimi Passi

1. usare il server su workload reali Claude Code
2. osservare se diminuiscono i read massivi di raw docs
3. continuare la riduzione dei file contesto troppo verbosi
4. per Kilo, valutare Codebase Indexing solo dopo che i path rumorosi sono esclusi

#### Riferimenti

- `../../../../../docs/ai/claude/context-compression-mcp.md`
- `../../../../../docs/wiki/sources/context-compression-mcp-setup.md`


<a id="integrazioni-valutate-b5bf40aa61"></a>

## Integrazioni valutate per il modulo UI

Fonte `wiki/integrazioni-valutate.md`

#### Che cos'e' questo elenco

Erano **26 file `.txt` da una riga** in `docs/wiki/_integration/`, uno per
argomento, ciascuno contenente solo l'indirizzo di un pacchetto. Separati non
si trovavano e non si leggevano: nessuno apre ventisei file per sapere quali
pacchetti sono stati guardati.

Sono appunti di valutazione, non decisioni: la presenza di un pacchetto qui
**non** significa che sia installato o scelto. Per quello che il progetto usa
davvero vale `composer.json`.

| Argomento | Riferimenti |
|---|---|
| Api | `-------------------------------------------------------------------------------------------------` <br> `Render HTTP JSON Responses for API-based Projects in Laravel` <br> <https://codebrisk.com/blog/render-http-json-responses-for-api-based-projects-in-laravel> <br> `composer require kennedy-osaze/laravel-api-response` <br> `---------------------------------------------------------------------------------------------` |
| Blocks | <https://github.com/whitecube/nova-flexible-content> <br> <https://filamentphp.com/plugins/statik-flexible-content-blocks> <br> <https://tailblocks.cc/> <br> <https://tailwindcomponents.com/> <br> <https://flowbite.com/docs/getting-started/introduction/> <br> <https://merakiui.com/> <br> <https://tailwindui.com/> <br> <https://www.tailwindtoolbox.com/> <br> <https://tw-elements.com/docs/standard/navigation/navbar/> <br> <https://freefrontend.com/tailwind-navbars/> <br> <https://preline.co/docs/mega-menu.html> |
| Carousel Slider | <https://www.embla-carousel.com/examples/predefined/> <br> <https://tw-elements.com/docs/standard/components/carousel/> <br> <https://keen-slider.io/examples> <br> <https://thefullstack.network/u/MananTank/project/blaze-slider-the-fastest-slider-library> |
| Chunk | <https://github.com/owainjones74/filament-chunked-file-uploads/tree/main> |
| Ci | `---------------------------------------------------------------------------------------------------` <br> `Automatic Code formatting for Apps with Laravel Code Style` <br> <https://codebrisk.com/blog/automatic-code-formatting-for-apps-with-laravel-code-style> <br> `composer require jubeki/laravel-code-style --dev` <br> `---------------------------------------------------------------------------------------------------` <br> `Control the Complexity of Php Methods by Checking Arguments` <br> <https://codebrisk.com/blog/control-the-complexity-of-php-methods-by-checking-arguments> <br> `composer require degraciamathieu/php-arguments-detector --dev` <br> `------------------------------------------------------------------------------------------------------` |
| Custom Firm Fields | <https://github.com/tanthammar/filament-extras> <br> `//--- with nested ?` <br> <https://github.com/saade/filament-extra> <br> <https://laracasts.com/discuss/channels/livewire/laravel-filament-custom-field-call-function> |
| Custom Theme | <https://blog.jpat.dev/build-custom-components-inside-a-filament-v3-panel-with-livewire-and-tailwindcss> <br> `php artisan make:filament-theme admin` <br> `add resources/css/filament/admin/theme.css entry to vite.config.js` <br> `in app/Providers/Filament/AdminPanelProvider.php` <br> `->viteTheme('resources/css/filament/admin/theme.css')` |
| Eav | <https://github.com/yemenpoint/filament-custom-fields> |
| Effetcts | <https://mridul2820.github.io/css-js/> <br> <https://github.com/Mridul2820/css-js> <br> <https://www.mridul.tech/projects/3d-responsive-flip-card-effect> <br> <https://codepen.io/eshnil/pen/NWRwyvb> <br> <https://codebase-frontend-library.github.io/codebase-5/docs/7-alpinejs-components/animations/> <br> `Aceternity` <br> <https://ui.aceternity.com/components/typewriter-effect> <br> `Motion` |
| Filament | <https://github.com/savannabits/filament-signature-pad> <br> <https://github.com/bezhanSalleh/filament-exceptions?tab=readme-ov-file> <br> <https://github.com/shuvroroy/filament-spatie-laravel-health> <br> `--- Select Tree ---` <br> <https://filamentphp.com/plugins/saade-adjacency-list> <br> <https://filamentphp.com/plugins/codewithdennis-select-tree> <br> <https://github.com/beholdr/filament-trilist> |
| Flip Cards | <https://github.com/Mridul2820/css-js/tree/master/CSS-Projects/3d-responsive-flip-card-effect> <br> <https://codepen.io/desandro/pen/LmWozd> <br> <https://codepen.io/riizkyyrmdnn/pen/dyaKgxJ> <br> <https://dev.to/adetutu/how-to-design-a-css-card-flip-animation-creating-flipping-cards-on-hover-5ha6> <br> <https://www.smashingmagazine.com/2020/02/magic-flip-cards-common-sizing-problem/> <br> <https://helpcenter.flourish.studio/hc/en-us/articles/8761537838095-How-to-create-flip-cards-with-custom-HTML> |
| Global Search | <https://github.com/spatie/laravel-searchable> |
| Links | `---------------------------------------------------------------------------------------------------` <br> `Laravel URL Redirects with Optional Protected Url Passwords` <br> <https://codebrisk.com/blog/laravel-url-redirects-with-optional-protected-url-passwords> <br> `composer require yorcreative/laravel-urlshortener` <br> `---------------------------------------------------------------------------------------------------` |
| Media | <https://naxon.dev/blog/laravel-media-library-load-only-1st-picture-efficiently> <br> <https://www.answeroverflow.com/m/1158821463168659496> |
| Megamenu | <https://www.tailwindtoolbox.com/components/megamenu> <br> <https://tw-elements.com/docs/standard/navigation/mega-menu/> <br> <https://flowbite.com/docs/components/mega-menu/> <br> <https://kopi.dev/tailwind/navbar-responsive-mega-menu-using-tailwind-ui/> <br> <https://medium.com/themesberg-blog/how-to-build-a-mega-menu-with-tailwind-css-and-flowbite-8fd7143daad2> |
| Navbar | <https://tw-elements.com/docs/standard/navigation/navbar/> <br> <https://flowbite.com/docs/components/navbar/> <br> <https://tailwindflex.com/tag/navbar> <br> <https://freefrontend.com/tailwind-navbars/> |
| Page Builder | <https://medium.com/landing-page-tips/5-best-drag-drop-tailwind-css-page-builders-9c251758d891> |
| Qrcode | <https://github.com/tecnickcom/TCPDF> <br> `simplesoftwareio/simple-qrcode` <br> <https://laravel-news.com/package/simplesoftwareio-simple-qrcode> <br> <https://github.com/giauphan/laravel-qr-code> |
| Ratings | `-------------------------------------------------------------------------------------------------` <br> `Add Ratings and Reviews for Laravel's Eloquent Models` <br> <https://codebrisk.com/blog/add-ratings-and-reviews-for-laravel-s-eloquent-models> <br> `composer require mtvs/laravel-reviews` <br> <https://github.com/mtvs/eloquent-aggregate-rating> <br> `-------------------------------------------------------------------------------------------------` |
| Tailwind Themes | <https://dev.to/mariann93502220/30-free-tailwind-css-templates-to-kick-start-your-next-project-3igo> <br> <https://merakiui.com/> |
| Theme | <https://dev.to/themesberg/how-to-build-a-blog-template-with-tailwind-css-and-flowbite-5e4n> <br> <https://tailwindcomponents.com/component/social-media-layout> <br> <https://tailwindcomponents.com/component/tailwind-css-sigup-form> <br> <https://tailwindcomponents.com/component/blog-page> <br> <https://tailwindcomponents.com/component/blog-homepage> <br> <https://tailwindcomponents.com/component/free-tailwind-css-blogs-component> <br> `---- repo` <br> <https://github.com/ixartz/Astro-boilerplate> <br> <https://github.com/abhinavs/cookie> <br> <https://github.com/reeseschultz/11r> <br> <https://github.com/timlrx/tailwind-nextjs-starter-blog> <br> <https://github.com/shenlu89/jekyll-tailwindcss-starter> <br> `--- paid` <br> <https://web3templates.com/templates/stablo-minimal-blog-website-template> <br> <https://uideck.com/templates/clarity-tailwind-blog/> |
| Ubuntu | `sudo apt-get install jpegoptim` <br> `sudo apt-get install optipng` <br> `sudo apt-get install pngquant // For PNG Image` <br> `sudo npm install -g svgo` <br> `sudo apt-get install gifsicle` <br> `sudo apt-get install webp` <br> `sudo apt-get install libavif-bin # minimum 0.9.3` |
| Widgets | <https://ahmedash.dev/blog/laravel-core-bits/volt-live-users-stats/> |

#### Come si aggiunge una voce

Una riga in questa tabella, non un file nuovo. E se un pacchetto viene
**scelto**, la riga non basta: va scritto in un documento che dica perche' e
come si usa, con il collegamento a `composer.json`. Un indirizzo da solo
racconta che qualcuno ha guardato qualcosa, non cosa ha deciso.


<a id="purpose-cb867c86a2"></a>

## Topic purpose

Fonte `wiki/topics/purpose.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic purpose"
type: digest
status: active
qmd: "digest ceiling 100 purpose"
~~~

</details>

Sintesi automatica di 3 documenti (chiave `purpose`).

#### UI — perche' esiste

_Fonte: `bmad/purpose.md`_

### UI — perche' esiste

#### Lo scopo in una frase

**UI e' il vocabolario visivo condiviso: fa si' che la stessa cosa abbia lo stesso
aspetto e lo stesso comportamento in tutti i moduli, senza che nessuno debba
ricordarselo.**

#### L'evidenza

- **Zero Resource, 11 Widget, 107 file PHP.** Non ha dominio: e' composto di pezzi che
  altri usano.
- 779 documenti in `docs/`: e' il quarto modulo per volume documentale. Sproporzionato
  rispetto al codice, e il segnale che qui si e' discusso molto.

#### Perche' un modulo separato, e non "componenti nel tema"

Il tema decide **come appare** questo progetto. UI decide **cosa esiste** come mattone.
La distinzione conta:

- Un componente in UI e' riusabile in un altro progetto dell'ecosistema.
- Un componente nel tema e' legato a questo progetto.

Se un pezzo generico finisce nel tema, il progetto successivo lo riscrive. Se un pezzo
specifico finisce in UI, lo importa chi non lo vuole. **Il confine e' la riusabilita',
non la comodita' del momento.**

#### Il criterio per estrarre un componente

#### UI: scopo del modulo

_Fonte: `purpose.md`_

### UI: scopo del modulo

#### Lo scopo in una frase **UI e' il vocabolario visivo condiviso: fa si' che la stessa cosa abbia lo stesso aspetto e lo stesso comportamento in tutti i moduli, senza che nessuno debba

#### Confini

Verificare sul codice: dipendenze verso Xot/User/Ptv/Sigma secondo la regola
«i verticali dipendono da base e framework, la base non dipende dai verticali».

#### Riferimenti

- [Audit BMAD](../topics/bmad/audit.md)
- [Piano di miglioramento](../topics/bmad/piano-miglioramento.md)
- [ECC](#ui-ecc-audit-f24618fc8d)

#### UI — perche' esiste

_Fonte: `wiki/purpose.md`_

### UI — perche' esiste

#### Lo scopo in una frase

**UI e' il vocabolario visivo condiviso: fa si' che la stessa cosa abbia lo stesso
aspetto e lo stesso comportamento in tutti i moduli, senza che nessuno debba
ricordarselo.**

#### L'evidenza

- **Zero Resource, 11 Widget, 107 file PHP.** Non ha dominio: e' composto di pezzi che
  altri usano.
- 779 documenti in `docs/`: e' il quarto modulo per volume documentale. Sproporzionato
  rispetto al codice, e il segnale che qui si e' discusso molto.

#### Perche' un modulo separato, e non "componenti nel tema"

Il tema decide **come appare** questo progetto. UI decide **cosa esiste** come mattone.
La distinzione conta:

- Un componente in UI e' riusabile in un altro progetto dell'ecosistema.
- Un componente nel tema e' legato a questo progetto.

Se un pezzo generico finisce nel tema, il progetto successivo lo riscrive. Se un pezzo
specifico finisce in UI, lo importa chi non lo vuole. **Il confine e' la riusabilita',
non la comodita' del momento.**

#### Il criterio per estrarre un componente
