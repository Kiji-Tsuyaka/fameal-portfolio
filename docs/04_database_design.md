# データベース設計

## 方針

Famealでは、DB構造をmigrationで管理し、マスターデータとデモデータをseederで再現します。
公開リポジトリにはSQLダンプやDB実体ファイルを含めません。

初回デプロイ時は以下で再現します。

```bash
php82cli artisan migrate:fresh --seed --force
```

## ER図

```mermaid
erDiagram
    users ||--o{ spots : posts
    users ||--o{ reviews : writes
    users ||--o{ favorites : has
    users ||--o{ deletion_requests : sends

    genres ||--o{ spots : categorizes
    genres ||--o{ menu_items : has

    spots ||--o{ spot_images : has
    spots ||--o{ spot_menu_items : has
    spots ||--o{ reviews : receives
    spots ||--o{ favorites : receives
    spots ||--o{ deletion_requests : target
    spots }o--o{ tags : has

    reviews ||--o{ review_images : has
    reviews ||--o{ deletion_requests : target
    reviews }o--o{ users : liked_by
```

## テーブル一覧

| テーブル | 目的 |
| --- | --- |
| `users` | 一般ユーザー・管理者 |
| `genres` | 店舗ジャンルのマスター |
| `menu_items` | ジャンルごとのメニューマスター |
| `spots` | 店舗情報 |
| `spot_images` | 店舗のカテゴリ別画像 |
| `spot_menu_items` | 店舗に紐づくメニュー名 |
| `tags` | 設備、席タイプ、対象年齢、利用シーンなどのタグ |
| `spot_tag` | 店舗とタグの中間テーブル |
| `reviews` | 店舗口コミ |
| `review_images` | 口コミ画像 |
| `favorites` | ユーザーのお気に入り |
| `review_likes` | 口コミいいね |
| `deletion_requests` | 投稿店舗・口コミの削除依頼 |
| `password_reset_tokens` | パスワードリセット用トークン。公開デモでは非表示 |
| `failed_jobs` | Laravel標準の失敗ジョブ |
| `personal_access_tokens` | Laravel Sanctum用 |

## 主要テーブル定義

### users

| カラム | 型 | 補足 |
| --- | --- | --- |
| `id` | bigint | PK |
| `name` | string(50) | 名前 |
| `kana` | string(50), nullable | フリガナ |
| `email` | string(150) | unique |
| `password` | string | hashed cast |
| `tel` | string(15), nullable | 電話番号 |
| `zip` | string(10), nullable | 郵便番号 |
| `address` | string(255), nullable | 住所 |
| `user_type` | enum | `general` / `admin` |
| `is_deleted` | boolean | 論理削除・ログイン制御用 |
| `remember_token` | string, nullable | Laravel標準 |
| `created_at`, `updated_at` | timestamp | Laravel標準 |

### spots

| カラム | 型 | 補足 |
| --- | --- | --- |
| `id` | bigint | PK |
| `user_id` | foreignId | 投稿者。users削除時cascade |
| `name` | string(100) | 店舗名 |
| `description` | text, nullable | 説明文 |
| `address` | string(255), nullable | 住所 |
| `city` | string, nullable | 市区町村検索用 |
| `latitude` | decimal(10,7), nullable | 地図表示用 |
| `longitude` | decimal(10,7), nullable | 地図表示用 |
| `tel` | string(20), nullable | 電話番号 |
| `access` | string(255), nullable | アクセス |
| `parking` | string(100), nullable | 駐車場 |
| `website` | string(255), nullable | 公式サイト |
| `instagram` | string(255), nullable | Instagram |
| `open_hours` | string(100), nullable | 営業時間 |
| `holidays` | string(100), nullable | 定休日 |
| `facilities` | json, nullable | 旧設備情報互換 |
| `available_times` | json, nullable | モーニング、ランチ、ディナー |
| `payment_methods` | json, nullable | 支払い方法 |
| `menu_items` | json, nullable | 表示用メニュー |
| `main_image_path` | string, nullable | メイン画像 |
| `genre_id` | foreignId | ジャンル。削除制限 |
| `is_deleted` | boolean | 非表示制御 |
| `created_at`, `updated_at` | timestamp | Laravel標準 |

### tags

| カラム | 型 | 補足 |
| --- | --- | --- |
| `id` | bigint | PK |
| `name` | string(50) | unique |
| `slug` | string(120), nullable | unique |
| `category` | string(50) | 設備、席タイプ、子ども向け備品、対象年齢、利用シーン |
| `sort_order` | unsigned integer | 表示順 |
| `created_at`, `updated_at` | timestamp | Laravel標準 |

### reviews

| カラム | 型 | 補足 |
| --- | --- | --- |
| `id` | bigint | PK |
| `user_id` | foreignId | 投稿者 |
| `spot_id` | foreignId | 対象店舗 |
| `rating` | tinyInteger | 1〜5 |
| `comment` | text, nullable | 口コミ本文 |
| `is_deleted` | boolean | 非表示制御 |
| `created_at`, `updated_at` | timestamp | Laravel標準 |

### images

`spot_images` は店舗の外観・内観・料理などのカテゴリ別画像を保持します。
`review_images` は口コミに紐づく画像を保持します。

画像ファイル自体はDBに保存せず、Storage上のパスだけをDBに持ちます。

### favorites / review_likes

| テーブル | unique制約 | 目的 |
| --- | --- | --- |
| `favorites` | `user_id`, `spot_id` | 同じ店舗のお気に入り重複を防ぐ |
| `review_likes` | `user_id`, `review_id` | 同じ口コミへのいいね重複を防ぐ |

## Seeder設計

### MasterDataSeeder

以下のマスターデータを投入します。

- ジャンル
  - カフェ
  - 和食
  - イタリアン
  - 洋食
  - フードコート
- ジャンル別メニュー
- タグ
  - 設備
  - 席タイプ
  - 子ども向け備品
  - 対象年齢
  - 利用シーン

### DemoDataSeeder

公開デモ用に以下を作成します。

- 一般ユーザー
- 口コミユーザー
- 管理者ユーザー
- 実在住所を使ったサンプル店舗
- 店舗画像、カテゴリ別画像
- 2025年6月日時の口コミ
- 口コミ画像
- お気に入り
- 口コミいいね

## 削除・非表示方針

- 通常表示では `is_deleted = false` のデータのみ表示します。
- 管理画面では非表示・削除操作を提供します。
- 物理削除時は関連画像、口コミ、いいね、削除依頼も片付けます。
- 画像削除は `images/` 配下に限定し、任意パス削除を防ぎます。