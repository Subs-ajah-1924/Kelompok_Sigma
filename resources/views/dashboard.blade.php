<x-app-layout>
    <x-slot name="header">
        @php
            $unreadNotificationCount = auth()->user()->tasks()
                ->where('status', '!=', 'done')
                ->where('is_read', false)
                ->count();
        @endphp

        <div class="-mt-12 flex flex-wrap items-center justify-between gap-5 border-b border-outline-variant/50 pb-5 lg:mt-0">
            <div class="flex min-w-0 items-center gap-3">
                <button
                    type="button"
                    @click="desktop.sidebarExpanded = !desktop.sidebarExpanded"
                    :aria-expanded="desktop.sidebarExpanded"
                    aria-label="Toggle sidebar"
                    class="hidden h-10 w-10 shrink-0 items-center justify-center rounded-full text-on-surface-variant transition hover:bg-surface-container-low hover:text-on-surface lg:inline-flex">
                    <x-ui.icon name="menu" size="20" />
                </button>
                <div class="min-w-0">
                    <h1 class="font-headline-lg text-headline-lg font-bold tracking-tight text-on-surface">Dashboard</h1>
                    <p class="mt-1 flex flex-wrap items-center gap-x-2 gap-y-1 font-body-sm text-body-sm text-on-surface-variant">
                        <span>Halo, {{ auth()->user()->name }}!</span>
                        <span class="text-outline" aria-hidden="true">•</span>
                        <span>{{ now()->translatedFormat('l, d F Y') }}</span>
                    </p>
                </div>
            </div>

            <div class="flex min-w-0 flex-1 items-center justify-end gap-2 sm:gap-3 lg:flex-initial">
                <div class="hidden sm:block">
                    <x-features.search-bar />
                </div>

                <a href="{{ route('notifications.index') }}" class="relative hidden h-10 w-10 shrink-0 items-center justify-center rounded-full border border-outline-variant bg-surface-container-low text-on-surface-variant transition hover:bg-surface-container hover:text-primary lg:inline-flex" aria-label="Notifikasi{{ $unreadNotificationCount > 0 ? ', '.$unreadNotificationCount.' belum dibaca' : '' }}">
                    <span class="material-symbols-outlined" aria-hidden="true">notifications</span>
                    @if ($unreadNotificationCount > 0)
                        <span class="absolute right-2 top-2 h-2 w-2 rounded-full bg-error" aria-hidden="true"></span>
                    @endif
                </a>

                <a href="{{ route('profile.edit') }}" class="hidden min-w-0 items-center gap-2 rounded-full border border-outline-variant bg-surface-container-low py-1 pl-1 pr-3 transition hover:bg-surface-container sm:gap-2.5 sm:pr-4 lg:inline-flex">
                    <x-ui.avatar :user="auth()->user()" size="sm" class="shrink-0" />
                    <span class="max-w-28 truncate font-label-md text-label-md font-semibold text-on-surface">{{ auth()->user()->name }}</span>
                </a>
            </div>
        </div>
    </x-slot>

    @php
        $timelineStart = now()->startOfDay();
        $timelineDays = collect(range(0, 6))->map(fn ($dayOffset) => $timelineStart->copy()->addDays($dayOffset));
        $totalForChart = max($totalTasks, 1);
        $donePercentage = round(($doneCount / $totalForChart) * 100, 1);
        $inProgressPercentage = round(($inProgressCount / $totalForChart) * 100, 1);
        $todoPercentage = round(($todoCount / $totalForChart) * 100, 1);
    @endphp

    <div class="space-y-6">
        @if ($overdueCount > 0)
            <div class="flex items-center gap-3 rounded-2xl border border-error/30 bg-error-container/40 p-4 text-on-error-container dark:border-rose-700 dark:bg-rose-900/20 dark:text-rose-300">
                <span class="material-symbols-outlined shrink-0 text-[22px] text-error" aria-hidden="true">warning</span>
                <p class="font-body-sm text-body-sm">Ada <strong>{{ $overdueCount }} tugas</strong> yang sudah melewati deadline.</p>
                <a href="{{ route('tasks.index', ['status' => 'todo']) }}" class="ml-auto shrink-0 font-label-sm text-label-sm font-semibold text-error hover:underline">Lihat</a>
            </div>
        @endif

        <main class="grid grid-cols-1 items-start gap-6 xl:grid-cols-12" aria-label="Ringkasan dashboard">
            <div class="flex min-w-0 flex-col gap-6 xl:col-span-8">
                <section class="grid grid-cols-3 items-stretch gap-2 sm:gap-4" aria-label="Ringkasan tugas">
                    @foreach ([
                        ['key' => 'todo', 'label' => 'Belum Dimulai', 'short_label' => 'To Do', 'value' => $todoCount, 'hint' => 'Menunggu dikerjakan', 'icon' => 'assignment', 'mobile_order' => 'order-1 sm:order-none', 'mobile_styles' => 'border-rose-200 bg-rose-100 text-rose-900 dark:border-rose-800 dark:bg-rose-900/40 dark:text-rose-100', 'desktop_styles' => 'sm:border-rose-200 sm:bg-rose-50 sm:text-rose-950 sm:dark:border-rose-900 sm:dark:bg-rose-950/40 sm:dark:text-rose-100', 'icon_styles' => 'text-rose-700 sm:text-rose-700 sm:dark:text-rose-300'],
                        ['key' => 'in_progress', 'label' => 'Sedang Dikerjakan', 'short_label' => 'Proses', 'value' => $inProgressCount, 'hint' => 'Dalam proses', 'icon' => 'autorenew', 'mobile_order' => 'order-2 sm:order-none', 'mobile_styles' => 'border-amber-200 bg-amber-100 text-amber-950 dark:border-amber-800 dark:bg-amber-900/40 dark:text-amber-100', 'desktop_styles' => 'sm:border-amber-200 sm:bg-amber-50 sm:text-amber-950 sm:dark:border-amber-900 sm:dark:bg-amber-950/40 sm:dark:text-amber-100', 'icon_styles' => 'text-amber-700 sm:text-amber-700 sm:dark:text-amber-300'],
                        ['key' => 'done', 'label' => 'Tugas Selesai', 'short_label' => 'Selesai', 'value' => $doneCount, 'hint' => 'Sudah diselesaikan', 'icon' => 'check_circle', 'mobile_order' => 'order-3 sm:order-none', 'mobile_styles' => 'border-emerald-200 bg-emerald-100 text-emerald-950 dark:border-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-100', 'desktop_styles' => 'sm:border-emerald-200 sm:bg-emerald-50 sm:text-emerald-950 sm:dark:border-emerald-900 sm:dark:bg-emerald-950/40 sm:dark:text-emerald-100', 'icon_styles' => 'text-emerald-700 sm:text-emerald-700 sm:dark:text-emerald-300'],
                    ] as $card)
                        <article class="{{ $card['mobile_order'] }} flex aspect-square min-w-0 h-full flex-col justify-between gap-2 rounded-none border p-3 {{ $card['mobile_styles'] }} sm:aspect-auto sm:gap-5 sm:rounded-2xl sm:p-5 {{ $card['desktop_styles'] }}">
                            <div class="flex items-center justify-between gap-3">
                                <h2 class="min-w-0 font-label-sm text-label-sm font-semibold sm:font-title-md sm:text-title-md">
                                    <span class="sm:hidden">{{ $card['short_label'] }}</span>
                                    <span class="hidden sm:inline">{{ $card['label'] }}</span>
                                </h2>
                                <span class="material-symbols-outlined {{ $card['icon_styles'] }}" aria-hidden="true">{{ $card['icon'] }}</span>
                            </div>
                            <div class="flex items-end justify-between gap-3">
                                <span class="text-2xl font-bold tabular-nums sm:font-display-lg sm:text-display-lg">{{ $card['value'] }}</span>
                                <span class="hidden pb-1 text-right font-label-sm text-label-sm opacity-80 sm:block">{{ $card['hint'] }}</span>
                            </div>
                        </article>
                    @endforeach
                </section>

                <section x-data="{ taskFilter: 'all' }" class="rounded-2xl border border-surface-container-high bg-surface-container-lowest p-4 shadow-xs sm:p-6" aria-labelledby="dashboard-tasks-title">
                    <div class="mb-5 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <h2 id="dashboard-tasks-title" class="font-headline-md text-headline-md font-semibold text-on-surface">Tugas</h2>
                            <p class="mt-1 font-body-sm text-body-sm text-on-surface-variant">Pantau tugas terbaru dan status pengerjaannya.</p>
                        </div>
                        <div class="flex flex-wrap gap-2" role="group" aria-label="Filter tugas">
                            @foreach ([['key' => 'all', 'label' => 'Semua'], ['key' => 'todo', 'label' => 'To Do'], ['key' => 'in_progress', 'label' => 'In Progress'], ['key' => 'done', 'label' => 'Selesai']] as $filter)
                                <button
                                    type="button"
                                    @click="taskFilter = '{{ $filter['key'] }}'"
                                    :aria-pressed="taskFilter === '{{ $filter['key'] }}'"
                                    :class="taskFilter === '{{ $filter['key'] }}' ? 'border-primary bg-primary text-on-primary' : 'border-outline-variant bg-surface-container-low text-on-surface-variant hover:bg-surface-container'"
                                    class="rounded-full border px-3 py-1.5 font-label-sm text-label-sm font-semibold transition-colors">
                                    {{ $filter['label'] }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    @if ($recentTasks->isEmpty())
                        <div class="rounded-xl border border-dashed border-outline-variant bg-surface-container-low/50 px-5 py-10 text-center">
                            <span class="material-symbols-outlined text-3xl text-outline" aria-hidden="true">task_alt</span>
                            <p class="mt-2 font-title-md text-title-md font-semibold text-on-surface">Belum ada tugas</p>
                            <p class="mt-1 font-body-sm text-body-sm text-on-surface-variant">Tambahkan tugas pertamamu agar semua aktivitas kuliah lebih teratur.</p>
                            <a href="{{ route('tasks.create') }}" class="mt-4 inline-flex items-center gap-1 font-label-md text-label-md font-semibold text-primary hover:underline">Buat tugas <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_forward</span></a>
                        </div>
                    @else
                        <div class="grid grid-cols-1 items-stretch gap-3 sm:grid-cols-2 2xl:grid-cols-3">
                            @foreach ($recentTasks as $task)
                                @php
                                    $statusStyles = match ($task->status->value) {
                                        'todo' => 'bg-rose-100 text-rose-800 dark:bg-rose-950/50 dark:text-rose-200',
                                        'in_progress' => 'bg-amber-100 text-amber-800 dark:bg-amber-950/50 dark:text-amber-200',
                                        'done' => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950/50 dark:text-emerald-200',
                                    };
                                    $difficultyStyles = match ($task->difficulty->value) {
                                        'mudah' => 'text-emerald-700 dark:text-emerald-300',
                                        'sedang' => 'text-amber-700 dark:text-amber-300',
                                        'sulit' => 'text-error dark:text-rose-300',
                                    };
                                @endphp
                                <a
                                    x-show="taskFilter === 'all' || taskFilter === '{{ $task->status->value }}'"
                                    href="{{ route('tasks.show', $task) }}"
                                    class="flex min-w-0 flex-col justify-between gap-4 rounded-xl border border-outline-variant/70 bg-surface-container-low p-4 transition hover:border-primary/50 hover:bg-surface-container focus:outline-none focus:ring-2 focus:ring-primary/40">
                                    <div class="min-w-0">
                                        <div class="flex flex-wrap items-center justify-between gap-2">
                                            <span class="inline-flex max-w-full items-center gap-1.5 rounded-full bg-primary-container/70 px-2.5 py-1 font-label-sm text-label-sm font-medium text-on-primary-container">
                                                <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-primary" aria-hidden="true"></span>
                                                <span class="truncate">{{ $task->course->name ?? 'Tanpa mata kuliah' }}</span>
                                            </span>
                                            <span class="shrink-0 rounded-full px-2.5 py-1 font-label-sm text-label-sm font-semibold {{ $statusStyles }}">{{ $task->status->label() }}</span>
                                        </div>
                                        <h3 class="mt-3 font-title-md text-title-md font-semibold text-on-surface">{{ $task->title }}</h3>
                                        <p class="mt-1 font-body-sm text-body-sm text-on-surface-variant">{{ $task->description ?: 'Belum ada deskripsi tugas.' }}</p>
                                    </div>
                                    <div class="flex flex-wrap items-center justify-between gap-2 border-t border-outline-variant/60 pt-3 font-label-sm text-label-sm text-on-surface-variant">
                                        <span class="inline-flex items-center gap-1.5"><span class="material-symbols-outlined text-[16px]" aria-hidden="true">calendar_today</span>{{ $task->deadline->translatedFormat('d M, H:i') }}</span>
                                        <span class="font-semibold {{ $difficultyStyles }}">{{ $task->difficulty->label() }}</span>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @endif

                    <a href="{{ route('tasks.index') }}" class="mt-5 inline-flex items-center gap-1 font-label-md text-label-md font-semibold text-primary hover:underline">
                        Lihat semua tugas <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_forward</span>
                    </a>
                </section>

                <section class="rounded-2xl border border-surface-container-high bg-surface-container-lowest p-4 shadow-xs sm:p-6" aria-labelledby="dashboard-calendar-title">
                    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <h2 id="dashboard-calendar-title" class="font-headline-md text-headline-md font-semibold text-on-surface">Kalender Minggu Ini</h2>
                            <p class="mt-1 font-body-sm text-body-sm text-on-surface-variant">Tugas dengan tenggat dalam tujuh hari ke depan.</p>
                        </div>
                        <a href="{{ route('calendar.index') }}" class="inline-flex items-center gap-1 font-label-sm text-label-sm font-semibold text-primary hover:underline">Buka kalender <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_forward</span></a>
                    </div>

                    @if ($upcomingTasks->isEmpty())
                        <div class="rounded-xl bg-surface-container-low px-4 py-8 text-center">
                            <span class="material-symbols-outlined text-2xl text-outline" aria-hidden="true">event_available</span>
                            <p class="mt-2 font-body-sm text-body-sm text-on-surface-variant">Belum ada tenggat untuk tujuh hari ke depan.</p>
                        </div>
                    @else
                        <div class="space-y-4">
                            <div class="grid grid-cols-[minmax(104px,1fr)_minmax(0,2fr)] items-end gap-3">
                                <span class="font-label-sm text-label-sm font-medium text-outline">Tugas</span>
                                <div class="grid grid-cols-7 gap-1 text-center">
                                    @foreach ($timelineDays as $day)
                                        <div class="flex flex-col items-center gap-1">
                                            <span class="font-label-sm text-label-sm text-on-surface-variant">{{ $day->translatedFormat('D') }}</span>
                                            <span class="font-label-sm text-label-sm font-semibold {{ $day->isToday() ? 'text-primary' : 'text-on-surface' }}">{{ $day->format('d') }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            @foreach ($upcomingTasks as $task)
                                @php
                                    $deadlineOffset = min(6, (int) $timelineStart->diffInDays($task->deadline->copy()->startOfDay()));
                                    $timelineStyles = match ($task->status->value) {
                                        'todo' => ['bar' => 'bg-rose-200 dark:bg-rose-900/60', 'marker' => 'bg-rose-600 dark:bg-rose-300'],
                                        'in_progress' => ['bar' => 'bg-amber-200 dark:bg-amber-900/60', 'marker' => 'bg-amber-600 dark:bg-amber-300'],
                                        default => ['bar' => 'bg-emerald-200 dark:bg-emerald-900/60', 'marker' => 'bg-emerald-600 dark:bg-emerald-300'],
                                    };
                                @endphp
                                <div class="grid grid-cols-[minmax(104px,1fr)_minmax(0,2fr)] items-center gap-3">
                                    <div class="min-w-0">
                                        <p class="truncate font-label-sm text-label-sm font-semibold text-on-surface" title="{{ $task->title }}">{{ $task->title }}</p>
                                        <p class="truncate font-label-sm text-label-sm text-on-surface-variant">{{ $task->deadline->translatedFormat('d M, H:i') }}</p>
                                    </div>
                                    <div class="grid grid-cols-7 gap-1" aria-label="Tenggat {{ $task->deadline->translatedFormat('d M') }}">
                                        @foreach ($timelineDays as $dayIndex => $day)
                                            <div class="relative flex h-8 items-center justify-center overflow-hidden rounded-md {{ $dayIndex <= $deadlineOffset ? $timelineStyles['bar'] : 'bg-surface-container-low' }}">
                                                @if ($dayIndex === $deadlineOffset)
                                                    <span class="h-2.5 w-2.5 rounded-full bg-white shadow-sm ring-2 ring-primary" aria-hidden="true"></span>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </section>
            </div>

            <aside class="flex min-w-0 flex-col gap-6 xl:col-span-4" aria-label="Statistik dan tugas selesai">
                <section class="rounded-2xl border border-surface-container-high bg-surface-container-lowest p-5 shadow-xs sm:p-6" aria-labelledby="dashboard-statistics-title">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h2 id="dashboard-statistics-title" class="font-headline-md text-headline-md font-semibold text-on-surface">Statistik Tugas</h2>
                            <p class="mt-1 font-body-sm text-body-sm text-on-surface-variant">Distribusi status seluruh tugas</p>
                        </div>
                        <a href="{{ route('statistics.index') }}" class="rounded-lg p-2 text-on-surface-variant transition hover:bg-surface-container-low hover:text-primary" aria-label="Buka statistik">
                            <span class="material-symbols-outlined" aria-hidden="true">open_in_new</span>
                        </a>
                    </div>

                    <div class="mt-5 grid grid-cols-3 gap-3">
                        @foreach ([
                            ['value' => $doneCount, 'label' => 'Selesai', 'styles' => 'border-emerald-500 text-emerald-700 dark:text-emerald-300'],
                            ['value' => $inProgressCount, 'label' => 'Proses', 'styles' => 'border-amber-500 text-amber-700 dark:text-amber-300'],
                            ['value' => $todoCount, 'label' => 'To Do', 'styles' => 'border-primary text-primary'],
                        ] as $metric)
                            <div class="min-w-0 border-l-2 pl-2.5 {{ $metric['styles'] }}">
                                <p class="font-title-md text-title-md font-bold tabular-nums text-on-surface">{{ $metric['value'] }}<span class="font-label-sm text-label-sm font-normal text-on-surface-variant">/{{ $totalTasks }}</span></p>
                                <p class="mt-0.5 truncate font-label-sm text-label-sm text-on-surface-variant">{{ $metric['label'] }}</p>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-3 flex flex-col items-center">
                        <svg class="h-44 w-44 max-w-full" viewBox="0 0 180 180" role="img" aria-label="{{ $totalTasks }} tugas: {{ $doneCount }} selesai, {{ $inProgressCount }} sedang dikerjakan, {{ $todoCount }} belum dimulai">
                            <circle cx="90" cy="90" r="72" fill="none" stroke="rgb(var(--color-surface-container-high))" stroke-width="11" />
                            <circle cx="90" cy="90" r="72" fill="none" stroke="#10b981" stroke-width="11" stroke-linecap="round" pathLength="100" stroke-dasharray="{{ $donePercentage }} 100" transform="rotate(-90 90 90)" />
                            <circle cx="90" cy="90" r="51" fill="none" stroke="rgb(var(--color-surface-container-high))" stroke-width="11" />
                            <circle cx="90" cy="90" r="51" fill="none" stroke="#f59e0b" stroke-width="11" stroke-linecap="round" pathLength="100" stroke-dasharray="{{ $inProgressPercentage }} 100" transform="rotate(-90 90 90)" />
                            <circle cx="90" cy="90" r="30" fill="none" stroke="rgb(var(--color-surface-container-high))" stroke-width="11" />
                            <circle cx="90" cy="90" r="30" fill="none" stroke="rgb(var(--color-primary))" stroke-width="11" stroke-linecap="round" pathLength="100" stroke-dasharray="{{ $todoPercentage }} 100" transform="rotate(-90 90 90)" />
                            <text x="90" y="87" text-anchor="middle" fill="rgb(var(--color-on-surface))" font-size="25" font-weight="700">{{ $totalTasks }}</text>
                            <text x="90" y="105" text-anchor="middle" fill="rgb(var(--color-on-surface-variant))" font-size="9" letter-spacing="1">TOTAL TUGAS</text>
                        </svg>
                        <div class="mt-1 flex flex-wrap justify-center gap-x-4 gap-y-2 font-label-sm text-label-sm text-on-surface-variant">
                            <span class="inline-flex items-center gap-1.5"><span class="h-2 w-2 rounded-full bg-emerald-500"></span>Selesai</span>
                            <span class="inline-flex items-center gap-1.5"><span class="h-2 w-2 rounded-full bg-amber-500"></span>Proses</span>
                            <span class="inline-flex items-center gap-1.5"><span class="h-2 w-2 rounded-full bg-primary"></span>To Do</span>
                        </div>
                    </div>
                </section>

                <section class="rounded-2xl border border-surface-container-high bg-sky-50 p-5 shadow-xs dark:border-sky-900/70 dark:bg-sky-950/30 sm:p-6" aria-labelledby="completed-tasks-title">
                    <div class="mb-4">
                        <h2 id="completed-tasks-title" class="font-headline-md text-headline-md font-semibold text-on-surface">Baru Diselesaikan</h2>
                        <p class="mt-1 font-body-sm text-body-sm text-on-surface-variant">Aktivitas terakhirmu yang sudah tuntas.</p>
                    </div>
                    @if ($completedTasks->isEmpty())
                        <p class="rounded-xl bg-surface-container-lowest/80 p-4 font-body-sm text-body-sm text-on-surface-variant">Tugas yang kamu selesaikan akan muncul di sini.</p>
                    @else
                        <ul class="space-y-2">
                            @foreach ($completedTasks as $task)
                                <li>
                                    <a href="{{ route('tasks.show', $task) }}" class="flex min-w-0 items-center justify-between gap-3 rounded-xl bg-surface-container-lowest/90 p-3 transition hover:bg-surface-container-lowest">
                                        <span class="flex min-w-0 items-center gap-2">
                                            <span class="material-symbols-outlined shrink-0 text-emerald-600 dark:text-emerald-400" aria-hidden="true">check_circle</span>
                                            <span class="truncate font-body-sm text-body-sm font-medium text-on-surface" title="{{ $task->title }}">{{ $task->title }}</span>
                                        </span>
                                        <span class="shrink-0 font-label-sm text-label-sm text-on-surface-variant">{{ ($task->completed_at ?? $task->updated_at)->translatedFormat('d M, H:i') }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </section>

                @if ($recommendations->isNotEmpty())
                    <section class="rounded-2xl border border-surface-container-high bg-surface-container-lowest p-5 shadow-xs sm:p-6" aria-labelledby="focus-recommendations-title">
                        <div class="mb-4 flex items-center gap-3">
                            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-primary-container text-primary" aria-hidden="true"><span class="material-symbols-outlined">lightbulb</span></span>
                            <div>
                                <h2 id="focus-recommendations-title" class="font-title-md text-title-md font-semibold text-on-surface">Rekomendasi Fokus</h2>
                                <p class="font-body-sm text-body-sm text-on-surface-variant">Saran untuk langkah berikutnya.</p>
                            </div>
                        </div>
                        <div class="space-y-2">
                            @foreach ($recommendations->take(3) as $item)
                                <a href="{{ route('tasks.show', $item['task']) }}" class="flex items-center justify-between gap-3 rounded-xl bg-surface-container-low p-3 transition hover:bg-surface-container">
                                    <span class="min-w-0">
                                        <span class="block truncate font-label-md text-label-md font-semibold text-on-surface">{{ $item['task']->title }}</span>
                                        <span class="mt-0.5 block truncate font-label-sm text-label-sm text-on-surface-variant">{{ $item['recommendation']->reason }}</span>
                                    </span>
                                    <span class="shrink-0 rounded-full bg-primary-container px-2.5 py-1 font-label-sm text-label-sm font-semibold text-on-primary-container">{{ $item['recommendation']->priority->label() }}</span>
                                </a>
                            @endforeach
                        </div>
                    </section>
                @endif
            </aside>
        </main>
    </div>
</x-app-layout>
