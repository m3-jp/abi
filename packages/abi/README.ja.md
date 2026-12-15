# Abi — Assemble. Bundle. Integrate.

[English](README.md) | 日本語

Abiは描画済みのHTMLからCSSとJavaScriptを集約し、静的ページを生成します。開発時はSSEまたはポーリングでライブリロードできます。Composerのパッケージ名は `m3/abi` です。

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

## はじめ方

PHP 8.4以上とComposerが必要です。[Abiの開発リポジトリ](https://github.com/m3-jp/abi)にある `phalcon/` または `laravel/` に移動し、`composer install` を実行すると、ローカルのAbiを読み込めます。

```sh
vendor/bin/abi build
vendor/bin/abi dev
```

コマンドは `abi.config.php` があるプロジェクトのルートで実行します。Laravel版は `adapter` に `blade` を設定し、`bootstrap/app.php` からLaravelを起動してBladeを描画します。既定のアダプターは `volt` です。利用側のComposerで、対応する `laravel/framework` または `phalcon/phalcon` を指定します。

## 構成

共通のビルド、アセット、配信処理は `src/` にあり、テンプレートエンジンとの連携は `src/Blade/` と `src/Volt/` にあります。テンプレート、公開素材、キャッシュ、生成物は利用側のプロジェクトに置きます。
