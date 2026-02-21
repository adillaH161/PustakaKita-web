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
        if (Schema::hasTable('peminjaman')) {
            Schema::table('peminjaman', function (Blueprint $table) {
                // Add denda if it doesn't exist
                if (!Schema::hasColumn('peminjaman', 'denda')) {
                    $table->decimal('denda', 10, 2)->default(0)->after('status');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('peminjaman')) {
            Schema::table('peminjaman', function (Blueprint $table) {
                if (Schema::hasColumn('peminjaman', 'denda')) {
                    $table->dropColumn('denda');
                }
            });
        }
    }
};
