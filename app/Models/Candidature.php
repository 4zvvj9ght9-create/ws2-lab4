<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Candidature extends Model
{
    protected $fillable = [
        'offre_emploi_id',
        'nom',
        'prenom',
        'email',
        'telephone',
        'message',
        'cv_path',
        'cv_nom_original',
        'cv_mime',
        'cv_taille',
        'statut',
    ];

    public function offreEmploi(): BelongsTo
    {
        return $this->belongsTo(OffreEmploi::class);
    }
}
