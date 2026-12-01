<x-guest-layout>
    <div class="mb-8">
        <p class="mb-3 text-sm font-semibold uppercase tracking-[0.18em] text-cyan-600">Bantuan Akun TasKuy</p>
        <h1 class="text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">Lupa Password?</h1>
        <p class="mt-3 max-w-md text-sm leading-6 text-slate-500">Tidak masalah. Masukkan alamat emailmu dan kami akan mengirimkan tautan untuk mengatur ulang password.</p>
    </div>

    <x-auth-session-status class="mb-5" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="email" value="Email" class="mb-2 text-sm font-semibold text-slate-700" />
            <x-text-input id="email" class="block h-12 w-full rounded-xl border-slate-200 bg-white px-4 text-sm shadow-none placeholder:text-slate-400 focus:border-cyan-500 focus:ring-cyan-500" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="nama@email.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <button type="submit" class="flex h-12 w-full items-center justify-center rounded-xl bg-cyan-500 px-4 text-sm font-bold text-white shadow-sm transition hover:bg-cyan-600 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:ring-offset-2">
            Kirim Tautan Reset
            <span class="material-symbols-outlined ml-2 text-[18px]">arrow_forward</span>
        </button>
    </form>

    <p class="mt-7 text-center text-sm text-slate-500">Ingat password? <a href="{{ route('login') }}" class="font-bold text-cyan-600 hover:text-cyan-700">Kembali ke login.</a></p>
</x-guest-layout>
