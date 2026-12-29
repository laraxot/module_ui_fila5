---
title: "Linee guida dell'interfaccia del back office"
type: guide
tags: [ui, ux, filament, pulsanti, etichette, form, tabelle, coerenza]
created: 2026-12-28
updated: 2026-12-28
qmd: "linee guida interfaccia back office pulsanti colori etichette form tabelle filtri widget coerenza"
issues: ["quaeris-tv/base_quaeris_fila5#1315", "quaeris-tv/base_quaeris_fila5#1337"]
discussions: []
---

# Linee guida dell'interfaccia del back office

Valgono per tutti i pannelli. Le regole marcate «base» sono già applicate dalle classi comuni e non si ripetono nei moduli.

## Pulsanti

| Dove | Regola |
|---|---|
| Intestazione della pagina | **Un solo** pulsante pieno primario: l'azione che la pagina serve a fare. Gli altri `->color('gray')`. Più di tre azioni secondarie, o più esportazioni, stanno in un `ActionGroup` con etichetta |
| Righe di una tabella | Solo icone (`->iconButton()`) con `->tooltip()`. Oltre tre azioni, le altre in un `ActionGroup` |
| Rosso (`danger`) | Solo azioni che cancellano, disattivano o revocano, sempre con `->requiresConfirmation()` |
| `success`, `warning`, `info` | Stati (badge, avvisi), non pulsanti |
| Etichetta | Verbo e oggetto («Crea grafico», «Esporta in CSV»), iniziale maiuscola solo sulla prima parola |
| Blade | `<x-filament::button>`, mai `<button>` con classi proprie |

- Base: «Crea :label» nei titoli e nei pulsanti di creazione, perché «Nuovo» non concorda con i nomi femminili.
- Base: il verde primario è quello della palette PA (`#007A52`), costruito in `PaDesignColorsAction`.

## Etichette

- Ogni Resource ha `label` (singolare) e `plural_label` nel suo file di lingua: da lì vengono titoli, briciole e pulsanti.
- Il titolo di un elenco è al plurale, quello di una scheda al singolare.
- Niente inglese in un'etichetta italiana, salvo i nomi propri (OAuth, Webhook). Niente chiavi o codici grezzi a video.
- La chiave si aggiunge in tutte le lingue che il file ha già.

## Tabelle

- Base: filtri nel pannello del pulsante «Filtra», accanto alla ricerca. Chi li vuole aperti ridefinisce `getTableFiltersLayout()`.
- Base: ordinamento di partenza sulla chiave primaria del modello, qualunque nome abbia.
- Prima colonna: il nome che una persona riconosce. L'ID è l'ultima colonna o è nascosto (`toggleable(isToggledHiddenByDefault: true)`).
- Stati ed enumerazioni come badge con l'etichetta tradotta, date nel formato di base, UUID mai in chiaro se c'è un nome.
- Stato vuoto con titolo e frase che dice cosa fare.

## Form

- Oltre sei campi: `Section` con titolo e descrizione, due colonne su schermo largo.
- Prima di scrivere un campo, cercare quello riutilizzabile in `Modules/UI/app/Filament/Forms/Components` e in `Modules/Xot`.
  Un gruppo di campi uguale in due form diventa un componente.
- Un colore usa `ColorPicker`, una data `DatePicker`, un sì/no `Toggle`; un identificativo si sceglie da un `Select` con ricerca, non si scrive a mano.

## Widget

- Una dashboard risponde a una domanda: numeri in alto, grafici sotto, elenchi in fondo. Se il modulo non ha dati propri basta la panoramica del pannello.
- Un widget senza dati dice cosa manca e come ottenerlo.
