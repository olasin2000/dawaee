<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('geo_zones', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedTinyInteger('governorate_id');
            $table->string('name_ar', 100);
            $table->boolean('is_delivery_accessible')->default(true);
            $table->timestamps();

            $table->foreign('governorate_id')
                ->references('id')
                ->on('governorates')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('geo_zones');
    }
};