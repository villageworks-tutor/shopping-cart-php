<?php
namespace App\application\model;

class Auth {

	/**
	 * フィールド
	 */
	private int    $id;     // サインインユーザのユーザID
	private string $email;  // サインインユーザのメールアドレス
	private string $handle; // サインインユーザのハンドル名

	/**
	 * コンストラクタ
	 * @param $id     ユーザID
	 * @param $email  メールアドレス
	 * @param $handle ハンドル名
	 */
	public function __construct(?int $id = 0, ?string $email = null, ?string $handle = null) {
		$this->id = $id;
		$this->email = $email;
		$this->handle = $handle;
	}

	public function getId():int {
		return $this->id;
	}

	public function setId(int $id):void {
		$this->id = $id;
	}

	public function getEmail():?string {
		return $this->email;
	}
	
	public function setEmail(string $email):void {
		$this->email = $email;
	}

	public function getHandle():?string {
		return $this->handle;
	}

	public function setHandel(string $handle):void {
		$this->handle = $handle;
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
		$output = "";
		$output .= "Auth = [";
		$output .= "id = "     . $this->toCanonicalArray()["id"]    . ", ";
		$output .= "email = "  . $this->toCanonicalArray()["email"] . ", ";
		$output .= "handle = " . $this->toCanonicalArray()["handle"];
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
	private function toCanonicalArray(): array {
			return [
					'id'     => $this->id,
					'email'  => $this->email,
					'handle' => $this->handle
			];
	}




}