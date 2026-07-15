<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trip_financials', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('trip_id');
            $table->decimal('revenue_share_percent', 5, 2);
            $table->enum('revenue_split_method', ['by_distance', 'by_value', 'equal', 'custom_manual'])->default('by_distance');
            $table->json('split_config')->nullable();
            $table->decimal('allocated_revenue', 12, 2)->nullable();
            $table->decimal('allocated_expenses', 12, 2)->nullable();
            $table->decimal('allocated_profit', 12, 2)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->foreign('trip_id')->references('id')->on('trips')->onDelete('cascade');
            $table->unique('trip_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trip_financials');
    }
};
