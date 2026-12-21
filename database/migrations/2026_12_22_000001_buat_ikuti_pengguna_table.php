<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ikuti_pengguna', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengikut_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('diikuti_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['pengikut_id', 'diikuti_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ikuti_pengguna');
    }
};
