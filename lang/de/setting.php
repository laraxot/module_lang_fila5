<?php

declare(strict_types=1);

// SettingPage des Moduls (BaseSettingPage, Xot). Alle Schlüssel, die AutoLabelAction liest, stehen
// hier: Ohne sie erzeugt das erste Rendern sie mit rohen Werten.
return [
    'navigation' => [
        'label' => 'Einstellungen',
        'group' => 'Konfiguration',
        'icon' => 'heroicon-o-cog-6-tooth',
        'sort' => 99,
    ],
    'title' => 'Einstellungen',
    'fields' => [
        'default_locale' => [
            'label' => 'Sprache beim Öffnen des Editors',
            'placeholder' => 'Wie die Anwendung',
            'helper_text' => 'Sprache, mit der sich der Übersetzungseditor öffnet. Ist sie nicht unter den gewählten Sprachen oder leer, gilt die Sprache der Anwendung (app.locale).',
            'tooltip' => '',
            'description' => '',
        ],
        'supported_locales' => [
            'label' => 'Sprachen des Übersetzungseditors',
            'placeholder' => '',
            'helper_text' => 'Die Sprachen, in denen Übersetzungsdateien bearbeitet werden. Das ändert die Sprachen der Website nicht, die von laravellocalization abhängen.',
            'tooltip' => '',
            'description' => '',
        ],
    ],
    'actions' => [
        'save' => [
            'label' => 'Speichern',
            'icon' => 'heroicon-o-check',
            'tooltip' => 'Speichern',
        ],
        'profile' => [
            'label' => 'Profil',
            'icon' => 'heroicon-o-user-circle',
            'tooltip' => 'Profil',
        ],
        'logout' => [
            'label' => 'Abmelden',
            'icon' => 'heroicon-o-arrow-left-on-rectangle',
            'tooltip' => 'Abmelden',
        ],
    ],
];
