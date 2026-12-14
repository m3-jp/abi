<?php

declare(strict_types=1);

namespace Abi;

use InvalidArgumentException;
use ParseError;
use RuntimeException;

function watchAbiReload(string $root, string $host, int $port, ?array $pageCommand = null): int
{
    $listener = @stream_socket_server("tcp://$host:$port", $errorCode, $errorMessage);
    if ($listener === false) {
        throw new RuntimeException("Cannot start Abi SSE on $host:$port ($errorMessage).");
    }
    stream_set_blocking($listener, false);
    $process = null;
    $clients = [];
    $running = true;

    if (function_exists('pcntl_signal')) {
        pcntl_async_signals(true);
        $stop = static function () use (&$running): void {
            $running = false;
        };
        pcntl_signal(SIGINT, $stop);
        pcntl_signal(SIGTERM, $stop);
    }

    try {
        if ($pageCommand !== null) {
            $process = proc_open($pageCommand, [STDIN, STDOUT, STDERR], $pipes);
            if ($process === false) {
                throw new RuntimeException('Cannot start the PHP page server.');
            }
        }
        fwrite(STDOUT, "Abi SSE — $host:$port\n");
        $config = abiConfig($root);
        $revision = templateRevision($config);
        $heartbeat = microtime(true) + 15;

        while ($running) {
            if (is_resource($process) && !($status = proc_get_status($process))['running']) {
                return $status['exitcode'] < 0 ? 1 : $status['exitcode'];
            }
            $read = [$listener];
            foreach ($clients as $client) {
                $read[] = $client['socket'];
            }
            $write = $except = null;
            if (@stream_select($read, $write, $except, 0, 350_000) === false) {
                continue;
            }

            $now = microtime(true);
            try {
                $config = abiConfig($root);
                $nextRevision = templateRevision($config);
            } catch (InvalidArgumentException | ParseError) {
                $nextRevision = $revision;
            }
            $message = $nextRevision !== $revision ? abiRevisionEvent($nextRevision) : '';
            $revision = $nextRevision;
            if ($now >= $heartbeat) {
                $message .= ": heartbeat\n\n";
                $heartbeat = $now + 15;
            }

            foreach ($read as $socket) {
                if ($socket === $listener) {
                    $socket = @stream_socket_accept($listener, 0);
                    if (is_resource($socket)) {
                        if (count($clients) >= 64) {
                            fclose($socket);
                        } else {
                            stream_set_blocking($socket, false);
                            $clients[(int) $socket] = ['socket' => $socket, 'request' => '', 'deadline' => $now + 5];
                        }
                    }
                    continue;
                }

                $id = (int) $socket;
                $chunk = @fread($socket, 8192);
                if ($chunk === false || feof($socket)) {
                    fclose($socket);
                    unset($clients[$id]);
                } elseif (isset($clients[$id]['deadline'])) {
                    $clients[$id]['request'] .= $chunk;
                }
            }

            foreach ($clients as $id => &$client) {
                $payload = $message;
                if (isset($client['deadline'])) {
                    $request = $client['request'];
                    if ($now >= $client['deadline'] || strlen($request) > 16_384) {
                        fclose($client['socket']);
                        unset($clients[$id]);
                        continue;
                    }
                    if (!str_contains($request, "\r\n\r\n")) {
                        continue;
                    }
                    if (!preg_match('~^GET /(?:[a-zA-Z0-9_.-]+/)*__reload HTTP/1\.[01]\r\n~', $request)
                        || $config['server']['mode'] !== 'dev' || !$config['live_reload']
                        || $config['reload_transport'] !== 'sse'
                    ) {
                        @fwrite($client['socket'], "HTTP/1.0 404 Not Found\r\nContent-Length: 0\r\n\r\n");
                        fclose($client['socket']);
                        unset($clients[$id]);
                        continue;
                    }
                    $payload = "HTTP/1.0 200 OK\r\nContent-Type: text/event-stream\r\n"
                        . "Cache-Control: no-cache, no-transform\r\nX-Accel-Buffering: no\r\n"
                        . "Access-Control-Allow-Origin: *\r\n\r\nretry: 5000\n\n" . abiRevisionEvent($revision);
                    unset($client['deadline'], $client['request']);
                }
                if ($payload !== '' && @fwrite($client['socket'], $payload) !== strlen($payload)) {
                    fclose($client['socket']);
                    unset($clients[$id]);
                }
            }
            unset($client);
        }

        return 0;
    } finally {
        foreach ($clients as $client) {
            fclose($client['socket']);
        }
        fclose($listener);
        if (is_resource($process)) {
            proc_terminate($process);
            proc_close($process);
        }
    }
}

function abiRevisionEvent(string $revision): string
{
    return "event: revision\ndata: $revision\n\n";
}
