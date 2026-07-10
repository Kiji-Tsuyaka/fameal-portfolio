<?php

namespace Tests\Feature;

use App\Models\Genre;
use App\Models\Review;
use App\Models\Spot;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ReviewSubmissionTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_submit_review_with_images(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();
        $genre = Genre::create(['name' => 'カフェ']);
        $spot = Spot::create([
            'user_id' => $user->id,
            'genre_id' => $genre->id,
            'name' => '親子カフェ',
            'address' => '東京都世田谷区玉川1-14-1',
            'city' => '世田谷区',
            'is_deleted' => false,
        ]);

        $response = $this->actingAs($user)->post(route('review.store'), [
            'spot_id' => $spot->id,
            'rating' => 5,
            'comment' => '子連れでもゆっくり過ごせました。',
            'images' => [UploadedFile::fake()->createWithContent('meal.png', base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/p9sAAAAASUVORK5CYII='))],
        ]);

        $response->assertOk();
        $response->assertViewIs('reviews.complete');
        $response->assertViewHas('spot', fn (Spot $viewSpot) => $viewSpot->is($spot));

        $review = Review::with('images')->firstOrFail();
        $this->assertSame($user->id, $review->user_id);
        $this->assertSame($spot->id, $review->spot_id);
        $this->assertSame(5, $review->rating);
        $this->assertSame('子連れでもゆっくり過ごせました。', $review->comment);
        $this->assertCount(1, $review->images);

        Storage::disk('public')->assertExists($review->images->first()->image_path);
    }

    public function test_guest_cannot_submit_review(): void
    {
        $user = User::factory()->create();
        $genre = Genre::create(['name' => 'カフェ']);
        $spot = Spot::create([
            'user_id' => $user->id,
            'genre_id' => $genre->id,
            'name' => '親子カフェ',
            'address' => '東京都世田谷区玉川1-14-1',
            'city' => '世田谷区',
            'is_deleted' => false,
        ]);

        $response = $this->post(route('review.store'), [
            'spot_id' => $spot->id,
            'rating' => 5,
            'comment' => '未ログインの投稿です。',
        ]);

        $response->assertRedirect(route('login'));
        $this->assertDatabaseCount('reviews', 0);
    }
}