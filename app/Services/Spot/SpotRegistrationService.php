<?php

namespace App\Services\Spot;

use App\Models\MenuItem;
use App\Models\Spot;
use App\Models\SpotImage;
use App\Models\SpotMenuItem;
use App\Services\Tag\TagCreationService;
use App\Support\TagCategory;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Throwable;

/**
 * スポット登録・更新のユースケースをまとめるサービスです。
 * Controllerは画面遷移に集中し、DB保存・タグ同期・画像確定処理はここに集約しています。
 */
class SpotRegistrationService
{
    public function __construct(
        private SpotImageService $images,
        private TagCreationService $tags,
    ) {
    }

    public function create(array $data, int $userId): Spot
    {
        $promotedImagePaths = [];

        try {
            // DBはロールバックできますが、Storage上の画像移動は自動では戻らないため、確定済みパスを追跡します。
            return DB::transaction(function () use ($data, $userId, &$promotedImagePaths) {
                $mainImagePath = $this->images->promoteMainImage($data['main_image_path'] ?? null);

                if ($mainImagePath !== null) {
                    $promotedImagePaths[] = $mainImagePath;
                }

                $spot = Spot::create(array_merge($this->spotAttributes($data), [
                    'user_id' => $userId,
                    'main_image_path' => $mainImagePath,
                ]));

                $this->syncMenuItems($spot, $data['genre_id'], $data['menu_items'] ?? []);
                $this->syncTags($spot, $data['tags'] ?? [], $data['tag_categories'] ?? []);
                $this->attachCategoryImages($spot, $data['category_images_path'] ?? [], $promotedImagePaths);

                return $spot;
            });
        } catch (Throwable $exception) {
            // DB保存後の処理で失敗した場合に、孤児画像が残らないよう実ファイルも掃除します。
            $this->images->deletePromotedImages($promotedImagePaths);

            throw $exception;
        }
    }

    public function update(Spot $spot, array $data): Spot
    {
        $promotedImagePaths = [];

        try {
            // DBはロールバックできますが、Storage上の画像移動は自動では戻らないため、確定済みパスを追跡します。
            return DB::transaction(function () use ($spot, $data, &$promotedImagePaths) {
                $attributes = $this->spotAttributes($data);

                if (!empty($data['main_image_path']) && str_starts_with($data['main_image_path'], 'tmp/')) {
                    $attributes['main_image_path'] = $this->images->promoteMainImage($data['main_image_path']);
                    $promotedImagePaths[] = $attributes['main_image_path'];
                }

                $spot->fill($attributes);
                $spot->save();

                if (array_key_exists('menu_items', $data)) {
                    $spot->menuItems()->delete();
                    $this->syncMenuItems($spot, $data['genre_id'], $data['menu_items'] ?? []);
                }

                if (array_key_exists('tags', $data)) {
                    $this->syncTags($spot, $data['tags'] ?? [], $data['tag_categories'] ?? []);
                }

                $this->attachCategoryImages($spot, $data['category_images_path'] ?? [], $promotedImagePaths);

                return $spot;
            });
        } catch (Throwable $exception) {
            // DB保存後の処理で失敗した場合に、孤児画像が残らないよう実ファイルも掃除します。
            $this->images->deletePromotedImages($promotedImagePaths);

            throw $exception;
        }
    }

    // fillable対象の中でも、フォームから保存する基本属性だけを抽出します。
    private function spotAttributes(array $data): array
    {
        return Arr::only($data, [
            'name',
            'address',
            'latitude',
            'longitude',
            'tel',
            'access',
            'parking',
            'website',
            'instagram',
            'open_hours',
            'holidays',
            'genre_id',
            'menu_items',
            'payment_methods',
            'available_times',
        ]);
    }

    // メニュー名はスポットごとの表示用にも保持しつつ、マスタにも登録して検索や分類に使えるようにします。
    private function syncMenuItems(Spot $spot, int $genreId, array $menuItems): void
    {
        foreach (array_filter($menuItems) as $itemName) {
            MenuItem::firstOrCreate([
                'genre_id' => $genreId,
                'name' => $itemName,
            ]);

            SpotMenuItem::create([
                'spot_id' => $spot->id,
                'name' => $itemName,
            ]);
        }
    }

    // ユーザー追加タグも、カテゴリ付きで保存できるものだけを関連付けます。
    private function syncTags(Spot $spot, array $tagNames, array $tagCategories): void
    {
        $tagIds = [];
        $categoryMap = $this->normalizeTagCategories($tagCategories);

        foreach ($this->normalizeTagNames($tagNames) as $tagName) {
            $tag = $this->tags->findOrCreateWithCategory($tagName, $categoryMap[$tagName] ?? null);

            if ($tag !== null) {
                $tagIds[] = $tag->id;
            }
        }

        $spot->tags()->sync($tagIds);
    }

    // 同じタグ名が重複して送られても、pivot登録が重複しないよう正規化します。
    private function normalizeTagNames(array $tagNames): array
    {
        return array_values(array_unique(array_filter(array_map(
            fn ($tagName) => trim((string) $tagName),
            $tagNames,
        ))));
    }

    // タグ名とカテゴリの対応を検証済みカテゴリだけに絞ってMap化します。
    private function normalizeTagCategories(array $tagCategories): array
    {
        $categoryMap = [];

        foreach ($tagCategories as $tagName => $category) {
            $tagName = trim((string) $tagName);
            $category = trim((string) $category);

            if ($tagName !== '' && TagCategory::isValid($category)) {
                $categoryMap[$tagName] = $category;
            }
        }

        return $categoryMap;
    }

    // カテゴリ画像はファイル確定後にDB登録し、失敗時の削除対象として呼び出し元へ返します。
    private function attachCategoryImages(Spot $spot, array $categoryImages, array &$promotedImagePaths): void
    {
        $promotedImages = $this->images->promoteCategoryImages($categoryImages);
        $promotedImagePaths = array_merge($promotedImagePaths, array_column($promotedImages, 'image_path'));

        foreach ($promotedImages as $image) {
            SpotImage::create([
                'spot_id' => $spot->id,
                'image_path' => $image['image_path'],
                'category' => $image['category'],
            ]);
        }
    }
}
