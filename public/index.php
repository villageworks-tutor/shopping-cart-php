<?php
namespace App;

require_once __DIR__."/../vendor/autoload.php";

use App\infra\config\Configures;
use App\infra\router\Router;
use App\infra\router\Route;
use App\infra\http\Request;

use App\application\controller\AppController;
use App\application\controller\ItemController;

// セッションの開始
session_start();

// ※通常構成との重要な違い
// 一般的な VirtualHost 構成では、DocumentRoot をプロジェクトの public/ に設定するため
// URL の先頭は常に「/」となり、ルーティングにプロジェクト名を含める必要はない。
//
// しかし本環境では、VirtualHost で AliasMatch を使用しているため、
// URL が「/プロジェクト名/...」という構成になる仕様になっている。
// 例）/eatery-reviews/about
//
// この特殊なURL構成に合わせるため、ルーティングのパスも
// 「/eatery-reviews/...」形式に統一する必要がある。
// その煩雑さを避けるため、先頭パスを $base として共通化している。
$base = Configures::BASE_PATH;

// ルーティング設定
$router = new Router();
$router->addRoute(new Route("{$base}/", AppController::class,  "index"));    // 初期画面表示
$router->addRoute(new Route("{$base}/items/search", ItemController::class, "search")); // 商品検索

// $router->addRoute(new Route("{$base}/",               EateryController::class,  "index"));    // 初期画面表示
// $router->addRoute(new Route("{$base}/list",           EateryController::class,  "list"));     // 地域別レストラン一覧表示
// $router->addRoute(new Route("{$base}/detail",         EateryController::class,  "detail"));   // レストラン詳細表示
// $router->addRoute(new Route("{$base}/post/confirm",   ReviewController::class,  "confirm"));  // レビュ確認
// $router->addRoute(new Route("{$base}/post/execute",   ReviewController::class,  "execute"));  // レビュ登録
// $router->addRoute(new Route("{$base}/post/edit",      ReviewController::class,  "edit"));     // レビュ修正
// $router->addRoute(new Route("{$base}/signin/input",   SigninController::class,  "input"));    // サインイン画面表示
// $router->addRoute(new Route("{$base}/signin/execute", SigninController::class,  "execute"));  // サインイン実行
// $router->addRoute(new Route("{$base}/signout",        SignoutController::class, "execute"));  // サインアウト
// $router->addRoute(new Route("{$base}/signup/input",   SignupController::class,  "input"));    // サインアップ画面表示
// $router->addRoute(new Route("{$base}/signup/confirm", SignupController::class,  "confirm"));  // サインアップ確認画面表示
// $router->addRoute(new Route("{$base}/signup/edit",    SignupController::class,  "input"));    // サインアップ修正表示
// $router->addRoute(new Route("{$base}/signup/execute", SignupController::class,  "execute"));  // サインアップ実行

/** 管理機能 */
// $router->addRoute(new Route("{$base}/admin", AdminController::class, "index")); // 管理トップ画面表示
// $router->addRoute(new Route("{$base}/admin/eateries", AdminEateryController::class, "index")); // レストラン管理トップ画面
// $router->addRoute(new Route("{$base}/admin/reviews",  AdminReviewController::class, "index")); // レビュ管理トップ画面
// $router->addRoute(new Route("{$base}/admin/members",  AdminMemberController::class, "index")); // 会員管理トップ画面

// リクエストオブジェクトをインスタンス化
$request = new Request();

// ルートの判定
$route = $router->match($request);
if ($route === null) {
	http_response_code(404);
	echo "ページが見つかりません";
	exit;
}

// 呼び出すコントローラとメソッドを決定
$controller = new $route->controller();
$handler = $route->handler;
// パラメータの受け渡しは$requestごと
$controller->$handler($request);

