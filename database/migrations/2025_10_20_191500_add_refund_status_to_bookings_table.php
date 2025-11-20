<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            if (!Schema::hasColumn('bookings', 'refund_status')) {
                $table->string('refund_status', 32)->nullable()->after('payment_status');
                $table->index('refund_status');
            }
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            if (Schema::hasColumn('bookings', 'refund_status')) {
                $table->dropIndex(['refund_status']);
                $table->dropColumn('refund_status');
            }
        });
    }
};
