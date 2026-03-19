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
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->string('item_code')->unique(); 
            $table->string('designation');
            $table->enum('category_abc', ['A', 'B', 'C'])->default('C');
            $table->decimal('unit_price', 15, 2);
            $table->integer('lead_time_days')->default(30);
            $table->integer('current_stock')->default(0);
            $table->boolean('is_critical')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};
