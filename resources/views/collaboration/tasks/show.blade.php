<x-app-layout>
    <x-slot name="header">
        <div class="flex min-w-0 flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div class="min-w-0">
                <a href="{{ route('collaboration.show', $group) }}" class="mb-2 inline-flex items-center gap-1 text-sm font-semibold text-primary hover:underline"><span class="material-symbols-outlined text-[18px]">arrow_back</span>{{ $group->name }}</a>
                <h1 class="truncate text-2xl font-bold tracking-tight text-on-surface sm:text-3xl">{{ $task->title }}</h1>
            </div>
        </div>
    </x-slot>

    <div class="grid gap-5 lg:grid-cols-[1fr_350px]">
        <section class="min-w-0 space-y-5">
            <div class="rounded-2xl bg-surface-container-lowest p-6 shadow-sm">
                <h2 class="font-bold text-lg text-on-surface">Deskripsi</h2>
                <p class="mt-2 text-on-surface-variant">{{ $task->description ?: 'Tidak ada deskripsi.' }}</p>
                <div class="mt-6 flex flex-wrap gap-6 text-sm"><div><span class="block text-on-surface-variant text-xs">Deadline</span><span class="font-semibold">{{ $task->deadline?->format('d M Y') }}</span></div><div><span class="block text-on-surface-variant text-xs">Ditugaskan ke</span><span class="font-semibold">{{ $task->user?->name }}</span></div></div>
            </div>
            <div class="rounded-2xl bg-surface-container-lowest p-6 shadow-sm">
                <h2 class="font-bold text-lg text-on-surface mb-4">Komentar</h2>
                <div class="space-y-4">@foreach ($task->messages as $msg)<div class="flex gap-3"><div class="h-8 w-8 shrink-0 overflow-hidden rounded-full bg-primary/10 font-bold text-primary">@if ($msg->user->avatarUrl())<img src="{{ $msg->user->avatarUrl() }}" referrerpolicy="no-referrer" class="h-full w-full object-cover">@else<div class="flex h-full w-full items-center justify-center text-xs">{{ strtoupper(substr($msg->user->name, 0, 1)) }}</div>@endif</div><div><p class="text-sm font-semibold text-on-surface">{{ $msg->user->name }}</p><p class="text-sm text-on-surface-variant">{{ $msg->message }}</p></div></div>@endforeach</div>
                <form method="POST" action="{{ route('collaboration.tasks.comments.store', [$group, $task]) }}" class="mt-6 flex gap-2">@csrf<input name="message" required placeholder="Tulis komentar..." class="flex-1 rounded-xl border-outline-variant bg-surface-container-low px-4 py-2.5 text-sm"><button class="rounded-xl bg-primary px-4 py-2.5 text-sm font-semibold text-white">Kirim</button></form>
            </div>
        </section>
        <aside class="space-y-5">
            <section class="rounded-2xl bg-surface-container-lowest p-5 shadow-sm">
                <h2 class="font-bold text-on-surface mb-4">Lampiran</h2>
                <div class="space-y-3">
                    @forelse($task->attachments as $file)
                        <div class="flex items-center justify-between gap-2 p-3 rounded-xl border border-outline-variant/30">
                            <div class="flex items-center gap-3 overflow-hidden">
                                <span class="material-symbols-outlined text-primary">description</span>
                                <span class="text-sm truncate">{{ $file->file_name }}</span>
                            </div>
                            <div class="flex items-center gap-1">
                                <a href="{{ route('tasks.attachments.download', [$group, $task, $file]) }}" class="text-primary hover:text-primary/80"><span class="material-symbols-outlined text-[18px]">download</span></a>
                                <form method="POST" action="{{ route('tasks.attachments.destroy', [$group, $task, $file]) }}" onsubmit="return confirm('Hapus lampiran ini?')">@csrf @method('DELETE')<button class="text-error hover:text-error/80"><span class="material-symbols-outlined text-[18px]">delete</span></button></form>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-on-surface-variant text-center py-4">Belum ada lampiran.</p>
                    @endforelse
                </div>
                <form method="POST" action="{{ route('tasks.attachments.store', [$group, $task]) }}" enctype="multipart/form-data" class="mt-4 border-t pt-4">
                    @csrf
                    <input type="file" name="attachments[]" multiple required class="text-sm w-full block file:mr-4 file:rounded-full file:border-0 file:bg-primary file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white hover:file:bg-primary/90">
                    <button class="mt-3 w-full rounded-xl bg-primary px-4 py-2 text-sm font-semibold text-white">Upload Lampiran</button>
                </form>
            </section>
            <section class="rounded-2xl bg-surface-container-lowest p-5 shadow-sm">
                <h2 class="font-bold text-on-surface">Status</h2>
                @if ($task->user_id === auth()->id() || $group->owner_id === auth()->id())
                    <form method="POST" action="{{ route('collaboration.tasks.update', [$group, $task]) }}" class="mt-4 flex flex-col gap-3">@csrf @method('PATCH')
                        <input type="hidden" name="title" value="{{ $task->title }}">
                        <select name="status" class="w-full rounded-xl border-outline-variant bg-surface-container-low px-4 py-3 text-sm">
                            @foreach (['todo' => 'To Do', 'in_progress' => 'In Progress', 'done' => 'Done'] as $val => $label)
                                <option value="{{ $val }}" @selected($task->status->value === $val)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <button class="w-full rounded-xl bg-primary py-2.5 text-sm font-semibold text-white">Simpan Perubahan</button>
                    </form>
                @else
                    <div class="mt-4 rounded-xl bg-surface-container-low px-4 py-3 text-sm text-on-surface-variant italic">
                        Status hanya bisa diubah oleh {{ $task->user->name ?? 'penanggung jawab' }} atau ketua.
                    </div>
                @endif
            </section>
        </aside>
    </div>
</x-app-layout>
