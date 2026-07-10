<?php

namespace Tests\Feature;

use App\Models\Genre;
use App\Models\Review;
use App\Models\ReviewImage;
use App\Models\Spot;
use App\Models\SpotImage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DeletionCleanupTest extends TestCase
{
    use RefreshDatabase;

    public function test_spot_delete_removes_main_category_and_hidden_review_images(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();
        $genre = Genre::create(['name' => 'カフェ']);
        $spot = Spot::create([
            'user_id' => $user->id,
            'genre_id' => $genre->id,
            'name' => '親子カフェ',
            'address' => '東京都世田谷区玉川1-14-1',
            'main_image_path' => 'images/main.jpg',
            'is_deleted' => false,
        ]);
        $review = Review::create([
            'user_id' => $user->id,
            'spot_id' => $spot->id,
            'rating' => 5,
            'comment' => '良かったです。',
        ]);
        $review->forceFill(['is_deleted' => true])->save();

        SpotImage::create([
            'spot_id' => $spot->id,
            'image_path' => 'images/category/food.jpg',
            'category' => '料理',
        ]);
        ReviewImage::create([
            'review_id' => $review->id,
            'image_path' => 'reviews/' . $review->id . '/meal.jpg',
        ]);

        Storage::disk('public')->put('images/main.jpg', 'main');
        Storage::disk('public')->put('images/category/food.jpg', 'food');
        Storage::disk('public')->put('reviews/' . $review->id . '/meal.jpg', 'review');

        $spot->delete();

        Storage::disk('public')->assertMissing('images/main.jpg');
        Storage::disk('public')->assertMissing('images/category/food.jpg');
        Storage::disk('public')->assertMissing('reviews/' . $review->id . '/meal.jpg');
        $this->assertDatabaseCount('spot_images', 0);
        $this->assertDatabaseCount('review_images', 0);
        $this->assertDatabaseCount('reviews', 0);
    }

    public function test_user_delete_also_cleans_hidden_spot_images(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();
        $genre = Genre::create(['name' => 'カフェ']);
        $spot = Spot::create([
            'user_id' => $user->id,
            'genre_id' => $genre->id,
            'name' => '非表示スポット',
            'address' => '東京都世田谷区玉川1-14-1',
            'main_image_path' => 'images/hidden-main.jpg',
            'is_deleted' => false,
        ]);
        $spot->forceFill(['is_deleted' => true])->save();
        SpotImage::create([
            'spot_id' => $spot->id,
            'image_path' => 'images/category/hidden-food.jpg',
            'category' => '料理',
        ]);

        Storage::disk('public')->put('images/hidden-main.jpg', 'main');
        Storage::disk('public')->put('images/category/hidden-food.jpg', 'food');

        $user->delete();

        Storage::disk('public')->assertMissing('images/hidden-main.jpg');
        Storage::disk('public')->assertMissing('images/category/hidden-food.jpg');
        $this->assertSame(0, Spot::withoutGlobalScope('not_deleted')->count());
        $this->assertDatabaseCount('spot_images', 0);
    }
}
