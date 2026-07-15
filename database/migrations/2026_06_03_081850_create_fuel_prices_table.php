<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fuel_prices', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->string('region', 100);
            $table->enum('fuel_type', ['diesel', 'petrol'])->default('diesel');
            $table->decimal('price_per_liter', 10, 2);
            $table->date('recorded_at');
            $table->enum('source', ['system_average', 'driver_report', 'station_upload']);
            $table->timestamps();

            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
            $table->index(['tenant_id', 'region', 'recorded_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fuel_prices');
    }
};
