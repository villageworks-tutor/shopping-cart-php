<?php
namespace Test\application\service;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class ItemServiceTest extends TestCase {
	#[Test]
	function testHoge():void {
		$this->assertSame(1, 1 * 1);
//		fail("未実装");
	}
}