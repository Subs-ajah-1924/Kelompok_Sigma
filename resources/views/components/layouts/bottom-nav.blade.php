@props(['items' => []])

<nav class="bottom-nav fixed inset-x-0 bottom-0 z-mobile-header h-[calc(80px+env(safe-area-inset-bottom))] pointer-events-none lg:hidden" aria-label="Navigasi bawah">
    <div class="bottom-nav-stage pointer-events-auto relative mx-auto h-20 w-full max-w-[500px]">
        <svg class="bottom-nav-background pointer-events-none absolute inset-0 h-full w-full" viewBox="0 0 390 80" fill="none" preserveAspectRatio="none" aria-hidden="true" xmlns="http://www.w3.org/2000/svg">
            <path d="M0 24C0 10.745 10.745 0 24 0H138C154 0 157 8 162 20C169 36 181 42 195 42C209 42 221 36 228 20C233 8 236 0 252 0H366C379.255 0 390 10.745 390 24V80H0V24Z" fill="rgb(var(--color-surface-container-lowest))" />
        </svg>

        <div class="bottom-nav-grid relative z-10 grid h-full grid-cols-[1fr_1fr_78px_1fr_1fr] items-center px-3 pb-1 pt-1.5">
            @foreach($items as $item)
                @if($loop->iteration === 3)
                    <div class="bottom-nav-fab-slot relative flex h-full items-center justify-center">
                        <a href="{{ route('tasks.create') }}" class="bottom-nav-fab absolute left-1/2 top-[-21px] z-10 flex h-14 w-14 -translate-x-1/2 items-center justify-center rounded-full bg-primary text-white" aria-label="Tambah tugas" title="Tambah tugas">
                            <svg class="bottom-nav-fab-icon h-6 w-6" viewBox="0 0 24 24" fill="none" aria-hidden="true" xmlns="http://www.w3.org/2000/svg">
                                <path d="M12 5V19M5 12H19" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" />
                            </svg>
                        </a>
                    </div>
                @endif

                @php
                    $active = request()->routeIs($item['route'] . '*');
                @endphp
                <a
                    href="{{ route($item['route']) }}"
                    @class([
                        'bottom-nav-item group relative flex h-[60px] min-w-0 flex-col items-center justify-center gap-1 outline-none transition-colors duration-200',
                        'bottom-nav-active text-primary' => $active,
                        'text-on-surface-variant hover:text-on-surface' => ! $active,
                    ])
                    aria-label="{{ $item['label'] }}"
                    aria-current="{{ $active ? 'page' : 'false' }}">
                    <span class="bottom-nav-icon-wrap relative flex h-7 w-7 items-center justify-center">
                        <span class="bottom-nav-ripple absolute -inset-1 rounded-full" aria-hidden="true"></span>
                        <x-ui.bottom-nav-icon :name="$item['icon']" />
                    </span>
                    <span class="bottom-nav-label text-[11px] leading-[14px] font-medium tracking-tight">{{ $item['label'] }}</span>
                    <span class="bottom-nav-active-dot absolute bottom-0 h-1 w-1 rounded-full bg-primary" aria-hidden="true"></span>
                </a>
            @endforeach
        </div>
    </div>
</nav>
