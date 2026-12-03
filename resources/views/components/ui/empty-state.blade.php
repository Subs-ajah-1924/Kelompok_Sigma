@props(['type' => 'no-data', 'title' => '', 'description' => '', 'action' => null, 'actionLabel' => '', 'icon' => ''])

@php
    $presets = [
        'no-tasks' => [
            'icon' => 'task_alt',
            'title' => 'Belum Ada Tugas',
            'description' => 'Mulai tambahkan tugas pertamamu untuk mengatur aktivitas kuliah.',
        ],
        'no-results' => [
            'icon' => 'search_off',
            'title' => 'Tidak Ada Hasil',
            'description' => 'Coba ubah kata kunci pencarian atau filter yang digunakan.',
        ],
        'no-data' => [
            'icon' => 'inbox',
            'title' => 'Belum Ada Data',
            'description' => 'Data akan muncul di sini setelah kamu menambahkannya.',
        ],
        'no-notifications' => [
            'icon' => 'notifications_off',
            'title' => 'Tidak Ada Notifikasi',
            'description' => 'Semua notifikasi kamu sudah terbaca.',
        ],
        'error' => [
            'icon' => 'error_outline',
            'title' => 'Terjadi Kesalahan',
            'description' => 'Maaf, ada yang tidak beres. Silakan coba lagi nanti.',
        ],
    ];
    
    $preset = $presets[$type] ?? $presets['no-data'];
    $finalIcon = $icon ?: $preset['icon'];
    $finalTitle = $title ?: $preset['title'];
    $finalDescription = $description ?: $preset['description'];
@endphp

<div {{ $attributes->merge(['class' => 'flex flex-col items-center justify-center py-12 px-4 text-center']) }}>
    <div class="flex items-center justify-center w-20 h-20 rounded-full bg-surface-container dark:bg-slate-800 mb-4">
        <x-ui.icon :name="$finalIcon" size="40" class="text-outline-variant dark:text-slate-500" />
    </div>
    <h3 class="text-lg font-bold text-on-surface dark:text-slate-100 mb-2">{{ $finalTitle }}</h3>
    <p class="text-sm text-on-surface-variant dark:text-slate-400 max-w-md mb-6">{{ $finalDescription }}</p>
    
    @if($action)
        <a href="{{ $action }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-primary text-white font-semibold text-sm hover:bg-primary/90 transition-colors">
            <x-ui.icon name="add" size="20" />
            {{ $actionLabel ?: 'Tambah Data' }}
        </a>
    @endif
    
    {{ $slot }}
</div>
