<?php
namespace App\application\controller;

use App\application\controller\CategoryController;
use App\application\controller\ItemController;

use App\infra\config\Configures;
use App\infra\http\Request;
use App\view\View;

class AppController extends BaseController {
	public function index() {
		
		// 商品一覧初期表示処理
		$itemController = new ItemController();
		$itemController->index();
		// $title = "商品一覧";
		// // メインコンテンツの出力
		// $this->contents[] = (new View("main/portal/items", [
		// 	"title" => $title,
		// 	"base" => Configures::BASE_PATH
		// ]))->render();
		// // メインコンテンツ以外のレイアウトに組み込んで出力
		// $this->renderLayout($title);
	}
}