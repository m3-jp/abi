<?php

declare(strict_types=1);

namespace Abi\Volt;

use Phalcon\Di\FactoryDefault;

use function Abi\abiConfig;
use function Abi\serveAbiSite;

function serve(string $root): void
{
    $config = abiConfig($root);
    serveAbiSite($config, static fn (string $public, string $route, ?string $revision): string =>
        renderAbiPage(new FactoryDefault(), $public, $route, $config, $revision, development: true),
    );
}
