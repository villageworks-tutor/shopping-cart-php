<?php
namespace App\application\serevice;

use Exception;
use Throwable;

/**
 * DAOクラスで発生する例外を統一して管理するための独自例外
 */
class ServiceException extends Exception {

  /**
   * コンストラクタ
   */
  public function __construct(string $message, ?Throwable $previous = null) {
    parent::__construct($message, 0, $previous);
  }
}
