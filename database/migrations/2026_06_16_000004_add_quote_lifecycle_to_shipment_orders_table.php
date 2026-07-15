<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('shipment_orders', function (Blueprint $table) {
            $table->enum('quote_status', ['pending', 'quoted', 'accepted', 'rejected', 'expired'])
                ->default('pending')
                ->after('final_amount');
            $table->timestamp('quote_sent_at')->nullable()->after('quote_status');
            $table->timestamp('quote_accepted_at')->nullable()->after('quote_sent_at');
            $table->timestamp('quote_rejected_at')->nullable()->after('quote_accepted_at');
            $table->timestamp('quote_expires_at')->nullable()->after('quote_rejected_at');
            $table->text('quote_notes')->nullable()->after('quote_expires_at');
            $table->index(['tenant_id', 'quote_status']);
        });
    }

    public function down(): void
    {
        Schema::table('shipment_orders', function (Blueprint $table) {
            $table->dropIndex(['tenant_id', 'quote_status']);
            $table->dropColumn([
                'quote_status',
                'quote_sent_at',
                'quote_accepted_at',
                'quote_rejected_at',
                'quote_expires_at',
                'quote_notes',
            ]);
        });
    }
};
