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
class ToCategoryEntityTest extends TestCase {

	/**
	 * Convertor::toEntity(array):BaseEntityメソッドのテストメソッド
	 * array：結果セットの1行分のレコード
	 */
	#[Test]
	#[DataProvider("toToEntityFromCategoryArrayToCategoryEntityProvider")]
	function testToEntity_fromCategoryArrayToCategoryEntity(
		array $target,
		CategoryEntity $expected
	):void {
		// eecute
		$actual = Converter::toEntity($target);
		//verify
		$this->assertSame($expected->toCanonicalString(), $actual->toCanonicalString());
	}

	/**
	 * testToEntity_fromCategoryArrayToCategroyEntityメソッドのテストパラメータを提供する
	 */
	static function toToEntityFromCategoryArrayToCategoryEntityProvider():array {
		return [
			"[Array-Entity変換:1] 結果セットの形式の連想配列をEntityに変換できる"
				=> [
					["code" => 101, "name" => "本"],
					new CategoryEntity(code: 101, name: "本")
				],
			"[Array-Entity変換:2] 結果セットが初期値の配列である場合のインスタンスは初期値のままである"
				=> [
					["code" => 0, "name" => ""],
					new CategoryEntity()
				]
		];
	}

	/**
	 * Convertor::toEntity(BaseDTO):BaseEntityメソッドのテストメソッド
	 */
	#[Test]
	#[DataProvider("toToEntityFromCategoryDtoToCategoryEntityProvider")]
	function testToEntity_fromCategoryDtoToCategoryEntity(
		CategoryDTO $target,
		CategoryEntity $expected
	):void {
		// execute
		$actual = Converter::toEntity($target);
		//verify
		$this->assertSame($expected->toCanonicalString(), $actual->toCanonicalString());
	}

	/**
	 * testToEntity_fromCategoryDtoToCategoryEntityメソッドのテストパラメータを提供する
	 */
	static function toToEntityFromCategoryDtoToCategoryEntityProvider():array {
		return [
			"[DTO-Entity変換:1] すべてのフィールドが設定されているDTOからEntityインスタンスに変換できる"
				=> [
					new CategoryDTO(code: 104, name: "生活雑貨"),
					new CategoryEntity(code: 104, name: "生活雑貨")
				],
			"[DTO-Entity変換:2] codeが設定されていないDTOからEntityインスタンスに変換できる"
				=> [
					new CategoryDTO(name: "PCアクセサリ"),
					new CategoryEntity(code: 0, name: "PCアクセサリ")
				],
			"[DTO-Entity変換:3] 初期化されたDTOからは初期化されたEntityインスタンスに変換される"
				=> [
					new CategoryDTO(),
					new CategoryEntity()
				]
		];
	}
}
