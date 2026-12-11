@props(['items' => [], 'toolItems' => []])

<aside {{ $attributes->class(['fixed left-0 top-0 h-full w-sidebar bg-surface-container-lowest text-on-surface z-sidebar flex flex-col justify-between overflow-y-auto px-4 py-5 border-r border-outline-variant/50']) }}>
    <div class="flex flex-col gap-5">
        <x-layouts.sidebar-logo />

        <nav class="flex flex-col gap-1" role="navigation" aria-label="Main navigation">
            <p class="px-3 pb-1 font-label-sm text-label-sm text-on-surface-variant/70 font-semibold tracking-wider uppercase">Utama</p>
            @foreach($items as $item)
                <x-layouts.sidebar-nav-item 
                    :route="$item['route']" 
                    :label="$item['label']" 
                    :icon="$item['icon']" 
                />
            @endforeach
        </nav>

        @if(isset($toolItems) && count($toolItems) > 0)
            <div class="pt-2">
                <p class="px-3 font-label-sm text-label-sm text-on-surface-variant/70 font-semibold tracking-wider uppercase mb-2">Akademik</p>
                <nav class="flex flex-col gap-1" role="navigation" aria-label="Tools navigation">
                    @foreach($toolItems as $tool)
                        <x-layouts.sidebar-nav-item 
                            :route="$tool['route']" 
                            :label="$tool['label']" 
                            :icon="$tool['icon']" 
                        />
                    @endforeach
                </nav>
            </div>
        @endif
    </div>

    <div class="flex flex-col gap-2 pt-4 pb-2 border-t border-outline-variant/50">
        <x-layouts.sidebar-theme-toggle />

        <button type="button" class="w-full flex items-center gap-3 px-3 py-2 rounded-xl font-label-lg text-label-lg text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface transition-colors text-left" aria-label="Pengaturan">
            <x-ui.icon name="settings" size="20" />
            <span>Pengaturan</span>
        </button>

        <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl font-label-lg text-label-lg text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface transition-colors">
            <x-ui.icon name="person" size="20" />
            <span>Profil</span>
        </a>

        <button 
            type="button" 
            @click="modals.confirmLogout = true" 
            class="w-full flex items-center gap-3 px-3 py-2 rounded-xl font-label-lg text-label-lg text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface transition-colors text-left"
            aria-label="Logout">
            <x-ui.icon name="logout" size="20" />
            <span>Keluar</span>
        </button>
    </div>
</aside>
