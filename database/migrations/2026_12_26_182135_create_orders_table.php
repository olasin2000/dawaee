<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('order_number', 30)->unique();
            $table->uuid('checkout_group_id')->index();
            $table->foreignUuid('pharmacy_id')->constrained('pharmacies')->restrictOnDelete();
            $table->foreignUuid('warehouse_id')->constrained('warehouses')->restrictOnDelete();
            $table->foreignUuid('assigned_rep_id')->nullable()->constrained('sales_reps')->nullOnDelete();
            $table->enum('status', [
                'PENDING_APPROVAL',
                'APPROVED',
                'ASSIGNED_TO_REP',
                'IN_TRANSIT',
                'DELIVERED',
                'DELIVERY_ATTEMPT_FAILED',
                'SETTLED',
                'CANCELLED',
            ])->default('PENDING_APPROVAL')->index();
            $table->string('payment_mode', 25);
            $table->decimal('total_amount', 12, 2);
            $table->char('currency', 3)->default('ILS');
            $table->text('delivery_otp_hash')->nullable();
            $table->text('qr_token')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
