# UI — componenti e design system Laraxot

## Scopo: perché esiste

Tutte le basi Laraxot devono sembrare un'unica famiglia: stessi
componenti, stessi pattern Filament, stesse icone, senza copiare
Blade e form da un progetto all'altro. UI è il mattoncino
dell'interfaccia condivisa: i moduli di dominio portano i dati, UI
porta il modo coerente di mostrarli e modificarli.

## Cosa fa

- Componenti Blade e Livewire riusabili (`app/View/Components/`,
  `app/Livewire/`), componenti, blocchi, form, tabelle e widget
  Filament (`app/Filament/`).
- Asset frontend del modulo: CSS, JS, SVG e viste in `resources/`,
  sistema di icone documentato in `docs/icon-system.md`.
- Localizzazione dell'interfaccia (`config/laravel-localization.php`)
  e regole di validazione (`app/Rules/`).
- Modelli di supporto all'interfaccia (`Category`, `Collection`,
  `FieldOption`): sono strutture di presentazione, non anagrafiche
  di dominio.

## Confini: cosa non fa

- Non contiene logica di business né anagrafiche di dominio: clienti,
  commesse, magazzino e personale stanno nei rispettivi moduli.
- Non è il tema di una singola applicazione: branding e layout finali
  restano alla base ospite, UI fornisce i pezzi comuni.
- Accessibilità e temi chiaro/scuro sono dichiarati nel README
  attuale ma **da verificare** componente per componente prima di
  prometterli.

## Installazione come submodule Laraxot

Nelle basi Laraxot si monta come submodule Git in
`laravel/Modules/UI` e si attiva in `modules_statuses.json`;
provider `UIServiceProvider` e pannello Filament dichiarati in
`module.json`. Attenzione: il branch predefinito attuale è
`develop`, non `dev` come gli altri moduli, e `composer.json`
dichiara ancora il nome `laraxot/module_ui_fila3`: **da allineare**
a fila5.

## Stack

Laravel, Filament 5, Blade e Livewire; dipendenza dichiarata
`owenvoke/blade-fontawesome` per le icone. Versioni PHP/Laravel
esatte **da verificare** in `composer.json` dopo l'allineamento
fila3/fila5.

## Documentazione

- Indice: `docs/00-index.md`, componenti: `docs/components.md`,
  `docs/blade-components.md`, `docs/filament-components.md`
- Filosofia: `docs/filosofia-modulo-ui.md`, icone:
  `docs/icon-system.md`
- Nota: `docs/` contiene molti file duplicati con nomi simili
  (con e senza trattini): **da consolidare** nel second brain.
