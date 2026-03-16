<?php
namespace App\application\service;

use App\application\service\BaseService;
use App\application\utils\Converter;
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
	 * 商品カテゴリに一致した商品を取得する
	 * @param  $categoryCode 検索対象の商品コード
	 * @return 商品DTOインスタンスのリスト
	 */
	public function getItemsByCategory(string $categoryCode):array {
		try {
			$entityList = $this->dao->findByCategoryCode((int) $categoryCode);
			$dtoList = Converter::toDtoList($entityList);
			return $dtoList;
		} catch (DAOException $e) {
			throw new ServiceException("商品のリスト作成に失敗しました\n" . $e->getMessage() , $e);
		}
	}

	/**
	 * 全商品を取得する
	 * @return 全商品リスト
	 */
	public function getAll():array {
		try {
			$entityList = $this->dao->findAll();
			$dtoList = Converter::toDtoList($entityList);
			return $dtoList;
		} catch (DAOException $e) {
			throw new ServiceException("すべての商品のリスト作成に失敗しました\n" . $e->getMessage() , $e);
		}
	}

}