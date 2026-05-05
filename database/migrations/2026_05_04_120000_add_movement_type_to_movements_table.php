<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class AddMovementTypeToMovementsTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('movements', function (Blueprint $table) {
            $table->string('movement_type', 20)->default('entree')->after('quantity');
        });

        DB::table('movements')
            ->where('quantity', '<', 0)
            ->update(['movement_type' => 'sortie']);

        DB::table('movements')->update([
            'quantity' => DB::raw('ABS(quantity)'),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('movements', function (Blueprint $table) {
            $table->dropColumn('movement_type');
        });
    }
}
