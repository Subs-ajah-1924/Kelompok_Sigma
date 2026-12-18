<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withSession(['login_captcha' => 'ABCDE']);
    }

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
    }

    public function test_users_can_authenticate_using_the_login_screen(): void
    {
        $user = User::factory()->create();

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
            'captcha' => 'ABCDE',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));
    }

    public function test_users_can_not_authenticate_with_invalid_password(): void
    {
        $user = User::factory()->create();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
            'captcha' => 'ABCDE',
        ]);

        $this->assertGuest();
    }

    public function test_login_does_not_reveal_whether_email_is_registered(): void
    {
        $user = User::factory()->create();

        $wrongPassword = $this->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
            'captcha' => 'ABCDE',
        ]);

        $unknownEmail = $this->post('/login', [
            'email' => 'tidak-terdaftar@example.com',
            'password' => 'wrong-password',
            'captcha' => 'ABCDE',
        ]);

        $wrongPassword->assertSessionHasErrors(['email' => 'Email atau password salah.']);
        $unknownEmail->assertSessionHasErrors(['email' => 'Email atau password salah.']);
        $this->assertGuest();
    }

    public function test_unknown_email_attempts_are_rate_limited(): void
    {
        for ($attempt = 1; $attempt <= 5; $attempt++) {
            $this->post('/login', [
                'email' => 'tidak-terdaftar@example.com',
                'password' => 'wrong-password',
                'captcha' => 'ABCDE',
            ])->assertSessionHasErrors(['email' => 'Email atau password salah.']);
        }

        $response = $this->post('/login', [
            'email' => 'tidak-terdaftar@example.com',
            'password' => 'wrong-password',
            'captcha' => 'ABCDE',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertStringContainsString(
            'Too many login attempts',
            session('errors')->first('email')
        );
    }

    public function test_users_can_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect('/');
    }

    public function test_unverified_users_cannot_login(): void
    {
        $user = User::factory()->unverified()->create();

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
            'captcha' => 'ABCDE',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->assertSame($user->id, session('otp_user_id'));
    }

    public function test_users_can_authenticate_with_uppercase_and_trimmed_email(): void
    {
        $user = User::factory()->create([
            'email' => 'mahasiswa@example.com',
        ]);

        $response = $this->post('/login', [
            'email' => '  Mahasiswa@Example.COM  ',
            'password' => 'password',
            'captcha' => 'ABCDE',
        ]);

        $this->assertAuthenticatedAs($user);
        $response->assertRedirect(route('dashboard', absolute: false));
    }

    public function test_user_otp_code_is_hidden_from_serialization(): void
    {
        $user = User::factory()->unverified()->create([
            'otp_code' => 'hashed-otp-value',
        ]);

        $this->assertArrayNotHasKey('otp_code', $user->toArray());
    }
}
