<?php

declare(strict_types=1);

return [
    'fields' => [
        'title' => [
            'label' => 'Titolo',
            'tooltip' => '',
        ],
        'text' => [
            'label' => 'Testo',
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
    'label' => 'Paragraph',
    'plural_label' => 'Paragraph (Plurale)',
    'navigation' => [
        'name' => 'Paragraph',
        'plural' => 'Paragraph',
        'group' => [
            'name' => 'General',
            'description' => 'General Settings',
        ],
        'label' => 'Paragraph',
        'sort' => 1,
        'icon' => 'heroicon-o-rectangle-stack',
    ],
    'actions' => [
        'create' => [
            'label' => 'Crea paragraph',
        ],
        'edit' => [
            'label' => 'Modifica paragraph',
        ],
        'delete' => [
            'label' => 'Elimina paragraph',
        ],
    ],
];
