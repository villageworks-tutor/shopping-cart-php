<?php
namespace Test\infra\persistence\dao;

use PHPUnit\Framework\TestCase;

use App\application\entity\CategoryEntity;
use App\application\entity\ItemEntity;

/**
 * 各種Entityオブジェクト用assertionヘルパーメソッド拡張クラス
 */
class AssertionHelper extends TestCase {

  /**
   * ItemEntityを比較する
   * @param $test 比較対象となるTestCaseクラス
   * @param $expected 期待値ItemEntityインスタンス
   * @param $actual   実効値期待値ItemEntityインスタンス
   */
  public static function assertItemEqualsIgnoringId(ItemEntity $expected, ItemEntity $actual):void {
    self::assertEquals($expected->getCategoryCode(), $actual->getCategoryCode(), 
      "［商品カテゴリコード不一致］期待値：{$expected->getCategoryCode()} 実行値：{$actual->getCategoryCode()}");
    self::assertEquals($expected->getName(), $actual->getName(), 
      "［商品名不一致］期待値：{$expected->getName()} 実行値：{$actual->getName()}");
    self::assertEquals($expected->getPrice(), $actual->getPrice(), 
      "［価格不一致］期待値：{$expected->getPrice()} 実行値：{$actual->getPrice()}");
  }

}