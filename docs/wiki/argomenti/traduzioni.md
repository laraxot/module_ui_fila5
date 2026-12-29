---
title: "UI · Traduzioni e lingue"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, ui, traduzioni]
qmd: "UI Traduzioni e lingue"
---

# UI · Traduzioni e lingue

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [Aggiornamento Traduzioni Modulo UI - Gennaio 2026](#translations-update-870180560a) · `translations-update.md`
  - variante [`translations-update-archive.md`](#translations-update-archive-ad1081b28f)
- [Alias](#translations-update-january-a12822fc2e) · `translations-update-january.md` · stato superseded

<a id="translations-update-870180560a"></a>

## Aggiornamento Traduzioni Modulo UI - Gennaio 2026

Fonte `translations-update.md`

#### Data Intervento
**2026-01-22** - Sistemazione traduzioni secondo regole DRY + KISS

#### Traduzioni Aggiunte

##### 1. `table_layout.actions.toggle.label`

**Problema**: La traduzione `ui::table_layout.actions.toggle.label` era mancante in alcune lingue.

**Soluzione**: Aggiunta la sezione `actions.toggle.label` mancante in tutte le lingue.

**Lingue aggiornate**:
- ✅ Italiano (it) - già presente
- ✅ Inglese (en) - già presente
- ✅ Spagnolo (es) - già presente
- ✅ Francese (fr) - già presente
- ✅ Tedesco (de) - già presente
- ✅ Portoghese Brasile (pt_BR) - già presente
- ✅ Portoghese Portogallo (pt_PT) - **AGGIUNTA**
- ✅ Arabo (ar) - **AGGIUNTA**
- ✅ Olandese (nl) - già presente
- ✅ Ceco (cs) - **AGGIUNTA**
- ✅ Russo (ru) - **AGGIUNTA**

**File modificati**:
- `lang/ar/table_layout_toggle_table.php`
- `lang/cs/table_layout_toggle_table.php`
- `lang/ru/table_layout_toggle_table.php`
- `lang/pt_PT/table_layout_toggle_table.php`

##### 2. Miglioramenti Traduzioni Esistenti

**Aggiunto campo `help` mancante** in `fields.layout` per tutte le lingue:

- ✅ Italiano: "Scegli il tipo di layout più adatto per visualizzare i dati"
- ✅ Inglese: "Choose the most suitable layout type to display the data"
- ✅ Spagnolo: "Elija el tipo de diseño más adecuado para visualizar los datos"
- ✅ Francese: "Choisissez le type de disposition le plus adapté pour afficher les données"
- ✅ Tedesco: "Wählen Sie den am besten geeigneten Layout-Typ zur Anzeige der Daten"
- ✅ Portoghese Brasile: "Escolha o tipo de layout mais adequado para visualizar os dados"
- ✅ Portoghese Portogallo: "Escolha o tipo de layout adequado para visualizar os dados"
- ✅ Arabo: "اختر نوع التخطيط المناسب لعرض البيانات"
- ✅ Olandese: "Kies het meest geschikte indelingstype om de gegevens weer te geven"
- ✅ Ceco: "Vyberte vhodný typ rozložení pro zobrazení dat"
- ✅ Russo: "Выберите подходящий тип макета для отображения данных"

##### 3. Traduzioni `icon_state.messages`

**Problema**: Le traduzioni `icon_state.messages.*` erano mancanti in tutte le lingue.

**Soluzione**: Aggiunta la sezione `messages` completa in tutti i file `icon_state.php`.

**Traduzioni aggiunte**:
- `invalid_state_instance` - Istanza di stato non valida
- `record_not_found` - Record non trovato
- `transition_completed.title` - Transizione completata
- `transition_completed.body` - La transizione di stato è stata completata con successo
- `transition_error.title` - Errore durante la transizione

**File creati/modificati**:
- `lang/it/icon_state.php` - **AGGIUNTA sezione messages**
- `lang/en/icon_state.php` - **AGGIUNTA sezione messages**
- `lang/de/icon_state.php` - **AGGIUNTA sezione messages**
- `lang/es/icon_state.php` - **CREATO file completo**
- `lang/fr/icon_state.php` - **CREATO file completo**
- `lang/pt_BR/icon_state.php` - **CREATO file completo**
- `lang/pt_PT/icon_state.php` - **CREATO file completo**
- `lang/ar/icon_state.php` - **CREATO file completo**
- `lang/nl/icon_state.php` - **CREATO file completo**
- `lang/cs/icon_state.php` - **CREATO file completo**
- `lang/ru/icon_state.php` - **CREATO file completo**

##### 4. Traduzioni `actions.test_action` e `actions.prova`

**Problema**: Le traduzioni `actions.test_action` e `actions.prova` erano mancanti in tutte le lingue tranne l'italiano.

**Soluzione**: Creati i file `actions.php` mancanti in tutte le lingue.

**Traduzioni aggiunte**:
- `confirm` - Conferma
- `cancel` - Annulla
- `test_action.title` - Azione di Test
- `test_action.body` - Questo è un messaggio di test per il record con ID: :id
- `prova.title` - Prova
- `prova.body` - Questo è un messaggio di prova per il record con ID: :id

**File creati**:
- `lang/en/actions.php` - **CREATO**
- `lang/es/actions.php` - **CREATO**
- `lang/fr/actions.php` - **CREATO**
- `lang/de/actions.php` - **CREATO**
- `lang/pt_BR/actions.php` - **CREATO**
- `lang/pt_PT/actions.php` - **CREATO**
- `lang/ar/actions.php` - **CREATO**
- `lang/nl/actions.php` - **CREATO**
- `lang/cs/actions.php` - **CREATO**
- `lang/ru/actions.php` - **CREATO**

**File modificati**:
- `lang/it/actions.php` - **AGGIUNTE traduzioni test_action e prova**

#### Regole Applicate

##### DRY (Don't Repeat Yourself)
- Eliminata duplicazione di chiavi non tradotte
- Raggruppamento logico per coerenza
- Struttura espansa completa per tutti i campi

##### KISS (Keep It Simple, Stupid)
- Traduzioni dirette e chiare
- Nomi descrittivi e intuitivi
- Struttura semplice e leggibile

##### Struttura Espansa Obbligatoria
Tutte le traduzioni seguono la struttura espansa:
```php
'field_name' => [
    'label' => 'Label',
    'placeholder' => 'Placeholder',
    'tooltip' => 'Tooltip',
    'help' => 'Help text',
],
```

#### Validazione

- ✅ PHPStan Level 10: Nessun errore
- ✅ Tutti i file di traduzione presenti in tutte le lingue
- ✅ Struttura espansa completa per tutti i campi
- ✅ Traduzioni appropriate e localizzate

#### Benefici Ottenuti

1. **Completezza**: Tutte le traduzioni necessarie presenti in tutte le lingue
2. **Coerenza**: Struttura uniforme tra tutte le lingue
3. **Manutenibilità**: Eliminazione di chiavi hardcoded
4. **Standard Compliance**: Rispetto delle regole di traduzione Laraxot

#### Collegamenti

- [Laraxot Translation Philosophy](../../../../Xot/docs/translation-philosophy.md)
- [Translation Standards](../../../../Xot/docs/wiki/reference/raccolta-funzionalita.md#translation-standards-dce886a952)
- [UI Module Documentation](../../../README.md)

*Intervento completato il: 2026-01-22*
*Conforme alle regole DRY + KISS*

<a id="translations-update-archive-ad1081b28f"></a>

Variante `translations-update-archive.md` di `translations-update.md`: nessuna riga in più.

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Aggiornamento Traduzioni Modulo UI - Gennaio 2026"
qmd: "ui translations update archive 1 md"
type: note
tags: [documentation]
~~~

</details>


<a id="translations-update-january-a12822fc2e"></a>

## Alias

Fonte `translations-update-january.md` · stato superseded

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "translations-update-january (alias)"
status: superseded
superseded_by: "./translations-update.md"
type: alias
updated: 2026-11-24
qmd: "ui translations-update-january alias"
~~~

</details>

Contenuto consolidato in [./translations-update.md](#translations-update-870180560a).
