<?php
namespace App\view;

class ViewUtils {

/**
 * htmlspecialchars関数のラッパー
 * @param  $target HTMLタグ無効化の対象文字列
 * @return HTMLタグが無効化された文字列
 */
	public static function h(?string $target = null):string {
		return htmlspecialchars(
			$target ?? "", 
			ENT_QUOTES | ENT_SUBSTITUTE,
			"UTF-8",
			false
			);
	}
}