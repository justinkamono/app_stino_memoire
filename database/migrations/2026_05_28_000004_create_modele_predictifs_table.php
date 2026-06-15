<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('modele_predictifs', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['RF', 'XGB', 'LSTM'])->default('RF');
            $table->string('version')->nullable();
            $table->dateTime('date_entraînement')->nullable();
            $table->float('accuracy')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('modele_predictifs');
    }
};
