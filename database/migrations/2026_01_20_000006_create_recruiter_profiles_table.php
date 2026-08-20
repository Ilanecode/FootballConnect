<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Profil recruteur : clubs professionnels OU fédérations.
     * Accès soumis à validation (preuve d'appartenance).
     */
    public function up(): void
    {
        Schema::create('recruiter_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            $table->string('club_or_federation');
            $table->string('role_in_club'); // ex: Scout, Directeur Sportif, Sélectionneur
            $table->string('country');
            $table->text('bio')->nullable();
            $table->string('avatar')->nullable();

            // Preuve d'appartenance (document justificatif)
            $table->string('proof_document');
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->text('rejection_reason')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recruiter_profiles');
    }
};
