# Abi for Laravel

[English](README.md) | 日本語

このサンプルの現行のComposer設定は、[Abiの開発リポジトリ](https://github.com/m3-jp/abi)内の `../packages/abi` を参照します。以下の手順は開発リポジトリ内の `laravel/` で実行してください。

Laravel 13のBladeを使った静的サイトのサンプルです。トップとAboutが共通のレイアウトとヘッダーを使います。ヘッダーの「About this demo」でJavaScriptの動作を確認できます。

PHP 8.4以上とComposerが必要です。Phalcon版と同じく、`composer install` は `../packages/abi` をComposerの `path` リポジトリとして読み込み、`vendor/m3/abi` にシンボリックリンクを作ります。`laravel/` と `packages/abi/` を含むプロジェクトルートから実行します。

```sh
cd laravel
composer install
php artisan abi:dev
```

`php artisan abi dev` と `php artisan abi build` のように、スペースで区切る書き方も使えます。

[トップ](http://127.0.0.1:8106/)と[About](http://127.0.0.1:8106/about/)を開きます。`resources/views/` のBladeを保存すると、既定では8107番ポートのSSE経由でブラウザが再読み込みします。サーバーと監視はCtrl+Cで停止できます。

## 特長

- **Node.js不要。** ビルドと開発サーバーはPHPとComposerだけで動きます。
- **HTML・CSS・JavaScriptをテンプレートにまとめて書けます。** ReactやNext.jsでマークアップの近くにスタイルや動作を書く感覚で、VoltやBladeのテンプレートに属性なしの `<style>` と `<script>` を書けます。Abiは描画済みHTMLからそれらを取り出して集約し、静的ビルドでは既定で圧縮します。
- **開発中のライブリロード。** 監視対象のテンプレートを保存すると、ブラウザのページ全体が自動で再読み込みされます。変更通知にはSSEまたはポーリングを使います。

## Composerでインストール

新規または既存のPHPプロジェクトに、[Packagist](https://packagist.org/packages/m3/abi)からAbi本体を追加できます。開発ブランチのみ公開されている間は、次のコマンドを使います。

```sh
composer require m3/abi:dev-main
```

安定版が公開されたら、バージョン指定なしでインストールできます。

```sh
composer require m3/abi
```

## 静的ビルド

LaravelのArtisan CLIでは `php artisan abi:build` でビルドできます。共通コマンドの `vendor/bin/abi build` も使えます。

```sh
php artisan abi:build
vendor/bin/phpunit
```

`dist/` に `index.html`、`about/index.html`、圧縮済みのCSS・JavaScript、画像を出力します。静的ホストでは `dist/` を公開し、各ディレクトリのインデックスに `index.html` を使います。手元でビルド結果を配信するには、`abi.config.php` の `server.builtin.mode` を `preview` に変更して `php artisan abi:dev` を起動します。

Phalcon版と同じローカルの起動スクリプトも使えます。`php abi dev` で開発サーバーを起動し、`php abi build` または `php console site:build` で静的ビルドを実行します。

## 設定

`abi.config.php` はCLIと動的配信で共通です。

| 項目 | 既定値と動作 |
| --- | --- |
| `adapter` | `blade`。LaravelのBladeでビューを描画します。 |
| `pages` | `/` は `index`、`/about/` は `about` を描画します。末尾が `/` のURLごとにビュー名とタイトルを指定します。ビューには `$title`、`$route`、`$rootUrl` が渡ります。 |
| `static_files` | `['images/abi-mark.png']`。`public/` から静的ビルドにコピーするファイルの一覧です。 |
| `minify.css` / `minify.js` | `null`。開発時は圧縮せず、静的ビルドでは圧縮します。`true` または `false` で上書きできます。 |
| `output_dir` | `dist`。プロジェクトルートからの相対パスで指定する静的ビルドの出力先です。 |
| `assets_dir` | `assets`。静的ビルドでは `output_dir`、動的配信では `public/` からの相対パスです。 |
| `base_path` | 空文字。相対URLを生成します。`/blog/` などを指定すると、生成URLに接頭辞が付きます。 |
| `live_reload` | `true`。`dev` でテンプレートを編集するとブラウザを自動で再読み込みします。 |
| `reload_transport` | `sse`。持続接続で変更を通知します。`polling` を選ぶとブラウザが定期的に変更を確認します。 |
| `watch` | `['resources/views']`。プロジェクトルートからの相対パスで、変更を再帰的に監視するディレクトリを指定します。 |
| `server.driver` | `builtin`。PHP内蔵サーバーで配信します。既存のWebサーバーを使う場合は `external` を選びます。 |
| `server.reload_port` | `8107`。SSEの待ち受けポートです。 |
| `server.builtin` | `host` は `127.0.0.1`、`port` は `8106`、`mode` は `dev`。直近の静的ビルドを配信するには `mode` を `preview` に変更します。 |
| `server.external` | サンプルでは未設定です。`external` を選ぶ場合は、表示する `url` と配信する `mode` を指定します。 |

属性のない `<style>` と `<script>` が集約対象です。

Bladeのコンパイル先は `storage/framework/views/` です。PHPが `bootstrap/cache/`、`storage/`、`public/assets/` に書き込めるようにします。ページのURLと開発時の配信はAbiが管理し、LaravelのビューサービスでBladeを描画します。
