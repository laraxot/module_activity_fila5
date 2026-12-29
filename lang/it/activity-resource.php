<?php

declare(strict_types=1);

return [
    'navigation' => [
        'name' => 'Risorse Attività',
        'plural' => 'Risorse Attività',
        'group' => [
            'name' => 'Monitoraggio',
            'description' => 'Gestione delle risorse di attività',
        ],
        'label' => 'Risorse Attività',
        'sort' => 64,
        'icon' => 'activity-resource-animated',
    ],
    'fields' => [
        'resource_type' => [
            'label' => 'Tipo risorsa',
            'help' => 'Tipo di risorsa attività',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'resource_id' => [
            'label' => 'ID Risorsa',
            'help' => 'Identificativo della risorsa',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'activity_count' => [
            'label' => 'Numero attività',
            'help' => 'Numero di attività associate',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'last_activity' => [
            'label' => 'Ultima attività',
            'help' => 'Data e ora dell\'ultima attività',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
    ],
    'actions' => [
        'view_activities' => [
            'label' => 'Visualizza attività',
            'tooltip' => 'Visualizza tutte le attività della risorsa',
        ],
        'export' => [
            'label' => 'Esporta',
            'tooltip' => 'Esporta dati della risorsa',
        ],
    ],
    'messages' => [
        'no_resources' => 'Nessuna risorsa trovata',
        'resource_exported' => 'Risorsa esportata con successo',
    ],
    'label' => 'Activity Resource',
    'plural_label' => 'Activity Resource (Plurale)',
];
