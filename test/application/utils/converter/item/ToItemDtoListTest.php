<?php
namespace Test\application\utils\converter\item;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\Attributes\DataProvider;

use App\application\utils\Converter;

use App\application\dto\ItemDTO;
use App\application\entity\ItemEntity;

/**
 * Converter::toDtoList(array):arrayメソッドのテストクラス
	 * 引数 array：テーブルの複数行のレコード
	 * 戻値 array：DTOインスタンスのリスト
 */
class ToItemDtoListTest extends TestCase {

	/**
	 * testToDtoList_fromItemEntityListToItemDTOListメソッドのテストケース
	 */
	#[Test]
	#[DataProvider("toToDtoListFromItemEntityListToItemDTOListProvider")]
	function testToDtoList_fromItemEntityListToItemDTOList(
		array $target,
		array $expected
	):void {
		// execute
		$actual = Converter::toDtoList($target);
		// verify
		$this->assertEquals($expected, $actual);
	}

	/**
	 * testToDtoList_fromItemEntityListToItemDTOlistメソッドのテストパラメータを提供する
	 */
	static function toToDtoListFromItemEntityListToItemDTOListProvider():array {
		return [
			"[EntityList-DTO変換:1] EntityインスタンスのリストをDTOインスタンスのリストに変換することができる"
				=> [
					[
						new ItemEntity(id: 1, categoryCode: 102, name: "存在の耐えられない軽さ", price: 2000),
						new ItemEntity(id: 4, categoryCode: 103, name: "RNAの気持ち", price: 80),
						new ItemEntity(id: 23, categoryCode: 102, name: "岡本喜八の世界", price: 3800),
						new ItemEntity(id: 100, categoryCode: 101, name: "Selenium実践入門", price: 2800)
					], 
					[
						new ItemDTO(id: 1, categoryCode: "102", name: "存在の耐えられない軽さ", price: "2000"),
						new ItemDTO(id: 4, categoryCode: "103", name: "RNAの気持ち", price: "80"),
						new ItemDTO(id: 23, categoryCode: "102", name: "岡本喜八の世界", price: "3800"),
						new ItemDTO(id: 100, categoryCode: "101", name: "Selenium実践入門", price: "2800")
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