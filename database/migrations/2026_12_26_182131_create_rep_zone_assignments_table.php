<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('rep_zone_assignments', function (Blueprint $table) {
            $table->foreignUuid('sales_rep_id')->constrained('sales_reps')->cascadeOnDelete();
            $table->unsignedInteger('geo_zone_id');
            $table->timestamps();

            $table->primary(['sales_rep_id', 'geo_zone_id']);
            $table->foreign('geo_zone_id')
                ->references('id')
                ->on('geo_zones')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rep_zone_assignments');
    }
};
