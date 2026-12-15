<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Conflit extends Model
{
    protected $table = 'conflits';
    protected $fillable = [
        'reference', 'type', 'severite', 'description',
        'salle_id', 'planning_id_1', 'planning_id_2',
        'statut', 'resolu_par', 'resolu_le'
    ];

    protected $casts = [
        'resolu_le' => 'datetime',
    ];

    public function salle()
    {
        return $this->belongsTo(Salle::class);
    }

    public function planning1()
    {
        return $this->belongsTo(Planning::class, 'planning_id_1');
    }

    public function planning2()
    {
        return $this->belongsTo(Planning::class, 'planning_id_2');
    }

    public function resolPar()
    {
        return $this->belongsTo(User::class, 'resolu_par');
    }
}