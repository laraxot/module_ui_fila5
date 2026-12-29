<?php

declare(strict_types=1);

return [
    'step' => 'Passo',
    'step_1' => 'Passo 1',
    'step_2' => 'Passo 2',
    'step_3' => 'Passo 3',
    'step_4' => 'Passo 4',
    'aria_label' => 'Procedura guidata a passi',
    'navigation' => 'Navigazione tra i passi',
    'previous' => 'Indietro',
    'next' => 'Avanti',
    'confirm' => 'Conferma',
    'completed' => 'Completato',
    'label' => 'Stepper',
    'plural_label' => 'Stepper (Plurale)',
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
            'label' => 'Crea stepper',
        ],
        'edit' => [
            'label' => 'Modifica stepper',
        ],
        'delete' => [
            'label' => 'Elimina stepper',
        ],
    ],
];
