<?php

namespace Database\Seeders;

use App\Models\Favorite;
use App\Models\Genre;
use App\Models\Review;
use App\Models\ReviewImage;
use App\Models\Spot;
use App\Models\SpotImage;
use App\Models\SpotMenuItem;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $imagePaths = $this->seedDemoImages();

        DB::transaction(function () use ($imagePaths): void {
            $admin = User::updateOrCreate(
                ['email' => 'admin-demo@example.com'],
                [
                    'name' => 'Demo Admin',
                    'kana' => 'Demo Admin',
                    'password' => Hash::make('password'),
                    'tel' => '0312345678',
                    'zip' => '1000001',
                    'address' => '東京都千代田区千代田1-1',
                    'user_type' => 'admin',
                    'is_deleted' => false,
                ]
            );

            $demoUser = User::updateOrCreate(
                ['email' => 'demo@example.com'],
                [
                    'name' => '佐藤 あかり',
                    'kana' => 'サトウ アカリ',
                    'password' => Hash::make('password'),
                    'tel' => '09011112222',
                    'zip' => '1350061',
                    'address' => '東京都江東区豊洲2-2-1 アーバンドックららぽーと豊洲3 1F',
                    'user_type' => 'general',
                    'is_deleted' => false,
                ]
            );

            $reviewer = User::updateOrCreate(
                ['email' => 'reviewer@example.com'],
                [
                    'name' => '中村 はる',
                    'kana' => 'ナカムラ ハル',
                    'password' => Hash::make('password'),
                    'tel' => '09033334444',
                    'zip' => '2200012',
                    'address' => '神奈川県横浜市西区高島2-16-1 ルミネ横浜7F',
                    'user_type' => 'general',
                    'is_deleted' => false,
                ]
            );

            $spots = $this->createSpots($admin, $imagePaths);
            $this->createReviewsAndFavorites($spots, $demoUser, $reviewer);
        });
    }

    private function seedDemoImages(): array
    {
        $imageFiles = [
            'main' => [
                'top_image_1.jpg',
                'top_image_2.jpg',
                'top_image_3.jpg',
                'top_image_4.jpg',
            ],
            'detail' => [
                [
                    '外観' => 'top_image_1.jpg',
                    '料理' => 'spot_futako_food.jpg',
                    '店内' => 'spot_futako_interior.jpg',
                    '設備' => 'spot_futako_facility.jpg',
                ],
                [
                    '外観' => 'top_image_2.jpg',
                    '料理' => 'spot_toyosu_food.jpg',
                    '店内' => 'spot_toyosu_interior.jpg',
                    '設備' => 'spot_toyosu_facility.jpg',
                ],
                [
                    '外観' => 'top_image_3.jpg',
                    '料理' => 'spot_yokohama_food.jpg',
                    '店内' => 'spot_yokohama_interior.jpg',
                    '設備' => 'spot_yokohama_facility.jpg',
                ],
                [
                    '外観' => 'top_image_4.jpg',
                    '料理' => 'spot_laketown_food.jpg',
                    '店内' => 'spot_laketown_interior.jpg',
                    '設備' => 'spot_laketown_facility.jpg',
                ],
            ],
        ];
        $paths = [
            'main' => [],
            'detail' => [],
        ];

        foreach ($imageFiles['main'] as $filename) {
            $paths['main'][] = $this->copyDemoImage($filename);
        }

        foreach ($imageFiles['detail'] as $spotImages) {
            $paths['detail'][] = collect($spotImages)
                ->map(fn (string $filename): string => $this->copyDemoImage($filename))
                ->all();
        }

        return $paths;
    }

    private function copyDemoImage(string $filename): string
    {
        $source = public_path("img/{$filename}");
        $target = "seed/spots/{$filename}";

        if (is_file($source)) {
            Storage::disk('public')->put($target, file_get_contents($source));
        }

        return $target;
    }

    private function createSpots(User $owner, array $imagePaths): array
    {
        $spotData = [
            [
                'name' => '100本のスプーン FUTAKOTAMAGAWA',
                'description' => '二子玉川ライズ S.C. テラスマーケットのファミリーレストランです。ハーフサイズの料理や離乳食サービスがあり、親子で使いやすいお店です。',
                'address' => '東京都世田谷区玉川1-14-1 二子玉川ライズ S.C. テラスマーケット2F',
                'city' => '世田谷区',
                'latitude' => 35.6118,
                'longitude' => 139.6270,
                'tel' => '03-6432-7033',
                'access' => '東急田園都市線・大井町線「二子玉川駅」から徒歩約5分',
                'parking' => '施設駐車場あり',
                'website' => 'https://100spoons.com/futakotamagawa/',
                'instagram' => null,
                'open_hours' => '10:30-21:00',
                'holidays' => '施設休館日に準ずる',
                'available_times' => ['モーニング', 'ランチ'],
                'payment_methods' => ['現金', 'クレジットカード', 'QRコード決済'],
                'menu_items' => ['キッズプレート', 'パンケーキ'],
                'genre' => 'カフェ',
                'image_index' => 0,
                'tags' => ['ベビーカーOK', 'おむつ替えスペース', '授乳室あり', 'キッズチェア', 'キッズメニュー', '0歳', '1歳', '2歳', 'ランチ'],
            ],
            [
                'name' => '100本のスプーン TOYOSU',
                'description' => 'アーバンドック ららぽーと豊洲3のファミリーレストランです。個室や小上がり席など、子ども連れで使いやすい席を想定したデモデータです。',
                'address' => '東京都江東区豊洲2-2-1 アーバンドックららぽーと豊洲3 1F',
                'city' => '江東区',
                'latitude' => 35.6555,
                'longitude' => 139.7925,
                'tel' => '0570-077-732',
                'access' => '東京メトロ有楽町線「豊洲駅」2番出口すぐ',
                'parking' => '施設駐車場あり',
                'website' => 'https://100spoons.com/toyosu/',
                'instagram' => null,
                'open_hours' => '11:00-21:00',
                'holidays' => '施設休館日に準ずる',
                'available_times' => ['ランチ', 'ディナー'],
                'payment_methods' => ['現金', 'クレジットカード'],
                'menu_items' => ['ハンバーグ', 'キッズプレート'],
                'genre' => '洋食',
                'image_index' => 1,
                'tags' => ['個室あり', '座敷', 'キッズチェア', '離乳食持ち込みOK', '2歳', '3歳', 'ランチ', 'ディナー'],
            ],
            [
                'name' => 'ラ・メゾン アンソレイユターブル ルミネ横浜店',
                'description' => 'ルミネ横浜のカフェレストランです。フルーツタルトと季節の食事メニューがあり、キッズメニュー・チャイルドチェア対応のデモスポットです。',
                'address' => '神奈川県横浜市西区高島2-16-1 ルミネ横浜7F',
                'city' => '横浜市西区',
                'latitude' => 35.4658,
                'longitude' => 139.6223,
                'tel' => '045-440-5065',
                'access' => 'JR・京急線「横浜駅」直結',
                'parking' => '施設駐車場あり',
                'website' => 'https://www.lumine.ne.jp/yokohama/floorguide/detail/?scd=001375',
                'instagram' => null,
                'open_hours' => '11:00-22:30',
                'holidays' => '施設休館日に準ずる',
                'available_times' => ['ランチ', 'ディナー'],
                'payment_methods' => ['現金', 'クレジットカード', '交通系IC'],
                'menu_items' => ['パスタ', 'デザート'],
                'genre' => '洋食',
                'image_index' => 2,
                'tags' => ['ベビーカーOK', 'キッズスペース', 'ソファ席', 'キッズメニュー', '子ども用食器', '3歳', '4歳', '5歳', 'ディナー'],
            ],
            [
                'name' => 'デモピッツァ レイクタウン',
                'description' => 'イオンレイクタウンmoriの実在住所を使ったデモ店舗です。広い席とシェアしやすいメニューがあるイタリアンを想定しています。',
                'address' => '埼玉県越谷市レイクタウン3丁目1番地1',
                'city' => '越谷市',
                'latitude' => 35.8779,
                'longitude' => 139.8222,
                'tel' => '048-930-7300',
                'access' => 'JR武蔵野線「越谷レイクタウン駅」から徒歩圏内',
                'parking' => '施設駐車場あり',
                'website' => 'https://www.aeon-laketown.jp/mori/access/',
                'instagram' => null,
                'open_hours' => '11:00-22:00',
                'holidays' => '施設休館日に準ずる',
                'available_times' => ['ランチ', 'ディナー'],
                'payment_methods' => ['現金', 'クレジットカード', 'QRコード決済'],
                'menu_items' => ['ピザ', 'パスタ'],
                'genre' => 'イタリアン',
                'image_index' => 3,
                'tags' => ['ベビーカーOK', 'テーブル席', 'キッズチェア', 'キッズメニュー', '4歳', '5歳', '6歳', 'ランチ'],
            ],
        ];

        $spots = [];

        foreach ($spotData as $data) {
            $genre = Genre::where('name', $data['genre'])->firstOrFail();
            $tagIds = Tag::whereIn('name', $data['tags'])->pluck('id');
            $imagePath = $imagePaths['main'][$data['image_index']] ?? null;

            $spot = Spot::withoutGlobalScopes()->updateOrCreate(
                ['name' => $data['name']],
                [
                    'user_id' => $owner->id,
                    'description' => $data['description'],
                    'address' => $data['address'],
                    'city' => $data['city'],
                    'latitude' => $data['latitude'],
                    'longitude' => $data['longitude'],
                    'tel' => $data['tel'],
                    'access' => $data['access'],
                    'parking' => $data['parking'],
                    'website' => $data['website'],
                    'instagram' => $data['instagram'],
                    'open_hours' => $data['open_hours'],
                    'holidays' => $data['holidays'],
                    'available_times' => $data['available_times'],
                    'payment_methods' => $data['payment_methods'],
                    'menu_items' => $data['menu_items'],
                    'main_image_path' => $imagePath,
                    'genre_id' => $genre->id,
                    'is_deleted' => false,
                ]
            );

            $spot->tags()->sync($tagIds);

            foreach ($data['menu_items'] as $menuItem) {
                SpotMenuItem::updateOrCreate(
                    ['spot_id' => $spot->id, 'name' => $menuItem],
                    []
                );
            }

            foreach ($this->spotImagesFor($imagePaths, (int) $data['image_index']) as $category => $path) {
                SpotImage::updateOrCreate(
                    ['spot_id' => $spot->id, 'image_path' => $path],
                    ['category' => $category, 'is_deleted' => false]
                );
            }

            $spots[] = $spot;
        }

        return $spots;
    }

    private function spotImagesFor(array $imagePaths, int $mainIndex): array
    {
        return $imagePaths['detail'][$mainIndex] ?? [];
    }

    private function createReviewsAndFavorites(array $spots, User $demoUser, User $reviewer): void
    {
        foreach ($spots as $index => $spot) {
            $demoReviewDate = Carbon::create(2025, 6, 5 + ($index * 4), 12, 30, 0);
            $reviewerReviewDate = $demoReviewDate->copy()->addDays(1)->setTime(15, 10);
            $review = Review::updateOrCreate(
                ['user_id' => $demoUser->id, 'spot_id' => $spot->id],
                [
                    'rating' => 5 - ($index % 2),
                    'comment' => $this->reviewComments()[$index],
                    'created_at' => $demoReviewDate,
                    'updated_at' => $demoReviewDate,
                ]
            );

            $foodImagePath = $spot->images()->where('category', '料理')->value('image_path');

            if ($foodImagePath) {
                ReviewImage::updateOrCreate([
                    'review_id' => $review->id,
                    'image_path' => $foodImagePath,
                ]);
            }

            if ($index < 3) {
                $reviewerReview = Review::updateOrCreate(
                    ['user_id' => $reviewer->id, 'spot_id' => $spot->id],
                    [
                        'rating' => 4,
                        'comment' => '子ども用の設備がまとまっていて、初めてでも使いやすいお店でした。',
                        'created_at' => $reviewerReviewDate,
                        'updated_at' => $reviewerReviewDate,
                    ]
                );

                if ($foodImagePath) {
                    ReviewImage::updateOrCreate([
                        'review_id' => $reviewerReview->id,
                        'image_path' => $foodImagePath,
                    ]);
                }
            }

            if ($index !== 1) {
                Favorite::firstOrCreate([
                    'user_id' => $demoUser->id,
                    'spot_id' => $spot->id,
                ]);
            }

            if ($index < 2) {
                Favorite::firstOrCreate([
                    'user_id' => $reviewer->id,
                    'spot_id' => $spot->id,
                ]);

                DB::table('review_likes')->updateOrInsert([
                    'user_id' => $reviewer->id,
                    'review_id' => $review->id,
                ]);
            }
        }
    }

    private function reviewComments(): array
    {
        return [
            '駅から近く、ベビーカーのまま入りやすかったです。おむつ替えスペースも近くて助かりました。',
            '子ども用のうどんがあり、取り分けもしやすかったです。休日は少し混むので早めの時間が安心です。',
            'ソファ席でゆっくりできました。キッズメニューの量もちょうどよく、親子ランチに使いやすいです。',
            '駐車場が広く、買い物ついでに寄りやすいです。ピザをシェアできるので家族で楽しめました。',
        ];
    }
}