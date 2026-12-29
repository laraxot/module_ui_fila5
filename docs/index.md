---
created: 2026-01-20
title: "UI: Documentazione"
type: index
status: active
updated: 2026-11-16
tags: [docs, ui]
qmd: "ui documentazione indice naming debt kebab-case wiki bmad"
---

# UI: Documentazione

Ingresso del modulo UI. Nomi: kebab-case, **senza date** nel filename
([55-md-conventions](../../../../bashscripts/docs/prompts/55-md-conventions.md)).
`INDEX.md` (maiuscolo) e' stub superseded → questo file.

## Orientamento

- [completion-status.md](wiki/reference/raccolta-funzionalita.md#completion-status-0650aa3402) — cosa manca
- [wiki/index.md](./wiki/index.md) — wiki locale
- [theme-build.md](wiki/reference/raccolta-interfaccia-parte-f.md#theme-build-d4499c2ee4) — build tema
- [bmad/](./bmad/) — story e decisioni BMAD
- [tasks/tasks-index.md](./tasks/tasks-index.md) — task aperti

## Debito naming (flag)

File con date/mesi nel nome ancora presenti (non cancellare; marca `superseded` +
canonico senza data via [docs-clean.md](../../../../bashscripts/docs/prompts/docs-clean.md)):

- `audits/quality-gates.md`
- `bugfix-*-2025-01-27.md` (+ copie in `archive/`)
- `phpstan-fixes.md` (canon; snapshot month → `*-historical.md` + stub)
- `translations-update.md` / `translations-update-january.md`
- `wiki/troubleshooting/*-2026-*.md`
- collisione case: `ARCHITECTURE_2025.md` / `architecture-2025.md` / `architecture_2025.md`

```bash
python3 -I bashscripts/tools/docs/md-filenames.py check --paths laravel/Modules/UI/docs
```

## Mappa delle cartelle

Elenco generato dall'audit qualita' (issue #64): ogni cartella di `docs/` con il numero di file `.md`.
Le cartelle di import grezzo (`raw/`, `root-*-files/`), immagini e log sono escluse.

| Cartella | File .md |
|---|---|
| [`actions/`](actions/) | 3 |
| [`archive/`](archive/) | 140 |
| [`audits/`](wiki/reference/raccolta-verifiche.md) | 1 |
| [`bmad/`](bmad/README.md) | 52 |
| [`bugfix/`](wiki/argomenti/errori-risolti.md) | 4 |
| [`charts/`](wiki/argomenti/dati.md) | 6 |
| [`clean-code/`](clean-code/) | 1 |
| [`components/`](components/) | 5 |
| [`concepts/`](wiki/argomenti/filament.md) | 1 |
| [`ecc/`](wiki/argomenti/documentazione-e-agenti.md) | 2 |
| [`epics/`](epics/) | 1 |
| [`filament/`](wiki/reference/raccolta-interfaccia-parte-a.md) | 3 |
| [`icons/`](icons/) | 1 |
| [`investigation/`](wiki/reference/raccolta-funzionalita-parte-a.md) | 1 |
| [`lessons-learned/`](lessons-learned/) | 1 |
| [`wiki/llm-wiki/`](wiki/reference/raccolta-conoscenza.md#index-f8a87b09f0) | 4 |
| [`prompts/`](prompts/) | 4 |
| [`quality-analysis/`](quality-analysis/) | 1 |
| [`roadmap/`](wiki/argomenti/prodotto-e-roadmap.md#index-b9770007b1) | 34 |
| [`standards/`](wiki/reference/raccolta-funzionalita.md#readme-5aa908a6af) | 6 |
| [`stories/`](stories/) | 37 |
| [`tasks/`](tasks/) | 9 |
| [`themes/`](themes/) | 2 |
| [`wiki/`](wiki/index.md) | 119 |

## Contenuto fuso (origine: INDEX)

- [Purpose](wiki/reference/raccolta-funzionalita.md#purpose-8379d77865)
- [BMAD](wiki/reference/raccolta-storie-e-requisiti.md#00-index-0e6117235f)
- [ECC](wiki/argomenti/documentazione-e-agenti.md#00-index-f2ea291f2e)
- [Audit](wiki/argomenti/documentazione-e-agenti.md#audit-47e20ca7c9)
- [Piano di miglioramento](./bmad/piano-miglioramento.md)
