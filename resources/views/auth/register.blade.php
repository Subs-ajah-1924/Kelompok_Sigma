<x-guest-layout>
    <div class="mb-8">
        <p class="mb-3 text-sm font-semibold uppercase tracking-[0.18em] text-cyan-600">Mulai bersama TasKuy</p>
        <h1 class="text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">Buat Akun Baru</h1>
        <p class="mt-3 max-w-md text-sm leading-6 text-slate-500">Pendaftaran akun TasKuy kini cukup 1 klik menggunakan akun Google — langsung terverifikasi tanpa perlu OTP.</p>
    </div>

    <x-input-error :messages="$errors->get('email')" class="mb-5" />

    <a href="{{ route('auth.google.redirect') }}" class="flex h-12 w-full items-center justify-center gap-3 rounded-xl border border-slate-200 bg-white px-4 text-sm font-semibold text-slate-700 shadow-xs transition hover:border-slate-300 hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:ring-offset-2">
        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" aria-hidden="true">
            <path fill="#4285F4" d="M23.745 12.27c0-.79-.07-1.54-.19-2.27h-11.3v4.51h6.47c-.29 1.48-1.14 2.73-2.4 3.58v3h3.86c2.26-2.09 3.56-5.17 3.56-8.82Z"/>
            <path fill="#34A853" d="M12.255 24c3.24 0 5.95-1.08 7.93-2.91l-3.86-3c-1.08.72-2.45 1.16-4.07 1.16-3.13 0-5.78-2.11-6.73-4.96h-3.98v3.09C3.515 21.3 7.565 24 12.255 24Z"/>
            <path fill="#FBBC05" d="M5.525 14.29c-.25-.72-.38-1.49-.38-2.29s.14-1.57.38-2.29V6.62h-3.98a11.86 11.86 0 0 0 0 10.76l3.98-3.09Z"/>
            <path fill="#EA4335" d="M12.255 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C18.205 1.19 15.495 0 12.255 0c-4.69 0-8.74 2.7-10.71 6.62l3.98 3.09c.95-2.85 3.6-4.96 6.73-4.96Z"/>
        </svg>
        <span>Daftar dengan Google</span>
    </a>

    <p class="mt-7 text-center text-sm text-slate-500">Sudah punya akun? <a href="{{ route('login') }}" class="font-bold text-cyan-600 hover:text-cyan-700">Masuk sekarang.</a></p>
</x-guest-layout>
