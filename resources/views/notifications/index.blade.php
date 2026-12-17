<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-surface-container flex items-center justify-center text-primary-container shadow-xs">
                <span class="material-symbols-outlined text-[24px]">notifications</span>
            </div>
            <h1 class="font-headline-lg text-headline-lg text-on-surface font-bold tracking-tight">Notifikasi</h1>
        </div>
    </x-slot>

    @if($isAdmin ?? false)
        <div class="rounded-2xl border border-surface-container-high bg-surface-container-lowest p-5 shadow-xs"><div class="flex items-center justify-between"><div><h2 class="text-xl font-bold">Semua Notifikasi</h2><p class="mt-1 text-sm text-on-surface-variant">Riwayat laporan bantuan yang masuk dari pengguna.</p></div><a href="{{ route('admin.support.index') }}" class="rounded-xl bg-primary px-4 py-2 text-sm font-bold text-white">Kelola Laporan</a></div><div class="mt-5 divide-y divide-surface-container-high">@forelse($adminTickets as $ticket)<a href="{{ route('admin.support.index') }}" class="flex items-start gap-3 py-4 transition hover:bg-surface-container-low"><span class="mt-1 flex h-9 w-9 shrink-0 items-center justify-center rounded-xl {{ $ticket->status === 'baru' ? 'bg-red-100 text-red-600' : 'bg-surface-container text-primary' }}"><x-ui.icon name="support_agent" size="19" /></span><span class="min-w-0 flex-1"><span class="block font-semibold">{{ $ticket->subject }}</span><span class="mt-1 block text-sm text-on-surface-variant">{{ $ticket->user->name }} · {{ $ticket->category }}</span><span class="mt-1 block text-xs text-outline">{{ $ticket->created_at->format('d M Y, H:i') }} · {{ ucfirst($ticket->status) }}</span></span><x-ui.icon name="chevron_right" size="19" class="text-outline" /></a>@empty<p class="py-8 text-center text-sm text-on-surface-variant">Belum ada notifikasi.</p>@endforelse</div></div><div class="mt-4">{{ $adminTickets->links() }}</div>
    @else
    <div class="flex flex-col gap-4">
        @foreach (['overdue' => 'Terlambat', 'today' => 'Hari Ini', 'soon' => '1-3 Hari Lagi', 'upcoming' => '4-7 Hari Lagi', 'later' => 'Lebih dari 7 Hari'] as $key => $label)
            <div class="rounded-2xl bg-surface-container-lowest p-5 border border-surface-container-high shadow-xs flex flex-col gap-3">
                <div class="flex items-center justify-between">
                    <h3 class="font-title-md text-title-md text-on-surface font-semibold">{{ $label }}</h3>
                    @if ($$key->isNotEmpty())
                        <form method="POST" action="{{ route('notifications.markGroupDone', $key) }}">
                            @csrf
                            <button type="submit" class="flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-primary-container/10 hover:bg-primary-container/20 text-primary font-label-sm text-label-sm font-semibold transition-all">
                                <span class="material-symbols-outlined text-[16px]">done_all</span>
                                <span>Tandai Selesai</span>
                            </button>
                        </form>
                    @endif
                </div>
                @forelse ($$key as $task)
                    <a href="{{ route('tasks.show', $task) }}" class="flex items-center justify-between p-3 rounded-xl bg-surface-container-low/60 dark:bg-slate-800/60 border border-surface-container-high dark:border-slate-700 hover:border-primary-container transition-colors">
                        <div class="flex flex-col min-w-0">
                            <span class="font-title-md text-title-md text-on-surface font-medium truncate">{{ $task->title }}</span>
                            <span class="font-body-sm text-body-sm text-on-surface-variant">{{ $task->course->name ?? 'Tanpa mata kuliah' }} • {{ $task->deadline->format('d M Y, H:i') }}</span>
                        </div>
                        <span class="material-symbols-outlined text-outline text-[18px]">chevron_right</span>
                    </a>
                @empty
                    <p class="font-body-sm text-body-sm text-on-surface-variant">Tidak ada tugas.</p>
                @endforelse
            </div>
        @endforeach
    </div>
    @endif
</x-app-layout>
