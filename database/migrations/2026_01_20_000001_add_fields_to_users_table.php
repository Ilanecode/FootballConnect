<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Étend la table "users" par défaut de Laravel pour supporter
     * les 3 profils (joueur, recruteur, admin) + statut de modération.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['player', 'recruiter', 'admin'])
                ->default('player')
                ->after('email');

            // Vérification du compte recruteur (validation par un admin)
            $table->boolean('is_verified')->default(false)->after('role');

            // Modération : suspension temporaire / bannissement définitif
            $table->boolean('is_suspended')->default(false)->after('is_verified');
            $table->boolean('is_banned')->default(false)->after('is_suspended');

            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'is_verified', 'is_suspended', 'is_banned']);
            $table->dropSoftDeletes();
        });
    }
};
