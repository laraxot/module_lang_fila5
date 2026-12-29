<?php

declare(strict_types=1);

return [
    'tab' => [
        'index' => 'Indice',
        'create' => 'Crea',
        'edit' => 'Modifica',
    ],
    'label' => 'Translations',
    'plural_label' => 'Translations (Plurale)',
    'navigation' => [
        'name' => 'Translations',
        'plural' => 'Translations',
        'group' => [
            'name' => 'General',
            'description' => 'General Settings',
        ],
        'label' => 'Translations',
        'sort' => '1',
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
            'label' => 'Crea translations',
        ],
        'edit' => [
            'label' => 'Modifica translations',
        ],
        'delete' => [
            'label' => 'Elimina translations',
        ],
    ],
];
