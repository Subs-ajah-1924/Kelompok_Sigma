@props(['compact' => false])

<div class="flex items-center {{ $compact ? 'gap-2' : 'gap-3 px-2' }} h-16">
    <div class="w-10 h-10 rounded-xl overflow-hidden shadow-sm flex-shrink-0">
        <img src="{{ asset('images/logo-small.webp') }}" alt="TasKuy Logo" class="w-full h-full object-cover">
    </div>
    @unless($compact)
        <span class="font-headline-md text-headline-md tracking-tight font-bold">TasKuy</span>
    @endunless
</div>
