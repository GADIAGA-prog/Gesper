<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();

        DB::table('type_enseignements')->upsert([
            [
                'code' => 'EFPT',
                'libelle' => 'EFPT',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'code' => 'EG',
                'libelle' => 'EG',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ], ['code'], ['libelle', 'updated_at']);
    }

    public function down(): void
    {
        DB::table('type_enseignements')
            ->whereIn('code', ['EFPT', 'EG'])
            ->delete();
    }
};
