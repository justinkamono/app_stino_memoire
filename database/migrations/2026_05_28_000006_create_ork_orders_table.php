<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ork_orders', function (Blueprint $table) {
            $table->id();
            $table->string('wo_id')->unique();
            $table->dateTime('date_debut')->nullable();
            $table->dateTime('date_fin_reelle')->nullable();
            $table->enum('type_maintenance', ['Preventif', 'Correctif'])->default('Preventif');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ork_orders');
    }
};
