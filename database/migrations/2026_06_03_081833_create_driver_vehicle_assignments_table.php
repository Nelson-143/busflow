<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('driver_vehicle_assignments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->uuid('driver_id');
            $table->uuid('vehicle_id');
            $table->uuid('trip_id')->nullable();
            $table->timestamp('assigned_at')->useCurrent();
            $table->uuid('assigned_by')->nullable();
            $table->timestamp('unassigned_at')->nullable();
            $table->uuid('unassigned_by')->nullable();
            $table->text('unassigned_reason')->nullable();
            $table->timestamps();

            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
            $table->foreign('driver_id')->references('id')->on('drivers')->onDelete('cascade');
            $table->foreign('vehicle_id')->references('id')->on('vehicles')->onDelete('cascade');
            $table->foreign('assigned_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('unassigned_by')->references('id')->on('users')->onDelete('set null');

            // Provide a shorter index name to avoid MySQL identifier length limits
            $table->index(
                ['tenant_id', 'driver_id', 'vehicle_id', 'assigned_at'],
                'dva_tenant_driver_vehicle_assigned_at_idx'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('driver_vehicle_assignments');
    }
};
