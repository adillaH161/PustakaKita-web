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
        if (!Schema::hasTable('buku')) {
            Schema::create('buku', function (Blueprint $table) {
                $table->id();
                $table->foreignId('kategori_id')->constrained('kategori')->onDelete('cascade');
                $table->string('judul');
                $table->string('pengarang');
                $table->text('deskripsi')->nullable();
                $table->year('tahun_terbit')->nullable();
                $table->string('file_pdf')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('buku');
    }
};
