<?php
namespace App\application\controller;

use App\infra\config\Configures;
use App\infra\http\Request;
use App\view\View;

use App\application\service\CategoryService;

/**
 * 商品に関する処理を制御するController
 */
class CategoryController extends BaseController {

	/**
	 * 初期画面表示
	 */
	public function index():void  {
		// セッションからcategoriesキーの有無を判定：キーが存在する場合は強制終了
		if (isset($_SESSION["categories"])) {
			return;
		}

		// CategoryServiceをインスタンス化
		$service = new CategoryService();
		// 商品カテゴリの全件リストを取得
		$list = $service->getAll();
		// 取得した商品カテゴリリストをスコープに登録
		$_SESSION["categories"] = $list;

	}

}