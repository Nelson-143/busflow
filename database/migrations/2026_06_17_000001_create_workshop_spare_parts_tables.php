<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('spare_parts', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->string('part_number', 100);
            $table->string('name');
            $table->enum('category', ['filter', 'brake_pad', 'bearing', 'tyre', 'oil', 'electrical', 'battery', 'body', 'engine', 'other']);
            $table->string('brand')->nullable();
            $table->json('compatible_vehicles')->nullable();
            $table->integer('current_stock')->default(0);
            $table->integer('reserved_stock')->default(0);
            $table->integer('reorder_level')->default(5);
            $table->decimal('unit_cost', 12, 2)->default(0);
            $table->date('last_purchase_date')->nullable();
            $table->decimal('last_purchase_cost', 12, 2)->nullable();
            $table->string('supplier_name')->nullable();
            $table->string('supplier_contact', 80)->nullable();
            $table->boolean('is_active')->default(true);
            $table->uuid('created_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
            $table->unique(['tenant_id', 'part_number']);
            $table->index(['tenant_id', 'category']);
            $table->index(['tenant_id', 'current_stock']);
        });

        Schema::create('workshop_requests', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->string('request_number', 50);
            $table->uuid('vehicle_id');
            $table->enum('source_type', ['maintenance_schedule', 'driver_report', 'mechanic_inspection', 'breakdown', 'manual'])->default('manual');
            $table->uuid('source_id')->nullable();
            $table->enum('urgency', ['low', 'medium', 'high', 'critical'])->default('medium');
            $table->enum('status', ['pending', 'approved', 'rejected', 'purchasing', 'purchased', 'installed', 'cancelled'])->default('pending');
            $table->text('description')->nullable();
            $table->text('approval_notes')->nullable();
            $table->uuid('requested_by')->nullable();
            $table->uuid('approved_by')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->uuid('purchased_by')->nullable();
            $table->timestamp('purchased_at')->nullable();
            $table->uuid('installed_by')->nullable();
            $table->timestamp('installed_at')->nullable();
            $table->decimal('installation_odometer', 12, 2)->nullable();
            $table->decimal('total_parts_cost', 12, 2)->default(0);
            $table->decimal('total_labor_cost', 12, 2)->default(0);
            $table->decimal('total_cost', 12, 2)->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
            $table->foreign('vehicle_id')->references('id')->on('vehicles');
            $table->foreign('requested_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('approved_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('purchased_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('installed_by')->references('id')->on('users')->onDelete('set null');
            $table->unique(['tenant_id', 'request_number']);
            $table->index(['tenant_id', 'status']);
            $table->index(['source_type', 'source_id']);
        });

        Schema::create('workshop_request_items', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->uuid('workshop_request_id');
            $table->uuid('spare_part_id');
            $table->integer('quantity_requested');
            $table->integer('quantity_approved')->nullable();
            $table->integer('quantity_purchased')->default(0);
            $table->integer('quantity_installed')->default(0);
            $table->decimal('unit_cost', 12, 2)->default(0);
            $table->decimal('total_cost', 12, 2)->default(0);
            $table->enum('status', ['pending', 'approved', 'purchase_required', 'purchased', 'installed', 'cancelled'])->default('pending');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
            $table->foreign('workshop_request_id')->references('id')->on('workshop_requests')->onDelete('cascade');
            $table->foreign('spare_part_id')->references('id')->on('spare_parts');
            $table->index(['tenant_id', 'status']);
            $table->index(['workshop_request_id', 'spare_part_id']);
        });

        Schema::create('spare_part_movements', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->uuid('spare_part_id');
            $table->uuid('vehicle_id')->nullable();
            $table->uuid('trip_id')->nullable();
            $table->uuid('maintenance_log_id')->nullable();
            $table->uuid('workshop_request_id')->nullable();
            $table->uuid('workshop_request_item_id')->nullable();
            $table->enum('movement_type', ['purchase', 'install', 'return', 'adjust', 'transfer', 'remove', 'reserve', 'release']);
            $table->integer('quantity');
            $table->decimal('unit_cost', 12, 2)->default(0);
            $table->decimal('total_cost', 12, 2)->default(0);
            $table->string('reference_number', 120)->nullable();
            $table->text('duplicate_override_reason')->nullable();
            $table->uuid('performed_by')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
            $table->foreign('spare_part_id')->references('id')->on('spare_parts');
            $table->foreign('vehicle_id')->references('id')->on('vehicles')->onDelete('set null');
            $table->foreign('trip_id')->references('id')->on('trips')->onDelete('set null');
            $table->foreign('maintenance_log_id')->references('id')->on('maintenance_logs')->onDelete('set null');
            $table->foreign('workshop_request_id')->references('id')->on('workshop_requests')->onDelete('set null');
            $table->foreign('workshop_request_item_id')->references('id')->on('workshop_request_items')->onDelete('set null');
            $table->foreign('performed_by')->references('id')->on('users')->onDelete('set null');
            $table->index(['tenant_id', 'movement_type', 'created_at']);
            $table->index(['vehicle_id', 'spare_part_id', 'created_at']);
        });

        Schema::create('vehicle_parts', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->uuid('spare_part_id');
            $table->uuid('vehicle_id');
            $table->uuid('maintenance_log_id')->nullable();
            $table->uuid('workshop_request_id')->nullable();
            $table->uuid('spare_part_movement_id')->nullable();
            $table->integer('quantity')->default(1);
            $table->date('installation_date');
            $table->decimal('installation_odometer', 12, 2)->nullable();
            $table->uuid('installed_by')->nullable();
            $table->date('removal_date')->nullable();
            $table->decimal('removal_odometer', 12, 2)->nullable();
            $table->text('removal_reason')->nullable();
            $table->uuid('removed_by')->nullable();
            $table->decimal('cost_allocated', 12, 2)->default(0);
            $table->enum('status', ['active', 'removed'])->default('active');
            $table->timestamps();

            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
            $table->foreign('spare_part_id')->references('id')->on('spare_parts');
            $table->foreign('vehicle_id')->references('id')->on('vehicles');
            $table->foreign('maintenance_log_id')->references('id')->on('maintenance_logs')->onDelete('set null');
            $table->foreign('workshop_request_id')->references('id')->on('workshop_requests')->onDelete('set null');
            $table->foreign('spare_part_movement_id')->references('id')->on('spare_part_movements')->onDelete('set null');
            $table->foreign('installed_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('removed_by')->references('id')->on('users')->onDelete('set null');
            $table->index(['tenant_id', 'status']);
            $table->index(['vehicle_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicle_parts');
        Schema::dropIfExists('spare_part_movements');
        Schema::dropIfExists('workshop_request_items');
        Schema::dropIfExists('workshop_requests');
        Schema::dropIfExists('spare_parts');
    }
};
