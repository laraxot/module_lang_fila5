<?php

declare(strict_types=1);

return [
    'language_switcher' => [
        'select_language' => 'Seleziona lingua',
        'current_language' => 'Lingua corrente',
        'change_to' => 'Cambia a :language',
        'italian' => 'Italiano',
        'english' => 'Inglese',
        'german' => 'Tedesco',
    ],
    'label' => 'Widgets',
    'plural_label' => 'Widgets (Plurale)',
    'navigation' => [
        'name' => 'Widgets',
        'plural' => 'Widgets',
        'group' => [
            'name' => 'General',
            'description' => 'General Settings',
        ],
        'label' => 'Widgets',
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
            'label' => 'Crea widgets',
        ],
        'edit' => [
            'label' => 'Modifica widgets',
        ],
        'delete' => [
            'label' => 'Elimina widgets',
        ],
    ],
];
