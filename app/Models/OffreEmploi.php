<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OffreEmploi extends Model
{
    protected $fillable = [
        'titre',
        'entreprise',
        'ville',
        'salaire',
        'description',
        'type_emploi',
        'responsabilites',
        'exigences',
        'date_publication',
        'est_active',
    ];

    protected $casts = [
        'est_active'       => 'boolean',
        'date_publication' => 'date',
    ];

    public function candidatures(): HasMany
    {
        return $this->hasMany(Candidature::class);
    }
}
