<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('stocks', function (Blueprint $table) {
            $table->id();
            $table->string('warehouse')->nullable(); // Ex: KAKULA
            $table->string('article_code')->index(); // 
            $table->string('designation')->nullable();
            $table->string('category_class')->nullable();
            
            // Indicateurs de stock (Quantités et consommations)
            $table->double('current_min_qty')->default(0);
            $table->double('current_max_qty')->default(0);
            $table->double('avg_monthly_consumption')->default(0);
            $table->double('unit_cost')->default(0);
            $table->double('stock_on_hand')->default(0);
            $table->double('quantity_on_order')->default(0);
            $table->integer('lead_time_days')->default(0);
            
            // Historiques de consommation
            $table->double('last_3_months_cons')->default(0);
            $table->double('last_6_months_cons')->default(0);
            $table->double('last_12_months_cons')->default(0);
            $table->double('last_18_months_cons')->default(0);
            $table->double('last_24_months_cons')->default(0);
            
            // Données d'aide à la décision et IA
            $table->boolean('is_critical')->default(false);
            $table->double('calculated_eoq')->default(0); 
            $table->double('calculated_safety_stock')->default(0);
            $table->double('calculated_reorder_point')->default(0);
            $table->double('inventory_value')->default(0);
            $table->double('ai_predicted_demand')->default(0); 
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stocks');
    }
};