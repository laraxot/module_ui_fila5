---
title: "UI · Filament"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, ui, filament]
qmd: "UI Filament"
---

# UI · Filament

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [Scopo](#filament-blueprint-82c6c23695) · `bmad/filament-blueprint.md` · stato active
- [Mai Filament\* — sempre Modules\Xot\Filament\...\XotBase*](#xotbase-never-extend-filament-840eb0402a) · `concepts/xotbase-never-extend-filament.md`
- [Standard Form di Autenticazione](#auth-form-standards-288f7a3a20) · `standards/auth-form-standards.md`
- [Topic auth-form](#auth-form-e4ee9a273e) · `wiki/topics/auth-form.md` · stato active
- [Topic filament-4x](#filament-4x-70b48e3874) · `wiki/topics/filament-4x.md` · stato active

<a id="filament-blueprint-82c6c23695"></a>

## Scopo

Fonte `bmad/filament-blueprint.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Filament Blueprint: UI"
type: filament-blueprint
status: active
module: UI
created: 2026-10-16
updated: 2026-10-28
tags: [bmad, filament, blueprint, ui]
qmd: "filament blueprint ui xotbase resource widget mobile stackedOnMobile touch target"
related:
  - ../bmad-planning.md
  - ../bmad-brainstorming.md
  - ../stories/mobile-ux-pass.story.md
~~~

</details>

Contratto Filament del modulo **UI**: chrome BO e/o widget FO senza violare
i confini di dominio.

#### Regole non negoziabili

1. Estendere solo `XotBaseResource` / `XotBaseWidget` / basi Xot: mai classi Filament dirette.
2. Nessun `->label()` hardcoded: chiavi in `lang/<locale>/` del modulo.
3. Business logic nelle Actions del modulo, non nei form hooks grassi.
4. FO: widget montati esplicitamente; non abusare `discoverWidgets` per chrome.

#### Resource / widget

- Nessuna Resource tipizzata in questo slice: documentare quando nasce.

#### Form / Table / Infolist

Preferire triad schema dedicati (`*Form`, `*Table`, `*Infolist`) quando la Resource
cresce oltre pochi campi. Enum tipizzati al posto di option array.

Per l'identificatore della risorsa usare `IDColumn::make('id')` (non `TextColumn::make('id')`) quando
l'ID è l'identità della riga: la cella emette il target stabile `id="record-{id}"`. Non inserire un
`<a>` nella colonna: Filament può già avvolgere la cella nel link della riga e gli anchor annidati sono
markup non valido.

Colonna nascosta di default (`toggleable(isToggledHiddenByDefault: true)`, la regola nei `*Table`): Filament
non la renderizza, quindi lo `<span>` non esiste. In quel caso l'ancora `record-{id}` passa all'azione di riga
`view` (o `edit`, se non c'è la view) di `HasXotTable::getTableActions()`; con l'`IDColumn` visibile resta lo
`<span>` e l'azione non porta alcun `id`, così non ci sono mai due `id` uguali. Una tabella che costruisce le
proprie azioni senza `getTableActions()` deve mettere l'ancora da sé.

Come si torna alla riga (tutto nella base, nessun codice nelle singole Resource):

1. Le azioni di riga `view` e `edit` di `HasXotTable::getTableActions()` e l'azione «Crea» di
   `XotBaseListRecords` aggiungono `return_to=<URL dell'elenco>#record-{id}` (`RecordAnchor::currentUrl()`:
   durante una richiesta Livewire usa la pagina e non `/livewire/update`).
2. Salvataggio, «Indietro» della view e «Annulla» dell'edit portano a `return_to`. Senza (accesso diretto)
   edit e create ripiegano sulla pagina di provenienza, la view sull'elenco. `RecordAnchor::resolveReturnTo()`
   accetta solo http/https, stesso host e frammento `record-…`: un `return_to` ostile viene ignorato.
3. Il CSS `Modules/Xot/resources/css/record-anchor-highlight.css` (registrato in `AdminPanelProvider`) tiene la
   riga sotto la barra sticky e la evidenzia con contorno + sfondo, non col solo colore (WCAG 1.4.1), anche in
   modalità contrasto forzato. Il pannello admin non ha una build Tailwind propria: una classe come
   `scroll-mt-24` nel markup non produce nulla senza questo CSS.

`IDColumn` non forza `searchable()` (la ricerca sull'id è un `LIKE` su tutta la tabella: la sceglie la
Resource) né `label()` (lo risolve `Column::configureUsing`). Con `copyable()` copia il valore grezzo e non
lo `<span>`. Non concatenare `->numeric()` o `->formatStateUsing()`: sostituiscono il formato e l'ancora sparisce.

#### Mobile

Le tabelle admin si aprono da telefono (360-430 px). Regole, con l'API Filament 5.11 che le realizza
(storia: [mobile-ux-pass](../../bmad/stories/mobile-ux-pass.story.md)):

1. **Nessuno scroll orizzontale al primo schermo.** `Table::stackedOnMobile()` e' gia' attivo in `HasXotTable::table()`: sotto
   640 px ogni riga e' una card etichetta + valore. Una Resource che ricostruisce la tabella senza `parent::table()` deve
   richiamarlo.
2. **Una colonna sotto `md`.** `TableLayoutEnum::getTableContentGrid()` per la griglia; per i form `columns()` responsive e
   `columnSpanFull()`, mai un `int` che vale solo da `lg` se serve anche sui tablet.
3. **Bersaglio di tocco >= 44 px**, azioni distanti: `Modules/Xot/resources/css/mobile-touch-targets.css` (sotto 640 px, solo
   nelle tabelle impilate). Un'azione nuova nelle righe usa `iconButton()` e ne eredita l'area.
4. **Colonne secondarie** `visibleFrom('md')` o `toggleable()`: decide la Resource, non la base.
5. **Nessuna affordance solo-hover**: ogni azione solo-icona ha comunque un'etichetta (il tooltip non esiste al tocco).
6. **Filtri comprimibili** e azioni di riga raggruppate (`ActionGroup`): ancora aperti, cambiano anche il desktop (decisione
   nella story).

#### Policy e tenant

Ogni query Filament rispetta tenant + policy del modello owner. Nessun elenco
cross-tenant per comodita admin.

#### Related

- Planning: [bmad-planning.md](../../bmad-planning.md)
- Brainstorming: [bmad-brainstorming.md](../reference/raccolta-storie-e-requisiti.md#bmad-brainstorming-e796c49dcf)


<a id="xotbase-never-extend-filament-840eb0402a"></a>

## Mai `Filament\*` — sempre `Modules\Xot\Filament\...\XotBase*`

Fonte `concepts/xotbase-never-extend-filament.md`

Bridge on-demand. Contenuto canonico: [docs/wiki/rules/xotbase-critical-rules.md](../../../../../docs/wiki/rules/xotbase-critical-rules.md).

#### Zen (riassunto)

Nessuna classe in `Modules/UI` estende una classe `Filament\...` direttamente.
Si estende sempre lo "specchio" in `Modules\Xot\Filament\...` allo stesso
percorso relativo (es. `Filament\Tables\Columns\ViewColumn` ->
`Modules\Xot\Filament\Tables\Columns\XotBaseViewColumn`). Se manca il
mirror, va creato in Xot prima di usarlo qui, mai come scorciatoia nel modulo.

Non pre-caricare questo file: leggi la fonte canonica solo quando il task lo richiede.


<a id="auth-form-standards-288f7a3a20"></a>

## Standard Form di Autenticazione

Fonte `standards/auth-form-standards.md`

#### Principi di Design

##### Layout
- I form di autenticazione devono essere centrati sia orizzontalmente che verticalmente
- Utilizzare una larghezza massima appropriata per garantire leggibilità
- Mantenere una gerarchia visiva chiara con spaziatura consistente

##### Container
```html
<div class="min-h-screen flex flex-col justify-center py-12 sm:px-6 lg:px-8">
  <div class="sm:mx-auto sm:w-full sm:max-w-md">
    <!-- Logo o intestazione -->
  </div>

  <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
    <div class="bg-white py-8 px-4 shadow sm:rounded-lg sm:px-10">
      <!-- Form -->
    </div>
  </div>
</div>
```

##### Intestazione
```html
<div class="sm:mx-auto sm:w-full sm:max-w-md">
  <img class="mx-auto h-12 w-auto" src="logo.svg" alt="Logo">
  <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900">
    Titolo del Form
  </h2>
  <p class="mt-2 text-center text-sm text-gray-600">
    Sottotitolo o descrizione
  </p>
</div>
```

##### Form
```html
<form class="space-y-6">
  <div>
    <label class="block text-sm font-medium text-gray-700">
      Email
    </label>
    <div class="mt-1">
      <input
        type="email"
        class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-primary-500 focus:border-primary-500 sm:text-sm"
      >
    </div>
  </div>

  <!-- Altri campi -->

  <div>
    <button
      type="submit"
      class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500"
    >
      Invia
    </button>
  </div>
</form>
```

#### Responsive Design

##### Mobile
- Form a larghezza piena
- Padding ridotto
- Stack verticale per tutti gli elementi

```scss
// Mobile (default)
.auth-container {
  @apply px-4 py-8;
}

.auth-form {
  @apply w-full;
}
```

##### Tablet e Desktop
- Form centrato con larghezza massima
- Padding aumentato
- Possibile layout a due colonne per alcuni elementi

```scss
// Tablet (sm)
@screen sm {
  .auth-container {
    @apply px-6 py-12;
  }

  .auth-form {
    @apply max-w-md mx-auto;
  }
}

// Desktop (lg)
@screen lg {
  .auth-container {
    @apply px-8;
  }
}
```

#### Elementi Visivi

##### Ombreggiature
```scss
.auth-card {
  @apply shadow-sm;

  @screen sm {
    @apply shadow-md;
  }
}
```

##### Bordi e Arrotondamenti
```scss
.auth-card {
  @apply rounded-lg;
}

.auth-input {
  @apply rounded-md;
}

.auth-button {
  @apply rounded-md;
}
```

##### Spaziatura
```scss
.auth-section {
  @apply space-y-6;
}

.auth-field {
  @apply space-y-1;
}

.auth-actions {
  @apply mt-6;
}
```

#### Accessibilità

##### Focus Management
```scss
.auth-input:focus {
  @apply outline-none ring-2 ring-primary-500 border-primary-500;
}

.auth-button:focus {
  @apply outline-none ring-2 ring-offset-2 ring-primary-500;
}
```

##### ARIA Labels
```html
<div class="auth-field">
  <label id="email-label">Email</label>
  <input
    type="email"
    aria-labelledby="email-label"
    aria-required="true"
  >
</div>
```

#### Best Practices

1. **Centratura e Allineamento**
   - Form sempre centrato nella viewport
   - Elementi interni allineati consistentemente
   - Larghezza massima appropriata per la leggibilità

2. **Gerarchia Visiva**
   - Logo/brand in alto
   - Titolo chiaro e descrittivo
   - Campi form ben spaziati
   - Call to action prominente

3. **Feedback Utente**
   - Validazione in tempo reale
   - Messaggi di errore chiari
   - Indicatori di stato (loading, success, error)
   - Focus states visibili

4. **Responsive Design**
   - Layout fluido su tutti i dispositivi
   - Spaziatura adattiva
   - Touch targets appropriati su mobile

5. **Performance**
   - Caricamento ottimizzato
   - Transizioni fluide
   - Gestione efficiente degli stati

6. **Sicurezza**
   - CSRF protection
   - Rate limiting
   - Validazione server-side
   - Sanitizzazione input

#### Collegamenti
- [Form Standards](../../standards/form-standards-2.md)
- [UI Standards](../../standards/ui-standards.md)
- [Accessibility](../reference/raccolta-funzionalita.md#accessibility-6ebca0e8e4)
### Standard Form di Autenticazione

#### Principi di Design

##### Layout
- I form di autenticazione devono essere centrati sia orizzontalmente che verticalmente
- Utilizzare una larghezza massima appropriata per garantire leggibilità
- Mantenere una gerarchia visiva chiara con spaziatura consistente

##### Container
```html
<div class="min-h-screen flex flex-col justify-center py-12 sm:px-6 lg:px-8">
  <div class="sm:mx-auto sm:w-full sm:max-w-md">
    <!-- Logo o intestazione -->
  </div>

  <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
    <div class="bg-white py-8 px-4 shadow sm:rounded-lg sm:px-10">
      <!-- Form -->
    </div>
  </div>
</div>
```

##### Intestazione
```html
<div class="sm:mx-auto sm:w-full sm:max-w-md">
  <img class="mx-auto h-12 w-auto" src="logo.svg" alt="Logo">
  <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900">
    Titolo del Form
  </h2>
  <p class="mt-2 text-center text-sm text-gray-600">
    Sottotitolo o descrizione
  </p>
</div>
```

##### Form
```html
<form class="space-y-6">
  <div>
    <label class="block text-sm font-medium text-gray-700">
      Email
    </label>
    <div class="mt-1">
      <input
        type="email"
        class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-primary-500 focus:border-primary-500 sm:text-sm"
      >
    </div>
  </div>

  <!-- Altri campi -->

  <div>
    <button
      type="submit"
      class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500"
    >
      Invia
    </button>
  </div>
</form>
```

#### Responsive Design

##### Mobile
- Form a larghezza piena
- Padding ridotto
- Stack verticale per tutti gli elementi

```scss
// Mobile (default)
.auth-container {
  @apply px-4 py-8;
}

.auth-form {
  @apply w-full;
}
```

##### Tablet e Desktop
- Form centrato con larghezza massima
- Padding aumentato
- Possibile layout a due colonne per alcuni elementi

```scss
// Tablet (sm)
@screen sm {
  .auth-container {
    @apply px-6 py-12;
  }

  .auth-form {
    @apply max-w-md mx-auto;
  }
}

// Desktop (lg)
@screen lg {
  .auth-container {
    @apply px-8;
  }
}
```

#### Elementi Visivi

##### Ombreggiature
```scss
.auth-card {
  @apply shadow-sm;

  @screen sm {
    @apply shadow-md;
  }
}
```

##### Bordi e Arrotondamenti
```scss
.auth-card {
  @apply rounded-lg;
}

.auth-input {
  @apply rounded-md;
}

.auth-button {
  @apply rounded-md;
}
```

##### Spaziatura
```scss
.auth-section {
  @apply space-y-6;
}

.auth-field {
  @apply space-y-1;
}

.auth-actions {
  @apply mt-6;
}
```

#### Accessibilità

##### Focus Management
```scss
.auth-input:focus {
  @apply outline-none ring-2 ring-primary-500 border-primary-500;
}

.auth-button:focus {
  @apply outline-none ring-2 ring-offset-2 ring-primary-500;
}
```

##### ARIA Labels
```html
<div class="auth-field">
  <label id="email-label">Email</label>
  <input
    type="email"
    aria-labelledby="email-label"
    aria-required="true"
  >
</div>
```

#### Best Practices

1. **Centratura e Allineamento**
   - Form sempre centrato nella viewport
   - Elementi interni allineati consistentemente
   - Larghezza massima appropriata per la leggibilità

2. **Gerarchia Visiva**
   - Logo/brand in alto
   - Titolo chiaro e descrittivo
   - Campi form ben spaziati
   - Call to action prominente

3. **Feedback Utente**
   - Validazione in tempo reale
   - Messaggi di errore chiari
   - Indicatori di stato (loading, success, error)
   - Focus states visibili

4. **Responsive Design**
   - Layout fluido su tutti i dispositivi
   - Spaziatura adattiva
   - Touch targets appropriati su mobile

5. **Performance**
   - Caricamento ottimizzato
   - Transizioni fluide
   - Gestione efficiente degli stati

6. **Sicurezza**
   - CSRF protection
   - Rate limiting
   - Validazione server-side
   - Sanitizzazione input

#### Collegamenti
- [Form Standards](../../standards/form-standards-2.md)
- [UI Standards](../../standards/ui-standards.md)
- [Accessibility](../reference/raccolta-funzionalita.md#accessibility-6ebca0e8e4)


<a id="auth-form-e4ee9a273e"></a>

## Topic auth-form

Fonte `wiki/topics/auth-form.md` · stato active

Testo uguale o quasi a [Standard Form di Autenticazione](#auth-form-standards-288f7a3a20). Originale: `git cat-file -p 7059f5b1094ad0d1a442c8a151080075be2b9df0`.

Righe presenti solo qui:

Sintesi automatica di 3 documenti (chiave `auth-form`).

**Standard Form di Autenticazione**

_Fonte: `standards/auth-form-standards.md`_

**Intestazione**

```text
_Fonte: `wiki/standards/auth-form-standards-2.md`_
```

**Standard Form di Autenticazione**

_Fonte: `wiki/standards/auth-form-standards.md`_


<a id="filament-4x-70b48e3874"></a>

## Topic filament-4x

Fonte `wiki/topics/filament-4x.md` · stato active

Testo uguale o quasi a [Rapporto Aggiornamento Filament 4.x - Modulo UI](prodotto-e-roadmap.md#filament-4x-upgrade-report-f5956539cd), [UI Module - Architecture Guide (2025)](architettura.md#architecture-b82bfe7e81). Originale: `git cat-file -p 5281f00f7816578aec95718d596a928e3245f5c8`.

Righe presenti solo qui:

Sintesi automatica di 4 documenti (chiave `filament-4x`).

**Filament 4.x Upgrade - Modulo UI**

_Fonte: `filament-4x-upgrade-2.md`_

**Filament 4.x Upgrade - Modulo UI**

**Data**: 2025-09-30
**Versione Filament**: 4.0.20

**🎯 Panoramica**

Il modulo UI è stato aggiornato con successo a Filament 4.x. Le modifiche principali riguardano il `UserCalendarWidget`.

**UserCalendarWidget**

**Soluzione**: Disabilitazione temporanea del widget calendario

**Modifiche Specifiche**

```text
// PRIMA (Filament 3)
use Saade\FilamentFullCalendar\Widgets\Concerns\InteractsWithEvents;
_Fonte: `filament-4x-upgrade-report-2.md`_
**Data**: 2025-01-27  
```

**Rapporto Aggiornamento Filament 4.x - Modulo UI**

_Fonte: `filament-4x-upgrade-report.md`_

**1. Widget FullCalendar Disabilitato**

```text
## Filament 4.x Upgrade - Modulo UI
_Fonte: `filament-4x-upgrade.md`_
# Filament 4.x Upgrade - Modulo UI
**Versione Filament**: 4.0.20
Il modulo UI è stato aggiornato con successo a Filament 4.x. Le modifiche principali riguardano il `UserCalendarWidget`.
**Soluzione**: Disabilitazione temporanea del widget calendario
#### Modifiche Specifiche
```
// PRIMA (Filament 3)
use Saade\FilamentFullCalendar\Widgets\Concerns\InteractsWithEvents;
