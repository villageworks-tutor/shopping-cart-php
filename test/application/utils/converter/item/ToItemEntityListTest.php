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
class ToItemEntityListTest extends TestCase {

	/**
	 * Convertor::toEntity(array):arrayメソッドのテストメソッド
	 * 引数 array：テーブルの複数行のレコード
	 * 戻値 array：Entityインスタンスのリスト
	 */
	#[Test]
	#[DataProvider("toToEntityListFromItemArrayToItemArrayProvider")]
	function testToEntityList_fromItemArrayToItemArray(
		array $target,
		array $expected
	):void {
		// execute
		$actual = Converter::toEntityList($target);
		// verify
		$this->assertEquals($expected, $actual);
	}

	/**
	 * testToEntityList_fromItemArrayToItemArrayメソッドのテストパラメータを提供する
	 */
	static function toToEntityListFromItemArrayToItemArrayProvider():array {
		return [
			"[ArrayList-EntityList変換:1] ３つのレコードを含んだ結果セットをEntityインスタンスのリストに変換することができる"
				=> [
					[
						["id" => 1, "category_code" => 102, "name" => "存在の耐えられない軽さ", "price" => 2000],
						["id" => 4, "category_code" => 103, "name" => "RNAの気持ち", "price" => 80],
						["id" => 23, "category_code" => 102, "name" => "岡本喜八の世界", "price" => 3800]
					], 
					[
						new ItemEntity(id: 1, categoryCode: 102, name: "存在の耐えられない軽さ", price: 2000),
						new ItemEntity(id: 4, categoryCode: 103, name: "RNAの気持ち", price: 80),
						new ItemEntity(id: 23, categoryCode: 102, name: "岡本喜八の世界", price: 3800)
					]
				],
			"[ArrayList-EntityList変換:2] １つのレコードを含んだ結果セットをEntityインスタンスのリストに変換することができる"
				=> [
					[
						["id" => 23, "category_code" => 102, "name" => "岡本喜八の世界", "price" => 3800]
					], 
					[
						new ItemEntity(id: 23, categoryCode: 102, name: "岡本喜八の世界", price: 3800)
					]
				],
			"[ArrayList-EntityList変換:3] レコードを1件も含まない結果セットを変換することができる"
				=> [
					[], []
				]
		];
	}

	/**
	 * Convertor::toEntity(array):arrayメソッドのテストメソッド
	 * 引数 array：DTOインスタンスのリスト
	 * 戻値 array：Entityインスタンスのリスト
	 */
	#[Test]
	#[DataProvider("toToEntityListFromItemDtoListToItemEntityListProvider")]
	function testToEntityList_fromItemDtoListToItemEntityList(
		array $target,
		array $expected
	):void {
		// execute
		$actual = Converter::toEntityList($target);
		// verify
		$this->assertEquals($expected, $actual);
	}

	/**
	 * testToEntityList_fromItemDtoListToItemEntityListメソッドのテストパラメータを提供する
	 */
	static function toToEntityListFromItemDtoListToItemEntityListProvider():array {
		return [
			"[DTOList-EntityList変換:1] ３つのDTOインスタンスを格納したリストをEntityインスタンスのリストに変換することができる"
				=> [
					[
						new ItemDTO(id: 1, categoryCode: "102", name: "存在の耐えられない軽さ", price: "2000"),
						new ItemDTO(id: 4, categoryCode: "103", name: "RNAの気持ち", price: "80"),
						new ItemDTO(id: 23, categoryCode: "102", name: "岡本喜八の世界", price: "3800")
					], 
					[
						new ItemEntity(id: 1, categoryCode: 102, name: "存在の耐えられない軽さ", price: 2000),
						new ItemEntity(id: 4, categoryCode: 103, name: "RNAの気持ち", price: 80),
						new ItemEntity(id: 23, categoryCode: 102, name: "岡本喜八の世界", price: 3800)
					]
				],
			"[DTOList-EntityList変換:2] １つのDTOインスタンスを格納したリストをEntityインスタンスのリストに変換することができる"
				=> [
					[
						["id" => 23, "category_code" => 102, "name" => "岡本喜八の世界", "price" => 3800]
					], 
					[
						new ItemEntity(id: 23, categoryCode: 102, name: "岡本喜八の世界", price: 3800)
					]
				],
			"[DTOList-EntityList変換:3] DTOインスタンスが含まれていない空リストをEntityインスタンスの空リストにを変換することができる"
				=> [
					[], []
				]				
		];
	}

}