<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Entite;
use App\Models\Groupe;
use App\Services\HistoriqueLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class GroupeController extends Controller
{
    public function __construct(public HistoriqueLogger $logger) {}

    public function index(Request $request): View
    {
        $query = Groupe::with('entite')->withCount(['cours', 'plannings']);

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($q) use ($search): void {
                $q->where('nom', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhere('filiere', 'like', "%{$search}%");
            });
        }

        if ($request->filled('entite_id')) {
            $query->where('entite_id', $request->integer('entite_id'));
        }

        if ($request->filled('niveau')) {
            $query->where('niveau', $request->string('niveau')->toString());
        }

        $groupes = $query->orderBy('nom')->paginate(15)->withQueryString();
        $entites = Entite::orderBy('code')->get();
        $totalEffectif = (int) Groupe::sum('effectif');

        return view('admin.groupes.index', compact('groupes', 'entites', 'totalEffectif'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:30', 'unique:groupes,code'],
            'nom' => ['required', 'string', 'max:255'],
            'entite_id' => ['required', 'exists:entites,id'],
            'niveau' => ['required', Rule::in(['L1', 'L2', 'L3', 'M1', 'M2', 'Doctorat'])],
            'filiere' => ['required', 'string', 'max:255'],
            'effectif' => ['required', 'integer', 'min:1', 'max:5000'],
            'responsable' => ['nullable', 'string', 'max:255'],
        ]);

        $groupe = Groupe::create($validated);

        $this->logger->log('Création', 'Groupe', $groupe->id, "Groupe {$groupe->code} ({$groupe->nom}, {$groupe->effectif} ét.) créé.");

        return redirect()->route('admin.groupes.index')
            ->with('status', "Groupe « {$groupe->nom} » créé.");
    }

    public function update(Request $request, Groupe $groupe): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:30', Rule::unique('groupes', 'code')->ignore($groupe->id)],
            'nom' => ['required', 'string', 'max:255'],
            'entite_id' => ['required', 'exists:entites,id'],
            'niveau' => ['required', Rule::in(['L1', 'L2', 'L3', 'M1', 'M2', 'Doctorat'])],
            'filiere' => ['required', 'string', 'max:255'],
            'effectif' => ['required', 'integer', 'min:1', 'max:5000'],
            'responsable' => ['nullable', 'string', 'max:255'],
        ]);

        $groupe->update($validated);

        $this->logger->log('Modification', 'Groupe', $groupe->id, "Groupe {$groupe->code} mis à jour.");

        return redirect()->route('admin.groupes.index')
            ->with('status', "Groupe « {$groupe->nom} » mis à jour.");
    }

    public function destroy(Groupe $groupe): RedirectResponse
    {
        $label = "{$groupe->code} ({$groupe->nom})";
        $id = $groupe->id;
        $groupe->delete();

        $this->logger->log('Suppression', 'Groupe', $id, "Groupe {$label} supprimé.");

        return redirect()->route('admin.groupes.index')
            ->with('status', "Groupe « {$label} » supprimé.");
    }

    public function importCsv(Request $request): RedirectResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:csv,txt', 'max:2048'],
        ]);

        $file = $request->file('file');
        $handle = fopen($file->getRealPath(), 'r');

        if ($handle === false) {
            return back()->with('error', 'Impossible de lire le fichier CSV.');
        }

        // Skip header row
        fgetcsv($handle, 1000, ',');

        $successCount = 0;
        $errors = [];

        while (($row = fgetcsv($handle, 1000, ',')) !== false) {
            if (count($row) < 6) {
                continue;
            }

            $nom = trim((string) $row[0]);
            $code = trim((string) $row[1]);
            $entiteCode = strtoupper(trim((string) $row[2]));
            $niveau = trim((string) $row[3]);
            $filiere = trim((string) $row[4]);
            $effectif = (int) $row[5];

            $entite = Entite::where('code', $entiteCode)->first();
            if (! $entite) {
                $errors[] = "Entité inconnue : {$entiteCode} ({$code})";

                continue;
            }

            Groupe::updateOrCreate(
                ['code' => $code],
                [
                    'nom' => $nom,
                    'entite_id' => $entite->id,
                    'niveau' => in_array($niveau, ['L1', 'L2', 'L3', 'M1', 'M2', 'Doctorat'], true) ? $niveau : 'L1',
                    'filiere' => $filiere,
                    'effectif' => max(1, $effectif),
                ],
            );
            $successCount++;
        }

        fclose($handle);

        $this->logger->log('Import CSV', 'Groupe', null, "{$successCount} groupe(s) importé(s) via le dashboard.");

        $message = "{$successCount} groupe(s) importé(s) avec succès.";
        if (count($errors) > 0) {
            $message .= ' ('.count($errors).' erreur(s) : '.implode(' | ', array_slice($errors, 0, 3)).')';
        }

        return redirect()->route('admin.groupes.index')->with('status', $message);
    }
}
