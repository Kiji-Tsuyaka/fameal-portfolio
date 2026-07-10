<?php

namespace App\Support;

/**
 * タグカテゴリの定義を集約するクラスです。
 * バリデーション・フォーム表示・サイドバー検索が同じカテゴリ名を参照します。
 */
class TagCategory
{
    public const FACILITY = '設備';
    public const SEAT = '席タイプ';
    public const CHILD_ITEM = '子ども向け備品';
    public const AGE = '対象年齢';
    public const SCENE = '利用シーン';
    public const OTHER = 'その他';

    public static function all(): array
    {
        return [
            self::FACILITY,
            self::SEAT,
            self::CHILD_ITEM,
            self::AGE,
            self::SCENE,
        ];
    }

    // 投稿者がフォーム上から自由追加できるカテゴリだけを返します。
    public static function customizable(): array
    {
        return [
            self::FACILITY,
            self::SEAT,
            self::CHILD_ITEM,
        ];
    }

    // サイドバーのサービス別絞り込みに出すカテゴリを限定します。
    public static function serviceCategories(): array
    {
        return [
            self::FACILITY,
            self::SEAT,
            self::CHILD_ITEM,
        ];
    }

    public static function isValid(?string $category): bool
    {
        return is_string($category) && in_array($category, self::all(), true);
    }
}
