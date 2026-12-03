@props(['name' => '', 'size' => '20'])

<span {{ $attributes->merge(['class' => 'material-symbols-outlined']) }} style="font-size: {{ $size }}px;">{{ $name }}</span>
