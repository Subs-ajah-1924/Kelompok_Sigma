<?php

namespace Tests\Feature\Admin;

use App\Mail\AnnouncementMail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AnnouncementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_send_announcement_to_selected_users(): void
    {
        Mail::fake();
        $admin = User::factory()->create(['is_admin' => true]);
        $user = User::factory()->create(['is_active' => true]);

        $response = $this->actingAs($admin)->post(route('admin.announcements.store'), [
            'title' => 'Maintenance',
            'body' => 'Server maintenance malam ini.',
            'recipient_mode' => 'selected',
            'user_ids' => [$user->id],
        ]);

        $response->assertRedirect(route('admin.announcements.create'));
        $this->assertDatabaseHas('announcements', ['title' => 'Maintenance', 'recipient_mode' => 'selected']);
        Mail::assertQueued(AnnouncementMail::class, fn (AnnouncementMail $mail): bool => $mail->hasTo($user->email));
    }

    public function test_admin_can_send_announcement_to_all_active_non_admin_users(): void
    {
        Mail::fake();
        $admin = User::factory()->create(['is_admin' => true]);
        User::factory()->count(2)->create(['is_active' => true]);
        User::factory()->create(['is_active' => false]);

        $this->actingAs($admin)->post(route('admin.announcements.store'), [
            'title' => 'Info', 'body' => 'Informasi penting.', 'recipient_mode' => 'all',
        ])->assertRedirect(route('admin.announcements.create'));

        Mail::assertQueued(AnnouncementMail::class, 2);
    }
}
