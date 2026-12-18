<x-app-layout>
    <x-slot name="header">
        <div class="flex min-w-0 items-center gap-3">
            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-primary-container/15 text-primary">
                <span class="material-symbols-outlined" aria-hidden="true">admin_panel_settings</span>
            </div>
            <div class="min-w-0">
                <p class="text-xs font-bold uppercase tracking-[0.16em] text-primary">Panel Administrasi</p>
                <h1 class="truncate text-2xl font-bold tracking-tight text-on-surface">Kelola User</h1>
            </div>
        </div>
    </x-slot>

    @if (session('success'))
        <div class="mb-6 flex items-center gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700" role="status">
            <span class="material-symbols-outlined text-[20px]">check_circle</span>
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">
            <p class="font-semibold">Periksa kembali data yang dimasukkan.</p>
            <ul class="mt-1 list-inside list-disc">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="mb-6 overflow-hidden rounded-3xl border border-amber-200 bg-gradient-to-br from-amber-50 to-orange-50 shadow-xs">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-amber-200/70 px-5 py-5 sm:px-6">
            <div>
                <h2 class="flex items-center gap-2 text-lg font-bold text-amber-950"><span class="material-symbols-outlined text-amber-600">shield_person</span>Akun Admin</h2>
                <p class="mt-1 text-sm text-amber-800/75">Akun dengan akses khusus untuk mengelola pengguna.</p>
            </div>
            <span class="rounded-full bg-amber-100 px-3 py-1.5 text-xs font-bold text-amber-700">{{ $adminUsers }} admin</span>
        </div>
        <div class="divide-y divide-amber-200/70">
            @foreach ($admins as $admin)
                <div class="flex flex-wrap items-center justify-between gap-4 px-5 py-4 sm:px-6">
                    <div class="flex items-center gap-3">@if ($admin->avatarUrl())
                            <img src="{{ $admin->avatarUrl() }}" alt="Foto profil {{ $admin->name }}" class="h-10 w-10 rounded-xl object-cover">
                        @else
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-200 font-bold text-amber-800">{{ mb_strtoupper(mb_substr($admin->name, 0, 1)) }}</div>
                        @endif
                        <div><p class="font-bold text-amber-950">{{ $admin->name }}</p><p class="text-sm text-amber-800/75">{{ $admin->email }}</p></div></div>
                    <div class="flex items-center gap-2 text-xs font-bold text-emerald-700"><span class="h-2 w-2 rounded-full bg-emerald-500"></span>{{ $admin->is_active ? 'Aktif' : 'Nonaktif' }}</div>
                </div>
            @endforeach
        </div>
    </section>

    <div class="mb-6 grid gap-4 sm:grid-cols-3">
        <div class="rounded-2xl border border-outline-variant/60 bg-surface-container-lowest p-5 shadow-xs">
            <div class="flex items-center justify-between"><span class="text-sm font-medium text-on-surface-variant">Total User</span><span class="material-symbols-outlined text-primary">group</span></div>
            <p class="mt-3 text-3xl font-bold text-on-surface">{{ $totalUsers }}</p>
        </div>
        <div class="rounded-2xl border border-outline-variant/60 bg-surface-container-lowest p-5 shadow-xs">
            <div class="flex items-center justify-between"><span class="text-sm font-medium text-on-surface-variant">User Aktif</span><span class="material-symbols-outlined text-emerald-500">verified_user</span></div>
            <p class="mt-3 text-3xl font-bold text-on-surface">{{ $activeUsers }}</p>
        </div>
        <div class="rounded-2xl border border-outline-variant/60 bg-surface-container-lowest p-5 shadow-xs">
            <div class="flex items-center justify-between"><span class="text-sm font-medium text-on-surface-variant">Admin</span><span class="material-symbols-outlined text-amber-500">shield_person</span></div>
            <p class="mt-3 text-3xl font-bold text-on-surface">{{ $adminUsers }}</p>
        </div>
    </div>

    <section class="overflow-hidden rounded-3xl border border-outline-variant/60 bg-surface-container-lowest shadow-xs">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-outline-variant/50 px-5 py-5 sm:px-6">
            <div>
                <h2 class="text-lg font-bold text-on-surface">Daftar Pengguna</h2>
                <p class="mt-1 text-sm text-on-surface-variant">Pantau aktivitas dan kelola akses akun pengguna biasa.</p>
            </div>
            <span class="rounded-full bg-primary-container/15 px-3 py-1.5 text-xs font-bold text-primary">{{ $totalUsers }} akun terdaftar</span>
        </div>

        <div class="divide-y divide-outline-variant/40">
            @forelse ($users as $user)
                <article class="p-5 transition hover:bg-surface-container-low/50 sm:p-6">
                    <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
                        <div class="flex min-w-0 items-center gap-4">
                            @if ($user->avatarUrl())
                                <img src="{{ $user->avatarUrl() }}" alt="Foto profil {{ $user->name }}" class="h-12 w-12 shrink-0 rounded-2xl object-cover">
                            @else
                                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-primary-container/15 text-lg font-bold text-primary">
                                    {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
                                </div>
                            @endif
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h3 class="truncate font-bold text-on-surface">{{ $user->name }}</h3>
                                    @if ($user->is_admin)
                                        <span class="rounded-full bg-amber-100 px-2 py-1 text-[10px] font-extrabold uppercase tracking-wide text-amber-700">Admin</span>
                                    @endif
                                    <span class="rounded-full px-2 py-1 text-[10px] font-extrabold uppercase tracking-wide {{ ! $user->is_verified ? 'bg-amber-100 text-amber-700' : ($user->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700') }}">{{ ! $user->is_verified ? 'Belum Verifikasi' : ($user->is_active ? 'Aktif' : 'Nonaktif') }}</span>
                                </div>
                                <p class="mt-1 truncate text-sm text-on-surface-variant">{{ $user->email }}</p>
                                <p class="mt-1 flex items-center gap-1.5 text-xs text-outline"><span class="material-symbols-outlined text-[15px]">schedule</span> Login terakhir: {{ $user->last_login_at?->format('d M Y, H:i') ?? 'Belum pernah login' }}</p>
                            </div>
                        </div>

                        @if (! $user->is_admin)
                            <div class="flex flex-wrap gap-2 lg:justify-end">
                                <form method="POST" action="{{ route('admin.users.toggle-active', $user) }}" onsubmit="return confirm('{{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }} akun {{ addslashes($user->name) }}?');">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="inline-flex h-10 items-center gap-2 rounded-xl border px-3.5 text-sm font-bold transition {{ $user->is_active ? 'border-red-200 text-red-600 hover:bg-red-50' : 'border-emerald-200 text-emerald-600 hover:bg-emerald-50' }}">
                                        <span class="material-symbols-outlined text-[18px]">{{ $user->is_active ? 'person_off' : 'person_check' }}</span>
                                        {{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Hapus akun {{ addslashes($user->name) }} secara permanen? Data akun dan aktivitas terkait akan dihapus.');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="inline-flex h-10 items-center gap-2 rounded-xl border border-red-200 px-3.5 text-sm font-bold text-red-600 transition hover:bg-red-50">
                                        <span class="material-symbols-outlined text-[18px]">delete</span>
                                        Hapus Akun
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>

                    @if (! $user->is_admin)
                        <details class="mt-4 rounded-2xl bg-surface-container-low p-4">
                            <summary class="flex cursor-pointer list-none items-center justify-between text-sm font-bold text-on-surface"><span class="flex items-center gap-2"><span class="material-symbols-outlined text-[18px] text-primary">lock_reset</span>Reset password</span><span class="material-symbols-outlined text-[18px] text-on-surface-variant">expand_more</span></summary>
                            <form method="POST" action="{{ route('admin.users.password', $user) }}" class="mt-4 grid gap-3 md:grid-cols-[1fr_1fr_auto] md:items-end">
                                @csrf @method('PUT')
                                <label class="text-xs font-bold text-on-surface-variant">Password baru<input type="password" name="password" required minlength="8" placeholder="Minimal 8 karakter" class="mt-1.5 h-11 w-full rounded-xl border-outline-variant bg-surface-container-lowest px-3 text-sm focus:border-primary focus:ring-primary"></label>
                                <label class="text-xs font-bold text-on-surface-variant">Konfirmasi password<input type="password" name="password_confirmation" required minlength="8" placeholder="Ulangi password" class="mt-1.5 h-11 w-full rounded-xl border-outline-variant bg-surface-container-lowest px-3 text-sm focus:border-primary focus:ring-primary"></label>
                                <button type="submit" class="inline-flex h-11 items-center justify-center gap-2 rounded-xl bg-primary px-4 text-sm font-bold text-white transition hover:opacity-90"><span class="material-symbols-outlined text-[18px]">save</span>Simpan</button>
                            </form>
                        </details>
                    @endif
                </article>
            @empty
                <div class="px-6 py-12 text-center text-sm text-on-surface-variant">Belum ada user terdaftar.</div>
            @endforelse
        </div>

        @if ($users->hasPages())
            <div class="border-t border-outline-variant/50 px-5 py-4 sm:px-6">{{ $users->links() }}</div>
        @endif
    </section>
</x-app-layout>
