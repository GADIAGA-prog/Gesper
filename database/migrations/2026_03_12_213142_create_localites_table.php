<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('localites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('zone_id')->constrained('zones')->cascadeOnDelete();
            $table->string('code', 50);
            $table->string('libelle', 255);
            $table->boolean('actif')->default(true);
            $table->timestamps();

            $table->unique(['zone_id', 'code'], 'uq_localites_zone_code');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('localites');
    }
};