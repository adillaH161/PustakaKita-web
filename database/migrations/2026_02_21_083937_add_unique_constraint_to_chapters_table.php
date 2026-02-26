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
        Schema::table('chapters', function (Blueprint $table) {
            // Add unique constraint on top of existing index
            // The regular index will be converted to unique
            $table->unique(['buku_id', 'page_number'], 'chapters_buku_id_page_number_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('chapters', function (Blueprint $table) {
            // Drop unique constraint if needed
            $table->dropUnique('chapters_buku_id_page_number_unique');
        });
    }
};
