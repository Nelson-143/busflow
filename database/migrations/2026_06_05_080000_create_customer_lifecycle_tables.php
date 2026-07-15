<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customer_profiles', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->uuid('customer_id')->unique();
            $table->uuid('portal_user_id')->nullable();
            $table->uuid('account_manager_id')->nullable();
            $table->string('registration_number', 100)->nullable();
            $table->string('industry', 150)->nullable();
            $table->string('website')->nullable();
            $table->string('contact_person')->nullable();
            $table->string('contact_title')->nullable();
            $table->string('alternative_phone', 50)->nullable();
            $table->string('address_line_1')->nullable();
            $table->string('address_line_2')->nullable();
            $table->string('city', 100)->nullable();
            $table->string('country', 100)->nullable();
            $table->string('postal_code', 50)->nullable();
            $table->string('default_origin')->nullable();
            $table->string('default_destination')->nullable();
            $table->string('preferred_carrier')->nullable();
            $table->text('special_instructions')->nullable();
            $table->enum('payment_terms_type', ['prepaid', 'cod', 'net_15', 'net_30'])->default('prepaid');
            $table->boolean('auto_hold_overdue')->default(false);
            $table->boolean('allow_self_booking')->default(false);
            $table->boolean('allow_live_tracking')->default(true);
            $table->boolean('allow_document_upload')->default(false);
            $table->boolean('portal_welcome_sent')->default(false);
            $table->text('credit_hold_notes')->nullable();
            $table->uuid('created_by')->nullable();
            $table->timestamps();

            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
            $table->foreign('customer_id')->references('id')->on('customers')->onDelete('cascade');
            $table->foreign('portal_user_id')->references('id')->on('users')->onDelete('set null');
            $table->foreign('account_manager_id')->references('id')->on('users')->onDelete('set null');
        });

        Schema::create('customer_events', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->uuid('customer_id');
            $table->enum('event_type', ['created', 'updated', 'portal_enabled', 'portal_disabled', 'credit_hold', 'credit_released', 'rate_card_created']);
            $table->text('notes')->nullable();
            $table->json('details')->nullable();
            $table->uuid('created_by')->nullable();
            $table->timestamps();

            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
            $table->foreign('customer_id')->references('id')->on('customers')->onDelete('cascade');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
            $table->index(['customer_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customer_events');
        Schema::dropIfExists('customer_profiles');
    }
};
