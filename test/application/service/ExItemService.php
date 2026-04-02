<?php
namespace Test\application\service\ItemService;

use App\application\service\ItemService;
use App\application\entity\ItemEntity;
use App\application\dto\ItemDTO;

class ExItemService extends ItemService {
	publick function convertToEntity(ItemDTO $dto):ItemEntity {
		return new ItemEntity();
	}
}