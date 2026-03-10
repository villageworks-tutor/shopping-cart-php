<?php
namespace App\application\controller;

use App\infra\config\Configures;
use App\infra\http\Request;
use App\view\View;

use App\application\service\ItemService;

/**
 * 商品に関する処理を制御するController
 */
class ItemController extends BaseController {
	/**
	 * 初期画面表示
	 */
	public function index():void  {
		// ItemServiceをインスタンス化
		$service = new ItemService();
		// 商品の全件リストを取得
		$list = $service->getAll();
		// メインコンテンツの出力
		$title = "商品一覧";
		$this->contents[] = (new View("main/portal/items", [
			"base" => Configures::BASE_PATH,
			"title" => $title,
			"items" => $list
		]))->render();
		// メインコンテンツ以外のレイアウトに組み込んで出力
		$this->renderLayout($title);
	}
}