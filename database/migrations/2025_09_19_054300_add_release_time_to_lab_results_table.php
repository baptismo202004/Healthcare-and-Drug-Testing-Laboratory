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
        Schema::table('lab_results', function (Blueprint $table) {
            // Add nullable DATE and TIME columns for release scheduling
            if (!Schema::hasColumn('lab_results', 'release_date')) {
                $table->date('release_date')->nullable();
            }
            if (!Schema::hasColumn('lab_results', 'release_time')) {
                $table->time('release_time')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('lab_results', function (Blueprint $table) {
            $drops = [];
            if (Schema::hasColumn('lab_results', 'release_time')) { $drops[] = 'release_time'; }
            if (Schema::hasColumn('lab_results', 'release_date')) { $drops[] = 'release_date'; }
            if (!empty($drops)) {
                $table->dropColumn($drops);
            }
        });
    }
};
