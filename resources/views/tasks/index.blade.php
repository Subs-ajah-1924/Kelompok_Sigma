<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-surface-container text-primary-container shadow-xs">
                <span class="material-symbols-outlined text-[24px]" aria-hidden="true">task_alt</span>
            </div>
            <h1 class="font-headline-lg text-headline-lg font-bold tracking-tight text-on-surface">Daftar Tugas</h1>
        </div>
    </x-slot>

    @php
        $hasActiveFilter = filled($filters['q'] ?? null)
            || filled($filters['course_id'] ?? null)
            || filled($filters['difficulty'] ?? null);
    @endphp

    <div class="space-y-5">
        <form method="GET" action="{{ route('tasks.index') }}" class="flex flex-wrap items-center justify-between gap-3" aria-label="Filter daftar tugas">
            <div class="flex min-w-0 flex-1 flex-wrap items-center gap-2.5">
                <label class="flex h-11 min-w-[200px] flex-1 items-center gap-2 rounded-xl border border-outline-variant bg-surface-container-lowest px-3 text-on-surface-variant shadow-xs sm:max-w-xs">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">search</span>
                    <span class="sr-only">Cari tugas</span>
                    <input
                        type="search"
                        name="q"
                        value="{{ $filters['q'] ?? '' }}"
                        placeholder="Cari tugas..."
                        class="min-w-0 flex-1 border-0 bg-transparent p-0 font-body-sm text-body-sm text-on-surface placeholder:text-outline focus:outline-none focus:ring-0">
                </label>

                <label class="inline-flex h-11 min-w-[170px] flex-1 items-center gap-2 rounded-xl border border-outline-variant bg-surface-container-lowest px-3 text-on-surface-variant shadow-xs sm:flex-none">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">book_2</span>
                    <span class="sr-only">Filter mata kuliah</span>
                    <select
                        name="course_id"
                        onchange="this.form.submit()"
                        class="min-w-0 flex-1 border-0 bg-transparent py-0 pl-0 pr-7 font-body-sm text-body-sm font-medium text-on-surface focus:outline-none focus:ring-0">
                        <option value="">Semua Mata Kuliah</option>
                        @foreach ($courses as $course)
                            <option value="{{ $course->id }}" @selected((string) ($filters['course_id'] ?? '') === (string) $course->id)>{{ $course->name }}</option>
                        @endforeach
                    </select>
                </label>

                <label class="inline-flex h-11 min-w-[155px] flex-1 items-center gap-2 rounded-xl border border-outline-variant bg-surface-container-lowest px-3 text-on-surface-variant shadow-xs sm:flex-none">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">flag</span>
                    <span class="sr-only">Filter tingkat kesulitan</span>
                    <select
                        name="difficulty"
                        onchange="this.form.submit()"
                        class="min-w-0 flex-1 border-0 bg-transparent py-0 pl-0 pr-7 font-body-sm text-body-sm font-medium text-on-surface focus:outline-none focus:ring-0">
                        <option value="">Semua Kesulitan</option>
                        <option value="mudah" @selected(($filters['difficulty'] ?? '') === 'mudah')>Mudah</option>
                        <option value="sedang" @selected(($filters['difficulty'] ?? '') === 'sedang')>Sedang</option>
                        <option value="sulit" @selected(($filters['difficulty'] ?? '') === 'sulit')>Sulit</option>
                    </select>
                </label>

                <button type="submit" class="inline-flex h-11 items-center justify-center rounded-xl border border-outline-variant bg-surface-container-lowest px-3.5 font-label-md text-label-md font-medium text-on-surface shadow-xs transition hover:bg-surface-container-low sm:hidden">
                    Terapkan
                </button>

                @if ($hasActiveFilter)
                    <a href="{{ route('tasks.index') }}" class="inline-flex h-11 items-center gap-1.5 rounded-xl px-3 font-label-sm text-label-sm font-semibold text-primary transition hover:bg-primary/10">
                        <span class="material-symbols-outlined text-[17px]" aria-hidden="true">restart_alt</span>
                        <span>Reset</span>
                    </a>
                @endif
            </div>

            <a href="{{ route('tasks.create') }}" class="inline-flex h-11 w-full shrink-0 items-center justify-center gap-2 rounded-xl bg-primary px-4 font-label-lg text-label-lg font-semibold text-on-primary shadow-sm transition hover:brightness-95 active:scale-[0.98] sm:w-auto">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">add</span>
                <span>Tambah Tugas</span>
            </a>
        </form>

        @if ($tasks->isEmpty())
            <div class="rounded-2xl border border-dashed border-outline-variant/80 bg-surface-container-lowest px-6 py-14 text-center shadow-xs">
                <span class="material-symbols-outlined text-[44px] text-outline" aria-hidden="true">task_alt</span>
                @if ($hasActiveFilter)
                    <p class="mt-3 font-title-md text-title-md font-semibold text-on-surface">Tidak ada tugas yang cocok</p>
                    <p class="mt-1 font-body-sm text-body-sm text-on-surface-variant">Coba ubah filter mata kuliah, tingkat kesulitan, atau kata kunci pencarian.</p>
                    <a href="{{ route('tasks.index') }}" class="mt-4 inline-flex h-10 items-center gap-2 rounded-xl bg-primary/10 px-4 font-label-md text-label-md font-semibold text-primary transition hover:bg-primary/15">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">restart_alt</span>
                        <span>Reset Filter</span>
                    </a>
                @else
                    <p class="mt-3 font-title-md text-title-md font-semibold text-on-surface">Belum ada tugas</p>
                    <p class="mt-1 font-body-sm text-body-sm text-on-surface-variant">Mulai catat tugas kuliahmu supaya semua tenggat tetap terpantau.</p>
                    <a href="{{ route('tasks.create') }}" class="mt-4 inline-flex h-10 items-center gap-2 rounded-xl bg-primary px-4 font-label-md text-label-md font-semibold text-on-primary shadow-sm transition hover:brightness-95">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
                        <span>Tambah Sekarang</span>
                    </a>
                @endif
            </div>
        @else
            <div class="task-masonry" aria-label="Daftar kartu tugas">
                @foreach ($tasks as $task)
                    @php
                        $accentDotClass = match ($task->difficulty->value) {
                            'mudah' => 'bg-emerald-500',
                            'sedang' => 'bg-amber-400',
                            default => 'bg-rose-500',
                        };
                        $accentBarClass = match ($task->difficulty->value) {
                            'mudah' => 'bg-emerald-500',
                            'sedang' => 'bg-amber-400',
                            default => 'bg-rose-500',
                        };
                        $statusChipClass = match ($task->status->value) {
                            'todo' => 'bg-surface-container text-on-surface-variant',
                            'in_progress' => 'bg-amber-100/80 text-amber-800 dark:bg-amber-950/60 dark:text-amber-300',
                            default => 'bg-emerald-100/80 text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300',
                        };
                        $progress = match ($task->status->value) {
                            'in_progress' => 60,
                            'done' => 100,
                            default => 0,
                        };

                        $nowStart = now()->startOfDay();
                        $deadlineDay = $task->deadline->copy()->startOfDay();
                        $daysDiff = (int) $nowStart->diffInDays($deadlineDay, false);

                        if ($task->status->value === 'done') {
                            $dueText = 'Selesai · '.$task->deadline->translatedFormat('d M');
                            $dueToneClass = 'text-emerald-600 dark:text-emerald-400';
                        } elseif ($daysDiff < 0) {
                            $dueText = 'Terlambat '.abs($daysDiff).' hari';
                            $dueToneClass = 'text-error font-medium';
                        } elseif ($daysDiff === 0) {
                            $dueText = 'Hari ini, '.$task->deadline->format('H:i');
                            $dueToneClass = 'text-amber-600 dark:text-amber-400 font-medium';
                        } elseif ($daysDiff === 1) {
                            $dueText = 'Besok, '.$task->deadline->format('H:i');
                            $dueToneClass = 'text-amber-600 dark:text-amber-400';
                        } elseif ($daysDiff <= 7) {
                            $dueText = 'Tenggat '.$daysDiff.' hari lagi';
                            $dueToneClass = 'text-outline';
                        } else {
                            $dueText = $task->deadline->translatedFormat('d M Y');
                            $dueToneClass = 'text-outline';
                        }

                        $courseName = $task->course?->name ?: null;
                        $courseColor = $task->course?->color ?: null;
                        $courseInitials = $courseName
                            ? \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(preg_replace('/[^A-Za-z0-9]/', '', $task->course?->code ?: $courseName), 0, 2))
                            : null;
                    @endphp
                    <article class="task-card group flex flex-col gap-3 rounded-2xl border border-outline-variant/45 bg-surface-container-lowest p-4 shadow-[0_2px_10px_-3px_rgb(19_27_46/0.07)] transition duration-200 hover:-translate-y-0.5 hover:border-primary/30 hover:shadow-[0_12px_24px_-10px_rgb(19_27_46/0.14)] dark:border-outline-variant/60 dark:shadow-none dark:hover:border-primary/40 sm:p-5">
                        <header class="flex items-start justify-between gap-3">
                            <div class="flex min-w-0 items-start gap-2.5">
                                <span class="mt-[7px] h-2 w-2 shrink-0 rounded-full {{ $accentDotClass }}" aria-hidden="true"></span>
                                <h2 class="min-w-0 font-title-md text-[15px] font-semibold leading-snug text-on-surface">
                                    <a href="{{ route('tasks.show', $task) }}" class="task-card-link transition-colors group-hover:text-primary">{{ $task->title }}</a>
                                </h2>
                            </div>

                            <span class="shrink-0 rounded-full px-2 py-0.5 font-label-xs text-[11px] font-semibold {{ $statusChipClass }}">
                                {{ $task->status->label() }}
                            </span>
                        </header>

                        @if (filled($task->description))
                            <p class="task-card-description font-body-sm text-[13.5px] leading-relaxed text-on-surface-variant">{{ $task->description }}</p>
                        @endif

                        <div class="space-y-2.5 pt-0.5">
                            <div class="flex items-center justify-between gap-2 text-xs">
                                <span class="inline-flex items-center gap-1.5 {{ $dueToneClass }}">
                                    <span class="material-symbols-outlined text-[15px]" aria-hidden="true">schedule</span>
                                    <span>{{ $dueText }}</span>
                                </span>
                                <span class="inline-flex shrink-0 items-center gap-1 font-medium text-outline">
                                    <span class="material-symbols-outlined text-[14px]" aria-hidden="true">flag</span>
                                    <span>{{ $task->difficulty->label() }}</span>
                                </span>
                            </div>

                            <div
                                class="h-[3px] w-full overflow-hidden rounded-full bg-surface-container-high dark:bg-surface-container-highest"
                                role="progressbar"
                                aria-label="Progress tugas"
                                aria-valuemin="0"
                                aria-valuemax="100"
                                aria-valuenow="{{ $progress }}">
                                <div class="h-full rounded-full transition-[width] duration-300 {{ $accentBarClass }}" style="width: {{ $progress }}%"></div>
                            </div>
                        </div>

                        <footer class="flex items-center justify-between gap-2 pt-0.5">
                            @if ($courseName)
                                <div class="flex min-w-0 items-center gap-2">
                                    <span
                                        class="inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-full text-[10px] font-bold tracking-tight {{ $courseColor ? '' : 'bg-primary/10 text-primary' }}"
                                        @if ($courseColor) style="background-color: {{ $courseColor }}22; color: {{ $courseColor }};" @endif
                                        aria-hidden="true">{{ $courseInitials }}</span>
                                    <span class="truncate font-label-xs text-xs font-medium text-on-surface-variant">{{ $courseName }}</span>
                                </div>
                            @else
                                <div class="flex min-w-0 items-center gap-2 text-outline">
                                    <span class="inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-surface-container text-outline" aria-hidden="true">
                                        <span class="material-symbols-outlined text-[14px]">book_2</span>
                                    </span>
                                    <span class="truncate font-label-xs text-xs">Tanpa mata kuliah</span>
                                </div>
                            @endif

                            <button
                                id="task-card-trigger-{{ $task->id }}"
                                type="button"
                                class="task-menu-trigger inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-lg text-outline transition hover:bg-surface-container hover:text-on-surface focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                                aria-label="Aksi untuk {{ $task->title }}"
                                aria-haspopup="menu"
                                aria-expanded="false"
                                commandfor="task-card-menu-{{ $task->id }}"
                                command="toggle-popover">
                                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">more_horiz</span>
                            </button>
                            <div id="task-card-menu-{{ $task->id }}" popover="auto" class="task-card-menu">
                                <div focusgroup="menu nomemory" aria-labelledby="task-card-trigger-{{ $task->id }}" class="flex flex-col gap-0.5">
                                    <a href="{{ route('tasks.show', $task) }}" class="flex items-center gap-2 rounded-lg px-2.5 py-2 text-left text-xs font-medium text-on-surface transition hover:bg-surface-container-low focus-visible:bg-surface-container-low focus-visible:outline-none">
                                        <span class="material-symbols-outlined text-[16px] text-on-surface-variant" aria-hidden="true">visibility</span>
                                        <span>Lihat Detail</span>
                                    </a>
                                    <a href="{{ route('tasks.edit', $task) }}" class="flex items-center gap-2 rounded-lg px-2.5 py-2 text-left text-xs font-medium text-on-surface transition hover:bg-surface-container-low focus-visible:bg-surface-container-low focus-visible:outline-none">
                                        <span class="material-symbols-outlined text-[16px] text-on-surface-variant" aria-hidden="true">edit</span>
                                        <span>Edit Tugas</span>
                                    </a>
                                    <hr class="my-1 border-outline-variant/50">
                                    @foreach (['todo' => 'To Do', 'in_progress' => 'In Progress', 'done' => 'Done'] as $targetStatus => $targetLabel)
                                        @if ($targetStatus !== $task->status->value)
                                            <form method="POST" action="{{ route('tasks.status', $task) }}">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="{{ $targetStatus }}">
                                                <button type="submit" class="flex w-full items-center gap-2 rounded-lg px-2.5 py-2 text-left text-xs font-medium text-on-surface transition hover:bg-surface-container-low focus-visible:bg-surface-container-low focus-visible:outline-none">
                                                    <span class="material-symbols-outlined text-[16px] text-primary" aria-hidden="true">sync_alt</span>
                                                    <span>Ubah ke {{ $targetLabel }}</span>
                                                </button>
                                            </form>
                                        @endif
                                    @endforeach
                                    <hr class="my-1 border-outline-variant/50">
                                    <form method="POST" action="{{ route('tasks.destroy', $task) }}" onsubmit="return confirm('Hapus tugas ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="flex w-full items-center gap-2 rounded-lg px-2.5 py-2 text-left text-xs font-medium text-error transition hover:bg-error-container/40 focus-visible:bg-error-container/40 focus-visible:outline-none">
                                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">delete</span>
                                            <span>Hapus Tugas</span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </footer>
                    </article>
                @endforeach
            </div>

            <div class="pt-2">
                {{ $tasks->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
