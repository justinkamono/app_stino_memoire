<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // PostgreSQL ne permet pas d'ajouter des valeurs à un ENUM via ALTER COLUMN directement.
        // La solution propre : supprimer la contrainte CHECK existante et passer à VARCHAR.

        DB::statement('ALTER TABLE import_histories DROP CONSTRAINT IF EXISTS import_histories_status_check');

        // Convertir la colonne en VARCHAR (sans contrainte CHECK rigide)
        // et ajouter notre propre contrainte avec toutes les valeurs voulues
        DB::statement("
            ALTER TABLE import_histories
            ALTER COLUMN status TYPE VARCHAR(20)
        ");

        DB::statement("
            ALTER TABLE import_histories
            ADD CONSTRAINT import_histories_status_check
            CHECK (status IN ('queued', 'processing', 'completed', 'failed', 'cancelled'))
        ");
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE import_histories DROP CONSTRAINT IF EXISTS import_histories_status_check');

        DB::statement("
            ALTER TABLE import_histories
            ALTER COLUMN status TYPE VARCHAR(20)
        ");

        DB::statement("
            ALTER TABLE import_histories
            ADD CONSTRAINT import_histories_status_check
            CHECK (status IN ('processing', 'completed', 'failed'))
        ");
    }
};
