<?php

return [
    'enabled' => env('QUERY_PROFILER_ENABLED', true),

    'route_patterns' => [
        'products*',
        'orders*',
    ],

    'exclude_patterns' => [
        'query-profiler*',
        '_debugbar*',
    ],

    'n_plus_one_threshold' => (int) env('QUERY_PROFILER_NP1_THRESHOLD', 20),

    'storage' => [
        'driver' => env('QUERY_PROFILER_STORAGE', 'jsonl'),
        'path' => env('QUERY_PROFILER_PATH', 'app/query-profiler/logs.jsonl'),
        'connection' => env('QUERY_PROFILER_DB_CONNECTION'),
        'table' => env('QUERY_PROFILER_DB_TABLE', 'query_profiler_logs'),
    ],

    'panel' => [
        'enabled' => true,
        'route_prefix' => 'query-profiler',
        'middleware' => ['web'],
        'ability' => null,
        'only_local' => true,
    ],
];
