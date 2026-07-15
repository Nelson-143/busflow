<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('expenses', function (Blueprint $table) {
            if (! Schema::hasColumn('expenses', 'approval_flow')) {
                $column = $table->json('approval_flow')->nullable();
                if (Schema::hasColumn('expenses', 'fraud_reason')) {
                    $column->after('fraud_reason');
                }
            }
            if (! Schema::hasColumn('expenses', 'approval_step')) {
                $table->unsignedInteger('approval_step')->default(0)->after('approval_flow');
            }
            if (! Schema::hasColumn('expenses', 'approval_history')) {
                $table->json('approval_history')->nullable()->after('approval_step');
            }
        });

        Schema::table('workshop_purchase_orders', function (Blueprint $table) {
            if (! Schema::hasColumn('workshop_purchase_orders', 'approval_flow')) {
                $column = $table->json('approval_flow')->nullable();
                if (Schema::hasColumn('workshop_purchase_orders', 'notes')) {
                    $column->after('notes');
                }
            }
            if (! Schema::hasColumn('workshop_purchase_orders', 'approval_step')) {
                $table->unsignedInteger('approval_step')->default(0)->after('approval_flow');
            }
            if (! Schema::hasColumn('workshop_purchase_orders', 'approval_history')) {
                $table->json('approval_history')->nullable()->after('approval_step');
            }
        });
    }

    public function down(): void
    {
        Schema::table('workshop_purchase_orders', function (Blueprint $table) {
            foreach (['approval_history', 'approval_step', 'approval_flow'] as $column) {
                if (Schema::hasColumn('workshop_purchase_orders', $column)) {
                    $table->dropColumn($column);
                }
            }
        });

        Schema::table('expenses', function (Blueprint $table) {
            foreach (['approval_history', 'approval_step', 'approval_flow'] as $column) {
                if (Schema::hasColumn('expenses', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
