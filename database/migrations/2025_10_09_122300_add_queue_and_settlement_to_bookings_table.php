<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            if (!Schema::hasColumn('bookings', 'queue_number')) {
                $table->unsignedInteger('queue_number')->nullable()->after('payment_status');
                $table->index(['booking_date', 'queue_number']);
            }
            if (!Schema::hasColumn('bookings', 'settled_at')) {
                $table->dateTime('settled_at')->nullable()->after('queue_number');
            }
            if (!Schema::hasColumn('bookings', 'settled_by')) {
                $table->foreignId('settled_by')->nullable()->constrained('users')->nullOnDelete()->after('settled_at');
            }
            if (!Schema::hasColumn('bookings', 'cashier_amount')) {
                $table->decimal('cashier_amount', 10, 2)->nullable()->after('settled_by');
            }
            // Ensure columns used by controllers exist (defensive)
            if (!Schema::hasColumn('bookings', 'patient_id') && Schema::hasColumn('bookings', 'user_id')) {
                // Keep both columns if existing DB relies on user_id; skip rename in migration to avoid cross-env breakage
                // New code uses patient_id; ensure it exists
                $table->unsignedBigInteger('patient_id')->nullable()->after('id');
                $table->index('patient_id');
            }
            if (!Schema::hasColumn('bookings', 'payment_method')) {
                $table->string('payment_method', 32)->nullable()->after('status');
            }
            if (!Schema::hasColumn('bookings', 'reference_number')) {
                $table->string('reference_number', 128)->nullable()->after('base_reference');
                $table->index('reference_number');
            }
            if (!Schema::hasColumn('bookings', 'base_reference')) {
                $table->string('base_reference', 64)->nullable()->after('payment_method');
                $table->index('base_reference');
            }
            if (!Schema::hasColumn('bookings', 'booked_at')) {
                $table->dateTime('booked_at')->nullable()->after('booking_date');
            }
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            if (Schema::hasColumn('bookings', 'cashier_amount')) $table->dropColumn('cashier_amount');
            if (Schema::hasColumn('bookings', 'settled_by')) $table->dropConstrainedForeignId('settled_by');
            if (Schema::hasColumn('bookings', 'settled_at')) $table->dropColumn('settled_at');
            if (Schema::hasColumn('bookings', 'queue_number')) {
                $table->dropIndex(['booking_date', 'queue_number']);
                $table->dropColumn('queue_number');
            }
            // Do not drop defensive columns (patient_id, payment_method, base_reference, reference_number, booked_at)
        });
    }
};
