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
class ToItemDtoTest extends TestCase {

	/**
	 * testToDto_fromCategroyEntityToItemDTOメソッドのテストケース
	 */
	#[Test]
	#[DataProvider("toToDtoFromItemEntityToItemDTOProvider")]
	function testToDto_fromItemEntityToItemDTO(
		ItemEntity $target,
		ItemDTO $expected
	):void {
		// execute
		$actual = Converter::toDto($target);
		// verify
		$this->assertSame($expected->toCanonicalString(), $actual->toCanonicalString());
	}

	/**
	 * testToDto_fromItemArrayToItemEntityメソッドのテストパラメータを提供する
	 */
	static function toToDtoFromItemEntityToItemDTOProvider():array {
		return [
			"[Entity-DTO変換:1] EntityインスタンスをDTOインスタンスに変換できる"
				=> [
					new ItemEntity(id: 100, categoryCode: 101, name: "Selenium実践入門", price: 2800),
					new ItemDTO(id: 100, categoryCode: 101, name: "Selenium実践入門", price: 2800)
				],
			"[Entity-DTO変換:2] 初期化されたEntityインスタンスからは初期化されたDTOインスタンスに変換される"
				=> [
					new ItemEntity(), 
					new ItemDTO()
				]
		];
	}

}