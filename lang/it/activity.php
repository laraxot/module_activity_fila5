<?php

declare(strict_types=1);

return [
    'navigation' => [
        'name' => 'Attività',
        'plural' => 'Attività',
        'group' => [
            'name' => 'Monitoraggio',
            'description' => 'Gestione delle attività di sistema',
        ],
        'label' => 'Attività',
        'sort' => 60,
        'icon' => 'activity-animated',
    ],
    'fields' => [
        'id' => [
            'label' => 'ID',
            'help' => 'Identificativo unico dell\'attività',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'log_name' => [
            'label' => 'Registro',
            'help' => 'Nome del log di attività',
            'tooltip' => '',
        ],
        'description' => [
            'label' => 'Descrizione',
            'help' => 'Descrizione dell\'attività',
            'tooltip' => '',
        ],
        'subject_type' => [
            'label' => 'Tipo di oggetto',
            'help' => 'Tipo di entità coinvolta',
            'tooltip' => '',
        ],
        'subject_id' => [
            'label' => 'ID dell\'oggetto',
            'help' => 'Identificativo dell\'entità coinvolta',
            'tooltip' => '',
        ],
        'causer_type' => [
            'label' => 'Tipo di autore',
            'help' => 'Tipo di entità che ha causato l\'attività',
            'tooltip' => '',
        ],
        'causer_id' => [
            'label' => 'ID dell\'autore',
            'help' => 'Identificativo dell\'entità che ha causato l\'attività',
            'tooltip' => '',
        ],
        'properties' => [
            'label' => 'Proprietà',
            'help' => 'Proprietà aggiuntive dell\'attività',
            'tooltip' => '',
        ],
        'batch_uuid' => [
            'label' => 'UUID del gruppo',
            'help' => 'Identificativo del batch di attività',
            'tooltip' => '',
        ],
        'created_at' => [
            'label' => 'Data creazione',
            'help' => 'Data e ora di creazione dell\'attività',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'updated_at' => [
            'label' => 'Data aggiornamento',
            'help' => 'Data e ora di aggiornamento dell\'attività',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'event' => ['label' => 'Evento'],
    ],
    'actions' => [
        'view' => [
            'label' => 'Visualizza',
            'tooltip' => 'Visualizza dettagli attività',
        ],
        'restore' => [
            'label' => 'Ripristina',
            'tooltip' => 'Ripristina stato precedente',
        ],
        'resetColumnManager' => [
            'label' => 'Ripristina colonne',
        ],
        'create' => [
            'label' => 'create',
        ],
        'createAnother' => [
            'label' => 'Crea e aggiungi un altro',
        ],
        'cancel' => [
            'label' => 'Annulla',
        ],
        'add' => [
            'label' => 'add',
        ],
        'delete' => [
            'label' => 'Elimina',
        ],
        'reorder' => [
            'label' => 'reorder',
        ],
        'applyTableColumnManager' => [
            'label' => 'Applica colonne',
        ],
    ],
    'messages' => [
        'no_activities' => 'Nessuna attività trovata',
        'activity_restored' => 'Attività ripristinata con successo',
    ],
    'label' => 'Attività',
    'plural_label' => 'Attività',
    'model' => [
        'label' => 'attività',
        'plural' => 'Registro attività',
    ],
];
