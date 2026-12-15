<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\Salle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class IaChatController extends Controller
{
    public function conversations(Request $request)
    {
        $conversations = Conversation::where('user_id', $request->user()->id)
            ->orderBy('created_at', 'desc')
            ->get();
        return response()->json(['success' => true, 'data' => $conversations]);
    }

    public function show($id, Request $request)
    {
        $conv = Conversation::where('user_id', $request->user()->id)
            ->with('messages')
            ->findOrFail($id);
        return response()->json(['success' => true, 'data' => $conv]);
    }

    public function chat(Request $request)
    {
        $request->validate(['message' => 'required|string']);

        $convId = $request->input('conversation_id');
        if (!$convId) {
            $conv = Conversation::create([
                'user_id' => $request->user()->id,
                'titre' => substr($request->message, 0, 50),
            ]);
        } else {
            $conv = Conversation::where('user_id', $request->user()->id)->findOrFail($convId);
        }

        Message::create([
            'conversation_id' => $conv->id,
            'is_user' => true,
            'contenu' => $request->message,
        ]);

        // 1. On tente l'appel à DeepSeek
        $suggestions = $this->appelerDeepSeek($request->message);

        // 2. Si DeepSeek échoue (ou n'est pas content du format), on utilise le Fallback
        if (count($suggestions) === 0) {
            $suggestions = $this->fallbackRecherche($request->message);
        }

        $contenuReponse = "J'ai analysé votre demande. Voici les meilleures salles selon vos contraintes :";
        if (count($suggestions) === 0) {
            $contenuReponse = "Je n'ai trouvé aucune salle correspondant exactement à votre demande.";
        }

        $iaMessage = Message::create([
            'conversation_id' => $conv->id,
            'is_user' => false,
            'contenu' => $contenuReponse,
            'suggestions' => $suggestions,
        ]);

        $conv->update(['suggestions_count' => count($suggestions)]);

        return response()->json([
            'success' => true,
            'conversation_id' => $conv->id,
            'message' => $iaMessage,
        ]);
    }

    /**
     * APPEL À DEEPSEEK
     */
    private function appelerDeepSeek(string $question): array
    {
        $salles = Salle::where('statut', 'libre')->get();
        
        $contexteSalles = $salles->map(function($s) {
            return "ID: {$s->id} | Nom: {$s->nom} | Capacité: {$s->capacite} | Bâtiment: {$s->batiment}";
        })->implode("\n");

        // On force l'IA à ne renvoyer QUE du JSON
        $promptSysteme = "Tu es l'assistant UP-ROOMS. Tu dois trouver les 3 meilleures salles.
Voici les salles : \n$contexteSalles
Réponds UNIQUEMENT avec un tableau JSON valide. Aucun texte avant ou après. 
Format strict : [{\"id_salle\": 1, \"pertinence\": 95, \"raison\": \"Raison courte\"}]";

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . config('services.deepseek.key'),
                'Content-Type' => 'application/json',
            ])->post('https://api.deepseek.com/chat/completions', [
                'model' => 'deepseek-chat',
                'messages' => [
                    ['role' => 'system', 'content' => $promptSysteme],
                    ['role' => 'user', 'content' => $question]
                ],
                'temperature' => 0.1, // Très bas pour éviter qu'elle ne "bavarde"
            ]);

            if ($response->failed()) return [];

            $contenu = $response->json()['choices'][0]['message']['content'] ?? '';
            
            // EXTRACTION ROBUSTE DU JSON (On cherche les crochets [ ])
            $start = strpos($contenu, '[');
            $end = strrpos($contenu, ']');
            if ($start === false || $end === false) return [];
            
            $jsonString = substr($contenu, $start, $end - $start + 1);
            $suggestionsIa = json_decode($jsonString, true);

            if (!is_array($suggestionsIa)) return [];

            $resultat = [];
            foreach ($suggestionsIa as $index => $sug) {
                $salle = $salles->firstWhere('id', $sug['id_salle'] ?? 0);
                if (!$salle) continue;

                $resultat[] = [
                    'id' => 's' . ($index + 1),
                    'nom_salle' => $salle->nom,
                    'code_salle' => $salle->code,
                    'capacite' => $salle->capacite,
                    'batiment' => $salle->batiment,
                    'pertinence' => $sug['pertinence'] ?? 90,
                    'is_recommande' => $index === 0,
                    'justifications' => [
                        ['texte' => $sug['raison'] ?? 'Salle recommandée par l\'IA', 'is_ok' => true],
                        ['texte' => 'Capacité : ' . $salle->capacite . ' places', 'is_ok' => true],
                    ],
                ];
            }
            return $resultat;

        } catch (\Exception $e) {
            return []; // En cas d'erreur réseau, on renvoie vide pour déclencher le fallback
        }
    }

    /**
     * FALLBACK (MÉTHODE DE SECOURS SI L'IA ÉCHOUE)
     * C'est ton ancienne logique qui marche toujours.
     */
    private function fallbackRecherche(string $question): array
    {
        preg_match('/(\d+)\s*(?:étudiants|etudiants|pers|places|personnes)/i', $question, $matches);
        $effectif = isset($matches[1]) ? (int)$matches[1] : 100;

        $salles = Salle::where('statut', 'libre')
            ->where('capacite', '>=', $effectif)
            ->orderBy('capacite', 'asc')
            ->limit(3)
            ->get();

        if ($salles->count() < 3) {
             $salles = Salle::where('statut', 'libre')
                ->orderBy('capacite', 'desc')
                ->limit(3)
                ->get();
        }
        
        return $salles->map(function ($salle, $i) use ($effectif) {
            $isOk = $salle->capacite >= $effectif;
            return [
                'id' => 's' . ($i + 1),
                'nom_salle' => $salle->nom,
                'code_salle' => $salle->code,
                'capacite' => $salle->capacite,
                'batiment' => $salle->batiment,
                'pertinence' => 90,
                'is_recommande' => $i === 0 && $isOk,
                'justifications' => [
                    ['texte' => 'Capacité adaptée (' . $salle->capacite . ' places)', 'is_ok' => true],
                    ['texte' => 'Libre sur le créneau', 'is_ok' => true],
                ],
            ];
        })->toArray();
    }
}