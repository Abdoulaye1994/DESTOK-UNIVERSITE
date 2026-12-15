<?php

namespace Database\Seeders;

use App\Models\Cours;
use App\Models\Entite;
use Illuminate\Database\Seeder;

class CoursSeeder extends Seeder
{
    public function run(): void
    {
        $entites = Entite::all();
        
        // Répartition des cours par entité (comme dans ton mock Flutter)
        $repartition = [
            'FLASH' => 90, 'FDSP' => 50, 'FASEG' => 60, 'FA' => 45, 'FM' => 40,
            'IUT' => 80, 'IFSIO' => 30, 'ENSTP' => 35, 'ENSPD' => 30, 'ENATSE' => 27, 'EDS' => 20
        ];
        
        $enseignants = [
            'Pr. Rachidou ADAM', 'Dr. Aïcha BIO', 'Dr. Sessi TOSSOU', 'Pr. Marie SOGLO',
            'Dr. Bio GUERA', 'Pr. Aliou SANNI', 'Pr. Agnès DOSSOU', 'Pr. Léonce HOUNKPE',
            'Dr. Karim BELLO', 'Dr. Fatou ALASSANE', 'Dr. Moussa KOUTON', 'Dr. Adjoa ADJOVI'
        ];

        $types = ['CM', 'CM', 'CM', 'TD', 'TD', 'TP'];
        $niveaux = ['L1', 'L2', 'L3', 'M1', 'M2'];
        $prefixes = ['Introduction', 'Analyse', 'Pratiques', 'Théories', 'Séminaire', 'Fondements', 'Méthodes'];

        foreach ($entites as $entite) {
            $nbCours = $repartition[$entite->code] ?? 40;
            
            for ($i = 1; $i <= $nbCours; $i++) {
                $type = $types[array_rand($types)];
                $niveau = $niveaux[array_rand($niveaux)];
                $prefix = $prefixes[array_rand($prefixes)];
                
                Cours::updateOrCreate(
                    ['code' => $entite->code . str_pad($i, 3, '0', STR_PAD_LEFT)],
                    [
                        'matiere' => "$prefix " . $entite->nom,
                        'type' => $type,
                        'volume_horaire' => rand(1, 4),
                        'ects' => rand(3, 6),
                        'semestre' => rand(0, 1) ? 'S1' : 'S2',
                        'entite_id' => $entite->id,
                        'groupe_id' => null, // On laisse vide pour l'instant
                        'niveau' => $niveau,
                        'enseignant' => $enseignants[array_rand($enseignants)],
                        'objectifs' => 'Maîtriser les concepts fondamentaux.',
                    ]
                );
            }
        }
    }
}