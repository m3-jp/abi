# Abi

English | [日本語](README.ja.md)

**Assemble. Bundle. Integrate.**

Abi renders PHP templates into static HTML, bundles and minifies CSS and JavaScript, and reloads the browser during development. It supports Phalcon 6 with Volt and Laravel 13 with Blade.

## Repositories

| Repository | Directory in this checkout | Contents |
| --- | --- | --- |
| [abi-core](https://github.com/m3-jp/abi-core) | [packages/abi/](packages/abi/) | The `m3/abi` Composer package and template adapters |
| [abi-phalcon](https://github.com/m3-jp/abi-phalcon) | [phalcon/](phalcon/) | Phalcon and Volt example |
| [abi-laravel](https://github.com/m3-jp/abi-laravel) | [laravel/](laravel/) | Laravel and Blade example |

## Getting started

Install PHP 8.4 or newer and Composer. From this checkout, enter the example directory (`laravel/` or `phalcon/`) and run the following commands.

```sh
cd "<project-directory>"
composer install
vendor/bin/abi build
vendor/bin/phpunit
vendor/bin/abi dev
```

For the Laravel example, open [Home](http://127.0.0.1:8106/) or [About](http://127.0.0.1:8106/about/). The build writes HTML and assets to `dist/`.

For Volt, see the [Phalcon README](phalcon/README.md) for the server settings. Both examples load the local Abi source through a Composer path repository.
