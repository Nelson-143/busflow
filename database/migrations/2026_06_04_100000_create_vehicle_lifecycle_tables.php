<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vehicles', function (Blueprint $table) {
            $table->decimal('purchase_price', 14, 2)->nullable()->after('ownership_type');
            $table->date('acquired_at')->nullable()->after('purchase_price');
            $table->decimal('last_service_odometer', 12, 2)->default(0)->after('current_odometer_km');
            $table->unsignedInteger('service_interval_km')->default(10000)->after('last_service_odometer');
            $table->decimal('next_service_odometer', 12, 2)->nullable()->after('service_interval_km');
            $table->boolean('maintenance_lockout')->default(false)->after('next_service_odometer');
            $table->text('maintenance_lockout_reason')->nullable()->after('maintenance_lockout');
            $table->date('retired_at')->nullable()->after('maintenance_lockout_reason');
            $table->text('retirement_reason')->nullable()->after('retired_at');
        });

        Schema::table('vehicle_assets', function (Blueprint $table) {
            $table->unsignedSmallInteger('expected_lifespan_months')->nullable()->after('expected_lifespan_km');
            $table->decimal('purchase_price', 12, 2)->nullable()->after('expected_lifespan_months');
            $table->date('removed_at')->nullable()->after('installed_at');
            $table->decimal('removed_odometer_km', 12, 2)->nullable()->after('removed_at');
            $table->string('failure_reason', 100)->nullable()->after('condition');
            $table->text('failure_notes')->nullable()->after('failure_reason');
            $table->boolean('fraud_flag')->default(false)->after('failure_notes');
        });

        Schema::create('maintenance_logs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->uuid('vehicle_id');
            $table->uuid('mechanic_id')->nullable();
            $table->enum('service_type', ['service_a', 'service_b', 'tire_rotation', 'brake_inspection', 'inspection', 'repair', 'emergency_repair']);
            $table->enum('priority', ['low', 'medium', 'high', 'critical'])->default('medium');
            $table->enum('status', ['scheduled', 'in_progress', 'completed', 'cancelled'])->default('scheduled');
            $table->timestamp('scheduled_at')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->decimal('odometer_at_service', 12, 2)->nullable();
            $table->decimal('estimated_cost', 12, 2)->default(0);
            $table->decimal('labor_cost', 12, 2)->default(0);
            $table->decimal('parts_cost', 12, 2)->default(0);
            $table->decimal('total_cost', 12, 2)->default(0);
            $table->json('parts_replaced')->nullable();
            $table->text('work_requested')->nullable();
            $table->text('work_performed')->nullable();
            $table->text('notes')->nullable();
            $table->uuid('created_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
            $table->foreign('vehicle_id')->references('id')->on('vehicles')->onDelete('cascade');
            $table->foreign('mechanic_id')->references('id')->on('users')->onDelete('set null');
            $table->index(['tenant_id', 'status']);
            $table->index(['vehicle_id', 'scheduled_at']);
        });

        Schema::create('vehicle_asset_events', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->uuid('vehicle_asset_id');
            $table->uuid('maintenance_log_id')->nullable();
            $table->enum('event_type', ['installed', 'inspected', 'rotated', 'failed', 'removed', 'replaced']);
            $table->decimal('odometer_km', 12, 2)->nullable();
            $table->decimal('measured_health_percent', 5, 2)->nullable();
            $table->string('reason', 100)->nullable();
            $table->text('notes')->nullable();
            $table->uuid('created_by')->nullable();
            $table->timestamps();

            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
            $table->foreign('vehicle_asset_id')->references('id')->on('vehicle_assets')->onDelete('cascade');
            $table->foreign('maintenance_log_id')->references('id')->on('maintenance_logs')->onDelete('set null');
            $table->index(['vehicle_asset_id', 'event_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicle_asset_events');
        Schema::dropIfExists('maintenance_logs');

        Schema::table('vehicle_assets', function (Blueprint $table) {
            $table->dropColumn([
                'expected_lifespan_months', 'purchase_price', 'removed_at',
                'removed_odometer_km', 'failure_reason', 'failure_notes', 'fraud_flag',
            ]);
        });

        Schema::table('vehicles', function (Blueprint $table) {
            $table->dropColumn([
                'purchase_price', 'acquired_at', 'last_service_odometer',
                'service_interval_km', 'next_service_odometer', 'maintenance_lockout',
                'maintenance_lockout_reason', 'retired_at', 'retirement_reason',
            ]);
        });
    }
};
