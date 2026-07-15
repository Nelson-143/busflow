<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('team_member_profiles', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->uuid('user_id')->unique();
            $table->string('employee_number', 50);
            $table->date('hire_date')->nullable();
            $table->string('work_location')->nullable();
            $table->uuid('warehouse_id')->nullable();
            $table->string('workstation')->nullable();
            $table->decimal('monthly_salary_reference', 12, 2)->nullable();
            $table->decimal('approval_limit', 12, 2)->default(0);
            $table->json('permissions')->nullable();
            $table->json('role_settings')->nullable();
            $table->json('shift_schedule')->nullable();
            $table->json('training_completed')->nullable();
            $table->text('notes')->nullable();
            $table->timestamp('suspended_until')->nullable();
            $table->text('suspension_reason')->nullable();
            $table->uuid('created_by')->nullable();
            $table->timestamps();

            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('warehouse_id')->references('id')->on('warehouses')->onDelete('set null');
            $table->unique(['tenant_id', 'employee_number']);
            $table->index(['tenant_id', 'hire_date']);
        });

        Schema::create('team_member_events', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->uuid('user_id');
            $table->enum('event_type', ['created', 'activated', 'suspended', 'role_changed', 'profile_updated']);
            $table->string('from_role', 50)->nullable();
            $table->string('to_role', 50)->nullable();
            $table->text('reason')->nullable();
            $table->json('details')->nullable();
            $table->uuid('changed_by')->nullable();
            $table->timestamps();

            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('changed_by')->references('id')->on('users')->onDelete('set null');
            $table->index(['user_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('team_member_events');
        Schema::dropIfExists('team_member_profiles');
    }
};
