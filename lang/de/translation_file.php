<?php

declare(strict_types=1);

return [
    'fields' => [
        'edit' => [
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'toggleColumns' => [
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'reorderRecords' => [
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'resetFilters' => [
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'content' => [
            'label' => '',
            'tooltip' => '',
        ],
        'applyFilters' => [
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'snapshots' => [
            'fields' => [
                'updated_at' => [
                    'help' => [
                        'description' => 'snapshots.fields.updated_at.help',
                        'helper_text' => 'snapshots.fields.updated_at.help',
                        'placeholder' => 'snapshots.fields.updated_at.help',
                        'label' => 'snapshots.fields.updated_at.help',
                    ],
                    'label' => [
                        'description' => 'snapshots.fields.updated_at.label',
                        'helper_text' => 'snapshots.fields.updated_at.label',
                        'placeholder' => 'snapshots.fields.updated_at.label',
                    ],
                ],
            ],
            'label' => '',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'openFilters' => [
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'key' => [
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
    ],
    'navigation' => [
        'label' => 'Übersetzungsdateien',
        'sort' => '73',
        'icon' => 'heroicon-o-cog',
        'group' => 'Übersetzungen',
    ],
    'model' => [
        'label' => 'Übersetzungsdatei',
        'plural' => 'Übersetzungsdateien',
        'create' => 'Neue Übersetzungsdatei',
    ],
    'label' => 'Übersetzungsdatei',
    'plural_label' => 'Übersetzungsdateien',
    'notifications' => [
        'not_saved' => 'Übersetzungen nicht gespeichert',
        'changed_meanwhile' => 'Diese Datei wurde inzwischen von jemand anderem geändert. Änderungen kopieren, Seite neu laden und erneut eingeben.',
        'read_only' => 'Schreibgeschützte Datei',
        'contains_code' => 'Die Datei :file enthält Code (Zeile :line) und kann nur im Repository bearbeitet werden.',
        'unreadable' => 'Die Datei kann nicht gelesen werden und muss im Repository korrigiert werden.',
    ],
];
