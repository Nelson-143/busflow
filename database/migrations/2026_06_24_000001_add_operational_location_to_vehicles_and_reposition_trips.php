<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vehicles', function (Blueprint $table) {
            $table->string('current_location')->nullable()->after('current_odometer_km');
            $table->timestamp('available_from')->nullable()->after('current_location');
            $table->string('home_base')->nullable()->after('available_from');
            $table->string('location_source')->nullable()->after('home_base');
            $table->index(['tenant_id', 'status', 'current_location']);
        });

        DB::statement("ALTER TABLE trips MODIFY trip_type ENUM('primary','transshipment','last_mile','return_empty','reposition') DEFAULT 'primary'");

        DB::statement("
            UPDATE vehicles v
            LEFT JOIN (
                SELECT t.vehicle_id, t.origin_location
                FROM trips t
                INNER JOIN (
                    SELECT vehicle_id, MIN(created_at) AS first_created_at
                    FROM trips
                    WHERE deleted_at IS NULL
                    GROUP BY vehicle_id
                ) first_trip ON first_trip.vehicle_id = t.vehicle_id AND first_trip.first_created_at = t.created_at
                WHERE t.deleted_at IS NULL
            ) first_route ON first_route.vehicle_id = v.id
            SET
                v.current_location = COALESCE(v.current_location, first_route.origin_location),
                v.available_from = COALESCE(v.available_from, v.updated_at),
                v.home_base = COALESCE(v.home_base, first_route.origin_location),
                v.location_source = COALESCE(v.location_source, 'first_assigned_route')
            WHERE v.current_location IS NULL
        ");
    }

    public function down(): void
    {
        DB::table('trips')->where('trip_type', 'reposition')->update(['trip_type' => 'return_empty']);

        DB::statement("ALTER TABLE trips MODIFY trip_type ENUM('primary','transshipment','last_mile','return_empty') DEFAULT 'primary'");

        Schema::table('vehicles', function (Blueprint $table) {
            $table->dropIndex(['tenant_id', 'status', 'current_location']);
            $table->dropColumn(['current_location', 'available_from', 'home_base', 'location_source']);
        });
    }
};
