<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE trips MODIFY status ENUM('planned','loading','in_transit','incident_reported','at_border','customs_hold','cleared','unloading','delivered','completed','cancelled','broken_down','repair_complete','delivery_refused','partial_delivered','return_to_origin') DEFAULT 'planned'");
        DB::statement("ALTER TABLE trip_exception_reports MODIFY type ENUM('accident','breakdown','theft','fire','delivery_refusal','customer_cancellation','permit_issue','damage','delay','other')");
        DB::statement("ALTER TABLE vehicles MODIFY status ENUM('available','in_use','out_of_service','maintenance','retired') DEFAULT 'available'");
    }

    public function down(): void
    {
        DB::statement("UPDATE trips SET status = 'broken_down' WHERE status = 'incident_reported'");
        DB::statement("UPDATE trip_exception_reports SET type = 'other' WHERE type IN ('accident','theft','fire')");
        DB::statement("UPDATE vehicles SET status = 'maintenance' WHERE status = 'out_of_service'");
        DB::statement("ALTER TABLE trips MODIFY status ENUM('planned','loading','in_transit','at_border','customs_hold','cleared','unloading','delivered','completed','cancelled','broken_down','repair_complete','delivery_refused','partial_delivered','return_to_origin') DEFAULT 'planned'");
        DB::statement("ALTER TABLE trip_exception_reports MODIFY type ENUM('breakdown','delivery_refusal','customer_cancellation','permit_issue','damage','delay','other')");
        DB::statement("ALTER TABLE vehicles MODIFY status ENUM('available','in_use','maintenance','retired') DEFAULT 'available'");
    }
};
