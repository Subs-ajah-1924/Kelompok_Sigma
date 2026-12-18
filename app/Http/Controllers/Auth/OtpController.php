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

        $request->session()->forget(['otp_user_id', 'otp_attempts']);
        $request->session()->put('password_setup_user_id', $user->id);

        return redirect()->route('auth.google.password');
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

        $message = "Halo {$user->name},\n\n"
            ."Selamat datang di TasKuy! Gunakan kode OTP berikut untuk melanjutkan proses pendaftaran dan memverifikasi email kamu:\n\n"
            ."━━━━━━━━━━━━━━━━\n"
            ."        {$otp}\n"
            ."━━━━━━━━━━━━━━━━\n\n"
            ."Kode ini berlaku selama 10 menit. Demi keamanan akun, jangan bagikan kode ini kepada siapa pun.\n\n"
            ."Jika kamu tidak merasa melakukan pendaftaran di TasKuy, abaikan email ini.\n\n"
            ."Salam,\n"
            .'Tim TasKuy';

        Mail::raw($message, function ($mail) use ($user) {
            $mail->to($user->email)->subject('Kode Verifikasi Pendaftaran TasKuy');
        });
    }
}
