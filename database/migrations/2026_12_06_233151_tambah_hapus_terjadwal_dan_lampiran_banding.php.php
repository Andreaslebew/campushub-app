<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tindakan_moderasi', function (Blueprint $table) {
            $table->timestamp('hapus_pada')->nullable()->after('status');
        });

        Schema::create('banding_lampiran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tindakan_moderasi_id')->constrained('tindakan_moderasi')->cascadeOnDelete();
            $table->string('nama_asli', 255);
            $table->string('path');
            $table->unsignedBigInteger('ukuran');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('banding_lampiran');

        Schema::table('tindakan_moderasi', function (Blueprint $table) {
            $table->dropColumn('hapus_pada');
        });
    }
};