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
        Schema::table('memorizations', function (Blueprint $table) {
            // Add new fields
            $table->foreignId('surah_id')->nullable()->after('student_id')->constrained('surahs')->onDelete('set null');
            $table->foreignId('juz_id')->nullable()->after('surah_id')->constrained('juz')->onDelete('set null');
            $table->enum('nilai', ['Lancar', 'Kurang Lancar', 'Perlu Pengulangan'])->nullable()->after('jenis');
            $table->text('catatan_ustadz')->nullable()->after('keterangan');
            $table->integer('ayat_count')->nullable()->after('ayat_akhir'); // calculated field
            $table->foreignId('ustadz_id')->nullable()->after('student_id')->constrained('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('memorizations', function (Blueprint $table) {
            $table->dropForeign(['surah_id']);
            $table->dropForeign(['juz_id']);
            $table->dropForeign(['ustadz_id']);
            $table->dropColumn(['surah_id', 'juz_id', 'nilai', 'catatan_ustadz', 'ayat_count', 'ustadz_id']);
        });
    }
};
