<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('ulasan')) {
            Schema::create('ulasan', function (Blueprint $table) {
                $table->id();
                $table->foreignId('buku_id')->constrained('buku')->onDelete('cascade');
                $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
                $table->integer('rating')->between(1, 5);
                $table->text('teks');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('like_ulasan')) {
            Schema::create('like_ulasan', function (Blueprint $table) {
                $table->id();
                $table->foreignId('ulasan_id')->constrained('ulasan')->onDelete('cascade');
                $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
                $table->unique(['ulasan_id', 'user_id']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('like_ulasan');
        Schema::dropIfExists('ulasan');
    }
};
