<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE users MODIFY role ENUM(
            'super_admin',
            'company_admin',
            'dispatcher',
            'front_desk_clerk',
            'warehouse_manager',
            'mechanic',
            'customs_agent',
            'accountant',
            'driver',
            'loader',
            'b2b_client',
            'b2c_customer',
            'customer'
        ) NOT NULL");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE users MODIFY role ENUM(
            'super_admin',
            'company_admin',
            'dispatcher',
            'warehouse_manager',
            'customs_agent',
            'accountant',
            'driver',
            'customer'
        ) NOT NULL");
    }
};
