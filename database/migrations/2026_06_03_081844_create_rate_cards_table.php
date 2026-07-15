<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rate_cards', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->uuid('customer_id')->nullable();
            $table->string('origin_region', 100)->nullable();
            $table->string('destination_region', 100)->nullable();
            $table->enum('cargo_type', ['electronics', 'agriculture', 'construction', 'fuel', 'general']);
            $table->decimal('rate_per_kg', 10, 2)->nullable();
            $table->decimal('rate_per_km', 10, 2)->nullable();
            $table->decimal('fuel_surcharge_percent', 5, 2)->default(0);
            $table->decimal('min_charge', 10, 2)->nullable();
            $table->date('effective_from');
            $table->date('effective_to')->nullable();
            $table->uuid('created_by')->nullable();
            $table->timestamps();

            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
            $table->foreign('customer_id')->references('id')->on('customers')->onDelete('set null');

            $table->index(['tenant_id', 'customer_id', 'effective_from', 'effective_to'], 'rate_cards_tenant_effective_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rate_cards');
    }
};
