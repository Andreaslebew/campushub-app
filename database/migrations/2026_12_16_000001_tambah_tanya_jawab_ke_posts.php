<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            // 'diskusi' (bawaan) atau 'pertanyaan'. Hanya pertanyaan yang bisa punya jawaban terbantu.
            $table->string('jenis', 15)->default('diskusi')->after('scope');
            $table->string('topik', 30)->nullable()->after('jenis');
            $table->unsignedBigInteger('jawaban_terbaik_id')->nullable()->after('topik');

            $table->index('topik');
            $table->index(['jenis', 'jawaban_terbaik_id']);
        });
    }

    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->dropIndex(['topik']);
            $table->dropIndex(['jenis', 'jawaban_terbaik_id']);
            $table->dropColumn(['jenis', 'topik', 'jawaban_terbaik_id']);
        });
    }
};
