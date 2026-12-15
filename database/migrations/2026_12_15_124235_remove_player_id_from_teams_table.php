<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasColumn('teams', 'player_id')) {
            return;
        }

        Schema::table('teams', function (Blueprint $table) {
            $table->dropForeign('teams_player_id_foreign');
            $table->dropColumn('player_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $hasLegacyTeamsMigration = DB::table('migrations')
            ->where('migration', '2026_12_05_102141_create_teams_table')
            ->exists();

        if (! $hasLegacyTeamsMigration || Schema::hasColumn('teams', 'player_id')) {
            return;
        }

        Schema::table('teams', function (Blueprint $table) {
            $table->foreignId('player_id')->nullable()->constrained('players');
        });
    }
};
