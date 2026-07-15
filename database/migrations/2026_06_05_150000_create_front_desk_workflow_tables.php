<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('cash_drawer_reconciliations');
        Schema::dropIfExists('manifest_waybills');
        Schema::dropIfExists('parcel_manifests');
        Schema::dropIfExists('waybills');

        Schema::create('waybills', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->uuid('customer_id')->nullable();
            $table->uuid('trip_id')->nullable();
            $table->string('tracking_number', 80)->unique();
            $table->string('barcode', 120)->unique();
            $table->string('service_type', 40)->default('regular');
            $table->string('shipper_name');
            $table->string('shipper_phone', 50);
            $table->string('shipper_email')->nullable();
            $table->text('origin_location');
            $table->string('consignee_name');
            $table->string('consignee_phone', 50);
            $table->text('destination_location');
            $table->text('package_description')->nullable();
            $table->decimal('weight_kg', 10, 2)->default(0);
            $table->integer('pieces')->default(1);
            $table->decimal('declared_value', 12, 2)->default(0);
            $table->decimal('amount', 12, 2)->default(0);
            $table->string('currency', 10)->default('TZS');
            $table->enum('payment_method', ['cash', 'mobile_money', 'card', 'credit_account'])->default('cash');
            $table->string('payment_reference', 120)->nullable();
            $table->enum('payment_status', ['pending', 'paid', 'credit'])->default('paid');
            $table->enum('status', ['received', 'manifested', 'dispatched', 'in_transit', 'arrived', 'out_for_delivery', 'delivered', 'cancelled'])->default('received');
            $table->timestamp('received_at')->nullable();
            $table->timestamp('manifested_at')->nullable();
            $table->timestamp('dispatched_at')->nullable();
            $table->timestamp('in_transit_at')->nullable();
            $table->timestamp('arrived_at')->nullable();
            $table->timestamp('out_for_delivery_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->uuid('created_by')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
            $table->foreign('customer_id')->references('id')->on('customers')->onDelete('set null');
            $table->foreign('trip_id')->references('id')->on('trips')->onDelete('set null');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
            $table->index(['tenant_id', 'status']);
            $table->index(['tenant_id', 'created_at']);
            $table->index(['shipper_phone', 'consignee_phone']);
        });

        Schema::create('parcel_manifests', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->string('manifest_number', 80)->unique();
            $table->string('origin_location');
            $table->string('destination_location');
            $table->uuid('vehicle_id')->nullable();
            $table->uuid('driver_id')->nullable();
            $table->uuid('trip_id')->nullable();
            $table->enum('status', ['open', 'loading', 'closed', 'dispatched', 'cancelled'])->default('open');
            $table->integer('expected_packages')->default(0);
            $table->timestamp('closed_at')->nullable();
            $table->uuid('closed_by')->nullable();
            $table->text('notes')->nullable();
            $table->uuid('created_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
            $table->foreign('vehicle_id')->references('id')->on('vehicles')->onDelete('set null');
            $table->foreign('driver_id')->references('id')->on('drivers')->onDelete('set null');
            $table->foreign('trip_id')->references('id')->on('trips')->onDelete('set null');
            $table->foreign('closed_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
            $table->index(['tenant_id', 'status']);
        });

        Schema::create('manifest_waybills', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->uuid('parcel_manifest_id');
            $table->uuid('waybill_id');
            $table->timestamp('scanned_at')->useCurrent();
            $table->uuid('scanned_by')->nullable();
            $table->timestamps();

            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
            $table->foreign('parcel_manifest_id')->references('id')->on('parcel_manifests')->onDelete('cascade');
            $table->foreign('waybill_id')->references('id')->on('waybills')->onDelete('cascade');
            $table->foreign('scanned_by')->references('id')->on('users')->onDelete('set null');
            $table->unique(['parcel_manifest_id', 'waybill_id']);
        });

        Schema::create('cash_drawer_reconciliations', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->uuid('clerk_id');
            $table->date('business_date');
            $table->decimal('starting_cash', 12, 2)->default(0);
            $table->decimal('cash_collected', 12, 2)->default(0);
            $table->decimal('expected_cash', 12, 2)->default(0);
            $table->decimal('actual_cash', 12, 2)->default(0);
            $table->decimal('difference', 12, 2)->default(0);
            $table->text('difference_reason')->nullable();
            $table->text('handover_notes')->nullable();
            $table->uuid('handover_to')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
            $table->foreign('clerk_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('handover_to')->references('id')->on('users')->onDelete('set null');
            $table->unique(['tenant_id', 'clerk_id', 'business_date'], 'cdr_tenant_clerk_date_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cash_drawer_reconciliations');
        Schema::dropIfExists('manifest_waybills');
        Schema::dropIfExists('parcel_manifests');
        Schema::dropIfExists('waybills');
    }
};
