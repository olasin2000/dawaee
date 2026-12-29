<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('inventory_batches', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('inventory_id')->constrained('warehouse_inventory')->cascadeOnDelete();
            $table->string('batch_number', 60);
            $table->date('expiry_date');
            $table->unsignedInteger('available_qty')->default(0);
            $table->unsignedInteger('reserved_qty')->default(0);
            $table->boolean('near_expiry_alert_sent')->default(false);
            $table->timestamps();

            $table->index(['inventory_id', 'expiry_date'], 'idx_fefo_expiry');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory_batches');
    }
};
