<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('delivery_logs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('order_id')->constrained('orders')->cascadeOnDelete();
            $table->foreignUuid('sales_rep_id')->constrained('sales_reps')->restrictOnDelete();
            $table->string('event_status', 35);
            $table->string('verification_method', 20)->nullable();
            $table->text('signature_url')->nullable();
            $table->text('failure_reason')->nullable();
            $table->timestamp('client_recorded_at')->nullable();
            $table->timestamp('synced_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('delivery_logs');
    }
};
