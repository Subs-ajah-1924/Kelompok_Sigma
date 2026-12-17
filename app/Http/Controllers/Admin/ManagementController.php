<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Faq;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ManagementController extends Controller
{
    public function activity(): View
    {
        return view('admin.activity', ['users' => User::withCount('tasks')->where('is_admin', false)->latest('last_login_at')->paginate(20)]);
    }

    public function content(): View
    {
        return view('admin.content', ['faqs' => Faq::orderBy('sort_order')->paginate(20)]);
    }

    public function storeFaq(Request $request): RedirectResponse
    {
        $data = $request->validate(['question' => ['required', 'string', 'max:255'], 'answer' => ['required', 'string', 'max:5000']]);
        Faq::create($data);

        return back()->with('success', 'FAQ berhasil ditambahkan.');
    }

    public function logs(): View
    {
        return view('admin.logs', ['logs' => ActivityLog::with('user')->latest()->paginate(30)]);
    }

    public function security(): View
    {
        return view('admin.security', ['inactiveUsers' => User::where('is_active', false)->latest()->get()]);
    }
}
