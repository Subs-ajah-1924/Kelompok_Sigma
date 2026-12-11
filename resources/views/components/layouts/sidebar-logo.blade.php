@props(['compact' => false])

<div class="flex items-center {{ $compact ? 'gap-2' : 'gap-3 px-2' }} h-16">
    <x-ui.brand-mark class="w-10 h-10 rounded-xl shadow-sm flex-shrink-0" />
    @unless($compact)
        <span class="font-headline-md text-headline-md tracking-tight font-bold">TasKuy</span>
    @endunless
</div>
