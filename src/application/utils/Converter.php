<?php
namespace App\application\utils;

use App\application\dto\BaseDTO;
use App\application\dto\ItemDTO;
use App\application\dto\CategoryDTO;
use App\application\entity\BaseEntity;
use App\application\entity\ItemEntity;
use App\application\entity\CategoryEntity;

class Converter {
	
	private const PACKAGES = [
			"dto" => "App\\application\\dto\\", 
			"entity" => "App\\application\\entity\\"
		];

	public static function toDtoList(array $entityList):array {
		$list = [];
		foreach ($entityList as $entity) {
			$list[] = self::toDto($entity);
		}
		return $list;
	}
	
	/**
	 * BaseEntityの継承インスタンスをBaseDTOの継承インスタンスに変換する
	 * @param  $source 変換元BaseEnntityの継承インスタンス
	 * @return 変換されたBaseDTOの継承インスタンス
	 */
	public static function toDto(BaseEntity $entity):BaseDTO {
		$dto = null;
		if ($entity instanceOf ItemEntity) {
			$dto = new ItemDTO(
				id: $entity->getIdAsString(),
				categoryCode: $entity->getCategoryCodeAsString(),
				name: $entity->getName(),
				price: $entity->getPriceAsString()
			);
		} else if ($entity instanceOf CategoryEntity) {
			$dto = new CategoryDTO(
				code: $entity->getCode(),
				name: $entity->getName()
			);
		}
		return $dto;
	}

	/**
	 * BaseDTOの継承インスタンスリストまたはテーブルの複数行分のレコードの連想配列をentityインスタンスリストに変換する
	 * @param  $sourceList
	 * @return 変換されたBaseEntityの継承インスタンスリスト
	 */
	public static function toEntityList(array $sourceList):array {
		$list = [];
		foreach ($sourceList as $source) {
			$element = self::toEntity($source);
			$list[] = $element;
		}
		return $list;
	}

	/**
	 * BaseDTOの継承インスタンスまたはテーブルの１行分のレコードの連想配列をentityインスタンスに変換する
	 * @param  $source 変換元BaseDTOの継承インスタンスまたはテーブルの１行分のレコード
	 * @return 変換されたBaseEntityの継承インスタンス
	 */
	public static function toEntity(mixed $source):BaseEntity {
		$entity = null;
		if (is_array($source)) {
			if (array_key_exists("category_code", $source)) {
				$entity = self::itemEntityFactory($source);
			} else {
				$entity = self::categoryEntityFactory($source);
			}
		} else if ($source instanceOf ItemDTO) {
			$entity = self::itemEntityFactory($source);
		} else if ($source instanceOf CategoryDTO) {
			$entity = self::categoryEntityFactory($source);
		} else {
			throw new InvalidArgumentException("引数の型が不正です：".get_debug_type($source));
		}
		return $entity;
	}

	/**
	 * ItemDTOからItemEntityを生成する
	 * @param $source 変換元のItemDTOまたはSQL実行結果セットの1レコード（連想配列）
	 * @return ItemDTOまたは連想配列を元に生成されたItemEntityインスタンス
	 */
	private static function itemEntityFactory(mixed $source):ItemEntity {
		$class = "item";
		$entity = self::entityFactory($class);
		if (is_array($source)) {
				$entity->setId($source["id"]);
				$entity->setCategoryCode($source["category_code"]);
				$entity->setName($source["name"]);
				$entity->setPrice($source["price"]);
		} else {
			$entity->setId($source->getId());
			$entity->setCategoryCode($source->getCategoryCode());
			$entity->setName($source->getName());
			$entity->setPrice($source->getPrice());
		}
		return $entity;
	}

	private static function categoryEntityFactory(mixed $source):CategoryEntity {
		$class = "category";
		$entity = self::entityFactory($class);
		if (is_array($source)) {
			$entity->setCode($source["code"]);
			$entity->setName($source["name"]);
		} else {
			$entity->setCode($source->getCode());
			$entity->setName($source->getName());
		}
		return $entity;
	}

	/**
	 * entityを生成する
	 * @param  $class 生成するentityの種類（category|item|member|order|orderedDetail）
	 * @return $classの値に応じて初期化されたentityインスタンス
	 */
	private static function entityFactory(string $class):BaseEntity {
		$entity = self::createFullQualifiedClassName($class, "entity");
		return new $entity();
	}

	/**
	 * DTOを生成する
	 * @param  $class 生成するDTO種類（category|item|member|order|orderedDetail）
	 * @return $classの値に応じて初期化されたDTOインスタンス
	 */
	private static function dtoFactory(string $class):BaseDTO {
		$dto = self::createFullQualifiedClassName($class, "dto");
		return new $dto();
	}

	/**
	 * DTOまたはentityの完全修飾クラス名（Full Qualified Class Name）を生成する
	 * @param  $class クラス名
	 * @param  $postfix クラスのポストフィックス（Entity|DTO）
	 * @return 生成された完全修飾クラス名
	 */
	private static function createFullQualifiedClassName(string $class, string $postfix):string {
		$fqcn = self::PACKAGES[$postfix].ucfirst($class).ucfirst($postfix);
		return $fqcn;
	}
}