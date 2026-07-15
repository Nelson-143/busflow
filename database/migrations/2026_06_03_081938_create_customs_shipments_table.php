<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customs_shipments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('customs_clearance_id');
            $table->uuid('shipment_order_id');
            $table->decimal('weight_kg', 12, 2)->nullable();
            $table->decimal('declared_value', 12, 2)->nullable();
            $table->decimal('duty_share', 12, 2)->nullable();
            $table->timestamps();

            $table->foreign('customs_clearance_id')->references('id')->on('customs_clearances')->onDelete('cascade');
            $table->foreign('shipment_order_id')->references('id')->on('shipment_orders')->onDelete('cascade');
            $table->unique(['customs_clearance_id', 'shipment_order_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customs_shipments');
    }
};
