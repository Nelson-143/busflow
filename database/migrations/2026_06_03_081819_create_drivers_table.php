<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('drivers', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->uuid('user_id')->nullable();
            $table->string('employee_number', 50);
            $table->string('name');
            $table->string('phone', 50);
            $table->string('email')->nullable();
            $table->string('license_number', 100);
            $table->string('license_class', 20)->nullable();
            $table->date('license_expiry');
            $table->text('license_file_url')->nullable();
            $table->text('passport_photo_url')->nullable();
            $table->decimal('rating', 3, 2)->default(5.00);
            $table->enum('status', ['active', 'suspended', 'on_leave', 'terminated'])->default('active');
            $table->decimal('home_lat', 10, 8)->nullable();
            $table->decimal('home_lng', 11, 8)->nullable();
            $table->uuid('created_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
            $table->unique(['tenant_id', 'employee_number']);
            $table->unique(['tenant_id', 'phone']);
            $table->index('status');
            $table->index('license_expiry');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('drivers');
    }
};
