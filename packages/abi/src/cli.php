<?php

declare(strict_types=1);

namespace Abi;

use Throwable;

function runCli(array $arguments, ?string $root = null): int
{
    $command = $arguments[1] ?? 'list';
    if (count($arguments) <= 2 && in_array($command, ['list', 'help', '--help', '-h'], true)) {
        fwrite(STDOUT, "Abi — Assemble. Bundle. Integrate.\n\n");
        fwrite(STDOUT, "Usage: vendor/bin/abi <command>\n\n  build  Export static HTML, CSS, and JavaScript (default: dist/)\n  dev    Start the built-in server or show the external URL\n");
        return 0;
    }

    if (count($arguments) !== 2 || !in_array($command, ['build', 'dev'], true)) {
        fwrite(STDERR, "Invalid command. Run vendor/bin/abi list for available commands.\n");
        return 1;
    }

    $root ??= getcwd() ?: '';
    if ($root === '' || !is_file($root . '/abi.config.php')) {
        fwrite(STDERR, "Run Abi from the project directory containing abi.config.php.\n");
        return 1;
    }

    try {
        $config = abiConfig($root);
        if ($command === 'dev') {
            return runAbiServer($config);
        }

        match ($config['adapter']) {
            'volt' => Volt\build($config),
            'blade' => Blade\build($config),
        };
        return 0;
    } catch (Throwable $error) {
        fwrite(STDERR, $error->getMessage() . "\n");
        return 1;
    }
}
