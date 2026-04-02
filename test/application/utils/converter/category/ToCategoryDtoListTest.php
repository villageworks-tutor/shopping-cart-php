<?php
namespace Test\application\utils\converter\category;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\Attributes\DataProvider;

use App\application\utils\Converter;

use App\application\dto\CategoryDTO;
use App\application\entity\CategoryEntity;


/**
 * Converter::toEntityList(array):arrayメソッドのテストクラス
	 * 引数 array：テーブルの複数行のレコード
	 * 戻値 array：DTOインスタンスのリスト
 */
class ToCategoryDtoListTest extends TestCase {
	#[Test]
	#[DataProvider("toToDtoListFromCategoryEntityListToCategoryDTOListProvider")]
	function testToDtoList_fromCategoryEntityListToCategoryDTOList(
		array $target,
		array $expected
	):void {
		// execute
		$actual = Converter::toDtoList($target);
		// verify
		$this->assertEquals($expected, $actual);
	}

	static function toToDtoListFromCategoryEntityListToCategoryDTOListProvider():array {
		return [
			"[EntityList-DTOList変換:1] EntityインスタンスのリストをDTOインスタンスのリストに変換することができる"
				=> [
					[
						new CategoryEntity(code: 1, name: "存在の耐えられない軽さ"),
						new CategoryEntity(code: 4, name: "RNAの気持ち"),
						new CategoryEntity(code: 23, name: "岡本喜八の世界"),
						new CategoryEntity(code: 100, name: "Selenium実践入門")
					], 
					[
						new CategoryDTO(code: 1, name: "存在の耐えられない軽さ"),
						new CategoryDTO(code: 4, name: "RNAの気持ち"),
						new CategoryDTO(code: 23, name: "岡本喜八の世界"),
						new CategoryDTO(code: 100, name: "Selenium実践入門")
					]
				],
			"[EntityList-DTOList変換:2] 空のEntityListからは空のDTOListに変換することができる"
				=> [
					[],
					[]
				]
		];
	}
}
