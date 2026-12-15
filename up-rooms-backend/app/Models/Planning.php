<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Planning extends Model
{
    use HasFactory;

    protected $fillable = [
        'cours_id',
        'salle_id',
        'groupe_id',
        'jour',
        'heure_debut',
        'heure_fin',
        'semaine',
        'plage',
        'statut',
    ];

    public function cours()
    {
        return $this->belongsTo(Cours::class);
    }

    public function salle()
    {
        return $this->belongsTo(Salle::class);
    }

    public function groupe()
    {
        return $this->belongsTo(Groupe::class);
    }
}
