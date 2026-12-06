<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('notifikasi', function (Blueprint $table) {
            $table->foreignId('pelaku_id')->nullable()->after('user_id')->constrained('users')->nullOnDelete();
        });

        Schema::table('komentar_posts', function (Blueprint $table) {
            $table->timestamp('diedit_pada')->nullable()->after('isi');
        });
    }

    public function down(): void
    {
        Schema::table('notifikasi', function (Blueprint $table) {
            $table->dropConstrainedForeignId('pelaku_id');
        });

        Schema::table('komentar_posts', function (Blueprint $table) {
            $table->dropColumn('diedit_pada');
        });
    }
};