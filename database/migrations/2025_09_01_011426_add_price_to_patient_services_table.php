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
        Schema::table('patient_services', function (Blueprint $table) {
            // Add price column safely, no dependency on missing columns
            $table->decimal('price', 8, 2)->nullable()->after('service_id');
            // If you're not sure about column order, just remove ->after('service_id')
            // $table->decimal('price', 8, 2)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('patient_services', function (Blueprint $table) {
            $table->dropColumn('price');
        });
    }
};
