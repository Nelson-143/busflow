<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('operator_storefronts', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id')->unique();
            $table->string('slug')->unique();
            $table->string('custom_domain')->nullable()->unique();
            $table->string('display_name');
            $table->text('logo_url')->nullable();
            $table->string('primary_color', 20)->default('#2563eb');
            $table->string('accent_color', 20)->default('#16a34a');
            $table->string('support_phone', 50)->nullable();
            $table->string('support_email')->nullable();
            $table->text('welcome_message')->nullable();
            $table->text('boarding_note')->nullable();
            $table->text('refund_policy')->nullable();
            $table->text('terms_url')->nullable();
            $table->unsignedSmallInteger('maximum_advance_booking_days')->default(60);
            $table->unsignedSmallInteger('seat_hold_minutes')->default(10);
            $table->boolean('allow_guest_booking')->default(true);
            $table->boolean('is_published')->default(false);
            $table->uuid('updated_by')->nullable();
            $table->timestamps();

            $table->foreign('tenant_id')->references('id')->on('tenants')->cascadeOnDelete();
            $table->foreign('updated_by')->references('id')->on('users')->nullOnDelete();
            $table->index(['is_published', 'slug']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('operator_storefronts');
    }
};
