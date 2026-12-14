<?php

declare(strict_types=1);

namespace Abi\Volt;

use Phalcon\Cli\Task;
use Phalcon\Di\FactoryDefault;

use function Abi\buildAbiSite;

final class SiteTask extends Task
{
    public function buildAction(): void
    {
        $config = $this->getDI()->getShared('abiConfig');
        $di = new FactoryDefault();
        $built = buildAbiSite($config, static fn (string $route, string $output): string =>
            renderAbiPage($di, $output, $route, $config, recompile: true),
        );
        foreach ($built as $path) {
            fwrite(STDOUT, "Built $path\n");
        }
    }
}
