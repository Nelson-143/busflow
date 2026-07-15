<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('workshop_suppliers', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->string('name');
            $table->string('contact', 120)->nullable();
            $table->string('email')->nullable();
            $table->string('phone', 80)->nullable();
            $table->string('address')->nullable();
            $table->string('tax_id', 120)->nullable();
            $table->boolean('is_active')->default(true);
            $table->uuid('created_by')->nullable();
            $table->timestamps();

            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
            $table->unique(['tenant_id', 'name']);
            $table->index(['tenant_id', 'is_active']);
        });

        Schema::table('workshop_purchase_orders', function (Blueprint $table) {
            if (!Schema::hasColumn('workshop_purchase_orders', 'workshop_supplier_id')) {
                $table->uuid('workshop_supplier_id')->nullable()->after('workshop_request_id');
                $table->foreign('workshop_supplier_id')->references('id')->on('workshop_suppliers')->onDelete('set null');
            }

            if (!Schema::hasColumn('workshop_purchase_orders', 'tax_rate')) {
                $table->decimal('tax_rate', 5, 2)->default(0)->after('subtotal');
            }
        });
    }

    public function down(): void
    {
        Schema::table('workshop_purchase_orders', function (Blueprint $table) {
            if (Schema::hasColumn('workshop_purchase_orders', 'workshop_supplier_id')) {
                $table->dropForeign(['workshop_supplier_id']);
                $table->dropColumn('workshop_supplier_id');
            }

            if (Schema::hasColumn('workshop_purchase_orders', 'tax_rate')) {
                $table->dropColumn('tax_rate');
            }
        });

        Schema::dropIfExists('workshop_suppliers');
    }
};
