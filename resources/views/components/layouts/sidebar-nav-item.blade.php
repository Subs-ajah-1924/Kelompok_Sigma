@props(['route', 'label', 'icon', 'active' => false])

@php
    $active = $active ?: request()->routeIs($route . '*');
    $baseClasses = 'flex items-center gap-3 px-3 py-2.5 rounded-xl font-label-lg text-label-lg transition-all';
    $activeClasses = 'bg-primary text-white font-semibold shadow-sm';
    $inactiveClasses = 'text-outline-variant dark:text-slate-400 hover:bg-surface-container-highest/10 dark:hover:bg-slate-800/60 hover:text-inverse-on-surface dark:hover:text-slate-100';
@endphp

<a href="{{ route($route) }}" {{ $attributes->merge(['class' => "$baseClasses " . ($active ? $activeClasses : $inactiveClasses)]) }}>
    <x-ui.icon :name="$icon" size="20" />
    <span>{{ $label }}</span>
</a>
