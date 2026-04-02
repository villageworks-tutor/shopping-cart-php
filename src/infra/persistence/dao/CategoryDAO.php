<?php
namespace App\infra\persistence\dao;

use App\application\entity\CategoryEntity;
use App\application\utils\Converter;
use App\infra\persistence\dao\BaseDAO;
use App\infra\persistence\dao\DAOException;
use PDO;

/**
 * 商品カテゴリのCRUD操作を実行するDAO
 */
class CategoryDAO extends BaseDAO {

	/**
	 * クラス定数
	 */
	private const SQL_FIND_ALL = "SELECT * FROM categories ORDER BY code";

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
	 * 商品カテゴリの全件検索
	 * @return CategoryEntityインスタンスのリスト
	 */
	public function findAll():array {
		try {
			// SQL実行オブジェクトを取得
			$pstmt = $this->pdo->prepare(self::SQL_FIND_ALL);
			// SQLの実行
			$pstmt->execute();
			// 実行結果を取得
			$records = $pstmt->fetchAll();
			// 結果セットをCategoryEntityのリストに変換
			$categoryList = Converter::toEntityList($records);
			// CategoryListを返却
			return $categoryList;
		} catch (\PDOException $e) {
			throw new DAOException("レコードの取得に失敗しました\n" . $e->getMessage() , $e);
		}
	}

}