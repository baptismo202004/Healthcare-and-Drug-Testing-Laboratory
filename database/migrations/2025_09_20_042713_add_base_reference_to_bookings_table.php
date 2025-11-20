<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            if (!Schema::hasColumn('bookings', 'base_reference')) {
                $table->string('base_reference', 64)->nullable()->after('payment_method');
                $table->index('base_reference');
            }
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            if (Schema::hasColumn('bookings', 'base_reference')) {
                $table->dropIndex(['base_reference']);
                $table->dropColumn('base_reference');
            }
        });
    }
};
