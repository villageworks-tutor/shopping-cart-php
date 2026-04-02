<?php
namespace Test\application\utils\converter\category;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\Attributes\DataProvider;

use App\application\utils\Converter;

use App\application\dto\CategoryDTO;
use App\application\entity\CategoryEntity;


/**
 * Converter::toEntityList(mixed):BaseEntityメソッドのテストクラス
	 * 引数 array：テーブルの複数行のレコード
	 * 戻値 array：Entityインスタンスのリスト
 */
class ToCategoryEntityListTest extends TestCase {

	/**
	 * Convertor::toEntityList(array):arrayメソッドのテストメソッド
	 * array：結果セットの1行分のレコード
	 */
	#[Test]
	#[DataProvider("toToEntityListFromCategoryArrayToCategoryArrayProvider")]
	function testToEntityList_fromCategoryArrayToCategoryArray(
		array $target,
		array $expected
	):void {
		// eecute
		$actual = Converter::toEntityList($target);
		//verify
		$this->assertEquals($expected, $actual);
	}

	static function toToEntityListFromCategoryArrayToCategoryArrayProvider():array {
		return [
			"[ArrayList-EntityList変換:1] ３つのレコードを含んだ結果セットをEntityインスタンスのリストに変換することができる"
				=> [
					[
						["code" => 110, "name" => "家具"],
						["code" => 121, "name" => "衣料品"],
						["code" => 122, "name" => "靴"]
					],
					[
						new CategoryEntity(code: 110, name: "家具"),
						new CategoryEntity(code: 121, name: "衣料品"),
						new CategoryEntity(code: 122, name: "靴")
					]
				],
			"[ArrayList-EntityList変換:2] １つのレコードを含んだ結果セットをEntityインスタンスのリストに変換することができる"
				=> [
					[
						["code" => 123, "name" => "カー用品"]
					], 
					[
						new CategoryEntity(code: 123, name: "カー用品")
					]
				],
			"[ArrayList-EntityList変換:3] レコードを1件も含まない結果セットを変換することができる"
				=> [
					[], []
				]
		];
	}

}