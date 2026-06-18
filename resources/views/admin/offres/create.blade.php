<x-layout title="Admin — Nouvelle offre">

    <div class="max-w-2xl mx-auto">

        <nav class="mb-6 text-sm flex items-center gap-2" style="color: #685b53;">
            <a href="{{ route('admin.offres.index') }}" class="hover:underline" style="color: #4aba94;">← Toutes les offres</a>
            <span>/</span>
            <span>Nouvelle offre</span>
        </nav>

        <x-page-header titre="Créer une offre d'emploi" />

        <x-panel titre="Informations du poste">
            <form method="POST" action="{{ route('admin.offres.store') }}" class="px-6 py-8 space-y-6">
                @csrf

                @include('admin.offres._form')

                <div class="flex flex-wrap items-center gap-4 pt-2">
                    <x-button>Créer l'offre</x-button>
                    <x-button href="{{ route('admin.offres.index') }}" couleur="ghost">Annuler</x-button>
                </div>
            </form>
        </x-panel>
    </div>

</x-layout>
