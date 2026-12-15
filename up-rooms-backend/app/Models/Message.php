<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $table = 'messages';
    protected $fillable = [
        'conversation_id', 'is_user', 'contenu', 'suggestions', 'metadata'
    ];

    protected $casts = [
        'is_user' => 'boolean',
        'suggestions' => 'array',
        'metadata' => 'array',
    ];

    public function conversation()
    {
        return $this->belongsTo(Conversation::class);
    }
}