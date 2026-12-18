<x-guest-layout>
    <x-auth-session-status class="mb-5" :status="session('status')" />

    <div class="mb-8">
        <p class="mb-3 text-sm font-semibold uppercase tracking-[0.18em] text-cyan-600">Selamat datang di TasKuy</p>
        <h1 class="text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">Selamat Datang Kembali!</h1>
        <p class="mt-3 max-w-md text-sm leading-6 text-slate-500">Kelola tugas, catatan, dan aktivitas kuliahmu dalam satu tempat.</p>
    </div>

    <a href="{{ route('auth.google.redirect', ['intent' => 'login']) }}" class="flex h-12 w-full items-center justify-center gap-3 rounded-xl border border-slate-200 bg-white px-4 text-sm font-semibold text-slate-700 shadow-xs transition hover:border-slate-300 hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:ring-offset-2">
        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" aria-hidden="true">
            <path fill="#4285F4" d="M23.745 12.27c0-.79-.07-1.54-.19-2.27h-11.3v4.51h6.47c-.29 1.48-1.14 2.73-2.4 3.58v3h3.86c2.26-2.09 3.56-5.17 3.56-8.82Z"/>
            <path fill="#34A853" d="M12.255 24c3.24 0 5.95-1.08 7.93-2.91l-3.86-3c-1.08.72-2.45 1.16-4.07 1.16-3.13 0-5.78-2.11-6.73-4.96h-3.98v3.09C3.515 21.3 7.565 24 12.255 24Z"/>
            <path fill="#FBBC05" d="M5.525 14.29c-.25-.72-.38-1.49-.38-2.29s.14-1.57.38-2.29V6.62h-3.98a11.86 11.86 0 0 0 0 10.76l3.98-3.09Z"/>
            <path fill="#EA4335" d="M12.255 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C18.205 1.19 15.495 0 12.255 0c-4.69 0-8.74 2.7-10.71 6.62l3.98 3.09c.95-2.85 3.6-4.96 6.73-4.96Z"/>
        </svg>
        <span>Masuk dengan Google</span>
    </a>

    <div class="my-6 flex items-center gap-3 text-xs font-medium text-slate-400">
        <span class="h-px flex-1 bg-slate-200"></span>
        <span>atau masuk dengan email</span>
        <span class="h-px flex-1 bg-slate-200"></span>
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
                <button type="button" data-password-toggle="password" data-password-icon="eye-icon-login" class="absolute inset-y-0 right-0 flex w-12 items-center justify-center text-slate-400 transition hover:text-cyan-600" aria-label="Tampilkan password">
                    <span id="eye-icon-login" class="material-symbols-outlined text-[20px]">visibility</span>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="captcha" value="Kode keamanan" class="mb-2 text-sm font-semibold text-slate-700" />
            <div class="flex items-center gap-3">
                <img id="login-captcha" src="{{ route('login.captcha') }}" alt="Kode CAPTCHA" class="h-14 w-[180px] rounded-xl border border-slate-200 bg-slate-100">
                <button type="button" onclick="document.getElementById('login-captcha').src='{{ route('login.captcha') }}?t='+Date.now()" class="rounded-xl border border-slate-200 px-3 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-50" aria-label="Muat ulang CAPTCHA">↻</button>
            </div>
            <x-text-input id="captcha" class="mt-3 block h-12 w-full rounded-xl border-slate-200 bg-white px-4 text-sm uppercase tracking-[0.3em]" type="text" name="captcha" required maxlength="5" autocomplete="off" placeholder="Masukkan kode pada gambar" />
            <x-input-error :messages="$errors->get('captcha')" class="mt-2" />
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
