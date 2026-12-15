@props([
    'name' => 'deadline',
    'value' => '',
    'label' => 'Deadline',
    'error' => null,
])

<div
    x-data="deadlinePicker(@js($value))"
    class="overflow-hidden rounded-3xl border border-outline-variant/45 bg-surface-container-lowest shadow-[0_10px_32px_-12px_rgb(19_27_46/0.12)] dark:border-outline-variant/60 dark:shadow-none">
    <input type="hidden" name="{{ $name }}" :value="formattedValue" required>

    {{-- Top white header section (mirrors soft card header) --}}
    <div class="border-b border-outline-variant/30 bg-surface-container-lowest px-5 pt-5 pb-3.5">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
            <div class="flex items-center gap-2">
                <span class="inline-flex h-8 w-8 items-center justify-center rounded-xl bg-primary/10 text-primary">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">calendar_month</span>
                </span>
                <div>
                    <p class="font-label-md text-sm font-semibold text-on-surface">
                        {{ $label }} <span class="text-error" aria-hidden="true">*</span>
                    </p>
                    <p class="font-label-xs text-[11px] font-medium text-primary" x-text="relativeHint"></p>
                </div>
            </div>

            <div class="inline-flex items-center gap-1.5 rounded-full bg-primary/10 px-3 py-1 font-label-xs text-xs font-semibold text-primary tabular-nums" aria-live="polite">
                <span class="material-symbols-outlined text-[14px]" aria-hidden="true">event</span>
                <span x-text="humanReadable"></span>
            </div>
        </div>

        {{-- Month & Year soft pill selectors + navigation arrows --}}
        <div class="flex items-center gap-2">
            <button
                type="button"
                @click="prevMonth()"
                aria-label="Bulan sebelumnya"
                class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl text-on-surface-variant transition hover:bg-surface-container-low hover:text-on-surface focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">chevron_left</span>
            </button>

            <div class="grid min-w-0 flex-1 grid-cols-[minmax(0,1.35fr)_minmax(0,1fr)] gap-2">
                <select
                    x-model.number="viewMonth"
                    aria-label="Pilih bulan"
                    class="h-10 w-full cursor-pointer rounded-2xl border-0 bg-surface-container-low/90 pl-3.5 pr-8 font-label-md text-sm font-semibold text-on-surface transition hover:bg-surface-container focus:ring-2 focus:ring-primary/35">
                    <template x-for="(monthName, monthIndex) in months" :key="monthName">
                        <option :value="monthIndex" :selected="monthIndex === viewMonth" x-text="monthName"></option>
                    </template>
                </select>

                <select
                    x-model.number="viewYear"
                    aria-label="Pilih tahun"
                    class="h-10 w-full cursor-pointer rounded-2xl border-0 bg-surface-container-low/90 pl-3.5 pr-8 font-label-md text-sm font-semibold text-on-surface tabular-nums transition hover:bg-surface-container focus:ring-2 focus:ring-primary/35">
                    <template x-for="yearOption in years" :key="yearOption">
                        <option :value="yearOption" :selected="yearOption === viewYear" x-text="yearOption"></option>
                    </template>
                </select>
            </div>

            <button
                type="button"
                @click="nextMonth()"
                aria-label="Bulan berikutnya"
                class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl text-on-surface-variant transition hover:bg-surface-container-low hover:text-on-surface focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">chevron_right</span>
            </button>
        </div>

        {{-- Weekday headers --}}
        <div class="mt-4 grid grid-cols-7 text-center" aria-hidden="true">
            <template x-for="weekday in weekdays" :key="weekday">
                <span class="py-1 font-label-xs text-[11px] font-semibold uppercase tracking-wider text-outline" x-text="weekday"></span>
            </template>
        </div>
    </div>

    {{-- Subtle tinted calendar grid section --}}
    <div class="bg-surface-container-low/45 px-4 py-4 dark:bg-surface-container-low/30">
        <div class="grid grid-cols-7 gap-y-1.5" role="grid" aria-label="Pilih tanggal deadline">
            <template x-for="cell in calendarCells" :key="cell.key">
                <div
                    class="relative flex items-center justify-center py-0.5"
                    :class="{
                        'bg-primary/12 dark:bg-primary/20': cell.isInRange && !cell.isRangeStart && !cell.isRangeEnd,
                        'bg-gradient-to-r from-transparent from-50% to-primary/12 to-50% dark:to-primary/20': cell.isRangeStart && !cell.isRangeEnd,
                        'bg-gradient-to-l from-transparent from-50% to-primary/12 to-50% dark:to-primary/20': cell.isRangeEnd && !cell.isRangeStart,
                        'rounded-l-full': cell.isInRange && (cell.isRangeStart || cell.isRowStart),
                        'rounded-r-full': cell.isInRange && (cell.isRangeEnd || cell.isRowEnd),
                    }">
                    <button
                        type="button"
                        @click="selectDate(cell)"
                        :aria-label="cell.ariaLabel"
                        :aria-pressed="cell.isSelected ? 'true' : 'false'"
                        class="relative z-10 inline-flex h-9 w-9 items-center justify-center rounded-full font-label-md text-[13.5px] tabular-nums transition focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                        :class="{
                            'bg-primary font-bold text-on-primary shadow-[0_6px_16px_-2px_rgb(var(--color-primary)/0.5)] scale-105': cell.isSelected,
                            'bg-primary/15 font-bold text-primary ring-1 ring-primary/35': cell.isToday && !cell.isSelected,
                            'font-semibold text-primary': cell.isInRange && !cell.isSelected && !cell.isToday,
                            'font-semibold text-on-surface hover:bg-surface-container-lowest hover:shadow-xs': cell.inCurrentMonth && !cell.isSelected && !cell.isToday && !cell.isInRange,
                            'font-medium text-outline/45 hover:bg-surface-container-lowest/70 hover:text-on-surface-variant': !cell.inCurrentMonth && !cell.isSelected && !cell.isInRange,
                        }"
                        x-text="cell.day">
                    </button>
                </div>
            </template>
        </div>
    </div>

    {{-- Matching soft-pill Time Picker section --}}
    <div class="space-y-3.5 border-t border-outline-variant/30 bg-surface-container-lowest px-5 py-4">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <span class="inline-flex items-center gap-1.5 font-label-xs text-xs font-semibold uppercase tracking-wider text-on-surface-variant">
                <span class="material-symbols-outlined text-[16px] text-primary" aria-hidden="true">schedule</span>
                <span>Waktu Tenggat</span>
            </span>

            <div class="flex flex-wrap items-center gap-1.5" role="group" aria-label="Preset waktu cepat">
                <template x-for="preset in timePresets" :key="preset.label">
                    <button
                        type="button"
                        @click="applyTimePreset(preset)"
                        :aria-pressed="isPresetActive(preset) ? 'true' : 'false'"
                        class="rounded-xl px-2.5 py-1 font-label-xs text-xs font-semibold tabular-nums transition focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-primary"
                        :class="isPresetActive(preset)
                            ? 'bg-primary text-on-primary shadow-[0_4px_12px_-2px_rgb(var(--color-primary)/0.45)]'
                            : 'bg-surface-container-low text-on-surface-variant hover:bg-surface-container hover:text-on-surface'"
                        x-text="preset.label">
                    </button>
                </template>
            </div>
        </div>

        <div class="grid grid-cols-[minmax(0,1fr)_auto_minmax(0,1fr)] items-center gap-2">
            {{-- Hour soft pill stepper --}}
            <div class="flex items-center justify-between rounded-2xl bg-surface-container-low/90 p-1.5">
                <button
                    type="button"
                    @click="stepHour(-1)"
                    aria-label="Kurangi 1 jam"
                    class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-xl text-on-surface-variant transition hover:bg-surface-container-lowest hover:text-on-surface hover:shadow-xs focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">remove</span>
                </button>
                <div class="flex flex-col items-center">
                    <span class="text-[10px] font-semibold uppercase tracking-wider text-outline">Jam</span>
                    <select
                        x-model.number="hour"
                        aria-label="Pilih jam"
                        class="cursor-pointer border-0 bg-transparent py-0 pl-2 pr-6 text-center font-title-md text-base font-bold text-on-surface tabular-nums focus:ring-0">
                        <template x-for="h in hours" :key="h">
                            <option :value="h" :selected="h === hour" x-text="pad(h)"></option>
                        </template>
                    </select>
                </div>
                <button
                    type="button"
                    @click="stepHour(1)"
                    aria-label="Tambah 1 jam"
                    class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-xl text-on-surface-variant transition hover:bg-surface-container-lowest hover:text-on-surface hover:shadow-xs focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
                </button>
            </div>

            <span class="font-headline-sm text-xl font-bold text-outline" aria-hidden="true">:</span>

            {{-- Minute soft pill stepper --}}
            <div class="flex items-center justify-between rounded-2xl bg-surface-container-low/90 p-1.5">
                <button
                    type="button"
                    @click="stepMinute(-5)"
                    aria-label="Kurangi 5 menit"
                    class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-xl text-on-surface-variant transition hover:bg-surface-container-lowest hover:text-on-surface hover:shadow-xs focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">remove</span>
                </button>
                <div class="flex flex-col items-center">
                    <span class="text-[10px] font-semibold uppercase tracking-wider text-outline">Menit</span>
                    <select
                        x-model.number="minute"
                        aria-label="Pilih menit"
                        class="cursor-pointer border-0 bg-transparent py-0 pl-2 pr-6 text-center font-title-md text-base font-bold text-on-surface tabular-nums focus:ring-0">
                        <template x-for="m in minutes" :key="m">
                            <option :value="m" :selected="m === minute" x-text="pad(m)"></option>
                        </template>
                    </select>
                </div>
                <button
                    type="button"
                    @click="stepMinute(5)"
                    aria-label="Tambah 5 menit"
                    class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-xl text-on-surface-variant transition hover:bg-surface-container-lowest hover:text-on-surface hover:shadow-xs focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
                </button>
            </div>
        </div>

        {{-- Soft dual-pill bottom shortcut row (mirrors Cancel / Apply pills in reference) --}}
        <div class="grid grid-cols-2 gap-2.5 pt-1">
            <button
                type="button"
                @click="setToday()"
                class="h-10 rounded-2xl bg-surface-container-low font-label-md text-sm font-semibold text-on-surface-variant transition hover:bg-surface-container hover:text-on-surface active:scale-[0.98]">
                Hari Ini
            </button>
            <button
                type="button"
                @click="setTomorrowNight()"
                class="h-10 rounded-2xl bg-primary/12 font-label-md text-sm font-semibold text-primary transition hover:bg-primary/20 active:scale-[0.98] dark:bg-primary/20 dark:hover:bg-primary/30">
                Besok 23:59
            </button>
        </div>

        <noscript>
            <div class="pt-2">
                <label for="deadline-fallback" class="mb-1 block text-xs font-medium text-on-surface-variant">Deadline (tanpa JavaScript)</label>
                <input id="deadline-fallback" type="datetime-local" name="{{ $name }}" value="{{ $value }}" class="h-11 w-full rounded-xl border border-outline-variant bg-surface-container-low px-3 text-sm text-on-surface" required>
            </div>
        </noscript>

        @if ($error)
            <p class="font-body-sm text-sm font-medium text-error" role="alert">{{ $error }}</p>
        @endif
    </div>
</div>
