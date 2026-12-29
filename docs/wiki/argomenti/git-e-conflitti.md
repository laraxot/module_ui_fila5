---
title: "UI · Git, sincronizzazione e conflitti"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, ui, git-e-conflitti]
qmd: "UI Git, sincronizzazione e conflitti"
---

# UI · Git, sincronizzazione e conflitti

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [Case-Insensitive File Conflicts](#case-conflicts-6149a3cf37) · `case-conflicts.md`
- [Conflict Resolution — Module UI](#conflict-resolution-f3ba33e4bb) · `conflict-resolution.md`
- [Sincronizzazione multi-organizzazione (laraxot + provtv)](#multi-org-sync-laraxot-provtv-a4040293d6) · `multi-org-sync-laraxot-provtv.md`
- [Git Conflict Inventory](#git-merge-conflict-inventory-eec30d92b1) · `wiki/troubleshooting/git-merge-conflict-inventory.md`

<a id="case-conflicts-6149a3cf37"></a>

## Case-Insensitive File Conflicts

Fonte `case-conflicts.md`

File duplicati rilevati nel modulo `UI`:

- `Modules/UI/.github`: `CONTRIBUTING.md`, `contributing.md`
- `Modules/UI/.github`: `SECURITY.md`, `security-2.md`
- `Modules/UI/docs`: `README.md`, `readme.md`
- `Modules/UI/docs/filament`: `listrecords.md`, `listrecords.md`

- `Modules/UI/.github`: `CONTRIBUTING.md`, `CONTRIBUTING.md`
- `Modules/UI/.github`: `SECURITY.md`, `SECURITY.md`
- `Modules/UI/docs`: `README.md`, `README.md`
- `Modules/UI/docs/filament`: `listrecords.md`, `listrecords.md`

Uniformare ciascuna coppia scegliendo un'unica versione (in genere `README.md`, `CONTRIBUTING.md`, ecc.) e rimuovere i duplicati.


<a id="conflict-resolution-f3ba33e4bb"></a>

## Conflict Resolution — Module UI

Fonte `conflict-resolution.md`

#### Summary
- **Files resolved**: 48
- **Strategy**: Keep HEAD/local (ours) side
- **Root cause**: Nested stash-on-merge conflicts

#### PHP Files
- app/View/Components/Render/Block.php

#### Documentation Files
- docs/algolia-docsearch-2.md
- docs/architecture.md
- ../../Activity/docs/best-practices-3.md
- docs/blade_data_handling.md
- docs/blocks_system.md
- docs/bugfix-table-layout-action.md
- docs/chart_components.md
- docs/cms_link.md
- docs/cms_themes_link.md
- docs/conflict_resolution_iconstatecolumn.md
- docs/conflict_resolution_locationselector.md
- docs/conflict_resolution_tablelayoutenum.md
- docs/conflict_resolution_translation_files.md
- docs/convenzioni_naming_campi.md
- docs/custom-404-page-2.md
- docs/customizing-your-site-2.md
- docs/design_system.md
- docs/filament-components-2.md
- docs/filament_components_errors.md
- docs/filament_components_location_studio.md
- docs/filament_error_fileupload_buttonlabel.md
- docs/filament_error_fileupload_icon.md
- docs/filament_error_fileupload_prefixicon.md
- docs/filament_fileupload.md
- docs/filament_fileupload_components.md
- docs/filament_resources_structure.md
- docs/filament_vscode.md
- docs/form_components.md
- docs/getting_started.md
- docs/iconstatesplitcolumn_actions_implementation.md
- docs/iconstatesplitcolumn_implementation.md
- docs/lang_link.md
- docs/layouts_and_themes.md
- docs/naming-conventions-2.md
- docs/naming_rules.md
- docs/nestedset-migration-best-practices.md
- docs/never_use_label_rule.md
- docs/optimization_recommendations.md
- docs/phpstan-corrections-gennaio.md
- docs/phpstan-radio-badge-fix-2.md
- docs/roadmap.md
- docs/selectstatecolumn_confirmation_modal.md
- docs/spatie_media_library_migration.md
- docs/studio_card_selector_implementation.md
- docs/table_components.md
- docs/vscode_filament_plugin.md

#### Config Files
- composer.json

#### Backlinks
- [Root conflict resolution report](../../../../../../docs/conflict-resolution-report.md)


<a id="multi-org-sync-laraxot-provtv-a4040293d6"></a>

## Sincronizzazione multi-organizzazione (laraxot + provtv)

Fonte `multi-org-sync-laraxot-provtv.md`

#### Cosa è stato fatto

Questo repository è tracciato da due remote GitHub (`laraxot` = org upstream canonica,
`provtv` = org operativa del progetto ptvx). Il 2026-07-21 è stata eseguita una
sincronizzazione completa seguendo `bashscripts/tools/prompts/02-gitmodules-sync.md`:
fetch di tutti i remote, quality gates (PHPStan L10, PHPMD), risincronizzazione dopo ogni modifica.

#### Problemi riscontrati e risolti

- **Clone shallow**: il repo era stato clonato con storia troncata, causando push
  respinti (`did not receive expected object`). Fix: `git fetch --unshallow` su tutti i remote.
- **Storie scollegate ("unrelated histories")**: alcuni repo avevano un branch `dev`
  remoto rigenerato senza antenato comune con la storia locale. Risolto con
  `git merge --allow-unrelated-histories`, verificando caso per caso i conflitti
  "add/add" (nella maggior parte dei casi contenuto identico, differenze reali
  risolte a mano confrontando i diff).

- **Blocco LFS lato server (provtv)** (storico): in una sessione precedente si era
  riscritta la storia senza tracking LFS. **Non ripetere** rewrite se evitabile.
- **Blocco LFS lato server (provtv)** (storico): in una sessione precedente si era
  riscritta la storia senza tracking LFS. **Non ripetere** rewrite se evitabile.
- **Blocco LFS lato server (provtv)** (storico): in una sessione precedente si era
  riscritta la storia senza tracking LFS. **Non ripetere** rewrite se evitabile.
- **Blocco LFS lato server (provtv)** (storico): in una sessione precedente si era
  riscritta la storia senza tracking LFS. **Non ripetere** rewrite se evitabile.
- **Blocco LFS lato server (provtv)** (storico): in una sessione precedente si era
  riscritta la storia senza tracking LFS. **Non ripetere** rewrite se evitabile.
- **Violazione di dipendenza Geo→UI**: `app/Livewire/Components/Map/InteractiveMap.php`
  importava `Modules\\Geo\\Services\\{Geocoding,Map}Service`, un modulo che non fa
  parte di questo progetto e che comunque UI non dovrebbe mai importare
  (regola: la dipendenza corretta è Geo → UI, mai il contrario). Il file era già
  stato archiviato in passato (vedi `docs/geo-dependency-violation-interactive-map.md`)
  ma reintrodotto da un merge upstream da `laraxot/dev`; rimosso di nuovo.

##### Push dual-remote 2026-07-22 (tip `b874935`)

| Sintomo | Causa | Fix |
|---------|-------|-----|
| `unpack failed` / `did not receive expected object` | pack thin + storia merge laraxot↔provtv | `git push --no-thin` |
| `GH008` / LFS missing su `provtv` | OID LFS non presenti su quel remote | `git lfs fetch laraxot --all` → `git lfs push provtv --all` → push |

Playbook completo: [wiki/troubleshooting/git-push-lfs-missing-objects.md](../troubleshooting/git-push-lfs-missing-objects.md).
| `GH008` / LFS missing su `provtv` | OID LFS non presenti su quel remote | `git lfs fetch laraxot --all` → `git lfs push provtv --all` → push |

Playbook completo: [wiki/troubleshooting/git-push-lfs-missing-objects.md](../troubleshooting/git-push-lfs-missing-objects.md).

| `GH008` / LFS missing su `provtv` | OID LFS non presenti su quel remote | `git lfs fetch laraxot --all` → `git lfs push provtv --all` → push |

Playbook completo: [wiki/troubleshooting/git-push-lfs-missing-objects.md](../troubleshooting/git-push-lfs-missing-objects.md).
| `GH008` / LFS missing su `provtv` | OID LFS non presenti su quel remote | `git lfs fetch laraxot --all` → `git lfs push provtv --all` → push |

Playbook completo: [wiki/troubleshooting/git-push-lfs-missing-objects.md](../troubleshooting/git-push-lfs-missing-objects.md).

| `GH008` / LFS missing su `provtv` | OID LFS non presenti su quel remote | `git lfs fetch laraxot --all` → `git lfs push provtv --all` → push |

Playbook completo: [wiki/troubleshooting/git-push-lfs-missing-objects.md](../troubleshooting/git-push-lfs-missing-objects.md).

#### Regola per il futuro

Prima di un merge/rebase su questo repo, controllare sempre `git remote -v` e
sincronizzare **tutti** i remote elencati, non solo `origin`/`provtv`. Mai forzare
push distruttivi su storie scollegate: preferire `--allow-unrelated-histories` e
revisione manuale dei conflitti reali. In push: **FF + `--no-thin`**; LFS da sibling sano, non squash/reset.
revisione manuale dei conflitti reali. In push: **FF + `--no-thin`**; LFS da sibling sano, non squash/reset.
revisione manuale dei conflitti reali. In push: **FF + `--no-thin`**; LFS da sibling sano, non squash/reset.
revisione manuale dei conflitti reali. In push: **FF + `--no-thin`**; LFS da sibling sano, non squash/reset.

##### Caso User 2026-07-23 (unrelated)

`module_user_fila5`: `laraxot` tip `3ea7273a` (`0 0`); `provtv` **merge-base vuoto** → STOP (no merge/force).
Canon: [../User/docs/wiki/troubleshooting/git-push-dual-remote-unrelated.md](../troubleshooting/git-push-dual-remote-unrelated.md).


<a id="git-merge-conflict-inventory-eec30d92b1"></a>

## Git Conflict Inventory

Fonte `wiki/troubleshooting/git-merge-conflict-inventory.md`

- Date: 2026-04-28
- Owner: Modules/UI
- Files with conflict markers: 2

#### Files

- docs/strategy.md
- docs/studio_card_selector_implementation.md

#### Notes

- Inventory generated from `rg -l "^(<<<<<<<|=======|>>>>>>>)"`.
- Use this list as a volatile coordination map; re-open each file before editing because other agents may resolve items in parallel.
