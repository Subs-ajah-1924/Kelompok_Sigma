@props(['items' => []])

<div class="lg:hidden fixed top-0 inset-x-0 z-mobile-header bg-surface-container-lowest dark:bg-dark-surface border-b border-outline-variant dark:border-slate-800 flex items-center justify-between px-4 h-header">
    <button 
        @click="mobile.sidebarOpen = true" 
        class="p-2 text-on-surface-variant" 
        aria-label="Open menu"
        aria-expanded="false"
        aria-controls="mobile-sidebar">
        <x-ui.icon name="menu" size="24" />
    </button>
    <a href="{{ route('dashboard') }}" class="font-headline-sm text-headline-sm font-bold text-primary">TasKuy</a>
    <div class="w-10"></div>
</div>

<!-- Mobile drawer overlay -->
<div 
    x-show="mobile.sidebarOpen" 
    x-transition.opacity 
    @click="mobile.sidebarOpen = false" 
    class="lg:hidden fixed inset-0 bg-black/40 z-mobile-overlay backdrop-blur-sm" 
    style="display:none;"
    aria-hidden="true"></div>

<!-- Mobile drawer -->
<aside 
    x-show="mobile.sidebarOpen" 
    x-transition:enter="transition ease-out duration-200" 
    x-transition:enter-start="-translate-x-full" 
    x-transition:enter-end="translate-x-0" 
    x-transition:leave="transition ease-in duration-150" 
    x-transition:leave-start="translate-x-0" 
    x-transition:leave-end="-translate-x-full" 
    class="lg:hidden fixed inset-y-0 left-0 z-mobile-drawer w-sidebar bg-inverse-surface dark:bg-dark-surface text-inverse-on-surface dark:text-slate-200 flex flex-col px-4 py-5 overflow-y-auto" 
    style="display:none;"
    id="mobile-sidebar"
    role="dialog"
    aria-modal="true"
    aria-label="Mobile navigation">
    
    <div class="flex items-center justify-between mb-4">
        <span class="font-headline-sm text-headline-sm font-bold">TasKuy</span>
        <button 
            @click="mobile.sidebarOpen = false" 
            class="p-1 text-outline-variant"
            aria-label="Close menu">
            <x-ui.icon name="close" size="20" />
        </button>
    </div>
    
    <nav class="flex flex-col gap-1" role="navigation" aria-label="Mobile main navigation">
        @foreach($items as $item)
            <a href="{{ route($item['route']) }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-label-lg text-label-lg text-outline-variant dark:text-slate-400 hover:bg-surface-container-highest/10 dark:hover:bg-slate-800/60 hover:text-inverse-on-surface dark:hover:text-slate-100 transition-all">
                <x-ui.icon :name="$item['icon']" size="20" />
                <span>{{ $item['label'] }}</span>
            </a>
        @endforeach
    </nav>
</aside>
