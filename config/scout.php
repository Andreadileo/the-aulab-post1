<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default Scout Driver
    |--------------------------------------------------------------------------
    |
    | Supported: "null", "tntsearch", "meilisearch", "algolia", "opensearch"…
    |
    */

    'driver' => env('SCOUT_DRIVER', 'null'),

    /*
    |--------------------------------------------------------------------------
    | Index Name Prefix
    |--------------------------------------------------------------------------
    */

    'prefix' => env('SCOUT_PREFIX', ''),

    /*
    |--------------------------------------------------------------------------
    | Queue Data Syncing
    |--------------------------------------------------------------------------
    |
    | Se true, le operazioni di indicizzazione vanno in coda. Per lo sviluppo
    | tienilo false, così è tutto sincrono.
    |
    */

    'queue' => (bool) env('SCOUT_QUEUE', false),

    /*
    |--------------------------------------------------------------------------
    | Chunking
    |--------------------------------------------------------------------------
    */

    'chunk' => [
        'searchable'   => 500,
        'unsearchable' => 500,
    ],

    /*
    |--------------------------------------------------------------------------
    | Soft Deletes
    |--------------------------------------------------------------------------
    |
    | Se usi SoftDeletes e vuoi che i record soft-deleted spariscano dall’indice,
    | imposta a true e ricordati di usare il trait SoftDeletes nel modello.
    |
    */

    'soft_delete' => false,

    /*
    |--------------------------------------------------------------------------
    | TNTSearch Driver Options
    |--------------------------------------------------------------------------
    |
    | Opzioni specifiche per teamtnt/laravel-scout-tntsearch-driver.
    | Le variabili in .env che ti avevo dato vengono lette qui.
    |
    */

    'tntsearch' => [
        // Dove salvare gli indici .index
        'storage'       => env('TNTSEARCH_STORAGE', storage_path('search')),

        // Ricerca mentre digiti
        'asYouType'     => filter_var(env('TNTSEARCH_AS_YOU_TYPE', true), FILTER_VALIDATE_BOOL),

        // Fuzziness: gestisce piccoli errori/typo
        'fuzziness'     => filter_var(env('TNTSEARCH_FUZZINESS', true), FILTER_VALIDATE_BOOL),
        // retrocompat (alcune versioni usano 'fuzzy')
        'fuzzy'         => filter_var(env('TNTSEARCH_FUZZINESS', true), FILTER_VALIDATE_BOOL),

        // Modalità booleana (AND/OR/NOT). Di default disattiva.
        'searchBoolean' => filter_var(env('TNTSEARCH_BOOLEAN_MODE', false), FILTER_VALIDATE_BOOL),

        // Prefisso (ricerche per inizio parola) e lunghezza minima prefisso
        'prefix'        => true,
        'prefix_length' => (int) env('TNTSEARCH_PREFIX_LENGTH', 2),

        // Limiti/varie (valori sicuri di default)
        'maxDocs'       => (int) env('TNTSEARCH_MAX_DOCS', 5000),
        'charset'       => 'utf-8',
    ],

    /*
    |--------------------------------------------------------------------------
    | Indexes personalizzati (facoltativo)
    |--------------------------------------------------------------------------
    |
    | Puoi mappare modelli -> nome indice.
    |
    */

    'indexes' => [
        // App\Models\Post::class => 'posts_index',
    ],

];
