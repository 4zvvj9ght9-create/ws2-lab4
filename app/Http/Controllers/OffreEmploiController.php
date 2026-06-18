<?php

namespace App\Http\Controllers;

use App\Models\OffreEmploi;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OffreEmploiController extends Controller
{
    public function index(Request $request): View
    {
        $query = OffreEmploi::where('est_active', true)->latest();

        // Filtre par mot-clé (titre, entreprise, description)
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('titre', 'like', "%{$q}%")
                    ->orWhere('entreprise', 'like', "%{$q}%")
                    ->orWhere('description', 'like', "%{$q}%");
            });
        }

        // Filtre par ville
        if ($request->filled('ville')) {
            $query->where('ville', $request->ville);
        }

        $offres = $query->get();

        // Nombre d'offres actives par ville CARTE INTERACTIVE
        $offresParVille = OffreEmploi::where('est_active', true)
            ->whereNotNull('ville')
            ->where('ville', '!=', '')
            ->selectRaw('ville, COUNT(*) as total')
            ->groupBy('ville')
            ->orderByDesc('total')
            ->pluck('total', 'ville');

        return view('emplois.index', compact('offres', 'offresParVille'));
    }

    public function show(OffreEmploi $offreEmploi): View
    {
        abort_unless($offreEmploi->est_active, 404);

        return view('emplois.show', compact('offreEmploi'));
    }
}
