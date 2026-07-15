<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('spare_parts')) {
            Schema::table('spare_parts', function (Blueprint $table) {
                if (!Schema::hasColumn('spare_parts', 'reserved_stock')) {
                    $table->integer('reserved_stock')->default(0)->after('current_stock');
                }
                if (!Schema::hasColumn('spare_parts', 'last_purchase_date')) {
                    $table->date('last_purchase_date')->nullable()->after('unit_cost');
                }
                if (!Schema::hasColumn('spare_parts', 'last_purchase_cost')) {
                    $table->decimal('last_purchase_cost', 12, 2)->nullable()->after('last_purchase_date');
                }
                if (!Schema::hasColumn('spare_parts', 'is_active')) {
                    $table->boolean('is_active')->default(true)->after('supplier_contact');
                }
            });
        }

        if (!Schema::hasTable('workshop_requests')) {
            Schema::create('workshop_requests', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->uuid('tenant_id');
                $table->string('request_number', 50);
                $table->uuid('vehicle_id');
                $table->enum('source_type', ['maintenance_schedule', 'driver_report', 'mechanic_inspection', 'breakdown', 'manual'])->default('manual');
                $table->uuid('source_id')->nullable();
                $table->enum('urgency', ['low', 'medium', 'high', 'critical'])->default('medium');
                $table->enum('status', ['pending', 'approved', 'rejected', 'purchasing', 'purchased', 'installed', 'cancelled'])->default('pending');
                $table->text('description')->nullable();
                $table->uuid('requested_by')->nullable();
                $table->uuid('approved_by')->nullable();
                $table->timestamp('approved_at')->nullable();
                $table->text('approval_notes')->nullable();
                $table->uuid('purchased_by')->nullable();
                $table->timestamp('purchased_at')->nullable();
                $table->uuid('installed_by')->nullable();
                $table->timestamp('installed_at')->nullable();
                $table->decimal('installation_odometer', 12, 2)->nullable();
                $table->decimal('total_parts_cost', 12, 2)->default(0);
                $table->decimal('total_labor_cost', 12, 2)->default(0);
                $table->decimal('total_cost', 12, 2)->default(0);
                $table->text('notes')->nullable();
                $table->timestamps();

                $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
                $table->foreign('vehicle_id')->references('id')->on('vehicles');
                $table->foreign('requested_by')->references('id')->on('users')->onDelete('set null');
                $table->foreign('approved_by')->references('id')->on('users')->onDelete('set null');
                $table->foreign('purchased_by')->references('id')->on('users')->onDelete('set null');
                $table->foreign('installed_by')->references('id')->on('users')->onDelete('set null');
                $table->unique(['tenant_id', 'request_number']);
                $table->index(['tenant_id', 'status']);
                $table->index(['source_type', 'source_id']);
            });
        }

        if (!Schema::hasTable('workshop_request_items')) {
            Schema::create('workshop_request_items', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->uuid('tenant_id');
                $table->uuid('workshop_request_id');
                $table->uuid('spare_part_id');
                $table->integer('quantity_requested');
                $table->integer('quantity_approved')->nullable();
                $table->integer('quantity_purchased')->default(0);
                $table->integer('quantity_installed')->default(0);
                $table->decimal('unit_cost', 12, 2)->default(0);
                $table->decimal('total_cost', 12, 2)->default(0);
                $table->enum('status', ['pending', 'approved', 'purchase_required', 'purchased', 'installed', 'cancelled'])->default('pending');
                $table->text('notes')->nullable();
                $table->timestamps();

                $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
                $table->foreign('workshop_request_id')->references('id')->on('workshop_requests')->onDelete('cascade');
                $table->foreign('spare_part_id')->references('id')->on('spare_parts');
                $table->index(['tenant_id', 'status']);
                $table->index(['workshop_request_id', 'spare_part_id']);
            });
        }

        $requestMap = [];
        if (Schema::hasTable('maintenance_part_requests')) {
            foreach (DB::table('maintenance_part_requests')->orderBy('created_at')->get() as $index => $old) {
                $requestId = (string) Str::uuid();
                $requestMap[$old->id] = $requestId;
                DB::table('workshop_requests')->insert([
                    'id' => $requestId,
                    'tenant_id' => $old->tenant_id,
                    'request_number' => 'WR-MIG-'.str_pad((string) ($index + 1), 4, '0', STR_PAD_LEFT),
                    'vehicle_id' => $old->vehicle_id,
                    'source_type' => $old->maintenance_log_id ? 'maintenance_schedule' : 'manual',
                    'source_id' => $old->maintenance_log_id,
                    'urgency' => $old->urgency,
                    'status' => match ($old->status) {
                        'requested' => 'pending',
                        default => $old->status,
                    },
                    'description' => $old->description,
                    'requested_by' => $old->requested_by,
                    'approved_by' => $old->approved_by,
                    'approved_at' => $old->approved_at,
                    'approval_notes' => $old->approval_notes,
                    'created_at' => $old->created_at,
                    'updated_at' => $old->updated_at,
                ]);

                DB::table('workshop_request_items')->insert([
                    'id' => (string) Str::uuid(),
                    'tenant_id' => $old->tenant_id,
                    'workshop_request_id' => $requestId,
                    'spare_part_id' => $old->spare_part_id,
                    'quantity_requested' => $old->quantity_requested,
                    'quantity_approved' => $old->quantity_approved,
                    'status' => match ($old->status) {
                        'requested' => 'pending',
                        'cancelled' => 'cancelled',
                        'installed' => 'installed',
                        default => 'approved',
                    },
                    'created_at' => $old->created_at,
                    'updated_at' => $old->updated_at,
                ]);
            }
        }

        if (Schema::hasTable('spare_part_movements')) {
            Schema::table('spare_part_movements', function (Blueprint $table) {
                if (!Schema::hasColumn('spare_part_movements', 'workshop_request_id')) {
                    $table->uuid('workshop_request_id')->nullable()->after('maintenance_log_id');
                    $table->foreign('workshop_request_id')->references('id')->on('workshop_requests')->onDelete('set null');
                }
                if (!Schema::hasColumn('spare_part_movements', 'workshop_request_item_id')) {
                    $table->uuid('workshop_request_item_id')->nullable()->after('workshop_request_id');
                    $table->foreign('workshop_request_item_id')->references('id')->on('workshop_request_items')->onDelete('set null');
                }
            });

            if (Schema::hasColumn('spare_part_movements', 'maintenance_part_request_id')) {
                foreach ($requestMap as $oldId => $newId) {
                    DB::table('spare_part_movements')->where('maintenance_part_request_id', $oldId)->update(['workshop_request_id' => $newId]);
                }
                Schema::table('spare_part_movements', function (Blueprint $table) {
                    try {
                        $table->dropForeign(['maintenance_part_request_id']);
                    } catch (Throwable) {
                    }
                    $table->dropColumn('maintenance_part_request_id');
                });
            }
        }

        if (Schema::hasTable('vehicle_parts')) {
            Schema::table('vehicle_parts', function (Blueprint $table) {
                if (!Schema::hasColumn('vehicle_parts', 'workshop_request_id')) {
                    $table->uuid('workshop_request_id')->nullable()->after('maintenance_log_id');
                    $table->foreign('workshop_request_id')->references('id')->on('workshop_requests')->onDelete('set null');
                }
                if (!Schema::hasColumn('vehicle_parts', 'removed_by')) {
                    $table->uuid('removed_by')->nullable()->after('removal_reason');
                    $table->foreign('removed_by')->references('id')->on('users')->onDelete('set null');
                }
                if (!Schema::hasColumn('vehicle_parts', 'cost_allocated')) {
                    $table->decimal('cost_allocated', 12, 2)->default(0)->after('removed_by');
                }
            });
        }

        Schema::dropIfExists('maintenance_part_requests');
    }

    public function down(): void
    {
        if (Schema::hasTable('vehicle_parts') && Schema::hasColumn('vehicle_parts', 'workshop_request_id')) {
            Schema::table('vehicle_parts', function (Blueprint $table) {
                $table->dropColumn(['workshop_request_id', 'removed_by', 'cost_allocated']);
            });
        }

        if (Schema::hasTable('spare_part_movements') && Schema::hasColumn('spare_part_movements', 'workshop_request_id')) {
            Schema::table('spare_part_movements', function (Blueprint $table) {
                $table->dropColumn(['workshop_request_id', 'workshop_request_item_id']);
            });
        }

        Schema::dropIfExists('workshop_request_items');
        Schema::dropIfExists('workshop_requests');
    }
};
