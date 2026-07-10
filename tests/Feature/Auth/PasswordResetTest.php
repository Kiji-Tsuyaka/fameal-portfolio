<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_manual_reset_screen_is_hidden_when_feature_is_disabled(): void
    {
        config(['features.password_reset' => false]);

        $response = $this->get('/password/manual-reset');

        $response->assertNotFound();
    }

    public function test_manual_reset_request_is_rejected_when_feature_is_disabled(): void
    {
        config(['features.password_reset' => false]);
        Notification::fake();

        $user = User::factory()->create();

        $response = $this->post('/password/manual-reset', [
            'email' => $user->email,
        ]);

        $response->assertNotFound();
        Notification::assertNothingSent();
    }

    public function test_manual_reset_validation_is_not_exposed_when_feature_is_disabled(): void
    {
        config(['features.password_reset' => false]);
        Notification::fake();

        $response = $this->post('/password/manual-reset', [
            'email' => 'not-an-email',
        ]);

        $response->assertNotFound();
        Notification::assertNothingSent();
    }
}