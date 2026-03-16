<?php
namespace App\application\controller;

use App\application\service\ItemService;
use App\application\service\CategoryService;
use App\application\utils\Converter;
use App\infra\config\Configures;
use App\infra\http\Request;
use App\view\View;

/**
 * 商品に関する処理を制御するController
 */
class ItemController extends BaseController {

	public function search(Request $request):void {
		// セッションから商品カテゴリリストを取得
		$categoryList = $this->loadCategoryList();

		// リクエストパラメータを取得
		$categoryCode = $request->query["categoryCode"] ?? 0;
		// ItemServiceをインスタンス化
		$service = new ItemService();
		// リクエストパラメータによって処理を分岐
		$itemDtoList = null;
		if ($categoryCode > 0) {
			$itemDtoList = $service->getItemsByCategory($categoryCode);
		} else {
			$itemDtoList = $service->getAll();
		}

		// メインコンテンツの出力
		$title = "商品一覧";
		$this->contents[] = (new View("main/portal/items", [
			"base" => Configures::BASE_PATH,
			"title" => $title,
			"items" => $itemDtoList
		]))->render();
		// メインコンテンツ以外のレイアウトに組み込んで出力
		$this->renderLayout($title, $categoryList);

	}

	/**
	 * 初期画面表示
	 */
	public function index():void  {
		// セッションから商品カテゴリリストを取得
		$categoryList = $this->loadCategoryList();
		
		// ItemServiceをインスタンス化
		$service = new ItemService();
		// 商品の全件リストを取得
		$itemDtoList = $service->getAll();
		// メインコンテンツの出力
		$title = "商品一覧";
		$this->contents[] = (new View("main/portal/items", [
			"base" => Configures::BASE_PATH,
			"title" => $title,
			"items" => $itemDtoList
		]))->render();
		// メインコンテンツ以外のレイアウトに組み込んで出力
		$this->renderLayout($title, $categoryList);
	}

	/**
	 * 商品カテゴリリストをセッションにキャッシュする
	 * @return セッションにキャッシュされたcategoriesキーの値（商品カテゴリDTOインスタンスのリスト）
	 */
	private function loadCategoryList():array {
		if (!isset($_SESSION["categories"])) {
			$service = new CategoryService();
			$_SESSION["categories"] = $service->getAll();
		}
		return $_SESSION["categories"];
	}

}