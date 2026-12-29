<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('master_drugs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('barcode', 50)->unique();
            $table->string('scientific_name', 200)->index();
            $table->string('trade_name', 200)->index();
            $table->string('dosage_form', 80)->nullable();
            $table->string('strength', 80)->nullable();
            $table->string('manufacturer', 150)->nullable();
            $table->boolean('is_controlled_substance')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('master_drugs');
    }
};
