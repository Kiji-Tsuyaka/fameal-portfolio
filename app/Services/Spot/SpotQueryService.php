<?php

namespace App\Services\Spot;

use App\Models\Spot;
use App\Models\Tag;
use App\Support\RegionMap;
use App\Support\TagCategory;

/**
 * スポット一覧・検索・カテゴリ絞り込みのクエリを集約するサービスです。
 * Controllerにwhere条件が増え続けないよう、一覧系の条件分岐をここに閉じ込めています。
 */
class SpotQueryService
{
    private const RELATIONS = ['tags', 'genre', 'favorites', 'reviews'];

    public function __construct(private RegionMap $regions)
    {
    }

    public function latest(int $perPage = 10)
    {
        return $this->baseQuery()->latest()->paginate($perPage);
    }

    public function top(int $limit = 10)
    {
        return $this->baseQuery()->latest()->take($limit)->get();
    }

    public function favoriteRanking(int $perPage = 10)
    {
        return $this->baseQuery()
            ->withCount('favorites')
            ->orderBy('favorites_count', 'desc')
            ->paginate($perPage);
    }

    // 複数ワードはOR検索にし、店名・住所・タグ・ジャンルなど横断的に探せるようにしています。
    public function search(?string $keyword, int $perPage = 10)
    {
        $query = $this->baseQuery();
        $keywords = $this->searchKeywords($keyword);

        if ($keywords !== []) {
            $query->where(function ($query) use ($keywords) {
                foreach ($keywords as $word) {
                    $like = $this->likeKeyword($word);

                    $query->orWhere(function ($query) use ($like) {
                        $query->where('name', 'like', $like)
                            ->orWhere('description', 'like', $like)
                            ->orWhere('address', 'like', $like)
                            ->orWhere('access', 'like', $like)
                            ->orWhere('open_hours', 'like', $like)
                            ->orWhere('menu_items', 'like', $like)
                            ->orWhere('available_times', 'like', $like)
                            ->orWhereHas('tags', function ($query) use ($like) {
                                $query->where('name', 'like', $like)
                                    ->orWhere('category', 'like', $like);
                            })
                            ->orWhereHas('genre', function ($query) use ($like) {
                                $query->where('name', 'like', $like);
                            });
                    });
                }
            });
        }

        return $query->paginate($perPage);
    }

    public function byTime(string $time, int $perPage = 10)
    {
        return $this->baseQuery()
            ->where('available_times', 'LIKE', "%{$time}%")
            ->latest()
            ->paginate($perPage);
    }

    public function byGenre(string $genre, int $perPage = 10)
    {
        return $this->baseQuery()
            ->whereHas('genre', fn ($query) => $query->where('name', $genre))
            ->latest()
            ->paginate($perPage);
    }

    public function byMenu(string $genre, string $menu, int $perPage = 10)
    {
        return $this->baseQuery()
            ->whereHas('genre', fn ($query) => $query->where('name', $genre))
            ->where('menu_items', 'LIKE', "%{$menu}%")
            ->latest()
            ->paginate($perPage);
    }

    public function byAge(string $ageGroup, int $perPage = 10)
    {
        $tagNames = $this->ageTagMap()[$ageGroup] ?? [];

        return $this->baseQuery()
            ->whereHas('tags', function ($query) use ($tagNames) {
                $query->where('category', TagCategory::AGE)
                    ->whereIn('name', $tagNames);
            })
            ->latest()
            ->paginate($perPage);
    }

    public function byService(string $category, int $perPage = 10)
    {
        return $this->baseQuery()
            ->whereHas('tags', function ($query) use ($category) {
                $query->where('name', $category)
                    ->whereIn('category', TagCategory::serviceCategories());
            })
            ->latest()
            ->paginate($perPage);
    }

    // 地方名なら配下の都道府県すべて、都道府県・市区町村ならその文字列で住所検索します。
    public function byArea(string $area, int $perPage = 10)
    {
        $query = $this->baseQuery();
        $prefectures = $this->regions->forArea($area);

        $query->where(function ($query) use ($prefectures) {
            foreach ($prefectures as $prefecture) {
                $query->orWhere('address', 'LIKE', "%{$prefecture}%");
            }
        });

        return $query->latest()->paginate($perPage);
    }

    public function byCategorySlug(string $slug, int $perPage = 10)
    {
        $tag = Tag::where('name', rawurldecode($slug))->firstOrFail();

        return $this->baseQuery()
            ->whereHas('tags', fn ($query) => $query->whereKey($tag->id))
            ->latest()
            ->paginate($perPage);
    }

    private function searchKeywords(?string $keyword): array
    {
        if (!filled($keyword)) {
            return [];
        }

        $words = preg_split('/[\s　]+/u', trim($keyword)) ?: [];

        return array_values(array_unique(array_filter($words, fn ($word) => $word !== '')));
    }

    // LIKE検索で%や_がワイルドカードとして暴れないようエスケープします。
    private function likeKeyword(string $keyword): string
    {
        return '%' . addcslashes($keyword, '%_\\') . '%';
    }

    private function baseQuery()
    {
        return Spot::with(self::RELATIONS);
    }

    private function ageTagMap(): array
    {
        return [
            '0～3歳' => ['0歳', '1歳', '2歳', '3歳'],
            '4～6歳' => ['4歳', '5歳', '6歳'],
            '小学校低学年' => ['小学校低学年'],
            '小学校中学年' => ['小学校中学年'],
            '小学校高学年' => ['小学校高学年'],
        ];
    }
}
