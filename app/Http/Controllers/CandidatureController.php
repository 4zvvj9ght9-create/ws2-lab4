<?php

namespace App\Http\Controllers;

use App\Models\Candidature;
use App\Models\OffreEmploi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CandidatureController extends Controller
{
    public function create(OffreEmploi $offreEmploi): View
    {
        abort_unless($offreEmploi->est_active, 404);

        return view('candidatures.create', compact('offreEmploi'));
    }

    public function store(Request $request, OffreEmploi $offreEmploi): RedirectResponse
    {
        abort_unless($offreEmploi->est_active, 404);

        $validated = $request->validate([
            'nom'       => 'required|string|max:100',
            'prenom'    => 'required|string|max:100',
            'email'     => 'required|email|max:255',
            'telephone' => 'nullable|string|max:20',
            'message'   => 'nullable|string|max:2000',
            'cv'        => 'nullable|file|mimes:pdf,doc,docx,txt,rtf,odt|max:2048',
        ], [
            'nom.required'    => 'Le nom est obligatoire.',
            'prenom.required' => 'Le prénom est obligatoire.',
            'email.required'  => 'L\'adresse courriel est obligatoire.',
            'email.email'     => 'L\'adresse courriel n\'est pas valide.',
            'cv.mimes'        => 'Le CV doit être au format PDF, DOC, DOCX, TXT, RTF ou ODT.',
            'cv.max'          => 'Le CV ne doit pas dépasser 2 Mo.',
        ]);

        $cvPath        = null;
        $cvNomOriginal = null;
        $cvMime        = null;
        $cvTaille      = null;

        if ($request->hasFile('cv')) {
            $fichier       = $request->file('cv');
            $cvPath        = $fichier->store('cvs', 'public');
            $cvNomOriginal = $fichier->getClientOriginalName();
            $cvMime        = $fichier->getClientMimeType();
            $cvTaille      = $fichier->getSize(); 
        }

        Candidature::create([
            'offre_emploi_id' => $offreEmploi->id,
            'nom'             => $validated['nom'],
            'prenom'          => $validated['prenom'],
            'email'           => $validated['email'],
            'telephone'       => $validated['telephone'] ?? null,
            'message'         => $validated['message'] ?? null,
            'cv_path'         => $cvPath,
            'cv_nom_original' => $cvNomOriginal,
            'cv_mime'         => $cvMime,
            'cv_taille'       => $cvTaille,
        ]);

        return redirect()
            ->route('emplois.show', $offreEmploi)
            ->with('success', 'Votre candidature a été soumise avec succès !');
    }
}
