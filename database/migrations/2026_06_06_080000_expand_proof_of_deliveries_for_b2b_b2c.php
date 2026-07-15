<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('ALTER TABLE proof_of_deliveries MODIFY trip_id CHAR(36) NULL');

        Schema::table('proof_of_deliveries', function (Blueprint $table) {
            $table->uuid('tenant_id')->nullable()->after('id');
            $table->enum('entity_type', ['trip', 'waybill'])->default('trip')->after('trip_id');
            $table->uuid('entity_id')->nullable()->after('entity_type');
            $table->enum('delivery_type', ['driver_to_customer', 'driver_to_branch', 'branch_to_customer'])->default('driver_to_customer')->after('entity_id');
            $table->enum('signed_by_id_type', ['national_id', 'passport', 'drivers_license', 'employee_id'])->nullable()->after('signed_by_phone');
            $table->string('id_verified_by')->nullable()->after('signed_by_id_number');
            $table->enum('id_verification_method', ['physical_card', 'scan', 'manual_entry'])->nullable()->after('id_verified_by');
            $table->text('cargo_photo_url')->nullable()->after('seal_photo_url');
            $table->text('signer_photo_url')->nullable()->after('cargo_photo_url');
            $table->enum('cargo_condition', ['excellent', 'good', 'damaged', 'missing_items'])->default('excellent')->after('signer_photo_url');
            $table->text('damage_description')->nullable()->after('cargo_condition');
            $table->json('damage_photos')->nullable()->after('damage_description');
            $table->string('delivery_location_name')->nullable()->after('gps_accuracy');
            $table->uuid('captured_by')->nullable()->after('synced_at');
            $table->uuid('verified_by')->nullable()->after('captured_by');
        });

        DB::statement('UPDATE proof_of_deliveries INNER JOIN trips ON proof_of_deliveries.trip_id = trips.id SET proof_of_deliveries.tenant_id = trips.tenant_id, proof_of_deliveries.entity_type = "trip", proof_of_deliveries.entity_id = proof_of_deliveries.trip_id, proof_of_deliveries.delivery_type = "driver_to_customer" WHERE proof_of_deliveries.entity_id IS NULL');

        Schema::table('proof_of_deliveries', function (Blueprint $table) {
            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
            $table->foreign('captured_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('verified_by')->references('id')->on('users')->onDelete('set null');
            $table->unique(['entity_type', 'entity_id'], 'pod_entity_unique');
            $table->index(['tenant_id', 'delivery_type']);
        });
    }

    public function down(): void
    {
        Schema::table('proof_of_deliveries', function (Blueprint $table) {
            $table->dropForeign(['tenant_id']);
            $table->dropForeign(['captured_by']);
            $table->dropForeign(['verified_by']);
            $table->dropUnique('pod_entity_unique');
            $table->dropIndex(['tenant_id', 'delivery_type']);
            $table->dropColumn([
                'tenant_id',
                'entity_type',
                'entity_id',
                'delivery_type',
                'signed_by_id_type',
                'id_verified_by',
                'id_verification_method',
                'cargo_photo_url',
                'signer_photo_url',
                'cargo_condition',
                'damage_description',
                'damage_photos',
                'delivery_location_name',
                'captured_by',
                'verified_by',
            ]);
        });
    }
};
