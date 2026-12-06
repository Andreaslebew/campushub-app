<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tindakan_moderasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('post_id')->nullable()->constrained('posts')->nullOnDelete();
            $table->string('jenis', 20);
            $table->string('alasan', 500);
            $table->string('status', 20)->default('berlaku');
            $table->text('banding_isi')->nullable();
            $table->string('banding_status', 20)->nullable();
            $table->timestamp('banding_pada')->nullable();
            $table->timestamp('diputuskan_pada')->nullable();
            $table->string('catatan_admin', 500)->nullable();
            $table->timestamps();
        });

        Schema::create('notifikasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('tipe', 20);
            $table->text('pesan');
            $table->foreignId('post_id')->nullable()->constrained('posts')->nullOnDelete();
            $table->foreignId('tindakan_moderasi_id')->nullable()->constrained('tindakan_moderasi')->cascadeOnDelete();
            $table->timestamp('dibaca_pada')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'dibaca_pada']);
        });

        Schema::create('komentar_posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('post_id')->constrained('posts')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->text('isi')->nullable();
            $table->string('foto')->nullable();
            $table->string('video')->nullable();
            $table->string('lokasi')->nullable();
            $table->string('lokasi_nama')->nullable();
            $table->timestamps();
        });

        Schema::table('posts', function (Blueprint $table) {
            $table->softDeletes();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['tindakan_dijadwalkan', 'tindakan_pada']);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('tindakan_dijadwalkan', 20)->nullable()->after('status_akun');
            $table->timestamp('tindakan_pada')->nullable()->after('tindakan_dijadwalkan');
        });

        Schema::table('posts', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });

        Schema::dropIfExists('komentar_posts');
        Schema::dropIfExists('notifikasi');
        Schema::dropIfExists('tindakan_moderasi');
    }
};