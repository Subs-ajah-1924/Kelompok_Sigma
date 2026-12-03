@php
    $user = auth()->user();
@endphp

<div x-data="{ profileOpen: false }" class="relative pl-2 border-l border-white/20 dark:border-slate-700">
    <button 
        @click="profileOpen = !profileOpen" 
        class="flex items-center gap-3 cursor-pointer focus:outline-none" 
        aria-label="Profile menu"
        aria-expanded="false"
        aria-haspopup="true"
        aria-controls="profile-dropdown">
        <x-ui.avatar :user="$user" size="sm" />
        <div class="flex flex-col text-left">
            <span class="font-label-md text-label-md text-white dark:text-on-surface font-semibold leading-tight">{{ $user->name }}</span>
        </div>
    </button>

    <div 
        x-show="profileOpen" 
        @click.away="profileOpen = false" 
        id="profile-dropdown"
        class="absolute right-0 mt-2 w-64 bg-surface-container-lowest rounded-2xl shadow-xl border border-surface-container-high z-dropdown p-4 flex flex-col items-center text-center gap-2" 
        style="display:none;"
        role="menu"
        aria-label="Profile menu">
        <div class="flex flex-col items-center border-b border-surface-container-high pb-3 w-full">
            <x-ui.avatar :user="$user" size="lg" class="mb-2 shadow-sm border-2 border-primary/20" />
            <span class="font-title-md text-title-md font-bold text-on-surface w-full break-words">{{ $user->name }}</span>
            <span class="font-label-sm text-label-sm text-tertiary dark:text-emerald-400 font-medium">Mahasiswa Aktif</span>
        </div>
        <div class="flex flex-col gap-1 w-full text-left">
            <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl font-label-md text-label-md text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface transition-all" role="menuitem">
                <x-ui.icon name="person" size="18" />
                <span>Profil</span>
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center gap-3 px-3 py-2 rounded-xl font-label-md text-label-md text-error hover:bg-error-container/20 transition-all text-left" role="menuitem">
                    <x-ui.icon name="logout" size="18" />
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </div>
</div>
