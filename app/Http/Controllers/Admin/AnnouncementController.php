<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\AnnouncementMail;
use App\Models\Announcement;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    public function create(): View
    {
        return view('admin.announcements.create', [
            'users' => User::where('is_admin', false)->where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string', 'max:10000'],
            'attachment' => ['nullable', 'file', 'max:10240', 'mimes:jpg,jpeg,png,gif,webp,pdf,doc,docx,xls,xlsx,ppt,pptx,txt,zip'],
            'recipient_mode' => ['required', 'in:all,selected'],
            'user_ids' => ['required_if:recipient_mode,selected', 'array', 'min:1'],
            'user_ids.*' => ['integer', 'exists:users,id'],
        ]);

        $users = $data['recipient_mode'] === 'all'
            ? User::where('is_admin', false)->where('is_active', true)->get()
            : User::whereIn('id', $data['user_ids'])->where('is_admin', false)->where('is_active', true)->get();

        abort_if($users->isEmpty(), 422, 'Tidak ada pengguna aktif yang dipilih.');

        $attachment = $request->file('attachment');
        $attachmentPath = $attachment?->store('announcements', 'public');

        $announcement = Announcement::create([
            'title' => $data['title'],
            'body' => $data['body'],
            'recipient_mode' => $data['recipient_mode'],
            'attachment_path' => $attachmentPath,
            'attachment_name' => $attachment?->getClientOriginalName(),
        ]);
        $announcement->recipients()->sync($users->modelKeys());

        foreach ($users as $user) {
            Mail::to($user)->queue(new AnnouncementMail($announcement, $user));
        }

        return redirect()->route('admin.announcements.create')->with('success', "Pengumuman dijadwalkan untuk {$users->count()} pengguna.");
    }
}
