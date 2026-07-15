<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('expenses', function (Blueprint $table) {
            if (! Schema::hasColumn('expenses', 'vehicle_id')) {
                $table->uuid('vehicle_id')->nullable()->after('driver_id');
                $table->foreign('vehicle_id')->references('id')->on('vehicles')->onDelete('set null');
            }

            if (! Schema::hasColumn('expenses', 'maintenance_log_id')) {
                $table->uuid('maintenance_log_id')->nullable()->after('vehicle_id');
                $table->foreign('maintenance_log_id')->references('id')->on('maintenance_logs')->onDelete('set null');
            }

            if (! Schema::hasColumn('expenses', 'workshop_request_id')) {
                $table->uuid('workshop_request_id')->nullable()->after('maintenance_log_id');
                $table->foreign('workshop_request_id')->references('id')->on('workshop_requests')->onDelete('set null');
            }

            if (! Schema::hasColumn('expenses', 'custom_category')) {
                $table->string('custom_category', 120)->nullable()->after('category');
            }

            if (! Schema::hasColumn('expenses', 'supplier_name')) {
                $table->string('supplier_name')->nullable()->after('receipt_number');
            }

            if (! Schema::hasColumn('expenses', 'source_role')) {
                $table->string('source_role', 40)->default('driver')->after('status');
            }

            if (! Schema::hasColumn('expenses', 'created_by')) {
                $table->uuid('created_by')->nullable()->after('source_role');
                $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
            }

            $table->index(['tenant_id', 'vehicle_id']);
            $table->index(['tenant_id', 'maintenance_log_id']);
            $table->index(['tenant_id', 'source_role']);
        });
    }

    public function down(): void
    {
        Schema::table('expenses', function (Blueprint $table) {
            foreach (['vehicle_id', 'maintenance_log_id', 'source_role'] as $index) {
                try {
                    $table->dropIndex(['tenant_id', $index]);
                } catch (\Throwable $e) {
                    //
                }
            }

            foreach (['vehicle_id', 'maintenance_log_id', 'workshop_request_id', 'created_by'] as $column) {
                if (Schema::hasColumn('expenses', $column)) {
                    $table->dropForeign([$column]);
                }
            }

            $table->dropColumn([
                'vehicle_id',
                'maintenance_log_id',
                'workshop_request_id',
                'custom_category',
                'supplier_name',
                'source_role',
                'created_by',
            ]);
        });
    }
};
