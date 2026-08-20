public function up(): void
{
    Schema::table('premium_boosts', function (Blueprint $table) {
        $table->string('geniuspay_reference')->nullable()->after('reference');
    });
}

public function down(): void
{
    Schema::table('premium_boosts', function (Blueprint $table) {
        $table->dropColumn('geniuspay_reference');
    });
}