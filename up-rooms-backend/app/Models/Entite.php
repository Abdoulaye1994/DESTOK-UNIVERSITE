<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Entite extends Model
{
    protected $table = 'entites';
    protected $fillable = ['code', 'nom', 'couleur', 'type'];

    public function salles()
    {
        return $this->hasMany(Salle::class);
    }

    public function groupes()
    {
        return $this->hasMany(Groupe::class);
    }

    public function cours()
    {
        return $this->hasMany(Cours::class);
    }

    public function generations()
    {
        return $this->hasMany(Generation::class);
    }
}