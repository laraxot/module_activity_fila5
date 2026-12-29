<?php

declare(strict_types=1);

// Etichette della scheda di dettaglio: AutoLabelAction le cerca nel file col nome della classe *Infolist.
return [
    'fields' => [
        'id' => ['label' => 'ID'],
        'event_class' => ['label' => 'Event class'],
        'aggregate_uuid' => ['label' => 'Aggregate UUID'],
        'aggregate_version' => ['label' => 'Aggregate version'],
        'created_at' => ['label' => 'Created on'],
        'event_version' => [
            'label' => 'Event version',
        ],
        'event_properties' => [
            'label' => 'Event data',
        ],
        'meta_data' => [
            'label' => 'Metadata',
        ],
    ],
    'sections' => [
        'event_section' => [
            'heading' => 'Event',
        ],
    ],
];
