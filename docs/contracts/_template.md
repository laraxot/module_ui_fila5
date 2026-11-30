---
<<<<<<< .merge_file_jBrmgL
type: contract
status: proposed
action: <FQCN>
=======
title: "Contratto — <Classe>"
type: contract
status: proposed
action: <FQCN>
module: UI
updated: YYYY-MM-DD
>>>>>>> .merge_file_PILXBq
---

# <operazione> — contratto comportamentale

<<<<<<< .merge_file_jBrmgL
Classe o superficie: `<FQCN>`  
Riferimento nel codice: `@contract docs/contracts/<file>.md`
=======
Regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`. Classe: `<FQCN>`. Riferimento nel codice: `@see docs/contracts/<file>.md` e `@contract docs/contracts/<file>.md` nel docblock della classe.
>>>>>>> .merge_file_PILXBq

## Input

- <input e validazione>

## Output

- <risultato osservabile>

## Invarianti

<<<<<<< .merge_file_jBrmgL
| ID | Regola | Verifica |
|---|---|---|
| `<MODULE>-INV-1` | <regola che deve restare vera> | <test o controllo ripetibile> |

Gli ID sono stabili: un test Pest li usa come `group` (`--group=<MODULE>-INV-1`).

## Effetti collaterali

- <scritture, eventi, chiamate esterne o nessuno>

## Errori

- `<eccezione/status>` — <condizione>
=======
| ID | Regola | Group Pest |
|---|---|---|
| `<SCOPE>-INV-1` | <regola che deve restare vera> | `<SCOPE>-INV-1` se un test Pest ha `->group('<SCOPE>-INV-1')`, altrimenti «— (non dimostrato)» |

Gli ID sono stabili: un test Pest li usa come `group` (`vendor/bin/pest --group=<SCOPE>-INV-1`).

## Effetti collaterali

- <scritture, eventi, chiamate esterne o nessuno, nell'ordine in cui avvengono>

## Errori

- `<eccezione/status>`: <condizione>
>>>>>>> .merge_file_PILXBq

## Non fa

- <confine esplicito del contratto>
<<<<<<< .merge_file_jBrmgL

=======
>>>>>>> .merge_file_PILXBq
