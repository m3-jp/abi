<?php

declare(strict_types=1);

namespace Abi\Volt;

use Phalcon\Di\FactoryDefault;
use Phalcon\Mvc\View\Engine\Volt;
use Phalcon\Mvc\View\Simple;

use function Abi\abiUrl;
use function Abi\bundleAbiPage;
use function Abi\ensureDirectory;

function renderAbiPage(
    FactoryDefault $di,
    string $outputDirectory,
    string $route,
    array $config,
    ?string $revision = null,
    bool $recompile = false,
    bool $development = false,
): string {
    $development = $development || $revision !== null;
    $root = $config['root'];
    $cache = $root . '/storage/volt';
    ensureDirectory($cache);

    $view = new Simple();
    $view->setDI($di);
    $view->setViewsDir($root . '/views/');
    $view->registerEngines([
        '.volt' => function (Simple $view) use ($di, $cache, $development, $recompile): Volt {
            $volt = new Volt($view, $di);
            $volt->setOptions([
                'path' => $cache . '/',
                'always' => $recompile || $development,
                'autoescape' => true,
            ]);

            return $volt;
        },
    ]);

    $page = $config['pages'][$route];
    $html = $view->render($page['view'], [
        'title' => $page['title'],
        'route' => $route,
        'rootUrl' => abiUrl($config, '', $route),
    ]);

    return bundleAbiPage($html, $outputDirectory, $route, $config, $revision, $development);
}
