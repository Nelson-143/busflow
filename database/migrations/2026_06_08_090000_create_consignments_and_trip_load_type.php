<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('trips', function (Blueprint $table) {
            $table->enum('load_type', ['ftl', 'ltl'])->default('ftl')->after('trip_type');
        });

        Schema::create('consignments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->uuid('trip_id')->nullable();
            $table->uuid('shipment_order_id')->nullable();
            $table->uuid('waybill_id')->nullable();
            $table->string('consignment_number', 80)->unique();
            $table->enum('cargo_owner_type', ['enterprise', 'individual']);
            $table->uuid('enterprise_id')->nullable();
            $table->string('purchase_order_number', 120)->nullable();
            $table->string('individual_name')->nullable();
            $table->string('individual_phone', 50)->nullable();
            $table->string('individual_email')->nullable();
            $table->string('consignee_name')->nullable();
            $table->string('consignee_phone', 50)->nullable();
            $table->text('consignee_address')->nullable();
            $table->text('description')->nullable();
            $table->decimal('weight_kg', 12, 2)->default(0);
            $table->decimal('volume_cbm', 10, 2)->nullable();
            $table->integer('quantity_units')->default(1);
            $table->decimal('declared_value', 12, 2)->default(0);
            $table->decimal('freight_charge', 12, 2)->default(0);
            $table->enum('currency', ['TZS', 'KES', 'UGX', 'RWF', 'USD'])->default('TZS');
            $table->enum('payment_status', ['unpaid', 'paid', 'credit', 'cod_pending'])->default('unpaid');
            $table->string('tracking_number', 100)->unique();
            $table->string('status', 50)->default('pending');
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
            $table->foreign('trip_id')->references('id')->on('trips')->onDelete('set null');
            $table->foreign('shipment_order_id')->references('id')->on('shipment_orders')->onDelete('set null');
            $table->foreign('waybill_id')->references('id')->on('waybills')->onDelete('set null');
            $table->foreign('enterprise_id')->references('id')->on('customers')->onDelete('set null');
            $table->index(['tenant_id', 'trip_id', 'cargo_owner_type']);
            $table->index(['tenant_id', 'status']);
        });

        DB::statement("
            INSERT INTO consignments (
                id, tenant_id, trip_id, shipment_order_id, consignment_number,
                cargo_owner_type, enterprise_id, description, weight_kg, volume_cbm,
                quantity_units, declared_value, freight_charge, currency, payment_status,
                tracking_number, status, created_at, updated_at
            )
            SELECT
                UUID(), so.tenant_id,
                (SELECT t.id FROM trips t WHERE t.shipment_order_id = so.id ORDER BY t.trip_sequence ASC LIMIT 1),
                so.id,
                CONCAT('CNS-', so.order_number),
                'enterprise',
                so.customer_id,
                so.cargo_description,
                COALESCE(so.weight_kg, 0),
                so.volume_cbm,
                1,
                0,
                COALESCE(so.final_amount, so.quoted_amount, 0),
                so.currency,
                CASE WHEN so.payment_status = 'paid' THEN 'paid' ELSE 'credit' END,
                so.order_number,
                CASE WHEN EXISTS (SELECT 1 FROM trips t2 WHERE t2.shipment_order_id = so.id) THEN 'assigned' ELSE 'pending' END,
                so.created_at,
                so.updated_at
            FROM shipment_orders so
            WHERE NOT EXISTS (
                SELECT 1 FROM consignments c WHERE c.shipment_order_id = so.id
            )
        ");

        DB::statement("
            INSERT INTO consignments (
                id, tenant_id, trip_id, waybill_id, consignment_number,
                cargo_owner_type, individual_name, individual_phone, individual_email,
                consignee_name, consignee_phone, consignee_address, description,
                weight_kg, quantity_units, declared_value, freight_charge,
                currency, payment_status, tracking_number, status, created_at, updated_at
            )
            SELECT
                UUID(), w.tenant_id, w.trip_id, w.id, CONCAT('CNS-', w.tracking_number),
                'individual', w.shipper_name, w.shipper_phone, w.shipper_email,
                w.consignee_name, w.consignee_phone, w.destination_location,
                w.package_description, COALESCE(w.weight_kg, 0), COALESCE(w.pieces, 1),
                COALESCE(w.declared_value, 0), COALESCE(w.amount, 0), w.currency,
                CASE WHEN w.payment_status IN ('paid', 'credit') THEN w.payment_status ELSE 'unpaid' END,
                w.tracking_number, w.status, w.created_at, w.updated_at
            FROM waybills w
            WHERE NOT EXISTS (
                SELECT 1 FROM consignments c WHERE c.waybill_id = w.id
            )
        ");

        DB::statement("UPDATE trips SET load_type = 'ltl' WHERE id IN (SELECT trip_id FROM consignments WHERE trip_id IS NOT NULL GROUP BY trip_id HAVING COUNT(*) > 1)");
        DB::statement("UPDATE trips SET load_type = 'ftl' WHERE id IN (SELECT trip_id FROM consignments WHERE trip_id IS NOT NULL GROUP BY trip_id HAVING COUNT(*) = 1)");
    }

    public function down(): void
    {
        Schema::dropIfExists('consignments');
        Schema::table('trips', function (Blueprint $table) {
            $table->dropColumn('load_type');
        });
    }
};
