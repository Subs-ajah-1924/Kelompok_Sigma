<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SupportController extends Controller
{
    public function index(): View
    {
        return view('support.index', [
            'tickets' => auth()->user()->supportTickets()
                ->where('created_at', '>=', now()->subDay())
                ->latest()
                ->get(),
            'whatsapp' => config('services.support.whatsapp'),
            'email' => config('services.support.email'),
        ]);
    }

    public function markRepliesRead(Request $request): RedirectResponse
    {
        $request->user()->supportTickets()->whereNotNull('admin_reply')->whereNull('user_read_at')->update(['user_read_at' => now()]);

        return back();
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'category' => ['required', 'string', 'max:100'],
            'subject' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'min:10', 'max:5000'],
            'attachment' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);
        $data['attachment_path'] = $request->file('attachment')?->store('support-attachments', 'public');
        unset($data['attachment']);
        $request->user()->supportTickets()->create($data);

        return back()->with('success', 'Pertanyaan berhasil dikirim ke tim TasKuy.');
    }
}
