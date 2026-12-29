---
title: "Manuale UI"
type: manuals-index
status: active
module: UI
audience: utente, amministratore, super-admin, agente AI
created: 2026-12-26
updated: 2026-12-29
issues: [1337, 1290]
qmd: "manuale ui indice ingresso pannello ruoli menu problemi"
---

# Manuale UI

UI è la **libreria di componenti** usata dagli altri moduli: pulsanti, tabelle, widget. Non è un gestionale: nel suo pannello c'è una sola impostazione.

## In breve

- **Dove**: pannello `/ui/admin`, accesso da `/ui/admin/login`
- **Per chi**: sviluppatori; il super-admin per l'unica impostazione
- **Non fa**: non dà permessi e non ha pagine web o API proprie

## Cosa vuoi fare?

| Voglio… | Vai a |
|---|---|
| Mostrare o nascondere il selettore chiaro/scuro | [Impostazioni](manuale-utente.md#impostazioni) |
| Recuperare la password | [Recupero della password](manuale-utente.md#recupero-della-password) |
| Capire chi può entrare | [Chi può entrare](manuale-utente.md#chi-può-entrare) |

## Chi può fare cosa

| Chi sei | Cosa puoi fare |
|---|---|
| Ospite e utente | Vede i componenti dentro le altre pagine. Nessuna azione qui |
| `ui::admin` | Entra nel pannello e supera le policy del modulo. Non vede le Impostazioni |
| `super-admin` | Tutto, compresa l'impostazione del tema chiaro/scuro |

## Voci del pannello

| Voce del menu | A cosa serve | Codice |
|---|---|---|
| Dashboard | Panoramica delle sezioni a cui hai accesso | [Dashboard](../../app/Filament/Pages/Dashboard.php) |
| Impostazioni | Interruttore del selettore tema chiaro/scuro, acceso di default | [SettingPage](../../app/Filament/Pages/SettingPage.php) |

## Se qualcosa non va

| Cosa vedi | Perché | Cosa fare |
|---|---|---|
| Non vedi il selettore chiaro/scuro | È stato spento nelle Impostazioni | Chiedi al super-admin |
| Non vedi le Impostazioni | Sono solo del super-admin | Non è un guasto |

## Limiti e stato delle prove

- Le 4 schermate del manuale completo sono del 28 dicembre 2026, prese da super-admin su un'istanza di prova con dati sintetici; date, rotte e impronte in [screenshots.json](screenshots.json). Si rifanno con `node bin/capture-manuals.cjs UI`. L'invio dell'email di recupero e l'effetto dell'interruttore non sono stati provati.
- Prova per ruolo e prova di accessibilità non ancora eseguite.

## Dove guardare nel codice

Percorsi dalla radice del repository, utili anche agli agenti AI.

- `laravel/Modules/UI/app/Datas/UIConfigData.php`: valore `dark_mode_switcher_enabled`
- `laravel/Modules/UI/app/Filament/Widgets/DarkModeSwitcherWidget.php`: selettore del tema
- `laravel/Modules/UI/app/Models/Policies/UiBasePolicy.php`: chi supera i permessi

## PDF derivato

`manuale-utente.pdf` in questa cartella e' rigenerato il 2026-12-28 da `manuale-utente.md` con `bin/build-manuals-pdf.py` (base dev addbc54200, sha256 fonte: fb8688590f9463e6f21c185450f8cd6dc72a9a756e0c89cc0ffa3f8a8e118c22); la fonte canonica resta il Markdown.

## Pagine confluite qui

Il 2026-12-28 (#1337) i contenuti ancora validi di `user-manual.md` sono stati riuniti in questa pagina. I testi originali si leggono con
`git show 6d27d611d0:<percorso del file>`.

Il 2026-12-29 (#1314) sono state tolte le pagine modello tornate con la sincronizzazione dei moduli (nessuna schermata, ruoli di altri progetti): elenco e testi in `docs/qualita/audits/documenti-consolidati-nelle-raccolte.csv`.

---

[Tutti i manuali](../../../../../docs/manuals/index.md) · [Regole dei file Markdown](../../../../../docs/agenti-e-operazioni/rules/convenzione-file-md-rule.md)
