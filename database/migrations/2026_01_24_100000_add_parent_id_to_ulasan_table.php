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
        if (Schema::hasTable('ulasan') && !Schema::hasColumn('ulasan', 'parent_id')) {
            Schema::table('ulasan', function (Blueprint $table) {
                $table->foreignId('parent_id')->nullable()->constrained('ulasan')->onDelete('cascade');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('ulasan') && Schema::hasColumn('ulasan', 'parent_id')) {
            Schema::table('ulasan', function (Blueprint $table) {
                $table->dropForeign(['parent_id']);
                $table->dropColumn('parent_id');
            });
        }
    }
};
