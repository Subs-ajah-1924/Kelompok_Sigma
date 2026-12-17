<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Task;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'totalUsers' => User::where('is_admin', false)->count(),
            'activeUsers' => User::where('is_admin', false)->where('is_active', true)->count(),
            'inactiveUsers' => User::where('is_admin', false)->where('is_active', false)->count(),
            'adminUsers' => User::where('is_admin', true)->count(),
            'totalTasks' => Task::count(),
            'newUsers' => User::where('is_admin', false)->latest()->limit(5)->get(),
        ]);
    }
}
