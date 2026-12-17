<x-guest-layout>
    <div class="mb-8">
        <p class="mb-3 text-sm font-semibold uppercase tracking-[0.18em] text-cyan-600">Hampir selesai</p>
        <h1 class="text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">Buat Password</h1>
        <p class="mt-3 max-w-md text-sm leading-6 text-slate-500">Buat password untuk akun TasKuy agar kamu dapat masuk kembali tanpa Google.</p>
    </div>

    <form method="POST" action="{{ route('auth.google.password') }}" class="space-y-5">
        @csrf
        <div>
            <x-input-label for="password" value="Password" class="mb-2 text-sm font-semibold text-slate-700" />
            <x-text-input id="password" class="block h-12 w-full rounded-xl border-slate-200 bg-white px-4 text-sm shadow-none placeholder:text-slate-400 focus:border-cyan-500 focus:ring-cyan-500" type="password" name="password" required autofocus autocomplete="new-password" placeholder="Minimal 8 karakter" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>
        <div>
            <x-input-label for="password_confirmation" value="Konfirmasi Password" class="mb-2 text-sm font-semibold text-slate-700" />
            <x-text-input id="password_confirmation" class="block h-12 w-full rounded-xl border-slate-200 bg-white px-4 text-sm shadow-none placeholder:text-slate-400 focus:border-cyan-500 focus:ring-cyan-500" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Ulangi password" />
        </div>
        <button type="submit" class="flex h-12 w-full items-center justify-center rounded-xl bg-cyan-500 px-4 text-sm font-bold text-white shadow-sm transition hover:bg-cyan-600 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:ring-offset-2">
            Simpan Password
            <span class="material-symbols-outlined ml-2 text-[18px]">arrow_forward</span>
        </button>
    </form>
</x-guest-layout>
