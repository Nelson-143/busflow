<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trip_handoffs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->uuid('from_trip_id');
            $table->uuid('to_trip_id');
            $table->text('handoff_location');
            $table->decimal('handoff_lat', 10, 8)->nullable();
            $table->decimal('handoff_lng', 11, 8)->nullable();
            $table->enum('cargo_condition', ['excellent', 'good', 'damaged', 'missing_items'])->default('excellent');
            $table->string('seal_number_in', 100)->nullable();
            $table->string('seal_number_out', 100)->nullable();
            $table->json('photos')->nullable();
            $table->boolean('signed_by_from_driver')->default(false);
            $table->boolean('signed_by_to_driver')->default(false);
            $table->boolean('signed_by_witness')->default(false);
            $table->string('witness_name')->nullable();
            $table->string('witness_phone', 50)->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
            $table->foreign('from_trip_id')->references('id')->on('trips')->onDelete('cascade');
            $table->foreign('to_trip_id')->references('id')->on('trips')->onDelete('cascade');

            $table->index(['from_trip_id', 'to_trip_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trip_handoffs');
    }
};
