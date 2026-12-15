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
        Schema::table('authors', function (Blueprint $table) {
        $table->timestamp('purged_at')->nullable();
        });

        Schema::table('entries', function (Blueprint $table) {
            $table->timestamp('purged_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('authors', fn (Blueprint $table) => $table->dropColumn('purged_at'));
        Schema::table('entries', fn (Blueprint $table) => $table->dropColumn('purged_at'));
    }
};