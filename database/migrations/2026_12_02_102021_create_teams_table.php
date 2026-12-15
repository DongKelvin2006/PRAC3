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
        if (Schema::hasTable('teams')) {
            return;
        }

        Schema::create('teams', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->integer('team_points')->default(0);
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        $hasLegacyTeamsMigration = DB::table('migrations')
            ->where('migration', '2026_12_05_102141_create_teams_table')
            ->exists();

        if (! $hasLegacyTeamsMigration) {
            Schema::dropIfExists('teams');
        }
    }
};
