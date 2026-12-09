<x-app-layout>
    <x-slot name="header">
        <div class="flex min-w-0 flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div class="min-w-0 flex-1">
                <a href="{{ route('collaboration.index') }}" class="mb-2 inline-flex items-center gap-1 text-sm font-semibold text-primary hover:underline"><span class="material-symbols-outlined text-[18px]">arrow_back</span>Kolaborasi</a>
                <h1 class="truncate text-2xl font-bold tracking-tight text-on-surface sm:text-3xl">{{ $group->name }}</h1>
                <p class="mt-1 text-sm text-on-surface-variant">{{ $group->description ?: 'Ruang kerja kelompok untuk mengatur tugas bersama.' }}</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <span class="w-fit max-w-full rounded-full bg-primary/10 px-3 py-2 text-xs font-bold text-primary">Kode: {{ $group->invite_code }}</span>
                @if ($group->owner_id === auth()->id())
                    <button type="button" onclick="document.getElementById('delete-group-dialog').showModal()" class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-error/10 text-error transition hover:bg-error hover:text-white" title="Hapus Kelompok">
                        <span class="material-symbols-outlined text-[22px]">delete</span>
                    </button>

                    <dialog id="delete-group-dialog" class="w-full max-w-md rounded-2xl bg-surface-container-lowest p-0 text-on-surface shadow-2xl backdrop:bg-black/40">
                        <div class="p-6">
                            <h2 class="text-xl font-bold text-error">Hapus Kelompok</h2>
                            <p class="mt-3 text-sm text-on-surface-variant">Apakah Anda yakin ingin menghapus kelompok <b>{{ $group->name }}</b>? Seluruh data tugas dan riwayat diskusi akan dihapus secara permanen.</p>
                            <div class="mt-6 flex justify-end gap-3">
                                <button type="button" onclick="this.closest('dialog').close()" class="rounded-xl px-4 py-2 text-sm font-semibold hover:bg-surface-container">Batal</button>
                                <form method="POST" action="{{ route('collaboration.destroy', $group) }}">
                                    @csrf @method('DELETE')
                                    <button class="rounded-xl bg-error px-4 py-2 text-sm font-bold text-white shadow-sm hover:opacity-90">Hapus Sekarang</button>
                                </form>
                            </div>
                        </div>
                    </dialog>
                @endif
            </div>
        </div>
    </x-slot>

    @php
        $done = $group->tasks->where('status', \App\TaskStatus::Done)->count();
        $total = $group->tasks->count();
    @endphp

    <div class="grid gap-5 lg:grid-cols-[minmax(0,1fr)_300px]">
        <section class="min-w-0 rounded-2xl bg-surface-container-lowest p-5 shadow-sm sm:p-6">
            <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between"><div><h2 class="text-xl font-bold text-on-surface">Tugas kelompok</h2><p class="mt-1 text-sm text-on-surface-variant">{{ $done }} dari {{ $total }} tugas selesai.</p></div><button type="button" onclick="document.getElementById('create-task').showModal()" class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-primary px-4 py-2.5 sm:w-auto text-sm font-semibold text-white shadow-sm hover:opacity-90"><span class="material-symbols-outlined text-[18px]">add</span>Tugas</button></div>
            <div class="space-y-3">
                @forelse ($group->tasks as $task)
                    <a href="{{ route('collaboration.tasks.show', [$group, $task]) }}" class="block rounded-xl border border-outline-variant/50 p-4 transition hover:bg-surface-container-low focus:outline-none focus:ring-2 focus:ring-primary/20">
                        <div class="flex flex-wrap items-start justify-between gap-3"><div class="min-w-0"><h3 class="font-bold text-on-surface">{{ $task->title }}</h3><p class="mt-1 text-sm text-on-surface-variant">{{ $task->description ?: 'Belum ada deskripsi tugas.' }}</p></div><span class="rounded-full px-2.5 py-1 text-xs font-bold {{ $task->status === \App\TaskStatus::Done ? 'bg-emerald-100 text-emerald-700' : ($task->status === \App\TaskStatus::InProgress ? 'bg-sky-100 text-sky-700' : 'bg-amber-100 text-amber-700') }}">{{ $task->status->label() }}</span></div>
                        <div class="mt-3 flex flex-wrap gap-4 border-t border-outline-variant/30 pt-3 text-xs text-on-surface-variant"><span>{{ $task->user?->name ?? 'Belum ditugaskan' }}</span><span>{{ $task->deadline?->format('d M Y') ?: 'Tanpa deadline' }}</span></div>
                    </a>
                @empty
                    <div class="rounded-xl border border-dashed border-outline-variant px-6 py-12 text-center"><span class="material-symbols-outlined text-4xl text-primary">task_alt</span><p class="mt-2 font-semibold text-on-surface">Belum ada tugas</p><p class="mt-1 text-sm text-on-surface-variant">Tambahkan tugas pertama untuk kelompok ini.</p></div>
                @endforelse
            </div>
        </section>
        <aside class="space-y-5">
            <section class="rounded-2xl bg-surface-container-lowest p-5 shadow-sm"><h2 class="font-bold text-on-surface">Anggota ({{ $group->members->count() }})</h2><div class="mt-4 space-y-3">@foreach ($group->members as $member)<div class="flex items-center gap-3"><div class="h-9 w-9 shrink-0 overflow-hidden rounded-full bg-primary/10 font-bold text-primary">@if ($member->avatar)<img src="{{ asset('storage/'.$member->avatar) }}" alt="Foto profil {{ $member->name }}" class="h-full w-full object-cover">@else<div class="flex h-full w-full items-center justify-center">{{ strtoupper(substr($member->name, 0, 1)) }}</div>@endif</div><div class="min-w-0"><p class="truncate text-sm font-semibold text-on-surface">{{ $member->name }}</p><p class="text-xs text-on-surface-variant">{{ $member->pivot->role === 'owner' ? 'Ketua' : 'Anggota' }}</p></div></div>@endforeach</div></section>
            <section class="rounded-2xl bg-primary p-5 text-white shadow-sm"><p class="text-xs font-semibold uppercase tracking-wider text-white/70">Progress</p><p class="mt-1 text-3xl font-bold">{{ $total ? round($done / $total * 100) : 0 }}%</p><div class="mt-4 h-2 rounded-full bg-white/20"><div class="h-full rounded-full bg-white" style="width: {{ $total ? round($done / $total * 100) : 0 }}%"></div></div></section>
            <section class="rounded-2xl bg-surface-container-lowest p-5 shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="font-bold text-on-surface flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary">chat</span>
                        Diskusi Kelompok
                    </h2>
                    <span class="text-xs font-semibold text-on-surface-variant">{{ $group->messages->count() }} pesan</span>
                </div>
                
                <div class="space-y-4">
                    <div class="h-80 overflow-y-auto flex flex-col gap-4 pr-1" id="chat-container">
                        @forelse($group->messages->sortBy('created_at') as $message)
                            <div class="flex gap-2 items-end {{ $message->user_id === auth()->id() ? 'justify-end' : 'justify-start' }}">
                                @if ($message->user_id !== auth()->id())
                                    <div class="h-9 w-9 shrink-0 overflow-hidden rounded-full bg-primary/10 text-primary flex items-center justify-center text-xs font-bold shadow-sm">
                                        @if ($message->user->avatar)
                                            <img src="{{ asset('storage/'.$message->user->avatar) }}" class="h-full w-full object-cover">
                                        @else
                                            {{ strtoupper(substr($message->user->name, 0, 1)) }}
                                        @endif
                                    </div>
                                @endif
                                
                                <div class="max-w-[85%] flex flex-col {{ $message->user_id === auth()->id() ? 'items-end' : 'items-start' }}">
                                    @if ($message->user_id !== auth()->id())
                                        <span class="text-[10px] text-on-surface-variant mb-1 ml-1">{{ $message->user->name }}</span>
                                    @endif
                                    <div class="rounded-2xl {{ $message->user_id === auth()->id() ? 'bg-primary text-white rounded-tr-none' : 'bg-surface-container-high text-on-surface rounded-tl-none' }} px-4 py-2.5 text-sm shadow-sm">
                                        <p class="leading-relaxed">{{ $message->message }}</p>
                                        <p class="text-[9px] {{ $message->user_id === auth()->id() ? 'text-white/70' : 'text-on-surface-variant/70' }} mt-1 text-right">{{ $message->created_at->format('H:i') }}</p>
                                    </div>
                                </div>
                                
                                @if ($message->user_id === auth()->id())
                                    <div class="h-9 w-9 shrink-0 overflow-hidden rounded-full bg-primary/10 text-primary flex items-center justify-center text-xs font-bold shadow-sm">
                                        @if ($message->user->avatar)
                                            <img src="{{ asset('storage/'.$message->user->avatar) }}" class="h-full w-full object-cover">
                                        @else
                                            {{ strtoupper(substr($message->user->name, 0, 1)) }}
                                        @endif
                                    </div>
                                @endif
                            </div>
                        @empty
                            <p class="text-xs text-on-surface-variant text-center my-auto">Belum ada pesan.</p>
                        @endforelse
                    </div>

                    <form id="chat-form" class="flex gap-2">
                        @csrf
                        <input name="message" id="message-input" required placeholder="Tulis pesan..." class="flex-1 rounded-xl border border-outline-variant bg-surface-container-low px-4 py-2.5 text-sm focus:ring-1 focus:ring-primary outline-none">
                        <button type="submit" id="send-button" class="rounded-xl bg-primary p-2 text-white shadow-sm hover:opacity-90 transition">
                            <span class="material-symbols-outlined">send</span>
                        </button>
                    </form>
                </div>
            </section>
            
            <script>
                const container = document.getElementById('chat-container');
                const form = document.getElementById('chat-form');
                const groupId = {{ $group->id }};
                
                container.scrollTop = container.scrollHeight;
                
                window.Echo.private('chat.' + groupId)
                    .listen('MessageSent', (e) => {
                        appendMessage(e.message, false);
                    });

                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    const input = document.getElementById('message-input');
                    const msg = input.value;
                    const btn = document.getElementById('send-button');
                    
                    btn.disabled = true;
                    
                    axios.post('{{ route("collaboration.messages.store", $group) }}', { message: msg })
                        .then(res => {
                            appendMessage(res.data.message, true);
                            input.value = '';
                            btn.disabled = false;
                        });
                });

                function appendMessage(msg, isMe) {
                    const html = \`
                        <div class="flex gap-2 items-end \${isMe ? 'justify-end' : 'justify-start'}">
                            \${!isMe ? \`<div class="h-9 w-9 shrink-0 overflow-hidden rounded-full bg-primary/10 text-primary flex items-center justify-center text-xs font-bold shadow-sm">\${msg.user.name[0]}</div>\` : ''}
                            <div class="max-w-[85%] flex flex-col \${isMe ? 'items-end' : 'items-start'}">
                                \${!isMe ? \`<span class="text-[10px] text-on-surface-variant mb-1 ml-1">\${msg.user.name}</span>\` : ''}
                                <div class="rounded-2xl \${isMe ? 'bg-primary text-white rounded-tr-none' : 'bg-surface-container-high text-on-surface rounded-tl-none'} px-4 py-2.5 text-sm shadow-sm">
                                    <p class="leading-relaxed">\${msg.message}</p>
                                    <p class="text-[9px] \${isMe ? 'text-white/70' : 'text-on-surface-variant/70'} mt-1 text-right">Baru saja</p>
                                </div>
                            </div>
                            \${isMe ? \`<div class="h-9 w-9 shrink-0 overflow-hidden rounded-full bg-primary/10 text-primary flex items-center justify-center text-xs font-bold shadow-sm">\${msg.user.name[0]}</div>\` : ''}
                        </div>
                    \`;
                    container.insertAdjacentHTML('beforeend', html);
                    container.scrollTop = container.scrollHeight;
                }
            </script>
        </aside>
    </div>

    <dialog id="create-task" class="w-full max-w-lg rounded-2xl bg-surface-container-lowest p-0 text-on-surface shadow-xl backdrop:bg-black/40"><form method="POST" action="{{ route('collaboration.tasks.store', $group) }}" class="p-6">@csrf<h2 class="text-xl font-bold">Tambah tugas kelompok</h2><div class="mt-5 grid gap-4"><input name="title" required placeholder="Judul tugas" class="rounded-xl border-outline-variant bg-surface-container-low px-4 py-3"><textarea name="description" placeholder="Deskripsi tugas" class="rounded-xl border-outline-variant bg-surface-container-low px-4 py-3"></textarea><label class="grid gap-1 text-sm font-medium text-on-surface">Deadline<input name="deadline" type="date" required class="rounded-xl border-outline-variant bg-surface-container-low px-4 py-3"></label><select name="assignee_id" class="rounded-xl border-outline-variant bg-surface-container-low px-4 py-3"><option value="">Tetapkan ke saya</option>@foreach ($group->members as $member)<option value="{{ $member->id }}">{{ $member->name }}</option>@endforeach</select></div><div class="mt-6 flex justify-end gap-2"><button type="button" onclick="this.closest('dialog').close()" class="rounded-xl px-4 py-2 text-sm">Batal</button><button class="rounded-xl bg-primary px-4 py-2 text-sm font-semibold text-white">Simpan</button></div></form></dialog>
</x-app-layout>
