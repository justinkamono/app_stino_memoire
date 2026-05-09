<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('predictions', function (Blueprint $table) {
        if (!Schema::hasColumn('predictions', 'predicted_demand')) {
            $table->integer('predicted_demand')->nullable();
        }
        if (!Schema::hasColumn('predictions', 'suggested_reorder_point')) {
            $table->integer('suggested_reorder_point')->nullable();
        }
        if (!Schema::hasColumn('predictions', 'predicted_safety_stock')) {
            $table->integer('predicted_safety_stock')->nullable();
        }
        if (!Schema::hasColumn('predictions', 'suggested_eoq')) {
            $table->integer('suggested_eoq')->nullable();
        }
        if (!Schema::hasColumn('predictions', 'confidence_score')) {
            $table->float('confidence_score')->nullable();
        }
    });
}

public function down()
{
    Schema::table('predictions', function (Blueprint $table) {
        $table->dropColumn(['predicted_demand', 'suggested_reorder_point', 'predicted_safety_stock', 'suggested_eoq', 'confidence_score']);
    });
}
};
