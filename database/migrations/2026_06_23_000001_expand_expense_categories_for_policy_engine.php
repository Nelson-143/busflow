<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        DB::statement("ALTER TABLE expenses MODIFY category ENUM(
            'fuel',
            'toll',
            'ferry',
            'food',
            'meal',
            'parking',
            'border_fee',
            'loading_fee',
            'accommodation',
            'repair',
            'road_repair',
            'tyre_puncture',
            'towing',
            'breakdown_repair',
            'oil',
            'filters',
            'brake_pads',
            'tyres',
            'service',
            'insurance',
            'road_license',
            'permits',
            'registration',
            'partner_fuel_invoice',
            'bribe',
            'other'
        ) NOT NULL");
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        DB::statement("UPDATE expenses SET category = 'other' WHERE category NOT IN (
            'fuel',
            'toll',
            'ferry',
            'food',
            'accommodation',
            'repair',
            'bribe',
            'other'
        )");

        DB::statement("ALTER TABLE expenses MODIFY category ENUM(
            'fuel',
            'toll',
            'ferry',
            'food',
            'accommodation',
            'repair',
            'bribe',
            'other'
        ) NOT NULL");
    }
};
