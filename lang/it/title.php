<?php

declare(strict_types=1);

return [
    'fields' => [
        'text' => [
            'label' => 'Testo',
            'tooltip' => '',
        ],
        'level' => [
            'label' => 'Grandezza',
            'tooltip' => '',
        ],
        '_tpl' => [
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'view' => [
            'tooltip' => '',
            'label' => 'Modello',
        ],
    ],
    'label' => 'Title',
    'plural_label' => 'Title (Plurale)',
    'navigation' => [
        'name' => 'Title',
        'plural' => 'Title',
        'group' => [
            'name' => 'General',
            'description' => 'General Settings',
        ],
        'label' => 'Title',
        'sort' => 1,
        'icon' => 'heroicon-o-rectangle-stack',
    ],
    'actions' => [
        'create' => [
            'label' => 'Crea title',
        ],
        'edit' => [
            'label' => 'Modifica title',
        ],
        'delete' => [
            'label' => 'Elimina title',
        ],
    ],
];
