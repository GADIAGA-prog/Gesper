<?php

namespace Tests\Feature;

use App\Imports\AgentsImport;
use App\Imports\CategoriesImport;
use App\Imports\SpecialitesImport;
use App\Models\Agent;
use App\Models\Categorie;
use App\Models\Classe;
use App\Models\Echelle;
use App\Models\Echelon;
use App\Models\Emploi;
use App\Models\Indice;
use App\Models\Specialite;
use App\Models\TypeEnseignement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class ImportsUpdateExistingRecordsTest extends TestCase
{
    use RefreshDatabase;

    public function test_categories_import_updates_existing_record(): void
    {
        Categorie::create([
            'code' => 'CAT1',
            'libelle' => 'Ancien libelle',
        ]);

        $import = new CategoriesImport();
        $import->model(['CAT1', 'Nouveau libelle']);

        $this->assertDatabaseHas('categories', [
            'code' => 'CAT1',
            'libelle' => 'Nouveau libelle',
        ]);

        $this->assertSame(1, Categorie::count());
    }

    public function test_specialites_import_updates_existing_record(): void
    {
        Specialite::create([
            'code' => 'SP1',
            'libelle' => 'Ancienne specialite',
        ]);

        $import = new SpecialitesImport();
        $import->model([
            'code' => 'SP1',
            'libelle' => 'Nouvelle specialite',
        ]);

        $this->assertDatabaseHas('specialites', [
            'code' => 'SP1',
            'libelle' => 'Nouvelle specialite',
        ]);

        $this->assertSame(1, Specialite::count());
    }

    public function test_agents_import_updates_existing_record_instead_of_skipping_it(): void
    {
        $categorie = Categorie::create([
            'code' => 'CAT1',
            'libelle' => 'Categorie 1',
        ]);

        $echelle = Echelle::create([
            'categorie_id' => $categorie->id,
            'code' => '1',
            'libelle' => 'Echelle 1',
            'age_depart_retraite' => 60,
        ]);

        $classe = Classe::create([
            'echelle_id' => $echelle->id,
            'code' => 'C1',
            'libelle' => 'Classe 1',
        ]);

        $echelon = Echelon::create([
            'classe_id' => $classe->id,
            'code' => 'ECH1',
            'libelle' => 'Echelon 1',
        ]);

        Indice::create([
            'echelon_id' => $echelon->id,
            'indice' => 100,
            'solde_indiciaire' => 0,
            'ir' => 0,
            'carfo' => 0,
        ]);

        Emploi::create([
            'code' => 'EMP1',
            'libelle' => 'Administratif',
            'enseignant' => false,
            'actif' => true,
        ]);

        TypeEnseignement::firstOrCreate([
            'code' => 'EFPT',
        ], [
            'libelle' => 'EFPT',
        ]);

        Agent::create([
            'matricule' => '12345',
            'cle' => 'A',
            'nom' => 'Ancien',
            'prenoms' => 'Agent',
            'sexe' => 'M',
        ]);

        $import = new AgentsImport();
        $model = $import->model([
            'matricule' => '12345',
            'cle' => 'b',
            'nom' => 'Nouveau',
            'prenoms' => 'Profil',
            'sexe' => 'F',
            'date_naissance' => '2000-01-15',
            'emploi' => 'EMP1',
            'echelon' => 'ECH1',
            'indice' => 100,
            'type_enseignement' => 'EFPT',
            'nb_enfants' => 2,
            'en_classe' => 'oui',
            'volume_horaire_du' => 30,
            'volume_horaire_assure' => 24,
            'exploitation_reseau' => 1500,
        ]);

        $model?->save();

        $this->assertDatabaseHas('agents', [
            'matricule' => '12345',
            'cle' => 'B',
            'nom' => 'Nouveau',
            'prenoms' => 'Profil',
            'sexe' => 'F',
            'statut' => 'Au bureau',
            'en_classe' => 0,
            'nb_enfants' => 2,
            'allocation_familiale' => 4000,
            'volume_horaire_du' => null,
            'volume_horaire_assure' => null,
            'date_retraite' => '2060-01-15',
        ]);

        $this->assertSame(1, Agent::count());
    }

    public function test_store_restores_soft_deleted_agent_when_matricule_is_reused(): void
    {
        $typeEnseignement = TypeEnseignement::firstOrCreate([
            'code' => 'EFPT',
        ], [
            'libelle' => 'EFPT',
        ]);

        Permission::findOrCreate('effectifs.access', 'web');

        $user = User::factory()->create();
        $user->givePermissionTo('effectifs.access');

        $deletedAgent = Agent::create([
            'matricule' => '77777',
            'cle' => 'A',
            'nom' => 'Ancien',
            'prenoms' => 'Profil',
            'sexe' => 'M',
            'type_enseignement_id' => $typeEnseignement->id,
        ]);

        $deletedAgent->delete();

        $response = $this->actingAs($user)->post(route('agents.store'), [
            'matricule' => '77777',
            'cle' => 'b',
            'nom' => 'Nouveau',
            'prenoms' => 'Profil',
            'sexe' => 'F',
            'type_enseignement_id' => $typeEnseignement->id,
            'nb_enfants' => 0,
        ]);

        $response->assertRedirect(route('base-definitive.index'));

        $this->assertDatabaseHas('agents', [
            'id' => $deletedAgent->id,
            'matricule' => '77777',
            'cle' => 'B',
            'nom' => 'Nouveau',
            'prenoms' => 'Profil',
            'sexe' => 'F',
            'deleted_at' => null,
        ]);

        $this->assertSame(1, Agent::withTrashed()->count());
        $this->assertSame(1, Agent::count());
    }
}


