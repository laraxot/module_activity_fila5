<?php

declare(strict_types=1);

// Etichette della scheda di dettaglio: AutoLabelAction le cerca nel file col nome della classe *Infolist.
return [
    'fields' => [
        'id' => ['label' => 'ID'],
        'log_name' => ['label' => 'Registro'],
        'description' => ['label' => 'Descrizione'],
        'event' => ['label' => 'Evento'],
        'subject_type' => ['label' => 'Tipo di oggetto'],
        'subject_id' => ['label' => 'ID dell\'oggetto'],
        'causer_type' => ['label' => 'Tipo di autore'],
        'causer_id' => ['label' => 'ID dell\'autore'],
        'batch_uuid' => ['label' => 'UUID del gruppo'],
        'created_at' => ['label' => 'Data creazione'],
        'properties' => [
            'label' => 'Valori registrati',
        ],
    ],
    'sections' => [
        'event_section' => [
            'heading' => 'Evento',
        ],
        'subject_section' => [
            'heading' => 'Record e autore',
        ],
    ],
];
