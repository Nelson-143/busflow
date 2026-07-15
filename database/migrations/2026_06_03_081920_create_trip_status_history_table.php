<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trip_status_history', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('trip_id');
            $table->string('status', 50);
            $table->uuid('changed_by_user_id')->nullable();
            $table->uuid('changed_by_driver_id')->nullable();
            $table->enum('source', ['web_dashboard', 'driver_app', 'system', 'api', 'geofence'])->default('system');
            $table->uuid('geofence_id')->nullable();
            $table->decimal('location_lat', 10, 8)->nullable();
            $table->decimal('location_lng', 11, 8)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->foreign('trip_id')->references('id')->on('trips')->onDelete('cascade');
            $table->foreign('changed_by_user_id')->references('id')->on('users')->onDelete('set null');
            $table->foreign('changed_by_driver_id')->references('id')->on('drivers')->onDelete('set null');

            $table->index(['trip_id', 'created_at']);
            $table->index(['status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trip_status_history');
    }
};
