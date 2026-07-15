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

        DB::statement('ALTER TABLE expenses MODIFY trip_id CHAR(36) NULL');
        DB::statement('ALTER TABLE expenses MODIFY driver_id CHAR(36) NULL');
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        DB::statement('ALTER TABLE expenses MODIFY trip_id CHAR(36) NOT NULL');
        DB::statement('ALTER TABLE expenses MODIFY driver_id CHAR(36) NOT NULL');
    }
};
