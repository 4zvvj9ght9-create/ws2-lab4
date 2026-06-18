{{-- Formulaire partagé create/edit --}}
{{-- Variables attendues : $offreEmploi (null pour create) --}}

@php $o = $offreEmploi ?? null; @endphp

{{-- Titre --}}
<div>
    <label for="titre" class="block text-sm font-semibold mb-1.5" style="color: #2b3a39;">
        Titre du poste <span style="color: #d0542d;">*</span>
    </label>
    <input type="text" id="titre" name="titre"
           value="{{ old('titre', $o?->titre) }}"
           placeholder="ex. Développeur·euse web full-stack"
           class="w-full rounded-xl px-4 py-2.5 text-sm outline-none transition"
           style="border: 1px solid {{ $errors->has('titre') ? '#d0542d' : '#e5e0d8' }};
                  background-color: #fafaf9; color: #2b3a39;">
    @error('titre')
        <p class="mt-1 text-xs" style="color: #d0542d;">{{ $message }}</p>
    @enderror
</div>

{{-- Entreprise --}}
<div>
    <label for="entreprise" class="block text-sm font-semibold mb-1.5" style="color: #2b3a39;">
        Entreprise <span style="color: #d0542d;">*</span>
    </label>
    <input type="text" id="entreprise" name="entreprise"
           value="{{ old('entreprise', $o?->entreprise) }}"
           placeholder="ex. Numérix Solutions"
           class="w-full rounded-xl px-4 py-2.5 text-sm outline-none transition"
           style="border: 1px solid {{ $errors->has('entreprise') ? '#d0542d' : '#e5e0d8' }};
                  background-color: #fafaf9; color: #2b3a39;">
    @error('entreprise')
        <p class="mt-1 text-xs" style="color: #d0542d;">{{ $message }}</p>
    @enderror
</div>

{{-- Ville + Salaire --}}
<div class="grid gap-4 sm:grid-cols-2">
    <div>
        <label for="ville" class="block text-sm font-semibold mb-1.5" style="color: #2b3a39;">
            Ville <span class="font-normal text-xs" style="color: #685b53;">(facultatif)</span>
        </label>
        <select id="ville" name="ville"
                class="w-full rounded-xl px-4 py-2.5 text-sm outline-none transition"
                style="border: 1px solid #e5e0d8; background-color: #fafaf9; color: #2b3a39;">
            <option value="">— Sélectionner —</option>
            @foreach(['Saguenay', 'Chicoutimi', 'Jonquière', 'La Baie', 'Alma', 'Dolbeau-Mistassini', 'Roberval', 'Saint-Félicien'] as $v)
                <option value="{{ $v }}" {{ old('ville', $o?->ville) === $v ? 'selected' : '' }}>{{ $v }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="salaire" class="block text-sm font-semibold mb-1.5" style="color: #2b3a39;">
            Salaire <span class="font-normal text-xs" style="color: #685b53;">(facultatif)</span>
        </label>
        <input type="text" id="salaire" name="salaire"
               value="{{ old('salaire', $o?->salaire) }}"
               placeholder="ex. 55 000 $ – 70 000 $/an"
               class="w-full rounded-xl px-4 py-2.5 text-sm outline-none transition"
               style="border: 1px solid #e5e0d8; background-color: #fafaf9; color: #2b3a39;">
    </div>
</div>

{{-- Description --}}
<div>
    <label for="description" class="block text-sm font-semibold mb-1.5" style="color: #2b3a39;">
        Description <span class="font-normal text-xs" style="color: #685b53;">(facultatif)</span>
    </label>
    <textarea id="description" name="description" rows="6"
              placeholder="Décrivez le poste, les responsabilités, les exigences…"
              class="w-full rounded-xl px-4 py-2.5 text-sm outline-none transition resize-y"
              style="border: 1px solid #e5e0d8; background-color: #fafaf9; color: #2b3a39;">{{ old('description', $o?->description) }}</textarea>
</div>

 {{-- Type + Date de pub. --}}
<div class="grid gap-4 sm:grid-cols-2">
    <div>
        <label for="type_emploi" class="block text-sm font-semibold mb-1.5" style="color: #2b3a39;">
            Type d'emploi <span class="font-normal text-xs" style="color: #685b53;">(facultatif)</span>
        </label>
        <select id="type_emploi" name="type_emploi"
                class="w-full rounded-xl px-4 py-2.5 text-sm outline-none transition"
                style="border: 1px solid #e5e0d8; background-color: #fafaf9; color: #2b3a39;">
            <option value="">— Sélectionner —</option>
            @foreach(['Temps plein', 'Temps partiel', 'Contrat', 'Télétravail'] as $t)
                <option value="{{ $t }}" {{ old('type_emploi', $o?->type_emploi) === $t ? 'selected' : '' }}>{{ $t }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="date_publication" class="block text-sm font-semibold mb-1.5" style="color: #2b3a39;">
            Date de publication <span class="font-normal text-xs" style="color: #685b53;">(facultatif)</span>
        </label>
        <input type="date" id="date_publication" name="date_publication"
               value="{{ old('date_publication', $o?->date_publication?->format('Y-m-d')) }}"
               class="w-full rounded-xl px-4 py-2.5 text-sm outline-none transition"
               style="border: 1px solid #e5e0d8; background-color: #fafaf9; color: #2b3a39;">
    </div>
</div>

{{-- Responsabilités --}}
<div>
    <label for="responsabilites" class="block text-sm font-semibold mb-1.5" style="color: #2b3a39;">
        Responsabilités <span class="font-normal text-xs" style="color: #685b53;">(facultatif)</span>
    </label>
    <textarea id="responsabilites" name="responsabilites" rows="4"
              placeholder="Listez les principales responsabilités du poste…"
              class="w-full rounded-xl px-4 py-2.5 text-sm outline-none transition resize-y"
              style="border: 1px solid #e5e0d8; background-color: #fafaf9; color: #2b3a39;">{{ old('responsabilites', $o?->responsabilites) }}</textarea>
</div>

{{-- Exigences --}}
<div>
    <label for="exigences" class="block text-sm font-semibold mb-1.5" style="color: #2b3a39;">
        Exigences <span class="font-normal text-xs" style="color: #685b53;">(facultatif)</span>
    </label>
    <textarea id="exigences" name="exigences" rows="4"
              placeholder="Diplômes, expériences, compétences requises…"
              class="w-full rounded-xl px-4 py-2.5 text-sm outline-none transition resize-y"
              style="border: 1px solid #e5e0d8; background-color: #fafaf9; color: #2b3a39;">{{ old('exigences', $o?->exigences) }}</textarea>
</div>

{{-- Statut actif --}}
<div class="flex items-center gap-3">
    <input type="hidden" name="est_active" value="0">
    <input type="checkbox" id="est_active" name="est_active" value="1"
           {{ old('est_active', $o?->est_active ?? true) ? 'checked' : '' }}
           class="w-4 h-4 rounded accent-teal-500">
    <label for="est_active" class="text-sm font-semibold cursor-pointer" style="color: #2b3a39;">
        Offre active
    </label>
</div>
