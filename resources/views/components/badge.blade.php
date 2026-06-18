@props(['couleur' => 'teal'])

@php
$style = match($couleur) {
    'orange' => 'background-color: rgba(208,84,45,0.1); color: #d0542d;',
    'brun'   => 'background-color: rgba(104,91,83,0.12); color: #685b53;',
    'jaune'  => 'background-color: #ffedb7; color: #685b53;',
    'vert'   => 'background-color: rgba(74,186,148,0.15); color: #4aba94;',
    default  => 'background-color: rgba(74,186,148,0.15); color: #4aba94;',
};
@endphp

<span class="inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-xs font-bold"
      style="{{ $style }}">
    {{ $slot }}
</span>
