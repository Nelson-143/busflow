<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('border_posts', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name');
            $table->string('country', 2)->nullable();
            $table->decimal('lat', 10, 8)->nullable();
            $table->decimal('lng', 11, 8)->nullable();
            $table->string('operating_hours')->nullable();
            $table->boolean('is_one_stop_border')->default(false);
            $table->timestamps();

            $table->index('name');
            $table->index('country');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('border_posts');
    }
};
