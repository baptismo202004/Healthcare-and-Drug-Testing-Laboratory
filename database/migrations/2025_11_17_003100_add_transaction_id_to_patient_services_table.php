<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('patient_services', 'transaction_id')) {
            Schema::table('patient_services', function (Blueprint $table) {
                $table->foreignId('transaction_id')
                    ->nullable()
                    ->constrained('transactions')
                    ->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('patient_services', 'transaction_id')) {
            Schema::table('patient_services', function (Blueprint $table) {
                try {
                    $table->dropForeign(['transaction_id']);
                } catch (\Throwable $e) { /* ignore if missing */ }
                $table->dropColumn('transaction_id');
            });
        }
    }
};
