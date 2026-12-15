<?php

namespace App\Services;

use App\Models\Conflit;
use App\Models\Planning;
use Illuminate\Support\Str;

class ConflictDetector
{
    /**
     * Scan scheduled sessions and create missing open conflict records.
     *
     * @return array{created: int, total_open: int}
     */
    public function scan(): array
    {
        $plannings = Planning::with(['salle', 'groupe', 'cours'])
            ->where('statut', 'planifie')
            ->orderBy('semaine')
            ->orderBy('jour')
            ->orderBy('heure_debut')
            ->get();

        $created = 0;

        /** @var array<int, Planning> $list */
        $list = $plannings->values()->all();
        $count = count($list);

        for ($i = 0; $i < $count; $i++) {
            $first = $list[$i];

            // 1. Capacity overflow check
            if ($first->salle && $first->groupe && $first->groupe->effectif > $first->salle->capacite) {
                $exists = Conflit::where('statut', 'ouvert')
                    ->where('type', 'capacite')
                    ->where('planning_id_1', $first->id)
                    ->exists();

                if (! $exists) {
                    $ratio = $first->salle->capacite > 0
                        ? ($first->groupe->effectif - $first->salle->capacite) / $first->salle->capacite
                        : 1;

                    Conflit::create([
                        'reference' => $this->generateReference(),
                        'type' => 'capacite',
                        'severite' => $ratio > 0.2 ? 'critique' : 'souple',
                        'description' => sprintf(
                            'Dépassement de capacité en %s (%d places) pour le groupe %s (%d étudiants) — %s (%s %s).',
                            $first->salle->nom,
                            $first->salle->capacite,
                            $first->groupe->nom,
                            $first->groupe->effectif,
                            $first->cours?->matiere ?? 'Cours',
                            $first->jour,
                            substr((string) $first->heure_debut, 0, 5),
                        ),
                        'salle_id' => $first->salle_id,
                        'planning_id_1' => $first->id,
                        'statut' => 'ouvert',
                    ]);
                    $created++;
                }
            }

            // 2. Pairwise overlap checks for room and group double bookings
            for ($j = $i + 1; $j < $count; $j++) {
                $second = $list[$j];

                if ($first->semaine !== $second->semaine || $first->jour !== $second->jour) {
                    continue;
                }

                if (! $this->overlaps((string) $first->heure_debut, (string) $first->heure_fin, (string) $second->heure_debut, (string) $second->heure_fin)) {
                    continue;
                }

                if ($first->salle_id === $second->salle_id) {
                    if ($this->createPairConflict($first, $second, 'double_reservation', 'critique', sprintf(
                        'Double réservation de la salle %s le %s (%s-%s) entre %s et %s.',
                        $first->salle?->nom ?? ('#'.$first->salle_id),
                        $first->jour,
                        substr((string) $first->heure_debut, 0, 5),
                        substr((string) $first->heure_fin, 0, 5),
                        $first->cours?->matiere ?? 'Cours #'.$first->cours_id,
                        $second->cours?->matiere ?? 'Cours #'.$second->cours_id,
                    ))) {
                        $first->salle?->update(['statut' => 'conflit']);
                        $created++;
                    }
                }

                if ($first->groupe_id === $second->groupe_id) {
                    if ($this->createPairConflict($first, $second, 'double_reservation', 'critique', sprintf(
                        'Chevauchement pour le groupe %s le %s (%s-%s) entre %s et %s.',
                        $first->groupe?->nom ?? ('#'.$first->groupe_id),
                        $first->jour,
                        substr((string) $first->heure_debut, 0, 5),
                        substr((string) $first->heure_fin, 0, 5),
                        $first->cours?->matiere ?? 'Cours #'.$first->cours_id,
                        $second->cours?->matiere ?? 'Cours #'.$second->cours_id,
                    ))) {
                        $created++;
                    }
                }
            }
        }

        return [
            'created' => $created,
            'total_open' => Conflit::where('statut', 'ouvert')->count(),
        ];
    }

    private function overlaps(string $startA, string $endA, string $startB, string $endB): bool
    {
        return $startA < $endB && $startB < $endA;
    }

    private function createPairConflict(Planning $first, Planning $second, string $type, string $severite, string $description): bool
    {
        $exists = Conflit::where('statut', 'ouvert')
            ->where('type', $type)
            ->where(function ($query) use ($first, $second): void {
                $query->where(function ($q) use ($first, $second): void {
                    $q->where('planning_id_1', $first->id)
                        ->where('planning_id_2', $second->id);
                })->orWhere(function ($q) use ($first, $second): void {
                    $q->where('planning_id_1', $second->id)
                        ->where('planning_id_2', $first->id);
                });
            })
            ->exists();

        if ($exists) {
            return false;
        }

        Conflit::create([
            'reference' => $this->generateReference(),
            'type' => $type,
            'severite' => $severite,
            'description' => $description,
            'salle_id' => $first->salle_id,
            'planning_id_1' => $first->id,
            'planning_id_2' => $second->id,
            'statut' => 'ouvert',
        ]);

        return true;
    }

    private function generateReference(): string
    {
        do {
            $ref = 'C-'.strtoupper(Str::random(5));
        } while (Conflit::where('reference', $ref)->exists());

        return $ref;
    }
}
