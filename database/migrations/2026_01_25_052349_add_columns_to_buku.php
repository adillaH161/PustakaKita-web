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
        Schema::table('buku', function (Blueprint $table) {
            if (!Schema::hasColumn('buku', 'penerbit')) {
                $table->string('penerbit')->nullable()->after('pengarang');
            }
            if (!Schema::hasColumn('buku', 'stok')) {
                $table->integer('stok')->default(0)->after('tahun_terbit');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('buku', function (Blueprint $table) {
            if (Schema::hasColumn('buku', 'penerbit')) {
                $table->dropColumn('penerbit');
            }
            if (Schema::hasColumn('buku', 'stok')) {
                $table->dropColumn('stok');
            }
        });
    }
};
