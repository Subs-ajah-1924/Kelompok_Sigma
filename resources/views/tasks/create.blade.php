<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <a href="{{ route('tasks.index') }}" class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-outline-variant/60 bg-surface-container-lowest text-on-surface-variant shadow-xs transition hover:bg-surface-container-low hover:text-on-surface" aria-label="Kembali ke Daftar Tugas">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">arrow_back</span>
                </a>
                <div>
                    <h1 class="font-headline-lg text-headline-lg font-bold tracking-tight text-on-surface">Tambah Tugas</h1>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">Catat detail tugas dan atur jadwal tenggatnya dengan rapi.</p>
                </div>
            </div>
        </div>
    </x-slot>

    @php
        $selectedDifficulty = old('difficulty', 'sedang');
        $selectedStatus = old('status', 'todo');
    @endphp

    <form method="POST" action="{{ route('tasks.store') }}" class="grid grid-cols-1 items-start gap-6 lg:grid-cols-12">
        @csrf

        {{-- Left Column: Core Task Details --}}
        <section class="flex min-w-0 flex-col gap-6 rounded-3xl border border-outline-variant/45 bg-surface-container-lowest p-5 shadow-[0_8px_30px_-10px_rgb(19_27_46/0.07)] dark:border-outline-variant/60 dark:shadow-none sm:p-7 lg:col-span-7" aria-labelledby="task-details-heading">
            <div class="flex items-center gap-3 border-b border-outline-variant/35 pb-4">
                <span class="inline-flex h-10 w-10 items-center justify-center rounded-2xl bg-primary/10 text-primary">
                    <span class="material-symbols-outlined text-[22px]" aria-hidden="true">edit_note</span>
                </span>
                <div>
                    <h2 id="task-details-heading" class="font-title-md text-base font-bold text-on-surface">Detail Tugas</h2>
                    <p class="font-body-sm text-xs text-on-surface-variant">Lengkapi informasi utama agar mudah dicari dan diprioritaskan.</p>
                </div>
            </div>

            {{-- Judul --}}
            <div class="flex flex-col gap-1.5">
                <label for="task-title" class="font-label-md text-sm font-semibold text-on-surface">
                    Judul Tugas <span class="text-error" aria-hidden="true">*</span>
                </label>
                <input
                    id="task-title"
                    type="text"
                    name="title"
                    value="{{ old('title') }}"
                    maxlength="150"
                    enterkeyhint="next"
                    placeholder="Contoh: Laporan Praktikum Basis Data Modul 4"
                    @if ($errors->has('title')) aria-invalid="true" aria-describedby="task-title-error" @endif
                    class="min-h-[48px] w-full rounded-2xl border border-outline-variant/70 bg-surface-container-low/70 px-4 font-body-md text-base text-on-surface placeholder:text-outline transition focus:border-primary focus:bg-surface-container-lowest focus:outline-none focus:ring-2 focus:ring-primary/25"
                    required>
                @error('title')
                    <p id="task-title-error" class="font-body-sm text-xs font-medium text-error" role="alert">{{ $message }}</p>
                @enderror
            </div>

            {{-- Deskripsi --}}
            <div class="flex flex-col gap-1.5">
                <label for="task-description" class="font-label-md text-sm font-semibold text-on-surface">
                    Deskripsi <span class="font-normal text-outline">(opsional)</span>
                </label>
                <textarea
                    id="task-description"
                    name="description"
                    rows="4"
                    maxlength="5000"
                    placeholder="Tambahkan catatan pengerjaan, format pengumpulan, atau link referensi..."
                    @if ($errors->has('description')) aria-invalid="true" aria-describedby="task-description-error" @endif
                    class="w-full rounded-2xl border border-outline-variant/70 bg-surface-container-low/70 px-4 py-3 font-body-md text-base leading-relaxed text-on-surface placeholder:text-outline transition focus:border-primary focus:bg-surface-container-lowest focus:outline-none focus:ring-2 focus:ring-primary/25">{{ old('description') }}</textarea>
                @error('description')
                    <p id="task-description-error" class="font-body-sm text-xs font-medium text-error" role="alert">{{ $message }}</p>
                @enderror
            </div>

            {{-- Mata Kuliah --}}
            <div class="flex flex-col gap-1.5">
                <div class="flex items-center justify-between gap-2">
                    <label for="task-course" class="font-label-md text-sm font-semibold text-on-surface">
                        Mata Kuliah <span class="font-normal text-outline">(opsional)</span>
                    </label>
                    @if ($courses->isEmpty())
                        <a href="{{ route('courses.create') }}" class="font-label-xs text-xs font-semibold text-primary hover:underline">+ Tambah Mata Kuliah</a>
                    @endif
                </div>
                <div class="relative flex items-center">
                    <span class="material-symbols-outlined pointer-events-none absolute left-3.5 text-[20px] text-on-surface-variant" aria-hidden="true">book_2</span>
                    <select
                        id="task-course"
                        name="course_id"
                        @if ($errors->has('course_id')) aria-invalid="true" aria-describedby="task-course-error" @endif
                        class="min-h-[48px] w-full cursor-pointer rounded-2xl border border-outline-variant/70 bg-surface-container-low/70 pl-11 pr-10 font-body-md text-base text-on-surface transition focus:border-primary focus:bg-surface-container-lowest focus:outline-none focus:ring-2 focus:ring-primary/25">
                        <option value="">Tanpa mata kuliah</option>
                        @foreach ($courses as $course)
                            <option value="{{ $course->id }}" @selected((string) old('course_id') === (string) $course->id)>{{ $course->name }}</option>
                        @endforeach
                    </select>
                </div>
                @error('course_id')
                    <p id="task-course-error" class="font-body-sm text-xs font-medium text-error" role="alert">{{ $message }}</p>
                @enderror
            </div>

            {{-- Tingkat Kesulitan (Radio Choice Cards) --}}
            <fieldset class="space-y-2.5">
                <legend class="font-label-md text-sm font-semibold text-on-surface">
                    Tingkat Kesulitan <span class="text-error" aria-hidden="true">*</span>
                </legend>
                <div class="grid grid-cols-1 gap-2.5 sm:grid-cols-3">
                    @foreach ([
                        ['value' => 'mudah', 'label' => 'Mudah', 'hint' => 'Cepat selesai', 'dot' => 'bg-emerald-500'],
                        ['value' => 'sedang', 'label' => 'Sedang', 'hint' => 'Butuh fokus', 'dot' => 'bg-amber-400'],
                        ['value' => 'sulit', 'label' => 'Sulit', 'hint' => 'Prioritas utama', 'dot' => 'bg-rose-500'],
                    ] as $diff)
                        <label class="task-choice-card flex min-h-[58px] cursor-pointer items-center gap-3 rounded-2xl bg-surface-container-low/60 px-3.5 py-2.5">
                            <input
                                type="radio"
                                name="difficulty"
                                value="{{ $diff['value'] }}"
                                class="visually-hidden"
                                @checked($selectedDifficulty === $diff['value'])
                                required>
                            <span class="h-3 w-3 shrink-0 rounded-full {{ $diff['dot'] }}" aria-hidden="true"></span>
                            <span class="min-w-0">
                                <span class="block font-label-md text-sm font-semibold text-on-surface">{{ $diff['label'] }}</span>
                                <span class="block font-label-xs text-[11px] text-on-surface-variant">{{ $diff['hint'] }}</span>
                            </span>
                        </label>
                    @endforeach
                </div>
                @error('difficulty')
                    <p class="font-body-sm text-xs font-medium text-error" role="alert">{{ $message }}</p>
                @enderror
            </fieldset>

            {{-- Status (Segmented Radio Cards) --}}
            <fieldset class="space-y-2.5">
                <legend class="font-label-md text-sm font-semibold text-on-surface">Status Pengerjaan</legend>
                <div class="grid grid-cols-1 gap-2.5 sm:grid-cols-3">
                    @foreach ([
                        ['value' => 'todo', 'label' => 'To Do', 'icon' => 'radio_button_unchecked'],
                        ['value' => 'in_progress', 'label' => 'In Progress', 'icon' => 'autorenew'],
                        ['value' => 'done', 'label' => 'Done', 'icon' => 'check_circle'],
                    ] as $st)
                        <label class="task-choice-card flex min-h-[48px] cursor-pointer items-center justify-center gap-2 rounded-2xl bg-surface-container-low/60 px-3.5 py-2.5 text-center">
                            <input
                                type="radio"
                                name="status"
                                value="{{ $st['value'] }}"
                                class="visually-hidden"
                                @checked($selectedStatus === $st['value'])>
                            <span class="material-symbols-outlined text-[18px] text-on-surface-variant" aria-hidden="true">{{ $st['icon'] }}</span>
                            <span class="font-label-md text-sm font-semibold text-on-surface">{{ $st['label'] }}</span>
                        </label>
                    @endforeach
                </div>
                @error('status')
                    <p class="font-body-sm text-xs font-medium text-error" role="alert">{{ $message }}</p>
                @enderror
            </fieldset>

            {{-- Submit & Cancel Actions --}}
            <div class="flex flex-col-reverse gap-2.5 border-t border-outline-variant/35 pt-5 sm:flex-row sm:items-center sm:justify-end">
                <a href="{{ route('tasks.index') }}" class="inline-flex min-h-[48px] items-center justify-center rounded-2xl bg-surface-container-low px-5 font-label-lg text-sm font-semibold text-on-surface-variant transition hover:bg-surface-container hover:text-on-surface">
                    Batal
                </a>
                <button type="submit" class="inline-flex min-h-[48px] items-center justify-center gap-2 rounded-2xl bg-primary px-6 font-label-lg text-sm font-semibold text-on-primary shadow-[0_8px_20px_-6px_rgb(var(--color-primary)/0.55)] transition hover:brightness-95 active:scale-[0.98]">
                    <span class="material-symbols-outlined text-[19px]" aria-hidden="true">check</span>
                    <span>Simpan Tugas</span>
                </button>
            </div>
        </section>

        {{-- Right Column: Tactile Deadline Date & Time Picker --}}
        <div class="min-w-0 lg:sticky lg:top-6 lg:col-span-5">
            <x-ui.datetime-picker
                name="deadline"
                label="Deadline"
                :value="old('deadline', now()->addDay()->setTime(23, 59)->format('Y-m-d\TH:i'))"
                :error="$errors->first('deadline')" />
        </div>
    </form>
</x-app-layout>
