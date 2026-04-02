<?php
namespace Test\application\model;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

use App\application\model\Criteria;

class CriteriaTest extends TestCase {
	
	/** テスト対象クラス：system under test */
	private Criteria $sut;

	#[Test]
	#[DataProvider("constructProvider")]
	function testConstruct(
		Criteria $target,
		string $expected
	):void {
		// setup
		// $expected = '{"name":"","category":"0"}';
		// execute
		$this->sut = $target;
		$actual = $this->sut->toCanonicalString();
		// verify
		$this->assertSame($expected, $actual);
	}

	static function constructProvider():array {
		return [
			"[引数なしコンストラクタ] 引数なしでインスタンス化すると初期化される"
				=> [
					new Criteria(),
					'{"name":"","category":"0"}'
				],
			"[引数付きコンストラクタ:1] 商品名が入力されると商品カテゴリは0である"
				=> [
					new Criteria("a"),
					'{"name":"a","category":"0"}'
				],
			"[引数付きコンストラクタ:2] 商品名が未入力で商品カテゴリが指定されると商品名は空文字である"
				=> [
					new Criteria("", 2),
					'{"name":"","category":"2"}'
				],
			"[引数付きコンストラクタ:3] フィールド名を指定して商品名が入力されると商品カテゴリは0である"
				=> [
					new Criteria(name: "a"),
					'{"name":"a","category":"0"}'
				],
			"[引数付きコンストラクタ:4] フィールド名を指定して商品カテゴリが選択されると商品名空文字である"
				=> [
					new Criteria(category: 30),
					'{"name":"","category":"30"}'
				]
		];
	}

}
