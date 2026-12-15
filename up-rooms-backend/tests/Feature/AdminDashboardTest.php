<?php

namespace Tests\Feature;

use App\Models\Conflit;
use App\Models\Cours;
use App\Models\Entite;
use App\Models\Groupe;
use App\Models\Historique;
use App\Models\Planning;
use App\Models\Salle;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
        $this->get(route('admin.salles.index'))->assertRedirect(route('login'));
    }

    public function test_etudiant_cannot_access_control_dashboard(): void
    {
        $student = User::factory()->etudiant()->create();

        $this->actingAs($student)->get(route('dashboard'))->assertForbidden();
        $this->actingAs($student)->get(route('admin.salles.index'))->assertForbidden();
    }

    public function test_admin_can_render_dashboard_and_all_admin_modules(): void
    {
        $admin = User::factory()->admin()->create();

        $routes = [
            'dashboard',
            'admin.salles.index',
            'admin.entites.index',
            'admin.groupes.index',
            'admin.cours.index',
            'admin.plannings.index',
            'admin.conflits.index',
            'admin.equipements.index',
            'admin.users.index',
            'admin.ia.index',
            'admin.historiques.index',
        ];

        foreach ($routes as $routeName) {
            $this->actingAs($admin)
                ->get(route($routeName))
                ->assertOk();
        }
    }

    public function test_admin_can_manage_entite_salle_status_and_logs_history(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('admin.entites.store'), [
            'code' => 'FLASH',
            'nom' => 'Faculté des Lettres',
            'couleur' => '#0B6E4F',
            'type' => 'faculte',
        ])->assertRedirect(route('admin.entites.index'));

        $entite = Entite::where('code', 'FLASH')->firstOrFail();

        $this->actingAs($admin)->post(route('admin.salles.store'), [
            'code' => 'A300',
            'nom' => 'Amphi 300',
            'type' => 'Amphi',
            'capacite' => 300,
            'entite_id' => $entite->id,
            'batiment' => 'Bloc A',
            'etage' => 0,
            'statut' => 'libre',
        ])->assertRedirect(route('admin.salles.index'));

        $salle = Salle::where('code', 'A300')->firstOrFail();

        $this->actingAs($admin)->patch(route('admin.salles.statut', $salle), [
            'statut' => 'maintenance',
        ])->assertRedirect();

        $this->assertSame('maintenance', $salle->fresh()->statut);
        $this->assertGreaterThanOrEqual(3, Historique::count());
    }

    public function test_conflict_detector_detects_double_booking_and_can_resolve(): void
    {
        $admin = User::factory()->admin()->create();

        $entite = Entite::create([
            'code' => 'FASEG',
            'nom' => 'Faculté des Sciences Economiques',
            'couleur' => '#F4A300',
            'type' => 'faculte',
        ]);

        $salle = Salle::create([
            'code' => 'B10',
            'nom' => 'Salle B10',
            'type' => 'TD',
            'capacite' => 50,
            'entite_id' => $entite->id,
            'batiment' => 'Bloc B',
            'etage' => 1,
            'statut' => 'libre',
        ]);

        $groupe1 = Groupe::create([
            'code' => 'FASEG-L1-A',
            'nom' => 'L1 Eco A',
            'entite_id' => $entite->id,
            'niveau' => 'L1',
            'filiere' => 'Economie',
            'effectif' => 45,
        ]);

        $groupe2 = Groupe::create([
            'code' => 'FASEG-L1-B',
            'nom' => 'L1 Eco B',
            'entite_id' => $entite->id,
            'niveau' => 'L1',
            'filiere' => 'Gestion',
            'effectif' => 80,
        ]);

        $cours1 = Cours::create([
            'code' => 'ECO101',
            'matiere' => 'Microéconomie',
            'type' => 'CM',
            'volume_horaire' => 24,
            'ects' => 6,
            'semestre' => 'S1',
            'entite_id' => $entite->id,
            'groupe_id' => $groupe1->id,
            'niveau' => 'L1',
        ]);

        $cours2 = Cours::create([
            'code' => 'GES101',
            'matiere' => 'Comptabilité',
            'type' => 'CM',
            'volume_horaire' => 24,
            'ects' => 6,
            'semestre' => 'S1',
            'entite_id' => $entite->id,
            'groupe_id' => $groupe2->id,
            'niveau' => 'L1',
        ]);

        Planning::create([
            'cours_id' => $cours1->id,
            'salle_id' => $salle->id,
            'groupe_id' => $groupe1->id,
            'jour' => 'Lundi',
            'heure_debut' => '08:00',
            'heure_fin' => '10:00',
            'semaine' => '2026-W43',
            'plage' => 'P1',
            'statut' => 'planifie',
        ]);

        Planning::create([
            'cours_id' => $cours2->id,
            'salle_id' => $salle->id,
            'groupe_id' => $groupe2->id,
            'jour' => 'Lundi',
            'heure_debut' => '09:00',
            'heure_fin' => '11:00',
            'semaine' => '2026-W43',
            'plage' => 'P1',
            'statut' => 'planifie',
        ]);

        $this->actingAs($admin)->post(route('admin.conflits.scan'))
            ->assertRedirect(route('admin.conflits.index'));

        $this->assertTrue(Conflit::where('type', 'double_reservation')->where('statut', 'ouvert')->exists());
        $this->assertTrue(Conflit::where('type', 'capacite')->where('statut', 'ouvert')->exists());

        $conflit = Conflit::where('type', 'double_reservation')->firstOrFail();

        $this->actingAs($admin)->patch(route('admin.conflits.resolve', $conflit))
            ->assertRedirect();

        $this->assertSame('resolu', $conflit->fresh()->statut);
        $this->assertSame($admin->id, $conflit->fresh()->resolu_par);
    }

    public function test_admin_cannot_delete_own_account_from_users_module(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->delete(route('admin.users.destroy', $admin))
            ->assertRedirect();

        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }
}
