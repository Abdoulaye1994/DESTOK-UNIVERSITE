<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            EntiteSeeder::class,
            SalleSeeder::class,
            GroupeSeeder::class,   // 👈 Ajouté
            CoursSeeder::class,    // 👈 Ajouté
            PlanningSeeder::class, 
            ConversationSeeder::class,
        ]);
    }
}