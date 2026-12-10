<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Devis extends Model
{
    protected $table = 'devis';

    protected $fillable = [
        'NumDossier',
        'Materiel',
        'Quantite',
        'Unite',
        'PrixUnitaire',
        'Montant',
    ];

    public function dossier()
    {
        return $this->belongsTo(
            Dossier::class,
            'NumDossier',
            'NumDossier'
        );
    }
}
