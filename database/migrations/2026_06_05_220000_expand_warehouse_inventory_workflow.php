<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('warehouses', function (Blueprint $table) {
            $table->integer('capacity_pallets')->default(0)->after('manager_id');
            $table->integer('capacity_parcels')->default(0)->after('capacity_pallets');
            $table->json('settings')->nullable()->after('capacity_parcels');
        });

        Schema::create('storage_zones', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->uuid('warehouse_id');
            $table->string('name', 100);
            $table->enum('type', ['parcel_shelf', 'pallet_rack', 'cold_storage', 'freezer', 'hazardous', 'high_value', 'yard'])->default('parcel_shelf');
            $table->integer('capacity')->default(0);
            $table->integer('current_occupancy')->default(0);
            $table->decimal('temperature_min', 5, 2)->nullable();
            $table->decimal('temperature_max', 5, 2)->nullable();
            $table->boolean('barcode_scanning')->default(true);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
            $table->foreign('warehouse_id')->references('id')->on('warehouses')->onDelete('cascade');
            $table->index(['tenant_id', 'warehouse_id', 'type']);
        });

        Schema::create('storage_locations', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->uuid('warehouse_id');
            $table->uuid('storage_zone_id');
            $table->string('location_code', 50);
            $table->string('barcode', 100)->unique();
            $table->enum('type', ['shelf', 'rack', 'pallet_position', 'container_pad', 'bin'])->default('shelf');
            $table->boolean('is_occupied')->default(false);
            $table->uuid('current_inventory_item_id')->nullable();
            $table->timestamps();

            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
            $table->foreign('warehouse_id')->references('id')->on('warehouses')->onDelete('cascade');
            $table->foreign('storage_zone_id')->references('id')->on('storage_zones')->onDelete('cascade');
            $table->unique(['storage_zone_id', 'location_code']);
            $table->index(['tenant_id', 'is_occupied']);
        });

        DB::statement("ALTER TABLE inventory_items MODIFY unit ENUM('pcs','kg','liters','boxes','unit','pallet','container') DEFAULT 'pcs'");

        Schema::table('inventory_items', function (Blueprint $table) {
            $table->uuid('storage_zone_id')->nullable()->after('warehouse_id');
            $table->uuid('storage_location_id')->nullable()->after('storage_zone_id');
            $table->enum('entity_type', ['waybill', 'shipment_order', 'container', 'manual'])->default('manual')->after('storage_location_id');
            $table->uuid('entity_id')->nullable()->after('entity_type');
            $table->decimal('declared_value', 12, 2)->default(0)->after('description');
            $table->date('manufacture_date')->nullable()->after('expiry_date');
            $table->enum('status', ['received', 'stored', 'picked', 'loaded', 'damaged', 'returned', 'written_off'])->default('received')->after('location_in_warehouse');
            $table->timestamp('received_at')->nullable()->after('status');
            $table->timestamp('stored_at')->nullable()->after('received_at');
            $table->timestamp('picked_at')->nullable()->after('stored_at');
            $table->timestamp('loaded_at')->nullable()->after('picked_at');

            $table->foreign('storage_zone_id')->references('id')->on('storage_zones')->onDelete('set null');
            $table->foreign('storage_location_id')->references('id')->on('storage_locations')->onDelete('set null');
            $table->index(['tenant_id', 'entity_type', 'entity_id']);
            $table->index(['tenant_id', 'status']);
        });

        Schema::create('inventory_movements', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->uuid('inventory_item_id');
            $table->enum('movement_type', ['receive', 'store', 'transfer', 'pick', 'load', 'damage', 'write_off', 'return']);
            $table->uuid('from_location_id')->nullable();
            $table->uuid('to_location_id')->nullable();
            $table->decimal('quantity', 12, 2)->default(0);
            $table->text('reason')->nullable();
            $table->uuid('performed_by')->nullable();
            $table->timestamps();

            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
            $table->foreign('inventory_item_id')->references('id')->on('inventory_items')->onDelete('cascade');
            $table->foreign('from_location_id')->references('id')->on('storage_locations')->onDelete('set null');
            $table->foreign('to_location_id')->references('id')->on('storage_locations')->onDelete('set null');
            $table->foreign('performed_by')->references('id')->on('users')->onDelete('set null');
            $table->index(['inventory_item_id', 'created_at']);
            $table->index(['tenant_id', 'movement_type']);
        });

        Schema::create('cold_storage_logs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->uuid('storage_zone_id');
            $table->decimal('temperature', 5, 2);
            $table->decimal('humidity', 5, 2)->nullable();
            $table->timestamp('recorded_at');
            $table->enum('source', ['sensor', 'manual'])->default('manual');
            $table->uuid('recorded_by')->nullable();
            $table->timestamps();

            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
            $table->foreign('storage_zone_id')->references('id')->on('storage_zones')->onDelete('cascade');
            $table->foreign('recorded_by')->references('id')->on('users')->onDelete('set null');
            $table->index(['storage_zone_id', 'recorded_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cold_storage_logs');
        Schema::dropIfExists('inventory_movements');

        Schema::table('inventory_items', function (Blueprint $table) {
            $table->dropForeign(['storage_zone_id']);
            $table->dropForeign(['storage_location_id']);
            $table->dropColumn([
                'storage_zone_id',
                'storage_location_id',
                'entity_type',
                'entity_id',
                'declared_value',
                'manufacture_date',
                'status',
                'received_at',
                'stored_at',
                'picked_at',
                'loaded_at',
            ]);
        });

        DB::statement("ALTER TABLE inventory_items MODIFY unit ENUM('pcs','kg','liters','boxes') DEFAULT 'pcs'");

        Schema::dropIfExists('storage_locations');
        Schema::dropIfExists('storage_zones');

        Schema::table('warehouses', function (Blueprint $table) {
            $table->dropColumn(['capacity_pallets', 'capacity_parcels', 'settings']);
        });
    }
};
