<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\HistoriqueLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function __construct(public HistoriqueLogger $logger) {}

    public function index(Request $request): View
    {
        $query = User::query();

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($q) use ($search): void {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('nom', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->string('role')->toString());
        }

        $users = $query->orderBy('name')->paginate(15)->withQueryString();

        $roleCounts = User::selectRaw('role, COUNT(*) as total')
            ->groupBy('role')
            ->pluck('total', 'role');

        return view('admin.users.index', compact('users', 'roleCounts'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', Rule::in(['admin', 'chef', 'enseignant', 'etudiant'])],
            'password' => ['required', 'string', 'min:8'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'nom' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'password' => Hash::make($validated['password']),
            'email_verified_at' => now(),
        ]);

        $this->logger->log('Création', 'Utilisateur', $user->id, "Utilisateur {$user->email} créé avec le rôle {$user->role}.");

        return redirect()->route('admin.users.index')
            ->with('status', "Utilisateur « {$user->name} » créé.");
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'role' => ['required', Rule::in(['admin', 'chef', 'enseignant', 'etudiant'])],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        if ($user->id === Auth::id() && ! in_array($validated['role'], ['admin', 'chef'], true)) {
            return back()->with('error', 'Vous ne pouvez pas rétrograder votre propre compte hors accès dashboard.');
        }

        $payload = [
            'name' => $validated['name'],
            'nom' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
        ];

        if (! empty($validated['password'])) {
            $payload['password'] = Hash::make($validated['password']);
        }

        $user->update($payload);

        $this->logger->log('Modification', 'Utilisateur', $user->id, "Utilisateur {$user->email} mis à jour (rôle: {$user->role}).");

        return redirect()->route('admin.users.index')
            ->with('status', "Utilisateur « {$user->name} » mis à jour.");
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Vous ne pouvez pas supprimer votre propre compte depuis cette page.');
        }

        $email = $user->email;
        $id = $user->id;
        $user->delete();

        $this->logger->log('Suppression', 'Utilisateur', $id, "Utilisateur {$email} supprimé.");

        return redirect()->route('admin.users.index')
            ->with('status', "Utilisateur « {$email} » supprimé.");
    }
}
