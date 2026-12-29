<?php

declare(strict_types=1);

return [
    'fields' => [
        'newstate' => [
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
            'label' => 'Nuovo stato',
        ],
        'pack' => [
            'tooltip' => '',
            'label' => 'pack',
        ],
        'icon' => [
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
    ],
    'label' => 'Icon Picker',
    'plural_label' => 'Icon Picker (Plurale)',
    'navigation' => [
        'name' => 'Icon Picker',
        'plural' => 'Icon Picker',
        'group' => [
            'name' => 'General',
            'description' => 'General Settings',
        ],
        'label' => 'Icon Picker',
        'sort' => 1,
        'icon' => 'heroicon-o-rectangle-stack',
    ],
    'actions' => [
        'create' => [
            'label' => 'Crea icon picker',
        ],
        'edit' => [
            'label' => 'Modifica icon picker',
        ],
        'delete' => [
            'label' => 'Elimina icon picker',
        ],
        'icon' => [
            'icon' => 'icon',
            'label' => 'Icona',
        ],
    ],
];
