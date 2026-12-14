<div x-data="{ query: @js(request('q', '')), results: [], open: false }" class="relative flex w-full max-w-xs items-center lg:w-64 xl:w-72">
    <form method="GET" action="{{ route('tasks.index') }}" class="flex w-full items-center gap-2 rounded-full border border-outline-variant bg-surface-container-low px-4 py-2 transition focus-within:border-primary focus-within:ring-2 focus-within:ring-primary/20" @submit.prevent="window.location.href = '{{ route('tasks.index') }}?q=' + encodeURIComponent(query)">
        <label for="search-input" class="sr-only">Search tasks</label>
        <span class="material-symbols-outlined shrink-0 text-[19px] text-on-surface-variant" aria-hidden="true">search</span>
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
            class="w-full min-w-0 border-0 bg-transparent p-0 font-body-sm text-body-sm text-on-surface placeholder:text-outline focus:outline-none focus:ring-0"
            placeholder="Cari tugas..."
            type="search"
            aria-label="Cari tugas"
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
