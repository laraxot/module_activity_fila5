<?php

declare(strict_types=1);

return [
    'navigation' => [
        'name' => 'Modifica attività',
        'plural' => 'Modifica attività',
        'group' => [
            'name' => 'Monitoraggio',
            'description' => 'Modifica delle attività di sistema',
        ],
        'label' => 'Modifica attività',
        'sort' => 65,
        'icon' => 'activity-edit-animated',
    ],
    'form' => [
        'title' => 'Modifica attività',
        'description' => 'Modifica i dettagli dell\'attività',
        'save' => 'Salva modifiche',
        'cancel' => 'Annulla',
    ],
    'fields' => [
        'description' => [
            'label' => 'Descrizione',
            'placeholder' => 'Inserisci descrizione',
            'help' => 'Descrizione dettagliata dell\'attività',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'properties' => [
            'label' => 'Proprietà',
            'placeholder' => 'Inserisci proprietà',
            'help' => 'Proprietà aggiuntive in formato JSON',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'metadata' => [
            'label' => 'Metadata',
            'placeholder' => 'Inserisci metadata',
            'help' => 'Informazioni metadata aggiuntive',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
    ],
    'messages' => [
        'success' => 'Attività modificata con successo',
        'error' => 'Errore durante la modifica dell\'attività',
        'validation_error' => 'Errore di validazione: controlla i campi inseriti',
    ],
    'validation' => [
        'description.required' => 'La descrizione è obbligatoria',
        'description.max' => 'La descrizione non può superare :max caratteri',
        'properties.json' => 'Le proprietà devono essere un JSON valido',
    ],
    'label' => 'Edit Activity',
    'plural_label' => 'Edit Activity (Plurale)',
    'actions' => [
        'create' => [
            'label' => 'Crea edit activity',
        ],
        'edit' => [
            'label' => 'Modifica edit activity',
        ],
        'delete' => [
            'label' => 'Elimina edit activity',
        ],
    ],
];
