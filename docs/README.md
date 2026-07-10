# Fameal 設計書

このディレクトリは、Fameal の公開ポートフォリオ用設計書です。
既存の要件資料、画面要件、テーブル定義、ER図、ユースケース図を参考にしつつ、最終的なLaravel実装に合わせてMarkdownで再整理しています。

## 読む順番

1. [`01_requirements.md`](./01_requirements.md): 何を作るサービスか
2. [`02_screen_flow.md`](./02_screen_flow.md): どの画面で何をするか
3. [`03_application_design.md`](./03_application_design.md): どのように実装を分けたか
4. [`04_database_design.md`](./04_database_design.md): どのデータをどう持つか
5. [`05_deployment_and_operations.md`](./05_deployment_and_operations.md): 公開環境でどう動かすか

## ドキュメント方針

- ポートフォリオを見る開発者が、要件・設計・実装のつながりを追えることを優先します。
- 初期検討や題材決定など、実装理解に不要な内容は省略します。
- SQLダンプではなく、migration / seeder で再現できる設計として記載します。
- デモ公開環境で意図的に対象外にした機能は、対象外として明記します。