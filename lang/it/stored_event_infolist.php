<?php

declare(strict_types=1);

// Etichette della scheda di dettaglio: AutoLabelAction le cerca nel file col nome della classe *Infolist.
return [
    'fields' => [
        'id' => ['label' => 'ID'],
        'event_class' => ['label' => 'Classe dell\'evento'],
        'aggregate_uuid' => ['label' => 'UUID dell\'aggregato'],
        'aggregate_version' => ['label' => 'Versione dell\'aggregato'],
        'created_at' => ['label' => 'Data creazione'],
        'event_version' => [
            'label' => 'Versione evento',
        ],
        'event_properties' => [
            'label' => 'Dati dell\'evento',
        ],
        'meta_data' => [
            'label' => 'Metadati',
        ],
    ],
    'sections' => [
        'event_section' => [
            'heading' => 'Evento',
        ],
    ],
];
