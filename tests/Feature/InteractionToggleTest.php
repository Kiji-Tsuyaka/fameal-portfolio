<?php

namespace Tests\Feature;

use App\Models\Genre;
use App\Models\Review;
use App\Models\Spot;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InteractionToggleTest extends TestCase
{
    use RefreshDatabase;

    public function test_favorite_toggle_is_idempotent_for_existing_favorite(): void
    {
        $user = User::factory()->create();
        $spot = $this->createSpot($user);

        $this->actingAs($user)
            ->postJson(route('favorites.toggle.ajax', $spot->id))
            ->assertOk()
            ->assertJson([
                'favorited' => true,
                'favoritesCount' => 1,
            ]);

        $this->actingAs($user)
            ->postJson(route('favorites.toggle.ajax', $spot->id))
            ->assertOk()
            ->assertJson([
                'favorited' => false,
                'favoritesCount' => 0,
            ]);
    }

    public function test_review_like_toggle_is_idempotent_for_existing_like(): void
    {
        $user = User::factory()->create();
        $spot = $this->createSpot($user);
        $review = Review::create([
            'user_id' => $user->id,
            'spot_id' => $spot->id,
            'rating' => 5,
            'comment' => '良かったです。',
        ]);

        $this->actingAs($user)
            ->postJson(route('review.like.ajax', $review))
            ->assertOk()
            ->assertJson([
                'liked' => true,
                'likeCount' => 1,
            ]);

        $this->actingAs($user)
            ->postJson(route('review.like.ajax', $review))
            ->assertOk()
            ->assertJson([
                'liked' => false,
                'likeCount' => 0,
            ]);
    }

    private function createSpot(User $user): Spot
    {
        $genre = Genre::create(['name' => 'カフェ']);

        return Spot::create([
            'user_id' => $user->id,
            'genre_id' => $genre->id,
            'name' => '親子カフェ',
            'address' => '東京都世田谷区玉川1-14-1',
            'is_deleted' => false,
        ]);
    }
}
