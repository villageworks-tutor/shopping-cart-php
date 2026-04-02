<?php
namespace App\infra\persistence\dao;

use App\application\entity\ItemEntity;
use App\application\utils\Converter;
use App\infra\persistence\dao\BaseDAO;
use App\infra\persistence\dao\DAOException;
use PDO;


/**
 * 商品関連のCRUD操作を実行するDAO
 */
class ItemDAO extends BaseDAO {
	
	/**
	 * クラス定数：SQL文字列
	 */
	private const SQL_FIND_BY_NAME_LIKE     = "SELECT * FROM items WHERE name LIKE :name ORDER BY id";
	private const SQL_FIND_BY_CATEGORY_CODE = "SELECT * FROM items WHERE category_code = :categoryCode ORDER BY id";
	private const SQL_FIND_ALL              = "SELECT * FROM items ORDER BY id";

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
	 * 商品名のあいまい検索
	 * @param  $name 検索語
	 * @return 商品名に検索語が含まれるItemEntityインスタンスのリスト
	 */
	public function findByNameLike(string $name):array {
		try {
			// SQL実行オブジェクトを取得
			$pstmt = $this->pdo->prepare(self::SQL_FIND_BY_NAME_LIKE);
			// パラメータバインディング
			$pstmt->bindValue(":name", "%{$name}%", PDO::PARAM_STR);
			// SQLの実行
			$pstmt->execute();
			// 実行結果を取得
			$records = $pstmt->fetchAll(PDO::FETCH_ASSOC);
			// 実行結果の結果セットをItemEntityのリストに変換
			$entityList = Converter::toEntityList($records);		
			// ItemEntityリストを変換
			return $entityList;
		} catch (\PDOException $e) {
			throw new DAOException("レコードの取得に失敗しました\n" . $e->getMessage() , $e);
		}
	}

	/**
	 * 商品のカテゴリ検索
	 * @param  $categoryCode 検索対象の商品コード
	 * @return ItemEntityインスタンスのリスト
	 */
	public function findByCategoryCode(int $categoryCode):array {
		try {
			// SQL実行オブジェクトを取得
			$pstmt = $this->pdo->prepare(self::SQL_FIND_BY_CATEGORY_CODE);
			// パラメータバインディング
			$pstmt->bindValue(":categoryCode", $categoryCode, PDO::PARAM_INT);
			// SQLの実行
			$pstmt->execute();
			// 実行結果を取得
			$records = $pstmt->fetchAll(PDO::FETCH_ASSOC);
			// 実行結果の結果セットをItemEntityのリストに変換
			$entityList = Converter::toEntityList($records);			
			// ItemEntityリストを変換
			return $entityList;
		} catch (\PDOException $e) {
			throw new DAOException("レコードの取得に失敗しました\n" . $e->getMessage() , $e);
		}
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
			$records = $pstmt->fetchAll(PDO::FETCH_ASSOC);
			// 実行結果の結果セットをItemEntityのリストに変換
			$entityList = Converter::toEntityList($records);
			// ItemEntityリストを返却
			return $entityList;
		} catch (\PDOException $e) {
			throw new DAOException("レコードの取得に失敗しました\n" . $e->getMessage() , $e);
		}
	}

}