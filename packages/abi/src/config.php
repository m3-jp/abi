<?php

declare(strict_types=1);

namespace Abi;

use InvalidArgumentException;

function abiConfig(string $root): array
{
    $config = require $root . '/abi.config.php';
    if (!is_array($config)) {
        throw new InvalidArgumentException('abi.config.php must return an array.');
    }
    $config['adapter'] ??= 'volt';
    if (!in_array($config['adapter'], ['volt', 'blade'], true)) {
        throw new InvalidArgumentException('adapter must be volt or blade.');
    }

    foreach (['output_dir', 'assets_dir'] as $key) {
        $path = $config[$key] ?? null;
        if (!is_string($path) || !preg_match('~^[a-zA-Z0-9_-][a-zA-Z0-9_.-]*(/[a-zA-Z0-9_-][a-zA-Z0-9_.-]*)*/?$~D', $path)) {
            throw new InvalidArgumentException("$key must be a project-relative directory.");
        }
        $config[$key] = rtrim($path, '/');
    }

    $base = $config['base_path'] ?? '';
    if (!is_string($base) || !preg_match('~^(/[a-zA-Z0-9_-][a-zA-Z0-9_.-]*)*/?$~D', $base)) {
        throw new InvalidArgumentException('base_path must be empty or a URL path such as /blog/.');
    }
    $config['base_path'] = rtrim($base, '/');

    $minify = $config['minify'] ?? [];
    if (!is_array($minify)) {
        throw new InvalidArgumentException('minify must contain css and js settings.');
    }
    foreach (['css', 'js'] as $type) {
        $enabled = $minify[$type] ?? null;
        if ($enabled !== null && !is_bool($enabled)) {
            throw new InvalidArgumentException("minify.$type must be null, true, or false.");
        }
    }
    $config['minify'] = $minify;

    if (!is_bool($config['live_reload'] ?? false)) {
        throw new InvalidArgumentException('live_reload must be true or false.');
    }
    $config['live_reload'] = ($config['live_reload'] ?? false) || getenv('VOLT_LIVE_RELOAD') === '1';
    $transport = $config['reload_transport'] ?? 'sse';
    if (!in_array($transport, ['sse', 'polling'], true)) {
        throw new InvalidArgumentException('reload_transport must be sse or polling.');
    }
    $config['reload_transport'] = $transport;
    $watch = $config['watch'] ?? ['views'];
    if (!is_array($watch) || !array_is_list($watch)) {
        throw new InvalidArgumentException('watch must be a list of project-relative directories.');
    }
    foreach ($watch as $directory) {
        if (!is_string($directory) || !preg_match('~^[a-zA-Z0-9_-][a-zA-Z0-9_.-]*(/[a-zA-Z0-9_-][a-zA-Z0-9_.-]*)*/?$~D', $directory)) {
            throw new InvalidArgumentException('watch must contain project-relative directories.');
        }
    }
    $config['watch'] = $watch;

    $driver = $config['server']['driver'] ?? 'external';
    if (!in_array($driver, ['external', 'builtin'], true)) {
        throw new InvalidArgumentException('server.driver must be external or builtin.');
    }
    $server = $config['server'][$driver] ?? [];
    $mode = $server['mode'] ?? 'dev';
    if (!in_array($mode, ['dev', 'preview'], true)) {
        throw new InvalidArgumentException("server.$driver.mode must be dev or preview.");
    }
    $reloadPort = $config['server']['reload_port'] ?? 8097;
    if (!is_int($reloadPort) || $reloadPort < 1 || $reloadPort > 65535) {
        throw new InvalidArgumentException('server.reload_port must be an integer from 1 to 65535.');
    }
    $config['server'] = ['driver' => $driver, 'mode' => $mode, 'reload_port' => $reloadPort] + $server;

    $config['root'] = $root;
    $config['pages'] ??= ['/' => ['view' => 'index', 'title' => 'Home']];
    if (!is_array($config['pages'])) {
        throw new InvalidArgumentException('pages must map URL paths to views.');
    }
    foreach ($config['pages'] as $route => $page) {
        if (!is_string($route) || !preg_match('~^/(?:[a-zA-Z0-9_-]+/)*$~D', $route)
            || !is_array($page) || !is_string($page['view'] ?? null) || !is_string($page['title'] ?? null)
        ) {
            throw new InvalidArgumentException('Each page requires a URL path ending in /, a view, and a title.');
        }
    }
    $config['static_files'] ??= [];
    if (!is_array($config['static_files']) || !array_is_list($config['static_files'])) {
        throw new InvalidArgumentException('static_files must be a list of paths relative to public/.');
    }
    foreach ($config['static_files'] as $file) {
        if (!is_string($file) || !preg_match('~^(?:[a-zA-Z0-9_-]+/)*[a-zA-Z0-9_-][a-zA-Z0-9_.-]*$~D', $file)
            || abiMediaType($file) === null
        ) {
            throw new InvalidArgumentException('static_files must contain supported static asset paths relative to public/.');
        }
    }

    return $config;
}

function abiUrl(array $config, string $path, string $route): string
{
    $base = $config['base_path'];
    if ($base !== '') {
        return $base . '/' . $path;
    }

    $prefix = $route === '/' ? '' : str_repeat('../', substr_count(trim($route, '/'), '/') + 1);
    return $prefix . ($path === '' && $prefix === '' ? './' : $path);
}
