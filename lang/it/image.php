<?php

declare(strict_types=1);

return [
    'fields' => [
        'caption' => [
            'tooltip' => '',
            'label' => 'Didascalia',
        ],
        'alt' => [
            'tooltip' => '',
            'label' => 'Testo alternativo',
        ],
        'ratio' => [
            'tooltip' => '',
            'helper_text' => '',
            'label' => 'Proporzioni',
        ],
        'url' => [
            'tooltip' => '',
            'label' => 'URL',
        ],
        'image' => [
            'label' => 'Immagine',
            'description' => 'Immagine',
            'helper_text' => 'Immagine',
            'placeholder' => 'Immagine',
            'tooltip' => '',
        ],
    ],
    'label' => 'Image',
    'plural_label' => 'Image (Plurale)',
    'navigation' => [
        'name' => 'Image',
        'plural' => 'Image',
        'group' => [
            'name' => 'General',
            'description' => 'General Settings',
        ],
        'label' => 'Image',
        'sort' => 1,
        'icon' => 'heroicon-o-rectangle-stack',
    ],
    'actions' => [
        'create' => [
            'label' => 'Crea image',
        ],
        'edit' => [
            'label' => 'Modifica image',
        ],
        'delete' => [
            'label' => 'Elimina image',
        ],
    ],
];
