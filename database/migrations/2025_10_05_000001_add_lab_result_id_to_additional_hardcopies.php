<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('additional_hardcopies', function (Blueprint $table) {
            if (!Schema::hasColumn('additional_hardcopies', 'lab_result_id')) {
                $table->unsignedBigInteger('lab_result_id')->nullable()->after('patient_id');
                // If lab_results has an id primary key
                $table->foreign('lab_result_id')->references('id')->on('lab_results')->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('additional_hardcopies', function (Blueprint $table) {
            if (Schema::hasColumn('additional_hardcopies', 'lab_result_id')) {
                $table->dropForeign(['lab_result_id']);
                $table->dropColumn('lab_result_id');
            }
        });
    }
};
