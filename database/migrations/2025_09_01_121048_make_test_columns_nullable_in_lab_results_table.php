<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up()
{
    \Illuminate\Support\Facades\Schema::table('lab_results', function ($table) {
        $table->string('test_name')->nullable()->change();
        $table->date('test_date')->nullable()->change();
    });
}

public function down()
{
    \Illuminate\Support\Facades\Schema::table('lab_results', function ($table) {
        $table->string('test_name')->nullable(false)->change();
        $table->date('test_date')->nullable(false)->change();
    });
}
};
