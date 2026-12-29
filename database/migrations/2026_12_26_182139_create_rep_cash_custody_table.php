<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('rep_cash_custody', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('sales_rep_id')->constrained('sales_reps')->restrictOnDelete();
            $table->foreignUuid('order_id')->constrained('orders')->restrictOnDelete();
            $table->decimal('collected_amount', 12, 2);
            $table->char('currency', 3)->default('ILS');
            $table->enum('settlement_status', ['HELD_BY_REP', 'SETTLED_WITH_WAREHOUSE'])->default('HELD_BY_REP');
            $table->foreignUuid('settled_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('settled_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rep_cash_custody');
    }
};
