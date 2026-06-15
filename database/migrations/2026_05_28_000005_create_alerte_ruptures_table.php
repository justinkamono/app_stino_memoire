<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alerte_ruptures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('modele_predictif_id')->constrained('modele_predictifs')->cascadeOnDelete();
            $table->foreignId('article_id')->constrained('articles')->cascadeOnDelete();
            $table->dateTime('date_generation');
            $table->enum('niveau_risque', ['Faible', 'Moyen', 'Critique'])->default('Faible');
            $table->integer('jours_avant_rupture')->default(0);
            $table->float('probabilite')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alerte_ruptures');
    }
};
