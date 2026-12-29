<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('warehouse_inventory', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('warehouse_id')->constrained('warehouses')->cascadeOnDelete();
            $table->foreignUuid('master_drug_id')->constrained('master_drugs')->cascadeOnDelete();
            $table->decimal('unit_price', 10, 2);
            $table->char('currency', 3)->default('ILS');
            $table->unsignedInteger('bonus_buy_qty')->default(0);
            $table->unsignedInteger('bonus_free_qty')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['warehouse_id', 'master_drug_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('warehouse_inventory');
    }
};
