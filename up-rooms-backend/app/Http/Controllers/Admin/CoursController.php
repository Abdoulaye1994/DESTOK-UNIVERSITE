<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cours;
use App\Models\Entite;
use App\Models\Groupe;
use App\Services\HistoriqueLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CoursController extends Controller
{
    public function __construct(public HistoriqueLogger $logger) {}

    public function index(Request $request): View
    {
        $query = Cours::with(['entite', 'groupe'])->withCount('plannings');

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($q) use ($search): void {
                $q->where('code', 'like', "%{$search}%")
                    ->orWhere('matiere', 'like', "%{$search}%")
                    ->orWhere('enseignant', 'like', "%{$search}%");
            });
        }

        if ($request->filled('entite_id')) {
            $query->where('entite_id', $request->integer('entite_id'));
        }

        if ($request->filled('semestre')) {
            $query->where('semestre', $request->string('semestre')->toString());
        }

        if ($request->filled('type')) {
            $query->where('type', $request->string('type')->toString());
        }

        $cours = $query->orderBy('code')->paginate(15)->withQueryString();
        $entites = Entite::orderBy('code')->get();
        $groupes = Groupe::with('entite')->orderBy('nom')->get();

        return view('admin.cours.index', compact('cours', 'entites', 'groupes'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20', 'unique:cours,code'],
            'matiere' => ['required', 'string', 'max:255'],
            'type' => ['required', Rule::in(['CM', 'TD', 'TP'])],
            'volume_horaire' => ['required', 'integer', 'min:1', 'max:200'],
            'ects' => ['required', 'integer', 'min:1', 'max:30'],
            'semestre' => ['required', Rule::in(['S1', 'S2'])],
            'entite_id' => ['required', 'exists:entites,id'],
            'groupe_id' => ['nullable', 'exists:groupes,id'],
            'niveau' => ['required', Rule::in(['L1', 'L2', 'L3', 'M1', 'M2', 'Doctorat'])],
            'enseignant' => ['nullable', 'string', 'max:255'],
            'co_enseignant' => ['nullable', 'string', 'max:255'],
            'objectifs' => ['nullable', 'string'],
        ]);

        $cour = Cours::create($validated);

        $this->logger->log('Création', 'Cours', $cour->id, "Cours {$cour->code} ({$cour->matiere}) créé.");

        return redirect()->route('admin.cours.index')
            ->with('status', "Cours « {$cour->matiere} » ajouté.");
    }

    public function update(Request $request, Cours $cour): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20', Rule::unique('cours', 'code')->ignore($cour->id)],
            'matiere' => ['required', 'string', 'max:255'],
            'type' => ['required', Rule::in(['CM', 'TD', 'TP'])],
            'volume_horaire' => ['required', 'integer', 'min:1', 'max:200'],
            'ects' => ['required', 'integer', 'min:1', 'max:30'],
            'semestre' => ['required', Rule::in(['S1', 'S2'])],
            'entite_id' => ['required', 'exists:entites,id'],
            'groupe_id' => ['nullable', 'exists:groupes,id'],
            'niveau' => ['required', Rule::in(['L1', 'L2', 'L3', 'M1', 'M2', 'Doctorat'])],
            'enseignant' => ['nullable', 'string', 'max:255'],
            'co_enseignant' => ['nullable', 'string', 'max:255'],
            'objectifs' => ['nullable', 'string'],
        ]);

        $cour->update($validated);

        $this->logger->log('Modification', 'Cours', $cour->id, "Cours {$cour->code} mis à jour.");

        return redirect()->route('admin.cours.index')
            ->with('status', "Cours « {$cour->matiere} » mis à jour.");
    }

    public function destroy(Cours $cour): RedirectResponse
    {
        $label = "{$cour->code} ({$cour->matiere})";
        $id = $cour->id;
        $cour->delete();

        $this->logger->log('Suppression', 'Cours', $id, "Cours {$label} supprimé.");

        return redirect()->route('admin.cours.index')
            ->with('status', "Cours « {$label} » supprimé.");
    }
}
