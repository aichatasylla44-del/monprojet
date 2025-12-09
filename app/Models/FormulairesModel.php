<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\UtilisateursModel;

class FormulairesModel extends Model
{
    protected $table = 'formulaires';  

    protected $fillable = [
        'date',
        'ordonnanceur',
        'code_ge',
        'noms_prenoms',
        'indice',
        'montant',
        'descriptif',
        'statut',
        'type_credit',
        'duree',
        'taux',
        'probabilite_realisation',
        'probabilite_probable',
        'sort_operation',
        'utilisateur_id',
    ];

public function utilisateur()
{
    return $this->belongsTo(UtilisateursModel::class, 'utilisateur_id');
}

}
