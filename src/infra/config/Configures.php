<?php
namespace App\infra\config;

use App\application\config\AppConfigurations;

/**
 * アプリケーション全体で使用する定数を提供するクラス
 */
class Configures {
	// アプリケーションを動作するためのベースパス
	public const BASE_PATH = AppConfigurations::BASE_PATH;
}

