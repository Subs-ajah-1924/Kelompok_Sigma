<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SupportTicket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SupportTicketController extends Controller
{
    public function index(): View
    {
        return view('admin.support.index', ['tickets' => SupportTicket::with('user')->latest()->paginate(20)]);
    }

    public function markRead(): RedirectResponse
    {
        SupportTicket::where('status', 'baru')->whereNull('admin_read_at')->update(['admin_read_at' => now()]);

        return back();
    }

    public function update(Request $request, SupportTicket $supportTicket): RedirectResponse
    {
        $supportTicket->update($request->validate(['status' => ['required', 'in:baru,diproses,selesai'], 'admin_reply' => ['nullable', 'string', 'max:5000']]));

        return back()->with('success', 'Laporan berhasil diperbarui.');
    }
}
