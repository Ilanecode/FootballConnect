<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Historique des paiements "Visibilité Premium" (350 FCFA / 7 jours).
     * Remplace la table boosts.
     */
    public function up(): void
    {
        Schema::create('premium_boosts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('player_profile_id')->constrained()->cascadeOnDelete();

            $table->unsignedInteger('amount')->default(350);
            $table->string('currency')->default('FCFA');
            $table->string('reference')->unique();
            $table->enum('status', ['pending', 'paid', 'failed'])->default('pending');
            $table->unsignedInteger('duration_days')->default(7);
            $table->timestamp('paid_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('premium_boosts');
    }
};
