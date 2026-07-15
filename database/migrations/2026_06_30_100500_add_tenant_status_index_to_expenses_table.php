<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private string $indexName = 'expenses_tenant_id_status_index';

    public function up(): void
    {
        if (! Schema::hasTable('expenses') || $this->indexExists()) {
            return;
        }

        Schema::table('expenses', function (Blueprint $table) {
            $table->index(['tenant_id', 'status'], $this->indexName);
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('expenses') || ! $this->indexExists()) {
            return;
        }

        Schema::table('expenses', function (Blueprint $table) {
            $table->dropIndex($this->indexName);
        });
    }

    private function indexExists(): bool
    {
        $database = DB::getDatabaseName();

        return DB::table('information_schema.statistics')
            ->where('table_schema', $database)
            ->where('table_name', 'expenses')
            ->where('index_name', $this->indexName)
            ->exists();
    }
};
