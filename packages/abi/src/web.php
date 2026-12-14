<?php

declare(strict_types=1);

namespace Abi;

function serveAbiSite(array $config, callable $render): void
{
    $requestPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    $path = $requestPath;
    $base = $config['base_path'];
    if ($base !== '' && ($path === $base || str_starts_with($path, $base . '/'))) {
        $path = substr($path, strlen($base)) ?: '/';
    }

    $method = $_SERVER['REQUEST_METHOD'];
    if (!in_array($method, ['GET', 'HEAD'], true)) {
        header('Allow: GET, HEAD');
        http_response_code(405);
        echo 'Method Not Allowed';
        return;
    }

    $pages = $config['pages'];
    if (!str_ends_with($requestPath, '/') && isset($pages[rtrim($path, '/') . '/'])) {
        $query = parse_url($_SERVER['REQUEST_URI'], PHP_URL_QUERY);
        $target = $requestPath . '/' . ($query === null ? '' : '?' . $query);
        header('Location: ' . $target, true, 308);
        return;
    }

    $head = $method === 'HEAD';
    $liveReload = $config['live_reload'];
    header('Cache-Control: no-store');
    if ($config['server']['mode'] === 'preview') {
        $output = $config['root'] . '/' . $config['output_dir'];
        if (!serveAbiFile($output, $path, preview: true)) {
            $missingBuild = $path === '/' && !is_file($output . '/index.html');
            http_response_code($missingBuild ? 503 : 404);
            if (!$head) {
                echo $missingBuild ? 'No build found. Run vendor/bin/abi build first.' : 'Not Found';
            }
        }
        return;
    }

    if ($liveReload && $path === '/reload.js') {
        serveAbiFile(dirname(__DIR__) . '/resources', $path, preview: false);
        return;
    }

    $public = $config['root'] . '/public';
    if (serveAbiFile($public, $path, preview: false)) {
        return;
    }

    if (isset($pages[$path])) {
        header('Content-Type: text/html; charset=UTF-8');
        if (!$head) {
            $revision = $liveReload ? templateRevision($config) : null;
            echo $render($public, $path, $revision);
        }
        return;
    }

    if ($liveReload && $config['reload_transport'] === 'polling' && $path === '/__reload_poll') {
        header('Content-Type: text/plain; charset=UTF-8');
        if (!$head) {
            echo templateRevision($config);
        }
        return;
    }

    http_response_code(404);
    if (!$head) {
        echo 'Not Found';
    }
}
