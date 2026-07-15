<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trips', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->uuid('shipment_order_id');
            $table->string('trip_number', 50)->unique();
            $table->integer('trip_sequence')->default(1);
            $table->enum('trip_type', ['primary', 'transshipment', 'last_mile', 'return_empty'])->default('primary');
            $table->uuid('parent_trip_id')->nullable();
            $table->uuid('handoff_from_trip_id')->nullable();
            $table->uuid('handoff_to_trip_id')->nullable();
            $table->text('handoff_notes')->nullable();
            $table->text('handoff_photo_url')->nullable();
            $table->uuid('vehicle_id');
            $table->uuid('driver_id');
            $table->uuid('dispatcher_id')->nullable();
            $table->text('origin_location');
            $table->decimal('origin_lat', 10, 8)->nullable();
            $table->decimal('origin_lng', 11, 8)->nullable();
            $table->text('destination_location');
            $table->decimal('destination_lat', 10, 8)->nullable();
            $table->decimal('destination_lng', 11, 8)->nullable();
            $table->timestamp('planned_departure')->nullable();
            $table->timestamp('actual_departure')->nullable();
            $table->timestamp('planned_arrival')->nullable();
            $table->timestamp('actual_arrival')->nullable();
            $table->decimal('starting_odometer', 12, 2)->nullable();
            $table->decimal('ending_odometer', 12, 2)->nullable();
            $table->decimal('route_distance_km', 10, 2)->nullable();
            $table->decimal('actual_distance_km', 10, 2)->nullable();
            $table->decimal('fuel_consumed_liters', 10, 2)->nullable();
            $table->enum('status', ['planned', 'loading', 'in_transit', 'at_border', 'customs_hold', 'cleared', 'unloading', 'delivered', 'completed', 'cancelled'])->default('planned');
            $table->decimal('current_location_lat', 10, 8)->nullable();
            $table->decimal('current_location_lng', 11, 8)->nullable();
            $table->timestamp('last_gps_update_at')->nullable();
            $table->uuid('created_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
            $table->foreign('shipment_order_id')->references('id')->on('shipment_orders');
            $table->foreign('parent_trip_id')->references('id')->on('trips')->onDelete('set null');
            $table->foreign('handoff_from_trip_id')->references('id')->on('trips')->onDelete('set null');
            $table->foreign('handoff_to_trip_id')->references('id')->on('trips')->onDelete('set null');
            $table->foreign('vehicle_id')->references('id')->on('vehicles');
            $table->foreign('driver_id')->references('id')->on('drivers');
            $table->foreign('dispatcher_id')->references('id')->on('users')->onDelete('set null');

            $table->index(['shipment_order_id', 'trip_sequence']);
            $table->index('trip_number');
            $table->index(['vehicle_id', 'status']);
            $table->index(['driver_id', 'status']);
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trips');
    }
};
