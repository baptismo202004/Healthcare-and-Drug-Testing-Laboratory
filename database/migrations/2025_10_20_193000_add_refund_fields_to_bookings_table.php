<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            if (!Schema::hasColumn('bookings', 'refund_reference')) {
                $table->string('refund_reference', 255)->nullable()->after('refund_status');
            }
            if (!Schema::hasColumn('bookings', 'refunded_at')) {
                $table->dateTime('refunded_at')->nullable()->after('refund_reference');
            }
            if (!Schema::hasColumn('bookings', 'refunded_by')) {
                $table->foreignId('refunded_by')->nullable()->constrained('users')->nullOnDelete()->after('refunded_at');
            }
            
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            if (Schema::hasColumn('bookings', 'refund_notes')) $table->dropColumn('refund_notes');
            if (Schema::hasColumn('bookings', 'refunded_by')) $table->dropConstrainedForeignId('refunded_by');
            if (Schema::hasColumn('bookings', 'refunded_at')) $table->dropColumn('refunded_at');
            if (Schema::hasColumn('bookings', 'refund_reference')) $table->dropColumn('refund_reference');
        });
    }
};
