<?php

declare(strict_types=1);

return [
    'fields' => [
        'level' => [
            'tooltip' => '',
            'label' => 'Livello',
        ],
        'content' => [
            'tooltip' => '',
            'label' => 'Contenuto',
        ],
    ],
    'label' => 'Heading',
    'plural_label' => 'Heading (Plurale)',
    'navigation' => [
        'name' => 'Heading',
        'plural' => 'Heading',
        'group' => [
            'name' => 'General',
            'description' => 'General Settings',
        ],
        'label' => 'Heading',
        'sort' => 1,
        'icon' => 'heroicon-o-rectangle-stack',
    ],
    'actions' => [
        'create' => [
            'label' => 'Crea heading',
        ],
        'edit' => [
            'label' => 'Modifica heading',
        ],
        'delete' => [
            'label' => 'Elimina heading',
        ],
    ],
];
