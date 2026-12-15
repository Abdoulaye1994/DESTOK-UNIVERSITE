<?php

namespace Database\Seeders;

use App\Models\Entite;
use App\Models\Salle;
use Illuminate\Database\Seeder;

class SalleSeeder extends Seeder
{
    public function run(): void
    {
        // On récupère les IDs des entités pour les lier
        $entites = Entite::pluck('id', 'code');

        // Liste exacte des 34 salles de ton document
        $salles = [
            // [nom, code, type, capacite, batiment, etage, statut]
            ['SALLE 1', 'S1', 'TD', 100, 'Bâtiment A', 1, 'libre'],
            ['SALLE 2', 'S2', 'TD', 40, 'Bâtiment A', 1, 'libre'],
            ['SALLE 3', 'S3', 'TD', 35, 'Bâtiment A', 1, 'libre'],
            ['SALLE 4', 'S4', 'TD', 35, 'Bâtiment A', 1, 'libre'],
            ['SALLE 7', 'S7', 'TD', 35, 'Bâtiment A', 1, 'libre'],
            ['SALLE 8', 'S8', 'TD', 35, 'Bâtiment A', 1, 'libre'],
            ['SALLE 9', 'S9', 'TD', 35, 'Bâtiment A', 1, 'libre'],
            ['SALLE 10', 'S10', 'TD', 35, 'Bâtiment A', 2, 'libre'],
            ['SALLE 11', 'S11', 'TD', 90, 'Bâtiment B', 2, 'libre'],
            ['SALLE 12', 'S12', 'TD', 350, 'Bâtiment B', 2, 'libre'],
            ['SALLE 13', 'S13', 'TD', 300, 'Bâtiment B', 2, 'libre'],
            ['SALLE 14', 'S14', 'TD', 300, 'Bâtiment B', 3, 'libre'],
            ['SALLE 15', 'S15', 'TD', 80, 'Bâtiment B', 3, 'libre'],
            ['SALLE 16', 'S16', 'TD', 100, 'Bâtiment B', 3, 'libre'],
            ['SALLE 17', 'S17', 'TD', 300, 'Bâtiment C', 1, 'libre'],
            ['SALLE 18', 'S18', 'TD', 350, 'Bâtiment C', 1, 'libre'],
            ['SALLE 19', 'S19', 'TD', 100, 'Bâtiment C', 1, 'libre'],
            ['SALLE 20-1', 'S20-1', 'TD', 80, 'Bâtiment C', 2, 'libre'],
            ['SALLE 20-2', 'S20-2', 'TD', 400, 'Bâtiment C', 2, 'libre'],
            ['SALLE 21', 'S21', 'TD', 250, 'Bâtiment C', 2, 'libre'],
            ['SALLE 22 rez', 'S22', 'TD', 400, 'Bâtiment D', 0, 'libre'],
            ['SALLE 23', 'S23', 'TD', 350, 'Bâtiment D', 1, 'libre'],
            ['SALLE 24', 'S24', 'TD', 400, 'Bâtiment D', 1, 'libre'],
            ['RDC/Enspd', 'RDC-ENSPD', 'TD', 400, 'Bâtiment ENSPD', 0, 'libre'],
            
            ['Amphi 1', 'A1', 'Amphi', 500, 'Zone Amphithéâtres', 1, 'libre'],
            ['AMPHI 2', 'A2', 'Amphi', 500, 'Zone Amphithéâtres', 1, 'libre'],
            ['AMPHI 3', 'A3', 'Amphi', 1000, 'Zone Amphithéâtres', 1, 'libre'],
            ['AMPHI 4 réz', 'A4-RDC', 'Amphi', 500, 'Zone Amphithéâtres', 0, 'libre'],
            ['AMPHI 4 étage', 'A4-ETG', 'Amphi', 500, 'Zone Amphithéâtres', 1, 'libre'],
            ['RDC/UEMOA', 'UEMOA-RDC', 'Amphi', 400, 'Zone UEMOA', 0, 'libre'],
            ['R+1/UEMOA', 'UEMOA-R1', 'Amphi', 400, 'Zone UEMOA', 1, 'libre'],
            ['R+2/UEMOA', 'UEMOA-R2', 'Amphi', 400, 'Zone UEMOA', 2, 'libre'],
            ['RDC/SOLIDARITE', 'SOLID-RDC', 'Amphi', 380, 'Zone Solidarité', 0, 'libre'],
            ['R+1/SOLIDARITE', 'SOLID-R1', 'Amphi', 400, 'Zone Solidarité', 1, 'libre'],
            ['R+2/SOLIDARITE', 'SOLID-R2', 'Amphi', 350, 'Zone Solidarité', 2, 'libre'],
        ];

        foreach ($salles as $s) {
            [$nom, $code, $type, $capacite, $batiment, $etage, $statut] = $s;

            Salle::updateOrCreate(
                ['code' => $code],
                [
                    'nom' => $nom,
                    'type' => $type,
                    'capacite' => $capacite,
                    'entite_id' => null, // Les salles ne sont plus rattachées à une seule entité
                    'batiment' => $batiment,
                    'etage' => $etage,
                    'gps' => null,
                    'statut' => $statut,
                ]
            );
        }
    }
}