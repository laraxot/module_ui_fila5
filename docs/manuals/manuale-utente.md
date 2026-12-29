---
title: "Manuale utente — UI"
type: user-manual
status: active
module: UI
screenshot: assets/login.webp
created: 2026-11-25
updated: 2026-12-28
qmd: "manuale utente ui pannello admin dashboard impostazioni selettore tema screenshot reali"
---

# Manuale d'uso — UI

Questo manuale descrive il pannello del modulo **UI**, su `/ui/admin`. Ogni schermata è una cattura reale, con data e
rotta nella didascalia e la sua impronta in [screenshots.json](screenshots.json).

## Scopo

UI è la libreria di componenti di interfaccia usata dagli altri moduli. Non è un gestionale: il suo pannello ha solo la
**Dashboard** e le **Impostazioni**. Il modulo non ha pagine pubbliche (`routes/web.php` e `routes/api.php` sono vuoti).

## Accesso

Apri `/ui/admin/login`.

![Pagina di accesso al pannello UI](assets/login.webp)

*Figura: pagina di accesso al pannello UI — schermata reale del 28 dicembre 2026 (`/ui/admin/login`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

La scheda ha il logo, il titolo **Accedi** e questi elementi:

- **Email** (obbligatoria, asterisco rosso);
- **Password** (obbligatoria), con il pulsante **Mostra password**;
- il collegamento **Hai smarrito la password?**;
- la casella **Ricordami**;
- il pulsante **Accedi**.

Non c'è un collegamento di registrazione: nel provider condiviso `->registration()` è commentato
(`Xot/app/Providers/Filament/XotBasePanelProvider.php:89`).

### Chi può entrare

Il pannello ha id `ui::admin`. `BaseUser::canAccessPanel()` (`User/app/Models/BaseUser.php`) ammette:

- il **super-admin**, sempre;
- chi ha uno dei ruoli `ui::admin`, `ui::operator`, `ui::supervisor` o `ui::reader`. Gli ultimi tre entrano con i soli
  permessi concessi dalle policy del modulo.

`UiBasePolicy::before()` (`app/Models/Policies/UiBasePolicy.php:27`) concede ogni abilità al super-admin e a `ui::admin`.
La pagina **Impostazioni** è più stretta: la vede solo il super-admin (`SuperAdminOnlyTrait::canAccess()` in
`Xot/app/Filament/Traits/SuperAdminOnlyTrait.php`).

## Recupero della password

Da «Hai smarrito la password?» si apre `/ui/admin/password-reset/request`.

![Richiesta di recupero password](assets/password-reset-request.webp)

*Figura: richiesta di recupero password — schermata reale del 28 dicembre 2026 (`/ui/admin/password-reset/request`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

La scheda mostra il titolo **Hai smarrito la password?**, il collegamento **torna al login**, il campo **Email**
(obbligatorio) e il pulsante **Invia email**. La funzione è attiva per `->passwordReset()`
(`XotBasePanelProvider.php:90`). L'invio non è stato provato: la cattura mostra solo il modulo vuoto.

## Com'è fatto il pannello dopo l'accesso

Dashboard e Impostazioni hanno la stessa cornice:

- **in alto**: una freccia indietro, il logo, un'icona arancione (non identificata nelle fonti lette) e, a destra,
  l'avatar con le iniziali dell'utente (generato in locale da `InitialsAvatarProvider`, `XotBasePanelProvider.php:94`);
- **menu laterale**: l'intestazione **Ui · Amministrazione**, la voce **Dashboard**, il gruppo richiudibile
  **Configurazione** con la voce **Impostazioni**, e in fondo il collegamento **Pannello principale**.

## Dashboard

`/ui/admin`.

![Dashboard del pannello UI con la sola sezione Impostazioni](assets/dashboard.webp)

*Figura: dashboard del pannello UI con la sola sezione Impostazioni — schermata reale del 28 dicembre 2026 (`/ui/admin`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

Il riquadro **Panoramica pannello** elenca le sezioni che puoi aprire: qui solo **Impostazioni**, che vede il
super-admin. Viene da [PanelOverviewWidget](../../../Xot/app/Filament/Widgets/PanelOverviewWidget.php), comune a tutti i pannelli.

## Impostazioni

`/ui/admin/setting`. Solo super-admin.

![Impostazioni del modulo UI con il selettore del tema](assets/setting.webp)

*Figura: impostazioni del modulo UI con il selettore del tema — schermata reale del 28 dicembre 2026 (`/ui/admin/setting`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

Un solo campo, più il pulsante **Salva**:

| Campo | Cosa fa |
|---|---|
| **Mostra il selettore tema chiaro/scuro** (interruttore, acceso nella cattura) | Se spento, il selettore tema chiaro/scuro sparisce dal pannello e dai temi (testo di aiuto sotto il campo). |

Il valore è la chiave `dark_mode_switcher_enabled` del file di configurazione del tenant `config/{tenant}/ui.php`
(`app/Datas/UIConfigData.php`); il default è **acceso**, quindi finché nessuno salva non cambia nulla.
`DarkModeSwitcherWidget::canView()` legge questo valore (`app/Filament/Widgets/DarkModeSwitcherWidget.php:62`).
Dopo **Salva** la pagina mostra la notifica «Impostazioni salvate» (`BaseSettingPage::save()`,
`Xot/lang/it/base_setting.php`); questa notifica non è nelle catture.

## Cosa non è verificato

- **Salva** nelle Impostazioni e **Invia email** nel recupero password: non premuti durante la cattura.
- I ruoli diversi dal super-admin: descritti dal codice, non provati a video.

## Fonti verificabili

- Catture e provenienza: [screenshots.json](screenshots.json), `assets/*.webp`
- Pannello: [AdminPanelProvider](../../app/Providers/Filament/AdminPanelProvider.php), [Dashboard](../../app/Filament/Pages/Dashboard.php), [SettingPage](../../app/Filament/Pages/SettingPage.php)
- Configurazione: [UIConfigData](../../app/Datas/UIConfigData.php), [DarkModeSwitcherWidget](../../app/Filament/Widgets/DarkModeSwitcherWidget.php)
- Altri documenti del modulo: [filosofia](../wiki/reference/raccolta-conoscenza.md#philosophy-7b0270b522), [componenti form](../wiki/reference/raccolta-funzionalita.md#documenti-condensati-a67bf47cb7)

## Riferimenti semantici per gli agenti AI (@see)

Percorsi verificati che il manuale descrive; usarli per aprire il codice
esatto invece di ricercarlo.

@see laravel/Modules/UI/app/Providers/Filament/AdminPanelProvider.php
@see laravel/Modules/UI/app/Filament/Pages/Dashboard.php
@see laravel/Modules/UI/app/Filament/Pages/SettingPage.php
@see laravel/Modules/UI/app/Filament/Widgets/DarkModeSwitcherWidget.php
@see laravel/Modules/UI/app/Datas/UIConfigData.php
@see laravel/Modules/UI/docs/manuals/screenshots.json
@see laravel/Modules/Xot/app/Filament/Widgets/XotBaseWidget.php
@see laravel/Modules/Xot/app/Providers/Filament/XotBasePanelProvider.php
