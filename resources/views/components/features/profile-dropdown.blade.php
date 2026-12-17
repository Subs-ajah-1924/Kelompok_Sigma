@php
    $user = auth()->user();
@endphp

<div x-data="{ profileOpen: false }" class="relative">
    <button
        type="button"
        @click="profileOpen = !profileOpen"
        :aria-expanded="profileOpen.toString()"
        class="inline-flex h-10 w-10 min-w-0 cursor-pointer items-center justify-center rounded-full border border-outline-variant bg-surface-container-low p-1 transition hover:bg-surface-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary lg:h-auto lg:w-auto lg:justify-start lg:gap-2.5 lg:py-1 lg:pl-1 lg:pr-4"
        aria-label="Menu profil"
        aria-haspopup="true"
        aria-controls="profile-dropdown">
        <x-ui.avatar :user="$user" size="sm" class="h-8 w-8 shrink-0 overflow-hidden rounded-full object-cover" />
        <span class="hidden max-w-28 truncate font-label-md text-label-md font-semibold text-on-surface lg:inline">{{ $user->name }}</span>
    </button>

    <div 
        x-show="profileOpen" 
        @click.away="profileOpen = false" 
        id="profile-dropdown"
        class="absolute right-0 mt-2 w-[min(16rem,calc(100vw-1rem))] max-w-[calc(100vw-1rem)] rounded-2xl border border-surface-container-high bg-surface-container-lowest p-3 shadow-xl z-dropdown flex flex-col items-center gap-2 text-center lg:w-64 lg:p-4" 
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
