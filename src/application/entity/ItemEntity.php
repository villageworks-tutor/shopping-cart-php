<?php
namespace App\application\entity;

use App\application\entity\BaseEntity;
use App\application\utils\StringUtils;

/**
 * 商品に関する情報を保持するEntity
 */
class ItemEntity extends BaseEntity {

	/**
	 * フィールド
	 */
	private int    $id;					  // 商品ID：「0」の場合は新規追加のインスタンス
	private int    $categoryCode; // 商品カテゴリコード
	private string $name;		      // 商品名
	private int    $price;	      // 価格

	/**
	 * コンストラクタ
	 * @param $id					  商品ID（初期値：0）
	 * @param $categoryCode 商品カテゴリコード
	 * @param $name				  商品名
	 * @param $price        価格
	 */
	public function __construct(
		int    $id = 0,
		int    $categoryCode = 0,
		string $name = "",
		int    $price = 0
	) {
		$this->id = $id;
		$this->categoryCode = $categoryCode;
		$this->name = $name;
		$this->price = $price;
	}

	public function getId():int {
		return $this->id;
	}

	public function setId(mixed $id):void {
		if (!is_numeric($id)) {
			$id = 0;
		}
		$this->id = (int) $id;
	}

	public function getCategoryCode():int {
		return $this->categoryCode;
	}

	public function setCategoryCode(int $categoryCode):void {
		$this->categoryCode = $categoryCode;
	}

	public function getName():string {
		return $this->name;
	}

	public function setName(string $name):void {
		$this->name = $name;
	}

	public function getPrice():int {
		return $this->price;
	} 

	public function setPrice(mixed $price):void {
		if (!is_numeric($price)) {
			$price = 0;
		}
		$this->price = (int) $price;
	}

	public function getIdAsString():string {
		return (string) $this->id;
	}

	public function getCategoryCodeAsString():string {
		return (string) $this->categoryCode;
	}

	public function getPriceAsString():string {
		return (int) $this->price;
	}

	/**
	 * テストおよび比較処理のための正規文字列表現を返す。
	 *
	 * このメソッドは以下の用途を想定している：
	 * - PHPUnit による assertion
	 * - スナップショット的な比較処理
	 *
	 * 出力形式は安定性を前提とするため、軽率に変更してはならない。
	 * 人間向けの表示が必要な場合は toString() を使用すること。
	 */
	public function toCanonicalString(): string {
			return json_encode(
					$this->toCanonicalArray(),
					JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
			);
	}
	
	/**
	 * 人間が読むことを目的とした文字列表現を返す。
	 *
	 * 主な用途：
	 * - ログ出力
	 * - デバッグ
	 *
	 * 表示形式は自由に変更される前提であり、
	 * assertion や機械的な比較処理には使用してはならない。
	 */
	public function toString():string {
		$canonicalArray = $this->toCanonicalArray();
		$output  = "";
		$output .= "ItemEntity = [";
		$output .= "id = "			     . $canonicalArray["id"] . ", ";
		$output .= "categoryCode = " . $canonicalArray["categoryCode"] . ", ";
		$output .= "name = "         . $canonicalArray["name"] . ", ";
		$output .= "price = "        . $canonicalArray["price"];
		$output .= "]";
		return $output;
	}

	/**
	 * この DTO の正規（カノニカル）表現。
	 *
	 * - シリアライズおよび比較処理における唯一の基準となる表現
	 * - toCanonicalString() や jsonSerialize() などから内部的に利用される
	 * - 配列としての無秩序な利用を防ぐため、意図的に private にしている
	 *
	 * この DTO を配列として外部に公開する必要が生じた場合は、
	 * toArray() を public にするのではなく、
	 * 役割に応じた専用メソッドを新たに定義すること。
	 */
	public function toCanonicalArray(): array {
			return [
					'id'					 => $this->id,
					'categoryCode' => $this->categoryCode,
					'name'				 => $this->name,
					'price'			   => $this->price
			];
	}

}