<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('drivers', function (Blueprint $table) {
            $table->date('date_of_birth')->nullable()->after('email');
            $table->string('national_id', 100)->nullable()->after('date_of_birth');
            $table->text('home_address')->nullable()->after('national_id');
            $table->string('license_issuing_country', 100)->nullable()->after('license_expiry');
            $table->date('hire_date')->nullable()->after('passport_photo_url');
            $table->enum('employment_type', ['full_time', 'contract', 'casual'])->default('full_time')->after('hire_date');
            $table->decimal('daily_rate', 12, 2)->default(0)->after('employment_type');
            $table->decimal('monthly_salary', 12, 2)->default(0)->after('daily_rate');
            $table->enum('payment_method', ['bank_transfer', 'mobile_money', 'cash'])->default('bank_transfer')->after('monthly_salary');
            $table->string('bank_name', 100)->nullable()->after('payment_method');
            $table->string('account_number', 100)->nullable()->after('bank_name');
            $table->string('emergency_contact_name')->nullable()->after('account_number');
            $table->string('emergency_contact_relationship', 100)->nullable()->after('emergency_contact_name');
            $table->string('emergency_contact_phone', 50)->nullable()->after('emergency_contact_relationship');
            $table->enum('availability_status', ['available', 'assigned', 'on_trip', 'unavailable'])->default('available')->after('status');
            $table->enum('pwa_status', ['not_invited', 'invited', 'active', 'disabled'])->default('not_invited')->after('availability_status');
            $table->timestamp('suspended_until')->nullable()->after('pwa_status');
            $table->text('status_reason')->nullable()->after('suspended_until');
            $table->date('terminated_at')->nullable()->after('status_reason');
        });

        Schema::table('driver_documents', function (Blueprint $table) {
            $table->boolean('is_verified')->default(false)->after('expiry_date');
            $table->uuid('verified_by')->nullable()->after('is_verified');
            $table->timestamp('verified_at')->nullable()->after('verified_by');

            $table->foreign('verified_by')->references('id')->on('users')->onDelete('set null');
        });

        Schema::create('driver_status_events', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->uuid('driver_id');
            $table->string('from_status', 50)->nullable();
            $table->string('to_status', 50);
            $table->timestamp('effective_until')->nullable();
            $table->text('reason')->nullable();
            $table->uuid('changed_by')->nullable();
            $table->timestamps();

            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
            $table->foreign('driver_id')->references('id')->on('drivers')->onDelete('cascade');
            $table->foreign('changed_by')->references('id')->on('users')->onDelete('set null');
            $table->index(['driver_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('driver_status_events');

        Schema::table('driver_documents', function (Blueprint $table) {
            $table->dropForeign(['verified_by']);
            $table->dropColumn(['is_verified', 'verified_by', 'verified_at']);
        });

        Schema::table('drivers', function (Blueprint $table) {
            $table->dropColumn([
                'date_of_birth', 'national_id', 'home_address', 'license_issuing_country',
                'hire_date', 'employment_type', 'daily_rate', 'monthly_salary',
                'payment_method', 'bank_name', 'account_number', 'emergency_contact_name',
                'emergency_contact_relationship', 'emergency_contact_phone',
                'availability_status', 'pwa_status', 'suspended_until', 'status_reason',
                'terminated_at',
            ]);
        });
    }
};
