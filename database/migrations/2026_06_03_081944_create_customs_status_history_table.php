<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customs_status_history', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('customs_clearance_id');
            $table->string('status', 50);
            $table->uuid('changed_by')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->foreign('customs_clearance_id')->references('id')->on('customs_clearances')->onDelete('cascade');
            $table->foreign('changed_by')->references('id')->on('users')->onDelete('set null');

            $table->index(['customs_clearance_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customs_status_history');
    }
};
