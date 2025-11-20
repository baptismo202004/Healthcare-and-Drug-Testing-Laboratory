<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        $foreignKeyName = 'lab_results_user_id_foreign';
        // Check if the FK exists in the current database
        $exists = DB::select(
            "SELECT CONSTRAINT_NAME FROM information_schema.REFERENTIAL_CONSTRAINTS WHERE CONSTRAINT_SCHEMA = DATABASE() AND CONSTRAINT_NAME = ?",
            [$foreignKeyName]
        );

        if (!empty($exists)) {
            Schema::table('lab_results', function (Blueprint $table) use ($foreignKeyName) {
                $table->dropForeign($foreignKeyName);
            });
        }
    }

    public function down()
    {
        // No-op: We intentionally do not re-create a foreign key here because
        // the schema has been refactored to use patient_name (string) instead of user_id (FK).
    }
};
