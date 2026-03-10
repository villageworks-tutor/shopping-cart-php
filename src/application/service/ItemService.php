<?php
namespace App\application\service;

use App\application\service\BaseService;
use App\infra\persistence\dao\ItemDAO;
use App\infra\persistence\dao\DAOException;

/**
 * 商品に関する処理を実行するService
 */
class ItemService extends BaseService {

	/**
	 * 引数なしコンストラクタ
	 */
	public function __construct() {
		parent::__construct(ItemDAO::class);
	}

	/**
	 * 全商品を取得する
	 * @return 全商品リスト
	 */
	public function getAll():array {
		try {
			$list = $this->dao->findAll();
			return $list;
		} catch (DAOExcception $e) {
			throw new ServiceException("すべての商品のリスト作成に失敗しました\n" . $e->getMessage() , $e);
		}
	}

}