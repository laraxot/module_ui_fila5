---
<<<<<<< .merge_file_Wf4p9i
title: "Contratti — UI"
type: index
owner: UI
updated: 2026-11-24
qmd: "UI contract comportamentali assenti blocchi layer condiviso presentazione"
---

# Contratti — UI

Un contract descrive una singola operazione che muove denaro, dati personali, permessi o produce effetti irreversibili. Standard: [contract-authoring-standard](../../../Xot/docs/contracts/contract-authoring-standard.md); governance: [ADR 0012](../../../Xot/docs/adr/0012-behavioral-contract-governance.md).

## Stato

**Nessun contract formale in UI.** Motivo: il modulo è il layer di presentazione condiviso e le sue 6 Action (`app/Actions/`) leggono o compongono dati di vista (blocchi, icone, mappatura giorni, dati utente per l'interfaccia, calendario del pannello): nessuna scrive dati, cambia permessi o ha effetti irreversibili. Le decisioni di confine (UI non autorizza dati di dominio, blocchi localizzati dal CMS) stanno negli ADR: [adr/INDEX.md](../adr/index.md).

Se in futuro un'Action UI inizierà a scrivere dati o a decidere accessi, va aggiunto un contract nel formato a sei sezioni (`## Input`, `## Output`, `## Invarianti`, `## Effetti collaterali`, `## Errori`, `## Non fa`) con frontmatter `type: contract` e `action: "Modules\\UI\\Actions\\..."`, e un ID `UI-<AREA>-INV-<N>` per ogni invariante.

## File presenti

<<<<<<< .merge_file_2x04md
- [INDEX.md](INDEX.md): registro operativo e backlog
- [_template](_template.md): template
=======
title: "Contratti"
type: index
tags: [contracts, actions, interfaces]
created: 2026-11-18
updated: 2026-11-18
---

# Contratti

## Metodo Harness

Un contratto descrive una singola operazione pubblica con effetti collaterali, chiamate esterne o invarianti di dominio. Documenta il comportamento osservabile, inclusi errori e non-goals, senza trasformare ogni metodo interno in un contratto.

Ogni invariante ha un ID stabile nel formato `UI-INV-N`; il test Pest corrispondente usa lo stesso ID come group. La classe implementatrice deve contenere `@contract docs/contracts/<file>.md`; contratto, codice e test cambiano nello stesso commit.

Cosa promette la superficie pubblica di questo pacchetto: le Action che scrivono dati, chiamano servizi esterni o hanno
effetti collaterali, e le interfacce (`app/Contracts`). Regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`.

## Contratto di comportamento di un'Action

Un file per Action, nome in kebab-case della classe (`create-ticket-action.md`), frontmatter `type: contract` e
`action: <FQCN>`, e queste sei sezioni nell'ordine:

```markdown
## Input
## Output
## Invarianti
## Effetti collaterali
## Errori
## Non fa
```

Il docblock dell'Action rimanda al file con la riga `Contratto di comportamento: docs/contracts/<file>.md`.
Chi cambia il comportamento aggiorna il contratto nello stesso commit.

## Contratti

>>>>>>> .merge_file_ccyf9Y
=======
- [index.md](index.md): registro operativo e backlog
- [_template](template.md): template
>>>>>>> .merge_file_5e00dy
