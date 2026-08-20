<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Vidéos d'exploits/entraînements du joueur (upload ou lien YouTube).
     * Table dédiée (remplace media_items pour le type "video").
     */
    public function up(): void
    {
        Schema::create('videos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('player_profile_id')->constrained()->cascadeOnDelete();

            $table->string('title');
            $table->text('description')->nullable();

            $table->enum('video_type', ['upload', 'youtube']);
            $table->string('video_path')->nullable();   // si upload (stockage cloud)
            $table->string('youtube_url')->nullable();  // si lien YouTube
            $table->string('thumbnail')->nullable();

            $table->enum('category', [
                'Match', 'Entrainement', 'Compilation', 'But', 'Passe décisive', 'Défense', 'Autre',
            ]);

            // Modération back-office
            $table->boolean('is_approved')->default(false);

            $table->unsignedBigInteger('views_count')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('videos');
    }
};
