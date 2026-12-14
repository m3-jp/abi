<?php

declare(strict_types=1);

namespace Abi;

use InvalidArgumentException;

function runAbiServer(array $config): int
{
    $server = $config['server'];
    $watch = $server['mode'] === 'dev' && $config['live_reload'] && $config['reload_transport'] === 'sse';
    if ($server['driver'] === 'external') {
        $url = $server['url'] ?? 'http://cms-p.test/';
        if (!is_string($url) || !filter_var($url, FILTER_VALIDATE_URL)
            || !in_array(parse_url($url, PHP_URL_SCHEME), ['http', 'https'], true)
        ) {
            throw new InvalidArgumentException('server.external.url must be an HTTP or HTTPS URL.');
        }

        fwrite(STDOUT, "Abi {$server['mode']} — $url\n");
        return $watch
            ? watchAbiReload($config['root'], '127.0.0.1', $server['reload_port'])
            : 0;
    }

    $host = $server['host'] ?? '127.0.0.1';
    $port = $server['port'] ?? 8096;
    if (!is_string($host) || !preg_match('/^[a-zA-Z0-9.-]+$/D', $host)) {
        throw new InvalidArgumentException('server.builtin.host must be an IPv4 address or hostname.');
    }
    if (!is_int($port) || $port < 1 || $port > 65535) {
        throw new InvalidArgumentException('server.builtin.port must be an integer from 1 to 65535.');
    }

    $address = "$host:$port";
    $public = $config['root'] . '/public';
    $command = [PHP_BINARY, '-S', $address, '-t', $public, $public . '/index.php'];
    fwrite(STDOUT, "Abi {$server['mode']} — http://$address/\n");
    if (!$watch) {
        $process = proc_open($command, [STDIN, STDOUT, STDERR], $pipes);
        return is_resource($process) ? proc_close($process) : 1;
    }
    if ($port === $server['reload_port']) {
        throw new InvalidArgumentException('The page server and SSE listener must use different ports.');
    }

    return watchAbiReload($config['root'], $host, $server['reload_port'], $command);
}
