<?php

namespace Database\Seeders;

use App\Models\Genre;
use App\Models\MenuItem;
use App\Models\Tag;
use Illuminate\Database\Seeder;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        $genres = [
            'カフェ' => ['キッズプレート', 'パンケーキ', 'スープセット'],
            '和食' => ['おにぎりセット', 'うどん', '定食'],
            'イタリアン' => ['ピザ', 'パスタ', 'リゾット'],
            '洋食' => ['ハンバーグ', 'オムライス', 'カレー'],
            'フードコート' => ['ラーメン', '丼もの', 'デザート'],
        ];

        foreach ($genres as $genreName => $menuItems) {
            $genre = Genre::firstOrCreate(['name' => $genreName]);

            foreach ($menuItems as $menuItem) {
                MenuItem::updateOrCreate(
                    ['genre_id' => $genre->id, 'name' => $menuItem],
                    []
                );
            }
        }

        foreach ($this->tags() as $tag) {
            Tag::updateOrCreate(
                ['name' => $tag['name']],
                [
                    'slug' => $tag['slug'],
                    'category' => $tag['category'],
                    'sort_order' => $tag['sort_order'],
                ]
            );
        }
    }

    private function tags(): array
    {
        return [
            ['name' => 'ベビーカーOK', 'slug' => 'stroller-ok', 'category' => '設備', 'sort_order' => 10],
            ['name' => '個室あり', 'slug' => 'private-room', 'category' => '設備', 'sort_order' => 20],
            ['name' => 'おむつ替えスペース', 'slug' => 'diaper-changing-space', 'category' => '設備', 'sort_order' => 30],
            ['name' => '授乳室あり', 'slug' => 'nursing-space', 'category' => '設備', 'sort_order' => 40],
            ['name' => 'キッズスペース', 'slug' => 'kids-space', 'category' => '設備', 'sort_order' => 50],
            ['name' => 'テーブル席', 'slug' => 'table-seat', 'category' => '席タイプ', 'sort_order' => 110],
            ['name' => 'ソファ席', 'slug' => 'sofa-seat', 'category' => '席タイプ', 'sort_order' => 120],
            ['name' => '座敷', 'slug' => 'tatami-seat', 'category' => '席タイプ', 'sort_order' => 130],
            ['name' => 'テラス席', 'slug' => 'terrace-seat', 'category' => '席タイプ', 'sort_order' => 140],
            ['name' => 'キッズチェア', 'slug' => 'kids-chair', 'category' => '子ども向け備品', 'sort_order' => 210],
            ['name' => '子ども用食器', 'slug' => 'kids-tableware', 'category' => '子ども向け備品', 'sort_order' => 220],
            ['name' => 'キッズメニュー', 'slug' => 'kids-menu', 'category' => '子ども向け備品', 'sort_order' => 230],
            ['name' => '離乳食持ち込みOK', 'slug' => 'baby-food-ok', 'category' => '子ども向け備品', 'sort_order' => 240],
            ['name' => '0歳', 'slug' => 'age-0', 'category' => '対象年齢', 'sort_order' => 310],
            ['name' => '1歳', 'slug' => 'age-1', 'category' => '対象年齢', 'sort_order' => 320],
            ['name' => '2歳', 'slug' => 'age-2', 'category' => '対象年齢', 'sort_order' => 330],
            ['name' => '3歳', 'slug' => 'age-3', 'category' => '対象年齢', 'sort_order' => 340],
            ['name' => '4歳', 'slug' => 'age-4', 'category' => '対象年齢', 'sort_order' => 350],
            ['name' => '5歳', 'slug' => 'age-5', 'category' => '対象年齢', 'sort_order' => 360],
            ['name' => '6歳', 'slug' => 'age-6', 'category' => '対象年齢', 'sort_order' => 370],
            ['name' => '小学校低学年', 'slug' => 'elementary-lower', 'category' => '対象年齢', 'sort_order' => 380],
            ['name' => '小学校中学年', 'slug' => 'elementary-middle', 'category' => '対象年齢', 'sort_order' => 390],
            ['name' => '小学校高学年', 'slug' => 'elementary-upper', 'category' => '対象年齢', 'sort_order' => 400],
            ['name' => 'モーニング', 'slug' => 'morning', 'category' => '利用シーン', 'sort_order' => 510],
            ['name' => 'ランチ', 'slug' => 'lunch', 'category' => '利用シーン', 'sort_order' => 520],
            ['name' => 'ディナー', 'slug' => 'dinner', 'category' => '利用シーン', 'sort_order' => 530],
        ];
    }
}