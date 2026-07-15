<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('branches', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->string('code', 30);
            $table->string('name');
            $table->string('phone', 50)->nullable();
            $table->string('email')->nullable();
            $table->text('address')->nullable();
            $table->string('city', 100)->nullable();
            $table->string('country', 2)->default('TZ');
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->json('operating_hours')->nullable();
            $table->json('settings')->nullable();
            $table->boolean('is_active')->default(true);
            $table->uuid('created_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('tenant_id')->references('id')->on('tenants')->cascadeOnDelete();
            $table->foreign('created_by')->references('id')->on('users')->nullOnDelete();
            $table->unique(['tenant_id', 'code']);
            $table->index(['tenant_id', 'city', 'is_active']);
        });

        Schema::create('transport_routes', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->string('code', 40);
            $table->string('name');
            $table->uuid('origin_branch_id')->nullable();
            $table->uuid('destination_branch_id')->nullable();
            $table->decimal('distance_km', 10, 2)->nullable();
            $table->unsignedInteger('standard_duration_minutes')->nullable();
            $table->decimal('expected_fuel_litres', 10, 2)->nullable();
            $table->json('operating_days')->nullable();
            $table->json('restrictions')->nullable();
            $table->boolean('is_active')->default(true);
            $table->uuid('created_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('tenant_id')->references('id')->on('tenants')->cascadeOnDelete();
            $table->foreign('origin_branch_id')->references('id')->on('branches')->nullOnDelete();
            $table->foreign('destination_branch_id')->references('id')->on('branches')->nullOnDelete();
            $table->foreign('created_by')->references('id')->on('users')->nullOnDelete();
            $table->unique(['tenant_id', 'code']);
            $table->index(['tenant_id', 'is_active']);
        });

        Schema::create('route_stops', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->uuid('transport_route_id');
            $table->uuid('branch_id')->nullable();
            $table->unsignedInteger('stop_order');
            $table->string('name');
            $table->string('stop_type', 30)->default('intermediate');
            $table->text('address')->nullable();
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->unsignedInteger('minutes_from_origin')->nullable();
            $table->unsignedInteger('dwell_minutes')->default(0);
            $table->boolean('allows_passenger_boarding')->default(true);
            $table->boolean('allows_passenger_dropoff')->default(true);
            $table->boolean('allows_parcel_loading')->default(true);
            $table->boolean('allows_parcel_unloading')->default(true);
            $table->timestamps();

            $table->foreign('tenant_id')->references('id')->on('tenants')->cascadeOnDelete();
            $table->foreign('transport_route_id')->references('id')->on('transport_routes')->cascadeOnDelete();
            $table->foreign('branch_id')->references('id')->on('branches')->nullOnDelete();
            $table->unique(['transport_route_id', 'stop_order']);
            $table->index(['tenant_id', 'branch_id']);
        });

        Schema::create('seat_layouts', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->string('name');
            $table->unsignedSmallInteger('deck_count')->default(1);
            $table->unsignedSmallInteger('row_count');
            $table->unsignedSmallInteger('column_count');
            $table->unsignedSmallInteger('seat_count');
            $table->json('layout_metadata')->nullable();
            $table->boolean('is_active')->default(true);
            $table->uuid('created_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('tenant_id')->references('id')->on('tenants')->cascadeOnDelete();
            $table->foreign('created_by')->references('id')->on('users')->nullOnDelete();
            $table->unique(['tenant_id', 'name']);
        });

        Schema::create('seat_layout_seats', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->uuid('seat_layout_id');
            $table->string('seat_number', 20);
            $table->unsignedSmallInteger('deck')->default(1);
            $table->unsignedSmallInteger('row');
            $table->unsignedSmallInteger('column');
            $table->string('seat_type', 30)->default('standard');
            $table->string('price_zone', 30)->nullable();
            $table->json('features')->nullable();
            $table->boolean('is_sellable')->default(true);
            $table->timestamps();

            $table->foreign('tenant_id')->references('id')->on('tenants')->cascadeOnDelete();
            $table->foreign('seat_layout_id')->references('id')->on('seat_layouts')->cascadeOnDelete();
            $table->unique(['seat_layout_id', 'seat_number']);
            $table->unique(['seat_layout_id', 'deck', 'row', 'column']);
        });

        Schema::create('bus_profiles', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->uuid('vehicle_id');
            $table->uuid('default_seat_layout_id')->nullable();
            $table->string('fleet_number', 50)->nullable();
            $table->string('service_class', 50)->default('standard');
            $table->unsignedSmallInteger('passenger_capacity');
            $table->decimal('cargo_capacity_kg', 12, 2)->nullable();
            $table->decimal('cargo_capacity_m3', 10, 3)->nullable();
            $table->json('amenities')->nullable();
            $table->json('operating_settings')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('tenant_id')->references('id')->on('tenants')->cascadeOnDelete();
            $table->foreign('vehicle_id')->references('id')->on('vehicles')->cascadeOnDelete();
            $table->foreign('default_seat_layout_id')->references('id')->on('seat_layouts')->nullOnDelete();
            $table->unique('vehicle_id');
            $table->unique(['tenant_id', 'fleet_number']);
            $table->index(['tenant_id', 'service_class', 'is_active']);
        });

        Schema::create('bus_schedules', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->uuid('transport_route_id');
            $table->string('code', 40);
            $table->string('name');
            $table->time('departure_time');
            $table->time('expected_arrival_time')->nullable();
            $table->unsignedInteger('expected_duration_minutes')->nullable();
            $table->string('service_class', 50)->default('standard');
            $table->json('operating_days');
            $table->date('effective_from');
            $table->date('effective_until')->nullable();
            $table->decimal('base_fare', 12, 2)->nullable();
            $table->string('currency', 3)->default('TZS');
            $table->unsignedInteger('booking_open_minutes_before')->nullable();
            $table->unsignedInteger('booking_close_minutes_before')->default(30);
            $table->boolean('is_active')->default(true);
            $table->uuid('created_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('tenant_id')->references('id')->on('tenants')->cascadeOnDelete();
            $table->foreign('transport_route_id')->references('id')->on('transport_routes')->cascadeOnDelete();
            $table->foreign('created_by')->references('id')->on('users')->nullOnDelete();
            $table->unique(['tenant_id', 'code']);
            $table->index(['tenant_id', 'transport_route_id', 'is_active']);
        });

        Schema::create('departures', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->uuid('bus_schedule_id');
            $table->uuid('transport_route_id');
            $table->uuid('bus_profile_id')->nullable();
            $table->uuid('seat_layout_id')->nullable();
            $table->uuid('trip_id')->nullable();
            $table->string('departure_number', 60);
            $table->date('service_date');
            $table->timestamp('scheduled_departure_at');
            $table->timestamp('scheduled_arrival_at')->nullable();
            $table->timestamp('booking_opens_at')->nullable();
            $table->timestamp('booking_closes_at')->nullable();
            $table->string('status', 40)->default('planned');
            $table->decimal('base_fare', 12, 2)->nullable();
            $table->string('currency', 3)->default('TZS');
            $table->unsignedSmallInteger('seat_capacity')->nullable();
            $table->decimal('parcel_capacity_kg', 12, 2)->nullable();
            $table->text('cancellation_reason')->nullable();
            $table->json('operating_notes')->nullable();
            $table->uuid('created_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('tenant_id')->references('id')->on('tenants')->cascadeOnDelete();
            $table->foreign('bus_schedule_id')->references('id')->on('bus_schedules')->cascadeOnDelete();
            $table->foreign('transport_route_id')->references('id')->on('transport_routes')->restrictOnDelete();
            $table->foreign('bus_profile_id')->references('id')->on('bus_profiles')->nullOnDelete();
            $table->foreign('seat_layout_id')->references('id')->on('seat_layouts')->nullOnDelete();
            $table->foreign('trip_id')->references('id')->on('trips')->nullOnDelete();
            $table->foreign('created_by')->references('id')->on('users')->nullOnDelete();
            $table->unique(['tenant_id', 'departure_number']);
            $table->unique(['bus_schedule_id', 'service_date']);
            $table->index(['tenant_id', 'service_date', 'status']);
            $table->index(['tenant_id', 'bus_profile_id', 'scheduled_departure_at']);
        });

        Schema::create('departure_seats', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->uuid('departure_id');
            $table->uuid('seat_layout_seat_id')->nullable();
            $table->string('seat_number', 20);
            $table->string('seat_type', 30)->default('standard');
            $table->string('price_zone', 30)->nullable();
            $table->decimal('fare', 12, 2)->nullable();
            $table->string('currency', 3)->default('TZS');
            $table->string('status', 30)->default('available');
            $table->timestamp('held_until')->nullable();
            $table->string('held_by_session_id', 120)->nullable();
            $table->timestamp('blocked_at')->nullable();
            $table->uuid('blocked_by')->nullable();
            $table->text('block_reason')->nullable();
            $table->timestamps();

            $table->foreign('tenant_id')->references('id')->on('tenants')->cascadeOnDelete();
            $table->foreign('departure_id')->references('id')->on('departures')->cascadeOnDelete();
            $table->foreign('seat_layout_seat_id')->references('id')->on('seat_layout_seats')->nullOnDelete();
            $table->foreign('blocked_by')->references('id')->on('users')->nullOnDelete();
            $table->unique(['departure_id', 'seat_number']);
            $table->index(['tenant_id', 'departure_id', 'status']);
            $table->index(['status', 'held_until']);
        });

        Schema::create('crew_members', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->uuid('user_id')->nullable();
            $table->uuid('driver_id')->nullable();
            $table->uuid('home_branch_id')->nullable();
            $table->string('employee_number', 50);
            $table->string('name');
            $table->string('phone', 50)->nullable();
            $table->string('primary_role', 40);
            $table->json('qualified_roles')->nullable();
            $table->string('status', 30)->default('active');
            $table->date('hire_date')->nullable();
            $table->json('certifications')->nullable();
            $table->text('notes')->nullable();
            $table->uuid('created_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('tenant_id')->references('id')->on('tenants')->cascadeOnDelete();
            $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();
            $table->foreign('driver_id')->references('id')->on('drivers')->nullOnDelete();
            $table->foreign('home_branch_id')->references('id')->on('branches')->nullOnDelete();
            $table->foreign('created_by')->references('id')->on('users')->nullOnDelete();
            $table->unique(['tenant_id', 'employee_number']);
            $table->unique(['tenant_id', 'driver_id']);
            $table->index(['tenant_id', 'primary_role', 'status']);
        });

        Schema::create('departure_crew_assignments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->uuid('departure_id');
            $table->uuid('crew_member_id');
            $table->string('role', 40);
            $table->string('status', 30)->default('assigned');
            $table->timestamp('reported_at')->nullable();
            $table->timestamp('released_at')->nullable();
            $table->decimal('allowance_amount', 12, 2)->nullable();
            $table->string('allowance_currency', 3)->default('TZS');
            $table->uuid('assigned_by')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->foreign('tenant_id')->references('id')->on('tenants')->cascadeOnDelete();
            $table->foreign('departure_id')->references('id')->on('departures')->cascadeOnDelete();
            $table->foreign('crew_member_id')->references('id')->on('crew_members')->cascadeOnDelete();
            $table->foreign('assigned_by')->references('id')->on('users')->nullOnDelete();
            $table->unique(['departure_id', 'crew_member_id']);
            $table->index(['tenant_id', 'departure_id', 'role']);
            $table->index(['tenant_id', 'crew_member_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('departure_crew_assignments');
        Schema::dropIfExists('crew_members');
        Schema::dropIfExists('departure_seats');
        Schema::dropIfExists('departures');
        Schema::dropIfExists('bus_schedules');
        Schema::dropIfExists('bus_profiles');
        Schema::dropIfExists('seat_layout_seats');
        Schema::dropIfExists('seat_layouts');
        Schema::dropIfExists('route_stops');
        Schema::dropIfExists('transport_routes');
        Schema::dropIfExists('branches');
    }
};
