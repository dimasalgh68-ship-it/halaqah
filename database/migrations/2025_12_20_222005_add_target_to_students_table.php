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
        Schema::table('students', function (Blueprint $table) {
            $table->decimal('target_juz', 4, 2)->nullable()->after('halaqah_id');
            $table->date('last_setoran_date')->nullable()->after('target_juz');
            $table->integer('total_ayat_memorized')->default(0)->after('last_setoran_date');
            $table->decimal('total_juz_completed', 4, 2)->default(0)->after('total_ayat_memorized');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropColumn(['target_juz', 'last_setoran_date', 'total_ayat_memorized', 'total_juz_completed']);
        });
    }
};
