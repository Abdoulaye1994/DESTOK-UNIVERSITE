<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cours extends Model
{
    protected $table = 'cours';
    protected $fillable = [
        'code', 'matiere', 'type', 'volume_horaire', 'ects',
        'semestre', 'entite_id', 'groupe_id', 'niveau',
        'enseignant', 'co_enseignant', 'objectifs'
    ];

    public function entite()
    {
        return $this->belongsTo(Entite::class);
    }

    public function groupe()
    {
        return $this->belongsTo(Groupe::class);
    }

    public function plannings()
    {
        return $this->hasMany(Planning::class);
    }
}