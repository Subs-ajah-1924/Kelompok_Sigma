@props(['items' => [], 'toolItems' => [], 'supportItems' => []])

<aside {{ $attributes->class(['fixed left-0 top-0 h-full w-sidebar bg-inverse-surface dark:bg-dark-surface text-inverse-on-surface dark:text-slate-200 z-sidebar flex flex-col justify-between overflow-y-auto px-4 border-none dark:border-r dark:border-slate-800']) }}>
    <div class="flex flex-col gap-5">
        <x-layouts.sidebar-logo />

        <nav class="flex flex-col gap-1" role="navigation" aria-label="Main navigation">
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
                <p class="px-3 font-label-sm text-label-sm text-outline-variant dark:text-slate-500 font-semibold tracking-wider uppercase mb-2">{{ $toolGroupLabel ?? 'AKADEMIK' }}</p>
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
        @if(count($supportItems) > 0)
            <div class="pt-2">
                <p class="mb-2 px-3 font-label-sm font-semibold tracking-wider text-label-sm text-outline-variant dark:text-slate-500">BANTUAN</p>
                <nav class="flex flex-col gap-1" aria-label="Bantuan">
                    @foreach($supportItems as $item)
                        <x-layouts.sidebar-nav-item :route="$item['route']" :label="$item['label']" :icon="$item['icon']" />
                    @endforeach
                </nav>
            </div>
        @endif
    </div>

    <div class="flex flex-col gap-3 pt-6 pb-4">
        <x-layouts.sidebar-theme-toggle />

        <a href="{{ route('profile.edit') }}" class="flex min-w-0 items-center gap-3 rounded-xl bg-white/10 px-3 py-2.5 transition-colors hover:bg-white/15">
            <x-ui.avatar :user="auth()->user()" size="md" class="shrink-0" />
            <span class="min-w-0">
                <span class="block truncate font-label-lg text-label-lg font-semibold text-inverse-on-surface">{{ auth()->user()->name }}</span>
                <span class="block truncate font-body-sm text-body-sm text-outline-variant">{{ auth()->user()->email }}</span>
            </span>
        </a>

        <button 
            type="button" 
            @click="modals.confirmLogout = true" 
            class="w-full flex items-center gap-3 px-3 py-2 rounded-xl font-label-lg text-label-lg text-outline-variant dark:text-slate-400 hover:bg-surface-container-highest/10 dark:hover:bg-slate-800/60 hover:text-inverse-on-surface dark:hover:text-slate-100 transition-all text-left"
            aria-label="Logout">
            <x-ui.icon name="logout" size="20" />
            <span>Keluar</span>
        </button>
    </div>
</aside>
