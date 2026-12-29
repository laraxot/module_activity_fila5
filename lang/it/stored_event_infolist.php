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
    ],
];
