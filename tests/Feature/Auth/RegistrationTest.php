<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'name' => '山田 花子',
            'kana' => 'ヤマダハナコ',
            'email' => 'hanako@example.com',
            'tel' => '09012345678',
            'zip' => '1500001',
            'address' => '東京都渋谷区サンプル1-1-1',
            'password' => 'password',
            'password_confirmation' => 'password',
        ], $overrides);
    }

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertOk();
        $response->assertSee('Sign up');
    }

    public function test_registration_confirmation_screen_can_be_rendered_with_valid_input(): void
    {
        $response = $this->post('/register/confirm', $this->validPayload());

        $response->assertOk();
        $response->assertSee('Confirm');
        $response->assertSee('山田 花子');
        $response->assertSee('hanako@example.com');
    }

    public function test_registration_validation_errors_redirect_back_to_form(): void
    {
        $response = $this->from('/register')->post('/register/confirm', $this->validPayload([
            'email' => 'invalid-email',
            'zip' => '123',
        ]));

        $response->assertRedirect('/register');
        $response->assertSessionHasErrors(['email', 'zip']);
    }

    public function test_user_can_complete_registration_after_confirmation(): void
    {
        $response = $this->post('/register/complete', $this->validPayload());

        $user = User::where('email', 'hanako@example.com')->first();

        $this->assertNotNull($user);
        $this->assertSame('general', $user->user_type);
        $this->assertAuthenticatedAs($user);
        $response->assertRedirect(route('register.complete.view'));
    }
}
