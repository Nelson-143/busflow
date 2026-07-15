<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('maintenance_logs')) {
            return;
        }

        Schema::table('maintenance_logs', function (Blueprint $table) {
            if (! Schema::hasColumn('maintenance_logs', 'driver_name')) {
                $table->string('driver_name')->nullable()->after('mechanic_id');
            }
            if (! Schema::hasColumn('maintenance_logs', 'mechanic_name')) {
                $table->string('mechanic_name')->nullable()->after('driver_name');
            }
            if (! Schema::hasColumn('maintenance_logs', 'foreman_name')) {
                $table->string('foreman_name')->nullable()->after('mechanic_name');
            }
            if (! Schema::hasColumn('maintenance_logs', 'manager_name')) {
                $table->string('manager_name')->nullable()->after('foreman_name');
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('maintenance_logs')) {
            return;
        }

        Schema::table('maintenance_logs', function (Blueprint $table) {
            foreach (['driver_name', 'mechanic_name', 'foreman_name', 'manager_name'] as $column) {
                if (Schema::hasColumn('maintenance_logs', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
