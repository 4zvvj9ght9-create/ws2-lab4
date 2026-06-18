<x-layout title="Admin — Offres d'emploi">

    <div class="flex flex-wrap items-center justify-between gap-4 mb-8">
        <x-page-header
            titre="Gestion des offres"
            :sous-titre="$offres->count() . ' offre' . ($offres->count() > 1 ? 's' : '') . ' au total'" />
        <x-button href="{{ route('admin.offres.create') }}" couleur="orange">
            + Nouvelle offre
        </x-button>
    </div>

    @if($offres->isEmpty())
        <x-panel>
            <div class="px-8 py-16 text-center">
                <p class="text-4xl mb-3">📋</p>
                <p class="font-semibold text-lg" style="color: #2b3a39;">Aucune offre trouvée pour l'instant</p>
                <div class="mt-4">
                    <x-button href="{{ route('admin.offres.create') }}">Créer/ajouter la première offre</x-button>
                </div>
            </div>
        </x-panel>
    @else
        <x-panel>
            <table class="w-full text-sm">
                <thead>
                    <tr style="background-color: #2b3a39; color: #ffedb7;">
                        <th class="text-left px-5 py-3 font-bold">Titre</th>
                        <th class="text-left px-5 py-3 font-bold hidden md:table-cell">Entreprise</th>
                        <th class="text-left px-5 py-3 font-bold hidden lg:table-cell">Ville</th>
                        <th class="text-center px-5 py-3 font-bold">Statut</th>
                        <th class="text-center px-5 py-3 font-bold">Candidatures</th>
                        <th class="px-5 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y" style="divide-color: #f0ece6;">
                    @foreach ($offres as $offre)
                        <tr style="background-color: white;">
                            <td class="px-5 py-4 font-semibold" style="color: #2b3a39;">
                                {{ $offre->titre }}
                            </td>
                            <td class="px-5 py-4 hidden md:table-cell" style="color: #685b53;">
                                {{ $offre->entreprise }}
                            </td>
                            <td class="px-5 py-4 hidden lg:table-cell" style="color: #685b53;">
                                {{ $offre->ville ?? '—' }}
                            </td>
                            <td class="px-5 py-4 text-center">
                                @if($offre->est_active)
                                    <x-badge>Actif</x-badge>
                                @else
                                    <x-badge couleur="brun">Inactif</x-badge>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-center">
                                <a href="{{ route('admin.offres.candidatures.index', $offre) }}"
                                   class="inline-flex items-center gap-1 rounded-lg px-3 py-1 text-xs font-semibold transition hover:opacity-80"
                                   style="background-color: rgba(74,186,148,0.12); color: #4aba94;">
                                    {{ $offre->candidatures()->count() }} →
                                </a>
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <x-button href="{{ route('admin.offres.edit', $offre) }}" couleur="ghost">
                                        Modifier
                                    </x-button>
                                    <form method="POST" action="{{ route('admin.offres.destroy', $offre) }}"
                                          onsubmit="return confirm('Supprimer cette offre ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="rounded-xl px-4 py-2 text-xs font-bold shadow transition hover:opacity-80"
                                                style="background-color: rgba(104,91,83,0.1); color: #685b53;">
                                            Supprimer
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </x-panel>
    @endif

</x-layout>
