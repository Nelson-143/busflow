<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('waybills', function (Blueprint $table) {
            $table->string('collection_otp', 12)->nullable()->after('barcode');
            $table->timestamp('collection_otp_expires_at')->nullable()->after('collection_otp');
            $table->timestamp('collection_otp_verified_at')->nullable()->after('collection_otp_expires_at');
            $table->decimal('length_cm', 10, 2)->nullable()->after('weight_kg');
            $table->decimal('width_cm', 10, 2)->nullable()->after('length_cm');
            $table->decimal('height_cm', 10, 2)->nullable()->after('width_cm');
            $table->boolean('is_fragile')->default(false)->after('declared_value');
            $table->index(['tenant_id', 'collection_otp']);
        });
    }

    public function down(): void
    {
        Schema::table('waybills', function (Blueprint $table) {
            $table->dropIndex(['tenant_id', 'collection_otp']);
            $table->dropColumn([
                'collection_otp',
                'collection_otp_expires_at',
                'collection_otp_verified_at',
                'length_cm',
                'width_cm',
                'height_cm',
                'is_fragile',
            ]);
        });
    }
};
