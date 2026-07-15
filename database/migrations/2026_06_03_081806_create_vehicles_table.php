<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->string('registration_number', 50);
            $table->enum('type', ['truck', 'trailer', 'van', 'motorcycle', 'tanker']);
            $table->string('make', 100)->nullable();
            $table->string('model', 100)->nullable();
            $table->integer('year')->nullable();
            $table->decimal('capacity_kg', 12, 2)->nullable();
            $table->enum('fuel_type', ['diesel', 'petrol', 'electric'])->default('diesel');
            $table->enum('status', ['available', 'in_use', 'maintenance', 'retired'])->default('available');
            $table->decimal('current_odometer_km', 12, 2)->default(0);
            $table->string('gps_device_id', 100)->nullable();
            $table->date('insurance_expiry')->nullable();
            $table->date('registration_expiry')->nullable();
            $table->timestamp('last_maintenance_at')->nullable();
            $table->timestamp('next_maintenance_at')->nullable();
            $table->uuid('created_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
            $table->unique(['tenant_id', 'registration_number']);
            $table->index('status');
            $table->index('type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
