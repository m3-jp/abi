# Abi for Phalcon

English | [日本語](README.ja.md)

A two-page static site example for Abi using Phalcon 6 and Volt. Home and About share a layout and header. The header’s **About this demo** button demonstrates the bundled JavaScript.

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

## Getting started

Install PHP 8.4 or newer and Composer. Use the `phalcon/` directory in the [Abi development repository](https://github.com/m3-jp/abi). The current Composer configuration loads `m3/abi` from `../packages/abi`.

```sh
composer install
vendor/bin/abi build
vendor/bin/phpunit
vendor/bin/abi dev
```

The default configuration points to an external server at `http://cms-p.test/` in preview mode. To run without a separate web server, change `server.driver` to `builtin`. The built-in server uses port 8096 in dev mode, with SSE on port 8097.

## Build and preview

The Phalcon console accepts `php console abi:build`, `php console abi:dev`, and `php console abi:list`. The space-separated form also works, for example `php console abi dev`.

The build writes HTML, minified CSS and JavaScript, and the demo image to `dist/`. Publish that directory on a static host configured to serve `index.html` as the directory index.

In `abi.config.php`, set the selected server's `mode` to `dev` to render templates on request, or `preview` to serve the last static build. Edit the Volt templates in `views/` to try live reload in dev mode. Choose `polling` for requests on the same origin or `sse` for a persistent connection. See the [Japanese README](README.ja.md) for more configuration details.
