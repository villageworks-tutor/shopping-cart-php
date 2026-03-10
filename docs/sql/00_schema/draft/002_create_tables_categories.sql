/** テーブルの削除 */
DROP TABLE IF EXISTS categories;

/** テーブルの作成 */

-- categories：商品カテゴリテーブル
CREATE TABLE categories (
	code SMALLINT UNSIGNED NOT NULL AUTO_INCREMENT,
	name VARCHAR(50) NOT NULL,
	PRIMARY KEY (code)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
