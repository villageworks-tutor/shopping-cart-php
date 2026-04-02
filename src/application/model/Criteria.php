<?php
namespace App\application\model;

/**
 * 検索キーを管理するクラス
 */
class Criteria {

	/**
	 * フィールド
	 */
	private string $name;
	private string $category;

	/**
	 * コンストラクタ
	 */
	public function __construct(?string $name = "", ?int $category = 0) {
		$this->name = $name;
		$this->category = (string) $category;
	}

	public function setName(string $name):void {
		$this->name = $name;
	}

	public function getName():string {
		return $this->name;
	}

	public function setCategory(int $category):void {
		$this->category = (string) $category;
	}

	public function getCategory():string {
		return $this->category;
	}

	public function getCategoryAsInt():int {
		return (int) $this->category;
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
		$output .= "Criteria = [";
		$output .= "name = " . $canonicalArray["name"] . ", ";
		$output .= "category = " . $canonicalArray["category"];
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
					'name' => $this->name,
					'category' => $this->category
			];
	}

}