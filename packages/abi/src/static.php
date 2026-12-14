<?php

declare(strict_types=1);

namespace Abi;

function serveAbiFile(string $directory, string $path, bool $preview): bool
{
    if ($preview && str_ends_with($path, '/')) {
        $path .= 'index.html';
    }

    $type = abiMediaType($path);
    if ($type === null || !preg_match('~^(/[a-zA-Z0-9_-][a-zA-Z0-9_.-]*)+$~D', $path)) {
        return false;
    }

    $root = realpath($directory);
    $file = $root === false ? false : realpath($root . $path);
    if ($file === false || !str_starts_with($file, $root . '/') || !is_file($file) || !is_readable($file)) {
        return false;
    }

    header('Content-Type: ' . $type);
    header('Cache-Control: no-store');
    if ($_SERVER['REQUEST_METHOD'] !== 'HEAD') {
        readfile($file);
    }

    return true;
}

function abiMediaType(string $path): ?string
{
    $types = [
        'html' => 'text/html; charset=UTF-8',
        'css' => 'text/css; charset=UTF-8',
        'js' => 'text/javascript; charset=UTF-8',
        'mjs' => 'text/javascript; charset=UTF-8',
        'png' => 'image/png',
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'webp' => 'image/webp',
        'avif' => 'image/avif',
        'gif' => 'image/gif',
        'svg' => 'image/svg+xml',
        'ico' => 'image/x-icon',
        'woff' => 'font/woff',
        'woff2' => 'font/woff2',
    ];
    return $types[strtolower(pathinfo($path, PATHINFO_EXTENSION))] ?? null;
}
