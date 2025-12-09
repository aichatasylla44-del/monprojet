<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\FormulairesModel;

class UtilisateursModel extends Model
{
    protected $table = 'utilisateurs';  
    
    protected $fillable = [
        'nom',
        'prenom',
        'code_ge',
        'email',
        'password',
        'role_id',
        'manager_id',
    ];

    //  Relation : un agent appartient à un manager
    public function manager()
    {
        return $this->belongsTo(UtilisateursModel::class, 'manager_id');
    }

    //  Relation : un manager a plusieurs agents
    public function agents()
    {
        return $this->hasMany(UtilisateursModel::class, 'manager_id');
    }

    //  Relation : un utilisateur a un rôle
    public function role()
    {
        return $this->belongsTo(RolesModel::class, 'role_id');
    }

    public function formulaires()
    {
        return $this->hasMany(FormulairesModel::class, 'utilisateur_id');
    }

}
