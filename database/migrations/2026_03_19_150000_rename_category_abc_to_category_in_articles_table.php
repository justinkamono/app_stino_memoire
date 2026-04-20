<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Backward compatibility if the initial migration already ran with `category_abc`.
        if (! Schema::hasTable('articles') || ! Schema::hasColumn('articles', 'category_abc')) {
            return;
        }

        // If `category` already exists, nothing to do.
        if (Schema::hasColumn('articles', 'category')) {
            return;
        }

        // Avoid `renameColumn()` (it may generate a `CHANGE` statement that breaks ENUM defaults in MySQL).
        Schema::table('articles', function (Blueprint $table) {
            $table->enum('category', ['A', 'B', 'C'])->default('C')->after('designation');
        });

        // Copy data.
        \Illuminate\Support\Facades\DB::statement('UPDATE articles SET category = category_abc');

        // Remove the old column.
        Schema::table('articles', function (Blueprint $table) {
            $table->dropColumn('category_abc');
        });
    }

    public function down(): void
    {
        // Recreate `category_abc` if needed and copy back values.
        if (! Schema::hasTable('articles') || ! Schema::hasColumn('articles', 'category')) {
            return;
        }

        if (Schema::hasColumn('articles', 'category_abc')) {
            return;
        }

        Schema::table('articles', function (Blueprint $table) {
            $table->enum('category_abc', ['A', 'B', 'C'])->default('C')->after('designation');
        });

        \Illuminate\Support\Facades\DB::statement('UPDATE articles SET category_abc = category');

        Schema::table('articles', function (Blueprint $table) {
            $table->dropColumn('category');
        });
    }
};

