# Abi — Assemble. Bundle. Integrate.

English | [日本語](README.ja.md)

Abi bundles CSS and JavaScript from rendered HTML, builds static pages, and
supports live reload via SSE or polling.

## Features

- **PHP and Composer only.** Abi's build and development workflow runs without Node.js or npm.
- **Keep markup, CSS, and JavaScript together.** If you like keeping styles and behavior close to the markup in React or Next.js, you can do the same in Volt and Blade templates. Write plain `<style>` and `<script>` blocks without attributes. Abi extracts and bundles them from the rendered HTML and minifies them by default for static builds.
- **Live reload.** In dev mode, Abi reloads the browser page when watched templates change. Change notifications use SSE or polling.

## Install with Composer

For a new or existing PHP project, install the Abi core package from [Packagist](https://packagist.org/packages/m3/abi). While only the development branch is available, use:

```sh
composer require m3/abi:dev-main
```

Once a stable release is published, use:

```sh
composer require m3/abi
```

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
