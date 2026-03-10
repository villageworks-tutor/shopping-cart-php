/** テーブルのクリア */
DELETE FROM customers;
DELETE FROM items;
-- DELETE FROM categories;

-- categoriesテーブルのサンプルレコード追加
-- INSERT INTO categories (name) VALUES ('本');
-- INSERT INTO categories (name) VALUES ('DVD');
-- INSERT INTO categories (name) VALUES ('ゲーム');

-- itemsテーブルのサンプルレコード追加
INSERT INTO items (category_code, name, price) VALUES (1, 'Javaの基本', 2500);
INSERT INTO items (category_code, name, price) VALUES (1, 'MLB Fun', 980);
INSERT INTO items (category_code, name, price) VALUES (1, '料理BOOK!', 1200);
INSERT INTO items (category_code, name, price) VALUES (2, 'なつかしのアニメシリーズ', 2000);
INSERT INTO items (category_code, name, price) VALUES (2, 'The Racer', 1000);
INSERT INTO items (category_code, name, price) VALUES (2, 'Space Wars 3', 1800);
INSERT INTO items (category_code, name, price) VALUES (3, 'パズルゲーム', 780);
INSERT INTO items (category_code, name, price) VALUES (3, 'Invadoer Fighter', 3400);
INSERT INTO items (category_code, name, price) VALUES (3, 'Play the BasketBall', 2200);

-- customersテーブルのサンプルレコード追加
INSERT INTO customers (name, address, phone, email) VALUES ('箱崎万蔵', '栃木県大田原市北大和久2-17-4', '080-9159-6967', 'hakozakimanzou52@mailbox.jp');
INSERT INTO customers (name, address, phone, email) VALUES ('小国利喜夫', '岐阜県大垣市高砂町2-14-0', '090-4351-7705', 'ogunirikio53@mailbox.jp');
INSERT INTO customers (name, address, phone, email) VALUES ('進金久', '滋賀県近江八幡市安土町上豊浦2-10-13', '050-7461-4676', 'shinkanehisa90@example.jp');
INSERT INTO customers (name, address, phone, email) VALUES ('倉田百合世', '大阪府豊中市桜の町4-1-4', '080-1856-1505', 'kuratayuriyo44@mailbox.jp');
INSERT INTO customers (name, address, phone, email) VALUES ('小瀬貴滋', '北海道根室市落石西4-2-9', '080-3360-7311', 'kosetakashige71@sample.co.jp');
INSERT INTO customers (name, address, phone, email) VALUES ('日野原宏太', '愛媛県八幡浜市旧役場前通2-18-19', '080-8359-2678', 'hinoharahirota55@sample.co.jp');
INSERT INTO customers (name, address, phone, email) VALUES ('藤内啓八', '秋田県鹿角市八幡平1-7-19', '050-0686-0414', 'tounaikeihachi28@sandbox.ne.jp');
INSERT INTO customers (name, address, phone, email) VALUES ('鯉江王佐夢', '京都府京都市右京区花園寺ノ前町4-6-17', '070-3563-3062', 'koieosamu53@sandbox.ne.jp');
INSERT INTO customers (name, address, phone, email) VALUES ('大貫彩世', '新潟県長岡市坂之上町2-12-18', '050-1023-8681', 'oonukitamiyo77@example.jp');
INSERT INTO customers (name, address, phone, email) VALUES ('堀米真衣香', '福岡県飯塚市片島1-19-3', '090-4390-7465', 'horigomemaika35@sandbox.ne.jp');
