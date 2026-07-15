<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('ALTER TABLE trips MODIFY shipment_order_id CHAR(36) NULL');
        DB::statement("ALTER TABLE trips MODIFY status ENUM('planned','loading','in_transit','at_border','customs_hold','cleared','unloading','delivered','completed','cancelled','broken_down','repair_complete','delivery_refused','partial_delivered','return_to_origin') DEFAULT 'planned'");
        DB::statement("ALTER TABLE trip_status_history MODIFY source ENUM('web_dashboard','dispatcher','driver_app','system','api','geofence') DEFAULT 'system'");
        DB::statement("ALTER TABLE shipment_order_status_history MODIFY source ENUM('system','manual','dispatcher','api') DEFAULT 'system'");

        Schema::create('trip_exception_reports', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->uuid('trip_id');
            $table->enum('type', ['breakdown', 'delivery_refusal', 'customer_cancellation', 'permit_issue', 'damage', 'delay', 'other']);
            $table->enum('severity', ['low', 'medium', 'high', 'critical'])->default('medium');
            $table->text('description');
            $table->json('photos')->nullable();
            $table->decimal('location_lat', 10, 8)->nullable();
            $table->decimal('location_lng', 11, 8)->nullable();
            $table->enum('status', ['open', 'actioned', 'resolved'])->default('open');
            $table->uuid('reported_by')->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->text('resolution_notes')->nullable();
            $table->timestamps();

            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
            $table->foreign('trip_id')->references('id')->on('trips')->onDelete('cascade');
            $table->foreign('reported_by')->references('id')->on('users')->onDelete('set null');
            $table->index(['tenant_id', 'type', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trip_exception_reports');
        DB::statement("ALTER TABLE shipment_order_status_history MODIFY source ENUM('system','manual','api') DEFAULT 'system'");
        DB::statement("ALTER TABLE trip_status_history MODIFY source ENUM('web_dashboard','driver_app','system','api','geofence') DEFAULT 'system'");
        DB::statement("ALTER TABLE trips MODIFY status ENUM('planned','loading','in_transit','at_border','customs_hold','cleared','unloading','delivered','completed','cancelled') DEFAULT 'planned'");
        DB::statement('ALTER TABLE trips MODIFY shipment_order_id CHAR(36) NOT NULL');
    }
};
