<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Historique extends Model
{
    protected $table = 'historiques';
    protected $fillable = [
        'action', 'entite_concernee', 'entite_id',
        'description', 'user_id'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}