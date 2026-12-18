<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class GooglePasswordController extends Controller
{
    public function create(Request $request): View|RedirectResponse
    {
        if (! $request->session()->has('password_setup_user_id')) {
            return redirect()->route('login');
        }

        return view('auth.google-password');
    }

    public function store(Request $request): RedirectResponse
    {
        $userId = $request->session()->get('password_setup_user_id');

        if (! $userId) {
            return redirect()->route('login');
        }

        $validated = $request->validate([
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        $user = User::findOrFail($userId);
        $user->forceFill([
            'password' => Hash::make($validated['password']),
            'last_login_at' => now(),
        ])->save();

        $request->session()->forget('password_setup_user_id');
        Auth::login($user, remember: true);
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard', absolute: false));
    }
}
