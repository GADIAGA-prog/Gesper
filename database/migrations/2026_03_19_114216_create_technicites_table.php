<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('technicites', function (Blueprint $table) {
            $table->id();
            $table->string('echelle_code', 50)->unique();
            $table->float('montant_technicite')->default(0);
            $table->boolean('actif')->default(true);
            $table->timestamps();

            $table->foreign('echelle_code')
                ->references('code')
                ->on('echelles')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('technicites');
    }
};
