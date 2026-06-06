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
        Schema::create('respondent_records', function (Blueprint $table) {
            $table->id();
            $table->string('nama_responden');
            $table->string('pekerjaan');
            $table->enum('waktu_rekam', ['pagi', 'siang', 'sore']);
            $table->integer('skor_fatigue');
            $table->enum('label_fatigue', ['low', 'medium', 'high']);
            $table->string('file_audio');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('respondent_records');
    }
};
