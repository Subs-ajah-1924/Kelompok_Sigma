<x-app-layout>
    <x-slot name="header"><h1 class="text-2xl font-bold">Kirim Pengumuman Email</h1></x-slot>
    <div class="mx-auto max-w-3xl rounded-2xl border border-outline-variant/60 bg-surface-container-lowest p-6 shadow-xs sm:p-8">
        @if (session('success'))<div class="mb-6 rounded-xl bg-emerald-50 p-4 text-sm font-semibold text-emerald-700">{{ session('success') }}</div>@endif
        @if ($errors->any())<div class="mb-6 rounded-xl bg-red-50 p-4 text-sm text-red-700"><ul class="list-disc pl-5">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        <form method="POST" action="{{ route('admin.announcements.store') }}" x-data="{ mode: '{{ old('recipient_mode', 'all') }}' }" class="space-y-5">
            @csrf
            <div><label class="mb-2 block text-sm font-bold">Judul pengumuman</label><input name="title" value="{{ old('title') }}" required class="w-full rounded-xl border-outline-variant" placeholder="Tulis judul pengumuman..."></div>
            <div><label class="mb-2 block text-sm font-bold">Isi pengumuman</label><textarea name="body" required rows="8" class="w-full rounded-xl border-outline-variant" placeholder="Tulis informasi yang ingin disampaikan...">{{ old('body') }}</textarea></div>
            <fieldset><legend class="mb-3 text-sm font-bold">Penerima</legend><div class="grid gap-3 sm:grid-cols-2"><label class="flex cursor-pointer items-center gap-3 rounded-xl border p-4"><input type="radio" name="recipient_mode" value="all" x-model="mode"><span><strong>Semua pengguna</strong><small class="block text-slate-500">Kirim ke semua akun aktif</small></span></label><label class="flex cursor-pointer items-center gap-3 rounded-xl border p-4"><input type="radio" name="recipient_mode" value="selected" x-model="mode"><span><strong>Pilih satu per satu</strong><small class="block text-slate-500">Pilih penerima tertentu</small></span></label></div></fieldset>
            <div x-show="mode === 'selected'" x-cloak class="rounded-xl bg-slate-50 p-4"><p class="mb-3 text-sm font-bold">Pilih pengguna</p><div class="max-h-64 space-y-2 overflow-y-auto">@foreach ($users as $user)<label class="flex items-center gap-3 rounded-lg bg-white p-3"><input type="checkbox" name="user_ids[]" value="{{ $user->id }}" @checked(in_array($user->id, old('user_ids', [])))><span class="text-sm"><strong>{{ $user->name }}</strong><span class="block text-slate-500">{{ $user->email }}</span></span></label>@endforeach</div></div>
            <button class="w-full rounded-xl bg-primary px-4 py-3 font-bold text-white transition hover:opacity-90">Kirim Pengumuman</button>
        </form>
    </div>
</x-app-layout>
