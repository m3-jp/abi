# Abi — Assemble. Bundle. Integrate.

AbiはPHPテンプレートから静的HTMLを生成し、CSS・JavaScriptの集約と圧縮、開発時のライブリロードを提供するツールです。開発にはPHP 8.4以上とComposerを使います。

## プロジェクト構成

- [`packages/abi/`](packages/abi/README.md) はComposerパッケージ `m3/abi` のソースです。共通のビルド、アセット処理、ライブリロードは `src/` にあり、Phalcon 6とVoltの連携は `src/Volt/`、LaravelとBladeの連携は `src/Blade/` にあります。
- [`phalcon/`](phalcon/README.md) は **Abi for Phalcon** のサンプルです。Composerの `path` リポジトリでローカルのAbiを読み込みます。設定は `abi.config.php`、テンプレートは `views/`、公開エントリーポイントは `public/index.php` です。
- [`laravel/`](laravel/README.md) は **Abi for Laravel** のサンプルです。設定は `abi.config.php`、Bladeテンプレートは `resources/views/`、公開エントリーポイントは `public/index.php` です。
- テンプレートエンジン固有の処理は各連携側に置きます。

## 実行と確認

作業ルートから対象のサンプルに移動して実行します。

```sh
cd laravel  # Phalcon版は cd phalcon
composer install
vendor/bin/abi build
vendor/bin/phpunit
```

- ビルドの既定出力先は各サンプルの `dist/` です。PHPUnitのビルドテストは一時ディレクトリでCLIを実行し、トップとAboutのHTMLおよび参照先のCSS・JS・画像を確認します。
- ブラウザ確認は各サンプルのディレクトリで `vendor/bin/abi dev` を実行し、設定されたURLの `/` と `/about/` を開きます。`dev` はテンプレートを描画し、`preview` は直近のビルド成果物を配信します。サーバーとライブリロードの設定は[Laravel版](laravel/README.md)または[Phalcon版](phalcon/README.md)のREADMEを参照してください。

パッケージの変更は `packages/abi/` で行います。設定、テンプレート、公開素材、キャッシュ、生成物は利用側プロジェクトに属します。
