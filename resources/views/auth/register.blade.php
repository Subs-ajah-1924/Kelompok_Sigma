<x-guest-layout>
    <div class="mb-8">
        <p class="mb-3 text-sm font-semibold uppercase tracking-[0.18em] text-cyan-600">Mulai bersama TasKuy</p>
        <h1 class="text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">Buat Akun Baru</h1>
        <p class="mt-3 max-w-md text-sm leading-6 text-slate-500">Buat akun TasKuy dan mulai kelola tugas, catatan, serta aktivitas kuliahmu.</p>
    </div>

    <a href="{{ route('auth.google.redirect') }}" class="flex h-12 w-full items-center justify-center gap-3 rounded-xl border border-slate-200 bg-white px-4 text-sm font-semibold text-slate-700 shadow-xs transition hover:border-slate-300 hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:ring-offset-2">
        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" aria-hidden="true">
            <path fill="#4285F4" d="M23.745 12.27c0-.79-.07-1.54-.19-2.27h-11.3v4.51h6.47c-.29 1.48-1.14 2.73-2.4 3.58v3h3.86c2.26-2.09 3.56-5.17 3.56-8.82Z"/><path fill="#34A853" d="M12.255 24c3.24 0 5.95-1.08 7.93-2.91l-3.86-3c-1.08.72-2.45 1.16-4.07 1.16-3.13 0-5.78-2.11-6.73-4.96h-3.98v3.09C3.515 21.3 7.565 24 12.255 24Z"/><path fill="#FBBC05" d="M5.525 14.29c-.25-.72-.38-1.49-.38-2.29s.14-1.57.38-2.29V6.62h-3.98a11.86 11.86 0 0 0 0 10.76l3.98-3.09Z"/><path fill="#EA4335" d="M12.255 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C18.205 1.19 15.495 0 12.255 0c-4.69 0-8.74 2.7-10.71 6.62l3.98 3.09c.95-2.85 3.6-4.96 6.73-4.96Z"/>
        </svg>
        <span>Daftar dengan Google</span>
    </a>

    <div class="my-6 flex items-center gap-3 text-xs font-medium text-slate-400"><span class="h-px flex-1 bg-slate-200"></span><span>atau daftar dengan email</span><span class="h-px flex-1 bg-slate-200"></span></div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf
        <div>
            <x-input-label for="name" value="Nama Lengkap" class="mb-2 text-sm font-semibold text-slate-700" />
            <x-text-input id="name" class="block h-12 w-full rounded-xl border-slate-200 bg-white px-4 text-sm shadow-none placeholder:text-slate-400 focus:border-cyan-500 focus:ring-cyan-500" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="Nama lengkap" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>
        <div>
            <x-input-label for="email" value="Email" class="mb-2 text-sm font-semibold text-slate-700" />
            <x-text-input id="email" class="block h-12 w-full rounded-xl border-slate-200 bg-white px-4 text-sm shadow-none placeholder:text-slate-400 focus:border-cyan-500 focus:ring-cyan-500" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="nama@email.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>
        @foreach ([['password', 'Password', 'Buat password', 'new-password'], ['password_confirmation', 'Konfirmasi Password', 'Ulangi password', 'new-password']] as [$id, $label, $placeholder, $autocomplete])
            <div>
                <x-input-label for="{{ $id }}" value="{{ $label }}" class="mb-2 text-sm font-semibold text-slate-700" />
                <div class="relative"><x-text-input id="{{ $id }}" class="block h-12 w-full rounded-xl border-slate-200 bg-white px-4 pr-12 text-sm shadow-none placeholder:text-slate-400 focus:border-cyan-500 focus:ring-cyan-500" type="password" name="{{ $id }}" required autocomplete="{{ $autocomplete }}" placeholder="{{ $placeholder }}" /><button type="button" data-password-toggle="{{ $id }}" data-password-icon="eye-icon-{{ $id }}" class="absolute inset-y-0 right-0 flex w-12 items-center justify-center text-slate-400 transition hover:text-cyan-600" aria-label="Tampilkan password"><span id="eye-icon-{{ $id }}" class="material-symbols-outlined text-[20px]">visibility</span></button></div>
                <x-input-error :messages="$errors->get('{{ $id }}')" class="mt-2" />
            </div>
        @endforeach
        <label for="terms" class="flex cursor-pointer items-start gap-2 text-sm text-slate-500"><input id="terms" type="checkbox" required class="mt-0.5 h-4 w-4 rounded border-slate-300 text-cyan-600 shadow-none focus:ring-cyan-500"><span>Saya menyetujui syarat dan ketentuan TasKuy.</span></label>
        <button type="submit" class="flex h-12 w-full items-center justify-center rounded-xl bg-cyan-500 px-4 text-sm font-bold text-white shadow-sm transition hover:bg-cyan-600 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:ring-offset-2">Daftar Sekarang <span class="material-symbols-outlined ml-2 text-[18px]">arrow_forward</span></button>
    </form>
    <p class="mt-7 text-center text-sm text-slate-500">Sudah punya akun? <a href="{{ route('login') }}" class="font-bold text-cyan-600 hover:text-cyan-700">Masuk sekarang.</a></p>
</x-guest-layout>
