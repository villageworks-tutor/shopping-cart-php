<?php
namespace Test\infra\persistence\dao;

use PHPUnit\Framework\TestCase;
use Faker\Factory as FakerFactory;
use \PDO;

use App\application\entity\CategoryEntity;
use App\application\entity\ItemEntity;

class BaseTestCase extends TestCase {
	
	/** フィールド */
	protected PDO $pdo;
	protected \Faker\Generator $faker;
	
	protected function setUp():void {
		parent::setUp();

		// DSNを生成
		$dsn = sprintf(
				'%s:host=%s;port=%s;dbname=%s;charset=utf8mb4',
				$_ENV['DB_CONNECTION'],
				$_ENV['DB_HOST'],
				$_ENV['DB_PORT'],
				$_ENV['DB_DATABASE']
		);
		// DBUnit用PDOのインスタンス化
		$this->pdo = new PDO($dsn, $_ENV["DB_USERNAME"], $_ENV["DB_PASSWORD"], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

		$this->pdo->beginTransaction();
		$this->faker = FakerFactory::create();

	}

	protected function tearDown():void {
		$this->pdo->rollBack();
		parent::tearDown();
	}

	/**
	 * テスト用商品レコードをテーブルに挿入する
	 * @param $categoryCode 商品カテゴリコード
	 * @param $name         商品名
	 * @param $price        価格 
	 */
	protected function insertItem(ItemEntity $item):void {
		$pstmt = $this->pdo->prepare("INSERT INTO items (category_code, name, price) VALUES (:categoryCode, :name, :price)");
		$pstmt->execute([
			":categoryCode" => $item->getCategoryCode(),
			":name"         => $item->getName(),
			":price"        => $item->getPrice()
		]);
	}

	/**
	 * テスト用商品カテゴリレコードをテーブルに挿入する
	 * @param $categoryCode 商品カテゴリコード
	 * @param $name         商品カテゴリ名
	 */
	protected function insertCategory(int $code, string $name):void {
		$pstmt = $this->pdo->prepare("INSERT INTO categories (code, name) VALUES (:code, :name)");
		$pstmt->execute([
			":code" => $code,
			":name" => $name
		]);
	}

	/**
	 * テスト用にテーブルのレコードを全削除する
	 * @param $tableName 対象テーブル名
	 */
	protected function clearTable(string $tableName):void {
		$sql = "DELETE FROM {$tableName}";
		$this->pdo->exec($sql);
	}
	
}