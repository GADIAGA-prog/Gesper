<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('logements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('categorie_id')->constrained('categories')->restrictOnDelete();
            $table->boolean('enseignant')->default(false);
            $table->enum('type_enseignant', ['classe', 'bureau'])->default('bureau');
            $table->float('montant_logement')->default(0);
            $table->boolean('actif')->default(true);
            $table->timestamps();

            $table->unique(
                ['categorie_id', 'enseignant', 'type_enseignant'],
                'uq_logements_categorie_enseignant_type'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('logements');
    }
};
