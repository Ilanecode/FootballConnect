<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * CV sportif digital du joueur (schéma étendu).
     */
    public function up(): void
    {
        Schema::create('player_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            $table->date('date_of_birth');
            $table->string('nationality');
            $table->string('second_nationality')->nullable();

            $table->string('position_main');
            $table->string('position_secondary')->nullable();
            $table->enum('strong_foot', ['Droit', 'Gauche', 'Les deux']);

            $table->decimal('height', 5, 2); // en cm
            $table->decimal('weight', 5, 2); // en kg

            $table->text('bio')->nullable();
            $table->json('technical_qualities')->nullable(); // max 5 qualités choisies

            $table->string('city')->nullable();
            $table->string('country_of_residence')->nullable();
            $table->string('current_club')->nullable();
            $table->string('current_level')->nullable();
            $table->enum('availability', ['Immédiate', 'Sous 3 mois', 'Sous 6 mois', 'Non disponible'])->nullable();

            $table->string('youtube_link')->nullable();
            $table->string('instagram_link')->nullable();
            $table->string('avatar')->nullable();

            // Visibilité Premium (boost)
            $table->boolean('is_premium')->default(false);
            $table->timestamp('premium_expires_at')->nullable();

            // Compteur de vues (tableau de bord de visibilité)
            $table->unsignedBigInteger('profile_views')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('player_profiles');
    }
};
