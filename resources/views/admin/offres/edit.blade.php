<x-layout title="Admin — Modifier {{ $offreEmploi->titre }}">

    <div class="max-w-2xl mx-auto">

        <nav class="mb-6 text-sm flex items-center gap-2" style="color: #685b53;">
            <a href="{{ route('admin.offres.index') }}" class="hover:underline" style="color: #4aba94;">← Toutes les offres</a>
            <span>/</span>
            <span>Modifier</span>
        </nav>

        <x-page-header titre="Modifier l'offre" />

        <x-panel titre="Informations du poste">
            <form method="POST" action="{{ route('admin.offres.update', $offreEmploi) }}" class="px-6 py-8 space-y-6">
                @csrf
                @method('PUT')

                @include('admin.offres._form')

                <div class="flex flex-wrap items-center gap-4 pt-2">
                    <x-button>Enregistrer les modifications</x-button>
                    <x-button href="{{ route('admin.offres.index') }}" couleur="ghost">Annuler</x-button>
                </div>
            </form>
        </x-panel>

        {{-- Danger zone --}}
        <div class="mt-6 rounded-2xl px-6 py-5 shadow-sm"
             style="background-color: rgba(208,84,45,0.05); border: 1px solid rgba(208,84,45,0.2);">
            <h2 class="text-sm font-bold mb-1" style="color: #d0542d;">ATTENTION !!!</h2>
            <p class="text-xs mb-3" style="color: #685b53;">La suppression est irréversible. Toutes les candidatures associées seront également supprimées.</p>
            <form method="POST" action="{{ route('admin.offres.destroy', $offreEmploi) }}"
                  onsubmit="return confirm('Supprimer définitivement cette offre et ses candidatures ?')">
                @csrf
                @method('DELETE')
                <x-button>Supprimer cette offre</x-button>
            </form>
        </div>
    </div>

</x-layout>
