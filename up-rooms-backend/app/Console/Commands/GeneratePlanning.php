<?php

namespace App\Console\Commands;

use App\Models\Cours;
use App\Models\Groupe;
use App\Models\Planning;
use App\Models\Salle;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class GeneratePlanning extends Command
{
    protected $signature = 'planning:generate';

    protected $description = 'Génère automatiquement un planning intelligent';

    public function handle(): int
    {
        $this->info('🤖 Démarrage de la génération du planning...');

        // 1. Désactiver les contraintes de clé étrangère le temps du nettoyage
        Schema::disableForeignKeyConstraints();

        // 2. Vider les tables dans le bon ordre
        DB::table('conflits')->truncate();
        DB::table('plannings')->truncate();
        $this->info('✅ Tables conflits et plannings vidées.');

        // 3. Réactiver les contraintes
        Schema::enableForeignKeyConstraints();

        // 4. On charge toutes les données
        $salles = Salle::where('statut', '!=', 'maintenance')->orderBy('capacite')->get();
        $cours = Cours::with('groupe')->get();
        $groupes = Groupe::all();

        $this->info('📊 '.$salles->count().' salles disponibles');
        $this->info('📊 '.$cours->count().' cours à placer');
        $this->info('📊 '.$groupes->count().' groupes à répartir');

        if ($salles->isEmpty() || $groupes->isEmpty()) {
            $this->warn('⚠️ Aucune salle disponible ou aucun groupe enregistré.');

            return Command::SUCCESS;
        }

        $jours = ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'];
        $heures = [
            ['08:00', '10:00', 'P1'],
            ['10:15', '12:15', 'P1'],
            ['14:00', '16:00', 'P2'],
            ['16:15', '18:15', 'P2'],
        ];

        // Matrice d'occupation : [jour][heure][salle_id] et [jour][heure][groupe_id]
        $occupationSalle = [];
        $occupationGroupe = [];
        foreach ($jours as $jour) {
            foreach ($heures as $h) {
                $occupationSalle[$jour][$h[0]] = [];
                $occupationGroupe[$jour][$h[0]] = [];
            }
        }

        $placements = 0;
        $conflits = 0;

        // Boucler sur chaque cours pour trouver une salle et un créneau libre
        foreach ($cours as $c) {
            $groupe = $c->groupe ?? $groupes->firstWhere('entite_id', $c->entite_id) ?? $groupes->first();
            if (! $groupe) {
                continue;
            }

            $sallesCandidates = $salles->filter(fn (Salle $s): bool => $s->capacite >= $groupe->effectif);
            if ($sallesCandidates->isEmpty()) {
                $sallesCandidates = $salles->sortByDesc('capacite');
            }

            $place = false;
            foreach ($jours as $jour) {
                foreach ($heures as $h) {
                    if (isset($occupationGroupe[$jour][$h[0]][$groupe->id])) {
                        continue;
                    }

                    foreach ($sallesCandidates as $salleAdaptee) {
                        if (! isset($occupationSalle[$jour][$h[0]][$salleAdaptee->id])) {
                            Planning::create([
                                'cours_id' => $c->id,
                                'salle_id' => $salleAdaptee->id,
                                'groupe_id' => $groupe->id,
                                'jour' => $jour,
                                'heure_debut' => $h[0],
                                'heure_fin' => $h[1],
                                'semaine' => '2026-W43',
                                'plage' => $h[2],
                                'statut' => 'planifie',
                            ]);
                            $occupationSalle[$jour][$h[0]][$salleAdaptee->id] = true;
                            $occupationGroupe[$jour][$h[0]][$groupe->id] = true;
                            $placements++;
                            $place = true;
                            break 3;
                        }
                    }
                }
            }

            if (! $place) {
                $conflits++;
            }
        }

        $this->info('');
        $this->info('🎉 Génération terminée !');
        $this->info('📅 Cours placés : '.$placements);
        $this->info('⚠️ Conflits non résolus : '.$conflits);
        $this->info('⏱️ Temps : '.round(microtime(true) - LARAVEL_START, 2).' sec');

        return Command::SUCCESS;
    }
}
