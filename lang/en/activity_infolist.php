<?php

declare(strict_types=1);

// Etichette della scheda di dettaglio: AutoLabelAction le cerca nel file col nome della classe *Infolist.
return [
    'fields' => [
        'id' => ['label' => 'ID'],
        'log_name' => ['label' => 'Log'],
        'description' => ['label' => 'Description'],
        'event' => ['label' => 'Event'],
        'subject_type' => ['label' => 'Subject type'],
        'subject_id' => ['label' => 'Subject ID'],
        'causer_type' => ['label' => 'Causer type'],
        'causer_id' => ['label' => 'Causer ID'],
        'batch_uuid' => ['label' => 'Batch UUID'],
        'created_at' => ['label' => 'Created on'],
        'properties' => [
            'label' => 'Logged values',
        ],
    ],
    'sections' => [
        'event_section' => [
            'heading' => 'Event',
        ],
        'subject_section' => [
            'heading' => 'Record and author',
        ],
    ],
];
