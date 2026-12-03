@php
    $unreadCount = auth()->user()->tasks()->where('status', '!=', 'done')->where('is_read', false)->count();
    $newTasks = auth()->user()->tasks()->with('course')->where('status', '!=', 'done')->where('is_read', false)->latest()->limit(5)->get();
@endphp

<div x-data="{ open: false }" class="relative">
    <button 
        @click="open = !open" 
        class="relative p-2 rounded-xl text-white/80 dark:text-on-surface-variant hover:bg-white/10 dark:hover:bg-slate-800 hover:text-white dark:hover:text-on-surface transition-colors" 
        aria-label="Notifications"
        aria-expanded="false"
        aria-haspopup="true"
        aria-controls="notifications-dropdown">
        <x-ui.icon name="notifications" size="20" />
        @if($unreadCount > 0)
            <span class="absolute top-2 right-2 w-2 h-2 rounded-full bg-white dark:bg-error" aria-label="{{ $unreadCount }} unread notifications"></span>
        @endif
    </button>

    <div 
        x-show="open" 
        @click.away="open = false" 
        id="notifications-dropdown"
        class="absolute right-0 mt-2 w-80 bg-surface-container-lowest rounded-2xl shadow-xl border border-surface-container-high z-dropdown p-4 max-h-[380px] overflow-y-auto" 
        style="display:none;"
        role="menu"
        aria-label="Notifications menu">
        <h3 class="font-title-lg text-title-lg text-on-surface mb-3">Notifikasi</h3>
        <div class="flex flex-col gap-2.5">
            @forelse($newTasks as $task)
                <form method="POST" action="{{ route('tasks.markAsRead', $task) }}" class="block">
                    @csrf
                    <button type="submit" class="w-full text-left block p-3 rounded-xl bg-surface-container-low hover:bg-surface-container transition-colors" role="menuitem">
                        <p class="font-body-sm text-body-sm text-on-surface leading-snug">
                            <span class="font-bold text-primary">Ada Tugas Baru!</span><br>
                            Cek Sekarang: {{ $task->title }}
                            @if($task->course && $task->course->name)
                                <span class="block text-xs text-outline font-medium mt-0.5">Mata Kuliah: {{ $task->course->name }}</span>
                            @endif
                        </p>
                    </button>
                </form>
            @empty
                <p class="text-sm text-on-surface-variant p-2">Tidak ada tugas baru.</p>
            @endforelse
        </div>
        <div class="mt-3 pt-2.5 border-t border-surface-container-high">
            <a href="{{ route('notifications.index') }}" class="block text-left text-sm text-primary font-semibold hover:underline">Lihat Semua</a>
        </div>
    </div>
</div>
