<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ces champs sont désormais optionnels à la création du profil,
     * car ils sont remplis par le joueur juste après son inscription
     * (page "Compléter mon profil"), et non au moment du formulaire
     * d'inscription lui-même.
     */
    public function up(): void
    {
        Schema::table('player_profiles', function (Blueprint $table) {
            $table->date('date_of_birth')->nullable()->change();
            $table->string('nationality')->nullable()->change();
            $table->string('position_main')->nullable()->change();
            $table->enum('strong_foot', ['Droit', 'Gauche', 'Les deux'])->nullable()->change();
            $table->decimal('height', 5, 2)->nullable()->change();
            $table->decimal('weight', 5, 2)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('player_profiles', function (Blueprint $table) {
            $table->date('date_of_birth')->nullable(false)->change();
            $table->string('nationality')->nullable(false)->change();
            $table->string('position_main')->nullable(false)->change();
            $table->enum('strong_foot', ['Droit', 'Gauche', 'Les deux'])->nullable(false)->change();
            $table->decimal('height', 5, 2)->nullable(false)->change();
            $table->decimal('weight', 5, 2)->nullable(false)->change();
        });
    }
};