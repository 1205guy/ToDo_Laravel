# ToDo API (Laravel 11 & Sanctum)

Laravel 11 と Sanctum を使用した、シンプルで堅牢なTODO管理用APIです。
ユーザー認証、タスクのCRUD操作、およびPolicyによる認可機能を実装しています。

## 🚀 主な機能

- **ユーザー認証**: Laravel Sanctum を利用したトークンベースの認証（Register / Login）
- **タスクCRUD**: ログインユーザーに紐付いたタスクの作成・取得・更新・削除
- **認可 (Authorization)**: 他人のタスクを操作できないよう、TaskPolicy を実装
- **ページネーション**: 一覧取得（index）は10件ずつのページネーションに対応
- **自動テスト**: PHPUnit を用いた Feature テスト（機能テスト）を完備

## 🛠️ 技術スタック

- **Backend**: Laravel 11.x
- **Authentication**: Laravel Sanctum
- **Database**: SQLite / MySQL
- **Testing**: PHPUnit (Feature Tests)

## 📡 API エンドポイント

### 認証 (Public)
| Method | Endpoint | Description |
| :--- | :--- | :--- |
| POST | `/api/register` | 新規ユーザー登録 |
| POST | `/api/login` | ログイン（トークン発行） |

### タスク操作 (Protected: 要Bearerトークン)
| Method | Endpoint | Description |
| :--- | :--- | :--- |
| GET | `/api/task` | タスク一覧取得（10件/ページ） |
| POST | `/api/task` | 新規タスク作成 |
| GET | `/api/task/{id}` | タスクの詳細取得 |
| PUT | `/api/task/{id}` | タスクの更新 |
| DELETE | `/api/task/{id}` | タスクの削除 |