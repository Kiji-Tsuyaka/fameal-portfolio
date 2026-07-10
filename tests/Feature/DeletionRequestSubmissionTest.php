<?php

namespace Tests\Feature;

use App\Mail\DeletionRequestSubmitted;
use App\Models\Genre;
use App\Models\Review;
use App\Models\Spot;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class DeletionRequestSubmissionTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_submit_deletion_request_for_owned_spot_and_notification_is_sent(): void
    {
        config(['mail.deletion_request_to' => 'admin@example.com']);
        Mail::fake();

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

        $response = $this->actingAs($user)->post(route('deletion.store'), [
            'type' => 'spot',
            'target_id' => $spot->id,
            'reason' => '重複投稿のため削除したいです。',
        ]);

        $response->assertRedirect(route('deletion.complete'));
        $this->assertDatabaseHas('deletion_requests', [
            'user_id' => $user->id,
            'spot_id' => $spot->id,
            'review_id' => null,
            'reason' => '重複投稿のため削除したいです。',
        ]);
        Mail::assertSent(DeletionRequestSubmitted::class, function (DeletionRequestSubmitted $mail) use ($spot) {
            return $mail->hasTo('admin@example.com')
                && $mail->deletionRequest->spot_id === $spot->id;
        });
    }

    public function test_user_cannot_submit_deletion_request_for_other_users_review(): void
    {
        Mail::fake();

        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $genre = Genre::create(['name' => 'カフェ']);
        $spot = Spot::create([
            'user_id' => $owner->id,
            'genre_id' => $genre->id,
            'name' => '親子カフェ',
            'address' => '東京都世田谷区玉川1-14-1',
            'city' => '世田谷区',
            'is_deleted' => false,
        ]);
        $review = Review::create([
            'user_id' => $owner->id,
            'spot_id' => $spot->id,
            'rating' => 5,
            'comment' => '良かったです。',
        ]);

        $response = $this->actingAs($otherUser)->post(route('deletion.store'), [
            'type' => 'review',
            'target_id' => $review->id,
            'reason' => '他人のレビュー削除依頼です。',
        ]);

        $response->assertSessionHasErrors('target_id');
        $this->assertDatabaseCount('deletion_requests', 0);
        Mail::assertNothingSent();
    }
}