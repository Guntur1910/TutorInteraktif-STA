<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('mahasiswa');
        });

        Schema::create('materials', function (Blueprint $table) {
            $table->id();
            $table->string('title', 120);
            $table->string('topic', 60);
            $table->string('keywords')->nullable();
            $table->string('action', 40)->default('EXPLAIN_CONCEPT');
            $table->text('content');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('materials');
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};