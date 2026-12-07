<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('komentar_posts', function (Blueprint $table) {
            $table->softDeletes();
        });

        Schema::table('tindakan_moderasi', function (Blueprint $table) {
            $table->foreignId('komentar_id')->nullable()->after('post_id')
                ->constrained('komentar_posts')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('tindakan_moderasi', function (Blueprint $table) {
            $table->dropConstrainedForeignId('komentar_id');
        });

        Schema::table('komentar_posts', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
    }
};