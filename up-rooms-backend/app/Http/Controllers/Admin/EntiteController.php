<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Entite;
use App\Services\HistoriqueLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EntiteController extends Controller
{
    public function __construct(public HistoriqueLogger $logger) {}

    public function index(Request $request): View
    {
        $query = Entite::withCount(['salles', 'groupes', 'cours']);

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($q) use ($search): void {
                $q->where('code', 'like', "%{$search}%")
                    ->orWhere('nom', 'like', "%{$search}%");
            });
        }

        if ($request->filled('type')) {
            $query->where('type', $request->string('type')->toString());
        }

        $entites = $query->orderBy('code')->get();

        return view('admin.entites.index', compact('entites'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20', 'unique:entites,code'],
            'nom' => ['required', 'string', 'max:255'],
            'couleur' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'type' => ['required', Rule::in(['faculte', 'institut', 'ecoleDoctorale'])],
        ]);

        $validated['code'] = strtoupper($validated['code']);
        $entite = Entite::create($validated);

        $this->logger->log('Création', 'Entité', $entite->id, "Entité {$entite->code} ({$entite->nom}) créée.");

        return redirect()->route('admin.entites.index')
            ->with('status', "Entité « {$entite->code} » ajoutée.");
    }

    public function update(Request $request, Entite $entite): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20', Rule::unique('entites', 'code')->ignore($entite->id)],
            'nom' => ['required', 'string', 'max:255'],
            'couleur' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'type' => ['required', Rule::in(['faculte', 'institut', 'ecoleDoctorale'])],
        ]);

        $validated['code'] = strtoupper($validated['code']);
        $entite->update($validated);

        $this->logger->log('Modification', 'Entité', $entite->id, "Entité {$entite->code} mise à jour.");

        return redirect()->route('admin.entites.index')
            ->with('status', "Entité « {$entite->code} » mise à jour.");
    }

    public function destroy(Entite $entite): RedirectResponse
    {
        $label = "{$entite->code} ({$entite->nom})";
        $id = $entite->id;
        $entite->delete();

        $this->logger->log('Suppression', 'Entité', $id, "Entité {$label} supprimée.");

        return redirect()->route('admin.entites.index')
            ->with('status', "Entité « {$label} » supprimée.");
    }
}
