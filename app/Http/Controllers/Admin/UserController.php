<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        return view('admin.users.index', [
            'users' => User::where('is_admin', false)->latest()->paginate(20),
            'admins' => User::where('is_admin', true)->latest()->get(),
            'totalUsers' => User::where('is_admin', false)->count(),
            'activeUsers' => User::where('is_admin', false)->where('is_active', true)->count(),
            'adminUsers' => User::where('is_admin', true)->count(),
        ]);
    }

    public function resetPassword(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate(['password' => ['required', 'string', 'min:8', 'confirmed']]);
        $user->update(['password' => Hash::make($data['password'])]);

        return back()->with('success', 'Password user berhasil direset.');
    }

    public function toggleActive(User $user): RedirectResponse
    {
        abort_if($user->is(auth()->user()), 422, 'Admin tidak dapat menonaktifkan akunnya sendiri.');
        $user->update(['is_active' => ! $user->is_active]);

        return back()->with('success', $user->is_active ? 'Akun berhasil diaktifkan.' : 'Akun berhasil dinonaktifkan.');
    }

    public function destroy(User $user): RedirectResponse
    {
        abort_if($user->is_admin, 422, 'Akun admin tidak dapat dihapus dari panel ini.');

        DB::transaction(function () use ($user): void {
            $user->groups()->detach();
            $user->delete();
        });

        return back()->with('success', 'Akun pengguna berhasil dihapus.');
    }
}
