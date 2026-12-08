<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('komentar_posts', function (Blueprint $table) {
            $table->foreignId('induk_id')->nullable()->after('post_id')
                ->constrained('komentar_posts')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('komentar_posts', function (Blueprint $table) {
            $table->dropConstrainedForeignId('induk_id');
        });
    }
};
