<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('maintenance_logs') || ! Schema::hasColumn('maintenance_logs', 'service_type')) {
            return;
        }

        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE maintenance_logs MODIFY service_type VARCHAR(80) NOT NULL');
        }
    }

    public function down(): void
    {
        // Keep this as a string so existing tenant-created service types are not destroyed.
    }
};
