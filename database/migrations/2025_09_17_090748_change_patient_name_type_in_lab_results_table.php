<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('lab_results', function (Blueprint $table) {
            $table->string('patient_name')->change(); // change BIGINT to VARCHAR
        });
    }

    public function down()
    {
        Schema::table('lab_results', function (Blueprint $table) {
            $table->bigInteger('patient_name')->change(); // revert to BIGINT
        });
    }
};
