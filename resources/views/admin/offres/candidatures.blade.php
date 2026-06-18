<x-layout title="Admin — Candidatures pour {{ $offreEmploi->titre }}">

    <div class="max-w-4xl mx-auto">

        <nav class="mb-6 text-sm flex items-center gap-2" style="color: #685b53;">
            <a href="{{ route('admin.offres.index') }}" class="hover:underline" style="color: #4aba94;">← Toutes les offres</a>
            <span>/</span>
            <span>Candidatures</span>
        </nav>

        <div class="mb-8">
            <h1 class="text-2xl font-bold" style="color: #2b3a39;">
                Candidatures — <span style="color: #4aba94;">{{ $offreEmploi->titre }}</span>
            </h1>
            <p class="text-sm mt-1" style="color: #685b53;">
                {{ $offreEmploi->entreprise }}
                @if($offreEmploi->ville) · {{ $offreEmploi->ville }} @endif
                · {{ $candidatures->count() }} candidature{{ $candidatures->count() > 1 ? 's' : '' }}
            </p>
        </div>

        @if($candidatures->isEmpty())
            <div class="rounded-2xl px-8 py-16 text-center shadow-sm"
                 style="background-color: white; border: 1px solid #e5e0d8;">
                <p class="text-4xl mb-3">📭</p>
                <p class="font-semibold text-lg" style="color: #2b3a39;">Aucune candidature reçue</p>
                <p class="text-sm mt-1" style="color: #685b53;">Les candidatures soumises via le formulaire public apparaîtront ici.</p>
            </div>
        @else
            <div class="space-y-4">
                @foreach ($candidatures as $c)
                    <div class="rounded-2xl shadow-sm overflow-hidden"
                         style="background-color: white; border: 1px solid #e5e0d8;">
                        <div class="px-6 py-4 flex flex-wrap items-start justify-between gap-4">
                            <div>
                                <p class="font-bold text-base" style="color: #2b3a39;">
                                    {{ $c->prenom }} {{ $c->nom }}
                                </p>
                                <div class="mt-1 flex flex-wrap gap-3 text-sm" style="color: #685b53;">
                                    <span>✉️ <a href="mailto:{{ $c->email }}" class="hover:underline" style="color: #4aba94;">{{ $c->email }}</a></span>
                                    @if($c->telephone)
                                        <span>📞 {{ $c->telephone }}</span>
                                    @endif
                                </div>
                            </div>
                            <span class="text-xs" style="color: rgba(104,91,83,0.6);">
                                {{ $c->created_at->diffForHumans() }}
                            </span>
                        </div>

                        @if($c->message)
                            <div class="px-6 pb-4">
                                <p class="text-xs font-semibold uppercase tracking-widest mb-2" style="color: #685b53;">Message</p>
                                <p class="text-sm leading-relaxed" style="color: #2b3a39;">{{ $c->message }}</p>
                            </div>
                        @endif

                        @if($c->cv_path)
                            <div class="px-6 pb-4">
                                <a href="{{ route('admin.candidatures.cv', $c) }}"
                                   class="inline-flex items-center gap-2 rounded-lg px-4 py-2 text-xs font-bold transition hover:opacity-80"
                                   style="background-color: rgba(74,186,148,0.12); color: #4aba94;">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                    Télécharger — {{ $c->cv_nom_original ?? 'CV' }}
                                </a>
                                <p class="mt-1 text-xs" style="color: #685b53;">
                                    {{ strtoupper($c->cv_mime ?? '—') }}
                                    @if($c->cv_taille)
                                        · {{ number_format($c->cv_taille / 1024, 0, ',', ' ') }} Ko
                                    @endif
                                </p>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </div>

</x-layout>
