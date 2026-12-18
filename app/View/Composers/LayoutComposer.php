<?php

namespace App\View\Composers;

use Illuminate\View\View;

class LayoutComposer
{
    public function compose(View $view): void
    {
        $isAdmin = auth()->user()?->is_admin;
        $navItems = $isAdmin ? [
            ['route' => 'admin.dashboard', 'label' => 'Dashboard Admin', 'icon' => 'dashboard'],
        ] : [
            ['route' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'dashboard'],
            ['route' => 'tasks.index', 'label' => 'Tugas', 'icon' => 'task_alt'],
            ['route' => 'kanban.index', 'label' => 'Kanban', 'icon' => 'view_kanban'],
            ['route' => 'collaboration.index', 'label' => 'Kolaborasi', 'icon' => 'groups'],
        ];
        $supportItems = $isAdmin ? [] : [
            ['route' => 'faq.index', 'label' => 'Pusat Informasi', 'icon' => 'help'],
            ['route' => 'support.index', 'label' => 'Pusat Bantuan', 'icon' => 'support_agent'],
        ];
        $toolItems = $isAdmin ? [
            ['route' => 'admin.users.index', 'label' => 'Kelola User', 'icon' => 'admin_panel_settings'],
            ['route' => 'admin.activity', 'label' => 'Aktivitas Pengguna', 'icon' => 'manage_search'],
            ['route' => 'admin.content', 'label' => 'Konten Website', 'icon' => 'article'],
            ['route' => 'admin.announcements.create', 'label' => 'Pengumuman Email', 'icon' => 'campaign'],
            ['route' => 'admin.logs', 'label' => 'Log Aktivitas', 'icon' => 'history'],
            ['route' => 'admin.security', 'label' => 'Keamanan', 'icon' => 'security'],
            ['route' => 'admin.support.index', 'label' => 'Laporan Bantuan', 'icon' => 'support_agent'],
        ] : [
            ['route' => 'calendar.index', 'label' => 'Kalender', 'icon' => 'calendar_month'],
            ['route' => 'courses.index', 'label' => 'Mata Kuliah', 'icon' => 'auto_stories'],
            ['route' => 'statistics.index', 'label' => 'Statistik', 'icon' => 'bar_chart'],
        ];

        $toolGroupLabel = $isAdmin ? 'MANAJEMEN WEBSITE' : 'AKADEMIK';

        $themeColors = $this->getThemeColors();

        $view->with([
            'navItems' => $navItems,
            'toolItems' => $toolItems,
            'supportItems' => $supportItems,
            'toolGroupLabel' => $toolGroupLabel,
            'themeColors' => $themeColors,
        ]);
    }

    private function getThemeColors(): array
    {
        if (! auth()->check()) {
            return [
                'primary' => '79 70 229',
                'primaryContainer' => '79 70 229',
            ];
        }

        $themeColor = auth()->user()->theme_color ?? 'indigo';

        $themePrimary = match ($themeColor) {
            'rose' => '225 29 72',
            'emerald' => '6 95 70',
            'amber' => '217 119 6',
            'sky' => '2 132 199',
            default => '79 70 229',
        };

        $themePrimaryContainer = match ($themeColor) {
            'rose' => '244 63 94',
            'emerald' => '4 120 87',
            'amber' => '245 158 11',
            'sky' => '14 165 233',
            default => '79 70 229',
        };

        return [
            'primary' => $themePrimary,
            'primaryContainer' => $themePrimaryContainer,
        ];
    }
}
