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
        Schema::table('player_profiles', function (Blueprint $table) {
            $table->string('phone')->nullable()->after('nationality');
            $table->integer('current_club_matches')->default(0)->after('current_level');
            $table->integer('current_club_goals')->default(0)->after('current_club_matches');
            $table->integer('current_club_assists')->default(0)->after('current_club_goals');
            $table->json('behavioral_qualities')->nullable()->after('technical_qualities');
        });

        Schema::table('club_histories', function (Blueprint $table) {
            $table->integer('matches_played')->default(0)->after('is_current');
            $table->integer('goals')->default(0)->after('matches_played');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('player_profiles', function (Blueprint $table) {
            $table->dropColumn([
                'phone',
                'current_club_matches',
                'current_club_goals',
                'current_club_assists',
                'behavioral_qualities'
            ]);
        });

        Schema::table('club_histories', function (Blueprint $table) {
            $table->dropColumn([
                'matches_played',
                'goals'
            ]);
        });
    }
};
