<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('absensis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('jadwal_id')->constrained('jadwals')->cascadeOnDelete();
            $table->date('tanggal');
            $table->string('foto_path');
            $table->text('catatan')->nullable();
            $table->enum('status', ['hadir'])->default('hadir');
            $table->timestamps();
        
            // Satu anggota hanya 1 absensi per jadwal
            $table->unique(['user_id', 'jadwal_id']);
        });
    }

    public function down(): void {
        Schema::dropIfExists('absensis');
    }
};