<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Candidature;
use App\Models\OffreEmploi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\View\View;

class CandidatureOffreController extends Controller
{
    public function index(OffreEmploi $offreEmploi): View
    {
        $candidatures = $offreEmploi->candidatures()->latest()->get();

        return view('admin.offres.candidatures', compact('offreEmploi', 'candidatures'));
    }

    public function downloadCv(Candidature $candidature): StreamedResponse|RedirectResponse
    {
        abort_if(is_null($candidature->cv_path), 404);
        abort_unless(Storage::disk('public')->exists($candidature->cv_path), 404);

        $nomTelechargement = $candidature->cv_nom_original
            ?? basename($candidature->cv_path);

        return Storage::disk('public')->download(
            $candidature->cv_path,
            $nomTelechargement,
            ['Content-Type' => $candidature->cv_mime ?? 'application/octet-stream']
        );
    }
}
