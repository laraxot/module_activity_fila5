<?php

declare(strict_types=1);

return [
    'table' => [
        'empty_heading' => 'No stored events',
        'empty_description' => 'There are no events to show: clear the active filters.',
    ],
    'filters' => [
        'event_class' => [
            'label' => 'Event type',
        ],
    ],
    'fields' => [
        'aggregate_uuid' => [
            'label' => 'Aggregate',
        ],
        'aggregate_version' => [
            'label' => 'Aggregate version',
        ],
        'created_at' => [
            'label' => 'Created at',
        ],
        'event_class' => [
            'label' => 'Event',
        ],
        'event_properties' => [
            'label' => 'Event data',
        ],
        'event_version' => [
            'label' => 'Event version',
        ],
        'id' => [
            'label' => 'ID',
        ],
    ],
];
