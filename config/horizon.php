<?php

use Illuminate\Support\Str;

return [

    'name' => env('HORIZON_NAME', 'Portfolio'),

    'domain' => env('HORIZON_DOMAIN'),

    'path' => env('HORIZON_PATH', 'horizon'),

    'use' => 'default',

    'prefix' => env(
        'HORIZON_PREFIX',
        Str::slug(env('APP_NAME', 'laravel'), '_').'_horizon:'
    ),

    'middleware' => ['web'],

    'waits' => [
        'redis:notifications' => 30,
        'redis:chat'          => 30,
        'redis:default'       => 60,
    ],

    'trim' => [
        'recent'         => 60,
        'pending'        => 60,
        'completed'      => 60,
        'recent_failed'  => 10080,
        'failed'         => 10080,
        'monitored'      => 10080,
    ],

    'silenced' => [],

    'metrics' => [
        'trim_snapshots' => [
            'job'   => 24,
            'queue' => 24,
        ],
    ],

    'fast_termination' => false,

    'memory_limit' => 64,

    'defaults' => [
        // handles NotifyContactSubmission
        'supervisor-notifications' => [
            'connection'          => 'redis',
            'queue'               => ['notifications'],
            'balance'             => 'auto',
            'autoScalingStrategy' => 'time',
            'minProcesses'        => 1,
            'maxProcesses'        => 5,
            'maxTime'             => 0,
            'maxJobs'             => 0,
            'memory'              => 128,
            'tries'               => 3,
            'timeout'             => 30,  // email + telegram are fast
            'nice'                => 0,
        ],

        // handles NotifyChatInteraction
        'supervisor-chat' => [
            'connection'          => 'redis',
            'queue'               => ['chat'],
            'balance'             => 'auto',
            'autoScalingStrategy' => 'time',
            'minProcesses'        => 1,
            'maxProcesses'        => 5,
            'maxTime'             => 0,
            'maxJobs'             => 0,
            'memory'              => 128,
            'tries'               => 3,
            'timeout'             => 30,
            'nice'                => 0,
        ],
    ],

    'environments' => [
        'production' => [
            'supervisor-notifications' => [
                'minProcesses'    => 1,
                'maxProcesses'    => 5,
                'balanceMaxShift' => 1,
                'balanceCooldown' => 3,
            ],
            'supervisor-chat' => [
                'minProcesses'    => 1,
                'maxProcesses'    => 5,
                'balanceMaxShift' => 1,
                'balanceCooldown' => 3,
            ],
        ],

        'local' => [
            'supervisor-notifications' => [
                'minProcesses' => 1,
                'maxProcesses' => 2,
            ],
            'supervisor-chat' => [
                'minProcesses' => 1,
                'maxProcesses' => 2,
            ],
        ],
    ],

    'watch' => [
        'app',
        'bootstrap',
        'config/**/*.php',
        'database/**/*.php',
        'routes',
        'composer.lock',
        'composer.json',
        '.env',
    ],

];