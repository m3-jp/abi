<?php

declare(strict_types=1);

namespace Abi\Blade;

use Illuminate\Contracts\Console\Kernel as ConsoleKernel;
use Illuminate\Contracts\Http\Kernel as HttpKernel;
use Illuminate\Contracts\View\Factory;
use Illuminate\Foundation\Application;
use Illuminate\Http\Request;
use RuntimeException;

use function Abi\abiConfig;
use function Abi\abiUrl;
use function Abi\buildAbiSite;
use function Abi\bundleAbiPage;
use function Abi\ensureDirectory;
use function Abi\serveAbiSite;

function bladeViews(string $root, bool $development): Factory
{
    $bootstrap = $root . '/bootstrap/app.php';
    if (!is_file($bootstrap) || !(($app = require $bootstrap) instanceof Application)) {
        throw new RuntimeException('The Blade adapter requires a Laravel application in bootstrap/app.php.');
    }

    ensureDirectory($app->bootstrapPath('cache'));
    if ($development) {
        $app->instance('request', Request::capture());
        $app->make(HttpKernel::class)->bootstrap();
    } else {
        $app->make(ConsoleKernel::class)->bootstrap();
    }

    return $app->make(Factory::class);
}

function renderAbiPage(
    Factory $views,
    string $output,
    string $route,
    array $config,
    ?string $revision = null,
    bool $development = false,
): string {
    $page = $config['pages'][$route];
    $html = $views->make($page['view'], [
        'title' => $page['title'],
        'route' => $route,
        'rootUrl' => abiUrl($config, '', $route),
    ])->render();

    return bundleAbiPage($html, $output, $route, $config, $revision, $development);
}

function build(array $config): void
{
    $views = bladeViews($config['root'], development: false);
    $built = buildAbiSite($config, static fn (string $route, string $output): string =>
        renderAbiPage($views, $output, $route, $config),
    );
    foreach ($built as $path) {
        fwrite(STDOUT, "Built $path\n");
    }
}

function serve(string $root): void
{
    $config = abiConfig($root);
    serveAbiSite($config, static fn (string $public, string $route, ?string $revision): string =>
        renderAbiPage(bladeViews($root, development: true), $public, $route, $config, $revision, development: true),
    );
}
