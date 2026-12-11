<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'TasKuy') }}</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&display=block" rel="stylesheet">
        @include('partials.theme-bootstrap')
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-slate-100 font-['Plus_Jakarta_Sans'] text-slate-900 antialiased">
        <a href="{{ url('/') }}" class="fixed left-4 top-4 z-50 inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white/95 px-3.5 py-2.5 text-sm font-semibold text-slate-700 shadow-sm backdrop-blur transition hover:border-cyan-200 hover:bg-white hover:text-cyan-700 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:ring-offset-2 sm:left-6 sm:top-6" aria-label="Keluar dari formulir dan kembali ke beranda">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
            <span>Keluar</span>
        </a>
        <main class="flex min-h-screen items-center justify-center px-4 py-6 sm:px-8 lg:px-12">
            <div class="grid w-full max-w-6xl overflow-hidden rounded-[2rem] bg-white shadow-[0_20px_60px_rgba(15,23,42,0.10)] lg:grid-cols-[0.9fr_1.1fr]">
                <section class="flex flex-col justify-center px-7 py-10 sm:px-12 lg:px-16">
                    <div class="mb-10 flex items-center gap-3">
                        <x-ui.brand-mark class="h-11 w-11 rounded-xl shadow-sm" />
                        <span class="text-2xl font-extrabold tracking-tight text-slate-900">Tas<span class="text-cyan-500">Kuy</span></span>
                    </div>
                    {{ $slot }}
                </section>
                <section class="relative hidden min-h-[650px] overflow-hidden bg-[#eafaff] lg:block" aria-label="Ilustrasi ruang belajar">
                    <div class="absolute inset-0 bg-[radial-gradient(circle_at_70%_25%,rgba(255,255,255,0.9),transparent_34%)]"></div>
                    <div class="absolute right-16 top-16 h-20 w-20 rounded-full border-4 border-cyan-200"></div>
                    <div class="absolute left-14 top-24 h-2 w-2 rounded-full bg-cyan-400 shadow-[45px_35px_0_#93e7f5,90px_-18px_0_#baeef7]"></div>
                    <div class="absolute bottom-24 left-14 right-14 h-3 rounded-full bg-[#a4dbe5]"></div>
                    <div class="absolute bottom-24 left-20 h-48 w-3 rounded-full bg-[#79c8d7] shadow-[340px_0_0_#79c8d7]"></div>
                    <div class="absolute bottom-36 left-[22%] h-3 w-52 rotate-[-8deg] rounded-full bg-[#4d9aaa]"></div>
                    <div class="absolute bottom-[10.5rem] left-[28%] h-32 w-3 rotate-[12deg] rounded-full bg-[#356b82]"></div>
                    <div class="absolute bottom-32 left-[38%] h-20 w-28 rounded-t-[2rem] bg-[#f5c9a7] shadow-[0_10px_0_#d99b7b]"></div>
                    <div class="absolute bottom-52 left-[41%] h-24 w-24 rounded-full bg-[#f3bd9a]"></div>
                    <div class="absolute bottom-[16.5rem] left-[43%] h-20 w-20 rounded-[45%] bg-[#243b68]"></div>
                    <div class="absolute bottom-[13rem] left-[48%] h-28 w-44 -rotate-6 rounded-2xl bg-[#f7fbff] shadow-lg ring-4 ring-[#315b88]"><div class="m-3 h-16 rounded bg-cyan-100"></div></div>
                    <div class="absolute bottom-24 right-[22%] h-36 w-24 rounded-t-3xl bg-[#315b88]"></div>
                    <div class="absolute bottom-24 right-[18%] h-16 w-32 rounded-t-2xl bg-[#214466]"></div>
                    <div class="absolute right-20 top-36 h-36 w-28 rounded-xl border-8 border-[#315b88] bg-white shadow-md"><div class="m-2 h-20 rounded bg-cyan-100"></div></div>
                    <div class="absolute bottom-64 right-12 h-20 w-16 rounded-full bg-[#87cfae]"></div>
                    <div class="absolute bottom-72 right-16 h-20 w-2 rotate-[-25deg] bg-[#4b9a75] shadow-[15px_-8px_0_#4b9a75,-14px_8px_0_#4b9a75]"></div>
                    <div class="absolute left-16 top-44 rounded-xl bg-white px-4 py-3 text-cyan-600 shadow-lg"><span class="material-symbols-outlined">task_alt</span></div>
                    <div class="absolute right-28 top-28 rounded-xl bg-white px-4 py-3 text-[#315b88] shadow-lg"><span class="material-symbols-outlined">calendar_month</span></div>
                    <div class="absolute bottom-44 left-20 rounded-xl bg-white px-4 py-3 text-cyan-600 shadow-lg"><span class="material-symbols-outlined">sticky_note_2</span></div>
                </section>
            </div>
        </main>
    </body>
</html>
