<?php

namespace App\Services\Spot;

use App\Models\Genre;
use App\Models\Spot;
use App\Services\Tag\TagFormDataService;

/**
 * スポット投稿フォームに必要な選択肢と初期値を組み立てるサービスです。
 * 新規・編集・確認画面で同じデータ構造を使えるようにしています。
 */
class SpotFormDataService
{
    public function __construct(private TagFormDataService $tags)
    {
    }

    public function genres()
    {
        return Genre::all();
    }

    public function genreNameMap(): array
    {
        return Genre::pluck('name', 'id')
            ->mapWithKeys(fn ($name, $id) => [(string) $id => $name])
            ->toArray();
    }

    public function tagsByCategory()
    {
        return $this->tags->tagsByCategory();
    }

    public function tagGroups(): array
    {
        return $this->tags->tagGroups();
    }

    public function groupedTags(array $tagNames, array $tagCategories = []): array
    {
        return $this->tags->groupedSelectedTags($tagNames, $tagCategories);
    }

    public function customizableTagCategories(): array
    {
        return $this->tags->customizableCategories();
    }

    public function emptyInput(): array
    {
        return [
            'payment_methods' => old('payment_methods', []),
            'tags' => old('tags', []),
            'latitude' => old('latitude', ''),
            'longitude' => old('longitude', ''),
        ];
    }

    // 編集画面ではEloquentモデルをフォームが扱いやすい配列へ変換します。
    public function inputFromSpot(Spot $spot): array
    {
        return [
            'name' => $spot->name,
            'address' => $spot->address,
            'tel' => $spot->tel,
            'access' => $spot->access,
            'open_hours' => $spot->open_hours,
            'holidays' => $spot->holidays,
            'parking' => $spot->parking,
            'website' => $spot->website,
            'instagram' => $spot->instagram,
            'latitude' => $spot->latitude,
            'longitude' => $spot->longitude,
            'genre_id' => $spot->genre_id,
            'available_times' => $spot->available_times ?? [],
            'payment_methods' => $spot->payment_methods ?? [],
            'tags' => $spot->tags->pluck('name')->toArray(),
            'menu_items' => $spot->menu_items ?? [],
            'main_image_path' => $spot->main_image_path,
        ];
    }

    // 確認画面で受け取ったジャンル値を、保存時に使えるIDへ正規化します。
    public function normalizeGenreId(string $genreId): ?int
    {
        if ($genreId === '0') {
            return null;
        }

        if (str_starts_with($genreId, 'custom_')) {
            $genreName = trim(substr($genreId, 7));
            $genre = Genre::firstOrCreate(['name' => $genreName]);

            return (int) $genre->id;
        }

        return (int) $genreId;
    }
}
