<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('agents', function (Blueprint $table) {
            $table->id();
            $table->string('matricule')->unique();
            $table->string('cle')->nullable();
            $table->string('nom');
            $table->string('prenoms');
            $table->enum('sexe', ['M', 'F']);
            $table->date('date_naissance')->nullable();
            $table->date('date_integration')->nullable();
            $table->date('date_effet_emploi')->nullable();
            $table->string('statut', 50)->nullable();

            $table->foreignId('emploi_id')->nullable()->constrained('emplois')->nullOnDelete();
            $table->foreignId('fonction_id')->nullable()->constrained('fonctions')->nullOnDelete();
            $table->foreignId('indice_id')->nullable()->constrained('indices')->nullOnDelete();
            $table->foreignId('position_id')->nullable()->constrained('positions_administratives')->nullOnDelete();
            $table->foreignId('structure_id')->nullable()->constrained('structures')->nullOnDelete();
            $table->foreignId('niveau4_id')->nullable()->constrained('niveau4')->nullOnDelete();
            $table->foreignId('localite_id')->nullable()->constrained('localites')->nullOnDelete();
            $table->foreignId('type_enseignement_id')->nullable()->constrained('type_enseignements')->nullOnDelete();
            $table->foreignId('specialite_id')->nullable()->constrained('specialites')->nullOnDelete();

            $table->unsignedInteger('nb_enfants')->default(0);
            $table->boolean('en_classe')->default(false);
            $table->decimal('allocation_familiale', 12, 2)->default(0);
            $table->decimal('exploitation_reseau', 12, 2)->default(0);
            $table->decimal('volume_horaire_du', 8, 2)->nullable();
            $table->decimal('volume_horaire_assure', 8, 2)->nullable();
            $table->string('distinction_honorifique')->nullable();
            $table->string('contact')->nullable();
            $table->string('localite')->nullable();
            $table->date('date_retraite')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('agents');
    }
};
