# Fameal

子連れで外食しやすい飲食店を探せる、ファミリー向け口コミサイトです。

ベビーカー入店、キッズメニュー、おむつ替えスペース、年齢目安、時間帯、エリアなど、子育て世帯が外食前に知りたい情報を口コミと一緒に確認できます。

## 公開情報

- 公開URL: http://fameal.s325.xrea.com/
- GitHub: このリポジトリ
- 管理者ログインURL: `/admin/login`

### デモアカウント

| 種別 | メールアドレス | パスワード |
| --- | --- | --- |
| 一般ユーザー | `demo@example.com` | `password` |
| 口コミユーザー | `reviewer@example.com` | `password` |
| 管理者 | `admin@example.com` | `password` |

## 設計書

| ドキュメント | 内容 |
| --- | --- |
| [要件定義](./docs/01_requirements.md) | 目的、対象ユーザー、機能要件、非機能要件 |
| [画面設計・画面遷移](./docs/02_screen_flow.md) | 画面一覧、ユーザー導線、管理者導線 |
| [アプリケーション設計](./docs/03_application_design.md) | Laravel構成、責務分離、主要サービス設計 |
| [データベース設計](./docs/04_database_design.md) | テーブル定義、ER図、データ方針 |
| [デプロイ・運用設計](./docs/05_deployment_and_operations.md) | XREA公開手順、環境変数、運用メモ |

## 制作背景

小さな子どもとの外食では、料理の内容だけでなく、ベビーカーで入りやすいか、子ども用メニューがあるか、店内で過ごしやすいかといった情報が重要になります。

Fameal は、子育て世帯が安心して飲食店を選べるように、店舗情報・口コミ・写真・設備タグをまとめて確認できるサービスとして制作しました。

## 主な機能

### ユーザー向け

- 店舗一覧、店舗詳細表示
- 複数キーワード対応の検索
- エリア、都道府県、市区町村、ジャンル、メニュー、年齢目安、設備タグでの絞り込み
- 店舗投稿、確認画面、編集
- メイン画像、カテゴリ別画像のアップロード
- 口コミ投稿、星評価、口コミ画像投稿
- お気に入り登録、人気ランキング
- マイページで自分の投稿店舗・口コミ・お気に入り・削除依頼を確認
- 削除依頼フォーム

### 管理者向け

- 管理者ログイン
- ユーザー管理
- 店舗管理
- 口コミ管理
- 不適切なデータの非表示・削除

## デモ対象外の機能

ポートフォリオ公開環境では、実在メールアドレスへの誤送信やSMTP設定の依存を避けるため、以下はデモ対象外またはローカル確認用にしています。

- パスワードリセット: `FEATURE_PASSWORD_RESET=false` で非表示
- メール送信: ローカルでは Mailpit、公開環境で利用する場合はSMTP設定が必要
- Google Maps API: APIキー未設定でも基本機能は確認可能。住所からの地図プレビューやGeocodingを使う場合は `GOOGLE_MAPS_API_KEY` を設定

## 使用技術

| 分類 | 技術 |
| --- | --- |
| バックエンド | PHP 8.1+, Laravel 10 |
| フロントエンド | Blade, Tailwind CSS, React, TypeScript, Vite |
| データベース | MySQL 8 |
| 認証 | Laravel標準機能をベースにした独自ログイン・登録フロー |
| メール確認 | Mailpit / SMTP |
| 地図 | Google Maps JavaScript API |
| テスト | PHPUnit, Feature Test |
| 開発・公開環境 | Local PHP, XREA, Docker Compose（開発時） |

## 設計・実装で意識した点

### 責務分離

もともと `SpotController` に集中していた検索、投稿、画像保存、フォーム表示用データ生成をService/FormRequestへ分離しました。

主な分離先:

- `SpotQueryService`: 店舗検索・一覧取得
- `SpotRegistrationService`: 店舗登録・更新
- `SpotImageService`: 店舗画像の保存・削除
- `SpotFormDataService`: 投稿フォーム表示用データ
- `ReviewRegistrationService`: 口コミ作成・画像保存
- `DeletionRequestService`: 削除依頼の保存・通知
- `SidebarNavigationService`: サイドバーのカテゴリ生成
- `TagCreationService`: ユーザー追加タグの作成ルール統一

### 入力検証

店舗投稿、店舗更新、画像アップロード、口コミ投稿、削除依頼はFormRequestへ分離し、Controllerが画面遷移とレスポンスに集中できるようにしました。

### データ整合性

画像保存を伴う登録処理では、DB保存とファイル保存の途中失敗を考慮し、保存済みファイルのクリーンアップを行う構成にしています。

また、お気に入り・口コミいいねは連打や重複登録で壊れにくいように、重複時の挙動を考慮しています。

### 公開用データ整備

`migrate:fresh --seed` で、マスターデータ・デモユーザー・サンプル店舗・口コミ・画像を再現できるようにしました。

公開リポジトリに含めるべきでないSQLダンプ、APIキー、実データは除外する方針です。

### UI改善

古めのBlade中心の画面から、温かみを残しつつモダンな見た目に調整しました。トップページには React / TypeScript を導入し、既存のLaravel Blade構成と共存させています。

## ローカルで確認する場合

事前にMySQLでデータベースを作成し、`.env` のDB接続情報を環境に合わせて変更してください。

```bash
cp .env.example .env
composer install
npm install
php artisan key:generate
php artisan migrate:fresh --seed
php artisan storage:link
npm run build
php artisan serve
```

フロントエンドを開発しながら確認する場合のみ、別ターミナルで以下を実行します。

```bash
npm run dev
```

## 環境変数

最低限、以下を環境に合わせて設定します。

```env
APP_NAME=Fameal
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=fameal
DB_USERNAME=root
DB_PASSWORD=root

MAIL_MAILER=smtp
MAIL_HOST=mailpit
MAIL_PORT=1025
DELETION_REQUEST_NOTIFY_EMAIL=admin-demo@example.com

GOOGLE_MAPS_API_KEY=
FEATURE_PASSWORD_RESET=false
```

公開環境では `APP_DEBUG=false` にしてください。

## 動作確認

```bash
php artisan migrate:fresh --seed
php artisan test
npm run build
```

確認したい主な画面:

- `/` トップページ
- `/spots` 店舗一覧
- `/spots/{id}` 店舗詳細
- `/login` ログイン
- `/mypage` マイページ
- `/admin/login` 管理者ログイン

## テストで確認している内容

- 一般ユーザー認証
- 管理者認証
- ユーザー登録
- パスワード更新
- 店舗登録Service
- 口コミ投稿
- 口コミ画像投稿
- お気に入り・口コミいいねの重複対策
- 削除依頼
- 削除時の関連画像・関連データのクリーンアップ
- サイドバーのカテゴリ生成

## ディレクトリの見どころ

```text
app/Http/Controllers/
  画面遷移とレスポンスを担当

app/Http/Requests/
  入力検証を担当

app/Services/
  検索、登録、画像保存、削除依頼、タグ生成などの業務ロジックを担当

app/Support/
  地域定義、タグカテゴリ定義など、複数箇所で使う定義を集約

database/seeders/
  公開デモ用のマスター・サンプルデータを作成

resources/views/
  Bladeテンプレート

resources/js/
  React / TypeScript を含むフロントエンド実装

tests/Feature/
  主要機能のFeature Test
```

## 今後の改善予定

- URL設計の `/spot` と `/spots` の統一
- 画像アップロードUIのさらなる改善
- 検索対象データが増えた場合の全文検索導入
- 本番メール送信用SMTPの設定
- Google Maps APIを使う場合のAPIキー制限設定
- 管理画面の操作ログ追加

## 注意事項

- `.env`、APIキー、SQLダンプ、実データはコミットしない方針です。
- 公開環境では `APP_DEBUG=false`、適切な `APP_KEY`、本番DB接続情報を設定してください。
- `storage/app/public` の画像公開には `php artisan storage:link` が必要です。
- DockerでLaravelコマンドをroot実行した場合、`storage` 配下の権限が変わることがあります。その場合は `storage` と `bootstrap/cache` をWeb実行ユーザーが書き込める状態に戻してください。
