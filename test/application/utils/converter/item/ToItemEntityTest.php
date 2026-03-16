<?php
namespace Test\application\utils\converter\item;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\Attributes\DataProvider;

use App\application\utils\Converter;

use App\application\dto\ItemDTO;
use App\application\entity\ItemEntity;

/**
 * Converter::toEntity(mixed):BaseEntityメソッドのテストクラス
 */
class ToItemEntityTest extends TestCase {

	/**
	 * Convertor::toEntity(array):BaseEntityメソッドのテストメソッド
	 * array：結果セットの1行分のレコード
	 */
	#[Test]
	#[DataProvider("toToEntityFromItemArrayToItemEntityProvider")]
	function testToEntity_fromItemArrayToItemEntity(
		array $target,
		ItemEntity $expected
	):void {
		// execute
		$actual = Converter::toEntity($target);
		// verify
		$this->assertSame($expected->toCanonicalString(), $actual->toCanonicalString());
	}

	/**
	 * testToEntity_fromItemArrayToItemEntityメソッドのテストパラメータを提供する
	 */
	static function toToEntityFromItemArrayToItemEntityProvider():array {
		return [
			"[Array-Entity変換:1] 結果セットの形式の連想配列をEntityに変換できる"
				=> [
					["id" => 23, "category_code" => 5, "name" => "ミンティア", "price" => 300],
					new ItemEntity(
						id: 23, 
						categoryCode: 5, 
						name: "ミンティア", 
						price: 300
					)
				],
			"[Array-Entity変換:2] 結果セットの形式の連想配列をEntityに変換できる"
				=> [
					["id" => 3, "category_code" => 1, "name" => "料理BOOK!", "price" => 1200],
					new ItemEntity(
						id: 3, 
						categoryCode: 1, 
						name: "料理BOOK!", 
						price: 1200
					)
				],
			"[Array-Entity変換:3] 結果セットが初期値の配列である場合のインスタンスは初期値のままである"
				=> [
					["id" => 0, "category_code" => 0, "name" => "", "price" => 0],
					new ItemEntity()
				]
		];
	}

	/**
	 * Convertor::toEntity(BaseDTO):BaseEntityメソッドのテストメソッド
	 */
	#[Test]
	#[DataProvider("toToEntityFromItemDtoToItemEntityProvider")]
	function testToEntity_fromItemDtoToItemEntity(
		ItemDTO $target,
		ItemEntity $expected
	):void {
		// execute
		$actual = Converter::toEntity($target);
		// verify
		$this->assertSame($expected->toCanonicalString(), $actual->toCanonicalString());
	}

	/**
	 * testToEntity_fromItemAEntityToItemEntityメソッドのテストパラメータを提供する
	 */
	static function toToEntityFromItemDtoToItemEntityProvider():array {
		$class = "item";
		return [
			"[DTO-Entity変換:1] すべてのフィールドが設定されているDTOからEntityインスタンスに変換できる"
				=> [
					new ItemDTO(id: 11, categoryCode: 101, name: "Perlベストプラクティス", price: "3000"),
					new ItemEntity(id: 11, categoryCode: 101, name: "Perlベストプラクティス", price: 3000)
				],
			"[DTO-Entity変換:2] idが設定されていないDTOからEntityインスタンスに変換できる"
				=> [
					new ItemDTO(categoryCode: 101, name: "Perlベストプラクティス", price: "3000"),
					new ItemEntity(id: 0, categoryCode: 101, name: "Perlベストプラクティス", price: 3000)
				],
			"[DTO-Entity変換:3] 初期化されたDTOからは初期化されたEntityインスタンスに変換される"
				=> [
					new ItemDTO(),
					new ItemEntity()
				]
		];
	}

}
