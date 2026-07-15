<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('driver_advances', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->uuid('driver_id');
            $table->uuid('trip_id');
            $table->decimal('amount', 12, 2);
            $table->enum('currency', ['TZS', 'KES', 'UGX', 'RWF', 'USD'])->default('TZS');
            $table->enum('purpose', ['fuel', 'miscellaneous', 'emergency'])->default('miscellaneous');
            $table->uuid('issued_by')->nullable();
            $table->timestamp('issued_at')->useCurrent();
            $table->decimal('reconciled_amount', 12, 2)->default(0);
            $table->decimal('balance_returned', 12, 2)->default(0);
            $table->timestamp('reconciled_at')->nullable();
            $table->uuid('reconciled_by')->nullable();
            $table->text('adjustment_reason')->nullable();
            $table->enum('status', ['issued', 'partially_used', 'fully_reconciled', 'over_spent'])->default('issued');
            $table->timestamps();

            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
            $table->foreign('driver_id')->references('id')->on('drivers');
            $table->foreign('trip_id')->references('id')->on('trips');
            $table->foreign('issued_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('reconciled_by')->references('id')->on('users')->onDelete('set null');

            $table->index(['driver_id', 'trip_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('driver_advances');
    }
};
