@props(['titre' => null])

<div class="rounded-2xl shadow-sm overflow-hidden"
     style="background-color: white; border: 1px solid #e5e0d8;">

    @if($titre)
        <div class="px-6 py-4 text-sm font-bold uppercase tracking-widest"
             style="background-color: #2b3a39; color: #ffedb7;">
            {{ $titre }}
        </div>
    @endif

    {{ $slot }}
</div>
