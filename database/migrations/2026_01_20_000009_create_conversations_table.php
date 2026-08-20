<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Une conversation = un fil de discussion entre un joueur et un recruteur.
     * Le tri se fait sur "updated_at" (touch() appelé à chaque nouveau message).
     */
    public function up(): void
    {
        Schema::create('conversations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('player_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('recruiter_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['player_id', 'recruiter_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('conversations');
    }
};
