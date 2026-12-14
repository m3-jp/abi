<?php

declare(strict_types=1);

namespace Abi;

use Composer\InstalledVersions;
use Dom\HTMLDocument;
use FilesystemIterator;
use MatthiasMullie\Minify\CSS;
use MatthiasMullie\Minify\JS;
use RecursiveCallbackFilterIterator;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use RuntimeException;
use SplFileInfo;

function bundleAbiPage(
    string $html,
    string $outputDirectory,
    string $route,
    array $config,
    ?string $revision = null,
    bool $development = false,
): string {
    $minifyCss = $config['minify']['css'] ?? !$development;
    $minifyJs = $config['minify']['js'] ?? !$development;
    $document = HTMLDocument::createFromString($html, overrideEncoding: 'UTF-8');
    $blocks = ['style' => [], 'script' => []];
    foreach ($document->querySelectorAll('style, script') as $element) {
        if ($element->hasAttributes()) {
            continue;
        }

        $source = trim($element->textContent);
        $blocks[$element->localName][$source] = $source;
        $element->remove();
    }

    if ($blocks['style'] !== []) {
        $css = implode("\n\n", $blocks['style']) . "\n";
        $link = $document->createElement('link');
        $link->setAttribute('rel', 'stylesheet');
        $path = writeAsset($outputDirectory, $config['assets_dir'], 'css', $css, $minifyCss);
        $link->setAttribute('href', abiUrl($config, $path, $route));
        $document->head->append($link);
    }

    if ($blocks['script'] !== []) {
        $scripts = [];
        foreach ($blocks['script'] as $source) {
            $scripts[] = "(function () {\n" . $source . "\n})();";
        }
        $script = $document->createElement('script');
        $js = implode("\n\n", $scripts) . "\n";
        $path = writeAsset($outputDirectory, $config['assets_dir'], 'js', $js, $minifyJs);
        $script->setAttribute('src', abiUrl($config, $path, $route));
        $script->setAttribute('defer', '');
        $document->head->append($script);
    }

    if ($revision !== null) {
        $reload = $document->createElement('script');
        $reload->setAttribute('src', abiUrl($config, 'reload.js', $route));
        $transport = $config['reload_transport'];
        $endpoint = $transport === 'polling' ? '__reload_poll' : '__reload';
        $reload->setAttribute('data-transport', $transport);
        $reload->setAttribute('data-endpoint', abiUrl($config, $endpoint, $route));
        if ($transport === 'sse' && $config['server']['driver'] === 'builtin') {
            $reload->setAttribute('data-port', (string) $config['server']['reload_port']);
        }
        $reload->setAttribute('data-revision', $revision);
        $reload->setAttribute('defer', '');
        $document->head->append($reload);
    }

    return $document->saveHtml();
}

function templateRevision(array $config): string
{
    clearstatcache(true);
    $root = $config['root'];
    $hash = hash_init('sha256');
    hash_update_file($hash, $root . '/abi.config.php');
    $generated = [$root . '/storage', $root . '/' . $config['output_dir'], $root . '/public/' . $config['assets_dir']];
    $files = [];
    foreach ($config['watch'] as $directory) {
        $path = realpath($root . '/' . $directory);
        if ($path === false || !str_starts_with($path, $root . '/') || !is_dir($path) || !is_readable($path)) {
            continue;
        }
        if (array_any($generated, static fn (string $dir): bool => $path === $dir || str_starts_with($path, $dir . '/'))) {
            continue;
        }

        $entries = new RecursiveCallbackFilterIterator(
            new RecursiveDirectoryIterator($path, FilesystemIterator::SKIP_DOTS),
            static function (SplFileInfo $entry) use ($generated): bool {
                return !$entry->isLink() && !in_array($entry->getPathname(), $generated, true);
            },
        );
        foreach (new RecursiveIteratorIterator($entries, flags: RecursiveIteratorIterator::CATCH_GET_CHILD) as $entry) {
            if ($entry->isFile()) {
                $files[$entry->getPathname()] = true;
            }
        }
    }
    ksort($files, SORT_STRING);
    foreach (array_keys($files) as $path) {
        $digest = @hash_file('sha256', $path);
        if ($digest !== false) {
            hash_update($hash, $path . "\0" . $digest . "\0");
        }
    }

    return hash_final($hash);
}

function writeAsset(string $directory, string $assetsDir, string $extension, string $content, bool $minify): string
{
    $fingerprint = $content;
    if ($minify) {
        $version = InstalledVersions::getReference('matthiasmullie/minify');
        $fingerprint = "abi-minify-v1\0" . $version . "\0" . $content;
    }
    $path = $assetsDir . '/app.' . substr(hash('sha256', $fingerprint), 0, 16) . '.' . $extension;
    ensureDirectory($directory . '/' . $assetsDir);

    if (!is_file($directory . '/' . $path)) {
        if ($minify) {
            $minifier = $extension === 'css' ? new class extends CSS {
                protected function canImportFile($path): bool
                {
                    // Preserve browser-resolved URLs and imports.
                    return false;
                }
            } : new JS();
            $content = $minifier->add($content)->minify();
        }
        writeOutput($directory . '/' . $path, $content);
    }

    return $path;
}

function ensureDirectory(string $path): void
{
    if (!is_dir($path) && !@mkdir($path, 0775, true) && !is_dir($path)) {
        throw new RuntimeException("Cannot create directory: $path");
    }
}

function writeOutput(string $path, string $content): void
{
    $temp = tempnam(dirname($path), '.build-');
    if ($temp === false) {
        throw new RuntimeException("Cannot create temporary file for: $path");
    }

    try {
        if (file_put_contents($temp, $content) !== strlen($content)
            || !chmod($temp, 0644)
            || !rename($temp, $path)
        ) {
            throw new RuntimeException("Cannot write: $path");
        }
    } finally {
        if (is_file($temp)) {
            unlink($temp);
        }
    }
}
