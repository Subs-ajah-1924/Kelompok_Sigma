@props(['items' => []])

<nav class="lg:hidden fixed bottom-0 inset-x-0 z-mobile-header bg-surface-container-lowest dark:bg-dark-surface border-t border-outline-variant dark:border-slate-800 safe-area-inset-bottom">
    <div class="flex items-center justify-around h-16 px-2">
        @foreach($items as $item)
            @php
                $active = request()->routeIs($item['route'] . '*');
            @endphp
            <a 
                href="{{ route($item['route']) }}" 
                class="flex flex-col items-center justify-center gap-1 px-3 py-2 rounded-xl min-w-[64px] transition-colors {{ $active ? 'text-primary' : 'text-on-surface-variant hover:text-on-surface' }}"
                aria-label="{{ $item['label'] }}"
                aria-current="{{ $active ? 'page' : 'false' }}">
                <x-ui.icon :name="$item['icon']" size="24" class="{{ $active ? 'fill-1' : '' }}" />
                <span class="text-label-xs font-label-xs font-medium">{{ $item['label'] }}</span>
            </a>
        @endforeach
    </div>
</nav>
