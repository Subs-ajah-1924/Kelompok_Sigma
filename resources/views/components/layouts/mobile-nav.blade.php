@props(['items' => [], 'toolItems' => [], 'supportItems' => [], 'toolGroupLabel' => 'AKADEMIK'])

@php
    $unreadNotificationCount = auth()->user()->is_admin
        ? \App\Models\SupportTicket::where('status', 'baru')->count()
        : auth()->user()->tasks()->where('status', '!=', 'done')->where('is_read', false)->count();
@endphp

<div class="lg:hidden fixed top-0 inset-x-0 z-mobile-header bg-surface-container-lowest border-b border-outline-variant/50 flex items-center justify-between px-4 h-header">
    <button
        @click="mobile.sidebarOpen = true"
        class="inline-flex items-center justify-center w-9 h-9 rounded-lg bg-surface-container-low text-on-surface hover:bg-surface-container transition-colors"
        aria-label="Buka navigasi"
        :aria-expanded="mobile.sidebarOpen"
        aria-controls="mobile-sidebar">
        <x-ui.icon name="menu" size="21" />
    </button>
    <a href="{{ route('dashboard') }}" class="absolute left-1/2 flex -translate-x-1/2 items-center gap-2 font-headline-sm text-headline-sm font-bold text-primary">
        <x-ui.brand-mark class="w-7 h-7 rounded-md" />
        <span>TasKuy</span>
    </a>
    <div class="ml-auto flex items-center gap-2">
        <a href="{{ route('notifications.index') }}" class="relative inline-flex h-9 w-9 items-center justify-center rounded-full text-on-surface-variant transition-colors hover:bg-surface-container-low hover:text-primary" aria-label="Notifikasi{{ $unreadNotificationCount > 0 ? ', '.$unreadNotificationCount.' belum dibaca' : '' }}">
            <span class="material-symbols-outlined" aria-hidden="true">notifications</span>
            @if ($unreadNotificationCount > 0)
                <span class="absolute right-1.5 top-1.5 h-2 w-2 rounded-full bg-error" aria-hidden="true"></span>
            @endif
        </a>
        <a href="{{ route('profile.edit') }}" class="inline-flex rounded-full transition-transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-primary/40" aria-label="Buka profil {{ auth()->user()->name }}">
            <x-ui.avatar :user="auth()->user()" size="sm" class="ring-2 ring-primary/20" />
        </a>
    </div>
</div>

<div
    x-show="mobile.sidebarOpen"
    x-transition.opacity
    @click="mobile.sidebarOpen = false"
    class="lg:hidden fixed inset-0 bg-black/40 z-mobile-overlay backdrop-blur-sm"
    style="display:none;"
    aria-hidden="true"></div>

<aside
    x-show="mobile.sidebarOpen"
    x-transition:enter="transition ease-out duration-200"
    x-transition:enter-start="-translate-x-full"
    x-transition:enter-end="translate-x-0"
    x-transition:leave="transition ease-in duration-150"
    x-transition:leave-start="translate-x-0"
    x-transition:leave-end="-translate-x-full"
    @keydown.escape.window="mobile.sidebarOpen = false"
    class="lg:hidden fixed inset-y-0 left-0 z-mobile-drawer w-sidebar max-w-[85vw] rounded-r-2xl bg-surface-container-lowest text-on-surface flex flex-col justify-between px-4 py-5 overflow-y-auto border-r border-outline-variant/50"
    style="display:none;"
    id="mobile-sidebar"
    role="dialog"
    aria-modal="true"
    aria-label="Navigasi utama">
    <div class="flex flex-col gap-5">
        <div class="flex items-center justify-between px-2 h-16">
            <div class="flex items-center gap-3 min-w-0">
                <x-ui.brand-mark class="w-10 h-10 rounded-xl shadow-sm shrink-0" />
                <span class="font-headline-md text-headline-md tracking-tight font-bold">TasKuy</span>
            </div>
        </div>

        <nav class="flex flex-col gap-1" aria-label="Menu utama">
            <p class="px-3 pb-1 font-label-sm text-label-sm text-on-surface-variant/70 font-semibold tracking-wider uppercase">Utama</p>
            @foreach($items as $item)
                @php($active = request()->routeIs($item['route'].'*'))
                <a href="{{ route($item['route']) }}" @click="mobile.sidebarOpen = false" @class([
                    'flex items-center justify-between px-3 py-2.5 rounded-xl transition-colors',
                    'bg-primary-container text-white font-label-lg text-label-lg font-semibold' => $active,
                    'text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface font-body-lg text-body-lg' => ! $active,
                ])>
                    <span class="flex items-center gap-3">
                        <x-ui.icon :name="$item['icon']" size="20" />
                        <span>{{ $item['label'] }}</span>
                    </span>
                    @if($active)
                        <span class="w-1.5 h-1.5 rounded-full bg-current" aria-hidden="true"></span>
                    @endif
                </a>
            @endforeach
            @if(count($toolItems) > 0)
                <p class="px-3 pb-1 pt-3 font-label-sm text-label-sm text-on-surface-variant/70 font-semibold tracking-wider uppercase">{{ $toolGroupLabel }}</p>
                @foreach($toolItems as $item)
                    @php($active = request()->routeIs($item['route'].'*'))
                    <a href="{{ route($item['route']) }}" @click="mobile.sidebarOpen = false" @class([
                        'flex items-center justify-between px-3 py-2.5 rounded-xl transition-colors',
                        'bg-primary-container text-white font-label-lg text-label-lg font-semibold' => $active,
                        'text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface font-body-lg text-body-lg' => ! $active,
                    ])>
                        <span class="flex items-center gap-3">
                            <x-ui.icon :name="$item['icon']" size="20" />
                            <span>{{ $item['label'] }}</span>
                        </span>
                        @if($active)
                            <span class="w-1.5 h-1.5 rounded-full bg-current" aria-hidden="true"></span>
                        @endif
                    </a>
                @endforeach
            @endif
            @if(count($supportItems) > 0)
                <p class="px-3 pb-1 pt-3 font-label-sm font-semibold tracking-wider text-label-sm text-on-surface-variant/70">Bantuan</p>
                @foreach($supportItems as $item)
                    @php($active = request()->routeIs($item['route'].'*'))
                    <a href="{{ route($item['route']) }}" @click="mobile.sidebarOpen = false" @class(['flex items-center justify-between rounded-xl px-3 py-2.5 transition-colors', 'bg-primary-container text-white font-semibold' => $active, 'text-on-surface-variant hover:bg-surface-container-low' => ! $active])><span class="flex items-center gap-3"><x-ui.icon :name="$item['icon']" size="20" /><span>{{ $item['label'] }}</span></span></a>
                @endforeach
            @endif
        </nav>
    </div>

    <div class="flex flex-col gap-2 pt-4 border-t border-outline-variant/50">
        <x-layouts.sidebar-theme-toggle />
        <a href="{{ route('profile.edit') }}" @click="mobile.sidebarOpen = false" class="flex min-w-0 items-center gap-3 rounded-xl bg-surface-container-low p-3 transition-colors hover:bg-surface-container">
            <x-ui.avatar :user="auth()->user()" size="md" class="shrink-0" />
            <span class="min-w-0">
                <span class="block truncate font-label-lg text-label-lg font-semibold text-on-surface">{{ auth()->user()->name }}</span>
                <span class="block truncate font-body-sm text-body-sm text-on-surface-variant">{{ auth()->user()->email }}</span>
            </span>
        </a>
        <button type="button" @click="modals.confirmLogout = true; mobile.sidebarOpen = false" class="w-full flex items-center gap-3 px-3 py-2 rounded-xl font-label-lg text-label-lg text-on-surface-variant hover:bg-error-container/40 hover:text-error transition-colors text-left">
            <x-ui.icon name="logout" size="20" />
            <span>Keluar</span>
        </button>
    </div>
</aside>
