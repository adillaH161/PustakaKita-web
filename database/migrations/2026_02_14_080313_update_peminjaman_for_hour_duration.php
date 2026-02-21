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
        Schema::table('peminjaman', function (Blueprint $table) {
            // Add durasi_jam column to store duration in hours (minimum 3 hours)
            // This stores the requested loan duration in hours
            $table->integer('durasi_jam')->default(72)->comment('Durasi peminjaman dalam jam, minimal 3 jam');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('peminjaman', function (Blueprint $table) {
            $table->dropColumn('durasi_jam');
        });
    }
};
