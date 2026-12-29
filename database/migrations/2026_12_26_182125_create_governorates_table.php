<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('governorates', function (Blueprint $table) {
            $table->tinyIncrements('id');
            $table->string('code', 15)->unique();
            $table->string('name_ar', 50);
            $table->string('name_en', 50);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('governorates');
    }
};