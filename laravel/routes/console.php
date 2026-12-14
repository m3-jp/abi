<?php

declare(strict_types=1);

use Illuminate\Contracts\View\Factory;
use Illuminate\Support\Facades\Artisan;

use function Abi\abiConfig;
use function Abi\Blade\renderAbiPage;
use function Abi\buildAbiSite;
use function Abi\runAbiServer;

Artisan::command('abi:build', function (Factory $views): void {
    $config = abiConfig(base_path());
    $built = buildAbiSite($config, static fn (string $route, string $output): string =>
        renderAbiPage($views, $output, $route, $config),
    );
    foreach ($built as $path) {
        $this->info("Built $path");
    }
})->purpose('Export static HTML, CSS, and JavaScript with Abi');

Artisan::command('abi:dev', function (): int {
    return runAbiServer(abiConfig(base_path()));
})->purpose('Start the Abi development server or show the external URL');
