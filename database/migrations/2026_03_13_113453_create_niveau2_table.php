<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('niveau2', function (Blueprint $table) {
            $table->id();
            $table->foreignId('niveau1_id')->constrained('groupage_niveau1')->restrictOnDelete();
            $table->string('code', 50);
            $table->string('libelle', 255);
            $table->boolean('actif')->default(true);
            $table->timestamps();

            $table->unique(['niveau1_id', 'code'], 'uq_niveau2_niveau1_code');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('niveau2');
    }
};