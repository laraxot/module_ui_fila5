<?php

declare(strict_types=1);

return [
    'navigation' => [
        'name' => 'Interfaccia',
        'plural' => 'Interfacce',
        'group' => 'Sistema',
        'label' => 'Interfaccia',
        'sort' => 70,
        'icon' => 'heroicon-o-squares-2x2',
    ],
    'label' => 'Ui',
    'plural_label' => 'Ui (Plurale)',
    'fields' => [
        'id' => [
            'label' => 'Identificativo',
            'tooltip' => 'Identificativo univoco del record',
            'helper_text' => '',
            'description' => '',
        ],
        'created_at' => [
            'label' => 'Data creazione',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'updated_at' => [
            'label' => 'Ultima modifica',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
    ],
    'actions' => [
        'create' => [
            'label' => 'Crea UI',
        ],
        'edit' => [
            'label' => 'Modifica UI',
        ],
        'delete' => [
            'label' => 'Elimina UI',
        ],
    ],
];
