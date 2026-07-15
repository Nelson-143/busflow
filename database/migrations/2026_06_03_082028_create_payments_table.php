<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->uuid('invoice_id');
            $table->decimal('amount', 12, 2);
            $table->enum('currency', ['TZS', 'KES', 'UGX', 'RWF', 'USD'])->default('TZS');
            $table->enum('method', ['mpesa', 'tigopesa', 'airtel_money', 'bank_transfer', 'card', 'flutterwave', 'paystack', 'cash']);
            $table->string('transaction_reference')->nullable();
            $table->json('provider_payload')->nullable();
            $table->enum('status', ['pending', 'completed', 'failed', 'refunded'])->default('pending');
            $table->timestamp('paid_at')->useCurrent();
            $table->timestamps();

            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
            $table->foreign('invoice_id')->references('id')->on('invoices');

            $table->index(['invoice_id', 'status']);
            $table->index('transaction_reference');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
