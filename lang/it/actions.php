<?php

declare(strict_types=1);

return [
    'confirm' => 'Conferma',
    'cancel' => 'Annulla',
    'test_action' => [
        'title' => 'Azione di Test',
        'body' => 'Questo è un messaggio di test per il record con ID: :id',
    ],
    'prova' => [
        'title' => 'Prova',
        'body' => 'Questo è un messaggio di prova per il record con ID: :id',
    ],
    'label' => 'Actions',
    'plural_label' => 'Actions (Plurale)',
    'navigation' => [
        'name' => 'Actions',
        'plural' => 'Actions',
        'group' => [
            'name' => 'General',
            'description' => 'General Settings',
        ],
        'label' => 'Actions',
        'sort' => 1,
        'icon' => 'heroicon-o-rectangle-stack',
    ],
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
            'label' => 'Crea actions',
        ],
        'edit' => [
            'label' => 'Modifica actions',
        ],
        'delete' => [
            'label' => 'Elimina actions',
        ],
    ],
];
