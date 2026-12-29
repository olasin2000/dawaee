<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('phone_number', 20)->unique();
            $table->string('email', 120)->nullable()->unique();
            $table->string('password', 255);
            $table->enum('role', ['SUPER_ADMIN', 'WAREHOUSE_ADMIN', 'PHARMACY_USER', 'SALES_REP']);
            $table->string('account_status', 25)->default('PENDING_VERIFICATION');
            $table->text('mfa_secret')->nullable();
            $table->timestamp('last_login_at')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};