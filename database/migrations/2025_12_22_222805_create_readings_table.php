<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('readings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('meter_id')->constrained()->onDelete('cascade');
            $table->date('reading_date');
            $table->decimal('value', 10, 3); // hasta 9999999.999 m³
            $table->foreignId('created_by')->constrained('users')->onDelete('set null');
            $table->timestamps();

            // Índice único: un medidor no puede tener dos lecturas el mismo día
            $table->unique(['meter_id', 'reading_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('readings');
    }
};
