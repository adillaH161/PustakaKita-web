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
                // Add tanggal_kembali_aktual if it doesn't exist
                if (!Schema::hasColumn('peminjaman', 'tanggal_kembali_aktual')) {
                    $table->date('tanggal_kembali_aktual')->nullable();
                }
                
                // Add catatan_admin if it doesn't exist
                if (!Schema::hasColumn('peminjaman', 'catatan_admin')) {
                    $table->text('catatan_admin')->nullable();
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
                if (Schema::hasColumn('peminjaman', 'tanggal_kembali_aktual')) {
                    $table->dropColumn('tanggal_kembali_aktual');
                }
                
                if (Schema::hasColumn('peminjaman', 'catatan_admin')) {
                    $table->dropColumn('catatan_admin');
                }
            });
        }
    }
};
