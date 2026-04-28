<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('niveau3', function (Blueprint $table) {
            $table->foreignId('localite_id')->nullable()->after('niveau2_id')->constrained('localites')->nullOnDelete();
        });

        Schema::table('agents', function (Blueprint $table) {
            $table->foreignId('niveau3_id')->nullable()->after('structure_id')->constrained('niveau3')->nullOnDelete();
        });

        $ouagadougou = DB::table('localites')->where('libelle', 'Ouagadougou')->first();

        $agents = DB::table('agents')
            ->leftJoin('niveau4', 'niveau4.id', '=', 'agents.niveau4_id')
            ->leftJoin('niveau3', 'niveau3.id', '=', 'niveau4.niveau3_id')
            ->leftJoin('localites as n4_localites', 'n4_localites.id', '=', 'niveau4.localite_id')
            ->select([
                'agents.id',
                'niveau4.niveau3_id as resolved_niveau3_id',
                'niveau3.code as niveau3_code',
                'niveau4.localite_id as niveau4_localite_id',
                'n4_localites.libelle as niveau4_localite_libelle',
            ])
            ->whereNotNull('agents.niveau4_id')
            ->get();

        foreach ($agents as $agent) {
            $localiteId = $agent->niveau4_localite_id;
            $localiteLibelle = $agent->niveau4_localite_libelle;

            if ($agent->niveau3_code !== null && strncmp(strtoupper($agent->niveau3_code), 'BF', 2) !== 0 && $ouagadougou) {
                $localiteId = $ouagadougou->id;
                $localiteLibelle = $ouagadougou->libelle;
            }

            DB::table('agents')
                ->where('id', $agent->id)
                ->update([
                    'niveau3_id' => $agent->resolved_niveau3_id,
                    'localite_id' => $localiteId,
                    'localite' => $localiteLibelle,
                ]);
        }
    }

    public function down(): void
    {
        Schema::table('agents', function (Blueprint $table) {
            $table->dropConstrainedForeignId('niveau3_id');
        });

        Schema::table('niveau3', function (Blueprint $table) {
            $table->dropConstrainedForeignId('localite_id');
        });
    }
};
