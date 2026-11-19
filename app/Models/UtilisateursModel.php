<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class UtilisateursModel extends Authenticatable
{
    use Notifiable;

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

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /*  RELATIONS  */

    // Un agent appartient à un manager
    public function manager()
    {
        return $this->belongsTo(UtilisateursModel::class, 'manager_id');
    }

    // Un manager a plusieurs agents
    public function agents()
    {
        return $this->hasMany(UtilisateursModel::class, 'manager_id');
    }

    // Rôle de l’utilisateur
    public function role()
    {
        return $this->belongsTo(RolesModel::class, 'role_id');
    }

    /*  HELPERS ROLES  */

    public function isAgent()
    {
        return $this->role->role_nom === 'Agent';
    }

    public function isManager()
    {
        return $this->role->role_nom === 'Manager';
    }

    public function isDirecteur()
    {
        return $this->role->role_nom === 'Directeur';
    }
}
