# Abi for Phalcon

[English](README.md) | 日本語

このサンプルの現行のComposer設定は、[Abiの開発リポジトリ](https://github.com/m3-jp/abi)内の `../packages/abi` を参照します。以下の手順は開発リポジトリ内の `phalcon/` で実行してください。

Phalcon 6とVoltを使ったデモです。`/` と `/about/` は共通ヘッダーを使います。ヘッダーの「About this demo」ボタンでJavaScriptの動作を確認できます。

PHP 8.4以上とComposerが必要です。`composer install` はローカルの `../packages/abi` をComposerの `path` リポジトリから読み込みます。

```sh
composer install
vendor/bin/abi dev
```

既定の `server.driver = 'external'` では、`vendor/bin/abi dev` が既存のNginxのURLを表示します。Nginxは `public/` をドキュメントルートにして、ページとアセットのリクエストを `public/index.php` に渡します。`builtin` を選ぶとPHP内蔵サーバーが起動します。既定のURLは http://127.0.0.1:8096/ です。

選んだドライバーの `mode` で、同じ `/` の表示を切り替えます。

- `dev` は編集中のVoltを描画します。ライブリロードが有効なら `views/hello.volt` を保存するとブラウザが再読み込みします。
- `preview` は最後にビルドしたHTMLとアセットを配信します。最初に `vendor/bin/abi build` を実行してください。編集を反映するには再ビルドします。

既定のSSEでライブリロードを使うときは `vendor/bin/abi dev` を開いたままにします。ブラウザはSSE接続を一本開き、その接続で変更通知を受け取ります。Ctrl+Cで監視と内蔵サーバーを停止できます。ドライバー、通知方式、待ち受けポートを変えたらコマンドを再起動します。

`external` では、Nginxで通知のURL（既定は `/__reload`）を `http://127.0.0.1:8097` にリバースプロキシし、`proxy_buffering off` を設定します。`builtin` ではページとSSEで別々のポートを使い、ブラウザで開くページのURLはそのままです。

共用サーバーなどでは、`reload_transport` を `'polling'` にできます。ブラウザは約1秒おきに `/__reload_poll` を呼び出します。このURLは通常のページと同じフロントコントローラーで処理でき、SSE用のプロキシや常駐プロセスは不要です。`external` では `vendor/bin/abi dev` はURLを表示して終了します。

PHPから `storage/volt/` と `public/` 内のアセット出力先に書き込めるようにします。

```sh
vendor/bin/abi list
vendor/bin/abi build
```

Phalcon版の `php console` からもAbiを実行できます。ビルドは `php console abi:build`、開発サーバーは `php console abi:dev`、ヘルプは `php console abi:list` です。`php console abi dev` のようにスペースで区切る書き方も使えます。

既定では `dist/` にトップとAboutのHTML、CSS・JS・画像が出力されます。静的ホストではディレクトリのインデックスとして `index.html` を配信する設定で、`dist/` の中身を公開できます。

`vendor/bin/phpunit` で、２ページの静的ビルドとアセット参照を確認できます。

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

## 設定

`abi.config.php` はCLIと動的配信で共通です。

| 項目 | 既定値と動作 |
| --- | --- |
| `minify.css` / `minify.js` | `null` なら `dev` では圧縮なし、静的ビルドでは圧縮ありです。各項目を `true` または `false` にすると上書きできます。 |
| `output_dir` | 静的ビルドの出力先。プロジェクトからの相対パスで、既定は `dist` です。 |
| `assets_dir` | `output_dir` または動的配信の `public/` からの相対パス。既定は `assets` です。 |
| `base_path` | 既定の空文字と `/` では相対URLを出力します。`/blog/` なら生成URLに接頭辞が付きます。成果物を静的ホストに置く際はその接頭辞で公開してください。 |
| `live_reload` | `dev` での自動再読み込み。既定は `true` です。従来の `VOLT_LIVE_RELOAD=1` も `dev` で使えます。 |
| `reload_transport` | 既定は `sse`。共用サーバーでは `polling` を選べます。 |
| `watch` | 変更を検知するプロジェクト相対ディレクトリの一覧。既定は `['views']` で、配下を再帰的に監視します。例は `['views', 'public/css']` です。Voltのキャッシュ、静的ビルド出力先、動的アセット出力先は除外します。 |
| `server.driver` | `external` または `builtin`。既定は `external` です。 |
| `server.reload_port` | SSEの待ち受けポート。既定は `8097` です。`external` で変更したときはNginxの転送先も合わせます。 |
| `server.external` | 表示する `url` と配信する `mode`。既定は `http://cms-p.test/` と `dev` です。 |
| `server.builtin` | 待ち受ける `host` と `port`、配信する `mode`。既定は `127.0.0.1`、`8096`、`dev` です。 |

属性のない `<style>`・`<script>` が集約対象です。同じ内容は一度だけ出力し、内容や圧縮設定が変わるとファイル名が変わります。圧縮済みファイルは再利用されます。CSSの自動スコープやJSモジュールのバンドルは行いません。JSは通常のブラウザ用スクリプトとして書き、CSS内の相対URLはアセット出力先から解決されます。
