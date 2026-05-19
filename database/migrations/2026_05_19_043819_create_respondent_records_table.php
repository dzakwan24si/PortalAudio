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
        $table->enum('kondisi', ['lelah', 'tidak_lelah']);
        $table->string('file_audio'); // Menyimpan nama file/path audio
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
