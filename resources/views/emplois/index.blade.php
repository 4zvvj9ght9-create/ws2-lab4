<x-layout title="Offres d'emploi">

    @push('head')
        {{-- Leaflet CSS --}}
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
        <style>
            /*  Carte  */
            #carte-slsj {
                height: 380px;
                border-radius: 1rem;
                border: 2px solid #4aba94;
                z-index: 0;
            }

            /* Ville avec hover */
            .ville-item {
                cursor: pointer;
                transition: all 0.2s;
                border-left: 3px solid transparent;
            }
            .ville-item:hover,
            .ville-item.active {
                background-color: rgba(74, 186, 148, 0.12);
                border-left-color: #4aba94;
                padding-left: 1.25rem;
            }
            .ville-item.active {
                font-weight: 700;
            }

            /* Pulsation sur les cercles Leaflet */
            .leaflet-interactive:focus { outline: none; }

            /* Filtre actif */
            .filter-active {
                background-color: #4aba94 !important;
                color: white !important;
                border-color: #4aba94 !important;
            }
        </style>
    @endpush

    {{--  recherche --}}
    <section class="mb-10 rounded-2xl px-8 py-10 shadow-md"
             style="background: linear-gradient(135deg, #2b3a39 0%, #3d5452 100%);">

        <h1 class="text-3xl font-bold mb-1" style="color: #ffedb7;">Trouvez votre prochain emploi</h1>
        <p class="text-sm mb-6" style="color: rgba(255,237,183,0.65);">
            Saguenay–Lac-Saint-Jean (SLSJ) · {{ $offres->count() }} offre{{ $offres->count() > 1 ? 's' : '' }} active{{ $offres->count() > 1 ? 's' : '' }}
        </p>

        {{-- aide recherche --}}
        <form method="GET" action="{{ route('emplois.index') }}" class="flex flex-wrap gap-3">

            {{-- Mot-clé --}}
            <div class="flex flex-1 min-w-52 items-center gap-2 rounded-xl px-4 py-2.5 shadow-sm"
                 style="background-color: rgba(255,255,255,0.08); border: 1px solid rgba(74,186,148,0.4);">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="#4aba94" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input type="text" name="q" value="{{ request('q') }}"
                       placeholder="Titre, entreprise, description…"
                       class="w-full bg-transparent text-sm outline-none placeholder:opacity-50"
                       style="color: #ffedb7;">
            </div>

            {{-- Ville --}}
            <div class="flex min-w-44 items-center gap-2 rounded-xl px-4 py-2.5 shadow-sm"
                 style="background-color: rgba(255,255,255,0.08); border: 1px solid rgba(74,186,148,0.4);">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="#4aba94" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                <select name="ville" id="select-ville"
                        class="w-full bg-transparent text-sm outline-none"
                        style="color: #ffedb7;">
                    <option value="" style="background:#2b3a39;">Toutes les villes</option>
                    @foreach ($offresParVille->keys() as $ville)
                        <option value="{{ $ville }}"
                                {{ request('ville') === $ville ? 'selected' : '' }}
                                style="background:#2b3a39;">
                            {{ $ville }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- btn submit --}}
            <button type="submit"
                    class="rounded-xl px-6 py-2.5 text-sm font-bold text-white shadow transition hover:opacity-90 hover:scale-105"
                    style="background-color: #d0542d;">
                Rechercher
            </button>

            @if(request('q') || request('ville'))
                <a href="{{ route('emplois.index') }}"
                   class="flex items-center rounded-xl px-4 py-2.5 text-sm font-semibold transition hover:opacity-80"
                   style="color: #ffedb7; background-color: rgba(255,255,255,0.08);">
                    ✕ Effacer
                </a>
            @endif
        </form>
    </section>

    {{-- carte interractive --}}
    <section class="mb-10">
        <h2 class="text-lg font-bold mb-4 flex items-center gap-2" style="color: #2b3a39;">
            <svg class="w-5 h-5" fill="none" stroke="#4aba94" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
            </svg>
            Explorer par ville — Région Saguenay–Lac-Saint-Jean
        </h2>

        <div class="grid gap-4 lg:grid-cols-3">

            {{-- Liste des villes --}}
            <div class="rounded-2xl shadow-sm overflow-hidden"
                 style="background-color: white; border: 1px solid #e5e0d8;">
                <div class="px-4 py-3 text-xs font-bold uppercase tracking-widest"
                     style="background-color: #2b3a39; color: #ffedb7;">
                    Villes disponibles
                </div>
                <ul id="liste-villes" class="divide-y" style="divide-color: #f0ece6;">
                    @php
                        $villesConnues = ['Saguenay', 'Alma', 'Dolbeau-Mistassini', 'Roberval', 'Saint-Félicien', 'La Baie', 'Chicoutimi', 'Jonquière'];
                        $toutesVilles = $offresParVille->keys()->merge(collect($villesConnues))->unique()->sort()->values();
                    @endphp

                    @foreach ($toutesVilles as $ville)
                        @php $count = $offresParVille->get($ville, 0); @endphp
                        <li class="ville-item flex items-center justify-between px-4 py-3 {{ request('ville') === $ville ? 'active' : '' }}"
                            data-ville="{{ $ville }}"
                            onclick="filtrerVille('{{ $ville }}')">
                            <span class="text-sm" style="color: #2b3a39;">{{ $ville }}</span>
                            <span class="ml-2 rounded-full px-2 py-0.5 text-xs font-bold"
                                  style="{{ $count > 0 ? 'background-color: #4aba94; color: white;' : 'background-color: #f0ece6; color: #685b53;' }}">
                                {{ $count }}
                            </span>
                        </li>
                    @endforeach

                    @if(request('ville'))
                        <li class="px-4 py-3">
                            <a href="{{ route('emplois.index', request()->except('ville')) }}"
                               class="text-xs font-semibold underline"
                               style="color: #d0542d;">
                                ← Voir toutes les villes
                            </a>
                        </li>
                    @endif
                </ul>
            </div>

            {{-- Carte Leaflet --}}
            <div class="lg:col-span-2">
                <div id="carte-data"
                     data-offres='@json($offresParVille)'
                     data-ville='@json(request("ville"))'
                     hidden></div>
                <div id="carte-slsj" class="w-full shadow-md"></div>
                <p class="mt-2 text-xs text-center" style="color: #685b53;">
                    Survolez ou cliquez une ville pour filtrer les offres
                </p>
            </div>
        </div>
    </section>

    {{-- filtres badges --}}
    @if(request('q') || request('ville'))
        <div class="mb-6 flex flex-wrap items-center gap-2">
            <span class="text-sm font-semibold" style="color: #685b53;">Filtres actifs :</span>
            @if(request('q'))
                <span class="inline-flex items-center gap-1 rounded-full px-3 py-1 text-xs font-semibold text-white"
                      style="background-color: #685b53;">
                    🔍 {{ request('q') }}
                    <a href="{{ route('emplois.index', request()->except('q')) }}" class="ml-1 opacity-70 hover:opacity-100">✕</a>
                </span>
            @endif
            @if(request('ville'))
                <span class="inline-flex items-center gap-1 rounded-full px-3 py-1 text-xs font-semibold text-white"
                      style="background-color: #4aba94;">
                    📍 {{ request('ville') }}
                    <a href="{{ route('emplois.index', request()->except('ville')) }}" class="ml-1 opacity-70 hover:opacity-100">✕</a>
                </span>
            @endif
        </div>
    @endif
        {{--  résultats --}}
    <div class="mb-4 flex items-center justify-between">
        <h2 class="text-lg font-bold" style="color: #2b3a39;">
            {{ $offres->count() }} offre{{ $offres->count() > 1 ? 's' : '' }}
            @if(request('ville')) dans <span style="color: #4aba94;">{{ request('ville') }}</span> @endif
            @if(request('q')) pour <span style="color: #d0542d;">"{{ request('q') }}"</span> @endif
        </h2>
    </div>

    <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
        @forelse ($offres as $offre)
            <x-job-card :offre="$offre" />
        @empty
            <div class="col-span-full rounded-2xl px-8 py-16 text-center shadow-sm"
                 style="background-color: white; border: 1px solid #e5e0d8;">
                <p class="text-4xl mb-3">🔍</p>
                <p class="font-semibold text-lg" style="color: #2b3a39;">Aucune offre trouvée</p>
                <p class="text-sm mt-1" style="color: #685b53;">
                    Essayez de modifier vos critères de recherche.
                </p>
                <a href="{{ route('emplois.index') }}"
                   class="mt-4 inline-block rounded-xl px-5 py-2 text-sm font-bold text-white"
                   style="background-color: #4aba94;">
                    Voir toutes les offres
                </a>
            </div>
        @endforelse
    </div>
        {{-- URL recommandée par la documentation officielle de Leaflet elle-même : sur leafletjs.com --}}
    @push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
    (function () {

        // villes SLSJ Wikipédia coordonnées GPS + rayon inventé pour avoir differentes grosseurs
        const VILLES = [
            { nom: 'Saguenay',           lat: 48.4166, lng: -71.0667, rayon: 14000 },
            { nom: 'Chicoutimi',         lat: 48.4166, lng: -71.0667, rayon: 8000  },
            { nom: 'Jonquière',          lat: 48.4167, lng: -71.2500, rayon: 7000  },
            { nom: 'La Baie',            lat: 48.3333, lng: -70.9000, rayon: 6000  },
            { nom: 'Alma',               lat: 48.5500, lng: -71.6500, rayon: 9000  },
            { nom: 'Dolbeau-Mistassini', lat: 48.8750, lng: -72.2333, rayon: 8000  },
            { nom: 'Roberval',           lat: 48.5167, lng: -72.2167, rayon: 7000  },
            { nom: 'Saint-Félicien',     lat: 48.6500, lng: -72.4500, rayon: 7000  },
        ];

        const COULEUR_BASE    = '#4aba94';
        const COULEUR_HOVER   = '#d0542d';
        const COULEUR_ACTIVE  = '#2b3a39';
        // coreection erreur decorator.. sortir es données blade du Javascript et pars en Json dans data du div de la carte interactive
        const dataEl = document.getElementById('carte-data');

        const offresParVille = JSON.parse(dataEl.dataset.offres ?? '{}');
        const villeActive = JSON.parse(dataEl.dataset.ville ?? 'null');

        // Init carte 
        const carte = L.map('carte-slsj', {
            center: [48.55, -71.60],
            zoom: 7,
            zoomControl: true,
            scrollWheelZoom: false,
        });

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap',
            maxZoom: 18,
        }).addTo(carte);

        // Cercles *rayon pour ch. ville
        const cercles = {};

        VILLES.forEach(v => {
            const count  = offresParVille[v.nom] || 0;
            const isActif = v.nom === villeActive;

            const cercle = L.circle([v.lat, v.lng], {
                radius:      v.rayon,
                color:       isActif ? COULEUR_ACTIVE : COULEUR_BASE,
                fillColor:   isActif ? COULEUR_ACTIVE : COULEUR_BASE,
                fillOpacity: isActif ? 0.6 : (count > 0 ? 0.35 : 0.12),
                weight:      isActif ? 3 : 1.5,
            }).addTo(carte);

            // mess. popup
            cercle.bindPopup(`
                <div style="font-family:sans-serif; min-width:130px;">
                    <strong style="color:#2b3a39;">${v.nom}</strong><br>
                    <span style="color:#4aba94; font-size:0.8rem;">${count} offre${count > 1 ? 's' : ''}</span>
                </div>
            `);

            // Hover sur cercle(ville) qui fait highlight dans la liste
            cercle.on('mouseover', () => {
                if (v.nom !== villeActive) {
                    cercle.setStyle({ fillOpacity: 0.65, color: COULEUR_HOVER, fillColor: COULEUR_HOVER, weight: 2.5 });
                }
                highlightListe(v.nom, true);
            });
            cercle.on('mouseout', () => {
                if (v.nom !== villeActive) {
                    cercle.setStyle({
                        fillOpacity: count > 0 ? 0.35 : 0.12,
                        color: COULEUR_BASE, fillColor: COULEUR_BASE, weight: 1.5,
                    });
                }
                highlightListe(v.nom, false);
            });

            cercle.on('click', () => filtrerVille(v.nom));

            cercles[v.nom] = cercle;
        });

        //Highlight 
        function highlightListe(nom, on) {
            document.querySelectorAll('.ville-item').forEach(li => {
                if (li.dataset.ville === nom) {
                    li.style.backgroundColor = on ? 'rgba(74,186,148,0.18)' : '';
                }
            });
        }

        function highlightCercle(nom, on) {
            if (!cercles[nom]) return;
            const count = offresParVille[nom] || 0;
            cercles[nom].setStyle(on ? {
                fillOpacity: 0.65, color: COULEUR_HOVER, fillColor: COULEUR_HOVER, weight: 2.5,
            } : {
                fillOpacity: count > 0 ? 0.35 : 0.12,
                color: COULEUR_BASE, fillColor: COULEUR_BASE, weight: 1.5,
            });
        }

        // contraire ici Hover liste(ville) highlight carte 
        document.querySelectorAll('.ville-item').forEach(li => {
            li.addEventListener('mouseover', () => highlightCercle(li.dataset.ville, true));
            li.addEventListener('mouseout',  () => highlightCercle(li.dataset.ville, false));
        });

        // filtrer Ville côté serveur en modifiant l'URL
        window.filtrerVille = function (ville) {
            const url = new URL(window.location.href);
            if (url.searchParams.get('ville') === ville) {
                url.searchParams.delete('ville');
            } else {
                url.searchParams.set('ville', ville);
            }
            window.location.href = url.toString();
        };

        //Sync select menu dropdown 
        const selectVille = document.getElementById('select-ville');
        if (selectVille) {
            selectVille.addEventListener('change', function () {
                const url = new URL(window.location.href);
                if (this.value) {
                    url.searchParams.set('ville', this.value);
                } else {
                    url.searchParams.delete('ville');
                }
                window.location.href = url.toString();
            });
        }

    })();
    </script>
    @endpush

</x-layout>
