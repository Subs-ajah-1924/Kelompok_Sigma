<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'TasKuy') }}</title>

        @include('partials.theme-bootstrap')

        <script>
            function setTheme(mode) {
                var dark = mode === 'dark';
                document.documentElement.classList.toggle('dark', dark);
                document.documentElement.style.colorScheme = dark ? 'dark' : 'light';
                try {
                    localStorage.setItem('theme', dark ? 'dark' : 'light');
                } catch (e) {}
            }
        </script>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link rel="preload" as="font" type="font/ttf" crossorigin href="https://fonts.gstatic.com/s/materialsymbolsoutlined/v385/kJF1BvYX7BgnkSrUwT8OhrdQw4oELdPIeeII9v6oDMzByHX9rA6RzaxHMPdY43zj-jCxv3fzvRNU22ZXGJpEpjC_1v-p_4MrImHCIJIZrDCvHOem.ttf">
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&display=block" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/kanban.js'])
    </head>
    <body class="font-sans antialiased bg-background text-on-surface">
        @auth
        <style>
            :root {
                --color-primary: {{ $themeColors['primary'] }};
                --color-primary-container: {{ $themeColors['primaryContainer'] }};
            }
        </style>
        
        <div 
            x-data="appLayout" 
            class="min-h-screen"
            @touchstart="mobile.handleTouchStart($event)"
            @touchend="mobile.handleTouchEnd($event)">
            <x-layouts.logout-modal />

            <!-- Desktop Sidebar -->
            <x-layouts.sidebar 
                :items="$navItems" 
                :toolItems="$toolItems"
                 :supportItems="$supportItems"
                x-show="desktop.sidebarExpanded" 
                x-transition:enter="transition ease-out duration-300" 
                x-transition:enter-start="-translate-x-full" 
                x-transition:enter-end="translate-x-0" 
                x-transition:leave="transition ease-in duration-300" 
                x-transition:leave-start="translate-x-0" 
                x-transition:leave-end="-translate-x-full"
                class="hidden lg:flex" />

            <!-- Mobile Navigation -->
            <x-layouts.mobile-nav :items="$navItems" :toolItems="$toolItems"
                 :supportItems="$supportItems" :toolGroupLabel="$toolGroupLabel" />

            <!-- Bottom Navigation -->
            @php
                $bottomNavItems = auth()->user()->is_admin ? [
                    ['route' => 'admin.dashboard', 'label' => 'Home', 'icon' => 'home'],
                    ['route' => 'admin.users.index', 'label' => 'Kelola User', 'icon' => 'admin_panel_settings'],
                ] : [
                    ['route' => 'dashboard', 'label' => 'Home', 'icon' => 'home'],
                    ['route' => 'tasks.index', 'label' => 'Tugas', 'icon' => 'task_alt'],
                    ['route' => 'kanban.index', 'label' => 'Kanban', 'icon' => 'view_kanban'],
                    ['route' => 'collaboration.index', 'label' => 'Kolaborasi', 'icon' => 'groups'],
                ];
            @endphp
            <x-layouts.bottom-nav :items="$bottomNavItems" />

            <!-- Main Content Area -->
            <div class="lg:pl-sidebar min-h-screen pt-header pb-bottom-nav lg:pb-0 lg:pt-0" :class="!desktop.sidebarExpanded ? 'lg:!pl-0' : ''">
                <div class="mx-auto min-w-0 max-w-[1440px] overflow-x-hidden p-4 pt-20 lg:p-8">
                    @isset($header)
                        <div class="mb-5 min-w-0 lg:mb-6">
                            @if (request()->routeIs('dashboard'))
                                {{ $header }}
                            @else
                                <div class="flex flex-wrap items-center justify-between gap-5 border-b border-outline-variant/50 pb-5">
                                    <div class="flex min-w-0 flex-1 items-center gap-3">
                                        <button
                                            type="button"
                                            @click="desktop.sidebarExpanded = !desktop.sidebarExpanded"
                                            :aria-expanded="desktop.sidebarExpanded"
                                            aria-label="Toggle sidebar"
                                            class="hidden h-10 w-10 shrink-0 items-center justify-center rounded-full text-on-surface-variant transition hover:bg-surface-container-low hover:text-on-surface lg:inline-flex">
                                            <x-ui.icon name="menu" size="20" />
                                        </button>
                                        <div class="min-w-0 flex-1">{{ $header }}</div>
                                    </div>
                                    <x-layouts.page-header-actions />
                                </div>
                            @endif
                        </div>
                    @endisset

                    <x-ui.toast />

                    {{ $slot }}
                </div>
            </div>
        </div>
        @else
        <div class="min-h-screen">
            <main>
                {{ $slot }}
            </main>
        </div>
        @endauth
    </body>
</html>
