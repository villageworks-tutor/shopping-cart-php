<?php
namespace Test\application\utils\converter\category;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\Attributes\DataProvider;

use App\application\utils\Converter;

use App\application\dto\CategoryDTO;
use App\application\entity\CategoryEntity;


/**
 * Converter::toEntity(mixed):BaseEntityメソッドのテストクラス
 */
class ToCategoryDtoTest extends TestCase {

	#[Test]
	#[DataProvider("toToDtoFromCategoryEntityToCategoryDTOProvider")]
	function testToDto_fromCategoryEntityToCategoryDTO(
		CategoryEntity $target,
		CategoryDTO $expected
	):void {
		// execute
		$actual = Converter::toDto($target);
		// verify
		$this->assertEquals($expected->toCanonicalString(), $actual->toCanonicalString());
	}

	/**
	 * testToDto_fromCategoryEntityToCategoryDTOメソッドのテストパラメータを提供する
	 */
	static function toToDtoFromCategoryEntityToCategoryDTOProvider():array {
		return [
			"[Entity-DTO変換:1] EntityインスタンスをDTOインスタンスに変換できる"
				=> [
					new CategoryEntity(code: 201, name: "絵画・芸術"), 
					new CategoryDTO(code: 201, name: "絵画・芸術")
				],
			"[Entity-DTO変換:2] 初期化されたEntityインスタンスからは初期化されたDTOインスタンスに変換される"
				=> [
					new CategoryEntity(), 
					new CategoryDTO()
				]
		];
	}

}
