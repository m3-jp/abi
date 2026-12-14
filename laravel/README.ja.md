# Abi for Laravel

[English](README.md) | 日本語

このサンプルの現行のComposer設定は、[Abiの開発リポジトリ](https://github.com/m3-jp/abi)内の `../packages/abi` を参照します。以下の手順は開発リポジトリ内の `laravel/` で実行してください。

Laravel 13のBladeを使った静的サイトのサンプルです。トップとAboutが共通のレイアウトとヘッダーを使います。ヘッダーの「About this demo」でJavaScriptの動作を確認できます。

PHP 8.4以上とComposerが必要です。Phalcon版と同じく、`composer install` は `../packages/abi` をComposerの `path` リポジトリとして読み込み、`vendor/m3/abi` にシンボリックリンクを作ります。`laravel/` と `packages/abi/` を含むプロジェクトルートから実行します。

```sh
cd laravel
composer install
vendor/bin/abi dev
```

[トップ](http://127.0.0.1:8106/)と[About](http://127.0.0.1:8106/about/)を開きます。`resources/views/` のBladeを保存すると、既定では8107番ポートのSSE経由でブラウザが再読み込みします。サーバーと監視はCtrl+Cで停止できます。

## 静的ビルド

```sh
vendor/bin/abi build
vendor/bin/phpunit
```

`dist/` に `index.html`、`about/index.html`、圧縮済みのCSS・JavaScript、画像を出力します。静的ホストでは `dist/` を公開し、各ディレクトリのインデックスに `index.html` を使います。手元でビルド結果を配信するには、`abi.config.php` の `server.builtin.mode` を `preview` に変更して `vendor/bin/abi dev` を起動します。

Phalcon版と同じローカルの起動スクリプトも使えます。`php abi dev` で開発サーバーを起動し、`php abi build` または `php console site:build` で静的ビルドを実行します。

## 設定

- `pages` に末尾が `/` のURLとBladeビュー名、ページタイトルを登録します。ビューには `$title`、`$route`、`$rootUrl` が渡ります。
- 各ビューの属性なしの `<style>` と `<script>` をAbiが集約します。圧縮の有無は `minify`、サブディレクトリへの配信は `base_path` で設定します。
- 画像などの公開素材は `public/` に置き、ビルドに含めるファイルを `static_files` に指定します。
- `watch` に変更を監視するディレクトリを指定します。`reload_transport` に `polling` を指定すると、ページと同じポートで変更を確認できます。`live_reload` を `false` にすると自動再読み込みを停止します。

Bladeのコンパイル先は `storage/framework/views/` です。PHPが `bootstrap/cache/`、`storage/`、`public/assets/` に書き込めるようにします。ページのURLと開発時の配信はAbiが管理し、LaravelのビューサービスでBladeを描画します。
