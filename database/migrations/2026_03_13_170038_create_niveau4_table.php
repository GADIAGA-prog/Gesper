<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('niveau4', function (Blueprint $table) {
            $table->id();
            $table->foreignId('niveau3_id')->constrained('niveau3')->restrictOnDelete();
            $table->foreignId('action_id')->constrained('actions')->restrictOnDelete();
            $table->foreignId('localite_id')->constrained('localites')->restrictOnDelete();
            $table->string('code', 50);
            $table->string('libelle', 255);
            $table->boolean('actif')->default(true);
            $table->timestamps();

            $table->unique(
                ['niveau3_id', 'action_id', 'localite_id', 'code'],
                'uq_niveau4_n3_action_localite_code'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('niveau4');
    }
};