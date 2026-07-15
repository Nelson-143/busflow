<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customs_clearances', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->string('clearance_number', 100)->unique();
            $table->string('border_name', 100);
            $table->uuid('border_post_id')->nullable();
            $table->string('country_from', 2)->nullable();
            $table->string('country_to', 2)->nullable();
            $table->enum('status', ['docs_received', 'pre_lodged', 'pending_assessment', 'duty_paid', 'cleared', 'rejected', 'on_hold'])->default('docs_received');
            $table->string('hs_code', 20)->nullable();
            $table->decimal('declared_value', 12, 2)->nullable();
            $table->decimal('duty_amount', 12, 2)->nullable();
            $table->decimal('vat_amount', 12, 2)->nullable();
            $table->decimal('excise_duty', 12, 2)->nullable();
            $table->decimal('other_taxes', 12, 2)->nullable();
            $table->decimal('total_taxes', 12, 2)->nullable();
            $table->enum('currency', ['TZS', 'KES', 'UGX', 'RWF', 'USD'])->default('USD');
            $table->uuid('customs_agent_id')->nullable();
            $table->string('transit_bond_number', 100)->nullable();
            $table->text('transit_bond_url')->nullable();
            $table->timestamp('clearance_started_at')->nullable();
            $table->timestamp('clearance_completed_at')->nullable();
            $table->string('reference_number', 100)->nullable();
            $table->text('notes')->nullable();
            $table->uuid('created_by')->nullable();
            $table->timestamps();

            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
            $table->foreign('border_post_id')->references('id')->on('border_posts')->onDelete('set null');
            $table->foreign('customs_agent_id')->references('id')->on('users')->onDelete('set null');

            $table->index('clearance_number');
            $table->index('status');
            $table->index('border_name');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customs_clearances');
    }
};
