# Abi — Assemble. Bundle. Integrate.

[English](README.md) | 日本語

Abiは描画済みのHTMLからCSSとJavaScriptを集約し、静的ページを生成します。開発時はSSEまたはポーリングでライブリロードできます。Composerのパッケージ名は `m3/abi` です。

## はじめ方

PHP 8.4以上とComposerが必要です。[Abiの開発リポジトリ](https://github.com/m3-jp/abi)にある `phalcon/` または `laravel/` に移動し、`composer install` を実行すると、ローカルのAbiを読み込めます。

```sh
vendor/bin/abi build
vendor/bin/abi dev
```

コマンドは `abi.config.php` があるプロジェクトのルートで実行します。Laravel版は `adapter` に `blade` を設定し、`bootstrap/app.php` からLaravelを起動してBladeを描画します。既定のアダプターは `volt` です。利用側のComposerで、対応する `laravel/framework` または `phalcon/phalcon` を指定します。

## 構成

共通のビルド、アセット、配信処理は `src/` にあり、テンプレートエンジンとの連携は `src/Blade/` と `src/Volt/` にあります。テンプレート、公開素材、キャッシュ、生成物は利用側のプロジェクトに置きます。
