@props(['offre'])

<a href="{{ route('emplois.show', $offre) }}"
   class="group flex flex-col rounded-2xl p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md"
   style="background-color: white; border: 1px solid #e5e0d8;">

    {{-- En-tête --}}
    <div class="flex items-start justify-between gap-3 mb-3">
        <div class="flex-1 min-w-0">
            <h3 class="font-bold text-base leading-tight truncate group-hover:underline"
                style="color: #2b3a39;">
                {{ $offre->titre }}
            </h3>
            <p class="mt-1 text-sm truncate" style="color: #685b53;">
                {{ $offre->entreprise }}
            </p>
        </div>
        @if($offre->est_active)
            <x-badge>Actif</x-badge>
        @endif
    </div>

    {{-- donnée/info --}}
    <div class="flex flex-wrap gap-2 mb-3">
        @if($offre->ville)
            <x-badge couleur="jaune">📍 {{ $offre->ville }}</x-badge>
        @endif
        @if($offre->salaire)
            <x-badge couleur="orange">💲 {{ $offre->salaire }}</x-badge>
        @endif
    </div>

    {{-- Description --}}
    @if($offre->description)
        <p class="text-sm line-clamp-3 flex-1 mb-4" style="color: #685b53;">
            {{ $offre->description }}
        </p>
    @endif

    {{-- Footer --}}
    <div class="mt-auto flex items-center justify-between">
        <span class="text-xs" style="color: rgba(104,91,83,0.6);">
            {{ $offre->created_at->diffForHumans() }}
        </span>
        <x-badge couleur="orange">Postuler →</x-badge>
    </div>
</a>
