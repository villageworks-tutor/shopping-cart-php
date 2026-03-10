<?php
namespace Test\infra\persistence\dao\ItemDao;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

use App\infra\persistence\dao\ItemDAO;

class ConstructTest extends TestCase {

	/** テスト対象クラス：system under test */
	private ItemDAO $sut;

	function setUp():void {
		$this->sut = new ItemDAO();
	}

	#[Test]
	function testConstruct():void {
		// execute & verify
		$this->assertInstanceOf(ItemDAO::class, $this->sut);
	}
}