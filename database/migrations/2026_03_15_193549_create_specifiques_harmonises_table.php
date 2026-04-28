<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('specifiques_harmonises', function (Blueprint $table) {
            $table->id();
            $table->string('emploi_code', 50);
            $table->string('zone_code', 50);
            $table->float('montant_specifique_harmonise')->default(0);
            $table->boolean('actif')->default(true);
            $table->timestamps();

            $table->unique(
                ['emploi_code', 'zone_code'],
                'uq_specifiques_harmonises_emploi_zone'
            );

            $table->foreign('emploi_code')
                ->references('code')
                ->on('emplois')
                ->restrictOnDelete();

            $table->foreign('zone_code')
                ->references('code')
                ->on('zones')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('specifiques_harmonises');
    }
};
