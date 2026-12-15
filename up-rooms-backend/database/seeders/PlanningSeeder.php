<?php

namespace Database\Seeders;

use App\Models\Planning;
use App\Models\Cours;
use App\Models\Salle;
use App\Models\Groupe;
use Illuminate\Database\Seeder;

class PlanningSeeder extends Seeder
{
    public function run(): void
    {
        // On vérifie qu'on a des données de base
        $cours = Cours::limit(20)->get();
        $salles = Salle::all();
        $groupes = Groupe::limit(20)->get();

        if ($cours->isEmpty() || $salles->isEmpty() || $groupes->isEmpty()) {
            $this->command->error('Veuillez d\'abord exécuter les seeders Salles, Groupes et Cours.');
            return;
        }

        $jours = ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'];
        $heures = [
            ['08:00', '10:00'],
            ['10:15', '12:15'],
            ['14:00', '16:00'],
            ['16:15', '18:15'],
        ];

        // On crée 40 créneaux de test
        for ($i = 0; $i < 40; $i++) {
            $c = $cours[$i % count($cours)];
            $s = $salles[$i % count($salles)];
            $g = $groupes[$i % count($groupes)];
            $jour = $jours[$i % count($jours)];
            $h = $heures[$i % count($heures)];

            Planning::create([
                'cours_id' => $c->id,
                'salle_id' => $s->id,
                'groupe_id' => $g->id,
                'jour' => $jour,
                'heure_debut' => $h[0],
                'heure_fin' => $h[1],
                'semaine' => '2026-W43',
            ]);
        }
    }
}