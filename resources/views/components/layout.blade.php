@props(['title' => 'WS2 Emplois'])

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} — WS2 Emplois</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="min-h-screen font-sans" style="background-color: #f5ede4; color: #2b3a39;">

    {{-- Barre de Nav  --}}
    <header class="sticky top-0 z-50 shadow-lg" style="background-color: #2b3a39;">
        <div class="mx-auto flex w-[min(1280px,calc(100%-2rem))] flex-wrap items-center justify-between gap-4 py-4">

            {{-- Logo --}}
            <a href="{{ route('emplois.index') }}" class="flex items-center gap-2 text-xl font-bold tracking-tight" style="color: #ffedb7;">
                <svg class="w-7 h-7 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 3L2 9v12h7v-7h6v7h7V9L12 3zm0 2.3L20 10v9h-3v-7H7v7H4V10l8-4.7z"/>
                </svg>
                <span>WS2 <span style="color: #4aba94;">Emplois</span></span>
            </a>

            {{-- Nav. --}}
            <nav class="flex flex-wrap items-center gap-2">

                {{-- CTA --}}
                <a href="{{ route('emplois.index') }}"
                   class="rounded-lg px-4 py-2 text-sm font-bold text-white shadow transition hover:scale-105 hover:opacity-90 active:scale-95"
                   style="background-color: #4aba94;">
                    🔍 Toutes les offres
                </a>

                {{-- Menu Dropdown pour Espace recruteur * Authentification à venir --}}
                <div class="relative" id="dd-recruteur">
                    <button onclick="toggleDD('recruteur')"
                            class="flex items-center gap-1.5 rounded-lg px-3 py-2 text-sm font-semibold transition hover:bg-white/10"
                            style="color: #ffedb7;">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                        Espace recruteur
                        <svg class="w-3.5 h-3.5 transition-transform duration-200" id="arr-recruteur"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <div id="menu-recruteur"
                         class="hidden absolute right-0 mt-2 w-52 rounded-xl shadow-xl overflow-hidden z-50"
                         style="background-color: #1e2c2b; border: 1px solid #4aba94;">
                        <div class="px-4 py-2 text-xs font-bold uppercase tracking-widest" style="color: #4aba94; border-bottom: 1px solid rgba(74,186,148,0.2);">
                            Recruteur
                        </div>
                        <a href="#" class="flex items-center gap-3 px-4 py-3 text-sm transition hover:bg-white/10" style="color: #ffedb7;">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                            </svg>
                            Connexion
                        </a>
                        <a href="#" class="flex items-center gap-3 px-4 py-3 text-sm transition hover:bg-white/10" style="color: #ffedb7; border-top: 1px solid rgba(74,186,148,0.15);">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                            </svg>
                            Inscription
                        </a>
                    </div>
                </div>

                {{-- Menu Dropdown pour Espace candidat * Authentification à venir --}}
                <div class="relative" id="dd-candidat">
                    <button onclick="toggleDD('candidat')"
                            class="flex items-center gap-1.5 rounded-lg px-3 py-2 text-sm font-semibold transition hover:bg-white/10"
                            style="color: #ffedb7;">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        Espace candidat
                        <svg class="w-3.5 h-3.5 transition-transform duration-200" id="arr-candidat"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>


                    <div id="menu-candidat"
                         class="hidden absolute right-0 mt-2 w-52 rounded-xl shadow-xl overflow-hidden z-50"
                         style="background-color: #1e2c2b; border: 1px solid #d0542d;">
                        <div class="px-4 py-2 text-xs font-bold uppercase tracking-widest" style="color: #d0542d; border-bottom: 1px solid rgba(208,84,45,0.2);">
                            Candidat
                        </div>
                        <a href="#" class="flex items-center gap-3 px-4 py-3 text-sm transition hover:bg-white/10" style="color: #ffedb7;">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            M'identifier
                        </a>
                        <a href="#" class="flex items-center gap-3 px-4 py-3 text-sm transition hover:bg-white/10" style="color: #ffedb7; border-top: 1px solid rgba(208,84,45,0.15);">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                            </svg>
                            M'inscrire
                        </a>
                    </div>
                </div>

                {{-- rte Lien Admin --}}
                <a href="{{ route('admin.offres.index') }}"
                   class="rounded-lg px-3 py-2 text-sm font-medium transition hover:bg-white/10"
                   style="color: rgba(255,237,183,0.55);">
                    Admin
                </a>
            </nav>
        </div>
    </header>

    {{-- Main --}}
    <main class="mx-auto w-[min(1280px,calc(100%-2rem))] py-8">
        <x-alert />
        {{ $slot }}
    </main>

    {{-- Footer --}}
    <footer class="mt-16 py-8 text-center text-sm" style="background-color: #2b3a39; color: rgba(255,237,183,0.5);">
        <p>Offre(s) d\'emplois · Saguenay–Lac-Saint-Jean · par : Isabelle Bruneau {{ date('Y') }}</p>
    </footer>

    {{-- Scripts pour dropdown (DD) --}}
    <script>
        function toggleDD(name) {
            const menu = document.getElementById('menu-' + name);
            const arr  = document.getElementById('arr-' + name);
            const others = ['recruteur', 'candidat'].filter(n => n !== name);

            others.forEach(n => {
                document.getElementById('menu-' + n)?.classList.add('hidden');
                document.getElementById('arr-' + n)?.classList.remove('rotate-180');
            });

            menu.classList.toggle('hidden');
            arr.classList.toggle('rotate-180');
        }

        document.addEventListener('click', function (e) {
            if (!e.target.closest('[id^="dd-"]') && !e.target.closest('[id^="menu-"]')) {
                document.querySelectorAll('[id^="menu-"]').forEach(m => m.classList.add('hidden'));
                document.querySelectorAll('[id^="arr-"]').forEach(a => a.classList.remove('rotate-180'));
            }
        });
    </script>

    @stack('scripts')
</body>
</html>
