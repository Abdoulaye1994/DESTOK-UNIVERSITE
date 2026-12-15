<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Generation extends Model
{
    protected $table = 'generations';
    protected $fillable = [
        'user_id', 'entite_id', 'statut', 'periode',
        'progress', 'creneaux_crees', 'conflits_detectes',
        'taux_occupation', 'parametres', 'logs', 'erreur',
        'debut_le', 'fin_le'
    ];

    protected $casts = [
        'parametres' => 'array',
        'logs' => 'array',
        'debut_le' => 'datetime',
        'fin_le' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function entite()
    {
        return $this->belongsTo(Entite::class);
    }
}