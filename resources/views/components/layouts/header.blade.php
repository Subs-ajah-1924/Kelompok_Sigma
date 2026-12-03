@props(['sidebarExpanded' => true])

<header 
    class="hidden lg:flex fixed top-0 left-sidebar right-0 h-header bg-primary dark:bg-primary text-white z-header px-8 items-center justify-between shadow-sm dark:shadow-none border-b-0" 
    :class="!desktop.sidebarExpanded ? 'lg:!left-0' : ''">
    <div class="flex items-center gap-4 flex-1">
        <button 
            @click="desktop.sidebarExpanded = !desktop.sidebarExpanded" 
            class="p-2 text-white dark:text-slate-300 hover:bg-white/10 rounded-lg transition-colors"
            aria-label="Toggle sidebar"
            :aria-expanded="desktop.sidebarExpanded">
            <x-ui.icon name="menu" size="24" />
        </button>
        <x-features.search-bar />
    </div>
    <div class="flex items-center gap-4">
        <x-features.notification-dropdown />
        <x-features.profile-dropdown />
    </div>
</header>
