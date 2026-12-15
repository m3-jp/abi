# Abi

[English](README.md) | 日本語

**Assemble. Bundle. Integrate.**

AbiはPHPテンプレートを静的HTMLに変換し、CSSとJavaScriptを集約・圧縮します。開発中はテンプレートの編集を検知してブラウザを再読み込みします。Phalcon 6のVoltとLaravel 13のBladeに対応します。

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

## リポジトリ

| リポジトリ | このリポジトリ内の場所 | 内容 |
| --- | --- | --- |
| [abi-core](https://github.com/m3-jp/abi-core) | [packages/abi/](packages/abi/) | Composerパッケージ `m3/abi` とテンプレート連携 |
| [abi-phalcon](https://github.com/m3-jp/abi-phalcon) | [phalcon/](phalcon/) | PhalconとVoltのサンプル |
| [abi-laravel](https://github.com/m3-jp/abi-laravel) | [laravel/](laravel/) | LaravelとBladeのサンプル |

## はじめ方

PHP 8.4以上とComposerが必要です。このリポジトリのルートから、対象のプロジェクトディレクトリ（`laravel/` または `phalcon/`）に移動して実行します。

```sh
cd "<プロジェクトディレクトリ>"
composer install
vendor/bin/abi build
vendor/bin/phpunit
vendor/bin/abi dev
```

Laravel版は[トップ](http://127.0.0.1:8106/)と[About](http://127.0.0.1:8106/about/)を確認できます。静的ビルドの成果物は `dist/` に出力されます。

Volt版のサーバー設定は[Phalcon版のREADME](phalcon/README.ja.md)を参照してください。両サンプルはComposerの `path` リポジトリでローカルのAbiを読み込みます。
