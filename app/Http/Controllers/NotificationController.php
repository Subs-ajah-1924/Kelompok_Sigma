<?php

namespace App\Http\Controllers;

use App\Models\SupportTicket;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function index(): View
    {
        if (auth()->user()->is_admin) {
            SupportTicket::where('status', 'baru')
                ->whereNull('admin_read_at')
                ->update(['admin_read_at' => now()]);

            return view('notifications.index', [
                'adminTickets' => SupportTicket::with('user')->latest()->paginate(20),
                'isAdmin' => true,
            ]);
        }

        auth()->user()->tasks()
            ->where('is_read', false)
            ->update(['is_read' => true]);
        auth()->user()->supportTickets()
            ->whereNotNull('admin_reply')
            ->whereNull('user_read_at')
            ->update(['user_read_at' => now()]);

        $now = now();

        $tasks = auth()->user()->tasks()
            ->with('course')
            ->where('status', '!=', 'done')
            ->orderBy('deadline')
            ->limit(100)
            ->get();

        $overdue = $tasks->filter(fn ($t) => $t->deadline->lt($now->copy()->startOfDay()));
        $today = $tasks->filter(fn ($t) => $t->deadline->between($now->copy()->startOfDay(), $now->copy()->endOfDay()));
        $soon = $tasks->filter(fn ($t) => $t->deadline->gt($now->copy()->endOfDay()) && $t->deadline->lte($now->copy()->addDays(3)->endOfDay()));
        $upcoming = $tasks->filter(fn ($t) => $t->deadline->gt($now->copy()->addDays(3)->endOfDay()) && $t->deadline->lte($now->copy()->addDays(7)->endOfDay()));
        $later = $tasks->filter(fn ($t) => $t->deadline->gt($now->copy()->addDays(7)->endOfDay()));

        return view('notifications.index', compact('overdue', 'today', 'soon', 'upcoming', 'later'));
    }

    public function markGroupDone(string $group): RedirectResponse
    {
        $now = now();
        $query = auth()->user()->tasks()->where('status', '!=', 'done');

        match ($group) {
            'overdue' => $query->where('deadline', '<', $now->copy()->startOfDay()),
            'today' => $query->whereBetween('deadline', [$now->copy()->startOfDay(), $now->copy()->endOfDay()]),
            'soon' => $query->where('deadline', '>', $now->copy()->endOfDay())->where('deadline', '<=', $now->copy()->addDays(3)->endOfDay()),
            'upcoming' => $query->where('deadline', '>', $now->copy()->addDays(3)->endOfDay())->where('deadline', '<=', $now->copy()->addDays(7)->endOfDay()),
            'later' => $query->where('deadline', '>', $now->copy()->addDays(7)->endOfDay()),
            default => abort(404),
        };

        $affected = $query->update(['status' => 'done', 'completed_at' => now()]);

        if ($affected === 0) {
            return back()->with('success', 'Tidak ada tugas yang ditandai selesai.');
        }

        return back()->with('success', 'Tugas berhasil ditandai selesai.');
    }
}
