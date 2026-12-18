<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class OtpTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_verify_valid_otp(): void
    {
        Mail::fake();

        $user = User::factory()->unverified()->create();
        $otp = '123456';
        $user->update([
            'otp_code' => Hash::make($otp),
            'otp_expires_at' => now()->addMinutes(10),
        ]);

        $response = $this->withSession(['otp_user_id' => $user->id])
            ->post(route('otp.verify'), ['otp' => $otp]);

        $response->assertRedirect(route('auth.google.password'));
        $this->assertGuest();
        $this->assertSame($user->id, session('password_setup_user_id'));
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'is_verified' => true,
            'otp_code' => null,
            'otp_expires_at' => null,
        ]);
    }

    public function test_invalid_otp_increments_attempts(): void
    {
        $user = User::factory()->unverified()->create([
            'otp_code' => Hash::make('123456'),
            'otp_expires_at' => now()->addMinutes(10),
        ]);

        $response = $this->withSession(['otp_user_id' => $user->id])
            ->post(route('otp.verify'), ['otp' => '654321']);

        $response->assertSessionHasErrors('otp');
        $this->assertGuest();
        $this->assertSame(1, session('otp_attempts'));
    }
}
