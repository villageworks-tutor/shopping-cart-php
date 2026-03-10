/** テーブルの削除 */
DROP TABLE IF EXISTS categories CASCADE;
DROP TABLE IF EXISTS items      CASCADE;

/** テーブルの作成 */

-- categories：商品カテゴリテーブル
CREATE TABLE categories (
	code SMALLINT UNSIGNED NOT NULL AUTO_INCREMENT,
	name VARCHAR(50) NOT NULL,
	PRIMARY KEY (code)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- items：商品テーブル
CREATE TABLE items (
	id INT UNSIGNED NOT NULL AUTO_INCREMENT,
	category_code SMALLINT UNSIGNED NOT NULL,
	name VARCHAR(50) NOT NULL,
	price INT UNSIGNED,
	PRIMARY KEY (id),
	FOREIGN KEY (category_code) REFERENCES categories(code)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;