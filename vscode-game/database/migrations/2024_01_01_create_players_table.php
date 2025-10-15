<?php
// database/migrations/2024_01_01_create_players_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('players', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('element', ['fogo', 'agua', 'terra', 'ar']);
            $table->enum('class', ['espadachim', 'mago', 'arqueiro', 'defensor']);
            $table->string('appearance');
            $table->integer('current_phase')->default(1);
            $table->json('completed_phases')->nullable();
            $table->string('final_choice')->nullable();
            $table->integer('score')->default(0);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('players');
    }
};