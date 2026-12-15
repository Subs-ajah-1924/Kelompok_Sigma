<?php

namespace App\View\Composers;

use Illuminate\View\View;

class LayoutComposer
{
    public function compose(View $view): void
    {
        $navItems = [
            ['route' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'dashboard'],
            ['route' => 'tasks.index', 'label' => 'Tugas', 'icon' => 'task_alt'],
            ['route' => 'kanban.index', 'label' => 'Kanban', 'icon' => 'view_kanban'],
            ['route' => 'collaboration.index', 'label' => 'Kolaborasi', 'icon' => 'groups'],
        ];

        $toolItems = [
            ['route' => 'calendar.index', 'label' => 'Kalender', 'icon' => 'calendar_month'],
            ['route' => 'courses.index', 'label' => 'Mata Kuliah', 'icon' => 'auto_stories'],
            ['route' => 'statistics.index', 'label' => 'Statistik', 'icon' => 'bar_chart'],
        ];

        if (auth()->user()?->is_admin) {
            $toolItems[] = ['route' => 'admin.users.index', 'label' => 'Kelola User', 'icon' => 'admin_panel_settings'];
        }

        $themeColors = $this->getThemeColors();

        $view->with([
            'navItems' => $navItems,
            'toolItems' => $toolItems,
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
