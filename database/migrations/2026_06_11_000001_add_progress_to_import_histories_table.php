<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('import_histories', function (Blueprint $table) {
            $table->integer('total_rows')->default(0)->after('file_name');
            $table->integer('processed_rows')->default(0)->after('total_rows');
            $table->unsignedTinyInteger('progress_percent')->default(0)->after('processed_rows');

            // Ajouter le statut 'queued' à l'enum existante
            // PostgreSQL ne supporte pas ALTER COLUMN sur les enums directement,
            // on utilise un cast de type
            $table->string('status')->default('queued')->change();
        });
    }

    public function down(): void
    {
        Schema::table('import_histories', function (Blueprint $table) {
            $table->dropColumn(['total_rows', 'processed_rows', 'progress_percent']);
            $table->enum('status', ['processing', 'completed', 'failed'])->default('processing')->change();
        });
    }
};
