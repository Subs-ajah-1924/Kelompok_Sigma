<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Socialite\Contracts\Provider;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;
use Mockery;
use Tests\TestCase;

class GoogleAuthTest extends TestCase
{
    use RefreshDatabase;

    private function configureGoogleCredentials(): void
    {
        config([
            'services.google.client_id' => 'test-client-id',
            'services.google.client_secret' => 'test-client-secret',
            'services.google.redirect' => 'https://taskuy.my.id/auth/google/callback',
        ]);
    }

    private function mockSocialiteUser(SocialiteUser $socialiteUser): void
    {
        $provider = Mockery::mock(Provider::class);
        $provider->shouldReceive('user')->once()->andReturn($socialiteUser);

        Socialite::shouldReceive('driver')
            ->with('google')
            ->once()
            ->andReturn($provider);
    }

    public function test_google_redirect_fails_gracefully_when_not_configured(): void
    {
        config([
            'services.google.client_id' => null,
            'services.google.client_secret' => null,
        ]);

        $response = $this->get(route('auth.google.redirect'));

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('email');
    }

    public function test_google_redirect_sends_guest_to_google_oauth(): void
    {
        $this->configureGoogleCredentials();

        $provider = Mockery::mock(Provider::class);
        $provider->shouldReceive('redirect')
            ->once()
            ->andReturn(redirect('https://accounts.google.com/o/oauth2/auth'));

        Socialite::shouldReceive('driver')
            ->with('google')
            ->once()
            ->andReturn($provider);

        $response = $this->get(route('auth.google.redirect'));

        $response->assertRedirect('https://accounts.google.com/o/oauth2/auth');
    }

    public function test_google_callback_registers_and_logs_in_new_verified_user(): void
    {
        $this->configureGoogleCredentials();

        $socialiteUser = new SocialiteUser;
        $socialiteUser->id = 'google-uid-123';
        $socialiteUser->name = 'Budi Santoso';
        $socialiteUser->email = 'Budi.Santoso@Gmail.com';
        $socialiteUser->avatar = 'https://lh3.googleusercontent.com/a/avatar123';
        $socialiteUser->user = ['email_verified' => true];

        $this->mockSocialiteUser($socialiteUser);
        $this->withSession(['google_auth_intent' => 'register']);

        $response = $this->get(route('auth.google.callback'));

        $response->assertRedirect(route('otp.show'));
        $this->assertGuest();

        $user = User::where('email', 'budi.santoso@gmail.com')->first();
        $this->assertNotNull($user);
        $this->assertSame('google-uid-123', $user->google_id);
        $this->assertSame('Budi Santoso', $user->name);
        $this->assertSame('https://lh3.googleusercontent.com/a/avatar123', $user->avatar);
        $this->assertFalse($user->is_verified);
        $this->assertNotNull($user->email_verified_at);
    }

    public function test_google_callback_resends_otp_for_pending_account_from_registration(): void
    {
        $this->configureGoogleCredentials();
        $user = User::factory()->create([
            'email' => 'pending-register@gmail.com',
            'google_id' => 'pending-register-google-id',
            'is_verified' => false,
            'otp_code' => null,
        ]);

        $socialiteUser = new SocialiteUser;
        $socialiteUser->id = $user->google_id;
        $socialiteUser->email = $user->email;
        $socialiteUser->user = ['email_verified' => true];
        $this->mockSocialiteUser($socialiteUser);
        $this->withSession(['google_auth_intent' => 'register']);

        $response = $this->get(route('auth.google.callback'));

        $response->assertRedirect(route('otp.show'));
        $this->assertSame($user->id, session('otp_user_id'));
    }

    public function test_google_callback_rejects_google_account_with_incomplete_registration(): void
    {
        $this->configureGoogleCredentials();
        $user = User::factory()->create(['email' => 'pending@gmail.com', 'is_verified' => false]);

        $socialiteUser = new SocialiteUser;
        $socialiteUser->id = 'pending-google-id';
        $socialiteUser->email = $user->email;
        $socialiteUser->user = ['email_verified' => true];
        $this->mockSocialiteUser($socialiteUser);

        $response = $this->get(route('auth.google.callback'));

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_google_callback_links_existing_user_by_email_and_verifies_them(): void
    {
        $this->configureGoogleCredentials();

        $existing = User::factory()->unverified()->create([
            'email' => 'existing@gmail.com',
            'google_id' => null,
            'avatar' => null,
            'is_verified' => true,
        ]);

        $socialiteUser = new SocialiteUser;
        $socialiteUser->id = 'google-uid-456';
        $socialiteUser->name = 'Existing User';
        $socialiteUser->email = 'existing@gmail.com';
        $socialiteUser->avatar = 'https://lh3.googleusercontent.com/a/existing';
        $socialiteUser->user = ['email_verified' => true];

        $this->mockSocialiteUser($socialiteUser);

        $response = $this->get(route('auth.google.callback'));

        $response->assertRedirect(route('dashboard', absolute: false));
        $this->assertAuthenticatedAs($existing);

        $existing->refresh();
        $this->assertSame('google-uid-456', $existing->google_id);
        $this->assertTrue($existing->is_verified);
        $this->assertSame('https://lh3.googleusercontent.com/a/existing', $existing->avatar);
    }

    public function test_google_callback_rejects_unverified_google_email(): void
    {
        $this->configureGoogleCredentials();

        $socialiteUser = new SocialiteUser;
        $socialiteUser->id = 'google-uid-789';
        $socialiteUser->name = 'Unverified';
        $socialiteUser->email = 'unverified@gmail.com';
        $socialiteUser->user = ['email_verified' => false];

        $this->mockSocialiteUser($socialiteUser);

        $response = $this->get(route('auth.google.callback'));

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['email' => 'unverified@gmail.com']);
    }

    public function test_google_callback_handles_oauth_exception_gracefully(): void
    {
        $this->configureGoogleCredentials();

        $provider = Mockery::mock(Provider::class);
        $provider->shouldReceive('user')->once()->andThrow(new \RuntimeException('OAuth cancelled'));

        Socialite::shouldReceive('driver')
            ->with('google')
            ->once()
            ->andReturn($provider);

        $response = $this->get(route('auth.google.callback'));

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_user_avatar_url_supports_external_and_local_avatars(): void
    {
        $googleUser = User::factory()->make(['avatar' => 'https://lh3.googleusercontent.com/a/test']);
        $localUser = User::factory()->make(['avatar' => 'avatars/local.jpg']);
        $emptyUser = User::factory()->make(['avatar' => null]);

        $this->assertSame('https://lh3.googleusercontent.com/a/test', $googleUser->avatarUrl());
        $this->assertSame(asset('storage/avatars/local.jpg'), $localUser->avatarUrl());
        $this->assertNull($emptyUser->avatarUrl());
    }
}
