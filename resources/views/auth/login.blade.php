<x-guest-layout>
    <x-auth-session-status class="mb-5" :status="session('status')" />

    <div class="mb-8">
        <p class="mb-3 text-sm font-semibold uppercase tracking-[0.18em] text-cyan-600">Selamat datang di TasKuy</p>
        <h1 class="text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">Selamat Datang Kembali!</h1>
        <p class="mt-3 max-w-md text-sm leading-6 text-slate-500">Kelola tugas, catatan, dan aktivitas kuliahmu dalam satu tempat.</p>
    </div>

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="email" value="Email" class="mb-2 text-sm font-semibold text-slate-700" />
            <x-text-input id="email" class="block h-12 w-full rounded-xl border-slate-200 bg-white px-4 text-sm shadow-none placeholder:text-slate-400 focus:border-cyan-500 focus:ring-cyan-500" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="nama@email.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <div class="mb-2 flex items-center justify-between">
                <x-input-label for="password" value="Password" class="text-sm font-semibold text-slate-700" />
                @if (Route::has('password.request'))
                    <a class="text-xs font-semibold text-cyan-600 hover:text-cyan-700" href="{{ route('password.request') }}">Lupa Password?</a>
                @endif
            </div>
            <div class="relative">
                <x-text-input id="password" class="block h-12 w-full rounded-xl border-slate-200 bg-white px-4 pr-12 text-sm shadow-none placeholder:text-slate-400 focus:border-cyan-500 focus:ring-cyan-500" type="password" name="password" required autocomplete="current-password" placeholder="Masukkan password" />
                <button type="button" onclick="togglePassword('password', 'eye-icon-login')" class="absolute inset-y-0 right-0 flex w-12 items-center justify-center text-slate-400 transition hover:text-cyan-600" aria-label="Tampilkan password">
                    <span id="eye-icon-login" class="material-symbols-outlined text-[20px]">visibility</span>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <label for="remember_me" class="flex cursor-pointer items-center gap-2 text-sm text-slate-500">
            <input id="remember_me" type="checkbox" class="h-4 w-4 rounded border-slate-300 text-cyan-600 shadow-none focus:ring-cyan-500" name="remember">
            <span>Remember Me</span>
        </label>

        <button type="submit" class="flex h-12 w-full items-center justify-center rounded-xl bg-cyan-500 px-4 text-sm font-bold text-white shadow-sm transition hover:bg-cyan-600 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:ring-offset-2">
            Masuk
            <span class="material-symbols-outlined ml-2 text-[18px]">arrow_forward</span>
        </button>
    </form>

    <p class="mt-7 text-center text-sm text-slate-500">Belum punya akun? <a href="{{ route('register') }}" class="font-bold text-cyan-600 hover:text-cyan-700">Daftar sekarang.</a></p>
</x-guest-layout>
