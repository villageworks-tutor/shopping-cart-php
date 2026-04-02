<?php
namespace Test\infra\persistence\dao\item\find;

use PHPUnit\Framework\Attributes\DataProvider;

use App\application\entity\ItemEntity;
use App\infra\persistence\dao\ItemDAO;

use Test\infra\persistence\dao\BaseTestCase;
use Test\infra\persistence\dao\AssertionHelper;

/**
 * 商品全件検索のテストクラス
 */
class AllTest extends BaseTestCase {

	/** テスト対象クラス：system under test */
	private ItemDAO $sut;

	protected function setUp():void {
		parent::setUp();
		$this->sut = new ItemDAO($this->pdo);

		// テストレコード投入用に関連テーブルをクリア
		parent::clearTable("items");
		parent::clearTable("categories");

	}

	protected function tearDown():void {
		parent::tearDown();
	}

	#[Test]
	#[DataProvider("allProvider")]
	function testAll(
		array $target
	):void {
		// setup
		// 外部キー参照先テーブル用テストレコードの投入
		parent::insertCategory(101, "本");
		parent::insertCategory(102, "DVD");
		parent::insertCategory(103, "ゲーム");
		// テーブルにテストレコードを挿入
		foreach ($target as $entity) {
			parent::insertItem($entity);
		}
		// 期待値の準備
		$expected = $target;

		// execute
		$actual = $this->sut->findAll();

		// verify
		// 件数保証
		$this->assertCount(count($expected), $actual, "［件数不一致］期待値：".count($expected)." 実行値：".count($actual));
		// 順序保証：期待値・実行値を同じルールで並べ替え
		usort($expected, fn($a,$b) => $a->getCategoryCode() <=> $b->getCategoryCode() ?: strcmp($a->getName(), $b->getName()));
		usort($actual,   fn($a,$b) => $a->getCategoryCode() <=> $b->getCategoryCode() ?: strcmp($a->getName(), $b->getName()));
		foreach ($expected as $i => $expectedEntity) {
			$actualEntity = $actual[$i];
			AssertionHelper::assertItemEqualsIgnoringId($expectedEntity, $actualEntity);
		}

	}

	/**
	 * testAllのテストパラメータを提供する
	 */
	static function allProvider():array {
		return [
			"レコードが未登録の状態で取得するリストは空リストである"
				=> [
					[]
				],
			"レコードが１件登録されている状態で取得するリストは１件の要素を含む"
				=> [
					[
						new ItemEntity(categoryCode: 103, name: "Packman", price: 3400)
					]
				],
			"複数件レコードが格納されたされたテーブルの全レコードを取得できる"
				=> [
					[
						new ItemEntity(categoryCode: 101, name: "Javaの基本", price: 2500),
						new ItemEntity(categoryCode: 101, name: "MLB Fun", price: 980),
						new ItemEntity(categoryCode: 101, name: "料理BOOK!", price: 1200),
						new ItemEntity(categoryCode: 102, name: "なつかしのアニメシリーズ", price: 2000),
						new ItemEntity(categoryCode: 102, name: "The Racer", price: 1000),
						new ItemEntity(categoryCode: 102, name: "Space Wars 3", price: 1800),
						new ItemEntity(categoryCode: 103, name: "パズルゲーム", price: 780),
						new ItemEntity(categoryCode: 103, name: "Invadoer Fighter", price: 3400),
						new ItemEntity(categoryCode: 103, name: "Play the BasketBall", price: 2200)
					]
				]
		];
	}

}