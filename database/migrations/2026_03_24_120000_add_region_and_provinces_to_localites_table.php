<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('localites', function (Blueprint $table) {
            $table->string('region', 255)->nullable()->after('libelle');
            $table->string('provinces', 255)->nullable()->after('region');
        });
    }

    public function down(): void
    {
        Schema::table('localites', function (Blueprint $table) {
            $table->dropColumn(['region', 'provinces']);
        });
    }
};
