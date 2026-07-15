<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shipment_order_status_history', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('shipment_order_id');
            $table->string('status', 50);
            $table->enum('source', ['system', 'manual', 'api'])->default('system');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->foreign('shipment_order_id')->references('id')->on('shipment_orders')->onDelete('cascade');
            $table->index(['shipment_order_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shipment_order_status_history');
    }
};
