---
title: "UI · Funzionalita parte a"
type: reference
qmd: "UI Funzionalita parte a indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
created: 2026-12-23
updated: 2026-12-24
---

# UI · Funzionalita parte a

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [studio card selector implementation](#studio-card-selector-implementation-69ac4d20e1) · `studio_card_selector_implementation.md`
- [Sostenibilità: responsabilità UI](../../../../Geo/docs/wiki/reference/raccolta-funzionalita-parte-a.md#sustainability-and-funding-df458da2ac) · `sustainability-and-funding.md`
- [transclass rule](#transclass-rule-fe34221547) · `transclass_rule.md`
- [lang service provider](#lang-service-provider-261879e766) · `translations/lang-service-provider.md`
- [validation files multilingua](#validation-files-multilingua-aeb49cf179) · `validation-files-multilingua.md`
- [validation files multilingua](#validation-files-multilingua-74e41b7c8f) · `validation_files_multilingua.md`

<a id="studio-card-selector-implementation-69ac4d20e1"></a>

## studio card selector implementation

Fonte `studio_card_selector_implementation.md`

Testo uguale o quasi a [studio card selector implementation](raccolta-funzionalita.md#studio-card-selector-implementation-caa85c8e7a). Originale: `git show f6c6bfbc93:laravel/Modules/UI/docs/wiki/reference/raccolta-funzionalita-parte-a.md`.

Righe presenti solo qui:


**Modulo <nome progetto>**

**Last Updated**: January 2025


<a id="sustainability-and-funding-df458da2ac"></a>

## Sostenibilità: responsabilità UI

Fonte `sustainability-and-funding.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Sostenibilità: responsabilità UI"
type: bmad-reference
status: decision-input
updated: 2026-10-15
tags: [ui, sustainability, bmad, accessibility]
qmd: "confine ui ui"
~~~

</details>

<!--
gateguard: supersedes thin pointer; linked from how-to-sustain.md;
user verbatim: "studia come potremmo sostenere il progetto e documenta tutto dentro le cartelle docs dentro i moduli e dentro i temi , fa tutto con bmad + second brain"
-->

# Confine UI

Pattern condivisi per loghi partner, disclosure e CTA devono rispettare
contrasto, focus, reflow, text spacing e alt text. Niente componenti «ad slot»
o caroselli forzati.

## Post-GO

- Componenti sobri tipizzati (logo + nome + link opzionale).
- Stati disabled/assenti senza layout rotto.
- Preferire lista accessibile a griglia banner.

## SSoT

- [ux-design.md](../../../../bmad-output/footer-sponsorship/ux-design.md)
- [how-to-sustain.md](../../../../bmad-output/footer-sponsorship/how-to-sustain.md)

## Dossier sostenibilità (SSoT)

- [project-sustainability](../../../../bmad-output/project-sustainability/README.md)
- Ponte: [how-to-sustain.md](../../../../bmad-output/footer-sponsorship/how-to-sustain.md)


<a id="transclass-rule-fe34221547"></a>

## transclass rule

Fonte `transclass_rule.md`

Testo uguale o quasi a [transclass rule](raccolta-architettura.md#transclass-rule-61a52e575b). Originale: `git show f6c6bfbc93:laravel/Modules/UI/docs/wiki/reference/raccolta-funzionalita-parte-a.md`.


<a id="lang-service-provider-261879e766"></a>

## lang service provider

Fonte `translations/lang-service-provider.md`

# Gestione delle Traduzioni con LangServiceProvider

## Collegamenti Bidirezionali
- [Best Practices UI](raccolta-conoscenza.md#best-practices-85c42c903f)
- [Errori Comuni UI](raccolta-interfaccia-parte-f.md#filament-components-errors-489a9e5045)
- [Form Schema Rules](../form-schema-rules.md)
- [Convenzioni di Naming](raccolta-funzionalita.md#convenzioni-naming-campi-d3fb5dad2d)

## Regola: No Label Method

### ❌ NON FARE
```php
Forms\Components\TextInput::make('first_name')
    ->label('Nome')  // ❌ Non usare il metodo label()
    ->placeholder('Inserisci il nome');

Forms\Components\TextInput::make('first_name')
    ->label(trans('prefix.fields.first_name.label'))  // ❌ Non usare neanche trans()
    ->placeholder('Inserisci il nome');
```

### ✅ FARE
```php
Forms\Components\TextInput::make('first_name')  // ✅ Il LangServiceProvider gestirà automaticamente la label
    ->placeholder('Inserisci il nome');
```

## Struttura File di Traduzione

```php
// lang/it/module-name.php
return [
    'fields' => [
        'first_name' => [
            'label' => 'Nome',
            'placeholder' => 'Inserisci il nome',
            'help' => 'Inserisci il tuo nome di battesimo',
        ],
    ],
];
```

## Motivazioni

1. **Centralizzazione**:
   - Tutte le traduzioni sono gestite centralmente
   - Evita duplicazione di stringhe
   - Facilita la manutenzione

2. **Convenzioni**:
   - Struttura standardizzata dei file di traduzione
   - Naming consistente delle chiavi
   - Pattern predefiniti per i campi

3. **Automazione**:
   - LangServiceProvider gestisce automaticamente le label
   - Riduce il codice boilerplate
   - Previene errori di inconsistenza

4. **Internazionalizzazione**:
   - Supporto multilingua semplificato
   - Gestione coerente delle traduzioni
   - Facilità di aggiunta nuove lingue

## Come Funziona

1. **Registrazione Automatica**:
   - LangServiceProvider registra i file di traduzione
   - Scansiona le directory dei moduli
   - Carica le traduzioni in base alla lingua corrente

2. **Convenzioni di Naming**:
   - `fields.{field_name}.label`: Label del campo
   - `fields.{field_name}.placeholder`: Placeholder del campo
   - `fields.{field_name}.help`: Testo di aiuto
   - `fields.{field_name}.hint`: Suggerimento

3. **Risoluzione Label**:
   - Campo: `first_name`
   - Modulo: `Patient`
   - File: `Patient/lang/it/doctor-resource.php`
   - Chiave: `fields.first_name.label`

## Best Practices

1. **Struttura File**:
   - Un file per risorsa
   - Organizzazione gerarchica delle chiavi
   - Documentazione delle chiavi complesse

2. **Naming**:
   - Chiavi in snake_case
   - Nomi descrittivi e coerenti
   - Evitare abbreviazioni

3. **Manutenzione**:
   - Aggiornare tutte le lingue insieme
   - Mantenere le chiavi ordinate
   - Documentare i cambiamenti

## Esempi di Implementazione

```php
// Modules/Patient/lang/it/doctor-resource.php
return [
    'fields' => [
        'first_name' => [
            'label' => 'Nome',
            'placeholder' => 'Inserisci il nome',
            'help' => 'Nome di battesimo del medico',
        ],
        'last_name' => [
            'label' => 'Cognome',
            'placeholder' => 'Inserisci il cognome',
            'help' => 'Cognome del medico',
        ],
    ],
    'actions' => [
        'create' => [
            'label' => 'Nuovo Medico',
            'success' => 'Medico creato con successo',
        ],
    ],
];

// Modules/Patient/Filament/Resources/DoctorResource.php
public static function getFormSchema(): array
{
    return [
        Forms\Components\TextInput::make('first_name'),  // La label viene gestita automaticamente
        Forms\Components\TextInput::make('last_name'),   // La label viene gestita automaticamente
    ];
}
```

## Note Importanti

1. Mai usare il metodo `label()`
2. Mantenere i file di traduzione aggiornati
3. Seguire le convenzioni di naming
4. Documentare le chiavi di traduzione

## Collegamenti Correlati

- [Laravel Localization](https://laravel.com/docs/localization)
- [Filament Forms](https://filamentphp.com/docs/forms)
- [Best Practices Internazionalizzazione](../../../../docs/i18n/best-practices.md)


<a id="validation-files-multilingua-aeb49cf179"></a>

## validation files multilingua

Fonte `validation-files-multilingua.md`

# File Validation Multilingua - Modulo UI

## Panoramica

I file `validation.php` contengono i messaggi di validazione specifici del modulo UI e devono esistere per tutte le lingue supportate dal progetto <nome progetto>.

## Struttura File Validation

### File Creati/Aggiornati
- `Modules/UI/lang/it/validation.php` ✅ (esistente, aggiornato)
- `Modules/UI/lang/en/validation.php` ✅ (creato)
- `Modules/UI/lang/de/validation.php` ✅ (creato)
- `Modules/UI/lang/it/opening_hours.php` ✅ (aggiornato con sezione validation.opening_hours)
- `Modules/UI/lang/en/opening_hours.php` ✅ (aggiornato con sezione validation.opening_hours)
- `Modules/UI/lang/de/opening_hours.php` ✅ (aggiornato con sezione validation.opening_hours)

### Contenuto Standardizzato

Ogni file contiene la sezione `opening_hours` con:

```php
return [
    'opening_hours' => [
        'morning' => 'Mattina|Morning|Vormittag',
        'afternoon' => 'Pomeriggio|Afternoon|Nachmittag',
        'morning_before_afternoon' => 'Messaggio localizzato per sequenza orari',
        'missing_closing_time' => 'Messaggio per orario chiusura mancante',
        'missing_opening_time' => 'Messaggio per orario apertura mancante',
        'opening_before_closing' => 'Messaggio per validazione apertura/chiusura',
    ],
];
```

## Integrazione con TransTrait

### Utilizzo nel Codice
La classe `OpeningHoursRule` ora utilizza il `TransTrait` per accedere alle traduzioni:

```php
use Modules\Xot\Filament\Traits\TransTrait;

class OpeningHoursRule implements ValidationRule
{
    use TransTrait;

    // Utilizzo nelle validazioni
    $fail(static::trans('validation.opening_hours.morning_before_afternoon', params: [
        'day' => $dayLabel
    ]));
}
```

### Vantaggi del TransTrait
1. **Namespace automatico** del modulo corrente
2. **Sintassi semplificata** rispetto a `__('ui::...')`
3. **Supporto parametri** tramite `params:`
4. **Fallback automatico** alle traduzioni di base
5. **Performance ottimizzate** per traduzioni frequenti

## Traduzioni per Lingua

### Italiano (it/validation.php)
```php
'opening_hours' => [
    'morning' => 'Mattina',
    'afternoon' => 'Pomeriggio',
    'morning_before_afternoon' => 'Per :day, l\'orario di chiusura mattina deve essere precedente all\'apertura pomeridiana.',
    'missing_closing_time' => 'Se specifichi l\'orario di apertura :day :session, devi specificare anche quello di chiusura.',
    'missing_opening_time' => 'Se specifichi l\'orario di chiusura :day :session, devi specificare anche quello di apertura.',
    'opening_before_closing' => 'L\'orario di apertura :day :session deve essere precedente a quello di chiusura.',
],
```

### Inglese (en/validation.php)
```php
'opening_hours' => [
    'morning' => 'Morning',
    'afternoon' => 'Afternoon',
    'morning_before_afternoon' => 'For :day, morning closing time must be before afternoon opening time.',
    'missing_closing_time' => 'If you specify :day :session opening time, you must also specify closing time.',
    'missing_opening_time' => 'If you specify :day :session closing time, you must also specify opening time.',
    'opening_before_closing' => 'The :day :session opening time must be before closing time.',
],
```

### Tedesco (de/validation.php)
```php
'opening_hours' => [
    'morning' => 'Vormittag',
    'afternoon' => 'Nachmittag',
    'morning_before_afternoon' => 'Für :day muss die Vormittags-Schließzeit vor der Nachmittags-Öffnungszeit liegen.',
    'missing_closing_time' => 'Wenn Sie :day :session Öffnungszeit angeben, müssen Sie auch die Schließzeit angeben.',
    'missing_opening_time' => 'Wenn Sie :day :session Schließzeit angeben, müssen Sie auch die Öffnungszeit angeben.',
    'opening_before_closing' => 'Die :day :session Öffnungszeit muss vor der Schließzeit liegen.',
],
```

## Parametri Dinamici

### Parametri Supportati
- `:day` - Nome del giorno localizzato (es: "Lunedì", "Monday", "Montag")
- `:session` - Sessione localizzata (es: "mattina", "morning", "Vormittag")

### Esempio di Utilizzo
```php
// Input: day = "Monday", session = "morning"
// Output IT: "Per Monday, l'orario di chiusura mattina deve essere..."
// Output EN: "For Monday, morning closing time must be..."
// Output DE: "Für Monday muss die Vormittags-Schließzeit..."
```

## Best Practices Implementate

### Struttura File
1. **Strict types** declaration in tutti i file
2. **Array syntax breve** `[]` invece di `array()`
3. **Struttura gerarchica** con sezioni logiche
4. **Naming consistente** tra le lingue

### Localizzazione
1. **Nessuna stringa hardcoded** nel codice PHP
2. **Traduzioni complete** per tutte le lingue supportate
3. **Parametri dinamici** per personalizzazione messaggi
4. **Terminologia appropriata** per dominio medico

### Code Quality
1. **TransTrait** per performance e consistenza
2. **Parametri tipizzati** per sicurezza
3. **Messaggi user-friendly** e informativi
4. **Struttura scalabile** per nuove validazioni

## Estensibilità

### Aggiunta Nuove Validazioni
Per aggiungere nuove validazioni agli orari di apertura:

1. **Aggiungere chiave** in tutti e tre i file validation.php
2. **Implementare logica** in OpeningHoursRule.php
3. **Utilizzare TransTrait** per accedere alle traduzioni
4. **Testare** in tutte le lingue

### Aggiunta Nuove Lingue
Per supportare una nuova lingua (es: francese):

1. **Creare** `Modules/UI/lang/fr/validation.php`
2. **Tradurre** tutti i messaggi appropriatamente
3. **Testare** la validazione nella nuova lingua
4. **Aggiornare** documentazione

## Testing Multilingua

### Test per Ogni Lingua
```php
// Test italiano
App::setLocale('it');
$rule = new OpeningHoursRule();
// Verificare messaggi in italiano

// Test inglese
App::setLocale('en');
$rule = new OpeningHoursRule();
// Verificare messaggi in inglese

// Test tedesco
App::setLocale('de');
$rule = new OpeningHoursRule();
// Verificare messaggi in tedesco
```

### Validazione Parametri
Verificare che i parametri `:day` e `:session` vengano sostituiti correttamente in tutte le lingue.

## Benefici della Implementazione

### Per gli Utenti
- **Messaggi nella lingua nativa** per migliore comprensione
- **Terminologia medica appropriata** per ogni cultura
- **User experience coerente** in tutte le lingue

### Per il Team di Sviluppo
- **Codice pulito** senza stringhe hardcoded
- **Manutenibilità migliorata** delle traduzioni
- **Scalabilità** per nuove lingue
- **Conformità** alle best practices Laravel

### Per il Progetto
- **Supporto internazionale** completo
- **Professionalità** nell'approccio multilingua
- **Facilità di espansione** in nuovi mercati

## Collegamenti
- [Opening Hours Rule](../../../app/Rules/OpeningHoursRule.php)
- [TransTrait Documentation](../../xot/docs/trans_trait.md)
- [Opening Hours Field](./opening_hours_field.md)
- [Localization Guidelines](./localization_guidelines.md)

*Implementazione completata: gennaio 2025*
# File Validation Multilingua - Modulo UI

## Panoramica

I file `validation.php` contengono i messaggi di validazione specifici del modulo UI e devono esistere per tutte le lingue supportate dal progetto <nome progetto>.

## Struttura File Validation

### File Creati/Aggiornati
- `Modules/UI/lang/it/validation.php` ✅ (esistente, aggiornato)
- `Modules/UI/lang/en/validation.php` ✅ (creato)
- `Modules/UI/lang/de/validation.php` ✅ (creato)
- `Modules/UI/lang/it/opening_hours.php` ✅ (aggiornato con sezione validation.opening_hours)
- `Modules/UI/lang/en/opening_hours.php` ✅ (aggiornato con sezione validation.opening_hours)
- `Modules/UI/lang/de/opening_hours.php` ✅ (aggiornato con sezione validation.opening_hours)

### Contenuto Standardizzato

Ogni file contiene la sezione `opening_hours` con:

```php
return [
    'opening_hours' => [
        'morning' => 'Mattina|Morning|Vormittag',
        'afternoon' => 'Pomeriggio|Afternoon|Nachmittag',
        'morning_before_afternoon' => 'Messaggio localizzato per sequenza orari',
        'missing_closing_time' => 'Messaggio per orario chiusura mancante',
        'missing_opening_time' => 'Messaggio per orario apertura mancante',
        'opening_before_closing' => 'Messaggio per validazione apertura/chiusura',
    ],
];
```

## Integrazione con TransTrait

### Utilizzo nel Codice
La classe `OpeningHoursRule` ora utilizza il `TransTrait` per accedere alle traduzioni:

```php
use Modules\Xot\Filament\Traits\TransTrait;

class OpeningHoursRule implements ValidationRule
{
    use TransTrait;

    // Utilizzo nelle validazioni
    $fail(static::trans('validation.opening_hours.morning_before_afternoon', params: [
        'day' => $dayLabel
    ]));
}
```

### Vantaggi del TransTrait
1. **Namespace automatico** del modulo corrente
2. **Sintassi semplificata** rispetto a `__('ui::...')`
3. **Supporto parametri** tramite `params:`
4. **Fallback automatico** alle traduzioni di base
5. **Performance ottimizzate** per traduzioni frequenti

## Traduzioni per Lingua

### Italiano (it/validation.php)
```php
'opening_hours' => [
    'morning' => 'Mattina',
    'afternoon' => 'Pomeriggio',
    'morning_before_afternoon' => 'Per :day, l\'orario di chiusura mattina deve essere precedente all\'apertura pomeridiana.',
    'missing_closing_time' => 'Se specifichi l\'orario di apertura :day :session, devi specificare anche quello di chiusura.',
    'missing_opening_time' => 'Se specifichi l\'orario di chiusura :day :session, devi specificare anche quello di apertura.',
    'opening_before_closing' => 'L\'orario di apertura :day :session deve essere precedente a quello di chiusura.',
],
```

### Inglese (en/validation.php)
```php
'opening_hours' => [
    'morning' => 'Morning',
    'afternoon' => 'Afternoon',
    'morning_before_afternoon' => 'For :day, morning closing time must be before afternoon opening time.',
    'missing_closing_time' => 'If you specify :day :session opening time, you must also specify closing time.',
    'missing_opening_time' => 'If you specify :day :session closing time, you must also specify opening time.',
    'opening_before_closing' => 'The :day :session opening time must be before closing time.',
],
```

### Tedesco (de/validation.php)
```php
'opening_hours' => [
    'morning' => 'Vormittag',
    'afternoon' => 'Nachmittag',
    'morning_before_afternoon' => 'Für :day muss die Vormittags-Schließzeit vor der Nachmittags-Öffnungszeit liegen.',
    'missing_closing_time' => 'Wenn Sie :day :session Öffnungszeit angeben, müssen Sie auch die Schließzeit angeben.',
    'missing_opening_time' => 'Wenn Sie :day :session Schließzeit angeben, müssen Sie auch die Öffnungszeit angeben.',
    'opening_before_closing' => 'Die :day :session Öffnungszeit muss vor der Schließzeit liegen.',
],
```

## Parametri Dinamici

### Parametri Supportati
- `:day` - Nome del giorno localizzato (es: "Lunedì", "Monday", "Montag")
- `:session` - Sessione localizzata (es: "mattina", "morning", "Vormittag")

### Esempio di Utilizzo
```php
// Input: day = "Monday", session = "morning"
// Output IT: "Per Monday, l'orario di chiusura mattina deve essere..."
// Output EN: "For Monday, morning closing time must be..."
// Output DE: "Für Monday muss die Vormittags-Schließzeit..."
```

## Best Practices Implementate

### Struttura File
1. **Strict types** declaration in tutti i file
2. **Array syntax breve** `[]` invece di `array()`
3. **Struttura gerarchica** con sezioni logiche
4. **Naming consistente** tra le lingue

### Localizzazione
1. **Nessuna stringa hardcoded** nel codice PHP
2. **Traduzioni complete** per tutte le lingue supportate
3. **Parametri dinamici** per personalizzazione messaggi
4. **Terminologia appropriata** per dominio medico

### Code Quality
1. **TransTrait** per performance e consistenza
2. **Parametri tipizzati** per sicurezza
3. **Messaggi user-friendly** e informativi
4. **Struttura scalabile** per nuove validazioni

## Estensibilità

### Aggiunta Nuove Validazioni
Per aggiungere nuove validazioni agli orari di apertura:

1. **Aggiungere chiave** in tutti e tre i file validation.php
2. **Implementare logica** in OpeningHoursRule.php
3. **Utilizzare TransTrait** per accedere alle traduzioni
4. **Testare** in tutte le lingue

### Aggiunta Nuove Lingue
Per supportare una nuova lingua (es: francese):

1. **Creare** `Modules/UI/lang/fr/validation.php`
2. **Tradurre** tutti i messaggi appropriatamente
3. **Testare** la validazione nella nuova lingua
4. **Aggiornare** documentazione

## Testing Multilingua

### Test per Ogni Lingua
```php
// Test italiano
App::setLocale('it');
$rule = new OpeningHoursRule();
// Verificare messaggi in italiano

// Test inglese
App::setLocale('en');
$rule = new OpeningHoursRule();
// Verificare messaggi in inglese

// Test tedesco
App::setLocale('de');
$rule = new OpeningHoursRule();
// Verificare messaggi in tedesco
```

### Validazione Parametri
Verificare che i parametri `:day` e `:session` vengano sostituiti correttamente in tutte le lingue.

## Benefici della Implementazione

### Per gli Utenti
- **Messaggi nella lingua nativa** per migliore comprensione
- **Terminologia medica appropriata** per ogni cultura
- **User experience coerente** in tutte le lingue

### Per il Team di Sviluppo
- **Codice pulito** senza stringhe hardcoded
- **Manutenibilità migliorata** delle traduzioni
- **Scalabilità** per nuove lingue
- **Conformità** alle best practices Laravel

### Per il Progetto
- **Supporto internazionale** completo
- **Professionalità** nell'approccio multilingua
- **Facilità di espansione** in nuovi mercati

## Collegamenti
- [Opening Hours Rule](../../../app/Rules/OpeningHoursRule.php)
- [TransTrait Documentation](../../xot/docs/trans_trait.md)
- [Opening Hours Field](./opening_hours_field.md)
- [Localization Guidelines](./localization_guidelines.md)

*Implementazione completata: gennaio 2025*


<a id="validation-files-multilingua-74e41b7c8f"></a>

## validation files multilingua

Fonte `validation_files_multilingua.md`

Testo uguale o quasi a [validation files multilingua](#validation-files-multilingua-aeb49cf179). Originale: `git show f6c6bfbc93:laravel/Modules/UI/docs/wiki/reference/raccolta-funzionalita-parte-a.md`.
