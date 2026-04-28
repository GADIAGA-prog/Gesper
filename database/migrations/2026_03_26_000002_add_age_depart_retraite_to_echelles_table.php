<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('echelles', function (Blueprint $table) {
            $table->unsignedTinyInteger('age_depart_retraite')->nullable()->after('libelle');
        });
    }

    public function down(): void
    {
        Schema::table('echelles', function (Blueprint $table) {
            $table->dropColumn('age_depart_retraite');
        });
    }
};
