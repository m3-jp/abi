# Abi for Laravel

English | [日本語](README.ja.md)

A two-page static site example for Abi using Laravel 13 and Blade. Home and About share a layout and header. The header’s **About this demo** button demonstrates the bundled JavaScript.

## Getting started

Install PHP 8.4 or newer and Composer. Use the `laravel/` directory in the [Abi development repository](https://github.com/m3-jp/abi). The current Composer configuration loads `m3/abi` from `../packages/abi`.

```sh
composer install
vendor/bin/abi build
vendor/bin/phpunit
vendor/bin/abi dev
```

Open [Home](http://127.0.0.1:8106/) and [About](http://127.0.0.1:8106/about/). The built-in server uses port 8106 and SSE uses port 8107.

## Build and preview

The build writes HTML, minified CSS and JavaScript, and the demo image to `dist/`. Publish that directory on a static host configured to serve `index.html` as the directory index.

In `abi.config.php`, set the selected server's `mode` to `dev` to render templates on request, or `preview` to serve the last static build. Edit the Blade templates in `resources/views/` to try live reload in dev mode. Choose `polling` for requests on the same origin or `sse` for a persistent connection. See the [Japanese README](README.ja.md) for more configuration details.
