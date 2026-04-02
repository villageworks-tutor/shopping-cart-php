<?php
namespace App\application\controller;

use App\application\service\ItemService;
use App\application\service\CategoryService;
use App\application\model\Criteria;
use App\infra\config\Configures;
use App\infra\http\Request;
use App\view\View;

/**
 * 商品に関する処理を制御するController
 * 
 * 初期表示(index)と検索表示(search)は処理が似ているが、
 * 学習段階では処理の流れを理解しやすくするため
 * あえてメソッドを分けて実装している。 */
class ItemController extends BaseController {

	public function search(Request $request):void {
		// セッションから商品カテゴリリストを取得
		$categoryList = $this->loadCategoryList();

		// リクエストパラメータを取得
		$categoryCode = (int) ($request->query["categoryCode"] ?? 0);
		$name = $request->query["name"] ?? "";

		// 条件オブジェクトをインスタンス化
		$criteria = new Criteria($name, $categoryCode);


		// ItemServiceをインスタンス化
		$service = new ItemService();
		// リクエストパラメータによって処理を分岐：
		// 検索条件の優先順位について、商品名検索はフォーム送信、カテゴリ検索はリンククリックで行うため
		// リクエストとしては排他的に送信される想定とした
		$itemDtoList = null;
		if (!empty($name)) {
			$itemDtoList = $service->getItemsByNameLike($name);
			// $criteria->setName($name);
		} elseif ($categoryCode > 0) {
			$itemDtoList = $service->getItemsByCategory($categoryCode);
			// $criteria->setCategory($categoryCode);
		} else {
			$itemDtoList = $service->getAll();
		}

		// メインコンテンツの出力
		$title = "商品一覧";
		$this->contents[] = (new View("pages/portal/items", [
			"base"  => Configures::BASE_PATH,
			"title" => $title,
			"isTop" => false,
			"items" => $itemDtoList
		]))->render();
		// メインコンテンツ以外のレイアウトに組み込んで出力
		$this->renderLayout($title, $categoryList, $criteria);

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
		$this->contents[] = (new View("pages/portal/items", [
			"base"  => Configures::BASE_PATH,
			"title" => $title,
			"isTop" => true,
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