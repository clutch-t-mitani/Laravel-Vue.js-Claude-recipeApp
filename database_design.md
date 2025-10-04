# レシピアプリ データベース設計書

## 概要
レシピアプリのデータベース設計書です。ユーザー、レシピ、材料、工程、タグ、お気に入り、コメント機能を提供します。

## テーブル一覧

| テーブル名 | 説明 | 論理削除 |
|------------|------|----------|
| users | ユーザー情報 | ✓ |
| recipes | レシピ情報 | ✓ |
| ingredients | レシピの材料 | ✓ |
| steps | レシピの工程 | ✓ |
| tags | タグマスタ | - |
| recipe_tag | レシピとタグの中間テーブル | - |
| favorites | お気に入り | - |
| comments | コメント | ✓ |

---

## 1. users（ユーザー）

| カラム名 | データ型 | NULL | デフォルト | 説明 |
|----------|----------|------|------------|------|
| id | BIGINT UNSIGNED | NOT NULL | AUTO_INCREMENT | ユーザーID（主キー） |
| name | VARCHAR(255) | NOT NULL | - | ユーザー名 |
| email | VARCHAR(255) | NOT NULL | - | メールアドレス |
| email_verified_at | TIMESTAMP | NULL | - | メール認証日時 |
| password | VARCHAR(255) | NOT NULL | - | パスワード（ハッシュ化） |
| role | TINYINT | NOT NULL | - | ユーザーロール（1: viewer, 2: contributor, 99: admin） |
| profile_image | VARCHAR(255) | NULL | - | プロフィール画像パス |
| remember_token | VARCHAR(100) | NULL | - | ログイン保持トークン |
| created_at | TIMESTAMP | NULL | - | 作成日時 |
| updated_at | TIMESTAMP | NULL | - | 更新日時 |
| deleted_at | TIMESTAMP | NULL | - | 論理削除フラグ |

### インデックス
- PRIMARY KEY: id
- UNIQUE: email

---

## 2. recipes（レシピ）

| カラム名 | データ型 | NULL | デフォルト | 説明 |
|----------|----------|------|------------|------|
| id | BIGINT UNSIGNED | NOT NULL | AUTO_INCREMENT | レシピID（主キー） |
| user_id | BIGINT UNSIGNED | NOT NULL | - | レシピ作成者ID |
| title | VARCHAR(255) | NOT NULL | - | レシピタイトル |
| description | TEXT | NOT NULL | - | レシピの説明 |
| cooking_time | INT | NOT NULL | - | 調理時間（分） |
| difficulty | TINYINT | NOT NULL | - | 難易度 |
| image | VARCHAR(255) | NULL | - | レシピ画像パス |
| created_at | TIMESTAMP | NULL | - | 作成日時 |
| updated_at | TIMESTAMP | NULL | - | 更新日時 |
| deleted_at | TIMESTAMP | NULL | - | 論理削除フラグ |

### インデックス
- PRIMARY KEY: id
- FOREIGN KEY: user_id → users(id)

---

## 3. ingredients（材料）

| カラム名 | データ型 | NULL | デフォルト | 説明 |
|----------|----------|------|------------|------|
| id | BIGINT UNSIGNED | NOT NULL | AUTO_INCREMENT | 材料ID（主キー） |
| recipe_id | BIGINT UNSIGNED | NOT NULL | - | レシピID |
| name | VARCHAR(255) | NOT NULL | - | 材料名 |
| quantity | VARCHAR(255) | NOT NULL | - | 分量（例：100g、大さじ1等） |
| created_at | TIMESTAMP | NULL | - | 作成日時 |
| updated_at | TIMESTAMP | NULL | - | 更新日時 |
| deleted_at | TIMESTAMP | NULL | - | 論理削除フラグ |

### インデックス
- PRIMARY KEY: id
- FOREIGN KEY: recipe_id → recipes(id) ON DELETE CASCADE

---

## 4. steps（工程）

| カラム名 | データ型 | NULL | デフォルト | 説明 |
|----------|----------|------|------------|------|
| id | BIGINT UNSIGNED | NOT NULL | AUTO_INCREMENT | 工程ID（主キー） |
| recipe_id | BIGINT UNSIGNED | NOT NULL | - | レシピID |
| step_no | INT | NOT NULL | - | 工程番号（1から順番） |
| description | TEXT | NOT NULL | - | 工程の説明 |
| image | VARCHAR(255) | NULL | - | 工程画像パス |
| created_at | TIMESTAMP | NULL | - | 作成日時 |
| updated_at | TIMESTAMP | NULL | - | 更新日時 |
| deleted_at | TIMESTAMP | NULL | - | 論理削除フラグ |

### インデックス
- PRIMARY KEY: id
- FOREIGN KEY: recipe_id → recipes(id) ON DELETE CASCADE
- UNIQUE: (recipe_id, step_no)

---

## 5. tags（タグ）

| カラム名 | データ型 | NULL | デフォルト | 説明 |
|----------|----------|------|------------|------|
| id | BIGINT UNSIGNED | NOT NULL | AUTO_INCREMENT | タグID（主キー） |
| name | VARCHAR(255) | NOT NULL | - | タグ名（例：和食、デザート、簡単等） |
| created_at | TIMESTAMP | NULL | - | 作成日時 |
| updated_at | TIMESTAMP | NULL | - | 更新日時 |

### インデックス
- PRIMARY KEY: id
- UNIQUE: name

---

## 6. recipe_tag（レシピタグ中間テーブル）

| カラム名 | データ型 | NULL | デフォルト | 説明 |
|----------|----------|------|------------|------|
| id | BIGINT UNSIGNED | NOT NULL | AUTO_INCREMENT | ID（主キー） |
| recipe_id | BIGINT UNSIGNED | NOT NULL | - | レシピID |
| tag_id | BIGINT UNSIGNED | NOT NULL | - | タグID |
| created_at | TIMESTAMP | NULL | - | 作成日時 |
| updated_at | TIMESTAMP | NULL | - | 更新日時 |

### インデックス
- PRIMARY KEY: id
- FOREIGN KEY: recipe_id → recipes(id) ON DELETE CASCADE
- FOREIGN KEY: tag_id → tags(id) ON DELETE CASCADE
- UNIQUE: (recipe_id, tag_id)

---

## 7. favorites（お気に入り）

| カラム名 | データ型 | NULL | デフォルト | 説明 |
|----------|----------|------|------------|------|
| id | BIGINT UNSIGNED | NOT NULL | AUTO_INCREMENT | お気に入りID（主キー） |
| user_id | BIGINT UNSIGNED | NOT NULL | - | ユーザーID |
| recipe_id | BIGINT UNSIGNED | NOT NULL | - | レシピID |
| created_at | TIMESTAMP | NULL | - | 作成日時 |
| updated_at | TIMESTAMP | NULL | - | 更新日時 |

### インデックス
- PRIMARY KEY: id
- FOREIGN KEY: user_id → users(id) ON DELETE CASCADE
- FOREIGN KEY: recipe_id → recipes(id) ON DELETE CASCADE
- UNIQUE: (user_id, recipe_id)

---

## 8. comments（コメント）

| カラム名 | データ型 | NULL | デフォルト | 説明 |
|----------|----------|------|------------|------|
| id | BIGINT UNSIGNED | NOT NULL | AUTO_INCREMENT | コメントID（主キー） |
| user_id | BIGINT UNSIGNED | NOT NULL | - | コメント投稿者ID |
| recipe_id | BIGINT UNSIGNED | NOT NULL | - | レシピID |
| comment | TEXT | NOT NULL | - | コメント内容 |
| created_at | TIMESTAMP | NULL | - | 作成日時 |
| updated_at | TIMESTAMP | NULL | - | 更新日時 |
| deleted_at | TIMESTAMP | NULL | - | 論理削除フラグ |

### インデックス
- PRIMARY KEY: id
- FOREIGN KEY: user_id → users(id) ON DELETE CASCADE
- FOREIGN KEY: recipe_id → recipes(id) ON DELETE CASCADE

---

## ER図（テキスト表現）

```
users ||--o{ recipes : "1対多"
users ||--o{ favorites : "1対多"
users ||--o{ comments : "1対多"

recipes ||--o{ ingredients : "1対多"
recipes ||--o{ steps : "1対多"
recipes ||--o{ recipe_tag : "1対多"
recipes ||--o{ favorites : "1対多"
recipes ||--o{ comments : "1対多"

tags ||--o{ recipe_tag : "1対多"
```

## 注意事項

1. **論理削除**: users, recipes, ingredients, steps, comments テーブルでは `deleted_at` カラムによる論理削除を実装
2. **外部キー制約**: 関連データの整合性を保つため、適切な外部キー制約を設定
3. **ユニーク制約**: 重複を防ぐため、必要な箇所にユニーク制約を設定
4. **インデックス**: パフォーマンス向上のため、検索に使用される可能性の高いカラムにインデックスを設定

## Laravelモデル関係

- User ←→ Recipe（1対多）
- User ←→ Favorite（1対多）
- User ←→ Comment（1対多）
- Recipe ←→ Ingredient（1対多）
- Recipe ←→ Step（1対多）
- Recipe ←→ Tag（多対多、中間テーブル：recipe_tag）
- Recipe ←→ Favorite（1対多）
- Recipe ←→ Comment（1対多）