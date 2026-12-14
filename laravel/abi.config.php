<?php

declare(strict_types=1);

return [
    'adapter' => 'blade',
    'pages' => [
        '/' => ['view' => 'index', 'title' => 'Hello World'],
        '/about/' => ['view' => 'about', 'title' => 'About Abi'],
    ],
    'static_files' => ['images/abi-mark.png'],
    'output_dir' => 'dist',
    'assets_dir' => 'assets',
    'base_path' => '',
    'minify' => ['css' => null, 'js' => null],
    'live_reload' => true,
    'reload_transport' => 'sse',
    'watch' => ['resources/views'],
    'server' => [
        'driver' => 'builtin',
        'reload_port' => 8107,
        'builtin' => [
            'host' => '127.0.0.1',
            'port' => 8106,
            'mode' => 'dev',
        ],
    ],
];
