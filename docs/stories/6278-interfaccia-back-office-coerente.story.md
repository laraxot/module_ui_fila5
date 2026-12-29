---
title: "Interfaccia del back office coerente e manuali con schermate vere"
type: story
status: in-progress
created: 2026-12-28
updated: 2026-12-28
tags: [ui, ux, filament, manuali, bmad, second-brain]
qmd: "interfaccia back office coerente pulsanti etichette form filtri manuali screenshot 28 dicembre"
issues: ["quaeris-tv/base_quaeris_fila5#1315", "quaeris-tv/base_quaeris_fila5#1337"]
discussions: []
---

# 6278 - Interfaccia del back office coerente e manuali con schermate vere

## Context and Problem Statement

Come utente del back office voglio pulsanti, etichette e form uguali in ogni modulo, per capire a colpo d'occhio cosa posso fare.
Come chi legge i manuali voglio schermate vere e recenti, per ritrovare a video quello che leggo.

## Decision Drivers

- Base `91f5b652`. Applicazione avviata in locale (PHP 8.4, MariaDB usa-e-getta, soli dati sintetici), super-admin sintetico.
- 423 rotte GET dei pannelli censite; le pagine raggiungibili aperte in Chromium a 1440 px, con stato HTTP, etichette,
  pulsanti e axe (WCAG A/AA).
- Regole: [linee guida dell'interfaccia](../linee-guida-interfaccia.md); file minimi dei manuali: punto 5 della
  [convenzione dei Markdown](../../../../../docs/agenti-e-operazioni/rules/convenzione-file-md-rule.md).

## Considered Options

1. Correggere ogni pagina per conto suo.
2. Correggere le classi base e le regole comuni, poi modulo per modulo solo ciò che resta (scelta).

## Decision Outcome

Vince la 2: la stessa correzione vale per tutti i pannelli e le regole stanno in un documento solo.

| Trovato a video | Causa | Correzione nella base |
|---|---|---|
| Pulsanti primari verde menta con testo scuro | `Color::hex()` ricalcola la luminosità: `#007A52` non arrivava mai a video | `generateV3Palette()` in `PaDesignColorsAction` |
| «Reimposta» dei filtri rosso pieno, come «Elimina» | Colore predefinito di Filament unito al pulsante imposto da `LangServiceProvider` | Link grigio in `XotServiceProvider` |
| Tre righe di comandi prima dei dati in ogni elenco | Filtri sempre aperti e cambio vista da solo nell'intestazione | Filtri e cambio vista nella barra della ricerca (`HasXotTable`) |
| Colonna ID larga metà tabella, le altre schiacciate | `grow()` su tutte le colonne | Tolto da `LangServiceProvider` |
| Cache e Lock Cache rispondono 500 | Ordinamento fisso su `id`, colonna che non esiste | Chiave primaria del modello |
| «Nuovo Pagina», «Nuovo Section» | «Nuovo» non concorda e mancano i nomi singolari | «Crea :label»; nomi singolari modulo per modulo |

Nei moduli, oltre a etichette, sezioni nei form e un solo pulsante primario per pagina:

| Modulo | Difetto corretto |
|---|---|
| Job | Aprire «Monitoraggio della coda» avviava un worker (#1332); modificare un'attività pianificata disattivata dava 500 |
| Quaeris | Creare o modificare un grafico dentro un sondaggio dava 500; «Valuta» non faceva niente in due pagine; date del calendario sempre rifiutate nell'elenco Comuni; pulsanti bianchi su bianco nel cruscotto qualità |
| Notify | Creare un modello di notifica falliva sempre; l'elenco notifiche dava 500 con un `id` vuoto |
| Media | «Converti» apriva una pagina senza comandi |
| Lang | Il cambio lingua dei testi era un pulsante morto; «Elimina» non eliminava |
| User | «Nuovi utenti» contava gli accessi; ricerca degli accessi recenti in errore SQL; UUID al posto dei nomi |
| Cms | «[object Object]» nel nome dei contenuti di pagina |
| Xot | Password e token in chiaro in «Ambiente»: ora coperti, si leggono su richiesta |

Unione con il lavoro parallelo su `dev` (story 6273, 6274): stub dei manuali di Xot adottati come unico prototipo,
collisioni risolte leggendo le due versioni.

### Unione con i manuali riordinati (PR 1359) e con la piattaforma Viveracqua (PR 1361)

Ordine: 1359, 1361, 1360. Prima i percorsi delle cartelle, poi la logica nuova, per ultima l'interfaccia che si adatta a entrambe.

| Punto in conflitto | Cosa voleva ciascuno | Versione unita e perché |
|---|---|---|
| Manuali | 1359: percorsi `docs/contracts/` e date di creazione; 1360: testi con schermate vere | Testi e schermate della 1360 con percorsi e date della 1359; PDF rigenerati, un'impronta non si unisce a mano |
| Ingresso dei manuali di 7 moduli | dev (#1337): solo `index.md`, permessi letti dal codice; 1360: pagine per ruolo con schermate nuove | Ingresso unico di dev con i nomi di menu e le schermate della 1360; non ripristinati README, user, admin, superadmin e user-manual |
| Variabile per la posta cifrata | 1360: `MAIL_SCHEME`; dev: `MAIL_ENCRYPTION` | `MAIL_ENCRYPTION`: è quella letta da `config/mail.php` |
| Assegnazioni CATI | 1361: rilevazione scritta a mano, lotto con anteprima ed esito; 1360: elenco delle rilevazioni note, struttura comune | Elenco delle rilevazioni con «Dichiara un'altra rilevazione», riservato a chi può assegnare; il lotto resta intero |
| Pulsante «Mostra assegnazioni» | In fondo al modulo nelle due versioni | Sotto rilevazione e giorno: in fondo sembrava parte del lotto |
| Piano di campionamento | 1361: versioni del piano e scaricamento; 1360: introduzione breve, avvisi e numeri all'italiana | Tutto quanto, in una pagina sola |
| Tabella dei risultati | 1361: componente guidato dai dati; 1360: tabella comune | Il componente della 1361 disegna la tabella della 1360: stesse chiamate, un solo aspetto |

Rinunce: negli ingressi dei 7 moduli l'elenco delle schermate (resta in `screenshots.json`) e i codici interni delle vecchie prove; il pulsante «Verifica worker» di Job, tolto su `dev` e non ripristinato; lo stile `fi-ta` scritto a mano nella tabella della 1361.

### Dopo l'unione: filtro per gestore

La suite completa ha trovato due pagine (`QualityDashboardPage`, `ReportDeliveriesPage`) che toglievano `CustomerScope` per
leggere i nomi delle indagini. Non serviva: per il super-admin lo scope non filtra, per gli altri il filtro è quello voluto.
Le query ora passano dallo scope, invece di aggiungere un'eccezione a `BuildTenantScopeBypassCensusAction::APPROVED`.

### Confirmation

- `bin/capture-manuals.cjs` fotografa e registra la provenienza; `bin/check-manuals-provenance.py` controlla anche i file minimi.
- Test: `Modules/Xot/tests/Unit/Filament/PanelTableDefaultsTest.php`.

### Consequences

- Colore dei pannelli: `#007A52` (palette PA) contro il blu `#0071b0` del logo e di `color_primary`. Scelta di marchio di Marco.
- AI è spento in `modules_statuses.json`: le sue schermate sono di un'altra installazione, dichiarate nel manuale.
- Non provati a video: ruoli diversi dal super-admin, salvataggi e invii reali, inglese e tedesco, telefono.
- Restano: codici di blocco senza traduzione in Quaeris, attività pianificate che nessun codice esegue, campi riusabili
  per email, telefono e cliente (story 6273), badge «0» su «Filtra».
