<?php

namespace Database\Seeders;

use App\Models\Entite;
use Illuminate\Database\Seeder;

class EntiteSeeder extends Seeder
{
    public function run(): void
    {
        $entites = [
            ['code' => 'FLASH', 'nom' => 'Faculté des Lettres, Arts et Sciences Humaines', 'couleur' => '#0B6E4F', 'type' => 'faculte'],
            ['code' => 'FDSP', 'nom' => 'Faculté de Droit et Sciences Politiques', 'couleur' => '#2563EB', 'type' => 'faculte'],
            ['code' => 'FASEG', 'nom' => 'Faculté des Sciences Économiques et de Gestion', 'couleur' => '#F4A300', 'type' => 'faculte'],
            ['code' => 'FA', 'nom' => 'Faculté d\'Agronomie', 'couleur' => '#16A34A', 'type' => 'faculte'],
            ['code' => 'FM', 'nom' => 'Faculté de Médecine', 'couleur' => '#DC2626', 'type' => 'faculte'],
            ['code' => 'IUT', 'nom' => 'Institut Universitaire de Technologie', 'couleur' => '#7C3AED', 'type' => 'institut'],
            ['code' => 'IFSIO', 'nom' => 'Institut de Formation en Sciences Infirmières', 'couleur' => '#0891B2', 'type' => 'institut'],
            ['code' => 'ENSTP', 'nom' => 'École Nationale des Sciences et Techniques du Patrimoine', 'couleur' => '#EA580C', 'type' => 'institut'],
            ['code' => 'ENSPD', 'nom' => 'École Nationale des Sciences de la Population', 'couleur' => '#BE185D', 'type' => 'institut'],
            ['code' => 'ENATSE', 'nom' => 'École Nationale des Arts et Techniques du Spectacle', 'couleur' => '#65A30D', 'type' => 'institut'],
            ['code' => 'EDS', 'nom' => 'Écoles Doctorales', 'couleur' => '#64748B', 'type' => 'ecoleDoctorale'],
        ];

        foreach ($entites as $e) {
            Entite::create($e);
        }
    }
}