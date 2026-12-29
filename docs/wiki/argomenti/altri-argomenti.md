---
title: "UI · Altri argomenti"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, ui, altri-argomenti]
qmd: "UI Altri argomenti"
---

# UI · Altri argomenti

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [Glossario di dominio UI](#glossary-d3ab3df725) · `glossary.md`

<a id="glossary-d3ab3df725"></a>

## Glossario di dominio UI

Fonte `glossary.md`

Le parole del modulo e dove stanno nel codice. Se glossario e codice divergono, vale il codice. Percorsi relativi a `laravel/Modules/UI/`.

| Termine | Significato | Nel codice |
|---|---|---|
| Blocco | Componente di rendering di una sezione di pagina. | `app/View/Components/Render/Block.php` |
| Dati localizzati del blocco | Parametri della vista, delegati a Cms solo se quella classe esiste. | `app/Actions/Block/GetLocalizedBlockDataAction.php` |
| Delega Cms | UI non importa Cms: usa il nome della classe come stringa. | [adr/0004-optional-cms-delegation-for-block-data.md](../../adr/0004-optional-cms-delegation-for-block-data.md) |
