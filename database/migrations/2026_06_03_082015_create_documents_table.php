<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('documents', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->enum('entity_type', ['shipment_order', 'trip', 'vehicle', 'driver', 'customs_clearance']);
            $table->uuid('entity_id');
            $table->enum('type', ['commercial_invoice', 'packing_list', 'bill_of_lading', 'certificate_of_origin', 'transit_bond', 'customs_declaration', 'duty_receipt', 'other']);
            $table->text('file_url');
            $table->string('file_name')->nullable();
            $table->integer('file_size_bytes')->nullable();
            $table->string('mime_type', 100)->nullable();
            $table->uuid('uploaded_by')->nullable();
            $table->text('ocr_extracted_text')->nullable();
            $table->enum('status', ['pending', 'verified', 'rejected', 'expired'])->default('pending');
            $table->timestamps();

            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
            $table->foreign('uploaded_by')->references('id')->on('users')->onDelete('set null');

            $table->index(['tenant_id', 'entity_type', 'entity_id']);
            $table->index('status');
            $table->fullText('ocr_extracted_text');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
