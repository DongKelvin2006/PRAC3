<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('matchs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('team_1')->references('id')->on('teams');
            $table->foreignId('team_2')->references('id')->on('teams');
            $table->datetime("scheduled_time");
            $table->integer("score_1");
            $table->integer("score_2");
            $table->foreignId('field_id')->references('id')->on('fields');
            $table->foreignId('referee_id')->references('id')->on('referees');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('match');
    }
};
