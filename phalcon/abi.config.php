<?php

declare(strict_types=1);

return [
    // For each asset type, use true to minify, false to skip, or null
    // to skip in dev mode and minify when building.
    'minify' => [
        'css' => null,
        'js' => null,
    ],

    // URL paths and their Volt views and page titles.
    'pages' => [
        '/' => ['view' => 'index', 'title' => 'Hello World'],
        '/about/' => ['view' => 'about', 'title' => 'About Abi'],
    ],

    // Files to copy from public/ into the static build.
    'static_files' => ['images/abi-mark.png'],

    // Project-relative directory for the static build.
    'output_dir' => 'dist',

    // Directory for generated CSS and JS inside the build output or public/.
    'assets_dir' => 'assets',

    // Use '' for relative URLs or a prefix such as '/blog/' for a subdirectory.
    'base_path' => '',

    // true enables automatic browser reloads in dev mode. false disables them.
    'live_reload' => true,

    // 'sse' uses a persistent connection. 'polling' uses periodic HTTP requests.
    'reload_transport' => 'sse',

    // Project-relative directories to watch recursively for changes.
    'watch' => ['views'],

    'server' => [
        // 'external' uses an existing web server. 'builtin' starts PHP's web server.
        'driver' => 'external',

        // TCP port for the SSE watcher. Use the same port in the external proxy.
        'reload_port' => 8097,
        'external' => [
            // URL printed by vendor/bin/abi dev.
            'url' => 'http://cms-p.test/',

            // 'dev' renders live templates. 'preview' serves the last static build.
            'mode' => 'preview',
        ],
        'builtin' => [
            // Address and port for PHP's web server.
            'host' => '127.0.0.1',
            'port' => 8096,

            // 'dev' renders live templates. 'preview' serves the last static build.
            'mode' => 'dev',
        ],
    ],
];
