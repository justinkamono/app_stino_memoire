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
        Schema::table('stocks', function (Blueprint $table) {
            // Drop old unique index if it exists
            try {
                $table->dropUnique('stocks_article_code_unique');
            } catch (\Exception $e) {
                // Ignore if it doesn't exist
            }
            
            // Add composite unique index
            $table->unique(['article_code', 'warehouse'], 'stocks_article_wh_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('stocks', function (Blueprint $table) {
            $table->dropUnique('stocks_article_wh_unique');
            $table->unique('article_code', 'stocks_article_code_unique');
        });
    }
};
