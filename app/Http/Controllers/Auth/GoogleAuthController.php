<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;

class GoogleAuthController extends Controller
{
    /**
     * Redirect the user to Google's OAuth authentication screen.
     */
    public function redirect(Request $request): RedirectResponse
    {
        if (! $this->isConfigured()) {
            return redirect()->route('login')->withErrors([
                'email' => 'Login dengan Google belum dikonfigurasi.',
            ]);
        }

        $request->session()->put('google_auth_intent', $request->query('intent', 'login'));

        return Socialite::driver('google')->redirect();
    }

    /**
     * Handle the OAuth callback from Google.
     */
    public function callback(Request $request): RedirectResponse
    {
        if (! $this->isConfigured()) {
            return redirect()->route('login')->withErrors([
                'email' => 'Login dengan Google belum dikonfigurasi.',
            ]);
        }

        try {
            /** @var SocialiteUser $googleUser */
            $googleUser = Socialite::driver('google')->user();
        } catch (\Throwable) {
            return redirect()->route('login')->withErrors([
                'email' => 'Gagal masuk dengan Google. Silakan coba lagi.',
            ]);
        }

        $googleId = trim((string) $googleUser->getId());
        $email = Str::lower(trim((string) $googleUser->getEmail()));
        $rawUser = is_array($googleUser->user ?? null) ? $googleUser->user : [];
        $emailVerified = $rawUser['email_verified'] ?? true;

        if ($googleId === '' || $email === '' || $emailVerified === false) {
            return redirect()->route('login')->withErrors([
                'email' => 'Akun Google tidak memiliki email terverifikasi yang valid.',
            ]);
        }

        $avatarUrl = $this->sanitizeAvatarUrl($googleUser->getAvatar());

        $user = User::where('google_id', $googleId)->first()
            ?? User::where('email', $email)->first();
        $intent = $request->session()->pull('google_auth_intent', 'login');
        $requiresPasswordSetup = $user === null;

        if ($requiresPasswordSetup && $intent !== 'register') {
            return redirect()->route('login')->withErrors([
                'email' => 'Akun Google belum terdaftar. Silakan daftar terlebih dahulu.',
            ]);
        }

        if ($user && (! $user->is_verified || filled($user->otp_code))) {
            if ($intent === 'register' && $user->google_id === $googleId) {
                OtpController::sendOtp($user);
                $request->session()->put('otp_user_id', $user->id);
                $request->session()->put('otp_attempts', 0);

                return redirect()->route('otp.show')->with('success', 'Kode OTP baru telah dikirim ke email kamu.');
            }

            return redirect()->route('login')->withErrors([
                'email' => 'Akun Google ini belum terdaftar sepenuhnya. Selesaikan verifikasi OTP dan pembuatan password terlebih dahulu.',
            ]);
        }

        if ($user) {
            $updates = [
                'is_verified' => true,
                'email_verified_at' => $user->email_verified_at ?? now(),
            ];

            if (blank($user->google_id)) {
                $updates['google_id'] = $googleId;
            }

            if (blank($user->avatar) && $avatarUrl !== null) {
                $updates['avatar'] = $avatarUrl;
            }

            $user->forceFill($updates)->save();
        } else {
            $name = trim((string) $googleUser->getName());

            $user = User::create([
                'name' => $name !== '' ? Str::limit($name, 255, '') : Str::before($email, '@'),
                'email' => $email,
                'google_id' => $googleId,
                'password' => Str::password(32),
                'avatar' => $avatarUrl,
                'is_verified' => false,
            ]);

            $user->forceFill([
                'email_verified_at' => now(),
            ])->save();
        }

        if ($requiresPasswordSetup) {
            OtpController::sendOtp($user);
            $request->session()->put('otp_user_id', $user->id);
            $request->session()->put('otp_attempts', 0);

            return redirect()->route('otp.show')->with('success', 'Kode OTP telah dikirim ke email kamu.');
        }

        Auth::login($user, remember: true);
        $user->forceFill(['last_login_at' => now()])->save();
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard', absolute: false));
    }

    private function isConfigured(): bool
    {
        return filled(config('services.google.client_id'))
            && filled(config('services.google.client_secret'));
    }

    private function sanitizeAvatarUrl(?string $avatar): ?string
    {
        if (! is_string($avatar) || $avatar === '') {
            return null;
        }

        return Str::startsWith($avatar, 'https://') ? $avatar : null;
    }
}
