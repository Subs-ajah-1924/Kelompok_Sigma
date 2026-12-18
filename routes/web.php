<?php

use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ManagementController;
use App\Http\Controllers\Admin\SupportTicketController as AdminSupportTicketController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\AgendaController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\CollaborationController;
use App\Http\Controllers\ContentController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KanbanController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StatisticsController;
use App\Http\Controllers\SupportController;
use App\Http\Controllers\TaskAttachmentController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\TaskReadController;
use App\Http\Controllers\ThemeController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : view('welcome');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', AdminDashboardController::class)->name('dashboard');
    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::get('/support', [AdminSupportTicketController::class, 'index'])->name('support.index');
    Route::post('/support/read', [AdminSupportTicketController::class, 'markRead'])->name('support.read');
    Route::patch('/support/{supportTicket}', [AdminSupportTicketController::class, 'update'])->name('support.update');
    Route::get('/activity', [ManagementController::class, 'activity'])->name('activity');
    Route::get('/announcements/create', [AnnouncementController::class, 'create'])->name('announcements.create');
    Route::post('/announcements', [AnnouncementController::class, 'store'])->name('announcements.store');
    Route::get('/content', [ManagementController::class, 'content'])->name('content');
    Route::post('/content/faqs', [ManagementController::class, 'storeFaq'])->name('content.faqs.store');
    Route::get('/logs', [ManagementController::class, 'logs'])->name('logs');
    Route::get('/security', [ManagementController::class, 'security'])->name('security');
    Route::put('/users/{user}/password', [AdminUserController::class, 'resetPassword'])->name('users.password');
    Route::patch('/users/{user}/toggle-active', [AdminUserController::class, 'toggleActive'])->name('users.toggle-active');
    Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::resource('tasks', TaskController::class);
    Route::get('/tasks/search', [TaskController::class, 'search'])->name('tasks.search');
    Route::patch('tasks/{task}/status', [TaskController::class, 'updateStatus'])
        ->name('tasks.status');
    Route::post('tasks/{task}/read', TaskReadController::class)->name('tasks.markAsRead');

    Route::resource('courses', CourseController::class)->except(['show']);

    Route::get('/kanban', [KanbanController::class, 'index'])->name('kanban.index');
    Route::get('/statistics', StatisticsController::class)->name('statistics.index');
    Route::get('/collaboration', [CollaborationController::class, 'index'])->name('collaboration.index');
    Route::get('/collaboration/{group}', [CollaborationController::class, 'show'])->name('collaboration.show');
    Route::post('/collaboration', [CollaborationController::class, 'store'])->name('collaboration.store');
    Route::post('/collaboration/join', [CollaborationController::class, 'join'])->name('collaboration.join');
    Route::patch('/collaboration/{group}', [CollaborationController::class, 'update'])->name('collaboration.update');
    Route::delete('/collaboration/{group}', [CollaborationController::class, 'destroy'])->name('collaboration.destroy');
    Route::delete('/collaboration/{group}/members/{user}', [CollaborationController::class, 'removeMember'])->name('collaboration.members.destroy');
    Route::post('/collaboration/{group}/tasks', [CollaborationController::class, 'storeTask'])->name('collaboration.tasks.store');
    Route::get('/collaboration/{group}/tasks/{task}', [CollaborationController::class, 'showTask'])->name('collaboration.tasks.show');
    Route::post('/collaboration/{group}/messages', [CollaborationController::class, 'storeMessage'])->name('collaboration.messages.store');
    Route::post('/collaboration/{group}/tasks/{task}/comments', [CollaborationController::class, 'storeComment'])->name('collaboration.tasks.comments.store');
    Route::post('/collaboration/{group}/tasks/{task}/attachments', [TaskAttachmentController::class, 'store'])->name('tasks.attachments.store');
    Route::delete('/collaboration/{group}/tasks/{task}/attachments/{attachment}', [TaskAttachmentController::class, 'destroy'])->name('tasks.attachments.destroy');
    Route::get('/collaboration/{group}/tasks/{task}/attachments/{attachment}/download', [TaskAttachmentController::class, 'download'])->name('tasks.attachments.download');

    Route::patch('/collaboration/{group}/tasks/{task}', [CollaborationController::class, 'updateTask'])->name('collaboration.tasks.update');
    Route::delete('/collaboration/{group}/tasks/{task}', [CollaborationController::class, 'destroyTask'])->name('collaboration.tasks.destroy');
    Route::get('/calendar', [CalendarController::class, 'index'])->name('calendar.index');

    Route::resource('agendas', AgendaController::class)
        ->only(['store', 'update', 'destroy']);

    Route::get('/faq', [ContentController::class, 'faq'])->name('faq.index');
    Route::get('/support', [SupportController::class, 'index'])->name('support.index');
    Route::post('/support/read', [SupportController::class, 'markRepliesRead'])->name('support.read');
    Route::post('/support', [SupportController::class, 'store'])->name('support.store');
    Route::get('/notifications', [NotificationController::class, 'index'])
        ->name('notifications.index');
    Route::post('/notifications/{group}/done', [NotificationController::class, 'markGroupDone'])
        ->name('notifications.markGroupDone');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::patch('/profile/theme', [ThemeController::class, 'update'])->name('profile.theme');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
require __DIR__.'/otp.php';
