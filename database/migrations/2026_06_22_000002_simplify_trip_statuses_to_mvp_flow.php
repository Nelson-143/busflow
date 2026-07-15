<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE trips MODIFY status ENUM('planned','loading','in_transit','incident_reported','at_border','customs_hold','cleared','unloading','arrived','delivered','completed','cancelled','broken_down','repair_complete','delivery_refused','partial_delivered','return_to_origin','incident') DEFAULT 'planned'");

        DB::table('trips')->whereIn('status', ['loading'])->update(['status' => 'planned']);
        DB::table('trips')->whereIn('status', ['at_border', 'customs_hold', 'cleared'])->update(['status' => 'in_transit']);
        DB::table('trips')->whereIn('status', ['unloading'])->update(['status' => 'arrived']);
        DB::table('trips')->whereIn('status', ['incident_reported', 'broken_down', 'repair_complete', 'delivery_refused', 'partial_delivered', 'return_to_origin'])->update(['status' => 'incident']);

        DB::statement("ALTER TABLE trips MODIFY status ENUM('planned','in_transit','arrived','delivered','completed','incident','cancelled') DEFAULT 'planned'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE trips MODIFY status ENUM('planned','loading','in_transit','at_border','customs_hold','cleared','unloading','arrived','delivered','completed','cancelled','broken_down','repair_complete','delivery_refused','partial_delivered','return_to_origin','incident') DEFAULT 'planned'");

        DB::table('trips')->where('status', 'arrived')->update(['status' => 'unloading']);
        DB::table('trips')->where('status', 'incident')->update(['status' => 'broken_down']);

        DB::statement("ALTER TABLE trips MODIFY status ENUM('planned','loading','in_transit','at_border','customs_hold','cleared','unloading','delivered','completed','cancelled','broken_down','repair_complete','delivery_refused','partial_delivered','return_to_origin') DEFAULT 'planned'");
    }
};
