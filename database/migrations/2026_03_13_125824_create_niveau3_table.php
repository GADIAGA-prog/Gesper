<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('niveau3', function (Blueprint $table) {
            $table->id();
            $table->foreignId('niveau2_id')->constrained('niveau2')->restrictOnDelete();
            $table->string('code', 50);
            $table->string('libelle', 255);
            $table->boolean('actif')->default(true);
            $table->timestamps();

            $table->unique(['niveau2_id', 'code'], 'uq_niveau3_niveau2_code');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('niveau3');
    }
};