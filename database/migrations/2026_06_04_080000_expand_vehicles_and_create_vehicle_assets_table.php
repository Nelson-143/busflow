<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vehicles', function (Blueprint $table) {
            $table->text('image_url')->nullable()->after('registration_number');
            $table->string('chassis_number', 100)->nullable()->after('image_url');
            $table->string('color', 50)->nullable()->after('model');
            $table->unsignedSmallInteger('tire_capacity')->default(6)->after('capacity_kg');
            $table->decimal('fuel_capacity_liters', 10, 2)->nullable()->after('fuel_type');
            $table->enum('ownership_type', ['owned', 'leased', 'contracted'])->default('owned')->after('status');

            $table->unique(['tenant_id', 'chassis_number']);
        });

        Schema::create('vehicle_assets', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->uuid('vehicle_id');
            $table->enum('category', ['tire', 'battery', 'safety_equipment', 'accessory', 'spare_part'])->default('tire');
            $table->string('name');
            $table->string('serial_number', 100)->nullable();
            $table->string('position', 50)->nullable();
            $table->string('manufacturer', 100)->nullable();
            $table->string('model', 100)->nullable();
            $table->date('installed_at')->nullable();
            $table->decimal('installed_odometer_km', 12, 2)->nullable();
            $table->decimal('expected_lifespan_km', 12, 2)->nullable();
            $table->enum('condition', ['new', 'good', 'fair', 'replace'])->default('good');
            $table->enum('status', ['installed', 'in_storage', 'retired'])->default('installed');
            $table->text('notes')->nullable();
            $table->uuid('created_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
            $table->foreign('vehicle_id')->references('id')->on('vehicles')->onDelete('cascade');
            $table->index(['tenant_id', 'category']);
            $table->index(['vehicle_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicle_assets');

        Schema::table('vehicles', function (Blueprint $table) {
            $table->dropUnique(['tenant_id', 'chassis_number']);
            $table->dropColumn([
                'image_url', 'chassis_number', 'color', 'tire_capacity',
                'fuel_capacity_liters', 'ownership_type',
            ]);
        });
    }
};
