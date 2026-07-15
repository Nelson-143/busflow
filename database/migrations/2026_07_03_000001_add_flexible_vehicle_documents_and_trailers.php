<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vehicle_documents', function (Blueprint $table) {
            if (! Schema::hasColumn('vehicle_documents', 'document_name')) {
                $table->string('document_name')->nullable()->after('type');
            }

            if (! Schema::hasColumn('vehicle_documents', 'reminder_days_before_expiry')) {
                $table->unsignedSmallInteger('reminder_days_before_expiry')->default(30)->after('expiry_date');
            }
        });

        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE vehicle_documents MODIFY type VARCHAR(100) NOT NULL');
        }

        Schema::table('vehicles', function (Blueprint $table) {
            if (! Schema::hasColumn('vehicles', 'trailer_vehicle_id')) {
                $table->uuid('trailer_vehicle_id')->nullable()->after('type');
                $table->foreign('trailer_vehicle_id')->references('id')->on('vehicles')->nullOnDelete();
                $table->index(['tenant_id', 'trailer_vehicle_id']);
            }
        });
    }

    public function down(): void
    {
        Schema::table('vehicles', function (Blueprint $table) {
            if (Schema::hasColumn('vehicles', 'trailer_vehicle_id')) {
                $table->dropForeign(['trailer_vehicle_id']);
                $table->dropIndex(['tenant_id', 'trailer_vehicle_id']);
                $table->dropColumn('trailer_vehicle_id');
            }
        });

        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE vehicle_documents MODIFY type ENUM('insurance','registration','inspection','permit') NOT NULL");
        }

        Schema::table('vehicle_documents', function (Blueprint $table) {
            if (Schema::hasColumn('vehicle_documents', 'reminder_days_before_expiry')) {
                $table->dropColumn('reminder_days_before_expiry');
            }

            if (Schema::hasColumn('vehicle_documents', 'document_name')) {
                $table->dropColumn('document_name');
            }
        });
    }
};
