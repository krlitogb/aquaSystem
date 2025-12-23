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
        Schema::create('rate_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name'); //Ej: "Residencial Básico"
            $table->decimal('fixed_amount', 10, 2); // Tarifa fija mensual
            $table->decimal('meter_rate', 10, 2); // Precio por m3
            $table->boolean('is_fixed_only')->default(true); // ¿Solo fija?
            $table->boolean('is_active')->default(true); // ¿Está activa?
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rate_categories');
    }
};
