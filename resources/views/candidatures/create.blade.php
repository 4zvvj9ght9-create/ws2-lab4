<x-layout title="Postuler — {{ $offreEmploi->titre }}">

    <div class="max-w-2xl mx-auto">

        {{-- breadcrumb --}}
        <nav class="mb-6 text-sm flex items-center gap-2" style="color: #685b53;">
            <a href="{{ route('emplois.index') }}" class="hover:underline" style="color: #4aba94;">Offres</a>
            <span>/</span>
            <a href="{{ route('emplois.show', $offreEmploi) }}" class="hover:underline" style="color: #4aba94;">{{ $offreEmploi->titre }}</a>
            <span>/</span>
            <span>Postuler</span>
        </nav>

        {{-- En-tête offre --}}
        <div class="mb-8 rounded-2xl px-6 py-5 shadow-sm"
             style="background: linear-gradient(135deg, #2b3a39 0%, #3d5452 100%);">
            <h1 class="text-xl font-bold" style="color: #ffedb7;">{{ $offreEmploi->titre }}</h1>
            <p class="mt-0.5 text-sm" style="color: rgba(255,237,183,0.7);">
                {{ $offreEmploi->entreprise }}
                @if($offreEmploi->ville) · {{ $offreEmploi->ville }} @endif
            </p>
        </div>

        <x-panel titre="Votre candidature">
            <form method="POST"
                  action="{{ route('candidatures.store', $offreEmploi) }}"
                  enctype="multipart/form-data"
                  class="px-6 py-8 space-y-6">
                @csrf

                {{-- Nom + Prénom --}}
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="prenom" class="block text-sm font-semibold mb-1.5" style="color: #2b3a39;">
                            Prénom <span style="color: #d0542d;">*</span>
                        </label>
                        <input type="text" id="prenom" name="prenom"
                               value="{{ old('prenom') }}"
                               placeholder="ex. Marie"
                               class="w-full rounded-xl px-4 py-2.5 text-sm outline-none transition"
                               style="border: 1px solid {{ $errors->has('prenom') ? '#d0542d' : '#e5e0d8' }};
                                      background-color: #fafaf9; color: #2b3a39;">
                        @error('prenom')
                            <p class="mt-1 text-xs" style="color: #d0542d;">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="nom" class="block text-sm font-semibold mb-1.5" style="color: #2b3a39;">
                            Nom <span style="color: #d0542d;">*</span>
                        </label>
                        <input type="text" id="nom" name="nom"
                               value="{{ old('nom') }}"
                               placeholder="ex. Tremblay"
                               class="w-full rounded-xl px-4 py-2.5 text-sm outline-none transition"
                               style="border: 1px solid {{ $errors->has('nom') ? '#d0542d' : '#e5e0d8' }};
                                      background-color: #fafaf9; color: #2b3a39;">
                        @error('nom')
                            <p class="mt-1 text-xs" style="color: #d0542d;">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Courriel --}}
                <div>
                    <label for="email" class="block text-sm font-semibold mb-1.5" style="color: #2b3a39;">
                        Adresse courriel <span style="color: #d0542d;">*</span>
                    </label>
                    <input type="email" id="email" name="email"
                           value="{{ old('email') }}"
                           placeholder="ex. marie.tremblay@example.com"
                           class="w-full rounded-xl px-4 py-2.5 text-sm outline-none transition"
                           style="border: 1px solid {{ $errors->has('email') ? '#d0542d' : '#e5e0d8' }};
                                  background-color: #fafaf9; color: #2b3a39;">
                    @error('email')
                        <p class="mt-1 text-xs" style="color: #d0542d;">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Téléphone --}}
                <div>
                    <label for="telephone" class="block text-sm font-semibold mb-1.5" style="color: #2b3a39;">
                        Téléphone <span class="font-normal text-xs" style="color: #685b53;">(facultatif)</span>
                    </label>
                    <input type="tel" id="telephone" name="telephone"
                           value="{{ old('telephone') }}"
                           placeholder="ex. 418-555-0123"
                           class="w-full rounded-xl px-4 py-2.5 text-sm outline-none transition"
                           style="border: 1px solid #e5e0d8; background-color: #fafaf9; color: #2b3a39;">
                </div>

                {{-- Message --}}
                <div>
                    <label for="message" class="block text-sm font-semibold mb-1.5" style="color: #2b3a39;">
                        Lettre de motivation <span class="font-normal text-xs" style="color: #685b53;">(facultatif)</span>
                    </label>
                    <textarea id="message" name="message" rows="5"
                              placeholder="Présentez-vous brièvement et expliquez pourquoi vous êtes la bonne personne pour ce poste…"
                              class="w-full rounded-xl px-4 py-2.5 text-sm outline-none transition resize-y"
                              style="border: 1px solid #e5e0d8; background-color: #fafaf9; color: #2b3a39;">{{ old('message') }}</textarea>
                    @error('message')
                        <p class="mt-1 text-xs" style="color: #d0542d;">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Téléversement CV --}}
                <div>
                    <label for="cv" class="block text-sm font-semibold mb-1.5" style="color: #2b3a39;">
                        CV <span class="font-normal text-xs" style="color: #685b53;">(PDF, DOC, DOCX, TXT, RTF, ODT · max 2 Mo)</span>
                    </label>

                    <label for="cv" id="cv-zone"
                           class="flex flex-col items-center justify-center gap-2 rounded-xl px-6 py-8 cursor-pointer transition hover:opacity-80"
                           style="border: 2px dashed {{ $errors->has('cv') ? '#d0542d' : '#4aba94' }};
                                  background-color: rgba(74,186,148,0.04);">
                        <svg class="w-8 h-8" fill="none" stroke="#4aba94" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                  d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                        </svg>
                        <span class="text-sm font-medium" style="color: #4aba94;" id="cv-label">
                            Glissez votre CV ici ou cliquez pour parcourir
                        </span>
                        <span class="text-xs" style="color: #685b53;">PDF, DOC, DOCX, TXT, RTF, ODT · 2 Mo maximum</span>
                        <input type="file" id="cv" name="cv" accept=".pdf,.doc,.docx,.txt,.rtf,.odt"
                               class="hidden"
                               onchange="afficherNomFichier(this)">
                    </label>

                    @error('cv')
                        <p class="mt-1 text-xs" style="color: #d0542d;">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Boutons --}}
                <div class="flex flex-wrap items-center gap-4 pt-2">
                    <x-button>Envoyer ma candidature →</x-button>
                    <x-button href="{{ route('emplois.show', $offreEmploi) }}" couleur="ghost">
                        Annuler
                    </x-button>
                </div>
            </form>
        </x-panel>
    </div>

    @push('scripts')
    <script>
    const EXTENSIONS_ACCEPTEES = ['pdf', 'doc', 'docx', 'txt', 'rtf', 'odt'];

    function afficherNomFichier(input) {
        const label = document.getElementById('cv-label');
        if (input.files && input.files[0]) {
            const fichier    = input.files[0];
            const taille     = (fichier.size / 1024 / 1024).toFixed(2);
            const extension  = fichier.name.split('.').pop().toLowerCase();

            // Validation extension
            if (!EXTENSIONS_ACCEPTEES.includes(extension)) {
                label.textContent = `⚠️ Format non accepté (.${extension}). Utilisez : PDF, DOC, DOCX, TXT, RTF ou ODT.`;
                label.style.color = '#d0542d';
                input.value = '';
                return;
            }

            // Validation taille
            if (fichier.size > 2 * 1024 * 1024) {
                label.textContent = '⚠️ Fichier trop volumineux (max 2 Mo)';
                label.style.color = '#d0542d';
                input.value = '';
                return;
            }

            label.textContent = `✅ ${fichier.name} (${taille} Mo)`;
            label.style.color = '#4aba94';
        }
    }

    const zone = document.getElementById('cv-zone');
    zone.addEventListener('dragover',  e => { e.preventDefault(); zone.style.backgroundColor = 'rgba(74,186,148,0.12)'; });
    zone.addEventListener('dragleave', () => { zone.style.backgroundColor = 'rgba(74,186,148,0.04)'; });
    zone.addEventListener('drop',      () => { zone.style.backgroundColor = 'rgba(74,186,148,0.04)'; });
    </script>
    @endpush

</x-layout>
