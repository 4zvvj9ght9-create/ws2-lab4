<x-layout :title="$offreEmploi->titre">

    <div class="max-w-3xl mx-auto">

        {{-- filtre --}}
        <nav class="mb-6 text-sm flex items-center gap-2" style="color: #685b53;">
            <a href="{{ route('emplois.index') }}" class="hover:underline" style="color: #4aba94;">← Toutes les offres</a>
            <span>/</span>
            <span>{{ $offreEmploi->titre }}</span>
        </nav>

        <x-panel>
            {{-- En-tête --}}
            <div class="px-8 py-8" style="background: linear-gradient(135deg, #2b3a39 0%, #3d5452 100%);">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div>
                        <h1 class="text-2xl font-bold leading-tight" style="color: #ffedb7;">
                            {{ $offreEmploi->titre }}
                        </h1>
                        <p class="mt-1 text-base font-semibold" style="color: rgba(255,237,183,0.75);">
                            {{ $offreEmploi->entreprise }}
                        </p>
                    </div>
                    <x-badge>Poste actif</x-badge>
                </div>

                {{-- badges --}}
                <div class="mt-5 flex flex-wrap gap-3">
                    @if($offreEmploi->ville)
                        <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-sm font-medium"
                              style="background-color: rgba(255,237,183,0.15); color: #ffedb7;">
                            📍 {{ $offreEmploi->ville }}
                        </span>
                    @endif
                    @if($offreEmploi->salaire)
                        <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-sm font-medium"
                              style="background-color: rgba(208,84,45,0.25); color: #ffedb7;">
                            💲 {{ $offreEmploi->salaire }}
                        </span>
                    @endif
                    <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-sm font-medium"
                          style="background-color: rgba(255,255,255,0.08); color: rgba(255,237,183,0.6);">
                        🕐 Publiée {{ $offreEmploi->created_at->diffForHumans() }}
                    </span>
                </div>
            </div>

            {{-- Corps --}}
            <div class="px-8 py-8">
                @if($offreEmploi->description)
                    <h2 class="text-lg font-bold mb-3" style="color: #2b3a39;">Description du poste</h2>
                    <div class="leading-relaxed text-sm" style="color: #685b53;">
                        {!! nl2br(e($offreEmploi->description)) !!}
                    </div>
                @endif

                @php $nbCandidatures = $offreEmploi->candidatures()->count(); @endphp
                @if($nbCandidatures > 0)
                    <div class="mt-6 rounded-xl px-4 py-3 text-sm"
                         style="background-color: rgba(74,186,148,0.08); border: 1px solid rgba(74,186,148,0.2);">
                        <span style="color: #4aba94; font-weight: 600;">{{ $nbCandidatures }}</span>
                        <span style="color: #685b53;"> candidature{{ $nbCandidatures > 1 ? 's' : '' }} reçue{{ $nbCandidatures > 1 ? 's' : '' }}</span>
                    </div>
                @endif

                <div class="mt-8 flex flex-wrap gap-4 items-center">
                    <x-button href="{{ route('candidatures.create', $offreEmploi) }}">
                        Postuler maintenant →
                    </x-button>
                    <x-button href="{{ route('emplois.index') }}" couleur="ghost">
                        ← Retour aux offres
                    </x-button>
                </div>
            </div>
        </x-panel>
    </div>

</x-layout>
