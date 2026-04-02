/** テーブルの削除 */
DROP TABLE IF EXISTS order_details;
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS customers;
DROP TABLE IF EXISTS items;
DROP TABLE IF EXISTS categories;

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

-- customers：顧客テーブル
CREATE TABLE customers (
	id      INT UNSIGNED NOT NULL AUTO_INCREMENT,
	name    VARCHAR(50) NOT NULL,
	address VARCHAR(255) NOT NULL,
	phone   VARCHAR(14),
	email   VARCHAR(255) NOT NULL,
	PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- orders：注文テーブル
CREATE TABLE orders (
	id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
	customer_id INT UNSIGNED NOT NULL,
	ordered_at  DATE,
	total_price INT UNSIGNED NOT NULL,
	PRIMARY KEY (id),
	FOREIGN KEY (customer_id) REFERENCES customers(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--order_details：注文明細テーブル
CREATE TABLE order_details (
	order_id INT UNSIGNED,
	item_id  INT UNSIGNED,
	quantity INT UNSIGNED NOT NULL,
	FOREIGN KEY (order_id) REFERENCES orders(id),
	FOREIGN KEY (item_id)  REFERENCES items(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
