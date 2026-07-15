<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ticket_templates', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id')->unique();
            $table->string('name')->default('Default passenger ticket');
            $table->text('sample_path')->nullable();
            $table->string('sample_original_name')->nullable();
            $table->string('sample_mime', 100)->nullable();
            $table->json('field_mapping')->nullable();
            $table->json('render_settings')->nullable();
            $table->boolean('is_active')->default(true);
            $table->uuid('updated_by')->nullable();
            $table->timestamps();

            $table->foreign('tenant_id')->references('id')->on('tenants')->cascadeOnDelete();
            $table->foreign('updated_by')->references('id')->on('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ticket_templates');
    }
};
