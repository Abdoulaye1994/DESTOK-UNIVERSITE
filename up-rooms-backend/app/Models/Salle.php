<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Salle extends Model
{
    protected $table = 'salles';
    protected $fillable = [
        'code', 'nom', 'type', 'capacite', 'entite_id',
        'batiment', 'etage', 'gps', 'statut'
    ];

    public function entite()
    {
        return $this->belongsTo(Entite::class);
    }

    public function plannings()
    {
        return $this->hasMany(Planning::class);
    }

    public function equipements()
    {
        return $this->hasMany(Equipement::class);
    }

    public function conflits()
    {
        return $this->hasMany(Conflit::class);
    }
}