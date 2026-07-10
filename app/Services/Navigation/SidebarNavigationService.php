<?php

namespace App\Services\Navigation;

use App\Models\Genre;
use App\Models\Spot;
use App\Models\Tag;
use App\Support\RegionMap;
use App\Support\TagCategory;

/**
 * サイドバー用のナビゲーションデータを組み立てるサービスです。
 * ProviderやBladeにDB取得・住所パースの責務が散らばらないようにしています。
 */
class SidebarNavigationService
{
    public function __construct(private RegionMap $regions)
    {
    }

    public function data(): array
    {
        return [
            'sidebarAreas' => $this->areas(),
            // 投稿に使われているジャンルだけを表示し、空リンクを出さないようにしています。
            'sidebarGenres' => Genre::whereHas('spots')
                ->orderBy('name')
                ->get(),
            // サービス系タグも、実際にスポットへ紐づいているものだけ表示します。
            'sidebarServiceTags' => Tag::whereIn('category', TagCategory::serviceCategories())
                ->whereHas('spots')
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get(),
        ];
    }

    // 地方名は固定表示し、都道府県・市区町村は投稿があるものだけを子要素として出します。
    private function areas(): array
    {
        $spotsByPrefecture = [];

        Spot::query()
            ->select(['address', 'city'])
            ->whereNotNull('address')
            ->get()
            ->each(function (Spot $spot) use (&$spotsByPrefecture) {
                $prefecture = $this->prefectureFromAddress((string) $spot->address);

                if ($prefecture === null) {
                    return;
                }

                $city = trim((string) ($spot->city ?: $this->cityFromAddress((string) $spot->address, $prefecture)));
                $spotsByPrefecture[$prefecture] ??= [];

                if ($city !== '') {
                    $spotsByPrefecture[$prefecture][$city] = true;
                }
            });

        return collect($this->regions->prefectures())
            ->map(function (array $prefectures, string $region) use ($spotsByPrefecture) {
                $children = collect($prefectures)
                    ->filter(fn (string $prefecture) => isset($spotsByPrefecture[$prefecture]))
                    ->map(function (string $prefecture) use ($spotsByPrefecture) {
                        $cities = array_keys($spotsByPrefecture[$prefecture]);
                        sort($cities, SORT_NATURAL);

                        return [
                            'name' => $prefecture,
                            'cities' => $cities,
                        ];
                    })
                    ->values()
                    ->all();

                return [
                    'name' => $region,
                    'prefectures' => $children,
                ];
            })
            ->values()
            ->all();
    }

    // 住所文字列から都道府県を抜き出し、エリア階層の生成に使います。
    private function prefectureFromAddress(string $address): ?string
    {
        if (preg_match('/(北海道|東京都|大阪府|京都府|.{2,3}県)/u', $address, $matches) !== 1) {
            return null;
        }

        return $matches[1];
    }

    // cityカラムが空の古いデータでも、市区町村を住所から補完できるようにしています。
    private function cityFromAddress(string $address, string $prefecture): ?string
    {
        $afterPrefecture = trim(mb_substr($address, mb_strlen($prefecture)));

        if (preg_match('/^(.+?[市区町村])/u', $afterPrefecture, $matches) !== 1) {
            return null;
        }

        return $matches[1];
    }
}
