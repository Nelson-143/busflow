<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE waybills MODIFY status ENUM('received','manifested','dispatched','in_transit','arrived','out_for_delivery','delivered','unclaimed','reminded','escalated','return_initiated','returned','abandoned','cancelled') DEFAULT 'received'");

        Schema::table('waybills', function (Blueprint $table) {
            $table->timestamp('unclaimed_at')->nullable()->after('delivered_at');
            $table->timestamp('return_initiated_at')->nullable()->after('unclaimed_at');
            $table->timestamp('returned_at')->nullable()->after('return_initiated_at');
            $table->timestamp('abandoned_at')->nullable()->after('returned_at');
            $table->timestamp('pickup_deadline_at')->nullable()->after('abandoned_at');
            $table->boolean('storage_fee_waived')->default(false)->after('pickup_deadline_at');
        });

        Schema::create('waybill_status_history', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->uuid('waybill_id');
            $table->string('from_status', 40)->nullable();
            $table->string('to_status', 40);
            $table->text('notes')->nullable();
            $table->json('meta')->nullable();
            $table->uuid('changed_by')->nullable();
            $table->timestamps();

            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
            $table->foreign('waybill_id')->references('id')->on('waybills')->onDelete('cascade');
            $table->foreign('changed_by')->references('id')->on('users')->onDelete('set null');
            $table->index(['waybill_id', 'created_at']);
            $table->index(['tenant_id', 'to_status']);
        });

        Schema::create('unclaimed_package_logs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->uuid('waybill_id');
            $table->enum('action', ['reminder_sent', 'manual_reminder', 'marked_unclaimed', 'deadline_extended', 'storage_fee_applied', 'storage_fee_waived', 'return_initiated', 'returned', 'abandoned', 'disposed', 'donated', 'note']);
            $table->string('recipient_name')->nullable();
            $table->string('recipient_phone', 50)->nullable();
            $table->text('message')->nullable();
            $table->decimal('amount', 12, 2)->default(0);
            $table->string('currency', 10)->default('TZS');
            $table->timestamp('action_at')->useCurrent();
            $table->text('notes')->nullable();
            $table->json('meta')->nullable();
            $table->uuid('created_by')->nullable();
            $table->timestamps();

            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
            $table->foreign('waybill_id')->references('id')->on('waybills')->onDelete('cascade');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
            $table->index(['waybill_id', 'action_at']);
            $table->index(['tenant_id', 'action']);
        });

        Schema::create('storage_fee_transactions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->uuid('waybill_id');
            $table->decimal('amount', 12, 2)->default(0);
            $table->string('currency', 10)->default('TZS');
            $table->integer('days_charged')->default(0);
            $table->date('period_start')->nullable();
            $table->date('period_end')->nullable();
            $table->enum('status', ['pending', 'collected', 'waived', 'written_off'])->default('pending');
            $table->text('notes')->nullable();
            $table->uuid('created_by')->nullable();
            $table->timestamps();

            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
            $table->foreign('waybill_id')->references('id')->on('waybills')->onDelete('cascade');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
            $table->index(['waybill_id', 'status']);
            $table->index(['tenant_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('storage_fee_transactions');
        Schema::dropIfExists('unclaimed_package_logs');
        Schema::dropIfExists('waybill_status_history');

        Schema::table('waybills', function (Blueprint $table) {
            $table->dropColumn([
                'unclaimed_at',
                'return_initiated_at',
                'returned_at',
                'abandoned_at',
                'pickup_deadline_at',
                'storage_fee_waived',
            ]);
        });

        DB::statement("ALTER TABLE waybills MODIFY status ENUM('received','manifested','dispatched','in_transit','arrived','out_for_delivery','delivered','cancelled') DEFAULT 'received'");
    }
};
