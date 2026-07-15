<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('shipment_orders', function (Blueprint $table) {
            if (! Schema::hasColumn('shipment_orders', 'measurement_quantity')) {
                $table->decimal('measurement_quantity', 12, 2)->nullable()->after('cargo_description');
            }

            if (! Schema::hasColumn('shipment_orders', 'measurement_unit')) {
                $table->string('measurement_unit', 20)->default('kg')->after('measurement_quantity');
            }

            if (! Schema::hasColumn('shipment_orders', 'quote_breakdown')) {
                $table->json('quote_breakdown')->nullable()->after('quote_notes');
            }
        });
    }

    public function down(): void
    {
        Schema::table('shipment_orders', function (Blueprint $table) {
            foreach (['quote_breakdown', 'measurement_unit', 'measurement_quantity'] as $column) {
                if (Schema::hasColumn('shipment_orders', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
