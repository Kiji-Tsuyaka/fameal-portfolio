<?php

namespace App\Services\Tag;

use App\Models\Tag;
use App\Support\TagCategory;

/**
 * タグ作成ルールを一元化するサービスです。
 * Ajax追加とスポット登録時のカスタムタグが同じカテゴリ・表示順ルールで保存されます。
 */
class TagCreationService
{
    public function create(string $name, string $category): Tag
    {
        $name = trim($name);
        $category = trim($category);

        return Tag::create([
            'name' => $name,
            'category' => $category,
            'sort_order' => $this->nextSortOrder($category),
        ]);
    }

    // カテゴリが不明な自由入力タグは作成せず、既存タグだけを関連付け対象にします。
    public function findOrCreateWithCategory(string $name, ?string $category): ?Tag
    {
        $name = trim($name);
        $category = is_string($category) ? trim($category) : null;

        if ($name === '') {
            return null;
        }

        $tag = Tag::where('name', $name)->first();

        if ($tag === null) {
            if (!TagCategory::isValid($category)) {
                return null;
            }

            return $this->create($name, $category);
        }

        if ($tag->category === null && TagCategory::isValid($category)) {
            $tag->forceFill([
                'category' => $category,
                'sort_order' => $tag->sort_order ?? $this->nextSortOrder($category),
            ])->save();
        }

        return $tag;
    }

    // 10刻みで採番しておくと、将来手動並び替えを入れる余地を残せます。
    private function nextSortOrder(string $category): int
    {
        $maxSortOrder = Tag::where('category', $category)->max('sort_order');

        return $maxSortOrder === null ? 10 : ((int) $maxSortOrder + 10);
    }
}
