<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('trip_stops')) {
            Schema::create('trip_stops', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->uuid('tenant_id');
                $table->uuid('trip_id');
                $table->unsignedInteger('stop_order');
                $table->string('location');
                $table->decimal('lat', 10, 8)->nullable();
                $table->decimal('lng', 11, 8)->nullable();
                $table->string('stop_type', 40)->default('dropoff');
                $table->string('status', 40)->default('pending');
                $table->timestamp('planned_arrival_at')->nullable();
                $table->timestamp('actual_arrival_at')->nullable();
                $table->timestamp('completed_at')->nullable();
                $table->text('notes')->nullable();
                $table->timestamps();
                $table->softDeletes();

                $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
                $table->foreign('trip_id')->references('id')->on('trips')->onDelete('cascade');
                $table->unique(['trip_id', 'stop_order']);
                $table->index(['tenant_id', 'trip_id', 'status']);
            });
        }

        Schema::table('consignments', function (Blueprint $table) {
            if (! Schema::hasColumn('consignments', 'pickup_stop_id')) {
                $table->uuid('pickup_stop_id')->nullable()->after('trip_id');
            }
            if (! Schema::hasColumn('consignments', 'dropoff_stop_id')) {
                $table->uuid('dropoff_stop_id')->nullable()->after('pickup_stop_id');
            }
        });

        Schema::table('consignments', function (Blueprint $table) {
            if (Schema::hasColumn('consignments', 'pickup_stop_id')) {
                $table->foreign('pickup_stop_id')->references('id')->on('trip_stops')->nullOnDelete();
            }
            if (Schema::hasColumn('consignments', 'dropoff_stop_id')) {
                $table->foreign('dropoff_stop_id')->references('id')->on('trip_stops')->nullOnDelete();
            }
            $table->index(['tenant_id', 'pickup_stop_id']);
            $table->index(['tenant_id', 'dropoff_stop_id']);
        });

        DB::statement("
            INSERT INTO trip_stops (
                id, tenant_id, trip_id, stop_order, location, lat, lng, stop_type,
                status, planned_arrival_at, actual_arrival_at, completed_at, created_at, updated_at
            )
            SELECT UUID(), t.tenant_id, t.id, 1, t.origin_location, t.origin_lat, t.origin_lng, 'loading',
                CASE WHEN t.actual_departure IS NOT NULL OR t.status NOT IN ('planned') THEN 'completed' ELSE 'pending' END,
                t.planned_departure, t.actual_departure, t.actual_departure, NOW(), NOW()
            FROM trips t
            WHERE NOT EXISTS (
                SELECT 1 FROM trip_stops s WHERE s.trip_id = t.id AND s.stop_order = 1
            )
        ");

        DB::statement("
            INSERT INTO trip_stops (
                id, tenant_id, trip_id, stop_order, location, lat, lng, stop_type,
                status, planned_arrival_at, actual_arrival_at, completed_at, created_at, updated_at
            )
            SELECT UUID(), t.tenant_id, t.id, 2, t.destination_location, t.destination_lat, t.destination_lng, 'dropoff',
                CASE
                    WHEN t.status IN ('delivered', 'completed') THEN 'completed'
                    WHEN t.status = 'arrived' THEN 'arrived'
                    ELSE 'pending'
                END,
                t.planned_arrival, t.actual_arrival,
                CASE WHEN t.status IN ('delivered', 'completed') THEN COALESCE(t.actual_arrival, t.updated_at) ELSE NULL END,
                NOW(), NOW()
            FROM trips t
            WHERE NOT EXISTS (
                SELECT 1 FROM trip_stops s WHERE s.trip_id = t.id AND s.stop_order = 2
            )
        ");

        DB::statement("
            UPDATE consignments c
            JOIN trip_stops pickup ON pickup.trip_id = c.trip_id AND pickup.stop_order = 1
            JOIN trip_stops dropoff ON dropoff.trip_id = c.trip_id AND dropoff.stop_order = 2
            SET c.pickup_stop_id = pickup.id,
                c.dropoff_stop_id = dropoff.id,
                c.updated_at = NOW()
            WHERE c.trip_id IS NOT NULL
              AND (c.pickup_stop_id IS NULL OR c.dropoff_stop_id IS NULL)
        ");
    }

    public function down(): void
    {
        Schema::table('consignments', function (Blueprint $table) {
            if (Schema::hasColumn('consignments', 'pickup_stop_id')) {
                $table->dropForeign(['pickup_stop_id']);
                $table->dropIndex(['tenant_id', 'pickup_stop_id']);
            }
            if (Schema::hasColumn('consignments', 'dropoff_stop_id')) {
                $table->dropForeign(['dropoff_stop_id']);
                $table->dropIndex(['tenant_id', 'dropoff_stop_id']);
            }
        });

        Schema::table('consignments', function (Blueprint $table) {
            if (Schema::hasColumn('consignments', 'pickup_stop_id')) {
                $table->dropColumn('pickup_stop_id');
            }
            if (Schema::hasColumn('consignments', 'dropoff_stop_id')) {
                $table->dropColumn('dropoff_stop_id');
            }
        });

        Schema::dropIfExists('trip_stops');
    }
};
