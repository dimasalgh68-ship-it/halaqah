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
        Schema::create('surahs', function (Blueprint $table) {
            $table->id();
            $table->integer('number')->unique(); // 1-114
            $table->string('name_arabic');
            $table->string('name_latin');
            $table->string('name_translation');
            $table->integer('ayat_count');
            $table->string('revelation_place'); // Makkah or Madinah
            $table->foreignId('juz_id')->nullable()->constrained('juz')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('surahs');
    }
};
