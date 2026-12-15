@props(['user' => null, 'size' => 'md'])

@php
    $sizeClasses = match($size) {
        'sm' => 'w-8 h-8',
        'md' => 'w-10 h-10',
        'lg' => 'w-14 h-14',
        default => 'w-10 h-10',
    };
    
    $iconSize = match($size) {
        'sm' => 18,
        'md' => 24,
        'lg' => 28,
        default => 24,
    };
    
    $user = $user ?? auth()->user();
@endphp

@if($user && $user->avatarUrl())
    <img src="{{ $user->avatarUrl() }}" alt="{{ $user->name }}" referrerpolicy="no-referrer" {{ $attributes->merge(['class' => "$sizeClasses rounded-full object-cover"]) }}>
@else
    <div {{ $attributes->merge(['class' => "$sizeClasses rounded-full bg-primary-container flex items-center justify-center text-on-primary"]) }}>
        <x-ui.icon name="person" :size="$iconSize" />
    </div>
@endif
