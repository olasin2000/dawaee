<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pharmacy_credit_limits', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('warehouse_id')->constrained('warehouses')->cascadeOnDelete();
            $table->foreignUuid('pharmacy_id')->constrained('pharmacies')->cascadeOnDelete();
            $table->decimal('credit_limit', 12, 2)->default(0);
            $table->decimal('current_debt', 12, 2)->default(0);
            $table->char('currency', 3)->default('ILS');
            $table->boolean('is_credit_active')->default(true);
            $table->timestamps();

            $table->unique(['warehouse_id', 'pharmacy_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pharmacy_credit_limits');
    }
};
