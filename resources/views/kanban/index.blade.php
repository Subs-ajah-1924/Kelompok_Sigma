<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-surface-container text-primary-container shadow-xs">
                <span class="material-symbols-outlined text-[24px]">view_kanban</span>
            </div>
            <h1 class="font-headline-lg text-headline-lg font-bold tracking-tight text-on-surface">Kanban Board</h1>
        </div>
    </x-slot>

    <div class="mb-5 flex flex-wrap items-center justify-between gap-3" data-kanban-toolbar>
        <div class="flex min-w-0 flex-1 flex-wrap items-center gap-2 sm:flex-none">
            <label class="flex h-11 min-w-[220px] flex-1 items-center gap-2 rounded-xl border border-outline-variant bg-surface-container-lowest px-3 text-on-surface-variant shadow-xs sm:w-64 sm:flex-none">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">search</span>
                <span class="sr-only">Cari tugas Kanban</span>
                <input type="search" data-kanban-search placeholder="Cari tugas..." class="min-w-0 flex-1 border-0 bg-transparent p-0 font-body-md text-body-md text-on-surface placeholder:text-on-surface-variant focus:outline-none focus:ring-0">
            </label>

            <div class="relative">
                <button type="button" data-filter-toggle aria-expanded="false" aria-controls="kanban-filter-menu" class="inline-flex h-11 items-center gap-2 rounded-xl border border-outline-variant bg-surface-container-lowest px-3.5 font-label-lg text-label-lg font-medium text-on-surface shadow-xs transition hover:bg-surface-container-low">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">filter_list</span>
                    <span>Filter</span>
                </button>
                <div id="kanban-filter-menu" data-filter-menu hidden class="absolute left-0 top-full z-20 mt-2 w-48 rounded-xl border border-outline-variant bg-surface-container-lowest p-1.5 shadow-lg">
                    @foreach ([['value' => '', 'label' => 'Semua tingkat'], ['value' => 'mudah', 'label' => 'Mudah'], ['value' => 'sedang', 'label' => 'Sedang'], ['value' => 'sulit', 'label' => 'Tinggi']] as $difficultyOption)
                        <button type="button" data-difficulty-option="{{ $difficultyOption['value'] }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}" class="flex w-full items-center rounded-lg px-3 py-2 text-left font-body-md text-body-md transition hover:bg-surface-container-low {{ $loop->first ? 'bg-primary-container/20 font-semibold text-primary' : 'text-on-surface' }}">
                            {{ $difficultyOption['label'] }}
                        </button>
                    @endforeach
                </div>
            </div>
        </div>

        <a href="{{ route('tasks.create') }}" class="inline-flex h-11 w-full items-center justify-center gap-2 rounded-xl bg-primary px-4 font-label-lg text-label-lg font-semibold text-on-primary shadow-sm transition hover:brightness-95 sm:w-auto">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">add</span>
            <span>Tambah Tugas</span>
        </a>
    </div>

    <div id="kanban-board" class="grid min-w-0 grid-cols-1 gap-4 md:grid-cols-3 md:gap-5">
        @foreach ([
            'todo' => ['label' => 'To Do', 'tone' => 'rose', 'dot' => 'bg-rose-500'],
            'in_progress' => ['label' => 'In Progress', 'tone' => 'amber', 'dot' => 'bg-amber-500'],
            'done' => ['label' => 'Done', 'tone' => 'emerald', 'dot' => 'bg-emerald-500'],
        ] as $status => $column)
            @php
                $toneClasses = match ($column['tone']) {
                    'rose' => 'border-rose-200 bg-rose-50 dark:border-rose-900/60 dark:bg-rose-950/25',
                    'amber' => 'border-amber-200 bg-amber-50 dark:border-amber-900/60 dark:bg-amber-950/25',
                    default => 'border-emerald-200 bg-emerald-50 dark:border-emerald-900/60 dark:bg-emerald-950/25',
                };
            @endphp
            <section class="flex min-w-0 flex-col gap-3 rounded-2xl border p-3 sm:p-4 {{ $toneClasses }}" aria-labelledby="kanban-{{ $status }}">
                <div class="flex items-center justify-between px-1 py-1">
                    <div class="flex min-w-0 items-center gap-2.5">
                        <span class="h-2.5 w-2.5 shrink-0 rounded-full {{ $column['dot'] }}" aria-hidden="true"></span>
                        <h2 id="kanban-{{ $status }}" class="font-title-md text-title-md font-semibold text-on-surface">{{ $column['label'] }}</h2>
                    </div>
                    <span class="kanban-count inline-flex min-w-7 items-center justify-center rounded-full bg-surface-container-lowest px-2 py-1 font-label-sm text-label-sm font-semibold text-on-surface-variant shadow-xs">{{ $columns[$status]->count() }}</span>
                </div>

                <div class="kanban-column flex min-h-[180px] flex-col gap-3 rounded-xl transition-colors" data-status="{{ $status }}" aria-label="Tugas {{ $column['label'] }}">
                    @forelse ($columns[$status] as $task)
                        @php
                            $difficultyClasses = match ($task->difficulty->value) {
                                'mudah' => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300',
                                'sedang' => 'bg-amber-100 text-amber-700 dark:bg-amber-900/40 dark:text-amber-300',
                                default => 'bg-rose-100 text-rose-700 dark:bg-rose-900/40 dark:text-rose-300',
                            };
                            $progress = match ($status) {
                                'in_progress' => 60,
                                'done' => 100,
                                default => 0,
                            };
                            $searchableText = \Illuminate\Support\Str::lower($task->title.' '.($task->description ?? '').' '.($task->course?->name ?? ''));
                        @endphp
                        <article class="kanban-card flex cursor-grab flex-col gap-3 rounded-xl border border-surface-container-high bg-surface-container-lowest p-4 shadow-xs transition hover:-translate-y-0.5 hover:shadow-md active:cursor-grabbing" data-task-id="{{ $task->id }}" data-search-text="{{ $searchableText }}" data-difficulty="{{ $task->difficulty->value }}" data-progress="{{ $progress }}">
                            <div class="flex items-start justify-between gap-2">
                                <span class="inline-flex w-fit items-center rounded-full px-2.5 py-1 font-label-sm text-label-sm font-semibold {{ $difficultyClasses }}">{{ $task->difficulty->label() }}</span>
                                <span class="font-label-sm text-label-sm text-on-surface-variant">{{ $task->deadline->format('d M') }}</span>
                            </div>
                            <a href="{{ route('tasks.show', $task) }}" class="font-title-md text-title-md font-semibold leading-snug text-on-surface transition hover:text-primary">{{ $task->title }}</a>
                            <p class="font-body-sm text-body-sm text-on-surface-variant">{{ $task->description ?: 'Belum ada deskripsi tugas.' }}</p>
                            <div class="space-y-1.5">
                                <div class="flex items-center justify-between font-label-sm text-label-sm text-on-surface-variant">
                                    <span>Progress</span>
                                    <span data-progress-label>{{ $progress }}%</span>
                                </div>
                                <div class="h-2 overflow-hidden rounded-full bg-surface-container-high">
                                    <div data-progress-bar class="h-full rounded-full bg-emerald-500 transition-[width] duration-300" style="width: {{ $progress }}%"></div>
                                </div>
                            </div>
                            <div class="flex items-center gap-2 border-t border-outline-variant/60 pt-3">
                                <span class="material-symbols-outlined text-[18px] text-on-surface-variant" aria-hidden="true">book_2</span>
                                <span class="truncate font-body-sm text-body-sm text-on-surface-variant">{{ $task->course?->name ?? 'Tanpa mata kuliah' }}</span>
                            </div>
                        </article>
                    @empty
                        <div class="kanban-empty rounded-xl border border-dashed border-outline-variant/80 bg-surface-container-lowest/60 px-4 py-8 text-center font-body-sm text-body-sm text-on-surface-variant" data-empty-state>
                            Tidak ada tugas di kolom ini.
                        </div>
                    @endforelse
                    <div class="kanban-filter-empty hidden rounded-xl border border-dashed border-outline-variant/80 bg-surface-container-lowest/60 px-4 py-8 text-center font-body-sm text-body-sm text-on-surface-variant">
                        Tidak ada tugas yang cocok.
                    </div>
                </div>
            </section>
        @endforeach
    </div>
</x-app-layout>
