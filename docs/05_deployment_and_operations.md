# デプロイ・運用設計

## 公開環境

| 項目 | 内容 |
| --- | --- |
| サーバー | XREA |
| SSHユーザー | `fameal` |
| サーバー | `s325.xrea.com` |
| 初期URL | `http://fameal.s325.xrea.com/` |
| PHP CLI | `php82cli` |
| DB | MariaDB `fameal` |
| Composer | `/virtual/fameal/bin/composer` を `php82cli bin/composer` 形式で実行 |

SSLを有効化した後は、`APP_URL` を `https://fameal.s325.xrea.com` に変更します。

## 公開リポジトリ構成

公開用リポジトリはLaravel本体をルートにします。
卒制用資料がある親ディレクトリ `php-selfmade`、Docker用の外側ディレクトリ、MySQL実体ファイルは含めません。

```text
fameal-portfolio/
├── README.md
├── docs/
├── app/
├── bootstrap/
├── config/
├── database/
├── public/
├── resources/
├── routes/
├── tests/
├── .env.example
├── .env.xrea.example
├── composer.json
├── package.json
└── vite.config.js
```

## GitHubへ載せないもの

- `.env`
- `.env.production`
- SQLダンプ
- `mysql/` DB実体ファイル
- `vendor/`
- `node_modules/`
- `storage` 内の実行時生成ファイル
- XREAのDBパスワード、APIキー、APP_KEYなどの秘密情報

## XREA初回デプロイ手順

### 1. リポジトリをclone

```bash
cd /virtual/fameal
git clone https://github.com/Kiji-Tsuyaka/fameal-portfolio.git app
cd app
```

### 2. Composer install

XREAでは `/` を含むコマンド名が制限されることがあるため、ComposerをLaravelルートへコピーして `php82cli composer.phar` として実行します。

```bash
cp ../bin/composer composer.phar
php82cli composer.phar install --no-dev --optimize-autoloader
```

### 3. env作成

```bash
cp .env.xrea.example .env
```

`.env` の `DB_PASSWORD=CHANGE_ME` を、XREAのMariaDB作成時に設定したパスワードへ変更します。

```env
APP_NAME=Fameal
APP_ENV=production
APP_DEBUG=false
APP_URL=http://fameal.s325.xrea.com

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=fameal
DB_USERNAME=fameal
DB_PASSWORD=本番DBパスワード

MAIL_MAILER=log
FEATURE_PASSWORD_RESET=false
```

### 4. APP_KEY生成

```bash
php82cli artisan key:generate
```

### 5. DB作成・デモデータ投入

初回だけ以下を実行します。

```bash
php82cli artisan migrate:fresh --seed --force
```

2回目以降、デモユーザーの投稿を残したい場合は `migrate:fresh` ではなく `migrate --force` を使います。

```bash
php82cli artisan migrate --force
```

### 6. キャッシュ作成

```bash
php82cli artisan config:cache
php82cli artisan route:cache
php82cli artisan view:cache
```

## public_html の調整

Laravelは `public/` を公開ディレクトリにする必要があります。
XREAでは `/virtual/fameal/public_html` が公開ディレクトリのため、`public_html` にLaravel `public` の中身を配置します。

`public_html/index.php` の参照先をLaravel本体へ向けます。

```php
require __DIR__.'/../app/vendor/autoload.php';
$app = require_once __DIR__.'/../app/bootstrap/app.php';
```

CSS/JS、画像、`.htaccess` も `public_html` に配置します。

```bash
cp -R public/* ../public_html/
cp public/.htaccess ../public_html/.htaccess
```

フロントエンドを更新した場合は、ローカルまたはサーバー上で `npm run build` を実行し、生成された `public/build` を `public_html/build` に反映します。

## 画像・storage

口コミ画像や投稿画像を公開するには、Laravelの `storage/app/public` と公開ディレクトリの対応が必要です。

通常は以下を実行します。

```bash
php82cli artisan storage:link
```

XREAでシンボリックリンクが制限される場合は、`public_html/storage` を手動で作成するか、画像保存先の運用を調整します。

## メール運用

公開ポートフォリオでは、実メール送信はデモ対象外にしています。

```env
MAIL_MAILER=log
FEATURE_PASSWORD_RESET=false
```

これにより、誤送信やSMTP設定不備によるデモ停止を避けます。
削除依頼はローカルではMailpit、本番ではログまたは将来SMTP設定に切り替える想定です。

## Google Maps API

Google Maps APIキーがなくても、緯度・経度が入っているデモ店舗では地図表示を確認できます。
住所からの自動補完やGeocodingを本格利用する場合のみ、以下を設定します。

```env
GOOGLE_MAPS_API_KEY=...
```

## 公開前チェック

- `APP_ENV=production`
- `APP_DEBUG=false`
- `APP_URL` が公開URLと一致している
- `.env` がGit管理対象外になっている
- DBパスワードやAPIキーがGitHubに含まれていない
- `php82cli artisan migrate:fresh --seed --force` が通る
- トップ、一覧、詳細、ログイン、マイページ、管理ログインが表示できる
- 画像が表示できる
- 口コミ投稿、店舗投稿、お気に入りが動作する
- 管理画面で非表示・削除が動作する