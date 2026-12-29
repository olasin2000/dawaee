<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pharmacies', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('owner_user_id')->constrained('users')->restrictOnDelete();
            $table->unsignedInteger('geo_zone_id');
            $table->string('pharmacy_name', 150);
            $table->string('pharmacist_name', 150);
            $table->string('syndicate_license_no', 80)->unique();
            $table->text('license_url')->nullable();
            $table->decimal('gps_lat', 10, 7)->nullable();
            $table->decimal('gps_lng', 10, 7)->nullable();
            $table->text('address_details')->nullable();
            $table->timestamps();

            $table->foreign('geo_zone_id')
                ->references('id')
                ->on('geo_zones')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pharmacies');
    }
};
