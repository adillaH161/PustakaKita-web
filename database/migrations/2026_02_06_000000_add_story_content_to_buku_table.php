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
            if (!Schema::hasColumn('buku', 'story_content')) {
                $table->longText('story_content')->nullable()->after('deskripsi');
            }
            if (!Schema::hasColumn('buku', 'story_pages')) {
                $table->integer('story_pages')->default(0)->after('story_content');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('buku', function (Blueprint $table) {
            if (Schema::hasColumn('buku', 'story_content')) {
                $table->dropColumn('story_content');
            }
            if (Schema::hasColumn('buku', 'story_pages')) {
                $table->dropColumn('story_pages');
            }
        });
    }
};
