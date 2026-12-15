<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Groupe extends Model
{
    protected $table = 'groupes';
    protected $fillable = [
        'code', 'nom', 'entite_id', 'niveau',
        'filiere', 'effectif', 'responsable'
    ];

    public function entite()
    {
        return $this->belongsTo(Entite::class);
    }

    public function cours()
    {
        return $this->hasMany(Cours::class);
    }

    public function plannings()
    {
        return $this->hasMany(Planning::class);
    }
}