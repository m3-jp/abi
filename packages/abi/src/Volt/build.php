<?php

declare(strict_types=1);

namespace Abi\Volt;

use Phalcon\Cli\Console;
use Phalcon\Di\FactoryDefault\Cli;

function build(array $config): void
{
    $container = new Cli();
    $container->setShared('abiConfig', fn (): array => $config);
    $container->getShared('dispatcher')->setDefaultNamespace('Abi\\Volt');
    (new Console($container))->handle(['task' => 'site', 'action' => 'build']);
}
