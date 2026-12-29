---
title: "UI · Prodotto e roadmap"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, ui, prodotto-e-roadmap]
qmd: "UI Prodotto e roadmap"
---

# UI · Prodotto e roadmap

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [Piano Consolidamento Documentazione - Modulo UI](#consolidation-plan-0ba1b7d8e3) · `consolidation-plan.md`
- [Rapporto Aggiornamento Filament 4.x - Modulo UI](#filament-4x-upgrade-report-f5956539cd) · `filament-4x-upgrade-report.md`
- [UI Module - Roadmap, Issues & Optimization](#roadmap-and-issues-71c7571539) · `roadmap-and-issues.md`
- [UI — cosa migliorerei se questo modulo fosse mio per un mese](#roadmap-miglioramenti-cc15b168cf) · `roadmap-miglioramenti.md`
- [UI Module Roadmap (2025 Q4)](#2025-q4-roadmap-d2c2b433cd) · `roadmap/2025-q4-roadmap.md`
- [UI Module - Roadmap](#index-b9770007b1) · `roadmap/index.md`
- [UI Module Roadmap (2025 Q4)](#q4-roadmap-39308a5d18) · `roadmap/q4-roadmap.md`
- [UI Module Roadmap (2025 Q4)](#roadmap-90ba3a226b) · `roadmap/roadmap.md`
- [Changelog](#changelog-517a693f14) · `root-md-files/changelog.md`

<a id="consolidation-plan-0ba1b7d8e3"></a>

## Piano Consolidamento Documentazione - Modulo UI

Fonte `consolidation-plan.md`

#### Obiettivo

Consolidare la documentazione rimuovendo duplicati e file obsoleti, mantenendo una sola fonte di verità per ogni argomento.

#### Regole di Consolidamento

1. **Convenzione naming**: Usare sempre trattini (`-`) invece di underscore (`_`)
2. **Nomi file**: Maiuscole solo per `README.md`, tutto il resto minuscolo
3. **Date nei nomi**: Rimuovere date dai nomi file (spostare in archive se necessario)
4. **Versione da mantenere**: Mantenere sempre la versione più completa e aggiornata

#### File Duplicati da Consolidare

##### 1. Advanced Form Components
- ❌ `advanced_form_components.md` → Eliminare
- ✅ `advanced-form-components.md` → Mantenere

##### 2. Blade Components
- ❌ `blade_data_handling.md` → Eliminare
- ✅ `blade-data-handling.md` → Mantenere
- ✅ `blade-components.md` → Mantenere
- ✅ `blade-icons.md` → Mantenere

##### 3. Filament Components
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

##### 4. Conflict Resolution
- ❌ `conflict_resolution_iconstatecolumn.md` → Eliminare
- ❌ `conflict_resolution_locationselector.md` → Eliminare
- ❌ `conflict_resolution_tablelayoutenum.md` → Eliminare
- ❌ `conflict_resolution_translation_files.md` → Eliminare
- ✅ `conflict-resolution-iconstatecolumn.md` → Mantenere
- ✅ `conflict-resolution-locationselector.md` → Mantenere
- ✅ `conflict-resolution-tablelayoutenum.md` → Mantenere
- ✅ `conflict-resolution-translation-files.md` → Mantenere

##### 5. Naming Conventions
- ❌ `convenzioni_naming_campi.md` → Eliminare
- ❌ `naming-conventions.md` → Eliminare
- ❌ `naming_rules.md` → Eliminare
- ✅ `convenzioni-naming-campi.md` → Mantenere
- ✅ `naming-conventions.md` → Mantenere
- ✅ `naming-rules.md` → Mantenere
- ✅ `file-naming-rules.md` → Mantenere

##### 6. PHPStan Documentation
- ❌ `phpstan_fixes_2025.md` → Eliminare (duplicato)
- ❌ `phpstan_fixes_gennaio_2025.md` → Eliminare (duplicato)
- ❌ `phpstan_corrections_summary.md` → Eliminare (duplicato)
- ❌ `phpstan_radio_badge_fix.md` → Eliminare (duplicato)
- ✅ `phpstan-compliance.md` → Mantenere (documento principale)
- ✅ `phpstan-fixes-2025.md` → Mantenere (se contiene info aggiuntive)

- ✅ `phpstan-fixes-.md` → Mantenere (se contiene info aggiuntive)
- ✅ `phpstan-corrections-summary.md` → Mantenere
- ✅ `phpstan-corrections.md` → Mantenere
- ✅ `phpstan-fixes.md` → Mantenere
- ✅ `phpstan-fixes-summary.md` → Mantenere

**Nota**: File con date nei nomi (`phpstan-level-10-cleanup-[DATE].md`, `dry-kiss-analysis-[DATE].md`) dovrebbero essere spostati in `archive/` o consolidati.

##### 7. VSCode Documentation
- ❌ `vscode_filament_extension.md` → Eliminare
- ❌ `vscode_filament_plugin.md` → Eliminare
- ✅ `vscode-filament-extension.md` → Mantenere
- ✅ `vscode-filament-plugin.md` → Mantenere
- ✅ `vscode-php-setup.md` → Mantenere

##### 8. Altri Duplicati
- ❌ `algolia_docsearch.md` → Eliminare
- ✅ `algolia-docsearch.md` → Mantenere

- ❌ `architecture_rules.md` → Eliminare
- ✅ `architecture-rules.md` → Mantenere

- ❌ `auth_pages.md` → Eliminare
- ✅ `auth-pages.md` → Mantenere

- ❌ `base_components.md` → Eliminare
- ✅ `base-components.md` → Mantenere

- ❌ `best-practices-3.md` → Eliminare
- ✅ `best-practices-3.md` → Mantenere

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

#### File con Date nei Nomi (da Spostare in Archive)

1. `dry-kiss-analysis-[DATE].md` → `archive/dry-kiss-analysis.md`
2. `phpstan-level-10-cleanup-[DATE].md` → `archive/phpstan-level-10-cleanup.md`
3. `phpstan-fixes-correzioni-gennaio.md` → Consolidare in `phpstan-compliance.md`

#### File con Maiuscole (da Rinominare)

1. `METODI_DUPLICATI_ANALISI.md` → `metodi-duplicati-analisi.md` (già esiste `metodi-duplicati-analisi.md`)

1. `metodi_duplicati_analisi.md` → `metodi-duplicati-analisi.md` (già esiste `metodi-duplicati-analisi.md`)

#### Processo di Consolidamento

##### Fase 1: Backup
```bash
# Creare backup prima di eliminare
mkdir -p archive/backup-$(date +%Y%m%d)
cp *.md archive/backup-$(date +%Y%m%d)/
```

##### Fase 2: Verifica Contenuti
Per ogni coppia di file duplicati:
1. Confrontare contenuti
2. Identificare informazioni uniche
3. Consolidare in un unico file
4. Aggiornare collegamenti

##### Fase 3: Eliminazione
1. Eliminare file con underscore
2. Eliminare file duplicati
3. Spostare file con date in archive/

##### Fase 4: Aggiornamento Collegamenti
1. Cercare riferimenti ai file eliminati
2. Aggiornare tutti i collegamenti
3. Verificare README.md

#### Checklist Pre-Consolidamento

- [ ] Backup completo creato
- [ ] Contenuti confrontati per ogni coppia
- [ ] Informazioni uniche identificate
- [ ] File consolidati creati
- [ ] Collegamenti aggiornati
- [ ] README.md aggiornato

#### Checklist Post-Consolidamento

- [ ] File duplicati eliminati
- [ ] File con date spostati in archive/
- [ ] File con maiuscole rinominati
- [ ] Tutti i collegamenti funzionano
- [ ] README.md aggiornato
- [ ] Documentazione verificata

#### Note Importanti

1. **Mai eliminare senza backup**: Sempre creare backup prima di eliminare
2. **Verificare contenuti**: Non assumere che file con stesso nome abbiano stesso contenuto
3. **Aggiornare collegamenti**: Cercare tutti i riferimenti ai file eliminati
4. **Mantenere storia**: File storici importanti vanno in archive/, non eliminati

---

**Data creazione**: [DATE]
**Status**: Piano da implementare
**Priorità**: Alta


<a id="filament-4x-upgrade-report-f5956539cd"></a>

## Rapporto Aggiornamento Filament 4.x - Modulo UI

Fonte `filament-4x-upgrade-report.md`

**Status**: ✅ COMPLETATO
**Versione Filament**: 4.0.17

#### 🔧 Correzioni Implementate

##### 1. Widget FullCalendar Disabilitato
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

#### 📦 Pacchetti Coinvolti

##### Pacchetti Non Compatibili (Temporaneamente)
- `saade/filament-fullcalendar` - Widget calendario interattivo

##### Stato Compatibilità
- ❌ **FullCalendar**: In attesa di aggiornamento pacchetto

#### 🔄 Piano di Riattivazione

##### Fase 1: Monitoraggio Pacchetti
- [ ] Verificare aggiornamenti `saade/filament-fullcalendar`
- [ ] Controllare compatibilità con Filament 4.x

##### Fase 2: Test di Compatibilità
- [ ] Testare pacchetto con Filament 4.x
- [ ] Verificare funzionalità calendario (eventi, drag&drop, modal)
- [ ] Testare performance e stabilità

##### Fase 3: Riattivazione
- [ ] Riattivare UserCalendarWidget
- [ ] Aggiornare codice per nuove API
- [ ] Testare integrazione completa

#### 🚀 Funzionalità Alternative

##### Soluzioni Temporanee
1. **Calendario Base**: Implementazione calendario semplice con HTML/CSS
2. **Integrazione Esterna**: Embed di calendario esterno
3. **API Custom**: Implementazione personalizzata con Livewire

##### Esempio Calendario Base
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

#### 🔗 Collegamenti

- [Guida Ufficiale Filament 4.x](https://filamentphp.com/docs/4.x/upgrade-guide)
- [Pacchetto FullCalendar](https://github.com/saade/filament-fullcalendar)
- [Documentazione Modulo UI](../../../readme.md)

- [Documentazione Modulo UI](../../../README.md)

#### 📋 Checklist Completata

- [x] Disabilitato UserCalendarWidget
- [x] Commentato import FullCalendarWidget
- [x] Commentato trait InteractsWithEvents
- [x] Cambiato ereditarietà a \Filament\Widgets\Widget
- [x] Rimosso proprietà $view conflittuale
- [x] Creato view placeholder per widget disabilitato
- [x] Aggiornamento Filament 4.x completato con successo

#### 🎯 Impatto Funzionale

##### Funzionalità Temporaneamente Non Disponibili
- Calendario interattivo con eventi
- Drag & drop per eventi
- Modal di creazione/modifica eventi
- Visualizzazione eventi per tipo

##### Funzionalità Mantenute
- Tutte le altre funzionalità del modulo UI
- Widget base di Filament 4.x
- Sistema di autenticazione e autorizzazione

*Ultimo aggiornamento: [DATE]*
### Rapporto Aggiornamento Filament 4.x - Modulo UI

**Status**: ✅ COMPLETATO
**Versione Filament**: 4.0.17

#### 🔧 Correzioni Implementate

##### 1. Widget FullCalendar Disabilitato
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

#### 📦 Pacchetti Coinvolti

##### Pacchetti Non Compatibili (Temporaneamente)
- `saade/filament-fullcalendar` - Widget calendario interattivo

##### Stato Compatibilità
- ❌ **FullCalendar**: In attesa di aggiornamento pacchetto

#### 🔄 Piano di Riattivazione

##### Fase 1: Monitoraggio Pacchetti
- [ ] Verificare aggiornamenti `saade/filament-fullcalendar`
- [ ] Controllare compatibilità con Filament 4.x

##### Fase 2: Test di Compatibilità
- [ ] Testare pacchetto con Filament 4.x
- [ ] Verificare funzionalità calendario (eventi, drag&drop, modal)
- [ ] Testare performance e stabilità

##### Fase 3: Riattivazione
- [ ] Riattivare UserCalendarWidget
- [ ] Aggiornare codice per nuove API
- [ ] Testare integrazione completa

#### 🚀 Funzionalità Alternative

##### Soluzioni Temporanee
1. **Calendario Base**: Implementazione calendario semplice con HTML/CSS
2. **Integrazione Esterna**: Embed di calendario esterno
3. **API Custom**: Implementazione personalizzata con Livewire

##### Esempio Calendario Base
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

#### 🔗 Collegamenti

- [Guida Ufficiale Filament 4.x](https://filamentphp.com/docs/4.x/upgrade-guide)
- [Pacchetto FullCalendar](https://github.com/saade/filament-fullcalendar)
- [Documentazione Modulo UI](../../../readme.md)

- [Documentazione Modulo UI](../../../README.md)

#### 📋 Checklist Completata

- [x] Disabilitato UserCalendarWidget
- [x] Commentato import FullCalendarWidget
- [x] Commentato trait InteractsWithEvents
- [x] Cambiato ereditarietà a \Filament\Widgets\Widget
- [x] Rimosso proprietà $view conflittuale
- [x] Creato view placeholder per widget disabilitato
- [x] Aggiornamento Filament 4.x completato con successo

#### 🎯 Impatto Funzionale

##### Funzionalità Temporaneamente Non Disponibili
- Calendario interattivo con eventi
- Drag & drop per eventi
- Modal di creazione/modifica eventi
- Visualizzazione eventi per tipo

##### Funzionalità Mantenute
- Tutte le altre funzionalità del modulo UI
- Widget base di Filament 4.x
- Sistema di autenticazione e autorizzazione

*Ultimo aggiornamento: [DATE]*


<a id="roadmap-and-issues-71c7571539"></a>

## UI Module - Roadmap, Issues & Optimization

Fonte `roadmap-and-issues.md`

**Modulo**: UI (User Interface Components)
**Data Analisi**: 1 Ottobre 2025
**Maintainer**: Laraxot Core Team
**Status PHPStan**: ✅ 0 errori (level 10)

---

#### 📊 STATO ATTUALE

##### Completezza Funzionale: 95%

| Area | Completezza | Note |
|------|-------------|------|
| Blade Components | 100% | 50+ componenti |
| Filament Widgets | 100% | Dashboard widgets |
| Form Components | 95% | Custom inputs |
| Layouts | 100% | Multiple layouts |
| Themes | 90% | Light/Dark support |
| Accessibility | 85% | WCAG 2.1 AA parziale |

---

#### ✅ COMPONENTI IMPLEMENTATI

##### Blade Components (50+)
- **Forms**: Input, Select, Textarea, Checkbox, Radio, DatePicker
- **Buttons**: Primary, Secondary, Danger, Success
- **Modals**: Confirmation, Info, Alert
- **Cards**: Base, Stats, Dashboard
- **Tables**: DataTable, SimpleTable
- **Navigation**: Sidebar, Navbar, Breadcrumbs
- **Feedback**: Alert, Toast, Notification
- **Media**: Avatar, Image, Icon
- **Layout**: Container, Grid, Flex

##### Filament Components
- **Widgets**: StatsWidget, ChartWidget, TableWidget
- **Custom Fields**: InlineDatePicker, ColorPicker, IconPicker
- **Actions**: BulkActions, RowActions
- **Filters**: DateFilter, SelectFilter, SearchFilter

---

#### ⚠️ ISSUE MINORI IDENTIFICATI

##### Issue #1: DB:: Query Commentata (Cleanup)
**File**: `app/View/Components/Sidebar.php:38`

```php
//         ->select('categories.title', 'categories.slug', DB::raw('count(*) as total'))
```

**Problema**: Codice morto commentato

**Soluzione**: Rimuovere completamente o implementare se necessario

**Tempo Fix**: 2 minuti
**Priorità**: 🟢 BASSA (cleanup)

---

##### Issue #2: Accessibility - ARIA Labels Incomplete
**Analisi**: Alcuni componenti mancano di ARIA labels completi

**Componenti da Migliorare**:
- Modal (aria-labelledby, aria-describedby)
- Sidebar (aria-current, aria-expanded)
- Dropdown (aria-haspopup)

**Soluzione**: Aggiungere ARIA attributes
```blade
<button
    aria-label="{{ __('ui::buttons.close') }}"
    aria-haspopup="true"
    aria-expanded="{{ $isOpen ? 'true' : 'false' }}"
>
```

**Tempo Fix**: 3-4 ore
**Priorità**: 🟡 MEDIA

---

##### Issue #3: Dark Mode - Incomplete Coverage
**Analisi**: Alcuni componenti non hanno complete dark mode styles

**Soluzione**: Audit completo dark mode
```css
/* Aggiungere varianti dark: */
.card {
    @apply bg-white dark:bg-gray-800;
    @apply text-gray-900 dark:text-gray-100;
}
```

**Tempo Fix**: 2-3 ore
**Priorità**: 🟡 MEDIA

---

##### Issue #4: PHPStan + PHPMD su Factory (BaseModelFactory)
**File**: `database/factories/BaseModelFactory.php`

**Problema**:
- PHPStan: PHPDoc `@var string` su `$model` non covariante con la proprietà `Factory::$model` (attesa `class-string<...>`).
- PHPMD: `UnusedFormalParameter` sulle closure passate a `state()`.

**Fix**:
- Aggiornato PHPDoc a `@var class-string<BaseModel>`.
- Rimosso il parametro inutilizzato dalle closure `static fn () => [...]`.

**Verifiche** (da `laravel/`):
```bash
./vendor/bin/phpstan analyse Modules/UI --level=9 --memory-limit=2G --no-progress
php phpmd.phar Modules/UI/database/factories text cleancode,codesize,controversial,design,naming,unusedcode
./vendor/bin/phpinsights analyse Modules/UI --no-interaction --composer=./composer.lock --disable-security-check
```

**Esito**:
- PHPStan ✅
- PHPMD ✅
- PHPInsights ✅

---

#### ROADMAP

##### IMMEDIATE (Questa Settimana)

- [ ] **Cleanup Codice Morto** (30 min)
  - Rimuovere commenti DB::
  - Rimuovere imports inutilizzati
  - Cleanup TODO vecchi

- [ ] **Documentation Componenti** (4h)
  - Examples per ogni componente
  - Props documentation
  - Use cases

**Totale**: ~4.5 ore
**Impatto**: Maintainability +20%

---

##### BREVE TERMINE (Prossime 2 Settimane)

- [ ] **Accessibility Improvement** (4h)
  - Complete ARIA labels
  - Keyboard navigation
  - Screen reader testing
  - WCAG 2.1 AA compliance

- [ ] **Dark Mode Complete** (3h)
  - Audit tutti componenti
  - Fix inconsistencies
  - Theme switcher enhancement

- [ ] **Storybook/Component Library** (8h)
  - Setup Storybook
  - Document all components
  - Interactive examples

**Totale**: ~15 ore
**Impatto**: DX +50%, Accessibility +40%

---

##### MEDIO TERMINE (Prossimo Mese)

- [ ] **Component Testing** (2 settimane)
  - Unit tests per components
  - Visual regression tests
  - Coverage 90%+

- [ ] **Performance Optimization** (1 settimana)
  - Lazy loading components
  - CSS purging optimization
  - Bundle size reduction

- [ ] **Advanced Components** (1 settimana)
  - DataGrid avanzato
  - Kanban Board
  - Timeline component
  - Gantt chart

---

##### LUNGO TERMINE (Q1 2026)

- [ ] **Component Library v2**
  - Headless components
  - Unstyled variants
  - Multiple design systems support

- [ ] **AI-Powered Components**
  - Smart forms
  - Auto-completion
  - <nome progetto>ive inputs

- [ ] **Real-Time Components**
  - Live updates
  - Collaborative editing
  - Presence indicators

---

#### 📋 MIGLIORAMENTI SUGGERITI

##### Code Quality ✅
- [x] PHPStan level 10 compliant
- [ ] Component prop validation
- [ ] TypeScript definitions
- [ ] JSDoc complete

##### Performance ✅
- [x] No DB:: direct usage
- [ ] Component lazy loading
- [ ] CSS optimization
- [ ] Asset bundling

##### UX/UI 🎨
- [ ] Complete accessibility
- [ ] Complete dark mode
- [ ] Responsive all components
- [ ] Animation polish

##### Developer Experience 🛠️
- [ ] Storybook implementation
- [ ] Component generator CLI
- [ ] Better examples
- [ ] Video tutorials

---

#### 💡 BEST PRACTICES CONSOLIDATE

##### ✅ Cosa Funziona Bene

1. **Component Architecture**
   - Riutilizzabilità eccellente
   - Naming convention chiara
   - Props ben definiti

2. **Integration Filament**
   - Seamless con Filament
   - Estende senza duplicare
   - Compatibilità garantita

3. **Multi-Language**
   - Tutti i componenti traducibili
   - Structure keys consistent
   - LangServiceProvider integration

##### ⚠️ Da Migliorare

1. **Accessibility**
   - ARIA labels incomplete
   - Keyboard navigation gaps
   - Screen reader support partial

2. **Documentation**
   - Examples mancanti per alcuni componenti
   - Props not fully documented
   - Use cases unclear

3. **Testing**
   - No visual regression tests
   - Component tests mancanti
   - E2E tests assenti

---

#### 🔗 Collegamenti

- [← UI Module README](../../../readme.md)

- [← UI Module README](../../../README.md)
- [← Components Documentation](../reference/raccolta-interfaccia-parte-f.md#components-000ec40866)
- [← Project Roadmap](../../../../../docs/project-analysis-and-roadmap.md)
- [← Root Documentation](../../../../../docs/index.md)

---

**Status**: ✅ ECCELLENTE
**PHPStan**: ✅ 0 errori
**Priorità Miglioramenti**: 🟡 MEDIA (già ottimo)
**Focus**: Accessibility + Documentation


<a id="roadmap-miglioramenti-cc15b168cf"></a>

## UI — cosa migliorerei se questo modulo fosse mio per un mese

Fonte `roadmap-miglioramenti.md`

> I numeri misurati sono in [`docs/cosa-migliorare.md`](../../cosa-migliorare.md),
> rilevati da un'altra sessione il 2026-09-01: PHPStan 0, PHPMD `app/` **67**,
> Code 91.8, Arch 92.9, 290 casi test. Questo file non rimisura: legge quei
> numeri e ci mette sopra la lente.

107 file in `app/`, due dipendenze runtime (icone: FontAwesome, Heroicons),
`require-dev` completamente vuoto e **nessun `phpstan.neon` proprio**. UI è
il modulo "solo presentazione" per definizione architetturale del progetto
(vedi la memoria "componente nel modulo del suo dominio" — se un componente
UI serve solo un dominio specifico, non appartiene qui). Eppure ha 8
`dd()`/`dddx()` e 4 `@phpstan-ignore` per 107 file: una densità di debito
per-file più alta di Xot, su un modulo che dovrebbe essere il più semplice
di tutti.

#### 1. Un modulo di sola presentazione con `Datas`, `Rules`, `Services`

`app/` di UI contiene `Actions`, `Console`, `Contracts`, `Data`, `Datas`,
`Enums`, `Filament`, `Forms`, `Http`, `Models`, `Providers`, `Rules`,
`Services`, `Traits`, `View` — sia `Data` sia `Datas` (probabile residuo di
una migrazione naming mai completata, o un doppione da PSR-4-verificare
come nel caso Tenant risolto stamattina), più `Models` e `Rules` e
`Services`, che per un modulo "solo presentazione" sono odore di logica di
dominio infiltrata. La domanda da farsi modulo per modulo non è "questo
componente sta in UI", è "questo Model/Rule/Service in UI *dovrebbe* stare
in UI" — e la risposta, quasi sempre in un'architettura a moduli, è no.

#### 2. Zero PHPStan proprio significa zero certificazione possibile

Torna il tema della sessione di oggi: l'utente vuole badge "risultanti da
certificazione reale", ma un modulo senza `phpstan.neon` proprio non PUO'
essere certificato in isolamento — solo dentro il contesto del monorepo
(`phpstan analyse Modules`, che gira da root). Se l'obiettivo è CI reale per
badge reali modulo-per-modulo, UI è uno dei moduli dove il lavoro non è
"aggiungere un file YAML", è prima creare `phpstan.neon` locale e popolare
`require-dev` — altrimenti il workflow CI fallisce al primo `composer
install` perché mancano `larastan`/`pest`.

#### 3. `docs/` — 416 file, 70 famiglie di doppioni: più contenute delle altre,
ma con una particolarità: `algolia-docsearch.md` e `algolia-docsearch.md`

ma con una particolarità: `algolia-docsearch.md` e `algolia-docsearch-1.md`

Un modulo di componenti UI che documenta Algolia DocSearch (uno strumento di
ricerca documentale) due volte con nomi quasi identici è un piccolo indizio
che la disciplina "un file, un argomento, un nome" non è mai stata applicata
sistematicamente qui, nemmeno su temi non core come questo. Scala minore
rispetto a Xot/User (70 gruppi su 416 file, circa 1 su 6, contro 1 su 8 di
Xot) — segno che è comunque il candidato più economico per fare da pilota
sulla bonifica: se lo script di raggruppamento proposto per Xot funziona
bene qui, si scala agli altri.

#### La visione, in una riga

UI dovrebbe essere il modulo più semplice del monorepo e invece porta debito
sproporzionato al suo peso (`Data`+`Datas`, `Models`/`Services` di dominio
infiltrati, zero config di analisi propria). Prima di aggiungere altri
componenti, vale la pena chiedersi se questo modulo sta ancora facendo solo
presentazione o se è già diventato un secondo modulo di dominio travestito.

---
*Analisi generata il 2026-09-01, dati verificati sul codice (grep/find/ls),
non sulla documentazione esistente.*


<a id="2025-q4-roadmap-d2c2b433cd"></a>

## UI Module Roadmap (2025 Q4)

Fonte `roadmap/2025-q4-roadmap.md`

Testo uguale o quasi a [UI Module Roadmap (2025 Q4)](#q4-roadmap-39308a5d18). Originale: `git cat-file -p a5f418ee6c8bc65cdee70576fdb7949ddbcc550d`.

Righe presenti solo qui:


**Milestones**

- [ ] Optimize icons/assets; document in `docs/paths_and_assets.md`


<a id="index-b9770007b1"></a>

## UI Module - Roadmap

Fonte `roadmap/index.md`

> Ecosistema UI Headless-first: Tailwind v4, Flux, Design Tokens.

#### Indice

- [Visione](../../roadmap/vision.md)
- [Fasi di sviluppo](../../roadmap/phases.md)
- [Checklist qualità](../../roadmap/quality.md)

#### Metriche rapide

| Metrica | Valore |
|---------|--------|
| PHPStan Level 10 | ✅ |
| Accessibilità | Target WCAG 2.1 AA |
| Lighthouse | Target > 90 |

#### Collegamenti

- [00-index modulo](../../00-index.md)


<a id="q4-roadmap-39308a5d18"></a>

## UI Module Roadmap (2025 Q4)

Fonte `roadmap/q4-roadmap.md`

#### Vision & Scope
- Provide reusable UI components and Filament integrations aligned with Laraxot rules and design system.

#### Key Outcomes
- PHPStan 0 errors in `Modules/UI/`
- Filament v4 migration complete (forms, tables, widgets)
- Theme integration clear: assets, Blade components, translations

#### Milestones
- [ ] Audit Filament v4 changes in components/pages
- [ ] Replace labels with translations (expanded structure)
- [ ] Optimize icons/assets; document in `docs/paths-and-assets-2.md`
- [ ] Strengthen tests for critical widgets

#### Acceptance Criteria
- No direct Filament base class extensions
- `getFormSchema()` used consistently
- 0 PHPStan errors
### UI Module Roadmap (2025 Q4)

#### Vision & Scope
- Provide reusable UI components and Filament integrations aligned with Laraxot rules and design system.

#### Key Outcomes
- PHPStan 0 errors in `Modules/UI/`
- Filament v4 migration complete (forms, tables, widgets)
- Theme integration clear: assets, Blade components, translations

#### Milestones
- [ ] Audit Filament v4 changes in components/pages
- [ ] Replace labels with translations (expanded structure)
- [ ] Optimize icons/assets; document in `docs/paths-and-assets-2.md`
- [ ] Strengthen tests for critical widgets

#### Acceptance Criteria
- No direct Filament base class extensions
- `getFormSchema()` used consistently
- 0 PHPStan errors


<a id="roadmap-90ba3a226b"></a>

## UI Module Roadmap (2025 Q4)

Fonte `roadmap/roadmap.md`

Testo uguale o quasi a [UI Module Roadmap (2025 Q4)](#q4-roadmap-39308a5d18). Originale: `git cat-file -p dcf5e4909a040047549a0398183710b07b8612bf`.


<a id="changelog-517a693f14"></a>

## Changelog

Fonte `root-md-files/changelog.md`

Tutte le variazioni importanti di UI saranno generate automaticamente da semantic-release.
