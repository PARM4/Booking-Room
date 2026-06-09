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
        Schema::create('jadwal_tetaps', function (Blueprint $table) {
            $table->id();   
            $table->string('name_room',50);
            $table->foreign('name_room')->references('name_room')->on('rooms')->onDelete('cascade');
            $table->string('kelas');
            $table->string('hari');
            $table->time('start_time');
            $table->time('end_time');
            $table->string('kode_matkul',20);
            $table->foreign('kode_matkul')->references('kode_matkul')->on('mata_kuliahs')->onDelete('cascade');
            $table->foreignId('dosen1_id')->constrained('dosens')->onDelete('cascade');
            $table->foreignId('dosen2_id')->nullable()->constrained('dosens')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jadwal_tetaps');
    }
};
