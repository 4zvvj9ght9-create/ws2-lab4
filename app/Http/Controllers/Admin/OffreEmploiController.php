<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OffreEmploi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OffreEmploiController extends Controller
{
    public function index(): View
    {
        $offres = OffreEmploi::latest()->get();

        return view('admin.offres.index', compact('offres'));
    }

    public function create(): View
    {
        return view('admin.offres.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->valider($request);

        OffreEmploi::create($validated);

        return redirect()
            ->route('admin.offres.index')
            ->with('success', 'Offre créée avec succès.');
    }

    public function edit(OffreEmploi $offreEmploi): View
    {
        return view('admin.offres.edit', compact('offreEmploi'));
    }

    public function update(Request $request, OffreEmploi $offreEmploi): RedirectResponse
    {
        $validated = $this->valider($request);

        $offreEmploi->update($validated);

        return redirect()
            ->route('admin.offres.index')
            ->with('success', 'Offre mise à jour.');
    }

    public function destroy(OffreEmploi $offreEmploi): RedirectResponse
    {
        $offreEmploi->delete();

        return redirect()
            ->route('admin.offres.index')
            ->with('success', 'Offre supprimée.');
    }

    private function valider(Request $request): array
    {
        return $request->validate([
            'titre'             => 'required|string|max:255',
            'entreprise'        => 'required|string|max:255',
            'ville'             => 'nullable|string|max:100',
            'salaire'           => 'nullable|string|max:100',
            'description'       => 'nullable|string',
            'type_emploi'       => 'nullable|string|max:100',
            'responsabilites'   => 'nullable|string',
            'exigences'         => 'nullable|string',
            'date_publication'  => 'nullable|date',
            'est_active'        => 'boolean',
        ], [
            'titre.required'        => 'Le titre est obligatoire.',
            'entreprise.required'   => 'L\'entreprise est obligatoire.',
            'date_publication.date' => 'La date de publication doit être une date valide.',
        ]);
    }
}
