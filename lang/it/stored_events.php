<?php

declare(strict_types=1);

return [
    'actions' => [
        'delete' => [
            'label' => 'Elimina',
        ],
        'create' => [
            'label' => 'create',
        ],
        'layout' => [
            'label' => 'Layout',
        ],
        'view' => [
            'label' => 'Visualizza',
        ],
        'edit' => [
            'label' => 'Modifica',
        ],
    ],
    'fields' => [
        'event_class' => [
            'label' => 'Classe dell\'evento',
        ],
        'aggregate_uuid' => [
            'label' => 'UUID dell\'aggregato',
        ],
        'aggregate_version' => [
            'label' => 'Versione dell\'aggregato',
        ],
        'event_version' => [
            'label' => 'Versione dell\'evento',
        ],
        'event_properties' => [
            'label' => 'Proprietà dell\'evento',
        ],
        'created_at' => [
            'label' => 'Data creazione',
        ],
        'updated_at' => [
            'label' => 'Aggiornato il',
        ],
        'id' => [
            'label' => 'ID',
        ],
    ],
    'table' => [
        'empty_heading' => 'Nessun evento registrato',
        'empty_description' => 'Non ci sono eventi da mostrare: rimuovi i filtri attivi.',
    ],
    'filters' => [
        'event_class' => [
            'label' => 'Tipo di evento',
        ],
        'id' => [
            'label' => 'ID',
        ],
    ],
];
