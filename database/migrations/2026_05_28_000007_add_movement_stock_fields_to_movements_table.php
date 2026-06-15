<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('movements', function (Blueprint $table) {
            if (! Schema::hasColumn('movements', 'type_doc')) {
                $table->enum('type_doc', ['IM', 'IR', 'IT'])->nullable()->after('article_id');
            }
            if (! Schema::hasColumn('movements', 'unit_cost')) {
                $table->float('unit_cost')->nullable()->after('quantity');
            }
            if (! Schema::hasColumn('movements', 'warehouse_id')) {
                $table->string('warehouse_id')->nullable()->after('unit_cost');
            }
            if (! Schema::hasColumn('movements', 'source_doc')) {
                $table->string('source_doc')->nullable()->after('warehouse_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('movements', function (Blueprint $table) {
            $table->dropColumn(['type_doc', 'unit_cost', 'warehouse_id', 'source_doc']);
        });
    }
};
