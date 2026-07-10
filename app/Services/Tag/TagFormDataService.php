<?php

namespace App\Services\Tag;

use App\Models\Tag;
use App\Support\TagCategory;
use Illuminate\Support\Collection;

/**
 * タグのフォーム表示用データを組み立てるサービスです。
 * BladeからDB取得やカテゴリ分類を追い出し、画面側を表示に集中させています。
 */
class TagFormDataService
{
    public function tagsByCategory(): Collection
    {
        $tags = Tag::whereIn('category', TagCategory::all())
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return collect(TagCategory::all())->mapWithKeys(function (string $category) use ($tags) {
            return [$category => $tags->where('category', $category)->values()];
        });
    }

    public function tagGroups(): array
    {
        return $this->tagsByCategory()
            ->map(fn (Collection $tags) => $tags->pluck('name')->toArray())
            ->filter(fn (array $tags) => $tags !== [])
            ->toArray();
    }

    // 確認画面では、既存タグと新規追加タグを同じ形式でカテゴリ別に表示します。
    public function groupedSelectedTags(array $tagNames, array $tagCategories = []): array
    {
        $categoryMap = $this->categoryMap();
        $grouped = [];

        foreach ($this->normalizeTagNames($tagNames) as $tagName) {
            $category = $tagCategories[$tagName] ?? $categoryMap[$tagName] ?? null;

            if (!TagCategory::isValid($category)) {
                $category = TagCategory::OTHER;
            }

            $grouped[$category][] = $tagName;
        }

        return $grouped;
    }

    public function customizableCategories(): array
    {
        return TagCategory::customizable();
    }

    // 既存タグ名からカテゴリを引けるようにし、確認画面で分類表示します。
    private function categoryMap(): array
    {
        return Tag::whereIn('category', TagCategory::all())
            ->pluck('category', 'name')
            ->toArray();
    }

    private function normalizeTagNames(array $tagNames): array
    {
        return array_values(array_unique(array_filter(array_map(
            fn ($tagName) => trim((string) $tagName),
            $tagNames,
        ))));
    }
}
