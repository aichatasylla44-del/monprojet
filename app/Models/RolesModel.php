<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RolesModel extends Model
{
    protected $table = 'roles';

    protected $fillable = [
        'role_nom',
    ];

    public function users()
    {
        return $this->hasMany(UtilisateursModel::class, 'role_id');
    }
}
