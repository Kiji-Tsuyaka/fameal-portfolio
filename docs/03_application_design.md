# アプリケーション設計

## 技術構成

| 分類 | 技術 |
| --- | --- |
| バックエンド | PHP 8.1+, Laravel 10 |
| フロントエンド | Blade, Tailwind CSS, React, TypeScript, Vite |
| データベース | MySQL / MariaDB |
| 認証 | Laravelの認証基盤を利用した独自ログイン・独自登録フロー |
| メール | ローカルはMailpit、公開環境はデモ対象外として `MAIL_MAILER=log` |
| 地図 | 緯度・経度ベースの埋め込み地図、Google Maps APIキー設定にも対応 |
| テスト | PHPUnit Feature Test |
| 開発環境 | Docker Compose |

## ディレクトリ構成

```text
fameal/
├── app/
│   ├── Http/Controllers/      画面遷移・レスポンス
│   ├── Http/Requests/         入力検証・認可
│   ├── Models/                Eloquent Model
│   ├── Services/              業務ロジック
│   └── Support/               共通定義
├── database/
│   ├── migrations/            DB定義
│   └── seeders/               マスター・デモデータ
├── resources/
│   ├── views/                 Blade画面
│   └── js/                    React / TypeScript 含むフロント実装
├── routes/web.php             Webルート
└── tests/Feature/             Feature Test
```

## レイヤー方針

```mermaid
flowchart TD
    A[Blade / React UI] --> B[Controller]
    B --> C[FormRequest]
    B --> D[Service]
    D --> E[Eloquent Model]
    E --> F[Database]
    D --> G[Storage]
    D --> H[Mail / Log]
```

Controllerに検索・保存・画像処理を集中させず、入力検証はFormRequest、業務ロジックはServiceに分離しています。

## Controllerの役割

| Controller | 役割 |
| --- | --- |
| `SpotController` | 店舗一覧、検索、詳細、投稿、編集、画像アップロードの入り口 |
| `ReviewController` | 口コミ一覧、口コミ投稿画面、口コミ保存 |
| `FavoriteController` | お気に入りAjax切り替え |
| `ReviewLikeController` | 口コミいいねAjax切り替え |
| `MypageController` | マイページ表示 |
| `DeletionRequestController` | 削除依頼画面、保存、完了画面 |
| `LoginController` | 一般ユーザーログイン |
| `RegisteredUserController` | 独自登録、確認、完了 |
| `AdminAuthController` | 管理者ログイン・ログアウト |
| `AdminDashboardController` | 管理画面、ユーザー・店舗・口コミの管理 |

## Service設計

| Service | 役割 |
| --- | --- |
| `SpotQueryService` | 店舗検索、カテゴリ別一覧、ランキング取得 |
| `SpotRegistrationService` | 店舗登録・更新、タグ・メニュー・画像関連の保存制御 |
| `SpotImageService` | 画像の一時保存、本保存、削除、安全なパス検証 |
| `SpotFormDataService` | 店舗投稿フォームに必要なジャンル・メニュー・タグ情報生成 |
| `ReviewRegistrationService` | 口コミ作成、画像保存、DBトランザクション |
| `DeletionRequestService` | 削除依頼保存、通知メール生成 |
| `SidebarNavigationService` | サイドバーのカテゴリ・地域ナビゲーション生成 |
| `TagCreationService` | カスタムタグ作成ルール、カテゴリ、表示順の一元管理 |
| `TagFormDataService` | タグ入力UI向けのデータ整形 |

## 責務分離で改善した点

### SpotControllerの肥大化防止

検索条件、登録処理、画像保存、フォーム表示用データ生成をServiceへ分離しました。
これによりControllerは、リクエストを受け取り、Serviceへ委譲し、View/Redirectを返す役割に集中します。

### FormRequestによる入力検証

店舗投稿・更新、画像アップロード、口コミ投稿、削除依頼はFormRequestで検証します。
特に画像パスやタグカテゴリは、保存前に形式と許可値を検証し、不正な値がServiceへ渡らないようにしています。

### 画像保存の整合性

店舗画像は確認画面を挟むため、最初に `storage/app/public/tmp` 配下へ一時保存します。
登録確定時に `images/` 配下へ移動し、DB保存に失敗した場合は移動済みファイルを削除します。

口コミ画像はDBトランザクションと保存済みパスの追跡を組み合わせ、途中失敗時に中途半端なデータが残りにくい構成にしています。

### タグ作成ルール

ユーザーが自由にタグを追加できることはサービスの特徴です。
一方で未分類タグが乱立しないよう、カスタムタグはカテゴリ付きの場合のみ新規作成します。
既存タグはそのまま利用でき、表示順は `TagCreationService` で10刻み採番に統一しています。

### 地域・カテゴリ定義の集約

地域定義は `RegionMap`、タグカテゴリは `TagCategory` に集約しています。
サイドバー、検索、バリデーションで同じ定義を参照することで、表示と検索条件のずれを防ぎます。

## 認証・認可

- 一般ユーザーは `auth` middleware で保護します。
- 管理者は `auth:admin` guard で一般ユーザーと分離します。
- 店舗新規投稿・編集はログイン済みであれば可能です。
- 削除依頼はログインユーザー本人の投稿のみ対象にできます。
- 削除済みユーザーはログインできないようにしています。

## フロントエンド設計

- ベースはBladeで構成します。
- トップページなど一部にReact / TypeScriptを導入しています。
- Viteでビルドし、Laravel Bladeと共存します。
- 温かみのある配色を残しつつ、カード、余白、フォーム、管理画面をモダンな見た目に調整しています。

## テスト方針

Feature Testで主要なユーザー操作とサービスの境界を確認します。

- 一般ユーザー認証
- 管理者認証
- 独自登録フロー
- パスワードリセット非表示
- 店舗登録Service
- 口コミ画像投稿
- お気に入り・口コミいいねの重複対策
- 削除依頼
- 関連データ・画像の削除
- サイドバー地域表示

最終確認では `php artisan test` により 41 tests / 144 assertions が通過しています。