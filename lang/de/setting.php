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
        'enabled' => [
            'label' => 'Aktivitäten aufzeichnen',
            'placeholder' => '',
            'helper_text' => 'Aus: Es wird keine Aktivität mehr ins Protokoll geschrieben. Nach dem Speichern gilt dies anstelle von ACTIVITY_LOGGER_ENABLED.',
            'tooltip' => '',
            'description' => '',
        ],
        'clean_after_days' => [
            'label' => 'Aufbewahrung in Tagen',
            'placeholder' => '365',
            'helper_text' => 'Wird von php artisan activitylog:clean verwendet, das ältere Aktivitäten löscht. Der Befehl ist jede Nacht um 04:15 geplant, daher wird dieser Wert von selbst angewendet: Nichts muss von Hand ausgeführt werden.',
            'tooltip' => '',
            'description' => '',
        ],
        'default_log_name' => [
            'label' => 'Standardname des Protokolls',
            'placeholder' => 'default',
            'helper_text' => 'Name, der verwendet wird, wenn activity() keinen angibt. Eine Änderung trennt neue Aktivitäten von den bereits aufgezeichneten.',
            'tooltip' => '',
            'description' => '',
        ],
        'include_soft_deleted_subjects' => [
            'label' => 'Gelöschte Subjekte anzeigen',
            'placeholder' => '',
            'helper_text' => 'Ein: Das Subjekt einer Aktivität wird auch angezeigt, wenn der Datensatz per Soft Delete gelöscht wurde.',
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
