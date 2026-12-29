<?php

declare(strict_types=1);

return [
    'fields' => [
        'id' => [
            'label' => 'ID',
        ],
        'name' => [
            'label' => 'Nome',
        ],
        'created_at' => [
            'label' => 'Creato il',
        ],
        'key' => [
            'label' => 'Chiave',
        ],
        'path' => [
            'label' => 'Percorso',
        ],
        'module' => [
            'label' => 'Modulo',
        ],
    ],
    'actions' => [
        'delete' => [
            'tooltip' => '',
            'icon' => 'delete',
            'label' => 'Elimina',
        ],
        'edit' => [
            'tooltip' => '',
            'icon' => 'edit',
            'label' => 'Modifica',
        ],
        'view' => [
            'tooltip' => '',
            'icon' => 'view',
            'label' => 'Vista',
        ],
        'lang' => [
            'icon' => 'lang',
            'label' => 'Lingua',
        ],
        'layout' => [
            'icon' => 'layout',
            'label' => 'layout',
        ],
        'create' => [
            'label' => 'create',
        ],
    ],
    'table' => [
        'empty_heading' => 'Nessun file di traduzione',
        'empty_description' => 'Non ci sono elementi da mostrare: rimuovi i filtri attivi.',
    ],
];
