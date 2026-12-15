<?php

namespace Database\Seeders;

use App\Models\Groupe;
use App\Models\Entite;
use Illuminate\Database\Seeder;

class GroupeSeeder extends Seeder
{
    public function run(): void
    {
        $entites = Entite::all();
        $niveaux = ['L1', 'L2', 'L3', 'M1', 'M2'];
        
        foreach ($entites as $entite) {
            // On génère environ 12 groupes par entité pour atteindre ~130-140
            for ($i = 1; $i <= 12; $i++) {
                $niveau = $niveaux[array_rand($niveaux)];
                $lettre = chr(64 + rand(1, 4)); // A, B, C, D
                
                Groupe::updateOrCreate(
                    ['code' => $entite->code . '-' . $niveau . '-' . $lettre . $i],
                    [
                        'nom' => $entite->code . ' ' . $niveau . ' Groupe ' . $lettre . $i,
                        'entite_id' => $entite->id,
                        'niveau' => $niveau,
                        'filiere' => 'Filière ' . rand(1, 3),
                        'effectif' => rand(30, 120),
                        // ❌ LIGNE 'annee' SUPPRIMÉE
                    ]
                );
            }
        }
    }
}