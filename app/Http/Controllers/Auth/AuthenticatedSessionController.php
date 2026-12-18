<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(Request $request): View
    {
        $request->session()->put('login_captcha', $this->generateCaptchaCode());

        return view('auth.login');
    }

    public function captcha(Request $request): Response
    {
        $code = $this->generateCaptchaCode();
        $request->session()->put('login_captcha', $code);
        $width = 180;
        $height = 56;
        $lines = '';

        for ($index = 0; $index < 7; $index++) {
            $x1 = random_int(0, $width);
            $y1 = random_int(0, $height);
            $x2 = random_int(0, $width);
            $y2 = random_int(0, $height);
            $lines .= "<line x1=\"{$x1}\" y1=\"{$y1}\" x2=\"{$x2}\" y2=\"{$y2}\" stroke=\"#94a3b8\" stroke-width=\"1\"/>";
        }

        $svg = "<svg xmlns=\"http://www.w3.org/2000/svg\" width=\"{$width}\" height=\"{$height}\" viewBox=\"0 0 {$width} {$height}\"><rect width=\"100%\" height=\"100%\" rx=\"10\" fill=\"#f1f5f9\"/>{$lines}<text x=\"50%\" y=\"37\" text-anchor=\"middle\" font-family=\"Arial\" font-size=\"27\" font-weight=\"bold\" letter-spacing=\"7\" fill=\"#0f172a\">{$code}</text></svg>";

        return response($svg)->header('Content-Type', 'image/svg+xml')->header('Cache-Control', 'no-store, no-cache, must-revalidate');
    }

    private function generateCaptchaCode(): string
    {
        return substr(str_shuffle('23456789ABCDEFGHJKLMNPQRSTUVWXYZ'), 0, 5);
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();
        $request->user()->update(['last_login_at' => now()]);

        return redirect()->intended(route('dashboard', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
