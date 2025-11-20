<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lab_result_downloads', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('patient_id');
            $table->unsignedBigInteger('lab_result_id');
            $table->timestamp('downloaded_at')->useCurrent();

            $table->unique(['patient_id', 'lab_result_id']);
            $table->foreign('patient_id')->references('id')->on('patients')->onDelete('cascade');
            $table->foreign('lab_result_id')->references('id')->on('lab_results')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lab_result_downloads');
    }
};
