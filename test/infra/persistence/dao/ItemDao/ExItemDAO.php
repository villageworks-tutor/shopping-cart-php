<?php
namespace Test\infra\persistence\dao\ItemDao;

use App\infra\persistence\dao\ItemDAO;
use App\application\entity\ItemEntity;

/**
 * protectedスコープメソッドのテスト用ItemDAOのサブクラス
 */
class ExItemDAO extends ItemDAO {

	/**
	 * parent::convertToEntityList(array)メソッドを呼び出す
	 */
	public function convertToEntityList(array $records):array {
		return parent::convertToEntityList($records);
	}

	/**
	 * parent::convertToEntity(array)メソッドを呼び出す
	 */
	public function convertToEntity(array $record):ItemEntity {
		return parent::convertToEntity($record);
	}
	
}