<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('workshop_purchase_orders', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->string('po_number', 50)->nullable();
            $table->uuid('workshop_request_id')->nullable();
            $table->string('supplier_name');
            $table->string('supplier_contact', 120)->nullable();
            $table->string('supplier_address')->nullable();
            $table->date('expected_delivery_date')->nullable();
            $table->enum('status', ['requested', 'approved', 'sent', 'partially_received', 'received', 'cancelled'])->default('requested');
            $table->decimal('subtotal', 14, 2)->default(0);
            $table->decimal('tax_amount', 14, 2)->default(0);
            $table->decimal('total_amount', 14, 2)->default(0);
            $table->text('terms')->nullable();
            $table->text('notes')->nullable();
            $table->uuid('created_by')->nullable();
            $table->uuid('approved_by')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->uuid('received_by')->nullable();
            $table->timestamp('received_at')->nullable();
            $table->timestamps();

            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
            $table->foreign('workshop_request_id')->references('id')->on('workshop_requests')->onDelete('set null');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('approved_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('received_by')->references('id')->on('users')->onDelete('set null');
            $table->unique(['tenant_id', 'po_number']);
            $table->index(['tenant_id', 'status', 'created_at']);
            $table->index(['tenant_id', 'supplier_name']);
        });

        Schema::create('workshop_purchase_order_items', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->uuid('workshop_purchase_order_id');
            $table->uuid('spare_part_id')->nullable();
            $table->string('item_name');
            $table->string('part_number', 100)->nullable();
            $table->integer('quantity_ordered');
            $table->integer('quantity_received')->default(0);
            $table->decimal('unit_cost', 14, 2)->default(0);
            $table->decimal('total_cost', 14, 2)->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
            $table->foreign('workshop_purchase_order_id')->references('id')->on('workshop_purchase_orders')->onDelete('cascade');
            $table->foreign('spare_part_id')->references('id')->on('spare_parts')->onDelete('set null');
            $table->index(['tenant_id', 'spare_part_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('workshop_purchase_order_items');
        Schema::dropIfExists('workshop_purchase_orders');
    }
};
