<x-app-layout>
    <x-slot name="header">
        <div class="flex min-w-0 flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-primary">Student Workspace</p>
                <h1 class="mt-1 text-2xl font-bold tracking-tight text-on-surface sm:text-3xl">Kolaborasi</h1>
            </div>
            <div class="grid w-full grid-cols-2 gap-2 sm:flex sm:w-auto">
                <button type="button" onclick="document.getElementById('join-group').showModal()" class="inline-flex min-w-0 items-center justify-center gap-1.5 rounded-xl border border-outline-variant bg-surface-container-lowest px-3 py-2.5 text-center sm:gap-2 sm:px-4 text-sm font-semibold text-on-surface transition hover:bg-surface-container"><span class="material-symbols-outlined text-[19px]">group_add</span>Gabung</button>
                <button type="button" onclick="document.getElementById('create-group').showModal()" class="inline-flex min-w-0 items-center justify-center gap-1.5 rounded-xl bg-primary px-3 py-2.5 text-center sm:gap-2 sm:px-4 text-sm font-semibold text-white shadow-sm transition hover:opacity-90"><span class="material-symbols-outlined text-[19px]">add</span>Buat Kelompok</button>
            </div>
        </div>
    </x-slot>

    @php
        $completion = $totalTasks > 0 ? (int) round($doneTasks->count() / $totalTasks * 100) : 0;
    @endphp

    <div class="grid min-w-0 gap-5 overflow-hidden xl:grid-cols-[minmax(0,1fr)_300px]">
        <section class="min-w-0 self-start rounded-[1.5rem] bg-surface-container-lowest p-5 shadow-sm sm:p-6">
            <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                <div><h2 class="text-xl font-bold text-on-surface">Proyek Kelompok</h2><p class="mt-1 text-sm text-on-surface-variant">Pantau pekerjaan bersama dalam satu ruang.</p></div>
                <span class="rounded-full bg-primary/10 px-3 py-1.5 text-xs font-bold text-primary">{{ $groups->count() }} kelompok aktif</span>
            </div>
            @if ($groups->isEmpty())
                <div class="mb-5 flex flex-col items-center justify-center rounded-2xl border border-dashed border-outline-variant bg-surface-container-low px-6 py-10 text-center">
                    <span class="material-symbols-outlined text-4xl text-primary">groups</span>
                    <h3 class="mt-3 font-bold text-on-surface">Belum ada kelompok</h3>
                    <p class="mt-1 max-w-sm text-sm text-on-surface-variant">Buat kelompok baru atau gunakan kode undangan untuk mulai berkolaborasi.</p>
                </div>
            @endif

            <div class="grid items-start gap-3 lg:grid-cols-3">
                @foreach ([['To Do', 'Belum dikerjakan', $todoTasks, 'bg-amber-100 text-amber-700'], ['In Progress', 'Sedang dikerjakan', $progressTasks, 'bg-sky-100 text-sky-700'], ['Done', 'Sudah selesai', $doneTasks, 'bg-emerald-100 text-emerald-700']] as [$title, $subtitle, $tasks, $badge])
                    <div class="min-w-0">
                        <div class="mb-2 flex items-center justify-between rounded-xl bg-surface-container-low px-3 py-2.5"><div><h3 class="text-sm font-bold text-on-surface">{{ $title }}</h3><p class="text-[11px] text-on-surface-variant">{{ $subtitle }}</p></div><span class="rounded-full px-2 py-1 text-xs font-bold {{ $badge }}">{{ $tasks->count() }}</span></div>
                        <div class="space-y-3">
                            @forelse ($tasks->take(6) as $task)
                                @php $group = $groups->first(fn ($item) => $item->tasks->contains('id', $task->id)); @endphp
                                <article class="rounded-xl border border-outline-variant/40 bg-surface-container-lowest p-4 shadow-[0_3px_12px_rgba(15,23,42,0.04)] transition hover:-translate-y-0.5 hover:shadow-md">
                                    <div class="flex items-start justify-between gap-2"><span class="rounded-full px-2.5 py-1 text-[11px] font-bold {{ $badge }}">{{ $group?->name ?? 'Kelompok' }}</span><span class="material-symbols-outlined text-[19px] text-outline">more_horiz</span></div>
                                    <h4 class="mt-3 font-bold text-on-surface">{{ $task->title }}</h4>
                                    <p class="mt-1 line-clamp-2 text-xs leading-5 text-on-surface-variant">{{ $task->description ?: 'Belum ada deskripsi tugas.' }}</p>
                                    <div class="mt-4 flex flex-wrap items-center justify-between gap-2 border-t border-outline-variant/30 pt-3 text-[11px] text-on-surface-variant"><span class="flex items-center gap-1"><span class="material-symbols-outlined text-[15px]">calendar_today</span>{{ $task->deadline?->format('d M Y') }}</span><span class="flex items-center gap-1"><span class="material-symbols-outlined text-[15px]">person</span>{{ $task->user?->name ?? 'Anggota' }}</span></div>
                                </article>
                            @empty
                                <div class="rounded-xl border border-dashed border-outline-variant p-6 text-center text-xs text-on-surface-variant">Belum ada tugas</div>
                            @endforelse
                        </div>
                    </div>
                @endforeach
            </div>

            @php
                $recentTasks = $allTasks->sortByDesc('updated_at')->take(4);
                $upcomingTasks = $allTasks->filter(fn ($task) => $task->deadline && $task->status !== \App\TaskStatus::Done)->sortBy('deadline')->take(4);
            @endphp
            <div class="mt-5 grid gap-5 lg:grid-cols-2">
                <section class="rounded-2xl border border-outline-variant/40 bg-surface-container-low p-4 sm:p-5">
                    <div class="mb-4 flex items-center justify-between"><div><p class="text-xs font-semibold uppercase tracking-wider text-primary">Live workspace</p><h2 class="mt-1 font-bold text-on-surface">Aktivitas terbaru</h2></div><span class="material-symbols-outlined text-primary">history</span></div>
                    <div class="space-y-3">
                        @forelse ($recentTasks as $task)
                            @php $taskGroup = $groups->first(fn ($item) => $item->tasks->contains('id', $task->id)); @endphp
                            <a href="{{ $taskGroup ? route('collaboration.show', $taskGroup) : '#' }}" class="flex items-start gap-3 rounded-xl bg-surface-container-lowest p-3 transition hover:bg-primary/5">
                                <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-primary/10 text-primary"><span class="material-symbols-outlined text-[17px]">task_alt</span></span>
                                <div class="min-w-0"><p class="truncate text-sm font-semibold text-on-surface">{{ $task->title }}</p><p class="mt-1 text-xs text-on-surface-variant">{{ $taskGroup?->name ?? 'Kelompok' }} · {{ $task->status->label() }}</p></div>
                            </a>
                        @empty
                            <div class="rounded-xl border border-dashed border-outline-variant px-4 py-6 text-center text-xs text-on-surface-variant">Aktivitas akan muncul setelah tugas dibuat.</div>
                        @endforelse
                    </div>
                </section>
                <section class="rounded-2xl border border-outline-variant/40 bg-surface-container-low p-4 sm:p-5">
                    <div class="mb-4 flex items-center justify-between"><div><p class="text-xs font-semibold uppercase tracking-wider text-amber-600">Jangan terlewat</p><h2 class="mt-1 font-bold text-on-surface">Deadline terdekat</h2></div><span class="material-symbols-outlined text-amber-600">event_upcoming</span></div>
                    <div class="space-y-3">
                        @forelse ($upcomingTasks as $task)
                            @php $taskGroup = $groups->first(fn ($item) => $item->tasks->contains('id', $task->id)); @endphp
                            <a href="{{ $taskGroup ? route('collaboration.show', $taskGroup) : '#' }}" class="flex items-center justify-between gap-3 rounded-xl bg-surface-container-lowest p-3 transition hover:bg-amber-50">
                                <div class="min-w-0"><p class="truncate text-sm font-semibold text-on-surface">{{ $task->title }}</p><p class="mt-1 truncate text-xs text-on-surface-variant">{{ $taskGroup?->name ?? 'Kelompok' }}</p></div><time class="shrink-0 rounded-lg bg-amber-100 px-2 py-1 text-xs font-bold text-amber-700">{{ $task->deadline->format('d M') }}</time>
                            </a>
                        @empty
                            <div class="rounded-xl border border-dashed border-outline-variant px-4 py-6 text-center text-xs text-on-surface-variant">Tidak ada deadline aktif.</div>
                        @endforelse
                    </div>
                </section>
            </div>
        </section>

        <aside class="space-y-5">
            <section class="rounded-[1.5rem] bg-surface-container-lowest p-5 shadow-sm">
                <div class="flex items-center justify-between"><div><p class="text-xs text-on-surface-variant">Ringkasan progres</p><h2 class="mt-1 text-xl font-bold text-on-surface">Semua Kelompok</h2></div><span class="flex h-10 w-10 items-center justify-center rounded-full bg-primary/10 text-primary"><span class="material-symbols-outlined">groups</span></span></div>
                <div class="mx-auto my-5 flex h-36 w-36 shrink-0 items-center justify-center rounded-full p-2" style="background: conic-gradient(rgb(var(--color-primary)) {{ $completion }}%, rgb(var(--color-surface-container-high)) 0)"><div class="flex h-full w-full items-center justify-center rounded-full bg-surface-container-lowest"><span class="text-3xl font-bold text-on-surface">{{ $completion }}%</span></div></div>
                <div class="grid grid-cols-2 gap-2 text-center text-xs"><div class="rounded-xl bg-surface-container-low p-3"><p class="text-on-surface-variant">Total</p><b class="mt-1 block text-lg text-on-surface">{{ $totalTasks }}</b></div><div class="rounded-xl bg-emerald-50 p-3"><p class="text-emerald-700">Selesai</p><b class="mt-1 block text-lg text-emerald-700">{{ $doneTasks->count() }}</b></div><div class="rounded-xl bg-sky-50 p-3"><p class="text-sky-700">Berjalan</p><b class="mt-1 block text-lg text-sky-700">{{ $progressTasks->count() }}</b></div><div class="rounded-xl bg-amber-50 p-3"><p class="text-amber-700">Menunggu</p><b class="mt-1 block text-lg text-amber-700">{{ $todoTasks->count() }}</b></div></div>
            </section>

            <section class="rounded-[1.5rem] bg-surface-container-lowest p-5 shadow-sm"><div class="mb-4 flex items-center justify-between"><h2 class="font-bold text-on-surface">Kelompok Saya</h2><span class="material-symbols-outlined text-primary">diversity_3</span></div><div class="space-y-3">@forelse ($groups->take(4) as $group)<a href="{{ route('collaboration.show', $group) }}" class="group flex items-center justify-between rounded-xl border border-transparent bg-surface-container-low p-3 transition hover:border-primary/30 hover:bg-primary/5 focus:outline-none focus:ring-2 focus:ring-primary/30"><div class="min-w-0"><p class="truncate text-sm font-bold text-on-surface">{{ $group->name }}</p><p class="mt-1 text-xs text-on-surface-variant">{{ $group->members->count() }} anggota · {{ $group->course_name ?: 'Proyek umum' }}</p><p class="mt-2 text-[11px] font-semibold text-primary">{{ $group->tasks->where('status', \App\TaskStatus::Done)->count() }}/{{ $group->tasks->count() }} tugas selesai</p></div><span class="material-symbols-outlined text-[18px] text-primary transition group-hover:translate-x-1">chevron_right</span></a>@empty<p class="text-sm text-on-surface-variant">Belum bergabung dengan kelompok.</p>@endforelse</div></section>
        </aside>
    </div>

    <dialog id="create-group" class="w-full max-w-lg rounded-2xl bg-surface-container-lowest p-0 text-on-surface shadow-xl backdrop:bg-black/40"><form method="POST" action="{{ route('collaboration.store') }}" class="p-6">@csrf<h2 class="text-xl font-bold">Buat Kelompok</h2><div class="mt-5 grid gap-4"><input name="name" required placeholder="Nama kelompok" class="rounded-xl border-outline-variant bg-surface-container-low px-4 py-3"><textarea name="description" placeholder="Deskripsi kelompok" class="rounded-xl border-outline-variant bg-surface-container-low px-4 py-3"></textarea><select name="course_name" class="rounded-xl border-outline-variant bg-surface-container-low px-4 py-3"><option value="">Pilih mata kuliah</option>@forelse ($courses as $course)<option value="{{ $course->name }}">{{ $course->name }}{{ $course->code ? ' · '.$course->code : '' }}</option>@empty<option value="" disabled>Belum ada mata kuliah</option>@endforelse</select><input name="project_name" placeholder="Nama proyek" class="rounded-xl border-outline-variant bg-surface-container-low px-4 py-3"><input name="deadline" type="date" class="rounded-xl border-outline-variant bg-surface-container-low px-4 py-3"></div><div class="mt-6 flex justify-end gap-2"><button type="button" onclick="this.closest('dialog').close()" class="rounded-xl px-4 py-2 text-sm">Batal</button><button class="rounded-xl bg-primary px-4 py-2 text-sm font-semibold text-white">Buat Kelompok</button></div></form></dialog>
    <dialog id="join-group" class="w-full max-w-md rounded-2xl bg-surface-container-lowest p-0 text-on-surface shadow-xl backdrop:bg-black/40"><form method="POST" action="{{ route('collaboration.join') }}" class="p-6">@csrf<h2 class="text-xl font-bold">Gabung Kelompok</h2><p class="mt-2 text-sm text-on-surface-variant">Masukkan kode undangan dari ketua kelompok.</p><input name="invite_code" required class="mt-5 w-full rounded-xl border-outline-variant bg-surface-container-low px-4 py-3 uppercase" placeholder="Contoh: ABC12345"><div class="mt-6 flex justify-end gap-2"><button type="button" onclick="this.closest('dialog').close()" class="rounded-xl px-4 py-2 text-sm">Batal</button><button class="rounded-xl bg-primary px-4 py-2 text-sm font-semibold text-white">Gabung</button></div></form></dialog>
</x-app-layout>
