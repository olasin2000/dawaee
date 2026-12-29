<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('warehouses', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('owner_user_id')->constrained('users')->restrictOnDelete();
            $table->unsignedTinyInteger('governorate_id');
            $table->string('name', 150);
            $table->string('moh_license_no', 100)->unique();
            $table->text('license_doc_url')->nullable();
            $table->string('tax_reg_no', 50)->nullable();
            $table->decimal('min_order_amount', 12, 2)->default(0);
            $table->char('default_currency', 3)->default('ILS');
            $table->timestamps();

            $table->foreign('governorate_id')
                ->references('id')
                ->on('governorates')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('warehouses');
    }
};
