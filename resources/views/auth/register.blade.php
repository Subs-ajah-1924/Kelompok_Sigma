<x-guest-layout>
    <div class="mb-8">
        <p class="mb-3 text-sm font-semibold uppercase tracking-[0.18em] text-cyan-600">Mulai bersama TasKuy</p>
        <h1 class="text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">Buat Akun Baru</h1>
        <p class="mt-3 max-w-md text-sm leading-6 text-slate-500">Daftar untuk mengelola tugas, catatan, dan aktivitas kuliahmu dalam satu tempat.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="name" value="Nama Lengkap" class="mb-2 text-sm font-semibold text-slate-700" />
            <x-text-input id="name" class="block h-12 w-full rounded-xl border-slate-200 bg-white px-4 text-sm shadow-none placeholder:text-slate-400 focus:border-cyan-500 focus:ring-cyan-500" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="Masukkan nama lengkap" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="email" value="Email" class="mb-2 text-sm font-semibold text-slate-700" />
            <x-text-input id="email" class="block h-12 w-full rounded-xl border-slate-200 bg-white px-4 text-sm shadow-none placeholder:text-slate-400 focus:border-cyan-500 focus:ring-cyan-500" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="nama@email.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password" value="Password" class="mb-2 text-sm font-semibold text-slate-700" />
            <div class="relative">
                <x-text-input id="password" class="block h-12 w-full rounded-xl border-slate-200 bg-white px-4 pr-12 text-sm shadow-none placeholder:text-slate-400 focus:border-cyan-500 focus:ring-cyan-500" type="password" name="password" required autocomplete="new-password" placeholder="Buat password" />
                <button type="button" onclick="togglePassword('password', 'eye-icon-pass')" class="absolute inset-y-0 right-0 flex w-12 items-center justify-center text-slate-400 transition hover:text-cyan-600" aria-label="Tampilkan password">
                    <span id="eye-icon-pass" class="material-symbols-outlined text-[20px]">visibility</span>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password_confirmation" value="Konfirmasi Password" class="mb-2 text-sm font-semibold text-slate-700" />
            <div class="relative">
                <x-text-input id="password_confirmation" class="block h-12 w-full rounded-xl border-slate-200 bg-white px-4 pr-12 text-sm shadow-none placeholder:text-slate-400 focus:border-cyan-500 focus:ring-cyan-500" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Ulangi password" />
                <button type="button" onclick="togglePassword('password_confirmation', 'eye-icon-pass-conf')" class="absolute inset-y-0 right-0 flex w-12 items-center justify-center text-slate-400 transition hover:text-cyan-600" aria-label="Tampilkan password">
                    <span id="eye-icon-pass-conf" class="material-symbols-outlined text-[20px]">visibility</span>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <button type="submit" class="flex h-12 w-full items-center justify-center rounded-xl bg-cyan-500 px-4 text-sm font-bold text-white shadow-sm transition hover:bg-cyan-600 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:ring-offset-2">
            Daftar
            <span class="material-symbols-outlined ml-2 text-[18px]">arrow_forward</span>
        </button>
    </form>

    <p class="mt-7 text-center text-sm text-slate-500">Sudah punya akun? <a href="{{ route('login') }}" class="font-bold text-cyan-600 hover:text-cyan-700">Masuk sekarang.</a></p>
</x-guest-layout>
