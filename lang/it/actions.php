<?php

declare(strict_types=1);

return [
    'list_log_activities' => [
        'label' => 'Cronologia',
        'tooltip' => 'Visualizza storico modifiche',
        'icon' => 'heroicon-o-clock',
        'color' => 'gray',
        'modal' => [
            'heading' => 'Storico Modifiche',
            'description' => 'Visualizza tutte le modifiche effettuate su questo record',
        ],
        'view_all' => 'Visualizza tutto',
        'close' => 'Chiudi',
        'messages' => [
            'no_activities' => 'Nessuna modifica registrata per questo record',
            'loading' => 'Caricamento storico in corso...',
        ],
    ],
    'label' => 'Actions',
    'plural_label' => 'Actions (Plurale)',
    'navigation' => [
        'name' => 'Azioni',
        'plural' => 'Azioni',
        'group' => [
            'name' => 'Generale',
            'description' => 'Impostazioni generali',
        ],
        'label' => 'Actions',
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
    ],
    'actions' => [
        'create' => [
            'label' => 'Crea actions',
        ],
        'edit' => [
            'label' => 'Modifica actions',
        ],
        'delete' => [
            'label' => 'Elimina actions',
        ],
    ],
];
