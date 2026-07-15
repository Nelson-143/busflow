<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('waybills', function (Blueprint $table) {
            if (!Schema::hasColumn('waybills', 'package_name')) {
                $table->string('package_name')->nullable()->after('destination_location');
            }
        });
    }

    public function down(): void
    {
        Schema::table('waybills', function (Blueprint $table) {
            if (Schema::hasColumn('waybills', 'package_name')) {
                $table->dropColumn('package_name');
            }
        });
    }
};
