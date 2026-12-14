# Abi — Assemble. Bundle. Integrate.

English | [日本語](README.ja.md)

Abi bundles CSS and JavaScript from rendered HTML, builds static pages, and
supports live reload via SSE or polling.

The [Phalcon 6 demo](https://github.com/m3-jp/abi-phalcon) uses Volt and the
[Laravel 13 demo](https://github.com/m3-jp/abi-laravel) uses Blade. In the [Abi development repository](https://github.com/m3-jp/abi), each demo installs
`m3/abi` through a Composer path repository. Run `vendor/bin/abi build`
or `vendor/bin/abi dev` from the directory containing `abi.config.php`.

Set `adapter` to `blade` for Laravel. The Blade adapter loads the application
from `bootstrap/app.php` and renders with Laravel's view factory. The default
adapter is `volt`. Install `laravel/framework` or `phalcon/phalcon` in the
consumer project's Composer dependencies for the corresponding adapter.

Shared build, asset, and server code lives in `src/`. The adapters live
in `src/Volt/` and `src/Blade/`. Templates, public files, caches, and build
output belong to the consumer project.
