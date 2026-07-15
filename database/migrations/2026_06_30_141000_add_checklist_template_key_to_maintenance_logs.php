<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('maintenance_logs') || Schema::hasColumn('maintenance_logs', 'checklist_template_key')) {
            return;
        }

        Schema::table('maintenance_logs', function (Blueprint $table) {
            $table->string('checklist_template_key', 120)->nullable()->after('service_type');
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('maintenance_logs') || ! Schema::hasColumn('maintenance_logs', 'checklist_template_key')) {
            return;
        }

        Schema::table('maintenance_logs', function (Blueprint $table) {
            $table->dropColumn('checklist_template_key');
        });
    }
};
