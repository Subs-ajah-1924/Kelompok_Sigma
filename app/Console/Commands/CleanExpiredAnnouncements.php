<?php

namespace App\Console\Commands;

use App\Models\Announcement;
use App\Models\SupportTicket;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class CleanExpiredAnnouncements extends Command
{
    protected $signature = 'app:clean-expired-announcements';

    protected $description = 'Remove announcement attachments and records older than 24 hours';

    public function handle(): int
    {
        $announcements = Announcement::where('created_at', '<=', now()->subDay())->get();

        foreach ($announcements as $announcement) {
            if ($announcement->attachment_path) {
                Storage::disk('public')->delete($announcement->attachment_path);
            }

            $announcement->delete();
        }

        $tickets = SupportTicket::where('created_at', '<=', now()->subDay())->get();

        foreach ($tickets as $ticket) {
            if ($ticket->attachment_path) {
                Storage::disk('public')->delete($ticket->attachment_path);
            }

            $ticket->delete();
        }

        $this->info("Cleaned {$announcements->count()} expired announcement(s) and {$tickets->count()} support ticket(s).");

        return self::SUCCESS;
    }
}
