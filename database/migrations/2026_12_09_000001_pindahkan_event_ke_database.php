<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('penulis');
            $table->string('penyelenggara', 100);
            $table->string('kampus')->nullable();
            $table->string('kota')->nullable();
            $table->string('kategori', 50);
            $table->enum('scope', ['Umum', 'Kampus'])->default('Umum');
            $table->string('judul', 150);
            $table->date('tanggal');
            $table->date('tanggal_selesai')->nullable();
            $table->string('waktu', 100);
            $table->string('lokasi', 255)->nullable();
            $table->string('lokasi_url', 500)->nullable();
            $table->string('biaya', 50);
            $table->string('deskripsi', 1000);
            $table->string('foto')->nullable();
            $table->string('video')->nullable();
            $table->string('status', 20)->default('Dibuka');
            $table->unsignedInteger('suka')->default(0);
            $table->unsignedInteger('komentar')->default(0);
            $table->timestamps();
        });

        Schema::create('event_likes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('event_id')->constrained('events')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['user_id', 'event_id']);
        });

        Schema::create('komentar_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained('events')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('induk_id')->nullable()->constrained('komentar_events')->cascadeOnDelete();
            $table->string('isi', 500)->nullable();
            $table->string('foto')->nullable();
            $table->string('video')->nullable();
            $table->string('lokasi', 500)->nullable();
            $table->string('lokasi_nama', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('komentar_events');
        Schema::dropIfExists('event_likes');
        Schema::dropIfExists('events');
    }
};
