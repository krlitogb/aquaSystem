<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('meter_id')->constrained()->onDelete('cascade');
            $table->string('invoice_number')->unique();
            $table->date('period_start');
            $table->date('period_end');
            $table->decimal('reading_start', 10, 3)->nullable();
            $table->decimal('reading_end', 10, 3)->nullable();
            $table->decimal('consumption', 10, 3)->nullable();
            $table->decimal('unit_price', 10, 2)->default(0);
            $table->decimal('fixed_amount', 10, 2)->default(0);
            $table->decimal('total', 10, 2);
            $table->enum('status', ['pendiente', 'pagado', 'vencido', 'anulado'])->default('pendiente');
            $table->date('issue_date');
            $table->date('due_date');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
