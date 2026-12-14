<?php

declare(strict_types=1);

namespace Abi;

use RuntimeException;

/** @return list<string> Paths of the generated HTML files relative to the project. */
function buildAbiSite(array $config, callable $render): array
{
    $output = $config['root'] . '/' . $config['output_dir'];
    $public = realpath($config['root'] . '/public');
    foreach ($config['static_files'] as $path) {
        $source = $public === false ? false : realpath($public . '/' . $path);
        if ($source === false || !str_starts_with($source, $public . '/') || !is_file($source)) {
            throw new RuntimeException("Static asset is missing from public/: $path");
        }
        $content = file_get_contents($source);
        if ($content === false) {
            throw new RuntimeException("Unable to read static asset: $path");
        }
        ensureDirectory(dirname($output . '/' . $path));
        writeOutput($output . '/' . $path, $content);
    }

    $built = [];
    foreach (array_keys($config['pages']) as $route) {
        $page = $route . 'index.html';
        ensureDirectory(dirname($output . $page));
        writeOutput($output . $page, $render($route, $output));
        $built[] = $config['output_dir'] . $page;
    }
    return $built;
}
