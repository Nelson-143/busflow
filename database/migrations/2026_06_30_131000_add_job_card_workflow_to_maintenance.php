<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('maintenance_logs')) {
            Schema::table('maintenance_logs', function (Blueprint $table) {
                if (! Schema::hasColumn('maintenance_logs', 'job_card_number')) {
                    $table->string('job_card_number', 80)->nullable()->after('id');
                    $table->unique(['tenant_id', 'job_card_number'], 'maintenance_tenant_job_card_unique');
                }

                if (! Schema::hasColumn('maintenance_logs', 'expected_finish_at')) {
                    $table->timestamp('expected_finish_at')->nullable()->after('scheduled_at');
                }

                if (! Schema::hasColumn('maintenance_logs', 'approvals')) {
                    $table->json('approvals')->nullable()->after('notes');
                }
            });
        }

        if (! Schema::hasTable('maintenance_inspections')) {
            Schema::create('maintenance_inspections', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->uuid('tenant_id');
                $table->uuid('maintenance_log_id');
                $table->uuid('inspector_id')->nullable();
                $table->decimal('odometer_km', 12, 2)->nullable();
                $table->json('checklist')->nullable();
                $table->text('remarks')->nullable();
                $table->timestamp('submitted_at')->nullable();
                $table->timestamps();

                $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
                $table->foreign('maintenance_log_id')->references('id')->on('maintenance_logs')->onDelete('cascade');
                $table->foreign('inspector_id')->references('id')->on('users')->onDelete('set null');
                $table->index(['tenant_id', 'maintenance_log_id']);
            });
        }

        if (! Schema::hasTable('maintenance_defects')) {
            Schema::create('maintenance_defects', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->uuid('tenant_id');
                $table->uuid('maintenance_log_id');
                $table->string('category', 80);
                $table->string('component', 120);
                $table->text('problem');
                $table->enum('severity', ['low', 'medium', 'high', 'critical'])->default('medium');
                $table->enum('action_required', ['repair', 'replace', 'monitor'])->default('repair');
                $table->string('photo_path')->nullable();
                $table->enum('status', ['open', 'resolved'])->default('open');
                $table->uuid('created_by')->nullable();
                $table->timestamps();

                $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
                $table->foreign('maintenance_log_id')->references('id')->on('maintenance_logs')->onDelete('cascade');
                $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
                $table->index(['tenant_id', 'maintenance_log_id', 'status']);
            });
        }

        if (! Schema::hasTable('maintenance_labour_logs')) {
            Schema::create('maintenance_labour_logs', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->uuid('tenant_id');
                $table->uuid('maintenance_log_id');
                $table->uuid('mechanic_id')->nullable();
                $table->timestamp('started_at');
                $table->timestamp('ended_at')->nullable();
                $table->decimal('hours', 8, 2)->default(0);
                $table->decimal('labour_rate', 12, 2)->default(0);
                $table->decimal('total_cost', 12, 2)->default(0);
                $table->text('notes')->nullable();
                $table->uuid('created_by')->nullable();
                $table->timestamps();

                $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
                $table->foreign('maintenance_log_id')->references('id')->on('maintenance_logs')->onDelete('cascade');
                $table->foreign('mechanic_id')->references('id')->on('users')->onDelete('set null');
                $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
                $table->index(['tenant_id', 'maintenance_log_id']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('maintenance_labour_logs');
        Schema::dropIfExists('maintenance_defects');
        Schema::dropIfExists('maintenance_inspections');

        if (Schema::hasTable('maintenance_logs')) {
            Schema::table('maintenance_logs', function (Blueprint $table) {
                if (Schema::hasColumn('maintenance_logs', 'job_card_number')) {
                    $table->dropUnique('maintenance_tenant_job_card_unique');
                }

                $dropColumns = array_values(array_filter([
                    Schema::hasColumn('maintenance_logs', 'job_card_number') ? 'job_card_number' : null,
                    Schema::hasColumn('maintenance_logs', 'expected_finish_at') ? 'expected_finish_at' : null,
                    Schema::hasColumn('maintenance_logs', 'approvals') ? 'approvals' : null,
                ]));

                if ($dropColumns !== []) {
                    $table->dropColumn($dropColumns);
                }
            });
        }
    }
};
