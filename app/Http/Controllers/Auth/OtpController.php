<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class OtpController extends Controller
{
    public function showVerify(Request $request)
    {
        if (! $request->session()->has('otp_user_id')) {
            return redirect()->route('register');
        }

        return view('auth.verify-otp');
    }

    public function verify(Request $request)
    {
        $request->validate(['otp' => 'required|string|size:6']);

        $user = User::find($request->session()->get('otp_user_id'));

        if (! $user || ! $user->otp_expires_at || Carbon::now()->greaterThan($user->otp_expires_at) || ! Hash::check($request->otp, (string) $user->otp_code)) {
            $attempts = $request->session()->get('otp_attempts', 0) + 1;
            $request->session()->put('otp_attempts', $attempts);

            if ($attempts >= 5) {
                $request->session()->forget(['otp_user_id', 'otp_attempts']);

                return redirect()->route('register')->withErrors([
                    'otp' => 'Terlalu banyak percobaan OTP. Silakan daftar ulang.',
                ]);
            }

            return back()->withErrors(['otp' => 'Kode OTP tidak valid atau sudah kedaluwarsa.']);
        }

        $user->update([
            'is_verified' => true,
            'email_verified_at' => $user->email_verified_at ?? now(),
            'otp_code' => null,
            'otp_expires_at' => null,
        ]);

        auth()->login($user);
        $request->session()->regenerate();
        $request->session()->forget(['otp_user_id', 'otp_attempts']);

        return redirect()->route('dashboard');
    }

    public function resend(Request $request)
    {
        $user = User::find($request->session()->get('otp_user_id'));
        if (! $user) {
            return redirect()->route('register');
        }

        if ($user->otp_expires_at && Carbon::now()->lessThan($user->otp_expires_at->copy()->subMinutes(9))) {
            return back()->withErrors(['otp' => 'Silakan tunggu sebelum meminta OTP baru.']);
        }

        $this->sendOtp($user);
        $request->session()->put('otp_attempts', 0);

        return back()->with('success', 'OTP baru telah dikirim.');
    }

    public static function sendOtp(User $user)
    {
        $otp = (string) random_int(100000, 999999);
        $user->update([
            'otp_code' => Hash::make($otp),
            'otp_expires_at' => Carbon::now()->addMinutes(10),
        ]);

        Mail::raw("Kode verifikasi Anda adalah: $otp. Kode ini berlaku selama 10 menit.", function ($message) use ($user) {
            $message->to($user->email)->subject('Verifikasi Akun TasKuy');
        });
    }
}
