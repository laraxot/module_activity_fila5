<?php

declare(strict_types=1);

return [
    'breadcrumb' => 'Cronologia',
    'title' => 'Cronologia :record',
    'default_datetime_format' => 'd/m/Y, H:i:s',
    'table' => [
        'empty_heading' => 'Nessuna attività registrata',
        'empty_description' => 'Non ci sono attività da mostrare: rimuovi i filtri attivi.',
        'field' => 'Campo',
        'old' => 'Vecchio',
        'new' => 'Nuovo',
        'restore' => 'Ripristina',
    ],
    'events' => [
        'updated' => 'Aggiornato',
        'created' => 'Creato',
        'deleted' => 'Eliminato',
        'restored' => 'Ripristinato',
        'restore_successful' => 'Ripristinato con successo',
        'restore_failed' => 'Ripristino fallito',
    ],
    'subject' => [
        'type' => 'Tipo',
        'id' => 'ID',
        'unknown' => 'Sconosciuto',
    ],
    'metadata' => [
        'log_name' => 'Log',
        'batch_uuid' => 'Batch UUID',
        'properties' => 'Proprietà',
    ],
    'no_changes' => 'Nessuna modifica registrata',
    'no_description' => 'Nessuna descrizione disponibile',
    'modified' => 'Modificato',
    'fields_modified' => ':count campo modificato|:count campi modificati',
    'anonymous' => 'Utente anonimo',
    'label' => 'Attività',
    'plural_label' => 'Attività',
    'navigation' => [
        'name' => 'Attività',
        'plural' => 'Attività',
        'group' => [
            'name' => 'Generale',
            'description' => 'Impostazioni generali',
        ],
        'label' => 'Attività',
        'sort' => 1,
        'icon' => 'heroicon-o-collection',
    ],
    'fields' => [
        'id' => [
            'label' => 'Identificativo',
            'tooltip' => 'Identificativo univoco del record',
            'helper_text' => '',
            'description' => '',
        ],
        'created_at' => [
            'label' => 'Data creazione',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'updated_at' => [
            'label' => 'Ultima modifica',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'log_name' => [
            'label' => 'Registro',
        ],
        'description' => [
            'label' => 'Descrizione',
        ],
        'event' => [
            'label' => 'Evento',
        ],
        'subject_type' => [
            'label' => 'Tipo di oggetto',
        ],
        'subject_id' => [
            'label' => 'ID dell\'oggetto',
        ],
        'causer_type' => [
            'label' => 'Tipo di autore',
        ],
        'causer_id' => [
            'label' => 'ID dell\'autore',
        ],
        'batch_uuid' => [
            'label' => 'UUID del gruppo',
        ],
        'properties' => [
            'label' => 'Proprietà',
        ],
        'subject' => [
            'label' => 'Record',
        ],
        'causer' => [
            'label' => 'Autore',
        ],
    ],
    'actions' => [
        'create' => [
            'label' => 'Crea attività',
        ],
        'edit' => [
            'label' => 'Modifica attività',
        ],
        'delete' => [
            'label' => 'Elimina attività',
            'tooltip' => 'Elimina',
        ],
        'layout' => [
            'label' => 'Layout',
        ],
        'view' => [
            'label' => 'Visualizza',
        ],
    ],
    'filters' => [
        'log_name' => [
            'label' => 'Registro',
        ],
        'event' => [
            'label' => 'Evento',
        ],
    ],
];
