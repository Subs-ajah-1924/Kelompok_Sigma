<div x-data="{ query: @js(request('q', '')), results: [], open: false }" class="relative flex items-center w-72">
    <form method="GET" action="{{ route('tasks.index') }}" class="w-full relative flex items-center" @submit.prevent="window.location.href = '{{ route('tasks.index') }}?q=' + encodeURIComponent(query)">
        <label for="search-input" class="sr-only">Search tasks</label>
        <x-ui.icon name="search" size="18" class="absolute left-3 text-white/70 dark:text-outline" />
        <input 
            id="search-input"
            name="q" 
            x-model="query" 
            autocomplete="off" 
            @input.debounce.300ms="
                if (query.trim().length > 0) {
                    fetch('{{ route('tasks.search') }}?q=' + encodeURIComponent(query))
                        .then(res => res.json())
                        .then(data => { results = data; open = true; });
                } else { open = false; results = []; }
            " 
            @focus="if (query.trim().length > 0) open = true" 
            class="w-full h-10 pl-9 pr-4 rounded-xl bg-white/10 dark:bg-slate-800 text-white dark:text-on-surface placeholder:text-white/60 dark:placeholder:text-outline font-body-sm text-body-sm focus:outline-none focus:ring-2 focus:ring-white dark:focus:ring-[color:var(--color-primary-container)] transition-all border border-transparent focus:border-white" 
            placeholder="Cari tugas..." 
            type="text"
            aria-label="Search tasks"
            aria-autocomplete="list"
            aria-controls="search-results"
            :aria-expanded="open">
    </form>
    
    <div 
        x-show="open" 
        @click.away="open = false" 
        id="search-results"
        role="listbox"
        class="absolute left-0 top-12 w-full bg-surface-container-lowest text-on-surface rounded-xl shadow-xl border border-surface-container-high z-dropdown overflow-hidden" 
        style="display:none;">
        <template x-if="results.length > 0">
            <div class="flex flex-col py-1">
                <template x-for="item in results" :key="item.id">
                    <a :href="'/tasks/' + item.id" class="px-4 py-2 hover:bg-surface-container-low text-sm font-medium truncate" x-text="item.title" role="option"></a>
                </template>
            </div>
        </template>
        <template x-if="results.length === 0">
            <div class="px-4 py-3 text-xs text-on-surface-variant">Tidak ada tugas ditemukan</div>
        </template>
    </div>
</div>
