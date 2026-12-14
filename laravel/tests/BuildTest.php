<?php

declare(strict_types=1);

use Dom\HTMLDocument;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class BuildTest extends TestCase
{
    public static function buildCommands(): array
    {
        return [
            'Abi CLI' => ['vendor/bin/abi', 'build'],
            'Artisan' => ['artisan', 'abi:build'],
            'Artisan with spaces' => ['artisan', 'abi', 'build'],
        ];
    }

    #[DataProvider('buildCommands')]
    public function testBuildExportsBothPagesAndTheirAssets(string $entryPoint, string ...$arguments): void
    {
        $sample = dirname(__DIR__);
        $project = sys_get_temp_dir() . '/abi-build-' . bin2hex(random_bytes(8));
        self::assertTrue(mkdir($project, 0700));

        try {
            foreach (['config', 'public', 'resources', 'routes', 'vendor'] as $directory) {
                self::assertTrue(symlink($sample . '/' . $directory, $project . '/' . $directory));
            }
            self::assertTrue(mkdir($project . '/bootstrap'));
            self::assertTrue(copy($sample . '/bootstrap/app.php', $project . '/bootstrap/app.php'));
            self::assertTrue(copy($sample . '/artisan', $project . '/artisan'));
            $config = require $sample . '/abi.config.php';
            $config['output_dir'] = 'dist';
            $config['base_path'] = '';
            self::assertNotFalse(file_put_contents(
                $project . '/abi.config.php',
                "<?php\nreturn " . var_export($config, true) . ";\n",
            ));

            $process = proc_open(
                [PHP_BINARY, $entryPoint, ...$arguments],
                [1 => ['pipe', 'w'], 2 => ['redirect', 1]],
                $pipes,
                $project,
            );
            self::assertIsResource($process);
            $output = stream_get_contents($pipes[1]);
            fclose($pipes[1]);
            self::assertSame(0, proc_close($process), (string) $output);

            $dist = $project . '/dist';
            $this->assertBuiltPage($dist, '/index.html', 'Hello World');
            self::assertStringContainsString('Rendered with Laravel 13 and Blade.', (string) file_get_contents($dist . '/index.html'));
            $this->assertBuiltPage($dist, '/about/index.html', 'About Abi');
        } finally {
            $entries = new RecursiveDirectoryIterator($project, FilesystemIterator::SKIP_DOTS);
            foreach (new RecursiveIteratorIterator($entries, RecursiveIteratorIterator::CHILD_FIRST) as $entry) {
                if ($entry->isDir() && !$entry->isLink()) {
                    rmdir($entry->getPathname());
                } else {
                    unlink($entry->getPathname());
                }
            }
            rmdir($project);
        }
    }

    private function assertBuiltPage(string $dist, string $path, string $heading): void
    {
        $file = $dist . $path;
        self::assertFileExists($file);
        $html = HTMLDocument::createFromFile($file);
        self::assertSame($heading, $html->querySelector('h1')?->textContent);
        self::assertNull($html->querySelector('style, script:not([src])'));
        self::assertNull($html->querySelector('script[data-revision]'));

        foreach (['link[rel="stylesheet"][href]' => 'href', 'script[src]' => 'src', 'img[src]' => 'src'] as $selector => $attribute) {
            $elements = $html->querySelectorAll($selector);
            self::assertNotEmpty($elements, "$path has no $selector references");
            foreach ($elements as $element) {
                $url = $element->getAttribute($attribute);
                self::assertNotEmpty($url, "$path contains an empty $attribute");
                $resolved = realpath(dirname($file) . '/' . $url);
                self::assertNotFalse($resolved, "$path references a missing asset: $url");
                self::assertStringStartsWith($dist . '/', $resolved, "$path references an asset outside dist/: $url");
                self::assertFileExists($resolved);
            }
        }
    }
}
