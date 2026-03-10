<?php
namespace Test\infra\persistence\dao\ItemDao;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

use App\application\entity\ItemEntity;

/**
 * ItemDAOのprotectedスコープのメソッドのテストクラス
 */
class ExItemDaoTest extends TestCase {

	/** テスト対象クラス：system under test */
	private ExItemDAO $sut;

	protected function setUp():void {
		$this->sut = new  ExItemDAO();
	}

	/**
	 * ItemDAO::convertToEntityList(array)メソッドのテストケース
	 */
	#[Test]
	#[DataProvider("convertToEntityListProvider")]
	function testConvertToEntityList(
		array $target,
		array $expected
	):void {
		// execute
		$actual = $this->sut->convertToEntityList($target);
		// verify
		$this->assertEquals($expected, $actual); // 順序も保証される
	}

	static function convertToEntityListProvider():array {
		return [
			"２つのレコードを含んだ結果セットを変換することができる"
				=> [
					[
						["id" => 23, "category_code" => 5, "name" => "ミンティア", "price" => 300],
						["id" => 3, "category_code" => 1, "name" => "料理BOOK!", "price" => 1200]
					],
					[
						new ItemEntity(
							id: 23, 
							categoryCode: 5, 
							name: "ミンティア", 
							price: 300
						),
						new ItemEntity(
							id: 3, 
							categoryCode: 1, 
							name: "料理BOOK!", 
							price: 1200
						)
					]
				],
			"結果リストが空リストの場合は空リストに変換される"
				=> [[], []],
			"結果リストに１件のレコードが含まれる場合は１件の要素のリストに変換される"
				=> [
						[["id" => 3, "category_code" => 1, "name" => "料理BOOK!", "price" => 1200]],
						[
							new ItemEntity(
								id: 3, 
								categoryCode: 1, 
								name: "料理BOOK!", 
								price: 1200
							)
						]
				]
		];
	}

	/**
	 * ItemDAO::convertToEntity(array)メソッドのテストケース
	 */
	#[Test]
	#[DataProvider("convertToEntityProvider")]
	function testConvertToEntity(
		array $target, 
		ItemEntity $expected
	):void {
		// execute
		$actual = $this->sut->convertToEntity($target);
		// verify
		$this->assertSame($expected->toCanonicalString(), $actual->toCanonicalString());
	}

	static function convertToEntityProvider():array {
		return [
			"結果セットの形式の連想配列を変換できる（測量１）"
				=> [
					["id" => 23, "category_code" => 5, "name" => "ミンティア", "price" => 300],
					new ItemEntity(
						id: 23, 
						categoryCode: 5, 
						name: "ミンティア", 
						price: 300
					)
				],
			"結果セットの形式の連想配列を変換できる（測量２）"
				=> [
					["id" => 3, "category_code" => 1, "name" => "料理BOOK!", "price" => 1200],
					new ItemEntity(
						id: 3, 
						categoryCode: 1, 
						name: "料理BOOK!", 
						price: 1200
					)
				],
			"結果セットが初期値の配列である場合のインスタンスは初期値のままである（測量３）"
				=> [
					["id" => 0, "category_code" => 0, "name" => "", "price" => 0],
					new ItemEntity()
				]
		];
	}
}