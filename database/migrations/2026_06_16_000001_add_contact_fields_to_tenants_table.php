<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tenants', function (Blueprint $table) {
            if (! Schema::hasColumn('tenants', 'email')) {
                $table->string('email')->nullable()->after('slug');
            }

            if (! Schema::hasColumn('tenants', 'phone')) {
                $table->string('phone', 50)->nullable()->after('email');
            }
        });
    }

    public function down(): void
    {
        Schema::table('tenants', function (Blueprint $table) {
            if (Schema::hasColumn('tenants', 'phone')) {
                $table->dropColumn('phone');
            }

            if (Schema::hasColumn('tenants', 'email')) {
                $table->dropColumn('email');
            }
        });
    }
};
