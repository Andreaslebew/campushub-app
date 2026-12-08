<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Penanda data hasil seeder, supaya bisa dihapus tanpa menyentuh data asli
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('dari_seed')->default(false);
        });

        Schema::table('posts', function (Blueprint $table) {
            $table->boolean('dari_seed')->default(false);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('dari_seed');
        });

        Schema::table('posts', function (Blueprint $table) {
            $table->dropColumn('dari_seed');
        });
    }
};
