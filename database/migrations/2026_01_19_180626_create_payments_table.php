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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            // Relación con user_services (cliente que paga)
            $table->foreignId('user_service_id')
                  ->constrained('user_services')
                  ->onDelete('cascade');

            // Relación con usuario cajero (opcional)
            $table->foreignId('cashier_id')
                  ->nullable()
                  ->constrained('users')
                  ->onDelete('set null');

            // Medio o banco donde se realizó el pago (opcional)
            $table->string('payment_source', 50)->nullable();

            // Información del pago
            $table->string('payment_code', 100);   // Código único del pago           
            $table->date('payment_date');          // Fecha del pago    
            $table->decimal('amount_paid', 8)->unsigned()->nullable(); // Valor pagado

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
