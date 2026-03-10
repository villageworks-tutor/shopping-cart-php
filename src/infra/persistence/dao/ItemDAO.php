<?php
namespace App\infra\persistence\dao;

use App\infra\persistence\dao\BaseDAO;
use App\infra\persistence\dao\DAOException;
use PDO;

use App\application\entity\ItemEntity;


class ItemDAO extends BaseDAO {
	
	/**
	 * クラス定数：SQL文字列
	 */
	private const SQL_FIND_ALL = "SELECT * FROM items ORDER BY id";

	/**
	 * フィールド
	 */
	private PDO $pdo; // データベース接続オブジェクト

	/**
	 * コンストラクタ
	 */
	public function __construct(?PDO $pdo = null) {
		$this->pdo = $pdo ?? self::connect();
	}

	/**
	 * 商品の全件検索
	 * @return ItemEntityインスタンスのリスト
	 */
	public function findAll():array {
		try {
			// SQL実行オブジェクトを取得
			$pstmt = $this->pdo->prepare(self::SQL_FIND_ALL);
			// SQLの実行
			$pstmt->execute();
			// 実行結果を取得
			$records = $pstmt->fetchAll();
			// 結果セットをItemEntityのリストに変換
			$entityList = $this->convertToEntityList($records);
			// ItemEntityリストを返却
			return $entityList;
		} catch (\PDOException $e) {
			throw new DAOException("レコードの取得に失敗しました\n" . $e->getMessage() , $e);
		}
	}

	/**
	 * 結果セットの1レコードをItemEntityに変換する
	 * @param  $record 結果セットの1レコード
	 * @return 変換されたItemEntityのインスタンス
	 */
	protected function convertToEntity(array $record):ItemEntity {
		$entity = new ItemEntity(
			id: $record["id"], 
			categoryCode: $record["category_code"], 
			name: $record["name"], 
			price: $record["price"]
		);
		return $entity;
	}


	/**
	 * 結果セットのレコードリストをItemEntityインスタンスのリストに変換する
	 * @param  $recordList 結果セットのレコードリスト
	 * @return 変換されたItemEntityのインスタンスリスト
	 */
	protected function convertToEntityList(array $recordList):array {
		$result = [];
		foreach ($recordList as $record) {
			$result[] = $this->convertToEntity($record);
		}
		return $result;
	}

}