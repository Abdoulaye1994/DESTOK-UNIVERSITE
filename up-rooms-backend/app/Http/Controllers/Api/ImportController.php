<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Groupe;
use App\Models\Entite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ImportController extends Controller
{
    public function importGroupes(Request $request)
    {
        // 1. Vérifier qu'un fichier a bien été envoyé
        $request->validate([
            'file' => 'required|mimes:csv,txt|max:2048',
        ]);

        $file = $request->file('file');
        $handle = fopen($file->getRealPath(), 'r');

        // 2. Lire la première ligne (en-têtes) et l'ignorer
        $headers = fgetcsv($handle, 1000, ',');

        $successCount = 0;
        $errors = [];

        // 3. Lire le fichier ligne par ligne
        while (($row = fgetcsv($handle, 1000, ',')) !== false) {
            // Le CSV doit avoir : nom, code, entite_code, niveau, filiere, effectif
            if (count($row) < 6) continue;

            $nom = $row[0];
            $code = $row[1];
            $entiteCode = $row[2];
            $niveau = $row[3];
            $filiere = $row[4];
            $effectif = (int)$row[5];

            // Trouver l'entité correspondante
            $entite = Entite::where('code', $entiteCode)->first();
            if (!$entite) {
                $errors[] = "Entité inconnue : $entiteCode pour le groupe $code";
                continue;
            }

            // Insérer ou mettre à jour le groupe
            try {
                Groupe::updateOrCreate(
                    ['code' => $code],
                    [
                        'nom' => $nom,
                        'entite_id' => $entite->id,
                        'niveau' => $niveau,
                        'filiere' => $filiere,
                        'effectif' => $effectif,
                    ]
                );
                $successCount++;
            } catch (\Exception $e) {
                $errors[] = "Erreur sur $code : " . $e->getMessage();
            }
        }

        fclose($handle);

        return response()->json([
            'success' => true,
            'message' => "$successCount groupes importés avec succès.",
            'errors' => $errors,
        ]);
    }
}