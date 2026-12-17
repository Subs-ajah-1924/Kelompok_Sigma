@php
    $isAdmin = auth()->user()->is_admin;
    $unreadReplies = $isAdmin ? collect() : auth()->user()->supportTickets()->whereNotNull('admin_reply')->whereNull('user_read_at')->latest()->limit(5)->get();
    $unreadCount = $isAdmin
        ? \App\Models\SupportTicket::where('status', 'baru')->whereNull('admin_read_at')->count()
        : auth()->user()->tasks()->where('status', '!=', 'done')->where('is_read', false)->count() + $unreadReplies->count();
    $newTasks = $isAdmin ? collect() : auth()->user()->tasks()->with('course')->where('status', '!=', 'done')->where('is_read', false)->latest()->limit(5)->get();
    $newSupportTickets = $isAdmin ? \App\Models\SupportTicket::with('user')->where('status', 'baru')->whereNull('admin_read_at')->latest()->limit(5)->get() : collect();
@endphp

<div x-data="{ open: false }" class="relative">
    <button
        type="button"
        @click="open = !open"
        :aria-expanded="open.toString()"
        class="relative inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-full border border-outline-variant bg-surface-container-low text-on-surface-variant transition hover:bg-surface-container hover:text-primary"
        aria-label="Notifikasi{{ $unreadCount > 0 ? ', '.$unreadCount.' belum dibaca' : '' }}"
        aria-haspopup="true"
        aria-controls="notifications-dropdown">
        <span class="material-symbols-outlined" aria-hidden="true">notifications</span>
        @if($unreadCount > 0)
            <span class="absolute right-2 top-2 h-2 w-2 rounded-full bg-error" aria-hidden="true"></span>
        @endif
    </button>

    <div 
        x-show="open" 
        @click.away="open = false" 
        id="notifications-dropdown"
        class="absolute right-0 mt-2 w-[min(20rem,calc(100vw-1rem))] max-w-[calc(100vw-1rem)] rounded-2xl border border-surface-container-high bg-surface-container-lowest p-3 shadow-xl z-dropdown max-h-[300px] overflow-y-auto lg:w-80 lg:max-h-[380px] lg:p-4" 
        style="display:none;"
        role="menu"
        aria-label="Notifications menu">
        <h3 class="font-title-lg text-title-lg text-on-surface mb-3">Notifikasi</h3>
        <div class="flex flex-col gap-2.5">
            @if($isAdmin)
                @forelse($newSupportTickets as $ticket)
                    <a href="{{ route('admin.support.index') }}" class="block rounded-xl bg-surface-container-low p-3 transition-colors hover:bg-surface-container" role="menuitem"><p class="text-sm leading-snug text-on-surface"><span class="font-bold text-primary">Laporan Bantuan Baru!</span><br>{{ $ticket->subject }}<span class="mt-1 block text-xs font-medium text-outline">Dari: {{ $ticket->user->name }}</span></p></a>
                @empty
                    <p class="p-2 text-sm text-on-surface-variant">Tidak ada laporan bantuan baru.</p>
                @endforelse
            @else
            @forelse($unreadReplies as $ticket)
                <a href="{{ route('support.index') }}" class="block rounded-xl bg-primary-container/10 p-3 transition-colors hover:bg-primary-container/20" role="menuitem"><p class="text-sm leading-snug text-on-surface"><span class="font-bold text-primary">Balasan Admin Baru!</span><br>{{ $ticket->subject }}</p></a>
            @empty
            @endforelse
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
            @endif
        </div>
        @if(($isAdmin && $newSupportTickets->isNotEmpty()) || (!$isAdmin && $unreadReplies->isNotEmpty()))
            <form method="POST" action="{{ $isAdmin ? route('admin.support.read') : route('support.read') }}" class="mt-3">
                @csrf
                <button type="submit" class="w-full rounded-xl bg-primary-container/10 px-2.5 py-1.5 text-xs font-semibold text-primary transition hover:bg-primary-container/20 lg:px-3 lg:py-2 lg:text-sm">{{ $isAdmin ? 'Tandai telah dibaca' : 'Tandai balasan telah dibaca' }}</button>
            </form>
        @endif
        <div class="mt-3 pt-2.5 border-t border-surface-container-high">
            <a href="{{ route('notifications.index') }}" class="block text-left text-sm text-primary font-semibold hover:underline">Lihat Semua</a>
        </div>
    </div>
</div>
