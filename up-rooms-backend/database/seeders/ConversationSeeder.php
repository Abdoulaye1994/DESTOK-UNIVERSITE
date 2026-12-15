<?php

namespace Database\Seeders;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use Illuminate\Database\Seeder;

class ConversationSeeder extends Seeder
{
    public function run(): void
    {
        $chef = User::where('role', 'chef')->first();

        $conv = Conversation::create([
            'user_id' => $chef->id,
            'titre' => 'Salle jeudi 10h FASEG L2',
            'suggestions_count' => 3,
        ]);

        Message::create([
            'conversation_id' => $conv->id,
            'is_user' => true,
            'contenu' => 'Trouve une salle jeudi 10h pour 180 étudiants FASEG L2',
        ]);

        Message::create([
            'conversation_id' => $conv->id,
            'is_user' => false,
            'contenu' => "J'ai analysé les 32 salles. Voici 3 options :",
            'suggestions' => [
                ['nom' => 'Amphi 300', 'code' => 'A300', 'pertinence' => 98, 'recommande' => true],
                ['nom' => 'Amphi 200', 'code' => 'A200', 'pertinence' => 85, 'recommande' => false],
                ['nom' => 'Amphi 100', 'code' => 'A100', 'pertinence' => 72, 'recommande' => false],
            ],
        ]);
    }
}