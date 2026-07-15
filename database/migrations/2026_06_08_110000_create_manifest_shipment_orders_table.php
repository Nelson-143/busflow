<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('manifest_shipment_orders')) {
            Schema::create('manifest_shipment_orders', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->uuid('tenant_id');
                $table->uuid('parcel_manifest_id');
                $table->uuid('shipment_order_id');
                $table->timestamp('attached_at')->useCurrent();
                $table->uuid('attached_by')->nullable();
                $table->timestamps();

                $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
                $table->foreign('parcel_manifest_id')->references('id')->on('parcel_manifests')->onDelete('cascade');
                $table->foreign('shipment_order_id')->references('id')->on('shipment_orders')->onDelete('cascade');
                $table->foreign('attached_by')->references('id')->on('users')->onDelete('set null');
                $table->unique(['parcel_manifest_id', 'shipment_order_id'], 'manifest_shipments_unique');
            });

            return;
        }

        Schema::table('manifest_shipment_orders', function (Blueprint $table) {
            $table->unique(['parcel_manifest_id', 'shipment_order_id'], 'manifest_shipments_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('manifest_shipment_orders');
    }
};
