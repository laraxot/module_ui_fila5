<?php

declare(strict_types=1);

// SettingPage des Moduls (BaseSettingPage, Xot). Alle Schlüssel, die AutoLabelAction liest, stehen
// hier: Ohne sie erzeugt das erste Rendern sie mit rohen Werten.
return [
    'navigation' => [
        'label' => 'Einstellungen',
        'group' => 'Konfiguration',
        'icon' => 'heroicon-o-cog-6-tooth',
        'sort' => 99,
    ],
    'title' => 'Einstellungen',
    'fields' => [
        'dark_mode_switcher_enabled' => [
            'label' => 'Auswahl für helles/dunkles Theme anzeigen',
            'placeholder' => '',
            'helper_text' => 'Ist sie aus, verschwindet die Auswahl für helles/dunkles Theme aus dem Panel und den Themes.',
            'tooltip' => '',
            'description' => '',
        ],
    ],
    'actions' => [
        'save' => [
            'label' => 'Speichern',
            'icon' => 'heroicon-o-check',
            'tooltip' => 'Speichern',
        ],
        'profile' => [
            'label' => 'Profil',
            'icon' => 'heroicon-o-user-circle',
            'tooltip' => 'Profil',
        ],
        'logout' => [
            'label' => 'Abmelden',
            'icon' => 'heroicon-o-arrow-left-on-rectangle',
            'tooltip' => 'Abmelden',
        ],
    ],
];
