<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class OtpController extends Controller
{
    public function showVerify(Request $request)
    {
        if (!$request->session()->has('otp_user_id')) {
            return redirect()->route('register');
        }
        return view('auth.verify-otp');
    }

    public function verify(Request $request)
    {
        $request->validate(['otp' => 'required|string|size:6']);
        
        $user = User::find($request->session()->get('otp_user_id'));

        if (!$user || $user->otp_code !== $request->otp || Carbon::now()->greaterThan($user->otp_expires_at)) {
            return back()->withErrors(['otp' => 'Kode OTP tidak valid atau sudah kedaluwarsa.']);
        }

        $user->update([
            'is_verified' => true,
            'otp_code' => null,
            'otp_expires_at' => null,
        ]);

        auth()->login($user);
        $request->session()->forget('otp_user_id');

        return redirect()->route('dashboard');
    }

    public function resend(Request $request)
    {
        $user = User::find($request->session()->get('otp_user_id'));
        if (!$user) return redirect()->route('register');

        $this->sendOtp($user);
        return back()->with('success', 'OTP baru telah dikirim.');
    }

    public static function sendOtp(User $user)
    {
        $otp = rand(100000, 999999);
        $user->update([
            'otp_code' => $otp,
            'otp_expires_at' => Carbon::now()->addMinutes(10),
        ]);

        Mail::raw("Kode verifikasi Anda adalah: $otp. Kode ini berlaku selama 10 menit.", function ($message) use ($user) {
            $message->to($user->email)->subject('Verifikasi Akun TasKuy');
        });
    }
}
