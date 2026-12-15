# Abi for Laravel

English | [日本語](README.ja.md)

A two-page static site example for Abi using Laravel 13 and Blade. Home and About share a layout and header. The header’s **About this demo** button demonstrates the bundled JavaScript.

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

Install PHP 8.4 or newer and Composer. Use the `laravel/` directory in the [Abi development repository](https://github.com/m3-jp/abi). The current Composer configuration loads `m3/abi` from `../packages/abi`.

```sh
composer install
php artisan abi:build
vendor/bin/phpunit
php artisan abi:dev
```

Use `php artisan abi dev` or `php artisan abi build` for the space-separated forms.

Open [Home](http://127.0.0.1:8106/) and [About](http://127.0.0.1:8106/about/). The built-in server uses port 8106 and SSE uses port 8107.

## Build and preview

Run `php artisan abi:build` from this directory to build with Laravel’s Artisan CLI. The shared command `vendor/bin/abi build` is also available.

The build writes HTML, minified CSS and JavaScript, and the demo image to `dist/`. Publish that directory on a static host configured to serve `index.html` as the directory index.

In `abi.config.php`, set the selected server's `mode` to `dev` to render templates on request, or `preview` to serve the last static build. Edit the Blade templates in `resources/views/` to try live reload in dev mode. Choose `polling` for requests on the same origin or `sse` for a persistent connection.

## Configuration

The CLI and dynamic serving use the same `abi.config.php` file.

| Setting | Default and behavior |
| --- | --- |
| `adapter` | `blade`. Renders views with Laravel Blade. |
| `pages` | `/` renders `index` and `/about/` renders `about`. Specify a view and title for each URL ending in `/`. Views receive `$title`, `$route`, and `$rootUrl`. |
| `static_files` | `['images/abi-mark.png']`. Files to copy from `public/` to the static build. |
| `minify.css` / `minify.js` | `null`. Minifies static builds and skips minification in dev mode. Set either value to `true` or `false` to override. |
| `output_dir` | `dist`. Static build output relative to the project root. |
| `assets_dir` | `assets`. Asset output relative to `output_dir` for builds or `public/` for dynamic serving. |
| `base_path` | Empty string. Generates relative URLs. A value such as `/blog/` prefixes generated URLs. |
| `live_reload` | `true`. Reloads the browser after template edits in dev mode. |
| `reload_transport` | `sse`. Sends updates over a persistent connection. Use `polling` to check for changes periodically. |
| `watch` | `['resources/views']`. Project-relative directories to watch recursively. |
| `server.driver` | `builtin`. Uses the PHP built-in server. Select `external` to use an existing web server. |
| `server.reload_port` | `8107`. SSE listener port. |
| `server.builtin` | `host` is `127.0.0.1`, `port` is `8106`, and `mode` is `dev`. Set `mode` to `preview` to serve the last static build. |
| `server.external` | Unset in the example. When selecting `external`, specify the `url` to display and the serving `mode`. |
