<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('expenses', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->uuid('trip_id');
            $table->uuid('driver_id');
            $table->enum('category', ['fuel', 'toll', 'ferry', 'food', 'accommodation', 'repair', 'bribe', 'other']);
            $table->decimal('amount', 12, 2);
            $table->enum('currency', ['TZS', 'KES', 'UGX', 'RWF', 'USD'])->default('TZS');
            $table->text('description')->nullable();
            $table->text('receipt_photo_url')->nullable();
            $table->string('receipt_number', 100)->nullable();
            $table->decimal('location_lat', 10, 8)->nullable();
            $table->decimal('location_lng', 11, 8)->nullable();
            $table->date('expense_date');
            $table->enum('status', ['pending', 'approved', 'rejected', 'reimbursed'])->default('pending');
            $table->uuid('approved_by')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->boolean('fraud_flag')->default(false);
            $table->text('fraud_reason')->nullable();
            $table->timestamp('synced_at')->nullable();
            $table->timestamps();

            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
            $table->foreign('trip_id')->references('id')->on('trips');
            $table->foreign('driver_id')->references('id')->on('drivers');
            $table->foreign('approved_by')->references('id')->on('users')->onDelete('set null');

            $table->index(['trip_id', 'category']);
            $table->index(['driver_id', 'status']);
            $table->index('expense_date');
            $table->index('fraud_flag');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};
