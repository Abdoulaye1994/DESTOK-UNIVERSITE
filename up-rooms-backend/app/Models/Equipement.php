<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Equipement extends Model
{
    protected $table = 'equipements';
    protected $fillable = ['salle_id', 'nom', 'etat', 'derniere_maintenance'];

    protected $casts = [
        'derniere_maintenance' => 'date',
    ];

    public function salle()
    {
        return $this->belongsTo(Salle::class);
    }
}