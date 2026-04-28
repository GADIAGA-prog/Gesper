<?php

namespace Tests\Feature;

use App\Imports\LogementsImport;
use App\Models\Categorie;
use App\Models\Logement;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Collection;
use Tests\TestCase;

class LogementsImportTest extends TestCase
{
    use RefreshDatabase;

    public function test_import_accepts_oui_non_for_enseignant_and_en_classe(): void
    {
        $categorie = Categorie::create([
            'code' => 'CAT1',
            'libelle' => 'Categorie 1',
        ]);

        $import = new LogementsImport();

        $import->collection(new Collection([
            [
                'categorie_code' => 'CAT1',
                'enseignant' => 'Oui',
                'en_classe' => 'Non',
                'montant_logement' => '30000',
                'actif' => 'Oui',
            ],
            [
                'categorie_code' => 'CAT1',
                'enseignant' => 'Non',
                'en_classe' => 'Oui',
                'montant_logement' => '15000',
                'actif' => 'Non',
            ],
        ]));

        $this->assertSame(2, $import->imported);
        $this->assertSame(0, $import->skipped);

        $this->assertDatabaseHas('logements', [
            'categorie_id' => $categorie->id,
            'enseignant' => 1,
            'type_enseignant' => 'bureau',
            'actif' => 1,
        ]);

        $this->assertDatabaseHas('logements', [
            'categorie_id' => $categorie->id,
            'enseignant' => 0,
            'type_enseignant' => 'bureau',
            'actif' => 0,
        ]);

        $this->assertSame(2, Logement::count());
    }
}
