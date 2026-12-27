# Manuali — Modulo UI (laraxot/module_ui_fila5)

## Indice
- [Utente normale](user.md)
- [Admin](admin.md)
- [Superadmin](superadmin.md)

## Che cos'è
UI è una **libreria di componenti e design system** Laraxot (Blade,
Livewire, Filament 5): componenti, blocchi, form, tabelle, widget,
icone, localizzazione. Non contiene logica di business né anagrafiche
di dominio (clienti, commesse, magazzino, personale stanno nei moduli
di dominio). Branding/layout finali restano alla base ospite.

## Tipi di utente che interagiscono davvero — e perché
Verifica sul codice (branch `develop`, dove vivono questi manuali): `app/Filament/`
contiene `Actions, Blocks, Clusters, Components, Forms, Pages,
Resources, Tables, Widgets`; **non esiste `app/Policies`** (nessuna
policy/permesso proprio del modulo); `lang/it/` contiene traduzioni
di interfaccia (es. `actions.php, auth.php, blocks.php,
calendar.php, collection.php`).

| Tipo | Interagisce? | Perché |
|---|---|---|
| Utente normale (finale) | **No, non direttamente** | Nessun pannello, risorsa o permesso dedicato a lui in UI: vede i componenti UI *dentro* le schermate dei moduli di dominio della base ospite. |
| Admin (della base ospite) | **Indirettamente** | Usa form/tabelle/widget UI nelle risorse Filament degli altri moduli; non amministra UI come prodotto a sé. |
| Superadmin / sviluppatore Laraxot | **Sì, è il vero utilizzatore** | Monta il modulo come submodule `laravel/Modules/UI`, lo attiva in `modules_statuses.json`, compone componenti nelle basi, mantiene icone/localizzazione. |

Perciò i manuali user/admin dicono esplicitamente i limiti, senza
inventare funzioni; il manuale operativo è quello superadmin.

## Branch: `develop` e `dev` divergono (verificato 2026-12-25)

Esistono entrambi. Questi manuali (`README/user/admin/superadmin.md`)
esistono **solo su `develop`**; su `dev` in `docs/manuals/` ci sono
solo i vecchi `manuale-utente.md`, `manuale-utente.pdf`,
`user-manual.md`, `screenshots.json`, `assets/`. Anche i metadati
divergono: su `dev` `module.json` dichiara `requires: [Xot, User]`,
`phpVersion: ^8.3`, `order: 4`; su `develop` `module.json` è
minimale (nessun requires/phpVersion). La root di `develop` porta
residui legacy (`Config/`, `_docs/`, `test.txt`, workspace multipli)
assenti su `dev`. Correzione: scegliere un branch canonico
(`dev`, come gli altri moduli), portarvi questi manuali assorbendo
i vecchi file, allineare `module.json`/`composer.json`, aggiornare
i submodule delle basi ospiti. Finché non è fatto, dichiarare
sempre su quale branch si sta lavorando.

## Errori noti verificati (da correggere, non corretti qui)
1. ~~`composer.json` nome fila3~~ **risolto**: verificato
   2026-12-25 su entrambi i branch, `name` è
   `laraxot/module_ui_fila5` e homepage fila5. Resta: nessun
   vincolo `php`/Laravel/Filament in `require` (solo
   `owenvoke/blade-fontawesome: *` su `develop`) e chiave non
   standard `require_comment`. Dichiarare i vincoli reali.
2. **Divergenza `dev`/`develop`** (sopra): manuali, metadati e
   root diversi. Un solo branch canonico.
3. **`docs/` duplicati**: molti file con nomi simili con/senza
   trattini (es. indice `docs/00-index.md`, `docs/components.md`,
   `docs/blade-components.md`, `docs/filament-components.md`,
   `docs/filosofia-modulo-ui.md`, `docs/icon-system.md`).
   Correzione: consolidare nel second brain `docs/wiki/` con nomi
   semantici unici, un solo file per argomento, redirect/indice unico.
4. **Accessibilità e temi chiaro/scuro dichiarati ma da verificare**
   componente per componente prima di prometterli (README verificato).
5. `lang/it/.php` (file senza nome, 466 byte) e file di test in
   produzione (`lang/it/aws_test.php`, `lang/it/awstest.php`):
   da rimuovere/ricollocare dopo verifica contenuto.

> Nota verifica 2026-12-25: letti su `develop` manuali, README,
> `module.json`, `composer.json`; su `dev` root, `docs/manuals/`,
> `module.json`, `composer.json`. Non riverificati: contenuto di
> `routes/`, `config/`, singole Resource/Page, etichette complete
> `lang/it`.

## Screenshot
Nessuno screenshot del pannello/componenti verificato su `develop`.
Su `dev` esistono `docs/manuals/assets/` e `screenshots.json`, ma
sono dell'altro branch e dei vecchi manuali: non referenziarli qui
finché i branch non sono allineati e le immagini ricontrollate.
Vedi «Screenshot da catturare» in ciascun manuale.

## Ospite non loggato e cap docs

- [Ospite non loggato (guest)](guest.md)

Regola: `docs/` max 100 file `.md` ricorsivi e 10 sottocartelle ricorsive; guard `scripts/check-docs-cap.py` da eseguire prima di ogni push che tocca `docs/`.
