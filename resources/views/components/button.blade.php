@props([
    'href'   => null,
    'couleur' => 'orange',
    'type'   => 'submit',
])

@php
$style = match($couleur) {
    'teal'  => 'background-color: #4aba94; color: white;',
    'ghost' => 'background-color: rgba(255,255,255,0.08); color: #685b53;',
    default => 'background-color: #d0542d; color: white;',
};
$classes = 'inline-block rounded-xl px-6 py-2.5 text-sm font-bold shadow transition hover:opacity-90 hover:scale-105 active:scale-95';
@endphp

@if($href)
    <a href="{{ $href }}" class="{{ $classes }}" style="{{ $style }}">
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" class="{{ $classes }}" style="{{ $style }}">
        {{ $slot }}
    </button>
@endif
